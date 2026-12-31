// ==UserScript==
// @name         UTL Moodle Login -> Exam Dashboard Redirect
// @namespace    http://utlnet/
// @version      2.13.0
// @description  ดึงผลสอบย้อนหลัง 5 เดือนครบทุกวิชา + อัปเดตสถานะหลังส่งข้อสอบทันที + ซิงค์ใหม่ไม่ติดแคช + ลบข้อสอบอัตโนมัติ
// @match        http://th1srelearning/moodle/*
// @run-at       document-idle
// @grant        none
// ==/UserScript==

(function () {
  'use strict';

  const MOODLE_BASE = 'http://th1srelearning/moodle';
  const EXAM_DASHBOARD_URL =
    'http://utlnet/tpm/master_file/Tech-Triner-Portal/Recertify-Management-System-main2/Recertify-Management-System-main/php4-utlnet/exam.php';

  const FLAG_KEY = 'utl_exam_redirect_pending';
  const AFTER_SUBMIT_KEY = 'utl_exam_after_submit';
  const SUBMIT_COURSE_KEY = 'utl_exam_submit_course_id';
  const SUBMIT_TS_KEY = 'utl_exam_submit_ts';
  const LAST_AUTO_SENT_SIG_KEY = 'utl_exam_last_autosent_sig_v1';
  const HINT_EN_KEY = 'utl_exam_hint_en';
  const HINT_USER_KEY = 'utl_exam_hint_user';
  const HINT_PRIORITY_KEY = 'utl_exam_hint_priority';
  const HINT_FORCE_KEY = 'utl_exam_hint_force';
  const HINT_RESYNC_KEY = 'utl_exam_hint_resync';
  const LAST_EN_PREFIX = 'utl_exam_last_en_';
  const LAST_USER_PREFIX = 'utl_exam_last_user_';
  const OVERVIEW_CACHE_PREFIX = 'utl_moodle_ov_v4_';
  const SYNCED_UID_PREFIX = 'utl_moodle_synced_v4_';
  const FULL_CACHE_PREFIX = 'utl_moodle_full_v7_';
  const QUIZ_MAP_CACHE_KEY = 'utl_moodle_quizmap_v7';
  const FETCH_TIMEOUT_MS = 18000;
  const STALE_CACHE_MS = 12 * 60 * 60 * 1000;
  const EMPTY_ATTEMPTS_TTL_MS = 2 * 60 * 1000;
  const EMPTY_QUIZ_TTL_MS = 30 * 60 * 1000;
  const EXAM_LOOKBACK_MONTHS = 5;
  const MAX_HASH_LENGTH = 180000;
  const MAX_CONCURRENCY = 4;
  const MAX_SIMPLE_QUIZ_CACHE = 3;
  const MAX_DIRECT_QUIZZES_PER_COURSE = 6;
  const MAX_GRADED_QUIZZES_PER_COURSE = 20;
  const MAX_FALLBACK_QUIZZES_PER_COURSE = 12;
  const MAX_IDS_PER_COURSE = 3;
  const MAX_ATTEMPTS_PER_COURSE_CACHE = 4;
  const MAX_ATTEMPTS_PER_COURSE_ON_TRIM = 3;
  const SUBMIT_WINDOW_MS = 3 * 60 * 1000;

  const path = location.pathname || '';
  const isLoginPage = /\/login\/index\.php$/i.test(path);
  const isQuizSummaryPage = /\/mod\/quiz\/summary\.php$/i.test(path);
  const isQuizAttemptPage = /\/mod\/quiz\/attempt\.php$/i.test(path);
  const isQuizPostSubmitPage = /\/mod\/quiz\/(review|view)\.php$/i.test(path);
  const isCourseViewPage = /\/course\/view\.php$/i.test(path);
  const isCourseSearchPage = /\/course\/search\.php$/i.test(path);
  const isQuizReportPage = /\/mod\/quiz\/report\.php$/i.test(path);
  const CLEANER_PENDING_KEY = 'utl_cleaner_auto_v1';
  const CLEANER_LOGIN_RETURN_KEY = 'utl_cleaner_login_return_v1';
  const CLEANER_TTL_MS = 10 * 60 * 1000;

  function cleanupLegacyCaches(uid) {
    try {
      localStorage.removeItem('utl_moodle_quizmap_v5');
      localStorage.removeItem('utl_moodle_quizmap_v6');
      if (uid) {
        localStorage.removeItem('utl_moodle_full_v5_' + uid);
        localStorage.removeItem('utl_moodle_full_v6_' + uid);
        localStorage.removeItem('utl_moodle_ov_v3_' + uid);
      }
    } catch (_err) {}
  }

  function parseHashParams() {
    const raw = (location.hash || '').replace(/^#/, '');
    return new URLSearchParams(raw);
  }

  function normCode(c) {
    return String(c || '').trim().toUpperCase();
  }

  function cleanText(s) {
    return String(s || '').replace(/\s+/g, ' ').trim();
  }

  function extractCodeAndTitle(rawText, courseId) {
    const text = cleanText(rawText);
    if (!text) return null;

    // กรองลิงก์ระบบที่ไม่ใช่ชื่อรายวิชา
    if (/^(skip to|ข้ามไป|dashboard|แผงควบคุม|home|หน้าแรก|my courses|รายวิชาของฉัน|site home|calendar|ปฏิทิน|badges|competencies|grades|คะแนน|edit profile|settings|logout|ออกจากระบบ|view profile|messages|notifications|more|view all|ดูทั้งหมด|view|ดู|เข้าเรียน|open)$/i.test(text)) {
      return null;
    }

    // รูปแบบ (AZ5S1010) 5S Standard หรือ [AZ5S1010] 5S Standard
    let m = text.match(/^\(\s*([A-Za-z][A-Za-z0-9_-]{4,14})\s*\)\s*(.*)$/);
    if (!m) m = text.match(/^\[\s*([A-Za-z][A-Za-z0-9_-]{4,14})\s*\]\s*(.*)$/);
    // รูปแบบ AZ5S1010 : ชื่อวิชา หรือ AZ5S1010 - ชื่อวิชา
    if (!m) m = text.match(/^([A-Za-z]{2,}[A-Za-z0-9_-]{3,12})\s*[:\-–—]\s*(.+)$/);
    // รูปแบบ AZ5S1010 ชื่อวิชา (ต้องมีตัวเลขผสมอย่างน้อย 1 ตัวกันคำอังกฤษทั่วไป)
    if (!m) m = text.match(/^([A-Za-z]{2,}[A-Za-z0-9_-]*\d[A-Za-z0-9_-]{2,})\s+(.+)$/);

    if (m) {
      const code = normCode(m[1]);
      const title = cleanText(m[2]) || text;
      if (code.length >= 5) {
        return { code, title };
      }
    }

    // กรณีเป็นรหัสวิชาล้วนๆ
    if (/^[A-Za-z]{2,}[A-Za-z0-9_-]*\d[A-Za-z0-9_-]{2,}$/.test(text) && text.length <= 15) {
      return { code: normCode(text), title: normCode(text) };
    }

    // Fallback: ไม่มีรหัสวิชาในชื่อ ใช้ COURSE-<id>
    if (courseId && /^\d+$/.test(String(courseId)) && text.length >= 3) {
      return { code: 'COURSE-' + String(courseId), title: text };
    }
    return null;
  }

  function extractCourseIdFromHref(href) {
    if (!href) return '';
    let m = href.match(/\/course\/view\.php\?(?:[^#]*&)?id=(\d+)/i);
    if (m) return m[1];
    m = href.match(/\/enrol\/index\.php\?(?:[^#]*&)?id=(\d+)/i);
    if (m) return m[1];
    m = href.match(/\/user\/view\.php\?(?:[^#]*&)?course=(\d+)/i);
    if (m) return m[1];
    m = href.match(/\/grade\/report\/user\/index\.php\?(?:[^#]*&)?id=(\d+)/i);
    if (m) return m[1];
    m = href.match(/\/course\/user\.php\?(?:[^#]*&)?id=(\d+)/i);
    if (m) return m[1];
    return '';
  }

  function getLoggedInUserInfo() {
    const loginLink = document.querySelector('.login a[href*="login/index.php"], a[href*="/login/index.php"]');
    const logoutLink = document.querySelector('a[href*="login/logout.php"]');
    if (!logoutLink && loginLink) return null;

    let uid = '';
    const profileLink = document.querySelector('a[href*="/user/profile.php?id="], a[href*="/user/view.php?id="]');
    if (profileLink) {
      const m = (profileLink.getAttribute('href') || '').match(/[?&]id=(\d+)/);
      if (m) uid = m[1];
    }
    if (!uid && document.body && document.body.dataset && document.body.dataset.userid) {
      const id = String(document.body.dataset.userid).trim();
      if (/^\d+$/.test(id) && id !== '0' && id !== '1') uid = id;
    }
    if (!uid) {
      const overviewLink = document.querySelector('a[href*="grade/report/overview/index.php?userid="]');
      if (overviewLink) {
        const m = (overviewLink.getAttribute('href') || '').match(/[?&]userid=(\d+)/);
        if (m) uid = m[1];
      }
    }

    let user = '';
    const nameEl = document.querySelector('.usertext, [data-region="user-menu"] .usertext, .usermenu .logininfo a');
    if (nameEl) {
      user = cleanText(nameEl.textContent);
    }

    if (!logoutLink && (!uid || uid === '1')) return null;
    return { uid, user };
  }

  function createOverlay(headingText) {
    const wrap = document.createElement('div');
    wrap.id = 'utl-exam-sync-overlay';
    wrap.style.cssText =
      'position:fixed;inset:0;z-index:2147483647;background:rgba(15,23,42,0.78);' +
      'backdrop-filter:blur(6px);display:flex;align-items:center;justify-content:center;' +
      'font-family:"IBM Plex Sans Thai","Sarabun","Segoe UI",Tahoma,sans-serif;padding:16px;';

    const box = document.createElement('div');
    box.style.cssText =
      'background:#ffffff;color:#0f172a;border-radius:16px;padding:24px 28px;' +
      'width:min(440px,92vw);box-shadow:0 24px 60px rgba(0,0,0,0.4);text-align:center;';

    const title = document.createElement('div');
    title.textContent = headingText || 'กำลังดึงรายวิชาและผลสอบจาก Moodle...';
    title.style.cssText = 'font-size:16px;font-weight:700;margin-bottom:8px;color:#1e293b;';

    const status = document.createElement('div');
    status.textContent = 'กำลังตรวจสอบรายวิชาที่ลงทะเบียน...';
    status.style.cssText = 'font-size:13px;color:#475569;margin-bottom:14px;min-height:20px;';

    const barTrack = document.createElement('div');
    barTrack.style.cssText =
      'height:8px;border-radius:999px;background:#e2e8f0;overflow:hidden;margin-bottom:10px;';

    const barFill = document.createElement('div');
    barFill.style.cssText =
      'height:100%;width:8%;border-radius:999px;background:linear-gradient(90deg,#4f46e5,#6366f1,#0ea5e9);' +
      'transition:width 0.25s ease;';
    barTrack.appendChild(barFill);

    const sub = document.createElement('div');
    sub.textContent = 'กรุณารอสักครู่ ระบบจะเปิดหน้า UTL e-Learning ให้อัตโนมัติ';
    sub.style.cssText = 'font-size:11px;color:#64748b;';

    box.appendChild(title);
    box.appendChild(status);
    box.appendChild(barTrack);
    box.appendChild(sub);
    wrap.appendChild(box);
    document.body.appendChild(wrap);

    return {
      update(msg, pct) {
        status.textContent = msg;
        if (typeof pct === 'number') {
          barFill.style.width = Math.max(5, Math.min(100, Math.round(pct))) + '%';
        }
      },
      remove() {
        if (wrap.parentNode) wrap.parentNode.removeChild(wrap);
      },
    };
  }

  function isLoginHtmlDoc(doc) {
    if (!doc) return false;
    const hasLogout = Boolean(doc.querySelector('a[href*="login/logout.php"]'));
    if (hasLogout) return false;
    return Boolean(doc.querySelector('form#login, form[action*="login/index.php"] input[name="password"]'));
  }

  async function fetchDocResult(url, timeoutMs, retries) {
    const ms = timeoutMs || FETCH_TIMEOUT_MS;
    const maxAttempts = (typeof retries === 'number' ? retries : 1) + 1;
    for (let attempt = 0; attempt < maxAttempts; attempt++) {
      const ctrl = typeof AbortController !== 'undefined' ? new AbortController() : null;
      const timer = ctrl ? setTimeout(() => ctrl.abort(), ms) : null;
      try {
        const res = await fetch(url, {
          credentials: 'same-origin',
          cache: 'no-store',
          signal: ctrl ? ctrl.signal : undefined,
        });
        if (!res.ok) {
          if (res.status >= 500 && attempt + 1 < maxAttempts) {
            await new Promise((r) => setTimeout(r, 250));
            continue;
          }
          return { ok: false, doc: null, status: res.status };
        }
        if (res.url && /\/login\/index\.php/i.test(res.url)) {
          return { ok: false, doc: null, isLogin: true };
        }
        const html = await res.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');
        if (isLoginHtmlDoc(doc)) {
          return { ok: false, doc: null, isLogin: true };
        }
        return { ok: true, doc };
      } catch (_err) {
        if (attempt + 1 < maxAttempts) {
          await new Promise((r) => setTimeout(r, 250));
          continue;
        }
        return { ok: false, doc: null, timedOut: true };
      } finally {
        if (timer) clearTimeout(timer);
      }
    }
    return { ok: false, doc: null };
  }

  async function fetchDoc(url, timeoutMs) {
    const res = await fetchDocResult(url, timeoutMs, 1);
    return res.ok ? res.doc : null;
  }

  function addCourseCandidate(courseMap, id, rawTitle, strict) {
    if (!id || !/^\d+$/.test(String(id)) || String(id) === '1') return;
    const text = cleanText(rawTitle);
    if (!text) return;

    const parsed = extractCodeAndTitle(text, id);
    if (!parsed) return;
    // ถ้าไม่ใช่หน้า profile/overview/my courses ให้ข้ามชื่อที่ไม่มีรหัสวิชา (ป้องกันเมนูปน)
    if (strict && parsed.code.startsWith('COURSE-')) return;

    const sid = String(id);
    const prev = courseMap.get(parsed.code);
    const ids = prev && Array.isArray(prev.ids) ? prev.ids.slice() : (prev && prev.id ? [String(prev.id)] : []);
    if (ids.indexOf(sid) === -1 && ids.length < MAX_IDS_PER_COURSE) {
      ids.push(sid);
    }
    const betterTitle =
      parsed.title && parsed.title !== parsed.code
        ? parsed.title
        : (prev && prev.title) || parsed.title || text;
    // ใช้ course id ที่มากสุด (มักเป็นคอร์สเวอร์ชันล่าสุด) เป็นหลัก แต่เก็บทุก id ไว้ดึงผลสอบด้วย
    const primaryId = prev && Number(prev.id) > Number(sid) ? String(prev.id) : sid;
    courseMap.set(parsed.code, {
      code: parsed.code,
      title: betterTitle,
      id: primaryId,
      ids,
    });
  }

  function collectCoursesFromDoc(doc, courseMap, overviewGrades, options) {
    if (!doc) return;
    const opts = options || {};
    const links = doc.querySelectorAll('a[href]');
    links.forEach((a) => {
      const href = a.getAttribute('href') || '';
      const cid = extractCourseIdFromHref(href);
      if (!cid) return;
      // ข้าม breadcrumb สั้นๆ หรือเมนูซ้ำที่ไม่ใช่รายวิชาจริง
      if (opts.strict && a.closest('nav.breadcrumb, .breadcrumb, .navbar')) return;
      const text = cleanText(a.getAttribute('title') || '') || cleanText(a.textContent);
      // ถ้า text ใน title ยาวกว่าและมีรหัสวิชาให้ใช้ title
      const innerText = cleanText(a.textContent);
      const chosen = /\([A-Za-z0-9_-]{4,}\)/.test(innerText) ? innerText : (text || innerText);
      addCourseCandidate(courseMap, cid, chosen, Boolean(opts.strict));
    });

    // อ่านคะแนนภาพรวมจากหน้า grade/report/overview/index.php (รองรับทั้ง <td> และ <th> และพารามิเตอร์ทุกแบบ)
    if (opts.isOverview && overviewGrades) {
      const rows = doc.querySelectorAll('table#overview-grade tbody tr, table.generaltable tbody tr');
      rows.forEach((tr) => {
        const a = tr.querySelector('a[href*="course/view.php"], a[href*="grade/report/user/index.php"], a[href*="course/user.php"]');
        if (!a) return;
        const cid = extractCourseIdFromHref(a.getAttribute('href') || '');
        const parsed = extractCodeAndTitle(cleanText(a.textContent), cid);
        if (!parsed) return;
        const cells = tr.querySelectorAll('td, th');
        if (cells.length >= 2) {
          let gradeText = '';
          for (let ci = cells.length - 1; ci >= 1; ci--) {
            const ct = cleanText(cells[ci].textContent);
            if (ct && ct !== '-' && /\d/.test(ct)) {
              gradeText = ct;
              break;
            }
          }
          if (gradeText) {
            const codeKey = normCode(parsed.code);
            overviewGrades.set(codeKey, {
              code: codeKey,
              quiz: parsed.title,
              date: '',
              year: '',
              grade: gradeText,
              courseId: cid,
            });
          }
        }
      });
    }
  }

  function extractEnFromProfileDoc(doc) {
    if (!doc) return '';
    // ค้นหาจากโปรไฟล์ เช่น "EN: 396315" หรือ "Employee Number" หรือ username 6 หลัก
    const bodyText = cleanText(doc.body ? doc.body.textContent : '');
    let m = bodyText.match(/(?:\bEN\b|Employee\s*(?:No|Number|ID)|รหัสพนักงาน)\s*[:#]?\s*(\d{5,8})\b/i);
    if (m) return m[1];
    // ดูจาก username / idnumber ในตารางรายละเอียดผู้ใช้
    const dds = doc.querySelectorAll('.profile_tree dd, dl dd');
    for (let i = 0; i < dds.length; i++) {
      const t = cleanText(dds[i].textContent);
      if (/^\d{6}$/.test(t)) return t;
    }
    return '';
  }

  function stripStatusPrefixes(txt) {
    let s = cleanText(txt);
    const re = /^(?:finished|submitted|completed|graded|in\s*progress|เสร็จสมบูรณ์|เสร็จสิ้น|แล้วเสร็จ|ทำเสร็จแล้ว|ทำเสร็จ|เสร็จเมื่อ|เสร็จ|ส่งแล้ว|ส่งเมื่อ|ให้คะแนนแล้ว|กำลังดำเนินการ)\s*[:\-–—]?\s*/i;
    for (let i = 0; i < 6; i++) {
      const next = s.replace(re, '').trim();
      if (next === s) break;
      s = next;
    }
    return s;
  }

  function extractMaxScoreFromQuizDoc(doc, thTexts) {
    if (Array.isArray(thTexts)) {
      for (let i = 0; i < thTexts.length; i++) {
        const m = thTexts[i].match(/\/\s*(\d+(?:\.\d+)?)/);
        if (m) {
          const d = parseFloat(m[1]);
          if (isFinite(d) && d > 0) return m[1];
        }
      }
    }
    if (!doc) return '';
    const feedbackEls = doc.querySelectorAll('#feedback, .quizinfo, [role="main"] h3, [role="main"] h2, [role="main"]');
    for (let i = 0; i < feedbackEls.length; i++) {
      const txt = cleanText(feedbackEls[i].textContent);
      if (!txt) continue;
      let m = txt.match(/(?:คะแนนสูงสุด|คะแนนสุดท้าย|คะแนนที่ได้|เกรดสูงสุด|highest\s*grade|final\s*grade|grade\s*reported)\s*[:：]?\s*-?\d+(?:\.\d+)?\s*\/\s*(\d+(?:\.\d+)?)/i);
      if (m) {
        const d = parseFloat(m[1]);
        if (isFinite(d) && d > 0) return m[1];
      }
      if (i < feedbackEls.length - 1) {
        m = txt.match(/\b\d+(?:\.\d+)?\s*\/\s*(\d+(?:\.\d+)?)\b/);
        if (m) {
          const d = parseFloat(m[1]);
          if (isFinite(d) && d > 0) return m[1];
        }
      }
    }
    return '';
  }

  function extractFinalGradeSummaryFromQuizDoc(doc) {
    if (!doc) return '';
    const els = doc.querySelectorAll('#feedback, .quizinfo, [role="main"] h3, [role="main"] h2, [role="main"] p');
    for (let i = 0; i < els.length; i++) {
      const txt = cleanText(els[i].textContent);
      if (!txt) continue;
      let m = txt.match(/(?:คะแนนสูงสุด|คะแนนสุดท้าย|คะแนนที่ได้|เกรดสูงสุด|highest\s*grade|final\s*grade|your\s+final\s+grade[^0-9]{0,25}|grade\s*reported)[^0-9\-]{0,25}(-?\d+(?:\.\d+)?)\s*(?:\/|out\s+of|จาก(?:คะแนนเต็ม)?|เต็ม)\s*(\d+(?:\.\d+)?)/i);
      if (m) {
        const d = parseFloat(m[2]);
        if (isFinite(d) && d > 0) return m[1] + ' / ' + m[2];
      }
      m = txt.match(/(?:คะแนนสูงสุด|คะแนนสุดท้าย|คะแนนที่ได้|เกรดสูงสุด|highest\s*grade|final\s*grade|your\s+final\s+grade[^0-9]{0,25})[^0-9\-]{0,25}(-?\d+(?:\.\d+)?)\s*%/i);
      if (m) {
        return m[1] + '%';
      }
    }
    return '';
  }

  function parseAttemptDateTs(str) {
    if (!str) return 0;
    const s = stripStatusPrefixes(str).replace(/(\d{1,2}:\d{2})(am|pm)\b/gi, '$1 $2');
    const direct = Date.parse(s);
    if (!isNaN(direct)) {
      const d = new Date(direct);
      if (d.getFullYear() >= 2500) d.setFullYear(d.getFullYear() - 543);
      return d.getTime();
    }
    const tm = s.match(/(\d{1,2}):(\d{2})\s*(am|pm)?/i);
    let h = tm ? parseInt(tm[1], 10) : 0;
    const min = tm ? parseInt(tm[2], 10) : 0;
    const ap = tm && tm[3] ? tm[3].toLowerCase() : '';
    if (ap === 'pm' && h < 12) h += 12;
    if (ap === 'am' && h === 12) h = 0;
    const thMonths = { 'ม.ค.':0,'มกราคม':0,'ก.พ.':1,'กุมภาพันธ์':1,'มี.ค.':2,'มีนาคม':2,'เม.ย.':3,'เมษายน':3,'พ.ค.':4,'พฤษภาคม':4,'มิ.ย.':5,'มิถุนายน':5,'ก.ค.':6,'กรกฎาคม':6,'ส.ค.':7,'สิงหาคม':7,'ก.ย.':8,'กันยายน':8,'ต.ค.':9,'ตุลาคม':9,'พ.ย.':10,'พฤศจิกายน':10,'ธ.ค.':11,'ธันวาคม':11 };
    for (const label in thMonths) {
      if (s.indexOf(label) !== -1) {
        const m = s.match(new RegExp('(\\d{1,2})\\s*' + label.replace('.', '\\.') + '\\s*(\\d{4})'));
        if (m) {
          let y = parseInt(m[2], 10);
          if (y >= 2500) y -= 543;
          return new Date(y, thMonths[label], parseInt(m[1], 10), h, min).getTime();
        }
      }
    }
    const enMonths = { jan:0,january:0,feb:1,february:1,mar:2,march:2,apr:3,april:3,may:4,jun:5,june:5,jul:6,july:6,aug:7,august:7,sep:8,sept:8,september:8,oct:9,october:9,nov:10,november:10,dec:11,december:11 };
    const low = s.toLowerCase();
    for (const label in enMonths) {
      const m = low.match(new RegExp('(\\d{1,2})\\s+' + label + '[a-z]*\\s+(\\d{4})'));
      if (m) {
        let y = parseInt(m[2], 10);
        if (y >= 2500) y -= 543;
        return new Date(y, enMonths[label], parseInt(m[1], 10), h, min).getTime();
      }
    }
    const num = s.match(/(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/);
    if (num) {
      let y = parseInt(num[3], 10);
      if (y >= 2400) y -= 543;
      const mo = parseInt(num[2], 10) - 1;
      const da = parseInt(num[1], 10);
      if (mo >= 0 && mo <= 11 && da >= 1 && da <= 31) {
        return new Date(y, mo, da, h, min).getTime();
      }
    }
    return 0;
  }

  function parseQuizAttemptsFromDoc(doc, code, fallbackQuizTitle) {
    const out = [];
    if (!doc) return out;
    const heading = doc.querySelector('#page-header h1, .page-header-headings h1, [role="main"] h2, [role="main"] h1');
    const quizTitle = cleanText(heading ? heading.textContent : '') || fallbackQuizTitle || code;

    let attemptTable = doc.querySelector('table.quizattemptsummary');
    let rows = attemptTable ? attemptTable.querySelectorAll('tbody tr') : [];
    if (rows.length === 0) {
      const tables = doc.querySelectorAll('table.generaltable');
      for (let t = 0; t < tables.length; t++) {
        const candidateRows = tables[t].querySelectorAll('tbody tr');
        let hit = false;
        for (let r = 0; r < candidateRows.length; r++) {
          const rowTxt = cleanText(candidateRows[r].textContent);
          if (/(เสร็จสิ้น|เสร็จสมบูรณ์|แล้วเสร็จ|ทำเสร็จ|ส่งแล้ว|ให้คะแนนแล้ว|finished|submitted|completed|graded)/i.test(rowTxt) && /\d{4}/.test(rowTxt)) {
            hit = true;
            break;
          }
        }
        if (hit) {
          attemptTable = tables[t];
          rows = candidateRows;
          break;
        }
      }
    }

    if (rows.length === 0) {
      // Fallback: กรณีครูตั้งค่าซ่อนตารางประวัติการสอบ แต่แสดงข้อความ "คะแนนสูงสุด / Your final grade"
      const summaryGrade = extractFinalGradeSummaryFromQuizDoc(doc);
      if (summaryGrade) {
        out.push({
          code: normCode(code),
          quiz: quizTitle,
          date: '',
          year: '',
          grade: summaryGrade,
        });
      }
      return out;
    }

    // หา index ของคอลัมน์จาก thead (หรือแถวแรกที่มี th) เพื่อรองรับทั้ง Moodle ภาษาไทยและอังกฤษ
    let thEls = attemptTable ? Array.from(attemptTable.querySelectorAll('thead th')) : [];
    if (thEls.length === 0 && attemptTable) {
      const firstTr = attemptTable.querySelector('tr');
      if (firstTr) thEls = Array.from(firstTr.querySelectorAll('th'));
    }
    const ths = thEls.map((th) => cleanText(th.textContent).toLowerCase());
    let stateIdx = -1;
    const gradeCols = [];
    const colMaxScores = {};
    ths.forEach((h, i) => {
      if (stateIdx === -1 && /(state|status|สถานะ|submitted|เสร็จ)/i.test(h)) stateIdx = i;
      if (/(grade|mark|score|คะแนน|เกรด)/i.test(h)) {
        gradeCols.push({ idx: i, isGrade: /(grade|เกรด)/i.test(h) });
      }
      const mm = h.match(/\/\s*(\d+(?:\.\d+)?)/);
      if (mm) {
        const dv = parseFloat(mm[1]);
        if (isFinite(dv) && dv > 0) colMaxScores[i] = mm[1];
      }
    });
    // ให้ความสำคัญคอลัมน์ Grade/เกรด ก่อน Marks (ถ้ามีทั้ง 2 คอลัมน์)
    gradeCols.sort((a, b) => (a.isGrade === b.isGrade ? a.idx - b.idx : (a.isGrade ? -1 : 1)));

    const fallbackMaxScore = extractMaxScoreFromQuizDoc(doc, ths);

    Array.from(rows).forEach((tr) => {
      const cells = Array.from(tr.querySelectorAll('td, th'));
      if (cells.length < 2) return;
      // ข้ามแถวหัวตารางที่ไม่มี <td> เลย
      if (!tr.querySelector('td')) return;
      const texts = cells.map((c) => cleanText(c.textContent));

      // หาวันที่ส่งข้อสอบจากข้อความในคอลัมน์สถานะ (ตัดคำนำหน้าซ้อนเช่น "เสร็จสิ้น Submitted ")
      let dateText = '';
      if (stateIdx >= 0 && texts[stateIdx]) {
        const candidate = stripStatusPrefixes(texts[stateIdx]);
        if (/\d{4}/.test(candidate)) dateText = candidate;
      }
      if (!dateText) {
        for (let i = 0; i < texts.length; i++) {
          if (/\d{4}/.test(texts[i]) && /(\d{1,2}:\d{2}|am|pm|ม\.ค\.|ก\.พ\.|มี\.ค\.|เม\.ย\.|พ\.ค\.|มิ\.ย\.|ก\.ค\.|ส\.ค\.|ก\.ย\.|ต\.ค\.|พ\.ย\.|ธ\.ค\.|jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)/i.test(texts[i])) {
            dateText = stripStatusPrefixes(texts[i]);
            break;
          }
        }
      }

      // หาคะแนนโดยจับคู่คะแนนเต็มของคอลัมน์เดียวกันก่อน (กันสับสนระหว่าง Marks / 20 กับ Grade / 100)
      let gradeText = '';
      let matchedColMax = '';
      for (let gi = 0; gi < gradeCols.length; gi++) {
        const colIdx = gradeCols[gi].idx;
        if (texts[colIdx] && /\d/.test(texts[colIdx])) {
          gradeText = texts[colIdx];
          matchedColMax = colMaxScores[colIdx] || '';
          break;
        }
      }
      if (!gradeText) {
        for (let i = texts.length - 1; i >= 0; i--) {
          if (/^\d+(?:\.\d+)?\s*(?:\/\s*\d+(?:\.\d+)?|%)$/.test(texts[i])) {
            gradeText = texts[i];
            matchedColMax = colMaxScores[i] || '';
            break;
          }
        }
      }
      if (!gradeText && fallbackMaxScore) {
        for (let i = texts.length - 1; i >= 0; i--) {
          if (/^\d+\.\d+$/.test(texts[i])) {
            gradeText = texts[i];
            matchedColMax = colMaxScores[i] || '';
            break;
          }
        }
      }

      const maxScore = matchedColMax || fallbackMaxScore;
      if (gradeText) {
        gradeText = normalizeGradeText(gradeText);
        if (/^-?\d+(?:\.\d+)?$/.test(gradeText) && maxScore) {
          const n = parseFloat(gradeText);
          const d = parseFloat(maxScore);
          if (isFinite(n) && isFinite(d) && d > 0 && n <= d * 1.05) {
            gradeText = gradeText + ' / ' + maxScore;
          }
        }
      }

      if (!gradeText && !dateText) return;
      // ข้าม attempt ที่ยังทำไม่เสร็จ (In progress) ถ้าไม่มีคะแนน
      if (/in progress|กำลังดำเนินการ/i.test(texts.join(' ')) && !gradeText) return;

      const ym = dateText.match(/\b(20\d{2}|25\d{2})\b/);
      let year = '';
      if (ym) {
        let y = parseInt(ym[1], 10);
        if (y >= 2500) y -= 543;
        year = String(y);
      }

      out.push({
        code: normCode(code),
        quiz: quizTitle,
        date: dateText,
        year,
        grade: gradeText,
      });
    });

    if (out.length === 0) {
      const summaryGrade = extractFinalGradeSummaryFromQuizDoc(doc);
      if (summaryGrade) {
        out.push({
          code: normCode(code),
          quiz: quizTitle,
          date: '',
          year: '',
          grade: summaryGrade,
        });
      }
    }

    return out;
  }

  function parseUserGradeReportFromDoc(doc, code, fallbackTitle) {
    const out = [];
    if (!doc) return out;
    const rows = doc.querySelectorAll('table.user-grade tbody tr, table.generaltable tbody tr');
    let courseTotalItem = null;
    rows.forEach((tr) => {
      const itemCell = tr.querySelector('th.column-itemname, td.column-itemname, th:first-child');
      const gradeCell = tr.querySelector('td.column-grade');
      const rangeCell = tr.querySelector('td.column-range');
      const pctCell = tr.querySelector('td.column-percentage');
      if (!gradeCell && !pctCell) return;

      const itemName = cleanText(itemCell ? itemCell.textContent : '') || fallbackTitle || code;
      const pctTxt = cleanText(pctCell ? pctCell.textContent : '');
      const gradeTxt = cleanText(gradeCell ? gradeCell.textContent : '');
      const rangeTxt = cleanText(rangeCell ? rangeCell.textContent : '');

      let resolved = '';
      if (pctTxt && pctTxt !== '-' && /\d/.test(pctTxt)) {
        const pm = pctTxt.match(/(-?\d+(?:\.\d+)?)\s*%/);
        if (pm) resolved = pm[1] + '%';
      }
      if (!resolved && gradeTxt && gradeTxt !== '-' && /\d/.test(gradeTxt)) {
        const gm = gradeTxt.match(/(-?\d+(?:\.\d+)?)/);
        const rm = rangeTxt.match(/[–\-]\s*(\d+(?:\.\d+)?)/);
        if (gm && rm && parseFloat(rm[1]) > 0) {
          resolved = gm[1] + ' / ' + rm[1];
        } else if (gm) {
          resolved = normalizeGradeText(gradeTxt);
        }
      }
      if (!resolved) return;

      const isTotal = tr.classList.contains('courseitem') || /course\s*total|รวมของรายวิชา|คะแนนรวม/i.test(itemName);
      const entry = {
        code: normCode(code),
        quiz: isTotal ? (fallbackTitle || code) : itemName,
        date: '',
        year: '',
        grade: resolved,
      };
      if (isTotal) {
        courseTotalItem = entry;
      } else {
        out.push(entry);
      }
    });
    if (out.length === 0 && courseTotalItem) {
      out.push(courseTotalItem);
    }
    return out;
  }

  function loadQuizMapCache() {
    try {
      const raw = JSON.parse(localStorage.getItem(QUIZ_MAP_CACHE_KEY) || 'null');
      return raw && typeof raw === 'object' ? raw : {};
    } catch (_err) {
      return {};
    }
  }

  function saveQuizMapCache(mapObj) {
    try {
      localStorage.setItem(QUIZ_MAP_CACHE_KEY, JSON.stringify(mapObj));
    } catch (_err) {}
  }

  function loadFullCache(uid) {
    if (!uid) return { overview: {}, attempts: {}, checkedAt: {} };
    try {
      const raw = JSON.parse(localStorage.getItem(FULL_CACHE_PREFIX + uid) || 'null');
      if (!raw || typeof raw !== 'object') return { overview: {}, attempts: {}, checkedAt: {} };
      return {
        overview: raw.overview && typeof raw.overview === 'object' ? raw.overview : {},
        attempts: raw.attempts && typeof raw.attempts === 'object' ? raw.attempts : {},
        checkedAt: raw.checkedAt && typeof raw.checkedAt === 'object' ? raw.checkedAt : {},
      };
    } catch (_err) {
      return { overview: {}, attempts: {}, checkedAt: {} };
    }
  }

  function saveFullCache(uid, cacheObj) {
    if (!uid) return;
    try {
      localStorage.setItem(FULL_CACHE_PREFIX + uid, JSON.stringify(cacheObj));
      localStorage.setItem(SYNCED_UID_PREFIX + uid, String(Date.now()));
    } catch (_err) {}
  }

  function looksLikeIndexGradeCell(txt) {
    const s = cleanText(txt);
    if (!s || s === '-' || !/\d/.test(s)) return false;
    // กันคอลัมน์วันที่/เวลา เช่น "31 December 2026, 7:38AM"
    if (/(20\d{2}|25\d{2}|\d{1,2}:\d{2}|am|pm|ม\.ค\.|ก\.พ\.|มี\.ค\.|เม\.ย\.|พ\.ค\.|มิ\.ย\.|ก\.ค\.|ส\.ค\.|ก\.ย\.|ต\.ค\.|พ\.ย\.|ธ\.ค\.|jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)/i.test(s)) {
      return false;
    }
    return /^-?\d+(?:\.\d+)?(?:\s*(?:\/|out\s+of|จาก(?:คะแนนเต็ม)?|เต็ม)\s*\d+(?:\.\d+)?|\s*%)?$/i.test(s);
  }

  function collectQuizLinksFromDoc(doc, courseTitle, seenQuizIds, quizLinks, isQuizIndexPage) {
    if (!doc) return;
    // ถ้าเป็นหน้า mod/quiz/index.php ให้ตรวจคอลัมน์ Grade ของตารางเพื่อรู้ทันทีว่าห้องไหนที่พนักงานคนนี้สอบไปแล้ว
    const tableGradeColMap = new WeakMap();
    if (isQuizIndexPage) {
      doc.querySelectorAll('table').forEach((tbl) => {
        const ths = Array.from(tbl.querySelectorAll('thead th, tr:first-child th'));
        let gIdx = -1;
        ths.forEach((th, i) => {
          const h = cleanText(th.textContent).toLowerCase();
          if (gIdx === -1 && /(grade|mark|score|คะแนน|เกรด)/i.test(h)) gIdx = i;
        });
        tableGradeColMap.set(tbl, gIdx);
      });
    }

    const anchors = doc.querySelectorAll('a[href]');
    anchors.forEach((a) => {
      const href = String(a.getAttribute('href') || '').trim();
      if (!href) return;
      let m = null;
      if (/mod\/quiz\/view\.php/i.test(href)) {
        m = href.match(/[?&]id=(\d+)/);
      } else if (isQuizIndexPage && /^(?:\.\/)?view\.php\?/i.test(href)) {
        // สำคัญมาก: หน้า /mod/quiz/index.php ของ Moodle ใช้ลิงก์แบบ relative "view.php?id=..."
        m = href.match(/[?&]id=(\d+)/);
      }
      if (!m || seenQuizIds.has(m[1])) return;
      seenQuizIds.add(m[1]);

      let hasGrade = false;
      if (isQuizIndexPage && a.closest) {
        const tr = a.closest('tr');
        const tbl = a.closest('table');
        if (tr) {
          const cells = Array.from(tr.querySelectorAll('td, th'));
          const gIdx = tbl && tableGradeColMap.has(tbl) ? tableGradeColMap.get(tbl) : -1;
          if (gIdx >= 0 && cells[gIdx]) {
            if (looksLikeIndexGradeCell(cells[gIdx].textContent)) hasGrade = true;
          } else {
            const linkCell = a.closest('td, th');
            const linkCellIdx = linkCell ? cells.indexOf(linkCell) : 0;
            for (let ci = cells.length - 1; ci > linkCellIdx; ci--) {
              if (looksLikeIndexGradeCell(cells[ci].textContent)) {
                hasGrade = true;
                break;
              }
            }
          }
        }
      }

      quizLinks.push({
        id: m[1],
        url: MOODLE_BASE + '/mod/quiz/view.php?id=' + m[1],
        title: cleanText(a.textContent) || courseTitle,
        hasGrade,
      });
    });
  }

  function extractGradedQuizLinksFromUserGradeDoc(doc, courseTitle) {
    const out = [];
    if (!doc) return out;
    const seen = new Set();
    const rows = doc.querySelectorAll('table.user-grade tbody tr, table.generaltable tbody tr');
    rows.forEach((tr) => {
      const gradeCell = tr.querySelector('td.column-grade');
      const pctCell = tr.querySelector('td.column-percentage');
      const gradeTxt = cleanText(gradeCell ? gradeCell.textContent : '');
      const pctTxt = cleanText(pctCell ? pctCell.textContent : '');
      const hasScore = (gradeTxt && gradeTxt !== '-' && /\d/.test(gradeTxt)) || (pctTxt && pctTxt !== '-' && /\d/.test(pctTxt));
      if (!hasScore) return;
      const a = tr.querySelector('a[href*="mod/quiz/view.php"]');
      if (!a) return;
      const href = String(a.getAttribute('href') || '').trim();
      const m = href.match(/[?&]id=(\d+)/);
      if (!m || seen.has(m[1])) return;
      seen.add(m[1]);
      out.push({
        id: m[1],
        url: MOODLE_BASE + '/mod/quiz/view.php?id=' + m[1],
        title: cleanText(a.textContent) || courseTitle,
        hasGrade: true,
      });
    });
    return out;
  }

  async function fetchSingleCourseIdExams(courseCode, courseTitle, courseId, overviewGrades, quizMapCache, forceFresh) {
    const results = [];
    const seenQuizIds = new Set();
    let quizLinks = [];
    const qMap = quizMapCache || null;
    const cachedEntry = !forceFresh && qMap && qMap[courseId];
    const now = Date.now();
    let usedCache = false;
    let hadError = false;
    let cachedUserGradeDoc = null;

    // ใช้ quizMapCache เฉพาะคอร์สทั่วไปที่มี 1-3 ห้องสอบเท่านั้น (คอร์สที่มีหลายห้องสอบ เช่น 15-50 ห้อง ต้องดูรายชื่อคะแนนเฉพาะคนจาก mod/quiz/index.php)
    if (cachedEntry && !cachedEntry.multi && Array.isArray(cachedEntry.q)) {
      if (cachedEntry.q.length === 0) {
        if (now - (cachedEntry.t || 0) < EMPTY_QUIZ_TTL_MS) {
          usedCache = true;
        }
      } else if (cachedEntry.q.length <= MAX_SIMPLE_QUIZ_CACHE) {
        quizLinks = cachedEntry.q.map((item) => ({
          id: String(item.id),
          url: MOODLE_BASE + '/mod/quiz/view.php?id=' + item.id,
          title: item.title || courseTitle,
          hasGrade: false,
        }));
        usedCache = true;
      }
    }

    if (!usedCache) {
      const quizIndexRes = await fetchDocResult(MOODLE_BASE + '/mod/quiz/index.php?id=' + encodeURIComponent(courseId));
      if (quizIndexRes.ok && quizIndexRes.doc) {
        collectQuizLinksFromDoc(quizIndexRes.doc, courseTitle, seenQuizIds, quizLinks, true);
      } else {
        hadError = true;
      }

      // ถ้าไม่พบลิงก์ quiz จาก mod/quiz/index.php (ไม่ว่าโหลดพลาดหรือไม่มีในตาราง) ให้ตรวจ course/view.php เสมอ
      let courseRes = null;
      if (quizLinks.length === 0) {
        courseRes = await fetchDocResult(MOODLE_BASE + '/course/view.php?id=' + encodeURIComponent(courseId));
        if (courseRes.ok && courseRes.doc) {
          collectQuizLinksFromDoc(courseRes.doc, courseTitle, seenQuizIds, quizLinks, false);
          hadError = false;
        } else {
          hadError = true;
        }
      }

      // แคชเฉพาะคอร์สขนาดเล็ก (1-3 ห้อง), คอร์สหลายห้องทำเครื่องหมาย multi=true เพื่อไม่ให้ตัดห้องสอบ #5 เป็นต้นไปทิ้ง
      if (qMap) {
        if (quizLinks.length > MAX_SIMPLE_QUIZ_CACHE) {
          qMap[courseId] = { t: now, multi: true };
        } else if (quizLinks.length > 0) {
          qMap[courseId] = {
            t: now,
            q: quizLinks.map((q) => ({ id: q.id, title: q.title })),
          };
        } else if (quizIndexRes.ok && courseRes && courseRes.ok) {
          qMap[courseId] = { t: now, q: [] };
        }
      }
    }

    // เลือกห้องสอบที่จะเข้าไปดึงประวัติอย่างฉลาด:
    // 1) ถ้ามีไม่เกิน 6 ห้อง: ดึงครบทุกห้อง (เอาห้องที่มีคะแนนขึ้นก่อน)
    // 2) ถ้ามีมากกว่า 6 ห้อง (เช่น LZST1010 ที่มี 15-40 ห้องแยกตามไลน์/ลูกค้า):
    //    - ดึงเฉพาะห้องที่มีคะแนนในตาราง mod/quiz/index.php ทุกห้อง (สูงสุด 20 ห้อง ไม่ตัดทิ้งที่ 4!)
    //    - ถ้าตาราง mod/quiz/index.php ไม่มีคะแนน ให้ดูจาก grade/report/user/index.php (1 request) เพื่อชี้เป้าลิงก์ห้องสอบที่มีคะแนนจริง!
    let toVisit = [];
    if (quizLinks.length <= MAX_DIRECT_QUIZZES_PER_COURSE) {
      const graded = quizLinks.filter((q) => q.hasGrade);
      const rest = quizLinks.filter((q) => !q.hasGrade);
      toVisit = graded.concat(rest);
    } else {
      const graded = quizLinks.filter((q) => q.hasGrade);
      if (graded.length > 0) {
        toVisit = graded.slice(0, MAX_GRADED_QUIZZES_PER_COURSE);
      } else {
        const ugRes = await fetchDocResult(MOODLE_BASE + '/grade/report/user/index.php?id=' + encodeURIComponent(courseId));
        if (ugRes.ok && ugRes.doc) {
          cachedUserGradeDoc = ugRes.doc;
          const gradedFromReport = extractGradedQuizLinksFromUserGradeDoc(ugRes.doc, courseTitle);
          if (gradedFromReport.length > 0) {
            toVisit = gradedFromReport.slice(0, MAX_GRADED_QUIZZES_PER_COURSE);
          }
        }
        if (toVisit.length === 0) {
          toVisit = quizLinks.slice(0, MAX_FALLBACK_QUIZZES_PER_COURSE);
        }
      }
    }

    if (toVisit.length > 0) {
      // ดึงหน้า quiz ทีละห้องภายในคอร์ส (ไม่ซ้อน concurrency เพิ่ม ลด PHP session lock บน Moodle)
      let anyLoaded = false;
      for (let idx = 0; idx < toVisit.length; idx++) {
        const qRes = await fetchDocResult(toVisit[idx].url);
        if (!qRes.ok || !qRes.doc) {
          hadError = true;
          continue;
        }
        anyLoaded = true;
        const attempts = parseQuizAttemptsFromDoc(qRes.doc, courseCode, toVisit[idx].title);
        attempts.forEach((att) => results.push(att));
      }
      // ถ้าใช้ cache quizMap แล้วโหลดไม่ติดเลย ลองเคลียร์ cache และดึงใหม่ 1 รอบเผื่อรหัส quiz เปลี่ยน
      if (usedCache && !anyLoaded && qMap) {
        delete qMap[courseId];
        hadError = true;
      }
    }

    // Fallback: ถ้ายังไม่พบผลสอบจาก mod/quiz แต่คอร์สนี้ไม่มี quiz (เช่น SCORM/H5P) หรือมีหลายห้อง/มีคะแนนใน overview ให้ดึงจาก grade/report/user/index.php
    const ov = overviewGrades.get(normCode(courseCode));
    if (results.length === 0 && (toVisit.length === 0 || quizLinks.length > MAX_DIRECT_QUIZZES_PER_COURSE || ov)) {
      let ugDoc = cachedUserGradeDoc;
      if (!ugDoc) {
        const userGradeRes = await fetchDocResult(MOODLE_BASE + '/grade/report/user/index.php?id=' + encodeURIComponent(courseId));
        if (userGradeRes.ok && userGradeRes.doc) ugDoc = userGradeRes.doc;
      }
      if (ugDoc) {
        const gItems = parseUserGradeReportFromDoc(ugDoc, courseCode, courseTitle);
        gItems.forEach((gi) => results.push(gi));
      }
    }

    return { exams: results, ok: !hadError };
  }

  function getExamLookbackCutoffTs() {
    const now = new Date();
    const d = new Date(now.getFullYear(), now.getMonth() - EXAM_LOOKBACK_MONTHS, 1, now.getHours(), now.getMinutes(), now.getSeconds(), now.getMilliseconds());
    const maxDay = new Date(d.getFullYear(), d.getMonth() + 1, 0).getDate();
    d.setDate(Math.min(now.getDate(), maxDay));
    return d.getTime();
  }

  function isWithinExamLookback(ex, cutoffTs) {
    if (!ex) return false;
    const ts = parseAttemptDateTs(ex.date);
    return ts > 0 && ts >= (cutoffTs || getExamLookbackCutoffTs());
  }

  async function fetchCourseExams(course, overviewGrades, quizMapCache, forceFresh) {
    const codeKey = normCode(course.code);
    const ids = Array.isArray(course.ids) && course.ids.length > 0 ? course.ids : (course.id ? [String(course.id)] : []);
    const cutoffTs = getExamLookbackCutoffTs();
    const allResults = [];
    let allOk = true;

    for (let i = 0; i < ids.length; i++) {
      const res = await fetchSingleCourseIdExams(codeKey, course.title, ids[i], overviewGrades, quizMapCache, forceFresh);
      if (!res.ok) allOk = false;
      res.exams.forEach((ex) => {
        if (isWithinExamLookback(ex, cutoffTs)) allResults.push(ex);
      });
    }

    // ไม่ดึง overviewGrades ที่ไม่มีวันที่มาทดแทน เพื่อไม่ให้คะแนนเก่าเกิน 5 เดือนแสดงผลแทน "ยังไม่สอบ"
    return { exams: allResults, ok: allOk };
  }

  async function runPool(items, concurrency, worker) {
    let idx = 0;
    const runners = [];
    const count = Math.min(concurrency, items.length);
    for (let r = 0; r < count; r++) {
      runners.push(
        (async () => {
          while (idx < items.length) {
            const current = idx++;
            try {
              await worker(items[current], current);
            } catch (_err) {}
          }
        })()
      );
    }
    await Promise.all(runners);
  }

  function buildDestinationUrl(uid, en, user, courses, exams, opts) {
    const o = opts || {};
    const params = new URLSearchParams();
    if (uid) params.set('uid', uid);
    if (en) params.set('en', en);
    if (user) params.set('user', user);
    if (o.syncMode) params.set('sync', o.syncMode);
    if (o.forceFresh) params.set('resync', '1');
    if (o.partialReplace) params.set('replace', '1');

    if (courses.length > 0) {
      const compactCourses = courses.map((c) => [c.code, c.title, c.id]);
      params.set('courses', JSON.stringify(compactCourses));
    }

    // Deduplicate exams and keep only attempts within the last 5 months so latest results are never truncated out
    const cutoffTs = getExamLookbackCutoffTs();
    const seen = new Set();
    const dedupExams = [];
    exams.forEach((ex) => {
      if (!isWithinExamLookback(ex, cutoffTs)) return;
      const k = `${normCode(ex.code)}|${cleanText(ex.quiz)}|${cleanText(ex.date)}|${cleanText(ex.grade)}`;
      if (seen.has(k)) return;
      seen.add(k);
      dedupExams.push(ex);
    });

    const sortByNewest = (list) =>
      list.slice().sort((a, b) => parseAttemptDateTs(b.date) - parseAttemptDateTs(a.date));

    const keepLatestPerCourse = (list, limitPerCourse) => {
      const counts = {};
      const out = [];
      sortByNewest(list).forEach((ex) => {
        const c = normCode(ex.code);
        counts[c] = (counts[c] || 0) + 1;
        if (counts[c] <= limitPerCourse) out.push(ex);
      });
      return out;
    };

    if (dedupExams.length > 0) {
      let chosen = sortByNewest(dedupExams);
      params.set('exams', JSON.stringify(chosen));
      if (params.toString().length > MAX_HASH_LENGTH) {
        chosen = keepLatestPerCourse(chosen, MAX_ATTEMPTS_PER_COURSE_ON_TRIM);
        params.set('exams', JSON.stringify(chosen));
      }
      if (params.toString().length > MAX_HASH_LENGTH) {
        chosen = keepLatestPerCourse(chosen, 1);
        params.set('exams', JSON.stringify(chosen));
      }
      // กันกรณี hash ยังยาวเกินขีดจำกัดของเบราว์เซอร์ (เรียงใหม่ล่าสุดไว้หน้าสุดก่อนตัด)
      while (params.toString().length > MAX_HASH_LENGTH && chosen.length > 10) {
        chosen = chosen.slice(0, Math.floor(chosen.length * 0.85));
        params.set('exams', JSON.stringify(chosen));
      }
    }

    // ส่งผ่าน #hash เพื่อให้รองรับรายวิชา/ผลสอบจำนวนมากได้โดยไม่ติด 414 Request-URI Too Long บน Apache 2.0.59
    return EXAM_DASHBOARD_URL + '#' + params.toString();
  }

  function findCurrentCourseId() {
    const links = document.querySelectorAll(
      'nav.breadcrumb a[href*="/course/view.php?id="], .breadcrumb a[href*="/course/view.php?id="], a[href*="/course/view.php?id="]'
    );
    for (let i = 0; i < links.length; i++) {
      const cid = extractCourseIdFromHref(links[i].getAttribute('href') || '');
      if (cid && cid !== '1') return cid;
    }
    return '';
  }

  function isQuizConfirmSubmitText(text) {
    const t = cleanText(text).toLowerCase();
    if (!t) return false;
    return (
      t.includes('ส่งคำตอบแล้วสิ้นสุด') ||
      t.includes('ส่งคำตอบทั้งหมดและสิ้นสุด') ||
      t.includes('ส่งคำตอบและสิ้นสุด') ||
      t.includes('ส่งคำตอบทั้งหมดและจบ') ||
      t.includes('ส่งคำตอบและจบ') ||
      t.includes('จบการทำแบบทดสอบ') ||
      t.includes('สิ้นสุดการทำแบบทดสอบ') ||
      t.includes('ส่งคำตอบทั้งหมด') ||
      t.includes('ส่งข้อสอบ') ||
      t.includes('submit all and finish') ||
      t.includes('submit and finish') ||
      t.includes('finish attempt')
    );
  }

  function isDialogConfirmText(text) {
    const t = cleanText(text).toLowerCase();
    if (!t) return false;
    if (isQuizConfirmSubmitText(t)) return true;
    return /^(ยืนยัน|ตกลง|ใช่|ส่งคำตอบ|ส่ง|ok|yes|confirm|submit|finish)$/i.test(t);
  }

  function isCancelText(text) {
    const t = cleanText(text).toLowerCase();
    if (!t) return false;
    return (
      t === 'ยกเลิก' ||
      t === 'cancel' ||
      t === 'ไม่' ||
      t === 'no' ||
      t.includes('return to attempt') ||
      t.includes('กลับไปทำแบบทดสอบ')
    );
  }

  function markAfterSubmit() {
    const nowStr = String(Date.now());
    const cid = findCurrentCourseId();
    try {
      sessionStorage.setItem(AFTER_SUBMIT_KEY, '1');
      sessionStorage.setItem(SUBMIT_TS_KEY, nowStr);
      if (cid) sessionStorage.setItem(SUBMIT_COURSE_KEY, cid);
    } catch (_err) {}
    try {
      localStorage.setItem(AFTER_SUBMIT_KEY, '1');
      localStorage.setItem(SUBMIT_TS_KEY, nowStr);
      if (cid) localStorage.setItem(SUBMIT_COURSE_KEY, cid);
    } catch (_err) {}
  }

  function readAfterSubmitState() {
    let flag = '';
    let ts = 0;
    let cid = '';
    try {
      flag = sessionStorage.getItem(AFTER_SUBMIT_KEY) || '';
      ts = parseInt(sessionStorage.getItem(SUBMIT_TS_KEY) || '0', 10) || 0;
      cid = sessionStorage.getItem(SUBMIT_COURSE_KEY) || '';
    } catch (_err) {}
    if (flag !== '1' || !ts) {
      try {
        const lFlag = localStorage.getItem(AFTER_SUBMIT_KEY) || '';
        const lTs = parseInt(localStorage.getItem(SUBMIT_TS_KEY) || '0', 10) || 0;
        const lCid = localStorage.getItem(SUBMIT_COURSE_KEY) || '';
        if (lFlag === '1' && lTs > ts) {
          flag = lFlag;
          ts = lTs;
          cid = cid || lCid;
        }
      } catch (_err) {}
    }
    return { flag, ts, cid: cid || findCurrentCourseId() };
  }

  function clearAfterSubmit() {
    try {
      sessionStorage.removeItem(AFTER_SUBMIT_KEY);
      sessionStorage.removeItem(SUBMIT_TS_KEY);
      sessionStorage.removeItem(SUBMIT_COURSE_KEY);
    } catch (_err) {}
    try {
      localStorage.removeItem(AFTER_SUBMIT_KEY);
      localStorage.removeItem(SUBMIT_TS_KEY);
      localStorage.removeItem(SUBMIT_COURSE_KEY);
    } catch (_err) {}
  }

  function buildAutoSentSig(uid, code, count, newestExam) {
    if (!uid || !code || !newestExam) return '';
    return [
      String(uid),
      normCode(code),
      String(count || 0),
      cleanText(newestExam.date || ''),
      cleanText(newestExam.grade || ''),
    ].join('|');
  }

  function getLastAutoSentSig() {
    try {
      return localStorage.getItem(LAST_AUTO_SENT_SIG_KEY) || sessionStorage.getItem(LAST_AUTO_SENT_SIG_KEY) || '';
    } catch (_err) {
      return '';
    }
  }

  function saveLastAutoSentSig(sig) {
    if (!sig) return;
    try { localStorage.setItem(LAST_AUTO_SENT_SIG_KEY, sig); } catch (_err) {}
    try { sessionStorage.setItem(LAST_AUTO_SENT_SIG_KEY, sig); } catch (_err) {}
  }

  function setupQuizSubmitWatcher() {
    // ตรวจจับทุกการกดส่งข้อสอบทั้งภาษาไทย/อังกฤษ, กล่องยืนยัน YUI/Bootstrap และฟอร์ม processattempt.php
    document.addEventListener(
      'click',
      (e) => {
        const el = e.target && e.target.closest ? e.target.closest('button, input[type="submit"], input[type="button"], a') : null;
        if (!el) return;
        const label = el.tagName === 'INPUT' ? el.value : el.textContent;
        if (isCancelText(label)) {
          clearAfterSubmit();
          return;
        }
        const inDialog = Boolean(
          el.closest('.confirmation-dialogue, .moodle-dialogue, .moodle-dialogue-confirm, .modal, .modal-dialog, [role="dialog"]')
        );
        const procForm = el.closest('form[action*="processattempt.php"]');
        const isFinishForm = Boolean(
          procForm && procForm.querySelector('input[name="finishattempt"][value="1"], button[name="finishattempt"][value="1"]')
        );
        if (isFinishForm) {
          markAfterSubmit();
          return;
        }
        if (inDialog && (isDialogConfirmText(label) || el.classList.contains('btn-primary') || el.getAttribute('data-action') === 'save')) {
          markAfterSubmit();
          return;
        }
        if (isQuizConfirmSubmitText(label)) {
          markAfterSubmit();
        }
      },
      true
    );

    document.addEventListener(
      'submit',
      (e) => {
        const form = e.target;
        if (!form || !form.getAttribute) return;
        const action = form.getAttribute('action') || '';
        if (!/processattempt\.php/i.test(action)) return;
        const finishInput = form.querySelector('input[name="finishattempt"][value="1"], button[name="finishattempt"][value="1"]');
        if (finishInput) {
          markAfterSubmit();
        }
      },
      true
    );
  }

  function normalizeGradeText(raw) {
    const s = cleanText(raw);
    if (!s) return '';
    let m = s.match(/(-?\d+(?:\.\d+)?)\s*(?:\/|out\s+of|จาก(?:คะแนนเต็ม)?|เต็ม)\s*(\d+(?:\.\d+)?)/i);
    if (m) return m[1] + ' / ' + m[2];
    m = s.match(/(-?\d+(?:\.\d+)?)\s*%/);
    if (m) return m[1] + '%';
    return s;
  }

  function extractYearFromDate(dateText) {
    const ym = String(dateText || '').match(/\b(20\d{2}|25\d{2})\b/);
    if (!ym) return '';
    let y = parseInt(ym[1], 10);
    if (y >= 2500) y -= 543;
    return String(y);
  }

  function findCurrentCourseInfo() {
    const links = document.querySelectorAll(
      'nav.breadcrumb a[href*="/course/view.php?id="], .breadcrumb a[href*="/course/view.php?id="], a[href*="/course/view.php?id="]'
    );
    for (let i = 0; i < links.length; i++) {
      const a = links[i];
      const cid = extractCourseIdFromHref(a.getAttribute('href') || '');
      if (!cid || cid === '1') continue;
      const rawText = cleanText(a.textContent) || cleanText(a.getAttribute('title') || '');
      const parsed = extractCodeAndTitle(rawText, cid);
      if (parsed) {
        return { code: parsed.code, title: parsed.title, id: cid };
      }
    }
    return null;
  }

  function formatMoodleDate(d) {
    const dt = d instanceof Date ? d : new Date();
    const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    const months = [
      'January', 'February', 'March', 'April', 'May', 'June',
      'July', 'August', 'September', 'October', 'November', 'December',
    ];
    let h = dt.getHours();
    const m = String(dt.getMinutes()).padStart(2, '0');
    const ap = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    return `${days[dt.getDay()]}, ${dt.getDate()} ${months[dt.getMonth()]} ${dt.getFullYear()}, ${h}:${m}${ap}`;
  }

  function looksLikeDateText(val) {
    const s = cleanText(val);
    if (!s || !/\d{4}/.test(s)) return false;
    return /(\d{1,2}:\d{2}|am|pm|ม\.ค\.|ก\.พ\.|มี\.ค\.|เม\.ย\.|พ\.ค\.|มิ\.ย\.|ก\.ค\.|ส\.ค\.|ก\.ย\.|ต\.ค\.|พ\.ย\.|ธ\.ค\.|jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)/i.test(s);
  }

  function parseReviewPageAttempt(doc, fallbackCourse) {
    if (!doc) return null;
    const summaryRows = doc.querySelectorAll('table.quizreviewsummary tr');
    if (summaryRows.length === 0) return null;

    let dateText = '';
    let fallbackDateText = '';
    let gradeText = '';
    let marksText = '';

    summaryRows.forEach((tr) => {
      const th = tr.querySelector('th, td.cell.c0');
      const td = tr.querySelector('td.cell.c1, td:last-child');
      if (!th || !td || th === td) return;
      const label = cleanText(th.textContent).toLowerCase();
      const val = cleanText(td.textContent);
      if (!val) return;

      // รองรับหัวข้อทั้งภาษาไทย (เสร็จ/ทำเสร็จ/แล้วเสร็จ/สิ้นสุด/ส่งเมื่อ/เวลาที่เสร็จ) และอังกฤษ (Completed on/Finished)
      if (/(completed\s*on|^completed$|finished\s*on|submitted|เสร็จ|แล้วเสร็จ|ทำเสร็จ|ส่งเมื่อ|สิ้นสุด|จบเมื่อ)/i.test(label) && looksLikeDateText(val)) {
        dateText = val;
      } else if (looksLikeDateText(val)) {
        // ใน Moodle แถวที่สองของวันที่มักเป็น Completed on (หลัง Started on)
        fallbackDateText = val;
      }

      if (/(^grade$|\bgrade\b|คะแนนเต็ม|เกรด)/i.test(label)) {
        gradeText = val;
      } else if (/(marks|คะแนน)/i.test(label)) {
        if (!gradeText) marksText = val;
        if (!gradeText && label === 'คะแนน') gradeText = val;
      }
    });

    const finalDate = dateText || fallbackDateText || formatMoodleDate(new Date());
    const chosenGrade = normalizeGradeText(gradeText || marksText);
    if (!chosenGrade) return null;

    const heading = doc.querySelector('#page-header h1, .page-header-headings h1, [role="main"] h2, [role="main"] h1');
    const headingText = cleanText(heading ? heading.textContent : '');
    const courseInfo = fallbackCourse || findCurrentCourseInfo();
    if (!courseInfo) return null;

    const quizTitle = headingText || courseInfo.title || courseInfo.code;
    return {
      course: courseInfo,
      exam: {
        code: courseInfo.code,
        quiz: quizTitle,
        date: finalDate,
        year: extractYearFromDate(finalDate),
        grade: chosenGrade,
      },
    };
  }

  function loadOverviewCache(uid) {
    if (!uid) return null;
    try {
      const raw = JSON.parse(localStorage.getItem(OVERVIEW_CACHE_PREFIX + uid) || 'null');
      return raw && typeof raw === 'object' ? raw : null;
    } catch (_err) {
      return null;
    }
  }

  function saveOverviewCache(uid, overviewMap) {
    if (!uid) return;
    try {
      const obj = {};
      overviewMap.forEach((v, k) => {
        obj[k] = cleanText(v.grade);
      });
      localStorage.setItem(OVERVIEW_CACHE_PREFIX + uid, JSON.stringify(obj));
      localStorage.setItem(SYNCED_UID_PREFIX + uid, String(Date.now()));
    } catch (_err) {}
  }

  function hasSyncedBefore(uid) {
    if (!uid) return false;
    try {
      return Boolean(localStorage.getItem(SYNCED_UID_PREFIX + uid));
    } catch (_err) {
      return false;
    }
  }

  async function fastPostSubmitRedirect(info, hintEn, hintUser, priorityCourseId) {
    const overlay = createOverlay('ส่งคำตอบเรียบร้อยแล้ว! กำลังอัปเดตผลสอบล่าสุด...');
    overlay.update('กำลังอ่านคะแนนล่าสุด...', 60);

    try {
      let courseInfo = findCurrentCourseInfo();
      if (!courseInfo && priorityCourseId) {
        courseInfo = { code: 'COURSE-' + priorityCourseId, title: '', id: priorityCourseId };
      }

      // 1a) อ่านผลสอบสดจากหน้า review.php ทันที (0 request เพิ่ม = เร็วมาก!)
      const direct = parseReviewPageAttempt(document, courseInfo);
      if (direct) {
        try {
          if (info.uid && hintEn) {
            sessionStorage.setItem(LAST_EN_PREFIX + info.uid, hintEn);
            localStorage.setItem(LAST_EN_PREFIX + info.uid, hintEn);
          }
          if (info.uid && (info.user || hintUser)) {
            sessionStorage.setItem(LAST_USER_PREFIX + info.uid, info.user || hintUser);
            localStorage.setItem(LAST_USER_PREFIX + info.uid, info.user || hintUser);
          }
          if (info.uid && direct.course && direct.exam) {
            const fc = loadFullCache(info.uid);
            const cKey = normCode(direct.course.code);
            const prevList = Array.isArray(fc.attempts[cKey]) ? fc.attempts[cKey] : [];
            fc.attempts[cKey] = [direct.exam].concat(prevList).slice(0, MAX_ATTEMPTS_PER_COURSE_CACHE);
            fc.checkedAt[cKey] = Date.now();
            saveFullCache(info.uid, fc);
            saveLastAutoSentSig(buildAutoSentSig(info.uid, direct.course.code, fc.attempts[cKey].length, direct.exam));
          }
        } catch (_err) {}
        overlay.update('เสร็จเรียบร้อย! กำลังกลับไปหน้า UTL e-Learning...', 100);
        const dest = buildDestinationUrl(info.uid, hintEn, info.user || hintUser, [direct.course], [direct.exam], { syncMode: 'partial' });
        location.replace(dest);
        return;
      }

      // 1b) อ่านผลสอบสดจากหน้า mod/quiz/view.php ทันที (จับได้แม้คอร์สจะมี 20+ ห้องสอบ และไม่ต้องยิง request เพิ่ม!)
      if (/\/mod\/quiz\/view\.php$/i.test(path) && courseInfo && courseInfo.code && !courseInfo.code.startsWith('COURSE-')) {
        const viewAttempts = parseQuizAttemptsFromDoc(document, courseInfo.code, courseInfo.title);
        if (viewAttempts.length > 0) {
          const sortedView = viewAttempts
            .slice()
            .sort((a, b) => parseAttemptDateTs(b.date) - parseAttemptDateTs(a.date));
          try {
            if (info.uid && hintEn) {
              sessionStorage.setItem(LAST_EN_PREFIX + info.uid, hintEn);
              localStorage.setItem(LAST_EN_PREFIX + info.uid, hintEn);
            }
            if (info.uid && (info.user || hintUser)) {
              sessionStorage.setItem(LAST_USER_PREFIX + info.uid, info.user || hintUser);
              localStorage.setItem(LAST_USER_PREFIX + info.uid, info.user || hintUser);
            }
            if (info.uid) {
              const fc = loadFullCache(info.uid);
              const cKey = normCode(courseInfo.code);
              fc.attempts[cKey] = sortedView.slice(0, MAX_ATTEMPTS_PER_COURSE_CACHE);
              fc.checkedAt[cKey] = Date.now();
              saveFullCache(info.uid, fc);
              saveLastAutoSentSig(buildAutoSentSig(info.uid, courseInfo.code, viewAttempts.length, sortedView[0]));
            }
          } catch (_err) {}
          overlay.update('เสร็จเรียบร้อย! กำลังกลับไปหน้า UTL e-Learning...', 100);
          const dest = buildDestinationUrl(info.uid, hintEn, info.user || hintUser, [courseInfo], sortedView, { syncMode: 'partial', partialReplace: true });
          location.replace(dest);
          return;
        }
      }

      // 2) ถ้าไม่มีตารางคะแนนบนหน้าปัจจุบัน ดึงเฉพาะวิชาเดียว (รองรับคอร์สหลายห้องสอบแล้ว)
      if (courseInfo && courseInfo.id && !courseInfo.code.startsWith('COURSE-')) {
        overlay.update('กำลังอัปเดตคะแนนของวิชา ' + courseInfo.code + '...', 75);
        const emptyOv = new Map();
        const quizMapCache = loadQuizMapCache();
        const fetchRes = await fetchCourseExams(courseInfo, emptyOv, quizMapCache, true);
        if (fetchRes.exams.length > 0) {
          saveQuizMapCache(quizMapCache);
          if (info.uid) {
            const fc = loadFullCache(info.uid);
            const cKey = normCode(courseInfo.code);
            fc.attempts[cKey] = fetchRes.exams
              .slice()
              .sort((a, b) => parseAttemptDateTs(b.date) - parseAttemptDateTs(a.date))
              .slice(0, MAX_ATTEMPTS_PER_COURSE_CACHE);
            fc.checkedAt[cKey] = Date.now();
            saveFullCache(info.uid, fc);
          }
          overlay.update('เสร็จเรียบร้อย! กำลังกลับไปหน้า UTL e-Learning...', 100);
          const dest = buildDestinationUrl(info.uid, hintEn, info.user || hintUser, [courseInfo], fetchRes.exams, { syncMode: 'partial', partialReplace: true });
          location.replace(dest);
          return;
        }
      }
    } catch (_err) {}

    // 3) กรณีพิเศษที่ยังอ่านคะแนนวิชานี้ไม่ได้ ค่อย fallback ไปโหมดซิงก์ด่วนจาก overview
    overlay.remove();
    await syncAndRedirect(info, hintEn, hintUser, {
      overlayTitle: 'กำลังอัปเดตผลสอบล่าสุด...',
      priorityCourseId,
    });
  }

  async function syncAndRedirect(info, hintEn, hintUser, options) {
    const opts = options || {};
    const forceFresh = Boolean(opts.forceFresh);
    const overlay = createOverlay(opts.overlayTitle);
    const courseMap = new Map();
    const overviewGrades = new Map();
    let profileEn = '';
    let resolvedUser = info.user || hintUser;

    cleanupLegacyCaches(info.uid);
    if (forceFresh && info.uid) {
      try {
        localStorage.removeItem(FULL_CACHE_PREFIX + info.uid);
        localStorage.removeItem(OVERVIEW_CACHE_PREFIX + info.uid);
        localStorage.removeItem(QUIZ_MAP_CACHE_KEY);
      } catch (_err) {}
    }

    // เก็บ EN / ชื่อไว้ใน sessionStorage ตาม uid เพื่อใช้ตอนกดส่งคำตอบข้อสอบแล้วเด้งกลับ
    try {
      if (info.uid && hintEn) sessionStorage.setItem(LAST_EN_PREFIX + info.uid, hintEn);
      if (info.uid && resolvedUser) sessionStorage.setItem(LAST_USER_PREFIX + info.uid, resolvedUser);
    } catch (_err) {}

    try {
      overlay.update('กำลังดึงรายวิชาที่ลงทะเบียนจาก Moodle...', 20);

      // ดึงจากหน้าปัจจุบันก่อน
      collectCoursesFromDoc(document, courseMap, overviewGrades, { strict: true });

      const pageJobs = [
        { url: MOODLE_BASE + '/grade/report/overview/index.php', isOverview: true, strict: false },
        { url: MOODLE_BASE + '/my/courses.php', strict: false },
      ];
      if (info.uid) {
        pageJobs.unshift({
          url: MOODLE_BASE + '/user/profile.php?id=' + encodeURIComponent(info.uid) + '&showallcourses=1',
          isProfile: true,
          strict: false,
        });
      }

      const docs = await Promise.all(pageJobs.map((j) => fetchDoc(j.url)));
      docs.forEach((doc, i) => {
        if (!doc) return;
        const job = pageJobs[i];
        if (job.isProfile) {
          profileEn = extractEnFromProfileDoc(doc);
          const h1 = doc.querySelector('.page-header-headings h1, #page-header h1');
          const pName = cleanText(h1 ? h1.textContent : '');
          if (pName && !resolvedUser) resolvedUser = pName;
        }
        collectCoursesFromDoc(doc, courseMap, overviewGrades, {
          strict: Boolean(job.strict),
          isOverview: Boolean(job.isOverview),
        });
      });

      const courses = Array.from(courseMap.values());
      const fullCache = forceFresh ? { overview: {}, attempts: {}, checkedAt: {} } : loadFullCache(info.uid);
      const quizMapCache = loadQuizMapCache();
      const priorityCodes = new Set(
        Array.isArray(opts.priorityCodes)
          ? opts.priorityCodes.map((c) => normCode(c)).filter(Boolean)
          : []
      );
      const now = Date.now();

      // ซิงก์แบบฉลาด แม่นยำ และเร็ว:
      // 1) โหมด forceFresh (ซิงก์ใหม่ทั้งหมด)
      // 2) วิชาที่เพิ่งส่ง / วิชาสำคัญจากหน้า Certify ปัจจุบัน (priority)
      // 3) วิชาที่ยังไม่เคยแคชประวัติการสอบ
      // 4) วิชาที่แคชเดิมว่างเปล่า (0 ครั้ง) เกิน 2 นาที -> ตรวจใหม่เสมอไม่ให้ค้าง "ยังไม่สอบ"
      // 5) วิชาที่คะแนนในหน้า overview เปลี่ยนจากรอบก่อน หรือแคชเก่าเกิน 12 ชั่วโมง
      const coursesToFetch = courses.filter((c) => {
        if (forceFresh) return true;
        const code = normCode(c.code);
        if (opts.priorityCourseId && (c.id === opts.priorityCourseId || (Array.isArray(c.ids) && c.ids.indexOf(opts.priorityCourseId) !== -1))) {
          return true;
        }
        if (priorityCodes.has(code)) return true;
        const cachedAtts = fullCache.attempts[code];
        if (!Array.isArray(cachedAtts)) return true;
        const lastCheck = Number(fullCache.checkedAt[code] || 0) || 0;
        if (cachedAtts.length === 0 && now - lastCheck > EMPTY_ATTEMPTS_TTL_MS) return true;
        const ov = overviewGrades.get(code);
        const ovGrade = ov ? cleanText(ov.grade) : '';
        const prevGrade = cleanText(fullCache.overview[code] || '');
        if (ovGrade !== prevGrade) return true;
        if (ovGrade && now - lastCheck > STALE_CACHE_MS) return true;
        return false;
      });

      const allExams = [];
      const fetchedCodes = new Set();
      if (coursesToFetch.length > 0) {
        let doneCount = 0;
        const modeTxt = coursesToFetch.length < courses.length
          ? ' (ซิงก์ด่วน ' + coursesToFetch.length + '/' + courses.length + ' วิชา)'
          : ' (กำลังดึงผลสอบ ' + coursesToFetch.length + ' วิชา)';
        overlay.update('พบ ' + courses.length + ' วิชา' + modeTxt + '...', 35);
        await runPool(coursesToFetch, MAX_CONCURRENCY, async (course) => {
          const code = normCode(course.code);
          const fetchRes = await fetchCourseExams(course, overviewGrades, quizMapCache, forceFresh);
          const exList = fetchRes.exams;
          const fetchOk = fetchRes.ok;
          fetchedCodes.add(code);

          if (exList.length > 0 || fetchOk) {
            const sortedLimited = exList
              .slice()
              .sort((a, b) => parseAttemptDateTs(b.date) - parseAttemptDateTs(a.date))
              .slice(0, MAX_ATTEMPTS_PER_COURSE_CACHE);
            fullCache.attempts[code] = sortedLimited;
            fullCache.checkedAt[code] = Date.now();
            const ov = overviewGrades.get(code);
            if (ov) fullCache.overview[code] = cleanText(ov.grade);
            exList.forEach((x) => allExams.push(x));
          } else {
            // ถ้าโหลดหน้า Moodle พลาด/หมดเวลา ห้ามเขียนทับแคชเดิมด้วย [] (เก็บผลเดิมไว้ถ้ามี)
            const prevCached = fullCache.attempts[code];
            if (Array.isArray(prevCached) && prevCached.length > 0) {
              prevCached.forEach((x) => allExams.push(x));
            }
          }

          doneCount++;
          const pct = 35 + (doneCount / coursesToFetch.length) * 60;
          overlay.update('กำลังดึงผลสอบ... (' + doneCount + '/' + coursesToFetch.length + ' วิชา)', pct);
        });
      }

      // เติมผลสอบจากแคชสำหรับวิชาที่ไม่ได้ดึงซ้ำรอบนี้ (เฉพาะย้อนหลังไม่เกิน 5 เดือน)
      const lookbackCutoff = getExamLookbackCutoffTs();
      courses.forEach((c) => {
        const code = normCode(c.code);
        if (fetchedCodes.has(code)) return;
        const cachedAtts = fullCache.attempts[code];
        if (Array.isArray(cachedAtts) && cachedAtts.length > 0) {
          cachedAtts.forEach((x) => {
            if (isWithinExamLookback(x, lookbackCutoff)) allExams.push(x);
          });
        }
      });

      saveQuizMapCache(quizMapCache);
      saveFullCache(info.uid, fullCache);
      saveOverviewCache(info.uid, overviewGrades);

      const finalEn = profileEn || hintEn;
      try {
        if (info.uid && finalEn) {
          sessionStorage.setItem(LAST_EN_PREFIX + info.uid, finalEn);
          localStorage.setItem(LAST_EN_PREFIX + info.uid, finalEn);
        }
        if (info.uid && resolvedUser) {
          sessionStorage.setItem(LAST_USER_PREFIX + info.uid, resolvedUser);
          localStorage.setItem(LAST_USER_PREFIX + info.uid, resolvedUser);
        }
      } catch (_err) {}

      overlay.update('เสร็จเรียบร้อย! กำลังเปิดหน้า UTL e-Learning...', 100);
      const dest = buildDestinationUrl(info.uid, finalEn, resolvedUser, courses, allExams, {
        syncMode: 'full',
        forceFresh,
      });
      location.replace(dest);
    } catch (_err) {
      overlay.remove();
      const courses = Array.from(courseMap.values());
      const fallbackEn = profileEn || hintEn;
      location.replace(buildDestinationUrl(info.uid, fallbackEn, resolvedUser, courses, [], {
        syncMode: 'full',
        forceFresh,
      }));
    }
  }

  // ==================== Attempt Cleaner Auto-Flow (v2.8.0) ====================
  function readCleanerPending() {
    try {
      const raw = sessionStorage.getItem(CLEANER_PENDING_KEY);
      if (!raw) return null;
      const obj = JSON.parse(raw);
      if (!obj || typeof obj !== 'object') return null;
      if (obj.ts && Date.now() - Number(obj.ts) > CLEANER_TTL_MS) {
        sessionStorage.removeItem(CLEANER_PENDING_KEY);
        return null;
      }
      return obj;
    } catch (_err) {
      return null;
    }
  }

  function saveCleanerPending(obj) {
    try {
      if (!obj) {
        sessionStorage.removeItem(CLEANER_PENDING_KEY);
        return;
      }
      sessionStorage.setItem(CLEANER_PENDING_KEY, JSON.stringify(Object.assign({}, obj, { ts: Date.now() })));
    } catch (_err) {}
  }

  function readCleanerFromHash() {
    const h = parseHashParams();
    if (h.get('utl_cleaner_auto') !== '1') return null;
    const ret = String(h.get('returnUrl') || '').trim();
    const safeReturn = /^https?:\/\/[^/]+\/.*attempt_cleaner/i.test(ret) ? ret : '';
    const cmidRaw = String(h.get('cmid') || '').trim();
    const courseIdRaw = String(h.get('courseId') || '').trim();
    const scanned = h.get('scanned') === '1';
    const existing = scanned ? readCleanerPending() : null;
    return {
      en: String(h.get('en') || '').trim().toUpperCase(),
      name: cleanText(h.get('name') || ''),
      code: normCode(h.get('code') || ''),
      courseId: /^\d+$/.test(courseIdRaw) ? courseIdRaw : '',
      cmid: /^\d+$/.test(cmidRaw) ? cmidRaw : '',
      tifirst: String(h.get('tifirst') || '').trim().slice(0, 1),
      tilast: String(h.get('tilast') || '').trim().slice(0, 1),
      onlyNotFull: h.get('onlyNotFull') === '1',
      returnUrl: safeReturn,
      scannedAll: scanned && !!(existing && existing.scannedAll),
      scannedCount: (scanned && existing && existing.scannedCount) ? existing.scannedCount : 0,
      allMatches: (scanned && existing && Array.isArray(existing.allMatches)) ? existing.allMatches : null,
      ts: Date.now(),
    };
  }

  function buildCleanerHash(cfg, scannedFlag) {
    const p = new URLSearchParams();
    p.set('utl_cleaner_auto', '1');
    if (cfg.en) p.set('en', cfg.en);
    if (cfg.name) p.set('name', cfg.name);
    if (cfg.code) p.set('code', cfg.code);
    if (cfg.courseId) p.set('courseId', cfg.courseId);
    if (cfg.cmid) p.set('cmid', cfg.cmid);
    if (cfg.tifirst) p.set('tifirst', cfg.tifirst);
    if (cfg.tilast) p.set('tilast', cfg.tilast);
    if (cfg.onlyNotFull) p.set('onlyNotFull', '1');
    if (cfg.returnUrl) p.set('returnUrl', cfg.returnUrl);
    if (scannedFlag) p.set('scanned', '1');
    return '#' + p.toString();
  }

  function buildMoodleReportFetchUrl(cmid, cfg, pageNum) {
    const p = new URLSearchParams();
    p.set('id', String(cmid));
    p.set('mode', 'overview');
    p.set('attempts', 'enrolled_with');
    p.set('onlygraded', '0');
    p.set('onlyregraded', '0');
    p.set('slotmarks', '0');
    p.set('tifirst', cfg.tifirst || '');
    p.set('tilast', cfg.tilast || '');
    if (typeof pageNum === 'number' && pageNum > 0) {
      p.set('page', String(pageNum));
    }
    return MOODLE_BASE + '/mod/quiz/report.php?' + p.toString();
  }

  function buildMoodleReportAutoUrl(cmid, cfg, pageNum, scannedFlag) {
    const nextCfg = Object.assign({}, cfg, { cmid: String(cmid) });
    saveCleanerPending(nextCfg);
    return buildMoodleReportFetchUrl(cmid, cfg, pageNum) + buildCleanerHash(nextCfg, !!scannedFlag);
  }

  function extractPaginationPages(doc) {
    const found = new Set();
    const selectors = [
      '.paging a[href*="page="]',
      '.pagination a[href*="page="]',
      'nav.pagination a[href*="page="]',
      'nav[aria-label*="Page"] a[href*="page="]',
      'nav[aria-label*="หน้า"] a[href*="page="]',
      '#region-main a[href*="report.php"][href*="page="]',
    ];
    doc.querySelectorAll(selectors.join(', ')).forEach((a) => {
      const href = String(a.getAttribute('href') || '');
      const pm = href.match(/[?&]page=(\d+)/i);
      if (pm) {
        const n = parseInt(pm[1], 10);
        if (!isNaN(n) && n >= 0) found.add(n);
      }
    });
    return Array.from(found).sort((a, b) => a - b);
  }

  async function scanAllReportPagesInParallel(cmid, cfg, currentPage, currentMatches, ov) {
    const MAX_PAGES = 60;
    const CONCURRENCY = 5;
    const visited = new Set([currentPage]);
    const queued = new Set([currentPage]);
    const queue = [];

    const allMatches = [];
    const seenIds = new Set();
    const pushMatches = (list, pNum) => {
      list.forEach((m) => {
        if (!m || !m.attemptId || seenIds.has(m.attemptId)) return;
        seenIds.add(m.attemptId);
        allMatches.push({
          attemptId: m.attemptId,
          pageNum: pNum,
          name: m.name || '',
          en: m.en || '',
          date: m.date || '',
          grade: m.grade || '',
          score: typeof m.score === 'number' ? m.score : null,
          maxGrade: typeof m.maxGrade === 'number' ? m.maxGrade : null,
          isFullScore: !!m.isFullScore,
        });
      });
    };

    pushMatches(currentMatches, currentPage);

    const enqueuePages = (pages) => {
      pages.forEach((pNum) => {
        if (queued.size >= MAX_PAGES) return;
        if (!queued.has(pNum)) {
          queued.add(pNum);
          queue.push(pNum);
        }
      });
      queue.sort((a, b) => a - b);
    };

    enqueuePages(extractPaginationPages(document));
    let completed = 1;

    const updateProgress = () => {
      if (!ov) return;
      const total = Math.max(completed, queued.size);
      const pct = Math.min(96, Math.round((completed / total) * 100));
      ov.update(
        'สแกนแล้ว ' + completed + ' / ' + total + ' หน้า' +
          (allMatches.length ? (' · พบแล้ว ' + allMatches.length + ' รายการ') : ' · กำลังตรวจจับรายชื่อทุกหน้าพร้อมกัน...'),
        pct
      );
    };
    updateProgress();

    async function worker() {
      while (queue.length > 0 && visited.size < MAX_PAGES) {
        const pNum = queue.shift();
        if (pNum == null || visited.has(pNum)) continue;
        visited.add(pNum);
        const targetUrl = buildMoodleReportFetchUrl(cmid, cfg, pNum);
        const doc = await fetchDoc(targetUrl, 15000);
        completed++;
        if (doc) {
          const found = scanReportDocForEmployee(doc, cfg.en, cfg.name);
          pushMatches(found, pNum);
          enqueuePages(extractPaginationPages(doc));
        }
        updateProgress();
      }
    }

    const workerCount = Math.min(CONCURRENCY, Math.max(1, queue.length));
    const workers = [];
    for (let i = 0; i < workerCount; i++) {
      workers.push(worker());
    }
    await Promise.all(workers);

    allMatches.sort((a, b) => a.pageNum - b.pageNum);
    return { allMatches, scannedCount: visited.size };
  }

  function clearAllMoodleExamCaches() {
    try {
      const toRemove = [];
      for (let i = 0; i < localStorage.length; i++) {
        const k = localStorage.key(i);
        if (!k) continue;
        if (k.indexOf(FULL_CACHE_PREFIX) === 0 || k.indexOf(OVERVIEW_CACHE_PREFIX) === 0 || k === QUIZ_MAP_CACHE_KEY) {
          toRemove.push(k);
        }
      }
      toRemove.forEach((k) => { try { localStorage.removeItem(k); } catch (_e) {} });
    } catch (_err) {}
  }

  function submitMultiPageMoodleDelete(cmid, sesskey, attemptIds, cfg) {
    clearAllMoodleExamCaches();
    const srcForm = document.getElementById('attemptsform');
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = (srcForm && srcForm.getAttribute('action')) || (MOODLE_BASE + '/mod/quiz/report.php');
    form.style.display = 'none';

    const addedNames = new Set();
    const addHidden = (name, val) => {
      const inp = document.createElement('input');
      inp.type = 'hidden';
      inp.name = name;
      inp.value = String(val);
      form.appendChild(inp);
      addedNames.add(name);
    };

    if (srcForm) {
      srcForm.querySelectorAll('input[type="hidden"]').forEach((inp) => {
        const n = inp.getAttribute('name');
        if (!n || n === 'attemptid[]' || n === 'delete') return;
        addHidden(n, inp.value || '');
      });
    }
    if (!addedNames.has('id')) addHidden('id', cmid);
    if (!addedNames.has('mode')) addHidden('mode', 'overview');
    if (!addedNames.has('attempts')) addHidden('attempts', 'enrolled_with');
    if (!addedNames.has('onlygraded')) addHidden('onlygraded', '0');
    if (!addedNames.has('onlyregraded')) addHidden('onlyregraded', '0');
    if (!addedNames.has('slotmarks')) addHidden('slotmarks', '0');
    if (!addedNames.has('tifirst')) addHidden('tifirst', (cfg && cfg.tifirst) || '');
    if (!addedNames.has('tilast')) addHidden('tilast', (cfg && cfg.tilast) || '');
    if (!addedNames.has('sesskey') && sesskey) addHidden('sesskey', sesskey);
    addHidden('delete', '1');

    Array.from(new Set(attemptIds.filter((id) => /^\d+$/.test(String(id))))).forEach((aid) => {
      const inp = document.createElement('input');
      inp.type = 'hidden';
      inp.name = 'attemptid[]';
      inp.value = String(aid);
      form.appendChild(inp);
    });

    document.body.appendChild(form);
    form.submit();
  }

  function extractSesskeyFromDoc(doc) {
    try {
      if (doc === document && window.M && window.M.cfg && window.M.cfg.sesskey) {
        return String(window.M.cfg.sesskey).trim();
      }
    } catch (_err) {}
    const inp = doc.querySelector('input[name="sesskey"]');
    if (inp && inp.value) return String(inp.value).trim();
    const logoutLink = doc.querySelector('a[href*="logout.php"][href*="sesskey="]');
    if (logoutLink) {
      const m = String(logoutLink.getAttribute('href') || '').match(/[?&]sesskey=([A-Za-z0-9]+)/i);
      if (m) return m[1];
    }
    const html = doc.documentElement ? doc.documentElement.innerHTML : '';
    const m2 = html.match(/"sesskey"\s*:\s*"([A-Za-z0-9]{6,32})"/);
    return m2 ? m2[1] : '';
  }

  function extractQuizzesFromCourseDoc(doc) {
    const list = [];
    const seen = new Set();
    doc.querySelectorAll('a[href*="/mod/quiz/view.php"]').forEach((a) => {
      const href = String(a.getAttribute('href') || '');
      const m = href.match(/[?&]id=(\d+)/i);
      if (!m || seen.has(m[1])) return;
      seen.add(m[1]);
      const rawTitle = cleanText(a.textContent || '');
      const title = rawTitle.replace(/\s*แบบทดสอบ$/i, '').trim() || ('Quiz #' + m[1]);
      list.push({ cmid: m[1], title });
    });
    return list;
  }

  function normPersonName(s) {
    return cleanText(s)
      .toUpperCase()
      .replace(/^(?:MR\.?|MRS\.?|MS\.?|MISS|DR\.?|TRAINER|ADMIN|นาย|นางสาว|น\.ส\.|นาง)\s+/i, '')
      .replace(/\s+/g, ' ')
      .trim();
  }

  function scanReportDocForEmployee(doc, targetEn, targetName) {
    const wantEn = String(targetEn || '').trim().toUpperCase();
    const wantName = normPersonName(targetName);
    const matches = [];
    const table = doc.querySelector('#attempts') || doc.querySelector('table.generaltable');
    if (!table) return matches;

    // Detect grade column index and max possible grade (e.g. "คะแนน/20.00" or "Grade/13.00")
    let gradeColIdx = -1;
    let maxGrade = null;
    const headerRow = table.querySelector('thead tr');
    const headerCells = headerRow
      ? Array.from(headerRow.children).filter((el) => el.tagName === 'TH' || el.tagName === 'TD')
      : Array.from(table.querySelectorAll('thead th, thead td'));
    for (let i = 0; i < headerCells.length; i++) {
      const ht = cleanText(headerCells[i].textContent || '');
      const gm = ht.match(/(?:คะแนน|grade)\s*\/\s*(\d+(?:\.\d+)?)/i);
      if (gm) {
        gradeColIdx = i;
        maxGrade = parseFloat(gm[1]);
        break;
      }
    }
    if (gradeColIdx === -1) {
      for (let i = headerCells.length - 1; i >= 0; i--) {
        const ht = cleanText(headerCells[i].textContent || '');
        if (/^(?:คะแนน|grade)\b/i.test(ht)) {
          gradeColIdx = i;
          const gm2 = ht.match(/\/\s*(\d+(?:\.\d+)?)/);
          if (gm2) maxGrade = parseFloat(gm2[1]);
          break;
        }
      }
    }

    let lastEn = '';
    let lastName = '';
    table.querySelectorAll('tbody tr').forEach((tr) => {
      if (tr.classList.contains('emptyrow') || tr.classList.contains('avg')) return;
      const cb = tr.querySelector('input[name="attemptid[]"]');
      if (!cb) return;
      const attemptId = String(cb.value || cb.getAttribute('value') || '').trim();
      if (!/^\d+$/.test(attemptId)) return;

      const rowCells = Array.from(tr.children).filter((el) => el.tagName === 'TH' || el.tagName === 'TD');
      const cells = rowCells.length ? rowCells : Array.from(tr.querySelectorAll('td'));
      const rowText = cleanText(tr.textContent || '');
      const nameLink = tr.querySelector('a[href*="/user/view.php"], a[href*="/user/profile.php"]');
      let rowName = nameLink ? normPersonName(nameLink.textContent || '') : '';
      if (!rowName && cells.length >= 3) {
        const cloneText = cleanText((cells[2] && cells[2].textContent) || '').replace(/Review attempt/gi, '').trim();
        rowName = normPersonName(cloneText);
      }

      let rowEn = '';
      for (let i = 0; i < cells.length; i++) {
        const ct = cleanText(cells[i].textContent || '').toUpperCase();
        if (/^[A-Z0-9]{4,12}$/.test(ct) && /\d{4,}/.test(ct)) {
          rowEn = ct;
          break;
        }
      }

      if (rowEn) {
        lastEn = rowEn;
        if (rowName) lastName = rowName;
      } else if (rowName && lastName && rowName === lastName) {
        rowEn = lastEn;
      } else if (rowName && !rowEn) {
        lastName = rowName;
        lastEn = '';
      }

      const enMatched = !!(wantEn && (rowEn === wantEn || (rowText.toUpperCase().indexOf(wantEn) !== -1 && (!rowEn || rowEn === wantEn))));
      const nameMatched = !!(wantName && rowName && (rowName === wantName || rowName.indexOf(wantName) !== -1 || wantName.indexOf(rowName) !== -1));

      if (enMatched || nameMatched) {
        const dateCell = cells.find((c) => /\d{4}/.test(c.textContent || '') && /(AM|PM|\d{1,2}:\d{2})/i.test(c.textContent || ''));
        const gradeCell = (gradeColIdx >= 0 && cells[gradeColIdx]) ? cells[gradeColIdx] : cells[cells.length - 1];
        const gradeText = gradeCell ? cleanText(gradeCell.textContent || '') : '';
        const numMatch = gradeText.match(/(\d+(?:\.\d+)?)/);
        const scoreNum = numMatch ? parseFloat(numMatch[1]) : NaN;
        const isFullScore = !!(maxGrade != null && maxGrade > 0 && !isNaN(scoreNum) && scoreNum >= maxGrade - 0.001);
        matches.push({
          attemptId,
          checkbox: cb,
          tr,
          name: rowName || targetName || '',
          en: rowEn || wantEn || '',
          date: dateCell ? cleanText(dateCell.textContent || '') : '',
          grade: gradeText,
          score: isNaN(scoreNum) ? null : scoreNum,
          maxGrade: maxGrade,
          isFullScore,
        });
      }
    });
    return matches;
  }

  function showCleanerQuizPickerOverlay(quizzes, cfg) {
    const existing = document.getElementById('utl-cleaner-picker');
    if (existing) existing.remove();
    const wrap = document.createElement('div');
    wrap.id = 'utl-cleaner-picker';
    wrap.style.cssText = 'position:fixed;inset:0;z-index:2147483647;background:rgba(15,23,42,0.68);display:flex;align-items:center;justify-content:center;padding:16px;font-family:"IBM Plex Sans Thai","Segoe UI",sans-serif;';

    const card = document.createElement('div');
    card.style.cssText = 'width:min(540px,95vw);max-height:86vh;overflow:auto;background:#ffffff;color:#0f172a;border-radius:16px;padding:20px;box-shadow:0 24px 60px rgba(0,0,0,0.45);';

    const title = document.createElement('div');
    title.style.cssText = 'font-size:16px;font-weight:800;margin-bottom:4px;color:#0f172a;';
    title.textContent = 'เลือกแบบทดสอบที่ต้องการเข้าไปลบ (' + (cfg.code || 'รายวิชา') + ')';
    card.appendChild(title);

    const sub = document.createElement('div');
    sub.style.cssText = 'font-size:12.5px;color:#475569;margin-bottom:14px;';
    sub.textContent = 'พบ ' + quizzes.length + ' แบบทดสอบในวิชานี้ · เลือกอันที่ต้องการ ระบบจะพาไปหน้าลบพร้อมติ๊กเลือกพนักงาน EN ' + (cfg.en || '-') + ' ให้อัตโนมัติ';
    card.appendChild(sub);

    const listBox = document.createElement('div');
    listBox.style.cssText = 'display:flex;flex-direction:column;gap:8px;';
    quizzes.forEach((q) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.style.cssText = 'text-align:left;padding:10px 14px;border-radius:10px;border:1px solid #cbd5e1;background:#f8fafc;color:#0f172a;font-size:13px;font-weight:700;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:10px;';
      const left = document.createElement('span');
      left.textContent = q.title + ' (ID: ' + q.cmid + ')';
      const right = document.createElement('span');
      right.style.cssText = 'color:#e11d48;white-space:nowrap;font-size:12px;';
      right.textContent = 'ไปหน้าลบ →';
      btn.appendChild(left);
      btn.appendChild(right);
      btn.addEventListener('click', () => {
        location.href = buildMoodleReportAutoUrl(q.cmid, cfg, 0);
      });
      listBox.appendChild(btn);
    });
    card.appendChild(listBox);

    const cancel = document.createElement('button');
    cancel.type = 'button';
    cancel.textContent = 'ยกเลิก';
    cancel.style.cssText = 'margin-top:14px;padding:7px 14px;border-radius:8px;border:1px solid #cbd5e1;background:#fff;color:#475569;font-weight:600;cursor:pointer;';
    cancel.addEventListener('click', () => {
      saveCleanerPending(null);
      wrap.remove();
    });
    card.appendChild(cancel);

    wrap.appendChild(card);
    document.body.appendChild(wrap);
  }

  function showCleanerReportActionBar(pageMatches, cfg, sesskey, cmid, allMatches, scannedCount) {
    const existing = document.getElementById('utl-cleaner-bar');
    if (existing) existing.remove();

    const qs = new URLSearchParams(location.search || '');
    const currentPage = parseInt(qs.get('page') || '0', 10) || 0;
    const effectiveAll = (Array.isArray(allMatches) && allMatches.length > 0)
      ? allMatches
      : pageMatches.map((m) => ({
          attemptId: m.attemptId,
          pageNum: currentPage,
          name: m.name || '',
          en: m.en || '',
          date: m.date || '',
          grade: m.grade || '',
          score: typeof m.score === 'number' ? m.score : null,
          maxGrade: typeof m.maxGrade === 'number' ? m.maxGrade : null,
          isFullScore: !!m.isFullScore,
        }));

    const onlyNotFull = !!cfg.onlyNotFull;
    const targetList = onlyNotFull ? effectiveAll.filter((m) => !m.isFullScore) : effectiveAll;
    const fullScoreCount = effectiveAll.filter((m) => m.isFullScore).length;
    const skippedFullCount = onlyNotFull ? fullScoreCount : 0;

    const matchedPageCounts = new Map();
    const listForPages = targetList.length > 0 ? targetList : effectiveAll;
    listForPages.forEach((m) => {
      const pn = typeof m.pageNum === 'number' ? m.pageNum : currentPage;
      matchedPageCounts.set(pn, (matchedPageCounts.get(pn) || 0) + 1);
    });
    const matchedPages = Array.from(matchedPageCounts.keys()).sort((a, b) => a - b);
    const hasCrossPage = targetList.some((m) => (typeof m.pageNum === 'number' ? m.pageNum : currentPage) !== currentPage);
    const totalScanned = Math.max(1, scannedCount || 1);

    const bar = document.createElement('div');
    bar.id = 'utl-cleaner-bar';
    bar.style.cssText = 'position:fixed;left:16px;right:16px;bottom:16px;z-index:2147483647;background:#0f172a;color:#f8fafc;border:2px solid #f43f5e;border-radius:14px;padding:12px 16px;box-shadow:0 20px 50px rgba(0,0,0,0.45);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;font-family:"IBM Plex Sans Thai","Segoe UI",sans-serif;';

    const infoDiv = document.createElement('div');
    infoDiv.style.cssText = 'font-size:13px;line-height:1.45;';
    const strong = document.createElement('strong');
    strong.style.color = '#fda4af';
    const who = (cfg.name || cfg.en || 'พนักงาน') + (cfg.en ? (' (EN ' + cfg.en + ')') : '');
    const scanSuffix = totalScanned > 1 ? (' · สแกนครบ ' + totalScanned + ' หน้า') : '';
    const pageListText = matchedPages.map((p) => 'หน้า ' + (p + 1)).join(', ');

    if (targetList.length > 0) {
      const modeTag = onlyNotFull ? 'ที่ได้คะแนนไม่เต็ม ' : '';
      const skipTag = skippedFullCount > 0 ? (' · ข้ามคะแนนเต็ม ' + skippedFullCount + ' รายการ') : '';
      strong.textContent = hasCrossPage
        ? ('พบข้อสอบ' + modeTag + 'ของ ' + who + ' รวม ' + targetList.length + ' รายการ (' + pageListText + scanSuffix + skipTag + ')')
        : ('พบข้อสอบ' + modeTag + 'ของ ' + who + ' จำนวน ' + targetList.length + ' รายการ (' + pageListText + scanSuffix + skipTag + ') — ติ๊กเลือกให้แล้ว!');
    } else if (effectiveAll.length > 0 && onlyNotFull) {
      strong.style.color = '#86efac';
      strong.textContent = 'พบข้อสอบของ ' + who + ' จำนวน ' + effectiveAll.length + ' รายการ (ได้คะแนนเต็มทั้งหมด — ไม่ได้ติ๊กเลือกให้' + scanSuffix + ')';
    } else {
      strong.textContent = 'ไม่พบข้อสอบของ ' + who + ' ในแบบทดสอบนี้ (สแกนครบ ' + totalScanned + ' หน้า · Quiz ID: ' + cmid + ')';
    }
    infoDiv.appendChild(strong);

    const sub = document.createElement('div');
    sub.style.cssText = 'font-size:11.5px;color:#cbd5e1;margin-top:2px;';
    if (targetList.length > 0) {
      sub.textContent = 'Attempt IDs: ' + targetList.map((m) => m.attemptId).join(', ') +
        (hasCrossPage ? ' · กดปุ่มแดงเพื่อลบทั้งหมดทุกหน้าทีเดียวได้เลย' : ' · กดปุ่มลบสีแดงด้านขวาเพื่อลบได้ทันที');
    } else if (effectiveAll.length > 0 && onlyNotFull) {
      sub.textContent = 'หากต้องการลบข้อสอบที่ได้คะแนนเต็มด้วย ให้กดปุ่ม "เลือกทั้งหมดรวมเต็ม" ด้านขวา';
    } else {
      sub.textContent = 'คุณสามารถตรวจสอบตัวกรอง ชื่อ/นามสกุล ด้านบน หรือเปลี่ยนรหัสวิชาได้';
    }
    infoDiv.appendChild(sub);

    if (matchedPages.length > 1) {
      const navRow = document.createElement('div');
      navRow.style.cssText = 'display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-top:6px;';
      matchedPages.forEach((pNum) => {
        const cnt = matchedPageCounts.get(pNum) || 0;
        const pBtn = document.createElement('button');
        pBtn.type = 'button';
        const isHere = pNum === currentPage;
        pBtn.textContent = (isHere ? '● ' : '') + 'หน้า ' + (pNum + 1) + ' (' + cnt + ')';
        pBtn.style.cssText = isHere
          ? 'padding:3px 9px;border-radius:7px;border:1px solid #fb7185;background:rgba(244,63,94,0.28);color:#ffe4e6;font-size:11.5px;font-weight:700;cursor:default;'
          : 'padding:3px 9px;border-radius:7px;border:1px solid rgba(255,255,255,0.25);background:rgba(255,255,255,0.08);color:#e2e8f0;font-size:11.5px;font-weight:600;cursor:pointer;';
        if (!isHere) {
          pBtn.addEventListener('click', () => {
            const nextCfg = Object.assign({}, cfg, {
              cmid: String(cmid),
              scannedAll: true,
              scannedCount: totalScanned,
              allMatches: effectiveAll,
            });
            location.href = buildMoodleReportAutoUrl(cmid, nextCfg, pNum, true);
          });
        }
        navRow.appendChild(pBtn);
      });
      infoDiv.appendChild(navRow);
    }

    bar.appendChild(infoDiv);

    const actions = document.createElement('div');
    actions.style.cssText = 'display:flex;align-items:center;gap:8px;flex-wrap:wrap;';

    // Live toggle between "Only Not-Full Score" and "All Attempts" when full-score rows exist
    if (effectiveAll.length > 0 && fullScoreCount > 0) {
      const toggleBtn = document.createElement('button');
      toggleBtn.type = 'button';
      toggleBtn.textContent = onlyNotFull ? 'เลือกทั้งหมดรวมเต็ม' : 'เฉพาะคะแนนไม่เต็ม';
      toggleBtn.style.cssText = 'padding:8px 12px;border-radius:9px;border:1px solid #f59e0b;background:rgba(245,158,11,0.18);color:#fde68a;font-size:12px;font-weight:700;cursor:pointer;';
      toggleBtn.addEventListener('click', () => {
        const toggledCfg = Object.assign({}, cfg, { onlyNotFull: !onlyNotFull });
        highlightAndTickReportMatches(pageMatches, toggledCfg.onlyNotFull);
        showCleanerReportActionBar(pageMatches, toggledCfg, sesskey, cmid, effectiveAll, totalScanned);
      });
      actions.appendChild(toggleBtn);
    }

    if (targetList.length > 0) {
      if (hasCrossPage) {
        let armed = false;
        const delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.textContent = 'ลบข้อสอบทั้งหมดทุกหน้า (' + targetList.length + ' รายการ)';
        delBtn.style.cssText = 'padding:8px 14px;border-radius:9px;border:none;background:#e11d48;color:#fff;font-size:13px;font-weight:700;cursor:pointer;';

        const cancelArmBtn = document.createElement('button');
        cancelArmBtn.type = 'button';
        cancelArmBtn.textContent = 'ยกเลิก';
        cancelArmBtn.style.cssText = 'display:none;padding:8px 12px;border-radius:9px;border:1px solid rgba(255,255,255,0.28);background:rgba(255,255,255,0.1);color:#f8fafc;font-size:12.5px;font-weight:600;cursor:pointer;';
        cancelArmBtn.addEventListener('click', () => {
          armed = false;
          delBtn.textContent = 'ลบข้อสอบทั้งหมดทุกหน้า (' + targetList.length + ' รายการ)';
          delBtn.style.background = '#e11d48';
          cancelArmBtn.style.display = 'none';
        });

        delBtn.addEventListener('click', () => {
          if (!armed) {
            armed = true;
            delBtn.textContent = 'ยืนยันลบทั้ง ' + targetList.length + ' รายการ (ทุกหน้า)';
            delBtn.style.background = '#b91c1c';
            cancelArmBtn.style.display = 'inline-block';
            return;
          }
          delBtn.disabled = true;
          delBtn.textContent = 'กำลังส่งคำสั่งลบ...';
          submitMultiPageMoodleDelete(cmid, sesskey, targetList.map((m) => m.attemptId), cfg);
        });
        actions.appendChild(delBtn);
        actions.appendChild(cancelArmBtn);
      } else {
        const delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.textContent = 'ลบข้อสอบที่เลือก (' + targetList.length + ' รายการ)';
        delBtn.style.cssText = 'padding:8px 14px;border-radius:9px;border:none;background:#e11d48;color:#fff;font-size:13px;font-weight:700;cursor:pointer;';
        delBtn.addEventListener('click', () => {
          clearAllMoodleExamCaches();
          const nativeDel =
            document.getElementById('deleteattemptsbutton') ||
            document.querySelector('input[name="delete"], button[name="delete"]') ||
            document.querySelector('#attemptsform input[type="submit"][value*="Delete"], #attemptsform input[type="submit"][value*="ลบ"]');
          if (nativeDel) {
            nativeDel.scrollIntoView({ behavior: 'smooth', block: 'center' });
            nativeDel.click();
          } else {
            submitMultiPageMoodleDelete(cmid, sesskey, targetList.map((m) => m.attemptId), cfg);
          }
        });
        actions.appendChild(delBtn);
      }
    }

    if (cfg.returnUrl) {
      const backBtn = document.createElement('button');
      backBtn.type = 'button';
      backBtn.textContent = '← กลับหน้าลบข้อสอบ';
      backBtn.style.cssText = 'padding:8px 12px;border-radius:9px;border:1px solid #6366f1;background:#4f46e5;color:#fff;font-size:12.5px;font-weight:700;cursor:pointer;';
      backBtn.addEventListener('click', () => {
        const resParams = new URLSearchParams();
        resParams.set('utl_cleaner_result', '1');
        if (cmid) resParams.set('cmid', String(cmid));
        if (cfg.code) resParams.set('code', cfg.code);
        if (cfg.en) resParams.set('en', cfg.en);
        if (cfg.name) resParams.set('user', cfg.name);
        const baseRet = cfg.returnUrl.split('#')[0];
        location.href = baseRet + '#' + resParams.toString();
      });
      actions.appendChild(backBtn);
    }

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.textContent = 'ปิด';
    closeBtn.style.cssText = 'padding:8px 12px;border-radius:9px;border:1px solid rgba(255,255,255,0.22);background:rgba(255,255,255,0.08);color:#e2e8f0;font-size:12.5px;font-weight:600;cursor:pointer;';
    closeBtn.addEventListener('click', () => bar.remove());
    actions.appendChild(closeBtn);

    bar.appendChild(actions);
    document.body.appendChild(bar);
  }

  function highlightAndTickReportMatches(matches, onlyNotFull) {
    let firstScrollTarget = null;
    matches.forEach((m) => {
      const shouldTick = !(onlyNotFull && m.isFullScore);
      m.checkbox.checked = shouldTick;
      try { m.checkbox.dispatchEvent(new Event('change', { bubbles: true })); } catch (_e) {}
      if (shouldTick) {
        m.tr.style.outline = '2px solid #e11d48';
        m.tr.style.backgroundColor = 'rgba(244, 63, 94, 0.14)';
        if (!firstScrollTarget) firstScrollTarget = m.tr;
      } else {
        m.tr.style.outline = '2px dashed #10b981';
        m.tr.style.backgroundColor = 'rgba(16, 185, 129, 0.10)';
      }
    });
    const scrollEl = firstScrollTarget || (matches.length > 0 ? matches[0].tr : null);
    if (scrollEl) {
      try {
        scrollEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
      } catch (_e) {}
    }
  }

  async function handleCleanerAutoFlow(info) {
    const hashCfg = readCleanerFromHash();
    if (hashCfg) saveCleanerPending(hashCfg);
    const cfg = hashCfg || readCleanerPending();
    if (!cfg) return false;

    if (!info) {
      // Not logged in yet; pending config is already saved in sessionStorage and will resume right after login.
      return true;
    }

    // 1. On Quiz Report page: scan ALL pages in parallel, jump in 1 hop if on another page, tick & highlight, and show multi-page delete bar
    if (isQuizReportPage) {
      const qs = new URLSearchParams(location.search || '');
      const currentCmid = qs.get('id') || cfg.cmid || '';
      const currentPage = parseInt(qs.get('page') || '0', 10) || 0;
      const sesskey = extractSesskeyFromDoc(document);
      const pageMatches = scanReportDocForEmployee(document, cfg.en, cfg.name);

      // Already completed parallel all-page scan and landed on target page in 1 hop
      if (cfg.scannedAll) {
        saveCleanerPending(null);
        highlightAndTickReportMatches(pageMatches, !!cfg.onlyNotFull);
        showCleanerReportActionBar(pageMatches, cfg, sesskey, currentCmid, cfg.allMatches || null, cfg.scannedCount || 1);
        return true;
      }

      const otherPages = extractPaginationPages(document).filter((p) => p !== currentPage);

      // Multi-page report: scan ALL pages in parallel in one shot!
      if (otherPages.length > 0 && currentCmid) {
        const ov = createOverlay('กำลังสแกนรายชื่อทุกหน้าพร้อมกัน (' + (cfg.en || cfg.name || '-') + ')...');
        let scanResult = { allMatches: [], scannedCount: 1 };
        try {
          scanResult = await scanAllReportPagesInParallel(currentCmid, cfg, currentPage, pageMatches, ov);
        } catch (_err) {
          scanResult = {
            allMatches: pageMatches.map((m) => ({
              attemptId: m.attemptId,
              pageNum: currentPage,
              name: m.name || '',
              en: m.en || '',
              date: m.date || '',
              grade: m.grade || '',
              score: typeof m.score === 'number' ? m.score : null,
              maxGrade: typeof m.maxGrade === 'number' ? m.maxGrade : null,
              isFullScore: !!m.isFullScore,
            })),
            scannedCount: 1,
          };
        }
        ov.remove();

        const allMatches = scanResult.allMatches || [];
        const scannedCount = scanResult.scannedCount || 1;
        const preferredList = cfg.onlyNotFull ? allMatches.filter((m) => !m.isFullScore) : allMatches;
        const targetPool = preferredList.length > 0 ? preferredList : allMatches;
        const matchedPages = Array.from(new Set(targetPool.map((m) => m.pageNum))).sort((a, b) => a - b);
        const hasTargetOnCurrent = targetPool.some((m) => m.pageNum === currentPage);

        // If target attempt is NOT on current page, jump directly in 1 hop to their first matched page!
        if (!hasTargetOnCurrent && matchedPages.length > 0) {
          const nextCfg = Object.assign({}, cfg, {
            cmid: String(currentCmid),
            scannedAll: true,
            scannedCount,
            allMatches,
          });
          location.replace(buildMoodleReportAutoUrl(currentCmid, nextCfg, matchedPages[0], true));
          return true;
        }

        // Otherwise stay on current page, tick rows here, and expose ALL cross-page matches in the Delete bar
        saveCleanerPending(null);
        highlightAndTickReportMatches(pageMatches, !!cfg.onlyNotFull);
        showCleanerReportActionBar(pageMatches, cfg, sesskey, currentCmid, allMatches, scannedCount);
        return true;
      }

      // Single-page report
      saveCleanerPending(null);
      highlightAndTickReportMatches(pageMatches, !!cfg.onlyNotFull);
      showCleanerReportActionBar(pageMatches, cfg, sesskey, currentCmid, null, 1);
      return true;
    }

    // 2. If cmid is already known, jump straight to report.php
    if (cfg.cmid) {
      location.replace(buildMoodleReportAutoUrl(cfg.cmid, cfg, 0));
      return true;
    }

    // 3. On Course View page: discover quiz cmid(s) automatically
    if (isCourseViewPage) {
      const quizzes = extractQuizzesFromCourseDoc(document);
      if (quizzes.length === 1) {
        location.replace(buildMoodleReportAutoUrl(quizzes[0].cmid, cfg, 0));
        return true;
      }
      if (quizzes.length > 1) {
        const codeMatches = cfg.code
          ? quizzes.filter((q) => q.title.toUpperCase().indexOf(cfg.code) !== -1)
          : [];
        if (codeMatches.length === 1) {
          location.replace(buildMoodleReportAutoUrl(codeMatches[0].cmid, cfg, 0));
          return true;
        }
        showCleanerQuizPickerOverlay(quizzes, cfg);
        return true;
      }
      saveCleanerPending(null);
      return true;
    }

    // 4. On Course Search page: find course link matching cfg.code and jump to course/view.php
    if (isCourseSearchPage && cfg.code) {
      const codeUp = normCode(cfg.code);
      const links = Array.from(document.querySelectorAll('.coursebox a[href*="course/view.php"], .courses a[href*="course/view.php"], a[href*="/course/view.php?"]'));
      let matched =
        links.find((a) => cleanText(a.textContent || '').toUpperCase().indexOf('(' + codeUp + ')') !== -1) ||
        links.find((a) => cleanText(a.textContent || '').toUpperCase().indexOf(codeUp) !== -1) ||
        links[0];
      let cid = matched ? extractCourseIdFromHref(matched.getAttribute('href') || '') : '';
      if (!cid) {
        const box = document.querySelector('.coursebox[data-courseid]');
        if (box) {
          const dc = String(box.getAttribute('data-courseid') || '').trim();
          if (/^\d+$/.test(dc)) cid = dc;
        }
      }
      if (cid) {
        const nextCfg = Object.assign({}, cfg, { courseId: cid });
        saveCleanerPending(nextCfg);
        location.replace(MOODLE_BASE + '/course/view.php?id=' + encodeURIComponent(cid) + buildCleanerHash(nextCfg));
        return true;
      }
      saveCleanerPending(null);
      return true;
    }

    // 5. On any other Moodle page right after login: resume directly to courseId or search by code
    if (cfg.courseId) {
      location.replace(MOODLE_BASE + '/course/view.php?id=' + encodeURIComponent(cfg.courseId) + buildCleanerHash(cfg));
      return true;
    }
    if (cfg.code) {
      location.replace(MOODLE_BASE + '/course/search.php?search=' + encodeURIComponent(cfg.code) + buildCleanerHash(cfg));
      return true;
    }
    saveCleanerPending(null);
    return false;
  }

  function readCleanerLoginReturn() {
    try {
      const raw = sessionStorage.getItem(CLEANER_LOGIN_RETURN_KEY);
      if (!raw) return null;
      const obj = JSON.parse(raw);
      if (!obj || !obj.returnUrl) return null;
      if (obj.ts && Date.now() - Number(obj.ts) > CLEANER_TTL_MS) {
        sessionStorage.removeItem(CLEANER_LOGIN_RETURN_KEY);
        return null;
      }
      if (!/^https?:\/\/[^/]+\/.*attempt_cleaner/i.test(String(obj.returnUrl))) {
        sessionStorage.removeItem(CLEANER_LOGIN_RETURN_KEY);
        return null;
      }
      return obj;
    } catch (_err) {
      return null;
    }
  }

  function saveCleanerLoginReturn(returnUrl) {
    try {
      if (!returnUrl) {
        sessionStorage.removeItem(CLEANER_LOGIN_RETURN_KEY);
        return;
      }
      if (!/^https?:\/\/[^/]+\/.*attempt_cleaner/i.test(String(returnUrl))) return;
      sessionStorage.setItem(CLEANER_LOGIN_RETURN_KEY, JSON.stringify({ returnUrl: String(returnUrl), ts: Date.now() }));
      sessionStorage.removeItem(FLAG_KEY);
    } catch (_err) {}
  }

  function buildCleanerLoginBackUrl(baseReturnUrl, trainerName) {
    const cleanBase = String(baseReturnUrl || '').split('#')[0];
    const p = new URLSearchParams();
    p.set('utl_moodle_logged', '1');
    if (trainerName) p.set('trainer', trainerName);
    return cleanBase + '#' + p.toString();
  }

  function showCleanerLoginBanner(returnUrl, loggedInfo) {
    const old = document.getElementById('utl-cleaner-login-bar');
    if (old) old.remove();
    const bar = document.createElement('div');
    bar.id = 'utl-cleaner-login-bar';
    bar.style.cssText = 'position:fixed;top:12px;left:50%;transform:translateX(-50%);z-index:2147483647;max-width:94vw;background:#0f172a;color:#f8fafc;border:2px solid #6366f1;border-radius:12px;padding:10px 16px;box-shadow:0 16px 40px rgba(0,0,0,0.45);display:flex;align-items:center;gap:12px;flex-wrap:wrap;font-family:"IBM Plex Sans Thai","Segoe UI",sans-serif;font-size:13px;';

    const msg = document.createElement('span');
    if (loggedInfo && loggedInfo.user) {
      msg.textContent = 'เข้าสู่ระบบ Moodle เป็น "' + loggedInfo.user + '" อยู่แล้ว — กดไปหน้าลบข้อสอบได้เลย หรือออกจากระบบเพื่อสลับบัญชี Trainer';
    } else {
      msg.textContent = 'กรุณาล็อกอินบัญชี Trainer บน Moodle — เมื่อเข้าสู่ระบบเสร็จ ระบบจะพากลับหน้าลบข้อสอบให้อัตโนมัติ';
    }
    bar.appendChild(msg);

    if (loggedInfo && returnUrl) {
      const goBtn = document.createElement('button');
      goBtn.type = 'button';
      goBtn.textContent = 'ไปหน้าลบข้อสอบเลย →';
      goBtn.style.cssText = 'padding:6px 12px;border-radius:8px;border:none;background:#4f46e5;color:#fff;font-weight:700;font-size:12.5px;cursor:pointer;white-space:nowrap;';
      goBtn.addEventListener('click', () => {
        saveCleanerLoginReturn(null);
        location.replace(buildCleanerLoginBackUrl(returnUrl, loggedInfo.user || ''));
      });
      bar.appendChild(goBtn);
    }

    document.body.appendChild(bar);
  }

  // ติดตั้งตัวจับปุ่มส่งคำตอบข้อสอบบนหน้า summary.php / attempt.php
  if (isQuizSummaryPage || isQuizAttemptPage) {
    setupQuizSubmitWatcher();
  }

  if (isLoginPage) {
    const h = parseHashParams();
    if (h.get('utl_cleaner_login') === '1') {
      const retUrl = String(h.get('returnUrl') || '').trim();
      if (retUrl) saveCleanerLoginReturn(retUrl);
      const savedRet = readCleanerLoginReturn();
      if (savedRet) {
        showCleanerLoginBanner(savedRet.returnUrl, getLoggedInUserInfo());
      }
      return;
    }
    const existingLoginRet = readCleanerLoginReturn();
    if (existingLoginRet) {
      showCleanerLoginBanner(existingLoginRet.returnUrl, getLoggedInUserInfo());
      return;
    }
    const cleanerHash = readCleanerFromHash();
    if (cleanerHash) {
      saveCleanerPending(cleanerHash);
      return;
    }
    if (h.get('utl_exam_flow') === '1') {
      const hEn = h.get('en') || '';
      const hUser = h.get('user') || '';
      const hPriority = h.get('priority') || '';
      const hForce = h.get('force') === '1';
      const hResync = h.get('resync') === '1';

      // ถ้ากดปุ่ม "ซิงค์ข้อสอบใหม่" มาแล้วล็อกอิน Moodle อยู่แล้ว:
      // - ถ้าชื่อบัญชีตรงกับพนักงานที่ดูอยู่ (หรือไม่ได้ระบุชื่อ) -> ซิงค์ใหม่ทั้งหมดทันทีไม่ต้องล็อกอินซ้ำ!
      // - ถ้าล็อกอินค้างบัญชีอื่น (เช่น Trainer) -> แสดงแถบให้เลือกซิงค์ด้วยบัญชีนี้เลย หรือออกจากระบบเพื่อสลับบัญชี
      const alreadyLogged = getLoggedInUserInfo();
      if (alreadyLogged && hResync) {
        const curName = normPersonName(alreadyLogged.user || '');
        const wantName = normPersonName(hUser || '');
        const samePerson = !wantName || !curName || curName === wantName || curName.indexOf(wantName) !== -1 || wantName.indexOf(curName) !== -1;
        const pCodes = hPriority ? hPriority.split(',').map((c) => normCode(c)).filter(Boolean) : [];
        if (samePerson) {
          try {
            sessionStorage.removeItem(FLAG_KEY);
            sessionStorage.removeItem(HINT_EN_KEY);
            sessionStorage.removeItem(HINT_USER_KEY);
            sessionStorage.removeItem(HINT_PRIORITY_KEY);
            sessionStorage.removeItem(HINT_FORCE_KEY);
            sessionStorage.removeItem(HINT_RESYNC_KEY);
          } catch (_err) {}
          void syncAndRedirect(alreadyLogged, hEn, hUser, {
            overlayTitle: 'กำลังซิงค์ผลสอบใหม่ทั้งหมดจาก Moodle...',
            priorityCodes: pCodes,
            forceFresh: true,
          });
          return;
        }
        // ต่างบัญชี: เก็บ flag ไว้เผื่อกดออกจากระบบแล้วล็อกอินใหม่ พร้อมโชว์แถบช่วย
        try {
          sessionStorage.setItem(FLAG_KEY, '1');
          if (hEn) sessionStorage.setItem(HINT_EN_KEY, hEn);
          else sessionStorage.removeItem(HINT_EN_KEY);
          if (hUser) sessionStorage.setItem(HINT_USER_KEY, hUser);
          else sessionStorage.removeItem(HINT_USER_KEY);
          if (hPriority) sessionStorage.setItem(HINT_PRIORITY_KEY, hPriority);
          else sessionStorage.removeItem(HINT_PRIORITY_KEY);
          sessionStorage.setItem(HINT_FORCE_KEY, '1');
          sessionStorage.setItem(HINT_RESYNC_KEY, '1');
        } catch (_err) {}
        const oldBar = document.getElementById('utl-resync-switch-bar');
        if (oldBar) oldBar.remove();
        const bar = document.createElement('div');
        bar.id = 'utl-resync-switch-bar';
        bar.style.cssText = 'position:fixed;top:12px;left:50%;transform:translateX(-50%);z-index:2147483647;max-width:94vw;background:#0f172a;color:#f8fafc;border:2px solid #10b981;border-radius:12px;padding:10px 16px;box-shadow:0 16px 40px rgba(0,0,0,0.45);display:flex;align-items:center;gap:12px;flex-wrap:wrap;font-family:"IBM Plex Sans Thai","Segoe UI",sans-serif;font-size:13px;';
        const msg = document.createElement('span');
        msg.textContent = 'ขณะนี้ล็อกอินเป็น "' + (alreadyLogged.user || '-') + '" (ต่างจาก ' + hUser + ') — กดออกจากระบบเพื่อสลับบัญชีพนักงาน หรือกดซิงค์บัญชีนี้เลย';
        bar.appendChild(msg);
        const goNowBtn = document.createElement('button');
        goNowBtn.type = 'button';
        goNowBtn.textContent = '↻ ซิงค์ด้วยบัญชีนี้เลย';
        goNowBtn.style.cssText = 'padding:6px 12px;border-radius:8px;border:none;background:#10b981;color:#fff;font-weight:700;font-size:12.5px;cursor:pointer;white-space:nowrap;';
        goNowBtn.addEventListener('click', () => {
          bar.remove();
          void syncAndRedirect(alreadyLogged, '', alreadyLogged.user || '', {
            overlayTitle: 'กำลังซิงค์ผลสอบใหม่ทั้งหมดจาก Moodle...',
            priorityCodes: pCodes,
            forceFresh: true,
          });
        });
        bar.appendChild(goNowBtn);
        document.body.appendChild(bar);
        return;
      }

      try {
        sessionStorage.setItem(FLAG_KEY, '1');
        if (hEn) sessionStorage.setItem(HINT_EN_KEY, hEn);
        else sessionStorage.removeItem(HINT_EN_KEY);
        if (hUser) sessionStorage.setItem(HINT_USER_KEY, hUser);
        else sessionStorage.removeItem(HINT_USER_KEY);
        if (hPriority) sessionStorage.setItem(HINT_PRIORITY_KEY, hPriority);
        else sessionStorage.removeItem(HINT_PRIORITY_KEY);
        if (hForce || hResync) sessionStorage.setItem(HINT_FORCE_KEY, '1');
        else sessionStorage.removeItem(HINT_FORCE_KEY);
        if (hResync) sessionStorage.setItem(HINT_RESYNC_KEY, '1');
        else sessionStorage.removeItem(HINT_RESYNC_KEY);
      } catch (_err) {}
    }
    return;
  }

  const info = getLoggedInUserInfo();
  if (!info) return;

  // กรณีที่ -1: เพิ่งล็อกอิน Moodle เสร็จจากการกดปุ่ม "ลบข้อสอบ" -> พากลับไปหน้า attempt_cleaner ทันที
  const pendingLoginRet = readCleanerLoginReturn();
  if (pendingLoginRet && pendingLoginRet.returnUrl) {
    saveCleanerLoginReturn(null);
    location.replace(buildCleanerLoginBackUrl(pendingLoginRet.returnUrl, info.user || ''));
    return;
  }

  // กรณีที่ 0: โหมด Attempt Cleaner Auto (เลือกวิชา -> ดึง Quiz -> เปิดหน้า Report -> ติ๊กเลือกพนักงานให้อัตโนมัติ)
  if (readCleanerFromHash() || readCleanerPending()) {
    void handleCleanerAutoFlow(info);
    return;
  }

  // กรณีที่ 1: เพิ่งทำข้อสอบเสร็จแล้วเด้งมาหน้า review.php หรือ view.php
  // ตรวจจับ 3 ชั้น: (1) flag จากปุ่มส่งข้อสอบ (sessionStorage/localStorage) (2) referrer จาก summary/attempt/processattempt
  // (3) พบผลสอบใหม่ที่เพิ่งส่งภายใน 2 นาทีบนหน้าปัจจุบันและยังไม่เคยส่งกลับหน้า exam.php (กัน loop ด้วย signature)
  if (isQuizPostSubmitPage) {
    const subState = readAfterSubmitState();
    const hasSubmitFlag = subState.flag === '1' && subState.ts > 0 && Date.now() - subState.ts <= SUBMIT_WINDOW_MS;
    const refUrl = String(document.referrer || '');
    const fromQuizAttemptFlow = /\/mod\/quiz\/(summary|attempt|processattempt)\.php/i.test(refUrl);

    let hasFreshUnsentAttempt = false;
    let detectedCourseId = subState.cid || findCurrentCourseId();
    if (!hasSubmitFlag && !fromQuizAttemptFlow && info.uid) {
      const curCourse = findCurrentCourseInfo();
      if (curCourse && curCourse.code && !curCourse.code.startsWith('COURSE-')) {
        if (!detectedCourseId && curCourse.id) detectedCourseId = curCourse.id;
        let freshAttempt = null;
        let attemptCount = 0;
        if (/\/mod\/quiz\/view\.php$/i.test(path)) {
          const vAtts = parseQuizAttemptsFromDoc(document, curCourse.code, curCourse.title);
          if (vAtts.length > 0) {
            vAtts.sort((a, b) => parseAttemptDateTs(b.date) - parseAttemptDateTs(a.date));
            freshAttempt = vAtts[0];
            attemptCount = vAtts.length;
          }
        } else {
          const rev = parseReviewPageAttempt(document, curCourse);
          if (rev && rev.exam) {
            freshAttempt = rev.exam;
            attemptCount = 1;
          }
        }
        if (freshAttempt) {
          const attTs = parseAttemptDateTs(freshAttempt.date);
          const diffMs = attTs > 0 ? Math.abs(Date.now() - attTs) : Infinity;
          const sig = buildAutoSentSig(info.uid, curCourse.code, attemptCount, freshAttempt);
          if (diffMs <= 120 * 1000 && sig && sig !== getLastAutoSentSig()) {
            hasFreshUnsentAttempt = true;
          }
        }
      }
    }

    if (hasSubmitFlag || fromQuizAttemptFlow || hasFreshUnsentAttempt) {
      let savedEn = '';
      let savedUser = '';
      try {
        savedEn =
          (info.uid && (sessionStorage.getItem(LAST_EN_PREFIX + info.uid) || localStorage.getItem(LAST_EN_PREFIX + info.uid))) ||
          sessionStorage.getItem(HINT_EN_KEY) ||
          '';
        savedUser =
          (info.uid && (sessionStorage.getItem(LAST_USER_PREFIX + info.uid) || localStorage.getItem(LAST_USER_PREFIX + info.uid))) ||
          sessionStorage.getItem(HINT_USER_KEY) ||
          '';
      } catch (_err) {}
      clearAfterSubmit();
      // ถ้าเคยซิงก์รายวิชาของพนักงานคนนี้ไปแล้ว ใช้อัปเดตด่วนเฉพาะวิชาที่เพิ่งส่งทันที (~0.2 วินาที!)
      if (hasSyncedBefore(info.uid)) {
        void fastPostSubmitRedirect(info, savedEn, savedUser, detectedCourseId);
      } else {
        void syncAndRedirect(info, savedEn, savedUser, {
          overlayTitle: 'ส่งคำตอบเรียบร้อยแล้ว! กำลังอัปเดตผลสอบล่าสุด...',
          priorityCourseId: detectedCourseId,
        });
      }
      return;
    } else if (subState.flag === '1') {
      clearAfterSubmit();
    }
  }

  // กรณีที่ 2: เพิ่ง Login เสร็จหลังจากเปิดมาจากปุ่ม Exam (หรือถูก redirect จาก login เพราะล็อกอินอยู่แล้วพร้อม #utl_exam_flow=1)
  const directHash = parseHashParams();
  const hasDirectFlow = directHash.get('utl_exam_flow') === '1';
  let pending = '';
  try {
    pending = sessionStorage.getItem(FLAG_KEY) || '';
  } catch (_err) {
    if (!hasDirectFlow) return;
  }
  if (pending !== '1' && !hasDirectFlow) return;

  let hintEn = '';
  let hintUser = '';
  let hintPriority = '';
  let hintForce = '';
  let hintResync = '';
  try {
    hintEn = sessionStorage.getItem(HINT_EN_KEY) || directHash.get('en') || '';
    hintUser = sessionStorage.getItem(HINT_USER_KEY) || directHash.get('user') || '';
    hintPriority = sessionStorage.getItem(HINT_PRIORITY_KEY) || directHash.get('priority') || '';
    hintForce = sessionStorage.getItem(HINT_FORCE_KEY) || directHash.get('force') || '';
    hintResync = sessionStorage.getItem(HINT_RESYNC_KEY) || directHash.get('resync') || '';
    sessionStorage.removeItem(FLAG_KEY);
    sessionStorage.removeItem(HINT_EN_KEY);
    sessionStorage.removeItem(HINT_USER_KEY);
    sessionStorage.removeItem(HINT_PRIORITY_KEY);
    sessionStorage.removeItem(HINT_FORCE_KEY);
    sessionStorage.removeItem(HINT_RESYNC_KEY);
  } catch (_err) {
    hintEn = directHash.get('en') || '';
    hintUser = directHash.get('user') || '';
    hintPriority = directHash.get('priority') || '';
    hintForce = directHash.get('force') || '';
    hintResync = directHash.get('resync') || '';
  }

  const priorityCodes = hintPriority
    ? hintPriority.split(',').map((c) => normCode(c)).filter(Boolean)
    : [];
  const isResync = hintResync === '1';

  void syncAndRedirect(info, hintEn, hintUser, {
    overlayTitle: isResync ? 'กำลังซิงค์ผลสอบใหม่ทั้งหมดจาก Moodle...' : 'กำลังดึงรายวิชาและผลสอบจาก Moodle...',
    priorityCodes,
    forceFresh: hintForce === '1' || isResync,
  });
})();

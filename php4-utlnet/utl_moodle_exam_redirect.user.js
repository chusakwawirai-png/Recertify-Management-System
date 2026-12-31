// ==UserScript==
// @name         UTL Moodle Login -> Exam Dashboard Redirect
// @namespace    http://utlnet/
// @version      2.7.0
// @description  ดึงผลสอบครบทุกวิชา รองรับคอร์สที่มีหลายแบบทดสอบ (เช่น 15-50 ห้องสอบต่อวิชา) + อ่านคะแนนตรงจากหน้า quiz view ทันที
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
  const HINT_EN_KEY = 'utl_exam_hint_en';
  const HINT_USER_KEY = 'utl_exam_hint_user';
  const HINT_PRIORITY_KEY = 'utl_exam_hint_priority';
  const HINT_FORCE_KEY = 'utl_exam_hint_force';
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
    let m = href.match(/\/course\/view\.php\?[^#]*[?&]id=(\d+)/i);
    if (m) return m[1];
    m = href.match(/\/user\/view\.php\?[^#]*[?&]course=(\d+)/i);
    if (m) return m[1];
    m = href.match(/\/grade\/report\/user\/index\.php\?[^#]*[?&]id=(\d+)/i);
    if (m) return m[1];
    m = href.match(/\/course\/user\.php\?[^#]*[?&]id=(\d+)/i);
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

  async function fetchCourseExams(course, overviewGrades, quizMapCache, forceFresh) {
    const codeKey = normCode(course.code);
    const ids = Array.isArray(course.ids) && course.ids.length > 0 ? course.ids : (course.id ? [String(course.id)] : []);
    const allResults = [];
    let allOk = true;

    for (let i = 0; i < ids.length; i++) {
      const res = await fetchSingleCourseIdExams(codeKey, course.title, ids[i], overviewGrades, quizMapCache, forceFresh);
      if (!res.ok) allOk = false;
      res.exams.forEach((ex) => allResults.push(ex));
    }

    // ถ้าไม่มี attempt จากหน้า quiz / user grade report เลย แต่มีคะแนนรวมในหน้า overview ให้ใช้คะแนนนั้นแทน
    if (allResults.length === 0 && overviewGrades.has(codeKey)) {
      allResults.push(overviewGrades.get(codeKey));
    }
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

  function buildDestinationUrl(uid, en, user, courses, exams) {
    const params = new URLSearchParams();
    if (uid) params.set('uid', uid);
    if (en) params.set('en', en);
    if (user) params.set('user', user);

    if (courses.length > 0) {
      const compactCourses = courses.map((c) => [c.code, c.title, c.id]);
      params.set('courses', JSON.stringify(compactCourses));
    }

    // Deduplicate exams and keep newest attempts per course so latest results are never truncated out
    const seen = new Set();
    const dedupExams = [];
    exams.forEach((ex) => {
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
      t.includes('submit all and finish')
    );
  }

  function isCancelText(text) {
    const t = cleanText(text).toLowerCase();
    if (!t) return false;
    return (
      t === 'ยกเลิก' ||
      t === 'cancel' ||
      t.includes('return to attempt') ||
      t.includes('กลับไปทำแบบทดสอบ')
    );
  }

  function markAfterSubmit() {
    try {
      sessionStorage.setItem(AFTER_SUBMIT_KEY, '1');
      sessionStorage.setItem(SUBMIT_TS_KEY, String(Date.now()));
      const cid = findCurrentCourseId();
      if (cid) sessionStorage.setItem(SUBMIT_COURSE_KEY, cid);
    } catch (_err) {}
  }

  function clearAfterSubmit() {
    try {
      sessionStorage.removeItem(AFTER_SUBMIT_KEY);
      sessionStorage.removeItem(SUBMIT_TS_KEY);
      sessionStorage.removeItem(SUBMIT_COURSE_KEY);
    } catch (_err) {}
  }

  function setupQuizSubmitWatcher() {
    // ตรวจจับทั้งการคลิกปุ่มยืนยัน "ส่งคำตอบแล้วสิ้นสุดการทำแบบทดสอบ" และ event submit ของฟอร์ม processattempt.php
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
        if (isQuizConfirmSubmitText(label)) {
          // ตรวจว่าอยู่ใน dialog การยืนยันหรือฟอร์มส่งจริง (กันกรณีคลิกปุ่มแรกเพื่อแค่เปิดกล่องยืนยัน แล้วมากดยกเลิกทีหลัง)
          const inDialog = Boolean(
            el.closest('.confirmation-dialogue, .moodle-dialogue, .moodle-dialogue-confirm, .modal, .modal-dialog, [role="dialog"]')
          );
          const inProcessForm = Boolean(el.closest('form[action*="processattempt.php"]'));
          if (inDialog || inProcessForm) {
            markAfterSubmit();
          }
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
          if (info.uid && hintEn) sessionStorage.setItem(LAST_EN_PREFIX + info.uid, hintEn);
          if (info.uid && (info.user || hintUser)) sessionStorage.setItem(LAST_USER_PREFIX + info.uid, info.user || hintUser);
          if (info.uid && direct.course && direct.exam) {
            const fc = loadFullCache(info.uid);
            const cKey = normCode(direct.course.code);
            const prevList = Array.isArray(fc.attempts[cKey]) ? fc.attempts[cKey] : [];
            fc.attempts[cKey] = [direct.exam].concat(prevList).slice(0, MAX_ATTEMPTS_PER_COURSE_CACHE);
            fc.checkedAt[cKey] = Date.now();
            saveFullCache(info.uid, fc);
          }
        } catch (_err) {}
        overlay.update('เสร็จเรียบร้อย! กำลังกลับไปหน้า UTL e-Learning...', 100);
        const dest = buildDestinationUrl(info.uid, hintEn, info.user || hintUser, [direct.course], [direct.exam]);
        location.replace(dest);
        return;
      }

      // 1b) อ่านผลสอบสดจากหน้า mod/quiz/view.php ทันที (จับได้แม้คอร์สจะมี 20+ ห้องสอบ และไม่ต้องยิง request เพิ่ม!)
      if (/\/mod\/quiz\/view\.php$/i.test(path) && courseInfo && courseInfo.code && !courseInfo.code.startsWith('COURSE-')) {
        const viewAttempts = parseQuizAttemptsFromDoc(document, courseInfo.code, courseInfo.title);
        if (viewAttempts.length > 0) {
          try {
            if (info.uid && hintEn) sessionStorage.setItem(LAST_EN_PREFIX + info.uid, hintEn);
            if (info.uid && (info.user || hintUser)) sessionStorage.setItem(LAST_USER_PREFIX + info.uid, info.user || hintUser);
            if (info.uid) {
              const fc = loadFullCache(info.uid);
              const cKey = normCode(courseInfo.code);
              const prevList = Array.isArray(fc.attempts[cKey]) ? fc.attempts[cKey] : [];
              fc.attempts[cKey] = viewAttempts
                .concat(prevList)
                .sort((a, b) => parseAttemptDateTs(b.date) - parseAttemptDateTs(a.date))
                .slice(0, MAX_ATTEMPTS_PER_COURSE_CACHE);
              fc.checkedAt[cKey] = Date.now();
              saveFullCache(info.uid, fc);
            }
          } catch (_err) {}
          overlay.update('เสร็จเรียบร้อย! กำลังกลับไปหน้า UTL e-Learning...', 100);
          const dest = buildDestinationUrl(info.uid, hintEn, info.user || hintUser, [courseInfo], viewAttempts);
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
          const dest = buildDestinationUrl(info.uid, hintEn, info.user || hintUser, [courseInfo], fetchRes.exams);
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

      // เติมผลสอบจากแคชสำหรับวิชาที่ไม่ได้ดึงซ้ำรอบนี้ (ไม่ตกหล่นวิชาใดเลย)
      courses.forEach((c) => {
        const code = normCode(c.code);
        if (fetchedCodes.has(code)) return;
        const cachedAtts = fullCache.attempts[code];
        if (Array.isArray(cachedAtts) && cachedAtts.length > 0) {
          cachedAtts.forEach((x) => allExams.push(x));
        } else if (overviewGrades.has(code)) {
          allExams.push(overviewGrades.get(code));
        }
      });

      // เติม overview เผื่อมีรหัสวิชาอื่นที่ไม่อยู่ใน courseMap
      const seenCodeInAll = new Set(allExams.map((x) => normCode(x.code)));
      overviewGrades.forEach((v, k) => {
        if (!seenCodeInAll.has(normCode(k))) {
          allExams.push(v);
        }
      });

      saveQuizMapCache(quizMapCache);
      saveFullCache(info.uid, fullCache);
      saveOverviewCache(info.uid, overviewGrades);

      const finalEn = profileEn || hintEn;
      try {
        if (info.uid && finalEn) sessionStorage.setItem(LAST_EN_PREFIX + info.uid, finalEn);
        if (info.uid && resolvedUser) sessionStorage.setItem(LAST_USER_PREFIX + info.uid, resolvedUser);
      } catch (_err) {}

      overlay.update('เสร็จเรียบร้อย! กำลังเปิดหน้า UTL e-Learning...', 100);
      const dest = buildDestinationUrl(info.uid, finalEn, resolvedUser, courses, allExams);
      location.replace(dest);
    } catch (_err) {
      overlay.remove();
      const courses = Array.from(courseMap.values());
      const fallbackEn = profileEn || hintEn;
      location.replace(buildDestinationUrl(info.uid, fallbackEn, resolvedUser, courses, Array.from(overviewGrades.values())));
    }
  }

  // ติดตั้งตัวจับปุ่มส่งคำตอบข้อสอบบนหน้า summary.php / attempt.php
  if (isQuizSummaryPage || isQuizAttemptPage) {
    setupQuizSubmitWatcher();
  }

  if (isLoginPage) {
    const h = parseHashParams();
    if (h.get('utl_exam_flow') === '1') {
      try {
        sessionStorage.setItem(FLAG_KEY, '1');
        if (h.get('en')) sessionStorage.setItem(HINT_EN_KEY, h.get('en'));
        else sessionStorage.removeItem(HINT_EN_KEY);
        if (h.get('user')) sessionStorage.setItem(HINT_USER_KEY, h.get('user'));
        else sessionStorage.removeItem(HINT_USER_KEY);
        if (h.get('priority')) sessionStorage.setItem(HINT_PRIORITY_KEY, h.get('priority'));
        else sessionStorage.removeItem(HINT_PRIORITY_KEY);
        if (h.get('force') === '1') sessionStorage.setItem(HINT_FORCE_KEY, '1');
        else sessionStorage.removeItem(HINT_FORCE_KEY);
      } catch (_err) {}
    }
    return;
  }

  const info = getLoggedInUserInfo();
  if (!info) return;

  // กรณีที่ 1: เพิ่งกดยืนยัน "ส่งคำตอบแล้วสิ้นสุดการทำแบบทดสอบ" และเด้งมาหน้า review.php หรือ view.php
  if (isQuizPostSubmitPage) {
    let afterSubmit = '';
    let submitTs = 0;
    let priorityCourseId = '';
    try {
      afterSubmit = sessionStorage.getItem(AFTER_SUBMIT_KEY) || '';
      submitTs = parseInt(sessionStorage.getItem(SUBMIT_TS_KEY) || '0', 10) || 0;
      priorityCourseId = sessionStorage.getItem(SUBMIT_COURSE_KEY) || findCurrentCourseId();
    } catch (_err) {}

    if (afterSubmit === '1' && submitTs > 0 && Date.now() - submitTs <= SUBMIT_WINDOW_MS) {
      let savedEn = '';
      let savedUser = '';
      try {
        savedEn =
          (info.uid && sessionStorage.getItem(LAST_EN_PREFIX + info.uid)) ||
          sessionStorage.getItem(HINT_EN_KEY) ||
          '';
        savedUser =
          (info.uid && sessionStorage.getItem(LAST_USER_PREFIX + info.uid)) ||
          sessionStorage.getItem(HINT_USER_KEY) ||
          '';
      } catch (_err) {}
      clearAfterSubmit();
      // ถ้าเคยซิงก์รายวิชาของพนักงานคนนี้ไปแล้ว ใช้อัปเดตด่วนเฉพาะวิชาที่เพิ่งส่งทันที (~0.2 วินาที!)
      if (hasSyncedBefore(info.uid)) {
        void fastPostSubmitRedirect(info, savedEn, savedUser, priorityCourseId);
      } else {
        void syncAndRedirect(info, savedEn, savedUser, {
          overlayTitle: 'ส่งคำตอบเรียบร้อยแล้ว! กำลังอัปเดตผลสอบล่าสุด...',
          priorityCourseId,
        });
      }
      return;
    } else if (afterSubmit === '1') {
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
  try {
    hintEn = sessionStorage.getItem(HINT_EN_KEY) || directHash.get('en') || '';
    hintUser = sessionStorage.getItem(HINT_USER_KEY) || directHash.get('user') || '';
    hintPriority = sessionStorage.getItem(HINT_PRIORITY_KEY) || directHash.get('priority') || '';
    hintForce = sessionStorage.getItem(HINT_FORCE_KEY) || directHash.get('force') || '';
    sessionStorage.removeItem(FLAG_KEY);
    sessionStorage.removeItem(HINT_EN_KEY);
    sessionStorage.removeItem(HINT_USER_KEY);
    sessionStorage.removeItem(HINT_PRIORITY_KEY);
    sessionStorage.removeItem(HINT_FORCE_KEY);
  } catch (_err) {
    hintEn = directHash.get('en') || '';
    hintUser = directHash.get('user') || '';
    hintPriority = directHash.get('priority') || '';
    hintForce = directHash.get('force') || '';
  }

  const priorityCodes = hintPriority
    ? hintPriority.split(',').map((c) => normCode(c)).filter(Boolean)
    : [];

  void syncAndRedirect(info, hintEn, hintUser, {
    overlayTitle: 'กำลังดึงรายวิชาและผลสอบจาก Moodle...',
    priorityCodes,
    forceFresh: hintForce === '1',
  });
})();

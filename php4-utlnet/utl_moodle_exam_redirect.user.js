// ==UserScript==
// @name         UTL Moodle Login -> Exam Dashboard Redirect
// @namespace    http://utlnet/
// @version      2.0.0
// @description  เมื่อเปิดหน้า Moodle Login จากปุ่ม Exam ใน Certification System 2.0 หลัง Login เสร็จจะดึงรายวิชา รหัสวิชา และผลสอบล่าสุดของพนักงานคนนั้นจาก Moodle แล้วเปลี่ยนไปหน้า UTL e-Learning (exam.php) ให้อัตโนมัติ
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
  const HINT_EN_KEY = 'utl_exam_hint_en';
  const HINT_USER_KEY = 'utl_exam_hint_user';
  const MAX_HASH_LENGTH = 120000;
  const MAX_CONCURRENCY = 5;
  const MAX_QUIZZES_PER_COURSE = 4;

  const path = location.pathname || '';
  const isLoginPage = /\/login\/index\.php$/i.test(path);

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
    m = href.match(/\/user\/view\.php\?[^#]*[?&]course=(\d+)/i);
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

  function createOverlay() {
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
    title.textContent = 'กำลังดึงรายวิชาและผลสอบจาก Moodle...';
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

  async function fetchDoc(url) {
    try {
      const res = await fetch(url, { credentials: 'same-origin' });
      if (!res.ok) return null;
      const html = await res.text();
      return new DOMParser().parseFromString(html, 'text/html');
    } catch (_err) {
      return null;
    }
  }

  function addCourseCandidate(courseMap, id, rawTitle, strict) {
    if (!id || !/^\d+$/.test(String(id)) || String(id) === '1') return;
    const text = cleanText(rawTitle);
    if (!text) return;

    const parsed = extractCodeAndTitle(text, id);
    if (!parsed) return;
    // ถ้าไม่ใช่หน้า profile/overview/my courses ให้ข้ามชื่อที่ไม่มีรหัสวิชา (ป้องกันเมนูปน)
    if (strict && parsed.code.startsWith('COURSE-')) return;

    const prev = courseMap.get(parsed.code);
    const betterTitle =
      parsed.title && parsed.title !== parsed.code
        ? parsed.title
        : (prev && prev.title) || parsed.title || text;
    courseMap.set(parsed.code, {
      code: parsed.code,
      title: betterTitle,
      id: String(id),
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

    // อ่านคะแนนภาพรวมจากหน้า grade/report/overview/index.php (ถ้ามี)
    if (opts.isOverview && overviewGrades) {
      const rows = doc.querySelectorAll('table#overview-grade tbody tr, table.generaltable tbody tr');
      rows.forEach((tr) => {
        const a = tr.querySelector('a[href*="course/view.php?id="], a[href*="grade/report/user/index.php?id="]');
        if (!a) return;
        const cid = extractCourseIdFromHref(a.getAttribute('href') || '');
        const parsed = extractCodeAndTitle(cleanText(a.textContent), cid);
        if (!parsed) return;
        const cells = tr.querySelectorAll('td');
        if (cells.length >= 2) {
          const gradeText = cleanText(cells[cells.length - 1].textContent);
          if (gradeText && gradeText !== '-' && /\d/.test(gradeText)) {
            overviewGrades.set(parsed.code, {
              code: parsed.code,
              quiz: parsed.title,
              date: '',
              year: '',
              grade: gradeText,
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

  function parseQuizAttemptsFromDoc(doc, code, fallbackQuizTitle) {
    const out = [];
    if (!doc) return out;
    const heading = doc.querySelector('#page-header h1, .page-header-headings h1, [role="main"] h2, [role="main"] h1');
    const quizTitle = cleanText(heading ? heading.textContent : '') || fallbackQuizTitle || code;

    const rows = doc.querySelectorAll('table.quizattemptsummary tbody tr');
    if (rows.length === 0) return out;

    // หา index ของคอลัมน์จาก thead เพื่อรองรับทั้ง Moodle ภาษาไทยและอังกฤษ
    const ths = Array.from(doc.querySelectorAll('table.quizattemptsummary thead th')).map((th) =>
      cleanText(th.textContent).toLowerCase()
    );
    let stateIdx = -1;
    let gradeIdx = -1;
    ths.forEach((h, i) => {
      if (stateIdx === -1 && /(state|status|สถานะ|submitted|เสร็จ)/i.test(h)) stateIdx = i;
      if (gradeIdx === -1 && /(grade|mark|score|คะแนน|เกรด)/i.test(h)) gradeIdx = i;
    });

    rows.forEach((tr) => {
      const cells = Array.from(tr.querySelectorAll('td, th'));
      if (cells.length < 2) return;
      const texts = cells.map((c) => cleanText(c.textContent));

      // หาวันที่ส่งข้อสอบจากข้อความในคอลัมน์สถานะ
      let dateText = '';
      if (stateIdx >= 0 && texts[stateIdx]) {
        dateText = texts[stateIdx]
          .replace(/^(Finished|Submitted|เสร็จสิ้น|ส่งแล้ว)\s*/i, '')
          .trim();
      }
      if (!dateText) {
        for (let i = 0; i < texts.length; i++) {
          if (/\d{4}/.test(texts[i]) && /(\d{1,2}:\d{2}|am|pm|ม\.ค\.|ก\.พ\.|มี\.ค\.|เม\.ย\.|พ\.ค\.|มิ\.ย\.|ก\.ค\.|ส\.ค\.|ก\.ย\.|ต\.ค\.|พ\.ย\.|ธ\.ค\.|jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)/i.test(texts[i])) {
            dateText = texts[i].replace(/^(Finished|Submitted|เสร็จสิ้น|ส่งแล้ว)\s*/i, '').trim();
            break;
          }
        }
      }

      // หาคะแนน (เช่น 8.00 / 20.00 หรือ 100.00 หรือ 100%)
      let gradeText = '';
      if (gradeIdx >= 0 && texts[gradeIdx] && /\d/.test(texts[gradeIdx])) {
        gradeText = texts[gradeIdx];
      }
      if (!gradeText) {
        for (let i = texts.length - 1; i >= 0; i--) {
          if (/^\d+(?:\.\d+)?\s*(?:\/\s*\d+(?:\.\d+)?|%)$/.test(texts[i])) {
            gradeText = texts[i];
            break;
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
        code,
        quiz: quizTitle,
        date: dateText,
        year,
        grade: gradeText,
      });
    });

    return out;
  }

  async function fetchCourseExams(course, overviewGrades) {
    const results = [];
    const quizIndexDoc = await fetchDoc(MOODLE_BASE + '/mod/quiz/index.php?id=' + encodeURIComponent(course.id));
    if (quizIndexDoc) {
      const seenQuizIds = new Set();
      const quizLinks = [];
      quizIndexDoc.querySelectorAll('a[href*="mod/quiz/view.php?id="]').forEach((a) => {
        const href = a.getAttribute('href') || '';
        const m = href.match(/id=(\d+)/);
        if (!m || seenQuizIds.has(m[1])) return;
        seenQuizIds.add(m[1]);
        quizLinks.push({
          url: MOODLE_BASE + '/mod/quiz/view.php?id=' + m[1],
          title: cleanText(a.textContent) || course.title,
        });
      });

      const limited = quizLinks.slice(0, MAX_QUIZZES_PER_COURSE);
      for (let i = 0; i < limited.length; i++) {
        const qDoc = await fetchDoc(limited[i].url);
        const attempts = parseQuizAttemptsFromDoc(qDoc, course.code, limited[i].title);
        attempts.forEach((att) => results.push(att));
      }
    }

    // ถ้าไม่มี attempt จากหน้า quiz เลย แต่มีคะแนนรวมในหน้า overview ให้ใช้คะแนนนั้นแทน
    if (results.length === 0 && overviewGrades.has(course.code)) {
      results.push(overviewGrades.get(course.code));
    }
    return results;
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

    // Deduplicate exams
    const seen = new Set();
    const dedupExams = [];
    exams.forEach((ex) => {
      const k = `${normCode(ex.code)}|${cleanText(ex.quiz)}|${cleanText(ex.date)}|${cleanText(ex.grade)}`;
      if (seen.has(k)) return;
      seen.add(k);
      dedupExams.push(ex);
    });

    if (dedupExams.length > 0) {
      let slice = dedupExams.slice();
      let encoded = JSON.stringify(slice);
      params.set('exams', encoded);
      // กันกรณี hash ยาวเกินขีดจำกัดของเบราว์เซอร์
      while (params.toString().length > MAX_HASH_LENGTH && slice.length > 10) {
        slice = slice.slice(0, Math.floor(slice.length * 0.8));
        encoded = JSON.stringify(slice);
        params.set('exams', encoded);
      }
    }

    // ส่งผ่าน #hash เพื่อให้รองรับรายวิชา/ผลสอบจำนวนมากได้โดยไม่ติด 414 Request-URI Too Long บน Apache 2.0.59
    return EXAM_DASHBOARD_URL + '#' + params.toString();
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
      } catch (_err) {}
    }
    return;
  }

  let pending = '';
  try {
    pending = sessionStorage.getItem(FLAG_KEY) || '';
  } catch (_err) {
    return;
  }
  if (pending !== '1') return;

  const info = getLoggedInUserInfo();
  if (!info) return;

  let hintEn = '';
  let hintUser = '';
  try {
    hintEn = sessionStorage.getItem(HINT_EN_KEY) || '';
    hintUser = sessionStorage.getItem(HINT_USER_KEY) || '';
    sessionStorage.removeItem(FLAG_KEY);
    sessionStorage.removeItem(HINT_EN_KEY);
    sessionStorage.removeItem(HINT_USER_KEY);
  } catch (_err) {}

  (async function syncAndRedirect() {
    const overlay = createOverlay();
    const courseMap = new Map();
    const overviewGrades = new Map();
    let profileEn = '';
    let resolvedUser = info.user || hintUser;

    try {
      overlay.update('กำลังดึงรายวิชาที่ลงทะเบียนจาก Moodle...', 15);

      // ดึงจากหน้าปัจจุบันก่อน
      collectCoursesFromDoc(document, courseMap, overviewGrades, { strict: true });

      const pageJobs = [
        { url: MOODLE_BASE + '/grade/report/overview/index.php', isOverview: true, strict: false },
        { url: MOODLE_BASE + '/my/courses.php', strict: false },
        { url: MOODLE_BASE + '/my/', strict: true },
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
      const allExams = [];

      if (courses.length > 0) {
        let doneCount = 0;
        overlay.update('พบ ' + courses.length + ' วิชา กำลังดึงผลสอบล่าสุด...', 30);
        await runPool(courses, MAX_CONCURRENCY, async (course) => {
          const exList = await fetchCourseExams(course, overviewGrades);
          exList.forEach((x) => allExams.push(x));
          doneCount++;
          const pct = 30 + (doneCount / courses.length) * 65;
          overlay.update('กำลังดึงผลสอบ... (' + doneCount + '/' + courses.length + ' วิชา)', pct);
        });
      } else {
        // กรณีไม่มีรายวิชาจาก quiz page แต่มีคะแนนใน overview
        overviewGrades.forEach((v) => allExams.push(v));
      }

      overlay.update('เสร็จเรียบร้อย! กำลังเปิดหน้า UTL e-Learning...', 100);
      const finalEn = profileEn || hintEn;
      const dest = buildDestinationUrl(info.uid, finalEn, resolvedUser, courses, allExams);
      location.replace(dest);
    } catch (_err) {
      overlay.remove();
      const courses = Array.from(courseMap.values());
      const fallbackEn = profileEn || hintEn;
      location.replace(buildDestinationUrl(info.uid, fallbackEn, resolvedUser, courses, []));
    }
  })();
})();

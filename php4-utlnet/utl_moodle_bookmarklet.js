/* UTL Moodle -> Exam Dashboard Bookmarklet v2.7.0 (No Tampermonkey required) */
(function () {
  'use strict';

  var MOODLE_BASE = 'http://th1srelearning/moodle';
  var DEFAULT_EXAM_URL =
    'http://utlnet/tpm/master_file/Tech-Triner-Portal/Recertify-Management-System-main2/Recertify-Management-System-main/php4-utlnet/exam.php';

  var scriptEl = document.currentScript || document.querySelector('script[data-utl-exam-url]');
  var EXAM_DASHBOARD_URL = (scriptEl && scriptEl.getAttribute('data-utl-exam-url')) || DEFAULT_EXAM_URL;

  var LAST_EN_PREFIX = 'utl_exam_last_en_';
  var LAST_USER_PREFIX = 'utl_exam_last_user_';
  var OVERVIEW_CACHE_PREFIX = 'utl_moodle_ov_v4_';
  var FULL_CACHE_PREFIX = 'utl_moodle_full_v7_';
  var QUIZ_MAP_CACHE_KEY = 'utl_moodle_quizmap_v7';
  var FETCH_TIMEOUT_MS = 18000;
  var STALE_CACHE_MS = 12 * 60 * 60 * 1000;
  var EMPTY_ATTEMPTS_TTL_MS = 2 * 60 * 1000;
  var EMPTY_QUIZ_TTL_MS = 30 * 60 * 1000;
  var MAX_HASH_LENGTH = 180000;
  var MAX_CONCURRENCY = 4;
  var MAX_SIMPLE_QUIZ_CACHE = 3;
  var MAX_DIRECT_QUIZZES_PER_COURSE = 6;
  var MAX_GRADED_QUIZZES_PER_COURSE = 20;
  var MAX_FALLBACK_QUIZZES_PER_COURSE = 12;
  var MAX_IDS_PER_COURSE = 3;
  var MAX_ATTEMPTS_PER_COURSE_CACHE = 4;
  var MAX_ATTEMPTS_PER_COURSE_ON_TRIM = 3;

  // Guard against double-click while syncing
  if (window.__utlBmRunning) return;
  window.__utlBmRunning = true;

  function done() {
    window.__utlBmRunning = false;
  }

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

  function cleanText(s) {
    return String(s || '').replace(/\s+/g, ' ').trim();
  }

  function normCode(c) {
    return String(c || '').trim().toUpperCase();
  }

  function showNotice(titleText, msgText, actionUrl, actionLabel) {
    var old = document.getElementById('utl-bm-notice');
    if (old && old.parentNode) old.parentNode.removeChild(old);

    var wrap = document.createElement('div');
    wrap.id = 'utl-bm-notice';
    wrap.style.cssText =
      'position:fixed;inset:0;z-index:2147483647;background:rgba(15,23,42,0.72);' +
      'backdrop-filter:blur(5px);display:flex;align-items:center;justify-content:center;' +
      'font-family:"IBM Plex Sans Thai","Segoe UI",Tahoma,sans-serif;padding:16px;';

    var box = document.createElement('div');
    box.style.cssText =
      'background:#ffffff;color:#0f172a;border-radius:16px;padding:22px 24px;' +
      'width:min(420px,92vw);box-shadow:0 24px 60px rgba(0,0,0,0.4);text-align:center;';

    var t = document.createElement('div');
    t.textContent = titleText;
    t.style.cssText = 'font-size:16px;font-weight:700;margin-bottom:8px;color:#0f172a;';

    var m = document.createElement('div');
    m.textContent = msgText;
    m.style.cssText = 'font-size:13px;color:#475569;line-height:1.5;margin-bottom:16px;';

    var btns = document.createElement('div');
    btns.style.cssText = 'display:flex;gap:8px;justify-content:center;flex-wrap:wrap;';

    if (actionUrl && actionLabel) {
      var a = document.createElement('a');
      a.href = actionUrl;
      a.textContent = actionLabel;
      a.style.cssText =
        'padding:8px 16px;border-radius:9px;background:#4f46e5;color:#fff;text-decoration:none;' +
        'font-size:13px;font-weight:700;';
      btns.appendChild(a);
    }

    var closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.textContent = 'ปิด';
    closeBtn.style.cssText =
      'padding:8px 16px;border-radius:9px;border:1px solid #cbd5e1;background:#f8fafc;' +
      'color:#0f172a;font-size:13px;font-weight:600;cursor:pointer;';
    closeBtn.onclick = function () {
      if (wrap.parentNode) wrap.parentNode.removeChild(wrap);
      done();
    };
    btns.appendChild(closeBtn);

    box.appendChild(t);
    box.appendChild(m);
    box.appendChild(btns);
    wrap.appendChild(box);
    document.body.appendChild(wrap);
  }

  // Must be run on Moodle host
  var onMoodle = /^https?:\/\/th1srelearning\/moodle(\/|$)/i.test(location.href);
  if (!onMoodle) {
    showNotice(
      'กรุณาเปิดหน้าเว็บ Moodle ก่อนครับ',
      'คลิกปุ่มด้านล่างเพื่อไปที่หน้าเข้าสู่ระบบ Moodle จากนั้นล็อกอินแล้วกดบุ๊กมาร์ก "UTL ดึงผลสอบ" อีกครั้ง',
      MOODLE_BASE + '/login/index.php',
      'ไปที่ Moodle'
    );
    return;
  }

  function extractCodeAndTitle(rawText, courseId) {
    var text = cleanText(rawText);
    if (!text) return null;
    if (/^(skip to|ข้ามไป|dashboard|แผงควบคุม|home|หน้าแรก|my courses|รายวิชาของฉัน|site home|calendar|ปฏิทิน|badges|competencies|grades|คะแนน|edit profile|settings|logout|ออกจากระบบ|view profile|messages|notifications|more|view all|ดูทั้งหมด|view|ดู|เข้าเรียน|open)$/i.test(text)) {
      return null;
    }
    var m = text.match(/^\(\s*([A-Za-z][A-Za-z0-9_-]{4,14})\s*\)\s*(.*)$/);
    if (!m) m = text.match(/^\[\s*([A-Za-z][A-Za-z0-9_-]{4,14})\s*\]\s*(.*)$/);
    if (!m) m = text.match(/^([A-Za-z]{2,}[A-Za-z0-9_-]{3,12})\s*[:\-–—]\s*(.+)$/);
    if (!m) m = text.match(/^([A-Za-z]{2,}[A-Za-z0-9_-]*\d[A-Za-z0-9_-]{2,})\s+(.+)$/);
    if (m) {
      var code = normCode(m[1]);
      var title = cleanText(m[2]) || text;
      if (code.length >= 5) return { code: code, title: title };
    }
    if (/^[A-Za-z]{2,}[A-Za-z0-9_-]*\d[A-Za-z0-9_-]{2,}$/.test(text) && text.length <= 15) {
      var cOnly = normCode(text);
      return { code: cOnly, title: cOnly };
    }
    if (courseId && /^\d+$/.test(String(courseId)) && text.length >= 3) {
      return { code: 'COURSE-' + String(courseId), title: text };
    }
    return null;
  }

  function extractCourseIdFromHref(href) {
    if (!href) return '';
    var m = href.match(/\/course\/view\.php\?[^#]*[?&]id=(\d+)/i);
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
    var loginLink = document.querySelector('.login a[href*="login/index.php"], a[href*="/login/index.php"]');
    var logoutLink = document.querySelector('a[href*="login/logout.php"]');
    if (!logoutLink && loginLink) return null;

    var uid = '';
    var profileLink = document.querySelector('a[href*="/user/profile.php?id="], a[href*="/user/view.php?id="]');
    if (profileLink) {
      var m = (profileLink.getAttribute('href') || '').match(/[?&]id=(\d+)/);
      if (m) uid = m[1];
    }
    if (!uid && document.body && document.body.dataset && document.body.dataset.userid) {
      var id = String(document.body.dataset.userid).trim();
      if (/^\d+$/.test(id) && id !== '0' && id !== '1') uid = id;
    }
    if (!uid) {
      var ovLink = document.querySelector('a[href*="grade/report/overview/index.php?userid="]');
      if (ovLink) {
        var om = (ovLink.getAttribute('href') || '').match(/[?&]userid=(\d+)/);
        if (om) uid = om[1];
      }
    }

    var user = '';
    var nameEl = document.querySelector('.usertext, [data-region="user-menu"] .usertext, .usermenu .logininfo a');
    if (nameEl) user = cleanText(nameEl.textContent);

    if (!logoutLink && (!uid || uid === '1')) return null;
    return { uid: uid, user: user };
  }

  var info = getLoggedInUserInfo();
  if (!info) {
    showNotice(
      'ยังไม่ได้เข้าสู่ระบบ Moodle',
      'กรุณาใส่ชื่อผู้ใช้และรหัสผ่านเพื่อเข้าสู่ระบบ Moodle ให้เสร็จก่อน แล้วกดบุ๊กมาร์ก "UTL ดึงผลสอบ" อีกครั้งครับ'
    );
    return;
  }

  function createOverlay(headingText) {
    var old = document.getElementById('utl-exam-sync-overlay');
    if (old && old.parentNode) old.parentNode.removeChild(old);

    var wrap = document.createElement('div');
    wrap.id = 'utl-exam-sync-overlay';
    wrap.style.cssText =
      'position:fixed;inset:0;z-index:2147483647;background:rgba(15,23,42,0.78);' +
      'backdrop-filter:blur(6px);display:flex;align-items:center;justify-content:center;' +
      'font-family:"IBM Plex Sans Thai","Sarabun","Segoe UI",Tahoma,sans-serif;padding:16px;';

    var box = document.createElement('div');
    box.style.cssText =
      'background:#ffffff;color:#0f172a;border-radius:16px;padding:24px 28px;' +
      'width:min(440px,92vw);box-shadow:0 24px 60px rgba(0,0,0,0.4);text-align:center;';

    var title = document.createElement('div');
    title.textContent = headingText || 'กำลังดึงรายวิชาและผลสอบจาก Moodle...';
    title.style.cssText = 'font-size:16px;font-weight:700;margin-bottom:8px;color:#1e293b;';

    var status = document.createElement('div');
    status.textContent = 'กำลังตรวจสอบรายวิชาที่ลงทะเบียน...';
    status.style.cssText = 'font-size:13px;color:#475569;margin-bottom:14px;min-height:20px;';

    var barTrack = document.createElement('div');
    barTrack.style.cssText =
      'height:8px;border-radius:999px;background:#e2e8f0;overflow:hidden;margin-bottom:10px;';

    var barFill = document.createElement('div');
    barFill.style.cssText =
      'height:100%;width:10%;border-radius:999px;background:linear-gradient(90deg,#4f46e5,#6366f1,#0ea5e9);' +
      'transition:width 0.25s ease;';
    barTrack.appendChild(barFill);

    var sub = document.createElement('div');
    sub.textContent = 'กรุณารอสักครู่ ระบบจะเปิดหน้า UTL e-Learning ให้อัตโนมัติ';
    sub.style.cssText = 'font-size:11px;color:#64748b;';

    box.appendChild(title);
    box.appendChild(status);
    box.appendChild(barTrack);
    box.appendChild(sub);
    wrap.appendChild(box);
    document.body.appendChild(wrap);

    return {
      update: function (msg, pct) {
        status.textContent = msg;
        if (typeof pct === 'number') {
          barFill.style.width = Math.max(5, Math.min(100, Math.round(pct))) + '%';
        }
      },
      remove: function () {
        if (wrap.parentNode) wrap.parentNode.removeChild(wrap);
      }
    };
  }

  function isLoginHtmlDoc(doc) {
    if (!doc) return false;
    var hasLogout = Boolean(doc.querySelector('a[href*="login/logout.php"]'));
    if (hasLogout) return false;
    return Boolean(doc.querySelector('form#login, form[action*="login/index.php"] input[name="password"]'));
  }

  function delayMs(ms) {
    return new Promise(function (resolve) { setTimeout(resolve, ms); });
  }

  function fetchDocResult(url, timeoutMs, retries) {
    var ms = timeoutMs || FETCH_TIMEOUT_MS;
    var left = typeof retries === 'number' ? retries : 1;
    var ctrl = typeof AbortController !== 'undefined' ? new AbortController() : null;
    var timer = ctrl ? setTimeout(function () { ctrl.abort(); }, ms) : null;
    return fetch(url, {
      credentials: 'same-origin',
      signal: ctrl ? ctrl.signal : undefined
    })
      .then(function (res) {
        if (timer) clearTimeout(timer);
        if (!res.ok) {
          if (res.status >= 500 && left > 0) {
            return delayMs(250).then(function () { return fetchDocResult(url, ms, left - 1); });
          }
          return { ok: false, doc: null, status: res.status };
        }
        if (res.url && /\/login\/index\.php/i.test(res.url)) {
          return { ok: false, doc: null, isLogin: true };
        }
        return res.text().then(function (html) {
          var doc = new DOMParser().parseFromString(html, 'text/html');
          if (isLoginHtmlDoc(doc)) return { ok: false, doc: null, isLogin: true };
          return { ok: true, doc: doc };
        });
      })
      .catch(function () {
        if (timer) clearTimeout(timer);
        if (left > 0) {
          return delayMs(250).then(function () { return fetchDocResult(url, ms, left - 1); });
        }
        return { ok: false, doc: null, timedOut: true };
      });
  }

  function fetchDoc(url, timeoutMs) {
    return fetchDocResult(url, timeoutMs, 1).then(function (r) {
      return r && r.ok ? r.doc : null;
    });
  }

  function addCourseCandidate(courseMap, id, rawTitle, strict) {
    if (!id || !/^\d+$/.test(String(id)) || String(id) === '1') return;
    var text = cleanText(rawTitle);
    if (!text) return;
    var parsed = extractCodeAndTitle(text, id);
    if (!parsed) return;
    if (strict && parsed.code.indexOf('COURSE-') === 0) return;

    var sid = String(id);
    var prev = courseMap[parsed.code];
    var ids = prev && Array.isArray(prev.ids) ? prev.ids.slice() : (prev && prev.id ? [String(prev.id)] : []);
    if (ids.indexOf(sid) === -1 && ids.length < MAX_IDS_PER_COURSE) ids.push(sid);
    var betterTitle = (parsed.title && parsed.title !== parsed.code)
      ? parsed.title
      : ((prev && prev.title) || parsed.title || text);
    var primaryId = prev && Number(prev.id) > Number(sid) ? String(prev.id) : sid;
    courseMap[parsed.code] = { code: parsed.code, title: betterTitle, id: primaryId, ids: ids };
  }

  function collectCoursesFromDoc(doc, courseMap, overviewGrades, opts) {
    if (!doc) return;
    opts = opts || {};
    var links = doc.querySelectorAll('a[href]');
    for (var i = 0; i < links.length; i++) {
      var a = links[i];
      var cid = extractCourseIdFromHref(a.getAttribute('href') || '');
      if (!cid) continue;
      if (opts.strict && a.closest && a.closest('nav.breadcrumb, .breadcrumb, .navbar')) continue;
      var text = cleanText(a.getAttribute('title') || '') || cleanText(a.textContent);
      var innerText = cleanText(a.textContent);
      var chosen = /\([A-Za-z0-9_-]{4,}\)/.test(innerText) ? innerText : (text || innerText);
      addCourseCandidate(courseMap, cid, chosen, Boolean(opts.strict));
    }

    if (opts.isOverview && overviewGrades) {
      var rows = doc.querySelectorAll('table#overview-grade tbody tr, table.generaltable tbody tr');
      for (var j = 0; j < rows.length; j++) {
        var tr = rows[j];
        var link = tr.querySelector('a[href*="course/view.php"], a[href*="grade/report/user/index.php"], a[href*="course/user.php"]');
        if (!link) continue;
        var rcid = extractCourseIdFromHref(link.getAttribute('href') || '');
        var parsed = extractCodeAndTitle(cleanText(link.textContent), rcid);
        if (!parsed) continue;
        var cells = tr.querySelectorAll('td, th');
        if (cells.length >= 2) {
          var gradeText = '';
          for (var ci = cells.length - 1; ci >= 1; ci--) {
            var ct = cleanText(cells[ci].textContent);
            if (ct && ct !== '-' && /\d/.test(ct)) {
              gradeText = ct;
              break;
            }
          }
          if (gradeText) {
            var codeKey = normCode(parsed.code);
            overviewGrades[codeKey] = {
              code: codeKey,
              quiz: parsed.title,
              date: '',
              year: '',
              grade: gradeText,
              courseId: rcid
            };
          }
        }
      }
    }
  }

  function extractEnFromProfileDoc(doc) {
    if (!doc) return '';
    var bodyText = cleanText(doc.body ? doc.body.textContent : '');
    var m = bodyText.match(/(?:\bEN\b|Employee\s*(?:No|Number|ID)|รหัสพนักงาน)\s*[:#]?\s*(\d{5,8})\b/i);
    if (m) return m[1];
    var dds = doc.querySelectorAll('.profile_tree dd, dl dd');
    for (var i = 0; i < dds.length; i++) {
      var t = cleanText(dds[i].textContent);
      if (/^\d{6}$/.test(t)) return t;
    }
    return '';
  }

  function extractYearFromDate(dateText) {
    var ym = String(dateText || '').match(/\b(20\d{2}|25\d{2})\b/);
    if (!ym) return '';
    var y = parseInt(ym[1], 10);
    if (y >= 2500) y -= 543;
    return String(y);
  }

  function stripStatusPrefix(txt) {
    var s = cleanText(txt);
    var re = /^(?:finished|submitted|completed|graded|in\s*progress|เสร็จสมบูรณ์|เสร็จสิ้น|แล้วเสร็จ|ทำเสร็จแล้ว|ทำเสร็จ|เสร็จเมื่อ|เสร็จ|ส่งแล้ว|ส่งเมื่อ|ให้คะแนนแล้ว|กำลังดำเนินการ)\s*[:\-–—]?\s*/i;
    for (var i = 0; i < 6; i++) {
      var next = s.replace(re, '').trim();
      if (next === s) break;
      s = next;
    }
    return s;
  }

  function extractMaxScoreFromQuizDoc(doc, thTexts) {
    if (thTexts && thTexts.length) {
      for (var i = 0; i < thTexts.length; i++) {
        var hm = thTexts[i].match(/\/\s*(\d+(?:\.\d+)?)/);
        if (hm) {
          var hd = parseFloat(hm[1]);
          if (isFinite(hd) && hd > 0) return hm[1];
        }
      }
    }
    if (!doc) return '';
    var feedbackEls = doc.querySelectorAll('#feedback, .quizinfo, [role="main"] h3, [role="main"] h2, [role="main"]');
    for (var j = 0; j < feedbackEls.length; j++) {
      var txt = cleanText(feedbackEls[j].textContent);
      if (!txt) continue;
      var m = txt.match(/(?:คะแนนสูงสุด|คะแนนสุดท้าย|คะแนนที่ได้|เกรดสูงสุด|highest\s*grade|final\s*grade|grade\s*reported)\s*[:：]?\s*-?\d+(?:\.\d+)?\s*\/\s*(\d+(?:\.\d+)?)/i);
      if (m) {
        var d = parseFloat(m[1]);
        if (isFinite(d) && d > 0) return m[1];
      }
      if (j < feedbackEls.length - 1) {
        m = txt.match(/\b\d+(?:\.\d+)?\s*\/\s*(\d+(?:\.\d+)?)\b/);
        if (m) {
          var d2 = parseFloat(m[1]);
          if (isFinite(d2) && d2 > 0) return m[1];
        }
      }
    }
    return '';
  }

  function parseAttemptDateTs(str) {
    if (!str) return 0;
    var s = stripStatusPrefix(str).replace(/(\d{1,2}:\d{2})(am|pm)\b/gi, '$1 $2');
    var direct = Date.parse(s);
    if (!isNaN(direct)) {
      var d = new Date(direct);
      if (d.getFullYear() >= 2500) d.setFullYear(d.getFullYear() - 543);
      return d.getTime();
    }
    var tm = s.match(/(\d{1,2}):(\d{2})\s*(am|pm)?/i);
    var h = tm ? parseInt(tm[1], 10) : 0;
    var min = tm ? parseInt(tm[2], 10) : 0;
    var ap = tm && tm[3] ? tm[3].toLowerCase() : '';
    if (ap === 'pm' && h < 12) h += 12;
    if (ap === 'am' && h === 12) h = 0;
    var thMonths = { 'ม.ค.':0,'มกราคม':0,'ก.พ.':1,'กุมภาพันธ์':1,'มี.ค.':2,'มีนาคม':2,'เม.ย.':3,'เมษายน':3,'พ.ค.':4,'พฤษภาคม':4,'มิ.ย.':5,'มิถุนายน':5,'ก.ค.':6,'กรกฎาคม':6,'ส.ค.':7,'สิงหาคม':7,'ก.ย.':8,'กันยายน':8,'ต.ค.':9,'ตุลาคม':9,'พ.ย.':10,'พฤศจิกายน':10,'ธ.ค.':11,'ธันวาคม':11 };
    for (var tl in thMonths) {
      if (Object.prototype.hasOwnProperty.call(thMonths, tl) && s.indexOf(tl) !== -1) {
        var mt = s.match(new RegExp('(\\d{1,2})\\s*' + tl.replace('.', '\\.') + '\\s*(\\d{4})'));
        if (mt) {
          var yt = parseInt(mt[2], 10);
          if (yt >= 2500) yt -= 543;
          return new Date(yt, thMonths[tl], parseInt(mt[1], 10), h, min).getTime();
        }
      }
    }
    var enMonths = { jan:0,january:0,feb:1,february:1,mar:2,march:2,apr:3,april:3,may:4,jun:5,june:5,jul:6,july:6,aug:7,august:7,sep:8,sept:8,september:8,oct:9,october:9,nov:10,november:10,dec:11,december:11 };
    var low = s.toLowerCase();
    for (var el in enMonths) {
      if (Object.prototype.hasOwnProperty.call(enMonths, el)) {
        var me = low.match(new RegExp('(\\d{1,2})\\s+' + el + '[a-z]*\\s+(\\d{4})'));
        if (me) {
          var ye = parseInt(me[2], 10);
          if (ye >= 2500) ye -= 543;
          return new Date(ye, enMonths[el], parseInt(me[1], 10), h, min).getTime();
        }
      }
    }
    var num = s.match(/(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/);
    if (num) {
      var yn = parseInt(num[3], 10);
      if (yn >= 2400) yn -= 543;
      var mo = parseInt(num[2], 10) - 1;
      var da = parseInt(num[1], 10);
      if (mo >= 0 && mo <= 11 && da >= 1 && da <= 31) {
        return new Date(yn, mo, da, h, min).getTime();
      }
    }
    return 0;
  }

  function looksLikeDateText(val) {
    var s = cleanText(val);
    if (!s || !/\d{4}/.test(s)) return false;
    return /(\d{1,2}:\d{2}|am|pm|ม\.ค\.|ก\.พ\.|มี\.ค\.|เม\.ย\.|พ\.ค\.|มิ\.ย\.|ก\.ค\.|ส\.ค\.|ก\.ย\.|ต\.ค\.|พ\.ย\.|ธ\.ค\.|jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)/i.test(s);
  }

  function normalizeGradeText(raw) {
    var s = cleanText(raw);
    if (!s) return '';
    var m = s.match(/(-?\d+(?:\.\d+)?)\s*(?:\/|out\s+of|จาก(?:คะแนนเต็ม)?|เต็ม)\s*(\d+(?:\.\d+)?)/i);
    if (m) return m[1] + ' / ' + m[2];
    m = s.match(/(-?\d+(?:\.\d+)?)\s*%/);
    if (m) return m[1] + '%';
    return s;
  }

  function extractFinalGradeSummaryFromQuizDoc(doc) {
    if (!doc) return '';
    var els = doc.querySelectorAll('#feedback, .quizinfo, [role="main"] h3, [role="main"] h2, [role="main"] p');
    for (var i = 0; i < els.length; i++) {
      var txt = cleanText(els[i].textContent);
      if (!txt) continue;
      var m = txt.match(/(?:คะแนนสูงสุด|คะแนนสุดท้าย|คะแนนที่ได้|เกรดสูงสุด|highest\s*grade|final\s*grade|your\s+final\s+grade[^0-9]{0,25}|grade\s*reported)[^0-9\-]{0,25}(-?\d+(?:\.\d+)?)\s*(?:\/|out\s+of|จาก(?:คะแนนเต็ม)?|เต็ม)\s*(\d+(?:\.\d+)?)/i);
      if (m) {
        var d = parseFloat(m[2]);
        if (isFinite(d) && d > 0) return m[1] + ' / ' + m[2];
      }
      m = txt.match(/(?:คะแนนสูงสุด|คะแนนสุดท้าย|คะแนนที่ได้|เกรดสูงสุด|highest\s*grade|final\s*grade|your\s+final\s+grade[^0-9]{0,25})[^0-9\-]{0,25}(-?\d+(?:\.\d+)?)\s*%/i);
      if (m) return m[1] + '%';
    }
    return '';
  }

  function parseQuizAttemptsFromDoc(doc, code, fallbackQuizTitle) {
    var out = [];
    if (!doc) return out;
    var heading = doc.querySelector('#page-header h1, .page-header-headings h1, [role="main"] h2, [role="main"] h1');
    var quizTitle = cleanText(heading ? heading.textContent : '') || fallbackQuizTitle || code;
    var attemptTable = doc.querySelector('table.quizattemptsummary');
    var rows = attemptTable ? attemptTable.querySelectorAll('tbody tr') : [];
    if (rows.length === 0) {
      var tables = doc.querySelectorAll('table.generaltable');
      for (var t = 0; t < tables.length; t++) {
        var candRows = tables[t].querySelectorAll('tbody tr');
        var hit = false;
        for (var r = 0; r < candRows.length; r++) {
          var rowTxt = cleanText(candRows[r].textContent);
          if (/(เสร็จสิ้น|เสร็จสมบูรณ์|แล้วเสร็จ|ทำเสร็จ|ส่งแล้ว|ให้คะแนนแล้ว|finished|submitted|completed|graded)/i.test(rowTxt) && /\d{4}/.test(rowTxt)) {
            hit = true;
            break;
          }
        }
        if (hit) {
          attemptTable = tables[t];
          rows = candRows;
          break;
        }
      }
    }
    if (rows.length === 0) {
      var summaryGrade = extractFinalGradeSummaryFromQuizDoc(doc);
      if (summaryGrade) {
        out.push({ code: normCode(code), quiz: quizTitle, date: '', year: '', grade: summaryGrade });
      }
      return out;
    }

    var thEls = attemptTable ? attemptTable.querySelectorAll('thead th') : [];
    if (thEls.length === 0 && attemptTable) {
      var firstTr = attemptTable.querySelector('tr');
      if (firstTr) thEls = firstTr.querySelectorAll('th');
    }
    var thTexts = [];
    var stateIdx = -1;
    var gradeCols = [];
    var colMaxScores = {};
    for (var ti = 0; ti < thEls.length; ti++) {
      var h = cleanText(thEls[ti].textContent).toLowerCase();
      thTexts.push(h);
      if (stateIdx === -1 && /(state|status|สถานะ|submitted|เสร็จ)/i.test(h)) stateIdx = ti;
      if (/(grade|mark|score|คะแนน|เกรด)/i.test(h)) {
        gradeCols.push({ idx: ti, isGrade: /(grade|เกรด)/i.test(h) });
      }
      var mm = h.match(/\/\s*(\d+(?:\.\d+)?)/);
      if (mm) {
        var dv0 = parseFloat(mm[1]);
        if (isFinite(dv0) && dv0 > 0) colMaxScores[ti] = mm[1];
      }
    }
    gradeCols.sort(function (a, b) {
      return a.isGrade === b.isGrade ? a.idx - b.idx : (a.isGrade ? -1 : 1);
    });

    var fallbackMaxScore = extractMaxScoreFromQuizDoc(doc, thTexts);

    for (var ri = 0; ri < rows.length; ri++) {
      if (!rows[ri].querySelector('td')) continue;
      var cells = rows[ri].querySelectorAll('td, th');
      if (cells.length < 2) continue;
      var texts = [];
      for (var ci = 0; ci < cells.length; ci++) texts.push(cleanText(cells[ci].textContent));

      var dateText = '';
      if (stateIdx >= 0 && texts[stateIdx]) {
        var cand = stripStatusPrefix(texts[stateIdx]);
        if (/\d{4}/.test(cand)) dateText = cand;
      }
      if (!dateText) {
        for (var i = 0; i < texts.length; i++) {
          if (looksLikeDateText(texts[i])) {
            dateText = stripStatusPrefix(texts[i]);
            break;
          }
        }
      }

      var gradeText = '';
      var matchedColMax = '';
      for (var gi = 0; gi < gradeCols.length; gi++) {
        var gIdx = gradeCols[gi].idx;
        if (texts[gIdx] && /\d/.test(texts[gIdx])) {
          gradeText = texts[gIdx];
          matchedColMax = colMaxScores[gIdx] || '';
          break;
        }
      }
      if (!gradeText) {
        for (var k = texts.length - 1; k >= 0; k--) {
          if (/^\d+(?:\.\d+)?\s*(?:\/\s*\d+(?:\.\d+)?|%)$/.test(texts[k])) {
            gradeText = texts[k];
            matchedColMax = colMaxScores[k] || '';
            break;
          }
        }
      }
      if (!gradeText && fallbackMaxScore) {
        for (var mIdx = texts.length - 1; mIdx >= 0; mIdx--) {
          if (/^\d+\.\d+$/.test(texts[mIdx])) {
            gradeText = texts[mIdx];
            matchedColMax = colMaxScores[mIdx] || '';
            break;
          }
        }
      }

      var maxScore = matchedColMax || fallbackMaxScore;
      if (gradeText) {
        gradeText = normalizeGradeText(gradeText);
        if (/^-?\d+(?:\.\d+)?$/.test(gradeText) && maxScore) {
          var nv = parseFloat(gradeText);
          var dv = parseFloat(maxScore);
          if (isFinite(nv) && isFinite(dv) && dv > 0 && nv <= dv * 1.05) {
            gradeText = gradeText + ' / ' + maxScore;
          }
        }
      }

      if (!gradeText && !dateText) continue;
      if (/in progress|กำลังดำเนินการ/i.test(texts.join(' ')) && !gradeText) continue;

      out.push({
        code: normCode(code),
        quiz: quizTitle,
        date: dateText,
        year: extractYearFromDate(dateText),
        grade: gradeText
      });
    }
    if (out.length === 0) {
      var fbGrade = extractFinalGradeSummaryFromQuizDoc(doc);
      if (fbGrade) {
        out.push({ code: normCode(code), quiz: quizTitle, date: '', year: '', grade: fbGrade });
      }
    }
    return out;
  }

  function parseUserGradeReportFromDoc(doc, code, fallbackTitle) {
    var out = [];
    if (!doc) return out;
    var rows = doc.querySelectorAll('table.user-grade tbody tr, table.generaltable tbody tr');
    var courseTotalItem = null;
    for (var i = 0; i < rows.length; i++) {
      var tr = rows[i];
      var itemCell = tr.querySelector('th.column-itemname, td.column-itemname, th:first-child');
      var gradeCell = tr.querySelector('td.column-grade');
      var rangeCell = tr.querySelector('td.column-range');
      var pctCell = tr.querySelector('td.column-percentage');
      if (!gradeCell && !pctCell) continue;

      var itemName = cleanText(itemCell ? itemCell.textContent : '') || fallbackTitle || code;
      var pctTxt = cleanText(pctCell ? pctCell.textContent : '');
      var gradeTxt = cleanText(gradeCell ? gradeCell.textContent : '');
      var rangeTxt = cleanText(rangeCell ? rangeCell.textContent : '');

      var resolved = '';
      if (pctTxt && pctTxt !== '-' && /\d/.test(pctTxt)) {
        var pm = pctTxt.match(/(-?\d+(?:\.\d+)?)\s*%/);
        if (pm) resolved = pm[1] + '%';
      }
      if (!resolved && gradeTxt && gradeTxt !== '-' && /\d/.test(gradeTxt)) {
        var gm = gradeTxt.match(/(-?\d+(?:\.\d+)?)/);
        var rm = rangeTxt.match(/[–\-]\s*(\d+(?:\.\d+)?)/);
        if (gm && rm && parseFloat(rm[1]) > 0) {
          resolved = gm[1] + ' / ' + rm[1];
        } else if (gm) {
          resolved = normalizeGradeText(gradeTxt);
        }
      }
      if (!resolved) continue;

      var isTotal = (tr.classList && tr.classList.contains('courseitem')) || /course\s*total|รวมของรายวิชา|คะแนนรวม/i.test(itemName);
      var entry = {
        code: normCode(code),
        quiz: isTotal ? (fallbackTitle || code) : itemName,
        date: '',
        year: '',
        grade: resolved
      };
      if (isTotal) courseTotalItem = entry;
      else out.push(entry);
    }
    if (out.length === 0 && courseTotalItem) out.push(courseTotalItem);
    return out;
  }

  function findCurrentCourseInfo() {
    var links = document.querySelectorAll(
      'nav.breadcrumb a[href*="/course/view.php?id="], .breadcrumb a[href*="/course/view.php?id="], a[href*="/course/view.php?id="]'
    );
    for (var i = 0; i < links.length; i++) {
      var a = links[i];
      var cid = extractCourseIdFromHref(a.getAttribute('href') || '');
      if (!cid || cid === '1') continue;
      var parsed = extractCodeAndTitle(cleanText(a.textContent) || cleanText(a.getAttribute('title') || ''), cid);
      if (parsed) return { code: parsed.code, title: parsed.title, id: cid };
    }
    return null;
  }

  function parseReviewPageAttempt(doc) {
    if (!doc) return null;
    var summaryRows = doc.querySelectorAll('table.quizreviewsummary tr');
    if (summaryRows.length === 0) return null;
    var dateText = '';
    var fallbackDate = '';
    var gradeText = '';
    var marksText = '';
    for (var i = 0; i < summaryRows.length; i++) {
      var tr = summaryRows[i];
      var th = tr.querySelector('th, td.cell.c0');
      var td = tr.querySelector('td.cell.c1, td:last-child');
      if (!th || !td || th === td) continue;
      var label = cleanText(th.textContent).toLowerCase();
      var val = cleanText(td.textContent);
      if (!val) continue;
      if (/(completed\s*on|^completed$|finished\s*on|submitted|เสร็จ|แล้วเสร็จ|ทำเสร็จ|ส่งเมื่อ|สิ้นสุด|จบเมื่อ)/i.test(label) && looksLikeDateText(val)) {
        dateText = val;
      } else if (looksLikeDateText(val)) {
        fallbackDate = val;
      }
      if (/(^grade$|\bgrade\b|คะแนนเต็ม|เกรด)/i.test(label)) gradeText = val;
      else if (/(marks|คะแนน)/i.test(label)) {
        if (!gradeText) marksText = val;
        if (!gradeText && label === 'คะแนน') gradeText = val;
      }
    }
    var chosenGrade = normalizeGradeText(gradeText || marksText);
    if (!chosenGrade) return null;
    var courseInfo = findCurrentCourseInfo();
    if (!courseInfo) return null;
    var heading = doc.querySelector('#page-header h1, .page-header-headings h1, [role="main"] h2, [role="main"] h1');
    var finalDate = dateText || fallbackDate;
    return {
      course: courseInfo,
      exam: {
        code: courseInfo.code,
        quiz: cleanText(heading ? heading.textContent : '') || courseInfo.title || courseInfo.code,
        date: finalDate,
        year: extractYearFromDate(finalDate),
        grade: chosenGrade
      }
    };
  }

  function loadQuizMapCache() {
    try {
      var raw = JSON.parse(localStorage.getItem(QUIZ_MAP_CACHE_KEY) || 'null');
      return raw && typeof raw === 'object' ? raw : {};
    } catch (_err) { return {}; }
  }

  function saveQuizMapCache(mapObj) {
    try { localStorage.setItem(QUIZ_MAP_CACHE_KEY, JSON.stringify(mapObj)); } catch (_err) {}
  }

  function loadFullCache(uid) {
    if (!uid) return { overview: {}, attempts: {}, checkedAt: {} };
    try {
      var raw = JSON.parse(localStorage.getItem(FULL_CACHE_PREFIX + uid) || 'null');
      if (!raw || typeof raw !== 'object') return { overview: {}, attempts: {}, checkedAt: {} };
      return {
        overview: raw.overview && typeof raw.overview === 'object' ? raw.overview : {},
        attempts: raw.attempts && typeof raw.attempts === 'object' ? raw.attempts : {},
        checkedAt: raw.checkedAt && typeof raw.checkedAt === 'object' ? raw.checkedAt : {}
      };
    } catch (_err) { return { overview: {}, attempts: {}, checkedAt: {} }; }
  }

  function saveFullCache(uid, cacheObj) {
    if (!uid) return;
    try { localStorage.setItem(FULL_CACHE_PREFIX + uid, JSON.stringify(cacheObj)); } catch (_err) {}
  }

  function looksLikeIndexGradeCell(txt) {
    var s = cleanText(txt);
    if (!s || s === '-' || !/\d/.test(s)) return false;
    if (/(20\d{2}|25\d{2}|\d{1,2}:\d{2}|am|pm|ม\.ค\.|ก\.พ\.|มี\.ค\.|เม\.ย\.|พ\.ค\.|มิ\.ย\.|ก\.ค\.|ส\.ค\.|ก\.ย\.|ต\.ค\.|พ\.ย\.|ธ\.ค\.|jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)/i.test(s)) {
      return false;
    }
    return /^-?\d+(?:\.\d+)?(?:\s*(?:\/|out\s+of|จาก(?:คะแนนเต็ม)?|เต็ม)\s*\d+(?:\.\d+)?|\s*%)?$/i.test(s);
  }

  function findTableGradeColIdx(tbl) {
    if (!tbl) return -1;
    var ths = tbl.querySelectorAll('thead th, tr:first-child th');
    for (var i = 0; i < ths.length; i++) {
      var h = cleanText(ths[i].textContent).toLowerCase();
      if (/(grade|mark|score|คะแนน|เกรด)/i.test(h)) return i;
    }
    return -1;
  }

  function collectQuizLinksFromDoc(doc, courseTitle, seenIds, quizLinks, isQuizIndexPage) {
    if (!doc) return;
    var anchors = doc.querySelectorAll('a[href]');
    for (var i = 0; i < anchors.length; i++) {
      var a = anchors[i];
      var href = String(a.getAttribute('href') || '').trim();
      if (!href) continue;
      var m = null;
      if (/mod\/quiz\/view\.php/i.test(href)) {
        m = href.match(/[?&]id=(\d+)/);
      } else if (isQuizIndexPage && /^(?:\.\/)?view\.php\?/i.test(href)) {
        m = href.match(/[?&]id=(\d+)/);
      }
      if (!m || seenIds[m[1]]) continue;
      seenIds[m[1]] = true;

      var hasGrade = false;
      if (isQuizIndexPage && a.closest) {
        var tr = a.closest('tr');
        var tbl = a.closest('table');
        if (tr) {
          var cells = Array.prototype.slice.call(tr.querySelectorAll('td, th'));
          var gIdx = findTableGradeColIdx(tbl);
          if (gIdx >= 0 && cells[gIdx]) {
            if (looksLikeIndexGradeCell(cells[gIdx].textContent)) hasGrade = true;
          } else {
            var linkCell = a.closest('td, th');
            var linkCellIdx = linkCell ? cells.indexOf(linkCell) : 0;
            for (var ci = cells.length - 1; ci > linkCellIdx; ci--) {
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
        hasGrade: hasGrade
      });
    }
  }

  function extractGradedQuizLinksFromUserGradeDoc(doc, courseTitle) {
    var out = [];
    if (!doc) return out;
    var seen = {};
    var rows = doc.querySelectorAll('table.user-grade tbody tr, table.generaltable tbody tr');
    for (var i = 0; i < rows.length; i++) {
      var tr = rows[i];
      var gradeCell = tr.querySelector('td.column-grade');
      var pctCell = tr.querySelector('td.column-percentage');
      var gradeTxt = cleanText(gradeCell ? gradeCell.textContent : '');
      var pctTxt = cleanText(pctCell ? pctCell.textContent : '');
      var hasScore = (gradeTxt && gradeTxt !== '-' && /\d/.test(gradeTxt)) || (pctTxt && pctTxt !== '-' && /\d/.test(pctTxt));
      if (!hasScore) continue;
      var a = tr.querySelector('a[href*="mod/quiz/view.php"]');
      if (!a) continue;
      var href = String(a.getAttribute('href') || '').trim();
      var m = href.match(/[?&]id=(\d+)/);
      if (!m || seen[m[1]]) continue;
      seen[m[1]] = true;
      out.push({
        id: m[1],
        url: MOODLE_BASE + '/mod/quiz/view.php?id=' + m[1],
        title: cleanText(a.textContent) || courseTitle,
        hasGrade: true
      });
    }
    return out;
  }

  function fetchSingleCourseIdExams(courseCode, courseTitle, courseId, overviewGrades, quizMapCache) {
    var results = [];
    var seenIds = {};
    var quizLinks = [];
    var qMap = quizMapCache || null;
    var cachedEntry = qMap && qMap[courseId];
    var now = Date.now();
    var usedCache = false;
    var hadError = false;
    var quizIdxOk = false;
    var courseViewOk = false;
    var cachedUserGradeDoc = null;

    if (cachedEntry && !cachedEntry.multi && Array.isArray(cachedEntry.q)) {
      if (cachedEntry.q.length === 0) {
        if (now - (cachedEntry.t || 0) < EMPTY_QUIZ_TTL_MS) {
          usedCache = true;
        }
      } else if (cachedEntry.q.length <= MAX_SIMPLE_QUIZ_CACHE) {
        quizLinks = cachedEntry.q.map(function (item) {
          return {
            id: String(item.id),
            url: MOODLE_BASE + '/mod/quiz/view.php?id=' + item.id,
            title: item.title || courseTitle,
            hasGrade: false
          };
        });
        usedCache = true;
      }
    }

    var loadQuizLinks = usedCache
      ? Promise.resolve()
      : fetchDocResult(MOODLE_BASE + '/mod/quiz/index.php?id=' + encodeURIComponent(courseId)).then(function (qIdxRes) {
          if (qIdxRes && qIdxRes.ok && qIdxRes.doc) {
            quizIdxOk = true;
            collectQuizLinksFromDoc(qIdxRes.doc, courseTitle, seenIds, quizLinks, true);
          } else {
            hadError = true;
          }
          if (quizLinks.length > 0) return null;
          return fetchDocResult(MOODLE_BASE + '/course/view.php?id=' + encodeURIComponent(courseId)).then(function (cRes) {
            if (cRes && cRes.ok && cRes.doc) {
              courseViewOk = true;
              collectQuizLinksFromDoc(cRes.doc, courseTitle, seenIds, quizLinks, false);
              hadError = false;
            } else {
              hadError = true;
            }
          });
        }).then(function () {
          if (qMap) {
            if (quizLinks.length > MAX_SIMPLE_QUIZ_CACHE) {
              qMap[courseId] = { t: now, multi: true };
            } else if (quizLinks.length > 0) {
              qMap[courseId] = {
                t: now,
                q: quizLinks.map(function (q) { return { id: q.id, title: q.title }; })
              };
            } else if (quizIdxOk && courseViewOk) {
              qMap[courseId] = { t: now, q: [] };
            }
          }
        });

    return loadQuizLinks.then(function () {
      var resolveToVisit;
      if (quizLinks.length <= MAX_DIRECT_QUIZZES_PER_COURSE) {
        var gSmall = quizLinks.filter(function (q) { return q.hasGrade; });
        var rSmall = quizLinks.filter(function (q) { return !q.hasGrade; });
        resolveToVisit = Promise.resolve(gSmall.concat(rSmall));
      } else {
        var gBig = quizLinks.filter(function (q) { return q.hasGrade; });
        if (gBig.length > 0) {
          resolveToVisit = Promise.resolve(gBig.slice(0, MAX_GRADED_QUIZZES_PER_COURSE));
        } else {
          resolveToVisit = fetchDocResult(MOODLE_BASE + '/grade/report/user/index.php?id=' + encodeURIComponent(courseId)).then(function (ugRes) {
            if (ugRes && ugRes.ok && ugRes.doc) {
              cachedUserGradeDoc = ugRes.doc;
              var gradedFromReport = extractGradedQuizLinksFromUserGradeDoc(ugRes.doc, courseTitle);
              if (gradedFromReport.length > 0) return gradedFromReport.slice(0, MAX_GRADED_QUIZZES_PER_COURSE);
            }
            return quizLinks.slice(0, MAX_FALLBACK_QUIZZES_PER_COURSE);
          });
        }
      }

      return resolveToVisit.then(function (toVisit) {
        var anyLoaded = false;
        var chain = Promise.resolve();
        for (var i = 0; i < toVisit.length; i++) {
          (function (qItem) {
            chain = chain.then(function () {
              return fetchDocResult(qItem.url).then(function (qRes) {
                if (!qRes || !qRes.ok || !qRes.doc) {
                  hadError = true;
                  return;
                }
                anyLoaded = true;
                var atts = parseQuizAttemptsFromDoc(qRes.doc, courseCode, qItem.title);
                for (var k = 0; k < atts.length; k++) results.push(atts[k]);
              });
            });
          })(toVisit[i]);
        }
        return chain.then(function () {
          if (toVisit.length > 0 && usedCache && !anyLoaded && qMap) {
            delete qMap[courseId];
            hadError = true;
          }
          var ov = overviewGrades[normCode(courseCode)];
          if (results.length === 0 && (toVisit.length === 0 || quizLinks.length > MAX_DIRECT_QUIZZES_PER_COURSE || ov)) {
            var getUgDoc = cachedUserGradeDoc
              ? Promise.resolve(cachedUserGradeDoc)
              : fetchDocResult(MOODLE_BASE + '/grade/report/user/index.php?id=' + encodeURIComponent(courseId)).then(function (ugRes) {
                  return (ugRes && ugRes.ok && ugRes.doc) ? ugRes.doc : null;
                });
            return getUgDoc.then(function (ugDoc) {
              if (ugDoc) {
                var gItems = parseUserGradeReportFromDoc(ugDoc, courseCode, courseTitle);
                for (var g = 0; g < gItems.length; g++) results.push(gItems[g]);
              }
              return { exams: results, ok: !hadError };
            });
          }
          return { exams: results, ok: !hadError };
        });
      });
    });
  }

  function fetchCourseExams(course, overviewGrades, quizMapCache) {
    var codeKey = normCode(course.code);
    var ids = Array.isArray(course.ids) && course.ids.length > 0 ? course.ids : (course.id ? [String(course.id)] : []);
    var allResults = [];
    var allOk = true;
    var chain = Promise.resolve();
    for (var i = 0; i < ids.length; i++) {
      (function (cid) {
        chain = chain.then(function () {
          return fetchSingleCourseIdExams(codeKey, course.title, cid, overviewGrades, quizMapCache).then(function (r) {
            if (!r.ok) allOk = false;
            for (var k = 0; k < r.exams.length; k++) allResults.push(r.exams[k]);
          });
        });
      })(ids[i]);
    }
    return chain.then(function () {
      if (allResults.length === 0 && overviewGrades[codeKey]) {
        allResults.push(overviewGrades[codeKey]);
      }
      return { exams: allResults, ok: allOk };
    });
  }

  function runPool(items, concurrency, worker) {
    var idx = 0;
    var runners = [];
    var count = Math.min(concurrency, items.length);
    for (var r = 0; r < count; r++) {
      runners.push((function loop() {
        if (idx >= items.length) return Promise.resolve();
        var cur = idx++;
        return Promise.resolve().then(function () {
          return worker(items[cur]);
        }).catch(function () {}).then(loop);
      })());
    }
    return Promise.all(runners);
  }

  function buildDestinationUrl(uid, en, user, courses, exams) {
    var params = new URLSearchParams();
    if (uid) params.set('uid', uid);
    if (en) params.set('en', en);
    if (user) params.set('user', user);

    if (courses.length > 0) {
      params.set('courses', JSON.stringify(courses.map(function (c) { return [c.code, c.title, c.id]; })));
    }
    var seen = {};
    var dedup = [];
    for (var i = 0; i < exams.length; i++) {
      var ex = exams[i];
      var key = normCode(ex.code) + '|' + cleanText(ex.quiz) + '|' + cleanText(ex.date) + '|' + cleanText(ex.grade);
      if (seen[key]) continue;
      seen[key] = true;
      dedup.push(ex);
    }
    if (dedup.length > 0) {
      var sortByNewest = function (list) {
        return list.slice().sort(function (a, b) {
          return parseAttemptDateTs(b.date) - parseAttemptDateTs(a.date);
        });
      };
      var keepLatestPerCourse = function (list, limitPerCourse) {
        var counts = {};
        var out = [];
        var sorted = sortByNewest(list);
        for (var j = 0; j < sorted.length; j++) {
          var codeKey = normCode(sorted[j].code);
          counts[codeKey] = (counts[codeKey] || 0) + 1;
          if (counts[codeKey] <= limitPerCourse) out.push(sorted[j]);
        }
        return out;
      };
      var chosen = sortByNewest(dedup);
      params.set('exams', JSON.stringify(chosen));
      if (params.toString().length > MAX_HASH_LENGTH) {
        chosen = keepLatestPerCourse(chosen, MAX_ATTEMPTS_PER_COURSE_ON_TRIM);
        params.set('exams', JSON.stringify(chosen));
      }
      if (params.toString().length > MAX_HASH_LENGTH) {
        chosen = keepLatestPerCourse(chosen, 1);
        params.set('exams', JSON.stringify(chosen));
      }
      while (params.toString().length > MAX_HASH_LENGTH && chosen.length > 10) {
        chosen = chosen.slice(0, Math.floor(chosen.length * 0.85));
        params.set('exams', JSON.stringify(chosen));
      }
    }
    return EXAM_DASHBOARD_URL + '#' + params.toString();
  }

  function loadOverviewCache(uid) {
    if (!uid) return null;
    try {
      var raw = JSON.parse(localStorage.getItem(OVERVIEW_CACHE_PREFIX + uid) || 'null');
      return raw && typeof raw === 'object' ? raw : null;
    } catch (_err) { return null; }
  }

  function saveOverviewCache(uid, overviewMap) {
    if (!uid) return;
    try {
      var obj = {};
      Object.keys(overviewMap).forEach(function (k) { obj[k] = cleanText(overviewMap[k].grade); });
      localStorage.setItem(OVERVIEW_CACHE_PREFIX + uid, JSON.stringify(obj));
    } catch (_err) {}
  }

  cleanupLegacyCaches(info.uid);

  var overlay = createOverlay('กำลังดึงรายวิชาและผลสอบจาก Moodle...');
  var courseMap = {};
  var overviewGrades = {};
  var profileEn = '';
  var resolvedUser = info.user || '';
  var savedEn = '';
  try {
    savedEn = (info.uid && sessionStorage.getItem(LAST_EN_PREFIX + info.uid)) || '';
    if (!resolvedUser && info.uid) resolvedUser = sessionStorage.getItem(LAST_USER_PREFIX + info.uid) || '';
  } catch (_err) {}

  // Fast path if clicked directly on quiz review.php or view.php page
  var directReview = /\/mod\/quiz\/review\.php$/i.test(location.pathname || '') ? parseReviewPageAttempt(document) : null;
  if (directReview) {
    overlay.update('อ่านคะแนนจากหน้าสรุปผลสอบแล้ว กำลังกลับไปหน้า UTL e-Learning...', 100);
    location.replace(buildDestinationUrl(info.uid, savedEn, resolvedUser, [directReview.course], [directReview.exam]));
    done();
    return;
  }
  if (/\/mod\/quiz\/view\.php$/i.test(location.pathname || '')) {
    var curCourse = findCurrentCourseInfo();
    if (curCourse && curCourse.code && curCourse.code.indexOf('COURSE-') !== 0) {
      var curViewAtts = parseQuizAttemptsFromDoc(document, curCourse.code, curCourse.title);
      if (curViewAtts.length > 0) {
        overlay.update('อ่านคะแนนจากหน้าแบบทดสอบแล้ว กำลังกลับไปหน้า UTL e-Learning...', 100);
        location.replace(buildDestinationUrl(info.uid, savedEn, resolvedUser, [curCourse], curViewAtts));
        done();
        return;
      }
    }
  }

  overlay.update('กำลังดึงรายวิชาที่ลงทะเบียนจาก Moodle...', 20);
  collectCoursesFromDoc(document, courseMap, overviewGrades, { strict: true });

  var jobs = [
    { url: MOODLE_BASE + '/grade/report/overview/index.php', isOverview: true, strict: false },
    { url: MOODLE_BASE + '/my/courses.php', strict: false }
  ];
  if (info.uid) {
    jobs.unshift({
      url: MOODLE_BASE + '/user/profile.php?id=' + encodeURIComponent(info.uid) + '&showallcourses=1',
      isProfile: true,
      strict: false
    });
  }

  Promise.all(jobs.map(function (j) { return fetchDoc(j.url); })).then(function (docs) {
    for (var i = 0; i < docs.length; i++) {
      var doc = docs[i];
      if (!doc) continue;
      var job = jobs[i];
      if (job.isProfile) {
        profileEn = extractEnFromProfileDoc(doc);
        var h1 = doc.querySelector('.page-header-headings h1, #page-header h1');
        var pName = cleanText(h1 ? h1.textContent : '');
        if (pName && !resolvedUser) resolvedUser = pName;
      }
      collectCoursesFromDoc(doc, courseMap, overviewGrades, {
        strict: Boolean(job.strict),
        isOverview: Boolean(job.isOverview)
      });
    }

    var courses = Object.keys(courseMap).map(function (k) { return courseMap[k]; });
    var fullCache = loadFullCache(info.uid);
    var quizMapCache = loadQuizMapCache();
    var now = Date.now();
    var toFetch = courses.filter(function (c) {
      var code = normCode(c.code);
      var cachedAtts = fullCache.attempts[code];
      if (!Array.isArray(cachedAtts)) return true;
      var lastCheck = Number(fullCache.checkedAt[code] || 0) || 0;
      if (cachedAtts.length === 0 && now - lastCheck > EMPTY_ATTEMPTS_TTL_MS) return true;
      var ov = overviewGrades[code];
      var ovGrade = ov ? cleanText(ov.grade) : '';
      var prevGrade = cleanText(fullCache.overview[code] || '');
      if (ovGrade !== prevGrade) return true;
      if (ovGrade && now - lastCheck > STALE_CACHE_MS) return true;
      return false;
    });

    var allExams = [];
    var fetchedCodes = {};
    var finishRedirect = function () {
      for (var ci = 0; ci < courses.length; ci++) {
        var cc = normCode(courses[ci].code);
        if (fetchedCodes[cc]) continue;
        var cachedAtts = fullCache.attempts[cc];
        if (Array.isArray(cachedAtts) && cachedAtts.length > 0) {
          for (var ai = 0; ai < cachedAtts.length; ai++) allExams.push(cachedAtts[ai]);
        } else if (overviewGrades[cc]) {
          allExams.push(overviewGrades[cc]);
        }
      }
      var seenCode = {};
      for (var si = 0; si < allExams.length; si++) seenCode[normCode(allExams[si].code)] = true;
      Object.keys(overviewGrades).forEach(function (k) {
        if (!seenCode[normCode(k)]) allExams.push(overviewGrades[k]);
      });
      saveQuizMapCache(quizMapCache);
      saveFullCache(info.uid, fullCache);
      saveOverviewCache(info.uid, overviewGrades);
      var finalEn = profileEn || savedEn;
      try {
        if (info.uid && finalEn) sessionStorage.setItem(LAST_EN_PREFIX + info.uid, finalEn);
        if (info.uid && resolvedUser) sessionStorage.setItem(LAST_USER_PREFIX + info.uid, resolvedUser);
      } catch (_err) {}
      overlay.update('เสร็จเรียบร้อย! กำลังเปิดหน้า UTL e-Learning...', 100);
      var dest = buildDestinationUrl(info.uid, finalEn, resolvedUser, courses, allExams);
      done();
      location.replace(dest);
    };

    if (toFetch.length === 0) {
      finishRedirect();
      return;
    }

    var completed = 0;
    var modeTxt = toFetch.length < courses.length ? ' (ซิงก์ด่วน ' + toFetch.length + '/' + courses.length + ' วิชา)' : ' (กำลังดึงผลสอบ ' + toFetch.length + ' วิชา)';
    overlay.update('พบ ' + courses.length + ' วิชา' + modeTxt + '...', 35);
    runPool(toFetch, MAX_CONCURRENCY, function (course) {
      var code = normCode(course.code);
      return fetchCourseExams(course, overviewGrades, quizMapCache).then(function (fetchRes) {
        var list = fetchRes.exams;
        var fetchOk = fetchRes.ok;
        fetchedCodes[code] = true;
        if (list.length > 0 || fetchOk) {
          var sortedLimited = list.slice().sort(function (a, b) {
            return parseAttemptDateTs(b.date) - parseAttemptDateTs(a.date);
          }).slice(0, MAX_ATTEMPTS_PER_COURSE_CACHE);
          fullCache.attempts[code] = sortedLimited;
          fullCache.checkedAt[code] = Date.now();
          var ov = overviewGrades[code];
          if (ov) fullCache.overview[code] = cleanText(ov.grade);
          for (var j = 0; j < list.length; j++) allExams.push(list[j]);
        } else {
          var prevCached = fullCache.attempts[code];
          if (Array.isArray(prevCached) && prevCached.length > 0) {
            for (var p = 0; p < prevCached.length; p++) allExams.push(prevCached[p]);
          }
        }
        completed++;
        overlay.update('กำลังดึงผลสอบ... (' + completed + '/' + toFetch.length + ' วิชา)', 35 + (completed / toFetch.length) * 60);
      });
    }).then(finishRedirect);
  }).catch(function () {
    overlay.remove();
    done();
    showNotice('ไม่สามารถดึงข้อมูลจาก Moodle ได้', 'กรุณาลองกดรีเฟรชหน้า Moodle แล้วคลิกบุ๊กมาร์กอีกครั้งครับ');
  });
})();

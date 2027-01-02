(function () {
  'use strict';

  const MOODLE_BASE = 'http://th1srelearning/moodle';
  const MOODLE_REPORT_URL = MOODLE_BASE + '/mod/quiz/report.php';
  const MOODLE_LOGIN_URL = MOODLE_BASE + '/login/index.php';

  const K_TITLES = 'utl_course_titles_v1';
  const K_URLS = 'utl_course_urls_v1';
  const K_EXAMS = 'utl_cached_exams_v1';
  const K_PROFILES = 'utl_cached_profiles_v1';
  const K_CE_CACHE = 'utl_company_emp_cache_v1';
  const K_QUIZ_CMID_CACHE = 'utl_cleaner_quiz_cmid_v1';
  const K_AUTH = 'cs2_auth_token';

  const COURSE_ID_CATALOG = {
    AZ8W1010: '8413', AZCL1010: '8408', AZSR1010: '7476', AZCC1010: '5160',
    AZSO1010: '5293', AZED1010: '5292', AZCR1010: '3933', AZAU1010: '3932',
    AZ5S1010: '8286', HBPCS030: '5242', HBPCM030: '5243', HBLBS030: '2009',
    HBLBS070: '3925', HBLBS040: '7819', HBLBS060: '2012', HBLBS080: '5033',
    HBLBM030: '2017', HBLBM070: '3926', HBLBM040: '2018', HBLBM060: '2021',
    HBLBM080: '5034', OPLT0001: '5993', LAPCT040: '5240', LAPDT030: '3943',
    LALBT010: '1616', LALBQ010: '1633', LALBP010: '1639', LALBG010: '4500',
    LALBW010: '3929', LZST1010: '5346', LZON1010: '5305', LZMC1010: '4796',
    LZCU1010: '4997', LZPA1010: '5089', LZLA1010: '8134', LZBG1010: '8171',
    LZOL1010: '1415', LZQMT010: '5473', LZAU2010: '32', LUSY0001: '8873',
    'COURSE-1737': '1737'
  };

  const K_ONLY_NOT_FULL = 'utl_cleaner_only_not_full_v1';
  const HR_PHOTO_BASE = 'https://th1srhrweb01.th.utacgroup.com/hrci/personpicture/';

  const DEFAULT_QUIZ_CMID_MAP = {
    AZCL1010: '77429',
    AZ5S1010: '65204',
    HB3OS020: '25564'
  };

  let apiMode = 'php';
  let enLookupTimer = 0;
  let enLookupSeq = 0;
  let statusToastTimer = 0;

  const el = (id) => document.getElementById(id);
  const esc = (s) => String(s == null ? '' : s).replace(/[&<>"']/g, (c) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[c]));
  const normCode = (c) => String(c || '').trim().toUpperCase();
  const loadJson = (k, fb) => {
    try {
      const v = JSON.parse(localStorage.getItem(k) || '');
      return v && typeof v === 'object' ? v : fb;
    } catch (_e) {
      return fb;
    }
  };
  const safeHttpUrl = (u) => {
    const s = String(u || '').trim();
    return /^https?:\/\//i.test(s) ? s : '';
  };
  const looksLikeCourse = (s) => {
    const t = String(s || '').trim();
    return !t || /^\([A-Z0-9_-]{3,}\)\s*/i.test(t) || /^(รายวิชา|แบบทดสอบ|course[-_\s]?\d+)/i.test(t);
  };
  const extractQuizId = (raw) => {
    const s = String(raw || '').trim();
    if (/^\d{1,12}$/.test(s)) return s;
    const m = s.match(/[?&](?:id|cmid)=(\d{1,12})\b/i);
    return m ? m[1] : '';
  };
  const sanitizeInitial = (raw) => {
    const s = String(raw || '').trim();
    if (!s) return '';
    const ch = s.charAt(0);
    if (/[A-Za-z]/.test(ch)) return ch.toUpperCase();
    if (/[\u0E01-\u0E2E]/.test(ch)) return ch;
    return '';
  };
  const extractNameInitials = (fullName) => {
    let s = String(fullName || '').replace(/\s+/g, ' ').trim();
    if (!s || looksLikeCourse(s) || s === 'ยังไม่ได้ระบุพนักงาน' || s === 'พนักงาน UTL') {
      return { first: '', last: '' };
    }
    s = s.replace(/^(?:MR\.?|MRS\.?|MS\.?|MISS|DR\.?|TRAINER|ADMIN|นาย|นางสาว|น\.ส\.|นาง|ว่าที่ร้อยตรี)\s+/i, '').trim();
    const parts = s.split(/\s+/).filter(Boolean);
    if (!parts.length) return { first: '', last: '' };
    const first = sanitizeInitial(parts[0]);
    const last = parts.length >= 2 ? sanitizeInitial(parts[parts.length - 1]) : '';
    return { first, last };
  };
  const parseGradePct = (raw) => {
    if (raw == null) return null;
    const s = String(raw).trim();
    if (!s) return null;
    const pctMatch = s.match(/(\d+(?:\.\d+)?)\s*%/);
    if (pctMatch) return parseFloat(pctMatch[1]);
    const fracMatch = s.match(/(\d+(?:\.\d+)?)\s*\/\s*(\d+(?:\.\d+)?)/);
    if (fracMatch) {
      const num = parseFloat(fracMatch[1]);
      const den = parseFloat(fracMatch[2]);
      if (den > 0) return (num / den) * 100;
    }
    if (/^\d+(?:\.\d+)?$/.test(s)) return parseFloat(s);
    return null;
  };

  function getAuthToken() {
    try {
      return localStorage.getItem(K_AUTH) || sessionStorage.getItem(K_AUTH) || '';
    } catch (_e) {
      return '';
    }
  }
  function saveAuthToken(token) {
    try {
      if (token) {
        localStorage.setItem(K_AUTH, token);
      } else {
        localStorage.removeItem(K_AUTH);
        sessionStorage.removeItem(K_AUTH);
      }
    } catch (_e) {}
  }

  function apiUrlFor(name, query) {
    if (apiMode === 'node') {
      const map = {
        me: '/api/auth/me',
        login: '/api/auth/login',
        logout: '/api/auth/logout',
        exam_attempt_clean_log: '/api/exam-plans/attempt-clean-log',
        company_lookup: '/api/company-employees/lookup' + (query ? '?' + query : '')
      };
      return map[name] || '/api/' + name;
    }
    if (name === 'company_lookup') {
      return '../company_employees_api.php?action=lookup' + (query ? '&' + query : '');
    }
    return '../api.php?action=' + encodeURIComponent(name) + (query ? '&' + query : '');
  }

  async function apiCall(name, opts) {
    opts = opts || {};
    const token = getAuthToken();
    const headers = Object.assign({}, opts.body ? { 'Content-Type': 'application/json' } : {});
    if (token) {
      headers['Authorization'] = 'Bearer ' + token;
      headers['X-Auth-Token'] = token;
    }
    const fetchOpts = { method: opts.method || 'GET', headers };
    if (opts.body) fetchOpts.body = JSON.stringify(opts.body);

    let res = await fetch(apiUrlFor(name, opts.query), fetchOpts);
    const ct = (res.headers.get('content-type') || '').toLowerCase();
    if (apiMode === 'php' && name !== 'company_lookup' && (res.status === 404 || ct.indexOf('application/json') === -1)) {
      apiMode = 'node';
      res = await fetch(apiUrlFor(name, opts.query), fetchOpts);
    }
    let data = null;
    try { data = await res.json(); } catch (_e) { data = null; }
    if (!res.ok) {
      const err = new Error((data && data.error) ? data.error : ('HTTP ' + res.status));
      err.status = res.status;
      throw err;
    }
    return data;
  }

  function readContextFromUrl() {
    const qp = new URLSearchParams(window.location.search || '');
    const hp = new URLSearchParams((window.location.hash || '').replace(/^#/, ''));
    const pick = (key) => (qp.get(key) || hp.get(key) || '').trim();

    const codesRaw = pick('codes');
    const codes = Array.from(
      new Set(codesRaw.split(',').map(normCode).filter(Boolean))
    ).slice(0, 40);

    const enRaw = pick('en').toUpperCase();
    const uidRaw = pick('uid');
    const userRaw = pick('user');
    return {
      en: (enRaw && enRaw !== '-' && enRaw !== 'ไม่ระบุ') ? enRaw : '',
      uid: (uidRaw && uidRaw !== '-') ? uidRaw : '',
      user: (!looksLikeCourse(userRaw)) ? userRaw : '',
      block: pick('block'),
      certify: pick('certify').toUpperCase(),
      codes,
      quizId: extractQuizId(pick('quizId') || pick('cmid') || pick('id')),
      incomingCode: normCode(pick('code')),
      incomingSesskey: (hp.get('utl_cleaner_result') === '1') ? (hp.get('sesskey') || '').trim() : '',
      incomingAttemptsRaw: (hp.get('utl_cleaner_result') === '1') ? (hp.get('attempts') || '').trim() : '',
      hasCleanerResult: hp.get('utl_cleaner_result') === '1',
      moodleLoggedJustNow: hp.get('utl_moodle_logged') === '1',
      moodleTrainer: (hp.get('utl_moodle_logged') === '1') ? (hp.get('trainer') || '').trim() : ''
    };
  }

  const state = {
    ctx: readContextFromUrl(),
    titles: loadJson(K_TITLES, {}),
    urls: loadJson(K_URLS, {}),
    quizCmidMap: Object.assign({}, DEFAULT_QUIZ_CMID_MAP, loadJson(K_QUIZ_CMID_CACHE, {})),
    companyEmp: null,
    empLookupLoading: false,
    rows: [],
    selectedKeys: new Set(),
    activeCodeFilter: '',
    search: '',
    currentUser: null,
    canEdit: false,
    dark: false,
    sessionLogs: []
  };

  function hideStatus() {
    const bar = el('statusBanner');
    if (bar) bar.classList.remove('show');
    if (statusToastTimer) {
      window.clearTimeout(statusToastTimer);
      statusToastTimer = 0;
    }
  }

  function showStatus(msg, tone, durationMs) {
    const bar = el('statusBanner');
    const txt = el('statusBannerText');
    if (!bar || !txt) return;
    bar.className = 'toast-bar show ' + (tone === 'ok' ? 'is-ok' : tone === 'err' ? 'is-err' : 'is-info');
    txt.textContent = msg;
    if (statusToastTimer) window.clearTimeout(statusToastTimer);
    const ms = typeof durationMs === 'number' ? durationMs : (tone === 'err' ? 4500 : 3200);
    statusToastTimer = window.setTimeout(() => {
      bar.classList.remove('show');
      statusToastTimer = 0;
    }, ms);
  }

  function hydrateFromLocalCache() {
    const profiles = loadJson(K_PROFILES, {});
    const examsCache = loadJson(K_EXAMS, {});
    const ceCache = loadJson(K_CE_CACHE, {});

    if (state.ctx.uid && profiles[state.ctx.uid]) {
      const prof = profiles[state.ctx.uid];
      if (!state.ctx.en && prof.en && prof.en !== '-' && prof.en !== 'ไม่ระบุ') {
        state.ctx.en = String(prof.en).trim().toUpperCase();
      }
      if (!state.ctx.user && prof.user && !looksLikeCourse(prof.user)) {
        state.ctx.user = String(prof.user).trim();
      }
      if (!state.ctx.codes.length && Array.isArray(prof.codes)) {
        state.ctx.codes = prof.codes.map(normCode).filter(Boolean).slice(0, 40);
      }
    }

    if (state.ctx.en && ceCache[state.ctx.en] && ceCache[state.ctx.en].data) {
      state.companyEmp = ceCache[state.ctx.en].data;
      if (!state.ctx.user && state.companyEmp.name) {
        state.ctx.user = String(state.companyEmp.name).trim();
      }
    }

    let rawExams = [];
    if (state.ctx.uid && Array.isArray(examsCache[state.ctx.uid])) {
      rawExams = examsCache[state.ctx.uid];
    } else if (state.ctx.user && Array.isArray(examsCache[state.ctx.user])) {
      rawExams = examsCache[state.ctx.user];
    } else if (state.ctx.en) {
      const matchedUid = Object.keys(profiles).find((u) => {
        const p = profiles[u];
        return p && String(p.en || '').trim().toUpperCase() === state.ctx.en;
      });
      if (matchedUid) {
        if (!state.ctx.uid) state.ctx.uid = matchedUid;
        if (!state.ctx.user && profiles[matchedUid].user && !looksLikeCourse(profiles[matchedUid].user)) {
          state.ctx.user = String(profiles[matchedUid].user).trim();
        }
        if (Array.isArray(examsCache[matchedUid])) rawExams = examsCache[matchedUid];
      }
    }

    const blockCodeSet = state.ctx.codes.length ? new Set(state.ctx.codes) : null;
    const rows = [];
    rawExams.forEach((ex, idx) => {
      if (!ex || typeof ex !== 'object') return;
      const code = normCode(ex.code);
      if (blockCodeSet && code && !blockCodeSet.has(code)) return;
      const pct = parseGradePct(ex.grade);
      const status = pct == null ? 'unknown' : (pct >= 100 ? 'passed' : 'failed');
      const attemptId = /^\d+$/.test(String(ex.attemptId || ex.attempt_id || '').trim())
        ? String(ex.attemptId || ex.attempt_id).trim()
        : '';
      rows.push({
        key: 'cache_' + idx + '_' + code + '_' + String(ex.date || ''),
        code: code || '-',
        title: (code && state.titles[code]) ? String(state.titles[code]) : '',
        quiz: String(ex.quiz || '').trim() || (code ? ('แบบทดสอบ ' + code) : 'แบบทดสอบ'),
        attemptId,
        date: String(ex.date || '').trim() || '-',
        grade: String(ex.grade == null ? '' : ex.grade).trim() || '-',
        status,
        source: 'cache'
      });
    });

    // If block codes were passed but no exam attempts exist yet for some codes, still list them in datalist/chips
    state.rows = rows;
  }

  function buildBackExamHref() {
    const p = new URLSearchParams();
    if (state.ctx.en) p.set('en', state.ctx.en);
    if (state.ctx.uid) p.set('uid', state.ctx.uid);
    if (state.ctx.user && !looksLikeCourse(state.ctx.user)) p.set('user', state.ctx.user);
    if (state.ctx.codes.length) p.set('codes', state.ctx.codes.join(','));
    const qs = p.toString();
    return '../exam.php' + (qs ? '?' + qs : '');
  }

  function applyTheme() {
    state.dark = false;
    document.documentElement.classList.remove('dark');
  }

  function applyAuthUi() {
    document.body.classList.toggle('is-viewer', !state.canEdit);
    const authBtn = el('authBtn');
    const roleBadge = el('roleBadge');
    const viewerNotice = el('viewerNotice');
    if (state.currentUser) {
      if (authBtn) {
        authBtn.textContent = 'ออกจากระบบ (' + state.currentUser.username + ')';
        authBtn.className = 'btn sm';
      }
      if (roleBadge) {
        const roleLabel = state.currentUser.role === 'admin' ? 'Admin' : (state.currentUser.role === 'editor' ? 'Editor' : (state.currentUser.role === 'user' ? 'User' : 'Viewer'));
        roleBadge.textContent = roleLabel + ': ' + state.currentUser.username;
      }
      if (viewerNotice) viewerNotice.style.display = state.canEdit ? 'none' : 'flex';
    } else {
      if (authBtn) {
        authBtn.textContent = 'เข้าสู่ระบบหลัก';
        authBtn.className = 'btn sm primary';
      }
      if (roleBadge) {
        roleBadge.textContent = 'ดูอย่างเดียว';
      }
      if (viewerNotice) viewerNotice.style.display = 'flex';
    }
  }

  async function loadCurrentUser() {
    const token = getAuthToken();
    if (!token) {
      state.currentUser = null;
      state.canEdit = false;
      applyAuthUi();
      return;
    }
    try {
      const data = await apiCall('me');
      const u = data && data.user ? data.user : null;
      state.currentUser = u;
      state.canEdit = !!(u && (u.role === 'admin' || u.role === 'editor' || u.role === 'user'));
    } catch (_e) {
      state.currentUser = null;
      state.canEdit = false;
    }
    applyAuthUi();
    if (state.canEdit && state.ctx.en && !state.companyEmp) {
      void lookupCompanyEmpForInitials();
    }
  }

  function pulseInput(node) {
    if (!node) return;
    node.classList.remove('just-filled');
    void node.offsetWidth;
    node.classList.add('just-filled');
  }

  function updateStepperStates() {
    const codeVal = normCode(el('courseCodeInput') ? el('courseCodeInput').value : state.activeCodeFilter);
    const enVal = String(el('empEnInput') ? el('empEnInput').value : state.ctx.en || '').trim();
    const ini = getReportInitials();

    const s1Done = Boolean(enVal.length >= 4 || (state.companyEmp && state.companyEmp.en));
    const s2Done = Boolean(codeVal);
    const s3Done = Boolean(ini.first || ini.last);

    const setStep = (rowId, nodeId, num, done) => {
      const row = el(rowId);
      const node = el(nodeId);
      if (row) row.classList.toggle('is-done', done);
      if (node) node.textContent = done ? '✓' : String(num);
    };
    setStep('stepRow1', 'stepNode1', 1, s1Done);
    setStep('stepRow2', 'stepNode2', 2, s2Done);
    setStep('stepRow3', 'stepNode3', 3, s3Done);
  }

  async function lookupCompanyEmpForInitials(forceOverrideInitials) {
    const en = String(state.ctx.en || '').trim().toUpperCase();
    const hintEl = el('empLookupHint');
    if (!en) {
      state.empLookupLoading = false;
      if (hintEl) {
        hintEl.className = 'field-hint';
        hintEl.textContent = 'พิมพ์ EN ระบบจะค้นหาข้อมูลพนักงานและดึงชื่อ/นามสกุลให้อัตโนมัติ';
      }
      renderEmployeeStripOnly();
      updateStepperStates();
      return;
    }

    const seq = ++enLookupSeq;
    const applyFoundEmp = (emp, sourceLabel) => {
      state.companyEmp = emp;
      state.empLookupLoading = false;
      if (emp && emp.name && !looksLikeCourse(emp.name)) {
        state.ctx.user = String(emp.name).trim();
      }
      const detected = extractNameInitials(state.ctx.user || (emp && emp.name) || '');
      const tiFirstEl = el('tiFirstInput');
      const tiLastEl = el('tiLastInput');
      if (forceOverrideInitials || (tiFirstEl && !tiFirstEl.dataset.userEdited)) {
        if (tiFirstEl) {
          tiFirstEl.value = detected.first;
          delete tiFirstEl.dataset.userEdited;
          if (detected.first) pulseInput(tiFirstEl);
        }
      }
      if (forceOverrideInitials || (tiLastEl && !tiLastEl.dataset.userEdited)) {
        if (tiLastEl) {
          tiLastEl.value = detected.last;
          delete tiLastEl.dataset.userEdited;
          if (detected.last) pulseInput(tiLastEl);
        }
      }
      if (hintEl) {
        const thai = emp && emp.thaiName ? (' (' + emp.thaiName + ')') : '';
        hintEl.className = 'field-hint is-ok';
        hintEl.textContent = 'พบพนักงาน: ' + (state.ctx.user || en) + thai + (detected.first || detected.last ? (' → ชื่อ ' + (detected.first || '-') + ' / สกุล ' + (detected.last || '-')) : '') + (sourceLabel ? ' · ' + sourceLabel : '');
      }
      renderEmployeeStripOnly();
      syncQuizReportLink();
    };

    // 1. Instant local cache check (utl_company_emp_cache_v1 + utl_cached_profiles_v1)
    const ceCache = loadJson(K_CE_CACHE, {});
    const cachedCe = (ceCache[en] && ceCache[en].data && ceCache[en].data.name) ? ceCache[en].data : null;
    const hasRichDetails = Boolean(cachedCe && (cachedCe.dept || cachedCe.position || cachedCe.doh || cachedCe.supervisor));
    if (cachedCe && hasRichDetails) {
      applyFoundEmp(cachedCe, 'แคช');
      return;
    }
    if (cachedCe) {
      applyFoundEmp(cachedCe, 'แคช');
    } else {
      const profiles = loadJson(K_PROFILES, {});
      const profKey = Object.keys(profiles).find((u) => profiles[u] && String(profiles[u].en || '').trim().toUpperCase() === en);
      if (profKey && profiles[profKey].user && !looksLikeCourse(profiles[profKey].user)) {
        if (!state.ctx.uid) state.ctx.uid = profKey;
        applyFoundEmp({ en, name: profiles[profKey].user }, 'โปรไฟล์');
        if (!getAuthToken()) return;
      }
    }

    // 2. Live lookup via company_employees_api.php (when authenticated)
    if (!getAuthToken()) {
      state.empLookupLoading = false;
      if (forceOverrideInitials && !cachedCe) {
        const tiFirstEl = el('tiFirstInput');
        const tiLastEl = el('tiLastInput');
        if (tiFirstEl) tiFirstEl.value = '';
        if (tiLastEl) tiLastEl.value = '';
      }
      if (hintEl && !cachedCe) {
        hintEl.className = 'field-hint is-warn';
        const siteName = (document.querySelector('[data-cs2-main-title]') && document.querySelector('[data-cs2-main-title]').textContent.trim()) || 'Certification v3.0 Ultra';
        hintEl.textContent = 'ยังไม่ได้เข้าสู่ระบบ ' + siteName + ' — กรอกตัวอักษรชื่อ/สกุลในขั้นตอนที่ 3 หรือกดเข้าสู่ระบบด้านบน';
      }
      renderEmployeeStripOnly();
      syncQuizReportLink();
      return;
    }

    state.empLookupLoading = true;
    renderEmployeeStripOnly();
    if (hintEl && !cachedCe) {
      hintEl.className = 'field-hint';
      hintEl.textContent = 'กำลังค้นหาข้อมูลพนักงาน EN ' + en + '...';
    }
    try {
      const data = await apiCall('company_lookup', { query: 'en=' + encodeURIComponent(en) });
      if (seq !== enLookupSeq) return;
      const emp = data && (data.employee || data.data || (data.name ? data : null));
      if (emp && typeof emp === 'object' && (emp.name || emp.en)) {
        try {
          const nextCache = loadJson(K_CE_CACHE, {});
          nextCache[en] = { ts: Date.now(), data: emp };
          localStorage.setItem(K_CE_CACHE, JSON.stringify(nextCache));
        } catch (_e) {}
        applyFoundEmp(emp, 'ฐานข้อมูลพนักงาน');
      } else {
        state.empLookupLoading = false;
        if (!cachedCe) {
          state.companyEmp = null;
          state.ctx.user = '';
          if (forceOverrideInitials) {
            const tiFirstEl = el('tiFirstInput');
            const tiLastEl = el('tiLastInput');
            if (tiFirstEl) tiFirstEl.value = '';
            if (tiLastEl) tiLastEl.value = '';
          }
          if (hintEl) {
            hintEl.className = 'field-hint is-warn';
            hintEl.textContent = 'ไม่พบข้อมูล EN ' + en + ' ในระบบพนักงาน — พิมพ์ตัวอักษรชื่อ/สกุลเองในขั้นตอนที่ 3 ได้';
          }
        }
        renderEmployeeStripOnly();
        syncQuizReportLink();
      }
    } catch (_e) {
      if (seq !== enLookupSeq) return;
      state.empLookupLoading = false;
      renderEmployeeStripOnly();
      if (hintEl && !cachedCe) {
        hintEl.className = 'field-hint is-warn';
        hintEl.textContent = 'ไม่สามารถเชื่อมต่อค้นหา EN ' + en + ' ได้ — กรอกตัวอักษรชื่อ/สกุลเองในขั้นตอนที่ 3 ได้';
      }
    }
  }

  function renderEmployeeStripOnly() {
    const backHref = buildBackExamHref();
    const backExamBtn = el('backExamBtn');
    const backLogoLink = el('backLogoLink');
    if (backExamBtn) backExamBtn.setAttribute('href', backHref);
    if (backLogoLink) backLogoLink.setAttribute('href', '../index.php?page=expire#expire');

    const loginBtn = el('openMoodleLoginBtn');
    if (loginBtn) {
      const lp = new URLSearchParams();
      lp.set('utl_cleaner_login', '1');
      lp.set('returnUrl', window.location.origin + window.location.pathname + window.location.search);
      loginBtn.setAttribute('href', MOODLE_LOGIN_URL + '#' + lp.toString());
      loginBtn.removeAttribute('target');
    }

    const ce = state.companyEmp;
    const displayName = (ce && ce.name) || state.ctx.user || 'ยังไม่ได้ระบุพนักงาน';
    const hasEmp = Boolean((ce && (ce.name || ce.en)) || state.ctx.en);
    const profileSec = el('empProfileSection');
    if (profileSec) profileSec.classList.toggle('has-emp', hasEmp);

    el('empDisplayName').textContent = displayName;
    const thaiEl = el('empThaiName');
    if (thaiEl) {
      if (ce && ce.thaiName) {
        thaiEl.textContent = ce.thaiName;
        thaiEl.style.display = '';
      } else {
        thaiEl.style.display = 'none';
      }
    }

    el('empEnLabel').textContent = (ce && ce.en) || state.ctx.en || '-';
    el('empUidLabel').textContent = state.ctx.uid || '-';

    const deptEl = el('empDeptLabel');
    if (deptEl) {
      if (ce && (ce.dept || ce.position)) {
        deptEl.textContent = '· ' + [ce.dept, ce.position].filter(Boolean).join(' · ');
        deptEl.style.display = '';
      } else {
        deptEl.style.display = 'none';
      }
    }

    const recertLine = el('empRecertLine');
    if (recertLine) {
      if (ce && ce.inRecertify) {
        const stCls = ce.certStatus === 'Expired' ? 'st-bad' : (ce.certStatus === 'Expiring Soon' ? 'st-warn' : 'st-ok');
        const parts = [];
        if (ce.certify) parts.push('<span>' + esc(ce.certify) + '</span>');
        parts.push('<span class="' + stCls + '">' + esc(ce.certStatus || 'Active') + '</span>');
        if (ce.expireDate) parts.push('<span class="mono">หมดอายุ ' + esc(ce.expireDate) + '</span>');
        if (ce.daysLeft != null) {
          parts.push('<span class="' + stCls + ' mono">' + esc(ce.daysLeft < 0 ? ('เกิน ' + Math.abs(ce.daysLeft) + ' วัน') : ('เหลือ ' + ce.daysLeft + ' วัน')) + '</span>');
        }
        recertLine.innerHTML = parts.join('<span class="meta-sep" aria-hidden="true">·</span>');
        recertLine.style.display = 'flex';
      } else {
        recertLine.style.display = 'none';
        recertLine.innerHTML = '';
      }
    }

    const gridEl = el('empDetailsGrid');
    const emptyEl = el('empDetailsEmpty');
    if (gridEl && emptyEl) {
      if (state.empLookupLoading && !(ce && (ce.dept || ce.position || ce.doh))) {
        gridEl.innerHTML = Array(6).fill(
          '<div class="emp-detail-item"><span class="skel-line" style="width:42%;height:9px;margin-bottom:4px;"></span><span class="skel-line" style="width:82%;"></span></div>'
        ).join('');
        gridEl.style.display = 'grid';
        emptyEl.style.display = 'none';
      } else if (ce && (ce.dept || ce.group || ce.position || ce.supervisor || ce.doh || ce.workingText || ce.ageDetail || ce.inRecertify)) {
        const fields = [];
        if (ce.dept) fields.push({ label: 'แผนก (Dept)', val: ce.dept });
        if (ce.group) fields.push({ label: 'กลุ่ม (Group)', val: ce.group });
        if (ce.position) fields.push({ label: 'ตำแหน่ง (Position)', val: ce.position });
        if (ce.supervisor) fields.push({ label: 'หัวหน้างาน (Supervisor)', val: ce.supervisor });
        if (ce.doh || ce.workingText) {
          fields.push({
            label: 'วันเริ่มงาน / อายุงาน (DOH)',
            val: ce.doh || ce.workingText || '-',
            sub: ce.workingDetail || (ce.doh && ce.workingText ? ce.workingText : ''),
            mono: true
          });
        }
        if (ce.ageDetail || ce.ageText) {
          fields.push({ label: 'อายุ', val: ce.ageDetail || ce.ageText });
        }

        const certRecs = Array.isArray(ce.certRecords) ? ce.certRecords : [];
        if (certRecs.length > 0) {
          const siteLineList = Array.from(new Set(
            certRecs
              .map((cr) => [cr && cr.site, cr && cr.line].filter(Boolean).join(' / '))
              .filter(Boolean)
          ));
          if (siteLineList.length > 0) {
            fields.push({ label: 'ไซต์ / ไลน์ผลิต (Site / Line)', val: siteLineList.join(', ') });
          }
        }

        if (ce.inRecertify) {
          const stCls = ce.certStatus === 'Expired' ? 'st-bad' : (ce.certStatus === 'Expiring Soon' ? 'st-warn' : 'st-ok');
          const certSummary = certRecs.length > 1
            ? certRecs.map((cr) => (cr.certify || '-') + (cr.expireDate ? (' (' + cr.expireDate + ')') : '')).join(' · ')
            : [
                ce.certify || '',
                ce.expireDate ? ('หมดอายุ ' + ce.expireDate) : '',
                ce.daysLeft != null ? (ce.daysLeft < 0 ? ('เกิน ' + Math.abs(ce.daysLeft) + ' วัน') : ('เหลือ ' + ce.daysLeft + ' วัน')) : ''
              ].filter(Boolean).join(' · ');
          fields.push({
            label: 'ใบรับรอง (Recertify)',
            val: (ce.certStatus || 'Active') + (certSummary ? (' · ' + certSummary) : ''),
            cls: stCls,
            wide: true
          });
        }

        if (ce.subordinateCount > 0) {
          fields.push({
            label: 'ผู้ใต้บังคับบัญชา',
            val: ce.subordinateCount + ' คน',
            sub: ce.subordinateCertCount > 0 ? ('ในระบบ Cert ' + ce.subordinateCertCount + ' คน') : ''
          });
        }

        gridEl.innerHTML = fields.map((f) =>
          '<div class="emp-detail-item' + (f.wide ? ' is-wide' : '') + '" title="' + esc(f.val + (f.sub ? ' — ' + f.sub : '')) + '">' +
            '<div class="emp-detail-label">' + esc(f.label) + '</div>' +
            '<div class="emp-detail-val' + (f.cls ? ' ' + f.cls : '') + (f.mono ? ' mono' : '') + (f.wide ? ' wrap' : '') + '">' + esc(f.val) + '</div>' +
            (f.sub ? '<div class="emp-detail-sub">' + esc(f.sub) + '</div>' : '') +
          '</div>'
        ).join('');
        gridEl.style.display = 'grid';
        emptyEl.style.display = 'none';
      } else {
        gridEl.style.display = 'none';
        gridEl.innerHTML = '';
        emptyEl.style.display = '';
        emptyEl.textContent = state.ctx.en
          ? (getAuthToken()
            ? 'ไม่พบรายละเอียดเพิ่มเติมในฐานข้อมูล Current Employee สำหรับ EN ' + state.ctx.en
            : 'เข้าสู่ระบบ ' + ((document.querySelector('[data-cs2-main-title]') && document.querySelector('[data-cs2-main-title]').textContent.trim()) || 'Certification v3.0 Ultra') + ' ด้านบนเพื่อแสดงรายละเอียดพนักงาน (แผนก ตำแหน่ง หัวหน้างาน อายุงาน)')
          : 'กรอกรหัสพนักงาน (EN) ด้านล่างเพื่อดึงรูปถ่าย แผนก ตำแหน่ง หัวหน้างาน อายุงาน และสถานะใบรับรองอัตโนมัติ';
      }
    }

    const avatarInitEl = el('empAvatarInitial');
    const avatarImgEl = el('empAvatarImg');
    const fallbackInit = (displayName && displayName !== 'ยังไม่ได้ระบุพนักงาน') ? displayName.charAt(0).toUpperCase() : 'U';
    if (avatarInitEl) avatarInitEl.textContent = fallbackInit;

    const empPic = ce
      ? safeHttpUrl(ce.picture || ce.photoUrl || ce.photo)
      : '';
    const enForPic = String((ce && ce.en) || state.ctx.en || '').trim();
    const photoUrl = empPic || (enForPic && enForPic !== '-' && enForPic !== 'ไม่ระบุ'
      ? (HR_PHOTO_BASE + encodeURIComponent(enForPic) + '.jpg')
      : '');

    if (avatarImgEl) {
      if (photoUrl) {
        if (avatarImgEl.dataset.src !== photoUrl) {
          avatarImgEl.dataset.src = photoUrl;
          avatarImgEl.style.display = 'none';
          if (avatarInitEl) avatarInitEl.style.display = '';
          avatarImgEl.onload = () => {
            avatarImgEl.style.display = 'block';
            if (avatarInitEl) avatarInitEl.style.display = 'none';
          };
          avatarImgEl.onerror = () => {
            avatarImgEl.style.display = 'none';
            if (avatarInitEl) avatarInitEl.style.display = '';
          };
          avatarImgEl.src = photoUrl;
        } else if (avatarImgEl.complete && avatarImgEl.naturalWidth > 0) {
          avatarImgEl.style.display = 'block';
          if (avatarInitEl) avatarInitEl.style.display = 'none';
        }
      } else {
        avatarImgEl.style.display = 'none';
        avatarImgEl.removeAttribute('src');
        avatarImgEl.dataset.src = '';
        if (avatarInitEl) avatarInitEl.style.display = '';
      }
    }
  }

  function renderHeaderContext() {
    renderEmployeeStripOnly();
    const displayName = (state.companyEmp && state.companyEmp.name) || state.ctx.user || '';

    const certBadge = el('certifyBadge');
    if (certBadge) {
      if (state.ctx.certify || state.ctx.block) {
        certBadge.textContent = '· บล็อค ' + (state.ctx.certify || state.ctx.block) + (state.ctx.codes.length ? ' (' + state.ctx.codes.length + ' วิชา)' : '');
        certBadge.style.display = '';
      } else {
        certBadge.style.display = 'none';
      }
    }

    el('empEnInput').value = state.ctx.en || '';
    if (state.ctx.quizId) el('quizIdInput').value = state.ctx.quizId;
    const detected = extractNameInitials(displayName);
    const tiFirstEl = el('tiFirstInput');
    const tiLastEl = el('tiLastInput');
    if (tiFirstEl && !tiFirstEl.dataset.userEdited && detected.first) {
      tiFirstEl.value = detected.first;
    }
    if (tiLastEl && !tiLastEl.dataset.userEdited && detected.last) {
      tiLastEl.value = detected.last;
    }
    if (displayName && el('empLookupHint')) {
      el('empLookupHint').className = 'field-hint is-ok';
      el('empLookupHint').textContent = 'พบพนักงาน: ' + displayName + (detected.first || detected.last ? (' → ชื่อ ' + (detected.first || '-') + ' / สกุล ' + (detected.last || '-')) : '');
    }
    syncQuizReportLink();

    const allCodes = Array.from(new Set(
      state.ctx.codes
        .concat(state.rows.map((r) => normCode(r.code)).filter((c) => c && c !== '-'))
    )).slice(0, 60);
    const datalistCodes = Array.from(new Set(allCodes.concat(Object.keys(COURSE_ID_CATALOG))));

    const dl = el('courseCodeList');
    dl.innerHTML = datalistCodes.map((c) => {
      const t = state.titles[c] ? (' — ' + state.titles[c]) : '';
      return '<option value="' + esc(c) + '">' + esc(c + t) + '</option>';
    }).join('');

    const chipRow = el('codesChipRow');
    const toolbarRow = el('codesToolbarRow');
    if (chipRow) chipRow.style.display = 'none';
    if (toolbarRow) toolbarRow.style.display = 'none';
  }

  function renderHeaderContextChipsOnly() {
    // Course chip row intentionally kept hidden per clean 3-field UI
  }

  function resolveCourseId(code) {
    const nc = normCode(code);
    if (!nc) return '';
    const cachedUrl = String(state.urls[nc] || '').trim();
    if (/^\d+$/.test(cachedUrl)) return cachedUrl;
    const m = cachedUrl.match(/[?&]id=(\d+)/i);
    if (m) return m[1];
    if (COURSE_ID_CATALOG[nc]) return COURSE_ID_CATALOG[nc];
    const cm = nc.match(/^COURSE-(\d+)$/i);
    return cm ? cm[1] : '';
  }

  function saveQuizCmidMapping(code, cmid) {
    const nc = normCode(code);
    const cid = extractQuizId(cmid);
    if (!nc || !cid) return;
    state.quizCmidMap[nc] = cid;
    try {
      const existing = loadJson(K_QUIZ_CMID_CACHE, {});
      existing[nc] = cid;
      localStorage.setItem(K_QUIZ_CMID_CACHE, JSON.stringify(existing));
    } catch (_e) {}
  }

  function resolveQuizCmidForCode(code) {
    const nc = normCode(code);
    if (!nc) return '';
    return extractQuizId(state.quizCmidMap[nc] || '');
  }

  function isOnlyNotFullEnabled() {
    const cb = el('onlyNotFullCheck');
    return cb ? !!cb.checked : true;
  }

  function buildMoodleAutoDeleteUrl(codeOverride, quizIdOverride) {
    const code = normCode(codeOverride != null ? codeOverride : (el('courseCodeInput').value || state.activeCodeFilter));
    const explicitQuizId = extractQuizId(quizIdOverride != null ? quizIdOverride : el('quizIdInput').value);
    const quizId = explicitQuizId || resolveQuizCmidForCode(code);
    const courseId = resolveCourseId(code);
    const en = String(el('empEnInput').value || state.ctx.en || '').trim().toUpperCase();
    const name = String((state.companyEmp && state.companyEmp.name) || state.ctx.user || '').trim();
    const ini = getReportInitials();
    const returnUrl = window.location.origin + window.location.pathname + window.location.search;

    const hashP = new URLSearchParams();
    hashP.set('utl_cleaner_auto', '1');
    if (en) hashP.set('en', en);
    if (name && !looksLikeCourse(name)) hashP.set('name', name);
    if (code) hashP.set('code', code);
    if (courseId) hashP.set('courseId', courseId);
    if (quizId) hashP.set('cmid', quizId);
    if (ini.first) hashP.set('tifirst', ini.first);
    if (ini.last) hashP.set('tilast', ini.last);
    if (isOnlyNotFullEnabled()) hashP.set('onlyNotFull', '1');
    hashP.set('returnUrl', returnUrl);
    const hashStr = '#' + hashP.toString();

    if (quizId) {
      const p = new URLSearchParams();
      p.set('id', quizId);
      p.set('mode', 'overview');
      p.set('attempts', 'enrolled_with');
      p.set('onlygraded', '0');
      p.set('onlyregraded', '0');
      p.set('slotmarks', '0');
      p.set('tifirst', ini.first);
      p.set('tilast', ini.last);
      return MOODLE_REPORT_URL + '?' + p.toString() + hashStr;
    }
    if (courseId) {
      return MOODLE_BASE + '/course/view.php?id=' + encodeURIComponent(courseId) + hashStr;
    }
    if (code) {
      return MOODLE_BASE + '/course/search.php?search=' + encodeURIComponent(code) + hashStr;
    }
    return '';
  }

  function triggerAutoGoMoodleDelete(codeOverride, quizIdOverride) {
    const url = buildMoodleAutoDeleteUrl(codeOverride, quizIdOverride);
    if (!url) {
      showStatus('กรุณาเลือกรหัสวิชาหรือกรอก Quiz Module ID ก่อน', 'err');
      return;
    }
    const a = document.createElement('a');
    a.href = url;
    a.target = 'utl_moodle_window';
    a.rel = 'noopener';
    a.style.display = 'none';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);

    const code = normCode(codeOverride || el('courseCodeInput').value || state.activeCodeFilter);
    const en = String(el('empEnInput').value || state.ctx.en || '').trim().toUpperCase();
    showStatus('กำลังเปิด Moodle วิชา ' + (code || 'ที่เลือก') + ' เพื่อค้นหาแบบทดสอบและติ๊กเลือกข้อสอบของ EN ' + (en || '-') + ' อัตโนมัติ...', 'ok');
  }

  function getReportInitials() {
    const first = sanitizeInitial(el('tiFirstInput') ? el('tiFirstInput').value : '');
    const last = sanitizeInitial(el('tiLastInput') ? el('tiLastInput').value : '');
    return { first, last };
  }

  function syncQuizReportLink() {
    const btn = el('openQuizReportBtn');
    const autoBtn = el('autoGoMoodleDeleteBtn');
    const quizId = extractQuizId(el('quizIdInput').value);
    const code = normCode(el('courseCodeInput').value || state.activeCodeFilter);
    const ini = getReportInitials();
    const filterTag = (ini.first || ini.last)
      ? (' (' + [ini.first ? ('ชื่อ: ' + ini.first) : '', ini.last ? ('สกุล: ' + ini.last) : ''].filter(Boolean).join(' · ') + ')')
      : '';

    if (btn) {
      btn.textContent = 'เปิด Quiz Report' + filterTag + ' ↗';
      if (quizId) {
        const p = new URLSearchParams();
        p.set('id', quizId);
        p.set('mode', 'overview');
        p.set('attempts', 'enrolled_with');
        p.set('onlygraded', '0');
        p.set('onlyregraded', '0');
        p.set('slotmarks', '0');
        p.set('tifirst', ini.first);
        p.set('tilast', ini.last);
        btn.setAttribute('href', MOODLE_REPORT_URL + '?' + p.toString());
      } else {
        btn.setAttribute('href', MOODLE_LOGIN_URL);
      }
    }

    if (autoBtn) {
      const effectiveQuizId = quizId || resolveQuizCmidForCode(code);
      const autoUrl = buildMoodleAutoDeleteUrl(code, effectiveQuizId);
      const enVal = String(el('empEnInput').value || state.ctx.en || '').trim().toUpperCase();
      const parts = [];
      if (code) parts.push(code);
      if (enVal) parts.push('EN ' + enVal);
      const lblText = 'ไปหน้าลบข้อสอบ' + (parts.length ? (' · ' + parts.join(' · ')) : '') + filterTag + ' ↗';
      const lblSpan = el('autoGoBtnLabel');
      if (lblSpan) {
        lblSpan.textContent = lblText;
      } else {
        autoBtn.textContent = lblText;
      }
      autoBtn.setAttribute('href', autoUrl || MOODLE_LOGIN_URL);
    }
    updateStepperStates();
  }

  function updateCourseHintAndLink(code) {
    const nc = normCode(code);
    const hint = el('courseTitleHint');
    const courseBtn = el('openCourseBtn');
    const knownCmid = resolveQuizCmidForCode(nc);
    const qInput = el('quizIdInput');
    if (qInput && knownCmid && !qInput.dataset.userEdited) {
      qInput.value = knownCmid;
    } else if (qInput && !knownCmid && !qInput.dataset.userEdited) {
      qInput.value = '';
    }
    if (nc && state.titles[nc]) {
      hint.textContent = state.titles[nc] + (knownCmid ? (' · Quiz ID ' + knownCmid) : '');
    } else if (nc && knownCmid) {
      hint.textContent = 'พร้อมลิงก์ตรงไปหน้า Quiz Report (ID: ' + knownCmid + ')';
    } else if (nc && resolveCourseId(nc)) {
      hint.textContent = 'พบ Course ID ' + resolveCourseId(nc) + ' — ส่วนขยายจะค้นหา Quiz และพาไปหน้าลบให้อัตโนมัติ';
    } else {
      hint.textContent = 'เลือกหรือพิมพ์รหัสวิชาที่ต้องการเข้าไปลบข้อสอบ';
    }
    const cUrl = nc ? safeHttpUrl(state.urls[nc]) : '';
    const fallbackCourseUrl = (!cUrl && resolveCourseId(nc)) ? (MOODLE_BASE + '/course/view.php?id=' + encodeURIComponent(resolveCourseId(nc))) : '';
    const finalCourseUrl = cUrl || fallbackCourseUrl;
    if (finalCourseUrl) {
      courseBtn.setAttribute('href', finalCourseUrl);
      courseBtn.style.display = 'inline-flex';
    } else {
      courseBtn.style.display = 'none';
    }
  }

  function openAuthModal() {
    el('authErrText').style.display = 'none';
    el('authModal').classList.add('open');
    el('authUserInput').focus();
  }
  function closeAuthModal() {
    el('authModal').classList.remove('open');
  }

  function resetAllFields() {
    if (enLookupTimer) {
      window.clearTimeout(enLookupTimer);
      enLookupTimer = 0;
    }
    enLookupSeq++;
    state.activeCodeFilter = '';
    state.ctx.en = '';
    state.ctx.uid = '';
    state.ctx.user = '';
    state.companyEmp = null;
    state.empLookupLoading = false;

    const codeEl = el('courseCodeInput');
    const enEl = el('empEnInput');
    const tiFirstEl = el('tiFirstInput');
    const tiLastEl = el('tiLastInput');
    const qEl = el('quizIdInput');

    if (codeEl) codeEl.value = '';
    if (enEl) enEl.value = '';
    if (tiFirstEl) { tiFirstEl.value = ''; delete tiFirstEl.dataset.userEdited; }
    if (tiLastEl) { tiLastEl.value = ''; delete tiLastEl.dataset.userEdited; }
    if (qEl) { qEl.value = ''; delete qEl.dataset.userEdited; }

    if (el('empLookupHint')) {
      el('empLookupHint').className = 'field-hint';
      el('empLookupHint').textContent = 'พิมพ์ EN ระบบจะค้นหาข้อมูลพนักงานและดึงชื่อ/นามสกุลให้อัตโนมัติ';
    }
    updateCourseHintAndLink('');
    renderEmployeeStripOnly();
    syncQuizReportLink();
    if (enEl) enEl.focus();
    showStatus('ล้างข้อมูลเรียบร้อยแล้ว', 'info', 2200);
  }

  function bindEvents() {
    const statusClose = el('statusBannerClose');
    if (statusClose) statusClose.addEventListener('click', hideStatus);

    const authBtn = el('authBtn');
    if (authBtn) {
      authBtn.addEventListener('click', async () => {
        if (state.currentUser) {
          try { await apiCall('logout', { method: 'POST', body: {} }); } catch (_e) {}
          saveAuthToken('');
          state.currentUser = null;
          state.canEdit = false;
          applyAuthUi();
          const siteName = (document.querySelector('[data-cs2-main-title]') && document.querySelector('[data-cs2-main-title]').textContent.trim()) || 'Certification v3.0 Ultra';
          showStatus('ออกจากระบบ ' + siteName + ' แล้ว', 'info');
        } else {
          openAuthModal();
        }
      });
    }

    el('authCloseBtn').addEventListener('click', closeAuthModal);
    el('authCancelBtn').addEventListener('click', closeAuthModal);
    el('authForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const username = el('authUserInput').value.trim();
      const password = el('authPassInput').value;
      const errEl = el('authErrText');
      errEl.style.display = 'none';
      el('authSubmitBtn').disabled = true;
      try {
        const data = await apiCall('login', { method: 'POST', body: { username, password } });
        if (data && data.token) {
          saveAuthToken(data.token);
          el('authPassInput').value = '';
          closeAuthModal();
          await loadCurrentUser();
          const siteName = (document.querySelector('[data-cs2-main-title]') && document.querySelector('[data-cs2-main-title]').textContent.trim()) || 'Certification v3.0 Ultra';
          showStatus('เข้าสู่ระบบ ' + siteName + ' เรียบร้อยแล้ว', 'ok');
        } else {
          throw new Error('ไม่ได้รับ Token จากระบบ');
        }
      } catch (err) {
        errEl.textContent = (err && err.message) ? err.message : 'เข้าสู่ระบบไม่สำเร็จ';
        errEl.style.display = 'block';
      } finally {
        el('authSubmitBtn').disabled = false;
      }
    });

    el('courseCodeInput').addEventListener('input', () => {
      const code = normCode(el('courseCodeInput').value);
      state.activeCodeFilter = code;
      const qInput = el('quizIdInput');
      if (qInput) delete qInput.dataset.userEdited;
      updateCourseHintAndLink(code);
      renderHeaderContextChipsOnly();
      syncQuizReportLink();
    });
    el('courseCodeInput').addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        triggerAutoGoMoodleDelete();
      }
    });

    const resetBtn = el('resetFieldsBtn');
    if (resetBtn) {
      resetBtn.addEventListener('click', resetAllFields);
    }

    const onlyNotFullCb = el('onlyNotFullCheck');
    if (onlyNotFullCb) {
      try {
        const savedPref = localStorage.getItem(K_ONLY_NOT_FULL);
        if (savedPref === '0') onlyNotFullCb.checked = false;
        else onlyNotFullCb.checked = true;
      } catch (_e) {}
      onlyNotFullCb.addEventListener('change', () => {
        try { localStorage.setItem(K_ONLY_NOT_FULL, onlyNotFullCb.checked ? '1' : '0'); } catch (_e) {}
        syncQuizReportLink();
      });
    }

    const autoGoBtn = el('autoGoMoodleDeleteBtn');
    if (autoGoBtn) {
      autoGoBtn.addEventListener('click', (e) => {
        const code = normCode(el('courseCodeInput').value || state.activeCodeFilter);
        const quizId = extractQuizId(el('quizIdInput').value);
        if (!code && !quizId) {
          e.preventDefault();
          showStatus('กรุณากรอกรหัสวิชา ก่อนไปหน้าลบข้อสอบ', 'err');
          el('courseCodeInput').focus();
          return;
        }
        syncQuizReportLink();
        const modeText = isOnlyNotFullEnabled() ? ' (เฉพาะคะแนนไม่เต็ม)' : ' (ทุกรายการ)';
        showStatus('กำลังเปิดหน้าลบข้อสอบใน Moodle' + modeText + '...', 'ok', 2800);
      });
    }

    el('quizIdInput').addEventListener('input', () => {
      el('quizIdInput').dataset.userEdited = '1';
      syncQuizReportLink();
    });
    el('quizIdInput').addEventListener('blur', () => {
      const extracted = extractQuizId(el('quizIdInput').value);
      if (extracted) {
        el('quizIdInput').value = extracted;
        const code = normCode(el('courseCodeInput').value || state.activeCodeFilter);
        if (code) saveQuizCmidMapping(code, extracted);
      }
      syncQuizReportLink();
    });

    const tiFirstEl = el('tiFirstInput');
    const tiLastEl = el('tiLastInput');
    if (tiFirstEl) {
      tiFirstEl.addEventListener('input', () => {
        tiFirstEl.dataset.userEdited = '1';
        tiFirstEl.value = sanitizeInitial(tiFirstEl.value);
        syncQuizReportLink();
      });
    }
    if (tiLastEl) {
      tiLastEl.addEventListener('input', () => {
        tiLastEl.dataset.userEdited = '1';
        tiLastEl.value = sanitizeInitial(tiLastEl.value);
        syncQuizReportLink();
      });
    }
    const clearInitialsBtn = el('clearInitialsBtn');
    if (clearInitialsBtn) {
      clearInitialsBtn.addEventListener('click', () => {
        if (tiFirstEl) { tiFirstEl.value = ''; tiFirstEl.dataset.userEdited = '1'; }
        if (tiLastEl) { tiLastEl.value = ''; tiLastEl.dataset.userEdited = '1'; }
        syncQuizReportLink();
      });
    }

    el('empEnInput').addEventListener('input', () => {
      const nextEn = el('empEnInput').value.trim().toUpperCase();
      state.ctx.en = nextEn;
      state.companyEmp = null;
      state.ctx.user = '';
      if (tiFirstEl) delete tiFirstEl.dataset.userEdited;
      if (tiLastEl) delete tiLastEl.dataset.userEdited;
      renderEmployeeStripOnly();
      syncQuizReportLink();
      if (enLookupTimer) window.clearTimeout(enLookupTimer);
      if (nextEn.length >= 4) {
        enLookupTimer = window.setTimeout(() => {
          void lookupCompanyEmpForInitials(true);
        }, 220);
      } else {
        state.empLookupLoading = false;
        if (tiFirstEl) tiFirstEl.value = '';
        if (tiLastEl) tiLastEl.value = '';
        if (el('empLookupHint')) {
          el('empLookupHint').className = 'field-hint';
          el('empLookupHint').textContent = 'พิมพ์ EN อย่างน้อย 4 ตัวอักษรเพื่อค้นหาข้อมูลพนักงานและดึงชื่อ/นามสกุลอัตโนมัติ';
        }
        renderEmployeeStripOnly();
        syncQuizReportLink();
      }
    });
    el('empEnInput').addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        if (enLookupTimer) window.clearTimeout(enLookupTimer);
        void lookupCompanyEmpForInitials(true).then(() => {
          if (normCode(el('courseCodeInput').value || state.activeCodeFilter) || extractQuizId(el('quizIdInput').value)) {
            triggerAutoGoMoodleDelete();
          } else if (el('courseCodeInput')) {
            el('courseCodeInput').focus();
          }
        });
      }
    });

    el('openQuizReportBtn').addEventListener('click', (e) => {
      const quizId = extractQuizId(el('quizIdInput').value);
      if (!quizId) {
        e.preventDefault();
        showStatus('กรุณากรอก Quiz Module ID (เช่น 65204) ก่อนเปิดหน้า Quiz Report', 'err');
        el('quizIdInput').focus();
        return;
      }
      el('quizIdInput').value = quizId;
      syncQuizReportLink();
    });

    initSemiconductorMotion();

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeAuthModal();
      }
    });
  }

  function initSemiconductorMotion() {
    const root = document.documentElement;
    const shellEl = el('consoleShell');
    if (!root || !shellEl) return;

    const reduceMq = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
    const finePointerMq = window.matchMedia ? window.matchMedia('(hover: hover) and (pointer: fine)') : null;

    const isTouchOnly = () => {
      if (finePointerMq && !finePointerMq.matches) return true;
      return ('ontouchstart' in window && navigator.maxTouchPoints > 0 && !(finePointerMq && finePointerMq.matches));
    };

    const isDisabled = () => Boolean((reduceMq && reduceMq.matches) || isTouchOnly());

    const MAX_TILT_DEG = 2.4;
    const CARD_PROXIMITY_PX = 96;
    const LERP_VIEW = 0.095;
    const LERP_CARD = 0.11;
    const EPS = 0.0006;

    const cur = {
      mx: window.innerWidth * 0.5,
      my: window.innerHeight * 0.4,
      tx: 0,
      ty: 0,
      spot: 0,
      rx: 0,
      ry: 0,
      cmx: 50,
      cmy: 20,
      glow: 0
    };
    const tgt = Object.assign({}, cur);

    let rafId = 0;
    let active = false;

    const applyVars = () => {
      root.style.setProperty('--mx', cur.mx.toFixed(1) + 'px');
      root.style.setProperty('--my', cur.my.toFixed(1) + 'px');
      root.style.setProperty('--tx', cur.tx.toFixed(4));
      root.style.setProperty('--ty', cur.ty.toFixed(4));
      root.style.setProperty('--spot-alpha', cur.spot.toFixed(3));

      shellEl.style.setProperty('--rx', cur.rx.toFixed(3) + 'deg');
      shellEl.style.setProperty('--ry', cur.ry.toFixed(3) + 'deg');
      shellEl.style.setProperty('--card-mx', cur.cmx.toFixed(2) + '%');
      shellEl.style.setProperty('--card-my', cur.cmy.toFixed(2) + '%');
      shellEl.style.setProperty('--card-glow', cur.glow.toFixed(3));
    };

    const resetTargets = () => {
      tgt.tx = 0;
      tgt.ty = 0;
      tgt.spot = 0;
      tgt.rx = 0;
      tgt.ry = 0;
      tgt.glow = 0;
      startLoop();
    };

    const hardDisable = () => {
      if (rafId) {
        window.cancelAnimationFrame(rafId);
        rafId = 0;
      }
      root.classList.add('ic-motion-off');
      cur.tx = cur.ty = cur.spot = cur.rx = cur.ry = cur.glow = 0;
      tgt.tx = tgt.ty = tgt.spot = tgt.rx = tgt.ry = tgt.glow = 0;
      applyVars();
    };

    const tick = () => {
      rafId = 0;
      if (isDisabled()) {
        hardDisable();
        return;
      }

      cur.mx += (tgt.mx - cur.mx) * LERP_VIEW;
      cur.my += (tgt.my - cur.my) * LERP_VIEW;
      cur.tx += (tgt.tx - cur.tx) * LERP_VIEW;
      cur.ty += (tgt.ty - cur.ty) * LERP_VIEW;
      cur.spot += (tgt.spot - cur.spot) * LERP_VIEW;

      cur.rx += (tgt.rx - cur.rx) * LERP_CARD;
      cur.ry += (tgt.ry - cur.ry) * LERP_CARD;
      cur.cmx += (tgt.cmx - cur.cmx) * LERP_CARD;
      cur.cmy += (tgt.cmy - cur.cmy) * LERP_CARD;
      cur.glow += (tgt.glow - cur.glow) * LERP_CARD;

      applyVars();

      const settled =
        Math.abs(tgt.mx - cur.mx) < 0.2 &&
        Math.abs(tgt.my - cur.my) < 0.2 &&
        Math.abs(tgt.tx - cur.tx) < EPS &&
        Math.abs(tgt.ty - cur.ty) < EPS &&
        Math.abs(tgt.spot - cur.spot) < EPS &&
        Math.abs(tgt.rx - cur.rx) < EPS &&
        Math.abs(tgt.ry - cur.ry) < EPS &&
        Math.abs(tgt.cmx - cur.cmx) < 0.08 &&
        Math.abs(tgt.cmy - cur.cmy) < 0.08 &&
        Math.abs(tgt.glow - cur.glow) < EPS;

      if (!settled) {
        rafId = window.requestAnimationFrame(tick);
      }
    };

    const startLoop = () => {
      if (rafId || isDisabled()) return;
      rafId = window.requestAnimationFrame(tick);
    };

    const onPointerMove = (e) => {
      if (!active || isDisabled()) return;
      if (e.pointerType && e.pointerType !== 'mouse' && e.pointerType !== 'pen') return;

      const vw = Math.max(window.innerWidth || 1, 1);
      const vh = Math.max(window.innerHeight || 1, 1);
      const x = e.clientX;
      const y = e.clientY;

      tgt.mx = x;
      tgt.my = y;
      tgt.tx = ((x / vw) - 0.5) * 2;
      tgt.ty = ((y / vh) - 0.5) * 2;
      tgt.spot = 1;

      const authModalEl = el('authModal');
      const modalOpen = authModalEl && authModalEl.classList.contains('open');
      if (modalOpen) {
        tgt.rx = 0;
        tgt.ry = 0;
        tgt.glow = 0;
        startLoop();
        return;
      }

      const rect = shellEl.getBoundingClientRect();
      const clampedX = Math.max(rect.left, Math.min(rect.right, x));
      const clampedY = Math.max(rect.top, Math.min(rect.bottom, y));
      const dist = Math.hypot(x - clampedX, y - clampedY);

      if (dist <= CARD_PROXIMITY_PX && rect.width > 0 && rect.height > 0) {
        const proximity = 1 - (dist / CARD_PROXIMITY_PX);
        const relX = (x - rect.left) / rect.width;
        const relY = (y - rect.top) / rect.height;
        const nx = Math.max(-1, Math.min(1, (relX - 0.5) * 2));
        const ny = Math.max(-1, Math.min(1, (relY - 0.5) * 2));

        tgt.ry = nx * MAX_TILT_DEG * proximity;
        tgt.rx = -ny * MAX_TILT_DEG * proximity;
        tgt.cmx = Math.max(-10, Math.min(110, relX * 100));
        tgt.cmy = Math.max(-10, Math.min(110, relY * 100));
        tgt.glow = Math.max(0.25, proximity);
      } else {
        tgt.rx = 0;
        tgt.ry = 0;
        tgt.glow = 0;
      }

      startLoop();
    };

    const onPointerLeave = (e) => {
      if (!e || !e.relatedTarget) {
        resetTargets();
      }
    };

    const syncEnabledState = () => {
      if (isDisabled()) {
        active = false;
        hardDisable();
      } else {
        active = true;
        root.classList.remove('ic-motion-off');
      }
    };

    syncEnabledState();
    window.addEventListener('pointermove', onPointerMove, { passive: true });
    document.addEventListener('pointerleave', onPointerLeave, { passive: true });
    window.addEventListener('blur', resetTargets);
    if (reduceMq) {
      if (typeof reduceMq.addEventListener === 'function') {
        reduceMq.addEventListener('change', syncEnabledState);
      } else if (typeof reduceMq.addListener === 'function') {
        reduceMq.addListener(syncEnabledState);
      }
    }
  }

  function applyIncomingCleanerResult() {
    if (!state.ctx.hasCleanerResult) return;
    if (state.ctx.incomingCode) {
      state.activeCodeFilter = state.ctx.incomingCode;
      el('courseCodeInput').value = state.ctx.incomingCode;
      updateCourseHintAndLink(state.ctx.incomingCode);
    }
    if (state.ctx.quizId) {
      el('quizIdInput').value = state.ctx.quizId;
      if (state.ctx.incomingCode) saveQuizCmidMapping(state.ctx.incomingCode, state.ctx.quizId);
    }
    try {
      window.history.replaceState(null, '', window.location.pathname + window.location.search);
    } catch (_e) {}
    syncQuizReportLink();
    showStatus('บันทึก Quiz ID ของวิชา ' + (state.ctx.incomingCode || '-') + ' (' + (state.ctx.quizId || '-') + ') ไว้เรียบร้อยแล้ว — สามารถเลือกรายการถัดไปได้ทันที', 'ok');
  }

  function applyMoodleLoggedNotice() {
    if (!state.ctx.moodleLoggedJustNow) return;
    const trainerLabel = state.ctx.moodleTrainer ? (' (' + state.ctx.moodleTrainer + ')') : '';
    showStatus('เข้าสู่ระบบ Moodle เรียบร้อยแล้ว' + trainerLabel + ' — กรอกรหัสวิชาและ EN พนักงาน แล้วกดไปหน้าลบข้อสอบได้เลย', 'ok');
    try {
      window.history.replaceState(null, '', window.location.pathname + window.location.search);
    } catch (_e) {}
  }

  function init() {
    applyTheme();
    if (window.location.protocol === 'https:' && MOODLE_BASE.indexOf('http://') === 0) {
      el('mixedContentNotice').style.display = 'flex';
    }
    const onlyNotFullCb = el('onlyNotFullCheck');
    if (onlyNotFullCb) {
      try {
        const savedPref = localStorage.getItem(K_ONLY_NOT_FULL);
        if (savedPref === '0') onlyNotFullCb.checked = false;
      } catch (_e) {}
    }
    hydrateFromLocalCache();
    renderHeaderContext();
    applyIncomingCleanerResult();
    applyMoodleLoggedNotice();
    renderHeaderContextChipsOnly();
    bindEvents();
    void loadCurrentUser();
  }

  init();
})();

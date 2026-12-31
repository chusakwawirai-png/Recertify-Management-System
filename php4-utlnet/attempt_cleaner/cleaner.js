(function () {
  'use strict';

  const MOODLE_BASE = 'http://th1srelearning/moodle';
  const MOODLE_REPORT_URL = MOODLE_BASE + '/mod/quiz/report.php';
  const MOODLE_LOGIN_URL = MOODLE_BASE + '/login/index.php';

  const K_THEME = 'utl_theme_v1';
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

  const DEFAULT_QUIZ_CMID_MAP = {
    AZCL1010: '77429'
  };

  let apiMode = 'php';
  let enLookupTimer = 0;
  let enLookupSeq = 0;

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
    rows: [],
    selectedKeys: new Set(),
    activeCodeFilter: '',
    search: '',
    currentUser: null,
    canEdit: false,
    dark: localStorage.getItem(K_THEME) === 'dark',
    sessionLogs: []
  };

  function showStatus(msg, tone) {
    const bar = el('statusBanner');
    const txt = el('statusBannerText');
    if (!bar || !txt) return;
    bar.className = 'notice-bar ' + (tone === 'ok' ? 'is-ok' : tone === 'err' ? 'is-err' : 'is-info');
    txt.textContent = msg;
    bar.style.display = 'flex';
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
    document.documentElement.classList.toggle('dark', state.dark);
    const btn = el('themeBtn');
    if (btn) btn.textContent = state.dark ? 'โหมดสว่าง' : 'โหมดมืด';
    try { localStorage.setItem(K_THEME, state.dark ? 'dark' : 'light'); } catch (_e) {}
  }

  function applyAuthUi() {
    document.body.classList.toggle('is-viewer', !state.canEdit);
    const authBtn = el('authBtn');
    const roleBadge = el('roleBadge');
    const viewerNotice = el('viewerNotice');
    if (state.currentUser) {
      if (authBtn) {
        authBtn.textContent = 'ออกจากระบบ (' + state.currentUser.username + ')';
        authBtn.className = 'hdr-btn auth-out';
      }
      if (roleBadge) {
        const roleLabel = state.currentUser.role === 'admin' ? 'Admin' : (state.currentUser.role === 'editor' ? 'Editor' : (state.currentUser.role === 'user' ? 'User' : 'Viewer'));
        roleBadge.textContent = roleLabel + ': ' + state.currentUser.username;
        roleBadge.className = 'badge ' + (state.canEdit ? 'ok' : 'warn');
      }
      if (viewerNotice) viewerNotice.style.display = state.canEdit ? 'none' : 'flex';
    } else {
      if (authBtn) {
        authBtn.textContent = 'เข้าสู่ระบบ CS2';
        authBtn.className = 'hdr-btn auth-in';
      }
      if (roleBadge) {
        roleBadge.textContent = 'ดูอย่างเดียว';
        roleBadge.className = 'badge warn';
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

  async function lookupCompanyEmpForInitials(forceOverrideInitials) {
    const en = String(state.ctx.en || '').trim().toUpperCase();
    const hintEl = el('empLookupHint');
    if (!en) {
      if (hintEl) hintEl.textContent = 'พิมพ์ EN ระบบจะค้นหาชื่อและดึงตัวอักษรชื่อ/นามสกุลให้อัตโนมัติ';
      return;
    }

    const seq = ++enLookupSeq;
    const applyFoundEmp = (emp, sourceLabel) => {
      state.companyEmp = emp;
      if (emp && emp.name && !looksLikeCourse(emp.name)) {
        state.ctx.user = String(emp.name).trim();
      }
      const detected = extractNameInitials(state.ctx.user || (emp && emp.name) || '');
      const tiFirstEl = el('tiFirstInput');
      const tiLastEl = el('tiLastInput');
      if (forceOverrideInitials || (tiFirstEl && !tiFirstEl.dataset.userEdited)) {
        if (tiFirstEl) { tiFirstEl.value = detected.first; delete tiFirstEl.dataset.userEdited; }
      }
      if (forceOverrideInitials || (tiLastEl && !tiLastEl.dataset.userEdited)) {
        if (tiLastEl) { tiLastEl.value = detected.last; delete tiLastEl.dataset.userEdited; }
      }
      if (hintEl) {
        const thai = emp && emp.thaiName ? (' (' + emp.thaiName + ')') : '';
        hintEl.textContent = '✓ พบพนักงาน: ' + (state.ctx.user || en) + thai + (detected.first || detected.last ? (' → ชื่อ ' + (detected.first || '-') + ' / สกุล ' + (detected.last || '-')) : '') + (sourceLabel ? ' [' + sourceLabel + ']' : '');
      }
      renderEmployeeStripOnly();
      syncQuizReportLink();
      renderTable();
    };

    // 1. Instant local cache check (utl_company_emp_cache_v1 + utl_cached_profiles_v1)
    const ceCache = loadJson(K_CE_CACHE, {});
    if (ceCache[en] && ceCache[en].data && ceCache[en].data.name) {
      applyFoundEmp(ceCache[en].data, 'แคช');
      return;
    }
    const profiles = loadJson(K_PROFILES, {});
    const profKey = Object.keys(profiles).find((u) => profiles[u] && String(profiles[u].en || '').trim().toUpperCase() === en);
    if (profKey && profiles[profKey].user && !looksLikeCourse(profiles[profKey].user)) {
      if (!state.ctx.uid) state.ctx.uid = profKey;
      applyFoundEmp({ en, name: profiles[profKey].user }, 'โปรไฟล์');
      return;
    }

    // 2. Live lookup via company_employees_api.php (when authenticated)
    if (!getAuthToken()) {
      if (forceOverrideInitials) {
        const tiFirstEl = el('tiFirstInput');
        const tiLastEl = el('tiLastInput');
        if (tiFirstEl) tiFirstEl.value = '';
        if (tiLastEl) tiLastEl.value = '';
      }
      if (hintEl) hintEl.textContent = 'ยังไม่ได้เข้าสู่ระบบ CS2 (ไม่สามารถค้นหาชื่ออัตโนมัติจาก EN ใหม่ได้ — กรุณากรอกชื่อ/สกุลเอง หรือเข้าสู่ระบบมุมขวาบน)';
      syncQuizReportLink();
      return;
    }

    if (hintEl) hintEl.textContent = 'กำลังค้นหาชื่อพนักงาน EN ' + en + '...';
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
        state.companyEmp = null;
        state.ctx.user = '';
        if (forceOverrideInitials) {
          const tiFirstEl = el('tiFirstInput');
          const tiLastEl = el('tiLastInput');
          if (tiFirstEl) tiFirstEl.value = '';
          if (tiLastEl) tiLastEl.value = '';
        }
        if (hintEl) hintEl.textContent = 'ไม่พบข้อมูล EN ' + en + ' ในระบบพนักงาน — สามารถพิมพ์ตัวอักษรชื่อ/นามสกุลเองในช่อง ③ ได้';
        renderEmployeeStripOnly();
        syncQuizReportLink();
        renderTable();
      }
    } catch (_e) {
      if (seq !== enLookupSeq) return;
      if (hintEl) hintEl.textContent = 'ไม่สามารถเชื่อมต่อค้นหา EN ' + en + ' ได้ — กรอกตัวอักษรชื่อ/นามสกุลเองในช่อง ③ ได้';
    }
  }

  function renderEmployeeStripOnly() {
    const backHref = buildBackExamHref();
    el('backExamBtn').setAttribute('href', backHref);
    el('backLogoLink').setAttribute('href', backHref);

    const loginBtn = el('openMoodleLoginBtn');
    if (loginBtn) {
      const lp = new URLSearchParams();
      lp.set('utl_cleaner_login', '1');
      lp.set('returnUrl', window.location.origin + window.location.pathname + window.location.search);
      loginBtn.setAttribute('href', MOODLE_LOGIN_URL + '#' + lp.toString());
      loginBtn.removeAttribute('target');
    }

    const displayName = (state.companyEmp && state.companyEmp.name) || state.ctx.user || 'ยังไม่ได้ระบุพนักงาน';
    el('empDisplayName').textContent = displayName;
    el('empEnLabel').textContent = state.ctx.en || '-';
    el('empUidLabel').textContent = state.ctx.uid || '-';

    const deptEl = el('empDeptLabel');
    if (state.companyEmp && (state.companyEmp.dept || state.companyEmp.position)) {
      deptEl.textContent = [state.companyEmp.dept, state.companyEmp.position].filter(Boolean).join(' · ');
      deptEl.style.display = '';
    } else {
      deptEl.style.display = 'none';
    }

    const avatarEl = el('empAvatar');
    const photoUrl = state.companyEmp ? safeHttpUrl(state.companyEmp.photoUrl || state.companyEmp.photo) : '';
    if (photoUrl) {
      avatarEl.innerHTML = '<img src="' + esc(photoUrl) + '" alt="รูปพนักงาน" referrerpolicy="no-referrer">';
    } else {
      avatarEl.textContent = (displayName && displayName !== 'ยังไม่ได้ระบุพนักงาน') ? displayName.charAt(0).toUpperCase() : 'U';
    }
  }

  function renderHeaderContext() {
    renderEmployeeStripOnly();
    const displayName = (state.companyEmp && state.companyEmp.name) || state.ctx.user || '';

    const certBadge = el('certifyBadge');
    if (state.ctx.certify || state.ctx.block) {
      certBadge.textContent = 'บล็อค: ' + (state.ctx.certify || state.ctx.block) + (state.ctx.codes.length ? ' (' + state.ctx.codes.length + ' วิชา)' : '');
      certBadge.style.display = 'inline-flex';
    } else {
      certBadge.style.display = 'none';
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
      el('empLookupHint').textContent = '✓ ' + displayName + (detected.first || detected.last ? (' → ชื่อ ' + (detected.first || '-') + ' / สกุล ' + (detected.last || '-')) : '');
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
    if (allCodes.length) {
      let html = '<button type="button" class="code-chip' + (!state.activeCodeFilter ? ' active' : '') + '" data-code="">ทั้งหมด (' + allCodes.length + ' วิชา)</button>';
      allCodes.forEach((c) => {
        const active = state.activeCodeFilter === c ? ' active' : '';
        const titleTip = state.titles[c] ? (' title="' + esc(state.titles[c]) + ' — คลิกเพื่อไปหน้าลบใน Moodle"') : '';
        html += '<button type="button" class="code-chip mono' + active + '" data-code="' + esc(c) + '"' + titleTip + '>⚡ ' + esc(c) + '</button>';
      });
      chipRow.innerHTML = html;
      chipRow.style.display = 'flex';
      if (toolbarRow) toolbarRow.style.display = 'flex';
      chipRow.querySelectorAll('.code-chip').forEach((btn) => {
        btn.addEventListener('click', () => {
          const code = normCode(btn.dataset.code || '');
          state.activeCodeFilter = code;
          el('courseCodeInput').value = code;
          updateCourseHintAndLink(code);
          renderHeaderContextChipsOnly();
          renderTable();
          syncQuizReportLink();
          const autoCheck = el('autoJumpOnChipCheck');
          if (code && autoCheck && autoCheck.checked) {
            triggerAutoGoMoodleDelete(code, '');
          }
        });
      });
    } else {
      chipRow.style.display = 'none';
      if (toolbarRow) toolbarRow.style.display = 'none';
    }
  }

  function renderHeaderContextChipsOnly() {
    el('codesChipRow').querySelectorAll('.code-chip').forEach((btn) => {
      const c = normCode(btn.dataset.code || '');
      btn.classList.toggle('active', c === state.activeCodeFilter);
    });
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
      autoBtn.textContent = '🗑️ ไปหน้าลบข้อสอบ' + (parts.length ? (' · ' + parts.join(' · ')) : '') + filterTag + ' ↗';
      autoBtn.setAttribute('href', autoUrl || MOODLE_LOGIN_URL);
    }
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

  function getFilteredRows() {
    const q = state.search.trim().toLowerCase();
    return state.rows.filter((r) => {
      if (state.activeCodeFilter && normCode(r.code) !== state.activeCodeFilter) return false;
      if (q) {
        const hay = (r.code + ' ' + r.title + ' ' + r.quiz + ' ' + r.attemptId + ' ' + r.date).toLowerCase();
        if (hay.indexOf(q) === -1) return false;
      }
      return true;
    });
  }

  function updateSelectedSummary() {
    const count = state.selectedKeys.size;
    el('selectedCountLabel').textContent = String(count);
    const btn = el('openDeleteConfirmBtn');
    if (btn) btn.disabled = count === 0;
  }

  function renderTable() {
    const filtered = getFilteredRows();
    el('tableCountBadge').textContent = filtered.length + ' รายการ';
    const tbody = el('attemptsTbody');
    if (!filtered.length) {
      tbody.innerHTML = '<tr><td colspan="8" class="empty-cell">ไม่พบประวัติการสอบในแคชสำหรับเงื่อนไขนี้ — คุณสามารถคลิกชื่อวิชาด้านบนเพื่อเปิดหน้าลบใน Moodle อัตโนมัติ หรือเพิ่ม Attempt ID เองได้</td></tr>';
      el('masterCheckbox').checked = false;
      updateSelectedSummary();
      return;
    }

    tbody.innerHTML = filtered.map((r) => {
      const checked = state.selectedKeys.has(r.key);
      const statusBadge = r.status === 'passed'
        ? '<span class="badge ok">สอบผ่านแล้ว</span>'
        : (r.status === 'failed'
          ? '<span class="badge fail">ไม่ผ่าน</span>'
          : '<span class="badge">' + (r.source === 'manual' ? 'เพิ่มเอง' : 'ไม่ระบุ') + '</span>');
      const rowCode = (r.code && r.code !== '-') ? r.code : '';
      const rowAutoUrl = rowCode ? buildMoodleAutoDeleteUrl(rowCode, '') : '';

      return '<tr class="' + (checked ? 'is-selected' : '') + '" data-row-key="' + esc(r.key) + '">' +
        '<td><input type="checkbox" class="row-check" data-key="' + esc(r.key) + '"' + (checked ? ' checked' : '') + '></td>' +
        '<td><div class="mono" style="font-weight:700;">' + esc(r.code) + '</div>' +
          (r.title ? '<div style="font-size:11.5px;color:var(--muted);">' + esc(r.title) + '</div>' : '') +
        '</td>' +
        '<td>' + esc(r.quiz) + '</td>' +
        '<td><input type="text" class="attempt-id-input" data-key="' + esc(r.key) + '" value="' + esc(r.attemptId) + '" placeholder="เลข attemptid"></td>' +
        '<td style="white-space:nowrap;">' + esc(r.date) + '</td>' +
        '<td class="mono" style="white-space:nowrap;">' + esc(r.grade) + '</td>' +
        '<td>' + statusBadge + '</td>' +
        '<td>' + (rowAutoUrl
          ? ('<a class="btn danger sm row-auto-go" href="' + esc(rowAutoUrl) + '" target="utl_moodle_window" rel="noopener">⚡ ไปหน้าลบ ↗</a>')
          : '<span style="color:var(--muted);">-</span>') +
        '</td>' +
      '</tr>';
    }).join('');

    tbody.querySelectorAll('.row-check').forEach((cb) => {
      cb.addEventListener('change', () => {
        const key = cb.dataset.key;
        if (cb.checked) state.selectedKeys.add(key);
        else state.selectedKeys.delete(key);
        const tr = cb.closest('tr');
        if (tr) tr.classList.toggle('is-selected', cb.checked);
        syncMasterCheckbox(filtered);
        updateSelectedSummary();
      });
    });

    tbody.querySelectorAll('.attempt-id-input').forEach((inp) => {
      inp.addEventListener('input', () => {
        const clean = inp.value.replace(/[^\d]/g, '').slice(0, 12);
        if (inp.value !== clean) inp.value = clean;
        const row = state.rows.find((x) => x.key === inp.dataset.key);
        if (row) row.attemptId = clean;
      });
    });

    syncMasterCheckbox(filtered);
    updateSelectedSummary();
  }

  function syncMasterCheckbox(filtered) {
    const mc = el('masterCheckbox');
    if (!mc) return;
    mc.checked = filtered.length > 0 && filtered.every((r) => state.selectedKeys.has(r.key));
  }

  function addManualAttemptIds(rawText) {
    const ids = Array.from(new Set(
      String(rawText || '').split(/[\s,;]+/).map((x) => x.trim()).filter((x) => /^\d{1,12}$/.test(x))
    ));
    if (!ids.length) {
      showStatus('ไม่พบเลข Attempt ID ที่ถูกต้อง (ต้องเป็นตัวเลขเท่านั้น)', 'err');
      return 0;
    }
    const activeCode = normCode(el('courseCodeInput').value) || state.activeCodeFilter || '-';
    let added = 0;
    ids.forEach((aid) => {
      const exists = state.rows.find((r) => r.attemptId === aid);
      if (exists) {
        state.selectedKeys.add(exists.key);
        return;
      }
      const key = 'manual_' + aid + '_' + Date.now() + '_' + added;
      state.rows.unshift({
        key,
        code: activeCode,
        title: (activeCode !== '-' && state.titles[activeCode]) ? String(state.titles[activeCode]) : '',
        quiz: 'Attempt #' + aid,
        attemptId: aid,
        date: 'จาก Moodle Report',
        grade: '-',
        status: 'unknown',
        source: 'manual'
      });
      state.selectedKeys.add(key);
      added++;
    });
    renderTable();
    return added;
  }

  function parseMoodleReportHtml(rawHtml) {
    const html = String(rawHtml || '').trim();
    if (!html) {
      showStatus('กรุณาวาง HTML จากหน้า Moodle report.php ก่อน', 'err');
      return;
    }
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');

    const sessInput = doc.querySelector('input[name="sesskey"]');
    let foundSesskey = sessInput ? String(sessInput.getAttribute('value') || '').trim() : '';
    if (!foundSesskey) {
      const sm = html.match(/sesskey["'=:\s]+([A-Za-z0-9]{6,32})/i);
      if (sm) foundSesskey = sm[1];
    }
    if (foundSesskey) el('sesskeyInput').value = foundSesskey;

    const idInput = doc.querySelector('input[name="id"]');
    const foundCmid = idInput ? extractQuizId(idInput.getAttribute('value') || '') : extractQuizId(html);
    if (foundCmid && !el('quizIdInput').value.trim()) {
      el('quizIdInput').value = foundCmid;
      syncQuizReportLink();
    }

    const foundIds = [];
    doc.querySelectorAll('input[name="attemptid[]"]').forEach((inp) => {
      const v = String(inp.getAttribute('value') || '').trim();
      if (/^\d{1,12}$/.test(v) && foundIds.indexOf(v) === -1) foundIds.push(v);
    });
    if (!foundIds.length) {
      const re = /attemptid(?:\[\])?["'\s=]+(?:value=["']?)?(\d{1,12})/gi;
      let m;
      while ((m = re.exec(html)) !== null) {
        if (foundIds.indexOf(m[1]) === -1) foundIds.push(m[1]);
      }
    }

    let added = 0;
    if (foundIds.length) added = addManualAttemptIds(foundIds.join(','));
    const parts = [];
    if (foundSesskey) parts.push('พบ sesskey');
    if (foundCmid) parts.push('พบ Quiz ID ' + foundCmid);
    if (foundIds.length) parts.push('ดึง Attempt ID ได้ ' + foundIds.length + ' รายการ (เพิ่มใหม่ ' + added + ')');
    if (parts.length) {
      showStatus(parts.join(' · '), 'ok');
    } else {
      showStatus('ไม่พบ sesskey หรือ attemptid[] ในข้อความที่วาง', 'err');
    }
  }

  function submitMoodleDeleteForm(quizId, sesskey, attemptIds) {
    // Strict allowlist: always post only to hardcoded Moodle report.php over a new tab
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = MOODLE_REPORT_URL;
    form.target = 'utl_moodle_window';
    form.style.display = 'none';

    const addField = (name, val) => {
      const inp = document.createElement('input');
      inp.type = 'hidden';
      inp.name = name;
      inp.value = String(val);
      form.appendChild(inp);
    };

    const ini = getReportInitials();
    addField('id', quizId);
    addField('mode', 'overview');
    addField('attempts', 'enrolled_with');
    addField('onlygraded', '0');
    addField('onlyregraded', '0');
    addField('tifirst', ini.first);
    addField('tilast', ini.last);
    addField('sesskey', sesskey);
    addField('delete', '1');
    attemptIds.forEach((aid) => addField('attemptid[]', aid));

    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
  }

  async function saveCleanLog(mode, attemptIds) {
    if (!state.canEdit || !getAuthToken()) {
      showStatus('กรุณาเข้าสู่ระบบ Certification System 2.0 ก่อนบันทึก Log', 'err');
      openAuthModal();
      return false;
    }
    const en = String(el('empEnInput').value || state.ctx.en || '').trim().toUpperCase();
    const quizId = extractQuizId(el('quizIdInput').value);
    const courseCode = normCode(el('courseCodeInput').value) || state.activeCodeFilter;
    const note = String(el('deleteNoteInput').value || '').trim();

    try {
      const res = await apiCall('exam_attempt_clean_log', {
        method: 'POST',
        body: {
          en,
          uid: state.ctx.uid,
          user: state.ctx.user,
          certify: state.ctx.certify || state.ctx.block,
          courseCode,
          quizId,
          attemptIds,
          mode,
          note
        }
      });
      state.sessionLogs.unshift({
        time: new Date().toLocaleTimeString('th-TH'),
        en: en || '-',
        courseCode: courseCode || '-',
        quizId: quizId || '-',
        count: attemptIds.length,
        attemptIds: attemptIds.join(', '),
        mode,
        by: (state.currentUser && state.currentUser.username) || '-'
      });
      renderSessionLogs();
      showStatus('บันทึก Log การลบข้อสอบไปยัง Certification System 2.0 เรียบร้อยแล้ว', 'ok');
      return !!res;
    } catch (err) {
      showStatus('บันทึก Log ไม่สำเร็จ: ' + (err && err.message ? err.message : 'เกิดข้อผิดพลาด'), 'err');
      return false;
    }
  }

  function renderSessionLogs() {
    const box = el('sessionLogList');
    if (!state.sessionLogs.length) {
      box.innerHTML = '<div class="field-hint">ยังไม่มีการบันทึก Log ในเซสชันนี้</div>';
      return;
    }
    box.innerHTML = state.sessionLogs.map((l) => {
      return '<div class="log-item">' +
        '<div><strong class="mono">' + esc(l.time) + '</strong> · EN <b class="mono">' + esc(l.en) + '</b> · วิชา <b class="mono">' + esc(l.courseCode) + '</b> · Quiz ID <b class="mono">' + esc(l.quizId) + '</b> · จำนวน <b>' + esc(l.count) + '</b> รายการ' +
        (l.attemptIds ? ' (<span class="mono">' + esc(l.attemptIds) + '</span>)' : '') +
        '</div>' +
        '<span class="badge ok">บันทึกแล้ว · ' + esc(l.by) + '</span>' +
      '</div>';
    }).join('');
  }

  function openConfirmModal() {
    if (!state.canEdit) {
      showStatus('บัญชีปัจจุบันอยู่ในโหมดดูอย่างเดียว ไม่สามารถส่งคำสั่งลบได้', 'err');
      return;
    }
    const quizId = extractQuizId(el('quizIdInput').value);
    const sesskey = String(el('sesskeyInput').value || '').trim();
    const selectedRows = state.rows.filter((r) => state.selectedKeys.has(r.key));
    const attemptIds = Array.from(new Set(
      selectedRows.map((r) => String(r.attemptId || '').trim()).filter((x) => /^\d{1,12}$/.test(x))
    ));

    if (!quizId) {
      showStatus('กรุณากรอก Quiz Module ID (ตัวเลข cmid จากหน้า report.php?id=...) ก่อนลบ', 'err');
      el('quizIdInput').focus();
      return;
    }
    if (!sesskey) {
      showStatus('กรุณากรอก Moodle sesskey จากแท็บที่ล็อกอินไว้แล้วก่อนส่งคำสั่งลบ', 'err');
      el('sesskeyInput').focus();
      return;
    }
    if (!attemptIds.length) {
      showStatus('กรุณาระบุเลข Moodle Attempt ID ในแถวที่เลือกอย่างน้อย 1 รายการ', 'err');
      return;
    }

    el('quizIdInput').value = quizId;
    const en = String(el('empEnInput').value || state.ctx.en || '-').trim().toUpperCase();
    el('confirmSummaryBox').innerHTML =
      '<div><b>พนักงาน (EN):</b> <span class="mono">' + esc(en) + '</span></div>' +
      '<div><b>Quiz Module ID:</b> <span class="mono">' + esc(quizId) + '</span></div>' +
      '<div><b>จำนวนที่จะส่งลบ:</b> ' + esc(attemptIds.length) + ' รายการ</div>' +
      '<div><b>Attempt IDs:</b> <span class="mono">' + esc(attemptIds.join(', ')) + '</span></div>';

    el('confirmModal').dataset.quizId = quizId;
    el('confirmModal').dataset.sesskey = sesskey;
    el('confirmModal').dataset.attemptIds = attemptIds.join(',');
    el('confirmModal').classList.add('open');
  }

  function closeConfirmModal() {
    el('confirmModal').classList.remove('open');
  }

  function openAuthModal() {
    el('authErrText').style.display = 'none';
    el('authModal').classList.add('open');
    el('authUserInput').focus();
  }
  function closeAuthModal() {
    el('authModal').classList.remove('open');
  }

  function bindEvents() {
    el('statusBannerClose').addEventListener('click', () => {
      el('statusBanner').style.display = 'none';
    });

    el('themeBtn').addEventListener('click', () => {
      state.dark = !state.dark;
      applyTheme();
    });

    el('authBtn').addEventListener('click', async () => {
      if (state.currentUser) {
        try { await apiCall('logout', { method: 'POST', body: {} }); } catch (_e) {}
        saveAuthToken('');
        state.currentUser = null;
        state.canEdit = false;
        applyAuthUi();
        showStatus('ออกจากระบบ Certification System 2.0 แล้ว', 'info');
      } else {
        openAuthModal();
      }
    });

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
          showStatus('เข้าสู่ระบบ Certification System 2.0 เรียบร้อยแล้ว', 'ok');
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
      renderTable();
    });
    el('courseCodeInput').addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        triggerAutoGoMoodleDelete();
      }
    });

    const autoGoBtn = el('autoGoMoodleDeleteBtn');
    if (autoGoBtn) {
      autoGoBtn.addEventListener('click', (e) => {
        const code = normCode(el('courseCodeInput').value || state.activeCodeFilter);
        const quizId = extractQuizId(el('quizIdInput').value);
        if (!code && !quizId) {
          e.preventDefault();
          showStatus('กรุณากรอกรหัสวิชา (หรือคลิกชิปด้านบน) ก่อนไปหน้าลบข้อสอบ', 'err');
          el('courseCodeInput').focus();
          return;
        }
        syncQuizReportLink();
        showStatus('กำลังเปิดหน้าลบข้อสอบใน Moodle (พร้อมกรองชื่อ/สกุลและติ๊กเลือกข้อสอบอัตโนมัติ)...', 'ok');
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
        renderTable();
      });
    }
    if (tiLastEl) {
      tiLastEl.addEventListener('input', () => {
        tiLastEl.dataset.userEdited = '1';
        tiLastEl.value = sanitizeInitial(tiLastEl.value);
        syncQuizReportLink();
        renderTable();
      });
    }
    const clearInitialsBtn = el('clearInitialsBtn');
    if (clearInitialsBtn) {
      clearInitialsBtn.addEventListener('click', () => {
        if (tiFirstEl) { tiFirstEl.value = ''; tiFirstEl.dataset.userEdited = '1'; }
        if (tiLastEl) { tiLastEl.value = ''; tiLastEl.dataset.userEdited = '1'; }
        syncQuizReportLink();
        renderTable();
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
      renderTable();
      if (enLookupTimer) window.clearTimeout(enLookupTimer);
      if (nextEn.length >= 4) {
        enLookupTimer = window.setTimeout(() => {
          void lookupCompanyEmpForInitials(true);
        }, 220);
      } else {
        if (tiFirstEl) tiFirstEl.value = '';
        if (tiLastEl) tiLastEl.value = '';
        if (el('empLookupHint')) el('empLookupHint').textContent = 'พิมพ์ EN อย่างน้อย 4 ตัวอักษรเพื่อค้นหาชื่อและตัวอักษรชื่อ/นามสกุลอัตโนมัติ';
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
          }
        });
      }
    });

    el('openQuizReportBtn').addEventListener('click', (e) => {
      const quizId = extractQuizId(el('quizIdInput').value);
      if (!quizId) {
        e.preventDefault();
        showStatus('กรุณากรอก Quiz Module ID (เช่น 12345) ก่อนเปิดหน้า Quiz Report', 'err');
        el('quizIdInput').focus();
        return;
      }
      el('quizIdInput').value = quizId;
      syncQuizReportLink();
    });

    el('addManualAttemptsBtn').addEventListener('click', () => {
      const added = addManualAttemptIds(el('manualAttemptInput').value);
      if (added > 0) {
        el('manualAttemptInput').value = '';
        showStatus('เพิ่ม Attempt ID ใหม่ลงตารางแล้ว ' + added + ' รายการ', 'ok');
      }
    });

    el('parseReportHtmlBtn').addEventListener('click', () => {
      parseMoodleReportHtml(el('pasteReportHtmlInput').value);
    });

    el('tableSearchInput').addEventListener('input', () => {
      state.search = el('tableSearchInput').value;
      renderTable();
    });

    el('masterCheckbox').addEventListener('change', () => {
      const filtered = getFilteredRows();
      if (el('masterCheckbox').checked) {
        filtered.forEach((r) => state.selectedKeys.add(r.key));
      } else {
        filtered.forEach((r) => state.selectedKeys.delete(r.key));
      }
      renderTable();
    });

    el('selectAllFilteredBtn').addEventListener('click', () => {
      getFilteredRows().forEach((r) => state.selectedKeys.add(r.key));
      renderTable();
    });

    el('clearSelectionBtn').addEventListener('click', () => {
      state.selectedKeys.clear();
      renderTable();
    });

    el('openDeleteConfirmBtn').addEventListener('click', openConfirmModal);
    el('confirmCloseBtn').addEventListener('click', closeConfirmModal);
    el('confirmCancelBtn').addEventListener('click', closeConfirmModal);

    el('confirmExecuteBtn').addEventListener('click', async () => {
      const modal = el('confirmModal');
      const quizId = modal.dataset.quizId || '';
      const sesskey = modal.dataset.sesskey || '';
      const attemptIds = (modal.dataset.attemptIds || '').split(',').filter((x) => /^\d{1,12}$/.test(x));
      if (!quizId || !sesskey || !attemptIds.length) {
        closeConfirmModal();
        return;
      }
      submitMoodleDeleteForm(quizId, sesskey, attemptIds);
      closeConfirmModal();
      showStatus('ส่งฟอร์มลบข้อสอบ (' + attemptIds.length + ' รายการ) ไปที่แท็บ Moodle แล้ว กรุณาตรวจสอบผลในแท็บ Moodle', 'ok');
      if (el('autoSaveLogCheck').checked) {
        await saveCleanLog('moodle_form_submit', attemptIds);
      }
    });

    el('saveLogOnlyBtn').addEventListener('click', async () => {
      const selectedRows = state.rows.filter((r) => state.selectedKeys.has(r.key));
      const attemptIds = Array.from(new Set(
        selectedRows.map((r) => String(r.attemptId || '').trim() || (r.code + ':' + r.date)).filter(Boolean)
      ));
      await saveCleanLog('manual_log', attemptIds);
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeConfirmModal();
        closeAuthModal();
      }
    });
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
    if (state.ctx.incomingSesskey) {
      el('sesskeyInput').value = state.ctx.incomingSesskey;
    }
    let importedCount = 0;
    if (state.ctx.incomingAttemptsRaw) {
      try {
        const arr = JSON.parse(state.ctx.incomingAttemptsRaw);
        if (Array.isArray(arr)) {
          arr.forEach((it, idx) => {
            const aid = String((it && it.attemptId) || '').trim();
            if (!/^\d{1,12}$/.test(aid)) return;
            const code = normCode((it && it.code) || state.ctx.incomingCode || '-');
            const existing = state.rows.find((r) => r.attemptId === aid);
            if (existing) {
              state.selectedKeys.add(existing.key);
              importedCount++;
              return;
            }
            const key = 'moodle_' + aid + '_' + idx;
            state.rows.unshift({
              key,
              code: code || '-',
              title: (code && state.titles[code]) ? String(state.titles[code]) : '',
              quiz: 'Attempt #' + aid,
              attemptId: aid,
              date: String((it && it.date) || '').trim() || 'จาก Moodle Report',
              grade: String((it && it.grade) || '').trim() || '-',
              status: 'unknown',
              source: 'moodle'
            });
            state.selectedKeys.add(key);
            importedCount++;
          });
        }
      } catch (_e) {}
    }
    // Strip sensitive sesskey from address bar hash immediately after hydrating memory
    try {
      window.history.replaceState(null, '', window.location.pathname + window.location.search);
    } catch (_e) {}
    syncQuizReportLink();
    showStatus('รับข้อมูลจาก Moodle อัตโนมัติแล้ว (Quiz ID: ' + (state.ctx.quizId || '-') + (state.ctx.incomingSesskey ? ' · ได้ sesskey แล้ว' : '') + ' · ' + importedCount + ' รายการ)', 'ok');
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
    hydrateFromLocalCache();
    renderHeaderContext();
    applyIncomingCleanerResult();
    applyMoodleLoggedNotice();
    renderHeaderContextChipsOnly();
    renderTable();
    renderSessionLogs();
    bindEvents();
    void loadCurrentUser();
  }

  init();
})();

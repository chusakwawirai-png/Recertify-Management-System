// ==UserScript==
// @name         UTL Moodle Login -> Exam Dashboard Redirect
// @namespace    http://utlnet/
// @version      1.0.0
// @description  เมื่อเปิดหน้า Moodle Login จากปุ่ม Exam ใน Certification System 2.0 หลัง Login เสร็จจะเปลี่ยนไปหน้า UTL e-Learning (exam.php) ให้อัตโนมัติ
// @match        http://th1srelearning/moodle/*
// @run-at       document-idle
// @grant        none
// ==/UserScript==

(function () {
  'use strict';

  const EXAM_DASHBOARD_URL =
    'http://utlnet/tpm/master_file/Tech-Triner-Portal/Recertify-Management-System-main2/Recertify-Management-System-main/php4-utlnet/exam.php';

  const FLAG_KEY = 'utl_exam_redirect_pending';
  const HINT_EN_KEY = 'utl_exam_hint_en';
  const HINT_USER_KEY = 'utl_exam_hint_user';

  const path = location.pathname || '';
  const isLoginPage = /\/login\/index\.php$/i.test(path);

  function parseHashParams() {
    const raw = (location.hash || '').replace(/^#/, '');
    return new URLSearchParams(raw);
  }

  function getLoggedInUserInfo() {
    // ตรวจสอบว่าไม่ใช่หน้า Guest (ยังไม่ได้ล็อกอิน)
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

    let user = '';
    const nameEl = document.querySelector('.usertext, .usermenu .logininfo, [data-region="user-menu"] .usertext');
    if (nameEl) {
      user = (nameEl.textContent || '').replace(/\s+/g, ' ').trim();
    }

    // ต้องยืนยันว่าล็อกอินแล้วจริง (มีลิงก์ logout หรือ uid > 1)
    if (!logoutLink && (!uid || uid === '1')) return null;
    return { uid, user };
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

  // หลัง Login เสร็จ (อยู่หน้าใดๆ ของ Moodle ที่ไม่ใช่หน้า login)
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

  // หากมี Tampermonkey ตัวหลักที่ดึงผลสอบครบทุกวิชา สามารถเรียกฟังก์ชัน/คลิกปุ่มนั้นตรงนี้แทนได้
  const params = new URLSearchParams();
  if (info.uid) params.set('uid', info.uid);
  if (hintEn) params.set('en', hintEn);
  if (info.user || hintUser) params.set('user', info.user || hintUser);

  const dest = EXAM_DASHBOARD_URL + (params.toString() ? '?' + params.toString() : '');
  location.replace(dest);
})();

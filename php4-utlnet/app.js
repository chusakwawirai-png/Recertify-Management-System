(() => {
  // ../../tmp/php4_client.ts
  var DEFAULT_AVATAR_SM = "data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNFNUU3RUIiLz4KPHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4PSI4IiB5PSI4Ij4KPHBhdGggZD0iTTEyIDEyQzE0LjIwOTEgMTIgMTYgMTAuMjA5MSAxNiA4QzE2IDUuNzkwODYgMTQuMjA5MSA0IDEyIDRDOS43OTA4NiA0IDggNS43OTA4NiA4IDhDOCAxMC4yMDkxIDkuNzkwODYgMTIgMTIgMTJaIiBmaWxsPSIjOUI5QkEwIi8+CjxwYXRoIGQ9Ik0xMiAxNEM5LjMzIDEzLjk5IDcuMDEgMTUuNzQgNiAxOC4yNFYyMEgxOFYxOC4yNEMxNi45OSAxNS43NCAxNC42NyAxMy45OSAxMiAxNFoiIGZpbGw9IiM5QjlCQTAiLz4KPC9zdmc+Cjwvc3ZnPgo=";
  var DEFAULT_AVATAR_LG = "data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjRjNGNEY2Ii8+Cjxzdmcgd2lkdGg9IjgwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjQgMjQiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeD0iNjAiIHk9IjYwIj4KPHBhdGggZD0iTTEyIDEyQzE0LjIwOTEgMTIgMTYgMTAuMjA5MSAxNiA4QzE2IDUuNzkwODYgMTQuMjA5MSA0IDEyIDRDOS43OTA4NiA0IDggNS43OTA4NiA4IDhDOCAxMC4yMDkxIDkuNzkwODYgMTIgMTIgMTJaIiBmaWxsPSIjOUI5QkEwIi8+CjxwYXRoIGQ9Ik0xMiAxNEM5LjMzIDEzLjk5IDcuMDEgMTUuNzQgNiAxOC4yNFYyMEgxOFYxOC4yNEMxNi45OSAxNS43NCAxNC42NyAxMy45OSAxMiAxNFoiIGZpbGw9IiM5QjlCQTAiLz4KPC9zdmc+Cjwvc3ZnPgo=";
  var DEFAULT_LISTS = {
    groups: ["Production", "Quality", "Maintenance", "Engineering", "Safety"],
    positions: ["TECH", "TCO"],
    lines: ["Line 1", "Line 2", "Line 3", "Line 4", "Line 5"],
    sites: ["Main Plant", "Warehouse", "Office"],
    recertifyTypes: ["YEAR", "AUTO", "SECURE"],
    supervisors: []
  };
  var authToken = null;
  var eventStreamAbort = null;
  var reconnectTimer = null;
  var currentUser = null;
  var currentUserRole = null;
  var employees = {};
  var lists = { ...DEFAULT_LISTS };
  var logs = {};
  var users = {};
  var editingEmployee = null;
  var editingUser = null;
  var existingEmployeeData = null;
  var siteAlertData = {};
  var siteAlertUrgencyFilter = "all";
  var lastSiteAlertsList = [];
  var userLookupTimer = null;
  var userLookupSeq = 0;
  var employeesPage = 1;
  var expirePage = 1;
  var logsPage = 1;
  var itemsPerPage = 20;
  var expireItemsPerPage = 45;
  function escapeHtml(value) {
    return String(value != null ? value : "").replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#39;");
  }
  function sanitizeImageUrl(url, fallback = DEFAULT_AVATAR_SM) {
    if (typeof url !== "string") return fallback;
    const trimmed = url.trim();
    if (!trimmed) return fallback;
    if (trimmed.startsWith("data:image/svg+xml;base64,")) return trimmed;
    if (/^data:image\/(png|jpeg|jpg|gif|webp);base64,/i.test(trimmed)) return trimmed;
    try {
      const parsed = new URL(trimmed);
      if (parsed.protocol === "http:" || parsed.protocol === "https:") {
        return parsed.toString();
      }
      return fallback;
    } catch (e) {
      return fallback;
    }
  }
  function el(id) {
    return document.getElementById(id);
  }
  function optEl(id) {
    return document.getElementById(id);
  }
  var lastKnownVersion = 0;
  function mapPhp4Request(url, options) {
    const method = String(options.method || "GET").toUpperCase();
    let bodyObj = null;
    if (typeof options.body === "string" && options.body.length > 0) {
      try {
        bodyObj = JSON.parse(options.body);
      } catch (e) {
        bodyObj = null;
      }
    }
    const postWith = (action, extra = {}) => ({
      url: "api.php?action=" + action,
      options: { ...options, method: "POST", body: JSON.stringify({ ...bodyObj || {}, ...extra }) }
    });
    if (url === "/api/auth/status") return { url: "api.php?action=auth_status", options: { ...options, method: "GET" } };
    if (url === "/api/auth/me") return { url: "api.php?action=me", options: { ...options, method: "GET" } };
    if (url === "/api/auth/setup") return postWith("setup");
    if (url === "/api/auth/login") return postWith("login");
    if (url === "/api/auth/logout") return postWith("logout");
    if (url === "/api/auth/theme") return postWith("save_theme");
    if (url === "/api/data") return { url: "api.php?action=data", options: { ...options, method: "GET" } };
    if (url === "/api/refresh-log") return postWith("refresh_log");
    if (url === "/api/logs/delete-by-month") return postWith("logs_delete_month");
    if (url === "/api/employees" && method === "POST") return postWith("employee_add");
    if (url === "/api/users" && method === "POST") return postWith("user_add");
    if (url === "/api/users/bulk-role" && method === "POST") return postWith("user_bulk_role");
    if (url === "/api/logo/upload" && method === "POST") return postWith("logo_upload");
    if (url === "/api/logo/reset" && method === "POST") return postWith("logo_reset");
    if (url === "/api/site-titles" && method === "GET") return { url: "api.php?action=site_titles_get", options: { ...options, method: "GET" } };
    if (url === "/api/site-titles/save" && method === "POST") return postWith("site_titles_save");
    if (url === "/api/site-titles/reset" && method === "POST") return postWith("site_titles_reset");
    if (url === "/api/settings/menu-permissions" && method === "POST") return postWith("menu_permissions_save");
    if (url === "/api/expire/download-moodle-bat" && method === "GET") return { url: "api.php?action=download_moodle_bat", options: { ...options, method: "GET" } };
    if (url === "/api/employees/pending-expire" && method === "GET") return { url: "api.php?action=exam_passed_pending", options: { ...options, method: "GET" } };
    let m = url.match(/^\/api\/employees\/([^/]+)\/delete$/);
    if (m) return postWith("employee_delete", { id: decodeURIComponent(m[1]) });
    m = url.match(/^\/api\/employees\/([^/]+)\/hide$/);
    if (m) return postWith("employee_hide", { id: decodeURIComponent(m[1]) });
    m = url.match(/^\/api\/employees\/([^/]+)\/restore$/);
    if (m) return postWith("employee_restore", { id: decodeURIComponent(m[1]) });
    m = url.match(/^\/api\/employees\/([^/]+)$/);
    if (m && method === "PUT") return postWith("employee_edit", { id: decodeURIComponent(m[1]) });
    if (m && method === "DELETE") return postWith("employee_perm_delete", { id: decodeURIComponent(m[1]) });
    m = url.match(/^\/api\/users\/([^/]+)$/);
    if (m && method === "PUT") return postWith("user_edit", { username: decodeURIComponent(m[1]) });
    if (m && method === "DELETE") return postWith("user_delete", { username: decodeURIComponent(m[1]) });
    if (url === "/api/company-employees" || url.indexOf("/api/company-employees?") === 0) {
      const qs = url.indexOf("?") >= 0 ? url.slice(url.indexOf("?") + 1) : "";
      return {
        url: "company_employees_api.php?action=list" + (qs ? "&" + qs : ""),
        options: { ...options, method: "GET" }
      };
    }
    if (url === "/api/company-employees/export" || url.indexOf("/api/company-employees/export?") === 0) {
      const qs = url.indexOf("?") >= 0 ? url.slice(url.indexOf("?") + 1) : "";
      return {
        url: "company_employees_api.php?action=export_csv" + (qs ? "&" + qs : ""),
        options: { ...options, method: "GET" }
      };
    }
    if (url === "/api/company-employees/resigned" || url.indexOf("/api/company-employees/resigned?") === 0) {
      const qs = url.indexOf("?") >= 0 ? url.slice(url.indexOf("?") + 1) : "";
      return {
        url: "company_employees_api.php?action=resigned_list" + (qs ? "&" + qs : ""),
        options: { ...options, method: "GET" }
      };
    }
    if (url === "/api/company-employees/resigned/delete" && method === "POST") {
      return {
        url: "company_employees_api.php?action=resigned_delete",
        options: { ...options, method: "POST" }
      };
    }
    if (url === "/api/company-employees/lookup" || url.indexOf("/api/company-employees/lookup?") === 0) {
      const qs = url.indexOf("?") >= 0 ? url.slice(url.indexOf("?") + 1) : "";
      return {
        url: "company_employees_api.php?action=lookup" + (qs ? "&" + qs : ""),
        options: { ...options, method: "GET" }
      };
    }
    if (url === "/api/company-employees/positions" || url.indexOf("/api/company-employees/positions?") === 0) {
      return {
        url: "company_employees_api.php?action=positions",
        options: { ...options, method: "POST" }
      };
    }
    if (url === "/api/company-employees/subordinates" || url.indexOf("/api/company-employees/subordinates?") === 0) {
      const qs = url.indexOf("?") >= 0 ? url.slice(url.indexOf("?") + 1) : "";
      return {
        url: "company_employees_api.php?action=subordinates" + (qs ? "&" + qs : ""),
        options: { ...options, method: "GET" }
      };
    }
    return { url, options };
  }
  async function apiRequest(rawUrl, rawOptions = {}) {
    const mapped = mapPhp4Request(rawUrl, rawOptions);
    const url = mapped.url;
    const options = mapped.options;
    const headers = new Headers(options.headers);
    if (options.body && !headers.has("Content-Type")) {
      headers.set("Content-Type", "application/json");
    }
    if (authToken) {
      headers.set("Authorization", `Bearer ${authToken}`);
      headers.set("X-Auth-Token", authToken);
    }
    const response = await fetch(url, { ...options, headers });
    const text = await response.text();
    let data = {};
    let parseFailed = false;
    if (text) {
      try {
        data = JSON.parse(text);
      } catch (e) {
        parseFailed = true;
        data = {};
      }
    }
    if (!response.ok) {
      const message = typeof data.error === "string" ? data.error : `Request failed (${response.status})`;
      if (response.status === 401 && authToken) {
        if (data && data.code === "NY_2027_RELOGIN_REQUIRED") {
          NY2027Guard.syncServerState(data.ny2027);
          NY2027Guard.enforceMandatoryLogout(message);
        } else {
          handleForceLogout(message);
        }
      }
      throw new Error(message);
    }
    if (parseFailed || !text) {
      const snippet = text ? text.slice(0, 180) : "(empty response)";
      throw new Error(`Invalid JSON from server: ${snippet}`);
    }
    return data;
  }
  function calculateDaysLeft(expireDate) {
    if (!expireDate) return NaN;
    const now = /* @__PURE__ */ new Date();
    const todayStart = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const str = String(expireDate).trim();
    const isoMatch = /^(\d{4})-(\d{2})-(\d{2})/.exec(str);
    let expireStart;
    if (isoMatch) {
      expireStart = new Date(parseInt(isoMatch[1], 10), parseInt(isoMatch[2], 10) - 1, parseInt(isoMatch[3], 10));
    } else {
      const parsed = new Date(str);
      expireStart = new Date(parsed.getFullYear(), parsed.getMonth(), parsed.getDate());
    }
    return Math.round((expireStart.getTime() - todayStart.getTime()) / (1e3 * 60 * 60 * 24));
  }
  function getStatus(daysLeft) {
    if (daysLeft < 0) return "Expired";
    if (daysLeft <= 30) return "Expiring Soon";
    return "Active";
  }
  function formatDate(dateString) {
    if (!dateString) return "-";
    return new Date(dateString).toLocaleDateString();
  }
  function formatTimestamp(timestamp) {
    if (!timestamp) return "-";
    return new Date(timestamp).toLocaleString();
  }
  function hasPermission(action) {
    if (!currentUserRole) return false;
    switch (currentUserRole) {
      case "admin":
        return true;
      case "editor":
        return action !== "delete_logs"
          && action !== "bulk_role"
          && action !== "menu_permissions"
          && action !== "upload_logo"
          && action !== "site_titles"
          && action !== "manage_admins";
      case "user":
        return action === "view"
          || action === "add_employee"
          || action === "edit_employee"
          || action === "delete_employee"
          || action === "restore_employee"
          || action === "update_data"
          || action === "add_user";
      case "viewer":
        return action === "view";
      default:
        return false;
    }
  }
  function checkPermissionAndShow(action, element = null, showMessage = true) {
    if (!hasPermission(action)) {
      if (element) element.style.display = "none";
      if (showMessage) {
        showNotification("\u0E04\u0E38\u0E13\u0E44\u0E21\u0E48\u0E21\u0E35\u0E2A\u0E34\u0E17\u0E18\u0E34\u0E4C\u0E43\u0E19\u0E01\u0E32\u0E23\u0E14\u0E33\u0E40\u0E19\u0E34\u0E19\u0E01\u0E32\u0E23\u0E19\u0E35\u0E49", "error");
      }
      return false;
    }
    return true;
  }
  var MENU_PAGE_META = [
    { key: "dashboard", icon: "📊", label: "Dashboard", desc: "หน้าภาพรวมและกราฟสถิติ" },
    { key: "employees", icon: "👥", label: "Employees", desc: "จัดการและดูรายชื่อพนักงาน" },
    { key: "expire", icon: "⏰", label: "Expire", desc: "ติดตามใบรับรองที่ใกล้หมดอายุ" },
    { key: "logs", icon: "📜", label: "Log View", desc: "ดูประวัติการใช้งานและแก้ไข" },
    { key: "users", icon: "🔐", label: "User Management", desc: "ดูรายชื่อผู้ใช้งานระบบ" },
    { key: "company", icon: "🏢", label: "Company Employees", desc: "ฐานข้อมูลพนักงานบริษัท" }
  ];
  var FEATURE_PERM_META = [
    { key: "employees_pending_expire", icon: "✅", label: "รออัปเดตวันหมดอายุ (Employee Management)", desc: "แสดงปุ่มและเปิดดูรายชื่อพนักงานที่สอบผ่านครบและรออัปเดตวันหมดอายุในหน้า Employee Management" },
    { key: "employees_edit_history", icon: "🕒", label: "ประวัติการแก้ไข (Employee Management)", desc: "แสดงปุ่มและเปิดดูประวัติการแก้ไขพนักงานทั้งหมดในหน้า Employee Management" },
    { key: "expire_exam", icon: "📝", label: "Exam (Expiring Certifications)", desc: "แสดงคอลัมน์และปุ่มเข้าสอบ Exam ในหน้า Expiring Certifications" },
    { key: "expire_enter_exam", icon: "🟢", label: "เข้าสู่ห้องสอบ (Expiring Certifications)", desc: "แสดงปุ่ม 'เข้าสู่ห้องสอบ' สำหรับล็อกอิน Moodle และตรวจสอบรายวิชาสอบในหน้า Expiring Certifications" },
    { key: "expire_attempt_cleaner", icon: "🗑️", label: "ลบประวัติการสอบ (Expiring Certifications)", desc: "แสดงปุ่ม 'ลบประวัติการสอบ' (Attempt Cleaner) ในหน้า Expiring Certifications" },
    { key: "expire_moodle_bat", icon: "⬇️", label: "ดาวน์โหลด .BAT (Expiring Certifications)", desc: "แสดงปุ่มและอนุญาตให้ดาวน์โหลดไฟล์ Install_UTL_Moodle_Redirect.bat ในหน้า Expiring Certifications" },
    { key: "company_resigned", icon: "🚪", label: "พนักงานออก (Current Employee)", desc: "แสดงปุ่มตรวจสอบและลบประวัติพนักงานที่ออกจากบริษัทในหน้า Current Employee" }
  ];
  var ALL_PERM_META = MENU_PAGE_META.concat(FEATURE_PERM_META);
  var MENU_ROLE_ORDER = ["admin", "editor", "user", "viewer"];
  var DEFAULT_MENU_PERMISSIONS = {
    dashboard: ["admin", "editor", "user", "viewer"],
    employees: ["admin", "editor", "user", "viewer"],
    employees_pending_expire: ["admin", "editor", "user", "viewer"],
    employees_edit_history: ["admin", "editor", "user", "viewer"],
    expire: ["admin", "editor", "user", "viewer"],
    expire_exam: ["admin", "editor", "user", "viewer"],
    expire_enter_exam: ["admin", "editor", "user", "viewer"],
    expire_attempt_cleaner: ["admin", "editor", "user"],
    expire_moodle_bat: ["admin"],
    logs: ["admin", "editor", "user", "viewer"],
    users: ["admin", "editor", "user"],
    company: ["admin", "editor", "user", "viewer"],
    company_resigned: ["admin"]
  };
  var menuPermissions = sanitizeMenuPermissions(DEFAULT_MENU_PERMISSIONS);
  var menuPermDraft = null;
  function isAdminLockedPermKey(key) {
    return key === "users" || key === "company_resigned" || key === "expire_moodle_bat" || key === "employees_pending_expire" || key === "employees_edit_history";
  }
  function sanitizeMenuPermissions(raw) {
    const src = raw && typeof raw === "object" ? raw : null;
    const out = {};
    ALL_PERM_META.forEach((m) => {
      const page = m.key;
      if (src && Array.isArray(src[page])) {
        out[page] = MENU_ROLE_ORDER.filter((r) => src[page].indexOf(r) >= 0);
      } else {
        out[page] = DEFAULT_MENU_PERMISSIONS[page].slice();
      }
    });
    if (out.users.indexOf("admin") < 0) out.users.unshift("admin");
    if (out.company_resigned.indexOf("admin") < 0) out.company_resigned.unshift("admin");
    if (out.expire_moodle_bat.indexOf("admin") < 0) out.expire_moodle_bat.unshift("admin");
    if (out.employees_pending_expire.indexOf("admin") < 0) out.employees_pending_expire.unshift("admin");
    if (out.employees_edit_history.indexOf("admin") < 0) out.employees_edit_history.unshift("admin");
    return out;
  }
  function isPageAllowedForRole(pageName, role) {
    if (!role) return false;
    if (pageName === "users" && role === "admin") return true;
    const allowed = menuPermissions[pageName];
    if (!Array.isArray(allowed)) return role === "admin";
    return allowed.indexOf(role) >= 0;
  }
  function isFeatureAllowedForRole(permKey, role) {
    if (!role) return false;
    const allowed = menuPermissions[permKey];
    if (!Array.isArray(allowed)) return role === "admin";
    return allowed.indexOf(role) >= 0;
  }
  function getFirstAllowedPageForRole(role) {
    for (let i = 0; i < MENU_PAGE_META.length; i++) {
      if (isPageAllowedForRole(MENU_PAGE_META[i].key, role)) return MENU_PAGE_META[i].key;
    }
    return "";
  }
  function updateUIBasedOnRole() {
    if (!currentUserRole) return;
    MENU_PAGE_META.forEach((m) => {
      const tab = document.querySelector(`.nav-tab[data-page="${m.key}"]`);
      if (tab) {
        tab.style.display = isPageAllowedForRole(m.key, currentUserRole) ? "" : "none";
      }
    });
    const elementsToCheck = [
      { id: "addEmployeeBtn", permission: "add_employee" },
      { id: "updateDataBtn", permission: "update_data" },
      { id: "showHiddenGroup", permission: "edit_employee" },
      { id: "addUserBtn", permission: "add_user" },
      { id: "bulkRoleBtn", permission: "bulk_role" },
      { id: "uploadLogoBtn", permission: "upload_logo" },
      { id: "siteTitlesBtn", permission: "site_titles" },
      { id: "menuPermissionsBtn", permission: "menu_permissions" },
      { id: "deleteLogsBtn", permission: "delete_logs" }
    ];
    elementsToCheck.forEach(({ id, selector, permission }) => {
      const element = id ? document.getElementById(id) : selector ? document.querySelector(selector) : null;
      if (element) {
        element.style.display = hasPermission(permission) ? "" : "none";
      }
    });
    const canManageAdmins = hasPermission("manage_admins");
    const isUserRole = currentUserRole === "user";
    const canBulkRole = hasPermission("bulk_role");
    document.querySelectorAll('[data-user-role-filter="all"], [data-user-role-filter="admin"]').forEach((btn) => {
      btn.style.display = canManageAdmins ? "" : "none";
    });
    document.querySelectorAll('[data-user-role-filter="editor"], [data-user-role-filter="user"]').forEach((btn) => {
      btn.style.display = isUserRole ? "none" : "";
    });
    document.querySelectorAll("#users th.user-check-col").forEach((th) => {
      th.style.display = canBulkRole ? "" : "none";
    });
    if (!canBulkRole) {
      selectedUsernames.clear();
    }
    if (isUserRole) {
      userRoleFilter = "viewer";
    } else if (!canManageAdmins && (userRoleFilter === "all" || userRoleFilter === "admin")) {
      userRoleFilter = "editor";
    }
    syncUserRoleSelectOptions();
    if (!hasPermission("edit_employee")) {
      const showHiddenCb = optEl("showHidden");
      if (showHiddenCb) showHiddenCb.checked = false;
    }
    const activePageEl = document.querySelector(".page.active");
    const activePageId = activePageEl ? activePageEl.id : "";
    if (!activePageId || !isPageAllowedForRole(activePageId, currentUserRole)) {
      const fallbackPage = getFirstAllowedPageForRole(currentUserRole);
      if (fallbackPage) {
        switchPage(fallbackPage, true);
      } else {
        document.querySelectorAll(".page").forEach((page) => page.classList.remove("active"));
        document.querySelectorAll(".nav-tab").forEach((tab) => tab.classList.remove("active"));
      }
    }
    updateTableActionButtons();
    const canSeePendingExpire = isFeatureAllowedForRole("employees_pending_expire", currentUserRole);
    const pendingExpBtn = optEl("pendingExpireBtn");
    if (pendingExpBtn) {
      pendingExpBtn.style.display = canSeePendingExpire ? "" : "none";
    }
    if (!canSeePendingExpire) closePendingExpireModal();
    const canSeeAllEditHistory = isFeatureAllowedForRole("employees_edit_history", currentUserRole);
    const allEditHistBtn = optEl("allEditHistoryBtn");
    if (allEditHistBtn) {
      allEditHistBtn.style.display = canSeeAllEditHistory ? "" : "none";
    }
    if (!canSeeAllEditHistory) closeAllEditHistoryModal();
    const canSeeExpireExam = isFeatureAllowedForRole("expire_exam", currentUserRole);
    document.querySelectorAll("#expire th.expire-exam-col").forEach((th) => {
      th.style.display = canSeeExpireExam ? "" : "none";
    });
    const canSeeEnterExam = isFeatureAllowedForRole("expire_enter_exam", currentUserRole);
    const expireEnterExamBtn = optEl("expireEnterExamBtn");
    if (expireEnterExamBtn) {
      expireEnterExamBtn.style.display = canSeeEnterExam ? "inline-flex" : "none";
    }
    const canSeeCleaner = isFeatureAllowedForRole("expire_attempt_cleaner", currentUserRole);
    const expireAttemptCleanerBtn = optEl("expireAttemptCleanerBtn");
    if (expireAttemptCleanerBtn) {
      expireAttemptCleanerBtn.style.display = canSeeCleaner ? "inline-flex" : "none";
      if (canSeeCleaner) {
        try {
          const cleanerAbs = new URL("attempt_cleaner/index.php", window.location.href).href;
          expireAttemptCleanerBtn.setAttribute(
            "href",
            "http://th1srelearning/moodle/login/index.php#utl_cleaner_login=1&returnUrl=" + encodeURIComponent(cleanerAbs)
          );
        } catch (_e) {
          expireAttemptCleanerBtn.setAttribute("href", "attempt_cleaner/index.php");
        }
      }
    }
    const canSeeMoodleBat = isFeatureAllowedForRole("expire_moodle_bat", currentUserRole);
    const moodleBatWrap = optEl("expireBatActionWrap");
    if (moodleBatWrap) {
      moodleBatWrap.style.display = canSeeMoodleBat ? "inline-flex" : "none";
    }
    if (!canSeeMoodleBat) closeMoodleInstallGuideModal();
    const canSeeCompanyResigned = isFeatureAllowedForRole("company_resigned", currentUserRole);
    const resignedBtn = optEl("companyResignedBtn");
    if (resignedBtn) {
      resignedBtn.style.display = canSeeCompanyResigned ? "" : "none";
    }
    const manualBtn = optEl("userManualBtn");
    if (manualBtn) {
      const manualRole = currentUserRole === "viewer" ? "viewer" : "user";
      manualBtn.setAttribute("href", "user_manual.php?role=" + manualRole);
      manualBtn.setAttribute(
        "title",
        manualRole === "viewer"
          ? "เปิดคู่มือการใช้งานสำหรับระดับ Viewer (ผู้ดูข้อมูล)"
          : "เปิดคู่มือการใช้งานสำหรับระดับ User & Viewer"
      );
    }
    window.requestAnimationFrame(() => updateNavTabIndicator(true));
  }
  function renderMenuPermRow(m) {
    const rolesForPage = menuPermDraft[m.key] || [];
    const cells = MENU_ROLE_ORDER.map((r) => {
      const checked = rolesForPage.indexOf(r) >= 0;
      const locked = isAdminLockedPermKey(m.key) && r === "admin";
      return `<td>
          <label class="menu-perm-switch" title="${escapeHtml(m.label)} - ${escapeHtml(r)}${locked ? " (ล็อกไว้เพื่อความปลอดภัย)" : ""}">
            <input type="checkbox" data-menu-perm-page="${escapeHtml(m.key)}" data-menu-perm-role="${escapeHtml(r)}"${checked ? " checked" : ""}${locked ? " disabled" : ""}>
            <span class="menu-perm-slider"></span>
          </label>
        </td>`;
    }).join("");
    const lockBadge = isAdminLockedPermKey(m.key) ? `<span class="menu-perm-lock-hint">Admin ล็อกไว้</span>` : "";
    return `<tr>
        <td class="menu-perm-page-cell">
          <div class="menu-perm-page-name"><span>${m.icon}</span><span>${escapeHtml(m.label)}</span>${lockBadge}</div>
          <div class="menu-perm-page-desc">${escapeHtml(m.desc)}</div>
        </td>
        ${cells}
      </tr>`;
  }
  function renderMenuPermissionsTable() {
    const tbody = optEl("menuPermTableBody");
    if (!tbody || !menuPermDraft) return;
    const menuRows = MENU_PAGE_META.map(renderMenuPermRow).join("");
    const featureSection = FEATURE_PERM_META.length > 0
      ? `<tr class="menu-perm-section-row"><td colspan="${MENU_ROLE_ORDER.length + 1}">สิทธิ์ปุ่ม / คอลัมน์ในหน้าจอ</td></tr>` + FEATURE_PERM_META.map(renderMenuPermRow).join("")
      : "";
    tbody.innerHTML = menuRows + featureSection;
    tbody.querySelectorAll("input[data-menu-perm-page]").forEach((inp) => {
      inp.addEventListener("change", () => {
        const page = inp.getAttribute("data-menu-perm-page");
        const role = inp.getAttribute("data-menu-perm-role");
        if (!page || !role || !menuPermDraft) return;
        const list = menuPermDraft[page] ? menuPermDraft[page].slice() : [];
        const idx = list.indexOf(role);
        if (inp.checked && idx < 0) list.push(role);
        else if (!inp.checked && idx >= 0) list.splice(idx, 1);
        if (isAdminLockedPermKey(page) && list.indexOf("admin") < 0) list.unshift("admin");
        menuPermDraft[page] = MENU_ROLE_ORDER.filter((rk) => list.indexOf(rk) >= 0);
      });
    });
  }
  function openMenuPermissionsModal() {
    if (!checkPermissionAndShow("menu_permissions")) return;
    menuPermDraft = sanitizeMenuPermissions(menuPermissions);
    renderMenuPermissionsTable();
    const modal = optEl("menuPermissionsModal");
    if (modal) modal.classList.add("active");
  }
  function closeMenuPermissionsModal() {
    const modal = optEl("menuPermissionsModal");
    if (modal) modal.classList.remove("active");
    menuPermDraft = null;
  }
  function resetMenuPermissionsDraft() {
    menuPermDraft = sanitizeMenuPermissions(DEFAULT_MENU_PERMISSIONS);
    renderMenuPermissionsTable();
  }
  async function saveMenuPermissions() {
    if (!checkPermissionAndShow("menu_permissions")) return;
    if (!menuPermDraft) return;
    const saveBtn = optEl("menuPermSaveBtn");
    if (saveBtn) {
      saveBtn.disabled = true;
      saveBtn.textContent = "กำลังบันทึก...";
    }
    try {
      const payload = sanitizeMenuPermissions(menuPermDraft);
      const res = await apiRequest("/api/settings/menu-permissions", {
        method: "POST",
        body: JSON.stringify({ menuPermissions: payload })
      });
      menuPermissions = sanitizeMenuPermissions(res.menuPermissions || payload);
      if (typeof res.version === "number") lastKnownVersion = res.version;
      updateUIBasedOnRole();
      updateEmployeesTable();
      updateExpireTable();
      if (isFeatureAllowedForRole("employees_pending_expire", currentUserRole)) {
        void loadPendingExpireList();
      }
      closeMenuPermissionsModal();
      showNotification("บันทึกสิทธิ์เมนูและปุ่มใช้งานเรียบร้อยแล้ว", "success");
      await fetchSections(["logs"]);
    } catch (err) {
      const msg = err instanceof Error ? err.message : "ไม่สามารถบันทึกสิทธิ์เมนูได้";
      showNotification(msg, "error");
    } finally {
      if (saveBtn) {
        saveBtn.disabled = false;
        saveBtn.textContent = "💾 บันทึกสิทธิ์";
      }
    }
  }
  function updateTableActionButtons() {
    window.setTimeout(() => {
      const canEditEmp = hasPermission("edit_employee");
      document.querySelectorAll("#employeesTable .action-buttons").forEach((buttonGroup) => {
        buttonGroup.style.display = canEditEmp ? "" : "none";
      });
      const canManageUsers = hasPermission("manage_users");
      document.querySelectorAll("#usersTable .action-buttons").forEach((buttonGroup) => {
        buttonGroup.style.display = canManageUsers ? "" : "none";
      });
    }, 50);
  }
  var loginErrorTimer = null;
  function showError(message, elementId = "loginError") {
    const errorEl = el(elementId);
    errorEl.textContent = message;
    errorEl.style.display = "block";
    if (elementId === "loginError") {
      if (loginErrorTimer !== null) window.clearTimeout(loginErrorTimer);
      loginErrorTimer = window.setTimeout(() => {
        errorEl.style.display = "none";
        loginErrorTimer = null;
      }, 15e3);
    } else {
      window.setTimeout(() => {
        errorEl.style.display = "none";
      }, 5e3);
    }
  }
  function showNotification(message, type = "success") {
    document.querySelectorAll(".notification").forEach((n) => n.remove());
    const notification = document.createElement("div");
    notification.className = `notification ${type}`;
    notification.textContent = message;
    document.body.appendChild(notification);
    window.setTimeout(() => notification.classList.add("show"), 50);
    window.setTimeout(() => {
      notification.classList.remove("show");
      window.setTimeout(() => notification.remove(), 300);
    }, 3e3);
  }
  function showModernConfirm(message, confirmText = "\u0E15\u0E01\u0E25\u0E07", cancelText = "\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01", type = "primary") {
    return new Promise((resolve) => {
      const modal = el("confirmModal");
      const icon = el("confirmIcon");
      const messageEl = el("confirmMessage");
      const confirmBtn = el("confirmOk");
      const cancelBtn = el("confirmCancel");
      messageEl.textContent = message;
      confirmBtn.textContent = confirmText;
      cancelBtn.textContent = cancelText;
      const visualType = type === "warning" ? "danger" : type;
      icon.className = `confirm-icon ${visualType}`;
      confirmBtn.className = `confirm-btn confirm-btn-${visualType}`;
      icon.textContent = visualType === "danger" ? "\u26A0\uFE0F" : visualType === "success" ? "\u2705" : "\u2753";
      modal.classList.add("active");
      const cleanup = () => {
        confirmBtn.removeEventListener("click", handleConfirm);
        cancelBtn.removeEventListener("click", handleCancel);
        modal.removeEventListener("click", handleOutsideClick);
        document.removeEventListener("keydown", handleEscape);
      };
      const handleConfirm = () => {
        modal.classList.remove("active");
        cleanup();
        resolve(true);
      };
      const handleCancel = () => {
        modal.classList.remove("active");
        cleanup();
        resolve(false);
      };
      const handleOutsideClick = (e) => {
        if (e.target === modal) handleCancel();
      };
      const handleEscape = (e) => {
        if (e.key === "Escape") handleCancel();
      };
      confirmBtn.addEventListener("click", handleConfirm);
      cancelBtn.addEventListener("click", handleCancel);
      modal.addEventListener("click", handleOutsideClick);
      document.addEventListener("keydown", handleEscape);
    });
  }
  function applyAllData(data) {
    if (typeof data.version === "number") lastKnownVersion = data.version;
    employees = data.employees || {};
    lists = data.lists || { ...DEFAULT_LISTS };
    logs = data.logs || {};
    users = data.users || {};
    if (data.menuPermissions && typeof data.menuPermissions === "object") {
      menuPermissions = sanitizeMenuPermissions(data.menuPermissions);
    }
    if (Array.isArray(data.pendingExpireItems) || Array.isArray(data.pendingExpireHiddenIds)) {
      applyPendingExpireItems(data.pendingExpireItems || [], data.pendingExpireHiddenIds);
    }
    updateUIBasedOnRole();
    populateDropdowns();
    updateDashboard();
    updateEmployeesTable();
    updateExpireTable();
    updateLogsTable();
    updateLogFilters();
    updateUsersTable();
    void syncCompanyPositions(false);
    if (!Array.isArray(data.pendingExpireItems) && !Array.isArray(data.pendingExpireHiddenIds)) {
      void loadPendingExpireList();
    }
  }
  async function fetchAllData() {
    if (!authToken) return;
    const data = await apiRequest("/api/data");
    applyAllData(data);
  }
  async function fetchSections(_sections) {
    if (!authToken) return;
    await fetchAllData();
  }
  function stopEventStream() {
    if (reconnectTimer !== null) {
      window.clearInterval(reconnectTimer);
      reconnectTimer = null;
    }
    if (eventStreamAbort) {
      eventStreamAbort.abort();
      eventStreamAbort = null;
    }
  }
  async function startEventStream() {
    stopEventStream();
    if (!authToken) return;
    reconnectTimer = window.setInterval(async () => {
      if (!authToken) {
        stopEventStream();
        return;
      }
      try {
        const res = await apiRequest("api.php?action=version");
        if (typeof res.version === "number" && lastKnownVersion > 0 && res.version !== lastKnownVersion) {
          await fetchAllData();
        }
      } catch (e) {
      }
    }, 8e3);
  }
  var AUTH_TOKEN_KEY = "cs2_auth_token";
  var ACTIVE_PAGE_KEY = "cs2_active_page";

  /* =========================================================================
   * Thai New Year 2027 Auth/Session Guard & Greeting Popup Controller
   * Isolated from general business logic for clarity and safe testing.
   * ========================================================================= */
  var NY_2027_CONFIG = {
    TARGET_YEAR: 2027,
    CUTOFF_ISO: "2027-01-01T00:00:00",
    FORCE_NY_2027_TEST: false,
    RELOGIN_MESSAGE: "\u0E01\u0E23\u0E38\u0E13\u0E32\u0E40\u0E02\u0E49\u0E32\u0E2A\u0E39\u0E48\u0E23\u0E30\u0E1A\u0E1A\u0E43\u0E2B\u0E21\u0E48\u0E2D\u0E35\u0E01\u0E04\u0E23\u0E31\u0E49\u0E07\u0E40\u0E1E\u0E37\u0E48\u0E2D\u0E23\u0E31\u0E1A\u0E04\u0E33\u0E2D\u0E27\u0E22\u0E1E\u0E23\u0E1B\u0E35\u0E43\u0E2B\u0E21\u0E48\u0E44\u0E17\u0E22 2027",
    RELOGIN_DONE_KEY: "cs2_ny2027_relogin_done_v1",
    SESSION_POPUP_SHOWN_KEY: "cs2_ny2027_popup_shown_session"
  };

  var NY2027Guard = (function () {
    var serverActive = null;
    var serverTestMode = false;
    var modalEventsBound = false;
    var activeModalToken = "";
    var isForcingLogout = false;
    var rolloverTimer = null;

    function hasUrlTestFlag() {
      try {
        var params = new URLSearchParams(window.location.search || "");
        var v = String(params.get("ny2027_test") || "").trim().toLowerCase();
        return v === "1" || v === "true" || v === "yes";
      } catch (e) {
        return false;
      }
    }

    function isTestModeEnabled() {
      return Boolean(NY_2027_CONFIG.FORCE_NY_2027_TEST || serverTestMode || hasUrlTestFlag());
    }

    function isClientDateActive() {
      var now = new Date();
      var cutoff = new Date(NY_2027_CONFIG.CUTOFF_ISO);
      if (!isNaN(cutoff.getTime()) && now.getTime() >= cutoff.getTime()) {
        return true;
      }
      return now.getFullYear() >= NY_2027_CONFIG.TARGET_YEAR;
    }

    function isActive() {
      if (isTestModeEnabled()) return true;
      if (serverActive === true) return true;
      return isClientDateActive();
    }

    function syncServerState(meta) {
      if (!meta || typeof meta !== "object") return;
      if (typeof meta.active === "boolean") serverActive = meta.active;
      if (typeof meta.testMode === "boolean") serverTestMode = meta.testMode;
      if (typeof meta.reloginMessage === "string" && meta.reloginMessage.trim()) {
        NY_2027_CONFIG.RELOGIN_MESSAGE = meta.reloginMessage.trim();
      }
    }

    function getReloginKeyForUser(username) {
      var modeTag = isTestModeEnabled() ? "test" : String(NY_2027_CONFIG.TARGET_YEAR);
      var cleanUser = String(username || "").trim().toLowerCase();
      return modeTag + "::" + cleanUser;
    }

    function hasCompletedRelogin(username, serverReloginDone) {
      if (serverReloginDone === true) return true;
      try {
        var raw = window.localStorage.getItem(NY_2027_CONFIG.RELOGIN_DONE_KEY) || "";
        if (!raw) return false;
        var parsed = JSON.parse(raw);
        if (!parsed || typeof parsed !== "object") return false;
        return Boolean(parsed[getReloginKeyForUser(username)]);
      } catch (e) {
        return false;
      }
    }

    function markReloginCompleted(username) {
      if (!username || !isActive()) return;
      try {
        var raw = window.localStorage.getItem(NY_2027_CONFIG.RELOGIN_DONE_KEY) || "";
        var parsed = {};
        if (raw) {
          try {
            var existing = JSON.parse(raw);
            if (existing && typeof existing === "object") parsed = existing;
          } catch (e2) {
            parsed = {};
          }
        }
        parsed[getReloginKeyForUser(username)] = Date.now();
        window.localStorage.setItem(NY_2027_CONFIG.RELOGIN_DONE_KEY, JSON.stringify(parsed));
      } catch (e) {
      }
    }

    function clearRelatedCookies() {
      try {
        var cookies = document.cookie ? document.cookie.split(";") : [];
        var authCookieNames = [AUTH_TOKEN_KEY, "PHPSESSID", "cs2_session"];
        for (var i = 0; i < cookies.length; i++) {
          var part = cookies[i].trim();
          var eqPos = part.indexOf("=");
          var name = eqPos > -1 ? part.slice(0, eqPos).trim() : part;
          if (authCookieNames.indexOf(name) >= 0) {
            document.cookie = name + "=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/";
          }
        }
      } catch (e) {
      }
    }

    function clearSessionPopupFlag() {
      try {
        window.sessionStorage.removeItem(NY_2027_CONFIG.SESSION_POPUP_SHOWN_KEY);
      } catch (e) {
      }
    }

    function hasShownPopupThisLogin(token) {
      try {
        var shownToken = window.sessionStorage.getItem(NY_2027_CONFIG.SESSION_POPUP_SHOWN_KEY) || "";
        return Boolean(token && shownToken === token);
      } catch (e) {
        return false;
      }
    }

    function markPopupShownThisLogin(token) {
      try {
        if (token) {
          window.sessionStorage.setItem(NY_2027_CONFIG.SESSION_POPUP_SHOWN_KEY, token);
        }
      } catch (e) {
      }
    }

    function showLoginReloginNotice(message) {
      var box = optEl("loginNy2027Notice");
      var textEl = optEl("loginNy2027NoticeText");
      if (textEl) {
        textEl.textContent = message || NY_2027_CONFIG.RELOGIN_MESSAGE;
      }
      if (box) {
        box.style.display = "block";
      }
      var errEl = optEl("loginError");
      if (errEl) {
        errEl.style.display = "none";
      }
    }

    function hideLoginReloginNotice() {
      var box = optEl("loginNy2027Notice");
      if (box) box.style.display = "none";
    }

    function closeGreetingModal(navigateToDashboard) {
      var modal = optEl("ny2027GreetingModal");
      if (modal) {
        modal.classList.remove("open");
      }
      if (activeModalToken) {
        markPopupShownThisLogin(activeModalToken);
      }
      if (navigateToDashboard && currentUserRole && isPageAllowedForRole("dashboard", currentUserRole)) {
        switchPage("dashboard", true);
      }
    }

    function bindModalEvents() {
      if (modalEventsBound) return;
      modalEventsBound = true;
      var modal = optEl("ny2027GreetingModal");
      var closeBtn = optEl("ny2027CloseBtn");
      var enterBtn = optEl("ny2027EnterDashboardBtn");
      if (closeBtn) {
        closeBtn.addEventListener("click", function () {
          closeGreetingModal(false);
        });
      }
      if (enterBtn) {
        enterBtn.addEventListener("click", function () {
          closeGreetingModal(true);
        });
      }
      if (modal) {
        modal.addEventListener("click", function (evt) {
          if (evt.target === modal) {
            closeGreetingModal(false);
          }
        });
      }
      document.addEventListener("keydown", function (evt) {
        if (evt.key === "Escape") {
          var m = optEl("ny2027GreetingModal");
          if (m && m.classList.contains("open")) {
            closeGreetingModal(false);
          }
        }
      });
    }

    function openGreetingModal(username, userData, token) {
      bindModalEvents();
      var modal = optEl("ny2027GreetingModal");
      if (!modal) return;
      activeModalToken = token || authToken || "";
      var welcomeEl = optEl("ny2027WelcomeUser");
      if (welcomeEl) {
        var displayName = (userData && userData.fullName) ? userData.fullName : (username || DEFAULT_SITE_TITLES.mainTitle);
        welcomeEl.textContent = "\u0E22\u0E34\u0E19\u0E14\u0E35\u0E15\u0E49\u0E2D\u0E19\u0E23\u0E31\u0E1A " + displayName;
      }
      modal.classList.add("open");
      var enterBtn = optEl("ny2027EnterDashboardBtn");
      if (enterBtn) {
        window.setTimeout(function () {
          try { enterBtn.focus(); } catch (e) {}
        }, 60);
      }
    }

    function enforceMandatoryLogout(customMessage) {
      /* Guard against infinite redirect loops and duplicate concurrent 401 triggers */
      if (isForcingLogout) return;
      isForcingLogout = true;
      try {
        closeGreetingModal(false);
        stopEventStream();
        clearStoredSession();
        clearSessionPopupFlag();
        clearRelatedCookies();
        authToken = null;
        currentUser = null;
        currentUserRole = null;
        var loginContainer = optEl("loginContainer");
        var appContainer = optEl("appContainer");
        if (loginContainer) loginContainer.style.display = "flex";
        if (appContainer) appContainer.style.display = "none";
        var loginForm = optEl("loginForm");
        if (loginForm) loginForm.reset();
        showLoginReloginNotice(customMessage || NY_2027_CONFIG.RELOGIN_MESSAGE);
        void checkAuthStatus(true);
      } finally {
        window.setTimeout(function () {
          isForcingLogout = false;
        }, 400);
      }
    }

    function onAuthenticatedTransition(username, userData, token, isRestore, serverReloginDone) {
      if (!isActive()) return true;
      if (isRestore) {
        if (!hasCompletedRelogin(username, serverReloginDone)) {
          enforceMandatoryLogout(NY_2027_CONFIG.RELOGIN_MESSAGE);
          return false;
        }
        return true;
      }
      /* Fresh Login (logged-out -> logged-in): always show popup in 2027 */
      hideLoginReloginNotice();
      markReloginCompleted(username);
      clearSessionPopupFlag();
      if (!hasShownPopupThisLogin(token)) {
        openGreetingModal(username, userData, token);
      }
      return true;
    }

    function startRolloverWatcher() {
      if (rolloverTimer) return;
      var checkActiveSession = function () {
        if (!authToken || !currentUser) return;
        if (isActive() && !hasCompletedRelogin(currentUser, false)) {
          enforceMandatoryLogout(NY_2027_CONFIG.RELOGIN_MESSAGE);
        }
      };
      rolloverTimer = window.setInterval(checkActiveSession, 60000);
      document.addEventListener("visibilitychange", function () {
        if (!document.hidden) checkActiveSession();
      });
    }

    startRolloverWatcher();

    return {
      config: NY_2027_CONFIG,
      isActive: isActive,
      isTestModeEnabled: isTestModeEnabled,
      syncServerState: syncServerState,
      hasCompletedRelogin: hasCompletedRelogin,
      markReloginCompleted: markReloginCompleted,
      clearSessionPopupFlag: clearSessionPopupFlag,
      clearRelatedCookies: clearRelatedCookies,
      showLoginReloginNotice: showLoginReloginNotice,
      hideLoginReloginNotice: hideLoginReloginNotice,
      openGreetingModal: openGreetingModal,
      closeGreetingModal: closeGreetingModal,
      enforceMandatoryLogout: enforceMandatoryLogout,
      onAuthenticatedTransition: onAuthenticatedTransition
    };
  })();
  window.NY2027Guard = NY2027Guard;

  function getStoredToken() {
    try {
      return window.localStorage.getItem(AUTH_TOKEN_KEY) || window.sessionStorage.getItem(AUTH_TOKEN_KEY) || "";
    } catch (e) {
      return "";
    }
  }
  function saveStoredToken(token) {
    try {
      if (token) window.localStorage.setItem(AUTH_TOKEN_KEY, token);
      else window.localStorage.removeItem(AUTH_TOKEN_KEY);
    } catch (e) {
      try {
        if (token) window.sessionStorage.setItem(AUTH_TOKEN_KEY, token);
        else window.sessionStorage.removeItem(AUTH_TOKEN_KEY);
      } catch (e2) {
      }
    }
  }
  function clearStoredSession() {
    try {
      window.localStorage.removeItem(AUTH_TOKEN_KEY);
      window.localStorage.removeItem(ACTIVE_PAGE_KEY);
    } catch (e) {
    }
    try {
      window.sessionStorage.removeItem(AUTH_TOKEN_KEY);
      window.sessionStorage.removeItem(ACTIVE_PAGE_KEY);
      window.sessionStorage.removeItem(NY_2027_CONFIG.SESSION_POPUP_SHOWN_KEY);
    } catch (e) {
    }
  }
  function getRequestedPageFromUrl() {
    try {
      const validKeys = MENU_PAGE_META.map((m) => m.key);
      const params = new URLSearchParams(window.location.search || "");
      const fromQuery = (params.get("page") || "").trim().toLowerCase();
      if (fromQuery && validKeys.indexOf(fromQuery) >= 0) return fromQuery;
      const fromHash = (window.location.hash || "").replace(/^#/, "").trim().toLowerCase();
      if (fromHash && validKeys.indexOf(fromHash) >= 0) return fromHash;
    } catch (e) {
    }
    return "";
  }
  function clearRequestedPageFromUrl() {
    try {
      if (!window.history || typeof window.history.replaceState !== "function") return;
      const url = new URL(window.location.href);
      let changed = false;
      if (url.searchParams.has("page")) {
        url.searchParams.delete("page");
        changed = true;
      }
      const hashKey = (url.hash || "").replace(/^#/, "").trim().toLowerCase();
      if (hashKey && MENU_PAGE_META.some((m) => m.key === hashKey)) {
        url.hash = "";
        changed = true;
      }
      if (changed) {
        const cleanSearch = url.searchParams.toString();
        const nextUrl = url.pathname + (cleanSearch ? "?" + cleanSearch : "") + url.hash;
        window.history.replaceState(null, "", nextUrl);
      }
    } catch (e) {
    }
  }
  function getStoredActivePage() {
    try {
      return window.localStorage.getItem(ACTIVE_PAGE_KEY) || "";
    } catch (e) {
      return "";
    }
  }
  function saveActivePage(pageName) {
    try {
      if (pageName) window.localStorage.setItem(ACTIVE_PAGE_KEY, pageName);
    } catch (e) {
    }
  }
  window.addEventListener("hashchange", function () {
    if (!authToken || !currentUserRole) return;
    const requested = getRequestedPageFromUrl();
    if (requested && isPageAllowedForRole(requested, currentUserRole)) {
      switchPage(requested, true);
      clearRequestedPageFromUrl();
    }
  });
  async function tryRestoreSession() {
    const savedToken = getStoredToken();
    if (!savedToken) return false;
    try {
      const headers = new Headers();
      headers.set("Authorization", `Bearer ${savedToken}`);
      headers.set("X-Auth-Token", savedToken);
      const res = await fetch("api.php?action=me", { method: "GET", headers });
      const text = await res.text();
      let data = {};
      if (text) {
        try {
          data = JSON.parse(text);
        } catch (parseErr) {
          data = {};
        }
      }
      if (data && data.ny2027) {
        NY2027Guard.syncServerState(data.ny2027);
      }
      if (res.status === 401 || res.status === 403) {
        clearStoredSession();
        NY2027Guard.clearRelatedCookies();
        if (data && data.code === "NY_2027_RELOGIN_REQUIRED") {
          NY2027Guard.showLoginReloginNotice(data.error || NY_2027_CONFIG.RELOGIN_MESSAGE);
        }
        return false;
      }
      if (!res.ok) return false;
      if (data && data.user && data.user.username) {
        if (NY2027Guard.isActive() && !NY2027Guard.hasCompletedRelogin(data.user.username, data.ny2027ReloginDone)) {
          clearStoredSession();
          NY2027Guard.clearRelatedCookies();
          NY2027Guard.showLoginReloginNotice(NY_2027_CONFIG.RELOGIN_MESSAGE);
          return false;
        }
        enterApp(data.user.username, data.user, savedToken, true, data.menuPermissions, data.ny2027, data.ny2027ReloginDone);
        return true;
      }
      clearStoredSession();
      return false;
    } catch (e) {
      return false;
    }
  }
  async function checkAuthStatus(skipRestore) {
    const setupForm = optEl("setupForm");
    const loginForm = optEl("loginForm");
    if (!setupForm || !loginForm) return;
    if (!skipRestore && getStoredToken()) {
      const restored = await tryRestoreSession();
      if (restored) return;
    }
    try {
      const status = await apiRequest("/api/auth/status");
      if (status && status.ny2027) {
        NY2027Guard.syncServerState(status.ny2027);
      }
      if (status.dbError) {
        setupForm.style.display = "none";
        loginForm.style.display = "block";
        const errEl = optEl("loginError");
        if (errEl) {
          errEl.textContent = status.dbError;
          errEl.style.display = "block";
        }
      } else if (status.needsSetup) {
        setupForm.style.display = "block";
        loginForm.style.display = "none";
      } else {
        setupForm.style.display = "none";
        loginForm.style.display = "block";
      }
    } catch (e) {
      setupForm.style.display = "none";
      loginForm.style.display = "block";
    }
  }
  function enterApp(username, userData, token, isRestore, serverMenuPerms, ny2027Meta, serverReloginDone) {
    if (ny2027Meta) {
      NY2027Guard.syncServerState(ny2027Meta);
    }
    if (isRestore && NY2027Guard.isActive() && !NY2027Guard.hasCompletedRelogin(username, serverReloginDone)) {
      NY2027Guard.enforceMandatoryLogout(NY_2027_CONFIG.RELOGIN_MESSAGE);
      return;
    }
    authToken = token;
    saveStoredToken(token);
    currentUser = username;
    currentUserRole = userData.role;
    if (serverMenuPerms && typeof serverMenuPerms === "object") {
      menuPermissions = sanitizeMenuPermissions(serverMenuPerms);
    }
    const roleDisplayNames = {
      admin: "\u0E1C\u0E39\u0E49\u0E14\u0E39\u0E41\u0E25\u0E23\u0E30\u0E1A\u0E1A",
      editor: "\u0E1C\u0E39\u0E49\u0E41\u0E01\u0E49\u0E44\u0E02\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25",
      user: "\u0E1C\u0E39\u0E49\u0E43\u0E0A\u0E49\u0E07\u0E32\u0E19",
      viewer: "\u0E1C\u0E39\u0E49\u0E14\u0E39\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25"
    };
    const roleDisplay = roleDisplayNames[userData.role] || userData.role;
    el("currentUser").textContent = `Welcome, ${username} (${roleDisplay})`;
    const userProfileImg = el("currentUserProfile");
    userProfileImg.src = sanitizeImageUrl(userData.profilePicture, DEFAULT_AVATAR_SM);
    el("loginContainer").style.display = "none";
    el("appContainer").style.display = "block";
    if (typeof window.__cs2SyncUserTheme === "function") {
      window.__cs2SyncUserTheme(username, userData && userData.theme ? userData.theme : "");
    }
    const requestedPage = getRequestedPageFromUrl();
    const targetPage = requestedPage || (isRestore ? getStoredActivePage() : "");
    if (targetPage && isPageAllowedForRole(targetPage, currentUserRole)) {
      switchPage(targetPage, true);
    } else {
      const firstAllowed = getFirstAllowedPageForRole(currentUserRole);
      if (firstAllowed) switchPage(firstAllowed, true);
    }
    if (requestedPage) {
      clearRequestedPageFromUrl();
    }
    updateUIBasedOnRole();
    NY2027Guard.onAuthenticatedTransition(username, userData, token, Boolean(isRestore), serverReloginDone);
    void fetchAllData().then(() => startEventStream()).catch((err) => {
      const msg = err instanceof Error ? err.message : "\u0E42\u0E2B\u0E25\u0E14\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E2B\u0E25\u0E31\u0E07\u0E40\u0E02\u0E49\u0E32\u0E2A\u0E39\u0E48\u0E23\u0E30\u0E1A\u0E1A\u0E44\u0E21\u0E48\u0E2A\u0E33\u0E40\u0E23\u0E47\u0E08";
      if (authToken) {
        showNotification(msg, "error");
      }
    });
  }
  function handleForceLogout(reason) {
    NY2027Guard.closeGreetingModal(false);
    stopEventStream();
    clearStoredSession();
    NY2027Guard.clearRelatedCookies();
    if (typeof window.__cs2ClearActiveUserTheme === "function") {
      window.__cs2ClearActiveUserTheme();
    }
    authToken = null;
    currentUser = null;
    currentUserRole = null;
    el("loginContainer").style.display = "flex";
    el("appContainer").style.display = "none";
    el("loginForm").reset();
    if (reason && typeof reason === "string") {
      showError(`\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E40\u0E02\u0E49\u0E32\u0E43\u0E0A\u0E49\u0E07\u0E32\u0E19\u0E15\u0E48\u0E2D\u0E44\u0E14\u0E49: ${reason}`);
    }
    void checkAuthStatus(true);
  }
  async function logout() {
    NY2027Guard.hideLoginReloginNotice();
    try {
      if (authToken) {
        await apiRequest("/api/auth/logout", { method: "POST" });
      }
    } catch (e) {
    }
    handleForceLogout();
  }
  function updateDashboard() {
    const filteredEmployees = getFilteredEmployeesForDashboard();
    const total = filteredEmployees.length;
    let active = 0;
    let expiring = 0;
    let expired = 0;
    filteredEmployees.forEach((emp) => {
      const status = getStatus(calculateDaysLeft(emp.expire));
      if (status === "Active") active += 1;
      else if (status === "Expiring Soon") expiring += 1;
      else expired += 1;
    });
    el("totalEmployees").textContent = String(total);
    el("activeEmployees").textContent = String(active);
    el("expiringSoon").textContent = String(expiring);
    el("expiredEmployees").textContent = String(expired);
    const totalPctEl = optEl("totalEmployeesPct");
    const activePctEl = optEl("activeEmployeesPct");
    const expiringPctEl = optEl("expiringSoonPct");
    const expiredPctEl = optEl("expiredEmployeesPct");
    if (totalPctEl) totalPctEl.textContent = total > 0 ? "100%" : "0%";
    if (activePctEl) activePctEl.textContent = `${total > 0 ? (active / total * 100).toFixed(1) : "0.0"}%`;
    if (expiringPctEl) expiringPctEl.textContent = `${total > 0 ? (expiring / total * 100).toFixed(1) : "0.0"}%`;
    if (expiredPctEl) expiredPctEl.textContent = `${total > 0 ? (expired / total * 100).toFixed(1) : "0.0"}%`;
    updateMonthlyExpireChart(filteredEmployees);
    updateStatusPieChart(active, expiring, expired);
    updateSiteSummaryCards(filteredEmployees);
    updateSiteAlerts(filteredEmployees);
  }
  function updateSiteSummaryCards(filteredEmployees) {
    const container = optEl("siteSummaryGrid");
    if (!container) return;
    const siteMap = {};
    filteredEmployees.forEach((emp) => {
      const siteName = emp.site && String(emp.site).trim() ? String(emp.site).trim() : "Unspecified";
      if (!siteMap[siteName]) {
        siteMap[siteName] = { site: siteName, total: 0, active: 0, expiring: 0, expired: 0 };
      }
      const bucket = siteMap[siteName];
      bucket.total += 1;
      const status = getStatus(calculateDaysLeft(emp.expire));
      if (status === "Active") bucket.active += 1;
      else if (status === "Expiring Soon") bucket.expiring += 1;
      else bucket.expired += 1;
    });
    const list = Object.values(siteMap).sort((a, b) => {
      if (b.total !== a.total) return b.total - a.total;
      return a.site.localeCompare(b.site);
    });
    if (list.length === 0) {
      container.innerHTML = '<div class="site-summary-empty">ไม่พบข้อมูล Site ตามเงื่อนไขที่เลือก</div>';
      return;
    }
    const siteFilterEl = optEl("dashSiteFilter");
    const currentSiteFilter = siteFilterEl ? siteFilterEl.value : "";
    container.innerHTML = list.map((item) => {
      const activePct = item.total > 0 ? item.active / item.total * 100 : 0;
      const expiringPct = item.total > 0 ? item.expiring / item.total * 100 : 0;
      const expiredPct = item.total > 0 ? item.expired / item.total * 100 : 0;
      let cardClass = "site-summary-card";
      if (item.expired > 0) cardClass += " has-danger";
      else if (item.expiring > 0) cardClass += " has-warning";
      if (currentSiteFilter && currentSiteFilter === item.site) cardClass += " is-active";
      return `
        <div class="${cardClass}" data-site="${escapeHtml(item.site)}" title="คลิกเพื่อเปิดดูรายชื่อพนักงานใน ${escapeHtml(item.site)}">
          <div class="site-summary-head">
            <div class="site-summary-name">
              <span class="site-summary-icon">🏢</span>
              <span>${escapeHtml(item.site)}</span>
            </div>
            <div class="site-summary-total">
              <div class="site-summary-total-num">${item.total}</div>
              <div class="site-summary-total-label">Total</div>
            </div>
          </div>
          <div class="site-progress-bar">
            ${activePct > 0 ? `<div class="site-progress-seg active" style="width: ${activePct.toFixed(2)}%;"></div>` : ""}
            ${expiringPct > 0 ? `<div class="site-progress-seg expiring" style="width: ${expiringPct.toFixed(2)}%;"></div>` : ""}
            ${expiredPct > 0 ? `<div class="site-progress-seg expired" style="width: ${expiredPct.toFixed(2)}%;"></div>` : ""}
          </div>
          <div class="site-summary-stats">
            <div class="site-mini-stat active" data-tab="Active" title="คลิกดูรายชื่อ Active ของ ${escapeHtml(item.site)}">
              <div class="site-mini-value">${item.active}</div>
              <div class="site-mini-label">Active</div>
              <div class="site-mini-pct">${activePct.toFixed(1)}%</div>
            </div>
            <div class="site-mini-stat expiring" data-tab="Expiring Soon" title="คลิกดูรายชื่อ Expiring Soon ของ ${escapeHtml(item.site)}">
              <div class="site-mini-value">${item.expiring}</div>
              <div class="site-mini-label">Expiring Soon</div>
              <div class="site-mini-pct">${expiringPct.toFixed(1)}%</div>
            </div>
            <div class="site-mini-stat expired" data-tab="Expired" title="คลิกดูรายชื่อ Expired ของ ${escapeHtml(item.site)}">
              <div class="site-mini-value">${item.expired}</div>
              <div class="site-mini-label">Expired</div>
              <div class="site-mini-pct">${expiredPct.toFixed(1)}%</div>
            </div>
          </div>
          <div class="site-summary-footer">
            <span>คลิกเพื่อดูรายละเอียด</span>
            <span class="site-summary-cta">เปิดป๊อปอัพ ›</span>
          </div>
        </div>
      `;
    }).join("");
    container.querySelectorAll(".site-summary-card").forEach((card) => {
      const clickedSite = card.getAttribute("data-site") || "";
      card.querySelectorAll(".site-mini-stat").forEach((stat) => {
        stat.addEventListener("click", (e) => {
          e.stopPropagation();
          const tab = stat.getAttribute("data-tab") || "All";
          if (clickedSite) openSiteDetailModal(clickedSite, tab);
        });
      });
      card.addEventListener("click", () => {
        if (clickedSite) openSiteDetailModal(clickedSite, "All");
      });
    });
  }
  function getFilteredEmployeesForDashboard(ignoreSite) {
    var _a, _b, _c, _d, _e, _f, _g;
    const supervisorFilter = ((_a = optEl("dashSupervisorFilter")) == null ? void 0 : _a.value) || "";
    const expireYearFilter = ((_b = optEl("dashExpireYearFilter")) == null ? void 0 : _b.value) || "";
    const expireMonthFilter = ((_c = optEl("dashExpireMonthFilter")) == null ? void 0 : _c.value) || "";
    const lineFilter = ((_d = optEl("dashLineFilter")) == null ? void 0 : _d.value) || "";
    const siteFilter = ignoreSite ? "" : (((_e = optEl("dashSiteFilter")) == null ? void 0 : _e.value) || "");
    const recertifyFilter = ((_f = optEl("dashRecertifyFilter")) == null ? void 0 : _f.value) || "";
    const positionFilter = ((_g = optEl("dashPositionFilter")) == null ? void 0 : _g.value) || "";
    return Object.values(employees).filter((emp) => {
      if (emp.deleted || emp.hidden) return false;
      const expireDate = new Date(emp.expire);
      return (!supervisorFilter || ceGetLinkedSupervisor(emp) === supervisorFilter) && (!expireYearFilter || expireDate.getFullYear().toString() === expireYearFilter) && (!expireMonthFilter || (expireDate.getMonth() + 1).toString() === expireMonthFilter) && (!lineFilter || (emp.line || emp.Line) === lineFilter) && (!siteFilter || emp.site === siteFilter) && (!recertifyFilter || emp.recertify === recertifyFilter) && (!positionFilter || ceGetLinkedPosition(emp) === positionFilter);
    });
  }
  function getExpireYearMonth(expireDate) {
    if (!expireDate) return null;
    const str = String(expireDate).trim();
    const isoMatch = /^(\d{4})-(\d{2})-(\d{2})/.exec(str);
    if (isoMatch) {
      return { year: parseInt(isoMatch[1], 10), month: parseInt(isoMatch[2], 10) };
    }
    const parsed = new Date(str);
    if (isNaN(parsed.getTime())) return null;
    return { year: parsed.getFullYear(), month: parsed.getMonth() + 1 };
  }
  function updateMonthlyExpireChart(filteredEmployees) {
    const chartContainer = el("monthlyExpireChart");
    const currentDate = /* @__PURE__ */ new Date();
    const monthlyData = [];
    for (let i = 0; i < 12; i++) {
      const targetDate = new Date(currentDate.getFullYear(), currentDate.getMonth() + i, 1);
      const year = targetDate.getFullYear();
      const month = targetDate.getMonth() + 1;
      const expiringCount = filteredEmployees.filter((emp) => {
        const ym = getExpireYearMonth(emp.expire);
        return ym && ym.year === year && ym.month === month;
      }).length;
      monthlyData.push({
        year,
        month,
        count: expiringCount,
        isCurrent: i === 0,
        label: targetDate.toLocaleDateString("en-US", { month: "short", year: "2-digit" })
      });
    }
    const total12M = monthlyData.reduce((sum, d) => sum + d.count, 0);
    const rawMax = Math.max(...monthlyData.map((d) => d.count), 0);
    const niceMax = rawMax === 0 ? 4 : Math.ceil(rawMax / 4) * 4;
    let peakIndex = -1;
    let peakCount = 0;
    monthlyData.forEach((d, idx) => {
      if (d.count > peakCount) {
        peakCount = d.count;
        peakIndex = idx;
      }
    });
    const gridLevels = [1, 0.75, 0.5, 0.25, 0];
    const gridHtml = gridLevels.map((ratio) => {
      const bottomPct = ratio * 100;
      const tickVal = Math.round(niceMax * ratio);
      return `<div class="monthly-gridline" style="bottom: ${bottomPct}%;"><span class="monthly-gridline-label">${tickVal}</span></div>`;
    }).join("");
    const colsHtml = monthlyData.map((data, idx) => {
      const isPeak = idx === peakIndex && data.count > 0;
      const pctOfAxis = data.count > 0 ? Math.max(data.count / niceMax * 100, 3) : 0;
      const pctOfTotal = total12M > 0 ? (data.count / total12M * 100).toFixed(1) : "0.0";
      let barClass = "monthly-bar";
      if (data.count === 0) barClass += " zero";
      else if (data.count > rawMax * 0.7) barClass += " high";
      else if (data.count > rawMax * 0.4) barClass += " medium";
      else barClass += " low";
      if (isPeak) barClass += " is-peak";
      const valClass = `monthly-value-badge${isPeak ? " is-peak" : ""}${data.count === 0 ? " is-zero" : ""}`;
      const valText = isPeak ? `\u2605 ${data.count}` : String(data.count);
      const delayMs = idx * 35;
      return `
        <div class="monthly-col${data.count === 0 ? " is-empty" : ""}"
             data-year="${data.year}"
             data-month="${data.month}"
             data-label="${escapeHtml(data.label)}"
             data-count="${data.count}"
             title="${escapeHtml(data.label)}: ${data.count} expiring${data.count > 0 ? " (คลิกเพื่อดูรายชื่อ)" : ""}">
          <div class="monthly-tooltip">
            <strong>${escapeHtml(data.label)}</strong>
            <div>${data.count} คน (${pctOfTotal}%)</div>
            <span>${data.count > 0 ? "คลิกดูรายชื่อ" : "ไม่มีรายการ"}</span>
          </div>
          <div class="${valClass}">${valText}</div>
          <div class="${barClass}" style="height: ${pctOfAxis.toFixed(2)}%; animation-delay: ${delayMs}ms;"></div>
        </div>
      `;
    }).join("");
    const labelsHtml = monthlyData.map((data, idx) => {
      const isPeak = idx === peakIndex && data.count > 0;
      let cls = "monthly-label";
      if (data.isCurrent) cls += " is-current";
      else if (isPeak) cls += " is-peak";
      return `<div class="${cls}">${escapeHtml(data.label)}</div>`;
    }).join("");
    const peakBadge = peakIndex >= 0
      ? `<span class="monthly-summary-pill peak">\u2605 Peak: ${escapeHtml(monthlyData[peakIndex].label)} (${peakCount})</span>`
      : "";
    chartContainer.innerHTML = `
      <div class="monthly-chart-shell">
        <div class="monthly-chart-toolbar">
          <div class="monthly-chart-badges">
            <span class="monthly-summary-pill">\u{1F4C5} รวม 12 เดือน: ${total12M} คน</span>
            ${peakBadge}
          </div>
          <div class="monthly-chart-legend">
            <span><i class="monthly-legend-dot" style="background: #ef4444;"></i>High</span>
            <span><i class="monthly-legend-dot" style="background: #f59e0b;"></i>Medium</span>
            <span><i class="monthly-legend-dot" style="background: #10b981;"></i>Low</span>
          </div>
        </div>
        <div class="monthly-chart-body">
          <div class="monthly-plot-area">
            <div class="monthly-gridlines">${gridHtml}</div>
            ${colsHtml}
          </div>
          <div class="monthly-labels-row">${labelsHtml}</div>
        </div>
        <div class="monthly-chart-hint">\u{1F4A1} คลิกที่แท่งกราฟเพื่อดูรายชื่อพนักงานที่หมดอายุในเดือนนั้น</div>
      </div>
    `;
    chartContainer.querySelectorAll(".monthly-col").forEach((col) => {
      const count = parseInt(col.getAttribute("data-count") || "0", 10);
      if (count <= 0) return;
      col.addEventListener("click", () => {
        const y = parseInt(col.getAttribute("data-year") || "0", 10);
        const m = parseInt(col.getAttribute("data-month") || "0", 10);
        const lbl = col.getAttribute("data-label") || "";
        if (y && m) openMonthlyDetailModal(y, m, lbl);
      });
    });
  }
  function updateStatusPieChart(active, expiring, expired) {
    const chartContainer = el("statusPieChart");
    const total = active + expiring + expired;
    if (total === 0) {
      chartContainer.innerHTML = '<div class="so-empty-state">ไม่มีข้อมูลสำหรับแสดงกราฟสถานะ</div>';
      return;
    }
    const activePercent = active / total * 100;
    const expiringPercent = expiring / total * 100;
    const expiredPercent = expired / total * 100;
    let healthClass = "good";
    let healthText = `\u2705 \u0E2A\u0E38\u0E02\u0E20\u0E32\u0E1E\u0E14\u0E35 \u2022 Active ${activePercent.toFixed(1)}%`;
    if (expired > 0) {
      healthClass = "bad";
      healthText = `\u{1F6A8} \u0E40\u0E23\u0E48\u0E07\u0E14\u0E48\u0E27\u0E19 \u2022 \u0E2B\u0E21\u0E14\u0E2D\u0E32\u0E22\u0E38 ${expired.toLocaleString()} \u0E04\u0E19`;
    } else if (activePercent < 75) {
      healthClass = "bad";
      healthText = `\u26A0\uFE0F \u0E40\u0E23\u0E48\u0E07\u0E14\u0E48\u0E27\u0E19 \u2022 Active ${activePercent.toFixed(1)}%`;
    } else if (expiring > 0 || activePercent < 90) {
      healthClass = "warn";
      healthText = `\u23F3 \u0E04\u0E27\u0E23\u0E15\u0E34\u0E14\u0E15\u0E32\u0E21 \u2022 \u0E43\u0E01\u0E25\u0E49\u0E2B\u0E21\u0E14\u0E2D\u0E32\u0E22\u0E38 ${expiring.toLocaleString()} \u0E04\u0E19`;
    }
    const radius = 88;
    const circumference = 2 * Math.PI * radius;
    const segments = [
      { key: "Active", label: "Active", subLabel: ">30 \u0E27\u0E31\u0E19", count: active, pct: activePercent, grad: "soGradActive", color: "#059669", cls: "active", cardCls: "st-active" },
      { key: "Expiring Soon", label: "Expiring", subLabel: "\u226430 \u0E27\u0E31\u0E19", count: expiring, pct: expiringPercent, grad: "soGradExpiring", color: "#d97706", cls: "expiring", cardCls: "st-expiring" },
      { key: "Expired", label: "Expired", subLabel: "\u0E2B\u0E21\u0E14\u0E2D\u0E32\u0E22\u0E38", count: expired, pct: expiredPercent, grad: "soGradExpired", color: "#dc2626", cls: "expired", cardCls: "st-expired" }
    ];
    const nonzeroCount = segments.filter((s) => s.count > 0).length;
    let offset = 0;
    let svgSegments = "";
    segments.forEach((seg, idx) => {
      if (seg.count <= 0) return;
      const rawLen = seg.count / total * circumference;
      const gap = nonzeroCount > 1 ? Math.min(2.6, rawLen * 0.18) : 0;
      const dashLen = Math.max(0.5, rawLen - gap);
      const delayMs = idx * 80;
      svgSegments += `<circle class="so-donut-seg seg-animate" cx="120" cy="120" r="${radius}" fill="none" stroke="url(#${seg.grad})" stroke-width="24" stroke-dasharray="${dashLen.toFixed(2)} ${circumference.toFixed(2)}" stroke-dashoffset="${(-offset).toFixed(2)}" transform="rotate(-90 120 120)" style="animation-delay: ${delayMs}ms;" data-so-status="${escapeHtml(seg.key)}" role="button" tabindex="0" aria-label="${escapeHtml(seg.label)} ${seg.count} \u0E04\u0E19 (${seg.pct.toFixed(1)}%)" />`;
      offset += rawLen;
    });
    const legendHtml = segments.map((seg) => `
      <button type="button" class="so-legend-card ${seg.cardCls}" data-so-status="${escapeHtml(seg.key)}">
        <span class="so-legend-dot ${seg.cls}"></span>
        <span class="so-legend-mid">
          <span class="so-legend-name">${escapeHtml(seg.label)} <span style="font-weight:600;color:#64748b;font-size:0.7rem;">(${escapeHtml(seg.subLabel)})</span></span>
          <span class="so-legend-bar-track"><span class="so-legend-bar-fill ${seg.cls}" style="width: ${Math.max(seg.count > 0 ? 2 : 0, seg.pct).toFixed(1)}%;"></span></span>
        </span>
        <span class="so-legend-right">
          <div class="so-legend-count">${seg.count.toLocaleString()}</div>
          <div class="so-legend-pct">${seg.pct.toFixed(1)}%</div>
        </span>
      </button>
    `).join("");
    chartContainer.innerHTML = `
      <div class="so-wrapper">
        <div class="so-top-pill ${healthClass}">${healthText}</div>
        <div class="so-donut-box" id="soDonutBox">
          <svg class="so-donut-svg" viewBox="0 0 240 240" aria-label="Status Overview Donut Chart">
            <defs>
              <linearGradient id="soGradActive" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#34d399" />
                <stop offset="100%" stop-color="#059669" />
              </linearGradient>
              <linearGradient id="soGradExpiring" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#fbbf24" />
                <stop offset="100%" stop-color="#d97706" />
              </linearGradient>
              <linearGradient id="soGradExpired" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#f87171" />
                <stop offset="100%" stop-color="#dc2626" />
              </linearGradient>
            </defs>
            <circle class="so-donut-track" cx="120" cy="120" r="${radius}" fill="none" stroke="#f1f5f9" stroke-width="24" />
            ${svgSegments}
          </svg>
          <div class="so-donut-center">
            <div class="so-center-val" id="soCenterVal">${activePercent.toFixed(1)}%</div>
            <div class="so-center-label" id="soCenterLabel">Active Rate</div>
            <div class="so-center-sub" id="soCenterSub">\u0E23\u0E27\u0E21 ${total.toLocaleString()} \u0E04\u0E19</div>
          </div>
        </div>
        <div class="so-legend-list">${legendHtml}</div>
        <div class="so-hint">\u{1F4A1} \u0E0A\u0E35\u0E49\u0E17\u0E35\u0E48\u0E27\u0E07\u0E01\u0E23\u0E32\u0E1F\u0E2B\u0E23\u0E37\u0E2D\u0E01\u0E32\u0E23\u0E4C\u0E14\u0E40\u0E1E\u0E37\u0E48\u0E2D\u0E14\u0E39\u0E04\u0E48\u0E32 \u2022 \u0E04\u0E25\u0E34\u0E01\u0E40\u0E1E\u0E37\u0E48\u0E2D\u0E14\u0E39\u0E23\u0E32\u0E22\u0E0A\u0E37\u0E48\u0E2D</div>
      </div>
    `;
    const donutBox = el("soDonutBox");
    const centerVal = el("soCenterVal");
    const centerLabel = el("soCenterLabel");
    const centerSub = el("soCenterSub");
    const segByKey = {};
    segments.forEach((s) => {
      segByKey[s.key] = s;
    });
    const setActiveHighlight = (statusKey) => {
      if (!donutBox || !centerVal || !centerLabel || !centerSub) return;
      const seg = statusKey ? segByKey[statusKey] : null;
      chartContainer.querySelectorAll("[data-so-status]").forEach((node) => {
        if (seg && node.getAttribute("data-so-status") === seg.key) {
          node.classList.add("is-hovered");
        } else {
          node.classList.remove("is-hovered");
        }
      });
      if (seg) {
        donutBox.classList.add("has-hover");
        centerVal.textContent = `${seg.pct.toFixed(1)}%`;
        centerVal.style.color = "";
        centerVal.setAttribute("data-so-color", seg.cls);
        centerLabel.textContent = seg.label;
        centerSub.textContent = `${seg.count.toLocaleString()} \u0E04\u0E19 \u2022 \u0E04\u0E25\u0E34\u0E01\u0E14\u0E39\u0E23\u0E32\u0E22\u0E0A\u0E37\u0E48\u0E2D`;
      } else {
        donutBox.classList.remove("has-hover");
        centerVal.textContent = `${activePercent.toFixed(1)}%`;
        centerVal.style.color = "";
        centerVal.removeAttribute("data-so-color");
        centerLabel.textContent = "Active Rate";
        centerSub.textContent = `\u0E23\u0E27\u0E21 ${total.toLocaleString()} \u0E04\u0E19`;
      }
    };
    chartContainer.querySelectorAll("[data-so-status]").forEach((node) => {
      const statusKey = node.getAttribute("data-so-status") || "";
      node.addEventListener("mouseenter", () => setActiveHighlight(statusKey));
      node.addEventListener("focus", () => setActiveHighlight(statusKey));
      node.addEventListener("mouseleave", () => setActiveHighlight(""));
      node.addEventListener("blur", () => setActiveHighlight(""));
      node.addEventListener("click", () => {
        if (statusKey) openStatusDetailModal(statusKey);
      });
      node.addEventListener("keydown", (evt) => {
        if (evt.key === "Enter" || evt.key === " ") {
          evt.preventDefault();
          if (statusKey) openStatusDetailModal(statusKey);
        }
      });
    });
  }
  function getSiteAlertInitials(rawName) {
    const clean = String(rawName || "").trim();
    if (!clean) return "?";
    const parts = clean.split(/\s+/).filter(Boolean);
    if (parts.length >= 2) {
      return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
    }
    return clean.slice(0, 2).toUpperCase();
  }
  function renderSiteAlertsList() {
    const alertsContainer = el("siteAlertsContainer");
    if (!alertsContainer) return;
    const allAlerts = lastSiteAlertsList || [];
    if (allAlerts.length === 0) {
      alertsContainer.innerHTML = `
      <div class="site-alerts-empty">
        <div class="site-alerts-empty-icon">\u2705</div>
        <div class="site-alerts-empty-title">\u0E44\u0E21\u0E48\u0E21\u0E35\u0E43\u0E1A\u0E23\u0E31\u0E1A\u0E23\u0E2D\u0E07\u0E17\u0E35\u0E48\u0E43\u0E01\u0E25\u0E49\u0E2B\u0E21\u0E14\u0E2D\u0E32\u0E22\u0E38</div>
        <div class="site-alerts-empty-sub">\u0E17\u0E38\u0E01\u0E23\u0E32\u0E22\u0E01\u0E32\u0E23\u0E21\u0E35\u0E2D\u0E32\u0E22\u0E38\u0E04\u0E07\u0E40\u0E2B\u0E25\u0E37\u0E2D\u0E21\u0E32\u0E01\u0E01\u0E27\u0E48\u0E32 60 \u0E27\u0E31\u0E19</div>
      </div>
    `;
      return;
    }
    const sumExp = allAlerts.reduce((acc, a) => acc + a.expired, 0);
    const sumCrit = allAlerts.reduce((acc, a) => acc + a.critical, 0);
    const sumWarn = allAlerts.reduce((acc, a) => acc + a.warning, 0);
    const filterDef = [
      { key: "all", label: `\u0E17\u0E31\u0E49\u0E07\u0E2B\u0E21\u0E14 (${allAlerts.length})` },
      { key: "expired", label: `\u0E2B\u0E21\u0E14\u0E2D\u0E32\u0E22\u0E38 (${sumExp})` },
      { key: "critical", label: `\u226410 \u0E27\u0E31\u0E19 (${sumCrit})` },
      { key: "warning", label: `11\u201360 \u0E27\u0E31\u0E19 (${sumWarn})` }
    ];
    const toolbarHtml = `
      <div class="site-alerts-toolbar">
        <div class="site-alerts-summary-chips">
          <span class="site-summary-chip">\u{1F3E2} ${allAlerts.length} \u0E44\u0E0B\u0E15\u0E4C</span>
          <span class="site-summary-chip exp">\u0E2B\u0E21\u0E14\u0E2D\u0E32\u0E22\u0E38 ${sumExp.toLocaleString()}</span>
          <span class="site-summary-chip crit">\u226410 \u0E27\u0E31\u0E19 ${sumCrit.toLocaleString()}</span>
          <span class="site-summary-chip warn">11\u201360 \u0E27\u0E31\u0E19 ${sumWarn.toLocaleString()}</span>
        </div>
        <div class="site-alerts-filters">
          ${filterDef.map((f) => `<button type="button" class="site-filter-btn${siteAlertUrgencyFilter === f.key ? " active" : ""}" data-site-filter="${f.key}">${f.label}</button>`).join("")}
        </div>
      </div>
    `;
    const filteredAlerts = allAlerts.map((alert) => {
      let visibleEmployees = alert.employees;
      if (siteAlertUrgencyFilter === "expired") {
        visibleEmployees = alert.employees.filter((emp) => calculateDaysLeft(emp.expire) < 0);
      } else if (siteAlertUrgencyFilter === "critical") {
        visibleEmployees = alert.employees.filter((emp) => {
          const d = calculateDaysLeft(emp.expire);
          return d >= 0 && d <= 10;
        });
      } else if (siteAlertUrgencyFilter === "warning") {
        visibleEmployees = alert.employees.filter((emp) => {
          const d = calculateDaysLeft(emp.expire);
          return d > 10 && d <= 60;
        });
      }
      if (visibleEmployees.length === 0) return null;
      return { alert, visibleEmployees };
    }).filter((item) => item !== null);
    let cardsHtml = "";
    if (filteredAlerts.length === 0) {
      cardsHtml = `
        <div class="site-alerts-filter-empty">
          <div class="site-alerts-filter-empty-icon">\u{1F50D}</div>
          <div class="site-alerts-filter-empty-title">\u0E44\u0E21\u0E48\u0E1E\u0E1A\u0E44\u0E0B\u0E15\u0E4C\u0E17\u0E35\u0E48\u0E15\u0E23\u0E07\u0E01\u0E31\u0E1A\u0E40\u0E07\u0E37\u0E48\u0E2D\u0E19\u0E44\u0E02\u0E15\u0E31\u0E27\u0E01\u0E23\u0E2D\u0E07</div>
          <div class="site-alerts-filter-empty-sub">\u0E01\u0E14\u0E1B\u0E38\u0E48\u0E21 &ldquo;\u0E17\u0E31\u0E49\u0E07\u0E2B\u0E21\u0E14&rdquo; \u0E40\u0E1E\u0E37\u0E48\u0E2D\u0E41\u0E2A\u0E14\u0E07\u0E17\u0E38\u0E01\u0E44\u0E0B\u0E15\u0E4C</div>
        </div>
      `;
    } else {
      cardsHtml = filteredAlerts.map(({ alert, visibleEmployees }, idx) => {
        const expPct = alert.total > 0 ? alert.expired / alert.total * 100 : 0;
        const critPct = alert.total > 0 ? alert.critical / alert.total * 100 : 0;
        const warnPct = alert.total > 0 ? alert.warning / alert.total * 100 : 0;
        const badgeCount = siteAlertUrgencyFilter === "all" ? alert.total : visibleEmployees.length;
        const miniPills = [
          alert.expired > 0 ? `<span class="site-mini-pill exp">\u0E2B\u0E21\u0E14\u0E2D\u0E32\u0E22\u0E38 ${alert.expired}</span>` : "",
          alert.critical > 0 ? `<span class="site-mini-pill crit">\u226410 \u0E27\u0E31\u0E19 ${alert.critical}</span>` : "",
          alert.warning > 0 ? `<span class="site-mini-pill warn">11\u201360 \u0E27\u0E31\u0E19 ${alert.warning}</span>` : ""
        ].filter(Boolean).join("");
        const rowsHtml = visibleEmployees.slice(0, 5).map((emp) => {
          const daysLeft = calculateDaysLeft(emp.expire);
          let tier = "warning";
          let daysText = `\u0E40\u0E2B\u0E25\u0E37\u0E2D ${daysLeft} \u0E27\u0E31\u0E19`;
          if (daysLeft < 0) {
            tier = "expired";
            daysText = `${Math.abs(daysLeft)} \u0E27\u0E31\u0E19\u0E01\u0E48\u0E2D\u0E19`;
          } else if (daysLeft === 0) {
            tier = "critical";
            daysText = "\u0E27\u0E31\u0E19\u0E19\u0E35\u0E49!";
          } else if (daysLeft <= 10) {
            tier = "critical";
          }
          const linkedName = ceGetLinkedName(emp);
          const certText = String(emp.recertify || "").trim();
          const certCls = certText ? getRecertifyClass(certText) : "";
          const lineText = String(emp.line || "").trim();
          const subParts = [];
          if (certText) subParts.push(`<span class="site-alert-cert-tag ${escapeHtml(certCls)}">${escapeHtml(certText)}</span>`);
          if (lineText) subParts.push(`<span>${escapeHtml(lineText)}</span>`);
          return `
            <div class="site-alert-item">
              <div class="site-alert-person">
                <div class="site-alert-initials ${tier}">${escapeHtml(getSiteAlertInitials(linkedName))}</div>
                <div class="site-alert-meta">
                  <div class="site-alert-name" title="${escapeHtml(linkedName)}">${escapeHtml(linkedName)}</div>
                  ${subParts.length > 0 ? `<div class="site-alert-sub">${subParts.join("")}</div>` : ""}
                </div>
              </div>
              <div class="site-alert-days ${tier}">${escapeHtml(daysText)}</div>
            </div>
          `;
        }).join("");
        let ctaText = `\u0E14\u0E39\u0E23\u0E32\u0E22\u0E25\u0E30\u0E40\u0E2D\u0E35\u0E22\u0E14 ${alert.total} \u0E04\u0E19 \u2192`;
        if (visibleEmployees.length > 5) {
          ctaText = `\u0E14\u0E39\u0E17\u0E31\u0E49\u0E07\u0E2B\u0E21\u0E14 ${alert.total} \u0E04\u0E19 (+\u0E2D\u0E35\u0E01 ${visibleEmployees.length - 5} \u0E04\u0E19) \u2192`;
        } else if (siteAlertUrgencyFilter !== "all" && alert.total > visibleEmployees.length) {
          ctaText = `\u0E14\u0E39\u0E17\u0E31\u0E49\u0E07\u0E2B\u0E21\u0E14\u0E43\u0E19\u0E44\u0E0B\u0E15\u0E4C\u0E19\u0E35\u0E49 ${alert.total} \u0E04\u0E19 \u2192`;
        }
        return `
          <div class="${alert.cardClass}" data-site-alert="${escapeHtml(alert.site)}" style="cursor: pointer; animation-delay: ${Math.min(idx * 45, 360)}ms;">
            <div class="site-alert-top">
              <div class="site-alert-header">
                <div class="site-alert-title"><span class="site-pulse-dot"></span><span>${escapeHtml(alert.site)}</span></div>
                <div class="${alert.countClass}">${badgeCount}</div>
              </div>
              <div class="site-risk-bar" aria-hidden="true">
                ${expPct > 0 ? `<div class="site-risk-seg exp" style="width: ${expPct.toFixed(1)}%;"></div>` : ""}
                ${critPct > 0 ? `<div class="site-risk-seg crit" style="width: ${critPct.toFixed(1)}%;"></div>` : ""}
                ${warnPct > 0 ? `<div class="site-risk-seg warn" style="width: ${warnPct.toFixed(1)}%;"></div>` : ""}
              </div>
              <div class="site-mini-pills">${miniPills}</div>
            </div>
            <div class="site-alert-list">${rowsHtml}</div>
            <div class="site-alert-more-btn">${ctaText}</div>
          </div>
        `;
      }).join("");
    }
    alertsContainer.innerHTML = toolbarHtml + cardsHtml;
    alertsContainer.querySelectorAll("[data-site-filter]").forEach((btn) => {
      btn.addEventListener("click", (evt) => {
        evt.stopPropagation();
        const nextFilter = btn.getAttribute("data-site-filter") || "all";
        if (nextFilter !== siteAlertUrgencyFilter) {
          siteAlertUrgencyFilter = nextFilter;
          renderSiteAlertsList();
        }
      });
    });
    alertsContainer.querySelectorAll("[data-site-alert]").forEach((card) => {
      card.addEventListener("click", () => {
        const site = card.dataset.siteAlert;
        if (site) openSiteAlertModal(site);
      });
    });
  }
  function updateSiteAlerts(filteredEmployees) {
    const siteGroups = {};
    filteredEmployees.forEach((emp) => {
      const site = emp.site || "Unknown Site";
      if (!siteGroups[site]) siteGroups[site] = [];
      siteGroups[site].push(emp);
    });
    const siteAlerts = Object.entries(siteGroups).map(([site, list]) => {
      const alertEmployees = list.filter((emp) => calculateDaysLeft(emp.expire) <= 60).sort((a, b) => calculateDaysLeft(a.expire) - calculateDaysLeft(b.expire));
      if (alertEmployees.length === 0) return null;
      const expired = alertEmployees.filter((emp) => calculateDaysLeft(emp.expire) < 0).length;
      const critical = alertEmployees.filter((emp) => {
        const days = calculateDaysLeft(emp.expire);
        return days >= 0 && days <= 10;
      }).length;
      const warning = alertEmployees.filter((emp) => {
        const days = calculateDaysLeft(emp.expire);
        return days > 10 && days <= 60;
      }).length;
      let cardClass = "site-alert-card";
      let countClass = "site-alert-count";
      if (expired > 0) {
        cardClass = "site-alert-card";
      } else if (critical > 0) {
        cardClass += " warning";
        countClass += " warning";
      } else {
        cardClass += " success";
        countClass += " success";
      }
      return { site, employees: alertEmployees, expired, critical, warning, total: alertEmployees.length, cardClass, countClass };
    }).filter((item) => item !== null).sort((a, b) => {
      if (a.expired !== b.expired) return b.expired - a.expired;
      if (a.critical !== b.critical) return b.critical - a.critical;
      return b.warning - a.warning;
    });
    siteAlertData = {};
    siteAlerts.forEach((alert) => {
      siteAlertData[alert.site] = alert.employees;
    });
    lastSiteAlertsList = siteAlerts;
    renderSiteAlertsList();
  }
  function clearDashboardFilters() {
    el("dashSupervisorFilter").value = "";
    el("dashExpireYearFilter").value = "";
    el("dashExpireMonthFilter").value = "";
    el("dashLineFilter").value = "";
    el("dashSiteFilter").value = "";
    el("dashRecertifyFilter").value = "";
    el("dashPositionFilter").value = "";
    updateDashboard();
    showNotification("\u0E25\u0E49\u0E32\u0E07\u0E15\u0E31\u0E27\u0E01\u0E23\u0E2D\u0E07\u0E41\u0E14\u0E0A\u0E1A\u0E2D\u0E23\u0E4C\u0E14\u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27", "info");
  }
  function getRecertifyClass(recertify) {
    const type = (recertify || "").toUpperCase();
    if (type === "AUTO") return "recertify-auto";
    if (type === "YEAR") return "recertify-year";
    if (type === "SECURE") return "recertify-secure";
    if (type === "OJT") return "recertify-ojt";
    return "recertify-other";
  }
  function bindPhotoClicks(container) {
    container.querySelectorAll("img[data-photo-name]").forEach((img) => {
      img.addEventListener("error", () => {
        if (img.src !== DEFAULT_AVATAR_SM) img.src = DEFAULT_AVATAR_SM;
      });
      img.addEventListener("click", () => {
        openPhotoModal(img.dataset.photoUrl || "", img.dataset.photoName || "", img.dataset.photoDetails || "");
      });
    });
  }
  function updateEmployeesTable() {
    const tbody = el("employeesTable");
    const searchTerm = el("searchInput").value.toLowerCase();
    const statusFilter = el("statusFilter").value;
    const supervisorFilter = Array.from(el("supervisorFilter").selectedOptions).map((o) => o.value).filter((v) => v !== "");
    const expireYearFilter = Array.from(el("expireYearFilter").selectedOptions).map((o) => o.value).filter((v) => v !== "");
    const expireMonthFilter = Array.from(el("expireMonthFilter").selectedOptions).map((o) => o.value).filter((v) => v !== "");
    const lineFilter = Array.from(el("lineFilter").selectedOptions).map((o) => o.value).filter((v) => v !== "");
    const siteFilter = el("siteFilter").value;
    const recertifyFilter = Array.from(el("recertifyFilter").selectedOptions).map((o) => o.value).filter((v) => v !== "");
    const positionFilter = el("positionFilter").value;
    const showDeleted = el("showDeleted").checked;
    const showHiddenEl = optEl("showHidden");
    const showHidden = Boolean(showHiddenEl && showHiddenEl.checked && hasPermission("edit_employee"));
    const filteredEmployees = Object.entries(employees).filter(([id, emp]) => {
      if (showDeleted) {
        if (!emp.deleted) return false;
      } else if (showHidden) {
        if (emp.deleted || !emp.hidden) return false;
      } else {
        if (emp.deleted || emp.hidden) return false;
        if (pendingExpireHiddenIdSet[id]) return false;
      }
      const daysLeft = calculateDaysLeft(emp.expire);
      const status = getStatus(daysLeft);
      const expireDate = new Date(emp.expire);
      const linkedEn = ceGetLinkedEn(emp);
      const linkedName = ceGetLinkedName(emp);
      const linkedGroup = ceGetLinkedGroup(emp);
      const linkedPos = ceGetLinkedPosition(emp);
      const linkedSup = ceGetLinkedSupervisor(emp);
      const matchesSearch = linkedName.toLowerCase().includes(searchTerm) || linkedEn.toLowerCase().includes(searchTerm) || Boolean(emp.en && emp.en.toLowerCase().includes(searchTerm)) || Boolean(emp.EN && emp.EN.toLowerCase().includes(searchTerm)) || linkedGroup.toLowerCase().includes(searchTerm) || linkedSup.toLowerCase().includes(searchTerm) || linkedPos.toLowerCase().includes(searchTerm);
      return matchesSearch && (!statusFilter || status === statusFilter) && (supervisorFilter.length === 0 || supervisorFilter.includes(linkedSup)) && (expireYearFilter.length === 0 || expireYearFilter.includes(expireDate.getFullYear().toString())) && (expireMonthFilter.length === 0 || expireMonthFilter.includes((expireDate.getMonth() + 1).toString())) && (lineFilter.length === 0 || lineFilter.includes(emp.line || emp.Line || "")) && (!siteFilter || emp.site === siteFilter) && (recertifyFilter.length === 0 || recertifyFilter.includes(emp.recertify || "")) && (!positionFilter || linkedPos === positionFilter);
    }).sort(([, a], [, b]) => new Date(a.expire).getTime() - new Date(b.expire).getTime());
    const countEl = el("employeeCount");
    const totalCount = filteredEmployees.length;
    const totalEmployees = Object.entries(employees).filter(([id, emp]) => {
      if (showDeleted) return Boolean(emp.deleted);
      if (showHidden) return !emp.deleted && Boolean(emp.hidden);
      return !emp.deleted && !emp.hidden && !pendingExpireHiddenIdSet[id];
    }).length;
    const pendingHiddenCount = !showDeleted && !showHidden ? Object.keys(pendingExpireHiddenIdSet).length : 0;
    const pendingNoteText = pendingHiddenCount > 0 ? ` (ซ่อนรออัปเดตวันหมดอายุ ${pendingHiddenCount} คน)` : "";
    const monthNames = ["", "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    if (searchTerm || statusFilter || supervisorFilter.length > 0 || expireYearFilter.length > 0 || expireMonthFilter.length > 0 || lineFilter.length > 0 || siteFilter || recertifyFilter.length > 0 || positionFilter) {
      const filterDetails = [];
      if (searchTerm) filterDetails.push(`Search: "${escapeHtml(searchTerm)}"`);
      if (statusFilter) filterDetails.push(`Status: ${escapeHtml(statusFilter)}`);
      if (supervisorFilter.length > 0) filterDetails.push(`Supervisor: ${escapeHtml(supervisorFilter.join(", "))}`);
      if (expireYearFilter.length > 0) filterDetails.push(`Expire Year: ${escapeHtml(expireYearFilter.join(", "))}`);
      if (expireMonthFilter.length > 0) filterDetails.push(`Expire Month: ${escapeHtml(expireMonthFilter.map((m) => monthNames[parseInt(m, 10)] || m).join(", "))}`);
      if (lineFilter.length > 0) filterDetails.push(`Line: ${escapeHtml(lineFilter.join(", "))}`);
      if (siteFilter) filterDetails.push(`Site: ${escapeHtml(siteFilter)}`);
      if (recertifyFilter.length > 0) filterDetails.push(`Recertify: ${escapeHtml(recertifyFilter.join(", "))}`);
      if (positionFilter) filterDetails.push(`Position: ${escapeHtml(positionFilter)}`);
      countEl.innerHTML = `
      <div style="font-size: 1rem; margin-bottom: 0.5rem;">
        \u0E41\u0E2A\u0E14\u0E07\u0E1C\u0E25\u0E01\u0E32\u0E23\u0E04\u0E49\u0E19\u0E2B\u0E32: <strong>${totalCount}</strong> \u0E04\u0E19 \u0E08\u0E32\u0E01\u0E17\u0E31\u0E49\u0E07\u0E2B\u0E21\u0E14 <strong>${totalEmployees}</strong> \u0E04\u0E19${showHidden ? " (\u0E17\u0E35\u0E48\u0E0B\u0E48\u0E2D\u0E19\u0E44\u0E27\u0E49)" : pendingNoteText}
      </div>
      <div style="font-size: 0.85rem; color: #6b7280; line-height: 1.4;">
        ${filterDetails.join(" | ")}
      </div>
    `;
    } else {
      countEl.textContent = showHidden ? `\u0E08\u0E33\u0E19\u0E27\u0E19\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19\u0E17\u0E35\u0E48\u0E0B\u0E48\u0E2D\u0E19\u0E44\u0E27\u0E49: ${totalCount} \u0E04\u0E19` : `\u0E08\u0E33\u0E19\u0E27\u0E19\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19\u0E17\u0E31\u0E49\u0E07\u0E2B\u0E21\u0E14: ${totalCount} \u0E04\u0E19${pendingNoteText}`;
    }
    const totalPages = Math.ceil(filteredEmployees.length / itemsPerPage);
    const startIndex = (employeesPage - 1) * itemsPerPage;
    const paginatedEmployees = filteredEmployees.slice(startIndex, startIndex + itemsPerPage);
    const hideIconSvg = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
    const unhideIconSvg = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    tbody.innerHTML = paginatedEmployees.map(([id, emp]) => {
      const daysLeft = calculateDaysLeft(emp.expire);
      const status = getStatus(daysLeft);
      const statusClass = status.toLowerCase().replace(" ", "-");
      const isUrgent = daysLeft <= 10;
      const isHidden = Boolean(emp.hidden) && !emp.deleted;
      const photoUrl = sanitizeImageUrl(emp.picture, DEFAULT_AVATAR_SM);
      const enVal = ceGetLinkedEn(emp) || "-";
      const enTitle = ceGetLinkedEnTitle(emp);
      const nameVal = ceGetLinkedName(emp);
      const nameTitle = ceGetLinkedNameTitle(emp);
      const groupVal = ceGetLinkedGroup(emp);
      const groupTitle = ceGetLinkedGroupTitle(emp);
      const posVal = ceGetLinkedPosition(emp);
      const posTitle = ceGetLinkedPositionTitle(emp);
      const supVal = ceGetLinkedSupervisor(emp) || "-";
      const supTitle = ceGetLinkedSupervisorTitle(emp);
      const details = `${enVal} | ${posVal} | ${supVal}`;
      const pendingInfo = !emp.deleted && !isHidden ? pendingExpireByEmpId[id] : null;
      const pendingTag = pendingInfo
        ? `<div><button type="button" class="pending-expire-row-tag" data-pending-emp="${escapeHtml(id)}" title="สอบผ่านครบ ${escapeHtml(String(pendingInfo.passed))}/${escapeHtml(String(pendingInfo.total))} วิชา (${escapeHtml(pendingInfo.cycleLabel || pendingInfo.recertify || "")}) · คลิกเพื่ออัปเดตวันหมดอายุ">✓ ผ่านครบ · รออัปเดต</button></div>`
        : "";
      return `
        <tr class="${emp.deleted ? "deleted-row" : isHidden ? "hidden-row" : ""} ${isUrgent ? "urgent-expiry" : ""}">
          <td>
            <img src="${escapeHtml(photoUrl)}"
                 alt="${escapeHtml(nameVal)}"
                 class="employee-photo"
                 referrerpolicy="no-referrer"
                 data-photo-url="${escapeHtml(emp.picture ? photoUrl : "")}"
                 data-photo-name="${escapeHtml(nameVal)}"
                 data-photo-details="${escapeHtml(details)}">
          </td>
          <td${enTitle ? ` title="${escapeHtml(enTitle)}"` : ""}>${escapeHtml(enVal)}</td>
          <td${nameTitle ? ` title="${escapeHtml(nameTitle)}"` : ""}>${escapeHtml(nameVal)}${isHidden ? '<span class="hidden-badge">Hidden</span>' : ""}</td>
          <td${groupTitle ? ` title="${escapeHtml(groupTitle)}"` : ""}>${escapeHtml(groupVal)}</td>
          <td${posTitle ? ` title="${escapeHtml(posTitle)}"` : ""}>${escapeHtml(posVal)}</td>
          <td>${escapeHtml(formatDate(emp.doh || emp.dohEmploy))}</td>
          <td${supTitle ? ` title="${escapeHtml(supTitle)}"` : ""}>${escapeHtml(supVal)}</td>
          <td>${escapeHtml(emp.site)}</td>
          <td>${escapeHtml(emp.line || emp.Line || "-")}</td>
          <td><span class="${getRecertifyClass(emp.recertify)}">${escapeHtml(emp.recertify)}</span></td>
          <td>${escapeHtml(formatDate(emp.expire))}${pendingTag}</td>
          <td>${daysLeft}</td>
          <td><span class="status-badge status-${statusClass}">${escapeHtml(status)}</span></td>
          <td>
            <div class="action-buttons">
              ${emp.deleted ? `<button class="btn btn-success btn-sm" data-action="restore" data-id="${escapeHtml(id)}">Restore</button>
                     <button class="btn btn-danger btn-sm" data-action="perm-delete" data-id="${escapeHtml(id)}" style="background: #7f1d1d;">Delete</button>` : `<button class="btn btn-sm" data-action="edit" data-id="${escapeHtml(id)}">Edit</button>
                     <button class="btn btn-danger btn-sm" data-action="delete" data-id="${escapeHtml(id)}">Delete</button>
                     ${isHidden ? `<button type="button" class="btn btn-sm btn-unhide" data-action="unhide" data-id="${escapeHtml(id)}" title="\u0E41\u0E2A\u0E14\u0E07\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19" aria-label="\u0E41\u0E2A\u0E14\u0E07\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19">${unhideIconSvg}</button>` : `<button type="button" class="btn btn-sm btn-hide" data-action="hide" data-id="${escapeHtml(id)}" title="\u0E0B\u0E48\u0E2D\u0E19\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19" aria-label="\u0E0B\u0E48\u0E2D\u0E19\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19">${hideIconSvg}</button>`}`}
            </div>
          </td>
        </tr>
      `;
    }).join("");
    bindPhotoClicks(tbody);
    tbody.querySelectorAll("button[data-action]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const id = btn.dataset.id || "";
        const action = btn.dataset.action;
        if (action === "edit") editEmployee(id);
        else if (action === "delete") void deleteEmployee(id);
        else if (action === "hide") void toggleHideEmployee(id, true);
        else if (action === "unhide") void toggleHideEmployee(id, false);
        else if (action === "restore") void restoreEmployee(id);
        else if (action === "perm-delete") void permanentDeleteEmployee(id);
      });
    });
    tbody.querySelectorAll("button[data-pending-emp]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const pid = btn.getAttribute("data-pending-emp") || "";
        if (!pid) return;
        if (hasPermission("edit_employee")) openPendingExpireEdit(pid);
        else openPendingExpireModal();
      });
    });
    renderPagination("employeesPagination", employeesPage, totalPages, (page) => {
      employeesPage = page;
      updateEmployeesTable();
    });
    updateTableActionButtons();
  }
  function renderPagination(containerId, current, totalPages, onChange) {
    const pagination = el(containerId);
    if (totalPages <= 1) {
      pagination.innerHTML = "";
      return;
    }
    let html = `<button ${current === 1 ? "disabled" : ""} data-page="${current - 1}">Previous</button>`;
    for (let i = 1; i <= totalPages; i++) {
      if (i === current || i === 1 || i === totalPages || i >= current - 2 && i <= current + 2) {
        html += `<button class="${i === current ? "active" : ""}" data-page="${i}">${i}</button>`;
      } else if (i === current - 3 || i === current + 3) {
        html += "<span>...</span>";
      }
    }
    html += `<button ${current === totalPages ? "disabled" : ""} data-page="${current + 1}">Next</button>`;
    pagination.innerHTML = html;
    pagination.querySelectorAll("button[data-page]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const page = Number(btn.dataset.page);
        if (Number.isInteger(page) && page >= 1 && page <= totalPages) onChange(page);
      });
    });
  }
  function closeAllMultiDropdowns() {
    document.querySelectorAll(".multi-dropdown.open").forEach((elWrap) => {
      elWrap.classList.remove("open");
      const bt = elWrap.querySelector(".multi-dropdown-toggle");
      if (bt) bt.setAttribute("aria-expanded", "false");
    });
  }
  function updateMultiDropdownLabel(wrapper) {
    const selectId = wrapper.getAttribute("data-multi-id");
    const select = selectId ? optEl(selectId) : null;
    const labelEl = wrapper.querySelector(".multi-dropdown-label");
    if (!select || !labelEl) return;
    const placeholder = wrapper.getAttribute("data-placeholder") || "All";
    const selected = Array.from(select.options).filter((o) => o.selected && o.value !== "").map((o) => o.textContent || o.value);
    if (selected.length === 0) {
      labelEl.textContent = placeholder;
      labelEl.classList.remove("has-selection");
    } else if (selected.length === 1) {
      labelEl.textContent = selected[0];
      labelEl.classList.add("has-selection");
    } else {
      labelEl.textContent = `\u0E40\u0E25\u0E37\u0E2D\u0E01 ${selected.length} \u0E23\u0E32\u0E22\u0E01\u0E32\u0E23`;
      labelEl.classList.add("has-selection");
    }
  }
  function syncMultiDropdown(id) {
    const wrapper = document.querySelector(`.multi-dropdown[data-multi-id="${id}"]`);
    const select = optEl(id);
    if (!wrapper || !select) return;
    const listEl = wrapper.querySelector(".multi-dropdown-list");
    const searchInput = wrapper.querySelector(".multi-dropdown-search");
    const keyword = searchInput ? searchInput.value.trim().toLowerCase() : "";
    if (!listEl) return;
    listEl.innerHTML = "";
    let shown = 0;
    Array.from(select.options).forEach((opt) => {
      if (!opt.value) return;
      const text = opt.textContent || opt.value;
      if (keyword && !text.toLowerCase().includes(keyword)) return;
      shown++;
      const item = document.createElement("label");
      item.className = "multi-dropdown-item";
      const cb = document.createElement("input");
      cb.type = "checkbox";
      cb.checked = opt.selected;
      cb.addEventListener("change", () => {
        opt.selected = cb.checked;
        updateMultiDropdownLabel(wrapper);
        select.dispatchEvent(new Event("change", { bubbles: true }));
      });
      const span = document.createElement("span");
      span.textContent = text;
      span.title = text;
      item.appendChild(cb);
      item.appendChild(span);
      listEl.appendChild(item);
    });
    if (shown === 0) {
      const empty = document.createElement("div");
      empty.className = "multi-dropdown-empty";
      empty.textContent = "\u0E44\u0E21\u0E48\u0E1E\u0E1A\u0E23\u0E32\u0E22\u0E01\u0E32\u0E23";
      listEl.appendChild(empty);
    }
    updateMultiDropdownLabel(wrapper);
  }
  function initMultiDropdowns() {
    document.querySelectorAll(".multi-dropdown").forEach((wrapper) => {
      const toggle = wrapper.querySelector(".multi-dropdown-toggle");
      const menu = wrapper.querySelector(".multi-dropdown-menu");
      const searchInput = wrapper.querySelector(".multi-dropdown-search");
      const selectId = wrapper.getAttribute("data-multi-id");
      const select = selectId ? optEl(selectId) : null;
      if (toggle) {
        toggle.addEventListener("click", (e) => {
          e.stopPropagation();
          const isOpen = wrapper.classList.contains("open");
          closeAllMultiDropdowns();
          if (!isOpen) {
            wrapper.classList.add("open");
            toggle.setAttribute("aria-expanded", "true");
            if (searchInput) searchInput.focus();
          }
        });
      }
      if (menu) {
        menu.addEventListener("click", (e) => e.stopPropagation());
      }
      if (searchInput && selectId) {
        searchInput.addEventListener("input", () => syncMultiDropdown(selectId));
      }
      wrapper.querySelectorAll(".multi-dropdown-action").forEach((btn) => {
        btn.addEventListener("click", () => {
          if (!select || !selectId) return;
          const act = btn.getAttribute("data-md-action");
          const kw = searchInput ? searchInput.value.trim().toLowerCase() : "";
          Array.from(select.options).forEach((opt) => {
            if (!opt.value) return;
            if (act === "all") {
              if (!kw || (opt.textContent || opt.value).toLowerCase().includes(kw)) {
                opt.selected = true;
              }
            } else {
              opt.selected = false;
            }
          });
          syncMultiDropdown(selectId);
          select.dispatchEvent(new Event("change", { bubbles: true }));
        });
      });
    });
    document.addEventListener("click", closeAllMultiDropdowns);
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        const openInsideAllHist = document.querySelector("#allEditHistoryModal .multi-dropdown.open");
        closeAllMultiDropdowns();
        if (openInsideAllHist) return;
        const alertModal = optEl("siteAlertModal");
        if (alertModal && alertModal.classList.contains("active")) closeSiteAlertModal();
        const empHistModal = optEl("employeeHistoryModal");
        if (empHistModal && empHistModal.classList.contains("active")) {
          closeEmployeeEditHistoryModal();
          return;
        }
        const allHistModal = optEl("allEditHistoryModal");
        if (allHistModal && allHistModal.classList.contains("active")) {
          closeAllEditHistoryModal();
          return;
        }
        const ceSubModal = optEl("ceSubListModal");
        if (ceSubModal && ceSubModal.classList.contains("active")) {
          closeCeSubListModal();
          return;
        }
        const ceCertModal = optEl("ceCertListModal");
        if (ceCertModal && ceCertModal.classList.contains("active")) {
          closeCeCertListModal();
          return;
        }
        const ceModal = optEl("companyEmpModal");
        if (ceModal && ceModal.classList.contains("active")) closeCompanyEmpModal();
        ceCloseMultiDropdowns("");
      }
    });
  }
  function populateDropdowns() {
    const activeEmps = Object.values(employees).filter((emp) => !emp.deleted && !emp.hidden);
    const uniqueSorted = (values) => [...new Set(values.filter((v) => Boolean(v)))].sort();
    const supervisors = uniqueSorted(activeEmps.map((emp) => ceGetLinkedSupervisor(emp)));
    const groupsFromEmployees = uniqueSorted(activeEmps.map((emp) => ceGetLinkedGroup(emp)));
    const linesFromEmployees = uniqueSorted(activeEmps.map((emp) => emp.line || emp.Line));
    const sitesFromEmployees = uniqueSorted(activeEmps.map((emp) => emp.site));
    const positionsFromEmployees = uniqueSorted(activeEmps.map((emp) => ceGetLinkedPosition(emp)));
    const recertifyFromEmployees = uniqueSorted(activeEmps.map((emp) => emp.recertify));
    const allGroups = groupsFromEmployees.length > 0 ? groupsFromEmployees : lists.groups || [];
    const allPositions = positionsFromEmployees.length > 0 ? positionsFromEmployees : lists.positions || [];
    const allLines = linesFromEmployees.length > 0 ? linesFromEmployees : lists.lines || [];
    const allSites = sitesFromEmployees.length > 0 ? sitesFromEmployees : lists.sites || [];
    const allRecertifyTypes = recertifyFromEmployees.length > 0 ? recertifyFromEmployees : lists.recertifyTypes || [];
    const expireYears = [
      ...new Set(activeEmps.filter((emp) => emp.expire).map((emp) => String(new Date(emp.expire).getFullYear())))
    ].sort((a, b) => Number(a) - Number(b));
    const fillSelect = (id, options, label) => {
      const select = optEl(id);
      if (!select) return;
      const currentValues = select.multiple ? Array.from(select.selectedOptions).map((o) => o.value) : [select.value];
      select.innerHTML = select.multiple ? "" : `<option value="">All ${escapeHtml(label)}</option>`;
      options.forEach((opt) => {
        const optionEl = document.createElement("option");
        optionEl.value = opt;
        optionEl.textContent = opt;
        if (currentValues.includes(opt)) optionEl.selected = true;
        select.appendChild(optionEl);
      });
      syncMultiDropdown(id);
    };
    fillSelect("supervisorFilter", supervisors, "Supervisors");
    fillSelect("lineFilter", linesFromEmployees, "Lines");
    fillSelect("siteFilter", sitesFromEmployees, "Sites");
    fillSelect("recertifyFilter", allRecertifyTypes, "Types");
    fillSelect("positionFilter", allPositions, "Positions");
    fillSelect("expireYearFilter", expireYears, "Years");
    syncMultiDropdown("expireMonthFilter");
    fillSelect("expireSupervisorFilter", supervisors, "Supervisors");
    fillSelect("expireLineFilter", linesFromEmployees, "Lines");
    fillSelect("expireSiteFilter", sitesFromEmployees, "Sites");
    fillSelect("expireRecertifyFilter", allRecertifyTypes, "Types");
    fillSelect("expirePositionFilter", allPositions, "Positions");
    fillSelect("expireExpireYearFilter", expireYears, "Years");
    syncMultiDropdown("expireExpireMonthFilter");
    fillSelect("dashSupervisorFilter", supervisors, "Supervisors");
    fillSelect("dashLineFilter", linesFromEmployees, "Lines");
    fillSelect("dashSiteFilter", sitesFromEmployees, "Sites");
    fillSelect("dashRecertifyFilter", allRecertifyTypes, "Types");
    fillSelect("dashPositionFilter", allPositions, "Positions");
    fillSelect("dashExpireYearFilter", expireYears, "Years");
    const fillDatalist = (id, options) => {
      const datalist = optEl(id);
      if (!datalist) return;
      datalist.innerHTML = "";
      options.forEach((opt) => {
        const optionEl = document.createElement("option");
        optionEl.value = opt;
        datalist.appendChild(optionEl);
      });
    };
    fillDatalist("groupList", allGroups);
    fillDatalist("positionList", allPositions);
    fillDatalist("lineList", allLines);
    fillDatalist("siteList", allSites);
    fillDatalist("supervisorList", supervisors);
    fillDatalist("recertifyList", allRecertifyTypes);
  }
  function applyEmployeeMutation(res, removeId) {
    if (!res || typeof res.version !== "number" || (!removeId && (!res.id || !res.employee))) {
      return fetchSections(["employees", "logs"]);
    }
    lastKnownVersion = res.version;
    if (removeId) {
      delete employees[removeId];
      if (pendingExpireHiddenIdSet[removeId]) {
        delete pendingExpireHiddenIdSet[removeId];
      }
      if (pendingExpireByEmpId[removeId]) {
        applyPendingExpireItems(pendingExpireItems.filter((it) => it && it.empId !== removeId));
      }
    } else if (res.id && res.employee) {
      employees[res.id] = res.employee;
      const pend = pendingExpireByEmpId[res.id];
      const expUpd = Number(res.employee.expireUpdatedAt || 0);
      if (res.employee.deleted || res.employee.hidden || (pend && expUpd > 0 && expUpd >= Number(pend.passedAt || 0)) || (!pend && pendingExpireHiddenIdSet[res.id] && expUpd > 0)) {
        delete pendingExpireHiddenIdSet[res.id];
        if (pend) {
          applyPendingExpireItems(pendingExpireItems.filter((it) => it && it.empId !== res.id));
        }
      }
    }
    if (res.log && res.log.id && res.log.entry) {
      logs[res.log.id] = res.log.entry;
    }
    populateDropdowns();
    updateDashboard();
    updateEmployeesTable();
    updateExpireTable();
    updateLogsTable();
    updateLogFilters();
    void loadPendingExpireList();
    return Promise.resolve();
  }
  async function saveEmployee(employeeData) {
    const permissionAction = editingEmployee ? "edit_employee" : "add_employee";
    if (!checkPermissionAndShow(permissionAction)) return;
    if (!editingEmployee) {
      const existingEmployee = Object.entries(employees).find(
        ([, emp]) => !emp.deleted && (emp.en === employeeData.en || emp.EN === employeeData.en)
      );
      if (existingEmployee) {
        const confirmDuplicate = await showModernConfirm(
          `\u0E1E\u0E1A EN ${employeeData.en} \u0E43\u0E19\u0E23\u0E30\u0E1A\u0E1A\u0E2D\u0E22\u0E39\u0E48\u0E41\u0E25\u0E49\u0E27 (${existingEmployee[1].name})
\u0E04\u0E38\u0E13\u0E15\u0E49\u0E2D\u0E07\u0E01\u0E32\u0E23\u0E40\u0E1E\u0E34\u0E48\u0E21\u0E0B\u0E49\u0E33\u0E2B\u0E23\u0E37\u0E2D\u0E44\u0E21\u0E48?`,
          "\u0E40\u0E1E\u0E34\u0E48\u0E21\u0E0B\u0E49\u0E33",
          "\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01",
          "warning"
        );
        if (!confirmDuplicate) return;
      }
    }
    const action = editingEmployee ? "\u0E41\u0E01\u0E49\u0E44\u0E02" : "\u0E40\u0E1E\u0E34\u0E48\u0E21";
    const confirmed = await showModernConfirm(
      `\u0E04\u0E38\u0E13\u0E41\u0E19\u0E48\u0E43\u0E08\u0E2B\u0E23\u0E37\u0E2D\u0E44\u0E21\u0E48\u0E17\u0E35\u0E48\u0E08\u0E30${action}\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19 ${employeeData.name}?`,
      action === "\u0E40\u0E1E\u0E34\u0E48\u0E21" ? "\u0E40\u0E1E\u0E34\u0E48\u0E21\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25" : "\u0E1A\u0E31\u0E19\u0E17\u0E36\u0E01\u0E01\u0E32\u0E23\u0E41\u0E01\u0E49\u0E44\u0E02",
      "\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01"
    );
    if (!confirmed) return;
    try {
      let res;
      if (editingEmployee) {
        res = await apiRequest(`/api/employees/${encodeURIComponent(editingEmployee)}`, {
          method: "PUT",
          body: JSON.stringify(employeeData)
        });
      } else {
        res = await apiRequest("/api/employees", {
          method: "POST",
          body: JSON.stringify(employeeData)
        });
      }
      await applyEmployeeMutation(res, null);
      showNotification(`${action}\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19 ${employeeData.name} \u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27`, "success");
      closeEmployeeModal();
    } catch (err) {
      const msg = err instanceof Error ? err.message : "\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E1A\u0E31\u0E19\u0E17\u0E36\u0E01\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19\u0E44\u0E14\u0E49";
      showNotification(msg, "error");
    }
  }
  async function deleteEmployee(id) {
    if (!checkPermissionAndShow("delete_employee")) return;
    const emp = employees[id];
    if (!emp) return;
    if (!await showModernConfirm(`\u0E04\u0E38\u0E13\u0E41\u0E19\u0E48\u0E43\u0E08\u0E2B\u0E23\u0E37\u0E2D\u0E44\u0E21\u0E48\u0E17\u0E35\u0E48\u0E08\u0E30\u0E25\u0E1A\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19 ${emp.name}?`, "\u0E25\u0E1A\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25", "\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01", "danger")) return;
    try {
      const res = await apiRequest(`/api/employees/${encodeURIComponent(id)}/delete`, { method: "POST" });
      await applyEmployeeMutation(res, null);
      showNotification(`\u0E25\u0E1A\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19 ${emp.name} \u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27`, "success");
    } catch (e) {
      showNotification("\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E25\u0E1A\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19\u0E44\u0E14\u0E49", "error");
    }
  }
  async function toggleHideEmployee(id, hide) {
    if (!checkPermissionAndShow("edit_employee")) return;
    const emp = employees[id];
    if (!emp) return;
    const verb = hide ? "\u0E0B\u0E48\u0E2D\u0E19" : "\u0E41\u0E2A\u0E14\u0E07";
    const msg = hide ? `\u0E04\u0E38\u0E13\u0E15\u0E49\u0E2D\u0E07\u0E01\u0E32\u0E23\u0E0B\u0E48\u0E2D\u0E19\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19 ${emp.name} \u0E2B\u0E23\u0E37\u0E2D\u0E44\u0E21\u0E48?
(\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19\u0E08\u0E30\u0E44\u0E21\u0E48\u0E41\u0E2A\u0E14\u0E07\u0E43\u0E19\u0E2B\u0E19\u0E49\u0E32\u0E2B\u0E25\u0E31\u0E01, Dashboard \u0E41\u0E25\u0E30\u0E2B\u0E19\u0E49\u0E32 Expire)` : `\u0E04\u0E38\u0E13\u0E15\u0E49\u0E2D\u0E07\u0E01\u0E32\u0E23\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01\u0E01\u0E32\u0E23\u0E0B\u0E48\u0E2D\u0E19\u0E41\u0E25\u0E30\u0E41\u0E2A\u0E14\u0E07\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19 ${emp.name} \u0E2D\u0E35\u0E01\u0E04\u0E23\u0E31\u0E49\u0E07\u0E2B\u0E23\u0E37\u0E2D\u0E44\u0E21\u0E48?`;
    if (!await showModernConfirm(msg, `${verb}\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19`, "\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01", hide ? "warning" : "success")) return;
    try {
      const res = await apiRequest(`/api/employees/${encodeURIComponent(id)}/hide`, {
        method: "POST",
        body: JSON.stringify({ hidden: hide })
      });
      await applyEmployeeMutation(res, null);
      showNotification(`${verb}\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19 ${emp.name} \u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27`, "success");
    } catch (err) {
      const errMsg = err instanceof Error ? err.message : `\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16${verb}\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19\u0E44\u0E14\u0E49`;
      showNotification(errMsg, "error");
    }
  }
  async function restoreEmployee(id) {
    if (!checkPermissionAndShow("restore_employee")) return;
    const emp = employees[id];
    if (!emp) return;
    if (!await showModernConfirm(`\u0E04\u0E38\u0E13\u0E15\u0E49\u0E2D\u0E07\u0E01\u0E32\u0E23\u0E01\u0E39\u0E49\u0E04\u0E37\u0E19\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19 ${emp.name} \u0E2B\u0E23\u0E37\u0E2D\u0E44\u0E21\u0E48?`, "\u0E01\u0E39\u0E49\u0E04\u0E37\u0E19\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25", "\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01", "success")) return;
    try {
      const res = await apiRequest(`/api/employees/${encodeURIComponent(id)}/restore`, { method: "POST" });
      await applyEmployeeMutation(res, null);
      showNotification(`\u0E01\u0E39\u0E49\u0E04\u0E37\u0E19\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19 ${emp.name} \u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27`, "success");
    } catch (e) {
      showNotification("\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E01\u0E39\u0E49\u0E04\u0E37\u0E19\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19\u0E44\u0E14\u0E49", "error");
    }
  }
  async function permanentDeleteEmployee(id) {
    if (!checkPermissionAndShow("delete_employee")) return;
    const employee = employees[id];
    if (!employee) return;
    const confirmMessage = `\u26A0\uFE0F \u0E04\u0E33\u0E40\u0E15\u0E37\u0E2D\u0E19: \u0E01\u0E32\u0E23\u0E25\u0E1A\u0E16\u0E32\u0E27\u0E23

\u0E04\u0E38\u0E13\u0E15\u0E49\u0E2D\u0E07\u0E01\u0E32\u0E23\u0E25\u0E1A\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19 ${employee.name} \u0E2D\u0E2D\u0E01\u0E08\u0E32\u0E01\u0E23\u0E30\u0E1A\u0E1A\u0E16\u0E32\u0E27\u0E23\u0E2B\u0E23\u0E37\u0E2D\u0E44\u0E21\u0E48?

\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E17\u0E35\u0E48\u0E25\u0E1A\u0E41\u0E25\u0E49\u0E27\u0E08\u0E30\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E01\u0E39\u0E49\u0E04\u0E37\u0E19\u0E44\u0E14\u0E49\u0E2D\u0E35\u0E01`;
    if (!await showModernConfirm(confirmMessage, "\u0E25\u0E1A\u0E16\u0E32\u0E27\u0E23", "\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01", "danger")) return;
    try {
      const res = await apiRequest(`/api/employees/${encodeURIComponent(id)}`, { method: "DELETE" });
      await applyEmployeeMutation(res, id);
      showNotification(`\u0E25\u0E1A\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19 ${employee.name} \u0E2D\u0E2D\u0E01\u0E08\u0E32\u0E01\u0E23\u0E30\u0E1A\u0E1A\u0E16\u0E32\u0E27\u0E23\u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27`, "success");
    } catch (e) {
      showNotification("\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E25\u0E1A\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19\u0E16\u0E32\u0E27\u0E23\u0E44\u0E14\u0E49", "error");
    }
  }
  function editEmployee(id) {
    if (!checkPermissionAndShow("edit_employee")) return;
    const emp = employees[id];
    if (!emp) return;
    editingEmployee = id;
    el("employeeModalTitle").textContent = "Edit Employee";
    el("empEN").value = ceGetLinkedEn(emp);
    el("empName").value = ceGetLinkedName(emp);
    const pictureUrl = emp.picture || "";
    let pictureDigits = "";
    const match = pictureUrl.match(/\/(\d{6})\.jpg$/);
    if (match) pictureDigits = match[1];
    el("empPicture").value = pictureDigits;
    el("empGroup").value = ceGetLinkedGroup(emp);
    el("empPosition").value = ceGetLinkedPosition(emp);
    el("empSupervisor").value = ceGetLinkedSupervisor(emp);
    el("empLine").value = emp.line || emp.Line || "";
    el("empSite").value = emp.site;
    el("empRecertify").value = emp.recertify;
    el("empDohEmploy").value = emp.doh || emp.dohEmploy || "";
    el("empExpire").value = emp.expire;
    const preview = el("picturePreview");
    const previewImage = el("previewImage");
    const urlDisplay = el("pictureUrlDisplay");
    if (pictureDigits) {
      urlDisplay.textContent = `Full URL: ${pictureUrl}`;
      previewImage.src = sanitizeImageUrl(pictureUrl, "");
      preview.style.display = "block";
      previewImage.onerror = () => {
        preview.style.display = "none";
        urlDisplay.textContent = `Full URL: ${pictureUrl} (Image not found)`;
      };
    } else {
      preview.style.display = "none";
      urlDisplay.textContent = "";
    }
    el("recertificationUpdateSection").style.display = "block";
    const today = (/* @__PURE__ */ new Date()).toISOString().split("T")[0];
    el("startDateDisplay").textContent = `Start Date: Today (${today})`;
    el("startFromToday").checked = true;
    el("customStartDateGroup").style.display = "none";
    updateRecertificationButtons();
    const histBtn = optEl("empEditHistoryBtn");
    const histCountEl = optEl("empEditHistoryCount");
    if (histBtn) histBtn.style.display = "inline-flex";
    if (histCountEl) histCountEl.textContent = String(getEmployeeHistoryLogs(emp).length);
    el("employeeModal").classList.add("active");
  }
  function openAddEmployeeModal() {
    if (!checkPermissionAndShow("add_employee")) return;
    editingEmployee = null;
    el("employeeModalTitle").textContent = "Add Employee";
    const histBtnAdd = optEl("empEditHistoryBtn");
    const histCountAdd = optEl("empEditHistoryCount");
    if (histBtnAdd) histBtnAdd.style.display = "none";
    if (histCountAdd) histCountAdd.textContent = "0";
    el("employeeForm").reset();
    el("picturePreview").style.display = "none";
    el("pictureUrlDisplay").textContent = "";
    el("calculatedExpire").style.display = "none";
    el("expireDateMode").value = "manual";
    el("recertificationUpdateSection").style.display = "none";
    el("enNotification").style.display = "none";
    const cBtnOpen = optEl("companyAutoFillBtn");
    if (cBtnOpen) cBtnOpen.style.display = "none";
    lastCompanyLookupData = null;
    companyLookupSeq++;
    if (companyLookupTimer) window.clearTimeout(companyLookupTimer);
    toggleExpireDateMode();
    el("employeeModal").classList.add("active");
  }
  function closeEmployeeModal() {
    closeEmployeeEditHistoryModal();
    el("employeeModal").classList.remove("active");
    const histBtnClose = optEl("empEditHistoryBtn");
    const histCountClose = optEl("empEditHistoryCount");
    if (histBtnClose) histBtnClose.style.display = "none";
    if (histCountClose) histCountClose.textContent = "0";
    el("picturePreview").style.display = "none";
    el("pictureUrlDisplay").textContent = "";
    el("calculatedExpire").style.display = "none";
    el("expireDateMode").value = "manual";
    el("enNotification").style.display = "none";
    const cBtnClose = optEl("companyAutoFillBtn");
    if (cBtnClose) cBtnClose.style.display = "none";
    lastCompanyLookupData = null;
    companyLookupSeq++;
    if (companyLookupTimer) window.clearTimeout(companyLookupTimer);
    el("recertificationUpdateSection").style.display = "none";
    el("recertificationPreview").style.display = "none";
    toggleExpireDateMode();
    editingEmployee = null;
    existingEmployeeData = null;
  }
  var empHistoryFilter = "all";
  var empHistoryTargetId = null;
  var EMP_HIST_ALLOWED_TYPES = {
    ADD: true,
    EDIT: true,
    HIDE: true,
    UNHIDE: true,
    DELETE: true,
    RESTORE: true,
    PERMANENT_DELETE: true
  };
  var EMP_HIST_FIELD_LABELS = {
    en: "E/N",
    name: "Full Name",
    group: "Group",
    position: "Position",
    supervisor: "Supervisor",
    line: "Line",
    site: "Site",
    recertify: "Recertify",
    doh: "DOH",
    expire: "Expire Date",
    picture: "Picture"
  };
  var EMP_HIST_TYPE_NOTES = {
    ADD: "เพิ่มข้อมูลพนักงานเข้าระบบ",
    HIDE: "ซ่อนข้อมูลพนักงานจากตารางหลัก",
    UNHIDE: "ยกเลิกการซ่อนข้อมูลพนักงาน",
    DELETE: "ย้ายพนักงานไปรายการที่ลบ (Soft Delete)",
    RESTORE: "กู้คืนข้อมูลพนักงานกลับมาใช้งาน",
    PERMANENT_DELETE: "ลบข้อมูลพนักงานออกจากระบบถาวร"
  };
  function getEmployeeHistoryLogs(emp) {
    if (!emp || !logs) return [];
    const targetEn = String(ceGetLinkedEn(emp) || emp.en || emp.EN || "").trim().toUpperCase();
    const targetName = String(ceGetLinkedName(emp) || emp.name || "").trim().toLowerCase();
    const matched = [];
    Object.values(logs).forEach((log) => {
      if (!log || !log.type || !EMP_HIST_ALLOWED_TYPES[log.type]) return;
      const p = log.payload || {};
      const logEn = String(p.EN || p.en || "").trim().toUpperCase();
      const logName = String(p.employee || "").trim().toLowerCase();
      const enChange = log.changes && log.changes.en ? log.changes.en : null;
      const fromEn = enChange && enChange.from ? String(enChange.from).trim().toUpperCase() : "";
      const toEn = enChange && enChange.to ? String(enChange.to).trim().toUpperCase() : "";
      let isMatch = false;
      if (targetEn) {
        if (logEn && logEn === targetEn) isMatch = true;
        else if (fromEn && fromEn === targetEn) isMatch = true;
        else if (toEn && toEn === targetEn) isMatch = true;
        else if (!logEn && targetName && logName && logName === targetName) isMatch = true;
      } else if (targetName && logName && logName === targetName) {
        isMatch = true;
      }
      if (isMatch) matched.push(log);
    });
    matched.sort((a, b) => Number(b.at || 0) - Number(a.at || 0));
    return matched;
  }
  function formatEmpHistValDisplay(field, rawVal) {
    const val = rawVal === null || rawVal === void 0 ? "" : String(rawVal).trim();
    if (!val) return { text: "(ว่าง)", title: "" };
    if (field === "picture") {
      const idx = val.lastIndexOf("/");
      if (idx >= 0 && idx < val.length - 1) {
        return { text: val.slice(idx + 1), title: val };
      }
    }
    return { text: val, title: "" };
  }
  function renderEmployeeEditHistoryModal() {
    const emp = empHistoryTargetId ? employees[empHistoryTargetId] : null;
    const listEl = optEl("empHistList");
    const badgeEl = optEl("empHistBadgeCount");
    const summaryEl = optEl("empHistSummary");
    if (!listEl) return;
    const allLogs = emp ? getEmployeeHistoryLogs(emp) : [];
    const editCount = allLogs.filter((l) => l.type === "EDIT").length;
    const visibleLogs = empHistoryFilter === "edit" ? allLogs.filter((l) => l.type === "EDIT") : allLogs;
    if (badgeEl) badgeEl.textContent = `${allLogs.length} รายการ`;
    if (summaryEl) summaryEl.textContent = `ทั้งหมด ${allLogs.length} รายการ • Edit ${editCount} ครั้ง`;
    document.querySelectorAll("[data-emp-hist-filter]").forEach((btn) => {
      const f = btn.getAttribute("data-emp-hist-filter");
      btn.classList.toggle("active", f === empHistoryFilter);
    });
    if (visibleLogs.length === 0) {
      const msg = empHistoryFilter === "edit" ? "ยังไม่มีประวัติการแก้ไข (Edit) สำหรับพนักงานคนนี้" : "ยังไม่มีประวัติรายการใดๆ สำหรับพนักงานคนนี้";
      listEl.innerHTML = `<div class="emp-hist-empty"><div class="emp-hist-empty-icon">📭</div><div class="emp-hist-empty-title" style="font-weight:700;color:#334155;">${escapeHtml(msg)}</div><div style="font-size:0.78rem;margin-top:0.25rem;">เมื่อมีการบันทึกการแก้ไขข้อมูล รายการจะถูกบันทึกไว้ที่นี่อัตโนมัติ</div></div>`;
      return;
    }
    listEl.innerHTML = visibleLogs.map((log) => {
      const t = String(log.type || "").toUpperCase();
      const tClass = `t-${t.toLowerCase()}`;
      const actorId = String(log.by || "-");
      const actorObj = users && users[actorId] ? users[actorId] : null;
      const actorLabel = actorObj && actorObj.fullName ? `${actorId} (${actorObj.fullName})` : actorId;
      const timeStr = log.at ? formatTimestamp(log.at) : "-";
      let bodyHtml = "";
      if (log.changes && Object.keys(log.changes).length > 0) {
        const rowsHtml = Object.entries(log.changes).map(([field, change]) => {
          const label = EMP_HIST_FIELD_LABELS[field] || (field.charAt(0).toUpperCase() + field.slice(1));
          const oldDisp = formatEmpHistValDisplay(field, change ? change.from : "");
          const newDisp = formatEmpHistValDisplay(field, change ? change.to : "");
          const oldTitle = oldDisp.title ? ` title="${escapeHtml(oldDisp.title)}"` : "";
          const newTitle = newDisp.title ? ` title="${escapeHtml(newDisp.title)}"` : "";
          return `<div class="emp-hist-diff-row">
            <div class="emp-hist-field">${escapeHtml(label)}</div>
            <div class="emp-hist-vals">
              <span class="emp-hist-old"${oldTitle}>${escapeHtml(oldDisp.text)}</span>
              <span class="emp-hist-arrow">→</span>
              <span class="emp-hist-new"${newTitle}>${escapeHtml(newDisp.text)}</span>
            </div>
          </div>`;
        }).join("");
        bodyHtml = `<div class="emp-hist-changes">${rowsHtml}</div>`;
      } else if (t === "EDIT") {
        bodyHtml = `<div class="emp-hist-note">ไม่มีการเปลี่ยนแปลงค่าข้อมูล</div>`;
      } else {
        const note = EMP_HIST_TYPE_NOTES[t] || t;
        bodyHtml = `<div class="emp-hist-note">${escapeHtml(note)}</div>`;
      }
      return `<div class="emp-hist-item ${escapeHtml(tClass)}">
        <div class="emp-hist-item-head">
          <div class="emp-hist-item-left">
            <span class="emp-hist-badge ${escapeHtml(tClass)}">${escapeHtml(t)}</span>
            <span class="emp-hist-by">โดย ${escapeHtml(actorLabel)}</span>
          </div>
          <span class="emp-hist-time">🕒 ${escapeHtml(timeStr)}</span>
        </div>
        ${bodyHtml}
      </div>`;
    }).join("");
  }
  function openEmployeeEditHistoryModal() {
    if (!editingEmployee || !employees[editingEmployee]) return;
    const modal = optEl("employeeHistoryModal");
    if (!modal) return;
    empHistoryTargetId = editingEmployee;
    empHistoryFilter = "all";
    const emp = employees[editingEmployee];
    const empName = ceGetLinkedName(emp) || emp.name || "-";
    const empEn = ceGetLinkedEn(emp) || emp.en || emp.EN || "-";
    const subEl = optEl("empHistSub");
    if (subEl) subEl.textContent = `${empName} • E/N ${empEn}`;
    const avatarWrap = optEl("empHistAvatarWrap");
    if (avatarWrap) {
      avatarWrap.innerHTML = "";
      const initials = ceGetInitials(empName, empEn);
      const safePic = sanitizeImageUrl(emp.picture || "", "");
      if (safePic) {
        const img = document.createElement("img");
        img.className = "emp-hist-avatar";
        img.src = safePic;
        img.alt = empName;
        img.referrerPolicy = "no-referrer";
        ceAttachAvatarFallback(img, initials, "emp-hist-avatar-fb");
        avatarWrap.appendChild(img);
      } else {
        const fb = document.createElement("div");
        fb.className = "emp-hist-avatar-fb";
        fb.textContent = initials;
        avatarWrap.appendChild(fb);
      }
    }
    const bodyEl = modal.querySelector(".emp-hist-body");
    if (bodyEl) bodyEl.scrollTop = 0;
    renderEmployeeEditHistoryModal();
    modal.classList.add("active");
  }
  function closeEmployeeEditHistoryModal() {
    const modal = optEl("employeeHistoryModal");
    if (modal) modal.classList.remove("active");
    empHistoryTargetId = null;
  }
  var allHistTypeFilter = "edit";
  var allHistPage = 1;
  var ALL_HIST_PAGE_SIZE = 30;
  var ALL_HIST_MONTH_NAMES = ["", "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
  function parseExpireMonthStr(val) {
    if (!val) return "";
    const s = String(val).trim();
    const isoMatch = /^(\d{4})-(\d{1,2})-(\d{1,2})/.exec(s);
    if (isoMatch) {
      const m = parseInt(isoMatch[2], 10);
      return m >= 1 && m <= 12 ? String(m) : "";
    }
    const slashMatch = /^(\d{1,2})\/(\d{1,2})\/(\d{4})/.exec(s);
    if (slashMatch) {
      const m = parseInt(slashMatch[1], 10);
      return m >= 1 && m <= 12 ? String(m) : "";
    }
    const d = new Date(s);
    if (!isNaN(d.getTime())) {
      return String(d.getMonth() + 1);
    }
    return "";
  }
  function parseExpireYearStr(val) {
    if (!val) return "";
    const s = String(val).trim();
    const isoMatch = /^(\d{4})-(\d{1,2})-(\d{1,2})/.exec(s);
    if (isoMatch) {
      const y = parseInt(isoMatch[1], 10);
      return y >= 1900 && y <= 2200 ? String(y) : "";
    }
    const slashMatch = /^(\d{1,2})\/(\d{1,2})\/(\d{4})/.exec(s);
    if (slashMatch) {
      const y = parseInt(slashMatch[3], 10);
      return y >= 1900 && y <= 2200 ? String(y) : "";
    }
    const d = new Date(s);
    if (!isNaN(d.getTime())) {
      const y = d.getFullYear();
      return y >= 1900 && y <= 2200 ? String(y) : "";
    }
    return "";
  }
  function getAllHistMultiValues(selectId) {
    const select = optEl(selectId);
    if (!select) return [];
    return Array.from(select.options).filter((o) => o.selected && o.value !== "").map((o) => o.value);
  }
  function buildAllHistEmpIndex() {
    const byEn = /* @__PURE__ */ Object.create(null);
    const byName = /* @__PURE__ */ Object.create(null);
    Object.entries(employees || {}).forEach(([id, emp]) => {
      if (!emp) return;
      const en = String(ceGetLinkedEn(emp) || emp.en || emp.EN || "").trim().toUpperCase();
      const name = String(ceGetLinkedName(emp) || emp.name || "").trim().toLowerCase();
      if (en) {
        if (!byEn[en] || (byEn[en].emp.deleted && !emp.deleted)) {
          byEn[en] = { id, emp };
        }
      }
      if (name) {
        if (!byName[name] || (byName[name].emp.deleted && !emp.deleted)) {
          byName[name] = { id, emp };
        }
      }
    });
    return { byEn, byName };
  }
  function setAllHistSelectOptions(selectId, values, sortFn) {
    const select = optEl(selectId);
    if (!select) return;
    const prevSelected = new Set(getAllHistMultiValues(selectId));
    const uniqueSorted = [...new Set(values.map((v) => String(v || "").trim()).filter(Boolean))].sort(
      sortFn || ((a, b) => a.localeCompare(b))
    );
    select.innerHTML = "";
    uniqueSorted.forEach((val) => {
      const opt = document.createElement("option");
      opt.value = val;
      opt.textContent = val;
      if (prevSelected.has(val)) opt.selected = true;
      select.appendChild(opt);
    });
    syncMultiDropdown(selectId);
  }
  function populateAllHistFilterOptions() {
    const sups = [];
    const expYears = [];
    const lines = [];
    const sites = [];
    Object.values(employees || {}).forEach((emp) => {
      if (!emp) return;
      const s = ceGetLinkedSupervisor(emp);
      const ey = parseExpireYearStr(emp.expire);
      const l = emp.line || emp.Line || "";
      const st = emp.site || "";
      if (s) sups.push(s);
      if (ey) expYears.push(ey);
      if (l) lines.push(l);
      if (st) sites.push(st);
    });
    Object.values(logs || {}).forEach((log) => {
      if (!log || !log.changes) return;
      const ch = log.changes;
      if (ch.supervisor) {
        if (ch.supervisor.from) sups.push(ch.supervisor.from);
        if (ch.supervisor.to) sups.push(ch.supervisor.to);
      }
      if (ch.expire) {
        const fy = parseExpireYearStr(ch.expire.from);
        const ty = parseExpireYearStr(ch.expire.to);
        if (fy) expYears.push(fy);
        if (ty) expYears.push(ty);
      }
      if (ch.line) {
        if (ch.line.from) lines.push(ch.line.from);
        if (ch.line.to) lines.push(ch.line.to);
      }
      if (ch.site) {
        if (ch.site.from) sites.push(ch.site.from);
        if (ch.site.to) sites.push(ch.site.to);
      }
    });
    setAllHistSelectOptions("allHistSupervisorFilter", sups);
    setAllHistSelectOptions("allHistExpireYearFilter", expYears, (a, b) => Number(b) - Number(a));
    setAllHistSelectOptions("allHistLineFilter", lines);
    setAllHistSelectOptions("allHistSiteFilter", sites);
    syncMultiDropdown("allHistExpireMonthFilter");
  }
  function collectAllHistEntries() {
    const idx = buildAllHistEmpIndex();
    const entries = [];
    Object.values(logs || {}).forEach((log) => {
      if (!log || !log.type || !EMP_HIST_ALLOWED_TYPES[log.type]) return;
      const p = log.payload || {};
      const ch = log.changes || {};
      const logEn = String(p.EN || p.en || "").trim().toUpperCase();
      const logName = String(p.employee || "").trim();
      const fromEn = ch.en && ch.en.from ? String(ch.en.from).trim().toUpperCase() : "";
      const toEn = ch.en && ch.en.to ? String(ch.en.to).trim().toUpperCase() : "";
      let matched = null;
      if (logEn && idx.byEn[logEn]) matched = idx.byEn[logEn];
      else if (toEn && idx.byEn[toEn]) matched = idx.byEn[toEn];
      else if (fromEn && idx.byEn[fromEn]) matched = idx.byEn[fromEn];
      else if (logName && idx.byName[logName.toLowerCase()]) matched = idx.byName[logName.toLowerCase()];
      const emp = matched ? matched.emp : null;
      const empId = matched ? matched.id : null;
      const displayName = emp ? (ceGetLinkedName(emp) || emp.name || logName || "-") : (logName || "-");
      const displayEn = emp ? (ceGetLinkedEn(emp) || emp.en || emp.EN || logEn || "-") : (logEn || "-");
      const supVal = emp ? (ceGetLinkedSupervisor(emp) || "") : "";
      const lineVal = emp ? String(emp.line || emp.Line || "") : "";
      const siteVal = emp ? String(emp.site || "") : "";
      const expVal = emp ? String(emp.expire || "") : "";
      const supSet = new Set();
      if (supVal) supSet.add(supVal.trim().toLowerCase());
      if (ch.supervisor && ch.supervisor.from) supSet.add(String(ch.supervisor.from).trim().toLowerCase());
      if (ch.supervisor && ch.supervisor.to) supSet.add(String(ch.supervisor.to).trim().toLowerCase());
      const lineSet = new Set();
      if (lineVal) lineSet.add(lineVal.trim().toLowerCase());
      if (ch.line && ch.line.from) lineSet.add(String(ch.line.from).trim().toLowerCase());
      if (ch.line && ch.line.to) lineSet.add(String(ch.line.to).trim().toLowerCase());
      const siteSet = new Set();
      if (siteVal) siteSet.add(siteVal.trim().toLowerCase());
      if (ch.site && ch.site.from) siteSet.add(String(ch.site.from).trim().toLowerCase());
      if (ch.site && ch.site.to) siteSet.add(String(ch.site.to).trim().toLowerCase());
      const expYearSet = new Set();
      const curY = parseExpireYearStr(expVal);
      if (curY) expYearSet.add(curY);
      if (ch.expire && ch.expire.from) {
        const fy = parseExpireYearStr(ch.expire.from);
        if (fy) expYearSet.add(fy);
      }
      if (ch.expire && ch.expire.to) {
        const ty = parseExpireYearStr(ch.expire.to);
        if (ty) expYearSet.add(ty);
      }
      const expMonthSet = new Set();
      const curM = parseExpireMonthStr(expVal);
      if (curM) expMonthSet.add(curM);
      if (ch.expire && ch.expire.from) {
        const fm = parseExpireMonthStr(ch.expire.from);
        if (fm) expMonthSet.add(fm);
      }
      if (ch.expire && ch.expire.to) {
        const tm = parseExpireMonthStr(ch.expire.to);
        if (tm) expMonthSet.add(tm);
      }
      entries.push({
        log,
        emp,
        empId,
        displayName,
        displayEn,
        supDisplay: supVal || (ch.supervisor && ch.supervisor.to) || "",
        lineDisplay: lineVal || (ch.line && ch.line.to) || "",
        siteDisplay: siteVal || (ch.site && ch.site.to) || "",
        expDisplay: expVal || (ch.expire && ch.expire.to) || "",
        expMonthDisplay: curM || (ch.expire && ch.expire.to ? parseExpireMonthStr(ch.expire.to) : ""),
        supSet,
        lineSet,
        siteSet,
        expYearSet,
        expMonthSet
      });
    });
    entries.sort((a, b) => Number(b.log.at || 0) - Number(a.log.at || 0));
    return entries;
  }
  function renderAllEditHistoryModal() {
    const listEl = optEl("allHistList");
    const badgeEl = optEl("allHistBadgeCount");
    const summaryEl = optEl("allHistSummaryBar");
    const pagEl = optEl("allHistPagination");
    if (!listEl) return;
    const selSups = getAllHistMultiValues("allHistSupervisorFilter").map((v) => v.toLowerCase());
    const selYears = getAllHistMultiValues("allHistExpireYearFilter");
    const selMonths = getAllHistMultiValues("allHistExpireMonthFilter");
    const selLines = getAllHistMultiValues("allHistLineFilter").map((v) => v.toLowerCase());
    const selSites = getAllHistMultiValues("allHistSiteFilter").map((v) => v.toLowerCase());
    const searchEl = optEl("allHistSearch");
    const q = searchEl ? searchEl.value.trim().toLowerCase() : "";
    document.querySelectorAll("[data-all-hist-filter]").forEach((btn) => {
      btn.classList.toggle("active", btn.getAttribute("data-all-hist-filter") === allHistTypeFilter);
    });
    const allEntries = collectAllHistEntries();
    const totalEditAll = allEntries.filter((e) => e.log.type === "EDIT").length;
    const filtered = allEntries.filter((item) => {
      if (allHistTypeFilter === "edit" && item.log.type !== "EDIT") return false;
      if (selSups.length > 0 && !selSups.some((s) => item.supSet.has(s))) return false;
      if (selYears.length > 0 && !selYears.some((y) => item.expYearSet.has(y))) return false;
      if (selMonths.length > 0 && !selMonths.some((m) => item.expMonthSet.has(m))) return false;
      if (selLines.length > 0 && !selLines.some((l) => item.lineSet.has(l))) return false;
      if (selSites.length > 0 && !selSites.some((st) => item.siteSet.has(st))) return false;
      if (q) {
        const actorId = String(item.log.by || "");
        const actorName = users && users[actorId] && users[actorId].fullName ? users[actorId].fullName : "";
        let chText = "";
        if (item.log.changes) {
          Object.entries(item.log.changes).forEach(([fk, ch]) => {
            chText += ` ${fk} ${ch && ch.from ? ch.from : ""} ${ch && ch.to ? ch.to : ""}`;
          });
        }
        const hay = `${item.displayEn} ${item.displayName} ${actorId} ${actorName} ${item.supDisplay} ${item.lineDisplay} ${item.siteDisplay}${chText}`.toLowerCase();
        if (hay.indexOf(q) < 0) return false;
      }
      return true;
    });
    if (badgeEl) badgeEl.textContent = `${filtered.length} รายการ`;
    const totalPages = Math.max(1, Math.ceil(filtered.length / ALL_HIST_PAGE_SIZE));
    if (allHistPage > totalPages) allHistPage = totalPages;
    if (allHistPage < 1) allHistPage = 1;
    const startIdx = (allHistPage - 1) * ALL_HIST_PAGE_SIZE;
    const pageItems = filtered.slice(startIdx, startIdx + ALL_HIST_PAGE_SIZE);
    if (summaryEl) {
      const showingText = filtered.length > 0
        ? `แสดง ${startIdx + 1}–${startIdx + pageItems.length} จาก ${filtered.length} รายการ`
        : "ไม่พบรายการที่ตรงกับตัวกรอง";
      summaryEl.innerHTML = `<span>${escapeHtml(showingText)}</span><span>ทั้งหมดในระบบ: Edit ${totalEditAll} ครั้ง • รวม ${allEntries.length} รายการ</span>`;
    }
    listEl.innerHTML = "";
    if (pageItems.length === 0) {
      listEl.innerHTML = `<div class="emp-hist-empty"><div class="emp-hist-empty-icon">📭</div><div class="emp-hist-empty-title" style="font-weight:700;color:#334155;">ไม่พบประวัติการแก้ไขที่ตรงกับเงื่อนไขที่เลือก</div><div style="font-size:0.78rem;margin-top:0.25rem;">ลองล้างหรือเปลี่ยนตัวกรอง Supervisor, Expire Year, Expire Month, Line หรือ Site</div></div>`;
    } else {
      const canEdit = hasPermission("edit_employee");
      pageItems.forEach((item) => {
        const log = item.log;
        const t = String(log.type || "").toUpperCase();
        const tClass = `t-${t.toLowerCase()}`;
        const card = document.createElement("div");
        card.className = `emp-hist-item ${tClass}`;
        const empRow = document.createElement("div");
        empRow.className = "all-hist-emp-row";
        const ident = document.createElement("div");
        ident.className = "all-hist-emp-ident";
        const initials = ceGetInitials(item.displayName, item.displayEn);
        const safePic = item.emp ? sanitizeImageUrl(item.emp.picture || "", "") : "";
        if (safePic) {
          const img = document.createElement("img");
          img.className = "all-hist-avatar";
          img.src = safePic;
          img.alt = item.displayName;
          img.loading = "lazy";
          img.referrerPolicy = "no-referrer";
          ceAttachAvatarFallback(img, initials, "all-hist-avatar-fb");
          ident.appendChild(img);
        } else {
          const fb = document.createElement("div");
          fb.className = "all-hist-avatar-fb";
          fb.textContent = initials;
          ident.appendChild(fb);
        }
        const infoBox = document.createElement("div");
        infoBox.style.minWidth = "0";
        const nameLine = document.createElement("div");
        nameLine.className = "all-hist-emp-name";
        nameLine.innerHTML = `<span>${escapeHtml(item.displayName)}</span><span class="all-hist-en-chip">E/N ${escapeHtml(item.displayEn)}</span>`;
        infoBox.appendChild(nameLine);
        const chipsHtml = [];
        if (item.supDisplay) chipsHtml.push(`<span class="all-hist-chip">Sup: ${escapeHtml(item.supDisplay)}</span>`);
        if (item.lineDisplay) chipsHtml.push(`<span class="all-hist-chip">Line: ${escapeHtml(item.lineDisplay)}</span>`);
        if (item.siteDisplay) chipsHtml.push(`<span class="all-hist-chip">Site: ${escapeHtml(item.siteDisplay)}</span>`);
        if (item.expDisplay) {
          const mLabel = item.expMonthDisplay ? ` (${ALL_HIST_MONTH_NAMES[parseInt(item.expMonthDisplay, 10)] || ""})` : "";
          chipsHtml.push(`<span class="all-hist-chip is-expire">Expire: ${escapeHtml(item.expDisplay)}${escapeHtml(mLabel)}</span>`);
        }
        if (chipsHtml.length > 0) {
          const chipsWrap = document.createElement("div");
          chipsWrap.className = "all-hist-meta-chips";
          chipsWrap.innerHTML = chipsHtml.join("");
          infoBox.appendChild(chipsWrap);
        }
        ident.appendChild(infoBox);
        empRow.appendChild(ident);
        const rightMeta = document.createElement("div");
        rightMeta.className = "emp-hist-item-left";
        const actorId = String(log.by || "-");
        const actorObj = users && users[actorId] ? users[actorId] : null;
        const actorLabel = actorObj && actorObj.fullName ? `${actorId} (${actorObj.fullName})` : actorId;
        const timeStr = log.at ? formatTimestamp(log.at) : "-";
        rightMeta.innerHTML = `<span class="emp-hist-badge ${escapeHtml(tClass)}">${escapeHtml(t)}</span><span class="emp-hist-by">โดย ${escapeHtml(actorLabel)}</span><span class="emp-hist-time">🕒 ${escapeHtml(timeStr)}</span>`;
        if (canEdit && item.empId && item.emp && !item.emp.deleted) {
          const editBtn = document.createElement("button");
          editBtn.type = "button";
          editBtn.className = "all-hist-edit-link";
          editBtn.textContent = "✏️ แก้ไข";
          const targetId = item.empId;
          editBtn.addEventListener("click", () => {
            closeAllEditHistoryModal();
            editEmployee(targetId);
          });
          rightMeta.appendChild(editBtn);
        }
        empRow.appendChild(rightMeta);
        card.appendChild(empRow);
        const bodyDiv = document.createElement("div");
        if (log.changes && Object.keys(log.changes).length > 0) {
          const rowsHtml = Object.entries(log.changes).map(([field, change]) => {
            const label = EMP_HIST_FIELD_LABELS[field] || (field.charAt(0).toUpperCase() + field.slice(1));
            const oldDisp = formatEmpHistValDisplay(field, change ? change.from : "");
            const newDisp = formatEmpHistValDisplay(field, change ? change.to : "");
            const oldTitle = oldDisp.title ? ` title="${escapeHtml(oldDisp.title)}"` : "";
            const newTitle = newDisp.title ? ` title="${escapeHtml(newDisp.title)}"` : "";
            return `<div class="emp-hist-diff-row">
              <div class="emp-hist-field">${escapeHtml(label)}</div>
              <div class="emp-hist-vals">
                <span class="emp-hist-old"${oldTitle}>${escapeHtml(oldDisp.text)}</span>
                <span class="emp-hist-arrow">→</span>
                <span class="emp-hist-new"${newTitle}>${escapeHtml(newDisp.text)}</span>
              </div>
            </div>`;
          }).join("");
          bodyDiv.className = "emp-hist-changes";
          bodyDiv.innerHTML = rowsHtml;
        } else if (t === "EDIT") {
          bodyDiv.className = "emp-hist-note";
          bodyDiv.textContent = "ไม่มีการเปลี่ยนแปลงค่าข้อมูล";
        } else {
          bodyDiv.className = "emp-hist-note";
          bodyDiv.textContent = EMP_HIST_TYPE_NOTES[t] || t;
        }
        card.appendChild(bodyDiv);
        listEl.appendChild(card);
      });
    }
    if (pagEl) {
      pagEl.innerHTML = "";
      if (totalPages > 1) {
        const prevBtn = document.createElement("button");
        prevBtn.type = "button";
        prevBtn.className = "all-hist-page-btn";
        prevBtn.textContent = "‹ ก่อนหน้า";
        prevBtn.disabled = allHistPage <= 1;
        prevBtn.addEventListener("click", () => {
          allHistPage--;
          renderAllEditHistoryModal();
          const b = document.querySelector("#allEditHistoryModal .all-hist-body");
          if (b) b.scrollTop = 0;
        });
        pagEl.appendChild(prevBtn);
        const startP = Math.max(1, allHistPage - 2);
        const endP = Math.min(totalPages, startP + 4);
        for (let pNum = startP; pNum <= endP; pNum++) {
          const pBtn = document.createElement("button");
          pBtn.type = "button";
          pBtn.className = `all-hist-page-btn${pNum === allHistPage ? " active" : ""}`;
          pBtn.textContent = String(pNum);
          const targetP = pNum;
          pBtn.addEventListener("click", () => {
            allHistPage = targetP;
            renderAllEditHistoryModal();
            const b = document.querySelector("#allEditHistoryModal .all-hist-body");
            if (b) b.scrollTop = 0;
          });
          pagEl.appendChild(pBtn);
        }
        const nextBtn = document.createElement("button");
        nextBtn.type = "button";
        nextBtn.className = "all-hist-page-btn";
        nextBtn.textContent = "ถัดไป ›";
        nextBtn.disabled = allHistPage >= totalPages;
        nextBtn.addEventListener("click", () => {
          allHistPage++;
          renderAllEditHistoryModal();
          const b = document.querySelector("#allEditHistoryModal .all-hist-body");
          if (b) b.scrollTop = 0;
        });
        pagEl.appendChild(nextBtn);
      }
    }
  }
  function clearAllEditHistoryFilters() {
    ["allHistSupervisorFilter", "allHistExpireYearFilter", "allHistExpireMonthFilter", "allHistLineFilter", "allHistSiteFilter"].forEach((id) => {
      const sel = optEl(id);
      if (sel) {
        Array.from(sel.options).forEach((o) => {
          o.selected = false;
        });
      }
      const searchIn = document.querySelector(`.multi-dropdown[data-multi-id="${id}"] .multi-dropdown-search`);
      if (searchIn) searchIn.value = "";
      syncMultiDropdown(id);
    });
    const searchEl = optEl("allHistSearch");
    if (searchEl) searchEl.value = "";
    allHistPage = 1;
    renderAllEditHistoryModal();
  }
  function openAllEditHistoryModal() {
    if (!isFeatureAllowedForRole("employees_edit_history", currentUserRole)) {
      showNotification("คุณไม่มีสิทธิ์ดูประวัติการแก้ไขพนักงาน", "error");
      return;
    }
    const modal = optEl("allEditHistoryModal");
    if (!modal) return;
    populateAllHistFilterOptions();
    allHistPage = 1;
    renderAllEditHistoryModal();
    const bodyEl = modal.querySelector(".all-hist-body");
    if (bodyEl) bodyEl.scrollTop = 0;
    modal.classList.add("active");
  }
  function closeAllEditHistoryModal() {
    closeAllMultiDropdowns();
    const modal = optEl("allEditHistoryModal");
    if (modal) modal.classList.remove("active");
  }
  function updateExpireTable() {
    const tbody = el("expireTable");
    const rangeFilter = el("expireRangeFilter").value;
    const searchTerm = el("expireSearchInput").value.toLowerCase();
    const supervisorFilter = Array.from(el("expireSupervisorFilter").selectedOptions).map((o) => o.value).filter((v) => v !== "");
    const expireYearFilter = Array.from(el("expireExpireYearFilter").selectedOptions).map((o) => o.value).filter((v) => v !== "");
    const expireMonthFilter = Array.from(el("expireExpireMonthFilter").selectedOptions).map((o) => o.value).filter((v) => v !== "");
    const lineFilter = el("expireLineFilter").value;
    const siteFilter = el("expireSiteFilter").value;
    const recertifyFilter = Array.from(el("expireRecertifyFilter").selectedOptions).map((o) => o.value).filter((v) => v !== "");
    const positionFilter = el("expirePositionFilter").value;
    const filteredEmployees = Object.entries(employees).filter(([id, emp]) => {
      if (emp.deleted || emp.hidden) return false;
      if (pendingExpireHiddenIdSet[id]) return false;
      const daysLeft = calculateDaysLeft(emp.expire);
      const expireDate = new Date(emp.expire);
      let matchesRange = true;
      if (rangeFilter !== "all") {
        const rangeValue = parseInt(rangeFilter, 10);
        matchesRange = rangeValue === -1 ? daysLeft < 0 : daysLeft >= 0 && daysLeft <= rangeValue;
      }
      const linkedEn = ceGetLinkedEn(emp);
      const linkedName = ceGetLinkedName(emp);
      const linkedGroup = ceGetLinkedGroup(emp);
      const linkedPos = ceGetLinkedPosition(emp);
      const linkedSup = ceGetLinkedSupervisor(emp);
      const matchesSearch = linkedName.toLowerCase().includes(searchTerm) || linkedEn.toLowerCase().includes(searchTerm) || Boolean(emp.en && emp.en.toLowerCase().includes(searchTerm)) || Boolean(emp.EN && emp.EN.toLowerCase().includes(searchTerm)) || linkedGroup.toLowerCase().includes(searchTerm) || linkedSup.toLowerCase().includes(searchTerm) || linkedPos.toLowerCase().includes(searchTerm);
      return matchesRange && matchesSearch && (supervisorFilter.length === 0 || supervisorFilter.includes(linkedSup)) && (expireYearFilter.length === 0 || expireYearFilter.includes(expireDate.getFullYear().toString())) && (expireMonthFilter.length === 0 || expireMonthFilter.includes((expireDate.getMonth() + 1).toString())) && (!lineFilter || (emp.line || emp.Line) === lineFilter) && (!siteFilter || emp.site === siteFilter) && (recertifyFilter.length === 0 || recertifyFilter.includes(emp.recertify)) && (!positionFilter || linkedPos === positionFilter);
    }).sort(([, a], [, b]) => calculateDaysLeft(a.expire) - calculateDaysLeft(b.expire));
    const expireCountEl = el("expireCount");
    const totalCount = filteredEmployees.length;
    const totalExpiring = Object.entries(employees).filter(([id, emp]) => !emp.deleted && !emp.hidden && !pendingExpireHiddenIdSet[id]).length;
    const pendingHiddenCount = Object.keys(pendingExpireHiddenIdSet).length;
    const pendingNoteText = pendingHiddenCount > 0 ? ` (ซ่อนรออัปเดตวันหมดอายุ ${pendingHiddenCount} คน)` : "";
    const monthNames = ["", "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    if (searchTerm || rangeFilter !== "all" || supervisorFilter.length > 0 || expireYearFilter.length > 0 || expireMonthFilter.length > 0 || lineFilter || siteFilter || recertifyFilter.length > 0 || positionFilter) {
      const filterDetails = [];
      if (searchTerm) filterDetails.push(`Search: "${escapeHtml(searchTerm)}"`);
      if (rangeFilter !== "all") {
        const rangeText = rangeFilter === "-1" ? "Expired" : `Next ${escapeHtml(rangeFilter)} days`;
        filterDetails.push(`Days Range: ${rangeText}`);
      }
      if (supervisorFilter.length > 0) filterDetails.push(`Supervisor: ${escapeHtml(supervisorFilter.join(", "))}`);
      if (expireYearFilter.length > 0) filterDetails.push(`Expire Year: ${escapeHtml(expireYearFilter.join(", "))}`);
      if (expireMonthFilter.length > 0) filterDetails.push(`Expire Month: ${escapeHtml(expireMonthFilter.map((m) => monthNames[parseInt(m, 10)] || m).join(", "))}`);
      if (lineFilter) filterDetails.push(`Line: ${escapeHtml(lineFilter)}`);
      if (siteFilter) filterDetails.push(`Site: ${escapeHtml(siteFilter)}`);
      if (recertifyFilter.length > 0) filterDetails.push(`Recertify: ${escapeHtml(recertifyFilter.join(", "))}`);
      if (positionFilter) filterDetails.push(`Position: ${escapeHtml(positionFilter)}`);
      expireCountEl.innerHTML = `
      <div style="font-size: 1rem; margin-bottom: 0.5rem;">
        \u0E41\u0E2A\u0E14\u0E07\u0E1C\u0E25\u0E01\u0E32\u0E23\u0E04\u0E49\u0E19\u0E2B\u0E32: <strong>${totalCount}</strong> \u0E04\u0E19 \u0E08\u0E32\u0E01\u0E17\u0E31\u0E49\u0E07\u0E2B\u0E21\u0E14 <strong>${totalExpiring}</strong> \u0E04\u0E19${pendingNoteText}
      </div>
      <div style="font-size: 0.85rem; color: #6b7280; line-height: 1.4;">
        ${filterDetails.join(" | ")}
      </div>
    `;
    } else {
      expireCountEl.textContent = `\u0E08\u0E33\u0E19\u0E27\u0E19\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19\u0E17\u0E31\u0E49\u0E07\u0E2B\u0E21\u0E14: ${totalCount} \u0E04\u0E19${pendingNoteText}`;
    }
    const totalPages = Math.ceil(filteredEmployees.length / expireItemsPerPage);
    const startIndex = (expirePage - 1) * expireItemsPerPage;
    const paginatedEmployees = filteredEmployees.slice(startIndex, startIndex + expireItemsPerPage);
    const canSeeExpireExam = isFeatureAllowedForRole("expire_exam", currentUserRole);
    document.querySelectorAll("#expire th.expire-exam-col").forEach((th) => {
      th.style.display = canSeeExpireExam ? "" : "none";
    });
    tbody.innerHTML = paginatedEmployees.map(([, emp]) => {
      const daysLeft = calculateDaysLeft(emp.expire);
      const status = getStatus(daysLeft);
      const statusClass = status.toLowerCase().replace(" ", "-");
      const isUrgent = daysLeft <= 10;
      const photoUrl = sanitizeImageUrl(emp.picture, DEFAULT_AVATAR_SM);
      const enVal = ceGetLinkedEn(emp) || "-";
      const enTitle = ceGetLinkedEnTitle(emp);
      const nameVal = ceGetLinkedName(emp);
      const nameTitle = ceGetLinkedNameTitle(emp);
      const groupVal = ceGetLinkedGroup(emp);
      const groupTitle = ceGetLinkedGroupTitle(emp);
      const posVal = ceGetLinkedPosition(emp);
      const posTitle = ceGetLinkedPositionTitle(emp);
      const supVal = ceGetLinkedSupervisor(emp) || "-";
      const supTitle = ceGetLinkedSupervisorTitle(emp);
      const details = `${enVal} | ${posVal} | ${supVal}`;
      const moodleHashParts = ["utl_exam_flow=1"];
      if (enVal && enVal !== "-") moodleHashParts.push(`en=${encodeURIComponent(enVal)}`);
      if (nameVal && nameVal !== "-") moodleHashParts.push(`user=${encodeURIComponent(nameVal)}`);
      const moodleHref = `http://th1srelearning/moodle/login/index.php#${moodleHashParts.join("&")}`;
      return `
        <tr class="${isUrgent ? "urgent-expiry" : ""}">
          <td>
            <img src="${escapeHtml(photoUrl)}"
                 alt="${escapeHtml(nameVal)}"
                 class="employee-photo"
                 referrerpolicy="no-referrer"
                 data-photo-url="${escapeHtml(emp.picture ? photoUrl : "")}"
                 data-photo-name="${escapeHtml(nameVal)}"
                 data-photo-details="${escapeHtml(details)}">
          </td>
          <td${enTitle ? ` title="${escapeHtml(enTitle)}"` : ""}>${escapeHtml(enVal)}</td>
          <td${nameTitle ? ` title="${escapeHtml(nameTitle)}"` : ""}>${escapeHtml(nameVal)}</td>
          <td${groupTitle ? ` title="${escapeHtml(groupTitle)}"` : ""}>${escapeHtml(groupVal)}</td>
          <td${posTitle ? ` title="${escapeHtml(posTitle)}"` : ""}>${escapeHtml(posVal)}</td>
          <td${supTitle ? ` title="${escapeHtml(supTitle)}"` : ""}>${escapeHtml(supVal)}</td>
          <td>${escapeHtml(emp.line || emp.Line || "-")}</td>
          <td>${escapeHtml(emp.site)}</td>
          <td><span class="${getRecertifyClass(emp.recertify)}">${escapeHtml(emp.recertify)}</span></td>
          <td>${escapeHtml(formatDate(emp.expire))}</td>
          <td>${daysLeft}</td>
          <td><span class="status-badge status-${statusClass}">${escapeHtml(status)}</span></td>
          ${canSeeExpireExam ? `<td class="expire-exam-cell">
            <a class="expire-exam-btn"
               href="${escapeHtml(moodleHref)}"
               target="utl_moodle_window"
               title="\u0E40\u0E02\u0E49\u0E32\u0E2A\u0E39\u0E48\u0E23\u0E30\u0E1A\u0E1A Moodle \u0E40\u0E1E\u0E37\u0E48\u0E2D\u0E17\u0E33\u0E02\u0E49\u0E2D\u0E2A\u0E2D\u0E1A: ${escapeHtml(nameVal)} (\u0E43\u0E0A\u0E49\u0E41\u0E17\u0E47\u0E1A\u0E40\u0E14\u0E34\u0E21\u0E0B\u0E49\u0E33\u0E44\u0E21\u0E48\u0E40\u0E1B\u0E34\u0E14\u0E41\u0E17\u0E47\u0E1A\u0E40\u0E1E\u0E34\u0E48\u0E21)"
               aria-label="\u0E40\u0E02\u0E49\u0E32\u0E17\u0E33\u0E02\u0E49\u0E2D\u0E2A\u0E2D\u0E1A ${escapeHtml(nameVal)}">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"></path>
                <rect x="9" y="3" width="6" height="4" rx="1"></rect>
                <path d="m9 14 2 2 4-4"></path>
              </svg>
            </a>
          </td>` : ""}
        </tr>
      `;
    }).join("");
    bindPhotoClicks(tbody);
    renderPagination("expirePagination", expirePage, totalPages, (page) => {
      expirePage = page;
      updateExpireTable();
    });
  }
  function updateLogsTable() {
    const tbody = el("logsTable");
    const typeFilter = el("logTypeFilter").value;
    const userFilter = el("logUserFilter").value;
    const userSearchEl = optEl("logUserSearch");
    const userSearchRaw = userSearchEl ? userSearchEl.value.trim() : "";
    const userSearch = userSearchRaw.toLowerCase();
    const yearFilter = el("logYearFilter").value;
    const monthFilter = el("logMonthFilter").value;
    const dayFilter = el("logDayFilter").value;
    const dateFrom = el("logDateFrom").value;
    const dateTo = el("logDateTo").value;
    const filteredLogs = Object.entries(logs).filter(([, log]) => {
      if (!log || !log.at) return false;
      const logDate = new Date(log.at);
      let matchesDateRange = true;
      if (dateFrom || dateTo) {
        const logDateOnly = logDate.toISOString().split("T")[0];
        if (dateFrom && dateTo) matchesDateRange = logDateOnly >= dateFrom && logDateOnly <= dateTo;
        else if (dateFrom) matchesDateRange = logDateOnly >= dateFrom;
        else if (dateTo) matchesDateRange = logDateOnly <= dateTo;
      }
      let matchesUserSearch = true;
      if (userSearch) {
        const logBy = String(log.by || "").toLowerCase();
        const userRecord = log.by && users[log.by] ? users[log.by] : null;
        const fullName = userRecord && userRecord.fullName ? String(userRecord.fullName).toLowerCase() : "";
        matchesUserSearch = logBy.includes(userSearch) || fullName.includes(userSearch);
      }
      return (!typeFilter || log.type === typeFilter) && (!userFilter || log.by === userFilter) && matchesUserSearch && (!yearFilter || logDate.getFullYear().toString() === yearFilter) && (!monthFilter || (logDate.getMonth() + 1).toString() === monthFilter) && (!dayFilter || logDate.getDate().toString() === dayFilter) && matchesDateRange;
    }).sort(([, a], [, b]) => (b.at || 0) - (a.at || 0));
    const logsCountEl = optEl("logsCount") || document.querySelector("#logs .card-content > div");
    if (logsCountEl) {
      const totalCount = filteredLogs.length;
      const totalLogs = Object.values(logs).length;
      const monthNames = ["", "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
      if (typeFilter || userFilter || userSearch || yearFilter || monthFilter || dayFilter || dateFrom || dateTo) {
        const filterDetails = [];
        if (typeFilter) filterDetails.push(`Action: ${escapeHtml(typeFilter)}`);
        if (userFilter) filterDetails.push(`User: ${escapeHtml(userFilter)}`);
        if (userSearchRaw) filterDetails.push(`Search User: ${escapeHtml(userSearchRaw)}`);
        if (yearFilter) filterDetails.push(`Year: ${escapeHtml(yearFilter)}`);
        if (monthFilter) filterDetails.push(`Month: ${escapeHtml(monthNames[parseInt(monthFilter, 10)])}`);
        if (dayFilter) filterDetails.push(`Day: ${escapeHtml(dayFilter)}`);
        if (dateFrom && dateTo) filterDetails.push(`Date: ${escapeHtml(dateFrom)} to ${escapeHtml(dateTo)}`);
        else if (dateFrom) filterDetails.push(`From: ${escapeHtml(dateFrom)}`);
        else if (dateTo) filterDetails.push(`To: ${escapeHtml(dateTo)}`);
        logsCountEl.innerHTML = `
        <div style="font-size: 1rem; margin-bottom: 0.5rem;">
          \u0E41\u0E2A\u0E14\u0E07\u0E1C\u0E25\u0E01\u0E32\u0E23\u0E04\u0E49\u0E19\u0E2B\u0E32: <strong>${totalCount}</strong> logs \u0E08\u0E32\u0E01\u0E17\u0E31\u0E49\u0E07\u0E2B\u0E21\u0E14 <strong>${totalLogs}</strong> logs
        </div>
        <div style="font-size: 0.85rem; color: #6b7280; line-height: 1.4;">
          ${filterDetails.join(" | ")}
        </div>
      `;
      } else {
        logsCountEl.textContent = `\u0E08\u0E33\u0E19\u0E27\u0E19 Activity Logs \u0E17\u0E31\u0E49\u0E07\u0E2B\u0E21\u0E14: ${totalCount} logs`;
      }
    }
    const totalPages = Math.ceil(filteredLogs.length / itemsPerPage);
    const startIndex = (logsPage - 1) * itemsPerPage;
    const paginatedLogs = filteredLogs.slice(startIndex, startIndex + itemsPerPage);
    tbody.innerHTML = paginatedLogs.map(([, log]) => {
      let details = "";
      if (log.payload) {
        if (log.payload.employee) {
          details = `Employee: ${log.payload.employee} (${log.payload.EN || ""})`;
        } else if (log.payload.username) {
          details = `User: ${log.payload.username}`;
        } else {
          details = JSON.stringify(log.payload);
        }
      }
      let changesHtml = "-";
      if (log.changes && Object.keys(log.changes).length > 0) {
        changesHtml = Object.entries(log.changes).map(([field, change]) => {
          const fieldName = field.charAt(0).toUpperCase() + field.slice(1);
          return `${escapeHtml(fieldName)}: "${escapeHtml(change.from)}" \u2192 "${escapeHtml(change.to)}"`;
        }).join("<br>");
      } else if (log.type === "EDIT") {
        changesHtml = "No changes detected";
      }
      return `
        <tr>
          <td>${escapeHtml(formatTimestamp(log.at))}</td>
          <td>${escapeHtml(log.type)}</td>
          <td>${escapeHtml(log.by)}</td>
          <td>${escapeHtml(details)}</td>
          <td style="font-size: 0.65rem; line-height: 1.3; max-width: 200px; word-wrap: break-word;">${changesHtml}</td>
        </tr>
      `;
    }).join("");
    renderPagination("logsPagination", logsPage, totalPages, (page) => {
      logsPage = page;
      updateLogsTable();
    });
  }
  function updateLogFilters() {
    const userFilter = el("logUserFilter");
    const yearFilter = el("logYearFilter");
    const dayFilter = el("logDayFilter");
    const currentUserValue = userFilter.value;
    const currentYearValue = yearFilter.value;
    const currentDayValue = dayFilter.value;
    const uniqueUsers = [...new Set(Object.values(logs).map((log) => log.by))].filter(Boolean);
    userFilter.innerHTML = '<option value="">All Users</option>';
    uniqueUsers.forEach((user) => {
      const o = document.createElement("option");
      o.value = user;
      o.textContent = user;
      userFilter.appendChild(o);
    });
    if (currentUserValue) userFilter.value = currentUserValue;
    const uniqueYears = [
      ...new Set(Object.values(logs).filter((l) => l.at).map((l) => new Date(l.at).getFullYear()))
    ].sort((a, b) => b - a);
    yearFilter.innerHTML = '<option value="">All Years</option>';
    uniqueYears.forEach((year) => {
      const o = document.createElement("option");
      o.value = String(year);
      o.textContent = String(year);
      yearFilter.appendChild(o);
    });
    if (currentYearValue) yearFilter.value = currentYearValue;
    dayFilter.innerHTML = '<option value="">All Days</option>';
    for (let day = 1; day <= 31; day++) {
      const o = document.createElement("option");
      o.value = String(day);
      o.textContent = String(day);
      dayFilter.appendChild(o);
    }
    if (currentDayValue) dayFilter.value = currentDayValue;
  }
  var pendingExpireItems = [];
  var pendingExpireByEmpId = {};
  var pendingExpireHiddenIdSet = {};
  var pendingExpireSearchQuery = "";
  var pendingExpireLoading = false;
  function updatePendingExpireBadge() {
    const btn = optEl("pendingExpireBtn");
    const countEl = optEl("pendingExpireCount");
    const modalBadge = optEl("pendingExpireModalBadge");
    const count = pendingExpireItems.length;
    if (countEl) countEl.textContent = String(count);
    if (btn) btn.classList.toggle("has-items", count > 0);
    if (modalBadge) modalBadge.textContent = count + " คน";
  }
  var PENDING_EXP_FILTER_IDS = [
    "pendingExpireSupervisorFilter",
    "pendingExpireExpireYearFilter",
    "pendingExpireExpireMonthFilter",
    "pendingExpireLineFilter",
    "pendingExpireSiteFilter"
  ];
  function getPendingExpireItemLinked(item) {
    const emp = item && item.empId && employees ? employees[item.empId] : null;
    const sup = emp ? (ceGetLinkedSupervisor(emp) || item.supervisor || "") : (item && item.supervisor ? item.supervisor : "");
    const line = emp ? (emp.line || emp.Line || item.line || "") : (item && item.line ? item.line : "");
    const site = emp ? (emp.site || item.site || "") : (item && item.site ? item.site : "");
    const expire = emp ? (emp.expire || item.expire || "") : (item && item.expire ? item.expire : "");
    return { sup, line, site, expire };
  }
  function populatePendingExpireFilterOptions() {
    const sups = [];
    const expYears = [];
    const lines = [];
    const sites = [];
    pendingExpireItems.forEach((item) => {
      if (!item) return;
      const info = getPendingExpireItemLinked(item);
      const ey = parseExpireYearStr(info.expire);
      if (info.sup) sups.push(info.sup);
      if (ey) expYears.push(ey);
      if (info.line) lines.push(info.line);
      if (info.site) sites.push(info.site);
    });
    setAllHistSelectOptions("pendingExpireSupervisorFilter", sups);
    setAllHistSelectOptions("pendingExpireExpireYearFilter", expYears, (a, b) => Number(b) - Number(a));
    setAllHistSelectOptions("pendingExpireLineFilter", lines);
    setAllHistSelectOptions("pendingExpireSiteFilter", sites);
    syncMultiDropdown("pendingExpireExpireMonthFilter");
  }
  function clearPendingExpireFilters() {
    PENDING_EXP_FILTER_IDS.forEach((id) => {
      const sel = optEl(id);
      if (sel) {
        Array.from(sel.options).forEach((o) => {
          o.selected = false;
        });
      }
      const searchIn = document.querySelector(`.multi-dropdown[data-multi-id="${id}"] .multi-dropdown-search`);
      if (searchIn) searchIn.value = "";
      syncMultiDropdown(id);
    });
    pendingExpireSearchQuery = "";
    const searchEl = optEl("pendingExpireSearchInput");
    if (searchEl) searchEl.value = "";
    renderPendingExpireTable();
  }
  function renderPendingExpireTable() {
    const wrap = optEl("pendingExpireListWrap");
    const summaryEl = optEl("pendingExpireSummaryText");
    const modalBadge = optEl("pendingExpireModalBadge");
    if (!wrap) return;
    if (pendingExpireLoading && pendingExpireItems.length === 0) {
      wrap.innerHTML = `<div class="pending-expire-empty">กำลังตรวจสอบสถานะการสอบล่าสุดจาก UTL e-Learning...</div>`;
      if (summaryEl) summaryEl.innerHTML = "";
      return;
    }
    const selSups = getAllHistMultiValues("pendingExpireSupervisorFilter").map((v) => v.toLowerCase());
    const selYears = getAllHistMultiValues("pendingExpireExpireYearFilter");
    const selMonths = getAllHistMultiValues("pendingExpireExpireMonthFilter");
    const selLines = getAllHistMultiValues("pendingExpireLineFilter").map((v) => v.toLowerCase());
    const selSites = getAllHistMultiValues("pendingExpireSiteFilter").map((v) => v.toLowerCase());
    const q = pendingExpireSearchQuery.trim().toLowerCase();
    const filtered = pendingExpireItems.filter((item) => {
      const info = getPendingExpireItemLinked(item);
      const ey = parseExpireYearStr(info.expire);
      const em = parseExpireMonthStr(info.expire);
      if (selSups.length > 0 && !selSups.includes(String(info.sup || "").trim().toLowerCase())) return false;
      if (selYears.length > 0 && !selYears.includes(ey)) return false;
      if (selMonths.length > 0 && !selMonths.includes(em)) return false;
      if (selLines.length > 0 && !selLines.includes(String(info.line || "").trim().toLowerCase())) return false;
      if (selSites.length > 0 && !selSites.includes(String(info.site || "").trim().toLowerCase())) return false;
      if (q) {
        const hay = [item.en, item.name, info.site, info.line, info.sup, item.recertify, item.cycleLabel, item.position]
          .map((x) => String(x || "").toLowerCase()).join(" ");
        if (hay.indexOf(q) < 0) return false;
      }
      return true;
    });
    if (modalBadge) modalBadge.textContent = `${filtered.length} คน`;
    if (summaryEl) {
      const leftText = filtered.length > 0
        ? `แสดง ${filtered.length} จาก ${pendingExpireItems.length} คน`
        : (pendingExpireItems.length === 0 ? "ไม่มีรายการรออัปเดต" : "ไม่พบรายการที่ตรงกับตัวกรอง");
      summaryEl.innerHTML = `<span>${escapeHtml(leftText)}</span><span>ทั้งหมดที่สอบผ่านครบ: ${pendingExpireItems.length} คน</span>`;
    }
    if (filtered.length === 0) {
      wrap.innerHTML = `<div class="pending-expire-empty">${pendingExpireItems.length === 0 ? "🎉 ไม่มีพนักงานที่สอบผ่านครบและรออัปเดตวันหมดอายุในขณะนี้" : "ไม่พบรายชื่อที่ตรงกับเงื่อนไขที่เลือก ลองล้างหรือเปลี่ยนตัวกรองด้านบน"}</div>`;
      return;
    }
    const canEditEmp = hasPermission("edit_employee");
    const rowsHtml = filtered.map((item) => {
      const info = getPendingExpireItemLinked(item);
      const photoUrl = sanitizeImageUrl(item.picture, DEFAULT_AVATAR_SM);
      const localDaysLeft = calculateDaysLeft(info.expire);
      const daysVal = Number.isNaN(localDaysLeft) ? (typeof item.daysLeft === "number" ? item.daysLeft : "-") : localDaysLeft;
      const statusText = typeof daysVal === "number" ? getStatus(daysVal) : (item.status || "-");
      const statusClass = String(statusText).toLowerCase().replace(" ", "-");
      const passedWhen = item.passedAt ? new Date(item.passedAt).toLocaleString("th-TH") : "-";
      const cycleBadge = item.recertify || item.cycleLabel || "-";
      const daysSuffix = typeof daysVal === "number" ? ` · ${daysVal} วัน` : "";
      const actionHtml = canEditEmp
        ? `<button type="button" class="pending-expire-update-btn" data-pending-edit="${escapeHtml(item.empId)}">✏️ อัปเดตวันหมดอายุ</button>`
        : `<span style="font-size:0.74rem;color:#64748b;">ดูอย่างเดียว</span>`;
      return `<tr>
        <td><img src="${escapeHtml(photoUrl)}" alt="${escapeHtml(item.name || item.en)}" class="employee-photo" referrerpolicy="no-referrer"></td>
        <td style="white-space:nowrap;"><strong>${escapeHtml(item.en || "-")}</strong></td>
        <td style="text-align:left;"><div class="pe-name">${escapeHtml(item.name || "-")}</div>${info.sup ? `<div class="pe-sup" title="${escapeHtml(info.sup)}">Sup: ${escapeHtml(info.sup)}</div>` : ""}</td>
        <td><div class="pe-site-line"><b>${escapeHtml(info.site || "-")}</b><br><span>${escapeHtml(info.line || "-")}</span></div></td>
        <td style="white-space:nowrap;"><span class="${getRecertifyClass(cycleBadge)}">${escapeHtml(cycleBadge)}</span></td>
        <td style="white-space:nowrap;"><span class="pending-expire-pass-pill">✓ ${escapeHtml(String(item.passed))}/${escapeHtml(String(item.total))} (100%)</span>${item.roundLabel ? `<div class="pe-round">${escapeHtml(item.roundLabel)}</div>` : ""}</td>
        <td class="pe-when" style="font-size:0.75rem;color:#475569;white-space:nowrap;">${escapeHtml(passedWhen)}</td>
        <td style="white-space:nowrap;font-weight:600;font-size:0.78rem;">${escapeHtml(formatDate(info.expire))}</td>
        <td style="white-space:nowrap;"><span class="status-badge status-${escapeHtml(statusClass)}">${escapeHtml(statusText)}${escapeHtml(daysSuffix)}</span></td>
        <td style="white-space:nowrap;">${actionHtml}</td>
      </tr>`;
    }).join("");
    wrap.innerHTML = `<div class="pending-expire-table-wrap">
      <table class="pending-expire-table">
        <thead>
          <tr>
            <th>PHOTO</th>
            <th>EN</th>
            <th>NAME</th>
            <th>SITE / LINE</th>
            <th>CERTIFY</th>
            <th>ผลสอบรอบล่าสุด</th>
            <th>บันทึกเมื่อ</th>
            <th>EXPIRE DATE</th>
            <th>STATUS</th>
            <th>ACTION</th>
          </tr>
        </thead>
        <tbody>${rowsHtml}</tbody>
      </table>
    </div>`;
    wrap.querySelectorAll("button[data-pending-edit]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const eid = btn.getAttribute("data-pending-edit") || "";
        if (eid) openPendingExpireEdit(eid);
      });
    });
  }
  function applyPendingExpireItems(items, hiddenIds) {
    const list = Array.isArray(items) ? items : [];
    pendingExpireItems = list;
    const nextMap = {};
    const nextHidden = {};
    list.forEach((it) => {
      if (it && it.empId) {
        nextMap[it.empId] = it;
        nextHidden[it.empId] = true;
      }
    });
    if (Array.isArray(hiddenIds)) {
      hiddenIds.forEach((hid) => {
        if (hid) nextHidden[String(hid)] = true;
      });
    }
    pendingExpireByEmpId = nextMap;
    pendingExpireHiddenIdSet = nextHidden;
    updatePendingExpireBadge();
    populatePendingExpireFilterOptions();
  }
  async function loadPendingExpireList() {
    if (!authToken) return;
    if (currentUserRole && !isFeatureAllowedForRole("employees_pending_expire", currentUserRole)) return;
    pendingExpireLoading = true;
    try {
      const res = await apiRequest("/api/employees/pending-expire");
      const items = res && Array.isArray(res.items) ? res.items : [];
      applyPendingExpireItems(items);
    } catch (e) {
    } finally {
      pendingExpireLoading = false;
      updatePendingExpireBadge();
      populatePendingExpireFilterOptions();
      const modal = optEl("pendingExpireModal");
      if (modal && modal.classList.contains("active")) {
        renderPendingExpireTable();
      }
      updateEmployeesTable();
      updateExpireTable();
    }
  }
  function openPendingExpireModal() {
    if (!isFeatureAllowedForRole("employees_pending_expire", currentUserRole)) {
      showNotification("คุณไม่มีสิทธิ์ดูรายการรออัปเดตวันหมดอายุ", "error");
      return;
    }
    const modal = optEl("pendingExpireModal");
    if (!modal) return;
    populatePendingExpireFilterOptions();
    modal.classList.add("active");
    renderPendingExpireTable();
    void loadPendingExpireList();
  }
  function closePendingExpireModal() {
    closeAllMultiDropdowns();
    const modal = optEl("pendingExpireModal");
    if (modal) modal.classList.remove("active");
  }
  function onPendingExpireSearchInput(val) {
    pendingExpireSearchQuery = String(val || "");
    renderPendingExpireTable();
  }
  function refreshPendingExpireList() {
    void loadPendingExpireList();
  }
  function openPendingExpireEdit(empId) {
    if (!hasPermission("edit_employee")) {
      showNotification("คุณไม่มีสิทธิ์แก้ไขข้อมูลพนักงาน", "error");
      return;
    }
    if (!employees[empId]) {
      showNotification("ไม่พบข้อมูลพนักงานในระบบ", "error");
      return;
    }
    closePendingExpireModal();
    editEmployee(empId);
  }
  var userRoleFilter = "all";
  var userSearchQuery = "";
  function resetUsersFilters() {
    userRoleFilter = currentUserRole === "user" ? "viewer" : (hasPermission("manage_admins") ? "all" : "editor");
    userSearchQuery = "";
    const input = optEl("userSearchInput");
    if (input) input.value = "";
    updateUsersTable();
  }
  var selectedUsernames = new Set();
  var lastFilteredUsernames = [];
  var bulkRoleDraftSet = new Set();
  function updateBulkRoleButton() {
    const btn = optEl("bulkRoleBtn");
    if (!btn) return;
    const count = selectedUsernames.size;
    if (count > 0) {
      btn.textContent = "🔄 เปลี่ยน Role (" + count + ")";
      btn.classList.add("has-selection");
    } else {
      btn.textContent = "🔄 เปลี่ยน Role";
      btn.classList.remove("has-selection");
    }
    const selAll = optEl("selectAllUsersCheckbox");
    if (selAll) {
      const selectable = lastFilteredUsernames.filter((u) => u !== "admin");
      const checkedCount = selectable.filter((u) => selectedUsernames.has(u)).length;
      selAll.checked = selectable.length > 0 && checkedCount === selectable.length;
      selAll.indeterminate = checkedCount > 0 && checkedCount < selectable.length;
    }
  }
  function renderBulkRoleList() {
    const listEl = optEl("bulkRoleList");
    const countEl = optEl("bulkRoleSelectedCount");
    if (!listEl) return;
    const names = lastFilteredUsernames.slice();
    if (names.length === 0) {
      listEl.innerHTML = `<div style="padding:1.25rem;text-align:center;color:#64748b;font-size:0.84rem;">ไม่มีผู้ใช้ในตัวกรองปัจจุบัน</div>`;
    } else {
      listEl.innerHTML = names.map((uname) => {
        const uData = users[uname] || {};
        const r = String(uData.role || "viewer").toLowerCase();
        const isLocked = uname === "admin";
        const checked = !isLocked && bulkRoleDraftSet.has(uname);
        return `<label class="bulk-role-item"${isLocked ? ' style="opacity:0.55;cursor:not-allowed;"' : ""}>
          <input type="checkbox" class="user-row-check" data-bulk-user="${escapeHtml(uname)}"${checked ? " checked" : ""}${isLocked ? " disabled" : ""}>
          <div class="bulk-role-item-info">
            <div class="bulk-role-item-name">${escapeHtml(uname)}${isLocked ? " (ล็อก)" : ""}</div>
            <div class="bulk-role-item-sub">${escapeHtml(uData.fullName || "-")}</div>
          </div>
          <span class="bulk-role-badge r-${escapeHtml(r)}">${escapeHtml(r)}</span>
        </label>`;
      }).join("");
      listEl.querySelectorAll("input[data-bulk-user]").forEach((cb) => {
        cb.addEventListener("change", () => {
          const uname = cb.getAttribute("data-bulk-user") || "";
          if (!uname || uname === "admin") return;
          if (cb.checked) bulkRoleDraftSet.add(uname);
          else bulkRoleDraftSet.delete(uname);
          if (countEl) countEl.textContent = "เลือกแล้ว " + bulkRoleDraftSet.size + " คน";
        });
      });
    }
    if (countEl) countEl.textContent = "เลือกแล้ว " + bulkRoleDraftSet.size + " คน";
  }
  function openBulkRoleModal() {
    if (!checkPermissionAndShow("bulk_role")) return;
    bulkRoleDraftSet = new Set();
    const preselected = Array.from(selectedUsernames).filter((u) => u !== "admin" && users[u]);
    if (preselected.length > 0) {
      preselected.forEach((u) => bulkRoleDraftSet.add(u));
    } else {
      lastFilteredUsernames.forEach((u) => {
        if (u !== "admin") bulkRoleDraftSet.add(u);
      });
    }
    renderBulkRoleList();
    const modal = optEl("bulkRoleModal");
    if (modal) modal.classList.add("active");
  }
  function closeBulkRoleModal() {
    const modal = optEl("bulkRoleModal");
    if (modal) modal.classList.remove("active");
  }
  async function saveBulkRole() {
    if (!checkPermissionAndShow("bulk_role")) return;
    const targets = Array.from(bulkRoleDraftSet).filter((u) => u !== "admin" && users[u]);
    const roleSel = optEl("bulkRoleSelect");
    const targetRole = roleSel ? roleSel.value : "";
    if (targets.length === 0) {
      showNotification("กรุณาเลือกผู้ใช้อย่างน้อย 1 คน", "error");
      return;
    }
    if (!targetRole) {
      showNotification("กรุณาเลือก Role ปลายทาง", "error");
      return;
    }
    const saveBtn = optEl("bulkRoleSaveBtn");
    if (saveBtn) {
      saveBtn.disabled = true;
      saveBtn.textContent = "กำลังบันทึก...";
    }
    try {
      const res = await apiRequest("/api/users/bulk-role", {
        method: "POST",
        body: JSON.stringify({ usernames: targets, role: targetRole })
      });
      const updatedCnt = res && Array.isArray(res.updated) ? res.updated.length : targets.length;
      selectedUsernames.clear();
      closeBulkRoleModal();
      await fetchSections(["users", "logs"]);
      showNotification("เปลี่ยน Role เป็น " + targetRole + " เรียบร้อยแล้ว (" + updatedCnt + " คน)", "success");
    } catch (err) {
      const msg = err instanceof Error ? err.message : "ไม่สามารถเปลี่ยน Role แบบกลุ่มได้";
      showNotification(msg, "error");
    } finally {
      if (saveBtn) {
        saveBtn.disabled = false;
        saveBtn.textContent = "💾 บันทึก Role";
      }
    }
  }
  function updateUsersTable() {
    const tbody = el("usersTable");
    const canManageAdmins = hasPermission("manage_admins");
    const canManageUsers = hasPermission("manage_users");
    const isUserRole = currentUserRole === "user";
    const canBulkRole = hasPermission("bulk_role");
    document.querySelectorAll('[data-user-role-filter="all"], [data-user-role-filter="admin"]').forEach((btn) => {
      btn.style.display = canManageAdmins ? "" : "none";
    });
    document.querySelectorAll('[data-user-role-filter="editor"], [data-user-role-filter="user"]').forEach((btn) => {
      btn.style.display = isUserRole ? "none" : "";
    });
    document.querySelectorAll("#users th.user-check-col").forEach((th) => {
      th.style.display = canBulkRole ? "" : "none";
    });
    if (isUserRole) {
      userRoleFilter = "viewer";
    } else if (!canManageAdmins && (userRoleFilter === "all" || userRoleFilter === "admin")) {
      userRoleFilter = "editor";
    }
    const rawEntries = Object.entries(users || {});
    const allEntries = canManageAdmins
      ? rawEntries
      : rawEntries.filter(([username, userData]) => {
          const r = String((userData && userData.role) || "").trim().toLowerCase();
          if (username.toLowerCase() === "admin" || r === "admin") return false;
          if (isUserRole && r !== "viewer") return false;
          return true;
        });
    if (!canBulkRole) {
      selectedUsernames.clear();
    } else {
      Array.from(selectedUsernames).forEach((u) => {
        if (!users[u] || u === "admin") selectedUsernames.delete(u);
      });
    }
    const counts = { all: allEntries.length, admin: 0, editor: 0, user: 0, viewer: 0 };
    allEntries.forEach(([, userData]) => {
      const r = String((userData && userData.role) || "").trim().toLowerCase();
      if (r === "admin" || r === "editor" || r === "user" || r === "viewer") counts[r]++;
    });
    Object.keys(counts).forEach((key) => {
      const badge = document.querySelector(`[data-role-count="${key}"]`);
      if (badge) badge.textContent = String(counts[key]);
    });
    document.querySelectorAll("[data-user-role-filter]").forEach((btn) => {
      const f = btn.getAttribute("data-user-role-filter") || "all";
      btn.classList.toggle("active", f === userRoleFilter);
    });
    const clearBtn = optEl("userSearchClearBtn");
    if (clearBtn) clearBtn.classList.toggle("visible", userSearchQuery.trim().length > 0);
    const q = userSearchQuery.trim().toLowerCase();
    const filtered = allEntries.filter(([username, userData]) => {
      const roleVal = String((userData && userData.role) || "").trim().toLowerCase();
      if (userRoleFilter !== "all" && roleVal !== userRoleFilter) return false;
      if (q) {
        const fullNameVal = String((userData && userData.fullName) || "").toLowerCase();
        if (username.toLowerCase().indexOf(q) < 0 && fullNameVal.indexOf(q) < 0 && roleVal.indexOf(q) < 0) {
          return false;
        }
      }
      return true;
    });
    lastFilteredUsernames = filtered.map(([u]) => u);
    const summaryEl = optEl("usersCountSummary");
    if (summaryEl) {
      summaryEl.textContent = (userRoleFilter !== "all" || q)
        ? `แสดง ${filtered.length} จาก ${allEntries.length} คน`
        : `ทั้งหมด ${allEntries.length} คน`;
    }
    if (filtered.length === 0) {
      tbody.innerHTML = `<tr class="users-empty-row"><td colspan="${canBulkRole ? 7 : 6}"><div>ไม่พบผู้ใช้ที่ตรงกับเงื่อนไขการค้นหา</div><button type="button" class="users-reset-inline-btn" id="usersEmptyResetBtn">ล้างตัวกรอง</button></td></tr>`;
      const resetBtn = optEl("usersEmptyResetBtn");
      if (resetBtn) resetBtn.addEventListener("click", resetUsersFilters);
      updateBulkRoleButton();
      return;
    }
    tbody.innerHTML = filtered.map(([username, userData]) => {
      const photoUrl = sanitizeImageUrl(userData.profilePicture, DEFAULT_AVATAR_SM);
      const displayName = userData.fullName || username;
      const details = `Username: ${username} | Role: ${userData.role}`;
      const isLocked = username === "admin";
      const isChecked = !isLocked && selectedUsernames.has(username);
      const roleLower = String(userData.role || "viewer").toLowerCase();
      const checkCol = canBulkRole
        ? `<td class="user-check-col">
            <input type="checkbox" class="user-row-check" data-select-user="${escapeHtml(username)}"${isChecked ? " checked" : ""}${isLocked ? " disabled title=\"ไม่สามารถเปลี่ยน Role ของบัญชี admin\"" : ""}>
          </td>`
        : "";
      return `
        <tr>
          ${checkCol}
          <td>
            <img src="${escapeHtml(photoUrl)}"
                 alt="${escapeHtml(displayName)}"
                 class="employee-photo"
                 referrerpolicy="no-referrer"
                 style="cursor: pointer;"
                 data-photo-url="${escapeHtml(photoUrl)}"
                 data-photo-name="${escapeHtml(displayName)}"
                 data-photo-details="${escapeHtml(details)}">
          </td>
          <td>${escapeHtml(username)}</td>
          <td>${escapeHtml(userData.fullName || "-")}</td>
          <td><span class="bulk-role-badge r-${escapeHtml(roleLower)}">${escapeHtml(userData.role)}</span></td>
          <td>${escapeHtml(formatTimestamp(userData.createdAt))}</td>
          <td>
            ${canManageUsers
              ? `<div class="action-buttons">
              <button class="btn btn-sm" data-user-action="edit" data-username="${escapeHtml(username)}">Edit</button>
              ${username !== "admin" ? `<button class="btn btn-danger btn-sm" data-user-action="delete" data-username="${escapeHtml(username)}">Delete</button>` : ""}
            </div>`
              : `<span style="font-size:0.78rem;color:#64748b;">ดูอย่างเดียว</span>`}
          </td>
        </tr>
      `;
    }).join("");
    bindPhotoClicks(tbody);
    tbody.querySelectorAll("input[data-select-user]").forEach((cb) => {
      cb.addEventListener("change", () => {
        const uname = cb.getAttribute("data-select-user") || "";
        if (!uname || uname === "admin") return;
        if (cb.checked) selectedUsernames.add(uname);
        else selectedUsernames.delete(uname);
        updateBulkRoleButton();
      });
    });
    tbody.querySelectorAll("button[data-user-action]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const username = btn.dataset.username || "";
        if (btn.dataset.userAction === "edit") editUser(username);
        else if (btn.dataset.userAction === "delete") void deleteUser(username);
      });
    });
    updateBulkRoleButton();
    updateTableActionButtons();
  }
  function syncUserRoleSelectOptions() {
    const roleSel = optEl("newRole");
    if (!roleSel) return;
    const canManageAdmins = hasPermission("manage_admins");
    const isUserRole = currentUserRole === "user";
    Array.from(roleSel.options).forEach((opt) => {
      const val = String(opt.value || "").trim().toLowerCase();
      let allowed = true;
      if (isUserRole) {
        allowed = val === "viewer";
      } else if (!canManageAdmins && val === "admin") {
        allowed = false;
      }
      opt.hidden = !allowed;
      opt.disabled = !allowed;
      opt.style.display = allowed ? "" : "none";
    });
    if (isUserRole) {
      roleSel.value = "viewer";
    } else if (!canManageAdmins && String(roleSel.value || "").trim().toLowerCase() === "admin") {
      roleSel.value = "";
    }
  }
  const DEFAULT_PROFILE_URL_PLACEHOLDER = "วาง URL รูปภาพ หรืออัปโหลดไฟล์ด้านล่าง (ไม่บังคับ)";
  const userPicEditor = {
    mode: "none",
    sourceType: "none",
    img: null,
    isPng: false,
    zoom: 1,
    offsetX: 0,
    offsetY: 0,
    rotation: 0,
    outputSize: 256,
    dirty: false,
    originalUrl: "",
    loadSeq: 0,
    metaTimer: null,
    dragging: false,
    dragStartX: 0,
    dragStartY: 0,
    dragOriginX: 0,
    dragOriginY: 0
  };
  function drawUserProfileToContext(ctx, size, fillWhiteBg) {
    const img = userPicEditor.img;
    ctx.clearRect(0, 0, size, size);
    if (fillWhiteBg) {
      ctx.fillStyle = "#ffffff";
      ctx.fillRect(0, 0, size, size);
    }
    if (!img || !img.naturalWidth || !img.naturalHeight) return;
    const minSide = Math.min(img.naturalWidth, img.naturalHeight);
    const scale = (size / minSide) * userPicEditor.zoom;
    const drawW = img.naturalWidth * scale;
    const drawH = img.naturalHeight * scale;
    const dx = userPicEditor.offsetX * (size / 256);
    const dy = userPicEditor.offsetY * (size / 256);
    ctx.save();
    ctx.translate(size / 2 + dx, size / 2 + dy);
    ctx.rotate((userPicEditor.rotation * Math.PI) / 180);
    ctx.imageSmoothingEnabled = true;
    if ("imageSmoothingQuality" in ctx) ctx.imageSmoothingQuality = "high";
    ctx.drawImage(img, -drawW / 2, -drawH / 2, drawW, drawH);
    ctx.restore();
  }
  function exportUserProfileDataUrl() {
    if (!userPicEditor.img) return "";
    const outSize = userPicEditor.outputSize || 256;
    const off = document.createElement("canvas");
    off.width = outSize;
    off.height = outSize;
    const ctx = off.getContext("2d");
    if (!ctx) return "";
    if (userPicEditor.isPng && outSize <= 384) {
      drawUserProfileToContext(ctx, outSize, false);
      const pngUrl = off.toDataURL("image/png");
      if (pngUrl.length <= 260000) return pngUrl;
    }
    drawUserProfileToContext(ctx, outSize, true);
    let jpgUrl = off.toDataURL("image/jpeg", 0.88);
    if (jpgUrl.length > 420000) {
      jpgUrl = off.toDataURL("image/jpeg", 0.76);
    }
    return jpgUrl;
  }
  function updateUserProfileMetaLabel(immediate) {
    const metaEl = optEl("profileOutputMeta");
    if (!metaEl) return;
    const size = userPicEditor.outputSize || 256;
    const updateNow = () => {
      if (userPicEditor.mode !== "canvas" || !userPicEditor.img) {
        metaEl.textContent = `${size}\xD7${size} px`;
        return;
      }
      try {
        const dataUrl = exportUserProfileDataUrl();
        const approxKb = Math.max(1, Math.round((dataUrl.length * 0.75) / 1024));
        metaEl.textContent = `${size}\xD7${size} px \xB7 ~${approxKb} KB`;
      } catch (_e) {
        metaEl.textContent = `${size}\xD7${size} px`;
      }
    };
    if (userPicEditor.metaTimer) {
      window.clearTimeout(userPicEditor.metaTimer);
      userPicEditor.metaTimer = null;
    }
    if (immediate) {
      updateNow();
    } else {
      metaEl.textContent = `${size}\xD7${size} px`;
      userPicEditor.metaTimer = window.setTimeout(updateNow, 120);
    }
  }
  function renderUserProfileCanvas(immediateMeta) {
    const canvas = optEl("profileCropCanvas");
    if (!canvas) return;
    const ctx = canvas.getContext("2d");
    if (!ctx) return;
    drawUserProfileToContext(ctx, canvas.width, !userPicEditor.isPng);
    const zoomRange = optEl("profileZoomRange");
    const zoomLabel = optEl("profileZoomValue");
    const pct = Math.round(userPicEditor.zoom * 100);
    if (zoomRange) zoomRange.value = String(pct);
    if (zoomLabel) zoomLabel.textContent = `${pct}%`;
    updateUserProfileMetaLabel(Boolean(immediateMeta));
  }
  function syncUserProfileEditorVisibility() {
    const preview = optEl("profilePreview");
    const canvas = optEl("profileCropCanvas");
    const fallbackImg = optEl("previewProfileImage");
    const resizeControls = optEl("profileResizeControls");
    const corsNote = optEl("profileCorsNote");
    const rotateBtn = optEl("profileRotateBtn");
    const resetBtn = optEl("profileResetBtn");
    const stageTip = optEl("profileStageTip");
    if (!preview) return;
    if (userPicEditor.mode === "none") {
      preview.style.display = "none";
      return;
    }
    preview.style.display = "block";
    const isCanvas = userPicEditor.mode === "canvas";
    if (canvas) canvas.style.display = isCanvas ? "block" : "none";
    if (fallbackImg) fallbackImg.style.display = isCanvas ? "none" : "block";
    if (resizeControls) resizeControls.style.display = isCanvas ? "flex" : "none";
    if (corsNote) corsNote.style.display = isCanvas ? "none" : "block";
    if (rotateBtn) rotateBtn.style.display = isCanvas ? "inline-flex" : "none";
    if (resetBtn) resetBtn.style.display = isCanvas ? "inline-flex" : "none";
    if (stageTip) {
      stageTip.textContent = isCanvas
        ? "ลากภาพเพื่อจัดตำแหน่ง · เลื่อนเมาส์เพื่อซูม"
        : "ตัวอย่างภาพจาก URL";
    }
  }
  function resetUserProfileEditor(clearUrlInput) {
    userPicEditor.loadSeq++;
    if (userPicEditor.metaTimer) {
      window.clearTimeout(userPicEditor.metaTimer);
      userPicEditor.metaTimer = null;
    }
    userPicEditor.mode = "none";
    userPicEditor.sourceType = "none";
    userPicEditor.img = null;
    userPicEditor.isPng = false;
    userPicEditor.zoom = 1;
    userPicEditor.offsetX = 0;
    userPicEditor.offsetY = 0;
    userPicEditor.rotation = 0;
    userPicEditor.outputSize = 256;
    userPicEditor.dirty = false;
    userPicEditor.originalUrl = "";
    userPicEditor.dragging = false;
    const fileInput = optEl("profilePictureFile");
    if (fileInput) fileInput.value = "";
    const sizeSelect = optEl("profileOutputSize");
    if (sizeSelect) sizeSelect.value = "256";
    const zoomRange = optEl("profileZoomRange");
    if (zoomRange) zoomRange.value = "100";
    const zoomVal = optEl("profileZoomValue");
    if (zoomVal) zoomVal.textContent = "100%";
    const urlInput = optEl("profilePicture");
    if (urlInput) {
      if (clearUrlInput) urlInput.value = "";
      urlInput.placeholder = DEFAULT_PROFILE_URL_PLACEHOLDER;
    }
    const dropHint = optEl("profileDropHint");
    if (dropHint) dropHint.textContent = "ลากไฟล์มาวางได้ · รองรับ PNG, JPG, GIF, WebP";
    const fallbackImg = optEl("previewProfileImage");
    if (fallbackImg) fallbackImg.src = "";
    syncUserProfileEditorVisibility();
  }
  function loadUserProfileIntoEditor(src, sourceType, isPngHint) {
    const safeSrc = sanitizeImageUrl(src, "");
    if (!safeSrc) {
      resetUserProfileEditor(false);
      return;
    }
    const seq = ++userPicEditor.loadSeq;
    userPicEditor.sourceType = sourceType;
    userPicEditor.originalUrl = safeSrc;
    userPicEditor.zoom = 1;
    userPicEditor.offsetX = 0;
    userPicEditor.offsetY = 0;
    userPicEditor.rotation = 0;
    userPicEditor.dirty = sourceType === "upload";
    userPicEditor.isPng = Boolean(
      isPngHint ||
      /^data:image\/(png|webp|gif);/i.test(safeSrc) ||
      /\.png(\?|$)/i.test(safeSrc)
    );
    const sizeSelect = optEl("profileOutputSize");
    userPicEditor.outputSize = sizeSelect ? (parseInt(sizeSelect.value, 10) || 256) : 256;

    const enterFallback = () => {
      if (seq !== userPicEditor.loadSeq) return;
      const fallbackImg = optEl("previewProfileImage");
      if (!fallbackImg) return;
      userPicEditor.img = null;
      userPicEditor.mode = "fallback";
      syncUserProfileEditorVisibility();
      fallbackImg.onload = () => {
        if (seq !== userPicEditor.loadSeq) return;
        syncUserProfileEditorVisibility();
      };
      fallbackImg.onerror = () => {
        if (seq !== userPicEditor.loadSeq) return;
        userPicEditor.mode = "none";
        syncUserProfileEditorVisibility();
      };
      fallbackImg.src = safeSrc;
    };

    const probeImg = new Image();
    const isDataUrl = /^data:image\//i.test(safeSrc);
    if (!isDataUrl) {
      probeImg.crossOrigin = "anonymous";
      probeImg.referrerPolicy = "no-referrer";
    }
    probeImg.onload = () => {
      if (seq !== userPicEditor.loadSeq) return;
      if (!isDataUrl) {
        try {
          const testCanvas = document.createElement("canvas");
          testCanvas.width = 2;
          testCanvas.height = 2;
          const tctx = testCanvas.getContext("2d");
          if (tctx) {
            tctx.drawImage(probeImg, 0, 0, 2, 2);
            testCanvas.toDataURL("image/png");
          }
        } catch (_corsErr) {
          enterFallback();
          return;
        }
      }
      userPicEditor.img = probeImg;
      userPicEditor.mode = "canvas";
      syncUserProfileEditorVisibility();
      renderUserProfileCanvas(true);
    };
    probeImg.onerror = () => {
      if (seq !== userPicEditor.loadSeq) return;
      if (!isDataUrl) {
        enterFallback();
      } else {
        userPicEditor.mode = "none";
        syncUserProfileEditorVisibility();
      }
    };
    probeImg.src = safeSrc;
  }
  function handleUserProfileFile(file) {
    if (!file) return;
    if (!file.type || !file.type.startsWith("image/")) {
      showNotification("กรุณาเลือกไฟล์รูปภาพเท่านั้น (PNG, JPG, GIF, WebP)", "error");
      return;
    }
    if (file.size > 15 * 1024 * 1024) {
      showNotification("ไฟล์รูปภาพใหญ่เกินไป (จำกัดไม่เกิน 15 MB)", "error");
      return;
    }
    const reader = new FileReader();
    reader.onload = () => {
      const dataUrl = typeof reader.result === "string" ? reader.result : "";
      if (!dataUrl) return;
      const urlInput = optEl("profilePicture");
      if (urlInput) {
        urlInput.value = "";
        urlInput.placeholder = `ใช้รูปที่อัปโหลดแล้ว (${file.name}) — หรือวาง URL ใหม่เพื่อแทนที่`;
      }
      const dropHint = optEl("profileDropHint");
      if (dropHint) {
        const kb = Math.max(1, Math.round(file.size / 1024));
        dropHint.textContent = `ไฟล์: ${file.name} (${kb} KB)`;
      }
      const isPngLike = file.type === "image/png" || file.type === "image/webp" || file.type === "image/gif";
      loadUserProfileIntoEditor(dataUrl, "upload", isPngLike);
    };
    reader.onerror = () => {
      showNotification("ไม่สามารถอ่านไฟล์รูปภาพได้", "error");
    };
    reader.readAsDataURL(file);
  }
  function getFinalUserProfilePictureValue() {
    const urlVal = (optEl("profilePicture") ? optEl("profilePicture").value : "").trim();
    if (userPicEditor.mode === "canvas" && userPicEditor.img) {
      if (userPicEditor.sourceType === "url" && !userPicEditor.dirty) {
        return urlVal;
      }
      if (userPicEditor.sourceType === "saved-data" && !userPicEditor.dirty) {
        return userPicEditor.originalUrl;
      }
      try {
        return exportUserProfileDataUrl();
      } catch (_e) {
        return urlVal || userPicEditor.originalUrl || "";
      }
    }
    if (userPicEditor.mode === "fallback") {
      return urlVal;
    }
    return urlVal;
  }
  async function saveUser(userData) {
    if (editingUser) {
      if (!checkPermissionAndShow("manage_users")) return;
    } else {
      if (!checkPermissionAndShow("add_user")) return;
    }
    const reqRole = String(userData.role || "").trim().toLowerCase();
    const targetName = String(editingUser || userData.username || "").trim().toLowerCase();
    if (currentUserRole === "user") {
      if (targetName === "admin" || reqRole !== "viewer") {
        showNotification("User สามารถเพิ่มได้เฉพาะบัญชีระดับ Viewer เท่านั้น", "error");
        return;
      }
      userData.role = "viewer";
    } else if (!hasPermission("manage_admins")) {
      const existingRole = editingUser && users[editingUser]
        ? String(users[editingUser].role || "").trim().toLowerCase()
        : "";
      if (targetName === "admin" || existingRole === "admin" || reqRole === "admin") {
        showNotification("Editor ไม่สามารถเพิ่ม แก้ไข หรือกำหนดสิทธิ์ระดับ Admin ได้", "error");
        return;
      }
    }
    const action = editingUser ? "\u0E41\u0E01\u0E49\u0E44\u0E02" : "\u0E40\u0E1E\u0E34\u0E48\u0E21";
    if (!await showModernConfirm(`\u0E04\u0E38\u0E13\u0E41\u0E19\u0E48\u0E43\u0E08\u0E2B\u0E23\u0E37\u0E2D\u0E44\u0E21\u0E48\u0E17\u0E35\u0E48\u0E08\u0E30${action}\u0E1C\u0E39\u0E49\u0E43\u0E0A\u0E49 ${userData.username}?`, action === "\u0E40\u0E1E\u0E34\u0E48\u0E21" ? "\u0E40\u0E1E\u0E34\u0E48\u0E21\u0E1C\u0E39\u0E49\u0E43\u0E0A\u0E49" : "\u0E1A\u0E31\u0E19\u0E17\u0E36\u0E01\u0E01\u0E32\u0E23\u0E41\u0E01\u0E49\u0E44\u0E02", "\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01")) {
      return;
    }
    try {
      if (editingUser) {
        await apiRequest(`/api/users/${encodeURIComponent(editingUser)}`, {
          method: "PUT",
          body: JSON.stringify(userData)
        });
      } else {
        await apiRequest("/api/users", {
          method: "POST",
          body: JSON.stringify(userData)
        });
      }
      await fetchSections(["users", "logs"]);
      if (currentUser && String(userData.username || "").trim().toLowerCase() === String(currentUser).trim().toLowerCase()) {
        const headerImg = optEl("currentUserProfile");
        if (headerImg) {
          headerImg.src = sanitizeImageUrl(userData.profilePicture, DEFAULT_AVATAR_SM);
        }
      }
      showNotification(`${action}\u0E1C\u0E39\u0E49\u0E43\u0E0A\u0E49 ${userData.username} \u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27`, "success");
      closeUserModal();
    } catch (err) {
      const msg = err instanceof Error ? err.message : "\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E1A\u0E31\u0E19\u0E17\u0E36\u0E01\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1C\u0E39\u0E49\u0E43\u0E0A\u0E49\u0E44\u0E14\u0E49";
      showNotification(msg, "error");
    }
  }
  async function deleteUser(username) {
    if (!checkPermissionAndShow("manage_users")) return;
    if (!hasPermission("manage_admins")) {
      const targetRole = users[username] ? String(users[username].role || "").trim().toLowerCase() : "";
      if (String(username || "").toLowerCase() === "admin" || targetRole === "admin") {
        showNotification("Editor ไม่สามารถลบผู้ใช้ระดับ Admin ได้", "error");
        return;
      }
    }
    if (!await showModernConfirm(`\u0E04\u0E38\u0E13\u0E41\u0E19\u0E48\u0E43\u0E08\u0E2B\u0E23\u0E37\u0E2D\u0E44\u0E21\u0E48\u0E17\u0E35\u0E48\u0E08\u0E30\u0E25\u0E1A\u0E1C\u0E39\u0E49\u0E43\u0E0A\u0E49 ${username}?`, "\u0E25\u0E1A\u0E1C\u0E39\u0E49\u0E43\u0E0A\u0E49", "\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01", "danger")) return;
    try {
      await apiRequest(`/api/users/${encodeURIComponent(username)}`, { method: "DELETE" });
      await fetchSections(["users", "logs"]);
      showNotification(`\u0E25\u0E1A\u0E1C\u0E39\u0E49\u0E43\u0E0A\u0E49 ${username} \u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27`, "success");
    } catch (err) {
      const msg = err instanceof Error ? err.message : "\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E25\u0E1A\u0E1C\u0E39\u0E49\u0E43\u0E0A\u0E49\u0E44\u0E14\u0E49";
      showNotification(msg, "error");
    }
  }
  function editUser(username) {
    if (!checkPermissionAndShow("manage_users")) return;
    const userData = users[username];
    if (!userData) return;
    if (!hasPermission("manage_admins") && (String(username || "").toLowerCase() === "admin" || String(userData.role || "").trim().toLowerCase() === "admin")) {
      showNotification("Editor ไม่สามารถแก้ไขผู้ใช้ระดับ Admin ได้", "error");
      return;
    }
    editingUser = username;
    el("userModalTitle").textContent = "Edit User";
    const usernameInput = el("newUsername");
    usernameInput.value = username;
    usernameInput.disabled = true;
    const passwordInput = el("newPassword");
    const confirmInput = el("confirmPassword");
    passwordInput.value = "";
    confirmInput.value = "";
    passwordInput.required = false;
    confirmInput.required = false;
    passwordInput.placeholder = "Leave blank to keep current password";
    confirmInput.placeholder = "Confirm new password";
    el("fullName").value = userData.fullName || "";
    syncUserRoleSelectOptions();
    el("newRole").value = userData.role;
    resetUserProfileEditor(true);
    const existingPic = String(userData.profilePicture || "").trim();
    const picInput = el("profilePicture");
    if (existingPic) {
      if (/^data:image\//i.test(existingPic)) {
        picInput.value = "";
        picInput.placeholder = "ใช้รูปที่อัปโหลดอยู่แล้ว — หรือวาง URL ใหม่เพื่อแทนที่";
        const dropHint = optEl("profileDropHint");
        if (dropHint) dropHint.textContent = "กำลังใช้รูปภาพที่อัปโหลดไว้ · ปรับขนาดหรืออัปโหลดใหม่ได้";
        loadUserProfileIntoEditor(existingPic, "saved-data", /^data:image\/(png|webp|gif);/i.test(existingPic));
      } else {
        picInput.value = existingPic;
        loadUserProfileIntoEditor(existingPic, "url", /\.png(\?|$)/i.test(existingPic));
      }
    }
    const userLookupEl = optEl("userEnLookupStatus");
    if (userLookupEl) {
      userLookupEl.style.display = "none";
      userLookupEl.innerHTML = "";
    }
    userLookupSeq++;
    if (userLookupTimer) window.clearTimeout(userLookupTimer);
    el("userModal").classList.add("active");
  }
  function openAddUserModal() {
    if (!checkPermissionAndShow("add_user")) return;
    editingUser = null;
    el("userModalTitle").textContent = currentUserRole === "user" ? "Add Viewer User" : "Add User";
    el("userForm").reset();
    syncUserRoleSelectOptions();
    el("newUsername").disabled = false;
    const passwordInput = el("newPassword");
    const confirmInput = el("confirmPassword");
    passwordInput.required = true;
    confirmInput.required = true;
    passwordInput.placeholder = "Enter password";
    confirmInput.placeholder = "Confirm password";
    resetUserProfileEditor(true);
    el("passwordMatch").style.display = "none";
    const userLookupEl = optEl("userEnLookupStatus");
    if (userLookupEl) {
      userLookupEl.style.display = "none";
      userLookupEl.innerHTML = "";
    }
    userLookupSeq++;
    if (userLookupTimer) window.clearTimeout(userLookupTimer);
    el("userModal").classList.add("active");
  }
  function closeUserModal() {
    el("userModal").classList.remove("active");
    resetUserProfileEditor(true);
    el("passwordMatch").style.display = "none";
    const userLookupEl = optEl("userEnLookupStatus");
    if (userLookupEl) {
      userLookupEl.style.display = "none";
      userLookupEl.innerHTML = "";
    }
    userLookupSeq++;
    if (userLookupTimer) window.clearTimeout(userLookupTimer);
    editingUser = null;
  }
  var NAV_TAB_THEMES = {
    dashboard: {
      grad: "linear-gradient(135deg, #0891b2 0%, #14b8a6 100%)",
      darkBg: "linear-gradient(135deg, rgba(34, 211, 238, 0.22) 0%, rgba(20, 184, 166, 0.16) 100%)",
      glow: "rgba(34, 211, 238, 0.44)"
    },
    employees: {
      grad: "linear-gradient(135deg, #6d28d9 0%, #4f46e5 100%)",
      darkBg: "linear-gradient(135deg, rgba(167, 139, 250, 0.24) 0%, rgba(99, 102, 241, 0.16) 100%)",
      glow: "rgba(139, 92, 246, 0.46)"
    },
    expire: {
      grad: "linear-gradient(135deg, #d97706 0%, #f59e0b 100%)",
      darkBg: "linear-gradient(135deg, rgba(251, 191, 36, 0.22) 0%, rgba(245, 158, 11, 0.15) 100%)",
      glow: "rgba(245, 158, 11, 0.44)"
    },
    logs: {
      grad: "linear-gradient(135deg, #059669 0%, #0284c7 100%)",
      darkBg: "linear-gradient(135deg, rgba(52, 211, 153, 0.22) 0%, rgba(56, 189, 248, 0.16) 100%)",
      glow: "rgba(16, 185, 129, 0.44)"
    },
    users: {
      grad: "linear-gradient(135deg, #e11d48 0%, #db2777 100%)",
      darkBg: "linear-gradient(135deg, rgba(251, 113, 133, 0.22) 0%, rgba(236, 72, 153, 0.16) 100%)",
      glow: "rgba(244, 63, 94, 0.45)"
    },
    company: {
      grad: "linear-gradient(135deg, #2563eb 0%, #0284c7 100%)",
      darkBg: "linear-gradient(135deg, rgba(56, 189, 248, 0.24) 0%, rgba(37, 99, 235, 0.2) 100%)",
      glow: "rgba(56, 189, 248, 0.46)"
    }
  };
  function updateNavTabIndicator(immediate) {
    const nav = optEl("mainNavTabs") || document.querySelector(".nav-tabs");
    const indicator = optEl("navTabIndicator");
    if (!nav || !indicator) return;
    const activeTab = nav.querySelector(".nav-tab.active");
    if (!activeTab || activeTab.style.display === "none" || activeTab.offsetWidth === 0) {
      indicator.style.opacity = "0";
      return;
    }
    const pageKey = activeTab.getAttribute("data-page") || "dashboard";
    const theme = NAV_TAB_THEMES[pageKey] || NAV_TAB_THEMES.dashboard;
    const isLightTheme = document.documentElement.getAttribute("data-theme") === "light";
    if (immediate) {
      indicator.style.transition = "none";
    }
    indicator.style.transform = `translateX(${activeTab.offsetLeft}px)`;
    indicator.style.width = `${activeTab.offsetWidth}px`;
    indicator.style.background = isLightTheme ? theme.grad : theme.darkBg;
    indicator.style.boxShadow = isLightTheme
      ? `0 6px 18px -4px ${theme.glow}, inset 0 1px 0 rgba(255, 255, 255, 0.32)`
      : `0 8px 22px -6px ${theme.glow}, inset 0 1px 0 rgba(255, 255, 255, 0.16)`;
    indicator.style.opacity = "1";
    if (immediate) {
      void indicator.offsetWidth;
      indicator.style.transition = "";
    }
    if (nav.scrollWidth > nav.clientWidth) {
      const targetScroll = activeTab.offsetLeft - (nav.clientWidth - activeTab.offsetWidth) / 2;
      if (typeof nav.scrollTo === "function") {
        nav.scrollTo({ left: Math.max(0, targetScroll), behavior: immediate ? "auto" : "smooth" });
      }
    }
  }
  function spawnNavTabRipple(tab, evt) {
    if (!tab || !evt || typeof evt.clientX !== "number") return;
    const rect = tab.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height) * 0.85;
    const ripple = document.createElement("span");
    ripple.className = "nav-tab-ripple";
    ripple.style.width = `${size}px`;
    ripple.style.height = `${size}px`;
    ripple.style.left = `${evt.clientX - rect.left - size / 2}px`;
    ripple.style.top = `${evt.clientY - rect.top - size / 2}px`;
    tab.appendChild(ripple);
    window.setTimeout(() => {
      if (ripple.parentNode) ripple.parentNode.removeChild(ripple);
    }, 600);
  }
  function switchPage(pageName, skipCheck) {
    var _a, _b;
    if (!skipCheck && currentUserRole && !isPageAllowedForRole(pageName, currentUserRole)) {
      const fallback = getFirstAllowedPageForRole(currentUserRole);
      showNotification("คุณไม่มีสิทธิ์เข้าดูเมนูนี้", "error");
      if (fallback && fallback !== pageName) switchPage(fallback, true);
      return;
    }
    const appEl = optEl("appContainer");
    if (appEl) appEl.setAttribute("data-active-page", pageName);
    document.querySelectorAll(".nav-tab").forEach((tab) => tab.classList.remove("active"));
    (_a = document.querySelector(`[data-page="${pageName}"]`)) == null ? void 0 : _a.classList.add("active");
    document.querySelectorAll(".page").forEach((page) => page.classList.remove("active"));
    (_b = optEl(pageName)) == null ? void 0 : _b.classList.add("active");
    updateNavTabIndicator(false);
    saveActivePage(pageName);
    if (pageName === "employees") {
      employeesPage = 1;
      updateEmployeesTable();
      void syncCompanyPositions(false);
      void loadPendingExpireList();
    } else if (pageName === "expire") {
      expirePage = 1;
      updateExpireTable();
      void syncCompanyPositions(false);
      void loadPendingExpireList();
    } else if (pageName === "logs") {
      logsPage = 1;
      updateLogsTable();
    } else if (pageName === "company") {
      if (!companyLoaded && !companyLoading) {
        void fetchCompanyEmployees(1);
      }
    }
  }
  function clearAllFilters() {
    el("searchInput").value = "";
    el("supervisorFilter").selectedIndex = -1;
    syncMultiDropdown("supervisorFilter");
    el("expireYearFilter").selectedIndex = -1;
    syncMultiDropdown("expireYearFilter");
    el("expireMonthFilter").selectedIndex = -1;
    syncMultiDropdown("expireMonthFilter");
    el("lineFilter").selectedIndex = -1;
    syncMultiDropdown("lineFilter");
    el("siteFilter").value = "";
    el("recertifyFilter").selectedIndex = -1;
    syncMultiDropdown("recertifyFilter");
    el("positionFilter").value = "";
    el("statusFilter").value = "";
    el("showDeleted").checked = false;
    const showHiddenCb = optEl("showHidden");
    if (showHiddenCb) showHiddenCb.checked = false;
    employeesPage = 1;
    updateEmployeesTable();
  }
  function clearExpireFilters() {
    el("expireSearchInput").value = "";
    el("expireRangeFilter").value = "all";
    el("expireSupervisorFilter").selectedIndex = -1;
    syncMultiDropdown("expireSupervisorFilter");
    el("expireExpireYearFilter").selectedIndex = -1;
    syncMultiDropdown("expireExpireYearFilter");
    el("expireExpireMonthFilter").selectedIndex = -1;
    syncMultiDropdown("expireExpireMonthFilter");
    el("expireLineFilter").value = "";
    el("expireSiteFilter").value = "";
    el("expireRecertifyFilter").selectedIndex = -1;
    syncMultiDropdown("expireRecertifyFilter");
    el("expirePositionFilter").value = "";
    expirePage = 1;
    updateExpireTable();
  }
  function clearLogFilters() {
    el("logTypeFilter").value = "";
    el("logUserFilter").value = "";
    const userSearchEl = optEl("logUserSearch");
    if (userSearchEl) userSearchEl.value = "";
    el("logYearFilter").value = "";
    el("logMonthFilter").value = "";
    el("logDayFilter").value = "";
    el("logDateFrom").value = "";
    el("logDateTo").value = "";
    logsPage = 1;
    updateLogsTable();
  }
  function openPhotoModal(imageUrl, name, details) {
    const modalImg = el("photoModalImage");
    modalImg.onerror = () => {
      if (modalImg.src !== DEFAULT_AVATAR_LG) {
        modalImg.src = DEFAULT_AVATAR_LG;
      }
    };
    modalImg.src = sanitizeImageUrl(imageUrl, DEFAULT_AVATAR_LG);
    el("photoModalName").textContent = name;
    el("photoModalDetails").textContent = details;
    el("photoModal").classList.add("active");
  }
  function closePhotoModal() {
    el("photoModal").classList.remove("active");
  }
  async function updateDataFromFirebase() {
    if (!checkPermissionAndShow("update_data")) return;
    const spinner = el("updateSpinner");
    const button = el("updateDataBtn");
    try {
      spinner.style.display = "inline-block";
      button.disabled = true;
      const data = await apiRequest("/api/refresh-log", { method: "POST" });
      applyAllData(data);
      void syncCompanyPositions(true);
      showNotification("\u0E2D\u0E31\u0E1B\u0E40\u0E14\u0E15\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E08\u0E32\u0E01\u0E40\u0E0B\u0E34\u0E23\u0E4C\u0E1F\u0E40\u0E27\u0E2D\u0E23\u0E4C\u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27", "success");
    } catch (err) {
      const msg = err instanceof Error ? err.message : "Unknown error";
      showNotification(`\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E2D\u0E31\u0E1B\u0E40\u0E14\u0E15\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E44\u0E14\u0E49: ${msg}`, "error");
    } finally {
      spinner.style.display = "none";
      button.disabled = false;
    }
  }
  function toggleExpireDateMode() {
    const mode = el("expireDateMode").value;
    const manualGroup = el("manualExpireGroup");
    const autoGroup = el("autoExpireGroup");
    const empExpire = el("empExpire");
    const empStartDate = el("empStartDate");
    if (mode === "manual") {
      manualGroup.style.display = "block";
      autoGroup.style.display = "none";
      empExpire.required = true;
      empStartDate.required = false;
    } else {
      manualGroup.style.display = "none";
      autoGroup.style.display = "block";
      empExpire.required = false;
      empStartDate.required = true;
      calculateExpireDate();
    }
  }
  function calculateExpireDate() {
    const mode = el("expireDateMode").value;
    const startDate = el("empStartDate").value;
    if (!startDate || mode === "manual") {
      el("calculatedExpire").style.display = "none";
      return;
    }
    const expireDate = new Date(startDate);
    if (mode === "auto-4m") expireDate.setMonth(expireDate.getMonth() + 4);
    else if (mode === "auto-6m") expireDate.setMonth(expireDate.getMonth() + 6);
    else if (mode === "auto-2y") expireDate.setFullYear(expireDate.getFullYear() + 2);
    const formattedDate = expireDate.toISOString().split("T")[0];
    el("calculatedExpireDate").textContent = formatDate(formattedDate);
    el("empExpire").value = formattedDate;
    el("calculatedExpire").style.display = "block";
  }
  function checkExistingEmployee(en) {
    const notification = el("enNotification");
    const notificationContent = el("enNotificationContent");
    const autoFillBtn = el("autoFillBtn");
    const companyBtn = optEl("companyAutoFillBtn");
    if (companyBtn) companyBtn.style.display = "none";
    lastCompanyLookupData = null;
    if (!en) {
      notification.style.display = "none";
      existingEmployeeData = null;
      return;
    }
    const normalized = en.toUpperCase();
    const existingEmployee = Object.entries(employees).find(
      ([, emp]) => (emp.en || "").toUpperCase() === normalized || (emp.EN || "").toUpperCase() === normalized
    );
    if (existingEmployee) {
      const [employeeId, empData] = existingEmployee;
      existingEmployeeData = { id: employeeId, data: empData };
      notification.style.display = "block";
      notification.style.background = "#fef3c7";
      notification.style.color = "#92400e";
      notification.style.border = "1px solid #fcd34d";
      notificationContent.innerHTML = empData.deleted ? `<strong>\u26A0\uFE0F \u0E1E\u0E1A EN \u0E19\u0E35\u0E49\u0E43\u0E19\u0E23\u0E30\u0E1A\u0E1A (\u0E16\u0E39\u0E01\u0E25\u0E1A\u0E41\u0E25\u0E49\u0E27)</strong><br>\u0E0A\u0E37\u0E48\u0E2D: ${escapeHtml(empData.name)}<br>\u0E15\u0E33\u0E41\u0E2B\u0E19\u0E48\u0E07: ${escapeHtml(empData.position)}<br>\u0E41\u0E1C\u0E19\u0E01: ${escapeHtml(empData.group)}` : `<strong>\u26A0\uFE0F EN \u0E19\u0E35\u0E49\u0E21\u0E35\u0E43\u0E19\u0E23\u0E30\u0E1A\u0E1A\u0E2D\u0E22\u0E39\u0E48\u0E41\u0E25\u0E49\u0E27</strong><br>\u0E0A\u0E37\u0E48\u0E2D: ${escapeHtml(empData.name)}<br>\u0E15\u0E33\u0E41\u0E2B\u0E19\u0E48\u0E07: ${escapeHtml(empData.position)}<br>\u0E41\u0E1C\u0E19\u0E01: ${escapeHtml(empData.group)}<br><em>\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E40\u0E1E\u0E34\u0E48\u0E21\u0E0B\u0E49\u0E33\u0E44\u0E14\u0E49 (\u0E23\u0E30\u0E1A\u0E1A\u0E08\u0E30\u0E16\u0E32\u0E21\u0E22\u0E37\u0E19\u0E22\u0E31\u0E19)</em>`;
      autoFillBtn.style.display = "block";
    } else {
      notification.style.display = "block";
      notification.style.background = "#dcfce7";
      notification.style.color = "#166534";
      notification.style.border = "1px solid #bbf7d0";
      notificationContent.innerHTML = "<strong>\u2705 EN \u0E19\u0E35\u0E49\u0E22\u0E31\u0E07\u0E44\u0E21\u0E48\u0E21\u0E35\u0E43\u0E19\u0E23\u0E30\u0E1A\u0E1A</strong><br>\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E40\u0E1E\u0E34\u0E48\u0E21\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E43\u0E2B\u0E21\u0E48\u0E44\u0E14\u0E49";
      autoFillBtn.style.display = "none";
      existingEmployeeData = null;
    }
  }
  function autoFillEmployeeData() {
    if (!existingEmployeeData) return;
    const empData = existingEmployeeData.data;
    el("empName").value = empData.name || "";
    const pictureUrl = empData.picture || "";
    const match = pictureUrl.match(/\/(\d{6})\.jpg$/);
    el("empPicture").value = match ? match[1] : "";
    el("empGroup").value = empData.group || "";
    el("empPosition").value = empData.position || "";
    el("empSupervisor").value = empData.supervisor || "";
    el("empLine").value = empData.line || empData.Line || "";
    el("empSite").value = empData.site || "";
    el("empRecertify").value = empData.recertify || "";
    el("empDohEmploy").value = empData.doh || empData.dohEmploy || "";
    el("empPicture").dispatchEvent(new Event("input"));
    const notification = el("enNotification");
    notification.style.background = "#dbeafe";
    notification.style.color = "#1e40af";
    notification.style.border = "1px solid #93c5fd";
    el("enNotificationContent").innerHTML = "<strong>\u{1F4CB} \u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E16\u0E39\u0E01\u0E19\u0E33\u0E21\u0E32\u0E43\u0E0A\u0E49\u0E41\u0E25\u0E49\u0E27</strong><br>\u0E01\u0E23\u0E38\u0E13\u0E32\u0E15\u0E23\u0E27\u0E08\u0E2A\u0E2D\u0E1A\u0E41\u0E25\u0E30\u0E1B\u0E23\u0E31\u0E1A\u0E1B\u0E23\u0E38\u0E07\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E15\u0E32\u0E21\u0E15\u0E49\u0E2D\u0E07\u0E01\u0E32\u0E23<br><em>\u0E42\u0E1B\u0E23\u0E14\u0E01\u0E33\u0E2B\u0E19\u0E14\u0E27\u0E31\u0E19\u0E2B\u0E21\u0E14\u0E2D\u0E32\u0E22\u0E38\u0E43\u0E2B\u0E21\u0E48</em>";
    el("autoFillBtn").style.display = "none";
    showNotification("\u0E19\u0E33\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E40\u0E14\u0E34\u0E21\u0E21\u0E32\u0E43\u0E0A\u0E49\u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27 \u0E01\u0E23\u0E38\u0E13\u0E32\u0E15\u0E23\u0E27\u0E08\u0E2A\u0E2D\u0E1A\u0E41\u0E25\u0E30\u0E01\u0E33\u0E2B\u0E19\u0E14\u0E27\u0E31\u0E19\u0E2B\u0E21\u0E14\u0E2D\u0E32\u0E22\u0E38\u0E43\u0E2B\u0E21\u0E48", "info");
  }
  function searchEmployees() {
    employeesPage = 1;
    updateEmployeesTable();
    showNotification("\u0E04\u0E49\u0E19\u0E2B\u0E32\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19\u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27", "info");
  }
  function searchExpire() {
    expirePage = 1;
    updateExpireTable();
    showNotification("\u0E04\u0E49\u0E19\u0E2B\u0E32\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E01\u0E32\u0E23\u0E2B\u0E21\u0E14\u0E2D\u0E32\u0E22\u0E38\u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27", "info");
  }
  let deleteLogsMode = "month";
  function formatLocalYMD(ms) {
    const d = new Date(ms);
    const y = String(d.getFullYear());
    const m = String(d.getMonth() + 1).padStart(2, "0");
    const day = String(d.getDate()).padStart(2, "0");
    return `${y}-${m}-${day}`;
  }
  function getWeekRangeFromYMD(ymd) {
    const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(String(ymd || "").trim());
    if (!match) return null;
    const y = parseInt(match[1], 10);
    const m = parseInt(match[2], 10);
    const day = parseInt(match[3], 10);
    const base = new Date(y, m - 1, day, 12, 0, 0);
    if (base.getFullYear() !== y || base.getMonth() !== m - 1 || base.getDate() !== day) return null;
    const dow = base.getDay();
    const diffToMon = dow === 0 ? -6 : 1 - dow;
    const mon = new Date(y, m - 1, day + diffToMon, 12, 0, 0);
    const sun = new Date(y, m - 1, day + diffToMon + 6, 12, 0, 0);
    return {
      from: formatLocalYMD(mon.getTime()),
      to: formatLocalYMD(sun.getTime())
    };
  }
  function setDeleteLogsMode(mode) {
    deleteLogsMode = mode || "month";
    document.querySelectorAll(".delete-mode-btn").forEach((btn) => {
      btn.classList.toggle("active", btn.getAttribute("data-delete-mode") === deleteLogsMode);
    });
    const monthGroup = optEl("deleteLogsMonthGroup");
    const weekGroup = optEl("deleteLogsWeekGroup");
    const dayGroup = optEl("deleteLogsDayGroup");
    const rangeGroup = optEl("deleteLogsRangeGroup");
    if (monthGroup) monthGroup.style.display = deleteLogsMode === "month" ? "" : "none";
    if (weekGroup) weekGroup.style.display = deleteLogsMode === "week" ? "" : "none";
    if (dayGroup) dayGroup.style.display = deleteLogsMode === "day" ? "" : "none";
    if (rangeGroup) rangeGroup.style.display = deleteLogsMode === "range" ? "" : "none";
    updateDeleteLogsPreview();
  }
  function openDeleteLogsModal() {
    if (!checkPermissionAndShow("delete_logs")) return;
    const years = [...new Set(Object.values(logs).filter((l) => l.at).map((l) => new Date(l.at).getFullYear()))].sort(
      (a, b) => b - a
    );
    const yearSelect = el("deleteLogsYear");
    yearSelect.innerHTML = '<option value="">Select Year</option>';
    years.forEach((year) => {
      const o = document.createElement("option");
      o.value = String(year);
      o.textContent = String(year);
      yearSelect.appendChild(o);
    });
    el("deleteLogsMonth").value = "";
    if (optEl("deleteLogsWeekDate")) el("deleteLogsWeekDate").value = "";
    if (optEl("deleteLogsWeekHint")) {
      el("deleteLogsWeekHint").textContent = "ระบบจะคำนวณช่วงวันจันทร์ถึงอาทิตย์ของวันที่เลือกให้อัตโนมัติ";
    }
    if (optEl("deleteLogsDayDate")) el("deleteLogsDayDate").value = "";
    if (optEl("deleteLogsDateFrom")) el("deleteLogsDateFrom").value = "";
    if (optEl("deleteLogsDateTo")) el("deleteLogsDateTo").value = "";
    setDeleteLogsMode("month");
    el("deleteLogsPreview").style.display = "none";
    el("confirmDeleteLogsBtn").disabled = true;
    el("deleteLogsModal").classList.add("active");
  }
  function closeDeleteLogsModal() {
    el("deleteLogsModal").classList.remove("active");
  }
  let pendingLogoDataUrl = "";
  const logoEditorState = {
    img: null,
    mime: "image/png",
    zoom: 1,
    offsetX: 0,
    offsetY: 0,
    outputSize: 256,
    bgColor: "transparent",
    removeBg: false,
    bgTolerance: 42,
    clipCircle: true,
    dirty: false,
    dragging: false,
    dragStartX: 0,
    dragStartY: 0,
    dragOriginX: 0,
    dragOriginY: 0
  };
  function getDefaultLogoUrl() {
    const img = optEl("headerLogoImg");
    return (img && img.getAttribute("data-default-logo")) || "";
  }
  function applyLogoUrlToDom(url) {
    document.querySelectorAll(".app-logo-img").forEach((img) => {
      img.setAttribute("src", url);
    });
    const preview = optEl("logoPreviewImg");
    if (preview) preview.setAttribute("src", url);
    if (url && document.head) {
      document.querySelectorAll('link[rel="icon"], link[rel="shortcut icon"], link[rel="apple-touch-icon"]').forEach((link) => {
        const clone = link.cloneNode(false);
        clone.setAttribute("href", url);
        if (link.parentNode) {
          link.parentNode.replaceChild(clone, link);
        }
      });
    }
  }
  function removeLogoCanvasBackground(ctx, size, tolerance) {
    const imgData = ctx.getImageData(0, 0, size, size);
    const data = imgData.data;
    const total = size * size;
    const samples = [];
    const pushIfOpaque = (x, y) => {
      if (x < 0 || y < 0 || x >= size || y >= size) return false;
      const idx = (y * size + x) * 4;
      if (data[idx + 3] > 200) {
        samples.push([data[idx], data[idx + 1], data[idx + 2]]);
        return true;
      }
      return false;
    };
    const half = size / 2;
    for (let a = 0; a < 48; a++) {
      const ang = (a / 48) * Math.PI * 2;
      const cos = Math.cos(ang);
      const sin = Math.sin(ang);
      for (let r = Math.floor(half) - 1; r > Math.floor(half * 0.55); r -= 2) {
        const sx = Math.round(half + cos * r);
        const sy = Math.round(half + sin * r);
        if (pushIfOpaque(sx, sy)) break;
      }
    }
    const step = Math.max(2, Math.floor(size / 24));
    for (let i = 0; i < size; i += step) {
      pushIfOpaque(i, 1);
      pushIfOpaque(i, size - 2);
      pushIfOpaque(1, i);
      pushIfOpaque(size - 2, i);
    }
    if (samples.length === 0) return;
    const buckets = {};
    let bestKey = "";
    let bestCount = 0;
    for (let i = 0; i < samples.length; i++) {
      const s = samples[i];
      const key = `${s[0] >> 4},${s[1] >> 4},${s[2] >> 4}`;
      if (!buckets[key]) buckets[key] = { count: 0, r: 0, g: 0, b: 0 };
      buckets[key].count += 1;
      buckets[key].r += s[0];
      buckets[key].g += s[1];
      buckets[key].b += s[2];
      if (buckets[key].count > bestCount) {
        bestCount = buckets[key].count;
        bestKey = key;
      }
    }
    if (!bestKey || !buckets[bestKey]) return;
    const bgR = buckets[bestKey].r / buckets[bestKey].count;
    const bgG = buckets[bestKey].g / buckets[bestKey].count;
    const bgB = buckets[bestKey].b / buckets[bestKey].count;
    const tol = Math.max(10, Math.min(95, Number(tolerance) || 42));
    const maxDist = tol * 1.48;
    const hardDist = tol * 0.88;
    const featherRange = Math.max(6, maxDist - hardDist);
    const colorDist = (idx) => {
      const dr = data[idx] - bgR;
      const dg = data[idx + 1] - bgG;
      const db = data[idx + 2] - bgB;
      return Math.sqrt(dr * dr + dg * dg + db * db);
    };
    const visited = new Uint8Array(total);
    const queue = new Int32Array(total);
    let qHead = 0;
    let qTail = 0;
    const enqueue = (p) => {
      if (visited[p]) return;
      visited[p] = 1;
      queue[qTail++] = p;
    };
    for (let x = 0; x < size; x++) {
      enqueue(x);
      enqueue((size - 1) * size + x);
    }
    for (let y = 1; y < size - 1; y++) {
      enqueue(y * size);
      enqueue(y * size + (size - 1));
    }
    for (let p = 0; p < total; p++) {
      if (data[p * 4 + 3] < 90) enqueue(p);
    }
    while (qHead < qTail) {
      const p = queue[qHead++];
      const idx = p * 4;
      const alpha = data[idx + 3];
      if (alpha >= 90) {
        const d = colorDist(idx);
        if (d > maxDist) continue;
        if (d <= hardDist) {
          data[idx + 3] = 0;
        } else {
          const factor = (d - hardDist) / featherRange;
          data[idx + 3] = Math.round(alpha * factor);
          continue;
        }
      }
      const x = p % size;
      const y = (p - x) / size;
      if (x > 0) enqueue(p - 1);
      if (x < size - 1) enqueue(p + 1);
      if (y > 0) enqueue(p - size);
      if (y < size - 1) enqueue(p + size);
    }
    const innerHard = tol * 0.64;
    const innerSoft = tol * 0.92;
    const innerRange = Math.max(4, innerSoft - innerHard);
    for (let p = 0; p < total; p++) {
      const idx = p * 4;
      const alpha = data[idx + 3];
      if (alpha === 0) continue;
      const d = colorDist(idx);
      if (d <= innerHard) {
        data[idx + 3] = 0;
      } else if (d < innerSoft) {
        const factor = (d - innerHard) / innerRange;
        data[idx + 3] = Math.min(alpha, Math.round(alpha * factor));
      }
    }
    ctx.putImageData(imgData, 0, 0);
  }
  function syncLogoEditorControlUi() {
    const zoomPct = Math.round(logoEditorState.zoom * 100);
    const zoomRange = optEl("logoZoomRange");
    if (zoomRange) zoomRange.value = String(zoomPct);
    const zoomValue = optEl("logoZoomValue");
    if (zoomValue) zoomValue.textContent = `${zoomPct}%`;
    const removeBgCheck = optEl("logoRemoveBgCheck");
    if (removeBgCheck) removeBgCheck.checked = Boolean(logoEditorState.removeBg);
    const clipCircleCheck = optEl("logoClipCircleCheck");
    if (clipCircleCheck) clipCircleCheck.checked = Boolean(logoEditorState.clipCircle);
    const tolRow = optEl("logoTolRow");
    if (tolRow) tolRow.classList.toggle("is-hidden", !logoEditorState.removeBg);
    const tolRange = optEl("logoBgTolRange");
    if (tolRange) tolRange.value = String(logoEditorState.bgTolerance);
    const tolValue = optEl("logoBgTolValue");
    if (tolValue) tolValue.textContent = String(logoEditorState.bgTolerance);
    document.querySelectorAll("#logoSizeGroup .logo-seg-btn").forEach((btn) => {
      const sz = parseInt(btn.getAttribute("data-logo-size") || "256", 10);
      btn.classList.toggle("is-active", sz === logoEditorState.outputSize);
    });
    document.querySelectorAll("#logoBgGroup .logo-seg-btn").forEach((btn) => {
      const bg = btn.getAttribute("data-logo-bg") || "transparent";
      btn.classList.toggle("is-active", bg === logoEditorState.bgColor);
    });
    const controls = optEl("logoEditorControls");
    if (controls) controls.classList.toggle("is-disabled", !logoEditorState.img);
    const frame = optEl("logoCanvasFrame");
    if (frame) {
      frame.classList.toggle("is-draggable", Boolean(logoEditorState.img));
      frame.style.borderRadius = logoEditorState.clipCircle ? "50%" : "14px";
    }
  }
  function renderLogoEditorCanvas(markDirty) {
    const canvas = optEl("logoEditorCanvas");
    const preview = optEl("logoPreviewImg");
    const info = optEl("logoFileInfo");
    const saveBtn = optEl("saveLogoBtn");
    const hint = optEl("logoStageHint");
    syncLogoEditorControlUi();
    if (!logoEditorState.img || !canvas) {
      pendingLogoDataUrl = "";
      if (canvas) canvas.style.display = "none";
      if (preview) preview.style.display = "block";
      if (hint) hint.textContent = "เลือกไฟล์รูปภาพด้านล่างเพื่อปรับขนาด ย่อ/ขยาย และลบพื้นหลัง";
      if (info) info.textContent = "รองรับการย่อ/ขยาย (50%–250%) ตัดกรอบวงกลม และลบพื้นหลังอัตโนมัติ";
      if (saveBtn) saveBtn.disabled = true;
      return;
    }
    if (markDirty) logoEditorState.dirty = true;
    const size = logoEditorState.outputSize || 256;
    canvas.width = size;
    canvas.height = size;
    canvas.style.display = "block";
    if (preview) preview.style.display = "none";
    const ctx = canvas.getContext("2d");
    if (!ctx) return;
    ctx.clearRect(0, 0, size, size);
    const img = logoEditorState.img;
    const natW = img.naturalWidth || img.width || size;
    const natH = img.naturalHeight || img.height || size;
    const baseScale = Math.max(size / natW, size / natH);
    const drawW = natW * baseScale * logoEditorState.zoom;
    const drawH = natH * baseScale * logoEditorState.zoom;
    const drawX = (size - drawW) / 2 + logoEditorState.offsetX * size;
    const drawY = (size - drawH) / 2 + logoEditorState.offsetY * size;
    const workCanvas = document.createElement("canvas");
    workCanvas.width = size;
    workCanvas.height = size;
    const wctx = workCanvas.getContext("2d");
    if (!wctx) return;
    wctx.clearRect(0, 0, size, size);
    wctx.imageSmoothingEnabled = true;
    if ("imageSmoothingQuality" in wctx) wctx.imageSmoothingQuality = "high";
    wctx.drawImage(img, drawX, drawY, drawW, drawH);
    if (logoEditorState.removeBg) {
      try {
        removeLogoCanvasBackground(wctx, size, logoEditorState.bgTolerance);
      } catch (e) {}
    }
    ctx.save();
    if (logoEditorState.clipCircle) {
      ctx.beginPath();
      ctx.arc(size / 2, size / 2, size / 2, 0, Math.PI * 2);
      ctx.closePath();
      ctx.clip();
    }
    if (logoEditorState.bgColor && logoEditorState.bgColor !== "transparent") {
      ctx.fillStyle = logoEditorState.bgColor;
      ctx.fillRect(0, 0, size, size);
    }
    ctx.drawImage(workCanvas, 0, 0);
    ctx.restore();
    let dataUrl = "";
    try {
      const needAlpha = logoEditorState.clipCircle || logoEditorState.removeBg || logoEditorState.bgColor === "transparent";
      const wantPng = needAlpha || logoEditorState.mime === "image/png";
      dataUrl = wantPng ? canvas.toDataURL("image/png") : canvas.toDataURL("image/jpeg", 0.9);
      const maxEncodedLen = 640000;
      if (dataUrl.length > maxEncodedLen) {
        dataUrl = canvas.toDataURL("image/webp", 0.88);
      }
      if (dataUrl.length > maxEncodedLen || !/^data:image\/(png|jpeg|webp);base64,/i.test(dataUrl)) {
        if (needAlpha) {
          const smaller = Math.min(256, size);
          const sc = document.createElement("canvas");
          sc.width = smaller;
          sc.height = smaller;
          const sctx = sc.getContext("2d");
          if (sctx) {
            sctx.drawImage(canvas, 0, 0, smaller, smaller);
            dataUrl = sc.toDataURL("image/png");
          }
        } else {
          dataUrl = canvas.toDataURL("image/jpeg", 0.84);
        }
      }
    } catch (err) {
      pendingLogoDataUrl = "";
      if (canvas) canvas.style.display = "none";
      if (preview) preview.style.display = "block";
      logoEditorState.img = null;
      syncLogoEditorControlUi();
      if (hint) hint.textContent = "เลือกไฟล์รูปภาพด้านล่างเพื่อปรับขนาด ย่อ/ขยาย และลบพื้นหลัง";
      if (info) info.textContent = "รองรับการย่อ/ขยาย (50%–250%) ตัดกรอบวงกลม และลบพื้นหลังอัตโนมัติ";
      if (saveBtn) saveBtn.disabled = true;
      return;
    }
    const b64Part = dataUrl.split(",")[1] || "";
    const approxKB = Math.max(1, Math.round((b64Part.length * 3) / 4 / 1024));
    const zoomPct = Math.round(logoEditorState.zoom * 100);
    pendingLogoDataUrl = dataUrl;
    if (hint) hint.textContent = "ลากภาพเพื่อจัดตำแหน่ง · เลื่อนลูกกลิ้งเมาส์เพื่อซูมเข้า/ออก";
    if (info) {
      const modeTag = logoEditorState.removeBg ? " · ลบพื้นหลังแล้ว" : (logoEditorState.clipCircle ? " · วงกลมโปร่งใส" : "");
      info.textContent = logoEditorState.dirty
        ? `พร้อมบันทึก: ${size}×${size} px · ซูม ${zoomPct}%${modeTag} · ประมาณ ${approxKB} KB`
        : `โลโก้ปัจจุบัน (${size}×${size} px${modeTag}) · ติ๊ก "ลบพื้นหลังอัตโนมัติ" หรือกดบันทึกเพื่อตัดเป็นวงกลมได้ทันที`;
    }
    if (saveBtn) saveBtn.disabled = !pendingLogoDataUrl;
  }
  function setLogoEditorZoom(nextZoom, markDirty) {
    const clamped = Math.min(2.5, Math.max(0.5, Number(nextZoom) || 1));
    logoEditorState.zoom = Math.round(clamped * 100) / 100;
    renderLogoEditorCanvas(markDirty);
  }
  function resetLogoEditorTransform(markDirty) {
    logoEditorState.zoom = 1;
    logoEditorState.offsetX = 0;
    logoEditorState.offsetY = 0;
    renderLogoEditorCanvas(markDirty);
  }
  function isSameOriginUrl(url) {
    if (!url) return false;
    if (url.startsWith("data:")) return true;
    try {
      const parsed = new URL(url, window.location.href);
      return parsed.origin === window.location.origin;
    } catch (e) {
      return !/^https?:\/\//i.test(url);
    }
  }
  function openLogoModal() {
    if (!checkPermissionAndShow("upload_logo")) return;
    pendingLogoDataUrl = "";
    logoEditorState.img = null;
    logoEditorState.mime = "image/png";
    logoEditorState.zoom = 1;
    logoEditorState.offsetX = 0;
    logoEditorState.offsetY = 0;
    logoEditorState.outputSize = 256;
    logoEditorState.bgColor = "transparent";
    logoEditorState.removeBg = false;
    logoEditorState.bgTolerance = 42;
    logoEditorState.clipCircle = true;
    logoEditorState.dirty = false;
    const input = optEl("logoFileInput");
    if (input) input.value = "";
    const saveBtn = optEl("saveLogoBtn");
    if (saveBtn) saveBtn.disabled = true;
    const headerImg = optEl("headerLogoImg");
    const currentSrc = (headerImg && headerImg.getAttribute("src")) || "";
    const preview = optEl("logoPreviewImg");
    if (preview) preview.setAttribute("src", currentSrc);
    renderLogoEditorCanvas(false);
    if (currentSrc && isSameOriginUrl(currentSrc)) {
      const existingImg = new Image();
      existingImg.onload = function() {
        logoEditorState.img = existingImg;
        logoEditorState.mime = "image/png";
        logoEditorState.dirty = false;
        renderLogoEditorCanvas(false);
      };
      existingImg.src = currentSrc;
    }
    const modal = optEl("logoModal");
    if (modal) modal.classList.add("active");
  }
  function closeLogoModal() {
    logoEditorState.dragging = false;
    const modal = optEl("logoModal");
    if (modal) modal.classList.remove("active");
  }
  function handleLogoFileSelect(e) {
    const file = e.target && e.target.files ? e.target.files[0] : null;
    const saveBtn = optEl("saveLogoBtn");
    if (!file) return;
    if (!/^image\/(png|jpeg|gif|webp)$/i.test(file.type)) {
      showNotification("รองรับเฉพาะไฟล์ PNG, JPG, GIF หรือ WebP เท่านั้น", "error");
      return;
    }
    const reader = new FileReader();
    reader.onload = function() {
      const img = new Image();
      img.onload = function() {
        logoEditorState.img = img;
        logoEditorState.mime = /^image\/(png|webp|gif)$/i.test(file.type) ? "image/png" : "image/jpeg";
        logoEditorState.zoom = 1;
        logoEditorState.offsetX = 0;
        logoEditorState.offsetY = 0;
        logoEditorState.dirty = true;
        renderLogoEditorCanvas(true);
      };
      img.onerror = function() {
        if (saveBtn) saveBtn.disabled = true;
        showNotification("ไม่สามารถอ่านไฟล์รูปภาพได้", "error");
      };
      img.src = String(reader.result || "");
    };
    reader.readAsDataURL(file);
  }
  function initLogoEditorInteractions() {
    const zoomRange = optEl("logoZoomRange");
    if (zoomRange) {
      zoomRange.addEventListener("input", () => {
        if (!logoEditorState.img) return;
        const pct = parseInt(zoomRange.value || "100", 10);
        setLogoEditorZoom(pct / 100, true);
      });
    }
    const zoomOutBtn = optEl("logoZoomOutBtn");
    if (zoomOutBtn) {
      zoomOutBtn.addEventListener("click", () => {
        if (!logoEditorState.img) return;
        setLogoEditorZoom(logoEditorState.zoom - 0.1, true);
      });
    }
    const zoomInBtn = optEl("logoZoomInBtn");
    if (zoomInBtn) {
      zoomInBtn.addEventListener("click", () => {
        if (!logoEditorState.img) return;
        setLogoEditorZoom(logoEditorState.zoom + 0.1, true);
      });
    }
    const resetTransformBtn = optEl("logoResetTransformBtn");
    if (resetTransformBtn) {
      resetTransformBtn.addEventListener("click", () => {
        if (!logoEditorState.img) return;
        resetLogoEditorTransform(true);
      });
    }
    const removeBgCheck = optEl("logoRemoveBgCheck");
    if (removeBgCheck) {
      removeBgCheck.addEventListener("change", () => {
        if (!logoEditorState.img) return;
        logoEditorState.removeBg = Boolean(removeBgCheck.checked);
        if (logoEditorState.removeBg) {
          logoEditorState.bgColor = "transparent";
        }
        renderLogoEditorCanvas(true);
      });
    }
    const clipCircleCheck = optEl("logoClipCircleCheck");
    if (clipCircleCheck) {
      clipCircleCheck.addEventListener("change", () => {
        if (!logoEditorState.img) return;
        logoEditorState.clipCircle = Boolean(clipCircleCheck.checked);
        renderLogoEditorCanvas(true);
      });
    }
    const tolRange = optEl("logoBgTolRange");
    if (tolRange) {
      tolRange.addEventListener("input", () => {
        if (!logoEditorState.img) return;
        logoEditorState.bgTolerance = parseInt(tolRange.value || "42", 10);
        renderLogoEditorCanvas(true);
      });
    }
    document.querySelectorAll("#logoSizeGroup .logo-seg-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        if (!logoEditorState.img) return;
        const nextSize = parseInt(btn.getAttribute("data-logo-size") || "256", 10);
        if ([128, 256, 384, 512].includes(nextSize)) {
          logoEditorState.outputSize = nextSize;
          renderLogoEditorCanvas(true);
        }
      });
    });
    document.querySelectorAll("#logoBgGroup .logo-seg-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        if (!logoEditorState.img) return;
        logoEditorState.bgColor = btn.getAttribute("data-logo-bg") || "transparent";
        renderLogoEditorCanvas(true);
      });
    });
    const frame = optEl("logoCanvasFrame");
    if (frame) {
      frame.addEventListener("pointerdown", (ev) => {
        if (!logoEditorState.img) return;
        logoEditorState.dragging = true;
        logoEditorState.dragStartX = ev.clientX;
        logoEditorState.dragStartY = ev.clientY;
        logoEditorState.dragOriginX = logoEditorState.offsetX;
        logoEditorState.dragOriginY = logoEditorState.offsetY;
        frame.classList.add("is-dragging");
        if (frame.setPointerCapture) {
          try { frame.setPointerCapture(ev.pointerId); } catch (e) {}
        }
      });
      frame.addEventListener("pointermove", (ev) => {
        if (!logoEditorState.dragging || !logoEditorState.img) return;
        const rect = frame.getBoundingClientRect();
        const span = Math.max(80, rect.width || 180);
        const dx = (ev.clientX - logoEditorState.dragStartX) / span;
        const dy = (ev.clientY - logoEditorState.dragStartY) / span;
        logoEditorState.offsetX = Math.max(-0.85, Math.min(0.85, logoEditorState.dragOriginX + dx));
        logoEditorState.offsetY = Math.max(-0.85, Math.min(0.85, logoEditorState.dragOriginY + dy));
        renderLogoEditorCanvas(true);
      });
      const stopDrag = (ev) => {
        if (!logoEditorState.dragging) return;
        logoEditorState.dragging = false;
        frame.classList.remove("is-dragging");
        if (ev && frame.releasePointerCapture) {
          try { frame.releasePointerCapture(ev.pointerId); } catch (e) {}
        }
      };
      frame.addEventListener("pointerup", stopDrag);
      frame.addEventListener("pointercancel", stopDrag);
      frame.addEventListener("wheel", (ev) => {
        if (!logoEditorState.img) return;
        ev.preventDefault();
        const delta = ev.deltaY < 0 ? 0.08 : -0.08;
        setLogoEditorZoom(logoEditorState.zoom + delta, true);
      }, { passive: false });
    }
  }
  async function saveUploadedLogo() {
    if (!checkPermissionAndShow("upload_logo")) return;
    if (!pendingLogoDataUrl) return;
    const saveBtn = optEl("saveLogoBtn");
    if (saveBtn) saveBtn.disabled = true;
    try {
      const res = await apiRequest("/api/logo/upload", {
        method: "POST",
        body: JSON.stringify({ dataUrl: pendingLogoDataUrl })
      });
      if (res && res.url) {
        applyLogoUrlToDom(res.url);
      }
      if (res && res.log && res.log.id && res.log.entry) {
        logs[res.log.id] = res.log.entry;
        updateLogsTable();
        updateLogFilters();
      }
      showNotification("\u0E2D\u0E31\u0E1B\u0E42\u0E2B\u0E25\u0E14\u0E42\u0E25\u0E42\u0E01\u0E49\u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27", "success");
      closeLogoModal();
    } catch (err) {
      const msg = err instanceof Error ? err.message : "\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E2D\u0E31\u0E1B\u0E42\u0E2B\u0E25\u0E14\u0E42\u0E25\u0E42\u0E01\u0E49\u0E44\u0E14\u0E49";
      showNotification(msg, "error");
      if (saveBtn) saveBtn.disabled = false;
    }
  }
  async function resetDefaultLogo() {
    if (!checkPermissionAndShow("upload_logo")) return;
    if (!await showModernConfirm("\u0E15\u0E49\u0E2D\u0E07\u0E01\u0E32\u0E23\u0E23\u0E35\u0E40\u0E0B\u0E47\u0E15\u0E42\u0E25\u0E42\u0E01\u0E49\u0E01\u0E25\u0E31\u0E1A\u0E40\u0E1B\u0E47\u0E19\u0E04\u0E48\u0E32\u0E40\u0E23\u0E34\u0E48\u0E21\u0E15\u0E49\u0E19\u0E2B\u0E23\u0E37\u0E2D\u0E44\u0E21\u0E48?", "\u0E23\u0E35\u0E40\u0E0B\u0E47\u0E15\u0E42\u0E25\u0E42\u0E01\u0E49", "\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01", "warning")) return;
    try {
      const res = await apiRequest("/api/logo/reset", { method: "POST" });
      const def = getDefaultLogoUrl();
      if (def) applyLogoUrlToDom(def);
      if (res && res.log && res.log.id && res.log.entry) {
        logs[res.log.id] = res.log.entry;
        updateLogsTable();
        updateLogFilters();
      }
      showNotification("\u0E23\u0E35\u0E40\u0E0B\u0E47\u0E15\u0E42\u0E25\u0E42\u0E01\u0E49\u0E01\u0E25\u0E31\u0E1A\u0E40\u0E1B\u0E47\u0E19\u0E04\u0E48\u0E32\u0E40\u0E23\u0E34\u0E48\u0E21\u0E15\u0E49\u0E19\u0E41\u0E25\u0E49\u0E27", "success");
      closeLogoModal();
    } catch (err) {
      const msg = err instanceof Error ? err.message : "\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E23\u0E35\u0E40\u0E0B\u0E47\u0E15\u0E42\u0E25\u0E42\u0E01\u0E49\u0E44\u0E14\u0E49";
      showNotification(msg, "error");
    }
  }
  var SITE_TITLES_STORAGE_KEY = "cs2_site_titles_v1";
  var DEFAULT_SITE_TITLES = {
    mainTitle: "Certification v3.0 Ultra",
    mainSubtitle: "UTL Recertification \u00B7 \u0E23\u0E30\u0E1A\u0E1A\u0E1A\u0E23\u0E34\u0E2B\u0E32\u0E23\u0E08\u0E31\u0E14\u0E01\u0E32\u0E23\u0E43\u0E1A\u0E23\u0E31\u0E1A\u0E23\u0E2D\u0E07\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19",
    examTitle: "UTL e-Learning \u00B7 \u0E23\u0E30\u0E1A\u0E1A\u0E15\u0E23\u0E27\u0E08\u0E2A\u0E2D\u0E1A\u0E2A\u0E16\u0E32\u0E19\u0E30\u0E41\u0E25\u0E30\u0E01\u0E32\u0E23\u0E2A\u0E2D\u0E1A\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19",
    cleanerTitle: "UTL e-Learning \u00B7 \u0E25\u0E1A\u0E1B\u0E23\u0E30\u0E27\u0E31\u0E15\u0E34\u0E01\u0E32\u0E23\u0E2A\u0E2D\u0E1A"
  };
  function readCurrentSiteTitlesFromDom() {
    const modal = optEl("siteTitlesModal");
    if (!modal) return { ...DEFAULT_SITE_TITLES };
    return {
      mainTitle: (modal.getAttribute("data-main-title") || "").trim() || DEFAULT_SITE_TITLES.mainTitle,
      mainSubtitle: (modal.getAttribute("data-main-subtitle") || "").trim() || DEFAULT_SITE_TITLES.mainSubtitle,
      examTitle: (modal.getAttribute("data-exam-title") || "").trim() || DEFAULT_SITE_TITLES.examTitle,
      cleanerTitle: (modal.getAttribute("data-cleaner-title") || "").trim() || DEFAULT_SITE_TITLES.cleanerTitle
    };
  }
  function renderStyledPortalHeaderTitle(el, rawTitle) {
    if (!el) return;
    const clean = String(rawTitle || "").trim();
    const m = clean.match(/^(.+?)\s+(v?\d+(?:\.\d+)*)(?:\s+(ULTRA|PRO|PLUS|MAX|BETA))?$/i);
    el.textContent = "";
    const nameSpan = document.createElement("span");
    nameSpan.className = "portal-brand-main-name";
    if (m) {
      nameSpan.textContent = m[1].trim();
      el.appendChild(nameSpan);
      const verSpan = document.createElement("span");
      verSpan.className = "portal-brand-main-ver";
      verSpan.textContent = m[2].trim();
      el.appendChild(verSpan);
      if (m[3]) {
        const badgeSpan = document.createElement("span");
        badgeSpan.className = "portal-brand-ultra-badge";
        badgeSpan.textContent = m[3].trim().toUpperCase();
        el.appendChild(badgeSpan);
      }
    } else {
      nameSpan.textContent = clean || DEFAULT_SITE_TITLES.mainTitle;
      el.appendChild(nameSpan);
    }
  }
  function updateSiteTitleLivePreview() {
    const mainIn = optEl("siteTitleMainInput");
    const subIn = optEl("siteTitleMainSubInput");
    const topPrev = optEl("siteTitlePreviewTop");
    const subPrev = optEl("siteTitlePreviewSub");
    const mainVal = (mainIn && mainIn.value.trim()) ? mainIn.value.trim() : DEFAULT_SITE_TITLES.mainTitle;
    const subVal = (subIn && subIn.value.trim()) ? subIn.value.trim() : DEFAULT_SITE_TITLES.mainSubtitle;
    if (topPrev) renderStyledPortalHeaderTitle(topPrev, mainVal);
    if (subPrev) subPrev.textContent = subVal;
  }
  function applySiteTitlesToDom(titles, broadcast) {
    const t = {
      mainTitle: (titles && typeof titles.mainTitle === "string" && titles.mainTitle.trim()) ? titles.mainTitle.trim() : DEFAULT_SITE_TITLES.mainTitle,
      mainSubtitle: (titles && typeof titles.mainSubtitle === "string" && titles.mainSubtitle.trim()) ? titles.mainSubtitle.trim() : DEFAULT_SITE_TITLES.mainSubtitle,
      examTitle: (titles && typeof titles.examTitle === "string" && titles.examTitle.trim()) ? titles.examTitle.trim() : DEFAULT_SITE_TITLES.examTitle,
      cleanerTitle: (titles && typeof titles.cleanerTitle === "string" && titles.cleanerTitle.trim()) ? titles.cleanerTitle.trim() : DEFAULT_SITE_TITLES.cleanerTitle
    };
    document.title = t.mainTitle;
    const loginTitleEl = optEl("loginTitle");
    if (loginTitleEl) loginTitleEl.textContent = t.mainTitle;
    const headerTitleEl = optEl("headerAppTitle");
    if (headerTitleEl) renderStyledPortalHeaderTitle(headerTitleEl, t.mainTitle);
    const headerSubEl = optEl("headerAppSubtitle");
    if (headerSubEl) headerSubEl.textContent = t.mainSubtitle;
    document.querySelectorAll('[data-cs2-main-title="1"]').forEach((node) => {
      node.textContent = t.mainTitle;
    });
    const modal = optEl("siteTitlesModal");
    if (modal) {
      modal.setAttribute("data-main-title", t.mainTitle);
      modal.setAttribute("data-main-subtitle", t.mainSubtitle);
      modal.setAttribute("data-exam-title", t.examTitle);
      modal.setAttribute("data-cleaner-title", t.cleanerTitle);
    }
    if (broadcast) {
      try {
        window.localStorage.setItem(SITE_TITLES_STORAGE_KEY, JSON.stringify({ ...t, updatedAt: Date.now() }));
      } catch (e) {
      }
    }
  }
  async function openSiteTitlesModal() {
    if (!checkPermissionAndShow("site_titles")) return;
    let current = readCurrentSiteTitlesFromDom();
    const mainIn = optEl("siteTitleMainInput");
    const mainSubIn = optEl("siteTitleMainSubInput");
    const examIn = optEl("siteTitleExamInput");
    const cleanerIn = optEl("siteTitleCleanerInput");
    if (mainIn) mainIn.value = current.mainTitle;
    if (mainSubIn) mainSubIn.value = current.mainSubtitle;
    if (examIn) examIn.value = current.examTitle;
    if (cleanerIn) cleanerIn.value = current.cleanerTitle;
    updateSiteTitleLivePreview();
    const modal = optEl("siteTitlesModal");
    if (modal) modal.classList.add("active");
    try {
      const res = await apiRequest("/api/site-titles", { method: "GET" });
      if (res && res.titles) {
        applySiteTitlesToDom(res.titles, false);
        if (mainIn) mainIn.value = res.titles.mainTitle || DEFAULT_SITE_TITLES.mainTitle;
        if (mainSubIn) mainSubIn.value = res.titles.mainSubtitle || DEFAULT_SITE_TITLES.mainSubtitle;
        if (examIn) examIn.value = res.titles.examTitle || DEFAULT_SITE_TITLES.examTitle;
        if (cleanerIn) cleanerIn.value = res.titles.cleanerTitle || DEFAULT_SITE_TITLES.cleanerTitle;
        updateSiteTitleLivePreview();
      }
    } catch (e) {
    }
    if (mainIn) {
      try { mainIn.focus(); } catch (e) {}
    }
  }
  function closeSiteTitlesModal() {
    const modal = optEl("siteTitlesModal");
    if (modal) modal.classList.remove("active");
  }
  function syncAllThreeSiteTitles() {
    const mainIn = optEl("siteTitleMainInput");
    const examIn = optEl("siteTitleExamInput");
    const cleanerIn = optEl("siteTitleCleanerInput");
    const baseName = mainIn ? mainIn.value.trim() : "";
    if (!baseName) {
      showNotification("\u0E01\u0E23\u0E38\u0E13\u0E32\u0E01\u0E23\u0E2D\u0E01\u0E0A\u0E37\u0E48\u0E2D\u0E2B\u0E19\u0E49\u0E32\u0E2B\u0E25\u0E31\u0E01\u0E01\u0E48\u0E2D\u0E19", "warning");
      return;
    }
    if (examIn) examIn.value = baseName;
    if (cleanerIn) cleanerIn.value = baseName;
    showNotification("\u0E04\u0E31\u0E14\u0E25\u0E2D\u0E01\u0E0A\u0E37\u0E48\u0E2D\u0E44\u0E1B\u0E17\u0E31\u0E49\u0E07 3 \u0E2B\u0E19\u0E49\u0E32\u0E41\u0E25\u0E49\u0E27 \u0E01\u0E14\u0E1A\u0E31\u0E19\u0E17\u0E36\u0E01\u0E40\u0E1E\u0E37\u0E48\u0E2D\u0E43\u0E0A\u0E49\u0E07\u0E32\u0E19", "info");
  }
  async function saveSiteTitles() {
    if (!checkPermissionAndShow("site_titles")) return;
    const mainIn = optEl("siteTitleMainInput");
    const mainSubIn = optEl("siteTitleMainSubInput");
    const examIn = optEl("siteTitleExamInput");
    const cleanerIn = optEl("siteTitleCleanerInput");
    const mainTitle = mainIn ? mainIn.value.trim() : "";
    const mainSubtitle = mainSubIn ? mainSubIn.value.trim() : DEFAULT_SITE_TITLES.mainSubtitle;
    const examTitle = examIn ? examIn.value.trim() : "";
    const cleanerTitle = cleanerIn ? cleanerIn.value.trim() : "";
    if (!mainTitle || !mainSubtitle || !examTitle || !cleanerTitle) {
      showNotification("\u0E01\u0E23\u0E38\u0E13\u0E32\u0E01\u0E23\u0E2D\u0E01\u0E0A\u0E37\u0E48\u0E2D\u0E40\u0E27\u0E47\u0E1A\u0E40\u0E1E\u0E08\u0E41\u0E25\u0E30\u0E04\u0E33\u0E2D\u0E18\u0E34\u0E1A\u0E32\u0E22\u0E22\u0E48\u0E2D\u0E22\u0E43\u0E2B\u0E49\u0E04\u0E23\u0E1A\u0E17\u0E38\u0E01\u0E0A\u0E48\u0E2D\u0E07", "warning");
      return;
    }
    const saveBtn = optEl("saveSiteTitlesBtn");
    if (saveBtn) saveBtn.disabled = true;
    try {
      const res = await apiRequest("/api/site-titles/save", {
        method: "POST",
        body: JSON.stringify({ mainTitle, mainSubtitle, examTitle, cleanerTitle })
      });
      if (res && res.titles) {
        applySiteTitlesToDom(res.titles, true);
      }
      if (res && res.log && res.log.id && res.log.entry) {
        logs[res.log.id] = res.log.entry;
        updateLogsTable();
        updateLogFilters();
      }
      showNotification("\u0E1A\u0E31\u0E19\u0E17\u0E36\u0E01\u0E0A\u0E37\u0E48\u0E2D\u0E40\u0E27\u0E47\u0E1A\u0E40\u0E1E\u0E08\u0E17\u0E31\u0E49\u0E07 3 \u0E2B\u0E19\u0E49\u0E32\u0E41\u0E25\u0E30\u0E2B\u0E19\u0E49\u0E32 Login \u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27", "success");
      closeSiteTitlesModal();
    } catch (err) {
      const msg = err instanceof Error ? err.message : "\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E1A\u0E31\u0E19\u0E17\u0E36\u0E01\u0E0A\u0E37\u0E48\u0E2D\u0E40\u0E27\u0E47\u0E1A\u0E40\u0E1E\u0E08\u0E44\u0E14\u0E49";
      showNotification(msg, "error");
    } finally {
      if (saveBtn) saveBtn.disabled = false;
    }
  }
  async function resetDefaultSiteTitles() {
    if (!checkPermissionAndShow("site_titles")) return;
    if (!await showModernConfirm("\u0E15\u0E49\u0E2D\u0E07\u0E01\u0E32\u0E23\u0E23\u0E35\u0E40\u0E0B\u0E47\u0E15\u0E0A\u0E37\u0E48\u0E2D\u0E40\u0E27\u0E47\u0E1A\u0E40\u0E1E\u0E08\u0E17\u0E31\u0E49\u0E07 3 \u0E2B\u0E19\u0E49\u0E32\u0E01\u0E25\u0E31\u0E1A\u0E40\u0E1B\u0E47\u0E19\u0E04\u0E48\u0E32\u0E40\u0E23\u0E34\u0E48\u0E21\u0E15\u0E49\u0E19\u0E2B\u0E23\u0E37\u0E2D\u0E44\u0E21\u0E48?", "\u0E23\u0E35\u0E40\u0E0B\u0E47\u0E15\u0E0A\u0E37\u0E48\u0E2D\u0E40\u0E27\u0E47\u0E1A\u0E40\u0E1E\u0E08", "\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01", "warning")) return;
    try {
      const res = await apiRequest("/api/site-titles/reset", { method: "POST" });
      const titles = (res && res.titles) ? res.titles : DEFAULT_SITE_TITLES;
      applySiteTitlesToDom(titles, true);
      if (res && res.log && res.log.id && res.log.entry) {
        logs[res.log.id] = res.log.entry;
        updateLogsTable();
        updateLogFilters();
      }
      showNotification("\u0E23\u0E35\u0E40\u0E0B\u0E47\u0E15\u0E0A\u0E37\u0E48\u0E2D\u0E40\u0E27\u0E47\u0E1A\u0E40\u0E1E\u0E08\u0E01\u0E25\u0E31\u0E1A\u0E40\u0E1B\u0E47\u0E19\u0E04\u0E48\u0E32\u0E40\u0E23\u0E34\u0E48\u0E21\u0E15\u0E49\u0E19\u0E41\u0E25\u0E49\u0E27", "success");
      closeSiteTitlesModal();
    } catch (err) {
      const msg = err instanceof Error ? err.message : "\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E23\u0E35\u0E40\u0E0B\u0E47\u0E15\u0E0A\u0E37\u0E48\u0E2D\u0E40\u0E27\u0E47\u0E1A\u0E40\u0E1E\u0E08\u0E44\u0E14\u0E49";
      showNotification(msg, "error");
    }
  }
  function getDeleteLogsSelection() {
    const monthNames = ["", "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    if (deleteLogsMode === "month") {
      const year = el("deleteLogsYear").value;
      const month = el("deleteLogsMonth").value;
      if (!year || !month) return null;
      const yNum = parseInt(year, 10);
      const mNum = parseInt(month, 10);
      return {
        mode: "month",
        payload: { mode: "month", year: yNum, month: mNum },
        label: `${monthNames[mNum]} ${yNum}`,
        match: (log) => {
          const d = new Date(log.at);
          return d.getFullYear() === yNum && d.getMonth() + 1 === mNum;
        }
      };
    }
    if (deleteLogsMode === "week") {
      const weekDateEl = optEl("deleteLogsWeekDate");
      const hintEl = optEl("deleteLogsWeekHint");
      const val = weekDateEl ? weekDateEl.value.trim() : "";
      const range = getWeekRangeFromYMD(val);
      if (!range) {
        if (hintEl) hintEl.textContent = "ระบบจะคำนวณช่วงวันจันทร์ถึงอาทิตย์ของวันที่เลือกให้อัตโนมัติ";
        return null;
      }
      if (hintEl) hintEl.textContent = `ช่วงสัปดาห์ที่จะลบ: ${range.from} ถึง ${range.to} (จันทร์–อาทิตย์)`;
      return {
        mode: "week",
        payload: { mode: "week", date: val },
        label: `${range.from} ถึง ${range.to} (รายอาทิตย์)`,
        match: (log) => {
          const ymd = formatLocalYMD(log.at);
          return ymd >= range.from && ymd <= range.to;
        }
      };
    }
    if (deleteLogsMode === "day") {
      const dayEl = optEl("deleteLogsDayDate");
      const val = dayEl ? dayEl.value.trim() : "";
      if (!/^\d{4}-\d{2}-\d{2}$/.test(val)) return null;
      return {
        mode: "day",
        payload: { mode: "day", date: val },
        label: `วันที่ ${val}`,
        match: (log) => formatLocalYMD(log.at) === val
      };
    }
    if (deleteLogsMode === "range") {
      const fromEl = optEl("deleteLogsDateFrom");
      const toEl = optEl("deleteLogsDateTo");
      const from = fromEl ? fromEl.value.trim() : "";
      const to = toEl ? toEl.value.trim() : "";
      if (!/^\d{4}-\d{2}-\d{2}$/.test(from) || !/^\d{4}-\d{2}-\d{2}$/.test(to)) return null;
      if (from > to) {
        return { invalidRange: true, label: `${from} ถึง ${to}` };
      }
      return {
        mode: "range",
        payload: { mode: "range", dateFrom: from, dateTo: to },
        label: `${from} ถึง ${to}`,
        match: (log) => {
          const ymd = formatLocalYMD(log.at);
          return ymd >= from && ymd <= to;
        }
      };
    }
    return null;
  }
  function updateDeleteLogsPreview() {
    const preview = el("deleteLogsPreview");
    const countEl = el("deleteLogsCount");
    const confirmBtn = el("confirmDeleteLogsBtn");
    const sel = getDeleteLogsSelection();
    if (!sel) {
      preview.style.display = "none";
      confirmBtn.disabled = true;
      return;
    }
    if (sel.invalidRange) {
      countEl.innerHTML = `<strong style="color:#b91c1c;">วันที่เริ่มต้นต้องไม่มากกว่าวันที่สิ้นสุด</strong><br><small>กรุณาตรวจสอบช่วงวันที่ ${escapeHtml(sel.label)}</small>`;
      preview.style.display = "block";
      confirmBtn.disabled = true;
      return;
    }
    const logsToDelete = Object.entries(logs).filter(([, log]) => log && log.at && sel.match(log));
    countEl.innerHTML = `
    <strong>พบ ${logsToDelete.length} รายการ</strong> (${escapeHtml(sel.label)})<br>
    ${logsToDelete.length > 0 ? "<small>ข้อมูลเหล่านี้จะถูกลบถาวรและไม่สามารถกู้คืนได้</small>" : "<small>ไม่พบ logs ในช่วงเวลาที่เลือก</small>"}
  `;
    preview.style.display = "block";
    confirmBtn.disabled = logsToDelete.length === 0;
  }
  async function confirmDeleteLogs() {
    const spinner = el("deleteLogsSpinner");
    const confirmBtn = el("confirmDeleteLogsBtn");
    const sel = getDeleteLogsSelection();
    if (!sel || sel.invalidRange) return;
    const count = Object.values(logs).filter((log) => log && log.at && sel.match(log)).length;
    if (count === 0) {
      showNotification("\u0E44\u0E21\u0E48\u0E1E\u0E1A logs \u0E43\u0E19\u0E0A\u0E48\u0E27\u0E07\u0E40\u0E27\u0E25\u0E32\u0E17\u0E35\u0E48\u0E40\u0E25\u0E37\u0E2D\u0E01", "warning");
      return;
    }
    const confirmed = await showModernConfirm(
      `\u0E04\u0E38\u0E13\u0E41\u0E19\u0E48\u0E43\u0E08\u0E2B\u0E23\u0E37\u0E2D\u0E44\u0E21\u0E48\u0E17\u0E35\u0E48\u0E08\u0E30\u0E25\u0E1A Activity Logs \u0E17\u0E31\u0E49\u0E07\u0E2B\u0E21\u0E14 ${count} \u0E23\u0E32\u0E22\u0E01\u0E32\u0E23 (${sel.label})?

\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E17\u0E35\u0E48\u0E25\u0E1A\u0E41\u0E25\u0E49\u0E27\u0E08\u0E30\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E01\u0E39\u0E49\u0E04\u0E37\u0E19\u0E44\u0E14\u0E49`,
      "\u0E25\u0E1A Logs",
      "\u0E22\u0E01\u0E40\u0E25\u0E34\u0E01",
      "danger"
    );
    if (!confirmed) return;
    try {
      spinner.style.display = "inline-block";
      confirmBtn.disabled = true;
      const res = await apiRequest("/api/logs/delete-by-month", {
        method: "POST",
        body: JSON.stringify(sel.payload)
      });
      await fetchSections(["logs"]);
      showNotification(`\u0E25\u0E1A Activity Logs ${res.count} \u0E23\u0E32\u0E22\u0E01\u0E32\u0E23 (${sel.label}) \u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27`, "success");
      closeDeleteLogsModal();
    } catch (err) {
      const msg = err instanceof Error ? err.message : "Unknown error";
      showNotification(`\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E25\u0E1A Activity Logs \u0E44\u0E14\u0E49: ${msg}`, "error");
    } finally {
      spinner.style.display = "none";
      confirmBtn.disabled = false;
    }
  }
  function normalizeEmpSite(emp) {
    return emp && emp.site && String(emp.site).trim() ? String(emp.site).trim() : "Unspecified";
  }
  function getUniqueSitesFromList(empList) {
    const seen = new Set();
    (empList || []).forEach((emp) => {
      const s = normalizeEmpSite(emp);
      if (s) seen.add(s);
    });
    return [...seen].sort((a, b) => {
      if (a === "Unspecified") return 1;
      if (b === "Unspecified") return -1;
      return a.localeCompare(b);
    });
  }
  function getSiteAlertModalSvg(kind) {
    if (kind === "danger") {
      return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
    }
    if (kind === "warning") {
      return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>';
    }
    if (kind === "success") {
      return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>';
    }
    if (kind === "calendar") {
      return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>';
    }
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/><path d="M9 18v.01"/></svg>';
  }
  function setSiteAlertModalHeader(titleText, subtitleText, tone, iconKind) {
    el("siteAlertModalTitle").textContent = titleText;
    const subEl = optEl("siteAlertModalSubtitle");
    if (subEl) subEl.textContent = subtitleText || "";
    const emblem = optEl("siteAlertHeaderEmblem");
    if (emblem) {
      emblem.className = `sa-header-emblem tone-${tone || "info"}`;
      emblem.innerHTML = getSiteAlertModalSvg(iconKind || tone || "info");
    }
  }
  function buildEmployeeDetailRowsHtml(list, showSiteBadge, allowResetButton) {
    if (list.length === 0) {
      const resetHtml = allowResetButton
        ? '<button type="button" id="saEmptyResetBtn" class="sa-empty-reset">แสดงทั้งหมด</button>'
        : "";
      return `
        <tr>
          <td colspan="10">
            <div class="sa-empty-state">
              <div class="sa-empty-title">ไม่พบรายชื่อพนักงานตามเงื่อนไขที่เลือก</div>
              <div class="sa-empty-desc">ลองเปลี่ยน Site ตัวกรอง หรือคำค้นหาอื่น</div>
              ${resetHtml}
            </div>
          </td>
        </tr>
      `;
    }
    return list.map((emp, idx) => {
      const daysLeft = calculateDaysLeft(emp.expire);
      const status = getStatus(daysLeft);
      const statusClass = status.toLowerCase().replace(" ", "-");
      const photoUrl = sanitizeImageUrl(emp.picture, DEFAULT_AVATAR_SM);
      const enVal = ceGetLinkedEn(emp) || "-";
      const enTitle = ceGetLinkedEnTitle(emp);
      const nameVal = ceGetLinkedName(emp);
      const nameTitle = ceGetLinkedNameTitle(emp);
      const siteVal = emp.site ? String(emp.site).trim() : "";
      const siteMetaHtml = showSiteBadge && siteVal
        ? `<div class="sa-name-meta">${escapeHtml(siteVal)}</div>`
        : "";
      const posVal = ceGetLinkedPosition(emp) || "-";
      const posTitle = ceGetLinkedPositionTitle(emp);
      const supVal = ceGetLinkedSupervisor(emp) || "-";
      const supTitle = ceGetLinkedSupervisorTitle(emp);
      const lineVal = emp.line || emp.Line || "-";
      const details = `${enVal} | ${posVal} | ${supVal}`;
      const animClass = idx < 18 ? "popup-row-anim" : "";
      const animStyle = idx < 18 ? ` style="animation-delay: ${idx * 14}ms;"` : "";
      const daysClass = daysLeft < 0 ? "is-expired" : daysLeft <= 10 ? "is-critical" : "is-ok";
      const daysDisplay = daysLeft > 0 ? `+${daysLeft}` : `${daysLeft}`;
      return `
        <tr class="${animClass}"${animStyle}>
          <td style="text-align: center;">
            <img src="${escapeHtml(photoUrl)}"
                 alt="${escapeHtml(nameVal)}"
                 class="employee-photo sa-avatar"
                 referrerpolicy="no-referrer"
                 data-photo-url="${escapeHtml(emp.picture ? photoUrl : "")}"
                 data-photo-name="${escapeHtml(nameVal)}"
                 data-photo-details="${escapeHtml(details)}">
          </td>
          <td class="sa-en-cell"${enTitle ? ` title="${escapeHtml(enTitle)}"` : ""}>${escapeHtml(enVal)}</td>
          <td${nameTitle ? ` title="${escapeHtml(nameTitle)}"` : ""}>
            <div class="sa-name-primary">${escapeHtml(nameVal)}</div>
            ${siteMetaHtml}
          </td>
          <td class="sa-muted-cell"${posTitle ? ` title="${escapeHtml(posTitle)}"` : ""}>${escapeHtml(posVal)}</td>
          <td class="sa-muted-cell"${supTitle ? ` title="${escapeHtml(supTitle)}"` : ""}>${escapeHtml(supVal)}</td>
          <td class="sa-muted-cell">${escapeHtml(lineVal)}</td>
          <td style="text-align: center;"><span class="${getRecertifyClass(emp.recertify)} sa-recert-tag">${escapeHtml(emp.recertify)}</span></td>
          <td class="sa-date-cell">${escapeHtml(formatDate(emp.expire))}</td>
          <td class="sa-days-cell ${daysClass}">${daysDisplay}</td>
          <td style="text-align: center;"><span class="sa-status-text status-${statusClass}">${escapeHtml(status)}</span></td>
        </tr>
      `;
    }).join("");
  }
  function renderModernEmployeeDetailModal(config) {
    const baseList = Array.isArray(config.baseList) ? config.baseList : [];
    const enableSiteFilter = Boolean(config.enableSiteFilter);
    const metrics = Array.isArray(config.metrics) ? config.metrics : [];
    const allKnownSites = Array.isArray(config.allKnownSites) ? config.allKnownSites : [];
    let selectedSite = config.initialSite || "ALL";
    let activeMetricId = config.initialMetricId || (metrics[0] ? metrics[0].id : "all");
    let searchTerm = "";
    const siteCountsMap = {};
    allKnownSites.forEach((s) => {
      if (s) siteCountsMap[s] = 0;
    });
    baseList.forEach((emp) => {
      const s = normalizeEmpSite(emp);
      siteCountsMap[s] = (siteCountsMap[s] || 0) + 1;
    });
    const siteOptions = Object.keys(siteCountsMap).sort((a, b) => {
      if (a === "Unspecified") return 1;
      if (b === "Unspecified") return -1;
      return a.localeCompare(b);
    });
    if (selectedSite !== "ALL" && !siteOptions.includes(selectedSite)) {
      selectedSite = "ALL";
    }
    const summaryEl = el("siteAlertSummary");
    const tbody = el("siteAlertEmployeesTable");
    const siteSelectorHtml = enableSiteFilter && siteOptions.length > 0
      ? (siteOptions.length <= 6
        ? `
          <div class="sa-site-bar">
            <span class="sa-filter-label">Site</span>
            <div class="sa-site-segmented" id="saSiteSegmented" role="tablist" aria-label="กรองตาม Site">
              <button type="button" class="sa-site-tab" data-site="ALL">
                <span>ทั้งหมด</span>
                <span class="sa-site-tab-count">${baseList.length}</span>
              </button>
              ${siteOptions.map((siteName) => `
                <button type="button" class="sa-site-tab" data-site="${escapeHtml(siteName)}">
                  <span>${escapeHtml(siteName)}</span>
                  <span class="sa-site-tab-count">${siteCountsMap[siteName] || 0}</span>
                </button>
              `).join("")}
            </div>
          </div>
        `
        : `
          <div class="sa-site-bar">
            <label for="saSiteSelect" class="sa-filter-label">Site</label>
            <select id="saSiteSelect" class="sa-site-select">
              <option value="ALL">ทุก Site (${baseList.length})</option>
              ${siteOptions.map((siteName) => `<option value="${escapeHtml(siteName)}">${escapeHtml(siteName)} (${siteCountsMap[siteName] || 0})</option>`).join("")}
            </select>
          </div>
        `)
      : (config.leftToolbarHtml || "");
    summaryEl.innerHTML = `
      ${config.progressHtml || ""}
      <div class="sa-metrics-grid" id="saMetricsGrid">
        ${metrics.map((m) => `
          <button type="button" class="sa-metric-btn tone-${escapeHtml(m.tone || "info")}" data-metric-id="${escapeHtml(m.id)}">
            <span class="sa-metric-label">${escapeHtml(m.label)}</span>
            <div class="sa-metric-row">
              <span class="sa-metric-num" data-metric-num="${escapeHtml(m.id)}">0</span>
              <span class="sa-metric-sub" data-metric-sub="${escapeHtml(m.id)}"></span>
            </div>
          </button>
        `).join("")}
      </div>
      <div class="sa-toolbar">
        ${siteSelectorHtml}
        <div class="sa-toolbar-right">
          <div class="sa-search-wrap">
            <svg class="sa-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="saSearchInput" class="sa-search-input" placeholder="ค้นหาชื่อ, EN, ตำแหน่ง, Supervisor, Line..." autocomplete="off">
          </div>
          <span id="saResultMeta" class="sa-result-meta"></span>
        </div>
      </div>
    `;
    const renderView = () => {
      const siteScoped = enableSiteFilter && selectedSite !== "ALL"
        ? baseList.filter((emp) => normalizeEmpSite(emp) === selectedSite)
        : baseList;
      const siteTotal = siteScoped.length;
      const titleText = typeof config.getTitle === "function"
        ? config.getTitle(siteTotal, selectedSite)
        : `${config.title} (${siteTotal})`;
      const subtitleText = typeof config.getSubtitle === "function"
        ? config.getSubtitle(siteTotal, selectedSite)
        : (config.subtitle || "");
      setSiteAlertModalHeader(titleText, subtitleText, config.tone, config.iconKind);
      metrics.forEach((m) => {
        const count = typeof m.match === "function" ? siteScoped.filter(m.match).length : siteTotal;
        const numEl = summaryEl.querySelector(`[data-metric-num="${m.id}"]`);
        const subEl = summaryEl.querySelector(`[data-metric-sub="${m.id}"]`);
        if (numEl) numEl.textContent = String(count);
        if (subEl) {
          if (typeof m.getSubtext === "function") {
            subEl.textContent = m.getSubtext(count, siteTotal);
          } else {
            const pct = siteTotal > 0 ? Math.round((count / siteTotal) * 100) : 0;
            subEl.textContent = `${pct}%`;
          }
        }
      });
      summaryEl.querySelectorAll(".sa-metric-btn").forEach((btn) => {
        btn.classList.toggle("is-active", btn.getAttribute("data-metric-id") === activeMetricId);
      });
      summaryEl.querySelectorAll(".sa-site-tab").forEach((btn) => {
        btn.classList.toggle("is-active", btn.getAttribute("data-site") === selectedSite);
      });
      const siteSelect = optEl("saSiteSelect");
      if (siteSelect && siteSelect.value !== selectedSite) {
        siteSelect.value = selectedSite;
      }
      const activeMetric = metrics.find((m) => m.id === activeMetricId) || metrics[0];
      const metricScoped = activeMetric && typeof activeMetric.match === "function"
        ? siteScoped.filter(activeMetric.match)
        : siteScoped;
      const q = searchTerm.trim().toLowerCase();
      const visibleRows = q
        ? metricScoped.filter((emp) => {
            const hay = `${ceGetLinkedEn(emp)} ${emp.en || emp.EN || ""} ${ceGetLinkedName(emp)} ${ceGetLinkedGroup(emp)} ${ceGetLinkedPosition(emp)} ${ceGetLinkedSupervisor(emp)} ${emp.line || emp.Line || ""} ${normalizeEmpSite(emp)} ${emp.recertify || ""}`.toLowerCase();
            return hay.includes(q);
          })
        : metricScoped;
      const metaEl = optEl("saResultMeta");
      if (metaEl) {
        metaEl.textContent = visibleRows.length === siteTotal
          ? `ทั้งหมด ${siteTotal} คน`
          : `แสดง ${visibleRows.length} จาก ${siteTotal} คน`;
      }
      const showSiteInRow = config.showSiteBadge === true && (!enableSiteFilter || selectedSite === "ALL");
      const hasActiveFilter = (enableSiteFilter && selectedSite !== "ALL") || activeMetricId !== (metrics[0] ? metrics[0].id : "all") || Boolean(q);
      tbody.innerHTML = buildEmployeeDetailRowsHtml(visibleRows, showSiteInRow, hasActiveFilter);
      bindPhotoClicks(tbody);
      const resetBtn = optEl("saEmptyResetBtn");
      if (resetBtn) {
        resetBtn.addEventListener("click", () => {
          selectedSite = "ALL";
          activeMetricId = metrics[0] ? metrics[0].id : "all";
          searchTerm = "";
          const searchInputEl = optEl("saSearchInput");
          if (searchInputEl) searchInputEl.value = "";
          renderView();
        });
      }
    };
    summaryEl.querySelectorAll(".sa-metric-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        activeMetricId = btn.getAttribute("data-metric-id") || "all";
        renderView();
      });
    });
    summaryEl.querySelectorAll(".sa-site-tab").forEach((btn) => {
      btn.addEventListener("click", () => {
        selectedSite = btn.getAttribute("data-site") || "ALL";
        renderView();
      });
    });
    const siteSelect = optEl("saSiteSelect");
    if (siteSelect) {
      siteSelect.addEventListener("change", () => {
        selectedSite = siteSelect.value || "ALL";
        renderView();
      });
    }
    const searchInput = optEl("saSearchInput");
    if (searchInput) {
      searchInput.addEventListener("input", () => {
        searchTerm = searchInput.value || "";
        renderView();
      });
    }
    if (typeof config.onMount === "function") {
      config.onMount(summaryEl);
    }
    renderView();
    el("siteAlertModal").classList.add("active");
  }
  function openSiteDetailModal(siteName, initialTab) {
    const allForSite = getFilteredEmployeesForDashboard().filter((emp) => normalizeEmpSite(emp) === siteName);
    allForSite.sort((a, b) => calculateDaysLeft(a.expire) - calculateDaysLeft(b.expire));
    if (allForSite.length === 0) {
      showNotification("ไม่พบข้อมูลพนักงานสำหรับ Site นี้", "warning");
      return;
    }
    const total = allForSite.length;
    let activeCount = 0;
    let expiringCount = 0;
    let expiredCount = 0;
    allForSite.forEach((emp) => {
      const st = getStatus(calculateDaysLeft(emp.expire));
      if (st === "Active") activeCount += 1;
      else if (st === "Expiring Soon") expiringCount += 1;
      else expiredCount += 1;
    });
    const activePct = activeCount / total * 100;
    const expiringPct = expiringCount / total * 100;
    const expiredPct = expiredCount / total * 100;
    const tone = expiredCount > 0 ? "danger" : expiringCount > 0 ? "warning" : "success";
    const healthLabel = expiredCount > 0 ? "ต้องดำเนินการเร่งด่วน" : expiringCount > 0 ? "ใกล้ครบกำหนด" : "สถานะปกติทั้งหมด";
    const siteFilterEl = optEl("dashSiteFilter");
    const isDashFiltered = Boolean(siteFilterEl && siteFilterEl.value === siteName);
    const leftToolbarHtml = siteName !== "Unspecified"
      ? `<button type="button" id="popupDashFilterBtn" class="sa-dash-sync-btn${isDashFiltered ? " is-on" : ""}">${isDashFiltered ? "กำลังกรอง Dashboard อยู่ (คลิกเพื่อล้าง)" : "กรองทั้ง Dashboard ด้วย Site นี้"}</button>`
      : "";
    const progressHtml = `
      <div class="sa-progress-track">
        ${activePct > 0 ? `<div class="site-progress-seg active" style="width: ${activePct.toFixed(2)}%;"></div>` : ""}
        ${expiringPct > 0 ? `<div class="site-progress-seg expiring" style="width: ${expiringPct.toFixed(2)}%;"></div>` : ""}
        ${expiredPct > 0 ? `<div class="site-progress-seg expired" style="width: ${expiredPct.toFixed(2)}%;"></div>` : ""}
      </div>
    `;
    const tabToMetric = {
      All: "all",
      Active: "active",
      "Expiring Soon": "expiring",
      Expired: "expired"
    };
    renderModernEmployeeDetailModal({
      title: `${siteName} · ภาพรวมพนักงาน`,
      subtitle: `${healthLabel} · พนักงานทั้งหมด ${total} คน · คลิกกล่องสถิติเพื่อกรองรายชื่อ`,
      tone,
      iconKind: "building",
      baseList: allForSite,
      enableSiteFilter: false,
      showSiteBadge: false,
      progressHtml,
      leftToolbarHtml,
      initialMetricId: tabToMetric[initialTab] || "all",
      metrics: [
        { id: "all", label: "All Employees", tone: "info", match: null },
        { id: "active", label: "Active", tone: "success", match: (emp) => getStatus(calculateDaysLeft(emp.expire)) === "Active" },
        { id: "expiring", label: "Expiring Soon", tone: "warning", match: (emp) => getStatus(calculateDaysLeft(emp.expire)) === "Expiring Soon" },
        { id: "expired", label: "Expired", tone: "danger", match: (emp) => getStatus(calculateDaysLeft(emp.expire)) === "Expired" }
      ],
      onMount: () => {
        const dashFilterBtn = optEl("popupDashFilterBtn");
        if (dashFilterBtn && siteFilterEl) {
          dashFilterBtn.addEventListener("click", () => {
            const nextVal = siteFilterEl.value === siteName ? "" : siteName;
            siteFilterEl.value = nextVal;
            dashFilterBtn.classList.toggle("is-on", nextVal === siteName);
            dashFilterBtn.textContent = nextVal === siteName
              ? "กำลังกรอง Dashboard อยู่ (คลิกเพื่อล้าง)"
              : "กรองทั้ง Dashboard ด้วย Site นี้";
            updateDashboard();
          });
        }
      }
    });
  }
  function openSiteAlertModal(siteName) {
    const list = siteAlertData[siteName] || [];
    if (list.length === 0) {
      showNotification("ไม่พบข้อมูลพนักงานสำหรับ Site นี้", "warning");
      return;
    }
    const expired = list.filter((emp) => calculateDaysLeft(emp.expire) < 0).length;
    const critical = list.filter((emp) => {
      const d = calculateDaysLeft(emp.expire);
      return d >= 0 && d <= 10;
    }).length;
    const tone = expired > 0 ? "danger" : critical > 0 ? "warning" : "info";
    renderModernEmployeeDetailModal({
      title: `${siteName} · Expiration Alerts`,
      subtitle: `รายการใบรับรองหมดอายุและใกล้ครบกำหนดของ ${siteName} · ทั้งหมด ${list.length} คน`,
      tone,
      iconKind: tone,
      baseList: list,
      enableSiteFilter: false,
      showSiteBadge: false,
      metrics: [
        { id: "all", label: "Total Alerts", tone: "info", match: null },
        { id: "expired", label: "Expired", tone: "danger", match: (emp) => calculateDaysLeft(emp.expire) < 0 },
        {
          id: "critical",
          label: "Critical (≤10 Days)",
          tone: "warning",
          match: (emp) => {
            const d = calculateDaysLeft(emp.expire);
            return d >= 0 && d <= 10;
          }
        },
        {
          id: "warning",
          label: "Warning (11–60 Days)",
          tone: "info",
          match: (emp) => {
            const d = calculateDaysLeft(emp.expire);
            return d > 10 && d <= 60;
          }
        }
      ]
    });
  }
  function openStatusDetailModal(targetStatus) {
    const dashSiteVal = (optEl("dashSiteFilter") && optEl("dashSiteFilter").value) || "";
    const allDashboardIgnoringSite = getFilteredEmployeesForDashboard(true);
    const allKnownSites = getUniqueSitesFromList(allDashboardIgnoringSite);
    const allMatchingStatus = allDashboardIgnoringSite.filter((emp) => getStatus(calculateDaysLeft(emp.expire)) === targetStatus);
    allMatchingStatus.sort((a, b) => calculateDaysLeft(a.expire) - calculateDaysLeft(b.expire));
    const currentVisibleCount = dashSiteVal
      ? allMatchingStatus.filter((emp) => normalizeEmpSite(emp) === dashSiteVal).length
      : allMatchingStatus.length;
    if (allMatchingStatus.length === 0 || currentVisibleCount === 0) {
      showNotification(`ไม่มีพนักงานในสถานะ ${targetStatus} ตามตัวกรองที่เลือก`, "success");
      return;
    }
    const initialSite = dashSiteVal || "ALL";
    if (targetStatus === "Expired") {
      renderModernEmployeeDetailModal({
        getTitle: (count, site) => site === "ALL" ? `Expired Employees (${count})` : `Expired Employees · ${site} (${count})`,
        getSubtitle: (count, site) => site === "ALL"
          ? `รายชื่อพนักงานที่ใบรับรองหมดอายุแล้ว · เรียงจากเกินกำหนดมากสุด (${count} คน)`
          : `รายชื่อพนักงานที่ใบรับรองหมดอายุแล้วใน ${site} · เรียงจากเกินกำหนดมากสุด (${count} คน)`,
        tone: "danger",
        iconKind: "danger",
        baseList: allMatchingStatus,
        allKnownSites,
        enableSiteFilter: true,
        initialSite,
        showSiteBadge: true,
        metrics: [
          {
            id: "all",
            label: "Total Expired",
            tone: "danger",
            match: null,
            getSubtext: (c) => `${c} คน`
          },
          {
            id: "overdue_1_7",
            label: "Overdue 1–7 Days",
            tone: "orange",
            match: (emp) => calculateDaysLeft(emp.expire) >= -7
          },
          {
            id: "overdue_gt_7",
            label: "Overdue >7 Days",
            tone: "crimson",
            match: (emp) => calculateDaysLeft(emp.expire) < -7
          }
        ]
      });
    } else if (targetStatus === "Active") {
      renderModernEmployeeDetailModal({
        getTitle: (count, site) => site === "ALL" ? `Active Employees (${count})` : `Active Employees · ${site} (${count})`,
        getSubtitle: (count, site) => site === "ALL"
          ? `รายชื่อพนักงานที่ใบรับรองใช้งานได้ปกติ (>30 วัน) · เรียงจากใกล้ครบกำหนดก่อน (${count} คน)`
          : `รายชื่อพนักงานที่ใบรับรองใช้งานได้ปกติใน ${site} · เรียงจากใกล้ครบกำหนดก่อน (${count} คน)`,
        tone: "success",
        iconKind: "success",
        baseList: allMatchingStatus,
        allKnownSites,
        enableSiteFilter: true,
        initialSite,
        showSiteBadge: true,
        metrics: [
          {
            id: "all",
            label: "Total Active",
            tone: "success",
            match: null,
            getSubtext: (c) => `${c} คน`
          },
          {
            id: "mid_term",
            label: "31–90 Days",
            tone: "info",
            match: (emp) => {
              const d = calculateDaysLeft(emp.expire);
              return d > 30 && d <= 90;
            }
          },
          {
            id: "long_term",
            label: ">90 Days",
            tone: "success",
            match: (emp) => calculateDaysLeft(emp.expire) > 90
          }
        ]
      });
    } else {
      renderModernEmployeeDetailModal({
        getTitle: (count, site) => site === "ALL" ? `Expiring Soon Employees (${count})` : `Expiring Soon · ${site} (${count})`,
        getSubtitle: (count, site) => site === "ALL"
          ? `รายชื่อพนักงานที่ใกล้หมดอายุ (≤30 วัน) · เรียงจากเหลือวันน้อยสุด (${count} คน)`
          : `รายชื่อพนักงานที่ใกล้หมดอายุใน ${site} · เรียงจากเหลือวันน้อยสุด (${count} คน)`,
        tone: "warning",
        iconKind: "warning",
        baseList: allMatchingStatus,
        allKnownSites,
        enableSiteFilter: true,
        initialSite,
        showSiteBadge: true,
        metrics: [
          {
            id: "all",
            label: "Total Expiring Soon",
            tone: "warning",
            match: null,
            getSubtext: (c) => `${c} คน`
          },
          {
            id: "critical",
            label: "Critical (0–10 Days)",
            tone: "orange",
            match: (emp) => calculateDaysLeft(emp.expire) <= 10
          },
          {
            id: "upcoming",
            label: "Upcoming (11–30 Days)",
            tone: "info",
            match: (emp) => calculateDaysLeft(emp.expire) > 10
          }
        ]
      });
    }
  }
  function openMonthlyDetailModal(year, month, label) {
    const dashSiteVal = (optEl("dashSiteFilter") && optEl("dashSiteFilter").value) || "";
    const allDashboardIgnoringSite = getFilteredEmployeesForDashboard(true);
    const allKnownSites = getUniqueSitesFromList(allDashboardIgnoringSite);
    const list = allDashboardIgnoringSite.filter((emp) => {
      const ym = getExpireYearMonth(emp.expire);
      return ym && ym.year === year && ym.month === month;
    });
    list.sort((a, b) => calculateDaysLeft(a.expire) - calculateDaysLeft(b.expire));
    if (list.length === 0) return;
    const expiredCount = list.filter((emp) => getStatus(calculateDaysLeft(emp.expire)) === "Expired").length;
    const expiringCount = list.filter((emp) => getStatus(calculateDaysLeft(emp.expire)) === "Expiring Soon").length;
    const tone = expiredCount > 0 ? "danger" : expiringCount > 0 ? "warning" : "info";
    renderModernEmployeeDetailModal({
      getTitle: (count, site) => site === "ALL" ? `${label} · Expiring Employees (${count})` : `${label} · ${site} (${count})`,
      getSubtitle: (count, site) => site === "ALL"
        ? `พนักงานที่ครบกำหนดหมดอายุในเดือน ${label} · ทั้งหมด ${count} คน`
        : `พนักงานที่ครบกำหนดหมดอายุในเดือน ${label} (${site}) · ทั้งหมด ${count} คน`,
      tone,
      iconKind: "calendar",
      baseList: list,
      allKnownSites,
      enableSiteFilter: true,
      initialSite: dashSiteVal || "ALL",
      showSiteBadge: true,
      metrics: [
        { id: "all", label: "Total", tone: "info", match: null },
        { id: "active", label: "Active", tone: "success", match: (emp) => getStatus(calculateDaysLeft(emp.expire)) === "Active" },
        { id: "expiring", label: "Expiring Soon", tone: "warning", match: (emp) => getStatus(calculateDaysLeft(emp.expire)) === "Expiring Soon" },
        { id: "expired", label: "Expired", tone: "danger", match: (emp) => getStatus(calculateDaysLeft(emp.expire)) === "Expired" }
      ]
    });
  }
  function closeSiteAlertModal() {
    el("siteAlertModal").classList.remove("active");
  }
  function openCurrentUserProfile() {
    if (!currentUser || !users[currentUser]) return;
    const userData = users[currentUser];
    const profileImage = sanitizeImageUrl(userData.profilePicture, DEFAULT_AVATAR_SM);
    const fullName = userData.fullName || currentUser;
    const role = userData.role || "Unknown";
    const createdDate = userData.createdAt ? formatTimestamp(userData.createdAt) : "Unknown";
    openPhotoModal(profileImage, fullName, `Username: ${currentUser} | Role: ${role} | Created: ${createdDate}`);
  }
  function clearEmployeeForm() {
    if (!editingEmployee) {
      el("employeeForm").reset();
      el("picturePreview").style.display = "none";
      el("pictureUrlDisplay").textContent = "";
      el("calculatedExpire").style.display = "none";
      el("enNotification").style.display = "none";
      el("expireDateMode").value = "manual";
      toggleExpireDateMode();
      existingEmployeeData = null;
      showNotification("\u0E25\u0E49\u0E32\u0E07\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1F\u0E2D\u0E23\u0E4C\u0E21\u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27", "info");
    } else {
      showNotification("\u0E44\u0E21\u0E48\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E25\u0E49\u0E32\u0E07\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E44\u0E14\u0E49\u0E02\u0E13\u0E30\u0E41\u0E01\u0E49\u0E44\u0E02\u0E1E\u0E19\u0E31\u0E01\u0E07\u0E32\u0E19", "warning");
    }
  }
  function updateStartDateOption() {
    const isCustom = el("startFromCustom").checked;
    const customGroup = el("customStartDateGroup");
    const startDateDisplay = el("startDateDisplay");
    const today = (/* @__PURE__ */ new Date()).toISOString().split("T")[0];
    if (isCustom) {
      customGroup.style.display = "block";
      el("customStartDate").value = today;
      startDateDisplay.textContent = `Start Date: Custom (${today})`;
    } else {
      customGroup.style.display = "none";
      startDateDisplay.textContent = `Start Date: Today (${today})`;
    }
    updateRecertificationButtons();
  }
  function updateRecertificationButtons() {
    const isCustom = el("startFromCustom").checked;
    const customDate = el("customStartDate").value;
    const today = (/* @__PURE__ */ new Date()).toISOString().split("T")[0];
    if (isCustom && customDate) {
      el("startDateDisplay").textContent = `Start Date: Custom (${customDate})`;
    } else if (!isCustom) {
      el("startDateDisplay").textContent = `Start Date: Today (${today})`;
    }
    const label = isCustom && customDate ? "selected date" : "today";
    el("autoButtonText").textContent = `+6 months from ${label}`;
    el("yearButtonText").textContent = `+6 months from ${label}`;
    el("secureButtonText").textContent = `+2 years from ${label}`;
  }
  function updateRecertificationType(type, months) {
    if (!editingEmployee || !employees[editingEmployee]) {
      showNotification("\u0E1F\u0E31\u0E07\u0E01\u0E4C\u0E0A\u0E31\u0E19\u0E19\u0E35\u0E49\u0E43\u0E0A\u0E49\u0E44\u0E14\u0E49\u0E40\u0E09\u0E1E\u0E32\u0E30\u0E43\u0E19\u0E42\u0E2B\u0E21\u0E14\u0E41\u0E01\u0E49\u0E44\u0E02\u0E40\u0E17\u0E48\u0E32\u0E19\u0E31\u0E49\u0E19", "warning");
      return;
    }
    const isCustom = el("startFromCustom").checked;
    let startDate;
    if (isCustom) {
      const customDate = el("customStartDate").value;
      if (!customDate) {
        showNotification("\u0E01\u0E23\u0E38\u0E13\u0E32\u0E40\u0E25\u0E37\u0E2D\u0E01\u0E27\u0E31\u0E19\u0E17\u0E35\u0E48\u0E40\u0E23\u0E34\u0E48\u0E21\u0E15\u0E49\u0E19", "warning");
        return;
      }
      startDate = new Date(customDate);
    } else {
      startDate = /* @__PURE__ */ new Date();
    }
    const newExpireDate = new Date(startDate);
    if (months >= 12) newExpireDate.setFullYear(newExpireDate.getFullYear() + Math.floor(months / 12));
    else newExpireDate.setMonth(newExpireDate.getMonth() + months);
    const formattedDate = newExpireDate.toISOString().split("T")[0];
    el("empRecertify").value = type;
    el("empExpire").value = formattedDate;
    const preview = el("recertificationPreview");
    const currentRecertify = employees[editingEmployee].recertify || "Unknown";
    const currentExpire = employees[editingEmployee].expire || "Unknown";
    const startDateText = isCustom ? formatDate(el("customStartDate").value) : formatDate((/* @__PURE__ */ new Date()).toISOString().split("T")[0]);
    el("recertificationPreviewContent").innerHTML = `
    <div style="display: grid; grid-template-columns: 1fr auto 1fr; gap: 1rem; align-items: center;">
      <div>
        <div style="font-weight: 600; color: #6b7280;">Current:</div>
        <div>Type: <span style="color: #dc2626;">${escapeHtml(currentRecertify)}</span></div>
        <div>Expire: <span style="color: #dc2626;">${escapeHtml(formatDate(currentExpire))}</span></div>
      </div>
      <div style="font-size: 1.5rem; color: #059669;">\u2192</div>
      <div>
        <div style="font-weight: 600; color: #059669;">New:</div>
        <div>Type: <span style="color: #059669;">${escapeHtml(type)}</span></div>
        <div>Expire: <span style="color: #059669;">${escapeHtml(formatDate(formattedDate))}</span></div>
      </div>
    </div>
    <div class="calc-expire-note" style="margin-top: 0.75rem; padding: 0.5rem; background: #f0fdf4; border-radius: 6px; border-left: 3px solid #22c55e;">
      <div class="calc-expire-note-text" style="font-size: 0.8rem; color: #15803d;">
        \u2705 Calculated from ${isCustom ? "custom date" : "today"} (${escapeHtml(startDateText)}) + ${months >= 12 ? `${Math.floor(months / 12)} years` : `${months} months`}
      </div>
    </div>
  `;
    preview.style.display = "block";
    showNotification(`\u0E2D\u0E31\u0E1B\u0E40\u0E14\u0E15 Recertification Type \u0E40\u0E1B\u0E47\u0E19 ${type} \u0E41\u0E25\u0E30\u0E01\u0E33\u0E2B\u0E19\u0E14\u0E27\u0E31\u0E19\u0E2B\u0E21\u0E14\u0E2D\u0E32\u0E22\u0E38\u0E43\u0E2B\u0E21\u0E48\u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27`, "success");
  }
  function initRecertifyApp() {
    Object.assign(window, {
      closeEmployeeModal,
      openEmployeeEditHistoryModal,
      closeEmployeeEditHistoryModal,
      openAllEditHistoryModal,
      closeAllEditHistoryModal,
      openPendingExpireModal,
      closePendingExpireModal,
      onPendingExpireSearchInput,
      refreshPendingExpireList,
      clearPendingExpireFilters,
      openPendingExpireEdit,
      clearEmployeeForm,
      updateRecertificationType,
      updateStartDateOption,
      updateRecertificationButtons,
      closeUserModal,
      clearAllFilters,
      clearExpireFilters,
      clearDashboardFilters,
      closePhotoModal,
      toggleExpireDateMode,
      calculateExpireDate,
      autoFillEmployeeData,
      searchEmployees,
      searchExpire,
      closeDeleteLogsModal,
      closeLogoModal,
      updateDeleteLogsPreview,
      confirmDeleteLogs,
      clearLogFilters,
      closeSiteAlertModal,
      openStatusDetailModal,
      openCurrentUserProfile,
      closeCompanyEmpModal,
      closeCeCertListModal,
      closeCeSubListModal,
      autoFillFromCompanyData
    });
    const empHistModalEl = optEl("employeeHistoryModal");
    if (empHistModalEl) {
      empHistModalEl.addEventListener("click", (e) => {
        if (e.target === empHistModalEl) closeEmployeeEditHistoryModal();
      });
    }
    document.querySelectorAll("[data-emp-hist-filter]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const nextFilter = btn.getAttribute("data-emp-hist-filter") === "edit" ? "edit" : "all";
        empHistoryFilter = nextFilter;
        renderEmployeeEditHistoryModal();
      });
    });
    const allHistModalEl = optEl("allEditHistoryModal");
    if (allHistModalEl) {
      allHistModalEl.addEventListener("click", (e) => {
        if (e.target === allHistModalEl) closeAllEditHistoryModal();
      });
    }
    const pendingExpireModalEl = optEl("pendingExpireModal");
    if (pendingExpireModalEl) {
      pendingExpireModalEl.addEventListener("click", (e) => {
        if (e.target === pendingExpireModalEl) closePendingExpireModal();
      });
    }
    PENDING_EXP_FILTER_IDS.forEach((id) => {
      const sel = optEl(id);
      if (sel) {
        sel.addEventListener("change", () => {
          renderPendingExpireTable();
        });
      }
    });
    ["allHistSupervisorFilter", "allHistExpireYearFilter", "allHistExpireMonthFilter", "allHistLineFilter", "allHistSiteFilter"].forEach((id) => {
      const sel = optEl(id);
      if (sel) {
        sel.addEventListener("change", () => {
          allHistPage = 1;
          renderAllEditHistoryModal();
        });
      }
    });
    const allHistSearchEl = optEl("allHistSearch");
    if (allHistSearchEl) {
      allHistSearchEl.addEventListener("input", () => {
        allHistPage = 1;
        renderAllEditHistoryModal();
      });
    }
    document.querySelectorAll("[data-all-hist-filter]").forEach((btn) => {
      btn.addEventListener("click", () => {
        allHistTypeFilter = btn.getAttribute("data-all-hist-filter") === "all" ? "all" : "edit";
        allHistPage = 1;
        renderAllEditHistoryModal();
      });
    });
    const allHistClearBtn = optEl("allHistClearBtn");
    if (allHistClearBtn) {
      allHistClearBtn.addEventListener("click", () => {
        clearAllEditHistoryFilters();
      });
    }
    initCompanyEmployeesUI();
    const downloadMoodleBatBtnEl = optEl("downloadMoodleBatBtn");
    if (downloadMoodleBatBtnEl) {
      downloadMoodleBatBtnEl.addEventListener("click", () => {
        void downloadMoodleBat();
      });
    }
    const moodleGuideBtnEl = optEl("moodleInstallGuideBtn");
    if (moodleGuideBtnEl) {
      moodleGuideBtnEl.addEventListener("click", (e) => {
        e.stopPropagation();
        openMoodleInstallGuideModal();
      });
    }
    const moodleGuideCloseBtnEl = optEl("moodleInstallGuideCloseBtn");
    if (moodleGuideCloseBtnEl) {
      moodleGuideCloseBtnEl.addEventListener("click", closeMoodleInstallGuideModal);
    }
    const moodleGuideDoneBtnEl = optEl("moodleInstallGuideDoneBtn");
    if (moodleGuideDoneBtnEl) {
      moodleGuideDoneBtnEl.addEventListener("click", closeMoodleInstallGuideModal);
    }
    const moodleGuideDlBtnEl = optEl("moodleInstallGuideDownloadBtn");
    if (moodleGuideDlBtnEl) {
      moodleGuideDlBtnEl.addEventListener("click", () => {
        void downloadMoodleBat();
      });
    }
    const moodleGuideModalEl = optEl("moodleInstallGuideModal");
    if (moodleGuideModalEl) {
      moodleGuideModalEl.addEventListener("click", (e) => {
        if (e.target === moodleGuideModalEl) {
          closeMoodleInstallGuideModal();
        }
      });
    }
    const moodleGuideImgEl = optEl("moodleInstallGuideImg");
    if (moodleGuideImgEl) {
      moodleGuideImgEl.addEventListener("click", () => {
        const body = optEl("moodleInstallGuideBody");
        if (body) body.classList.toggle("is-zoomed");
      });
    }
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        const modal = optEl("moodleInstallGuideModal");
        if (modal && modal.classList.contains("active")) {
          closeMoodleInstallGuideModal();
        }
      }
    });
    void checkAuthStatus();
    const setupForm = optEl("setupForm");
    setupForm == null ? void 0 : setupForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const spinner = el("setupSpinner");
      const fullName = el("setupFullName").value.trim();
      const password = el("setupPassword").value;
      const confirmPassword = el("setupConfirmPassword").value;
      if (password !== confirmPassword) {
        showError("Passwords do not match");
        return;
      }
      spinner.style.display = "inline-block";
      try {
        const res = await apiRequest("/api/auth/setup", {
          method: "POST",
          body: JSON.stringify({ fullName, password })
        });
        enterApp("admin", res.user, res.token, false, res.menuPermissions);
        showNotification("\u0E15\u0E31\u0E49\u0E07\u0E04\u0E48\u0E32\u0E1A\u0E31\u0E0D\u0E0A\u0E35\u0E1C\u0E39\u0E49\u0E14\u0E39\u0E41\u0E25\u0E23\u0E30\u0E1A\u0E1A\u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27", "success");
      } catch (err) {
        showError(err instanceof Error ? err.message : "Setup failed");
      } finally {
        spinner.style.display = "none";
      }
    });
    el("loginForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      const spinner = el("loginSpinner");
      const username = el("username").value.trim();
      const password = el("password").value;
      spinner.style.display = "inline-block";
      try {
        const res = await apiRequest("/api/auth/login", {
          method: "POST",
          body: JSON.stringify({ username, password })
        });
        enterApp(res.user.username || username, res.user, res.token, false, res.menuPermissions, res.ny2027, true);
        showNotification(`\u0E40\u0E02\u0E49\u0E32\u0E2A\u0E39\u0E48\u0E23\u0E30\u0E1A\u0E1A\u0E2A\u0E33\u0E40\u0E23\u0E47\u0E08 \u0E22\u0E34\u0E19\u0E14\u0E35\u0E15\u0E49\u0E2D\u0E19\u0E23\u0E31\u0E1A ${username}`, "success");
      } catch (err) {
        showError(err instanceof Error ? err.message : "Invalid username or password");
      } finally {
        spinner.style.display = "none";
      }
    });
    const toggleLoginPwBtn = optEl("toggleLoginPassword");
    const loginPwInput = optEl("password");
    const loginPwEyeIcon = optEl("loginPwEyeIcon");
    if (toggleLoginPwBtn && loginPwInput) {
      toggleLoginPwBtn.setAttribute("aria-pressed", "false");
      toggleLoginPwBtn.addEventListener("click", () => {
        const show = loginPwInput.type === "password";
        loginPwInput.type = show ? "text" : "password";
        toggleLoginPwBtn.setAttribute("aria-pressed", show ? "true" : "false");
        toggleLoginPwBtn.title = show ? "\u0E0B\u0E48\u0E2D\u0E19\u0E23\u0E2B\u0E31\u0E2A\u0E1C\u0E48\u0E32\u0E19" : "\u0E41\u0E2A\u0E14\u0E07\u0E23\u0E2B\u0E31\u0E2A\u0E1C\u0E48\u0E32\u0E19";
        if (loginPwEyeIcon) {
          loginPwEyeIcon.innerHTML = show
            ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>'
            : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
        }
        loginPwInput.focus();
      });
    }
    (function initLoginMotionEngine() {
      const container = optEl("loginContainer");
      const cardEl = optEl("loginCard");
      if (!container || !cardEl) return;

      const farLayer = container.querySelector('[data-parallax-depth="far"]');
      const midLayer = container.querySelector('[data-parallax-depth="mid"]');
      const nearLayer = container.querySelector('[data-parallax-depth="near"]');
      const spotlightEl = optEl("loginViewportSpotlight");
      const canvas = optEl("loginCircuitCanvas");
      const ctx = canvas ? canvas.getContext("2d") : null;
      const magneticBtns = Array.prototype.slice.call(container.querySelectorAll(".login-submit-btn"));

      const reducedMotionMQ = window.matchMedia ? window.matchMedia("(prefers-reduced-motion: reduce)") : null;
      const finePointerMQ = window.matchMedia ? window.matchMedia("(hover: hover) and (pointer: fine)") : null;

      function isMotionAllowed() {
        if (reducedMotionMQ && reducedMotionMQ.matches) return false;
        if (finePointerMQ && !finePointerMQ.matches) return false;
        if (window.innerWidth <= 640) return false;
        return true;
      }

      function isLoginVisible() {
        if (document.hidden) return false;
        if (container.style.display === "none") return false;
        return container.offsetParent !== null || window.getComputedStyle(container).display !== "none";
      }

      function damp(current, target, lambda, dt) {
        return current + (target - current) * (1 - Math.exp(-lambda * dt));
      }

      let rafId = 0;
      let lastTs = 0;
      let cardEntryDone = false;
      let pointerInside = false;
      let cardHovered = false;
      let viewW = window.innerWidth || 1280;
      let viewH = window.innerHeight || 720;
      let canvasW = 0;
      let canvasH = 0;

      // Normalized target cursor [-1, 1] and pixel coordinates
      const target = {
        nx: 0,
        ny: 0,
        px: viewW * 0.5,
        py: viewH * 0.5,
        rotX: 0,
        rotY: 0,
        cardLift: 0,
        sheenX: 50,
        sheenY: 12,
        sheenOpacity: 0.36,
        spotOpacity: 0
      };

      const cur = {
        farX: 0, farY: 0,
        midX: 0, midY: 0,
        nearX: 0, nearY: 0,
        spotPx: viewW * 0.5,
        spotPy: viewH * 0.5,
        rotX: 0, rotY: 0,
        cardLift: 0,
        sheenX: 50, sheenY: 12,
        sheenOpacity: 0.36,
        spotOpacity: 0
      };

      const magStates = magneticBtns.map((btn) => ({
        el: btn,
        hovered: false,
        tx: 0,
        ty: 0,
        cx: 0,
        cy: 0
      }));

      // Procedural PCB/IC trace network + traveling energy pulses + cursor trail motes
      let traces = [];
      let pulses = [];
      const trailSparks = [];
      let lastTrailX = -999;
      let lastTrailY = -999;

      function buildCircuitGeometry(w, h) {
        const specs = [
          // Upper-right IC bus cluster (matching semiconductor cleanroom HUD)
          { color: [34, 211, 238], pts: [[0.99, 0.06], [0.91, 0.06], [0.87, 0.11], [0.80, 0.11], [0.76, 0.16], [0.71, 0.16]] },
          { color: [56, 189, 248], pts: [[0.99, 0.14], [0.93, 0.14], [0.88, 0.19], [0.82, 0.19], [0.77, 0.25], [0.72, 0.25]] },
          { color: [139, 92, 246], pts: [[0.97, 0.28], [0.90, 0.28], [0.86, 0.34], [0.80, 0.34], [0.75, 0.40]] },
          { color: [34, 211, 238], pts: [[0.94, 0.02], [0.94, 0.12], [0.89, 0.17], [0.89, 0.31], [0.84, 0.37], [0.84, 0.48]] },
          // Left cleanroom telemetry traces
          { color: [56, 189, 248], pts: [[0.01, 0.14], [0.09, 0.14], [0.14, 0.20], [0.22, 0.20], [0.26, 0.25]] },
          { color: [139, 92, 246], pts: [[0.01, 0.29], [0.08, 0.29], [0.13, 0.35], [0.20, 0.35], [0.25, 0.41]] },
          { color: [34, 211, 238], pts: [[0.05, 0.04], [0.05, 0.19], [0.10, 0.24], [0.10, 0.39], [0.15, 0.45]] },
          // Lower-left wafer / IC board lanes
          { color: [34, 211, 238], pts: [[0.01, 0.64], [0.11, 0.64], [0.17, 0.70], [0.27, 0.70], [0.33, 0.78]] },
          { color: [251, 191, 36], pts: [[0.02, 0.76], [0.14, 0.76], [0.20, 0.82], [0.29, 0.82], [0.34, 0.90]] },
          { color: [56, 189, 248], pts: [[0.04, 0.94], [0.16, 0.87], [0.24, 0.87], [0.30, 0.95]] },
          { color: [168, 85, 247], pts: [[0.01, 0.84], [0.09, 0.84], [0.14, 0.91], [0.23, 0.91], [0.28, 0.98]] },
          // Lower-right wafer / IC board lanes
          { color: [34, 211, 238], pts: [[0.99, 0.63], [0.89, 0.63], [0.83, 0.69], [0.73, 0.69], [0.67, 0.77]] },
          { color: [251, 191, 36], pts: [[0.98, 0.75], [0.86, 0.75], [0.80, 0.81], [0.71, 0.81], [0.66, 0.89]] },
          { color: [56, 189, 248], pts: [[0.96, 0.94], [0.84, 0.86], [0.76, 0.86], [0.70, 0.95]] },
          { color: [168, 85, 247], pts: [[0.99, 0.83], [0.91, 0.83], [0.86, 0.90], [0.77, 0.90], [0.72, 0.98]] }
        ];

        traces = specs.map((spec) => {
          const pts = spec.pts.map((p) => ({ x: p[0] * w, y: p[1] * h }));
          const segLens = [];
          let totalLen = 0;
          for (let i = 0; i < pts.length - 1; i++) {
            const dx = pts[i + 1].x - pts[i].x;
            const dy = pts[i + 1].y - pts[i].y;
            const len = Math.hypot(dx, dy);
            segLens.push(len);
            totalLen += len;
          }
          return { color: spec.color, pts, segLens, totalLen };
        });

        pulses = [];
        traces.forEach((trace, tIdx) => {
          const count = tIdx < 7 ? 1 : 2;
          for (let k = 0; k < count; k++) {
            pulses.push({
              traceIdx: tIdx,
              progress: (k * 0.52 + (tIdx * 0.19) % 1) % 1,
              baseSpeed: 0.085 + ((tIdx * 17 + k * 29) % 10) * 0.011,
              dir: (tIdx + k) % 2 === 0 ? 1 : -1,
              tailFrac: 0.14 + ((tIdx + k) % 3) * 0.035
            });
          }
        });
      }

      function pointAtTrace(trace, dist) {
        const clamped = Math.max(0, Math.min(trace.totalLen, dist));
        let acc = 0;
        for (let i = 0; i < trace.segLens.length; i++) {
          const seg = trace.segLens[i];
          if (acc + seg >= clamped || i === trace.segLens.length - 1) {
            const t = seg > 0 ? (clamped - acc) / seg : 0;
            const a = trace.pts[i];
            const b = trace.pts[i + 1];
            return { x: a.x + (b.x - a.x) * t, y: a.y + (b.y - a.y) * t };
          }
          acc += seg;
        }
        return trace.pts[0];
      }

      function resizeCanvas() {
        viewW = window.innerWidth || 1280;
        viewH = window.innerHeight || 720;
        if (!canvas || !ctx) return;
        const rect = canvas.getBoundingClientRect();
        canvasW = Math.max(1, Math.round(rect.width || viewW));
        canvasH = Math.max(1, Math.round(rect.height || viewH));
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.round(canvasW * dpr);
        canvas.height = Math.round(canvasH * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        buildCircuitGeometry(canvasW, canvasH);
      }

      function renderCircuits(dt) {
        if (!ctx || !canvasW || !canvasH) return;
        ctx.clearRect(0, 0, canvasW, canvasH);

        // Map viewport cursor into near-layer canvas coordinates
        const layerRect = canvas.getBoundingClientRect();
        const cursorX = cur.spotPx - layerRect.left;
        const cursorY = cur.spotPy - layerRect.top;
        const activeRadius = 250;

        // 1. Base PCB trace lines + cursor-proximity illumination
        for (let i = 0; i < traces.length; i++) {
          const tr = traces[i];
          const c = tr.color;
          let minDist = 9999;
          if (pointerInside) {
            for (let p = 0; p < tr.pts.length; p++) {
              const d = Math.hypot(tr.pts[p].x - cursorX, tr.pts[p].y - cursorY);
              if (d < minDist) minDist = d;
            }
          }
          const boost = pointerInside ? Math.max(0, 1 - minDist / (activeRadius * 1.15)) : 0;

          ctx.beginPath();
          ctx.moveTo(tr.pts[0].x, tr.pts[0].y);
          for (let p = 1; p < tr.pts.length; p++) {
            ctx.lineTo(tr.pts[p].x, tr.pts[p].y);
          }
          ctx.lineWidth = 1.05 + boost * 0.75;
          ctx.strokeStyle = `rgba(${c[0]}, ${c[1]}, ${c[2]}, ${(0.11 + boost * 0.26).toFixed(3)})`;
          ctx.stroke();

          // IC endpoint pads / vias
          const lastPt = tr.pts[tr.pts.length - 1];
          const padR = 2.4 + boost * 1.6;
          ctx.beginPath();
          ctx.arc(lastPt.x, lastPt.y, padR, 0, Math.PI * 2);
          ctx.fillStyle = `rgba(${c[0]}, ${c[1]}, ${c[2]}, ${(0.28 + boost * 0.55).toFixed(3)})`;
          ctx.fill();
          if (boost > 0.15) {
            ctx.beginPath();
            ctx.arc(lastPt.x, lastPt.y, padR + 4.5 * boost, 0, Math.PI * 2);
            ctx.strokeStyle = `rgba(${c[0]}, ${c[1]}, ${c[2]}, ${(boost * 0.38).toFixed(3)})`;
            ctx.lineWidth = 1;
            ctx.stroke();
          }
        }

        // 2. Traveling glowing energy data pulses (speed up & brighten near cursor)
        ctx.save();
        ctx.globalCompositeOperation = "lighter";
        for (let i = 0; i < pulses.length; i++) {
          const pulse = pulses[i];
          const tr = traces[pulse.traceIdx];
          if (!tr || tr.totalLen <= 0) continue;

          const headDist = pulse.progress * tr.totalLen;
          const headPt = pointAtTrace(tr, headDist);
          const distToCursor = pointerInside ? Math.hypot(headPt.x - cursorX, headPt.y - cursorY) : 9999;
          const proximity = pointerInside ? Math.max(0, 1 - distToCursor / activeRadius) : 0;

          const speedMult = 1 + proximity * 1.75;
          pulse.progress += pulse.dir * pulse.baseSpeed * speedMult * dt;
          if (pulse.progress > 1) pulse.progress -= 1;
          else if (pulse.progress < 0) pulse.progress += 1;

          const c = tr.color;
          const tailLen = tr.totalLen * (pulse.tailFrac + proximity * 0.08);
          const steps = 6;
          for (let s = 0; s < steps; s++) {
            const f0 = s / steps;
            const f1 = (s + 1) / steps;
            const d0 = headDist - pulse.dir * tailLen * f0;
            const d1 = headDist - pulse.dir * tailLen * f1;
            if (d0 < 0 || d0 > tr.totalLen || d1 < 0 || d1 > tr.totalLen) continue;
            const p0 = pointAtTrace(tr, d0);
            const p1 = pointAtTrace(tr, d1);
            const alpha = (1 - f0) * (0.42 + proximity * 0.5);
            ctx.beginPath();
            ctx.moveTo(p0.x, p0.y);
            ctx.lineTo(p1.x, p1.y);
            ctx.lineWidth = (2.1 - f0 * 1.1) + proximity * 1.1;
            ctx.strokeStyle = `rgba(${c[0]}, ${c[1]}, ${c[2]}, ${alpha.toFixed(3)})`;
            ctx.stroke();
          }

          // Bright leading energy head
          const headR = 2.1 + proximity * 2.2;
          const glow = ctx.createRadialGradient(headPt.x, headPt.y, 0, headPt.x, headPt.y, headR * 4.2);
          glow.addColorStop(0, `rgba(255, 255, 255, ${(0.72 + proximity * 0.28).toFixed(3)})`);
          glow.addColorStop(0.32, `rgba(${c[0]}, ${c[1]}, ${c[2]}, ${(0.55 + proximity * 0.4).toFixed(3)})`);
          glow.addColorStop(1, "rgba(0, 0, 0, 0)");
          ctx.fillStyle = glow;
          ctx.beginPath();
          ctx.arc(headPt.x, headPt.y, headR * 4.2, 0, Math.PI * 2);
          ctx.fill();
        }

        // 3. Faint cursor energy trail sparks
        for (let i = trailSparks.length - 1; i >= 0; i--) {
          const sp = trailSparks[i];
          sp.life -= dt;
          if (sp.life <= 0) {
            trailSparks.splice(i, 1);
            continue;
          }
          sp.x += sp.vx * dt;
          sp.y += sp.vy * dt;
          const ratio = sp.life / sp.maxLife;
          const rad = sp.radius * (0.6 + ratio * 0.7);
          const g = ctx.createRadialGradient(sp.x, sp.y, 0, sp.x, sp.y, rad * 3.4);
          g.addColorStop(0, `rgba(224, 242, 254, ${(ratio * 0.55).toFixed(3)})`);
          g.addColorStop(0.45, `rgba(${sp.color[0]}, ${sp.color[1]}, ${sp.color[2]}, ${(ratio * 0.34).toFixed(3)})`);
          g.addColorStop(1, "rgba(0, 0, 0, 0)");
          ctx.fillStyle = g;
          ctx.beginPath();
          ctx.arc(sp.x, sp.y, rad * 3.4, 0, Math.PI * 2);
          ctx.fill();
        }
        ctx.restore();
      }

      function resetAllMotion() {
        if (farLayer) farLayer.style.transform = "";
        if (midLayer) midLayer.style.transform = "";
        if (nearLayer) nearLayer.style.transform = "";
        if (spotlightEl) {
          spotlightEl.classList.remove("is-visible");
          spotlightEl.style.transform = "translate3d(-999px, -999px, 0)";
        }
        cardEl.classList.remove("is-motion-active");
        cardEl.style.transform = "";
        cardEl.style.removeProperty("--sheen-x");
        cardEl.style.removeProperty("--sheen-y");
        cardEl.style.removeProperty("--sheen-opacity");
        cardEl.style.removeProperty("--spot-x");
        cardEl.style.removeProperty("--spot-y");
        cardEl.style.removeProperty("--spot-opacity");
        magStates.forEach((m) => {
          m.hovered = false;
          m.tx = 0; m.ty = 0; m.cx = 0; m.cy = 0;
          m.el.classList.remove("is-magnetic-active");
          m.el.style.removeProperty("--mag-x");
          m.el.style.removeProperty("--mag-y");
        });
        if (ctx && canvasW && canvasH) ctx.clearRect(0, 0, canvasW, canvasH);
      }

      function stopLoop() {
        if (rafId) {
          window.cancelAnimationFrame(rafId);
          rafId = 0;
        }
        lastTs = 0;
      }

      function tick(ts) {
        if (!isMotionAllowed() || !isLoginVisible()) {
          stopLoop();
          if (!isMotionAllowed()) resetAllMotion();
          return;
        }
        const dt = lastTs ? Math.min(0.05, Math.max(0.001, (ts - lastTs) / 1000)) : 0.016;
        lastTs = ts;

        // 1. Multi-layer parallax opposite to cursor with smooth exponential damping
        const farTx = -target.nx * 16;
        const farTy = -target.ny * 10;
        const midTx = -target.nx * 30;
        const midTy = -target.ny * 18;
        const nearTx = -target.nx * 44;
        const nearTy = -target.ny * 26;

        cur.farX = damp(cur.farX, farTx, 4.2, dt);
        cur.farY = damp(cur.farY, farTy, 4.2, dt);
        cur.midX = damp(cur.midX, midTx, 5.4, dt);
        cur.midY = damp(cur.midY, midTy, 5.4, dt);
        cur.nearX = damp(cur.nearX, nearTx, 6.6, dt);
        cur.nearY = damp(cur.nearY, nearTy, 6.6, dt);

        if (farLayer) farLayer.style.transform = `translate3d(${cur.farX.toFixed(2)}px, ${cur.farY.toFixed(2)}px, 0)`;
        if (midLayer) midLayer.style.transform = `translate3d(${cur.midX.toFixed(2)}px, ${cur.midY.toFixed(2)}px, 0)`;
        if (nearLayer) nearLayer.style.transform = `translate3d(${cur.nearX.toFixed(2)}px, ${cur.nearY.toFixed(2)}px, 0)`;

        // 2. Smooth viewport cursor spotlight
        cur.spotPx = damp(cur.spotPx, target.px, 9.0, dt);
        cur.spotPy = damp(cur.spotPy, target.py, 9.0, dt);
        if (spotlightEl) {
          spotlightEl.style.transform = `translate3d(${cur.spotPx.toFixed(1)}px, ${cur.spotPy.toFixed(1)}px, 0)`;
        }

        // 3. Subtle 3D card tilt (max ~5 deg) + dynamic border sheen
        cur.rotX = damp(cur.rotX, target.rotX, 7.5, dt);
        cur.rotY = damp(cur.rotY, target.rotY, 7.5, dt);
        cur.cardLift = damp(cur.cardLift, target.cardLift, 7.5, dt);
        cur.sheenX = damp(cur.sheenX, target.sheenX, 9.5, dt);
        cur.sheenY = damp(cur.sheenY, target.sheenY, 9.5, dt);
        cur.sheenOpacity = damp(cur.sheenOpacity, target.sheenOpacity, 8.0, dt);
        cur.spotOpacity = damp(cur.spotOpacity, target.spotOpacity, 8.0, dt);

        if (cardEntryDone) {
          cardEl.style.transform = `perspective(1200px) rotateX(${cur.rotX.toFixed(3)}deg) rotateY(${cur.rotY.toFixed(3)}deg) translate3d(0, ${cur.cardLift.toFixed(2)}px, 0)`;
        }
        cardEl.style.setProperty("--sheen-x", `${cur.sheenX.toFixed(2)}%`);
        cardEl.style.setProperty("--sheen-y", `${cur.sheenY.toFixed(2)}%`);
        cardEl.style.setProperty("--sheen-opacity", cur.sheenOpacity.toFixed(3));
        cardEl.style.setProperty("--spot-x", `${cur.sheenX.toFixed(2)}%`);
        cardEl.style.setProperty("--spot-y", `${cur.sheenY.toFixed(2)}%`);
        cardEl.style.setProperty("--spot-opacity", cur.spotOpacity.toFixed(3));

        // 4. Magnetic Sign In button smooth pull
        for (let i = 0; i < magStates.length; i++) {
          const m = magStates[i];
          m.cx = damp(m.cx, m.tx, 12.5, dt);
          m.cy = damp(m.cy, m.ty, 12.5, dt);
          if (Math.abs(m.cx) > 0.02 || Math.abs(m.cy) > 0.02 || m.hovered) {
            m.el.style.setProperty("--mag-x", `${m.cx.toFixed(2)}px`);
            m.el.style.setProperty("--mag-y", `${m.cy.toFixed(2)}px`);
          } else {
            m.el.style.setProperty("--mag-x", "0px");
            m.el.style.setProperty("--mag-y", "0px");
          }
        }

        // 5. Render PCB/IC traces + energy pulses + cursor trail
        renderCircuits(dt);

        rafId = window.requestAnimationFrame(tick);
      }

      function syncEngineState() {
        if (!isMotionAllowed()) {
          stopLoop();
          resetAllMotion();
          return;
        }
        if (!isLoginVisible()) {
          stopLoop();
          return;
        }
        resizeCanvas();
        magStates.forEach((m) => m.el.classList.add("is-magnetic-active"));
        if (!rafId) {
          lastTs = 0;
          rafId = window.requestAnimationFrame(tick);
        }
      }

      cardEl.addEventListener("animationend", () => {
        cardEl.style.animation = "none";
        cardEntryDone = true;
        if (isMotionAllowed()) cardEl.classList.add("is-motion-active");
      }, { once: true });

      container.addEventListener("pointermove", (evt) => {
        if (evt.pointerType === "touch" || !isMotionAllowed() || !isLoginVisible()) return;
        pointerInside = true;
        if (!cardEntryDone) {
          cardEl.style.animation = "none";
          cardEntryDone = true;
          cardEl.classList.add("is-motion-active");
        }
        if (spotlightEl) spotlightEl.classList.add("is-visible");

        const rect = container.getBoundingClientRect();
        const x = evt.clientX - rect.left;
        const y = evt.clientY - rect.top;
        target.px = x;
        target.py = y;
        target.nx = Math.max(-1, Math.min(1, (x / Math.max(1, rect.width)) * 2 - 1));
        target.ny = Math.max(-1, Math.min(1, (y / Math.max(1, rect.height)) * 2 - 1));

        // Update 3D card tilt & dynamic outer border sheen
        const cRect = cardEl.getBoundingClientRect();
        if (cRect.width && cRect.height) {
          const relX = (evt.clientX - cRect.left) / cRect.width;
          const relY = (evt.clientY - cRect.top) / cRect.height;
          const clampedX = Math.max(-0.25, Math.min(1.25, relX));
          const clampedY = Math.max(-0.25, Math.min(1.25, relY));
          target.sheenX = clampedX * 100;
          target.sheenY = clampedY * 100;

          if (cardHovered) {
            const maxDeg = 5.0;
            target.rotY = Math.max(-maxDeg, Math.min(maxDeg, (relX - 0.5) * 2 * maxDeg));
            target.rotX = Math.max(-maxDeg, Math.min(maxDeg, (0.5 - relY) * 2 * maxDeg));
            target.cardLift = -3;
            target.sheenOpacity = 0.92;
            target.spotOpacity = 0.95;
          } else {
            const ambientDeg = 2.1;
            target.rotY = target.nx * ambientDeg;
            target.rotX = -target.ny * ambientDeg;
            target.cardLift = 0;
            target.sheenOpacity = 0.52;
            target.spotOpacity = 0.32;
          }
        }

        // Spawn subtle energy trail sparks along cursor path
        if (canvas && Math.hypot(x - lastTrailX, y - lastTrailY) > 22) {
          lastTrailX = x;
          lastTrailY = y;
          const cRectCanvas = canvas.getBoundingClientRect();
          if (trailSparks.length < 26) {
            trailSparks.push({
              x: evt.clientX - cRectCanvas.left,
              y: evt.clientY - cRectCanvas.top,
              vx: (Math.random() - 0.5) * 22,
              vy: (Math.random() - 0.5) * 22 - 8,
              radius: 1.8 + Math.random() * 1.4,
              life: 0.48,
              maxLife: 0.48,
              color: Math.random() > 0.38 ? [34, 211, 238] : [168, 85, 247]
            });
          }
        }
      }, { passive: true });

      container.addEventListener("pointerleave", () => {
        pointerInside = false;
        cardHovered = false;
        target.nx = 0;
        target.ny = 0;
        target.rotX = 0;
        target.rotY = 0;
        target.cardLift = 0;
        target.sheenX = 50;
        target.sheenY = 12;
        target.sheenOpacity = 0.36;
        target.spotOpacity = 0;
        if (spotlightEl) spotlightEl.classList.remove("is-visible");
      });

      cardEl.addEventListener("pointerenter", (evt) => {
        if (evt.pointerType === "touch") return;
        cardHovered = true;
      });
      cardEl.addEventListener("pointerleave", () => {
        cardHovered = false;
      });

      // Magnetic hover pull on Sign In / Create Admin buttons
      magStates.forEach((m) => {
        m.el.addEventListener("pointerenter", (evt) => {
          if (evt.pointerType === "touch" || !isMotionAllowed()) return;
          m.hovered = true;
        });
        m.el.addEventListener("pointermove", (evt) => {
          if (evt.pointerType === "touch" || !isMotionAllowed()) return;
          const bRect = m.el.getBoundingClientRect();
          if (!bRect.width || !bRect.height) return;
          const rx = (evt.clientX - bRect.left) / bRect.width;
          const ry = (evt.clientY - bRect.top) / bRect.height;
          m.el.style.setProperty("--btn-x", `${(rx * 100).toFixed(1)}%`);
          m.el.style.setProperty("--btn-y", `${(ry * 100).toFixed(1)}%`);
          m.tx = (rx - 0.5) * 13;
          m.ty = (ry - 0.5) * 7.5 - 2;
        }, { passive: true });
        m.el.addEventListener("pointerleave", () => {
          m.hovered = false;
          m.tx = 0;
          m.ty = 0;
        });
      });

      let resizeTimer = 0;
      window.addEventListener("resize", () => {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(syncEngineState, 120);
      });
      document.addEventListener("visibilitychange", syncEngineState);
      if (reducedMotionMQ && typeof reducedMotionMQ.addEventListener === "function") {
        reducedMotionMQ.addEventListener("change", syncEngineState);
      }
      if (finePointerMQ && typeof finePointerMQ.addEventListener === "function") {
        finePointerMQ.addEventListener("change", syncEngineState);
      }
      if (typeof MutationObserver === "function") {
        const visObserver = new MutationObserver(syncEngineState);
        visObserver.observe(container, { attributes: true, attributeFilter: ["style", "class"] });
      }

      syncEngineState();
    })();
    el("logoutBtn").addEventListener("click", () => {
      void logout();
    });
    (function initPortalThemeAndMotion() {
      const ACTIVE_USER_KEY = "cs2_portal_theme_active_user";
      const USER_THEME_PREFIX = "cs2_portal_theme_u_";
      const toggleBtn = optEl("portalThemeToggle");
      const appContainer = optEl("appContainer");
      const spotlight = optEl("portalCursorSpotlight");

      function userThemeKey(uname) {
        return USER_THEME_PREFIX + String(uname || "").trim().toLowerCase();
      }

      function readStoredUserTheme(uname) {
        if (!uname) return "";
        try {
          const saved = window.localStorage.getItem(userThemeKey(uname));
          if (saved === "dark" || saved === "light") return saved;
        } catch (e) {
        }
        return "";
      }

      function applyPortalTheme(theme, persistForUser, syncServer) {
        const next = theme === "dark" ? "dark" : "light";
        document.documentElement.setAttribute("data-theme", next);
        if (toggleBtn) {
          toggleBtn.setAttribute("aria-checked", next === "dark" ? "true" : "false");
          toggleBtn.setAttribute("data-mode", next);
        }
        const uname = persistForUser || currentUser || "";
        if (uname) {
          try {
            window.localStorage.setItem(ACTIVE_USER_KEY, String(uname).trim().toLowerCase());
            window.localStorage.setItem(userThemeKey(uname), next);
          } catch (e) {
          }
          if (syncServer && authToken) {
            void apiRequest("/api/auth/theme", {
              method: "POST",
              body: JSON.stringify({ theme: next })
            }).catch(() => {});
          }
        }
        updateNavTabIndicator(true);
      }

      window.__cs2SyncUserTheme = function (uname, serverTheme) {
        const cleanUser = String(uname || "").trim().toLowerCase();
        const resolved = (serverTheme === "dark" || serverTheme === "light")
          ? serverTheme
          : (readStoredUserTheme(cleanUser) || "light");
        applyPortalTheme(resolved, cleanUser, false);
      };

      window.__cs2ClearActiveUserTheme = function () {
        try {
          window.localStorage.removeItem(ACTIVE_USER_KEY);
        } catch (e) {
        }
        applyPortalTheme("light", "", false);
      };

      let initUser = "";
      try {
        initUser = window.localStorage.getItem(ACTIVE_USER_KEY) || "";
      } catch (e) {
      }
      const initialTheme = initUser ? (readStoredUserTheme(initUser) || "light") : "light";
      applyPortalTheme(initialTheme, "", false);

      if (toggleBtn) {
        toggleBtn.addEventListener("click", () => {
          const current = document.documentElement.getAttribute("data-theme") === "dark" ? "dark" : "light";
          applyPortalTheme(current === "dark" ? "light" : "dark", currentUser || initUser, true);
        });
      }

      window.addEventListener("storage", (evt) => {
        const activeU = (currentUser || initUser || "").trim().toLowerCase();
        if (activeU && evt.key === userThemeKey(activeU) && (evt.newValue === "light" || evt.newValue === "dark")) {
          applyPortalTheme(evt.newValue, "", false);
        }
      });

      if (!appContainer || !spotlight) return;

      const SHEEN_SELECTOR = ".header, .card, .company-header-card, .company-filter-card, .company-stat-card";
      const reducedMotionMQ = window.matchMedia ? window.matchMedia("(prefers-reduced-motion: reduce)") : null;
      const finePointerMQ = window.matchMedia ? window.matchMedia("(hover: hover) and (pointer: fine)") : null;

      let enabled = false;
      let rafId = 0;
      let lastTs = 0;
      let targetX = -999;
      let targetY = -999;
      let curX = -999;
      let curY = -999;
      let pointerActive = false;
      let hoveredSurface = null;

      function isPortalVisible() {
        return !document.hidden && window.getComputedStyle(appContainer).display !== "none" && appContainer.offsetWidth > 0;
      }

      function shouldEnableMotion() {
        if (!isPortalVisible()) return false;
        if (reducedMotionMQ && reducedMotionMQ.matches) return false;
        if (finePointerMQ && !finePointerMQ.matches) return false;
        if (window.innerWidth <= 640) return false;
        return true;
      }

      function clearHoveredSurface() {
        if (hoveredSurface) {
          hoveredSurface.classList.remove("is-sheen-hover");
          hoveredSurface = null;
        }
      }

      function stopMotion() {
        if (rafId) {
          window.cancelAnimationFrame(rafId);
          rafId = 0;
        }
        pointerActive = false;
        spotlight.classList.remove("is-visible");
        clearHoveredSurface();
      }

      function tick(ts) {
        if (!enabled || !pointerActive) {
          rafId = 0;
          return;
        }
        const dt = lastTs ? Math.min(0.05, Math.max(0.001, (ts - lastTs) / 1000)) : 0.016;
        lastTs = ts;
        const alpha = 1 - Math.exp(-9.5 * dt);
        curX += (targetX - curX) * alpha;
        curY += (targetY - curY) * alpha;
        spotlight.style.transform = `translate3d(${curX.toFixed(1)}px, ${curY.toFixed(1)}px, 0)`;

        if (Math.abs(targetX - curX) > 0.35 || Math.abs(targetY - curY) > 0.35) {
          rafId = window.requestAnimationFrame(tick);
        } else {
          curX = targetX;
          curY = targetY;
          spotlight.style.transform = `translate3d(${curX.toFixed(1)}px, ${curY.toFixed(1)}px, 0)`;
          rafId = 0;
        }
      }

      function ensureTick() {
        if (!rafId && enabled && pointerActive) {
          lastTs = 0;
          rafId = window.requestAnimationFrame(tick);
        }
      }

      function onPortalPointerMove(evt) {
        if (!enabled) return;
        if (evt.pointerType && evt.pointerType !== "mouse" && evt.pointerType !== "pen") return;
        targetX = evt.clientX;
        targetY = evt.clientY;
        if (!pointerActive) {
          curX = targetX;
          curY = targetY;
          pointerActive = true;
          spotlight.style.transform = `translate3d(${curX.toFixed(1)}px, ${curY.toFixed(1)}px, 0)`;
          spotlight.classList.add("is-visible");
        }
        ensureTick();

        const targetEl = evt.target && typeof evt.target.closest === "function" ? evt.target.closest(SHEEN_SELECTOR) : null;
        if (targetEl && appContainer.contains(targetEl)) {
          if (hoveredSurface && hoveredSurface !== targetEl) {
            hoveredSurface.classList.remove("is-sheen-hover");
          }
          hoveredSurface = targetEl;
          const rect = targetEl.getBoundingClientRect();
          targetEl.style.setProperty("--portal-mx", `${(evt.clientX - rect.left).toFixed(1)}px`);
          targetEl.style.setProperty("--portal-my", `${(evt.clientY - rect.top).toFixed(1)}px`);
          targetEl.classList.add("is-sheen-hover");
        } else {
          clearHoveredSurface();
        }
      }

      function onPortalPointerLeave() {
        pointerActive = false;
        spotlight.classList.remove("is-visible");
        clearHoveredSurface();
      }

      function syncPortalMotionState() {
        const nextEnabled = shouldEnableMotion();
        if (nextEnabled === enabled) return;
        enabled = nextEnabled;
        if (enabled) {
          appContainer.addEventListener("pointermove", onPortalPointerMove, { passive: true });
          appContainer.addEventListener("pointerleave", onPortalPointerLeave, { passive: true });
          window.addEventListener("blur", onPortalPointerLeave);
        } else {
          appContainer.removeEventListener("pointermove", onPortalPointerMove);
          appContainer.removeEventListener("pointerleave", onPortalPointerLeave);
          window.removeEventListener("blur", onPortalPointerLeave);
          stopMotion();
        }
      }

      let resizeTimer = 0;
      window.addEventListener("resize", () => {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(syncPortalMotionState, 120);
      });
      document.addEventListener("visibilitychange", syncPortalMotionState);
      if (reducedMotionMQ && typeof reducedMotionMQ.addEventListener === "function") {
        reducedMotionMQ.addEventListener("change", syncPortalMotionState);
      }
      if (finePointerMQ && typeof finePointerMQ.addEventListener === "function") {
        finePointerMQ.addEventListener("change", syncPortalMotionState);
      }
      if (typeof MutationObserver === "function") {
        const appVisObserver = new MutationObserver(syncPortalMotionState);
        appVisObserver.observe(appContainer, { attributes: true, attributeFilter: ["style", "class"] });
      }

      syncPortalMotionState();
    })();
    document.querySelectorAll(".nav-tab").forEach((tab) => {
      tab.addEventListener("click", (evt) => {
        spawnNavTabRipple(tab, evt);
        if (tab.dataset.page) switchPage(tab.dataset.page);
      });
    });
    window.addEventListener("resize", () => updateNavTabIndicator(true));
    if (document.fonts && document.fonts.ready && typeof document.fonts.ready.then === "function") {
      document.fonts.ready.then(() => updateNavTabIndicator(true));
    }
    el("employeeForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      const spinner = el("employeeFormSpinner");
      spinner.style.display = "inline-block";
      const pictureDigits = el("empPicture").value;
      const pictureUrl = pictureDigits && pictureDigits.length === 6 ? `https://th1srhrweb01.th.utacgroup.com/hrci/personpicture/${pictureDigits}.jpg` : "";
      const employeeData = {
        en: el("empEN").value.toUpperCase(),
        name: el("empName").value.toUpperCase(),
        picture: pictureUrl,
        group: el("empGroup").value.toUpperCase(),
        position: el("empPosition").value.toUpperCase(),
        supervisor: el("empSupervisor").value.toUpperCase(),
        line: el("empLine").value.toUpperCase(),
        site: el("empSite").value.toUpperCase(),
        recertify: el("empRecertify").value.toUpperCase(),
        doh: el("empDohEmploy").value,
        expire: el("empExpire").value
      };
      try {
        await saveEmployee(employeeData);
      } finally {
        spinner.style.display = "none";
      }
    });
    el("userForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      const password = el("newPassword").value;
      const confirmPassword = el("confirmPassword").value;
      if (!editingUser || password.length > 0 || confirmPassword.length > 0) {
        if (password !== confirmPassword) {
          showNotification("Passwords do not match!", "error");
          return;
        }
      }
      const spinner = el("userFormSpinner");
      spinner.style.display = "inline-block";
      try {
        await saveUser({
          username: el("newUsername").value.trim(),
          password,
          fullName: el("fullName").value.trim(),
          profilePicture: getFinalUserProfilePictureValue(),
          role: el("newRole").value
        });
      } finally {
        spinner.style.display = "none";
      }
    });
    el("addEmployeeBtn").addEventListener("click", openAddEmployeeModal);
    el("addUserBtn").addEventListener("click", openAddUserModal);
    const userSearchInputEl = optEl("userSearchInput");
    if (userSearchInputEl) {
      userSearchInputEl.addEventListener("input", () => {
        userSearchQuery = userSearchInputEl.value;
        updateUsersTable();
      });
    }
    const userSearchClearBtnEl = optEl("userSearchClearBtn");
    if (userSearchClearBtnEl) {
      userSearchClearBtnEl.addEventListener("click", () => {
        userSearchQuery = "";
        if (userSearchInputEl) {
          userSearchInputEl.value = "";
          userSearchInputEl.focus();
        }
        updateUsersTable();
      });
    }
    document.querySelectorAll("[data-user-role-filter]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const chosen = btn.getAttribute("data-user-role-filter") || "all";
        if (currentUserRole === "user") {
          userRoleFilter = "viewer";
        } else if (!hasPermission("manage_admins") && (chosen === "all" || chosen === "admin")) {
          userRoleFilter = "editor";
        } else {
          userRoleFilter = chosen;
        }
        updateUsersTable();
      });
    });
    const uploadLogoBtn = optEl("uploadLogoBtn");
    if (uploadLogoBtn) uploadLogoBtn.addEventListener("click", openLogoModal);
    const siteTitlesBtn = optEl("siteTitlesBtn");
    if (siteTitlesBtn) siteTitlesBtn.addEventListener("click", () => void openSiteTitlesModal());
    const closeSiteTitlesModalBtn = optEl("closeSiteTitlesModalBtn");
    if (closeSiteTitlesModalBtn) closeSiteTitlesModalBtn.addEventListener("click", closeSiteTitlesModal);
    const cancelSiteTitlesBtn = optEl("cancelSiteTitlesBtn");
    if (cancelSiteTitlesBtn) cancelSiteTitlesBtn.addEventListener("click", closeSiteTitlesModal);
    const syncAllTitlesBtn = optEl("syncAllTitlesBtn");
    if (syncAllTitlesBtn) syncAllTitlesBtn.addEventListener("click", syncAllThreeSiteTitles);
    const saveSiteTitlesBtn = optEl("saveSiteTitlesBtn");
    if (saveSiteTitlesBtn) saveSiteTitlesBtn.addEventListener("click", () => void saveSiteTitles());
    const resetSiteTitlesBtn = optEl("resetSiteTitlesBtn");
    if (resetSiteTitlesBtn) resetSiteTitlesBtn.addEventListener("click", () => void resetDefaultSiteTitles());
    const siteTitleMainIn = optEl("siteTitleMainInput");
    if (siteTitleMainIn) siteTitleMainIn.addEventListener("input", updateSiteTitleLivePreview);
    const siteTitleMainSubIn = optEl("siteTitleMainSubInput");
    if (siteTitleMainSubIn) siteTitleMainSubIn.addEventListener("input", updateSiteTitleLivePreview);
    const siteTitlesModalEl = optEl("siteTitlesModal");
    if (siteTitlesModalEl) {
      siteTitlesModalEl.addEventListener("click", (e) => {
        if (e.target === siteTitlesModalEl) closeSiteTitlesModal();
      });
    }
    window.addEventListener("storage", (e) => {
      if (e && e.key === SITE_TITLES_STORAGE_KEY && e.newValue) {
        try {
          const parsed = JSON.parse(e.newValue);
          if (parsed && typeof parsed === "object") applySiteTitlesToDom(parsed, false);
        } catch (err) {
        }
      }
    });
    const menuPermissionsBtn = optEl("menuPermissionsBtn");
    if (menuPermissionsBtn) menuPermissionsBtn.addEventListener("click", openMenuPermissionsModal);
    const menuPermCloseBtn = optEl("menuPermCloseBtn");
    if (menuPermCloseBtn) menuPermCloseBtn.addEventListener("click", closeMenuPermissionsModal);
    const menuPermCancelBtn = optEl("menuPermCancelBtn");
    if (menuPermCancelBtn) menuPermCancelBtn.addEventListener("click", closeMenuPermissionsModal);
    const menuPermResetBtn = optEl("menuPermResetBtn");
    if (menuPermResetBtn) menuPermResetBtn.addEventListener("click", resetMenuPermissionsDraft);
    const menuPermSaveBtn = optEl("menuPermSaveBtn");
    if (menuPermSaveBtn) menuPermSaveBtn.addEventListener("click", () => void saveMenuPermissions());
    const menuPermModalEl = optEl("menuPermissionsModal");
    if (menuPermModalEl) {
      menuPermModalEl.addEventListener("click", (e) => {
        if (e.target === menuPermModalEl) closeMenuPermissionsModal();
      });
    }
    const selectAllUsersCb = optEl("selectAllUsersCheckbox");
    if (selectAllUsersCb) {
      selectAllUsersCb.addEventListener("change", () => {
        if (!hasPermission("bulk_role")) return;
        const selectable = lastFilteredUsernames.filter((u) => u !== "admin");
        if (selectAllUsersCb.checked) selectable.forEach((u) => selectedUsernames.add(u));
        else selectable.forEach((u) => selectedUsernames.delete(u));
        updateUsersTable();
      });
    }
    const bulkRoleBtn = optEl("bulkRoleBtn");
    if (bulkRoleBtn) bulkRoleBtn.addEventListener("click", openBulkRoleModal);
    const bulkRoleCloseBtn = optEl("bulkRoleCloseBtn");
    if (bulkRoleCloseBtn) bulkRoleCloseBtn.addEventListener("click", closeBulkRoleModal);
    const bulkRoleCancelBtn = optEl("bulkRoleCancelBtn");
    if (bulkRoleCancelBtn) bulkRoleCancelBtn.addEventListener("click", closeBulkRoleModal);
    const bulkRoleSaveBtn = optEl("bulkRoleSaveBtn");
    if (bulkRoleSaveBtn) bulkRoleSaveBtn.addEventListener("click", () => void saveBulkRole());
    const bulkRoleSelVisBtn = optEl("bulkRoleSelectVisibleBtn");
    if (bulkRoleSelVisBtn) {
      bulkRoleSelVisBtn.addEventListener("click", () => {
        lastFilteredUsernames.forEach((u) => { if (u !== "admin") bulkRoleDraftSet.add(u); });
        renderBulkRoleList();
      });
    }
    const bulkRoleClearBtn = optEl("bulkRoleClearBtn");
    if (bulkRoleClearBtn) {
      bulkRoleClearBtn.addEventListener("click", () => {
        bulkRoleDraftSet.clear();
        renderBulkRoleList();
      });
    }
    const bulkRoleModalEl = optEl("bulkRoleModal");
    if (bulkRoleModalEl) {
      bulkRoleModalEl.addEventListener("click", (e) => {
        if (e.target === bulkRoleModalEl) closeBulkRoleModal();
      });
    }
    const logoFileInput = optEl("logoFileInput");
    if (logoFileInput) logoFileInput.addEventListener("change", handleLogoFileSelect);
    initLogoEditorInteractions();
    const saveLogoBtn = optEl("saveLogoBtn");
    if (saveLogoBtn) saveLogoBtn.addEventListener("click", () => void saveUploadedLogo());
    const resetLogoBtn = optEl("resetLogoBtn");
    if (resetLogoBtn) resetLogoBtn.addEventListener("click", () => void resetDefaultLogo());
    el("updateDataBtn").addEventListener("click", () => void updateDataFromFirebase());
    el("deleteLogsBtn").addEventListener("click", openDeleteLogsModal);
    el("empEN").addEventListener("input", function() {
      const val = this.value.trim();
      checkExistingEmployee(val);
      if (companyLookupTimer) window.clearTimeout(companyLookupTimer);
      companyLookupSeq++;
      if (!editingEmployee && val.length >= 4) {
        companyLookupTimer = window.setTimeout(() => {
          void lookupCompanyEmployeeForAddForm(val);
        }, 400);
      }
    });
    el("deleteLogsYear").addEventListener("change", updateDeleteLogsPreview);
    el("deleteLogsMonth").addEventListener("change", updateDeleteLogsPreview);
    document.querySelectorAll(".delete-mode-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        setDeleteLogsMode(btn.getAttribute("data-delete-mode") || "month");
      });
    });
    ["deleteLogsWeekDate", "deleteLogsDayDate", "deleteLogsDateFrom", "deleteLogsDateTo"].forEach((id) => {
      const inputEl = optEl(id);
      if (inputEl) inputEl.addEventListener("change", updateDeleteLogsPreview);
    });
    el("empPicture").addEventListener("input", function() {
      this.value = this.value.replace(/[^0-9]/g, "");
      const digits = this.value.trim();
      const preview = el("picturePreview");
      const previewImage = el("previewImage");
      const urlDisplay = el("pictureUrlDisplay");
      if (digits && digits.length === 6) {
        const fullUrl = `https://th1srhrweb01.th.utacgroup.com/hrci/personpicture/${digits}.jpg`;
        urlDisplay.textContent = `Full URL: ${fullUrl}`;
        previewImage.src = fullUrl;
        preview.style.display = "block";
        previewImage.onerror = () => {
          preview.style.display = "none";
          urlDisplay.textContent = `Full URL: ${fullUrl} (Image not found)`;
        };
      } else {
        preview.style.display = "none";
        urlDisplay.textContent = digits ? `Enter 6 digits (current: ${digits.length}/6)` : "";
      }
    });
    const setupAutoSearch = (elementId, updateFn) => {
      const element = optEl(elementId);
      if (!element) return;
      const handleFilterChange = () => {
        if (updateFn === updateEmployeesTable) employeesPage = 1;
        if (updateFn === updateExpireTable) expirePage = 1;
        if (updateFn === updateLogsTable) logsPage = 1;
        updateFn();
      };
      element.addEventListener("input", handleFilterChange);
      element.addEventListener("change", handleFilterChange);
      element.addEventListener("keyup", handleFilterChange);
      if (element.tagName === "SELECT") {
        element.addEventListener("click", () => window.setTimeout(handleFilterChange, 50));
        element.addEventListener("mouseup", () => window.setTimeout(handleFilterChange, 50));
      }
      if (element.type === "checkbox") {
        element.addEventListener("click", handleFilterChange);
      }
    };
    [
      "searchInput",
      "statusFilter",
      "supervisorFilter",
      "expireYearFilter",
      "expireMonthFilter",
      "lineFilter",
      "siteFilter",
      "recertifyFilter",
      "positionFilter",
      "showDeleted",
      "showHidden"
    ].forEach((id) => setupAutoSearch(id, updateEmployeesTable));
    const showDeletedCb = optEl("showDeleted");
    const showHiddenCb = optEl("showHidden");
    if (showDeletedCb && showHiddenCb) {
      showDeletedCb.addEventListener("change", () => {
        if (showDeletedCb.checked) showHiddenCb.checked = false;
      });
      showHiddenCb.addEventListener("change", () => {
        if (showHiddenCb.checked) showDeletedCb.checked = false;
      });
    }
    [
      "expireSearchInput",
      "expireRangeFilter",
      "expireSupervisorFilter",
      "expireExpireYearFilter",
      "expireExpireMonthFilter",
      "expireLineFilter",
      "expireSiteFilter",
      "expireRecertifyFilter",
      "expirePositionFilter"
    ].forEach((id) => setupAutoSearch(id, updateExpireTable));
    initMultiDropdowns();
    ["logTypeFilter", "logUserFilter", "logYearFilter", "logMonthFilter", "logDayFilter", "logDateFrom", "logDateTo"].forEach(
      (id) => setupAutoSearch(id, updateLogsTable)
    );
    const logUserSearchInput = optEl("logUserSearch");
    if (logUserSearchInput) {
      let logUserSearchTimer = null;
      logUserSearchInput.addEventListener("input", () => {
        if (logUserSearchTimer) window.clearTimeout(logUserSearchTimer);
        logUserSearchTimer = window.setTimeout(() => {
          logsPage = 1;
          updateLogsTable();
        }, 120);
      });
    }
    [
      "dashSupervisorFilter",
      "dashExpireYearFilter",
      "dashExpireMonthFilter",
      "dashLineFilter",
      "dashSiteFilter",
      "dashRecertifyFilter",
      "dashPositionFilter"
    ].forEach((id) => setupAutoSearch(id, updateDashboard));
    el("confirmPassword").addEventListener("input", function() {
      const password = el("newPassword").value;
      const matchDiv = el("passwordMatch");
      if (this.value) {
        matchDiv.style.display = "block";
        if (password === this.value) {
          matchDiv.textContent = "\u2705 Passwords match";
          matchDiv.style.color = "#059669";
        } else {
          matchDiv.textContent = "\u274C Passwords do not match";
          matchDiv.style.color = "#dc2626";
        }
      } else {
        matchDiv.style.display = "none";
      }
    });
    el("profilePicture").addEventListener("input", function() {
      const url = this.value.trim();
      const safeUrl = sanitizeImageUrl(url, "");
      if (safeUrl) {
        const dropHint = optEl("profileDropHint");
        if (dropHint) dropHint.textContent = "ลากไฟล์มาวางได้ · รองรับ PNG, JPG, GIF, WebP";
        loadUserProfileIntoEditor(safeUrl, /^data:image\//i.test(safeUrl) ? "upload" : "url");
      } else {
        resetUserProfileEditor(false);
      }
    });
    const profileUploadBtn = optEl("profileUploadBtn");
    const profileFileInput = optEl("profilePictureFile");
    const profileDropzone = optEl("profileDropzone");
    if (profileUploadBtn && profileFileInput) {
      profileUploadBtn.addEventListener("click", () => {
        profileFileInput.click();
      });
      profileFileInput.addEventListener("change", () => {
        const file = profileFileInput.files && profileFileInput.files[0];
        if (file) handleUserProfileFile(file);
      });
    }
    if (profileDropzone) {
      ["dragenter", "dragover"].forEach((evt) => {
        profileDropzone.addEventListener(evt, (e) => {
          e.preventDefault();
          e.stopPropagation();
          profileDropzone.classList.add("is-dragover");
        });
      });
      ["dragleave", "drop"].forEach((evt) => {
        profileDropzone.addEventListener(evt, (e) => {
          e.preventDefault();
          e.stopPropagation();
          profileDropzone.classList.remove("is-dragover");
        });
      });
      profileDropzone.addEventListener("drop", (e) => {
        const files = e.dataTransfer && e.dataTransfer.files;
        if (files && files[0]) handleUserProfileFile(files[0]);
      });
    }
    const setProfileZoom = (nextZoom) => {
      if (userPicEditor.mode !== "canvas" || !userPicEditor.img) return;
      userPicEditor.zoom = Math.max(0.5, Math.min(3, nextZoom));
      userPicEditor.dirty = true;
      renderUserProfileCanvas(false);
    };
    const profileZoomRange = optEl("profileZoomRange");
    if (profileZoomRange) {
      profileZoomRange.addEventListener("input", () => {
        const v = parseInt(profileZoomRange.value, 10);
        if (!Number.isNaN(v)) setProfileZoom(v / 100);
      });
    }
    const profileZoomOutBtn = optEl("profileZoomOutBtn");
    if (profileZoomOutBtn) {
      profileZoomOutBtn.addEventListener("click", () => setProfileZoom(userPicEditor.zoom - 0.1));
    }
    const profileZoomInBtn = optEl("profileZoomInBtn");
    if (profileZoomInBtn) {
      profileZoomInBtn.addEventListener("click", () => setProfileZoom(userPicEditor.zoom + 0.1));
    }
    const profileOutputSize = optEl("profileOutputSize");
    if (profileOutputSize) {
      profileOutputSize.addEventListener("change", () => {
        const sz = parseInt(profileOutputSize.value, 10);
        userPicEditor.outputSize = sz || 256;
        userPicEditor.dirty = true;
        updateUserProfileMetaLabel(true);
      });
    }
    const profileRotateBtn = optEl("profileRotateBtn");
    if (profileRotateBtn) {
      profileRotateBtn.addEventListener("click", () => {
        if (userPicEditor.mode !== "canvas" || !userPicEditor.img) return;
        userPicEditor.rotation = (userPicEditor.rotation + 90) % 360;
        userPicEditor.dirty = true;
        renderUserProfileCanvas(true);
      });
    }
    const profileResetBtn = optEl("profileResetBtn");
    if (profileResetBtn) {
      profileResetBtn.addEventListener("click", () => {
        if (userPicEditor.mode !== "canvas" || !userPicEditor.img) return;
        userPicEditor.zoom = 1;
        userPicEditor.offsetX = 0;
        userPicEditor.offsetY = 0;
        userPicEditor.rotation = 0;
        userPicEditor.dirty = true;
        renderUserProfileCanvas(true);
      });
    }
    const profileRemoveBtn = optEl("profileRemoveBtn");
    if (profileRemoveBtn) {
      profileRemoveBtn.addEventListener("click", () => {
        resetUserProfileEditor(true);
      });
    }
    const profileCropCanvas = optEl("profileCropCanvas");
    if (profileCropCanvas) {
      profileCropCanvas.addEventListener("pointerdown", (e) => {
        if (userPicEditor.mode !== "canvas" || !userPicEditor.img) return;
        userPicEditor.dragging = true;
        userPicEditor.dragStartX = e.clientX;
        userPicEditor.dragStartY = e.clientY;
        userPicEditor.dragOriginX = userPicEditor.offsetX;
        userPicEditor.dragOriginY = userPicEditor.offsetY;
        profileCropCanvas.classList.add("is-dragging");
        if (profileCropCanvas.setPointerCapture) {
          try { profileCropCanvas.setPointerCapture(e.pointerId); } catch (_e) {}
        }
      });
      profileCropCanvas.addEventListener("pointermove", (e) => {
        if (!userPicEditor.dragging || userPicEditor.mode !== "canvas") return;
        const rect = profileCropCanvas.getBoundingClientRect();
        const factor = rect.width > 0 ? 256 / rect.width : 1;
        userPicEditor.offsetX = userPicEditor.dragOriginX + (e.clientX - userPicEditor.dragStartX) * factor;
        userPicEditor.offsetY = userPicEditor.dragOriginY + (e.clientY - userPicEditor.dragStartY) * factor;
        userPicEditor.dirty = true;
        renderUserProfileCanvas(false);
      });
      const stopProfileDrag = () => {
        if (!userPicEditor.dragging) return;
        userPicEditor.dragging = false;
        profileCropCanvas.classList.remove("is-dragging");
        updateUserProfileMetaLabel(true);
      };
      profileCropCanvas.addEventListener("pointerup", stopProfileDrag);
      profileCropCanvas.addEventListener("pointercancel", stopProfileDrag);
      profileCropCanvas.addEventListener("dblclick", () => {
        if (userPicEditor.mode !== "canvas" || !userPicEditor.img) return;
        userPicEditor.zoom = 1;
        userPicEditor.offsetX = 0;
        userPicEditor.offsetY = 0;
        userPicEditor.dirty = true;
        renderUserProfileCanvas(true);
      });
      profileCropCanvas.addEventListener("wheel", (e) => {
        if (userPicEditor.mode !== "canvas" || !userPicEditor.img) return;
        e.preventDefault();
        const delta = e.deltaY < 0 ? 0.08 : -0.08;
        setProfileZoom(userPicEditor.zoom + delta);
      }, { passive: false });
    }
    const newUsernameInput = optEl("newUsername");
    if (newUsernameInput) {
      newUsernameInput.addEventListener("input", function() {
        if (editingUser) return;
        const val = this.value.trim();
        if (userLookupTimer) window.clearTimeout(userLookupTimer);
        userLookupSeq++;
        const statusEl = optEl("userEnLookupStatus");
        if (val.length < 4) {
          if (statusEl) {
            statusEl.style.display = "none";
            statusEl.innerHTML = "";
          }
          return;
        }
        userLookupTimer = window.setTimeout(() => {
          void lookupCompanyEmployeeForUserForm(val);
        }, 350);
      });
    }
    document.querySelectorAll(".modal").forEach((modal) => {
      modal.addEventListener("click", (e) => {
        if (e.target === modal) modal.classList.remove("active");
      });
    });
    el("photoModal").addEventListener("click", closePhotoModal);
  }
  /* ================= Company Employees Directory ================= */
  var companyLoaded = false;
  var companyLoading = false;
  var companyPage = 1;
  var companyTotalPages = 1;
  var companyTotalRows = 0;
  var companyRows = [];
  var companyDepartments = [];
  var companyPositions = [];
  var companyCertifyTypes = [];
  var companySelectedSups = [];
  var companySelectedDepts = [];
  var companySelectedPositions = [];
  var companySelectedCertifies = [];
  var companySupervisors = [];
  var companySortKey = "";
  var companySortDir = "asc";
  var companySearchTimer = null;
  var companyMultiFetchTimer = null;
  var companyActiveEmp = null;
  var companyFetchSeq = 0;
  var lastCompanyLookupData = null;
  var companyLookupTimer = null;
  var companyLookupSeq = 0;
  var companyPositionMap = {};
  var companyProfileMap = {};
  var companyPositionSyncing = false;
  var companyPositionSyncedAt = 0;
  var companyPositionSyncSig = "";
  function ceGetLinkedProfile(emp) {
    if (!emp) return null;
    const enKey = String(emp.en || emp.EN || "").trim().toUpperCase();
    if (!enKey) return null;
    return companyProfileMap[enKey] || null;
  }
  function ceBuildLinkedTitle(savedVal, liveVal) {
    const s = String(savedVal || "").trim();
    const l = String(liveVal || "").trim();
    if (s && s !== l) {
      return `ลิ้งจาก Company Employees (เดิม: ${s})`;
    }
    return "ลิ้งจาก Company Employees";
  }
  function ceGetLinkedEn(emp) {
    if (!emp) return "";
    const prof = ceGetLinkedProfile(emp);
    if (prof && prof.en) return prof.en;
    return String(emp.en || emp.EN || "").trim();
  }
  function ceGetLinkedEnTitle(emp) {
    const prof = ceGetLinkedProfile(emp);
    if (!prof || !prof.en) return "";
    return ceBuildLinkedTitle(emp.en || emp.EN || "", prof.en);
  }
  function ceGetLinkedName(emp) {
    if (!emp) return "";
    const prof = ceGetLinkedProfile(emp);
    if (prof && prof.name) return prof.name;
    return String(emp.name || "");
  }
  function ceGetLinkedNameTitle(emp) {
    const prof = ceGetLinkedProfile(emp);
    if (!prof || !prof.name) return "";
    return ceBuildLinkedTitle(emp.name || "", prof.name);
  }
  function ceGetLinkedGroup(emp) {
    if (!emp) return "";
    const prof = ceGetLinkedProfile(emp);
    if (prof && prof.group) return prof.group;
    return String(emp.group || "");
  }
  function ceGetLinkedGroupTitle(emp) {
    const prof = ceGetLinkedProfile(emp);
    if (!prof || !prof.group) return "";
    return ceBuildLinkedTitle(emp.group || "", prof.group);
  }
  function ceGetLinkedPosition(emp) {
    if (!emp) return "";
    const prof = ceGetLinkedProfile(emp);
    if (prof && prof.position) return prof.position;
    const enKey = String(emp.en || emp.EN || "").trim().toUpperCase();
    if (enKey && companyPositionMap[enKey]) {
      return companyPositionMap[enKey];
    }
    return String(emp.position || "");
  }
  function ceGetLinkedPositionTitle(emp) {
    if (!emp) return "";
    const enKey = String(emp.en || emp.EN || "").trim().toUpperCase();
    const prof = ceGetLinkedProfile(emp);
    const livePos = (prof && prof.position) ? prof.position : (enKey && companyPositionMap[enKey] ? companyPositionMap[enKey] : "");
    if (!livePos) return "";
    return ceBuildLinkedTitle(emp.position || "", livePos);
  }
  function ceGetLinkedSupervisor(emp) {
    if (!emp) return "";
    const prof = ceGetLinkedProfile(emp);
    if (prof && prof.supervisor) return prof.supervisor;
    return String(emp.supervisor || "");
  }
  function ceGetLinkedSupervisorTitle(emp) {
    const prof = ceGetLinkedProfile(emp);
    if (!prof || !prof.supervisor) return "";
    return ceBuildLinkedTitle(emp.supervisor || "", prof.supervisor);
  }
  function ceUpsertLinkedProfile(rawKey, rawProf) {
    if (!rawProf || typeof rawProf !== "object") return false;
    const enRaw = String(rawProf.en || rawKey || "").trim();
    const enKey = String(rawKey || enRaw).trim().toUpperCase();
    if (!enKey) return false;
    const nextProf = {
      en: enRaw || enKey,
      name: String(rawProf.name || "").trim(),
      group: String(rawProf.group || "").trim(),
      position: String(rawProf.position || "").trim(),
      supervisor: String(rawProf.supervisor || "").trim()
    };
    const prev = companyProfileMap[enKey];
    let changed = false;
    if (!prev || prev.en !== nextProf.en || prev.name !== nextProf.name || prev.group !== nextProf.group || prev.position !== nextProf.position || prev.supervisor !== nextProf.supervisor) {
      companyProfileMap[enKey] = nextProf;
      changed = true;
    }
    if (nextProf.position && companyPositionMap[enKey] !== nextProf.position) {
      companyPositionMap[enKey] = nextProf.position;
      changed = true;
    }
    return changed;
  }
  function ceMergeCompanyRowsIntoPosMap(rows) {
    if (!Array.isArray(rows) || rows.length === 0) return false;
    let changed = false;
    rows.forEach((row) => {
      if (!row) return;
      if (ceUpsertLinkedProfile(row.en, row)) {
        changed = true;
      }
    });
    return changed;
  }
  async function syncCompanyPositions(force) {
    if (!authToken || companyPositionSyncing) return;
    const enSet = {};
    const enList = [];
    Object.values(employees).forEach((emp) => {
      if (!emp) return;
      const enVal = String(emp.en || emp.EN || "").trim();
      const enKey = enVal.toUpperCase();
      if (enKey && !enSet[enKey]) {
        enSet[enKey] = true;
        enList.push(enVal);
      }
    });
    if (enList.length === 0) return;
    const sig = enList.slice().sort().join(",");
    const now = Date.now();
    if (!force && sig === companyPositionSyncSig && companyPositionSyncedAt > 0 && now - companyPositionSyncedAt < 300000) {
      return;
    }
    companyPositionSyncing = true;
    try {
      const mapped = mapPhp4Request("/api/company-employees/positions", { method: "POST" });
      const headers = new Headers();
      headers.set("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
      if (authToken) {
        headers.set("X-Auth-Token", authToken);
        headers.set("Authorization", "Bearer " + authToken);
      }
      const body = "ens=" + encodeURIComponent(enList.join(","));
      const res = await fetch(mapped.url, { method: "POST", headers, body });
      if (!res.ok) return;
      const data = await res.json();
      if (!data || typeof data !== "object") return;
      let changed = false;
      if (data.profiles && typeof data.profiles === "object") {
        Object.keys(data.profiles).forEach((rawKey) => {
          if (ceUpsertLinkedProfile(rawKey, data.profiles[rawKey])) {
            changed = true;
          }
        });
      }
      if (data.positions && typeof data.positions === "object") {
        Object.keys(data.positions).forEach((rawKey) => {
          const ek = String(rawKey || "").trim().toUpperCase();
          const pv = String(data.positions[rawKey] || "").trim();
          if (ek && pv && companyPositionMap[ek] !== pv) {
            companyPositionMap[ek] = pv;
            changed = true;
          }
        });
      }
      companyPositionSyncSig = sig;
      companyPositionSyncedAt = Date.now();
      if (changed) {
        populateDropdowns();
        updateDashboard();
        updateEmployeesTable();
        updateExpireTable();
      }
    } catch (_err) {
      // Silently keep saved values when company DB is unavailable
    } finally {
      companyPositionSyncing = false;
    }
  }
  function ceInferSiteAndLineBySupervisor(supervisorName) {
    const supNorm = String(supervisorName || "").trim().toLowerCase();
    if (!supNorm) return { site: "", line: "" };
    const siteCounts = {};
    const lineCounts = {};
    Object.values(employees).forEach((emp) => {
      if (!emp || emp.deleted || emp.hidden) return;
      if (String(emp.supervisor || "").trim().toLowerCase() !== supNorm) return;
      const s = String(emp.site || "").trim();
      const l = String(emp.line || emp.Line || "").trim();
      if (s) siteCounts[s] = (siteCounts[s] || 0) + 1;
      if (l) lineCounts[l] = (lineCounts[l] || 0) + 1;
    });
    const pickTop = (counts) => {
      let best = "";
      let bestN = 0;
      Object.keys(counts).forEach((k) => {
        if (counts[k] > bestN) {
          best = k;
          bestN = counts[k];
        }
      });
      return best;
    };
    return { site: pickTop(siteCounts), line: pickTop(lineCounts) };
  }
  function applyCompanyEmployeeToAddForm(emp, forceOverwrite) {
    if (!emp) return;
    const filled = [];
    const nameVal = String(emp.name || emp.thaiName || "").trim();
    if (nameVal) {
      el("empName").value = nameVal;
      filled.push("Name");
    }
    const enStr = String(emp.en || "").trim();
    if (/^\d{6}$/.test(enStr)) {
      el("empPicture").value = enStr;
      el("empPicture").dispatchEvent(new Event("input"));
      filled.push("Picture");
    }
    const groupVal = String(emp.group || emp.dept || "").trim();
    if (groupVal) {
      el("empGroup").value = groupVal;
      filled.push("Group");
    }
    const posVal = String(emp.position || "").trim();
    if (posVal) {
      el("empPosition").value = posVal;
      filled.push("Position");
    }
    const supVal = String(emp.supervisor || "").trim();
    if (supVal) {
      el("empSupervisor").value = supVal;
      filled.push("Supervisor");
    }
    const dohVal = String(emp.doh || "").trim();
    if (/^\d{4}-\d{2}-\d{2}$/.test(dohVal)) {
      el("empDohEmploy").value = dohVal;
      filled.push("DOH");
    }
    const inferred = ceInferSiteAndLineBySupervisor(supVal);
    if (inferred.site && (forceOverwrite || !el("empSite").value.trim())) {
      el("empSite").value = inferred.site;
      filled.push("Site");
    }
    if (inferred.line && (forceOverwrite || !el("empLine").value.trim())) {
      el("empLine").value = inferred.line;
      filled.push("Line");
    }
    const notification = el("enNotification");
    const notificationContent = el("enNotificationContent");
    const companyBtn = optEl("companyAutoFillBtn");
    if (companyBtn) companyBtn.style.display = "none";
    notification.style.display = "block";
    notification.style.background = "#eef2ff";
    notification.style.color = "#312e81";
    notification.style.border = "1px solid #a5b4fc";
    const thaiLine = emp.thaiName ? ` (${escapeHtml(emp.thaiName)})` : "";
    const deptLine = emp.dept ? ` | Dept: ${escapeHtml(emp.dept)}` : "";
    const filledSummary = filled.length > 0 ? filled.join(", ") : "-";
    notificationContent.innerHTML =
      `<strong>\u{1F3E2} \u0E14\u0E36\u0E07\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E08\u0E32\u0E01 Company Employees \u0E2D\u0E31\u0E15\u0E42\u0E19\u0E21\u0E31\u0E15\u0E34\u0E41\u0E25\u0E49\u0E27</strong><br>` +
      `${escapeHtml(emp.name || "")}${thaiLine}${deptLine}<br>` +
      `<small>Auto-filled: ${escapeHtml(filledSummary)} \u2022 \u0E01\u0E23\u0E38\u0E13\u0E32\u0E15\u0E23\u0E27\u0E08\u0E2A\u0E2D\u0E1A Line / Site / Recertification Type / Expire Date</small>`;
    showNotification(`\u0E14\u0E36\u0E07\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25 ${enStr} \u0E08\u0E32\u0E01 Company Employees \u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27`, "success");
  }
  function autoFillFromCompanyData() {
    if (!lastCompanyLookupData) return;
    applyCompanyEmployeeToAddForm(lastCompanyLookupData, true);
  }
  async function lookupCompanyEmployeeForAddForm(en) {
    const cleanEn = String(en || "").trim();
    if (!cleanEn || editingEmployee) return;
    const seq = ++companyLookupSeq;
    try {
      const mapped = mapPhp4Request(`/api/company-employees/lookup?en=${encodeURIComponent(cleanEn)}`, { method: "GET" });
      const headers = new Headers();
      if (authToken) {
        headers.set("Authorization", `Bearer ${authToken}`);
        headers.set("X-Auth-Token", authToken);
      }
      const res = await fetch(mapped.url, { method: "GET", headers });
      if (seq !== companyLookupSeq || editingEmployee) return;
      if (!res.ok) return;
      const text = await res.text();
      if (!text) return;
      let data = {};
      try {
        data = JSON.parse(text);
      } catch (e) {
        return;
      }
      if (!data.found || !data.employee) return;
      const currentVal = optEl("empEN") ? optEl("empEN").value.trim() : "";
      if (currentVal.toUpperCase() !== cleanEn.toUpperCase()) return;
      lastCompanyLookupData = data.employee;
      const companyBtn = optEl("companyAutoFillBtn");
      if (existingEmployeeData) {
        if (companyBtn) companyBtn.style.display = "block";
      } else {
        applyCompanyEmployeeToAddForm(data.employee, false);
      }
    } catch (err) {
      /* Silent fallback so Add Employee keeps working even if intranet DB is unreachable */
    }
  }
  async function lookupCompanyEmployeeForUserForm(en) {
    const cleanEn = String(en || "").trim();
    const statusEl = optEl("userEnLookupStatus");
    if (!cleanEn || editingUser) return;
    const seq = ++userLookupSeq;
    try {
      const mapped = mapPhp4Request(`/api/company-employees/lookup?en=${encodeURIComponent(cleanEn)}`, { method: "GET" });
      const headers = new Headers();
      if (authToken) {
        headers.set("Authorization", `Bearer ${authToken}`);
        headers.set("X-Auth-Token", authToken);
      }
      const res = await fetch(mapped.url, { method: "GET", headers });
      if (seq !== userLookupSeq || editingUser) return;
      const currentVal = optEl("newUsername") ? optEl("newUsername").value.trim() : "";
      if (currentVal.toUpperCase() !== cleanEn.toUpperCase()) return;
      if (!res.ok) {
        if (statusEl) statusEl.style.display = "none";
        return;
      }
      const text = await res.text();
      if (!text) {
        if (statusEl) statusEl.style.display = "none";
        return;
      }
      let data = {};
      try {
        data = JSON.parse(text);
      } catch (e) {
        if (statusEl) statusEl.style.display = "none";
        return;
      }
      if (!data.found || !data.employee) {
        if (statusEl) {
          if (/^\d{4,}$/.test(cleanEn)) {
            statusEl.style.display = "block";
            statusEl.style.background = "#f8fafc";
            statusEl.style.color = "#64748b";
            statusEl.style.border = "1px solid #cbd5e1";
            statusEl.innerHTML = "\u2139\uFE0F \u0E44\u0E21\u0E48\u0E1E\u0E1A EN \u0E19\u0E35\u0E49\u0E43\u0E19 Company Employees (\u0E2A\u0E32\u0E21\u0E32\u0E23\u0E16\u0E01\u0E23\u0E2D\u0E01\u0E0A\u0E37\u0E48\u0E2D\u0E41\u0E25\u0E30\u0E23\u0E39\u0E1B\u0E40\u0E2D\u0E07\u0E44\u0E14\u0E49)";
          } else {
            statusEl.style.display = "none";
            statusEl.innerHTML = "";
          }
        }
        return;
      }
      const emp = data.employee;
      const nameVal = String(emp.name || emp.thaiName || "").trim();
      const fullNameInput = optEl("fullName");
      if (fullNameInput && nameVal) {
        fullNameInput.value = nameVal;
      }
      const enClean = String(emp.en || cleanEn).trim();
      const picUrl = String(emp.picture || (/^\d{6}$/.test(enClean) ? `https://th1srhrweb01.th.utacgroup.com/hrci/personpicture/${enClean}.jpg` : "")).trim();
      const picInput = optEl("profilePicture");
      if (picInput && picUrl) {
        picInput.value = picUrl;
        picInput.dispatchEvent(new Event("input"));
      }
      if (statusEl) {
        const dupUser = Object.keys(users || {}).some((u) => u.toUpperCase() === enClean.toUpperCase());
        const metaParts = [];
        if (emp.position) metaParts.push(escapeHtml(emp.position));
        if (emp.dept) metaParts.push(escapeHtml(emp.dept));
        else if (emp.group) metaParts.push(escapeHtml(emp.group));
        const thaiText = emp.thaiName ? ` (${escapeHtml(emp.thaiName)})` : "";
        statusEl.style.display = "block";
        statusEl.style.background = dupUser ? "#fffbeb" : "#eef2ff";
        statusEl.style.color = dupUser ? "#92400e" : "#312e81";
        statusEl.style.border = dupUser ? "1px solid #fcd34d" : "1px solid #a5b4fc";
        statusEl.innerHTML =
          `<strong>\u{1F3E2} \u0E14\u0E36\u0E07\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E08\u0E32\u0E01 Company Employees \u0E41\u0E25\u0E49\u0E27</strong>` +
          `<div style="margin-top:0.15rem;">${escapeHtml(nameVal)}${thaiText}</div>` +
          (metaParts.length > 0 ? `<div style="font-size:0.71rem;opacity:0.86;">${metaParts.join(" \u2022 ")}</div>` : "") +
          (dupUser ? `<div style="margin-top:0.2rem;color:#b45309;font-weight:700;">\u26A0\uFE0F \u0E21\u0E35 Username "${escapeHtml(enClean)}" \u0E43\u0E19\u0E23\u0E30\u0E1A\u0E1A\u0E1C\u0E39\u0E49\u0E43\u0E0A\u0E49\u0E2D\u0E22\u0E39\u0E48\u0E41\u0E25\u0E49\u0E27</div>` : "");
      }
      showNotification(`\u0E14\u0E36\u0E07\u0E02\u0E49\u0E2D\u0E21\u0E39\u0E25\u0E1C\u0E39\u0E49\u0E43\u0E0A\u0E49 ${enClean} \u0E08\u0E32\u0E01 Company Employees \u0E40\u0E23\u0E35\u0E22\u0E1A\u0E23\u0E49\u0E2D\u0E22\u0E41\u0E25\u0E49\u0E27`, "success");
    } catch (err) {
      if (statusEl) statusEl.style.display = "none";
    }
  }
  function ceGetInitials(name, en) {
    const clean = String(name || "").trim();
    if (clean) {
      const parts = clean.split(/\s+/).filter(Boolean);
      if (parts.length >= 2) return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
      return parts[0].slice(0, 2).toUpperCase();
    }
    return String(en || "?").slice(-2) || "?";
  }
  function ceTenureClass(years) {
    if (years === null || years === void 0 || Number.isNaN(Number(years))) return "t-na";
    const y = Number(years);
    if (y < 2) return "t-new";
    if (y < 5) return "t-mid";
    if (y < 10) return "t-senior";
    return "t-vet";
  }
  function ceFormatNumber(val) {
    const n = Number(val);
    if (!Number.isFinite(n)) return String(val || "0");
    return n.toLocaleString("en-US");
  }
  function ceBuildQuery(page) {
    const searchEl = optEl("companySearchInput");
    const onlyRecertEl = optEl("companyOnlyRecertify");
    const params = new URLSearchParams();
    params.set("page", String(page));
    const txten = searchEl ? searchEl.value.trim() : "";
    if (txten) params.set("txten", txten);
    companySelectedSups.forEach((s) => {
      if (String(s || "").trim()) params.append("sup_code[]", String(s).trim());
    });
    companySelectedDepts.forEach((d) => {
      if (String(d || "").trim()) params.append("Dept[]", String(d).trim());
    });
    companySelectedPositions.forEach((p) => {
      if (String(p || "").trim()) params.append("position[]", String(p).trim());
    });
    companySelectedCertifies.forEach((c) => {
      if (String(c || "").trim()) params.append("certify[]", String(c).trim());
    });
    if (onlyRecertEl && onlyRecertEl.checked) params.set("only_recertify", "1");
    return params.toString();
  }
  function ceSyncRecertToggleVisual() {
    const cb = optEl("companyOnlyRecertify");
    const lbl = optEl("companyOnlyRecertLabel");
    if (cb && lbl) lbl.classList.toggle("active", !!cb.checked);
  }
  function ceResolveCertInfo(emp) {
    const enKey = String(emp && emp.en ? emp.en : "").trim().toUpperCase();
    const records = [];
    if (enKey && typeof employees === "object" && employees) {
      Object.values(employees).forEach((rec) => {
        if (!rec || rec.deleted || rec.hidden) return;
        const rEn = String(rec.en || rec.EN || "").trim().toUpperCase();
        if (rEn !== enKey) return;
        const exp = String(rec.expire || "").trim();
        const dlRaw = exp ? calculateDaysLeft(exp) : NaN;
        const dl = Number.isNaN(dlRaw) ? null : dlRaw;
        records.push({
          certify: String(rec.recertify || "").trim(),
          expireDate: exp,
          daysLeft: dl,
          status: dl !== null ? getStatus(dl) : "",
          site: String(rec.site || "").trim(),
          line: String(rec.line || rec.Line || "").trim()
        });
      });
    }
    if (records.length === 0 && emp && Array.isArray(emp.certRecords) && emp.certRecords.length > 0) {
      emp.certRecords.forEach((rec) => {
        if (!rec) return;
        const exp = String(rec.expireDate || "").trim();
        let dl = rec.daysLeft !== null && rec.daysLeft !== undefined && !Number.isNaN(Number(rec.daysLeft)) ? Number(rec.daysLeft) : null;
        if (exp) {
          const dlCalc = calculateDaysLeft(exp);
          if (!Number.isNaN(dlCalc)) dl = dlCalc;
        }
        records.push({
          certify: String(rec.certify || "").trim(),
          expireDate: exp,
          daysLeft: dl,
          status: dl !== null ? getStatus(dl) : String(rec.status || ""),
          site: String(rec.site || "").trim(),
          line: String(rec.line || "").trim()
        });
      });
    } else if (records.length === 0 && emp && (emp.inRecertify || emp.certify || emp.expireDate)) {
      const exp = String(emp.expireDate || "").trim();
      let dl = emp.daysLeft !== null && emp.daysLeft !== undefined && !Number.isNaN(Number(emp.daysLeft)) ? Number(emp.daysLeft) : null;
      if (exp) {
        const dlCalc = calculateDaysLeft(exp);
        if (!Number.isNaN(dlCalc)) dl = dlCalc;
      }
      records.push({
        certify: String(emp.certify || "").trim(),
        expireDate: exp,
        daysLeft: dl,
        status: dl !== null ? getStatus(dl) : String(emp.certStatus || ""),
        site: "",
        line: ""
      });
    }
    if (records.length > 1) {
      const prioritizeSet = {};
      let hasPrioritize = false;
      companySelectedCertifies.forEach((c) => {
        const norm = String(c || "").trim().toUpperCase();
        if (norm && norm !== "__NONE__") {
          prioritizeSet[norm] = true;
          hasPrioritize = true;
        }
      });
      records.sort((a, b) => {
        if (hasPrioritize) {
          const am = prioritizeSet[String(a.certify || "").trim().toUpperCase()] ? 0 : 1;
          const bm = prioritizeSet[String(b.certify || "").trim().toUpperCase()] ? 0 : 1;
          if (am !== bm) return am - bm;
        }
        const da = a.daysLeft === null ? 999999 : a.daysLeft;
        const db = b.daysLeft === null ? 999999 : b.daysLeft;
        return da - db;
      });
    }
    const primary = records.length > 0 ? records[0] : null;
    return {
      inRecertify: records.length > 0 || !!(emp && emp.inRecertify),
      certify: primary ? primary.certify : "",
      expireDate: primary ? primary.expireDate : "",
      daysLeft: primary ? primary.daysLeft : null,
      status: primary ? primary.status : "",
      certCount: records.length,
      certRecords: records
    };
  }
  function ceBuildDaysLeftPillHtml(daysLeft, status, certifyName) {
    if (daysLeft === null || daysLeft === undefined || Number.isNaN(Number(daysLeft))) {
      return '<span class="company-days-pill d-na">-</span>';
    }
    const d = Number(daysLeft);
    const certLabel = String(certifyName || "").trim();
    const certTagHtml = certLabel
      ? `<span class="ce-days-cert-tag ${escapeHtml(getRecertifyClass(certLabel))}">${escapeHtml(certLabel)}</span>`
      : "";
    if (d < 0) {
      return `<span class="company-days-pill d-expired" title="${escapeHtml((certLabel ? certLabel + ": " : "") + (status || "Expired"))}"><span class="company-days-dot"></span>${certTagHtml}<span>Expired (${d}d)</span></span>`;
    }
    if (d <= 30) {
      return `<span class="company-days-pill d-warn" title="${escapeHtml((certLabel ? certLabel + ": " : "") + (status || "Expiring Soon"))}"><span class="company-days-dot"></span>${certTagHtml}<span>${d}d left</span></span>`;
    }
    return `<span class="company-days-pill d-active" title="${escapeHtml((certLabel ? certLabel + ": " : "") + (status || "Active"))}"><span class="company-days-dot"></span>${certTagHtml}<span>${d}d</span></span>`;
  }
  function ceSyncClearButtons() {
    const sIn = optEl("companySearchInput");
    const sBtn = optEl("companySearchClear");
    if (sIn && sBtn) sBtn.classList.toggle("visible", sIn.value.trim().length > 0);
  }
  function ceSetNotice(visible, title, body) {
    const box = optEl("companyNotice");
    if (!box) return;
    if (!visible) {
      box.classList.remove("visible");
      return;
    }
    const tEl = optEl("companyNoticeTitle");
    const bEl = optEl("companyNoticeBody");
    if (tEl && title) tEl.textContent = title;
    if (bEl) bEl.textContent = body || "";
    box.classList.add("visible");
  }
  function ceRenderSkeleton() {
    const tbody = optEl("companyEmployeesBody");
    if (!tbody) return;
    let html = "";
    for (let i = 0; i < 10; i++) {
      html += `<tr>
        <td><div class="company-skeleton-bar" style="width:28px;margin:0 auto;"></div></td>
        <td><div class="company-skeleton-circle"></div></td>
        <td><div class="company-skeleton-bar" style="width:58px;margin:0 auto;"></div></td>
        <td><div class="company-skeleton-bar" style="width:78%;"></div><div class="company-skeleton-bar" style="width:46%;height:10px;margin-top:6px;"></div></td>
        <td><div class="company-skeleton-bar" style="width:48px;margin:0 auto;"></div></td>
        <td><div class="company-skeleton-bar" style="width:72px;margin:0 auto;"></div></td>
        <td><div class="company-skeleton-bar" style="width:68px;margin:0 auto;"></div></td>
        <td><div class="company-skeleton-bar" style="width:72px;margin:0 auto;"></div></td>
        <td><div class="company-skeleton-bar" style="width:54px;margin:0 auto;"></div></td>
        <td><div class="company-skeleton-bar" style="width:52px;margin:0 auto;"></div></td>
        <td><div class="company-skeleton-bar" style="width:56px;margin:0 auto;"></div></td>
        <td><div class="company-skeleton-bar" style="width:70px;margin:0 auto;"></div></td>
        <td><div class="company-skeleton-bar" style="width:64px;margin:0 auto;"></div></td>
      </tr>`;
    }
    tbody.innerHTML = html;
  }
  function ceScheduleMultiFetch(immediate) {
    if (companyMultiFetchTimer) {
      window.clearTimeout(companyMultiFetchTimer);
      companyMultiFetchTimer = null;
    }
    if (immediate) {
      void fetchCompanyEmployees(1);
      return;
    }
    companyMultiFetchTimer = window.setTimeout(() => {
      companyMultiFetchTimer = null;
      void fetchCompanyEmployees(1);
    }, 150);
  }
  function ceCloseMultiDropdowns(exceptId) {
    ["companySupMulti", "companyDeptMulti", "companyPositionMulti", "companyCertifyMulti"].forEach((id) => {
      if (exceptId && id === exceptId) return;
      const wrap = optEl(id);
      if (wrap) {
        wrap.classList.remove("open");
        const trig = wrap.querySelector(".ce-multi-trigger");
        if (trig) trig.setAttribute("aria-expanded", "false");
      }
    });
  }
  function ceHasSelectedValue(list, val) {
    const target = String(val || "").trim().toUpperCase();
    for (let i = 0; i < list.length; i++) {
      if (String(list[i] || "").trim().toUpperCase() === target) return true;
    }
    return false;
  }
  function ceToggleSelectedValue(list, val) {
    const target = String(val || "").trim().toUpperCase();
    const next = list.filter((item) => String(item || "").trim().toUpperCase() !== target);
    if (next.length === list.length) {
      next.push(val);
    }
    return next;
  }
  function ceGetMultiConfig(kind) {
    if (kind === "sup") {
      return {
        summaryId: "companySupSummary",
        clearId: "companySupClear",
        countId: "companySupCount",
        listId: "companySupList",
        searchId: "companySupSearch",
        placeholder: "All Supervisors",
        emptyText: "ไม่พบ Supervisor ที่ตรงกัน",
        getSelected: () => companySelectedSups,
        setSelected: (v) => { companySelectedSups = v; },
        getItems: () => companySupervisors,
        render: () => ceRenderSupMulti()
      };
    }
    if (kind === "dept") {
      return {
        summaryId: "companyDeptSummary",
        clearId: "companyDeptClear",
        countId: "companyDeptCount",
        listId: "companyDeptList",
        searchId: "companyDeptSearch",
        placeholder: "All Departments",
        emptyText: "ไม่พบ Dept ที่ตรงกัน",
        getSelected: () => companySelectedDepts,
        setSelected: (v) => { companySelectedDepts = v; },
        getItems: () => companyDepartments,
        render: () => ceRenderDeptMulti()
      };
    }
    if (kind === "certify") {
      return {
        summaryId: "companyCertifySummary",
        clearId: "companyCertifyClear",
        countId: "companyCertifyCount",
        listId: "companyCertifyList",
        searchId: "companyCertifySearch",
        placeholder: "All Certify Types",
        emptyText: "ไม่พบ Certify ที่ตรงกัน",
        getSelected: () => companySelectedCertifies,
        setSelected: (v) => { companySelectedCertifies = v; },
        getItems: () => companyCertifyTypes,
        render: () => ceRenderCertifyMulti()
      };
    }
    return {
      summaryId: "companyPositionSummary",
      clearId: "companyPositionClear",
      countId: "companyPositionCount",
      listId: "companyPositionList",
      searchId: "companyPositionSearch",
      placeholder: "All Positions",
      emptyText: "ไม่พบ Position ที่ตรงกัน",
      getSelected: () => companySelectedPositions,
      setSelected: (v) => { companySelectedPositions = v; },
      getItems: () => companyPositions,
      render: () => ceRenderPositionMulti()
    };
  }
  function ceRenderMultiSummary(kind) {
    const isCert = kind === "certify";
    const cfg = ceGetMultiConfig(kind);
    const summaryEl = optEl(cfg.summaryId);
    const clearBtn = optEl(cfg.clearId);
    const countEl = optEl(cfg.countId);
    const selected = cfg.getSelected();
    if (clearBtn) clearBtn.classList.toggle("visible", selected.length > 0);
    if (countEl) countEl.textContent = selected.length > 0 ? `เลือกแล้ว ${selected.length} รายการ` : "0 รายการ";
    if (!summaryEl) return;
    if (selected.length === 0) {
      summaryEl.innerHTML = `<span class="ce-multi-placeholder">${cfg.placeholder}</span>`;
      return;
    }
    const maxVisible = kind === "position" || isCert ? 2 : 1;
    const parts = [];
    selected.slice(0, maxVisible).forEach((val) => {
      const isNone = isCert && val === "__NONE__";
      const label = isNone ? "ยังไม่มี Certify" : val;
      const chipCls = isCert
        ? (isNone ? "ce-multi-chip ce-multi-chip-none" : `ce-multi-chip ce-cert-chip ${escapeHtml(getRecertifyClass(val))}`)
        : "ce-multi-chip";
      parts.push(`<span class="${chipCls}" title="${escapeHtml(label)}"><span class="ce-multi-chip-text">${escapeHtml(label)}</span><span class="ce-multi-chip-x" data-ce-remove-kind="${kind}" data-ce-remove-val="${escapeHtml(val)}" title="ลบ">&times;</span></span>`);
    });
    if (selected.length > maxVisible) {
      parts.push(`<span class="ce-multi-more">+${selected.length - maxVisible}</span>`);
    }
    summaryEl.innerHTML = parts.join("");
    summaryEl.querySelectorAll(".ce-multi-chip-x").forEach((btn) => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        const rVal = btn.getAttribute("data-ce-remove-val") || "";
        cfg.setSelected(cfg.getSelected().filter((v) => v.toUpperCase() !== rVal.toUpperCase()));
        cfg.render();
        ceScheduleMultiFetch(true);
      });
    });
  }
  function ceRenderTextMulti(kind) {
    ceRenderMultiSummary(kind);
    const cfg = ceGetMultiConfig(kind);
    const listEl = optEl(cfg.listId);
    const searchEl = optEl(cfg.searchId);
    if (!listEl) return;
    const q = searchEl ? searchEl.value.trim().toLowerCase() : "";
    const items = cfg.getItems().filter((item) => !q || item.toLowerCase().indexOf(q) >= 0);
    if (items.length === 0) {
      listEl.innerHTML = `<div class="ce-multi-empty">${cfg.emptyText}</div>`;
      return;
    }
    const selected = cfg.getSelected();
    listEl.innerHTML = items.map((item) => {
      const checked = ceHasSelectedValue(selected, item);
      return `<label class="ce-multi-item${checked ? " is-checked" : ""}">
        <input type="checkbox" value="${escapeHtml(item)}"${checked ? " checked" : ""}>
        <span class="ce-multi-item-label" title="${escapeHtml(item)}">${escapeHtml(item)}</span>
      </label>`;
    }).join("");
    listEl.querySelectorAll('input[type="checkbox"]').forEach((cb) => {
      cb.addEventListener("change", () => {
        cfg.setSelected(ceToggleSelectedValue(cfg.getSelected(), cb.value));
        const lbl = cb.closest(".ce-multi-item");
        if (lbl) lbl.classList.toggle("is-checked", cb.checked);
        ceRenderMultiSummary(kind);
        ceScheduleMultiFetch(false);
      });
    });
  }
  function ceRenderSupMulti() {
    ceRenderTextMulti("sup");
  }
  function ceRenderDeptMulti() {
    ceRenderTextMulti("dept");
  }
  function ceRenderPositionMulti() {
    ceRenderTextMulti("position");
  }
  function ceRenderCertifyMulti() {
    ceRenderMultiSummary("certify");
    const listEl = optEl("companyCertifyList");
    const searchEl = optEl("companyCertifySearch");
    if (!listEl) return;
    const q = searchEl ? searchEl.value.trim().toLowerCase() : "";
    const items = companyCertifyTypes.filter((c) => !q || c.toLowerCase().indexOf(q) >= 0);
    const noneLabel = "ยังไม่มี Certify (No Certify)";
    const showNone = !q || noneLabel.toLowerCase().indexOf(q) >= 0 || "none".indexOf(q) >= 0 || "no".indexOf(q) >= 0;
    const rows = [];
    items.forEach((c) => {
      const checked = ceHasSelectedValue(companySelectedCertifies, c);
      rows.push(`<label class="ce-multi-item${checked ? " is-checked" : ""}">
        <input type="checkbox" value="${escapeHtml(c)}"${checked ? " checked" : ""}>
        <span class="company-certify-badge ${escapeHtml(getRecertifyClass(c))}">${escapeHtml(c)}</span>
      </label>`);
    });
    if (showNone) {
      const noneChecked = ceHasSelectedValue(companySelectedCertifies, "__NONE__");
      rows.push(`<label class="ce-multi-item${rows.length > 0 ? " ce-multi-item-sep" : ""}${noneChecked ? " is-checked" : ""}">
        <input type="checkbox" value="__NONE__"${noneChecked ? " checked" : ""}>
        <span class="ce-multi-item-label">${noneLabel}</span>
      </label>`);
    }
    if (rows.length === 0) {
      listEl.innerHTML = '<div class="ce-multi-empty">ไม่พบ Certify ที่ตรงกัน</div>';
      return;
    }
    listEl.innerHTML = rows.join("");
    listEl.querySelectorAll('input[type="checkbox"]').forEach((cb) => {
      cb.addEventListener("change", () => {
        const val = cb.value;
        companySelectedCertifies = ceToggleSelectedValue(companySelectedCertifies, val);
        if (val === "__NONE__" && cb.checked) {
          const onlyRecertCb = optEl("companyOnlyRecertify");
          if (onlyRecertCb && onlyRecertCb.checked) {
            onlyRecertCb.checked = false;
            ceSyncRecertToggleVisual();
          }
        }
        const lbl = cb.closest(".ce-multi-item");
        if (lbl) lbl.classList.toggle("is-checked", cb.checked);
        ceRenderMultiSummary("certify");
        ceScheduleMultiFetch(false);
      });
    });
  }
  function ceGetSortedRows() {
    const copy = companyRows.slice();
    if (!companySortKey) return copy;
    const dir = companySortDir === "desc" ? -1 : 1;
    copy.sort((a, b) => {
      if (companySortKey === "workingYears") {
        const av = a.workingYears === null || a.workingYears === void 0 ? -1 : Number(a.workingYears);
        const bv = b.workingYears === null || b.workingYears === void 0 ? -1 : Number(b.workingYears);
        return (av - bv) * dir;
      }
      if (companySortKey === "daysLeft") {
        const ca = ceResolveCertInfo(a);
        const cb = ceResolveCertInfo(b);
        const aMissing = ca.daysLeft === null || ca.daysLeft === void 0;
        const bMissing = cb.daysLeft === null || cb.daysLeft === void 0;
        if (aMissing && bMissing) return 0;
        if (aMissing) return 1;
        if (bMissing) return -1;
        return (Number(ca.daysLeft) - Number(cb.daysLeft)) * dir;
      }
      if (companySortKey === "certify" || companySortKey === "expireDate") {
        const ca = ceResolveCertInfo(a);
        const cb = ceResolveCertInfo(b);
        const av = String(ca[companySortKey] || "");
        const bv = String(cb[companySortKey] || "");
        if (!av && !bv) return 0;
        if (!av) return 1;
        if (!bv) return -1;
        return av.localeCompare(bv, undefined, { numeric: true, sensitivity: "base" }) * dir;
      }
      const av = String(a[companySortKey] || "");
      const bv = String(b[companySortKey] || "");
      return av.localeCompare(bv, undefined, { numeric: true, sensitivity: "base" }) * dir;
    });
    return copy;
  }
  function ceAttachAvatarFallback(imgEl, initials, fallbackClass) {
    imgEl.addEventListener("error", () => {
      const div = document.createElement("div");
      div.className = fallbackClass;
      div.textContent = initials;
      if (imgEl.parentNode) imgEl.parentNode.replaceChild(div, imgEl);
    }, { once: true });
  }
  function renderCompanyEmployeesTable() {
    const tbody = optEl("companyEmployeesBody");
    if (!tbody) return;
    document.querySelectorAll("#company th[data-ce-sort]").forEach((th) => {
      const key = th.getAttribute("data-ce-sort");
      const ind = th.querySelector(".company-sort-ind");
      if (key === companySortKey) {
        th.classList.add("sorted");
        if (ind) ind.textContent = companySortDir === "desc" ? "↓" : "↑";
      } else {
        th.classList.remove("sorted");
        if (ind) ind.textContent = "↕";
      }
    });
    const rows = ceGetSortedRows();
    if (rows.length === 0) {
      tbody.innerHTML = `<tr><td colspan="13">
        <div class="company-empty-state">
          <div class="empty-icon">🔍</div>
          <div class="company-empty-title" style="font-weight:700;color:#334155;margin-bottom:0.2rem;">ไม่พบข้อมูลพนักงานที่ตรงกับเงื่อนไข</div>
          <div style="font-size:0.82rem;">ลองเปลี่ยนคำค้นหา Supervisor หรือแผนก แล้วค้นหาใหม่อีกครั้ง</div>
        </div>
      </td></tr>`;
      return;
    }
    const perPage = 75;
    const baseNo = (companyPage - 1) * perPage;
    tbody.innerHTML = "";
    rows.forEach((emp, idx) => {
      const certInfo = ceResolveCertInfo(emp);
      const tr = document.createElement("tr");
      if (certInfo.inRecertify) tr.className = "is-recertified";
      tr.style.animationDelay = Math.min(idx * 12, 180) + "ms";
      const initials = ceGetInitials(emp.name, emp.en);
      const safePic = sanitizeImageUrl(emp.picture || "", "");
      const tdNo = document.createElement("td");
      tdNo.textContent = String(baseNo + idx + 1);
      tr.appendChild(tdNo);
      const tdPic = document.createElement("td");
      const picBtn = document.createElement("button");
      picBtn.type = "button";
      picBtn.className = "company-avatar-btn";
      picBtn.title = "คลิกดูข้อมูลพนักงาน";
      if (safePic) {
        const img = document.createElement("img");
        img.className = "company-avatar";
        img.src = safePic;
        img.alt = emp.name || emp.en || "";
        img.loading = "lazy";
        img.referrerPolicy = "no-referrer";
        ceAttachAvatarFallback(img, initials, "company-avatar-fallback");
        picBtn.appendChild(img);
      } else {
        const fb = document.createElement("div");
        fb.className = "company-avatar-fallback";
        fb.textContent = initials;
        picBtn.appendChild(fb);
      }
      picBtn.addEventListener("click", () => openCompanyEmpModal(emp));
      tdPic.appendChild(picBtn);
      tr.appendChild(tdPic);
      const tdEn = document.createElement("td");
      const enBtn = document.createElement("button");
      enBtn.type = "button";
      enBtn.className = "company-en-btn";
      enBtn.textContent = emp.en || "-";
      enBtn.addEventListener("click", () => openCompanyEmpModal(emp));
      tdEn.appendChild(enBtn);
      tr.appendChild(tdEn);
      const tdName = document.createElement("td");
      tdName.className = "name-cell";
      const nameRow = document.createElement("div");
      nameRow.className = "company-eng-name";
      const nameSpan = document.createElement("span");
      nameSpan.textContent = emp.name || "-";
      nameRow.appendChild(nameSpan);
      const subCount = Number(emp.subordinateCount || 0);
      if (subCount > 0) {
        const subBtn = document.createElement("button");
        subBtn.type = "button";
        subBtn.className = "ce-sub-chip";
        const subCert = Number(emp.subordinateCertCount || 0);
        subBtn.title = `มีลูกน้องกำกับดูแล ${ceFormatNumber(subCount)} คน` + (subCert > 0 ? ` (มีในระบบ CS 2.0: ${ceFormatNumber(subCert)} คน)` : "") + " — คลิกเพื่อดูรายชื่อ";
        subBtn.innerHTML = ceCreateUsersIconSvg(12) + `<span>${ceFormatNumber(subCount)}</span>`;
        subBtn.addEventListener("click", (ev) => {
          ev.stopPropagation();
          void openCeSubListModal(emp);
        });
        nameRow.appendChild(subBtn);
      }
      if (certInfo.inRecertify) {
        const chip = document.createElement("span");
        chip.className = "company-recert-chip";
        chip.textContent = "✓ Recertify";
        nameRow.appendChild(chip);
      }
      if (emp.ageYears !== null && emp.ageYears !== undefined) {
        const ageChip = document.createElement("span");
        ageChip.className = "company-age-chip";
        ageChip.textContent = `อายุ ${emp.ageYears} ปี`;
        if (emp.ageDetail) ageChip.title = emp.ageDetail;
        nameRow.appendChild(ageChip);
      }
      tdName.appendChild(nameRow);
      if (emp.thaiName) {
        const thaiDiv = document.createElement("div");
        thaiDiv.className = "company-thai-name";
        thaiDiv.textContent = emp.thaiName;
        tdName.appendChild(thaiDiv);
      }
      tr.appendChild(tdName);
      const tdGroup = document.createElement("td");
      tdGroup.textContent = emp.group || "-";
      tr.appendChild(tdGroup);
      const tdPos = document.createElement("td");
      tdPos.textContent = emp.position || "N/A";
      tr.appendChild(tdPos);
      const tdSup = document.createElement("td");
      tdSup.textContent = emp.supervisor || "-";
      tr.appendChild(tdSup);
      const tdDoh = document.createElement("td");
      tdDoh.textContent = emp.doh || "-";
      tr.appendChild(tdDoh);
      const tdWork = document.createElement("td");
      const pill = document.createElement("span");
      pill.className = "company-tenure-pill " + ceTenureClass(emp.workingYears);
      pill.textContent = emp.workingText || "-";
      if (emp.workingDetail) pill.title = emp.workingDetail;
      tdWork.appendChild(pill);
      tr.appendChild(tdWork);
      const tdDept = document.createElement("td");
      if (emp.dept) {
        const badge = document.createElement("span");
        badge.className = "company-dept-badge";
        badge.textContent = emp.dept;
        tdDept.appendChild(badge);
      } else {
        tdDept.textContent = "-";
      }
      tr.appendChild(tdDept);
      const tdCert = document.createElement("td");
      if (certInfo.certify) {
        const cBadge = document.createElement("span");
        cBadge.className = "company-certify-badge " + getRecertifyClass(certInfo.certify);
        cBadge.textContent = certInfo.certify;
        tdCert.appendChild(cBadge);
        if (certInfo.certCount > 1) {
          const extra = document.createElement("button");
          extra.type = "button";
          extra.className = "company-cert-extra";
          extra.textContent = `+${certInfo.certCount - 1}`;
          extra.title = `คลิกดูรายการ Certify ทั้งหมด (${certInfo.certCount} รายการ)`;
          extra.addEventListener("click", (ev) => {
            ev.stopPropagation();
            openCeCertListModal(emp, certInfo);
          });
          tdCert.appendChild(extra);
        }
      } else {
        tdCert.innerHTML = '<span class="ce-muted-cell">-</span>';
      }
      tr.appendChild(tdCert);
      const tdExp = document.createElement("td");
      if (certInfo.expireDate) {
        const eSpan = document.createElement("span");
        eSpan.className = "company-expire-text";
        eSpan.textContent = certInfo.expireDate;
        tdExp.appendChild(eSpan);
      } else {
        tdExp.innerHTML = '<span class="ce-muted-cell">-</span>';
      }
      tr.appendChild(tdExp);
      const tdDays = document.createElement("td");
      tdDays.innerHTML = ceBuildDaysLeftPillHtml(certInfo.daysLeft, certInfo.status, certInfo.certify);
      tr.appendChild(tdDays);
      tbody.appendChild(tr);
    });
  }
  function renderCompanyPagination(perPage) {
    const infoEl = optEl("companyPageInfo");
    const ctrlEl = optEl("companyPagination");
    if (!infoEl || !ctrlEl) return;
    if (companyTotalRows <= 0) {
      infoEl.textContent = "Showing 0 of 0 records";
      ctrlEl.innerHTML = "";
      return;
    }
    const from = (companyPage - 1) * perPage + 1;
    const to = Math.min(companyPage * perPage, companyTotalRows);
    infoEl.textContent = `Showing ${ceFormatNumber(from)}–${ceFormatNumber(to)} of ${ceFormatNumber(companyTotalRows)} records (Page ${companyPage} / ${companyTotalPages})`;
    const parts = [];
    const btn = (label, page, disabled, active) =>
      `<button type="button" class="company-page-btn${active ? " active" : ""}" data-ce-page="${page}"${disabled ? " disabled" : ""}>${label}</button>`;
    parts.push(btn("« First", 1, companyPage <= 1, false));
    parts.push(btn("‹ Prev", companyPage - 1, companyPage <= 1, false));
    const windowSize = 2;
    let start = Math.max(1, companyPage - windowSize);
    let end = Math.min(companyTotalPages, companyPage + windowSize);
    if (start > 1) {
      parts.push(btn("1", 1, false, false));
      if (start > 2) parts.push('<span class="company-page-dots">…</span>');
    }
    for (let p = start; p <= end; p++) {
      parts.push(btn(String(p), p, false, p === companyPage));
    }
    if (end < companyTotalPages) {
      if (end < companyTotalPages - 1) parts.push('<span class="company-page-dots">…</span>');
      parts.push(btn(String(companyTotalPages), companyTotalPages, false, false));
    }
    parts.push(btn("Next ›", companyPage + 1, companyPage >= companyTotalPages, false));
    parts.push(btn("Last »", companyTotalPages, companyPage >= companyTotalPages, false));
    parts.push(`<form class="company-jump-form" id="companyJumpForm"><input type="number" min="1" max="${companyTotalPages}" class="company-jump-input" id="companyJumpInput" placeholder="Go" value="${companyPage}"><button type="submit" class="company-page-btn">Go</button></form>`);
    ctrlEl.innerHTML = parts.join("");
    ctrlEl.querySelectorAll("button[data-ce-page]").forEach((b) => {
      b.addEventListener("click", () => {
        const target = Number(b.getAttribute("data-ce-page"));
        if (target >= 1 && target <= companyTotalPages && target !== companyPage) {
          void fetchCompanyEmployees(target);
        }
      });
    });
    const jumpForm = optEl("companyJumpForm");
    if (jumpForm) {
      jumpForm.addEventListener("submit", (e) => {
        e.preventDefault();
        const inp = optEl("companyJumpInput");
        const val = inp ? parseInt(inp.value, 10) : NaN;
        if (!Number.isNaN(val) && val >= 1 && val <= companyTotalPages) {
          void fetchCompanyEmployees(val);
        }
      });
    }
  }
  async function fetchCompanyEmployees(targetPage) {
    const page = targetPage && targetPage >= 1 ? targetPage : 1;
    const seq = ++companyFetchSeq;
    companyLoading = true;
    ceRenderSkeleton();
    const metaEl = optEl("companyMetaInfo");
    const exportBtn = optEl("companyExportCsvBtn");
    if (exportBtn) exportBtn.disabled = true;
    if (metaEl) metaEl.textContent = "กำลังโหลดข้อมูลพนักงานบริษัท...";
    const qs = ceBuildQuery(page);
    try {
      const mapped = mapPhp4Request(`/api/company-employees?${qs}`, { method: "GET" });
      const headers = new Headers();
      if (authToken) {
        headers.set("Authorization", `Bearer ${authToken}`);
        headers.set("X-Auth-Token", authToken);
      }
      const res = await fetch(mapped.url, { method: "GET", headers });
      if (seq !== companyFetchSeq) return;
      const text = await res.text();
      let data = {};
      if (text) {
        try {
          data = JSON.parse(text);
        } catch (e) {
          data = { error: "เซิร์ฟเวอร์ตอบกลับไม่ใช่ JSON (กรุณาตรวจสอบไฟล์ dbconnect.php และ company_employees_api.php)" };
        }
      }
      if (res.status === 401 && authToken) {
        handleForceLogout();
        return;
      }
      if (!res.ok) {
        companyRows = [];
        companyTotalRows = 0;
        companyTotalPages = 1;
        companyPage = 1;
        companyLoaded = true;
        const msg = data.error || "ไม่สามารถโหลดข้อมูลพนักงานบริษัทได้";
        ceSetNotice(true, data.setupRequired ? "ต้องตั้งค่าการเชื่อมต่อฐานข้อมูลพนักงาน (dbconnect.php)" : "เกิดข้อผิดพลาดในการโหลดข้อมูล", msg);
        if (metaEl) metaEl.textContent = "ยังไม่ได้เชื่อมต่อฐานข้อมูลพนักงานบริษัท";
        const tbody = optEl("companyEmployeesBody");
        if (tbody) {
          tbody.innerHTML = `<tr><td colspan="13">
            <div class="company-empty-state">
              <div class="empty-icon">🔌</div>
              <div class="company-empty-title" style="font-weight:700;color:#334155;margin-bottom:0.25rem;">ยังไม่สามารถดึงรายชื่อพนักงานบริษัทได้</div>
              <div style="font-size:0.84rem;max-width:560px;margin:0 auto;">${escapeHtml(msg)}</div>
            </div>
          </td></tr>`;
        }
        renderCompanyPagination(75);
        return;
      }
      ceSetNotice(false, "", "");
      companyLoaded = true;
      companyPage = Number(data.page || page);
      companyTotalPages = Number(data.totalPages || 1);
      companyTotalRows = Number(data.totalRows || 0);
      companyRows = Array.isArray(data.employees) ? data.employees : [];
      companyDepartments = Array.isArray(data.departments) ? data.departments : [];
      companyPositions = Array.isArray(data.positions) ? data.positions : [];
      companyCertifyTypes = Array.isArray(data.certifyTypes) ? data.certifyTypes : [];
      companySupervisors = Array.isArray(data.supervisors) ? data.supervisors : [];
      companySelectedDepts = companySelectedDepts.filter((d) => ceHasSelectedValue(companyDepartments, d));
      companySelectedSups = companySelectedSups.filter((s) => ceHasSelectedValue(companySupervisors, s));
      companySelectedPositions = companySelectedPositions.filter((p) => ceHasSelectedValue(companyPositions, p));
      companySelectedCertifies = companySelectedCertifies.filter((c) => c === "__NONE__" || ceHasSelectedValue(companyCertifyTypes, c));
      ceRenderDeptMulti();
      ceRenderSupMulti();
      ceRenderPositionMulti();
      ceRenderCertifyMulti();
      const perPage = Number(data.perPage || 75);
      if (metaEl) {
        metaEl.textContent = `Updated ${data.updatedAt || "-"} | ${ceFormatNumber(companyTotalRows)} records | ${perPage} per page`;
      }
      if (optEl("companyStatTotal")) optEl("companyStatTotal").textContent = ceFormatNumber(companyTotalRows);
      const statDeptEl = optEl("companyStatDept");
      if (statDeptEl) {
        if (companySelectedDepts.length === 0) {
          statDeptEl.textContent = "All";
          statDeptEl.removeAttribute("title");
        } else if (companySelectedDepts.length === 1) {
          statDeptEl.textContent = companySelectedDepts[0];
          statDeptEl.setAttribute("title", companySelectedDepts[0]);
        } else {
          statDeptEl.textContent = `${companySelectedDepts.length} Depts`;
          statDeptEl.setAttribute("title", companySelectedDepts.join(", "));
        }
      }
      if (optEl("companyStatSups")) optEl("companyStatSups").textContent = ceFormatNumber(data.totalSups || 0);
      if (optEl("companyStatTenure")) optEl("companyStatTenure").textContent = data.avgTenure || "-";
      const rcBadge = optEl("companyRecertCountBadge");
      if (rcBadge && data.recertifyCount !== void 0) {
        rcBadge.textContent = `${ceFormatNumber(data.recertifyCount)} คน`;
      }
      if (data.resignedAccess) {
        updateCompanyResignedBadge(Number(data.resignedCount || 0));
      }
      if (exportBtn) exportBtn.disabled = companyTotalRows <= 0;
      if (ceMergeCompanyRowsIntoPosMap(companyRows)) {
        populateDropdowns();
        updateDashboard();
        updateEmployeesTable();
        updateExpireTable();
      }
      renderCompanyEmployeesTable();
      renderCompanyPagination(perPage);
    } catch (err) {
      if (seq !== companyFetchSeq) return;
      ceSetNotice(true, "เกิดข้อผิดพลาดในการเชื่อมต่อ", "กรุณาลองใหม่อีกครั้ง หรือตรวจสอบการเชื่อมต่อเซิร์ฟเวอร์");
      const tbody = optEl("companyEmployeesBody");
      if (tbody) {
        tbody.innerHTML = '<tr><td colspan="13"><div class="company-empty-state"><div class="empty-icon">⚠️</div><div>ไม่สามารถเชื่อมต่อ API ได้</div></div></td></tr>';
      }
    } finally {
      if (seq === companyFetchSeq) companyLoading = false;
    }
  }
  var companyResignedHistory = [];
  var companyResignedSearch = "";
  var companyResignedFilter = "all";
  var companyResignedSelectedIds = new Set();
  var companyResignedFilteredIds = [];
  function updateCompanyResignedBadge(count) {
    const badge = optEl("companyResignedBadge");
    if (!badge) return;
    const n = Number(count || 0);
    badge.textContent = n > 999 ? "999+" : String(n);
    badge.style.display = n > 0 ? "inline-flex" : "none";
  }
  function updateCompanyResignedButtons() {
    const selBtn = optEl("companyResignedDeleteSelBtn");
    if (selBtn) {
      const n = companyResignedSelectedIds.size;
      selBtn.disabled = n === 0;
      selBtn.textContent = `🗑️ ลบที่เลือก (${n})`;
    }
    const clearBtn = optEl("companyResignedClearAllBtn");
    if (clearBtn) {
      clearBtn.disabled = companyResignedHistory.length === 0;
    }
    const selAll = optEl("companyResignedSelectAll");
    if (selAll) {
      const checkedCount = companyResignedFilteredIds.filter((id) => companyResignedSelectedIds.has(id)).length;
      selAll.checked = companyResignedFilteredIds.length > 0 && checkedCount === companyResignedFilteredIds.length;
      selAll.indeterminate = checkedCount > 0 && checkedCount < companyResignedFilteredIds.length;
    }
  }
  function formatResignedTenure(dohStr, endDateStr, isRejoined) {
    const mStart = String(dohStr || "").trim().match(/^(\d{4})-(\d{2})-(\d{2})/);
    if (!mStart) return { short: "-", full: "" };
    const sy = parseInt(mStart[1], 10);
    const sm = parseInt(mStart[2], 10) - 1;
    const sd = parseInt(mStart[3], 10);
    let endDate = new Date();
    if (!isRejoined && endDateStr) {
      const mEnd = String(endDateStr).trim().match(/^(\d{4})-(\d{2})-(\d{2})/);
      if (mEnd) {
        endDate = new Date(parseInt(mEnd[1], 10), parseInt(mEnd[2], 10) - 1, parseInt(mEnd[3], 10));
      }
    }
    const startDate = new Date(sy, sm, sd);
    if (isNaN(startDate.getTime()) || isNaN(endDate.getTime()) || endDate < startDate) {
      return { short: "-", full: "" };
    }
    let years = endDate.getFullYear() - startDate.getFullYear();
    let months = endDate.getMonth() - startDate.getMonth();
    let days = endDate.getDate() - startDate.getDate();
    if (days < 0) {
      const prevMonthDays = new Date(endDate.getFullYear(), endDate.getMonth(), 0).getDate();
      days += prevMonthDays;
      months -= 1;
    }
    if (months < 0) {
      months += 12;
      years -= 1;
    }
    if (years < 0) return { short: "-", full: "" };
    const fullParts = [];
    if (years > 0) fullParts.push(`${years} ปี`);
    if (months > 0) fullParts.push(`${months} เดือน`);
    if (days > 0 || fullParts.length === 0) fullParts.push(`${days} วัน`);
    let shortText = "";
    if (years > 0) {
      shortText = months > 0 ? `${years} ปี ${months} ด.` : `${years} ปี`;
    } else if (months > 0) {
      shortText = days > 0 ? `${months} ด. ${days} วัน` : `${months} เดือน`;
    } else {
      shortText = `${days} วัน`;
    }
    return { short: shortText, full: fullParts.join(" ") };
  }
  function renderCompanyResignedTable() {
    const tbody = optEl("companyResignedBody");
    const summaryEl = optEl("companyResignedSummary");
    if (!tbody) return;
    const q = companyResignedSearch.trim().toLowerCase();
    const filtered = companyResignedHistory.filter((item) => {
      if (companyResignedFilter === "cert" && !item.inRecertify) return false;
      if (companyResignedFilter === "rejoined" && !item.rejoined) return false;
      if (q) {
        const hay = [
          item.en, item.name, item.thaiName, item.dept, item.group, item.position, item.supervisor, item.certify
        ].map((v) => String(v || "").toLowerCase()).join(" ");
        if (hay.indexOf(q) < 0) return false;
      }
      return true;
    });
    companyResignedFilteredIds = filtered.map((x) => String(x.id || "")).filter(Boolean);
    if (summaryEl) {
      summaryEl.textContent = `แสดง ${filtered.length} จาก ${companyResignedHistory.length} รายการ`;
    }
    if (filtered.length === 0) {
      const msg = companyResignedHistory.length === 0
        ? "ยังไม่พบประวัติพนักงานที่ออกจากบริษัท"
        : "ไม่พบรายการที่ตรงกับเงื่อนไขการค้นหา";
      tbody.innerHTML = `<tr><td colspan="11" class="resigned-empty">${escapeHtml(msg)}</td></tr>`;
      updateCompanyResignedButtons();
      return;
    }
    tbody.innerHTML = filtered.map((item) => {
      const id = String(item.id || "");
      const en = String(item.en || "-");
      const name = String(item.name || "-");
      const thaiName = String(item.thaiName || "");
      const picUrl = sanitizeImageUrl(item.picture || "", DEFAULT_AVATAR_SM);
      const checked = companyResignedSelectedIds.has(id);
      const tenure = formatResignedTenure(item.doh, item.leftDetectedAt, !!item.rejoined);
      const tenureHtml = tenure.short !== "-"
        ? `<span class="resigned-tenure-pill" title="${escapeHtml("อายุงาน: " + tenure.full)}">${escapeHtml(tenure.short)}</span>`
        : `<span style="color:#94a3b8;">-</span>`;
      const certHtml = item.inRecertify
        ? `<span class="company-certify-badge">${escapeHtml(item.certify || "Cert")}</span>${item.expireDate ? `<div style="font-size:0.71rem;color:#64748b;margin-top:2px;white-space:nowrap;">${escapeHtml(item.expireDate)}</div>` : ""}`
        : `<span style="color:#94a3b8;">-</span>`;
      const statusHtml = item.rejoined
        ? `<span class="resigned-status-pill is-rejoined">✓ กลับมาแล้ว</span><div style="font-size:0.71rem;color:#64748b;margin-top:2px;white-space:nowrap;">ออก: ${escapeHtml(item.leftDetectedAt || "-")}</div>${item.rejoinedAt ? `<div style="font-size:0.7rem;color:#166534;white-space:nowrap;">กลับ: ${escapeHtml(item.rejoinedAt)}</div>` : ""}`
        : `<span class="resigned-status-pill is-left">ออกแล้ว</span><div style="font-size:0.71rem;color:#64748b;margin-top:2px;white-space:nowrap;">${escapeHtml(item.leftDetectedAt || "-")}</div>`;
      const photoDisplayName = thaiName ? `${name} (${thaiName})` : name;
      const photoDetails = [
        `E/N: ${en}`,
        item.dept ? `Dept: ${item.dept}${item.group ? " / " + item.group : ""}` : "",
        item.position ? `Position: ${item.position}` : "",
        item.doh ? `วันเริ่มงาน: ${item.doh}` : "",
        tenure.full ? `อายุงาน: ${tenure.full}` : ""
      ].filter(Boolean).join(" | ");
      return `<tr>
        <td style="text-align:center;"><input type="checkbox" class="user-row-check" data-resigned-check="${escapeHtml(id)}"${checked ? " checked" : ""}></td>
        <td style="text-align:center;"><img src="${escapeHtml(picUrl)}" alt="${escapeHtml(name)}" class="resigned-photo-img" referrerpolicy="no-referrer" title="คลิกเพื่อดูรูปขนาดใหญ่" data-resigned-photo="${escapeHtml(picUrl)}" data-resigned-photo-name="${escapeHtml(photoDisplayName)}" data-resigned-photo-details="${escapeHtml(photoDetails)}"></td>
        <td style="font-weight:700;color:#4338ca;white-space:nowrap;">${escapeHtml(en)}</td>
        <td><div class="resigned-name-en" style="font-weight:600;color:#0f172a;">${escapeHtml(name)}</div>${thaiName ? `<div class="resigned-sub-text" style="font-size:0.72rem;color:#64748b;">${escapeHtml(thaiName)}</div>` : ""}</td>
        <td><div style="font-weight:500;">${escapeHtml(item.dept || "-")}</div>${item.group ? `<div class="resigned-sub-text" style="font-size:0.71rem;color:#64748b;">${escapeHtml(item.group)}</div>` : ""}</td>
        <td><div>${escapeHtml(item.position || "-")}</div>${item.supervisor ? `<div class="resigned-sub-text" style="font-size:0.71rem;color:#64748b;">${escapeHtml(item.supervisor)}</div>` : ""}</td>
        <td style="white-space:nowrap;font-variant-numeric:tabular-nums;">${escapeHtml(item.doh || "-")}</td>
        <td style="white-space:nowrap;">${tenureHtml}</td>
        <td>${certHtml}</td>
        <td>${statusHtml}</td>
        <td style="text-align:center;"><button type="button" class="btn btn-danger btn-sm" style="padding:0.24rem 0.56rem;font-size:0.75rem;" data-resigned-del="${escapeHtml(id)}">ลบ</button></td>
      </tr>`;
    }).join("");
    tbody.querySelectorAll("img[data-resigned-photo]").forEach((img) => {
      img.addEventListener("click", () => {
        openPhotoModal(
          img.getAttribute("data-resigned-photo") || "",
          img.getAttribute("data-resigned-photo-name") || "Employee",
          img.getAttribute("data-resigned-photo-details") || ""
        );
      });
    });
    tbody.querySelectorAll("input[data-resigned-check]").forEach((cb) => {
      cb.addEventListener("change", () => {
        const id = cb.getAttribute("data-resigned-check") || "";
        if (!id) return;
        if (cb.checked) companyResignedSelectedIds.add(id);
        else companyResignedSelectedIds.delete(id);
        updateCompanyResignedButtons();
      });
    });
    tbody.querySelectorAll("button[data-resigned-del]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const id = btn.getAttribute("data-resigned-del") || "";
        if (!id) return;
        const found = companyResignedHistory.find((x) => String(x.id || "") === id);
        const label = found ? `${found.en || ""} ${found.name || ""}`.trim() : id;
        void deleteCompanyResigned({ id }, `ต้องการลบประวัติของ ${label} ออกจากรายการหรือไม่?`);
      });
    });
    updateCompanyResignedButtons();
  }
  function closeCompanyResignedModal() {
    const modal = optEl("companyResignedModal");
    if (modal) modal.classList.remove("active");
  }
  async function openCompanyResignedModal(forceRefresh) {
    if (!isFeatureAllowedForRole("company_resigned", currentUserRole)) {
      showNotification("คุณไม่มีสิทธิ์ดูประวัติพนักงานที่ออกจากบริษัท", "error");
      return;
    }
    const modal = optEl("companyResignedModal");
    const subEl = optEl("companyResignedSubtitle");
    const noticeEl = optEl("companyResignedNotice");
    const tbody = optEl("companyResignedBody");
    const refreshBtn = optEl("companyResignedRefreshBtn");
    if (modal) modal.classList.add("active");
    if (refreshBtn) refreshBtn.disabled = true;
    if (noticeEl) noticeEl.style.display = "none";
    if (tbody) tbody.innerHTML = '<tr><td colspan="11" class="resigned-empty">กำลังตรวจสอบรายชื่อพนักงาน...</td></tr>';
    try {
      const data = await apiRequest(`/api/company-employees/resigned${forceRefresh ? "?refresh=1" : ""}`, { method: "GET" });
      companyResignedHistory = Array.isArray(data.history) ? data.history : [];
      const aliveIds = new Set(companyResignedHistory.map((x) => String(x.id || "")));
      Array.from(companyResignedSelectedIds).forEach((id) => {
        if (!aliveIds.has(id)) companyResignedSelectedIds.delete(id);
      });
      updateCompanyResignedBadge(Number(data.activeLeftCount || 0));
      if (subEl) {
        subEl.textContent = `ตรวจล่าสุด ${data.lastCheckedAt || "-"} · พนักงานปัจจุบันในระบบ ${ceFormatNumber(data.snapshotCount || 0)} คน`;
      }
      if (noticeEl) {
        if (data.warning) {
          noticeEl.className = "resigned-notice-bar is-warn";
          noticeEl.textContent = data.warning;
          noticeEl.style.display = "block";
        } else if (data.initializedNow) {
          noticeEl.className = "resigned-notice-bar is-info";
          noticeEl.textContent = `บันทึกข้อมูลพนักงานตั้งต้น (${ceFormatNumber(data.snapshotCount || 0)} คน) เรียบร้อยแล้ว ระบบจะตรวจจับพนักงานที่ออกจากบริษัทอัตโนมัติในรอบถัดไป`;
          noticeEl.style.display = "block";
        } else if (Number(data.newlyDetectedCount || 0) > 0) {
          noticeEl.className = "resigned-notice-bar is-warn";
          noticeEl.textContent = `ตรวจพบพนักงานออกจากบริษัทเพิ่มเติม ${data.newlyDetectedCount} คน ในรอบตรวจสอบล่าสุด`;
          noticeEl.style.display = "block";
        }
      }
      renderCompanyResignedTable();
    } catch (err) {
      const msg = err instanceof Error ? err.message : "ไม่สามารถโหลดประวัติพนักงานออกได้";
      if (tbody) tbody.innerHTML = `<tr><td colspan="11" class="resigned-empty">${escapeHtml(msg)}</td></tr>`;
      showNotification(msg, "error");
    } finally {
      if (refreshBtn) refreshBtn.disabled = false;
    }
  }
  async function deleteCompanyResigned(payload, confirmText) {
    if (!isFeatureAllowedForRole("company_resigned", currentUserRole)) {
      showNotification("คุณไม่มีสิทธิ์ลบประวัติพนักงานที่ออกจากบริษัท", "error");
      return;
    }
    const ok = await showModernConfirm(confirmText, "ยืนยันการลบ", "ยกเลิก", "danger");
    if (!ok) return;
    try {
      const res = await apiRequest("/api/company-employees/resigned/delete", {
        method: "POST",
        body: JSON.stringify(payload || {})
      });
      if (payload && payload.mode === "all") {
        companyResignedHistory = [];
        companyResignedSelectedIds.clear();
      } else {
        const rmSet = new Set(payload && Array.isArray(payload.ids) ? payload.ids : (payload && payload.id ? [payload.id] : []));
        companyResignedHistory = companyResignedHistory.filter((x) => !rmSet.has(String(x.id || "")));
        rmSet.forEach((id) => companyResignedSelectedIds.delete(id));
      }
      updateCompanyResignedBadge(Number(res.activeLeftCount || 0));
      renderCompanyResignedTable();
      showNotification(`ลบประวัติเรียบร้อยแล้ว (${Number(res.deletedCount || 0)} รายการ)`, "success");
    } catch (err) {
      const msg = err instanceof Error ? err.message : "ไม่สามารถลบประวัติได้";
      showNotification(msg, "error");
    }
  }
  async function downloadCompanyCsv() {
    const btn = optEl("companyExportCsvBtn");
    if (btn) btn.disabled = true;
    try {
      const qs = ceBuildQuery(1);
      const mapped = mapPhp4Request(`/api/company-employees/export?${qs}`, { method: "GET" });
      const headers = new Headers();
      if (authToken) {
        headers.set("Authorization", `Bearer ${authToken}`);
        headers.set("X-Auth-Token", authToken);
      }
      const res = await fetch(mapped.url, { method: "GET", headers });
      if (!res.ok) {
        let errMsg = "Export CSV ไม่สำเร็จ";
        try {
          const j = await res.json();
          if (j && j.error) errMsg = j.error;
        } catch (e) {}
        showNotification(errMsg, "error");
        return;
      }
      const blob = await res.blob();
      const blobUrl = URL.createObjectURL(blob);
      const a = document.createElement("a");
      a.href = blobUrl;
      a.download = "current_employee_list.csv";
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      window.setTimeout(() => URL.revokeObjectURL(blobUrl), 1500);
      showNotification("ดาวน์โหลดไฟล์ CSV เรียบร้อยแล้ว", "success");
    } catch (err) {
      showNotification("เกิดข้อผิดพลาดระหว่างส่งออก CSV", "error");
    } finally {
      if (btn) btn.disabled = companyTotalRows <= 0;
    }
  }
  async function downloadMoodleBat() {
    if (!isFeatureAllowedForRole("expire_moodle_bat", currentUserRole)) {
      showNotification("คุณไม่มีสิทธิ์ดาวน์โหลดไฟล์ Install_UTL_Moodle_Redirect.bat", "error");
      return;
    }
    const btn = optEl("moodleInstallGuideDownloadBtn") || optEl("downloadMoodleBatBtn");
    if (btn) btn.disabled = true;
    try {
      const mapped = mapPhp4Request("/api/expire/download-moodle-bat", { method: "GET" });
      const headers = new Headers();
      if (authToken) {
        headers.set("Authorization", `Bearer ${authToken}`);
        headers.set("X-Auth-Token", authToken);
      }
      const res = await fetch(mapped.url, { method: "GET", headers });
      if (!res.ok) {
        let errMsg = "ดาวน์โหลดไฟล์ Install_UTL_Moodle_Redirect.bat ไม่สำเร็จ";
        try {
          const j = await res.json();
          if (j && j.error) errMsg = j.error;
        } catch (e) {}
        if (res.status === 401 && authToken) {
          handleForceLogout(errMsg);
          return;
        }
        showNotification(errMsg, "error");
        return;
      }
      const blob = await res.blob();
      const blobUrl = URL.createObjectURL(blob);
      const a = document.createElement("a");
      a.href = blobUrl;
      a.download = "Install_UTL_Moodle_Redirect.bat";
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      window.setTimeout(() => URL.revokeObjectURL(blobUrl), 1500);
      showNotification("ดาวน์โหลดไฟล์ Install_UTL_Moodle_Redirect.bat เรียบร้อยแล้ว", "success");
    } catch (err) {
      showNotification("เกิดข้อผิดพลาดระหว่างดาวน์โหลดไฟล์ .BAT", "error");
    } finally {
      if (btn) btn.disabled = false;
    }
  }
  function openMoodleInstallGuideModal() {
    if (!isFeatureAllowedForRole("expire_moodle_bat", currentUserRole)) {
      showNotification("คุณไม่มีสิทธิ์ดูคู่มือติดตั้งไฟล์ Install_UTL_Moodle_Redirect.bat", "error");
      return;
    }
    const modal = optEl("moodleInstallGuideModal");
    const body = optEl("moodleInstallGuideBody");
    if (body) {
      body.classList.remove("is-zoomed");
      body.scrollTop = 0;
      body.scrollLeft = 0;
    }
    if (modal) modal.classList.add("active");
  }
  function closeMoodleInstallGuideModal() {
    const modal = optEl("moodleInstallGuideModal");
    const body = optEl("moodleInstallGuideBody");
    if (body) body.classList.remove("is-zoomed");
    if (modal) modal.classList.remove("active");
  }
  var ceModalBackStack = [];
  var ceCertListActiveCertInfo = null;
  function renderCeModalBackBtn() {
    const backBtn = optEl("ceModalBackBtn");
    if (!backBtn) return;
    const hasHistory = ceModalBackStack.length > 0;
    backBtn.style.display = hasHistory ? "inline-flex" : "none";
    if (hasHistory) {
      const prev = ceModalBackStack[ceModalBackStack.length - 1];
      if (prev && prev.type === "subList") {
        const name = (prev.snapshot && prev.snapshot.activeEmp && (prev.snapshot.activeEmp.name || prev.snapshot.activeEmp.en)) || "-";
        backBtn.title = `ย้อนกลับไปดูรายชื่อลูกน้องของ ${name}`;
      } else if (prev && prev.type === "certList") {
        const name = (prev.emp && (prev.emp.name || prev.emp.en)) || "-";
        backBtn.title = `ย้อนกลับไปดูรายการ Certify ของ ${name}`;
      } else if (prev && prev.type === "empDetail") {
        const name = (prev.emp && (prev.emp.name || prev.emp.en)) || "-";
        backBtn.title = `ย้อนกลับไปดูข้อมูลของ ${name}`;
      } else {
        backBtn.title = "ย้อนกลับไปหน้าก่อนหน้า";
      }
    } else {
      backBtn.title = "";
    }
  }
  function renderCeSubListHeader(emp) {
    const avatarWrap = optEl("ceSubListAvatarWrap");
    if (avatarWrap) {
      avatarWrap.innerHTML = "";
      const initials = ceGetInitials(emp.name, emp.en);
      const safePic = sanitizeImageUrl(emp.picture || "", "");
      if (safePic) {
        const img = document.createElement("img");
        img.className = "ce-certlist-avatar";
        img.src = safePic;
        img.alt = emp.name || emp.en || "";
        img.referrerPolicy = "no-referrer";
        ceAttachAvatarFallback(img, initials, "ce-certlist-avatar-fb");
        avatarWrap.appendChild(img);
      } else {
        const fb = document.createElement("div");
        fb.className = "ce-certlist-avatar-fb";
        fb.textContent = initials;
        avatarWrap.appendChild(fb);
      }
    }
    if (optEl("ceSubListSub")) {
      optEl("ceSubListSub").textContent = `${emp.name || "-"}${emp.en ? " • E/N " + emp.en : ""}${emp.position ? " • " + emp.position : ""}`;
    }
  }
  function captureCeSubListSnapshot() {
    const modal = optEl("ceSubListModal");
    const wrapEl = modal ? modal.querySelector(".ce-sublist-table-wrap") : null;
    const searchEl = optEl("ceSubListSearch");
    const filterMainBtn = optEl("ceSubListFilterMainBtn");
    const alertEl = optEl("ceSubListAlert");
    return {
      activeEmp: ceSubListActiveEmp,
      rows: Array.isArray(ceSubListRows) ? ceSubListRows.slice() : [],
      history: Array.isArray(ceSubListHistory) ? ceSubListHistory.slice() : [],
      searchValue: searchEl ? searchEl.value : "",
      scrollTop: wrapEl ? wrapEl.scrollTop : 0,
      badgeText: optEl("ceSubListCountBadge") ? optEl("ceSubListCountBadge").textContent : "0 คน",
      totalText: optEl("ceSubListTotal") ? optEl("ceSubListTotal").textContent : "0",
      certText: optEl("ceSubListCert") ? optEl("ceSubListCert").textContent : "0",
      alertText: alertEl ? alertEl.textContent : "-",
      supTagsText: optEl("ceSubListSupTags") ? optEl("ceSubListSupTags").textContent : "",
      filterMainDisabled: filterMainBtn ? filterMainBtn.disabled : false,
      wasLoading: Boolean(alertEl && alertEl.textContent === "-")
    };
  }
  function restoreCeSubListSnapshot(snap) {
    const modal = optEl("ceSubListModal");
    if (!modal || !snap || !snap.activeEmp) return;
    ceSubListFetchSeq++;
    ceSubListHistory = Array.isArray(snap.history) ? snap.history.slice() : [];
    if (snap.wasLoading && (!snap.rows || snap.rows.length === 0)) {
      void openCeSubListModal(snap.activeEmp, { fromHistory: true });
      return;
    }
    ceSubListActiveEmp = snap.activeEmp;
    ceSubListRows = Array.isArray(snap.rows) ? snap.rows.slice() : [];
    renderCeSubListNav();
    renderCeSubListHeader(snap.activeEmp);
    if (optEl("ceSubListCountBadge")) optEl("ceSubListCountBadge").textContent = snap.badgeText || "0 คน";
    if (optEl("ceSubListTotal")) optEl("ceSubListTotal").textContent = snap.totalText || "0";
    if (optEl("ceSubListCert")) optEl("ceSubListCert").textContent = snap.certText || "0";
    if (optEl("ceSubListAlert")) optEl("ceSubListAlert").textContent = snap.alertText || "0";
    if (optEl("ceSubListSupTags")) optEl("ceSubListSupTags").textContent = snap.supTagsText || "";
    const searchEl = optEl("ceSubListSearch");
    if (searchEl) searchEl.value = snap.searchValue || "";
    const filterMainBtn = optEl("ceSubListFilterMainBtn");
    if (filterMainBtn) filterMainBtn.disabled = Boolean(snap.filterMainDisabled);
    renderCeSubListRows();
    modal.classList.add("active");
    const wrapEl = modal.querySelector(".ce-sublist-table-wrap");
    if (wrapEl) wrapEl.scrollTop = Number(snap.scrollTop || 0);
  }
  function pushAndOpenCompanyEmpFromSubList(emp) {
    if (!emp) return;
    if (ceSubListActiveEmp) {
      ceModalBackStack.push({ type: "subList", snapshot: captureCeSubListSnapshot() });
    }
    const subModal = optEl("ceSubListModal");
    if (subModal) subModal.classList.remove("active");
    openCompanyEmpModal(emp, { preserveBackStack: true });
  }
  function pushAndOpenCompanyEmpFromCertList(emp, certInfo) {
    if (!emp) return;
    ceModalBackStack.push({ type: "certList", emp, certInfo: certInfo || null });
    const certModal = optEl("ceCertListModal");
    if (certModal) certModal.classList.remove("active");
    openCompanyEmpModal(emp, { preserveBackStack: true });
  }
  function goBackCompanyEmpModal() {
    if (ceModalBackStack.length === 0) return;
    const prev = ceModalBackStack.pop();
    closeCompanyEmpModal({ preserveBackStack: true });
    if (!prev) return;
    if (prev.type === "subList" && prev.snapshot) {
      restoreCeSubListSnapshot(prev.snapshot);
    } else if (prev.type === "certList" && prev.emp) {
      openCeCertListModal(prev.emp, prev.certInfo || void 0);
    } else if (prev.type === "empDetail" && prev.emp) {
      openCompanyEmpModal(prev.emp, { preserveBackStack: true });
    }
  }
  function openCompanyEmpModal(emp, opts) {
    const modal = optEl("companyEmpModal");
    if (!modal || !emp) return;
    if (!(opts && opts.preserveBackStack)) {
      ceModalBackStack = [];
    }
    companyActiveEmp = emp;
    renderCeModalBackBtn();
    const certInfo = ceResolveCertInfo(emp);
    const titleEl = optEl("ceModalTitle");
    if (titleEl) titleEl.textContent = "Employee Details - " + (emp.en || "-");
    const recertBadge = optEl("ceModalRecertBadge");
    if (recertBadge) recertBadge.style.display = certInfo.inRecertify ? "inline-flex" : "none";
    const avatarWrap = optEl("ceModalAvatarWrap");
    if (avatarWrap) {
      avatarWrap.innerHTML = "";
      const initials = ceGetInitials(emp.name, emp.en);
      const safePic = sanitizeImageUrl(emp.picture || "", "");
      const makeFallback = () => {
        const fb = document.createElement("div");
        fb.className = "ce-modal-photo-fallback";
        const spanInit = document.createElement("span");
        spanInit.textContent = initials;
        const small = document.createElement("small");
        small.textContent = "ไม่มีรูปภาพ";
        fb.appendChild(spanInit);
        fb.appendChild(small);
        return fb;
      };
      if (safePic) {
        const photoBtn = document.createElement("button");
        photoBtn.type = "button";
        photoBtn.className = "ce-modal-photo-btn";
        photoBtn.title = "คลิกเพื่อดูรูปใหญ่";
        const img = document.createElement("img");
        img.className = "ce-modal-photo";
        img.src = safePic;
        img.alt = emp.name || emp.en || "";
        img.referrerPolicy = "no-referrer";
        const hint = document.createElement("span");
        hint.className = "ce-modal-zoom-hint";
        hint.textContent = "🔍 คลิกดูรูปใหญ่";
        img.addEventListener("error", () => {
          if (photoBtn.parentNode) {
            photoBtn.parentNode.replaceChild(makeFallback(), photoBtn);
          }
        }, { once: true });
        photoBtn.addEventListener("click", () => {
          const details = "E/N: " + (emp.en || "-") + (emp.dept ? " | Dept: " + emp.dept : "");
          openPhotoModal(safePic, emp.name || emp.en || "Employee", details);
        });
        photoBtn.appendChild(img);
        photoBtn.appendChild(hint);
        avatarWrap.appendChild(photoBtn);
      } else {
        avatarWrap.appendChild(makeFallback());
      }
    }
    const enEl = optEl("ceModalEn");
    if (enEl) {
      enEl.textContent = emp.en || "-";
      enEl.style.fontWeight = "800";
      enEl.style.color = "#3730a3";
    }
    if (optEl("ceModalName")) optEl("ceModalName").textContent = emp.name || "-";
    if (optEl("ceModalThai")) optEl("ceModalThai").textContent = emp.thaiName || "-";
    if (optEl("ceModalGroup")) optEl("ceModalGroup").textContent = emp.group || "-";
    if (optEl("ceModalPosition")) optEl("ceModalPosition").textContent = emp.position || "N/A";
    if (optEl("ceModalSupervisor")) optEl("ceModalSupervisor").textContent = emp.supervisor || "-";
    const modalSubRow = optEl("ceModalSubRow");
    const modalSubCell = optEl("ceModalSubCell");
    const modalSubCount = Number(emp.subordinateCount || 0);
    if (modalSubRow && modalSubCell) {
      if (modalSubCount > 0) {
        modalSubRow.style.display = "table-row";
        modalSubCell.innerHTML = "";
        const sBtn = document.createElement("button");
        sBtn.type = "button";
        sBtn.className = "ce-modal-sub-btn";
        const modalSubCert = Number(emp.subordinateCertCount || 0);
        const extraCert = modalSubCert > 0 ? ` (CS 2.0: ${ceFormatNumber(modalSubCert)} คน)` : "";
        sBtn.innerHTML = ceCreateUsersIconSvg(14) + `<span>${ceFormatNumber(modalSubCount)} คน${extraCert} • คลิกดูรายชื่อ</span>`;
        sBtn.addEventListener("click", () => {
          void openCeSubListModal(emp);
        });
        modalSubCell.appendChild(sBtn);
      } else {
        modalSubRow.style.display = "none";
        modalSubCell.textContent = "-";
      }
    }
    if (optEl("ceModalDoh")) optEl("ceModalDoh").textContent = emp.doh || "-";
    if (optEl("ceModalTenure")) optEl("ceModalTenure").textContent = emp.workingDetail || emp.workingText || "-";
    const ageEl = optEl("ceModalAge");
    if (ageEl) {
      if (emp.ageDetail) {
        ageEl.innerHTML = `<span class="ce-age-pill">🎂 ${escapeHtml(emp.ageDetail)}</span>`;
      } else {
        ageEl.textContent = "-";
      }
    }
    const deptEl = optEl("ceModalDept");
    if (deptEl) {
      if (emp.dept) {
        deptEl.innerHTML = `<span class="company-dept-badge">${escapeHtml(emp.dept)}</span>`;
      } else {
        deptEl.textContent = "-";
      }
    }
    const certEl = optEl("ceModalCertify");
    const expEl = optEl("ceModalExpireDate");
    const daysEl = optEl("ceModalDaysLeft");
    if (certEl) {
      if (certInfo.certRecords.length > 1) {
        certEl.innerHTML = `<div class="ce-cert-stack">${certInfo.certRecords.map((r) => `<span class="company-certify-badge ${escapeHtml(getRecertifyClass(r.certify))}">${escapeHtml(r.certify || "N/A")}</span>`).join("")}<button type="button" class="ce-cert-more-link" id="ceModalViewAllCertsBtn">📋 ดูทั้งหมด (${certInfo.certRecords.length})</button></div>`;
        const viewAllBtn = optEl("ceModalViewAllCertsBtn");
        if (viewAllBtn) {
          viewAllBtn.addEventListener("click", () => openCeCertListModal(emp, certInfo));
        }
      } else if (certInfo.certify) {
        certEl.innerHTML = `<span class="company-certify-badge ${escapeHtml(getRecertifyClass(certInfo.certify))}">${escapeHtml(certInfo.certify)}</span>`;
      } else {
        const curMainTitle = readCurrentSiteTitlesFromDom().mainTitle;
        certEl.innerHTML = `<span class="ce-muted-cell">ยังไม่มีข้อมูลในระบบ ${escapeHtml(curMainTitle)}</span>`;
      }
    }
    if (expEl) {
      if (certInfo.certRecords.length > 1) {
        expEl.innerHTML = `<div class="ce-cert-stack">${certInfo.certRecords.map((r) => `<span class="company-expire-text">${escapeHtml(r.expireDate || "-")}${r.certify ? `<span class="ce-cert-meta-sub">(${escapeHtml(r.certify)})</span>` : ""}</span>`).join("")}</div>`;
      } else if (certInfo.expireDate) {
        expEl.innerHTML = `<span class="company-expire-text">${escapeHtml(certInfo.expireDate)}</span>`;
      } else {
        expEl.innerHTML = '<span class="ce-muted-cell">-</span>';
      }
    }
    if (daysEl) {
      if (certInfo.certRecords.length > 1) {
        daysEl.innerHTML = `<div class="ce-cert-stack">${certInfo.certRecords.map((r) => ceBuildDaysLeftPillHtml(r.daysLeft, r.status, r.certify)).join("")}</div>`;
      } else {
        daysEl.innerHTML = ceBuildDaysLeftPillHtml(certInfo.daysLeft, certInfo.status, certInfo.certify);
      }
    }
    modal.classList.add("active");
  }
  function closeCompanyEmpModal(opts) {
    const modal = optEl("companyEmpModal");
    if (modal) modal.classList.remove("active");
    companyActiveEmp = null;
    if (!(opts && opts.preserveBackStack)) {
      ceModalBackStack = [];
      renderCeModalBackBtn();
    }
  }
  var ceCertListActiveEmp = null;
  function openCeCertListModal(emp, certInfoInput) {
    const modal = optEl("ceCertListModal");
    if (!modal || !emp) return;
    const certInfo = certInfoInput || ceResolveCertInfo(emp);
    ceCertListActiveEmp = emp;
    ceCertListActiveCertInfo = certInfo;
    const avatarWrap = optEl("ceCertListAvatarWrap");
    if (avatarWrap) {
      avatarWrap.innerHTML = "";
      const initials = ceGetInitials(emp.name, emp.en);
      const safePic = sanitizeImageUrl(emp.picture || "", "");
      if (safePic) {
        const img = document.createElement("img");
        img.className = "ce-certlist-avatar";
        img.src = safePic;
        img.alt = emp.name || emp.en || "";
        img.referrerPolicy = "no-referrer";
        ceAttachAvatarFallback(img, initials, "ce-certlist-avatar-fb");
        avatarWrap.appendChild(img);
      } else {
        const fb = document.createElement("div");
        fb.className = "ce-certlist-avatar-fb";
        fb.textContent = initials;
        avatarWrap.appendChild(fb);
      }
    }
    const countBadge = optEl("ceCertListCountBadge");
    if (countBadge) countBadge.textContent = `${certInfo.certRecords.length} รายการ`;
    const subEl = optEl("ceCertListSub");
    if (subEl) {
      subEl.textContent = `${emp.name || "-"}${emp.en ? " • E/N " + emp.en : ""}${emp.dept ? " • " + emp.dept : ""}`;
    }
    let cntActive = 0;
    let cntWarn = 0;
    let cntExpired = 0;
    certInfo.certRecords.forEach((r) => {
      if (r.status === "Expired") cntExpired++;
      else if (r.status === "Expiring Soon") cntWarn++;
      else if (r.status === "Active") cntActive++;
    });
    if (optEl("ceCertListActive")) optEl("ceCertListActive").textContent = String(cntActive);
    if (optEl("ceCertListWarn")) optEl("ceCertListWarn").textContent = String(cntWarn);
    if (optEl("ceCertListExpired")) optEl("ceCertListExpired").textContent = String(cntExpired);
    const tbody = optEl("ceCertListBody");
    if (tbody) {
      if (certInfo.certRecords.length === 0) {
        const curMainTitle = readCurrentSiteTitlesFromDom().mainTitle;
        tbody.innerHTML = `<tr><td colspan="7" style="padding:1.25rem;color:#94a3b8;">ไม่พบรายการ Certify ในระบบ ${escapeHtml(curMainTitle)}</td></tr>`;
      } else {
        tbody.innerHTML = certInfo.certRecords.map((r, idx) => {
          const st = r.status || (r.daysLeft !== null && r.daysLeft !== void 0 ? getStatus(r.daysLeft) : "");
          const stClass = st === "Expired" ? "expired" : st === "Expiring Soon" ? "expiring" : "active";
          const statusHtml = st ? `<span class="status-badge status-${stClass}">${escapeHtml(st)}</span>` : '<span class="ce-muted-cell">-</span>';
          const certHtml = r.certify
            ? `<span class="company-certify-badge ${escapeHtml(getRecertifyClass(r.certify))}">${escapeHtml(r.certify)}</span>`
            : '<span class="ce-muted-cell">-</span>';
          return `<tr>
            <td>${idx + 1}</td>
            <td>${certHtml}</td>
            <td>${escapeHtml(r.site || "-")}</td>
            <td>${escapeHtml(r.line || "-")}</td>
            <td><span class="company-expire-text">${escapeHtml(r.expireDate || "-")}</span></td>
            <td>${ceBuildDaysLeftPillHtml(r.daysLeft, st, r.certify)}</td>
            <td>${statusHtml}</td>
          </tr>`;
        }).join("");
      }
    }
    modal.classList.add("active");
  }
  function closeCeCertListModal() {
    const modal = optEl("ceCertListModal");
    if (modal) modal.classList.remove("active");
    ceCertListActiveEmp = null;
    ceCertListActiveCertInfo = null;
  }
  var ceSubListActiveEmp = null;
  var ceSubListRows = [];
  var ceSubListHistory = [];
  var ceSubListFetchSeq = 0;
  function renderCeSubListNav() {
    const backBtn = optEl("ceSubListBackBtn");
    const crumbEl = optEl("ceSubListBreadcrumb");
    const hasHistory = ceSubListHistory.length > 0;
    if (backBtn) {
      backBtn.style.display = hasHistory ? "inline-flex" : "none";
      if (hasHistory) {
        const prev = ceSubListHistory[ceSubListHistory.length - 1];
        backBtn.title = `ย้อนกลับไปดูรายชื่อลูกน้องของ ${prev && prev.name ? prev.name : "-"}`;
      }
    }
    if (crumbEl) {
      crumbEl.innerHTML = "";
      if (!hasHistory || !ceSubListActiveEmp) {
        crumbEl.style.display = "none";
        return;
      }
      crumbEl.style.display = "flex";
      ceSubListHistory.forEach((ancestor, idx) => {
        const btn = document.createElement("button");
        btn.type = "button";
        btn.className = "ce-sublist-crumb";
        btn.textContent = (ancestor && (ancestor.name || ancestor.en)) || "-";
        btn.title = `กลับไปดูรายชื่อลูกน้องของ ${btn.textContent}`;
        btn.addEventListener("click", () => {
          const target = ceSubListHistory[idx];
          ceSubListHistory = ceSubListHistory.slice(0, idx);
          if (target) void openCeSubListModal(target, { fromHistory: true });
        });
        crumbEl.appendChild(btn);
        const sep = document.createElement("span");
        sep.className = "ce-sublist-crumb-sep";
        sep.textContent = "›";
        crumbEl.appendChild(sep);
      });
      const cur = document.createElement("span");
      cur.className = "ce-sublist-crumb is-current";
      cur.textContent = ceSubListActiveEmp.name || ceSubListActiveEmp.en || "-";
      crumbEl.appendChild(cur);
    }
  }
  function goBackCeSubListModal() {
    if (ceSubListHistory.length === 0) return;
    const prev = ceSubListHistory.pop();
    if (prev) void openCeSubListModal(prev, { fromHistory: true });
  }
  function ceCreateUsersIconSvg(size) {
    const s = size || 12;
    return `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>`;
  }
  function renderCeSubListRows() {
    const tbody = optEl("ceSubListBody");
    if (!tbody) return;
    const searchEl = optEl("ceSubListSearch");
    const q = searchEl ? searchEl.value.trim().toLowerCase() : "";
    const filtered = !q ? ceSubListRows : ceSubListRows.filter((emp) => {
      const certInfo = ceResolveCertInfo(emp);
      const hay = [
        emp.en || "",
        emp.name || "",
        emp.thaiName || "",
        emp.group || "",
        emp.position || "",
        emp.dept || "",
        emp.supervisor || "",
        certInfo.certify || "",
        ...(Array.isArray(certInfo.certRecords) ? certInfo.certRecords.map((r) => r.certify || "") : [])
      ].join(" ").toLowerCase();
      return hay.indexOf(q) >= 0;
    });
    tbody.innerHTML = "";
    if (filtered.length === 0) {
      tbody.innerHTML = `<tr><td colspan="11" style="padding:1.6rem;color:#64748b;font-weight:600;">${q ? "ไม่พบรายชื่อลูกน้องที่ตรงกับคำค้นหา" : "ไม่พบรายชื่อลูกน้องกำกับดูแล"}</td></tr>`;
      return;
    }
    filtered.forEach((emp, idx) => {
      const certInfo = ceResolveCertInfo(emp);
      const tr = document.createElement("tr");
      if (certInfo.inRecertify) tr.className = "is-recertified";
      const tdNo = document.createElement("td");
      tdNo.textContent = String(idx + 1);
      tr.appendChild(tdNo);
      const tdPic = document.createElement("td");
      const picBtn = document.createElement("button");
      picBtn.type = "button";
      picBtn.className = "company-avatar-btn";
      const initials = ceGetInitials(emp.name, emp.en);
      const safePic = sanitizeImageUrl(emp.picture || "", "");
      if (safePic) {
        const img = document.createElement("img");
        img.className = "company-avatar";
        img.src = safePic;
        img.alt = emp.name || emp.en || "";
        img.loading = "lazy";
        img.referrerPolicy = "no-referrer";
        ceAttachAvatarFallback(img, initials, "company-avatar-fallback");
        picBtn.appendChild(img);
      } else {
        const fb = document.createElement("div");
        fb.className = "company-avatar-fallback";
        fb.textContent = initials;
        picBtn.appendChild(fb);
      }
      picBtn.addEventListener("click", () => {
        pushAndOpenCompanyEmpFromSubList(emp);
      });
      tdPic.appendChild(picBtn);
      tr.appendChild(tdPic);
      const tdEn = document.createElement("td");
      const enBtn = document.createElement("button");
      enBtn.type = "button";
      enBtn.className = "company-en-btn";
      enBtn.textContent = emp.en || "-";
      enBtn.addEventListener("click", () => {
        pushAndOpenCompanyEmpFromSubList(emp);
      });
      tdEn.appendChild(enBtn);
      tr.appendChild(tdEn);
      const tdName = document.createElement("td");
      tdName.className = "name-cell";
      const nameRow = document.createElement("div");
      nameRow.className = "company-eng-name";
      const nameSpan = document.createElement("span");
      nameSpan.textContent = emp.name || "-";
      nameRow.appendChild(nameSpan);
      const childSubCount = Number(emp.subordinateCount || 0);
      if (childSubCount > 0) {
        const subBtn = document.createElement("button");
        subBtn.type = "button";
        subBtn.className = "ce-sub-chip";
        const childSubCert = Number(emp.subordinateCertCount || 0);
        subBtn.title = `มีลูกน้องกำกับดูแล ${ceFormatNumber(childSubCount)} คน` + (childSubCert > 0 ? ` (มีในระบบ CS 2.0: ${ceFormatNumber(childSubCert)} คน)` : "") + " — คลิกเพื่อดูรายชื่อ";
        subBtn.innerHTML = ceCreateUsersIconSvg(12) + `<span>${ceFormatNumber(childSubCount)}</span>`;
        subBtn.addEventListener("click", (ev) => {
          ev.stopPropagation();
          void openCeSubListModal(emp, { pushHistory: true });
        });
        nameRow.appendChild(subBtn);
      }
      if (certInfo.inRecertify) {
        const chip = document.createElement("span");
        chip.className = "company-recert-chip";
        chip.textContent = "✓ Recertify";
        nameRow.appendChild(chip);
      }
      tdName.appendChild(nameRow);
      if (emp.thaiName) {
        const thaiDiv = document.createElement("div");
        thaiDiv.className = "company-thai-name";
        thaiDiv.textContent = emp.thaiName;
        tdName.appendChild(thaiDiv);
      }
      tr.appendChild(tdName);
      const tdGroup = document.createElement("td");
      tdGroup.textContent = emp.group || "-";
      tr.appendChild(tdGroup);
      const tdPos = document.createElement("td");
      tdPos.textContent = emp.position || "N/A";
      tr.appendChild(tdPos);
      const tdDept = document.createElement("td");
      if (emp.dept) {
        const badge = document.createElement("span");
        badge.className = "company-dept-badge";
        badge.textContent = emp.dept;
        tdDept.appendChild(badge);
      } else {
        tdDept.textContent = "-";
      }
      tr.appendChild(tdDept);
      const tdWork = document.createElement("td");
      const pill = document.createElement("span");
      pill.className = "company-tenure-pill " + ceTenureClass(emp.workingYears);
      pill.textContent = emp.workingText || "-";
      if (emp.workingDetail) pill.title = emp.workingDetail;
      tdWork.appendChild(pill);
      tr.appendChild(tdWork);
      const tdCert = document.createElement("td");
      if (certInfo.certify) {
        const cBadge = document.createElement("span");
        cBadge.className = "company-certify-badge " + getRecertifyClass(certInfo.certify);
        cBadge.textContent = certInfo.certify;
        tdCert.appendChild(cBadge);
        if (certInfo.certCount > 1) {
          const extra = document.createElement("button");
          extra.type = "button";
          extra.className = "company-cert-extra";
          extra.textContent = `+${certInfo.certCount - 1}`;
          extra.title = `คลิกดูรายการ Certify ทั้งหมด (${certInfo.certCount} รายการ)`;
          extra.addEventListener("click", (ev) => {
            ev.stopPropagation();
            openCeCertListModal(emp, certInfo);
          });
          tdCert.appendChild(extra);
        }
      } else {
        tdCert.innerHTML = '<span class="ce-muted-cell">-</span>';
      }
      tr.appendChild(tdCert);
      const tdExp = document.createElement("td");
      if (certInfo.expireDate) {
        const eSpan = document.createElement("span");
        eSpan.className = "company-expire-text";
        eSpan.textContent = certInfo.expireDate;
        tdExp.appendChild(eSpan);
      } else {
        tdExp.innerHTML = '<span class="ce-muted-cell">-</span>';
      }
      tr.appendChild(tdExp);
      const tdDays = document.createElement("td");
      tdDays.innerHTML = ceBuildDaysLeftPillHtml(certInfo.daysLeft, certInfo.status, certInfo.certify);
      tr.appendChild(tdDays);
      tbody.appendChild(tr);
    });
  }
  async function openCeSubListModal(emp, opts) {
    const modal = optEl("ceSubListModal");
    if (!modal || !emp) return;
    const seq = ++ceSubListFetchSeq;
    const isPush = Boolean(opts && opts.pushHistory);
    const isFromHistory = Boolean(opts && opts.fromHistory);
    if (isPush && ceSubListActiveEmp) {
      const targetEn = String(emp.en || "").toUpperCase();
      const existIdx = targetEn ? ceSubListHistory.findIndex((h) => String(h && h.en || "").toUpperCase() === targetEn) : -1;
      if (existIdx >= 0) {
        ceSubListHistory = ceSubListHistory.slice(0, existIdx);
      } else {
        ceSubListHistory.push(ceSubListActiveEmp);
      }
    } else if (!isFromHistory) {
      ceSubListHistory = [];
    }
    ceSubListActiveEmp = emp;
    ceSubListRows = [];
    renderCeSubListNav();
    const wrapEl = modal.querySelector(".ce-sublist-table-wrap");
    if (wrapEl) wrapEl.scrollTop = 0;
    const supLabels = Array.isArray(emp.subordinateSupLabels) ? emp.subordinateSupLabels.filter(Boolean) : [];
    renderCeSubListHeader(emp);
    const initTotal = Number(emp.subordinateCount || 0);
    const initCert = Number(emp.subordinateCertCount || 0);
    if (optEl("ceSubListCountBadge")) optEl("ceSubListCountBadge").textContent = `${ceFormatNumber(initTotal)} คน`;
    if (optEl("ceSubListTotal")) optEl("ceSubListTotal").textContent = ceFormatNumber(initTotal);
    if (optEl("ceSubListCert")) optEl("ceSubListCert").textContent = ceFormatNumber(initCert);
    if (optEl("ceSubListAlert")) optEl("ceSubListAlert").textContent = "-";
    const supTagsEl = optEl("ceSubListSupTags");
    if (supTagsEl) {
      supTagsEl.textContent = supLabels.length > 0 ? `Supervisor Key: ${supLabels.join(", ")}` : "";
    }
    const searchEl = optEl("ceSubListSearch");
    if (searchEl) searchEl.value = "";
    const filterMainBtn = optEl("ceSubListFilterMainBtn");
    if (filterMainBtn) filterMainBtn.disabled = supLabels.length === 0;
    const tbody = optEl("ceSubListBody");
    if (tbody) {
      tbody.innerHTML = '<tr><td colspan="11" style="padding:1.8rem;color:#64748b;font-weight:600;">กำลังโหลดรายชื่อลูกน้องกำกับดูแล...</td></tr>';
    }
    modal.classList.add("active");
    if (supLabels.length === 0) {
      if (tbody) tbody.innerHTML = '<tr><td colspan="11" style="padding:1.6rem;color:#64748b;">ไม่พบข้อมูล Supervisor Key สำหรับพนักงานคนนี้</td></tr>';
      return;
    }
    const params = new URLSearchParams();
    supLabels.forEach((sl) => params.append("sup_label[]", sl));
    try {
      const mapped = mapPhp4Request(`/api/company-employees/subordinates?${params.toString()}`, { method: "GET" });
      const headers = new Headers();
      if (authToken) {
        headers.set("Authorization", `Bearer ${authToken}`);
        headers.set("X-Auth-Token", authToken);
      }
      const res = await fetch(mapped.url, { method: "GET", headers });
      if (seq !== ceSubListFetchSeq) return;
      const text = await res.text();
      let data = {};
      if (text) {
        try {
          data = JSON.parse(text);
        } catch (e) {
          data = { error: "เซิร์ฟเวอร์ตอบกลับไม่ใช่ JSON" };
        }
      }
      if (res.status === 401 && authToken) {
        handleForceLogout();
        return;
      }
      if (!res.ok) {
        const msg = data.error || "ไม่สามารถดึงรายชื่อลูกน้องกำกับดูแลได้";
        if (tbody) {
          tbody.innerHTML = `<tr><td colspan="11" style="padding:1.6rem;color:#dc2626;font-weight:600;">${escapeHtml(msg)}</td></tr>`;
        }
        return;
      }
      ceSubListRows = Array.isArray(data.employees) ? data.employees : [];
      const total = Number(data.totalRows || ceSubListRows.length);
      const certCnt = Number(data.certCount || 0);
      const alertCnt = Number(data.alertCount || 0);
      if (optEl("ceSubListCountBadge")) optEl("ceSubListCountBadge").textContent = `${ceFormatNumber(total)} คน`;
      if (optEl("ceSubListTotal")) optEl("ceSubListTotal").textContent = ceFormatNumber(total);
      if (optEl("ceSubListCert")) optEl("ceSubListCert").textContent = ceFormatNumber(certCnt);
      if (optEl("ceSubListAlert")) optEl("ceSubListAlert").textContent = ceFormatNumber(alertCnt);
      renderCeSubListRows();
    } catch (err) {
      if (seq !== ceSubListFetchSeq) return;
      if (tbody) {
        tbody.innerHTML = '<tr><td colspan="11" style="padding:1.6rem;color:#dc2626;font-weight:600;">เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์</td></tr>';
      }
    }
  }
  function closeCeSubListModal() {
    const modal = optEl("ceSubListModal");
    if (modal) modal.classList.remove("active");
    ceSubListActiveEmp = null;
    ceSubListRows = [];
    ceSubListHistory = [];
    renderCeSubListNav();
  }
  function ceFilterMainBySupervisor(supLabels) {
    if (!Array.isArray(supLabels) || supLabels.length === 0) return;
    closeCeSubListModal();
    closeCompanyEmpModal();
    const searchInput = optEl("companySearchInput");
    if (searchInput) searchInput.value = "";
    companySelectedDepts = [];
    companySelectedPositions = [];
    companySelectedCertifies = [];
    supLabels.forEach((sl) => {
      if (sl && !ceHasSelectedValue(companySupervisors, sl)) {
        companySupervisors.push(sl);
      }
    });
    companySupervisors.sort();
    companySelectedSups = supLabels.slice();
    const onlyRecertCb = optEl("companyOnlyRecertify");
    if (onlyRecertCb) onlyRecertCb.checked = false;
    ceSyncRecertToggleVisual();
    companySortKey = "";
    companySortDir = "asc";
    ceCloseMultiDropdowns("");
    ceRenderSupMulti();
    ceRenderDeptMulti();
    ceRenderPositionMulti();
    ceRenderCertifyMulti();
    ceSyncClearButtons();
    void fetchCompanyEmployees(1);
    const tblEl = optEl("companyEmployeesBody");
    if (tblEl && typeof tblEl.scrollIntoView === "function") {
      tblEl.scrollIntoView({ behavior: "smooth", block: "start" });
    }
  }
  function copyTextSafe(text) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(() => {
        showNotification(`คัดลอก E/N ${text} แล้ว`, "success");
      }).catch(() => {
        fallbackCopy(text);
      });
    } else {
      fallbackCopy(text);
    }
  }
  function fallbackCopy(text) {
    const ta = document.createElement("textarea");
    ta.value = text;
    ta.style.position = "fixed";
    ta.style.opacity = "0";
    document.body.appendChild(ta);
    ta.select();
    try {
      document.execCommand("copy");
      showNotification(`คัดลอก E/N ${text} แล้ว`, "success");
    } catch (e) {
      showNotification("ไม่สามารถคัดลอกได้", "error");
    }
    document.body.removeChild(ta);
  }
  function initCompanyEmployeesUI() {
    const form = optEl("companyFilterForm");
    if (!form) return;
    const searchInput = optEl("companySearchInput");
    const searchClear = optEl("companySearchClear");
    const supMulti = optEl("companySupMulti");
    const supTrigger = optEl("companySupTrigger");
    const supClear = optEl("companySupClear");
    const supSearch = optEl("companySupSearch");
    const supSelectAll = optEl("companySupSelectAll");
    const supClearAll = optEl("companySupClearAll");
    const deptMulti = optEl("companyDeptMulti");
    const deptTrigger = optEl("companyDeptTrigger");
    const deptClear = optEl("companyDeptClear");
    const deptSearch = optEl("companyDeptSearch");
    const deptSelectAll = optEl("companyDeptSelectAll");
    const deptClearAll = optEl("companyDeptClearAll");
    const posMulti = optEl("companyPositionMulti");
    const posTrigger = optEl("companyPositionTrigger");
    const posClear = optEl("companyPositionClear");
    const posSearch = optEl("companyPositionSearch");
    const posSelectAll = optEl("companyPositionSelectAll");
    const posClearAll = optEl("companyPositionClearAll");
    const certMulti = optEl("companyCertifyMulti");
    const certTrigger = optEl("companyCertifyTrigger");
    const certClear = optEl("companyCertifyClear");
    const certSearch = optEl("companyCertifySearch");
    const certSelectAll = optEl("companyCertifySelectAll");
    const certClearAll = optEl("companyCertifyClearAll");
    const onlyRecertCb = optEl("companyOnlyRecertify");
    const resetBtn = optEl("companyResetBtn");
    const exportBtn = optEl("companyExportCsvBtn");
    const printBtn = optEl("companyPrintBtn");
    const copyBtn = optEl("ceModalCopyBtn");
    const addRecertBtn = optEl("ceModalAddRecertBtn");
    const recertBtn = optEl("ceModalRecertBtn");
    function bindMultiToggle(wrapEl, triggerEl, searchEl, id) {
      if (!wrapEl || !triggerEl) return;
      const toggleOpen = () => {
        const willOpen = !wrapEl.classList.contains("open");
        ceCloseMultiDropdowns(willOpen ? id : "");
        wrapEl.classList.toggle("open", willOpen);
        triggerEl.setAttribute("aria-expanded", willOpen ? "true" : "false");
        if (willOpen && searchEl) {
          window.setTimeout(() => searchEl.focus(), 30);
        }
      };
      triggerEl.addEventListener("click", (e) => {
        if (e.target.closest(".ce-multi-clear") || e.target.closest(".ce-multi-chip-x")) return;
        toggleOpen();
      });
      triggerEl.addEventListener("keydown", (e) => {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          toggleOpen();
        } else if (e.key === "Escape") {
          ceCloseMultiDropdowns("");
        }
      });
    }
    bindMultiToggle(supMulti, supTrigger, supSearch, "companySupMulti");
    bindMultiToggle(deptMulti, deptTrigger, deptSearch, "companyDeptMulti");
    bindMultiToggle(posMulti, posTrigger, posSearch, "companyPositionMulti");
    bindMultiToggle(certMulti, certTrigger, certSearch, "companyCertifyMulti");
    if (supSearch) {
      supSearch.addEventListener("input", () => ceRenderSupMulti());
      supSearch.addEventListener("keydown", (e) => {
        if (e.key === "Escape") ceCloseMultiDropdowns("");
      });
    }
    if (deptSearch) {
      deptSearch.addEventListener("input", () => ceRenderDeptMulti());
      deptSearch.addEventListener("keydown", (e) => {
        if (e.key === "Escape") ceCloseMultiDropdowns("");
      });
    }
    if (posSearch) {
      posSearch.addEventListener("input", () => ceRenderPositionMulti());
      posSearch.addEventListener("keydown", (e) => {
        if (e.key === "Escape") ceCloseMultiDropdowns("");
      });
    }
    if (certSearch) {
      certSearch.addEventListener("input", () => ceRenderCertifyMulti());
      certSearch.addEventListener("keydown", (e) => {
        if (e.key === "Escape") ceCloseMultiDropdowns("");
      });
    }
    if (supClear) {
      supClear.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        companySelectedSups = [];
        ceRenderSupMulti();
        ceScheduleMultiFetch(true);
      });
    }
    if (deptClear) {
      deptClear.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        companySelectedDepts = [];
        ceRenderDeptMulti();
        ceScheduleMultiFetch(true);
      });
    }
    if (posClear) {
      posClear.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        companySelectedPositions = [];
        ceRenderPositionMulti();
        ceScheduleMultiFetch(true);
      });
    }
    if (certClear) {
      certClear.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        companySelectedCertifies = [];
        ceRenderCertifyMulti();
        ceScheduleMultiFetch(true);
      });
    }
    if (supSelectAll) {
      supSelectAll.addEventListener("click", () => {
        const q = supSearch ? supSearch.value.trim().toLowerCase() : "";
        const visible = companySupervisors.filter((s) => !q || s.toLowerCase().indexOf(q) >= 0);
        visible.forEach((s) => {
          if (!ceHasSelectedValue(companySelectedSups, s)) companySelectedSups.push(s);
        });
        ceRenderSupMulti();
        ceScheduleMultiFetch(true);
      });
    }
    if (supClearAll) {
      supClearAll.addEventListener("click", () => {
        companySelectedSups = [];
        ceRenderSupMulti();
        ceScheduleMultiFetch(true);
      });
    }
    if (deptSelectAll) {
      deptSelectAll.addEventListener("click", () => {
        const q = deptSearch ? deptSearch.value.trim().toLowerCase() : "";
        const visible = companyDepartments.filter((d) => !q || d.toLowerCase().indexOf(q) >= 0);
        visible.forEach((d) => {
          if (!ceHasSelectedValue(companySelectedDepts, d)) companySelectedDepts.push(d);
        });
        ceRenderDeptMulti();
        ceScheduleMultiFetch(true);
      });
    }
    if (deptClearAll) {
      deptClearAll.addEventListener("click", () => {
        companySelectedDepts = [];
        ceRenderDeptMulti();
        ceScheduleMultiFetch(true);
      });
    }
    if (posSelectAll) {
      posSelectAll.addEventListener("click", () => {
        const q = posSearch ? posSearch.value.trim().toLowerCase() : "";
        const visible = companyPositions.filter((p) => !q || p.toLowerCase().indexOf(q) >= 0);
        visible.forEach((p) => {
          if (!ceHasSelectedValue(companySelectedPositions, p)) companySelectedPositions.push(p);
        });
        ceRenderPositionMulti();
        ceScheduleMultiFetch(true);
      });
    }
    if (posClearAll) {
      posClearAll.addEventListener("click", () => {
        companySelectedPositions = [];
        ceRenderPositionMulti();
        ceScheduleMultiFetch(true);
      });
    }
    if (certSelectAll) {
      certSelectAll.addEventListener("click", () => {
        const q = certSearch ? certSearch.value.trim().toLowerCase() : "";
        const visible = companyCertifyTypes.filter((c) => !q || c.toLowerCase().indexOf(q) >= 0);
        visible.forEach((c) => {
          if (!ceHasSelectedValue(companySelectedCertifies, c)) companySelectedCertifies.push(c);
        });
        ceRenderCertifyMulti();
        ceScheduleMultiFetch(true);
      });
    }
    if (certClearAll) {
      certClearAll.addEventListener("click", () => {
        companySelectedCertifies = [];
        ceRenderCertifyMulti();
        ceScheduleMultiFetch(true);
      });
    }
    if (onlyRecertCb) {
      onlyRecertCb.addEventListener("change", () => {
        if (onlyRecertCb.checked && ceHasSelectedValue(companySelectedCertifies, "__NONE__")) {
          companySelectedCertifies = companySelectedCertifies.filter((c) => c !== "__NONE__");
          ceRenderCertifyMulti();
        }
        ceSyncRecertToggleVisual();
        void fetchCompanyEmployees(1);
      });
    }
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      ceCloseMultiDropdowns("");
      void fetchCompanyEmployees(1);
    });
    if (searchInput) {
      searchInput.addEventListener("input", () => {
        ceSyncClearButtons();
        if (companySearchTimer) window.clearTimeout(companySearchTimer);
        companySearchTimer = window.setTimeout(() => {
          void fetchCompanyEmployees(1);
        }, 400);
      });
    }
    if (searchClear && searchInput) {
      searchClear.addEventListener("click", () => {
        searchInput.value = "";
        ceSyncClearButtons();
        void fetchCompanyEmployees(1);
      });
    }
    document.addEventListener("click", (e) => {
      const multiPairs = [
        [supMulti, supTrigger],
        [deptMulti, deptTrigger],
        [posMulti, posTrigger],
        [certMulti, certTrigger]
      ];
      multiPairs.forEach(([wrapEl, trigEl]) => {
        if (wrapEl && !wrapEl.contains(e.target) && wrapEl.classList.contains("open")) {
          wrapEl.classList.remove("open");
          if (trigEl) trigEl.setAttribute("aria-expanded", "false");
        }
      });
    });
    if (resetBtn) {
      resetBtn.addEventListener("click", () => {
        if (searchInput) searchInput.value = "";
        companySelectedSups = [];
        companySelectedDepts = [];
        companySelectedPositions = [];
        companySelectedCertifies = [];
        if (supSearch) supSearch.value = "";
        if (deptSearch) deptSearch.value = "";
        if (posSearch) posSearch.value = "";
        if (certSearch) certSearch.value = "";
        ceCloseMultiDropdowns("");
        ceRenderSupMulti();
        ceRenderDeptMulti();
        ceRenderPositionMulti();
        ceRenderCertifyMulti();
        if (onlyRecertCb) onlyRecertCb.checked = false;
        ceSyncRecertToggleVisual();
        companySortKey = "";
        companySortDir = "asc";
        ceSyncClearButtons();
        void fetchCompanyEmployees(1);
      });
    }
    if (exportBtn) {
      exportBtn.addEventListener("click", () => {
        void downloadCompanyCsv();
      });
    }
    if (printBtn) {
      printBtn.addEventListener("click", () => window.print());
    }
    const resignedBtnEl = optEl("companyResignedBtn");
    if (resignedBtnEl) {
      resignedBtnEl.addEventListener("click", () => void openCompanyResignedModal(false));
    }
    const resignedCloseBtn = optEl("companyResignedCloseBtn");
    if (resignedCloseBtn) resignedCloseBtn.addEventListener("click", closeCompanyResignedModal);
    const resignedDoneBtn = optEl("companyResignedDoneBtn");
    if (resignedDoneBtn) resignedDoneBtn.addEventListener("click", closeCompanyResignedModal);
    const resignedModalEl = optEl("companyResignedModal");
    if (resignedModalEl) {
      resignedModalEl.addEventListener("click", (e) => {
        if (e.target === resignedModalEl) closeCompanyResignedModal();
      });
    }
    const resignedSearchEl = optEl("companyResignedSearchInput");
    if (resignedSearchEl) {
      resignedSearchEl.addEventListener("input", () => {
        companyResignedSearch = resignedSearchEl.value;
        renderCompanyResignedTable();
      });
    }
    document.querySelectorAll("[data-resigned-filter]").forEach((btn) => {
      btn.addEventListener("click", () => {
        companyResignedFilter = btn.getAttribute("data-resigned-filter") || "all";
        document.querySelectorAll("[data-resigned-filter]").forEach((b) => {
          b.classList.toggle("active", (b.getAttribute("data-resigned-filter") || "all") === companyResignedFilter);
        });
        renderCompanyResignedTable();
      });
    });
    const resignedRefreshBtn = optEl("companyResignedRefreshBtn");
    if (resignedRefreshBtn) {
      resignedRefreshBtn.addEventListener("click", () => void openCompanyResignedModal(true));
    }
    const resignedSelAllCb = optEl("companyResignedSelectAll");
    if (resignedSelAllCb) {
      resignedSelAllCb.addEventListener("change", () => {
        if (resignedSelAllCb.checked) {
          companyResignedFilteredIds.forEach((id) => companyResignedSelectedIds.add(id));
        } else {
          companyResignedFilteredIds.forEach((id) => companyResignedSelectedIds.delete(id));
        }
        renderCompanyResignedTable();
      });
    }
    const resignedDelSelBtn = optEl("companyResignedDeleteSelBtn");
    if (resignedDelSelBtn) {
      resignedDelSelBtn.addEventListener("click", () => {
        const ids = Array.from(companyResignedSelectedIds);
        if (ids.length === 0) return;
        void deleteCompanyResigned({ ids }, `ต้องการลบประวัติพนักงานออกที่เลือกไว้ ${ids.length} รายการหรือไม่?`);
      });
    }
    const resignedClearAllBtn = optEl("companyResignedClearAllBtn");
    if (resignedClearAllBtn) {
      resignedClearAllBtn.addEventListener("click", () => {
        if (companyResignedHistory.length === 0) return;
        void deleteCompanyResigned({ mode: "all" }, `ต้องการล้างประวัติพนักงานออกทั้งหมด (${companyResignedHistory.length} รายการ) หรือไม่?`);
      });
    }
    document.querySelectorAll("#company th[data-ce-sort]").forEach((th) => {
      th.addEventListener("click", () => {
        const key = th.getAttribute("data-ce-sort") || "";
        if (!key) return;
        if (companySortKey === key) {
          companySortDir = companySortDir === "asc" ? "desc" : "asc";
        } else {
          companySortKey = key;
          companySortDir = "asc";
        }
        renderCompanyEmployeesTable();
      });
    });
    if (copyBtn) {
      copyBtn.addEventListener("click", () => {
        if (companyActiveEmp && companyActiveEmp.en) copyTextSafe(companyActiveEmp.en);
      });
    }
    if (addRecertBtn) {
      addRecertBtn.addEventListener("click", () => {
        if (!companyActiveEmp || !companyActiveEmp.en) return;
        const empSnap = companyActiveEmp;
        if (!checkPermissionAndShow("add_employee")) return;
        closeCompanyEmpModal();
        switchPage("employees");
        openAddEmployeeModal();
        el("empEN").value = empSnap.en;
        checkExistingEmployee(empSnap.en);
        lastCompanyLookupData = empSnap;
        applyCompanyEmployeeToAddForm(empSnap, true);
      });
    }
    if (recertBtn) {
      recertBtn.addEventListener("click", () => {
        if (!companyActiveEmp || !companyActiveEmp.en) return;
        const targetEn = companyActiveEmp.en;
        closeCompanyEmpModal();
        switchPage("employees");
        const empSearch = optEl("searchInput");
        if (empSearch) {
          empSearch.value = targetEn;
          searchEmployees();
        }
      });
    }
    const ceModalBackBtn = optEl("ceModalBackBtn");
    if (ceModalBackBtn) {
      ceModalBackBtn.addEventListener("click", () => {
        goBackCompanyEmpModal();
      });
    }
    const ceCertListModalEl = optEl("ceCertListModal");
    if (ceCertListModalEl) {
      ceCertListModalEl.addEventListener("click", (e) => {
        if (e.target === ceCertListModalEl) closeCeCertListModal();
      });
    }
    const ceCertListDetailBtn = optEl("ceCertListDetailBtn");
    if (ceCertListDetailBtn) {
      ceCertListDetailBtn.addEventListener("click", () => {
        const empSnap = ceCertListActiveEmp;
        const certInfoSnap = ceCertListActiveCertInfo;
        if (!empSnap) return;
        pushAndOpenCompanyEmpFromCertList(empSnap, certInfoSnap);
      });
    }
    const ceCertListRecertBtn = optEl("ceCertListRecertBtn");
    if (ceCertListRecertBtn) {
      ceCertListRecertBtn.addEventListener("click", () => {
        if (!ceCertListActiveEmp || !ceCertListActiveEmp.en) return;
        const targetEn = ceCertListActiveEmp.en;
        closeCeCertListModal();
        closeCompanyEmpModal();
        switchPage("employees");
        const empSearch = optEl("searchInput");
        if (empSearch) {
          empSearch.value = targetEn;
          searchEmployees();
        }
      });
    }
    const ceSubListBackBtn = optEl("ceSubListBackBtn");
    if (ceSubListBackBtn) {
      ceSubListBackBtn.addEventListener("click", () => {
        goBackCeSubListModal();
      });
    }
    const ceSubListModalEl = optEl("ceSubListModal");
    if (ceSubListModalEl) {
      ceSubListModalEl.addEventListener("click", (e) => {
        if (e.target === ceSubListModalEl) closeCeSubListModal();
      });
    }
    const ceSubListSearchEl = optEl("ceSubListSearch");
    if (ceSubListSearchEl) {
      ceSubListSearchEl.addEventListener("input", () => {
        renderCeSubListRows();
      });
    }
    const ceSubListDetailBtn = optEl("ceSubListDetailBtn");
    if (ceSubListDetailBtn) {
      ceSubListDetailBtn.addEventListener("click", () => {
        const empSnap = ceSubListActiveEmp;
        if (!empSnap) return;
        pushAndOpenCompanyEmpFromSubList(empSnap);
      });
    }
    const ceSubListFilterMainBtn = optEl("ceSubListFilterMainBtn");
    if (ceSubListFilterMainBtn) {
      ceSubListFilterMainBtn.addEventListener("click", () => {
        if (!ceSubListActiveEmp || !Array.isArray(ceSubListActiveEmp.subordinateSupLabels)) return;
        ceFilterMainBySupervisor(ceSubListActiveEmp.subordinateSupLabels);
      });
    }
    ceSyncClearButtons();
  }
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initRecertifyApp);
  } else {
    initRecertifyApp();
  }
})();

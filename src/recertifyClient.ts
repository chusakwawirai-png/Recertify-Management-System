type UserRole = 'admin' | 'editor' | 'viewer';

interface EmployeeRecord {
  en?: string;
  EN?: string;
  name: string;
  picture?: string;
  group: string;
  position: string;
  supervisor?: string;
  line?: string;
  Line?: string;
  site: string;
  recertify: string;
  doh?: string;
  dohEmploy?: string;
  expire: string;
  deleted?: boolean;
  hidden?: boolean;
  updatedAt?: number;
}

interface ListsData {
  groups: string[];
  positions: string[];
  lines: string[];
  sites: string[];
  recertifyTypes: string[];
  supervisors: string[];
}

interface LogChange {
  from: string;
  to: string;
}

interface LogRecord {
  type: string;
  by: string;
  payload?: {
    employee?: string;
    EN?: string;
    username?: string;
    [key: string]: unknown;
  };
  changes?: Record<string, LogChange>;
  at: number;
}

interface UserRecord {
  username?: string;
  role: UserRole;
  fullName?: string;
  profilePicture?: string;
  createdAt?: number;
  theme?: 'light' | 'dark' | '';
}

interface ApiDataResponse {
  employees: Record<string, EmployeeRecord>;
  lists: ListsData;
  logs: Record<string, LogRecord>;
  users: Record<string, UserRecord>;
  menuPermissions?: Record<string, UserRole[]>;
}

const DEFAULT_AVATAR_SM =
  'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNFNUU3RUIiLz4KPHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4PSI4IiB5PSI4Ij4KPHBhdGggZD0iTTEyIDEyQzE0LjIwOTEgMTIgMTYgMTAuMjA5MSAxNiA4QzE2IDUuNzkwODYgMTQuMjA5MSA0IDEyIDRDOS43OTA4NiA0IDggNS43OTA4NiA4IDhDOCAxMC4yMDkxIDkuNzkwODYgMTIgMTIgMTJaIiBmaWxsPSIjOUI5QkEwIi8+CjxwYXRoIGQ9Ik0xMiAxNEM5LjMzIDEzLjk5IDcuMDEgMTUuNzQgNiAxOC4yNFYyMEgxOFYxOC4yNEMxNi45OSAxNS43NCAxNC42NyAxMy45OSAxMiAxNFoiIGZpbGw9IiM5QjlCQTAiLz4KPC9zdmc+Cjwvc3ZnPgo=';

const DEFAULT_AVATAR_LG =
  'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjRjNGNEY2Ii8+Cjxzdmcgd2lkdGg9IjgwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMjQgMjQiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeD0iNjAiIHk9IjYwIj4KPHBhdGggZD0iTTEyIDEyQzE0LjIwOTEgMTIgMTYgMTAuMjA5MSAxNiA4QzE2IDUuNzkwODYgMTQuMjA5MSA0IDEyIDRDOS43OTA4NiA0IDggNS43OTA4NiA4IDhDOCAxMC4yMDkxIDkuNzkwODYgMTIgMTIgMTJaIiBmaWxsPSIjOUI5QkEwIi8+CjxwYXRoIGQ9Ik0xMiAxNEM5LjMzIDEzLjk5IDcuMDEgMTUuNzQgNiAxOC4yNFYyMEgxOFYxOC4yNEMxNi45OSAxNS43NCAxNC42NyAxMy45OSAxMiAxNFoiIGZpbGw9IiM5QjlCQTAiLz4KPC9zdmc+Cjwvc3ZnPgo=';

const DEFAULT_LISTS: ListsData = {
  groups: ['Production', 'Quality', 'Maintenance', 'Engineering', 'Safety'],
  positions: ['TECH', 'TCO'],
  lines: ['Line 1', 'Line 2', 'Line 3', 'Line 4', 'Line 5'],
  sites: ['Main Plant', 'Warehouse', 'Office'],
  recertifyTypes: ['YEAR', 'AUTO', 'SECURE'],
  supervisors: [],
};

// Session token persisted in localStorage so F5 reloads stay logged in (validated server-side via /api/auth/me)
let authToken: string | null = null;
let eventStreamAbort: AbortController | null = null;
let reconnectTimer: number | null = null;

// Global application state
let currentUser: string | null = null;
let currentUserRole: UserRole | null = null;
let employees: Record<string, EmployeeRecord> = {};
let lists: ListsData = { ...DEFAULT_LISTS };
let logs: Record<string, LogRecord> = {};
let users: Record<string, UserRecord> = {};
let editingEmployee: string | null = null;
let editingUser: string | null = null;
let existingEmployeeData: { id: string; data: EmployeeRecord } | null = null;
let siteAlertData: Record<string, EmployeeRecord[]> = {};
type SiteAlertUrgencyFilter = 'all' | 'expired' | 'critical' | 'warning';
interface SiteAlertItem {
  site: string;
  employees: EmployeeRecord[];
  expired: number;
  critical: number;
  warning: number;
  total: number;
  cardClass: string;
  countClass: string;
}
let siteAlertUrgencyFilter: SiteAlertUrgencyFilter = 'all';
let lastSiteAlertsList: SiteAlertItem[] = [];
let userLookupTimer: number | null = null;
let userLookupSeq = 0;

// Pagination state
let employeesPage = 1;
let expirePage = 1;
let logsPage = 1;
const itemsPerPage = 20;
const expireItemsPerPage = 45;

// Security helpers
function escapeHtml(value: unknown): string {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function sanitizeImageUrl(url: unknown, fallback = DEFAULT_AVATAR_SM): string {
  if (typeof url !== 'string') return fallback;
  const trimmed = url.trim();
  if (!trimmed) return fallback;
  if (trimmed.startsWith('data:image/svg+xml;base64,')) return trimmed;
  if (/^data:image\/(png|jpeg|jpg|gif|webp);base64,/i.test(trimmed)) return trimmed;
  try {
    const parsed = new URL(trimmed);
    if (parsed.protocol === 'http:' || parsed.protocol === 'https:') {
      return parsed.toString();
    }
    return fallback;
  } catch {
    return fallback;
  }
}

function el<T extends HTMLElement>(id: string): T {
  return document.getElementById(id) as T;
}

function optEl<T extends HTMLElement>(id: string): T | null {
  return document.getElementById(id) as T | null;
}

async function apiRequest<T = unknown>(url: string, options: RequestInit = {}): Promise<T> {
  const headers = new Headers(options.headers);
  if (options.body && !headers.has('Content-Type')) {
    headers.set('Content-Type', 'application/json');
  }
  if (authToken) {
    headers.set('Authorization', `Bearer ${authToken}`);
  }
  const response = await fetch(url, { ...options, headers });
  const text = await response.text();
  let data: Record<string, unknown> = {};
  if (text) {
    try {
      data = JSON.parse(text) as Record<string, unknown>;
    } catch {
      data = {};
    }
  }
  if (!response.ok) {
    if (response.status === 401 && authToken) {
      handleForceLogout();
    }
    const message = typeof data.error === 'string' ? data.error : `Request failed (${response.status})`;
    throw new Error(message);
  }
  return data as T;
}

function calculateDaysLeft(expireDate: string): number {
  if (!expireDate) return NaN;
  const now = new Date();
  const todayStart = new Date(now.getFullYear(), now.getMonth(), now.getDate());
  const str = String(expireDate).trim();
  const isoMatch = /^(\d{4})-(\d{2})-(\d{2})/.exec(str);
  let expireStart: Date;
  if (isoMatch) {
    expireStart = new Date(parseInt(isoMatch[1], 10), parseInt(isoMatch[2], 10) - 1, parseInt(isoMatch[3], 10));
  } else {
    const parsed = new Date(str);
    expireStart = new Date(parsed.getFullYear(), parsed.getMonth(), parsed.getDate());
  }
  return Math.round((expireStart.getTime() - todayStart.getTime()) / (1000 * 60 * 60 * 24));
}

function getStatus(daysLeft: number): 'Expired' | 'Expiring Soon' | 'Active' {
  if (daysLeft < 0) return 'Expired';
  if (daysLeft <= 30) return 'Expiring Soon';
  return 'Active';
}

function formatDate(dateString?: string): string {
  if (!dateString) return '-';
  return new Date(dateString).toLocaleDateString();
}

function formatTimestamp(timestamp?: number): string {
  if (!timestamp) return '-';
  return new Date(timestamp).toLocaleString();
}

function hasPermission(action: string): boolean {
  if (!currentUserRole) return false;
  switch (currentUserRole) {
    case 'admin':
      return true;
    case 'editor':
      return action !== 'delete_logs' && action !== 'manage_users';
    case 'viewer':
      return action === 'view';
    default:
      return false;
  }
}

function checkPermissionAndShow(action: string, element: HTMLElement | null = null, showMessage = true): boolean {
  if (!hasPermission(action)) {
    if (element) element.style.display = 'none';
    if (showMessage) {
      showNotification('คุณไม่มีสิทธิ์ในการดำเนินการนี้', 'error');
    }
    return false;
  }
  return true;
}

interface MenuPageMeta {
  key: string;
  icon: string;
  label: string;
  desc: string;
}

const MENU_PAGE_META: MenuPageMeta[] = [
  { key: 'dashboard', icon: '📊', label: 'Dashboard', desc: 'หน้าภาพรวมและกราฟสถิติ' },
  { key: 'employees', icon: '👥', label: 'Employees', desc: 'จัดการและดูรายชื่อพนักงาน' },
  { key: 'expire', icon: '⏰', label: 'Expire', desc: 'ติดตามใบรับรองที่ใกล้หมดอายุ' },
  { key: 'logs', icon: '📜', label: 'Log View', desc: 'ดูประวัติการใช้งานและแก้ไข' },
  { key: 'users', icon: '🔐', label: 'User Management', desc: 'ดูรายชื่อผู้ใช้งานระบบ' },
  { key: 'company', icon: '🏢', label: 'Company Employees', desc: 'ฐานข้อมูลพนักงานบริษัท' },
];
const MENU_ROLE_ORDER: UserRole[] = ['admin', 'editor', 'viewer'];
const DEFAULT_MENU_PERMISSIONS: Record<string, UserRole[]> = {
  dashboard: ['admin', 'editor', 'viewer'],
  employees: ['admin', 'editor', 'viewer'],
  expire: ['admin', 'editor', 'viewer'],
  logs: ['admin', 'editor', 'viewer'],
  users: ['admin'],
  company: ['admin', 'editor', 'viewer'],
};

function sanitizeMenuPermissions(raw: unknown): Record<string, UserRole[]> {
  const src = raw && typeof raw === 'object' ? (raw as Record<string, unknown>) : null;
  const out: Record<string, UserRole[]> = {};
  MENU_PAGE_META.forEach((m) => {
    const page = m.key;
    if (src && Array.isArray(src[page])) {
      const list = src[page] as unknown[];
      out[page] = MENU_ROLE_ORDER.filter((r) => list.includes(r));
    } else {
      out[page] = [...DEFAULT_MENU_PERMISSIONS[page]];
    }
  });
  if (!out.users.includes('admin')) out.users.unshift('admin');
  return out;
}

let menuPermissions: Record<string, UserRole[]> = sanitizeMenuPermissions(DEFAULT_MENU_PERMISSIONS);
let menuPermDraft: Record<string, UserRole[]> | null = null;

function isPageAllowedForRole(pageName: string, role: UserRole | null): boolean {
  if (!role) return false;
  if (pageName === 'users' && role === 'admin') return true;
  const allowed = menuPermissions[pageName];
  if (!Array.isArray(allowed)) return role === 'admin';
  return allowed.includes(role);
}

function getFirstAllowedPageForRole(role: UserRole | null): string {
  for (const m of MENU_PAGE_META) {
    if (isPageAllowedForRole(m.key, role)) return m.key;
  }
  return '';
}

function updateUIBasedOnRole(): void {
  if (!currentUserRole) return;
  MENU_PAGE_META.forEach((m) => {
    const tab = document.querySelector<HTMLElement>(`.nav-tab[data-page="${m.key}"]`);
    if (tab) {
      tab.style.display = isPageAllowedForRole(m.key, currentUserRole) ? '' : 'none';
    }
  });

  const elementsToCheck: Array<{ id?: string; selector?: string; permission: string }> = [
    { id: 'addEmployeeBtn', permission: 'add_employee' },
    { id: 'updateDataBtn', permission: 'update_data' },
    { id: 'showHiddenGroup', permission: 'edit_employee' },
    { id: 'addUserBtn', permission: 'manage_users' },
    { id: 'uploadLogoBtn', permission: 'manage_users' },
    { id: 'menuPermissionsBtn', permission: 'manage_users' },
    { id: 'deleteLogsBtn', permission: 'delete_logs' },
  ];

  elementsToCheck.forEach(({ id, selector, permission }) => {
    const element = id ? document.getElementById(id) : selector ? document.querySelector<HTMLElement>(selector) : null;
    if (element) {
      element.style.display = hasPermission(permission) ? '' : 'none';
    }
  });

  if (!hasPermission('edit_employee')) {
    const showHiddenCb = optEl<HTMLInputElement>('showHidden');
    if (showHiddenCb) showHiddenCb.checked = false;
  }

  const activePageEl = document.querySelector<HTMLElement>('.page.active');
  const activePageId = activePageEl ? activePageEl.id : '';
  if (!activePageId || !isPageAllowedForRole(activePageId, currentUserRole)) {
    const fallbackPage = getFirstAllowedPageForRole(currentUserRole);
    if (fallbackPage) {
      switchPage(fallbackPage, true);
    } else {
      document.querySelectorAll('.page').forEach((page) => page.classList.remove('active'));
      document.querySelectorAll('.nav-tab').forEach((tab) => tab.classList.remove('active'));
    }
  }

  updateTableActionButtons();
  window.requestAnimationFrame(() => updateNavTabIndicator(true));
}

function renderMenuPermissionsTable(): void {
  const tbody = optEl<HTMLElement>('menuPermTableBody');
  if (!tbody || !menuPermDraft) return;
  tbody.innerHTML = MENU_PAGE_META.map((m) => {
    const rolesForPage = menuPermDraft?.[m.key] || [];
    const cells = MENU_ROLE_ORDER.map((r) => {
      const checked = rolesForPage.includes(r);
      const locked = m.key === 'users' && r === 'admin';
      return `<td>
        <label class="menu-perm-switch" title="${escapeHtml(m.label)} - ${escapeHtml(r)}${locked ? ' (ล็อกไว้เพื่อความปลอดภัย)' : ''}">
          <input type="checkbox" data-menu-perm-page="${escapeHtml(m.key)}" data-menu-perm-role="${escapeHtml(r)}"${checked ? ' checked' : ''}${locked ? ' disabled' : ''}>
          <span class="menu-perm-slider"></span>
        </label>
      </td>`;
    }).join('');
    const lockBadge = m.key === 'users' ? `<span class="menu-perm-lock-hint">Admin ล็อกไว้</span>` : '';
    return `<tr>
      <td class="menu-perm-page-cell">
        <div class="menu-perm-page-name"><span>${m.icon}</span><span>${escapeHtml(m.label)}</span>${lockBadge}</div>
        <div class="menu-perm-page-desc">${escapeHtml(m.desc)}</div>
      </td>
      ${cells}
    </tr>`;
  }).join('');

  tbody.querySelectorAll<HTMLInputElement>('input[data-menu-perm-page]').forEach((inp) => {
    inp.addEventListener('change', () => {
      const page = inp.getAttribute('data-menu-perm-page');
      const role = inp.getAttribute('data-menu-perm-role') as UserRole | null;
      if (!page || !role || !menuPermDraft) return;
      const list = menuPermDraft[page] ? [...menuPermDraft[page]] : [];
      const idx = list.indexOf(role);
      if (inp.checked && idx < 0) list.push(role);
      else if (!inp.checked && idx >= 0) list.splice(idx, 1);
      if (page === 'users' && !list.includes('admin')) list.unshift('admin');
      menuPermDraft[page] = MENU_ROLE_ORDER.filter((rk) => list.includes(rk));
    });
  });
}

function openMenuPermissionsModal(): void {
  if (!checkPermissionAndShow('manage_users')) return;
  menuPermDraft = sanitizeMenuPermissions(menuPermissions);
  renderMenuPermissionsTable();
  optEl<HTMLElement>('menuPermissionsModal')?.classList.add('active');
}

function closeMenuPermissionsModal(): void {
  optEl<HTMLElement>('menuPermissionsModal')?.classList.remove('active');
  menuPermDraft = null;
}

function resetMenuPermissionsDraft(): void {
  menuPermDraft = sanitizeMenuPermissions(DEFAULT_MENU_PERMISSIONS);
  renderMenuPermissionsTable();
}

async function saveMenuPermissions(): Promise<void> {
  if (!checkPermissionAndShow('manage_users')) return;
  if (!menuPermDraft) return;
  const saveBtn = optEl<HTMLButtonElement>('menuPermSaveBtn');
  if (saveBtn) {
    saveBtn.disabled = true;
    saveBtn.textContent = 'กำลังบันทึก...';
  }
  try {
    const payload = sanitizeMenuPermissions(menuPermDraft);
    const res = await apiRequest<{ ok: boolean; menuPermissions?: Record<string, UserRole[]> }>(
      '/api/settings/menu-permissions',
      {
        method: 'POST',
        body: JSON.stringify({ menuPermissions: payload }),
      },
    );
    menuPermissions = sanitizeMenuPermissions(res.menuPermissions || payload);
    updateUIBasedOnRole();
    closeMenuPermissionsModal();
    showNotification('บันทึกสิทธิ์การมองเห็นเมนูเรียบร้อยแล้ว', 'success');
    await fetchSections(['logs']);
  } catch (err) {
    const msg = err instanceof Error ? err.message : 'ไม่สามารถบันทึกสิทธิ์เมนูได้';
    showNotification(msg, 'error');
  } finally {
    if (saveBtn) {
      saveBtn.disabled = false;
      saveBtn.textContent = '💾 บันทึกสิทธิ์';
    }
  }
}

function updateTableActionButtons(): void {
  window.setTimeout(() => {
    document.querySelectorAll<HTMLElement>('#employeesTable .action-buttons').forEach((buttonGroup) => {
      if (!hasPermission('edit_employee')) {
        buttonGroup.style.display = 'none';
      }
    });
    document.querySelectorAll<HTMLElement>('#usersTable .action-buttons').forEach((buttonGroup) => {
      if (!hasPermission('manage_users')) {
        buttonGroup.style.display = 'none';
      }
    });
  }, 50);
}

function showError(message: string, elementId = 'loginError'): void {
  const errorEl = el<HTMLElement>(elementId);
  errorEl.textContent = message;
  errorEl.style.display = 'block';
  window.setTimeout(() => {
    errorEl.style.display = 'none';
  }, 5000);
}

function showNotification(message: string, type: 'success' | 'error' | 'info' | 'warning' = 'success'): void {
  document.querySelectorAll('.notification').forEach((n) => n.remove());
  const notification = document.createElement('div');
  notification.className = `notification ${type}`;
  notification.textContent = message;
  document.body.appendChild(notification);

  window.setTimeout(() => notification.classList.add('show'), 50);
  window.setTimeout(() => {
    notification.classList.remove('show');
    window.setTimeout(() => notification.remove(), 300);
  }, 3000);
}

function showModernConfirm(
  message: string,
  confirmText = 'ตกลง',
  cancelText = 'ยกเลิก',
  type: 'primary' | 'success' | 'danger' | 'warning' = 'primary',
): Promise<boolean> {
  return new Promise((resolve) => {
    const modal = el<HTMLElement>('confirmModal');
    const icon = el<HTMLElement>('confirmIcon');
    const messageEl = el<HTMLElement>('confirmMessage');
    const confirmBtn = el<HTMLButtonElement>('confirmOk');
    const cancelBtn = el<HTMLButtonElement>('confirmCancel');

    messageEl.textContent = message;
    confirmBtn.textContent = confirmText;
    cancelBtn.textContent = cancelText;

    const visualType = type === 'warning' ? 'danger' : type;
    icon.className = `confirm-icon ${visualType}`;
    confirmBtn.className = `confirm-btn confirm-btn-${visualType}`;
    icon.textContent = visualType === 'danger' ? '⚠️' : visualType === 'success' ? '✅' : '❓';

    modal.classList.add('active');

    const cleanup = () => {
      confirmBtn.removeEventListener('click', handleConfirm);
      cancelBtn.removeEventListener('click', handleCancel);
      modal.removeEventListener('click', handleOutsideClick);
      document.removeEventListener('keydown', handleEscape);
    };

    const handleConfirm = () => {
      modal.classList.remove('active');
      cleanup();
      resolve(true);
    };

    const handleCancel = () => {
      modal.classList.remove('active');
      cleanup();
      resolve(false);
    };

    const handleOutsideClick = (e: MouseEvent) => {
      if (e.target === modal) handleCancel();
    };

    const handleEscape = (e: KeyboardEvent) => {
      if (e.key === 'Escape') handleCancel();
    };

    confirmBtn.addEventListener('click', handleConfirm);
    cancelBtn.addEventListener('click', handleCancel);
    modal.addEventListener('click', handleOutsideClick);
    document.addEventListener('keydown', handleEscape);
  });
}

// Data syncing with local Express server
function applyAllData(data: ApiDataResponse): void {
  employees = data.employees || {};
  lists = data.lists || { ...DEFAULT_LISTS };
  logs = data.logs || {};
  users = data.users || {};
  if (data.menuPermissions && typeof data.menuPermissions === 'object') {
    menuPermissions = sanitizeMenuPermissions(data.menuPermissions);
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
}

async function fetchAllData(): Promise<void> {
  if (!authToken) return;
  const data = await apiRequest<ApiDataResponse>('/api/data');
  applyAllData(data);
}

async function fetchSections(sections: string[]): Promise<void> {
  if (!authToken) return;
  if (sections.includes('all')) {
    await fetchAllData();
    return;
  }
  const tasks: Promise<void>[] = [];
  if (sections.includes('employees')) {
    tasks.push(
      apiRequest<Record<string, EmployeeRecord>>('/api/employees').then((data) => {
        employees = data || {};
        populateDropdowns();
        updateDashboard();
        updateEmployeesTable();
        updateExpireTable();
      }),
    );
  }
  if (sections.includes('lists')) {
    tasks.push(
      apiRequest<ListsData>('/api/lists').then((data) => {
        lists = data || { ...DEFAULT_LISTS };
        populateDropdowns();
      }),
    );
  }
  if (sections.includes('logs')) {
    tasks.push(
      apiRequest<Record<string, LogRecord>>('/api/logs').then((data) => {
        logs = data || {};
        updateLogsTable();
        updateLogFilters();
      }),
    );
  }
  if (sections.includes('users')) {
    tasks.push(
      apiRequest<Record<string, UserRecord>>('/api/users').then((data) => {
        users = data || {};
        updateUsersTable();
      }),
    );
  }
  await Promise.all(tasks);
}

function stopEventStream(): void {
  if (reconnectTimer !== null) {
    window.clearTimeout(reconnectTimer);
    reconnectTimer = null;
  }
  if (eventStreamAbort) {
    eventStreamAbort.abort();
    eventStreamAbort = null;
  }
}

async function startEventStream(): Promise<void> {
  stopEventStream();
  if (!authToken) return;

  const controller = new AbortController();
  eventStreamAbort = controller;

  try {
    const response = await fetch('/api/events', {
      headers: { Authorization: `Bearer ${authToken}` },
      signal: controller.signal,
    });
    if (!response.ok || !response.body) {
      throw new Error(`SSE failed: ${response.status}`);
    }

    const reader = response.body.getReader();
    const decoder = new TextDecoder('utf-8');
    let buffer = '';

    while (true) {
      const { value, done } = await reader.read();
      if (done) break;
      buffer += decoder.decode(value, { stream: true });

      const chunks = buffer.split('\n\n');
      buffer = chunks.pop() || '';

      for (const chunk of chunks) {
        const lines = chunk.split('\n');
        let eventName = '';
        let dataLine = '';
        for (const line of lines) {
          if (line.startsWith('event:')) eventName = line.slice(6).trim();
          if (line.startsWith('data:')) dataLine += line.slice(5).trim();
        }
        if (eventName === 'change' && dataLine) {
          try {
            const parsed = JSON.parse(dataLine) as { sections?: string[] };
            if (Array.isArray(parsed.sections)) {
              void fetchSections(parsed.sections).catch(() => undefined);
            }
          } catch {
            // ignore malformed event
          }
        }
      }
    }
  } catch {
    if (controller.signal.aborted || !authToken) return;
  }

  if (authToken && !controller.signal.aborted) {
    reconnectTimer = window.setTimeout(() => {
      void startEventStream();
    }, 3000);
  }
}

const AUTH_TOKEN_KEY = 'cs2_auth_token';
const ACTIVE_PAGE_KEY = 'cs2_active_page';

function getStoredToken(): string {
  try {
    return window.localStorage.getItem(AUTH_TOKEN_KEY) || window.sessionStorage.getItem(AUTH_TOKEN_KEY) || '';
  } catch {
    return '';
  }
}

function saveStoredToken(token: string): void {
  try {
    if (token) window.localStorage.setItem(AUTH_TOKEN_KEY, token);
    else window.localStorage.removeItem(AUTH_TOKEN_KEY);
  } catch {
    try {
      if (token) window.sessionStorage.setItem(AUTH_TOKEN_KEY, token);
      else window.sessionStorage.removeItem(AUTH_TOKEN_KEY);
    } catch {
      // ignore storage quota / privacy mode errors
    }
  }
}

function clearStoredSession(): void {
  try {
    window.localStorage.removeItem(AUTH_TOKEN_KEY);
    window.localStorage.removeItem(ACTIVE_PAGE_KEY);
  } catch {
    // ignore
  }
  try {
    window.sessionStorage.removeItem(AUTH_TOKEN_KEY);
    window.sessionStorage.removeItem(ACTIVE_PAGE_KEY);
  } catch {
    // ignore
  }
}

function getRequestedPageFromUrl(): string {
  try {
    const validKeys = MENU_PAGE_META.map((m) => m.key);
    const params = new URLSearchParams(window.location.search || '');
    const fromQuery = (params.get('page') || '').trim().toLowerCase();
    if (fromQuery && validKeys.includes(fromQuery)) return fromQuery;
    const fromHash = (window.location.hash || '').replace(/^#/, '').trim().toLowerCase();
    if (fromHash && validKeys.includes(fromHash)) return fromHash;
  } catch {
    // ignore
  }
  return '';
}

function clearRequestedPageFromUrl(): void {
  try {
    if (!window.history || typeof window.history.replaceState !== 'function') return;
    const url = new URL(window.location.href);
    let changed = false;
    if (url.searchParams.has('page')) {
      url.searchParams.delete('page');
      changed = true;
    }
    const hashKey = (url.hash || '').replace(/^#/, '').trim().toLowerCase();
    if (hashKey && MENU_PAGE_META.some((m) => m.key === hashKey)) {
      url.hash = '';
      changed = true;
    }
    if (changed) {
      const cleanSearch = url.searchParams.toString();
      const nextUrl = url.pathname + (cleanSearch ? '?' + cleanSearch : '') + url.hash;
      window.history.replaceState(null, '', nextUrl);
    }
  } catch {
    // ignore
  }
}

function getStoredActivePage(): string {
  try {
    return window.localStorage.getItem(ACTIVE_PAGE_KEY) || '';
  } catch {
    return '';
  }
}

function saveActivePage(pageName: string): void {
  try {
    if (pageName) window.localStorage.setItem(ACTIVE_PAGE_KEY, pageName);
  } catch {
    // ignore
  }
}

window.addEventListener('hashchange', () => {
  if (!authToken || !currentUserRole) return;
  const requested = getRequestedPageFromUrl();
  if (requested && isPageAllowedForRole(requested, currentUserRole)) {
    switchPage(requested, true);
    clearRequestedPageFromUrl();
  }
});

async function tryRestoreSession(): Promise<boolean> {
  const savedToken = getStoredToken();
  if (!savedToken) return false;
  try {
    const res = await fetch('/api/auth/me', {
      method: 'GET',
      headers: { Authorization: `Bearer ${savedToken}` },
    });
    if (res.status === 401 || res.status === 403) {
      clearStoredSession();
      return false;
    }
    if (!res.ok) return false;
    const data = (await res.json()) as {
      user?: UserRecord & { username?: string };
      menuPermissions?: Record<string, UserRole[]>;
    };
    if (data?.user?.username) {
      enterApp(data.user.username, data.user, savedToken, true, data.menuPermissions);
      return true;
    }
    clearStoredSession();
    return false;
  } catch {
    return false;
  }
}

// Auth UI helpers
async function checkAuthStatus(skipRestore = false): Promise<void> {
  const setupForm = optEl<HTMLFormElement>('setupForm');
  const loginForm = optEl<HTMLFormElement>('loginForm');
  if (!setupForm || !loginForm) return;

  if (!skipRestore && getStoredToken()) {
    const restored = await tryRestoreSession();
    if (restored) return;
  }

  try {
    const status = await apiRequest<{ needsSetup: boolean }>('/api/auth/status');
    if (status.needsSetup) {
      setupForm.style.display = 'block';
      loginForm.style.display = 'none';
    } else {
      setupForm.style.display = 'none';
      loginForm.style.display = 'block';
    }
  } catch {
    setupForm.style.display = 'none';
    loginForm.style.display = 'block';
  }
}

function enterApp(
  username: string,
  userData: UserRecord,
  token: string,
  isRestore = false,
  serverMenuPerms?: Record<string, UserRole[]>,
): void {
  authToken = token;
  saveStoredToken(token);
  currentUser = username;
  currentUserRole = userData.role;
  if (serverMenuPerms && typeof serverMenuPerms === 'object') {
    menuPermissions = sanitizeMenuPermissions(serverMenuPerms);
  }

  const roleDisplayNames: Record<UserRole, string> = {
    admin: 'ผู้ดูแลระบบ',
    editor: 'ผู้แก้ไขข้อมูล',
    viewer: 'ผู้ดูข้อมูล',
  };
  const roleDisplay = roleDisplayNames[userData.role] || userData.role;
  el<HTMLElement>('currentUser').textContent = `Welcome, ${username} (${roleDisplay})`;

  const userProfileImg = el<HTMLImageElement>('currentUserProfile');
  userProfileImg.src = sanitizeImageUrl(userData.profilePicture, DEFAULT_AVATAR_SM);

  el<HTMLElement>('loginContainer').style.display = 'none';
  el<HTMLElement>('appContainer').style.display = 'block';
  if (syncPortalThemeForUserRef) {
    syncPortalThemeForUserRef(username, userData.theme || '');
  }

  const requestedPage = getRequestedPageFromUrl();
  const targetPage = requestedPage || (isRestore ? getStoredActivePage() : '');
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
  void fetchAllData().then(() => startEventStream());
}

let syncPortalThemeForUserRef: ((uname: string, serverTheme: string) => void) | null = null;
let clearActiveUserPortalThemeRef: (() => void) | null = null;

function handleForceLogout(): void {
  stopEventStream();
  clearStoredSession();
  if (clearActiveUserPortalThemeRef) {
    clearActiveUserPortalThemeRef();
  }
  authToken = null;
  currentUser = null;
  currentUserRole = null;
  el<HTMLElement>('loginContainer').style.display = 'flex';
  el<HTMLElement>('appContainer').style.display = 'none';
  el<HTMLFormElement>('loginForm').reset();
  void checkAuthStatus(true);
}

async function logout(): Promise<void> {
  try {
    if (authToken) {
      await apiRequest('/api/auth/logout', { method: 'POST' });
    }
  } catch {
    // ignore logout errors
  }
  handleForceLogout();
}

// Dashboard functions
function updateDashboard(): void {
  const filteredEmployees = getFilteredEmployeesForDashboard();
  const total = filteredEmployees.length;
  let active = 0;
  let expiring = 0;
  let expired = 0;

  filteredEmployees.forEach((emp) => {
    const status = getStatus(calculateDaysLeft(emp.expire));
    if (status === 'Active') active += 1;
    else if (status === 'Expiring Soon') expiring += 1;
    else expired += 1;
  });

  el<HTMLElement>('totalEmployees').textContent = String(total);
  el<HTMLElement>('activeEmployees').textContent = String(active);
  el<HTMLElement>('expiringSoon').textContent = String(expiring);
  el<HTMLElement>('expiredEmployees').textContent = String(expired);

  const totalPctEl = optEl<HTMLElement>('totalEmployeesPct');
  const activePctEl = optEl<HTMLElement>('activeEmployeesPct');
  const expiringPctEl = optEl<HTMLElement>('expiringSoonPct');
  const expiredPctEl = optEl<HTMLElement>('expiredEmployeesPct');
  if (totalPctEl) totalPctEl.textContent = total > 0 ? '100%' : '0%';
  if (activePctEl) activePctEl.textContent = `${total > 0 ? ((active / total) * 100).toFixed(1) : '0.0'}%`;
  if (expiringPctEl) expiringPctEl.textContent = `${total > 0 ? ((expiring / total) * 100).toFixed(1) : '0.0'}%`;
  if (expiredPctEl) expiredPctEl.textContent = `${total > 0 ? ((expired / total) * 100).toFixed(1) : '0.0'}%`;

  updateMonthlyExpireChart(filteredEmployees);
  updateStatusPieChart(active, expiring, expired);
  updateSiteSummaryCards(filteredEmployees);
  updateSiteAlerts(filteredEmployees);
}

function updateSiteSummaryCards(filteredEmployees: EmployeeRecord[]): void {
  const container = optEl<HTMLElement>('siteSummaryGrid');
  if (!container) return;

  const siteMap: Record<string, { site: string; total: number; active: number; expiring: number; expired: number }> = {};
  filteredEmployees.forEach((emp) => {
    const siteName = emp.site && String(emp.site).trim() ? String(emp.site).trim() : 'Unspecified';
    if (!siteMap[siteName]) {
      siteMap[siteName] = { site: siteName, total: 0, active: 0, expiring: 0, expired: 0 };
    }
    const bucket = siteMap[siteName];
    bucket.total += 1;
    const status = getStatus(calculateDaysLeft(emp.expire));
    if (status === 'Active') bucket.active += 1;
    else if (status === 'Expiring Soon') bucket.expiring += 1;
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

  const siteFilterEl = optEl<HTMLSelectElement>('dashSiteFilter');
  const currentSiteFilter = siteFilterEl ? siteFilterEl.value : '';

  container.innerHTML = list
    .map((item) => {
      const activePct = item.total > 0 ? (item.active / item.total) * 100 : 0;
      const expiringPct = item.total > 0 ? (item.expiring / item.total) * 100 : 0;
      const expiredPct = item.total > 0 ? (item.expired / item.total) * 100 : 0;
      let cardClass = 'site-summary-card';
      if (item.expired > 0) cardClass += ' has-danger';
      else if (item.expiring > 0) cardClass += ' has-warning';
      if (currentSiteFilter && currentSiteFilter === item.site) cardClass += ' is-active';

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
            ${activePct > 0 ? `<div class="site-progress-seg active" style="width: ${activePct.toFixed(2)}%;"></div>` : ''}
            ${expiringPct > 0 ? `<div class="site-progress-seg expiring" style="width: ${expiringPct.toFixed(2)}%;"></div>` : ''}
            ${expiredPct > 0 ? `<div class="site-progress-seg expired" style="width: ${expiredPct.toFixed(2)}%;"></div>` : ''}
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
    })
    .join('');

  container.querySelectorAll<HTMLElement>('.site-summary-card').forEach((card) => {
    const clickedSite = card.getAttribute('data-site') || '';
    card.querySelectorAll<HTMLElement>('.site-mini-stat').forEach((stat) => {
      stat.addEventListener('click', (e) => {
        e.stopPropagation();
        const tab = stat.getAttribute('data-tab') || 'All';
        if (clickedSite) openSiteDetailModal(clickedSite, tab);
      });
    });
    card.addEventListener('click', () => {
      if (clickedSite) openSiteDetailModal(clickedSite, 'All');
    });
  });
}

function getFilteredEmployeesForDashboard(): EmployeeRecord[] {
  const supervisorFilter = optEl<HTMLSelectElement>('dashSupervisorFilter')?.value || '';
  const expireYearFilter = optEl<HTMLSelectElement>('dashExpireYearFilter')?.value || '';
  const expireMonthFilter = optEl<HTMLSelectElement>('dashExpireMonthFilter')?.value || '';
  const lineFilter = optEl<HTMLSelectElement>('dashLineFilter')?.value || '';
  const siteFilter = optEl<HTMLSelectElement>('dashSiteFilter')?.value || '';
  const recertifyFilter = optEl<HTMLSelectElement>('dashRecertifyFilter')?.value || '';
  const positionFilter = optEl<HTMLSelectElement>('dashPositionFilter')?.value || '';

  return Object.values(employees).filter((emp) => {
    if (emp.deleted || emp.hidden) return false;
    const expireDate = new Date(emp.expire);
    return (
      (!supervisorFilter || ceGetLinkedSupervisor(emp) === supervisorFilter) &&
      (!expireYearFilter || expireDate.getFullYear().toString() === expireYearFilter) &&
      (!expireMonthFilter || (expireDate.getMonth() + 1).toString() === expireMonthFilter) &&
      (!lineFilter || (emp.line || emp.Line) === lineFilter) &&
      (!siteFilter || emp.site === siteFilter) &&
      (!recertifyFilter || emp.recertify === recertifyFilter) &&
      (!positionFilter || ceGetLinkedPosition(emp) === positionFilter)
    );
  });
}

function getExpireYearMonth(expireDate: string): { year: number; month: number } | null {
  if (!expireDate) return null;
  const str = String(expireDate).trim();
  const isoMatch = /^(\d{4})-(\d{2})-(\d{2})/.exec(str);
  if (isoMatch) {
    return { year: parseInt(isoMatch[1], 10), month: parseInt(isoMatch[2], 10) };
  }
  const parsed = new Date(str);
  if (Number.isNaN(parsed.getTime())) return null;
  return { year: parsed.getFullYear(), month: parsed.getMonth() + 1 };
}

function updateMonthlyExpireChart(filteredEmployees: EmployeeRecord[]): void {
  const chartContainer = el<HTMLElement>('monthlyExpireChart');
  const currentDate = new Date();
  const monthlyData: Array<{ year: number; month: number; count: number; isCurrent: boolean; label: string }> = [];

  for (let i = 0; i < 12; i++) {
    const targetDate = new Date(currentDate.getFullYear(), currentDate.getMonth() + i, 1);
    const year = targetDate.getFullYear();
    const month = targetDate.getMonth() + 1;
    const expiringCount = filteredEmployees.filter((emp) => {
      const ym = getExpireYearMonth(emp.expire);
      return Boolean(ym && ym.year === year && ym.month === month);
    }).length;
    monthlyData.push({
      year,
      month,
      count: expiringCount,
      isCurrent: i === 0,
      label: targetDate.toLocaleDateString('en-US', { month: 'short', year: '2-digit' }),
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
  const gridHtml = gridLevels
    .map((ratio) => {
      const bottomPct = ratio * 100;
      const tickVal = Math.round(niceMax * ratio);
      return `<div class="monthly-gridline" style="bottom: ${bottomPct}%;"><span class="monthly-gridline-label">${tickVal}</span></div>`;
    })
    .join('');

  const colsHtml = monthlyData
    .map((data, idx) => {
      const isPeak = idx === peakIndex && data.count > 0;
      const pctOfAxis = data.count > 0 ? Math.max((data.count / niceMax) * 100, 3) : 0;
      const pctOfTotal = total12M > 0 ? ((data.count / total12M) * 100).toFixed(1) : '0.0';
      let barClass = 'monthly-bar';
      if (data.count === 0) barClass += ' zero';
      else if (data.count > rawMax * 0.7) barClass += ' high';
      else if (data.count > rawMax * 0.4) barClass += ' medium';
      else barClass += ' low';
      if (isPeak) barClass += ' is-peak';
      const valClass = `monthly-value-badge${isPeak ? ' is-peak' : ''}${data.count === 0 ? ' is-zero' : ''}`;
      const valText = isPeak ? `★ ${data.count}` : String(data.count);
      const delayMs = idx * 35;

      return `
        <div class="monthly-col${data.count === 0 ? ' is-empty' : ''}"
             data-year="${data.year}"
             data-month="${data.month}"
             data-label="${escapeHtml(data.label)}"
             data-count="${data.count}"
             title="${escapeHtml(data.label)}: ${data.count} expiring${data.count > 0 ? ' (คลิกเพื่อดูรายชื่อ)' : ''}">
          <div class="monthly-tooltip">
            <strong>${escapeHtml(data.label)}</strong>
            <div>${data.count} คน (${pctOfTotal}%)</div>
            <span>${data.count > 0 ? 'คลิกดูรายชื่อ' : 'ไม่มีรายการ'}</span>
          </div>
          <div class="${valClass}">${valText}</div>
          <div class="${barClass}" style="height: ${pctOfAxis.toFixed(2)}%; animation-delay: ${delayMs}ms;"></div>
        </div>
      `;
    })
    .join('');

  const labelsHtml = monthlyData
    .map((data, idx) => {
      const isPeak = idx === peakIndex && data.count > 0;
      let cls = 'monthly-label';
      if (data.isCurrent) cls += ' is-current';
      else if (isPeak) cls += ' is-peak';
      return `<div class="${cls}">${escapeHtml(data.label)}</div>`;
    })
    .join('');

  const peakBadge =
    peakIndex >= 0
      ? `<span class="monthly-summary-pill peak">★ Peak: ${escapeHtml(monthlyData[peakIndex].label)} (${peakCount})</span>`
      : '';

  chartContainer.innerHTML = `
    <div class="monthly-chart-shell">
      <div class="monthly-chart-toolbar">
        <div class="monthly-chart-badges">
          <span class="monthly-summary-pill">📅 รวม 12 เดือน: ${total12M} คน</span>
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
      <div class="monthly-chart-hint">💡 คลิกที่แท่งกราฟเพื่อดูรายชื่อพนักงานที่หมดอายุในเดือนนั้น</div>
    </div>
  `;

  chartContainer.querySelectorAll<HTMLElement>('.monthly-col').forEach((col) => {
    const count = parseInt(col.getAttribute('data-count') || '0', 10);
    if (count <= 0) return;
    col.addEventListener('click', () => {
      const y = parseInt(col.getAttribute('data-year') || '0', 10);
      const m = parseInt(col.getAttribute('data-month') || '0', 10);
      const lbl = col.getAttribute('data-label') || '';
      if (y && m) openMonthlyDetailModal(y, m, lbl);
    });
  });
}

function updateStatusPieChart(active: number, expiring: number, expired: number): void {
  const chartContainer = el<HTMLElement>('statusPieChart');
  const total = active + expiring + expired;
  if (total === 0) {
    chartContainer.innerHTML = '<div class="so-empty-state">ไม่มีข้อมูลสำหรับแสดงกราฟสถานะ</div>';
    return;
  }

  const activePercent = (active / total) * 100;
  const expiringPercent = (expiring / total) * 100;
  const expiredPercent = (expired / total) * 100;

  let healthClass = 'good';
  let healthText = `✅ สุขภาพดี • Active ${activePercent.toFixed(1)}%`;
  if (expired > 0) {
    healthClass = 'bad';
    healthText = `🚨 เร่งด่วน • หมดอายุ ${expired.toLocaleString()} คน`;
  } else if (activePercent < 75) {
    healthClass = 'bad';
    healthText = `⚠️ เร่งด่วน • Active ${activePercent.toFixed(1)}%`;
  } else if (expiring > 0 || activePercent < 90) {
    healthClass = 'warn';
    healthText = `⏳ ควรติดตาม • ใกล้หมดอายุ ${expiring.toLocaleString()} คน`;
  }

  const radius = 88;
  const circumference = 2 * Math.PI * radius;
  const segments = [
    { key: 'Active', label: 'Active', subLabel: '>30 วัน', count: active, pct: activePercent, grad: 'soGradActive', color: '#059669', cls: 'active', cardCls: 'st-active' },
    { key: 'Expiring Soon', label: 'Expiring', subLabel: '≤30 วัน', count: expiring, pct: expiringPercent, grad: 'soGradExpiring', color: '#d97706', cls: 'expiring', cardCls: 'st-expiring' },
    { key: 'Expired', label: 'Expired', subLabel: 'หมดอายุ', count: expired, pct: expiredPercent, grad: 'soGradExpired', color: '#dc2626', cls: 'expired', cardCls: 'st-expired' },
  ];

  const nonzeroCount = segments.filter((s) => s.count > 0).length;
  let offset = 0;
  let svgSegments = '';
  segments.forEach((seg, idx) => {
    if (seg.count <= 0) return;
    const rawLen = (seg.count / total) * circumference;
    const gap = nonzeroCount > 1 ? Math.min(2.6, rawLen * 0.18) : 0;
    const dashLen = Math.max(0.5, rawLen - gap);
    const delayMs = idx * 80;
    svgSegments += `<circle class="so-donut-seg seg-animate" cx="120" cy="120" r="${radius}" fill="none" stroke="url(#${seg.grad})" stroke-width="24" stroke-dasharray="${dashLen.toFixed(2)} ${circumference.toFixed(2)}" stroke-dashoffset="${(-offset).toFixed(2)}" transform="rotate(-90 120 120)" style="animation-delay: ${delayMs}ms;" data-so-status="${escapeHtml(seg.key)}" role="button" tabindex="0" aria-label="${escapeHtml(seg.label)} ${seg.count} คน (${seg.pct.toFixed(1)}%)" />`;
    offset += rawLen;
  });

  const legendHtml = segments
    .map(
      (seg) => `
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
    `,
    )
    .join('');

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
          <div class="so-center-sub" id="soCenterSub">รวม ${total.toLocaleString()} คน</div>
        </div>
      </div>
      <div class="so-legend-list">${legendHtml}</div>
      <div class="so-hint">💡 ชี้ที่วงกราฟหรือการ์ดเพื่อดูค่า • คลิกเพื่อดูรายชื่อ</div>
    </div>
  `;

  const donutBox = document.getElementById('soDonutBox');
  const centerVal = document.getElementById('soCenterVal');
  const centerLabel = document.getElementById('soCenterLabel');
  const centerSub = document.getElementById('soCenterSub');
  const segByKey: Record<string, (typeof segments)[number]> = {};
  segments.forEach((s) => {
    segByKey[s.key] = s;
  });

  const setActiveHighlight = (statusKey: string): void => {
    if (!donutBox || !centerVal || !centerLabel || !centerSub) return;
    const seg = statusKey ? segByKey[statusKey] : null;
    chartContainer.querySelectorAll<HTMLElement>('[data-so-status]').forEach((node) => {
      if (seg && node.getAttribute('data-so-status') === seg.key) {
        node.classList.add('is-hovered');
      } else {
        node.classList.remove('is-hovered');
      }
    });
    if (seg) {
      donutBox.classList.add('has-hover');
      centerVal.textContent = `${seg.pct.toFixed(1)}%`;
      centerVal.style.color = '';
      centerVal.setAttribute('data-so-color', seg.cls);
      centerLabel.textContent = seg.label;
      centerSub.textContent = `${seg.count.toLocaleString()} คน • คลิกดูรายชื่อ`;
    } else {
      donutBox.classList.remove('has-hover');
      centerVal.textContent = `${activePercent.toFixed(1)}%`;
      centerVal.style.color = '';
      centerVal.removeAttribute('data-so-color');
      centerLabel.textContent = 'Active Rate';
      centerSub.textContent = `รวม ${total.toLocaleString()} คน`;
    }
  };

  chartContainer.querySelectorAll<HTMLElement>('[data-so-status]').forEach((node) => {
    const statusKey = node.getAttribute('data-so-status') || '';
    node.addEventListener('mouseenter', () => setActiveHighlight(statusKey));
    node.addEventListener('focus', () => setActiveHighlight(statusKey));
    node.addEventListener('mouseleave', () => setActiveHighlight(''));
    node.addEventListener('blur', () => setActiveHighlight(''));
    node.addEventListener('click', () => {
      if (statusKey) openStatusDetailModal(statusKey);
    });
    node.addEventListener('keydown', (evt: KeyboardEvent) => {
      if (evt.key === 'Enter' || evt.key === ' ') {
        evt.preventDefault();
        if (statusKey) openStatusDetailModal(statusKey);
      }
    });
  });
}

function getSiteAlertInitials(rawName: string): string {
  const clean = String(rawName || '').trim();
  if (!clean) return '?';
  const parts = clean.split(/\s+/).filter(Boolean);
  if (parts.length >= 2) {
    return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
  }
  return clean.slice(0, 2).toUpperCase();
}

function renderSiteAlertsList(): void {
  const alertsContainer = document.getElementById('siteAlertsContainer');
  if (!alertsContainer) return;
  const allAlerts = lastSiteAlertsList || [];
  if (allAlerts.length === 0) {
    alertsContainer.innerHTML = `
      <div class="site-alerts-empty">
        <div class="site-alerts-empty-icon">✅</div>
        <div class="site-alerts-empty-title">ไม่มีใบรับรองที่ใกล้หมดอายุ</div>
        <div class="site-alerts-empty-sub">ทุกรายการมีอายุคงเหลือมากกว่า 60 วัน</div>
      </div>
    `;
    return;
  }

  const sumExp = allAlerts.reduce((acc, a) => acc + a.expired, 0);
  const sumCrit = allAlerts.reduce((acc, a) => acc + a.critical, 0);
  const sumWarn = allAlerts.reduce((acc, a) => acc + a.warning, 0);
  const filterDef: Array<{ key: SiteAlertUrgencyFilter; label: string }> = [
    { key: 'all', label: `ทั้งหมด (${allAlerts.length})` },
    { key: 'expired', label: `หมดอายุ (${sumExp})` },
    { key: 'critical', label: `≤10 วัน (${sumCrit})` },
    { key: 'warning', label: `11–60 วัน (${sumWarn})` },
  ];

  const toolbarHtml = `
    <div class="site-alerts-toolbar">
      <div class="site-alerts-summary-chips">
        <span class="site-summary-chip">🏢 ${allAlerts.length} ไซต์</span>
        <span class="site-summary-chip exp">หมดอายุ ${sumExp.toLocaleString()}</span>
        <span class="site-summary-chip crit">≤10 วัน ${sumCrit.toLocaleString()}</span>
        <span class="site-summary-chip warn">11–60 วัน ${sumWarn.toLocaleString()}</span>
      </div>
      <div class="site-alerts-filters">
        ${filterDef
          .map(
            (f) =>
              `<button type="button" class="site-filter-btn${siteAlertUrgencyFilter === f.key ? ' active' : ''}" data-site-filter="${f.key}">${f.label}</button>`,
          )
          .join('')}
      </div>
    </div>
  `;

  const filteredAlerts = allAlerts
    .map((alert) => {
      let visibleEmployees = alert.employees;
      if (siteAlertUrgencyFilter === 'expired') {
        visibleEmployees = alert.employees.filter((emp) => calculateDaysLeft(emp.expire) < 0);
      } else if (siteAlertUrgencyFilter === 'critical') {
        visibleEmployees = alert.employees.filter((emp) => {
          const d = calculateDaysLeft(emp.expire);
          return d >= 0 && d <= 10;
        });
      } else if (siteAlertUrgencyFilter === 'warning') {
        visibleEmployees = alert.employees.filter((emp) => {
          const d = calculateDaysLeft(emp.expire);
          return d > 10 && d <= 60;
        });
      }
      if (visibleEmployees.length === 0) return null;
      return { alert, visibleEmployees };
    })
    .filter((item): item is NonNullable<typeof item> => item !== null);

  let cardsHtml = '';
  if (filteredAlerts.length === 0) {
    cardsHtml = `
      <div class="site-alerts-filter-empty">
        <div class="site-alerts-filter-empty-icon">🔍</div>
        <div class="site-alerts-filter-empty-title">ไม่พบไซต์ที่ตรงกับเงื่อนไขตัวกรอง</div>
        <div class="site-alerts-filter-empty-sub">กดปุ่ม &ldquo;ทั้งหมด&rdquo; เพื่อแสดงทุกไซต์</div>
      </div>
    `;
  } else {
    cardsHtml = filteredAlerts
      .map(({ alert, visibleEmployees }, idx) => {
        const expPct = alert.total > 0 ? (alert.expired / alert.total) * 100 : 0;
        const critPct = alert.total > 0 ? (alert.critical / alert.total) * 100 : 0;
        const warnPct = alert.total > 0 ? (alert.warning / alert.total) * 100 : 0;
        const badgeCount = siteAlertUrgencyFilter === 'all' ? alert.total : visibleEmployees.length;
        const miniPills = [
          alert.expired > 0 ? `<span class="site-mini-pill exp">หมดอายุ ${alert.expired}</span>` : '',
          alert.critical > 0 ? `<span class="site-mini-pill crit">≤10 วัน ${alert.critical}</span>` : '',
          alert.warning > 0 ? `<span class="site-mini-pill warn">11–60 วัน ${alert.warning}</span>` : '',
        ]
          .filter(Boolean)
          .join('');
        const rowsHtml = visibleEmployees
          .slice(0, 5)
          .map((emp) => {
            const daysLeft = calculateDaysLeft(emp.expire);
            let tier = 'warning';
            let daysText = `เหลือ ${daysLeft} วัน`;
            if (daysLeft < 0) {
              tier = 'expired';
              daysText = `${Math.abs(daysLeft)} วันก่อน`;
            } else if (daysLeft === 0) {
              tier = 'critical';
              daysText = 'วันนี้!';
            } else if (daysLeft <= 10) {
              tier = 'critical';
            }
            const linkedName = ceGetLinkedName(emp);
            const certText = String(emp.recertify || '').trim();
            const certCls = certText ? getRecertifyClass(certText) : '';
            const lineText = String(emp.line || '').trim();
            const subParts: string[] = [];
            if (certText) subParts.push(`<span class="site-alert-cert-tag ${escapeHtml(certCls)}">${escapeHtml(certText)}</span>`);
            if (lineText) subParts.push(`<span>${escapeHtml(lineText)}</span>`);
            return `
              <div class="site-alert-item">
                <div class="site-alert-person">
                  <div class="site-alert-initials ${tier}">${escapeHtml(getSiteAlertInitials(linkedName))}</div>
                  <div class="site-alert-meta">
                    <div class="site-alert-name" title="${escapeHtml(linkedName)}">${escapeHtml(linkedName)}</div>
                    ${subParts.length > 0 ? `<div class="site-alert-sub">${subParts.join('')}</div>` : ''}
                  </div>
                </div>
                <div class="site-alert-days ${tier}">${escapeHtml(daysText)}</div>
              </div>
            `;
          })
          .join('');

        let ctaText = `ดูรายละเอียด ${alert.total} คน →`;
        if (visibleEmployees.length > 5) {
          ctaText = `ดูทั้งหมด ${alert.total} คน (+อีก ${visibleEmployees.length - 5} คน) →`;
        } else if (siteAlertUrgencyFilter !== 'all' && alert.total > visibleEmployees.length) {
          ctaText = `ดูทั้งหมดในไซต์นี้ ${alert.total} คน →`;
        }

        return `
          <div class="${alert.cardClass}" data-site-alert="${escapeHtml(alert.site)}" style="cursor: pointer; animation-delay: ${Math.min(idx * 45, 360)}ms;">
            <div class="site-alert-top">
              <div class="site-alert-header">
                <div class="site-alert-title"><span class="site-pulse-dot"></span><span>${escapeHtml(alert.site)}</span></div>
                <div class="${alert.countClass}">${badgeCount}</div>
              </div>
              <div class="site-risk-bar" aria-hidden="true">
                ${expPct > 0 ? `<div class="site-risk-seg exp" style="width: ${expPct.toFixed(1)}%;"></div>` : ''}
                ${critPct > 0 ? `<div class="site-risk-seg crit" style="width: ${critPct.toFixed(1)}%;"></div>` : ''}
                ${warnPct > 0 ? `<div class="site-risk-seg warn" style="width: ${warnPct.toFixed(1)}%;"></div>` : ''}
              </div>
              <div class="site-mini-pills">${miniPills}</div>
            </div>
            <div class="site-alert-list">${rowsHtml}</div>
            <div class="site-alert-more-btn">${ctaText}</div>
          </div>
        `;
      })
      .join('');
  }

  alertsContainer.innerHTML = toolbarHtml + cardsHtml;

  alertsContainer.querySelectorAll<HTMLButtonElement>('[data-site-filter]').forEach((btn) => {
    btn.addEventListener('click', (evt) => {
      evt.stopPropagation();
      const raw = (btn.getAttribute('data-site-filter') || 'all') as SiteAlertUrgencyFilter;
      if (raw !== siteAlertUrgencyFilter) {
        siteAlertUrgencyFilter = raw;
        renderSiteAlertsList();
      }
    });
  });

  alertsContainer.querySelectorAll<HTMLElement>('[data-site-alert]').forEach((card) => {
    card.addEventListener('click', () => {
      const site = card.dataset.siteAlert;
      if (site) openSiteAlertModal(site);
    });
  });
}

function updateSiteAlerts(filteredEmployees: EmployeeRecord[]): void {
  const siteGroups: Record<string, EmployeeRecord[]> = {};
  filteredEmployees.forEach((emp) => {
    const site = emp.site || 'Unknown Site';
    if (!siteGroups[site]) siteGroups[site] = [];
    siteGroups[site].push(emp);
  });

  const siteAlerts: SiteAlertItem[] = Object.entries(siteGroups)
    .map(([site, list]) => {
      const alertEmployees = list
        .filter((emp) => calculateDaysLeft(emp.expire) <= 60)
        .sort((a, b) => calculateDaysLeft(a.expire) - calculateDaysLeft(b.expire));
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

      let cardClass = 'site-alert-card';
      let countClass = 'site-alert-count';
      if (expired > 0) {
        cardClass = 'site-alert-card';
      } else if (critical > 0) {
        cardClass += ' warning';
        countClass += ' warning';
      } else {
        cardClass += ' success';
        countClass += ' success';
      }

      return { site, employees: alertEmployees, expired, critical, warning, total: alertEmployees.length, cardClass, countClass };
    })
    .filter((item): item is SiteAlertItem => item !== null)
    .sort((a, b) => {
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

function clearDashboardFilters(): void {
  el<HTMLSelectElement>('dashSupervisorFilter').value = '';
  el<HTMLSelectElement>('dashExpireYearFilter').value = '';
  el<HTMLSelectElement>('dashExpireMonthFilter').value = '';
  el<HTMLSelectElement>('dashLineFilter').value = '';
  el<HTMLSelectElement>('dashSiteFilter').value = '';
  el<HTMLSelectElement>('dashRecertifyFilter').value = '';
  el<HTMLSelectElement>('dashPositionFilter').value = '';
  updateDashboard();
  showNotification('ล้างตัวกรองแดชบอร์ดเรียบร้อยแล้ว', 'info');
}

function getRecertifyClass(recertify?: string): string {
  const type = (recertify || '').toUpperCase();
  if (type === 'AUTO') return 'recertify-auto';
  if (type === 'YEAR') return 'recertify-year';
  if (type === 'SECURE') return 'recertify-secure';
  if (type === 'OJT') return 'recertify-ojt';
  return 'recertify-other';
}

function bindPhotoClicks(container: HTMLElement): void {
  container.querySelectorAll<HTMLImageElement>('img[data-photo-name]').forEach((img) => {
    img.addEventListener('error', () => {
      if (img.src !== DEFAULT_AVATAR_SM) img.src = DEFAULT_AVATAR_SM;
    });
    img.addEventListener('click', () => {
      openPhotoModal(img.dataset.photoUrl || '', img.dataset.photoName || '', img.dataset.photoDetails || '');
    });
  });
}

// Employees table
function updateEmployeesTable(): void {
  const tbody = el<HTMLElement>('employeesTable');
  const searchTerm = el<HTMLInputElement>('searchInput').value.toLowerCase();
  const statusFilter = el<HTMLSelectElement>('statusFilter').value;
  const supervisorFilter = Array.from(el<HTMLSelectElement>('supervisorFilter').selectedOptions)
    .map((o) => o.value)
    .filter((v) => v !== '');
  const expireYearFilter = Array.from(el<HTMLSelectElement>('expireYearFilter').selectedOptions)
    .map((o) => o.value)
    .filter((v) => v !== '');
  const expireMonthFilter = Array.from(el<HTMLSelectElement>('expireMonthFilter').selectedOptions)
    .map((o) => o.value)
    .filter((v) => v !== '');
  const lineFilter = Array.from(el<HTMLSelectElement>('lineFilter').selectedOptions)
    .map((o) => o.value)
    .filter((v) => v !== '');
  const siteFilter = el<HTMLSelectElement>('siteFilter').value;
  const recertifyFilter = Array.from(el<HTMLSelectElement>('recertifyFilter').selectedOptions)
    .map((o) => o.value)
    .filter((v) => v !== '');
  const positionFilter = el<HTMLSelectElement>('positionFilter').value;
  const showDeleted = el<HTMLInputElement>('showDeleted').checked;
  const showHiddenEl = optEl<HTMLInputElement>('showHidden');
  const showHidden = Boolean(showHiddenEl && showHiddenEl.checked && hasPermission('edit_employee'));

  const filteredEmployees = Object.entries(employees)
    .filter(([, emp]) => {
      if (showDeleted) {
        if (!emp.deleted) return false;
      } else if (showHidden) {
        if (emp.deleted || !emp.hidden) return false;
      } else {
        if (emp.deleted || emp.hidden) return false;
      }

      const daysLeft = calculateDaysLeft(emp.expire);
      const status = getStatus(daysLeft);
      const expireDate = new Date(emp.expire);

      const linkedEn = ceGetLinkedEn(emp);
      const linkedName = ceGetLinkedName(emp);
      const linkedGroup = ceGetLinkedGroup(emp);
      const linkedPos = ceGetLinkedPosition(emp);
      const linkedSup = ceGetLinkedSupervisor(emp);
      const matchesSearch =
        linkedName.toLowerCase().includes(searchTerm) ||
        linkedEn.toLowerCase().includes(searchTerm) ||
        Boolean(emp.en && emp.en.toLowerCase().includes(searchTerm)) ||
        Boolean(emp.EN && emp.EN.toLowerCase().includes(searchTerm)) ||
        linkedGroup.toLowerCase().includes(searchTerm) ||
        linkedSup.toLowerCase().includes(searchTerm) ||
        linkedPos.toLowerCase().includes(searchTerm);

      return (
        matchesSearch &&
        (!statusFilter || status === statusFilter) &&
        (supervisorFilter.length === 0 || supervisorFilter.includes(linkedSup)) &&
        (expireYearFilter.length === 0 || expireYearFilter.includes(expireDate.getFullYear().toString())) &&
        (expireMonthFilter.length === 0 || expireMonthFilter.includes((expireDate.getMonth() + 1).toString())) &&
        (lineFilter.length === 0 || lineFilter.includes(emp.line || emp.Line || '')) &&
        (!siteFilter || emp.site === siteFilter) &&
        (recertifyFilter.length === 0 || recertifyFilter.includes(emp.recertify || '')) &&
        (!positionFilter || linkedPos === positionFilter)
      );
    })
    .sort(([, a], [, b]) => new Date(a.expire).getTime() - new Date(b.expire).getTime());

  const countEl = el<HTMLElement>('employeeCount');
  const totalCount = filteredEmployees.length;
  const totalEmployees = Object.values(employees).filter((emp) => {
    if (showDeleted) return Boolean(emp.deleted);
    if (showHidden) return !emp.deleted && Boolean(emp.hidden);
    return !emp.deleted && !emp.hidden;
  }).length;
  const monthNames = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

  if (
    searchTerm ||
    statusFilter ||
    supervisorFilter.length > 0 ||
    expireYearFilter.length > 0 ||
    expireMonthFilter.length > 0 ||
    lineFilter.length > 0 ||
    siteFilter ||
    recertifyFilter.length > 0 ||
    positionFilter
  ) {
    const filterDetails: string[] = [];
    if (searchTerm) filterDetails.push(`Search: "${escapeHtml(searchTerm)}"`);
    if (statusFilter) filterDetails.push(`Status: ${escapeHtml(statusFilter)}`);
    if (supervisorFilter.length > 0) filterDetails.push(`Supervisor: ${escapeHtml(supervisorFilter.join(', '))}`);
    if (expireYearFilter.length > 0) filterDetails.push(`Expire Year: ${escapeHtml(expireYearFilter.join(', '))}`);
    if (expireMonthFilter.length > 0) {
      filterDetails.push(`Expire Month: ${escapeHtml(expireMonthFilter.map((m) => monthNames[parseInt(m, 10)] || m).join(', '))}`);
    }
    if (lineFilter.length > 0) filterDetails.push(`Line: ${escapeHtml(lineFilter.join(', '))}`);
    if (siteFilter) filterDetails.push(`Site: ${escapeHtml(siteFilter)}`);
    if (recertifyFilter.length > 0) filterDetails.push(`Recertify: ${escapeHtml(recertifyFilter.join(', '))}`);
    if (positionFilter) filterDetails.push(`Position: ${escapeHtml(positionFilter)}`);

    countEl.innerHTML = `
      <div style="font-size: 1rem; margin-bottom: 0.5rem;">
        แสดงผลการค้นหา: <strong>${totalCount}</strong> คน จากทั้งหมด <strong>${totalEmployees}</strong> คน${showHidden ? ' (ที่ซ่อนไว้)' : ''}
      </div>
      <div style="font-size: 0.85rem; color: #6b7280; line-height: 1.4;">
        ${filterDetails.join(' | ')}
      </div>
    `;
  } else {
    countEl.textContent = showHidden
      ? `จำนวนพนักงานที่ซ่อนไว้: ${totalCount} คน`
      : `จำนวนพนักงานทั้งหมด: ${totalCount} คน`;
  }

  const totalPages = Math.ceil(filteredEmployees.length / itemsPerPage);
  const startIndex = (employeesPage - 1) * itemsPerPage;
  const paginatedEmployees = filteredEmployees.slice(startIndex, startIndex + itemsPerPage);

  const hideIconSvg =
    '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
  const unhideIconSvg =
    '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';

  tbody.innerHTML = paginatedEmployees
    .map(([id, emp]) => {
      const daysLeft = calculateDaysLeft(emp.expire);
      const status = getStatus(daysLeft);
      const statusClass = status.toLowerCase().replace(' ', '-');
      const isUrgent = daysLeft <= 10;
      const isHidden = Boolean(emp.hidden) && !emp.deleted;
      const photoUrl = sanitizeImageUrl(emp.picture, DEFAULT_AVATAR_SM);
      const enVal = ceGetLinkedEn(emp) || '-';
      const enTitle = ceGetLinkedEnTitle(emp);
      const nameVal = ceGetLinkedName(emp);
      const nameTitle = ceGetLinkedNameTitle(emp);
      const groupVal = ceGetLinkedGroup(emp);
      const groupTitle = ceGetLinkedGroupTitle(emp);
      const posVal = ceGetLinkedPosition(emp);
      const posTitle = ceGetLinkedPositionTitle(emp);
      const supVal = ceGetLinkedSupervisor(emp) || '-';
      const supTitle = ceGetLinkedSupervisorTitle(emp);
      const details = `${enVal} | ${posVal} | ${supVal}`;

      return `
        <tr class="${emp.deleted ? 'deleted-row' : isHidden ? 'hidden-row' : ''} ${isUrgent ? 'urgent-expiry' : ''}">
          <td>
            <img src="${escapeHtml(photoUrl)}"
                 alt="${escapeHtml(nameVal)}"
                 class="employee-photo"
                 referrerpolicy="no-referrer"
                 data-photo-url="${escapeHtml(emp.picture ? photoUrl : '')}"
                 data-photo-name="${escapeHtml(nameVal)}"
                 data-photo-details="${escapeHtml(details)}">
          </td>
          <td${enTitle ? ` title="${escapeHtml(enTitle)}"` : ''}>${escapeHtml(enVal)}</td>
          <td${nameTitle ? ` title="${escapeHtml(nameTitle)}"` : ''}>${escapeHtml(nameVal)}${isHidden ? '<span class="hidden-badge">Hidden</span>' : ''}</td>
          <td${groupTitle ? ` title="${escapeHtml(groupTitle)}"` : ''}>${escapeHtml(groupVal)}</td>
          <td${posTitle ? ` title="${escapeHtml(posTitle)}"` : ''}>${escapeHtml(posVal)}</td>
          <td>${escapeHtml(formatDate(emp.doh || emp.dohEmploy))}</td>
          <td${supTitle ? ` title="${escapeHtml(supTitle)}"` : ''}>${escapeHtml(supVal)}</td>
          <td>${escapeHtml(emp.site)}</td>
          <td>${escapeHtml(emp.line || emp.Line || '-')}</td>
          <td><span class="${getRecertifyClass(emp.recertify)}">${escapeHtml(emp.recertify)}</span></td>
          <td>${escapeHtml(formatDate(emp.expire))}</td>
          <td>${daysLeft}</td>
          <td><span class="status-badge status-${statusClass}">${escapeHtml(status)}</span></td>
          <td>
            <div class="action-buttons">
              ${
                emp.deleted
                  ? `<button class="btn btn-success btn-sm" data-action="restore" data-id="${escapeHtml(id)}">Restore</button>
                     <button class="btn btn-danger btn-sm" data-action="perm-delete" data-id="${escapeHtml(id)}" style="background: #7f1d1d;">Delete</button>`
                  : `<button class="btn btn-sm" data-action="edit" data-id="${escapeHtml(id)}">Edit</button>
                     <button class="btn btn-danger btn-sm" data-action="delete" data-id="${escapeHtml(id)}">Delete</button>
                     ${
                       isHidden
                         ? `<button type="button" class="btn btn-sm btn-unhide" data-action="unhide" data-id="${escapeHtml(id)}" title="แสดงพนักงาน" aria-label="แสดงพนักงาน">${unhideIconSvg}</button>`
                         : `<button type="button" class="btn btn-sm btn-hide" data-action="hide" data-id="${escapeHtml(id)}" title="ซ่อนพนักงาน" aria-label="ซ่อนพนักงาน">${hideIconSvg}</button>`
                     }`
              }
            </div>
          </td>
        </tr>
      `;
    })
    .join('');

  bindPhotoClicks(tbody);
  tbody.querySelectorAll<HTMLButtonElement>('button[data-action]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id || '';
      const action = btn.dataset.action;
      if (action === 'edit') editEmployee(id);
      else if (action === 'delete') void deleteEmployee(id);
      else if (action === 'hide') void toggleHideEmployee(id, true);
      else if (action === 'unhide') void toggleHideEmployee(id, false);
      else if (action === 'restore') void restoreEmployee(id);
      else if (action === 'perm-delete') void permanentDeleteEmployee(id);
    });
  });

  renderPagination('employeesPagination', employeesPage, totalPages, (page) => {
    employeesPage = page;
    updateEmployeesTable();
  });
  updateTableActionButtons();
}

function renderPagination(containerId: string, current: number, totalPages: number, onChange: (page: number) => void): void {
  const pagination = el<HTMLElement>(containerId);
  if (totalPages <= 1) {
    pagination.innerHTML = '';
    return;
  }

  let html = `<button ${current === 1 ? 'disabled' : ''} data-page="${current - 1}">Previous</button>`;
  for (let i = 1; i <= totalPages; i++) {
    if (i === current || i === 1 || i === totalPages || (i >= current - 2 && i <= current + 2)) {
      html += `<button class="${i === current ? 'active' : ''}" data-page="${i}">${i}</button>`;
    } else if (i === current - 3 || i === current + 3) {
      html += '<span>...</span>';
    }
  }
  html += `<button ${current === totalPages ? 'disabled' : ''} data-page="${current + 1}">Next</button>`;
  pagination.innerHTML = html;

  pagination.querySelectorAll<HTMLButtonElement>('button[data-page]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const page = Number(btn.dataset.page);
      if (Number.isInteger(page) && page >= 1 && page <= totalPages) onChange(page);
    });
  });
}

function closeAllMultiDropdowns(): void {
  document.querySelectorAll('.multi-dropdown.open').forEach((elWrap) => {
    elWrap.classList.remove('open');
    const bt = elWrap.querySelector('.multi-dropdown-toggle');
    if (bt) bt.setAttribute('aria-expanded', 'false');
  });
}

function updateMultiDropdownLabel(wrapper: Element): void {
  const selectId = wrapper.getAttribute('data-multi-id');
  const select = selectId ? optEl<HTMLSelectElement>(selectId) : null;
  const labelEl = wrapper.querySelector('.multi-dropdown-label');
  if (!select || !labelEl) return;
  const placeholder = wrapper.getAttribute('data-placeholder') || 'All';
  const selected = Array.from(select.options)
    .filter((o) => o.selected && o.value !== '')
    .map((o) => o.textContent || o.value);
  if (selected.length === 0) {
    labelEl.textContent = placeholder;
    labelEl.classList.remove('has-selection');
  } else if (selected.length === 1) {
    labelEl.textContent = selected[0];
    labelEl.classList.add('has-selection');
  } else {
    labelEl.textContent = `เลือก ${selected.length} รายการ`;
    labelEl.classList.add('has-selection');
  }
}

function syncMultiDropdown(id: string): void {
  const wrapper = document.querySelector(`.multi-dropdown[data-multi-id="${id}"]`);
  const select = optEl<HTMLSelectElement>(id);
  if (!wrapper || !select) return;
  const listEl = wrapper.querySelector('.multi-dropdown-list');
  const searchInput = wrapper.querySelector<HTMLInputElement>('.multi-dropdown-search');
  const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
  if (!listEl) return;
  listEl.innerHTML = '';
  let shown = 0;
  Array.from(select.options).forEach((opt) => {
    if (!opt.value) return;
    const text = opt.textContent || opt.value;
    if (keyword && !text.toLowerCase().includes(keyword)) return;
    shown++;
    const item = document.createElement('label');
    item.className = 'multi-dropdown-item';
    const cb = document.createElement('input');
    cb.type = 'checkbox';
    cb.checked = opt.selected;
    cb.addEventListener('change', () => {
      opt.selected = cb.checked;
      updateMultiDropdownLabel(wrapper);
      select.dispatchEvent(new Event('change', { bubbles: true }));
    });
    const span = document.createElement('span');
    span.textContent = text;
    span.title = text;
    item.appendChild(cb);
    item.appendChild(span);
    listEl.appendChild(item);
  });
  if (shown === 0) {
    const empty = document.createElement('div');
    empty.className = 'multi-dropdown-empty';
    empty.textContent = 'ไม่พบรายการ';
    listEl.appendChild(empty);
  }
  updateMultiDropdownLabel(wrapper);
}

function initMultiDropdowns(): void {
  document.querySelectorAll('.multi-dropdown').forEach((wrapper) => {
    const toggle = wrapper.querySelector<HTMLButtonElement>('.multi-dropdown-toggle');
    const menu = wrapper.querySelector<HTMLElement>('.multi-dropdown-menu');
    const searchInput = wrapper.querySelector<HTMLInputElement>('.multi-dropdown-search');
    const selectId = wrapper.getAttribute('data-multi-id');
    const select = selectId ? optEl<HTMLSelectElement>(selectId) : null;
    if (toggle) {
      toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = wrapper.classList.contains('open');
        closeAllMultiDropdowns();
        if (!isOpen) {
          wrapper.classList.add('open');
          toggle.setAttribute('aria-expanded', 'true');
          if (searchInput) searchInput.focus();
        }
      });
    }
    if (menu) {
      menu.addEventListener('click', (e) => e.stopPropagation());
    }
    if (searchInput && selectId) {
      searchInput.addEventListener('input', () => syncMultiDropdown(selectId));
    }
    wrapper.querySelectorAll<HTMLButtonElement>('.multi-dropdown-action').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (!select || !selectId) return;
        const act = btn.getAttribute('data-md-action');
        const kw = searchInput ? searchInput.value.trim().toLowerCase() : '';
        Array.from(select.options).forEach((opt) => {
          if (!opt.value) return;
          if (act === 'all') {
            if (!kw || (opt.textContent || opt.value).toLowerCase().includes(kw)) {
              opt.selected = true;
            }
          } else {
            opt.selected = false;
          }
        });
        syncMultiDropdown(selectId);
        select.dispatchEvent(new Event('change', { bubbles: true }));
      });
    });
  });
  document.addEventListener('click', closeAllMultiDropdowns);
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      const openInsideAllHist = document.querySelector('#allEditHistoryModal .multi-dropdown.open');
      closeAllMultiDropdowns();
      if (openInsideAllHist) return;
      const alertModal = optEl<HTMLElement>('siteAlertModal');
      if (alertModal && alertModal.classList.contains('active')) closeSiteAlertModal();
      const empHistModal = optEl<HTMLElement>('employeeHistoryModal');
      if (empHistModal && empHistModal.classList.contains('active')) {
        closeEmployeeEditHistoryModal();
        return;
      }
      const allHistModal = optEl<HTMLElement>('allEditHistoryModal');
      if (allHistModal && allHistModal.classList.contains('active')) {
        closeAllEditHistoryModal();
        return;
      }
      const ceSubModal = optEl<HTMLElement>('ceSubListModal');
      if (ceSubModal && ceSubModal.classList.contains('active')) {
        closeCeSubListModal();
        return;
      }
      const ceCertModal = optEl<HTMLElement>('ceCertListModal');
      if (ceCertModal && ceCertModal.classList.contains('active')) {
        closeCeCertListModal();
        return;
      }
      const ceModal = optEl<HTMLElement>('companyEmpModal');
      if (ceModal && ceModal.classList.contains('active')) closeCompanyEmpModal();
      ceCloseMultiDropdowns('');
    }
  });
}

function populateDropdowns(): void {
  const activeEmps = Object.values(employees).filter((emp) => !emp.deleted && !emp.hidden);
  const uniqueSorted = (values: Array<string | undefined>): string[] =>
    [...new Set(values.filter((v): v is string => Boolean(v)))].sort();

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
    ...new Set(activeEmps.filter((emp) => emp.expire).map((emp) => String(new Date(emp.expire).getFullYear()))),
  ].sort((a, b) => Number(a) - Number(b));

  const fillSelect = (id: string, options: string[], label: string) => {
    const select = optEl<HTMLSelectElement>(id);
    if (!select) return;
    const currentValues = select.multiple
      ? Array.from(select.selectedOptions).map((o) => o.value)
      : [select.value];

    select.innerHTML = select.multiple ? '' : `<option value="">All ${escapeHtml(label)}</option>`;
    options.forEach((opt) => {
      const optionEl = document.createElement('option');
      optionEl.value = opt;
      optionEl.textContent = opt;
      if (currentValues.includes(opt)) optionEl.selected = true;
      select.appendChild(optionEl);
    });
    syncMultiDropdown(id);
  };

  fillSelect('supervisorFilter', supervisors, 'Supervisors');
  fillSelect('lineFilter', linesFromEmployees, 'Lines');
  fillSelect('siteFilter', sitesFromEmployees, 'Sites');
  fillSelect('recertifyFilter', allRecertifyTypes, 'Types');
  fillSelect('positionFilter', allPositions, 'Positions');
  fillSelect('expireYearFilter', expireYears, 'Years');
  syncMultiDropdown('expireMonthFilter');

  fillSelect('expireSupervisorFilter', supervisors, 'Supervisors');
  fillSelect('expireLineFilter', linesFromEmployees, 'Lines');
  fillSelect('expireSiteFilter', sitesFromEmployees, 'Sites');
  fillSelect('expireRecertifyFilter', allRecertifyTypes, 'Types');
  fillSelect('expirePositionFilter', allPositions, 'Positions');
  fillSelect('expireExpireYearFilter', expireYears, 'Years');
  syncMultiDropdown('expireExpireMonthFilter');

  fillSelect('dashSupervisorFilter', supervisors, 'Supervisors');
  fillSelect('dashLineFilter', linesFromEmployees, 'Lines');
  fillSelect('dashSiteFilter', sitesFromEmployees, 'Sites');
  fillSelect('dashRecertifyFilter', allRecertifyTypes, 'Types');
  fillSelect('dashPositionFilter', allPositions, 'Positions');
  fillSelect('dashExpireYearFilter', expireYears, 'Years');

  const fillDatalist = (id: string, options: string[]) => {
    const datalist = optEl<HTMLDataListElement>(id);
    if (!datalist) return;
    datalist.innerHTML = '';
    options.forEach((opt) => {
      const optionEl = document.createElement('option');
      optionEl.value = opt;
      datalist.appendChild(optionEl);
    });
  };

  fillDatalist('groupList', allGroups);
  fillDatalist('positionList', allPositions);
  fillDatalist('lineList', allLines);
  fillDatalist('siteList', allSites);
  fillDatalist('supervisorList', supervisors);
  fillDatalist('recertifyList', allRecertifyTypes);
}

// Employee CRUD
async function saveEmployee(employeeData: EmployeeRecord): Promise<void> {
  const permissionAction = editingEmployee ? 'edit_employee' : 'add_employee';
  if (!checkPermissionAndShow(permissionAction)) return;

  if (!editingEmployee) {
    const existingEmployee = Object.entries(employees).find(
      ([, emp]) => !emp.deleted && (emp.en === employeeData.en || emp.EN === employeeData.en),
    );
    if (existingEmployee) {
      const confirmDuplicate = await showModernConfirm(
        `พบ EN ${employeeData.en} ในระบบอยู่แล้ว (${existingEmployee[1].name})\nคุณต้องการเพิ่มซ้ำหรือไม่?`,
        'เพิ่มซ้ำ',
        'ยกเลิก',
        'warning',
      );
      if (!confirmDuplicate) return;
    }
  }

  const action = editingEmployee ? 'แก้ไข' : 'เพิ่ม';
  const confirmed = await showModernConfirm(
    `คุณแน่ใจหรือไม่ที่จะ${action}ข้อมูลพนักงาน ${employeeData.name}?`,
    action === 'เพิ่ม' ? 'เพิ่มข้อมูล' : 'บันทึกการแก้ไข',
    'ยกเลิก',
  );
  if (!confirmed) return;

  try {
    if (editingEmployee) {
      await apiRequest(`/api/employees/${encodeURIComponent(editingEmployee)}`, {
        method: 'PUT',
        body: JSON.stringify(employeeData),
      });
    } else {
      await apiRequest('/api/employees', {
        method: 'POST',
        body: JSON.stringify(employeeData),
      });
    }
    await fetchSections(['employees', 'logs']);
    showNotification(`${action}ข้อมูลพนักงาน ${employeeData.name} เรียบร้อยแล้ว`, 'success');
    closeEmployeeModal();
  } catch (err) {
    const msg = err instanceof Error ? err.message : 'ไม่สามารถบันทึกข้อมูลพนักงานได้';
    showNotification(msg, 'error');
  }
}

async function deleteEmployee(id: string): Promise<void> {
  if (!checkPermissionAndShow('delete_employee')) return;
  const emp = employees[id];
  if (!emp) return;
  if (!(await showModernConfirm(`คุณแน่ใจหรือไม่ที่จะลบพนักงาน ${emp.name}?`, 'ลบข้อมูล', 'ยกเลิก', 'danger'))) return;

  try {
    await apiRequest(`/api/employees/${encodeURIComponent(id)}/delete`, { method: 'POST' });
    await fetchSections(['employees', 'logs']);
    showNotification(`ลบข้อมูลพนักงาน ${emp.name} เรียบร้อยแล้ว`, 'success');
  } catch {
    showNotification('ไม่สามารถลบข้อมูลพนักงานได้', 'error');
  }
}

async function toggleHideEmployee(id: string, hide: boolean): Promise<void> {
  if (!checkPermissionAndShow('edit_employee')) return;
  const emp = employees[id];
  if (!emp) return;
  const verb = hide ? 'ซ่อน' : 'แสดง';
  const msg = hide
    ? `คุณต้องการซ่อนพนักงาน ${emp.name} หรือไม่?\n(พนักงานจะไม่แสดงในหน้าหลัก, Dashboard และหน้า Expire)`
    : `คุณต้องการยกเลิกการซ่อนและแสดงพนักงาน ${emp.name} อีกครั้งหรือไม่?`;
  if (!(await showModernConfirm(msg, `${verb}พนักงาน`, 'ยกเลิก', hide ? 'warning' : 'success'))) return;

  try {
    await apiRequest(`/api/employees/${encodeURIComponent(id)}/hide`, {
      method: 'POST',
      body: JSON.stringify({ hidden: hide }),
    });
    await fetchSections(['employees', 'logs']);
    showNotification(`${verb}พนักงาน ${emp.name} เรียบร้อยแล้ว`, 'success');
  } catch (err) {
    const errMsg = err instanceof Error ? err.message : `ไม่สามารถ${verb}พนักงานได้`;
    showNotification(errMsg, 'error');
  }
}

async function restoreEmployee(id: string): Promise<void> {
  if (!checkPermissionAndShow('restore_employee')) return;
  const emp = employees[id];
  if (!emp) return;
  if (!(await showModernConfirm(`คุณต้องการกู้คืนข้อมูลพนักงาน ${emp.name} หรือไม่?`, 'กู้คืนข้อมูล', 'ยกเลิก', 'success'))) return;

  try {
    await apiRequest(`/api/employees/${encodeURIComponent(id)}/restore`, { method: 'POST' });
    await fetchSections(['employees', 'logs']);
    showNotification(`กู้คืนข้อมูลพนักงาน ${emp.name} เรียบร้อยแล้ว`, 'success');
  } catch {
    showNotification('ไม่สามารถกู้คืนข้อมูลพนักงานได้', 'error');
  }
}

async function permanentDeleteEmployee(id: string): Promise<void> {
  if (!checkPermissionAndShow('delete_employee')) return;
  const employee = employees[id];
  if (!employee) return;
  const confirmMessage = `⚠️ คำเตือน: การลบถาวร\n\nคุณต้องการลบข้อมูลพนักงาน ${employee.name} ออกจากระบบถาวรหรือไม่?\n\nข้อมูลที่ลบแล้วจะไม่สามารถกู้คืนได้อีก`;
  if (!(await showModernConfirm(confirmMessage, 'ลบถาวร', 'ยกเลิก', 'danger'))) return;

  try {
    await apiRequest(`/api/employees/${encodeURIComponent(id)}`, { method: 'DELETE' });
    await fetchSections(['employees', 'logs']);
    showNotification(`ลบข้อมูลพนักงาน ${employee.name} ออกจากระบบถาวรเรียบร้อยแล้ว`, 'success');
  } catch {
    showNotification('ไม่สามารถลบข้อมูลพนักงานถาวรได้', 'error');
  }
}

function editEmployee(id: string): void {
  if (!checkPermissionAndShow('edit_employee')) return;
  const emp = employees[id];
  if (!emp) return;
  editingEmployee = id;

  el<HTMLElement>('employeeModalTitle').textContent = 'Edit Employee';
  el<HTMLInputElement>('empEN').value = ceGetLinkedEn(emp);
  el<HTMLInputElement>('empName').value = ceGetLinkedName(emp);

  const pictureUrl = emp.picture || '';
  let pictureDigits = '';
  const match = pictureUrl.match(/\/(\d{6})\.jpg$/);
  if (match) pictureDigits = match[1];
  el<HTMLInputElement>('empPicture').value = pictureDigits;

  el<HTMLInputElement>('empGroup').value = ceGetLinkedGroup(emp);
  el<HTMLInputElement>('empPosition').value = ceGetLinkedPosition(emp);
  el<HTMLInputElement>('empSupervisor').value = ceGetLinkedSupervisor(emp);
  el<HTMLInputElement>('empLine').value = emp.line || emp.Line || '';
  el<HTMLInputElement>('empSite').value = emp.site;
  el<HTMLInputElement>('empRecertify').value = emp.recertify;
  el<HTMLInputElement>('empDohEmploy').value = emp.doh || emp.dohEmploy || '';
  el<HTMLInputElement>('empExpire').value = emp.expire;

  const preview = el<HTMLElement>('picturePreview');
  const previewImage = el<HTMLImageElement>('previewImage');
  const urlDisplay = el<HTMLElement>('pictureUrlDisplay');

  if (pictureDigits) {
    urlDisplay.textContent = `Full URL: ${pictureUrl}`;
    previewImage.src = sanitizeImageUrl(pictureUrl, '');
    preview.style.display = 'block';
    previewImage.onerror = () => {
      preview.style.display = 'none';
      urlDisplay.textContent = `Full URL: ${pictureUrl} (Image not found)`;
    };
  } else {
    preview.style.display = 'none';
    urlDisplay.textContent = '';
  }

  el<HTMLElement>('recertificationUpdateSection').style.display = 'block';
  const today = new Date().toISOString().split('T')[0];
  el<HTMLElement>('startDateDisplay').textContent = `Start Date: Today (${today})`;
  el<HTMLInputElement>('startFromToday').checked = true;
  el<HTMLElement>('customStartDateGroup').style.display = 'none';
  updateRecertificationButtons();
  const histBtn = optEl<HTMLButtonElement>('empEditHistoryBtn');
  const histCountEl = optEl<HTMLElement>('empEditHistoryCount');
  if (histBtn) histBtn.style.display = 'inline-flex';
  if (histCountEl) histCountEl.textContent = String(getEmployeeHistoryLogs(emp).length);
  el<HTMLElement>('employeeModal').classList.add('active');
}

function openAddEmployeeModal(): void {
  if (!checkPermissionAndShow('add_employee')) return;
  editingEmployee = null;
  el<HTMLElement>('employeeModalTitle').textContent = 'Add Employee';
  const histBtnAdd = optEl<HTMLButtonElement>('empEditHistoryBtn');
  const histCountAdd = optEl<HTMLElement>('empEditHistoryCount');
  if (histBtnAdd) histBtnAdd.style.display = 'none';
  if (histCountAdd) histCountAdd.textContent = '0';
  el<HTMLFormElement>('employeeForm').reset();
  el<HTMLElement>('picturePreview').style.display = 'none';
  el<HTMLElement>('pictureUrlDisplay').textContent = '';
  el<HTMLElement>('calculatedExpire').style.display = 'none';
  el<HTMLSelectElement>('expireDateMode').value = 'manual';
  el<HTMLElement>('recertificationUpdateSection').style.display = 'none';
  el<HTMLElement>('enNotification').style.display = 'none';
  const cBtnOpen = optEl<HTMLElement>('companyAutoFillBtn');
  if (cBtnOpen) cBtnOpen.style.display = 'none';
  lastCompanyLookupData = null;
  companyLookupSeq++;
  if (companyLookupTimer !== null) window.clearTimeout(companyLookupTimer);
  toggleExpireDateMode();
  el<HTMLElement>('employeeModal').classList.add('active');
}

function closeEmployeeModal(): void {
  closeEmployeeEditHistoryModal();
  el<HTMLElement>('employeeModal').classList.remove('active');
  const histBtnClose = optEl<HTMLButtonElement>('empEditHistoryBtn');
  const histCountClose = optEl<HTMLElement>('empEditHistoryCount');
  if (histBtnClose) histBtnClose.style.display = 'none';
  if (histCountClose) histCountClose.textContent = '0';
  el<HTMLElement>('picturePreview').style.display = 'none';
  el<HTMLElement>('pictureUrlDisplay').textContent = '';
  el<HTMLElement>('calculatedExpire').style.display = 'none';
  el<HTMLSelectElement>('expireDateMode').value = 'manual';
  el<HTMLElement>('enNotification').style.display = 'none';
  const cBtnClose = optEl<HTMLElement>('companyAutoFillBtn');
  if (cBtnClose) cBtnClose.style.display = 'none';
  lastCompanyLookupData = null;
  companyLookupSeq++;
  if (companyLookupTimer !== null) window.clearTimeout(companyLookupTimer);
  el<HTMLElement>('recertificationUpdateSection').style.display = 'none';
  el<HTMLElement>('recertificationPreview').style.display = 'none';
  toggleExpireDateMode();
  editingEmployee = null;
  existingEmployeeData = null;
}

let empHistoryFilter: 'all' | 'edit' = 'all';
let empHistoryTargetId: string | null = null;

const EMP_HIST_ALLOWED_TYPES: Record<string, boolean> = {
  ADD: true,
  EDIT: true,
  HIDE: true,
  UNHIDE: true,
  DELETE: true,
  RESTORE: true,
  PERMANENT_DELETE: true,
};

const EMP_HIST_FIELD_LABELS: Record<string, string> = {
  en: 'E/N',
  name: 'Full Name',
  group: 'Group',
  position: 'Position',
  supervisor: 'Supervisor',
  line: 'Line',
  site: 'Site',
  recertify: 'Recertify',
  doh: 'DOH',
  expire: 'Expire Date',
  picture: 'Picture',
};

const EMP_HIST_TYPE_NOTES: Record<string, string> = {
  ADD: 'เพิ่มข้อมูลพนักงานเข้าระบบ',
  HIDE: 'ซ่อนข้อมูลพนักงานจากตารางหลัก',
  UNHIDE: 'ยกเลิกการซ่อนข้อมูลพนักงาน',
  DELETE: 'ย้ายพนักงานไปรายการที่ลบ (Soft Delete)',
  RESTORE: 'กู้คืนข้อมูลพนักงานกลับมาใช้งาน',
  PERMANENT_DELETE: 'ลบข้อมูลพนักงานออกจากระบบถาวร',
};

function getEmployeeHistoryLogs(emp: EmployeeRecord): LogRecord[] {
  if (!emp || !logs) return [];
  const targetEn = String(ceGetLinkedEn(emp) || emp.en || emp.EN || '').trim().toUpperCase();
  const targetName = String(ceGetLinkedName(emp) || emp.name || '').trim().toLowerCase();
  const matched: LogRecord[] = [];
  Object.values(logs).forEach((log) => {
    if (!log || !log.type || !EMP_HIST_ALLOWED_TYPES[log.type]) return;
    const p = (log.payload || {}) as Record<string, unknown>;
    const logEn = String(p.EN || p.en || '').trim().toUpperCase();
    const logName = String(p.employee || '').trim().toLowerCase();
    const enChange = log.changes && log.changes.en ? log.changes.en : null;
    const fromEn = enChange?.from ? String(enChange.from).trim().toUpperCase() : '';
    const toEn = enChange?.to ? String(enChange.to).trim().toUpperCase() : '';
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

function formatEmpHistValDisplay(field: string, rawVal: unknown): { text: string; title: string } {
  const val = rawVal === null || rawVal === undefined ? '' : String(rawVal).trim();
  if (!val) return { text: '(ว่าง)', title: '' };
  if (field === 'picture') {
    const idx = val.lastIndexOf('/');
    if (idx >= 0 && idx < val.length - 1) {
      return { text: val.slice(idx + 1), title: val };
    }
  }
  return { text: val, title: '' };
}

function renderEmployeeEditHistoryModal(): void {
  const emp = empHistoryTargetId ? employees[empHistoryTargetId] : null;
  const listEl = optEl<HTMLElement>('empHistList');
  const badgeEl = optEl<HTMLElement>('empHistBadgeCount');
  const summaryEl = optEl<HTMLElement>('empHistSummary');
  if (!listEl) return;
  const allLogs = emp ? getEmployeeHistoryLogs(emp) : [];
  const editCount = allLogs.filter((l) => l.type === 'EDIT').length;
  const visibleLogs = empHistoryFilter === 'edit' ? allLogs.filter((l) => l.type === 'EDIT') : allLogs;
  if (badgeEl) badgeEl.textContent = `${allLogs.length} รายการ`;
  if (summaryEl) summaryEl.textContent = `ทั้งหมด ${allLogs.length} รายการ • Edit ${editCount} ครั้ง`;
  document.querySelectorAll<HTMLButtonElement>('[data-emp-hist-filter]').forEach((btn) => {
    const f = btn.getAttribute('data-emp-hist-filter');
    btn.classList.toggle('active', f === empHistoryFilter);
  });
  if (visibleLogs.length === 0) {
    const msg =
      empHistoryFilter === 'edit'
        ? 'ยังไม่มีประวัติการแก้ไข (Edit) สำหรับพนักงานคนนี้'
        : 'ยังไม่มีประวัติรายการใดๆ สำหรับพนักงานคนนี้';
    listEl.innerHTML = `<div class="emp-hist-empty"><div class="emp-hist-empty-icon">📭</div><div style="font-weight:700;color:#334155;">${escapeHtml(msg)}</div><div style="font-size:0.78rem;margin-top:0.25rem;">เมื่อมีการบันทึกการแก้ไขข้อมูล รายการจะถูกบันทึกไว้ที่นี่อัตโนมัติ</div></div>`;
    return;
  }
  listEl.innerHTML = visibleLogs
    .map((log) => {
      const t = String(log.type || '').toUpperCase();
      const tClass = `t-${t.toLowerCase()}`;
      const actorId = String(log.by || '-');
      const actorObj = users && users[actorId] ? users[actorId] : null;
      const actorLabel = actorObj?.fullName ? `${actorId} (${actorObj.fullName})` : actorId;
      const timeStr = log.at ? formatTimestamp(log.at) : '-';
      let bodyHtml = '';
      if (log.changes && Object.keys(log.changes).length > 0) {
        const rowsHtml = Object.entries(log.changes)
          .map(([field, change]) => {
            const label = EMP_HIST_FIELD_LABELS[field] || field.charAt(0).toUpperCase() + field.slice(1);
            const oldDisp = formatEmpHistValDisplay(field, change?.from ?? '');
            const newDisp = formatEmpHistValDisplay(field, change?.to ?? '');
            const oldTitle = oldDisp.title ? ` title="${escapeHtml(oldDisp.title)}"` : '';
            const newTitle = newDisp.title ? ` title="${escapeHtml(newDisp.title)}"` : '';
            return `<div class="emp-hist-diff-row">
              <div class="emp-hist-field">${escapeHtml(label)}</div>
              <div class="emp-hist-vals">
                <span class="emp-hist-old"${oldTitle}>${escapeHtml(oldDisp.text)}</span>
                <span class="emp-hist-arrow">→</span>
                <span class="emp-hist-new"${newTitle}>${escapeHtml(newDisp.text)}</span>
              </div>
            </div>`;
          })
          .join('');
        bodyHtml = `<div class="emp-hist-changes">${rowsHtml}</div>`;
      } else if (t === 'EDIT') {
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
    })
    .join('');
}

function openEmployeeEditHistoryModal(): void {
  if (!editingEmployee || !employees[editingEmployee]) return;
  const modal = optEl<HTMLElement>('employeeHistoryModal');
  if (!modal) return;
  empHistoryTargetId = editingEmployee;
  empHistoryFilter = 'all';
  const emp = employees[editingEmployee];
  const empName = ceGetLinkedName(emp) || emp.name || '-';
  const empEn = ceGetLinkedEn(emp) || emp.en || emp.EN || '-';
  const subEl = optEl<HTMLElement>('empHistSub');
  if (subEl) subEl.textContent = `${empName} • E/N ${empEn}`;
  const avatarWrap = optEl<HTMLElement>('empHistAvatarWrap');
  if (avatarWrap) {
    avatarWrap.innerHTML = '';
    const initials = ceGetInitials(empName, empEn);
    const safePic = sanitizeImageUrl(emp.picture || '', '');
    if (safePic) {
      const img = document.createElement('img');
      img.className = 'emp-hist-avatar';
      img.src = safePic;
      img.alt = empName;
      img.referrerPolicy = 'no-referrer';
      ceAttachAvatarFallback(img, initials, 'emp-hist-avatar-fb');
      avatarWrap.appendChild(img);
    } else {
      const fb = document.createElement('div');
      fb.className = 'emp-hist-avatar-fb';
      fb.textContent = initials;
      avatarWrap.appendChild(fb);
    }
  }
  const bodyEl = modal.querySelector<HTMLElement>('.emp-hist-body');
  if (bodyEl) bodyEl.scrollTop = 0;
  renderEmployeeEditHistoryModal();
  modal.classList.add('active');
}

function closeEmployeeEditHistoryModal(): void {
  optEl<HTMLElement>('employeeHistoryModal')?.classList.remove('active');
  empHistoryTargetId = null;
}

interface AllHistEntry {
  log: LogRecord;
  emp: EmployeeRecord | null;
  empId: string | null;
  displayName: string;
  displayEn: string;
  supDisplay: string;
  lineDisplay: string;
  siteDisplay: string;
  expDisplay: string;
  expMonthDisplay: string;
  supSet: Set<string>;
  lineSet: Set<string>;
  siteSet: Set<string>;
  expYearSet: Set<string>;
  expMonthSet: Set<string>;
}

let allHistTypeFilter: 'edit' | 'all' = 'edit';
let allHistPage = 1;
const ALL_HIST_PAGE_SIZE = 30;
const ALL_HIST_MONTH_NAMES = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

function parseExpireMonthStr(val: unknown): string {
  if (!val) return '';
  const s = String(val).trim();
  const isoMatch = /^(\d{4})-(\d{1,2})-(\d{1,2})/.exec(s);
  if (isoMatch) {
    const m = parseInt(isoMatch[2], 10);
    return m >= 1 && m <= 12 ? String(m) : '';
  }
  const slashMatch = /^(\d{1,2})\/(\d{1,2})\/(\d{4})/.exec(s);
  if (slashMatch) {
    const m = parseInt(slashMatch[1], 10);
    return m >= 1 && m <= 12 ? String(m) : '';
  }
  const d = new Date(s);
  if (!isNaN(d.getTime())) {
    return String(d.getMonth() + 1);
  }
  return '';
}

function parseExpireYearStr(val: unknown): string {
  if (!val) return '';
  const s = String(val).trim();
  const isoMatch = /^(\d{4})-(\d{1,2})-(\d{1,2})/.exec(s);
  if (isoMatch) {
    const y = parseInt(isoMatch[1], 10);
    return y >= 1900 && y <= 2200 ? String(y) : '';
  }
  const slashMatch = /^(\d{1,2})\/(\d{1,2})\/(\d{4})/.exec(s);
  if (slashMatch) {
    const y = parseInt(slashMatch[3], 10);
    return y >= 1900 && y <= 2200 ? String(y) : '';
  }
  const d = new Date(s);
  if (!isNaN(d.getTime())) {
    const y = d.getFullYear();
    return y >= 1900 && y <= 2200 ? String(y) : '';
  }
  return '';
}

function getAllHistMultiValues(selectId: string): string[] {
  const select = optEl<HTMLSelectElement>(selectId);
  if (!select) return [];
  return Array.from(select.options)
    .filter((o) => o.selected && o.value !== '')
    .map((o) => o.value);
}

function buildAllHistEmpIndex(): {
  byEn: Record<string, { id: string; emp: EmployeeRecord }>;
  byName: Record<string, { id: string; emp: EmployeeRecord }>;
} {
  const byEn: Record<string, { id: string; emp: EmployeeRecord }> = Object.create(null);
  const byName: Record<string, { id: string; emp: EmployeeRecord }> = Object.create(null);
  Object.entries(employees || {}).forEach(([id, emp]) => {
    if (!emp) return;
    const en = String(ceGetLinkedEn(emp) || emp.en || emp.EN || '').trim().toUpperCase();
    const name = String(ceGetLinkedName(emp) || emp.name || '').trim().toLowerCase();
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

function setAllHistSelectOptions(
  selectId: string,
  values: string[],
  sortFn?: (a: string, b: string) => number
): void {
  const select = optEl<HTMLSelectElement>(selectId);
  if (!select) return;
  const prevSelected = new Set(getAllHistMultiValues(selectId));
  const uniqueSorted = [...new Set(values.map((v) => String(v || '').trim()).filter(Boolean))].sort(
    sortFn || ((a, b) => a.localeCompare(b))
  );
  select.innerHTML = '';
  uniqueSorted.forEach((val) => {
    const opt = document.createElement('option');
    opt.value = val;
    opt.textContent = val;
    if (prevSelected.has(val)) opt.selected = true;
    select.appendChild(opt);
  });
  syncMultiDropdown(selectId);
}

function populateAllHistFilterOptions(): void {
  const sups: string[] = [];
  const expYears: string[] = [];
  const lines: string[] = [];
  const sites: string[] = [];
  Object.values(employees || {}).forEach((emp) => {
    if (!emp) return;
    const s = ceGetLinkedSupervisor(emp);
    const ey = parseExpireYearStr(emp.expire);
    const l = emp.line || emp.Line || '';
    const st = emp.site || '';
    if (s) sups.push(s);
    if (ey) expYears.push(ey);
    if (l) lines.push(l);
    if (st) sites.push(st);
  });
  Object.values(logs || {}).forEach((log) => {
    if (!log?.changes) return;
    const ch = log.changes;
    if (ch.supervisor) {
      if (ch.supervisor.from) sups.push(String(ch.supervisor.from));
      if (ch.supervisor.to) sups.push(String(ch.supervisor.to));
    }
    if (ch.expire) {
      const fy = parseExpireYearStr(ch.expire.from);
      const ty = parseExpireYearStr(ch.expire.to);
      if (fy) expYears.push(fy);
      if (ty) expYears.push(ty);
    }
    if (ch.line) {
      if (ch.line.from) lines.push(String(ch.line.from));
      if (ch.line.to) lines.push(String(ch.line.to));
    }
    if (ch.site) {
      if (ch.site.from) sites.push(String(ch.site.from));
      if (ch.site.to) sites.push(String(ch.site.to));
    }
  });
  setAllHistSelectOptions('allHistSupervisorFilter', sups);
  setAllHistSelectOptions('allHistExpireYearFilter', expYears, (a, b) => Number(b) - Number(a));
  setAllHistSelectOptions('allHistLineFilter', lines);
  setAllHistSelectOptions('allHistSiteFilter', sites);
  syncMultiDropdown('allHistExpireMonthFilter');
}

function collectAllHistEntries(): AllHistEntry[] {
  const idx = buildAllHistEmpIndex();
  const entries: AllHistEntry[] = [];
  Object.values(logs || {}).forEach((log) => {
    if (!log?.type || !EMP_HIST_ALLOWED_TYPES[log.type]) return;
    const p = (log.payload || {}) as Record<string, unknown>;
    const ch = log.changes || {};
    const logEn = String(p.EN || p.en || '').trim().toUpperCase();
    const logName = String(p.employee || '').trim();
    const fromEn = ch.en?.from ? String(ch.en.from).trim().toUpperCase() : '';
    const toEn = ch.en?.to ? String(ch.en.to).trim().toUpperCase() : '';
    let matched: { id: string; emp: EmployeeRecord } | null = null;
    if (logEn && idx.byEn[logEn]) matched = idx.byEn[logEn];
    else if (toEn && idx.byEn[toEn]) matched = idx.byEn[toEn];
    else if (fromEn && idx.byEn[fromEn]) matched = idx.byEn[fromEn];
    else if (logName && idx.byName[logName.toLowerCase()]) matched = idx.byName[logName.toLowerCase()];
    const emp = matched ? matched.emp : null;
    const empId = matched ? matched.id : null;
    const displayName = emp ? ceGetLinkedName(emp) || emp.name || logName || '-' : logName || '-';
    const displayEn = emp ? ceGetLinkedEn(emp) || emp.en || emp.EN || logEn || '-' : logEn || '-';
    const supVal = emp ? ceGetLinkedSupervisor(emp) || '' : '';
    const lineVal = emp ? String(emp.line || emp.Line || '') : '';
    const siteVal = emp ? String(emp.site || '') : '';
    const expVal = emp ? String(emp.expire || '') : '';
    const supSet = new Set<string>();
    if (supVal) supSet.add(supVal.trim().toLowerCase());
    if (ch.supervisor?.from) supSet.add(String(ch.supervisor.from).trim().toLowerCase());
    if (ch.supervisor?.to) supSet.add(String(ch.supervisor.to).trim().toLowerCase());
    const lineSet = new Set<string>();
    if (lineVal) lineSet.add(lineVal.trim().toLowerCase());
    if (ch.line?.from) lineSet.add(String(ch.line.from).trim().toLowerCase());
    if (ch.line?.to) lineSet.add(String(ch.line.to).trim().toLowerCase());
    const siteSet = new Set<string>();
    if (siteVal) siteSet.add(siteVal.trim().toLowerCase());
    if (ch.site?.from) siteSet.add(String(ch.site.from).trim().toLowerCase());
    if (ch.site?.to) siteSet.add(String(ch.site.to).trim().toLowerCase());
    const expYearSet = new Set<string>();
    const curY = parseExpireYearStr(expVal);
    if (curY) expYearSet.add(curY);
    if (ch.expire?.from) {
      const fy = parseExpireYearStr(ch.expire.from);
      if (fy) expYearSet.add(fy);
    }
    if (ch.expire?.to) {
      const ty = parseExpireYearStr(ch.expire.to);
      if (ty) expYearSet.add(ty);
    }
    const expMonthSet = new Set<string>();
    const curM = parseExpireMonthStr(expVal);
    if (curM) expMonthSet.add(curM);
    if (ch.expire?.from) {
      const fm = parseExpireMonthStr(ch.expire.from);
      if (fm) expMonthSet.add(fm);
    }
    if (ch.expire?.to) {
      const tm = parseExpireMonthStr(ch.expire.to);
      if (tm) expMonthSet.add(tm);
    }
    entries.push({
      log,
      emp,
      empId,
      displayName,
      displayEn,
      supDisplay: supVal || (ch.supervisor?.to ? String(ch.supervisor.to) : ''),
      lineDisplay: lineVal || (ch.line?.to ? String(ch.line.to) : ''),
      siteDisplay: siteVal || (ch.site?.to ? String(ch.site.to) : ''),
      expDisplay: expVal || (ch.expire?.to ? String(ch.expire.to) : ''),
      expMonthDisplay: curM || (ch.expire?.to ? parseExpireMonthStr(ch.expire.to) : ''),
      supSet,
      lineSet,
      siteSet,
      expYearSet,
      expMonthSet,
    });
  });
  entries.sort((a, b) => Number(b.log.at || 0) - Number(a.log.at || 0));
  return entries;
}

function renderAllEditHistoryModal(): void {
  const listEl = optEl<HTMLElement>('allHistList');
  const badgeEl = optEl<HTMLElement>('allHistBadgeCount');
  const summaryEl = optEl<HTMLElement>('allHistSummaryBar');
  const pagEl = optEl<HTMLElement>('allHistPagination');
  if (!listEl) return;
  const selSups = getAllHistMultiValues('allHistSupervisorFilter').map((v) => v.toLowerCase());
  const selYears = getAllHistMultiValues('allHistExpireYearFilter');
  const selMonths = getAllHistMultiValues('allHistExpireMonthFilter');
  const selLines = getAllHistMultiValues('allHistLineFilter').map((v) => v.toLowerCase());
  const selSites = getAllHistMultiValues('allHistSiteFilter').map((v) => v.toLowerCase());
  const searchEl = optEl<HTMLInputElement>('allHistSearch');
  const q = searchEl ? searchEl.value.trim().toLowerCase() : '';
  document.querySelectorAll<HTMLButtonElement>('[data-all-hist-filter]').forEach((btn) => {
    btn.classList.toggle('active', btn.getAttribute('data-all-hist-filter') === allHistTypeFilter);
  });
  const allEntries = collectAllHistEntries();
  const totalEditAll = allEntries.filter((e) => e.log.type === 'EDIT').length;
  const filtered = allEntries.filter((item) => {
    if (allHistTypeFilter === 'edit' && item.log.type !== 'EDIT') return false;
    if (selSups.length > 0 && !selSups.some((s) => item.supSet.has(s))) return false;
    if (selYears.length > 0 && !selYears.some((y) => item.expYearSet.has(y))) return false;
    if (selMonths.length > 0 && !selMonths.some((m) => item.expMonthSet.has(m))) return false;
    if (selLines.length > 0 && !selLines.some((l) => item.lineSet.has(l))) return false;
    if (selSites.length > 0 && !selSites.some((st) => item.siteSet.has(st))) return false;
    if (q) {
      const actorId = String(item.log.by || '');
      const actorName = users && users[actorId]?.fullName ? users[actorId].fullName : '';
      let chText = '';
      if (item.log.changes) {
        Object.entries(item.log.changes).forEach(([fk, ch]) => {
          chText += ` ${fk} ${ch?.from ?? ''} ${ch?.to ?? ''}`;
        });
      }
      const hay =
        `${item.displayEn} ${item.displayName} ${actorId} ${actorName} ${item.supDisplay} ${item.lineDisplay} ${item.siteDisplay}${chText}`.toLowerCase();
      if (!hay.includes(q)) return false;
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
    const showingText =
      filtered.length > 0
        ? `แสดง ${startIdx + 1}–${startIdx + pageItems.length} จาก ${filtered.length} รายการ`
        : 'ไม่พบรายการที่ตรงกับตัวกรอง';
    summaryEl.innerHTML = `<span>${escapeHtml(showingText)}</span><span>ทั้งหมดในระบบ: Edit ${totalEditAll} ครั้ง • รวม ${allEntries.length} รายการ</span>`;
  }
  listEl.innerHTML = '';
  if (pageItems.length === 0) {
    listEl.innerHTML = `<div class="emp-hist-empty"><div class="emp-hist-empty-icon">📭</div><div style="font-weight:700;color:#334155;">ไม่พบประวัติการแก้ไขที่ตรงกับเงื่อนไขที่เลือก</div><div style="font-size:0.78rem;margin-top:0.25rem;">ลองล้างหรือเปลี่ยนตัวกรอง Supervisor, Expire Year, Expire Month, Line หรือ Site</div></div>`;
  } else {
    const canEdit = hasPermission('edit_employee');
    pageItems.forEach((item) => {
      const log = item.log;
      const t = String(log.type || '').toUpperCase();
      const tClass = `t-${t.toLowerCase()}`;
      const card = document.createElement('div');
      card.className = `emp-hist-item ${tClass}`;
      const empRow = document.createElement('div');
      empRow.className = 'all-hist-emp-row';
      const ident = document.createElement('div');
      ident.className = 'all-hist-emp-ident';
      const initials = ceGetInitials(item.displayName, item.displayEn);
      const safePic = item.emp ? sanitizeImageUrl(item.emp.picture || '', '') : '';
      if (safePic) {
        const img = document.createElement('img');
        img.className = 'all-hist-avatar';
        img.src = safePic;
        img.alt = item.displayName;
        img.loading = 'lazy';
        img.referrerPolicy = 'no-referrer';
        ceAttachAvatarFallback(img, initials, 'all-hist-avatar-fb');
        ident.appendChild(img);
      } else {
        const fb = document.createElement('div');
        fb.className = 'all-hist-avatar-fb';
        fb.textContent = initials;
        ident.appendChild(fb);
      }
      const infoBox = document.createElement('div');
      infoBox.style.minWidth = '0';
      const nameLine = document.createElement('div');
      nameLine.className = 'all-hist-emp-name';
      nameLine.innerHTML = `<span>${escapeHtml(item.displayName)}</span><span class="all-hist-en-chip">E/N ${escapeHtml(item.displayEn)}</span>`;
      infoBox.appendChild(nameLine);
      const chipsHtml: string[] = [];
      if (item.supDisplay) chipsHtml.push(`<span class="all-hist-chip">Sup: ${escapeHtml(item.supDisplay)}</span>`);
      if (item.lineDisplay) chipsHtml.push(`<span class="all-hist-chip">Line: ${escapeHtml(item.lineDisplay)}</span>`);
      if (item.siteDisplay) chipsHtml.push(`<span class="all-hist-chip">Site: ${escapeHtml(item.siteDisplay)}</span>`);
      if (item.expDisplay) {
        const mLabel = item.expMonthDisplay
          ? ` (${ALL_HIST_MONTH_NAMES[parseInt(item.expMonthDisplay, 10)] || ''})`
          : '';
        chipsHtml.push(
          `<span class="all-hist-chip is-expire">Expire: ${escapeHtml(item.expDisplay)}${escapeHtml(mLabel)}</span>`
        );
      }
      if (chipsHtml.length > 0) {
        const chipsWrap = document.createElement('div');
        chipsWrap.className = 'all-hist-meta-chips';
        chipsWrap.innerHTML = chipsHtml.join('');
        infoBox.appendChild(chipsWrap);
      }
      ident.appendChild(infoBox);
      empRow.appendChild(ident);
      const rightMeta = document.createElement('div');
      rightMeta.className = 'emp-hist-item-left';
      const actorId = String(log.by || '-');
      const actorObj = users && users[actorId] ? users[actorId] : null;
      const actorLabel = actorObj?.fullName ? `${actorId} (${actorObj.fullName})` : actorId;
      const timeStr = log.at ? formatTimestamp(log.at) : '-';
      rightMeta.innerHTML = `<span class="emp-hist-badge ${escapeHtml(tClass)}">${escapeHtml(t)}</span><span class="emp-hist-by">โดย ${escapeHtml(actorLabel)}</span><span class="emp-hist-time">🕒 ${escapeHtml(timeStr)}</span>`;
      if (canEdit && item.empId && item.emp && !item.emp.deleted) {
        const editBtn = document.createElement('button');
        editBtn.type = 'button';
        editBtn.className = 'all-hist-edit-link';
        editBtn.textContent = '✏️ แก้ไข';
        const targetId = item.empId;
        editBtn.addEventListener('click', () => {
          closeAllEditHistoryModal();
          editEmployee(targetId);
        });
        rightMeta.appendChild(editBtn);
      }
      empRow.appendChild(rightMeta);
      card.appendChild(empRow);
      const bodyDiv = document.createElement('div');
      if (log.changes && Object.keys(log.changes).length > 0) {
        const rowsHtml = Object.entries(log.changes)
          .map(([field, change]) => {
            const label = EMP_HIST_FIELD_LABELS[field] || field.charAt(0).toUpperCase() + field.slice(1);
            const oldDisp = formatEmpHistValDisplay(field, change?.from ?? '');
            const newDisp = formatEmpHistValDisplay(field, change?.to ?? '');
            const oldTitle = oldDisp.title ? ` title="${escapeHtml(oldDisp.title)}"` : '';
            const newTitle = newDisp.title ? ` title="${escapeHtml(newDisp.title)}"` : '';
            return `<div class="emp-hist-diff-row">
              <div class="emp-hist-field">${escapeHtml(label)}</div>
              <div class="emp-hist-vals">
                <span class="emp-hist-old"${oldTitle}>${escapeHtml(oldDisp.text)}</span>
                <span class="emp-hist-arrow">→</span>
                <span class="emp-hist-new"${newTitle}>${escapeHtml(newDisp.text)}</span>
              </div>
            </div>`;
          })
          .join('');
        bodyDiv.className = 'emp-hist-changes';
        bodyDiv.innerHTML = rowsHtml;
      } else if (t === 'EDIT') {
        bodyDiv.className = 'emp-hist-note';
        bodyDiv.textContent = 'ไม่มีการเปลี่ยนแปลงค่าข้อมูล';
      } else {
        bodyDiv.className = 'emp-hist-note';
        bodyDiv.textContent = EMP_HIST_TYPE_NOTES[t] || t;
      }
      card.appendChild(bodyDiv);
      listEl.appendChild(card);
    });
  }
  if (pagEl) {
    pagEl.innerHTML = '';
    if (totalPages > 1) {
      const prevBtn = document.createElement('button');
      prevBtn.type = 'button';
      prevBtn.className = 'all-hist-page-btn';
      prevBtn.textContent = '‹ ก่อนหน้า';
      prevBtn.disabled = allHistPage <= 1;
      prevBtn.addEventListener('click', () => {
        allHistPage--;
        renderAllEditHistoryModal();
        const b = document.querySelector<HTMLElement>('#allEditHistoryModal .all-hist-body');
        if (b) b.scrollTop = 0;
      });
      pagEl.appendChild(prevBtn);
      const startP = Math.max(1, allHistPage - 2);
      const endP = Math.min(totalPages, startP + 4);
      for (let pNum = startP; pNum <= endP; pNum++) {
        const pBtn = document.createElement('button');
        pBtn.type = 'button';
        pBtn.className = `all-hist-page-btn${pNum === allHistPage ? ' active' : ''}`;
        pBtn.textContent = String(pNum);
        const targetP = pNum;
        pBtn.addEventListener('click', () => {
          allHistPage = targetP;
          renderAllEditHistoryModal();
          const b = document.querySelector<HTMLElement>('#allEditHistoryModal .all-hist-body');
          if (b) b.scrollTop = 0;
        });
        pagEl.appendChild(pBtn);
      }
      const nextBtn = document.createElement('button');
      nextBtn.type = 'button';
      nextBtn.className = 'all-hist-page-btn';
      nextBtn.textContent = 'ถัดไป ›';
      nextBtn.disabled = allHistPage >= totalPages;
      nextBtn.addEventListener('click', () => {
        allHistPage++;
        renderAllEditHistoryModal();
        const b = document.querySelector<HTMLElement>('#allEditHistoryModal .all-hist-body');
        if (b) b.scrollTop = 0;
      });
      pagEl.appendChild(nextBtn);
    }
  }
}

function clearAllEditHistoryFilters(): void {
  ['allHistSupervisorFilter', 'allHistExpireYearFilter', 'allHistExpireMonthFilter', 'allHistLineFilter', 'allHistSiteFilter'].forEach((id) => {
    const sel = optEl<HTMLSelectElement>(id);
    if (sel) {
      Array.from(sel.options).forEach((o) => {
        o.selected = false;
      });
    }
    const searchIn = document.querySelector<HTMLInputElement>(
      `.multi-dropdown[data-multi-id="${id}"] .multi-dropdown-search`
    );
    if (searchIn) searchIn.value = '';
    syncMultiDropdown(id);
  });
  const searchEl = optEl<HTMLInputElement>('allHistSearch');
  if (searchEl) searchEl.value = '';
  allHistPage = 1;
  renderAllEditHistoryModal();
}

function openAllEditHistoryModal(): void {
  const modal = optEl<HTMLElement>('allEditHistoryModal');
  if (!modal) return;
  populateAllHistFilterOptions();
  allHistPage = 1;
  renderAllEditHistoryModal();
  const bodyEl = modal.querySelector<HTMLElement>('.all-hist-body');
  if (bodyEl) bodyEl.scrollTop = 0;
  modal.classList.add('active');
}

function closeAllEditHistoryModal(): void {
  closeAllMultiDropdowns();
  optEl<HTMLElement>('allEditHistoryModal')?.classList.remove('active');
}

// Expire page
function updateExpireTable(): void {
  const tbody = el<HTMLElement>('expireTable');
  const rangeFilter = el<HTMLSelectElement>('expireRangeFilter').value;
  const searchTerm = el<HTMLInputElement>('expireSearchInput').value.toLowerCase();
  const supervisorFilter = Array.from(el<HTMLSelectElement>('expireSupervisorFilter').selectedOptions)
    .map((o) => o.value)
    .filter((v) => v !== '');
  const expireYearFilter = Array.from(el<HTMLSelectElement>('expireExpireYearFilter').selectedOptions)
    .map((o) => o.value)
    .filter((v) => v !== '');
  const expireMonthFilter = Array.from(el<HTMLSelectElement>('expireExpireMonthFilter').selectedOptions)
    .map((o) => o.value)
    .filter((v) => v !== '');
  const lineFilter = el<HTMLSelectElement>('expireLineFilter').value;
  const siteFilter = el<HTMLSelectElement>('expireSiteFilter').value;
  const recertifyFilter = Array.from(el<HTMLSelectElement>('expireRecertifyFilter').selectedOptions)
    .map((o) => o.value)
    .filter((v) => v !== '');
  const positionFilter = el<HTMLSelectElement>('expirePositionFilter').value;

  const filteredEmployees = Object.entries(employees)
    .filter(([, emp]) => {
      if (emp.deleted || emp.hidden) return false;
      const daysLeft = calculateDaysLeft(emp.expire);
      const expireDate = new Date(emp.expire);

      let matchesRange = true;
      if (rangeFilter !== 'all') {
        const rangeValue = parseInt(rangeFilter, 10);
        matchesRange = rangeValue === -1 ? daysLeft < 0 : daysLeft >= 0 && daysLeft <= rangeValue;
      }

      const linkedEn = ceGetLinkedEn(emp);
      const linkedName = ceGetLinkedName(emp);
      const linkedGroup = ceGetLinkedGroup(emp);
      const linkedPos = ceGetLinkedPosition(emp);
      const linkedSup = ceGetLinkedSupervisor(emp);
      const matchesSearch =
        linkedName.toLowerCase().includes(searchTerm) ||
        linkedEn.toLowerCase().includes(searchTerm) ||
        Boolean(emp.en && emp.en.toLowerCase().includes(searchTerm)) ||
        Boolean(emp.EN && emp.EN.toLowerCase().includes(searchTerm)) ||
        linkedGroup.toLowerCase().includes(searchTerm) ||
        linkedSup.toLowerCase().includes(searchTerm) ||
        linkedPos.toLowerCase().includes(searchTerm);

      return (
        matchesRange &&
        matchesSearch &&
        (supervisorFilter.length === 0 || supervisorFilter.includes(linkedSup)) &&
        (expireYearFilter.length === 0 || expireYearFilter.includes(expireDate.getFullYear().toString())) &&
        (expireMonthFilter.length === 0 || expireMonthFilter.includes((expireDate.getMonth() + 1).toString())) &&
        (!lineFilter || (emp.line || emp.Line) === lineFilter) &&
        (!siteFilter || emp.site === siteFilter) &&
        (recertifyFilter.length === 0 || recertifyFilter.includes(emp.recertify)) &&
        (!positionFilter || linkedPos === positionFilter)
      );
    })
    .sort(([, a], [, b]) => calculateDaysLeft(a.expire) - calculateDaysLeft(b.expire));

  const expireCountEl = el<HTMLElement>('expireCount');
  const totalCount = filteredEmployees.length;
  const totalExpiring = Object.values(employees).filter((emp) => !emp.deleted && !emp.hidden).length;
  const monthNames = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

  if (
    searchTerm ||
    rangeFilter !== 'all' ||
    supervisorFilter.length > 0 ||
    expireYearFilter.length > 0 ||
    expireMonthFilter.length > 0 ||
    lineFilter ||
    siteFilter ||
    recertifyFilter.length > 0 ||
    positionFilter
  ) {
    const filterDetails: string[] = [];
    if (searchTerm) filterDetails.push(`Search: "${escapeHtml(searchTerm)}"`);
    if (rangeFilter !== 'all') {
      const rangeText = rangeFilter === '-1' ? 'Expired' : `Next ${escapeHtml(rangeFilter)} days`;
      filterDetails.push(`Days Range: ${rangeText}`);
    }
    if (supervisorFilter.length > 0) filterDetails.push(`Supervisor: ${escapeHtml(supervisorFilter.join(', '))}`);
    if (expireYearFilter.length > 0) filterDetails.push(`Expire Year: ${escapeHtml(expireYearFilter.join(', '))}`);
    if (expireMonthFilter.length > 0) {
      filterDetails.push(`Expire Month: ${escapeHtml(expireMonthFilter.map((m) => monthNames[parseInt(m, 10)] || m).join(', '))}`);
    }
    if (lineFilter) filterDetails.push(`Line: ${escapeHtml(lineFilter)}`);
    if (siteFilter) filterDetails.push(`Site: ${escapeHtml(siteFilter)}`);
    if (recertifyFilter.length > 0) filterDetails.push(`Recertify: ${escapeHtml(recertifyFilter.join(', '))}`);
    if (positionFilter) filterDetails.push(`Position: ${escapeHtml(positionFilter)}`);

    expireCountEl.innerHTML = `
      <div style="font-size: 1rem; margin-bottom: 0.5rem;">
        แสดงผลการค้นหา: <strong>${totalCount}</strong> คน จากทั้งหมด <strong>${totalExpiring}</strong> คน
      </div>
      <div style="font-size: 0.85rem; color: #6b7280; line-height: 1.4;">
        ${filterDetails.join(' | ')}
      </div>
    `;
  } else {
    expireCountEl.textContent = `จำนวนพนักงานทั้งหมด: ${totalCount} คน`;
  }

  const totalPages = Math.ceil(filteredEmployees.length / expireItemsPerPage);
  const startIndex = (expirePage - 1) * expireItemsPerPage;
  const paginatedEmployees = filteredEmployees.slice(startIndex, startIndex + expireItemsPerPage);

  tbody.innerHTML = paginatedEmployees
    .map(([, emp]) => {
      const daysLeft = calculateDaysLeft(emp.expire);
      const status = getStatus(daysLeft);
      const statusClass = status.toLowerCase().replace(' ', '-');
      const isUrgent = daysLeft <= 10;
      const photoUrl = sanitizeImageUrl(emp.picture, DEFAULT_AVATAR_SM);
      const enVal = ceGetLinkedEn(emp) || '-';
      const enTitle = ceGetLinkedEnTitle(emp);
      const nameVal = ceGetLinkedName(emp);
      const nameTitle = ceGetLinkedNameTitle(emp);
      const groupVal = ceGetLinkedGroup(emp);
      const groupTitle = ceGetLinkedGroupTitle(emp);
      const posVal = ceGetLinkedPosition(emp);
      const posTitle = ceGetLinkedPositionTitle(emp);
      const supVal = ceGetLinkedSupervisor(emp) || '-';
      const supTitle = ceGetLinkedSupervisorTitle(emp);
      const details = `${enVal} | ${posVal} | ${supVal}`;
      const moodleHashParts = ['utl_exam_flow=1'];
      if (enVal && enVal !== '-') moodleHashParts.push(`en=${encodeURIComponent(enVal)}`);
      if (nameVal && nameVal !== '-') moodleHashParts.push(`user=${encodeURIComponent(nameVal)}`);
      const moodleHref = `http://th1srelearning/moodle/login/index.php#${moodleHashParts.join('&')}`;

      return `
        <tr class="${isUrgent ? 'urgent-expiry' : ''}">
          <td>
            <img src="${escapeHtml(photoUrl)}"
                 alt="${escapeHtml(nameVal)}"
                 class="employee-photo"
                 referrerpolicy="no-referrer"
                 data-photo-url="${escapeHtml(emp.picture ? photoUrl : '')}"
                 data-photo-name="${escapeHtml(nameVal)}"
                 data-photo-details="${escapeHtml(details)}">
          </td>
          <td${enTitle ? ` title="${escapeHtml(enTitle)}"` : ''}>${escapeHtml(enVal)}</td>
          <td${nameTitle ? ` title="${escapeHtml(nameTitle)}"` : ''}>${escapeHtml(nameVal)}</td>
          <td${groupTitle ? ` title="${escapeHtml(groupTitle)}"` : ''}>${escapeHtml(groupVal)}</td>
          <td${posTitle ? ` title="${escapeHtml(posTitle)}"` : ''}>${escapeHtml(posVal)}</td>
          <td${supTitle ? ` title="${escapeHtml(supTitle)}"` : ''}>${escapeHtml(supVal)}</td>
          <td>${escapeHtml(emp.line || emp.Line || '-')}</td>
          <td>${escapeHtml(emp.site)}</td>
          <td><span class="${getRecertifyClass(emp.recertify)}">${escapeHtml(emp.recertify)}</span></td>
          <td>${escapeHtml(formatDate(emp.expire))}</td>
          <td>${daysLeft}</td>
          <td><span class="status-badge status-${statusClass}">${escapeHtml(status)}</span></td>
          <td class="expire-exam-cell">
            <a class="expire-exam-btn"
               href="${escapeHtml(moodleHref)}"
               target="utl_moodle_window"
               title="เข้าสู่ระบบ Moodle เพื่อทำข้อสอบ: ${escapeHtml(nameVal)} (ใช้แท็บเดิมซ้ำไม่เปิดแท็บเพิ่ม)"
               aria-label="เข้าทำข้อสอบ ${escapeHtml(nameVal)}">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"></path>
                <rect x="9" y="3" width="6" height="4" rx="1"></rect>
                <path d="m9 14 2 2 4-4"></path>
              </svg>
            </a>
          </td>
        </tr>
      `;
    })
    .join('');

  bindPhotoClicks(tbody);
  renderPagination('expirePagination', expirePage, totalPages, (page) => {
    expirePage = page;
    updateExpireTable();
  });
}

// Logs page
function updateLogsTable(): void {
  const tbody = el<HTMLElement>('logsTable');
  const typeFilter = el<HTMLSelectElement>('logTypeFilter').value;
  const userFilter = el<HTMLSelectElement>('logUserFilter').value;
  const userSearchEl = optEl<HTMLInputElement>('logUserSearch');
  const userSearchRaw = userSearchEl ? userSearchEl.value.trim() : '';
  const userSearch = userSearchRaw.toLowerCase();
  const yearFilter = el<HTMLSelectElement>('logYearFilter').value;
  const monthFilter = el<HTMLSelectElement>('logMonthFilter').value;
  const dayFilter = el<HTMLSelectElement>('logDayFilter').value;
  const dateFrom = el<HTMLInputElement>('logDateFrom').value;
  const dateTo = el<HTMLInputElement>('logDateTo').value;

  const filteredLogs = Object.entries(logs)
    .filter(([, log]) => {
      if (!log || !log.at) return false;
      const logDate = new Date(log.at);
      let matchesDateRange = true;
      if (dateFrom || dateTo) {
        const logDateOnly = logDate.toISOString().split('T')[0];
        if (dateFrom && dateTo) matchesDateRange = logDateOnly >= dateFrom && logDateOnly <= dateTo;
        else if (dateFrom) matchesDateRange = logDateOnly >= dateFrom;
        else if (dateTo) matchesDateRange = logDateOnly <= dateTo;
      }
      let matchesUserSearch = true;
      if (userSearch) {
        const logBy = String(log.by || '').toLowerCase();
        const userRecord = log.by && users[log.by] ? users[log.by] : null;
        const fullName = userRecord && userRecord.fullName ? String(userRecord.fullName).toLowerCase() : '';
        matchesUserSearch = logBy.includes(userSearch) || fullName.includes(userSearch);
      }
      return (
        (!typeFilter || log.type === typeFilter) &&
        (!userFilter || log.by === userFilter) &&
        matchesUserSearch &&
        (!yearFilter || logDate.getFullYear().toString() === yearFilter) &&
        (!monthFilter || (logDate.getMonth() + 1).toString() === monthFilter) &&
        (!dayFilter || logDate.getDate().toString() === dayFilter) &&
        matchesDateRange
      );
    })
    .sort(([, a], [, b]) => (b.at || 0) - (a.at || 0));

  const logsCountEl = optEl<HTMLElement>('logsCount') || document.querySelector<HTMLElement>('#logs .card-content > div');
  if (logsCountEl) {
    const totalCount = filteredLogs.length;
    const totalLogs = Object.values(logs).length;
    const monthNames = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    if (typeFilter || userFilter || userSearch || yearFilter || monthFilter || dayFilter || dateFrom || dateTo) {
      const filterDetails: string[] = [];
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
          แสดงผลการค้นหา: <strong>${totalCount}</strong> logs จากทั้งหมด <strong>${totalLogs}</strong> logs
        </div>
        <div style="font-size: 0.85rem; color: #6b7280; line-height: 1.4;">
          ${filterDetails.join(' | ')}
        </div>
      `;
    } else {
      logsCountEl.textContent = `จำนวน Activity Logs ทั้งหมด: ${totalCount} logs`;
    }
  }

  const totalPages = Math.ceil(filteredLogs.length / itemsPerPage);
  const startIndex = (logsPage - 1) * itemsPerPage;
  const paginatedLogs = filteredLogs.slice(startIndex, startIndex + itemsPerPage);

  tbody.innerHTML = paginatedLogs
    .map(([, log]) => {
      let details = '';
      if (log.payload) {
        if (log.payload.employee) {
          details = `Employee: ${log.payload.employee} (${log.payload.EN || ''})`;
        } else if (log.payload.username) {
          details = `User: ${log.payload.username}`;
        } else {
          details = JSON.stringify(log.payload);
        }
      }

      let changesHtml = '-';
      if (log.changes && Object.keys(log.changes).length > 0) {
        changesHtml = Object.entries(log.changes)
          .map(([field, change]) => {
            const fieldName = field.charAt(0).toUpperCase() + field.slice(1);
            return `${escapeHtml(fieldName)}: "${escapeHtml(change.from)}" → "${escapeHtml(change.to)}"`;
          })
          .join('<br>');
      } else if (log.type === 'EDIT') {
        changesHtml = 'No changes detected';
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
    })
    .join('');

  renderPagination('logsPagination', logsPage, totalPages, (page) => {
    logsPage = page;
    updateLogsTable();
  });
}

function updateLogFilters(): void {
  const userFilter = el<HTMLSelectElement>('logUserFilter');
  const yearFilter = el<HTMLSelectElement>('logYearFilter');
  const dayFilter = el<HTMLSelectElement>('logDayFilter');

  const currentUserValue = userFilter.value;
  const currentYearValue = yearFilter.value;
  const currentDayValue = dayFilter.value;

  const uniqueUsers = [...new Set(Object.values(logs).map((log) => log.by))].filter(Boolean);
  userFilter.innerHTML = '<option value="">All Users</option>';
  uniqueUsers.forEach((user) => {
    const o = document.createElement('option');
    o.value = user;
    o.textContent = user;
    userFilter.appendChild(o);
  });
  if (currentUserValue) userFilter.value = currentUserValue;

  const uniqueYears = [
    ...new Set(Object.values(logs).filter((l) => l.at).map((l) => new Date(l.at).getFullYear())),
  ].sort((a, b) => b - a);
  yearFilter.innerHTML = '<option value="">All Years</option>';
  uniqueYears.forEach((year) => {
    const o = document.createElement('option');
    o.value = String(year);
    o.textContent = String(year);
    yearFilter.appendChild(o);
  });
  if (currentYearValue) yearFilter.value = currentYearValue;

  dayFilter.innerHTML = '<option value="">All Days</option>';
  for (let day = 1; day <= 31; day++) {
    const o = document.createElement('option');
    o.value = String(day);
    o.textContent = String(day);
    dayFilter.appendChild(o);
  }
  if (currentDayValue) dayFilter.value = currentDayValue;
}

let userRoleFilter = 'all';
let userSearchQuery = '';

function resetUsersFilters(): void {
  userRoleFilter = 'all';
  userSearchQuery = '';
  const input = optEl<HTMLInputElement>('userSearchInput');
  if (input) input.value = '';
  updateUsersTable();
}

// User management
function updateUsersTable(): void {
  const tbody = el<HTMLElement>('usersTable');
  const allEntries = Object.entries(users || {});
  const counts: Record<string, number> = { all: allEntries.length, admin: 0, editor: 0, viewer: 0 };
  allEntries.forEach(([, userData]) => {
    const r = String(userData?.role || '').trim().toLowerCase();
    if (r === 'admin' || r === 'editor' || r === 'viewer') counts[r]++;
  });
  Object.keys(counts).forEach((key) => {
    const badge = document.querySelector<HTMLElement>(`[data-role-count="${key}"]`);
    if (badge) badge.textContent = String(counts[key]);
  });
  document.querySelectorAll<HTMLButtonElement>('[data-user-role-filter]').forEach((btn) => {
    const f = btn.getAttribute('data-user-role-filter') || 'all';
    btn.classList.toggle('active', f === userRoleFilter);
  });
  const clearBtn = optEl<HTMLButtonElement>('userSearchClearBtn');
  if (clearBtn) clearBtn.classList.toggle('visible', userSearchQuery.trim().length > 0);
  const q = userSearchQuery.trim().toLowerCase();
  const filtered = allEntries.filter(([username, userData]) => {
    const roleVal = String(userData?.role || '').trim().toLowerCase();
    if (userRoleFilter !== 'all' && roleVal !== userRoleFilter) return false;
    if (q) {
      const fullNameVal = String(userData?.fullName || '').toLowerCase();
      if (!username.toLowerCase().includes(q) && !fullNameVal.includes(q) && !roleVal.includes(q)) {
        return false;
      }
    }
    return true;
  });
  const summaryEl = optEl<HTMLElement>('usersCountSummary');
  if (summaryEl) {
    summaryEl.textContent =
      userRoleFilter !== 'all' || q
        ? `แสดง ${filtered.length} จาก ${allEntries.length} คน`
        : `ทั้งหมด ${allEntries.length} คน`;
  }
  if (filtered.length === 0) {
    tbody.innerHTML = `<tr class="users-empty-row"><td colspan="6"><div>ไม่พบผู้ใช้ที่ตรงกับเงื่อนไขการค้นหา</div><button type="button" class="users-reset-inline-btn" id="usersEmptyResetBtn">ล้างตัวกรอง</button></td></tr>`;
    optEl<HTMLButtonElement>('usersEmptyResetBtn')?.addEventListener('click', resetUsersFilters);
    return;
  }
  tbody.innerHTML = filtered
    .map(([username, userData]) => {
      const photoUrl = sanitizeImageUrl(userData.profilePicture, DEFAULT_AVATAR_SM);
      const displayName = userData.fullName || username;
      const details = `Username: ${username} | Role: ${userData.role}`;

      return `
        <tr>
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
          <td>${escapeHtml(userData.fullName || '-')}</td>
          <td>${escapeHtml(userData.role)}</td>
          <td>${escapeHtml(formatTimestamp(userData.createdAt))}</td>
          <td>
            <div class="action-buttons">
              <button class="btn btn-sm" data-user-action="edit" data-username="${escapeHtml(username)}">Edit</button>
              ${username !== 'admin' ? `<button class="btn btn-danger btn-sm" data-user-action="delete" data-username="${escapeHtml(username)}">Delete</button>` : ''}
            </div>
          </td>
        </tr>
      `;
    })
    .join('');

  bindPhotoClicks(tbody);
  tbody.querySelectorAll<HTMLButtonElement>('button[data-user-action]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const username = btn.dataset.username || '';
      if (btn.dataset.userAction === 'edit') editUser(username);
      else if (btn.dataset.userAction === 'delete') void deleteUser(username);
    });
  });
  updateTableActionButtons();
}

async function saveUser(userData: {
  username: string;
  password: string;
  fullName: string;
  profilePicture: string;
  role: string;
}): Promise<void> {
  if (!checkPermissionAndShow('manage_users')) return;
  const action = editingUser ? 'แก้ไข' : 'เพิ่ม';
  if (!(await showModernConfirm(`คุณแน่ใจหรือไม่ที่จะ${action}ผู้ใช้ ${userData.username}?`, action === 'เพิ่ม' ? 'เพิ่มผู้ใช้' : 'บันทึกการแก้ไข', 'ยกเลิก'))) {
    return;
  }

  try {
    if (editingUser) {
      await apiRequest(`/api/users/${encodeURIComponent(editingUser)}`, {
        method: 'PUT',
        body: JSON.stringify(userData),
      });
    } else {
      await apiRequest('/api/users', {
        method: 'POST',
        body: JSON.stringify(userData),
      });
    }
    await fetchSections(['users', 'logs']);
    if (currentUser && String(userData.username || '').trim().toLowerCase() === String(currentUser).trim().toLowerCase()) {
      const headerImg = optEl<HTMLImageElement>('currentUserProfile');
      if (headerImg) {
        headerImg.src = sanitizeImageUrl(userData.profilePicture, DEFAULT_AVATAR_SM);
      }
    }
    showNotification(`${action}ผู้ใช้ ${userData.username} เรียบร้อยแล้ว`, 'success');
    closeUserModal();
  } catch (err) {
    const msg = err instanceof Error ? err.message : 'ไม่สามารถบันทึกข้อมูลผู้ใช้ได้';
    showNotification(msg, 'error');
  }
}

const DEFAULT_PROFILE_URL_PLACEHOLDER = 'วาง URL รูปภาพ หรืออัปโหลดไฟล์ด้านล่าง (ไม่บังคับ)';
const userPicEditor: {
  mode: 'none' | 'canvas' | 'fallback';
  sourceType: 'none' | 'upload' | 'saved-data' | 'url';
  img: HTMLImageElement | null;
  isPng: boolean;
  zoom: number;
  offsetX: number;
  offsetY: number;
  rotation: number;
  outputSize: number;
  dirty: boolean;
  originalUrl: string;
  loadSeq: number;
  metaTimer: number | null;
  dragging: boolean;
  dragStartX: number;
  dragStartY: number;
  dragOriginX: number;
  dragOriginY: number;
} = {
  mode: 'none',
  sourceType: 'none',
  img: null,
  isPng: false,
  zoom: 1,
  offsetX: 0,
  offsetY: 0,
  rotation: 0,
  outputSize: 256,
  dirty: false,
  originalUrl: '',
  loadSeq: 0,
  metaTimer: null,
  dragging: false,
  dragStartX: 0,
  dragStartY: 0,
  dragOriginX: 0,
  dragOriginY: 0,
};

function drawUserProfileToContext(ctx: CanvasRenderingContext2D, size: number, fillWhiteBg: boolean): void {
  const img = userPicEditor.img;
  ctx.clearRect(0, 0, size, size);
  if (fillWhiteBg) {
    ctx.fillStyle = '#ffffff';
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
  if ('imageSmoothingQuality' in ctx) ctx.imageSmoothingQuality = 'high';
  ctx.drawImage(img, -drawW / 2, -drawH / 2, drawW, drawH);
  ctx.restore();
}

function exportUserProfileDataUrl(): string {
  if (!userPicEditor.img) return '';
  const outSize = userPicEditor.outputSize || 256;
  const off = document.createElement('canvas');
  off.width = outSize;
  off.height = outSize;
  const ctx = off.getContext('2d');
  if (!ctx) return '';
  if (userPicEditor.isPng && outSize <= 384) {
    drawUserProfileToContext(ctx, outSize, false);
    const pngUrl = off.toDataURL('image/png');
    if (pngUrl.length <= 260000) return pngUrl;
  }
  drawUserProfileToContext(ctx, outSize, true);
  let jpgUrl = off.toDataURL('image/jpeg', 0.88);
  if (jpgUrl.length > 420000) {
    jpgUrl = off.toDataURL('image/jpeg', 0.76);
  }
  return jpgUrl;
}

function updateUserProfileMetaLabel(immediate: boolean): void {
  const metaEl = optEl<HTMLElement>('profileOutputMeta');
  if (!metaEl) return;
  const size = userPicEditor.outputSize || 256;
  const updateNow = () => {
    if (userPicEditor.mode !== 'canvas' || !userPicEditor.img) {
      metaEl.textContent = `${size}×${size} px`;
      return;
    }
    try {
      const dataUrl = exportUserProfileDataUrl();
      const approxKb = Math.max(1, Math.round((dataUrl.length * 0.75) / 1024));
      metaEl.textContent = `${size}×${size} px · ~${approxKb} KB`;
    } catch {
      metaEl.textContent = `${size}×${size} px`;
    }
  };
  if (userPicEditor.metaTimer !== null) {
    window.clearTimeout(userPicEditor.metaTimer);
    userPicEditor.metaTimer = null;
  }
  if (immediate) {
    updateNow();
  } else {
    metaEl.textContent = `${size}×${size} px`;
    userPicEditor.metaTimer = window.setTimeout(updateNow, 120);
  }
}

function renderUserProfileCanvas(immediateMeta = false): void {
  const canvas = optEl<HTMLCanvasElement>('profileCropCanvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  if (!ctx) return;
  drawUserProfileToContext(ctx, canvas.width, !userPicEditor.isPng);
  const zoomRange = optEl<HTMLInputElement>('profileZoomRange');
  const zoomLabel = optEl<HTMLElement>('profileZoomValue');
  const pct = Math.round(userPicEditor.zoom * 100);
  if (zoomRange) zoomRange.value = String(pct);
  if (zoomLabel) zoomLabel.textContent = `${pct}%`;
  updateUserProfileMetaLabel(immediateMeta);
}

function syncUserProfileEditorVisibility(): void {
  const preview = optEl<HTMLElement>('profilePreview');
  const canvas = optEl<HTMLCanvasElement>('profileCropCanvas');
  const fallbackImg = optEl<HTMLImageElement>('previewProfileImage');
  const resizeControls = optEl<HTMLElement>('profileResizeControls');
  const corsNote = optEl<HTMLElement>('profileCorsNote');
  const rotateBtn = optEl<HTMLElement>('profileRotateBtn');
  const resetBtn = optEl<HTMLElement>('profileResetBtn');
  const stageTip = optEl<HTMLElement>('profileStageTip');
  if (!preview) return;
  if (userPicEditor.mode === 'none') {
    preview.style.display = 'none';
    return;
  }
  preview.style.display = 'block';
  const isCanvas = userPicEditor.mode === 'canvas';
  if (canvas) canvas.style.display = isCanvas ? 'block' : 'none';
  if (fallbackImg) fallbackImg.style.display = isCanvas ? 'none' : 'block';
  if (resizeControls) resizeControls.style.display = isCanvas ? 'flex' : 'none';
  if (corsNote) corsNote.style.display = isCanvas ? 'none' : 'block';
  if (rotateBtn) rotateBtn.style.display = isCanvas ? 'inline-flex' : 'none';
  if (resetBtn) resetBtn.style.display = isCanvas ? 'inline-flex' : 'none';
  if (stageTip) {
    stageTip.textContent = isCanvas
      ? 'ลากภาพเพื่อจัดตำแหน่ง · เลื่อนเมาส์เพื่อซูม'
      : 'ตัวอย่างภาพจาก URL';
  }
}

function resetUserProfileEditor(clearUrlInput = false): void {
  userPicEditor.loadSeq++;
  if (userPicEditor.metaTimer !== null) {
    window.clearTimeout(userPicEditor.metaTimer);
    userPicEditor.metaTimer = null;
  }
  userPicEditor.mode = 'none';
  userPicEditor.sourceType = 'none';
  userPicEditor.img = null;
  userPicEditor.isPng = false;
  userPicEditor.zoom = 1;
  userPicEditor.offsetX = 0;
  userPicEditor.offsetY = 0;
  userPicEditor.rotation = 0;
  userPicEditor.outputSize = 256;
  userPicEditor.dirty = false;
  userPicEditor.originalUrl = '';
  userPicEditor.dragging = false;
  const fileInput = optEl<HTMLInputElement>('profilePictureFile');
  if (fileInput) fileInput.value = '';
  const sizeSelect = optEl<HTMLSelectElement>('profileOutputSize');
  if (sizeSelect) sizeSelect.value = '256';
  const zoomRange = optEl<HTMLInputElement>('profileZoomRange');
  if (zoomRange) zoomRange.value = '100';
  const zoomVal = optEl<HTMLElement>('profileZoomValue');
  if (zoomVal) zoomVal.textContent = '100%';
  const urlInput = optEl<HTMLInputElement>('profilePicture');
  if (urlInput) {
    if (clearUrlInput) urlInput.value = '';
    urlInput.placeholder = DEFAULT_PROFILE_URL_PLACEHOLDER;
  }
  const dropHint = optEl<HTMLElement>('profileDropHint');
  if (dropHint) dropHint.textContent = 'ลากไฟล์มาวางได้ · รองรับ PNG, JPG, GIF, WebP';
  const fallbackImg = optEl<HTMLImageElement>('previewProfileImage');
  if (fallbackImg) fallbackImg.src = '';
  syncUserProfileEditorVisibility();
}

function loadUserProfileIntoEditor(src: string, sourceType: 'upload' | 'saved-data' | 'url', isPngHint = false): void {
  const safeSrc = sanitizeImageUrl(src, '');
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
  userPicEditor.dirty = sourceType === 'upload';
  userPicEditor.isPng = Boolean(
    isPngHint || /^data:image\/(png|webp|gif);/i.test(safeSrc) || /\.png(\?|$)/i.test(safeSrc),
  );
  const sizeSelect = optEl<HTMLSelectElement>('profileOutputSize');
  userPicEditor.outputSize = sizeSelect ? parseInt(sizeSelect.value, 10) || 256 : 256;

  const enterFallback = () => {
    if (seq !== userPicEditor.loadSeq) return;
    const fallbackImg = optEl<HTMLImageElement>('previewProfileImage');
    if (!fallbackImg) return;
    userPicEditor.img = null;
    userPicEditor.mode = 'fallback';
    syncUserProfileEditorVisibility();
    fallbackImg.onload = () => {
      if (seq !== userPicEditor.loadSeq) return;
      syncUserProfileEditorVisibility();
    };
    fallbackImg.onerror = () => {
      if (seq !== userPicEditor.loadSeq) return;
      userPicEditor.mode = 'none';
      syncUserProfileEditorVisibility();
    };
    fallbackImg.src = safeSrc;
  };

  const probeImg = new Image();
  const isDataUrl = /^data:image\//i.test(safeSrc);
  if (!isDataUrl) {
    probeImg.crossOrigin = 'anonymous';
    probeImg.referrerPolicy = 'no-referrer';
  }
  probeImg.onload = () => {
    if (seq !== userPicEditor.loadSeq) return;
    if (!isDataUrl) {
      try {
        const testCanvas = document.createElement('canvas');
        testCanvas.width = 2;
        testCanvas.height = 2;
        const tctx = testCanvas.getContext('2d');
        if (tctx) {
          tctx.drawImage(probeImg, 0, 0, 2, 2);
          testCanvas.toDataURL('image/png');
        }
      } catch {
        enterFallback();
        return;
      }
    }
    userPicEditor.img = probeImg;
    userPicEditor.mode = 'canvas';
    syncUserProfileEditorVisibility();
    renderUserProfileCanvas(true);
  };
  probeImg.onerror = () => {
    if (seq !== userPicEditor.loadSeq) return;
    if (!isDataUrl) {
      enterFallback();
    } else {
      userPicEditor.mode = 'none';
      syncUserProfileEditorVisibility();
    }
  };
  probeImg.src = safeSrc;
}

function handleUserProfileFile(file: File): void {
  if (!file.type || !file.type.startsWith('image/')) {
    showNotification('กรุณาเลือกไฟล์รูปภาพเท่านั้น (PNG, JPG, GIF, WebP)', 'error');
    return;
  }
  if (file.size > 15 * 1024 * 1024) {
    showNotification('ไฟล์รูปภาพใหญ่เกินไป (จำกัดไม่เกิน 15 MB)', 'error');
    return;
  }
  const reader = new FileReader();
  reader.onload = () => {
    const dataUrl = typeof reader.result === 'string' ? reader.result : '';
    if (!dataUrl) return;
    const urlInput = optEl<HTMLInputElement>('profilePicture');
    if (urlInput) {
      urlInput.value = '';
      urlInput.placeholder = `ใช้รูปที่อัปโหลดแล้ว (${file.name}) — หรือวาง URL ใหม่เพื่อแทนที่`;
    }
    const dropHint = optEl<HTMLElement>('profileDropHint');
    if (dropHint) {
      const kb = Math.max(1, Math.round(file.size / 1024));
      dropHint.textContent = `ไฟล์: ${file.name} (${kb} KB)`;
    }
    const isPngLike = file.type === 'image/png' || file.type === 'image/webp' || file.type === 'image/gif';
    loadUserProfileIntoEditor(dataUrl, 'upload', isPngLike);
  };
  reader.onerror = () => {
    showNotification('ไม่สามารถอ่านไฟล์รูปภาพได้', 'error');
  };
  reader.readAsDataURL(file);
}

function getFinalUserProfilePictureValue(): string {
  const urlVal = (optEl<HTMLInputElement>('profilePicture')?.value || '').trim();
  if (userPicEditor.mode === 'canvas' && userPicEditor.img) {
    if (userPicEditor.sourceType === 'url' && !userPicEditor.dirty) return urlVal;
    if (userPicEditor.sourceType === 'saved-data' && !userPicEditor.dirty) return userPicEditor.originalUrl;
    try {
      return exportUserProfileDataUrl();
    } catch {
      return urlVal || userPicEditor.originalUrl || '';
    }
  }
  if (userPicEditor.mode === 'fallback') return urlVal;
  return urlVal;
}

async function deleteUser(username: string): Promise<void> {
  if (!checkPermissionAndShow('manage_users')) return;
  if (!(await showModernConfirm(`คุณแน่ใจหรือไม่ที่จะลบผู้ใช้ ${username}?`, 'ลบผู้ใช้', 'ยกเลิก', 'danger'))) return;

  try {
    await apiRequest(`/api/users/${encodeURIComponent(username)}`, { method: 'DELETE' });
    await fetchSections(['users', 'logs']);
    showNotification(`ลบผู้ใช้ ${username} เรียบร้อยแล้ว`, 'success');
  } catch (err) {
    const msg = err instanceof Error ? err.message : 'ไม่สามารถลบผู้ใช้ได้';
    showNotification(msg, 'error');
  }
}

function editUser(username: string): void {
  if (!checkPermissionAndShow('manage_users')) return;
  const userData = users[username];
  if (!userData) return;
  editingUser = username;

  el<HTMLElement>('userModalTitle').textContent = 'Edit User';
  const usernameInput = el<HTMLInputElement>('newUsername');
  usernameInput.value = username;
  usernameInput.disabled = true;

  const passwordInput = el<HTMLInputElement>('newPassword');
  const confirmInput = el<HTMLInputElement>('confirmPassword');
  passwordInput.value = '';
  confirmInput.value = '';
  passwordInput.required = false;
  confirmInput.required = false;
  passwordInput.placeholder = 'Leave blank to keep current password';
  confirmInput.placeholder = 'Confirm new password';

  el<HTMLInputElement>('fullName').value = userData.fullName || '';
  el<HTMLSelectElement>('newRole').value = userData.role;
  resetUserProfileEditor(true);
  const existingPic = String(userData.profilePicture || '').trim();
  const picInput = el<HTMLInputElement>('profilePicture');
  if (existingPic) {
    if (/^data:image\//i.test(existingPic)) {
      picInput.value = '';
      picInput.placeholder = 'ใช้รูปที่อัปโหลดอยู่แล้ว — หรือวาง URL ใหม่เพื่อแทนที่';
      const dropHint = optEl<HTMLElement>('profileDropHint');
      if (dropHint) dropHint.textContent = 'กำลังใช้รูปภาพที่อัปโหลดไว้ · ปรับขนาดหรืออัปโหลดใหม่ได้';
      loadUserProfileIntoEditor(existingPic, 'saved-data', /^data:image\/(png|webp|gif);/i.test(existingPic));
    } else {
      picInput.value = existingPic;
      loadUserProfileIntoEditor(existingPic, 'url', /\.png(\?|$)/i.test(existingPic));
    }
  }

  const userLookupEl = optEl<HTMLElement>('userEnLookupStatus');
  if (userLookupEl) {
    userLookupEl.style.display = 'none';
    userLookupEl.innerHTML = '';
  }
  userLookupSeq++;
  if (userLookupTimer) window.clearTimeout(userLookupTimer);
  el<HTMLElement>('userModal').classList.add('active');
}

function openAddUserModal(): void {
  if (!checkPermissionAndShow('manage_users')) return;
  editingUser = null;
  el<HTMLElement>('userModalTitle').textContent = 'Add User';
  el<HTMLFormElement>('userForm').reset();
  el<HTMLInputElement>('newUsername').disabled = false;

  const passwordInput = el<HTMLInputElement>('newPassword');
  const confirmInput = el<HTMLInputElement>('confirmPassword');
  passwordInput.required = true;
  confirmInput.required = true;
  passwordInput.placeholder = 'Enter password';
  confirmInput.placeholder = 'Confirm password';

  resetUserProfileEditor(true);
  el<HTMLElement>('passwordMatch').style.display = 'none';
  const userLookupEl = optEl<HTMLElement>('userEnLookupStatus');
  if (userLookupEl) {
    userLookupEl.style.display = 'none';
    userLookupEl.innerHTML = '';
  }
  userLookupSeq++;
  if (userLookupTimer) window.clearTimeout(userLookupTimer);
  el<HTMLElement>('userModal').classList.add('active');
}

function closeUserModal(): void {
  el<HTMLElement>('userModal').classList.remove('active');
  resetUserProfileEditor(true);
  el<HTMLElement>('passwordMatch').style.display = 'none';
  const userLookupEl = optEl<HTMLElement>('userEnLookupStatus');
  if (userLookupEl) {
    userLookupEl.style.display = 'none';
    userLookupEl.innerHTML = '';
  }
  userLookupSeq++;
  if (userLookupTimer) window.clearTimeout(userLookupTimer);
  editingUser = null;
}

const NAV_TAB_THEMES: Record<string, { grad: string; darkBg: string; glow: string }> = {
  dashboard: {
    grad: 'linear-gradient(135deg, #0891b2 0%, #14b8a6 100%)',
    darkBg: 'linear-gradient(135deg, rgba(34, 211, 238, 0.22) 0%, rgba(20, 184, 166, 0.16) 100%)',
    glow: 'rgba(34, 211, 238, 0.44)',
  },
  employees: {
    grad: 'linear-gradient(135deg, #6d28d9 0%, #4f46e5 100%)',
    darkBg: 'linear-gradient(135deg, rgba(167, 139, 250, 0.24) 0%, rgba(99, 102, 241, 0.16) 100%)',
    glow: 'rgba(139, 92, 246, 0.46)',
  },
  expire: {
    grad: 'linear-gradient(135deg, #d97706 0%, #f59e0b 100%)',
    darkBg: 'linear-gradient(135deg, rgba(251, 191, 36, 0.22) 0%, rgba(245, 158, 11, 0.15) 100%)',
    glow: 'rgba(245, 158, 11, 0.44)',
  },
  logs: {
    grad: 'linear-gradient(135deg, #059669 0%, #0284c7 100%)',
    darkBg: 'linear-gradient(135deg, rgba(52, 211, 153, 0.22) 0%, rgba(56, 189, 248, 0.16) 100%)',
    glow: 'rgba(16, 185, 129, 0.44)',
  },
  users: {
    grad: 'linear-gradient(135deg, #e11d48 0%, #db2777 100%)',
    darkBg: 'linear-gradient(135deg, rgba(251, 113, 133, 0.22) 0%, rgba(236, 72, 153, 0.16) 100%)',
    glow: 'rgba(244, 63, 94, 0.45)',
  },
  company: {
    grad: 'linear-gradient(135deg, #2563eb 0%, #0284c7 100%)',
    darkBg: 'linear-gradient(135deg, rgba(56, 189, 248, 0.24) 0%, rgba(37, 99, 235, 0.2) 100%)',
    glow: 'rgba(56, 189, 248, 0.46)',
  },
};

function updateNavTabIndicator(immediate = false): void {
  const nav = optEl<HTMLElement>('mainNavTabs') || document.querySelector<HTMLElement>('.nav-tabs');
  const indicator = optEl<HTMLElement>('navTabIndicator');
  if (!nav || !indicator) return;
  const activeTab = nav.querySelector<HTMLElement>('.nav-tab.active');
  if (!activeTab || activeTab.style.display === 'none' || activeTab.offsetWidth === 0) {
    indicator.style.opacity = '0';
    return;
  }
  const pageKey = activeTab.getAttribute('data-page') || 'dashboard';
  const theme = NAV_TAB_THEMES[pageKey] || NAV_TAB_THEMES.dashboard;
  const isLightTheme = document.documentElement.getAttribute('data-theme') === 'light';
  if (immediate) {
    indicator.style.transition = 'none';
  }
  indicator.style.transform = `translateX(${activeTab.offsetLeft}px)`;
  indicator.style.width = `${activeTab.offsetWidth}px`;
  indicator.style.background = isLightTheme ? theme.grad : theme.darkBg;
  indicator.style.boxShadow = isLightTheme
    ? `0 6px 18px -4px ${theme.glow}, inset 0 1px 0 rgba(255, 255, 255, 0.32)`
    : `0 8px 22px -6px ${theme.glow}, inset 0 1px 0 rgba(255, 255, 255, 0.16)`;
  indicator.style.opacity = '1';
  if (immediate) {
    void indicator.offsetWidth;
    indicator.style.transition = '';
  }
  if (nav.scrollWidth > nav.clientWidth) {
    const targetScroll = activeTab.offsetLeft - (nav.clientWidth - activeTab.offsetWidth) / 2;
    if (typeof nav.scrollTo === 'function') {
      nav.scrollTo({ left: Math.max(0, targetScroll), behavior: immediate ? 'auto' : 'smooth' });
    }
  }
}

function spawnNavTabRipple(tab: HTMLElement, evt: MouseEvent): void {
  if (!tab || !evt || typeof evt.clientX !== 'number') return;
  const rect = tab.getBoundingClientRect();
  const size = Math.max(rect.width, rect.height) * 0.85;
  const ripple = document.createElement('span');
  ripple.className = 'nav-tab-ripple';
  ripple.style.width = `${size}px`;
  ripple.style.height = `${size}px`;
  ripple.style.left = `${evt.clientX - rect.left - size / 2}px`;
  ripple.style.top = `${evt.clientY - rect.top - size / 2}px`;
  tab.appendChild(ripple);
  window.setTimeout(() => {
    ripple.remove();
  }, 600);
}

// Navigation
function switchPage(pageName: string, skipCheck = false): void {
  if (!skipCheck && currentUserRole && !isPageAllowedForRole(pageName, currentUserRole)) {
    const fallback = getFirstAllowedPageForRole(currentUserRole);
    showNotification('คุณไม่มีสิทธิ์เข้าดูเมนูนี้', 'error');
    if (fallback && fallback !== pageName) switchPage(fallback, true);
    return;
  }
  const appEl = optEl<HTMLElement>('appContainer');
  if (appEl) appEl.setAttribute('data-active-page', pageName);
  document.querySelectorAll('.nav-tab').forEach((tab) => tab.classList.remove('active'));
  document.querySelector(`[data-page="${pageName}"]`)?.classList.add('active');

  document.querySelectorAll('.page').forEach((page) => page.classList.remove('active'));
  optEl<HTMLElement>(pageName)?.classList.add('active');
  updateNavTabIndicator(false);
  saveActivePage(pageName);

  if (pageName === 'employees') {
    employeesPage = 1;
    updateEmployeesTable();
    void syncCompanyPositions(false);
  } else if (pageName === 'expire') {
    expirePage = 1;
    updateExpireTable();
    void syncCompanyPositions(false);
  } else if (pageName === 'logs') {
    logsPage = 1;
    updateLogsTable();
  } else if (pageName === 'company') {
    if (!companyLoaded && !companyLoading) {
      void fetchCompanyEmployees(1);
    }
  }
}

// Filters clear
function clearAllFilters(): void {
  el<HTMLInputElement>('searchInput').value = '';
  el<HTMLSelectElement>('supervisorFilter').selectedIndex = -1;
  syncMultiDropdown('supervisorFilter');
  el<HTMLSelectElement>('expireYearFilter').selectedIndex = -1;
  syncMultiDropdown('expireYearFilter');
  el<HTMLSelectElement>('expireMonthFilter').selectedIndex = -1;
  syncMultiDropdown('expireMonthFilter');
  el<HTMLSelectElement>('lineFilter').selectedIndex = -1;
  syncMultiDropdown('lineFilter');
  el<HTMLSelectElement>('siteFilter').value = '';
  el<HTMLSelectElement>('recertifyFilter').selectedIndex = -1;
  syncMultiDropdown('recertifyFilter');
  el<HTMLSelectElement>('positionFilter').value = '';
  el<HTMLSelectElement>('statusFilter').value = '';
  el<HTMLInputElement>('showDeleted').checked = false;
  const showHiddenCb = optEl<HTMLInputElement>('showHidden');
  if (showHiddenCb) showHiddenCb.checked = false;
  employeesPage = 1;
  updateEmployeesTable();
}

function clearExpireFilters(): void {
  el<HTMLInputElement>('expireSearchInput').value = '';
  el<HTMLSelectElement>('expireRangeFilter').value = 'all';
  el<HTMLSelectElement>('expireSupervisorFilter').selectedIndex = -1;
  syncMultiDropdown('expireSupervisorFilter');
  el<HTMLSelectElement>('expireExpireYearFilter').selectedIndex = -1;
  syncMultiDropdown('expireExpireYearFilter');
  el<HTMLSelectElement>('expireExpireMonthFilter').selectedIndex = -1;
  syncMultiDropdown('expireExpireMonthFilter');
  el<HTMLSelectElement>('expireLineFilter').value = '';
  el<HTMLSelectElement>('expireSiteFilter').value = '';
  el<HTMLSelectElement>('expireRecertifyFilter').selectedIndex = -1;
  syncMultiDropdown('expireRecertifyFilter');
  el<HTMLSelectElement>('expirePositionFilter').value = '';
  expirePage = 1;
  updateExpireTable();
}

function clearLogFilters(): void {
  el<HTMLSelectElement>('logTypeFilter').value = '';
  el<HTMLSelectElement>('logUserFilter').value = '';
  const userSearchEl = optEl<HTMLInputElement>('logUserSearch');
  if (userSearchEl) userSearchEl.value = '';
  el<HTMLSelectElement>('logYearFilter').value = '';
  el<HTMLSelectElement>('logMonthFilter').value = '';
  el<HTMLSelectElement>('logDayFilter').value = '';
  el<HTMLInputElement>('logDateFrom').value = '';
  el<HTMLInputElement>('logDateTo').value = '';
  logsPage = 1;
  updateLogsTable();
}

// Photo modal
function openPhotoModal(imageUrl: string, name: string, details: string): void {
  const modalImg = el<HTMLImageElement>('photoModalImage');
  modalImg.onerror = () => {
    if (modalImg.src !== DEFAULT_AVATAR_LG) {
      modalImg.src = DEFAULT_AVATAR_LG;
    }
  };
  modalImg.src = sanitizeImageUrl(imageUrl, DEFAULT_AVATAR_LG);
  el<HTMLElement>('photoModalName').textContent = name;
  el<HTMLElement>('photoModalDetails').textContent = details;
  el<HTMLElement>('photoModal').classList.add('active');
}

function closePhotoModal(): void {
  el<HTMLElement>('photoModal').classList.remove('active');
}

// Manual data refresh
async function updateDataFromFirebase(): Promise<void> {
  if (!checkPermissionAndShow('update_data')) return;
  const spinner = el<HTMLElement>('updateSpinner');
  const button = el<HTMLButtonElement>('updateDataBtn');
  try {
    spinner.style.display = 'inline-block';
    button.disabled = true;
    const data = await apiRequest<ApiDataResponse & { ok: boolean }>('/api/refresh-log', { method: 'POST' });
    applyAllData(data);
    void syncCompanyPositions(true);
    showNotification('อัปเดตข้อมูลจากเซิร์ฟเวอร์ในเครื่องเรียบร้อยแล้ว', 'success');
  } catch (err) {
    const msg = err instanceof Error ? err.message : 'Unknown error';
    showNotification(`ไม่สามารถอัปเดตข้อมูลได้: ${msg}`, 'error');
  } finally {
    spinner.style.display = 'none';
    button.disabled = false;
  }
}

// Expire date calculation
function toggleExpireDateMode(): void {
  const mode = el<HTMLSelectElement>('expireDateMode').value;
  const manualGroup = el<HTMLElement>('manualExpireGroup');
  const autoGroup = el<HTMLElement>('autoExpireGroup');
  const empExpire = el<HTMLInputElement>('empExpire');
  const empStartDate = el<HTMLInputElement>('empStartDate');

  if (mode === 'manual') {
    manualGroup.style.display = 'block';
    autoGroup.style.display = 'none';
    empExpire.required = true;
    empStartDate.required = false;
  } else {
    manualGroup.style.display = 'none';
    autoGroup.style.display = 'block';
    empExpire.required = false;
    empStartDate.required = true;
    calculateExpireDate();
  }
}

function calculateExpireDate(): void {
  const mode = el<HTMLSelectElement>('expireDateMode').value;
  const startDate = el<HTMLInputElement>('empStartDate').value;
  if (!startDate || mode === 'manual') {
    el<HTMLElement>('calculatedExpire').style.display = 'none';
    return;
  }
  const expireDate = new Date(startDate);
  if (mode === 'auto-4m') expireDate.setMonth(expireDate.getMonth() + 4);
  else if (mode === 'auto-6m') expireDate.setMonth(expireDate.getMonth() + 6);
  else if (mode === 'auto-2y') expireDate.setFullYear(expireDate.getFullYear() + 2);

  const formattedDate = expireDate.toISOString().split('T')[0];
  el<HTMLElement>('calculatedExpireDate').textContent = formatDate(formattedDate);
  el<HTMLInputElement>('empExpire').value = formattedDate;
  el<HTMLElement>('calculatedExpire').style.display = 'block';
}

// EN auto-fill
function checkExistingEmployee(en: string): void {
  const notification = el<HTMLElement>('enNotification');
  const notificationContent = el<HTMLElement>('enNotificationContent');
  const autoFillBtn = el<HTMLButtonElement>('autoFillBtn');
  const companyBtn = optEl<HTMLElement>('companyAutoFillBtn');
  if (companyBtn) companyBtn.style.display = 'none';
  lastCompanyLookupData = null;

  if (!en) {
    notification.style.display = 'none';
    existingEmployeeData = null;
    return;
  }

  const normalized = en.toUpperCase();
  const existingEmployee = Object.entries(employees).find(
    ([, emp]) => (emp.en || '').toUpperCase() === normalized || (emp.EN || '').toUpperCase() === normalized
  );

  if (existingEmployee) {
    const [employeeId, empData] = existingEmployee;
    existingEmployeeData = { id: employeeId, data: empData };
    notification.style.display = 'block';
    notification.style.background = '#fef3c7';
    notification.style.color = '#92400e';
    notification.style.border = '1px solid #fcd34d';
    notificationContent.innerHTML = empData.deleted
      ? `<strong>⚠️ พบ EN นี้ในระบบ (ถูกลบแล้ว)</strong><br>ชื่อ: ${escapeHtml(empData.name)}<br>ตำแหน่ง: ${escapeHtml(empData.position)}<br>แผนก: ${escapeHtml(empData.group)}`
      : `<strong>⚠️ EN นี้มีในระบบอยู่แล้ว</strong><br>ชื่อ: ${escapeHtml(empData.name)}<br>ตำแหน่ง: ${escapeHtml(empData.position)}<br>แผนก: ${escapeHtml(empData.group)}<br><em>สามารถเพิ่มซ้ำได้ (ระบบจะถามยืนยัน)</em>`;
    autoFillBtn.style.display = 'block';
  } else {
    notification.style.display = 'block';
    notification.style.background = '#dcfce7';
    notification.style.color = '#166534';
    notification.style.border = '1px solid #bbf7d0';
    notificationContent.innerHTML = '<strong>✅ EN นี้ยังไม่มีในระบบ</strong><br>สามารถเพิ่มข้อมูลใหม่ได้';
    autoFillBtn.style.display = 'none';
    existingEmployeeData = null;
  }
}

function autoFillEmployeeData(): void {
  if (!existingEmployeeData) return;
  const empData = existingEmployeeData.data;

  el<HTMLInputElement>('empName').value = empData.name || '';
  const pictureUrl = empData.picture || '';
  const match = pictureUrl.match(/\/(\d{6})\.jpg$/);
  el<HTMLInputElement>('empPicture').value = match ? match[1] : '';
  el<HTMLInputElement>('empGroup').value = empData.group || '';
  el<HTMLInputElement>('empPosition').value = empData.position || '';
  el<HTMLInputElement>('empSupervisor').value = empData.supervisor || '';
  el<HTMLInputElement>('empLine').value = empData.line || empData.Line || '';
  el<HTMLInputElement>('empSite').value = empData.site || '';
  el<HTMLInputElement>('empRecertify').value = empData.recertify || '';
  el<HTMLInputElement>('empDohEmploy').value = empData.doh || empData.dohEmploy || '';

  el<HTMLInputElement>('empPicture').dispatchEvent(new Event('input'));

  const notification = el<HTMLElement>('enNotification');
  notification.style.background = '#dbeafe';
  notification.style.color = '#1e40af';
  notification.style.border = '1px solid #93c5fd';
  el<HTMLElement>('enNotificationContent').innerHTML =
    '<strong>📋 ข้อมูลถูกนำมาใช้แล้ว</strong><br>กรุณาตรวจสอบและปรับปรุงข้อมูลตามต้องการ<br><em>โปรดกำหนดวันหมดอายุใหม่</em>';
  el<HTMLButtonElement>('autoFillBtn').style.display = 'none';

  showNotification('นำข้อมูลเดิมมาใช้เรียบร้อยแล้ว กรุณาตรวจสอบและกำหนดวันหมดอายุใหม่', 'info');
}

// Search helpers
function searchEmployees(): void {
  employeesPage = 1;
  updateEmployeesTable();
  showNotification('ค้นหาข้อมูลพนักงานเรียบร้อยแล้ว', 'info');
}

function searchExpire(): void {
  expirePage = 1;
  updateExpireTable();
  showNotification('ค้นหาข้อมูลการหมดอายุเรียบร้อยแล้ว', 'info');
}

// Delete logs modal
type DeleteLogsMode = 'month' | 'week' | 'day' | 'range';
let deleteLogsMode: DeleteLogsMode = 'month';

function formatLocalYMD(ms: number): string {
  const d = new Date(ms);
  const y = String(d.getFullYear());
  const m = String(d.getMonth() + 1).padStart(2, '0');
  const day = String(d.getDate()).padStart(2, '0');
  return `${y}-${m}-${day}`;
}

function getWeekRangeFromYMD(ymd: string): { from: string; to: string } | null {
  const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(String(ymd || '').trim());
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
    to: formatLocalYMD(sun.getTime()),
  };
}

function setDeleteLogsMode(mode: DeleteLogsMode): void {
  deleteLogsMode = mode;
  document.querySelectorAll<HTMLElement>('.delete-mode-btn').forEach((btn) => {
    btn.classList.toggle('active', btn.getAttribute('data-delete-mode') === deleteLogsMode);
  });
  const monthGroup = optEl<HTMLElement>('deleteLogsMonthGroup');
  const weekGroup = optEl<HTMLElement>('deleteLogsWeekGroup');
  const dayGroup = optEl<HTMLElement>('deleteLogsDayGroup');
  const rangeGroup = optEl<HTMLElement>('deleteLogsRangeGroup');
  if (monthGroup) monthGroup.style.display = deleteLogsMode === 'month' ? '' : 'none';
  if (weekGroup) weekGroup.style.display = deleteLogsMode === 'week' ? '' : 'none';
  if (dayGroup) dayGroup.style.display = deleteLogsMode === 'day' ? '' : 'none';
  if (rangeGroup) rangeGroup.style.display = deleteLogsMode === 'range' ? '' : 'none';
  updateDeleteLogsPreview();
}

function openDeleteLogsModal(): void {
  if (!checkPermissionAndShow('delete_logs')) return;
  const years = [...new Set(Object.values(logs).filter((l) => l.at).map((l) => new Date(l.at).getFullYear()))].sort(
    (a, b) => b - a,
  );
  const yearSelect = el<HTMLSelectElement>('deleteLogsYear');
  yearSelect.innerHTML = '<option value="">Select Year</option>';
  years.forEach((year) => {
    const o = document.createElement('option');
    o.value = String(year);
    o.textContent = String(year);
    yearSelect.appendChild(o);
  });

  el<HTMLSelectElement>('deleteLogsMonth').value = '';
  const weekDateEl = optEl<HTMLInputElement>('deleteLogsWeekDate');
  if (weekDateEl) weekDateEl.value = '';
  const weekHintEl = optEl<HTMLElement>('deleteLogsWeekHint');
  if (weekHintEl) weekHintEl.textContent = 'ระบบจะคำนวณช่วงวันจันทร์ถึงอาทิตย์ของวันที่เลือกให้อัตโนมัติ';
  const dayDateEl = optEl<HTMLInputElement>('deleteLogsDayDate');
  if (dayDateEl) dayDateEl.value = '';
  const dateFromEl = optEl<HTMLInputElement>('deleteLogsDateFrom');
  if (dateFromEl) dateFromEl.value = '';
  const dateToEl = optEl<HTMLInputElement>('deleteLogsDateTo');
  if (dateToEl) dateToEl.value = '';
  setDeleteLogsMode('month');
  el<HTMLElement>('deleteLogsPreview').style.display = 'none';
  el<HTMLButtonElement>('confirmDeleteLogsBtn').disabled = true;
  el<HTMLElement>('deleteLogsModal').classList.add('active');
}

function closeDeleteLogsModal(): void {
  el<HTMLElement>('deleteLogsModal').classList.remove('active');
}

let pendingLogoDataUrl = '';

function getDefaultLogoUrl(): string {
  const img = optEl<HTMLImageElement>('headerLogoImg');
  return img?.getAttribute('data-default-logo') || '';
}

function applyLogoUrlToDom(url: string): void {
  document.querySelectorAll<HTMLImageElement>('.app-logo-img').forEach((img) => {
    img.setAttribute('src', url);
  });
  const preview = optEl<HTMLImageElement>('logoPreviewImg');
  if (preview) preview.setAttribute('src', url);
  if (url && document.head) {
    document
      .querySelectorAll<HTMLLinkElement>('link[rel="icon"], link[rel="shortcut icon"], link[rel="apple-touch-icon"]')
      .forEach((link) => {
        const clone = link.cloneNode(false) as HTMLLinkElement;
        clone.setAttribute('href', url);
        link.parentNode?.replaceChild(clone, link);
      });
  }
}

function openLogoModal(): void {
  if (!checkPermissionAndShow('manage_users')) return;
  pendingLogoDataUrl = '';
  const input = optEl<HTMLInputElement>('logoFileInput');
  if (input) input.value = '';
  const saveBtn = optEl<HTMLButtonElement>('saveLogoBtn');
  if (saveBtn) saveBtn.disabled = true;
  const headerImg = optEl<HTMLImageElement>('headerLogoImg');
  const preview = optEl<HTMLImageElement>('logoPreviewImg');
  if (preview && headerImg) preview.setAttribute('src', headerImg.getAttribute('src') || '/api/logo');
  const info = optEl<HTMLElement>('logoFileInfo');
  if (info) info.textContent = 'ระบบจะย่อขนาดรูปให้อัตโนมัติ (สูงสุด 256×256 px) เพื่อให้ทุกเครื่องโหลดเร็ว';
  const modal = optEl<HTMLElement>('logoModal');
  if (modal) modal.classList.add('active');
}

function closeLogoModal(): void {
  const modal = optEl<HTMLElement>('logoModal');
  if (modal) modal.classList.remove('active');
}

function handleLogoFileSelect(e: Event): void {
  const target = e.target as HTMLInputElement | null;
  const file = target?.files ? target.files[0] : null;
  const saveBtn = optEl<HTMLButtonElement>('saveLogoBtn');
  const info = optEl<HTMLElement>('logoFileInfo');
  const preview = optEl<HTMLImageElement>('logoPreviewImg');
  pendingLogoDataUrl = '';
  if (saveBtn) saveBtn.disabled = true;
  if (!file) return;
  if (!/^image\/(png|jpeg|gif|webp)$/i.test(file.type)) {
    showNotification('รองรับเฉพาะไฟล์ PNG, JPG, GIF หรือ WebP เท่านั้น', 'error');
    return;
  }
  const reader = new FileReader();
  reader.onload = () => {
    const img = new Image();
    img.onload = () => {
      const maxSize = 256;
      let w = img.naturalWidth || img.width;
      let h = img.naturalHeight || img.height;
      if (w > maxSize || h > maxSize) {
        const ratio = Math.min(maxSize / w, maxSize / h);
        w = Math.max(1, Math.round(w * ratio));
        h = Math.max(1, Math.round(h * ratio));
      }
      const canvas = document.createElement('canvas');
      canvas.width = w;
      canvas.height = h;
      const ctx = canvas.getContext('2d');
      if (!ctx) {
        showNotification('ไม่สามารถประมวลผลรูปภาพได้', 'error');
        return;
      }
      ctx.drawImage(img, 0, 0, w, h);
      const outMime = /^image\/(png|webp)$/i.test(file.type) ? 'image/png' : 'image/jpeg';
      let dataUrl = outMime === 'image/png' ? canvas.toDataURL('image/png') : canvas.toDataURL('image/jpeg', 0.86);
      if (dataUrl.length > 650000) {
        dataUrl = canvas.toDataURL('image/jpeg', 0.8);
      }
      const approxKB = Math.max(1, Math.round((dataUrl.length * 3) / 4 / 1024));
      pendingLogoDataUrl = dataUrl;
      if (preview) preview.setAttribute('src', dataUrl);
      if (info) info.textContent = `พร้อมอัปโหลด: ${w}×${h} px (ประมาณ ${approxKB} KB)`;
      if (saveBtn) saveBtn.disabled = false;
    };
    img.onerror = () => {
      showNotification('ไม่สามารถอ่านไฟล์รูปภาพได้', 'error');
    };
    img.src = String(reader.result || '');
  };
  reader.readAsDataURL(file);
}

async function saveUploadedLogo(): Promise<void> {
  if (!checkPermissionAndShow('manage_users')) return;
  if (!pendingLogoDataUrl) return;
  const saveBtn = optEl<HTMLButtonElement>('saveLogoBtn');
  if (saveBtn) saveBtn.disabled = true;
  try {
    const res = await apiRequest<{ ok: boolean; url?: string }>('/api/logo/upload', {
      method: 'POST',
      body: JSON.stringify({ dataUrl: pendingLogoDataUrl }),
    });
    if (res?.url) applyLogoUrlToDom(res.url);
    showNotification('อัปโหลดโลโก้เรียบร้อยแล้ว', 'success');
    closeLogoModal();
  } catch (err) {
    const msg = err instanceof Error ? err.message : 'ไม่สามารถอัปโหลดโลโก้ได้';
    showNotification(msg, 'error');
    if (saveBtn) saveBtn.disabled = false;
  }
}

async function resetDefaultLogo(): Promise<void> {
  if (!checkPermissionAndShow('manage_users')) return;
  if (!(await showModernConfirm('ต้องการรีเซ็ตโลโก้กลับเป็นค่าเริ่มต้นหรือไม่?', 'รีเซ็ตโลโก้', 'ยกเลิก', 'warning'))) return;
  try {
    const res = await apiRequest<{ ok: boolean; url?: string }>('/api/logo/reset', { method: 'POST' });
    applyLogoUrlToDom(res?.url || getDefaultLogoUrl());
    showNotification('รีเซ็ตโลโก้กลับเป็นค่าเริ่มต้นแล้ว', 'success');
    closeLogoModal();
  } catch (err) {
    const msg = err instanceof Error ? err.message : 'ไม่สามารถรีเซ็ตโลโก้ได้';
    showNotification(msg, 'error');
  }
}

interface DeleteLogsSelection {
  invalidRange?: boolean;
  label: string;
  payload?: Record<string, unknown>;
  match?: (log: LogRecord) => boolean;
}

function getDeleteLogsSelection(): DeleteLogsSelection | null {
  const monthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
  if (deleteLogsMode === 'month') {
    const year = el<HTMLSelectElement>('deleteLogsYear').value;
    const month = el<HTMLSelectElement>('deleteLogsMonth').value;
    if (!year || !month) return null;
    const yNum = parseInt(year, 10);
    const mNum = parseInt(month, 10);
    return {
      label: `${monthNames[mNum]} ${yNum}`,
      payload: { mode: 'month', year: yNum, month: mNum },
      match: (log) => {
        const d = new Date(log.at);
        return d.getFullYear() === yNum && d.getMonth() + 1 === mNum;
      },
    };
  }
  if (deleteLogsMode === 'week') {
    const weekDateEl = optEl<HTMLInputElement>('deleteLogsWeekDate');
    const hintEl = optEl<HTMLElement>('deleteLogsWeekHint');
    const val = weekDateEl ? weekDateEl.value.trim() : '';
    const range = getWeekRangeFromYMD(val);
    if (!range) {
      if (hintEl) hintEl.textContent = 'ระบบจะคำนวณช่วงวันจันทร์ถึงอาทิตย์ของวันที่เลือกให้อัตโนมัติ';
      return null;
    }
    if (hintEl) hintEl.textContent = `ช่วงสัปดาห์ที่จะลบ: ${range.from} ถึง ${range.to} (จันทร์–อาทิตย์)`;
    return {
      label: `${range.from} ถึง ${range.to} (รายอาทิตย์)`,
      payload: { mode: 'week', date: val },
      match: (log) => {
        const ymd = formatLocalYMD(log.at);
        return ymd >= range.from && ymd <= range.to;
      },
    };
  }
  if (deleteLogsMode === 'day') {
    const dayEl = optEl<HTMLInputElement>('deleteLogsDayDate');
    const val = dayEl ? dayEl.value.trim() : '';
    if (!/^\d{4}-\d{2}-\d{2}$/.test(val)) return null;
    return {
      label: `วันที่ ${val}`,
      payload: { mode: 'day', date: val },
      match: (log) => formatLocalYMD(log.at) === val,
    };
  }
  if (deleteLogsMode === 'range') {
    const fromEl = optEl<HTMLInputElement>('deleteLogsDateFrom');
    const toEl = optEl<HTMLInputElement>('deleteLogsDateTo');
    const from = fromEl ? fromEl.value.trim() : '';
    const to = toEl ? toEl.value.trim() : '';
    if (!/^\d{4}-\d{2}-\d{2}$/.test(from) || !/^\d{4}-\d{2}-\d{2}$/.test(to)) return null;
    if (from > to) {
      return { invalidRange: true, label: `${from} ถึง ${to}` };
    }
    return {
      label: `${from} ถึง ${to}`,
      payload: { mode: 'range', dateFrom: from, dateTo: to },
      match: (log) => {
        const ymd = formatLocalYMD(log.at);
        return ymd >= from && ymd <= to;
      },
    };
  }
  return null;
}

function updateDeleteLogsPreview(): void {
  const preview = el<HTMLElement>('deleteLogsPreview');
  const countEl = el<HTMLElement>('deleteLogsCount');
  const confirmBtn = el<HTMLButtonElement>('confirmDeleteLogsBtn');
  const sel = getDeleteLogsSelection();

  if (!sel) {
    preview.style.display = 'none';
    confirmBtn.disabled = true;
    return;
  }

  if (sel.invalidRange || !sel.match) {
    countEl.innerHTML = `<strong style="color:#b91c1c;">วันที่เริ่มต้นต้องไม่มากกว่าวันที่สิ้นสุด</strong><br><small>กรุณาตรวจสอบช่วงวันที่ ${escapeHtml(sel.label)}</small>`;
    preview.style.display = 'block';
    confirmBtn.disabled = true;
    return;
  }

  const logsToDelete = Object.entries(logs).filter(([, log]) => log && log.at && sel.match!(log));

  countEl.innerHTML = `
    <strong>พบ ${logsToDelete.length} รายการ</strong> (${escapeHtml(sel.label)})<br>
    ${
      logsToDelete.length > 0
        ? '<small>ข้อมูลเหล่านี้จะถูกลบถาวรและไม่สามารถกู้คืนได้</small>'
        : '<small>ไม่พบ logs ในช่วงเวลาที่เลือก</small>'
    }
  `;
  preview.style.display = 'block';
  confirmBtn.disabled = logsToDelete.length === 0;
}

async function confirmDeleteLogs(): Promise<void> {
  const spinner = el<HTMLElement>('deleteLogsSpinner');
  const confirmBtn = el<HTMLButtonElement>('confirmDeleteLogsBtn');
  const sel = getDeleteLogsSelection();
  if (!sel || sel.invalidRange || !sel.match || !sel.payload) return;

  const count = Object.values(logs).filter((log) => log && log.at && sel.match!(log)).length;
  if (count === 0) {
    showNotification('ไม่พบ logs ในช่วงเวลาที่เลือก', 'warning');
    return;
  }

  const confirmed = await showModernConfirm(
    `คุณแน่ใจหรือไม่ที่จะลบ Activity Logs ทั้งหมด ${count} รายการ (${sel.label})?\n\nข้อมูลที่ลบแล้วจะไม่สามารถกู้คืนได้`,
    'ลบ Logs',
    'ยกเลิก',
    'danger',
  );
  if (!confirmed) return;

  try {
    spinner.style.display = 'inline-block';
    confirmBtn.disabled = true;
    const res = await apiRequest<{ ok: boolean; count: number }>('/api/logs/delete-by-month', {
      method: 'POST',
      body: JSON.stringify(sel.payload),
    });
    await fetchSections(['logs']);
    showNotification(`ลบ Activity Logs ${res.count} รายการ (${sel.label}) เรียบร้อยแล้ว`, 'success');
    closeDeleteLogsModal();
  } catch (err) {
    const msg = err instanceof Error ? err.message : 'Unknown error';
    showNotification(`ไม่สามารถลบ Activity Logs ได้: ${msg}`, 'error');
  } finally {
    spinner.style.display = 'none';
    confirmBtn.disabled = false;
  }
}

// Site alert modal
function buildEmployeeDetailRowsHtml(list: EmployeeRecord[], showSiteBadge: boolean): string {
  if (list.length === 0) {
    return `<tr><td colspan="10" style="text-align: center; padding: 1.5rem; color: #64748b; font-size: 0.85rem;">ไม่พบรายชื่อพนักงานตามเงื่อนไขที่เลือก</td></tr>`;
  }
  return list
    .map((emp, idx) => {
      const daysLeft = calculateDaysLeft(emp.expire);
      const status = getStatus(daysLeft);
      const statusClass = status.toLowerCase().replace(' ', '-');
      const isUrgent = daysLeft <= 10;
      const photoUrl = sanitizeImageUrl(emp.picture, DEFAULT_AVATAR_SM);
      const enVal = ceGetLinkedEn(emp) || '-';
      const enTitle = ceGetLinkedEnTitle(emp);
      const nameVal = ceGetLinkedName(emp);
      const nameTitle = ceGetLinkedNameTitle(emp);
      const siteVal = emp.site ? String(emp.site).trim() : '';
      const siteChip =
        showSiteBadge && siteVal
          ? ` <span style="display: inline-block; margin-left: 0.35rem; font-size: 0.62rem; font-weight: 700; color: #1d4ed8; background: #eff6ff; border: 1px solid #bfdbfe; padding: 0.06rem 0.36rem; border-radius: 999px; vertical-align: middle;">${escapeHtml(siteVal)}</span>`
          : '';
      const posVal = ceGetLinkedPosition(emp);
      const posTitle = ceGetLinkedPositionTitle(emp);
      const supVal = ceGetLinkedSupervisor(emp) || '-';
      const supTitle = ceGetLinkedSupervisorTitle(emp);
      const details = `${enVal} | ${posVal} | ${supVal}`;
      const animClass = idx < 15 ? 'popup-row-anim' : '';
      const animStyle = idx < 15 ? `animation-delay: ${idx * 18}ms;` : '';

      return `
        <tr class="${isUrgent ? 'urgent-expiry ' : ''}${animClass}" style="height: 38px; ${animStyle}">
          <td style="padding: 0.25rem; vertical-align: middle; text-align: center;">
            <img src="${escapeHtml(photoUrl)}"
                 alt="${escapeHtml(nameVal)}"
                 class="employee-photo"
                 referrerpolicy="no-referrer"
                 style="width: 28px; height: 28px; border-radius: 50%; object-fit: cover;"
                 data-photo-url="${escapeHtml(emp.picture ? photoUrl : '')}"
                 data-photo-name="${escapeHtml(nameVal)}"
                 data-photo-details="${escapeHtml(details)}">
          </td>
          <td style="padding: 0.25rem 0.3rem; vertical-align: middle; font-size: 0.75rem; font-weight: 600; text-align: center;"${enTitle ? ` title="${escapeHtml(enTitle)}"` : ''}>${escapeHtml(enVal)}</td>
          <td style="padding: 0.25rem 0.3rem; vertical-align: middle; font-size: 0.75rem; font-weight: 600; color: #1f2937; text-align: left;"${nameTitle ? ` title="${escapeHtml(nameTitle)}"` : ''}>${escapeHtml(nameVal)}${siteChip}</td>
          <td style="padding: 0.25rem 0.3rem; vertical-align: middle; font-size: 0.7rem; text-align: center;"${posTitle ? ` title="${escapeHtml(posTitle)}"` : ''}>${escapeHtml(posVal)}</td>
          <td style="padding: 0.25rem 0.3rem; vertical-align: middle; font-size: 0.7rem; text-align: center;"${supTitle ? ` title="${escapeHtml(supTitle)}"` : ''}>${escapeHtml(supVal)}</td>
          <td style="padding: 0.25rem 0.3rem; vertical-align: middle; font-size: 0.7rem; text-align: center;">${escapeHtml(emp.line || emp.Line || '-')}</td>
          <td style="padding: 0.25rem 0.3rem; vertical-align: middle; text-align: center;"><span class="${getRecertifyClass(emp.recertify)}" style="font-size: 0.65rem; padding: 0.15rem 0.3rem;">${escapeHtml(emp.recertify)}</span></td>
          <td style="padding: 0.25rem 0.3rem; vertical-align: middle; font-size: 0.7rem; font-weight: 500; text-align: center;">${escapeHtml(formatDate(emp.expire))}</td>
          <td style="padding: 0.25rem 0.3rem; vertical-align: middle; font-size: 0.75rem; font-weight: 700; text-align: center; color: ${daysLeft < 0 ? '#dc2626' : daysLeft <= 10 ? '#ea580c' : '#059669'};">${daysLeft}</td>
          <td style="padding: 0.25rem 0.3rem; vertical-align: middle; text-align: center;"><span class="status-badge status-${statusClass}" style="font-size: 0.65rem; padding: 0.2rem 0.4rem;">${escapeHtml(status)}</span></td>
        </tr>
      `;
    })
    .join('');
}

function openSiteDetailModal(siteName: string, initialTab = 'All'): void {
  const allForSite = getFilteredEmployeesForDashboard().filter((emp) => {
    const normalized = emp.site && String(emp.site).trim() ? String(emp.site).trim() : 'Unspecified';
    return normalized === siteName;
  });
  allForSite.sort((a, b) => calculateDaysLeft(a.expire) - calculateDaysLeft(b.expire));
  if (allForSite.length === 0) {
    showNotification('ไม่พบข้อมูลพนักงานสำหรับ Site นี้', 'warning');
    return;
  }

  const total = allForSite.length;
  let activeCount = 0;
  let expiringCount = 0;
  let expiredCount = 0;
  allForSite.forEach((emp) => {
    const st = getStatus(calculateDaysLeft(emp.expire));
    if (st === 'Active') activeCount += 1;
    else if (st === 'Expiring Soon') expiringCount += 1;
    else expiredCount += 1;
  });

  const activePct = (activeCount / total) * 100;
  const expiringPct = (expiringCount / total) * 100;
  const expiredPct = (expiredCount / total) * 100;
  const healthClass = expiredCount > 0 ? 'danger' : expiringCount > 0 ? 'warn' : 'ok';
  const healthText = expiredCount > 0 ? '⚠ Action Required' : expiringCount > 0 ? '⏳ Needs Attention' : '✅ Healthy';
  const accentColor = expiredCount > 0 ? '#ef4444' : expiringCount > 0 ? '#f59e0b' : '#10b981';

  const siteFilterEl = optEl<HTMLSelectElement>('dashSiteFilter');
  const isDashFiltered = Boolean(siteFilterEl && siteFilterEl.value === siteName);
  const filterBtnHtml =
    siteName !== 'Unspecified'
      ? `<button type="button" id="popupDashFilterBtn" class="popup-filter-btn${isDashFiltered ? ' is-on' : ''}">${isDashFiltered ? '✓ กรอง Dashboard อยู่ (คลิกเพื่อล้าง)' : '🔍 กรองทั้ง Dashboard ด้วย Site นี้'}</button>`
      : '';

  el<HTMLElement>('siteAlertModalTitle').textContent = `🏢 ${siteName} - Employee Overview`;
  const summaryEl = el<HTMLElement>('siteAlertSummary');
  summaryEl.style.borderLeftColor = accentColor;
  summaryEl.innerHTML = `
    <div class="popup-hero-top">
      <div class="popup-hero-info">
        <div class="popup-hero-icon">🏢</div>
        <div>
          <h3 style="margin: 0; color: #0f172a; font-size: 1.25rem; font-weight: 800;">
            ${escapeHtml(siteName)}
            <span class="popup-health-badge ${healthClass}">${healthText}</span>
          </h3>
          <p style="margin: 0.15rem 0 0; color: #64748b; font-size: 0.84rem;">พนักงานทั้งหมด ${total} คน • คลิกแท็บสถานะเพื่อกรองรายชื่อได้ทันที</p>
        </div>
      </div>
      ${filterBtnHtml}
    </div>
    <div class="popup-progress-wrap">
      ${activePct > 0 ? `<div class="site-progress-seg active" style="width: ${activePct.toFixed(2)}%;"></div>` : ''}
      ${expiringPct > 0 ? `<div class="site-progress-seg expiring" style="width: ${expiringPct.toFixed(2)}%;"></div>` : ''}
      ${expiredPct > 0 ? `<div class="site-progress-seg expired" style="width: ${expiredPct.toFixed(2)}%;"></div>` : ''}
    </div>
    <div class="popup-tabs-grid">
      <button type="button" class="popup-tab-card all" data-tab="All">
        <div class="popup-tab-num">${total}</div>
        <div class="popup-tab-label">All Employees</div>
        <div class="popup-tab-pct">100%</div>
      </button>
      <button type="button" class="popup-tab-card active" data-tab="Active">
        <div class="popup-tab-num">${activeCount}</div>
        <div class="popup-tab-label">Active</div>
        <div class="popup-tab-pct">${activePct.toFixed(1)}%</div>
      </button>
      <button type="button" class="popup-tab-card expiring" data-tab="Expiring Soon">
        <div class="popup-tab-num">${expiringCount}</div>
        <div class="popup-tab-label">Expiring Soon</div>
        <div class="popup-tab-pct">${expiringPct.toFixed(1)}%</div>
      </button>
      <button type="button" class="popup-tab-card expired" data-tab="Expired">
        <div class="popup-tab-num">${expiredCount}</div>
        <div class="popup-tab-label">Expired</div>
        <div class="popup-tab-pct">${expiredPct.toFixed(1)}%</div>
      </button>
    </div>
    <div class="popup-search-row">
      <input type="text" id="popupSiteSearchInput" class="popup-search-input" placeholder="🔍 ค้นหาชื่อ, EN, ตำแหน่ง, Supervisor, Line...">
      <span id="popupSiteCountPill" class="popup-count-pill"></span>
    </div>
  `;

  let activeTab = initialTab || 'All';
  let searchTerm = '';
  const tbody = el<HTMLElement>('siteAlertEmployeesTable');
  const countPill = el<HTMLElement>('popupSiteCountPill');

  const renderFilteredRows = (): void => {
    const q = searchTerm.trim().toLowerCase();
    const rows = allForSite.filter((emp) => {
      if (activeTab !== 'All' && getStatus(calculateDaysLeft(emp.expire)) !== activeTab) return false;
      if (!q) return true;
      const hay = `${ceGetLinkedEn(emp)} ${emp.en || emp.EN || ''} ${ceGetLinkedName(emp)} ${ceGetLinkedGroup(emp)} ${ceGetLinkedPosition(emp)} ${ceGetLinkedSupervisor(emp)} ${emp.line || emp.Line || ''}`.toLowerCase();
      return hay.includes(q);
    });
    summaryEl.querySelectorAll<HTMLElement>('.popup-tab-card').forEach((btn) => {
      btn.classList.toggle('is-selected', btn.getAttribute('data-tab') === activeTab);
    });
    countPill.textContent = `แสดง ${rows.length} / ${total} คน`;
    tbody.innerHTML = buildEmployeeDetailRowsHtml(rows, false);
    bindPhotoClicks(tbody);
  };

  summaryEl.querySelectorAll<HTMLElement>('.popup-tab-card').forEach((btn) => {
    btn.addEventListener('click', () => {
      activeTab = btn.getAttribute('data-tab') || 'All';
      renderFilteredRows();
    });
  });

  const searchInput = optEl<HTMLInputElement>('popupSiteSearchInput');
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      searchTerm = searchInput.value || '';
      renderFilteredRows();
    });
  }

  const dashFilterBtn = optEl<HTMLButtonElement>('popupDashFilterBtn');
  if (dashFilterBtn && siteFilterEl) {
    dashFilterBtn.addEventListener('click', () => {
      const nextVal = siteFilterEl.value === siteName ? '' : siteName;
      siteFilterEl.value = nextVal;
      dashFilterBtn.classList.toggle('is-on', nextVal === siteName);
      dashFilterBtn.textContent =
        nextVal === siteName ? '✓ กรอง Dashboard อยู่ (คลิกเพื่อล้าง)' : '🔍 กรองทั้ง Dashboard ด้วย Site นี้';
      updateDashboard();
    });
  }

  renderFilteredRows();
  el<HTMLElement>('siteAlertModal').classList.add('active');
}

function renderEmployeesDetailModal(
  modalTitle: string,
  heading: string,
  subtitle: string,
  summaryIcon: string,
  summaryColor: string,
  cardsHtml: string,
  list: EmployeeRecord[],
  showSiteBadge: boolean,
): void {
  el<HTMLElement>('siteAlertModalTitle').textContent = modalTitle;

  const summaryEl = el<HTMLElement>('siteAlertSummary');
  summaryEl.style.borderLeftColor = summaryColor;
  summaryEl.innerHTML = `
    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem;">
      <span style="font-size: 2rem;">${summaryIcon}</span>
      <div>
        <h3 style="margin: 0; color: #1f2937; font-size: 1.25rem;">${escapeHtml(heading)}</h3>
        <p style="margin: 0; color: #6b7280; font-size: 0.9rem;">${escapeHtml(subtitle)}</p>
      </div>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 1rem;">
      ${cardsHtml}
    </div>
  `;

  const tbody = el<HTMLElement>('siteAlertEmployeesTable');
  tbody.innerHTML = buildEmployeeDetailRowsHtml(list, showSiteBadge);

  bindPhotoClicks(tbody);
  el<HTMLElement>('siteAlertModal').classList.add('active');
}

function openSiteAlertModal(siteName: string): void {
  const list = siteAlertData[siteName] || [];
  if (list.length === 0) {
    showNotification('ไม่พบข้อมูลพนักงานสำหรับ Site นี้', 'warning');
    return;
  }

  const expired = list.filter((emp) => calculateDaysLeft(emp.expire) < 0).length;
  const critical = list.filter((emp) => {
    const d = calculateDaysLeft(emp.expire);
    return d >= 0 && d <= 10;
  }).length;
  const warning = list.filter((emp) => {
    const d = calculateDaysLeft(emp.expire);
    return d > 10 && d <= 60;
  }).length;

  const summaryIcon = expired > 0 ? '🚨' : critical > 0 ? '⚠️' : '📋';
  const summaryColor = expired > 0 ? '#ef4444' : critical > 0 ? '#f59e0b' : '#10b981';

  const cardsHtml = `
    <div style="text-align: center; padding: 0.75rem; background: #fee2e2; border-radius: 8px; border: 1px solid #fecaca;">
      <div style="font-size: 1.5rem; font-weight: bold; color: #991b1b;">${expired}</div>
      <div style="font-size: 0.8rem; color: #991b1b;">Expired</div>
    </div>
    <div style="text-align: center; padding: 0.75rem; background: #fef3c7; border-radius: 8px; border: 1px solid #fde68a;">
      <div style="font-size: 1.5rem; font-weight: bold; color: #92400e;">${critical}</div>
      <div style="font-size: 0.8rem; color: #92400e;">Critical (≤10 days)</div>
    </div>
    <div style="text-align: center; padding: 0.75rem; background: #dbeafe; border-radius: 8px; border: 1px solid #bfdbfe;">
      <div style="font-size: 1.5rem; font-weight: bold; color: #1e40af;">${warning}</div>
      <div style="font-size: 0.8rem; color: #1e40af;">Warning (11-60 days)</div>
    </div>
  `;

  renderEmployeesDetailModal(
    `🏢 ${siteName} - Expiration Alerts`,
    siteName,
    `Total employees with upcoming expirations: ${list.length}`,
    summaryIcon,
    summaryColor,
    cardsHtml,
    list,
    false,
  );
}

function openStatusDetailModal(targetStatus: string): void {
  const filtered = getFilteredEmployeesForDashboard().filter((emp) => getStatus(calculateDaysLeft(emp.expire)) === targetStatus);
  filtered.sort((a, b) => calculateDaysLeft(a.expire) - calculateDaysLeft(b.expire));
  if (filtered.length === 0) {
    showNotification(`ไม่มีพนักงานในสถานะ ${targetStatus} ตามตัวกรองที่เลือก`, 'success');
    return;
  }

  if (targetStatus === 'Expired') {
    const recent = filtered.filter((emp) => calculateDaysLeft(emp.expire) >= -7).length;
    const older = filtered.length - recent;
    const cardsHtml = `
      <div style="text-align: center; padding: 0.75rem; background: #fee2e2; border-radius: 8px; border: 1px solid #fecaca;">
        <div style="font-size: 1.5rem; font-weight: bold; color: #991b1b;">${filtered.length}</div>
        <div style="font-size: 0.8rem; color: #991b1b;">Total Expired</div>
      </div>
      <div style="text-align: center; padding: 0.75rem; background: #ffedd5; border-radius: 8px; border: 1px solid #fed7aa;">
        <div style="font-size: 1.5rem; font-weight: bold; color: #c2410c;">${recent}</div>
        <div style="font-size: 0.8rem; color: #c2410c;">Overdue 1-7 Days</div>
      </div>
      <div style="text-align: center; padding: 0.75rem; background: #fef2f2; border-radius: 8px; border: 1px solid #fca5a5;">
        <div style="font-size: 1.5rem; font-weight: bold; color: #7f1d1d;">${older}</div>
        <div style="font-size: 0.8rem; color: #7f1d1d;">Overdue &gt;7 Days</div>
      </div>
    `;
    renderEmployeesDetailModal(
      `🚨 Expired Employees (${filtered.length})`,
      'Expired Certifications',
      `รายชื่อพนักงานที่หมดอายุแล้ว (เรียงจากเกินกำหนดมากสุด): ${filtered.length} คน`,
      '🚨',
      '#ef4444',
      cardsHtml,
      filtered,
      true,
    );
  } else if (targetStatus === 'Active') {
    const midTerm = filtered.filter((emp) => {
      const d = calculateDaysLeft(emp.expire);
      return d > 30 && d <= 90;
    }).length;
    const longTerm = filtered.length - midTerm;
    const cardsHtml = `
      <div style="text-align: center; padding: 0.75rem; background: #d1fae5; border-radius: 8px; border: 1px solid #a7f3d0;">
        <div style="font-size: 1.5rem; font-weight: bold; color: #065f46;">${filtered.length}</div>
        <div style="font-size: 0.8rem; color: #065f46;">Total Active</div>
      </div>
      <div style="text-align: center; padding: 0.75rem; background: #dbeafe; border-radius: 8px; border: 1px solid #bfdbfe;">
        <div style="font-size: 1.5rem; font-weight: bold; color: #1e40af;">${midTerm}</div>
        <div style="font-size: 0.8rem; color: #1e40af;">31–90 Days</div>
      </div>
      <div style="text-align: center; padding: 0.75rem; background: #ecfdf5; border-radius: 8px; border: 1px solid #6ee7b7;">
        <div style="font-size: 1.5rem; font-weight: bold; color: #047857;">${longTerm}</div>
        <div style="font-size: 0.8rem; color: #047857;">&gt;90 Days</div>
      </div>
    `;
    renderEmployeesDetailModal(
      `✅ Active Employees (${filtered.length})`,
      'Active Certifications (>30 Days)',
      `รายชื่อพนักงานที่ยังใช้งานได้ปกติ (เรียงจากใกล้ครบกำหนดก่อน): ${filtered.length} คน`,
      '✅',
      '#10b981',
      cardsHtml,
      filtered,
      false,
    );
  } else {
    const critical = filtered.filter((emp) => calculateDaysLeft(emp.expire) <= 10).length;
    const upcoming = filtered.length - critical;
    const cardsHtml = `
      <div style="text-align: center; padding: 0.75rem; background: #fef3c7; border-radius: 8px; border: 1px solid #fde68a;">
        <div style="font-size: 1.5rem; font-weight: bold; color: #92400e;">${filtered.length}</div>
        <div style="font-size: 0.8rem; color: #92400e;">Total Expiring Soon</div>
      </div>
      <div style="text-align: center; padding: 0.75rem; background: #ffedd5; border-radius: 8px; border: 1px solid #fed7aa;">
        <div style="font-size: 1.5rem; font-weight: bold; color: #c2410c;">${critical}</div>
        <div style="font-size: 0.8rem; color: #c2410c;">Critical (0-10 Days)</div>
      </div>
      <div style="text-align: center; padding: 0.75rem; background: #dbeafe; border-radius: 8px; border: 1px solid #bfdbfe;">
        <div style="font-size: 1.5rem; font-weight: bold; color: #1e40af;">${upcoming}</div>
        <div style="font-size: 0.8rem; color: #1e40af;">Upcoming (11-30 Days)</div>
      </div>
    `;
    renderEmployeesDetailModal(
      `⏳ Expiring Soon Employees (${filtered.length})`,
      'Expiring Soon (≤30 Days)',
      `รายชื่อพนักงานที่ใกล้หมดอายุ (เรียงจากเหลือวันน้อยสุด): ${filtered.length} คน`,
      '⏳',
      '#f59e0b',
      cardsHtml,
      filtered,
      true,
    );
  }
}

function openMonthlyDetailModal(year: number, month: number, label: string): void {
  const list = getFilteredEmployeesForDashboard().filter((emp) => {
    const ym = getExpireYearMonth(emp.expire);
    return Boolean(ym && ym.year === year && ym.month === month);
  });
  list.sort((a, b) => calculateDaysLeft(a.expire) - calculateDaysLeft(b.expire));
  if (list.length === 0) return;

  let activeCount = 0;
  let expiringCount = 0;
  let expiredCount = 0;
  list.forEach((emp) => {
    const st = getStatus(calculateDaysLeft(emp.expire));
    if (st === 'Active') activeCount += 1;
    else if (st === 'Expiring Soon') expiringCount += 1;
    else expiredCount += 1;
  });

  const cardsHtml = `
    <div style="text-align: center; padding: 0.75rem; background: #ecfdf5; border-radius: 8px; border: 1px solid #a7f3d0;">
      <div style="font-size: 1.5rem; font-weight: bold; color: #047857;">${activeCount}</div>
      <div style="font-size: 0.8rem; color: #047857;">Active</div>
    </div>
    <div style="text-align: center; padding: 0.75rem; background: #fef3c7; border-radius: 8px; border: 1px solid #fde68a;">
      <div style="font-size: 1.5rem; font-weight: bold; color: #92400e;">${expiringCount}</div>
      <div style="font-size: 0.8rem; color: #92400e;">Expiring Soon</div>
    </div>
    <div style="text-align: center; padding: 0.75rem; background: #fee2e2; border-radius: 8px; border: 1px solid #fecaca;">
      <div style="font-size: 1.5rem; font-weight: bold; color: #991b1b;">${expiredCount}</div>
      <div style="font-size: 0.8rem; color: #991b1b;">Expired</div>
    </div>
  `;

  renderEmployeesDetailModal(
    `📅 ${label} - Expiring Employees (${list.length})`,
    `Expiring in ${label}`,
    `พนักงานที่หมดอายุในเดือน ${label}: ${list.length} คน`,
    '📈',
    expiredCount > 0 ? '#ef4444' : expiringCount > 0 ? '#f59e0b' : '#3b82f6',
    cardsHtml,
    list,
    true,
  );
}

function closeSiteAlertModal(): void {
  el<HTMLElement>('siteAlertModal').classList.remove('active');
}

function openCurrentUserProfile(): void {
  if (!currentUser || !users[currentUser]) return;
  const userData = users[currentUser];
  const profileImage = sanitizeImageUrl(userData.profilePicture, DEFAULT_AVATAR_SM);
  const fullName = userData.fullName || currentUser;
  const role = userData.role || 'Unknown';
  const createdDate = userData.createdAt ? formatTimestamp(userData.createdAt) : 'Unknown';
  openPhotoModal(profileImage, fullName, `Username: ${currentUser} | Role: ${role} | Created: ${createdDate}`);
}

function clearEmployeeForm(): void {
  if (!editingEmployee) {
    el<HTMLFormElement>('employeeForm').reset();
    el<HTMLElement>('picturePreview').style.display = 'none';
    el<HTMLElement>('pictureUrlDisplay').textContent = '';
    el<HTMLElement>('calculatedExpire').style.display = 'none';
    el<HTMLElement>('enNotification').style.display = 'none';
    el<HTMLSelectElement>('expireDateMode').value = 'manual';
    toggleExpireDateMode();
    existingEmployeeData = null;
    showNotification('ล้างข้อมูลฟอร์มเรียบร้อยแล้ว', 'info');
  } else {
    showNotification('ไม่สามารถล้างข้อมูลได้ขณะแก้ไขพนักงาน', 'warning');
  }
}

function updateStartDateOption(): void {
  const isCustom = el<HTMLInputElement>('startFromCustom').checked;
  const customGroup = el<HTMLElement>('customStartDateGroup');
  const startDateDisplay = el<HTMLElement>('startDateDisplay');
  const today = new Date().toISOString().split('T')[0];

  if (isCustom) {
    customGroup.style.display = 'block';
    el<HTMLInputElement>('customStartDate').value = today;
    startDateDisplay.textContent = `Start Date: Custom (${today})`;
  } else {
    customGroup.style.display = 'none';
    startDateDisplay.textContent = `Start Date: Today (${today})`;
  }
  updateRecertificationButtons();
}

function updateRecertificationButtons(): void {
  const isCustom = el<HTMLInputElement>('startFromCustom').checked;
  const customDate = el<HTMLInputElement>('customStartDate').value;
  const today = new Date().toISOString().split('T')[0];

  if (isCustom && customDate) {
    el<HTMLElement>('startDateDisplay').textContent = `Start Date: Custom (${customDate})`;
  } else if (!isCustom) {
    el<HTMLElement>('startDateDisplay').textContent = `Start Date: Today (${today})`;
  }

  const label = isCustom && customDate ? 'selected date' : 'today';
  el<HTMLElement>('autoButtonText').textContent = `+6 months from ${label}`;
  el<HTMLElement>('yearButtonText').textContent = `+6 months from ${label}`;
  el<HTMLElement>('secureButtonText').textContent = `+2 years from ${label}`;
}

function updateRecertificationType(type: string, months: number): void {
  if (!editingEmployee || !employees[editingEmployee]) {
    showNotification('ฟังก์ชันนี้ใช้ได้เฉพาะในโหมดแก้ไขเท่านั้น', 'warning');
    return;
  }

  const isCustom = el<HTMLInputElement>('startFromCustom').checked;
  let startDate: Date;
  if (isCustom) {
    const customDate = el<HTMLInputElement>('customStartDate').value;
    if (!customDate) {
      showNotification('กรุณาเลือกวันที่เริ่มต้น', 'warning');
      return;
    }
    startDate = new Date(customDate);
  } else {
    startDate = new Date();
  }

  const newExpireDate = new Date(startDate);
  if (months >= 12) newExpireDate.setFullYear(newExpireDate.getFullYear() + Math.floor(months / 12));
  else newExpireDate.setMonth(newExpireDate.getMonth() + months);

  const formattedDate = newExpireDate.toISOString().split('T')[0];
  el<HTMLInputElement>('empRecertify').value = type;
  el<HTMLInputElement>('empExpire').value = formattedDate;

  const preview = el<HTMLElement>('recertificationPreview');
  const currentRecertify = employees[editingEmployee].recertify || 'Unknown';
  const currentExpire = employees[editingEmployee].expire || 'Unknown';
  const startDateText = isCustom
    ? formatDate(el<HTMLInputElement>('customStartDate').value)
    : formatDate(new Date().toISOString().split('T')[0]);

  el<HTMLElement>('recertificationPreviewContent').innerHTML = `
    <div style="display: grid; grid-template-columns: 1fr auto 1fr; gap: 1rem; align-items: center;">
      <div>
        <div style="font-weight: 600; color: #6b7280;">Current:</div>
        <div>Type: <span style="color: #dc2626;">${escapeHtml(currentRecertify)}</span></div>
        <div>Expire: <span style="color: #dc2626;">${escapeHtml(formatDate(currentExpire))}</span></div>
      </div>
      <div style="font-size: 1.5rem; color: #059669;">→</div>
      <div>
        <div style="font-weight: 600; color: #059669;">New:</div>
        <div>Type: <span style="color: #059669;">${escapeHtml(type)}</span></div>
        <div>Expire: <span style="color: #059669;">${escapeHtml(formatDate(formattedDate))}</span></div>
      </div>
    </div>
    <div style="margin-top: 0.75rem; padding: 0.5rem; background: #f0fdf4; border-radius: 6px; border-left: 3px solid #22c55e;">
      <div style="font-size: 0.8rem; color: #15803d;">
        ✅ Calculated from ${isCustom ? 'custom date' : 'today'} (${escapeHtml(startDateText)}) + ${months >= 12 ? `${Math.floor(months / 12)} years` : `${months} months`}
      </div>
    </div>
  `;
  preview.style.display = 'block';
  showNotification(`อัปเดต Recertification Type เป็น ${type} และกำหนดวันหมดอายุใหม่เรียบร้อยแล้ว`, 'success');
}

export function initRecertifyApp(): void {
  // Expose handlers referenced by existing inline attributes in index.html
  Object.assign(window as unknown as Record<string, unknown>, {
    closeEmployeeModal,
    openEmployeeEditHistoryModal,
    closeEmployeeEditHistoryModal,
    openAllEditHistoryModal,
    closeAllEditHistoryModal,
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
    autoFillFromCompanyData,
  });

  const empHistModalEl = optEl<HTMLElement>('employeeHistoryModal');
  empHistModalEl?.addEventListener('click', (e) => {
    if (e.target === empHistModalEl) closeEmployeeEditHistoryModal();
  });
  document.querySelectorAll<HTMLButtonElement>('[data-emp-hist-filter]').forEach((btn) => {
    btn.addEventListener('click', () => {
      empHistoryFilter = btn.getAttribute('data-emp-hist-filter') === 'edit' ? 'edit' : 'all';
      renderEmployeeEditHistoryModal();
    });
  });

  const allHistModalEl = optEl<HTMLElement>('allEditHistoryModal');
  allHistModalEl?.addEventListener('click', (e) => {
    if (e.target === allHistModalEl) closeAllEditHistoryModal();
  });
  ['allHistSupervisorFilter', 'allHistExpireYearFilter', 'allHistExpireMonthFilter', 'allHistLineFilter', 'allHistSiteFilter'].forEach((id) => {
    optEl<HTMLSelectElement>(id)?.addEventListener('change', () => {
      allHistPage = 1;
      renderAllEditHistoryModal();
    });
  });
  optEl<HTMLInputElement>('allHistSearch')?.addEventListener('input', () => {
    allHistPage = 1;
    renderAllEditHistoryModal();
  });
  document.querySelectorAll<HTMLButtonElement>('[data-all-hist-filter]').forEach((btn) => {
    btn.addEventListener('click', () => {
      allHistTypeFilter = btn.getAttribute('data-all-hist-filter') === 'all' ? 'all' : 'edit';
      allHistPage = 1;
      renderAllEditHistoryModal();
    });
  });
  optEl<HTMLButtonElement>('allHistClearBtn')?.addEventListener('click', () => {
    clearAllEditHistoryFilters();
  });

  initCompanyEmployeesUI();

  // Check whether first-run admin setup is needed
  void checkAuthStatus();

  // First-run setup form
  const setupForm = optEl<HTMLFormElement>('setupForm');
  setupForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const spinner = el<HTMLElement>('setupSpinner');
    const fullName = el<HTMLInputElement>('setupFullName').value.trim();
    const password = el<HTMLInputElement>('setupPassword').value;
    const confirmPassword = el<HTMLInputElement>('setupConfirmPassword').value;

    if (password !== confirmPassword) {
      showError('Passwords do not match');
      return;
    }

    spinner.style.display = 'inline-block';
    try {
      const res = await apiRequest<{
        token: string;
        user: UserRecord;
        menuPermissions?: Record<string, UserRole[]>;
      }>('/api/auth/setup', {
        method: 'POST',
        body: JSON.stringify({ fullName, password }),
      });
      enterApp('admin', res.user, res.token, false, res.menuPermissions);
      showNotification('ตั้งค่าบัญชีผู้ดูแลระบบเรียบร้อยแล้ว', 'success');
    } catch (err) {
      showError(err instanceof Error ? err.message : 'Setup failed');
    } finally {
      spinner.style.display = 'none';
    }
  });

  // Login form
  el<HTMLFormElement>('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const spinner = el<HTMLElement>('loginSpinner');
    const username = el<HTMLInputElement>('username').value.trim();
    const password = el<HTMLInputElement>('password').value;

    spinner.style.display = 'inline-block';
    try {
      const res = await apiRequest<{
        token: string;
        user: UserRecord;
        menuPermissions?: Record<string, UserRole[]>;
      }>('/api/auth/login', {
        method: 'POST',
        body: JSON.stringify({ username, password }),
      });
      enterApp(res.user.username || username, res.user, res.token, false, res.menuPermissions);
      showNotification(`เข้าสู่ระบบสำเร็จ ยินดีต้อนรับ ${username}`, 'success');
    } catch (err) {
      showError(err instanceof Error ? err.message : 'Invalid username or password');
    } finally {
      spinner.style.display = 'none';
    }
  });

  // Login password visibility toggle & interactive spotlight/3D tilt
  const toggleLoginPwBtn = optEl<HTMLButtonElement>('toggleLoginPassword');
  const loginPwInput = optEl<HTMLInputElement>('password');
  const loginPwEyeIcon = document.getElementById('loginPwEyeIcon');
  if (toggleLoginPwBtn && loginPwInput) {
    toggleLoginPwBtn.setAttribute('aria-pressed', 'false');
    toggleLoginPwBtn.addEventListener('click', () => {
      const show = loginPwInput.type === 'password';
      loginPwInput.type = show ? 'text' : 'password';
      toggleLoginPwBtn.setAttribute('aria-pressed', show ? 'true' : 'false');
      toggleLoginPwBtn.title = show ? 'ซ่อนรหัสผ่าน' : 'แสดงรหัสผ่าน';
      if (loginPwEyeIcon) {
        loginPwEyeIcon.innerHTML = show
          ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>'
          : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
      }
      loginPwInput.focus();
    });
  }

  (function initLoginMotionEngine() {
    const container = optEl<HTMLElement>('loginContainer');
    const cardEl = optEl<HTMLElement>('loginCard');
    if (!container || !cardEl) return;

    const farLayer = container.querySelector<HTMLElement>('[data-parallax-depth="far"]');
    const midLayer = container.querySelector<HTMLElement>('[data-parallax-depth="mid"]');
    const nearLayer = container.querySelector<HTMLElement>('[data-parallax-depth="near"]');
    const spotlightEl = optEl<HTMLElement>('loginViewportSpotlight');
    const canvas = optEl<HTMLCanvasElement>('loginCircuitCanvas');
    const ctx = canvas ? canvas.getContext('2d') : null;
    const magneticBtns = Array.from(container.querySelectorAll<HTMLElement>('.login-submit-btn'));

    const reducedMotionMQ = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
    const finePointerMQ = window.matchMedia ? window.matchMedia('(hover: hover) and (pointer: fine)') : null;

    const isMotionAllowed = (): boolean => {
      if (reducedMotionMQ && reducedMotionMQ.matches) return false;
      if (finePointerMQ && !finePointerMQ.matches) return false;
      if (window.innerWidth <= 640) return false;
      return true;
    };

    const isLoginVisible = (): boolean => {
      if (document.hidden) return false;
      if (container.style.display === 'none') return false;
      return container.offsetParent !== null || window.getComputedStyle(container).display !== 'none';
    };

    const damp = (current: number, targetVal: number, lambda: number, dt: number): number =>
      current + (targetVal - current) * (1 - Math.exp(-lambda * dt));

    let rafId = 0;
    let lastTs = 0;
    let cardEntryDone = false;
    let pointerInside = false;
    let cardHovered = false;
    let viewW = window.innerWidth || 1280;
    let viewH = window.innerHeight || 720;
    let canvasW = 0;
    let canvasH = 0;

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
      spotOpacity: 0,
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
      spotOpacity: 0,
    };

    const magStates = magneticBtns.map((btn) => ({
      el: btn,
      hovered: false,
      tx: 0,
      ty: 0,
      cx: 0,
      cy: 0,
    }));

    interface CircuitPoint { x: number; y: number }
    interface CircuitTrace {
      color: [number, number, number];
      pts: CircuitPoint[];
      segLens: number[];
      totalLen: number;
    }
    interface CircuitPulse {
      traceIdx: number;
      progress: number;
      baseSpeed: number;
      dir: 1 | -1;
      tailFrac: number;
    }
    interface TrailSpark {
      x: number;
      y: number;
      vx: number;
      vy: number;
      radius: number;
      life: number;
      maxLife: number;
      color: [number, number, number];
    }

    let traces: CircuitTrace[] = [];
    let pulses: CircuitPulse[] = [];
    const trailSparks: TrailSpark[] = [];
    let lastTrailX = -999;
    let lastTrailY = -999;

    const buildCircuitGeometry = (w: number, h: number) => {
      const specs: Array<{ color: [number, number, number]; pts: Array<[number, number]> }> = [
        { color: [34, 211, 238], pts: [[0.99, 0.06], [0.91, 0.06], [0.87, 0.11], [0.80, 0.11], [0.76, 0.16], [0.71, 0.16]] },
        { color: [56, 189, 248], pts: [[0.99, 0.14], [0.93, 0.14], [0.88, 0.19], [0.82, 0.19], [0.77, 0.25], [0.72, 0.25]] },
        { color: [139, 92, 246], pts: [[0.97, 0.28], [0.90, 0.28], [0.86, 0.34], [0.80, 0.34], [0.75, 0.40]] },
        { color: [34, 211, 238], pts: [[0.94, 0.02], [0.94, 0.12], [0.89, 0.17], [0.89, 0.31], [0.84, 0.37], [0.84, 0.48]] },
        { color: [56, 189, 248], pts: [[0.01, 0.14], [0.09, 0.14], [0.14, 0.20], [0.22, 0.20], [0.26, 0.25]] },
        { color: [139, 92, 246], pts: [[0.01, 0.29], [0.08, 0.29], [0.13, 0.35], [0.20, 0.35], [0.25, 0.41]] },
        { color: [34, 211, 238], pts: [[0.05, 0.04], [0.05, 0.19], [0.10, 0.24], [0.10, 0.39], [0.15, 0.45]] },
        { color: [34, 211, 238], pts: [[0.01, 0.64], [0.11, 0.64], [0.17, 0.70], [0.27, 0.70], [0.33, 0.78]] },
        { color: [251, 191, 36], pts: [[0.02, 0.76], [0.14, 0.76], [0.20, 0.82], [0.29, 0.82], [0.34, 0.90]] },
        { color: [56, 189, 248], pts: [[0.04, 0.94], [0.16, 0.87], [0.24, 0.87], [0.30, 0.95]] },
        { color: [168, 85, 247], pts: [[0.01, 0.84], [0.09, 0.84], [0.14, 0.91], [0.23, 0.91], [0.28, 0.98]] },
        { color: [34, 211, 238], pts: [[0.99, 0.63], [0.89, 0.63], [0.83, 0.69], [0.73, 0.69], [0.67, 0.77]] },
        { color: [251, 191, 36], pts: [[0.98, 0.75], [0.86, 0.75], [0.80, 0.81], [0.71, 0.81], [0.66, 0.89]] },
        { color: [56, 189, 248], pts: [[0.96, 0.94], [0.84, 0.86], [0.76, 0.86], [0.70, 0.95]] },
        { color: [168, 85, 247], pts: [[0.99, 0.83], [0.91, 0.83], [0.86, 0.90], [0.77, 0.90], [0.72, 0.98]] },
      ];

      traces = specs.map((spec) => {
        const pts = spec.pts.map((p) => ({ x: p[0] * w, y: p[1] * h }));
        const segLens: number[] = [];
        let totalLen = 0;
        for (let i = 0; i < pts.length - 1; i++) {
          const len = Math.hypot(pts[i + 1].x - pts[i].x, pts[i + 1].y - pts[i].y);
          segLens.push(len);
          totalLen += len;
        }
        return { color: spec.color, pts, segLens, totalLen };
      });

      pulses = [];
      traces.forEach((_trace, tIdx) => {
        const count = tIdx < 7 ? 1 : 2;
        for (let k = 0; k < count; k++) {
          pulses.push({
            traceIdx: tIdx,
            progress: (k * 0.52 + ((tIdx * 0.19) % 1)) % 1,
            baseSpeed: 0.085 + ((tIdx * 17 + k * 29) % 10) * 0.011,
            dir: (tIdx + k) % 2 === 0 ? 1 : -1,
            tailFrac: 0.14 + ((tIdx + k) % 3) * 0.035,
          });
        }
      });
    };

    const pointAtTrace = (trace: CircuitTrace, dist: number): CircuitPoint => {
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
    };

    const resizeCanvas = () => {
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
    };

    const renderCircuits = (dt: number) => {
      if (!ctx || !canvas || !canvasW || !canvasH) return;
      ctx.clearRect(0, 0, canvasW, canvasH);

      const layerRect = canvas.getBoundingClientRect();
      const cursorX = cur.spotPx - layerRect.left;
      const cursorY = cur.spotPy - layerRect.top;
      const activeRadius = 250;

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

      ctx.save();
      ctx.globalCompositeOperation = 'lighter';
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

        const headR = 2.1 + proximity * 2.2;
        const glow = ctx.createRadialGradient(headPt.x, headPt.y, 0, headPt.x, headPt.y, headR * 4.2);
        glow.addColorStop(0, `rgba(255, 255, 255, ${(0.72 + proximity * 0.28).toFixed(3)})`);
        glow.addColorStop(0.32, `rgba(${c[0]}, ${c[1]}, ${c[2]}, ${(0.55 + proximity * 0.4).toFixed(3)})`);
        glow.addColorStop(1, 'rgba(0, 0, 0, 0)');
        ctx.fillStyle = glow;
        ctx.beginPath();
        ctx.arc(headPt.x, headPt.y, headR * 4.2, 0, Math.PI * 2);
        ctx.fill();
      }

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
        g.addColorStop(1, 'rgba(0, 0, 0, 0)');
        ctx.fillStyle = g;
        ctx.beginPath();
        ctx.arc(sp.x, sp.y, rad * 3.4, 0, Math.PI * 2);
        ctx.fill();
      }
      ctx.restore();
    };

    const resetAllMotion = () => {
      if (farLayer) farLayer.style.transform = '';
      if (midLayer) midLayer.style.transform = '';
      if (nearLayer) nearLayer.style.transform = '';
      if (spotlightEl) {
        spotlightEl.classList.remove('is-visible');
        spotlightEl.style.transform = 'translate3d(-999px, -999px, 0)';
      }
      cardEl.classList.remove('is-motion-active');
      cardEl.style.transform = '';
      cardEl.style.removeProperty('--sheen-x');
      cardEl.style.removeProperty('--sheen-y');
      cardEl.style.removeProperty('--sheen-opacity');
      cardEl.style.removeProperty('--spot-x');
      cardEl.style.removeProperty('--spot-y');
      cardEl.style.removeProperty('--spot-opacity');
      magStates.forEach((m) => {
        m.hovered = false;
        m.tx = 0; m.ty = 0; m.cx = 0; m.cy = 0;
        m.el.classList.remove('is-magnetic-active');
        m.el.style.removeProperty('--mag-x');
        m.el.style.removeProperty('--mag-y');
      });
      if (ctx && canvasW && canvasH) ctx.clearRect(0, 0, canvasW, canvasH);
    };

    const stopLoop = () => {
      if (rafId) {
        window.cancelAnimationFrame(rafId);
        rafId = 0;
      }
      lastTs = 0;
    };

    const tick = (ts: number) => {
      if (!isMotionAllowed() || !isLoginVisible()) {
        stopLoop();
        if (!isMotionAllowed()) resetAllMotion();
        return;
      }
      const dt = lastTs ? Math.min(0.05, Math.max(0.001, (ts - lastTs) / 1000)) : 0.016;
      lastTs = ts;

      cur.farX = damp(cur.farX, -target.nx * 16, 4.2, dt);
      cur.farY = damp(cur.farY, -target.ny * 10, 4.2, dt);
      cur.midX = damp(cur.midX, -target.nx * 30, 5.4, dt);
      cur.midY = damp(cur.midY, -target.ny * 18, 5.4, dt);
      cur.nearX = damp(cur.nearX, -target.nx * 44, 6.6, dt);
      cur.nearY = damp(cur.nearY, -target.ny * 26, 6.6, dt);

      if (farLayer) farLayer.style.transform = `translate3d(${cur.farX.toFixed(2)}px, ${cur.farY.toFixed(2)}px, 0)`;
      if (midLayer) midLayer.style.transform = `translate3d(${cur.midX.toFixed(2)}px, ${cur.midY.toFixed(2)}px, 0)`;
      if (nearLayer) nearLayer.style.transform = `translate3d(${cur.nearX.toFixed(2)}px, ${cur.nearY.toFixed(2)}px, 0)`;

      cur.spotPx = damp(cur.spotPx, target.px, 9.0, dt);
      cur.spotPy = damp(cur.spotPy, target.py, 9.0, dt);
      if (spotlightEl) {
        spotlightEl.style.transform = `translate3d(${cur.spotPx.toFixed(1)}px, ${cur.spotPy.toFixed(1)}px, 0)`;
      }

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
      cardEl.style.setProperty('--sheen-x', `${cur.sheenX.toFixed(2)}%`);
      cardEl.style.setProperty('--sheen-y', `${cur.sheenY.toFixed(2)}%`);
      cardEl.style.setProperty('--sheen-opacity', cur.sheenOpacity.toFixed(3));
      cardEl.style.setProperty('--spot-x', `${cur.sheenX.toFixed(2)}%`);
      cardEl.style.setProperty('--spot-y', `${cur.sheenY.toFixed(2)}%`);
      cardEl.style.setProperty('--spot-opacity', cur.spotOpacity.toFixed(3));

      for (let i = 0; i < magStates.length; i++) {
        const m = magStates[i];
        m.cx = damp(m.cx, m.tx, 12.5, dt);
        m.cy = damp(m.cy, m.ty, 12.5, dt);
        if (Math.abs(m.cx) > 0.02 || Math.abs(m.cy) > 0.02 || m.hovered) {
          m.el.style.setProperty('--mag-x', `${m.cx.toFixed(2)}px`);
          m.el.style.setProperty('--mag-y', `${m.cy.toFixed(2)}px`);
        } else {
          m.el.style.setProperty('--mag-x', '0px');
          m.el.style.setProperty('--mag-y', '0px');
        }
      }

      renderCircuits(dt);
      rafId = window.requestAnimationFrame(tick);
    };

    const syncEngineState = () => {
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
      magStates.forEach((m) => m.el.classList.add('is-magnetic-active'));
      if (!rafId) {
        lastTs = 0;
        rafId = window.requestAnimationFrame(tick);
      }
    };

    cardEl.addEventListener(
      'animationend',
      () => {
        cardEl.style.animation = 'none';
        cardEntryDone = true;
        if (isMotionAllowed()) cardEl.classList.add('is-motion-active');
      },
      { once: true }
    );

    container.addEventListener(
      'pointermove',
      (evt: PointerEvent) => {
        if (evt.pointerType === 'touch' || !isMotionAllowed() || !isLoginVisible()) return;
        pointerInside = true;
        if (!cardEntryDone) {
          cardEl.style.animation = 'none';
          cardEntryDone = true;
          cardEl.classList.add('is-motion-active');
        }
        if (spotlightEl) spotlightEl.classList.add('is-visible');

        const rect = container.getBoundingClientRect();
        const x = evt.clientX - rect.left;
        const y = evt.clientY - rect.top;
        target.px = x;
        target.py = y;
        target.nx = Math.max(-1, Math.min(1, (x / Math.max(1, rect.width)) * 2 - 1));
        target.ny = Math.max(-1, Math.min(1, (y / Math.max(1, rect.height)) * 2 - 1));

        const cRect = cardEl.getBoundingClientRect();
        if (cRect.width && cRect.height) {
          const relX = (evt.clientX - cRect.left) / cRect.width;
          const relY = (evt.clientY - cRect.top) / cRect.height;
          target.sheenX = Math.max(-0.25, Math.min(1.25, relX)) * 100;
          target.sheenY = Math.max(-0.25, Math.min(1.25, relY)) * 100;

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
              color: Math.random() > 0.38 ? [34, 211, 238] : [168, 85, 247],
            });
          }
        }
      },
      { passive: true }
    );

    container.addEventListener('pointerleave', () => {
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
      if (spotlightEl) spotlightEl.classList.remove('is-visible');
    });

    cardEl.addEventListener('pointerenter', (evt: PointerEvent) => {
      if (evt.pointerType === 'touch') return;
      cardHovered = true;
    });
    cardEl.addEventListener('pointerleave', () => {
      cardHovered = false;
    });

    magStates.forEach((m) => {
      m.el.addEventListener('pointerenter', (evt: PointerEvent) => {
        if (evt.pointerType === 'touch' || !isMotionAllowed()) return;
        m.hovered = true;
      });
      m.el.addEventListener(
        'pointermove',
        (evt: PointerEvent) => {
          if (evt.pointerType === 'touch' || !isMotionAllowed()) return;
          const bRect = m.el.getBoundingClientRect();
          if (!bRect.width || !bRect.height) return;
          const rx = (evt.clientX - bRect.left) / bRect.width;
          const ry = (evt.clientY - bRect.top) / bRect.height;
          m.el.style.setProperty('--btn-x', `${(rx * 100).toFixed(1)}%`);
          m.el.style.setProperty('--btn-y', `${(ry * 100).toFixed(1)}%`);
          m.tx = (rx - 0.5) * 13;
          m.ty = (ry - 0.5) * 7.5 - 2;
        },
        { passive: true }
      );
      m.el.addEventListener('pointerleave', () => {
        m.hovered = false;
        m.tx = 0;
        m.ty = 0;
      });
    });

    let resizeTimer = 0;
    window.addEventListener('resize', () => {
      window.clearTimeout(resizeTimer);
      resizeTimer = window.setTimeout(syncEngineState, 120);
    });
    document.addEventListener('visibilitychange', syncEngineState);
    if (reducedMotionMQ && typeof reducedMotionMQ.addEventListener === 'function') {
      reducedMotionMQ.addEventListener('change', syncEngineState);
    }
    if (finePointerMQ && typeof finePointerMQ.addEventListener === 'function') {
      finePointerMQ.addEventListener('change', syncEngineState);
    }
    if (typeof MutationObserver === 'function') {
      const visObserver = new MutationObserver(syncEngineState);
      visObserver.observe(container, { attributes: true, attributeFilter: ['style', 'class'] });
    }

    syncEngineState();
  })();

  el<HTMLButtonElement>('logoutBtn').addEventListener('click', () => {
    void logout();
  });

  (function initPortalThemeAndMotion(): void {
    const ACTIVE_USER_KEY = 'cs2_portal_theme_active_user';
    const USER_THEME_PREFIX = 'cs2_portal_theme_u_';
    const toggleBtn = optEl<HTMLButtonElement>('portalThemeToggle');
    const appContainer = optEl<HTMLElement>('appContainer');
    const spotlight = optEl<HTMLElement>('portalCursorSpotlight');

    const userThemeKey = (uname: string): string => USER_THEME_PREFIX + String(uname || '').trim().toLowerCase();

    const readStoredUserTheme = (uname: string): 'dark' | 'light' | '' => {
      if (!uname) return '';
      try {
        const saved = window.localStorage.getItem(userThemeKey(uname));
        if (saved === 'dark' || saved === 'light') return saved;
      } catch {
        // ignore storage errors
      }
      return '';
    };

    const applyPortalTheme = (theme: 'dark' | 'light', persistForUser: string, syncServer: boolean): void => {
      const next: 'dark' | 'light' = theme === 'dark' ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', next);
      if (toggleBtn) {
        toggleBtn.setAttribute('aria-checked', next === 'dark' ? 'true' : 'false');
        toggleBtn.setAttribute('data-mode', next);
      }
      const uname = persistForUser || currentUser || '';
      if (uname) {
        try {
          window.localStorage.setItem(ACTIVE_USER_KEY, String(uname).trim().toLowerCase());
          window.localStorage.setItem(userThemeKey(uname), next);
        } catch {
          // ignore storage errors
        }
        if (syncServer && authToken) {
          void apiRequest('/api/auth/theme', {
            method: 'POST',
            body: JSON.stringify({ theme: next }),
          }).catch(() => {});
        }
      }
      updateNavTabIndicator(true);
    };

    syncPortalThemeForUserRef = (uname: string, serverTheme: string): void => {
      const cleanUser = String(uname || '').trim().toLowerCase();
      const resolved: 'dark' | 'light' =
        serverTheme === 'dark' || serverTheme === 'light'
          ? serverTheme
          : readStoredUserTheme(cleanUser) || 'light';
      applyPortalTheme(resolved, cleanUser, false);
    };

    clearActiveUserPortalThemeRef = (): void => {
      try {
        window.localStorage.removeItem(ACTIVE_USER_KEY);
      } catch {
        // ignore
      }
      applyPortalTheme('light', '', false);
    };

    let initUser = '';
    try {
      initUser = window.localStorage.getItem(ACTIVE_USER_KEY) || '';
    } catch {
      // ignore
    }
    const initialTheme: 'dark' | 'light' = initUser ? readStoredUserTheme(initUser) || 'light' : 'light';
    applyPortalTheme(initialTheme, '', false);

    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        const current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        applyPortalTheme(current === 'dark' ? 'light' : 'dark', currentUser || initUser, true);
      });
    }

    window.addEventListener('storage', (evt: StorageEvent) => {
      const activeU = (currentUser || initUser || '').trim().toLowerCase();
      if (activeU && evt.key === userThemeKey(activeU) && (evt.newValue === 'light' || evt.newValue === 'dark')) {
        applyPortalTheme(evt.newValue, '', false);
      }
    });

    if (!appContainer || !spotlight) return;

    const SHEEN_SELECTOR = '.header, .card, .company-header-card, .company-filter-card, .company-stat-card';
    const reducedMotionMQ = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
    const finePointerMQ = window.matchMedia ? window.matchMedia('(hover: hover) and (pointer: fine)') : null;

    let enabled = false;
    let rafId = 0;
    let lastTs = 0;
    let targetX = -999;
    let targetY = -999;
    let curX = -999;
    let curY = -999;
    let pointerActive = false;
    let hoveredSurface: HTMLElement | null = null;

    const isPortalVisible = (): boolean =>
      !document.hidden && window.getComputedStyle(appContainer).display !== 'none' && appContainer.offsetWidth > 0;

    const shouldEnableMotion = (): boolean => {
      if (!isPortalVisible()) return false;
      if (reducedMotionMQ?.matches) return false;
      if (finePointerMQ && !finePointerMQ.matches) return false;
      if (window.innerWidth <= 640) return false;
      return true;
    };

    const clearHoveredSurface = (): void => {
      if (hoveredSurface) {
        hoveredSurface.classList.remove('is-sheen-hover');
        hoveredSurface = null;
      }
    };

    const stopMotion = (): void => {
      if (rafId) {
        window.cancelAnimationFrame(rafId);
        rafId = 0;
      }
      pointerActive = false;
      spotlight.classList.remove('is-visible');
      clearHoveredSurface();
    };

    const tick = (ts: number): void => {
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
    };

    const ensureTick = (): void => {
      if (!rafId && enabled && pointerActive) {
        lastTs = 0;
        rafId = window.requestAnimationFrame(tick);
      }
    };

    const onPortalPointerMove = (evt: PointerEvent): void => {
      if (!enabled) return;
      if (evt.pointerType && evt.pointerType !== 'mouse' && evt.pointerType !== 'pen') return;
      targetX = evt.clientX;
      targetY = evt.clientY;
      if (!pointerActive) {
        curX = targetX;
        curY = targetY;
        pointerActive = true;
        spotlight.style.transform = `translate3d(${curX.toFixed(1)}px, ${curY.toFixed(1)}px, 0)`;
        spotlight.classList.add('is-visible');
      }
      ensureTick();

      const rawTarget = evt.target as Element | null;
      const targetEl = rawTarget && typeof rawTarget.closest === 'function' ? rawTarget.closest<HTMLElement>(SHEEN_SELECTOR) : null;
      if (targetEl && appContainer.contains(targetEl)) {
        if (hoveredSurface && hoveredSurface !== targetEl) {
          hoveredSurface.classList.remove('is-sheen-hover');
        }
        hoveredSurface = targetEl;
        const rect = targetEl.getBoundingClientRect();
        targetEl.style.setProperty('--portal-mx', `${(evt.clientX - rect.left).toFixed(1)}px`);
        targetEl.style.setProperty('--portal-my', `${(evt.clientY - rect.top).toFixed(1)}px`);
        targetEl.classList.add('is-sheen-hover');
      } else {
        clearHoveredSurface();
      }
    };

    const onPortalPointerLeave = (): void => {
      pointerActive = false;
      spotlight.classList.remove('is-visible');
      clearHoveredSurface();
    };

    const syncPortalMotionState = (): void => {
      const nextEnabled = shouldEnableMotion();
      if (nextEnabled === enabled) return;
      enabled = nextEnabled;
      if (enabled) {
        appContainer.addEventListener('pointermove', onPortalPointerMove, { passive: true });
        appContainer.addEventListener('pointerleave', onPortalPointerLeave, { passive: true });
        window.addEventListener('blur', onPortalPointerLeave);
      } else {
        appContainer.removeEventListener('pointermove', onPortalPointerMove);
        appContainer.removeEventListener('pointerleave', onPortalPointerLeave);
        window.removeEventListener('blur', onPortalPointerLeave);
        stopMotion();
      }
    };

    let resizeTimer = 0;
    window.addEventListener('resize', () => {
      window.clearTimeout(resizeTimer);
      resizeTimer = window.setTimeout(syncPortalMotionState, 120);
    });
    document.addEventListener('visibilitychange', syncPortalMotionState);
    if (reducedMotionMQ && typeof reducedMotionMQ.addEventListener === 'function') {
      reducedMotionMQ.addEventListener('change', syncPortalMotionState);
    }
    if (finePointerMQ && typeof finePointerMQ.addEventListener === 'function') {
      finePointerMQ.addEventListener('change', syncPortalMotionState);
    }
    if (typeof MutationObserver === 'function') {
      const appVisObserver = new MutationObserver(syncPortalMotionState);
      appVisObserver.observe(appContainer, { attributes: true, attributeFilter: ['style', 'class'] });
    }

    syncPortalMotionState();
  })();

  document.querySelectorAll<HTMLElement>('.nav-tab').forEach((tab) => {
    tab.addEventListener('click', (evt) => {
      spawnNavTabRipple(tab, evt);
      if (tab.dataset.page) switchPage(tab.dataset.page);
    });
  });
  window.addEventListener('resize', () => updateNavTabIndicator(true));
  if (document.fonts?.ready) {
    void document.fonts.ready.then(() => updateNavTabIndicator(true));
  }

  // Employee form submit
  el<HTMLFormElement>('employeeForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const spinner = el<HTMLElement>('employeeFormSpinner');
    spinner.style.display = 'inline-block';

    const pictureDigits = el<HTMLInputElement>('empPicture').value;
    const pictureUrl =
      pictureDigits && pictureDigits.length === 6
        ? `https://th1srhrweb01.th.utacgroup.com/hrci/personpicture/${pictureDigits}.jpg`
        : '';

    const employeeData: EmployeeRecord = {
      en: el<HTMLInputElement>('empEN').value.toUpperCase(),
      name: el<HTMLInputElement>('empName').value.toUpperCase(),
      picture: pictureUrl,
      group: el<HTMLInputElement>('empGroup').value.toUpperCase(),
      position: el<HTMLInputElement>('empPosition').value.toUpperCase(),
      supervisor: el<HTMLInputElement>('empSupervisor').value.toUpperCase(),
      line: el<HTMLInputElement>('empLine').value.toUpperCase(),
      site: el<HTMLInputElement>('empSite').value.toUpperCase(),
      recertify: el<HTMLInputElement>('empRecertify').value.toUpperCase(),
      doh: el<HTMLInputElement>('empDohEmploy').value,
      expire: el<HTMLInputElement>('empExpire').value,
    };

    try {
      await saveEmployee(employeeData);
    } finally {
      spinner.style.display = 'none';
    }
  });

  // User form submit
  el<HTMLFormElement>('userForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const password = el<HTMLInputElement>('newPassword').value;
    const confirmPassword = el<HTMLInputElement>('confirmPassword').value;

    if (!editingUser || password.length > 0 || confirmPassword.length > 0) {
      if (password !== confirmPassword) {
        showNotification('Passwords do not match!', 'error');
        return;
      }
    }

    const spinner = el<HTMLElement>('userFormSpinner');
    spinner.style.display = 'inline-block';

    try {
      await saveUser({
        username: el<HTMLInputElement>('newUsername').value.trim(),
        password,
        fullName: el<HTMLInputElement>('fullName').value.trim(),
        profilePicture: getFinalUserProfilePictureValue(),
        role: el<HTMLSelectElement>('newRole').value,
      });
    } finally {
      spinner.style.display = 'none';
    }
  });

  // Main action buttons
  el<HTMLButtonElement>('addEmployeeBtn').addEventListener('click', openAddEmployeeModal);
  el<HTMLButtonElement>('addUserBtn').addEventListener('click', openAddUserModal);
  const userSearchInputEl = optEl<HTMLInputElement>('userSearchInput');
  userSearchInputEl?.addEventListener('input', () => {
    userSearchQuery = userSearchInputEl.value;
    updateUsersTable();
  });
  optEl<HTMLButtonElement>('userSearchClearBtn')?.addEventListener('click', () => {
    userSearchQuery = '';
    if (userSearchInputEl) {
      userSearchInputEl.value = '';
      userSearchInputEl.focus();
    }
    updateUsersTable();
  });
  document.querySelectorAll<HTMLButtonElement>('[data-user-role-filter]').forEach((btn) => {
    btn.addEventListener('click', () => {
      userRoleFilter = btn.getAttribute('data-user-role-filter') || 'all';
      updateUsersTable();
    });
  });
  const uploadLogoBtn = optEl<HTMLButtonElement>('uploadLogoBtn');
  if (uploadLogoBtn) uploadLogoBtn.addEventListener('click', openLogoModal);
  optEl<HTMLButtonElement>('menuPermissionsBtn')?.addEventListener('click', openMenuPermissionsModal);
  optEl<HTMLButtonElement>('menuPermCloseBtn')?.addEventListener('click', closeMenuPermissionsModal);
  optEl<HTMLButtonElement>('menuPermCancelBtn')?.addEventListener('click', closeMenuPermissionsModal);
  optEl<HTMLButtonElement>('menuPermResetBtn')?.addEventListener('click', resetMenuPermissionsDraft);
  optEl<HTMLButtonElement>('menuPermSaveBtn')?.addEventListener('click', () => void saveMenuPermissions());
  const menuPermModalEl = optEl<HTMLElement>('menuPermissionsModal');
  menuPermModalEl?.addEventListener('click', (e) => {
    if (e.target === menuPermModalEl) closeMenuPermissionsModal();
  });
  const logoFileInput = optEl<HTMLInputElement>('logoFileInput');
  if (logoFileInput) logoFileInput.addEventListener('change', handleLogoFileSelect);
  const saveLogoBtn = optEl<HTMLButtonElement>('saveLogoBtn');
  if (saveLogoBtn) saveLogoBtn.addEventListener('click', () => void saveUploadedLogo());
  const resetLogoBtn = optEl<HTMLButtonElement>('resetLogoBtn');
  if (resetLogoBtn) resetLogoBtn.addEventListener('click', () => void resetDefaultLogo());
  el<HTMLButtonElement>('updateDataBtn').addEventListener('click', () => void updateDataFromFirebase());
  el<HTMLButtonElement>('deleteLogsBtn').addEventListener('click', openDeleteLogsModal);

  el<HTMLInputElement>('empEN').addEventListener('input', function () {
    const val = this.value.trim();
    checkExistingEmployee(val);
    if (companyLookupTimer !== null) window.clearTimeout(companyLookupTimer);
    companyLookupSeq++;
    if (!editingEmployee && val.length >= 4) {
      companyLookupTimer = window.setTimeout(() => {
        void lookupCompanyEmployeeForAddForm(val);
      }, 400);
    }
  });

  el<HTMLSelectElement>('deleteLogsYear').addEventListener('change', updateDeleteLogsPreview);
  el<HTMLSelectElement>('deleteLogsMonth').addEventListener('change', updateDeleteLogsPreview);
  document.querySelectorAll<HTMLElement>('.delete-mode-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const m = btn.getAttribute('data-delete-mode') as DeleteLogsMode | null;
      setDeleteLogsMode(m || 'month');
    });
  });
  ['deleteLogsWeekDate', 'deleteLogsDayDate', 'deleteLogsDateFrom', 'deleteLogsDateTo'].forEach((id) => {
    const inputEl = optEl<HTMLInputElement>(id);
    if (inputEl) inputEl.addEventListener('change', updateDeleteLogsPreview);
  });

  el<HTMLInputElement>('empPicture').addEventListener('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '');
    const digits = this.value.trim();
    const preview = el<HTMLElement>('picturePreview');
    const previewImage = el<HTMLImageElement>('previewImage');
    const urlDisplay = el<HTMLElement>('pictureUrlDisplay');

    if (digits && digits.length === 6) {
      const fullUrl = `https://th1srhrweb01.th.utacgroup.com/hrci/personpicture/${digits}.jpg`;
      urlDisplay.textContent = `Full URL: ${fullUrl}`;
      previewImage.src = fullUrl;
      preview.style.display = 'block';
      previewImage.onerror = () => {
        preview.style.display = 'none';
        urlDisplay.textContent = `Full URL: ${fullUrl} (Image not found)`;
      };
    } else {
      preview.style.display = 'none';
      urlDisplay.textContent = digits ? `Enter 6 digits (current: ${digits.length}/6)` : '';
    }
  });

  // Auto-search filter bindings
  const setupAutoSearch = (elementId: string, updateFn: () => void) => {
    const element = optEl<HTMLElement>(elementId);
    if (!element) return;
    const handleFilterChange = () => {
      if (updateFn === updateEmployeesTable) employeesPage = 1;
      if (updateFn === updateExpireTable) expirePage = 1;
      if (updateFn === updateLogsTable) logsPage = 1;
      updateFn();
    };
    element.addEventListener('input', handleFilterChange);
    element.addEventListener('change', handleFilterChange);
    element.addEventListener('keyup', handleFilterChange);
    if (element.tagName === 'SELECT') {
      element.addEventListener('click', () => window.setTimeout(handleFilterChange, 50));
      element.addEventListener('mouseup', () => window.setTimeout(handleFilterChange, 50));
    }
    if ((element as HTMLInputElement).type === 'checkbox') {
      element.addEventListener('click', handleFilterChange);
    }
  };

  [
    'searchInput',
    'statusFilter',
    'supervisorFilter',
    'expireYearFilter',
    'expireMonthFilter',
    'lineFilter',
    'siteFilter',
    'recertifyFilter',
    'positionFilter',
    'showDeleted',
    'showHidden',
  ].forEach((id) => setupAutoSearch(id, updateEmployeesTable));

  const showDeletedCb = optEl<HTMLInputElement>('showDeleted');
  const showHiddenCb = optEl<HTMLInputElement>('showHidden');
  if (showDeletedCb && showHiddenCb) {
    showDeletedCb.addEventListener('change', () => {
      if (showDeletedCb.checked) showHiddenCb.checked = false;
    });
    showHiddenCb.addEventListener('change', () => {
      if (showHiddenCb.checked) showDeletedCb.checked = false;
    });
  }

  [
    'expireSearchInput',
    'expireRangeFilter',
    'expireSupervisorFilter',
    'expireExpireYearFilter',
    'expireExpireMonthFilter',
    'expireLineFilter',
    'expireSiteFilter',
    'expireRecertifyFilter',
    'expirePositionFilter',
  ].forEach((id) => setupAutoSearch(id, updateExpireTable));
  initMultiDropdowns();

  ['logTypeFilter', 'logUserFilter', 'logYearFilter', 'logMonthFilter', 'logDayFilter', 'logDateFrom', 'logDateTo'].forEach((id) =>
    setupAutoSearch(id, updateLogsTable),
  );
  const logUserSearchInput = optEl<HTMLInputElement>('logUserSearch');
  if (logUserSearchInput) {
    let logUserSearchTimer: number | null = null;
    logUserSearchInput.addEventListener('input', () => {
      if (logUserSearchTimer) window.clearTimeout(logUserSearchTimer);
      logUserSearchTimer = window.setTimeout(() => {
        logsPage = 1;
        updateLogsTable();
      }, 120);
    });
  }

  [
    'dashSupervisorFilter',
    'dashExpireYearFilter',
    'dashExpireMonthFilter',
    'dashLineFilter',
    'dashSiteFilter',
    'dashRecertifyFilter',
    'dashPositionFilter',
  ].forEach((id) => setupAutoSearch(id, updateDashboard));

  el<HTMLInputElement>('confirmPassword').addEventListener('input', function () {
    const password = el<HTMLInputElement>('newPassword').value;
    const matchDiv = el<HTMLElement>('passwordMatch');
    if (this.value) {
      matchDiv.style.display = 'block';
      if (password === this.value) {
        matchDiv.textContent = '✅ Passwords match';
        matchDiv.style.color = '#059669';
      } else {
        matchDiv.textContent = '❌ Passwords do not match';
        matchDiv.style.color = '#dc2626';
      }
    } else {
      matchDiv.style.display = 'none';
    }
  });

  el<HTMLInputElement>('profilePicture').addEventListener('input', function () {
    const url = this.value.trim();
    const safeUrl = sanitizeImageUrl(url, '');
    if (safeUrl) {
      const dropHint = optEl<HTMLElement>('profileDropHint');
      if (dropHint) dropHint.textContent = 'ลากไฟล์มาวางได้ · รองรับ PNG, JPG, GIF, WebP';
      loadUserProfileIntoEditor(safeUrl, /^data:image\//i.test(safeUrl) ? 'upload' : 'url');
    } else {
      resetUserProfileEditor(false);
    }
  });

  const profileUploadBtn = optEl<HTMLButtonElement>('profileUploadBtn');
  const profileFileInput = optEl<HTMLInputElement>('profilePictureFile');
  const profileDropzone = optEl<HTMLElement>('profileDropzone');
  if (profileUploadBtn && profileFileInput) {
    profileUploadBtn.addEventListener('click', () => profileFileInput.click());
    profileFileInput.addEventListener('change', () => {
      const file = profileFileInput.files?.[0];
      if (file) handleUserProfileFile(file);
    });
  }
  if (profileDropzone) {
    ['dragenter', 'dragover'].forEach((evt) => {
      profileDropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        e.stopPropagation();
        profileDropzone.classList.add('is-dragover');
      });
    });
    ['dragleave', 'drop'].forEach((evt) => {
      profileDropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        e.stopPropagation();
        profileDropzone.classList.remove('is-dragover');
      });
    });
    profileDropzone.addEventListener('drop', (e) => {
      const dragEvt = e as DragEvent;
      const file = dragEvt.dataTransfer?.files?.[0];
      if (file) handleUserProfileFile(file);
    });
  }
  const setProfileZoom = (nextZoom: number) => {
    if (userPicEditor.mode !== 'canvas' || !userPicEditor.img) return;
    userPicEditor.zoom = Math.max(0.5, Math.min(3, nextZoom));
    userPicEditor.dirty = true;
    renderUserProfileCanvas(false);
  };
  const profileZoomRange = optEl<HTMLInputElement>('profileZoomRange');
  profileZoomRange?.addEventListener('input', () => {
    const v = parseInt(profileZoomRange.value, 10);
    if (!Number.isNaN(v)) setProfileZoom(v / 100);
  });
  optEl<HTMLButtonElement>('profileZoomOutBtn')?.addEventListener('click', () => setProfileZoom(userPicEditor.zoom - 0.1));
  optEl<HTMLButtonElement>('profileZoomInBtn')?.addEventListener('click', () => setProfileZoom(userPicEditor.zoom + 0.1));
  const profileOutputSize = optEl<HTMLSelectElement>('profileOutputSize');
  profileOutputSize?.addEventListener('change', () => {
    userPicEditor.outputSize = parseInt(profileOutputSize.value, 10) || 256;
    userPicEditor.dirty = true;
    updateUserProfileMetaLabel(true);
  });
  optEl<HTMLButtonElement>('profileRotateBtn')?.addEventListener('click', () => {
    if (userPicEditor.mode !== 'canvas' || !userPicEditor.img) return;
    userPicEditor.rotation = (userPicEditor.rotation + 90) % 360;
    userPicEditor.dirty = true;
    renderUserProfileCanvas(true);
  });
  optEl<HTMLButtonElement>('profileResetBtn')?.addEventListener('click', () => {
    if (userPicEditor.mode !== 'canvas' || !userPicEditor.img) return;
    userPicEditor.zoom = 1;
    userPicEditor.offsetX = 0;
    userPicEditor.offsetY = 0;
    userPicEditor.rotation = 0;
    userPicEditor.dirty = true;
    renderUserProfileCanvas(true);
  });
  optEl<HTMLButtonElement>('profileRemoveBtn')?.addEventListener('click', () => {
    resetUserProfileEditor(true);
  });
  const profileCropCanvas = optEl<HTMLCanvasElement>('profileCropCanvas');
  if (profileCropCanvas) {
    profileCropCanvas.addEventListener('pointerdown', (e) => {
      if (userPicEditor.mode !== 'canvas' || !userPicEditor.img) return;
      userPicEditor.dragging = true;
      userPicEditor.dragStartX = e.clientX;
      userPicEditor.dragStartY = e.clientY;
      userPicEditor.dragOriginX = userPicEditor.offsetX;
      userPicEditor.dragOriginY = userPicEditor.offsetY;
      profileCropCanvas.classList.add('is-dragging');
      try { profileCropCanvas.setPointerCapture(e.pointerId); } catch {}
    });
    profileCropCanvas.addEventListener('pointermove', (e) => {
      if (!userPicEditor.dragging || userPicEditor.mode !== 'canvas') return;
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
      profileCropCanvas.classList.remove('is-dragging');
      updateUserProfileMetaLabel(true);
    };
    profileCropCanvas.addEventListener('pointerup', stopProfileDrag);
    profileCropCanvas.addEventListener('pointercancel', stopProfileDrag);
    profileCropCanvas.addEventListener('dblclick', () => {
      if (userPicEditor.mode !== 'canvas' || !userPicEditor.img) return;
      userPicEditor.zoom = 1;
      userPicEditor.offsetX = 0;
      userPicEditor.offsetY = 0;
      userPicEditor.dirty = true;
      renderUserProfileCanvas(true);
    });
    profileCropCanvas.addEventListener('wheel', (e) => {
      if (userPicEditor.mode !== 'canvas' || !userPicEditor.img) return;
      e.preventDefault();
      const delta = e.deltaY < 0 ? 0.08 : -0.08;
      setProfileZoom(userPicEditor.zoom + delta);
    }, { passive: false });
  }

  const newUsernameInput = optEl<HTMLInputElement>('newUsername');
  if (newUsernameInput) {
    newUsernameInput.addEventListener('input', function () {
      if (editingUser) return;
      const val = this.value.trim();
      if (userLookupTimer) window.clearTimeout(userLookupTimer);
      userLookupSeq++;
      const statusEl = optEl<HTMLElement>('userEnLookupStatus');
      if (val.length < 4) {
        if (statusEl) {
          statusEl.style.display = 'none';
          statusEl.innerHTML = '';
        }
        return;
      }
      userLookupTimer = window.setTimeout(() => {
        void lookupCompanyEmployeeForUserForm(val);
      }, 350);
    });
  }

  document.querySelectorAll<HTMLElement>('.modal').forEach((modal) => {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) modal.classList.remove('active');
    });
  });

  el<HTMLElement>('photoModal').addEventListener('click', closePhotoModal);
}

// ================= Company Employees Directory =================
interface CompanyCertRecord {
  certify?: string;
  expireDate?: string;
  daysLeft?: number | null;
  status?: string;
  site?: string;
  line?: string;
}

interface CompanyEmployeeRecord {
  en: string;
  name: string;
  thaiName?: string;
  group?: string;
  position?: string;
  supervisor?: string;
  doh?: string;
  dept?: string;
  workingYears?: number | null;
  workingText?: string;
  workingDetail?: string;
  ageYears?: number | null;
  ageText?: string;
  ageDetail?: string;
  picture?: string;
  inRecertify?: boolean;
  certify?: string;
  expireDate?: string;
  daysLeft?: number | null;
  certStatus?: string;
  certCount?: number;
  certRecords?: CompanyCertRecord[];
  subordinateCount?: number;
  subordinateCertCount?: number;
  subordinateSupLabels?: string[];
}

let companyLoaded = false;
let companyLoading = false;
let companyPage = 1;
let companyTotalPages = 1;
let companyTotalRows = 0;
let companyRows: CompanyEmployeeRecord[] = [];
let companyDepartments: string[] = [];
let companyPositions: string[] = [];
let companyCertifyTypes: string[] = [];
let companySelectedSups: string[] = [];
let companySelectedDepts: string[] = [];
let companySelectedPositions: string[] = [];
let companySelectedCertifies: string[] = [];
let companySupervisors: string[] = [];
let companySortKey: keyof CompanyEmployeeRecord | '' = '';
let companySortDir: 'asc' | 'desc' = 'asc';
let companySearchTimer: number | null = null;
let companyMultiFetchTimer: number | null = null;
let companyActiveEmp: CompanyEmployeeRecord | null = null;
let companyFetchSeq = 0;
let lastCompanyLookupData: CompanyEmployeeRecord | null = null;
let companyLookupTimer: number | null = null;
let companyLookupSeq = 0;

interface LinkedCompanyProfile {
  en: string;
  name: string;
  group: string;
  position: string;
  supervisor: string;
}

const companyPositionMap: Record<string, string> = {};
const companyProfileMap: Record<string, LinkedCompanyProfile> = {};
let companyPositionSyncing = false;
let companyPositionSyncedAt = 0;
let companyPositionSyncSig = '';

function ceGetLinkedProfile(emp?: Partial<EmployeeRecord> | null): LinkedCompanyProfile | null {
  if (!emp) return null;
  const enKey = String(emp.en || emp.EN || '').trim().toUpperCase();
  if (!enKey) return null;
  return companyProfileMap[enKey] || null;
}

function ceBuildLinkedTitle(savedVal: string, liveVal: string): string {
  const s = String(savedVal || '').trim();
  const l = String(liveVal || '').trim();
  if (s && s !== l) {
    return `ลิ้งจาก Company Employees (เดิม: ${s})`;
  }
  return 'ลิ้งจาก Company Employees';
}

function ceGetLinkedEn(emp?: Partial<EmployeeRecord> | null): string {
  if (!emp) return '';
  const prof = ceGetLinkedProfile(emp);
  if (prof && prof.en) return prof.en;
  return String(emp.en || emp.EN || '').trim();
}

function ceGetLinkedEnTitle(emp?: Partial<EmployeeRecord> | null): string {
  const prof = ceGetLinkedProfile(emp);
  if (!prof || !prof.en) return '';
  return ceBuildLinkedTitle(emp?.en || emp?.EN || '', prof.en);
}

function ceGetLinkedName(emp?: Partial<EmployeeRecord> | null): string {
  if (!emp) return '';
  const prof = ceGetLinkedProfile(emp);
  if (prof && prof.name) return prof.name;
  return String(emp.name || '');
}

function ceGetLinkedNameTitle(emp?: Partial<EmployeeRecord> | null): string {
  const prof = ceGetLinkedProfile(emp);
  if (!prof || !prof.name) return '';
  return ceBuildLinkedTitle(emp?.name || '', prof.name);
}

function ceGetLinkedGroup(emp?: Partial<EmployeeRecord> | null): string {
  if (!emp) return '';
  const prof = ceGetLinkedProfile(emp);
  if (prof && prof.group) return prof.group;
  return String(emp.group || '');
}

function ceGetLinkedGroupTitle(emp?: Partial<EmployeeRecord> | null): string {
  const prof = ceGetLinkedProfile(emp);
  if (!prof || !prof.group) return '';
  return ceBuildLinkedTitle(emp?.group || '', prof.group);
}

function ceGetLinkedPosition(emp?: Partial<EmployeeRecord> | null): string {
  if (!emp) return '';
  const prof = ceGetLinkedProfile(emp);
  if (prof && prof.position) return prof.position;
  const enKey = String(emp.en || emp.EN || '').trim().toUpperCase();
  if (enKey && companyPositionMap[enKey]) {
    return companyPositionMap[enKey];
  }
  return String(emp.position || '');
}

function ceGetLinkedPositionTitle(emp?: Partial<EmployeeRecord> | null): string {
  if (!emp) return '';
  const enKey = String(emp.en || emp.EN || '').trim().toUpperCase();
  const prof = ceGetLinkedProfile(emp);
  const livePos =
    prof && prof.position ? prof.position : enKey && companyPositionMap[enKey] ? companyPositionMap[enKey] : '';
  if (!livePos) return '';
  return ceBuildLinkedTitle(emp.position || '', livePos);
}

function ceGetLinkedSupervisor(emp?: Partial<EmployeeRecord> | null): string {
  if (!emp) return '';
  const prof = ceGetLinkedProfile(emp);
  if (prof && prof.supervisor) return prof.supervisor;
  return String(emp.supervisor || '');
}

function ceGetLinkedSupervisorTitle(emp?: Partial<EmployeeRecord> | null): string {
  const prof = ceGetLinkedProfile(emp);
  if (!prof || !prof.supervisor) return '';
  return ceBuildLinkedTitle(emp?.supervisor || '', prof.supervisor);
}

function ceUpsertLinkedProfile(rawKey: string | undefined, rawProf: Partial<LinkedCompanyProfile> | null | undefined): boolean {
  if (!rawProf || typeof rawProf !== 'object') return false;
  const enRaw = String(rawProf.en || rawKey || '').trim();
  const enKey = String(rawKey || enRaw).trim().toUpperCase();
  if (!enKey) return false;
  const nextProf: LinkedCompanyProfile = {
    en: enRaw || enKey,
    name: String(rawProf.name || '').trim(),
    group: String(rawProf.group || '').trim(),
    position: String(rawProf.position || '').trim(),
    supervisor: String(rawProf.supervisor || '').trim(),
  };
  const prev = companyProfileMap[enKey];
  let changed = false;
  if (
    !prev ||
    prev.en !== nextProf.en ||
    prev.name !== nextProf.name ||
    prev.group !== nextProf.group ||
    prev.position !== nextProf.position ||
    prev.supervisor !== nextProf.supervisor
  ) {
    companyProfileMap[enKey] = nextProf;
    changed = true;
  }
  if (nextProf.position && companyPositionMap[enKey] !== nextProf.position) {
    companyPositionMap[enKey] = nextProf.position;
    changed = true;
  }
  return changed;
}

function ceMergeCompanyRowsIntoPosMap(rows: CompanyEmployeeRecord[]): boolean {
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

async function syncCompanyPositions(force: boolean): Promise<void> {
  if (!authToken || companyPositionSyncing) return;
  const enSet: Record<string, boolean> = {};
  const enList: string[] = [];
  Object.values(employees).forEach((emp) => {
    if (!emp) return;
    const enVal = String(emp.en || emp.EN || '').trim();
    const enKey = enVal.toUpperCase();
    if (enKey && !enSet[enKey]) {
      enSet[enKey] = true;
      enList.push(enVal);
    }
  });
  if (enList.length === 0) return;
  const sig = enList.slice().sort().join(',');
  const now = Date.now();
  if (
    !force &&
    sig === companyPositionSyncSig &&
    companyPositionSyncedAt > 0 &&
    now - companyPositionSyncedAt < 300000
  ) {
    return;
  }
  companyPositionSyncing = true;
  try {
    const headers = new Headers();
    headers.set('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
    if (authToken) {
      headers.set('X-Auth-Token', authToken);
      headers.set('Authorization', `Bearer ${authToken}`);
    }
    const body = `ens=${encodeURIComponent(enList.join(','))}`;
    const res = await fetch('/api/company-employees/positions', { method: 'POST', headers, body });
    if (!res.ok) return;
    const data = (await res.json()) as {
      positions?: Record<string, string>;
      profiles?: Record<string, Partial<LinkedCompanyProfile>>;
    };
    if (!data || typeof data !== 'object') return;
    let changed = false;
    if (data.profiles && typeof data.profiles === 'object') {
      Object.keys(data.profiles).forEach((rawKey) => {
        if (ceUpsertLinkedProfile(rawKey, data.profiles?.[rawKey])) {
          changed = true;
        }
      });
    }
    if (data.positions && typeof data.positions === 'object') {
      Object.keys(data.positions).forEach((rawKey) => {
        const ek = String(rawKey || '').trim().toUpperCase();
        const pv = String(data.positions?.[rawKey] || '').trim();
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
  } catch {
    // Silently keep saved values when company DB is unavailable
  } finally {
    companyPositionSyncing = false;
  }
}

function ceInferSiteAndLineBySupervisor(supervisorName?: string): { site: string; line: string } {
  const supNorm = String(supervisorName || '').trim().toLowerCase();
  if (!supNorm) return { site: '', line: '' };
  const siteCounts: Record<string, number> = {};
  const lineCounts: Record<string, number> = {};
  Object.values(employees).forEach((emp) => {
    if (!emp || emp.deleted || emp.hidden) return;
    if (String(emp.supervisor || '').trim().toLowerCase() !== supNorm) return;
    const s = String(emp.site || '').trim();
    const l = String(emp.line || emp.Line || '').trim();
    if (s) siteCounts[s] = (siteCounts[s] || 0) + 1;
    if (l) lineCounts[l] = (lineCounts[l] || 0) + 1;
  });
  const pickTop = (counts: Record<string, number>): string => {
    let best = '';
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

function applyCompanyEmployeeToAddForm(emp: CompanyEmployeeRecord, forceOverwrite: boolean): void {
  const filled: string[] = [];
  const nameVal = String(emp.name || emp.thaiName || '').trim();
  if (nameVal) {
    el<HTMLInputElement>('empName').value = nameVal;
    filled.push('Name');
  }
  const enStr = String(emp.en || '').trim();
  if (/^\d{6}$/.test(enStr)) {
    el<HTMLInputElement>('empPicture').value = enStr;
    el<HTMLInputElement>('empPicture').dispatchEvent(new Event('input'));
    filled.push('Picture');
  }
  const groupVal = String(emp.group || emp.dept || '').trim();
  if (groupVal) {
    el<HTMLInputElement>('empGroup').value = groupVal;
    filled.push('Group');
  }
  const posVal = String(emp.position || '').trim();
  if (posVal) {
    el<HTMLInputElement>('empPosition').value = posVal;
    filled.push('Position');
  }
  const supVal = String(emp.supervisor || '').trim();
  if (supVal) {
    el<HTMLInputElement>('empSupervisor').value = supVal;
    filled.push('Supervisor');
  }
  const dohVal = String(emp.doh || '').trim();
  if (/^\d{4}-\d{2}-\d{2}$/.test(dohVal)) {
    el<HTMLInputElement>('empDohEmploy').value = dohVal;
    filled.push('DOH');
  }
  const inferred = ceInferSiteAndLineBySupervisor(supVal);
  if (inferred.site && (forceOverwrite || !el<HTMLInputElement>('empSite').value.trim())) {
    el<HTMLInputElement>('empSite').value = inferred.site;
    filled.push('Site');
  }
  if (inferred.line && (forceOverwrite || !el<HTMLInputElement>('empLine').value.trim())) {
    el<HTMLInputElement>('empLine').value = inferred.line;
    filled.push('Line');
  }
  const notification = el<HTMLElement>('enNotification');
  const notificationContent = el<HTMLElement>('enNotificationContent');
  const companyBtn = optEl<HTMLElement>('companyAutoFillBtn');
  if (companyBtn) companyBtn.style.display = 'none';
  notification.style.display = 'block';
  notification.style.background = '#eef2ff';
  notification.style.color = '#312e81';
  notification.style.border = '1px solid #a5b4fc';
  const thaiLine = emp.thaiName ? ` (${escapeHtml(emp.thaiName)})` : '';
  const deptLine = emp.dept ? ` | Dept: ${escapeHtml(emp.dept)}` : '';
  const filledSummary = filled.length > 0 ? filled.join(', ') : '-';
  notificationContent.innerHTML =
    `<strong>🏢 ดึงข้อมูลจาก Company Employees อัตโนมัติแล้ว</strong><br>` +
    `${escapeHtml(emp.name || '')}${thaiLine}${deptLine}<br>` +
    `<small>Auto-filled: ${escapeHtml(filledSummary)} • กรุณาตรวจสอบ Line / Site / Recertification Type / Expire Date</small>`;
  showNotification(`ดึงข้อมูล ${enStr} จาก Company Employees เรียบร้อยแล้ว`, 'success');
}

function autoFillFromCompanyData(): void {
  if (!lastCompanyLookupData) return;
  applyCompanyEmployeeToAddForm(lastCompanyLookupData, true);
}

async function lookupCompanyEmployeeForAddForm(en: string): Promise<void> {
  const cleanEn = String(en || '').trim();
  if (!cleanEn || editingEmployee) return;
  const seq = ++companyLookupSeq;
  try {
    const headers = new Headers();
    if (authToken) {
      headers.set('Authorization', `Bearer ${authToken}`);
    }
    const res = await fetch(`/api/company-employees/lookup?en=${encodeURIComponent(cleanEn)}`, {
      method: 'GET',
      headers,
    });
    if (seq !== companyLookupSeq || editingEmployee) return;
    if (!res.ok) return;
    const data = (await res.json()) as { found?: boolean; employee?: CompanyEmployeeRecord | null };
    if (!data.found || !data.employee) return;
    const currentVal = optEl<HTMLInputElement>('empEN')?.value.trim() || '';
    if (currentVal.toUpperCase() !== cleanEn.toUpperCase()) return;
    lastCompanyLookupData = data.employee;
    const companyBtn = optEl<HTMLElement>('companyAutoFillBtn');
    if (existingEmployeeData) {
      if (companyBtn) companyBtn.style.display = 'block';
    } else {
      applyCompanyEmployeeToAddForm(data.employee, false);
    }
  } catch {
    // Silent fallback so Add Employee keeps working even if intranet DB is unreachable
  }
}

async function lookupCompanyEmployeeForUserForm(en: string): Promise<void> {
  const cleanEn = String(en || '').trim();
  const statusEl = optEl<HTMLElement>('userEnLookupStatus');
  if (!cleanEn || editingUser) return;
  const seq = ++userLookupSeq;
  try {
    const headers = new Headers();
    if (authToken) {
      headers.set('Authorization', `Bearer ${authToken}`);
    }
    const res = await fetch(`/api/company-employees/lookup?en=${encodeURIComponent(cleanEn)}`, {
      method: 'GET',
      headers,
    });
    if (seq !== userLookupSeq || editingUser) return;
    const currentVal = optEl<HTMLInputElement>('newUsername')?.value.trim() || '';
    if (currentVal.toUpperCase() !== cleanEn.toUpperCase()) return;
    if (!res.ok) {
      if (statusEl) statusEl.style.display = 'none';
      return;
    }
    const data = (await res.json()) as { found?: boolean; employee?: CompanyEmployeeRecord | null };
    if (!data.found || !data.employee) {
      if (statusEl) {
        if (/^\d{4,}$/.test(cleanEn)) {
          statusEl.style.display = 'block';
          statusEl.style.background = '#f8fafc';
          statusEl.style.color = '#64748b';
          statusEl.style.border = '1px solid #cbd5e1';
          statusEl.innerHTML = 'ℹ️ ไม่พบ EN นี้ใน Company Employees (สามารถกรอกชื่อและรูปเองได้)';
        } else {
          statusEl.style.display = 'none';
          statusEl.innerHTML = '';
        }
      }
      return;
    }
    const emp = data.employee;
    const nameVal = String(emp.name || emp.thaiName || '').trim();
    const fullNameInput = optEl<HTMLInputElement>('fullName');
    if (fullNameInput && nameVal) {
      fullNameInput.value = nameVal;
    }
    const enClean = String(emp.en || cleanEn).trim();
    const picUrl = String(
      emp.picture || (/^\d{6}$/.test(enClean) ? `https://th1srhrweb01.th.utacgroup.com/hrci/personpicture/${enClean}.jpg` : ''),
    ).trim();
    const picInput = optEl<HTMLInputElement>('profilePicture');
    if (picInput && picUrl) {
      picInput.value = picUrl;
      picInput.dispatchEvent(new Event('input'));
    }
    if (statusEl) {
      const dupUser = Object.keys(users || {}).some((u) => u.toUpperCase() === enClean.toUpperCase());
      const metaParts: string[] = [];
      if (emp.position) metaParts.push(escapeHtml(emp.position));
      if (emp.dept) metaParts.push(escapeHtml(emp.dept));
      else if (emp.group) metaParts.push(escapeHtml(emp.group));
      const thaiText = emp.thaiName ? ` (${escapeHtml(emp.thaiName)})` : '';
      statusEl.style.display = 'block';
      statusEl.style.background = dupUser ? '#fffbeb' : '#eef2ff';
      statusEl.style.color = dupUser ? '#92400e' : '#312e81';
      statusEl.style.border = dupUser ? '1px solid #fcd34d' : '1px solid #a5b4fc';
      statusEl.innerHTML =
        `<strong>🏢 ดึงข้อมูลจาก Company Employees แล้ว</strong>` +
        `<div style="margin-top:0.15rem;">${escapeHtml(nameVal)}${thaiText}</div>` +
        (metaParts.length > 0 ? `<div style="font-size:0.71rem;opacity:0.86;">${metaParts.join(' • ')}</div>` : '') +
        (dupUser ? `<div style="margin-top:0.2rem;color:#b45309;font-weight:700;">⚠️ มี Username "${escapeHtml(enClean)}" ในระบบผู้ใช้อยู่แล้ว</div>` : '');
    }
    showNotification(`ดึงข้อมูลผู้ใช้ ${enClean} จาก Company Employees เรียบร้อยแล้ว`, 'success');
  } catch {
    if (statusEl) statusEl.style.display = 'none';
  }
}

function ceGetInitials(name?: string, en?: string): string {
  const clean = String(name || '').trim();
  if (clean) {
    const parts = clean.split(/\s+/).filter(Boolean);
    if (parts.length >= 2) return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
    return parts[0].slice(0, 2).toUpperCase();
  }
  return String(en || '?').slice(-2) || '?';
}

function ceTenureClass(years?: number | null): string {
  if (years === null || years === undefined || Number.isNaN(Number(years))) return 't-na';
  const y = Number(years);
  if (y < 2) return 't-new';
  if (y < 5) return 't-mid';
  if (y < 10) return 't-senior';
  return 't-vet';
}

function ceFormatNumber(val: number | string): string {
  const n = Number(val);
  if (!Number.isFinite(n)) return String(val || '0');
  return n.toLocaleString('en-US');
}

function ceBuildQuery(page: number): string {
  const searchEl = optEl<HTMLInputElement>('companySearchInput');
  const onlyRecertEl = optEl<HTMLInputElement>('companyOnlyRecertify');
  const params = new URLSearchParams();
  params.set('page', String(page));
  const txten = searchEl ? searchEl.value.trim() : '';
  if (txten) params.set('txten', txten);
  companySelectedSups.forEach((s) => {
    const sv = String(s || '').trim();
    if (sv) params.append('sup_code[]', sv);
  });
  companySelectedDepts.forEach((d) => {
    const dv = String(d || '').trim();
    if (dv) params.append('Dept[]', dv);
  });
  companySelectedPositions.forEach((p) => {
    const pv = String(p || '').trim();
    if (pv) params.append('position[]', pv);
  });
  companySelectedCertifies.forEach((c) => {
    const cv = String(c || '').trim();
    if (cv) params.append('certify[]', cv);
  });
  if (onlyRecertEl?.checked) params.set('only_recertify', '1');
  return params.toString();
}

function ceSyncRecertToggleVisual(): void {
  const cb = optEl<HTMLInputElement>('companyOnlyRecertify');
  const lbl = optEl<HTMLElement>('companyOnlyRecertLabel');
  if (cb && lbl) lbl.classList.toggle('active', cb.checked);
}

interface ResolvedCertInfo {
  inRecertify: boolean;
  certify: string;
  expireDate: string;
  daysLeft: number | null;
  status: string;
  certCount: number;
  certRecords: CompanyCertRecord[];
}

function ceResolveCertInfo(emp: CompanyEmployeeRecord): ResolvedCertInfo {
  const enKey = String(emp?.en || '').trim().toUpperCase();
  const records: CompanyCertRecord[] = [];
  if (enKey) {
    Object.values(employees).forEach((rec) => {
      if (!rec || rec.deleted || rec.hidden) return;
      const rEn = String(rec.en || rec.EN || '').trim().toUpperCase();
      if (rEn !== enKey) return;
      const exp = String(rec.expire || '').trim();
      const dlRaw = exp ? calculateDaysLeft(exp) : NaN;
      const dl = Number.isNaN(dlRaw) ? null : dlRaw;
      records.push({
        certify: String(rec.recertify || '').trim(),
        expireDate: exp,
        daysLeft: dl,
        status: dl !== null ? getStatus(dl) : '',
        site: String(rec.site || '').trim(),
        line: String(rec.line || rec.Line || '').trim(),
      });
    });
  }
  if (records.length === 0 && Array.isArray(emp.certRecords) && emp.certRecords.length > 0) {
    emp.certRecords.forEach((rec) => {
      if (!rec) return;
      const exp = String(rec.expireDate || '').trim();
      let dl =
        rec.daysLeft !== null && rec.daysLeft !== undefined && !Number.isNaN(Number(rec.daysLeft))
          ? Number(rec.daysLeft)
          : null;
      if (exp) {
        const dlCalc = calculateDaysLeft(exp);
        if (!Number.isNaN(dlCalc)) dl = dlCalc;
      }
      records.push({
        certify: String(rec.certify || '').trim(),
        expireDate: exp,
        daysLeft: dl,
        status: dl !== null ? getStatus(dl) : String(rec.status || ''),
        site: String(rec.site || '').trim(),
        line: String(rec.line || '').trim(),
      });
    });
  } else if (records.length === 0 && (emp.inRecertify || emp.certify || emp.expireDate)) {
    const exp = String(emp.expireDate || '').trim();
    let dl =
      emp.daysLeft !== null && emp.daysLeft !== undefined && !Number.isNaN(Number(emp.daysLeft))
        ? Number(emp.daysLeft)
        : null;
    if (exp) {
      const dlCalc = calculateDaysLeft(exp);
      if (!Number.isNaN(dlCalc)) dl = dlCalc;
    }
    records.push({
      certify: String(emp.certify || '').trim(),
      expireDate: exp,
      daysLeft: dl,
      status: dl !== null ? getStatus(dl) : String(emp.certStatus || ''),
      site: '',
      line: '',
    });
  }
  if (records.length > 1) {
    const prioritizeSet: Record<string, boolean> = {};
    let hasPrioritize = false;
    companySelectedCertifies.forEach((c) => {
      const norm = String(c || '').trim().toUpperCase();
      if (norm && norm !== '__NONE__') {
        prioritizeSet[norm] = true;
        hasPrioritize = true;
      }
    });
    records.sort((a, b) => {
      if (hasPrioritize) {
        const am = prioritizeSet[String(a.certify || '').trim().toUpperCase()] ? 0 : 1;
        const bm = prioritizeSet[String(b.certify || '').trim().toUpperCase()] ? 0 : 1;
        if (am !== bm) return am - bm;
      }
      const da = a.daysLeft === null || a.daysLeft === undefined ? 999999 : Number(a.daysLeft);
      const db = b.daysLeft === null || b.daysLeft === undefined ? 999999 : Number(b.daysLeft);
      return da - db;
    });
  }
  const primary = records.length > 0 ? records[0] : null;
  return {
    inRecertify: records.length > 0 || Boolean(emp.inRecertify),
    certify: primary ? String(primary.certify || '') : '',
    expireDate: primary ? String(primary.expireDate || '') : '',
    daysLeft: primary && primary.daysLeft !== undefined ? primary.daysLeft : null,
    status: primary ? String(primary.status || '') : '',
    certCount: records.length,
    certRecords: records,
  };
}

function ceBuildDaysLeftPillHtml(
  daysLeft: number | null | undefined,
  status?: string,
  certifyName?: string
): string {
  if (daysLeft === null || daysLeft === undefined || Number.isNaN(Number(daysLeft))) {
    return '<span class="company-days-pill d-na">-</span>';
  }
  const d = Number(daysLeft);
  const certLabel = String(certifyName || '').trim();
  const certTagHtml = certLabel
    ? `<span class="ce-days-cert-tag ${escapeHtml(getRecertifyClass(certLabel))}">${escapeHtml(certLabel)}</span>`
    : '';
  if (d < 0) {
    return `<span class="company-days-pill d-expired" title="${escapeHtml((certLabel ? `${certLabel}: ` : '') + (status || 'Expired'))}"><span class="company-days-dot"></span>${certTagHtml}<span>Expired (${d}d)</span></span>`;
  }
  if (d <= 30) {
    return `<span class="company-days-pill d-warn" title="${escapeHtml((certLabel ? `${certLabel}: ` : '') + (status || 'Expiring Soon'))}"><span class="company-days-dot"></span>${certTagHtml}<span>${d}d left</span></span>`;
  }
  return `<span class="company-days-pill d-active" title="${escapeHtml((certLabel ? `${certLabel}: ` : '') + (status || 'Active'))}"><span class="company-days-dot"></span>${certTagHtml}<span>${d}d</span></span>`;
}

function ceSyncClearButtons(): void {
  const sIn = optEl<HTMLInputElement>('companySearchInput');
  const sBtn = optEl<HTMLElement>('companySearchClear');
  if (sIn && sBtn) sBtn.classList.toggle('visible', sIn.value.trim().length > 0);
}

function ceSetNotice(visible: boolean, title: string, body: string): void {
  const box = optEl<HTMLElement>('companyNotice');
  if (!box) return;
  if (!visible) {
    box.classList.remove('visible');
    return;
  }
  const tEl = optEl<HTMLElement>('companyNoticeTitle');
  const bEl = optEl<HTMLElement>('companyNoticeBody');
  if (tEl && title) tEl.textContent = title;
  if (bEl) bEl.textContent = body || '';
  box.classList.add('visible');
}

function ceRenderSkeleton(): void {
  const tbody = optEl<HTMLElement>('companyEmployeesBody');
  if (!tbody) return;
  let html = '';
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

function ceScheduleMultiFetch(immediate: boolean): void {
  if (companyMultiFetchTimer !== null) {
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

function ceCloseMultiDropdowns(exceptId?: string): void {
  ['companySupMulti', 'companyDeptMulti', 'companyPositionMulti', 'companyCertifyMulti'].forEach((id) => {
    if (exceptId && id === exceptId) return;
    const wrap = optEl<HTMLElement>(id);
    if (wrap) {
      wrap.classList.remove('open');
      const trig = wrap.querySelector('.ce-multi-trigger');
      if (trig) trig.setAttribute('aria-expanded', 'false');
    }
  });
}

function ceHasSelectedValue(list: string[], val: string): boolean {
  const target = String(val || '').trim().toUpperCase();
  return list.some((item) => String(item || '').trim().toUpperCase() === target);
}

function ceToggleSelectedValue(list: string[], val: string): string[] {
  const target = String(val || '').trim().toUpperCase();
  const next = list.filter((item) => String(item || '').trim().toUpperCase() !== target);
  if (next.length === list.length) {
    next.push(val);
  }
  return next;
}

type CeMultiKind = 'sup' | 'dept' | 'position' | 'certify';

interface CeMultiConfig {
  summaryId: string;
  clearId: string;
  countId: string;
  listId: string;
  searchId: string;
  placeholder: string;
  emptyText: string;
  getSelected: () => string[];
  setSelected: (v: string[]) => void;
  getItems: () => string[];
  render: () => void;
}

function ceGetMultiConfig(kind: CeMultiKind): CeMultiConfig {
  if (kind === 'sup') {
    return {
      summaryId: 'companySupSummary',
      clearId: 'companySupClear',
      countId: 'companySupCount',
      listId: 'companySupList',
      searchId: 'companySupSearch',
      placeholder: 'All Supervisors',
      emptyText: 'ไม่พบ Supervisor ที่ตรงกัน',
      getSelected: () => companySelectedSups,
      setSelected: (v) => {
        companySelectedSups = v;
      },
      getItems: () => companySupervisors,
      render: () => ceRenderSupMulti(),
    };
  }
  if (kind === 'dept') {
    return {
      summaryId: 'companyDeptSummary',
      clearId: 'companyDeptClear',
      countId: 'companyDeptCount',
      listId: 'companyDeptList',
      searchId: 'companyDeptSearch',
      placeholder: 'All Departments',
      emptyText: 'ไม่พบ Dept ที่ตรงกัน',
      getSelected: () => companySelectedDepts,
      setSelected: (v) => {
        companySelectedDepts = v;
      },
      getItems: () => companyDepartments,
      render: () => ceRenderDeptMulti(),
    };
  }
  if (kind === 'certify') {
    return {
      summaryId: 'companyCertifySummary',
      clearId: 'companyCertifyClear',
      countId: 'companyCertifyCount',
      listId: 'companyCertifyList',
      searchId: 'companyCertifySearch',
      placeholder: 'All Certify Types',
      emptyText: 'ไม่พบ Certify ที่ตรงกัน',
      getSelected: () => companySelectedCertifies,
      setSelected: (v) => {
        companySelectedCertifies = v;
      },
      getItems: () => companyCertifyTypes,
      render: () => ceRenderCertifyMulti(),
    };
  }
  return {
    summaryId: 'companyPositionSummary',
    clearId: 'companyPositionClear',
    countId: 'companyPositionCount',
    listId: 'companyPositionList',
    searchId: 'companyPositionSearch',
    placeholder: 'All Positions',
    emptyText: 'ไม่พบ Position ที่ตรงกัน',
    getSelected: () => companySelectedPositions,
    setSelected: (v) => {
      companySelectedPositions = v;
    },
    getItems: () => companyPositions,
    render: () => ceRenderPositionMulti(),
  };
}

function ceRenderMultiSummary(kind: CeMultiKind): void {
  const isCert = kind === 'certify';
  const cfg = ceGetMultiConfig(kind);
  const summaryEl = optEl<HTMLElement>(cfg.summaryId);
  const clearBtn = optEl<HTMLButtonElement>(cfg.clearId);
  const countEl = optEl<HTMLElement>(cfg.countId);
  const selected = cfg.getSelected();
  if (clearBtn) clearBtn.classList.toggle('visible', selected.length > 0);
  if (countEl) countEl.textContent = selected.length > 0 ? `เลือกแล้ว ${selected.length} รายการ` : '0 รายการ';
  if (!summaryEl) return;
  if (selected.length === 0) {
    summaryEl.innerHTML = `<span class="ce-multi-placeholder">${cfg.placeholder}</span>`;
    return;
  }
  const maxVisible = kind === 'position' || isCert ? 2 : 1;
  const parts: string[] = [];
  selected.slice(0, maxVisible).forEach((val) => {
    const isNone = isCert && val === '__NONE__';
    const label = isNone ? 'ยังไม่มี Certify' : val;
    const chipCls = isCert
      ? isNone
        ? 'ce-multi-chip ce-multi-chip-none'
        : `ce-multi-chip ce-cert-chip ${escapeHtml(getRecertifyClass(val))}`
      : 'ce-multi-chip';
    parts.push(
      `<span class="${chipCls}" title="${escapeHtml(label)}"><span class="ce-multi-chip-text">${escapeHtml(label)}</span><span class="ce-multi-chip-x" data-ce-remove-kind="${kind}" data-ce-remove-val="${escapeHtml(val)}" title="ลบ">&times;</span></span>`
    );
  });
  if (selected.length > maxVisible) {
    parts.push(`<span class="ce-multi-more">+${selected.length - maxVisible}</span>`);
  }
  summaryEl.innerHTML = parts.join('');
  summaryEl.querySelectorAll('.ce-multi-chip-x').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const rVal = btn.getAttribute('data-ce-remove-val') || '';
      cfg.setSelected(cfg.getSelected().filter((v) => v.toUpperCase() !== rVal.toUpperCase()));
      cfg.render();
      ceScheduleMultiFetch(true);
    });
  });
}

function ceRenderTextMulti(kind: 'sup' | 'dept' | 'position'): void {
  ceRenderMultiSummary(kind);
  const cfg = ceGetMultiConfig(kind);
  const listEl = optEl<HTMLElement>(cfg.listId);
  const searchEl = optEl<HTMLInputElement>(cfg.searchId);
  if (!listEl) return;
  const q = searchEl ? searchEl.value.trim().toLowerCase() : '';
  const items = cfg.getItems().filter((item) => !q || item.toLowerCase().includes(q));
  if (items.length === 0) {
    listEl.innerHTML = `<div class="ce-multi-empty">${cfg.emptyText}</div>`;
    return;
  }
  const selected = cfg.getSelected();
  listEl.innerHTML = items
    .map((item) => {
      const checked = ceHasSelectedValue(selected, item);
      return `<label class="ce-multi-item${checked ? ' is-checked' : ''}">
        <input type="checkbox" value="${escapeHtml(item)}"${checked ? ' checked' : ''}>
        <span class="ce-multi-item-label" title="${escapeHtml(item)}">${escapeHtml(item)}</span>
      </label>`;
    })
    .join('');
  listEl.querySelectorAll<HTMLInputElement>('input[type="checkbox"]').forEach((cb) => {
    cb.addEventListener('change', () => {
      cfg.setSelected(ceToggleSelectedValue(cfg.getSelected(), cb.value));
      cb.closest('.ce-multi-item')?.classList.toggle('is-checked', cb.checked);
      ceRenderMultiSummary(kind);
      ceScheduleMultiFetch(false);
    });
  });
}

function ceRenderSupMulti(): void {
  ceRenderTextMulti('sup');
}

function ceRenderDeptMulti(): void {
  ceRenderTextMulti('dept');
}

function ceRenderPositionMulti(): void {
  ceRenderTextMulti('position');
}

function ceRenderCertifyMulti(): void {
  ceRenderMultiSummary('certify');
  const listEl = optEl<HTMLElement>('companyCertifyList');
  const searchEl = optEl<HTMLInputElement>('companyCertifySearch');
  if (!listEl) return;
  const q = searchEl ? searchEl.value.trim().toLowerCase() : '';
  const items = companyCertifyTypes.filter((c) => !q || c.toLowerCase().includes(q));
  const noneLabel = 'ยังไม่มี Certify (No Certify)';
  const showNone =
    !q || noneLabel.toLowerCase().includes(q) || 'none'.includes(q) || 'no'.includes(q);
  const rows: string[] = [];
  items.forEach((c) => {
    const checked = ceHasSelectedValue(companySelectedCertifies, c);
    rows.push(`<label class="ce-multi-item${checked ? ' is-checked' : ''}">
      <input type="checkbox" value="${escapeHtml(c)}"${checked ? ' checked' : ''}>
      <span class="company-certify-badge ${escapeHtml(getRecertifyClass(c))}">${escapeHtml(c)}</span>
    </label>`);
  });
  if (showNone) {
    const noneChecked = ceHasSelectedValue(companySelectedCertifies, '__NONE__');
    rows.push(`<label class="ce-multi-item${rows.length > 0 ? ' ce-multi-item-sep' : ''}${noneChecked ? ' is-checked' : ''}">
      <input type="checkbox" value="__NONE__"${noneChecked ? ' checked' : ''}>
      <span class="ce-multi-item-label">${noneLabel}</span>
    </label>`);
  }
  if (rows.length === 0) {
    listEl.innerHTML = '<div class="ce-multi-empty">ไม่พบ Certify ที่ตรงกัน</div>';
    return;
  }
  listEl.innerHTML = rows.join('');
  listEl.querySelectorAll<HTMLInputElement>('input[type="checkbox"]').forEach((cb) => {
    cb.addEventListener('change', () => {
      const val = cb.value;
      companySelectedCertifies = ceToggleSelectedValue(companySelectedCertifies, val);
      if (val === '__NONE__' && cb.checked) {
        const onlyRecertCb = optEl<HTMLInputElement>('companyOnlyRecertify');
        if (onlyRecertCb && onlyRecertCb.checked) {
          onlyRecertCb.checked = false;
          ceSyncRecertToggleVisual();
        }
      }
      cb.closest('.ce-multi-item')?.classList.toggle('is-checked', cb.checked);
      ceRenderMultiSummary('certify');
      ceScheduleMultiFetch(false);
    });
  });
}

function ceGetSortedRows(): CompanyEmployeeRecord[] {
  const copy = companyRows.slice();
  if (!companySortKey) return copy;
  const key = companySortKey;
  const dir = companySortDir === 'desc' ? -1 : 1;
  copy.sort((a, b) => {
    if (key === 'workingYears') {
      const av = a.workingYears === null || a.workingYears === undefined ? -1 : Number(a.workingYears);
      const bv = b.workingYears === null || b.workingYears === undefined ? -1 : Number(b.workingYears);
      return (av - bv) * dir;
    }
    if (key === 'daysLeft') {
      const ca = ceResolveCertInfo(a);
      const cb = ceResolveCertInfo(b);
      const aMissing = ca.daysLeft === null || ca.daysLeft === undefined;
      const bMissing = cb.daysLeft === null || cb.daysLeft === undefined;
      if (aMissing && bMissing) return 0;
      if (aMissing) return 1;
      if (bMissing) return -1;
      return (Number(ca.daysLeft) - Number(cb.daysLeft)) * dir;
    }
    if (key === 'certify' || key === 'expireDate') {
      const ca = ceResolveCertInfo(a);
      const cb = ceResolveCertInfo(b);
      const av = String(ca[key] || '');
      const bv = String(cb[key] || '');
      if (!av && !bv) return 0;
      if (!av) return 1;
      if (!bv) return -1;
      return av.localeCompare(bv, undefined, { numeric: true, sensitivity: 'base' }) * dir;
    }
    const av = String(a[key] || '');
    const bv = String(b[key] || '');
    return av.localeCompare(bv, undefined, { numeric: true, sensitivity: 'base' }) * dir;
  });
  return copy;
}

function ceAttachAvatarFallback(imgEl: HTMLImageElement, initials: string, fallbackClass: string): void {
  imgEl.addEventListener(
    'error',
    () => {
      const div = document.createElement('div');
      div.className = fallbackClass;
      div.textContent = initials;
      imgEl.parentNode?.replaceChild(div, imgEl);
    },
    { once: true }
  );
}

function renderCompanyEmployeesTable(): void {
  const tbody = optEl<HTMLElement>('companyEmployeesBody');
  if (!tbody) return;
  document.querySelectorAll('#company th[data-ce-sort]').forEach((th) => {
    const key = th.getAttribute('data-ce-sort');
    const ind = th.querySelector('.company-sort-ind');
    if (key === companySortKey) {
      th.classList.add('sorted');
      if (ind) ind.textContent = companySortDir === 'desc' ? '↓' : '↑';
    } else {
      th.classList.remove('sorted');
      if (ind) ind.textContent = '↕';
    }
  });
  const rows = ceGetSortedRows();
  if (rows.length === 0) {
    tbody.innerHTML = `<tr><td colspan="13">
      <div class="company-empty-state">
        <div class="empty-icon">🔍</div>
        <div style="font-weight:700;color:#334155;margin-bottom:0.2rem;">ไม่พบข้อมูลพนักงานที่ตรงกับเงื่อนไข</div>
        <div style="font-size:0.82rem;">ลองเปลี่ยนคำค้นหา Supervisor หรือแผนก แล้วค้นหาใหม่อีกครั้ง</div>
      </div>
    </td></tr>`;
    return;
  }
  const baseNo = (companyPage - 1) * 75;
  tbody.innerHTML = '';
  rows.forEach((emp, idx) => {
    const certInfo = ceResolveCertInfo(emp);
    const tr = document.createElement('tr');
    if (certInfo.inRecertify) tr.className = 'is-recertified';
    tr.style.animationDelay = `${Math.min(idx * 12, 180)}ms`;
    const initials = ceGetInitials(emp.name, emp.en);
    const safePic = sanitizeImageUrl(emp.picture || '', '');

    const tdNo = document.createElement('td');
    tdNo.textContent = String(baseNo + idx + 1);
    tr.appendChild(tdNo);

    const tdPic = document.createElement('td');
    const picBtn = document.createElement('button');
    picBtn.type = 'button';
    picBtn.className = 'company-avatar-btn';
    picBtn.title = 'คลิกดูข้อมูลพนักงาน';
    if (safePic) {
      const img = document.createElement('img');
      img.className = 'company-avatar';
      img.src = safePic;
      img.alt = emp.name || emp.en || '';
      img.loading = 'lazy';
      img.referrerPolicy = 'no-referrer';
      ceAttachAvatarFallback(img, initials, 'company-avatar-fallback');
      picBtn.appendChild(img);
    } else {
      const fb = document.createElement('div');
      fb.className = 'company-avatar-fallback';
      fb.textContent = initials;
      picBtn.appendChild(fb);
    }
    picBtn.addEventListener('click', () => openCompanyEmpModal(emp));
    tdPic.appendChild(picBtn);
    tr.appendChild(tdPic);

    const tdEn = document.createElement('td');
    const enBtn = document.createElement('button');
    enBtn.type = 'button';
    enBtn.className = 'company-en-btn';
    enBtn.textContent = emp.en || '-';
    enBtn.addEventListener('click', () => openCompanyEmpModal(emp));
    tdEn.appendChild(enBtn);
    tr.appendChild(tdEn);

    const tdName = document.createElement('td');
    tdName.className = 'name-cell';
    const nameRow = document.createElement('div');
    nameRow.className = 'company-eng-name';
    const nameSpan = document.createElement('span');
    nameSpan.textContent = emp.name || '-';
    nameRow.appendChild(nameSpan);
    const subCount = Number(emp.subordinateCount || 0);
    if (subCount > 0) {
      const subBtn = document.createElement('button');
      subBtn.type = 'button';
      subBtn.className = 'ce-sub-chip';
      const subCert = Number(emp.subordinateCertCount || 0);
      subBtn.title = `มีลูกน้องกำกับดูแล ${ceFormatNumber(subCount)} คน${subCert > 0 ? ` (มีในระบบ CS 2.0: ${ceFormatNumber(subCert)} คน)` : ''} — คลิกเพื่อดูรายชื่อ`;
      subBtn.innerHTML = ceCreateUsersIconSvg(12) + `<span>${ceFormatNumber(subCount)}</span>`;
      subBtn.addEventListener('click', (ev) => {
        ev.stopPropagation();
        void openCeSubListModal(emp);
      });
      nameRow.appendChild(subBtn);
    }
    if (certInfo.inRecertify) {
      const chip = document.createElement('span');
      chip.className = 'company-recert-chip';
      chip.textContent = '✓ Recertify';
      nameRow.appendChild(chip);
    }
    if (emp.ageYears !== null && emp.ageYears !== undefined) {
      const ageChip = document.createElement('span');
      ageChip.className = 'company-age-chip';
      ageChip.textContent = `อายุ ${emp.ageYears} ปี`;
      if (emp.ageDetail) ageChip.title = emp.ageDetail;
      nameRow.appendChild(ageChip);
    }
    tdName.appendChild(nameRow);
    if (emp.thaiName) {
      const thaiDiv = document.createElement('div');
      thaiDiv.className = 'company-thai-name';
      thaiDiv.textContent = emp.thaiName;
      tdName.appendChild(thaiDiv);
    }
    tr.appendChild(tdName);

    const tdGroup = document.createElement('td');
    tdGroup.textContent = emp.group || '-';
    tr.appendChild(tdGroup);

    const tdPos = document.createElement('td');
    tdPos.textContent = emp.position || 'N/A';
    tr.appendChild(tdPos);

    const tdSup = document.createElement('td');
    tdSup.textContent = emp.supervisor || '-';
    tr.appendChild(tdSup);

    const tdDoh = document.createElement('td');
    tdDoh.textContent = emp.doh || '-';
    tr.appendChild(tdDoh);

    const tdWork = document.createElement('td');
    const pill = document.createElement('span');
    pill.className = `company-tenure-pill ${ceTenureClass(emp.workingYears)}`;
    pill.textContent = emp.workingText || '-';
    if (emp.workingDetail) pill.title = emp.workingDetail;
    tdWork.appendChild(pill);
    tr.appendChild(tdWork);

    const tdDept = document.createElement('td');
    if (emp.dept) {
      const badge = document.createElement('span');
      badge.className = 'company-dept-badge';
      badge.textContent = emp.dept;
      tdDept.appendChild(badge);
    } else {
      tdDept.textContent = '-';
    }
    tr.appendChild(tdDept);

    const tdCert = document.createElement('td');
    if (certInfo.certify) {
      const cBadge = document.createElement('span');
      cBadge.className = `company-certify-badge ${getRecertifyClass(certInfo.certify)}`;
      cBadge.textContent = certInfo.certify;
      tdCert.appendChild(cBadge);
      if (certInfo.certCount > 1) {
        const extra = document.createElement('button');
        extra.type = 'button';
        extra.className = 'company-cert-extra';
        extra.textContent = `+${certInfo.certCount - 1}`;
        extra.title = `คลิกดูรายการ Certify ทั้งหมด (${certInfo.certCount} รายการ)`;
        extra.addEventListener('click', (ev) => {
          ev.stopPropagation();
          openCeCertListModal(emp, certInfo);
        });
        tdCert.appendChild(extra);
      }
    } else {
      tdCert.innerHTML = '<span class="ce-muted-cell">-</span>';
    }
    tr.appendChild(tdCert);

    const tdExp = document.createElement('td');
    if (certInfo.expireDate) {
      const eSpan = document.createElement('span');
      eSpan.className = 'company-expire-text';
      eSpan.textContent = certInfo.expireDate;
      tdExp.appendChild(eSpan);
    } else {
      tdExp.innerHTML = '<span class="ce-muted-cell">-</span>';
    }
    tr.appendChild(tdExp);

    const tdDays = document.createElement('td');
    tdDays.innerHTML = ceBuildDaysLeftPillHtml(certInfo.daysLeft, certInfo.status, certInfo.certify);
    tr.appendChild(tdDays);

    tbody.appendChild(tr);
  });
}

function renderCompanyPagination(perPage: number): void {
  const infoEl = optEl<HTMLElement>('companyPageInfo');
  const ctrlEl = optEl<HTMLElement>('companyPagination');
  if (!infoEl || !ctrlEl) return;
  if (companyTotalRows <= 0) {
    infoEl.textContent = 'Showing 0 of 0 records';
    ctrlEl.innerHTML = '';
    return;
  }
  const from = (companyPage - 1) * perPage + 1;
  const to = Math.min(companyPage * perPage, companyTotalRows);
  infoEl.textContent = `Showing ${ceFormatNumber(from)}–${ceFormatNumber(to)} of ${ceFormatNumber(companyTotalRows)} records (Page ${companyPage} / ${companyTotalPages})`;
  const btn = (label: string, page: number, disabled: boolean, active: boolean) =>
    `<button type="button" class="company-page-btn${active ? ' active' : ''}" data-ce-page="${page}"${disabled ? ' disabled' : ''}>${label}</button>`;
  const parts: string[] = [
    btn('« First', 1, companyPage <= 1, false),
    btn('‹ Prev', companyPage - 1, companyPage <= 1, false),
  ];
  const start = Math.max(1, companyPage - 2);
  const end = Math.min(companyTotalPages, companyPage + 2);
  if (start > 1) {
    parts.push(btn('1', 1, false, false));
    if (start > 2) parts.push('<span class="company-page-dots">…</span>');
  }
  for (let p = start; p <= end; p++) {
    parts.push(btn(String(p), p, false, p === companyPage));
  }
  if (end < companyTotalPages) {
    if (end < companyTotalPages - 1) parts.push('<span class="company-page-dots">…</span>');
    parts.push(btn(String(companyTotalPages), companyTotalPages, false, false));
  }
  parts.push(btn('Next ›', companyPage + 1, companyPage >= companyTotalPages, false));
  parts.push(btn('Last »', companyTotalPages, companyPage >= companyTotalPages, false));
  parts.push(
    `<form class="company-jump-form" id="companyJumpForm"><input type="number" min="1" max="${companyTotalPages}" class="company-jump-input" id="companyJumpInput" placeholder="Go" value="${companyPage}"><button type="submit" class="company-page-btn">Go</button></form>`
  );
  ctrlEl.innerHTML = parts.join('');
  ctrlEl.querySelectorAll('button[data-ce-page]').forEach((b) => {
    b.addEventListener('click', () => {
      const target = Number(b.getAttribute('data-ce-page'));
      if (target >= 1 && target <= companyTotalPages && target !== companyPage) {
        void fetchCompanyEmployees(target);
      }
    });
  });
  optEl<HTMLFormElement>('companyJumpForm')?.addEventListener('submit', (e) => {
    e.preventDefault();
    const inp = optEl<HTMLInputElement>('companyJumpInput');
    const val = inp ? parseInt(inp.value, 10) : NaN;
    if (!Number.isNaN(val) && val >= 1 && val <= companyTotalPages) {
      void fetchCompanyEmployees(val);
    }
  });
}

async function fetchCompanyEmployees(targetPage: number): Promise<void> {
  const page = targetPage >= 1 ? targetPage : 1;
  const seq = ++companyFetchSeq;
  companyLoading = true;
  ceRenderSkeleton();
  const metaEl = optEl<HTMLElement>('companyMetaInfo');
  const exportBtn = optEl<HTMLButtonElement>('companyExportCsvBtn');
  if (exportBtn) exportBtn.disabled = true;
  if (metaEl) metaEl.textContent = 'กำลังโหลดข้อมูลพนักงานบริษัท...';
  try {
    const headers = new Headers();
    if (authToken) {
      headers.set('Authorization', `Bearer ${authToken}`);
    }
    const res = await fetch(`/api/company-employees?${ceBuildQuery(page)}`, { method: 'GET', headers });
    if (seq !== companyFetchSeq) return;
    let data: Record<string, unknown> = {};
    try {
      data = (await res.json()) as Record<string, unknown>;
    } catch {
      data = {};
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
      const msg = String(data.error || 'ไม่สามารถโหลดข้อมูลพนักงานบริษัทได้');
      ceSetNotice(
        true,
        data.setupRequired ? 'ต้องตั้งค่าการเชื่อมต่อฐานข้อมูลพนักงาน (dbconnect.php)' : 'เกิดข้อผิดพลาดในการโหลดข้อมูล',
        msg
      );
      if (metaEl) metaEl.textContent = 'ยังไม่ได้เชื่อมต่อฐานข้อมูลพนักงานบริษัท';
      const tbody = optEl<HTMLElement>('companyEmployeesBody');
      if (tbody) {
        tbody.innerHTML = `<tr><td colspan="13">
          <div class="company-empty-state">
            <div class="empty-icon">🔌</div>
            <div style="font-weight:700;color:#334155;margin-bottom:0.25rem;">ยังไม่สามารถดึงรายชื่อพนักงานบริษัทได้</div>
            <div style="font-size:0.84rem;max-width:560px;margin:0 auto;">${escapeHtml(msg)}</div>
          </div>
        </td></tr>`;
      }
      renderCompanyPagination(75);
      return;
    }
    ceSetNotice(false, '', '');
    companyLoaded = true;
    companyPage = Number(data.page || page);
    companyTotalPages = Number(data.totalPages || 1);
    companyTotalRows = Number(data.totalRows || 0);
    companyRows = Array.isArray(data.employees) ? (data.employees as CompanyEmployeeRecord[]) : [];
    if (ceMergeCompanyRowsIntoPosMap(companyRows)) {
      populateDropdowns();
      updateDashboard();
      updateEmployeesTable();
      updateExpireTable();
    }
    companyDepartments = Array.isArray(data.departments) ? (data.departments as string[]) : [];
    companyPositions = Array.isArray(data.positions) ? (data.positions as string[]) : [];
    companyCertifyTypes = Array.isArray(data.certifyTypes) ? (data.certifyTypes as string[]) : [];
    companySupervisors = Array.isArray(data.supervisors) ? (data.supervisors as string[]) : [];
    companySelectedDepts = companySelectedDepts.filter((d) => ceHasSelectedValue(companyDepartments, d));
    companySelectedSups = companySelectedSups.filter((s) => ceHasSelectedValue(companySupervisors, s));
    companySelectedPositions = companySelectedPositions.filter((p) => ceHasSelectedValue(companyPositions, p));
    companySelectedCertifies = companySelectedCertifies.filter(
      (c) => c === '__NONE__' || ceHasSelectedValue(companyCertifyTypes, c)
    );
    ceRenderDeptMulti();
    ceRenderSupMulti();
    ceRenderPositionMulti();
    ceRenderCertifyMulti();
    const perPage = Number(data.perPage || 75);
    if (metaEl) {
      metaEl.textContent = `Updated ${String(data.updatedAt || '-')} | ${ceFormatNumber(companyTotalRows)} records | ${perPage} per page`;
    }
    const totalEl = optEl<HTMLElement>('companyStatTotal');
    const deptEl = optEl<HTMLElement>('companyStatDept');
    const supEl = optEl<HTMLElement>('companyStatSups');
    const tenureEl = optEl<HTMLElement>('companyStatTenure');
    if (totalEl) totalEl.textContent = ceFormatNumber(companyTotalRows);
    if (deptEl) {
      if (companySelectedDepts.length === 0) {
        deptEl.textContent = 'All';
        deptEl.removeAttribute('title');
      } else if (companySelectedDepts.length === 1) {
        deptEl.textContent = companySelectedDepts[0];
        deptEl.setAttribute('title', companySelectedDepts[0]);
      } else {
        deptEl.textContent = `${companySelectedDepts.length} Depts`;
        deptEl.setAttribute('title', companySelectedDepts.join(', '));
      }
    }
    if (supEl) supEl.textContent = ceFormatNumber(Number(data.totalSups || 0));
    if (tenureEl) tenureEl.textContent = String(data.avgTenure || '-');
    const rcBadge = optEl<HTMLElement>('companyRecertCountBadge');
    if (rcBadge && data.recertifyCount !== undefined) {
      rcBadge.textContent = `${ceFormatNumber(Number(data.recertifyCount))} คน`;
    }
    if (exportBtn) exportBtn.disabled = companyTotalRows <= 0;
    renderCompanyEmployeesTable();
    renderCompanyPagination(perPage);
  } catch {
    if (seq !== companyFetchSeq) return;
    ceSetNotice(true, 'เกิดข้อผิดพลาดในการเชื่อมต่อ', 'กรุณาลองใหม่อีกครั้ง หรือตรวจสอบการเชื่อมต่อเซิร์ฟเวอร์');
  } finally {
    if (seq === companyFetchSeq) companyLoading = false;
  }
}

async function downloadCompanyCsv(): Promise<void> {
  showNotification('การส่งออก CSV พนักงานบริษัทใช้งานได้เมื่อรันบนเซิร์ฟเวอร์ utlnet', 'info');
}

interface CeSubListSnapshot {
  activeEmp: CompanyEmployeeRecord;
  rows: CompanyEmployeeRecord[];
  history: CompanyEmployeeRecord[];
  searchValue: string;
  scrollTop: number;
  badgeText: string;
  totalText: string;
  certText: string;
  alertText: string;
  supTagsText: string;
  filterMainDisabled: boolean;
  wasLoading: boolean;
}

type CeModalBackEntry =
  | { type: 'subList'; snapshot: CeSubListSnapshot }
  | { type: 'certList'; emp: CompanyEmployeeRecord; certInfo: ResolvedCertInfo | null }
  | { type: 'empDetail'; emp: CompanyEmployeeRecord };

let ceModalBackStack: CeModalBackEntry[] = [];
let ceCertListActiveCertInfo: ResolvedCertInfo | null = null;

function renderCeModalBackBtn(): void {
  const backBtn = optEl<HTMLButtonElement>('ceModalBackBtn');
  if (!backBtn) return;
  const hasHistory = ceModalBackStack.length > 0;
  backBtn.style.display = hasHistory ? 'inline-flex' : 'none';
  if (hasHistory) {
    const prev = ceModalBackStack[ceModalBackStack.length - 1];
    if (prev.type === 'subList') {
      const name = prev.snapshot.activeEmp.name || prev.snapshot.activeEmp.en || '-';
      backBtn.title = `ย้อนกลับไปดูรายชื่อลูกน้องของ ${name}`;
    } else if (prev.type === 'certList') {
      const name = prev.emp.name || prev.emp.en || '-';
      backBtn.title = `ย้อนกลับไปดูรายการ Certify ของ ${name}`;
    } else if (prev.type === 'empDetail') {
      const name = prev.emp.name || prev.emp.en || '-';
      backBtn.title = `ย้อนกลับไปดูข้อมูลของ ${name}`;
    }
  } else {
    backBtn.title = '';
  }
}

function renderCeSubListHeader(emp: CompanyEmployeeRecord): void {
  const avatarWrap = optEl<HTMLElement>('ceSubListAvatarWrap');
  if (avatarWrap) {
    avatarWrap.innerHTML = '';
    const initials = ceGetInitials(emp.name, emp.en);
    const safePic = sanitizeImageUrl(emp.picture || '', '');
    if (safePic) {
      const img = document.createElement('img');
      img.className = 'ce-certlist-avatar';
      img.src = safePic;
      img.alt = emp.name || emp.en || '';
      img.referrerPolicy = 'no-referrer';
      ceAttachAvatarFallback(img, initials, 'ce-certlist-avatar-fb');
      avatarWrap.appendChild(img);
    } else {
      const fb = document.createElement('div');
      fb.className = 'ce-certlist-avatar-fb';
      fb.textContent = initials;
      avatarWrap.appendChild(fb);
    }
  }
  const subEl = optEl<HTMLElement>('ceSubListSub');
  if (subEl) {
    subEl.textContent = `${emp.name || '-'}${emp.en ? ` • E/N ${emp.en}` : ''}${emp.position ? ` • ${emp.position}` : ''}`;
  }
}

function captureCeSubListSnapshot(): CeSubListSnapshot | null {
  if (!ceSubListActiveEmp) return null;
  const modal = optEl<HTMLElement>('ceSubListModal');
  const wrapEl = modal?.querySelector<HTMLElement>('.ce-sublist-table-wrap');
  const searchEl = optEl<HTMLInputElement>('ceSubListSearch');
  const filterMainBtn = optEl<HTMLButtonElement>('ceSubListFilterMainBtn');
  const alertEl = optEl<HTMLElement>('ceSubListAlert');
  const alertText = alertEl?.textContent || '-';
  return {
    activeEmp: ceSubListActiveEmp,
    rows: ceSubListRows.slice(),
    history: ceSubListHistory.slice(),
    searchValue: searchEl?.value || '',
    scrollTop: wrapEl?.scrollTop || 0,
    badgeText: optEl<HTMLElement>('ceSubListCountBadge')?.textContent || '0 คน',
    totalText: optEl<HTMLElement>('ceSubListTotal')?.textContent || '0',
    certText: optEl<HTMLElement>('ceSubListCert')?.textContent || '0',
    alertText,
    supTagsText: optEl<HTMLElement>('ceSubListSupTags')?.textContent || '',
    filterMainDisabled: Boolean(filterMainBtn?.disabled),
    wasLoading: alertText === '-',
  };
}

function restoreCeSubListSnapshot(snap: CeSubListSnapshot): void {
  const modal = optEl<HTMLElement>('ceSubListModal');
  if (!modal) return;
  ceSubListFetchSeq++;
  ceSubListHistory = snap.history.slice();
  if (snap.wasLoading && snap.rows.length === 0) {
    void openCeSubListModal(snap.activeEmp, { fromHistory: true });
    return;
  }
  ceSubListActiveEmp = snap.activeEmp;
  ceSubListRows = snap.rows.slice();
  renderCeSubListNav();
  renderCeSubListHeader(snap.activeEmp);
  const countBadge = optEl<HTMLElement>('ceSubListCountBadge');
  const totalEl = optEl<HTMLElement>('ceSubListTotal');
  const certEl = optEl<HTMLElement>('ceSubListCert');
  const alertEl = optEl<HTMLElement>('ceSubListAlert');
  const supTagsEl = optEl<HTMLElement>('ceSubListSupTags');
  const searchEl = optEl<HTMLInputElement>('ceSubListSearch');
  const filterMainBtn = optEl<HTMLButtonElement>('ceSubListFilterMainBtn');
  if (countBadge) countBadge.textContent = snap.badgeText || '0 คน';
  if (totalEl) totalEl.textContent = snap.totalText || '0';
  if (certEl) certEl.textContent = snap.certText || '0';
  if (alertEl) alertEl.textContent = snap.alertText || '0';
  if (supTagsEl) supTagsEl.textContent = snap.supTagsText || '';
  if (searchEl) searchEl.value = snap.searchValue || '';
  if (filterMainBtn) filterMainBtn.disabled = Boolean(snap.filterMainDisabled);
  renderCeSubListRows();
  modal.classList.add('active');
  const wrapEl = modal.querySelector<HTMLElement>('.ce-sublist-table-wrap');
  if (wrapEl) wrapEl.scrollTop = Number(snap.scrollTop || 0);
}

function pushAndOpenCompanyEmpFromSubList(emp: CompanyEmployeeRecord): void {
  const snap = captureCeSubListSnapshot();
  if (snap) {
    ceModalBackStack.push({ type: 'subList', snapshot: snap });
  }
  optEl<HTMLElement>('ceSubListModal')?.classList.remove('active');
  openCompanyEmpModal(emp, { preserveBackStack: true });
}

function pushAndOpenCompanyEmpFromCertList(
  emp: CompanyEmployeeRecord,
  certInfo: ResolvedCertInfo | null
): void {
  ceModalBackStack.push({ type: 'certList', emp, certInfo });
  optEl<HTMLElement>('ceCertListModal')?.classList.remove('active');
  openCompanyEmpModal(emp, { preserveBackStack: true });
}

function goBackCompanyEmpModal(): void {
  if (ceModalBackStack.length === 0) return;
  const prev = ceModalBackStack.pop();
  closeCompanyEmpModal({ preserveBackStack: true });
  if (!prev) return;
  if (prev.type === 'subList') {
    restoreCeSubListSnapshot(prev.snapshot);
  } else if (prev.type === 'certList') {
    openCeCertListModal(prev.emp, prev.certInfo || undefined);
  } else if (prev.type === 'empDetail') {
    openCompanyEmpModal(prev.emp, { preserveBackStack: true });
  }
}

function openCompanyEmpModal(
  emp: CompanyEmployeeRecord,
  opts?: { preserveBackStack?: boolean }
): void {
  const modal = optEl<HTMLElement>('companyEmpModal');
  if (!modal) return;
  if (!opts?.preserveBackStack) {
    ceModalBackStack = [];
  }
  companyActiveEmp = emp;
  renderCeModalBackBtn();
  const certInfo = ceResolveCertInfo(emp);
  const titleEl = optEl<HTMLElement>('ceModalTitle');
  if (titleEl) titleEl.textContent = `Employee Details - ${emp.en || '-'}`;
  const recertBadge = optEl<HTMLElement>('ceModalRecertBadge');
  if (recertBadge) recertBadge.style.display = certInfo.inRecertify ? 'inline-flex' : 'none';
  const avatarWrap = optEl<HTMLElement>('ceModalAvatarWrap');
  if (avatarWrap) {
    avatarWrap.innerHTML = '';
    const initials = ceGetInitials(emp.name, emp.en);
    const safePic = sanitizeImageUrl(emp.picture || '', '');
    const makeFallback = (): HTMLDivElement => {
      const fb = document.createElement('div');
      fb.className = 'ce-modal-photo-fallback';
      const spanInit = document.createElement('span');
      spanInit.textContent = initials;
      const small = document.createElement('small');
      small.textContent = 'ไม่มีรูปภาพ';
      fb.appendChild(spanInit);
      fb.appendChild(small);
      return fb;
    };
    if (safePic) {
      const photoBtn = document.createElement('button');
      photoBtn.type = 'button';
      photoBtn.className = 'ce-modal-photo-btn';
      photoBtn.title = 'คลิกเพื่อดูรูปใหญ่';
      const img = document.createElement('img');
      img.className = 'ce-modal-photo';
      img.src = safePic;
      img.alt = emp.name || emp.en || '';
      img.referrerPolicy = 'no-referrer';
      const hint = document.createElement('span');
      hint.className = 'ce-modal-zoom-hint';
      hint.textContent = '🔍 คลิกดูรูปใหญ่';
      img.addEventListener(
        'error',
        () => {
          photoBtn.parentNode?.replaceChild(makeFallback(), photoBtn);
        },
        { once: true }
      );
      photoBtn.addEventListener('click', () => {
        const details = `E/N: ${emp.en || '-'}${emp.dept ? ` | Dept: ${emp.dept}` : ''}`;
        openPhotoModal(safePic, emp.name || emp.en || 'Employee', details);
      });
      photoBtn.appendChild(img);
      photoBtn.appendChild(hint);
      avatarWrap.appendChild(photoBtn);
    } else {
      avatarWrap.appendChild(makeFallback());
    }
  }
  const enEl = optEl<HTMLElement>('ceModalEn');
  if (enEl) {
    enEl.textContent = emp.en || '-';
    enEl.style.fontWeight = '800';
    enEl.style.color = '#3730a3';
  }
  const nameEl = optEl<HTMLElement>('ceModalName');
  const thaiEl = optEl<HTMLElement>('ceModalThai');
  const groupEl = optEl<HTMLElement>('ceModalGroup');
  const posEl = optEl<HTMLElement>('ceModalPosition');
  const supEl = optEl<HTMLElement>('ceModalSupervisor');
  const dohEl = optEl<HTMLElement>('ceModalDoh');
  const tenureEl = optEl<HTMLElement>('ceModalTenure');
  const ageEl = optEl<HTMLElement>('ceModalAge');
  const deptEl = optEl<HTMLElement>('ceModalDept');
  if (nameEl) nameEl.textContent = emp.name || '-';
  if (thaiEl) thaiEl.textContent = emp.thaiName || '-';
  if (groupEl) groupEl.textContent = emp.group || '-';
  if (posEl) posEl.textContent = emp.position || 'N/A';
  if (supEl) supEl.textContent = emp.supervisor || '-';
  const modalSubRow = optEl<HTMLElement>('ceModalSubRow');
  const modalSubCell = optEl<HTMLElement>('ceModalSubCell');
  const modalSubCount = Number(emp.subordinateCount || 0);
  if (modalSubRow && modalSubCell) {
    if (modalSubCount > 0) {
      modalSubRow.style.display = 'table-row';
      modalSubCell.innerHTML = '';
      const sBtn = document.createElement('button');
      sBtn.type = 'button';
      sBtn.className = 'ce-modal-sub-btn';
      const modalSubCert = Number(emp.subordinateCertCount || 0);
      const extraCert = modalSubCert > 0 ? ` (CS 2.0: ${ceFormatNumber(modalSubCert)} คน)` : '';
      sBtn.innerHTML = ceCreateUsersIconSvg(14) + `<span>${ceFormatNumber(modalSubCount)} คน${extraCert} • คลิกดูรายชื่อ</span>`;
      sBtn.addEventListener('click', () => {
        void openCeSubListModal(emp);
      });
      modalSubCell.appendChild(sBtn);
    } else {
      modalSubRow.style.display = 'none';
      modalSubCell.textContent = '-';
    }
  }
  if (dohEl) dohEl.textContent = emp.doh || '-';
  if (tenureEl) tenureEl.textContent = emp.workingDetail || emp.workingText || '-';
  if (ageEl) {
    if (emp.ageDetail) {
      ageEl.innerHTML = `<span class="ce-age-pill">🎂 ${escapeHtml(emp.ageDetail)}</span>`;
    } else {
      ageEl.textContent = '-';
    }
  }
  if (deptEl) {
    if (emp.dept) {
      deptEl.innerHTML = `<span class="company-dept-badge">${escapeHtml(emp.dept)}</span>`;
    } else {
      deptEl.textContent = '-';
    }
  }
  const certEl = optEl<HTMLElement>('ceModalCertify');
  const expEl = optEl<HTMLElement>('ceModalExpireDate');
  const daysEl = optEl<HTMLElement>('ceModalDaysLeft');
  if (certEl) {
    if (certInfo.certRecords.length > 1) {
      certEl.innerHTML = `<div class="ce-cert-stack">${certInfo.certRecords.map((r) => `<span class="company-certify-badge ${escapeHtml(getRecertifyClass(r.certify || ''))}">${escapeHtml(r.certify || 'N/A')}</span>`).join('')}<button type="button" class="ce-cert-more-link" id="ceModalViewAllCertsBtn">📋 ดูทั้งหมด (${certInfo.certRecords.length})</button></div>`;
      optEl<HTMLButtonElement>('ceModalViewAllCertsBtn')?.addEventListener('click', () =>
        openCeCertListModal(emp, certInfo)
      );
    } else if (certInfo.certify) {
      certEl.innerHTML = `<span class="company-certify-badge ${escapeHtml(getRecertifyClass(certInfo.certify))}">${escapeHtml(certInfo.certify)}</span>`;
    } else {
      certEl.innerHTML = '<span class="ce-muted-cell">ยังไม่มีข้อมูลในระบบ Certification v3.0 Ultra</span>';
    }
  }
  if (expEl) {
    if (certInfo.certRecords.length > 1) {
      expEl.innerHTML = `<div class="ce-cert-stack">${certInfo.certRecords.map((r) => `<span class="company-expire-text">${escapeHtml(r.expireDate || '-')}${r.certify ? `<span class="ce-cert-meta-sub">(${escapeHtml(r.certify)})</span>` : ''}</span>`).join('')}</div>`;
    } else if (certInfo.expireDate) {
      expEl.innerHTML = `<span class="company-expire-text">${escapeHtml(certInfo.expireDate)}</span>`;
    } else {
      expEl.innerHTML = '<span class="ce-muted-cell">-</span>';
    }
  }
  if (daysEl) {
    if (certInfo.certRecords.length > 1) {
      daysEl.innerHTML = `<div class="ce-cert-stack">${certInfo.certRecords.map((r) => ceBuildDaysLeftPillHtml(r.daysLeft, r.status, r.certify)).join('')}</div>`;
    } else {
      daysEl.innerHTML = ceBuildDaysLeftPillHtml(certInfo.daysLeft, certInfo.status, certInfo.certify);
    }
  }
  modal.classList.add('active');
}

function closeCompanyEmpModal(opts?: { preserveBackStack?: boolean }): void {
  optEl<HTMLElement>('companyEmpModal')?.classList.remove('active');
  companyActiveEmp = null;
  if (!opts?.preserveBackStack) {
    ceModalBackStack = [];
    renderCeModalBackBtn();
  }
}

let ceCertListActiveEmp: CompanyEmployeeRecord | null = null;

function openCeCertListModal(emp: CompanyEmployeeRecord, certInfoInput?: ResolvedCertInfo): void {
  const modal = optEl<HTMLElement>('ceCertListModal');
  if (!modal) return;
  const certInfo = certInfoInput || ceResolveCertInfo(emp);
  ceCertListActiveEmp = emp;
  ceCertListActiveCertInfo = certInfo;
  const avatarWrap = optEl<HTMLElement>('ceCertListAvatarWrap');
  if (avatarWrap) {
    avatarWrap.innerHTML = '';
    const initials = ceGetInitials(emp.name, emp.en);
    const safePic = sanitizeImageUrl(emp.picture || '', '');
    if (safePic) {
      const img = document.createElement('img');
      img.className = 'ce-certlist-avatar';
      img.src = safePic;
      img.alt = emp.name || emp.en || '';
      img.referrerPolicy = 'no-referrer';
      ceAttachAvatarFallback(img, initials, 'ce-certlist-avatar-fb');
      avatarWrap.appendChild(img);
    } else {
      const fb = document.createElement('div');
      fb.className = 'ce-certlist-avatar-fb';
      fb.textContent = initials;
      avatarWrap.appendChild(fb);
    }
  }
  const countBadge = optEl<HTMLElement>('ceCertListCountBadge');
  if (countBadge) countBadge.textContent = `${certInfo.certRecords.length} รายการ`;
  const subEl = optEl<HTMLElement>('ceCertListSub');
  if (subEl) {
    subEl.textContent = `${emp.name || '-'}${emp.en ? ` • E/N ${emp.en}` : ''}${emp.dept ? ` • ${emp.dept}` : ''}`;
  }
  let cntActive = 0;
  let cntWarn = 0;
  let cntExpired = 0;
  certInfo.certRecords.forEach((r) => {
    if (r.status === 'Expired') cntExpired++;
    else if (r.status === 'Expiring Soon') cntWarn++;
    else if (r.status === 'Active') cntActive++;
  });
  const activeEl = optEl<HTMLElement>('ceCertListActive');
  const warnEl = optEl<HTMLElement>('ceCertListWarn');
  const expiredEl = optEl<HTMLElement>('ceCertListExpired');
  if (activeEl) activeEl.textContent = String(cntActive);
  if (warnEl) warnEl.textContent = String(cntWarn);
  if (expiredEl) expiredEl.textContent = String(cntExpired);
  const tbody = optEl<HTMLElement>('ceCertListBody');
  if (tbody) {
    if (certInfo.certRecords.length === 0) {
      tbody.innerHTML =
        '<tr><td colspan="7" style="padding:1.25rem;color:#94a3b8;">ไม่พบรายการ Certify ในระบบ Certification v3.0 Ultra</td></tr>';
    } else {
      tbody.innerHTML = certInfo.certRecords
        .map((r, idx) => {
          const st =
            r.status ||
            (r.daysLeft !== null && r.daysLeft !== undefined ? getStatus(Number(r.daysLeft)) : '');
          const stClass = st === 'Expired' ? 'expired' : st === 'Expiring Soon' ? 'expiring' : 'active';
          const statusHtml = st
            ? `<span class="status-badge status-${stClass}">${escapeHtml(st)}</span>`
            : '<span class="ce-muted-cell">-</span>';
          const certHtml = r.certify
            ? `<span class="company-certify-badge ${escapeHtml(getRecertifyClass(r.certify))}">${escapeHtml(r.certify)}</span>`
            : '<span class="ce-muted-cell">-</span>';
          return `<tr>
            <td>${idx + 1}</td>
            <td>${certHtml}</td>
            <td>${escapeHtml(r.site || '-')}</td>
            <td>${escapeHtml(r.line || '-')}</td>
            <td><span class="company-expire-text">${escapeHtml(r.expireDate || '-')}</span></td>
            <td>${ceBuildDaysLeftPillHtml(r.daysLeft, st, r.certify)}</td>
            <td>${statusHtml}</td>
          </tr>`;
        })
        .join('');
    }
  }
  modal.classList.add('active');
}

function closeCeCertListModal(): void {
  optEl<HTMLElement>('ceCertListModal')?.classList.remove('active');
  ceCertListActiveEmp = null;
  ceCertListActiveCertInfo = null;
}

let ceSubListActiveEmp: CompanyEmployeeRecord | null = null;
let ceSubListRows: CompanyEmployeeRecord[] = [];
let ceSubListHistory: CompanyEmployeeRecord[] = [];
let ceSubListFetchSeq = 0;

function renderCeSubListNav(): void {
  const backBtn = optEl<HTMLButtonElement>('ceSubListBackBtn');
  const crumbEl = optEl<HTMLElement>('ceSubListBreadcrumb');
  const hasHistory = ceSubListHistory.length > 0;
  if (backBtn) {
    backBtn.style.display = hasHistory ? 'inline-flex' : 'none';
    if (hasHistory) {
      const prev = ceSubListHistory[ceSubListHistory.length - 1];
      backBtn.title = `ย้อนกลับไปดูรายชื่อลูกน้องของ ${prev?.name || '-'}`;
    }
  }
  if (crumbEl) {
    crumbEl.innerHTML = '';
    if (!hasHistory || !ceSubListActiveEmp) {
      crumbEl.style.display = 'none';
      return;
    }
    crumbEl.style.display = 'flex';
    ceSubListHistory.forEach((ancestor, idx) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'ce-sublist-crumb';
      btn.textContent = ancestor.name || ancestor.en || '-';
      btn.title = `กลับไปดูรายชื่อลูกน้องของ ${btn.textContent}`;
      btn.addEventListener('click', () => {
        const target = ceSubListHistory[idx];
        ceSubListHistory = ceSubListHistory.slice(0, idx);
        if (target) void openCeSubListModal(target, { fromHistory: true });
      });
      crumbEl.appendChild(btn);
      const sep = document.createElement('span');
      sep.className = 'ce-sublist-crumb-sep';
      sep.textContent = '›';
      crumbEl.appendChild(sep);
    });
    const cur = document.createElement('span');
    cur.className = 'ce-sublist-crumb is-current';
    cur.textContent = ceSubListActiveEmp.name || ceSubListActiveEmp.en || '-';
    crumbEl.appendChild(cur);
  }
}

function goBackCeSubListModal(): void {
  if (ceSubListHistory.length === 0) return;
  const prev = ceSubListHistory.pop();
  if (prev) void openCeSubListModal(prev, { fromHistory: true });
}

function ceCreateUsersIconSvg(size = 12): string {
  return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>`;
}

function renderCeSubListRows(): void {
  const tbody = optEl<HTMLElement>('ceSubListBody');
  if (!tbody) return;
  const searchEl = optEl<HTMLInputElement>('ceSubListSearch');
  const q = searchEl ? searchEl.value.trim().toLowerCase() : '';
  const filtered = !q
    ? ceSubListRows
    : ceSubListRows.filter((emp) => {
        const certInfo = ceResolveCertInfo(emp);
        const hay = [
          emp.en || '',
          emp.name || '',
          emp.thaiName || '',
          emp.group || '',
          emp.position || '',
          emp.dept || '',
          emp.supervisor || '',
          certInfo.certify || '',
          ...(Array.isArray(certInfo.certRecords) ? certInfo.certRecords.map((r) => r.certify || '') : []),
        ]
          .join(' ')
          .toLowerCase();
        return hay.includes(q);
      });
  tbody.innerHTML = '';
  if (filtered.length === 0) {
    tbody.innerHTML = `<tr><td colspan="11" style="padding:1.6rem;color:#64748b;font-weight:600;">${q ? 'ไม่พบรายชื่อลูกน้องที่ตรงกับคำค้นหา' : 'ไม่พบรายชื่อลูกน้องกำกับดูแล'}</td></tr>`;
    return;
  }
  filtered.forEach((emp, idx) => {
    const certInfo = ceResolveCertInfo(emp);
    const tr = document.createElement('tr');
    if (certInfo.inRecertify) tr.className = 'is-recertified';

    const tdNo = document.createElement('td');
    tdNo.textContent = String(idx + 1);
    tr.appendChild(tdNo);

    const tdPic = document.createElement('td');
    const picBtn = document.createElement('button');
    picBtn.type = 'button';
    picBtn.className = 'company-avatar-btn';
    const initials = ceGetInitials(emp.name, emp.en);
    const safePic = sanitizeImageUrl(emp.picture || '', '');
    if (safePic) {
      const img = document.createElement('img');
      img.className = 'company-avatar';
      img.src = safePic;
      img.alt = emp.name || emp.en || '';
      img.loading = 'lazy';
      img.referrerPolicy = 'no-referrer';
      ceAttachAvatarFallback(img, initials, 'company-avatar-fallback');
      picBtn.appendChild(img);
    } else {
      const fb = document.createElement('div');
      fb.className = 'company-avatar-fallback';
      fb.textContent = initials;
      picBtn.appendChild(fb);
    }
    picBtn.addEventListener('click', () => {
      pushAndOpenCompanyEmpFromSubList(emp);
    });
    tdPic.appendChild(picBtn);
    tr.appendChild(tdPic);

    const tdEn = document.createElement('td');
    const enBtn = document.createElement('button');
    enBtn.type = 'button';
    enBtn.className = 'company-en-btn';
    enBtn.textContent = emp.en || '-';
    enBtn.addEventListener('click', () => {
      pushAndOpenCompanyEmpFromSubList(emp);
    });
    tdEn.appendChild(enBtn);
    tr.appendChild(tdEn);

    const tdName = document.createElement('td');
    tdName.className = 'name-cell';
    const nameRow = document.createElement('div');
    nameRow.className = 'company-eng-name';
    const nameSpan = document.createElement('span');
    nameSpan.textContent = emp.name || '-';
    nameRow.appendChild(nameSpan);
    const childSubCount = Number(emp.subordinateCount || 0);
    if (childSubCount > 0) {
      const subBtn = document.createElement('button');
      subBtn.type = 'button';
      subBtn.className = 'ce-sub-chip';
      const childSubCert = Number(emp.subordinateCertCount || 0);
      subBtn.title = `มีลูกน้องกำกับดูแล ${ceFormatNumber(childSubCount)} คน${childSubCert > 0 ? ` (มีในระบบ CS 2.0: ${ceFormatNumber(childSubCert)} คน)` : ''} — คลิกเพื่อดูรายชื่อ`;
      subBtn.innerHTML = ceCreateUsersIconSvg(12) + `<span>${ceFormatNumber(childSubCount)}</span>`;
      subBtn.addEventListener('click', (ev) => {
        ev.stopPropagation();
        void openCeSubListModal(emp, { pushHistory: true });
      });
      nameRow.appendChild(subBtn);
    }
    if (certInfo.inRecertify) {
      const chip = document.createElement('span');
      chip.className = 'company-recert-chip';
      chip.textContent = '✓ Recertify';
      nameRow.appendChild(chip);
    }
    tdName.appendChild(nameRow);
    if (emp.thaiName) {
      const thaiDiv = document.createElement('div');
      thaiDiv.className = 'company-thai-name';
      thaiDiv.textContent = emp.thaiName;
      tdName.appendChild(thaiDiv);
    }
    tr.appendChild(tdName);

    const tdGroup = document.createElement('td');
    tdGroup.textContent = emp.group || '-';
    tr.appendChild(tdGroup);

    const tdPos = document.createElement('td');
    tdPos.textContent = emp.position || 'N/A';
    tr.appendChild(tdPos);

    const tdDept = document.createElement('td');
    if (emp.dept) {
      const badge = document.createElement('span');
      badge.className = 'company-dept-badge';
      badge.textContent = emp.dept;
      tdDept.appendChild(badge);
    } else {
      tdDept.textContent = '-';
    }
    tr.appendChild(tdDept);

    const tdWork = document.createElement('td');
    const pill = document.createElement('span');
    pill.className = `company-tenure-pill ${ceTenureClass(emp.workingYears)}`;
    pill.textContent = emp.workingText || '-';
    if (emp.workingDetail) pill.title = emp.workingDetail;
    tdWork.appendChild(pill);
    tr.appendChild(tdWork);

    const tdCert = document.createElement('td');
    if (certInfo.certify) {
      const cBadge = document.createElement('span');
      cBadge.className = `company-certify-badge ${getRecertifyClass(certInfo.certify)}`;
      cBadge.textContent = certInfo.certify;
      tdCert.appendChild(cBadge);
      if (certInfo.certCount > 1) {
        const extra = document.createElement('button');
        extra.type = 'button';
        extra.className = 'company-cert-extra';
        extra.textContent = `+${certInfo.certCount - 1}`;
        extra.title = `คลิกดูรายการ Certify ทั้งหมด (${certInfo.certCount} รายการ)`;
        extra.addEventListener('click', (ev) => {
          ev.stopPropagation();
          openCeCertListModal(emp, certInfo);
        });
        tdCert.appendChild(extra);
      }
    } else {
      tdCert.innerHTML = '<span class="ce-muted-cell">-</span>';
    }
    tr.appendChild(tdCert);

    const tdExp = document.createElement('td');
    if (certInfo.expireDate) {
      const eSpan = document.createElement('span');
      eSpan.className = 'company-expire-text';
      eSpan.textContent = certInfo.expireDate;
      tdExp.appendChild(eSpan);
    } else {
      tdExp.innerHTML = '<span class="ce-muted-cell">-</span>';
    }
    tr.appendChild(tdExp);

    const tdDays = document.createElement('td');
    tdDays.innerHTML = ceBuildDaysLeftPillHtml(certInfo.daysLeft, certInfo.status, certInfo.certify);
    tr.appendChild(tdDays);

    tbody.appendChild(tr);
  });
}

async function openCeSubListModal(
  emp: CompanyEmployeeRecord,
  opts?: { pushHistory?: boolean; fromHistory?: boolean }
): Promise<void> {
  const modal = optEl<HTMLElement>('ceSubListModal');
  if (!modal || !emp) return;
  const seq = ++ceSubListFetchSeq;
  const isPush = Boolean(opts?.pushHistory);
  const isFromHistory = Boolean(opts?.fromHistory);
  if (isPush && ceSubListActiveEmp) {
    const targetEn = String(emp.en || '').toUpperCase();
    const existIdx = targetEn
      ? ceSubListHistory.findIndex((h) => String(h.en || '').toUpperCase() === targetEn)
      : -1;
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
  const wrapEl = modal.querySelector<HTMLElement>('.ce-sublist-table-wrap');
  if (wrapEl) wrapEl.scrollTop = 0;
  const supLabels = Array.isArray(emp.subordinateSupLabels) ? emp.subordinateSupLabels.filter(Boolean) : [];

  renderCeSubListHeader(emp);

  const initTotal = Number(emp.subordinateCount || 0);
  const initCert = Number(emp.subordinateCertCount || 0);
  const countBadge = optEl<HTMLElement>('ceSubListCountBadge');
  const totalEl = optEl<HTMLElement>('ceSubListTotal');
  const certEl = optEl<HTMLElement>('ceSubListCert');
  const alertEl = optEl<HTMLElement>('ceSubListAlert');
  if (countBadge) countBadge.textContent = `${ceFormatNumber(initTotal)} คน`;
  if (totalEl) totalEl.textContent = ceFormatNumber(initTotal);
  if (certEl) certEl.textContent = ceFormatNumber(initCert);
  if (alertEl) alertEl.textContent = '-';

  const supTagsEl = optEl<HTMLElement>('ceSubListSupTags');
  if (supTagsEl) {
    supTagsEl.textContent = supLabels.length > 0 ? `Supervisor Key: ${supLabels.join(', ')}` : '';
  }
  const searchEl = optEl<HTMLInputElement>('ceSubListSearch');
  if (searchEl) searchEl.value = '';
  const filterMainBtn = optEl<HTMLButtonElement>('ceSubListFilterMainBtn');
  if (filterMainBtn) filterMainBtn.disabled = supLabels.length === 0;
  const tbody = optEl<HTMLElement>('ceSubListBody');
  if (tbody) {
    tbody.innerHTML =
      '<tr><td colspan="11" style="padding:1.8rem;color:#64748b;font-weight:600;">กำลังโหลดรายชื่อลูกน้องกำกับดูแล...</td></tr>';
  }
  modal.classList.add('active');

  if (supLabels.length === 0) {
    if (tbody) {
      tbody.innerHTML =
        '<tr><td colspan="11" style="padding:1.6rem;color:#64748b;">ไม่พบข้อมูล Supervisor Key สำหรับพนักงานคนนี้</td></tr>';
    }
    return;
  }

  const params = new URLSearchParams();
  supLabels.forEach((sl) => params.append('sup_label[]', sl));
  try {
    const headers = new Headers();
    if (authToken) {
      headers.set('Authorization', `Bearer ${authToken}`);
      headers.set('X-Auth-Token', authToken);
    }
    const res = await fetch(`/api/company-employees/subordinates?${params.toString()}`, {
      method: 'GET',
      headers,
    });
    if (seq !== ceSubListFetchSeq) return;
    const text = await res.text();
    let data: {
      error?: string;
      totalRows?: number;
      certCount?: number;
      alertCount?: number;
      employees?: CompanyEmployeeRecord[];
    } = {};
    if (text) {
      try {
        data = JSON.parse(text) as typeof data;
      } catch {
        data = { error: 'เซิร์ฟเวอร์ตอบกลับไม่ใช่ JSON' };
      }
    }
    if (res.status === 401 && authToken) {
      handleForceLogout();
      return;
    }
    if (!res.ok) {
      const msg = data.error || 'ไม่สามารถดึงรายชื่อลูกน้องกำกับดูแลได้';
      if (tbody) {
        tbody.innerHTML = `<tr><td colspan="11" style="padding:1.6rem;color:#dc2626;font-weight:600;">${escapeHtml(msg)}</td></tr>`;
      }
      return;
    }
    ceSubListRows = Array.isArray(data.employees) ? data.employees : [];
    const total = Number(data.totalRows || ceSubListRows.length);
    const certCnt = Number(data.certCount || 0);
    const alertCnt = Number(data.alertCount || 0);
    if (countBadge) countBadge.textContent = `${ceFormatNumber(total)} คน`;
    if (totalEl) totalEl.textContent = ceFormatNumber(total);
    if (certEl) certEl.textContent = ceFormatNumber(certCnt);
    if (alertEl) alertEl.textContent = ceFormatNumber(alertCnt);
    renderCeSubListRows();
  } catch {
    if (seq !== ceSubListFetchSeq) return;
    if (tbody) {
      tbody.innerHTML =
        '<tr><td colspan="11" style="padding:1.6rem;color:#dc2626;font-weight:600;">เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์</td></tr>';
    }
  }
}

function closeCeSubListModal(): void {
  optEl<HTMLElement>('ceSubListModal')?.classList.remove('active');
  ceSubListActiveEmp = null;
  ceSubListRows = [];
  ceSubListHistory = [];
  renderCeSubListNav();
}

function ceFilterMainBySupervisor(supLabels: string[]): void {
  if (!Array.isArray(supLabels) || supLabels.length === 0) return;
  closeCeSubListModal();
  closeCompanyEmpModal();
  const searchInput = optEl<HTMLInputElement>('companySearchInput');
  if (searchInput) searchInput.value = '';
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
  const onlyRecertCb = optEl<HTMLInputElement>('companyOnlyRecertify');
  if (onlyRecertCb) onlyRecertCb.checked = false;
  ceSyncRecertToggleVisual();
  companySortKey = '';
  companySortDir = 'asc';
  ceCloseMultiDropdowns('');
  ceRenderSupMulti();
  ceRenderDeptMulti();
  ceRenderPositionMulti();
  ceRenderCertifyMulti();
  ceSyncClearButtons();
  void fetchCompanyEmployees(1);
  optEl<HTMLElement>('companyEmployeesBody')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function initCompanyEmployeesUI(): void {
  const form = optEl<HTMLFormElement>('companyFilterForm');
  if (!form) return;
  const searchInput = optEl<HTMLInputElement>('companySearchInput');
  const searchClear = optEl<HTMLButtonElement>('companySearchClear');
  const supMulti = optEl<HTMLElement>('companySupMulti');
  const supTrigger = optEl<HTMLElement>('companySupTrigger');
  const supClear = optEl<HTMLButtonElement>('companySupClear');
  const supSearch = optEl<HTMLInputElement>('companySupSearch');
  const supSelectAll = optEl<HTMLButtonElement>('companySupSelectAll');
  const supClearAll = optEl<HTMLButtonElement>('companySupClearAll');
  const deptMulti = optEl<HTMLElement>('companyDeptMulti');
  const deptTrigger = optEl<HTMLElement>('companyDeptTrigger');
  const deptClear = optEl<HTMLButtonElement>('companyDeptClear');
  const deptSearch = optEl<HTMLInputElement>('companyDeptSearch');
  const deptSelectAll = optEl<HTMLButtonElement>('companyDeptSelectAll');
  const deptClearAll = optEl<HTMLButtonElement>('companyDeptClearAll');
  const posMulti = optEl<HTMLElement>('companyPositionMulti');
  const posTrigger = optEl<HTMLElement>('companyPositionTrigger');
  const posClear = optEl<HTMLButtonElement>('companyPositionClear');
  const posSearch = optEl<HTMLInputElement>('companyPositionSearch');
  const posSelectAll = optEl<HTMLButtonElement>('companyPositionSelectAll');
  const posClearAll = optEl<HTMLButtonElement>('companyPositionClearAll');
  const certMulti = optEl<HTMLElement>('companyCertifyMulti');
  const certTrigger = optEl<HTMLElement>('companyCertifyTrigger');
  const certClear = optEl<HTMLButtonElement>('companyCertifyClear');
  const certSearch = optEl<HTMLInputElement>('companyCertifySearch');
  const certSelectAll = optEl<HTMLButtonElement>('companyCertifySelectAll');
  const certClearAll = optEl<HTMLButtonElement>('companyCertifyClearAll');
  const onlyRecertCb = optEl<HTMLInputElement>('companyOnlyRecertify');
  const resetBtn = optEl<HTMLButtonElement>('companyResetBtn');
  const exportBtn = optEl<HTMLButtonElement>('companyExportCsvBtn');
  const printBtn = optEl<HTMLButtonElement>('companyPrintBtn');
  const copyBtn = optEl<HTMLButtonElement>('ceModalCopyBtn');
  const addRecertBtn = optEl<HTMLButtonElement>('ceModalAddRecertBtn');
  const recertBtn = optEl<HTMLButtonElement>('ceModalRecertBtn');

  const bindMultiToggle = (
    wrapEl: HTMLElement | null,
    triggerEl: HTMLElement | null,
    searchEl: HTMLInputElement | null,
    id: string
  ): void => {
    if (!wrapEl || !triggerEl) return;
    const toggleOpen = (): void => {
      const willOpen = !wrapEl.classList.contains('open');
      ceCloseMultiDropdowns(willOpen ? id : '');
      wrapEl.classList.toggle('open', willOpen);
      triggerEl.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      if (willOpen && searchEl) {
        window.setTimeout(() => searchEl.focus(), 30);
      }
    };
    triggerEl.addEventListener('click', (e) => {
      const target = e.target as HTMLElement | null;
      if (target?.closest('.ce-multi-clear') || target?.closest('.ce-multi-chip-x')) return;
      toggleOpen();
    });
    triggerEl.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        toggleOpen();
      } else if (e.key === 'Escape') {
        ceCloseMultiDropdowns('');
      }
    });
  };
  bindMultiToggle(supMulti, supTrigger, supSearch, 'companySupMulti');
  bindMultiToggle(deptMulti, deptTrigger, deptSearch, 'companyDeptMulti');
  bindMultiToggle(posMulti, posTrigger, posSearch, 'companyPositionMulti');
  bindMultiToggle(certMulti, certTrigger, certSearch, 'companyCertifyMulti');

  supSearch?.addEventListener('input', () => ceRenderSupMulti());
  supSearch?.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') ceCloseMultiDropdowns('');
  });
  deptSearch?.addEventListener('input', () => ceRenderDeptMulti());
  deptSearch?.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') ceCloseMultiDropdowns('');
  });
  posSearch?.addEventListener('input', () => ceRenderPositionMulti());
  posSearch?.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') ceCloseMultiDropdowns('');
  });
  certSearch?.addEventListener('input', () => ceRenderCertifyMulti());
  certSearch?.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') ceCloseMultiDropdowns('');
  });

  supClear?.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();
    companySelectedSups = [];
    ceRenderSupMulti();
    ceScheduleMultiFetch(true);
  });
  deptClear?.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();
    companySelectedDepts = [];
    ceRenderDeptMulti();
    ceScheduleMultiFetch(true);
  });
  posClear?.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();
    companySelectedPositions = [];
    ceRenderPositionMulti();
    ceScheduleMultiFetch(true);
  });
  certClear?.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();
    companySelectedCertifies = [];
    ceRenderCertifyMulti();
    ceScheduleMultiFetch(true);
  });

  supSelectAll?.addEventListener('click', () => {
    const q = supSearch ? supSearch.value.trim().toLowerCase() : '';
    const visible = companySupervisors.filter((s) => !q || s.toLowerCase().includes(q));
    visible.forEach((s) => {
      if (!ceHasSelectedValue(companySelectedSups, s)) companySelectedSups.push(s);
    });
    ceRenderSupMulti();
    ceScheduleMultiFetch(true);
  });
  supClearAll?.addEventListener('click', () => {
    companySelectedSups = [];
    ceRenderSupMulti();
    ceScheduleMultiFetch(true);
  });

  deptSelectAll?.addEventListener('click', () => {
    const q = deptSearch ? deptSearch.value.trim().toLowerCase() : '';
    const visible = companyDepartments.filter((d) => !q || d.toLowerCase().includes(q));
    visible.forEach((d) => {
      if (!ceHasSelectedValue(companySelectedDepts, d)) companySelectedDepts.push(d);
    });
    ceRenderDeptMulti();
    ceScheduleMultiFetch(true);
  });
  deptClearAll?.addEventListener('click', () => {
    companySelectedDepts = [];
    ceRenderDeptMulti();
    ceScheduleMultiFetch(true);
  });

  posSelectAll?.addEventListener('click', () => {
    const q = posSearch ? posSearch.value.trim().toLowerCase() : '';
    const visible = companyPositions.filter((p) => !q || p.toLowerCase().includes(q));
    visible.forEach((p) => {
      if (!ceHasSelectedValue(companySelectedPositions, p)) companySelectedPositions.push(p);
    });
    ceRenderPositionMulti();
    ceScheduleMultiFetch(true);
  });
  posClearAll?.addEventListener('click', () => {
    companySelectedPositions = [];
    ceRenderPositionMulti();
    ceScheduleMultiFetch(true);
  });

  certSelectAll?.addEventListener('click', () => {
    const q = certSearch ? certSearch.value.trim().toLowerCase() : '';
    const visible = companyCertifyTypes.filter((c) => !q || c.toLowerCase().includes(q));
    visible.forEach((c) => {
      if (!ceHasSelectedValue(companySelectedCertifies, c)) companySelectedCertifies.push(c);
    });
    ceRenderCertifyMulti();
    ceScheduleMultiFetch(true);
  });
  certClearAll?.addEventListener('click', () => {
    companySelectedCertifies = [];
    ceRenderCertifyMulti();
    ceScheduleMultiFetch(true);
  });

  onlyRecertCb?.addEventListener('change', () => {
    if (onlyRecertCb.checked && ceHasSelectedValue(companySelectedCertifies, '__NONE__')) {
      companySelectedCertifies = companySelectedCertifies.filter((c) => c !== '__NONE__');
      ceRenderCertifyMulti();
    }
    ceSyncRecertToggleVisual();
    void fetchCompanyEmployees(1);
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    ceCloseMultiDropdowns('');
    void fetchCompanyEmployees(1);
  });

  searchInput?.addEventListener('input', () => {
    ceSyncClearButtons();
    if (companySearchTimer !== null) window.clearTimeout(companySearchTimer);
    companySearchTimer = window.setTimeout(() => {
      void fetchCompanyEmployees(1);
    }, 400);
  });

  searchClear?.addEventListener('click', () => {
    if (searchInput) searchInput.value = '';
    ceSyncClearButtons();
    void fetchCompanyEmployees(1);
  });

  document.addEventListener('click', (e) => {
    const target = e.target as Node;
    const multiPairs: Array<[HTMLElement | null, HTMLElement | null]> = [
      [supMulti, supTrigger],
      [deptMulti, deptTrigger],
      [posMulti, posTrigger],
      [certMulti, certTrigger],
    ];
    multiPairs.forEach(([wrapEl, trigEl]) => {
      if (wrapEl && !wrapEl.contains(target) && wrapEl.classList.contains('open')) {
        wrapEl.classList.remove('open');
        trigEl?.setAttribute('aria-expanded', 'false');
      }
    });
  });

  resetBtn?.addEventListener('click', () => {
    if (searchInput) searchInput.value = '';
    companySelectedSups = [];
    companySelectedDepts = [];
    companySelectedPositions = [];
    companySelectedCertifies = [];
    if (supSearch) supSearch.value = '';
    if (deptSearch) deptSearch.value = '';
    if (posSearch) posSearch.value = '';
    if (certSearch) certSearch.value = '';
    ceCloseMultiDropdowns('');
    ceRenderSupMulti();
    ceRenderDeptMulti();
    ceRenderPositionMulti();
    ceRenderCertifyMulti();
    if (onlyRecertCb) onlyRecertCb.checked = false;
    ceSyncRecertToggleVisual();
    companySortKey = '';
    companySortDir = 'asc';
    ceSyncClearButtons();
    void fetchCompanyEmployees(1);
  });

  exportBtn?.addEventListener('click', () => {
    void downloadCompanyCsv();
  });

  printBtn?.addEventListener('click', () => window.print());

  document.querySelectorAll('#company th[data-ce-sort]').forEach((th) => {
    th.addEventListener('click', () => {
      const key = (th.getAttribute('data-ce-sort') || '') as keyof CompanyEmployeeRecord | '';
      if (!key) return;
      if (companySortKey === key) {
        companySortDir = companySortDir === 'asc' ? 'desc' : 'asc';
      } else {
        companySortKey = key;
        companySortDir = 'asc';
      }
      renderCompanyEmployeesTable();
    });
  });

  copyBtn?.addEventListener('click', () => {
    if (companyActiveEmp?.en && navigator.clipboard?.writeText) {
      void navigator.clipboard.writeText(companyActiveEmp.en).then(() => {
        showNotification(`คัดลอก E/N ${companyActiveEmp?.en} แล้ว`, 'success');
      });
    }
  });

  addRecertBtn?.addEventListener('click', () => {
    if (!companyActiveEmp?.en) return;
    const empSnap = companyActiveEmp;
    if (!checkPermissionAndShow('add_employee')) return;
    closeCompanyEmpModal();
    switchPage('employees');
    openAddEmployeeModal();
    el<HTMLInputElement>('empEN').value = empSnap.en;
    checkExistingEmployee(empSnap.en);
    lastCompanyLookupData = empSnap;
    applyCompanyEmployeeToAddForm(empSnap, true);
  });

  recertBtn?.addEventListener('click', () => {
    if (!companyActiveEmp?.en) return;
    const targetEn = companyActiveEmp.en;
    closeCompanyEmpModal();
    switchPage('employees');
    const empSearch = optEl<HTMLInputElement>('searchInput');
    if (empSearch) {
      empSearch.value = targetEn;
      searchEmployees();
    }
  });

  optEl<HTMLButtonElement>('ceModalBackBtn')?.addEventListener('click', () => {
    goBackCompanyEmpModal();
  });

  const ceCertListModalEl = optEl<HTMLElement>('ceCertListModal');
  ceCertListModalEl?.addEventListener('click', (e) => {
    if (e.target === ceCertListModalEl) closeCeCertListModal();
  });

  optEl<HTMLButtonElement>('ceCertListDetailBtn')?.addEventListener('click', () => {
    const empSnap = ceCertListActiveEmp;
    const certInfoSnap = ceCertListActiveCertInfo;
    if (!empSnap) return;
    pushAndOpenCompanyEmpFromCertList(empSnap, certInfoSnap);
  });

  optEl<HTMLButtonElement>('ceCertListRecertBtn')?.addEventListener('click', () => {
    if (!ceCertListActiveEmp?.en) return;
    const targetEn = ceCertListActiveEmp.en;
    closeCeCertListModal();
    closeCompanyEmpModal();
    switchPage('employees');
    const empSearch = optEl<HTMLInputElement>('searchInput');
    if (empSearch) {
      empSearch.value = targetEn;
      searchEmployees();
    }
  });

  optEl<HTMLButtonElement>('ceSubListBackBtn')?.addEventListener('click', () => {
    goBackCeSubListModal();
  });

  const ceSubListModalEl = optEl<HTMLElement>('ceSubListModal');
  ceSubListModalEl?.addEventListener('click', (e) => {
    if (e.target === ceSubListModalEl) closeCeSubListModal();
  });

  optEl<HTMLInputElement>('ceSubListSearch')?.addEventListener('input', () => {
    renderCeSubListRows();
  });

  optEl<HTMLButtonElement>('ceSubListDetailBtn')?.addEventListener('click', () => {
    const empSnap = ceSubListActiveEmp;
    if (!empSnap) return;
    pushAndOpenCompanyEmpFromSubList(empSnap);
  });

  optEl<HTMLButtonElement>('ceSubListFilterMainBtn')?.addEventListener('click', () => {
    if (!ceSubListActiveEmp || !Array.isArray(ceSubListActiveEmp.subordinateSupLabels)) return;
    ceFilterMainBySupervisor(ceSubListActiveEmp.subordinateSupLabels);
  });

  ceSyncClearButtons();
}

import 'dotenv/config';
import crypto from 'node:crypto';
import fs from 'node:fs';
import path from 'node:path';
import express from 'express';
import type { Request, Response, NextFunction } from 'express';

type UserRole = 'admin' | 'editor' | 'viewer';

interface UserRecord {
  hash?: string;
  salt?: string;
  algo?: 'scrypt' | 'legacy-sha256';
  role: UserRole;
  fullName?: string;
  profilePicture?: string;
  createdAt: number;
  theme?: 'light' | 'dark';
}

interface SanitizedUser {
  username: string;
  role: UserRole;
  fullName: string;
  profilePicture: string;
  createdAt: number;
  theme: 'light' | 'dark' | '';
}

interface EmployeeRecord {
  en: string;
  EN?: string;
  name: string;
  picture: string;
  group: string;
  position: string;
  supervisor: string;
  line: string;
  Line?: string;
  site: string;
  recertify: string;
  doh: string;
  dohEmploy?: string;
  expire: string;
  deleted: boolean;
  hidden?: boolean;
  updatedAt: number;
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
  payload?: Record<string, unknown>;
  changes?: Record<string, LogChange>;
  at: number;
}

interface DatabaseSchema {
  employees: Record<string, EmployeeRecord>;
  lists: ListsData;
  logs: Record<string, LogRecord>;
  users: Record<string, UserRecord>;
  menuPermissions?: Record<string, UserRole[]>;
}

interface Session {
  username: string;
  role: UserRole;
  expiresAt: number;
}

interface AuthenticatedRequest extends Request {
  session?: Session;
}

const PORT = Number(process.env.PORT) || 3000;
const HOST = process.env.HOST || '0.0.0.0';
const DATA_DIR = path.resolve(process.cwd(), 'data');
const DB_FILE = path.resolve(DATA_DIR, 'db.json');
const LOGO_FILE = path.resolve(DATA_DIR, 'logo.json');
const EXAM_PLANS_FILE = path.resolve(DATA_DIR, 'exam_plans.json');
const DEFAULT_LOGO_URL = 'https://i.pinimg.com/1200x/aa/0f/2b/aa0f2bd873a441d87e92e4c408031307.jpg';
const DIST_DIR = path.resolve(process.cwd(), 'dist');
const IS_PROD = process.env.NODE_ENV === 'production' || process.argv.includes('--prod');
const SESSION_TTL_MS = 24 * 60 * 60 * 1000;
const FORBIDDEN_KEYS = new Set(['__proto__', 'constructor', 'prototype']);
const ALLOWED_ROLES = new Set<UserRole>(['admin', 'editor', 'viewer']);

const DEFAULT_LISTS: ListsData = {
  groups: ['Production', 'Quality', 'Maintenance', 'Engineering', 'Safety'],
  positions: ['TECH', 'TCO'],
  lines: ['Line 1', 'Line 2', 'Line 3', 'Line 4', 'Line 5'],
  sites: ['Main Plant', 'Warehouse', 'Office'],
  recertifyTypes: ['YEAR', 'AUTO', 'SECURE'],
  supervisors: [],
};

// Verify DB_FILE stays inside DATA_DIR
if (!DB_FILE.startsWith(DATA_DIR + path.sep)) {
  throw new Error('Invalid database file path.');
}

function getEnvAdminPassword(): string {
  const val = process.env.ADMIN_PASSWORD;
  return typeof val === 'string' && val.trim().length > 0 ? val : '';
}

function isSafeKey(key: string): boolean {
  return (
    typeof key === 'string' &&
    key.length > 0 &&
    key.length <= 128 &&
    !FORBIDDEN_KEYS.has(key) &&
    !/[./\\#\$\[\]\x00-\x1f]/.test(key)
  );
}

function isSafeUsername(username: string): boolean {
  return typeof username === 'string' && /^[a-zA-Z0-9._-]{2,50}$/.test(username) && !FORBIDDEN_KEYS.has(username);
}

function sanitizeUrl(url: unknown): string {
  if (typeof url !== 'string') return '';
  const trimmed = url.trim();
  if (!trimmed) return '';
  if (trimmed.startsWith('data:image/svg+xml;base64,')) return trimmed;
  if (/^data:image\/(png|jpeg|jpg|gif|webp);base64,/i.test(trimmed)) return trimmed;
  try {
    const parsed = new URL(trimmed);
    if (parsed.protocol === 'http:' || parsed.protocol === 'https:') {
      return parsed.toString();
    }
    return '';
  } catch {
    return '';
  }
}

function hashPasswordScrypt(password: string): Promise<{ hash: string; salt: string; algo: 'scrypt' }> {
  const salt = crypto.randomBytes(16).toString('hex');
  return new Promise((resolve, reject) => {
    crypto.scrypt(password, salt, 64, (err, derivedKey) => {
      if (err) {
        reject(err);
        return;
      }
      resolve({
        hash: derivedKey.toString('hex'),
        salt,
        algo: 'scrypt',
      });
    });
  });
}

function sha256Hex(value: string): string {
  return crypto.createHash('sha256').update(value, 'utf8').digest('hex');
}

function timingSafeHexEqual(hexA: string, hexB: string): boolean {
  try {
    const bufA = Buffer.from(hexA, 'hex');
    const bufB = Buffer.from(hexB, 'hex');
    if (bufA.length === 0 || bufA.length !== bufB.length) return false;
    return crypto.timingSafeEqual(bufA, bufB);
  } catch {
    return false;
  }
}

async function verifyPassword(password: string, user: UserRecord): Promise<{ valid: boolean; needsRehash: boolean }> {
  if (!user.hash) return { valid: false, needsRehash: false };
  if (user.salt && user.algo !== 'legacy-sha256') {
    const derived = await new Promise<string>((resolve, reject) => {
      crypto.scrypt(password, user.salt as string, 64, (err, key) => {
        if (err) reject(err);
        else resolve(key.toString('hex'));
      });
    });
    return { valid: timingSafeHexEqual(derived, user.hash), needsRehash: false };
  }
  // Support legacy SHA-256 hashes imported from Firebase and auto-upgrade on login
  const legacyHash = sha256Hex(password);
  const valid = timingSafeHexEqual(legacyHash, user.hash);
  return { valid, needsRehash: valid };
}

function verifyEnvAdminPassword(password: string): boolean {
  const envPass = getEnvAdminPassword();
  if (!envPass) return false;
  return timingSafeHexEqual(sha256Hex(password), sha256Hex(envPass));
}

function sanitizeUserRecord(username: string, record: UserRecord): SanitizedUser {
  return {
    username,
    role: ALLOWED_ROLES.has(record.role) ? record.role : 'viewer',
    fullName: typeof record.fullName === 'string' ? record.fullName : '',
    profilePicture: sanitizeUrl(record.profilePicture),
    createdAt: typeof record.createdAt === 'number' ? record.createdAt : Date.now(),
    theme: record.theme === 'dark' || record.theme === 'light' ? record.theme : '',
  };
}

function getSanitizedUsersMap(users: Record<string, UserRecord>): Record<string, SanitizedUser> {
  const result: Record<string, SanitizedUser> = {};
  for (const [username, record] of Object.entries(users)) {
    if (!FORBIDDEN_KEYS.has(username) && record && typeof record === 'object') {
      result[username] = sanitizeUserRecord(username, record);
    }
  }
  return result;
}

function createEmptyDb(): DatabaseSchema {
  return {
    employees: {},
    lists: { ...DEFAULT_LISTS, supervisors: [] },
    logs: {},
    users: {},
  };
}

function normalizeLists(raw: unknown): ListsData {
  const obj = raw && typeof raw === 'object' ? (raw as Record<string, unknown>) : {};
  const toStringArray = (val: unknown, fallback: string[]): string[] => {
    if (!Array.isArray(val)) return [...fallback];
    return val.filter((item): item is string => typeof item === 'string' && item.trim().length > 0);
  };
  return {
    groups: toStringArray(obj.groups, DEFAULT_LISTS.groups),
    positions: toStringArray(obj.positions, DEFAULT_LISTS.positions),
    lines: toStringArray(obj.lines, DEFAULT_LISTS.lines),
    sites: toStringArray(obj.sites, DEFAULT_LISTS.sites),
    recertifyTypes: toStringArray(obj.recertifyTypes, DEFAULT_LISTS.recertifyTypes),
    supervisors: toStringArray(obj.supervisors, DEFAULT_LISTS.supervisors),
  };
}

function loadDatabase(): DatabaseSchema {
  if (!fs.existsSync(DATA_DIR)) {
    fs.mkdirSync(DATA_DIR, { recursive: true });
  }
  if (!fs.existsSync(DB_FILE)) {
    const empty = createEmptyDb();
    writeDatabaseSync(empty);
    return empty;
  }
  try {
    const rawText = fs.readFileSync(DB_FILE, 'utf8');
    const parsed = JSON.parse(rawText) as Partial<DatabaseSchema>;
    return {
      employees: parsed.employees && typeof parsed.employees === 'object' ? parsed.employees : {},
      lists: normalizeLists(parsed.lists),
      logs: parsed.logs && typeof parsed.logs === 'object' ? parsed.logs : {},
      users: parsed.users && typeof parsed.users === 'object' ? parsed.users : {},
    };
  } catch (err) {
    console.error('Failed to read local database file, starting with backup copy:', err);
    const backupFile = path.resolve(DATA_DIR, `db.corrupt.${Date.now()}.json`);
    if (backupFile.startsWith(DATA_DIR + path.sep)) {
      fs.copyFileSync(DB_FILE, backupFile);
    }
    const empty = createEmptyDb();
    writeDatabaseSync(empty);
    return empty;
  }
}

function writeDatabaseSync(data: DatabaseSchema): void {
  if (!fs.existsSync(DATA_DIR)) {
    fs.mkdirSync(DATA_DIR, { recursive: true });
  }
  const tmpFile = path.resolve(DATA_DIR, `db.tmp.${process.pid}.${Date.now()}.json`);
  if (!tmpFile.startsWith(DATA_DIR + path.sep)) {
    throw new Error('Invalid temporary database path.');
  }
  fs.writeFileSync(tmpFile, JSON.stringify(data, null, 2), 'utf8');
  fs.renameSync(tmpFile, DB_FILE);
}

let db: DatabaseSchema = loadDatabase();
let persistChain: Promise<void> = Promise.resolve();

function persistDatabase(): Promise<void> {
  persistChain = persistChain
    .catch(() => undefined)
    .then(() => {
      writeDatabaseSync(db);
    });
  return persistChain;
}

function needsInitialSetup(): boolean {
  if (getEnvAdminPassword()) return false;
  return Object.keys(db.users).length === 0;
}

function generateId(prefix = 'id'): string {
  return `${prefix}_${Date.now().toString(36)}_${crypto.randomBytes(6).toString('hex')}`;
}

function addLog(type: string, by: string, payload?: Record<string, unknown>, changes?: Record<string, LogChange>): void {
  const id = generateId('log');
  const entry: LogRecord = {
    type,
    by,
    at: Date.now(),
  };
  if (payload && Object.keys(payload).length > 0) {
    entry.payload = payload;
  }
  if (changes && Object.keys(changes).length > 0) {
    entry.changes = changes;
  }
  db.logs[id] = entry;
}

function cleanEmployeeInput(body: Record<string, unknown>): EmployeeRecord | null {
  const str = (v: unknown, upper = false): string => {
    const s = typeof v === 'string' ? v.trim() : '';
    return upper ? s.toUpperCase() : s;
  };
  const en = str(body.en ?? body.EN, true);
  const name = str(body.name, true);
  const group = str(body.group, true);
  const position = str(body.position, true);
  const supervisor = str(body.supervisor, true);
  const line = str(body.line ?? body.Line, true);
  const site = str(body.site, true);
  const recertify = str(body.recertify, true);
  const doh = str(body.doh ?? body.dohEmploy);
  const expire = str(body.expire);
  const picture = sanitizeUrl(body.picture);

  if (!en || !name || !group || !position || !line || !site || !recertify || !doh || !expire) {
    return null;
  }

  return {
    en,
    name,
    picture,
    group,
    position,
    supervisor,
    line,
    site,
    recertify,
    doh,
    expire,
    deleted: false,
    hidden: false,
    updatedAt: Date.now(),
  };
}

// Sessions in memory
const sessions = new Map<string, Session>();

function createSession(username: string, role: UserRole): string {
  const token = crypto.randomBytes(32).toString('hex');
  sessions.set(token, {
    username,
    role,
    expiresAt: Date.now() + SESSION_TTL_MS,
  });
  return token;
}

function extractBearerToken(req: Request): string {
  const header = req.headers.authorization;
  if (!header || typeof header !== 'string') return '';
  if (!header.startsWith('Bearer ')) return '';
  return header.slice(7).trim();
}

function getValidSession(req: Request): Session | null {
  const token = extractBearerToken(req);
  if (!token) return null;
  const session = sessions.get(token);
  if (!session) return null;
  if (session.expiresAt < Date.now()) {
    sessions.delete(token);
    return null;
  }
  // Keep role synchronized with latest user record if user still exists
  if (session.username === 'admin' && getEnvAdminPassword()) {
    session.role = 'admin';
    return session;
  }
  const userRecord = db.users[session.username];
  if (!userRecord) {
    sessions.delete(token);
    return null;
  }
  session.role = userRecord.role;
  return session;
}

// Periodically purge expired sessions
setInterval(() => {
  const now = Date.now();
  for (const [token, session] of sessions.entries()) {
    if (session.expiresAt < now) {
      sessions.delete(token);
    }
  }
}, 15 * 60 * 1000).unref();

// Simple in-memory login throttle
const loginAttempts = new Map<string, { count: number; resetAt: number }>();

function checkLoginThrottle(key: string): boolean {
  const now = Date.now();
  const entry = loginAttempts.get(key);
  if (!entry || entry.resetAt < now) {
    loginAttempts.set(key, { count: 0, resetAt: now + 60_000 });
    return true;
  }
  return entry.count < 15;
}

function recordFailedLogin(key: string): void {
  const now = Date.now();
  const entry = loginAttempts.get(key);
  if (!entry || entry.resetAt < now) {
    loginAttempts.set(key, { count: 1, resetAt: now + 60_000 });
    return;
  }
  entry.count += 1;
}

// Server-Sent Events (SSE) clients for live multi-user sync on LAN
const sseClients = new Set<Response>();

function broadcastChange(sections: Array<'employees' | 'lists' | 'logs' | 'users' | 'all'>): void {
  const payload = JSON.stringify({ sections, at: Date.now() });
  const message = `event: change\ndata: ${payload}\n\n`;
  for (const client of sseClients) {
    try {
      client.write(message);
    } catch {
      sseClients.delete(client);
    }
  }
}

setInterval(() => {
  for (const client of sseClients) {
    try {
      client.write(': ping\n\n');
    } catch {
      sseClients.delete(client);
    }
  }
}, 25_000).unref();

// Auth & RBAC middlewares
function requireAuth(req: AuthenticatedRequest, res: Response, next: NextFunction): void {
  const session = getValidSession(req);
  if (!session) {
    res.status(401).json({ error: 'Unauthorized' });
    return;
  }
  req.session = session;
  next();
}

function requireRole(...roles: UserRole[]) {
  return (req: AuthenticatedRequest, res: Response, next: NextFunction): void => {
    const session = req.session;
    if (!session || !roles.includes(session.role)) {
      res.status(403).json({ error: 'คุณไม่มีสิทธิ์ในการดำเนินการนี้' });
      return;
    }
    next();
  };
}

function getEmployeesForRole(role?: UserRole): Record<string, EmployeeRecord> {
  if (role === 'admin' || role === 'editor') {
    return db.employees;
  }
  const visible: Record<string, EmployeeRecord> = {};
  for (const [id, emp] of Object.entries(db.employees)) {
    if (emp && !emp.hidden) {
      visible[id] = emp;
    }
  }
  return visible;
}

const MENU_PAGE_KEYS = ['dashboard', 'employees', 'expire', 'logs', 'users', 'company'] as const;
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
  for (const page of MENU_PAGE_KEYS) {
    if (src && Array.isArray(src[page])) {
      const list = src[page] as unknown[];
      out[page] = MENU_ROLE_ORDER.filter((r) => list.includes(r));
    } else {
      out[page] = [...DEFAULT_MENU_PERMISSIONS[page]];
    }
  }
  if (!out.users.includes('admin')) {
    out.users.unshift('admin');
  }
  return out;
}

function getAllDataPayload(role?: UserRole) {
  return {
    employees: getEmployeesForRole(role),
    lists: db.lists,
    logs: db.logs,
    users: getSanitizedUsersMap(db.users),
    menuPermissions: sanitizeMenuPermissions(db.menuPermissions),
  };
}

const app = express();
app.disable('x-powered-by');
app.use(express.json({ limit: '10mb' }));

// Security headers for API responses
app.use((_req, res, next) => {
  res.setHeader('X-Content-Type-Options', 'nosniff');
  res.setHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
  next();
});

// Public auth status
app.get('/api/auth/status', (_req, res) => {
  res.json({
    needsSetup: needsInitialSetup(),
    envAdminConfigured: Boolean(getEnvAdminPassword()),
  });
});

// Public read-only expire check endpoint (active employees only, minimal fields)
app.get('/api/public/expire', (_req, res) => {
  const publicEmployees = Object.values(db.employees)
    .filter((emp) => emp && !emp.deleted && !emp.hidden)
    .map((emp) => ({
      en: String(emp.en ?? emp.EN ?? ''),
      name: String(emp.name ?? ''),
      picture: sanitizeUrl(emp.picture),
      group: String(emp.group ?? ''),
      position: String(emp.position ?? ''),
      supervisor: String(emp.supervisor ?? ''),
      line: String(emp.line ?? emp.Line ?? ''),
      site: String(emp.site ?? ''),
      recertify: String(emp.recertify ?? ''),
      expire: String(emp.expire ?? ''),
    }));
  res.json({
    version: Date.now(),
    employees: publicEmployees,
  });
});

interface StoredLogo {
  mime: 'image/png' | 'image/jpeg' | 'image/gif' | 'image/webp';
  data: string;
  version: number;
}

function readStoredLogo(): StoredLogo | null {
  try {
    if (!fs.existsSync(LOGO_FILE)) return null;
    const raw = fs.readFileSync(LOGO_FILE, 'utf8');
    const parsed = JSON.parse(raw) as Partial<StoredLogo>;
    const allowed = new Set(['image/png', 'image/jpeg', 'image/gif', 'image/webp']);
    if (!parsed || typeof parsed.data !== 'string' || typeof parsed.mime !== 'string' || !allowed.has(parsed.mime)) {
      return null;
    }
    return {
      mime: parsed.mime as StoredLogo['mime'],
      data: parsed.data,
      version: typeof parsed.version === 'number' ? parsed.version : 0,
    };
  } catch {
    return null;
  }
}

app.get('/api/logo/info', (_req, res) => {
  const logo = readStoredLogo();
  if (!logo) {
    res.json({ custom: false, url: DEFAULT_LOGO_URL });
    return;
  }
  res.json({ custom: true, url: `/api/logo?v=${logo.version}`, version: logo.version });
});

app.get('/api/logo', (req, res) => {
  const logo = readStoredLogo();
  if (!logo) {
    res.redirect(302, DEFAULT_LOGO_URL);
    return;
  }
  const etag = `"${crypto.createHash('md5').update(logo.data).digest('hex')}"`;
  res.setHeader('Cache-Control', 'public, max-age=86400');
  res.setHeader('ETag', etag);
  res.setHeader('X-Content-Type-Options', 'nosniff');
  if (req.headers['if-none-match'] === etag) {
    res.status(304).end();
    return;
  }
  const bin = Buffer.from(logo.data, 'base64');
  res.setHeader('Content-Type', logo.mime);
  res.setHeader('Content-Length', String(bin.length));
  res.send(bin);
});

app.post('/api/logo/upload', requireAuth, requireRole('admin'), async (req: AuthenticatedRequest, res) => {
  try {
    const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
    const dataUrl = typeof body.dataUrl === 'string' ? body.dataUrl.trim() : '';
    const match = dataUrl.match(/^data:image\/(png|jpeg|jpg|gif|webp);base64,(.+)$/is);
    if (!match) {
      res.status(400).json({ error: 'รองรับเฉพาะไฟล์ภาพ PNG, JPG, GIF หรือ WebP เท่านั้น' });
      return;
    }
    const b64 = match[2].replace(/\s+/g, '');
    if (!b64 || !/^[A-Za-z0-9+/=]+$/.test(b64)) {
      res.status(400).json({ error: 'ข้อมูลรูปภาพไม่ถูกต้อง' });
      return;
    }
    const bin = Buffer.from(b64, 'base64');
    if (bin.length < 16) {
      res.status(400).json({ error: 'ข้อมูลรูปภาพไม่ถูกต้อง' });
      return;
    }
    if (bin.length > 524288) {
      res.status(400).json({ error: 'ขนาดรูปภาพต้องไม่เกิน 512 KB' });
      return;
    }
    let detectedMime: StoredLogo['mime'] | null = null;
    if (bin.subarray(0, 8).equals(Buffer.from([0x89, 0x50, 0x4e, 0x47, 0x0d, 0x0a, 0x1a, 0x0a]))) {
      detectedMime = 'image/png';
    } else if (bin[0] === 0xff && bin[1] === 0xd8 && bin[2] === 0xff) {
      detectedMime = 'image/jpeg';
    } else if (bin.subarray(0, 6).toString('ascii') === 'GIF87a' || bin.subarray(0, 6).toString('ascii') === 'GIF89a') {
      detectedMime = 'image/gif';
    } else if (bin.length >= 12 && bin.subarray(0, 4).toString('ascii') === 'RIFF' && bin.subarray(8, 12).toString('ascii') === 'WEBP') {
      detectedMime = 'image/webp';
    }
    if (!detectedMime) {
      res.status(400).json({ error: 'ไฟล์ที่อัปโหลดไม่ใช่รูปภาพ PNG, JPG, GIF หรือ WebP ที่ถูกต้อง' });
      return;
    }
    if (!fs.existsSync(DATA_DIR)) {
      fs.mkdirSync(DATA_DIR, { recursive: true });
    }
    const version = Date.now();
    const record: StoredLogo = {
      mime: detectedMime,
      data: bin.toString('base64'),
      version,
    };
    fs.writeFileSync(LOGO_FILE, JSON.stringify(record), 'utf8');
    addLog('LOGO_UPDATE', req.session!.username, { mime: detectedMime, sizeKB: Math.ceil(bin.length / 1024) });
    await persistDatabase();
    broadcastChange(['logs']);
    res.json({ ok: true, url: `/api/logo?v=${version}`, version });
  } catch (err) {
    console.error('Logo upload error:', err);
    res.status(500).json({ error: 'ไม่สามารถบันทึกไฟล์โลโก้ได้' });
  }
});

app.post('/api/logo/reset', requireAuth, requireRole('admin'), async (req: AuthenticatedRequest, res) => {
  try {
    if (fs.existsSync(LOGO_FILE)) {
      fs.unlinkSync(LOGO_FILE);
    }
    addLog('LOGO_RESET', req.session!.username, { action: 'Reset logo to default' });
    await persistDatabase();
    broadcastChange(['logs']);
    res.json({ ok: true, url: DEFAULT_LOGO_URL });
  } catch (err) {
    console.error('Logo reset error:', err);
    res.status(500).json({ error: 'ไม่สามารถรีเซ็ตโลโก้ได้' });
  }
});

// One-time first-run admin setup
let setupLocked = false;
app.post('/api/auth/setup', async (req, res) => {
  if (setupLocked || !needsInitialSetup()) {
    res.status(403).json({ error: 'Initial setup is already completed.' });
    return;
  }
  setupLocked = true;
  try {
    const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
    const password = typeof body.password === 'string' ? body.password : '';
    const fullName = typeof body.fullName === 'string' && body.fullName.trim() ? body.fullName.trim() : 'Administrator';

    if (password.length < 6) {
      setupLocked = false;
      res.status(400).json({ error: 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร' });
      return;
    }

    const hashed = await hashPasswordScrypt(password);
    db.users.admin = {
      ...hashed,
      role: 'admin',
      fullName,
      profilePicture: '',
      createdAt: Date.now(),
    };
    addLog('LOGIN', 'admin', { note: 'Initial admin setup completed' });
    await persistDatabase();

    const token = createSession('admin', 'admin');
    res.status(201).json({
      token,
      user: sanitizeUserRecord('admin', db.users.admin),
      menuPermissions: sanitizeMenuPermissions(db.menuPermissions),
    });
  } catch (err) {
    setupLocked = false;
    console.error('Setup error:', err);
    res.status(500).json({ error: 'Failed to initialize admin account.' });
  }
});

// Login
app.post('/api/auth/login', async (req, res) => {
  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const username = typeof body.username === 'string' ? body.username.trim() : '';
  const password = typeof body.password === 'string' ? body.password : '';

  if (!username || !password || !isSafeUsername(username)) {
    res.status(400).json({ error: 'Invalid username or password' });
    return;
  }

  const throttleKey = `${req.ip || 'unknown'}:${username}`;
  if (!checkLoginThrottle(throttleKey)) {
    res.status(429).json({ error: 'Too many login attempts. Please wait a minute.' });
    return;
  }

  try {
    // Env ADMIN_PASSWORD always overrides any stored hash for admin
    if (username === 'admin' && getEnvAdminPassword()) {
      if (!verifyEnvAdminPassword(password)) {
        recordFailedLogin(throttleKey);
        res.status(401).json({ error: 'Invalid username or password' });
        return;
      }
      if (!db.users.admin) {
        db.users.admin = {
          role: 'admin',
          fullName: 'Administrator',
          profilePicture: '',
          createdAt: Date.now(),
        };
      }
      addLog('LOGIN', 'admin');
      await persistDatabase();
      const token = createSession('admin', 'admin');
      res.json({
        token,
        user: sanitizeUserRecord('admin', db.users.admin),
        menuPermissions: sanitizeMenuPermissions(db.menuPermissions),
      });
      return;
    }

    const userRecord = db.users[username];
    if (!userRecord) {
      recordFailedLogin(throttleKey);
      res.status(401).json({ error: 'Invalid username or password' });
      return;
    }

    const check = await verifyPassword(password, userRecord);
    if (!check.valid) {
      recordFailedLogin(throttleKey);
      res.status(401).json({ error: 'Invalid username or password' });
      return;
    }

    if (check.needsRehash) {
      const upgraded = await hashPasswordScrypt(password);
      userRecord.hash = upgraded.hash;
      userRecord.salt = upgraded.salt;
      userRecord.algo = upgraded.algo;
    }

    const role: UserRole = ALLOWED_ROLES.has(userRecord.role) ? userRecord.role : 'viewer';
    addLog('LOGIN', username);
    await persistDatabase();
    broadcastChange(['logs']);

    const token = createSession(username, role);
    res.json({
      token,
      user: sanitizeUserRecord(username, userRecord),
      menuPermissions: sanitizeMenuPermissions(db.menuPermissions),
    });
  } catch (err) {
    console.error('Login error:', err);
    res.status(500).json({ error: 'Internal server error' });
  }
});

// Logout
app.post('/api/auth/logout', requireAuth, async (req: AuthenticatedRequest, res) => {
  const token = extractBearerToken(req);
  const username = req.session?.username || '';
  if (token) sessions.delete(token);
  if (username) {
    addLog('LOGOUT', username);
    await persistDatabase();
    broadcastChange(['logs']);
  }
  res.json({ ok: true });
});

// Verify current session token on page reload
app.get('/api/auth/me', requireAuth, (req: AuthenticatedRequest, res) => {
  const username = req.session?.username || '';
  const record = username ? db.users[username] : undefined;
  if (!username || !record) {
    res.status(401).json({ error: 'Unauthorized' });
    return;
  }
  res.json({
    user: sanitizeUserRecord(username, record),
    menuPermissions: sanitizeMenuPermissions(db.menuPermissions),
  });
});

// Save per-user portal theme preference ('light' | 'dark')
app.post('/api/auth/theme', requireAuth, async (req: AuthenticatedRequest, res) => {
  const username = req.session?.username || '';
  const record = username ? db.users[username] : undefined;
  if (!username || !record) {
    res.status(401).json({ error: 'Unauthorized' });
    return;
  }
  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const theme = body.theme === 'dark' || body.theme === 'light' ? body.theme : '';
  if (!theme) {
    res.status(400).json({ error: 'Invalid theme value' });
    return;
  }
  record.theme = theme;
  await persistDatabase();
  res.json({ ok: true, theme });
});

// Real-time event stream (Bearer token header via fetch streaming)
app.get('/api/events', requireAuth, (req: AuthenticatedRequest, res) => {
  res.setHeader('Content-Type', 'text/event-stream; charset=utf-8');
  res.setHeader('Cache-Control', 'no-cache, no-transform');
  res.setHeader('Connection', 'keep-alive');
  res.setHeader('X-Accel-Buffering', 'no');
  res.flushHeaders?.();

  res.write(`event: connected\ndata: ${JSON.stringify({ user: req.session?.username })}\n\n`);
  sseClients.add(res);

  req.on('close', () => {
    sseClients.delete(res);
  });
});

// Fetch all data
app.get('/api/data', requireAuth, (req: AuthenticatedRequest, res) => {
  res.json(getAllDataPayload(req.session?.role));
});

app.get('/api/employees', requireAuth, (req: AuthenticatedRequest, res) => {
  res.json(getEmployeesForRole(req.session?.role));
});

app.get('/api/lists', requireAuth, (_req, res) => {
  res.json(db.lists);
});

app.get('/api/logs', requireAuth, (_req, res) => {
  res.json(db.logs);
});

app.get('/api/users', requireAuth, (_req, res) => {
  res.json(getSanitizedUsersMap(db.users));
});

app.post('/api/settings/menu-permissions', requireAuth, requireRole('admin'), async (req: AuthenticatedRequest, res) => {
  try {
    const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
    if (!body.menuPermissions || typeof body.menuPermissions !== 'object') {
      res.status(400).json({ error: 'ข้อมูลสิทธิ์เมนูไม่ถูกต้อง' });
      return;
    }
    const clean = sanitizeMenuPermissions(body.menuPermissions);
    db.menuPermissions = clean;
    addLog('MENU_PERMISSIONS', req.session!.username, { action: 'Updated menu visibility by level' });
    await persistDatabase();
    broadcastChange(['all']);
    res.json({ ok: true, menuPermissions: clean });
  } catch (err) {
    console.error('Menu permissions save error:', err);
    res.status(500).json({ error: 'ไม่สามารถบันทึกสิทธิ์เมนูได้' });
  }
});

// Exam cycle plans (6-month & yearly) with saved round history (Editor-only writes)
interface ExamCycleCourse {
  code: string;
  title: string;
  url: string;
  addedBy: string;
  addedAt: number;
}
interface ExamSnapshotCourse {
  code: string;
  title: string;
  url: string;
  status: 'passed' | 'failed' | 'not_taken';
  scorePercent: number | null;
  scoreRaw: string;
  displayDate: string;
}
interface ExamBlockConfig {
  id: string;
  label: string;
  kind: 'certify' | 'cycle' | 'builtin_cat';
  certifyCode: string;
  hidden: boolean;
}
interface ExamRoundHistory {
  id: string;
  cycle: string;
  cycleLabel?: string;
  roundLabel: string;
  note: string;
  savedBy: string;
  savedAt: number;
  summary: { total: number; passed: number; failed: number; notTaken: number };
  courses: ExamSnapshotCourse[];
}
interface ExamEmployeePlan {
  en: string;
  uid: string;
  user: string;
  active: Record<string, ExamCycleCourse[]>;
  history: ExamRoundHistory[];
  updatedBy: string;
  updatedAt: number;
}
interface ExamPlansStore {
  byEmployee: Record<string, ExamEmployeePlan>;
  blocks?: ExamBlockConfig[];
}

const DEFAULT_EXAM_BLOCKS: ExamBlockConfig[] = [
  { id: 'cert_YEAR', label: 'YEAR', kind: 'certify', certifyCode: 'YEAR', hidden: false },
  { id: 'cert_AUTO', label: 'AUTO', kind: 'certify', certifyCode: 'AUTO', hidden: false },
  { id: 'required', label: 'วิชาสอบประจำรอบ', kind: 'builtin_cat', certifyCode: '', hidden: true },
  { id: 'general', label: 'วิชาทั่วไป', kind: 'builtin_cat', certifyCode: '', hidden: true },
  { id: '6m', label: 'สอบรอบ 6 เดือน', kind: 'cycle', certifyCode: '', hidden: true },
  { id: '1y', label: 'สอบครบปี', kind: 'cycle', certifyCode: '', hidden: true },
];
const isValidExamBlockId = (id: unknown): id is string => {
  if (typeof id !== 'string') return false;
  if (id === '__proto__' || id === 'constructor' || id === 'prototype' || id === 'all') return false;
  return /^[a-zA-Z0-9_-]{1,48}$/.test(id);
};
function sanitizeExamBlocks(raw: unknown): ExamBlockConfig[] {
  if (!Array.isArray(raw)) return DEFAULT_EXAM_BLOCKS.map((b) => ({ ...b }));
  const out: ExamBlockConfig[] = [];
  const seen = new Set<string>();
  for (const item of raw) {
    if (!item || typeof item !== 'object') continue;
    const it = item as Record<string, unknown>;
    const id = String(it.id ?? '').trim();
    if (!isValidExamBlockId(id) || seen.has(id)) continue;
    const label = cleanExamStr(it.label, 60);
    if (!label) continue;
    const kind: ExamBlockConfig['kind'] =
      it.kind === 'certify' || it.kind === 'cycle' || it.kind === 'builtin_cat' ? it.kind : 'certify';
    let certifyCode = cleanExamCode(it.certifyCode);
    if (kind === 'certify' && !certifyCode) certifyCode = cleanExamCode(id.replace(/^cert_/, ''));
    seen.add(id);
    out.push({ id, label, kind, certifyCode, hidden: Boolean(it.hidden) });
    if (out.length >= 30) break;
  }
  return out;
}
function getExamRecertifyTypes(): string[] {
  const list = Array.isArray(db.lists?.recertifyTypes) ? db.lists.recertifyTypes : DEFAULT_LISTS.recertifyTypes;
  const out: string[] = [];
  const seen = new Set<string>();
  for (const item of list) {
    const s = cleanExamStr(item, 40);
    if (s && !seen.has(s.toUpperCase())) {
      seen.add(s.toUpperCase());
      out.push(s);
    }
  }
  return out.length ? out : ['YEAR', 'AUTO', 'SECURE'];
}
function getExamBlocksFromStore(store: ExamPlansStore): ExamBlockConfig[] {
  return Array.isArray(store.blocks) ? sanitizeExamBlocks(store.blocks) : DEFAULT_EXAM_BLOCKS.map((b) => ({ ...b }));
}
function examCycleLabel(cycle: string, fallback: unknown, blocks: ExamBlockConfig[]): string {
  const fb = cleanExamStr(fallback, 80);
  if (fb) return fb;
  const found = blocks.find((b) => b.id === cycle);
  if (found) return found.label;
  if (cycle === '6m') return 'สอบรอบ 6 เดือน';
  if (cycle === '1y') return 'สอบครบปี';
  return cycle;
}

const cleanExamStr = (v: unknown, maxLen: number): string => {
  if (typeof v !== 'string' && typeof v !== 'number') return '';
  return String(v).trim().slice(0, maxLen);
};
const cleanExamCode = (v: unknown): string =>
  String(v ?? '').trim().toUpperCase().replace(/[^A-Z0-9._-]/g, '').slice(0, 64);
const cleanExamUrl = (v: unknown): string => {
  const s = String(v ?? '').trim();
  return /^https?:\/\/[A-Za-z0-9._~:/?#[\]@!$&'()*+,;=%-]+$/.test(s) ? s.slice(0, 500) : '';
};
const normExamEn = (v: unknown): string => {
  const s = String(v ?? '').trim().toUpperCase();
  if (!s || s === '-' || s === 'ไม่ระบุ' || s === 'N/A') return '';
  return s.replace(/[^A-Z0-9._-]/g, '').slice(0, 40);
};
const normExamUid = (v: unknown): string => {
  const s = String(v ?? '').trim();
  if (!s || s === '-' || s === 'N/A') return '';
  return s.replace(/[^A-Za-z0-9._-]/g, '').slice(0, 40);
};
const normExamEmpKey = (en: unknown, uid: unknown): string => {
  const cen = normExamEn(en);
  if (cen) return `EN:${cen}`;
  const cuid = normExamUid(uid);
  return cuid ? `UID:${cuid}` : '';
};
const emptyExamPlan = (en: unknown, uid: unknown, user: unknown): ExamEmployeePlan => ({
  en: normExamEn(en),
  uid: normExamUid(uid),
  user: cleanExamStr(user, 160),
  active: { '6m': [], '1y': [] },
  history: [],
  updatedBy: '',
  updatedAt: 0,
});
function loadExamPlans(): ExamPlansStore {
  try {
    if (!fs.existsSync(EXAM_PLANS_FILE)) return { byEmployee: {} };
    const parsed = JSON.parse(fs.readFileSync(EXAM_PLANS_FILE, 'utf8')) as Partial<ExamPlansStore>;
    return {
      byEmployee: parsed && parsed.byEmployee && typeof parsed.byEmployee === 'object' ? parsed.byEmployee : {},
      blocks: Array.isArray(parsed?.blocks) ? sanitizeExamBlocks(parsed.blocks) : undefined,
    };
  } catch {
    return { byEmployee: {} };
  }
}
function saveExamPlans(store: ExamPlansStore): void {
  if (!fs.existsSync(DATA_DIR)) fs.mkdirSync(DATA_DIR, { recursive: true });
  const tmpFile = path.resolve(DATA_DIR, `exam_plans.tmp.${process.pid}.${Date.now()}.json`);
  if (!tmpFile.startsWith(DATA_DIR + path.sep)) throw new Error('Invalid exam plans path.');
  fs.writeFileSync(tmpFile, JSON.stringify(store, null, 2), 'utf8');
  fs.renameSync(tmpFile, EXAM_PLANS_FILE);
}
function findExamPlanKey(store: ExamPlansStore, en: unknown, uid: unknown): string {
  const cen = normExamEn(en);
  const cuid = normExamUid(uid);
  if (cen && store.byEmployee[`EN:${cen}`]) return `EN:${cen}`;
  if (cuid && store.byEmployee[`UID:${cuid}`]) return `UID:${cuid}`;
  for (const [k, rec] of Object.entries(store.byEmployee)) {
    if (!rec || typeof rec !== 'object') continue;
    if (cen && normExamEn(rec.en) === cen) return k;
    if (cuid && normExamUid(rec.uid) === cuid) return k;
  }
  return '';
}
function sanitizeExamCourses(raw: unknown, username: string): ExamCycleCourse[] {
  if (!Array.isArray(raw)) return [];
  const out: ExamCycleCourse[] = [];
  const seen = new Set<string>();
  const now = Date.now();
  for (const item of raw) {
    if (!item || typeof item !== 'object') continue;
    const it = item as Record<string, unknown>;
    const code = cleanExamCode(it.code);
    if (!code || seen.has(code)) continue;
    seen.add(code);
    out.push({
      code,
      title: cleanExamStr(it.title, 280),
      url: cleanExamUrl(it.url),
      addedBy: cleanExamStr(it.addedBy, 60) || username,
      addedAt: typeof it.addedAt === 'number' && Number.isFinite(it.addedAt) ? it.addedAt : now,
    });
    if (out.length >= 200) break;
  }
  return out;
}
function sanitizeExamSnapshotCourses(raw: unknown): ExamSnapshotCourse[] {
  if (!Array.isArray(raw)) return [];
  const out: ExamSnapshotCourse[] = [];
  const seen = new Set<string>();
  for (const item of raw) {
    if (!item || typeof item !== 'object') continue;
    const it = item as Record<string, unknown>;
    const code = cleanExamCode(it.code);
    if (!code || seen.has(code)) continue;
    seen.add(code);
    const st = it.status === 'passed' || it.status === 'failed' || it.status === 'not_taken' ? it.status : 'not_taken';
    const pct =
      typeof it.scorePercent === 'number' && Number.isFinite(it.scorePercent) && it.scorePercent >= 0 && it.scorePercent <= 100
        ? Math.round(it.scorePercent * 100) / 100
        : null;
    out.push({
      code,
      title: cleanExamStr(it.title, 280),
      url: cleanExamUrl(it.url),
      status: st,
      scorePercent: pct,
      scoreRaw: cleanExamStr(it.scoreRaw, 60) || '-',
      displayDate: cleanExamStr(it.displayDate, 120) || '-',
    });
    if (out.length >= 200) break;
  }
  return out;
}
function normalizeExamPlanOut(rec: ExamEmployeePlan | undefined): ExamEmployeePlan {
  if (!rec) return emptyExamPlan('', '', '');
  const active: Record<string, ExamCycleCourse[]> = {};
  if (rec.active && typeof rec.active === 'object') {
    for (const [k, v] of Object.entries(rec.active)) {
      if (!isValidExamBlockId(k)) continue;
      active[k] = Array.isArray(v) ? v : [];
    }
  }
  if (!Array.isArray(active['6m'])) active['6m'] = [];
  if (!Array.isArray(active['1y'])) active['1y'] = [];
  return {
    en: rec.en || '',
    uid: rec.uid || '',
    user: rec.user || '',
    active,
    history: Array.isArray(rec.history) ? rec.history : [],
    updatedBy: rec.updatedBy || '',
    updatedAt: rec.updatedAt || 0,
  };
}

app.get('/api/exam-plans', (req, res) => {
  const en = req.query.en;
  const uid = req.query.uid;
  const store = loadExamPlans();
  const blocks = getExamBlocksFromStore(store);
  const recertifyTypes = getExamRecertifyTypes();
  const key = findExamPlanKey(store, en, uid);
  const plan = key ? normalizeExamPlanOut(store.byEmployee[key]) : emptyExamPlan(en, uid, '');
  res.json({ ok: true, plan, blocks, recertifyTypes });
});

app.post('/api/exam-plans/blocks/save', requireAuth, requireRole('admin', 'editor'), async (req: AuthenticatedRequest, res) => {
  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  if (!Array.isArray(body.blocks)) {
    res.status(400).json({ error: 'ข้อมูลรายการบล็อคไม่ถูกต้อง' });
    return;
  }
  const cleanBlocks = sanitizeExamBlocks(body.blocks);
  const store = loadExamPlans();
  store.blocks = cleanBlocks;
  saveExamPlans(store);
  addLog('EXAM_BLOCKS_SAVE', req.session!.username, { blockCount: cleanBlocks.length });
  await persistDatabase();
  res.json({ ok: true, blocks: cleanBlocks, recertifyTypes: getExamRecertifyTypes() });
});

app.post('/api/exam-plans/save', requireAuth, requireRole('admin', 'editor'), async (req: AuthenticatedRequest, res) => {
  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const cycle = typeof body.cycle === 'string' ? body.cycle.trim() : '';
  if (!isValidExamBlockId(cycle)) {
    res.status(400).json({ error: 'รหัสบล็อค/รอบการสอบไม่ถูกต้อง' });
    return;
  }
  const empKey = normExamEmpKey(body.en, body.uid);
  if (!empKey) {
    res.status(400).json({ error: 'ไม่พบรหัสพนักงาน (EN/UID) สำหรับบันทึกรายวิชา' });
    return;
  }
  const store = loadExamPlans();
  const blocks = getExamBlocksFromStore(store);
  const existingKey = findExamPlanKey(store, body.en, body.uid);
  const rec = existingKey ? normalizeExamPlanOut(store.byEmployee[existingKey]) : emptyExamPlan(body.en, body.uid, body.user);
  if (existingKey && existingKey !== empKey) delete store.byEmployee[existingKey];
  if (normExamEn(body.en)) rec.en = normExamEn(body.en);
  if (normExamUid(body.uid)) rec.uid = normExamUid(body.uid);
  if (cleanExamStr(body.user, 160)) rec.user = cleanExamStr(body.user, 160);
  const cleanCourses = sanitizeExamCourses(body.courses, req.session!.username);
  rec.active[cycle] = cleanCourses;
  rec.updatedBy = req.session!.username;
  rec.updatedAt = Date.now();
  store.byEmployee[empKey] = rec;
  saveExamPlans(store);
  addLog('EXAM_PLAN_SAVE', req.session!.username, {
    employee: rec.en || rec.uid,
    name: rec.user,
    cycle: examCycleLabel(cycle, body.cycleLabel, blocks),
    courseCount: cleanCourses.length,
  });
  await persistDatabase();
  res.json({ ok: true, plan: rec });
});

app.post('/api/exam-plans/archive', requireAuth, requireRole('admin', 'editor'), async (req: AuthenticatedRequest, res) => {
  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const cycle = typeof body.cycle === 'string' ? body.cycle.trim() : '';
  if (!isValidExamBlockId(cycle)) {
    res.status(400).json({ error: 'รหัสบล็อค/รอบการสอบไม่ถูกต้อง' });
    return;
  }
  const empKey = normExamEmpKey(body.en, body.uid);
  if (!empKey) {
    res.status(400).json({ error: 'ไม่พบรหัสพนักงาน (EN/UID) สำหรับบันทึกประวัติ' });
    return;
  }
  const roundLabel = cleanExamStr(body.roundLabel, 160);
  if (!roundLabel) {
    res.status(400).json({ error: 'กรุณาระบุชื่อรอบการสอบ' });
    return;
  }
  const snapCourses = sanitizeExamSnapshotCourses(body.courses);
  if (snapCourses.length === 0) {
    res.status(400).json({ error: 'ยังไม่มีรายวิชาในรอบนี้สำหรับบันทึกเป็นประวัติ' });
    return;
  }
  const summary = {
    total: snapCourses.length,
    passed: snapCourses.filter((c) => c.status === 'passed').length,
    failed: snapCourses.filter((c) => c.status === 'failed').length,
    notTaken: snapCourses.filter((c) => c.status === 'not_taken').length,
  };
  const store = loadExamPlans();
  const blocks = getExamBlocksFromStore(store);
  const label = examCycleLabel(cycle, body.cycleLabel, blocks);
  const existingKey = findExamPlanKey(store, body.en, body.uid);
  const rec = existingKey ? normalizeExamPlanOut(store.byEmployee[existingKey]) : emptyExamPlan(body.en, body.uid, body.user);
  if (existingKey && existingKey !== empKey) delete store.byEmployee[existingKey];
  if (normExamEn(body.en)) rec.en = normExamEn(body.en);
  if (normExamUid(body.uid)) rec.uid = normExamUid(body.uid);
  if (cleanExamStr(body.user, 160)) rec.user = cleanExamStr(body.user, 160);
  const entry: ExamRoundHistory = {
    id: generateId('rnd'),
    cycle,
    cycleLabel: label,
    roundLabel,
    note: cleanExamStr(body.note, 500),
    savedBy: req.session!.username,
    savedAt: Date.now(),
    summary,
    courses: snapCourses,
  };
  rec.history.unshift(entry);
  if (rec.history.length > 50) rec.history = rec.history.slice(0, 50);
  rec.updatedBy = req.session!.username;
  rec.updatedAt = Date.now();
  store.byEmployee[empKey] = rec;
  saveExamPlans(store);
  addLog('EXAM_PLAN_ROUND_SAVE', req.session!.username, {
    employee: rec.en || rec.uid,
    name: rec.user,
    cycle: label,
    roundLabel,
    courseCount: snapCourses.length,
  });
  await persistDatabase();
  res.json({ ok: true, entry, plan: rec });
});

app.post('/api/exam-plans/history/delete', requireAuth, requireRole('admin', 'editor'), async (req: AuthenticatedRequest, res) => {
  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const historyId = cleanExamStr(body.historyId, 80);
  if (!historyId) {
    res.status(400).json({ error: 'ไม่พบรหัสประวัติรอบการสอบที่ต้องการลบ' });
    return;
  }
  const store = loadExamPlans();
  const key = findExamPlanKey(store, body.en, body.uid);
  if (!key || !store.byEmployee[key]) {
    res.status(404).json({ error: 'ไม่พบข้อมูลแผนการสอบของพนักงานนี้' });
    return;
  }
  const rec = normalizeExamPlanOut(store.byEmployee[key]);
  const removed = rec.history.find((h) => h.id === historyId);
  if (!removed) {
    res.status(404).json({ error: 'ไม่พบประวัติรอบการสอบที่ต้องการลบ' });
    return;
  }
  rec.history = rec.history.filter((h) => h.id !== historyId);
  rec.updatedBy = req.session!.username;
  rec.updatedAt = Date.now();
  store.byEmployee[key] = rec;
  saveExamPlans(store);
  addLog('EXAM_PLAN_ROUND_DELETE', req.session!.username, {
    employee: rec.en || rec.uid,
    roundLabel: removed.roundLabel || historyId,
  });
  await persistDatabase();
  res.json({ ok: true, plan: rec });
});

app.post('/api/exam-plans/attempt-clean-log', requireAuth, requireRole('admin', 'editor'), async (req: AuthenticatedRequest, res) => {
  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const en = cleanExamStr(body.en, 40).toUpperCase();
  const uid = cleanExamStr(body.uid, 40);
  const userName = cleanExamStr(body.user, 160);
  const courseCode = cleanExamStr(body.courseCode, 40).toUpperCase();
  const quizIdRaw = cleanExamStr(body.quizId, 24);
  const quizId = /^\d{1,12}$/.test(quizIdRaw) ? quizIdRaw : '';
  const certify = cleanExamStr(body.certify, 48).toUpperCase();
  const cleanMode = cleanExamStr(body.mode, 32) === 'manual_log' ? 'manual_log' : 'moodle_form_submit';
  const note = cleanExamStr(body.note, 300);
  const rawIds = Array.isArray(body.attemptIds) ? body.attemptIds : [];
  const attemptIds = Array.from(
    new Set(rawIds.map((x) => cleanExamStr(x, 48)).filter(Boolean)),
  ).slice(0, 100);

  if (!en && !uid && !quizId && attemptIds.length === 0) {
    res.status(400).json({ error: 'กรุณาระบุข้อมูลพนักงาน รหัสแบบทดสอบ หรือรายการที่ลบอย่างน้อย 1 รายการ' });
    return;
  }

  const empLabel = en || (uid ? `UID:${uid}` : userName || '-');
  const log = addLog('EXAM_ATTEMPT_CLEAN', req.session!.username, {
    employee: empLabel,
    EN: en,
    uid,
    name: userName,
    certify,
    courseCode,
    quizId,
    attemptCount: attemptIds.length,
    attemptIds: attemptIds.slice(0, 20).join(', '),
    mode: cleanMode,
    note,
  });
  await persistDatabase();
  res.json({ ok: true, savedAt: Date.now(), log });
});

// Company employee directory (live MySQL lookup runs on utlnet PHP 4 server)
app.get('/api/company-employees', requireAuth, (_req, res) => {
  res.status(503).json({
    error:
      'การดึงข้อมูลพนักงานบริษัทแบบเรียลไทม์ต้องรันผ่าน PHP 4 บนเซิร์ฟเวอร์ utlnet (วางไฟล์ dbconnect.php ในโฟลเดอร์ php4-utlnet/)',
    setupRequired: true,
  });
});

app.get('/api/company-employees/lookup', requireAuth, (_req, res) => {
  res.status(503).json({
    error:
      'การดึงข้อมูลพนักงานบริษัทอัตโนมัติต้องรันผ่าน PHP 4 บนเซิร์ฟเวอร์ utlnet (วางไฟล์ dbconnect.php ในโฟลเดอร์ php4-utlnet/)',
    setupRequired: true,
  });
});

app.post('/api/company-employees/positions', requireAuth, (_req, res) => {
  res.status(503).json({
    error:
      'การซิงค์ข้อมูลพนักงาน (EN, Name, Group, Position, Supervisor) จากฐานข้อมูลพนักงานบริษัทต้องรันผ่าน PHP 4 บนเซิร์ฟเวอร์ utlnet (วางไฟล์ dbconnect.php ในโฟลเดอร์ php4-utlnet/)',
    setupRequired: true,
  });
});

app.get('/api/company-employees/subordinates', requireAuth, (_req, res) => {
  res.status(503).json({
    error:
      'การดึงรายชื่อลูกน้องกำกับดูแลจากฐานข้อมูลพนักงานบริษัทต้องรันผ่าน PHP 4 บนเซิร์ฟเวอร์ utlnet (วางไฟล์ dbconnect.php ในโฟลเดอร์ php4-utlnet/)',
    setupRequired: true,
  });
});

// Manual refresh audit log
app.post('/api/refresh-log', requireAuth, requireRole('admin', 'editor'), async (req: AuthenticatedRequest, res) => {
  addLog('DATA_UPDATE', req.session!.username, { action: 'Manual data refresh' });
  await persistDatabase();
  broadcastChange(['logs']);
  res.json({ ok: true, ...getAllDataPayload(req.session?.role) });
});

// Add employee
app.post('/api/employees', requireAuth, requireRole('admin', 'editor'), async (req: AuthenticatedRequest, res) => {
  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const employee = cleanEmployeeInput(body);
  if (!employee) {
    res.status(400).json({ error: 'กรุณากรอกข้อมูลพนักงานให้ครบถ้วน' });
    return;
  }

  const id = generateId('emp');
  db.employees[id] = employee;
  addLog('ADD', req.session!.username, {
    employee: employee.name,
    EN: employee.en,
  });

  await persistDatabase();
  broadcastChange(['employees', 'logs']);
  res.status(201).json({ id, employee });
});

// Edit employee
app.put('/api/employees/:id', requireAuth, requireRole('admin', 'editor'), async (req: AuthenticatedRequest, res) => {
  const id = String(req.params.id || '');
  if (!isSafeKey(id) || !db.employees[id]) {
    res.status(404).json({ error: 'Employee not found' });
    return;
  }

  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const employee = cleanEmployeeInput(body);
  if (!employee) {
    res.status(400).json({ error: 'กรุณากรอกข้อมูลพนักงานให้ครบถ้วน' });
    return;
  }

  const oldData = db.employees[id] as unknown as Record<string, unknown>;
  const newData = employee as unknown as Record<string, unknown>;
  const changes: Record<string, LogChange> = {};
  const fieldsToCompare = ['en', 'name', 'group', 'position', 'supervisor', 'line', 'site', 'recertify', 'doh', 'expire', 'picture'];

  for (const field of fieldsToCompare) {
    const oldVal = String(oldData[field] ?? oldData[field.toUpperCase()] ?? '');
    const newVal = String(newData[field] ?? '');
    if (oldVal !== newVal) {
      changes[field] = { from: oldVal, to: newVal };
    }
  }

  employee.deleted = Boolean(oldData.deleted);
  employee.hidden = Boolean(oldData.hidden);
  db.employees[id] = employee;
  addLog(
    'EDIT',
    req.session!.username,
    { employee: employee.name, EN: employee.en },
    Object.keys(changes).length > 0 ? changes : undefined,
  );

  await persistDatabase();
  broadcastChange(['employees', 'logs']);
  res.json({ id, employee });
});

// Hide / unhide employee (editor/admin only)
app.post('/api/employees/:id/hide', requireAuth, requireRole('admin', 'editor'), async (req: AuthenticatedRequest, res) => {
  const id = String(req.params.id || '');
  const emp = isSafeKey(id) ? db.employees[id] : undefined;
  if (!emp) {
    res.status(404).json({ error: 'Employee not found' });
    return;
  }

  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const nextHidden = typeof body.hidden === 'boolean' ? body.hidden : !Boolean(emp.hidden);
  emp.hidden = nextHidden;
  emp.updatedAt = Date.now();
  addLog(nextHidden ? 'HIDE' : 'UNHIDE', req.session!.username, { employee: emp.name, EN: emp.en || emp.EN });

  await persistDatabase();
  broadcastChange(['employees', 'logs']);
  res.json({ ok: true, id, hidden: nextHidden });
});

// Soft delete employee
app.post('/api/employees/:id/delete', requireAuth, requireRole('admin', 'editor'), async (req: AuthenticatedRequest, res) => {
  const id = String(req.params.id || '');
  const emp = isSafeKey(id) ? db.employees[id] : undefined;
  if (!emp) {
    res.status(404).json({ error: 'Employee not found' });
    return;
  }

  emp.deleted = true;
  emp.updatedAt = Date.now();
  addLog('DELETE', req.session!.username, { employee: emp.name, EN: emp.en || emp.EN });

  await persistDatabase();
  broadcastChange(['employees', 'logs']);
  res.json({ ok: true });
});

// Restore employee
app.post('/api/employees/:id/restore', requireAuth, requireRole('admin', 'editor'), async (req: AuthenticatedRequest, res) => {
  const id = String(req.params.id || '');
  const emp = isSafeKey(id) ? db.employees[id] : undefined;
  if (!emp) {
    res.status(404).json({ error: 'Employee not found' });
    return;
  }

  emp.deleted = false;
  emp.updatedAt = Date.now();
  addLog('RESTORE', req.session!.username, { employee: emp.name, EN: emp.en || emp.EN });

  await persistDatabase();
  broadcastChange(['employees', 'logs']);
  res.json({ ok: true });
});

// Permanent delete employee
app.delete('/api/employees/:id', requireAuth, requireRole('admin', 'editor'), async (req: AuthenticatedRequest, res) => {
  const id = String(req.params.id || '');
  const emp = isSafeKey(id) ? db.employees[id] : undefined;
  if (!emp) {
    res.status(404).json({ error: 'Employee not found' });
    return;
  }

  delete db.employees[id];
  addLog('PERMANENT_DELETE', req.session!.username, { employee: emp.name, EN: emp.en || emp.EN });

  await persistDatabase();
  broadcastChange(['employees', 'logs']);
  res.json({ ok: true });
});

function parseLocalYmd(value: unknown): { year: number; month: number; day: number; ymd: string } | null {
  if (typeof value !== 'string') return null;
  const trimmed = value.trim();
  const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(trimmed);
  if (!match) return null;
  const year = Number(match[1]);
  const month = Number(match[2]);
  const day = Number(match[3]);
  if (year < 2000 || year > 2100 || month < 1 || month > 12 || day < 1 || day > 31) return null;
  const d = new Date(year, month - 1, day);
  if (d.getFullYear() !== year || d.getMonth() !== month - 1 || d.getDate() !== day) return null;
  const ymd = `${String(year).padStart(4, '0')}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
  return { year, month, day, ymd };
}

function formatLocalYmd(ms: number): string {
  const d = new Date(ms);
  return `${String(d.getFullYear()).padStart(4, '0')}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
}

// Delete logs by month / week / day / custom date range (admin only)
app.post('/api/logs/delete-by-month', requireAuth, requireRole('admin'), async (req: AuthenticatedRequest, res) => {
  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const mode = typeof body.mode === 'string' ? body.mode.trim() : 'month';
  let periodLabel = '';
  let rangeFrom = '';
  let rangeTo = '';
  let targetYear = 0;
  let targetMonth = 0;

  if (mode === 'month') {
    const year = Number(body.year);
    const month = Number(body.month);
    if (!Number.isInteger(year) || year < 2000 || year > 2100 || !Number.isInteger(month) || month < 1 || month > 12) {
      res.status(400).json({ error: 'Invalid year or month' });
      return;
    }
    const monthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    targetYear = year;
    targetMonth = month;
    periodLabel = `${monthNames[month]} ${year}`;
  } else if (mode === 'day') {
    const parsed = parseLocalYmd(body.date);
    if (!parsed) {
      res.status(400).json({ error: 'Invalid date' });
      return;
    }
    rangeFrom = parsed.ymd;
    rangeTo = parsed.ymd;
    periodLabel = parsed.ymd;
  } else if (mode === 'week') {
    const parsed = parseLocalYmd(body.date);
    if (!parsed) {
      res.status(400).json({ error: 'Invalid week date' });
      return;
    }
    const base = new Date(parsed.year, parsed.month - 1, parsed.day, 12, 0, 0);
    const dow = base.getDay();
    const diffToMon = dow === 0 ? -6 : 1 - dow;
    const mon = new Date(parsed.year, parsed.month - 1, parsed.day + diffToMon, 12, 0, 0);
    const sun = new Date(parsed.year, parsed.month - 1, parsed.day + diffToMon + 6, 12, 0, 0);
    rangeFrom = formatLocalYmd(mon.getTime());
    rangeTo = formatLocalYmd(sun.getTime());
    periodLabel = `${rangeFrom} to ${rangeTo} (Week)`;
  } else if (mode === 'range') {
    const fromP = parseLocalYmd(body.dateFrom);
    const toP = parseLocalYmd(body.dateTo);
    if (!fromP || !toP) {
      res.status(400).json({ error: 'Invalid date range' });
      return;
    }
    if (fromP.ymd > toP.ymd) {
      res.status(400).json({ error: 'Start date must be before or equal to end date' });
      return;
    }
    rangeFrom = fromP.ymd;
    rangeTo = toP.ymd;
    periodLabel = `${rangeFrom} to ${rangeTo}`;
  } else {
    res.status(400).json({ error: 'Invalid delete mode' });
    return;
  }

  let deletedCount = 0;

  for (const [logId, log] of Object.entries(db.logs)) {
    if (!log || !log.at) continue;
    if (mode === 'month') {
      const d = new Date(log.at);
      if (d.getFullYear() === targetYear && d.getMonth() + 1 === targetMonth) {
        delete db.logs[logId];
        deletedCount += 1;
      }
    } else {
      const logYmd = formatLocalYmd(log.at);
      if (logYmd >= rangeFrom && logYmd <= rangeTo) {
        delete db.logs[logId];
        deletedCount += 1;
      }
    }
  }

  addLog('DELETE_LOGS', req.session!.username, {
    period: periodLabel,
    mode,
    count: deletedCount,
  });

  await persistDatabase();
  broadcastChange(['logs']);
  res.json({ ok: true, count: deletedCount, period: periodLabel });
});

// User management (admin only)
app.post('/api/users', requireAuth, requireRole('admin'), async (req: AuthenticatedRequest, res) => {
  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const username = typeof body.username === 'string' ? body.username.trim() : '';
  const password = typeof body.password === 'string' ? body.password : '';
  const role = typeof body.role === 'string' ? (body.role as UserRole) : ('' as UserRole);
  const fullName = typeof body.fullName === 'string' ? body.fullName.trim() : '';
  const profilePicture = sanitizeUrl(body.profilePicture);

  if (!isSafeUsername(username)) {
    res.status(400).json({ error: 'Invalid username (use 2-50 letters, numbers, ., _, -)' });
    return;
  }
  if (db.users[username]) {
    res.status(409).json({ error: 'Username already exists' });
    return;
  }
  if (password.length < 4) {
    res.status(400).json({ error: 'Password must be at least 4 characters' });
    return;
  }
  if (!ALLOWED_ROLES.has(role)) {
    res.status(400).json({ error: 'Invalid role' });
    return;
  }

  const hashed = await hashPasswordScrypt(password);
  db.users[username] = {
    ...hashed,
    role,
    fullName,
    profilePicture,
    createdAt: Date.now(),
  };

  addLog('USER_ADD', req.session!.username, { username, role, fullName });
  await persistDatabase();
  broadcastChange(['users', 'logs']);
  res.status(201).json({ user: sanitizeUserRecord(username, db.users[username]) });
});

app.put('/api/users/:username', requireAuth, requireRole('admin'), async (req: AuthenticatedRequest, res) => {
  const username = String(req.params.username || '');
  if (!isSafeUsername(username) || !db.users[username]) {
    res.status(404).json({ error: 'User not found' });
    return;
  }

  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const password = typeof body.password === 'string' ? body.password : '';
  const role = typeof body.role === 'string' ? (body.role as UserRole) : db.users[username].role;
  const fullName = typeof body.fullName === 'string' ? body.fullName.trim() : (db.users[username].fullName || '');
  const profilePicture = body.profilePicture !== undefined ? sanitizeUrl(body.profilePicture) : (db.users[username].profilePicture || '');

  if (!ALLOWED_ROLES.has(role)) {
    res.status(400).json({ error: 'Invalid role' });
    return;
  }

  const existing = db.users[username];
  if (password.length > 0) {
    if (password.length < 4) {
      res.status(400).json({ error: 'Password must be at least 4 characters' });
      return;
    }
    const hashed = await hashPasswordScrypt(password);
    existing.hash = hashed.hash;
    existing.salt = hashed.salt;
    existing.algo = hashed.algo;
  }
  existing.role = username === 'admin' ? 'admin' : role;
  existing.fullName = fullName;
  existing.profilePicture = profilePicture;

  addLog('USER_ADD', req.session!.username, { username, role: existing.role, fullName });
  await persistDatabase();
  broadcastChange(['users', 'logs']);
  res.json({ user: sanitizeUserRecord(username, existing) });
});

app.delete('/api/users/:username', requireAuth, requireRole('admin'), async (req: AuthenticatedRequest, res) => {
  const username = String(req.params.username || '');
  if (!isSafeUsername(username) || !db.users[username]) {
    res.status(404).json({ error: 'User not found' });
    return;
  }
  if (username === 'admin') {
    res.status(400).json({ error: 'Cannot delete admin user' });
    return;
  }

  delete db.users[username];
  for (const [token, session] of sessions.entries()) {
    if (session.username === username) sessions.delete(token);
  }

  addLog('DELETE', req.session!.username, { username });
  await persistDatabase();
  broadcastChange(['users', 'logs']);
  res.json({ ok: true });
});

// Admin backup export & Firebase JSON import helpers
app.get('/api/admin/export', requireAuth, requireRole('admin'), (_req, res) => {
  const backup = {
    exportedAt: new Date().toISOString(),
    employees: db.employees,
    lists: db.lists,
    logs: db.logs,
    users: getSanitizedUsersMap(db.users),
  };
  res.setHeader('Content-Disposition', 'attachment; filename="recertify-backup.json"');
  res.json(backup);
});

app.post('/api/admin/import', requireAuth, requireRole('admin'), async (req: AuthenticatedRequest, res) => {
  const body = req.body && typeof req.body === 'object' ? (req.body as Record<string, unknown>) : {};
  const importedEmployees = body.employees;
  const importedDeletedEmployees = body.deletedEmployees;
  const importedLists = body.lists;
  const importedLogs = body.logs;
  const importedUsers = body.users;

  let employeesCount = 0;
  let deletedEmployeesCount = 0;
  let logsCount = 0;
  let usersCount = 0;

  if (importedEmployees && typeof importedEmployees === 'object' && !Array.isArray(importedEmployees)) {
    const nextEmployees: Record<string, EmployeeRecord> = {};
    for (const [id, rawEmp] of Object.entries(importedEmployees as Record<string, unknown>)) {
      if (!isSafeKey(id) || !rawEmp || typeof rawEmp !== 'object') continue;
      const e = rawEmp as Record<string, unknown>;
      nextEmployees[id] = {
        en: String(e.en ?? e.EN ?? '').trim().toUpperCase(),
        name: String(e.name ?? '').trim().toUpperCase(),
        picture: sanitizeUrl(e.picture),
        group: String(e.group ?? '').trim().toUpperCase(),
        position: String(e.position ?? '').trim().toUpperCase(),
        supervisor: String(e.supervisor ?? '').trim().toUpperCase(),
        line: String(e.line ?? e.Line ?? '').trim().toUpperCase(),
        site: String(e.site ?? '').trim().toUpperCase(),
        recertify: String(e.recertify ?? '').trim().toUpperCase(),
        doh: String(e.doh ?? e.dohEmploy ?? ''),
        expire: String(e.expire ?? ''),
        deleted: Boolean(e.deleted),
        hidden: Boolean(e.hidden),
        updatedAt: typeof e.updatedAt === 'number' ? e.updatedAt : Date.now(),
      };
      employeesCount += 1;
    }
    db.employees = nextEmployees;
  }

  if (importedDeletedEmployees && typeof importedDeletedEmployees === 'object' && !Array.isArray(importedDeletedEmployees)) {
    for (const [id, rawEmp] of Object.entries(importedDeletedEmployees as Record<string, unknown>)) {
      if (!isSafeKey(id) || db.employees[id] || !rawEmp || typeof rawEmp !== 'object') continue;
      const e = rawEmp as Record<string, unknown>;
      db.employees[id] = {
        en: String(e.en ?? e.EN ?? '').trim().toUpperCase(),
        name: String(e.name ?? '').trim().toUpperCase(),
        picture: sanitizeUrl(e.picture),
        group: String(e.group ?? '').trim().toUpperCase(),
        position: String(e.position ?? '').trim().toUpperCase(),
        supervisor: String(e.supervisor ?? '').trim().toUpperCase(),
        line: String(e.line ?? e.Line ?? '').trim().toUpperCase(),
        site: String(e.site ?? '').trim().toUpperCase(),
        recertify: String(e.recertify ?? '').trim().toUpperCase(),
        doh: String(e.doh ?? e.dohEmploy ?? ''),
        expire: String(e.expire ?? ''),
        deleted: true,
        updatedAt: typeof e.deletedAt === 'number' ? e.deletedAt : typeof e.updatedAt === 'number' ? e.updatedAt : Date.now(),
      };
      deletedEmployeesCount += 1;
    }
  }

  if (importedLists && typeof importedLists === 'object') {
    db.lists = normalizeLists(importedLists);
  }

  if (importedLogs && typeof importedLogs === 'object' && !Array.isArray(importedLogs)) {
    const nextLogs: Record<string, LogRecord> = {};
    for (const [id, rawLog] of Object.entries(importedLogs as Record<string, unknown>)) {
      if (!isSafeKey(id) || !rawLog || typeof rawLog !== 'object') continue;
      const l = rawLog as Record<string, unknown>;
      nextLogs[id] = {
        type: String(l.type ?? 'INFO'),
        by: String(l.by ?? 'system'),
        at: typeof l.at === 'number' ? l.at : Date.now(),
        ...(l.payload && typeof l.payload === 'object' ? { payload: l.payload as Record<string, unknown> } : {}),
        ...(l.changes && typeof l.changes === 'object' ? { changes: l.changes as Record<string, LogChange> } : {}),
      };
      logsCount += 1;
    }
    db.logs = nextLogs;
  }

  if (importedUsers && typeof importedUsers === 'object' && !Array.isArray(importedUsers)) {
    for (const [username, rawUser] of Object.entries(importedUsers as Record<string, unknown>)) {
      if (!isSafeUsername(username) || !rawUser || typeof rawUser !== 'object') continue;
      // Never overwrite current admin credentials during import
      if (username === 'admin' && db.users.admin?.hash) continue;
      const u = rawUser as Record<string, unknown>;
      const role: UserRole = ALLOWED_ROLES.has(u.role as UserRole) ? (u.role as UserRole) : 'viewer';
      if (typeof u.hash === 'string' && u.hash.length > 0) {
        db.users[username] = {
          hash: u.hash,
          salt: typeof u.salt === 'string' ? u.salt : undefined,
          algo: typeof u.salt === 'string' ? 'scrypt' : 'legacy-sha256',
          role,
          fullName: typeof u.fullName === 'string' ? u.fullName : '',
          profilePicture: sanitizeUrl(u.profilePicture),
          createdAt: typeof u.createdAt === 'number' ? u.createdAt : Date.now(),
        };
        usersCount += 1;
      }
    }
  }

  addLog('DATA_IMPORT', req.session!.username, {
    employees: employeesCount,
    deletedEmployees: deletedEmployeesCount,
    logs: logsCount,
    users: usersCount,
  });
  await persistDatabase();
  broadcastChange(['all']);
  res.json({
    ok: true,
    imported: {
      employees: employeesCount,
      deletedEmployees: deletedEmployeesCount,
      logs: logsCount,
      users: usersCount,
    },
  });
});

async function startServer(): Promise<void> {
  // Serve php4-utlnet/exam.php directly so the Exam icon button works in the Node.js preview too
  app.get('/exam.php', (_req, res) => {
    const examPath = path.resolve(process.cwd(), 'php4-utlnet', 'exam.php');
    if (!fs.existsSync(examPath)) {
      res.status(404).type('text/plain').send('exam.php not found');
      return;
    }
    const raw = fs.readFileSync(examPath, 'utf8');
    const logoInfo = readStoredLogo();
    const nodeLogoUrl = logoInfo ? `/api/logo?v=${logoInfo.version}` : DEFAULT_LOGO_URL;
    const html = raw
      .replace(/^\s*<\?php[\s\S]*?\?>\s*/, '')
      .replace(/<\?php\s+echo\s+htmlspecialchars\(\$logo_url,\s*ENT_QUOTES\);\s*\?>/g, nodeLogoUrl);
    res.setHeader('Content-Type', 'text/html; charset=utf-8');
    res.send(html);
  });

  app.get('/utl_moodle_bookmarklet.js', (_req, res) => {
    const bmPath = path.resolve(process.cwd(), 'php4-utlnet', 'utl_moodle_bookmarklet.js');
    if (!fs.existsSync(bmPath)) {
      res.status(404).type('text/plain').send('utl_moodle_bookmarklet.js not found');
      return;
    }
    res.setHeader('Content-Type', 'application/javascript; charset=utf-8');
    res.sendFile(bmPath);
  });

  if (IS_PROD && fs.existsSync(path.resolve(DIST_DIR, 'index.html'))) {
    app.use(express.static(DIST_DIR));
    app.get('*', (req, res, next) => {
      if (req.path.startsWith('/api/')) {
        next();
        return;
      }
      res.sendFile(path.resolve(DIST_DIR, 'index.html'));
    });
  } else {
    const { createServer: createViteServer } = await import('vite');
    const vite = await createViteServer({
      server: { middlewareMode: true },
      appType: 'spa',
    });
    app.use(vite.middlewares);
  }

  app.listen(PORT, HOST, () => {
    console.log(`Certification System 2.0 local server running at http://localhost:${PORT}`);
    console.log(`Local database file: ${DB_FILE}`);
    if (needsInitialSetup()) {
      console.log('First run detected: open the web page in your browser to set the initial admin password (or set ADMIN_PASSWORD in .env).');
    }
  });
}

startServer().catch((err) => {
  console.error('Failed to start server:', err);
  process.exit(1);
});

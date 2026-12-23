import fs from 'node:fs';
import path from 'node:path';

const FORBIDDEN_KEYS = new Set(['__proto__', 'constructor', 'prototype']);
const ALLOWED_ROLES = new Set(['admin', 'editor', 'viewer']);
const DEFAULT_LISTS = {
  groups: ['Production', 'Quality', 'Maintenance', 'Engineering', 'Safety'],
  positions: ['TECH', 'TCO'],
  lines: ['Line 1', 'Line 2', 'Line 3', 'Line 4', 'Line 5'],
  sites: ['Main Plant', 'Warehouse', 'Office'],
  recertifyTypes: ['YEAR', 'AUTO', 'SECURE'],
  supervisors: [],
};

function isSafeKey(key) {
  return (
    typeof key === 'string' &&
    key.length > 0 &&
    key.length <= 128 &&
    !FORBIDDEN_KEYS.has(key) &&
    !/[./\\#\$\[\]\x00-\x1f]/.test(key)
  );
}

function isSafeUsername(username) {
  return typeof username === 'string' && /^[a-zA-Z0-9._-]{2,50}$/.test(username) && !FORBIDDEN_KEYS.has(username);
}

function sanitizeUrl(url) {
  if (typeof url !== 'string') return '';
  const trimmed = url.trim();
  if (!trimmed) return '';
  if (trimmed.startsWith('data:image/svg+xml;base64,')) return trimmed;
  if (/^data:image\/(png|jpeg|jpg|gif|webp);base64,/i.test(trimmed)) return trimmed;
  try {
    const parsed = new URL(trimmed);
    return parsed.protocol === 'http:' || parsed.protocol === 'https:' ? parsed.toString() : '';
  } catch {
    return '';
  }
}

function normalizeEmployee(raw, forceDeleted = false) {
  return {
    en: String(raw.en ?? raw.EN ?? '').trim().toUpperCase(),
    name: String(raw.name ?? '').trim().toUpperCase(),
    picture: sanitizeUrl(raw.picture),
    group: String(raw.group ?? '').trim().toUpperCase(),
    position: String(raw.position ?? '').trim().toUpperCase(),
    supervisor: String(raw.supervisor ?? '').trim().toUpperCase(),
    line: String(raw.line ?? raw.Line ?? '').trim().toUpperCase(),
    site: String(raw.site ?? '').trim().toUpperCase(),
    recertify: String(raw.recertify ?? '').trim().toUpperCase(),
    doh: String(raw.doh ?? raw.dohEmploy ?? ''),
    expire: String(raw.expire ?? ''),
    deleted: forceDeleted ? true : Boolean(raw.deleted),
    updatedAt:
      typeof raw.updatedAt === 'number'
        ? raw.updatedAt
        : typeof raw.deletedAt === 'number'
          ? raw.deletedAt
          : Date.now(),
  };
}

function normalizeLists(raw) {
  const obj = raw && typeof raw === 'object' ? raw : {};
  const toArr = (v, fallback) =>
    Array.isArray(v) ? v.filter((item) => typeof item === 'string' && item.trim().length > 0) : [...fallback];
  return {
    groups: toArr(obj.groups, DEFAULT_LISTS.groups),
    positions: toArr(obj.positions, DEFAULT_LISTS.positions),
    lines: toArr(obj.lines, DEFAULT_LISTS.lines),
    sites: toArr(obj.sites, DEFAULT_LISTS.sites),
    recertifyTypes: toArr(obj.recertifyTypes, DEFAULT_LISTS.recertifyTypes),
    supervisors: toArr(obj.supervisors, DEFAULT_LISTS.supervisors),
  };
}

const inputArg = process.argv[2];
if (!inputArg) {
  console.error('Usage: node scripts/import-firebase.mjs <path-to-firebase-export.json>');
  process.exit(1);
}

const inputPath = path.resolve(process.cwd(), inputArg);
if (!fs.existsSync(inputPath)) {
  console.error(`File not found: ${inputPath}`);
  process.exit(1);
}

const raw = JSON.parse(fs.readFileSync(inputPath, 'utf8'));
const employees = {};
let activeCount = 0;
let deletedFromEmployeesCount = 0;
let archivedDeletedCount = 0;

if (raw.employees && typeof raw.employees === 'object') {
  for (const [id, emp] of Object.entries(raw.employees)) {
    if (!isSafeKey(id) || !emp || typeof emp !== 'object') continue;
    const normalized = normalizeEmployee(emp, false);
    employees[id] = normalized;
    if (normalized.deleted) deletedFromEmployeesCount += 1;
    else activeCount += 1;
  }
}

if (raw.deletedEmployees && typeof raw.deletedEmployees === 'object') {
  for (const [id, emp] of Object.entries(raw.deletedEmployees)) {
    if (!isSafeKey(id) || employees[id] || !emp || typeof emp !== 'object') continue;
    employees[id] = normalizeEmployee(emp, true);
    archivedDeletedCount += 1;
  }
}

const lists = normalizeLists(raw.lists);
const logs = {};
let logsCount = 0;
if (raw.logs && typeof raw.logs === 'object') {
  for (const [id, log] of Object.entries(raw.logs)) {
    if (!isSafeKey(id) || !log || typeof log !== 'object') continue;
    logs[id] = {
      type: String(log.type ?? 'INFO'),
      by: String(log.by ?? 'system'),
      at: typeof log.at === 'number' ? log.at : Date.now(),
      ...(log.payload && typeof log.payload === 'object' ? { payload: log.payload } : {}),
      ...(log.changes && typeof log.changes === 'object' ? { changes: log.changes } : {}),
    };
    logsCount += 1;
  }
}

const users = {};
let usersCount = 0;
if (raw.users && typeof raw.users === 'object') {
  for (const [username, user] of Object.entries(raw.users)) {
    if (!isSafeUsername(username) || !user || typeof user !== 'object') continue;
    if (typeof user.hash !== 'string' || !user.hash.trim()) continue;
    const role = ALLOWED_ROLES.has(user.role) ? user.role : 'viewer';
    users[username] = {
      hash: user.hash.trim(),
      ...(typeof user.salt === 'string' && user.salt ? { salt: user.salt, algo: 'scrypt' } : { algo: 'legacy-sha256' }),
      role,
      fullName: typeof user.fullName === 'string' ? user.fullName : '',
      profilePicture: sanitizeUrl(user.profilePicture),
      createdAt: typeof user.createdAt === 'number' ? user.createdAt : Date.now(),
    };
    usersCount += 1;
  }
}

const dataDir = path.resolve(process.cwd(), 'data');
const dbFile = path.resolve(dataDir, 'db.json');
if (!dbFile.startsWith(dataDir + path.sep)) {
  throw new Error('Invalid database file path.');
}
if (!fs.existsSync(dataDir)) {
  fs.mkdirSync(dataDir, { recursive: true });
}
if (fs.existsSync(dbFile)) {
  const backupFile = path.resolve(dataDir, `db.backup.${Date.now()}.json`);
  if (backupFile.startsWith(dataDir + path.sep)) {
    fs.copyFileSync(dbFile, backupFile);
    console.log(`Backed up existing database to ${backupFile}`);
  }
}

const tmpFile = path.resolve(dataDir, `db.tmp.${process.pid}.${Date.now()}.json`);
fs.writeFileSync(tmpFile, JSON.stringify({ employees, lists, logs, users }, null, 2), 'utf8');
fs.renameSync(tmpFile, dbFile);

console.log(
  JSON.stringify(
    {
      output: dbFile,
      employeesActive: activeCount,
      employeesDeleted: deletedFromEmployeesCount,
      archivedDeletedImported: archivedDeletedCount,
      employeesTotal: Object.keys(employees).length,
      logs: logsCount,
      users: usersCount,
    },
    null,
    2,
  ),
);

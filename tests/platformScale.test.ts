import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import test from 'node:test';
import { DEFAULT_PAGE_TITLE, resolvePageTitle } from '../src/utils/analytics.ts';
import {
  compactExamStateForStorage,
  normalizeServerEmailLog,
  upsertById,
} from '../src/features/exam/examNormalizers.ts';
import { sanitizeRealtimeChannelId } from '../src/services/firebaseRealtime.ts';
import {
  DEFAULT_LOAD_STATUS,
  isFeatureLockedByLoad,
} from '../src/services/loadGuardApi.ts';

function collectTsFiles(dir: string): string[] {
  const entries = fs.readdirSync(dir, { withFileTypes: true });
  const files: string[] = [];
  for (const entry of entries) {
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) {
      files.push(...collectTsFiles(full));
    } else if (entry.isFile() && /\.(ts|tsx)$/.test(entry.name)) {
      files.push(full);
    }
  }
  return files;
}

test('no static xlsx imports exist outside lazy ExcelQuestionBank module', () => {
  const srcRoot = path.resolve('src');
  const files = collectTsFiles(srcRoot);
  const allowedStatic = new Set([path.normalize('utils/excelQuestionBank.ts')]);
  const offenders: string[] = [];
  for (const file of files) {
    const rel = path.normalize(path.relative(srcRoot, file));
    if (allowedStatic.has(rel)) continue;
    const text = fs.readFileSync(file, 'utf8');
    if (/^\s*import\s+[^;]*from\s+['"]xlsx['"]/m.test(text)) {
      offenders.push(rel);
    }
  }
  assert.deepEqual(offenders, [], `Found unexpected static xlsx imports in: ${offenders.join(', ')}`);
});

test('AdminDashboardPage lazy-loads heavy tab panels and modals', () => {
  const adminCode = fs.readFileSync(path.resolve('src/pages/AdminDashboardPage.tsx'), 'utf8');
  for (const symbol of [
    'AdminAuthGate',
    'CoursesTabPanel',
    'EmailLogsTabPanel',
    'LiveProctorTable',
    'LiveGameHubTabPanel',
    'ExamProjectorModal',
    'AttendanceTabPanel',
    'ExamAnalyticsCharts',
    'StudentQuestionMatrixCard',
    'QuestionEditorModal',
    'EssayGradingModal',
    'CreateGameModal',
  ]) {
    assert.match(
      adminCode,
      new RegExp(`const\\s+${symbol}\\s*=\\s*lazy\\(`),
      `${symbol} should be lazy-loaded in AdminDashboardPage.tsx`,
    );
  }
});

test('PHP backend uses single-query schema fast path, scale indexes, and modular seed_demo.php', () => {
  const schemaCode = fs.readFileSync(path.resolve('api/schema.php'), 'utf8');
  const dbCode = fs.readFileSync(path.resolve('api/db.php'), 'utf8');
  const cacheStoreCode = fs.readFileSync(path.resolve('api/src/Cache/VersionedSnapshotStore.php'), 'utf8');
  const attemptsCode = fs.readFileSync(path.resolve('api/attempts.php'), 'utf8');
  const proctorCode = fs.readFileSync(path.resolve('api/proctor.php'), 'utf8');
  const discussionCode = fs.readFileSync(path.resolve('api/discussion.php'), 'utf8');
  const attendanceCode = fs.readFileSync(path.resolve('api/attendance.php'), 'utf8');
  const mailerCode = fs.readFileSync(path.resolve('api/mailer.php'), 'utf8');
  const examTakeCode = fs.readFileSync(path.resolve('src/pages/ExamTakePage.tsx'), 'utf8');

  assert.match(schemaCode, /v2026_12_09_01_scale_indexes/);
  assert.match(schemaCode, /idx_att_exam_shift_started/);
  assert.match(schemaCode, /seed_demo\.php/);
  assert.equal(fs.existsSync(path.resolve('api/seed_demo.php')), true);
  assert.equal(fs.existsSync(path.resolve('api/bin/worker_mailer.php')), true);

  assert.match(dbCode, /VersionedSnapshotStore\.php/);
  assert.match(cacheStoreCode, /function atomicWriteFile\(/);
  assert.match(cacheStoreCode, /function writeVersionedSnapshot\(/);
  assert.match(cacheStoreCode, /function readVersionedSnapshotVersion\(/);
  assert.match(cacheStoreCode, /function bumpProctorLiveVersion\(/);
  assert.match(dbCode, /function checkIpRateLimit\(/);

  assert.match(attemptsCode, /ON DUPLICATE KEY UPDATE/);
  assert.match(attemptsCode, /ON CONFLICT\(attempt_id, question_id\) DO UPDATE/);
  assert.match(attemptsCode, /enqueueEmailAndDrainBounded\(/);

  assert.match(proctorCode, /lobbySnapshotPath\(/);
  assert.match(proctorCode, /sinceVersion/);
  assert.match(discussionCode, /readVersionedSnapshotVersion\(/);
  assert.match(attendanceCode, /hasInstAnchor/);
  assert.match(mailerCode, /function drainPendingEmailQueue\(/);
  assert.match(mailerCode, /function enqueueEmailAndDrainBounded\(/);
  assert.match(examTakeCode, /triggerFairAutoSubmit/);
});

test('public/sitemap.xml includes every minigame URL from registry.ts and public routes', () => {
  const registryCode = fs.readFileSync(path.resolve('src/minigames/registry.ts'), 'utf8');
  const sitemapXml = fs.readFileSync(path.resolve('public/sitemap.xml'), 'utf8');
  const gameIds = Array.from(registryCode.matchAll(/^\s*id:\s*'([^']+)'/gm), (m) => m[1]);
  assert.ok(gameIds.length >= 50, `Expected >= 50 minigames, found ${gameIds.length}`);
  for (const id of gameIds) {
    assert.ok(
      sitemapXml.includes(`/minigame/${id}</loc>`),
      `Missing /minigame/${id} in public/sitemap.xml`,
    );
  }
  for (const route of ['/', '/huong-dan', '/minigame', '/kahoot', '/play', '/attend', '/poll', '/vote', '/peer', '/cham-thuyet-trinh', '/thao-luan-nhom', '/tra-cuu', '/founder']) {
    assert.ok(
      sitemapXml.includes(`${route}</loc>`),
      `Missing public route ${route} in public/sitemap.xml`,
    );
  }
});

test('resolvePageTitle provides distinct GA4 page titles for every minigame and public route', () => {
  const registryCode = fs.readFileSync(path.resolve('src/minigames/registry.ts'), 'utf8');
  const gameIds = Array.from(registryCode.matchAll(/^\s*id:\s*'([^']+)'/gm), (m) => m[1]);
  for (const id of gameIds) {
    const title = resolvePageTitle(`/minigame/${id}`);
    assert.notEqual(title, DEFAULT_PAGE_TITLE, `Minigame ${id} should have its own title`);
    assert.notEqual(title, 'Minigame Lớp học — VNEconomics Testing', `Minigame ${id} missing from MINIGAME_TITLES`);
  }
  for (const route of ['/huong-dan', '/minigame', '/kahoot', '/play', '/attend', '/poll', '/vote', '/peer', '/cham-thuyet-trinh', '/thao-luan-nhom', '/tra-cuu', '/founder']) {
    assert.notEqual(resolvePageTitle(route), DEFAULT_PAGE_TITLE, `Route ${route} should have distinct page title`);
  }
});

test('Phase 2: ExamProvider is route-scoped via lazy ExamScopeLayout and media offload is wired', () => {
  const appCode = fs.readFileSync(path.resolve('src/App.tsx'), 'utf8');
  const mediaCode = fs.readFileSync(path.resolve('api/media.php'), 'utf8');
  const discussionCode = fs.readFileSync(path.resolve('api/discussion.php'), 'utf8');
  const pollCode = fs.readFileSync(path.resolve('api/poll.php'), 'utf8');
  const examsCode = fs.readFileSync(path.resolve('api/exams.php'), 'utf8');
  const deployYml = fs.readFileSync(path.resolve('.github/workflows/deploy-plesk.yml'), 'utf8');

  assert.doesNotMatch(appCode, /import\s+\{\s*ExamProvider\s*\}\s+from/);
  assert.match(appCode, /ExamScopeLayout/);
  assert.equal(fs.existsSync(path.resolve('src/components/common/ExamScopeLayout.tsx')), true);

  assert.match(mediaCode, /function persistBase64ImageToStaticUrl\(/);
  assert.match(mediaCode, /function isAllowedMediaImageValue\(/);
  assert.match(mediaCode, /php_flag engine off/);
  assert.match(discussionCode, /persistBase64ImageToStaticUrl\(/);
  assert.match(pollCode, /persistBase64ImageToStaticUrl\(/);
  assert.match(examsCode, /persistBase64ImageToStaticUrl\(/);

  assert.match(deployYml, /uploads\/\*\*/);
  assert.match(deployYml, /api\/bin/);
  assert.match(deployYml, /api\/src/);
});

test('Phase 3: extracted exam normalizers preserve active device attempts and deduplicate by id', () => {
  const merged = upsertById(
    [{ id: 'a', val: 1 }, { id: 'b', val: 2 }],
    [{ id: 'b', val: 20 }, { id: 'c', val: 3 }],
  );
  assert.deepEqual(merged, [{ id: 'a', val: 1 }, { id: 'b', val: 20 }, { id: 'c', val: 3 }]);

  const mail = normalizeServerEmailLog({ id: 'm1', recipient: 'sv@vne.vn', status: 'DEMO_SKIPPED' });
  assert.equal(mail.status, 'DEMO_SKIPPED');

  const compacted = compactExamStateForStorage(
    {
      courses: [],
      questions: [],
      exams: [],
      shifts: [],
      emailLogs: [],
      attempts: [
        { id: 'own_active', deviceToken: 'dev_me', status: 'IN_PROGRESS', startedAt: '2026-01-01T00:00:00Z' } as never,
        { id: 'other_old', deviceToken: 'dev_x', status: 'SUBMITTED', startedAt: '2026-01-02T00:00:00Z' } as never,
        { id: 'other_new', deviceToken: 'dev_y', status: 'SUBMITTED', startedAt: '2026-01-05T00:00:00Z' } as never,
      ],
    },
    'dev_me',
    2,
  );
  assert.deepEqual(
    compacted.attempts.map((a) => a.id),
    ['own_active', 'other_new'],
  );
});

test('Firebase Hosting backup & 1-way Firestore realtime signal bus are configured', () => {
  const firebaseJson = JSON.parse(fs.readFileSync(path.resolve('firebase.json'), 'utf8')) as {
    hosting?: { public?: string; rewrites?: Array<{ destination?: string }> };
    firestore?: { rules?: string; location?: string };
  };
  const firebaserc = JSON.parse(fs.readFileSync(path.resolve('.firebaserc'), 'utf8')) as {
    projects?: { default?: string };
  };
  const rules = fs.readFileSync(path.resolve('firestore.rules'), 'utf8');
  const dbPhp = fs.readFileSync(path.resolve('api/db.php'), 'utf8');
  const apiClientCode = fs.readFileSync(path.resolve('src/services/apiClient.ts'), 'utf8');

  assert.equal(firebaserc.projects?.default, 'vneconomics-exam');
  assert.equal(firebaseJson.hosting?.public, 'dist');
  assert.equal(firebaseJson.firestore?.rules, 'firestore.rules');
  assert.equal(firebaseJson.firestore?.location, 'asia-southeast1');
  assert.match(rules, /vne_realtime_signals/);
  assert.match(rules, /allow delete: if false;/);
  assert.match(dbPhp, /https:\/\/vneconomics-exam\.web\.app/);
  assert.match(apiClientCode, /function resolveApiUrl\(/);

  assert.equal(sanitizeRealtimeChannelId('exam_123_abc'), 'exam_123_abc');
  assert.equal(sanitizeRealtimeChannelId('disc_998877'), 'disc_998877');
  assert.equal(sanitizeRealtimeChannelId('invalid_channel'), null);

  const firebaseRealtimeCode = fs.readFileSync(path.resolve('src/services/firebaseRealtime.ts'), 'utf8');
  assert.doesNotMatch(firebaseRealtimeCode, /AIza[0-9A-Za-z_-]{20,}/);
});

test('Adaptive Load Guard locks heavy/new features at HIGH/CRITICAL while protecting active exams', () => {
  assert.equal(isFeatureLockedByLoad(DEFAULT_LOAD_STATUS, 'CREATE_EXAM'), false);
  assert.equal(
    isFeatureLockedByLoad(
      { level: 'ELEVATED', lockedFeatures: [] },
      'CREATE_EXAM',
    ),
    false,
  );
  assert.equal(
    isFeatureLockedByLoad(
      { level: 'HIGH', lockedFeatures: ['CREATE_EXAM', 'CREATE_GAME'] },
      'CREATE_EXAM',
    ),
    true,
  );
  assert.equal(
    isFeatureLockedByLoad(
      { level: 'HIGH', lockedFeatures: ['CREATE_EXAM', 'CREATE_GAME'] },
      'ACTIVE_EXAM_SUBMIT',
    ),
    false,
  );

  const loadGuardPhp = fs.readFileSync(path.resolve('api/src/Core/LoadGuard.php'), 'utf8');
  const loadStatusPhp = fs.readFileSync(path.resolve('api/load_status.php'), 'utf8');
  const attemptsPhp = fs.readFileSync(path.resolve('api/attempts.php'), 'utf8');
  const examsPhp = fs.readFileSync(path.resolve('api/exams.php'), 'utf8');

  assert.match(loadGuardPhp, /function enforceLoadGuardForFeature\(/);
  assert.match(loadGuardPhp, /fetchGa4RealtimeActiveUsers\(\)/);
  const ga4Php = fs.readFileSync(path.resolve('api/src/Core/Ga4Realtime.php'), 'utf8');
  assert.match(ga4Php, /runRealtimeReport/);
  assert.doesNotMatch(ga4Php, /BEGIN PRIVATE KEY/);
  assert.match(loadGuardPhp, /Retry-After:/);
  assert.match(loadStatusPhp, /evaluateSystemLoadStatus/);
  assert.match(examsPhp, /enforceLoadGuardForFeature\('IMPORT_BANK'\)/);
  assert.doesNotMatch(attemptsPhp, /enforceLoadGuardForFeature/);
});

test('Instructor login persists across browser sessions for 30 days in localStorage', () => {
  const adminAuthPhp = fs.readFileSync(path.resolve('api/admin_auth.php'), 'utf8');
  assert.match(adminAuthPhp, /ADMIN_TOKEN_TTL_SECONDS\s*=\s*2592000/);
  assert.doesNotMatch(adminAuthPhp, /'expiresIn'\s*=>\s*43200/);

  const apiClientCode = fs.readFileSync(path.resolve('src/services/apiClient.ts'), 'utf8');
  assert.match(apiClientCode, /export function getStoredAdminToken\(/);
  assert.match(apiClientCode, /export function setStoredAdminToken\(/);
  assert.match(apiClientCode, /export function clearStoredAdminToken\(/);
  assert.match(apiClientCode, /localStorage\.setItem\(ADMIN_TOKEN_KEY,\s*token\)/);

  const examContextCode = fs.readFileSync(path.resolve('src/context/ExamContext.tsx'), 'utf8');
  assert.doesNotMatch(examContextCode, /sessionStorage\.(get|set|remove)Item\((ADMIN_TOKEN_KEY|INSTRUCTOR_USER_KEY)/);
  assert.match(examContextCode, /getStoredAdminToken\(\)/);
  assert.match(examContextCode, /setStoredAdminToken\(token\)/);
  assert.match(examContextCode, /clearStoredAdminToken\(\)/);
});

import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import test from 'node:test';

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

test('PHP backend uses single-query schema fast path and modular seed_demo.php', () => {
  const schemaCode = fs.readFileSync(path.resolve('api/schema.php'), 'utf8');
  const dbCode = fs.readFileSync(path.resolve('api/db.php'), 'utf8');
  assert.match(schemaCode, /v2026_12_02_01_fast_schema/);
  assert.match(schemaCode, /seed_demo\.php/);
  assert.equal(fs.existsSync(path.resolve('api/seed_demo.php')), true);
  assert.match(dbCode, /function atomicWriteFile\(/);
  assert.match(dbCode, /function checkIpRateLimit\(/);
});

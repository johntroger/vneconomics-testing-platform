import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import ts from 'typescript';
import {
  DEFAULT_LANGUAGE,
  getIntlLocale,
  getLanguage,
  normalizeLanguage,
  setLanguage,
  subscribeLanguage,
  t,
  toggleLanguage,
  tx,
} from '../src/i18n/i18nService.ts';
import { vi } from '../src/i18n/locales/vi.ts';
import { en } from '../src/i18n/locales/en.ts';
import { zh } from '../src/i18n/locales/zh.ts';

function flattenKeys(obj: Record<string, unknown>, prefix = ''): Map<string, string> {
  const result = new Map<string, string>();
  for (const [k, val] of Object.entries(obj)) {
    const fullKey = prefix ? `${prefix}.${k}` : k;
    if (val && typeof val === 'object' && !Array.isArray(val)) {
      const nested = flattenKeys(val as Record<string, unknown>, fullKey);
      nested.forEach((nv, nk) => result.set(nk, nv));
    } else {
      assert.equal(typeof val, 'string', `Expected string at key "${fullKey}"`);
      assert.ok(String(val).trim().length > 0, `Empty translation string at "${fullKey}"`);
      result.set(fullKey, String(val));
    }
  }
  return result;
}

test('normalizeLanguage supports vi/en/zh variants and rejects unknown values', () => {
  assert.equal(normalizeLanguage('vi'), 'vi');
  assert.equal(normalizeLanguage('vi-VN'), 'vi');
  assert.equal(normalizeLanguage('en'), 'en');
  assert.equal(normalizeLanguage('en-US'), 'en');
  assert.equal(normalizeLanguage('zh'), 'zh');
  assert.equal(normalizeLanguage('zh-CN'), 'zh');
  assert.equal(normalizeLanguage('zh-Hans'), 'zh');
  assert.equal(normalizeLanguage('cn'), 'zh');
  assert.equal(normalizeLanguage('fr'), null);
  assert.equal(normalizeLanguage(''), null);
});

test('setLanguage, toggleLanguage, t(), tx(), and getIntlLocale behave deterministically', () => {
  assert.equal(DEFAULT_LANGUAGE, 'vi');
  const observed: string[] = [];
  const unsub = subscribeLanguage((lang) => observed.push(lang));

  setLanguage('vi');
  assert.equal(getLanguage(), 'vi');
  assert.equal(getIntlLocale(), 'vi-VN');
  assert.equal(t('nav.attendQr'), 'Điểm danh QR');
  assert.equal(t('loadGuard.currentLoad', { percent: 85 }), 'Mức tải hiện tại: 85%');
  assert.equal(tx({ vi: 'Xin chào', en: 'Hello', zh: '你好' }), 'Xin chào');

  assert.equal(toggleLanguage(), 'en');
  assert.equal(getLanguage(), 'en');
  assert.equal(getIntlLocale(), 'en-US');
  assert.equal(t('nav.attendQr'), 'QR Check-in');
  assert.equal(t('loadGuard.currentLoad', { percent: 85 }), 'Current load: 85%');
  assert.equal(tx({ vi: 'Xin chào', en: 'Hello', zh: '你好' }), 'Hello');

  assert.equal(toggleLanguage(), 'zh');
  assert.equal(getLanguage(), 'zh');
  assert.equal(getIntlLocale(), 'zh-CN');
  assert.equal(t('nav.attendQr'), '扫码签到');
  assert.equal(t('loadGuard.currentLoad', { percent: 85 }), '当前负载：85%');
  assert.equal(tx({ vi: 'Xin chào', en: 'Hello', zh: '你好' }), '你好');
  // Fallback zh -> en when zh variant omitted
  assert.equal(tx({ vi: 'Chỉ VI', en: 'Only EN' }), 'Only EN');

  assert.equal(toggleLanguage(), 'vi');
  assert.equal(getLanguage(), 'vi');
  assert.deepEqual(observed, ['vi', 'en', 'zh', 'vi']);

  // Missing key falls back gracefully
  assert.equal(t('non.existent.key', undefined, 'Fallback Text'), 'Fallback Text');
  assert.equal(t('non.existent.key'), 'non.existent.key');

  unsub();
});

test('vi, en, and zh locale dictionaries have identical non-empty key trees', () => {
  const viFlat = flattenKeys(vi as unknown as Record<string, unknown>);
  const enFlat = flattenKeys(en as unknown as Record<string, unknown>);
  const zhFlat = flattenKeys(zh as unknown as Record<string, unknown>);

  assert.deepEqual(Array.from(enFlat.keys()).sort(), Array.from(viFlat.keys()).sort());
  assert.deepEqual(Array.from(zhFlat.keys()).sort(), Array.from(viFlat.keys()).sort());
});

const VN_DIACRITIC_RE =
  /[ÀÁẢÃẠĂẰẮẲẴẶÂẦẤẨẪẬÈÉẺẼẸÊỀẾỂỄỆÌÍỈĨỊÒÓỎÕỌÔỒỐỔỖỘƠỜỚỞỠỢÙÚỦŨỤƯỪỨỬỮỰỲÝỶỸỴĐàáảãạăằắẳẵặâầấẩẫậèéẻẽẹêềếểễệìíỉĩịòóỏõọôồốổỗộơờớởỡợùúủũụưừứửữựỳýỷỹỵđ]/;
const CJK_RE = /[\u4e00-\u9fff\u3400-\u4dbf]/;

function walkSrcFiles(dir: string): string[] {
  const out: string[] = [];
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) {
      out.push(...walkSrcFiles(full));
    } else if (entry.isFile() && /\.(ts|tsx)$/.test(entry.name)) {
      out.push(full);
    }
  }
  return out;
}

function collectStringChunks(node: ts.Node): string[] {
  if (ts.isStringLiteral(node) || ts.isNoSubstitutionTemplateLiteral(node)) {
    return [node.text];
  }
  if (ts.isTemplateExpression(node)) {
    return [node.head.text, ...node.templateSpans.map((s) => s.literal.text)];
  }
  if (ts.isArrayLiteralExpression(node)) {
    return node.elements.flatMap((el) => collectStringChunks(el));
  }
  if (ts.isBinaryExpression(node) && node.operatorToken.kind === ts.SyntaxKind.PlusToken) {
    return [...collectStringChunks(node.left), ...collectStringChunks(node.right)];
  }
  return [];
}

test('en locale has zero Vietnamese diacritics and zero CJK; zh locale has zero Vietnamese diacritics', () => {
  const enFlat = flattenKeys(en as unknown as Record<string, unknown>);
  const zhFlat = flattenKeys(zh as unknown as Record<string, unknown>);

  const enViolations: string[] = [];
  enFlat.forEach((val, key) => {
    if (VN_DIACRITIC_RE.test(val) || CJK_RE.test(val)) {
      enViolations.push(`en.${key}: ${val}`);
    }
  });
  assert.deepEqual(enViolations, [], `English locale purity violations:\n${enViolations.join('\n')}`);

  const zhViolations: string[] = [];
  zhFlat.forEach((val, key) => {
    if (VN_DIACRITIC_RE.test(val)) {
      zhViolations.push(`zh.${key}: ${val}`);
    }
  });
  assert.deepEqual(zhViolations, [], `Chinese locale Vietnamese leaks:\n${zhViolations.join('\n')}`);
});

test('inline en: and zh: translations across src/ obey strict language purity rules', () => {
  const srcRoot = path.resolve(process.cwd(), 'src');
  const files = walkSrcFiles(srcRoot);
  const violations: string[] = [];

  for (const file of files) {
    const rel = path.relative(process.cwd(), file);
    const content = fs.readFileSync(file, 'utf8');
    const sourceFile = ts.createSourceFile(
      file,
      content,
      ts.ScriptTarget.Latest,
      true,
      file.endsWith('.tsx') ? ts.ScriptKind.TSX : ts.ScriptKind.TS,
    );

    const visit = (node: ts.Node) => {
      if (ts.isPropertyAssignment(node) && ts.isIdentifier(node.name)) {
        const key = node.name.text;
        if (key === 'en' || key === 'zh') {
          const texts = collectStringChunks(node.initializer);
          const line = sourceFile.getLineAndCharacterOfPosition(node.getStart(sourceFile)).line + 1;
          for (const txt of texts) {
            if (key === 'en' && (VN_DIACRITIC_RE.test(txt) || CJK_RE.test(txt))) {
              violations.push(`${rel}:${line} [en] "${txt}"`);
            } else if (key === 'zh' && VN_DIACRITIC_RE.test(txt)) {
              violations.push(`${rel}:${line} [zh] "${txt}"`);
            }
          }
        }
      }
      ts.forEachChild(node, visit);
    };

    visit(sourceFile);
  }

  assert.deepEqual(violations, [], `Language purity violations in src/:\n${violations.join('\n')}`);
});

import test from 'node:test';
import assert from 'node:assert/strict';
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

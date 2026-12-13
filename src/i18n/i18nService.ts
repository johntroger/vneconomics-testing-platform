import { en } from './locales/en.ts';
import { vi, type LocaleDictionary } from './locales/vi.ts';
import { zh } from './locales/zh.ts';

export type SupportedLanguage = 'vi' | 'en' | 'zh';

export const LANGUAGE_STORAGE_KEY = 'vne_testing_language';
export const DEFAULT_LANGUAGE: SupportedLanguage = 'vi';

const dictionaries: Record<SupportedLanguage, LocaleDictionary> = {
  vi,
  en,
  zh,
};

export function normalizeLanguage(raw?: string | null): SupportedLanguage | null {
  if (!raw) return null;
  const val = raw.trim().toLowerCase();
  if (val === 'vi' || val === 'vi-vn' || val === 'vn') return 'vi';
  if (val === 'en' || val === 'en-us' || val === 'en-gb') return 'en';
  if (val === 'zh' || val === 'zh-cn' || val === 'zh-hans' || val === 'cn') return 'zh';
  return null;
}

export function detectInitialLanguage(): SupportedLanguage {
  if (typeof window === 'undefined') {
    return DEFAULT_LANGUAGE;
  }

  try {
    const params = new URLSearchParams(window.location.search);
    const queryLang = normalizeLanguage(params.get('lang'));
    if (queryLang) {
      try {
        localStorage.setItem(LANGUAGE_STORAGE_KEY, queryLang);
      } catch {
        // Ignore storage restrictions
      }
      return queryLang;
    }
  } catch {
    // Ignore malformed search string
  }

  try {
    const stored = normalizeLanguage(localStorage.getItem(LANGUAGE_STORAGE_KEY));
    if (stored) return stored;
  } catch {
    // Ignore storage restrictions
  }

  return DEFAULT_LANGUAGE;
}

let currentLanguage: SupportedLanguage = detectInitialLanguage();
const listeners = new Set<(lang: SupportedLanguage) => void>();

export function getLanguage(): SupportedLanguage {
  return currentLanguage;
}

export function getIntlLocale(lang?: SupportedLanguage): string {
  const active = lang ?? currentLanguage;
  if (active === 'zh') return 'zh-CN';
  if (active === 'en') return 'en-US';
  return 'vi-VN';
}

export function setLanguage(lang: SupportedLanguage): SupportedLanguage {
  const target: SupportedLanguage = normalizeLanguage(lang) ?? DEFAULT_LANGUAGE;
  currentLanguage = target;

  if (typeof window !== 'undefined') {
    try {
      localStorage.setItem(LANGUAGE_STORAGE_KEY, target);
    } catch {
      // Ignore storage restrictions
    }
    if (typeof document !== 'undefined' && document.documentElement) {
      document.documentElement.lang = target === 'zh' ? 'zh-CN' : target;
    }
  }

  listeners.forEach((fn) => {
    try {
      fn(target);
    } catch {
      // Ignore subscriber errors
    }
  });
  return target;
}

export function toggleLanguage(): SupportedLanguage {
  const cur = getLanguage();
  const next: SupportedLanguage = cur === 'vi' ? 'en' : cur === 'en' ? 'zh' : 'vi';
  return setLanguage(next);
}

export function subscribeLanguage(listener: (lang: SupportedLanguage) => void): () => void {
  listeners.add(listener);
  return () => {
    listeners.delete(listener);
  };
}

function resolvePath(obj: unknown, path: string): unknown {
  if (!obj || !path) return undefined;
  let cur: unknown = obj;
  for (const part of path.split('.')) {
    if (cur && typeof cur === 'object' && part in (cur as Record<string, unknown>)) {
      cur = (cur as Record<string, unknown>)[part];
    } else {
      return undefined;
    }
  }
  return cur;
}

export function t(
  key: string,
  params?: Record<string, string | number>,
  fallback?: string,
): string {
  const active = getLanguage();
  let raw = resolvePath(dictionaries[active], key);
  if (raw === undefined && active !== DEFAULT_LANGUAGE) {
    raw = resolvePath(dictionaries[DEFAULT_LANGUAGE], key);
  }
  let text = typeof raw === 'string' ? raw : fallback || key;

  if (params) {
    text = text.replace(/\{(\w+)\}/g, (match, k) => (k in params ? String(params[k]) : match));
  }
  return text;
}

/**
 * Trilingual inline helper for UI components.
 * Uses active language with clean fallback (zh -> en -> vi).
 */
export function tx<T>(variants: { vi: T; en: T; zh?: T }): T {
  const active = getLanguage();
  if (active === 'zh') return variants.zh ?? variants.en ?? variants.vi;
  if (active === 'en') return variants.en ?? variants.vi;
  return variants.vi;
}

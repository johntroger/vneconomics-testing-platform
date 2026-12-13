import React, { createContext, useContext, useEffect, useMemo, useState } from 'react';
import {
  getIntlLocale,
  getLanguage,
  setLanguage as setLangService,
  subscribeLanguage,
  t as translate,
  tx as translateInline,
  toggleLanguage as toggleLangService,
  type SupportedLanguage,
} from './i18nService.ts';

interface LanguageContextValue {
  lang: SupportedLanguage;
  isVi: boolean;
  isEn: boolean;
  isZh: boolean;
  intlLocale: string;
  setLanguage: (lang: SupportedLanguage) => void;
  toggleLanguage: () => void;
  t: (key: string, params?: Record<string, string | number>, fallback?: string) => string;
  tx: <T>(variants: { vi: T; en: T; zh?: T }) => T;
}

const LanguageContext = createContext<LanguageContextValue | null>(null);

export const LanguageProvider: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  const [lang, setLangState] = useState<SupportedLanguage>(() => getLanguage());

  useEffect(() => {
    if (typeof document !== 'undefined' && document.documentElement) {
      document.documentElement.lang = lang === 'zh' ? 'zh-CN' : lang;
    }
    return subscribeLanguage((next) => setLangState(next));
  }, [lang]);

  const value = useMemo<LanguageContextValue>(
    () => ({
      lang,
      isVi: lang === 'vi',
      isEn: lang === 'en',
      isZh: lang === 'zh',
      intlLocale: getIntlLocale(lang),
      setLanguage: (next) => {
        setLangState(setLangService(next));
      },
      toggleLanguage: () => {
        setLangState(toggleLangService());
      },
      t: (key, params, fallback) => translate(key, params, fallback),
      tx: (variants) => translateInline(variants),
    }),
    [lang],
  );

  return <LanguageContext.Provider value={value}>{children}</LanguageContext.Provider>;
};

export function useTranslation(): LanguageContextValue {
  const ctx = useContext(LanguageContext);
  const [standaloneLang, setStandaloneLang] = useState<SupportedLanguage>(() => getLanguage());

  useEffect(() => {
    if (ctx) return;
    return subscribeLanguage((next) => setStandaloneLang(next));
  }, [ctx]);

  if (ctx) return ctx;

  return {
    lang: standaloneLang,
    isVi: standaloneLang === 'vi',
    isEn: standaloneLang === 'en',
    isZh: standaloneLang === 'zh',
    intlLocale: getIntlLocale(standaloneLang),
    setLanguage: (next) => setStandaloneLang(setLangService(next)),
    toggleLanguage: () => setStandaloneLang(toggleLangService()),
    t: (key, params, fallback) => translate(key, params, fallback),
    tx: (variants) => translateInline(variants),
  };
}

/// <reference types="vite/client" />
import { useEffect, useState } from 'react';
import { useTranslation, type SupportedLanguage } from '../i18n';
import type { LmsTranslations } from '../utils/lmsLocalize';

const FILES = import.meta.glob<LmsTranslations>('../data/lmsI18n/*.json', { import: 'default' });
const cache = new Map<string, LmsTranslations | null>();

async function loadFile(name: string, lang: SupportedLanguage): Promise<LmsTranslations | null> {
  const key = `${name}.${lang}`;
  const cached = cache.get(key);
  if (cached !== undefined) return cached;
  const load = FILES[`../data/lmsI18n/${key}.json`];
  if (!load) return null;
  try {
    const dict = await load();
    cache.set(key, dict);
    return dict;
  } catch {
    return null; // mất mạng: hiện bản tiếng Việt, lần sau thử lại
  }
}

/**
 * Tải bản dịch khóa học cho ngôn ngữ đang chọn. Tiếng Việt là bản gốc nên trả về null.
 * `catalog` chứa phần giới thiệu và tiêu đề của mọi khóa; nội dung chi tiết nằm theo mã khóa.
 */
export function useLmsTranslations(joinCode?: string): LmsTranslations | null {
  const { lang } = useTranslation();
  const code = (joinCode || '').trim().toUpperCase();
  const wanted = `${code}.${lang}`;
  const [loaded, setLoaded] = useState<{ key: string; dict: LmsTranslations | null }>({
    key: '',
    dict: null,
  });

  useEffect(() => {
    if (lang === 'vi') return;
    let alive = true;
    void Promise.all([loadFile('catalog', lang), code ? loadFile(code, lang) : null]).then(
      ([catalog, course]) => {
        if (alive) setLoaded({ key: wanted, dict: { ...catalog, ...course } });
      },
    );
    return () => {
      alive = false;
    };
  }, [code, lang, wanted]);

  return lang !== 'vi' && loaded.key === wanted ? loaded.dict : null;
}

import React from 'react';
import { useTranslation, type SupportedLanguage } from '../../i18n';
import { ThemeToggle } from './ThemeToggle';

interface LanguageSwitcherProps {
  variant?: 'light' | 'dark' | 'compact';
  className?: string;
  dataTour?: string;
}

const LANG_OPTIONS: ReadonlyArray<{
  code: SupportedLanguage;
  labelKey: 'lang.vi' | 'lang.en' | 'lang.zh';
  title: { vi: string; en: string; zh: string };
}> = [
  {
    code: 'vi',
    labelKey: 'lang.vi',
    title: { vi: 'Tiếng Việt', en: 'Vietnamese', zh: '越南语' },
  },
  {
    code: 'en',
    labelKey: 'lang.en',
    title: { vi: 'English', en: 'English', zh: '英语 (English)' },
  },
  {
    code: 'zh',
    labelKey: 'lang.zh',
    title: { vi: 'Tiếng Trung (Giản thể)', en: 'Chinese (Simplified)', zh: '简体中文' },
  },
];

export const LanguageSwitcher: React.FC<LanguageSwitcherProps> = ({
  variant = 'light',
  className = '',
  dataTour,
}) => {
  const { lang, setLanguage, t, tx } = useTranslation();

  const containerCls =
    variant === 'dark'
      ? 'bg-white/15 border-white/25'
      : 'bg-slate-100 border-slate-200';

  const activeCls =
    variant === 'dark'
      ? 'bg-white text-brand-700 shadow-sm'
      : 'bg-white text-brand-700 shadow-sm ring-1 ring-slate-200/80';

  const inactiveCls =
    variant === 'dark'
      ? 'text-white/85 hover:text-white'
      : 'text-ink-600 hover:text-ink-900';

  const btnPadding = variant === 'compact' ? 'px-1.5 py-0.5 text-[10px]' : 'px-2 py-1 text-[11px]';

  return (
    <div className={`inline-flex items-center gap-1.5 shrink-0 ${className}`}>
      <div
        role="group"
        aria-label={t('lang.switcherLabel')}
        title={t('lang.switcherLabel')}
        data-tour={dataTour}
        className={`inline-flex items-center rounded-full border p-0.5 font-bold shrink-0 ${containerCls}`}
      >
        {LANG_OPTIONS.map((opt) => {
          const active = lang === opt.code;
          return (
            <button
              key={opt.code}
              type="button"
              onClick={() => setLanguage(opt.code)}
              aria-pressed={active}
              title={tx(opt.title)}
              className={`inline-flex items-center justify-center rounded-full transition-colors whitespace-nowrap ${btnPadding} ${
                active ? activeCls : inactiveCls
              }`}
            >
              <span>{t(opt.labelKey)}</span>
            </button>
          );
        })}
      </div>
      <ThemeToggle variant={variant} />
    </div>
  );
};

import React from 'react';
import { useTranslation, type SupportedLanguage } from '../../i18n';

interface LanguageSwitcherProps {
  variant?: 'light' | 'dark' | 'compact';
  className?: string;
  dataTour?: string;
}

const LANG_OPTIONS: ReadonlyArray<{
  code: SupportedLanguage;
  flag: string;
  label: string;
  title: string;
}> = [
  { code: 'vi', flag: '🇻🇳', label: 'VI', title: 'Tiếng Việt' },
  { code: 'en', flag: '🌐', label: 'EN', title: 'English' },
  { code: 'zh', flag: '🇨🇳', label: '中文', title: '简体中文' },
];

export const LanguageSwitcher: React.FC<LanguageSwitcherProps> = ({
  variant = 'light',
  className = '',
  dataTour,
}) => {
  const { lang, setLanguage, t } = useTranslation();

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
    <div
      role="group"
      aria-label={t('lang.switcherLabel')}
      title={t('lang.switcherLabel')}
      data-tour={dataTour}
      className={`inline-flex items-center rounded-full border p-0.5 font-bold shrink-0 ${containerCls} ${className}`}
    >
      {LANG_OPTIONS.map((opt) => {
        const active = lang === opt.code;
        return (
          <button
            key={opt.code}
            type="button"
            onClick={() => setLanguage(opt.code)}
            aria-pressed={active}
            title={opt.title}
            className={`inline-flex items-center gap-1 rounded-full transition-colors whitespace-nowrap ${btnPadding} ${
              active ? activeCls : inactiveCls
            }`}
          >
            <span aria-hidden="true">{opt.flag}</span>
            <span>{opt.label}</span>
          </button>
        );
      })}
    </div>
  );
};

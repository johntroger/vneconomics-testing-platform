import React, { useEffect, useState } from 'react';
import { Moon, Sun } from 'lucide-react';
import { useTranslation } from '../../i18n';

export type ThemeMode = 'light' | 'dark';

const STORAGE_KEY = 'vne_testing_theme';
const CHANGE_EVENT = 'vne_theme_change';

export function getStoredTheme(): ThemeMode {
  if (typeof window === 'undefined') return 'light';
  try {
    const raw = (window.localStorage.getItem(STORAGE_KEY) || '').trim().toLowerCase();
    return raw === 'dark' ? 'dark' : 'light';
  } catch {
    return 'light';
  }
}

export function applyTheme(mode: ThemeMode): void {
  if (typeof document === 'undefined') return;
  const root = document.documentElement;
  if (mode === 'dark') {
    root.classList.add('dark');
  } else {
    root.classList.remove('dark');
  }
  root.style.colorScheme = mode;
  const metaTheme = document.querySelector('meta[name="theme-color"]');
  if (metaTheme) {
    metaTheme.setAttribute('content', mode === 'dark' ? '#0b1220' : '#2456b8');
  }
}

export function setThemeMode(mode: ThemeMode): void {
  if (typeof window !== 'undefined') {
    try {
      window.localStorage.setItem(STORAGE_KEY, mode);
    } catch {
      // Ignore storage quota / privacy mode errors
    }
    window.dispatchEvent(new CustomEvent<ThemeMode>(CHANGE_EVENT, { detail: mode }));
  }
  applyTheme(mode);
}

interface ThemeToggleProps {
  variant?: 'light' | 'dark' | 'compact';
  className?: string;
  dataTour?: string;
}

export const ThemeToggle: React.FC<ThemeToggleProps> = ({
  variant = 'light',
  className = '',
  dataTour,
}) => {
  const { tx } = useTranslation();
  const [theme, setTheme] = useState<ThemeMode>(() => getStoredTheme());

  useEffect(() => {
    applyTheme(theme);
  }, [theme]);

  useEffect(() => {
    const handleCustom = (e: Event) => {
      const next = (e as CustomEvent<ThemeMode>).detail;
      if (next === 'light' || next === 'dark') {
        setTheme(next);
      }
    };
    const handleStorage = (e: StorageEvent) => {
      if (e.key === STORAGE_KEY) {
        const next = e.newValue === 'dark' ? 'dark' : 'light';
        setTheme(next);
        applyTheme(next);
      }
    };
    window.addEventListener(CHANGE_EVENT, handleCustom);
    window.addEventListener('storage', handleStorage);
    return () => {
      window.removeEventListener(CHANGE_EVENT, handleCustom);
      window.removeEventListener('storage', handleStorage);
    };
  }, []);

  const isDark = theme === 'dark';

  const label = isDark
    ? tx({
        vi: 'Chuyển sang giao diện Sáng',
        en: 'Switch to Light mode',
        zh: '切换到浅色模式',
      })
    : tx({
        vi: 'Chuyển sang giao diện Tối',
        en: 'Switch to Dark mode',
        zh: '切换到深色模式',
      });

  const sizeCls = variant === 'compact' ? 'w-6 h-6' : 'w-7 h-7';
  const iconCls = variant === 'compact' ? 'w-3.5 h-3.5' : 'w-4 h-4';

  const styleCls =
    variant === 'dark'
      ? 'bg-white/15 border-white/25 text-amber-200 hover:bg-white/25 hover:text-white'
      : isDark
        ? 'bg-slate-800 border-slate-600 text-amber-300 hover:bg-slate-700'
        : 'bg-slate-100 border-slate-200 text-ink-700 hover:bg-slate-200 hover:text-ink-900';

  return (
    <button
      type="button"
      onClick={() => setThemeMode(isDark ? 'light' : 'dark')}
      aria-label={label}
      aria-pressed={isDark}
      title={label}
      data-tour={dataTour}
      className={`inline-flex items-center justify-center rounded-full border transition-colors shrink-0 ${sizeCls} ${styleCls} ${className}`}
    >
      {isDark ? <Sun className={iconCls} /> : <Moon className={iconCls} />}
    </button>
  );
};

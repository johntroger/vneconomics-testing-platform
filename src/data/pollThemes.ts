import { tx } from '../i18n';
import type { PollThemeId } from '../types/poll';

export interface PollThemeConfig {
  id: PollThemeId;
  name: string;
  nameI18n: { vi: string; en: string; zh: string };
  subtitle: string;
  subtitleI18n: { vi: string; en: string; zh: string };
  isDark: boolean;
  backdropUrl: string;
  fallbackGradient: string;
  swatchColor: string;
  accentHex: string;
  surfaceClass: string;
  innerSurfaceClass: string;
  textPrimaryClass: string;
  textSecondaryClass: string;
  headerClass: string;
  dockClass: string;
  pillClass: string;
  chartGridColor: string;
  chartPalette: string[];
}

export const DEFAULT_POLL_THEME_ID: PollThemeId = 'aurora-midnight';

export const POLL_THEMES: Record<PollThemeId, PollThemeConfig> = {
  'aurora-midnight': {
    id: 'aurora-midnight',
    name: 'Aurora Midnight',
    nameI18n: { vi: 'Cực Quang Đêm', en: 'Aurora Midnight', zh: '极光午夜' },
    subtitle: 'Tối cực quang • Chuẩn máy chiếu',
    subtitleI18n: {
      vi: 'Tối cực quang • Chuẩn máy chiếu',
      en: 'Dark aurora • Projector-ready',
      zh: '暗夜极光 • 投影仪适配',
    },
    isDark: true,
    backdropUrl: '/assets/poll/theme-aurora-midnight.webp',
    fallbackGradient: 'from-slate-950 via-indigo-950 to-slate-900',
    swatchColor: '#0F172A',
    accentHex: '#38BDF8',
    surfaceClass: 'bg-slate-900/75 border-white/15 backdrop-blur-xl shadow-2xl',
    innerSurfaceClass: 'bg-white/5 border-white/10',
    textPrimaryClass: 'text-white',
    textSecondaryClass: 'text-slate-300',
    headerClass: 'bg-slate-950/75 border-white/10 text-white backdrop-blur-xl',
    dockClass: 'bg-slate-950/85 border-white/10 text-white backdrop-blur-xl',
    pillClass: 'bg-white/10 text-white border-white/15',
    chartGridColor: 'rgba(255,255,255,0.12)',
    chartPalette: ['#38BDF8', '#A78BFA', '#34D399', '#FB7185', '#FBBF24', '#22D3EE'],
  },
  'nordic-daylight': {
    id: 'nordic-daylight',
    name: 'Nordic Daylight',
    nameI18n: { vi: 'Sáng Tối Giản', en: 'Nordic Daylight', zh: '北欧日光' },
    subtitle: 'Sáng tối giản • Mentimeter Style',
    subtitleI18n: {
      vi: 'Sáng tối giản • Mentimeter Style',
      en: 'Minimalist light • Mentimeter style',
      zh: '极简浅色 • Mentimeter 风格',
    },
    isDark: false,
    backdropUrl: '/assets/poll/theme-nordic-daylight.webp',
    fallbackGradient: 'from-slate-50 via-white to-indigo-50',
    swatchColor: '#F8FAFC',
    accentHex: '#4F46E5',
    surfaceClass: 'bg-white/88 border-slate-200/80 backdrop-blur-xl shadow-card',
    innerSurfaceClass: 'bg-slate-50/90 border-slate-200/70',
    textPrimaryClass: 'text-ink-900',
    textSecondaryClass: 'text-ink-500',
    headerClass: 'bg-white/90 border-slate-200/80 text-ink-900 backdrop-blur-xl',
    dockClass: 'bg-white/92 border-slate-200/80 text-ink-900 backdrop-blur-xl',
    pillClass: 'bg-slate-100 text-ink-700 border-slate-200',
    chartGridColor: 'rgba(15,23,42,0.08)',
    chartPalette: ['#4F46E5', '#F43F5E', '#10B981', '#F59E0B', '#06B6D4', '#8B5CF6'],
  },
  'vne-sapphire': {
    id: 'vne-sapphire',
    name: 'VNE Sapphire',
    nameI18n: { vi: 'VNE Sapphire', en: 'VNE Sapphire', zh: 'VNE 蓝宝石' },
    subtitle: 'Xanh học thuật • Giảng đường',
    subtitleI18n: {
      vi: 'Xanh học thuật • Giảng đường',
      en: 'Academic blue • Lecture hall',
      zh: '学术蓝调 • 阶梯教室',
    },
    isDark: true,
    backdropUrl: '/assets/poll/theme-vne-sapphire.webp',
    fallbackGradient: 'from-blue-950 via-indigo-950 to-slate-950',
    swatchColor: '#1E3A8A',
    accentHex: '#60A5FA',
    surfaceClass: 'bg-blue-950/75 border-blue-300/20 backdrop-blur-xl shadow-2xl',
    innerSurfaceClass: 'bg-blue-900/40 border-blue-300/15',
    textPrimaryClass: 'text-white',
    textSecondaryClass: 'text-blue-200',
    headerClass: 'bg-blue-950/80 border-blue-300/15 text-white backdrop-blur-xl',
    dockClass: 'bg-blue-950/85 border-blue-300/15 text-white backdrop-blur-xl',
    pillClass: 'bg-blue-900/50 text-blue-100 border-blue-300/20',
    chartGridColor: 'rgba(147,197,253,0.16)',
    chartPalette: ['#60A5FA', '#FBBF24', '#34D399', '#F472B6', '#38BDF8', '#C084FC'],
  },
  'warm-editorial': {
    id: 'warm-editorial',
    name: 'Warm Editorial',
    nameI18n: { vi: 'Giấy Kem Ấm', en: 'Warm Editorial', zh: '暖调报刊' },
    subtitle: 'Kem ấm áp • Thảo luận mở',
    subtitleI18n: {
      vi: 'Kem ấm áp • Thảo luận mở',
      en: 'Warm cream • Open discussion',
      zh: '暖米色调 • 开放讨论',
    },
    isDark: false,
    backdropUrl: '/assets/poll/theme-warm-editorial.webp',
    fallbackGradient: 'from-amber-50 via-stone-50 to-orange-50',
    swatchColor: '#FBF5EC',
    accentHex: '#D97706',
    surfaceClass: 'bg-white/90 border-amber-200/70 backdrop-blur-xl shadow-card',
    innerSurfaceClass: 'bg-amber-50/60 border-amber-200/60',
    textPrimaryClass: 'text-stone-900',
    textSecondaryClass: 'text-stone-600',
    headerClass: 'bg-stone-50/90 border-amber-200/70 text-stone-900 backdrop-blur-xl',
    dockClass: 'bg-stone-50/95 border-amber-200/70 text-stone-900 backdrop-blur-xl',
    pillClass: 'bg-amber-100/70 text-amber-900 border-amber-200',
    chartGridColor: 'rgba(120,53,15,0.1)',
    chartPalette: ['#D97706', '#0F766E', '#BE123C', '#4338CA', '#059669', '#B45309'],
  },
  'emerald-glass': {
    id: 'emerald-glass',
    name: 'Emerald Glass',
    nameI18n: { vi: 'Ngọc Lục Bảo', en: 'Emerald Glass', zh: '翡翠玻璃' },
    subtitle: 'Ngọc lục bảo • Fintech & Data',
    subtitleI18n: {
      vi: 'Ngọc lục bảo • Fintech & Data',
      en: 'Emerald glass • Fintech & Data',
      zh: '祖母绿 • 金融科技与数据',
    },
    isDark: true,
    backdropUrl: '/assets/poll/theme-emerald-glass.webp',
    fallbackGradient: 'from-emerald-950 via-teal-950 to-slate-950',
    swatchColor: '#064E3B',
    accentHex: '#34D399',
    surfaceClass: 'bg-emerald-950/75 border-emerald-300/20 backdrop-blur-xl shadow-2xl',
    innerSurfaceClass: 'bg-emerald-900/35 border-emerald-300/15',
    textPrimaryClass: 'text-white',
    textSecondaryClass: 'text-emerald-200',
    headerClass: 'bg-emerald-950/80 border-emerald-300/15 text-white backdrop-blur-xl',
    dockClass: 'bg-emerald-950/85 border-emerald-300/15 text-white backdrop-blur-xl',
    pillClass: 'bg-emerald-900/50 text-emerald-100 border-emerald-300/20',
    chartGridColor: 'rgba(110,231,183,0.16)',
    chartPalette: ['#34D399', '#22D3EE', '#FBBF24', '#FB7185', '#A78BFA', '#6EE7B7'],
  },
  'vibrant-pulse': {
    id: 'vibrant-pulse',
    name: 'Vibrant Pulse',
    nameI18n: { vi: 'Sóng Sắc Màu', en: 'Vibrant Pulse', zh: '活力脉冲' },
    subtitle: 'Năng lượng cao • Phá băng',
    subtitleI18n: {
      vi: 'Năng lượng cao • Phá băng',
      en: 'High energy • Icebreaker',
      zh: '高能活力 • 课堂破冰',
    },
    isDark: true,
    backdropUrl: '/assets/poll/theme-vibrant-pulse.webp',
    fallbackGradient: 'from-fuchsia-950 via-violet-950 to-slate-950',
    swatchColor: '#701A75',
    accentHex: '#F472B6',
    surfaceClass: 'bg-slate-950/70 border-pink-300/20 backdrop-blur-xl shadow-2xl',
    innerSurfaceClass: 'bg-white/10 border-white/15',
    textPrimaryClass: 'text-white',
    textSecondaryClass: 'text-pink-100',
    headerClass: 'bg-slate-950/75 border-white/15 text-white backdrop-blur-xl',
    dockClass: 'bg-slate-950/85 border-white/15 text-white backdrop-blur-xl',
    pillClass: 'bg-white/15 text-white border-white/20',
    chartGridColor: 'rgba(255,255,255,0.14)',
    chartPalette: ['#F472B6', '#FBBF24', '#38BDF8', '#34D399', '#A78BFA', '#FB7185'],
  },
};

export const POLL_THEME_LIST: PollThemeConfig[] = Object.values(POLL_THEMES);

export function getPollTheme(themeId?: string | null): PollThemeConfig {
  if (themeId && themeId in POLL_THEMES) {
    return POLL_THEMES[themeId as PollThemeId];
  }
  return POLL_THEMES[DEFAULT_POLL_THEME_ID];
}

export function getLocalizedPollThemeName(theme: PollThemeConfig): string {
  return tx(theme.nameI18n);
}

export function getLocalizedPollThemeSubtitle(theme: PollThemeConfig): string {
  return tx(theme.subtitleI18n);
}

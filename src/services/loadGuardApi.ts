import { apiRequestDetailed } from './apiClient.ts';
import { tx } from '../i18n/i18nService.ts';

export type SystemLoadLevel = 'NORMAL' | 'ELEVATED' | 'HIGH' | 'CRITICAL';

export interface SystemLoadStatus {
  ok: boolean;
  enabled: boolean;
  level: SystemLoadLevel;
  loadPercent: number;
  rps: number;
  cpuLoad: number | null;
  ga4Configured?: boolean;
  activeUsers5m?: number | null;
  activeUsers30m?: number | null;
  lockedFeatures: string[];
  retryAfterSec: number;
  message: string;
  isOverride: boolean;
  overrideExpiresIn: number | null;
  updatedAt: string;
}

export const DEFAULT_LOAD_STATUS: SystemLoadStatus = {
  ok: true,
  enabled: true,
  level: 'NORMAL',
  loadPercent: 0,
  rps: 0,
  cpuLoad: null,
  lockedFeatures: [],
  retryAfterSec: 0,
  get message(): string {
    return tx({
      vi: 'Hệ thống đang hoạt động ổn định.',
      en: 'System is operating normally.',
      zh: '系统运行正常。',
    });
  },
  isOverride: false,
  overrideExpiresIn: null,
  updatedAt: '',
};

export function isFeatureLockedByLoad(
  status: Pick<SystemLoadStatus, 'level' | 'lockedFeatures'>,
  featureKey?: string,
): boolean {
  if (status.level !== 'HIGH' && status.level !== 'CRITICAL') {
    return false;
  }
  if (!featureKey) {
    return true;
  }
  return status.lockedFeatures.includes(featureKey);
}

export async function fetchSystemLoadStatus(): Promise<SystemLoadStatus | null> {
  const res = await apiRequestDetailed<SystemLoadStatus>(
    '/api/load_status.php?action=status',
    { method: 'GET' },
    6000,
  );
  if (res.ok && res.data?.ok) {
    return res.data;
  }
  return null;
}

export async function setSystemLoadOverride(
  level: 'AUTO' | SystemLoadLevel,
  durationSec = 600,
  reason = '',
): Promise<SystemLoadStatus | null> {
  const res = await apiRequestDetailed<SystemLoadStatus>(
    '/api/load_status.php?action=set_override',
    {
      method: 'POST',
      body: JSON.stringify({ level, durationSec, reason }),
    },
    8000,
  );
  if (res.ok && res.data?.ok) {
    return res.data;
  }
  return null;
}

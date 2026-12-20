import { useCallback, useEffect, useState } from 'react';
import {
  DEFAULT_LOAD_STATUS,
  fetchSystemLoadStatus,
  isFeatureLockedByLoad,
  setSystemLoadOverride,
  type SystemLoadLevel,
  type SystemLoadStatus,
} from '../services/loadGuardApi';

export function useSystemLoadGuard(enabled: boolean) {
  const [status, setStatus] = useState<SystemLoadStatus>(DEFAULT_LOAD_STATUS);
  const [countdownSec, setCountdownSec] = useState(0);
  const [checking, setChecking] = useState(false);

  const refresh = useCallback(async (isBackground = false) => {
    if (!enabled) return;
    if (!isBackground) setChecking(true);
    try {
      const next = await fetchSystemLoadStatus();
      if (next) {
        setStatus((prev) => {
          const sameLocked =
            prev.lockedFeatures.length === next.lockedFeatures.length &&
            prev.lockedFeatures.every((f, i) => f === next.lockedFeatures[i]);
          if (
            prev.level === next.level &&
            prev.loadPercent === next.loadPercent &&
            prev.retryAfterSec === next.retryAfterSec &&
            prev.message === next.message &&
            sameLocked
          ) {
            return prev;
          }
          return next;
        });
        if (next.level === 'HIGH' || next.level === 'CRITICAL') {
          setCountdownSec((prev) => (prev > 0 ? prev : Math.max(15, next.retryAfterSec || 30)));
        } else {
          setCountdownSec((prev) => (prev === 0 ? prev : 0));
        }
      }
    } finally {
      if (!isBackground) setChecking(false);
    }
  }, [enabled]);

  const applyOverride = useCallback(
    async (level: 'AUTO' | SystemLoadLevel, durationSec = 600) => {
      setChecking(true);
      try {
        const next = await setSystemLoadOverride(level, durationSec);
        if (next) {
          setStatus(next);
          setCountdownSec(
            next.level === 'HIGH' || next.level === 'CRITICAL'
              ? Math.max(15, next.retryAfterSec || 30)
              : 0,
          );
        }
      } finally {
        setChecking(false);
      }
    },
    [],
  );

  // Listen for immediate HTTP 503 loadShed events from any API call
  useEffect(() => {
    if (typeof window === 'undefined') return;
    const onLoadShed = (ev: Event) => {
      const detail = (ev as CustomEvent<{
        level?: SystemLoadLevel;
        loadPercent?: number;
        retryAfterSec?: number;
        message?: string;
        featureKey?: string;
      }>).detail;
      if (!detail) return;
      const lvl: SystemLoadLevel =
        detail.level === 'CRITICAL' || detail.level === 'HIGH' || detail.level === 'ELEVATED'
          ? detail.level
          : 'HIGH';
      const retry = Math.max(15, Number(detail.retryAfterSec ?? 30));
      setStatus((prev) => ({
        ...prev,
        level: lvl,
        loadPercent: Math.max(prev.loadPercent, Number(detail.loadPercent ?? 90)),
        retryAfterSec: retry,
        message: detail.message || prev.message,
        lockedFeatures:
          prev.lockedFeatures.length > 0
            ? prev.lockedFeatures
            : [
                'CREATE_EXAM',
                'IMPORT_BANK',
                'CREATE_GAME',
                'CREATE_POLL',
                'CREATE_DISCUSSION',
                'CREATE_ATTENDANCE',
                'HEAVY_REGRADE',
              ],
      }));
      setCountdownSec(retry);
    };
    window.addEventListener('vne:load-shed', onLoadShed);
    return () => window.removeEventListener('vne:load-shed', onLoadShed);
  }, []);

  // Poll /api/load_status.php every 20s while tab is visible
  useEffect(() => {
    if (!enabled) return;
    void refresh(true);
    const id = window.setInterval(() => {
      if (typeof document !== 'undefined' && document.hidden) return;
      void refresh(true);
    }, 20000);
    return () => window.clearInterval(id);
  }, [enabled, refresh]);

  // Countdown tick while locked -> auto-refresh when reaching 0
  useEffect(() => {
    if (countdownSec <= 0) return;
    const timer = window.setTimeout(() => {
      setCountdownSec((prev) => {
        if (prev <= 1) {
          void refresh(true);
          return 0;
        }
        return prev - 1;
      });
    }, 1000);
    return () => window.clearTimeout(timer);
  }, [countdownSec, refresh]);

  const isLocked = status.level === 'HIGH' || status.level === 'CRITICAL';
  const isFeatureLocked = useCallback(
    (featureKey?: string) => isFeatureLockedByLoad(status, featureKey),
    [status],
  );

  return {
    status,
    countdownSec,
    checking,
    isLocked,
    isFeatureLocked,
    refresh,
    applyOverride,
  };
}

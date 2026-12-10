import React, { useEffect, useState } from 'react';
import {
  Activity,
  AlertTriangle,
  Clock,
  Lock,
  RefreshCw,
  ShieldAlert,
  X,
} from 'lucide-react';
import type { SystemLoadLevel, SystemLoadStatus } from '../../services/loadGuardApi';

interface SystemLoadBannerProps {
  status: SystemLoadStatus;
  countdownSec: number;
  checking: boolean;
  isMasterAdmin?: boolean;
  onRefresh: () => void;
  onSetOverride?: (level: 'AUTO' | SystemLoadLevel) => void;
}

const DISMISS_STORAGE_KEY = 'vne_load_banner_dismissed_level_v1';

export const SystemLoadBanner: React.FC<SystemLoadBannerProps> = ({
  status,
  countdownSec,
  checking,
  isMasterAdmin = false,
  onRefresh,
  onSetOverride,
}) => {
  const { level, loadPercent, message } = status;
  const [dismissedLevel, setDismissedLevel] = useState<string>(() => {
    try {
      return sessionStorage.getItem(DISMISS_STORAGE_KEY) || '';
    } catch {
      return '';
    }
  });

  useEffect(() => {
    if (level === 'NORMAL') {
      setDismissedLevel('');
      try {
        sessionStorage.removeItem(DISMISS_STORAGE_KEY);
      } catch {
        // Ignore storage restrictions
      }
    }
  }, [level]);

  // Show nothing at all when system load is normal (prevents user confusion)
  if (level === 'NORMAL') {
    return null;
  }

  // Allow user to dismiss the warning banner on their UI
  if (
    dismissedLevel === level ||
    (dismissedLevel === 'CRITICAL' && (level === 'ELEVATED' || level === 'HIGH'))
  ) {
    return null;
  }

  const handleDismiss = () => {
    setDismissedLevel(level);
    try {
      sessionStorage.setItem(DISMISS_STORAGE_KEY, level);
    } catch {
      // Ignore storage restrictions
    }
  };

  const isCritical = level === 'CRITICAL';
  const isHigh = level === 'HIGH';

  const palette = isCritical
    ? {
        box: 'border-rose-300 bg-rose-50 text-rose-950',
        badge: 'bg-rose-600 text-white',
        bar: 'bg-rose-600',
        btn: 'bg-rose-600 hover:bg-rose-700 text-white',
      }
    : isHigh
      ? {
          box: 'border-amber-300 bg-amber-50 text-amber-950',
          badge: 'bg-amber-600 text-white',
          bar: 'bg-amber-500',
          btn: 'bg-amber-600 hover:bg-amber-700 text-white',
        }
      : {
          box: 'border-yellow-300 bg-yellow-50/90 text-yellow-950',
          badge: 'bg-yellow-600 text-white',
          bar: 'bg-yellow-500',
          btn: 'bg-yellow-600 hover:bg-yellow-700 text-white',
        };

  return (
    <div
      data-tour="system-load-guard"
      role="status"
      aria-live="polite"
      className={`mb-4 rounded-2xl border p-4 shadow-xs space-y-2.5 ${palette.box}`}
    >
      <div className="flex flex-wrap items-start justify-between gap-3">
        <div className="flex items-start gap-2.5 min-w-0 flex-1">
          {isCritical ? (
            <ShieldAlert className="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
          ) : isHigh ? (
            <Lock className="w-5 h-5 text-amber-600 shrink-0 mt-0.5" />
          ) : (
            <AlertTriangle className="w-5 h-5 text-yellow-600 shrink-0 mt-0.5" />
          )}
          <div className="space-y-1 min-w-0">
            <div className="flex flex-wrap items-center gap-2">
              <span className={`px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider ${palette.badge}`}>
                {isCritical
                  ? 'Tải khẩn cấp — Tạm khóa tính năng phụ'
                  : isHigh
                    ? 'Tải cao — Đang tạm khóa tạo mới'
                    : 'Cảnh báo tải tăng cao'}
              </span>
              <span className="text-xs font-extrabold inline-flex items-center gap-1">
                <Activity className="w-3.5 h-3.5" />
                Mức tải hiện tại: {loadPercent}%
              </span>
              {countdownSec > 0 && (
                <span className="text-xs font-mono font-bold px-2 py-0.5 rounded-md bg-white/80 border border-current/20 inline-flex items-center gap-1">
                  <Clock className="w-3 h-3" />
                  Thử lại sau {countdownSec}s
                </span>
              )}
            </div>
            <p className="text-xs leading-relaxed font-medium">{message}</p>
            {(isHigh || isCritical) && (
              <p className="text-[11px] opacity-85">
                <strong>Vẫn hoạt động 100%:</strong> Sinh viên đang làm bài thi, tự động lưu/nộp bài và bảng giám sát ca thi đang chạy. Các nút tạo mới đề thi, import Excel, tạo Game/Poll/Thảo luận mới sẽ tự mở lại ngay khi hệ thống hạ tải.
              </p>
            )}
          </div>
        </div>

        <div className="flex items-center gap-2 shrink-0">
          {isMasterAdmin && onSetOverride && (
            <button
              type="button"
              disabled={checking}
              onClick={() => onSetOverride('AUTO')}
              className="px-3 py-1.5 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-ink-800 text-xs font-bold transition"
            >
              Mở khóa (Tự động)
            </button>
          )}
          <button
            type="button"
            disabled={checking}
            onClick={onRefresh}
            className={`px-3 py-1.5 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 transition ${palette.btn}`}
          >
            <RefreshCw className={`w-3.5 h-3.5 ${checking ? 'animate-spin' : ''}`} />
            Kiểm tra lại
          </button>
          <button
            type="button"
            onClick={handleDismiss}
            className="p-1.5 rounded-xl bg-white/70 hover:bg-white border border-current/15 text-current transition"
            title="Tắt thông báo này"
            aria-label="Tắt thông báo cảnh báo tải"
          >
            <X className="w-4 h-4" />
          </button>
        </div>
      </div>

      <div className="w-full h-1.5 rounded-full bg-white/70 overflow-hidden">
        <div
          className={`h-full rounded-full transition-all duration-500 ${palette.bar}`}
          style={{ width: `${Math.min(100, Math.max(8, loadPercent))}%` }}
        />
      </div>
    </div>
  );
};

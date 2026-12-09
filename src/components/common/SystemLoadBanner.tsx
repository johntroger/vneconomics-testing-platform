import React from 'react';
import {
  Activity,
  AlertTriangle,
  Clock,
  Lock,
  RefreshCw,
  ShieldAlert,
  ShieldCheck,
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

export const SystemLoadBanner: React.FC<SystemLoadBannerProps> = ({
  status,
  countdownSec,
  checking,
  isMasterAdmin = false,
  onRefresh,
  onSetOverride,
}) => {
  const { level, loadPercent, rps, message, isOverride } = status;

  if (level === 'NORMAL' && !isMasterAdmin) {
    return null;
  }

  if (level === 'NORMAL' && isMasterAdmin) {
    return (
      <div
        data-tour="system-load-guard"
        className="mb-3 rounded-xl border border-emerald-200 bg-emerald-50/70 px-3.5 py-2 flex flex-wrap items-center justify-between gap-2 text-xs"
      >
        <div className="flex items-center gap-2 text-emerald-900">
          <ShieldCheck className="w-4 h-4 text-emerald-600 shrink-0" />
          <span className="font-bold">Bảo vệ tải hệ thống: Ổn định ({loadPercent}%)</span>
          <span className="text-[11px] text-emerald-700 hidden sm:inline">
            • {rps} req/s {isOverride ? '• Đang đặt thủ công' : '• Tự động'}
          </span>
        </div>
        <div className="flex items-center gap-1.5 flex-wrap">
          {onSetOverride && (
            <>
              <button
                type="button"
                disabled={checking}
                onClick={() => onSetOverride('HIGH')}
                className="px-2.5 py-1 rounded-lg border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-900 text-[11px] font-bold transition"
                title="Bật chế độ khóa tạm tính năng tạo mới trong 10 phút để giảm tải"
              >
                Khóa tạm tải cao
              </button>
              <button
                type="button"
                disabled={checking}
                onClick={() => onSetOverride('CRITICAL')}
                className="px-2.5 py-1 rounded-lg border border-rose-300 bg-rose-50 hover:bg-rose-100 text-rose-800 text-[11px] font-bold transition"
                title="Bật chế độ khẩn cấp: ưu tiên 100% cho ca thi đang diễn ra"
              >
                Chế độ khẩn cấp
              </button>
              {isOverride && (
                <button
                  type="button"
                  disabled={checking}
                  onClick={() => onSetOverride('AUTO')}
                  className="px-2.5 py-1 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-ink-700 text-[11px] font-bold transition"
                >
                  Về Tự động
                </button>
              )}
            </>
          )}
          <button
            type="button"
            disabled={checking}
            onClick={onRefresh}
            className="p-1.5 rounded-lg border border-emerald-200 bg-white hover:bg-emerald-50 text-emerald-700 transition"
            aria-label="Kiểm tra lại tải hệ thống"
          >
            <RefreshCw className={`w-3.5 h-3.5 ${checking ? 'animate-spin' : ''}`} />
          </button>
        </div>
      </div>
    );
  }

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
        <div className="flex items-start gap-2.5 min-w-0">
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

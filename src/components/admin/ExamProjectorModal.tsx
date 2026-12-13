import React, { useEffect, useState } from 'react';
import QRCode from 'qrcode';
import { Activity, Copy, X } from 'lucide-react';
import type { Course, Exam, ExamAttempt, ExamShift } from '../../types/exam';
import { resolveAttemptAvatarId } from '../../utils/examWaitingRoom';
import { GameAvatarBadge } from '../game/GameAvatarBadge';
import { useTranslation } from '../../i18n';

interface ExamProjectorModalProps {
  selectedCourse?: Course;
  selectedShift?: ExamShift | null;
  selectedExam?: Exam;
  shiftScopedAttempts: ExamAttempt[];
  onClose: () => void;
}

export const ExamProjectorModal: React.FC<ExamProjectorModalProps> = ({
  selectedCourse,
  selectedShift,
  selectedExam,
  shiftScopedAttempts,
  onClose,
}) => {
  const { tx } = useTranslation();
  const [copied, setCopied] = useState(false);
  const [qrDataUrl, setQrDataUrl] = useState('');

  const activePin = selectedShift?.roomPin ?? selectedExam?.roomPin ?? '';
  const activeTitle = selectedShift?.title ?? selectedExam?.title ?? '';
  const activeStatus = selectedShift?.status ?? selectedExam?.status ?? 'OPEN';
  const joinUrl = typeof window !== 'undefined' ? `${window.location.origin}/?pin=${activePin}` : '';

  useEffect(() => {
    if (!joinUrl) return;
    let cancelled = false;
    QRCode.toDataURL(joinUrl, {
      width: 240,
      margin: 2,
      color: { dark: '#0f172a', light: '#ffffff' },
    })
      .then((url) => {
        if (!cancelled) setQrDataUrl(url);
      })
      .catch(() => {});
    return () => {
      cancelled = true;
    };
  }, [joinUrl]);

  const activeParticipants = shiftScopedAttempts.filter(
    (a) =>
      a.status === 'IN_PROGRESS' ||
      a.status === 'PAUSED' ||
      a.status === 'LOCKED',
  );

  return (
    <div className="fixed inset-0 z-50 bg-slate-950/95 text-white overflow-y-auto p-4 sm:p-8 flex flex-col items-center justify-center gap-4">
      <button
        type="button"
        onClick={onClose}
        className="fixed top-4 right-4 z-10 h-10 px-4 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold flex items-center gap-1.5"
      >
        <X className="w-4 h-4" />{' '}
        {tx({ vi: 'Đóng màn hình chiếu', en: 'Close Projector View', zh: '关闭投影视图' })}
      </button>

      <div className="max-w-4xl w-full bg-slate-900/90 border border-white/15 rounded-3xl p-6 sm:p-8 shadow-2xl flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
        <div className="flex-1 space-y-4">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-500/20 border border-brand-400/30 text-brand-200 text-xs font-bold">
            {selectedCourse
              ? `${selectedCourse.code} — ${selectedCourse.name}`
              : tx({ vi: 'Phòng thi trực tuyến', en: 'Online Exam Room', zh: '在线考场' })}
          </div>
          <h2 className="text-xl sm:text-2xl font-extrabold text-white">
            {activeTitle}
          </h2>
          <div>
            <p className="text-xs font-bold uppercase tracking-widest text-slate-400">
              {tx({
                vi: 'Sinh viên quét mã QR hoặc nhập Mã phòng thi (6 số):',
                en: 'Students scan the QR code or enter the 6-digit Room Code:',
                zh: '学生扫描二维码或输入 6 位考场码：',
              })}
            </p>
            <div className="text-6xl sm:text-8xl font-mono font-black tracking-[0.18em] text-amber-300 mt-2 select-all">
              {activePin}
            </div>
          </div>
          <div className="flex flex-wrap items-center justify-center md:justify-start gap-2.5 pt-2">
            <button
              type="button"
              onClick={() => {
                navigator.clipboard?.writeText(joinUrl).then(() => {
                  setCopied(true);
                  window.setTimeout(() => setCopied(false), 2000);
                }).catch(() => {});
              }}
              className="h-10 px-4 rounded-xl bg-brand-600 hover:bg-brand-500 text-white text-xs font-bold flex items-center gap-2"
            >
              <Copy className="w-4 h-4" />
              {copied
                ? tx({ vi: 'Đã sao chép đường dẫn!', en: 'Link copied!', zh: '链接已复制！' })
                : tx({ vi: 'Sao chép link vào phòng', en: 'Copy room link', zh: '复制考场链接' })}
            </button>
            <span
              className={`px-3 py-2 rounded-xl text-xs font-bold ${
                activeStatus === 'OPEN'
                  ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30'
                  : activeStatus === 'WAITING'
                    ? 'bg-indigo-500/25 text-indigo-200 border border-indigo-400/40'
                    : 'bg-amber-500/20 text-amber-200 border border-amber-400/30'
              }`}
            >
              {activeStatus === 'OPEN'
                ? tx({
                    vi: '● Đang mở cho sinh viên',
                    en: '● Open for students',
                    zh: '● 考场已向学生开放',
                  })
                : activeStatus === 'WAITING'
                  ? tx({
                      vi: '● Đang mở Phòng chờ Điểm danh (Chưa tính giờ)',
                      en: '● Waiting Room Open (Timer paused)',
                      zh: '● 集中候考室开放中（尚未计时）',
                    })
                  : `${tx({ vi: 'Trạng thái:', en: 'Status:', zh: '状态：' })} ${activeStatus}`}
            </span>
          </div>
          <p className="text-xs font-mono text-slate-400 break-all">
            {joinUrl}
          </p>
        </div>

        <div className="bg-white p-4 rounded-3xl shadow-xl shrink-0">
          {qrDataUrl ? (
            <img
              src={qrDataUrl}
              alt={`QR ${activePin}`}
              className="w-48 h-48 sm:w-56 sm:h-56 rounded-xl"
            />
          ) : (
            <div className="w-48 h-48 sm:w-56 sm:h-56 rounded-xl bg-slate-100 animate-pulse" />
          )}
          <p className="text-[11px] font-bold text-ink-700 text-center mt-2">
            {tx({
              vi: `Quét Camera để điền sẵn PIN ${activePin}`,
              en: `Scan with Camera to prefill PIN ${activePin}`,
              zh: `相机扫码自动填入 PIN ${activePin}`,
            })}
          </p>
        </div>
      </div>

      {/* Kahoot-style Student Lobby Roster on Projector */}
      <div className="max-w-4xl w-full bg-slate-900/90 border border-white/15 rounded-3xl p-5 shadow-xl space-y-3">
        <div className="flex flex-wrap items-center justify-between gap-2">
          <h3 className="text-sm sm:text-base font-extrabold text-white flex items-center gap-2">
            <Activity className="w-4 h-4 text-emerald-400" />
            <span>
              {tx({
                vi: `Sảnh Thí sinh Đã Vào Phòng (${activeParticipants.length})`,
                en: `Students Checked In (${activeParticipants.length})`,
                zh: `已入场考生大厅 (${activeParticipants.length})`,
              })}
            </span>
          </h3>
          <span className="text-xs text-slate-400">
            {tx({
              vi: 'Sinh viên có thể chọn linh vật riêng ngay trên màn hình chờ',
              en: 'Students can pick their mascot avatar in the waiting room',
              zh: '学生可在候考室自选专属虚拟形象',
            })}
          </span>
        </div>
        {activeParticipants.length === 0 ? (
          <div className="rounded-2xl border border-dashed border-white/15 p-6 text-center text-xs sm:text-sm text-slate-400">
            {tx({
              vi: `Đang chờ sinh viên quét QR hoặc nhập mã PIN ${activePin} để vào phòng...`,
              en: `Waiting for students to scan QR or enter PIN ${activePin}...`,
              zh: `正在等待学生扫码或输入 PIN 码 ${activePin} 进入考场...`,
            })}
          </div>
        ) : (
          <div className="flex flex-wrap gap-2.5 max-h-56 overflow-y-auto pr-1">
            {activeParticipants.map((p) => (
              <div
                key={p.id}
                className="px-3 py-2 rounded-2xl bg-slate-800/90 border border-white/15 flex items-center gap-2.5 shadow-md"
              >
                <GameAvatarBadge
                  avatarId={resolveAttemptAvatarId(p)}
                  size="sm"
                />
                <div>
                  <div className="text-xs sm:text-sm font-extrabold text-white leading-tight">
                    {p.studentName}
                  </div>
                  <div className="text-[10px] font-mono text-indigo-300">
                    {p.studentCode}
                  </div>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
};

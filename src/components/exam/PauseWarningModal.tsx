import React, { useEffect, useState } from 'react';
import { CheckCircle2, KeyRound, Lock, RefreshCw, ShieldAlert } from 'lucide-react';
import { useTranslation } from '../../i18n';

interface PauseWarningModalProps {
  isOpen: boolean;
  isLocked: boolean;
  reason: string;
  leaveCount: number;
  maxLeaveCount: number;
  totalAwaySeconds: number;
  lockedWaitSeconds: number;
  onResumeWarning: () => void;
  onSendUnlockNote: (note: string) => void;
  onVerifyRescuePin: (pin: string) => boolean;
}

const QUICK_REASON_CHIPS = [
  { vi: 'Có cuộc gọi đến', en: 'Incoming phone call', zh: '有来电打断' },
  { vi: 'Lỡ chạm thanh thông báo', en: 'Accidentally tapped notification', zh: '误触通知栏' },
  { vi: 'Mất kết nối mạng 4G/Wi-Fi', en: 'Lost 4G/Wi-Fi connection', zh: '4G/Wi-Fi 网络断开' },
] as const;

export const PauseWarningModal: React.FC<PauseWarningModalProps> = ({
  isOpen,
  isLocked,
  reason,
  leaveCount,
  maxLeaveCount,
  totalAwaySeconds,
  lockedWaitSeconds,
  onResumeWarning,
  onSendUnlockNote,
  onVerifyRescuePin,
}) => {
  const { tx } = useTranslation();
  const [noteInput, setNoteInput] = useState('');
  const [noteSent, setNoteSent] = useState(false);
  const [showPinForm, setShowPinForm] = useState(false);
  const [pinInput, setPinInput] = useState('');
  const [pinError, setPinError] = useState('');
  const [liveWait, setLiveWait] = useState(lockedWaitSeconds);

  useEffect(() => {
    setLiveWait(lockedWaitSeconds);
  }, [lockedWaitSeconds]);

  useEffect(() => {
    if (!isOpen || !isLocked) return;
    const id = window.setInterval(() => {
      setLiveWait((s) => s + 1);
    }, 1000);
    return () => window.clearInterval(id);
  }, [isLocked, isOpen]);

  if (!isOpen) return null;

  const handleChipClick = (chip: string) => {
    setNoteInput(chip);
    onSendUnlockNote(chip);
    setNoteSent(true);
  };

  const handleNoteSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!noteInput.trim()) return;
    onSendUnlockNote(noteInput.trim());
    setNoteSent(true);
  };

  const handlePinSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const ok = onVerifyRescuePin(pinInput);
    if (!ok) {
      setPinError(
        tx({
          vi: 'Mã PIN cứu hộ không đúng. Vui lòng nhờ Giảng viên kiểm tra.',
          en: 'Invalid rescue PIN. Please ask your instructor to verify.',
          zh: '救援 PIN 码不正确，请联系教师核实。',
        }),
      );
      return;
    }
    setPinError('');
    setPinInput('');
    setShowPinForm(false);
  };

  return (
    <div className="fixed inset-0 z-[85] bg-ink-900/95 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
      <div className="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 p-4 sm:p-6 text-ink-900 max-h-[90dvh] overflow-y-auto">
        {!isLocked ? (
          <>
            <div className="flex items-center gap-3 mb-4">
              <div className="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                <ShieldAlert className="w-6 h-6" />
              </div>
              <div>
                <span className="text-[11px] font-bold uppercase tracking-wider text-amber-700">
                  {tx({
                    vi: 'Cảnh báo Rời màn hình',
                    en: 'Screen Exit Warning',
                    zh: '切屏警告',
                  })}
                </span>
                <h3 className="text-lg font-bold text-ink-900">
                  {tx({
                    vi: 'Bài thi tạm dừng bảo vệ đề',
                    en: 'Exam paused for integrity protection',
                    zh: '试卷已暂停以保护试题安全',
                  })}
                </h3>
              </div>
            </div>

            <div className="bg-amber-50 border border-amber-200 rounded-xl p-3.5 text-sm text-amber-900 mb-4">
              <p className="font-semibold mb-1">
                {reason ||
                  tx({
                    vi: 'Phát hiện bạn vừa rời khỏi màn hình làm bài.',
                    en: 'Detected that you left the exam screen.',
                    zh: '检测到您离开了考试屏幕。',
                  })}
              </p>
              <p className="text-xs text-amber-800">
                {tx({
                  vi: `Số lần vi phạm: ${leaveCount}/${maxLeaveCount} • Tổng thời gian vắng mặt: ${totalAwaySeconds}s. Nếu chạm ngưỡng ${maxLeaveCount} lần, bài thi sẽ khóa chờ Giảng viên phê duyệt.`,
                  en: `Violations: ${leaveCount}/${maxLeaveCount} • Total away time: ${totalAwaySeconds}s. Reaching ${maxLeaveCount} violations will lock the exam pending instructor approval.`,
                  zh: `违规次数：${leaveCount}/${maxLeaveCount} • 累计离开时长：${totalAwaySeconds} 秒。达到 ${maxLeaveCount} 次将锁定试卷并等待教师审批。`,
                })}
              </p>
            </div>

            <button
              type="button"
              onClick={onResumeWarning}
              className="w-full py-3.5 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm transition flex items-center justify-center gap-2 shadow-sm"
            >
              <CheckCircle2 className="w-4 h-4" />
              {tx({
                vi: 'Tôi đã quay lại — Tiếp tục làm bài',
                en: 'I am back — Resume Exam',
                zh: '我已返回 — 继续答题',
              })}
            </button>
          </>
        ) : (
          <>
            <div className="flex items-center gap-3 mb-4">
              <div className="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                <Lock className="w-6 h-6" />
              </div>
              <div>
                <span className="text-[11px] font-bold uppercase tracking-wider text-brand-600">
                  {tx({
                    vi: 'Trạng thái chờ duyệt trực tuyến',
                    en: 'Pending Online Approval',
                    zh: '等待在线审批状态',
                  })}
                </span>
                <h3 className="text-lg font-bold text-ink-900 leading-tight">
                  {tx({
                    vi: 'Bài thi đã tạm dừng an toàn',
                    en: 'Exam safely paused',
                    zh: '试卷已安全暂停',
                  })}
                </h3>
              </div>
            </div>

            <div className="bg-slate-50 border border-slate-200 rounded-xl p-3.5 mb-4 space-y-2">
              <div className="flex items-center gap-2 text-xs font-semibold text-support-600">
                <RefreshCw className="w-3.5 h-3.5 animate-spin" />
                <span>
                  {tx({
                    vi: 'Đang chờ Giảng viên phê duyệt (Tự cập nhật mỗi 3s — KHÔNG tải lại trang)',
                    en: 'Waiting for instructor approval (auto-refreshes every 3s — DO NOT reload)',
                    zh: '正在等待教师审批（每 3 秒自动同步 — 请勿刷新页面）',
                  })}
                </span>
              </div>
              <p className="text-xs text-ink-600 leading-relaxed">
                {tx({
                  vi: 'Hệ thống đã lưu toàn bộ câu trả lời của bạn. Thời gian chờ duyệt hiện tại:',
                  en: 'All your answers have been saved. Current waiting time:',
                  zh: '系统已保存您所有的作答记录。当前等待审批时长：',
                })}{' '}
                <strong className="font-mono text-ink-900">{liveWait}s</strong>{' '}
                {tx({
                  vi: '(Giảng viên có thể bấm Accept + Bù giờ để bạn thi tiếp hoặc dùng PIN cứu hộ).',
                  en: '(The instructor can click Accept + Add Time to unlock your exam or provide a rescue PIN).',
                  zh: '（教师可点击同意并加时，或使用救援 PIN 为您解锁继续作答）。',
                })}
              </p>
            </div>

            <div className="mb-4">
              <p className="text-xs font-semibold text-ink-700 mb-2">
                {tx({
                  vi: 'Chọn nhanh lý do gửi lên bàn Giảng viên (1 chạm):',
                  en: 'Quickly send a reason to your instructor (1 tap):',
                  zh: '一键快速向教师说明原因：',
                })}
              </p>
              <div className="flex flex-wrap gap-2 mb-2.5">
                {QUICK_REASON_CHIPS.map((chip) => {
                  const chipText = tx(chip);
                  return (
                    <button
                      key={chip.vi}
                      type="button"
                      onClick={() => handleChipClick(chipText)}
                      className={`text-xs px-3 py-1.5 rounded-full border font-medium transition ${
                        noteInput === chipText
                          ? 'bg-brand-600 text-white border-brand-600'
                          : 'bg-white text-ink-700 border-slate-300 hover:border-brand-400'
                      }`}
                    >
                      {chipText}
                    </button>
                  );
                })}
              </div>

              <form onSubmit={handleNoteSubmit} className="flex gap-2">
                <input
                  type="text"
                  value={noteInput}
                  onChange={(e) => {
                    setNoteInput(e.target.value);
                    setNoteSent(false);
                  }}
                  placeholder={tx({
                    vi: 'Hoặc nhập giải trình ngắn khác...',
                    en: 'Or enter another short explanation...',
                    zh: '或输入其他简短说明...',
                  })}
                  maxLength={120}
                  className="flex-1 min-w-0 text-xs px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-500"
                />
                <button
                  type="submit"
                  className="px-3 py-2 rounded-lg bg-ink-900 text-white text-xs font-semibold hover:bg-ink-800 shrink-0 whitespace-nowrap"
                >
                  {tx({ vi: 'Gửi', en: 'Send', zh: '发送' })}
                </button>
              </form>
              {noteSent && (
                <p className="text-[11px] text-support-600 font-medium mt-1.5">
                  {tx({
                    vi: '✓ Đã gửi lý do lên Live Proctoring Dashboard của Giảng viên.',
                    en: '✓ Reason sent to the Instructor Live Proctoring Dashboard.',
                    zh: '✓ 已将说明发送至教师实时监考面板。',
                  })}
                </p>
              )}
            </div>

            <div className="border-t border-slate-200 pt-3">
              {!showPinForm ? (
                <button
                  type="button"
                  onClick={() => setShowPinForm(true)}
                  className="w-full py-2.5 px-3 rounded-xl border border-slate-300 text-ink-700 text-xs font-semibold hover:bg-slate-50 flex items-center justify-center gap-1.5"
                >
                  <KeyRound className="w-3.5 h-3.5 shrink-0" />
                  <span>
                    {tx({
                      vi: 'Giảng viên đứng cạnh? Nhập PIN cứu hộ để mở khóa ngay',
                      en: 'Instructor nearby? Enter rescue PIN to unlock immediately',
                      zh: '教师在旁？输入救援 PIN 码立即解锁',
                    })}
                  </span>
                </button>
              ) : (
                <form onSubmit={handlePinSubmit} className="space-y-2">
                  <div className="flex gap-2">
                    <input
                      type="password"
                      inputMode="numeric"
                      maxLength={6}
                      value={pinInput}
                      onChange={(e) => setPinInput(e.target.value)}
                      placeholder={tx({
                        vi: 'PIN cứu hộ (4–6 số)',
                        en: 'Rescue PIN (4–6 digits)',
                        zh: '救援 PIN 码（4–6 位）',
                      })}
                      className="flex-1 min-w-0 text-sm font-mono tracking-widest px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-500"
                    />
                    <button
                      type="submit"
                      className="px-4 py-2 rounded-lg bg-support-600 text-white text-xs font-semibold hover:bg-support-700 shrink-0 whitespace-nowrap"
                    >
                      {tx({ vi: 'Mở khóa', en: 'Unlock', zh: '解锁' })}
                    </button>
                  </div>
                  {pinError && <p className="text-xs text-rose-600 font-medium">{pinError}</p>}
                </form>
              )}
            </div>
          </>
        )}
      </div>
    </div>
  );
};

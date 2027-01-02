import React, { useState } from 'react';
import { CheckCircle2, MessageCircleHeart, Send, Star } from 'lucide-react';
import { useTranslation } from '../../i18n';
import { submitExitTicket } from '../../services/academyProApi';

interface Props {
  sessionId: string;
  classId: string;
  studentCode: string;
  studentName: string;
}

export const ExitTicket60sCard: React.FC<Props> = ({
  sessionId,
  classId,
  studentCode,
  studentName,
}) => {
  const { tx } = useTranslation();
  const [score, setScore] = useState(4);
  const [keyTakeaway, setKeyTakeaway] = useState('');
  const [muddiestPoint, setMuddiestPoint] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [submitted, setSubmitted] = useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setSubmitting(true);
    const res = await submitExitTicket({
      sessionId,
      classId,
      studentCode,
      studentName,
      understandingScore: score,
      keyTakeaway,
      muddiestPoint,
    });
    setSubmitting(false);
    if (res.ok) {
      setSubmitted(true);
    }
  };

  if (submitted) {
    return (
      <div className="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
        <CheckCircle2 className="w-4 h-4 shrink-0" />
        <span>
          {tx({
            vi: 'Cảm ơn bạn! Phản hồi 60 giây cuối buổi đã được gửi tới giảng viên.',
            en: 'Thank you! Your 60-second Exit Ticket has been sent to the instructor.',
            zh: '感谢反馈！您的 60 秒课后总结已发送给任课教师。',
          })}
        </span>
      </div>
    );
  }

  return (
    <form
      onSubmit={handleSubmit}
      className="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-200 space-y-3 text-left"
    >
      <div className="flex items-center gap-2">
        <MessageCircleHeart className="w-4 h-4 text-indigo-600 shrink-0" />
        <div>
          <div className="text-xs font-extrabold text-indigo-950">
            {tx({
              vi: 'Phiếu Phản hồi 60 Giây cuối buổi (Exit Ticket — Tùy chọn)',
              en: '60-Second Exit Ticket (Optional Reflection)',
              zh: '课后 60 秒学习反馈卡（选填）',
            })}
          </div>
          <div className="text-[11px] text-indigo-700">
            {tx({
              vi: 'Giúp giảng viên nắm ngay chỗ cả lớp còn mơ hồ để giải đáp đầu buổi sau.',
              en: 'Help your instructor spot muddiest points to clarify next class.',
              zh: '帮助老师快速了解本节课的难点，以便下节课重点答疑。',
            })}
          </div>
        </div>
      </div>

      <div>
        <div className="text-[11px] font-bold text-ink-700 mb-1">
          {tx({ vi: '1. Mức độ hiểu bài hôm nay (1–5 sao)', en: '1. Today’s comprehension (1–5 stars)', zh: '1. 本节课理解程度（1–5 星）' })}
        </div>
        <div className="flex items-center gap-1.5">
          {[1, 2, 3, 4, 5].map((n) => (
            <button
              key={n}
              type="button"
              onClick={() => setScore(n)}
              className={`px-2.5 py-1.5 rounded-xl border text-xs font-extrabold inline-flex items-center gap-1 transition ${
                score >= n
                  ? 'bg-amber-400 border-amber-500 text-amber-950'
                  : 'bg-white border-slate-200 text-ink-500'
              }`}
            >
              <Star className="w-3.5 h-3.5 fill-current" />
              <span>{n}</span>
            </button>
          ))}
        </div>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
        <div>
          <label className="block text-[11px] font-bold text-ink-700 mb-1">
            {tx({ vi: '2. Một ý cốt lõi nhớ nhất', en: '2. Key takeaway', zh: '2. 印象最深的核心收获' })}
          </label>
          <input
            type="text"
            value={keyTakeaway}
            onChange={(e) => setKeyTakeaway(e.target.value)}
            placeholder={tx({ vi: 'VD: Quy luật cung cầu...', en: 'e.g., Supply & demand shift...', zh: '例如：供求曲线移动规律...' })}
            className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-white text-xs"
          />
        </div>
        <div>
          <label className="block text-[11px] font-bold text-ink-700 mb-1">
            {tx({ vi: '3. Điểm còn mơ hồ nhất (Muddiest Point)', en: '3. Muddiest point', zh: '3. 最困惑的知识点' })}
          </label>
          <input
            type="text"
            value={muddiestPoint}
            onChange={(e) => setMuddiestPoint(e.target.value)}
            placeholder={tx({ vi: 'VD: Cách tính hệ số co giãn...', en: 'e.g., Midpoint elasticity math...', zh: '例如：中点弹性计算公式...' })}
            className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-white text-xs"
          />
        </div>
      </div>

      <button
        type="submit"
        disabled={submitting}
        className="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5"
      >
        <Send className="w-3.5 h-3.5" />
        <span>
          {submitting
            ? tx({ vi: 'Đang gửi...', en: 'Submitting...', zh: '提交中...' })
            : tx({ vi: 'Gửi phản hồi 60s', en: 'Submit 60s Exit Ticket', zh: '提交 60 秒反馈' })}
        </span>
      </button>
    </form>
  );
};

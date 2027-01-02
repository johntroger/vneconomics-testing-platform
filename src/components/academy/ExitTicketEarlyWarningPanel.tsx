import React, { useEffect, useMemo, useState } from 'react';
import {
  AlertTriangle,
  CheckCircle2,
  Mail,
  MessageCircleHeart,
  Radar,
  RefreshCw,
} from 'lucide-react';
import { useTranslation } from '../../i18n';
import {
  fetchExitTickets,
  queueEarlyWarningNudges,
} from '../../services/academyProApi';
import {
  buildBehavioralNudgeEmail,
  clusterExitTicketResponses,
  computeStudentRiskProfile,
} from '../../utils/earlyWarningEngine';
import type { ExitTicketEntry } from '../../types/academyPro';
import type { Course, ExamAttempt } from '../../types/exam';

interface Props {
  selectedCourse: Course | undefined;
  attempts: ExamAttempt[];
}

export const ExitTicketEarlyWarningPanel: React.FC<Props> = ({
  selectedCourse,
  attempts,
}) => {
  const { tx } = useTranslation();
  const [tickets, setTickets] = useState<ExitTicketEntry[]>([]);
  const [loading, setLoading] = useState(false);
  const [sending, setSending] = useState(false);
  const [nudgeResult, setNudgeResult] = useState('');

  const reload = async () => {
    setLoading(true);
    const list = await fetchExitTickets();
    setTickets(list);
    setLoading(false);
  };

  useEffect(() => {
    void reload();
  }, []);

  const ticketAnalytics = useMemo(() => clusterExitTicketResponses(tickets, 6), [tickets]);

  // Build Explainable Early-Warning Profiles from real exam attempts + Exit Tickets
  const riskProfiles = useMemo(() => {
    const submitted = attempts.filter(
      (a) => a.status === 'SUBMITTED' || a.status === 'AUTO_SUBMITTED',
    );
    const scores = submitted.map((a) => a.scale10Score).sort((a, b) => a - b);
    const medianScore =
      scores.length > 0 ? scores[Math.floor(scores.length / 2)] : null;

    const byStudent = new Map<
      string,
      {
        code: string;
        name: string;
        email?: string;
        className?: string;
        scores: number[];
        understanding: number[];
      }
    >();

    for (const att of submitted) {
      const code = att.studentCode.trim().toUpperCase();
      const cur = byStudent.get(code) ?? {
        code,
        name: att.studentName,
        email: att.studentEmail,
        className: att.className,
        scores: [],
        understanding: [],
      };
      cur.scores.push(att.scale10Score);
      byStudent.set(code, cur);
    }

    for (const tk of tickets) {
      const code = tk.studentCode.trim().toUpperCase();
      const cur = byStudent.get(code) ?? {
        code,
        name: tk.studentName || code,
        scores: [],
        understanding: [],
      };
      cur.understanding.push(tk.understandingScore);
      byStudent.set(code, cur);
    }

    return Array.from(byStudent.values())
      .map((s) => {
        const avgExam =
          s.scores.length > 0
            ? s.scores.reduce((a, b) => a + b, 0) / s.scores.length
            : null;
        return computeStudentRiskProfile({
          studentCode: s.code,
          studentName: s.name,
          studentEmail: s.email,
          className: s.className,
          absencePercent: 0,
          consecutiveAbsences: 0,
          lmsCompletionPercent: avgExam !== null && avgExam < 5 ? 25 : 70,
          examScore10: avgExam,
          classMedianExam10: medianScore,
          recentUnderstandingScores: s.understanding,
        });
      })
      .filter((p) => p.riskScore >= 20)
      .sort((a, b) => b.riskScore - a.riskScore);
  }, [attempts, tickets]);

  const handleSendNudges = async () => {
    const withEmail = riskProfiles.filter((p) => p.studentEmail && p.studentEmail.includes('@'));
    if (withEmail.length === 0) {
      setNudgeResult(
        tx({
          vi: 'Chưa có sinh viên nguy cơ nào có địa chỉ email hợp lệ để gửi.',
          en: 'No at-risk students with valid email addresses found.',
          zh: '暂无拥有有效邮箱的预警学生。',
        }),
      );
      return;
    }
    setSending(true);
    setNudgeResult('');
    const courseTitle = selectedCourse?.name ?? 'VNEconomics';
    const lmsUrl =
      typeof window !== 'undefined' ? `${window.location.origin}/lms` : 'https://staging-store.vneconomics.com/lms';
    const payloads = withEmail.slice(0, 30).map((p) => {
      const mail = buildBehavioralNudgeEmail(p, courseTitle, lmsUrl);
      return { email: p.studentEmail as string, ...mail };
    });
    const res = await queueEarlyWarningNudges(payloads);
    setSending(false);
    setNudgeResult(
      tx({
        vi: `Đã đưa ${res.queued} thư khích lệ học tập vào hàng đợi gửi email.`,
        en: `Queued ${res.queued} supportive behavioral advising emails.`,
        zh: `已将 ${res.queued} 封学习关怀提醒邮件加入发送队列。`,
      }),
    );
  };

  return (
    <div className="space-y-4">
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4">
        <div className="flex flex-wrap items-start justify-between gap-3">
          <div>
            <div className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 text-[11px] font-bold mb-1.5">
              <Radar className="w-3.5 h-3.5" />
              <span>Harvard One-Minute Paper · Starfish Early-Warning</span>
            </div>
            <h3 className="text-base font-extrabold text-ink-900">
              {tx({
                vi: '13.4 Exit Ticket 60 Giây & Radar Cảnh báo Sớm Có Giải thích',
                en: '13.4 60-Second Exit Tickets & Explainable Early-Warning Radar',
                zh: '13.4 课后 60 秒反馈卡与可解释学业预警雷达',
              })}
            </h3>
            <p className="text-xs text-ink-600 mt-0.5">
              {tx({
                vi: 'Sinh viên gửi phản hồi cuối buổi ngay sau khi quét QR Điểm danh (/attend). Hệ thống tự gom nhóm điểm mơ hồ nhất và lọc sớm sinh viên cần hỗ trợ.',
                en: 'Students submit 60s reflections right after QR attendance (/attend). Automatically clusters muddiest points and flags at-risk learners with transparent reasons.',
                zh: '学生扫码考勤 (/attend) 后可顺手提交 60 秒课后反馈，系统自动聚类困惑主题并标记学业预警学生。',
              })}
            </p>
          </div>
          <div className="flex items-center gap-2">
            <button
              type="button"
              onClick={reload}
              disabled={loading}
              className="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-ink-700 hover:bg-slate-50 inline-flex items-center gap-1.5"
            >
              <RefreshCw className={`w-3.5 h-3.5 ${loading ? 'animate-spin' : ''}`} />
              <span>{tx({ vi: 'Làm mới', en: 'Refresh', zh: '刷新' })}</span>
            </button>
            <button
              type="button"
              onClick={handleSendNudges}
              disabled={sending || riskProfiles.length === 0}
              className="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 disabled:opacity-50 text-white text-xs font-bold inline-flex items-center gap-1.5"
            >
              <Mail className="w-3.5 h-3.5" />
              <span>
                {tx({
                  vi: 'Gửi thư khích lệ 1-chạm',
                  en: 'Send 1-Click Nudge Emails',
                  zh: '一键发送关怀邮件',
                })}
              </span>
            </button>
          </div>
        </div>

        {nudgeResult && (
          <div className="px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-1.5">
            <CheckCircle2 className="w-4 h-4 shrink-0" />
            <span>{nudgeResult}</span>
          </div>
        )}

        {/* Exit Ticket Summary + Muddiest Point Clusters */}
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
          <div className="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
            <div className="flex items-center justify-between">
              <span className="text-xs font-extrabold text-ink-800 inline-flex items-center gap-1.5">
                <MessageCircleHeart className="w-4 h-4 text-brand-600" />
                {tx({
                  vi: 'Cụm Điểm còn mơ hồ nhất (Muddiest Points)',
                  en: 'Top Muddiest Point Clusters',
                  zh: '高频困惑知识点聚类',
                })}
              </span>
              <span className="text-xs font-extrabold text-brand-700">
                {ticketAnalytics.averageUnderstanding > 0
                  ? `${ticketAnalytics.averageUnderstanding}/5 ★ (${tickets.length})`
                  : `0 ${tx({ vi: 'phiếu', en: 'tickets', zh: '份反馈' })}`}
              </span>
            </div>
            {ticketAnalytics.clusters.length === 0 ? (
              <p className="text-xs text-ink-500">
                {tx({
                  vi: 'Chưa có phiếu Exit Ticket nào. Khi sinh viên điểm danh tại /attend, thẻ phản hồi 60s sẽ tự hiện ngay bên dưới biên nhận.',
                  en: 'No Exit Tickets submitted yet. Students automatically see the 60s reflection card right after checking in at /attend.',
                  zh: '暂无课后反馈记录。学生在 /attend 签到成功后将直接看到 60 秒反馈卡片。',
                })}
              </p>
            ) : (
              <div className="space-y-2">
                {ticketAnalytics.clusters.map((c) => (
                  <div key={c.keyword} className="p-2.5 rounded-xl bg-white border border-slate-200">
                    <div className="flex items-center justify-between text-xs font-extrabold text-ink-900">
                      <span>#{c.keyword}</span>
                      <span className="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px]">
                        {c.count} {tx({ vi: 'lượt nhắc', en: 'mentions', zh: '次提及' })}
                      </span>
                    </div>
                    {c.sampleQuotes[0] && (
                      <p className="text-[11px] text-ink-600 mt-1 line-clamp-2">
                        “{c.sampleQuotes[0]}”
                      </p>
                    )}
                  </div>
                ))}
              </div>
            )}
          </div>

          {/* Explainable Early-Warning Radar */}
          <div className="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
            <div className="flex items-center justify-between">
              <span className="text-xs font-extrabold text-ink-800 inline-flex items-center gap-1.5">
                <AlertTriangle className="w-4 h-4 text-rose-600" />
                {tx({
                  vi: 'Radar Sinh viên Nguy cơ (Explainable Risk Score)',
                  en: 'At-Risk Student Radar (Explainable Risk Score)',
                  zh: '学业风险学生雷达（可解释评分）',
                })}
              </span>
              <span className="text-xs font-extrabold text-rose-700">
                {riskProfiles.length} SV
              </span>
            </div>

            {riskProfiles.length === 0 ? (
              <p className="text-xs text-emerald-700 font-semibold">
                {tx({
                  vi: 'Hiện chưa ghi nhận sinh viên nào vượt ngưỡng cảnh báo sớm.',
                  en: 'No students currently exceed the early-warning threshold.',
                  zh: '当前暂无学生超过学业预警阈值。',
                })}
              </p>
            ) : (
              <div className="space-y-2 max-h-72 overflow-y-auto pr-1">
                {riskProfiles.slice(0, 20).map((p) => (
                  <div
                    key={p.studentCode}
                    className="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5"
                  >
                    <div className="flex items-center justify-between gap-2">
                      <div className="text-xs font-extrabold text-ink-900">
                        {p.studentName}{' '}
                        <span className="font-mono text-ink-500">({p.studentCode})</span>
                      </div>
                      <span
                        className={`px-2 py-0.5 rounded-full text-[10px] font-black ${
                          p.severity === 'CRITICAL'
                            ? 'bg-rose-100 text-rose-800'
                            : p.severity === 'HIGH'
                              ? 'bg-amber-100 text-amber-900'
                              : 'bg-sky-100 text-sky-800'
                        }`}
                      >
                        {p.severity} · {p.riskScore}/100
                      </span>
                    </div>
                    <div className="flex flex-wrap gap-1">
                      {p.reasons.map((r, i) => (
                        <span
                          key={`${r.code}_${i}`}
                          className="px-2 py-0.5 rounded-md bg-slate-100 text-ink-700 text-[10px] font-semibold"
                        >
                          {tx(r.label)}
                        </span>
                      ))}
                    </div>
                  </div>
                ))}
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
};

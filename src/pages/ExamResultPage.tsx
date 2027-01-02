import React, { useMemo, useState } from 'react';
import { Link, useNavigate, useParams, useSearchParams } from 'react-router-dom';
import {
  Award,
  BookOpenCheck,
  CheckCircle2,
  Clock,
  Home,
  Mail,
  RotateCcw,
  ShieldCheck,
  Sparkles,
} from 'lucide-react';
import { useExamPlatform } from '../context/ExamContext';
import { generateClientReceiptId } from '../services/apiClient';
import {
  canRetakeHomework,
  computePolicyScore,
} from '../utils/homeworkPolicy';
import { WrongQuestionPracticePanel } from '../components/exam/WrongQuestionPracticePanel';
import { extractWeakChaptersForRemediation } from '../utils/fsrsEngine';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useTranslation } from '../i18n';

export const ExamResultPage: React.FC = () => {
  const navigate = useNavigate();
  const { examId } = useParams<{ examId: string }>();
  const [searchParams] = useSearchParams();
  const attemptId = searchParams.get('attempt') ?? '';
  const { tx } = useTranslation();

  const {
    exams,
    courses,
    questions,
    attempts,
    correctStudentEmail,
    startOrResumeAttempt,
  } = useExamPlatform();
  const exam = exams.find((e) => e.id === examId);
  const course = courses.find((c) => c.id === exam?.courseId);
  const attempt = attempts.find((a) => a.id === attemptId);

  const [editEmailOpen, setEditEmailOpen] = useState(false);
  const [emailDraft, setEmailDraft] = useState(attempt?.studentEmail ?? '');
  const [emailMsg, setEmailMsg] = useState('');
  const [practiceWrongOpen, setPracticeWrongOpen] = useState(false);
  const [retaking, setRetaking] = useState(false);
  const [retakeError, setRetakeError] = useState('');

  const studentSubmittedAttempts = useMemo(() => {
    if (!exam || !attempt) return [];
    return attempts.filter(
      (a) =>
        a.examId === exam.id &&
        a.studentCode.toUpperCase() === attempt.studentCode.toUpperCase() &&
        (a.status === 'SUBMITTED' || a.status === 'AUTO_SUBMITTED'),
    );
  }, [attempt, attempts, exam]);

  const wrongItems = useMemo(() => {
    if (!attempt) return [];
    return attempt.assignedQuestions
      .map((snap) => {
        const ans = attempt.answers[snap.questionId];
        const earned = ans ? ans.earnedPoints : 0;
        const question = questions.find((q) => q.id === snap.questionId);
        return { snap, earned, question };
      })
      .filter(
        (item): item is { snap: (typeof attempt.assignedQuestions)[number]; earned: number; question: NonNullable<typeof item.question> } =>
          Boolean(item.question) && item.earned < item.snap.maxPoints,
      );
  }, [attempt, questions]);

  const weakChapters = useMemo(
    () => (attempt ? extractWeakChaptersForRemediation(attempt, questions, 60) : []),
    [attempt, questions],
  );

  if (!exam || !attempt) {
    return (
      <div className="min-h-screen bg-surface-100 flex flex-col items-center justify-center p-6 text-center">
        <p className="text-sm text-ink-700 mb-3">
          {tx({
            vi: 'Không tìm thấy biên nhận bài thi.',
            en: 'Exam receipt not found.',
            zh: '未找到考试回执。',
          })}
        </p>
        <Link
          to="/"
          className="px-4 py-2.5 rounded-xl bg-brand-600 text-white text-xs font-bold"
        >
          {tx({
            vi: 'Về cổng vào thi',
            en: 'Back to Exam Portal',
            zh: '返回考试入口',
          })}
        </Link>
      </div>
    );
  }

  const receiptId = generateClientReceiptId(attempt.id);
  const hideScoreUntilClose =
    exam.emailDeliveryMode === 'DELAYED_BATCH' && exam.status !== 'CLOSED';
  const submittedMs = attempt.submittedAt
    ? new Date(attempt.submittedAt).getTime()
    : Date.now();
  const canCorrectEmail =
    attempt.emailEditCount < 1 && Date.now() - submittedMs <= 5 * 60 * 1000;

  const handleCorrectEmail = (e: React.FormEvent) => {
    e.preventDefault();
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailDraft.trim())) {
      setEmailMsg(
        tx({
          vi: 'Địa chỉ email mới chưa hợp lệ.',
          en: 'The new email address is invalid.',
          zh: '新电子邮箱地址格式无效。',
        }),
      );
      return;
    }
    const ok = correctStudentEmail(attempt.id, emailDraft);
    if (ok) {
      setEmailMsg(
        tx({
          vi: '✓ Đã cập nhật Email và gửi lại kết quả!',
          en: '✓ Email updated and result re-sent!',
          zh: '✓ 已更新邮箱并重新发送成绩！',
        }),
      );
      setEditEmailOpen(false);
    } else {
      setEmailMsg(
        tx({
          vi: 'Đã hết thời hạn 5 phút tự sửa hoặc đã sử dụng hết 1 lượt.',
          en: 'The 5-minute edit window has expired or the single edit was already used.',
          zh: '5 分钟自助修改时限已过，或已使用完 1 次修改机会。',
        }),
      );
    }
  };

  return (
    <div className="min-h-screen bg-surface-100 pt-6 pb-10 safe-bottom px-4">
      <div className="w-full px-1 sm:px-4 lg:px-6 space-y-4">
        <div className="flex justify-end">
          <LanguageSwitcher variant="compact" />
        </div>
        <div className="bg-white rounded-2xl border border-slate-200 shadow-card p-5 sm:p-6 space-y-5">
          <div className="flex items-start justify-between gap-3">
            <div>
              <span className="text-[11px] font-mono font-bold px-2.5 py-1 rounded-full bg-support-50 text-support-700">
                {tx({ vi: 'Biên nhận:', en: 'Receipt:', zh: '回执编号：' })} {receiptId}
              </span>
              <h1 className="text-xl font-extrabold text-ink-900 mt-2">
                {attempt.status === 'AUTO_SUBMITTED'
                  ? tx({
                      vi: 'Bài thi đã được hệ thống thu tự động',
                      en: 'Exam Automatically Submitted',
                      zh: '系统已自动收卷',
                    })
                  : tx({
                      vi: 'Nộp bài thi thành công',
                      en: 'Exam Submitted Successfully',
                      zh: '交卷成功',
                    })}
              </h1>
              <p className="text-xs text-ink-600 mt-0.5">
                {course?.code} — {exam.title}
              </p>
            </div>
            <CheckCircle2 className="w-9 h-9 text-support-600 shrink-0" />
          </div>

          {hideScoreUntilClose ? (
            <div className="bg-brand-50 border border-brand-200 rounded-xl p-4 space-y-1.5">
              <p className="text-sm font-bold text-brand-900 flex items-center gap-1.5">
                <Clock className="w-4 h-4" />{' '}
                {tx({
                  vi: 'Chế độ Thi tập trung (Chống lộ điểm sớm)',
                  en: 'Centralized Exam Mode (Scores Held Until Close)',
                  zh: '集中考试模式（防提前泄分）',
                })}
              </p>
              <p className="text-xs text-brand-800 leading-relaxed">
                {tx({
                  vi: `Hệ thống đã ghi nhận bài làm của bạn và gửi Email Biên nhận. Điểm số chi tiết (bao gồm điểm Rubric tự luận ngắn) sẽ được đồng loạt gửi về ${attempt.studentEmail} ngay khi Giảng viên bấm Kết thúc ca thi.`,
                  en: `Your submission has been recorded and a receipt email was sent. Detailed scores (including short-essay rubric grading) will be emailed to ${attempt.studentEmail} once the instructor closes the exam.`,
                  zh: `系统已记录您的答卷并发送回执邮件。详细成绩（含简答题评分）将在教师结束本场考试后统一发送至 ${attempt.studentEmail}。`,
                })}
              </p>
            </div>
          ) : (
            <div className="grid grid-cols-2 gap-3">
              <div className="bg-brand-600 text-white rounded-2xl p-4">
                <div className="text-[11px] text-brand-100 font-semibold flex items-center gap-1">
                  <Award className="w-3.5 h-3.5" />{' '}
                  {tx({
                    vi: 'Điểm Quy đổi Hệ 10',
                    en: '10-Point Scale Score',
                    zh: '10 分制折算成绩',
                  })}
                </div>
                <div className="text-3xl font-mono font-extrabold mt-1">
                  {attempt.scale10Score.toFixed(2)}
                </div>
                <div className="text-[11px] text-brand-100 mt-1">
                  {tx({
                    vi: `Điểm gốc: ${attempt.totalScore}/${attempt.maxTotalScore}đ`,
                    en: `Raw score: ${attempt.totalScore}/${attempt.maxTotalScore}`,
                    zh: `原始分：${attempt.totalScore}/${attempt.maxTotalScore}`,
                  })}
                </div>
              </div>

              <div className="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                <div className="text-[11px] text-ink-600 font-semibold flex items-center gap-1">
                  <ShieldCheck className="w-3.5 h-3.5 text-support-600" />{' '}
                  {tx({
                    vi: 'Chỉ số Tin cậy',
                    en: 'Integrity Score',
                    zh: '考场诚信指数',
                  })}
                </div>
                <div className="text-3xl font-mono font-extrabold text-ink-900 mt-1">
                  {attempt.integrityScore}%
                </div>
                <div className="text-[11px] text-ink-500 mt-1">
                  {tx({
                    vi: `Rời màn hình: ${attempt.leaveCount} lần (${attempt.totalAwaySeconds}s)`,
                    en: `Screen exits: ${attempt.leaveCount} (${attempt.totalAwaySeconds}s)`,
                    zh: `切屏次数：${attempt.leaveCount} 次（${attempt.totalAwaySeconds}秒）`,
                  })}
                </div>
              </div>
            </div>
          )}

          {/* Email status & 5-min self-correction */}
          <div className="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-2.5">
            <div className="flex items-start justify-between gap-2">
              <div className="flex items-start gap-2 text-xs text-ink-700">
                <Mail className="w-4 h-4 text-brand-600 shrink-0 mt-0.5" />
                <div>
                  <p>
                    {tx({
                      vi: 'Email nhận kết quả:',
                      en: 'Result email:',
                      zh: '接收成绩邮箱：',
                    })}{' '}
                    <strong>{attempt.studentEmail}</strong>
                  </p>
                  <p className="text-[11px] text-support-700 font-semibold mt-0.5">
                    {tx({ vi: 'Trạng thái:', en: 'Status:', zh: '状态：' })}{' '}
                    {attempt.emailSentStatus === 'DEMO_SKIPPED'
                      ? tx({
                          vi: 'Chế độ Demo — Hệ thống không gửi Email thực tế (chỉ Test Mailer trong trang Quản trị mới gửi thư thật)',
                          en: 'Demo mode — real emails are not sent (use Test Mailer in Admin to send live emails)',
                          zh: '演示模式 — 不发送真实邮件（仅管理端邮件测试会发送真实邮件）',
                        })
                      : attempt.emailSentStatus === 'RECEIPT_SENT'
                        ? tx({
                            vi: 'Đã gửi Email Biên nhận',
                            en: 'Receipt email sent',
                            zh: '已发送回执邮件',
                          })
                        : attempt.emailSentStatus === 'SENT'
                          ? tx({
                              vi: 'Đã gửi Email Điểm hoàn chỉnh',
                              en: 'Full score email sent',
                              zh: '已发送完整成绩邮件',
                            })
                          : tx({
                              vi: 'Đang xếp hàng gửi...',
                              en: 'Queued for delivery...',
                              zh: '正在排队发送...',
                            })}
                  </p>
                </div>
              </div>
              {canCorrectEmail && !editEmailOpen && (
                <button
                  type="button"
                  onClick={() => {
                    setEmailDraft(attempt.studentEmail);
                    setEditEmailOpen(true);
                  }}
                  className="text-[11px] font-bold text-brand-600 hover:underline shrink-0"
                >
                  {tx({ vi: 'Sửa email (5p)', en: 'Edit email (5m)', zh: '修改邮箱（5分钟内）' })}
                </button>
              )}
            </div>

            {editEmailOpen && (
              <form onSubmit={handleCorrectEmail} className="flex flex-col sm:flex-row gap-2 pt-1">
                <input
                  type="email"
                  value={emailDraft}
                  onChange={(e) => setEmailDraft(e.target.value)}
                  className="flex-1 min-w-0 text-xs px-3 py-2.5 rounded-lg border border-slate-300 bg-white"
                  placeholder={tx({
                    vi: 'Nhập email chính xác...',
                    en: 'Enter accurate email...',
                    zh: '输入准确的邮箱...',
                  })}
                />
                <button
                  type="submit"
                  className="px-3.5 py-2.5 rounded-lg bg-brand-600 text-white text-xs font-bold shrink-0 whitespace-nowrap"
                >
                  {tx({
                    vi: 'Cập nhật & Gửi lại',
                    en: 'Update & Resend',
                    zh: '更新并重发',
                  })}
                </button>
              </form>
            )}
            {emailMsg && (
              <p className="text-[11px] font-semibold text-support-700">{emailMsg}</p>
            )}
          </div>

          {/* Homework Actions: Retake + Practice Wrong Questions */}
          {!hideScoreUntilClose && (exam.examMode === 'HOMEWORK' || wrongItems.length > 0) && (
            <div className="rounded-xl border border-indigo-200 bg-indigo-50/50 p-3.5 space-y-2.5">
              {exam.examMode === 'HOMEWORK' && (
                <div className="flex flex-wrap items-center justify-between gap-2 text-xs">
                  <div className="flex flex-wrap items-center gap-2">
                    <span className="px-2 py-0.5 rounded-full bg-indigo-600 text-white font-bold text-[11px]">
                      {tx({
                        vi: 'Bài tập tự luyện',
                        en: 'Practice Homework',
                        zh: '课后自测作业',
                      })}
                    </span>
                    <span className="font-semibold text-ink-800">
                      {tx({ vi: 'Đã nộp:', en: 'Submitted:', zh: '已提交：' })}{' '}
                      {Math.max(1, studentSubmittedAttempts.length)}
                      {exam.maxAttempts && exam.maxAttempts > 0
                        ? tx({
                            vi: `/${exam.maxAttempts} lần`,
                            en: `/${exam.maxAttempts} attempts`,
                            zh: `/${exam.maxAttempts} 次`,
                          })
                        : tx({
                            vi: ' lần (Không giới hạn)',
                            en: ' (Unlimited)',
                            zh: ' 次（不限次数）',
                          })}
                    </span>
                    <span className="font-mono font-bold text-indigo-800">
                      {tx({ vi: 'Điểm tổng kết (', en: 'Final score (', zh: '总评成绩（' })}
                      {exam.scorePolicy === 'LATEST'
                        ? tx({ vi: 'Lần cuối', en: 'Latest', zh: '最后一次' })
                        : exam.scorePolicy === 'AVERAGE'
                          ? tx({ vi: 'Trung bình', en: 'Average', zh: '平均分' })
                          : tx({ vi: 'Cao nhất', en: 'Highest', zh: '最高分' })}
                      {tx({ vi: '): ', en: '): ', zh: '）：' })}
                      {computePolicyScore(
                        studentSubmittedAttempts.length > 0
                          ? studentSubmittedAttempts.map((a) => a.scale10Score)
                          : [attempt.scale10Score],
                        exam.scorePolicy ?? 'HIGHEST',
                      ).toFixed(2)}
                    </span>
                  </div>
                  {(() => {
                    const effScore = computePolicyScore(
                      studentSubmittedAttempts.length > 0
                        ? studentSubmittedAttempts.map((a) => a.scale10Score)
                        : [attempt.scale10Score],
                      exam.scorePolicy ?? 'HIGHEST',
                    );
                    const passThreshold = exam.passScore ?? 5;
                    return effScore >= passThreshold ? (
                      <span className="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                        {tx({
                          vi: `Đạt (≥ ${passThreshold}đ)`,
                          en: `Passed (≥ ${passThreshold})`,
                          zh: `及格（≥ ${passThreshold} 分）`,
                        })}
                      </span>
                    ) : (
                      <span className="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold text-[11px]">
                        {tx({
                          vi: `Chưa đạt (< ${passThreshold}đ)`,
                          en: `Not passed (< ${passThreshold})`,
                          zh: `未及格（< ${passThreshold} 分）`,
                        })}
                      </span>
                    );
                  })()}
                </div>
              )}

              <div className="flex flex-wrap items-center gap-2">
                {wrongItems.length > 0 && (exam.allowReviewAfterSubmit || exam.examMode === 'HOMEWORK') && (
                  <button
                    type="button"
                    onClick={() => setPracticeWrongOpen((prev) => !prev)}
                    className="h-9 px-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold inline-flex items-center gap-1.5 transition"
                  >
                    <BookOpenCheck className="w-4 h-4" />
                    {tx({
                      vi: `Luyện lại các câu làm sai (${wrongItems.length} câu)`,
                      en: `Practice missed questions (${wrongItems.length})`,
                      zh: `重练错题（${wrongItems.length} 题）`,
                    })}
                  </button>
                )}

                {canRetakeHomework(exam, Math.max(1, studentSubmittedAttempts.length)) && (
                  <button
                    type="button"
                    disabled={retaking}
                    onClick={async () => {
                      setRetaking(true);
                      setRetakeError('');
                      const res = await startOrResumeAttempt({
                        pin: exam.roomPin,
                        examId: exam.id,
                        studentCode: attempt.studentCode,
                        studentName: attempt.studentName,
                        className: attempt.className,
                        studentEmail: attempt.studentEmail,
                        retake: true,
                      });
                      setRetaking(false);
                      if (res.ok && res.attemptId) {
                        navigate(`/exam/${exam.id}/lobby?attempt=${res.attemptId}`);
                      } else {
                        setRetakeError(
                          res.error ??
                            tx({
                              vi: 'Không thể tạo lượt làm bài mới.',
                              en: 'Unable to create a new attempt.',
                              zh: '无法创建新的答题机会。',
                            }),
                        );
                      }
                    }}
                    className="h-9 px-3.5 rounded-xl border border-indigo-300 bg-white hover:bg-indigo-50 text-indigo-800 text-xs font-bold inline-flex items-center gap-1.5 transition disabled:opacity-50"
                  >
                    <RotateCcw className="w-4 h-4" />
                    {retaking
                      ? tx({
                          vi: 'Đang tạo lượt mới...',
                          en: 'Starting new attempt...',
                          zh: '正在创建新试卷...',
                        })
                      : tx({
                          vi: 'Làm lại toàn bộ bài',
                          en: 'Retake Full Exam',
                          zh: '重新作答全卷',
                        })}
                  </button>
                )}
              </div>
              {retakeError && (
                <p className="text-[11px] font-semibold text-rose-700">{retakeError}</p>
              )}
            </div>
          )}

          {practiceWrongOpen && wrongItems.length > 0 && (
            <WrongQuestionPracticePanel
              wrongItems={wrongItems}
              onClose={() => setPracticeWrongOpen(false)}
            />
          )}

          {/* 1-Click Exam-to-LMS Targeted Remediation Bridge */}
          {!hideScoreUntilClose && weakChapters.length > 0 && (
            <div className="p-4 rounded-2xl bg-violet-50/70 border border-violet-200 space-y-2.5">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <div className="text-xs font-extrabold text-violet-950 flex items-center gap-1.5">
                  <Sparkles className="w-4 h-4 text-violet-600" />
                  <span>
                    {tx({
                      vi: 'Gợi ý Ôn bù 1-Chạm trên Cổng LMS (Chương đạt dưới 60%)',
                      en: '1-Click Targeted LMS Remediation (Chapters below 60%)',
                      zh: '一键跳转 LMS 针对性补弱（正确率低于 60% 的章节）',
                    })}
                  </span>
                </div>
                <Link
                  to="/lms"
                  className="px-3 py-1.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-[11px] font-bold"
                >
                  {tx({
                    vi: 'Mở LMS ôn bù ngay →',
                    en: 'Open LMS Review →',
                    zh: '立即前往 LMS 补弱 →',
                  })}
                </Link>
              </div>
              <div className="flex flex-wrap gap-2">
                {weakChapters.slice(0, 5).map((wc) => (
                  <span
                    key={wc.chapter}
                    className="px-2.5 py-1 rounded-lg bg-white border border-violet-200 text-[11px] font-bold text-violet-900"
                  >
                    {wc.chapter}: {wc.accuracyPercent}% ({wc.correctCount}/{wc.totalCount})
                  </span>
                ))}
              </div>
            </div>
          )}

          {/* Per-question Rubric breakdown (when immediate score visible) */}
          {!hideScoreUntilClose && (
            <div className="space-y-2.5">
              <h2 className="text-xs font-bold uppercase tracking-wider text-ink-500 flex items-center gap-1.5">
                <Sparkles className="w-3.5 h-3.5 text-brand-600" />
                {tx({
                  vi: 'Chi tiết kết quả & Chấm Rubric',
                  en: 'Detailed Results & Rubric Breakdown',
                  zh: '答题详情与评分明细',
                })}
              </h2>
              <div className="space-y-2">
                {attempt.assignedQuestions.map((snap, idx) => {
                  const ans = attempt.answers[snap.questionId];
                  const earned = ans ? ans.earnedPoints : 0;
                  const qObj = questions.find((q) => q.id === snap.questionId);
                  const formatStudentPayload = (): string => {
                    if (!ans) return tx({ vi: 'Chưa trả lời', en: 'Unanswered', zh: '未作答' });
                    const p = ans.answerPayload;
                    if (Array.isArray(p)) {
                      if (qObj?.type === 'MULTI_CHOICE' && qObj.options) {
                        const labels = p.map(
                          (oid) => qObj.options?.find((o) => o.id === oid)?.text ?? oid,
                        );
                        return labels.length > 0
                          ? labels.join(' ; ')
                          : tx({ vi: 'Chưa chọn', en: 'Not selected', zh: '未选择' });
                      }
                      return p.some((x) => String(x).trim() !== '')
                        ? p
                            .map(
                              (x, bi) =>
                                `${tx({ vi: `Ô #${bi + 1}`, en: `Blank #${bi + 1}`, zh: `空 #${bi + 1}` })}: ${
                                  x || tx({ vi: '(trống)', en: '(empty)', zh: '（空）' })
                                }`,
                            )
                            .join(' | ')
                        : tx({ vi: 'Chưa điền', en: 'Empty', zh: '未填写' });
                    }
                    if (p && typeof p === 'object') {
                      const entries = Object.entries(p as Record<string, boolean>);
                      return entries.length > 0
                        ? entries
                            .map(
                              ([, val], i) =>
                                `${String.fromCharCode(97 + i)}) ${
                                  val
                                    ? tx({ vi: 'Đúng', en: 'True', zh: '正确' })
                                    : tx({ vi: 'Sai', en: 'False', zh: '错误' })
                                }`,
                            )
                            .join(' · ')
                        : tx({ vi: 'Chưa chọn', en: 'Not selected', zh: '未选择' });
                    }
                    if (typeof p === 'string' && qObj?.type === 'SINGLE_CHOICE' && qObj.options) {
                      return (
                        qObj.options.find((o) => o.id === p)?.text ??
                        (p || tx({ vi: 'Chưa chọn', en: 'Not selected', zh: '未选择' }))
                      );
                    }
                    return typeof p === 'string' && p.trim() !== ''
                      ? p
                      : tx({ vi: 'Chưa trả lời', en: 'Unanswered', zh: '未作答' });
                  };
                  return (
                    <div
                      key={snap.questionId}
                      className="p-3 rounded-xl border border-slate-200 bg-white text-xs space-y-1.5"
                    >
                      <div className="flex items-center justify-between gap-2">
                        <span className="font-bold text-ink-900">
                          {tx({ vi: `Câu ${idx + 1}`, en: `Q${idx + 1}`, zh: `第 ${idx + 1} 题` })} • {snap.chapterCategory}
                        </span>
                        <span
                          className={`font-mono font-bold px-2 py-0.5 rounded-md ${
                            earned >= snap.maxPoints
                              ? 'bg-support-50 text-support-700'
                              : earned > 0
                                ? 'bg-amber-50 text-amber-800'
                                : 'bg-rose-50 text-rose-700'
                          }`}
                        >
                          {earned}/{snap.maxPoints}
                          {tx({ vi: 'đ', en: ' pts', zh: '分' })}
                        </span>
                      </div>
                      {exam.allowReviewAfterSubmit && (
                        <div className="rounded-lg bg-slate-50 border border-slate-200/80 p-2.5 space-y-1.5 text-[11px]">
                          <p className="font-semibold text-ink-800 whitespace-pre-wrap">
                            {snap.renderedContent}
                          </p>
                          {qObj?.imageUrl && (
                            <img
                              src={qObj.imageUrl}
                              alt={tx({ vi: 'Hình minh họa', en: 'Illustration', zh: '插图' })}
                              className="max-h-44 rounded border border-slate-200 bg-white object-contain"
                            />
                          )}
                          <p className="text-ink-600">
                            <span className="font-bold">
                              {tx({
                                vi: 'Bài làm của bạn:',
                                en: 'Your answer:',
                                zh: '您的作答：',
                              })}
                            </span>{' '}
                            <span className="font-mono text-brand-800">{formatStudentPayload()}</span>
                          </p>
                          {qObj?.explanation && (
                            <div className="rounded-md bg-emerald-50/80 border border-emerald-200 p-2 text-emerald-950">
                              <span className="font-bold">
                                {tx({
                                  vi: 'Lời giải chi tiết:',
                                  en: 'Detailed explanation:',
                                  zh: '详细解析：',
                                })}
                              </span>{' '}
                              <span className="whitespace-pre-wrap">{qObj.explanation}</span>
                            </div>
                          )}
                        </div>
                      )}
                      {ans?.gradingFeedback && (
                        <p className="text-[11px] text-ink-600">{ans.gradingFeedback}</p>
                      )}
                    </div>
                  );
                })}
              </div>
            </div>
          )}

          <Link
            to="/"
            className="w-full h-11 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-ink-800 text-xs font-bold flex items-center justify-center gap-2 transition"
          >
            <Home className="w-4 h-4" />
            {tx({
              vi: 'Quay về Cổng vào thi',
              en: 'Back to Exam Portal',
              zh: '返回考试入口',
            })}
          </Link>
        </div>
      </div>
    </div>
  );
};

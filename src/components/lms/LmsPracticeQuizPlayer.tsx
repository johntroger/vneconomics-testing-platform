import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import {
  AlertTriangle,
  ArrowLeft,
  ArrowRight,
  CheckCircle2,
  Clock,
  Flag,
  Play,
  RotateCcw,
  Send,
  Sparkles,
  Trophy,
  X,
  XCircle,
} from 'lucide-react';
import { MathText } from '../common/MathText';
import { useTranslation } from '../../i18n';
import type { LmsPracticeQuestion, LmsProgressPayload } from '../../types/lms';

interface LmsPracticeQuizPlayerProps {
  title?: string;
  courseTitle?: string;
  questions: LmsPracticeQuestion[];
  passPercent?: number;
  /** Time limit in minutes (0 = untimed) */
  timeLimitMinutes?: number;
  shuffleQuestions?: boolean;
  initialWrongIds?: string[];
  bestScore?: number | null;
  attemptsCount?: number;
  onFinishAttempt: (result: {
    score: number;
    maxScore: number;
    passed: boolean;
    payload: LmsProgressPayload;
  }) => void;
}

type StoredAnswer = {
  selectedIds: string[];
  tfAnswers: Record<string, boolean>;
  textAnswer: string;
};

const EMPTY_ANSWER: StoredAnswer = {
  selectedIds: [],
  tfAnswers: {},
  textAnswer: '',
};

function isQuestionAnswered(q: LmsPracticeQuestion, ans?: StoredAnswer): boolean {
  if (!ans) return false;
  if (q.type === 'SINGLE_CHOICE' || q.type === 'MULTI_CHOICE') {
    return ans.selectedIds.length > 0;
  }
  if (q.type === 'TRUE_FALSE') {
    const items = q.trueFalseItems || [];
    return items.length > 0 && items.every((tf) => typeof ans.tfAnswers[tf.id] === 'boolean');
  }
  if (q.type === 'FILL_IN_BLANK') {
    return ans.textAnswer.trim().length > 0;
  }
  return false;
}

function gradeQuestion(q: LmsPracticeQuestion, ans?: StoredAnswer): boolean {
  if (!ans) return false;
  if (q.type === 'SINGLE_CHOICE' || q.type === 'MULTI_CHOICE') {
    const correct = new Set(q.correctOptionIds || []);
    if (correct.size === 0 || ans.selectedIds.length !== correct.size) return false;
    return ans.selectedIds.every((id) => correct.has(id));
  }
  if (q.type === 'TRUE_FALSE') {
    const items = q.trueFalseItems || [];
    if (items.length === 0) return false;
    return items.every((tf) => ans.tfAnswers[tf.id] === tf.isTrue);
  }
  if (q.type === 'FILL_IN_BLANK') {
    const expected = (q.sampleAnswer || '').trim().toLowerCase();
    const given = ans.textAnswer.trim().toLowerCase();
    return Boolean(expected && given && given === expected);
  }
  return false;
}

function formatClock(totalSeconds: number): string {
  const safe = Math.max(0, Math.floor(totalSeconds));
  const mins = Math.floor(safe / 60);
  const secs = safe % 60;
  return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
}

function shuffleList<T>(list: T[]): T[] {
  const arr = [...list];
  for (let i = arr.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [arr[i], arr[j]] = [arr[j], arr[i]];
  }
  return arr;
}

export const LmsPracticeQuizPlayer: React.FC<LmsPracticeQuizPlayerProps> = ({
  title = '',
  courseTitle = '',
  questions,
  passPercent = 70,
  timeLimitMinutes = 10,
  shuffleQuestions = false,
  initialWrongIds = [],
  bestScore,
  attemptsCount = 0,
  onFinishAttempt,
}) => {
  const { tx } = useTranslation();

  const [phase, setPhase] = useState<'INTRO' | 'EXAM' | 'REVIEW'>('INTRO');
  const [runQuestions, setRunQuestions] = useState<LmsPracticeQuestion[]>(questions);
  const [isRetrySubset, setIsRetrySubset] = useState(false);
  const [index, setIndex] = useState(0);
  const [answers, setAnswers] = useState<Record<string, StoredAnswer>>({});
  const [flaggedIds, setFlaggedIds] = useState<Record<string, boolean>>({});
  const [secondsLeft, setSecondsLeft] = useState<number>(timeLimitMinutes * 60);
  const [elapsedSeconds, setElapsedSeconds] = useState<number>(0);
  const [timedOut, setTimedOut] = useState(false);
  const [confirmSubmitOpen, setConfirmSubmitOpen] = useState(false);

  const answersRef = useRef(answers);
  answersRef.current = answers;
  const runQuestionsRef = useRef(runQuestions);
  runQuestionsRef.current = runQuestions;
  const elapsedRef = useRef(elapsedSeconds);
  elapsedRef.current = elapsedSeconds;
  const submittedRef = useRef(false);

  const effectiveLimitMinutes = Math.max(0, Math.round(timeLimitMinutes));
  const isTimed = effectiveLimitMinutes > 0;

  const finalizeExam = useCallback(
    (autoByTimer: boolean) => {
      if (submittedRef.current) return;
      submittedRef.current = true;
      setConfirmSubmitOpen(false);
      setTimedOut(autoByTimer);

      const qList = runQuestionsRef.current;
      const ansMap = answersRef.current;
      const maxScore = qList.length;
      const score = qList.filter((q) => gradeQuestion(q, ansMap[q.id])).length;
      const pct = maxScore > 0 ? Math.round((score / maxScore) * 100) : 0;
      const wrongQuestionIds = qList
        .filter((q) => !gradeQuestion(q, ansMap[q.id]))
        .map((q) => q.id);

      setPhase('REVIEW');
      onFinishAttempt({
        score,
        maxScore,
        passed: pct >= passPercent,
        payload: { wrongQuestionIds },
      });
    },
    [onFinishAttempt, passPercent],
  );

  // Countdown & elapsed timer while in dedicated EXAM room
  useEffect(() => {
    if (phase !== 'EXAM') return;
    const timer = window.setInterval(() => {
      setElapsedSeconds((s) => s + 1);
      if (isTimed) {
        setSecondsLeft((prev) => {
          if (prev <= 1) {
            window.clearInterval(timer);
            window.setTimeout(() => finalizeExam(true), 0);
            return 0;
          }
          return prev - 1;
        });
      }
    }, 1000);
    return () => window.clearInterval(timer);
  }, [phase, isTimed, finalizeExam]);

  // Lock body scroll while full-screen exam room is active
  useEffect(() => {
    if (phase === 'INTRO') return;
    const prevOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';
    return () => {
      document.body.style.overflow = prevOverflow;
    };
  }, [phase]);

  const startExam = (subsetIds: string[] | null) => {
    let base = questions;
    if (subsetIds && subsetIds.length > 0) {
      const set = new Set(subsetIds);
      base = questions.filter((q) => set.has(q.id));
    }
    const ordered = shuffleQuestions ? shuffleList(base) : base;
    submittedRef.current = false;
    setRunQuestions(ordered);
    setIsRetrySubset(Boolean(subsetIds && subsetIds.length > 0));
    setIndex(0);
    setAnswers({});
    setFlaggedIds({});
    setElapsedSeconds(0);
    setTimedOut(false);
    setConfirmSubmitOpen(false);
    setSecondsLeft(
      isTimed
        ? subsetIds && subsetIds.length > 0
          ? Math.max(60, Math.round((effectiveLimitMinutes * 60 * ordered.length) / Math.max(1, questions.length)))
          : effectiveLimitMinutes * 60
        : 0,
    );
    setPhase('EXAM');
  };

  const answeredCount = useMemo(
    () => runQuestions.filter((q) => isQuestionAnswered(q, answers[q.id])).length,
    [runQuestions, answers],
  );

  if (questions.length === 0) {
    return (
      <div className="p-8 rounded-2xl bg-slate-50 border border-dashed border-slate-300 text-center text-xs text-ink-500">
        {tx({
          vi: 'Bài Quiz này chưa có câu hỏi nào.',
          en: 'This quiz has no questions yet.',
          zh: '该测验暂无题目。',
        })}
      </div>
    );
  }

  // =========================================================================
  // PHASE 1: ACCEES-LMS QUIZ LANDING CARD (inside course page)
  // =========================================================================
  if (phase === 'INTRO') {
    const bestPct =
      bestScore !== null && bestScore !== undefined && questions.length > 0
        ? Math.round((bestScore / questions.length) * 100)
        : null;
    const alreadyPassed = bestPct !== null && bestPct >= passPercent;

    return (
      <div className="rounded-3xl bg-gradient-to-br from-slate-50 via-white to-indigo-50/40 border border-slate-200 p-5 sm:p-7 space-y-5 shadow-xs">
        <div className="flex flex-wrap items-center justify-between gap-2">
          <div className="flex flex-wrap items-center gap-2 text-xs font-extrabold">
            <span className="px-3 py-1 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-800">
              ❓ {questions.length} {tx({ vi: 'câu hỏi', en: 'questions', zh: '道题目' })}
            </span>
            <span className="px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-orange-800 inline-flex items-center gap-1">
              <Clock className="w-3.5 h-3.5" />
              {isTimed
                ? `${effectiveLimitMinutes} ${tx({ vi: 'phút tính giờ', en: 'min timed', zh: '分钟计时' })}`
                : tx({ vi: 'Không giới hạn thời gian', en: 'Untimed', zh: '不限时' })}
            </span>
            <span className="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800">
              ✅ {tx({ vi: 'Đạt chuẩn:', en: 'Pass:', zh: '及格线：' })} {passPercent}%
            </span>
            <span className="px-3 py-1 rounded-full bg-sky-50 border border-sky-200 text-sky-800">
              🔁 {tx({ vi: 'Lấy điểm cao nhất', en: 'Highest grade counts', zh: '取最高分' })}
            </span>
          </div>
          {alreadyPassed && (
            <span className="px-3 py-1 rounded-full bg-emerald-600 text-white text-xs font-extrabold inline-flex items-center gap-1">
              <CheckCircle2 className="w-3.5 h-3.5" />
              {tx({ vi: 'Đã đạt chuẩn', en: 'Passed', zh: '已通过' })}
            </span>
          )}
        </div>

        <div className="p-4 rounded-2xl bg-white border border-slate-200 space-y-2 text-xs text-ink-700 leading-relaxed">
          <div className="font-extrabold text-ink-900 text-sm">
            {tx({
              vi: 'Hướng dẫn trước khi vào phòng làm bài',
              en: 'Before You Start the Timed Quiz',
              zh: '进入测验考场前须知',
            })}
          </div>
          <ul className="space-y-1 list-disc list-inside text-ink-600">
            <li>
              {tx({
                vi: 'Khi bấm “Bắt đầu làm bài”, hệ thống sẽ mở giao diện phòng thi tập trung toàn màn hình với bảng điều hướng câu hỏi và đồng hồ đếm ngược.',
                en: 'Clicking "Start Quiz" opens a dedicated full-screen exam interface with question navigation and a live countdown timer.',
                zh: '点击“开始测验”后将进入全屏专注考试界面，配有题号导航栏与实时倒计时。',
              })}
            </li>
            {isTimed && (
              <li>
                {tx({
                  vi: `Thời gian làm bài là ${effectiveLimitMinutes} phút. Hết giờ hệ thống tự động nộp và chấm điểm ngay.`,
                  en: `Time limit is ${effectiveLimitMinutes} minutes. Your attempt is submitted and graded automatically when time expires.`,
                  zh: `作答限时 ${effectiveLimitMinutes} 分钟，时间一到系统将自动交卷并即时评分。`,
                })}
              </li>
            )}
            <li>
              {tx({
                vi: 'Sau khi nộp bài, bạn xem được đáp án đúng, giải thích chi tiết từng câu và câu làm sai tự động lưu vào Sổ câu sai.',
                en: 'After submission, you can review detailed explanations and missed questions are saved to your Wrong-Answer Notebook.',
                zh: '交卷后可查看每题详细解析，答错题目会自动收录至错题本。',
              })}
            </li>
          </ul>
        </div>

        {bestScore !== null && bestScore !== undefined && (
          <div className="grid grid-cols-2 sm:grid-cols-3 gap-3 text-center">
            <div className="p-3 rounded-2xl bg-white border border-slate-200">
              <div className="text-[10px] font-bold uppercase text-ink-500">
                {tx({ vi: 'Điểm cao nhất', en: 'Best Score', zh: '最高分' })}
              </div>
              <div className="text-lg font-extrabold text-indigo-700 mt-0.5">
                {bestScore} / {questions.length} ({bestPct}%)
              </div>
            </div>
            <div className="p-3 rounded-2xl bg-white border border-slate-200">
              <div className="text-[10px] font-bold uppercase text-ink-500">
                {tx({ vi: 'Số lượt đã làm', en: 'Attempts', zh: '作答次数' })}
              </div>
              <div className="text-lg font-extrabold text-ink-900 mt-0.5">
                {Math.max(1, attemptsCount)}
              </div>
            </div>
            <div className="p-3 rounded-2xl bg-white border border-slate-200 col-span-2 sm:col-span-1">
              <div className="text-[10px] font-bold uppercase text-ink-500">
                {tx({ vi: 'Trạng thái', en: 'Status', zh: '状态' })}
              </div>
              <div className={`text-sm font-extrabold mt-1 ${alreadyPassed ? 'text-emerald-700' : 'text-amber-700'}`}>
                {alreadyPassed
                  ? tx({ vi: 'Hoàn thành ✓', en: 'Completed ✓', zh: '已达标 ✓' })
                  : tx({ vi: 'Cần luyện thêm', en: 'Not yet passed', zh: '待达标' })}
              </div>
            </div>
          </div>
        )}

        <div className="flex flex-wrap items-center gap-3 pt-1">
          <button
            type="button"
            onClick={() => startExam(null)}
            className="px-6 py-3 rounded-2xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-extrabold flex items-center gap-2 shadow-sm transition"
          >
            <Play className="w-4 h-4 fill-current" />
            {bestScore !== null && bestScore !== undefined
              ? tx({ vi: 'Làm lại bài thi (Vào phòng thi)', en: 'Re-attempt Timed Quiz', zh: '重新进入考场作答' })
              : tx({ vi: 'Bắt đầu làm bài (Vào phòng thi)', en: 'Start Timed Quiz', zh: '开始计时测验' })}
          </button>

          {initialWrongIds.length > 0 && (
            <button
              type="button"
              onClick={() => startExam(initialWrongIds)}
              className="px-5 py-3 rounded-2xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-extrabold flex items-center gap-1.5 transition"
            >
              <Sparkles className="w-4 h-4" />
              {tx({
                vi: `Ôn lại ${initialWrongIds.length} câu làm sai`,
                en: `Retry ${initialWrongIds.length} Missed`,
                zh: `重做 ${initialWrongIds.length} 道错题`,
              })}
            </button>
          )}
        </div>
      </div>
    );
  }

  // =========================================================================
  // PHASE 2: DEDICATED FULL-SCREEN TIMED EXAM ROOM
  // =========================================================================
  if (phase === 'EXAM') {
    const currentQ = runQuestions[index];
    const currentAns = (currentQ && answers[currentQ.id]) || EMPTY_ANSWER;
    const totalSecs = effectiveLimitMinutes * 60;
    const isLowTime = isTimed && secondsLeft <= 60;
    const isWarnTime = isTimed && !isLowTime && totalSecs > 0 && secondsLeft <= totalSecs * 0.25;
    const unansweredCount = runQuestions.length - answeredCount;

    const updateAnswer = (qId: string, updater: (prev: StoredAnswer) => StoredAnswer) => {
      setAnswers((prev) => ({
        ...prev,
        [qId]: updater(prev[qId] || EMPTY_ANSWER),
      }));
    };

    return (
      <div className="fixed inset-0 z-50 bg-slate-100 flex flex-col">
        {/* Top Exam Room Header Bar */}
        <header className="bg-slate-900 text-white px-4 sm:px-6 h-14 shrink-0 flex items-center justify-between gap-3 shadow-md">
          <div className="min-w-0">
            {courseTitle && (
              <div className="text-[10px] font-bold uppercase tracking-wider text-slate-400 truncate">
                {courseTitle}
              </div>
            )}
            <div className="text-sm sm:text-base font-extrabold truncate flex items-center gap-2">
              <span>{title || tx({ vi: 'Bài kiểm tra trắc nghiệm', en: 'Timed Quiz', zh: '计时测验' })}</span>
              {isRetrySubset && (
                <span className="px-2 py-0.5 rounded-full bg-rose-500/20 text-rose-200 text-[10px] font-bold shrink-0">
                  {tx({ vi: 'Ôn câu sai', en: 'Missed Retry', zh: '错题重练' })}
                </span>
              )}
            </div>
          </div>

          <div className="flex items-center gap-2 sm:gap-3 shrink-0">
            {isTimed && (
              <div
                className={`px-3 py-1.5 rounded-xl font-mono text-sm font-black flex items-center gap-1.5 border ${
                  isLowTime
                    ? 'bg-rose-600 text-white border-rose-400 animate-pulse'
                    : isWarnTime
                      ? 'bg-amber-500/20 text-amber-200 border-amber-400/50'
                      : 'bg-white/10 text-white border-white/20'
                }`}
              >
                <Clock className="w-4 h-4" />
                <span>{formatClock(secondsLeft)}</span>
              </div>
            )}
            <button
              type="button"
              onClick={() => setConfirmSubmitOpen(true)}
              className="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold flex items-center gap-1.5 shadow-xs"
            >
              <Send className="w-3.5 h-3.5" />
              <span className="hidden sm:inline">{tx({ vi: 'Nộp bài', en: 'Submit', zh: '交卷' })}</span>
            </button>
            <button
              type="button"
              onClick={() => {
                if (
                  window.confirm(
                    tx({
                      vi: 'Thoát khỏi phòng thi? Kết quả lượt làm bài này sẽ không được lưu.',
                      en: 'Exit the exam room? Your current progress will not be saved.',
                      zh: '确定退出考场？本次作答进度将不会保存。',
                    }),
                  )
                ) {
                  setPhase('INTRO');
                }
              }}
              className="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-slate-200"
              title={tx({ vi: 'Thoát phòng thi', en: 'Exit exam room', zh: '退出考场' })}
            >
              <X className="w-4 h-4" />
            </button>
          </div>
        </header>

        {/* Main 2-Column Exam Workspace */}
        <div className="flex-1 overflow-y-auto">
          <div className="max-w-6xl mx-auto p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            {/* Left/Main Question Card */}
            <main className="lg:col-span-8 xl:col-span-9 space-y-4">
              {currentQ && (
                <div className="bg-white rounded-3xl border border-slate-200 shadow-sm p-5 sm:p-7 space-y-5">
                  <div className="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div className="flex items-center gap-2">
                      <span className="px-3 py-1 rounded-xl bg-blue-700 text-white text-xs font-extrabold">
                        {tx({ vi: 'Câu', en: 'Question', zh: '第' })} {index + 1} / {runQuestions.length}
                      </span>
                      <span className="px-2.5 py-1 rounded-lg bg-slate-100 text-ink-600 text-[11px] font-bold">
                        {currentQ.type === 'MULTI_CHOICE'
                          ? tx({ vi: 'Chọn nhiều đáp án', en: 'Multiple Choice', zh: '多选题' })
                          : currentQ.type === 'TRUE_FALSE'
                            ? tx({ vi: 'Đúng / Sai', en: 'True / False', zh: '判断题' })
                            : currentQ.type === 'FILL_IN_BLANK'
                              ? tx({ vi: 'Điền từ ngắn', en: 'Fill in the Blank', zh: '填空题' })
                              : tx({ vi: 'Trắc nghiệm 1 đáp án', en: 'Single Choice', zh: '单选题' })}
                      </span>
                    </div>
                    <button
                      type="button"
                      onClick={() =>
                        setFlaggedIds((prev) => ({ ...prev, [currentQ.id]: !prev[currentQ.id] }))
                      }
                      className={`px-3 py-1.5 rounded-xl text-xs font-bold border flex items-center gap-1.5 transition ${
                        flaggedIds[currentQ.id]
                          ? 'bg-amber-100 text-amber-800 border-amber-300'
                          : 'bg-white text-ink-600 border-slate-200 hover:bg-slate-50'
                      }`}
                    >
                      <Flag className="w-3.5 h-3.5" />
                      {flaggedIds[currentQ.id]
                        ? tx({ vi: 'Đã gắn cờ', en: 'Flagged', zh: '已标记' })
                        : tx({ vi: 'Gắn cờ xem lại', en: 'Flag for review', zh: '标记待查' })}
                    </button>
                  </div>

                  <div className="text-base sm:text-lg font-bold text-ink-900 leading-relaxed whitespace-pre-line">
                    <MathText text={currentQ.content} />
                  </div>

                  {currentQ.imageUrl && (
                    <img
                      src={currentQ.imageUrl}
                      alt="Question figure"
                      className="max-h-72 rounded-2xl border border-slate-200 object-contain"
                    />
                  )}

                  {(currentQ.type === 'SINGLE_CHOICE' || currentQ.type === 'MULTI_CHOICE') && (
                    <div className="space-y-2.5">
                      {(currentQ.options || []).map((opt, oi) => {
                        const isSelected = currentAns.selectedIds.includes(opt.id);
                        return (
                          <button
                            key={opt.id}
                            type="button"
                            onClick={() => {
                              updateAnswer(currentQ.id, (prev) => ({
                                ...prev,
                                selectedIds:
                                  currentQ.type === 'SINGLE_CHOICE'
                                    ? [opt.id]
                                    : prev.selectedIds.includes(opt.id)
                                      ? prev.selectedIds.filter((x) => x !== opt.id)
                                      : [...prev.selectedIds, opt.id],
                              }));
                            }}
                            className={`w-full text-left px-4 py-3.5 rounded-2xl border-2 transition flex items-start gap-3 text-sm font-medium ${
                              isSelected
                                ? 'border-blue-600 bg-blue-50/80 ring-2 ring-blue-200 text-blue-950'
                                : 'border-slate-200 bg-white hover:border-blue-300 hover:bg-slate-50'
                            }`}
                          >
                            <span
                              className={`w-7 h-7 rounded-lg font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5 ${
                                isSelected
                                  ? 'bg-blue-700 text-white'
                                  : 'bg-slate-100 text-ink-700'
                              }`}
                            >
                              {String.fromCharCode(65 + oi)}
                            </span>
                            <span className="flex-1 pt-0.5">
                              <MathText text={opt.text} />
                            </span>
                          </button>
                        );
                      })}
                    </div>
                  )}

                  {currentQ.type === 'TRUE_FALSE' && (
                    <div className="space-y-2.5">
                      {(currentQ.trueFalseItems || []).map((tf) => (
                        <div
                          key={tf.id}
                          className="p-3.5 rounded-2xl border border-slate-200 flex flex-wrap items-center justify-between gap-2 text-sm"
                        >
                          <div className="flex-1 min-w-[200px]">
                            <MathText text={tf.statement} />
                          </div>
                          <div className="flex gap-1.5">
                            {[true, false].map((val) => {
                              const active = currentAns.tfAnswers[tf.id] === val;
                              return (
                                <button
                                  key={String(val)}
                                  type="button"
                                  onClick={() =>
                                    updateAnswer(currentQ.id, (prev) => ({
                                      ...prev,
                                      tfAnswers: { ...prev.tfAnswers, [tf.id]: val },
                                    }))
                                  }
                                  className={`px-3.5 py-1.5 rounded-xl text-xs font-bold border ${
                                    active
                                      ? 'bg-blue-700 text-white border-blue-700'
                                      : 'bg-white text-ink-700 border-slate-300 hover:bg-slate-50'
                                  }`}
                                >
                                  {val
                                    ? tx({ vi: 'Đúng', en: 'True', zh: '正确' })
                                    : tx({ vi: 'Sai', en: 'False', zh: '错误' })}
                                </button>
                              );
                            })}
                          </div>
                        </div>
                      ))}
                    </div>
                  )}

                  {currentQ.type === 'FILL_IN_BLANK' && (
                    <input
                      type="text"
                      value={currentAns.textAnswer}
                      onChange={(e) => {
                        const val = e.target.value;
                        updateAnswer(currentQ.id, (prev) => ({ ...prev, textAnswer: val }));
                      }}
                      placeholder={tx({ vi: 'Nhập đáp án của bạn...', en: 'Type your answer...', zh: '请输入您的答案...' })}
                      className="w-full px-4 py-3.5 rounded-2xl border-2 border-slate-300 text-sm font-medium focus:outline-none focus:border-blue-600"
                    />
                  )}

                  {/* Question Footer Navigation */}
                  <div className="flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
                    <button
                      type="button"
                      disabled={index <= 0}
                      onClick={() => setIndex((i) => Math.max(0, i - 1))}
                      className="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-extrabold text-ink-700 disabled:opacity-40 flex items-center gap-1.5"
                    >
                      <ArrowLeft className="w-3.5 h-3.5" />
                      {tx({ vi: 'Câu trước', en: 'Previous', zh: '上一题' })}
                    </button>

                    {index + 1 >= runQuestions.length ? (
                      <button
                        type="button"
                        onClick={() => setConfirmSubmitOpen(true)}
                        className="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold flex items-center gap-1.5 shadow-sm"
                      >
                        <Send className="w-3.5 h-3.5" />
                        {tx({ vi: 'Hoàn tất & Nộp bài', en: 'Finish & Submit', zh: '完成并交卷' })}
                      </button>
                    ) : (
                      <button
                        type="button"
                        onClick={() => setIndex((i) => Math.min(runQuestions.length - 1, i + 1))}
                        className="px-5 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-xs font-extrabold flex items-center gap-1.5 shadow-sm"
                      >
                        {tx({ vi: 'Câu tiếp theo', en: 'Next Question', zh: '下一题' })}
                        <ArrowRight className="w-3.5 h-3.5" />
                      </button>
                    )}
                  </div>
                </div>
              )}
            </main>

            {/* Right Sidebar: Quiz Navigation Grid + Countdown */}
            <aside className="lg:col-span-4 xl:col-span-3 space-y-4 lg:sticky lg:top-6">
              {isTimed && (
                <div
                  className={`p-4 rounded-2xl border text-center space-y-1 ${
                    isLowTime
                      ? 'bg-rose-50 border-rose-300 text-rose-900'
                      : isWarnTime
                        ? 'bg-amber-50 border-amber-300 text-amber-900'
                        : 'bg-white border-slate-200 text-ink-900'
                  }`}
                >
                  <div className="text-[10px] font-extrabold uppercase tracking-widest opacity-70">
                    {tx({ vi: 'Thời gian còn lại', en: 'Time Remaining', zh: '剩余时间' })}
                  </div>
                  <div className="text-3xl font-mono font-black tracking-wider">
                    {formatClock(secondsLeft)}
                  </div>
                </div>
              )}

              <div className="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-3">
                <div className="flex items-center justify-between text-xs font-extrabold text-ink-900">
                  <span>{tx({ vi: 'Bảng câu hỏi', en: 'Quiz Navigation', zh: '题目导航' })}</span>
                  <span className="text-blue-700">
                    {answeredCount}/{runQuestions.length}
                  </span>
                </div>

                <div className="grid grid-cols-5 gap-2">
                  {runQuestions.map((q, qi) => {
                    const done = isQuestionAnswered(q, answers[q.id]);
                    const active = qi === index;
                    const flagged = Boolean(flaggedIds[q.id]);
                    return (
                      <button
                        key={q.id}
                        type="button"
                        onClick={() => setIndex(qi)}
                        className={`relative h-10 rounded-xl text-xs font-extrabold border-2 transition ${
                          active
                            ? 'border-blue-700 bg-blue-50 text-blue-900 ring-2 ring-blue-200'
                            : done
                              ? 'border-emerald-500 bg-emerald-600 text-white'
                              : 'border-slate-200 bg-slate-50 text-ink-600 hover:border-blue-300'
                        }`}
                      >
                        {qi + 1}
                        {flagged && (
                          <span className="absolute -top-1 -right-1 w-3 h-3 rounded-full bg-amber-500 border-2 border-white" />
                        )}
                      </button>
                    );
                  })}
                </div>

                <div className="flex flex-wrap items-center gap-x-3 gap-y-1 text-[10px] text-ink-500 pt-1">
                  <span className="inline-flex items-center gap-1">
                    <span className="w-2.5 h-2.5 rounded bg-emerald-600" />
                    {tx({ vi: 'Đã làm', en: 'Answered', zh: '已答' })}
                  </span>
                  <span className="inline-flex items-center gap-1">
                    <span className="w-2.5 h-2.5 rounded bg-slate-200 border border-slate-300" />
                    {tx({ vi: 'Chưa làm', en: 'Unanswered', zh: '未答' })}
                  </span>
                  <span className="inline-flex items-center gap-1">
                    <span className="w-2.5 h-2.5 rounded-full bg-amber-500" />
                    {tx({ vi: 'Gắn cờ', en: 'Flagged', zh: '已标记' })}
                  </span>
                </div>

                <button
                  type="button"
                  onClick={() => setConfirmSubmitOpen(true)}
                  className="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold flex items-center justify-center gap-1.5 shadow-xs"
                >
                  <Send className="w-3.5 h-3.5" />
                  {tx({ vi: 'Nộp bài & Chấm điểm', en: 'Submit & Grade', zh: '交卷并评分' })}
                </button>
              </div>
            </aside>
          </div>
        </div>

        {/* Submit Confirmation Modal */}
        {confirmSubmitOpen && (
          <div className="fixed inset-0 z-[60] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div className="w-full max-w-md bg-white rounded-3xl p-6 shadow-2xl border border-slate-200 space-y-4">
              <div className="flex items-start gap-3">
                <div className="w-10 h-10 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                  <AlertTriangle className="w-5 h-5" />
                </div>
                <div className="space-y-1">
                  <h3 className="text-base font-extrabold text-ink-900">
                    {tx({ vi: 'Xác nhận nộp bài thi?', en: 'Submit your quiz attempt?', zh: '确认提交测验吗？' })}
                  </h3>
                  <p className="text-xs text-ink-600 leading-relaxed">
                    {unansweredCount > 0
                      ? tx({
                          vi: `Bạn đã trả lời ${answeredCount}/${runQuestions.length} câu (còn ${unansweredCount} câu chưa làm). Bạn vẫn muốn nộp bài ngay?`,
                          en: `You answered ${answeredCount}/${runQuestions.length} questions (${unansweredCount} unanswered). Submit anyway?`,
                          zh: `您已完成 ${answeredCount}/${runQuestions.length} 题（仍有 ${unansweredCount} 题未作答）。确定立即交卷吗？`,
                        })
                      : tx({
                          vi: `Bạn đã hoàn thành toàn bộ ${runQuestions.length}/${runQuestions.length} câu hỏi. Bấm xác nhận để chấm điểm ngay.`,
                          en: `You have answered all ${runQuestions.length}/${runQuestions.length} questions. Confirm to grade immediately.`,
                          zh: `您已完成全部 ${runQuestions.length}/${runQuestions.length} 道题目，确认后将立即评分。`,
                        })}
                  </p>
                </div>
              </div>
              <div className="flex justify-end gap-2 pt-1">
                <button
                  type="button"
                  onClick={() => setConfirmSubmitOpen(false)}
                  className="px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold text-ink-700"
                >
                  {tx({ vi: 'Quay lại làm tiếp', en: 'Continue Attempt', zh: '继续作答' })}
                </button>
                <button
                  type="button"
                  onClick={() => finalizeExam(false)}
                  className="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold"
                >
                  {tx({ vi: 'Nộp bài ngay', en: 'Submit Now', zh: '立即交卷' })}
                </button>
              </div>
            </div>
          </div>
        )}
      </div>
    );
  }

  // =========================================================================
  // PHASE 3: FULL-SCREEN POST-SUBMISSION SCORE & DETAILED REVIEW
  // =========================================================================
  const total = runQuestions.length;
  const correctCount = runQuestions.filter((q) => gradeQuestion(q, answers[q.id])).length;
  const pct = total > 0 ? Math.round((correctCount / total) * 100) : 0;
  const passed = pct >= passPercent;
  const wrongIds = runQuestions.filter((q) => !gradeQuestion(q, answers[q.id])).map((q) => q.id);

  return (
    <div className="fixed inset-0 z-50 bg-slate-100 flex flex-col">
      <header className="bg-slate-900 text-white px-4 sm:px-6 h-14 shrink-0 flex items-center justify-between gap-3 shadow-md">
        <div className="text-sm sm:text-base font-extrabold truncate">
          {tx({ vi: 'Kết quả & Xem lại bài làm:', en: 'Attempt Review:', zh: '成绩与错题回顾：' })}{' '}
          {title}
        </div>
        <button
          type="button"
          onClick={() => setPhase('INTRO')}
          className="px-4 py-1.5 rounded-xl bg-white text-slate-900 hover:bg-slate-100 text-xs font-extrabold flex items-center gap-1.5"
        >
          <ArrowLeft className="w-3.5 h-3.5" />
          {tx({ vi: 'Quay lại khóa học', en: 'Back to Course', zh: '返回课程' })}
        </button>
      </header>

      <div className="flex-1 overflow-y-auto">
        <div className="max-w-4xl mx-auto p-4 sm:p-6 space-y-5">
          {/* Score Hero Card */}
          <div className="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200 shadow-sm text-center space-y-4">
            <div
              className={`w-16 h-16 rounded-2xl mx-auto flex items-center justify-center ${
                passed ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'
              }`}
            >
              <Trophy className="w-8 h-8" />
            </div>
            <div className="space-y-1">
              <h3 className="text-2xl font-extrabold text-ink-900">
                {passed
                  ? tx({ vi: 'Xuất sắc! Bạn đã đạt chuẩn bài thi 🎉', en: 'Great job! Quiz Passed 🎉', zh: '太棒了！测验已通过 🎉' })
                  : tx({ vi: 'Chưa đạt chuẩn — Xem lại lời giải bên dưới', en: 'Not yet passed — Review answers below', zh: '暂未达标 — 请查看下方解析' })}
              </h3>
              {timedOut && (
                <p className="text-xs font-bold text-rose-600">
                  ⏱ {tx({ vi: 'Đã hết giờ làm bài — hệ thống tự động nộp và chấm điểm.', en: 'Time expired — submitted and graded automatically.', zh: '考试时间已到 — 系统已自动交卷评分。' })}
                </p>
              )}
              <p className="text-sm text-ink-600">
                {tx({ vi: 'Điểm số:', en: 'Score:', zh: '得分：' })}{' '}
                <strong className="text-blue-700">
                  {correctCount}/{total} ({pct}%)
                </strong>{' '}
                • {tx({ vi: 'Chuẩn đạt:', en: 'Pass:', zh: '及格线：' })} {passPercent}% •{' '}
                {tx({ vi: 'Thời gian làm:', en: 'Time spent:', zh: '用时：' })}{' '}
                <strong className="font-mono">{formatClock(elapsedSeconds)}</strong>
              </p>
            </div>

            <div className="flex flex-wrap items-center justify-center gap-2.5 pt-1">
              <button
                type="button"
                onClick={() => setPhase('INTRO')}
                className="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-extrabold flex items-center gap-1.5"
              >
                <ArrowLeft className="w-3.5 h-3.5" />
                {tx({ vi: 'Quay lại khóa học', en: 'Back to Course', zh: '返回课程' })}
              </button>
              {wrongIds.length > 0 && (
                <button
                  type="button"
                  onClick={() => startExam(wrongIds)}
                  className="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold flex items-center gap-1.5"
                >
                  <Sparkles className="w-3.5 h-3.5" />
                  {tx({
                    vi: `Thi lại ${wrongIds.length} câu sai`,
                    en: `Retry ${wrongIds.length} Missed`,
                    zh: `重做 ${wrongIds.length} 道错题`,
                  })}
                </button>
              )}
              <button
                type="button"
                onClick={() => startExam(null)}
                className="px-5 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-xs font-extrabold flex items-center gap-1.5"
              >
                <RotateCcw className="w-3.5 h-3.5" />
                {tx({ vi: 'Thi lại toàn bộ', en: 'Retake Full Quiz', zh: '重做全部题目' })}
              </button>
            </div>
          </div>

          {/* Question-by-Question Review */}
          <div className="space-y-3">
            <h4 className="text-xs font-extrabold uppercase tracking-wider text-ink-600">
              {tx({ vi: 'Chi tiết bài làm & Giải thích đáp án', en: 'Detailed Answer Review', zh: '作答详情与解析' })}
            </h4>
            {runQuestions.map((q, qi) => {
              const ans = answers[q.id] || EMPTY_ANSWER;
              const ok = gradeQuestion(q, ans);
              let correctText = q.sampleAnswer || '';
              if (!correctText && q.options && q.correctOptionIds?.length) {
                const cs = new Set(q.correctOptionIds);
                correctText = q.options
                  .filter((o) => cs.has(o.id))
                  .map((o) => o.text)
                  .join('; ');
              }
              return (
                <div
                  key={q.id}
                  className={`p-5 rounded-2xl bg-white border border-l-4 space-y-2.5 ${
                    ok ? 'border-slate-200 border-l-emerald-600' : 'border-rose-200 border-l-rose-600'
                  }`}
                >
                  <div className="flex items-start justify-between gap-2">
                    <div className="text-sm font-extrabold text-ink-900 leading-relaxed">
                      <span className="text-ink-400 mr-1.5">#{qi + 1}</span>
                      <MathText text={q.content} />
                    </div>
                    {ok ? (
                      <span className="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold shrink-0 inline-flex items-center gap-1">
                        <CheckCircle2 className="w-3 h-3" />
                        {tx({ vi: 'Đúng', en: 'Correct', zh: '正确' })}
                      </span>
                    ) : (
                      <span className="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-extrabold shrink-0 inline-flex items-center gap-1">
                        <XCircle className="w-3 h-3" />
                        {tx({ vi: 'Sai', en: 'Wrong', zh: '错误' })}
                      </span>
                    )}
                  </div>

                  {correctText && (
                    <div className="text-xs bg-emerald-50 border border-emerald-200 text-emerald-900 px-3 py-2 rounded-xl">
                      <strong>{tx({ vi: 'Đáp án đúng:', en: 'Correct answer:', zh: '正确答案：' })}</strong>{' '}
                      <MathText text={correctText} />
                    </div>
                  )}

                  {q.explanation && (
                    <div className="text-xs text-ink-600 leading-relaxed">
                      <strong>{tx({ vi: 'Giải thích:', en: 'Explanation:', zh: '解析：' })}</strong>{' '}
                      <MathText text={q.explanation} />
                    </div>
                  )}
                </div>
              );
            })}
          </div>
        </div>
      </div>
    </div>
  );
};

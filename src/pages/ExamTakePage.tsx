import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { useNavigate, useParams, useSearchParams } from 'react-router-dom';
import {
  Calculator,
  ChevronLeft,
  ChevronRight,
  Clock,
  Flag,
  LayoutGrid,
  Send,
  ShieldCheck,
  X,
} from 'lucide-react';
import { AntiCheatGuard } from '../components/exam/AntiCheatGuard';
import { DynamicWatermark } from '../components/exam/DynamicWatermark';
import { ExamCalculatorSheet } from '../components/exam/ExamCalculatorSheet';
import { PauseWarningModal } from '../components/exam/PauseWarningModal';
import { QuestionRenderer } from '../components/exam/QuestionRenderer';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useExamPlatform } from '../context/ExamContext';
import { useTranslation } from '../i18n';
import type { KeystrokeTelemetry, ViolationEvent } from '../types/exam';
import {
  computeForensicCode,
  shouldLockSingleQuestionViewport,
} from '../utils/antiScreenshot';

function isAnswerPayloadFilled(payload: unknown): boolean {
  if (typeof payload === 'string') return payload.trim().length > 0;
  if (Array.isArray(payload)) {
    return payload.some((item) => String(item ?? '').trim().length > 0);
  }
  if (payload && typeof payload === 'object') {
    return Object.keys(payload).length > 0;
  }
  return false;
}

function formatClock(totalSeconds: number): string {
  const safe = Math.max(0, Math.floor(totalSeconds));
  const mins = Math.floor(safe / 60);
  const secs = safe % 60;
  return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
}

interface ExamCountdownBadgeProps {
  activeAttemptId?: string;
  attemptStartedAt?: string;
  examDurationMinutes?: number;
  attemptBonusSeconds: number;
  serverClockOffsetMs: number;
  onExpire: () => void;
}

const ExamCountdownBadge: React.FC<ExamCountdownBadgeProps> = React.memo(
  ({
    activeAttemptId,
    attemptStartedAt,
    examDurationMinutes,
    attemptBonusSeconds,
    serverClockOffsetMs,
    onExpire,
  }) => {
    const [remainingSeconds, setRemainingSeconds] = useState(900);
    const onExpireRef = useRef(onExpire);
    onExpireRef.current = onExpire;

    useEffect(() => {
      if (!activeAttemptId || !attemptStartedAt || !examDurationMinutes) return;
      const startedMs = new Date(attemptStartedAt).getTime();
      const totalAllowedMs = (examDurationMinutes * 60 + attemptBonusSeconds) * 1000;
      const computeLeft = () => {
        const nowServerMs = Date.now() + serverClockOffsetMs;
        return Math.max(0, Math.floor((startedMs + totalAllowedMs - nowServerMs) / 1000));
      };

      const initialLeft = computeLeft();
      setRemainingSeconds(initialLeft);
      if (initialLeft <= 0) {
        onExpireRef.current();
        return;
      }

      const id = window.setInterval(() => {
        const left = computeLeft();
        setRemainingSeconds(left);
        if (left <= 0) {
          window.clearInterval(id);
          onExpireRef.current();
        }
      }, 1000);
      return () => window.clearInterval(id);
    }, [
      activeAttemptId,
      attemptStartedAt,
      examDurationMinutes,
      attemptBonusSeconds,
      serverClockOffsetMs,
    ]);

    return (
      <div
        className={`px-2 sm:px-2.5 py-1 rounded-lg font-mono text-xs sm:text-sm font-bold flex items-center gap-1 shrink-0 whitespace-nowrap ${
          remainingSeconds < 300
            ? 'bg-rose-100 text-rose-700 animate-pulse'
            : 'bg-brand-50 text-brand-700'
        }`}
      >
        <Clock className="w-3.5 h-3.5 shrink-0" />
        {formatClock(remainingSeconds)}
      </div>
    );
  },
);

export const ExamTakePage: React.FC = () => {
  const { examId } = useParams<{ examId: string }>();
  const [searchParams] = useSearchParams();
  const attemptId = searchParams.get('attempt') ?? '';
  const navigate = useNavigate();
  const { t, tx } = useTranslation();

  const {
    exams,
    shifts,
    questions,
    attempts,
    serverClockOffsetMs,
    syncStatus,
    saveAnswer,
    toggleFlagQuestion,
    updateCurrentIndex,
    recordViolation,
    submitUnlockRequestNote,
    verifyRescuePin,
    submitAttempt,
  } = useExamPlatform();

  const exam = exams.find((e) => e.id === examId);
  const attempt = attempts.find((a) => a.id === attemptId);
  const activeShift = attempt?.shiftId
    ? shifts.find((s) => s.id === attempt.shiftId)
    : exam
      ? shifts.find((s) => s.examId === exam.id && s.roomPin === exam.roomPin)
      : undefined;
  const effectiveRoomStatus = activeShift?.status ?? exam?.status;

  const [fontSizePx, setFontSizePx] = useState(16);
  const [viewMode, setViewMode] = useState<'ONE' | 'TEN' | 'ALL'>('ONE');
  const mainScrollRef = useRef<HTMLElement | null>(null);
  const [calcOpen, setCalcOpen] = useState(false);
  const [gridOpen, setGridOpen] = useState(false);
  const [confirmSubmitOpen, setConfirmSubmitOpen] = useState(false);
  const [pausedModal, setPausedModal] = useState(false);
  const [pauseReason, setPauseReason] = useState('');
  const [oneWaySeconds, setOneWaySeconds] = useState(exam?.perQuestionSeconds ?? 60);
  const [timeExpiredSyncing, setTimeExpiredSyncing] = useState(false);

  const questionMap = useMemo(
    () => new Map(questions.map((q) => [q.id, q])),
    [questions],
  );

  // Redirect automatically if already SUBMITTED / AUTO_SUBMITTED or room is still in WAITING lobby
  useEffect(() => {
    if (!attempt || !exam) return;
    if (attempt.status === 'SUBMITTED' || attempt.status === 'AUTO_SUBMITTED') {
      navigate(`/exam/${exam.id}/result?attempt=${attempt.id}`, { replace: true });
      return;
    }
    if (effectiveRoomStatus === 'WAITING') {
      navigate(`/exam/${exam.id}/lobby?attempt=${attempt.id}`, { replace: true });
      return;
    }
    if (effectiveRoomStatus === 'OPEN' && attempt.status === 'IN_PROGRESS') {
      try {
        sessionStorage.setItem(`vne_exam_begun_${attempt.id}`, '1');
      } catch {
        // Ignore storage errors
      }
    }
  }, [attempt, effectiveRoomStatus, exam, navigate]);

  // Prevent duplicate auto-submit when global timer reaches 0
  const autoSubmittedRef = useRef(false);
  const activeAttemptId = attempt?.id;
  const attemptStartedAt = attempt?.startedAt;
  const attemptBonusSeconds = attempt?.bonusSeconds ?? 0;
  const attemptStatus = attempt?.status;
  const totalAssigned = attempt?.assignedQuestions.length ?? 0;
  const examDurationMinutes = exam?.durationMinutes;
  const oneWayMode = exam?.oneWayMode ?? false;
  const perQuestionSeconds = exam?.perQuestionSeconds ?? 0;

  const jitterTimerRef = useRef<number | null>(null);
  useEffect(() => {
    autoSubmittedRef.current = false;
    return () => {
      if (jitterTimerRef.current !== null) {
        window.clearTimeout(jitterTimerRef.current);
        jitterTimerRef.current = null;
      }
    };
  }, [activeAttemptId]);

  const triggerFairAutoSubmit = useCallback(() => {
    if (!activeAttemptId || autoSubmittedRef.current) return;
    autoSubmittedRef.current = true;
    setTimeExpiredSyncing(true);
    const jitterMs = 300 + Math.floor(Math.random() * 4200);
    if (jitterTimerRef.current !== null) window.clearTimeout(jitterTimerRef.current);
    jitterTimerRef.current = window.setTimeout(() => {
      void submitAttempt(activeAttemptId, true);
    }, jitterMs);
  }, [activeAttemptId, submitAttempt]);

  const currentIndex = Math.min(
    attempt?.currentQuestionIndex ?? 0,
    Math.max(0, totalAssigned - 1),
  );
  const currentSnapshot = attempt?.assignedQuestions[currentIndex];
  const currentQuestion = currentSnapshot
    ? questionMap.get(currentSnapshot.questionId)
    : undefined;

  // One-way micro-timer per question if enabled (independent of answering updates)
  useEffect(() => {
    if (
      !oneWayMode ||
      !activeAttemptId ||
      attemptStatus === 'LOCKED' ||
      pausedModal ||
      perQuestionSeconds <= 0
    ) {
      return;
    }
    setOneWaySeconds(perQuestionSeconds);
    const id = window.setInterval(() => {
      setOneWaySeconds((prev) => {
        if (prev <= 1) {
          if (currentIndex < totalAssigned - 1) {
            updateCurrentIndex(activeAttemptId, currentIndex + 1);
          } else {
            void submitAttempt(activeAttemptId, false);
          }
          return perQuestionSeconds;
        }
        return prev - 1;
      });
    }, 1000);
    return () => window.clearInterval(id);
  }, [
    activeAttemptId,
    attemptStatus,
    currentIndex,
    oneWayMode,
    pausedModal,
    perQuestionSeconds,
    submitAttempt,
    totalAssigned,
    updateCurrentIndex,
  ]);

  const handlePauseChange = useCallback(
    (paused: boolean, _awayDelta: number, reason: string) => {
      setPausedModal(paused);
      if (reason) setPauseReason(reason);
    },
    [],
  );

  const handleViolation = useCallback(
    (event: Omit<ViolationEvent, 'id' | 'occurredAt'>) => {
      if (!attempt) return;
      const res = recordViolation(attempt.id, event);
      if (res.locked) {
        setPausedModal(true);
      }
    },
    [attempt, recordViolation],
  );

  if (!exam || !attempt || !currentSnapshot || !currentQuestion) {
    return (
      <div className="min-h-screen bg-surface-100 flex flex-col items-center justify-center p-6 text-center">
        <p className="text-sm text-ink-700 mb-3">
          {tx({
            vi: 'Không tìm thấy phiên thi đang hoạt động.',
            en: 'Active exam session not found.',
            zh: '未找到正在进行的考试会话。',
          })}
        </p>
        <button
          type="button"
          onClick={() => navigate('/')}
          className="px-4 py-2.5 rounded-xl bg-brand-600 text-white text-xs font-bold"
        >
          {t('common.backHome')}
        </button>
      </div>
    );
  }

  const isLocked = attempt.status === 'LOCKED';
  const maxLeavesAllowed = exam.maxLeaveCount + attempt.extraLeaveAllowance;
  const answeredCount = attempt.assignedQuestions.filter((snap) =>
    isAnswerPayloadFilled(attempt.answers[snap.questionId]?.answerPayload),
  ).length;
  const isFlagged = attempt.flaggedQuestionIds.includes(currentQuestion.id);

  const handleQuestionAnswerChange = (
    targetQuestion: NonNullable<typeof currentQuestion>,
    targetIdx: number,
    payload: string | string[] | Record<string, boolean>,
    telemetry?: KeystrokeTelemetry,
  ) => {
    saveAnswer(attempt.id, targetQuestion.id, payload, telemetry, targetIdx);
    if (
      targetQuestion.type === 'SINGLE_CHOICE' &&
      targetQuestion.aiHoneypotOptionId &&
      payload === targetQuestion.aiHoneypotOptionId
    ) {
      recordViolation(attempt.id, {
        severity: 'HONEYPOT',
        eventType: 'AI_HONEYPOT_OPTION',
        durationSeconds: 0,
        detail: tx({
          vi: `Chọn đúng đáp án Bẫy AI ở câu ${targetIdx + 1}`,
          en: `Selected AI-honeypot trap option on question ${targetIdx + 1}`,
          zh: `第 ${targetIdx + 1} 题选择了 AI 诱捕干扰选项`,
        }),
      });
    }
  };

  const forensicCode = computeForensicCode(
    attempt.studentCode,
    attempt.id,
    attempt.deviceToken,
  );
  const singleQuestionLocked = shouldLockSingleQuestionViewport(exam);
  const effectiveViewMode: 'ONE' | 'TEN' | 'ALL' = singleQuestionLocked
    ? 'ONE'
    : viewMode;
  const totalQuestions = attempt.assignedQuestions.length;
  const pageSize = 10;
  const currentPage = Math.floor(currentIndex / pageSize);
  const totalPages = Math.max(1, Math.ceil(totalQuestions / pageSize));
  const visibleSliceStart =
    effectiveViewMode === 'ONE'
      ? currentIndex
      : effectiveViewMode === 'TEN'
        ? currentPage * pageSize
        : 0;
  const visibleSliceEnd =
    effectiveViewMode === 'ONE'
      ? currentIndex + 1
      : effectiveViewMode === 'TEN'
        ? Math.min(totalQuestions, (currentPage + 1) * pageSize)
        : totalQuestions;
  const visibleEntries = attempt.assignedQuestions
    .slice(visibleSliceStart, visibleSliceEnd)
    .map((snap, offset) => ({
      snap,
      idx: visibleSliceStart + offset,
      qObj: questionMap.get(snap.questionId),
    }));

  const handleConfirmSubmit = async () => {
    setConfirmSubmitOpen(false);
    await submitAttempt(attempt.id, false);
    navigate(`/exam/${exam.id}/result?attempt=${attempt.id}`, { replace: true });
  };

  const lockedWait = attempt.lockedAt
    ? attempt.lockedWaitSeconds +
      Math.max(0, Math.round((Date.now() - new Date(attempt.lockedAt).getTime()) / 1000))
    : attempt.lockedWaitSeconds;

  return (
    <div className="h-[100dvh] flex flex-col bg-surface-100 overflow-hidden relative select-none exam-secure-surface">
      {timeExpiredSyncing && (
        <div
          className="fixed inset-0 z-50 bg-ink-900/85 backdrop-blur-sm flex items-center justify-center p-6 text-center"
          role="status"
          aria-live="assertive"
        >
          <div className="max-w-sm w-full bg-white rounded-2xl border border-slate-200 shadow-2xl p-6 space-y-3">
            <div className="w-10 h-10 mx-auto rounded-full border-4 border-brand-600 border-t-transparent animate-spin" />
            <h2 className="text-base font-extrabold text-ink-900">
              {tx({
                vi: 'Đã hết giờ làm bài',
                en: 'Time is up',
                zh: '考试时间已到',
              })}
            </h2>
            <p className="text-xs text-ink-600 leading-relaxed">
              {tx({
                vi: 'Hệ thống đã khóa bài làm tại mốc 00:00 và đang đồng bộ bài nộp an toàn lên máy chủ. Vui lòng không đóng trình duyệt...',
                en: 'The system locked your answers at 00:00 and is securely syncing your submission to the server. Please do not close your browser...',
                zh: '系统已在 00:00 锁定答卷，正在安全同步提交至服务器，请勿关闭浏览器...',
              })}
            </p>
          </div>
        </div>
      )}
      <DynamicWatermark
        studentCode={attempt.studentCode}
        studentName={attempt.studentName}
        deviceToken={attempt.deviceToken}
        attemptId={attempt.id}
      />

      <AntiCheatGuard
        enabled={!isLocked && !(exam.examMode === 'HOMEWORK' && exam.disableAntiCheat)}
        gracePeriodMs={exam.gracePeriodMs}
        isLocked={isLocked}
        requireFullscreen={
          Boolean(exam.requireFullscreen) &&
          !(exam.examMode === 'HOMEWORK' && exam.disableAntiCheat)
        }
        antiCameraIdleShield={
          Boolean(exam.canvasAntiOcr) &&
          !(exam.examMode === 'HOMEWORK' && exam.disableAntiCheat)
        }
        onPauseChange={handlePauseChange}
        onViolation={handleViolation}
      />

      {/* Fixed Top Bar */}
      <header className="safe-top shrink-0 bg-white border-b border-slate-200 z-30">
        <div className="min-h-[52px] py-1.5 px-2.5 sm:px-4 flex items-center justify-between gap-1.5">
          <div className="flex items-center gap-1.5 sm:gap-2 min-w-0">
            <ExamCountdownBadge
              activeAttemptId={activeAttemptId}
              attemptStartedAt={attemptStartedAt}
              examDurationMinutes={examDurationMinutes}
              attemptBonusSeconds={attemptBonusSeconds}
              serverClockOffsetMs={serverClockOffsetMs}
              onExpire={triggerFairAutoSubmit}
            />
            <span className="text-xs font-mono font-bold text-ink-800 shrink-0 whitespace-nowrap">
              {currentIndex + 1}/{attempt.assignedQuestions.length}
            </span>
          </div>

          <div className="flex items-center gap-1 sm:gap-1.5 shrink-0">
            <span
              className={`text-[11px] font-semibold px-2 py-1 rounded-lg flex items-center gap-1 shrink-0 whitespace-nowrap ${
                attempt.leaveCount > 0
                  ? 'bg-amber-100 text-amber-800'
                  : 'bg-support-50 text-support-700'
              }`}
            >
              <ShieldCheck className="w-3.5 h-3.5 shrink-0" />
              {attempt.leaveCount}/{maxLeavesAllowed}
            </span>

            <span
              className={`hidden sm:inline-flex items-center px-2 py-1 rounded-lg text-[10px] font-bold whitespace-nowrap ${
                syncStatus === 'SAVED'
                  ? 'bg-emerald-50 text-emerald-700'
                  : syncStatus === 'SAVING'
                    ? 'bg-amber-50 text-amber-800'
                    : 'bg-slate-100 text-ink-600'
              }`}
              title={tx({
                vi: 'Trạng thái lưu bài làm',
                en: 'Answer sync status',
                zh: '答卷保存状态',
              })}
            >
              {syncStatus === 'SAVED'
                ? tx({ vi: 'Đã lưu ✓', en: 'Saved ✓', zh: '已保存 ✓' })
                : syncStatus === 'SAVING'
                  ? tx({ vi: 'Đang lưu...', en: 'Saving...', zh: '正在保存...' })
                  : tx({ vi: 'Lưu cục bộ', en: 'Saved locally', zh: '本地已存' })}
            </span>

            <button
              type="button"
              onClick={() => setFontSizePx((s) => Math.max(14, s - 1))}
              className="w-7 h-7 rounded-lg border border-slate-200 text-xs font-bold text-ink-700 bg-slate-50 shrink-0"
              title={tx({ vi: 'Giảm cỡ chữ', en: 'Decrease font size', zh: '减小字体' })}
            >
              A-
            </button>
            <button
              type="button"
              onClick={() => setFontSizePx((s) => Math.min(20, s + 1))}
              className="w-7 h-7 rounded-lg border border-slate-200 text-xs font-bold text-ink-700 bg-slate-50 shrink-0"
              title={tx({ vi: 'Tăng cỡ chữ', en: 'Increase font size', zh: '增大字体' })}
            >
              A+
            </button>
          </div>
        </div>
      </header>

      {/* View Mode Switcher Bar */}
      {!exam.oneWayMode && (
        <div className="bg-slate-50 border-b border-slate-200 px-2.5 sm:px-4 py-1.5 flex flex-wrap items-center justify-between gap-2 z-30 shrink-0">
          <span className="text-[11px] font-semibold text-ink-600 hidden sm:inline">
            {tx({ vi: 'Chế độ hiển thị:', en: 'Display mode:', zh: '显示模式：' })}
          </span>
          <div className="flex items-center gap-1 bg-white border border-slate-200 rounded-xl p-0.5 mx-auto sm:mx-0">
            {(
              [
                ['ONE', tx({ vi: '1 câu', en: '1 Q', zh: '单题' })],
                ['TEN', tx({ vi: '10 câu / trang', en: '10 / page', zh: '每页10题' })],
                ['ALL', tx({ vi: `Tất cả (${totalQuestions})`, en: `All (${totalQuestions})`, zh: `全部 (${totalQuestions})` })],
              ] as const
            ).map(([modeKey, label]) => (
              <button
                key={modeKey}
                type="button"
                onClick={() => {
                  setViewMode(modeKey);
                  mainScrollRef.current?.scrollTo({ top: 0, behavior: 'smooth' });
                }}
                className={`px-2.5 py-1 rounded-lg text-[11px] font-bold transition whitespace-nowrap ${
                  effectiveViewMode === modeKey
                    ? 'bg-brand-600 text-white shadow-2xs'
                    : 'text-ink-600 hover:bg-slate-50'
                }`}
              >
                {label}
              </button>
            ))}
          </div>
          <div className="flex items-center gap-2 mx-auto sm:mx-0">
            {effectiveViewMode === 'TEN' ? (
              <span className="text-[11px] font-mono font-bold text-brand-700 whitespace-nowrap">
                {tx({
                  vi: `Trang ${currentPage + 1}/${totalPages}`,
                  en: `Page ${currentPage + 1}/${totalPages}`,
                  zh: `第 ${currentPage + 1}/${totalPages} 页`,
                })}
              </span>
            ) : exam.canvasAntiOcr ? (
              <span className="text-[11px] font-mono font-semibold text-ink-500 hidden sm:inline whitespace-nowrap">
                {tx({ vi: 'Thủy vân', en: 'Watermark', zh: '水印' })} #{forensicCode}
              </span>
            ) : null}
            <LanguageSwitcher variant="compact" />
          </div>
        </div>
      )}

      {/* One-way micro-timer bar */}
      {exam.oneWayMode && (
        <div className="bg-amber-50 border-b border-amber-200 px-3 sm:px-4 py-1.5 flex items-center justify-between gap-2 text-[11px] font-semibold text-amber-900 z-30 shrink-0">
          <span className="truncate">
            {tx({
              vi: 'Chế độ 1 chiều (Không quay lại câu trước)',
              en: 'One-way mode (Cannot return to previous questions)',
              zh: '单向答题模式（不可返回上一题）',
            })}
          </span>
          <div className="flex items-center gap-2 shrink-0">
            <span className="font-mono font-bold text-rose-700 whitespace-nowrap">
              {tx({
                vi: `Chuyển câu sau: ${oneWaySeconds}s`,
                en: `Next in: ${oneWaySeconds}s`,
                zh: `自动切换：${oneWaySeconds}秒`,
              })}
            </span>
            <LanguageSwitcher variant="compact" />
          </div>
        </div>
      )}

      {/* Main Scrollable Question Card(s) */}
      <main ref={mainScrollRef} className="flex-1 overflow-y-auto px-3 sm:px-6 lg:px-8 pt-3.5 pb-6 z-30">
        <div className="w-full space-y-4">
          {visibleEntries.map(({ snap, idx, qObj }) => {
            if (!qObj) return null;
            const ans = attempt.answers[qObj.id];
            const isAnsDone = isAnswerPayloadFilled(ans?.answerPayload);
            const itemFlagged = attempt.flaggedQuestionIds.includes(qObj.id);
            return (
              <div
                key={snap.questionId}
                id={`exam-q-${idx}`}
                className="bg-white rounded-2xl border border-slate-200 shadow-card p-4 sm:p-6"
              >
                <div className="flex items-center justify-between gap-2 mb-3 pb-2.5 border-b border-slate-100">
                  <div className="flex items-center gap-2">
                    <span className="text-xs font-mono font-extrabold text-brand-600 uppercase">
                      {tx({
                        vi: `Câu hỏi số ${idx + 1}`,
                        en: `Question ${idx + 1}`,
                        zh: `第 ${idx + 1} 题`,
                      })}
                    </span>
                    {effectiveViewMode !== 'ONE' && (
                      <button
                        type="button"
                        onClick={() => toggleFlagQuestion(attempt.id, qObj.id)}
                        className={`p-1 rounded-lg border text-[10px] font-bold flex items-center gap-1 ${
                          itemFlagged
                            ? 'bg-amber-50 border-amber-400 text-amber-700'
                            : 'bg-white border-slate-200 text-ink-500 hover:bg-slate-50'
                        }`}
                        title={tx({ vi: 'Đánh dấu xem lại', en: 'Flag for review', zh: '标记待复查' })}
                      >
                        <Flag className="w-3 h-3" />
                      </button>
                    )}
                  </div>
                  <span
                    className={`text-[11px] font-medium shrink-0 ${
                      isAnsDone ? 'text-support-600' : 'text-ink-400'
                    }`}
                  >
                    {isAnsDone
                      ? tx({ vi: '✓ Đã tự lưu câu này', en: '✓ Auto-saved', zh: '✓ 已自动保存' })
                      : tx({ vi: 'Chưa trả lời', en: 'Unanswered', zh: '未作答' })}
                  </span>
                </div>

                <QuestionRenderer
                  question={qObj}
                  snapshot={snap}
                  value={ans?.answerPayload}
                  fontSizePx={fontSizePx}
                  canvasAntiOcr={exam.canvasAntiOcr}
                  watermarkLabel={`${attempt.studentCode} - ${attempt.studentName}`}
                  forensicCode={forensicCode}
                  onChange={(payload, telemetry) =>
                    handleQuestionAnswerChange(qObj, idx, payload, telemetry)
                  }
                />
              </div>
            );
          })}
        </div>
      </main>

      {/* Fixed Bottom Navigation Thumb-Zone */}
      <footer className="min-h-[60px] pt-2 pb-[max(0.5rem,env(safe-area-inset-bottom))] shrink-0 bg-white border-t border-slate-200 px-2.5 sm:px-4 flex items-center justify-between gap-1.5 z-30">
        <div className="flex items-center gap-1 sm:gap-1.5 min-w-0">
          {!exam.oneWayMode && effectiveViewMode !== 'ALL' && (
            <button
              type="button"
              disabled={effectiveViewMode === 'ONE' ? currentIndex === 0 : currentPage === 0}
              onClick={() => {
                if (effectiveViewMode === 'ONE') {
                  updateCurrentIndex(attempt.id, currentIndex - 1);
                } else {
                  updateCurrentIndex(attempt.id, Math.max(0, (currentPage - 1) * pageSize));
                  mainScrollRef.current?.scrollTo({ top: 0, behavior: 'smooth' });
                }
              }}
              aria-label={
                effectiveViewMode === 'ONE'
                  ? tx({ vi: 'Câu trước', en: 'Previous question', zh: '上一题' })
                  : tx({ vi: 'Trang trước', en: 'Previous page', zh: '上一页' })
              }
              className="h-10 px-2 sm:px-3 rounded-xl border border-slate-200 bg-slate-50 text-ink-800 disabled:opacity-40 text-xs font-bold flex items-center gap-1 shrink-0 whitespace-nowrap"
            >
              <ChevronLeft className="w-4 h-4" />
              <span className="hidden min-[360px]:inline">
                {effectiveViewMode === 'ONE'
                  ? tx({ vi: 'Trước', en: 'Prev', zh: '上一题' })
                  : tx({ vi: 'Trang trước', en: 'Prev Page', zh: '上一页' })}
              </span>
            </button>
          )}
          <button
            type="button"
            onClick={() => toggleFlagQuestion(attempt.id, currentQuestion.id)}
            className={`h-10 w-10 rounded-xl border flex items-center justify-center transition shrink-0 ${
              isFlagged
                ? 'bg-amber-100 border-amber-300 text-amber-800'
                : 'bg-white border-slate-200 text-ink-600'
            }`}
            title={tx({ vi: 'Đánh dấu xem lại', en: 'Flag for review', zh: '标记待复查' })}
            aria-label={tx({ vi: 'Đánh dấu xem lại', en: 'Flag for review', zh: '标记待复查' })}
          >
            <Flag className="w-4 h-4" />
          </button>
          <button
            type="button"
            onClick={() => setCalcOpen((o) => !o)}
            className={`h-10 w-10 sm:w-auto sm:px-3 rounded-xl border text-xs font-bold flex items-center justify-center gap-1.5 transition shrink-0 ${
              calcOpen
                ? 'bg-brand-600 text-white border-brand-600'
                : 'bg-white border-slate-200 text-ink-700'
            }`}
            title={tx({ vi: 'Máy tính & Bảng nháp', en: 'Calculator & Scratchpad', zh: '计算器与草稿纸' })}
            aria-label={tx({ vi: 'Máy tính & Bảng nháp', en: 'Calculator & Scratchpad', zh: '计算器与草稿纸' })}
          >
            <Calculator className="w-4 h-4" />
            <span className="hidden sm:inline">
              {tx({ vi: 'Máy tính', en: 'Calculator', zh: '计算器' })}
            </span>
          </button>
          <button
            type="button"
            onClick={() => setGridOpen(true)}
            className="h-10 px-2.5 rounded-xl border border-slate-200 bg-white text-ink-700 text-xs font-bold flex items-center gap-1 shrink-0 whitespace-nowrap"
            title={tx({ vi: 'Danh sách câu hỏi', en: 'Question navigator', zh: '题目列表' })}
          >
            <LayoutGrid className="w-4 h-4" />
            <span>{answeredCount}/{attempt.assignedQuestions.length}</span>
          </button>
        </div>

        {effectiveViewMode === 'ONE' && currentIndex < totalQuestions - 1 ? (
          <div className="flex items-center gap-1.5 shrink-0">
            <button
              type="button"
              onClick={() => setConfirmSubmitOpen(true)}
              className="h-10 px-2.5 sm:px-3 rounded-xl bg-support-600 hover:bg-support-700 text-white text-xs font-bold flex items-center gap-1 shadow-sm shrink-0 whitespace-nowrap"
              title={tx({ vi: 'Nộp bài ngay', en: 'Submit now', zh: '立即交卷' })}
            >
              <Send className="w-3.5 h-3.5" />
              <span>{t('exam.submitExam')}</span>
            </button>
            <button
              type="button"
              onClick={() => updateCurrentIndex(attempt.id, currentIndex + 1)}
              className="h-10 px-3 sm:px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1 shadow-sm shrink-0 whitespace-nowrap"
            >
              <span>{tx({ vi: 'Câu tiếp', en: 'Next', zh: '下一题' })}</span>
              <ChevronRight className="w-4 h-4" />
            </button>
          </div>
        ) : effectiveViewMode === 'TEN' && currentPage < totalPages - 1 ? (
          <div className="flex items-center gap-1.5 shrink-0">
            <button
              type="button"
              onClick={() => setConfirmSubmitOpen(true)}
              className="h-10 px-2.5 sm:px-3 rounded-xl bg-support-600 hover:bg-support-700 text-white text-xs font-bold flex items-center gap-1 shadow-sm shrink-0 whitespace-nowrap"
              title={tx({ vi: 'Nộp bài ngay', en: 'Submit now', zh: '立即交卷' })}
            >
              <Send className="w-3.5 h-3.5" />
              <span>{t('exam.submitExam')}</span>
            </button>
            <button
              type="button"
              onClick={() => {
                updateCurrentIndex(attempt.id, Math.min(totalQuestions - 1, (currentPage + 1) * pageSize));
                mainScrollRef.current?.scrollTo({ top: 0, behavior: 'smooth' });
              }}
              className="h-10 px-3 sm:px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1 shadow-sm shrink-0 whitespace-nowrap"
            >
              <span>{tx({ vi: 'Trang tiếp', en: 'Next Page', zh: '下一页' })}</span>
              <ChevronRight className="w-4 h-4" />
            </button>
          </div>
        ) : (
          <button
            type="button"
            onClick={() => setConfirmSubmitOpen(true)}
            className="h-10 px-3.5 sm:px-4 rounded-xl bg-support-600 hover:bg-support-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm shrink-0 whitespace-nowrap"
          >
            <Send className="w-4 h-4" />
            {t('exam.submitExam')}
          </button>
        )}
      </footer>

      <ExamCalculatorSheet isOpen={calcOpen} onClose={() => setCalcOpen(false)} />

      <PauseWarningModal
        isOpen={isLocked || pausedModal}
        isLocked={isLocked}
        reason={pauseReason}
        leaveCount={attempt.leaveCount}
        maxLeaveCount={maxLeavesAllowed}
        totalAwaySeconds={attempt.totalAwaySeconds}
        lockedWaitSeconds={lockedWait}
        onResumeWarning={() => {
          setPausedModal(false);
        }}
        onSendUnlockNote={(note) => submitUnlockRequestNote(attempt.id, note)}
        onVerifyRescuePin={(pin) => {
          const ok = verifyRescuePin(attempt.id, pin);
          if (ok) setPausedModal(false);
          return ok;
        }}
      />

      {/* Question Navigator Bottom Sheet */}
      {gridOpen && (
        <div className="fixed inset-0 z-[75] bg-ink-900/50 flex items-end sm:items-center justify-center p-0 sm:p-4">
          <div className="w-full max-w-md bg-white rounded-t-2xl sm:rounded-2xl max-h-[82dvh] flex flex-col overflow-hidden">
            <div className="px-5 pt-4 pb-3 flex items-center justify-between border-b border-slate-100 shrink-0">
              <h3 className="text-sm font-bold text-ink-900">
                {tx({
                  vi: `Danh sách câu hỏi (${answeredCount}/${attempt.assignedQuestions.length} đã làm)`,
                  en: `Questions (${answeredCount}/${attempt.assignedQuestions.length} answered)`,
                  zh: `题目列表（已答 ${answeredCount}/${attempt.assignedQuestions.length} 题）`,
                })}
              </h3>
              <button
                type="button"
                onClick={() => setGridOpen(false)}
                className="p-1.5 rounded-lg text-ink-500 hover:bg-slate-100 shrink-0"
              >
                <X className="w-5 h-5" />
              </button>
            </div>
            <div className="p-4 overflow-y-auto max-h-[55dvh]">
              <div className="grid grid-cols-5 gap-2">
                {attempt.assignedQuestions.map((snap, idx) => {
                  const isDone = isAnswerPayloadFilled(
                    attempt.answers[snap.questionId]?.answerPayload,
                  );
                  const flagged = attempt.flaggedQuestionIds.includes(snap.questionId);
                  const isCur = idx === currentIndex;
                  return (
                    <button
                      key={snap.questionId}
                      type="button"
                      disabled={exam.oneWayMode && idx < currentIndex}
                      onClick={() => {
                        updateCurrentIndex(attempt.id, idx);
                        setGridOpen(false);
                        if (effectiveViewMode !== 'ONE') {
                          window.requestAnimationFrame(() => {
                            document
                              .getElementById(`exam-q-${idx}`)
                              ?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                          });
                        }
                      }}
                      className={`h-11 rounded-xl font-mono text-xs font-bold border-2 relative transition disabled:opacity-35 ${
                        isCur
                          ? 'border-brand-600 bg-brand-600 text-white'
                          : isDone
                            ? 'border-support-500 bg-support-50 text-support-700'
                            : 'border-slate-200 bg-white text-ink-700'
                      }`}
                    >
                      {idx + 1}
                      {flagged && (
                        <span className="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-amber-500 border border-white" />
                      )}
                    </button>
                  );
                })}
              </div>
            </div>
            <div className="px-5 pt-3 pb-[max(1rem,env(safe-area-inset-bottom))] border-t border-slate-100 bg-white shrink-0">
              <button
                type="button"
                onClick={() => {
                  setGridOpen(false);
                  setConfirmSubmitOpen(true);
                }}
                className="w-full h-11 rounded-xl bg-support-600 text-white text-xs font-bold flex items-center justify-center gap-2"
              >
                <Send className="w-4 h-4" />{' '}
                {tx({
                  vi: 'Kết thúc & Nộp bài',
                  en: 'Finish & Submit Exam',
                  zh: '结束并交卷',
                })}
              </button>
            </div>
          </div>
        </div>
      )}

      {/* Submit Confirm Modal */}
      {confirmSubmitOpen && (
        <div className="fixed inset-0 z-[80] bg-ink-900/60 flex items-center justify-center p-4">
          <div className="w-full max-w-sm bg-white rounded-2xl p-5 space-y-4 shadow-2xl">
            <h3 className="text-base font-extrabold text-ink-900">
              {tx({
                vi: 'Xác nhận nộp bài thi?',
                en: 'Confirm Exam Submission?',
                zh: '确认提交试卷？',
              })}
            </h3>
            <p className="text-xs text-ink-600 leading-relaxed">
              {tx({
                vi: `Bạn đã trả lời ${answeredCount}/${attempt.assignedQuestions.length} câu hỏi. Sau khi nộp bài, hệ thống sẽ tự chấm và gửi email về ${attempt.studentEmail}.`,
                en: `You have answered ${answeredCount}/${attempt.assignedQuestions.length} questions. After submitting, the system will grade your exam and email the receipt to ${attempt.studentEmail}.`,
                zh: `您已作答 ${answeredCount}/${attempt.assignedQuestions.length} 题。提交后系统将自动评分并发送回执至 ${attempt.studentEmail}。`,
              })}
            </p>
            {(() => {
              const unansweredIndices = attempt.assignedQuestions
                .map((snap, idx) => (!attempt.answers[snap.questionId] ? idx : -1))
                .filter((idx) => idx >= 0);
              const flaggedIndices = attempt.assignedQuestions
                .map((snap, idx) =>
                  attempt.flaggedQuestionIds.includes(snap.questionId) ? idx : -1,
                )
                .filter((idx) => idx >= 0);

              if (unansweredIndices.length === 0 && flaggedIndices.length === 0) {
                return null;
              }
              return (
                <div className="space-y-2 text-[11px]">
                  {unansweredIndices.length > 0 && (
                    <div className="p-2.5 rounded-xl bg-rose-50 border border-rose-200 space-y-1.5">
                      <div className="font-bold text-rose-800">
                        {tx({
                          vi: `Còn ${unansweredIndices.length} câu chưa trả lời:`,
                          en: `${unansweredIndices.length} unanswered question(s):`,
                          zh: `还有 ${unansweredIndices.length} 题未作答：`,
                        })}
                      </div>
                      <div className="flex flex-wrap gap-1.5">
                        {unansweredIndices.map((idx) => (
                          <button
                            key={idx}
                            type="button"
                            disabled={exam.oneWayMode}
                            onClick={() => {
                              updateCurrentIndex(attempt.id, idx);
                              setConfirmSubmitOpen(false);
                            }}
                            className="px-2 py-0.5 rounded-md bg-white border border-rose-300 text-rose-700 font-mono font-bold hover:bg-rose-100 disabled:opacity-60"
                          >
                            {tx({ vi: `Câu ${idx + 1}`, en: `Q${idx + 1}`, zh: `第${idx + 1}题` })}
                          </button>
                        ))}
                      </div>
                    </div>
                  )}
                  {flaggedIndices.length > 0 && (
                    <div className="p-2.5 rounded-xl bg-amber-50 border border-amber-200 space-y-1.5">
                      <div className="font-bold text-amber-900">
                        {tx({
                          vi: `Đang gắn cờ xem lại (${flaggedIndices.length} câu):`,
                          en: `Flagged for review (${flaggedIndices.length}):`,
                          zh: `已标记待复查（${flaggedIndices.length} 题）：`,
                        })}
                      </div>
                      <div className="flex flex-wrap gap-1.5">
                        {flaggedIndices.map((idx) => (
                          <button
                            key={idx}
                            type="button"
                            disabled={exam.oneWayMode}
                            onClick={() => {
                              updateCurrentIndex(attempt.id, idx);
                              setConfirmSubmitOpen(false);
                            }}
                            className="px-2 py-0.5 rounded-md bg-white border border-amber-300 text-amber-800 font-mono font-bold hover:bg-amber-100 disabled:opacity-60"
                          >
                            {tx({ vi: `Câu ${idx + 1}`, en: `Q${idx + 1}`, zh: `第${idx + 1}题` })}
                          </button>
                        ))}
                      </div>
                    </div>
                  )}
                </div>
              );
            })()}
            <div className="grid grid-cols-2 gap-2.5">
              <button
                type="button"
                onClick={() => setConfirmSubmitOpen(false)}
                className="h-11 rounded-xl border border-slate-300 text-xs font-bold text-ink-700"
              >
                {tx({ vi: 'Làm tiếp', en: 'Keep Working', zh: '继续答题' })}
              </button>
              <button
                type="button"
                onClick={handleConfirmSubmit}
                className="h-11 rounded-xl bg-support-600 text-white text-xs font-bold"
              >
                {tx({ vi: 'Chắc chắn nộp', en: 'Submit Exam', zh: '确认交卷' })}
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

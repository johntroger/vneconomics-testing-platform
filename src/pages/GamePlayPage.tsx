import React, { useCallback, useEffect, useRef, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import {
  Award,
  Check,
  CheckCircle2,
  Clock,
  Flame,
  Lightbulb,
  PauseCircle,
  Scissors,
  Send,
  Shield,
  TrendingUp,
  Trophy,
  Volume2,
  VolumeX,
  XCircle,
  Zap,
} from 'lucide-react';
import { ConfettiBurst } from '../components/game/ConfettiBurst';
import { GameAvatarBadge } from '../components/game/GameAvatarBadge';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useTranslation } from '../i18n';
import {
  fetchGamePlayerView,
  pollGameStatus,
  sendGameReaction,
  submitGameAnswer,
  subscribeGameRealtime,
  subscribeLocalGameUpdates,
  useGameFiftyFifty,
} from '../services/gameApi';
import {
  GAME_OPTION_STYLES,
  type GamePlayerView,
  type GameQuestionSnapshot,
  type PowerupType,
} from '../types/game';
import {
  playCorrectSound,
  playFiftyFiftySound,
  playPodiumSound,
  playPowerUpSound,
  playStreakSound,
  playWrongSound,
} from '../utils/gameAudio';

function getQuestionTypeBadge(
  q: GameQuestionSnapshot | null,
  txFn: <T>(variants: { vi: T; en: T; zh?: T }) => T,
): string {
  if (!q) return '';
  if (q.type === 'SINGLE_CHOICE') {
    return txFn({ vi: 'CHỌN 1 ĐÁP ÁN', en: 'SINGLE CHOICE', zh: '单选题' });
  }
  if (q.type === 'MULTI_CHOICE') {
    return txFn({ vi: 'CHỌN NHIỀU ĐÁP ÁN', en: 'MULTIPLE CHOICE', zh: '多选题' });
  }
  if (q.type === 'TRUE_FALSE') {
    return (q.trueFalseItems?.length ?? 0) > 1
      ? txFn({ vi: 'ĐÚNG / SAI (NHIỀU Ý)', en: 'TRUE / FALSE (MULTI)', zh: '判断题（多项）' })
      : txFn({ vi: 'ĐÚNG HAY SAI', en: 'TRUE OR FALSE', zh: '判断题' });
  }
  if (q.type === 'NUMERICAL') {
    return txFn({ vi: 'NHẬP ĐÁP ÁN SỐ', en: 'NUMERICAL', zh: '数值填空' });
  }
  if (q.type === 'FILL_IN_BLANK') {
    return txFn({ vi: 'ĐIỀN TỪ KHÓA', en: 'FILL IN THE BLANK', zh: '关键词填空' });
  }
  if (q.type === 'ESSAY') {
    return txFn({ vi: 'GÕ TỪ KHÓA NHANH', en: 'SHORT KEYWORD', zh: '简答关键词' });
  }
  return q.type;
}

function useSyncedRemainingMs(
  questionEndsAtMs: number,
  isPaused: boolean,
  pausedRemainingMs: number | undefined,
  clockOffsetRef: React.MutableRefObject<number>,
  active: boolean,
): number {
  const [remMs, setRemMs] = useState(() =>
    isPaused
      ? Math.max(0, pausedRemainingMs ?? 0)
      : Math.max(0, questionEndsAtMs - (Date.now() + clockOffsetRef.current)),
  );
  useEffect(() => {
    const compute = () =>
      isPaused
        ? Math.max(0, pausedRemainingMs ?? 0)
        : Math.max(0, questionEndsAtMs - (Date.now() + clockOffsetRef.current));
    setRemMs(compute());
    if (!active || isPaused) return;
    const tick = window.setInterval(() => {
      if (document.hidden) return;
      setRemMs(compute());
    }, 200);
    return () => window.clearInterval(tick);
  }, [questionEndsAtMs, isPaused, pausedRemainingMs, clockOffsetRef, active]);
  return remMs;
}

const PlayerIntroCountdown: React.FC<{
  questionEndsAtMs: number;
  isPaused: boolean;
  pausedRemainingMs?: number;
  clockOffsetRef: React.MutableRefObject<number>;
}> = React.memo(({ questionEndsAtMs, isPaused, pausedRemainingMs, clockOffsetRef }) => {
  const remMs = useSyncedRemainingMs(questionEndsAtMs, isPaused, pausedRemainingMs, clockOffsetRef, true);
  return <div className="text-6xl font-black text-amber-400">{Math.ceil(remMs / 1000)}</div>;
});

const PlayerActiveTimerText: React.FC<{
  questionEndsAtMs: number;
  isPaused: boolean;
  pausedRemainingMs?: number;
  clockOffsetRef: React.MutableRefObject<number>;
}> = React.memo(({ questionEndsAtMs, isPaused, pausedRemainingMs, clockOffsetRef }) => {
  const remMs = useSyncedRemainingMs(questionEndsAtMs, isPaused, pausedRemainingMs, clockOffsetRef, true);
  const remainingSec = Math.ceil(remMs / 1000);
  return (
    <span
      className={`text-base font-black ${
        isPaused ? 'text-amber-300' : remainingSec <= 5 ? 'text-rose-400' : 'text-amber-300'
      }`}
    >
      {isPaused ? `⏸ ${remainingSec}s` : `${remainingSec}s`}
    </span>
  );
});

export const GamePlayPage: React.FC = () => {
  const { sessionId } = useParams<{ sessionId: string }>();
  const { intlLocale, tx } = useTranslation();
  const playerId = sessionId
    ? sessionStorage.getItem(`vne_game_player_${sessionId}`) ??
      localStorage.getItem(`vne_game_player_${sessionId}`)
    : null;

  const [view, setView] = useState<GamePlayerView | null>(null);
  const [error, setError] = useState('');
  const [submitNotice, setSubmitNotice] = useState('');
  const [loading, setLoading] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [submittedLocal, setSubmittedLocal] = useState(false);
  const [multiSelected, setMultiSelected] = useState<string[]>([]);
  const [tfSelected, setTfSelected] = useState<Record<string, boolean>>({});
  const [textAnswer, setTextAnswer] = useState('');
  const [armedPowerup, setArmedPowerup] = useState<PowerupType>('');
  const [hiddenFiftyIds, setHiddenFiftyIds] = useState<string[]>([]);
  const [usingFifty, setUsingFifty] = useState(false);
  const [muted, setMuted] = useState(false);
  const [rxCooldown, setRxCooldown] = useState(false);
  const lastSoundKeyRef = useRef('');

  const clockOffsetRef = useRef(0);
  const lastVersionRef = useRef<number>(-1);
  const lastQIndexRef = useRef<number>(-1);
  const gamePinRef = useRef<string>('');
  const sessionStateRef = useRef<string>('');
  const submittedLocalRef = useRef<boolean>(false);
  gamePinRef.current = view?.session.gamePin ?? '';
  sessionStateRef.current = view?.session.state ?? '';
  submittedLocalRef.current = submittedLocal;

  const loadPlayerView = useCallback(async () => {
    if (!sessionId || !playerId) {
      setError(
        tx({
          vi: 'Phiên chơi không hợp lệ hoặc bạn chưa nhập mã PIN.',
          en: 'Invalid game session or missing PIN.',
          zh: '游戏会话无效或尚未输入 PIN 码。',
        }),
      );
      setLoading(false);
      return;
    }
    const res = await fetchGamePlayerView(sessionId, playerId);
    if (!res.ok || !res.data) {
      setError(
        res.error ??
          tx({
            vi: 'Không thể tải trạng thái phòng chơi.',
            en: 'Unable to load game room state.',
            zh: '无法加载游戏房间状态。',
          }),
      );
      setLoading(false);
      return;
    }
    clockOffsetRef.current = res.data.session.serverNowMs - Date.now();
    lastVersionRef.current = res.data.session.stateVersion;

    if (res.data.session.currentQIndex !== lastQIndexRef.current) {
      lastQIndexRef.current = res.data.session.currentQIndex;
      setSubmittedLocal(false);
      setSubmitNotice('');
      setMultiSelected([]);
      setTfSelected({});
      setTextAnswer('');
      setArmedPowerup('');
      setHiddenFiftyIds([]);
    }
    if (res.data.myAnswer) {
      setSubmittedLocal(true);
    }

    setView(res.data);
    setLoading(false);
  }, [sessionId, playerId, tx]);

  useEffect(() => {
    void loadPlayerView();
  }, [loadPlayerView]);

  // Adaptive polling with ±150ms jitter + BroadcastChannel
  useEffect(() => {
    if (!sessionId || !playerId) return;
    const unsub = subscribeLocalGameUpdates((updatedId) => {
      if (updatedId === sessionId || updatedId === '*') {
        void loadPlayerView();
      }
    });
    const unsubRealtime = subscribeGameRealtime(sessionId, () => {
      void loadPlayerView();
    });

    let timer: number;
    let cancelled = false;

    const scheduleNext = () => {
      if (cancelled) return;
      const state = sessionStateRef.current;
      const baseMs =
        state === 'QUESTION_ACTIVE' ? (submittedLocalRef.current ? 1200 : 1600) : 900;
      const jitter = Math.floor(Math.random() * 300) - 150;
      timer = window.setTimeout(async () => {
        if (!document.hidden && gamePinRef.current) {
          const poll = await pollGameStatus(gamePinRef.current);
          if (poll) {
            clockOffsetRef.current = poll.now - Date.now();
            if (poll.v !== lastVersionRef.current) {
              await loadPlayerView();
            }
          }
        }
        scheduleNext();
      }, Math.max(500, baseMs + jitter));
    };

    scheduleNext();
    return () => {
      cancelled = true;
      unsub();
      unsubRealtime();
      window.clearTimeout(timer);
    };
  }, [sessionId, playerId, loadPlayerView]);

  useEffect(() => {
    if (!view || muted) return;
    const key = `${view.session.state}:${view.session.currentQIndex}`;
    if (key === lastSoundKeyRef.current) return;
    if (view.session.state === 'QUESTION_RESULT') {
      lastSoundKeyRef.current = key;
      if (view.myAnswer?.isCorrect) {
        if (view.player.streak >= 2) playStreakSound();
        else playCorrectSound();
      } else {
        playWrongSound();
      }
    } else if (view.session.state === 'ENDED') {
      lastSoundKeyRef.current = key;
      if (view.player.rank <= 3) playPodiumSound();
    }
  }, [view, muted]);

  const handleReaction = async (emoji: string) => {
    if (!view || rxCooldown) return;
    setRxCooldown(true);
    window.setTimeout(() => setRxCooldown(false), 450);
    await sendGameReaction(view.session.gamePin, emoji);
  };

  const handleActivateFiftyFifty = async () => {
    if (!sessionId || !playerId || !view || usingFifty || hiddenFiftyIds.length > 0) return;
    setUsingFifty(true);
    const res = await useGameFiftyFifty({
      sessionId,
      playerId,
      questionIndex: view.session.currentQIndex,
    });
    setUsingFifty(false);
    if (res.ok && res.hiddenOptionIds) {
      setHiddenFiftyIds(res.hiddenOptionIds);
      if (!muted) playFiftyFiftySound();
      void loadPlayerView();
    } else if (res.error) {
      setSubmitNotice(res.error);
      window.setTimeout(() => setSubmitNotice(''), 2500);
    }
  };

  const handleSubmit = async (payload: string | string[] | Record<string, boolean>) => {
    if (!sessionId || !playerId || !view || submitting || submittedLocal) return;
    if (view.session.isPaused) {
      setSubmitNotice(
        tx({
          vi: 'Trò chơi đang tạm dừng, hãy chờ giảng viên bấm Tiếp tục!',
          en: 'Game is paused — wait for your instructor to resume!',
          zh: '游戏已暂停，请等待教师继续！',
        }),
      );
      window.setTimeout(() => setSubmitNotice(''), 2500);
      return;
    }
    setSubmitting(true);
    setSubmittedLocal(true);
    setSubmitNotice('');
    const res = await submitGameAnswer({
      sessionId,
      playerId,
      questionIndex: view.session.currentQIndex,
      answerPayload: payload,
      usePowerup: armedPowerup,
    });
    setSubmitting(false);
    if (!res.ok) {
      setSubmittedLocal(false);
      setSubmitNotice(
        res.error ??
          tx({
            vi: 'Không gửi được đáp án, đang đồng bộ lại...',
            en: 'Could not submit answer, resyncing...',
            zh: '提交失败，正在重新同步...',
          }),
      );
      window.setTimeout(() => setSubmitNotice(''), 3000);
      void loadPlayerView();
    } else {
      void loadPlayerView();
    }
  };

  if (loading) {
    return (
      <div className="min-h-[100dvh] bg-slate-950 text-white flex items-center justify-center font-bold">
        {tx({
          vi: 'Đang kết nối phòng chơi...',
          en: 'Connecting to game room...',
          zh: '正在连接游戏房间...',
        })}
      </div>
    );
  }

  if (error || !view) {
    return (
      <div className="min-h-[100dvh] bg-slate-950 text-white flex flex-col items-center justify-center p-6 text-center gap-4">
        <XCircle className="w-12 h-12 text-rose-400" />
        <p className="font-bold text-lg">
          {error ||
            tx({
              vi: 'Không tìm thấy phòng chơi.',
              en: 'Game room not found.',
              zh: '未找到游戏房间。',
            })}
        </p>
        <Link
          to="/play"
          className="px-5 py-3 rounded-2xl bg-indigo-600 font-bold text-sm"
        >
          {tx({
            vi: 'Nhập lại mã PIN',
            en: 'Re-enter PIN',
            zh: '重新输入 PIN 码',
          })}
        </Link>
      </div>
    );
  }

  const { session, player, question, myAnswer } = view;
  const rankDelta = player.prevRank > 0 && player.rank > 0 ? player.prevRank - player.rank : 0;
  const canUseFiftyFifty =
    !submittedLocal &&
    !player.fiftyFiftyUsed &&
    hiddenFiftyIds.length === 0 &&
    question?.type === 'SINGLE_CHOICE' &&
    (question.options?.length ?? 0) >= 3;

  return (
    <div className="min-h-[100dvh] bg-slate-950 text-white flex flex-col select-none">
      <ConfettiBurst active={session.state === 'ENDED' && player.rank <= 3} />
      {/* Compact Header */}
      <header className="px-4 py-3 bg-slate-900 border-b border-slate-800 flex items-center justify-between gap-2 shrink-0">
        <div className="flex items-center gap-2.5 min-w-0">
          <GameAvatarBadge avatarId={player.avatarId} streak={player.streak} size="sm" />
          <div className="min-w-0">
            <div className="text-[11px] font-bold text-indigo-400 uppercase tracking-wider">
              PIN {session.gamePin} •{' '}
              {tx({
                vi: `Câu ${session.currentQIndex + 1}/${session.totalQuestions}`,
                en: `Q${session.currentQIndex + 1}/${session.totalQuestions}`,
                zh: `第 ${session.currentQIndex + 1}/${session.totalQuestions} 题`,
              })}
            </div>
            <div className="font-black text-base truncate flex items-center gap-2">
              <span>{player.nickname}</span>
              {player.teamName && (
                <span className="px-2 py-0.5 rounded-lg bg-violet-500/25 text-violet-200 text-xs font-bold">
                  {player.teamName}
                </span>
              )}
            </div>
          </div>
        </div>
        <div className="flex items-center gap-1.5 sm:gap-2 shrink-0">
          <div className="hidden sm:block">
            <LanguageSwitcher variant="dark" />
          </div>
          <button
            type="button"
            onClick={() => setMuted((m) => !m)}
            className="p-1.5 rounded-xl bg-slate-800 text-slate-300"
            title={
              muted
                ? tx({ vi: 'Bật âm', en: 'Unmute', zh: '取消静音' })
                : tx({ vi: 'Tắt âm', en: 'Mute', zh: '静音' })
            }
          >
            {muted ? <VolumeX className="w-4 h-4" /> : <Volume2 className="w-4 h-4" />}
          </button>
          {player.streak >= 2 && (
            <span className="px-2.5 py-1 rounded-xl bg-amber-500/20 text-amber-300 text-xs font-black flex items-center gap-1">
              <Flame className="w-3.5 h-3.5" /> {player.streak}
            </span>
          )}
          <span className="px-3 py-1 rounded-xl bg-emerald-500/20 text-emerald-300 font-black text-sm">
            {player.score.toLocaleString(intlLocale)} {tx({ vi: 'đ', en: 'pts', zh: '分' })}
          </span>
        </div>
      </header>

      {/* Main Content */}
      <main className="flex-1 flex flex-col p-4 max-w-xl w-full mx-auto">
        {session.state === 'LOBBY' && (
          <div className="flex-1 flex flex-col items-center justify-center text-center gap-4">
            <div className="sm:hidden">
              <LanguageSwitcher variant="dark" />
            </div>
            <div className="w-20 h-20 rounded-3xl bg-indigo-600/30 border border-indigo-400/40 flex items-center justify-center animate-pulse">
              <Clock className="w-10 h-10 text-indigo-300" />
            </div>
            <h2 className="text-2xl font-black">
              {tx({
                vi: 'Bạn đã vào phòng!',
                en: "You're in!",
                zh: '您已进入游戏室！',
              })}
            </h2>
            <p className="text-slate-300 text-sm">
              {tx({
                vi: 'Hãy nhìn lên màn hình của giảng viên và chờ trò chơi bắt đầu.',
                en: 'Look at the instructor’s screen and wait for the game to start.',
                zh: '请注视教师大屏幕，等待竞赛开始。',
              })}
            </p>
            <div className="px-5 py-2.5 rounded-2xl bg-slate-900 border border-slate-800 font-bold text-indigo-300 flex items-center gap-2.5">
              <GameAvatarBadge avatarId={player.avatarId} size="sm" />
              <span>
                {player.nickname} {player.studentCode ? `(${player.studentCode})` : ''}
              </span>
            </div>
            <div className="pt-2 space-y-2">
              <div className="text-[11px] uppercase tracking-wider text-slate-400 font-bold">
                {tx({
                  vi: 'Thả cảm xúc lên màn hình chiếu',
                  en: 'Send reactions to the big screen',
                  zh: '向大屏幕发送互动表情',
                })}
              </div>
              <div className="flex items-center justify-center gap-2.5">
                {['👏', '🔥', '🚀', '❤️', '😂'].map((em) => (
                  <button
                    key={em}
                    type="button"
                    onClick={() => void handleReaction(em)}
                    className="w-12 h-12 rounded-2xl bg-slate-800 hover:bg-slate-700 active:scale-90 text-2xl flex items-center justify-center transition touch-manipulation shadow"
                  >
                    {em}
                  </button>
                ))}
              </div>
            </div>
          </div>
        )}

        {session.state === 'QUESTION_INTRO' && (
          <div className="flex-1 flex flex-col items-center justify-center text-center gap-5">
            <span className="px-4 py-1.5 rounded-full bg-indigo-500/25 border border-indigo-400/40 text-indigo-200 font-black text-sm tracking-wider">
              {getQuestionTypeBadge(question, tx)}
            </span>
            {question?.isDoublePoints && (
              <span className="px-4 py-1.5 rounded-full bg-amber-400 text-slate-950 font-black text-sm">
                {tx({ vi: '★ x2 ĐIỂM', en: '★ DOUBLE POINTS', zh: '★ 双倍积分' })}
              </span>
            )}
            <PlayerIntroCountdown
              questionEndsAtMs={session.questionEndsAtMs}
              isPaused={Boolean(session.isPaused)}
              pausedRemainingMs={session.pausedRemainingMs}
              clockOffsetRef={clockOffsetRef}
            />
            <p className="text-slate-400 text-sm">
              {tx({
                vi: 'Chuẩn bị chọn đáp án...',
                en: 'Get ready to answer...',
                zh: '准备作答...',
              })}
            </p>
          </div>
        )}

        {session.state === 'QUESTION_ACTIVE' && question && (
          <div className="flex-1 flex flex-col gap-3">
            {/* Timer Strip */}
            <div className="flex items-center justify-between text-xs font-bold text-slate-300 px-1">
              <span className="flex items-center gap-1.5">
                <span>{getQuestionTypeBadge(question, tx)}</span>
                {question.isDoublePoints && (
                  <span className="px-1.5 py-0.5 rounded bg-amber-400 text-slate-950 text-[10px] font-black">
                    x2
                  </span>
                )}
              </span>
              <PlayerActiveTimerText
                questionEndsAtMs={session.questionEndsAtMs}
                isPaused={Boolean(session.isPaused)}
                pausedRemainingMs={session.pausedRemainingMs}
                clockOffsetRef={clockOffsetRef}
              />
            </div>

            {session.isPaused && (
              <div className="px-3.5 py-2.5 rounded-2xl bg-amber-500/20 border border-amber-400/40 text-amber-200 text-xs font-bold flex items-center justify-center gap-2">
                <PauseCircle className="w-4 h-4 shrink-0" />
                <span>
                  {tx({
                    vi: 'Giảng viên đang tạm dừng đồng hồ — hãy đọc kỹ câu hỏi!',
                    en: 'Instructor paused the timer — read carefully!',
                    zh: '教师已暂停倒计时 — 请仔细审题！',
                  })}
                </span>
              </div>
            )}

            {submitNotice && (
              <div className="px-3 py-2 rounded-xl bg-rose-500/20 border border-rose-400/40 text-rose-200 text-xs font-bold text-center">
                {submitNotice}
              </div>
            )}

            {/* Lifelines & Power-ups Strip */}
            {!submittedLocal && (player.powerupType || canUseFiftyFifty) && (
              <div className="flex flex-wrap gap-2">
                {canUseFiftyFifty && (
                  <button
                    type="button"
                    disabled={usingFifty}
                    onClick={() => void handleActivateFiftyFifty()}
                    className="flex-1 py-2.5 px-3 rounded-2xl font-black text-xs flex items-center justify-center gap-1.5 border bg-fuchsia-500/20 border-fuchsia-400/40 text-fuchsia-200 hover:bg-fuchsia-500/30 active:scale-95 transition touch-manipulation"
                  >
                    <Scissors className="w-4 h-4" />
                    {usingFifty
                      ? tx({ vi: 'Đang lọc...', en: 'Filtering...', zh: '正在筛选...' })
                      : tx({
                          vi: 'Trợ giúp 50:50 (1 lần)',
                          en: '50:50 Lifeline (1x)',
                          zh: '50:50 排除一半（1 次）',
                        })}
                  </button>
                )}

                {player.powerupType && (
                  <button
                    type="button"
                    onClick={() => {
                      const next = armedPowerup ? '' : (player.powerupType ?? '');
                      setArmedPowerup(next);
                      if (next && !muted) playPowerUpSound();
                    }}
                    className={`flex-1 py-2.5 px-3 rounded-2xl font-black text-xs flex items-center justify-center gap-1.5 border transition touch-manipulation ${
                      armedPowerup
                        ? 'bg-gradient-to-r from-amber-400 to-orange-500 text-slate-950 border-white shadow-lg shadow-amber-500/30'
                        : 'bg-indigo-500/20 border-indigo-400/40 text-indigo-200 hover:bg-indigo-500/30'
                    }`}
                  >
                    {player.powerupType === 'DOUBLE_PTS' ? (
                      <>
                        <Zap className="w-4 h-4" />
                        {armedPowerup
                          ? tx({ vi: 'ĐÃ BẬT: x2 ĐIỂM!', en: 'ACTIVE: 2X POINTS!', zh: '已激活：双倍积分！' })
                          : tx({ vi: 'Power-up: ⚡ x2 Điểm', en: 'Power-up: ⚡ 2x Points', zh: '道具：⚡ 双倍积分' })}
                      </>
                    ) : (
                      <>
                        <Shield className="w-4 h-4" />
                        {armedPowerup
                          ? tx({ vi: 'ĐÃ BẬT: 🛡️ KHIÊN STREAK!', en: 'ACTIVE: 🛡️ STREAK SHIELD!', zh: '已激活：🛡️ 连胜护盾！' })
                          : tx({ vi: 'Power-up: 🛡️ Giữ Streak', en: 'Power-up: 🛡️ Streak Shield', zh: '道具：🛡️ 连胜护盾' })}
                      </>
                    )}
                  </button>
                )}
              </div>
            )}

            {submittedLocal ? (
              <div className="flex-1 flex flex-col items-center justify-center text-center gap-4 bg-slate-900/70 border border-slate-800 rounded-3xl p-6">
                <CheckCircle2 className="w-16 h-16 text-emerald-400 animate-bounce" />
                <h3 className="text-2xl font-black">
                  {tx({
                    vi: 'Đã ghi nhận đáp án!',
                    en: 'Answer recorded!',
                    zh: '已记录您的回答！',
                  })}
                </h3>
                <p className="text-slate-400 text-sm">
                  {tx({
                    vi: 'Đang chờ các bạn khác hoàn thành hoặc hết giờ...',
                    en: 'Waiting for other players or timer to finish...',
                    zh: '正在等待其他同学或倒计时结束...',
                  })}
                </p>
              </div>
            ) : (
              <>
                {question.content && (
                  <div className="bg-white text-slate-900 rounded-2xl p-4 font-bold text-base leading-snug shadow-lg space-y-2.5">
                    <div className="whitespace-pre-line">{question.content}</div>
                    {question.imageUrl && (
                      <img
                        src={question.imageUrl}
                        alt={tx({ vi: 'Minh họa câu hỏi', en: 'Question image', zh: '题目配图' })}
                        className="max-h-40 mx-auto rounded-xl object-contain"
                      />
                    )}
                  </div>
                )}

                {/* SINGLE_CHOICE */}
                {question.type === 'SINGLE_CHOICE' && question.options && (
                  <div
                    className={`flex-1 grid gap-3 ${
                      question.options.length <= 2 ? 'grid-cols-1' : 'grid-cols-2'
                    }`}
                  >
                    {question.options.map((opt, idx) => {
                      const style = GAME_OPTION_STYLES[idx % GAME_OPTION_STYLES.length];
                      const eliminated = hiddenFiftyIds.includes(opt.id);
                      return (
                        <button
                          key={opt.id}
                          type="button"
                          disabled={eliminated || Boolean(session.isPaused)}
                          onClick={() => void handleSubmit(opt.id)}
                          className={`${style.bg} ${
                            eliminated ? 'opacity-20 grayscale pointer-events-none' : style.hover
                          } touch-manipulation rounded-2xl p-4 flex flex-col items-center justify-center gap-2 shadow-xl transition active:scale-95 min-h-[110px] disabled:cursor-not-allowed`}
                        >
                          <div className="flex items-center gap-2 text-3xl font-black">
                            <span>{style.shape}</span>
                            <span className="text-xl opacity-90">{style.letter}</span>
                          </div>
                          {session.showQuestionOnPlayer && opt.text && (
                            <span className="text-sm font-bold text-center leading-tight line-clamp-3">
                              {eliminated
                                ? tx({ vi: 'Đã loại (50:50)', en: 'Eliminated (50:50)', zh: '已排除 (50:50)' })
                                : opt.text}
                            </span>
                          )}
                        </button>
                      );
                    })}
                  </div>
                )}

                {/* MULTI_CHOICE */}
                {question.type === 'MULTI_CHOICE' && question.options && (
                  <div className="flex-1 flex flex-col gap-3">
                    <div className="grid grid-cols-2 gap-3 flex-1">
                      {question.options.map((opt, idx) => {
                        const style = GAME_OPTION_STYLES[idx % GAME_OPTION_STYLES.length];
                        const active = multiSelected.includes(opt.id);
                        return (
                          <button
                            key={opt.id}
                            type="button"
                            disabled={Boolean(session.isPaused)}
                            onClick={() =>
                              setMultiSelected((prev) =>
                                prev.includes(opt.id)
                                  ? prev.filter((x) => x !== opt.id)
                                  : [...prev, opt.id],
                              )
                            }
                            className={`${style.bg} touch-manipulation rounded-2xl p-4 flex flex-col items-center justify-center gap-2 relative transition ${
                              active ? 'ring-4 ring-white scale-[0.98]' : 'opacity-75'
                            }`}
                          >
                            {active && (
                              <span className="absolute top-2 right-2 w-6 h-6 rounded-full bg-white text-slate-900 flex items-center justify-center">
                                <Check className="w-4 h-4 stroke-[3]" />
                              </span>
                            )}
                            <div className="flex items-center gap-2 text-2xl font-black">
                              <span>{style.shape}</span>
                              <span>{style.letter}</span>
                            </div>
                            {session.showQuestionOnPlayer && opt.text && (
                              <span className="text-xs font-bold text-center leading-tight">
                                {opt.text}
                              </span>
                            )}
                          </button>
                        );
                      })}
                    </div>
                    <button
                      type="button"
                      disabled={multiSelected.length === 0 || Boolean(session.isPaused)}
                      onClick={() => void handleSubmit(multiSelected)}
                      className="w-full py-4 rounded-2xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-lg flex items-center justify-center gap-2 disabled:opacity-40 touch-manipulation"
                    >
                      <Send className="w-5 h-5" />{' '}
                      {tx({
                        vi: `Gửi đáp án (${multiSelected.length})`,
                        en: `Submit Answer (${multiSelected.length})`,
                        zh: `提交答案 (${multiSelected.length})`,
                      })}
                    </button>
                  </div>
                )}

                {/* TRUE_FALSE */}
                {question.type === 'TRUE_FALSE' && question.trueFalseItems && (
                  <>
                    {question.trueFalseItems.length === 1 ? (
                      <div className="flex-1 grid grid-cols-2 gap-3">
                        <button
                          type="button"
                          disabled={Boolean(session.isPaused)}
                          onClick={() =>
                            void handleSubmit({
                              [question.trueFalseItems![0].id]: true,
                            })
                          }
                          className="bg-blue-600 hover:bg-blue-500 touch-manipulation rounded-3xl flex flex-col items-center justify-center gap-2 text-3xl font-black shadow-xl active:scale-95 disabled:opacity-50"
                        >
                          <span>◆</span>
                          <span>{tx({ vi: 'ĐÚNG', en: 'TRUE', zh: '正确' })}</span>
                        </button>
                        <button
                          type="button"
                          disabled={Boolean(session.isPaused)}
                          onClick={() =>
                            void handleSubmit({
                              [question.trueFalseItems![0].id]: false,
                            })
                          }
                          className="bg-rose-600 hover:bg-rose-500 touch-manipulation rounded-3xl flex flex-col items-center justify-center gap-2 text-3xl font-black shadow-xl active:scale-95 disabled:opacity-50"
                        >
                          <span>▲</span>
                          <span>{tx({ vi: 'SAI', en: 'FALSE', zh: '错误' })}</span>
                        </button>
                      </div>
                    ) : (
                      <div className="flex-1 flex flex-col gap-3">
                        <div className="space-y-2.5 flex-1 overflow-y-auto">
                          {question.trueFalseItems.map((it, idx) => {
                            const val = tfSelected[it.id];
                            return (
                              <div
                                key={it.id}
                                className="bg-slate-900 border border-slate-800 rounded-2xl p-3 flex items-center justify-between gap-3"
                              >
                                <div className="text-sm font-semibold flex-1">
                                  <span className="text-indigo-400 font-black mr-1.5">
                                    {String.fromCharCode(97 + idx)})
                                  </span>
                                  {it.statement}
                                </div>
                                <div className="flex gap-1.5 shrink-0">
                                  <button
                                    type="button"
                                    onClick={() =>
                                      setTfSelected((p) => ({ ...p, [it.id]: true }))
                                    }
                                    className={`px-3 py-2 rounded-xl font-black text-xs touch-manipulation ${
                                      val === true
                                        ? 'bg-blue-600 text-white ring-2 ring-white'
                                        : 'bg-slate-800 text-slate-400'
                                    }`}
                                  >
                                    {tx({ vi: 'Đúng', en: 'True', zh: '对' })}
                                  </button>
                                  <button
                                    type="button"
                                    onClick={() =>
                                      setTfSelected((p) => ({ ...p, [it.id]: false }))
                                    }
                                    className={`px-3 py-2 rounded-xl font-black text-xs touch-manipulation ${
                                      val === false
                                        ? 'bg-rose-600 text-white ring-2 ring-white'
                                        : 'bg-slate-800 text-slate-400'
                                    }`}
                                  >
                                    {tx({ vi: 'Sai', en: 'False', zh: '错' })}
                                  </button>
                                </div>
                              </div>
                            );
                          })}
                        </div>
                        <button
                          type="button"
                          disabled={
                            Object.keys(tfSelected).length < question.trueFalseItems.length ||
                            Boolean(session.isPaused)
                          }
                          onClick={() => void handleSubmit(tfSelected)}
                          className="w-full py-4 rounded-2xl bg-emerald-500 text-slate-950 font-black text-lg flex items-center justify-center gap-2 disabled:opacity-40 touch-manipulation"
                        >
                          <Send className="w-5 h-5" />{' '}
                          {tx({ vi: 'Gửi đáp án', en: 'Submit Answer', zh: '提交答案' })}
                        </button>
                      </div>
                    )}
                  </>
                )}

                {/* NUMERICAL */}
                {question.type === 'NUMERICAL' && (
                  <form
                    onSubmit={(e) => {
                      e.preventDefault();
                      if (textAnswer.trim()) void handleSubmit(textAnswer.trim());
                    }}
                    className="space-y-3 pt-2"
                  >
                    <div className="bg-slate-900 border border-slate-700 rounded-2xl p-4 space-y-2">
                      <label className="block text-xs font-bold uppercase tracking-wider text-indigo-300">
                        {tx({
                          vi: 'Nhập kết quả số',
                          en: 'Enter numerical answer',
                          zh: '输入数值结果',
                        })}{' '}
                        {question.numericalUnit
                          ? `(${tx({ vi: 'Đơn vị:', en: 'Unit:', zh: '单位：' })} ${question.numericalUnit})`
                          : ''}
                      </label>
                      <div className="flex items-center gap-2">
                        <input
                          type="text"
                          inputMode="decimal"
                          value={textAnswer}
                          onChange={(e) => setTextAnswer(e.target.value)}
                          placeholder={tx({ vi: 'VD: 12.5', en: 'e.g. 12.5', zh: '例如：12.5' })}
                          autoFocus
                          className="flex-1 min-w-0 px-4 py-3.5 rounded-xl bg-white text-slate-900 text-xl font-black focus:outline-none focus:ring-4 focus:ring-amber-400/50"
                        />
                        {question.numericalUnit && (
                          <span className="px-3 py-3 rounded-xl bg-slate-800 text-amber-300 font-bold text-sm shrink-0">
                            {question.numericalUnit}
                          </span>
                        )}
                      </div>
                    </div>
                    <button
                      type="submit"
                      disabled={!textAnswer.trim() || Boolean(session.isPaused)}
                      className="w-full py-3.5 rounded-2xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-lg flex items-center justify-center gap-2 disabled:opacity-40 touch-manipulation"
                    >
                      <Send className="w-5 h-5" />{' '}
                      {tx({ vi: 'Gửi đáp án', en: 'Submit Answer', zh: '提交答案' })}
                    </button>
                  </form>
                )}

                {/* FILL_IN_BLANK */}
                {question.type === 'FILL_IN_BLANK' && (
                  <form
                    onSubmit={(e) => {
                      e.preventDefault();
                      if (textAnswer.trim()) void handleSubmit(textAnswer.trim());
                    }}
                    className="space-y-3 pt-2"
                  >
                    <div className="bg-slate-900 border border-slate-700 rounded-2xl p-4 space-y-2">
                      <label className="block text-xs font-bold uppercase tracking-wider text-indigo-300">
                        {tx({
                          vi: 'Nhập từ khóa điền vào chỗ trống',
                          en: 'Enter keyword to fill the blank',
                          zh: '输入填空关键词',
                        })}
                      </label>
                      <input
                        type="text"
                        maxLength={200}
                        value={textAnswer}
                        onChange={(e) => setTextAnswer(e.target.value)}
                        placeholder={tx({
                          vi: 'Nhập từ hoặc cụm từ đáp án...',
                          en: 'Type word or phrase...',
                          zh: '输入单词或短语...',
                        })}
                        autoFocus
                        className="w-full px-4 py-3.5 rounded-xl bg-white text-slate-900 text-lg font-extrabold focus:outline-none focus:ring-4 focus:ring-amber-400/50"
                      />
                    </div>
                    <button
                      type="submit"
                      disabled={!textAnswer.trim() || Boolean(session.isPaused)}
                      className="w-full py-3.5 rounded-2xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-lg flex items-center justify-center gap-2 disabled:opacity-40 touch-manipulation"
                    >
                      <Send className="w-5 h-5" />{' '}
                      {tx({ vi: 'Gửi đáp án', en: 'Submit Answer', zh: '提交答案' })}
                    </button>
                  </form>
                )}

                {/* ESSAY (Type Answer / Keyword Rubric) */}
                {question.type === 'ESSAY' && (
                  <form
                    onSubmit={(e) => {
                      e.preventDefault();
                      if (textAnswer.trim()) void handleSubmit(textAnswer.trim());
                    }}
                    className="space-y-3 pt-2"
                  >
                    <div className="bg-slate-900 border border-slate-700 rounded-2xl p-4 space-y-2">
                      <label className="block text-xs font-bold uppercase tracking-wider text-indigo-300">
                        {tx({
                          vi: 'Gõ câu trả lời ngắn / từ khóa chính',
                          en: 'Type short answer / key terms',
                          zh: '输入简短回答 / 核心关键词',
                        })}
                      </label>
                      <textarea
                        rows={3}
                        maxLength={450}
                        value={textAnswer}
                        onChange={(e) => setTextAnswer(e.target.value)}
                        placeholder={tx({
                          vi: 'Nhập câu trả lời ngắn gọn...',
                          en: 'Enter concise answer...',
                          zh: '输入简明回答...',
                        })}
                        autoFocus
                        className="w-full px-3.5 py-3 rounded-xl bg-white text-slate-900 font-semibold text-base focus:outline-none focus:ring-4 focus:ring-amber-400/50"
                      />
                    </div>
                    <button
                      type="submit"
                      disabled={!textAnswer.trim() || Boolean(session.isPaused)}
                      className="w-full py-3.5 rounded-2xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-lg flex items-center justify-center gap-2 disabled:opacity-40 touch-manipulation"
                    >
                      <Send className="w-5 h-5" />{' '}
                      {tx({ vi: 'Gửi đáp án', en: 'Submit Answer', zh: '提交答案' })}
                    </button>
                  </form>
                )}
              </>
            )}
          </div>
        )}

        {(session.state === 'QUESTION_RESULT' || session.state === 'LEADERBOARD') && (
          <div className="flex-1 flex flex-col items-center justify-center text-center gap-4">
            {myAnswer ? (
              myAnswer.isCorrect ? (
                <div className="w-full rounded-3xl bg-emerald-600/25 border border-emerald-400/50 p-6 space-y-2">
                  <CheckCircle2 className="w-16 h-16 text-emerald-400 mx-auto" />
                  <h2 className="text-3xl font-black text-emerald-300">
                    {tx({ vi: 'Chính xác!', en: 'Correct!', zh: '回答正确！' })}
                  </h2>
                  <div className="text-2xl font-black">
                    +{myAnswer.pointsEarned.toLocaleString(intlLocale)}{' '}
                    {tx({ vi: 'điểm', en: 'pts', zh: '分' })}
                  </div>
                </div>
              ) : myAnswer.earnedRatio > 0 ? (
                <div className="w-full rounded-3xl bg-amber-500/20 border border-amber-400/40 p-6 space-y-2">
                  <CheckCircle2 className="w-14 h-14 text-amber-300 mx-auto" />
                  <h2 className="text-2xl font-black text-amber-200">
                    {tx({
                      vi: `Đúng ${Math.round(myAnswer.earnedRatio * 100)}%`,
                      en: `${Math.round(myAnswer.earnedRatio * 100)}% Partial Credit`,
                      zh: `部分正确 ${Math.round(myAnswer.earnedRatio * 100)}%`,
                    })}
                  </h2>
                  <div className="text-2xl font-black">
                    +{myAnswer.pointsEarned.toLocaleString(intlLocale)}{' '}
                    {tx({ vi: 'điểm', en: 'pts', zh: '分' })}
                  </div>
                </div>
              ) : (
                <div className="w-full rounded-3xl bg-rose-600/25 border border-rose-400/40 p-6 space-y-2">
                  <XCircle className="w-16 h-16 text-rose-400 mx-auto" />
                  <h2 className="text-3xl font-black text-rose-300">
                    {tx({ vi: 'Chưa chính xác', en: 'Incorrect', zh: '回答有误' })}
                  </h2>
                  <div className="text-sm text-rose-200">
                    {tx({
                      vi: 'Cố gắng ở câu tiếp theo nhé!',
                      en: 'Keep going on the next question!',
                      zh: '下一题继续加油！',
                    })}
                  </div>
                </div>
              )
            ) : (
              <div className="w-full rounded-3xl bg-slate-900 border border-slate-800 p-6 space-y-2">
                <Clock className="w-14 h-14 text-slate-400 mx-auto" />
                <h2 className="text-2xl font-black text-slate-300">
                  {tx({ vi: 'Hết giờ!', en: "Time's up!", zh: '时间到！' })}
                </h2>
                <div className="text-sm text-slate-400">
                  {tx({
                    vi: 'Bạn chưa kịp gửi đáp án ở lượt này.',
                    en: "You didn't submit an answer in time.",
                    zh: '本轮未能及时提交答案。',
                  })}
                </div>
              </div>
            )}

            {question?.explanation && (
              <div className="w-full rounded-2xl bg-indigo-500/15 border border-indigo-400/30 p-4 text-left flex items-start gap-2.5">
                <Lightbulb className="w-4 h-4 text-amber-300 shrink-0 mt-0.5" />
                <div className="text-xs text-indigo-100 leading-relaxed">
                  <span className="font-black text-amber-300 mr-1">
                    {tx({ vi: 'Giải thích:', en: 'Explanation:', zh: '解析：' })}
                  </span>
                  {question.explanation}
                </div>
              </div>
            )}

            <div className="w-full bg-slate-900 border border-slate-800 rounded-2xl p-4 space-y-2">
              <div className="flex items-center justify-between">
                <span className="text-slate-400 text-sm font-bold">
                  {tx({
                    vi: 'Thứ hạng hiện tại',
                    en: 'Current Rank',
                    zh: '当前排名',
                  })}
                </span>
                <span className="text-2xl font-black text-amber-300">
                  #{player.rank} / {player.totalPlayers}
                </span>
              </div>
              {rankDelta > 0 && (
                <div className="text-xs font-bold text-emerald-400 flex items-center justify-center gap-1">
                  <TrendingUp className="w-4 h-4" />{' '}
                  {tx({
                    vi: `Bạn vừa tăng ${rankDelta} bậc!`,
                    en: `Up ${rankDelta} place(s)!`,
                    zh: `排名上升了 ${rankDelta} 位！`,
                  })}
                </div>
              )}
              {player.rank > 1 && player.gapToAbove > 0 && (
                <div className="text-xs text-indigo-300 font-medium">
                  {tx({
                    vi: `Chỉ còn cách hạng #${player.rank - 1} đúng ${player.gapToAbove.toLocaleString(intlLocale)} điểm`,
                    en: `Only ${player.gapToAbove.toLocaleString(intlLocale)} pts behind #${player.rank - 1}`,
                    zh: `距离第 #${player.rank - 1} 名仅差 ${player.gapToAbove.toLocaleString(intlLocale)} 分`,
                  })}
                </div>
              )}
            </div>
          </div>
        )}

        {session.state === 'ENDED' && (
          <div className="flex-1 flex flex-col items-center justify-center text-center gap-5">
            {player.rank <= 3 ? (
              <Trophy className="w-20 h-20 text-amber-400" />
            ) : (
              <Award className="w-20 h-20 text-indigo-400" />
            )}
            <div>
              <div className="text-sm uppercase tracking-widest text-indigo-300 font-bold">
                {tx({
                  vi: 'Kết quả chung cuộc',
                  en: 'Final Standings',
                  zh: '最终成绩',
                })}
              </div>
              <h2 className="text-4xl font-black text-amber-300 mt-1">
                {tx({
                  vi: `Hạng #${player.rank}`,
                  en: `Rank #${player.rank}`,
                  zh: `第 #${player.rank} 名`,
                })}
              </h2>
              {player.teamName && (player.teamRank ?? 0) > 0 && (
                <p className="text-violet-300 font-bold text-sm mt-1">
                  {player.teamName}:{' '}
                  {tx({
                    vi: `Hạng #${player.teamRank}`,
                    en: `Rank #${player.teamRank}`,
                    zh: `第 #${player.teamRank} 名`,
                  })}
                </p>
              )}
              <p className="text-slate-400 text-sm mt-1">
                {tx({
                  vi: `Tổng ${player.totalPlayers} người chơi`,
                  en: `${player.totalPlayers} total players`,
                  zh: `共 ${player.totalPlayers} 位参与者`,
                })}
              </p>
            </div>

            <div className="w-full bg-slate-900 border border-slate-800 rounded-3xl p-5 grid grid-cols-2 gap-4">
              <div>
                <div className="text-xs text-slate-400 font-bold">
                  {tx({ vi: 'Tổng điểm', en: 'Total Score', zh: '总得分' })}
                </div>
                <div className="text-2xl font-black text-emerald-400">
                  {player.score.toLocaleString(intlLocale)}
                </div>
              </div>
              <div>
                <div className="text-xs text-slate-400 font-bold">
                  {tx({ vi: 'Câu đúng', en: 'Correct', zh: '答对题数' })}
                </div>
                <div className="text-2xl font-black text-white">
                  {player.correctCount} / {session.totalQuestions}
                </div>
              </div>
            </div>

            <div className="flex items-center justify-center gap-2">
              {['👏', '🔥', '🚀', '❤️', '😂'].map((em) => (
                <button
                  key={em}
                  type="button"
                  onClick={() => void handleReaction(em)}
                  className="w-11 h-11 rounded-2xl bg-slate-800 hover:bg-slate-700 active:scale-90 text-xl flex items-center justify-center transition touch-manipulation"
                >
                  {em}
                </button>
              ))}
            </div>

            <Link
              to="/play"
              className="px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-500 font-bold text-sm"
            >
              {tx({
                vi: 'Chơi phòng khác',
                en: 'Join Another Game',
                zh: '加入其他游戏室',
              })}
            </Link>
          </div>
        )}
      </main>
    </div>
  );
};

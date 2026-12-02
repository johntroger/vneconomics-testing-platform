import React, { Suspense, lazy, useCallback, useEffect, useMemo, useRef, useState } from 'react';

const TeacherStageToolbar = lazy(() =>
  import('../components/common/TeacherStageToolbar').then((m) => ({
    default: m.TeacherStageToolbar,
  })),
);
const QrVotingScannerModal = lazy(() =>
  import('../components/camera/QrVotingScannerModal').then((m) => ({
    default: m.QrVotingScannerModal,
  })),
);
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  AlertTriangle,
  ArrowLeft,
  ArrowRight,
  Award,
  BarChart3,
  Camera,
  CheckCircle2,
  Clock,
  Copy,
  Download,
  Flame,
  Gift,
  Lightbulb,
  Lock,
  Maximize2,
  Minimize2,
  Music,
  Pause,
  Play,
  Plus,
  RotateCcw,
  SkipForward,
  Trophy,
  Unlock,
  Users,
  Volume2,
  VolumeX,
  X,
} from 'lucide-react';
import { ADMIN_TOKEN_KEY } from '../services/apiClient';
import { listFixedClasses, recordClassPoints } from '../services/classPointsApi';
import {
  adjustGameTimer,
  advanceGameState,
  fetchGameHostView,
  joinLiveGame,
  kickGamePlayer,
  pollGameStatus,
  replayLiveGame,
  submitGameAnswer,
  subscribeLocalGameUpdates,
  toggleGameLock,
  updateGameMusicTheme,
} from '../services/gameApi';
import type { AddPointsEntryInput, FixedClassSummary } from '../types/classPoints';
import {
  GAME_OPTION_STYLES,
  type GameHostView,
  type GameMusicTheme,
  type GameQuestionSnapshot,
} from '../types/game';
import { ConfettiBurst } from '../components/game/ConfettiBurst';
import { GameAvatarBadge } from '../components/game/GameAvatarBadge';
import {
  isAudioReady,
  playIntroWhoosh,
  playPlayerJoinSound,
  playPodiumStepSound,
  playRevealSound,
  playTickSound,
  startGameMusicByTheme,
  stopBackgroundMusic,
  unlockGameAudio,
} from '../utils/gameAudio';

function getQuestionTypeBadge(q: GameQuestionSnapshot | null): string {
  if (!q) return '';
  if (q.type === 'SINGLE_CHOICE') return 'CHỌN 1 ĐÁP ÁN';
  if (q.type === 'MULTI_CHOICE') return 'CHỌN NHIỀU ĐÁP ÁN';
  if (q.type === 'TRUE_FALSE') {
    return (q.trueFalseItems?.length ?? 0) > 1 ? 'ĐÚNG / SAI (NHIỀU Ý)' : 'ĐÚNG HAY SAI';
  }
  if (q.type === 'NUMERICAL') return 'NHẬP ĐÁP ÁN SỐ';
  if (q.type === 'FILL_IN_BLANK') return 'ĐIỀN TỪ KHÓA';
  if (q.type === 'ESSAY') return 'GÕ TỪ KHÓA NHANH';
  return q.type;
}

export const GameHostPage: React.FC = () => {
  const { sessionId } = useParams<{ sessionId: string }>();
  const navigate = useNavigate();
  const isLoggedInInstructor = Boolean(
    typeof window !== 'undefined' && sessionStorage.getItem(ADMIN_TOKEN_KEY),
  );
  const backPath = isLoggedInInstructor ? '/admin?tab=LIVE_GAME' : '/kahoot';

  const [view, setView] = useState<GameHostView | null>(null);
  const [loading, setLoading] = useState(true);
  const [copied, setCopied] = useState(false);
  const [muted, setMuted] = useState(false);
  const [audioBlocked, setAudioBlocked] = useState(() => !isAudioReady());
  const [isFullscreen, setIsFullscreen] = useState(false);
  const mutedRef = useRef(false);
  mutedRef.current = muted;

  const [floatingRx, setFloatingRx] = useState<Array<{ id: string; e: string; left: number }>>([]);
  const seenRxIdsRef = useRef<Set<string>>(new Set());
  const prevPlayerCountRef = useRef<number>(0);
  const [nowMs, setNowMs] = useState(Date.now());
  const clockOffsetRef = useRef(0);
  const lastVersionRef = useRef<number>(-1);
  const lastCountsRef = useRef<string>('');
  const advancingRef = useRef(false);
  const lastBeepSecRef = useRef<number>(-1);
  const lastSoundStateRef = useRef<string>('');

  // Podium dramatic reveal & post-game sub-view
  const [podiumStep, setPodiumStep] = useState<number>(3); // 0 -> #3 -> #2 -> #1 (3 = all visible)
  const podiumAnimatedSessionRef = useRef<string>('');
  const [endedTab, setEndedTab] = useState<'PODIUM' | 'LEADERBOARD' | 'QUESTION_STATS'>('PODIUM');
  const [replaying, setReplaying] = useState(false);

  // Award Class Points Modal
  const [awardModalOpen, setAwardModalOpen] = useState(false);
  const [fixedClasses, setFixedClasses] = useState<FixedClassSummary[]>([]);
  const [loadingClasses, setLoadingClasses] = useState(false);
  const [awardClassId, setAwardClassId] = useState('');
  const [awardPreset, setAwardPreset] = useState<'TOP3' | 'TOP5' | 'TOP10' | 'ACCURACY_50'>('TOP3');
  const [awardBasePoints, setAwardBasePoints] = useState<number>(1);
  const [awardReason, setAwardReason] = useState('');
  const [awardSubmitting, setAwardSubmitting] = useState(false);
  const [showQrCardScanner, setShowQrCardScanner] = useState(false);
  const qrCardPlayersRef = useRef<Record<number, string>>({});
  const [awardResultMsg, setAwardResultMsg] = useState('');

  const loadHostView = useCallback(async () => {
    if (!sessionId) return;
    const data = await fetchGameHostView(sessionId);
    if (data) {
      clockOffsetRef.current = data.session.serverNowMs - Date.now();
      lastVersionRef.current = data.session.stateVersion;
      lastCountsRef.current = `${data.players.length}:${data.answeredCount}`;
      setView(data);
    }
    setLoading(false);
  }, [sessionId]);

  useEffect(() => {
    void loadHostView();
  }, [loadHostView]);

  // Fullscreen listener
  useEffect(() => {
    const onFsChange = () => {
      setIsFullscreen(Boolean(document.fullscreenElement));
    };
    document.addEventListener('fullscreenchange', onFsChange);
    return () => document.removeEventListener('fullscreenchange', onFsChange);
  }, []);

  const toggleFullscreen = async () => {
    try {
      if (!document.fullscreenElement) {
        await document.documentElement.requestFullscreen();
      } else {
        await document.exitFullscreen();
      }
    } catch {
      // Ignore browser block
    }
  };

  // Poll + BroadcastChannel subscription
  useEffect(() => {
    if (!sessionId) return;
    const unsub = subscribeLocalGameUpdates((updatedId) => {
      if (updatedId === sessionId || updatedId === '*') {
        void loadHostView();
      }
    });

    let inFlight = false;
    const interval = window.setInterval(async () => {
      if (document.hidden || inFlight || !view?.session.gamePin) return;
      inFlight = true;
      try {
        const poll = await pollGameStatus(view.session.gamePin);
        if (!poll) return;
        clockOffsetRef.current = poll.now - Date.now();
        if (poll.rx && poll.rx.length > 0) {
          const fresh = poll.rx.filter((r) => !seenRxIdsRef.current.has(r.id));
          if (fresh.length > 0) {
            fresh.forEach((r) => seenRxIdsRef.current.add(r.id));
            if (seenRxIdsRef.current.size > 200) {
              const trimCount = seenRxIdsRef.current.size - 200;
              let removed = 0;
              for (const oldId of seenRxIdsRef.current) {
                seenRxIdsRef.current.delete(oldId);
                removed += 1;
                if (removed >= trimCount) break;
              }
            }
            const items = fresh.map((r) => ({
              id: r.id,
              e: r.e,
              left: 10 + Math.floor(Math.random() * 80),
            }));
            setFloatingRx((prev) => [...prev.slice(-20), ...items]);
            window.setTimeout(() => {
              const ids = new Set(items.map((x) => x.id));
              setFloatingRx((prev) => prev.filter((x) => !ids.has(x.id)));
            }, 2600);
          }
        }
        const countKey = `${poll.pc}:${poll.ac}`;
        if (poll.v !== lastVersionRef.current || countKey !== lastCountsRef.current) {
          await loadHostView();
        }
      } finally {
        inFlight = false;
      }
    }, 900);

    return () => {
      unsub();
      window.clearInterval(interval);
    };
  }, [sessionId, view?.session.gamePin, loadHostView]);

  // Unlock Web Audio on first user interaction
  useEffect(() => {
    const tryUnlock = async () => {
      const ok = await unlockGameAudio();
      if (ok) {
        setAudioBlocked(false);
      }
    };
    void tryUnlock();
    const onGesture = () => {
      void tryUnlock();
    };
    window.addEventListener('pointerdown', onGesture);
    window.addEventListener('keydown', onGesture);
    return () => {
      window.removeEventListener('pointerdown', onGesture);
      window.removeEventListener('keydown', onGesture);
    };
  }, []);

  // Background music lifecycle (respects musicTheme & isPaused)
  useEffect(() => {
    const state = view?.session.state;
    const isPaused = Boolean(view?.session.isPaused);
    const theme = view?.session.musicTheme ?? 'ENERGETIC';
    if (!state || muted || isPaused) {
      stopBackgroundMusic();
      return;
    }
    if (state === 'LOBBY') {
      startGameMusicByTheme(theme, 'LOBBY');
    } else if (state === 'QUESTION_ACTIVE') {
      startGameMusicByTheme(theme, 'ACTIVE');
    } else {
      stopBackgroundMusic();
    }
    return () => {
      stopBackgroundMusic();
    };
  }, [view?.session.state, view?.session.isPaused, view?.session.musicTheme, muted]);

  useEffect(() => {
    if (!view) return;
    const pc = view.players.length;
    if (pc > prevPlayerCountRef.current && view.session.state === 'LOBBY' && !mutedRef.current) {
      playPlayerJoinSound();
    }
    prevPlayerCountRef.current = pc;
  }, [view?.players.length, view?.session.state]);

  // Dramatic 3-2-1 Podium Reveal when entering ENDED state
  useEffect(() => {
    if (!view || view.session.state !== 'ENDED') return;
    if (podiumAnimatedSessionRef.current === view.session.id) return;
    podiumAnimatedSessionRef.current = view.session.id;

    setPodiumStep(0);
    const t1 = window.setTimeout(() => {
      setPodiumStep(1); // Reveal #3
      if (!mutedRef.current) playPodiumStepSound(3);
    }, 450);
    const t2 = window.setTimeout(() => {
      setPodiumStep(2); // Reveal #2
      if (!mutedRef.current) playPodiumStepSound(2);
    }, 1450);
    const t3 = window.setTimeout(() => {
      setPodiumStep(3); // Reveal #1 + Confetti!
      if (!mutedRef.current) playPodiumStepSound(1);
    }, 2550);

    return () => {
      window.clearTimeout(t1);
      window.clearTimeout(t2);
      window.clearTimeout(t3);
    };
  }, [view]);

  const handleNext = useCallback(async () => {
    if (!sessionId || advancingRef.current) return;
    advancingRef.current = true;
    try {
      await advanceGameState(sessionId);
      await loadHostView();
    } finally {
      advancingRef.current = false;
    }
  }, [sessionId, loadHostView]);

  const handleTogglePause = useCallback(async () => {
    if (!sessionId || !view || view.session.state !== 'QUESTION_ACTIVE') return;
    await adjustGameTimer(sessionId, view.session.isPaused ? 'RESUME' : 'PAUSE');
    await loadHostView();
  }, [sessionId, view, loadHostView]);

  const handleAddTenSeconds = useCallback(async () => {
    if (!sessionId || !view || view.session.state !== 'QUESTION_ACTIVE') return;
    await adjustGameTimer(sessionId, 'ADD_TIME', 10);
    await loadHostView();
  }, [sessionId, view, loadHostView]);

  // Presenter Clicker / Keyboard Shortcuts (Space / ArrowRight = Next, P = Pause/Resume)
  useEffect(() => {
    const onKeyDown = (e: KeyboardEvent) => {
      const tag = (e.target as HTMLElement | null)?.tagName ?? '';
      if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || awardModalOpen) return;
      if (!view) return;

      if (e.code === 'Space' || e.code === 'ArrowRight' || e.code === 'PageDown') {
        if (view.session.state === 'LOBBY' && view.players.length === 0) return;
        if (view.session.state === 'ENDED') return;
        e.preventDefault();
        void handleNext();
      } else if (e.key === 'p' || e.key === 'P') {
        if (view.session.state === 'QUESTION_ACTIVE') {
          e.preventDefault();
          void handleTogglePause();
        }
      }
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [view, awardModalOpen, handleNext, handleTogglePause]);

  // High-frequency local UI timer & auto-advance
  useEffect(() => {
    const tick = window.setInterval(() => {
      const syncedNow = Date.now() + clockOffsetRef.current;
      setNowMs(syncedNow);

      if (!view || advancingRef.current || !sessionId) return;
      const { state, questionEndsAtMs, isPaused } = view.session;

      if (!mutedRef.current) {
        const stateKey = `${state}:${view.session.currentQIndex}`;
        if (stateKey !== lastSoundStateRef.current) {
          lastSoundStateRef.current = stateKey;
          if (state === 'QUESTION_INTRO') playIntroWhoosh();
          if (state === 'QUESTION_RESULT') playRevealSound();
        }
        if (state === 'QUESTION_ACTIVE' && !isPaused) {
          const sec = Math.ceil((questionEndsAtMs - syncedNow) / 1000);
          if (sec >= 1 && sec <= 5 && sec !== lastBeepSecRef.current) {
            lastBeepSecRef.current = sec;
            playTickSound(sec <= 2);
          }
        } else {
          lastBeepSecRef.current = -1;
        }
      }

      if (state === 'QUESTION_INTRO' && syncedNow >= questionEndsAtMs) {
        advancingRef.current = true;
        void (async () => {
          try {
            await advanceGameState(sessionId);
            await loadHostView();
          } finally {
            advancingRef.current = false;
          }
        })();
      } else if (state === 'QUESTION_ACTIVE' && !isPaused) {
        const allAnswered =
          view.players.length > 0 && view.answeredCount >= view.players.length;
        if (syncedNow >= questionEndsAtMs || allAnswered) {
          advancingRef.current = true;
          void (async () => {
            try {
              await advanceGameState(sessionId);
              await loadHostView();
            } finally {
              advancingRef.current = false;
            }
          })();
        }
      }
    }, 150);

    return () => window.clearInterval(tick);
  }, [view, sessionId, loadHostView]);

  const handleCopyJoinLink = () => {
    if (!view) return;
    const url = `${window.location.origin}/play/${view.session.gamePin}`;
    void navigator.clipboard.writeText(url);
    setCopied(true);
    window.setTimeout(() => setCopied(false), 2000);
  };

  const handleExportExcel = async () => {
    if (!view) return;
    const XLSX = await import('xlsx');
    const rows = view.players.map((p) => ({
      Hang: p.rank,
      Nickname: p.nickname,
      MSSV: p.studentCode || '',
      Doi: p.teamName || '',
      TongDiem: p.score,
      SoCauDung: p.correctCount,
      TongSoCau: view.session.totalQuestions,
      TyLeDungPct:
        view.session.totalQuestions > 0
          ? Math.round((p.correctCount / view.session.totalQuestions) * 100)
          : 0,
      ChuoiDungCuoi: p.streak,
    }));
    const wb = XLSX.utils.book_new();
    const wsPlayers = XLSX.utils.json_to_sheet(rows);
    XLSX.utils.book_append_sheet(wb, wsPlayers, 'BangDiemLiveGame');

    if (view.questionStats && view.questionStats.length > 0) {
      const qRows = view.questionStats.map((qs) => ({
        CauSo: qs.questionIndex + 1,
        LoaiCau: qs.type,
        NoiDung: qs.content,
        SoLuotTraLoi: qs.totalAnswered,
        SoLuotDung: qs.correctCount,
        TyLeDungPct: qs.accuracyPct,
        ThoiGianPhanHoiTBGiay: Math.round((qs.avgResponseMs / 1000) * 10) / 10,
      }));
      const wsStats = XLSX.utils.json_to_sheet(qRows);
      XLSX.utils.book_append_sheet(wb, wsStats, 'ThongKeCauHoi');
    }

    XLSX.writeFile(wb, `LiveGame_${view.session.gamePin}.xlsx`);
  };

  const handleReplay = async () => {
    if (!view || replaying) return;
    setReplaying(true);
    const res = await replayLiveGame(view.session.id, { shuffleQuestions: false });
    setReplaying(false);
    if (res.ok && res.sessionId) {
      podiumAnimatedSessionRef.current = '';
      setEndedTab('PODIUM');
      navigate(`/game/host/${res.sessionId}`);
    }
  };

  const openAwardClassPointsModal = async () => {
    if (!view) return;
    setAwardModalOpen(true);
    setAwardResultMsg('');
    setAwardReason(`Thưởng Kahoot: ${view.session.title}`);
    setLoadingClasses(true);
    const res = await listFixedClasses();
    setLoadingClasses(false);
    if (res.ok && res.data) {
      setFixedClasses(res.data);
      if (res.data.length > 0 && !awardClassId) {
        setAwardClassId(res.data[0].id);
      }
    }
  };

  const selectedFixedClass = useMemo(
    () => fixedClasses.find((c) => c.id === awardClassId) ?? null,
    [fixedClasses, awardClassId],
  );

  const awardPreviewEntries = useMemo<AddPointsEntryInput[]>(() => {
    if (!view || !selectedFixedClass) return [];
    const rosterByCode = new Map(
      selectedFixedClass.rosterEntries.map((r) => [
        r.studentCode.trim().toUpperCase(),
        `${r.lastName} ${r.firstName}`.trim(),
      ]),
    );
    const rosterByName = new Map(
      selectedFixedClass.rosterEntries.map((r) => [
        `${r.lastName} ${r.firstName}`.trim().toLowerCase(),
        { code: r.studentCode, name: `${r.lastName} ${r.firstName}`.trim() },
      ]),
    );

    const eligiblePlayers = view.players.filter((p) => {
      if (awardPreset === 'TOP3') return p.rank <= 3;
      if (awardPreset === 'TOP5') return p.rank <= 5;
      if (awardPreset === 'TOP10') return p.rank <= 10;
      const pct =
        view.session.totalQuestions > 0
          ? (p.correctCount / view.session.totalQuestions) * 100
          : 0;
      return pct >= 50;
    });

    return eligiblePlayers.map((p) => {
      const rawCode = p.studentCode.trim().toUpperCase();
      const matchedNameByCode = rawCode ? rosterByCode.get(rawCode) : undefined;
      const matchedByNick = rosterByName.get(p.nickname.trim().toLowerCase());
      const finalCode =
        rawCode || matchedByNick?.code || `KAHOOT_${p.rank}`;
      const finalName =
        matchedNameByCode || matchedByNick?.name || p.nickname;

      let pts = awardBasePoints;
      if (awardPreset === 'TOP3') {
        pts =
          p.rank === 1
            ? awardBasePoints * 2
            : p.rank === 2
              ? Math.round(awardBasePoints * 1.5 * 10) / 10
              : awardBasePoints;
      }

      return {
        studentCode: finalCode,
        studentName: finalName,
        pointType: 'REWARD',
        points: pts,
        reason: `${awardReason.trim() || 'Thưởng Kahoot'} (Hạng #${p.rank})`,
        sourceType: 'LIVE_GAME',
        sourceId: view.session.id,
        sourceTitle: view.session.title,
      };
    });
  }, [view, selectedFixedClass, awardPreset, awardBasePoints, awardReason]);

  const handleConfirmAwardPoints = async () => {
    if (!awardClassId || awardPreviewEntries.length === 0) return;
    setAwardSubmitting(true);
    const res = await recordClassPoints(awardClassId, awardPreviewEntries);
    setAwardSubmitting(false);
    if (res.ok) {
      setAwardResultMsg(
        `✅ Đã cộng điểm vào Sổ Điểm Lớp cho ${res.data?.addedCount ?? awardPreviewEntries.length} sinh viên!`,
      );
    } else {
      setAwardResultMsg(`⚠️ ${res.error ?? 'Không thể ghi điểm (cần đăng nhập tài khoản Giảng viên chính thức).'}`);
    }
  };

  if (loading) {
    return (
      <div className="min-h-screen bg-slate-950 text-white flex items-center justify-center text-lg font-bold">
        Đang tải phòng điều khiển Kahoot...
      </div>
    );
  }

  if (!view) {
    return (
      <div className="min-h-screen bg-slate-950 text-white flex flex-col items-center justify-center gap-4 p-6">
        <p className="text-xl font-bold">Không tìm thấy phiên Game hoặc bạn không có quyền điều khiển.</p>
        <Link to={backPath} className="px-4 py-2 rounded-xl bg-indigo-600 font-bold">
          ← Quay về Kahoot Studio
        </Link>
      </div>
    );
  }

  const { session, currentQuestion, players, answeredCount, optionCounts } = view;
  const totalTimeMs = Math.max(
    1000,
    session.questionEndsAtMs - session.questionStartedAtMs,
  );
  const remainingMs = session.isPaused
    ? Math.max(0, session.pausedRemainingMs ?? 0)
    : Math.max(0, session.questionEndsAtMs - nowMs);
  const remainingSec = Math.ceil(remainingMs / 1000);
  const progressPct = Math.max(0, Math.min(100, (remainingMs / totalTimeMs) * 100));

  return (
    <div className="min-h-screen bg-slate-950 text-white flex flex-col relative overflow-hidden">
      <ConfettiBurst active={session.state === 'ENDED' && podiumStep >= 3} />

      {/* Floating Emoji Rain */}
      <div className="fixed inset-x-0 bottom-6 pointer-events-none z-30 overflow-hidden h-72">
        {floatingRx.map((r) => (
          <div
            key={r.id}
            style={{ left: `${r.left}%` }}
            className="absolute bottom-0 text-4xl sm:text-5xl animate-float-up drop-shadow-lg"
          >
            {r.e}
          </div>
        ))}
      </div>

      {/* Top Bar */}
      <header className="px-4 sm:px-6 py-3 bg-slate-900/90 border-b border-slate-800 flex flex-wrap items-center justify-between gap-3">
        <div className="flex items-center gap-3 min-w-0">
          <Link
            to={backPath}
            className="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition"
            title="Quay về Kahoot Studio"
          >
            <ArrowLeft className="w-5 h-5" />
          </Link>
          <div className="min-w-0">
            <div className="text-xs font-bold uppercase tracking-wider text-indigo-400">
              VNE Live Arena • PIN: <span className="text-amber-300 font-black">{session.gamePin}</span>
            </div>
            <h1 className="font-bold text-base sm:text-lg truncate">{session.title}</h1>
          </div>
        </div>

        <div className="flex flex-wrap items-center gap-2 shrink-0">
          {audioBlocked && !muted && (
            <button
              type="button"
              onClick={async () => {
                const ok = await unlockGameAudio();
                if (ok) setAudioBlocked(false);
              }}
              className="px-3 py-1.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-black animate-pulse flex items-center gap-1.5 shadow"
            >
              <Volume2 className="w-4 h-4" /> Bấm để bật nhạc
            </button>
          )}

          {/* Live Music Theme Selector */}
          <div className="hidden sm:flex items-center gap-1 px-2 py-1 rounded-xl bg-slate-800 border border-slate-700 text-xs">
            <Music className="w-3.5 h-3.5 text-indigo-400" />
            <select
              value={session.musicTheme ?? 'ENERGETIC'}
              onChange={(e) => {
                const next = e.target.value as GameMusicTheme;
                void updateGameMusicTheme(session.id, next).then(loadHostView);
              }}
              className="bg-transparent font-bold text-slate-200 focus:outline-none cursor-pointer"
              title="Đổi nhạc nền Sân khấu"
            >
              <option value="ENERGETIC" className="bg-slate-900">Nhạc Sôi động</option>
              <option value="TENSE" className="bg-slate-900">Nhạc Kịch tính</option>
              <option value="VIET_FOLK" className="bg-slate-900">Nhạc Dân gian Việt</option>
            </select>
          </div>

          {session.state !== 'ENDED' && (
            <button
              type="button"
              onClick={() => setShowQrCardScanner(true)}
              className="px-3 py-1.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-extrabold flex items-center gap-1.5 shadow"
              title="Quét thẻ giấy QR 4 hướng cho lớp không điện thoại"
            >
              <Camera className="w-3.5 h-3.5" />
              <span className="hidden md:inline">Quét Thẻ QR</span>
            </button>
          )}

          <button
            type="button"
            onClick={() => {
              void unlockGameAudio().then((ok) => {
                if (ok) setAudioBlocked(false);
              });
              setMuted((m) => !m);
            }}
            className="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition"
            title={muted ? 'Bật âm thanh' : 'Tắt âm thanh'}
          >
            {muted ? <VolumeX className="w-4 h-4" /> : <Volume2 className="w-4 h-4" />}
          </button>

          <button
            type="button"
            onClick={() => void toggleFullscreen()}
            className="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition"
            title={isFullscreen ? 'Thoát toàn màn hình' : 'Toàn màn hình máy chiếu'}
          >
            {isFullscreen ? <Minimize2 className="w-4 h-4" /> : <Maximize2 className="w-4 h-4" />}
          </button>

          {session.totalQuestions > 0 && session.state !== 'LOBBY' && (
            <span className="px-3 py-1.5 rounded-xl bg-slate-800 text-xs sm:text-sm font-bold text-slate-200">
              Câu {session.currentQIndex + 1} / {session.totalQuestions}
            </span>
          )}
          <span className="px-3 py-1.5 rounded-xl bg-indigo-500/20 border border-indigo-400/30 text-indigo-200 text-xs sm:text-sm font-bold flex items-center gap-1.5">
            <Users className="w-4 h-4" /> {players.length}
          </span>
        </div>
      </header>

      {/* Main Stage */}
      <main className="flex-1 flex flex-col p-4 sm:p-6 lg:px-8 w-full">
        {session.state === 'LOBBY' && (
          <div className="flex-1 flex flex-col items-center justify-center gap-8">
            <div className="w-full max-w-3xl bg-gradient-to-br from-indigo-900/80 to-violet-900/80 border border-indigo-500/30 rounded-3xl p-6 sm:p-8 shadow-2xl flex flex-col sm:flex-row items-center justify-between gap-6">
              <div className="text-center sm:text-left flex-1">
                <div className="text-sm font-bold uppercase tracking-widest text-indigo-200">
                  Truy cập <span className="text-white underline">{window.location.origin}/play</span> và nhập Mã PIN
                </div>
                <div className="text-6xl sm:text-7xl font-black tracking-[0.18em] text-amber-300 my-4 select-all">
                  {session.gamePin}
                </div>

                <div className="flex flex-wrap items-center justify-center sm:justify-start gap-3 mt-4">
                  <button
                    type="button"
                    onClick={handleCopyJoinLink}
                    className="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-sm font-bold flex items-center gap-2 transition"
                  >
                    <Copy className="w-4 h-4" />
                    {copied ? 'Đã sao chép link!' : 'Sao chép link vào nhanh'}
                  </button>
                  <button
                    type="button"
                    onClick={() => void toggleGameLock(session.id).then(loadHostView)}
                    className={`px-4 py-2 rounded-xl text-sm font-bold flex items-center gap-2 transition ${
                      session.isLocked
                        ? 'bg-rose-500/30 border border-rose-400/40 text-rose-100'
                        : 'bg-white/10 hover:bg-white/20 text-white'
                    }`}
                  >
                    {session.isLocked ? (
                      <>
                        <Lock className="w-4 h-4" /> Đã khóa phòng
                      </>
                    ) : (
                      <>
                        <Unlock className="w-4 h-4" /> Khóa phòng
                      </>
                    )}
                  </button>
                </div>
              </div>

              <div className="bg-white p-2.5 rounded-2xl shadow-lg shrink-0">
                <img
                  src={`https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=${encodeURIComponent(`${window.location.origin}/play/${session.gamePin}`)}`}
                  alt={`QR vào phòng ${session.gamePin}`}
                  className="w-36 h-36 rounded-lg"
                  onError={(e) => {
                    e.currentTarget.style.display = 'none';
                  }}
                />
              </div>
            </div>

            {/* Players Grid */}
            <div className="w-full max-w-5xl">
              <div className="flex flex-wrap items-center justify-between gap-3 mb-3">
                <h2 className="text-lg font-bold text-slate-200 flex items-center gap-2">
                  <Users className="w-5 h-5 text-emerald-400" />
                  Người chơi đã tham gia ({players.length})
                </h2>
                <button
                  type="button"
                  disabled={players.length === 0}
                  onClick={() => void handleNext()}
                  className="px-7 py-3.5 rounded-2xl bg-gradient-to-r from-emerald-400 to-teal-500 hover:from-emerald-300 hover:to-teal-400 text-slate-950 font-black text-lg shadow-xl shadow-emerald-500/20 flex items-center gap-2 transition disabled:opacity-40"
                >
                  <Play className="w-5 h-5 fill-current" /> Bắt đầu Game (Space)
                </button>
              </div>

              {players.length === 0 ? (
                <div className="rounded-2xl border border-dashed border-slate-700 p-10 text-center text-slate-400">
                  Đang chờ sinh viên quét mã QR hoặc nhập mã PIN để vào phòng...
                </div>
              ) : (
                <div className="flex flex-wrap gap-3">
                  {players.map((p) => (
                    <div
                      key={p.id}
                      className="group px-3.5 py-2 rounded-2xl bg-slate-800 border border-slate-700 font-bold text-base flex items-center gap-2.5 shadow-md"
                    >
                      <GameAvatarBadge avatarId={p.avatarId} streak={p.streak} size="sm" />
                      <span>{p.nickname}</span>
                      {p.teamName && (
                        <span className="text-xs px-2 py-0.5 rounded-md bg-violet-500/25 text-violet-200">
                          {p.teamName}
                        </span>
                      )}
                      {p.studentCode && (
                        <span className="text-xs px-2 py-0.5 rounded-md bg-indigo-500/20 text-indigo-300">
                          {p.studentCode}
                        </span>
                      )}
                      <button
                        type="button"
                        onClick={() => void kickGamePlayer(session.id, p.id).then(loadHostView)}
                        className="opacity-60 hover:opacity-100 text-rose-400 p-0.5"
                        title="Mời ra khỏi phòng"
                      >
                        <X className="w-4 h-4" />
                      </button>
                    </div>
                  ))}
                </div>
              )}
            </div>
          </div>
        )}

        {session.state === 'QUESTION_INTRO' && currentQuestion && (
          <div className="flex-1 flex flex-col items-center justify-center text-center gap-6">
            <div className="flex items-center gap-3">
              <span className="px-4 py-1.5 rounded-full bg-indigo-500/20 border border-indigo-400/40 text-indigo-200 font-black text-sm tracking-wider">
                {getQuestionTypeBadge(currentQuestion)}
              </span>
              {currentQuestion.isDoublePoints && (
                <span className="px-4 py-1.5 rounded-full bg-amber-400 text-slate-950 font-black text-sm tracking-wider">
                  ★ x2 ĐIỂM
                </span>
              )}
            </div>
            <h2 className="text-3xl sm:text-5xl font-black leading-tight max-w-4xl whitespace-pre-line">
              {currentQuestion.content}
            </h2>
            <div className="text-6xl font-black text-amber-400 mt-4">{remainingSec}</div>
          </div>
        )}

        {(session.state === 'QUESTION_ACTIVE' || session.state === 'QUESTION_RESULT') &&
          currentQuestion && (
            <div className="flex-1 flex flex-col gap-4 max-w-6xl w-full mx-auto">
              {/* Timer + Stage Controls Bar */}
              <div className="flex flex-wrap items-center gap-3 sm:gap-4">
                <div
                  className={`w-16 h-16 rounded-2xl border flex items-center justify-center text-3xl font-black shrink-0 ${
                    session.isPaused
                      ? 'bg-amber-500/20 border-amber-400 text-amber-300 animate-pulse'
                      : 'bg-slate-800 border-slate-700 text-white'
                  }`}
                >
                  {session.state === 'QUESTION_ACTIVE' ? remainingSec : '0'}
                </div>

                <div className="flex-1 min-w-[200px] space-y-2">
                  <div className="flex items-center justify-between text-xs font-bold uppercase tracking-wider">
                    <span className="text-indigo-300 flex items-center gap-2">
                      <span>
                        {getQuestionTypeBadge(currentQuestion)}
                        {currentQuestion.isDoublePoints ? ' • ★ x2 ĐIỂM' : ''}
                      </span>
                      {session.isPaused && (
                        <span className="px-2 py-0.5 rounded bg-amber-400 text-slate-950 font-black">
                          ⏸ ĐANG TẠM DỪNG
                        </span>
                      )}
                    </span>
                    <span className="text-emerald-300">
                      Đã trả lời: {answeredCount} / {players.length}
                    </span>
                  </div>
                  <div className="h-3.5 w-full rounded-full bg-slate-800 overflow-hidden">
                    <div
                      className={`h-full transition-all duration-150 ${
                        session.isPaused
                          ? 'bg-amber-400'
                          : remainingSec <= 5
                            ? 'bg-rose-500'
                            : remainingSec <= 10
                              ? 'bg-amber-400'
                              : 'bg-emerald-400'
                      }`}
                      style={{
                        width: `${session.state === 'QUESTION_ACTIVE' ? progressPct : 0}%`,
                      }}
                    />
                  </div>
                </div>

                {session.state === 'QUESTION_ACTIVE' ? (
                  <div className="flex items-center gap-2 shrink-0">
                    <button
                      type="button"
                      onClick={() => void handleTogglePause()}
                      className={`px-3.5 py-3 rounded-xl font-bold text-xs sm:text-sm flex items-center gap-1.5 transition ${
                        session.isPaused
                          ? 'bg-emerald-500 text-slate-950 font-black'
                          : 'bg-slate-800 hover:bg-slate-700 text-slate-200'
                      }`}
                      title="Phím tắt: P"
                    >
                      {session.isPaused ? (
                        <>
                          <Play className="w-4 h-4 fill-current" /> Tiếp tục
                        </>
                      ) : (
                        <>
                          <Pause className="w-4 h-4" /> Tạm dừng
                        </>
                      )}
                    </button>
                    <button
                      type="button"
                      onClick={() => void handleAddTenSeconds()}
                      className="px-3 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-amber-300 font-black text-xs sm:text-sm flex items-center gap-1"
                      title="Cộng thêm 10 giây cho câu này"
                    >
                      <Plus className="w-4 h-4" /> 10s
                    </button>
                    <button
                      type="button"
                      onClick={() => void handleNext()}
                      className="px-4 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 font-bold text-xs sm:text-sm flex items-center gap-1.5"
                      title="Phím tắt: Space / →"
                    >
                      <SkipForward className="w-4 h-4" /> Chốt câu
                    </button>
                  </div>
                ) : (
                  <button
                    type="button"
                    onClick={() => void handleNext()}
                    className="px-5 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-400 text-white font-black text-sm flex items-center gap-2 shrink-0 shadow-lg"
                    title="Phím tắt: Space / →"
                  >
                    {session.currentQIndex + 1 >= session.totalQuestions
                      ? 'Xem Bục Vinh Danh'
                      : 'Bảng xếp hạng'}
                    <ArrowRight className="w-4 h-4" />
                  </button>
                )}
              </div>

              {/* Question Card + Optional Illustration */}
              <div className="bg-white text-slate-900 rounded-3xl p-5 sm:p-7 shadow-2xl text-center space-y-4">
                <h2 className="text-2xl sm:text-3xl font-extrabold leading-snug whitespace-pre-line">
                  {currentQuestion.content}
                </h2>
                {currentQuestion.imageUrl && (
                  <div className="flex justify-center">
                    <img
                      src={currentQuestion.imageUrl}
                      alt="Hình minh họa câu hỏi"
                      className="max-h-56 sm:max-h-64 rounded-2xl object-contain border border-slate-200"
                    />
                  </div>
                )}
              </div>

              {/* Teaching Explanation Box (Shown at QUESTION_RESULT) */}
              {session.state === 'QUESTION_RESULT' && currentQuestion.explanation && (
                <div className="bg-emerald-500/15 border border-emerald-400/40 rounded-2xl px-5 py-3.5 flex items-start gap-3">
                  <Lightbulb className="w-5 h-5 text-amber-300 shrink-0 mt-0.5" />
                  <div className="text-sm sm:text-base text-emerald-50 font-semibold leading-relaxed">
                    <span className="font-black text-emerald-300 mr-1.5">Giải thích:</span>
                    {currentQuestion.explanation}
                  </div>
                </div>
              )}

              {/* Result Chart (when QUESTION_RESULT) */}
              {session.state === 'QUESTION_RESULT' &&
                (currentQuestion.type === 'SINGLE_CHOICE' ||
                  currentQuestion.type === 'MULTI_CHOICE') &&
                currentQuestion.options && (
                  <div className="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                    <div
                      className="grid gap-3 items-end h-28"
                      style={{
                        gridTemplateColumns: `repeat(${currentQuestion.options.length}, minmax(0, 1fr))`,
                      }}
                    >
                      {currentQuestion.options.map((opt, idx) => {
                        const style = GAME_OPTION_STYLES[idx % GAME_OPTION_STYLES.length];
                        const count = optionCounts[opt.id] ?? 0;
                        const pct =
                          answeredCount > 0 ? Math.round((count / answeredCount) * 100) : 0;
                        const isRight = (currentQuestion.correctOptionIds ?? []).includes(opt.id);
                        return (
                          <div key={opt.id} className="flex flex-col items-center h-full justify-end">
                            <div className="text-xs font-bold mb-1">
                              {count} ({pct}%) {isRight && '✅'}
                            </div>
                            <div className="w-full max-w-[64px] bg-slate-800 rounded-t-lg h-16 flex items-end overflow-hidden">
                              <div
                                className={`w-full ${style.barBg} transition-all duration-500`}
                                style={{ height: `${Math.max(8, pct)}%` }}
                              />
                            </div>
                            <div className="text-xs font-black mt-1">
                              {style.shape} {style.letter}
                            </div>
                          </div>
                        );
                      })}
                    </div>
                  </div>
                )}

              {/* Options Display */}
              {(currentQuestion.type === 'SINGLE_CHOICE' ||
                currentQuestion.type === 'MULTI_CHOICE') &&
                currentQuestion.options && (
                  <div
                    className={`grid gap-3 flex-1 ${
                      currentQuestion.options.length <= 2
                        ? 'grid-cols-1 sm:grid-cols-2'
                        : currentQuestion.options.length <= 4
                          ? 'grid-cols-1 sm:grid-cols-2'
                          : 'grid-cols-1 sm:grid-cols-3'
                    }`}
                  >
                    {currentQuestion.options.map((opt, idx) => {
                      const style = GAME_OPTION_STYLES[idx % GAME_OPTION_STYLES.length];
                      const isRight = (currentQuestion.correctOptionIds ?? []).includes(opt.id);
                      const dimmed = session.state === 'QUESTION_RESULT' && !isRight;
                      return (
                        <div
                          key={opt.id}
                          className={`${style.bg} rounded-2xl p-4 sm:p-5 flex items-center gap-4 shadow-lg transition ${
                            dimmed ? 'opacity-35' : ''
                          } ${
                            session.state === 'QUESTION_RESULT' && isRight
                              ? 'ring-4 ring-white'
                              : ''
                          }`}
                        >
                          <div className="w-12 h-12 rounded-xl bg-black/25 flex items-center justify-center text-2xl font-black shrink-0">
                            {style.shape}
                          </div>
                          <div className="font-bold text-lg sm:text-xl leading-snug flex-1">
                            {opt.text}
                          </div>
                          {session.state === 'QUESTION_RESULT' && isRight && (
                            <CheckCircle2 className="w-8 h-8 text-white shrink-0" />
                          )}
                        </div>
                      );
                    })}
                  </div>
                )}

              {currentQuestion.type === 'TRUE_FALSE' && currentQuestion.trueFalseItems && (
                <div className="space-y-3 flex-1">
                  {currentQuestion.trueFalseItems.length === 1 ? (
                    <div className="grid grid-cols-2 gap-4 h-40">
                      {[
                        { label: 'ĐÚNG', val: true, keySuffix: 'T', style: GAME_OPTION_STYLES[1] },
                        { label: 'SAI', val: false, keySuffix: 'F', style: GAME_OPTION_STYLES[0] },
                      ].map((btn) => {
                        const tfItem = currentQuestion.trueFalseItems![0];
                        const isRight = tfItem.answer === btn.val;
                        const dimmed = session.state === 'QUESTION_RESULT' && !isRight;
                        const cnt = optionCounts[`${tfItem.id}:${btn.keySuffix}`] ?? 0;
                        return (
                          <div
                            key={btn.label}
                            className={`${btn.style.bg} rounded-3xl flex flex-col items-center justify-center gap-2 text-3xl font-black shadow-xl ${
                              dimmed ? 'opacity-30' : ''
                            } ${
                              session.state === 'QUESTION_RESULT' && isRight
                                ? 'ring-4 ring-white'
                                : ''
                            }`}
                          >
                            <div className="flex items-center gap-3">
                              <span>{btn.style.shape}</span>
                              <span>{btn.label}</span>
                              {session.state === 'QUESTION_RESULT' && isRight && (
                                <CheckCircle2 className="w-8 h-8" />
                              )}
                            </div>
                            {session.state === 'QUESTION_RESULT' && (
                              <span className="text-sm font-bold bg-black/25 px-3 py-1 rounded-full">
                                {cnt} bạn chọn
                              </span>
                            )}
                          </div>
                        );
                      })}
                    </div>
                  ) : (
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                      {currentQuestion.trueFalseItems.map((it, idx) => (
                        <div
                          key={it.id}
                          className="bg-slate-800 border border-slate-700 rounded-2xl p-4 flex items-center justify-between gap-3"
                        >
                          <div className="font-semibold text-base">
                            <span className="text-indigo-400 font-black mr-2">
                              {String.fromCharCode(97 + idx)})
                            </span>
                            {it.statement}
                          </div>
                          {session.state === 'QUESTION_RESULT' && (
                            <span
                              className={`px-3 py-1 rounded-lg font-black text-xs shrink-0 ${
                                it.answer
                                  ? 'bg-blue-600 text-white'
                                  : 'bg-rose-600 text-white'
                              }`}
                            >
                              {it.answer ? 'ĐÚNG' : 'SAI'}
                            </span>
                          )}
                        </div>
                      ))}
                    </div>
                  )}
                </div>
              )}

              {/* NUMERICAL, FILL_IN_BLANK & ESSAY View on Host */}
              {(currentQuestion.type === 'NUMERICAL' ||
                currentQuestion.type === 'FILL_IN_BLANK' ||
                currentQuestion.type === 'ESSAY') && (
                <div className="bg-slate-900 border border-slate-800 rounded-3xl p-6 space-y-4">
                  {session.state === 'QUESTION_ACTIVE' ? (
                    <div className="text-center py-6 text-slate-300 font-bold text-lg">
                      Sinh viên đang nhập câu trả lời trên điện thoại...
                      {currentQuestion.numericalUnit && (
                        <span className="block text-sm text-amber-300 mt-1">
                          Đơn vị tính: {currentQuestion.numericalUnit}
                        </span>
                      )}
                    </div>
                  ) : (
                    <>
                      <div className="flex flex-wrap items-center justify-between gap-3 bg-emerald-500/15 border border-emerald-400/40 rounded-2xl p-4">
                        <div>
                          <div className="text-xs font-bold uppercase tracking-wider text-emerald-300">
                            Đáp án chuẩn
                          </div>
                          <div className="text-2xl font-black text-white mt-0.5">
                            {currentQuestion.type === 'NUMERICAL'
                              ? `${currentQuestion.expectedValue ?? '—'} ${currentQuestion.numericalUnit ?? ''} (±${currentQuestion.tolerance ?? 0.01})`
                              : currentQuestion.acceptedAnswers &&
                                  currentQuestion.acceptedAnswers.length > 0
                                ? currentQuestion.acceptedAnswers.join(' / ')
                                : currentQuestion.sampleAnswer || 'Chấm theo Rubric từ khóa'}
                          </div>
                        </div>
                        <div className="text-right">
                          <div className="text-xs text-slate-400 font-bold">Tỷ lệ đúng</div>
                          <div className="text-2xl font-black text-emerald-400">
                            {answeredCount > 0
                              ? `${Math.round((view.correctAnsweredCount / answeredCount) * 100)}%`
                              : '0%'}
                          </div>
                        </div>
                      </div>

                      {view.topAnswers && view.topAnswers.length > 0 && (
                        <div className="space-y-2">
                          <div className="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Top câu trả lời phổ biến nhất
                          </div>
                          <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            {view.topAnswers.map((ans, idx) => (
                              <div
                                key={idx}
                                className={`px-4 py-2.5 rounded-xl border flex items-center justify-between gap-2 ${
                                  ans.isCorrect
                                    ? 'bg-emerald-500/15 border-emerald-400/40 text-emerald-100'
                                    : 'bg-slate-800 border-slate-700 text-slate-200'
                                }`}
                              >
                                <span className="font-bold truncate">{ans.label}</span>
                                <span className="text-xs font-black px-2 py-0.5 rounded-md bg-black/30 shrink-0">
                                  {ans.count} bạn
                                </span>
                              </div>
                            ))}
                          </div>
                        </div>
                      )}
                    </>
                  )}
                </div>
              )}
            </div>
          )}

        {session.state === 'LEADERBOARD' && (
          <div className="flex-1 flex flex-col items-center justify-center max-w-2xl w-full mx-auto gap-6">
            <div className="flex items-center gap-3">
              <Trophy className="w-9 h-9 text-amber-400" />
              <h2 className="text-3xl font-black">
                {session.gameMode === 'TEAM' ? 'Bảng xếp hạng Đội (Điểm TB)' : 'Bảng xếp hạng Top 5'}
              </h2>
            </div>

            {session.gameMode === 'TEAM' && view.teamLeaderboard && view.teamLeaderboard.length > 0 ? (
              <div className="w-full space-y-3">
                {view.teamLeaderboard.map((t, idx) => (
                  <div
                    key={t.teamName}
                    className={`rounded-2xl px-5 py-4 flex items-center justify-between border ${
                      idx === 0
                        ? 'bg-amber-400/15 border-amber-400/50'
                        : 'bg-slate-900 border-slate-800'
                    }`}
                  >
                    <div className="flex items-center gap-4">
                      <span className="w-9 h-9 rounded-xl bg-slate-800 flex items-center justify-center font-black text-lg">
                        #{t.rank}
                      </span>
                      <div>
                        <div className="font-bold text-lg">{t.teamName}</div>
                        <div className="text-xs text-slate-400">
                          {t.memberCount} thành viên • Tổng {t.totalScore.toLocaleString('vi-VN')} đ
                        </div>
                      </div>
                    </div>
                    <div className="text-2xl font-black text-emerald-400">
                      {t.avgScore.toLocaleString('vi-VN')} <span className="text-xs text-slate-400">TB</span>
                    </div>
                  </div>
                ))}
              </div>
            ) : (
              <div className="w-full space-y-3">
                {players.slice(0, 5).map((p, idx) => (
                  <div
                    key={p.id}
                    className={`rounded-2xl px-5 py-4 flex items-center justify-between border ${
                      idx === 0
                        ? 'bg-amber-400/15 border-amber-400/50'
                        : 'bg-slate-900 border-slate-800'
                    }`}
                  >
                    <div className="flex items-center gap-4">
                      <span className="w-9 h-9 rounded-xl bg-slate-800 flex items-center justify-center font-black text-lg">
                        #{p.rank}
                      </span>
                      <GameAvatarBadge avatarId={p.avatarId} streak={p.streak} size="sm" />
                      <div>
                        <div className="font-bold text-lg">{p.nickname}</div>
                        {p.streak >= 2 && (
                          <div className="text-xs text-amber-300 font-bold flex items-center gap-1">
                            <Flame className="w-3.5 h-3.5" /> Chuỗi {p.streak} câu đúng
                          </div>
                        )}
                      </div>
                    </div>
                    <div className="text-2xl font-black text-emerald-400">
                      {p.score.toLocaleString('vi-VN')}
                    </div>
                  </div>
                ))}
              </div>
            )}

            <button
              type="button"
              onClick={() => void handleNext()}
              className="px-8 py-4 rounded-2xl bg-indigo-500 hover:bg-indigo-400 font-black text-lg flex items-center gap-2 shadow-xl"
            >
              Câu tiếp theo (Space) <ArrowRight className="w-5 h-5" />
            </button>
          </div>
        )}

        {session.state === 'ENDED' && (
          <div className="flex-1 flex flex-col items-center gap-6 max-w-5xl w-full mx-auto py-2">
            <div className="text-center">
              <Award className="w-12 h-12 text-amber-400 mx-auto mb-1.5" />
              <h2 className="text-3xl sm:text-4xl font-black">Bục Vinh Danh Chung Cuộc</h2>
              <p className="text-slate-400 text-sm mt-1">
                Tổng kết {session.totalQuestions} câu hỏi • {players.length} người chơi
              </p>
            </div>

            {/* Post-game view tabs */}
            <div className="flex flex-wrap items-center justify-center gap-2">
              <button
                type="button"
                onClick={() => setEndedTab('PODIUM')}
                className={`px-4 py-2 rounded-xl text-xs font-black flex items-center gap-1.5 transition ${
                  endedTab === 'PODIUM'
                    ? 'bg-amber-400 text-slate-950'
                    : 'bg-slate-800 text-slate-300 hover:bg-slate-700'
                }`}
              >
                <Trophy className="w-4 h-4" /> Top 3 Vinh Danh
              </button>
              <button
                type="button"
                onClick={() => setEndedTab('LEADERBOARD')}
                className={`px-4 py-2 rounded-xl text-xs font-black flex items-center gap-1.5 transition ${
                  endedTab === 'LEADERBOARD'
                    ? 'bg-indigo-500 text-white'
                    : 'bg-slate-800 text-slate-300 hover:bg-slate-700'
                }`}
              >
                <Users className="w-4 h-4" /> Toàn bộ Xếp hạng ({players.length})
              </button>
              <button
                type="button"
                onClick={() => setEndedTab('QUESTION_STATS')}
                className={`px-4 py-2 rounded-xl text-xs font-black flex items-center gap-1.5 transition ${
                  endedTab === 'QUESTION_STATS'
                    ? 'bg-emerald-500 text-slate-950'
                    : 'bg-slate-800 text-slate-300 hover:bg-slate-700'
                }`}
              >
                <BarChart3 className="w-4 h-4" /> Phân tích Câu sai &amp; Chữa bài
              </button>
            </div>

            {endedTab === 'PODIUM' && (
              <>
                {session.gameMode === 'TEAM' &&
                view.teamLeaderboard &&
                view.teamLeaderboard.length > 0 ? (
                  <div className="grid grid-cols-3 gap-4 items-end w-full max-w-2xl pt-4">
                    {[view.teamLeaderboard[1], view.teamLeaderboard[0], view.teamLeaderboard[2]].map(
                      (t, slot) => {
                        const place = slot === 0 ? 2 : slot === 1 ? 1 : 3;
                        const visible =
                          (place === 3 && podiumStep >= 1) ||
                          (place === 2 && podiumStep >= 2) ||
                          (place === 1 && podiumStep >= 3);
                        const height = place === 1 ? 'h-48' : place === 2 ? 'h-36' : 'h-28';
                        const color =
                          place === 1
                            ? 'from-amber-400 to-yellow-500 text-slate-950'
                            : place === 2
                              ? 'from-slate-300 to-slate-400 text-slate-950'
                              : 'from-orange-600 to-amber-700 text-white';
                        return (
                          <div
                            key={place}
                            className={`flex flex-col items-center transition-all duration-700 ${
                              visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'
                            }`}
                          >
                            {t ? (
                              <>
                                {place === 1 && <span className="text-3xl mb-1 animate-bounce">👑</span>}
                                <div className="font-black text-lg text-center truncate max-w-full">
                                  {t.teamName}
                                </div>
                                <div className="text-sm font-bold text-emerald-400 mb-2">
                                  {t.avgScore.toLocaleString('vi-VN')} TB ({t.memberCount} TV)
                                </div>
                              </>
                            ) : (
                              <div className="text-slate-600 text-sm mb-2">—</div>
                            )}
                            <div
                              className={`w-full ${height} rounded-t-3xl bg-gradient-to-b ${color} flex items-center justify-center text-4xl font-black shadow-2xl`}
                            >
                              #{place}
                            </div>
                          </div>
                        );
                      },
                    )}
                  </div>
                ) : (
                  <div className="grid grid-cols-3 gap-4 items-end w-full max-w-2xl pt-4">
                    {[players[1], players[0], players[2]].map((p, slot) => {
                      const place = slot === 0 ? 2 : slot === 1 ? 1 : 3;
                      const visible =
                        (place === 3 && podiumStep >= 1) ||
                        (place === 2 && podiumStep >= 2) ||
                        (place === 1 && podiumStep >= 3);
                      const height = place === 1 ? 'h-48' : place === 2 ? 'h-36' : 'h-28';
                      const color =
                        place === 1
                          ? 'from-amber-400 to-yellow-500 text-slate-950'
                          : place === 2
                            ? 'from-slate-300 to-slate-400 text-slate-950'
                            : 'from-orange-600 to-amber-700 text-white';
                      return (
                        <div
                          key={place}
                          className={`flex flex-col items-center transition-all duration-700 ${
                            visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'
                          }`}
                        >
                          {p ? (
                            <div className="flex flex-col items-center mb-2">
                              {place === 1 && (
                                <span className="text-3xl mb-1 animate-bounce">👑</span>
                              )}
                              <GameAvatarBadge avatarId={p.avatarId} streak={p.streak} size="md" />
                              <div className="font-black text-lg text-center truncate max-w-full mt-1.5">
                                {p.nickname}
                              </div>
                              {p.studentCode && (
                                <div className="text-[11px] font-mono text-indigo-300">
                                  {p.studentCode}
                                </div>
                              )}
                              <div className="text-sm font-bold text-emerald-400">
                                {p.score.toLocaleString('vi-VN')} đ
                              </div>
                            </div>
                          ) : (
                            <div className="text-slate-600 text-sm mb-2">—</div>
                          )}
                          <div
                            className={`w-full ${height} rounded-t-3xl bg-gradient-to-b ${color} flex items-center justify-center text-4xl font-black shadow-2xl`}
                          >
                            #{place}
                          </div>
                        </div>
                      );
                    })}
                  </div>
                )}
              </>
            )}

            {endedTab === 'LEADERBOARD' && (
              <div className="w-full max-w-3xl bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden max-h-[420px] overflow-y-auto">
                <table className="w-full text-left text-sm">
                  <thead className="bg-slate-800/80 text-xs uppercase text-slate-400 sticky top-0">
                    <tr>
                      <th className="px-4 py-3">Hạng</th>
                      <th className="px-4 py-3">Người chơi</th>
                      <th className="px-4 py-3">MSSV / Đội</th>
                      <th className="px-4 py-3 text-center">Câu đúng</th>
                      <th className="px-4 py-3 text-right">Tổng điểm</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-800">
                    {players.map((p) => (
                      <tr key={p.id} className="hover:bg-slate-800/40">
                        <td className="px-4 py-3 font-black text-amber-300">#{p.rank}</td>
                        <td className="px-4 py-3 font-bold flex items-center gap-2.5">
                          <GameAvatarBadge avatarId={p.avatarId} size="sm" />
                          <span>{p.nickname}</span>
                        </td>
                        <td className="px-4 py-3 text-xs text-slate-300">
                          {p.studentCode || '—'} {p.teamName ? `• ${p.teamName}` : ''}
                        </td>
                        <td className="px-4 py-3 text-center font-bold">
                          {p.correctCount} / {session.totalQuestions}
                        </td>
                        <td className="px-4 py-3 text-right font-black text-emerald-400">
                          {p.score.toLocaleString('vi-VN')}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}

            {endedTab === 'QUESTION_STATS' && (
              <div className="w-full max-w-4xl space-y-2.5 max-h-[420px] overflow-y-auto pr-1">
                {(!view.questionStats || view.questionStats.length === 0) ? (
                  <div className="p-6 rounded-2xl bg-slate-900 border border-slate-800 text-center text-slate-400 text-sm">
                    Chưa có dữ liệu thống kê câu trả lời.
                  </div>
                ) : (
                  [...view.questionStats]
                    .sort((a, b) => a.accuracyPct - b.accuracyPct)
                    .map((qs) => {
                      const isHard = qs.totalAnswered > 0 && qs.accuracyPct < 50;
                      return (
                        <div
                          key={qs.questionIndex}
                          className={`p-4 rounded-2xl border flex flex-wrap items-center justify-between gap-4 ${
                            isHard
                              ? 'bg-rose-500/10 border-rose-500/40'
                              : 'bg-slate-900 border-slate-800'
                          }`}
                        >
                          <div className="flex-1 min-w-[220px]">
                            <div className="flex items-center gap-2 text-xs font-bold mb-1">
                              <span className="px-2 py-0.5 rounded bg-slate-800 text-indigo-300">
                                Câu #{qs.questionIndex + 1}
                              </span>
                              {isHard && (
                                <span className="px-2 py-0.5 rounded bg-rose-500/25 text-rose-300 flex items-center gap-1">
                                  <AlertTriangle className="w-3 h-3" /> Nên chữa kỹ câu này
                                </span>
                              )}
                              <span className="text-slate-400 flex items-center gap-1">
                                <Clock className="w-3 h-3" /> TB{' '}
                                {Math.round((qs.avgResponseMs / 1000) * 10) / 10}s
                              </span>
                            </div>
                            <div className="font-bold text-sm sm:text-base text-white">
                              {qs.content}
                            </div>
                          </div>
                          <div className="text-right shrink-0">
                            <div
                              className={`text-2xl font-black ${
                                isHard ? 'text-rose-400' : 'text-emerald-400'
                              }`}
                            >
                              {qs.accuracyPct}% đúng
                            </div>
                            <div className="text-xs text-slate-400">
                              {qs.correctCount} / {qs.totalAnswered} lượt trả lời
                            </div>
                          </div>
                        </div>
                      );
                    })
                )}
              </div>
            )}

            {/* Action Buttons Footer */}
            <div className="flex flex-wrap items-center justify-center gap-2.5 pt-2">
              <button
                type="button"
                onClick={() => void handleExportExcel()}
                className="px-5 py-3 rounded-2xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-sm flex items-center gap-2 shadow-lg"
              >
                <Download className="w-4 h-4" /> Xuất Excel (.xlsx)
              </button>

              {isLoggedInInstructor && players.length > 0 && (
                <button
                  type="button"
                  onClick={() => void openAwardClassPointsModal()}
                  className="px-5 py-3 rounded-2xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-black text-sm flex items-center gap-2 shadow-lg"
                >
                  <Gift className="w-4 h-4" /> Cộng điểm vào Sổ Điểm Lớp
                </button>
              )}

              <button
                type="button"
                disabled={replaying}
                onClick={() => void handleReplay()}
                className="px-5 py-3 rounded-2xl bg-violet-600 hover:bg-violet-500 text-white font-bold text-sm flex items-center gap-2 shadow-lg disabled:opacity-50"
              >
                <RotateCcw className="w-4 h-4" />
                {replaying ? 'Đang mở phòng mới...' : 'Chơi lại (Cấp PIN mới)'}
              </button>

              <Link
                to={backPath}
                className="px-5 py-3 rounded-2xl bg-slate-800 hover:bg-slate-700 font-bold text-sm"
              >
                Quay về Studio
              </Link>
            </div>
          </div>
        )}
      </main>

      {/* MODAL: AWARD CLASS POINTS */}
      {awardModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 text-slate-900">
          <div className="bg-white rounded-3xl max-w-lg w-full max-h-[88dvh] flex flex-col shadow-2xl overflow-hidden">
            <div className="px-5 py-3.5 bg-gradient-to-r from-amber-500 to-orange-500 text-slate-950 flex items-center justify-between">
              <div className="font-black text-base flex items-center gap-2">
                <Gift className="w-5 h-5" /> Cộng điểm thưởng Kahoot vào Sổ Điểm Lớp
              </div>
              <button
                type="button"
                onClick={() => setAwardModalOpen(false)}
                className="p-1 rounded-xl hover:bg-black/10"
              >
                <X className="w-5 h-5" />
              </button>
            </div>
            <div className="p-5 overflow-y-auto space-y-4 text-xs">
              {loadingClasses ? (
                <div className="p-6 text-center text-slate-500">Đang tải danh sách lớp cố định...</div>
              ) : fixedClasses.length === 0 ? (
                <div className="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 space-y-2">
                  <p className="font-bold">
                    Bạn chưa có Lớp cố định nào trong Sổ Điểm Lớp (hoặc đang dùng tài khoản Demo).
                  </p>
                  <p>
                    Hãy đăng nhập Tài khoản Giảng viên chính thức và tạo Lớp học trong Tab 7 → Sổ Điểm Lớp (hoặc Tab 8 Điểm danh QR) để lưu điểm tích lũy cả học kỳ.
                  </p>
                </div>
              ) : (
                <>
                  <div>
                    <label className="block font-bold uppercase text-slate-500 mb-1">
                      Chọn Lớp học phần nhận điểm
                    </label>
                    <select
                      value={awardClassId}
                      onChange={(e) => setAwardClassId(e.target.value)}
                      className="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold"
                    >
                      {fixedClasses.map((cls) => (
                        <option key={cls.id} value={cls.id}>
                          {cls.classCode ? `${cls.classCode} — ` : ''}
                          {cls.title} ({cls.studentCount} SV)
                        </option>
                      ))}
                    </select>
                  </div>

                  <div>
                    <label className="block font-bold uppercase text-slate-500 mb-1.5">
                      Nhóm sinh viên được thưởng
                    </label>
                    <div className="grid grid-cols-2 gap-2">
                      {[
                        { id: 'TOP3', label: '🏆 Top 3 dẫn đầu (x2 / x1.5 / x1)' },
                        { id: 'TOP5', label: '⭐ Top 5 xuất sắc nhất' },
                        { id: 'TOP10', label: '🔥 Top 10 bảng xếp hạng' },
                        { id: 'ACCURACY_50', label: '✅ Đạt từ 50% câu đúng trở lên' },
                      ].map((opt) => (
                        <button
                          key={opt.id}
                          type="button"
                          onClick={() => setAwardPreset(opt.id as typeof awardPreset)}
                          className={`p-2.5 rounded-xl border font-bold text-left transition ${
                            awardPreset === opt.id
                              ? 'bg-indigo-600 text-white border-indigo-600'
                              : 'bg-slate-50 text-slate-700 border-slate-200'
                          }`}
                        >
                          {opt.label}
                        </button>
                      ))}
                    </div>
                  </div>

                  <div className="grid grid-cols-2 gap-3">
                    <div>
                      <label className="block font-bold uppercase text-slate-500 mb-1">
                        Mức điểm cơ sở (+)
                      </label>
                      <input
                        type="number"
                        step="0.5"
                        min={0.5}
                        max={10}
                        value={awardBasePoints}
                        onChange={(e) =>
                          setAwardBasePoints(Math.max(0.5, Number(e.target.value) || 1))
                        }
                        className="w-full px-3 py-2 rounded-xl border border-slate-300 font-black"
                      />
                    </div>
                    <div>
                      <label className="block font-bold uppercase text-slate-500 mb-1">
                        Ghi chú lý do
                      </label>
                      <input
                        type="text"
                        value={awardReason}
                        onChange={(e) => setAwardReason(e.target.value)}
                        className="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold"
                      />
                    </div>
                  </div>

                  <div className="rounded-2xl bg-slate-50 border border-slate-200 p-3 max-h-40 overflow-y-auto space-y-1">
                    <div className="font-bold text-indigo-800 mb-1">
                      Danh sách sẽ cộng điểm ({awardPreviewEntries.length} bạn):
                    </div>
                    {awardPreviewEntries.map((ent, idx) => (
                      <div key={idx} className="flex items-center justify-between text-xs py-0.5">
                        <span className="truncate font-semibold">
                          {ent.studentName}{' '}
                          <span className="text-slate-400 font-mono">({ent.studentCode})</span>
                        </span>
                        <span className="font-black text-emerald-700 shrink-0">
                          +{ent.points} đ
                        </span>
                      </div>
                    ))}
                  </div>
                </>
              )}

              {awardResultMsg && (
                <div className="p-3 rounded-xl bg-emerald-50 border border-emerald-200 font-bold text-emerald-900">
                  {awardResultMsg}
                </div>
              )}
            </div>
            <div className="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
              <button
                type="button"
                onClick={() => setAwardModalOpen(false)}
                className="px-4 py-2 rounded-xl font-bold text-xs text-slate-600"
              >
                Đóng
              </button>
              {fixedClasses.length > 0 && (
                <button
                  type="button"
                  disabled={awardSubmitting || awardPreviewEntries.length === 0}
                  onClick={() => void handleConfirmAwardPoints()}
                  className="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs disabled:opacity-40"
                >
                  {awardSubmitting
                    ? 'Đang ghi sổ...'
                    : `Xác nhận cộng điểm (${awardPreviewEntries.length} SV)`}
                </button>
              )}
            </div>
          </div>
        </div>
      )}

      {showQrCardScanner && (
        <Suspense fallback={null}>
          <QrVotingScannerModal
            open={showQrCardScanner}
            onClose={() => setShowQrCardScanner(false)}
            mode="GAME"
            questionTitle={
              view.currentQuestion?.content?.replace(/<[^>]+>/g, ' ') ||
              `Câu ${session.currentQIndex + 1} — ${session.title}`
            }
            optionLabels={(['A', 'B', 'C', 'D'] as const).map((ltr, idx) => ({
              key: ltr,
              id: view.currentQuestion?.options?.[idx]?.id ?? ltr,
              text:
                view.currentQuestion?.options?.[idx]?.text?.replace(/<[^>]+>/g, ' ') ??
                `Phương án ${ltr}`,
            }))}
            onSubmitBatch={async (cards) => {
              const opts = view.currentQuestion?.options ?? [];
              let submitted = 0;
              for (const c of cards) {
                const idx = ['A', 'B', 'C', 'D'].indexOf(c.choice);
                const targetOpt = opts[idx];
                if (!targetOpt) continue;
                let playerId = qrCardPlayersRef.current[c.cardNumber];
                if (!playerId) {
                  const joined = await joinLiveGame({
                    gamePin: session.gamePin,
                    nickname: c.studentName,
                    studentCode: `QR${String(c.cardNumber).padStart(2, '0')}`,
                  });
                  if (joined.ok && joined.playerId) {
                    playerId = joined.playerId;
                    qrCardPlayersRef.current[c.cardNumber] = playerId;
                  }
                }
                if (!playerId) continue;
                const ans = await submitGameAnswer({
                  sessionId: session.id,
                  playerId,
                  questionIndex: session.currentQIndex,
                  answerPayload: targetOpt.id,
                });
                if (ans.ok) submitted += 1;
              }
              await loadHostView();
              return {
                ok: submitted > 0,
                submittedCount: submitted,
                message:
                  submitted > 0
                    ? `Đã ghi nhận ${submitted} đáp án thẻ QR vào Live Game!`
                    : 'Chưa ghi nhận được đáp án (đảm bảo game đang ở trạng thái Câu hỏi đang mở).',
              };
            }}
          />
        </Suspense>
      )}

      <Suspense fallback={null}>
        <TeacherStageToolbar />
      </Suspense>
    </div>
  );
};

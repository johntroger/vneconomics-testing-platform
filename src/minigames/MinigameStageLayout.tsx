import React, { Suspense, useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { Link, useNavigate, useParams, useSearchParams } from 'react-router-dom';
import {
  ArrowLeft,
  BookOpen,
  ChevronDown,
  Download,
  Eye,
  Maximize2,
  Minimize2,
  Palette,
  RotateCcw,
  Search,
  UserX,
  Volume2,
  VolumeX,
} from 'lucide-react';
import { ConfettiBurst } from '../components/game/ConfettiBurst';
import { GameAvatarBadge } from '../components/game/GameAvatarBadge';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { RelatedInternalLinks } from '../components/common/RelatedInternalLinks';
import { useExamPlatform } from '../context/ExamContext';
import { useTranslation } from '../i18n';
import { getStoredAdminToken } from '../services/apiClient';
import { deleteClassPointEntry, recordClassPoints } from '../services/classPointsApi';
import type { AddPointsEntryInput } from '../types/classPoints';
import type { Question } from '../types/exam';
import {
  evaluateFormula,
  generateSeedVarsForQuestion,
  interpolateText,
} from '../utils/dynamicQuestionEngine';
import {
  playBalloonPop,
  playWheelTick,
  playWinnerFanfare,
  unlockGameAudio,
} from '../utils/gameAudio';
import { MinigameErrorBoundary } from './MinigameErrorBoundary';
import { PointAwardModal } from './PointAwardModal';
import { getLocalizedMinigameName } from './minigameI18n';
import { MINIGAME_REGISTRY } from './registry';
import {
  cryptoRandomInt,
  exportMinigameHistoryXlsx,
  readMinigameStore,
  subscribeMinigameSync,
  writeMinigameStore,
} from './rosterStorage';
import { MinigameStageContext, PACE_META, type PaceMode } from './stageContext';
import type { MinigameStateStore, RosterStudent, StageTheme } from './types';

const THEME_CLASSES: Record<StageTheme, string> = {
  NEON: 'bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-950 text-white',
  SUNNY: 'bg-gradient-to-br from-sky-50 via-amber-50 to-indigo-50 text-slate-900',
  GOLD: 'bg-gradient-to-br from-slate-950 via-slate-900 to-amber-950 text-amber-50',
};

type VoiceLangMode = 'OFF' | 'VI' | 'EN';

let activeTtsAudio: HTMLAudioElement | null = null;

function pickBestVoice(voices: SpeechSynthesisVoice[], lang: 'VI' | 'EN'): SpeechSynthesisVoice | undefined {
  if (lang === 'VI') {
    const viList = voices.filter(
      (v) =>
        v.lang.toLowerCase().startsWith('vi') ||
        /vietnam|hoaimy|namminh|tiếng việt/i.test(v.name),
    );
    // Prefer natural/online/Google Vietnamese voices
    return (
      viList.find((v) => /natural|online|google/i.test(v.name)) ??
      viList[0]
    );
  }
  const enList = voices.filter((v) => v.lang.toLowerCase().startsWith('en'));
  return enList.find((v) => /natural|online|google/i.test(v.name)) ?? enList[0];
}

function playCloudTtsAudio(text: string, tl: 'vi' | 'en'): Promise<boolean> {
  return new Promise((resolve) => {
    try {
      if (activeTtsAudio) {
        activeTtsAudio.pause();
        activeTtsAudio = null;
      }
      const url = `https://translate.googleapis.com/translate_tts?client=gtx&ie=UTF-8&tl=${tl}&q=${encodeURIComponent(text.slice(0, 180))}`;
      const audio = new Audio(url);
      audio.setAttribute('referrerpolicy', 'no-referrer');
      activeTtsAudio = audio;
      audio.onended = () => resolve(true);
      audio.onerror = () => resolve(false);
      void audio.play().then(
        () => {},
        () => resolve(false),
      );
    } catch {
      resolve(false);
    }
  });
}

function speakStudentNames(name: string, lang: VoiceLangMode): void {
  if (lang === 'OFF') return;
  const text = lang === 'EN' ? `It's your turn, ${name}!` : `Xin mời bạn ${name}`;
  try {
    if (typeof window === 'undefined') return;
    if (activeTtsAudio) {
      activeTtsAudio.pause();
      activeTtsAudio = null;
    }
    if ('speechSynthesis' in window) {
      window.speechSynthesis.cancel();
      const voices = window.speechSynthesis.getVoices();
      const matched = pickBestVoice(voices, lang);
      if (matched) {
        const utter = new SpeechSynthesisUtterance(text);
        utter.voice = matched;
        utter.lang = matched.lang;
        utter.rate = 1.0;
        window.speechSynthesis.speak(utter);
        return;
      }
    }
    // No local Vietnamese/English voice installed on OS -> use native Google TTS audio
    // so Vietnamese is NEVER spoken with a broken English accent!
    void playCloudTtsAudio(text, lang === 'EN' ? 'en' : 'vi');
  } catch {
    // Graceful fallback when TTS unsupported
  }
}

export const MinigameStageLayout: React.FC = () => {
  const { tx, isVi } = useTranslation();
  const { gameId } = useParams<{ gameId: string }>();
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const isFromAdmin = searchParams.get('from') === 'admin';
  const backUrl = isFromAdmin
    ? '/admin?tab=LIVE_GAME&sub=MINIGAME'
    : '/minigame';
  const plugin = useMemo(
    () => MINIGAME_REGISTRY.find((g) => g.id === gameId) ?? MINIGAME_REGISTRY[0],
    [gameId],
  );

  const { courses, questions } = useExamPlatform();
  const isInstructor = Boolean(getStoredAdminToken());

  const [store, setStore] = useState<MinigameStateStore>(() => readMinigameStore());
  const [theme, setTheme] = useState<StageTheme>('NEON');
  const [paceMode, setPaceMode] = useState<PaceMode>('NORMAL');
  const [render3D, setRender3D] = useState(false);
  const [muted, setMuted] = useState(false);
  const [voiceMode, setVoiceMode] = useState<VoiceLangMode>('OFF');
  const [plotTwistEnabled, setPlotTwistEnabled] = useState(false);
  const [switcherOpen, setSwitcherOpen] = useState(false);
  const [switcherQuery, setSwitcherQuery] = useState('');
  const [twistOverlay, setTwistOverlay] = useState<{
    stage: 'FAKE' | 'WAIT' | 'ROLL';
    name: string;
  } | null>(null);
  const [wasTwistedReveal, setWasTwistedReveal] = useState(false);
  const twistTimersRef = useRef<number[]>([]);
  const [isFullscreen, setIsFullscreen] = useState(false);
  const [pickCount, setPickCountState] = useState<number>(1);
  const [winners, setWinners] = useState<RosterStudent[]>([]);
  const [pointModalOpen, setPointModalOpen] = useState(false);
  const [confetti, setConfetti] = useState(false);
  const [pickedQuestion, setPickedQuestion] = useState<{
    question: Question;
    renderedContent: string;
    renderedOptions: Array<{ id: string; text: string; isCorrect: boolean }>;
    renderedExpected: string;
  } | null>(null);
  const [revealAnswer, setRevealAnswer] = useState(false);

  useEffect(() => {
    const unsub = subscribeMinigameSync(() => {
      setStore(readMinigameStore());
    });
    const onFs = () => setIsFullscreen(Boolean(document.fullscreenElement));
    document.addEventListener('fullscreenchange', onFs);
    return () => {
      unsub();
      document.removeEventListener('fullscreenchange', onFs);
    };
  }, []);

  const toggleFullscreen = useCallback(() => {
    if (!document.fullscreenElement) {
      void document.documentElement.requestFullscreen().catch(() => {});
    } else {
      void document.exitFullscreen().catch(() => {});
    }
  }, []);

  useEffect(() => {
    const onKey = (e: KeyboardEvent) => {
      if (e.target instanceof HTMLInputElement || e.target instanceof HTMLTextAreaElement) return;
      if (e.key === 'f' || e.key === 'F') toggleFullscreen();
      if (e.key === 'm' || e.key === 'M') setMuted((m) => !m);
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [toggleFullscreen]);

  const availableStudents = useMemo(
    () =>
      store.students.filter(
        (s) => !s.absent && (!store.excludeCalled || !s.called),
      ),
    [store.students, store.excludeCalled],
  );

  const maxPickAllowed = useMemo(() => {
    if (plugin.id === 'nguoi-ay-la-ai') return 20;
    return Math.max(1, availableStudents.length);
  }, [plugin.id, availableStudents.length]);

  const setPickCount = useCallback(
    (n: number) => {
      const safe = Math.max(1, Math.min(maxPickAllowed, Math.floor(Number.isFinite(n) ? n : 1)));
      setPickCountState(safe);
    },
    [maxPickAllowed],
  );

  // Keep pickCount clamped when availableStudents shrinks
  useEffect(() => {
    if (pickCount > maxPickAllowed) {
      setPickCountState(maxPickAllowed);
    }
  }, [pickCount, maxPickAllowed]);

  const updateStore = (next: MinigameStateStore) => {
    setStore(next);
    writeMinigameStore(next);
  };

  const clearTwistTimers = useCallback(() => {
    twistTimersRef.current.forEach((id) => window.clearTimeout(id));
    twistTimersRef.current = [];
  }, []);

  useEffect(() => {
    return () => clearTwistTimers();
  }, [clearTwistTimers]);

  const commitWinnersReveal = (pickedList: RosterStudent[], twisted: boolean) => {
    setTwistOverlay(null);
    setWasTwistedReveal(twisted);
    setWinners(pickedList);
    setPickedQuestion(null);
    setRevealAnswer(false);
    setConfetti(true);
    if (!muted) playWinnerFanfare();
    if (voiceMode !== 'OFF' && !muted) {
      const namesText = pickedList.map((s) => s.name).join(', ');
      speakStudentNames(namesText, voiceMode);
    }
    window.setTimeout(() => setConfetti(false), 3800);

    const pickedIds = new Set(pickedList.map((s) => s.id));
    const nextStudents = store.students.map((s) =>
      pickedIds.has(s.id) ? { ...s, called: true } : s,
    );
    const remainingSecretIds = (store.secretTargetIds ?? []).filter((id) => !pickedIds.has(id));
    const nowIso = new Date().toISOString();
    const pluginDisplayName = getLocalizedMinigameName(plugin.id, plugin.name);
    const newEntries = pickedList.map((student, idx) => ({
      id: `hist_${Date.now().toString(36)}_${idx}`,
      studentId: student.id,
      studentName: student.name,
      studentCode: student.studentCode,
      gameId: plugin.id,
      gameName: pluginDisplayName,
      bonusAwarded: 0,
      status: 'PICKED' as const,
      at: nowIso,
    }));
    const nextHistory = [...newEntries, ...store.history].slice(0, 500);

    updateStore({
      ...store,
      students: nextStudents,
      history: nextHistory,
      secretTargetIds: remainingSecretIds,
    });
  };

  const handlePickStudents = (rawPickedList: RosterStudent[]) => {
    if (rawPickedList.length === 0) return;
    void unlockGameAudio();
    clearTwistTimers();

    // Apply shared Secret Pre-Selection queue from Hub if enabled
    let pickedList = rawPickedList;
    if (store.secretTargetEnabled && (store.secretTargetIds?.length ?? 0) > 0) {
      const availById = new Map(availableStudents.map((s) => [s.id, s]));
      const queuedTargets = (store.secretTargetIds ?? [])
        .map((id) => availById.get(id))
        .filter((s): s is RosterStudent => Boolean(s));
      if (queuedTargets.length > 0) {
        const wantedCount = rawPickedList.length;
        const chosen = queuedTargets.slice(0, wantedCount);
        const chosenIds = new Set(chosen.map((s) => s.id));
        const fill = rawPickedList.filter((s) => !chosenIds.has(s.id));
        pickedList = [...chosen, ...fill].slice(0, wantedCount);
      }
    }

    // Universal Plot Twist ("Lật kèo") for all games except UFO (which already twists in-stage!)
    const pickedIds = new Set(pickedList.map((s) => s.id));
    const decoys = availableStudents.filter((s) => !pickedIds.has(s.id));
    if (plotTwistEnabled && plugin.id !== 'ufo-abduction' && decoys.length > 0) {
      const fake = decoys[cryptoRandomInt(decoys.length)];
      setTwistOverlay({ stage: 'FAKE', name: fake.name });
      if (!muted) playWheelTick();

      const t1 = window.setTimeout(() => {
        setTwistOverlay({ stage: 'WAIT', name: fake.name });
        if (!muted) playBalloonPop();
      }, 1000);
      twistTimersRef.current.push(t1);

      const rollCount = Math.min(5, Math.max(3, decoys.length));
      for (let i = 0; i < rollCount; i++) {
        const tRoll = window.setTimeout(() => {
          const rnd = availableStudents[cryptoRandomInt(availableStudents.length)];
          setTwistOverlay({ stage: 'ROLL', name: rnd?.name ?? fake.name });
          if (!muted) playWheelTick();
        }, 1450 + i * 180);
        twistTimersRef.current.push(tRoll);
      }

      const tFinal = window.setTimeout(() => {
        commitWinnersReveal(pickedList, true);
      }, 1450 + rollCount * 180 + 140);
      twistTimersRef.current.push(tFinal);
      return;
    }

    commitWinnersReveal(pickedList, plotTwistEnabled && plugin.id === 'ufo-abduction');
  };

  const handlePickStudent = (student: RosterStudent) => {
    handlePickStudents([student]);
  };

  const handleMarkWinnerAbsent = (targetStudent: RosterStudent) => {
    const nextStudents = store.students.map((s) =>
      s.id === targetStudent.id ? { ...s, absent: true, called: false } : s,
    );
    const nextHistory = store.history.map((h, idx) =>
      idx < 25 && h.studentId === targetStudent.id && h.status === 'PICKED'
        ? { ...h, status: 'ABSENT' as const }
        : h,
    );
    updateStore({ ...store, students: nextStudents, history: nextHistory });
    setWinners((prev) => prev.filter((w) => w.id !== targetStudent.id));
  };

  const lastServerEntryIdsRef = useRef<string[]>([]);
  const [syncNotice, setSyncNotice] = useState<string>('');
  const [syncError, setSyncError] = useState<{
    message: string;
    classId: string;
    pendingEntries: AddPointsEntryInput[];
  } | null>(null);

  const pushPointsToServer = useCallback(
    async (classId: string, entries: AddPointsEntryInput[]) => {
      if (!classId || entries.length === 0) return;
      const res = await recordClassPoints(classId, entries);
      if (res.ok && res.data) {
        lastServerEntryIdsRef.current = res.data.entries.map((e) => e.id);
        setSyncError(null);
        setSyncNotice(
          tx({
            vi: `☁️ Đã lưu vào Sổ Lớp (${res.data.addedCount} lượt)`,
            en: `☁️ Saved to Class Gradebook (${res.data.addedCount} entries)`,
            zh: `☁️ 已同步至班级成绩册（新增 ${res.data.addedCount} 条）`,
          }),
        );
        window.setTimeout(() => setSyncNotice(''), 2600);
      } else {
        const msg =
          res.status === 401 || res.status === 403
            ? tx({
                vi: 'Phiên tài khoản chính đã hết hạn — hãy đăng nhập lại ở trang Giảng viên để lưu điểm vào Sổ Lớp.',
                en: 'Official instructor session expired — please sign in again in the Instructor Portal to save points.',
                zh: '正式教师登录状态已过期——请前往教师后台重新登录以保存班级积分。',
              })
            : res.error ||
              tx({
                vi: 'Mất kết nối máy chủ khi lưu điểm vào Sổ Lớp.',
                en: 'Lost server connection while saving points to the Class Gradebook.',
                zh: '保存积分到班级成绩册时服务器连接中断。',
              });
        setSyncError({ message: msg, classId, pendingEntries: entries });
      }
    },
    [tx],
  );

  const handleApplyPoints = (
    studentIds: string[],
    deltaBonus: number,
    deltaPenalty: number,
    reason?: string,
  ) => {
    const idSet = new Set(studentIds);
    const affected = store.students.filter((s) => idSet.has(s.id));
    const nextStudents = store.students.map((s) => {
      if (!idSet.has(s.id)) return s;
      return {
        ...s,
        bonusPoints: Math.max(0, Math.round((s.bonusPoints + deltaBonus) * 100) / 100),
        penaltyPoints: Math.max(0, Math.round(((s.penaltyPoints ?? 0) + deltaPenalty) * 100) / 100),
      };
    });
    const netDelta = deltaBonus - deltaPenalty;
    const nextHistory = store.history.map((h, idx) =>
      idx < 25 && idSet.has(h.studentId) && h.status === 'PICKED'
        ? { ...h, bonusAwarded: Math.round((h.bonusAwarded + netDelta) * 100) / 100 }
        : h,
    );
    updateStore({ ...store, students: nextStudents, history: nextHistory });

    // Sync to Server Fixed Class Ledger when a fixed class is active
    const activeClassId = store.activeFixedClassId;
    if (activeClassId && affected.length > 0) {
      if (deltaBonus < 0 || deltaPenalty < 0) {
        // Undo last recorded server entries
        const idsToDelete = [...lastServerEntryIdsRef.current];
        lastServerEntryIdsRef.current = [];
        if (idsToDelete.length > 0) {
          void Promise.all(idsToDelete.map((eid) => deleteClassPointEntry(eid))).then(() => {
            setSyncNotice(
              tx({
                vi: '↩️ Đã hoàn tác trên Sổ Lớp',
                en: '↩️ Undone in Class Gradebook',
                zh: '↩️ 已在班级成绩册中撤销',
              }),
            );
            window.setTimeout(() => setSyncNotice(''), 2400);
          });
        }
      } else if (deltaBonus > 0 || deltaPenalty > 0) {
        const pointType = deltaBonus > 0 ? 'REWARD' : 'PENALTY';
        const pts = deltaBonus > 0 ? deltaBonus : deltaPenalty;
        const entries: AddPointsEntryInput[] = affected.map((stu) => ({
          studentCode: stu.studentCode || stu.id,
          studentName: stu.name,
          pointType,
          points: pts,
          reason:
            reason ||
            (pointType === 'REWARD'
              ? tx({ vi: 'Cộng điểm Minigame', en: 'Minigame Bonus', zh: '小游戏加分' })
              : tx({ vi: 'Trừ điểm Minigame', en: 'Minigame Penalty', zh: '小游戏扣分' })),
          sourceType: 'MINIGAME',
          sourceId: plugin.id,
          sourceTitle: getLocalizedMinigameName(plugin.id, plugin.name),
        }));
        void pushPointsToServer(activeClassId, entries);
      }
    }
  };

  const handleResetCalls = () => {
    const nextStudents = store.students.map((s) => ({
      ...s,
      called: false,
      absent: false,
    }));
    updateStore({ ...store, students: nextStudents });
  };

  const handleOpenBankQuestion = () => {
    if (!isInstructor || questions.length === 0) return;
    const pool = store.courseId
      ? questions.filter((q) => q.courseId === store.courseId)
      : questions;
    const activePool = pool.length > 0 ? pool : questions;
    const q = activePool[cryptoRandomInt(activePool.length)];
    const vars = generateSeedVarsForQuestion(q, 'MINIGAME_STAGE', String(Date.now()));
    const renderedContent = interpolateText(q.content, vars);
    const renderedOptions = (q.options ?? []).map((o) => ({
      id: o.id,
      text: interpolateText(o.text, vars),
      isCorrect: (q.correctOptionIds ?? []).includes(o.id),
    }));
    let renderedExpected = '';
    if (q.type === 'NUMERICAL' && q.numericalFormula) {
      const val = Math.round(evaluateFormula(q.numericalFormula, vars) * 1000) / 1000;
      renderedExpected = `${val} ${q.numericalUnit ?? ''}`.trim();
    } else if (q.type === 'TRUE_FALSE' && q.trueFalseItems) {
      renderedExpected = q.trueFalseItems
        .map(
          (it, idx) =>
            `${idx + 1}. ${interpolateText(it.statement, vars)} → ${
              it.answer
                ? tx({ vi: 'ĐÚNG', en: 'TRUE', zh: '正确' })
                : tx({ vi: 'SAI', en: 'FALSE', zh: '错误' })
            }`,
        )
        .join(' | ');
    } else if (q.sampleAnswer) {
      renderedExpected = interpolateText(q.sampleAnswer, vars);
    }
    setPickedQuestion({ question: q, renderedContent, renderedOptions, renderedExpected });
    setRevealAnswer(false);
  };

  const GameComponent = plugin.component;
  const localizedPluginName = getLocalizedMinigameName(plugin.id, plugin.name);

  return (
    <div className={`min-h-screen flex flex-col transition-colors duration-300 ${THEME_CLASSES[theme]}`}>
      <ConfettiBurst active={confetti} />

      {/* Top Stage Bar */}
      {syncError && (
        <div className="px-4 py-2 bg-rose-600 text-white text-xs font-bold flex flex-wrap items-center justify-between gap-2">
          <span>⚠️ {syncError.message}</span>
          <div className="flex items-center gap-2">
            <button
              type="button"
              onClick={() => void pushPointsToServer(syncError.classId, syncError.pendingEntries)}
              className="px-3 py-1 rounded-lg bg-white text-rose-700 font-extrabold hover:bg-rose-50"
            >
              {tx({ vi: 'Thử lưu lại', en: 'Retry Save', zh: '重新保存' })}
            </button>
            <button
              type="button"
              onClick={() => setSyncError(null)}
              className="px-2 py-1 rounded-lg bg-rose-700 hover:bg-rose-800"
            >
              {tx({ vi: 'Đóng', en: 'Dismiss', zh: '关闭' })}
            </button>
          </div>
        </div>
      )}
      <header className="px-4 sm:px-6 py-3 border-b border-white/10 backdrop-blur-md bg-black/15 flex flex-wrap items-center justify-between gap-3">
        <div className="flex items-center gap-3 min-w-0">
          <Link
            to={backUrl}
            className="p-2 rounded-xl bg-white/10 hover:bg-white/20 transition shrink-0 flex items-center gap-1.5 text-xs font-bold"
            title={tx({
              vi: 'Quay về Danh sách Minigame',
              en: 'Back to Minigame Hub',
              zh: '返回小游戏大厅',
            })}
          >
            <ArrowLeft className="w-4 h-4" />
            <span className="hidden sm:inline">
              {tx({ vi: 'Danh sách Game', en: 'All Games', zh: '游戏列表' })}
            </span>
          </Link>
          <div className="min-w-0">
            <div className="text-[11px] font-bold uppercase tracking-wider opacity-85 flex items-center gap-2 flex-wrap">
              <span className="truncate">
                {store.activePresetName} •{' '}
                {tx({
                  vi: `Còn ${availableStudents.length}/${store.students.length} học sinh`,
                  en: `${availableStudents.length}/${store.students.length} remaining`,
                  zh: `剩余 ${availableStudents.length}/${store.students.length} 人`,
                })}
              </span>
              {store.activeFixedClassId ? (
                <span className="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/25 border border-emerald-400/50 text-emerald-200 normal-case">
                  🏫 {tx({ vi: 'Đang tích điểm:', en: 'Tracking:', zh: '计分中：' })}{' '}
                  {store.activeFixedClassTitle || store.activePresetName}
                </span>
              ) : (
                <span className="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/10 border border-white/15 opacity-80 normal-case">
                  🎮 {tx({ vi: 'Chơi tự do', en: 'Free Play', zh: '自由模式' })}
                </span>
              )}
              {syncNotice && (
                <span className="px-2 py-0.5 rounded-full text-[10px] font-black bg-sky-500/25 border border-sky-400/50 text-sky-100 normal-case">
                  {syncNotice}
                </span>
              )}
            </div>
            <div className="relative">
              <button
                type="button"
                onClick={() => {
                  setSwitcherOpen((o) => !o);
                  setSwitcherQuery('');
                }}
                className="font-black text-base sm:text-lg flex items-center gap-1.5 hover:text-amber-300 transition text-left"
                title={tx({
                  vi: 'Bấm để đổi nhanh sang trò chơi khác (giữ nguyên danh sách & lịch sử)',
                  en: 'Switch to another game immediately (keeps current roster & history)',
                  zh: '点击快速切换其他小游戏（保留当前名单与记录）',
                })}
              >
                <span>{plugin.icon}</span>
                <span className="truncate max-w-[210px] sm:max-w-[280px]">{localizedPluginName}</span>
                <ChevronDown className="w-4 h-4 opacity-75 shrink-0" />
              </button>

              {switcherOpen && (
                <>
                  <div
                    className="fixed inset-0 z-40"
                    onClick={() => setSwitcherOpen(false)}
                  />
                  <div className="absolute left-0 top-full mt-2 z-50 w-72 sm:w-80 rounded-2xl bg-slate-900 border border-white/20 shadow-2xl p-2.5 text-white space-y-2">
                    <div className="relative">
                      <Search className="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2" />
                      <input
                        type="text"
                        autoFocus
                        value={switcherQuery}
                        onChange={(e) => setSwitcherQuery(e.target.value)}
                        placeholder={tx({
                          vi: 'Đổi nhanh game (giữ nguyên lớp)...',
                          en: 'Switch game (keeps roster)...',
                          zh: '快速切换游戏（保留班级）...',
                        })}
                        className="w-full pl-8 pr-3 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-semibold text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-400"
                      />
                    </div>
                    <div className="max-h-72 overflow-y-auto space-y-1 pr-0.5">
                      {MINIGAME_REGISTRY.filter((g) => {
                        if (!g.ready) return false;
                        const q = switcherQuery.trim().toLowerCase();
                        if (!q) return true;
                        const locName = getLocalizedMinigameName(g.id, g.name).toLowerCase();
                        return locName.includes(q) || g.name.toLowerCase().includes(q);
                      }).map((g) => (
                        <button
                          key={g.id}
                          type="button"
                          onClick={() => {
                            setSwitcherOpen(false);
                            setWinners([]);
                            setTwistOverlay(null);
                            clearTwistTimers();
                            navigate(isFromAdmin ? `/minigame/${g.id}?from=admin` : `/minigame/${g.id}`);
                          }}
                          className={`w-full px-2.5 py-2 rounded-xl text-left text-xs font-bold flex items-center gap-2 transition ${
                            g.id === plugin.id
                              ? 'bg-amber-400 text-slate-950'
                              : 'hover:bg-white/10 text-slate-100'
                          }`}
                        >
                          <span className="text-base">{g.icon}</span>
                          <span className="truncate flex-1">
                            {getLocalizedMinigameName(g.id, g.name)}
                          </span>
                          {g.id === plugin.id && (
                            <span className="text-[10px] font-black uppercase">
                              {tx({ vi: 'Đang mở', en: 'Active', zh: '当前' })}
                            </span>
                          )}
                        </button>
                      ))}
                    </div>
                  </div>
                </>
              )}
            </div>
          </div>
        </div>

        <div className="flex flex-wrap items-center gap-2">
          <LanguageSwitcher variant="dark" />

          <label className="px-3 py-1.5 rounded-xl bg-white/10 text-xs font-bold flex items-center gap-1.5 cursor-pointer">
            <input
              type="checkbox"
              checked={store.excludeCalled}
              onChange={(e) => updateStore({ ...store, excludeCalled: e.target.checked })}
              className="accent-amber-400"
            />
            {tx({ vi: 'Không gọi trùng', en: 'No repeats', zh: '不重复' })}
          </label>

          <button
            type="button"
            onClick={handleResetCalls}
            className="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold flex items-center gap-1"
            title={tx({
              vi: 'Khôi phục toàn bộ danh sách chưa gọi',
              en: 'Reset all students to uncalled',
              zh: '重置全部学生为未点状态',
            })}
          >
            <RotateCcw className="w-3.5 h-3.5" /> {tx({ vi: 'Reset', en: 'Reset', zh: '重置' })}
          </button>

          {plugin.category === 'VIETNAM' && (
            <div
              className="flex items-center gap-1 rounded-xl bg-amber-400/15 border border-amber-300/40 px-2.5 py-1"
              title={tx({
                vi: 'Tất cả sinh viên đều tham gia chơi — chọn số lượng bạn được gọi lên bảng mỗi lượt',
                en: 'Everyone joins — set how many students are called per round',
                zh: '全班共同参与——设置每轮上台学生人数',
              })}
            >
              <span className="text-[11px] font-black text-amber-200 whitespace-nowrap mr-0.5">
                🎯 {tx({ vi: 'Chọn lên bảng:', en: 'Pick:', zh: '抽取：' })}
              </span>
              <button
                type="button"
                onClick={() => setPickCount(pickCount - 1)}
                disabled={pickCount <= 1}
                className="w-6 h-6 rounded-lg bg-white/15 hover:bg-white/25 disabled:opacity-35 font-black text-xs flex items-center justify-center transition"
                aria-label={tx({
                  vi: 'Giảm số sinh viên chọn lên bảng',
                  en: 'Decrease pick count',
                  zh: '减少抽取人数',
                })}
              >
                −
              </button>
              <input
                type="number"
                min={1}
                max={maxPickAllowed}
                value={pickCount}
                onChange={(e) => {
                  const val = parseInt(e.target.value, 10);
                  if (!Number.isNaN(val)) setPickCount(val);
                }}
                className="w-10 text-center bg-black/35 border border-white/20 rounded-lg py-0.5 text-xs font-black text-amber-200 focus:outline-none focus:border-amber-400"
                aria-label={tx({
                  vi: 'Số lượng sinh viên chọn lên bảng mỗi lượt',
                  en: 'Students called per round',
                  zh: '每轮抽取学生数',
                })}
              />
              <button
                type="button"
                onClick={() => setPickCount(pickCount + 1)}
                disabled={pickCount >= maxPickAllowed}
                className="w-6 h-6 rounded-lg bg-white/15 hover:bg-white/25 disabled:opacity-35 font-black text-xs flex items-center justify-center transition"
                aria-label={tx({
                  vi: 'Tăng số sinh viên chọn lên bảng',
                  en: 'Increase pick count',
                  zh: '增加抽取人数',
                })}
              >
                +
              </button>
              <span className="text-[11px] font-bold text-amber-100/80 ml-0.5">
                {tx({ vi: 'bạn', en: 'stu.', zh: '人' })}
              </span>
            </div>
          )}

          <div
            className="flex items-center rounded-xl bg-black/25 p-1 gap-1 border border-white/10"
            role="group"
            aria-label={tx({ vi: 'Chọn tốc độ trò chơi', en: 'Select game pace', zh: '选择游戏节奏' })}
          >
            {(['TURBO', 'FAST', 'NORMAL', 'EPIC'] as const).map((mode) => {
              const active = paceMode === mode;
              const paceTitle =
                mode === 'TURBO'
                  ? tx({ vi: 'Siêu tốc (~3s)', en: 'Turbo (~3s)', zh: '极速 (~3秒)' })
                  : mode === 'FAST'
                    ? tx({ vi: 'Nhanh (~9s)', en: 'Fast (~9s)', zh: '快速 (~9秒)' })
                    : mode === 'NORMAL'
                      ? tx({ vi: 'Chuẩn (~17s)', en: 'Normal (~17s)', zh: '标准 (~17秒)' })
                      : tx({ vi: 'Hồi hộp (~26s)', en: 'Epic (~26s)', zh: '悬念 (~26秒)' });
              return (
                <button
                  key={mode}
                  type="button"
                  onClick={() => setPaceMode(mode)}
                  className={`px-2.5 py-1 rounded-lg text-xs font-black transition ${
                    active
                      ? mode === 'EPIC'
                        ? 'bg-gradient-to-r from-rose-500 to-amber-500 text-slate-950 shadow'
                        : 'bg-amber-400 text-slate-950 shadow'
                      : 'text-white/75 hover:text-white hover:bg-white/10'
                  }`}
                  title={paceTitle}
                >
                  {PACE_META[mode].shortLabel}
                </button>
              );
            })}
          </div>

          <button
            type="button"
            onClick={() => setRender3D((v) => !v)}
            className={`px-3 py-1.5 rounded-xl text-xs font-black transition ${
              render3D
                ? 'bg-cyan-400 text-slate-950 shadow-lg shadow-cyan-500/25'
                : 'bg-white/10 hover:bg-white/20'
            }`}
            title={tx({
              vi: 'Chuyển đổi chế độ đồ họa WebGL 3D / 2D nhẹ',
              en: 'Switch WebGL 3D / lightweight 2D rendering',
              zh: '切换 WebGL 3D / 轻量 2D 画面模式',
            })}
          >
            {render3D ? '🧊 3D' : '🖼️ 2D'}
          </button>

          <button
            type="button"
            onClick={() =>
              setTheme((t) => (t === 'NEON' ? 'SUNNY' : t === 'SUNNY' ? 'GOLD' : 'NEON'))
            }
            className="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold flex items-center gap-1"
            title={tx({ vi: 'Đổi giao diện sân khấu', en: 'Switch stage theme', zh: '切换舞台主题' })}
          >
            <Palette className="w-3.5 h-3.5" />
            {theme === 'NEON'
              ? tx({ vi: 'Đêm Gala', en: 'Neon Gala', zh: '暗夜霓虹' })
              : theme === 'SUNNY'
                ? tx({ vi: 'Sáng', en: 'Sunny Day', zh: '晴朗白天' })
                : 'VNE Gold'}
          </button>

          <button
            type="button"
            onClick={() => setPlotTwistEnabled((v) => !v)}
            className={`px-3 py-1.5 rounded-xl text-xs font-black transition ${
              plotTwistEnabled
                ? 'bg-gradient-to-r from-fuchsia-500 to-rose-500 text-white shadow-lg shadow-fuchsia-500/25'
                : 'bg-white/10 hover:bg-white/20'
            }`}
            title={tx({
              vi: 'Bật chế độ Lật kèo: giả vờ gọi 1 bạn rồi bất ngờ đổi sang người thật!',
              en: 'Plot Twist mode: fake-out reveal before flipping to the real winner!',
              zh: '开启神反转模式：先假抽一位同学再突然反转为真实人选！',
            })}
          >
            🎭{' '}
            {plotTwistEnabled
              ? tx({ vi: 'Lật kèo: Bật', en: 'Twist: ON', zh: '反转：开' })
              : tx({ vi: 'Lật kèo', en: 'Plot Twist', zh: '神反转' })}
          </button>

          <div className="flex items-center rounded-xl bg-white/10 border border-white/10 overflow-hidden">
            <button
              type="button"
              onClick={() =>
                setVoiceMode((m) => (m === 'OFF' ? 'VI' : m === 'VI' ? 'EN' : 'OFF'))
              }
              className={`px-2.5 py-1.5 text-xs font-bold transition ${
                voiceMode !== 'OFF' ? 'bg-amber-400 text-slate-950 font-black' : 'hover:bg-white/10'
              }`}
              title={tx({
                vi: 'Đọc to tên sinh viên: Tắt → Tiếng Việt → Tiếng Anh',
                en: 'Announce winner name aloud: Off → VI → EN',
                zh: '语音播报中选姓名：关闭 → 越语 → 英语',
              })}
            >
              🗣️{' '}
              {voiceMode === 'OFF'
                ? tx({ vi: 'Đọc: Tắt', en: 'Voice: Off', zh: '播报：关' })
                : voiceMode === 'VI'
                  ? tx({ vi: 'Đọc: Việt', en: 'Voice: VI', zh: '播报：越' })
                  : tx({ vi: 'Đọc: EN', en: 'Voice: EN', zh: '播报：英' })}
            </button>
            <button
              type="button"
              onClick={() => {
                void unlockGameAudio();
                playWheelTick();
                const testVoiceLang: 'VI' | 'EN' =
                  voiceMode === 'OFF' ? (isVi ? 'VI' : 'EN') : voiceMode;
                speakStudentNames(
                  testVoiceLang === 'EN'
                    ? 'Hello class'
                    : tx({
                        vi: 'Thử âm thanh thành công',
                        en: 'Audio test successful',
                        zh: '音频测试成功',
                      }),
                  testVoiceLang,
                );
              }}
              className="px-2 py-1.5 text-[11px] font-bold hover:bg-white/20 border-l border-white/15"
              title={tx({
                vi: 'Bấm thử âm thanh & giọng đọc loa lớp học',
                en: 'Test classroom speaker & voice output',
                zh: '测试教室音响与语音播报',
              })}
            >
              {tx({ vi: 'Thử', en: 'Test', zh: '试音' })}
            </button>
          </div>

          <button
            type="button"
            onClick={() => {
              void unlockGameAudio();
              setMuted((m) => !m);
            }}
            className="p-2 rounded-xl bg-white/10 hover:bg-white/20"
            title={
              muted
                ? tx({ vi: 'Bật âm (M)', en: 'Unmute (M)', zh: '取消静音 (M)' })
                : tx({ vi: 'Tắt âm (M)', en: 'Mute (M)', zh: '静音 (M)' })
            }
          >
            {muted ? <VolumeX className="w-4 h-4" /> : <Volume2 className="w-4 h-4" />}
          </button>

          <button
            type="button"
            onClick={() =>
              exportMinigameHistoryXlsx(store.students, store.history, store.activePresetName)
            }
            className="px-3 py-1.5 rounded-xl bg-emerald-500/85 hover:bg-emerald-400 text-slate-950 text-xs font-black flex items-center gap-1"
          >
            <Download className="w-3.5 h-3.5" /> Excel
          </button>

          <button
            type="button"
            onClick={toggleFullscreen}
            className="p-2 rounded-xl bg-white/10 hover:bg-white/20"
            title={tx({ vi: 'Toàn màn hình (F)', en: 'Fullscreen (F)', zh: '全屏 (F)' })}
          >
            {isFullscreen ? <Minimize2 className="w-4 h-4" /> : <Maximize2 className="w-4 h-4" />}
          </button>
        </div>
      </header>

      {/* Main Game Stage */}
      <main className="flex-1 flex flex-col">
        <MinigameErrorBoundary>
          <Suspense
            fallback={
              <div className="flex-1 flex items-center justify-center font-bold text-lg">
                {tx({
                  vi: `Đang tải trò chơi ${localizedPluginName}...`,
                  en: `Loading ${localizedPluginName}...`,
                  zh: `正在加载游戏 ${localizedPluginName}...`,
                })}
              </div>
            }
          >
            <MinigameStageContext.Provider
              value={{
                paceMode,
                render3D,
                theme,
                pickCount,
                setPickCount,
                plotTwistEnabled,
                secretTargetEnabled: Boolean(store.secretTargetEnabled),
                secretTargetIds: store.secretTargetIds ?? [],
              }}
            >
              <GameComponent
                students={availableStudents}
                allStudents={store.students}
                muted={muted}
                theme={theme}
                onPickStudent={handlePickStudent}
                onPickStudents={handlePickStudents}
              />
            </MinigameStageContext.Provider>
          </Suspense>
        </MinigameErrorBoundary>
      </main>

      {/* Layer 2 Related Minigames & Cross-Silo Classroom Tools (hidden in fullscreen projector mode) */}
      {!isFullscreen && plugin && (
        <div className="px-3 sm:px-6 pb-4">
          <RelatedInternalLinks
            currentPath={`/minigame/${plugin.id}`}
            variant="stage-dark"
            maxRelated={4}
            maxCrossSilo={2}
          />
        </div>
      )}

      {/* Universal Plot Twist ("Lật kèo") Dramatic Overlay */}
      {twistOverlay && (
        <div className="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-4">
          <div
            className={`rounded-3xl max-w-xl w-full p-8 text-center shadow-2xl border-4 space-y-4 transition-all ${
              twistOverlay.stage === 'FAKE'
                ? 'bg-gradient-to-b from-slate-900 to-indigo-950 border-amber-400 text-white'
                : 'bg-gradient-to-b from-rose-950 to-fuchsia-950 border-rose-400 text-white animate-pulse'
            }`}
          >
            <div className="text-sm font-black uppercase tracking-[0.18em] text-amber-300">
              {twistOverlay.stage === 'FAKE'
                ? tx({
                    vi: '🎉 Xin chúc mừng bạn được chọn!',
                    en: '🎉 Congratulations to our pick!',
                    zh: '🎉 恭喜本轮中选同学！',
                  })
                : twistOverlay.stage === 'WAIT'
                  ? tx({
                      vi: '😱 Ơ… KHOAN ĐÃ! NHẦM NGƯỜI RỒI!',
                      en: '😱 WAIT A SECOND! WRONG PERSON!',
                      zh: '😱 等等……好像搞错人了！',
                    })
                  : tx({
                      vi: '🎭 KHÔNG PHẢI BẠN NÀY! NGƯỜI THẬT SỰ LÀ…',
                      en: '🎭 NOT THEM! THE REAL PICK IS…',
                      zh: '🎭 不是这位！真正中选的是……',
                    })}
            </div>
            <div
              className="font-black leading-tight text-white"
              style={{ fontSize: 'clamp(2rem, 5vw, 3.5rem)' }}
            >
              {twistOverlay.name}
            </div>
          </div>
        </div>
      )}

      {/* Spotlight Winner Modal (supports 1 or K students!) */}
      {winners.length > 0 && (
        <div className="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-4 overflow-hidden">
          <div
            className="absolute w-[620px] h-[620px] rounded-full opacity-25 pointer-events-none animate-sunburst"
            style={{
              background:
                'conic-gradient(from 0deg, transparent 0deg 18deg, rgba(251,191,36,0.5) 18deg 36deg, transparent 36deg 54deg, rgba(251,191,36,0.5) 54deg 72deg, transparent 72deg 90deg, rgba(251,191,36,0.5) 90deg 108deg, transparent 108deg 126deg, rgba(251,191,36,0.5) 126deg 144deg, transparent 144deg 162deg, rgba(251,191,36,0.5) 162deg 180deg, transparent 180deg 198deg, rgba(251,191,36,0.5) 198deg 216deg, transparent 216deg 234deg, rgba(251,191,36,0.5) 234deg 252deg, transparent 252deg 270deg, rgba(251,191,36,0.5) 270deg 288deg, transparent 288deg 306deg, rgba(251,191,36,0.5) 306deg 324deg, transparent 324deg 342deg, rgba(251,191,36,0.5) 342deg 360deg)',
            }}
          />
          <div className="relative z-10 bg-gradient-to-b from-slate-900 to-indigo-950 border-2 border-amber-400/70 text-white rounded-3xl max-w-3xl w-full max-h-[90dvh] overflow-y-auto p-6 sm:p-8 text-center shadow-[0_0_60px_rgba(251,191,36,0.3)] space-y-5">
            <div className="text-xs font-black uppercase tracking-[0.2em] text-amber-300">
              {wasTwistedReveal
                ? winners.length > 1
                  ? tx({
                      vi: `🎭 LẬT KÈO! ${winners.length} người được gọi thật sự là:`,
                      en: `🎭 PLOT TWIST! The ${winners.length} real picks are:`,
                      zh: `🎭 神反转！真正中选的 ${winners.length} 位同学是：`,
                    })
                  : tx({
                      vi: '🎭 LẬT KÈO! Người được gọi thật sự là:',
                      en: '🎭 PLOT TWIST! The real pick is:',
                      zh: '🎭 神反转！真正中选的是：',
                    })
                : winners.length > 1
                  ? tx({
                      vi: `🎉 Xin chúc mừng ${winners.length} bạn được chọn lên bảng!`,
                      en: `🎉 Congratulations to our ${winners.length} spotlight students!`,
                      zh: `🎉 恭喜以下 ${winners.length} 位同学受邀上台！`,
                    })
                  : tx({
                      vi: '🎉 Xin chúc mừng bạn được chọn!',
                      en: '🎉 Congratulations! You have been picked!',
                      zh: '🎉 恭喜你被抽中！',
                    })}
            </div>

            {winners.length === 1 ? (
              <>
                <div className="flex justify-center">
                  <GameAvatarBadge avatarId={winners[0].avatarId} streak={3} size="lg" />
                </div>

                <div>
                  <div
                    className="font-black leading-tight text-white"
                    style={{ fontSize: 'clamp(1.85rem, 4.5vw, 3.25rem)' }}
                  >
                    {winners[0].name}
                  </div>
                  {winners[0].studentCode && (
                    <div className="text-base font-mono font-bold text-indigo-300 mt-1">
                      {tx({ vi: 'MSSV:', en: 'Student ID:', zh: '学号：' })} {winners[0].studentCode}
                    </div>
                  )}
                </div>
              </>
            ) : (
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 text-left max-h-[44dvh] overflow-y-auto pr-1">
                {winners.map((w, idx) => (
                  <div
                    key={w.id}
                    className="flex items-center justify-between gap-3 rounded-2xl bg-white/10 border border-amber-300/35 px-4 py-3"
                  >
                    <div className="flex items-center gap-3 min-w-0">
                      <span className="w-7 h-7 rounded-full bg-amber-400 text-slate-950 font-black text-xs flex items-center justify-center shrink-0">
                        {idx + 1}
                      </span>
                      <div className="min-w-0">
                        <div className="font-black text-base sm:text-lg text-white truncate">
                          {w.name}
                        </div>
                        {w.studentCode && (
                          <div className="text-xs font-mono font-bold text-indigo-300">
                            {w.studentCode}
                          </div>
                        )}
                      </div>
                    </div>
                    <button
                      type="button"
                      onClick={() => handleMarkWinnerAbsent(w)}
                      className="px-2.5 py-1.5 rounded-lg bg-rose-500/25 hover:bg-rose-500/45 border border-rose-400/40 text-rose-100 text-[11px] font-bold shrink-0"
                      title={tx({
                        vi: 'Đánh dấu vắng cho sinh viên này',
                        en: 'Mark this student absent',
                        zh: '将该学生标记为缺勤',
                      })}
                    >
                      {tx({ vi: 'Vắng', en: 'Absent', zh: '缺勤' })}
                    </button>
                  </div>
                ))}
              </div>
            )}

            {/* Optional Instructor Question Bank Drawer */}
            {isInstructor && questions.length > 0 && (
              <div className="pt-1 space-y-3 text-left">
                {!pickedQuestion ? (
                  <div className="flex flex-wrap items-center justify-center gap-2">
                    {courses.length > 1 && (
                      <select
                        value={store.courseId}
                        onChange={(e) => updateStore({ ...store, courseId: e.target.value })}
                        className="px-3 py-2 rounded-xl bg-white/10 border border-white/20 text-xs font-bold text-white"
                      >
                        <option value="" className="text-slate-900">
                          {tx({ vi: 'Tất cả học phần', en: 'All Courses', zh: '全部课程' })}
                        </option>
                        {courses.map((c) => (
                          <option key={c.id} value={c.id} className="text-slate-900">
                            {c.code} — {c.name}
                          </option>
                        ))}
                      </select>
                    )}
                    <button
                      type="button"
                      onClick={handleOpenBankQuestion}
                      className="px-4 py-2 rounded-xl bg-indigo-500/30 hover:bg-indigo-500/50 border border-indigo-400/50 text-indigo-100 font-bold text-xs flex items-center gap-1.5"
                    >
                      <BookOpen className="w-4 h-4" />{' '}
                      {tx({
                        vi: 'Mở câu hỏi Ngân hàng đề',
                        en: 'Draw Question Bank Item',
                        zh: '抽取题库随堂提问',
                      })}
                    </button>
                  </div>
                ) : (
                  <div className="bg-white/10 border border-white/20 rounded-2xl p-4 space-y-3">
                    <div className="flex items-center justify-between gap-2">
                      <span className="text-[11px] font-black uppercase tracking-wider text-amber-300">
                        {tx({
                          vi: 'Câu hỏi phỏng vấn nhanh',
                          en: 'Quick Oral Question',
                          zh: '随堂快速提问',
                        })}
                      </span>
                      <div className="flex items-center gap-2">
                        <button
                          type="button"
                          onClick={handleOpenBankQuestion}
                          className="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25"
                        >
                          {tx({ vi: 'Đổi câu khác', en: 'Next Question', zh: '换一题' })}
                        </button>
                        <button
                          type="button"
                          onClick={() => setRevealAnswer((r) => !r)}
                          className="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-amber-400 text-slate-950 flex items-center gap-1"
                        >
                          <Eye className="w-3.5 h-3.5" />
                          {revealAnswer
                            ? tx({ vi: 'Ẩn đáp án', en: 'Hide Answer', zh: '隐藏答案' })
                            : tx({ vi: 'Hiện đáp án', en: 'Show Answer', zh: '显示答案' })}
                        </button>
                      </div>
                    </div>

                    <p className="font-bold text-sm sm:text-base whitespace-pre-line">
                      {pickedQuestion.renderedContent}
                    </p>

                    {pickedQuestion.renderedOptions.length > 0 && (
                      <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        {pickedQuestion.renderedOptions.map((o, idx) => (
                          <div
                            key={o.id}
                            className={`px-3 py-2 rounded-xl text-xs font-semibold border ${
                              revealAnswer && o.isCorrect
                                ? 'bg-emerald-500/30 border-emerald-400 text-emerald-100'
                                : 'bg-black/25 border-white/10 text-slate-200'
                            }`}
                          >
                            <span className="font-black mr-1.5">
                              {String.fromCharCode(65 + idx)}.
                            </span>
                            {o.text}
                          </div>
                        ))}
                      </div>
                    )}

                    {revealAnswer && pickedQuestion.renderedExpected && (
                      <div className="p-2.5 rounded-xl bg-emerald-500/20 border border-emerald-400/40 text-emerald-200 text-xs font-bold">
                        {tx({ vi: 'Đáp án:', en: 'Answer:', zh: '参考答案：' })}{' '}
                        {pickedQuestion.renderedExpected}
                      </div>
                    )}
                  </div>
                )}
              </div>
            )}

            <div className="flex flex-wrap items-center justify-center gap-2.5 pt-2">
              <button
                type="button"
                onClick={() => setPointModalOpen(true)}
                className="px-5 py-2.5 rounded-xl bg-gradient-to-r from-rose-500 via-pink-500 to-orange-500 hover:brightness-110 text-white font-black text-sm shadow-lg shadow-rose-500/30 flex items-center gap-1.5 transition active:scale-95"
              >
                🌸 {tx({ vi: 'Cộng điểm', en: 'Award Points', zh: '奖惩加分' })}
              </button>
              {winners.length === 1 && (
                <button
                  type="button"
                  onClick={() => handleMarkWinnerAbsent(winners[0])}
                  className="px-4 py-2.5 rounded-xl bg-rose-500/25 border border-rose-400/40 hover:bg-rose-500/40 text-rose-100 font-bold text-sm flex items-center gap-1.5"
                >
                  <UserX className="w-4 h-4" />{' '}
                  {tx({
                    vi: 'Vắng (Quay lại)',
                    en: 'Absent (Re-pick)',
                    zh: '缺勤（重抽）',
                  })}
                </button>
              )}
              <button
                type="button"
                onClick={() => {
                  setPointModalOpen(false);
                  setWinners([]);
                }}
                className="px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-black text-sm"
              >
                {tx({
                  vi: 'Đóng & Tiếp tục',
                  en: 'Close & Continue',
                  zh: '关闭并继续',
                })}
              </button>
            </div>
          </div>
        </div>
      )}

      {/* Reward / Penalty Point Award Modal */}
      {pointModalOpen && winners.length > 0 && (
        <PointAwardModal
          targets={winners}
          allStudents={store.students}
          muted={muted}
          onApplyPoints={handleApplyPoints}
          onClose={() => setPointModalOpen(false)}
        />
      )}
    </div>
  );
};

export default MinigameStageLayout;

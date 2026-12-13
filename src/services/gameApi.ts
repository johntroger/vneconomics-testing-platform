import {
  apiRequestDetailed,
  getOrCreateDeviceToken,
  getStoredAdminToken,
  pingPhpApi,
} from './apiClient.ts';
import { tx } from '../i18n/i18nService.ts';
import {
  publishRealtimeSignal,
  subscribeRealtimeSignal,
} from './firebaseRealtime';
import {
  gradeMicroEssayRubric,
  normalizeDecimalInput,
} from '../utils/dynamicQuestionEngine';
import type { Question } from '../types/exam';
import type {
  CreateGamePayload,
  GameDeckTemplate,
  GameHostView,
  GameMode,
  GameMusicTheme,
  GamePlayer,
  GamePlayerView,
  GamePollResponse,
  GameQuestionSnapshot,
  GameQuestionStat,
  GameReaction,
  GameState,
  KahootClassColor,
  KahootClassItem,
  KahootQuizDetail,
  KahootQuizSummary,
  PowerupType,
  TeamStanding,
} from '../types/game';

const LOCAL_GAMES_KEY = 'vne_live_games_demo_v1';
const GAME_HOST_KEYS_STORAGE = 'vne_game_host_keys_v1';
const GAME_DECKS_STORAGE = 'vne_kahoot_saved_decks_v1';
const LOCAL_KAHOOT_CLASSES_KEY = 'vne_kahoot_classes_v1';
const LOCAL_KAHOOT_QUIZZES_KEY = 'vne_kahoot_quizzes_v1';
const GAME_SYNC_CHANNEL = 'vne_game_sync_channel';

interface LocalAnswerRecord {
  playerId: string;
  questionIndex: number;
  answerPayload: string | string[] | Record<string, boolean>;
  isCorrect: boolean;
  earnedRatio: number;
  responseTimeMs?: number;
  pointsEarned: number;
}

interface LocalGameRecord {
  id: string;
  courseId?: string;
  classId?: string;
  quizId?: string;
  title: string;
  gamePin: string;
  hostKey?: string;
  gameMode: GameMode;
  teamNames: string[];
  musicTheme?: GameMusicTheme;
  showQuestionOnPlayer: boolean;
  requireStudentCode: boolean;
  isLocked: boolean;
  isPaused?: boolean;
  pausedRemainingMs?: number;
  doubleFinalQuestion: boolean;
  defaultTimeSec: number;
  questionsSnapshot: GameQuestionSnapshot[];
  state: GameState;
  currentQIndex: number;
  questionStartedAtMs: number;
  questionEndsAtMs: number;
  stateVersion: number;
  createdAt?: string;
  players: Array<
    GamePlayer & {
      deviceToken: string;
      isKicked: boolean;
      powerupType?: PowerupType;
      fiftyFiftyUsed?: boolean;
    }
  >;
  reactions?: GameReaction[];
  answers: LocalAnswerRecord[];
}

let phpAvailableCache: boolean | null = null;

async function isPhpGameAvailable(): Promise<boolean> {
  if (phpAvailableCache !== null) return phpAvailableCache;
  phpAvailableCache = await pingPhpApi();
  return phpAvailableCache;
}

export function getSavedGameHostKeys(): Record<string, string> {
  try {
    const raw = localStorage.getItem(GAME_HOST_KEYS_STORAGE);
    return raw ? (JSON.parse(raw) as Record<string, string>) : {};
  } catch {
    return {};
  }
}

export function getSavedGameHostKey(sessionId: string): string {
  return getSavedGameHostKeys()[sessionId] ?? '';
}

export function saveGameHostKey(sessionId: string, hostKey: string): void {
  if (!sessionId || !hostKey) return;
  try {
    const map = getSavedGameHostKeys();
    map[sessionId] = hostKey;
    localStorage.setItem(GAME_HOST_KEYS_STORAGE, JSON.stringify(map));
  } catch {
    // Ignore storage errors
  }
}

export function removeSavedGameHostKey(sessionId: string): void {
  try {
    const map = getSavedGameHostKeys();
    delete map[sessionId];
    localStorage.setItem(GAME_HOST_KEYS_STORAGE, JSON.stringify(map));
  } catch {
    // Ignore storage errors
  }
}

function buildHostHeaders(sessionId: string): Record<string, string> {
  const hk = getSavedGameHostKey(sessionId);
  return hk ? { 'X-Game-Host-Key': hk } : {};
}

export function readSavedGameDecks(): GameDeckTemplate[] {
  try {
    const raw = localStorage.getItem(GAME_DECKS_STORAGE);
    const parsed = raw ? (JSON.parse(raw) as GameDeckTemplate[]) : [];
    return Array.isArray(parsed) ? parsed : [];
  } catch {
    return [];
  }
}

export function saveGameDeckTemplate(
  deck: Omit<GameDeckTemplate, 'id' | 'updatedAt'> & { id?: string },
): GameDeckTemplate {
  const list = readSavedGameDecks();
  const id = deck.id?.trim() || `deck_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`;
  const item: GameDeckTemplate = {
    id,
    title:
      deck.title.trim() ||
      tx({
        vi: 'Bộ đề Kahoot chưa đặt tên',
        en: 'Untitled Kahoot quiz',
        zh: '未命名 Kahoot 测验',
      }),
    description: deck.description?.trim() || '',
    musicTheme: deck.musicTheme ?? 'ENERGETIC',
    questions: deck.questions,
    updatedAt: new Date().toISOString(),
  };
  const idx = list.findIndex((x) => x.id === id);
  const next = idx >= 0 ? list.map((x, i) => (i === idx ? item : x)) : [item, ...list];
  try {
    localStorage.setItem(GAME_DECKS_STORAGE, JSON.stringify(next.slice(0, 40)));
  } catch {
    // Ignore quota errors
  }
  return item;
}

export function deleteGameDeckTemplate(deckId: string): void {
  const next = readSavedGameDecks().filter((x) => x.id !== deckId);
  try {
    localStorage.setItem(GAME_DECKS_STORAGE, JSON.stringify(next));
  } catch {
    // Ignore
  }
}

function broadcastGameUpdate(sessionId: string): void {
  try {
    const ch = new BroadcastChannel(GAME_SYNC_CHANNEL);
    ch.postMessage({ type: 'GAME_UPDATED', sessionId, at: Date.now() });
    ch.close();
  } catch {
    // Ignore if BroadcastChannel unsupported
  }
  void publishRealtimeSignal(`game_${sessionId}`, 'GAME');
}

export function subscribeGameRealtime(
  sessionId: string,
  onSignal: () => void,
): () => void {
  return subscribeRealtimeSignal(`game_${sessionId}`, onSignal);
}

export function subscribeLocalGameUpdates(
  onUpdate: (sessionId: string) => void,
): () => void {
  let ch: BroadcastChannel | null = null;
  try {
    ch = new BroadcastChannel(GAME_SYNC_CHANNEL);
    ch.onmessage = (ev) => {
      if (ev.data?.type === 'GAME_UPDATED' && typeof ev.data.sessionId === 'string') {
        onUpdate(ev.data.sessionId);
      }
    };
  } catch {
    ch = null;
  }
  const onStorage = (e: StorageEvent) => {
    if (e.key === LOCAL_GAMES_KEY) {
      onUpdate('*');
    }
  };
  window.addEventListener('storage', onStorage);
  return () => {
    ch?.close();
    window.removeEventListener('storage', onStorage);
  };
}

function readLocalGames(): Record<string, LocalGameRecord> {
  try {
    const raw = localStorage.getItem(LOCAL_GAMES_KEY);
    return raw ? (JSON.parse(raw) as Record<string, LocalGameRecord>) : {};
  } catch {
    return {};
  }
}

function writeLocalGames(games: Record<string, LocalGameRecord>): void {
  localStorage.setItem(LOCAL_GAMES_KEY, JSON.stringify(games));
}

function rankLocalPlayers(game: LocalGameRecord): GamePlayer[] {
  const active = game.players.filter((p) => !p.isKicked);
  active.sort((a, b) => b.score - a.score || b.correctCount - a.correctCount);
  return active.map((p, idx) => ({
    id: p.id,
    nickname: p.nickname,
    studentCode: p.studentCode,
    teamName: p.teamName ?? '',
    avatarId: p.avatarId ?? 'fox',
    score: p.score,
    prevRank: p.prevRank,
    rank: idx + 1,
    streak: p.streak,
    correctCount: p.correctCount,
  }));
}

function rankLocalTeams(players: GamePlayer[], teamNames: string[]): TeamStanding[] {
  const map = new Map<string, { memberCount: number; totalScore: number }>();
  for (const tn of teamNames) {
    if (tn.trim()) map.set(tn.trim(), { memberCount: 0, totalScore: 0 });
  }
  for (const p of players) {
    const tn = (p.teamName ?? '').trim();
    if (!tn) continue;
    const entry = map.get(tn) ?? { memberCount: 0, totalScore: 0 };
    entry.memberCount += 1;
    entry.totalScore += p.score;
    map.set(tn, entry);
  }
  const list = Array.from(map.entries()).map(([teamName, val]) => ({
    teamName,
    memberCount: val.memberCount,
    totalScore: val.totalScore,
    avgScore: val.memberCount > 0 ? Math.round(val.totalScore / val.memberCount) : 0,
    rank: 0,
  }));
  list.sort((a, b) => b.avgScore - a.avgScore || b.totalScore - a.totalScore);
  return list.map((t, i) => ({ ...t, rank: i + 1 }));
}

function normalizeShortGameText(raw: string, caseSensitive = false): string {
  const trimmed = raw
    .trim()
    .replace(/\s+/g, ' ')
    .replace(/^["'“”‘’.]+|["'“”‘’.]+$/g, '');
  return caseSensitive ? trimmed : trimmed.toLowerCase();
}

export function gradeLocalAnswer(
  q: GameQuestionSnapshot,
  payload: string | string[] | Record<string, boolean>,
): { isCorrect: boolean; earnedRatio: number } {
  if (q.type === 'SINGLE_CHOICE') {
    const chosen = typeof payload === 'string' ? payload : '';
    const ok = Boolean(chosen) && (q.correctOptionIds ?? []).includes(chosen);
    return { isCorrect: ok, earnedRatio: ok ? 1 : 0 };
  }
  if (q.type === 'MULTI_CHOICE') {
    const selected = Array.isArray(payload) ? Array.from(new Set(payload)) : [];
    const correctIds = q.correctOptionIds ?? [];
    if (correctIds.length === 0) return { isCorrect: false, earnedRatio: 0 };
    const hasWrong = selected.some((id) => !correctIds.includes(id));
    const hits = selected.filter((id) => correctIds.includes(id)).length;
    const isExact = !hasWrong && hits === correctIds.length;
    const ratio = isExact
      ? 1
      : Math.max(0, (hits - (hasWrong ? 1 : 0)) / correctIds.length);
    return { isCorrect: isExact, earnedRatio: Math.round(ratio * 10000) / 10000 };
  }
  if (q.type === 'TRUE_FALSE') {
    const map =
      payload && typeof payload === 'object' && !Array.isArray(payload)
        ? (payload as Record<string, boolean>)
        : {};
    const items = q.trueFalseItems ?? [];
    if (items.length === 0) return { isCorrect: false, earnedRatio: 0 };
    let correctCount = 0;
    for (const item of items) {
      if (map[item.id] === item.answer) correctCount += 1;
    }
    const isExact = correctCount === items.length;
    if (items.length === 4) {
      const weights: Record<number, number> = { 0: 0, 1: 0.1, 2: 0.25, 3: 0.5, 4: 1 };
      return { isCorrect: isExact, earnedRatio: weights[correctCount] ?? 0 };
    }
    return {
      isCorrect: isExact,
      earnedRatio: Math.round((correctCount / items.length) * 10000) / 10000,
    };
  }
  if (q.type === 'NUMERICAL') {
    const raw = typeof payload === 'string' ? payload : String(payload ?? '');
    const parsed = normalizeDecimalInput(raw);
    if (parsed === null) return { isCorrect: false, earnedRatio: 0 };
    const expected = q.expectedValue ?? 0;
    const tol = q.tolerance ?? 0.01;
    const ok = Math.abs(parsed - expected) <= tol;
    return { isCorrect: ok, earnedRatio: ok ? 1 : 0 };
  }
  if (q.type === 'FILL_IN_BLANK') {
    const raw = typeof payload === 'string' ? payload.trim() : '';
    if (!raw) return { isCorrect: false, earnedRatio: 0 };
    const slots = q.blankSlots ?? [];
    if (slots.length > 1) {
      const parts = raw.split(/[,;|/]+/);
      let matched = 0;
      slots.forEach((slot, idx) => {
        const caseFlag = Boolean(slot.caseSensitive);
        const normStudent = normalizeShortGameText(parts[idx] ?? '', caseFlag);
        const hit = (slot.acceptedAnswers ?? []).some(
          (acc) => normStudent !== '' && normStudent === normalizeShortGameText(acc, caseFlag),
        );
        if (hit) matched += 1;
      });
      const ratio = matched / slots.length;
      return {
        isCorrect: matched === slots.length,
        earnedRatio: Math.round(ratio * 10000) / 10000,
      };
    }
    const normStudent = normalizeShortGameText(raw, false);
    const candidates = [
      ...(q.acceptedAnswers ?? []),
      ...(slots[0]?.acceptedAnswers ?? []),
      ...(q.sampleAnswer ? q.sampleAnswer.split(/[|;/]+/) : []),
    ];
    const ok = candidates.some((acc) => {
      const n = normalizeShortGameText(acc, false);
      return n !== '' && n === normStudent;
    });
    return { isCorrect: ok, earnedRatio: ok ? 1 : 0 };
  }
  if (q.type === 'ESSAY') {
    const raw = typeof payload === 'string' ? payload.trim() : '';
    if (!raw) return { isCorrect: false, earnedRatio: 0 };
    const normStudent = normalizeShortGameText(raw, false);
    if ((q.acceptedAnswers ?? []).length > 0) {
      const hit = (q.acceptedAnswers ?? []).some((acc) => {
        const n = normalizeShortGameText(acc, false);
        return n !== '' && n === normStudent;
      });
      if (hit) return { isCorrect: true, earnedRatio: 1 };
    }
    if ((q.gradingRubric ?? []).length > 0) {
      const fakeQ: Question = {
        id: q.id,
        courseId: '',
        chapterCategory: '',
        difficulty: 'MEDIUM',
        type: 'ESSAY',
        content: q.content,
        gradingRubric: q.gradingRubric ?? [],
        points: 1,
      };
      const res = gradeMicroEssayRubric(fakeQ, raw, {}, 1);
      const ratio =
        res.maxPoints > 0 ? Math.min(1, Math.max(0, res.earnedPoints / res.maxPoints)) : 0;
      return { isCorrect: ratio >= 0.999, earnedRatio: Math.round(ratio * 10000) / 10000 };
    }
    if (q.sampleAnswer?.trim()) {
      const parts = q.sampleAnswer.split(/[|;/]+/);
      const ok = parts.some((p) => {
        const np = normalizeShortGameText(p, false);
        return np !== '' && (normStudent === np || normStudent.includes(np));
      });
      return { isCorrect: ok, earnedRatio: ok ? 1 : 0 };
    }
    return { isCorrect: false, earnedRatio: 0 };
  }
  return { isCorrect: false, earnedRatio: 0 };
}

function sanitizeLocalQuestion(
  q: GameQuestionSnapshot,
  showQuestionOnPlayer: boolean,
  reveal: boolean,
): GameQuestionSnapshot {
  return {
    id: q.id,
    sourceQuestionId: q.sourceQuestionId,
    type: q.type,
    timeLimitSec: q.timeLimitSec,
    isDoublePoints: q.isDoublePoints,
    imageUrl: showQuestionOnPlayer ? q.imageUrl : undefined,
    explanation: reveal ? q.explanation : undefined,
    content:
      showQuestionOnPlayer || q.type === 'TRUE_FALSE' || q.type === 'FILL_IN_BLANK'
        ? q.content
        : '',
    options: q.options?.map((o) => ({
      id: o.id,
      text: showQuestionOnPlayer ? o.text : '',
    })),
    correctOptionIds: reveal ? q.correctOptionIds : undefined,
    trueFalseItems: q.trueFalseItems?.map((it) => ({
      id: it.id,
      statement:
        showQuestionOnPlayer || (q.trueFalseItems?.length ?? 0) > 1
          ? it.statement
          : '',
      answer: reveal ? it.answer : false,
    })),
    numericalUnit: q.numericalUnit,
    expectedValue: reveal ? q.expectedValue : undefined,
    tolerance: reveal ? q.tolerance : undefined,
    acceptedAnswers: reveal ? q.acceptedAnswers : undefined,
    sampleAnswer: reveal ? q.sampleAnswer : undefined,
  };
}

export interface GameListItem {
  id: string;
  courseId?: string;
  classId?: string;
  quizId?: string;
  title: string;
  gamePin: string;
  gameMode: GameMode;
  musicTheme?: GameMusicTheme;
  state: GameState;
  totalQuestions: number;
  playerCount: number;
  createdAt: string;
}

export async function fetchInstructorGames(): Promise<GameListItem[]> {
  const hostKeys = getSavedGameHostKeys();
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{ ok: boolean; games: GameListItem[] }>(
      '/api/game.php?action=list',
      {
        method: 'POST',
        body: JSON.stringify({ hostKeys }),
      },
    );
    if (res.reachedJson && res.ok && res.data?.games) {
      return res.data.games;
    }
  }

  const games = readLocalGames();
  return Object.values(games)
    .map((g) => ({
      id: g.id,
      courseId: g.courseId ?? '',
      classId: g.classId ?? '',
      quizId: g.quizId ?? '',
      title: g.title,
      gamePin: g.gamePin,
      gameMode: g.gameMode ?? ('CLASSIC' as GameMode),
      musicTheme: g.musicTheme ?? 'ENERGETIC',
      state: g.state,
      totalQuestions: g.questionsSnapshot.length,
      playerCount: g.players.filter((p) => !p.isKicked).length,
      createdAt: g.createdAt ?? new Date().toISOString(),
    }))
    .reverse();
}

export async function createLiveGame(
  payload: CreateGamePayload,
): Promise<{ ok: boolean; sessionId?: string; gamePin?: string; hostKey?: string; error?: string }> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{
      ok: boolean;
      sessionId: string;
      gamePin: string;
      hostKey?: string;
      error?: string;
    }>('/api/game.php?action=create', {
      method: 'POST',
      body: JSON.stringify(payload),
    });
    if (res.reachedJson) {
      if (res.ok && res.data?.sessionId) {
        if (res.data.hostKey) {
          saveGameHostKey(res.data.sessionId, res.data.hostKey);
        }
        return {
          ok: true,
          sessionId: res.data.sessionId,
          gamePin: res.data.gamePin,
          hostKey: res.data.hostKey,
        };
      }
      return {
        ok: false,
        error:
          res.error ??
          tx({
            vi: 'Không thể tạo phòng game.',
            en: 'Unable to create game room.',
            zh: '无法创建游戏房间。',
          }),
      };
    }
  }

  const games = readLocalGames();
  const id = `game_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`;
  const gamePin = String(Math.floor(100000 + Math.random() * 900000));
  const hostKey = `ghk_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 10)}`;
  const gameMode: GameMode = payload.gameMode === 'TEAM' ? 'TEAM' : 'CLASSIC';
  const teamNames =
    gameMode === 'TEAM'
      ? (payload.teamNames?.filter((t) => t.trim()) ?? [
          tx({ vi: 'Đội Đỏ', en: 'Red Team', zh: '红队' }),
          tx({ vi: 'Đội Xanh', en: 'Blue Team', zh: '蓝队' }),
          tx({ vi: 'Đội Vàng', en: 'Yellow Team', zh: '黄队' }),
          tx({ vi: 'Đội Lục', en: 'Green Team', zh: '绿队' }),
        ])
      : [];
  const snapshot = payload.questionsSnapshot.map((q, idx, arr) => ({
    ...q,
    isDoublePoints:
      Boolean(q.isDoublePoints) || (payload.doubleFinalQuestion && idx === arr.length - 1),
  }));

  games[id] = {
    id,
    courseId: payload.courseId ?? '',
    classId: payload.classId ?? '',
    quizId: payload.quizId ?? '',
    title: payload.title,
    gamePin,
    hostKey,
    gameMode,
    teamNames,
    musicTheme: payload.musicTheme ?? 'ENERGETIC',
    showQuestionOnPlayer: payload.showQuestionOnPlayer,
    requireStudentCode: payload.requireStudentCode,
    isLocked: false,
    isPaused: false,
    pausedRemainingMs: 0,
    doubleFinalQuestion: payload.doubleFinalQuestion,
    defaultTimeSec: payload.defaultTimeSec,
    questionsSnapshot: snapshot,
    state: 'LOBBY',
    currentQIndex: 0,
    questionStartedAtMs: 0,
    questionEndsAtMs: 0,
    stateVersion: 1,
    createdAt: new Date().toISOString(),
    players: [],
    answers: [],
  };
  writeLocalGames(games);
  saveGameHostKey(id, hostKey);
  broadcastGameUpdate(id);
  return { ok: true, sessionId: id, gamePin, hostKey };
}

export async function replayLiveGame(
  sessionId: string,
  opts?: { shuffleQuestions?: boolean; title?: string },
): Promise<{ ok: boolean; sessionId?: string; gamePin?: string; error?: string }> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{
      ok: boolean;
      sessionId: string;
      gamePin: string;
      hostKey?: string;
    }>('/api/game.php?action=replay', {
      method: 'POST',
      headers: buildHostHeaders(sessionId),
      body: JSON.stringify({
        sessionId,
        hostKey: getSavedGameHostKey(sessionId),
        shuffleQuestions: opts?.shuffleQuestions,
        title: opts?.title,
      }),
    });
    if (res.reachedJson) {
      if (res.ok && res.data?.sessionId) {
        if (res.data.hostKey) {
          saveGameHostKey(res.data.sessionId, res.data.hostKey);
        }
        return { ok: true, sessionId: res.data.sessionId, gamePin: res.data.gamePin };
      }
      return {
        ok: false,
        error:
          res.error ??
          tx({
            vi: 'Không thể mở lại phòng game.',
            en: 'Unable to reopen game room.',
            zh: '无法重新开启游戏房间。',
          }),
      };
    }
  }

  const games = readLocalGames();
  const src = games[sessionId];
  if (!src) {
    return {
      ok: false,
      error: tx({
        vi: 'Không tìm thấy phòng game gốc.',
        en: 'Original game room not found.',
        zh: '未找到原游戏房间。',
      }),
    };
  }
  const qs = [...src.questionsSnapshot];
  if (opts?.shuffleQuestions) {
    qs.sort(() => Math.random() - 0.5);
  }
  return createLiveGame({
    title: opts?.title?.trim() || src.title,
    courseId: src.courseId,
    gameMode: src.gameMode,
    teamNames: src.teamNames,
    musicTheme: src.musicTheme ?? 'ENERGETIC',
    showQuestionOnPlayer: src.showQuestionOnPlayer,
    requireStudentCode: src.requireStudentCode,
    doubleFinalQuestion: src.doubleFinalQuestion,
    defaultTimeSec: src.defaultTimeSec,
    questionsSnapshot: qs,
  });
}

export async function fetchGameSessionDeck(sessionId: string): Promise<{
  ok: boolean;
  deck?: CreateGamePayload;
  error?: string;
}> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{ ok: boolean; deck: CreateGamePayload }>(
      '/api/game.php?action=get_deck',
      {
        method: 'POST',
        headers: buildHostHeaders(sessionId),
        body: JSON.stringify({ sessionId, hostKey: getSavedGameHostKey(sessionId) }),
      },
    );
    if (res.reachedJson) {
      return res.ok && res.data?.deck
        ? { ok: true, deck: res.data.deck }
        : {
            ok: false,
            error:
              res.error ??
              tx({
                vi: 'Không thể tải bộ câu hỏi.',
                en: 'Unable to load question deck.',
                zh: '无法加载题组。',
              }),
          };
    }
  }

  const games = readLocalGames();
  const src = games[sessionId];
  if (!src) {
    return {
      ok: false,
      error: tx({
        vi: 'Không tìm thấy phòng game.',
        en: 'Game room not found.',
        zh: '未找到游戏房间。',
      }),
    };
  }
  return {
    ok: true,
    deck: {
      title: src.title,
      courseId: src.courseId,
      gameMode: src.gameMode,
      teamNames: src.teamNames,
      musicTheme: src.musicTheme ?? 'ENERGETIC',
      showQuestionOnPlayer: src.showQuestionOnPlayer,
      requireStudentCode: src.requireStudentCode,
      doubleFinalQuestion: src.doubleFinalQuestion,
      defaultTimeSec: src.defaultTimeSec,
      questionsSnapshot: src.questionsSnapshot,
    },
  };
}

export async function deleteLiveGame(sessionId: string): Promise<boolean> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{ ok: boolean }>('/api/game.php?action=delete', {
      method: 'POST',
      headers: buildHostHeaders(sessionId),
      body: JSON.stringify({ sessionId, hostKey: getSavedGameHostKey(sessionId) }),
    });
    if (res.reachedJson) {
      if (res.ok) removeSavedGameHostKey(sessionId);
      return res.ok;
    }
  }

  const games = readLocalGames();
  if (!games[sessionId]) return false;
  delete games[sessionId];
  writeLocalGames(games);
  removeSavedGameHostKey(sessionId);
  broadcastGameUpdate('*');
  return true;
}

export async function lookupGamePin(pin: string): Promise<{
  ok: boolean;
  sessionId?: string;
  title?: string;
  gameMode?: GameMode;
  teamNames?: string[];
  musicTheme?: GameMusicTheme;
  requireStudentCode?: boolean;
  isLocked?: boolean;
  error?: string;
}> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{
      ok: boolean;
      sessionId: string;
      title: string;
      gameMode?: GameMode;
      teamNames?: string[];
      musicTheme?: GameMusicTheme;
      requireStudentCode: boolean;
      isLocked: boolean;
    }>(`/api/game.php?action=lookup_pin&pin=${encodeURIComponent(pin.trim())}`, {
      method: 'GET',
    });
    if (res.reachedJson) {
      return res.ok && res.data
        ? res.data
        : {
            ok: false,
            error:
              res.error ??
              tx({
                vi: 'Mã PIN không hợp lệ.',
                en: 'Invalid PIN code.',
                zh: 'PIN 码无效。',
              }),
          };
    }
  }

  const games = readLocalGames();
  const found = Object.values(games).find(
    (g) => g.gamePin === pin.trim() && g.state !== 'ENDED',
  );
  if (!found) {
    return {
      ok: false,
      error: tx({
        vi: 'Mã PIN không tồn tại hoặc trò chơi đã kết thúc.',
        en: 'Game PIN does not exist or the game has ended.',
        zh: 'PIN 码不存在或游戏已结束。',
      }),
    };
  }
  return {
    ok: true,
    sessionId: found.id,
    title: found.title,
    gameMode: found.gameMode ?? 'CLASSIC',
    teamNames: found.teamNames ?? [],
    musicTheme: found.musicTheme ?? 'ENERGETIC',
    requireStudentCode: found.requireStudentCode,
    isLocked: found.isLocked,
  };
}

export async function joinLiveGame(params: {
  gamePin: string;
  nickname: string;
  studentCode?: string;
  teamName?: string;
  avatarId?: string;
}): Promise<{
  ok: boolean;
  sessionId?: string;
  playerId?: string;
  nickname?: string;
  teamName?: string;
  avatarId?: string;
  error?: string;
}> {
  const deviceToken = getOrCreateDeviceToken();
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{
      ok: boolean;
      sessionId: string;
      playerId: string;
      nickname: string;
      teamName?: string;
      avatarId?: string;
    }>('/api/game.php?action=join', {
      method: 'POST',
      body: JSON.stringify({ ...params, deviceToken }),
    });
    if (res.reachedJson) {
      return res.ok && res.data
        ? res.data
        : {
            ok: false,
            error:
              res.error ??
              tx({
                vi: 'Không thể tham gia phòng.',
                en: 'Unable to join room.',
                zh: '无法加入房间。',
              }),
          };
    }
  }

  const games = readLocalGames();
  const game = Object.values(games).find(
    (g) => g.gamePin === params.gamePin.trim() && g.state !== 'ENDED',
  );
  if (!game) {
    return {
      ok: false,
      error: tx({
        vi: 'Phòng game không tồn tại hoặc đã kết thúc.',
        en: 'Game room does not exist or has ended.',
        zh: '游戏房间不存在或已结束。',
      }),
    };
  }
  const cleanCode = (params.studentCode ?? '').trim().toUpperCase();
  const existing =
    game.players.find((p) => p.deviceToken === deviceToken) ??
    (cleanCode ? game.players.find((p) => p.studentCode === cleanCode) : undefined);
  if (existing) {
    if (existing.isKicked) {
      return {
        ok: false,
        error: tx({
          vi: 'Bạn đã bị giảng viên mời khỏi phòng chơi này.',
          en: 'You have been removed from this game room by the instructor.',
          zh: '您已被教师移出此游戏房间。',
        }),
      };
    }
    return {
      ok: true,
      sessionId: game.id,
      playerId: existing.id,
      nickname: existing.nickname,
      teamName: existing.teamName,
      avatarId: existing.avatarId,
    };
  }
  if (game.isLocked) {
    return {
      ok: false,
      error: tx({
        vi: 'Phòng chơi đã khóa.',
        en: 'Game room is locked.',
        zh: '游戏房间已锁定。',
      }),
    };
  }
  if (game.requireStudentCode && !cleanCode) {
    return {
      ok: false,
      error: tx({
        vi: 'Phòng này yêu cầu nhập MSSV.',
        en: 'This room requires a Student ID.',
        zh: '此房间需要输入学号。',
      }),
    };
  }
  const playerId = `gpl_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`;
  let assignedTeam = '';
  if (game.gameMode === 'TEAM') {
    const tNames = game.teamNames?.length
      ? game.teamNames
      : [
          tx({ vi: 'Đội Đỏ', en: 'Red Team', zh: '红队' }),
          tx({ vi: 'Đội Xanh', en: 'Blue Team', zh: '蓝队' }),
        ];
    if (params.teamName && tNames.includes(params.teamName)) {
      assignedTeam = params.teamName;
    } else {
      const counts = new Map<string, number>(tNames.map((t) => [t, 0]));
      for (const p of game.players) {
        if (!p.isKicked && p.teamName && counts.has(p.teamName)) {
          counts.set(p.teamName, (counts.get(p.teamName) ?? 0) + 1);
        }
      }
      assignedTeam = Array.from(counts.entries()).sort((a, b) => a[1] - b[1])[0][0];
    }
  }
  game.players.push({
    id: playerId,
    nickname: params.nickname.trim().slice(0, 40),
    studentCode: cleanCode,
    teamName: assignedTeam,
    avatarId: params.avatarId || 'fox',
    powerupType: '',
    fiftyFiftyUsed: false,
    deviceToken,
    score: 0,
    prevRank: 0,
    rank: game.players.length + 1,
    streak: 0,
    correctCount: 0,
    isKicked: false,
  });
  game.stateVersion += 1;
  writeLocalGames(games);
  broadcastGameUpdate(game.id);
  return {
    ok: true,
    sessionId: game.id,
    playerId,
    nickname: params.nickname.trim(),
    teamName: assignedTeam,
    avatarId: params.avatarId || 'fox',
  };
}

export async function sendGameReaction(gamePin: string, emoji: string): Promise<void> {
  if (await isPhpGameAvailable()) {
    await apiRequestDetailed('/api/game.php?action=react', {
      method: 'POST',
      body: JSON.stringify({ gamePin, emoji }),
    });
    return;
  }
  const games = readLocalGames();
  const game = Object.values(games).find((g) => g.gamePin === gamePin);
  if (!game) return;
  const cutoff = Date.now() - 5000;
  const next = (game.reactions ?? []).filter((r) => (r.t ?? 0) >= cutoff);
  next.push({
    id: `rx_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`,
    e: emoji,
    t: Date.now(),
  });
  game.reactions = next.slice(-25);
  writeLocalGames(games);
  broadcastGameUpdate(game.id);
}

export async function pollGameStatus(pin: string): Promise<GamePollResponse | null> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<GamePollResponse>(
      `/api/game.php?action=poll&pin=${encodeURIComponent(pin)}`,
      { method: 'GET' },
    );
    if (res.reachedJson && res.ok && res.data) {
      return res.data;
    }
  }

  const games = readLocalGames();
  const game = Object.values(games).find((g) => g.gamePin === pin);
  if (!game) return null;
  const activePlayers = game.players.filter((p) => !p.isKicked).length;
  const answered = game.answers.filter((a) => a.questionIndex === game.currentQIndex).length;
  const cutoff = Date.now() - 5000;
  const rx = (game.reactions ?? []).filter((r) => (r.t ?? 0) >= cutoff);
  return {
    ok: true,
    id: game.id,
    s: game.state,
    q: game.currentQIndex,
    v: game.stateVersion,
    start: game.questionStartedAtMs,
    end: game.questionEndsAtMs,
    now: Date.now(),
    pc: activePlayers,
    ac: answered,
    lk: game.isLocked ? 1 : 0,
    pa: game.isPaused ? 1 : 0,
    rem: game.pausedRemainingMs ?? 0,
    rx,
  };
}

export async function fetchGameHostView(sessionId: string): Promise<GameHostView | null> {
  if (await isPhpGameAvailable()) {
    const hk = getSavedGameHostKey(sessionId);
    const qs = new URLSearchParams({ sessionId });
    if (hk) qs.set('hostKey', hk);
    const res = await apiRequestDetailed<GameHostView>(
      `/api/game.php?action=host_view&${qs.toString()}`,
      {
        method: 'GET',
        headers: buildHostHeaders(sessionId),
      },
    );
    if (res.reachedJson && res.ok && res.data) {
      return res.data;
    }
  }

  const games = readLocalGames();
  const game = games[sessionId];
  if (!game) return null;
  const ranked = rankLocalPlayers(game);
  const ansRows = game.answers.filter((a) => a.questionIndex === game.currentQIndex);
  const optionCounts: Record<string, number> = {};
  const textBuckets = new Map<string, { label: string; count: number; isCorrect: boolean }>();
  let correctAnsweredCount = 0;
  for (const ar of ansRows) {
    if (ar.isCorrect) correctAnsweredCount += 1;
    if (typeof ar.answerPayload === 'string') {
      optionCounts[ar.answerPayload] = (optionCounts[ar.answerPayload] ?? 0) + 1;
      const label = ar.answerPayload.trim().slice(0, 60);
      if (label) {
        const key = label.toLowerCase();
        const existing = textBuckets.get(key) ?? { label, count: 0, isCorrect: ar.isCorrect };
        existing.count += 1;
        if (ar.isCorrect) existing.isCorrect = true;
        textBuckets.set(key, existing);
      }
    } else if (Array.isArray(ar.answerPayload)) {
      for (const id of ar.answerPayload) {
        optionCounts[id] = (optionCounts[id] ?? 0) + 1;
      }
    } else if (ar.answerPayload && typeof ar.answerPayload === 'object') {
      for (const [k, v] of Object.entries(ar.answerPayload)) {
        const key = `${k}:${v ? 'T' : 'F'}`;
        optionCounts[key] = (optionCounts[key] ?? 0) + 1;
      }
    }
  }
  const topAnswers = Array.from(textBuckets.values())
    .sort((a, b) => b.count - a.count)
    .slice(0, 5);

  const teamLeaderboard =
    game.gameMode === 'TEAM' ? rankLocalTeams(ranked, game.teamNames ?? []) : [];

  const questionStats: GameQuestionStat[] =
    game.state === 'ENDED'
      ? game.questionsSnapshot.map((qObj, qi) => {
          const rows = game.answers.filter((a) => a.questionIndex === qi);
          const tot = rows.length;
          const cor = rows.filter((a) => a.isCorrect).length;
          const sumMs = rows.reduce((acc, a) => acc + (a.responseTimeMs ?? 0), 0);
          return {
            questionIndex: qi,
            content: qObj.content,
            type: qObj.type,
            totalAnswered: tot,
            correctCount: cor,
            accuracyPct: tot > 0 ? Math.round((cor / tot) * 100) : 0,
            avgResponseMs: tot > 0 ? Math.round(sumMs / tot) : 0,
          };
        })
      : [];

  return {
    ok: true,
    session: {
      id: game.id,
      courseId: game.courseId ?? '',
      title: game.title,
      gamePin: game.gamePin,
      gameMode: game.gameMode ?? 'CLASSIC',
      teamNames: game.teamNames ?? [],
      musicTheme: game.musicTheme ?? 'ENERGETIC',
      showQuestionOnPlayer: game.showQuestionOnPlayer,
      requireStudentCode: game.requireStudentCode,
      isLocked: game.isLocked,
      isPaused: Boolean(game.isPaused),
      pausedRemainingMs: game.pausedRemainingMs ?? 0,
      doubleFinalQuestion: game.doubleFinalQuestion,
      state: game.state,
      currentQIndex: game.currentQIndex,
      totalQuestions: game.questionsSnapshot.length,
      questionStartedAtMs: game.questionStartedAtMs,
      questionEndsAtMs: game.questionEndsAtMs,
      stateVersion: game.stateVersion,
      serverNowMs: Date.now(),
    },
    currentQuestion: game.questionsSnapshot[game.currentQIndex] ?? null,
    players: ranked,
    teamLeaderboard,
    answeredCount: ansRows.length,
    correctAnsweredCount,
    optionCounts,
    topAnswers,
    questionStats,
  };
}

export async function adjustGameTimer(
  sessionId: string,
  mode: 'PAUSE' | 'RESUME' | 'ADD_TIME',
  addSec = 10,
): Promise<boolean> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{ ok: boolean }>('/api/game.php?action=adjust_timer', {
      method: 'POST',
      headers: buildHostHeaders(sessionId),
      body: JSON.stringify({
        sessionId,
        hostKey: getSavedGameHostKey(sessionId),
        mode,
        addSec,
      }),
    });
    if (res.reachedJson) return res.ok;
  }

  const games = readLocalGames();
  const game = games[sessionId];
  if (!game || game.state !== 'QUESTION_ACTIVE') return false;
  const now = Date.now();
  if (mode === 'PAUSE' && !game.isPaused) {
    game.pausedRemainingMs = Math.max(1000, game.questionEndsAtMs - now);
    game.isPaused = true;
  } else if (mode === 'RESUME' && game.isPaused) {
    const rem = Math.max(1000, game.pausedRemainingMs ?? 5000);
    const span = Math.max(rem, game.questionEndsAtMs - game.questionStartedAtMs);
    game.questionEndsAtMs = now + rem;
    game.questionStartedAtMs = game.questionEndsAtMs - span;
    game.isPaused = false;
    game.pausedRemainingMs = 0;
  } else if (mode === 'ADD_TIME') {
    const delta = addSec * 1000;
    if (game.isPaused) {
      game.pausedRemainingMs = (game.pausedRemainingMs ?? 0) + delta;
    } else {
      game.questionEndsAtMs = Math.max(now, game.questionEndsAtMs) + delta;
    }
  }
  game.stateVersion += 1;
  writeLocalGames(games);
  broadcastGameUpdate(sessionId);
  return true;
}

export async function updateGameMusicTheme(
  sessionId: string,
  musicTheme: GameMusicTheme,
): Promise<boolean> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{ ok: boolean }>('/api/game.php?action=update_music', {
      method: 'POST',
      headers: buildHostHeaders(sessionId),
      body: JSON.stringify({
        sessionId,
        hostKey: getSavedGameHostKey(sessionId),
        musicTheme,
      }),
    });
    if (res.reachedJson) return res.ok;
  }

  const games = readLocalGames();
  const game = games[sessionId];
  if (!game) return false;
  game.musicTheme = musicTheme;
  game.stateVersion += 1;
  writeLocalGames(games);
  broadcastGameUpdate(sessionId);
  return true;
}

export async function advanceGameState(
  sessionId: string,
  targetState?: GameState,
): Promise<boolean> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{ ok: boolean }>('/api/game.php?action=next_state', {
      method: 'POST',
      headers: buildHostHeaders(sessionId),
      body: JSON.stringify({
        sessionId,
        hostKey: getSavedGameHostKey(sessionId),
        targetState,
      }),
    });
    if (res.reachedJson) return res.ok;
  }

  const games = readLocalGames();
  const game = games[sessionId];
  if (!game) return false;
  const totalQ = game.questionsSnapshot.length;
  const now = Date.now();
  game.isPaused = false;
  game.pausedRemainingMs = 0;

  if (targetState) {
    game.state = targetState;
  } else if (game.state === 'LOBBY') {
    game.currentQIndex = 0;
    game.state = 'QUESTION_INTRO';
    game.questionStartedAtMs = now;
    game.questionEndsAtMs = now + 3000;
  } else if (game.state === 'QUESTION_INTRO') {
    game.state = 'QUESTION_ACTIVE';
    const qTime = game.questionsSnapshot[game.currentQIndex]?.timeLimitSec ?? game.defaultTimeSec;
    game.questionStartedAtMs = now;
    game.questionEndsAtMs = now + qTime * 1000;
    const ranked = rankLocalPlayers(game);
    for (const p of game.players) {
      const r = ranked.find((rp) => rp.id === p.id);
      if (r) p.prevRank = r.rank;
    }
  } else if (game.state === 'QUESTION_ACTIVE') {
    game.state = 'QUESTION_RESULT';
    game.questionEndsAtMs = now;
  } else if (game.state === 'QUESTION_RESULT') {
    game.state = game.currentQIndex + 1 >= totalQ ? 'ENDED' : 'LEADERBOARD';
  } else if (game.state === 'LEADERBOARD') {
    if (game.currentQIndex + 1 >= totalQ) {
      game.state = 'ENDED';
    } else {
      game.currentQIndex += 1;
      game.state = 'QUESTION_INTRO';
      game.questionStartedAtMs = now;
      game.questionEndsAtMs = now + 3000;
    }
  }
  game.stateVersion += 1;
  writeLocalGames(games);
  broadcastGameUpdate(sessionId);
  return true;
}

export async function toggleGameLock(sessionId: string): Promise<boolean | null> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{ ok: boolean; isLocked: boolean }>(
      '/api/game.php?action=toggle_lock',
      {
        method: 'POST',
        headers: buildHostHeaders(sessionId),
        body: JSON.stringify({ sessionId, hostKey: getSavedGameHostKey(sessionId) }),
      },
    );
    if (res.reachedJson && res.ok && res.data) return res.data.isLocked;
  }
  const games = readLocalGames();
  const game = games[sessionId];
  if (!game) return null;
  game.isLocked = !game.isLocked;
  game.stateVersion += 1;
  writeLocalGames(games);
  broadcastGameUpdate(sessionId);
  return game.isLocked;
}

export async function kickGamePlayer(sessionId: string, playerId: string): Promise<boolean> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{ ok: boolean }>('/api/game.php?action=kick_player', {
      method: 'POST',
      headers: buildHostHeaders(sessionId),
      body: JSON.stringify({ sessionId, playerId, hostKey: getSavedGameHostKey(sessionId) }),
    });
    if (res.reachedJson) return res.ok;
  }
  const games = readLocalGames();
  const game = games[sessionId];
  if (!game) return false;
  const p = game.players.find((x) => x.id === playerId);
  if (p) p.isKicked = true;
  game.stateVersion += 1;
  writeLocalGames(games);
  broadcastGameUpdate(sessionId);
  return true;
}

export async function fetchGamePlayerView(
  sessionId: string,
  playerId: string,
): Promise<{ ok: boolean; data?: GamePlayerView; error?: string }> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<GamePlayerView>(
      `/api/game.php?action=player_state&sessionId=${encodeURIComponent(sessionId)}&playerId=${encodeURIComponent(playerId)}`,
      { method: 'GET' },
    );
    if (res.reachedJson) {
      return res.ok && res.data
        ? { ok: true, data: res.data }
        : {
            ok: false,
            error:
              res.error ??
              tx({
                vi: 'Không thể tải trạng thái.',
                en: 'Unable to load status.',
                zh: '无法加载状态。',
              }),
          };
    }
  }

  const games = readLocalGames();
  const game = games[sessionId];
  if (!game) {
    return {
      ok: false,
      error: tx({
        vi: 'Không tìm thấy phòng game.',
        en: 'Game room not found.',
        zh: '未找到游戏房间。',
      }),
    };
  }
  const player = game.players.find((p) => p.id === playerId && !p.isKicked);
  if (!player) {
    return {
      ok: false,
      error: tx({
        vi: 'Bạn đã bị mời khỏi phòng hoặc phiên không tồn tại.',
        en: 'You were removed from the room or the session does not exist.',
        zh: '您已被移出房间或场次不存在。',
      }),
    };
  }

  const ranked = rankLocalPlayers(game);
  const idx = ranked.findIndex((r) => r.id === playerId);
  const myRank = idx >= 0 ? ranked[idx].rank : 0;
  const gapToAbove = idx > 0 ? Math.max(0, ranked[idx - 1].score - ranked[idx].score) : 0;
  const curQ = game.questionsSnapshot[game.currentQIndex] ?? null;
  const reveal =
    game.state === 'QUESTION_RESULT' ||
    game.state === 'LEADERBOARD' ||
    game.state === 'ENDED';
  const myAns = game.answers.find(
    (a) => a.playerId === playerId && a.questionIndex === game.currentQIndex,
  );

  const teamLeaderboard =
    game.gameMode === 'TEAM' ? rankLocalTeams(ranked, game.teamNames ?? []) : [];
  const myTeamRank =
    teamLeaderboard.find((t) => t.teamName === (player.teamName ?? ''))?.rank ?? 0;

  return {
    ok: true,
    data: {
      ok: true,
      session: {
        id: game.id,
        title: game.title,
        gamePin: game.gamePin,
        gameMode: game.gameMode ?? 'CLASSIC',
        teamNames: game.teamNames ?? [],
        musicTheme: game.musicTheme ?? 'ENERGETIC',
        showQuestionOnPlayer: game.showQuestionOnPlayer,
        requireStudentCode: game.requireStudentCode,
        isLocked: game.isLocked,
        isPaused: Boolean(game.isPaused),
        pausedRemainingMs: game.pausedRemainingMs ?? 0,
        doubleFinalQuestion: game.doubleFinalQuestion,
        state: game.state,
        currentQIndex: game.currentQIndex,
        totalQuestions: game.questionsSnapshot.length,
        questionStartedAtMs: game.questionStartedAtMs,
        questionEndsAtMs: game.questionEndsAtMs,
        stateVersion: game.stateVersion,
        serverNowMs: Date.now(),
      },
      player: {
        id: player.id,
        nickname: player.nickname,
        studentCode: player.studentCode,
        teamName: player.teamName ?? '',
        teamRank: myTeamRank,
        avatarId: player.avatarId ?? 'fox',
        powerupType: player.powerupType ?? '',
        fiftyFiftyUsed: Boolean(player.fiftyFiftyUsed),
        score: player.score,
        prevRank: player.prevRank,
        rank: myRank,
        gapToAbove,
        streak: player.streak,
        correctCount: player.correctCount,
        totalPlayers: ranked.length,
      },
      question: curQ ? sanitizeLocalQuestion(curQ, game.showQuestionOnPlayer, reveal) : null,
      myAnswer: myAns
        ? {
            answerPayload: myAns.answerPayload,
            isCorrect: myAns.isCorrect,
            earnedRatio: myAns.earnedRatio,
            pointsEarned: myAns.pointsEarned,
          }
        : null,
    },
  };
}

export async function useGameFiftyFifty(params: {
  sessionId: string;
  playerId: string;
  questionIndex: number;
}): Promise<{ ok: boolean; hiddenOptionIds?: string[]; error?: string }> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{ ok: boolean; hiddenOptionIds: string[] }>(
      '/api/game.php?action=use_fifty_fifty',
      {
        method: 'POST',
        body: JSON.stringify(params),
      },
    );
    if (res.reachedJson) {
      return res.ok && res.data?.hiddenOptionIds
        ? { ok: true, hiddenOptionIds: res.data.hiddenOptionIds }
        : {
            ok: false,
            error:
              res.error ??
              tx({
                vi: 'Không thể dùng trợ giúp 50:50.',
                en: 'Unable to use 50:50 lifeline.',
                zh: '无法使用 50:50 提示。',
              }),
          };
    }
  }

  const games = readLocalGames();
  const game = games[params.sessionId];
  if (!game || game.state !== 'QUESTION_ACTIVE' || game.currentQIndex !== params.questionIndex) {
    return {
      ok: false,
      error: tx({
        vi: 'Không thể dùng trợ giúp 50:50 lúc này.',
        en: 'Cannot use 50:50 lifeline right now.',
        zh: '当前无法使用 50:50 提示。',
      }),
    };
  }
  const player = game.players.find((p) => p.id === params.playerId && !p.isKicked);
  if (!player) {
    return {
      ok: false,
      error: tx({
        vi: 'Người chơi không hợp lệ.',
        en: 'Invalid player.',
        zh: '无效的玩家。',
      }),
    };
  }
  if (player.fiftyFiftyUsed) {
    return {
      ok: false,
      error: tx({
        vi: 'Bạn đã dùng quyền trợ giúp 50:50 trong trận này rồi.',
        en: 'You have already used the 50:50 lifeline in this match.',
        zh: '您在本场比赛中已使用过 50:50 提示。',
      }),
    };
  }
  const curQ = game.questionsSnapshot[params.questionIndex];
  if (!curQ || curQ.type !== 'SINGLE_CHOICE' || (curQ.options?.length ?? 0) < 3) {
    return {
      ok: false,
      error: tx({
        vi: 'Trợ giúp 50:50 chỉ dùng cho câu chọn 1 đáp án (từ 3 phương án).',
        en: '50:50 lifeline is only available for single-choice questions with 3+ options.',
        zh: '50:50 提示仅适用于至少 3 个选项的单选题。',
      }),
    };
  }
  const correctSet = new Set(curQ.correctOptionIds ?? []);
  const wrongIds = (curQ.options ?? [])
    .map((o) => o.id)
    .filter((oid) => !correctSet.has(oid));
  wrongIds.sort(() => Math.random() - 0.5);
  const removeCount = Math.min(2, wrongIds.length, (curQ.options?.length ?? 4) - 2);
  const hiddenOptionIds = wrongIds.slice(0, Math.max(1, removeCount));
  player.fiftyFiftyUsed = true;
  game.stateVersion += 1;
  writeLocalGames(games);
  broadcastGameUpdate(game.id);
  return { ok: true, hiddenOptionIds };
}

export async function submitGameAnswer(params: {
  sessionId: string;
  playerId: string;
  questionIndex: number;
  answerPayload: string | string[] | Record<string, boolean>;
  usePowerup?: PowerupType;
}): Promise<{ ok: boolean; error?: string }> {
  if (await isPhpGameAvailable()) {
    const res = await apiRequestDetailed<{ ok: boolean }>('/api/game.php?action=answer', {
      method: 'POST',
      body: JSON.stringify(params),
    });
    if (res.reachedJson) {
      return res.ok ? { ok: true } : { ok: false, error: res.error };
    }
  }

  const games = readLocalGames();
  const game = games[params.sessionId];
  if (!game) {
    return {
      ok: false,
      error: tx({
        vi: 'Không tìm thấy phòng.',
        en: 'Room not found.',
        zh: '未找到房间。',
      }),
    };
  }
  const now = Date.now();
  if (params.questionIndex !== game.currentQIndex) {
    return {
      ok: false,
      error: tx({
        vi: 'Câu hỏi đã chuyển.',
        en: 'Question has already moved on.',
        zh: '题目已切换。',
      }),
    };
  }
  if (game.isPaused) {
    return {
      ok: false,
      error: tx({
        vi: 'Trò chơi đang tạm dừng.',
        en: 'Game is currently paused.',
        zh: '游戏当前已暂停。',
      }),
    };
  }
  if (
    game.state !== 'QUESTION_ACTIVE' &&
    !(game.state === 'QUESTION_RESULT' && now <= game.questionEndsAtMs + 1500)
  ) {
    return {
      ok: false,
      error: tx({
        vi: 'Đã hết thời gian trả lời.',
        en: 'Time is up for this question.',
        zh: '本题答题时间已结束。',
      }),
    };
  }
  const dup = game.answers.find(
    (a) => a.playerId === params.playerId && a.questionIndex === params.questionIndex,
  );
  if (dup) return { ok: true };

  const player = game.players.find((p) => p.id === params.playerId && !p.isKicked);
  const curQ = game.questionsSnapshot[params.questionIndex];
  if (!player || !curQ) {
    return {
      ok: false,
      error: tx({
        vi: 'Dữ liệu không hợp lệ.',
        en: 'Invalid submission data.',
        zh: '提交数据无效。',
      }),
    };
  }

  const timeLimitMs = Math.max(1000, curQ.timeLimitSec * 1000);
  const responseTimeMs = Math.max(0, Math.min(timeLimitMs, now - game.questionStartedAtMs));
  const { isCorrect, earnedRatio } = gradeLocalAnswer(curQ, params.answerPayload);

  const isFinal = params.questionIndex === game.questionsSnapshot.length - 1;
  const isDoubleQuestion = Boolean(curQ.isDoublePoints) || (isFinal && game.doubleFinalQuestion);
  const multiplier = isDoubleQuestion ? 2 : 1;
  const basePoints = 1000 * multiplier;
  const ownedPowerup: PowerupType = player.powerupType ?? '';
  const usedPowerup: PowerupType =
    params.usePowerup && params.usePowerup === ownedPowerup ? params.usePowerup : '';
  let nextPowerup: PowerupType = usedPowerup ? '' : ownedPowerup;

  let pointsEarned = 0;
  let newStreak = 0;
  if (earnedRatio > 0) {
    const timeRatio = Math.min(1, Math.max(0, responseTimeMs / timeLimitMs));
    const speedScore = Math.round(basePoints * earnedRatio * (1 - timeRatio / 2));
    let streakBonus = 0;
    if (earnedRatio >= 0.999) {
      newStreak = player.streak + 1;
      streakBonus = Math.min((newStreak - 1) * 100, 300);
    } else if (earnedRatio >= 0.5) {
      newStreak = player.streak;
    } else if (usedPowerup === 'SHIELD') {
      newStreak = player.streak;
    }
    pointsEarned = speedScore + streakBonus;
    if (usedPowerup === 'DOUBLE_PTS') {
      pointsEarned *= 2;
    }
  } else if (usedPowerup === 'SHIELD') {
    newStreak = player.streak;
  }

  if (newStreak >= 2 && newStreak % 2 === 0 && !nextPowerup) {
    nextPowerup = Math.random() < 0.5 ? 'DOUBLE_PTS' : 'SHIELD';
  }

  player.score += pointsEarned;
  player.streak = newStreak;
  player.powerupType = nextPowerup;
  if (isCorrect) player.correctCount += 1;

  game.answers.push({
    playerId: params.playerId,
    questionIndex: params.questionIndex,
    answerPayload: params.answerPayload,
    isCorrect,
    earnedRatio,
    responseTimeMs,
    pointsEarned,
  });
  game.stateVersion += 1;
  writeLocalGames(games);
  broadcastGameUpdate(game.id);
  return { ok: true };
}

// ==================== KAHOOT CLASSES & MULTI-QUIZ API ====================

function hasInstructorToken(): boolean {
  return Boolean(getStoredAdminToken());
}

function readLocalKahootClasses(): KahootClassItem[] {
  try {
    const raw = localStorage.getItem(LOCAL_KAHOOT_CLASSES_KEY);
    const parsed = raw ? (JSON.parse(raw) as KahootClassItem[]) : [];
    return Array.isArray(parsed) ? parsed : [];
  } catch {
    return [];
  }
}

function writeLocalKahootClasses(list: KahootClassItem[]): void {
  try {
    localStorage.setItem(LOCAL_KAHOOT_CLASSES_KEY, JSON.stringify(list));
  } catch {
    // Ignore storage errors
  }
}

function readLocalKahootQuizzes(): KahootQuizDetail[] {
  try {
    const raw = localStorage.getItem(LOCAL_KAHOOT_QUIZZES_KEY);
    const parsed = raw ? (JSON.parse(raw) as KahootQuizDetail[]) : [];
    return Array.isArray(parsed) ? parsed : [];
  } catch {
    return [];
  }
}

function writeLocalKahootQuizzes(list: KahootQuizDetail[]): void {
  try {
    localStorage.setItem(LOCAL_KAHOOT_QUIZZES_KEY, JSON.stringify(list));
  } catch {
    // Ignore storage errors
  }
}

export async function fetchKahootClasses(): Promise<KahootClassItem[]> {
  if (hasInstructorToken() && (await isPhpGameAvailable())) {
    const res = await apiRequestDetailed<{ ok: boolean; classes: KahootClassItem[] }>(
      '/api/game.php?action=list_classes',
      { method: 'GET' },
    );
    if (res.reachedJson && res.ok && res.data?.classes) {
      return res.data.classes;
    }
  }

  const classes = readLocalKahootClasses();
  const quizzes = readLocalKahootQuizzes();
  const games = Object.values(readLocalGames());
  return classes
    .map((c) => ({
      ...c,
      quizCount: quizzes.filter((q) => q.classId === c.id).length,
      sessionCount: games.filter((g) => g.classId === c.id).length,
    }))
    .sort((a, b) => b.updatedAt.localeCompare(a.updatedAt));
}

export async function saveKahootClass(payload: {
  id?: string;
  name: string;
  classCode?: string;
  semester?: string;
  colorTheme?: KahootClassColor;
  description?: string;
}): Promise<{ ok: boolean; classItem?: KahootClassItem; error?: string }> {
  if (hasInstructorToken() && (await isPhpGameAvailable())) {
    const res = await apiRequestDetailed<{
      ok: boolean;
      classItem: KahootClassItem;
      error?: string;
    }>('/api/game.php?action=save_class', {
      method: 'POST',
      body: JSON.stringify(payload),
    });
    if (res.reachedJson) {
      return res.ok && res.data?.classItem
        ? { ok: true, classItem: res.data.classItem }
        : {
            ok: false,
            error:
              res.error ??
              tx({
                vi: 'Không thể lưu lớp học.',
                en: 'Unable to save class.',
                zh: '无法保存班级。',
              }),
          };
    }
  }

  const name = payload.name.trim();
  if (!name) {
    return {
      ok: false,
      error: tx({
        vi: 'Vui lòng nhập tên lớp học.',
        en: 'Please enter a class name.',
        zh: '请输入班级名称。',
      }),
    };
  }
  const now = new Date().toISOString();
  const list = readLocalKahootClasses();
  const existingIdx = payload.id ? list.findIndex((c) => c.id === payload.id) : -1;
  const item: KahootClassItem =
    existingIdx >= 0
      ? {
          ...list[existingIdx],
          name,
          classCode: (payload.classCode ?? '').trim(),
          semester: (payload.semester ?? '').trim(),
          colorTheme: payload.colorTheme ?? list[existingIdx].colorTheme ?? 'indigo',
          description: (payload.description ?? '').trim(),
          updatedAt: now,
        }
      : {
          id: `kcls_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`,
          ownerId: 'LOCAL_USER',
          name,
          classCode: (payload.classCode ?? '').trim(),
          semester: (payload.semester ?? '').trim(),
          colorTheme: payload.colorTheme ?? 'indigo',
          description: (payload.description ?? '').trim(),
          quizCount: 0,
          sessionCount: 0,
          createdAt: now,
          updatedAt: now,
        };
  const next =
    existingIdx >= 0
      ? list.map((c, i) => (i === existingIdx ? item : c))
      : [item, ...list];
  writeLocalKahootClasses(next);
  return { ok: true, classItem: item };
}

export async function deleteKahootClass(classId: string): Promise<boolean> {
  if (hasInstructorToken() && (await isPhpGameAvailable())) {
    const res = await apiRequestDetailed<{ ok: boolean }>('/api/game.php?action=delete_class', {
      method: 'POST',
      body: JSON.stringify({ classId }),
    });
    if (res.reachedJson) return res.ok;
  }

  writeLocalKahootClasses(readLocalKahootClasses().filter((c) => c.id !== classId));
  writeLocalKahootQuizzes(readLocalKahootQuizzes().filter((q) => q.classId !== classId));
  return true;
}

export async function fetchKahootQuizzes(classId?: string): Promise<KahootQuizSummary[]> {
  if (hasInstructorToken() && (await isPhpGameAvailable())) {
    const qs = classId ? `&classId=${encodeURIComponent(classId)}` : '';
    const res = await apiRequestDetailed<{ ok: boolean; quizzes: KahootQuizSummary[] }>(
      `/api/game.php?action=list_quizzes${qs}`,
      { method: 'GET' },
    );
    if (res.reachedJson && res.ok && res.data?.quizzes) {
      return res.data.quizzes;
    }
  }

  const list = readLocalKahootQuizzes();
  return list
    .filter((q) => (!classId ? true : q.classId === classId))
    .sort((a, b) => b.updatedAt.localeCompare(a.updatedAt))
    .map(({ questionsSnapshot, ...summary }) => ({
      ...summary,
      questionCount: questionsSnapshot.length,
    }));
}

export async function fetchKahootQuizDetail(
  quizId: string,
): Promise<{ ok: boolean; quiz?: KahootQuizDetail; error?: string }> {
  if (hasInstructorToken() && (await isPhpGameAvailable())) {
    const res = await apiRequestDetailed<{ ok: boolean; quiz: KahootQuizDetail }>(
      `/api/game.php?action=get_quiz&quizId=${encodeURIComponent(quizId)}`,
      { method: 'GET' },
    );
    if (res.reachedJson) {
      return res.ok && res.data?.quiz
        ? { ok: true, quiz: res.data.quiz }
        : {
            ok: false,
            error:
              res.error ??
              tx({
                vi: 'Không tải được bài thi.',
                en: 'Unable to load quiz.',
                zh: '无法加载测验。',
              }),
          };
    }
  }

  const found = readLocalKahootQuizzes().find((q) => q.id === quizId);
  return found
    ? { ok: true, quiz: found }
    : {
        ok: false,
        error: tx({
          vi: 'Không tìm thấy bài thi.',
          en: 'Quiz not found.',
          zh: '未找到测验。',
        }),
      };
}

export async function saveKahootQuiz(payload: {
  id?: string;
  classId: string;
  title: string;
  description?: string;
  gameMode: GameMode;
  teamNames: string[];
  musicTheme: GameMusicTheme;
  showQuestionOnPlayer: boolean;
  requireStudentCode: boolean;
  doubleFinalQuestion: boolean;
  defaultTimeSec: number;
  questionsSnapshot: GameQuestionSnapshot[];
}): Promise<{ ok: boolean; quiz?: KahootQuizDetail; error?: string }> {
  if (hasInstructorToken() && (await isPhpGameAvailable())) {
    const res = await apiRequestDetailed<{
      ok: boolean;
      quiz: KahootQuizDetail;
      error?: string;
    }>('/api/game.php?action=save_quiz', {
      method: 'POST',
      body: JSON.stringify(payload),
    });
    if (res.reachedJson) {
      return res.ok && res.data?.quiz
        ? { ok: true, quiz: res.data.quiz }
        : {
            ok: false,
            error:
              res.error ??
              tx({
                vi: 'Không thể lưu bài thi.',
                en: 'Unable to save quiz.',
                zh: '无法保存测验。',
              }),
          };
    }
  }

  if (!payload.classId) {
    return {
      ok: false,
      error: tx({
        vi: 'Vui lòng chọn lớp học.',
        en: 'Please select a class.',
        zh: '请选择班级。',
      }),
    };
  }
  if (!payload.title.trim()) {
    return {
      ok: false,
      error: tx({
        vi: 'Vui lòng nhập tên bài thi.',
        en: 'Please enter a quiz title.',
        zh: '请输入测验标题。',
      }),
    };
  }
  if (payload.questionsSnapshot.length === 0) {
    return {
      ok: false,
      error: tx({
        vi: 'Bài thi cần ít nhất 1 câu hỏi.',
        en: 'Quiz requires at least 1 question.',
        zh: '测验至少需要 1 道题目。',
      }),
    };
  }

  const now = new Date().toISOString();
  const list = readLocalKahootQuizzes();
  const existingIdx = payload.id ? list.findIndex((q) => q.id === payload.id) : -1;
  const item: KahootQuizDetail =
    existingIdx >= 0
      ? {
          ...list[existingIdx],
          classId: payload.classId,
          title: payload.title.trim(),
          description: (payload.description ?? '').trim(),
          gameMode: payload.gameMode,
          teamNames: payload.teamNames,
          musicTheme: payload.musicTheme,
          showQuestionOnPlayer: payload.showQuestionOnPlayer,
          requireStudentCode: payload.requireStudentCode,
          doubleFinalQuestion: payload.doubleFinalQuestion,
          defaultTimeSec: payload.defaultTimeSec,
          questionsSnapshot: payload.questionsSnapshot,
          questionCount: payload.questionsSnapshot.length,
          updatedAt: now,
        }
      : {
          id: `kquiz_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`,
          classId: payload.classId,
          ownerId: 'LOCAL_USER',
          title: payload.title.trim(),
          description: (payload.description ?? '').trim(),
          gameMode: payload.gameMode,
          teamNames: payload.teamNames,
          musicTheme: payload.musicTheme,
          showQuestionOnPlayer: payload.showQuestionOnPlayer,
          requireStudentCode: payload.requireStudentCode,
          doubleFinalQuestion: payload.doubleFinalQuestion,
          defaultTimeSec: payload.defaultTimeSec,
          questionsSnapshot: payload.questionsSnapshot,
          questionCount: payload.questionsSnapshot.length,
          playCount: 0,
          lastPlayedAt: null,
          createdAt: now,
          updatedAt: now,
        };

  const next =
    existingIdx >= 0
      ? list.map((q, i) => (i === existingIdx ? item : q))
      : [item, ...list];
  writeLocalKahootQuizzes(next);
  return { ok: true, quiz: item };
}

export async function duplicateKahootQuiz(
  quizId: string,
  targetClassId?: string,
  title?: string,
): Promise<{ ok: boolean; quizId?: string; error?: string }> {
  if (hasInstructorToken() && (await isPhpGameAvailable())) {
    const res = await apiRequestDetailed<{
      ok: boolean;
      quizId: string;
      error?: string;
    }>('/api/game.php?action=duplicate_quiz', {
      method: 'POST',
      body: JSON.stringify({ quizId, targetClassId, title }),
    });
    if (res.reachedJson) {
      return res.ok && res.data?.quizId
        ? { ok: true, quizId: res.data.quizId }
        : {
            ok: false,
            error:
              res.error ??
              tx({
                vi: 'Không thể nhân bản bài thi.',
                en: 'Unable to duplicate quiz.',
                zh: '无法复制测验。',
              }),
          };
    }
  }

  const list = readLocalKahootQuizzes();
  const src = list.find((q) => q.id === quizId);
  if (!src) {
    return {
      ok: false,
      error: tx({
        vi: 'Không tìm thấy bài thi gốc.',
        en: 'Original quiz not found.',
        zh: '未找到原测验。',
      }),
    };
  }
  const destClassId = targetClassId || src.classId;
  const now = new Date().toISOString();
  const newId = `kquiz_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`;
  const copy: KahootQuizDetail = {
    ...src,
    id: newId,
    classId: destClassId,
    title:
      title?.trim() ||
      (destClassId === src.classId
        ? `${src.title} ${tx({ vi: '(bản sao)', en: '(copy)', zh: '(副本)' })}`
        : src.title),
    playCount: 0,
    lastPlayedAt: null,
    createdAt: now,
    updatedAt: now,
  };
  writeLocalKahootQuizzes([copy, ...list]);
  return { ok: true, quizId: newId };
}

export async function deleteKahootQuiz(quizId: string): Promise<boolean> {
  if (hasInstructorToken() && (await isPhpGameAvailable())) {
    const res = await apiRequestDetailed<{ ok: boolean }>('/api/game.php?action=delete_quiz', {
      method: 'POST',
      body: JSON.stringify({ quizId }),
    });
    if (res.reachedJson) return res.ok;
  }

  writeLocalKahootQuizzes(readLocalKahootQuizzes().filter((q) => q.id !== quizId));
  return true;
}

export async function launchKahootQuiz(
  quizId: string,
  opts?: { shuffleQuestions?: boolean },
): Promise<{ ok: boolean; sessionId?: string; gamePin?: string; error?: string }> {
  if (hasInstructorToken() && (await isPhpGameAvailable())) {
    const res = await apiRequestDetailed<{
      ok: boolean;
      sessionId: string;
      gamePin: string;
      hostKey?: string;
    }>('/api/game.php?action=launch_quiz', {
      method: 'POST',
      body: JSON.stringify({ quizId, shuffleQuestions: opts?.shuffleQuestions }),
    });
    if (res.reachedJson) {
      if (res.ok && res.data?.sessionId) {
        if (res.data.hostKey) saveGameHostKey(res.data.sessionId, res.data.hostKey);
        return { ok: true, sessionId: res.data.sessionId, gamePin: res.data.gamePin };
      }
      return {
        ok: false,
        error:
          res.error ??
          tx({
            vi: 'Không thể mở phòng thi từ bài này.',
            en: 'Unable to launch game room from this quiz.',
            zh: '无法从此测验开启游戏房间。',
          }),
      };
    }
  }

  const list = readLocalKahootQuizzes();
  const quiz = list.find((q) => q.id === quizId);
  if (!quiz) {
    return {
      ok: false,
      error: tx({
        vi: 'Không tìm thấy bài thi.',
        en: 'Quiz not found.',
        zh: '未找到测验。',
      }),
    };
  }
  const qs = opts?.shuffleQuestions
    ? [...quiz.questionsSnapshot].sort(() => Math.random() - 0.5)
    : quiz.questionsSnapshot;

  const created = await createLiveGame({
    title: quiz.title,
    classId: quiz.classId,
    quizId: quiz.id,
    gameMode: quiz.gameMode,
    teamNames: quiz.teamNames,
    musicTheme: quiz.musicTheme,
    showQuestionOnPlayer: quiz.showQuestionOnPlayer,
    requireStudentCode: quiz.requireStudentCode,
    doubleFinalQuestion: quiz.doubleFinalQuestion,
    defaultTimeSec: quiz.defaultTimeSec,
    questionsSnapshot: qs,
  });
  if (created.ok) {
    const now = new Date().toISOString();
    writeLocalKahootQuizzes(
      list.map((q) =>
        q.id === quizId
          ? { ...q, playCount: q.playCount + 1, lastPlayedAt: now }
          : q,
      ),
    );
  }
  return created;
}

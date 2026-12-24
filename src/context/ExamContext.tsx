import React, {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useMemo,
  useRef,
  useState,
} from 'react';
import {
  SEED_ATTEMPTS,
  SEED_COURSES,
  SEED_EMAIL_LOGS,
  SEED_EXAMS,
  SEED_QUESTIONS,
} from '../data/seedEconomicsData';
import {
  ADMIN_TOKEN_KEY,
  apiRequest,
  apiRequestDetailed,
  buildAttemptAuthHeaders,
  clearStoredAdminToken,
  getOrCreateBrowserId,
  getOrCreateDeviceToken,
  getStoredAdminToken,
  pingPhpApi,
  readLocalDemoMailerQuota,
  saveLocalDemoMailerQuota,
  setStoredAdminToken,
  setStoredAttemptToken,
  STORAGE_KEY,
  SYNC_CHANNEL_NAME,
  localizeServerMessage,
} from '../services/apiClient';
import {
  publishRealtimeSignal,
  subscribeRealtimeSignal,
} from '../services/firebaseRealtime';
import { getIntlLocale, tx } from '../i18n/i18nService.ts';
import {
  canStudentEnterLobby,
  isAttemptEligibleForClockReset,
  pickDefaultAvatarId,
  resolveAttemptAvatarId,
} from '../utils/examWaitingRoom';
import type {
  AttemptAnswer,
  Course,
  EmailLogEntry,
  Exam,
  ExamAttempt,
  ExamShift,
  InstructorUser,
  KeystrokeTelemetry,
  LobbyPeerEntry,
  Question,
  RubricSlot,
  ViolationEvent,
} from '../types/exam';
import { buildExamCsvContent } from '../utils/csvExport';
import { normalizeRosterDob, normalizeRosterText } from '../utils/studentRosterXlsx';
import {
  buildAssignedQuestions,
  computeChapterMastery,
  gradeAnswer,
  gradeMicroEssayRubric,
  recalculateAttemptScores,
} from '../utils/dynamicQuestionEngine';
import type {
  AuthActionResult,
  ExamContextValue,
  ExamPlatformState,
  RoomMatchOption,
  StartAttemptInput,
  StartAttemptResult,
} from '../features/exam/examTypes';
import {
  buildInitialShiftsFromExams,
  compactExamStateForStorage,
  normalizeServerAttempt,
  normalizeServerEmailLog,
  normalizeServerExam,
  normalizeServerShift,
  upsertById,
} from '../features/exam/examNormalizers';
import {
  clearDemoStatusOverrides,
  clearStoredInstructorUser,
  INSTRUCTOR_USER_KEY,
  loadInitialExamState,
  loadStoredInstructorUser,
  readDemoStatusOverrides,
  saveStoredInstructorUser,
  writeDemoStatusOverrides,
} from '../features/exam/examStorage';

export type {
  AuthActionResult,
  ExamContextValue,
  ExamPlatformState,
  RoomMatchOption,
  StartAttemptInput,
  StartAttemptResult,
};

const ExamContext = createContext<ExamContextValue | null>(null);

export const ExamProvider: React.FC<{ children: React.ReactNode }> = ({
  children,
}) => {
  const [state, setState] = useState<ExamPlatformState>(loadInitialExamState);
  const stateRef = useRef<ExamPlatformState>(state);
  stateRef.current = state;
  const autoSubmittedPollRef = useRef<string | null>(null);
  const heartbeatQueueRef = useRef<
    Map<string, { timer: number; attemptId: string; body: string }>
  >(new Map());
  const flushPendingHeartbeats = useCallback(async (attemptId?: string) => {
    const entries = Array.from(heartbeatQueueRef.current.entries()).filter(
      ([, entry]) => !attemptId || entry.attemptId === attemptId,
    );
    if (entries.length === 0) return;
    await Promise.all(
      entries.map(([key, entry]) => {
        window.clearTimeout(entry.timer);
        heartbeatQueueRef.current.delete(key);
        return apiRequest('/api/attempts.php?action=heartbeat', {
          method: 'POST',
          headers: buildAttemptAuthHeaders(entry.attemptId),
          body: entry.body,
        });
      }),
    );
  }, []);
  const [backendConnected, setBackendConnected] = useState(false);
  const [serverClockOffsetMs, setServerClockOffsetMs] = useState(0);
  const [syncStatus, setSyncStatus] = useState<'SAVED' | 'SAVING' | 'OFFLINE'>('SAVED');
  const [isAdminAuthenticated, setIsAdminAuthenticated] = useState(() =>
    Boolean(getStoredAdminToken()),
  );
  const [instructorUser, setInstructorUser] = useState<InstructorUser | null>(
    loadStoredInstructorUser,
  );
  const isOfficialInstructorRef = useRef(instructorUser?.role === 'OFFICIAL');
  isOfficialInstructorRef.current = instructorUser?.role === 'OFFICIAL';
  const [googleClientId, setGoogleClientId] = useState('');
  const [lobbyPeers, setLobbyPeers] = useState<LobbyPeerEntry[]>([]);
  const latestStateRef = useRef<ExamPlatformState>(state);
  latestStateRef.current = state;
  const dirtyPersistRef = useRef(false);
  const broadcastChannelRef = useRef<BroadcastChannel | null>(null);

  useEffect(() => {
    return () => {
      try {
        broadcastChannelRef.current?.close();
      } catch {
        // Ignore channel close errors
      }
      broadcastChannelRef.current = null;
    };
  }, []);

  const persistState = useCallback((next: ExamPlatformState) => {
    dirtyPersistRef.current = false;
    const myDeviceToken = getOrCreateDeviceToken();

    try {
      const bounded = compactExamStateForStorage(next, myDeviceToken, 80);
      localStorage.setItem(STORAGE_KEY, JSON.stringify(bounded));
      if (typeof BroadcastChannel !== 'undefined') {
        if (!broadcastChannelRef.current) {
          broadcastChannelRef.current = new BroadcastChannel(SYNC_CHANNEL_NAME);
        }
        broadcastChannelRef.current.postMessage({ type: 'STATE_UPDATED', ts: Date.now() });
      }
    } catch {
      try {
        const minimal = compactExamStateForStorage(next, myDeviceToken, 10);
        localStorage.setItem(STORAGE_KEY, JSON.stringify(minimal));
      } catch {
        // Ignore storage quota issues gracefully
      }
    }
  }, []);

  useEffect(() => {
    if (!dirtyPersistRef.current) return;
    const timer = window.setTimeout(() => {
      persistState(state);
    }, 300);
    return () => window.clearTimeout(timer);
  }, [state, persistState]);

  useEffect(() => {
    const flushDirtyState = () => {
      if (dirtyPersistRef.current) {
        persistState(latestStateRef.current);
      }
    };
    window.addEventListener('pagehide', flushDirtyState);
    window.addEventListener('beforeunload', flushDirtyState);
    return () => {
      window.removeEventListener('pagehide', flushDirtyState);
      window.removeEventListener('beforeunload', flushDirtyState);
    };
  }, [persistState]);

  const updateState = useCallback(
    (updater: (prev: ExamPlatformState) => ExamPlatformState) => {
      dirtyPersistRef.current = true;
      setState((prev) => {
        const next = updater(prev);
        stateRef.current = next;
        latestStateRef.current = next;
        return next;
      });
    },
    [],
  );

  useEffect(() => {
    pingPhpApi().then((alive) => {
      setBackendConnected(alive);
      if (alive) {
        void apiRequestDetailed<{
          ok: boolean;
          googleClientId?: string;
        }>('/api/admin_auth.php?action=config', { method: 'GET' }).then((cfgRes) => {
          if (cfgRes.ok && cfgRes.data?.ok) {
            setGoogleClientId(String(cfgRes.data.googleClientId ?? ''));
          }
        });

        if (getStoredAdminToken()) {
          void apiRequestDetailed<{
            ok: boolean;
            user?: InstructorUser | null;
          }>('/api/admin_auth.php', { method: 'GET' }).then((meRes) => {
            if (meRes.reachedJson) {
              if (meRes.ok && meRes.data?.ok && meRes.data.user) {
                saveStoredInstructorUser(meRes.data.user);
                setInstructorUser(meRes.data.user);
                setIsAdminAuthenticated(true);
              } else {
                clearStoredAdminToken();
                clearStoredInstructorUser();
                setInstructorUser(null);
                setIsAdminAuthenticated(false);
              }
            }
          });
        }
      }
    });

    const handleStorage = (e: StorageEvent) => {
      if (e.key === STORAGE_KEY && e.newValue) {
        try {
          const parsed = JSON.parse(e.newValue) as ExamPlatformState;
          setState(parsed);
        } catch {
          // Ignore malformed external update
        }
      } else if (e.key === ADMIN_TOKEN_KEY) {
        if (!e.newValue) {
          setInstructorUser(null);
          setIsAdminAuthenticated(false);
        } else {
          setIsAdminAuthenticated(true);
          setInstructorUser(loadStoredInstructorUser());
        }
      } else if (e.key === INSTRUCTOR_USER_KEY) {
        setInstructorUser(loadStoredInstructorUser());
      }
    };

    let ch: BroadcastChannel | null = null;
    if (typeof BroadcastChannel !== 'undefined') {
      ch = new BroadcastChannel(SYNC_CHANNEL_NAME);
      ch.onmessage = () => {
        setState(loadInitialExamState());
      };
    }

    window.addEventListener('storage', handleStorage);
    return () => {
      window.removeEventListener('storage', handleStorage);
      if (ch) ch.close();
    };
  }, []);

  const mutationEpochRef = useRef(0);
  const liveStateVersionRef = useRef(0);

  useEffect(() => {
    if (!backendConnected || !isAdminAuthenticated) {
      liveStateVersionRef.current = 0;
      return;
    }

    let cancelled = false;
    let inFlight = false;

    const pullAdminState = async (withBootstrap: boolean) => {
      if (cancelled || inFlight) return;
      inFlight = true;
      const startEpoch = mutationEpochRef.current;
      try {
        let nextCourses: Course[] | undefined;
        let nextQuestions: Question[] | undefined;
        let nextExams: Exam[] | undefined;
        let nextShifts: ExamShift[] | undefined;
        let nextEmailLogs: EmailLogEntry[] | undefined;

        if (withBootstrap) {
          const bootRes = await apiRequestDetailed<{
            ok: boolean;
            courses?: Course[];
            questions?: Question[];
            exams?: Exam[];
            shifts?: ExamShift[];
            emailLogs?: Array<Record<string, unknown>>;
          }>('/api/exams.php?action=bootstrap', { method: 'GET' });

          if (cancelled) return;
          if (bootRes.reachedJson && (bootRes.status === 401 || bootRes.status === 403)) {
            clearStoredAdminToken();
            clearStoredInstructorUser();
            setInstructorUser(null);
            setIsAdminAuthenticated(false);
            return;
          }
          if (bootRes.ok && bootRes.data?.ok) {
            const overrides = isOfficialInstructorRef.current
              ? {}
              : readDemoStatusOverrides();
            nextCourses = bootRes.data.courses;
            nextQuestions = bootRes.data.questions;
            nextExams = Array.isArray(bootRes.data.exams)
              ? bootRes.data.exams.map((ex) => {
                  const normalized = normalizeServerExam(ex);
                  return overrides[normalized.id]
                    ? { ...normalized, status: overrides[normalized.id] }
                    : normalized;
                })
              : undefined;
            nextShifts = Array.isArray(bootRes.data.shifts)
              ? bootRes.data.shifts.map((sh) => {
                  const normalized = normalizeServerShift(sh);
                  const ov = overrides[normalized.id] ?? overrides[normalized.examId];
                  return ov ? { ...normalized, status: ov } : normalized;
                })
              : undefined;
            nextEmailLogs = Array.isArray(bootRes.data.emailLogs)
              ? bootRes.data.emailLogs.map(normalizeServerEmailLog)
              : undefined;
          }
        }

        const liveUrl =
          liveStateVersionRef.current > 0
            ? `/api/proctor.php?action=live&sinceVersion=${liveStateVersionRef.current}`
            : '/api/proctor.php?action=live';
        const liveRes = await apiRequestDetailed<{
          ok: boolean;
          unchanged?: boolean;
          stateVersion?: number;
          attempts?: Array<Record<string, unknown>>;
        }>(liveUrl, { method: 'GET' });

        if (cancelled) return;
        if (liveRes.reachedJson && (liveRes.status === 401 || liveRes.status === 403)) {
          clearStoredAdminToken();
          clearStoredInstructorUser();
          setInstructorUser(null);
          setIsAdminAuthenticated(false);
          return;
        }

        if (
          liveRes.ok &&
          liveRes.data?.ok &&
          typeof liveRes.data.stateVersion === 'number' &&
          liveRes.data.stateVersion > 0
        ) {
          liveStateVersionRef.current = liveRes.data.stateVersion;
        }

        const nextAttempts =
          liveRes.ok &&
          liveRes.data?.ok &&
          !liveRes.data.unchanged &&
          Array.isArray(liveRes.data.attempts)
            ? liveRes.data.attempts.map(normalizeServerAttempt)
            : undefined;

        if (mutationEpochRef.current !== startEpoch) {
          return;
        }
        if (nextCourses || nextQuestions || nextExams || nextShifts || nextEmailLogs || nextAttempts) {
          updateState((prev) => ({
            courses: nextCourses ?? prev.courses,
            questions: nextQuestions ?? prev.questions,
            exams: nextExams ?? prev.exams,
            shifts: nextShifts ?? prev.shifts,
            attempts: nextAttempts ?? prev.attempts,
            emailLogs: nextEmailLogs ?? prev.emailLogs,
          }));
        }
      } finally {
        inFlight = false;
      }
    };

    void pullAdminState(true);
    let tickCount = 0;
    const intervalId = window.setInterval(() => {
      if (typeof document !== 'undefined' && document.hidden) {
        return;
      }
      if (typeof window !== 'undefined') {
        const p = window.location.pathname;
        if (!p.startsWith('/admin') && !p.startsWith('/exam')) {
          return;
        }
      }
      tickCount += 1;
      void pullAdminState(tickCount % 12 === 0);
    }, 5000);

    const handleVisibilityChange = () => {
      if (typeof document !== 'undefined' && !document.hidden) {
        void pullAdminState(false);
      }
    };
    document.addEventListener('visibilitychange', handleVisibilityChange);

    return () => {
      cancelled = true;
      window.clearInterval(intervalId);
      document.removeEventListener('visibilitychange', handleVisibilityChange);
    };
  }, [backendConnected, isAdminAuthenticated, updateState]);

  const saveAuthSession = useCallback((token: string, user: InstructorUser) => {
    if (user.role === 'OFFICIAL') {
      clearDemoStatusOverrides();
    }
    setStoredAdminToken(token);
    saveStoredInstructorUser(user);
    setInstructorUser(user);
    setIsAdminAuthenticated(true);
  }, []);

  const adminLogin = useCallback(
    async (
      passcode: string,
      captchaToken?: string,
      captchaAnswer?: string,
    ): Promise<boolean> => {
      const res = await apiRequestDetailed<{
        ok: boolean;
        token?: string;
        user?: InstructorUser;
      }>('/api/admin_auth.php', {
        method: 'POST',
        body: JSON.stringify({ passcode, captchaToken, captchaAnswer }),
      });

    if (res.reachedJson) {
      setBackendConnected(true);
      if (res.ok && res.data?.ok && res.data.token) {
        const fallbackUser: InstructorUser =
          passcode.trim() === 'vne2026'
            ? {
                id: 'DEMO_INSTRUCTOR',
                email: 'demo@vneconomics.com',
                name: tx({ vi: 'Giảng viên Demo', en: 'Demo Instructor', zh: '演示教师' }),
                role: 'DEMO',
                authProvider: 'DEMO',
              }
            : {
                id: 'MASTER_ADMIN',
                email: 'giangvien@vneconomics.com',
                name: tx({ vi: 'Quản trị viên Hệ thống', en: 'System Administrator', zh: '系统管理员' }),
                role: 'OFFICIAL',
                authProvider: 'PASSCODE',
              };
        saveAuthSession(res.data.token, res.data.user ?? fallbackUser);
        return true;
      }
      return false;
    }

    if (passcode.trim() === 'vne2026' || passcode.trim() === '8888') {
      const localToken = `local_hmac_${btoa(passcode + ':' + Date.now())}`;
      saveAuthSession(localToken, {
        id: passcode.trim() === 'vne2026' ? 'DEMO_INSTRUCTOR' : 'MASTER_ADMIN',
        email: passcode.trim() === 'vne2026' ? 'demo@vneconomics.com' : 'giangvien@vneconomics.com',
        name:
          passcode.trim() === 'vne2026'
            ? tx({ vi: 'Giảng viên Demo', en: 'Demo Instructor', zh: '演示教师' })
            : tx({ vi: 'Quản trị viên', en: 'Administrator', zh: '管理员' }),
        role: passcode.trim() === 'vne2026' ? 'DEMO' : 'OFFICIAL',
        authProvider: passcode.trim() === 'vne2026' ? 'DEMO' : 'PASSCODE',
      });
      return true;
    }
    return false;
  }, [saveAuthSession]);

  const instructorLogin = useCallback(
    async (
      email: string,
      password: string,
      captchaToken?: string,
      captchaAnswer?: string,
    ): Promise<AuthActionResult> => {
      const res = await apiRequestDetailed<{
        ok: boolean;
        token?: string;
        user?: InstructorUser;
        error?: string;
      }>('/api/admin_auth.php?action=login', {
        method: 'POST',
        body: JSON.stringify({ email, password, captchaToken, captchaAnswer }),
      });

      if (!res.reachedJson) {
        return {
          ok: false,
          error: tx({
            vi: 'Không thể kết nối máy chủ xác thực.',
            en: 'Unable to connect to authentication server.',
            zh: '无法连接身份验证服务器。',
          }),
        };
      }
      setBackendConnected(true);
      if (res.ok && res.data?.ok && res.data.token && res.data.user) {
        saveAuthSession(res.data.token, res.data.user);
        return { ok: true };
      }
      return {
        ok: false,
        error:
          res.data?.error ??
          tx({
            vi: 'Đăng nhập thất bại.',
            en: 'Sign in failed.',
            zh: '登录失败。',
          }),
      };
    },
    [saveAuthSession],
  );

  const instructorRegister = useCallback(
    async (
      fullName: string,
      email: string,
      password: string,
      captchaToken?: string,
      captchaAnswer?: string,
    ): Promise<AuthActionResult> => {
      const res = await apiRequestDetailed<{
        ok: boolean;
        token?: string;
        user?: InstructorUser;
        error?: string;
      }>('/api/admin_auth.php?action=register', {
        method: 'POST',
        body: JSON.stringify({ fullName, email, password, captchaToken, captchaAnswer }),
      });

      if (!res.reachedJson) {
        return {
          ok: false,
          error: tx({
            vi: 'Không thể kết nối máy chủ đăng ký.',
            en: 'Unable to connect to registration server.',
            zh: '无法连接注册服务器。',
          }),
        };
      }
      setBackendConnected(true);
      if (res.ok && res.data?.ok && res.data.token && res.data.user) {
        saveAuthSession(res.data.token, res.data.user);
        return { ok: true };
      }
      return {
        ok: false,
        error:
          res.data?.error ??
          tx({
            vi: 'Đăng ký thất bại.',
            en: 'Registration failed.',
            zh: '注册失败。',
          }),
      };
    },
    [saveAuthSession],
  );

  const instructorGoogleLogin = useCallback(
    async (credential: string): Promise<AuthActionResult> => {
      const res = await apiRequestDetailed<{
        ok: boolean;
        token?: string;
        user?: InstructorUser;
        error?: string;
      }>('/api/admin_auth.php?action=google', {
        method: 'POST',
        body: JSON.stringify({ credential }),
      });

      if (!res.reachedJson) {
        return {
          ok: false,
          error: tx({
            vi: 'Không thể kết nối máy chủ xác thực Google.',
            en: 'Unable to connect to Google sign-in server.',
            zh: '无法连接 Google 验证服务器。',
          }),
        };
      }
      setBackendConnected(true);
      if (res.ok && res.data?.ok && res.data.token && res.data.user) {
        saveAuthSession(res.data.token, res.data.user);
        return { ok: true };
      }
      return {
        ok: false,
        error:
          res.data?.error ??
          tx({
            vi: 'Đăng nhập Google thất bại.',
            en: 'Google sign in failed.',
            zh: 'Google 登录失败。',
          }),
      };
    },
    [saveAuthSession],
  );

  const adminLogout = useCallback(() => {
    clearStoredAdminToken();
    clearStoredInstructorUser();
    setInstructorUser(null);
    setIsAdminAuthenticated(false);
  }, []);

  const startOrResumeAttempt = useCallback(
    async (input: StartAttemptInput): Promise<StartAttemptResult> => {
      const normalizedPin = input.pin.trim();
      const normalizedCode = input.studentCode.trim().toUpperCase();
      const normalizedEmail = input.studentEmail.trim().toLowerCase();
      const myDeviceToken = getOrCreateDeviceToken();

      let alive = backendConnected;
      if (!alive) {
        alive = await pingPhpApi();
        if (alive) setBackendConnected(true);
      }

      if (alive) {
        const roomUrl = `/api/exams.php?action=room&pin=${encodeURIComponent(normalizedPin)}${
          input.examId ? `&examId=${encodeURIComponent(input.examId)}` : ''
        }`;
        const roomRes = await apiRequestDetailed<{
          ok: boolean;
          multipleMatches?: boolean;
          matches?: RoomMatchOption[];
          exam?: Exam;
          shift?: ExamShift | null;
          course?: Course | null;
          questions?: Question[];
        }>(roomUrl, {
          method: 'GET',
        });

        if (roomRes.reachedJson) {
          if (!roomRes.ok || !roomRes.data?.ok || !roomRes.data.exam) {
            return {
              ok: false,
              error:
                roomRes.error ??
                tx({
                  vi: 'Không tìm thấy phòng thi với mã PIN này.',
                  en: 'No exam room found with this PIN.',
                  zh: '未找到此 PIN 码对应的考场。',
                }),
            };
          }

          if (
            !input.examId &&
            roomRes.data.multipleMatches &&
            Array.isArray(roomRes.data.matches) &&
            roomRes.data.matches.length > 1
          ) {
            return {
              ok: false,
              needsExamChoice: true,
              matches: roomRes.data.matches,
              error: tx({
                vi: 'Mã PIN này đang dùng cho nhiều học phần/bài kiểm tra. Vui lòng chọn đúng học phần và bài thi.',
                en: 'This PIN is shared by multiple courses/exams. Please select the exact course and exam.',
                zh: '此 PIN 码正用于多个课程/考试，请选择对应的课程和考试。',
              }),
            };
          }

          const serverExam = normalizeServerExam(roomRes.data.exam);
          const nowMs = Date.now();
          const schedStartMs = serverExam.scheduledStartAt ? Date.parse(serverExam.scheduledStartAt) : Number.NaN;
          const schedEndMs = serverExam.scheduledEndAt ? Date.parse(serverExam.scheduledEndAt) : Number.NaN;
          let effectiveStatus = serverExam.status;
          if (effectiveStatus !== 'CLOSED') {
            if (!Number.isNaN(schedEndMs) && nowMs > schedEndMs) {
              effectiveStatus = 'CLOSED';
            } else if (!Number.isNaN(schedStartMs) && nowMs < schedStartMs) {
              const formattedStart = new Date(schedStartMs).toLocaleString(getIntlLocale());
              return {
                ok: false,
                error: tx({
                  vi: `Phòng thi chưa mở. Thời gian mở dự kiến: ${formattedStart}.`,
                  en: `Exam room is not open yet. Scheduled opening time: ${formattedStart}.`,
                  zh: `考场尚未开放。预计开放时间：${formattedStart}。`,
                }),
              };
            } else if (!Number.isNaN(schedStartMs) && nowMs >= schedStartMs && effectiveStatus === 'DRAFT') {
              effectiveStatus = 'OPEN';
            }
          }
          const isDemoServerExam =
            !serverExam.ownerId ||
            serverExam.ownerId === 'SYSTEM_DEMO' ||
            serverExam.id.startsWith('exm_demo_');
          if (isDemoServerExam) {
            const demoOverrides = readDemoStatusOverrides();
            const ov =
              (roomRes.data.shift && demoOverrides[roomRes.data.shift.id]) ??
              demoOverrides[serverExam.id];
            if (ov) {
              effectiveStatus = ov;
            }
          }
          if (!canStudentEnterLobby(effectiveStatus)) {
            return {
              ok: false,
              error:
                effectiveStatus === 'CLOSED'
                  ? tx({
                      vi: 'Ca thi này đã kết thúc và đóng cổng nộp bài.',
                      en: 'This exam session has ended and submission is closed.',
                      zh: '该场考试已结束并停止交卷。',
                    })
                  : tx({
                      vi: 'Phòng thi đang ở trạng thái Nháp, giảng viên chưa mở phòng.',
                      en: 'Exam room is still in Draft status; instructor has not opened it yet.',
                      zh: '考场仍处于草稿状态，教师尚未开放考场。',
                    }),
            };
          }

          const serverCourse = roomRes.data.course ?? null;
          const serverQuestions = Array.isArray(roomRes.data.questions)
            ? roomRes.data.questions
            : [];
          const syncedServerShift = roomRes.data.shift
            ? {
                ...normalizeServerShift(roomRes.data.shift),
                status: effectiveStatus,
              }
            : null;
          const serverExamResolved: Exam = { ...serverExam, status: effectiveStatus };

          updateState((prev) => {
            const existingExam = prev.exams.find((e) => e.id === serverExamResolved.id);
            const mergedExam: Exam = existingExam
              ? {
                  ...existingExam,
                  ...serverExamResolved,
                  unlockPin: serverExamResolved.unlockPin || existingExam.unlockPin,
                  rosterWhitelist:
                    serverExamResolved.rosterWhitelist.length > 0
                      ? serverExamResolved.rosterWhitelist
                      : existingExam.rosterWhitelist,
                  rosterEntries:
                    (serverExamResolved.rosterEntries?.length ?? 0) > 0
                      ? serverExamResolved.rosterEntries
                      : existingExam.rosterEntries,
                  requiresRosterVerification: Boolean(
                    serverExamResolved.requiresRosterVerification ||
                      (serverExamResolved.rosterEntries?.length ?? 0) > 0 ||
                      (existingExam.rosterEntries?.length ?? 0) > 0,
                  ),
                }
              : serverExamResolved;

            const prevQMap = new Map(prev.questions.map((q) => [q.id, q]));
            const mergedQuestions = serverQuestions.map((sq) => {
              const eq = prevQMap.get(sq.id);
              return eq
                ? {
                    ...eq,
                    ...sq,
                    trueFalseItems: sq.trueFalseItems ?? eq.trueFalseItems,
                  }
                : sq;
            });

            return {
              ...prev,
              courses: serverCourse
                ? upsertById(prev.courses, [serverCourse])
                : prev.courses,
              questions: upsertById(prev.questions, mergedQuestions),
              exams: upsertById(prev.exams, [mergedExam]),
              shifts: syncedServerShift
                ? upsertById(prev.shifts, [syncedServerShift])
                : prev.shifts,
            };
          });

          const assigned = buildAssignedQuestions(
            serverExam,
            serverQuestions,
            normalizedCode,
          );
          if (assigned.length === 0) {
            return {
              ok: false,
              error: tx({
                vi: 'Đề thi chưa có câu hỏi trong ngân hàng.',
                en: 'This exam has no questions in the question bank yet.',
                zh: '题库中尚未添加该试卷的题目。',
              }),
            };
          }

          const maxTotalScore =
            Math.round(assigned.reduce((s, q) => s + q.maxPoints, 0) * 100) / 100;
          const clientAttemptId = `att_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`;
          const clientStartedAt = new Date().toISOString();

          const resolvedRoomShiftId = roomRes.data.shift?.id;
          const startRes = await apiRequestDetailed<{
            ok: boolean;
            resumed?: boolean;
            alreadySubmitted?: boolean;
            canRetake?: boolean;
            attemptsUsed?: number;
            maxAttempts?: number;
            attemptId?: string;
            examId?: string;
            shiftId?: string | null;
            assignedQuestions?: ExamAttempt['assignedQuestions'];
            answers?: Record<string, AttemptAnswer>;
            attempt?: Record<string, unknown>;
            status?: ExamAttempt['status'];
            currentQuestionIndex?: number;
            flaggedQuestionIds?: string[];
            leaveCount?: number;
            extraLeaveAllowance?: number;
            minorBlurCount?: number;
            totalAwaySeconds?: number;
            lockedAt?: string | null;
            attemptToken?: string;
            lockedWaitSeconds?: number;
            bonusSeconds?: number;
            unlockRequestNote?: string | null;
            integrityScore?: number;
            loginDevices?: ExamAttempt['loginDevices'];
            startedAt?: string;
            serverNow?: string;
          }>('/api/attempts.php?action=start', {
            method: 'POST',
            body: JSON.stringify({
              id: clientAttemptId,
              pin: normalizedPin,
              examId: serverExam.id,
              shiftId: resolvedRoomShiftId,
              studentCode: normalizedCode,
              studentName: input.studentName.trim(),
              lastName: input.lastName?.trim() ?? '',
              firstName: input.firstName?.trim() ?? '',
              gender: input.gender?.trim() ?? '',
              dob: input.dob?.trim() ?? '',
              studentEmail: normalizedEmail,
              className: input.className.trim(),
              deviceToken: myDeviceToken,
              deviceLabel: input.deviceLabel ?? '',
              locationLat: input.locationLat ?? null,
              locationLng: input.locationLng ?? null,
              locationAccuracy: input.locationAccuracy ?? null,
              assignedQuestions: assigned,
              startedAt: clientStartedAt,
              retake: Boolean(input.retake),
            }),
          });

          if (startRes.reachedJson && !startRes.ok) {
            return {
              ok: false,
              error:
                startRes.error ??
                tx({
                  vi: 'Không thể tham gia phòng thi.',
                  en: 'Unable to join exam room.',
                  zh: '无法加入考场。',
                }),
            };
          }

          if (startRes.ok && startRes.data?.ok) {
            const payload = startRes.data;
            if (payload.serverNow) {
              const serverMs = Date.parse(payload.serverNow);
              if (!Number.isNaN(serverMs)) {
                setServerClockOffsetMs(serverMs - Date.now());
              }
            }
            const resolvedAttemptId = payload.attemptId ?? clientAttemptId;
            if (payload.attemptToken) {
              setStoredAttemptToken(resolvedAttemptId, payload.attemptToken);
            }
            const effectiveShiftId = payload.shiftId ?? resolvedRoomShiftId ?? undefined;

            if (payload.alreadySubmitted) {
              const submittedAtt: ExamAttempt = payload.attempt
                ? normalizeServerAttempt(payload.attempt)
                : {
                    id: resolvedAttemptId,
                    examId: serverExam.id,
                    shiftId: effectiveShiftId,
                    studentCode: normalizedCode,
                    studentName: input.studentName.trim(),
                    studentEmail: normalizedEmail,
                    className: input.className.trim(),
                    deviceToken: myDeviceToken,
                    assignedQuestions: assigned,
                    answers: {},
                    status: 'SUBMITTED',
                    currentQuestionIndex: 0,
                    flaggedQuestionIds: [],
                    leaveCount: 0,
                    extraLeaveAllowance: 0,
                    minorBlurCount: 0,
                    totalAwaySeconds: 0,
                    lockedWaitSeconds: 0,
                    bonusSeconds: 0,
                    integrityScore: 100,
                    aiFlag: false,
                    autoScore: 0,
                    essayScore: 0,
                    totalScore: 0,
                    maxTotalScore,
                    scale10Score: 0,
                    emailSentStatus: 'SENT',
                    emailEditCount: 0,
                    startedAt: clientStartedAt,
                    violations: [],
                  };

              updateState((prev) => ({
                ...prev,
                attempts: upsertById(prev.attempts, [submittedAtt]),
              }));

              return {
                ok: true,
                attemptId: resolvedAttemptId,
                examId: serverExam.id,
                resumed: true,
                alreadySubmitted: true,
                canRetake: Boolean(payload.canRetake),
                attemptsUsed: payload.attemptsUsed,
                maxAttempts: payload.maxAttempts,
              };
            }

            const serverAnswers =
              payload.answers && !Array.isArray(payload.answers)
                ? payload.answers
                : {};
            const localSame = stateRef.current.attempts.find(
              (a) => a.id === resolvedAttemptId,
            );
            const mergedLoginDevices =
              Array.isArray(payload.loginDevices) && payload.loginDevices.length > 0
                ? payload.loginDevices
                : localSame?.loginDevices;
            const syncedAttempt: ExamAttempt = {
              id: resolvedAttemptId,
              examId: serverExam.id,
              shiftId: effectiveShiftId,
              studentCode: normalizedCode,
              studentName: input.studentName.trim(),
              studentEmail: normalizedEmail,
              className: input.className.trim(),
              deviceToken: myDeviceToken,
              loginDevices: mergedLoginDevices,
              avatarId: resolveAttemptAvatarId({
                studentCode: normalizedCode,
                avatarId: localSame?.avatarId,
                loginDevices: mergedLoginDevices,
              }),
              assignedQuestions:
                Array.isArray(payload.assignedQuestions) &&
                payload.assignedQuestions.length > 0
                  ? payload.assignedQuestions
                  : assigned,
              answers: { ...serverAnswers, ...(localSame?.answers ?? {}) },
              status: payload.status ?? 'IN_PROGRESS',
              currentQuestionIndex:
                payload.currentQuestionIndex ?? localSame?.currentQuestionIndex ?? 0,
              flaggedQuestionIds: Array.isArray(payload.flaggedQuestionIds)
                ? payload.flaggedQuestionIds
                : (localSame?.flaggedQuestionIds ?? []),
              leaveCount: payload.leaveCount ?? localSame?.leaveCount ?? 0,
              extraLeaveAllowance:
                payload.extraLeaveAllowance ?? localSame?.extraLeaveAllowance ?? 0,
              minorBlurCount:
                payload.minorBlurCount ?? localSame?.minorBlurCount ?? 0,
              totalAwaySeconds:
                payload.totalAwaySeconds ?? localSame?.totalAwaySeconds ?? 0,
              lockedAt: payload.lockedAt || undefined,
              lockedWaitSeconds:
                payload.lockedWaitSeconds ?? localSame?.lockedWaitSeconds ?? 0,
              bonusSeconds: payload.bonusSeconds ?? localSame?.bonusSeconds ?? 0,
              unlockRequestNote: payload.unlockRequestNote || undefined,
              integrityScore:
                payload.integrityScore ?? localSame?.integrityScore ?? 100,
              aiFlag: localSame?.aiFlag ?? false,
              autoScore: localSame?.autoScore ?? 0,
              essayScore: localSame?.essayScore ?? 0,
              totalScore: localSame?.totalScore ?? 0,
              maxTotalScore,
              scale10Score: localSame?.scale10Score ?? 0,
              emailSentStatus: localSame?.emailSentStatus ?? 'PENDING',
              emailEditCount: localSame?.emailEditCount ?? 0,
              startedAt: payload.startedAt ?? clientStartedAt,
              violations: localSame?.violations ?? [],
            };

            updateState((prev) => ({
              ...prev,
              attempts: upsertById(prev.attempts, [syncedAttempt]),
            }));

            return {
              ok: true,
              attemptId: resolvedAttemptId,
              examId: serverExam.id,
              resumed: Boolean(payload.resumed),
            };
          }

          return {
            ok: false,
            error: tx({
              vi: 'Mất kết nối máy chủ khi khởi tạo bài thi. Vui lòng thử lại.',
              en: 'Lost connection to server while initializing exam. Please try again.',
              zh: '初始化考试时与服务器断开连接，请重试。',
            }),
          };
        }
      }

      const currentState = stateRef.current;
      const matchedLocalShift = currentState.shifts.find(
        (s) => s.roomPin === normalizedPin && (!input.examId || s.examId === input.examId),
      );
      const exam = matchedLocalShift
        ? currentState.exams.find((e) => e.id === matchedLocalShift.examId)
        : currentState.exams.find((e) => e.roomPin === normalizedPin);
      if (!exam) {
        return {
          ok: false,
          error: tx({
            vi: 'Không tìm thấy phòng thi với mã PIN này.',
            en: 'No exam room found with this PIN.',
            zh: '未找到此 PIN 码对应的考场。',
          }),
        };
      }
      const localRoomStatus = matchedLocalShift?.status ?? exam.status;
      if (!canStudentEnterLobby(localRoomStatus)) {
        return {
          ok: false,
          error:
            localRoomStatus === 'CLOSED'
              ? tx({
                  vi: 'Ca thi này đã kết thúc và đóng cổng nộp bài.',
                  en: 'This exam session has ended and submission is closed.',
                  zh: '该场考试已结束并停止交卷。',
                })
              : tx({
                  vi: 'Phòng thi đang ở trạng thái Nháp, giảng viên chưa mở phòng.',
                  en: 'Exam room is still in Draft status; instructor has not opened it yet.',
                  zh: '考场仍处于草稿状态，教师尚未开放考场。',
                }),
        };
      }
      if (
        exam.rosterWhitelist.length > 0 &&
        !exam.rosterWhitelist.map((s) => s.trim().toUpperCase()).includes(normalizedCode)
      ) {
        return {
          ok: false,
          error: tx({
            vi: `MSSV ${normalizedCode} không nằm trong danh sách lớp được phép thi ca này.`,
            en: `Student ID ${normalizedCode} is not in the permitted class list for this session.`,
            zh: `学号 ${normalizedCode} 不在本场考试的允许名单中。`,
          }),
        };
      }
      if (exam.rosterEntries && exam.rosterEntries.length > 0) {
        const matchedRoster = exam.rosterEntries.find(
          (entry) => entry.studentCode.trim().toUpperCase() === normalizedCode,
        );
        if (!matchedRoster) {
          return {
            ok: false,
            error: tx({
              vi: `MSSV ${normalizedCode} không có tên trong danh sách sinh viên được phép thi ca này.`,
              en: `Student ID ${normalizedCode} was not found on the permitted student roster for this session.`,
              zh: `学号 ${normalizedCode} 未列入本场允许参加考试的学生名单。`,
            }),
          };
        }
        const mismatches: string[] = [];
        if (normalizeRosterText(input.lastName ?? '') !== normalizeRosterText(matchedRoster.lastName)) {
          mismatches.push(tx({ vi: 'Họ đệm', en: 'Last name', zh: '姓氏' }));
        }
        if (normalizeRosterText(input.firstName ?? '') !== normalizeRosterText(matchedRoster.firstName)) {
          mismatches.push(tx({ vi: 'Tên', en: 'First name', zh: '名字' }));
        }
        if (normalizeRosterText(input.gender ?? '') !== normalizeRosterText(matchedRoster.gender)) {
          mismatches.push(tx({ vi: 'Giới tính', en: 'Gender', zh: '性别' }));
        }
        if (normalizeRosterDob(input.dob ?? '') !== normalizeRosterDob(matchedRoster.dob)) {
          mismatches.push(tx({ vi: 'Ngày sinh', en: 'Date of birth', zh: '出生日期' }));
        }
        if (mismatches.length > 0) {
          const fields = mismatches.join(', ');
          return {
            ok: false,
            error: tx({
              vi: `Thông tin sinh viên không khớp với danh sách ca thi (kiểm tra lại: ${fields}).`,
              en: `Student details do not match the session roster (please check: ${fields}).`,
              zh: `学生信息与考场名单不符（请核对：${fields}）。`,
            }),
          };
        }
      }

      const existing = currentState.attempts.find(
        (a) =>
          a.examId === exam.id &&
          a.studentCode.toUpperCase() === normalizedCode,
      );

      if (existing) {
        if (
          existing.status === 'SUBMITTED' ||
          existing.status === 'AUTO_SUBMITTED'
        ) {
          return {
            ok: true,
            attemptId: existing.id,
            examId: exam.id,
            resumed: true,
            alreadySubmitted: true,
          };
        }
        if (existing.deviceToken && existing.deviceToken !== myDeviceToken) {
          updateState((prev) => ({
            ...prev,
            attempts: prev.attempts.map((a) =>
              a.id === existing.id
                ? {
                    ...a,
                    aiFlag: true,
                    aiFlagReason: tx({
                      vi: 'Phát hiện đăng nhập trùng MSSV từ thiết bị thứ 2',
                      en: 'Duplicate Student ID login detected from a second device',
                      zh: '检测到同一学号从第二台设备重复登录',
                    }),
                    violations: [
                      ...a.violations,
                      {
                        id: `vio_${Date.now()}`,
                        severity: 'DUPLICATE_DEVICE',
                        eventType: 'DUPLICATE_LOGIN',
                        durationSeconds: 0,
                        detail: tx({
                          vi: 'Cố gắng mở bài thi từ thiết bị khác cùng MSSV',
                          en: 'Attempted to open exam from another device with the same Student ID',
                          zh: '尝试使用同一学号在另一台设备上打开考试',
                        }),
                        occurredAt: new Date().toISOString(),
                      },
                    ],
                  }
                : a,
            ),
          }));
          return {
            ok: false,
            error: tx({
              vi: 'MSSV này đang làm bài trên một thiết bị khác (Single-Device Lock). Nếu bạn đổi điện thoại dự phòng, vui lòng nhờ Giảng viên bấm "Reset Thiết bị MSSV".',
              en: 'This Student ID is currently active on another device (Single-Device Lock). If you switched to a backup device, ask your instructor to click "Reset Student Device".',
              zh: '该学号正在另一台设备上答题（单设备锁定）。如已更换备用设备，请联系教师点击“重置学号设备”。',
            }),
          };
        }

        // Same device -> Seamless Crash & Reload recovery
        updateState((prev) => ({
          ...prev,
          attempts: prev.attempts.map((a) =>
            a.id === existing.id ? { ...a, deviceToken: myDeviceToken } : a,
          ),
        }));
        return {
          ok: true,
          attemptId: existing.id,
          examId: exam.id,
          resumed: true,
        };
      }

      const assigned = buildAssignedQuestions(
        exam,
        currentState.questions,
        normalizedCode,
      );
      if (assigned.length === 0) {
        return {
          ok: false,
          error: tx({
            vi: 'Đề thi chưa có câu hỏi trong ngân hàng.',
            en: 'This exam has no questions in the question bank yet.',
            zh: '题库中尚未添加该试卷的题目。',
          }),
        };
      }

      const maxTotalScore =
        Math.round(assigned.reduce((s, q) => s + q.maxPoints, 0) * 100) / 100;
      const newAttempt: ExamAttempt = {
        id: `att_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`,
        examId: exam.id,
        shiftId: matchedLocalShift?.id,
        studentCode: normalizedCode,
        studentName: input.studentName.trim(),
        studentEmail: normalizedEmail,
        className: input.className.trim(),
        avatarId: pickDefaultAvatarId(normalizedCode),
        deviceToken: myDeviceToken,
        assignedQuestions: assigned,
        answers: {},
        status: 'IN_PROGRESS',
        currentQuestionIndex: 0,
        flaggedQuestionIds: [],
        leaveCount: 0,
        extraLeaveAllowance: 0,
        minorBlurCount: 0,
        totalAwaySeconds: 0,
        lockedWaitSeconds: 0,
        bonusSeconds: 0,
        integrityScore: 100,
        aiFlag: false,
        autoScore: 0,
        essayScore: 0,
        totalScore: 0,
        maxTotalScore,
        scale10Score: 0,
        emailSentStatus: 'PENDING',
        emailEditCount: 0,
        startedAt: new Date().toISOString(),
        violations: [],
      };

      updateState((prev) => ({
        ...prev,
        attempts: [newAttempt, ...prev.attempts],
      }));

      return {
        ok: true,
        attemptId: newAttempt.id,
        examId: exam.id,
        resumed: false,
      };
    },
    [backendConnected, updateState],
  );

  const updateAttemptAvatar = useCallback(
    async (attemptId: string, avatarId: string): Promise<void> => {
      const cleanAvatar = avatarId.trim();
      if (!attemptId || !cleanAvatar) return;

      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) => {
          if (a.id !== attemptId) return a;
          const existingDevices = Array.isArray(a.loginDevices) ? a.loginDevices : [];
          const nextDevices =
            existingDevices.length > 0
              ? existingDevices.map((d, idx) =>
                  idx === 0 ? { ...d, avatarId: cleanAvatar } : d,
                )
              : [
                  {
                    deviceToken: a.deviceToken || getOrCreateDeviceToken(),
                    deviceLabel: a.deviceLabel || 'Student Lobby',
                    at: new Date().toISOString(),
                    avatarId: cleanAvatar,
                  },
                ];
          return {
            ...a,
            avatarId: cleanAvatar,
            loginDevices: nextDevices,
          };
        }),
      }));

      setLobbyPeers((prev) =>
        prev.map((p) => (p.id === attemptId ? { ...p, avatarId: cleanAvatar } : p)),
      );

      if (backendConnected) {
        await apiRequest('/api/proctor.php?action=set_avatar', {
          method: 'POST',
          headers: buildAttemptAuthHeaders(attemptId),
          body: JSON.stringify({ attemptId, avatarId: cleanAvatar }),
        });
      }
    },
    [backendConnected, updateState],
  );

  const beginAttemptTake = useCallback(
    async (
      attemptId: string,
    ): Promise<{ ok: boolean; startedAt?: string; error?: string }> => {
      const target = stateRef.current.attempts.find((a) => a.id === attemptId);
      if (!target) {
        return {
          ok: false,
          error: tx({
            vi: 'Không tìm thấy phiên thi.',
            en: 'Exam session not found.',
            zh: '未找到考试场次。',
          }),
        };
      }

      const targetExam = stateRef.current.exams.find((e) => e.id === target.examId);
      const targetShift = target.shiftId
        ? stateRef.current.shifts.find((s) => s.id === target.shiftId)
        : undefined;
      const effectiveStatus = targetShift?.status ?? targetExam?.status ?? 'OPEN';
      if (effectiveStatus === 'WAITING') {
        return {
          ok: false,
          error: tx({
            vi: 'Phòng thi đang ở chế độ Phòng chờ điểm danh. Vui lòng đợi Giảng viên bấm Phát đề.',
            en: 'Exam room is in Attendance Waiting Room mode. Please wait for the instructor to release the exam.',
            zh: '考场正处于候考签到模式，请等待教师发放试卷。',
          }),
        };
      }
      if (effectiveStatus === 'CLOSED') {
        return {
          ok: false,
          error: tx({
            vi: 'Ca thi này đã kết thúc.',
            en: 'This exam session has ended.',
            zh: '该场考试已结束。',
          }),
        };
      }

      const sessionKey = `vne_exam_begun_${attemptId}`;
      const alreadyBegun = (() => {
        try {
          return sessionStorage.getItem(sessionKey) === '1';
        } catch {
          return false;
        }
      })();

      if (!isAttemptEligibleForClockReset(target, alreadyBegun)) {
        return { ok: true, startedAt: target.startedAt };
      }

      try {
        sessionStorage.setItem(sessionKey, '1');
      } catch {
        // Ignore storage restrictions
      }

      const localStartedAt = new Date().toISOString();
      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) =>
          a.id === attemptId ? { ...a, startedAt: localStartedAt } : a,
        ),
      }));

      if (backendConnected) {
        const res = await apiRequestDetailed<{
          ok: boolean;
          startedAt?: string;
          serverNow?: string;
          error?: string;
        }>('/api/attempts.php?action=begin', {
          method: 'POST',
          headers: buildAttemptAuthHeaders(attemptId),
          body: JSON.stringify({ attemptId }),
        });

        if (res.reachedJson && !res.ok) {
          try {
            sessionStorage.removeItem(sessionKey);
          } catch {
            // ignore
          }
          return {
            ok: false,
            error:
              res.error ??
              tx({
                vi: 'Phòng thi chưa sẵn sàng phát đề.',
                en: 'Exam room is not ready to release questions yet.',
                zh: '考场尚未准备好发卷。',
              }),
          };
        }

        if (res.ok && res.data?.ok) {
          if (res.data.serverNow) {
            const serverMs = Date.parse(res.data.serverNow);
            if (!Number.isNaN(serverMs)) {
              setServerClockOffsetMs(serverMs - Date.now());
            }
          }
          const resolvedStartedAt = res.data.startedAt ?? localStartedAt;
          updateState((prev) => ({
            ...prev,
            attempts: prev.attempts.map((a) =>
              a.id === attemptId ? { ...a, startedAt: resolvedStartedAt } : a,
            ),
          }));
          return { ok: true, startedAt: resolvedStartedAt };
        }
      }

      return { ok: true, startedAt: localStartedAt };
    },
    [backendConnected, updateState],
  );

  const saveAnswer = useCallback(
    (
      attemptId: string,
      questionId: string,
      payload: string | string[] | Record<string, boolean>,
      telemetry?: KeystrokeTelemetry,
      nextQuestionIndex?: number,
    ) => {
      updateState((prev) => {
        const question = prev.questions.find((q) => q.id === questionId);
        if (!question) return prev;

        return {
          ...prev,
          attempts: prev.attempts.map((a) => {
            if (a.id !== attemptId) return a;
            const snap = a.assignedQuestions.find((s) => s.questionId === questionId);
            if (!snap) return a;
            const graded = gradeAnswer(question, snap, payload);
            if (telemetry) {
              graded.keystrokeTelemetry = telemetry;
            }
            const updated: ExamAttempt = {
              ...a,
              currentQuestionIndex:
                nextQuestionIndex !== undefined
                  ? nextQuestionIndex
                  : a.currentQuestionIndex,
              answers: {
                ...a.answers,
                [questionId]: graded,
              },
            };
            return recalculateAttemptScores(updated, prev.questions);
          }),
        };
      });

      if (backendConnected) {
        const attSnap = stateRef.current.attempts
          .find((a) => a.id === attemptId)
          ?.assignedQuestions.find((s) => s.questionId === questionId);
        const key = `${attemptId}:${questionId}`;
        const existing = heartbeatQueueRef.current.get(key);
        if (existing) {
          window.clearTimeout(existing.timer);
        }
        const body = JSON.stringify({
          attemptId,
          questionId,
          chapterCategory: attSnap?.chapterCategory,
          renderedSeedVars: attSnap?.seedVars,
          maxPoints: attSnap?.maxPoints,
          answerPayload: payload,
          keystrokeTelemetry: telemetry,
          currentQuestionIndex: nextQuestionIndex,
        });
        const delayMs = typeof payload === 'string' ? 1500 : 500;
        setSyncStatus('SAVING');
        const timer = window.setTimeout(() => {
          heartbeatQueueRef.current.delete(key);
          void apiRequestDetailed('/api/attempts.php?action=heartbeat', {
            method: 'POST',
            headers: buildAttemptAuthHeaders(attemptId),
            body,
          }).then((res) => {
            setSyncStatus(res.ok ? 'SAVED' : 'OFFLINE');
          });
        }, delayMs);
        heartbeatQueueRef.current.set(key, { timer, attemptId, body });
      } else {
        setSyncStatus('OFFLINE');
      }
    },
    [backendConnected, updateState],
  );

  const toggleFlagQuestion = useCallback(
    (attemptId: string, questionId: string) => {
      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) => {
          if (a.id !== attemptId) return a;
          const exists = a.flaggedQuestionIds.includes(questionId);
          return {
            ...a,
            flaggedQuestionIds: exists
              ? a.flaggedQuestionIds.filter((id) => id !== questionId)
              : [...a.flaggedQuestionIds, questionId],
          };
        }),
      }));
    },
    [updateState],
  );

  const updateCurrentIndex = useCallback(
    (attemptId: string, idx: number) => {
      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) =>
          a.id === attemptId ? { ...a, currentQuestionIndex: idx } : a,
        ),
      }));
    },
    [updateState],
  );

  const recordViolation = useCallback(
    (
      attemptId: string,
      event: Omit<ViolationEvent, 'id' | 'occurredAt'>,
    ): { locked: boolean } => {
      let lockedResult = false;
      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) => {
          if (a.id !== attemptId) return a;
          if (a.status === 'SUBMITTED' || a.status === 'AUTO_SUBMITTED') return a;

          const exam = prev.exams.find((e) => e.id === a.examId);
          const maxLeaves =
            (exam?.maxLeaveCount ?? 3) + (a.extraLeaveAllowance ?? 0);
          const maxAway = exam?.maxAwaySeconds ?? 45;

          const isMinor = event.severity === 'MINOR_BLUR';
          const isMajor =
            event.severity === 'MAJOR_LEAVE' ||
            event.severity === 'SPLIT_SCREEN' ||
            event.severity === 'DEVTOOLS';

          const nextLeave = isMajor ? a.leaveCount + 1 : a.leaveCount;
          const nextMinor = isMinor ? a.minorBlurCount + 1 : a.minorBlurCount;
          const nextAway = a.totalAwaySeconds + event.durationSeconds;

          const shouldLock =
            event.severity === 'SPLIT_SCREEN' ||
            nextLeave >= maxLeaves ||
            nextAway >= maxAway;

          lockedResult = shouldLock;

          const nextIntegrity = Math.max(
            0,
            Math.min(
              100,
              100 -
                nextLeave * 12 -
                Math.floor(nextAway / 5) * 3 -
                nextMinor * 2 -
                (event.severity === 'HONEYPOT' ? 40 : 0),
            ),
          );

          const fullEvent: ViolationEvent = {
            ...event,
            id: `vio_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 5)}`,
            occurredAt: new Date().toISOString(),
          };

          return {
            ...a,
            leaveCount: nextLeave,
            minorBlurCount: nextMinor,
            totalAwaySeconds: nextAway,
            integrityScore: nextIntegrity,
            aiFlag: a.aiFlag || event.severity === 'HONEYPOT',
            aiFlagReason:
              event.severity === 'HONEYPOT'
                ? tx({
                    vi: 'Phát hiện từ khóa / đáp án Bẫy AI Honeypot',
                    en: 'AI Honeypot trap keyword / answer detected',
                    zh: '检测到 AI 蜜罐陷阱关键词 / 答案',
                  })
                : a.aiFlagReason,
            status: shouldLock ? 'LOCKED' : a.status,
            lockedAt:
              shouldLock && !a.lockedAt
                ? new Date().toISOString()
                : a.lockedAt,
            violations: [...a.violations, fullEvent],
          };
        }),
      }));

      if (backendConnected) {
        void apiRequest('/api/proctor.php?action=log', {
          method: 'POST',
          headers: buildAttemptAuthHeaders(attemptId),
          body: JSON.stringify({ attemptId, ...event }),
        });
      }

      return { locked: lockedResult };
    },
    [backendConnected, updateState],
  );

  const submitUnlockRequestNote = useCallback(
    (attemptId: string, note: string) => {
      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) =>
          a.id === attemptId ? { ...a, unlockRequestNote: note } : a,
        ),
      }));

      if (backendConnected) {
        void apiRequest('/api/proctor.php?action=unlock_note', {
          method: 'POST',
          headers: buildAttemptAuthHeaders(attemptId),
          body: JSON.stringify({ attemptId, note }),
        });
      }
    },
    [backendConnected, updateState],
  );

  const verifyRescuePin = useCallback(
    (attemptId: string, pin: string): boolean => {
      const attempt = state.attempts.find((a) => a.id === attemptId);
      const exam = state.exams.find((e) => e.id === attempt?.examId);
      if (!attempt || !exam) return false;
      if (pin.trim() !== exam.unlockPin.trim()) return false;

      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) => {
          if (a.id !== attemptId) return a;
          const waitDelta = a.lockedAt
            ? Math.max(
                0,
                Math.round((Date.now() - new Date(a.lockedAt).getTime()) / 1000),
              )
            : 0;
          return {
            ...a,
            status: 'IN_PROGRESS',
            lockedAt: undefined,
            lockedWaitSeconds: a.lockedWaitSeconds + waitDelta,
            extraLeaveAllowance: Math.max(
              a.extraLeaveAllowance + 1,
              a.leaveCount - (exam.maxLeaveCount - 1),
            ),
          };
        }),
      }));

      if (backendConnected) {
        void apiRequest('/api/proctor.php?action=rescue_pin', {
          method: 'POST',
          headers: buildAttemptAuthHeaders(attemptId),
          body: JSON.stringify({ attemptId, pin }),
        });
      }

      return true;
    },
    [backendConnected, state.attempts, state.exams, updateState],
  );

  const submitAttempt = useCallback(
    async (
      attemptId: string,
      forcedByRejectOrSweep = false,
    ): Promise<ExamAttempt | null> => {
      const currentState = stateRef.current;
      const current = currentState.attempts.find((a) => a.id === attemptId);
      if (!current) return null;
      if (current.status === 'SUBMITTED' || current.status === 'AUTO_SUBMITTED') {
        return current;
      }

      const exam = currentState.exams.find((e) => e.id === current.examId);
      const localScored = recalculateAttemptScores(current, currentState.questions);
      const nowIso = new Date().toISOString();
      const isDelayed =
        exam?.emailDeliveryMode === 'DELAYED_BATCH' && exam.status !== 'CLOSED';

      let finalized: ExamAttempt = {
        ...localScored,
        status: forcedByRejectOrSweep ? 'AUTO_SUBMITTED' : 'SUBMITTED',
        submittedAt: localScored.submittedAt ?? nowIso,
        lockedAt: undefined,
        emailSentStatus: isDelayed ? 'RECEIPT_SENT' : 'SENT',
        emailSentAt: nowIso,
      };

      if (backendConnected) {
        await flushPendingHeartbeats(attemptId);
        const submitRes = await apiRequestDetailed<{
          ok: boolean;
          result?: Partial<ExamAttempt>;
          answers?: Array<{
            questionId: string;
            chapterCategory?: string;
            isCorrect?: boolean | null;
            maxPoints?: number;
            earnedPoints?: number;
            gradingFeedback?: string;
            gradingStatus?: AttemptAnswer['gradingStatus'];
            rubricBreakdown?: AttemptAnswer['rubricBreakdown'];
            matchedHighlights?: string[];
            blockedHighlights?: string[];
            honeypotTriggered?: boolean;
          }>;
        }>('/api/attempts.php?action=submit', {
          method: 'POST',
          headers: buildAttemptAuthHeaders(current.id),
          body: JSON.stringify({
            ...localScored,
            attemptId: current.id,
            forcedByRejectOrSweep,
          }),
        });

        if (submitRes.ok && submitRes.data?.ok && submitRes.data.result) {
          const srv = submitRes.data.result;
          const mergedAnswers: Record<string, AttemptAnswer> = {
            ...localScored.answers,
          };
          let hasHoneypot = current.aiFlag;
          for (const sa of submitRes.data.answers ?? []) {
            const prevAns = mergedAnswers[sa.questionId];
            if (sa.honeypotTriggered) hasHoneypot = true;
            const snap = current.assignedQuestions.find(
              (s) => s.questionId === sa.questionId,
            );
            mergedAnswers[sa.questionId] = {
              questionId: sa.questionId,
              chapterCategory:
                sa.chapterCategory ??
                prevAns?.chapterCategory ??
                snap?.chapterCategory ??
                '',
              renderedSeedVars: prevAns?.renderedSeedVars ?? snap?.seedVars ?? {},
              answerPayload: prevAns?.answerPayload ?? '',
              keystrokeTelemetry: prevAns?.keystrokeTelemetry,
              isCorrect: sa.isCorrect ?? prevAns?.isCorrect ?? null,
              maxPoints: sa.maxPoints ?? prevAns?.maxPoints ?? snap?.maxPoints ?? 1,
              earnedPoints: sa.earnedPoints ?? prevAns?.earnedPoints ?? 0,
              gradingFeedback: sa.gradingFeedback ?? prevAns?.gradingFeedback,
              gradingStatus: sa.gradingStatus ?? prevAns?.gradingStatus ?? 'AUTO',
              rubricBreakdown: sa.rubricBreakdown ?? prevAns?.rubricBreakdown,
              matchedHighlights: sa.matchedHighlights ?? prevAns?.matchedHighlights,
              blockedHighlights: sa.blockedHighlights ?? prevAns?.blockedHighlights,
              honeypotTriggered: Boolean(sa.honeypotTriggered),
            };
          }

          finalized = {
            ...localScored,
            answers: mergedAnswers,
            status:
              srv.status ?? (forcedByRejectOrSweep ? 'AUTO_SUBMITTED' : 'SUBMITTED'),
            submittedAt: srv.submittedAt ?? nowIso,
            lockedAt: undefined,
            autoScore: srv.autoScore ?? localScored.autoScore,
            essayScore: srv.essayScore ?? localScored.essayScore,
            totalScore: srv.totalScore ?? localScored.totalScore,
            maxTotalScore: srv.maxTotalScore ?? localScored.maxTotalScore,
            scale10Score: srv.scale10Score ?? localScored.scale10Score,
            integrityScore: srv.integrityScore ?? localScored.integrityScore,
            aiFlag: hasHoneypot,
            emailSentStatus:
              srv.emailSentStatus ?? (isDelayed ? 'RECEIPT_SENT' : 'SENT'),
            emailSentAt: nowIso,
          };
        }
      }

      const isDemoExam =
        finalized.emailSentStatus === 'DEMO_SKIPPED' ||
        exam?.ownerId === 'SYSTEM_DEMO' ||
        Boolean(exam?.id?.startsWith('exm_demo_'));
      if (isDemoExam && finalized.emailSentStatus !== 'DEMO_SKIPPED') {
        finalized = { ...finalized, emailSentStatus: 'DEMO_SKIPPED' };
      }

      const mailLog: EmailLogEntry = {
        id: `mail_${Date.now().toString(36)}`,
        recipient: finalized.studentEmail,
        subject: isDelayed
          ? tx({
              vi: `[VNEconomics Testing] Biên nhận nộp bài: ${exam?.title ?? ''}`,
              en: `[VNEconomics Testing] Submission receipt: ${exam?.title ?? ''}`,
              zh: `[VNEconomics Testing] 交卷回执：${exam?.title ?? ''}`,
            })
          : tx({
              vi: `[VNEconomics Testing] Kết quả bài thi: ${exam?.title ?? ''}`,
              en: `[VNEconomics Testing] Exam results: ${exam?.title ?? ''}`,
              zh: `[VNEconomics Testing] 考试成绩：${exam?.title ?? ''}`,
            }),
        kind: isDelayed ? 'STUDENT_RECEIPT' : 'STUDENT_SCORE',
        status: isDemoExam ? 'DEMO_SKIPPED' : 'SENT',
        summary: isDemoExam
          ? tx({
              vi: `Chế độ Demo: không gửi email thực tế (${finalized.studentCode}).`,
              en: `Demo Mode: actual email was not sent (${finalized.studentCode}).`,
              zh: `演示模式：未发送实际邮件（${finalized.studentCode}）。`,
            })
          : isDelayed
            ? tx({
                vi: `Biên nhận thu bài thành công (${finalized.studentCode}). Điểm chi tiết gửi sau khi đóng ca thi.`,
                en: `Submission receipt confirmed (${finalized.studentCode}). Detailed score will be sent after session close.`,
                zh: `交卷回执已确认（${finalized.studentCode}）。详细成绩将在考试结束后发送。`,
              })
            : tx({
                vi: `Điểm quy đổi ${finalized.scale10Score.toFixed(2)}/10 (${finalized.totalScore}/${finalized.maxTotalScore}đ) | Tin cậy: ${finalized.integrityScore}%`,
                en: `Converted score ${finalized.scale10Score.toFixed(2)}/10 (${finalized.totalScore}/${finalized.maxTotalScore} pts) | Integrity: ${finalized.integrityScore}%`,
                zh: `折算成绩 ${finalized.scale10Score.toFixed(2)}/10（${finalized.totalScore}/${finalized.maxTotalScore} 分）| 诚信度：${finalized.integrityScore}%`,
              }),
        sentAt: nowIso,
      };

      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) => (a.id === attemptId ? finalized : a)),
        emailLogs: [mailLog, ...prev.emailLogs],
      }));

      return finalized;
    },
    [backendConnected, updateState],
  );

  const myDeviceTokenForPoll = getOrCreateDeviceToken();
  const urlAttemptParam =
    typeof window !== 'undefined'
      ? new URLSearchParams(window.location.search).get('attempt')
      : null;
  const pollCandidates = state.attempts
    .filter(
      (a) =>
        a.deviceToken === myDeviceTokenForPoll &&
        (a.status === 'IN_PROGRESS' || a.status === 'PAUSED' || a.status === 'LOCKED'),
    )
    .sort((a, b) => Date.parse(b.startedAt || '0') - Date.parse(a.startedAt || '0'));
  const activePollAttempt =
    (urlAttemptParam && pollCandidates.find((a) => a.id === urlAttemptParam)) ||
    pollCandidates[0];
  const activePollAttemptId = activePollAttempt?.id ?? null;

  useEffect(() => {
    if (!backendConnected || !activePollAttemptId) return;

    let cancelled = false;
    let inFlight = false;

    const tickPoll = async () => {
      if (cancelled || inFlight) return;
      inFlight = true;
      try {
        const curAtt = stateRef.current.attempts.find((a) => a.id === activePollAttemptId);
        const curEx = curAtt
          ? stateRef.current.exams.find((ex) => ex.id === curAtt.examId)
          : undefined;
        const curSh = curAtt?.shiftId
          ? stateRef.current.shifts.find((sh) => sh.id === curAtt.shiftId)
          : undefined;
        const isWaitingContext =
          (curSh?.status ?? curEx?.status) === 'WAITING' ||
          (typeof window !== 'undefined' && window.location.pathname.includes('/lobby'));

        const res = await apiRequestDetailed<{
          ok: boolean;
          s?: ExamAttempt['status'];
          b?: number;
          x?: number;
          w?: number;
          e?: Exam['status'];
          sa?: string;
          peers?: Array<{
            id: string;
            code: string;
            name: string;
            cls?: string;
            av?: string;
          }>;
        }>(
          `/api/proctor.php?action=poll&attemptId=${encodeURIComponent(activePollAttemptId)}${
            isWaitingContext ? '&lobby=1' : ''
          }`,
          {
            method: 'GET',
            headers: buildAttemptAuthHeaders(activePollAttemptId),
          },
        );

        if (cancelled || !res.ok || !res.data?.ok || !res.data.s) return;
        const { s, b, x, w, e, sa, peers } = res.data;

        if (Array.isArray(peers)) {
          const nextPeers = peers.map((p) => ({
            id: p.id,
            studentCode: p.code,
            studentName: p.name,
            className: p.cls ?? '',
            avatarId: resolveAttemptAvatarId({
              studentCode: p.code,
              avatarId: p.av || undefined,
            }),
          }));
          setLobbyPeers((prev) => {
            if (
              prev.length === nextPeers.length &&
              prev.every(
                (item, i) =>
                  item.id === nextPeers[i].id &&
                  item.studentCode === nextPeers[i].studentCode &&
                  item.studentName === nextPeers[i].studentName &&
                  item.className === nextPeers[i].className &&
                  item.avatarId === nextPeers[i].avatarId,
              )
            ) {
              return prev;
            }
            return nextPeers;
          });
        }

        if (s === 'AUTO_SUBMITTED' || s === 'SUBMITTED' || e === 'CLOSED') {
          if (e === 'CLOSED') {
            const targetAtt = stateRef.current.attempts.find(
              (a) => a.id === activePollAttemptId,
            );
            const targetExamId = targetAtt?.examId;
            const targetShiftId = targetAtt?.shiftId;
            if (targetExamId || targetShiftId) {
              updateState((prev) => ({
                ...prev,
                exams: targetExamId
                  ? prev.exams.map((ex) =>
                      ex.id === targetExamId && ex.status !== 'CLOSED'
                        ? { ...ex, status: 'CLOSED' }
                        : ex,
                    )
                  : prev.exams,
                shifts: targetShiftId
                  ? prev.shifts.map((sh) =>
                      sh.id === targetShiftId && sh.status !== 'CLOSED'
                        ? { ...sh, status: 'CLOSED' }
                        : sh,
                    )
                  : prev.shifts,
              }));
            }
          }
          if (autoSubmittedPollRef.current !== activePollAttemptId) {
            autoSubmittedPollRef.current = activePollAttemptId;
            void submitAttempt(activePollAttemptId, true);
          }
          return;
        }

        const curr = stateRef.current.attempts.find((a) => a.id === activePollAttemptId);
        const currExam = curr
          ? stateRef.current.exams.find((ex) => ex.id === curr.examId)
          : undefined;
        const currShift = curr?.shiftId
          ? stateRef.current.shifts.find((sh) => sh.id === curr.shiftId)
          : undefined;

        const isDemoPollRoom = Boolean(
          currExam &&
            (!currExam.ownerId ||
              currExam.ownerId === 'SYSTEM_DEMO' ||
              currExam.id.startsWith('exm_demo_')),
        );
        const demoOverrides = isDemoPollRoom ? readDemoStatusOverrides() : {};
        const demoOverrideStatus = isDemoPollRoom
          ? (currShift && demoOverrides[currShift.id]) ??
            (currExam ? demoOverrides[currExam.id] : undefined)
          : undefined;
        const effectivePollExamStatus = demoOverrideStatus ?? e;

        const attemptChanged =
          curr &&
          (curr.status !== s ||
            (b !== undefined && curr.bonusSeconds !== b) ||
            (x !== undefined && curr.extraLeaveAllowance !== x) ||
            (w !== undefined && curr.lockedWaitSeconds !== w) ||
            Boolean(!demoOverrideStatus && sa && curr.startedAt !== sa));
        const examChanged = Boolean(
          (currExam &&
            effectivePollExamStatus &&
            currExam.status !== effectivePollExamStatus) ||
            (currShift &&
              effectivePollExamStatus &&
              currShift.status !== effectivePollExamStatus),
        );

        if (!attemptChanged && !examChanged) return;

        updateState((prev) => ({
          ...prev,
          exams:
            examChanged && currExam && effectivePollExamStatus
              ? prev.exams.map((ex) =>
                  ex.id === currExam.id ? { ...ex, status: effectivePollExamStatus } : ex,
                )
              : prev.exams,
          shifts:
            examChanged && currShift && effectivePollExamStatus
              ? prev.shifts.map((sh) =>
                  sh.id === currShift.id ? { ...sh, status: effectivePollExamStatus } : sh,
                )
              : prev.shifts,
          attempts: attemptChanged
            ? prev.attempts.map((a) => {
                if (a.id !== activePollAttemptId) return a;
                return {
                  ...a,
                  status: s,
                  lockedAt: s === 'IN_PROGRESS' ? undefined : a.lockedAt,
                  bonusSeconds: b ?? a.bonusSeconds,
                  extraLeaveAllowance: x ?? a.extraLeaveAllowance,
                  lockedWaitSeconds: w ?? a.lockedWaitSeconds,
                  startedAt: !demoOverrideStatus && sa ? sa : a.startedAt,
                };
              })
            : prev.attempts,
        }));
      } finally {
        inFlight = false;
      }
    };

    let timeoutId: number | null = null;

    const scheduleNext = () => {
      if (cancelled) return;
      const attNow = stateRef.current.attempts.find((a) => a.id === activePollAttemptId);
      const exNow = attNow
        ? stateRef.current.exams.find((ex) => ex.id === attNow.examId)
        : undefined;
      const shNow = attNow?.shiftId
        ? stateRef.current.shifts.find((sh) => sh.id === attNow.shiftId)
        : undefined;
      const isWaitingRoom = (shNow?.status ?? exNow?.status) === 'WAITING';
      const delayMs = isWaitingRoom
        ? 2500 + Math.floor(Math.random() * 400)
        : 6000 + Math.floor(Math.random() * 2500 - 1250);
      timeoutId = window.setTimeout(() => {
        void runLoop();
      }, delayMs);
    };

    const runLoop = async () => {
      if (cancelled) return;
      if (document.visibilityState !== 'hidden') {
        await tickPoll();
      }
      scheduleNext();
    };

    const handleVisibilityChange = () => {
      if (!cancelled && document.visibilityState === 'visible') {
        void tickPoll();
      }
    };

    document.addEventListener('visibilitychange', handleVisibilityChange);
    void tickPoll();
    scheduleNext();

    const attForSignal = stateRef.current.attempts.find((a) => a.id === activePollAttemptId);
    const unsubExamSignal = attForSignal?.examId
      ? subscribeRealtimeSignal(`exam_${attForSignal.examId}`, () => {
          void tickPoll();
        })
      : () => {};
    const unsubShiftSignal = attForSignal?.shiftId
      ? subscribeRealtimeSignal(`shift_${attForSignal.shiftId}`, () => {
          void tickPoll();
        })
      : () => {};

    return () => {
      cancelled = true;
      unsubExamSignal();
      unsubShiftSignal();
      if (timeoutId !== null) {
        window.clearTimeout(timeoutId);
      }
      document.removeEventListener('visibilitychange', handleVisibilityChange);
    };
  }, [backendConnected, activePollAttemptId, submitAttempt, updateState]);

  const correctStudentEmail = useCallback(
    (attemptId: string, newEmail: string): boolean => {
      const att = state.attempts.find((a) => a.id === attemptId);
      if (!att || att.emailEditCount >= 1) return false;
      const submittedTime = att.submittedAt
        ? new Date(att.submittedAt).getTime()
        : Date.now();
      if (Date.now() - submittedTime > 5 * 60 * 1000) return false;

      const cleanEmail = newEmail.trim().toLowerCase();
      const nowIso = new Date().toISOString();
      const exam = state.exams.find((e) => e.id === att.examId);

      updateState((prev) => {
        const isDemoExam =
          exam?.ownerId === 'SYSTEM_DEMO' || Boolean(exam?.id?.startsWith('exm_demo_'));
        return {
          ...prev,
          attempts: prev.attempts.map((a) =>
            a.id === attemptId
              ? {
                  ...a,
                  studentEmail: cleanEmail,
                  emailEditCount: a.emailEditCount + 1,
                  emailSentStatus: isDemoExam ? 'DEMO_SKIPPED' : a.emailSentStatus,
                  emailSentAt: nowIso,
                }
              : a,
          ),
          emailLogs: [
            {
              id: `mail_${Date.now().toString(36)}`,
              recipient: cleanEmail,
              subject: tx({
                vi: `[VNEconomics Testing] Gửi lại kết quả bài thi: ${exam?.title ?? ''}`,
                en: `[VNEconomics Testing] Resent exam results: ${exam?.title ?? ''}`,
                zh: `[VNEconomics Testing] 重发考试成绩：${exam?.title ?? ''}`,
              }),
              kind:
                exam?.emailDeliveryMode === 'DELAYED_BATCH' && exam.status !== 'CLOSED'
                  ? 'STUDENT_RECEIPT'
                  : 'STUDENT_SCORE',
              status: isDemoExam ? 'DEMO_SKIPPED' : 'SENT',
              summary: isDemoExam
                ? tx({
                    vi: `Chế độ Demo: không gửi email thực tế (MSSV: ${att.studentCode}).`,
                    en: `Demo Mode: actual email was not sent (ID: ${att.studentCode}).`,
                    zh: `演示模式：未发送实际邮件（学号：${att.studentCode}）。`,
                  })
                : tx({
                    vi: `Sinh viên tự điều chỉnh email nhận kết quả (MSSV: ${att.studentCode}).`,
                    en: `Student updated recipient email for results (ID: ${att.studentCode}).`,
                    zh: `学生自行更新了成绩接收邮箱（学号：${att.studentCode}）。`,
                  }),
              sentAt: nowIso,
            },
            ...prev.emailLogs,
          ],
        };
      });

      if (backendConnected) {
        void apiRequest('/api/attempts.php?action=correct_email', {
          method: 'POST',
          headers: buildAttemptAuthHeaders(attemptId),
          body: JSON.stringify({ attemptId, newEmail: cleanEmail }),
        });
      }

      return true;
    },
    [backendConnected, state.attempts, state.exams, updateState],
  );

  const proctorDecision = useCallback(
    (
      attemptId: string,
      decision: 'ACCEPT_KEEP' | 'ACCEPT_COMPENSATE' | 'REJECT',
      extraSeconds?: number,
    ) => {
      if (decision === 'REJECT') {
        if (backendConnected) {
          const nowIso = new Date().toISOString();
          updateState((prev) => ({
            ...prev,
            attempts: prev.attempts.map((a) =>
              a.id === attemptId
                ? {
                    ...a,
                    status: 'AUTO_SUBMITTED',
                    submittedAt: a.submittedAt ?? nowIso,
                    lockedAt: undefined,
                  }
                : a,
            ),
          }));
          void apiRequest<{ ok: boolean; attempt?: Partial<ExamAttempt> }>(
            '/api/proctor.php?action=decision',
            {
              method: 'POST',
              body: JSON.stringify({ attemptId, decision: 'REJECT' }),
            },
          ).then((res) => {
            if (res?.ok && res.attempt) {
              updateState((prev) => ({
                ...prev,
                attempts: prev.attempts.map((a) =>
                  a.id === attemptId
                    ? { ...a, ...res.attempt, lockedAt: undefined }
                    : a,
                ),
              }));
            }
          });
          return;
        }
        void submitAttempt(attemptId, true);
        return;
      }

      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) => {
          if (a.id !== attemptId) return a;
          const waitSec = a.lockedAt
            ? Math.max(
                0,
                Math.round((Date.now() - new Date(a.lockedAt).getTime()) / 1000),
              )
            : 0;
          const bonusAdded =
            decision === 'ACCEPT_COMPENSATE' ? (extraSeconds ?? waitSec) : 0;
          return {
            ...a,
            status: 'IN_PROGRESS',
            lockedAt: undefined,
            lockedWaitSeconds: a.lockedWaitSeconds + waitSec,
            bonusSeconds: a.bonusSeconds + bonusAdded,
            extraLeaveAllowance: a.extraLeaveAllowance + 2,
          };
        }),
      }));

      if (backendConnected) {
        void apiRequest('/api/proctor.php?action=decision', {
          method: 'POST',
          body: JSON.stringify({ attemptId, decision, extraSeconds }),
        }).then(() => {
          const att = stateRef.current.attempts.find((a) => a.id === attemptId);
          if (att?.examId) {
            void publishRealtimeSignal(`exam_${att.examId}`, 'EXAM_ROOM', 'DECISION');
          }
          if (att?.shiftId) {
            void publishRealtimeSignal(`shift_${att.shiftId}`, 'EXAM_ROOM', 'DECISION');
          }
        });
      }
    },
    [backendConnected, submitAttempt, updateState],
  );

  const resetAttemptDevice = useCallback(
    (attemptId: string) => {
      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) =>
          a.id === attemptId
            ? {
                ...a,
                deviceToken: '',
                status: a.status === 'LOCKED' ? 'IN_PROGRESS' : a.status,
                lockedAt: undefined,
              }
            : a,
        ),
      }));

      if (backendConnected) {
        void apiRequest('/api/proctor.php?action=reset_device', {
          method: 'POST',
          body: JSON.stringify({ attemptId }),
        });
      }
    },
    [backendConnected, updateState],
  );

  const addBonusTimeToAttempt = useCallback(
    (attemptId: string, extraSeconds: number) => {
      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) =>
          a.id === attemptId
            ? { ...a, bonusSeconds: a.bonusSeconds + extraSeconds }
            : a,
        ),
      }));

      if (backendConnected) {
        void apiRequest('/api/proctor.php?action=bonus_time', {
          method: 'POST',
          body: JSON.stringify({ attemptId, extraSeconds }),
        });
      }
    },
    [backendConnected, updateState],
  );

  const closeExamAndSweep = useCallback(
    (examId: string, shiftId?: string): { sweptCount: number } => {
      let sweptCount = 0;
      const nowIso = new Date().toISOString();

      updateState((prev) => {
        const exam = prev.exams.find((e) => e.id === examId);
        if (!exam) return prev;

        const isDemoContext =
          instructorUser?.role !== 'OFFICIAL' ||
          exam.ownerId === 'SYSTEM_DEMO' ||
          exam.id.startsWith('exm_demo_');
        const mailStatus: EmailLogEntry['status'] = isDemoContext ? 'DEMO_SKIPPED' : 'SENT';

        const newMailLogs: EmailLogEntry[] = [];
        const updatedAttempts = prev.attempts.map((a) => {
          if (a.examId !== examId) return a;
          if (shiftId && a.shiftId && a.shiftId !== shiftId) return a;

          let nextA = recalculateAttemptScores(a, prev.questions);
          if (
            nextA.status === 'IN_PROGRESS' ||
            nextA.status === 'PAUSED' ||
            nextA.status === 'LOCKED'
          ) {
            sweptCount += 1;
            nextA = {
              ...nextA,
              status: 'AUTO_SUBMITTED',
              submittedAt: nowIso,
              lockedAt: undefined,
            };
          }

          if (nextA.emailSentStatus !== 'SENT' && nextA.emailSentStatus !== 'DEMO_SKIPPED') {
            nextA = {
              ...nextA,
              emailSentStatus: isDemoContext ? 'DEMO_SKIPPED' : 'SENT',
              emailSentAt: nowIso,
            };
            newMailLogs.push({
              id: `mail_${Date.now().toString(36)}_${nextA.studentCode}`,
              recipient: nextA.studentEmail,
              subject: tx({
                vi: `[VNEconomics Testing] Bảng điểm chính thức: ${exam.title}`,
                en: `[VNEconomics Testing] Official score sheet: ${exam.title}`,
                zh: `[VNEconomics Testing] 正式成绩单：${exam.title}`,
              }),
              kind: 'STUDENT_SCORE',
              status: mailStatus,
              summary: isDemoContext
                ? tx({
                    vi: `Chế độ Demo: không gửi email thực tế (${nextA.studentCode}).`,
                    en: `Demo Mode: actual email was not sent (${nextA.studentCode}).`,
                    zh: `演示模式：未发送实际邮件（${nextA.studentCode}）。`,
                  })
                : tx({
                    vi: `Điểm quy đổi ${nextA.scale10Score.toFixed(2)}/10 (${nextA.totalScore}/${nextA.maxTotalScore}đ) | Tin cậy: ${nextA.integrityScore}%`,
                    en: `Converted score ${nextA.scale10Score.toFixed(2)}/10 (${nextA.totalScore}/${nextA.maxTotalScore} pts) | Integrity: ${nextA.integrityScore}%`,
                    zh: `折算成绩 ${nextA.scale10Score.toFixed(2)}/10（${nextA.totalScore}/${nextA.maxTotalScore} 分）| 诚信度：${nextA.integrityScore}%`,
                  }),
              sentAt: nowIso,
            });
          }
          return nextA;
        });

        const chapterStats = computeChapterMastery(updatedAttempts, examId);
        const csvName = `VNE_BangDiem_${exam.roomPin}_${nowIso.slice(0, 10)}.csv`;
        buildExamCsvContent(exam, updatedAttempts, chapterStats);
        const totalExamAttempts = updatedAttempts.filter((x) => x.examId === examId).length;

        const instructorReportLog: EmailLogEntry = {
          id: `mail_rep_${Date.now().toString(36)}`,
          recipient: exam.instructorEmail,
          subject: tx({
            vi: `[VNEconomics Testing] Báo cáo Tổng hợp Ca thi (${exam.roomPin}): ${exam.title}`,
            en: `[VNEconomics Testing] Session Summary Report (${exam.roomPin}): ${exam.title}`,
            zh: `[VNEconomics Testing] 考场汇总报告 (${exam.roomPin})：${exam.title}`,
          }),
          kind: 'INSTRUCTOR_REPORT',
          status: mailStatus,
          summary: isDemoContext
            ? tx({
                vi: `Chế độ Demo: đã chốt ${totalExamAttempts} bài thi (không gửi email thực tế).`,
                en: `Demo Mode: finalized ${totalExamAttempts} attempts (actual email not sent).`,
                zh: `演示模式：已锁定 ${totalExamAttempts} 份答卷（未发送实际邮件）。`,
              })
            : tx({
                vi: `Đã chốt ${totalExamAttempts} bài thi (thu tự động ${sweptCount} bài treo) kèm thống kê theo Chương.`,
                en: `Finalized ${totalExamAttempts} attempts (auto-collected ${sweptCount} pending) with chapter breakdown.`,
                zh: `已锁定 ${totalExamAttempts} 份答卷（自动收卷 ${sweptCount} 份滞留答卷）及分章统计。`,
              }),
          csvAttachmentName: csvName,
          sentAt: nowIso,
        };

        return {
          ...prev,
          exams: shiftId
            ? prev.exams
            : prev.exams.map((e) =>
                e.id === examId
                  ? {
                      ...e,
                      status: 'CLOSED',
                      reportSentStatus: 'SENT',
                      reportSentAt: nowIso,
                    }
                  : e,
              ),
          shifts: prev.shifts.map((s) =>
            (shiftId ? s.id === shiftId : s.examId === examId)
              ? {
                  ...s,
                  status: 'CLOSED',
                  reportSentStatus: mailStatus === 'DEMO_SKIPPED' ? 'DEMO_SKIPPED' : 'SENT',
                  reportSentAt: nowIso,
                }
              : s,
          ),
          attempts: updatedAttempts,
          emailLogs: [instructorReportLog, ...newMailLogs, ...prev.emailLogs],
        };
      });

      if (backendConnected) {
        void apiRequest('/api/attempts.php?action=sweep', {
          method: 'POST',
          body: JSON.stringify({ examId, shiftId }),
        });
      }

      return { sweptCount };
    },
    [backendConnected, updateState],
  );

  const overrideEssayScore = useCallback(
    (
      attemptId: string,
      questionId: string,
      newScore: number,
      note?: string,
    ) => {
      mutationEpochRef.current += 1;
      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) => {
          if (a.id !== attemptId) return a;
          const existingAns = a.answers[questionId];
          if (!existingAns) return a;
          const clamped = Math.max(
            0,
            Math.min(existingAns.maxPoints, Math.round(newScore * 100) / 100),
          );
          const updated: ExamAttempt = {
            ...a,
            answers: {
              ...a.answers,
              [questionId]: {
                ...existingAns,
                earnedPoints: clamped,
                gradingStatus: 'MANUAL_OVERRIDE',
                isCorrect: clamped >= existingAns.maxPoints * 0.5,
                gradingFeedback: note
                  ? tx({
                      vi: `${note} (Giảng viên chấm ${clamped}/${existingAns.maxPoints}đ)`,
                      en: `${note} (Instructor graded ${clamped}/${existingAns.maxPoints} pts)`,
                      zh: `${note}（教师评分 ${clamped}/${existingAns.maxPoints} 分）`,
                    })
                  : tx({
                      vi: `Giảng viên điều chỉnh trực tiếp: ${clamped}/${existingAns.maxPoints}đ`,
                      en: `Direct instructor adjustment: ${clamped}/${existingAns.maxPoints} pts`,
                      zh: `教师直接调整评分：${clamped}/${existingAns.maxPoints} 分`,
                    }),
              },
            },
          };
          return recalculateAttemptScores(updated, prev.questions);
        }),
      }));

      if (backendConnected) {
        void apiRequest('/api/proctor.php?action=override_essay', {
          method: 'POST',
          body: JSON.stringify({ attemptId, questionId, newScore, note }),
        });
      }
    },
    [backendConnected, updateState],
  );

  const enrichRubricAndRegradeExam = useCallback(
    (
      examId: string,
      questionId: string,
      slotId: string,
      newPhrase: string,
    ): { updatedCount: number } => {
      const cleanPhrase = newPhrase.trim();
      if (!cleanPhrase) return { updatedCount: 0 };

      mutationEpochRef.current += 1;
      let updatedCount = 0;
      let syncedRubric: RubricSlot[] | undefined;
      let syncedSampleAnswer: string | undefined;

      updateState((prev) => {
        const nextQuestions = prev.questions.map((q) => {
          if (q.id !== questionId || !q.gradingRubric) return q;
          const nextRubric: RubricSlot[] = q.gradingRubric.map((slot) => {
            if (slot.id !== slotId) return slot;
            if (slot.acceptedPhrases.includes(cleanPhrase)) return slot;
            return {
              ...slot,
              acceptedPhrases: [...slot.acceptedPhrases, cleanPhrase],
            };
          });
          syncedRubric = nextRubric;
          syncedSampleAnswer = q.sampleAnswer;
          return { ...q, gradingRubric: nextRubric };
        });

        const updatedQuestion = nextQuestions.find((q) => q.id === questionId);
        if (!updatedQuestion) return prev;

        const nextAttempts = prev.attempts.map((a) => {
          if (a.examId !== examId) return a;
          const ans = a.answers[questionId];
          if (!ans || ans.gradingStatus === 'MANUAL_OVERRIDE') return a;

          const snap = a.assignedQuestions.find((s) => s.questionId === questionId);
          if (!snap) return a;

          const text =
            typeof ans.answerPayload === 'string' ? ans.answerPayload : '';
          const res = gradeMicroEssayRubric(
            updatedQuestion,
            text,
            snap.seedVars,
            snap.maxPoints,
          );
          updatedCount += 1;

          const nextAttempt: ExamAttempt = {
            ...a,
            answers: {
              ...a.answers,
              [questionId]: {
                ...ans,
                earnedPoints: res.earnedPoints,
                gradingFeedback: res.feedback,
                rubricBreakdown: res.breakdown,
                matchedHighlights: res.matchedHighlights,
                blockedHighlights: res.blockedHighlights,
                honeypotTriggered: res.honeypotTriggered,
                isCorrect:
                  res.earnedPoints >= snap.maxPoints * 0.5
                    ? true
                    : res.earnedPoints > 0
                      ? null
                      : false,
              },
            },
          };
          return recalculateAttemptScores(nextAttempt, nextQuestions);
        });

        return {
          ...prev,
          questions: nextQuestions,
          attempts: nextAttempts,
        };
      });

      if (backendConnected && syncedRubric) {
        void apiRequest('/api/exams.php?action=regrade_rubric', {
          method: 'POST',
          body: JSON.stringify({
            questionId,
            gradingRubric: syncedRubric,
            sampleAnswer: syncedSampleAnswer ?? null,
          }),
        });
      }

      return { updatedCount };
    },
    [backendConnected, updateState],
  );

  const addCourse = useCallback(
    (course: Omit<Course, 'id'>): Course => {
      const newCourse: Course = {
        ...course,
        ownerId: course.ownerId ?? instructorUser?.id,
        id: `course_${Date.now().toString(36)}`,
      };
      updateState((prev) => ({
        ...prev,
        courses: [...prev.courses, newCourse],
      }));

      if (backendConnected) {
        void apiRequest('/api/exams.php?action=save_course', {
          method: 'POST',
          body: JSON.stringify(newCourse),
        });
      }
      return newCourse;
    },
    [backendConnected, instructorUser?.id, updateState],
  );

  const updateCourse = useCallback(
    async (course: Course): Promise<{ ok: boolean; error?: string }> => {
      const prevCourse = stateRef.current.courses.find((c) => c.id === course.id);
      updateState((prev) => ({
        ...prev,
        courses: prev.courses.map((c) => (c.id === course.id ? course : c)),
      }));

      if (backendConnected) {
        const res = await apiRequestDetailed<{ ok: boolean; course?: Course; error?: string }>(
          '/api/exams.php?action=save_course',
          {
            method: 'POST',
            body: JSON.stringify(course),
          },
        );
        if (!res.ok || !res.data?.ok) {
          if (prevCourse) {
            updateState((prev) => ({
              ...prev,
              courses: prev.courses.map((c) => (c.id === course.id ? prevCourse : c)),
            }));
          }
          return {
            ok: false,
            error:
              res.error ||
              res.data?.error ||
              tx({
                vi: 'Không thể cập nhật học phần.',
                en: 'Unable to update course.',
                zh: '无法更新课程。',
              }),
          };
        }
      }
      return { ok: true };
    },
    [backendConnected, updateState],
  );

  const deleteCourse = useCallback(
    async (courseId: string): Promise<{ ok: boolean; error?: string }> => {
      const prevCourses = stateRef.current.courses;
      const prevQuestions = stateRef.current.questions;
      updateState((prev) => ({
        ...prev,
        courses: prev.courses.filter((c) => c.id !== courseId),
        questions: prev.questions.filter((q) => q.courseId !== courseId),
      }));

      if (backendConnected) {
        const res = await apiRequestDetailed<{ ok: boolean; error?: string }>(
          '/api/exams.php?action=delete_course',
          {
            method: 'POST',
            body: JSON.stringify({ id: courseId }),
          },
        );
        if (!res.ok || !res.data?.ok) {
          updateState((prev) => ({
            ...prev,
            courses: prevCourses,
            questions: prevQuestions,
          }));
          return {
            ok: false,
            error:
              res.error ||
              res.data?.error ||
              tx({
                vi: 'Không thể xóa học phần.',
                en: 'Unable to delete course.',
                zh: '无法删除课程。',
              }),
          };
        }
      }
      return { ok: true };
    },
    [backendConnected, updateState],
  );

  const upsertQuestion = useCallback(
    async (question: Question): Promise<void> => {
      mutationEpochRef.current += 1;
      updateState((prev) => {
        const exists = prev.questions.some((q) => q.id === question.id);
        const nextQuestions = exists
          ? prev.questions.map((q) => (q.id === question.id ? question : q))
          : [question, ...prev.questions];
        const nextAttempts = prev.attempts.map((a) => {
          const usesQ = a.assignedQuestions.some((s) => s.questionId === question.id);
          return usesQ ? recalculateAttemptScores(a, nextQuestions) : a;
        });
        return {
          ...prev,
          questions: nextQuestions,
          attempts: nextAttempts,
        };
      });

      if (backendConnected) {
        await apiRequest('/api/exams.php?action=save_question', {
          method: 'POST',
          body: JSON.stringify(question),
        });
      }
    },
    [backendConnected, updateState],
  );

  const regradeExamAttempts = useCallback(
    async (examId: string, shiftId?: string): Promise<{ regradedCount: number }> => {
      mutationEpochRef.current += 1;
      let localCount = 0;
      updateState((prev) => ({
        ...prev,
        attempts: prev.attempts.map((a) => {
          if (a.examId !== examId) return a;
          if (shiftId && a.shiftId && a.shiftId !== shiftId) return a;
          if (a.status !== 'SUBMITTED' && a.status !== 'AUTO_SUBMITTED') return a;
          localCount += 1;
          return recalculateAttemptScores(a, prev.questions);
        }),
      }));

      if (backendConnected) {
        const res = await apiRequestDetailed<{
          ok: boolean;
          regradedCount?: number;
          attempts?: Array<Record<string, unknown>>;
        }>('/api/exams.php?action=regrade_exam', {
          method: 'POST',
          body: JSON.stringify({ examId, shiftId }),
        });
        if (res.ok && res.data?.ok) {
          if (Array.isArray(res.data.attempts) && res.data.attempts.length > 0) {
            const hydrated = res.data.attempts.map(normalizeServerAttempt);
            updateState((prev) => ({
              ...prev,
              attempts: upsertById(prev.attempts, hydrated),
            }));
          }
          return { regradedCount: res.data.regradedCount ?? localCount };
        }
      }

      return { regradedCount: localCount };
    },
    [backendConnected, updateState],
  );

  const deleteQuestion = useCallback(
    (questionId: string) => {
      updateState((prev) => ({
        ...prev,
        questions: prev.questions.filter((q) => q.id !== questionId),
      }));

      if (backendConnected) {
        void apiRequest('/api/exams.php?action=delete_question', {
          method: 'POST',
          body: JSON.stringify({ id: questionId }),
        });
      }
    },
    [backendConnected, updateState],
  );

  const importQuestionsBulk = useCallback(
    (
      incoming: Question[],
      options?: {
        mode?: 'UPSERT' | 'APPEND' | 'REPLACE_COURSE';
        courseId?: string;
        syncExamId?: string;
      },
    ): { addedCount: number; updatedCount: number; syncedChapters: number } => {
      const mode = options?.mode ?? 'UPSERT';
      const targetCourseId = options?.courseId ?? incoming[0]?.courseId;
      let addedCount = 0;
      let updatedCount = 0;
      let syncedChapters = 0;
      let preparedIncoming = incoming;

      updateState((prev) => {
        const existingIdSet = new Set(prev.questions.map((q) => q.id));

        if (mode === 'APPEND') {
          preparedIncoming = incoming.map((q, idx) =>
            existingIdSet.has(q.id)
              ? {
                  ...q,
                  id: `q_app_${Date.now().toString(36)}_${idx}_${Math.random().toString(36).slice(2, 5)}`,
                }
              : q,
          );
          addedCount = preparedIncoming.length;
        } else if (mode === 'REPLACE_COURSE') {
          addedCount = incoming.length;
        } else {
          for (const q of incoming) {
            if (existingIdSet.has(q.id)) {
              updatedCount += 1;
            } else {
              addedCount += 1;
            }
          }
        }

        const incomingMap = new Map(preparedIncoming.map((q) => [q.id, q]));
        let nextQuestions: Question[];

        if (mode === 'REPLACE_COURSE' && targetCourseId) {
          const otherCourseQuestions = prev.questions.filter(
            (q) => q.courseId !== targetCourseId,
          );
          nextQuestions = [...preparedIncoming, ...otherCourseQuestions];
        } else if (mode === 'APPEND') {
          nextQuestions = [...preparedIncoming, ...prev.questions];
        } else {
          const updatedExisting = prev.questions.map(
            (q) => incomingMap.get(q.id) ?? q,
          );
          const brandNew = preparedIncoming.filter((q) => !existingIdSet.has(q.id));
          nextQuestions = [...brandNew, ...updatedExisting];
        }

        let nextExams = prev.exams;
        if (options?.syncExamId) {
          const incomingChapters = Array.from(
            new Set(
              preparedIncoming
                .map((q) => q.chapterCategory.trim())
                .filter(Boolean),
            ),
          );
          nextExams = prev.exams.map((ex) => {
            if (ex.id !== options.syncExamId) return ex;
            const knownChapters = new Set(
              ex.chapterMatrix.map((r) => r.chapterCategory),
            );
            const additions = incomingChapters
              .filter((ch) => !knownChapters.has(ch))
              .map((ch) => ({
                chapterCategory: ch,
                questionCount: 1,
                percent: 0,
                pointsPerQuestion: 1,
              }));
            syncedChapters = additions.length;
            if (additions.length === 0) return ex;
            return {
              ...ex,
              chapterMatrix: [...ex.chapterMatrix, ...additions],
            };
          });
        }

        return {
          ...prev,
          questions: nextQuestions,
          exams: nextExams,
        };
      });

      if (backendConnected && preparedIncoming.length > 0) {
        void apiRequest('/api/exams.php?action=import_questions_bulk', {
          method: 'POST',
          body: JSON.stringify({
            mode,
            courseId: targetCourseId,
            questions: preparedIncoming,
          }),
        });
      }

      return { addedCount, updatedCount, syncedChapters };
    },
    [backendConnected, updateState],
  );

  const upsertExam = useCallback(
    async (exam: Exam): Promise<{ ok: boolean; error?: string }> => {
      mutationEpochRef.current += 1;
      const prevExam = stateRef.current.exams.find((e) => e.id === exam.id);
      const transitioningToOpen = Boolean(
        prevExam && prevExam.status !== 'OPEN' && exam.status === 'OPEN',
      );
      const releasedIso = new Date().toISOString();
      const relatedShiftIds = stateRef.current.shifts
        .filter((s) => s.examId === exam.id)
        .map((s) => s.id);
      updateState((prev) => {
        const exists = prev.exams.some((e) => e.id === exam.id);
        return {
          ...prev,
          exams: exists
            ? prev.exams.map((e) => (e.id === exam.id ? exam : e))
            : [exam, ...prev.exams],
          shifts: prev.shifts.map((s) =>
            s.examId === exam.id ? { ...s, status: exam.status } : s,
          ),
          attempts: transitioningToOpen
            ? prev.attempts.map((a) =>
                a.examId === exam.id && isAttemptEligibleForClockReset(a, false)
                  ? { ...a, startedAt: releasedIso }
                  : a,
              )
            : prev.attempts,
        };
      });

      if (!isOfficialInstructorRef.current) {
        writeDemoStatusOverrides([exam.id, ...relatedShiftIds], exam.status);
        return { ok: true };
      }

      if (backendConnected) {
        const res = await apiRequestDetailed<{ ok: boolean; exam?: Exam; error?: string }>(
          '/api/exams.php?action=save_exam',
          {
            method: 'POST',
            body: JSON.stringify(exam),
          },
        );
        if (!res.ok || !res.data?.ok) {
          updateState((prev) => ({
            ...prev,
            exams: prevExam
              ? prev.exams.map((e) => (e.id === exam.id ? prevExam : e))
              : prev.exams.filter((e) => e.id !== exam.id),
          }));
          return {
            ok: false,
            error:
              res.error ||
              res.data?.error ||
              tx({
                vi: 'Không thể lưu đề thi lên máy chủ.',
                en: 'Unable to save exam to server.',
                zh: '无法将试卷保存至服务器。',
              }),
          };
        }
        if (res.data.exam) {
          const saved = normalizeServerExam(res.data.exam);
          updateState((prev) => ({
            ...prev,
            exams: prev.exams.map((e) => (e.id === exam.id ? saved : e)),
          }));
        }
        void publishRealtimeSignal(`exam_${exam.id}`, 'EXAM_ROOM', exam.status);
      }
      return { ok: true };
    },
    [backendConnected, updateState],
  );

  const deleteExam = useCallback(
    async (examId: string): Promise<{ ok: boolean; error?: string }> => {
      mutationEpochRef.current += 1;
      const prevExams = stateRef.current.exams;
      const prevShifts = stateRef.current.shifts;
      updateState((prev) => ({
        ...prev,
        exams: prev.exams.filter((e) => e.id !== examId),
        shifts: prev.shifts.filter((s) => s.examId !== examId),
      }));

      if (backendConnected) {
        const res = await apiRequestDetailed<{ ok: boolean; error?: string }>(
          '/api/exams.php?action=delete_exam',
          {
            method: 'POST',
            body: JSON.stringify({ id: examId }),
          },
        );
        if (!res.ok || !res.data?.ok) {
          updateState((prev) => ({
            ...prev,
            exams: prevExams,
            shifts: prevShifts,
          }));
          return {
            ok: false,
            error:
              res.error ||
              res.data?.error ||
              tx({
                vi: 'Không thể xóa đề thi.',
                en: 'Unable to delete exam.',
                zh: '无法删除试卷。',
              }),
          };
        }
      }
      return { ok: true };
    },
    [backendConnected, updateState],
  );

  const upsertShift = useCallback(
    async (
      shift: ExamShift,
    ): Promise<{ ok: boolean; shift?: ExamShift; error?: string }> => {
      mutationEpochRef.current += 1;
      const prevShift = stateRef.current.shifts.find((s) => s.id === shift.id);
      const transitioningToOpen = Boolean(
        prevShift && prevShift.status !== 'OPEN' && shift.status === 'OPEN',
      );
      const releasedIso = new Date().toISOString();
      updateState((prev) => {
        const exists = prev.shifts.some((s) => s.id === shift.id);
        return {
          ...prev,
          shifts: exists
            ? prev.shifts.map((s) => (s.id === shift.id ? shift : s))
            : [shift, ...prev.shifts],
          exams: prev.exams.map((e) =>
            e.id === shift.examId ? { ...e, status: shift.status } : e,
          ),
          attempts: transitioningToOpen
            ? prev.attempts.map((a) =>
                (a.shiftId === shift.id || (!a.shiftId && a.examId === shift.examId)) &&
                isAttemptEligibleForClockReset(a, false)
                  ? { ...a, startedAt: releasedIso }
                  : a,
              )
            : prev.attempts,
        };
      });

      if (!isOfficialInstructorRef.current) {
        writeDemoStatusOverrides([shift.examId, shift.id], shift.status);
        return { ok: true, shift };
      }

      if (backendConnected) {
        const res = await apiRequestDetailed<{
          ok: boolean;
          shift?: ExamShift;
          error?: string;
        }>('/api/exams.php?action=save_shift', {
          method: 'POST',
          body: JSON.stringify(shift),
        });
        if (!res.ok || !res.data?.ok) {
          return {
            ok: false,
            error:
              res.error ||
              res.data?.error ||
              tx({
                vi: 'Không thể lưu ca thi lên máy chủ.',
                en: 'Unable to save exam session to server.',
                zh: '无法将考场场次保存至服务器。',
              }),
          };
        }
        if (res.data.shift) {
          const saved = normalizeServerShift(res.data.shift);
          updateState((prev) => {
            const exists = prev.shifts.some((s) => s.id === shift.id || s.id === saved.id);
            return {
              ...prev,
              shifts: exists
                ? prev.shifts.map((s) => (s.id === shift.id || s.id === saved.id ? saved : s))
                : [saved, ...prev.shifts],
            };
          });
          void publishRealtimeSignal(`shift_${saved.id}`, 'EXAM_ROOM', saved.status);
          void publishRealtimeSignal(`exam_${saved.examId}`, 'EXAM_ROOM', saved.status);
          return { ok: true, shift: saved };
        }
      }
      void publishRealtimeSignal(`shift_${shift.id}`, 'EXAM_ROOM', shift.status);
      void publishRealtimeSignal(`exam_${shift.examId}`, 'EXAM_ROOM', shift.status);
      return { ok: true, shift };
    },
    [backendConnected, updateState],
  );

  const deleteShift = useCallback(
    async (shiftId: string): Promise<{ ok: boolean; error?: string }> => {
      mutationEpochRef.current += 1;
      const prevShifts = stateRef.current.shifts;
      const prevAttempts = stateRef.current.attempts;
      updateState((prev) => ({
        ...prev,
        shifts: prev.shifts.filter((s) => s.id !== shiftId),
        attempts: prev.attempts.filter((a) => a.shiftId !== shiftId),
      }));

      if (backendConnected) {
        const res = await apiRequestDetailed<{ ok: boolean; error?: string }>(
          '/api/exams.php?action=delete_shift',
          {
            method: 'POST',
            body: JSON.stringify({ id: shiftId }),
          },
        );
        if (!res.ok || !res.data?.ok) {
          updateState((prev) => ({
            ...prev,
            shifts: prevShifts,
            attempts: prevAttempts,
          }));
          return {
            ok: false,
            error:
              res.error ||
              res.data?.error ||
              tx({
                vi: 'Không thể xóa ca thi.',
                en: 'Unable to delete exam session.',
                zh: '无法删除考场场次。',
              }),
          };
        }
      }
      return { ok: true };
    },
    [backendConnected, updateState],
  );

  const createShiftForExam = useCallback(
    async (
      examId: string,
      customTitle?: string,
      initialStatus: 'DRAFT' | 'WAITING' | 'OPEN' = 'OPEN',
    ): Promise<{ shift: ExamShift | null; error?: string }> => {
      const parentExam = stateRef.current.exams.find((e) => e.id === examId);
      if (!parentExam) {
        return {
          shift: null,
          error: tx({
            vi: 'Không tìm thấy đề thi gốc.',
            en: 'Source exam not found.',
            zh: '未找到原试卷。',
          }),
        };
      }
      const existingCount = stateRef.current.shifts.filter((s) => s.examId === examId).length;
      const randomPin = String(Math.floor(100000 + Math.random() * 900000));
      const newShift: ExamShift = {
        id: `shift_${Date.now().toString(36)}`,
        examId: parentExam.id,
        ownerId: parentExam.ownerId,
        title:
          customTitle?.trim() ||
          `${parentExam.title} — ${tx({
            vi: `Ca ${existingCount + 1}`,
            en: `Session ${existingCount + 1}`,
            zh: `第 ${existingCount + 1} 场`,
          })}`,
        roomPin: randomPin,
        unlockPin: parentExam.unlockPin || '8888',
        status: initialStatus,
        rosterWhitelist: [],
        rosterEntries: [],
        requiresWhitelist: false,
        requiresRosterVerification: false,
        reportSentStatus: 'PENDING',
        createdAt: new Date().toISOString(),
      };
      const res = await upsertShift(newShift);
      if (!res.ok) {
        return { shift: null, error: res.error };
      }
      return { shift: res.shift ?? newShift };
    },
    [upsertShift],
  );

  const cloneExam = useCallback(
    async (
      examId: string,
      customTitle?: string,
    ): Promise<{ exam: Exam | null; error?: string }> => {
      const source = stateRef.current.exams.find((e) => e.id === examId);
      if (!source) {
        return {
          exam: null,
          error: tx({
            vi: 'Không tìm thấy ca thi nguồn.',
            en: 'Source exam session not found.',
            zh: '未找到原考场场次。',
          }),
        };
      }
      const randomPin = String(Math.floor(100000 + Math.random() * 900000));
      const cloned: Exam = {
        ...source,
        id: `exam_${Date.now().toString(36)}`,
        title:
          customTitle?.trim() ||
          `${source.title} ${tx({
            vi: '(Ca mới)',
            en: '(New Session)',
            zh: '（新场次）',
          })}`,
        roomPin: randomPin,
        rosterWhitelist: [],
        rosterEntries: [],
        requiresRosterVerification: false,
        status: 'DRAFT',
        reportSentStatus: 'PENDING',
        reportSentAt: undefined,
        createdAt: new Date().toISOString(),
      };
      const res = await upsertExam(cloned);
      if (!res.ok) {
        return {
          exam: null,
          error:
            res.error ||
            tx({
              vi: 'Không thể lưu ca thi mới lên máy chủ.',
              en: 'Unable to save new exam session to server.',
              zh: '无法将新场次保存至服务器。',
            }),
        };
      }
      return { exam: stateRef.current.exams.find((e) => e.id === cloned.id) ?? cloned };
    },
    [upsertExam],
  );

  const resendStudentScoreEmail = useCallback(
    (attemptId: string, editedEmail?: string) => {
      mutationEpochRef.current += 1;
      const nowIso = new Date().toISOString();
      updateState((prev) => {
        const att = prev.attempts.find((a) => a.id === attemptId);
        if (!att) return prev;
        const exam = prev.exams.find((e) => e.id === att.examId);
        const isDemoContext =
          instructorUser?.role !== 'OFFICIAL' ||
          exam?.ownerId === 'SYSTEM_DEMO' ||
          Boolean(exam?.id?.startsWith('exm_demo_'));
        const finalEmail = editedEmail ? editedEmail.trim().toLowerCase() : att.studentEmail;
        return {
          ...prev,
          attempts: prev.attempts.map((a) =>
            a.id === attemptId
              ? {
                  ...a,
                  studentEmail: finalEmail,
                  emailSentStatus: isDemoContext ? 'DEMO_SKIPPED' : 'SENT',
                  emailSentAt: nowIso,
                }
              : a,
          ),
          emailLogs: [
            {
              id: `mail_${Date.now().toString(36)}`,
              recipient: finalEmail,
              subject: tx({
                vi: `[VNEconomics Testing] Cập nhật & Gửi lại điểm: ${exam?.title ?? ''}`,
                en: `[VNEconomics Testing] Score updated & resent: ${exam?.title ?? ''}`,
                zh: `[VNEconomics Testing] 成绩更新与重发：${exam?.title ?? ''}`,
              }),
              kind: 'STUDENT_SCORE',
              status: isDemoContext ? 'DEMO_SKIPPED' : 'SENT',
              summary: isDemoContext
                ? tx({
                    vi: `Chế độ Demo: không gửi email thực tế (${att.studentCode}).`,
                    en: `Demo Mode: actual email was not sent (${att.studentCode}).`,
                    zh: `演示模式：未发送实际邮件（${att.studentCode}）。`,
                  })
                : tx({
                    vi: `Điểm quy đổi ${att.scale10Score.toFixed(2)}/10 (${att.totalScore}/${att.maxTotalScore}đ) | Gửi lại bởi Giảng viên.`,
                    en: `Converted score ${att.scale10Score.toFixed(2)}/10 (${att.totalScore}/${att.maxTotalScore} pts) | Resent by Instructor.`,
                    zh: `折算成绩 ${att.scale10Score.toFixed(2)}/10（${att.totalScore}/${att.maxTotalScore} 分）| 教师重发。`,
                  }),
              sentAt: nowIso,
            },
            ...prev.emailLogs,
          ],
        };
      });

      if (backendConnected) {
        void apiRequest('/api/proctor.php?action=resend_email', {
          method: 'POST',
          body: JSON.stringify({ attemptId, editedEmail }),
        });
      }
    },
    [backendConnected, updateState],
  );

  const checkDemoMailerQuota = useCallback(async () => {
    const isDemo = instructorUser?.role !== 'OFFICIAL';
    if (!isDemo) {
      return { isDemo: false, allowed: true };
    }
    const localQuota = readLocalDemoMailerQuota();
    if (localQuota) {
      return {
        isDemo: true,
        allowed: false,
        alreadyTestedRecipient: localQuota.recipient,
        message: tx({
          vi: `Trình duyệt này đã gửi Email thử nghiệm hôm nay (${localQuota.recipient}). Chế độ Demo giới hạn tối đa 1 lần/ngày/trình duyệt để tránh spam.`,
          en: `This browser already sent a test email today (${localQuota.recipient}). Demo Mode is limited to 1 test per browser per day.`,
          zh: `此浏览器今日已发送过测试邮件（${localQuota.recipient}）。演示模式限制每个浏览器每日最多测试 1 次。`,
        }),
      };
    }
    if (backendConnected) {
      const browserId = getOrCreateBrowserId();
      const res = await apiRequestDetailed<{
        ok: boolean;
        allowed?: boolean;
        alreadyTestedRecipient?: string;
        message?: string;
      }>(`/api/mailer.php?action=test_quota&browserId=${encodeURIComponent(browserId)}`, {
        method: 'GET',
      });
      if (res.ok && res.data && res.data.allowed === false) {
        if (res.data.alreadyTestedRecipient) {
          saveLocalDemoMailerQuota(res.data.alreadyTestedRecipient);
        }
        return {
          isDemo: true,
          allowed: false,
          alreadyTestedRecipient: res.data.alreadyTestedRecipient,
          message: res.data.message && (await localizeServerMessage(res.data.message)),
        };
      }
    }
    return { isDemo: true, allowed: true };
  }, [backendConnected, instructorUser?.role]);

  const sendTestMailer = useCallback(
    async (recipient: string) => {
      const clean = recipient.trim();
      const isDemo = instructorUser?.role !== 'OFFICIAL';
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(clean)) {
        return {
          ok: false,
          error: tx({
            vi: 'Địa chỉ Email không hợp lệ.',
            en: 'Invalid email address.',
            zh: '邮箱地址无效。',
          }),
        };
      }

      if (isDemo) {
        const localQuota = readLocalDemoMailerQuota();
        if (localQuota) {
          return {
            ok: false,
            quotaExceeded: true,
            alreadyTestedRecipient: localQuota.recipient,
            error: tx({
              vi: `Trình duyệt này đã gửi Email thử nghiệm hôm nay (${localQuota.recipient}). Vui lòng thử lại vào ngày mai.`,
              en: `This browser already sent a test email today (${localQuota.recipient}). Please try again tomorrow.`,
              zh: `此浏览器今日已发送过测试邮件（${localQuota.recipient}）。请明天再试。`,
            }),
          };
        }
      }

      if (backendConnected) {
        const browserId = getOrCreateBrowserId();
        const res = await apiRequestDetailed<{
          ok: boolean;
          quotaExceeded?: boolean;
          alreadyTestedRecipient?: string;
          error?: string;
        }>('/api/mailer.php?action=test', {
          method: 'POST',
          body: JSON.stringify({ to: clean, browserId }),
        });

        if (!res.ok || !res.data?.ok) {
          if (res.status === 429 || res.data?.quotaExceeded) {
            if (res.data?.alreadyTestedRecipient) {
              saveLocalDemoMailerQuota(res.data.alreadyTestedRecipient);
            }
            return {
              ok: false,
              quotaExceeded: true,
              alreadyTestedRecipient: res.data?.alreadyTestedRecipient,
              error:
                res.data?.error ||
                res.error ||
                tx({
                  vi: 'Trình duyệt này đã hết lượt gửi Email thử nghiệm hôm nay.',
                  en: 'This browser has reached its daily test email limit.',
                  zh: '此浏览器今日测试邮件次数已用尽。',
                }),
            };
          }
          return {
            ok: false,
            error:
              res.data?.error ||
              res.error ||
              tx({
                vi: 'Không thể gửi Email thử nghiệm qua SMTP.',
                en: 'Unable to send test email via SMTP.',
                zh: '无法通过 SMTP 发送测试邮件。',
              }),
          };
        }
      }

      if (isDemo) {
        saveLocalDemoMailerQuota(clean);
      }

      const entry: EmailLogEntry = {
        id: `mail_test_${Date.now().toString(36)}`,
        recipient: clean,
        subject: tx({
          vi: '[VNEconomics Testing] Email Kiểm thử Hệ thống Pre-Flight',
          en: '[VNEconomics Testing] Pre-Flight System Test Email',
          zh: '[VNEconomics Testing] 系统预检测试邮件',
        }),
        kind: 'TEST_MAIL',
        status: 'SENT',
        summary: isDemo
          ? tx({
              vi: `[Demo Test] Đã gửi thư kiểm thử tới ${clean}`,
              en: `[Demo Test] Test email sent to ${clean}`,
              zh: `[演示测试] 已发送测试邮件至 ${clean}`,
            })
          : tx({
              vi: 'Xác nhận SMTP / Mailer sẵn sàng trước giờ mở ca thi.',
              en: 'Confirmed SMTP / Mailer is ready before exam session opening.',
              zh: '已确认 SMTP / 邮件服务在开考前就绪。',
            }),
        sentAt: new Date().toISOString(),
      };
      updateState((prev) => ({
        ...prev,
        emailLogs: [entry, ...prev.emailLogs],
      }));

      return { ok: true, entry };
    },
    [backendConnected, instructorUser?.role, updateState],
  );

  const resetDemoData = useCallback(() => {
    clearDemoStatusOverrides();
    const fresh: ExamPlatformState = {
      courses: SEED_COURSES,
      questions: SEED_QUESTIONS,
      exams: SEED_EXAMS,
      shifts: buildInitialShiftsFromExams(SEED_EXAMS),
      attempts: SEED_ATTEMPTS,
      emailLogs: SEED_EMAIL_LOGS,
    };
    persistState(fresh);
    setState(fresh);

    if (backendConnected) {
      void (async () => {
        const res = await apiRequestDetailed<{
          ok: boolean;
          courses?: Course[];
          questions?: Question[];
          exams?: Exam[];
        }>('/api/exams.php?action=reset_demo', {
          method: 'POST',
          body: JSON.stringify({}),
        });
        if (res.ok && res.data?.ok) {
          const liveRes = await apiRequestDetailed<{
            ok: boolean;
            attempts?: Array<Record<string, unknown>>;
          }>('/api/proctor.php?action=live', { method: 'GET' });
          const nextAttempts =
            liveRes.ok && liveRes.data?.ok && Array.isArray(liveRes.data.attempts)
              ? liveRes.data.attempts.map(normalizeServerAttempt)
              : undefined;
          updateState((prev) => ({
            ...prev,
            courses: res.data?.courses ?? prev.courses,
            questions: res.data?.questions ?? prev.questions,
            exams: Array.isArray(res.data?.exams)
              ? res.data.exams.map(normalizeServerExam)
              : prev.exams,
            attempts: nextAttempts ?? prev.attempts,
          }));
        }
      })();
    }
  }, [backendConnected, persistState, updateState]);

  const contextValue = useMemo<ExamContextValue>(
    () => ({
      ...state,
      backendConnected,
      lobbyPeers,
      updateAttemptAvatar,
      serverClockOffsetMs,
      syncStatus,
      isAdminAuthenticated,
      instructorUser,
      googleClientId,
      adminLogin,
      instructorLogin,
      instructorRegister,
      instructorGoogleLogin,
      adminLogout,
      startOrResumeAttempt,
      beginAttemptTake,
      saveAnswer,
      toggleFlagQuestion,
      updateCurrentIndex,
      recordViolation,
      submitUnlockRequestNote,
      verifyRescuePin,
      submitAttempt,
      correctStudentEmail,
      proctorDecision,
      resetAttemptDevice,
      addBonusTimeToAttempt,
      closeExamAndSweep,
      overrideEssayScore,
      enrichRubricAndRegradeExam,
      regradeExamAttempts,
      addCourse,
      updateCourse,
      deleteCourse,
      upsertQuestion,
      deleteQuestion,
      importQuestionsBulk,
      upsertExam,
      deleteExam,
      cloneExam,
      upsertShift,
      deleteShift,
      createShiftForExam,
      resendStudentScoreEmail,
      checkDemoMailerQuota,
      sendTestMailer,
      resetDemoData,
    }),
    [
      state,
      backendConnected,
      lobbyPeers,
      updateAttemptAvatar,
      serverClockOffsetMs,
      syncStatus,
      isAdminAuthenticated,
      instructorUser,
      googleClientId,
      adminLogin,
      instructorLogin,
      instructorRegister,
      instructorGoogleLogin,
      adminLogout,
      startOrResumeAttempt,
      beginAttemptTake,
      saveAnswer,
      toggleFlagQuestion,
      updateCurrentIndex,
      recordViolation,
      submitUnlockRequestNote,
      verifyRescuePin,
      submitAttempt,
      correctStudentEmail,
      proctorDecision,
      resetAttemptDevice,
      addBonusTimeToAttempt,
      closeExamAndSweep,
      overrideEssayScore,
      enrichRubricAndRegradeExam,
      regradeExamAttempts,
      addCourse,
      updateCourse,
      deleteCourse,
      upsertQuestion,
      deleteQuestion,
      importQuestionsBulk,
      upsertExam,
      deleteExam,
      cloneExam,
      upsertShift,
      deleteShift,
      createShiftForExam,
      resendStudentScoreEmail,
      checkDemoMailerQuota,
      sendTestMailer,
      resetDemoData,
    ],
  );

  return (
    <ExamContext.Provider value={contextValue}>
      {children}
    </ExamContext.Provider>
  );
};

export function useExamPlatform(): ExamContextValue {
  const ctx = useContext(ExamContext);
  if (!ctx) {
    throw new Error('useExamPlatform must be used within ExamProvider');
  }
  return ctx;
}

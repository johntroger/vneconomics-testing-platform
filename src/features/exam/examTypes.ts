import type {
  Course,
  EmailLogEntry,
  Exam,
  ExamAttempt,
  ExamShift,
  InstructorUser,
  KeystrokeTelemetry,
  LobbyPeerEntry,
  Question,
  ViolationEvent,
} from '../../types/exam';

export interface RoomMatchOption {
  examId: string;
  examTitle: string;
  status: string;
  durationMinutes: number;
  courseId: string;
  courseCode: string;
  courseName: string;
}

export interface StartAttemptInput {
  pin: string;
  examId?: string;
  studentCode: string;
  studentName: string;
  lastName?: string;
  firstName?: string;
  gender?: string;
  dob?: string;
  className: string;
  studentEmail: string;
  deviceLabel?: string;
  locationLat?: number | null;
  locationLng?: number | null;
  locationAccuracy?: number | null;
  retake?: boolean;
}

export interface StartAttemptResult {
  ok: boolean;
  error?: string;
  attemptId?: string;
  examId?: string;
  resumed?: boolean;
  alreadySubmitted?: boolean;
  canRetake?: boolean;
  attemptsUsed?: number;
  maxAttempts?: number;
  needsExamChoice?: boolean;
  matches?: RoomMatchOption[];
}

export interface ExamPlatformState {
  courses: Course[];
  questions: Question[];
  exams: Exam[];
  shifts: ExamShift[];
  attempts: ExamAttempt[];
  emailLogs: EmailLogEntry[];
}

export interface AuthActionResult {
  ok: boolean;
  error?: string;
}

export interface ExamContextValue extends ExamPlatformState {
  backendConnected: boolean;
  lobbyPeers: LobbyPeerEntry[];
  updateAttemptAvatar: (attemptId: string, avatarId: string) => Promise<void>;
  serverClockOffsetMs: number;
  syncStatus: 'SAVED' | 'SAVING' | 'OFFLINE';
  isAdminAuthenticated: boolean;
  instructorUser: InstructorUser | null;
  googleClientId: string;
  adminLogin: (passcode: string, captchaToken?: string, captchaAnswer?: string) => Promise<boolean>;
  instructorLogin: (
    email: string,
    password: string,
    captchaToken?: string,
    captchaAnswer?: string,
  ) => Promise<AuthActionResult>;
  instructorRegister: (
    fullName: string,
    email: string,
    password: string,
    captchaToken?: string,
    captchaAnswer?: string,
  ) => Promise<AuthActionResult>;
  instructorGoogleLogin: (credential: string) => Promise<AuthActionResult>;
  adminLogout: () => void;
  startOrResumeAttempt: (input: StartAttemptInput) => Promise<StartAttemptResult>;
  beginAttemptTake: (
    attemptId: string,
  ) => Promise<{ ok: boolean; startedAt?: string; error?: string }>;
  saveAnswer: (
    attemptId: string,
    questionId: string,
    payload: string | string[] | Record<string, boolean>,
    telemetry?: KeystrokeTelemetry,
    nextQuestionIndex?: number,
  ) => void;
  toggleFlagQuestion: (attemptId: string, questionId: string) => void;
  updateCurrentIndex: (attemptId: string, idx: number) => void;
  recordViolation: (
    attemptId: string,
    event: Omit<ViolationEvent, 'id' | 'occurredAt'>,
  ) => { locked: boolean };
  submitUnlockRequestNote: (attemptId: string, note: string) => void;
  verifyRescuePin: (attemptId: string, pin: string) => boolean;
  submitAttempt: (
    attemptId: string,
    forcedByRejectOrSweep?: boolean,
  ) => Promise<ExamAttempt | null>;
  correctStudentEmail: (attemptId: string, newEmail: string) => boolean;
  proctorDecision: (
    attemptId: string,
    decision: 'ACCEPT_KEEP' | 'ACCEPT_COMPENSATE' | 'REJECT',
    extraSeconds?: number,
  ) => void;
  resetAttemptDevice: (attemptId: string) => void;
  addBonusTimeToAttempt: (attemptId: string, extraSeconds: number) => void;
  closeExamAndSweep: (examId: string, shiftId?: string) => { sweptCount: number };
  overrideEssayScore: (
    attemptId: string,
    questionId: string,
    newScore: number,
    note?: string,
  ) => void;
  enrichRubricAndRegradeExam: (
    examId: string,
    questionId: string,
    slotId: string,
    newPhrase: string,
  ) => { updatedCount: number };
  regradeExamAttempts: (
    examId: string,
    shiftId?: string,
  ) => Promise<{ regradedCount: number }>;
  addCourse: (course: Omit<Course, 'id'>) => Course;
  updateCourse: (course: Course) => Promise<{ ok: boolean; error?: string }>;
  deleteCourse: (courseId: string) => Promise<{ ok: boolean; error?: string }>;
  upsertQuestion: (question: Question) => Promise<void>;
  deleteQuestion: (questionId: string) => void;
  importQuestionsBulk: (
    questions: Question[],
    options?: {
      mode?: 'UPSERT' | 'APPEND' | 'REPLACE_COURSE';
      courseId?: string;
      syncExamId?: string;
    },
  ) => { addedCount: number; updatedCount: number; syncedChapters: number };
  upsertExam: (exam: Exam) => Promise<{ ok: boolean; error?: string }>;
  deleteExam: (examId: string) => Promise<{ ok: boolean; error?: string }>;
  cloneExam: (examId: string, customTitle?: string) => Promise<{ exam: Exam | null; error?: string }>;
  upsertShift: (shift: ExamShift) => Promise<{ ok: boolean; shift?: ExamShift; error?: string }>;
  deleteShift: (shiftId: string) => Promise<{ ok: boolean; error?: string }>;
  createShiftForExam: (
    examId: string,
    customTitle?: string,
    initialStatus?: 'DRAFT' | 'WAITING' | 'OPEN',
  ) => Promise<{ shift: ExamShift | null; error?: string }>;
  resendStudentScoreEmail: (attemptId: string, editedEmail?: string) => void;
  checkDemoMailerQuota: () => Promise<{
    isDemo: boolean;
    allowed: boolean;
    alreadyTestedRecipient?: string;
    message?: string;
  }>;
  sendTestMailer: (recipient: string) => Promise<{
    ok: boolean;
    entry?: EmailLogEntry;
    error?: string;
    quotaExceeded?: boolean;
    alreadyTestedRecipient?: string;
  }>;
  resetDemoData: () => void;
}

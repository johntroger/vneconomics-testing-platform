import type {
  AttemptAnswer,
  EmailLogEntry,
  Exam,
  ExamAttempt,
  ExamShift,
  ViolationEvent,
} from '../../types/exam';
import { resolveAttemptAvatarId } from '../../utils/examWaitingRoom.ts';
import type { ExamPlatformState } from './examTypes';

export function upsertById<T extends { id: string }>(existing: T[], incoming: T[]): T[] {
  const map = new Map<string, T>();
  for (const item of existing) map.set(item.id, item);
  for (const item of incoming) map.set(item.id, item);
  return Array.from(map.values());
}

export function buildInitialShiftsFromExams(exams: Exam[]): ExamShift[] {
  return exams.map((ex) => ({
    id: `shift_${ex.id}`,
    examId: ex.id,
    ownerId: ex.ownerId,
    title: ex.title,
    roomPin: ex.roomPin,
    unlockPin: ex.unlockPin,
    status: ex.status,
    rosterWhitelist: ex.rosterWhitelist ?? [],
    rosterEntries: ex.rosterEntries ?? [],
    requiresWhitelist: ex.requiresWhitelist,
    requiresRosterVerification: ex.requiresRosterVerification,
    reportSentStatus: ex.reportSentStatus,
    reportSentAt: ex.reportSentAt,
    createdAt: ex.createdAt,
  }));
}

export function normalizeServerShift(raw: ExamShift): ExamShift {
  return {
    ...raw,
    unlockPin: raw.unlockPin ?? '',
    rosterWhitelist: Array.isArray(raw.rosterWhitelist) ? raw.rosterWhitelist : [],
    rosterEntries: Array.isArray(raw.rosterEntries) ? raw.rosterEntries : [],
    requiresRosterVerification: Boolean(
      raw.requiresRosterVerification ||
        (Array.isArray(raw.rosterEntries) && raw.rosterEntries.length > 0),
    ),
  };
}

export function normalizeServerExam(raw: Exam): Exam {
  return {
    ...raw,
    unlockPin: raw.unlockPin ?? '',
    rosterWhitelist: Array.isArray(raw.rosterWhitelist) ? raw.rosterWhitelist : [],
    rosterEntries: Array.isArray(raw.rosterEntries) ? raw.rosterEntries : [],
    requiresRosterVerification: Boolean(
      raw.requiresRosterVerification ||
        (Array.isArray(raw.rosterEntries) && raw.rosterEntries.length > 0),
    ),
    chapterMatrix: Array.isArray(raw.chapterMatrix) ? raw.chapterMatrix : [],
    pinnedQuestionIds: Array.isArray(raw.pinnedQuestionIds) ? raw.pinnedQuestionIds : [],
  };
}

export function normalizeServerEmailLog(raw: Record<string, unknown>): EmailLogEntry {
  const rawStatus = String(raw.status ?? 'SENT');
  const status: EmailLogEntry['status'] =
    rawStatus === 'FAILED'
      ? 'FAILED'
      : rawStatus === 'DEMO_SKIPPED'
        ? 'DEMO_SKIPPED'
        : 'SENT';
  return {
    id: String(raw.id ?? `mail_${Date.now().toString(36)}`),
    recipient: String(raw.recipient ?? ''),
    subject: String(raw.subject ?? ''),
    kind: (raw.kind as EmailLogEntry['kind']) ?? 'STUDENT_SCORE',
    status,
    summary: String(raw.summary ?? ''),
    csvAttachmentName:
      typeof raw.csvAttachmentName === 'string' && raw.csvAttachmentName
        ? raw.csvAttachmentName
        : undefined,
    sentAt: String(raw.sentAt || raw.created_at || new Date().toISOString()),
  };
}

export function normalizeServerAttempt(raw: Record<string, unknown>): ExamAttempt {
  const rawAnswers = raw.answers;
  const answersMap: Record<string, AttemptAnswer> =
    rawAnswers && typeof rawAnswers === 'object' && !Array.isArray(rawAnswers)
      ? (rawAnswers as Record<string, AttemptAnswer>)
      : {};
  const loginDevices = Array.isArray(raw.loginDevices)
    ? (raw.loginDevices as ExamAttempt['loginDevices'])
    : undefined;
  const studentCode = String(raw.studentCode ?? '');
  return {
    ...(raw as unknown as ExamAttempt),
    studentCode,
    avatarId: resolveAttemptAvatarId({
      studentCode,
      avatarId: typeof raw.avatarId === 'string' ? raw.avatarId : undefined,
      loginDevices,
    }),
    deviceToken: typeof raw.deviceToken === 'string' ? raw.deviceToken : '',
    deviceLabel: typeof raw.deviceLabel === 'string' ? raw.deviceLabel : undefined,
    locationLat: typeof raw.locationLat === 'number' ? raw.locationLat : null,
    locationLng: typeof raw.locationLng === 'number' ? raw.locationLng : null,
    locationAccuracy: typeof raw.locationAccuracy === 'number' ? raw.locationAccuracy : null,
    loginDevices,
    assignedQuestions: Array.isArray(raw.assignedQuestions)
      ? (raw.assignedQuestions as ExamAttempt['assignedQuestions'])
      : [],
    answers: answersMap,
    flaggedQuestionIds: Array.isArray(raw.flaggedQuestionIds)
      ? (raw.flaggedQuestionIds as string[])
      : [],
    violations: Array.isArray(raw.violations)
      ? (raw.violations as ViolationEvent[])
      : [],
    lockedAt: typeof raw.lockedAt === 'string' && raw.lockedAt ? raw.lockedAt : undefined,
    unlockRequestNote:
      typeof raw.unlockRequestNote === 'string' && raw.unlockRequestNote
        ? raw.unlockRequestNote
        : undefined,
    aiFlagReason:
      typeof raw.aiFlagReason === 'string' && raw.aiFlagReason
        ? raw.aiFlagReason
        : undefined,
    emailSentAt:
      typeof raw.emailSentAt === 'string' && raw.emailSentAt
        ? raw.emailSentAt
        : undefined,
    submittedAt:
      typeof raw.submittedAt === 'string' && raw.submittedAt
        ? raw.submittedAt
        : undefined,
    emailEditCount: Number(raw.emailEditCount ?? 0),
  };
}

/**
 * Bound persisted attempts so localStorage never exceeds quota while always
 * retaining the current device's active/locked attempts.
 */
export function compactExamStateForStorage(
  src: ExamPlatformState,
  myDeviceToken: string,
  maxAttempts: number,
): ExamPlatformState {
  if (src.attempts.length <= maxAttempts) return src;
  const ownActive = src.attempts.filter(
    (a) =>
      a.deviceToken === myDeviceToken &&
      (a.status === 'IN_PROGRESS' || a.status === 'LOCKED' || a.status === 'PAUSED'),
  );
  const ownIds = new Set(ownActive.map((a) => a.id));
  const others = src.attempts
    .filter((a) => !ownIds.has(a.id))
    .sort((a, b) => Date.parse(b.startedAt || '0') - Date.parse(a.startedAt || '0'))
    .slice(0, Math.max(0, maxAttempts - ownActive.length));
  return { ...src, attempts: [...ownActive, ...others] };
}

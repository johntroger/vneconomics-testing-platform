import {
  SEED_ATTEMPTS,
  SEED_COURSES,
  SEED_EMAIL_LOGS,
  SEED_EXAMS,
  SEED_QUESTIONS,
} from '../../data/seedEconomicsData';
import { STORAGE_KEY } from '../../services/apiClient';
import type { Exam, InstructorUser } from '../../types/exam';
import { buildInitialShiftsFromExams } from './examNormalizers';
import type { ExamPlatformState } from './examTypes';

export const INSTRUCTOR_USER_KEY = 'vne_instructor_user_v1';
export const DEMO_STATUS_OVERRIDES_KEY = 'vne_demo_status_overrides_v1';

export function loadInitialExamState(): ExamPlatformState {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (raw) {
      const parsed = JSON.parse(raw) as ExamPlatformState;
      if (
        Array.isArray(parsed.courses) &&
        Array.isArray(parsed.questions) &&
        Array.isArray(parsed.exams) &&
        Array.isArray(parsed.attempts)
      ) {
        return {
          courses: parsed.courses,
          questions: parsed.questions,
          exams: parsed.exams,
          shifts: Array.isArray(parsed.shifts)
            ? parsed.shifts
            : buildInitialShiftsFromExams(parsed.exams),
          attempts: parsed.attempts,
          emailLogs: Array.isArray(parsed.emailLogs) ? parsed.emailLogs : SEED_EMAIL_LOGS,
        };
      }
    }
  } catch {
    // Fallback cleanly to seed data
  }
  return {
    courses: SEED_COURSES,
    questions: SEED_QUESTIONS,
    exams: SEED_EXAMS,
    shifts: buildInitialShiftsFromExams(SEED_EXAMS),
    attempts: SEED_ATTEMPTS,
    emailLogs: SEED_EMAIL_LOGS,
  };
}

export function readDemoStatusOverrides(): Record<string, Exam['status']> {
  try {
    const raw = localStorage.getItem(DEMO_STATUS_OVERRIDES_KEY);
    if (!raw) return {};
    const parsed = JSON.parse(raw) as Record<string, Exam['status']>;
    return parsed && typeof parsed === 'object' ? parsed : {};
  } catch {
    return {};
  }
}

export function writeDemoStatusOverrides(ids: string[], status: Exam['status']): void {
  try {
    const current = readDemoStatusOverrides();
    for (const id of ids) {
      if (id) current[id] = status;
    }
    localStorage.setItem(DEMO_STATUS_OVERRIDES_KEY, JSON.stringify(current));
  } catch {
    // Ignore storage quota errors
  }
}

export function clearDemoStatusOverrides(): void {
  try {
    localStorage.removeItem(DEMO_STATUS_OVERRIDES_KEY);
  } catch {
    // Ignore
  }
}

export function loadStoredInstructorUser(): InstructorUser | null {
  if (typeof window === 'undefined') return null;
  let raw: string | null = null;
  try {
    raw = localStorage.getItem(INSTRUCTOR_USER_KEY);
  } catch {
    raw = null;
  }
  if (!raw) {
    try {
      const legacy = sessionStorage.getItem(INSTRUCTOR_USER_KEY);
      if (legacy) {
        raw = legacy;
        try {
          localStorage.setItem(INSTRUCTOR_USER_KEY, legacy);
          sessionStorage.removeItem(INSTRUCTOR_USER_KEY);
        } catch {
          // ignore
        }
      }
    } catch {
      // ignore
    }
  }
  if (!raw) return null;
  try {
    const parsed = JSON.parse(raw) as InstructorUser;
    if (parsed && typeof parsed.role === 'string') return parsed;
  } catch {
    // ignore
  }
  return null;
}

export function saveStoredInstructorUser(user: InstructorUser): void {
  if (typeof window === 'undefined') return;
  try {
    localStorage.setItem(INSTRUCTOR_USER_KEY, JSON.stringify(user));
  } catch {
    // ignore
  }
  try {
    sessionStorage.removeItem(INSTRUCTOR_USER_KEY);
  } catch {
    // ignore
  }
}

export function clearStoredInstructorUser(): void {
  if (typeof window === 'undefined') return;
  try {
    localStorage.removeItem(INSTRUCTOR_USER_KEY);
  } catch {
    // ignore
  }
  try {
    sessionStorage.removeItem(INSTRUCTOR_USER_KEY);
  } catch {
    // ignore
  }
}

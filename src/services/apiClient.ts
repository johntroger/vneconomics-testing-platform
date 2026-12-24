import type {
  Course,
  EmailLogEntry,
  Exam,
  ExamAttempt,
  Question,
} from '../types/exam';
import { getLanguage, tx } from '../i18n/i18nService.ts';

export interface PlatformSnapshot {
  courses: Course[];
  questions: Question[];
  exams: Exam[];
  attempts: ExamAttempt[];
  emailLogs: EmailLogEntry[];
}

export const STORAGE_KEY = 'vne_testing_platform_v1';
export const ADMIN_TOKEN_KEY = 'vne_admin_bearer_token';
export const DEVICE_TOKEN_KEY = 'vne_student_device_token';
export const BROWSER_ID_KEY = 'vne_browser_id';
export const DEMO_MAILER_QUOTA_KEY = 'vne_demo_mailer_quota_v1';
export const SYNC_CHANNEL_NAME = 'vne_exam_sync_channel';

/**
 * Persistent instructor bearer token storage helpers (localStorage with
 * one-time transparent migration from legacy sessionStorage).
 */
export function getStoredAdminToken(): string | null {
  if (typeof window === 'undefined') return null;
  try {
    const persisted = localStorage.getItem(ADMIN_TOKEN_KEY);
    if (persisted) return persisted;
  } catch {
    // ignore storage access errors
  }
  try {
    const legacy = sessionStorage.getItem(ADMIN_TOKEN_KEY);
    if (legacy) {
      try {
        localStorage.setItem(ADMIN_TOKEN_KEY, legacy);
        sessionStorage.removeItem(ADMIN_TOKEN_KEY);
      } catch {
        // ignore migration errors
      }
      return legacy;
    }
  } catch {
    // ignore
  }
  return null;
}

export function setStoredAdminToken(token: string): void {
  if (typeof window === 'undefined') return;
  try {
    localStorage.setItem(ADMIN_TOKEN_KEY, token);
  } catch {
    // ignore
  }
  try {
    sessionStorage.removeItem(ADMIN_TOKEN_KEY);
  } catch {
    // ignore
  }
}

export function clearStoredAdminToken(): void {
  if (typeof window === 'undefined') return;
  try {
    localStorage.removeItem(ADMIN_TOKEN_KEY);
  } catch {
    // ignore
  }
  try {
    sessionStorage.removeItem(ADMIN_TOKEN_KEY);
  } catch {
    // ignore
  }
}

const ATTEMPT_TOKEN_PREFIX = 'vne_att_tok_';

export function getStoredAttemptToken(attemptId: string): string | null {
  if (typeof window === 'undefined' || !attemptId) return null;
  try {
    return localStorage.getItem(`${ATTEMPT_TOKEN_PREFIX}${attemptId}`);
  } catch {
    return null;
  }
}

export function setStoredAttemptToken(attemptId: string, token: string): void {
  if (typeof window === 'undefined' || !attemptId || !token) return;
  try {
    localStorage.setItem(`${ATTEMPT_TOKEN_PREFIX}${attemptId}`, token);
  } catch {
    // ignore
  }
}

export function buildAttemptAuthHeaders(attemptId: string): Record<string, string> {
  const token = getStoredAttemptToken(attemptId);
  return token ? { 'X-Attempt-Token': token } : {};
}

const DEFAULT_REMOTE_API_ORIGIN = 'https://staging-store.vneconomics.com';

/**
 * Resolve API URLs so the Firebase Hosting backup mirror (*.web.app / *.firebaseapp.com)
 * seamlessly routes /api/* calls to the authoritative Plesk PHP/MySQL backend.
 */
export function resolveApiUrl(path: string): string {
  if (/^https?:\/\//i.test(path)) {
    return path;
  }
  const viteEnv = (import.meta as unknown as { env?: Record<string, string | undefined> }).env;
  const envBase = viteEnv?.VITE_API_BASE_URL?.trim();
  if (envBase) {
    return `${envBase.replace(/\/+$/, '')}${path.startsWith('/') ? path : `/${path}`}`;
  }
  if (typeof window !== 'undefined') {
    const host = window.location.hostname.toLowerCase();
    if (host.endsWith('.web.app') || host.endsWith('.firebaseapp.com')) {
      return `${DEFAULT_REMOTE_API_ORIGIN}${path.startsWith('/') ? path : `/${path}`}`;
    }
  }
  return path;
}

let memoryDeviceToken = '';
let memoryBrowserId = '';

export function getOrCreateDeviceToken(): string {
  try {
    let token = localStorage.getItem(DEVICE_TOKEN_KEY);
    if (!token) {
      token =
        memoryDeviceToken ||
        `dev_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 10)}`;
      memoryDeviceToken = token;
      localStorage.setItem(DEVICE_TOKEN_KEY, token);
    }
    memoryDeviceToken = token;
    return token;
  } catch {
    if (!memoryDeviceToken) {
      memoryDeviceToken = `dev_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 10)}`;
    }
    return memoryDeviceToken;
  }
}

export function getOrCreateBrowserId(): string {
  let id = memoryBrowserId;
  try {
    const cookieMatch = document.cookie.match(/(?:^|;\s*)vne_browser_id=([^;]+)/);
    const fromCookie = cookieMatch?.[1] ? decodeURIComponent(cookieMatch[1]) : '';
    const fromStorage = localStorage.getItem(BROWSER_ID_KEY) || '';
    id =
      (fromStorage && /^[a-zA-Z0-9_-]{8,80}$/.test(fromStorage) && fromStorage) ||
      (fromCookie && /^[a-zA-Z0-9_-]{8,80}$/.test(fromCookie) && fromCookie) ||
      memoryBrowserId ||
      '';
  } catch {
    // Fallback to memoryBrowserId when storage/cookie is restricted
  }
  if (!id) {
    id = `brw_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 10)}`;
  }
  memoryBrowserId = id;
  try {
    localStorage.setItem(BROWSER_ID_KEY, id);
  } catch {
    // Ignore storage restriction
  }
  try {
    document.cookie = `vne_browser_id=${encodeURIComponent(id)}; max-age=31536000; path=/; SameSite=Lax`;
  } catch {
    // Ignore cookie restriction
  }
  return id;
}

export function getTodayVnDateKey(): string {
  try {
    return new Intl.DateTimeFormat('en-CA', {
      timeZone: 'Asia/Ho_Chi_Minh',
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
    }).format(new Date());
  } catch {
    return new Date().toISOString().slice(0, 10);
  }
}

export interface LocalDemoMailerQuota {
  date: string;
  recipient: string;
  sentAt: string;
}

export function readLocalDemoMailerQuota(): LocalDemoMailerQuota | null {
  try {
    const raw = localStorage.getItem(DEMO_MAILER_QUOTA_KEY);
    if (!raw) return null;
    const parsed = JSON.parse(raw) as LocalDemoMailerQuota;
    if (!parsed || parsed.date !== getTodayVnDateKey()) return null;
    return parsed;
  } catch {
    return null;
  }
}

export function saveLocalDemoMailerQuota(recipient: string): void {
  try {
    const payload: LocalDemoMailerQuota = {
      date: getTodayVnDateKey(),
      recipient: recipient.trim(),
      sentAt: new Date().toISOString(),
    };
    localStorage.setItem(DEMO_MAILER_QUOTA_KEY, JSON.stringify(payload));
  } catch {
    // Ignore storage errors
  }
}

let _phpPingCache: { ok: boolean; expiresAt: number } | null = null;
let _phpPingInFlight: Promise<boolean> | null = null;

export async function pingPhpApi(forceRefresh = false): Promise<boolean> {
  const now = Date.now();
  if (!forceRefresh && _phpPingCache && now < _phpPingCache.expiresAt) {
    return _phpPingCache.ok;
  }
  if (_phpPingInFlight) {
    return _phpPingInFlight;
  }

  _phpPingInFlight = (async () => {
    let ok = false;
    try {
      const controller = new AbortController();
      const timer = window.setTimeout(() => controller.abort(), 3500);
      const res = await fetch(resolveApiUrl('/api/exams.php?action=health'), {
        method: 'GET',
        signal: controller.signal,
      });
      window.clearTimeout(timer);
      if (res.ok) {
        const ct = res.headers.get('content-type') ?? '';
        ok = ct.includes('application/json');
      }
    } catch {
      ok = false;
    } finally {
      _phpPingCache = {
        ok,
        expiresAt: Date.now() + (ok ? 60_000 : 12_000),
      };
      _phpPingInFlight = null;
    }
    return ok;
  })();

  return _phpPingInFlight;
}

export interface ApiDetailedResponse<T> {
  reachedJson: boolean;
  ok: boolean;
  status: number;
  data: T | null;
  error?: string;
}

/** Máy chủ PHP trả lỗi bằng tiếng Việt: đổi sang ngôn ngữ người dùng đang chọn. */
export async function localizeServerMessage(message: string): Promise<string> {
  const lang = getLanguage();
  if (lang === 'vi') return message;
  const { translateServerMessage } = await import('../i18n/serverMessages.ts');
  return translateServerMessage(message, lang);
}

export async function apiRequestDetailed<T>(
  path: string,
  options: RequestInit = {},
  timeoutMs = 25000,
): Promise<ApiDetailedResponse<T>> {
  const controller = new AbortController();
  const callerSignal = options.signal;
  const onCallerAbort = () => controller.abort();
  if (callerSignal) {
    if (callerSignal.aborted) {
      controller.abort();
    } else {
      callerSignal.addEventListener('abort', onCallerAbort, { once: true });
    }
  }
  const timer = window.setTimeout(() => controller.abort(), timeoutMs);

  try {
    const token = getStoredAdminToken();
    const headers: Record<string, string> = {
      'Content-Type': 'application/json',
      ...((options.headers as Record<string, string>) ?? {}),
    };
    if (token) {
      headers['Authorization'] = `Bearer ${token}`;
    }
    const res = await fetch(resolveApiUrl(path), {
      ...options,
      signal: controller.signal,
      headers,
    });
    const ct = res.headers.get('content-type') ?? '';
    if (!ct.includes('application/json')) {
      return {
        reachedJson: false,
        ok: false,
        status: res.status,
        data: null,
        error: tx({
          vi: `Máy chủ phản hồi lỗi HTTP ${res.status} (không phải JSON).`,
          en: `Server returned HTTP error ${res.status} (non-JSON response).`,
          zh: `服务器返回 HTTP 错误 ${res.status}（非 JSON 响应）。`,
        }),
      };
    }
    const json = (await res.json()) as T & {
      error?: string;
      loadShed?: boolean;
      loadLevel?: string;
      loadPercent?: number;
      retryAfterSec?: number;
      featureKey?: string;
    };
    if (typeof json?.error === 'string') {
      json.error = await localizeServerMessage(json.error);
    }
    if (res.status === 503 && json?.loadShed && typeof window !== 'undefined') {
      try {
        window.dispatchEvent(
          new CustomEvent('vne:load-shed', {
            detail: {
              level: json.loadLevel || 'HIGH',
              loadPercent: typeof json.loadPercent === 'number' ? json.loadPercent : 90,
              retryAfterSec: typeof json.retryAfterSec === 'number' ? json.retryAfterSec : 30,
              message:
                json.error ||
                tx({
                  vi: 'Hệ thống đang gần đạt ngưỡng chịu tải tối đa. Vui lòng đợi một chút rồi thử lại.',
                  en: 'System is nearing maximum load capacity. Please wait a moment and try again.',
                  zh: '系统即将达到最大负载阈值，请稍后再试。',
                }),
              featureKey: json.featureKey || '',
            },
          }),
        );
      } catch {
        // Ignore event dispatch issues
      }
    }
    return {
      reachedJson: true,
      ok: res.ok,
      status: res.status,
      data: json,
      error: typeof json?.error === 'string' ? json.error : undefined,
    };
  } catch (err) {
    const isAbort = err instanceof DOMException && err.name === 'AbortError';
    return {
      reachedJson: false,
      ok: false,
      status: 0,
      data: null,
      error: isAbort
        ? tx({
            vi: 'Yêu cầu tới máy chủ quá thời gian chờ.',
            en: 'Server request timed out.',
            zh: '服务器请求超时。',
          })
        : undefined,
    };
  } finally {
    window.clearTimeout(timer);
    callerSignal?.removeEventListener('abort', onCallerAbort);
  }
}

export async function apiRequest<T>(
  path: string,
  options: RequestInit = {},
): Promise<T | null> {
  const res = await apiRequestDetailed<T>(path, options);
  return res.ok ? res.data : null;
}

export function generateClientReceiptId(attemptId: string): string {
  return `VNE-${attemptId.slice(-6).toUpperCase()}`;
}

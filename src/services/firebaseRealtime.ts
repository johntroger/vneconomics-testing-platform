import type { FirebaseApp } from 'firebase/app';
import type { Firestore } from 'firebase/firestore';

export type RealtimeSignalKind = 'EXAM_ROOM' | 'GAME' | 'POLL' | 'DISCUSSION';

export interface RealtimeSignalPayload {
  kind: RealtimeSignalKind;
  version: number;
  status?: string;
  updatedAt: number;
}

const viteEnv = (import.meta as unknown as { env?: Record<string, string | undefined> }).env ?? {};

const FIREBASE_CONFIG = {
  apiKey: (viteEnv.VITE_FIREBASE_API_KEY || '').trim(),
  authDomain: (viteEnv.VITE_FIREBASE_AUTH_DOMAIN || 'vneconomics-exam.firebaseapp.com').trim(),
  projectId: (viteEnv.VITE_FIREBASE_PROJECT_ID || 'vneconomics-exam').trim(),
  storageBucket: (viteEnv.VITE_FIREBASE_STORAGE_BUCKET || 'vneconomics-exam.firebasestorage.app').trim(),
  messagingSenderId: (viteEnv.VITE_FIREBASE_MESSAGING_SENDER_ID || '576119853255').trim(),
  appId: (viteEnv.VITE_FIREBASE_APP_ID || '1:576119853255:web:4e81d34139d8c17c2aaee2').trim(),
};

const CHANNEL_ID_REGEX = /^(exam|shift|game|poll|disc)_[a-zA-Z0-9_-]{2,80}$/;

let firestorePromise: Promise<Firestore | null> | null = null;
let cachedApp: FirebaseApp | null = null;

export function isFirebaseRealtimeConfigured(): boolean {
  return Boolean(FIREBASE_CONFIG.apiKey && FIREBASE_CONFIG.projectId && FIREBASE_CONFIG.appId);
}

async function getFirestoreLazy(): Promise<Firestore | null> {
  if (typeof window === 'undefined' || !isFirebaseRealtimeConfigured()) return null;
  if (!firestorePromise) {
    firestorePromise = (async () => {
      try {
        const [{ getApps, initializeApp }, { getFirestore }] = await Promise.all([
          import('firebase/app'),
          import('firebase/firestore'),
        ]);
        const apps = getApps();
        cachedApp = apps.length > 0 ? apps[0] : initializeApp(FIREBASE_CONFIG);
        return getFirestore(cachedApp);
      } catch {
        return null;
      }
    })();
  }
  return firestorePromise;
}

export function sanitizeRealtimeChannelId(raw: string): string | null {
  const clean = raw.trim().replace(/[^a-zA-Z0-9_-]/g, '');
  return CHANNEL_ID_REGEX.test(clean) ? clean : null;
}

/**
 * Publish a lightweight 1-way wake-up signal to Firestore (`vne_realtime_signals/{channelId}`).
 * Never stores PII, answers, or scores — only bumps monotonic `version` so listening
 * clients immediately pull authoritative state from the Plesk PHP API.
 */
export async function publishRealtimeSignal(
  rawChannelId: string,
  kind: RealtimeSignalKind,
  status?: string,
): Promise<boolean> {
  const channelId = sanitizeRealtimeChannelId(rawChannelId);
  if (!channelId) return false;

  try {
    const db = await getFirestoreLazy();
    if (!db) return false;
    const { doc, runTransaction } = await import('firebase/firestore');
    const ref = doc(db, 'vne_realtime_signals', channelId);

    await runTransaction(db, async (tx) => {
      const snap = await tx.get(ref);
      const prevVersion =
        snap.exists() && typeof snap.data()?.version === 'number'
          ? (snap.data().version as number)
          : 0;
      const nextVersion = Math.min(1000000000, Math.max(1, prevVersion + 1));
      const payload: RealtimeSignalPayload = {
        kind,
        version: nextVersion,
        updatedAt: Date.now(),
        ...(status ? { status: status.slice(0, 32) } : {}),
      };
      tx.set(ref, payload);
    });
    return true;
  } catch {
    return false;
  }
}

/**
 * Subscribe to 1-way realtime signals on a specific room/board/game channel.
 * Returns an unsubscribe function. Gracefully no-ops if Firestore is unavailable.
 */
export function subscribeRealtimeSignal(
  rawChannelId: string,
  onSignal: (signal: RealtimeSignalPayload) => void,
): () => void {
  const channelId = sanitizeRealtimeChannelId(rawChannelId);
  if (!channelId || typeof window === 'undefined') {
    return () => {};
  }

  let disposed = false;
  let unsubFn: (() => void) | null = null;
  let lastSeenVersion = 0;

  void (async () => {
    try {
      const db = await getFirestoreLazy();
      if (!db || disposed) return;
      const { doc, onSnapshot } = await import('firebase/firestore');
      if (disposed) return;

      const ref = doc(db, 'vne_realtime_signals', channelId);
      unsubFn = onSnapshot(
        ref,
        (snap) => {
          if (disposed || !snap.exists()) return;
          const data = snap.data() as Partial<RealtimeSignalPayload> | undefined;
          if (!data || typeof data.version !== 'number') return;
          if (data.version <= lastSeenVersion) return;
          const isInitialSnapshot = lastSeenVersion === 0;
          lastSeenVersion = data.version;
          if (isInitialSnapshot) return;
          onSignal({
            kind: (data.kind as RealtimeSignalKind) || 'EXAM_ROOM',
            version: data.version,
            status: typeof data.status === 'string' ? data.status : undefined,
            updatedAt: typeof data.updatedAt === 'number' ? data.updatedAt : Date.now(),
          });
        },
        () => {
          // Non-fatal: fallback polling continues automatically
        },
      );
    } catch {
      // Non-fatal
    }
  })();

  return () => {
    disposed = true;
    if (unsubFn) {
      try {
        unsubFn();
      } catch {
        // Ignore cleanup errors
      }
      unsubFn = null;
    }
  };
}

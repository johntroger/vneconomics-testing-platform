import { useEffect, useRef } from 'react';

export interface UsePollingOptions {
  /** Base polling interval in milliseconds. */
  intervalMs: number;
  /** Whether polling is active. */
  enabled: boolean;
  /** Max random jitter added on each cycle (default 250ms). */
  jitterMs?: number;
  /** Max backoff interval on consecutive errors (default 20000ms). */
  maxBackoffMs?: number;
  /** Run immediately on mount/enable (default false). */
  immediate?: boolean;
}

/**
 * Standardized polling hook with:
 * - AbortController cancellation on unmount/disable
 * - inFlight overlap guard
 * - automatic pause when document.hidden
 * - random jitter to avoid synchronized bursts
 * - exponential backoff when the task returns `false` or throws
 */
export function usePolling(
  task: (signal: AbortSignal) => Promise<boolean | void> | boolean | void,
  options: UsePollingOptions,
): void {
  const {
    intervalMs,
    enabled,
    jitterMs = 250,
    maxBackoffMs = 20000,
    immediate = false,
  } = options;

  const taskRef = useRef(task);
  taskRef.current = task;

  useEffect(() => {
    if (!enabled || intervalMs <= 0) return;

    let cancelled = false;
    let inFlight = false;
    let errorStreak = 0;
    let timerId: number | null = null;
    const controller = new AbortController();

    const runOnce = async () => {
      if (cancelled || inFlight) return;
      if (typeof document !== 'undefined' && document.hidden) return;
      inFlight = true;
      try {
        const result = await taskRef.current(controller.signal);
        if (result === false) {
          errorStreak = Math.min(errorStreak + 1, 5);
        } else {
          errorStreak = 0;
        }
      } catch {
        if (!controller.signal.aborted) {
          errorStreak = Math.min(errorStreak + 1, 5);
        }
      } finally {
        inFlight = false;
      }
    };

    const scheduleNext = () => {
      if (cancelled) return;
      const backoff = intervalMs * Math.pow(1.6, errorStreak);
      const jitter = jitterMs > 0 ? Math.floor(Math.random() * jitterMs) : 0;
      const delay = Math.min(maxBackoffMs, Math.max(250, Math.round(backoff + jitter)));
      timerId = window.setTimeout(async () => {
        await runOnce();
        scheduleNext();
      }, delay);
    };

    if (immediate) {
      void runOnce().then(scheduleNext);
    } else {
      scheduleNext();
    }

    const onVisibility = () => {
      if (typeof document !== 'undefined' && !document.hidden) {
        void runOnce();
      }
    };
    document.addEventListener('visibilitychange', onVisibility);

    return () => {
      cancelled = true;
      controller.abort();
      if (timerId !== null) window.clearTimeout(timerId);
      document.removeEventListener('visibilitychange', onVisibility);
    };
  }, [enabled, intervalMs, jitterMs, maxBackoffMs, immediate]);
}

import { driver, type Config, type DriveStep, type Driver, type Side, type Alignment } from 'driver.js';
import 'driver.js/dist/driver.css';
import { tx } from '../i18n';

export interface GuidedTourStep {
  /** CSS selector (vd: '[data-tour="admin-tabs"]'). Bỏ trống để hiện hộp thoại ở giữa màn hình. */
  selector?: string;
  title: string;
  description: string;
  side?: Side;
  align?: Alignment;
}

export interface RunGuidedTourOptions {
  /** Có lưu trạng thái đã xem vào localStorage khi hoàn tất hoặc bỏ qua không. Mặc định: true. */
  persistSeen?: boolean;
  /** Selector của bước muốn nhảy thẳng tới (nếu muốn bắt đầu từ một nút cụ thể). */
  startStepSelector?: string;
  /** Callback khi người dùng bấm Bỏ qua (Skip) hoặc đóng sớm. */
  onSkip?: () => void;
  /** Callback khi hoàn tất bước cuối cùng. */
  onComplete?: () => void;
}

const TOUR_STORAGE_PREFIX = 'vne_guided_tour_seen_v1_';

let activeDriver: Driver | null = null;

function isElementVisible(el: Element): boolean {
  if (!(el instanceof HTMLElement)) return false;
  const style = window.getComputedStyle(el);
  if (style.display === 'none' || style.visibility === 'hidden' || style.opacity === '0') {
    return false;
  }
  const rect = el.getBoundingClientRect();
  return rect.width > 0 && rect.height > 0;
}

export function hasSeenGuidedTour(tourId: string): boolean {
  try {
    return window.localStorage.getItem(`${TOUR_STORAGE_PREFIX}${tourId}`) === '1';
  } catch {
    return false;
  }
}

export function markGuidedTourSeen(tourId: string): void {
  try {
    window.localStorage.setItem(`${TOUR_STORAGE_PREFIX}${tourId}`, '1');
  } catch {
    // Ignore storage quota / private mode errors
  }
}

export function resetGuidedTour(tourId: string): void {
  try {
    window.localStorage.removeItem(`${TOUR_STORAGE_PREFIX}${tourId}`);
  } catch {
    // Ignore storage errors
  }
}

export function stopActiveGuidedTour(): void {
  if (activeDriver) {
    try {
      activeDriver.destroy();
    } catch {
      // Ignore cleanup errors
    }
    activeDriver = null;
  }
}

/**
 * Khởi chạy hướng dẫn tương tác (Spotlight Tour) bằng driver.js.
 * - Tự động bỏ qua các bước có selector không tồn tại hoặc đang bị ẩn (responsive / chưa có dữ liệu).
 * - Tích hợp sẵn nút "Bỏ qua" (Skip) rõ ràng trong footer bên cạnh "Trước" và "Tiếp theo".
 * - Trả về `true` nếu tour đã khởi chạy thành công, `false` nếu không có bước hợp lệ.
 */
export function runGuidedTour(
  tourId: string,
  steps: GuidedTourStep[],
  options: RunGuidedTourOptions = {},
): boolean {
  const { persistSeen = true, startStepSelector, onSkip, onComplete } = options;

  stopActiveGuidedTour();

  const resolvedSteps: DriveStep[] = [];
  let startIndex = 0;

  for (const step of steps) {
    if (!step.selector) {
      resolvedSteps.push({
        popover: {
          title: step.title,
          description: step.description,
          side: step.side,
          align: step.align,
        },
      });
      continue;
    }

    const target = document.querySelector(step.selector);
    if (target && isElementVisible(target)) {
      if (startStepSelector && step.selector === startStepSelector) {
        startIndex = resolvedSteps.length;
      }
      resolvedSteps.push({
        element: target,
        popover: {
          title: step.title,
          description: step.description,
          side: step.side ?? 'bottom',
          align: step.align ?? 'center',
        },
      });
    }
  }

  if (resolvedSteps.length === 0) {
    return false;
  }

  let finishedByComplete = false;

  const config: Config = {
    showProgress: true,
    progressText: tx({
      vi: 'Bước {{current}} / {{total}}',
      en: 'Step {{current}} / {{total}}',
      zh: '第 {{current}} / {{total}} 步',
    }),
    nextBtnText: tx({
      vi: 'Tiếp theo →',
      en: 'Next →',
      zh: '下一步 →',
    }),
    prevBtnText: tx({
      vi: '← Trước',
      en: '← Back',
      zh: '← 上一步',
    }),
    doneBtnText: tx({
      vi: 'Hoàn tất',
      en: 'Done',
      zh: '完成',
    }),
    allowClose: true,
    allowKeyboardControl: true,
    animate: true,
    smoothScroll: true,
    stagePadding: 6,
    stageRadius: 12,
    overlayColor: '#0f172a',
    overlayOpacity: 0.62,
    popoverOffset: 12,
    popoverClass: 'vne-driver-popover',
    steps: resolvedSteps,
    onPopoverRender: (popover, { driver: drv }) => {
      // Chèn nút "Bỏ qua" (Skip) rõ ràng vào footer nếu chưa phải bước cuối
      const footer = popover.footer;
      if (!footer) return;
      const existingSkip = footer.querySelector('.vne-driver-skip-btn');
      if (existingSkip) existingSkip.remove();

      if (drv.hasNextStep()) {
        const skipBtn = document.createElement('button');
        skipBtn.type = 'button';
        skipBtn.textContent = tx({
          vi: 'Bỏ qua',
          en: 'Skip',
          zh: '跳过',
        });
        skipBtn.className = 'vne-driver-skip-btn';
        skipBtn.addEventListener('click', () => {
          if (persistSeen) markGuidedTourSeen(tourId);
          onSkip?.();
          drv.destroy();
        });
        footer.insertBefore(skipBtn, popover.footerButtons);
      }
    },
    onNextClick: (_el, _step, { driver: drv }) => {
      if (!drv.hasNextStep()) {
        finishedByComplete = true;
        if (persistSeen) markGuidedTourSeen(tourId);
        onComplete?.();
        drv.destroy();
        return;
      }
      drv.moveNext();
    },
    onCloseClick: (_el, _step, { driver: drv }) => {
      if (persistSeen) markGuidedTourSeen(tourId);
      onSkip?.();
      drv.destroy();
    },
    onDestroyed: () => {
      if (persistSeen && !finishedByComplete) {
        markGuidedTourSeen(tourId);
      }
      activeDriver = null;
    },
  };

  const instance = driver(config);
  activeDriver = instance;
  instance.drive(startIndex);
  return true;
}

/**
 * Đợi phần tử mục tiêu của tab (đặc biệt các tab React.lazy) render xong rồi mới chạy tour.
 */
export function runGuidedTourWhenReady(
  tourId: string,
  steps: GuidedTourStep[],
  options: RunGuidedTourOptions & { maxWaitMs?: number; onEmpty?: () => void } = {},
): () => void {
  const { maxWaitMs = 1800, onEmpty, ...tourOptions } = options;
  const selectorSteps = steps.filter((s) => Boolean(s.selector));
  const startedAt = Date.now();
  let cancelled = false;
  let timerId: number | null = null;

  const tryStart = () => {
    if (cancelled) return;

    const visibleMatches = selectorSteps.filter((s) => {
      const el = s.selector ? document.querySelector(s.selector) : null;
      return Boolean(el && isElementVisible(el));
    });

    const targetReady = tourOptions.startStepSelector
      ? Boolean(
          (() => {
            const el = document.querySelector(tourOptions.startStepSelector);
            return el && isElementVisible(el);
          })(),
        )
      : visibleMatches.length >= Math.min(2, selectorSteps.length);

    const elapsed = Date.now() - startedAt;
    const readyEnough =
      selectorSteps.length === 0 || targetReady || elapsed >= maxWaitMs;

    if (!readyEnough) {
      timerId = window.setTimeout(tryStart, 90);
      return;
    }

    const started = runGuidedTour(tourId, steps, tourOptions);
    if (!started) {
      onEmpty?.();
    }
  };

  timerId = window.setTimeout(tryStart, 90);

  return () => {
    cancelled = true;
    if (timerId !== null) {
      window.clearTimeout(timerId);
    }
  };
}

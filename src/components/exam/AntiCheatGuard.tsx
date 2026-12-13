import React, { useCallback, useEffect, useRef, useState } from 'react';
import { AlertTriangle, EyeOff, ShieldAlert } from 'lucide-react';
import type { ViolationEvent } from '../../types/exam';
import { useTranslation } from '../../i18n';
import {
  detectScreenshotShortcut,
  isPreemptiveModifierKey,
  shouldThrottleScreenshotDeterrent,
} from '../../utils/antiScreenshot';

interface AntiCheatGuardProps {
  enabled: boolean;
  gracePeriodMs: number;
  isLocked: boolean;
  requireFullscreen?: boolean;
  antiCameraIdleShield?: boolean;
  onPauseChange: (paused: boolean, awaySecondsDelta: number, reason: string) => void;
  onViolation: (event: Omit<ViolationEvent, 'id' | 'occurredAt'>) => void;
}

export const AntiCheatGuard: React.FC<AntiCheatGuardProps> = ({
  enabled,
  gracePeriodMs,
  isLocked,
  requireFullscreen = false,
  antiCameraIdleShield = false,
  onPauseChange,
  onViolation,
}) => {
  const { tx } = useTranslation();
  const [blackout, setBlackout] = useState(false);
  const [modifierShield, setModifierShield] = useState(false);
  const [idleCurtain, setIdleCurtain] = useState(false);
  const [fullscreenMissing, setFullscreenMissing] = useState(false);
  const [minorNotice, setMinorNotice] = useState<string | null>(null);
  const leftAtRef = useRef<number | null>(null);
  const mountedAtRef = useRef<number>(Date.now());
  const lastInputActivityAtRef = useRef<number>(0);
  const noticeTimerRef = useRef<number | null>(null);
  const screenshotBlackoutTimerRef = useRef<number | null>(null);
  const modifierTimerRef = useRef<number | null>(null);
  const lastShotDeterrentAtRef = useRef<number>(0);
  const lastExtendedWarnAtRef = useRef<number>(0);
  const hadFullscreenRef = useRef<boolean>(false);
  const baseViewportWidthRef = useRef<number>(
    typeof window !== 'undefined' ? window.innerWidth : 390,
  );
  const wakeLockRef = useRef<WakeLockSentinel | null>(null);

  const showQuickNotice = useCallback((msg: string, durationMs = 1400) => {
    if (noticeTimerRef.current !== null) {
      window.clearTimeout(noticeTimerRef.current);
    }
    setMinorNotice(msg);
    noticeTimerRef.current = window.setTimeout(() => {
      setMinorNotice(null);
      noticeTimerRef.current = null;
    }, durationMs);
  }, []);

  const acquireWakeLock = useCallback(async () => {
    try {
      if ('wakeLock' in navigator && document.visibilityState === 'visible') {
        wakeLockRef.current = await navigator.wakeLock.request('screen');
      }
    } catch {
      // Ignore on unsupported browsers / low battery mode
    }
  }, []);

  useEffect(() => {
    if (!enabled) return;
    mountedAtRef.current = Date.now();
    baseViewportWidthRef.current = window.visualViewport?.width ?? window.innerWidth;
    void acquireWakeLock();
    return () => {
      if (noticeTimerRef.current !== null) {
        window.clearTimeout(noticeTimerRef.current);
        noticeTimerRef.current = null;
      }
      void wakeLockRef.current?.release().catch(() => {});
    };
  }, [acquireWakeLock, enabled]);

  const handleLeaveSignal = useCallback(
    (reason: string) => {
      if (!enabled || isLocked) return;
      // Bỏ qua tín hiệu blur thoáng qua trong 1.5s đầu khi mới chuyển từ phòng chờ vào phòng thi
      if (Date.now() - mountedAtRef.current < 1500 && document.visibilityState === 'visible') {
        return;
      }
      // Same-frame DOM blackout (< 16ms) before warning dialog
      setBlackout(true);
      if (leftAtRef.current === null) {
        leftAtRef.current = Date.now();
      }
      onPauseChange(true, 0, reason);
    },
    [enabled, isLocked, onPauseChange],
  );

  const handleReturnSignal = useCallback(() => {
    if (!enabled) return;
    setBlackout(false);
    setModifierShield(false);
    setIdleCurtain(false);
    void acquireWakeLock();

    if (leftAtRef.current === null) return;
    const elapsedMs = Date.now() - leftAtRef.current;
    leftAtRef.current = null;

    if (elapsedMs < gracePeriodMs) {
      const secs = Math.max(1, Math.round(elapsedMs / 1000));
      onViolation({
        severity: 'MINOR_BLUR',
        eventType: 'BLUR_AMNESTY',
        durationSeconds: secs,
        detail: tx({
          vi: `Mất focus ${elapsedMs}ms (< ${(gracePeriodMs / 1000).toFixed(1)}s ân xá thông minh)`,
          en: `Lost window focus for ${elapsedMs}ms (< ${(gracePeriodMs / 1000).toFixed(1)}s grace period)`,
          zh: `窗口失焦 ${elapsedMs}ms（未超 ${(gracePeriodMs / 1000).toFixed(1)}s 宽限期）`,
        }),
      });
      onPauseChange(false, 0, '');
      // Chỉ hiện thông báo ngắn gọn nếu mất focus >= 350ms và ngoài 1.5s đầu lúc vào thi
      if (elapsedMs >= 350 && Date.now() - mountedAtRef.current >= 1500) {
        showQuickNotice(
          tx({
            vi: `Đã ẩn đề bảo vệ (${(elapsedMs / 1000).toFixed(1)}s — không tính vi phạm)`,
            en: `Exam hidden for protection (${(elapsedMs / 1000).toFixed(1)}s — no violation logged)`,
            zh: `已暂时隐藏试题以保护考场（${(elapsedMs / 1000).toFixed(1)}秒 — 未计违规）`,
          }),
          1400,
        );
      }
      return;
    }

    const awaySecs = Math.max(3, Math.round(elapsedMs / 1000));
    onViolation({
      severity: 'MAJOR_LEAVE',
      eventType: 'SCREEN_LEAVE',
      durationSeconds: awaySecs,
      detail: tx({
        vi: `Rời màn hình thi ${awaySecs} giây`,
        en: `Left exam screen for ${awaySecs}s`,
        zh: `离开考试页面 ${awaySecs} 秒`,
      }),
    });
    onPauseChange(
      true,
      awaySecs,
      tx({
        vi: `Bạn vừa rời màn hình ${awaySecs} giây.`,
        en: `You left the exam screen for ${awaySecs} seconds.`,
        zh: `您刚才离开了答题界面 ${awaySecs} 秒。`,
      }),
    );
  }, [acquireWakeLock, enabled, gracePeriodMs, onPauseChange, onViolation, showQuickNotice, tx]);

  useEffect(() => {
    if (!enabled) return;

    const isTouchDevice =
      typeof window !== 'undefined' &&
      ('ontouchstart' in window || navigator.maxTouchPoints > 0);

    const onInputFocusChange = (e: FocusEvent) => {
      const target = e.target as HTMLElement | null;
      if (target && (target.tagName === 'INPUT' || target.tagName === 'TEXTAREA')) {
        lastInputActivityAtRef.current = Date.now();
      }
    };

    const onVisibilityChange = () => {
      if (document.hidden) {
        handleLeaveSignal(
          tx({
            vi: 'Chuyển sang ứng dụng / tab khác',
            en: 'Switched to another app or browser tab',
            zh: '切换到了其他应用或标签页',
          }),
        );
      } else {
        handleReturnSignal();
      }
    };

    const onBlur = () => {
      // Trên điện thoại/tablet (iOS Safari, Android), bấm nút hạ bàn phím hoặc thanh công cụ bàn phím
      // có thể kích hoạt window.blur dù thí sinh vẫn đang ở trong trang thi (document.hidden === false).
      if (isTouchDevice && !document.hidden) {
        return;
      }
      handleLeaveSignal(
        tx({
          vi: 'Mất tiêu điểm màn hình (Popup / Đa nhiệm)',
          en: 'Lost window focus (Popup / Multitasking)',
          zh: '窗口失去焦点（弹窗 / 多任务切换）',
        }),
      );
    };

    const onFocus = () => {
      handleReturnSignal();
    };

    const onPageHide = () => {
      handleLeaveSignal(
        tx({
          vi: 'Ẩn trình duyệt hoặc rời trang thi',
          en: 'Browser hidden or navigated away',
          zh: '隐藏了浏览器或离开考场页面',
        }),
      );
    };

    const onResizeCheckSplit = () => {
      if (Date.now() - mountedAtRef.current < 1500) return;

      const activeTag = document.activeElement?.tagName ?? '';
      const isTyping = activeTag === 'INPUT' || activeTag === 'TEXTAREA';
      const recentKeyboardToggle = Date.now() - lastInputActivityAtRef.current < 1500;
      const vw = window.visualViewport?.width ?? window.innerWidth;
      const vh = window.visualViewport?.height ?? window.innerHeight;

      if (vw > baseViewportWidthRef.current) {
        baseViewportWidthRef.current = vw;
      }
      const baseW = baseViewportWidthRef.current;

      const widthShrunk = vw < baseW * 0.8;
      const heightShrunkWithoutTyping =
        !isTyping &&
        !recentKeyboardToggle &&
        vh < window.screen.height * 0.56 &&
        window.innerHeight < window.screen.height * 0.62;

      if (widthShrunk || heightShrunkWithoutTyping) {
        setBlackout(true);
        onViolation({
          severity: 'SPLIT_SCREEN',
          eventType: 'SPLIT_SCREEN_DETECTED',
          durationSeconds: 3,
          detail: tx({
            vi: `Phát hiện chia đôi màn hình / cửa sổ nổi (${Math.round(vw)}x${Math.round(vh)})`,
            en: `Split-screen / floating window detected (${Math.round(vw)}x${Math.round(vh)})`,
            zh: `检测到分屏或悬浮窗口 (${Math.round(vw)}x${Math.round(vh)})`,
          }),
        });
      }
    };

    // Guard against swipe-back gesture on mobile Safari/Chrome
    window.history.pushState({ examGuard: true }, '', window.location.href);
    const onPopState = () => {
      window.history.pushState({ examGuard: true }, '', window.location.href);
      showQuickNotice(
        tx({
          vi: 'Thao tác vuốt quay lại bị khóa trong phòng thi.',
          en: 'Back-swipe navigation is disabled during the exam.',
          zh: '考试期间已禁用滑动返回操作。',
        }),
        1400,
      );
    };

    const blockAction = (e: Event) => {
      const target = e.target as HTMLElement | null;
      const allowInsideInput =
        target && (target.tagName === 'INPUT' || target.tagName === 'TEXTAREA');
      if (allowInsideInput && e.type === 'contextmenu') {
        e.preventDefault();
        return;
      }
      if (!allowInsideInput || e.type === 'copy' || e.type === 'cut') {
        e.preventDefault();
      }
    };

    const triggerScreenshotDeterrent = (shortcutLabel: string) => {
      const now = Date.now();
      if (shouldThrottleScreenshotDeterrent(lastShotDeterrentAtRef.current, now, 1200)) {
        return;
      }
      lastShotDeterrentAtRef.current = now;

      setBlackout(true);
      setModifierShield(false);
      if (modifierTimerRef.current !== null) {
        window.clearTimeout(modifierTimerRef.current);
        modifierTimerRef.current = null;
      }
      if (screenshotBlackoutTimerRef.current !== null) {
        window.clearTimeout(screenshotBlackoutTimerRef.current);
      }
      screenshotBlackoutTimerRef.current = window.setTimeout(() => {
        if (!document.hidden && leftAtRef.current === null) {
          setBlackout(false);
        }
        screenshotBlackoutTimerRef.current = null;
      }, 1800);
      try {
        if (navigator.clipboard?.writeText) {
          void navigator.clipboard.writeText('').catch(() => {});
        }
      } catch {
        // Clipboard API may not be permitted
      }
      showQuickNotice(
        tx({
          vi: 'Phát hiện thao tác chụp/quay màn hình — Đã ghi nhận vi phạm!',
          en: 'Screenshot / screen recording detected — Violation logged!',
          zh: '检测到截屏或录屏操作 — 已记录违规！',
        }),
        3600,
      );
      onViolation({
        severity: 'DEVTOOLS',
        eventType: 'SCREENSHOT_ATTEMPT',
        durationSeconds: 2,
        detail: tx({
          vi: `Phát hiện thao tác chụp/quay màn hình (${shortcutLabel})`,
          en: `Screenshot / screen capture attempt detected (${shortcutLabel})`,
          zh: `检测到截屏 / 录屏操作 (${shortcutLabel})`,
        }),
      });
    };

    const checkExtendedScreen = () => {
      const screenAny = window.screen as Screen & { isExtended?: boolean };
      if (screenAny?.isExtended === true) {
        const now = Date.now();
        if (now - lastExtendedWarnAtRef.current >= 45000) {
          lastExtendedWarnAtRef.current = now;
          showQuickNotice(
            tx({
              vi: 'Cảnh báo: Phát hiện máy tính đang kết nối 2 màn hình mở rộng!',
              en: 'Warning: Extended/dual display detected on this computer!',
              zh: '警告：检测到电脑连接了第二扩展屏幕！',
            }),
            2800,
          );
          onViolation({
            severity: 'DEVTOOLS',
            eventType: 'EXTENDED_DISPLAY_DETECTED',
            durationSeconds: 3,
            detail: tx({
              vi: 'Phát hiện kết nối màn hình phụ thứ 2 (Dual/Extended Display) khi đang làm bài',
              en: 'Dual / extended external display detected during exam',
              zh: '考试期间检测到连接外接扩展屏幕',
            }),
          });
        }
      }
    };

    const onEnterPip = () => {
      void document.exitPictureInPicture?.().catch(() => {});
      showQuickNotice(
        tx({
          vi: 'Chế độ Picture-in-Picture bị khóa trong giờ thi.',
          en: 'Picture-in-Picture mode is disabled during the exam.',
          zh: '考试期间已禁用画中画 (PiP) 模式。',
        }),
        1800,
      );
    };

    const onKeyDown = (e: KeyboardEvent) => {
      const shotCombo = detectScreenshotShortcut(e);
      if (shotCombo) {
        e.preventDefault();
        triggerScreenshotDeterrent(shotCombo);
        return;
      }

      const activeTag = document.activeElement?.tagName ?? '';
      const isTextInputFocused =
        activeTag === 'INPUT' ||
        activeTag === 'TEXTAREA' ||
        Boolean((document.activeElement as HTMLElement | null)?.isContentEditable);

      if (isPreemptiveModifierKey(e, isTextInputFocused)) {
        if (modifierTimerRef.current !== null) {
          window.clearTimeout(modifierTimerRef.current);
          modifierTimerRef.current = null;
        }
        setModifierShield(true);
      }

      const k = e.key.toLowerCase();
      if (
        e.key === 'F12' ||
        ((e.ctrlKey || e.metaKey) && e.shiftKey && ['i', 'j', 'c'].includes(k)) ||
        ((e.ctrlKey || e.metaKey) && ['p', 's', 'u', 'c'].includes(k))
      ) {
        e.preventDefault();
        onViolation({
          severity: 'DEVTOOLS',
          eventType: 'RESTRICTED_SHORTCUT',
          durationSeconds: 1,
          detail: tx({
            vi: `Tổ hợp phím bị hạn chế: ${e.key}`,
            en: `Restricted shortcut pressed: ${e.key}`,
            zh: `触发受限快捷键：${e.key}`,
          }),
        });
      }
    };

    const onKeyUp = (e: KeyboardEvent) => {
      if (
        e.key === 'PrintScreen' ||
        e.code === 'PrintScreen' ||
        e.key === 'F13' ||
        e.code === 'F13'
      ) {
        triggerScreenshotDeterrent('PrintScreen');
        return;
      }
      if (!e.metaKey && !(e.ctrlKey && e.shiftKey) && !(e.altKey && e.shiftKey)) {
        if (modifierTimerRef.current !== null) {
          window.clearTimeout(modifierTimerRef.current);
        }
        modifierTimerRef.current = window.setTimeout(() => {
          setModifierShield(false);
          modifierTimerRef.current = null;
        }, 650);
      }
    };

    // Lock Web Screen Capture / Recording API (getDisplayMedia) during active exam
    type MediaDevicesWithDisplay = MediaDevices & {
      getDisplayMedia?: (constraints?: unknown) => Promise<MediaStream>;
    };
    const mediaDevices = navigator.mediaDevices as MediaDevicesWithDisplay | undefined;
    let origGetDisplayMedia: ((constraints?: unknown) => Promise<MediaStream>) | undefined;
    let patchedGetDisplayMedia = false;

    if (mediaDevices && typeof mediaDevices.getDisplayMedia === 'function') {
      origGetDisplayMedia = mediaDevices.getDisplayMedia;
      const blockedGetDisplayMedia = () => {
        triggerScreenshotDeterrent('ScreenCapture/getDisplayMedia');
        return Promise.reject(
          new DOMException(
            'Screen capture is disabled during the exam.',
            'NotAllowedError',
          ),
        );
      };
      try {
        Object.defineProperty(mediaDevices, 'getDisplayMedia', {
          configurable: true,
          writable: true,
          value: blockedGetDisplayMedia,
        });
        patchedGetDisplayMedia = true;
      } catch {
        try {
          mediaDevices.getDisplayMedia = blockedGetDisplayMedia;
          patchedGetDisplayMedia = true;
        } catch {
          // Non-writable property in strict browser environments
        }
      }
    }

    const canFullscreen =
      requireFullscreen &&
      !isTouchDevice &&
      typeof document.documentElement?.requestFullscreen === 'function';

    const syncFullscreenState = () => {
      if (!canFullscreen) {
        setFullscreenMissing(false);
        return;
      }
      const inFs = Boolean(document.fullscreenElement);
      if (inFs) {
        hadFullscreenRef.current = true;
        setFullscreenMissing(false);
      } else {
        setFullscreenMissing(true);
        if (hadFullscreenRef.current && Date.now() - mountedAtRef.current >= 1500) {
          onViolation({
            severity: 'MAJOR_LEAVE',
            eventType: 'FULLSCREEN_EXIT',
            durationSeconds: 3,
            detail: tx({
              vi: 'Thoát chế độ Toàn màn hình trong khi làm bài',
              en: 'Exited Fullscreen mode during exam',
              zh: '作答期间退出了全屏模式',
            }),
          });
        }
      }
    };

    if (canFullscreen) {
      syncFullscreenState();
    } else {
      setFullscreenMissing(false);
    }

    checkExtendedScreen();
    const screenTarget = window.screen as unknown as EventTarget | undefined;
    screenTarget?.addEventListener?.('change', checkExtendedScreen);

    const onWindowResize = () => {
      onResizeCheckSplit();
      checkExtendedScreen();
    };

    document.addEventListener('focusin', onInputFocusChange);
    document.addEventListener('focusout', onInputFocusChange);
    document.addEventListener('visibilitychange', onVisibilityChange);
    window.addEventListener('blur', onBlur);
    window.addEventListener('focus', onFocus);
    window.addEventListener('pagehide', onPageHide);
    window.visualViewport?.addEventListener('resize', onWindowResize);
    window.addEventListener('resize', checkExtendedScreen);
    window.addEventListener('popstate', onPopState);
    document.addEventListener('contextmenu', blockAction);
    document.addEventListener('copy', blockAction);
    document.addEventListener('cut', blockAction);
    document.addEventListener('dragstart', blockAction);
    document.addEventListener('fullscreenchange', syncFullscreenState);
    document.addEventListener('enterpictureinpicture', onEnterPip);
    window.addEventListener('keydown', onKeyDown, true);
    window.addEventListener('keyup', onKeyUp, true);

    return () => {
      if (screenshotBlackoutTimerRef.current !== null) {
        window.clearTimeout(screenshotBlackoutTimerRef.current);
        screenshotBlackoutTimerRef.current = null;
      }
      if (modifierTimerRef.current !== null) {
        window.clearTimeout(modifierTimerRef.current);
        modifierTimerRef.current = null;
      }
      if (patchedGetDisplayMedia && mediaDevices && origGetDisplayMedia) {
        try {
          Object.defineProperty(mediaDevices, 'getDisplayMedia', {
            configurable: true,
            writable: true,
            value: origGetDisplayMedia,
          });
        } catch {
          try {
            mediaDevices.getDisplayMedia = origGetDisplayMedia;
          } catch {
            // Ignore restore errors on teardown
          }
        }
      }
      screenTarget?.removeEventListener?.('change', checkExtendedScreen);
      document.removeEventListener('focusin', onInputFocusChange);
      document.removeEventListener('focusout', onInputFocusChange);
      document.removeEventListener('visibilitychange', onVisibilityChange);
      window.removeEventListener('blur', onBlur);
      window.removeEventListener('focus', onFocus);
      window.removeEventListener('pagehide', onPageHide);
      window.visualViewport?.removeEventListener('resize', onWindowResize);
      window.removeEventListener('resize', checkExtendedScreen);
      window.removeEventListener('popstate', onPopState);
      document.removeEventListener('contextmenu', blockAction);
      document.removeEventListener('copy', blockAction);
      document.removeEventListener('cut', blockAction);
      document.removeEventListener('dragstart', blockAction);
      document.removeEventListener('fullscreenchange', syncFullscreenState);
      document.removeEventListener('enterpictureinpicture', onEnterPip);
      window.removeEventListener('keydown', onKeyDown, true);
      window.removeEventListener('keyup', onKeyUp, true);
    };
  }, [enabled, handleLeaveSignal, handleReturnSignal, onViolation, requireFullscreen, showQuickNotice, tx]);

  // Auto-blur question surface after 12s of no pointer/touch/keyboard interaction when antiCameraIdleShield is active
  useEffect(() => {
    if (!enabled || isLocked || !antiCameraIdleShield) {
      setIdleCurtain(false);
      return;
    }

    const IDLE_SHIELD_MS = 12000;
    let timerId: number | null = null;

    const scheduleIdle = () => {
      if (timerId !== null) {
        window.clearTimeout(timerId);
      }
      timerId = window.setTimeout(() => {
        const activeTag = document.activeElement?.tagName ?? '';
        if (activeTag === 'INPUT' || activeTag === 'TEXTAREA') {
          scheduleIdle();
          return;
        }
        if (!document.hidden) {
          setIdleCurtain(true);
        }
      }, IDLE_SHIELD_MS);
    };

    const onActivity = () => {
      setIdleCurtain(false);
      scheduleIdle();
    };

    scheduleIdle();
    window.addEventListener('pointerdown', onActivity, true);
    window.addEventListener('pointermove', onActivity, true);
    window.addEventListener('touchstart', onActivity, true);
    window.addEventListener('touchmove', onActivity, true);
    window.addEventListener('wheel', onActivity, true);
    window.addEventListener('keydown', onActivity, true);
    window.addEventListener('input', onActivity, true);

    return () => {
      if (timerId !== null) {
        window.clearTimeout(timerId);
      }
      window.removeEventListener('pointerdown', onActivity, true);
      window.removeEventListener('pointermove', onActivity, true);
      window.removeEventListener('touchstart', onActivity, true);
      window.removeEventListener('touchmove', onActivity, true);
      window.removeEventListener('wheel', onActivity, true);
      window.removeEventListener('keydown', onActivity, true);
      window.removeEventListener('input', onActivity, true);
    };
  }, [antiCameraIdleShield, enabled, isLocked]);

  if (!enabled) return null;

  const isBlackoutActive = blackout || modifierShield;

  return (
    <>
      {fullscreenMissing && !isBlackoutActive && (
        <div className="fixed inset-0 z-[85] bg-ink-900/90 backdrop-blur-sm flex flex-col items-center justify-center p-6 text-center text-white select-none">
          <div className="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center mb-4">
            <AlertTriangle className="w-8 h-8 text-amber-300" />
          </div>
          <h2 className="text-xl font-bold mb-2">
            {tx({
              vi: 'Ca thi yêu cầu Toàn màn hình',
              en: 'Fullscreen Required',
              zh: '本场考试需开启全屏模式',
            })}
          </h2>
          <p className="text-sm text-slate-300 max-w-sm leading-relaxed mb-5">
            {tx({
              vi: 'Để hạn chế chụp màn hình và mở ứng dụng khác, vui lòng bật chế độ Toàn màn hình trước khi tiếp tục làm bài.',
              en: 'To prevent screenshots and app switching, please enable Fullscreen mode before continuing your exam.',
              zh: '为防止截屏与切换应用，请先开启全屏模式再继续答题。',
            })}
          </p>
          <button
            type="button"
            onClick={() => {
              void document.documentElement.requestFullscreen?.().catch(() => {});
            }}
            className="px-5 py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold shadow-lg"
          >
            {tx({
              vi: 'Bật Toàn màn hình để làm bài',
              en: 'Enable Fullscreen to Continue',
              zh: '开启全屏并继续答题',
            })}
          </button>
        </div>
      )}

      {idleCurtain && !isBlackoutActive && !fullscreenMissing && (
        <div
          onClick={() => setIdleCurtain(false)}
          onTouchStart={() => setIdleCurtain(false)}
          className="fixed inset-0 z-[80] bg-ink-900/80 backdrop-blur-md flex flex-col items-center justify-center p-6 text-center text-white select-none cursor-pointer"
        >
          <div className="w-14 h-14 rounded-2xl bg-white/10 flex items-center justify-center mb-3">
            <ShieldAlert className="w-7 h-7 text-amber-300" />
          </div>
          <h2 className="text-lg font-bold mb-1.5">
            {tx({
              vi: 'Tạm che đề do không có tương tác',
              en: 'Exam temporarily veiled due to inactivity',
              zh: '因长时间无操作暂时遮蔽试题',
            })}
          </h2>
          <p className="text-xs sm:text-sm text-slate-200 max-w-sm leading-relaxed">
            {tx({
              vi: 'Chế độ bảo vệ chống chụp ảnh đề thi: Chạm vào màn hình hoặc di chuột để tiếp tục xem câu hỏi.',
              en: 'Anti-camera protection: Tap the screen or move your cursor to continue viewing the question.',
              zh: '防拍题保护：轻触屏幕或移动鼠标即可继续查看题目。',
            })}
          </p>
          <span className="mt-4 inline-flex px-4 py-2 rounded-xl bg-brand-600 text-xs font-bold">
            {tx({
              vi: 'Chạm để hiện lại câu hỏi (Không tính vi phạm)',
              en: 'Tap to reveal question (No violation)',
              zh: '点击恢复显示题目（不计违规）',
            })}
          </span>
        </div>
      )}

      {isBlackoutActive && (
        <div
          role="status"
          onClick={handleReturnSignal}
          onTouchEnd={handleReturnSignal}
          className="fixed inset-0 z-[90] bg-ink-900 flex flex-col items-center justify-center p-6 text-center text-white select-none cursor-pointer"
        >
          <div className="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center mb-4">
            <EyeOff className="w-8 h-8 text-amber-300" />
          </div>
          <h2 className="text-xl font-bold mb-2">
            {tx({
              vi: 'Đề thi đã được ẩn bảo vệ tức thì',
              en: 'Exam immediately hidden for protection',
              zh: '试卷已即时隐藏保护',
            })}
          </h2>
          <p className="text-sm text-slate-300 max-w-xs leading-relaxed">
            {modifierShield && !blackout
              ? tx({
                  vi: 'Hệ thống đang chặn tổ hợp phím điều khiển/chụp màn hình. Vui lòng thả phím để làm bài tiếp.',
                  en: 'Restricted control/screenshot shortcut detected. Please release the keys to continue.',
                  zh: '系统正在拦截控制或截屏快捷键，请松开按键以继续答题。',
                })
              : tx({
                  vi: 'Hệ thống phát hiện màn hình vừa mất focus hoặc có thao tác chụp/quay màn hình. Vui lòng quay lại bài thi.',
                  en: 'Focus loss or screen capture activity detected. Please return to your exam.',
                  zh: '系统检测到屏幕失焦或截屏/录屏操作，请返回考场继续作答。',
                })}
          </p>
          <p className="text-xs text-amber-300 font-semibold mt-4">
            {tx({
              vi: 'Chạm vào màn hình nếu bạn đã quay lại bài thi',
              en: 'Tap anywhere on the screen to resume',
              zh: '如果您已返回考场，请点击屏幕继续',
            })}
          </p>
        </div>
      )}

      {minorNotice && (
        <div className="fixed top-14 left-1/2 -translate-x-1/2 z-[95] w-auto max-w-[92%] sm:max-w-sm bg-ink-900/95 border border-white/15 text-white text-[11px] font-medium px-3 py-1.5 rounded-full shadow-lg flex items-center gap-2 pointer-events-none animate-fadeIn">
          <AlertTriangle className="w-3.5 h-3.5 text-amber-400 shrink-0" />
          <span className="truncate">{minorNotice}</span>
        </div>
      )}
    </>
  );
};

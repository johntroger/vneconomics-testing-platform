import React, { useEffect, useRef } from 'react';
import { Compass } from 'lucide-react';
import { useExamPlatform } from '../../context/ExamContext';
import { useTranslation } from '../../i18n';
import {
  type GuidedTourStep,
  hasSeenGuidedTour,
  runGuidedTourWhenReady,
  stopActiveGuidedTour,
} from '../../utils/guidedTour';

interface ModalTourButtonProps {
  /** Mã định danh duy nhất của tour trong modal (dùng để lưu localStorage). */
  tourId: string;
  /** Danh sách bước hướng dẫn chi tiết từng ô bên trong modal. */
  steps: GuidedTourStep[];
  /** Tự động chạy 1 lần duy nhất khi giảng viên mở cửa sổ này lần đầu. Mặc định: true. */
  autoStartOnce?: boolean;
  /** Nhãn hiển thị trên nút. Mặc định: "Tour". */
  label?: string;
  /** Tông màu phù hợp với nền tiêu đề modal (light hoặc dark). */
  variant?: 'light' | 'dark';
}

/**
 * Nút Tour tái sử dụng đặt trên góc thanh tiêu đề của các cửa sổ popup (modal).
 * Tự động chạy 1 lần đầu mở modal và cho phép giảng viên bấm xem lại bất cứ lúc nào.
 */
export const ModalTourButton: React.FC<ModalTourButtonProps> = ({
  tourId,
  steps,
  autoStartOnce = true,
  label,
  variant = 'light',
}) => {
  const { instructorUser } = useExamPlatform();
  const isOfficialInstructor = instructorUser?.role === 'OFFICIAL';
  const { tx } = useTranslation();
  const resolvedLabel = label ?? tx({ vi: 'Tour', en: 'Tour', zh: '导览' });
  const cancelRef = useRef<(() => void) | null>(null);
  const stepsRef = useRef(steps);
  stepsRef.current = steps;

  const startModalTour = () => {
    cancelRef.current?.();
    cancelRef.current = runGuidedTourWhenReady(tourId, stepsRef.current, {
      persistSeen: true,
      maxWaitMs: 900,
    });
  };

  useEffect(() => {
    if (!autoStartOnce || isOfficialInstructor) return;
    if (hasSeenGuidedTour(tourId)) return;
    const timer = window.setTimeout(() => {
      cancelRef.current = runGuidedTourWhenReady(tourId, stepsRef.current, {
        persistSeen: true,
        maxWaitMs: 900,
      });
    }, 380);
    return () => {
      window.clearTimeout(timer);
    };
  }, [autoStartOnce, isOfficialInstructor, tourId]);

  useEffect(() => {
    return () => {
      cancelRef.current?.();
      stopActiveGuidedTour();
    };
  }, []);

  const toneClass =
    variant === 'dark'
      ? 'border-white/30 bg-white/15 hover:bg-white/25 text-white'
      : 'border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700';

  return (
    <button
      type="button"
      onClick={startModalTour}
      title={tx({
        vi: 'Hướng dẫn chi tiết từng ô trong cửa sổ này',
        en: 'Step-by-step guide for this dialog',
        zh: '本弹窗各选项分步操作指南',
      })}
      className={`h-8 px-2.5 rounded-lg border text-[11px] font-bold inline-flex items-center gap-1.5 transition shrink-0 whitespace-nowrap ${toneClass}`}
    >
      <Compass className="w-3.5 h-3.5 shrink-0" />
      <span>{resolvedLabel}</span>
    </button>
  );
};

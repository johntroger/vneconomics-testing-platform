import React, { useMemo, useState } from 'react';
import { CheckCircle2, FileText, Loader2, Printer, QrCode, Shuffle, X } from 'lucide-react';
import type { Course, Exam, Question } from '../../types/exam';
import {
  exportPaperExamDocx,
  generatePaperExamVariants,
  type OmrPaperSize,
  type PaperExamExportConfig,
  type PaperLayoutMode,
} from '../../utils/paperExamDocxExporter';
import { ModalTourButton } from '../common/ModalTourButton';
import {
  MODAL_TOUR_IDS,
  PAPER_EXPORT_MODAL_STEPS,
} from '../../data/modalGuidedTours';

interface PaperExamExportModalProps {
  open: boolean;
  exam: Exam;
  course?: Course;
  allQuestions: Question[];
  onClose: () => void;
  onSuccessToast: (message: string) => void;
}

export const PaperExamExportModal: React.FC<PaperExamExportModalProps> = ({
  open,
  exam,
  course,
  allQuestions,
  onClose,
  onSuccessToast,
}) => {
  const [schoolName, setSchoolName] = useState('TRƯỜNG ĐẠI HỌC / SỞ GD&ĐT');
  const [departmentName, setDepartmentName] = useState('KHOA KINH TẾ / TỔ BỘ MÔN');
  const [examTitle, setExamTitle] = useState(exam.title || 'ĐỀ KIỂM TRA HỌC PHẦN');
  const [courseName, setCourseName] = useState(
    course ? `${course.code} — ${course.name}` : 'Học phần',
  );
  const [semester, setSemester] = useState(course?.semester || 'Học kỳ I');
  const [academicYear, setAcademicYear] = useState('2025 - 2026');
  const [durationMinutes, setDurationMinutes] = useState<number>(exam.durationMinutes || 45);
  const [allowMaterials, setAllowMaterials] = useState(false);
  const [codeCount, setCodeCount] = useState<number>(4);
  const [startingCode, setStartingCode] = useState<number>(101);
  const [layoutMode, setLayoutMode] = useState<PaperLayoutMode>('MOET_2025');
  const [includeAnswerKey, setIncludeAnswerKey] = useState(true);
  const [includeOmrSheet, setIncludeOmrSheet] = useState(true);
  const [omrPaperSize, setOmrPaperSize] = useState<OmrPaperSize>('A4');
  const [exporting, setExporting] = useState(false);
  const [errorMsg, setErrorMsg] = useState('');

  const previewVariants = useMemo(
    () =>
      generatePaperExamVariants(exam, allQuestions, {
        codeCount,
        startingCode,
        layoutMode,
      }),
    [exam, allQuestions, codeCount, startingCode, layoutMode],
  );

  if (!open) return null;

  const sampleVariant = previewVariants[0];
  const codesList = previewVariants.map((v) => v.code).join(', ');

  const handleExport = async () => {
    if (!sampleVariant || sampleVariant.items.length === 0) {
      setErrorMsg('Đề thi chưa có câu hỏi nào trong ngân hàng hoặc ma trận chương.');
      return;
    }
    setExporting(true);
    setErrorMsg('');
    try {
      const config: PaperExamExportConfig = {
        schoolName: schoolName.trim() || 'TRƯỜNG ĐẠI HỌC',
        departmentName: departmentName.trim() || 'KHOA CHUYÊN MÔN',
        examTitle: examTitle.trim() || exam.title,
        courseName: courseName.trim() || 'Học phần',
        semester: semester.trim(),
        academicYear: academicYear.trim() || '2025 - 2026',
        durationMinutes: Math.max(5, Number(durationMinutes) || 45),
        allowMaterials,
        codeCount,
        startingCode,
        layoutMode,
        includeAnswerKey,
        includeOmrSheet,
        omrPaperSize,
      };
      const result = await exportPaperExamDocx({
        exam,
        course,
        allQuestions,
        config,
      });
      onSuccessToast(
        `Đã xuất ${result.variants.length} mã đề (${codesList}) ra file ${result.fileName}`,
      );
      onClose();
    } catch (err) {
      setErrorMsg(err instanceof Error ? err.message : 'Không thể tạo file Word (.docx).');
    } finally {
      setExporting(false);
    }
  };

  return (
    <div className="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
      <div className="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-3xl max-h-[92vh] flex flex-col overflow-hidden">
        <div className="px-5 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/70">
          <div className="flex items-center gap-2.5">
            <div className="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center">
              <Printer className="w-4.5 h-4.5" />
            </div>
            <div>
              <h3 className="text-sm font-extrabold text-ink-900">
                Trộn &amp; Xuất Đề Thi Giấy Đa Mã (.docx) + Phiếu OMR
              </h3>
              <p className="text-[11px] text-ink-500">
                Dùng chung Ngân hàng câu hỏi &amp; Ma trận đề thi online — xuất 1 file Word sẵn sàng in ấn.
              </p>
            </div>
          </div>
          <div className="flex items-center gap-1.5 shrink-0">
            <ModalTourButton
              tourId={MODAL_TOUR_IDS.PAPER_EXPORT}
              steps={PAPER_EXPORT_MODAL_STEPS}
            />
            <button
              type="button"
              onClick={onClose}
              className="w-8 h-8 rounded-lg border border-slate-200 text-ink-500 hover:bg-slate-100 flex items-center justify-center"
            >
              <X className="w-4 h-4" />
            </button>
          </div>
        </div>

        <div className="p-5 overflow-y-auto space-y-4 text-xs">
          {errorMsg && (
            <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 font-semibold">
              {errorMsg}
            </div>
          )}

          {/* Live Summary Banner */}
          <div className="rounded-xl border border-brand-200 bg-brand-50/70 p-3.5 flex flex-wrap items-center justify-between gap-3">
            <div className="space-y-1">
              <div className="font-bold text-brand-900 flex items-center gap-1.5">
                <Shuffle className="w-3.5 h-3.5" />
                Dự kiến sinh {previewVariants.length} mã đề: <span className="font-mono">{codesList}</span>
              </div>
              <div className="text-[11px] text-brand-700">
                Mỗi mã đề gồm <b>{sampleVariant?.items.length ?? 0} câu</b> (Phần I Trắc nghiệm:{' '}
                <b>{sampleVariant?.part1Count ?? 0}</b> · Phần II Đúng/Sai:{' '}
                <b>{sampleVariant?.part2Count ?? 0}</b> · Phần III Tự luận/Điền số:{' '}
                <b>{sampleVariant?.part3Count ?? 0}</b>)
              </div>
            </div>
            <div className="flex items-center gap-1.5 text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg">
              <CheckCircle2 className="w-3.5 h-3.5" /> Tự động giữ phương án ghim cuối (pinLast)
            </div>
          </div>

          {/* Header info */}
          <div data-tour="paper-modal-config" className="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label className="block font-bold text-ink-700 mb-1">Tên Trường / Sở GD&amp;ĐT</label>
              <input
                value={schoolName}
                onChange={(e) => setSchoolName(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-200 focus:border-brand-500 focus:outline-none"
              />
            </div>
            <div>
              <label className="block font-bold text-ink-700 mb-1">Khoa / Bộ môn / Trường THPT</label>
              <input
                value={departmentName}
                onChange={(e) => setDepartmentName(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-200 focus:border-brand-500 focus:outline-none"
              />
            </div>
            <div>
              <label className="block font-bold text-ink-700 mb-1">Tên kỳ thi / Tiêu đề đề thi</label>
              <input
                value={examTitle}
                onChange={(e) => setExamTitle(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-200 focus:border-brand-500 focus:outline-none"
              />
            </div>
            <div>
              <label className="block font-bold text-ink-700 mb-1">Học phần / Môn học</label>
              <input
                value={courseName}
                onChange={(e) => setCourseName(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-200 focus:border-brand-500 focus:outline-none"
              />
            </div>
          </div>

          <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div>
              <label className="block font-bold text-ink-700 mb-1">Học kỳ</label>
              <input
                value={semester}
                onChange={(e) => setSemester(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-200"
              />
            </div>
            <div>
              <label className="block font-bold text-ink-700 mb-1">Năm học</label>
              <input
                value={academicYear}
                onChange={(e) => setAcademicYear(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-200"
              />
            </div>
            <div>
              <label className="block font-bold text-ink-700 mb-1">Thời gian (phút)</label>
              <input
                type="number"
                min={5}
                max={300}
                value={durationMinutes}
                onChange={(e) => setDurationMinutes(Number(e.target.value))}
                className="w-full h-9 px-3 rounded-xl border border-slate-200"
              />
            </div>
            <div>
              <label className="block font-bold text-ink-700 mb-1">Mã đề bắt đầu</label>
              <input
                type="number"
                min={1}
                max={999}
                value={startingCode}
                onChange={(e) => setStartingCode(Number(e.target.value))}
                className="w-full h-9 px-3 rounded-xl border border-slate-200 font-mono"
              />
            </div>
          </div>

          {/* Code count & Layout mode */}
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
            <div className="p-3 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2">
              <div className="font-bold text-ink-800">Số lượng mã đề cần trộn</div>
              <div className="grid grid-cols-4 gap-2">
                {[2, 4, 6, 8].map((n) => (
                  <button
                    key={n}
                    type="button"
                    onClick={() => setCodeCount(n)}
                    className={`h-8 rounded-lg font-bold border transition ${
                      codeCount === n
                        ? 'bg-brand-600 text-white border-brand-600'
                        : 'bg-white text-ink-700 border-slate-200 hover:border-brand-300'
                    }`}
                  >
                    {n} mã đề
                  </button>
                ))}
              </div>
            </div>

            <div className="p-3 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2">
              <div className="font-bold text-ink-800">Cấu trúc trình bày đề thi</div>
              <div className="grid grid-cols-2 gap-2">
                <button
                  type="button"
                  onClick={() => setLayoutMode('MOET_2025')}
                  className={`h-8 px-2 rounded-lg font-bold border text-[11px] transition ${
                    layoutMode === 'MOET_2025'
                      ? 'bg-brand-600 text-white border-brand-600'
                      : 'bg-white text-ink-700 border-slate-200'
                  }`}
                >
                  Chuẩn Bộ GD 2025+ (3 Phần)
                </button>
                <button
                  type="button"
                  onClick={() => setLayoutMode('STANDARD')}
                  className={`h-8 px-2 rounded-lg font-bold border text-[11px] transition ${
                    layoutMode === 'STANDARD'
                      ? 'bg-brand-600 text-white border-brand-600'
                      : 'bg-white text-ink-700 border-slate-200'
                  }`}
                >
                  Trộn nối tiếp theo đề
                </button>
              </div>
            </div>
          </div>

          {/* Toggles */}
          <div className="p-3.5 rounded-xl border border-slate-200 space-y-2.5">
            <label className="flex items-center gap-2 cursor-pointer">
              <input
                type="checkbox"
                checked={allowMaterials}
                onChange={(e) => setAllowMaterials(e.target.checked)}
                className="rounded border-slate-300"
              />
              <span className="font-semibold text-ink-800">
                Cho phép thí sinh sử dụng tài liệu trong phòng thi
              </span>
            </label>
            <label className="flex items-center gap-2 cursor-pointer">
              <input
                type="checkbox"
                checked={includeAnswerKey}
                onChange={(e) => setIncludeAnswerKey(e.target.checked)}
                className="rounded border-slate-300"
              />
              <span className="font-semibold text-ink-800">
                Kèm trang Bảng Đáp Án Tổng Hợp cho toàn bộ mã đề (dạng ma trận)
              </span>
            </label>
            <div className="flex flex-wrap items-center justify-between gap-2">
              <label className="flex items-center gap-2 cursor-pointer">
                <input
                  type="checkbox"
                  checked={includeOmrSheet}
                  onChange={(e) => setIncludeOmrSheet(e.target.checked)}
                  className="rounded border-slate-300"
                />
                <span className="font-semibold text-ink-800 flex items-center gap-1.5">
                  <QrCode className="w-3.5 h-3.5 text-brand-600" />
                  Kèm Phiếu Tô Trắc Nghiệm chuẩn OMR (có 4 ô định vị góc + QR)
                </span>
              </label>
              {includeOmrSheet && (
                <div className="flex items-center gap-1.5">
                  <span className="text-[11px] text-ink-500 font-semibold">Khổ phiếu:</span>
                  {(['A4', 'A5'] as OmrPaperSize[]).map((sz) => (
                    <button
                      key={sz}
                      type="button"
                      onClick={() => setOmrPaperSize(sz)}
                      className={`px-2.5 py-1 rounded-lg text-[11px] font-bold border ${
                        omrPaperSize === sz
                          ? 'bg-slate-900 text-white border-slate-900'
                          : 'bg-white text-ink-600 border-slate-200'
                      }`}
                    >
                      {sz}
                    </button>
                  ))}
                </div>
              )}
            </div>
          </div>
        </div>

        <div className="px-5 py-3.5 border-t border-slate-200 bg-slate-50 flex items-center justify-end gap-2.5">
          <button
            type="button"
            onClick={onClose}
            className="h-9 px-4 rounded-xl border border-slate-200 bg-white text-ink-700 text-xs font-bold hover:bg-slate-100"
          >
            Đóng
          </button>
          <button
            type="button"
            data-tour="paper-modal-export"
            disabled={exporting}
            onClick={handleExport}
            className="h-9 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-2 disabled:opacity-50"
          >
            {exporting ? (
              <>
                <Loader2 className="w-4 h-4 animate-spin" /> Đang tạo file Word...
              </>
            ) : (
              <>
                <FileText className="w-4 h-4" /> Xuất file Word (.docx)
              </>
            )}
          </button>
        </div>
      </div>
    </div>
  );
};

export default PaperExamExportModal;

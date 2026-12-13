import React, { useMemo, useState } from 'react';
import { CheckCircle2, FileText, Loader2, Printer, QrCode, Shuffle, X } from 'lucide-react';
import { useTranslation } from '../../i18n';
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
  const { tx } = useTranslation();
  const [schoolName, setSchoolName] = useState(() =>
    tx({
      vi: 'TRƯỜNG ĐẠI HỌC / SỞ GD&ĐT',
      en: 'UNIVERSITY / DEPARTMENT OF EDUCATION',
      zh: '大学 / 教育部门',
    }),
  );
  const [departmentName, setDepartmentName] = useState(() =>
    tx({
      vi: 'KHOA KINH TẾ / TỔ BỘ MÔN',
      en: 'FACULTY OF ECONOMICS / DEPARTMENT',
      zh: '经济学院 / 教研室',
    }),
  );
  const [examTitle, setExamTitle] = useState(
    exam.title ||
      tx({
        vi: 'ĐỀ KIỂM TRA HỌC PHẦN',
        en: 'COURSE EXAMINATION PAPER',
        zh: '课程考试试卷',
      }),
  );
  const [courseName, setCourseName] = useState(
    course
      ? `${course.code} — ${course.name}`
      : tx({ vi: 'Học phần', en: 'Course', zh: '课程' }),
  );
  const [semester, setSemester] = useState(
    course?.semester || tx({ vi: 'Học kỳ I', en: 'Semester 1', zh: '第一学期' }),
  );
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
      setErrorMsg(
        tx({
          vi: 'Đề thi chưa có câu hỏi nào trong ngân hàng hoặc ma trận chương.',
          en: 'This exam has no questions in the question bank or chapter matrix yet.',
          zh: '该试卷题库或章节矩阵中尚无题目。',
        }),
      );
      return;
    }
    setExporting(true);
    setErrorMsg('');
    try {
      const config: PaperExamExportConfig = {
        schoolName: schoolName.trim() || tx({ vi: 'TRƯỜNG ĐẠI HỌC', en: 'UNIVERSITY', zh: '大学' }),
        departmentName:
          departmentName.trim() || tx({ vi: 'KHOA CHUYÊN MÔN', en: 'DEPARTMENT', zh: '院系教研室' }),
        examTitle: examTitle.trim() || exam.title,
        courseName: courseName.trim() || tx({ vi: 'Học phần', en: 'Course', zh: '课程' }),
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
        tx({
          vi: `Đã xuất ${result.variants.length} mã đề (${codesList}) ra file ${result.fileName}`,
          en: `Exported ${result.variants.length} exam versions (${codesList}) to ${result.fileName}`,
          zh: `已导出 ${result.variants.length} 套试卷代码（${codesList}）至文件 ${result.fileName}`,
        }),
      );
      onClose();
    } catch (err) {
      setErrorMsg(
        err instanceof Error
          ? err.message
          : tx({
              vi: 'Không thể tạo file Word (.docx).',
              en: 'Could not generate Word (.docx) file.',
              zh: '无法生成 Word (.docx) 文件。',
            }),
      );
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
                {tx({
                  vi: 'Trộn & Xuất Đề Thi Giấy Đa Mã (.docx) + Phiếu OMR',
                  en: 'Shuffle & Export Multi-Code Paper Exams (.docx) + OMR Sheet',
                  zh: '混排并导出多套纸质试卷 (.docx) + OMR 答题卡',
                })}
              </h3>
              <p className="text-[11px] text-ink-500">
                {tx({
                  vi: 'Dùng chung Ngân hàng câu hỏi & Ma trận đề thi online — xuất 1 file Word sẵn sàng in ấn.',
                  en: 'Uses your existing Question Bank & online blueprint — exports one print-ready Word document.',
                  zh: '复用线上题库与组卷蓝图 — 一键导出可打印的 Word 试卷文件。',
                })}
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
                {tx({
                  vi: `Dự kiến sinh ${previewVariants.length} mã đề:`,
                  en: `Will generate ${previewVariants.length} paper codes:`,
                  zh: `预计生成 ${previewVariants.length} 套试卷代码：`,
                })}{' '}
                <span className="font-mono">{codesList}</span>
              </div>
              <div className="text-[11px] text-brand-700">
                {tx({
                  vi: 'Mỗi mã đề gồm',
                  en: 'Each version includes',
                  zh: '每套包含',
                })}{' '}
                <b>
                  {sampleVariant?.items.length ?? 0} {tx({ vi: 'câu', en: 'items', zh: '题' })}
                </b>{' '}
                (
                {tx({ vi: 'Phần I Trắc nghiệm:', en: 'Part I MCQ:', zh: '第一部分 单选：' })}{' '}
                <b>{sampleVariant?.part1Count ?? 0}</b> ·{' '}
                {tx({ vi: 'Phần II Đúng/Sai:', en: 'Part II True/False:', zh: '第二部分 判断：' })}{' '}
                <b>{sampleVariant?.part2Count ?? 0}</b> ·{' '}
                {tx({
                  vi: 'Phần III Tự luận/Điền số:',
                  en: 'Part III Short/Num:',
                  zh: '第三部分 填空/简答：',
                })}{' '}
                <b>{sampleVariant?.part3Count ?? 0}</b>)
              </div>
            </div>
            <div className="flex items-center gap-1.5 text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg">
              <CheckCircle2 className="w-3.5 h-3.5" />{' '}
              {tx({
                vi: 'Tự động giữ phương án ghim cuối (pinLast)',
                en: 'Preserves pinned last options (pinLast)',
                zh: '自动锁定末尾选项 (pinLast)',
              })}
            </div>
          </div>

          {/* Header info */}
          <div data-tour="paper-modal-config" className="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label className="block font-bold text-ink-700 mb-1">
                {tx({
                  vi: 'Tên Trường / Sở GD&ĐT',
                  en: 'Institution / University Name',
                  zh: '学校 / 机构名称',
                })}
              </label>
              <input
                value={schoolName}
                onChange={(e) => setSchoolName(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-200 focus:border-brand-500 focus:outline-none"
              />
            </div>
            <div>
              <label className="block font-bold text-ink-700 mb-1">
                {tx({
                  vi: 'Khoa / Bộ môn / Trường THPT',
                  en: 'Faculty / Department',
                  zh: '学院 / 教研室',
                })}
              </label>
              <input
                value={departmentName}
                onChange={(e) => setDepartmentName(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-200 focus:border-brand-500 focus:outline-none"
              />
            </div>
            <div>
              <label className="block font-bold text-ink-700 mb-1">
                {tx({
                  vi: 'Tên kỳ thi / Tiêu đề đề thi',
                  en: 'Exam Title / Header',
                  zh: '考试名称 / 试卷标题',
                })}
              </label>
              <input
                value={examTitle}
                onChange={(e) => setExamTitle(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-200 focus:border-brand-500 focus:outline-none"
              />
            </div>
            <div>
              <label className="block font-bold text-ink-700 mb-1">
                {tx({ vi: 'Học phần / Môn học', en: 'Course / Subject', zh: '课程 / 科目' })}
              </label>
              <input
                value={courseName}
                onChange={(e) => setCourseName(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-200 focus:border-brand-500 focus:outline-none"
              />
            </div>
          </div>

          <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div>
              <label className="block font-bold text-ink-700 mb-1">
                {tx({ vi: 'Học kỳ', en: 'Semester', zh: '学期' })}
              </label>
              <input
                value={semester}
                onChange={(e) => setSemester(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-200"
              />
            </div>
            <div>
              <label className="block font-bold text-ink-700 mb-1">
                {tx({ vi: 'Năm học', en: 'Academic Year', zh: '学年' })}
              </label>
              <input
                value={academicYear}
                onChange={(e) => setAcademicYear(e.target.value)}
                className="w-full h-9 px-3 rounded-xl border border-slate-200"
              />
            </div>
            <div>
              <label className="block font-bold text-ink-700 mb-1">
                {tx({ vi: 'Thời gian (phút)', en: 'Duration (mins)', zh: '考试时长（分钟）' })}
              </label>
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
              <label className="block font-bold text-ink-700 mb-1">
                {tx({ vi: 'Mã đề bắt đầu', en: 'Starting Code', zh: '起始试卷码' })}
              </label>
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
              <div className="font-bold text-ink-800">
                {tx({
                  vi: 'Số lượng mã đề cần trộn',
                  en: 'Number of Exam Variants',
                  zh: '混排试卷份数',
                })}
              </div>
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
                    {n} {tx({ vi: 'mã đề', en: 'codes', zh: '套' })}
                  </button>
                ))}
              </div>
            </div>

            <div className="p-3 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2">
              <div className="font-bold text-ink-800">
                {tx({
                  vi: 'Cấu trúc trình bày đề thi',
                  en: 'Paper Layout Structure',
                  zh: '试卷排版结构',
                })}
              </div>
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
                  {tx({
                    vi: 'Chuẩn Bộ GD 2025+ (3 Phần)',
                    en: 'MOET 2025+ Standard (3 Parts)',
                    zh: '2025+ 标准分卷（3部分）',
                  })}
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
                  {tx({
                    vi: 'Trộn nối tiếp theo đề',
                    en: 'Sequential Mix',
                    zh: '顺序混排',
                  })}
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
                {tx({
                  vi: 'Cho phép thí sinh sử dụng tài liệu trong phòng thi',
                  en: 'Allow reference materials (open book)',
                  zh: '允许考生在考场查阅参考资料',
                })}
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
                {tx({
                  vi: 'Kèm trang Bảng Đáp Án Tổng Hợp cho toàn bộ mã đề (dạng ma trận)',
                  en: 'Include consolidated Answer Key matrix for all codes',
                  zh: '附带全部试卷代码的综合答案矩阵页',
                })}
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
                  {tx({
                    vi: 'Kèm Phiếu Tô Trắc Nghiệm chuẩn OMR (có 4 ô định vị góc + QR)',
                    en: 'Include OMR Bubble Answer Sheet (corner fiducials + QR)',
                    zh: '附带 OMR 机读涂卡答题纸（含四角定位标 + 二维码）',
                  })}
                </span>
              </label>
              {includeOmrSheet && (
                <div className="flex items-center gap-1.5">
                  <span className="text-[11px] text-ink-500 font-semibold">
                    {tx({ vi: 'Khổ phiếu:', en: 'Paper size:', zh: '纸张规格：' })}
                  </span>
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
            {tx({ vi: 'Đóng', en: 'Close', zh: '关闭' })}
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
                <Loader2 className="w-4 h-4 animate-spin" />{' '}
                {tx({ vi: 'Đang tạo file Word...', en: 'Building Word file...', zh: '正在生成 Word 文件...' })}
              </>
            ) : (
              <>
                <FileText className="w-4 h-4" />{' '}
                {tx({
                  vi: 'Xuất file Word (.docx)',
                  en: 'Export Word (.docx)',
                  zh: '导出 Word (.docx)',
                })}
              </>
            )}
          </button>
        </div>
      </div>
    </div>
  );
};

export default PaperExamExportModal;

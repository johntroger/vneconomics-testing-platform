import React, { useMemo, useRef, useState } from 'react';
import {
  AlertTriangle,
  CheckCircle2,
  ClipboardPaste,
  Download,
  FileSpreadsheet,
  FileText,
  Upload,
  X,
} from 'lucide-react';
import type { Course, Question, QuestionType } from '../../types/exam';
import { useTranslation } from '../../i18n';
import { InfoHint } from '../common/InfoHint';
import { ModalTourButton } from '../common/ModalTourButton';
import {
  EXCEL_BANK_MODAL_STEPS,
  MODAL_TOUR_IDS,
} from '../../data/modalGuidedTours';
import {
  ALL_QUESTION_TYPES,
  downloadQuestionBankTemplateXlsx,
  exportCourseQuestionsToXlsx,
  parseExcelFileToQuestions,
  parsePastedTableToQuestions,
  type ParsedQuestionRow,
} from '../../utils/excelQuestionBank';
import {
  parseDocxFileToQuestions,
  parseSmartQuestionText,
} from '../../utils/wordQuestionParser';

type ImportSourceTab = 'FILE' | 'PASTE' | 'WORD';
type ImportMode = 'UPSERT' | 'APPEND' | 'REPLACE_COURSE';

const TEMPLATE_TYPE_OPTIONS: {
  type: QuestionType;
  label: { vi: string; en: string; zh: string };
  hint: { vi: string; en: string; zh: string };
}[] = [
  {
    type: 'SINGLE_CHOICE',
    label: { vi: 'Trắc nghiệm 4 PA', en: '4-Option MCQ', zh: '四选一单选题' },
    hint: { vi: '1 đáp án đúng A/B/C/D', en: '1 correct answer A/B/C/D', zh: 'A/B/C/D 唯一正确答案' },
  },
  {
    type: 'MULTI_CHOICE',
    label: { vi: 'Nhiều đáp án', en: 'Multiple Choice', zh: '多项选择题' },
    hint: { vi: 'Chọn nhiều ý đúng', en: 'Select multiple correct options', zh: '可选择多个正确答案' },
  },
  {
    type: 'TRUE_FALSE',
    label: { vi: 'Đúng / Sai', en: 'True / False', zh: '判断题' },
    hint: { vi: 'Các mệnh đề Đúng / Sai (D, S)', en: 'True / False statements (T, F)', zh: '对 / 错子命题 (D, S)' },
  },
  {
    type: 'NUMERICAL',
    label: { vi: 'Tính toán số', en: 'Numerical', zh: '数值计算题' },
    hint: { vi: 'Hỗ trợ biến động {a}', en: 'Supports dynamic var {a}', zh: '支持动态变量 {a}' },
  },
  {
    type: 'ESSAY',
    label: { vi: 'Tự luận ngắn', en: 'Short Essay', zh: '简答题' },
    hint: { vi: 'Kèm rubric từ khóa', en: 'Includes keyword rubric', zh: '附关键词评分标准' },
  },
];

interface ExcelQuestionBankModalProps {
  open: boolean;
  onClose: () => void;
  course: Course;
  courseQuestions: Question[];
  examTitle?: string;
  selectedTemplateTypes?: QuestionType[];
  onChangeSelectedTemplateTypes?: (types: QuestionType[]) => void;
  onConfirmImport: (
    questions: Question[],
    options: { mode: ImportMode; syncChapters: boolean },
  ) => void;
}

export const ExcelQuestionBankModal: React.FC<ExcelQuestionBankModalProps> = ({
  open,
  onClose,
  course,
  courseQuestions,
  examTitle,
  selectedTemplateTypes: controlledTemplateTypes,
  onChangeSelectedTemplateTypes,
  onConfirmImport,
}) => {
  const { tx } = useTranslation();
  const fileInputRef = useRef<HTMLInputElement | null>(null);
  const wordFileInputRef = useRef<HTMLInputElement | null>(null);
  const [sourceTab, setSourceTab] = useState<ImportSourceTab>('FILE');
  const [importMode, setImportMode] = useState<ImportMode>('UPSERT');
  const [syncChapters, setSyncChapters] = useState(true);
  const [pasteText, setPasteText] = useState('');
  const [wordText, setWordText] = useState('');
  const [wordChapter, setWordChapter] = useState('');
  const [fileName, setFileName] = useState('');
  const [dragging, setDragging] = useState(false);
  const [parsing, setParsing] = useState(false);
  const [parseError, setParseError] = useState('');
  const [rows, setRows] = useState<ParsedQuestionRow[]>([]);
  const [onlyShowErrors, setOnlyShowErrors] = useState(false);
  const [internalTemplateTypes, setInternalTemplateTypes] = useState<QuestionType[]>([]);

  const selectedTemplateTypes =
    controlledTemplateTypes !== undefined
      ? controlledTemplateTypes
      : internalTemplateTypes;

  const updateSelectedTemplateTypes = (next: QuestionType[]) => {
    if (onChangeSelectedTemplateTypes) {
      onChangeSelectedTemplateTypes(next);
    }
    if (controlledTemplateTypes === undefined) {
      setInternalTemplateTypes(next);
    }
  };

  const effectiveTemplateTypes = useMemo<QuestionType[]>(
    () =>
      selectedTemplateTypes.length > 0
        ? selectedTemplateTypes
        : ['SINGLE_CHOICE'],
    [selectedTemplateTypes],
  );

  const isDefaultFourOptionOnly =
    effectiveTemplateTypes.length === 1 &&
    effectiveTemplateTypes[0] === 'SINGLE_CHOICE';

  const toggleTemplateType = (type: QuestionType) => {
    const next = selectedTemplateTypes.includes(type)
      ? selectedTemplateTypes.filter((item) => item !== type)
      : [...selectedTemplateTypes, type];
    updateSelectedTemplateTypes(next);
  };

  const existingChapters = useMemo(
    () => Array.from(new Set(courseQuestions.map((q) => q.chapterCategory))),
    [courseQuestions],
  );

  const validQuestions = useMemo(
    () =>
      rows
        .filter((r): r is ParsedQuestionRow & { question: Question } => r.status === 'VALID' && Boolean(r.question))
        .map((r) => r.question),
    [rows],
  );
  const errorCount = useMemo(
    () => rows.filter((r) => r.status === 'ERROR').length,
    [rows],
  );
  const displayedRows = useMemo(
    () => (onlyShowErrors ? rows.filter((r) => r.status === 'ERROR') : rows),
    [onlyShowErrors, rows],
  );

  if (!open) return null;

  const handleFilePicked = async (file: File) => {
    setParseError('');
    setParsing(true);
    setFileName(file.name);
    try {
      const parsed = await parseExcelFileToQuestions(file, course.id);
      if (parsed.length === 0) {
        setParseError(
          tx({
            vi: 'Không tìm thấy dòng dữ liệu câu hỏi nào trong file Excel này.',
            en: 'No question rows were found in this Excel file.',
            zh: '未在此 Excel 文件中找到任何题目数据行。',
          }),
        );
      }
      setRows(parsed);
    } catch (err) {
      setParseError(
        err instanceof Error
          ? tx({
              vi: `Không đọc được tệp: ${err.message}`,
              en: `Unable to read file: ${err.message}`,
              zh: `无法读取文件：${err.message}`,
            })
          : tx({
              vi: 'Không thể đọc tệp Excel. Hãy kiểm tra đúng định dạng .xlsx/.xls/.csv.',
              en: 'Unable to read Excel file. Please verify .xlsx/.xls/.csv format.',
              zh: '无法读取 Excel 文件，请检查 .xlsx/.xls/.csv 格式是否正确。',
            }),
      );
      setRows([]);
    } finally {
      setParsing(false);
    }
  };

  const handleParsePaste = () => {
    setParseError('');
    setFileName(
      tx({
        vi: 'Dữ liệu dán từ bảng tính',
        en: 'Pasted spreadsheet data',
        zh: '从电子表格粘贴的数据',
      }),
    );
    const parsed = parsePastedTableToQuestions(pasteText, course.id);
    if (parsed.length === 0) {
      setParseError(
        tx({
          vi: 'Chưa phát hiện dòng hợp lệ. Hãy copy cả hàng từ Excel (Ctrl+C) rồi dán vào ô trên.',
          en: 'No valid rows detected. Copy full rows from Excel (Ctrl+C) and paste above.',
          zh: '未检测到有效数据行。请从 Excel 复制整行数据（Ctrl+C）并粘贴到上方输入框。',
        }),
      );
    }
    setRows(parsed);
  };

  const handleWordFilePicked = async (file: File) => {
    setParseError('');
    setParsing(true);
    setFileName(file.name);
    try {
      const { rows: parsed, extractedText } = await parseDocxFileToQuestions(file, {
        courseId: course.id,
        defaultChapter:
          wordChapter.trim() ||
          existingChapters[0] ||
          tx({ vi: 'Chương 1: Tổng quan', en: 'Chapter 1: Overview', zh: '第1章：概述' }),
      });
      setWordText(extractedText);
      if (parsed.length === 0) {
        setParseError(
          tx({
            vi: 'Không nhận diện được câu hỏi nào trong file Word. Hãy kiểm tra định dạng "Câu 1: ... A. ... B. ...".',
            en: 'No questions recognized in the Word file. Check format like "Question 1: ... A. ... B. ...".',
            zh: '未在 Word 文件中识别到任何题目。请检查格式是否符合“题号: ... A. ... B. ...”。',
          }),
        );
      }
      setRows(parsed as ParsedQuestionRow[]);
    } catch (err) {
      setParseError(
        err instanceof Error
          ? tx({
              vi: `Không đọc được file Word: ${err.message}`,
              en: `Unable to read Word file: ${err.message}`,
              zh: `无法读取 Word 文件：${err.message}`,
            })
          : tx({
              vi: 'Không thể đọc tệp .docx.',
              en: 'Unable to read .docx file.',
              zh: '无法读取 .docx 文件。',
            }),
      );
      setRows([]);
    } finally {
      setParsing(false);
    }
  };

  const handleParseWordText = () => {
    setParseError('');
    setFileName(
      tx({
        vi: 'Văn bản Word / AI',
        en: 'Word / AI Text',
        zh: 'Word / AI 文本',
      }),
    );
    const parsed = parseSmartQuestionText(wordText, {
      courseId: course.id,
      defaultChapter:
        wordChapter.trim() ||
        existingChapters[0] ||
        tx({ vi: 'Chương 1: Tổng quan', en: 'Chapter 1: Overview', zh: '第1章：概述' }),
    });
    if (parsed.length === 0) {
      setParseError(
        tx({
          vi: 'Chưa nhận diện được câu hỏi nào. Hãy đảm bảo mỗi câu có dạng "Câu 1: ..." và các phương án A. B. C. D.',
          en: 'No questions recognized. Ensure each item follows "Question 1: ..." with options A. B. C. D.',
          zh: '未识别到任何题目。请确保每题符合“第1题：...”及选项 A. B. C. D. 格式。',
        }),
      );
    }
    setRows(parsed as ParsedQuestionRow[]);
  };

  const handleConfirm = () => {
    if (validQuestions.length === 0) return;
    onConfirmImport(validQuestions, {
      mode: importMode,
      syncChapters,
    });
    setRows([]);
    setPasteText('');
    setFileName('');
    onClose();
  };

  return (
    <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-2.5 sm:p-5">
      <div className="bg-white w-full max-w-5xl max-h-[92dvh] rounded-2xl border border-slate-200 shadow-2xl flex flex-col overflow-hidden">
        {/* Modal Header */}
        <div className="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-200 flex items-center justify-between gap-2 bg-slate-50 shrink-0">
          <div className="flex items-center gap-2.5 sm:gap-3 min-w-0">
            <div className="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-support-600 text-white flex items-center justify-center shadow-xs shrink-0">
              <FileSpreadsheet className="w-5 h-5" />
            </div>
            <div className="min-w-0">
              <h2 className="text-sm sm:text-base font-extrabold text-ink-900 truncate">
                {tx({
                  vi: 'Nhập / Xuất Ngân hàng Đề thi bằng Excel (.xlsx)',
                  en: 'Import / Export Question Bank via Excel (.xlsx)',
                  zh: '通过 Excel (.xlsx) 导入 / 导出题库',
                })}
              </h2>
              <p className="text-xs text-ink-500 truncate">
                {tx({ vi: 'Học phần:', en: 'Course:', zh: '课程：' })}{' '}
                <strong className="text-ink-800">{course.code} — {course.name}</strong>{' '}
                ({tx({
                  vi: `đang có ${courseQuestions.length} câu`,
                  en: `${courseQuestions.length} existing questions`,
                  zh: `现有 ${courseQuestions.length} 题`,
                })})
              </p>
            </div>
          </div>
          <div className="flex items-center gap-1.5 shrink-0">
            <ModalTourButton
              tourId={MODAL_TOUR_IDS.EXCEL_BANK}
              steps={EXCEL_BANK_MODAL_STEPS}
            />
            <button
              type="button"
              onClick={onClose}
              className="p-2 rounded-xl hover:bg-slate-200 text-ink-600 shrink-0"
              aria-label={tx({ vi: 'Đóng cửa sổ Excel', en: 'Close Excel modal', zh: '关闭 Excel 窗口' })}
            >
              <X className="w-5 h-5" />
            </button>
          </div>
        </div>

        {/* Scrollable Body */}
        <div className="flex-1 overflow-y-auto p-4 sm:p-5 space-y-5">
          {/* Step 1: Download Template or Export Current Bank */}
          <div className="grid grid-cols-1 lg:grid-cols-[1.55fr_1fr] gap-3 items-stretch">
            <div data-tour="excel-modal-template" className="p-4 rounded-xl border border-brand-200 bg-brand-50/50 space-y-3">
              <div className="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div>
                  <p className="text-xs font-extrabold text-brand-900 flex items-center gap-1.5 flex-wrap">
                    <span>
                      {tx({
                        vi: 'Bước 1A: Chọn Loại Câu Hỏi & Tải File Mẫu Excel',
                        en: 'Step 1A: Choose Question Types & Download Excel Template',
                        zh: '第 1A 步：选择题型并下载 Excel 模板',
                      })}
                    </span>
                    <InfoHint
                      title={tx({
                        vi: 'Cách chọn file mẫu Excel đơn giản nhất',
                        en: 'Quickest Way to Pick an Excel Template',
                        zh: '快速选择 Excel 模板指南',
                      })}
                      text={tx({
                        vi: '• Nếu đề của thầy/cô chỉ có Trắc nghiệm 4 phương án (A, B, C, D), thầy/cô KHÔNG cần tick gì bên dưới — cứ bấm nút "Tải Mẫu 4 Đáp Án" để nhận bảng 10 cột cực gọn.\n• Chỉ tick thêm các ô ở dưới nếu đề có Tự luận ngắn, Điền số hay Đúng/Sai.',
                        en: '• If your exam only uses 4-option multiple choice (A, B, C, D), leave checkboxes unchecked and click "Download 4-Option Template" for a compact 10-column sheet.\n• Check extra boxes below only if you need Short Essay, Numerical, or True/False.',
                        zh: '• 如果试卷仅包含四选一单选题（A, B, C, D），无需勾选下方复选框，直接点击“下载四选项模板”即可获取精简的 10 列表格。\n• 仅当包含简答题、计算题或判断题时才需勾选对应题型。',
                      })}
                    />
                  </p>
                  <p className="text-[11px] text-ink-600 mt-0.5 leading-relaxed">
                    {isDefaultFourOptionOnly ? (
                      <>
                        {tx({ vi: 'Đang ở chế độ ', en: 'Currently in ', zh: '当前模式：' })}
                        <strong className="text-brand-800">
                          {tx({
                            vi: 'mặc định 4 phương án (10 cột gọn)',
                            en: 'default 4-option mode (10 compact columns)',
                            zh: '默认四选项模式（精简 10 列）',
                          })}
                        </strong>{' '}
                        {tx({
                          vi: '— có sẵn ô xổ xuống Chương, Độ khó, Điểm và Đáp án ',
                          en: '— includes dropdowns for Chapter, Difficulty, Points, and Answer ',
                          zh: '— 内置章节、难度、分值及答案下拉列表 ',
                        })}
                        <code className="px-1 py-0.5 rounded bg-white border border-brand-200 text-[10px] font-bold">
                          A/B/C/D
                        </code>
                        .
                      </>
                    ) : (
                      <>
                        {tx({ vi: 'Đã chọn ', en: 'Selected ', zh: '已选择 ' })}
                        <strong className="text-brand-800">
                          {tx({
                            vi: `${effectiveTemplateTypes.length} dạng câu hỏi`,
                            en: `${effectiveTemplateTypes.length} question types`,
                            zh: `${effectiveTemplateTypes.length} 种题型`,
                          })}
                        </strong>{' '}
                        {tx({
                          vi: '— file mẫu tự động hiển thị đúng các cột và ô xổ xuống tương ứng.',
                          en: '— the template automatically configures matching columns and dropdowns.',
                          zh: '— 模板将自动配置对应的列与下拉选项。',
                        })}
                      </>
                    )}
                  </p>
                </div>
                <button
                  type="button"
                  onClick={() =>
                    downloadQuestionBankTemplateXlsx(
                      course.code,
                      course.name,
                      existingChapters,
                      effectiveTemplateTypes,
                    )
                  }
                  className="shrink-0 px-3.5 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-xs"
                >
                  <Download className="w-4 h-4" />
                  {isDefaultFourOptionOnly
                    ? tx({ vi: 'Tải Mẫu 4 Đáp Án', en: 'Download 4-Option Template', zh: '下载四选项模板' })
                    : tx({ vi: 'Tải File Mẫu', en: 'Download Template', zh: '下载模板文件' })}
                </button>
              </div>

              <div className="pt-2 border-t border-brand-200/70 space-y-2">
                <div className="flex items-center justify-between flex-wrap gap-2">
                  <span className="text-[11px] font-bold text-ink-700">
                    {tx({
                      vi: 'Loại câu hỏi có trong ngân hàng đề ',
                      en: 'Question types included in bank ',
                      zh: '题库包含的题型 ',
                    })}
                    <span className="font-normal text-ink-500">
                      {tx({
                        vi: '(bỏ trống = mặc định chỉ Trắc nghiệm 4 phương án)',
                        en: '(unchecked = default 4-option MCQ only)',
                        zh: '（留空 = 默认仅四选一单选题）',
                      })}
                    </span>
                  </span>
                  <div className="flex items-center gap-2 text-[11px]">
                    <button
                      type="button"
                      onClick={() => updateSelectedTemplateTypes([])}
                      className={`font-bold transition ${
                        selectedTemplateTypes.length === 0
                          ? 'text-brand-700 underline'
                          : 'text-ink-500 hover:text-ink-800'
                      }`}
                    >
                      {tx({ vi: 'Mặc định (4 PA)', en: 'Default (4-Opt)', zh: '默认（四选一）' })}
                    </button>
                    <span className="text-slate-300">|</span>
                    <button
                      type="button"
                      onClick={() =>
                        updateSelectedTemplateTypes([...ALL_QUESTION_TYPES])
                      }
                      className={`font-bold transition ${
                        selectedTemplateTypes.length === ALL_QUESTION_TYPES.length
                          ? 'text-brand-700 underline'
                          : 'text-ink-500 hover:text-ink-800'
                      }`}
                    >
                      {tx({ vi: 'Chọn cả 5 loại', en: 'Select All 5', zh: '全选 5 种题型' })}
                    </button>
                  </div>
                </div>

                <div className="flex flex-wrap gap-1.5">
                  {TEMPLATE_TYPE_OPTIONS.map((option) => {
                    const active = selectedTemplateTypes.includes(option.type);
                    return (
                      <label
                        key={option.type}
                        title={tx(option.hint)}
                        className={`inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border text-[11px] font-bold cursor-pointer select-none transition ${
                          active
                            ? 'bg-white border-brand-500 text-brand-900 shadow-xs'
                            : 'bg-white text-ink-700 border-slate-200 hover:border-brand-300 hover:bg-brand-50/40'
                        }`}
                      >
                        <input
                          type="checkbox"
                          checked={active}
                          onChange={() => toggleTemplateType(option.type)}
                          className="w-4 h-4 accent-brand-600 rounded cursor-pointer"
                        />
                        <span>{tx(option.label)}</span>
                      </label>
                    );
                  })}
                </div>
              </div>
            </div>

            <div className="p-4 rounded-xl border border-support-200 bg-support-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div>
                <p className="text-xs font-extrabold text-support-900 flex items-center gap-1.5 flex-wrap">
                  <span>
                    {tx({
                      vi: 'Bước 1B: Xuất Kho Câu Hỏi Hiện Tại Để Sửa Hàng Loạt',
                      en: 'Step 1B: Export Current Question Bank for Bulk Editing',
                      zh: '第 1B 步：导出现有题库以批量修改',
                    })}
                  </span>
                  <InfoHint
                    title={tx({
                      vi: 'Tải về sửa hàng loạt trên Excel',
                      en: 'Download for Bulk Excel Editing',
                      zh: '导出至 Excel 批量修改',
                    })}
                    text={tx({
                      vi: '• Bấm nút này để tải toàn bộ câu hỏi đã lưu của học phần về máy dưới dạng Excel.\n• Thầy/cô có thể sửa chính tả, thay đáp án hoặc thêm câu mới trực tiếp trên Excel rồi nạp lại ở Bước 2 (giữ nguyên Mã câu ở cột đầu để máy tự cập nhật đè câu cũ).',
                      en: '• Download all saved course questions as an Excel workbook.\n• Edit wording, fix answer keys, or append new rows in Excel, then re-import in Step 2 (keep the Question ID in column 1 to update existing items).',
                      zh: '• 点击此按钮将当前课程全部已保存题目导出为 Excel 文件。\n• 可直接在 Excel 中修改文字、调整答案或新增题目，随后在第 2 步重新导入（保留首列题目 ID 即可自动覆盖更新原题）。',
                    })}
                  />
                </p>
                <p className="text-[11px] text-ink-600 mt-0.5 leading-relaxed">
                  {tx({
                    vi: `Xuất toàn bộ ${courseQuestions.length} câu kèm sẵn ô xổ xuống & Mã câu để sửa trên Excel rồi import cập nhật đè (Upsert).`,
                    en: `Export all ${courseQuestions.length} questions with dropdowns & IDs for Excel editing and Upsert re-import.`,
                    zh: `导出全部 ${courseQuestions.length} 道题目（含下拉列表与题目 ID），在 Excel 修改后可导入覆盖更新 (Upsert)。`,
                  })}
                </p>
              </div>
              <button
                type="button"
                disabled={courseQuestions.length === 0}
                onClick={() =>
                  exportCourseQuestionsToXlsx(
                    courseQuestions,
                    course.code,
                    course.name,
                    existingChapters,
                  )
                }
                className="shrink-0 px-3.5 py-2 rounded-xl bg-support-600 hover:bg-support-700 disabled:opacity-50 text-white text-xs font-bold flex items-center gap-1.5 shadow-xs"
              >
                <FileSpreadsheet className="w-4 h-4" />
                {tx({ vi: 'Xuất Kho .xlsx', en: 'Export Bank .xlsx', zh: '导出题库 .xlsx' })}
              </button>
            </div>
          </div>

          {/* Step 2: Upload Excel or Paste Rows */}
          <div className="space-y-3">
            <div className="flex items-center justify-between flex-wrap gap-2">
              <p className="text-xs font-extrabold text-ink-800 uppercase tracking-wider flex items-center gap-1.5 flex-wrap">
                <span>
                  {tx({
                    vi: 'Bước 2: Nạp File Excel Đã Điền Hoặc Dán Trực Tiếp',
                    en: 'Step 2: Upload Completed File or Paste Directly',
                    zh: '第 2 步：上传填写好的文件或直接粘贴',
                  })}
                </span>
                <InfoHint
                  title={tx({
                    vi: '2 cách đưa câu hỏi từ Excel vào web',
                    en: 'Ways to Import Questions',
                    zh: '题目导入方式说明',
                  })}
                  text={tx({
                    vi: '• Cách 1 (Chọn Tệp .xlsx / .csv): Lưu file Excel trên máy rồi kéo thả hoặc bấm chọn file để tải lên.\n• Cách 2 (Dán Từ Excel Ctrl+V): Mở Excel/Google Sheets, bôi đen các dòng câu hỏi -> bấm Ctrl+C -> bấm sang nút "Dán Từ Excel" bên cạnh rồi nhấn Ctrl+V. Không cần lưu file trung gian!',
                    en: '• Option 1 (Upload .xlsx / .csv): Save your Excel file and drag-and-drop or browse to upload.\n• Option 2 (Paste from Excel Ctrl+V): Highlight rows in Excel/Sheets -> Ctrl+C -> switch to "Paste from Excel" and press Ctrl+V directly.',
                    zh: '• 方式 1（选择 .xlsx / .csv 文件）：保存 Excel 文件后拖拽或点击上传。\n• 方式 2（从 Excel 粘贴 Ctrl+V）：在 Excel/Google Sheets 中选中题目行 -> Ctrl+C -> 切换到“从 Excel 粘贴”并直接 Ctrl+V，无需保存中间文件！',
                  })}
                />
              </p>
              <div data-tour="excel-modal-source-tabs" className="flex flex-wrap gap-1.5 bg-slate-100 p-1 rounded-xl text-xs">
                <button
                  type="button"
                  onClick={() => setSourceTab('FILE')}
                  className={`px-3 py-1.5 rounded-lg font-bold flex items-center gap-1.5 transition ${
                    sourceTab === 'FILE'
                      ? 'bg-white text-brand-700 shadow-xs'
                      : 'text-ink-600 hover:text-ink-900'
                  }`}
                >
                  <Upload className="w-3.5 h-3.5" />{' '}
                  {tx({ vi: 'Chọn Tệp .xlsx / .csv', en: 'Upload .xlsx / .csv', zh: '选择 .xlsx / .csv 文件' })}
                </button>
                <button
                  type="button"
                  onClick={() => setSourceTab('PASTE')}
                  className={`px-3 py-1.5 rounded-lg font-bold flex items-center gap-1.5 transition ${
                    sourceTab === 'PASTE'
                      ? 'bg-white text-brand-700 shadow-xs'
                      : 'text-ink-600 hover:text-ink-900'
                  }`}
                >
                  <ClipboardPaste className="w-3.5 h-3.5" />{' '}
                  {tx({ vi: 'Dán Từ Excel (Ctrl+V)', en: 'Paste from Excel (Ctrl+V)', zh: '从 Excel 粘贴 (Ctrl+V)' })}
                </button>
                <button
                  type="button"
                  onClick={() => setSourceTab('WORD')}
                  className={`px-3 py-1.5 rounded-lg font-bold flex items-center gap-1.5 transition ${
                    sourceTab === 'WORD'
                      ? 'bg-white text-indigo-700 shadow-xs'
                      : 'text-ink-600 hover:text-ink-900'
                  }`}
                >
                  <FileText className="w-3.5 h-3.5" />{' '}
                  {tx({ vi: 'Nhập Word (.docx / Văn bản)', en: 'Import Word (.docx / Text)', zh: '导入 Word (.docx / 文本)' })}
                </button>
              </div>
            </div>

            {sourceTab === 'FILE' ? (
              <div
                data-tour="excel-modal-dropzone"
                onDragOver={(e) => {
                  e.preventDefault();
                  setDragging(true);
                }}
                onDragLeave={() => setDragging(false)}
                onDrop={(e) => {
                  e.preventDefault();
                  setDragging(false);
                  const file = e.dataTransfer.files?.[0];
                  if (file) void handleFilePicked(file);
                }}
                onClick={() => fileInputRef.current?.click()}
                className={`cursor-pointer rounded-2xl border-2 border-dashed p-6 text-center transition ${
                  dragging
                    ? 'border-brand-500 bg-brand-50'
                    : 'border-slate-300 bg-slate-50/70 hover:border-brand-400 hover:bg-brand-50/30'
                }`}
              >
                <input
                  ref={fileInputRef}
                  type="file"
                  accept=".xlsx,.xls,.csv"
                  className="hidden"
                  onChange={(e) => {
                    const file = e.target.files?.[0];
                    if (file) {
                      void handleFilePicked(file);
                    }
                    e.target.value = '';
                  }}
                />
                <Upload className="w-8 h-8 mx-auto text-brand-600 mb-2" />
                <p className="text-sm font-bold text-ink-900">
                  {parsing
                    ? tx({
                        vi: 'Đang phân tích bảng Excel...',
                        en: 'Parsing Excel spreadsheet...',
                        zh: '正在解析 Excel 表格...',
                      })
                    : fileName
                      ? tx({
                          vi: `Đã chọn tệp: ${fileName} (Bấm để chọn tệp khác)`,
                          en: `Selected file: ${fileName} (Click to choose another)`,
                          zh: `已选择文件：${fileName}（点击重新选择）`,
                        })
                      : tx({
                          vi: 'Kéo thả file Excel (.xlsx, .xls, .csv) vào đây hoặc bấm để chọn tệp',
                          en: 'Drag & drop Excel (.xlsx, .xls, .csv) here or click to browse',
                          zh: '将 Excel (.xlsx, .xls, .csv) 文件拖放到此处或点击选择文件',
                        })}
                </p>
                <p className="text-xs text-ink-500 mt-1">
                  {tx({
                    vi: 'Hệ thống tự động đọc sheet ',
                    en: 'Automatically reads the ',
                    zh: '系统将自动读取工作表 ',
                  })}
                  <code className="font-mono font-bold">CAU_HOI_NHAP</code>{' '}
                  {tx({
                    vi: 'và kiểm tra lỗi từng dòng trước khi lưu.',
                    en: 'sheet and validates each row before saving.',
                    zh: '并在保存前逐行校验格式错误。',
                  })}
                </p>
              </div>
            ) : (
              <div className="space-y-2 p-4 rounded-xl border border-slate-200 bg-slate-50">
                <p className="text-xs text-ink-600">
                  {tx({
                    vi: 'Bôi đen các dòng dữ liệu trong Excel (theo mẫu 10 cột mặc định hoặc mẫu tùy chọn, có thể copy kèm dòng tiêu đề), bấm ',
                    en: 'Select data rows in Excel (10-column default or custom template, header optional), press ',
                    zh: '在 Excel 中选中数据行（默认 10 列或自定义模板，可带表头复制），按下 ',
                  })}
                  <kbd className="px-1.5 py-0.5 rounded bg-white border font-mono text-[10px]">Ctrl+C</kbd>{' '}
                  {tx({
                    vi: 'rồi dán vào khung dưới:',
                    en: 'then paste into the box below:',
                    zh: '然后粘贴到下方输入框：',
                  })}
                </p>
                <textarea
                  rows={5}
                  value={pasteText}
                  onChange={(e) => setPasteText(e.target.value)}
                  placeholder={tx({
                    vi: '\tChương 1: Cung - Cầu\tDE\t1\tKhi giá tăng lượng cầu giảm gọi là gì?\tLuật cầu\tLuật cung\tĐộ co giãn\tCân bằng\tA',
                    en: '\tChapter 1: Supply & Demand\tEASY\t1\tWhat describes lower quantity demanded when price rises?\tLaw of demand\tLaw of supply\tElasticity\tEquilibrium\tA',
                    zh: '\t第1章：供求关系\tEASY\t1\t价格上升导致需求量减少称为什么规律？\t需求规律\t供给规律\t弹性\t均衡\tA',
                  })}
                  className="w-full p-3 rounded-xl border border-slate-300 bg-white font-mono text-[11px]"
                />
                <div className="flex justify-end">
                  <button
                    type="button"
                    disabled={!pasteText.trim()}
                    onClick={handleParsePaste}
                    className="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-50 text-white text-xs font-bold"
                  >
                    {tx({
                      vi: 'Phân tích & Kiểm tra Dữ liệu',
                      en: 'Parse & Validate Rows',
                      zh: '解析并校验数据',
                    })}
                  </button>
                </div>
              </div>
            )}

            {sourceTab === 'WORD' && (
              <div className="space-y-3 p-4 rounded-xl border border-indigo-200 bg-indigo-50/40">
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <div className="text-xs text-ink-700">
                    <span className="font-bold text-indigo-900">
                      {tx({
                        vi: 'Hỗ trợ file Word (.docx) hoặc văn bản dán từ Word / PDF / ChatGPT.',
                        en: 'Supports Word (.docx) files or text pasted from Word / PDF / ChatGPT.',
                        zh: '支持 Word (.docx) 文件或从 Word / PDF / ChatGPT 粘贴的文本。',
                      })}
                    </span>
                    <p className="text-[11px] text-ink-500 mt-0.5">
                      {tx({
                        vi: 'Tự động nhận đáp án có dấu ',
                        en: 'Auto-detects answers marked with ',
                        zh: '自动识别带有 ',
                      })}
                      <code className="font-mono font-bold">*A.</code>
                      {tx({
                        vi: ', gạch chân/tô màu trong .docx, ảnh đồ thị nhúng, công thức ',
                        en: ', underline/highlight in .docx, embedded diagrams, ',
                        zh: ' 标记、.docx 中的下划线/高亮答案、内嵌图表、',
                      })}
                      <code className="font-mono">$...$</code>
                      {tx({ vi: ', thẻ ', en: ' math, tags ', zh: ' 公式、标签 ', })}
                      <code className="font-mono">[CLO1]</code>,{' '}
                      <code className="font-mono">{tx({ vi: '[Vận dụng]', en: '[Apply]', zh: '[Apply]' })}</code>{' '}
                      {tx({ vi: 'và dòng ', en: 'and ', zh: '以及 ', })}
                      <code className="font-mono">{tx({ vi: 'Lời giải:', en: 'Explanation:', zh: '解析：' })}</code>.
                    </p>
                  </div>
                  <div>
                    <input
                      ref={wordFileInputRef}
                      type="file"
                      accept=".docx"
                      className="hidden"
                      onChange={(e) => {
                        const f = e.target.files?.[0];
                        if (f) void handleWordFilePicked(f);
                        e.target.value = '';
                      }}
                    />
                    <button
                      type="button"
                      onClick={() => wordFileInputRef.current?.click()}
                      className="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-xs"
                    >
                      <Upload className="w-3.5 h-3.5" />{' '}
                      {tx({ vi: 'Chọn file Word (.docx)', en: 'Choose Word File (.docx)', zh: '选择 Word 文件 (.docx)' })}
                    </button>
                  </div>
                </div>
                <div className="flex flex-wrap items-center gap-2">
                  <label className="text-[11px] font-bold text-ink-700">
                    {tx({ vi: 'Chương mặc định:', en: 'Default Chapter:', zh: '默认章节：' })}
                  </label>
                  <input
                    type="text"
                    value={wordChapter}
                    onChange={(e) => setWordChapter(e.target.value)}
                    placeholder={
                      existingChapters[0] ||
                      tx({ vi: 'Chương 1: Tổng quan', en: 'Chapter 1: Overview', zh: '第1章：概述' })
                    }
                    className="flex-1 min-w-[200px] h-8 px-2.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold"
                  />
                </div>
                <textarea
                  rows={6}
                  value={wordText}
                  onChange={(e) => setWordText(e.target.value)}
                  placeholder={tx({
                    vi: 'Câu 1: [CLO1] [Vận dụng] Khi giá $P$ tăng làm lượng cầu $Q_d$ giảm theo quy luật nào?\n*A. Quy luật cầu\nB. Quy luật cung\nC. Hiệu ứng thu nhập tăng\nD. Cả B và C\nLời giải: Theo quy luật cầu, giá và lượng cầu có quan hệ nghịch biến.',
                    en: 'Question 1: [CLO1] [Apply] When price $P$ rises and quantity demanded $Q_d$ falls, which law applies?\n*A. Law of demand\nB. Law of supply\nC. Positive income effect\nD. Both B and C\nExplanation: Price and quantity demanded move inversely under the law of demand.',
                    zh: '第1题：[CLO1] [应用] 当价格 $P$ 上涨导致需求量 $Q_d$ 下降时，体现了什么规律？\n*A. 需求规律\nB. 供给规律\nC. 正向收入效应\nD. B 和 C 均正确\n解析：根据需求规律，价格与需求量呈反向变动关系。',
                  })}
                  className="w-full p-3 rounded-xl border border-slate-300 bg-white font-mono text-[11px]"
                />
                <div className="flex justify-end">
                  <button
                    type="button"
                    disabled={!wordText.trim() || parsing}
                    onClick={handleParseWordText}
                    className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-xs font-bold"
                  >
                    {parsing
                      ? tx({ vi: 'Đang phân tích .docx...', en: 'Parsing .docx...', zh: '正在解析 .docx...' })
                      : tx({ vi: 'Phân tích văn bản Word', en: 'Parse Word Text', zh: '解析 Word 文本' })}
                  </button>
                </div>
              </div>
            )}

            {parseError && (
              <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700 flex items-center gap-2">
                <AlertTriangle className="w-4 h-4 shrink-0" />
                <span>{parseError}</span>
              </div>
            )}
          </div>

          {/* Step 3: Import Behavior Options */}
          <div className="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3 text-xs">
            <p className="font-extrabold text-ink-800 uppercase tracking-wider flex items-center gap-1.5 flex-wrap">
              <span>
                {tx({
                  vi: 'Bước 3: Chế độ Nạp vào Kho & Đồng bộ Ma trận',
                  en: 'Step 3: Import Mode & Blueprint Sync',
                  zh: '第 3 步：入库模式与考试蓝图同步',
                })}
              </span>
              <InfoHint
                title={tx({
                  vi: 'Chọn cách xử lý câu hỏi cũ khi nạp',
                  en: 'How Existing Questions Are Handled',
                  zh: '已有题目的处理方式说明',
                })}
                text={tx({
                  vi: '• Cập nhật & Thêm mới (Khuyên dùng): Giữ nguyên kho hiện có; câu nào trùng Mã sẽ được sửa theo file mới, câu chưa có Mã sẽ được thêm vào.\n• Chỉ Thêm Mới (Append): Không bao giờ ghi đè câu cũ, toàn bộ file được thêm nối tiếp thành câu mới tinh.\n• Thay Thế Toàn Bộ Kho HP: Cẩn thận! Xóa sạch hết câu hỏi đang có của môn này rồi thay hoàn toàn bằng file mới.',
                  en: '• Update & Add New (Recommended): Keeps existing items; matching IDs are updated and new rows are appended.\n• Append Only: Never overwrites existing items; every row is added as a brand-new question.\n• Replace Entire Course Bank: Caution! Deletes all existing questions in this course and replaces them with the uploaded file.',
                  zh: '• 更新并新增（推荐）：保留现有题库，ID 匹配的题目按新文件更新，无 ID 的题目作为新题加入。\n• 仅追加新增 (Append)：绝不覆盖旧题，所有导入行均作为全新题目追加。\n• 替换整门课程题库：注意！将清空该课程现有全部题目并完全替换为新文件。',
                })}
              />
            </p>
            <div className="grid grid-cols-1 sm:grid-cols-3 gap-2">
              <label
                className={`p-2.5 rounded-xl border cursor-pointer flex items-start gap-2 ${
                  importMode === 'UPSERT'
                    ? 'bg-white border-brand-500 ring-1 ring-brand-400'
                    : 'bg-white/70 border-slate-200'
                }`}
              >
                <input
                  type="radio"
                  name="importMode"
                  checked={importMode === 'UPSERT'}
                  onChange={() => setImportMode('UPSERT')}
                  className="mt-0.5 accent-brand-600"
                />
                <div>
                  <span className="font-bold text-ink-900 block">
                    {tx({ vi: 'Cập nhật & Thêm mới (Upsert)', en: 'Update & Add New (Upsert)', zh: '更新并新增 (Upsert)' })}
                  </span>
                  <span className="text-[11px] text-ink-500">
                    {tx({
                      vi: 'Giữ kho cũ, đè câu trùng Mã, thêm câu mới.',
                      en: 'Keep existing bank, update matching IDs, add new items.',
                      zh: '保留旧题库，覆盖同 ID 题目，新增其他题目。',
                    })}
                  </span>
                </div>
              </label>

              <label
                className={`p-2.5 rounded-xl border cursor-pointer flex items-start gap-2 ${
                  importMode === 'APPEND'
                    ? 'bg-white border-brand-500 ring-1 ring-brand-400'
                    : 'bg-white/70 border-slate-200'
                }`}
              >
                <input
                  type="radio"
                  name="importMode"
                  checked={importMode === 'APPEND'}
                  onChange={() => setImportMode('APPEND')}
                  className="mt-0.5 accent-brand-600"
                />
                <div>
                  <span className="font-bold text-ink-900 block">
                    {tx({ vi: 'Chỉ Thêm Mới (Append)', en: 'Append Only', zh: '仅追加新增 (Append)' })}
                  </span>
                  <span className="text-[11px] text-ink-500">
                    {tx({
                      vi: 'Cấp mã mới toàn bộ, không bao giờ đè câu cũ.',
                      en: 'Generate new IDs for all rows; never overwrite existing items.',
                      zh: '全部生成新题目 ID，绝不覆盖现有题目。',
                    })}
                  </span>
                </div>
              </label>

              <label
                className={`p-2.5 rounded-xl border cursor-pointer flex items-start gap-2 ${
                  importMode === 'REPLACE_COURSE'
                    ? 'bg-rose-50 border-rose-500 ring-1 ring-rose-400'
                    : 'bg-white/70 border-slate-200'
                }`}
              >
                <input
                  type="radio"
                  name="importMode"
                  checked={importMode === 'REPLACE_COURSE'}
                  onChange={() => setImportMode('REPLACE_COURSE')}
                  className="mt-0.5 accent-rose-600"
                />
                <div>
                  <span className="font-bold text-rose-900 block">
                    {tx({ vi: 'Thay Thế Toàn Bộ Kho HP', en: 'Replace Entire Course Bank', zh: '替换整门课程题库' })}
                  </span>
                  <span className="text-[11px] text-rose-700">
                    {tx({
                      vi: `Xóa sạch câu hỏi cũ của ${course.code} trước khi nạp.`,
                      en: `Delete all existing questions for ${course.code} before import.`,
                      zh: `导入前清空 ${course.code} 的所有现有题目。`,
                    })}
                  </span>
                </div>
              </label>
            </div>

            {examTitle && (
              <label className="flex items-center gap-2 font-semibold text-ink-700 cursor-pointer">
                <input
                  type="checkbox"
                  checked={syncChapters}
                  onChange={(e) => setSyncChapters(e.target.checked)}
                  className="accent-brand-600"
                />
                <span>
                  {tx({
                    vi: 'Tự động thêm tên các Chương mới phát hiện từ file vào Ma trận đề thi ',
                    en: 'Automatically add newly detected chapters to Exam Blueprint ',
                    zh: '自动将文件中检测到的新章节名称同步至考试蓝图 ',
                  })}
                  <strong>"{examTitle}"</strong>
                </span>
              </label>
            )}
          </div>

          {/* Step 4: Live Validation & Preview Table */}
          {rows.length > 0 && (
            <div className="space-y-2.5">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <div className="flex flex-wrap items-center gap-2 text-xs">
                  <span className="px-2.5 py-1 rounded-full bg-slate-100 font-bold text-ink-800">
                    {tx({ vi: `Tổng: ${rows.length} dòng`, en: `Total: ${rows.length} rows`, zh: `共 ${rows.length} 行` })}
                  </span>
                  <span className="px-2.5 py-1 rounded-full bg-support-100 font-bold text-support-800 flex items-center gap-1">
                    <CheckCircle2 className="w-3.5 h-3.5" />{' '}
                    {tx({ vi: `Hợp lệ: ${validQuestions.length}`, en: `Valid: ${validQuestions.length}`, zh: `有效：${validQuestions.length}` })}
                  </span>
                  {errorCount > 0 && (
                    <span className="px-2.5 py-1 rounded-full bg-rose-100 font-bold text-rose-800 flex items-center gap-1">
                      <AlertTriangle className="w-3.5 h-3.5" />{' '}
                      {tx({ vi: `Lỗi định dạng: ${errorCount}`, en: `Format Errors: ${errorCount}`, zh: `格式错误：${errorCount}` })}
                    </span>
                  )}
                </div>

                {errorCount > 0 && (
                  <label className="flex items-center gap-1.5 text-xs font-semibold text-rose-700 cursor-pointer">
                    <input
                      type="checkbox"
                      checked={onlyShowErrors}
                      onChange={(e) => setOnlyShowErrors(e.target.checked)}
                    />
                    {tx({ vi: 'Chỉ hiển thị các dòng bị lỗi', en: 'Show error rows only', zh: '仅显示错误行' })}
                  </label>
                )}
              </div>

              <div className="border border-slate-200 rounded-xl overflow-hidden">
                <div className="max-h-72 overflow-auto">
                  <table className="w-full text-left border-collapse text-xs">
                    <thead className="bg-slate-100 text-ink-700 sticky top-0">
                      <tr>
                        <th className="p-2.5 border-b w-14">{tx({ vi: 'Dòng', en: 'Row', zh: '行号' })}</th>
                        <th className="p-2.5 border-b w-28">{tx({ vi: 'Trạng thái', en: 'Status', zh: '状态' })}</th>
                        <th className="p-2.5 border-b w-36">{tx({ vi: 'Loại', en: 'Type', zh: '题型' })}</th>
                        <th className="p-2.5 border-b w-44">{tx({ vi: 'Chương', en: 'Chapter', zh: '章节' })}</th>
                        <th className="p-2.5 border-b">{tx({ vi: 'Nội dung & Đáp án', en: 'Content & Answer', zh: '题目内容与答案' })}</th>
                      </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100">
                      {displayedRows.map((r) => (
                        <tr
                          key={`${r.rowNumber}_${r.rawContent ?? ''}`}
                          className={r.status === 'ERROR' ? 'bg-rose-50/70' : 'bg-white'}
                        >
                          <td className="p-2.5 font-mono font-bold text-ink-500">
                            #{r.rowNumber}
                          </td>
                          <td className="p-2.5">
                            {r.status === 'VALID' ? (
                              <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-support-100 text-support-800 font-bold text-[10px]">
                                <CheckCircle2 className="w-3 h-3" /> {tx({ vi: 'HỢP LỆ', en: 'VALID', zh: '有效' })}
                              </span>
                            ) : (
                              <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 font-bold text-[10px]">
                                <AlertTriangle className="w-3 h-3" /> {tx({ vi: 'LỖI', en: 'ERROR', zh: '错误' })}
                              </span>
                            )}
                          </td>
                          <td className="p-2.5 font-mono text-[11px] font-semibold text-brand-700">
                            {r.rawType || '—'}
                          </td>
                          <td className="p-2.5 text-[11px] font-semibold text-ink-700">
                            {r.rawChapter || '—'}
                          </td>
                          <td className="p-2.5 space-y-1">
                            <p className="font-semibold text-ink-900 line-clamp-2">
                              {r.rawContent || tx({ vi: '(Trống nội dung)', en: '(Empty prompt)', zh: '（题目内容为空）' })}
                            </p>
                            {r.answerSummary && (
                              <p className="text-[11px] text-support-700 font-mono">
                                {r.answerSummary}
                              </p>
                            )}
                            {r.errors.map((err, i) => (
                              <p key={i} className="text-[11px] text-rose-700 font-bold">
                                • {err}
                              </p>
                            ))}
                            {r.warnings.map((w, i) => (
                              <p key={i} className="text-[11px] text-amber-700">
                                ! {w}
                              </p>
                            ))}
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          )}
        </div>

        {/* Footer Actions */}
        <div className="px-4 sm:px-5 py-3 pb-[max(0.875rem,env(safe-area-inset-bottom))] border-t border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-2 shrink-0">
          <p className="text-xs text-ink-500">
            {errorCount > 0 && validQuestions.length > 0
              ? tx({
                  vi: `Các dòng lỗi (${errorCount}) sẽ tự động bỏ qua; chỉ nạp ${validQuestions.length} câu hợp lệ.`,
                  en: `Invalid rows (${errorCount}) will be skipped; only ${validQuestions.length} valid questions will be imported.`,
                  zh: `将自动跳过 ${errorCount} 条错误行，仅导入 ${validQuestions.length} 道有效题目。`,
                })
              : tx({
                  vi: 'Khuyến nghị kiểm tra nhanh bảng xem trước trước khi xác nhận.',
                  en: 'Recommended: quickly inspect the preview table before confirming.',
                  zh: '建议在确认导入前先快速核对预览表格。',
                })}
          </p>
          <div className="flex items-center gap-2">
            <button
              type="button"
              onClick={onClose}
              className="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-ink-700 hover:bg-slate-100"
            >
              {tx({ vi: 'Đóng', en: 'Close', zh: '关闭' })}
            </button>
            <button
              type="button"
              data-tour="excel-modal-confirm"
              disabled={validQuestions.length === 0}
              onClick={handleConfirm}
              className={`px-5 py-2 rounded-xl text-white text-xs font-bold shadow-xs disabled:opacity-45 ${
                importMode === 'REPLACE_COURSE'
                  ? 'bg-rose-600 hover:bg-rose-700'
                  : 'bg-brand-600 hover:bg-brand-700'
              }`}
            >
              {tx({
                vi: `Nạp ${validQuestions.length} câu hỏi hợp lệ vào Kho`,
                en: `Import ${validQuestions.length} Valid Questions`,
                zh: `将 ${validQuestions.length} 道有效题目导入题库`,
              })}
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};

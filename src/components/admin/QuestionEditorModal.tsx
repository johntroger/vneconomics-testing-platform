import React, { useRef, useState } from 'react';
import { FlaskConical, Image as ImageIcon, Plus, Sparkles, Trash2, Upload, X } from 'lucide-react';
import { useTranslation } from '../../i18n';
import { InfoHint } from '../common/InfoHint';
import { ModalTourButton } from '../common/ModalTourButton';
import {
  MODAL_TOUR_IDS,
  QUESTION_EDITOR_MODAL_STEPS,
} from '../../data/modalGuidedTours';
import { MathText } from '../common/MathText';
import type {
  BlankSlot,
  BloomLevel,
  DifficultyLevel,
  DynamicVarSpec,
  Question,
  QuestionType,
  RubricSlot,
} from '../../types/exam';
import {
  gradeMicroEssayRubric,
  shouldAutoPinLastOption,
  splitFillInBlankSegments,
} from '../../utils/dynamicQuestionEngine';

interface QuestionEditorModalProps {
  isOpen: boolean;
  courseId: string;
  existingChapters: string[];
  defaultChapter?: string;
  initialQuestion?: Question;
  onClose: () => void;
  onSave: (q: Question) => void;
}

export const QuestionEditorModal: React.FC<QuestionEditorModalProps> = ({
  isOpen,
  courseId,
  existingChapters,
  defaultChapter,
  initialQuestion,
  onClose,
  onSave,
}) => {
  const { tx } = useTranslation();
  const defaultChapterFallback = tx({
    vi: 'Chương 1: Tổng quan',
    en: 'Chapter 1: Overview',
    zh: '第1章：概述',
  });
  const [type, setType] = useState<QuestionType>(
    initialQuestion?.type ?? 'SINGLE_CHOICE',
  );
  const [chapterCategory, setChapterCategory] = useState(
    initialQuestion?.chapterCategory ??
      defaultChapter ??
      existingChapters[0] ??
      defaultChapterFallback,
  );
  const [addingNewChapter, setAddingNewChapter] = useState(
    existingChapters.length === 0,
  );
  const [difficulty, setDifficulty] = useState<DifficultyLevel>(
    initialQuestion?.difficulty ?? 'MEDIUM',
  );
  const [content, setContent] = useState(initialQuestion?.content ?? '');
  const [points, setPoints] = useState(initialQuestion?.points ?? 1);

  const [options, setOptions] = useState(
    initialQuestion?.options ?? [
      { id: 'opt1', text: tx({ vi: 'Phương án A', en: 'Option A', zh: '选项 A' }), pinLast: false },
      { id: 'opt2', text: tx({ vi: 'Phương án B', en: 'Option B', zh: '选项 B' }), pinLast: false },
      { id: 'opt3', text: tx({ vi: 'Phương án C', en: 'Option C', zh: '选项 C' }), pinLast: false },
      { id: 'opt4', text: tx({ vi: 'Phương án D', en: 'Option D', zh: '选项 D' }), pinLast: false },
    ],
  );
  const [correctOptionIds, setCorrectOptionIds] = useState<string[]>(
    initialQuestion?.correctOptionIds ?? ['opt1'],
  );

  const [trueFalseItems, setTrueFalseItems] = useState(
    initialQuestion?.trueFalseItems ?? [
      { id: 'tf1', statement: tx({ vi: 'Mệnh đề 1', en: 'Statement 1', zh: '命题 1' }), answer: true },
      { id: 'tf2', statement: tx({ vi: 'Mệnh đề 2', en: 'Statement 2', zh: '命题 2' }), answer: false },
      { id: 'tf3', statement: tx({ vi: 'Mệnh đề 3', en: 'Statement 3', zh: '命题 3' }), answer: true },
      { id: 'tf4', statement: tx({ vi: 'Mệnh đề 4', en: 'Statement 4', zh: '命题 4' }), answer: false },
    ],
  );

  const [dynamicVars, setDynamicVars] = useState<DynamicVarSpec[]>(
    initialQuestion?.dynamicVars ?? [],
  );
  const [numericalFormula, setNumericalFormula] = useState(
    initialQuestion?.numericalFormula ?? '({a} - 10) / 2',
  );
  const [numericalUnit, setNumericalUnit] = useState(
    initialQuestion?.numericalUnit ?? '',
  );
  const [tolerance, setTolerance] = useState(initialQuestion?.tolerance ?? 0.05);

  const [sampleAnswer, setSampleAnswer] = useState(
    initialQuestion?.sampleAnswer ?? '',
  );
  const [maxChars, setMaxChars] = useState(initialQuestion?.maxChars ?? 300);
  const [gradingRubric, setGradingRubric] = useState<RubricSlot[]>(
    initialQuestion?.gradingRubric ?? [
      {
        id: 'slot_1',
        label: tx({
          vi: 'Ý 1: Trọng tâm kinh tế',
          en: 'Criterion 1: Key Concept',
          zh: '得分点 1：核心概念',
        }),
        points: 0.5,
        acceptedPhrases: [
          tx({ vi: 'tăng', en: 'increase', zh: '增加' }),
          tx({ vi: 'dịch sang phải', en: 'shift right', zh: '向右移动' }),
        ],
        oppositeTerms: [
          tx({ vi: 'giảm', en: 'decrease', zh: '减少' }),
          tx({ vi: 'sang trái', en: 'shift left', zh: '向左移动' }),
        ],
      },
      {
        id: 'slot_2',
        label: tx({
          vi: 'Ý 2: Cơ chế giải thích',
          en: 'Criterion 2: Mechanism',
          zh: '得分点 2：原理解释',
        }),
        points: 0.5,
        acceptedPhrases: [
          tx({ vi: 'hàng hóa thay thế', en: 'substitute goods', zh: '替代品' }),
        ],
        oppositeTerms: [
          tx({ vi: 'bổ sung', en: 'complementary', zh: '互补品' }),
        ],
      },
    ],
  );

  const [aiHoneypotText, setAiHoneypotText] = useState(
    initialQuestion?.aiHoneypotText ?? '',
  );
  const [aiHoneypotOptionId, setAiHoneypotOptionId] = useState(
    initialQuestion?.aiHoneypotOptionId ?? '',
  );
  const [aiHoneypotKeyword, setAiHoneypotKeyword] = useState(
    initialQuestion?.aiHoneypotKeyword ?? '',
  );

  const [blankInputs, setBlankInputs] = useState<string[]>(
    () =>
      initialQuestion?.blankSlots?.map((s) => (s.acceptedAnswers ?? []).join(' | ')) ?? [],
  );
  const [blankCaseFlags, setBlankCaseFlags] = useState<boolean[]>(
    () => initialQuestion?.blankSlots?.map((s) => Boolean(s.caseSensitive)) ?? [],
  );
  const [blankAllOrNothing, setBlankAllOrNothing] = useState(
    Boolean(initialQuestion?.blankAllOrNothing),
  );
  const [variantGroup, setVariantGroup] = useState(
    initialQuestion?.variantGroup ?? '',
  );
  const [cloCode, setCloCode] = useState(initialQuestion?.cloCode ?? '');
  const [bloomLevel, setBloomLevel] = useState<BloomLevel | ''>(
    initialQuestion?.bloomLevel ?? '',
  );
  const [imageUrl, setImageUrl] = useState(initialQuestion?.imageUrl ?? '');
  const [explanation, setExplanation] = useState(initialQuestion?.explanation ?? '');
  const [formError, setFormError] = useState<string | null>(null);
  const contentTextareaRef = useRef<HTMLTextAreaElement | null>(null);
  const imageFileInputRef = useRef<HTMLInputElement | null>(null);

  // Live Rubric Tester state
  const [testEssaySample, setTestEssaySample] = useState('');
  const [testResultText, setTestResultText] = useState<string | null>(null);

  if (!isOpen) return null;

  const blankSegments = splitFillInBlankSegments(content);
  const detectedBlankCount = Math.max(0, blankSegments.length - 1);

  const buildBlankSlots = (): BlankSlot[] =>
    Array.from({ length: detectedBlankCount }, (_, idx) => {
      const raw = blankInputs[idx] ?? '';
      const acceptedAnswers = raw
        .split('|')
        .map((s) => s.trim())
        .filter((s) => s.length > 0);
      return {
        id: `blank_${idx + 1}`,
        index: idx + 1,
        acceptedAnswers,
        caseSensitive: Boolean(blankCaseFlags[idx]),
      };
    });

  const insertBlankAtCursor = () => {
    const el = contentTextareaRef.current;
    if (!el) {
      setContent((prev) => `${prev}${prev.endsWith(' ') || prev === '' ? '' : ' '}_____ `);
      return;
    }
    const start = el.selectionStart ?? content.length;
    const end = el.selectionEnd ?? content.length;
    const before = content.slice(0, start);
    const after = content.slice(end);
    const needLeftSpace = before.length > 0 && !/\s$/.test(before);
    const needRightSpace = after.length > 0 && !/^\s/.test(after);
    const snippet = `${needLeftSpace ? ' ' : ''}_____${needRightSpace ? ' ' : ''}`;
    const nextContent = `${before}${snippet}${after}`;
    setContent(nextContent);
    setFormError(null);
    requestAnimationFrame(() => {
      el.focus();
      const caret = start + snippet.length;
      el.setSelectionRange(caret, caret);
    });
  };

  const applyFillBlankExample = () => {
    setContent(
      'Diversifying suppliers can lower risks, but it also requires effective _____ to maintain _____.',
    );
    setBlankInputs(['management | coordination', 'quality | consistency']);
    setBlankCaseFlags([false, false]);
    setBlankAllOrNothing(false);
    setFormError(null);
  };

  const buildCandidateQuestion = (): Question => ({
    id: initialQuestion?.id ?? `q_${Date.now().toString(36)}`,
    courseId,
    chapterCategory: chapterCategory.trim() || defaultChapterFallback,
    difficulty,
    type,
    content: content.trim(),
    points: Number(points) || 1,
    options:
      type === 'SINGLE_CHOICE' || type === 'MULTI_CHOICE'
        ? options.map((o) => ({
            ...o,
            pinLast: o.pinLast || shouldAutoPinLastOption(o.text),
          }))
        : undefined,
    correctOptionIds:
      type === 'SINGLE_CHOICE' || type === 'MULTI_CHOICE'
        ? correctOptionIds
        : undefined,
    trueFalseItems: type === 'TRUE_FALSE' ? trueFalseItems : undefined,
    blankSlots: type === 'FILL_IN_BLANK' ? buildBlankSlots() : undefined,
    blankAllOrNothing: type === 'FILL_IN_BLANK' ? blankAllOrNothing : undefined,
    variantGroup: variantGroup.trim() || undefined,
    dynamicVars: dynamicVars.length > 0 ? dynamicVars : undefined,
    numericalFormula: type === 'NUMERICAL' ? numericalFormula : undefined,
    numericalUnit: type === 'NUMERICAL' ? numericalUnit : undefined,
    tolerance: type === 'NUMERICAL' ? Number(tolerance) : undefined,
    sampleAnswer: type === 'ESSAY' ? sampleAnswer : undefined,
    maxChars: type === 'ESSAY' ? maxChars : undefined,
    gradingRubric: type === 'ESSAY' ? gradingRubric : undefined,
    aiHoneypotText: aiHoneypotText.trim() || undefined,
    aiHoneypotOptionId: aiHoneypotOptionId || undefined,
    aiHoneypotKeyword: aiHoneypotKeyword.trim() || undefined,
    imageUrl: imageUrl.trim() || null,
    explanation: explanation.trim() || null,
    cloCode: cloCode.trim().toUpperCase(),
    bloomLevel: bloomLevel || '',
  });

  const handleUploadImageFile = (file: File) => {
    const reader = new FileReader();
    reader.onload = () => {
      const img = new Image();
      img.onload = () => {
        const maxDim = 880;
        const scale = Math.min(1, maxDim / Math.max(img.width, img.height));
        const w = Math.max(1, Math.round(img.width * scale));
        const h = Math.max(1, Math.round(img.height * scale));
        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;
        ctx.drawImage(img, 0, 0, w, h);
        const webp = canvas.toDataURL('image/webp', 0.82);
        setImageUrl(webp.startsWith('data:image/webp') ? webp : canvas.toDataURL('image/jpeg', 0.82));
      };
      img.src = String(reader.result || '');
    };
    reader.readAsDataURL(file);
  };

  const handleRunLiveRubricTest = () => {
    const mockVars: Record<string, number> = {};
    dynamicVars.forEach((v) => {
      mockVars[v.name] = v.min;
    });
    const res = gradeMicroEssayRubric(
      buildCandidateQuestion(),
      testEssaySample,
      mockVars,
    );
    setTestResultText(
      tx({
        vi: `Kết quả Engine (< 1ms): ${res.earnedPoints}/${res.maxPoints}đ — ${res.feedback}`,
        en: `Engine Result (< 1ms): ${res.earnedPoints}/${res.maxPoints} pts — ${res.feedback}`,
        zh: `评分引擎结果 (< 1ms)：${res.earnedPoints}/${res.maxPoints} 分 — ${res.feedback}`,
      }),
    );
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!content.trim()) return;
    if (type === 'FILL_IN_BLANK') {
      if (detectedBlankCount === 0) {
        setFormError(
          tx({
            vi: 'Câu hỏi điền từ cần có ít nhất 1 ô trống (gõ _____ hoặc bấm nút "+ Chèn ô trống").',
            en: 'A fill-in-the-blank question needs at least 1 blank (type _____ or click "+ Insert Blank").',
            zh: '填空题至少需要包含 1 个空格（输入 _____ 或点击“+ 插入空格”）。',
          }),
        );
        return;
      }
      const slots = buildBlankSlots();
      const emptyIdx = slots.findIndex((s) => s.acceptedAnswers.length === 0);
      if (emptyIdx !== -1) {
        setFormError(
          tx({
            vi: `Vui lòng nhập đáp án đúng cho Ô trống #${emptyIdx + 1}.`,
            en: `Please enter the accepted answer(s) for Blank #${emptyIdx + 1}.`,
            zh: `请填写第 #${emptyIdx + 1} 空的标准答案。`,
          }),
        );
        return;
      }
    }
    setFormError(null);
    onSave(buildCandidateQuestion());
    onClose();
  };

  return (
    <div className="fixed inset-0 z-[90] bg-ink-900/60 flex items-center justify-center p-2.5 sm:p-4 overflow-y-auto">
      <div className="w-full max-w-2xl bg-white rounded-2xl shadow-2xl border border-slate-200 max-h-[92dvh] flex flex-col overflow-hidden">
        <div className="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-200 flex items-center justify-between gap-2 bg-slate-50 shrink-0">
          <h2 className="text-sm sm:text-base font-extrabold text-ink-900 truncate">
            {initialQuestion
              ? tx({ vi: 'Chỉnh sửa câu hỏi', en: 'Edit Question', zh: '编辑题目' })
              : tx({ vi: 'Thêm câu hỏi mới vào Ngân hàng', en: 'Add Question to Bank', zh: '添加新题目到题库' })}
          </h2>
          <div className="flex items-center gap-1.5 shrink-0">
            <ModalTourButton
              tourId={MODAL_TOUR_IDS.QUESTION_EDITOR}
              steps={QUESTION_EDITOR_MODAL_STEPS}
            />
            <button
              type="button"
              onClick={onClose}
              className="p-1.5 rounded-lg hover:bg-slate-200 text-ink-600 shrink-0"
            >
              <X className="w-5 h-5" />
            </button>
          </div>
        </div>

        <form onSubmit={handleSubmit} className="flex-1 flex flex-col min-h-0 overflow-hidden">
          <div className="flex-1 p-4 sm:p-5 overflow-y-auto space-y-4 text-xs" data-tour="qeditor-body">
          <div data-tour="qeditor-meta-row" className="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <label className="flex items-center gap-1.5 font-bold text-ink-700 mb-1">
                <span>{tx({ vi: 'Dạng câu hỏi', en: 'Question Type', zh: '题型' })}</span>
                <InfoHint
                  title={tx({
                    vi: 'Chọn loại câu hỏi phù hợp',
                    en: 'Choose Question Format',
                    zh: '选择合适的题型',
                  })}
                  text={tx({
                    vi: '• Trắc nghiệm 1 đáp án: Sinh viên chọn duy nhất 1 phương án đúng (A/B/C/D).\n• Chọn nhiều đáp án: Có từ 2 đáp án đúng trở lên.\n• Đúng / Sai 4 mệnh đề: Mỗi câu gồm 4 ý nhỏ (a, b, c, d), sinh viên chọn Đúng hoặc Sai cho từng ý.\n• Điền số: Sinh viên tự gõ kết quả tính toán bằng số, máy tự chấm theo công thức và dung sai.\n• Điền từ vào chỗ trống: Sinh viên gõ trực tiếp từ/cụm từ vào các ô trống _____ ngay trong câu văn, máy tự chấm.\n• Tự luận cực ngắn: Sinh viên viết 1–2 câu, hệ thống tự chấm theo bảng từ khóa Rubric.',
                    en: '• Single Choice: Students pick 1 correct option (A/B/C/D).\n• Multiple Choice: 2 or more correct answers.\n• True / False (4 Statements): 4 sub-statements (a, b, c, d) marked True or False.\n• Numerical: Students enter a calculated number graded by formula and tolerance.\n• Fill in the Blank: Students type words/phrases into _____ blanks inline.\n• Micro-Essay: 1–2 sentences auto-graded via keyword Rubric.',
                    zh: '• 单选题：学生从 A/B/C/D 中选择唯一正确答案。\n• 多选题：包含 2 个及以上正确答案。\n• 判断题（4小题）：每题含 4 个子命题 (a, b, c, d)，分别判断对错。\n• 数值计算题：学生输入计算结果，系统按公式和容差自动评分。\n• 填空题：学生在句中 _____ 处填写词汇或短语，系统自动批改。\n• 简答题：学生作答 1–2 句话，系统按评分关键词自动批改。',
                  })}
                />
              </label>
              <select
                value={type}
                onChange={(e) => {
                  setType(e.target.value as QuestionType);
                  setFormError(null);
                }}
                className="w-full h-10 px-2.5 rounded-xl border border-slate-300 font-semibold"
              >
                <option value="SINGLE_CHOICE">
                  {tx({ vi: '1. Trắc nghiệm 1 đáp án', en: '1. Single Choice', zh: '1. 单选题' })}
                </option>
                <option value="MULTI_CHOICE">
                  {tx({ vi: '2a. Chọn nhiều đáp án', en: '2a. Multiple Choice', zh: '2a. 多选题' })}
                </option>
                <option value="TRUE_FALSE">
                  {tx({ vi: '2b. Đúng / Sai 4 mệnh đề', en: '2b. True / False (4 Statements)', zh: '2b. 判断题（4小题）' })}
                </option>
                <option value="NUMERICAL">
                  {tx({ vi: '3. Điền số (Biến số động)', en: '3. Numerical (Dynamic Vars)', zh: '3. 数值计算（动态变量）' })}
                </option>
                <option value="FILL_IN_BLANK">
                  {tx({ vi: '3b. Điền từ vào chỗ trống (_____)', en: '3b. Fill in the Blank (_____)', zh: '3b. 填空题 (_____)' })}
                </option>
                <option value="ESSAY">
                  {tx({ vi: '4. Tự luận cực ngắn (Rubric)', en: '4. Micro-Essay (Rubric)', zh: '4. 简答题（Rubric 自动评分）' })}
                </option>
              </select>
            </div>

            <div>
              <label className="flex items-center gap-1.5 font-bold text-ink-700 mb-1">
                <span>{tx({ vi: 'Mức độ', en: 'Difficulty', zh: '难度' })}</span>
                <InfoHint
                  title={tx({
                    vi: 'Phân tầng độ khó (Dễ / TB / Khó)',
                    en: 'Difficulty Tiers (Easy / Medium / Hard)',
                    zh: '难度分层（简单 / 中等 / 困难）',
                  })}
                  text={tx({
                    vi: '• Khi sinh viên vào thi, hệ thống sẽ tự động bốc đề cân bằng tỷ lệ câu Dễ – Trung bình – Khó trong mỗi chương.\n• Nhờ đó mọi sinh viên đều làm đề có độ khó tương đương nhau dù bộ câu hỏi được tráo khác nhau.',
                    en: '• The exam engine balances Easy, Medium, and Hard questions per chapter for each student.\n• Ensures every candidate receives an equivalent difficulty mix even with randomized sets.',
                    zh: '• 考生入场时，系统按各章节自动均衡抽取简单、中等与困难题目的比例。\n• 即使题序与试题不同，也能保证每位考生试卷的整体难度一致。',
                  })}
                />
              </label>
              <select
                value={difficulty}
                onChange={(e) => setDifficulty(e.target.value as DifficultyLevel)}
                className="w-full h-10 px-2.5 rounded-xl border border-slate-300 font-semibold"
              >
                <option value="EASY">{tx({ vi: 'Dễ', en: 'Easy', zh: '简单' })}</option>
                <option value="MEDIUM">{tx({ vi: 'Trung bình', en: 'Medium', zh: '中等' })}</option>
                <option value="HARD">{tx({ vi: 'Khó', en: 'Hard', zh: '困难' })}</option>
              </select>
            </div>

            <div>
              <label className="flex items-center gap-1.5 font-bold text-ink-700 mb-1">
                <span>{tx({ vi: 'Điểm gốc', en: 'Base Points', zh: '基础分值' })}</span>
                <InfoHint
                  title={tx({
                    vi: 'Điểm mặc định của câu hỏi',
                    en: 'Default Question Points',
                    zh: '题目默认分值',
                  })}
                  text={tx({
                    vi: '• Là điểm chuẩn của riêng câu hỏi này (ví dụ: 1 điểm).\n• Lưu ý: Khi đưa vào Ma trận Đề thi, nếu thầy/cô đặt mức "Điểm/câu" riêng cho từng Chương thì mức điểm trong Ma trận sẽ được ưu tiên áp dụng (trừ câu Tự luận luôn giữ thang điểm chi tiết theo Rubric).',
                    en: '• Standard score weight for this item (e.g., 1 pt).\n• Note: When placed in an Exam Blueprint with per-chapter Points/item, the blueprint overrides this (except Essay questions, which retain their detailed Rubric sum).',
                    zh: '• 本题的标准分值（例如 1 分）。\n• 注意：组卷时若考试蓝图设置了按章节的“每题分值”，将优先采用蓝图分值（简答题除外，始终保留 Rubric 细项总分）。',
                  })}
                />
              </label>
              <input
                type="number"
                step="0.25"
                min="0.25"
                value={points}
                onChange={(e) => setPoints(Number(e.target.value))}
                className="w-full h-10 px-3 rounded-xl border border-slate-300 font-mono font-bold"
              />
            </div>
          </div>

          {/* Chapter Category & Variant Group */}
          <div data-tour="qeditor-chapter-row" className="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div className="sm:col-span-2">
              <div className="flex items-center justify-between gap-2 mb-1">
                <label className="block font-bold text-ink-700">
                  {tx({ vi: 'Chương / Chuyên đề', en: 'Chapter / Topic', zh: '章节 / 专题' })}
                </label>
                {existingChapters.length > 0 && (
                  <button
                    type="button"
                    onClick={() => {
                      if (!addingNewChapter) {
                        setAddingNewChapter(true);
                        setChapterCategory(
                          tx({
                            vi: `Chương ${existingChapters.length + 1}: `,
                            en: `Chapter ${existingChapters.length + 1}: `,
                            zh: `第${existingChapters.length + 1}章：`,
                          }),
                        );
                      } else {
                        setAddingNewChapter(false);
                        setChapterCategory(existingChapters[0] ?? defaultChapterFallback);
                      }
                    }}
                    className="text-[11px] font-bold text-brand-700 hover:underline flex items-center gap-1"
                  >
                    {addingNewChapter
                      ? tx({ vi: 'Chọn chương có sẵn', en: 'Choose existing chapter', zh: '选择已有章节' })
                      : tx({ vi: '+ Thêm chương mới', en: '+ Add new chapter', zh: '+ 新增章节' })}
                  </button>
                )}
              </div>
              {addingNewChapter || existingChapters.length === 0 ? (
                <input
                  type="text"
                  value={chapterCategory}
                  onChange={(e) => setChapterCategory(e.target.value)}
                  className="w-full h-10 px-3 rounded-xl border border-slate-300 font-semibold"
                  placeholder={tx({
                    vi: 'Ví dụ: Chương 2: Cung - Cầu & Cân bằng',
                    en: 'e.g. Chapter 2: Supply, Demand & Equilibrium',
                    zh: '例如：第2章：供给、需求与均衡',
                  })}
                />
              ) : (
                <select
                  value={existingChapters.includes(chapterCategory) ? chapterCategory : existingChapters[0]}
                  onChange={(e) => setChapterCategory(e.target.value)}
                  className="w-full h-10 px-3 rounded-xl border border-slate-300 bg-white font-semibold"
                >
                  {existingChapters.map((c) => (
                    <option key={c} value={c}>
                      {c}
                    </option>
                  ))}
                </select>
              )}
            </div>
            <div>
              <label className="flex items-center gap-1.5 font-bold text-ink-700 mb-1">
                <span>{tx({ vi: 'Nhóm tương đương', en: 'Variant Group', zh: '等价题组' })}</span>
                <InfoHint
                  title={tx({
                    vi: 'Chống trùng ý khi bốc đề ngẫu nhiên',
                    en: 'Prevent Duplicate Concepts in Random Draws',
                    zh: '随机抽题防重复考点',
                  })}
                  text={tx({
                    vi: '• Tùy chọn (có thể bỏ trống). Nếu thầy/cô soạn nhiều biến thể cùng hỏi 1 kiến thức (VD: cùng đặt tên nhóm là "cung_cau_1"), hệ thống sẽ ưu tiên chỉ bốc tối đa 1 câu trong nhóm đó cho mỗi sinh viên.',
                    en: '• Optional. If you author multiple variants testing the same concept (e.g. group name "supply_demand_1"), the engine draws at most 1 question from that group per student.',
                    zh: '• 可选（可留空）。若针对同一知识点编写了多个变体（如统一命名为 "supply_demand_1"），系统将优先确保每位学生最多仅抽中该组中的 1 道题。',
                  })}
                />
              </label>
              <input
                type="text"
                value={variantGroup}
                onChange={(e) => setVariantGroup(e.target.value)}
                className="w-full h-10 px-3 rounded-xl border border-slate-300 font-mono text-xs"
                placeholder={tx({
                  vi: 'VD: nhom_1 (tùy chọn)',
                  en: 'e.g. group_1 (optional)',
                  zh: '例如：group_1（可选）',
                })}
              />
            </div>
          </div>

          {/* Prompt */}
          <div>
            {type === 'FILL_IN_BLANK' && (
              <div className="mb-3 rounded-xl border border-brand-200 bg-brand-50/70 p-3 space-y-2 text-xs">
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <span className="font-extrabold text-brand-900 flex items-center gap-1.5">
                    <Sparkles className="w-3.5 h-3.5 text-brand-600" />
                    <span>
                      {tx({
                        vi: 'Hướng dẫn soạn câu Điền từ vào chỗ trống',
                        en: 'Fill-in-the-Blank Authoring Guide',
                        zh: '填空题编写指南',
                      })}
                    </span>
                  </span>
                  <button
                    type="button"
                    onClick={applyFillBlankExample}
                    className="px-2.5 py-1 rounded-lg bg-white border border-brand-300 text-brand-700 font-bold hover:bg-brand-100 transition-colors"
                  >
                    {tx({ vi: 'Dùng thử câu mẫu', en: 'Try Sample Question', zh: '填入示例题目' })}
                  </button>
                </div>
                <ol className="list-decimal list-inside space-y-1 text-ink-700 leading-relaxed">
                  <li>
                    {tx({
                      vi: 'Gõ hoặc dán câu hỏi từ Word vào ô bên dưới. Tại vị trí muốn chừa trống cho sinh viên gõ, dùng ',
                      en: 'Type or paste your question below. Where students should type an answer, insert ',
                      zh: '在下方输入或粘贴题干。在需要学生作答的空格位置输入 ',
                    })}
                    <code className="px-1.5 py-0.5 rounded bg-white border border-brand-200 font-mono font-bold text-brand-800">
                      _____
                    </code>{' '}
                    {tx({
                      vi: '(ít nhất 3 dấu gạch dưới) hoặc bấm nút ',
                      en: '(at least 3 underscores) or click ',
                      zh: '（至少 3 个下划线）或点击 ',
                    })}
                    <strong>{tx({ vi: '+ Chèn ô trống', en: '+ Insert Blank', zh: '+ 插入空格' })}</strong>.
                  </li>
                  <li>
                    {tx({
                      vi: 'Hệ thống tự động tách thành ',
                      en: 'The system automatically extracts ',
                      zh: '系统会自动解析生成下方的 ',
                    })}
                    <strong>{tx({ vi: 'Ô #1, Ô #2...', en: 'Blank #1, Blank #2...', zh: '第 #1 空、第 #2 空...' })}</strong>{' '}
                    {tx({
                      vi: 'bên dưới để thầy/cô nhập đáp án đúng.',
                      en: 'below so you can enter accepted answers.',
                      zh: '以便填写标准答案。',
                    })}
                  </li>
                </ol>
                <div className="rounded-lg bg-white border border-brand-200/80 px-2.5 py-2 text-[11px] text-ink-700">
                  <span className="font-bold text-ink-900">{tx({ vi: 'Ví dụ:', en: 'Example:', zh: '示例：' })}</span>{' '}
                  <span className="font-mono">
                    Diversifying suppliers requires effective <strong className="text-brand-700">_____</strong> to maintain{' '}
                    <strong className="text-brand-700">_____</strong>.
                  </span>
                  <div className="text-ink-500 mt-0.5">
                    → {tx({ vi: 'Ô #1', en: 'Blank #1', zh: '第 #1 空' })}: <code>management | coordination</code> &nbsp;·&nbsp;{' '}
                    {tx({ vi: 'Ô #2', en: 'Blank #2', zh: '第 #2 空' })}: <code>quality</code>
                  </div>
                </div>
              </div>
            )}

            <div className="flex items-center justify-between gap-2 mb-1">
              <label className="block font-bold text-ink-700">
                {tx({
                  vi: 'Nội dung câu hỏi (dùng {a}, {b} nếu gắn biến số động)',
                  en: 'Question Prompt (use {a}, {b} for dynamic variables)',
                  zh: '题目内容（如需动态变量请使用 {a}、{b}）',
                })}
              </label>
              {type === 'FILL_IN_BLANK' && (
                <button
                  type="button"
                  onClick={insertBlankAtCursor}
                  className="px-2.5 py-1 rounded-lg bg-brand-50 border border-brand-300 text-brand-700 font-bold flex items-center gap-1 hover:bg-brand-100 shrink-0"
                >
                  <Plus className="w-3 h-3" /> {tx({ vi: 'Chèn ô trống (_____)', en: 'Insert Blank (_____)', zh: '插入空格 (_____)' })}
                </button>
              )}
            </div>
            <textarea
              ref={contentTextareaRef}
              required
              rows={3}
              value={content}
              onChange={(e) => {
                setContent(e.target.value);
                if (formError) setFormError(null);
              }}
              className="w-full rounded-xl border border-slate-300 p-3 text-sm"
              placeholder={
                type === 'FILL_IN_BLANK'
                  ? tx({
                      vi: 'Ví dụ: Some suppliers struggle with logistics issues, and others face _____ _____ on their ends.',
                      en: 'e.g. Some suppliers struggle with logistics issues, and others face _____ _____ on their ends.',
                      zh: '例如：Some suppliers struggle with logistics issues, and others face _____ _____ on their ends.',
                    })
                  : tx({
                      vi: 'Nhập nội dung câu hỏi (hỗ trợ công thức Toán LaTeX dạng $P = 2Q + 10$)...',
                      en: 'Enter question prompt (supports LaTeX math like $P = 2Q + 10$)...',
                      zh: '输入题目内容（支持 LaTeX 数学公式，如 $P = 2Q + 10$）...',
                    })
              }
            />
            {content.includes('$') && (
              <div className="mt-2 rounded-xl border border-indigo-200 bg-indigo-50/40 p-2.5 text-xs">
                <span className="font-bold text-indigo-800 block mb-1">
                  {tx({ vi: 'Xem trước công thức Toán (KaTeX):', en: 'Math Formula Preview (KaTeX):', zh: '数学公式预览 (KaTeX)：' })}
                </span>
                <div className="text-sm text-ink-900 leading-relaxed">
                  <MathText text={content} />
                </div>
              </div>
            )}
          </div>

          {/* CLO, Bloom, Ảnh minh họa & Lời giải */}
          <div className="bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-3">
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label className="block font-bold text-ink-700 mb-1">
                  {tx({ vi: 'Chuẩn đầu ra (CLO) — tùy chọn', en: 'Course Learning Outcome (CLO) — optional', zh: '课程目标 (CLO) — 可选' })}
                </label>
                <input
                  type="text"
                  value={cloCode}
                  onChange={(e) => setCloCode(e.target.value.toUpperCase())}
                  placeholder={tx({ vi: 'VD: CLO1, CLO2...', en: 'e.g. CLO1, CLO2...', zh: '例如：CLO1, CLO2...' })}
                  className="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white font-mono text-xs"
                />
              </div>
              <div>
                <label className="block font-bold text-ink-700 mb-1">
                  {tx({ vi: 'Mức độ nhận thức (Bloom / Công văn 7991)', en: 'Bloom Cognitive Level', zh: '布鲁姆认知层次 (Bloom)' })}
                </label>
                <select
                  value={bloomLevel}
                  onChange={(e) => setBloomLevel(e.target.value as BloomLevel | '')}
                  className="w-full h-9 px-2.5 rounded-lg border border-slate-300 bg-white font-semibold text-xs"
                >
                  <option value="">{tx({ vi: '-- Chưa phân bậc Bloom --', en: '-- Unassigned Bloom Level --', zh: '-- 未指定 Bloom 层次 --' })}</option>
                  <option value="REMEMBER">{tx({ vi: '1. Nhận biết (Remember)', en: '1. Remember', zh: '1. 记忆 (Remember)' })}</option>
                  <option value="UNDERSTAND">{tx({ vi: '2. Thông hiểu (Understand)', en: '2. Understand', zh: '2. 理解 (Understand)' })}</option>
                  <option value="APPLY">{tx({ vi: '3. Vận dụng (Apply)', en: '3. Apply', zh: '3. 应用 (Apply)' })}</option>
                  <option value="ANALYZE">{tx({ vi: '4. Vận dụng cao / Phân tích (Analyze)', en: '4. Analyze / Evaluate', zh: '4. 分析 / 综合应用 (Analyze)' })}</option>
                </select>
              </div>
            </div>

            <div className="space-y-1.5">
              <div className="flex items-center justify-between gap-2">
                <label className="font-bold text-ink-700 flex items-center gap-1.5">
                  <ImageIcon className="w-3.5 h-3.5 text-brand-600" />
                  <span>{tx({ vi: 'Hình ảnh / Đồ thị đính kèm (tùy chọn)', en: 'Attached Image / Chart (optional)', zh: '附带图片 / 图表（可选）' })}</span>
                </label>
                <div className="flex items-center gap-1.5">
                  <input
                    ref={imageFileInputRef}
                    type="file"
                    accept="image/*"
                    className="hidden"
                    onChange={(e) => {
                      const f = e.target.files?.[0];
                      if (f) handleUploadImageFile(f);
                      e.target.value = '';
                    }}
                  />
                  <button
                    type="button"
                    onClick={() => imageFileInputRef.current?.click()}
                    className="px-2.5 py-1 rounded-lg bg-white border border-slate-300 hover:border-brand-400 font-bold text-ink-700 flex items-center gap-1"
                  >
                    <Upload className="w-3 h-3" /> {tx({ vi: 'Tải ảnh lên', en: 'Upload Image', zh: '上传图片' })}
                  </button>
                  {imageUrl && (
                    <button
                      type="button"
                      onClick={() => setImageUrl('')}
                      className="px-2 py-1 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 font-bold"
                    >
                      {tx({ vi: 'Xóa ảnh', en: 'Remove Image', zh: '删除图片' })}
                    </button>
                  )}
                </div>
              </div>
              <input
                type="text"
                value={imageUrl}
                onChange={(e) => setImageUrl(e.target.value)}
                placeholder={tx({
                  vi: "Dán URL ảnh hoặc bấm 'Tải ảnh lên' (tự nén WebP nhẹ)",
                  en: "Paste image URL or click 'Upload Image' (auto-compressed WebP)",
                  zh: "粘贴图片 URL 或点击“上传图片”（自动压缩为轻量 WebP）",
                })}
                className="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white font-mono text-[11px]"
              />
              {imageUrl && (
                <div className="mt-1.5 p-2 rounded-lg bg-white border border-slate-200 inline-block max-w-full">
                  <img
                    src={imageUrl}
                    alt={tx({ vi: 'Xem trước đồ thị câu hỏi', en: 'Question diagram preview', zh: '题目配图预览' })}
                    className="max-h-44 rounded object-contain"
                  />
                </div>
              )}
            </div>

            <div>
              <label className="block font-bold text-ink-700 mb-1">
                {tx({
                  vi: 'Lời giải / Giải thích đáp án (hiện khi cho phép xem lại bài)',
                  en: 'Solution / Explanation (shown when post-exam review is enabled)',
                  zh: '答案解析（开启考后复盘查看时显示）',
                })}
              </label>
              <textarea
                rows={2}
                value={explanation}
                onChange={(e) => setExplanation(e.target.value)}
                placeholder={tx({
                  vi: 'Giải thích ngắn gọn lý do chọn đáp án đúng (hỗ trợ $...$)...',
                  en: 'Briefly explain why the answer is correct (supports $...$)...',
                  zh: '简要说明正确答案的推导逻辑（支持 $...$）...',
                })}
                className="w-full p-2.5 rounded-lg border border-slate-300 bg-white text-xs"
              />
            </div>
          </div>

          {/* Dynamic Variables Block */}
          <div className="bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-2">
            <div className="flex items-center justify-between gap-2">
              <span className="font-bold text-ink-800 flex items-center gap-1.5 flex-wrap">
                <span>{tx({ vi: 'Biến số động cá nhân hóa theo MSSV ({a}, {b})', en: 'Per-Student Dynamic Variables ({a}, {b})', zh: '按学号动态生成的变量 ({a}, {b})' })}</span>
                <InfoHint
                  title={tx({
                    vi: 'Cách tạo số liệu riêng cho từng sinh viên',
                    en: 'Generate Unique Numbers Per Student',
                    zh: '为每位学生生成独立数值参数',
                  })}
                  text={tx({
                    vi: '• Tính năng chống nhìn bài: mỗi sinh viên nhận một bộ số liệu khác nhau tính theo Mã số sinh viên.\n• Ví dụ: Bấm "+ Thêm biến" đặt tên a từ 10 đến 50 (Bước nhảy 5). Trong đề viết: "Cho mức giá P = {a}...". Khi thi, hệ thống tự thay {a} thành số riêng cho từng em (bỏ trống nếu câu hỏi không cần biến số).',
                    en: '• Anti-copying feature: each student receives deterministic custom values seeded by their Student ID.\n• Example: Click "+ Add Variable", set a from 10 to 50 (Step 5). Write "Given price P = {a}..." in the stem. Leave empty if not needed.',
                    zh: '• 防抄袭功能：系统根据每位学生的学号生成专属数值参数。\n• 示例：点击“+ 添加变量”，设置 a 范围为 10 到 50（步长 5），在题干中写 "设价格 P = {a}..."。无需动态数值时可留空。',
                  })}
                />
              </span>
              <button
                type="button"
                onClick={() =>
                  setDynamicVars((prev) => [
                    ...prev,
                    {
                      name: prev.length === 0 ? 'a' : prev.length === 1 ? 'b' : 'c',
                      min: 10,
                      max: 50,
                      step: 5,
                    },
                  ])
                }
                className="px-2.5 py-1 rounded-lg bg-white border border-slate-300 text-brand-700 font-bold flex items-center gap-1 shrink-0 whitespace-nowrap"
              >
                <Plus className="w-3 h-3" /> {tx({ vi: 'Thêm biến', en: 'Add Variable', zh: '添加变量' })}
              </button>
            </div>
            {dynamicVars.map((dv, idx) => (
              <div key={idx} className="grid grid-cols-5 gap-1.5 sm:gap-2 items-center">
                <input
                  value={dv.name}
                  onChange={(e) =>
                    setDynamicVars((prev) =>
                      prev.map((x, i) => (i === idx ? { ...x, name: e.target.value } : x)),
                    )
                  }
                  className="min-w-0 px-2 py-1.5 border rounded-lg font-mono font-bold"
                  placeholder="a"
                />
                <input
                  type="number"
                  step="0.1"
                  value={dv.min}
                  onChange={(e) =>
                    setDynamicVars((prev) =>
                      prev.map((x, i) =>
                        i === idx ? { ...x, min: Number(e.target.value) } : x,
                      ),
                    )
                  }
                  className="min-w-0 px-2 py-1.5 border rounded-lg font-mono"
                  placeholder="Min"
                />
                <input
                  type="number"
                  step="0.1"
                  value={dv.max}
                  onChange={(e) =>
                    setDynamicVars((prev) =>
                      prev.map((x, i) =>
                        i === idx ? { ...x, max: Number(e.target.value) } : x,
                      ),
                    )
                  }
                  className="min-w-0 px-2 py-1.5 border rounded-lg font-mono"
                  placeholder="Max"
                />
                <input
                  type="number"
                  step="0.1"
                  value={dv.step}
                  onChange={(e) =>
                    setDynamicVars((prev) =>
                      prev.map((x, i) =>
                        i === idx ? { ...x, step: Number(e.target.value) } : x,
                      ),
                    )
                  }
                  className="min-w-0 px-2 py-1.5 border rounded-lg font-mono"
                  placeholder={tx({ vi: 'Bước', en: 'Step', zh: '步长' })}
                />
                <button
                  type="button"
                  onClick={() =>
                    setDynamicVars((prev) => prev.filter((_, i) => i !== idx))
                  }
                  className="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg justify-self-center"
                >
                  <Trash2 className="w-4 h-4" />
                </button>
              </div>
            ))}
          </div>

          {/* SINGLE / MULTI CHOICE */}
          {(type === 'SINGLE_CHOICE' || type === 'MULTI_CHOICE') && (
            <div className="space-y-2 bg-slate-50 border border-slate-200 rounded-xl p-3">
              <div className="flex items-center justify-between gap-2 flex-wrap">
                <p className="font-bold text-ink-800">
                  {tx({
                    vi: 'Các phương án lựa chọn (tích chọn đáp án đúng):',
                    en: 'Answer Choices (check the correct answer):',
                    zh: '选项设置（勾选正确答案）：',
                  })}
                </p>
                <span className="inline-flex items-center gap-1 text-[11px] font-semibold text-ink-600">
                  <span>{tx({ vi: 'Ghim cuối', en: 'Pin Last', zh: '固定末尾' })}</span>
                  <InfoHint
                    title={tx({ vi: 'Chức năng Ghim cuối', en: 'Pin Last Option', zh: '固定末尾选项功能' })}
                    text={tx({
                      vi: '• Dùng cho các phương án như "Tất cả đều đúng", "Tất cả đều sai", "Cả A và B đều đúng".\n• Khi đề thi bật chế độ trộn đáp án A/B/C/D, các phương án tích "Ghim cuối" sẽ luôn được giữ cố định ở vị trí D (cuối cùng), không bị tráo lên trên.',
                      en: '• Ideal for options like "All of the above", "None of the above", or "Both A and B".\n• When option shuffling is enabled, pinned options always stay at the bottom position (D).',
                      zh: '• 适用于“以上皆对”、“以上皆错”或“A 和 B 均正确”等选项。\n• 开启选项乱序时，勾选“固定末尾”的选项将始终保留在最后一个位置，不会被随机打乱。',
                    })}
                  />
                </span>
              </div>
              {options.map((opt, idx) => {
                const isCorrect = correctOptionIds.includes(opt.id);
                return (
                  <div key={opt.id} className="flex items-center gap-2">
                    <input
                      type={type === 'SINGLE_CHOICE' ? 'radio' : 'checkbox'}
                      name="correct-choice"
                      checked={isCorrect}
                      onChange={() => {
                        if (type === 'SINGLE_CHOICE') {
                          setCorrectOptionIds([opt.id]);
                        } else {
                          setCorrectOptionIds((prev) =>
                            isCorrect
                              ? prev.filter((id) => id !== opt.id)
                              : [...prev, opt.id],
                          );
                        }
                      }}
                    />
                    <input
                      value={opt.text}
                      onChange={(e) =>
                        setOptions((prev) =>
                          prev.map((o, i) =>
                            i === idx ? { ...o, text: e.target.value } : o,
                          ),
                        )
                      }
                      className="flex-1 min-w-0 px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white"
                    />
                    <label className="text-[11px] flex items-center gap-1 shrink-0 whitespace-nowrap">
                      <input
                        type="checkbox"
                        checked={Boolean(opt.pinLast)}
                        onChange={(e) =>
                          setOptions((prev) =>
                            prev.map((o, i) =>
                              i === idx ? { ...o, pinLast: e.target.checked } : o,
                            ),
                          )
                        }
                      />
                      {tx({ vi: 'Ghim cuối', en: 'Pin Last', zh: '固定末尾' })}
                    </label>
                  </div>
                );
              })}
            </div>
          )}

          {/* FILL_IN_BLANK */}
          {type === 'FILL_IN_BLANK' && (
            <div className="space-y-3 bg-slate-50 border border-slate-200 rounded-xl p-3">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <span className="font-bold text-ink-800 flex items-center gap-1.5">
                  <span>
                    {tx({
                      vi: `Đáp án các Ô trống (${detectedBlankCount} ô đã nhận diện)`,
                      en: `Blank Answers (${detectedBlankCount} blanks detected)`,
                      zh: `填空答案（已识别 ${detectedBlankCount} 个空）`,
                    })}
                  </span>
                  <InfoHint
                    title={tx({
                      vi: 'Cách nhập đáp án & chấm điểm ô trống',
                      en: 'Entering Blank Answers & Grading',
                      zh: '填空答案输入与评分规则',
                    })}
                    text={tx({
                      vi: '• Nếu 1 ô trống chấp nhận nhiều từ/cách viết đúng, ngăn cách bằng dấu | (VD: labor | labour).\n• Hệ thống tự động bỏ qua khoảng trắng thừa đầu/cuối và không phân biệt HOA/thường (trừ khi thầy/cô tích "Phân biệt HOA/thường").\n• Mặc định: đúng ô nào tính điểm ô đó (VD câu 1đ có 2 ô → mỗi ô 0.5đ).',
                      en: '• Separate multiple accepted variations with | (e.g. labor | labour).\n• Leading/trailing whitespace is trimmed and case is ignored unless "Case-sensitive" is checked.\n• By default, partial credit is awarded per blank (e.g., 1 pt / 2 blanks = 0.5 pt each).',
                      zh: '• 若同一空格接受多个同义词或拼写，请用 | 分隔（例如：labor | labour）。\n• 系统自动忽略首尾多余空格并忽略大小写（除非勾选“区分大小写”）。\n• 默认按空给分（例如 1 分题含 2 空，每答对 1 空得 0.5 分）。',
                    })}
                  />
                </span>
                {detectedBlankCount > 0 && (
                  <span className="text-[11px] font-mono font-bold text-brand-700 bg-brand-50 border border-brand-200 px-2 py-0.5 rounded">
                    {((Number(points) || 1) / detectedBlankCount).toFixed(2)}
                    {tx({ vi: 'đ / ô', en: ' pts / blank', zh: ' 分 / 空' })}
                  </span>
                )}
              </div>

              {detectedBlankCount === 0 ? (
                <div className="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2.5 text-amber-900 text-xs">
                  {tx({
                    vi: 'Chưa thấy ô trống nào trong nội dung câu hỏi. Thầy/cô hãy gõ ',
                    en: 'No blanks detected in the prompt yet. Type ',
                    zh: '题目中尚未检测到空格。请输入 ',
                  })}
                  <code className="font-mono font-bold bg-white px-1 rounded">_____</code>{' '}
                  {tx({
                    vi: '(ít nhất 3 dấu gạch dưới) hoặc bấm nút ',
                    en: '(at least 3 underscores) or click ',
                    zh: '（至少 3 个下划线）或点击上方的 ',
                  })}
                  <strong>{tx({ vi: '+ Chèn ô trống (_____)', en: '+ Insert Blank (_____)', zh: '+ 插入空格 (_____)' })}</strong>
                  {tx({ vi: ' ở trên.', en: ' above.', zh: ' 按钮。' })}
                </div>
              ) : (
                <>
                  <div className="space-y-2">
                    {Array.from({ length: detectedBlankCount }, (_, idx) => (
                      <div
                        key={idx}
                        className="bg-white border border-slate-200 rounded-lg p-2.5 space-y-1.5"
                      >
                        <div className="flex flex-wrap items-center justify-between gap-2">
                          <span className="font-extrabold text-brand-800 text-xs">
                            {tx({ vi: `Ô trống #${idx + 1}`, en: `Blank #${idx + 1}`, zh: `第 #${idx + 1} 空` })}
                          </span>
                          <label className="flex items-center gap-1.5 text-[11px] font-semibold text-ink-600 cursor-pointer">
                            <input
                              type="checkbox"
                              checked={Boolean(blankCaseFlags[idx])}
                              onChange={(e) =>
                                setBlankCaseFlags((prev) => {
                                  const next = [...prev];
                                  next[idx] = e.target.checked;
                                  return next;
                                })
                              }
                            />
                            <span>{tx({ vi: 'Phân biệt HOA/thường', en: 'Case-sensitive', zh: '区分大小写' })}</span>
                          </label>
                        </div>
                        <input
                          type="text"
                          value={blankInputs[idx] ?? ''}
                          onChange={(e) => {
                            const val = e.target.value;
                            setBlankInputs((prev) => {
                              const next = [...prev];
                              next[idx] = val;
                              return next;
                            });
                            if (formError) setFormError(null);
                          }}
                          placeholder={tx({
                            vi: `Nhập đáp án Ô #${idx + 1} (dùng | nếu có nhiều đáp án đúng, VD: labor | labour)`,
                            en: `Enter answer for Blank #${idx + 1} (separate alternatives with |, e.g. labor | labour)`,
                            zh: `输入第 #${idx + 1} 空答案（多个正确答案请用 | 分隔，如 labor | labour）`,
                          })}
                          className="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-semibold text-xs"
                        />
                      </div>
                    ))}
                  </div>

                  <label className="flex items-center gap-2 text-xs font-semibold text-ink-700 cursor-pointer pt-1">
                    <input
                      type="checkbox"
                      checked={blankAllOrNothing}
                      onChange={(e) => setBlankAllOrNothing(e.target.checked)}
                    />
                    <span>
                      {tx({
                        vi: 'Chỉ tính điểm khi sinh viên điền đúng TẤT CẢ các ô trống (tắt = đúng ô nào tính điểm ô đó)',
                        en: 'All-or-nothing scoring (off = partial credit per blank)',
                        zh: '全对才得分（关闭则按答对空格数给分）',
                      })}
                    </span>
                  </label>

                  {/* Live Student Preview */}
                  <div className="bg-white border border-slate-200 rounded-lg p-3 space-y-1.5">
                    <div className="text-[11px] font-bold uppercase tracking-wider text-ink-500">
                      {tx({
                        vi: 'Xem trước giao diện sinh viên làm bài',
                        en: 'Student Exam View Preview',
                        zh: '学生端作答界面预览',
                      })}
                    </div>
                    <div className="text-sm leading-loose text-ink-900 flex flex-wrap items-center gap-1.5">
                      {blankSegments.map((seg, idx) => (
                        <React.Fragment key={idx}>
                          {seg && <span className="whitespace-pre-wrap">{seg}</span>}
                          {idx < detectedBlankCount && (
                            <span className="inline-flex items-center px-2.5 py-0.5 rounded-md border-2 border-dashed border-brand-400 bg-brand-50 text-brand-700 font-mono text-xs font-bold">
                              {tx({ vi: `Ô #${idx + 1}`, en: `Blank #${idx + 1}`, zh: `空 #${idx + 1}` })}
                            </span>
                          )}
                        </React.Fragment>
                      ))}
                    </div>
                  </div>
                </>
              )}
            </div>
          )}

          {/* TRUE_FALSE */}
          {type === 'TRUE_FALSE' && (
            <div className="space-y-2 bg-slate-50 border border-slate-200 rounded-xl p-3">
              <p className="font-bold text-ink-800">
                {tx({ vi: '4 mệnh đề Đúng/Sai:', en: '4 True/False Statements:', zh: '4 个判断题子命题：' })}
              </p>
              {trueFalseItems.map((tf, idx) => (
                <div key={tf.id} className="flex items-center gap-2">
                  <input
                    value={tf.statement}
                    onChange={(e) =>
                      setTrueFalseItems((prev) =>
                        prev.map((x, i) =>
                          i === idx ? { ...x, statement: e.target.value } : x,
                        ),
                      )
                    }
                    className="flex-1 min-w-0 px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white"
                  />
                  <select
                    value={tf.answer ? 'T' : 'F'}
                    onChange={(e) =>
                      setTrueFalseItems((prev) =>
                        prev.map((x, i) =>
                          i === idx ? { ...x, answer: e.target.value === 'T' } : x,
                        ),
                      )
                    }
                    className="px-2 py-1.5 rounded-lg border border-slate-300 font-bold shrink-0"
                  >
                    <option value="T">{tx({ vi: 'ĐÚNG', en: 'TRUE', zh: '正确' })}</option>
                    <option value="F">{tx({ vi: 'SAI', en: 'FALSE', zh: '错误' })}</option>
                  </select>
                </div>
              ))}
            </div>
          )}

          {/* NUMERICAL */}
          {type === 'NUMERICAL' && (
            <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-slate-50 border border-slate-200 rounded-xl p-3">
              <div>
                <label className="flex items-center gap-1.5 font-bold mb-1">
                  <span>{tx({ vi: 'Biểu thức đáp án', en: 'Answer Formula', zh: '答案计算公式' })}</span>
                  <InfoHint
                    title={tx({
                      vi: 'Cách nhập công thức đáp án số',
                      en: 'How to Enter Numerical Formulas',
                      zh: '数值公式输入说明',
                    })}
                    text={tx({
                      vi: '• Có thể gõ 1 con số cố định (ví dụ: 42.5) hoặc công thức toán theo biến số động đã khai báo ở trên.\n• Ví dụ: "2 * a + b / 10" hoặc "round((a - b) * 0.5, 2)". Máy sẽ tự tính đáp án đúng riêng cho từng sinh viên.',
                      en: '• Enter a fixed number (e.g. 42.5) or a formula using your dynamic variables.\n• Example: "2 * a + b / 10" or "round((a - b) * 0.5, 2)". The system calculates each student\'s exact answer automatically.',
                      zh: '• 可输入固定数字（如 42.5）或引用上方定义的动态变量编写公式。\n• 示例："2 * a + b / 10" 或 "round((a - b) * 0.5, 2)"。系统将为每位学生自动计算专属标准答案。',
                    })}
                  />
                </label>
                <input
                  value={numericalFormula}
                  onChange={(e) => setNumericalFormula(e.target.value)}
                  className="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-mono"
                />
              </div>
              <div>
                <label className="flex items-center gap-1.5 font-bold mb-1">
                  <span>{tx({ vi: 'Đơn vị tính', en: 'Unit', zh: '计量单位' })}</span>
                  <InfoHint
                    title={tx({
                      vi: 'Đơn vị hiển thị cạnh ô điền số',
                      en: 'Display Unit Beside Input',
                      zh: '显示在输入框旁的单位',
                    })}
                    text={tx({
                      vi: 'Ví dụ: %, triệu đồng, sản phẩm. Sinh viên chỉ cần nhập con số, không phải tự gõ lại chữ đơn vị.',
                      en: 'e.g. %, USD, units. Students only type the number without the unit label.',
                      zh: '例如：%、元、件。学生只需输入数字，无需手动输入单位文字。',
                    })}
                  />
                </label>
                <input
                  value={numericalUnit}
                  onChange={(e) => setNumericalUnit(e.target.value)}
                  className="w-full px-2.5 py-1.5 rounded-lg border border-slate-300"
                />
              </div>
              <div>
                <label className="flex items-center gap-1.5 font-bold mb-1">
                  <span>{tx({ vi: 'Dung sai (±)', en: 'Tolerance (±)', zh: '允许误差 (±)' })}</span>
                  <InfoHint
                    title={tx({
                      vi: 'Khoảng sai số làm tròn được chấp nhận',
                      en: 'Accepted Rounding Tolerance',
                      zh: '可接受的舍入误差范围',
                    })}
                    text={tx({
                      vi: '• Ví dụ: Nếu đáp án đúng là 10.33 và Dung sai là 0.05, thì sinh viên gõ từ 10.28 đến 10.38 đều được tính trọn điểm.\n• Rất hữu ích để tránh chấm sai oan do sinh viên làm tròn số thập phân.',
                      en: '• Example: If the exact answer is 10.33 and Tolerance is 0.05, any input from 10.28 to 10.38 receives full credit.\n• Prevents unfair deductions caused by minor decimal rounding.',
                      zh: '• 示例：若标准答案为 10.33，容差设为 0.05，则输入 10.28 至 10.38 之间均计为满分。\n• 有效避免因保留小数位数不同而导致的误判。',
                    })}
                  />
                </label>
                <input
                  type="number"
                  step="0.01"
                  value={tolerance}
                  onChange={(e) => setTolerance(Number(e.target.value))}
                  className="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-mono"
                />
              </div>
            </div>
          )}

          {/* ESSAY Micro-Essay + Rubric + Live Tester */}
          {type === 'ESSAY' && (
            <div className="space-y-3 bg-brand-50/50 border border-brand-200 rounded-xl p-3.5">
              <div className="grid grid-cols-1 sm:grid-cols-3 gap-2">
                <div className="sm:col-span-2 min-w-0">
                  <label className="block font-bold text-ink-800 mb-1">
                    {tx({
                      vi: 'Đáp án mẫu ngắn (1–2 câu chuẩn Micro-Essay)',
                      en: 'Short Model Answer (1–2 sentences)',
                      zh: '简短标准答案（1–2 句）',
                    })}
                  </label>
                  <input
                    value={sampleAnswer}
                    onChange={(e) => setSampleAnswer(e.target.value)}
                    className="w-full min-w-0 px-3 py-1.5 rounded-lg border border-slate-300 bg-white"
                  />
                </div>
                <div className="min-w-0">
                  <label className="block font-bold text-ink-800 mb-1">
                    {tx({ vi: 'Giới hạn ký tự', en: 'Character Limit', zh: '字数上限' })}
                  </label>
                  <input
                    type="number"
                    min={100}
                    max={500}
                    value={maxChars}
                    onChange={(e) => setMaxChars(Number(e.target.value))}
                    className="w-full min-w-0 px-3 py-1.5 rounded-lg border border-slate-300 font-mono bg-white"
                  />
                </div>
              </div>

              <div className="space-y-2">
                <div className="flex items-center justify-between gap-2">
                  <span className="font-bold text-ink-800 flex items-center gap-1.5 flex-wrap">
                    <span>
                      {tx({
                        vi: 'Bảng Ý chấm Rubric Từ khóa – Từ đồng nghĩa',
                        en: 'Keyword & Synonym Grading Rubric',
                        zh: '关键词与同义表达评分表 (Rubric)',
                      })}
                    </span>
                    <InfoHint
                      title={tx({
                        vi: 'Cách hệ thống chấm Tự luận Tự động',
                        en: 'How Auto-Essay Rubric Grading Works',
                        zh: '简答题自动评分原理',
                      })}
                      text={tx({
                        vi: '• Chia đáp án thành nhiều Ý chấm điểm nhỏ (mỗi dòng là 1 ý kèm số điểm).\n• Cụm từ chấp nhận: Liệt kê các cách diễn đạt đúng cách nhau bằng dấu phẩy (ví dụ: "cầu giảm, lượng cầu giảm"). Sinh viên viết trúng 1 cụm bất kỳ sẽ ăn điểm ý đó.\n• Từ đối lập bị chặn: Nếu sinh viên viết nhầm từ trái nghĩa (ví dụ: "cầu tăng"), máy sẽ chặn không cho điểm ý này.',
                        en: '• Split the model answer into granular criteria rows with assigned points.\n• Accepted Phrases: Comma-separated valid expressions (e.g. "demand falls, lower demand"). Matching any awards that criterion\'s points.\n• Opposite Traps: Comma-separated contradictions (e.g. "demand rises") that block credit if written.',
                        zh: '• 将标准答案拆分为多个得分点（每行对应 1 个得分点及分值）。\n• 可接受短语：用逗号分隔正确表达（如“需求减少, 需求量下降”），命中任意一项即可得分。\n• 互斥反义词：若学生写出相反结论（如“需求增加”），系统将拦截并扣除此项得分。',
                      })}
                    />
                  </span>
                  <button
                    type="button"
                    onClick={() =>
                      setGradingRubric((prev) => [
                        ...prev,
                        {
                          id: `slot_${Date.now()}`,
                          label: tx({
                            vi: `Ý ${prev.length + 1}`,
                            en: `Criterion ${prev.length + 1}`,
                            zh: `得分点 ${prev.length + 1}`,
                          }),
                          points: 0.5,
                          acceptedPhrases: [],
                          oppositeTerms: [],
                        },
                      ])
                    }
                    className="px-2 py-1 rounded bg-white border border-brand-300 text-brand-700 font-bold shrink-0 whitespace-nowrap"
                  >
                    {tx({ vi: '+ Thêm Ý', en: '+ Add Criterion', zh: '+ 添加得分点' })}
                  </button>
                </div>

                <p className="text-[11px] text-ink-600 leading-relaxed">
                  {tx({
                    vi: 'Nhập từ khóa cần có vào ô ',
                    en: 'Enter required keywords in ',
                    zh: '请在 ',
                  })}
                  <strong>{tx({ vi: 'Cụm từ chấp nhận', en: 'Accepted Phrases', zh: '可接受短语' })}</strong>{' '}
                  {tx({
                    vi: '(ngăn cách dấu phẩy, không phân biệt HOA/thường). Nếu để trống ô này, hệ thống sẽ tự dùng ',
                    en: '(comma-separated, case-insensitive). If left blank, the grader falls back to ',
                    zh: '栏输入所需关键词（逗号分隔，不区分大小写）。若留空，系统将自动使用上方的 ',
                  })}
                  <strong>{tx({ vi: 'Tên ý / Từ khóa', en: 'Criterion Label', zh: '得分点名称' })}</strong>
                  {tx({ vi: ' ở dòng trên để chấm.', en: ' above.', zh: ' 进行匹配评分。' })}
                </p>

                {gradingRubric.map((slot, idx) => (
                  <div
                    key={slot.id}
                    className="bg-white border border-slate-200 rounded-lg p-2.5 space-y-2"
                  >
                    <div className="flex gap-2">
                      <input
                        value={slot.label}
                        onChange={(e) =>
                          setGradingRubric((prev) =>
                            prev.map((s, i) =>
                              i === idx ? { ...s, label: e.target.value } : s,
                            ),
                          )
                        }
                        className="flex-1 min-w-0 px-2 py-1 border rounded font-semibold"
                        placeholder={tx({ vi: 'Tên ý chấm', en: 'Criterion name', zh: '得分点名称' })}
                      />
                      <input
                        type="number"
                        step="0.25"
                        value={slot.points}
                        onChange={(e) =>
                          setGradingRubric((prev) =>
                            prev.map((s, i) =>
                              i === idx ? { ...s, points: Number(e.target.value) } : s,
                            ),
                          )
                        }
                        className="w-16 sm:w-20 px-2 py-1 border rounded font-mono font-bold shrink-0"
                      />
                      <button
                        type="button"
                        onClick={() =>
                          setGradingRubric((prev) => prev.filter((_, i) => i !== idx))
                        }
                        className="text-rose-600 px-1.5 shrink-0"
                      >
                        <Trash2 className="w-3.5 h-3.5" />
                      </button>
                    </div>
                    <input
                      value={slot.acceptedPhrases.join(', ')}
                      onChange={(e) =>
                        setGradingRubric((prev) =>
                          prev.map((s, i) =>
                            i === idx
                              ? {
                                  ...s,
                                  acceptedPhrases: e.target.value
                                    .split(',')
                                    .map((x) => x.trim())
                                    .filter(Boolean),
                                }
                              : s,
                          ),
                        )
                      }
                      className="w-full px-2 py-1 border rounded text-[11px]"
                      placeholder={tx({
                        vi: 'Cụm từ chấp nhận (ngăn cách dấu phẩy), VD: cung tiền giảm, ms giảm',
                        en: 'Accepted phrases (comma-separated), e.g. money supply falls, lower ms',
                        zh: '可接受短语（逗号分隔），例如：货币供应减少, ms 下降',
                      })}
                    />
                    <input
                      value={(slot.oppositeTerms ?? []).join(', ')}
                      onChange={(e) =>
                        setGradingRubric((prev) =>
                          prev.map((s, i) =>
                            i === idx
                              ? {
                                  ...s,
                                  oppositeTerms: e.target.value
                                    .split(',')
                                    .map((x) => x.trim())
                                    .filter(Boolean),
                                }
                              : s,
                          ),
                        )
                      }
                      className="w-full px-2 py-1 border rounded text-[11px] bg-rose-50/40"
                      placeholder={tx({
                        vi: 'Từ đối lập bị chặn (tùy chọn), VD: cung tiền tăng, sang trái',
                        en: 'Blocked opposite terms (optional), e.g. money supply rises, shift left',
                        zh: '拦截反义词（可选），例如：货币供应增加, 向左移动',
                      })}
                    />
                  </div>
                ))}
              </div>

              {/* Live Rubric Tester */}
              <div className="bg-white border border-brand-200 rounded-lg p-2.5 space-y-2">
                <div className="font-bold text-brand-800 flex items-center gap-1.5">
                  <FlaskConical className="w-3.5 h-3.5" />
                  {tx({
                    vi: 'Trình Chấm thử Rubric Tức thì (Live Rubric Tester)',
                    en: 'Live Rubric Tester',
                    zh: '实时评分标准测试器',
                  })}
                </div>
                <div className="flex gap-2">
                  <input
                    value={testEssaySample}
                    onChange={(e) => setTestEssaySample(e.target.value)}
                    placeholder={tx({
                      vi: 'Nhập thử câu trả lời của sinh viên để test Rubric...',
                      en: 'Type a sample student answer to test the Rubric...',
                      zh: '输入示例学生答案以测试评分规则...',
                    })}
                    className="flex-1 min-w-0 px-2.5 py-1.5 border rounded-lg"
                  />
                  <button
                    type="button"
                    onClick={handleRunLiveRubricTest}
                    className="px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold shrink-0 whitespace-nowrap"
                  >
                    {tx({ vi: 'Chấm thử', en: 'Test Grade', zh: '试评' })}
                  </button>
                </div>
                {testResultText && (
                  <p className="text-[11px] font-semibold text-support-700 bg-support-50 px-2.5 py-1.5 rounded">
                    {testResultText}
                  </p>
                )}
              </div>
            </div>
          )}

          {/* AI Honeypot Config */}
          <div className="bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-2">
            <span className="font-bold text-ink-700 flex items-center gap-1.5 flex-wrap">
              <span>{tx({ vi: 'Cấu hình Bẫy AI Honeypot (Tùy chọn)', en: 'AI Honeypot Trap Config (Optional)', zh: 'AI 蜜罐诱饵配置（可选）' })}</span>
              <InfoHint
                title={tx({
                  vi: 'Bẫy phát hiện dùng ChatGPT / AI giải hộ',
                  en: 'Detect Copy-Paste AI / ChatGPT Cheating',
                  zh: '检测复制粘贴求助 AI 作弊行为',
                })}
                text={tx({
                  vi: '• Không bắt buộc điền. Nếu dùng: ô bên trái cho phép chèn 1 câu chỉ dẫn ẩn (mắt thường sinh viên không thấy nhưng khi copy-paste toàn bộ đề sang ChatGPT, AI sẽ đọc nhầm và làm theo).\n• Nếu câu trả lời của sinh viên dính đúng "Từ khóa bẫy" hoặc chọn đúng "Đáp án bẫy", hệ thống sẽ gắn cờ đỏ Nghi vấn AI trên bảng Giám sát.',
                  en: '• Optional. Enter a hidden sr-only instruction on the left (invisible to students, but picked up when copy-pasted into ChatGPT).\n• If a student submits the trap keyword or picks the trap option, the Proctor panel flags the attempt for AI suspicion.',
                  zh: '• 可选配置。左侧可填入仅屏幕阅读器可见的隐藏指令（学生肉眼不可见，但整题复制给 AI 时会被识别执行）。\n• 若考生答案命中“诱饵关键词”或选择“诱饵选项”，监考面板将自动标记红旗预警。',
                })}
              />
            </span>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
              <input
                value={aiHoneypotText}
                onChange={(e) => setAiHoneypotText(e.target.value)}
                placeholder={tx({
                  vi: 'Chỉ dẫn ẩn sr-only trong DOM...',
                  en: 'Hidden sr-only instruction in DOM...',
                  zh: 'DOM 中隐藏的 sr-only 提示指令...',
                })}
                className="px-2.5 py-1.5 border rounded-lg bg-white"
              />
              {type === 'ESSAY' ? (
                <input
                  value={aiHoneypotKeyword}
                  onChange={(e) => setAiHoneypotKeyword(e.target.value)}
                  placeholder={tx({
                    vi: 'Từ khóa bẫy tự luận...',
                    en: 'Essay trap keyword...',
                    zh: '简答题诱饵关键词...',
                  })}
                  className="px-2.5 py-1.5 border rounded-lg bg-white"
                />
              ) : type === 'SINGLE_CHOICE' ? (
                <select
                  value={aiHoneypotOptionId}
                  onChange={(e) => setAiHoneypotOptionId(e.target.value)}
                  className="px-2.5 py-1.5 border rounded-lg bg-white"
                >
                  <option value="">
                    {tx({
                      vi: '-- Không gán đáp án bẫy AI --',
                      en: '-- No AI trap option --',
                      zh: '-- 不绑定 AI 诱饵选项 --',
                    })}
                  </option>
                  {options.map((o) => (
                    <option key={o.id} value={o.id}>
                      {tx({ vi: `Bẫy AI: ${o.text}`, en: `AI Trap: ${o.text}`, zh: `AI 诱饵：${o.text}` })}
                    </option>
                  ))}
                </select>
              ) : null}
            </div>
          </div>

          {formError && (
            <div className="rounded-xl border border-danger-200 bg-danger-50 px-3 py-2 text-xs font-bold text-danger-700">
              {formError}
            </div>
          )}

          </div>

          <div className="shrink-0 border-t border-slate-200 bg-slate-50 px-4 sm:px-5 py-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] flex justify-end gap-2 text-xs">
            <button
              type="button"
              onClick={onClose}
              className="px-4 py-2 rounded-xl border border-slate-300 bg-white font-bold text-ink-700 shrink-0 whitespace-nowrap"
            >
              {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
            </button>
            <button
              type="submit"
              data-tour="qeditor-submit"
              className="px-5 py-2 rounded-xl bg-brand-600 text-white font-bold hover:bg-brand-700 shrink-0 whitespace-nowrap"
            >
              {tx({ vi: 'Lưu câu hỏi', en: 'Save Question', zh: '保存题目' })}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
};

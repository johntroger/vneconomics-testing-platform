import React, { useRef, useState } from 'react';
import { FlaskConical, Image as ImageIcon, Plus, Sparkles, Trash2, Upload, X } from 'lucide-react';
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
  const [type, setType] = useState<QuestionType>(
    initialQuestion?.type ?? 'SINGLE_CHOICE',
  );
  const [chapterCategory, setChapterCategory] = useState(
    initialQuestion?.chapterCategory ??
      defaultChapter ??
      existingChapters[0] ??
      'Chương 1: Tổng quan',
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
      { id: 'opt1', text: 'Phương án A', pinLast: false },
      { id: 'opt2', text: 'Phương án B', pinLast: false },
      { id: 'opt3', text: 'Phương án C', pinLast: false },
      { id: 'opt4', text: 'Phương án D', pinLast: false },
    ],
  );
  const [correctOptionIds, setCorrectOptionIds] = useState<string[]>(
    initialQuestion?.correctOptionIds ?? ['opt1'],
  );

  const [trueFalseItems, setTrueFalseItems] = useState(
    initialQuestion?.trueFalseItems ?? [
      { id: 'tf1', statement: 'Mệnh đề 1', answer: true },
      { id: 'tf2', statement: 'Mệnh đề 2', answer: false },
      { id: 'tf3', statement: 'Mệnh đề 3', answer: true },
      { id: 'tf4', statement: 'Mệnh đề 4', answer: false },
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
        label: 'Ý 1: Trọng tâm kinh tế',
        points: 0.5,
        acceptedPhrases: ['tăng', 'dịch sang phải'],
        oppositeTerms: ['giảm', 'sang trái'],
      },
      {
        id: 'slot_2',
        label: 'Ý 2: Cơ chế giải thích',
        points: 0.5,
        acceptedPhrases: ['hàng hóa thay thế'],
        oppositeTerms: ['bổ sung'],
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
    chapterCategory: chapterCategory.trim() || 'Chương 1: Tổng quan',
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
      `Kết quả Engine (< 1ms): ${res.earnedPoints}/${res.maxPoints}đ — ${res.feedback}`,
    );
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!content.trim()) return;
    if (type === 'FILL_IN_BLANK') {
      if (detectedBlankCount === 0) {
        setFormError(
          'Câu hỏi điền từ cần có ít nhất 1 ô trống (gõ _____ hoặc bấm nút "+ Chèn ô trống").',
        );
        return;
      }
      const slots = buildBlankSlots();
      const emptyIdx = slots.findIndex((s) => s.acceptedAnswers.length === 0);
      if (emptyIdx !== -1) {
        setFormError(`Vui lòng nhập đáp án đúng cho Ô trống #${emptyIdx + 1}.`);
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
            {initialQuestion ? 'Chỉnh sửa câu hỏi' : 'Thêm câu hỏi mới vào Ngân hàng'}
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
                <span>Dạng câu hỏi</span>
                <InfoHint
                  title="Chọn loại câu hỏi phù hợp"
                  text={
                    '• Trắc nghiệm 1 đáp án: Sinh viên chọn duy nhất 1 phương án đúng (A/B/C/D).\n• Chọn nhiều đáp án: Có từ 2 đáp án đúng trở lên.\n• Đúng / Sai 4 mệnh đề: Mỗi câu gồm 4 ý nhỏ (a, b, c, d), sinh viên chọn Đúng hoặc Sai cho từng ý.\n• Điền số: Sinh viên tự gõ kết quả tính toán bằng số, máy tự chấm theo công thức và dung sai.\n• Điền từ vào chỗ trống: Sinh viên gõ trực tiếp từ/cụm từ vào các ô trống _____ ngay trong câu văn, máy tự chấm.\n• Tự luận cực ngắn: Sinh viên viết 1–2 câu, hệ thống tự chấm theo bảng từ khóa Rubric.'
                  }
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
                <option value="SINGLE_CHOICE">1. Trắc nghiệm 1 đáp án</option>
                <option value="MULTI_CHOICE">2a. Chọn nhiều đáp án</option>
                <option value="TRUE_FALSE">2b. Đúng / Sai 4 mệnh đề</option>
                <option value="NUMERICAL">3. Điền số (Biến số động)</option>
                <option value="FILL_IN_BLANK">3b. Điền từ vào chỗ trống (_____)</option>
                <option value="ESSAY">4. Tự luận cực ngắn (Rubric)</option>
              </select>
            </div>

            <div>
              <label className="flex items-center gap-1.5 font-bold text-ink-700 mb-1">
                <span>Mức độ</span>
                <InfoHint
                  title="Phân tầng độ khó (Dễ / TB / Khó)"
                  text={
                    '• Khi sinh viên vào thi, hệ thống sẽ tự động bốc đề cân bằng tỷ lệ câu Dễ – Trung bình – Khó trong mỗi chương.\n• Nhờ đó mọi sinh viên đều làm đề có độ khó tương đương nhau dù bộ câu hỏi được tráo khác nhau.'
                  }
                />
              </label>
              <select
                value={difficulty}
                onChange={(e) => setDifficulty(e.target.value as DifficultyLevel)}
                className="w-full h-10 px-2.5 rounded-xl border border-slate-300 font-semibold"
              >
                <option value="EASY">Dễ</option>
                <option value="MEDIUM">Trung bình</option>
                <option value="HARD">Khó</option>
              </select>
            </div>

            <div>
              <label className="flex items-center gap-1.5 font-bold text-ink-700 mb-1">
                <span>Điểm gốc</span>
                <InfoHint
                  title="Điểm mặc định của câu hỏi"
                  text={
                    '• Là điểm chuẩn của riêng câu hỏi này (ví dụ: 1 điểm).\n• Lưu ý: Khi đưa vào Ma trận Đề thi, nếu thầy/cô đặt mức "Điểm/câu" riêng cho từng Chương thì mức điểm trong Ma trận sẽ được ưu tiên áp dụng (trừ câu Tự luận luôn giữ thang điểm chi tiết theo Rubric).'
                  }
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
                  Chương / Chuyên đề
                </label>
                {existingChapters.length > 0 && (
                  <button
                    type="button"
                    onClick={() => {
                      if (!addingNewChapter) {
                        setAddingNewChapter(true);
                        setChapterCategory(`Chương ${existingChapters.length + 1}: `);
                      } else {
                        setAddingNewChapter(false);
                        setChapterCategory(existingChapters[0] ?? 'Chương 1: Tổng quan');
                      }
                    }}
                    className="text-[11px] font-bold text-brand-700 hover:underline flex items-center gap-1"
                  >
                    {addingNewChapter ? 'Chọn chương có sẵn' : '+ Thêm chương mới'}
                  </button>
                )}
              </div>
              {addingNewChapter || existingChapters.length === 0 ? (
                <input
                  type="text"
                  value={chapterCategory}
                  onChange={(e) => setChapterCategory(e.target.value)}
                  className="w-full h-10 px-3 rounded-xl border border-slate-300 font-semibold"
                  placeholder="Ví dụ: Chương 2: Cung - Cầu & Cân bằng"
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
                <span>Nhóm tương đương</span>
                <InfoHint
                  title="Chống trùng ý khi bốc đề ngẫu nhiên"
                  text={
                    '• Tùy chọn (có thể bỏ trống). Nếu thầy/cô soạn nhiều biến thể cùng hỏi 1 kiến thức (VD: cùng đặt tên nhóm là "cung_cau_1"), hệ thống sẽ ưu tiên chỉ bốc tối đa 1 câu trong nhóm đó cho mỗi sinh viên.'
                  }
                />
              </label>
              <input
                type="text"
                value={variantGroup}
                onChange={(e) => setVariantGroup(e.target.value)}
                className="w-full h-10 px-3 rounded-xl border border-slate-300 font-mono text-xs"
                placeholder="VD: nhom_1 (tùy chọn)"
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
                    <span>Hướng dẫn soạn câu Điền từ vào chỗ trống</span>
                  </span>
                  <button
                    type="button"
                    onClick={applyFillBlankExample}
                    className="px-2.5 py-1 rounded-lg bg-white border border-brand-300 text-brand-700 font-bold hover:bg-brand-100 transition-colors"
                  >
                    Dùng thử câu mẫu
                  </button>
                </div>
                <ol className="list-decimal list-inside space-y-1 text-ink-700 leading-relaxed">
                  <li>
                    Gõ hoặc dán câu hỏi từ Word vào ô bên dưới. Tại vị trí muốn chừa trống cho sinh viên gõ, dùng{' '}
                    <code className="px-1.5 py-0.5 rounded bg-white border border-brand-200 font-mono font-bold text-brand-800">
                      _____
                    </code>{' '}
                    (ít nhất 3 dấu gạch dưới) hoặc bấm nút <strong>+ Chèn ô trống</strong>.
                  </li>
                  <li>
                    Hệ thống tự động tách thành <strong>Ô #1, Ô #2...</strong> bên dưới để thầy/cô nhập đáp án đúng.
                  </li>
                </ol>
                <div className="rounded-lg bg-white border border-brand-200/80 px-2.5 py-2 text-[11px] text-ink-700">
                  <span className="font-bold text-ink-900">Ví dụ:</span>{' '}
                  <span className="font-mono">
                    Diversifying suppliers requires effective <strong className="text-brand-700">_____</strong> to maintain{' '}
                    <strong className="text-brand-700">_____</strong>.
                  </span>
                  <div className="text-ink-500 mt-0.5">
                    → Ô #1: <code>management | coordination</code> &nbsp;·&nbsp; Ô #2: <code>quality</code>
                  </div>
                </div>
              </div>
            )}

            <div className="flex items-center justify-between gap-2 mb-1">
              <label className="block font-bold text-ink-700">
                Nội dung câu hỏi (dùng {'{a}'}, {'{b}'} nếu gắn biến số động)
              </label>
              {type === 'FILL_IN_BLANK' && (
                <button
                  type="button"
                  onClick={insertBlankAtCursor}
                  className="px-2.5 py-1 rounded-lg bg-brand-50 border border-brand-300 text-brand-700 font-bold flex items-center gap-1 hover:bg-brand-100 shrink-0"
                >
                  <Plus className="w-3 h-3" /> Chèn ô trống (_____)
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
                  ? 'Ví dụ: Some suppliers struggle with logistics issues, and others face _____ _____ on their ends.'
                  : 'Nhập nội dung câu hỏi (hỗ trợ công thức Toán LaTeX dạng $P = 2Q + 10$)...'
              }
            />
            {content.includes('$') && (
              <div className="mt-2 rounded-xl border border-indigo-200 bg-indigo-50/40 p-2.5 text-xs">
                <span className="font-bold text-indigo-800 block mb-1">Xem trước công thức Toán (KaTeX):</span>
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
                  Chuẩn đầu ra (CLO) — tùy chọn
                </label>
                <input
                  type="text"
                  value={cloCode}
                  onChange={(e) => setCloCode(e.target.value.toUpperCase())}
                  placeholder="VD: CLO1, CLO2..."
                  className="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white font-mono text-xs"
                />
              </div>
              <div>
                <label className="block font-bold text-ink-700 mb-1">
                  Mức độ nhận thức (Bloom / Công văn 7991)
                </label>
                <select
                  value={bloomLevel}
                  onChange={(e) => setBloomLevel(e.target.value as BloomLevel | '')}
                  className="w-full h-9 px-2.5 rounded-lg border border-slate-300 bg-white font-semibold text-xs"
                >
                  <option value="">-- Chưa phân bậc Bloom --</option>
                  <option value="REMEMBER">1. Nhận biết (Remember)</option>
                  <option value="UNDERSTAND">2. Thông hiểu (Understand)</option>
                  <option value="APPLY">3. Vận dụng (Apply)</option>
                  <option value="ANALYZE">4. Vận dụng cao / Phân tích (Analyze)</option>
                </select>
              </div>
            </div>

            <div className="space-y-1.5">
              <div className="flex items-center justify-between gap-2">
                <label className="font-bold text-ink-700 flex items-center gap-1.5">
                  <ImageIcon className="w-3.5 h-3.5 text-brand-600" />
                  <span>Hình ảnh / Đồ thị đính kèm (tùy chọn)</span>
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
                    <Upload className="w-3 h-3" /> Tải ảnh lên
                  </button>
                  {imageUrl && (
                    <button
                      type="button"
                      onClick={() => setImageUrl('')}
                      className="px-2 py-1 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 font-bold"
                    >
                      Xóa ảnh
                    </button>
                  )}
                </div>
              </div>
              <input
                type="text"
                value={imageUrl}
                onChange={(e) => setImageUrl(e.target.value)}
                placeholder="Dán URL ảnh hoặc bấm 'Tải ảnh lên' (tự nén WebP nhẹ)"
                className="w-full h-9 px-3 rounded-lg border border-slate-300 bg-white font-mono text-[11px]"
              />
              {imageUrl && (
                <div className="mt-1.5 p-2 rounded-lg bg-white border border-slate-200 inline-block max-w-full">
                  <img
                    src={imageUrl}
                    alt="Xem trước đồ thị câu hỏi"
                    className="max-h-44 rounded object-contain"
                  />
                </div>
              )}
            </div>

            <div>
              <label className="block font-bold text-ink-700 mb-1">
                Lời giải / Giải thích đáp án (hiện khi cho phép xem lại bài)
              </label>
              <textarea
                rows={2}
                value={explanation}
                onChange={(e) => setExplanation(e.target.value)}
                placeholder="Giải thích ngắn gọn lý do chọn đáp án đúng (hỗ trợ $...$)..."
                className="w-full p-2.5 rounded-lg border border-slate-300 bg-white text-xs"
              />
            </div>
          </div>

          {/* Dynamic Variables Block */}
          <div className="bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-2">
            <div className="flex items-center justify-between gap-2">
              <span className="font-bold text-ink-800 flex items-center gap-1.5 flex-wrap">
                <span>Biến số động cá nhân hóa theo MSSV ({'{a}'}, {'{b}'})</span>
                <InfoHint
                  title="Cách tạo số liệu riêng cho từng sinh viên"
                  text={
                    '• Tính năng chống nhìn bài: mỗi sinh viên nhận một bộ số liệu khác nhau tính theo Mã số sinh viên.\n• Ví dụ: Bấm "+ Thêm biến" đặt tên a từ 10 đến 50 (Bước nhảy 5). Trong đề viết: "Cho mức giá P = {a}...". Khi thi, hệ thống tự thay {a} thành số riêng cho từng em (bỏ trống nếu câu hỏi không cần biến số).'
                  }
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
                <Plus className="w-3 h-3" /> Thêm biến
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
                  placeholder="Bước"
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
                  Các phương án lựa chọn (tích chọn đáp án đúng):
                </p>
                <span className="inline-flex items-center gap-1 text-[11px] font-semibold text-ink-600">
                  <span>Ghim cuối</span>
                  <InfoHint
                    title="Chức năng Ghim cuối"
                    text={
                      '• Dùng cho các phương án như "Tất cả đều đúng", "Tất cả đều sai", "Cả A và B đều đúng".\n• Khi đề thi bật chế độ trộn đáp án A/B/C/D, các phương án tích "Ghim cuối" sẽ luôn được giữ cố định ở vị trí D (cuối cùng), không bị tráo lên trên.'
                    }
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
                      Ghim cuối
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
                  <span>Đáp án các Ô trống ({detectedBlankCount} ô đã nhận diện)</span>
                  <InfoHint
                    title="Cách nhập đáp án & chấm điểm ô trống"
                    text={
                      '• Nếu 1 ô trống chấp nhận nhiều từ/cách viết đúng, ngăn cách bằng dấu | (VD: labor | labour).\n• Hệ thống tự động bỏ qua khoảng trắng thừa đầu/cuối và không phân biệt HOA/thường (trừ khi thầy/cô tích "Phân biệt HOA/thường").\n• Mặc định: đúng ô nào tính điểm ô đó (VD câu 1đ có 2 ô → mỗi ô 0.5đ).'
                    }
                  />
                </span>
                {detectedBlankCount > 0 && (
                  <span className="text-[11px] font-mono font-bold text-brand-700 bg-brand-50 border border-brand-200 px-2 py-0.5 rounded">
                    {((Number(points) || 1) / detectedBlankCount).toFixed(2)}đ / ô
                  </span>
                )}
              </div>

              {detectedBlankCount === 0 ? (
                <div className="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2.5 text-amber-900 text-xs">
                  Chưa thấy ô trống nào trong nội dung câu hỏi. Thầy/cô hãy gõ{' '}
                  <code className="font-mono font-bold bg-white px-1 rounded">_____</code> (ít nhất 3 dấu gạch dưới) hoặc bấm nút{' '}
                  <strong>+ Chèn ô trống (_____)</strong> ở trên.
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
                            Ô trống #{idx + 1}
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
                            <span>Phân biệt HOA/thường</span>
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
                          placeholder={`Nhập đáp án Ô #${idx + 1} (dùng | nếu có nhiều đáp án đúng, VD: labor | labour)`}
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
                    <span>Chỉ tính điểm khi sinh viên điền đúng TẤT CẢ các ô trống (tắt = đúng ô nào tính điểm ô đó)</span>
                  </label>

                  {/* Live Student Preview */}
                  <div className="bg-white border border-slate-200 rounded-lg p-3 space-y-1.5">
                    <div className="text-[11px] font-bold uppercase tracking-wider text-ink-500">
                      Xem trước giao diện sinh viên làm bài
                    </div>
                    <div className="text-sm leading-loose text-ink-900 flex flex-wrap items-center gap-1.5">
                      {blankSegments.map((seg, idx) => (
                        <React.Fragment key={idx}>
                          {seg && <span className="whitespace-pre-wrap">{seg}</span>}
                          {idx < detectedBlankCount && (
                            <span className="inline-flex items-center px-2.5 py-0.5 rounded-md border-2 border-dashed border-brand-400 bg-brand-50 text-brand-700 font-mono text-xs font-bold">
                              Ô #{idx + 1}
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
              <p className="font-bold text-ink-800">4 mệnh đề Đúng/Sai:</p>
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
                    <option value="T">ĐÚNG</option>
                    <option value="F">SAI</option>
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
                  <span>Biểu thức đáp án</span>
                  <InfoHint
                    title="Cách nhập công thức đáp án số"
                    text={
                      '• Có thể gõ 1 con số cố định (ví dụ: 42.5) hoặc công thức toán theo biến số động đã khai báo ở trên.\n• Ví dụ: "2 * a + b / 10" hoặc "round((a - b) * 0.5, 2)". Máy sẽ tự tính đáp án đúng riêng cho từng sinh viên.'
                    }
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
                  <span>Đơn vị tính</span>
                  <InfoHint
                    title="Đơn vị hiển thị cạnh ô điền số"
                    text="Ví dụ: %, triệu đồng, sản phẩm. Sinh viên chỉ cần nhập con số, không phải tự gõ lại chữ đơn vị."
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
                  <span>Dung sai (±)</span>
                  <InfoHint
                    title="Khoảng sai số làm tròn được chấp nhận"
                    text={
                      '• Ví dụ: Nếu đáp án đúng là 10.33 và Dung sai là 0.05, thì sinh viên gõ từ 10.28 đến 10.38 đều được tính trọn điểm.\n• Rất hữu ích để tránh chấm sai oan do sinh viên làm tròn số thập phân.'
                    }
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
                    Đáp án mẫu ngắn (1–2 câu chuẩn Micro-Essay)
                  </label>
                  <input
                    value={sampleAnswer}
                    onChange={(e) => setSampleAnswer(e.target.value)}
                    className="w-full min-w-0 px-3 py-1.5 rounded-lg border border-slate-300 bg-white"
                  />
                </div>
                <div className="min-w-0">
                  <label className="block font-bold text-ink-800 mb-1">
                    Giới hạn ký tự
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
                    <span>Bảng Ý chấm Rubric Từ khóa – Từ đồng nghĩa</span>
                    <InfoHint
                      title="Cách hệ thống chấm Tự luận Tự động"
                      text={
                        '• Chia đáp án thành nhiều Ý chấm điểm nhỏ (mỗi dòng là 1 ý kèm số điểm).\n• Cụm từ chấp nhận: Liệt kê các cách diễn đạt đúng cách nhau bằng dấu phẩy (ví dụ: "cầu giảm, lượng cầu giảm"). Sinh viên viết trúng 1 cụm bất kỳ sẽ ăn điểm ý đó.\n• Từ đối lập bị chặn: Nếu sinh viên viết nhầm từ trái nghĩa (ví dụ: "cầu tăng"), máy sẽ chặn không cho điểm ý này.'
                      }
                    />
                  </span>
                  <button
                    type="button"
                    onClick={() =>
                      setGradingRubric((prev) => [
                        ...prev,
                        {
                          id: `slot_${Date.now()}`,
                          label: `Ý ${prev.length + 1}`,
                          points: 0.5,
                          acceptedPhrases: [],
                          oppositeTerms: [],
                        },
                      ])
                    }
                    className="px-2 py-1 rounded bg-white border border-brand-300 text-brand-700 font-bold shrink-0 whitespace-nowrap"
                  >
                    + Thêm Ý
                  </button>
                </div>

                <p className="text-[11px] text-ink-600 leading-relaxed">
                  Nhập từ khóa cần có vào ô <strong>Cụm từ chấp nhận</strong> (ngăn cách dấu phẩy, không phân biệt HOA/thường). Nếu để trống ô này, hệ thống sẽ tự dùng <strong>Tên ý / Từ khóa</strong> ở dòng trên để chấm.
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
                        placeholder="Tên ý chấm"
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
                      placeholder="Cụm từ chấp nhận (ngăn cách dấu phẩy), VD: cung tiền giảm, ms giảm"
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
                      placeholder="Từ đối lập bị chặn (tùy chọn), VD: cung tiền tăng, sang trái"
                    />
                  </div>
                ))}
              </div>

              {/* Live Rubric Tester */}
              <div className="bg-white border border-brand-200 rounded-lg p-2.5 space-y-2">
                <div className="font-bold text-brand-800 flex items-center gap-1.5">
                  <FlaskConical className="w-3.5 h-3.5" />
                  Trình Chấm thử Rubric Tức thì (Live Rubric Tester)
                </div>
                <div className="flex gap-2">
                  <input
                    value={testEssaySample}
                    onChange={(e) => setTestEssaySample(e.target.value)}
                    placeholder="Nhập thử câu trả lời của sinh viên để test Rubric..."
                    className="flex-1 min-w-0 px-2.5 py-1.5 border rounded-lg"
                  />
                  <button
                    type="button"
                    onClick={handleRunLiveRubricTest}
                    className="px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold shrink-0 whitespace-nowrap"
                  >
                    Chấm thử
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
              <span>Cấu hình Bẫy AI Honeypot (Tùy chọn)</span>
              <InfoHint
                title="Bẫy phát hiện dùng ChatGPT / AI giải hộ"
                text={
                  '• Không bắt buộc điền. Nếu dùng: ô bên trái cho phép chèn 1 câu chỉ dẫn ẩn (mắt thường sinh viên không thấy nhưng khi copy-paste toàn bộ đề sang ChatGPT, AI sẽ đọc nhầm và làm theo).\n• Nếu câu trả lời của sinh viên dính đúng "Từ khóa bẫy" hoặc chọn đúng "Đáp án bẫy", hệ thống sẽ gắn cờ đỏ Nghi vấn AI trên bảng Giám sát.'
                }
              />
            </span>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
              <input
                value={aiHoneypotText}
                onChange={(e) => setAiHoneypotText(e.target.value)}
                placeholder="Chỉ dẫn ẩn sr-only trong DOM..."
                className="px-2.5 py-1.5 border rounded-lg bg-white"
              />
              {type === 'ESSAY' ? (
                <input
                  value={aiHoneypotKeyword}
                  onChange={(e) => setAiHoneypotKeyword(e.target.value)}
                  placeholder="Từ khóa bẫy tự luận..."
                  className="px-2.5 py-1.5 border rounded-lg bg-white"
                />
              ) : type === 'SINGLE_CHOICE' ? (
                <select
                  value={aiHoneypotOptionId}
                  onChange={(e) => setAiHoneypotOptionId(e.target.value)}
                  className="px-2.5 py-1.5 border rounded-lg bg-white"
                >
                  <option value="">-- Không gán đáp án bẫy AI --</option>
                  {options.map((o) => (
                    <option key={o.id} value={o.id}>
                      Bẫy AI: {o.text}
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
              Hủy
            </button>
            <button
              type="submit"
              data-tour="qeditor-submit"
              className="px-5 py-2 rounded-xl bg-brand-600 text-white font-bold hover:bg-brand-700 shrink-0 whitespace-nowrap"
            >
              Lưu câu hỏi
            </button>
          </div>
        </form>
      </div>
    </div>
  );
};

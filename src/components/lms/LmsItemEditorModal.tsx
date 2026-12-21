import React, { useMemo, useRef, useState } from 'react';
import {
  BookOpen,
  ExternalLink,
  FileText,
  Layers,
  Link2,
  ListChecks,
  Loader2,
  Plus,
  Sparkles,
  Trash2,
  Upload,
  Video,
  X,
} from 'lucide-react';
import { ModalTourButton } from '../common/ModalTourButton';
import { MathText } from '../common/MathText';
import { LMS_ITEM_MODAL_STEPS, MODAL_TOUR_IDS } from '../../data/modalGuidedTours';
import { useTranslation } from '../../i18n';
import type { Course, Exam, Question } from '../../types/exam';
import type {
  LmsFlashcard,
  LmsItem,
  LmsItemConfig,
  LmsItemType,
  LmsPracticeQuestion,
} from '../../types/lms';
import {
  convertQuestionsToFlashcards,
  convertQuestionsToPracticeSnapshot,
  formatFileSize,
  parseVideoEmbedUrl,
} from '../../utils/lmsHelpers';
import { instructorUploadLmsMaterial } from '../../services/lmsApi';

interface LmsItemEditorModalProps {
  classId: string;
  moduleId: string;
  initialItem?: LmsItem | null;
  courses: Course[];
  questions: Question[];
  exams: Exam[];
  defaultCourseId?: string;
  onClose: () => void;
  onSave: (payload: Partial<LmsItem> & { classId: string; moduleId: string; title: string }) => Promise<void>;
}

const ITEM_TYPE_META: {
  type: LmsItemType;
  label: { vi: string; en: string; zh: string };
  Icon: typeof FileText;
  color: string;
}[] = [
  {
    type: 'DOCUMENT',
    label: { vi: 'Tài liệu / PDF', en: 'Document / PDF', zh: '文档 / PDF' },
    Icon: FileText,
    color: 'border-blue-500 bg-blue-50 text-blue-700',
  },
  {
    type: 'VIDEO',
    label: { vi: 'Video bài giảng', en: 'Video Lecture', zh: '视频课程' },
    Icon: Video,
    color: 'border-rose-500 bg-rose-50 text-rose-700',
  },
  {
    type: 'ARTICLE',
    label: { vi: 'Bài đọc (KaTeX)', en: 'Article (KaTeX)', zh: '图文讲义' },
    Icon: BookOpen,
    color: 'border-emerald-500 bg-emerald-50 text-emerald-700',
  },
  {
    type: 'PRACTICE_QUIZ',
    label: { vi: 'Quiz ôn tập', en: 'Practice Quiz', zh: '练习测验' },
    Icon: ListChecks,
    color: 'border-indigo-500 bg-indigo-50 text-indigo-700',
  },
  {
    type: 'FLASHCARDS',
    label: { vi: 'Flashcards', en: 'Flashcards', zh: '记忆闪卡' },
    Icon: Layers,
    color: 'border-amber-500 bg-amber-50 text-amber-700',
  },
  {
    type: 'EXAM_LINK',
    label: { vi: 'Link Phòng thi', en: 'Exam Link', zh: '考场链接' },
    Icon: Link2,
    color: 'border-violet-500 bg-violet-50 text-violet-700',
  },
];

export const LmsItemEditorModal: React.FC<LmsItemEditorModalProps> = ({
  classId,
  moduleId,
  initialItem,
  courses,
  questions,
  exams,
  defaultCourseId,
  onClose,
  onSave,
}) => {
  const { tx } = useTranslation();
  const fileInputRef = useRef<HTMLInputElement | null>(null);

  const [itemType, setItemType] = useState<LmsItemType>(initialItem?.itemType || 'DOCUMENT');
  const [title, setTitle] = useState(initialItem?.title || '');
  const [summary, setSummary] = useState(initialItem?.summary || '');
  const [contentText, setContentText] = useState(initialItem?.contentText || '');
  const [fileUrl, setFileUrl] = useState(initialItem?.fileUrl || '');
  const [fileName, setFileName] = useState(initialItem?.fileName || '');
  const [fileSize, setFileSize] = useState(initialItem?.fileSize || 0);
  const [fileMime, setFileMime] = useState(initialItem?.fileMime || '');
  const [externalUrl, setExternalUrl] = useState(initialItem?.externalUrl || '');
  const [estimatedMinutes, setEstimatedMinutes] = useState(initialItem?.estimatedMinutes || 10);
  const [isPublished, setIsPublished] = useState(initialItem ? initialItem.isPublished : true);

  // Quiz & Flashcard config
  const [quizQuestions, setQuizQuestions] = useState<LmsPracticeQuestion[]>(
    initialItem?.config?.questions || [],
  );
  const [passPercent, setPassPercent] = useState(initialItem?.config?.passPercent ?? 70);
  const [shuffleQuestions, setShuffleQuestions] = useState(
    Boolean(initialItem?.config?.shuffleQuestions),
  );
  const [flashcards, setFlashcards] = useState<LmsFlashcard[]>(
    initialItem?.config?.flashcards || [],
  );
  const [newCardFront, setNewCardFront] = useState('');
  const [newCardBack, setNewCardBack] = useState('');
  const [newCardHint, setNewCardHint] = useState('');

  // Exam link
  const [selectedExamId, setSelectedExamId] = useState(initialItem?.config?.examId || '');

  // Bank import controls
  const [importCourseId, setImportCourseId] = useState(defaultCourseId || courses[0]?.id || '');
  const [importChapter, setImportChapter] = useState('ALL');
  const [importCount, setImportCount] = useState(10);

  const [uploading, setUploading] = useState(false);
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState('');

  const courseQuestions = useMemo(
    () =>
      questions.filter(
        (q) =>
          (!importCourseId || q.courseId === importCourseId) &&
          (q.type === 'SINGLE_CHOICE' ||
            q.type === 'MULTI_CHOICE' ||
            q.type === 'TRUE_FALSE' ||
            q.type === 'FILL_IN_BLANK'),
      ),
    [questions, importCourseId],
  );

  const chapters = useMemo(() => {
    const set = new Set<string>();
    courseQuestions.forEach((q) => {
      if (q.chapterCategory) set.add(q.chapterCategory);
    });
    return Array.from(set);
  }, [courseQuestions]);

  const videoPreview = useMemo(() => parseVideoEmbedUrl(externalUrl), [externalUrl]);

  const handleUploadFile = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    setError('');
    setUploading(true);
    const res = await instructorUploadLmsMaterial(file);
    setUploading(false);
    if (res.ok) {
      setFileUrl(res.fileUrl);
      setFileName(res.fileName);
      setFileSize(res.fileSize);
      setFileMime(res.fileMime);
      if (!title.trim()) {
        setTitle(file.name.replace(/\.[^.]+$/, ''));
      }
    } else {
      setError(res.error);
    }
    e.target.value = '';
  };

  const handleImportQuizFromBank = () => {
    const filtered =
      importChapter === 'ALL'
        ? courseQuestions
        : courseQuestions.filter((q) => q.chapterCategory === importChapter);
    if (filtered.length === 0) {
      setError(
        tx({
          vi: 'Không có câu hỏi phù hợp trong Ngân hàng (Tab 2) để rút.',
          en: 'No matching questions found in Question Bank (Tab 2).',
          zh: '题库（标签页 2）中没有匹配的题目。',
        }),
      );
      return;
    }
    setError('');
    const snapped = convertQuestionsToPracticeSnapshot(filtered, importCount, true);
    setQuizQuestions(snapped);
    if (!title.trim()) {
      setTitle(
        importChapter === 'ALL'
          ? `Quiz ôn tập (${snapped.length} câu)`
          : `Quiz: ${importChapter} (${snapped.length} câu)`,
      );
    }
  };

  const handleImportFlashcardsFromBank = () => {
    const filtered =
      importChapter === 'ALL'
        ? courseQuestions
        : courseQuestions.filter((q) => q.chapterCategory === importChapter);
    if (filtered.length === 0) {
      setError(
        tx({
          vi: 'Không có câu hỏi phù hợp trong Ngân hàng (Tab 2).',
          en: 'No matching questions found in Question Bank (Tab 2).',
          zh: '题库（标签页 2）中没有匹配的题目。',
        }),
      );
      return;
    }
    setError('');
    const cards = convertQuestionsToFlashcards(filtered.slice(0, importCount));
    setFlashcards((prev) => [...prev, ...cards]);
    if (!title.trim()) {
      setTitle(`Flashcards ôn tập (${cards.length} thẻ)`);
    }
  };

  const handleAddManualFlashcard = () => {
    if (!newCardFront.trim() || !newCardBack.trim()) return;
    setFlashcards((prev) => [
      ...prev,
      {
        id: `fc_${Date.now()}_${Math.random().toString(36).slice(2, 6)}`,
        front: newCardFront.trim(),
        back: newCardBack.trim(),
        hint: newCardHint.trim() || undefined,
      },
    ]);
    setNewCardFront('');
    setNewCardBack('');
    setNewCardHint('');
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!title.trim()) {
      setError(
        tx({
          vi: 'Vui lòng nhập tiêu đề tài liệu / bài ôn.',
          en: 'Please enter a title.',
          zh: '请输入标题。',
        }),
      );
      return;
    }

    const config: LmsItemConfig = {};
    if (itemType === 'PRACTICE_QUIZ') {
      config.questions = quizQuestions;
      config.passPercent = passPercent;
      config.shuffleQuestions = shuffleQuestions;
    } else if (itemType === 'FLASHCARDS') {
      config.flashcards = flashcards;
    } else if (itemType === 'EXAM_LINK') {
      const ex = exams.find((x) => x.id === selectedExamId);
      if (ex) {
        config.examId = ex.id;
        config.roomPin = ex.roomPin;
        config.examTitle = ex.title;
        config.durationMinutes = ex.durationMinutes;
      }
    }

    setSaving(true);
    setError('');
    try {
      await onSave({
        id: initialItem?.id,
        classId,
        moduleId,
        itemType,
        title: title.trim(),
        summary: summary.trim(),
        contentText,
        fileUrl: fileUrl.trim(),
        fileName: fileName.trim(),
        fileSize,
        fileMime,
        externalUrl: externalUrl.trim(),
        config,
        estimatedMinutes,
        isPublished,
        sortOrder: initialItem?.sortOrder,
      });
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Lưu thất bại.');
    } finally {
      setSaving(false);
    }
  };

  return (
    <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 overflow-y-auto">
      <form
        onSubmit={handleSubmit}
        className="w-full max-w-3xl bg-white rounded-2xl shadow-2xl border border-slate-200 flex flex-col max-h-[92vh] overflow-hidden"
      >
        <div className="px-5 py-3.5 border-b border-slate-200 bg-gradient-to-r from-indigo-50 via-white to-violet-50 flex items-center justify-between gap-3 shrink-0">
          <div className="flex items-center gap-2.5">
            <Sparkles className="w-5 h-5 text-indigo-600" />
            <h3 className="text-base font-extrabold text-ink-900">
              {initialItem
                ? tx({ vi: 'Chỉnh sửa nội dung học tập', en: 'Edit Learning Item', zh: '编辑学习内容' })
                : tx({ vi: 'Thêm tài liệu / Bài ôn tập mới', en: 'Add Learning Material / Review Activity', zh: '添加学习资料 / 复习活动' })}
            </h3>
          </div>
          <div className="flex items-center gap-2">
            <ModalTourButton tourId={MODAL_TOUR_IDS.LMS_ITEM_MODAL} steps={LMS_ITEM_MODAL_STEPS} />
            <button
              type="button"
              onClick={onClose}
              className="p-1.5 rounded-lg text-ink-500 hover:bg-slate-100"
            >
              <X className="w-4 h-4" />
            </button>
          </div>
        </div>

        <div className="p-5 space-y-4 overflow-y-auto flex-1">
          {error && (
            <div className="px-3.5 py-2.5 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700">
              {error}
            </div>
          )}

          {/* Type selector */}
          <div data-tour="lms-item-type" className="space-y-1.5">
            <label className="text-xs font-bold text-ink-700">
              {tx({ vi: 'Loại nội dung', en: 'Content Type', zh: '内容类型' })}
            </label>
            <div className="grid grid-cols-2 sm:grid-cols-3 gap-2">
              {ITEM_TYPE_META.map(({ type, label, Icon, color }) => {
                const active = itemType === type;
                return (
                  <button
                    key={type}
                    type="button"
                    onClick={() => setItemType(type)}
                    className={`px-3 py-2 rounded-xl border-2 text-xs font-bold flex items-center gap-2 transition ${
                      active ? color : 'border-slate-200 bg-white text-ink-600 hover:bg-slate-50'
                    }`}
                  >
                    <Icon className="w-4 h-4 shrink-0" />
                    <span className="truncate">{tx(label)}</span>
                  </button>
                );
              })}
            </div>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div className="sm:col-span-3 space-y-1">
              <label className="text-xs font-bold text-ink-700">
                {tx({ vi: 'Tiêu đề *', en: 'Title *', zh: '标题 *' })}
              </label>
              <input
                type="text"
                value={title}
                onChange={(e) => setTitle(e.target.value)}
                placeholder={tx({
                  vi: 'VD: Slide Chương 2 — Cung & Cầu thị trường',
                  en: 'e.g., Chapter 2 Slides — Supply & Demand',
                  zh: '例如：第 2 章课件 — 市场供给与需求',
                })}
                className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
              />
            </div>
            <div className="space-y-1">
              <label className="text-xs font-bold text-ink-700">
                {tx({ vi: 'Phút ước tính', en: 'Est. Minutes', zh: '预计分钟' })}
              </label>
              <input
                type="number"
                min={1}
                max={300}
                value={estimatedMinutes}
                onChange={(e) => setEstimatedMinutes(Math.max(1, Number(e.target.value) || 10))}
                className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
              />
            </div>
          </div>

          <div className="space-y-1">
            <label className="text-xs font-bold text-ink-700">
              {tx({ vi: 'Mô tả ngắn / Hướng dẫn học', en: 'Summary / Study Notes', zh: '简介 / 学习提示' })}
            </label>
            <input
              type="text"
              value={summary}
              onChange={(e) => setSummary(e.target.value)}
              placeholder={tx({
                vi: 'Tóm tắt ngắn điều sinh viên cần nắm...',
                en: 'Brief note on what students should focus on...',
                zh: '简要说明学生需要掌握的重点...',
              })}
              className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            />
          </div>

          {/* DOCUMENT fields */}
          {itemType === 'DOCUMENT' && (
            <div className="p-4 rounded-xl bg-blue-50/60 border border-blue-200 space-y-3">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <span className="text-xs font-bold text-blue-900">
                  {tx({
                    vi: 'Tải lên tệp (PDF, Word, Slide, Excel, ZIP — tối đa 15MB)',
                    en: 'Upload file (PDF, Word, Slides, Excel, ZIP — max 15MB)',
                    zh: '上传文件（PDF、Word、PPT、Excel、ZIP，最大 15MB）',
                  })}
                </span>
                <button
                  type="button"
                  disabled={uploading}
                  onClick={() => fileInputRef.current?.click()}
                  className="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold flex items-center gap-1.5 disabled:opacity-60"
                >
                  {uploading ? <Loader2 className="w-3.5 h-3.5 animate-spin" /> : <Upload className="w-3.5 h-3.5" />}
                  {uploading
                    ? tx({ vi: 'Đang tải...', en: 'Uploading...', zh: '上传中...' })
                    : tx({ vi: 'Chọn tệp từ máy', en: 'Choose File', zh: '选择本地文件' })}
                </button>
                <input
                  ref={fileInputRef}
                  type="file"
                  accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.csv,.png,.jpg,.jpeg,.webp,.zip"
                  className="hidden"
                  onChange={handleUploadFile}
                />
              </div>

              {fileUrl && (
                <div className="flex items-center justify-between gap-2 px-3 py-2 rounded-lg bg-white border border-blue-200 text-xs">
                  <div className="truncate font-semibold text-blue-800">
                    📎 {fileName || fileUrl} {fileSize > 0 ? `(${formatFileSize(fileSize)})` : ''}
                  </div>
                  <button
                    type="button"
                    onClick={() => {
                      setFileUrl('');
                      setFileName('');
                      setFileSize(0);
                    }}
                    className="text-rose-600 hover:underline shrink-0"
                  >
                    {tx({ vi: 'Gỡ', en: 'Remove', zh: '移除' })}
                  </button>
                </div>
              )}

              <div className="space-y-1">
                <label className="text-[11px] font-bold text-blue-900">
                  {tx({
                    vi: 'Hoặc dán đường dẫn Google Drive / PDF / OneDrive',
                    en: 'Or paste a Google Drive / PDF / OneDrive link',
                    zh: '或粘贴 Google Drive / PDF / OneDrive 链接',
                  })}
                </label>
                <input
                  type="url"
                  value={externalUrl}
                  onChange={(e) => setExternalUrl(e.target.value)}
                  placeholder="https://drive.google.com/file/d/.../view"
                  className="w-full px-3 py-2 rounded-lg border border-blue-200 bg-white text-xs"
                />
              </div>
            </div>
          )}

          {/* VIDEO fields */}
          {itemType === 'VIDEO' && (
            <div className="p-4 rounded-xl bg-rose-50/60 border border-rose-200 space-y-3">
              <label className="text-xs font-bold text-rose-900 block">
                {tx({
                  vi: 'Link Video (YouTube, Vimeo hoặc Google Drive)',
                  en: 'Video URL (YouTube, Vimeo, or Google Drive)',
                  zh: '视频链接（YouTube、Vimeo 或 Google Drive）',
                })}
              </label>
              <input
                type="url"
                value={externalUrl}
                onChange={(e) => setExternalUrl(e.target.value)}
                placeholder="https://www.youtube.com/watch?v=..."
                className="w-full px-3 py-2 rounded-lg border border-rose-200 bg-white text-xs"
              />
              {videoPreview.embedUrl && (
                <div className="aspect-video w-full rounded-xl overflow-hidden border border-rose-200 bg-black">
                  <iframe
                    src={videoPreview.embedUrl}
                    title="Video preview"
                    className="w-full h-full"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowFullScreen
                  />
                </div>
              )}
              <textarea
                rows={3}
                value={contentText}
                onChange={(e) => setContentText(e.target.value)}
                placeholder={tx({
                  vi: 'Ghi chú kèm theo video (không bắt buộc)...',
                  en: 'Optional notes for this video lecture...',
                  zh: '视频配套学习笔记（选填）...',
                })}
                className="w-full px-3 py-2 rounded-lg border border-rose-200 bg-white text-xs"
              />
            </div>
          )}

          {/* ARTICLE fields */}
          {itemType === 'ARTICLE' && (
            <div className="p-4 rounded-xl bg-emerald-50/60 border border-emerald-200 space-y-3">
              <label className="text-xs font-bold text-emerald-900 block">
                {tx({
                  vi: 'Nội dung bài đọc (hỗ trợ công thức LaTeX: $...$ và $$...$$)',
                  en: 'Article Content (supports LaTeX math: $...$ and $$...$$)',
                  zh: '讲义内容（支持 LaTeX 公式：$...$ 与 $$...$$）',
                })}
              </label>
              <textarea
                rows={6}
                value={contentText}
                onChange={(e) => setContentText(e.target.value)}
                placeholder="VD: Điều kiện cân bằng là $Q_d = Q_s$ ..."
                className="w-full px-3 py-2 rounded-lg border border-emerald-200 bg-white text-xs font-mono"
              />
              {contentText.trim() && (
                <div className="p-3 rounded-lg bg-white border border-emerald-200">
                  <div className="text-[10px] font-bold uppercase text-emerald-700 mb-1">
                    {tx({ vi: 'Xem trước hiển thị', en: 'Live Preview', zh: '实时预览' })}
                  </div>
                  <div className="text-xs text-ink-800 whitespace-pre-line leading-relaxed">
                    <MathText text={contentText} />
                  </div>
                </div>
              )}
            </div>
          )}

          {/* PRACTICE QUIZ fields */}
          {itemType === 'PRACTICE_QUIZ' && (
            <div className="p-4 rounded-xl bg-indigo-50/60 border border-indigo-200 space-y-3">
              <div className="text-xs font-bold text-indigo-900">
                {tx({
                  vi: 'Rút nhanh câu hỏi từ Ngân hàng câu hỏi (Tab 2)',
                  en: 'Import Questions from Question Bank (Tab 2)',
                  zh: '从题库（标签页 2）快速导入题目',
                })}
              </div>
              <div className="grid grid-cols-1 sm:grid-cols-4 gap-2">
                <select
                  value={importCourseId}
                  onChange={(e) => {
                    setImportCourseId(e.target.value);
                    setImportChapter('ALL');
                  }}
                  className="px-2.5 py-2 rounded-lg border border-indigo-200 bg-white text-xs"
                >
                  {courses.map((c) => (
                    <option key={c.id} value={c.id}>
                      {c.code} — {c.name}
                    </option>
                  ))}
                </select>
                <select
                  value={importChapter}
                  onChange={(e) => setImportChapter(e.target.value)}
                  className="px-2.5 py-2 rounded-lg border border-indigo-200 bg-white text-xs"
                >
                  <option value="ALL">
                    {tx({ vi: 'Tất cả chương', en: 'All Chapters', zh: '全部章节' })}
                  </option>
                  {chapters.map((ch) => (
                    <option key={ch} value={ch}>
                      {ch}
                    </option>
                  ))}
                </select>
                <input
                  type="number"
                  min={1}
                  max={100}
                  value={importCount}
                  onChange={(e) => setImportCount(Math.max(1, Number(e.target.value) || 5))}
                  className="px-2.5 py-2 rounded-lg border border-indigo-200 bg-white text-xs"
                />
                <button
                  type="button"
                  onClick={handleImportQuizFromBank}
                  className="px-3 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold"
                >
                  {tx({ vi: 'Rút câu hỏi', en: 'Import', zh: '导入题目' })}
                </button>
              </div>
              <div className="flex flex-wrap items-center gap-4 text-xs">
                <label className="flex items-center gap-2 font-semibold text-indigo-900">
                  {tx({ vi: 'Mức đạt (%)', en: 'Pass %', zh: '及格线 (%)' })}
                  <input
                    type="number"
                    min={10}
                    max={100}
                    value={passPercent}
                    onChange={(e) => setPassPercent(Math.min(100, Math.max(10, Number(e.target.value) || 70)))}
                    className="w-16 px-2 py-1 rounded-lg border border-indigo-200 bg-white"
                  />
                </label>
                <label className="flex items-center gap-1.5 font-semibold text-indigo-900 cursor-pointer">
                  <input
                    type="checkbox"
                    checked={shuffleQuestions}
                    onChange={(e) => setShuffleQuestions(e.target.checked)}
                    className="rounded text-indigo-600"
                  />
                  {tx({ vi: 'Trộn thứ tự câu hỏi', en: 'Shuffle questions', zh: '随机打乱题序' })}
                </label>
              </div>

              <div className="max-h-48 overflow-y-auto space-y-1.5 pr-1">
                {quizQuestions.length === 0 ? (
                  <p className="text-xs text-indigo-700/80 italic">
                    {tx({
                      vi: 'Chưa có câu hỏi nào. Hãy chọn môn/chương phía trên rồi bấm "Rút câu hỏi".',
                      en: 'No questions yet. Select a course/chapter above and click Import.',
                      zh: '暂无题目，请在上方选择课程/章节并点击“导入题目”。',
                    })}
                  </p>
                ) : (
                  quizQuestions.map((q, idx) => (
                    <div
                      key={`${q.id}_${idx}`}
                      className="px-3 py-2 rounded-lg bg-white border border-indigo-100 flex items-start justify-between gap-2 text-xs"
                    >
                      <div className="min-w-0">
                        <span className="font-bold text-indigo-700 mr-1.5">#{idx + 1}</span>
                        <span className="text-ink-800 line-clamp-2">{q.content}</span>
                      </div>
                      <button
                        type="button"
                        onClick={() => setQuizQuestions((prev) => prev.filter((_, i) => i !== idx))}
                        className="text-rose-500 hover:text-rose-700 shrink-0"
                      >
                        <Trash2 className="w-3.5 h-3.5" />
                      </button>
                    </div>
                  ))
                )}
              </div>
            </div>
          )}

          {/* FLASHCARDS fields */}
          {itemType === 'FLASHCARDS' && (
            <div className="p-4 rounded-xl bg-amber-50/60 border border-amber-200 space-y-3">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <span className="text-xs font-bold text-amber-900">
                  {tx({ vi: 'Bộ thẻ ghi nhớ (Flashcards)', en: 'Flashcard Deck', zh: '记忆闪卡组' })} ({flashcards.length})
                </span>
                <button
                  type="button"
                  onClick={handleImportFlashcardsFromBank}
                  className="px-2.5 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold"
                >
                  {tx({ vi: '+ Tự sinh từ Ngân hàng câu hỏi', en: '+ Generate from Bank', zh: '+ 从题库自动生成' })}
                </button>
              </div>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <input
                  type="text"
                  value={newCardFront}
                  onChange={(e) => setNewCardFront(e.target.value)}
                  placeholder={tx({ vi: 'Mặt trước (Khái niệm / Câu hỏi)', en: 'Front (Term / Prompt)', zh: '正面（概念 / 问题）' })}
                  className="px-3 py-2 rounded-lg border border-amber-200 bg-white text-xs"
                />
                <input
                  type="text"
                  value={newCardBack}
                  onChange={(e) => setNewCardBack(e.target.value)}
                  placeholder={tx({ vi: 'Mặt sau (Định nghĩa / Đáp án)', en: 'Back (Definition / Answer)', zh: '背面（解释 / 答案）' })}
                  className="px-3 py-2 rounded-lg border border-amber-200 bg-white text-xs"
                />
              </div>
              <div className="flex gap-2">
                <input
                  type="text"
                  value={newCardHint}
                  onChange={(e) => setNewCardHint(e.target.value)}
                  placeholder={tx({ vi: 'Gợi ý (không bắt buộc)', en: 'Hint (optional)', zh: '提示（选填）' })}
                  className="flex-1 px-3 py-2 rounded-lg border border-amber-200 bg-white text-xs"
                />
                <button
                  type="button"
                  onClick={handleAddManualFlashcard}
                  className="px-3 py-2 rounded-lg bg-slate-800 text-white text-xs font-bold flex items-center gap-1"
                >
                  <Plus className="w-3.5 h-3.5" />
                  {tx({ vi: 'Thêm thẻ', en: 'Add Card', zh: '添加卡片' })}
                </button>
              </div>
              <div className="max-h-44 overflow-y-auto space-y-1.5 pr-1">
                {flashcards.map((fc, idx) => (
                  <div
                    key={fc.id}
                    className="px-3 py-2 rounded-lg bg-white border border-amber-100 flex items-start justify-between gap-2 text-xs"
                  >
                    <div className="min-w-0">
                      <div className="font-bold text-amber-900 line-clamp-1">
                        {idx + 1}. {fc.front}
                      </div>
                      <div className="text-ink-600 line-clamp-1">{fc.back}</div>
                    </div>
                    <button
                      type="button"
                      onClick={() => setFlashcards((prev) => prev.filter((c) => c.id !== fc.id))}
                      className="text-rose-500 hover:text-rose-700 shrink-0"
                    >
                      <Trash2 className="w-3.5 h-3.5" />
                    </button>
                  </div>
                ))}
              </div>
            </div>
          )}

          {/* EXAM LINK fields */}
          {itemType === 'EXAM_LINK' && (
            <div className="p-4 rounded-xl bg-violet-50/60 border border-violet-200 space-y-3">
              <label className="text-xs font-bold text-violet-900 block">
                {tx({
                  vi: 'Chọn Đề thi / Ca kiểm tra từ Tab 3 để gắn vào lộ trình ôn tập',
                  en: 'Select an Exam from Tab 3 to link into this module',
                  zh: '从标签页 3 选择试卷以关联到当前章节',
                })}
              </label>
              <select
                value={selectedExamId}
                onChange={(e) => {
                  const eid = e.target.value;
                  setSelectedExamId(eid);
                  const found = exams.find((x) => x.id === eid);
                  if (found && !title.trim()) {
                    setTitle(`Bài kiểm tra: ${found.title}`);
                  }
                }}
                className="w-full px-3 py-2 rounded-lg border border-violet-200 bg-white text-xs"
              >
                <option value="">
                  {tx({ vi: '-- Chọn đề thi --', en: '-- Select exam --', zh: '-- 请选择试卷 --' })}
                </option>
                {exams.map((ex) => (
                  <option key={ex.id} value={ex.id}>
                    [{ex.roomPin}] {ex.title} ({ex.durationMinutes}m)
                  </option>
                ))}
              </select>
              {selectedExamId && (
                <div className="text-xs text-violet-800 flex items-center gap-1.5 font-semibold">
                  <ExternalLink className="w-3.5 h-3.5" />
                  {tx({
                    vi: 'Sinh viên sẽ có nút vào thẳng phòng thi với Mã PIN đã điền sẵn.',
                    en: 'Students will get a direct launch button with the room PIN pre-filled.',
                    zh: '学生将看到已自动填入房间码的直达考试按钮。',
                  })}
                </div>
              )}
            </div>
          )}

          <label className="flex items-center gap-2 text-xs font-bold text-ink-700 cursor-pointer pt-1">
            <input
              type="checkbox"
              checked={isPublished}
              onChange={(e) => setIsPublished(e.target.checked)}
              className="rounded text-indigo-600"
            />
            {tx({
              vi: 'Công khai ngay cho sinh viên xem trên cổng /lms',
              en: 'Publish immediately on student /lms portal',
              zh: '立即在学生端 /lms 门户公开发布',
            })}
          </label>
        </div>

        <div className="px-5 py-3 border-t border-slate-200 bg-slate-50 flex items-center justify-end gap-2 shrink-0">
          <button
            type="button"
            onClick={onClose}
            className="px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold text-ink-700 hover:bg-slate-50"
          >
            {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
          </button>
          <button
            type="submit"
            disabled={saving}
            data-tour="lms-item-submit"
            className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold flex items-center gap-1.5 disabled:opacity-60"
          >
            {saving && <Loader2 className="w-3.5 h-3.5 animate-spin" />}
            {tx({ vi: 'Lưu nội dung', en: 'Save Item', zh: '保存内容' })}
          </button>
        </div>
      </form>
    </div>
  );
};

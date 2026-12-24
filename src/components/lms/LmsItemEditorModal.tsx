import React, { useEffect, useMemo, useRef, useState } from 'react';
import {
  Bold,
  BookOpen,
  Calendar,
  ClipboardCheck,
  Crown,
  ExternalLink,
  FileText,
  Heading2,
  Italic,
  Layers,
  Link2,
  List,
  ListChecks,
  Loader2,
  Lock,
  Plus,
  Puzzle,
  Quote,
  Sigma,
  Sparkles,
  Trash2,
  Upload,
  Video,
  X,
} from 'lucide-react';
import { ModalTourButton } from '../common/ModalTourButton';
import { LmsRichContent } from './LmsRichContent';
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
  parseH5pEmbedUrl,
  parseVideoEmbedUrl,
} from '../../utils/lmsHelpers';
import {
  fetchLmsStorageStatus,
  instructorUploadH5p,
  type LmsStorageStatus,
} from '../../services/lmsApi';
import { H5pStandalonePlayer } from './H5pStandalonePlayer';

interface LmsItemEditorModalProps {
  classId: string;
  moduleId: string;
  initialItem?: LmsItem | null;
  initialItemType?: LmsItemType;
  existingClassItems?: LmsItem[];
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
    type: 'ASSIGNMENT',
    label: { vi: 'Bài tập nộp Link', en: 'Assignment (Link)', zh: '作业（提交链接）' },
    Icon: ClipboardCheck,
    color: 'border-orange-500 bg-orange-50 text-orange-700',
  },
  {
    type: 'H5P',
    label: { vi: 'H5P Tương tác', en: 'H5P Interactive', zh: 'H5P 互动内容' },
    Icon: Puzzle,
    color: 'border-cyan-500 bg-cyan-50 text-cyan-700',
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
  initialItemType,
  existingClassItems = [],
  courses,
  questions,
  exams,
  defaultCourseId,
  onClose,
  onSave,
}) => {
  const { tx } = useTranslation();

  const [itemType, setItemType] = useState<LmsItemType>(
    initialItem?.itemType || initialItemType || 'DOCUMENT',
  );
  const [title, setTitle] = useState(initialItem?.title || '');
  const [summary, setSummary] = useState(initialItem?.summary || '');
  const [contentText, setContentText] = useState(initialItem?.contentText || '');
  const articleTextareaRef = useRef<HTMLTextAreaElement | null>(null);

  const insertRichSnippet = (prefix: string, suffix = '', placeholder = '') => {
    const el = articleTextareaRef.current;
    if (!el) {
      setContentText((prev) => `${prev}${prev && !prev.endsWith('\n') ? '\n' : ''}${prefix}${placeholder}${suffix}`);
      return;
    }
    const start = el.selectionStart ?? contentText.length;
    const end = el.selectionEnd ?? contentText.length;
    const selected = contentText.slice(start, end) || placeholder;
    const next = `${contentText.slice(0, start)}${prefix}${selected}${suffix}${contentText.slice(end)}`;
    setContentText(next);
    requestAnimationFrame(() => {
      el.focus();
      const cursorStart = start + prefix.length;
      el.setSelectionRange(cursorStart, cursorStart + selected.length);
    });
  };
  const [externalUrl, setExternalUrl] = useState(initialItem?.externalUrl || initialItem?.fileUrl || '');
  const [estimatedMinutes, setEstimatedMinutes] = useState(initialItem?.estimatedMinutes || 10);
  const [isPublished, setIsPublished] = useState(initialItem ? initialItem.isPublished : true);

  // Quiz & Flashcard config
  const [quizQuestions, setQuizQuestions] = useState<LmsPracticeQuestion[]>(
    initialItem?.config?.questions || [],
  );
  const [passPercent, setPassPercent] = useState(initialItem?.config?.passPercent ?? 70);
  const [timeLimitMinutes, setTimeLimitMinutes] = useState(
    initialItem?.config?.timeLimitMinutes ?? initialItem?.estimatedMinutes ?? 10,
  );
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

  // Moodle activity settings (Due Date, Restrict Access, Assignment maxPoints/hint)
  const [dueDate, setDueDate] = useState(initialItem?.config?.dueDate || '');
  const [prerequisiteItemId, setPrerequisiteItemId] = useState(
    initialItem?.config?.prerequisiteItemId || '',
  );
  const [maxPoints, setMaxPoints] = useState(initialItem?.config?.maxPoints ?? 10);
  const [submissionHint, setSubmissionHint] = useState(
    initialItem?.config?.submissionHint || '',
  );

  // H5P Hybrid Mode (EMBED link vs STANDALONE .h5p upload for Premium)
  const h5pFileInputRef = useRef<HTMLInputElement | null>(null);
  const [h5pMode, setH5pMode] = useState<'EMBED' | 'STANDALONE'>(
    initialItem?.config?.h5pMode || 'EMBED',
  );
  const [h5pStorage, setH5pStorage] = useState<'CLOUDFLARE_R2' | 'LOCAL' | undefined>(
    initialItem?.config?.h5pStorage,
  );
  const [h5pBytes, setH5pBytes] = useState<number>(initialItem?.config?.h5pBytes || 0);
  const [h5pUploading, setH5pUploading] = useState(false);
  const [storageStatus, setStorageStatus] = useState<LmsStorageStatus | null>(null);

  useEffect(() => {
    if (itemType === 'H5P' && !storageStatus) {
      void fetchLmsStorageStatus().then((st) => setStorageStatus(st));
    }
  }, [itemType, storageStatus]);

  const handleUploadH5pFile = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    setError('');
    setH5pUploading(true);
    const res = await instructorUploadH5p(file);
    setH5pUploading(false);
    if (res.ok) {
      setExternalUrl(res.h5pUrl);
      setH5pMode('STANDALONE');
      setH5pStorage(res.storage);
      setH5pBytes(res.totalBytes);
      if (!title.trim()) {
        setTitle(file.name.replace(/\.h5p$/i, ''));
      }
    } else {
      setError(res.error);
    }
    e.target.value = '';
  };

  // Bank import controls
  const [importCourseId, setImportCourseId] = useState(defaultCourseId || courses[0]?.id || '');
  const [importChapter, setImportChapter] = useState('ALL');
  const [importCount, setImportCount] = useState(10);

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
  const h5pPreview = useMemo(() => parseH5pEmbedUrl(externalUrl), [externalUrl]);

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
          ? tx({
              vi: `Quiz ôn tập (${snapped.length} câu)`,
              en: `Review quiz (${snapped.length} questions)`,
              zh: `复习测验（${snapped.length} 题）`,
            })
          : tx({
              vi: `Quiz: ${importChapter} (${snapped.length} câu)`,
              en: `Quiz: ${importChapter} (${snapped.length} questions)`,
              zh: `测验：${importChapter}（${snapped.length} 题）`,
            }),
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
      setTitle(
        tx({
          vi: `Flashcards ôn tập (${cards.length} thẻ)`,
          en: `Review flashcards (${cards.length} cards)`,
          zh: `复习卡片（${cards.length} 张）`,
        }),
      );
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
    if (dueDate.trim()) config.dueDate = dueDate.trim();
    if (prerequisiteItemId) config.prerequisiteItemId = prerequisiteItemId;
    if (itemType === 'PRACTICE_QUIZ') {
      config.questions = quizQuestions;
      config.passPercent = passPercent;
      config.timeLimitMinutes = Math.max(0, Number(timeLimitMinutes) || 0);
      config.shuffleQuestions = shuffleQuestions;
    } else if (itemType === 'FLASHCARDS') {
      config.flashcards = flashcards;
    } else if (itemType === 'ASSIGNMENT') {
      config.maxPoints = maxPoints;
      config.submissionHint = submissionHint.trim();
    } else if (itemType === 'H5P') {
      if (h5pMode === 'STANDALONE') {
        if (!externalUrl.trim()) {
          setError(
            tx({
              vi: 'Vui lòng tải lên gói .h5p trước khi lưu.',
              en: 'Please upload an .h5p package before saving.',
              zh: '请先上传 .h5p 内容包再保存。',
            }),
          );
          return;
        }
        config.h5pMode = 'STANDALONE';
        if (h5pStorage) config.h5pStorage = h5pStorage;
        if (h5pBytes > 0) config.h5pBytes = h5pBytes;
      } else {
        if (!h5pPreview.isValid) {
          setError(
            tx({
              vi: 'Vui lòng dán link H5P hoặc mã <iframe> hợp lệ (https://...).',
              en: 'Please paste a valid H5P URL or <iframe> embed code (https://...).',
              zh: '请粘贴有效的 H5P 链接或 <iframe> 嵌入代码（https://...）。',
            }),
          );
          return;
        }
        config.h5pMode = 'EMBED';
      }
      config.maxPoints = maxPoints;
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
        fileUrl: '',
        fileName: '',
        fileSize: 0,
        fileMime: '',
        externalUrl:
          itemType === 'H5P' && h5pMode === 'EMBED' ? h5pPreview.embedUrl : externalUrl.trim(),
        config,
        estimatedMinutes,
        isPublished,
        sortOrder: initialItem?.sortOrder,
      });
    } catch (err) {
      setError(err instanceof Error ? err.message : tx({ vi: 'Lưu thất bại.', en: 'Could not save.', zh: '保存失败。' }));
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

          {/* DOCUMENT fields (link-only, no direct server upload) */}
          {itemType === 'DOCUMENT' && (
            <div className="p-4 rounded-xl bg-blue-50/60 border border-blue-200 space-y-2.5">
              <div className="flex items-center gap-2 text-xs font-bold text-blue-900">
                <Link2 className="w-4 h-4 text-blue-600 shrink-0" />
                <span>
                  {tx({
                    vi: 'Đính kèm đường dẫn tài liệu (Google Drive, OneDrive, Canva, PDF trực tuyến...)',
                    en: 'Attach document link (Google Drive, OneDrive, Canva, online PDF...)',
                    zh: '附加资料链接（Google Drive、OneDrive、Canva、在线 PDF 等）',
                  })}
                </span>
              </div>
              <input
                type="url"
                value={externalUrl}
                onChange={(e) => setExternalUrl(e.target.value)}
                placeholder="https://drive.google.com/file/d/.../view"
                className="w-full px-3 py-2 rounded-lg border border-blue-200 bg-white text-xs"
              />
              <p className="text-[11px] text-blue-800/85 leading-relaxed">
                {tx({
                  vi: 'Lưu ý: Hệ thống chỉ lưu đường dẫn chia sẻ (không tải tệp trực tiếp lên máy chủ) để website luôn nhanh và nhẹ. Vui lòng bật quyền "Ai có đường dẫn đều xem được" trên Google Drive / OneDrive.',
                  en: 'Note: Documents are attached via shared link only (no direct file upload to the server) to keep the site fast and lightweight. Please enable "Anyone with the link can view" on Google Drive / OneDrive.',
                  zh: '提示：为保持网站快速轻量，资料仅支持粘贴分享链接（不支持直接上传文件到服务器）。请在 Google Drive / OneDrive 中开启“获得链接的任何人可查看”。',
                })}
              </p>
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

          {/* ARTICLE fields (supports optional embedded YouTube/Vimeo/Drive video) */}
          {itemType === 'ARTICLE' && (
            <div className="p-4 rounded-xl bg-emerald-50/60 border border-emerald-200 space-y-3">
              <div className="space-y-1.5">
                <label className="text-xs font-bold text-emerald-900 flex items-center gap-1.5">
                  <Video className="w-3.5 h-3.5 text-rose-600" />
                  {tx({
                    vi: 'Nhúng video YouTube vào bài học (không bắt buộc)',
                    en: 'Embed YouTube video in this lesson (optional)',
                    zh: '在课程中嵌入 YouTube 视频（选填）',
                  })}
                </label>
                <input
                  type="url"
                  value={externalUrl}
                  onChange={(e) => setExternalUrl(e.target.value)}
                  placeholder="https://www.youtube.com/watch?v=... / https://youtu.be/..."
                  className="w-full px-3 py-2 rounded-lg border border-emerald-200 bg-white text-xs"
                />
                {videoPreview.embedUrl && (
                  <div className="aspect-video w-full rounded-xl overflow-hidden border border-emerald-200 bg-black">
                    <iframe
                      src={videoPreview.embedUrl}
                      title="Lesson video preview"
                      className="w-full h-full"
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                      allowFullScreen
                    />
                  </div>
                )}
              </div>

              <div className="space-y-2">
                <label className="text-xs font-bold text-emerald-900 block">
                  {tx({
                    vi: 'Nội dung bài đọc (hỗ trợ in đậm, in nghiêng, trích dẫn, bảng, link đọc thêm & LaTeX $...$)',
                    en: 'Article Content (supports bold, italic, quotes, tables, links & LaTeX $...$)',
                    zh: '讲义内容（支持粗体、斜体、引用、表格、链接与 LaTeX $...$）',
                  })}
                </label>
                <div
                  data-tour="lms-item-rich-toolbar"
                  className="flex flex-wrap items-center gap-1 p-1.5 rounded-lg bg-white border border-emerald-200"
                >
                  <button
                    type="button"
                    onClick={() => insertRichSnippet('## ', '', tx({ vi: 'Tiêu đề mục', en: 'Section heading', zh: '章节标题' }))}
                    title={tx({ vi: 'Tiêu đề mục (##)', en: 'Section Heading (##)', zh: '章节标题 (##)' })}
                    className="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-bold text-ink-700 hover:bg-emerald-50 hover:text-emerald-800"
                  >
                    <Heading2 className="w-3.5 h-3.5" />
                    <span>H2</span>
                  </button>
                  <button
                    type="button"
                    onClick={() => insertRichSnippet('**', '**', tx({ vi: 'chữ in đậm', en: 'bold text', zh: '粗体文字' }))}
                    title={tx({ vi: 'In đậm (**...**)', en: 'Bold (**...**)', zh: '粗体 (**...**)' })}
                    className="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-bold text-ink-700 hover:bg-emerald-50 hover:text-emerald-800"
                  >
                    <Bold className="w-3.5 h-3.5" />
                  </button>
                  <button
                    type="button"
                    onClick={() => insertRichSnippet('*', '*', tx({ vi: 'chữ in nghiêng', en: 'italic text', zh: '斜体文字' }))}
                    title={tx({ vi: 'In nghiêng (*...*)', en: 'Italic (*...*)', zh: '斜体 (*...*)' })}
                    className="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-bold text-ink-700 hover:bg-emerald-50 hover:text-emerald-800"
                  >
                    <Italic className="w-3.5 h-3.5" />
                  </button>
                  <button
                    type="button"
                    onClick={() => insertRichSnippet('\n> ', '', tx({ vi: 'Trích dẫn hoặc nhận định quan trọng', en: 'Quotation or key statement', zh: '引文或重要论断' }))}
                    title={tx({ vi: 'Trích dẫn (> ...)', en: 'Blockquote (> ...)', zh: '引用 (> ...)' })}
                    className="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-bold text-ink-700 hover:bg-emerald-50 hover:text-emerald-800"
                  >
                    <Quote className="w-3.5 h-3.5" />
                    <span>{tx({ vi: 'Trích dẫn', en: 'Quote', zh: '引用' })}</span>
                  </button>
                  <button
                    type="button"
                    onClick={() => insertRichSnippet(tx({ vi: '\n> [!EXAMPLE] Ví dụ tính toán\n> ', en: '\n> [!EXAMPLE] Worked example\n> ', zh: '\n> [!EXAMPLE] 例题\n> ' }), '', tx({ vi: 'Nội dung ví dụ và lời giải...', en: 'Example and solution...', zh: '例题内容与解答……' }))}
                    title={tx({ vi: 'Hộp ví dụ / lưu ý', en: 'Example Callout Box', zh: '示例框' })}
                    className="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-bold text-sky-700 hover:bg-sky-50"
                  >
                    <Sparkles className="w-3.5 h-3.5" />
                    <span>{tx({ vi: 'Hộp ví dụ', en: 'Callout', zh: '提示框' })}</span>
                  </button>
                  <button
                    type="button"
                    onClick={() => insertRichSnippet('\n- ', '', tx({ vi: 'Ý chính cần ghi nhớ', en: 'Key point to remember', zh: '需要记住的要点' }))}
                    title={tx({ vi: 'Danh sách gạch đầu dòng', en: 'Bullet List', zh: '无序列表' })}
                    className="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-bold text-ink-700 hover:bg-emerald-50 hover:text-emerald-800"
                  >
                    <List className="w-3.5 h-3.5" />
                  </button>
                  <button
                    type="button"
                    onClick={() => insertRichSnippet('[', '](https://openstax.org/)', tx({ vi: 'Đọc thêm tài liệu gốc', en: 'Read the original source', zh: '阅读原始资料' }))}
                    title={tx({ vi: 'Chèn link đọc thêm', en: 'Insert Reading Link', zh: '插入扩展阅读链接' })}
                    className="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-bold text-indigo-700 hover:bg-indigo-50"
                  >
                    <Link2 className="w-3.5 h-3.5" />
                    <span>{tx({ vi: 'Link', en: 'Link', zh: '链接' })}</span>
                  </button>
                  <button
                    type="button"
                    onClick={() => insertRichSnippet('$', '$', 'Q_d = Q_s')}
                    title={tx({ vi: 'Chèn công thức LaTeX', en: 'Insert LaTeX Formula', zh: '插入 LaTeX 公式' })}
                    className="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-bold text-violet-700 hover:bg-violet-50"
                  >
                    <Sigma className="w-3.5 h-3.5" />
                    <span>LaTeX</span>
                  </button>
                </div>
                <textarea
                  ref={articleTextareaRef}
                  rows={7}
                  value={contentText}
                  onChange={(e) => setContentText(e.target.value)}
                  placeholder={tx({
                    vi: '## 1. Khái niệm cốt lõi\n- **Chi phí cơ hội** (*Opportunity Cost*): ...\n> Trích dẫn hoặc lưu ý quan trọng\n- Đọc thêm: [OpenStax 3e](https://openstax.org/) • Công thức: $Q_d = Q_s$',
                    en: '## 1. Core concepts\n- **Opportunity cost**: ...\n> Quotation or key note\n- Further reading: [OpenStax 3e](https://openstax.org/)',
                    zh: '## 1. 核心概念\n- **机会成本** (*Opportunity Cost*): ...\n> 引文或重要提示\n- 延伸阅读：[OpenStax 3e](https://openstax.org/)',
                  })}
                  className="w-full px-3 py-2 rounded-lg border border-emerald-200 bg-white text-xs font-mono"
                />
              </div>
              {contentText.trim() && (
                <div className="p-3.5 rounded-xl bg-white border border-emerald-200">
                  <div className="text-[10px] font-bold uppercase text-emerald-700 mb-2">
                    {tx({ vi: 'Xem trước hiển thị sinh viên', en: 'Student Live Preview', zh: '学生端实时预览' })}
                  </div>
                  <LmsRichContent text={contentText} className="text-xs sm:text-sm" />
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
                  {tx({ vi: 'Thời gian thi (phút, 0 = không giới hạn)', en: 'Time Limit (min, 0 = untimed)', zh: '限时（分钟，0 = 不限时）' })}
                  <input
                    type="number"
                    min={0}
                    max={180}
                    value={timeLimitMinutes}
                    onChange={(e) => setTimeLimitMinutes(Math.min(180, Math.max(0, Number(e.target.value) || 0)))}
                    className="w-16 px-2 py-1 rounded-lg border border-indigo-200 bg-white"
                  />
                </label>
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

          {/* ASSIGNMENT fields (Moodle Link-only Submission) */}
          {itemType === 'ASSIGNMENT' && (
            <div className="p-4 rounded-xl bg-orange-50/70 border border-orange-200 space-y-3">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <span className="text-xs font-extrabold text-orange-900">
                  {tx({
                    vi: 'Bài tập nộp Link (Google Docs / Drive / Canva / GitHub / YouTube)',
                    en: 'Assignment — Link Submission (Google Docs / Drive / Canva / GitHub)',
                    zh: '作业 — 链接提交（Google Docs / Drive / Canva / GitHub）',
                  })}
                </span>
                <label className="flex items-center gap-1.5 text-xs font-bold text-orange-900">
                  {tx({ vi: 'Thang điểm:', en: 'Max Score:', zh: '满分：' })}
                  <input
                    type="number"
                    min={1}
                    max={100}
                    value={maxPoints}
                    onChange={(e) => setMaxPoints(Math.max(1, Number(e.target.value) || 10))}
                    className="w-16 px-2 py-1 rounded-lg border border-orange-200 bg-white text-xs"
                  />
                </label>
              </div>
              <textarea
                rows={5}
                value={contentText}
                onChange={(e) => setContentText(e.target.value)}
                placeholder={tx({
                  vi: 'Nhập đề bài, tiêu chí chấm điểm và yêu cầu định dạng nộp link (hỗ trợ KaTeX)...',
                  en: 'Enter assignment prompt, rubric criteria, and link submission requirements (KaTeX supported)...',
                  zh: '输入作业要求、评分标准与链接提交说明（支持 KaTeX）...',
                })}
                className="w-full px-3 py-2 rounded-lg border border-orange-200 bg-white text-xs"
              />
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <input
                  type="url"
                  value={externalUrl}
                  onChange={(e) => setExternalUrl(e.target.value)}
                  placeholder={tx({
                    vi: 'Link mẫu / đề bài tham khảo (không bắt buộc)',
                    en: 'Optional reference template URL',
                    zh: '参考模板链接（选填）',
                  })}
                  className="px-3 py-2 rounded-lg border border-orange-200 bg-white text-xs"
                />
                <input
                  type="text"
                  value={submissionHint}
                  onChange={(e) => setSubmissionHint(e.target.value)}
                  placeholder={tx({
                    vi: 'Gợi ý ô nộp link (VD: Dán link Google Docs công khai)',
                    en: 'Submission input placeholder hint',
                    zh: '提交框提示语',
                  })}
                  className="px-3 py-2 rounded-lg border border-orange-200 bg-white text-xs"
                />
              </div>
            </div>
          )}

          {/* H5P INTERACTIVE fields (Hybrid: Free Link Embed / Premium .h5p Upload to R2) */}
          {itemType === 'H5P' && (
            <div className="p-4 rounded-xl bg-cyan-50/70 border border-cyan-200 space-y-3">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <span className="text-xs font-extrabold text-cyan-950 flex items-center gap-1.5">
                  <Puzzle className="w-4 h-4 text-cyan-600" />
                  {tx({
                    vi: 'Nội dung tương tác H5P',
                    en: 'H5P Interactive Content',
                    zh: 'H5P 互动内容',
                  })}
                </span>
                <a
                  href="https://h5p.org/content-types-and-applications"
                  target="_blank"
                  rel="noreferrer"
                  className="text-[11px] font-bold text-cyan-700 hover:underline inline-flex items-center gap-1"
                >
                  <ExternalLink className="w-3 h-3" />
                  h5p.org
                </a>
              </div>

              {/* Mode toggle: Free Embed vs Premium .h5p Upload */}
              <div className="grid grid-cols-2 p-1 rounded-xl bg-white border border-cyan-200 text-xs">
                <button
                  type="button"
                  onClick={() => setH5pMode('EMBED')}
                  className={`py-1.5 rounded-lg font-extrabold transition ${
                    h5pMode === 'EMBED' ? 'bg-cyan-600 text-white shadow-xs' : 'text-ink-600'
                  }`}
                >
                  {tx({ vi: 'Dán Link / <iframe> (Free)', en: 'Link / <iframe> (Free)', zh: '链接 / <iframe>（免费）' })}
                </button>
                <button
                  type="button"
                  onClick={() => setH5pMode('STANDALONE')}
                  className={`py-1.5 rounded-lg font-extrabold transition inline-flex items-center justify-center gap-1 ${
                    h5pMode === 'STANDALONE' ? 'bg-amber-500 text-white shadow-xs' : 'text-amber-700'
                  }`}
                >
                  <Crown className="w-3.5 h-3.5" />
                  {tx({ vi: 'Upload .h5p (Premium)', en: 'Upload .h5p (PRO)', zh: '上传 .h5p（专业版）' })}
                </button>
              </div>

              {h5pMode === 'EMBED' ? (
                <>
                  <textarea
                    rows={2}
                    value={externalUrl}
                    onChange={(e) => setExternalUrl(e.target.value)}
                    placeholder={`https://h5p.org/h5p/embed/617  ${tx({ vi: 'hoặc', en: 'or', zh: '或' })}  <iframe src="https://..."></iframe>`}
                    className="w-full px-3 py-2 rounded-lg border border-cyan-200 bg-white text-xs font-mono"
                  />
                  {h5pPreview.isValid && (
                    <div className="rounded-xl overflow-hidden border border-cyan-300 bg-white">
                      <iframe
                        src={h5pPreview.embedUrl}
                        title="H5P Preview"
                        className="w-full h-[320px]"
                        allowFullScreen
                        allow="geolocation *; microphone *; camera *; midi *; encrypted-media *"
                      />
                    </div>
                  )}
                </>
              ) : storageStatus?.plan === 'PREMIUM' ? (
                <div className="p-4 rounded-xl bg-white border border-amber-200 space-y-3">
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <div className="text-xs font-bold text-ink-800 flex items-center gap-2">
                      <span className="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">
                        PRO
                      </span>
                      <span>
                        {storageStatus.r2Configured
                          ? tx({ vi: 'Lưu trữ: Cloudflare R2 CDN (0đ băng thông)', en: 'Storage: Cloudflare R2 CDN (Zero egress)', zh: '存储：Cloudflare R2 CDN' })
                          : tx({ vi: 'Lưu trữ: Máy chủ cục bộ (chưa gắn R2)', en: 'Storage: Local server fallback', zh: '存储：本地服务器备用' })}
                      </span>
                    </div>
                    <button
                      type="button"
                      disabled={h5pUploading}
                      onClick={() => h5pFileInputRef.current?.click()}
                      className="px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-extrabold inline-flex items-center gap-1.5 disabled:opacity-60"
                    >
                      {h5pUploading ? <Loader2 className="w-3.5 h-3.5 animate-spin" /> : <Upload className="w-3.5 h-3.5" />}
                      {h5pUploading
                        ? tx({ vi: 'Đang giải nén & tải lên...', en: 'Extracting & uploading...', zh: '解压上传中...' })
                        : tx({ vi: 'Chọn file .h5p (tối đa 25MB)', en: 'Choose .h5p (max 25MB)', zh: '选择 .h5p（最大 25MB）' })}
                    </button>
                    <input
                      ref={h5pFileInputRef}
                      type="file"
                      accept=".h5p"
                      className="hidden"
                      onChange={handleUploadH5pFile}
                    />
                  </div>
                  {externalUrl && h5pMode === 'STANDALONE' && (
                    <div className="space-y-2">
                      <div className="text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-2 rounded-lg truncate">
                        ✓ {externalUrl} {h5pBytes > 0 ? `(${formatFileSize(h5pBytes)})` : ''}
                      </div>
                      <H5pStandalonePlayer h5pFolderUrl={externalUrl} />
                    </div>
                  )}
                </div>
              ) : (
                <div className="p-4 rounded-xl bg-amber-50 border border-amber-200 flex items-start gap-3">
                  <Lock className="w-5 h-5 text-amber-600 shrink-0 mt-0.5" />
                  <div className="text-xs text-amber-900 space-y-1">
                    <div className="font-extrabold">
                      {tx({
                        vi: 'Tính năng upload trực tiếp file .h5p dành riêng cho tài khoản Premium',
                        en: 'Direct .h5p upload is available for Premium accounts only',
                        zh: '直接上传 .h5p 文件仅限高级版 (Premium) 账号',
                      })}
                    </div>
                    <p className="leading-relaxed">
                      {tx({
                        vi: 'Để giảm tải cho máy chủ, tài khoản miễn phí vui lòng tạo H5P trên h5p.org / Lumi rồi chuyển sang tab "Dán Link / <iframe>". Liên hệ quản trị viên để nâng cấp gói Premium (lưu trữ tốc độ cao trên Cloudflare R2).',
                        en: 'To keep the server lightweight, free accounts should host H5P on h5p.org / Lumi and use the "Link / <iframe>" tab. Contact the administrator to upgrade to Premium (Cloudflare R2 CDN storage).',
                        zh: '为减轻服务器负载，免费账号请使用“链接 / <iframe>”标签页。如需升级至 Cloudflare R2 高速存储，请联系管理员开通专业版。',
                      })}
                    </p>
                  </div>
                </div>
              )}

              <textarea
                rows={2}
                value={contentText}
                onChange={(e) => setContentText(e.target.value)}
                placeholder={tx({
                  vi: 'Hướng dẫn ngắn cho sinh viên (không bắt buộc)...',
                  en: 'Optional instructions for students...',
                  zh: '给学生的简短说明（选填）...',
                })}
                className="w-full px-3 py-2 rounded-lg border border-cyan-200 bg-white text-xs"
              />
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
                    setTitle(
                      tx({
                        vi: `Bài kiểm tra: ${found.title}`,
                        en: `Exam: ${found.title}`,
                        zh: `考试：${found.title}`,
                      }),
                    );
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

          {/* Moodle Activity Completion: Due Date & Restrict Access */}
          <div className="p-3.5 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div className="space-y-1">
              <label className="text-[11px] font-bold text-ink-700 flex items-center gap-1.5">
                <Calendar className="w-3.5 h-3.5 text-indigo-600" />
                {tx({ vi: 'Hạn hoàn thành / Hạn nộp (không bắt buộc)', en: 'Due Date / Deadline (optional)', zh: '截止时间（选填）' })}
              </label>
              <input
                type="datetime-local"
                value={dueDate}
                onChange={(e) => setDueDate(e.target.value)}
                className="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs"
              />
            </div>
            <div className="space-y-1">
              <label className="text-[11px] font-bold text-ink-700 flex items-center gap-1.5">
                <Lock className="w-3.5 h-3.5 text-amber-600" />
                {tx({ vi: 'Điều kiện mở khóa (Restrict Access)', en: 'Restrict Access (Prerequisite)', zh: '解锁前置条件' })}
              </label>
              <select
                value={prerequisiteItemId}
                onChange={(e) => setPrerequisiteItemId(e.target.value)}
                className="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs"
              >
                <option value="">
                  {tx({ vi: 'Không giới hạn (Mở tự do)', en: 'None (Always unlocked)', zh: '无限制（自由访问）' })}
                </option>
                {existingClassItems
                  .filter((it) => it.id !== initialItem?.id)
                  .map((it) => (
                    <option key={it.id} value={it.id}>
                      {tx({ vi: 'Phải xong:', en: 'Requires:', zh: '需完成：' })} {it.title}
                    </option>
                  ))}
              </select>
            </div>
          </div>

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

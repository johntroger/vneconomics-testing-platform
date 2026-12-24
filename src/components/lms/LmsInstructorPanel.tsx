import React, { useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import QRCode from 'qrcode';
import {
  AlertTriangle,
  ArrowDown,
  ArrowLeft,
  ArrowUp,
  Award,
  BookOpen,
  Calendar,
  CheckCircle2,
  ChevronDown,
  ChevronRight,
  ClipboardCheck,
  Copy,
  Download,
  Edit3,
  ExternalLink,
  Eye,
  EyeOff,
  FileText,
  GraduationCap,
  Layers,
  Link2,
  ListChecks,
  Loader2,
  Lock,
  Megaphone,
  MessageSquare,
  Pin,
  Plus,
  Puzzle,
  QrCode,
  Save,
  Search,
  Send,
  ShieldCheck,
  SlidersHorizontal,
  Trash2,
  Users,
  Video,
  X,
} from 'lucide-react';
import { ModalTourButton } from '../common/ModalTourButton';
import { LMS_CLASS_MODAL_STEPS, MODAL_TOUR_IDS } from '../../data/modalGuidedTours';
import { useExamPlatform } from '../../context/ExamContext';
import { useTranslation } from '../../i18n';
import {
  LMS_COVER_THEMES,
  type LmsClassStatus,
  type LmsClassSummary,
  type LmsCoverTheme,
  type LmsEnrollmentMode,
  type LmsInstructorClassDetail,
  type LmsItem,
  type LmsItemType,
  type LmsModule,
  type LmsSyllabus,
} from '../../types/lms';
import {
  fetchInstructorLmsClassDetail,
  fetchInstructorLmsClasses,
  instructorCreateLmsClass,
  instructorDeleteAnnouncement,
  instructorDeleteItem,
  instructorDeleteLmsClass,
  instructorDeleteModule,
  instructorDeleteQa,
  instructorGradeSubmission,
  instructorReorderModules,
  instructorReplyQa,
  instructorSaveAnnouncement,
  instructorSaveItem,
  instructorSaveModule,
  instructorToggleResolveQa,
  instructorUpdateEnrollment,
  instructorUpdateLmsClass,
} from '../../services/lmsApi';
import {
  classifyStudentRisk,
  exportLmsRosterXlsx,
  getDeadlineStatus,
  getEffectiveSyllabus,
} from '../../utils/lmsHelpers';
import { LmsCredentialsTab } from './LmsCredentialsTab';
import { LmsItemEditorModal } from './LmsItemEditorModal';

type WorkspaceTab = 'CURRICULUM' | 'SYLLABUS' | 'GRADES' | 'STUDENTS' | 'ANNOUNCEMENTS' | 'QA' | 'CREDENTIALS';

const ACTIVITY_META: Record<
  LmsItemType,
  {
    Icon: typeof FileText;
    badge: string;
    iconBg: string;
    label: { vi: string; en: string; zh: string };
    desc: { vi: string; en: string; zh: string };
  }
> = {
  DOCUMENT: {
    Icon: FileText,
    badge: 'bg-blue-50 text-blue-700 border-blue-200',
    iconBg: 'bg-blue-600 text-white',
    label: { vi: 'Tài liệu (Link)', en: 'Document Link', zh: '文档链接' },
    desc: {
      vi: 'Gắn link Google Drive, OneDrive, Canva hoặc PDF trực tuyến',
      en: 'Attach Google Drive, OneDrive, Canva, or online PDF links',
      zh: '附加 Google Drive、OneDrive、Canva 或在线 PDF 链接',
    },
  },
  VIDEO: {
    Icon: Video,
    badge: 'bg-rose-50 text-rose-700 border-rose-200',
    iconBg: 'bg-rose-600 text-white',
    label: { vi: 'Video YouTube', en: 'Video Lecture', zh: '视频课程' },
    desc: {
      vi: 'Nhúng trực tiếp video YouTube, Vimeo hoặc Drive kèm ghi chú',
      en: 'Embed YouTube, Vimeo, or Drive lecture videos with notes',
      zh: '直接嵌入 YouTube、Vimeo 或 Drive 视频与笔记',
    },
  },
  ARTICLE: {
    Icon: BookOpen,
    badge: 'bg-emerald-50 text-emerald-700 border-emerald-200',
    iconBg: 'bg-emerald-600 text-white',
    label: { vi: 'Bài học + YouTube', en: 'Lesson Page', zh: '图文视频课' },
    desc: {
      vi: 'Bài giảng có công thức KaTeX và có thể nhúng video YouTube',
      en: 'Rich study page with KaTeX math and optional YouTube video',
      zh: '支持 KaTeX 公式与嵌入 YouTube 视频的课程讲义',
    },
  },
  PRACTICE_QUIZ: {
    Icon: ListChecks,
    badge: 'bg-indigo-50 text-indigo-700 border-indigo-200',
    iconBg: 'bg-indigo-600 text-white',
    label: { vi: 'Quiz ôn tập', en: 'Practice Quiz', zh: '练习测验' },
    desc: {
      vi: 'Rút câu hỏi 1-chạm từ Tab 2, chấm ngay & lưu Sổ câu sai',
      en: '1-click import from Tab 2 Bank, auto-graded with explanations',
      zh: '从标签页 2 题库一键导入，即时批改并收录错题本',
    },
  },
  FLASHCARDS: {
    Icon: Layers,
    badge: 'bg-amber-50 text-amber-700 border-amber-200',
    iconBg: 'bg-amber-500 text-white',
    label: { vi: 'Flashcards', en: 'Flashcards', zh: '记忆闪卡' },
    desc: {
      vi: 'Bộ thẻ lật ôn khái niệm theo phương pháp tự đánh giá ghi nhớ',
      en: 'Interactive flip-card deck with active recall self-rating',
      zh: '交互式翻转记忆卡，支持自我掌握度评估',
    },
  },
  ASSIGNMENT: {
    Icon: ClipboardCheck,
    badge: 'bg-orange-50 text-orange-700 border-orange-200',
    iconBg: 'bg-orange-600 text-white',
    label: { vi: 'Bài tập nộp Link', en: 'Assignment (Link)', zh: '作业（链接提交）' },
    desc: {
      vi: 'Giao bài tập có hạn nộp, sinh viên nộp link Drive/Docs & chấm điểm',
      en: 'Assign tasks with due dates, collect Drive/Docs links & grade',
      zh: '布置带截止日期的作业，收集链接并在线批改评分',
    },
  },
  H5P: {
    Icon: Puzzle,
    badge: 'bg-cyan-50 text-cyan-700 border-cyan-200',
    iconBg: 'bg-cyan-600 text-white',
    label: { vi: 'H5P Tương tác', en: 'H5P Interactive', zh: 'H5P 互动内容' },
    desc: {
      vi: 'Nhúng Video tương tác, Kéo thả, Trình chiếu, Hotspots từ h5p.org',
      en: 'Embed Interactive Video, Drag & Drop, Hotspots from h5p.org',
      zh: '嵌入来自 h5p.org 的互动视频、拖拽题、热点图等内容',
    },
  },
  EXAM_LINK: {
    Icon: Link2,
    badge: 'bg-violet-50 text-violet-700 border-violet-200',
    iconBg: 'bg-violet-600 text-white',
    label: { vi: 'Link Phòng thi', en: 'Exam Room Link', zh: '考场直达' },
    desc: {
      vi: 'Gắn đề kiểm tra từ Tab 3 để sinh viên vào phòng thi đúng mã PIN',
      en: 'Link an official Tab 3 Exam with its 6-digit PIN pre-filled',
      zh: '关联标签页 3 正式试卷，自动填入考场 PIN 码',
    },
  },
};

interface LmsInstructorPanelProps {
  selectedCourseId?: string;
}

export const LmsInstructorPanel: React.FC<LmsInstructorPanelProps> = ({ selectedCourseId = '' }) => {
  const { courses, questions, exams } = useExamPlatform();
  const { tx } = useTranslation();

  const [classes, setClasses] = useState<LmsClassSummary[]>([]);
  const [loadingList, setLoadingList] = useState(true);
  const [isOfflineDemo, setIsOfflineDemo] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [toast, setToast] = useState('');

  // Selected class workspace
  const [selectedClassId, setSelectedClassId] = useState<string | null>(null);
  const [detail, setDetail] = useState<LmsInstructorClassDetail | null>(null);
  const [loadingDetail, setLoadingDetail] = useState(false);
  const [workspaceTab, setWorkspaceTab] = useState<WorkspaceTab>('CURRICULUM');
  const [editMode, setEditMode] = useState(true); // Moodle 4.5 Edit Mode toggle
  const [collapsedModules, setCollapsedModules] = useState<Record<string, boolean>>({});

  // Moodle Activity Chooser modal (moduleId when open)
  const [chooserModuleId, setChooserModuleId] = useState<string | null>(null);

  // Modals
  const [classModalOpen, setClassModalOpen] = useState(false);
  const [editingClass, setEditingClass] = useState<LmsClassSummary | null>(null);
  const [qrModalClass, setQrModalClass] = useState<{ title: string; joinCode: string } | null>(null);
  const [qrDataUrl, setQrDataUrl] = useState('');

  // Class form
  const [clsTitle, setClsTitle] = useState('');
  const [clsDesc, setClsDesc] = useState('');
  const [clsCourseId, setClsCourseId] = useState('');
  const [clsSemester, setClsSemester] = useState('HK1 2026–2027');
  const [clsTheme, setClsTheme] = useState<LmsCoverTheme>('ocean-indigo');
  const [clsMode, setClsMode] = useState<LmsEnrollmentMode>('OPEN_CODE');
  const [clsStatus, setClsStatus] = useState<LmsClassStatus>('PUBLISHED');
  const [clsSaving, setClsSaving] = useState(false);

  // Module inline create
  const [newModTitle, setNewModTitle] = useState('');
  const [addingModule, setAddingModule] = useState(false);

  // Item modal
  const [itemModal, setItemModal] = useState<{
    moduleId: string;
    initialItem: LmsItem | null;
    initialItemType?: LmsItemType;
  } | null>(null);

  // Announcement form
  const [annTitle, setAnnTitle] = useState('');
  const [annContent, setAnnContent] = useState('');
  const [annPinned, setAnnPinned] = useState(false);

  // Student filter + risk filter
  const [studentSearch, setStudentSearch] = useState('');
  const [riskFilter, setRiskFilter] = useState<'ALL' | 'AT_RISK' | 'ON_TRACK'>('ALL');

  // Syllabus editor draft
  const [sylDraft, setSylDraft] = useState<Required<LmsSyllabus>>(() => getEffectiveSyllabus(null));
  const [newCloText, setNewCloText] = useState('');
  const [savingSyllabus, setSavingSyllabus] = useState(false);

  // Grading drafts: key = `${itemId}:${studentId}`
  const [gradeDrafts, setGradeDrafts] = useState<Record<string, { score: string; feedback: string }>>({});
  const [gradingKey, setGradingKey] = useState('');

  // Q&A reply drafts
  const [replyDrafts, setReplyDrafts] = useState<Record<string, string>>({});

  const showToast = (msg: string) => {
    setToast(msg);
    window.setTimeout(() => setToast((cur) => (cur === msg ? '' : cur)), 2800);
  };

  const loadClasses = async () => {
    setLoadingList(true);
    const res = await fetchInstructorLmsClasses();
    setClasses(res.classes);
    setIsOfflineDemo(res.isOfflineDemo);
    setLoadingList(false);
  };

  const loadClassDetail = async (classId: string) => {
    setLoadingDetail(true);
    const res = await fetchInstructorLmsClassDetail(classId);
    if (res.ok) {
      setDetail(res.data);
      setSylDraft(getEffectiveSyllabus(res.data.lmsClass.syllabus));
    } else {
      showToast(res.error);
    }
    setLoadingDetail(false);
  };

  useEffect(() => {
    void loadClasses();
  }, []);

  useEffect(() => {
    if (!qrModalClass) {
      setQrDataUrl('');
      return;
    }
    const url = `${window.location.origin}/lms/${qrModalClass.joinCode}`;
    void QRCode.toDataURL(url, { width: 320, margin: 2 })
      .then((du) => setQrDataUrl(du))
      .catch(() => setQrDataUrl(''));
  }, [qrModalClass]);

  const filteredClasses = useMemo(() => {
    const q = searchQuery.trim().toLowerCase();
    if (!q) return classes;
    return classes.filter(
      (c) =>
        c.title.toLowerCase().includes(q) ||
        c.joinCode.toLowerCase().includes(q) ||
        c.semester.toLowerCase().includes(q),
    );
  }, [classes, searchQuery]);

  const openCreateClassModal = () => {
    setEditingClass(null);
    setClsTitle('');
    setClsDesc('');
    setClsCourseId(selectedCourseId || courses[0]?.id || '');
    setClsSemester('HK1 2026–2027');
    setClsTheme('ocean-indigo');
    setClsMode('OPEN_CODE');
    setClsStatus('PUBLISHED');
    setClassModalOpen(true);
  };

  const openEditClassModal = (cls: LmsClassSummary) => {
    setEditingClass(cls);
    setClsTitle(cls.title);
    setClsDesc(cls.description);
    setClsCourseId(cls.courseId);
    setClsSemester(cls.semester);
    setClsTheme(cls.coverTheme);
    setClsMode(cls.enrollmentMode);
    setClsStatus(cls.status);
    setClassModalOpen(true);
  };

  const handleSaveClass = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!clsTitle.trim()) return;
    setClsSaving(true);
    if (editingClass) {
      const res = await instructorUpdateLmsClass({
        id: editingClass.id,
        title: clsTitle.trim(),
        description: clsDesc.trim(),
        courseId: clsCourseId,
        semester: clsSemester.trim(),
        coverTheme: clsTheme,
        enrollmentMode: clsMode,
        status: clsStatus,
      });
      setClsSaving(false);
      if (res.ok) {
        setClassModalOpen(false);
        await loadClasses();
        if (selectedClassId === editingClass.id) await loadClassDetail(editingClass.id);
        showToast(tx({ vi: 'Đã cập nhật lớp LMS.', en: 'LMS class updated.', zh: 'LMS 班级已更新。' }));
      } else {
        showToast(res.error);
      }
    } else {
      const res = await instructorCreateLmsClass({
        title: clsTitle.trim(),
        description: clsDesc.trim(),
        courseId: clsCourseId,
        semester: clsSemester.trim(),
        coverTheme: clsTheme,
        enrollmentMode: clsMode,
        status: clsStatus,
      });
      setClsSaving(false);
      if (res.ok) {
        setClassModalOpen(false);
        await loadClasses();
        setSelectedClassId(res.lmsClass.id);
        setWorkspaceTab('CURRICULUM');
        await loadClassDetail(res.lmsClass.id);
        showToast(
          tx({
            vi: `Đã tạo lớp LMS! Mã tham gia: ${res.lmsClass.joinCode}`,
            en: `LMS class created! Join code: ${res.lmsClass.joinCode}`,
            zh: `LMS 班级已创建！加入码：${res.lmsClass.joinCode}`,
          }),
        );
      } else {
        showToast(res.error);
      }
    }
  };

  const handleDeleteClass = async (cls: LmsClassSummary) => {
    if (
      !window.confirm(
        tx({
          vi: `Xóa lớp "${cls.title}" và toàn bộ tài liệu bên trong?`,
          en: `Delete class "${cls.title}" and all its materials?`,
          zh: `确定删除班级“${cls.title}”及其全部资料吗？`,
        }),
      )
    )
      return;
    const ok = await instructorDeleteLmsClass(cls.id);
    if (ok) {
      if (selectedClassId === cls.id) {
        setSelectedClassId(null);
        setDetail(null);
      }
      await loadClasses();
      showToast(tx({ vi: 'Đã xóa lớp LMS.', en: 'Class deleted.', zh: '班级已删除。' }));
    }
  };

  const handleOpenClass = async (classId: string) => {
    setSelectedClassId(classId);
    setWorkspaceTab('CURRICULUM');
    await loadClassDetail(classId);
  };

  const handleCopyJoinLink = async (joinCode: string) => {
    const link = `${window.location.origin}/lms/${joinCode}`;
    try {
      await navigator.clipboard.writeText(link);
      showToast(
        tx({
          vi: `Đã chép link tham gia: ${link}`,
          en: `Copied join link: ${link}`,
          zh: `已复制加入链接：${link}`,
        }),
      );
    } catch {
      showToast(link);
    }
  };

  const handleAddModule = async () => {
    if (!detail || !newModTitle.trim()) return;
    setAddingModule(true);
    const res = await instructorSaveModule({
      classId: detail.lmsClass.id,
      title: newModTitle.trim(),
    });
    setAddingModule(false);
    if (res.ok) {
      setNewModTitle('');
      await loadClassDetail(detail.lmsClass.id);
      showToast(tx({ vi: 'Đã thêm Chương / Chủ đề mới.', en: 'Topic section added.', zh: '已添加新主题章节。' }));
    } else {
      showToast(res.error);
    }
  };

  const handleMoveModule = async (modIndex: number, dir: -1 | 1) => {
    if (!detail) return;
    const target = modIndex + dir;
    if (target < 0 || target >= detail.modules.length) return;
    const ids = detail.modules.map((m) => m.id);
    [ids[modIndex], ids[target]] = [ids[target], ids[modIndex]];
    await instructorReorderModules(detail.lmsClass.id, ids);
    await loadClassDetail(detail.lmsClass.id);
  };

  const handleDeleteModule = async (mod: LmsModule) => {
    if (!detail) return;
    if (
      !window.confirm(
        tx({
          vi: `Xóa chương "${mod.title}" cùng toàn bộ bài học bên trong?`,
          en: `Delete topic "${mod.title}" and all activities inside it?`,
          zh: `确定删除主题“${mod.title}”及其内部全部内容吗？`,
        }),
      )
    )
      return;
    await instructorDeleteModule(detail.lmsClass.id, mod.id);
    await loadClassDetail(detail.lmsClass.id);
  };

  const handleToggleItemVisibility = async (item: LmsItem) => {
    if (!detail) return;
    await instructorSaveItem({
      ...item,
      isPublished: !item.isPublished,
    });
    await loadClassDetail(detail.lmsClass.id);
  };

  const handleSaveItem = async (
    payload: Partial<LmsItem> & { classId: string; moduleId: string; title: string },
  ) => {
    const res = await instructorSaveItem(payload);
    if (!res.ok) throw new Error(res.error);
    setItemModal(null);
    if (detail) await loadClassDetail(detail.lmsClass.id);
    showToast(tx({ vi: 'Đã lưu hoạt động / học liệu.', en: 'Activity saved.', zh: '学习活动已保存。' }));
  };

  const handleDeleteItem = async (item: LmsItem) => {
    if (!detail) return;
    if (
      !window.confirm(
        tx({
          vi: `Xóa "${item.title}"?`,
          en: `Delete "${item.title}"?`,
          zh: `确定删除“${item.title}”吗？`,
        }),
      )
    )
      return;
    await instructorDeleteItem(detail.lmsClass.id, item.id);
    await loadClassDetail(detail.lmsClass.id);
  };

  const handleCreateAnnouncement = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!detail || !annTitle.trim() || !annContent.trim()) return;
    const res = await instructorSaveAnnouncement({
      classId: detail.lmsClass.id,
      title: annTitle.trim(),
      content: annContent.trim(),
      isPinned: annPinned,
    });
    if (res.ok) {
      setAnnTitle('');
      setAnnContent('');
      setAnnPinned(false);
      await loadClassDetail(detail.lmsClass.id);
      showToast(tx({ vi: 'Đã đăng thông báo lớp.', en: 'Announcement posted.', zh: '公告已发布。' }));
    } else {
      showToast(res.error);
    }
  };

  const handleEnrollmentAction = async (
    enrollmentId: string,
    status: 'ACTIVE' | 'REMOVED',
  ) => {
    if (!detail) return;
    await instructorUpdateEnrollment(detail.lmsClass.id, enrollmentId, status);
    await loadClassDetail(detail.lmsClass.id);
  };

  const handleSaveGrade = async (item: LmsItem, studentId: string) => {
    if (!detail) return;
    const key = `${item.id}:${studentId}`;
    const draft = gradeDrafts[key];
    const maxScore = item.config?.maxPoints ?? 10;
    const score = Number(draft?.score ?? 0);
    if (Number.isNaN(score) || score < 0 || score > maxScore) {
      showToast(
        tx({
          vi: `Điểm phải nằm trong khoảng 0 đến ${maxScore}.`,
          en: `Score must be between 0 and ${maxScore}.`,
          zh: `分数必须在 0 到 ${maxScore} 之间。`,
        }),
      );
      return;
    }
    setGradingKey(key);
    const res = await instructorGradeSubmission({
      classId: detail.lmsClass.id,
      itemId: item.id,
      studentId,
      score,
      maxScore,
      teacherFeedback: draft?.feedback || '',
    });
    setGradingKey('');
    if (res.ok) {
      await loadClassDetail(detail.lmsClass.id);
      showToast(tx({ vi: 'Đã lưu điểm & nhận xét.', en: 'Grade & feedback saved.', zh: '成绩与评语已保存。' }));
    } else {
      showToast(res.error);
    }
  };

  const handleReplyQa = async (parentId: string, itemId: string) => {
    if (!detail) return;
    const text = (replyDrafts[parentId] || '').trim();
    if (!text) return;
    const res = await instructorReplyQa({
      classId: detail.lmsClass.id,
      parentId,
      itemId,
      content: text,
    });
    if (res.ok) {
      setReplyDrafts((prev) => ({ ...prev, [parentId]: '' }));
      await loadClassDetail(detail.lmsClass.id);
    } else {
      showToast(res.error);
    }
  };

  const studentAnalytics = useMemo(() => {
    if (!detail) return { total: 0, pending: 0, avgProgress: 0, avgQuiz: null as number | null };
    const active = detail.enrollments.filter((e) => e.status === 'ACTIVE');
    const pending = detail.enrollments.filter((e) => e.status === 'PENDING').length;
    const avgProgress = active.length
      ? Math.round(active.reduce((s, e) => s + e.completionPercent, 0) / active.length)
      : 0;
    const quizScores = active.map((e) => e.avgQuizPercent).filter((v): v is number => v !== null);
    const avgQuiz = quizScores.length
      ? Math.round((quizScores.reduce((s, v) => s + v, 0) / quizScores.length) * 10) / 10
      : null;
    return { total: active.length, pending, avgProgress, avgQuiz };
  }, [detail]);

  const filteredEnrollments = useMemo(() => {
    if (!detail) return [];
    const q = studentSearch.trim().toLowerCase();
    return detail.enrollments.filter((e) => {
      if (riskFilter === 'AT_RISK') {
        const risk = classifyStudentRisk(e);
        if (risk === 'ON_TRACK') return false;
      } else if (riskFilter === 'ON_TRACK') {
        if (classifyStudentRisk(e) !== 'ON_TRACK') return false;
      }
      if (!q) return true;
      return (
        e.fullName.toLowerCase().includes(q) ||
        e.studentCode.toLowerCase().includes(q) ||
        e.email.toLowerCase().includes(q)
      );
    });
  }, [detail, studentSearch, riskFilter]);

  const atRiskCount = useMemo(() => {
    if (!detail) return 0;
    return detail.enrollments.filter((e) => classifyStudentRisk(e) === 'AT_RISK').length;
  }, [detail]);

  const handleSaveSyllabus = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!detail) return;
    setSavingSyllabus(true);
    const res = await instructorUpdateLmsClass({
      id: detail.lmsClass.id,
      syllabus: sylDraft,
    });
    setSavingSyllabus(false);
    if (res.ok) {
      await loadClassDetail(detail.lmsClass.id);
      showToast(tx({ vi: 'Đã lưu Đề cương & Quy chế chấm điểm.', en: 'Syllabus & grading weights saved.', zh: '课程大纲与评分权重已保存。' }));
    } else {
      showToast(res.error);
    }
  };

  const assignmentItems = useMemo(
    () => (detail ? detail.items.filter((i) => i.itemType === 'ASSIGNMENT') : []),
    [detail],
  );

  const submissionsCount = useMemo(() => {
    if (!detail) return 0;
    const assignIds = new Set(assignmentItems.map((a) => a.id));
    return (detail.progressList || []).filter(
      (p) => assignIds.has(p.itemId) && Boolean(p.payload?.submissionUrl),
    ).length;
  }, [detail, assignmentItems]);

  const rootQaPosts = useMemo(
    () => (detail ? detail.qaPosts.filter((q) => !q.parentId) : []),
    [detail],
  );

  const repliesByParent = useMemo(() => {
    const map: Record<string, typeof rootQaPosts> = {};
    if (!detail) return map;
    for (const q of detail.qaPosts) {
      if (q.parentId) {
        (map[q.parentId] ||= []).push(q);
      }
    }
    return map;
  }, [detail]);

  // =========================================================================
  // MOODLE 4.5 CLASS WORKSPACE VIEW
  // =========================================================================
  if (selectedClassId && detail) {
    const theme = LMS_COVER_THEMES[detail.lmsClass.coverTheme] || LMS_COVER_THEMES['ocean-indigo'];
    const itemsByModule: Record<string, LmsItem[]> = {};
    for (const it of detail.items) {
      (itemsByModule[it.moduleId] ||= []).push(it);
    }
    const allCollapsed =
      detail.modules.length > 0 && detail.modules.every((m) => Boolean(collapsedModules[m.id]));

    return (
      <div className="space-y-4">
        {toast && (
          <div className="fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold shadow-xl">
            {toast}
          </div>
        )}

        {/* Moodle Course Header Card */}
        <div className="rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm">
          <div className={`bg-gradient-to-r ${theme.gradient} text-white px-5 py-4`}>
            <div className="flex flex-wrap items-center justify-between gap-3">
              <div className="flex items-center gap-2 text-xs">
                <button
                  type="button"
                  onClick={() => {
                    setSelectedClassId(null);
                    setDetail(null);
                    void loadClasses();
                  }}
                  className="inline-flex items-center gap-1 font-bold text-white/90 hover:text-white bg-white/15 hover:bg-white/25 px-2.5 py-1 rounded-lg transition"
                >
                  <ArrowLeft className="w-3.5 h-3.5" />
                  {tx({ vi: 'Khóa học LMS', en: 'LMS Courses', zh: 'LMS 课程' })}
                </button>
                <span className="text-white/60">/</span>
                <span className="font-mono font-extrabold tracking-wider bg-black/20 px-2 py-0.5 rounded">
                  {detail.lmsClass.joinCode}
                </span>
                {detail.lmsClass.semester && (
                  <span className="hidden sm:inline px-2 py-0.5 rounded bg-white/15 font-semibold">
                    {detail.lmsClass.semester}
                  </span>
                )}
              </div>

              {/* Moodle 4.5 Edit Mode Toggle Switch */}
              <div className="flex flex-wrap items-center gap-2">
                <button
                  type="button"
                  onClick={() => setEditMode((v) => !v)}
                  className={`px-3 py-1.5 rounded-xl text-xs font-extrabold flex items-center gap-2 border transition ${
                    editMode
                      ? 'bg-amber-400 text-slate-900 border-amber-300 shadow-sm'
                      : 'bg-white/15 text-white border-white/25 hover:bg-white/25'
                  }`}
                >
                  <SlidersHorizontal className="w-3.5 h-3.5" />
                  <span>{tx({ vi: 'Chế độ chỉnh sửa', en: 'Edit Mode', zh: '编辑模式' })}</span>
                  <span
                    className={`w-7 h-4 rounded-full p-0.5 flex items-center transition ${
                      editMode ? 'bg-slate-900 justify-end' : 'bg-white/30 justify-start'
                    }`}
                  >
                    <span className="w-3 h-3 rounded-full bg-white shadow-xs" />
                  </span>
                </button>
                <button
                  type="button"
                  onClick={() =>
                    setQrModalClass({
                      title: detail.lmsClass.title,
                      joinCode: detail.lmsClass.joinCode,
                    })
                  }
                  className="px-3 py-1.5 rounded-xl bg-white text-slate-900 hover:bg-slate-100 text-xs font-bold flex items-center gap-1.5 shadow-sm"
                >
                  <QrCode className="w-3.5 h-3.5" />
                  {tx({ vi: 'Chiếu QR', en: 'QR Code', zh: '二维码' })}
                </button>
                <button
                  type="button"
                  onClick={() => handleCopyJoinLink(detail.lmsClass.joinCode)}
                  className="px-2.5 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold flex items-center gap-1"
                  title={tx({ vi: 'Chép Link tham gia', en: 'Copy Join Link', zh: '复制加入链接' })}
                >
                  <Copy className="w-3.5 h-3.5" />
                </button>
                <Link
                  to={`/lms/${detail.lmsClass.joinCode}`}
                  target="_blank"
                  rel="noreferrer"
                  className="px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold flex items-center gap-1.5"
                >
                  <ExternalLink className="w-3.5 h-3.5" />
                  {tx({ vi: 'Góc SV', en: 'Student View', zh: '学生视角' })}
                </Link>
              </div>
            </div>

            <h2 className="text-xl sm:text-2xl font-extrabold tracking-tight mt-3">
              {detail.lmsClass.title}
            </h2>
            {detail.lmsClass.description && (
              <p className="text-xs text-white/90 mt-1 max-w-3xl line-clamp-2">
                {detail.lmsClass.description}
              </p>
            )}
          </div>

          {/* Moodle Secondary Navigation Bar */}
          <div className="px-4 sm:px-5 bg-white border-t border-slate-100 flex flex-wrap items-center gap-1 overflow-x-auto">
            {(
              [
                {
                  id: 'CURRICULUM' as const,
                  Icon: BookOpen,
                  label: tx({ vi: 'Khóa học', en: 'Course', zh: '课程内容' }),
                  count: detail.items.length,
                },
                {
                  id: 'SYLLABUS' as const,
                  Icon: FileText,
                  label: tx({ vi: 'Đề cương & CLO', en: 'Syllabus & CLOs', zh: '大纲与目标' }),
                  count: sylDraft.learningOutcomes.length,
                },
                {
                  id: 'GRADES' as const,
                  Icon: Award,
                  label: tx({ vi: 'Điểm số & Chấm bài', en: 'Grades & Submissions', zh: '成绩与批改' }),
                  count: submissionsCount,
                },
                {
                  id: 'STUDENTS' as const,
                  Icon: Users,
                  label: tx({ vi: 'Thành viên', en: 'Participants', zh: '成员名单' }),
                  count: detail.enrollments.length,
                },
                {
                  id: 'ANNOUNCEMENTS' as const,
                  Icon: Megaphone,
                  label: tx({ vi: 'Thông báo', en: 'Announcements', zh: '班级公告' }),
                  count: detail.announcements.length,
                },
                {
                  id: 'QA' as const,
                  Icon: MessageSquare,
                  label: tx({ vi: 'Hỏi đáp (Q&A)', en: 'Q&A Forum', zh: '课程答疑' }),
                  count: rootQaPosts.filter((q) => !q.isResolved).length,
                },
                {
                  id: 'CREDENTIALS' as const,
                  Icon: ShieldCheck,
                  label: tx({ vi: 'Chứng chỉ NFT', en: 'NFT Certificates', zh: 'NFT 证书' }),
                  count: null,
                },
              ]
            ).map(({ id, Icon, label, count }) => {
              const active = workspaceTab === id;
              return (
                <button
                  key={id}
                  type="button"
                  data-tour={`lms-tab-${id}`}
                  onClick={() => setWorkspaceTab(id)}
                  className={`px-3.5 py-3 text-xs font-extrabold border-b-2 flex items-center gap-1.5 whitespace-nowrap transition ${
                    active
                      ? 'border-indigo-600 text-indigo-700'
                      : 'border-transparent text-ink-600 hover:text-ink-900 hover:border-slate-300'
                  }`}
                >
                  <Icon className="w-3.5 h-3.5" />
                  <span>{label}</span>
                  {count !== null && (
                    <span
                      className={`px-1.5 py-0.5 rounded-full text-[10px] ${
                        active ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-ink-500'
                      }`}
                    >
                      {count}
                    </span>
                  )}
                </button>
              );
            })}
          </div>
        </div>

        {loadingDetail ? (
          <div className="p-10 bg-white rounded-2xl border border-slate-200 text-center text-xs text-ink-500 flex items-center justify-center gap-2">
            <Loader2 className="w-4 h-4 animate-spin" />
            {tx({ vi: 'Đang tải dữ liệu khóa học...', en: 'Loading course workspace...', zh: '正在加载课程工作区...' })}
          </div>
        ) : (
          <>
            {workspaceTab === 'CREDENTIALS' && <LmsCredentialsTab classId={detail.lmsClass.id} />}

            {/* SUB-TAB 1: MOODLE COURSE TOPICS & ACTIVITIES */}
            {workspaceTab === 'CURRICULUM' && (
              <div data-tour="lms-curriculum-area" className="space-y-4">
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <div className="text-xs font-bold text-ink-500">
                    {detail.modules.length} {tx({ vi: 'chủ đề / chương', en: 'topics', zh: '个主题' })} •{' '}
                    {detail.items.length} {tx({ vi: 'hoạt động & học liệu', en: 'activities', zh: '项学习活动' })}
                  </div>
                  <button
                    type="button"
                    onClick={() => {
                      const next: Record<string, boolean> = {};
                      if (!allCollapsed) {
                        detail.modules.forEach((m) => (next[m.id] = true));
                      }
                      setCollapsedModules(next);
                    }}
                    className="text-xs font-bold text-indigo-700 hover:underline"
                  >
                    {allCollapsed
                      ? tx({ vi: 'Mở rộng tất cả', en: 'Expand all', zh: '全部展开' })
                      : tx({ vi: 'Thu gọn tất cả', en: 'Collapse all', zh: '全部折叠' })}
                  </button>
                </div>

                {detail.modules.map((mod, modIdx) => {
                  const modItems = itemsByModule[mod.id] || [];
                  const collapsed = Boolean(collapsedModules[mod.id]);
                  return (
                    <div
                      key={mod.id}
                      className="rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-xs"
                    >
                      <div className="px-4 py-3.5 bg-slate-50/90 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                        <button
                          type="button"
                          onClick={() =>
                            setCollapsedModules((prev) => ({
                              ...prev,
                              [mod.id]: !prev[mod.id],
                            }))
                          }
                          className="flex items-center gap-2.5 text-left min-w-0 flex-1"
                        >
                          <span className="w-6 h-6 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-ink-600 shrink-0">
                            {collapsed ? (
                              <ChevronRight className="w-4 h-4" />
                            ) : (
                              <ChevronDown className="w-4 h-4" />
                            )}
                          </span>
                          <span className="font-extrabold text-sm sm:text-base text-ink-900 truncate">
                            {mod.title}
                          </span>
                          <span className="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[10px] font-bold shrink-0">
                            {modItems.length}
                          </span>
                        </button>

                        {editMode && (
                          <div className="flex items-center gap-1">
                            <button
                              type="button"
                              disabled={modIdx === 0}
                              onClick={() => handleMoveModule(modIdx, -1)}
                              className="p-1.5 rounded-lg text-ink-500 hover:bg-white disabled:opacity-30"
                              title={tx({ vi: 'Đẩy lên', en: 'Move up', zh: '上移' })}
                            >
                              <ArrowUp className="w-3.5 h-3.5" />
                            </button>
                            <button
                              type="button"
                              disabled={modIdx === detail.modules.length - 1}
                              onClick={() => handleMoveModule(modIdx, 1)}
                              className="p-1.5 rounded-lg text-ink-500 hover:bg-white disabled:opacity-30"
                              title={tx({ vi: 'Đẩy xuống', en: 'Move down', zh: '下移' })}
                            >
                              <ArrowDown className="w-3.5 h-3.5" />
                            </button>
                            <button
                              type="button"
                              onClick={() => handleDeleteModule(mod)}
                              className="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50"
                              title={tx({ vi: 'Xóa chủ đề', en: 'Delete topic', zh: '删除主题' })}
                            >
                              <Trash2 className="w-4 h-4" />
                            </button>
                          </div>
                        )}
                      </div>

                      {!collapsed && (
                        <div className="p-3 sm:p-4 space-y-2.5">
                          {modItems.length === 0 ? (
                            <div className="px-4 py-6 rounded-xl border border-dashed border-slate-200 text-center text-xs text-ink-400">
                              {tx({
                                vi: 'Chưa có tài liệu nào trong chương này. Bấm "+ Thêm hoạt động hoặc tài nguyên" để gắn link tài liệu (Drive/OneDrive/PDF), bài học nhúng video YouTube, bài tập nộp link, quiz hoặc flashcard.',
                                en: 'No activities in this topic yet. Click "+ Add an activity or resource" to attach document links, lessons with YouTube videos, assignments, quizzes, or flashcards.',
                                zh: '本章节暂无内容，请点击“+ 添加活动或资源”附加资料链接、含 YouTube 视频的课程、作业、测验或闪卡。',
                              })}
                            </div>
                          ) : (
                            modItems.map((it) => {
                              const meta = ACTIVITY_META[it.itemType] || ACTIVITY_META.DOCUMENT;
                              const Icon = meta.Icon;
                              const dl = getDeadlineStatus(it.config?.dueDate);
                              const prereq = it.config?.prerequisiteItemId
                                ? detail.items.find((x) => x.id === it.config?.prerequisiteItemId)
                                : null;
                              return (
                                <div
                                  key={it.id}
                                  className={`p-3.5 rounded-2xl border transition flex flex-wrap items-center justify-between gap-3 ${
                                    it.isPublished
                                      ? 'border-slate-200 bg-white hover:border-indigo-300 hover:shadow-xs'
                                      : 'border-dashed border-amber-300 bg-amber-50/40'
                                  }`}
                                >
                                  <div className="flex items-start gap-3 min-w-0 flex-1">
                                    <div className={`w-10 h-10 rounded-xl ${meta.iconBg} flex items-center justify-center shadow-xs shrink-0`}>
                                      <Icon className="w-5 h-5" />
                                    </div>
                                    <div className="min-w-0 space-y-1">
                                      <div className="flex flex-wrap items-center gap-2">
                                        <span className="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-md border bg-slate-50 text-ink-600 border-slate-200">
                                          {tx(meta.label)}
                                        </span>
                                        <span className="text-sm font-extrabold text-ink-900">
                                          {it.title}
                                        </span>
                                        {!it.isPublished && (
                                          <span className="px-2 py-0.5 rounded-full bg-amber-200 text-amber-900 text-[10px] font-bold">
                                            {tx({ vi: 'Đang ẩn với SV', en: 'Hidden', zh: '已隐藏' })}
                                          </span>
                                        )}
                                      </div>

                                      <div className="flex flex-wrap items-center gap-2 text-[11px] text-ink-500">
                                        <span>⏱ {it.estimatedMinutes} {tx({ vi: 'phút', en: 'min', zh: '分钟' })}</span>
                                        {it.itemType === 'PRACTICE_QUIZ' && (
                                          <span>• {it.config?.questions?.length || 0} {tx({ vi: 'câu hỏi', en: 'questions', zh: '题' })}</span>
                                        )}
                                        {it.itemType === 'FLASHCARDS' && (
                                          <span>• {it.config?.flashcards?.length || 0} {tx({ vi: 'thẻ', en: 'cards', zh: '张卡' })}</span>
                                        )}
                                        {it.itemType === 'ASSIGNMENT' && (
                                          <span>• {tx({ vi: 'Thang điểm:', en: 'Max:', zh: '满分：' })} {it.config?.maxPoints ?? 10}</span>
                                        )}
                                        {dl.urgency !== 'NONE' && (
                                          <span
                                            className={`inline-flex items-center gap-1 px-2 py-0.5 rounded-md font-bold ${
                                              dl.urgency === 'OVERDUE'
                                                ? 'bg-rose-100 text-rose-800'
                                                : dl.urgency === 'DUE_SOON'
                                                  ? 'bg-amber-100 text-amber-800'
                                                  : 'bg-sky-50 text-sky-800'
                                            }`}
                                          >
                                            <Calendar className="w-3 h-3" />
                                            {tx({ vi: 'Hạn:', en: 'Due:', zh: '截止：' })} {dl.formatted}
                                          </span>
                                        )}
                                        {prereq && (
                                          <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-ink-700 font-semibold">
                                            <Lock className="w-3 h-3" />
                                            {tx({ vi: 'Cần xong:', en: 'Requires:', zh: '前置：' })} {prereq.title}
                                          </span>
                                        )}
                                      </div>
                                    </div>
                                  </div>

                                  {editMode && (
                                    <div className="flex items-center gap-1 shrink-0">
                                      <button
                                        type="button"
                                        onClick={() => handleToggleItemVisibility(it)}
                                        className="p-2 rounded-xl text-ink-500 hover:bg-slate-100"
                                        title={
                                          it.isPublished
                                            ? tx({ vi: 'Ẩn khỏi SV', en: 'Hide from students', zh: '对学生隐藏' })
                                            : tx({ vi: 'Hiện với SV', en: 'Show to students', zh: '对学生显示' })
                                        }
                                      >
                                        {it.isPublished ? <Eye className="w-4 h-4" /> : <EyeOff className="w-4 h-4 text-amber-600" />}
                                      </button>
                                      <button
                                        type="button"
                                        onClick={() => setItemModal({ moduleId: mod.id, initialItem: it })}
                                        className="p-2 rounded-xl text-indigo-600 hover:bg-indigo-50"
                                        title={tx({ vi: 'Chỉnh sửa', en: 'Edit', zh: '编辑' })}
                                      >
                                        <Edit3 className="w-4 h-4" />
                                      </button>
                                      <button
                                        type="button"
                                        onClick={() => handleDeleteItem(it)}
                                        className="p-2 rounded-xl text-rose-600 hover:bg-rose-50"
                                        title={tx({ vi: 'Xóa', en: 'Delete', zh: '删除' })}
                                      >
                                        <Trash2 className="w-4 h-4" />
                                      </button>
                                    </div>
                                  )}
                                </div>
                              );
                            })
                          )}

                          {/* Moodle inline "+ Add an activity or resource" button */}
                          {editMode && (
                            <button
                              type="button"
                              onClick={() => setChooserModuleId(mod.id)}
                              className="w-full py-2.5 rounded-xl border-2 border-dashed border-indigo-200 bg-indigo-50/40 hover:bg-indigo-50 hover:border-indigo-400 text-indigo-700 text-xs font-extrabold flex items-center justify-center gap-1.5 transition"
                            >
                              <Plus className="w-4 h-4" />
                              {tx({
                                vi: 'Thêm hoạt động hoặc tài nguyên (Activity Chooser)',
                                en: 'Add an activity or resource',
                                zh: '添加活动或资源',
                              })}
                            </button>
                          )}
                        </div>
                      )}
                    </div>
                  );
                })}

                {/* Add New Topic Section Bar */}
                {editMode && (
                  <div className="p-4 rounded-2xl bg-white border-2 border-dashed border-slate-300 flex flex-wrap items-center gap-2.5">
                    <input
                      type="text"
                      value={newModTitle}
                      onChange={(e) => setNewModTitle(e.target.value)}
                      onKeyDown={(e) => {
                        if (e.key === 'Enter') {
                          e.preventDefault();
                          void handleAddModule();
                        }
                      }}
                      placeholder={tx({
                        vi: '+ Thêm chủ đề / tuần học mới (VD: Tuần 3: Bài tập Tình huống & Ôn tập)...',
                        en: '+ Add a new topic / week section...',
                        zh: '+ 添加新的主题/周次章节...',
                      })}
                      className="flex-1 min-w-[220px] px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    />
                    <button
                      type="button"
                      disabled={addingModule || !newModTitle.trim()}
                      onClick={handleAddModule}
                      className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold flex items-center gap-1.5 disabled:opacity-50"
                    >
                      <Plus className="w-4 h-4" />
                      {tx({ vi: 'Thêm chủ đề', en: 'Add Topic', zh: '添加主题' })}
                    </button>
                  </div>
                )}
              </div>
            )}

            {/* SUB-TAB: INTERNATIONAL SYLLABUS, CLOs, WEIGHTS & CERTIFICATE */}
            {workspaceTab === 'SYLLABUS' && (
              <form onSubmit={handleSaveSyllabus} className="space-y-4">
                <div className="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                  <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                      <h3 className="text-sm font-extrabold text-ink-900">
                        {tx({ vi: 'Đề cương khóa học chuẩn Quốc tế (Syllabus & CLOs)', en: 'Course Syllabus, CLOs & Grading Policy', zh: '国际标准课程大纲、学习目标与评分权重' })}
                      </h3>
                      <p className="text-xs text-ink-500">
                        {tx({ vi: 'Thông tin này hiển thị công khai trong tab Đề cương và làm căn cứ cấp Chứng nhận cho sinh viên.', en: 'Shown in the student Syllabus tab and used to compute weighted grades and completion certificates.', zh: '将展示在学生端大纲页，并作为综合成绩与结业证书的评定依据。' })}
                      </p>
                    </div>
                    <button
                      type="submit"
                      disabled={savingSyllabus}
                      className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold flex items-center gap-1.5 disabled:opacity-60"
                    >
                      <Save className="w-3.5 h-3.5" />
                      {savingSyllabus ? '...' : tx({ vi: 'Lưu Đề cương', en: 'Save Syllabus', zh: '保存大纲' })}
                    </button>
                  </div>

                  {/* Instructor Bio */}
                  <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div className="space-y-1">
                      <label className="text-[11px] font-bold text-ink-700">{tx({ vi: 'Tên Giảng viên', en: 'Instructor Name', zh: '主讲教师' })}</label>
                      <input
                        type="text"
                        value={sylDraft.instructorName}
                        onChange={(e) => setSylDraft((p) => ({ ...p, instructorName: e.target.value }))}
                        placeholder={tx({ vi: 'TS. Nguyễn Văn A', en: 'Dr. Jane Smith', zh: '王伟 博士' })}
                        className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"
                      />
                    </div>
                    <div className="space-y-1">
                      <label className="text-[11px] font-bold text-ink-700">{tx({ vi: 'Chức danh / Bộ môn', en: 'Title / Department', zh: '职称 / 院系' })}</label>
                      <input
                        type="text"
                        value={sylDraft.instructorTitle}
                        onChange={(e) => setSylDraft((p) => ({ ...p, instructorTitle: e.target.value }))}
                        placeholder={tx({ vi: 'Khoa Kinh tế', en: 'Faculty of Economics', zh: '经济学院' })}
                        className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"
                      />
                    </div>
                    <div className="space-y-1">
                      <label className="text-[11px] font-bold text-ink-700">{tx({ vi: 'Giờ tiếp SV (Office Hours)', en: 'Office Hours', zh: '答疑时间' })}</label>
                      <input
                        type="text"
                        value={sylDraft.officeHours}
                        onChange={(e) => setSylDraft((p) => ({ ...p, officeHours: e.target.value }))}
                        placeholder={tx({ vi: 'Thứ 3 & Thứ 5 (14h–16h)', en: 'Tue & Thu (2–4 pm)', zh: '周二、周四 (14:00–16:00)' })}
                        className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"
                      />
                    </div>
                    <div className="space-y-1">
                      <label className="text-[11px] font-bold text-ink-700">{tx({ vi: 'Email liên hệ', en: 'Contact Email', zh: '联系邮箱' })}</label>
                      <input
                        type="email"
                        value={sylDraft.contactEmail}
                        onChange={(e) => setSylDraft((p) => ({ ...p, contactEmail: e.target.value }))}
                        placeholder="giangvien@vneconomics.com"
                        className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"
                      />
                    </div>
                  </div>

                  {/* Grading Weights & Certificate Policy */}
                  <div className="grid grid-cols-1 lg:grid-cols-2 gap-4 pt-2">
                    <div className="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-200 space-y-3">
                      <div className="flex items-center justify-between text-xs font-extrabold text-indigo-950">
                        <span>{tx({ vi: 'Trọng số tính điểm tổng kết LMS (%)', en: 'Weighted Grading Policy (%)', zh: '综合成绩权重 (%)' })}</span>
                        <span
                          className={`px-2 py-0.5 rounded-full text-[10px] ${
                            sylDraft.gradingWeights.quizPercent +
                              sylDraft.gradingWeights.assignmentPercent +
                              sylDraft.gradingWeights.completionPercent ===
                            100
                              ? 'bg-emerald-100 text-emerald-800'
                              : 'bg-amber-100 text-amber-800'
                          }`}
                        >
                          {tx({ vi: 'Tổng:', en: 'Sum:', zh: '总计：' })}{' '}
                          {sylDraft.gradingWeights.quizPercent +
                            sylDraft.gradingWeights.assignmentPercent +
                            sylDraft.gradingWeights.completionPercent}
                          %
                        </span>
                      </div>
                      <div className="grid grid-cols-3 gap-2">
                        <div>
                          <label className="text-[10px] font-bold text-ink-600 block mb-1">Quiz (%)</label>
                          <input
                            type="number"
                            min={0}
                            max={100}
                            value={sylDraft.gradingWeights.quizPercent}
                            onChange={(e) =>
                              setSylDraft((p) => ({
                                ...p,
                                gradingWeights: { ...p.gradingWeights, quizPercent: Number(e.target.value) || 0 },
                              }))
                            }
                            className="w-full px-2.5 py-1.5 rounded-lg border border-indigo-200 bg-white text-xs font-bold"
                          />
                        </div>
                        <div>
                          <label className="text-[10px] font-bold text-ink-600 block mb-1">{tx({ vi: 'Bài tập (%)', en: 'Assignments (%)', zh: '作业 (%)' })}</label>
                          <input
                            type="number"
                            min={0}
                            max={100}
                            value={sylDraft.gradingWeights.assignmentPercent}
                            onChange={(e) =>
                              setSylDraft((p) => ({
                                ...p,
                                gradingWeights: { ...p.gradingWeights, assignmentPercent: Number(e.target.value) || 0 },
                              }))
                            }
                            className="w-full px-2.5 py-1.5 rounded-lg border border-indigo-200 bg-white text-xs font-bold"
                          />
                        </div>
                        <div>
                          <label className="text-[10px] font-bold text-ink-600 block mb-1">{tx({ vi: 'Hoàn thành (%)', en: 'Completion (%)', zh: '完成度 (%)' })}</label>
                          <input
                            type="number"
                            min={0}
                            max={100}
                            value={sylDraft.gradingWeights.completionPercent}
                            onChange={(e) =>
                              setSylDraft((p) => ({
                                ...p,
                                gradingWeights: { ...p.gradingWeights, completionPercent: Number(e.target.value) || 0 },
                              }))
                            }
                            className="w-full px-2.5 py-1.5 rounded-lg border border-indigo-200 bg-white text-xs font-bold"
                          />
                        </div>
                      </div>
                    </div>

                    <div className="p-4 rounded-2xl bg-amber-50/60 border border-amber-200 space-y-3">
                      <label className="flex items-center gap-2 text-xs font-extrabold text-amber-950 cursor-pointer">
                        <input
                          type="checkbox"
                          checked={sylDraft.certificateEnabled}
                          onChange={(e) => setSylDraft((p) => ({ ...p, certificateEnabled: e.target.checked }))}
                          className="rounded text-amber-600"
                        />
                        <Award className="w-4 h-4 text-amber-600" />
                        {tx({ vi: 'Cấp Chứng nhận hoàn thành (Certificate + QR)', en: 'Enable Completion Certificate (with QR)', zh: '启用结业证书（含二维码核验）' })}
                      </label>
                      <div className="grid grid-cols-2 gap-2">
                        <div>
                          <label className="text-[10px] font-bold text-ink-600 block mb-1">{tx({ vi: 'Tiến độ tối thiểu (%)', en: 'Min Completion (%)', zh: '最低完成度 (%)' })}</label>
                          <input
                            type="number"
                            min={10}
                            max={100}
                            value={sylDraft.certificateMinCompletion}
                            onChange={(e) =>
                              setSylDraft((p) => ({ ...p, certificateMinCompletion: Number(e.target.value) || 80 }))
                            }
                            className="w-full px-2.5 py-1.5 rounded-lg border border-amber-200 bg-white text-xs font-bold"
                          />
                        </div>
                        <div>
                          <label className="text-[10px] font-bold text-ink-600 block mb-1">{tx({ vi: 'Điểm tổng kết tối thiểu (/10)', en: 'Min Score (/10)', zh: '最低综合分 (/10)' })}</label>
                          <input
                            type="number"
                            step="0.5"
                            min={0}
                            max={10}
                            value={sylDraft.certificateMinScore10}
                            onChange={(e) =>
                              setSylDraft((p) => ({ ...p, certificateMinScore10: Number(e.target.value) || 5 }))
                            }
                            className="w-full px-2.5 py-1.5 rounded-lg border border-amber-200 bg-white text-xs font-bold"
                          />
                        </div>
                      </div>
                    </div>
                  </div>

                  {/* CLOs List */}
                  <div className="space-y-2 pt-2">
                    <div className="text-xs font-extrabold text-ink-800">
                      {tx({ vi: 'Chuẩn đầu ra học phần (Course Learning Outcomes — CLOs)', en: 'Course Learning Outcomes (CLOs)', zh: '课程学习目标 (CLOs)' })}
                    </div>
                    <div className="flex gap-2">
                      <input
                        type="text"
                        value={newCloText}
                        onChange={(e) => setNewCloText(e.target.value)}
                        onKeyDown={(e) => {
                          if (e.key === 'Enter') {
                            e.preventDefault();
                            if (!newCloText.trim()) return;
                            setSylDraft((p) => ({
                              ...p,
                              learningOutcomes: [...p.learningOutcomes, newCloText.trim()],
                            }));
                            setNewCloText('');
                          }
                        }}
                        placeholder={tx({ vi: 'VD: CLO1: Phân tích được mô hình cung cầu và cân bằng thị trường...', en: 'E.g. CLO1: Analyse supply, demand and market equilibrium...', zh: '例：CLO1：能够分析供需模型与市场均衡……' })}
                        className="flex-1 px-3 py-2 rounded-xl border border-slate-300 text-xs"
                      />
                      <button
                        type="button"
                        onClick={() => {
                          if (!newCloText.trim()) return;
                          setSylDraft((p) => ({
                            ...p,
                            learningOutcomes: [...p.learningOutcomes, newCloText.trim()],
                          }));
                          setNewCloText('');
                        }}
                        className="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold"
                      >
                        + {tx({ vi: 'Thêm CLO', en: 'Add CLO', zh: '添加目标' })}
                      </button>
                    </div>
                    <div className="space-y-1.5">
                      {sylDraft.learningOutcomes.map((clo, idx) => (
                        <div key={idx} className="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2 text-xs">
                          <span className="text-ink-800">{clo}</span>
                          <button
                            type="button"
                            onClick={() =>
                              setSylDraft((p) => ({
                                ...p,
                                learningOutcomes: p.learningOutcomes.filter((_, i) => i !== idx),
                              }))
                            }
                            className="text-rose-500 hover:text-rose-700 shrink-0"
                          >
                            <Trash2 className="w-3.5 h-3.5" />
                          </button>
                        </div>
                      ))}
                    </div>
                  </div>
                </div>
              </form>
            )}

            {/* SUB-TAB 2: MOODLE GRADES & SPEEDGRADER */}
            {workspaceTab === 'GRADES' && (
              <div className="space-y-5">
                {/* Assignment Submissions Grading Queue */}
                <div className="rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-xs">
                  <div className="px-4 py-3 bg-orange-50/70 border-b border-orange-200 flex flex-wrap items-center justify-between gap-2">
                    <div className="flex items-center gap-2">
                      <ClipboardCheck className="w-4 h-4 text-orange-600" />
                      <h3 className="text-sm font-extrabold text-orange-950">
                        {tx({
                          vi: 'Chấm bài tập nộp Link (SpeedGrader)',
                          en: 'Assignment Link Submissions (SpeedGrader)',
                          zh: '作业链接批改队列 (SpeedGrader)',
                        })}
                      </h3>
                    </div>
                    <button
                      type="button"
                      onClick={() => void exportLmsRosterXlsx(detail.lmsClass, detail.enrollments)}
                      className="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5"
                    >
                      <Download className="w-3.5 h-3.5" />
                      {tx({ vi: 'Xuất Sổ điểm (.xlsx)', en: 'Export Gradebook (.xlsx)', zh: '导出成绩册 (.xlsx)' })}
                    </button>
                  </div>

                  {assignmentItems.length === 0 ? (
                    <div className="p-8 text-center text-xs text-ink-500">
                      {tx({
                        vi: 'Lớp này chưa có hoạt động "Bài tập nộp Link" nào. Hãy thêm ở tab Khóa học.',
                        en: 'No Assignment activities in this course yet. Add one under the Course tab.',
                        zh: '本课程暂无作业活动，请在“课程内容”标签页添加。',
                      })}
                    </div>
                  ) : (
                    <div className="divide-y divide-slate-200">
                      {assignmentItems.map((assign) => {
                        const maxPts = assign.config?.maxPoints ?? 10;
                        const rows = (detail.progressList || []).filter(
                          (p) => p.itemId === assign.id && Boolean(p.payload?.submissionUrl),
                        );
                        return (
                          <div key={assign.id} className="p-4 space-y-3">
                            <div className="flex flex-wrap items-center justify-between gap-2">
                              <div>
                                <div className="font-extrabold text-sm text-ink-900">{assign.title}</div>
                                <div className="text-[11px] text-ink-500">
                                  {rows.length} {tx({ vi: 'bài đã nộp', en: 'submitted', zh: '份已提交' })} •{' '}
                                  {tx({ vi: 'Thang điểm:', en: 'Max:', zh: '满分：' })} {maxPts}
                                </div>
                              </div>
                            </div>

                            {rows.length === 0 ? (
                              <div className="text-xs text-ink-400 italic">
                                {tx({ vi: 'Chưa có sinh viên nào nộp bài.', en: 'No submissions yet.', zh: '暂无学生提交。' })}
                              </div>
                            ) : (
                              <div className="space-y-2.5">
                                {rows.map((pr) => {
                                  const stu = detail.enrollments.find((e) => e.studentId === pr.studentId);
                                  const key = `${assign.id}:${pr.studentId}`;
                                  const draft = gradeDrafts[key] || {
                                    score: pr.score !== null ? String(pr.score) : '',
                                    feedback: pr.payload?.teacherFeedback || '',
                                  };
                                  return (
                                    <div
                                      key={pr.id}
                                      className="p-3.5 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 lg:grid-cols-12 gap-3 items-center"
                                    >
                                      <div className="lg:col-span-5 space-y-1 min-w-0">
                                        <div className="text-xs font-extrabold text-ink-900">
                                          {stu?.fullName || pr.studentId}{' '}
                                          {stu?.studentCode ? `(${stu.studentCode})` : ''}
                                        </div>
                                        <a
                                          href={pr.payload.submissionUrl}
                                          target="_blank"
                                          rel="noreferrer"
                                          className="inline-flex items-center gap-1 text-xs font-bold text-indigo-600 hover:underline break-all"
                                        >
                                          <ExternalLink className="w-3.5 h-3.5 shrink-0" />
                                          {pr.payload.submissionUrl}
                                        </a>
                                        {pr.payload.submissionNote && (
                                          <p className="text-[11px] text-ink-600">{pr.payload.submissionNote}</p>
                                        )}
                                      </div>
                                      <div className="lg:col-span-2">
                                        <input
                                          type="number"
                                          step="0.25"
                                          min={0}
                                          max={maxPts}
                                          value={draft.score}
                                          onChange={(e) =>
                                            setGradeDrafts((prev) => ({
                                              ...prev,
                                              [key]: { ...draft, score: e.target.value },
                                            }))
                                          }
                                          placeholder={`0 - ${maxPts}`}
                                          className="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-bold"
                                        />
                                      </div>
                                      <div className="lg:col-span-3">
                                        <input
                                          type="text"
                                          value={draft.feedback}
                                          onChange={(e) =>
                                            setGradeDrafts((prev) => ({
                                              ...prev,
                                              [key]: { ...draft, feedback: e.target.value },
                                            }))
                                          }
                                          placeholder={tx({ vi: 'Nhận xét của giảng viên...', en: 'Instructor feedback...', zh: '教师评语...' })}
                                          className="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs"
                                        />
                                      </div>
                                      <div className="lg:col-span-2 flex justify-end">
                                        <button
                                          type="button"
                                          disabled={gradingKey === key}
                                          onClick={() => handleSaveGrade(assign, pr.studentId)}
                                          className="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold disabled:opacity-60"
                                        >
                                          {gradingKey === key
                                            ? '...'
                                            : tx({ vi: 'Lưu điểm', en: 'Save Grade', zh: '保存成绩' })}
                                        </button>
                                      </div>
                                    </div>
                                  );
                                })}
                              </div>
                            )}
                          </div>
                        );
                      })}
                    </div>
                  )}
                </div>
              </div>
            )}

            {/* SUB-TAB 3: PARTICIPANTS */}
            {workspaceTab === 'STUDENTS' && (
              <div className="space-y-4">
                <div className="grid grid-cols-2 lg:grid-cols-4 gap-3">
                  <div className="p-4 rounded-2xl bg-white border border-slate-200">
                    <div className="text-[11px] font-bold text-ink-500">{tx({ vi: 'Sinh viên đang học', en: 'Active Students', zh: '在学学生' })}</div>
                    <div className="text-2xl font-extrabold text-indigo-700 mt-1">{studentAnalytics.total}</div>
                  </div>
                  <div className="p-4 rounded-2xl bg-white border border-slate-200">
                    <div className="text-[11px] font-bold text-ink-500">{tx({ vi: 'Chờ duyệt', en: 'Pending Approval', zh: '待审核' })}</div>
                    <div className="text-2xl font-extrabold text-amber-600 mt-1">{studentAnalytics.pending}</div>
                  </div>
                  <div className="p-4 rounded-2xl bg-white border border-slate-200">
                    <div className="text-[11px] font-bold text-ink-500">{tx({ vi: 'Tiến độ TB cả lớp', en: 'Avg Completion', zh: '平均完成率' })}</div>
                    <div className="text-2xl font-extrabold text-emerald-700 mt-1">{studentAnalytics.avgProgress}%</div>
                  </div>
                  <div className="p-4 rounded-2xl bg-white border border-slate-200">
                    <div className="text-[11px] font-bold text-ink-500">{tx({ vi: 'Điểm Quiz ôn tập TB', en: 'Avg Practice Score', zh: '平均练习分' })}</div>
                    <div className="text-2xl font-extrabold text-violet-700 mt-1">
                      {studentAnalytics.avgQuiz !== null ? `${studentAnalytics.avgQuiz}%` : '—'}
                    </div>
                  </div>
                </div>

                {atRiskCount > 0 && (
                  <div className="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 flex flex-wrap items-center justify-between gap-2 text-xs text-rose-900">
                    <div className="flex items-center gap-2 font-bold">
                      <AlertTriangle className="w-4 h-4 text-rose-600 shrink-0" />
                      <span>
                        {tx({
                          vi: `Cảnh báo sớm: Có ${atRiskCount} sinh viên chậm tiến độ (< 30%) hoặc điểm Quiz thấp (< 50%).`,
                          en: `Early Warning: ${atRiskCount} student(s) are at risk (< 30% completion or < 50% quiz avg).`,
                          zh: `学习预警：有 ${atRiskCount} 名学生进度落后（< 30%）或测验均分偏低（< 50%）。`,
                        })}
                      </span>
                    </div>
                    <button
                      type="button"
                      onClick={() => setRiskFilter(riskFilter === 'AT_RISK' ? 'ALL' : 'AT_RISK')}
                      className="px-3 py-1 rounded-lg bg-rose-600 text-white font-bold"
                    >
                      {riskFilter === 'AT_RISK'
                        ? tx({ vi: 'Hiện tất cả', en: 'Show All', zh: '显示全部' })
                        : tx({ vi: 'Lọc nhóm cần hỗ trợ', en: 'Filter At-Risk', zh: '筛选预警名单' })}
                    </button>
                  </div>
                )}

                <div className="rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-xs">
                  <div className="p-3.5 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                    <div className="flex flex-wrap items-center gap-2 flex-1">
                      <div className="relative min-w-[200px] max-w-xs flex-1">
                        <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input
                          type="text"
                          value={studentSearch}
                          onChange={(e) => setStudentSearch(e.target.value)}
                          placeholder={tx({ vi: 'Tìm theo tên, MSSV, email...', en: 'Search name, ID, email...', zh: '搜索姓名、学号、邮箱...' })}
                          className="w-full pl-8 pr-3 py-1.5 rounded-xl border border-slate-300 text-xs"
                        />
                      </div>
                      <div className="flex p-0.5 rounded-xl bg-slate-100 text-[11px] font-bold">
                        {(
                          [
                            ['ALL', tx({ vi: 'Tất cả', en: 'All', zh: '全部' })],
                            ['AT_RISK', tx({ vi: 'Cần hỗ trợ', en: 'At Risk', zh: '需关注' })],
                            ['ON_TRACK', tx({ vi: 'Tiến độ tốt', en: 'On Track', zh: '进度良好' })],
                          ] as const
                        ).map(([val, lbl]) => (
                          <button
                            key={val}
                            type="button"
                            onClick={() => setRiskFilter(val)}
                            className={`px-2.5 py-1 rounded-lg transition ${
                              riskFilter === val ? 'bg-white text-indigo-700 shadow-xs' : 'text-ink-600'
                            }`}
                          >
                            {lbl}
                          </button>
                        ))}
                      </div>
                    </div>
                    <button
                      type="button"
                      onClick={() => void exportLmsRosterXlsx(detail.lmsClass, detail.enrollments)}
                      className="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-1.5"
                    >
                      <Download className="w-3.5 h-3.5" />
                      {tx({ vi: 'Xuất Excel tiến độ (.xlsx)', en: 'Export Progress (.xlsx)', zh: '导出进度 Excel' })}
                    </button>
                  </div>
                  <div className="overflow-x-auto">
                    <table className="w-full text-xs text-left">
                      <thead className="bg-slate-50 text-ink-600 border-b border-slate-200">
                        <tr>
                          <th className="px-4 py-2.5 font-bold">{tx({ vi: 'Sinh viên', en: 'Student', zh: '学生' })}</th>
                          <th className="px-4 py-2.5 font-bold">{tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' })}</th>
                          <th className="px-4 py-2.5 font-bold">{tx({ vi: 'Trạng thái', en: 'Status', zh: '状态' })}</th>
                          <th className="px-4 py-2.5 font-bold">{tx({ vi: 'Tiến độ', en: 'Progress', zh: '学习进度' })}</th>
                          <th className="px-4 py-2.5 font-bold">{tx({ vi: 'Quiz TB', en: 'Avg Quiz', zh: '平均测验' })}</th>
                          <th className="px-4 py-2.5 font-bold text-right">{tx({ vi: 'Thao tác', en: 'Actions', zh: '操作' })}</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-slate-100">
                        {filteredEnrollments.length === 0 ? (
                          <tr>
                            <td colSpan={6} className="px-4 py-8 text-center text-ink-400">
                              {tx({ vi: 'Chưa có sinh viên tham gia lớp này.', en: 'No students enrolled yet.', zh: '暂无学生加入该班级。' })}
                            </td>
                          </tr>
                        ) : (
                          filteredEnrollments.map((enr) => (
                            <tr key={enr.id} className="hover:bg-slate-50">
                              <td className="px-4 py-2.5">
                                <div className="font-bold text-ink-900">{enr.fullName}</div>
                                <div className="text-[11px] text-ink-500">{enr.email}</div>
                              </td>
                              <td className="px-4 py-2.5 font-mono font-semibold text-ink-700">
                                {enr.studentCode || '—'}
                              </td>
                              <td className="px-4 py-2.5">
                                <div className="flex flex-wrap items-center gap-1">
                                  <span
                                    className={`px-2 py-0.5 rounded-full text-[10px] font-bold ${
                                      enr.status === 'ACTIVE'
                                        ? 'bg-emerald-100 text-emerald-800'
                                        : 'bg-amber-100 text-amber-800'
                                    }`}
                                  >
                                    {enr.status === 'ACTIVE'
                                      ? tx({ vi: 'Đang học', en: 'Active', zh: '学习中' })
                                      : tx({ vi: 'Chờ duyệt', en: 'Pending', zh: '待审核' })}
                                  </span>
                                  {enr.status === 'ACTIVE' && classifyStudentRisk(enr) === 'AT_RISK' && (
                                    <span className="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold">
                                      {tx({ vi: 'Nguy cơ', en: 'At Risk', zh: '预警' })}
                                    </span>
                                  )}
                                  {enr.status === 'ACTIVE' && classifyStudentRisk(enr) === 'NEEDS_ATTENTION' && (
                                    <span className="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">
                                      {tx({ vi: 'Cần nhắc', en: 'Attention', zh: '关注' })}
                                    </span>
                                  )}
                                </div>
                              </td>
                              <td className="px-4 py-2.5 min-w-[140px]">
                                <div className="flex items-center gap-2">
                                  <div className="flex-1 h-2 bg-slate-200 rounded-full overflow-hidden">
                                    <div
                                      className="h-full bg-indigo-600 rounded-full"
                                      style={{ width: `${enr.completionPercent}%` }}
                                    />
                                  </div>
                                  <span className="font-bold text-ink-700 w-9 text-right">
                                    {enr.completionPercent}%
                                  </span>
                                </div>
                                <div className="text-[10px] text-ink-400 mt-0.5">
                                  {enr.completedItems}/{enr.totalItems} {tx({ vi: 'bài', en: 'items', zh: '项' })}
                                </div>
                              </td>
                              <td className="px-4 py-2.5 font-bold text-violet-700">
                                {enr.avgQuizPercent !== null ? `${enr.avgQuizPercent}%` : '—'}
                              </td>
                              <td className="px-4 py-2.5 text-right whitespace-nowrap">
                                {enr.status === 'PENDING' && (
                                  <button
                                    type="button"
                                    onClick={() => handleEnrollmentAction(enr.id, 'ACTIVE')}
                                    className="px-2 py-1 mr-1 rounded-lg bg-emerald-600 text-white text-[10px] font-bold"
                                  >
                                    {tx({ vi: 'Duyệt', en: 'Approve', zh: '通过' })}
                                  </button>
                                )}
                                <button
                                  type="button"
                                  onClick={() => handleEnrollmentAction(enr.id, 'REMOVED')}
                                  className="px-2 py-1 rounded-lg text-rose-600 hover:bg-rose-50 text-[10px] font-bold"
                                >
                                  {tx({ vi: 'Gỡ', en: 'Remove', zh: '移除' })}
                                </button>
                              </td>
                            </tr>
                          ))
                        )}
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            )}

            {/* SUB-TAB 4: ANNOUNCEMENTS */}
            {workspaceTab === 'ANNOUNCEMENTS' && (
              <div className="space-y-4">
                <form
                  onSubmit={handleCreateAnnouncement}
                  className="p-4 rounded-2xl bg-white border border-slate-200 space-y-3 shadow-xs"
                >
                  <div className="text-sm font-extrabold text-ink-900">
                    {tx({ vi: 'Đăng thông báo mới cho sinh viên', en: 'Post New Announcement', zh: '发布新班级公告' })}
                  </div>
                  <input
                    type="text"
                    value={annTitle}
                    onChange={(e) => setAnnTitle(e.target.value)}
                    placeholder={tx({ vi: 'Tiêu đề thông báo...', en: 'Announcement title...', zh: '公告标题...' })}
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"
                  />
                  <textarea
                    rows={3}
                    value={annContent}
                    onChange={(e) => setAnnContent(e.target.value)}
                    placeholder={tx({
                      vi: 'Nội dung dặn dò, lịch ôn tập hoặc nhắc hạn nộp bài...',
                      en: 'Reminder details, review schedule, or deadline notes...',
                      zh: '复习安排、通知详情或截止日期提醒...',
                    })}
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"
                  />
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <label className="flex items-center gap-1.5 text-xs font-semibold text-ink-700 cursor-pointer">
                      <input
                        type="checkbox"
                        checked={annPinned}
                        onChange={(e) => setAnnPinned(e.target.checked)}
                        className="rounded text-indigo-600"
                      />
                      <Pin className="w-3.5 h-3.5 text-amber-600" />
                      {tx({ vi: 'Ghim lên đầu bảng', en: 'Pin to top', zh: '置顶公告' })}
                    </label>
                    <button
                      type="submit"
                      className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold flex items-center gap-1.5"
                    >
                      <Send className="w-3.5 h-3.5" />
                      {tx({ vi: 'Đăng thông báo', en: 'Post', zh: '发布' })}
                    </button>
                  </div>
                </form>

                {detail.announcements.length === 0 ? (
                  <div className="p-8 rounded-2xl bg-white border border-dashed border-slate-300 text-center text-xs text-ink-500">
                    {tx({ vi: 'Chưa có thông báo nào.', en: 'No announcements yet.', zh: '暂无公告。' })}
                  </div>
                ) : (
                  detail.announcements.map((ann) => (
                    <div
                      key={ann.id}
                      className="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-1.5"
                    >
                      <div className="flex items-start justify-between gap-2">
                        <div className="flex items-center gap-2">
                          {ann.isPinned && <Pin className="w-3.5 h-3.5 text-amber-600 shrink-0" />}
                          <h4 className="font-extrabold text-sm text-ink-900">{ann.title}</h4>
                        </div>
                        <button
                          type="button"
                          onClick={async () => {
                            await instructorDeleteAnnouncement(detail.lmsClass.id, ann.id);
                            await loadClassDetail(detail.lmsClass.id);
                          }}
                          className="text-rose-500 hover:text-rose-700 p-1"
                        >
                          <Trash2 className="w-3.5 h-3.5" />
                        </button>
                      </div>
                      <p className="text-xs text-ink-700 whitespace-pre-line leading-relaxed">{ann.content}</p>
                      <div className="text-[11px] text-ink-400">
                        {ann.authorName} • {ann.createdAt.slice(0, 16).replace('T', ' ')}
                      </div>
                    </div>
                  ))
                )}
              </div>
            )}

            {/* SUB-TAB 5: Q&A */}
            {workspaceTab === 'QA' && (
              <div className="space-y-3">
                {rootQaPosts.length === 0 ? (
                  <div className="p-8 rounded-2xl bg-white border border-dashed border-slate-300 text-center text-xs text-ink-500">
                    {tx({ vi: 'Chưa có câu hỏi thảo luận nào từ sinh viên.', en: 'No student questions yet.', zh: '暂无学生提问。' })}
                  </div>
                ) : (
                  rootQaPosts.map((q) => {
                    const replies = repliesByParent[q.id] || [];
                    const linkedItem = detail.items.find((it) => it.id === q.itemId);
                    return (
                      <div key={q.id} className="p-4 rounded-2xl bg-white border border-slate-200 space-y-3 shadow-xs">
                        <div className="flex flex-wrap items-start justify-between gap-2">
                          <div>
                            <div className="flex flex-wrap items-center gap-2 text-xs">
                              <span className="font-extrabold text-ink-900">{q.authorName}</span>
                              {q.studentCode && (
                                <span className="px-1.5 py-0.5 rounded bg-slate-100 font-mono text-[10px] font-semibold text-ink-600">
                                  {q.studentCode}
                                </span>
                              )}
                              {linkedItem && (
                                <span className="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-[10px] font-semibold">
                                  {linkedItem.title}
                                </span>
                              )}
                            </div>
                            <p className="text-sm text-ink-800 mt-1.5 whitespace-pre-line">{q.content}</p>
                          </div>
                          <div className="flex items-center gap-1.5">
                            <button
                              type="button"
                              onClick={async () => {
                                await instructorToggleResolveQa(detail.lmsClass.id, q.id, !q.isResolved);
                                await loadClassDetail(detail.lmsClass.id);
                              }}
                              className={`px-2.5 py-1 rounded-lg text-[10px] font-bold flex items-center gap-1 ${
                                q.isResolved
                                  ? 'bg-emerald-100 text-emerald-800'
                                  : 'bg-amber-100 text-amber-800'
                              }`}
                            >
                              <CheckCircle2 className="w-3 h-3" />
                              {q.isResolved
                                ? tx({ vi: 'Đã giải đáp', en: 'Resolved', zh: '已解答' })
                                : tx({ vi: 'Chờ trả lời', en: 'Open', zh: '待回复' })}
                            </button>
                            <button
                              type="button"
                              onClick={async () => {
                                await instructorDeleteQa(detail.lmsClass.id, q.id);
                                await loadClassDetail(detail.lmsClass.id);
                              }}
                              className="p-1 rounded-lg text-rose-500 hover:bg-rose-50"
                            >
                              <Trash2 className="w-3.5 h-3.5" />
                            </button>
                          </div>
                        </div>

                        {replies.length > 0 && (
                          <div className="pl-4 border-l-2 border-indigo-200 space-y-2">
                            {replies.map((r) => (
                              <div key={r.id} className="text-xs bg-slate-50 rounded-xl p-2.5">
                                <span
                                  className={`font-bold mr-1.5 ${
                                    r.authorRole === 'INSTRUCTOR' ? 'text-indigo-700' : 'text-ink-800'
                                  }`}
                                >
                                  {r.authorName}
                                  {r.authorRole === 'INSTRUCTOR' ? ' (GV)' : ''}:
                                </span>
                                <span className="text-ink-700 whitespace-pre-line">{r.content}</span>
                              </div>
                            ))}
                          </div>
                        )}

                        <div className="flex gap-2 pt-1">
                          <input
                            type="text"
                            value={replyDrafts[q.id] || ''}
                            onChange={(e) =>
                              setReplyDrafts((prev) => ({ ...prev, [q.id]: e.target.value }))
                            }
                            onKeyDown={(e) => {
                              if (e.key === 'Enter') {
                                e.preventDefault();
                                void handleReplyQa(q.id, q.itemId);
                              }
                            }}
                            placeholder={tx({ vi: 'Trả lời với vai trò Giảng viên...', en: 'Reply as Instructor...', zh: '以教师身份回复...' })}
                            className="flex-1 px-3 py-1.5 rounded-xl border border-slate-300 text-xs"
                          />
                          <button
                            type="button"
                            onClick={() => handleReplyQa(q.id, q.itemId)}
                            className="px-3.5 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold flex items-center gap-1"
                          >
                            <Send className="w-3 h-3" />
                            {tx({ vi: 'Gửi', en: 'Send', zh: '发送' })}
                          </button>
                        </div>
                      </div>
                    );
                  })
                )}
              </div>
            )}
          </>
        )}

        {/* Moodle Activity Chooser Modal */}
        {chooserModuleId && (
          <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div className="w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
              <div className="px-5 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <div>
                  <h3 className="text-base font-extrabold text-ink-900">
                    {tx({ vi: 'Thêm hoạt động hoặc tài nguyên', en: 'Add an activity or resource', zh: '添加活动或资源' })}
                  </h3>
                  <p className="text-xs text-ink-500">
                    {tx({
                      vi: 'Chọn loại học liệu chuẩn Moodle 4.5 để đưa vào chủ đề này',
                      en: 'Choose a Moodle-style learning activity or resource for this topic',
                      zh: '选择要添加到本章节的 Moodle 风格学习活动或资源',
                    })}
                  </p>
                </div>
                <button
                  type="button"
                  onClick={() => setChooserModuleId(null)}
                  className="p-1.5 rounded-lg hover:bg-slate-200/60"
                >
                  <X className="w-4 h-4" />
                </button>
              </div>
              <div className="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                {(Object.keys(ACTIVITY_META) as LmsItemType[]).map((type) => {
                  const meta = ACTIVITY_META[type];
                  const Icon = meta.Icon;
                  return (
                    <button
                      key={type}
                      type="button"
                      onClick={() => {
                        const modId = chooserModuleId;
                        setChooserModuleId(null);
                        setItemModal({ moduleId: modId, initialItem: null, initialItemType: type });
                      }}
                      className="p-4 rounded-2xl border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/40 text-left transition flex flex-col items-start gap-2.5 group"
                    >
                      <div className={`w-11 h-11 rounded-2xl ${meta.iconBg} flex items-center justify-center shadow-sm group-hover:scale-105 transition`}>
                        <Icon className="w-5 h-5" />
                      </div>
                      <div>
                        <div className="text-sm font-extrabold text-ink-900">{tx(meta.label)}</div>
                        <p className="text-[11px] text-ink-500 mt-0.5 leading-snug">{tx(meta.desc)}</p>
                      </div>
                    </button>
                  );
                })}
              </div>
            </div>
          </div>
        )}

        {/* Item Editor Modal */}
        {itemModal && (
          <LmsItemEditorModal
            classId={detail.lmsClass.id}
            moduleId={itemModal.moduleId}
            initialItem={itemModal.initialItem}
            initialItemType={itemModal.initialItemType}
            existingClassItems={detail.items}
            courses={courses}
            questions={questions}
            exams={exams}
            defaultCourseId={detail.lmsClass.courseId || selectedCourseId}
            onClose={() => setItemModal(null)}
            onSave={handleSaveItem}
          />
        )}

        {/* Projector QR Modal */}
        {qrModalClass && (
          <div className="fixed inset-0 z-50 bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-4">
            <div className="w-full max-w-md bg-white rounded-3xl p-6 text-center space-y-4 shadow-2xl">
              <div className="flex items-center justify-between">
                <span className="text-xs font-bold uppercase tracking-wider text-indigo-700">
                  {tx({ vi: 'Quét mã vào Lớp LMS', en: 'Scan to Join LMS Class', zh: '扫码加入 LMS 班级' })}
                </span>
                <button
                  type="button"
                  onClick={() => setQrModalClass(null)}
                  className="p-1.5 rounded-lg hover:bg-slate-100"
                >
                  <X className="w-4 h-4" />
                </button>
              </div>
              <h3 className="text-lg font-extrabold text-ink-900">{qrModalClass.title}</h3>
              {qrDataUrl && (
                <img
                  src={qrDataUrl}
                  alt="LMS Join QR"
                  className="w-60 h-60 mx-auto rounded-2xl border border-slate-200 p-2 bg-white"
                />
              )}
              <div className="p-3 rounded-2xl bg-indigo-50 border border-indigo-200">
                <div className="text-[11px] font-bold text-indigo-600">
                  {tx({ vi: 'Mã lớp tham gia tại /lms', en: 'Join code at /lms', zh: '/lms 加入码' })}
                </div>
                <div className="text-4xl font-mono font-black tracking-[0.2em] text-indigo-900 mt-1">
                  {qrModalClass.joinCode}
                </div>
              </div>
            </div>
          </div>
        )}
      </div>
    );
  }

  // =========================================================================
  // CLASS HUB VIEW
  // =========================================================================
  return (
    <div className="space-y-5">
      {toast && (
        <div className="fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold shadow-xl">
          {toast}
        </div>
      )}

      {/* Header bar */}
      <div className="rounded-2xl bg-gradient-to-r from-indigo-700 via-blue-700 to-cyan-600 text-white p-5 sm:p-6 shadow-md">
        <div className="flex flex-wrap items-center justify-between gap-4">
          <div className="space-y-1.5 max-w-2xl">
            <div className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/15 text-[11px] font-bold">
              <GraduationCap className="w-3.5 h-3.5" />
              {tx({
                vi: 'VNEconomics LMS — Chuẩn Moodle 4.5 (Chủ đề, Hạn nộp, Bài tập, Huy hiệu)',
                en: 'VNEconomics LMS — Moodle 4.5 Standard (Topics, Deadlines, Assignments, Badges)',
                zh: 'VNEconomics LMS — Moodle 4.5 标准（主题、截止日期、作业、徽章）',
              })}
            </div>
            <h2 className="text-xl sm:text-2xl font-extrabold tracking-tight">
              {tx({
                vi: 'Quản lý Khóa học & Lớp Ôn tập (LMS)',
                en: 'LMS Courses & Review Classes',
                zh: 'LMS 课程与复习班管理',
              })}
            </h2>
            <p className="text-xs sm:text-sm text-white/90 leading-relaxed">
              {tx({
                vi: 'Tổ chức học liệu theo Chủ đề chuẩn Moodle 4.5: gắn link tài liệu (Drive/OneDrive/PDF), nhúng Video YouTube trong bài học, giao Bài tập nộp link + SpeedGrader, rút Quiz & Flashcards từ Tab 2.',
                en: 'Organize Moodle-style topics: attach document links (Drive/OneDrive/PDF), embed YouTube videos in lessons, assign link-based homework with SpeedGrader, and import Quizzes & Flashcards from Tab 2.',
                zh: '按 Moodle 4.5 主题组织学习内容：附加资料链接、在课程中嵌入 YouTube 视频、布置链接作业并在线批改、从题库导入测验与闪卡。',
              })}
            </p>
          </div>
          <div className="flex flex-wrap items-center gap-2.5">
            <button
              type="button"
              data-tour="lms-btn-create-class"
              onClick={openCreateClassModal}
              className="px-4 py-2.5 rounded-xl bg-white text-indigo-800 hover:bg-indigo-50 text-xs font-extrabold flex items-center gap-1.5 shadow-sm"
            >
              <Plus className="w-4 h-4" />
              {tx({ vi: 'Tạo Lớp LMS / Ôn tập mới', en: 'Create New LMS Class', zh: '新建 LMS 复习班' })}
            </button>
            <Link
              to="/lms"
              target="_blank"
              rel="noreferrer"
              data-tour="lms-btn-open-student"
              className="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/25 text-xs font-bold flex items-center gap-1.5"
            >
              <ExternalLink className="w-4 h-4" />
              {tx({ vi: 'Mở cổng Sinh viên (/lms)', en: 'Open Student Portal (/lms)', zh: '打开学生端 (/lms)' })}
            </Link>
          </div>
        </div>
      </div>

      {isOfflineDemo && (
        <div className="px-4 py-2.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 font-semibold">
          {tx({
            vi: 'Đang hiển thị dữ liệu mẫu cục bộ (Offline Demo) do chưa kết nối máy chủ API PHP.',
            en: 'Showing local offline demo data because the PHP API server is unreachable.',
            zh: '当前未连接到 PHP API 服务器，正在显示本地演示数据。',
          })}
        </div>
      )}

      {/* Search */}
      <div className="flex items-center justify-between gap-3">
        <div className="relative flex-1 max-w-md">
          <Search className="w-4 h-4 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
          <input
            type="text"
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            placeholder={tx({
              vi: 'Tìm lớp theo tên, mã lớp 6 ký tự hoặc học kỳ...',
              en: 'Search by class title, 6-char code, or semester...',
              zh: '按班级名称、6 位加入码或学期搜索...',
            })}
            className="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500"
          />
        </div>
        <span className="text-xs font-bold text-ink-500">
          {filteredClasses.length} {tx({ vi: 'lớp học', en: 'classes', zh: '个班级' })}
        </span>
      </div>

      {loadingList ? (
        <div className="p-10 rounded-2xl bg-white border border-slate-200 text-center text-xs text-ink-500 flex items-center justify-center gap-2">
          <Loader2 className="w-4 h-4 animate-spin" />
          {tx({ vi: 'Đang tải danh sách lớp LMS...', en: 'Loading LMS classes...', zh: '正在加载 LMS 班级列表...' })}
        </div>
      ) : filteredClasses.length === 0 ? (
        <div className="p-12 rounded-2xl bg-white border border-dashed border-slate-300 text-center space-y-3">
          <GraduationCap className="w-10 h-10 text-indigo-300 mx-auto" />
          <p className="text-sm font-bold text-ink-700">
            {tx({
              vi: 'Chưa có lớp ôn tập LMS nào',
              en: 'No LMS review classes yet',
              zh: '暂无 LMS 复习班',
            })}
          </p>
          <button
            type="button"
            onClick={openCreateClassModal}
            className="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-bold inline-flex items-center gap-1.5"
          >
            <Plus className="w-4 h-4" />
            {tx({ vi: 'Tạo lớp đầu tiên', en: 'Create Your First Class', zh: '创建第一个班级' })}
          </button>
        </div>
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
          {filteredClasses.map((cls) => {
            const theme = LMS_COVER_THEMES[cls.coverTheme] || LMS_COVER_THEMES['ocean-indigo'];
            return (
              <div
                key={cls.id}
                className="rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col"
              >
                <div className={`p-4 bg-gradient-to-r ${theme.gradient} text-white space-y-2`}>
                  <div className="flex items-start justify-between gap-2">
                    <span className="px-2 py-0.5 rounded-md bg-white/20 text-[10px] font-bold">
                      {cls.semester || 'LMS'}
                    </span>
                    <span className="px-2 py-0.5 rounded-md bg-black/20 font-mono text-xs font-extrabold tracking-wider">
                      {cls.joinCode}
                    </span>
                  </div>
                  <h3 className="font-extrabold text-base leading-snug line-clamp-2">{cls.title}</h3>
                </div>
                <div className="p-4 flex-1 flex flex-col justify-between gap-3">
                  <p className="text-xs text-ink-600 line-clamp-2">
                    {cls.description || tx({ vi: 'Chưa có mô tả lớp học.', en: 'No description yet.', zh: '暂无班级简介。' })}
                  </p>
                  <div className="grid grid-cols-3 gap-2 text-center">
                    <div className="p-2 rounded-xl bg-slate-50">
                      <div className="text-sm font-extrabold text-ink-900">{cls.modulesCount}</div>
                      <div className="text-[10px] text-ink-500 font-semibold">{tx({ vi: 'Chủ đề', en: 'Topics', zh: '主题' })}</div>
                    </div>
                    <div className="p-2 rounded-xl bg-slate-50">
                      <div className="text-sm font-extrabold text-ink-900">{cls.itemsCount}</div>
                      <div className="text-[10px] text-ink-500 font-semibold">{tx({ vi: 'Hoạt động', en: 'Items', zh: '活动' })}</div>
                    </div>
                    <div className="p-2 rounded-xl bg-slate-50">
                      <div className="text-sm font-extrabold text-indigo-700">{cls.studentsCount}</div>
                      <div className="text-[10px] text-ink-500 font-semibold">{tx({ vi: 'Sinh viên', en: 'Students', zh: '学生' })}</div>
                    </div>
                  </div>
                  <div className="flex items-center gap-1.5 pt-2 border-t border-slate-100">
                    <button
                      type="button"
                      onClick={() => handleOpenClass(cls.id)}
                      className="flex-1 px-3 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold"
                    >
                      {tx({ vi: 'Vào quản trị lớp', en: 'Open Course', zh: '进入管理' })}
                    </button>
                    <button
                      type="button"
                      onClick={() => setQrModalClass({ title: cls.title, joinCode: cls.joinCode })}
                      className="p-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-ink-700"
                      title={tx({ vi: 'Chiếu QR & Mã lớp', en: 'Project QR', zh: '投影二维码' })}
                    >
                      <QrCode className="w-4 h-4" />
                    </button>
                    <button
                      type="button"
                      onClick={() => openEditClassModal(cls)}
                      className="p-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-ink-700"
                      title={tx({ vi: 'Chỉnh sửa', en: 'Edit', zh: '编辑' })}
                    >
                      <Edit3 className="w-4 h-4" />
                    </button>
                    <button
                      type="button"
                      onClick={() => handleDeleteClass(cls)}
                      className="p-2 rounded-xl border border-slate-200 hover:bg-rose-50 text-rose-600"
                      title={tx({ vi: 'Xóa', en: 'Delete', zh: '删除' })}
                    >
                      <Trash2 className="w-4 h-4" />
                    </button>
                  </div>
                </div>
              </div>
            );
          })}
        </div>
      )}

      {/* Create / Edit Class Modal */}
      {classModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <form
            onSubmit={handleSaveClass}
            className="w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden"
          >
            <div className="px-5 py-3.5 border-b border-slate-200 bg-indigo-50/70 flex items-center justify-between">
              <h3 className="text-base font-extrabold text-ink-900">
                {editingClass
                  ? tx({ vi: 'Cập nhật Lớp LMS', en: 'Update LMS Class', zh: '更新 LMS 班级' })
                  : tx({ vi: 'Tạo Lớp LMS / Ôn tập mới', en: 'Create New LMS Class', zh: '新建 LMS 复习班' })}
              </h3>
              <div className="flex items-center gap-2">
                <ModalTourButton tourId={MODAL_TOUR_IDS.LMS_CLASS_MODAL} steps={LMS_CLASS_MODAL_STEPS} />
                <button
                  type="button"
                  onClick={() => setClassModalOpen(false)}
                  className="p-1.5 rounded-lg hover:bg-white/70"
                >
                  <X className="w-4 h-4" />
                </button>
              </div>
            </div>
            <div className="p-5 space-y-3.5">
              <div data-tour="lms-class-title" className="space-y-3">
                <div className="space-y-1">
                  <label className="text-xs font-bold text-ink-700">
                    {tx({ vi: 'Tên lớp ôn tập *', en: 'Class Title *', zh: '班级名称 *' })}
                  </label>
                  <input
                    type="text"
                    required
                    value={clsTitle}
                    onChange={(e) => setClsTitle(e.target.value)}
                    placeholder={tx({
                      vi: 'VD: Ôn tập Kinh tế Vi mô — Lớp Sáng Thứ 2',
                      en: 'e.g., Microeconomics Review — Monday Class',
                      zh: '例如：微观经济学复习班 — 周一上午',
                    })}
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"
                  />
                </div>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div className="space-y-1">
                    <label className="text-xs font-bold text-ink-700">
                      {tx({ vi: 'Gắn học phần (Tab 1)', en: 'Linked Course', zh: '关联课程' })}
                    </label>
                    <select
                      value={clsCourseId}
                      onChange={(e) => setClsCourseId(e.target.value)}
                      className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white"
                    >
                      <option value="">{tx({ vi: '-- Không chọn --', en: '-- None --', zh: '-- 不关联 --' })}</option>
                      {courses.map((c) => (
                        <option key={c.id} value={c.id}>
                          {c.code} — {c.name}
                        </option>
                      ))}
                    </select>
                  </div>
                  <div className="space-y-1">
                    <label className="text-xs font-bold text-ink-700">
                      {tx({ vi: 'Học kỳ', en: 'Semester', zh: '学期' })}
                    </label>
                    <input
                      type="text"
                      value={clsSemester}
                      onChange={(e) => setClsSemester(e.target.value)}
                      className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"
                    />
                  </div>
                </div>
                <div className="space-y-1">
                  <label className="text-xs font-bold text-ink-700">
                    {tx({ vi: 'Mô tả / Hướng dẫn chung', en: 'Description', zh: '班级简介' })}
                  </label>
                  <textarea
                    rows={2}
                    value={clsDesc}
                    onChange={(e) => setClsDesc(e.target.value)}
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"
                  />
                </div>
              </div>

              <div data-tour="lms-class-access" className="space-y-3">
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div className="space-y-1">
                    <label className="text-xs font-bold text-ink-700">
                      {tx({ vi: 'Chế độ vào lớp', en: 'Enrollment Mode', zh: '加入方式' })}
                    </label>
                    <select
                      value={clsMode}
                      onChange={(e) => setClsMode(e.target.value as LmsEnrollmentMode)}
                      className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white"
                    >
                      <option value="OPEN_CATALOG">{tx({ vi: 'Khóa học Mở miễn phí (Hiện trên /lms)', en: 'Open Free Catalog (Public on /lms)', zh: '公开免费课程（展示在 /lms 目录）' })}</option>
                      <option value="OPEN_CODE">{tx({ vi: 'Vào ngay bằng Mã lớp', en: 'Open via Join Code', zh: '凭加入码直接进入' })}</option>
                      <option value="APPROVAL">{tx({ vi: 'Chờ giảng viên duyệt', en: 'Instructor Approval', zh: '需教师审核' })}</option>
                      <option value="LOCKED">{tx({ vi: 'Khóa nhận sinh viên', en: 'Locked', zh: '已锁定加入' })}</option>
                    </select>
                  </div>
                  <div className="space-y-1">
                    <label className="text-xs font-bold text-ink-700">
                      {tx({ vi: 'Trạng thái', en: 'Status', zh: '状态' })}
                    </label>
                    <select
                      value={clsStatus}
                      onChange={(e) => setClsStatus(e.target.value as LmsClassStatus)}
                      className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white"
                    >
                      <option value="PUBLISHED">{tx({ vi: 'Đang mở', en: 'Published', zh: '已发布' })}</option>
                      <option value="DRAFT">{tx({ vi: 'Bản nháp', en: 'Draft', zh: '草稿' })}</option>
                      <option value="ARCHIVED">{tx({ vi: 'Lưu trữ', en: 'Archived', zh: '已归档' })}</option>
                    </select>
                  </div>
                </div>

                <div className="space-y-1.5">
                  <label className="text-xs font-bold text-ink-700">
                    {tx({ vi: 'Màu bìa lớp học', en: 'Cover Theme', zh: '封面主题' })}
                  </label>
                  <div className="grid grid-cols-3 gap-2">
                    {(Object.keys(LMS_COVER_THEMES) as LmsCoverTheme[]).map((key) => (
                      <button
                        key={key}
                        type="button"
                        onClick={() => setClsTheme(key)}
                        className={`p-1.5 rounded-xl border-2 text-[10px] font-bold text-white bg-gradient-to-r ${LMS_COVER_THEMES[key].gradient} ${
                          clsTheme === key ? 'border-slate-900 ring-2 ring-indigo-400' : 'border-transparent opacity-80'
                        }`}
                      >
                        {tx(LMS_COVER_THEMES[key].label)}
                      </button>
                    ))}
                  </div>
                </div>
              </div>
            </div>
            <div className="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
              <button
                type="button"
                onClick={() => setClassModalOpen(false)}
                className="px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold text-ink-700"
              >
                {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
              </button>
              <button
                type="submit"
                disabled={clsSaving}
                data-tour="lms-class-submit"
                className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold flex items-center gap-1.5 disabled:opacity-60"
              >
                {clsSaving && <Loader2 className="w-3.5 h-3.5 animate-spin" />}
                {tx({ vi: 'Lưu lớp LMS', en: 'Save Class', zh: '保存班级' })}
              </button>
            </div>
          </form>
        </div>
      )}

      {/* Projector QR Modal */}
      {qrModalClass && (
        <div className="fixed inset-0 z-50 bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="w-full max-w-md bg-white rounded-3xl p-6 text-center space-y-4 shadow-2xl">
            <div className="flex items-center justify-between">
              <span className="text-xs font-bold uppercase tracking-wider text-indigo-700">
                {tx({ vi: 'Quét mã vào Lớp LMS', en: 'Scan to Join LMS Class', zh: '扫码加入 LMS 班级' })}
              </span>
              <button
                type="button"
                onClick={() => setQrModalClass(null)}
                className="p-1.5 rounded-lg hover:bg-slate-100"
              >
                <X className="w-4 h-4" />
              </button>
            </div>
            <h3 className="text-lg font-extrabold text-ink-900">{qrModalClass.title}</h3>
            {qrDataUrl && (
              <img
                src={qrDataUrl}
                alt="LMS Join QR"
                className="w-60 h-60 mx-auto rounded-2xl border border-slate-200 p-2 bg-white"
              />
            )}
            <div className="p-3 rounded-2xl bg-indigo-50 border border-indigo-200">
              <div className="text-[11px] font-bold text-indigo-600">
                {tx({ vi: 'Mã lớp tham gia tại /lms', en: 'Join code at /lms', zh: '/lms 加入码' })}
              </div>
              <div className="text-4xl font-mono font-black tracking-[0.2em] text-indigo-900 mt-1">
                {qrModalClass.joinCode}
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

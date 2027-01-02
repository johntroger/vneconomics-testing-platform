import React, { Suspense, lazy, useEffect, useMemo, useRef, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import {
  Activity,
  AlertTriangle,
  Award,
  BarChart3,
  BookOpen,
  CheckCircle2,
  ChevronDown,
  Copy,
  Download,
  Eye,
  FileJson,
  FileSpreadsheet,
  Gamepad2,
  GraduationCap,
  Layers,
  LogOut,
  Mail,
  MessageSquare,
  Plus,
  Presentation,
  Printer,
  QrCode,
  RefreshCw,
  Save,
  Search,
  ShieldCheck,
  SlidersHorizontal,
  Smartphone,
  Sparkles,
  Trash2,
  Upload,
  X,
} from 'lucide-react';
const AdminAuthGate = lazy(() =>
  import('../features/admin/AdminAuthGate').then((m) => ({
    default: m.AdminAuthGate,
  })),
);
const CoursesTabPanel = lazy(() =>
  import('../components/admin/CoursesTabPanel').then((m) => ({
    default: m.CoursesTabPanel,
  })),
);
const EmailLogsTabPanel = lazy(() =>
  import('../components/admin/EmailLogsTabPanel').then((m) => ({
    default: m.EmailLogsTabPanel,
  })),
);
const LiveGameHubTabPanel = lazy(() =>
  import('../components/admin/LiveGameHubTabPanel').then((m) => ({
    default: m.LiveGameHubTabPanel,
  })),
);
const ExamProjectorModal = lazy(() =>
  import('../components/admin/ExamProjectorModal').then((m) => ({
    default: m.ExamProjectorModal,
  })),
);
const AttendanceTabPanel = lazy(() =>
  import('../components/admin/AttendanceTabPanel').then((m) => ({
    default: m.AttendanceTabPanel,
  })),
);
const StudentQuestionMatrixCard = lazy(() =>
  import('../components/admin/StudentQuestionMatrixCard').then((m) => ({
    default: m.StudentQuestionMatrixCard,
  })),
);
const CreateGameModal = lazy(() =>
  import('../components/admin/CreateGameModal').then((m) => ({
    default: m.CreateGameModal,
  })),
);
const EssayGradingModal = lazy(() =>
  import('../components/admin/EssayGradingModal').then((m) => ({
    default: m.EssayGradingModal,
  })),
);
const ExamAnalyticsCharts = lazy(() =>
  import('../components/admin/ExamAnalyticsCharts').then((m) => ({
    default: m.ExamAnalyticsCharts,
  })),
);
const ExcelQuestionBankModal = lazy(() =>
  import('../components/admin/ExcelQuestionBankModal').then((m) => ({
    default: m.ExcelQuestionBankModal,
  })),
);
import { GoogleSignInButton } from '../components/admin/GoogleSignInButton';
const LiveProctorTable = lazy(() =>
  import('../components/admin/LiveProctorTable').then((m) => ({
    default: m.LiveProctorTable,
  })),
);
const QuestionEditorModal = lazy(() =>
  import('../components/admin/QuestionEditorModal').then((m) => ({
    default: m.QuestionEditorModal,
  })),
);
const PaperExamExportModal = lazy(() =>
  import('../components/admin/PaperExamExportModal').then((m) => ({
    default: m.PaperExamExportModal,
  })),
);
const OmrSheetScannerModal = lazy(() =>
  import('../components/camera/OmrSheetScannerModal').then((m) => ({
    default: m.OmrSheetScannerModal,
  })),
);
const UnifiedGradebookPanel = lazy(() =>
  import('../components/admin/UnifiedGradebookPanel').then((m) => ({
    default: m.UnifiedGradebookPanel,
  })),
);
const PeerReviewTabPanel = lazy(() =>
  import('../components/admin/PeerReviewTabPanel').then((m) => ({
    default: m.PeerReviewTabPanel,
  })),
);
const DiscussionHubPanel = lazy(() =>
  import('../components/discussion/DiscussionHubPanel').then((m) => ({
    default: m.DiscussionHubPanel,
  })),
);
const LmsInstructorPanel = lazy(() =>
  import('../components/lms/LmsInstructorPanel').then((m) => ({
    default: m.LmsInstructorPanel,
  })),
);
const AcademyProHubPanel = lazy(() =>
  import('../components/academy/AcademyProHubPanel').then((m) => ({
    default: m.AcademyProHubPanel,
  })),
);
import type { AcademyProToolId } from '../types/academyPro';
const AiAuthoringModal = lazy(() =>
  import('../components/admin/AiAuthoringModal').then((m) => ({
    default: m.AiAuthoringModal,
  })),
);
const TeacherStageToolbar = lazy(() =>
  import('../components/common/TeacherStageToolbar').then((m) => ({
    default: m.TeacherStageToolbar,
  })),
);
const MasterAnalyticsTabPanel = lazy(() =>
  import('../components/admin/MasterAnalyticsTabPanel').then((m) => ({
    default: m.MasterAnalyticsTabPanel,
  })),
);
import { CaptchaField } from '../components/common/CaptchaField';
import { InfoHint } from '../components/common/InfoHint';
import { ModalTourButton } from '../components/common/ModalTourButton';
import { PaginationBar, paginateSlice } from '../components/common/PaginationBar';
import { SystemLoadBanner } from '../components/common/SystemLoadBanner';
import { useSystemLoadGuard } from '../hooks/useSystemLoadGuard';
import { AdminTourMenu } from '../components/admin/AdminTourMenu';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { buildInstructorProfilePath } from '../utils/profileUsername';
import { useTranslation } from '../i18n';
import { ADMIN_TAB_REGISTRY, getLocalizedAdminTabLabel, type AdminTabId } from '../data/adminGuideRegistry';
import {
  CREATE_EXAM_MODAL_STEPS,
  MODAL_TOUR_IDS,
} from '../data/modalGuidedTours';
import {
  ADMIN_OVERVIEW_TOUR_ID,
  buildAdminOverviewTourSteps,
  buildAdminTabTourSteps,
} from '../data/adminGuidedTours';
import {
  hasSeenGuidedTour,
  runGuidedTour,
  runGuidedTourWhenReady,
  stopActiveGuidedTour,
} from '../utils/guidedTour';
import { useExamPlatform } from '../context/ExamContext';
import type {
  ChapterQuotaRule,
  DifficultyLevel,
  EmailDeliveryMode,
  Question,
  QuestionType,
  ShuffleModeOption,
} from '../types/exam';
import type { GameQuestionSnapshot } from '../types/game';
import {
  buildExamCsvContent,
  downloadTextFile,
  exportExamGradebookXlsx,
  exportQuestionBankJson,
} from '../utils/csvExport';
import {
  buildAssignedQuestions,
  computeChapterMastery,
  computeItemAnalysis,
} from '../utils/dynamicQuestionEngine';
import { setAnalyticsUserRole, trackEvent } from '../utils/analytics';

type AdminTab =
  | 'COURSES'
  | 'BANK'
  | 'EXAMS'
  | 'LIVE'
  | 'ANALYTICS_ESSAY'
  | 'EMAILS'
  | 'LIVE_GAME'
  | 'ATTENDANCE'
  | 'GRADEBOOK'
  | 'PEER_REVIEW'
  | 'GROUP_DISCUSSION'
  | 'LMS'
  | 'ACADEMY_PRO';

const ACADEMY_PRO_MENU_ITEMS: Array<{
  id: AcademyProToolId;
  code: string;
  label: { vi: string; en: string; zh: string };
  desc: { vi: string; en: string; zh: string };
}> = [
  {
    id: 'VIDEO_STUDIO',
    code: '13.1',
    label: { vi: 'Video Tương tác (Edpuzzle)', en: 'Interactive Video Studio', zh: '互动教学视频' },
    desc: { vi: 'Chèn câu hỏi mốc giây & khóa tua', en: 'Timeline quizzes & skip lock', zh: '时间轴测验与防快进' },
  },
  {
    id: 'FSRS_MEMORY',
    code: '13.2',
    label: { vi: 'Ôn Ngắt quãng FSRS-5', en: 'FSRS-5 Memory & Review', zh: 'FSRS-5 间隔记忆' },
    desc: { vi: 'Mô hình DSR & học bù sau thi', en: 'DSR curve & exam remediation', zh: 'DSR 曲线与考后补弱' },
  },
  {
    id: 'OBE_AUNQA',
    code: '13.3',
    label: { vi: 'Chuẩn đầu ra OBE (AUN-QA)', en: 'OBE Accreditation (AUN-QA)', zh: 'OBE 国际认证 (AUN-QA)' },
    desc: { vi: 'CLO–PLO, CQI & xuất .docx', en: 'CLO-PLO, CQI & .docx export', zh: 'CLO-PLO 矩阵与 .docx 导出' },
  },
  {
    id: 'EARLY_WARNING',
    code: '13.4',
    label: { vi: 'Exit Ticket & Cảnh báo Sớm', en: 'Exit Ticket & Early-Warning', zh: '课后反馈与学业预警' },
    desc: { vi: 'Phản hồi 60s, Radar & gửi thư', en: '60s tickets, radar & nudges', zh: '60 秒反馈与预警雷达' },
  },
  {
    id: 'PEER_APA7',
    code: '13.5',
    label: { vi: 'Chấm Chéo & Rà APA 7', en: 'Calibrated Peer & APA 7', zh: '校准互评与 APA 7 校验' },
    desc: { vi: 'Grading Power & trích dẫn APA 7', en: 'Grading Power & APA 7 coach', zh: '评阅权重与 APA 7 检查' },
  },
];

const BANK_TEMPLATE_TYPE_OPTIONS: {
  type: QuestionType;
  label: { vi: string; en: string; zh: string };
}[] = [
  {
    type: 'SINGLE_CHOICE',
    label: {
      vi: 'Trắc nghiệm 4 phương án (1 đáp án)',
      en: '4-Option Multiple Choice (Single Answer)',
      zh: '四选一单选题',
    },
  },
  {
    type: 'MULTI_CHOICE',
    label: {
      vi: 'Trắc nghiệm nhiều đáp án',
      en: 'Multiple-Response Choice',
      zh: '多项选择题',
    },
  },
  {
    type: 'TRUE_FALSE',
    label: {
      vi: 'Đúng / Sai (các mệnh đề Đ/S)',
      en: 'True / False (Statements)',
      zh: '判断正误题（多命题）',
    },
  },
  {
    type: 'NUMERICAL',
    label: {
      vi: 'Tính toán số (biến động)',
      en: 'Dynamic Numerical Calculation',
      zh: '动态数值计算题',
    },
  },
  {
    type: 'FILL_IN_BLANK',
    label: {
      vi: 'Điền từ vào chỗ trống (_____)',
      en: 'Fill in the Blank (_____)',
      zh: '填空题 (_____)',
    },
  },
  {
    type: 'ESSAY',
    label: {
      vi: 'Tự luận ngắn (Rubric)',
      en: 'Short Essay (Rubric)',
      zh: '简答题（评分标准）',
    },
  },
];

export const AdminDashboardPage: React.FC = () => {
  const { tx, intlLocale } = useTranslation();
  const {
    courses,
    questions,
    exams,
    shifts,
    attempts,
    emailLogs,
    backendConnected,
    isAdminAuthenticated,
    instructorUser,
    googleClientId,
    adminLogin,
    instructorLogin,
    instructorRegister,
    instructorGoogleLogin,
    adminLogout,
    proctorDecision,
    resetAttemptDevice,
    addBonusTimeToAttempt,
    closeExamAndSweep,
    overrideEssayScore,
    enrichRubricAndRegradeExam,
    regradeExamAttempts,
    addCourse,
    updateCourse,
    deleteCourse,
    upsertQuestion,
    deleteQuestion,
    importQuestionsBulk,
    upsertExam,
    deleteExam,
    cloneExam,
    upsertShift,
    deleteShift,
    createShiftForExam,
    resendStudentScoreEmail,
    checkDemoMailerQuota,
    sendTestMailer,
    resetDemoData,
  } = useExamPlatform();

  const [searchParams, setSearchParams] = useSearchParams();
  const [authTab, setAuthTab] = useState<'LOGIN' | 'REGISTER'>('LOGIN');
  const [authFullName, setAuthFullName] = useState('');
  const [authEmail, setAuthEmail] = useState('');
  const [authPassword, setAuthPassword] = useState('');
  const [authError, setAuthError] = useState('');
  const [authLoading, setAuthLoading] = useState(false);
  const [captchaToken, setCaptchaToken] = useState('');
  const [captchaAnswer, setCaptchaAnswer] = useState('');
  const [captchaRefreshKey, setCaptchaRefreshKey] = useState(0);
  const demoAutoLoginTriedRef = useRef(false);
  const [upgradeModalOpen, setUpgradeModalOpen] = useState(false);
  const [createExamModalOpen, setCreateExamModalOpen] = useState(false);
  const [newExamTitle, setNewExamTitle] = useState('');
  const [newExamCourseId, setNewExamCourseId] = useState('');
  const [newExamPin, setNewExamPin] = useState(() =>
    String(Math.floor(100000 + Math.random() * 900000)),
  );
  const [newExamDuration, setNewExamDuration] = useState(45);
  const [newExamStatus, setNewExamStatus] = useState<'OPEN' | 'WAITING' | 'DRAFT'>('OPEN');
  const [selectedCourseId, setSelectedCourseId] = useState(courses[0]?.id ?? '');
  const [selectedExamId, setSelectedExamId] = useState(exams[0]?.id ?? '');
  const [selectedShiftId, setSelectedShiftId] = useState('');
  const [activeTab, setActiveTab] = useState<AdminTab>(() => {
    const t = searchParams.get('tab');
    if (
      t === 'COURSES' ||
      t === 'BANK' ||
      t === 'EXAMS' ||
      t === 'LIVE' ||
      t === 'ANALYTICS_ESSAY' ||
      t === 'EMAILS' ||
      t === 'LIVE_GAME' ||
      t === 'ATTENDANCE' ||
      t === 'GRADEBOOK' ||
      t === 'PEER_REVIEW' ||
      t === 'GROUP_DISCUSSION' ||
      t === 'LMS' ||
      t === 'ACADEMY_PRO'
    ) {
      return t;
    }
    return exams.length > 0 ? 'LIVE' : 'COURSES';
  });
  const [academyProTool, setAcademyProTool] = useState<AcademyProToolId>(() => {
    const tool = searchParams.get('tool');
    if (
      tool === 'VIDEO_STUDIO' ||
      tool === 'FSRS_MEMORY' ||
      tool === 'OBE_AUNQA' ||
      tool === 'EARLY_WARNING' ||
      tool === 'PEER_APA7'
    ) {
      return tool;
    }
    return 'VIDEO_STUDIO';
  });
  const [academyMenuOpen, setAcademyMenuOpen] = useState(false);
  const [academyMenuPos, setAcademyMenuPos] = useState<{ top: number; right: number }>({
    top: 112,
    right: 16,
  });
  const academyBtnRef = useRef<HTMLButtonElement | null>(null);
  const academyMenuRef = useRef<HTMLDivElement | null>(null);
  const [showMasterStats, setShowMasterStats] = useState(
    () => searchParams.get('tab') === 'MASTER_STATS',
  );
  const [templateBoxOpen, setTemplateBoxOpen] = useState(false);
  const [bankMoreMenuOpen, setBankMoreMenuOpen] = useState(false);
  const bankMoreMenuRef = useRef<HTMLDivElement | null>(null);
  const [toast, setToast] = useState<string | null>(null);
  const toastTimerRef = useRef<number | null>(null);
  const loadGuard = useSystemLoadGuard(isAdminAuthenticated && backendConnected);

  useEffect(() => {
    if (!bankMoreMenuOpen) return;
    const handlePointerDown = (e: MouseEvent) => {
      if (bankMoreMenuRef.current && !bankMoreMenuRef.current.contains(e.target as Node)) {
        setBankMoreMenuOpen(false);
      }
    };
    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        setBankMoreMenuOpen(false);
      }
    };
    document.addEventListener('mousedown', handlePointerDown);
    document.addEventListener('keydown', handleKeyDown);
    return () => {
      document.removeEventListener('mousedown', handlePointerDown);
      document.removeEventListener('keydown', handleKeyDown);
    };
  }, [bankMoreMenuOpen]);

  useEffect(() => {
    if (!academyMenuOpen) return;
    const handlePointerDown = (e: MouseEvent) => {
      const target = e.target as Node;
      if (
        academyMenuRef.current &&
        !academyMenuRef.current.contains(target) &&
        academyBtnRef.current &&
        !academyBtnRef.current.contains(target)
      ) {
        setAcademyMenuOpen(false);
      }
    };
    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') setAcademyMenuOpen(false);
    };
    document.addEventListener('mousedown', handlePointerDown);
    document.addEventListener('keydown', handleKeyDown);
    return () => {
      document.removeEventListener('mousedown', handlePointerDown);
      document.removeEventListener('keydown', handleKeyDown);
    };
  }, [academyMenuOpen]);

  const [questionModalOpen, setQuestionModalOpen] = useState(false);
  const [questionModalDefaultChapter, setQuestionModalDefaultChapter] = useState<string | undefined>(undefined);
  const [editingQuestion, setEditingQuestion] = useState<Question | undefined>(
    undefined,
  );
  const [customChaptersByCourse, setCustomChaptersByCourse] = useState<Record<string, string[]>>({});
  const [newChapterOpen, setNewChapterOpen] = useState(false);
  const [newChapterName, setNewChapterName] = useState('');
  const [essayModalAttemptId, setEssayModalAttemptId] = useState<string | null>(
    null,
  );
  const [previewOpen, setPreviewOpen] = useState(false);
  const [paperExportOpen, setPaperExportOpen] = useState(false);
  const [omrScannerOpen, setOmrScannerOpen] = useState(false);
  const [aiAuthoringOpen, setAiAuthoringOpen] = useState(false);
  const [gameModalConfig, setGameModalConfig] = useState<{
    title: string;
    courseId?: string;
    questions: Question[];
  } | null>(null);
  const [studioInitialDeck, setStudioInitialDeck] = useState<{
    title: string;
    courseId?: string;
    questions: GameQuestionSnapshot[];
  } | null>(null);
  const [previewStudentCode, setPreviewStudentCode] = useState('3122102099');
  const [excelModalOpen, setExcelModalOpen] = useState(false);
  const [bankSearch, setBankSearch] = useState('');
  const [bankChapterFilter, setBankChapterFilter] = useState('ALL');
  const [bankTypeFilter, setBankTypeFilter] = useState<'ALL' | QuestionType>('ALL');
  const [bankDifficultyFilter, setBankDifficultyFilter] = useState<'ALL' | DifficultyLevel>('ALL');
  const [bankPage, setBankPage] = useState(1);
  const [bankPageSize, setBankPageSize] = useState(15);

  const [itemSearch, setItemSearch] = useState('');
  const [itemStatusFilter, setItemStatusFilter] = useState<
    'ALL' | 'SUSPECT' | 'POOR' | 'GOOD' | 'EASY'
  >('ALL');
  const [itemPage, setItemPage] = useState(1);
  const [itemPageSize, setItemPageSize] = useState(10);

  const [essaySearch, setEssaySearch] = useState('');
  const [essayPage, setEssayPage] = useState(1);
  const [essayPageSize, setEssayPageSize] = useState(10);
  const [newCourseOpen, setNewCourseOpen] = useState(false);
  const [newCourseCode, setNewCourseCode] = useState('');
  const [newCourseName, setNewCourseName] = useState('');
  const [modalCourseOpen, setModalCourseOpen] = useState(false);
  const [modalCourseCode, setModalCourseCode] = useState('');
  const [modalCourseName, setModalCourseName] = useState('');
  const [bankTemplateTypes, setBankTemplateTypes] = useState<QuestionType[]>([]);
  const [testMailerModalOpen, setTestMailerModalOpen] = useState(false);
  const [testMailerEmail, setTestMailerEmail] = useState('');
  const [testMailerSending, setTestMailerSending] = useState(false);
  const [testMailerError, setTestMailerError] = useState('');
  const [testMailerSuccess, setTestMailerSuccess] = useState('');
  const [testMailerQuota, setTestMailerQuota] = useState<{
    loading: boolean;
    allowed: boolean;
    alreadyTestedRecipient?: string;
    message?: string;
  }>({ loading: false, allowed: true });

  const effectiveBankTemplateTypes = useMemo<QuestionType[]>(
    () => (bankTemplateTypes.length > 0 ? bankTemplateTypes : ['SINGLE_CHOICE']),
    [bankTemplateTypes],
  );
  const isDefaultFourOptionTemplate =
    effectiveBankTemplateTypes.length === 1 &&
    effectiveBankTemplateTypes[0] === 'SINGLE_CHOICE';

  const toggleBankTemplateType = (type: QuestionType) => {
    setBankTemplateTypes((prev) =>
      prev.includes(type) ? prev.filter((item) => item !== type) : [...prev, type],
    );
  };

  const showToast = (msg: string) => {
    if (toastTimerRef.current !== null) {
      window.clearTimeout(toastTimerRef.current);
    }
    setToast(msg);
    toastTimerRef.current = window.setTimeout(() => {
      setToast(null);
      toastTimerRef.current = null;
    }, 2200);
  };

  useEffect(() => {
    if (
      searchParams.get('demo') === '1' &&
      !isAdminAuthenticated &&
      !demoAutoLoginTriedRef.current
    ) {
      demoAutoLoginTriedRef.current = true;
      setAuthLoading(true);
      void adminLogin('vne2026').then((ok) => {
        setAuthLoading(false);
        if (ok) {
          const next = new URLSearchParams(searchParams);
          next.delete('demo');
          setSearchParams(next, { replace: true });
          showToast(
            tx({
              vi: 'Đã đăng nhập Tài khoản Giảng viên Demo (vne2026).',
              en: 'Signed in to Demo Instructor Account (vne2026).',
              zh: '已登录演示教师账号 (vne2026)。',
            }),
          );
        } else {
          setAuthError(
            tx({
              vi: 'Không thể tự động đăng nhập tài khoản Giảng viên Demo.',
              en: 'Unable to auto-sign in to Demo Instructor account.',
              zh: '无法自动登录演示教师账号。',
            }),
          );
        }
      });
    }
  }, [adminLogin, isAdminAuthenticated, searchParams, setSearchParams]);

  const selectedExam = useMemo(
    () => exams.find((e) => e.id === selectedExamId) ?? exams[0],
    [exams, selectedExamId],
  );
  const selectedCourse = useMemo(
    () =>
      courses.find((c) => c.id === selectedCourseId) ??
      courses.find((c) => c.id === selectedExam?.courseId) ??
      courses[0],
    [courses, selectedCourseId, selectedExam],
  );
  const courseQuestions = useMemo(
    () => questions.filter((q) => q.courseId === selectedCourse?.id),
    [questions, selectedCourse],
  );
  const courseShifts = useMemo(() => {
    const courseExamIds = new Set(
      exams.filter((e) => e.courseId === selectedCourse?.id).map((e) => e.id),
    );
    return shifts.filter((s) => courseExamIds.has(s.examId));
  }, [exams, selectedCourse?.id, shifts]);
  const selectedShift = useMemo(
    () => courseShifts.find((s) => s.id === selectedShiftId) ?? courseShifts[0] ?? null,
    [courseShifts, selectedShiftId],
  );
  const shiftScopedExam = useMemo(() => {
    if (!selectedShift) return selectedExam;
    const parent = exams.find((e) => e.id === selectedShift.examId) ?? selectedExam;
    if (!parent) return undefined;
    return {
      ...parent,
      title: selectedShift.title,
      roomPin: selectedShift.roomPin,
      unlockPin: selectedShift.unlockPin,
      status: selectedShift.status,
      rosterWhitelist: selectedShift.rosterWhitelist,
      rosterEntries: selectedShift.rosterEntries,
      requiresWhitelist: selectedShift.requiresWhitelist,
      requiresRosterVerification: selectedShift.requiresRosterVerification,
    };
  }, [exams, selectedExam, selectedShift]);
  const shiftScopedAttempts = useMemo(() => {
    if (!selectedShift) return [];
    return attempts.filter(
      (a) =>
        a.shiftId === selectedShift.id ||
        (!a.shiftId && a.examId === selectedShift.examId),
    );
  }, [attempts, selectedShift]);

  const chapterGroups = useMemo(() => {
    const map = new Map<string, Question[]>();
    if (selectedCourse) {
      for (const ch of customChaptersByCourse[selectedCourse.id] ?? []) {
        if (!map.has(ch)) map.set(ch, []);
      }
    }
    for (const q of courseQuestions) {
      const arr = map.get(q.chapterCategory) ?? [];
      arr.push(q);
      map.set(q.chapterCategory, arr);
    }
    return Array.from(map.entries()).sort(([a], [b]) => a.localeCompare(b, intlLocale));
  }, [courseQuestions, customChaptersByCourse, intlLocale, selectedCourse]);

  const handleDownloadTemplateXlsx = async () => {
    const { downloadQuestionBankTemplateXlsx } = await import(
      '../utils/excelQuestionBank'
    );
    downloadQuestionBankTemplateXlsx(
      selectedCourse?.code ?? 'COURSE',
      selectedCourse?.name ?? tx({ vi: 'Học phần', en: 'Course', zh: '课程' }),
      Array.from(
        new Set([
          ...chapterGroups.map(([name]) => name),
          ...(selectedExam?.chapterMatrix.map((r) => r.chapterCategory) ?? []),
        ]),
      ),
      effectiveBankTemplateTypes,
    );
  };

  const filteredCourseQuestions = useMemo(() => {
    const term = bankSearch.trim().toLowerCase();
    return courseQuestions.filter((q) => {
      if (bankChapterFilter !== 'ALL' && q.chapterCategory !== bankChapterFilter) {
        return false;
      }
      if (bankTypeFilter !== 'ALL' && q.type !== bankTypeFilter) {
        return false;
      }
      if (bankDifficultyFilter !== 'ALL' && q.difficulty !== bankDifficultyFilter) {
        return false;
      }
      if (term) {
        const hay = `${q.id} ${q.chapterCategory} ${q.content} ${q.sampleAnswer ?? ''}`.toLowerCase();
        if (!hay.includes(term)) return false;
      }
      return true;
    });
  }, [
    bankChapterFilter,
    bankDifficultyFilter,
    bankSearch,
    bankTypeFilter,
    courseQuestions,
  ]);

  const filteredChapterGroups = useMemo(() => {
    const map = new Map<string, Question[]>();
    for (const q of filteredCourseQuestions) {
      const arr = map.get(q.chapterCategory) ?? [];
      arr.push(q);
      map.set(q.chapterCategory, arr);
    }
    return Array.from(map.entries()).sort(([a], [b]) => a.localeCompare(b, intlLocale));
  }, [filteredCourseQuestions, intlLocale]);

  const filteredChapterCountMap = useMemo(
    () => new Map(filteredChapterGroups.map(([ch, qs]) => [ch, qs.length])),
    [filteredChapterGroups],
  );

  const sortedFilteredCourseQuestions = useMemo(
    () =>
      [...filteredCourseQuestions].sort((a, b) =>
        a.chapterCategory.localeCompare(b.chapterCategory, intlLocale),
      ),
    [filteredCourseQuestions, intlLocale],
  );

  const pagedBank = useMemo(
    () => paginateSlice(sortedFilteredCourseQuestions, bankPage, bankPageSize),
    [sortedFilteredCourseQuestions, bankPage, bankPageSize],
  );

  const pagedChapterGroups = useMemo(() => {
    const map = new Map<string, Question[]>();
    for (const q of pagedBank.pageItems) {
      const arr = map.get(q.chapterCategory) ?? [];
      arr.push(q);
      map.set(q.chapterCategory, arr);
    }
    return Array.from(map.entries()).sort(([a], [b]) => a.localeCompare(b, intlLocale));
  }, [intlLocale, pagedBank.pageItems]);

  const chapterMasteryStats = useMemo(
    () =>
      selectedExam
        ? computeChapterMastery(
            selectedShift ? shiftScopedAttempts : attempts,
            selectedExam.id,
          )
        : [],
    [attempts, selectedExam, selectedShift, shiftScopedAttempts],
  );

  const itemAnalysisRows = useMemo(
    () =>
      selectedExam
        ? computeItemAnalysis(
            selectedShift
              ? shiftScopedAttempts
              : attempts.filter((a) => a.examId === selectedExam.id),
            questions,
          )
        : [],
    [attempts, questions, selectedExam, selectedShift, shiftScopedAttempts],
  );

  const filteredItemAnalysisRows = useMemo(() => {
    const term = itemSearch.trim().toLowerCase();
    return itemAnalysisRows.filter((row) => {
      const isSuspect =
        row.correctRatePercent < 20 ||
        (row.discriminationIndex !== null && row.discriminationIndex < 0);
      if (itemStatusFilter === 'SUSPECT' && row.statusTag !== 'Cần rà soát' && !isSuspect) {
        return false;
      }
      if (itemStatusFilter === 'POOR' && row.statusTag !== 'Phân hóa kém') {
        return false;
      }
      if (itemStatusFilter === 'EASY' && row.statusTag !== 'Quá dễ') {
        return false;
      }
      if (
        itemStatusFilter === 'GOOD' &&
        (isSuspect ||
          row.statusTag === 'Cần rà soát' ||
          row.statusTag === 'Phân hóa kém' ||
          row.statusTag === 'Quá dễ')
      ) {
        return false;
      }
      if (term) {
        const hay = `${row.questionId} ${row.content} ${row.chapterCategory} ${row.statusTag}`.toLowerCase();
        if (!hay.includes(term)) return false;
      }
      return true;
    });
  }, [itemAnalysisRows, itemSearch, itemStatusFilter]);

  const pagedItemAnalysis = useMemo(
    () => paginateSlice(filteredItemAnalysisRows, itemPage, itemPageSize),
    [filteredItemAnalysisRows, itemPage, itemPageSize],
  );

  const previewAssigned = useMemo(() => {
    if (!previewOpen || !selectedExam) return [];
    return buildAssignedQuestions(
      selectedExam,
      questions,
      previewStudentCode || '3122102099',
    );
  }, [previewOpen, previewStudentCode, questions, selectedExam]);

  const essayAttemptTarget = useMemo(
    () => attempts.find((a) => a.id === essayModalAttemptId) ?? null,
    [attempts, essayModalAttemptId],
  );

  const isDemoMode = instructorUser?.role !== 'OFFICIAL';
  const isMasterAdmin =
    !isDemoMode &&
    (instructorUser?.id === 'MASTER_ADMIN' ||
      instructorUser?.email?.trim().toLowerCase() === 'tranthanhtung37@gmail.com');

  useEffect(() => {
    if (!isAdminAuthenticated) return;
    const roleLabel = isMasterAdmin ? 'MASTER_ADMIN' : isDemoMode ? 'DEMO' : 'OFFICIAL';
    setAnalyticsUserRole(roleLabel);
  }, [isAdminAuthenticated, isMasterAdmin, isDemoMode]);

  useEffect(() => {
    if (!isAdminAuthenticated) return;
    const roleLabel = isMasterAdmin ? 'MASTER_ADMIN' : isDemoMode ? 'DEMO' : 'OFFICIAL';
    trackEvent('admin_tab_view', {
      tab_id: isMasterAdmin && showMasterStats ? 'MASTER_STATS' : activeTab,
      user_role: roleLabel,
    });
  }, [isAdminAuthenticated, activeTab, isMasterAdmin, isDemoMode, showMasterStats]);

  const cancelPendingTourRef = useRef<(() => void) | null>(null);

  const startOverviewTour = () => {
    cancelPendingTourRef.current?.();
    setShowMasterStats(false);
    cancelPendingTourRef.current = runGuidedTourWhenReady(
      ADMIN_OVERVIEW_TOUR_ID,
      buildAdminOverviewTourSteps(),
      { persistSeen: true },
    );
  };

  const startSpecificTabTour = (targetTab: AdminTabId, startStepSelector?: string) => {
    cancelPendingTourRef.current?.();
    setShowMasterStats(false);
    if (activeTab !== targetTab) {
      setActiveTab(targetTab);
    }
    cancelPendingTourRef.current = runGuidedTourWhenReady(
      `admin_tab_${targetTab.toLowerCase()}`,
      buildAdminTabTourSteps(targetTab),
      {
        persistSeen: true,
        startStepSelector,
        onEmpty: () => {
          showToast(
            tx({
              vi: 'Chưa có phần tử phù hợp để hướng dẫn trên màn hình hiện tại.',
              en: 'No matching elements to guide on the current screen yet.',
              zh: '当前屏幕上暂无可引导的匹配元素。',
            }),
          );
        },
      },
    );
  };

  const startCurrentTabTour = () => {
    startSpecificTabTour(activeTab);
  };

  useEffect(() => {
    if (!isAdminAuthenticated || !isDemoMode) return;
    if (hasSeenGuidedTour(ADMIN_OVERVIEW_TOUR_ID)) return;
    const timer = window.setTimeout(() => {
      runGuidedTour(ADMIN_OVERVIEW_TOUR_ID, buildAdminOverviewTourSteps(), {
        persistSeen: true,
      });
    }, 700);
    return () => {
      window.clearTimeout(timer);
    };
  }, [isAdminAuthenticated, isDemoMode]);

  useEffect(() => {
    return () => {
      cancelPendingTourRef.current?.();
      stopActiveGuidedTour();
    };
  }, []);

  const requireOfficialOrPrompt = (): boolean => {
    if (!isDemoMode) return true;
    setAuthError('');
    setUpgradeModalOpen(true);
    return false;
  };

  const [savingExamConfig, setSavingExamConfig] = useState(false);
  const [regradingExam, setRegradingExam] = useState(false);
  const [showAdvancedExamSettings, setShowAdvancedExamSettings] = useState(false);
  const [projectorModalOpen, setProjectorModalOpen] = useState(false);
  const [lastSavedTimeLabel, setLastSavedTimeLabel] = useState('');

  const lockedAttemptsCount = useMemo(
    () =>
      attempts.filter(
        (a) => (!selectedExam || a.examId === selectedExam.id) && a.status === 'LOCKED',
      ).length,
    [attempts, selectedExam],
  );

  const stampSavedNow = () =>
    setLastSavedTimeLabel(
      new Date().toLocaleTimeString(intlLocale, {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
      }),
    );

  const saveExamSetting = (nextExam: typeof exams[number]) => {
    if (!requireOfficialOrPrompt()) return;
    void upsertExam(nextExam).then((res) => {
      if (!res.ok) {
        showToast(
          res.error ||
            tx({
              vi: 'Không thể lưu thay đổi lên máy chủ.',
              en: 'Unable to save changes to server.',
              zh: '无法将更改保存至服务器。',
            }),
        );
      } else {
        stampSavedNow();
      }
    });
  };

  const handleExplicitSaveExam = async () => {
    if (!selectedExam || !requireOfficialOrPrompt()) return;
    setSavingExamConfig(true);
    const res = await upsertExam(selectedExam);
    setSavingExamConfig(false);
    if (!res.ok) {
      showToast(
        res.error ||
          tx({
            vi: 'Không thể lưu cấu hình lên máy chủ.',
            en: 'Unable to save configuration to server.',
            zh: '无法将配置保存至服务器。',
          }),
      );
    } else {
      stampSavedNow();
      showToast(
        tx({
          vi: `Đã lưu cấu hình ca thi "${selectedExam.title}" (PIN ${selectedExam.roomPin}).`,
          en: `Saved configuration for "${selectedExam.title}" (PIN ${selectedExam.roomPin}).`,
          zh: `已保存场次“${selectedExam.title}”的配置 (PIN ${selectedExam.roomPin})。`,
        }),
      );
    }
  };

  if (!isAdminAuthenticated) {
    return (
      <Suspense
        fallback={
          <div className="min-h-screen bg-surface-100 flex items-center justify-center p-6 text-xs font-semibold text-ink-600">
            {tx({
              vi: 'Đang tải cổng đăng nhập Giảng viên...',
              en: 'Loading Instructor sign-in portal...',
              zh: '正在加载教师登录入口...',
            })}
          </div>
        }
      >
        <AdminAuthGate
          googleClientId={googleClientId}
          initialError={authError}
          externalLoading={authLoading}
          onAdminLogin={adminLogin}
          onInstructorLogin={instructorLogin}
          onInstructorRegister={instructorRegister}
          onInstructorGoogleLogin={instructorGoogleLogin}
        />
      </Suspense>
    );
  }

  const updateMatrixRule = (
    chapterCategory: string,
    patch: Partial<ChapterQuotaRule>,
  ) => {
    if (!requireOfficialOrPrompt() || !selectedExam) return;
    const existing = selectedExam.chapterMatrix.find(
      (r) => r.chapterCategory === chapterCategory,
    );
    const nextMatrix = existing
      ? selectedExam.chapterMatrix.map((r) =>
          r.chapterCategory === chapterCategory ? { ...r, ...patch } : r,
        )
      : [
          ...selectedExam.chapterMatrix,
          {
            chapterCategory,
            questionCount: patch.questionCount ?? 1,
            pointsPerQuestion: patch.pointsPerQuestion ?? 1,
            percent: patch.percent ?? 25,
          },
        ];
    saveExamSetting({ ...selectedExam, chapterMatrix: nextMatrix });
  };

  const totalMatrixQuestions = (selectedExam?.chapterMatrix ?? []).reduce(
    (s, r) => s + (r.questionCount || 0),
    0,
  );
  const totalMatrixPoints = (selectedExam?.chapterMatrix ?? []).reduce(
    (s, r) => s + (r.questionCount || 0) * (r.pointsPerQuestion ?? 1),
    0,
  );

  const handleDuplicateQuestion = (q: Question) => {
    if (!requireOfficialOrPrompt()) return;
    const cloned: Question = {
      ...q,
      id: `q_copy_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 5)}`,
      content: `${q.content} (${tx({ vi: 'Bản sao', en: 'Copy', zh: '副本' })})`,
    };
    upsertQuestion(cloned);
    showToast(
      tx({
        vi: 'Đã nhân bản câu hỏi.',
        en: 'Question duplicated.',
        zh: '已复制题目。',
      }),
    );
  };

  return (
    <div className="min-h-screen bg-surface-100 pb-12 safe-bottom">
      {/* Top Admin Navbar */}
      <header className="bg-white border-b border-slate-200 sticky top-0 z-40 safe-top">
        <div className="w-full px-3 sm:px-5 lg:px-6 py-2 flex flex-col md:flex-row md:items-center md:justify-between gap-2 min-w-0">
          <div className="flex items-center gap-2.5 min-w-0 shrink">
            <div className="w-9 h-9 rounded-xl bg-white border border-slate-200 flex items-center justify-center p-1 shadow-sm shrink-0 overflow-hidden">
              <img src="/logo.png" alt="VNEconomics Logo" className="w-full h-full object-contain" />
            </div>
            <div className="min-w-0">
              <div className="flex items-center gap-1.5 flex-wrap">
                <h1 className="text-xs sm:text-sm font-extrabold text-ink-900 truncate">
                  {tx({
                    vi: 'VNEconomics Instructor Control Center',
                    en: 'VNEconomics Instructor Control Center',
                    zh: 'VNEconomics 教师教学控制中心',
                  })}
                </h1>
                {isDemoMode ? (
                  <button
                    type="button"
                    onClick={() => setUpgradeModalOpen(true)}
                    title={tx({
                      vi: 'CHẾ ĐỘ DEMO • Bấm để đăng ký tạo đề thật',
                      en: 'DEMO MODE • Click to register official account',
                      zh: '演示模式 • 点击注册正式账号',
                    })}
                    className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 border border-amber-300 text-[10px] font-extrabold hover:bg-amber-200 transition whitespace-nowrap shrink-0"
                  >
                    <span>{tx({ vi: 'CHẾ ĐỘ DEMO', en: 'DEMO MODE', zh: '演示模式' })}</span>
                    <span className="hidden 2xl:inline">
                      {tx({
                        vi: '• Bấm để đăng ký tạo đề thật',
                        en: '• Click to register official account',
                        zh: '• 点击注册正式账号',
                      })}
                    </span>
                  </button>
                ) : (
                  <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-support-100 text-support-800 border border-support-300 text-[10px] font-extrabold whitespace-nowrap max-w-[180px] truncate">
                    {tx({ vi: 'GV:', en: 'Instructor:', zh: '教师：' })} {instructorUser?.name || instructorUser?.email}
                  </span>
                )}
              </div>
              <p className="text-[11px] text-ink-500 truncate">
                {tx({
                  vi: 'Ma trận Chương • Chấm Rubric < 1ms • Live Proctoring',
                  en: 'Chapter Matrix • <1ms Rubric Grading • Live Proctoring',
                  zh: '章节矩阵组卷 • <1ms 评分标准 • 实时监考',
                })}
              </p>
            </div>
          </div>

          <div className="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-0.5 md:pb-0 min-w-0 shrink-0 max-w-full">
            {courses.length > 0 && (
              <label
                data-tour="admin-course-select"
                title={selectedCourse ? `${tx({ vi: 'Học phần:', en: 'Course:', zh: '课程：' })} ${selectedCourse.code} — ${selectedCourse.name}` : undefined}
                className="inline-flex items-center h-9 px-2.5 rounded-xl border border-slate-300 bg-slate-50 shrink-0"
              >
                <span className="hidden 2xl:inline text-[11px] font-semibold text-ink-500 mr-1.5 whitespace-nowrap">
                  {tx({ vi: 'Học phần:', en: 'Course:', zh: '课程：' })}
                </span>
                <select
                  value={selectedCourse?.id ?? ''}
                  onChange={(e) => {
                    const cid = e.target.value;
                    setSelectedCourseId(cid);
                    const firstCourseExam = exams.find((ex) => ex.courseId === cid);
                    if (firstCourseExam) {
                      setSelectedExamId(firstCourseExam.id);
                    }
                  }}
                  aria-label={tx({ vi: 'Chọn học phần', en: 'Select course', zh: '选择课程' })}
                  className="bg-transparent text-xs font-bold text-ink-900 max-w-[115px] xl:max-w-[135px] 2xl:max-w-[160px] focus:outline-none"
                >
                  {courses.map((c) => (
                    <option key={c.id} value={c.id}>
                      {c.code} — {c.name}
                    </option>
                  ))}
                </select>
              </label>
            )}

            <label
              data-tour="admin-exam-select"
              title={selectedExam ? `${tx({ vi: 'Đề thi:', en: 'Exam:', zh: '试卷：' })} PIN ${selectedExam.roomPin} — ${selectedExam.title}` : undefined}
              className="inline-flex items-center h-9 px-2.5 rounded-xl border border-slate-300 bg-slate-50 shrink-0"
            >
              <span className="hidden 2xl:inline text-[11px] font-semibold text-ink-500 mr-1.5 whitespace-nowrap">
                {tx({ vi: 'Đề thi:', en: 'Exam:', zh: '试卷：' })}
              </span>
              <select
                value={selectedExam?.id ?? ''}
                onChange={(e) => {
                  const eid = e.target.value;
                  setSelectedExamId(eid);
                  const ex = exams.find((item) => item.id === eid);
                  if (ex) setSelectedCourseId(ex.courseId);
                }}
                disabled={exams.length === 0}
                aria-label={tx({ vi: 'Chọn đề thi', en: 'Select exam', zh: '选择试卷' })}
                className="bg-transparent text-xs font-bold text-ink-900 min-w-[96px] max-w-[130px] xl:max-w-[155px] 2xl:max-w-[180px] focus:outline-none disabled:opacity-60"
              >
                {exams.length === 0 ? (
                  <option value="">
                    {tx({ vi: 'Chưa có đề thi nào', en: 'No exams yet', zh: '暂无试卷' })}
                  </option>
                ) : (
                  exams.map((ex) => (
                    <option key={ex.id} value={ex.id}>
                      PIN {ex.roomPin} — {ex.title}
                    </option>
                  ))
                )}
              </select>
            </label>

            {isDemoMode && (
              <button
                type="button"
                onClick={() => {
                  resetDemoData();
                  showToast(
                    tx({
                      vi: 'Đã khôi phục 3 phòng thi và ngân hàng câu hỏi mẫu Demo.',
                      en: 'Restored 3 demo exam rooms and sample question bank.',
                      zh: '已恢复 3 个演示考场及示例题库。',
                    }),
                  );
                }}
                title={tx({
                  vi: 'Khôi phục dữ liệu mẫu Demo (101202, 202303, 303404)',
                  en: 'Restore Demo sample data (101202, 202303, 303404)',
                  zh: '恢复演示示例数据 (101202, 202303, 303404)',
                })}
                className="h-9 px-2.5 2xl:px-3 rounded-xl border border-slate-200 bg-white text-ink-700 text-xs font-bold flex items-center gap-1.5 hover:bg-slate-50 hover:border-brand-300 shrink-0 whitespace-nowrap"
              >
                <RefreshCw className="w-3.5 h-3.5 shrink-0" />
                <span className="hidden 2xl:inline">
                  {tx({ vi: 'Khôi phục mẫu', en: 'Reset Demo', zh: '重置示例' })}
                </span>
              </button>
            )}

            {isMasterAdmin && (
              <button
                type="button"
                onClick={() => setShowMasterStats((prev) => !prev)}
                title={tx({
                  vi: 'Bảng thống kê tổng hợp ẩn dành riêng cho Master Admin',
                  en: 'Master Admin platform-wide analytics',
                  zh: '超级管理员全局统计面板',
                })}
                className={`h-9 px-2.5 2xl:px-3 rounded-xl border text-xs font-bold flex items-center gap-1.5 shrink-0 whitespace-nowrap transition ${
                  showMasterStats
                    ? 'border-amber-500 bg-amber-500 text-white shadow-sm'
                    : 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100'
                }`}
              >
                <ShieldCheck className="w-3.5 h-3.5 shrink-0" />
                <span className="hidden 2xl:inline">
                  {tx({ vi: 'Thống kê', en: 'Analytics', zh: '统计' })}
                </span>
              </button>
            )}

            <LanguageSwitcher variant="compact" dataTour="admin-lang-switcher" />

            <AdminTourMenu
              activeTab={activeTab}
              onStartCurrentTabTour={startCurrentTabTour}
              onStartOverviewTour={startOverviewTour}
              onStartSpecificTabTour={startSpecificTabTour}
            />

            <Link
              to={buildInstructorProfilePath(instructorUser?.email || (isDemoMode ? 'demo' : ''))}
              target="_blank"
              rel="noopener noreferrer"
              title={tx({
                vi: 'Mở trang cá nhân giảng viên (/gv/...)',
                en: 'Open your Instructor Profile page (/gv/...)',
                zh: '打开教师个人主页 (/gv/...)',
              })}
              className="h-9 px-2.5 2xl:px-3 rounded-xl border border-support-200 bg-support-50 text-support-700 text-xs font-bold flex items-center gap-1.5 hover:bg-support-100 shrink-0 whitespace-nowrap"
            >
              <GraduationCap className="w-3.5 h-3.5 shrink-0" />
              <span className="hidden 2xl:inline">
                {tx({ vi: 'Trang cá nhân', en: 'My Profile', zh: '个人主页' })}
              </span>
            </Link>

            <Link
              to={`/huong-dan#${ADMIN_TAB_REGISTRY.find((t) => t.id === activeTab)?.guideAnchor ?? 'buoc-1'}`}
              target="_blank"
              rel="noopener noreferrer"
              title={tx({
                vi: 'Mở hướng dẫn đúng bước đang thao tác ở tab mới',
                en: 'Open guide for the current step in a new tab',
                zh: '在新标签页打开当前步骤使用指南',
              })}
              className="h-9 px-2.5 2xl:px-3 rounded-xl border border-brand-200 bg-brand-50 text-brand-700 text-xs font-bold flex items-center gap-1.5 hover:bg-brand-100 shrink-0 whitespace-nowrap"
            >
              <BookOpen className="w-3.5 h-3.5 shrink-0" />
              <span className="hidden 2xl:inline">
                {tx({ vi: 'Hướng dẫn', en: 'Guide', zh: '指南' })}
              </span>
            </Link>

            <button
              type="button"
              onClick={adminLogout}
              title={tx({ vi: 'Đăng xuất', en: 'Sign out', zh: '退出登录' })}
              className="h-9 w-9 rounded-xl border border-slate-200 bg-white text-rose-600 flex items-center justify-center hover:bg-rose-50 shrink-0"
            >
              <LogOut className="w-3.5 h-3.5" />
            </button>
          </div>
        </div>

        {/* Navigation Tabs (synced from ADMIN_TAB_REGISTRY — 1 single row on desktop) */}
        <div
          data-tour="admin-nav-tabs"
          className="w-full px-3 sm:px-6 lg:px-8 flex xl:grid xl:grid-cols-[repeat(13,minmax(0,1fr))] gap-1 overflow-x-auto xl:overflow-visible no-scrollbar border-t border-slate-100"
        >
          {ADMIN_TAB_REGISTRY.map((spec) => {
            const iconMap: Record<AdminTabId, typeof BookOpen> = {
              COURSES: BookOpen,
              BANK: Layers,
              EXAMS: FileSpreadsheet,
              LIVE: Activity,
              ANALYTICS_ESSAY: BarChart3,
              EMAILS: Mail,
              LIVE_GAME: Gamepad2,
              ATTENDANCE: QrCode,
              GRADEBOOK: Award,
              PEER_REVIEW: Presentation,
              GROUP_DISCUSSION: MessageSquare,
              LMS: GraduationCap,
              ACADEMY_PRO: Sparkles,
            };
            const countMap: Partial<Record<AdminTabId, number>> = {
              COURSES: courses.length,
              BANK: courseQuestions.length,
              EXAMS: exams.length,
              EMAILS: emailLogs.length,
            };
            const Icon = iconMap[spec.id];
            const count = countMap[spec.id];
            const baseTitle = getLocalizedAdminTabLabel(spec.id);
            const label = count !== undefined ? `${baseTitle} (${count})` : baseTitle;
            const active = !(isMasterAdmin && showMasterStats) && activeTab === spec.id;

            if (spec.id === 'ACADEMY_PRO') {
              return (
                <button
                  key={spec.id}
                  ref={academyBtnRef}
                  type="button"
                  data-tour="admin-tab-ACADEMY_PRO"
                  aria-haspopup="menu"
                  aria-expanded={academyMenuOpen}
                  onClick={() => {
                    const rect = academyBtnRef.current?.getBoundingClientRect();
                    if (rect) {
                      setAcademyMenuPos({
                        top: Math.round(rect.bottom + 4),
                        right: Math.max(12, Math.round(window.innerWidth - rect.right)),
                      });
                    }
                    setAcademyMenuOpen((prev) => !prev);
                  }}
                  className={`px-2.5 lg:px-2 py-2 text-[11px] font-bold border-b-2 flex items-center justify-center gap-1 whitespace-nowrap lg:whitespace-normal shrink-0 lg:shrink text-center leading-tight transition ${
                    active || academyMenuOpen
                      ? 'border-brand-600 text-brand-700 bg-brand-50/40'
                      : 'border-transparent text-ink-500 hover:text-ink-800 hover:bg-slate-50/60'
                  }`}
                >
                  <Icon className="w-3.5 h-3.5 shrink-0 text-brand-600" />
                  <span>{label}</span>
                  <ChevronDown
                    className={`w-3 h-3 shrink-0 transition-transform ${
                      academyMenuOpen ? 'rotate-180' : ''
                    }`}
                  />
                </button>
              );
            }

            return (
              <button
                key={spec.id}
                type="button"
                data-tour={`admin-tab-${spec.id}`}
                onClick={() => {
                  setShowMasterStats(false);
                  setAcademyMenuOpen(false);
                  setActiveTab(spec.id);
                }}
                className={`px-2.5 lg:px-2 py-2 text-[11px] font-bold border-b-2 flex items-center justify-center gap-1.5 whitespace-nowrap lg:whitespace-normal shrink-0 lg:shrink text-center leading-tight transition ${
                  active
                    ? 'border-brand-600 text-brand-700 bg-brand-50/40'
                    : 'border-transparent text-ink-500 hover:text-ink-800 hover:bg-slate-50/60'
                }`}
              >
                <Icon className="w-3.5 h-3.5 shrink-0" />
                <span>{label}</span>
                {spec.id === 'LIVE' && lockedAttemptsCount > 0 && (
                  <span className="ml-0.5 px-1.5 py-0.5 rounded-full bg-rose-600 text-white text-[9px] font-extrabold leading-none animate-pulse shrink-0">
                    {lockedAttemptsCount}
                  </span>
                )}
              </button>
            );
          })}
        </div>

        {/* Tab 13 Dropdown Popover (fixed position so it never clips inside horizontal scroll) */}
        {academyMenuOpen && (
          <div
            ref={academyMenuRef}
            role="menu"
            style={{ top: academyMenuPos.top, right: academyMenuPos.right }}
            className="fixed z-50 w-72 sm:w-80 rounded-2xl bg-white border border-slate-200 shadow-xl p-1.5 space-y-1"
          >
            <div className="px-2.5 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-brand-700 border-b border-slate-100">
              {tx({
                vi: '5 Module Học thuật Chuẩn Quốc tế',
                en: '5 International Academic Modules',
                zh: '5 大国际标准教学进阶模块',
              })}
            </div>
            {ACADEMY_PRO_MENU_ITEMS.map((item) => {
              const isSelected = activeTab === 'ACADEMY_PRO' && academyProTool === item.id;
              return (
                <button
                  key={item.id}
                  type="button"
                  role="menuitem"
                  onClick={() => {
                    setShowMasterStats(false);
                    setActiveTab('ACADEMY_PRO');
                    setAcademyProTool(item.id);
                    setAcademyMenuOpen(false);
                  }}
                  className={`w-full text-left px-2.5 py-2 rounded-xl transition flex items-start gap-2 ${
                    isSelected
                      ? 'bg-brand-50 text-brand-800 border border-brand-200'
                      : 'hover:bg-slate-50 text-ink-800'
                  }`}
                >
                  <span className="px-1.5 py-0.5 rounded-md bg-brand-100 text-brand-700 text-[10px] font-black shrink-0 mt-0.5">
                    {item.code}
                  </span>
                  <div className="min-w-0">
                    <div className="text-xs font-extrabold truncate">{tx(item.label)}</div>
                    <div className="text-[11px] text-ink-500 truncate">{tx(item.desc)}</div>
                  </div>
                </button>
              );
            })}
          </div>
        )}
      </header>

      <main
        data-tour="admin-main-content"
        className="w-full px-3 sm:px-6 lg:px-8 pt-4 sm:pt-5 space-y-5"
      >
        {isMasterAdmin && showMasterStats ? (
          <Suspense
            fallback={
              <div className="p-6 text-center text-xs text-ink-500">
                {tx({
                  vi: 'Đang tải Bảng thống kê hệ thống...',
                  en: 'Loading System Analytics...',
                  zh: '正在加载系统统计面板...',
                })}
              </div>
            }
          >
            <MasterAnalyticsTabPanel />
          </Suspense>
        ) : (
          <>
        <SystemLoadBanner
          status={loadGuard.status}
          countdownSec={loadGuard.countdownSec}
          checking={loadGuard.checking}
          isMasterAdmin={isMasterAdmin}
          onRefresh={() => void loadGuard.refresh()}
          onSetOverride={(lvl) => void loadGuard.applyOverride(lvl, 600)}
        />
        {toast && (
          <div className="bg-support-600 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow flex items-center justify-between gap-2">
            <div className="flex items-center gap-2 min-w-0">
              <CheckCircle2 className="w-4 h-4 shrink-0" />
              <span className="truncate">{toast}</span>
            </div>
            <button
              type="button"
              onClick={() => setToast(null)}
              className="p-0.5 rounded hover:bg-white/20 shrink-0"
              aria-label={tx({
                vi: 'Đóng thông báo',
                en: 'Dismiss notification',
                zh: '关闭通知',
              })}
            >
              <X className="w-3.5 h-3.5" />
            </button>
          </div>
        )}

        {/* TAB 1: COURSES */}
        {activeTab === 'COURSES' && (
          <Suspense
            fallback={
              <div className="p-6 text-center text-xs text-ink-500">
                {tx({
                  vi: 'Đang tải danh sách học phần...',
                  en: 'Loading course list...',
                  zh: '正在加载课程列表...',
                })}
              </div>
            }
          >
            <CoursesTabPanel
              courses={courses}
              questions={questions}
              exams={exams}
              selectedCourseId={selectedCourse?.id ?? ''}
              onSelectCourse={(cid) => setSelectedCourseId(cid)}
              onGoToBank={(cid) => {
                setSelectedCourseId(cid);
                setActiveTab('BANK');
              }}
              onGoToExams={(cid) => {
                setSelectedCourseId(cid);
                const firstEx = exams.find((ex) => ex.courseId === cid);
                if (firstEx) setSelectedExamId(firstEx.id);
                setActiveTab('EXAMS');
              }}
              onAddCourse={addCourse}
              onUpdateCourse={updateCourse}
              onDeleteCourse={deleteCourse}
              requireOfficialOrPrompt={requireOfficialOrPrompt}
              showToast={showToast}
            />
          </Suspense>
        )}

        {/* Empty Exam Notice only for exam-dependent tabs */}
        {!selectedExam &&
          (activeTab === 'LIVE' || activeTab === 'ANALYTICS_ESSAY') && (
            <div className="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-10 text-center max-w-xl mx-auto my-6 space-y-4">
              <div className="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mx-auto">
                <Layers className="w-6 h-6" />
              </div>
              <div className="space-y-1.5">
                <h2 className="text-lg font-extrabold text-ink-900">
                  {tx({
                    vi: 'Chưa có đề thi nào để theo dõi',
                    en: 'No exams to monitor yet',
                    zh: '暂无可监控的试卷',
                  })}
                </h2>
                <p className="text-xs sm:text-sm text-ink-600 leading-relaxed">
                  {tx({
                    vi: 'Hãy tạo Học phần, nhập Ngân hàng câu hỏi rồi sang tab',
                    en: 'Create a Course, import your Question Bank, then go to tab',
                    zh: '请先创建课程并导入题库，然后前往',
                  })}{' '}
                  <strong>
                    {tx({
                      vi: '3. Tạo & Cấu hình Đề thi',
                      en: '3. Create & Configure Exams',
                      zh: '3. 创建与配置试卷',
                    })}
                  </strong>{' '}
                  {tx({
                    vi: 'để mở phòng thi.',
                    en: 'to open an exam room.',
                    zh: '标签页开启考场。',
                  })}
                </p>
              </div>
              <div className="flex flex-wrap items-center justify-center gap-2.5 pt-1">
                <button
                  type="button"
                  onClick={() => setActiveTab('EXAMS')}
                  className="h-10 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs sm:text-sm font-bold inline-flex items-center gap-1.5 shadow-sm"
                >
                  <Plus className="w-4 h-4" />{' '}
                  {tx({
                    vi: 'Sang tab Tạo Đề thi',
                    en: 'Go to Create Exam tab',
                    zh: '前往创建试卷标签页',
                  })}
                </button>
              </div>
            </div>
          )}

        {/* TAB 4: LIVE PROCTORING */}
        {selectedExam && activeTab === 'LIVE' && (
          <div className="space-y-4">
            {/* Shift Switcher & Create Separate Shift Bar */}
            <div className="bg-white rounded-2xl border border-slate-200 shadow-2xs p-4 space-y-3">
              <div className="flex flex-wrap items-center justify-between gap-2.5">
                <div>
                  <h2 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
                    <span>
                      {tx({
                        vi: 'Chọn Ca thi để Giám sát & Nhập danh sách Sinh viên riêng',
                        en: 'Select Exam Shift to Proctor & Import Student Roster',
                        zh: '选择考试场次进行监考及导入独立学生名单',
                      })}
                    </span>
                    <InfoHint
                      title={tx({
                        vi: 'Quản lý nhiều Ca thi riêng biệt',
                        en: 'Manage separate Exam Shifts',
                        zh: '管理多个独立考试场次',
                      })}
                      text={tx({
                        vi: '• Mỗi ca thi có một Mã phòng PIN 6 số, Danh sách sinh viên và Bảng điểm riêng.\n• Nếu dạy nhiều nhóm/lớp cùng một học phần, bấm "+ Tạo Ca thi mới" để tạo thêm Ca 2, Ca 3... dùng lại toàn bộ Ma trận đề mà không bị trộn lẫn danh sách điểm giữa các lớp.',
                        en: '• Each shift has its own 6-digit room PIN, student roster, and gradebook.\n• If teaching multiple sections of the same course, click "+ New Shift" to create Shift 2, Shift 3... reusing the entire exam matrix without mixing student scores across classes.',
                        zh: '• 每个场次均有独立的 6 位房间 PIN 码、学生名单和成绩单。\n• 若同一门课程有多个班级，可点击“+ 新建场次”创建第 2、第 3 场次，复用同一套组卷矩阵且不混淆各班成绩。',
                      })}
                    />
                  </h2>
                  <p className="text-[11px] text-ink-500">
                    {tx({
                      vi: 'Mỗi ca thi có mã PIN, danh sách sinh viên và bảng điểm tổng hợp gửi Email giảng viên riêng biệt.',
                      en: 'Each exam shift has its own room PIN, student roster, and instructor summary email report.',
                      zh: '每个考试场次均拥有独立的 PIN 码、学生名单及教师成绩汇总邮件报告。',
                    })}
                  </p>
                </div>
                <div className="flex flex-wrap items-center gap-2">
                  {(selectedShift || selectedExam) && (
                    <button
                      type="button"
                      data-tour="live-btn-projector"
                      onClick={() => {
                        setProjectorModalOpen(true);
                      }}
                      className="h-9 px-3 rounded-xl border border-brand-200 bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold flex items-center gap-1.5"
                    >
                      <QrCode className="w-3.5 h-3.5" />
                      <span>
                        {tx({
                          vi: 'Chiếu Mã PIN & QR',
                          en: 'Project PIN & QR',
                          zh: '投影 PIN 码与二维码',
                        })}
                      </span>
                    </button>
                  )}
                  {selectedShift && selectedShift.status !== 'CLOSED' && (
                    <div className="inline-flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl border border-slate-200">
                      <button
                        type="button"
                        data-tour="live-btn-waiting"
                        onClick={() => {
                          void upsertShift({ ...selectedShift, status: 'WAITING' });
                          showToast(
                            isDemoMode
                              ? tx({
                                  vi: `Chế độ Demo: Đã bật Phòng chờ Điểm danh "${selectedShift.title}" (PIN ${selectedShift.roomPin}). Sinh viên vào sẽ được giữ chờ tại Lobby.`,
                                  en: `Demo Mode: Enabled Waiting Lobby for "${selectedShift.title}" (PIN ${selectedShift.roomPin}). Students will wait in the Lobby.`,
                                  zh: `演示模式：已开启“${selectedShift.title}”的签到候考室 (PIN ${selectedShift.roomPin})。学生进入后将在候考区等待。`,
                                })
                              : tx({
                                  vi: `Đã bật Phòng chờ Điểm danh "${selectedShift.title}" (PIN ${selectedShift.roomPin}).`,
                                  en: `Enabled Waiting Lobby for "${selectedShift.title}" (PIN ${selectedShift.roomPin}).`,
                                  zh: `已开启“${selectedShift.title}”的签到候考室 (PIN ${selectedShift.roomPin})。`,
                                }),
                          );
                        }}
                        className={`h-8 px-3 rounded-lg text-xs font-bold transition ${
                          selectedShift.status === 'WAITING'
                            ? 'bg-indigo-600 text-white shadow-xs'
                            : 'text-ink-700 hover:bg-white'
                        }`}
                      >
                        {tx({
                          vi: 'Chế độ Phòng chờ (Giữ SV chờ phát đề)',
                          en: 'Waiting Lobby (Hold students before release)',
                          zh: '候考室模式（暂缓发卷，集中等待）',
                        })}
                      </button>
                      <button
                        type="button"
                        data-tour="live-btn-open"
                        onClick={() => {
                          void upsertShift({ ...selectedShift, status: 'OPEN' });
                          showToast(
                            isDemoMode
                              ? tx({
                                  vi: `Chế độ Demo: Đã phát đề & mở thi đồng loạt cho ${shiftScopedAttempts.length} thí sinh (${selectedShift.title})!`,
                                  en: `Demo Mode: Released exam & started simultaneously for ${shiftScopedAttempts.length} candidates (${selectedShift.title})!`,
                                  zh: `演示模式：已为 ${shiftScopedAttempts.length} 名考生同步发卷开考 (${selectedShift.title})！`,
                                })
                              : tx({
                                  vi: `Đã phát đề & mở thi đồng loạt cho ${shiftScopedAttempts.length} thí sinh (${selectedShift.title})!`,
                                  en: `Released exam & started simultaneously for ${shiftScopedAttempts.length} candidates (${selectedShift.title})!`,
                                  zh: `已为 ${shiftScopedAttempts.length} 名考生同步发卷开考 (${selectedShift.title})！`,
                                }),
                          );
                        }}
                        className={`h-8 px-3 rounded-lg text-xs font-extrabold transition ${
                          selectedShift.status === 'OPEN'
                            ? 'bg-support-600 text-white shadow-xs'
                            : 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs'
                        }`}
                      >
                        {tx({
                          vi: 'Phát đề & Mở thi đồng loạt',
                          en: 'Release Exam & Start All',
                          zh: '同步发卷并开考',
                        })}
                        {selectedShift.status === 'WAITING'
                          ? ` (${shiftScopedAttempts.length} ${tx({ vi: 'SV', en: 'students', zh: '人' })})`
                          : ''}
                      </button>
                    </div>
                  )}
                  <button
                    type="button"
                    data-tour="live-btn-new-shift"
                    onClick={async () => {
                      if (!requireOfficialOrPrompt() || !selectedExam) return;
                      const sameExamShifts = courseShifts.filter((s) => s.examId === selectedExam.id).length;
                      const defaultName = `${selectedExam.title.replace(/\s*[—-]\s*(Ca|Shift|场次).*$/i, '')} — ${tx({ vi: 'Ca', en: 'Shift', zh: '场次' })} ${sameExamShifts + 1}`;
                      const entered = window.prompt(
                        tx({
                          vi: 'Nhập tên Ca thi mới (giữ nguyên Đề thi gốc, danh sách SV riêng):',
                          en: 'Enter new Exam Shift name (keeps original exam template with a separate student roster):',
                          zh: '请输入新考试场次名称（保留原试卷配置，单独管理学生名单）：',
                        }),
                        defaultName,
                      );
                      if (entered === null) return;
                      const res = await createShiftForExam(selectedExam.id, entered.trim() || defaultName, 'WAITING');
                      if (!res.shift) {
                        showToast(
                          res.error ||
                            tx({
                              vi: 'Không thể tạo ca thi mới trên máy chủ.',
                              en: 'Unable to create new exam shift on server.',
                              zh: '无法在服务器上创建新考试场次。',
                            }),
                        );
                        return;
                      }
                      setSelectedCourseId(selectedExam.courseId);
                      setSelectedShiftId(res.shift.id);
                      showToast(
                        tx({
                          vi: `Đã tạo ca thi "${res.shift.title}" ở trạng thái Phòng chờ (PIN ${res.shift.roomPin}).`,
                          en: `Created shift "${res.shift.title}" in Waiting Lobby status (PIN ${res.shift.roomPin}).`,
                          zh: `已创建场次“${res.shift.title}”，当前为候考状态 (PIN ${res.shift.roomPin})。`,
                        }),
                      );
                    }}
                    className="h-9 px-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1.5"
                  >
                    <Plus className="w-3.5 h-3.5" />{' '}
                    {tx({ vi: 'Tạo Ca thi mới', en: 'New Shift', zh: '新建场次' })}
                  </button>
                </div>
              </div>

              {courseShifts.length === 0 ? (
                <div className="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-4 text-xs text-ink-600 flex flex-wrap items-center justify-between gap-2">
                  <span>
                    {tx({
                      vi: 'Chưa có Ca thi nào cho học phần này (',
                      en: 'No exam shifts yet for this course (',
                      zh: '该课程暂无考试场次（',
                    })}
                    <strong>
                      {tx({
                        vi: 'Đề thi gốc ở Tab 3 vẫn được giữ nguyên',
                        en: 'The base exam in Tab 3 remains intact',
                        zh: '第 3 标签页中的原试卷保持不变',
                      })}
                    </strong>
                    {tx({
                      vi: '). Bấm ',
                      en: '). Click ',
                      zh: '）。点击 ',
                    })}
                    <strong>
                      {tx({ vi: '+ Tạo Ca thi mới', en: '+ New Shift', zh: '+ 新建场次' })}
                    </strong>{' '}
                    {tx({
                      vi: 'để mở phòng thi cho sinh viên.',
                      en: 'to open an exam room for students.',
                      zh: '为学生开启考场。',
                    })}
                  </span>
                </div>
              ) : (
              <div className="flex flex-wrap gap-2">
                {courseShifts.map((sh) => {
                  const active = selectedShift ? sh.id === selectedShift.id : false;
                  const rosterCount = sh.rosterEntries?.length ?? 0;
                  return (
                    <div
                      key={sh.id}
                      className={`inline-flex items-stretch rounded-xl border transition overflow-hidden ${
                        active
                          ? 'bg-brand-600 text-white border-brand-600 shadow-xs'
                          : 'bg-slate-50 text-ink-800 border-slate-200 hover:border-brand-300'
                      }`}
                    >
                      <button
                        type="button"
                        onClick={() => setSelectedShiftId(sh.id)}
                        className="px-3 py-2 text-left text-xs"
                      >
                        <div className="font-bold flex items-center gap-1.5">
                          <span>{sh.title}</span>
                          <span
                            className={`px-1.5 py-0.5 rounded text-[10px] font-bold ${
                              active
                                ? 'bg-white/20 text-white'
                                : sh.status === 'OPEN'
                                  ? 'bg-support-100 text-support-700'
                                  : sh.status === 'WAITING'
                                    ? 'bg-indigo-100 text-indigo-700'
                                    : sh.status === 'CLOSED'
                                      ? 'bg-slate-200 text-ink-600'
                                      : 'bg-amber-100 text-amber-800'
                            }`}
                          >
                            {sh.status === 'OPEN'
                              ? tx({ vi: 'ĐANG THI', en: 'LIVE', zh: '进行中' })
                              : sh.status === 'WAITING'
                                ? tx({ vi: 'PHÒNG CHỜ', en: 'LOBBY', zh: '候考中' })
                                : sh.status === 'CLOSED'
                                  ? tx({ vi: 'ĐÓNG', en: 'CLOSED', zh: '已关闭' })
                                  : tx({ vi: 'NHÁP', en: 'DRAFT', zh: '草稿' })}
                          </span>
                        </div>
                        <div className={`text-[11px] mt-0.5 font-mono ${active ? 'text-brand-100' : 'text-ink-500'}`}>
                          PIN {sh.roomPin} •{' '}
                          {rosterCount > 0
                            ? `${rosterCount} ${tx({ vi: 'SV', en: 'students', zh: '名学生' })}`
                            : tx({ vi: 'Chưa import DS', en: 'No roster', zh: '未导入名单' })}
                        </div>
                      </button>
                      <button
                        type="button"
                        title={tx({
                          vi: `Xóa ca thi "${sh.title}" (PIN ${sh.roomPin}) — giữ nguyên Đề thi gốc`,
                          en: `Delete shift "${sh.title}" (PIN ${sh.roomPin}) — keeps base exam`,
                          zh: `删除场次“${sh.title}” (PIN ${sh.roomPin}) — 保留原试卷`,
                        })}
                        aria-label={tx({
                          vi: `Xóa ca thi ${sh.title}`,
                          en: `Delete shift ${sh.title}`,
                          zh: `删除场次 ${sh.title}`,
                        })}
                        onClick={(e) => {
                          e.stopPropagation();
                          if (!requireOfficialOrPrompt()) return;
                          if (
                            !window.confirm(
                              tx({
                                vi: `Xóa ca thi "${sh.title}" (PIN ${sh.roomPin}) và bài làm của ca này? (Đề thi gốc vẫn được giữ nguyên)`,
                                en: `Delete shift "${sh.title}" (PIN ${sh.roomPin}) and its student attempts? (The base exam will be preserved)`,
                                zh: `确定删除场次“${sh.title}” (PIN ${sh.roomPin}) 及其考生答卷吗？（原试卷将保留）`,
                              }),
                            )
                          )
                            return;
                          void deleteShift(sh.id).then((res) => {
                            if (!res.ok) {
                              showToast(
                                res.error ||
                                  tx({
                                    vi: 'Không thể xóa ca thi.',
                                    en: 'Unable to delete shift.',
                                    zh: '无法删除场次。',
                                  }),
                              );
                            } else {
                              showToast(
                                tx({
                                  vi: `Đã xóa ca thi "${sh.title}" (Đề thi gốc vẫn còn nguyên).`,
                                  en: `Deleted shift "${sh.title}" (base exam preserved).`,
                                  zh: `已删除场次“${sh.title}”（原试卷保持不变）。`,
                                }),
                              );
                            }
                          });
                        }}
                        className={`px-2 flex items-center justify-center border-l transition ${
                          active
                            ? 'border-white/20 text-white/80 hover:bg-rose-600 hover:text-white'
                            : 'border-slate-200 text-ink-400 hover:bg-rose-50 hover:text-rose-600'
                        }`}
                      >
                        <Trash2 className="w-3.5 h-3.5" />
                      </button>
                    </div>
                  );
                })}
              </div>
              )}
            </div>

            {selectedShift && shiftScopedExam && (
            <div data-tour="live-proctor-table">
            <Suspense
              fallback={
                <div className="p-6 text-center text-xs text-ink-500">
                  {tx({
                    vi: 'Đang tải bảng giám sát thí sinh...',
                    en: 'Loading live proctoring table...',
                    zh: '正在加载实时监考列表...',
                  })}
                </div>
              }
            >
            <LiveProctorTable
            exam={shiftScopedExam}
            attempts={shiftScopedAttempts}
            onProctorDecision={(id, dec, sec) => {
              proctorDecision(id, dec, sec);
              showToast(
                dec === 'REJECT'
                  ? tx({
                      vi: 'Đã thu bài thí sinh và gửi Email kết quả.',
                      en: 'Collected candidate submission and sent score email.',
                      zh: '已强制收卷并发送成绩邮件。',
                    })
                  : tx({
                      vi: 'Đã chấp nhận mở khóa cho sinh viên tiếp tục thi!',
                      en: 'Approved unlock — student may resume the exam!',
                      zh: '已同意解锁，学生可继续答题！',
                    }),
              );
            }}
            onResetDevice={(id) => {
              resetAttemptDevice(id);
              showToast(
                tx({
                  vi: 'Đã giải phóng Device Lock — sinh viên có thể đăng nhập từ máy mới.',
                  en: 'Device Lock released — student can sign in from a new device.',
                  zh: '已解除设备锁定 — 学生可更换新设备登录继续答题。',
                }),
              );
            }}
            onAddBonusTime={(id, sec) => {
              addBonusTimeToAttempt(id, sec);
              showToast(
                tx({
                  vi: `Đã cộng thêm +${sec} giây cho thí sinh.`,
                  en: `Added +${sec}s bonus time for the student.`,
                  zh: `已为该考生加时 +${sec} 秒。`,
                }),
              );
            }}
            onCloseExamAndSweep={(eid) => {
              const res = closeExamAndSweep(eid, selectedShift.id);
              showToast(
                isDemoMode
                  ? tx({
                      vi: `Đã đóng ca thi Demo & thu tự động ${res.sweptCount} bài còn treo (Chế độ Demo: không gửi email thực tế).`,
                      en: `Closed Demo shift & auto-collected ${res.sweptCount} pending submissions (Demo Mode: no real email sent).`,
                      zh: `已关闭演示场次并自动回收 ${res.sweptCount} 份未交答卷（演示模式：不发送真实邮件）。`,
                    })
                  : tx({
                      vi: `Đã đóng ca thi, thu tự động ${res.sweptCount} bài còn treo & xuất Email tổng hợp cho ${shiftScopedExam.instructorEmail}`,
                      en: `Closed shift, auto-collected ${res.sweptCount} pending submissions & sent summary email to ${shiftScopedExam.instructorEmail}`,
                      zh: `已关闭场次，自动回收 ${res.sweptCount} 份未交答卷并发送汇总邮件至 ${shiftScopedExam.instructorEmail}`,
                    }),
              );
            }}
            onOpenEssayReview={(attId) => setEssayModalAttemptId(attId)}
            onResendEmail={(attId, newMail) => {
              resendStudentScoreEmail(attId, newMail);
              showToast(
                isDemoMode
                  ? tx({
                      vi: 'Đã cập nhật thông tin trên giao diện Demo (Chế độ Demo: không gửi email thực tế).',
                      en: 'Updated info in Demo UI (Demo Mode: no real email sent).',
                      zh: '已在演示界面更新信息（演示模式：不发送真实邮件）。',
                    })
                  : tx({
                      vi: 'Đã cập nhật & gửi lại Email điểm cho sinh viên.',
                      en: 'Updated & resent score email to student.',
                      zh: '已更新信息并重发成绩邮件给学生。',
                    }),
              );
            }}
            onUpdateRoster={(_eid, entries) => {
              if (!requireOfficialOrPrompt() || !selectedShift) return;
              void upsertShift({
                ...selectedShift,
                rosterEntries: entries,
                rosterWhitelist: entries.map((item) => item.studentCode),
                requiresRosterVerification: entries.length > 0,
              });
              showToast(
                entries.length > 0
                  ? tx({
                      vi: `Đã cập nhật danh sách ${entries.length} sinh viên cho ca thi.`,
                      en: `Updated roster with ${entries.length} students for this shift.`,
                      zh: `已为本场次更新 ${entries.length} 名学生名单。`,
                    })
                  : tx({
                      vi: 'Đã xóa danh sách sinh viên của ca thi.',
                      en: 'Cleared student roster for this shift.',
                      zh: '已清空本场次学生名单。',
                    }),
              );
            }}
            onChangeExamStatus={(nextStatus) => {
              if (!selectedShift) return;
              void upsertShift({ ...selectedShift, status: nextStatus });
              showToast(
                nextStatus === 'OPEN'
                  ? tx({
                      vi: `Đã phát đề & bắt đầu tính giờ đồng loạt cho ${shiftScopedAttempts.length} thí sinh (${selectedShift.title})!`,
                      en: `Released exam & started timer for ${shiftScopedAttempts.length} candidates (${selectedShift.title})!`,
                      zh: `已为 ${shiftScopedAttempts.length} 名考生同步发卷并开始计时 (${selectedShift.title})！`,
                    })
                  : tx({
                      vi: `Đã bật Phòng chờ Điểm danh cho "${selectedShift.title}" (PIN ${selectedShift.roomPin}).`,
                      en: `Enabled Waiting Lobby for "${selectedShift.title}" (PIN ${selectedShift.roomPin}).`,
                      zh: `已开启“${selectedShift.title}”的签到候考室 (PIN ${selectedShift.roomPin})。`,
                    }),
              );
            }}
          />
            </Suspense>
            </div>
            )}
          </div>
        )}

        {/* TAB 3: EXAM CREATION, ALLOCATION MATRIX & ROOM SETTINGS */}
        {activeTab === 'EXAMS' && (
          <div className="space-y-4">
            <div className="bg-white rounded-2xl border border-slate-200 shadow-2xs p-4 flex flex-wrap items-center justify-between gap-2.5">
              <div>
                <h2 className="text-sm font-extrabold text-ink-900">
                  {tx({
                    vi: `Quản lý Đề thi & Ca thi (${exams.length})`,
                    en: `Exam & Shift Manager (${exams.length})`,
                    zh: `试卷与场次管理 (${exams.length})`,
                  })}
                </h2>
                <p className="text-[11px] text-ink-500">
                  {tx({
                    vi: 'Tạo đề theo học phần, cấu hình ma trận phân bổ Chương và thông số phòng thi.',
                    en: 'Create exams by course, configure chapter allocation matrix and exam room settings.',
                    zh: '按课程创建试卷，配置章节抽题矩阵及考场安全参数。',
                  })}
                </p>
              </div>
              <div className="flex flex-wrap items-center gap-2">
                <button
                  type="button"
                  data-tour="exams-btn-create"
                  disabled={loadGuard.isFeatureLocked('CREATE_EXAM')}
                  title={
                    loadGuard.isFeatureLocked('CREATE_EXAM')
                      ? tx({
                          vi: `Hệ thống đang tải cao (${loadGuard.status.loadPercent}%). Vui lòng đợi ${loadGuard.countdownSec || 30}s để giảm tải.`,
                          en: `System load is high (${loadGuard.status.loadPercent}%). Please wait ${loadGuard.countdownSec || 30}s.`,
                          zh: `系统当前负载较高 (${loadGuard.status.loadPercent}%)。请等待 ${loadGuard.countdownSec || 30} 秒后再试。`,
                        })
                      : undefined
                  }
                  onClick={() => {
                    if (loadGuard.isFeatureLocked('CREATE_EXAM')) {
                      showToast(
                        tx({
                          vi: `Hệ thống đang tải cao (${loadGuard.status.loadPercent}%). Vui lòng đợi khoảng ${loadGuard.countdownSec || 30} giây để giảm tải rồi tạo đề mới.`,
                          en: `System load is high (${loadGuard.status.loadPercent}%). Please wait about ${loadGuard.countdownSec || 30} seconds before creating a new exam.`,
                          zh: `系统当前负载较高 (${loadGuard.status.loadPercent}%)。请等待约 ${loadGuard.countdownSec || 30} 秒后再创建新试卷。`,
                        }),
                      );
                      return;
                    }
                    if (!requireOfficialOrPrompt()) return;
                    setNewExamCourseId(selectedCourse?.id || selectedExam?.courseId || courses[0]?.id || '');
                    setNewExamPin(String(Math.floor(100000 + Math.random() * 900000)));
                    setNewExamTitle('');
                    setModalCourseOpen(courses.length === 0);
                    setCreateExamModalOpen(true);
                  }}
                  className="h-9 px-3 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-xs font-bold flex items-center gap-1.5"
                >
                  <Plus className="w-3.5 h-3.5" />{' '}
                  {tx({
                    vi: 'Tạo Đề thi mới',
                    en: 'Create New Exam',
                    zh: '新建试卷',
                  })}
                  <InfoHint
                    title={tx({
                      vi: 'Tạo Đề thi mới',
                      en: 'Create New Exam',
                      zh: '新建试卷',
                    })}
                    text={tx({
                      vi: '• Tạo một phòng thi hoàn toàn mới cho Học phần đang chọn.\n• Hệ thống tự cấp Mã PIN 6 số ngẫu nhiên; thầy/cô có thể tự đổi lại số dễ nhớ (ví dụ: 202601) ở bảng cài đặt bên dưới.',
                      en: '• Create a brand new exam room for the selected Course.\n• A random 6-digit PIN is generated automatically; you can customize it to an easy-to-remember number (e.g., 202601) below.',
                      zh: '• 为所选课程创建一个全新考场。\n• 系统将自动生成 6 位随机 PIN 码；您也可以在下方设置面板中将其修改为易记数字（如 202601）。',
                    })}
                  />
                </button>
                <button
                  type="button"
                  data-tour="exams-btn-new-shift"
                  disabled={!selectedExam}
                  onClick={async () => {
                    if (!requireOfficialOrPrompt() || !selectedExam) return;
                    const sameExamShifts = shifts.filter((s) => s.examId === selectedExam.id).length;
                    const defaultName = `${selectedExam.title.replace(/\s*[—-]\s*(Ca|Shift|场次).*$/i, '')} — ${tx({ vi: 'Ca', en: 'Shift', zh: '场次' })} ${sameExamShifts + 1}`;
                    const entered = window.prompt(
                      tx({
                        vi: 'Nhập tên Ca thi mới mở từ Đề thi này:',
                        en: 'Enter name for the new Shift created from this Exam:',
                        zh: '请输入基于此试卷开启的新场次名称：',
                      }),
                      defaultName,
                    );
                    if (entered === null) return;
                    const res = await createShiftForExam(selectedExam.id, entered.trim() || defaultName, 'OPEN');
                    if (!res.shift) {
                      showToast(
                        res.error ||
                          tx({
                            vi: 'Không thể mở ca thi mới.',
                            en: 'Unable to open new shift.',
                            zh: '无法开启新场次。',
                          }),
                      );
                      return;
                    }
                    setSelectedCourseId(selectedExam.courseId);
                    setSelectedShiftId(res.shift.id);
                    setActiveTab('LIVE');
                    showToast(
                      tx({
                        vi: `Đã mở ca thi "${res.shift.title}" (PIN ${res.shift.roomPin}).`,
                        en: `Opened shift "${res.shift.title}" (PIN ${res.shift.roomPin}).`,
                        zh: `已开启场次“${res.shift.title}” (PIN ${res.shift.roomPin})。`,
                      }),
                    );
                  }}
                  className="h-9 px-3 rounded-xl bg-support-600 hover:bg-support-700 text-white text-xs font-bold flex items-center gap-1.5 disabled:opacity-40"
                >
                  <Plus className="w-3.5 h-3.5" />{' '}
                  {tx({
                    vi: 'Mở Ca thi mới',
                    en: 'Open New Shift',
                    zh: '开启新场次',
                  })}
                </button>
                <button
                  type="button"
                  data-tour="exams-btn-clone"
                  disabled={!selectedExam}
                  onClick={async () => {
                    if (!requireOfficialOrPrompt() || !selectedExam) return;
                    const res = await cloneExam(selectedExam.id);
                    if (!res.exam) {
                      showToast(
                        res.error ||
                          tx({
                            vi: 'Không thể nhân bản ca thi lên máy chủ.',
                            en: 'Unable to clone exam on server.',
                            zh: '无法在服务器上复制试卷。',
                          }),
                      );
                      return;
                    }
                    setSelectedCourseId(res.exam.courseId);
                    setSelectedExamId(res.exam.id);
                    showToast(
                      tx({
                        vi: `Đã nhân bản ca thi với PIN mới: ${res.exam.roomPin}`,
                        en: `Cloned exam with new PIN: ${res.exam.roomPin}`,
                        zh: `已复制试卷，新 PIN 码：${res.exam.roomPin}`,
                      }),
                    );
                  }}
                  className="h-9 px-3 rounded-xl border border-slate-200 bg-white text-ink-700 text-xs font-bold flex items-center gap-1.5 hover:border-brand-300 disabled:opacity-40"
                >
                  <Copy className="w-3.5 h-3.5" />{' '}
                  {tx({
                    vi: 'Nhân bản đề',
                    en: 'Clone Exam',
                    zh: '复制试卷',
                  })}
                  <InfoHint
                    title={tx({
                      vi: 'Nhân bản đề cho lớp / ca thi khác',
                      en: 'Clone exam for another class / shift',
                      zh: '为其他班级/场次复制试卷',
                    })}
                    text={tx({
                      vi: '• Sao chép y hệt cấu trúc Ma trận Chương và toàn bộ cài đặt bảo mật sang một Ca thi mới.\n• Ca thi mới sẽ tự động có Mã PIN 6 số mới và danh sách sinh viên trống để không bị lẫn bài làm của lớp trước.',
                      en: '• Copies the exact Chapter Matrix and security settings into a new Exam.\n• The cloned exam gets a fresh 6-digit PIN and an empty student roster so prior attempts stay separate.',
                      zh: '• 完整复制章节组卷矩阵及全部安全设置到新试卷。\n• 新试卷将自动分配新的 6 位 PIN 码并清空学生名单，避免与之前班级混淆。',
                    })}
                  />
                </button>
                <button
                  type="button"
                  data-tour="exams-btn-preview"
                  disabled={!selectedExam}
                  onClick={() => setPreviewOpen(true)}
                  className="h-9 px-3 rounded-xl border border-brand-200 bg-brand-50 text-brand-700 text-xs font-bold flex items-center gap-1.5 disabled:opacity-40"
                >
                  <Eye className="w-3.5 h-3.5" />{' '}
                  {tx({
                    vi: 'Preview Mobile',
                    en: 'Mobile Preview',
                    zh: '手机预览',
                  })}
                  <InfoHint
                    title={tx({
                      vi: 'Xem thử đề thi trên màn hình Điện thoại',
                      en: 'Preview exam on a mobile screen',
                      zh: '在手机屏幕上预览试卷',
                    })}
                    text={tx({
                      vi: '• Mở màn hình mô phỏng để thầy/cô xem trước đề thi thực tế trông như thế nào trên điện thoại sinh viên.\n• Có thể gõ thử các MSSV khác nhau để kiểm tra biến số động {a}, {b} có nhảy số đúng chưa.',
                      en: '• Opens a simulator showing how the exam appears on a student phone.\n• Enter different Student IDs to verify dynamic variables {a}, {b} generate properly.',
                      zh: '• 打开模拟界面预览学生在手机端看到的真实试卷效果。\n• 可输入不同学号测试动态变量 {a}、{b} 的随机数值生成是否正确。',
                    })}
                  />
                </button>
                <button
                  type="button"
                  data-tour="exams-btn-paper"
                  disabled={!selectedExam}
                  onClick={() => setPaperExportOpen(true)}
                  className="h-9 px-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700 text-xs font-bold flex items-center gap-1.5 hover:border-emerald-300 disabled:opacity-40"
                >
                  <Printer className="w-3.5 h-3.5" />{' '}
                  {tx({
                    vi: 'Xuất Đề Giấy (.docx)',
                    en: 'Export Paper Exam (.docx)',
                    zh: '导出纸质试卷 (.docx)',
                  })}
                  <InfoHint
                    title={tx({
                      vi: 'Trộn & Xuất Đề Thi Giấy Đa Mã (.docx)',
                      en: 'Shuffle & Export Multi-Code Paper Exams (.docx)',
                      zh: '乱序导出多套纸质试卷 (.docx)',
                    })}
                    text={tx({
                      vi: '• Trộn tự động 2–8 mã đề thi giấy (101, 102, 103, 104...) từ ngân hàng câu hỏi & ma trận chương.\n• Kèm trang Bảng Đáp Án Tổng Hợp và Phiếu tô trắc nghiệm OMR chuẩn A4/A5 có 4 ô định vị góc + QR.',
                      en: '• Automatically shuffles 2–8 paper exam versions (101, 102, 103, 104...) from the question bank & matrix.\n• Includes an Answer Key summary and A4/A5 OMR bubble sheet with corner markers & QR code.',
                      zh: '• 基于题库与章节矩阵自动生成 2–8 套乱序纸质试卷（101、102、103、104...）。\n• 附带总答案表以及带四角定位块和二维码的标准 A4/A5 OMR 答题卡。',
                    })}
                  />
                </button>
                <button
                  type="button"
                  disabled={!selectedExam}
                  onClick={() => setOmrScannerOpen(true)}
                  className="h-9 px-3 rounded-xl border border-indigo-200 bg-indigo-50 text-indigo-700 text-xs font-bold flex items-center gap-1.5 hover:border-indigo-300 disabled:opacity-40"
                >
                  <QrCode className="w-3.5 h-3.5" />{' '}
                  {tx({
                    vi: 'Chấm Phiếu OMR (Camera)',
                    en: 'Scan OMR Sheet (Camera)',
                    zh: '摄像头扫描 OMR 阅卷',
                  })}
                  <InfoHint
                    title={tx({
                      vi: 'Chấm phiếu trắc nghiệm giấy bằng Camera',
                      en: 'Grade paper OMR bubble sheets via Camera',
                      zh: '使用摄像头批改纸质 OMR 答题卡',
                    })}
                    text={tx({
                      vi: '• Dùng camera laptop hoặc điện thoại quét trực tiếp phiếu tô OMR do hệ thống xuất ra.\n• Tự động nhận diện 4 ô định vị góc, mã đề, MSSV và chấm điểm tức thì vào bảng điểm ca thi.',
                      en: '• Use your laptop or phone camera to scan printed OMR bubble sheets exported by this system.\n• Automatically detects 4 corner markers, exam code, Student ID, and records scores instantly.',
                      zh: '• 使用笔记本或手机摄像头直接扫描系统导出的 OMR 答题卡。\n• 自动识别四角定位块、试卷代码和学号，并实时批改录入场次成绩单。',
                    })}
                  />
                </button>
                <button
                  type="button"
                  disabled={!selectedExam}
                  onClick={() => {
                    if (!selectedExam) return;
                    setGameModalConfig({
                      title: `Live Game: ${selectedExam.title}`,
                      courseId: selectedExam.courseId,
                      questions: courseQuestions,
                    });
                  }}
                  className="h-9 px-3 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-sm disabled:opacity-40"
                >
                  <Gamepad2 className="w-3.5 h-3.5" />{' '}
                  {tx({
                    vi: 'Mở Live Game (Kahoot)',
                    en: 'Launch Live Game (Kahoot)',
                    zh: '开启课堂互动游戏 (Kahoot)',
                  })}
                  <InfoHint
                    title={tx({
                      vi: 'Đưa đề thi sang đấu trường Kahoot Live',
                      en: 'Send exam questions to Kahoot Live Arena',
                      zh: '将试卷题目导入 Kahoot 实时竞赛',
                    })}
                    text={tx({
                      vi: '• Bốc nhanh câu hỏi của đề thi hiện tại sang Tab 7 (Live Game) để tổ chức thi đua trực tiếp trên lớp.\n• Sinh viên dùng điện thoại vào /play nhập mã PIN để trả lời nhanh và xếp hạng.',
                      en: '• Quickly import questions from the current exam into Tab 7 (Live Game) for classroom competition.\n• Students open /play on their phones and enter the PIN to answer and rank live.',
                      zh: '• 快速将当前试卷题目导入第 7 标签页（课堂互动游戏）开展现场竞答。\n• 学生用手机访问 /play 输入 PIN 码即可快速抢答并实时排名。',
                    })}
                  />
                </button>
                {selectedExam && (
                  <button
                    type="button"
                    onClick={() => {
                      if (!requireOfficialOrPrompt()) return;
                      if (
                        !window.confirm(
                          tx({
                            vi: `Xóa đề thi "${selectedExam.title}" (PIN ${selectedExam.roomPin})?`,
                            en: `Delete exam "${selectedExam.title}" (PIN ${selectedExam.roomPin})?`,
                            zh: `确定删除试卷“${selectedExam.title}” (PIN ${selectedExam.roomPin}) 吗？`,
                          }),
                        )
                      )
                        return;
                      void deleteExam(selectedExam.id).then((res) => {
                        if (!res.ok) {
                          showToast(
                            res.error ||
                              tx({
                                vi: 'Không thể xóa đề thi.',
                                en: 'Unable to delete exam.',
                                zh: '无法删除试卷。',
                              }),
                          );
                        } else {
                          showToast(
                            tx({
                              vi: 'Đã xóa đề thi.',
                              en: 'Exam deleted.',
                              zh: '已删除试卷。',
                            }),
                          );
                        }
                      });
                    }}
                    className="h-9 px-3 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-xs font-bold flex items-center gap-1.5 hover:bg-rose-100"
                  >
                    <Trash2 className="w-3.5 h-3.5" />{' '}
                    {tx({ vi: 'Xóa đề', en: 'Delete Exam', zh: '删除试卷' })}
                  </button>
                )}
              </div>
            </div>

            {!selectedExam ? (
              <div className="bg-white rounded-2xl border border-slate-200 p-8 text-center space-y-3">
                <p className="text-sm font-bold text-ink-800">
                  {tx({
                    vi: 'Chưa có đề thi nào',
                    en: 'No exams yet',
                    zh: '暂无试卷',
                  })}
                </p>
                <p className="text-xs text-ink-500">
                  {tx({
                    vi: 'Bấm nút ',
                    en: 'Click ',
                    zh: '点击上方的 ',
                  })}
                  <strong>
                    {tx({
                      vi: '+ Tạo Đề thi mới',
                      en: '+ Create New Exam',
                      zh: '+ 新建试卷',
                    })}
                  </strong>{' '}
                  {tx({
                    vi: 'ở trên để tạo đề thi đầu tiên cho học phần của bạn.',
                    en: 'above to create the first exam for your course.',
                    zh: '按钮，为您的课程创建第一份试卷。',
                  })}
                </p>
              </div>
            ) : (
              <div className="grid grid-cols-1 lg:grid-cols-12 gap-5">
                {/* Left: Exam Matrix */}
                <div className="lg:col-span-5" data-tour="exams-matrix-card">
                  <div className="bg-white rounded-2xl border border-slate-200 shadow-card p-5 space-y-4 text-xs">
                    <div className="flex items-center justify-between">
                      <h2 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
                        <Layers className="w-4 h-4 text-brand-600" />
                        <span>
                          {tx({
                            vi: 'Ma trận Phân bổ Câu hỏi theo Chương',
                            en: 'Chapter Question Allocation Matrix',
                            zh: '按章节题目分配矩阵',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Ma trận rút đề tự động cho từng sinh viên',
                            en: 'Automatic per-student question draw matrix',
                            zh: '面向每位学生的自动抽题矩阵',
                          })}
                          text={tx({
                            vi: '• Giúp đề thi phủ đều kiến thức các chương và hạn chế quay cóp.\n• Mỗi sinh viên khi vào thi sẽ được bốc ngẫu nhiên đúng số câu đã cài ở mỗi chương (tự động cân bằng tỷ lệ câu Dễ - Trung bình - Khó).\n• Nếu đặt "Số câu bốc" = 0, chương đó sẽ không xuất hiện trong đề thi này.',
                            en: '• Ensures balanced topic coverage across chapters and deters cheating.\n• Each student receives the configured number of random questions per chapter (balancing Easy - Medium - Hard).\n• Setting "Draw count" = 0 excludes that chapter from this exam.',
                            zh: '• 确保试卷覆盖各章知识点并有效防作弊。\n• 每位学生进入考场时将按各章设定题数随机抽题（并自动平衡易/中/难比例）。\n• 若将“抽取题数”设为 0，则本试卷不包含该章节。',
                          })}
                        />
                      </h2>
                      <span className="font-mono font-bold text-support-700 bg-support-50 px-2.5 py-1 rounded-full">
                        {totalMatrixQuestions}{' '}
                        {tx({ vi: 'câu', en: 'qs', zh: '题' })} • {totalMatrixPoints.toFixed(1)}
                        {tx({ vi: 'đ', en: 'pts', zh: '分' })}
                      </span>
                    </div>

                    <div className="space-y-2.5">
                      {chapterGroups.length === 0 ? (
                        <div className="p-4 rounded-xl bg-slate-50 border border-dashed border-slate-200 text-center space-y-2">
                          <p className="text-ink-600">
                            {tx({ vi: 'Học phần ', en: 'Course ', zh: '课程 ' })}
                            <strong>{selectedCourse?.code}</strong>{' '}
                            {tx({
                              vi: 'chưa có câu hỏi nào trong ngân hàng.',
                              en: 'has no questions in the bank yet.',
                              zh: '题库中暂无题目。',
                            })}
                          </p>
                          <button
                            type="button"
                            onClick={() => setActiveTab('BANK')}
                            className="px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold"
                          >
                            {tx({
                              vi: 'Sang tab Ngân hàng câu hỏi',
                              en: 'Go to Question Bank tab',
                              zh: '前往题库管理标签页',
                            })}
                          </button>
                        </div>
                      ) : (
                        chapterGroups.map(([chapterName, qs]) => {
                    const rule = selectedExam.chapterMatrix.find(
                      (r) => r.chapterCategory === chapterName,
                    );
                    const qCount = rule?.questionCount ?? 0;
                    const reqEasy = rule?.easyCount ?? 0;
                    const reqMed = rule?.mediumCount ?? 0;
                    const reqHard = rule?.hardCount ?? 0;
                    const easyInPool = qs.filter((q) => q.difficulty === 'EASY').length;
                    const medInPool = qs.filter((q) => q.difficulty === 'MEDIUM').length;
                    const hardInPool = qs.filter(
                      (q) => q.difficulty !== 'EASY' && q.difficulty !== 'MEDIUM',
                    ).length;
                    const slotPts = rule?.pointsPerQuestion ?? 1;
                    const shortfall =
                      qCount > qs.length ||
                      reqEasy > easyInPool ||
                      reqMed > medInPool ||
                      reqHard > hardInPool;
                    const pct =
                      totalMatrixQuestions > 0
                        ? Math.round((qCount / totalMatrixQuestions) * 100)
                        : 0;

                    return (
                      <div
                        key={chapterName}
                        className={`p-3 rounded-xl border space-y-2 ${
                          shortfall
                            ? 'bg-rose-50 border-rose-300'
                            : 'bg-slate-50 border-slate-200'
                        }`}
                      >
                        <div className="flex items-center justify-between gap-2">
                          <span className="font-bold text-ink-900 truncate">
                            {chapterName}
                          </span>
                          <span className="font-mono text-[11px] text-ink-500 shrink-0">
                            {tx({ vi: 'Kho:', en: 'Pool:', zh: '题库：' })} {qs.length}{' '}
                            {tx({ vi: 'câu', en: 'qs', zh: '题' })} ({pct}%)
                          </span>
                        </div>
                        <div className="text-[10px] text-ink-500 font-mono">
                          {tx({
                            vi: `Phân bổ kho — Dễ: ${easyInPool} • TB: ${medInPool} • Khó: ${hardInPool}`,
                            en: `Pool mix — Easy: ${easyInPool} • Med: ${medInPool} • Hard: ${hardInPool}`,
                            zh: `题库分布 — 易: ${easyInPool} • 中: ${medInPool} • 难: ${hardInPool}`,
                          })}
                        </div>
                        <div className="grid grid-cols-2 gap-2">
                          <label className="flex items-center justify-between gap-1 bg-white px-2.5 py-1.5 rounded-lg border">
                            <span className="inline-flex items-center gap-1">
                              <span>
                                {tx({ vi: 'Số câu bốc', en: 'Draw count', zh: '抽取题数' })}
                              </span>
                              <InfoHint
                                title={tx({
                                  vi: 'Số câu lấy ra từ chương này',
                                  en: 'Number of questions drawn from this chapter',
                                  zh: '从本章抽取的题目数量',
                                })}
                                text={tx({
                                  vi: '• Số lượng câu hỏi của chương này sẽ bốc cho MỖI sinh viên (không được vượt quá tổng số câu đang có trong kho).\n• Đặt 0 nếu không muốn thi chương này.',
                                  en: '• Number of questions from this chapter drawn for EACH student (cannot exceed available pool count).\n• Set 0 to exclude this chapter.',
                                  zh: '• 为每位学生从本章抽取的题数（不能超过题库现有总题数）。\n• 如不考查本章请设为 0。',
                                })}
                              />
                              <span>:</span>
                            </span>
                            <input
                              type="number"
                              min={0}
                              max={qs.length + 10}
                              value={qCount}
                              onChange={(e) =>
                                updateMatrixRule(chapterName, {
                                  questionCount: Math.max(0, Number(e.target.value)),
                                })
                              }
                              className="w-12 text-right font-mono font-bold outline-none"
                            />
                          </label>
                          <label className="flex items-center justify-between gap-1 bg-white px-2.5 py-1.5 rounded-lg border">
                            <span className="inline-flex items-center gap-1">
                              <span>
                                {tx({ vi: 'Điểm/câu', en: 'Pts/question', zh: '每题分值' })}
                              </span>
                              <InfoHint
                                title={tx({
                                  vi: 'Thang điểm mỗi câu trong chương',
                                  en: 'Points per question in this chapter',
                                  zh: '本章每道题目的分值',
                                })}
                                text={tx({
                                  vi: '• Điểm tính cho mỗi câu thuộc chương này (hệ thống tự quy đổi tổng điểm các chương sang thang 10 ở bảng điểm).\n• Riêng câu Tự luận ngắn vẫn giữ điểm chi tiết theo Rubric đã soạn.',
                                  en: '• Points assigned to each question in this chapter (total exam score is normalized to a 10-point scale in the gradebook).\n• Short Essay questions retain detailed Rubric point weights.',
                                  zh: '• 本章每道题目的分值（成绩单中系统会自动将各章总分折算为 10 分制）。\n• 简答题仍保留所设评分标准的明细权重。',
                                })}
                              />
                              <span>:</span>
                            </span>
                            <input
                              type="number"
                              step="0.25"
                              min={0.25}
                              value={slotPts}
                              onChange={(e) =>
                                updateMatrixRule(chapterName, {
                                  pointsPerQuestion: Math.max(
                                    0.25,
                                    Number(e.target.value),
                                  ),
                                })
                              }
                              className="w-14 text-right font-mono font-bold outline-none"
                            />
                          </label>
                        </div>
                        <div className="grid grid-cols-3 gap-1.5 text-[11px]">
                          <label className="flex items-center justify-between gap-1 bg-white px-2 py-1 rounded-lg border border-emerald-200">
                            <span className="text-emerald-800 font-semibold">
                              {tx({ vi: 'Dễ:', en: 'Easy:', zh: '易：' })}
                            </span>
                            <input
                              type="number"
                              min={0}
                              max={easyInPool + 5}
                              value={reqEasy}
                              onChange={(e) => {
                                const nextE = Math.max(0, Number(e.target.value) || 0);
                                const sumDiff = nextE + reqMed + reqHard;
                                updateMatrixRule(chapterName, {
                                  easyCount: nextE,
                                  ...(sumDiff > 0 ? { questionCount: sumDiff } : {}),
                                });
                              }}
                              className="w-9 text-right font-mono font-bold outline-none"
                            />
                          </label>
                          <label className="flex items-center justify-between gap-1 bg-white px-2 py-1 rounded-lg border border-amber-200">
                            <span className="text-amber-800 font-semibold">
                              {tx({ vi: 'TB:', en: 'Med:', zh: '中：' })}
                            </span>
                            <input
                              type="number"
                              min={0}
                              max={medInPool + 5}
                              value={reqMed}
                              onChange={(e) => {
                                const nextM = Math.max(0, Number(e.target.value) || 0);
                                const sumDiff = reqEasy + nextM + reqHard;
                                updateMatrixRule(chapterName, {
                                  mediumCount: nextM,
                                  ...(sumDiff > 0 ? { questionCount: sumDiff } : {}),
                                });
                              }}
                              className="w-9 text-right font-mono font-bold outline-none"
                            />
                          </label>
                          <label className="flex items-center justify-between gap-1 bg-white px-2 py-1 rounded-lg border border-rose-200">
                            <span className="text-rose-800 font-semibold">
                              {tx({ vi: 'Khó:', en: 'Hard:', zh: '难：' })}
                            </span>
                            <input
                              type="number"
                              min={0}
                              max={hardInPool + 5}
                              value={reqHard}
                              onChange={(e) => {
                                const nextH = Math.max(0, Number(e.target.value) || 0);
                                const sumDiff = reqEasy + reqMed + nextH;
                                updateMatrixRule(chapterName, {
                                  hardCount: nextH,
                                  ...(sumDiff > 0 ? { questionCount: sumDiff } : {}),
                                });
                              }}
                              className="w-9 text-right font-mono font-bold outline-none"
                            />
                          </label>
                        </div>
                        {shortfall && (
                          <p className="text-[11px] text-rose-700 font-semibold">
                            {tx({
                              vi: 'Cảnh báo: Số câu bốc vượt quá số câu hiện có trong kho hoặc nhóm độ khó!',
                              en: 'Warning: Draw count exceeds available questions in the pool or difficulty bucket!',
                              zh: '警告：抽取题数超过了题库或对应难度分组的现有题数！',
                            })}
                          </p>
                        )}
                      </div>
                    );
                  })
                  )}
                </div>
                <div className="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                  <span className="text-[11px] text-ink-500">
                    {tx({
                      vi: 'Tự động đồng bộ khi sửa, bấm Lưu để xác nhận.',
                      en: 'Auto-syncs on change; click Save to confirm.',
                      zh: '修改时自动同步，点击保存即可确认。',
                    })}
                  </span>
                  <button
                    type="button"
                    data-tour="exams-btn-save-matrix"
                    disabled={savingExamConfig}
                    onClick={() => void handleExplicitSaveExam()}
                    className="h-9 px-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-xs disabled:opacity-50 shrink-0"
                  >
                    <Save className="w-3.5 h-3.5" />
                    <span>
                      {savingExamConfig
                        ? tx({ vi: 'Đang lưu...', en: 'Saving...', zh: '保存中...' })
                        : tx({ vi: 'Lưu Ma trận', en: 'Save Matrix', zh: '保存矩阵' })}
                    </span>
                  </button>
                </div>
              </div>
            </div>

            {/* Right: Exam Settings */}
            <div className="lg:col-span-7">
              <div className="bg-white rounded-2xl border border-slate-200 shadow-card p-5 space-y-4 text-xs">
                {/* Shuffle & Exam Policy */}
                <div className="space-y-3">
                  <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
                    <span>
                      {tx({
                        vi: 'Cấu hình Phòng thi & Bảo mật',
                        en: 'Exam Room & Security Settings',
                        zh: '考场与安全设置',
                      })}
                    </span>
                    <InfoHint
                      title={tx({
                        vi: 'Cài đặt chung cho phòng thi này',
                        en: 'General settings for this exam room',
                        zh: '本考场常规设置',
                      })}
                      text={tx({
                        vi: '• Thầy/cô có thể bấm chọn 1 trong 3 gói Cài đặt nhanh bên dưới, hoặc tự chỉnh các thông số cơ bản và nâng cao.\n• Các thay đổi sẽ đồng bộ tự động lên máy chủ, hoặc bấm "Lưu cấu hình ca thi" ở cuối khung để xác nhận lưu ngay.',
                        en: '• Choose one of the 3 quick presets below, or customize basic and advanced parameters manually.\n• Changes auto-sync to the server, or click "Save Exam Config" at the bottom to confirm immediately.',
                        zh: '• 您可点击下方 3 个快速预设方案之一，或手动调整基础与高级参数。\n• 更改会自动同步至服务器，也可点击底部的“保存考场配置”立即确认保存。',
                      })}
                    />
                  </h3>

                  {/* 1-Click Presets */}
                  <div data-tour="exams-presets-box" className="rounded-xl bg-slate-50 border border-slate-200 p-3 space-y-2">
                    <p className="text-[11px] font-bold text-ink-700">
                      {tx({
                        vi: 'Chọn nhanh chế độ mẫu (1 chạm — khuyên dùng cho Giảng viên):',
                        en: 'Quick mode presets (1-click — recommended for Instructors):',
                        zh: '快速模式预设（一键应用 — 推荐教师使用）：',
                      })}
                    </p>
                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-1.5">
                      <button
                        type="button"
                        onClick={() => {
                          saveExamSetting({
                            ...selectedExam,
                            shuffleMode: 'FULL_RANDOM',
                            shuffleQuestions: true,
                            shuffleOptions: true,
                            maxLeaveCount: 3,
                            maxAwaySeconds: 45,
                            canvasAntiOcr: false,
                            requireFullscreen: false,
                            oneWayMode: false,
                            allowReviewAfterSubmit: false,
                            emailDeliveryMode: 'IMMEDIATE',
                          });
                          showToast(
                            tx({
                              vi: 'Đã áp dụng gói "Kiểm tra chuẩn trên lớp".',
                              en: 'Applied "Standard Class Quiz" preset.',
                              zh: '已应用“课堂标准测验”预设。',
                            }),
                          );
                        }}
                        className="px-2.5 py-2 rounded-lg border border-brand-200 bg-white hover:bg-brand-50 text-left transition"
                      >
                        <div className="text-[11px] font-extrabold text-brand-700">
                          {tx({
                            vi: 'Kiểm tra chuẩn',
                            en: 'Standard Quiz',
                            zh: '标准测验',
                          })}
                        </div>
                        <div className="text-[10px] text-ink-500">
                          {tx({
                            vi: 'Trộn đề • Rời tối đa 3 lần',
                            en: 'Shuffled • Max 3 tab leaves',
                            zh: '题目乱序 • 最多切屏 3 次',
                          })}
                        </div>
                      </button>
                      <button
                        type="button"
                        onClick={() => {
                          saveExamSetting({
                            ...selectedExam,
                            shuffleMode: 'FULL_RANDOM+ESSAY_LAST',
                            shuffleQuestions: true,
                            shuffleOptions: true,
                            maxLeaveCount: 2,
                            maxAwaySeconds: 25,
                            canvasAntiOcr: true,
                            requireFullscreen: true,
                            oneWayMode: false,
                            allowReviewAfterSubmit: false,
                            emailDeliveryMode: 'DELAYED_BATCH',
                          });
                          showToast(
                            tx({
                              vi: 'Đã áp dụng gói "Thi nghiêm ngặt chống gian lận".',
                              en: 'Applied "Strict Anti-Cheat Exam" preset.',
                              zh: '已应用“严格防作弊考试”预设。',
                            }),
                          );
                        }}
                        className="px-2.5 py-2 rounded-lg border border-rose-200 bg-white hover:bg-rose-50 text-left transition"
                      >
                        <div className="text-[11px] font-extrabold text-rose-700">
                          {tx({
                            vi: 'Thi nghiêm ngặt',
                            en: 'Strict Exam',
                            zh: '严格监考',
                          })}
                        </div>
                        <div className="text-[10px] text-ink-500">
                          {tx({
                            vi: 'Chống OCR • Giữ điểm khi đóng ca',
                            en: 'Anti-OCR • Hold scores until closed',
                            zh: '防 OCR 截屏 • 结场统一发分',
                          })}
                        </div>
                      </button>
                      <button
                        type="button"
                        onClick={() => {
                          saveExamSetting({
                            ...selectedExam,
                            shuffleMode: 'BY_CHAPTER',
                            shuffleQuestions: true,
                            shuffleOptions: true,
                            maxLeaveCount: 10,
                            maxAwaySeconds: 300,
                            canvasAntiOcr: false,
                            requireFullscreen: false,
                            oneWayMode: false,
                            allowReviewAfterSubmit: true,
                            emailDeliveryMode: 'IMMEDIATE',
                          });
                          showToast(
                            tx({
                              vi: 'Đã áp dụng gói "Luyện tập / Ôn tập mở".',
                              en: 'Applied "Open Practice / Review" preset.',
                              zh: '已应用“开放练习 / 复习”预设。',
                            }),
                          );
                        }}
                        className="px-2.5 py-2 rounded-lg border border-support-200 bg-white hover:bg-support-50 text-left transition"
                      >
                        <div className="text-[11px] font-extrabold text-support-700">
                          {tx({
                            vi: 'Ôn tập / Luyện tập',
                            en: 'Practice / Review',
                            zh: '练习 / 复习',
                          })}
                        </div>
                        <div className="text-[10px] text-ink-500">
                          {tx({
                            vi: 'Thoải mái • Xem lại bài sau nộp',
                            en: 'Relaxed • Review after submit',
                            zh: '宽松模式 • 交卷后可回看',
                          })}
                        </div>
                      </button>
                    </div>
                  </div>

                  {/* Basic Always-Visible Settings (4 key controls) */}
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div data-tour="exams-pin-duration-box">
                      <label className="flex items-center gap-1.5 font-semibold mb-1">
                        <span>
                          {tx({
                            vi: 'Mã phòng thi (6 số)',
                            en: 'Room PIN (6 digits)',
                            zh: '考场 PIN 码（6 位数字）',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Mã phòng thi (PIN 6 số)',
                            en: 'Room PIN (6 digits)',
                            zh: '考场 PIN 码（6 位数字）',
                          })}
                          text={tx({
                            vi: '• Mã gồm 6 chữ số để thầy/cô đọc hoặc chiếu lên bảng.\n• Sinh viên mở trang chủ làm bài và nhập đúng 6 số này để vào phòng thi.',
                            en: '• 6-digit code to announce or project on the board.\n• Students enter these 6 digits on the home page to join the exam room.',
                            zh: '• 供教师口头播报或投影展示的 6 位数字代码。\n• 学生在首页输入该 6 位数字即可进入考场。',
                          })}
                        />
                      </label>
                      <input
                        type="text"
                        inputMode="numeric"
                        maxLength={6}
                        value={selectedExam.roomPin}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            roomPin: e.target.value.replace(/\D/g, '').slice(0, 6),
                          })
                        }
                        placeholder="101202"
                        className="w-full h-9 px-2.5 rounded-lg border border-slate-300 font-mono font-bold tracking-wider"
                      />
                    </div>
                    <div data-tour="exams-duration-box">
                      <label className="flex items-center gap-1.5 font-semibold mb-1">
                        <span>
                          {tx({
                            vi: 'Thời lượng làm bài (phút)',
                            en: 'Duration (minutes)',
                            zh: '考试时长（分钟）',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Tổng thời gian làm bài',
                            en: 'Total exam duration',
                            zh: '总答题时间',
                          })}
                          text={tx({
                            vi: '• Tổng số phút đồng hồ đếm ngược trên màn hình sinh viên.\n• Khi hết giờ, hệ thống sẽ tự động lưu hết đáp án đang chọn và thu bài ngay lập tức.',
                            en: '• Total countdown minutes displayed on the student screen.\n• When time expires, answers are auto-saved and submitted immediately.',
                            zh: '• 学生端倒计时显示的总分钟数。\n• 时间一到，系统将立即自动保存已选答案并收卷。',
                          })}
                        />
                      </label>
                      <input
                        type="number"
                        min={5}
                        max={240}
                        value={selectedExam.durationMinutes}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            durationMinutes: Math.max(5, Number(e.target.value) || 5),
                          })
                        }
                        className="w-full h-9 px-2.5 rounded-lg border border-slate-300 font-mono font-bold"
                      />
                    </div>
                    <div>
                      <label className="flex items-center gap-1.5 font-semibold mb-1">
                        <span>
                          {tx({
                            vi: 'Số lần rời màn hình tối đa',
                            en: 'Max screen leaves allowed',
                            zh: '最多允许离开屏幕次数',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Ngưỡng khóa theo Số lần chuyển tab / thoát trình duyệt',
                            en: 'Lock threshold by tab-switch / app-leave count',
                            zh: '按切屏/离开浏览器次数的锁定阈值',
                          })}
                          text={tx({
                            vi: '• Ví dụ đặt = 3: Sinh viên bấm sang app khác (Zalo, Chrome, Messenger...) tới lần thứ 4 sẽ bị hệ thống khóa màn hình thi lại.\n• Bài khóa sẽ báo đỏ lên Tab Giám sát để thầy/cô duyệt cho thi tiếp hoặc thu bài.',
                            en: '• Example = 3: If a student switches to another app on the 4th time, their exam screen locks.\n• Locked attempts alert red in Live Proctoring for your decision to unlock or collect.',
                            zh: '• 例如设为 3：当学生第 4 次切换到其他应用时，系统将锁定其答题屏幕。\n• 被锁考卷将在实时监考页标红提示，由教师决定解锁或收卷。',
                          })}
                        />
                      </label>
                      <input
                        type="number"
                        min={1}
                        max={20}
                        value={selectedExam.maxLeaveCount}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            maxLeaveCount: Math.max(1, Number(e.target.value) || 1),
                          })
                        }
                        className="w-full h-9 px-2.5 rounded-lg border border-slate-300 font-mono font-bold"
                      />
                    </div>
                    <div data-tour="exams-status-box">
                      <label className="flex items-center gap-1.5 font-semibold mb-1">
                        <span>
                          {tx({
                            vi: 'Trạng thái phòng thi',
                            en: 'Exam room status',
                            zh: '考场状态',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Điều khiển đóng / mở / phòng chờ điểm danh',
                            en: 'Control Draft / Waiting Lobby / Open / Closed state',
                            zh: '控制草稿 / 候考签到 / 开放 / 关闭状态',
                          })}
                          text={tx({
                            vi: '• NHÁP: Đang soạn đề, sinh viên chưa thể vào phòng.\n• PHÒNG CHỜ: Sinh viên vào điểm danh, kiểm tra GPS & đọc quy chế trước (chưa thấy đề & chưa bị trừ giờ). Giảng viên bấm "Phát đề đồng loạt" để cả lớp thi cùng lúc.\n• ĐANG MỞ: Sinh viên nhập mã PIN 6 số để vào thi ngay.\n• ĐÃ ĐÓNG: Đã kết thúc ca thi, không cho thí sinh mới vào thêm.',
                            en: '• DRAFT: Editing exam; students cannot join yet.\n• WAITING: Students check in, verify GPS & read rules first (questions hidden, timer paused) until you click "Release Exam".\n• OPEN: Students enter the 6-digit PIN and start immediately.\n• CLOSED: Exam finished; no new candidates can enter.',
                            zh: '• 草稿：正在编辑试卷，学生暂不可进入。\n• 候考室：学生提前签到、核验 GPS 并阅读考规（暂不可见试题且不扣时），待教师点击“同步发卷”后全班同时开考。\n• 开放中：学生输入 6 位 PIN 码即可直接开考。\n• 已关闭：场次已结束，不再允许新考生进入。',
                          })}
                        />
                      </label>
                      <select
                        value={selectedExam.status}
                        onChange={(e) => {
                          const nextStatus = e.target.value as
                            | 'DRAFT'
                            | 'WAITING'
                            | 'OPEN'
                            | 'CLOSED';
                          if (
                            isDemoMode &&
                            nextStatus !== 'WAITING' &&
                            nextStatus !== 'OPEN'
                          ) {
                            if (!requireOfficialOrPrompt()) return;
                          }
                          void upsertExam({
                            ...selectedExam,
                            status: nextStatus,
                          }).then((res) => {
                            if (!res.ok) {
                              showToast(
                                res.error ||
                                  tx({
                                    vi: 'Không thể lưu trạng thái phòng thi lên máy chủ.',
                                    en: 'Unable to save exam status to server.',
                                    zh: '无法将考场状态保存至服务器。',
                                  }),
                              );
                            } else {
                              stampSavedNow();
                              showToast(
                                nextStatus === 'WAITING'
                                  ? tx({
                                      vi: `Đã bật Phòng chờ Điểm danh cho "${selectedExam.title}" (PIN ${selectedExam.roomPin}).`,
                                      en: `Enabled Waiting Lobby for "${selectedExam.title}" (PIN ${selectedExam.roomPin}).`,
                                      zh: `已开启“${selectedExam.title}”的签到候考室 (PIN ${selectedExam.roomPin})。`,
                                    })
                                  : nextStatus === 'OPEN'
                                    ? tx({
                                        vi: `Đã phát đề & mở thi đồng loạt cho "${selectedExam.title}"!`,
                                        en: `Opened exam "${selectedExam.title}" for students!`,
                                        zh: `已向学生开放试卷“${selectedExam.title}”！`,
                                      })
                                    : tx({
                                        vi: `Đã cập nhật trạng thái "${selectedExam.title}".`,
                                        en: `Updated status for "${selectedExam.title}".`,
                                        zh: `已更新“${selectedExam.title}”的状态。`,
                                      }),
                              );
                            }
                          });
                        }}
                        className="w-full h-9 px-2.5 rounded-lg border border-slate-300 font-bold"
                      >
                        <option value="DRAFT">
                          {tx({
                            vi: 'NHÁP (Chưa mở)',
                            en: 'DRAFT (Not open)',
                            zh: '草稿（暂未开放）',
                          })}
                        </option>
                        <option value="WAITING">
                          {tx({
                            vi: 'PHÒNG CHỜ (Điểm danh trước, phát đề đồng loạt)',
                            en: 'WAITING LOBBY (Check in first, release together)',
                            zh: '候考室（先签到，统一发卷）',
                          })}
                        </option>
                        <option value="OPEN">
                          {tx({
                            vi: 'ĐANG MỞ (Cho SV vào thi)',
                            en: 'OPEN (Students can enter)',
                            zh: '开放中（允许学生入场）',
                          })}
                        </option>
                        <option value="CLOSED">
                          {tx({
                            vi: 'ĐÃ ĐÓNG (Kết thúc)',
                            en: 'CLOSED (Ended)',
                            zh: '已关闭（考试结束）',
                          })}
                        </option>
                      </select>
                    </div>
                  </div>

                  <div>
                    <label className="flex items-center gap-1.5 font-semibold mb-1">
                      <span>
                        {tx({
                          vi: 'Email giảng viên nhận báo cáo ca thi',
                          en: 'Instructor email for exam summary reports',
                          zh: '接收场次成绩报告的教师邮箱',
                        })}
                      </span>
                      <InfoHint
                        title={tx({
                          vi: 'Email nhận Bảng điểm Tổng hợp của giảng viên',
                          en: 'Instructor Summary Gradebook Email',
                          zh: '教师汇总成绩单接收邮箱',
                        })}
                        text={tx({
                          vi: '• Nhập Email cá nhân/cơ quan của thầy/cô.\n• Khi kết thúc ca thi, hệ thống sẽ gửi thư tổng kết ca thi kèm file Excel thống kê về địa chỉ Email này.',
                          en: '• Enter your personal or institutional email address.\n• When the shift closes, a summary report with an Excel gradebook attachment is sent here.',
                          zh: '• 请输入您的个人或学校邮箱地址。\n• 场次结束收卷后，系统会将包含 Excel 统计成绩单的汇总邮件发送至此邮箱。',
                        })}
                      />
                    </label>
                    <input
                      type="email"
                      value={selectedExam.instructorEmail}
                      onChange={(e) =>
                        saveExamSetting({
                          ...selectedExam,
                          instructorEmail: e.target.value,
                        })
                      }
                      placeholder={tx({
                        vi: 'giangvien@ueh.edu.vn',
                        en: 'instructor@university.edu',
                        zh: 'instructor@university.edu',
                      })}
                      className="w-full h-9 px-2.5 rounded-lg border border-slate-300 font-semibold"
                    />
                  </div>

                  {/* Collapsible Advanced Exam Settings Toggle */}
                  <div className="border-t border-slate-100 pt-2">
                    <button
                      type="button"
                      onClick={() => setShowAdvancedExamSettings((prev) => !prev)}
                      aria-expanded={showAdvancedExamSettings}
                      className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-ink-700 text-xs font-bold flex items-center justify-between gap-2 transition"
                    >
                      <span className="flex items-center gap-1.5">
                        <SlidersHorizontal className="w-3.5 h-3.5 text-brand-600" />
                        <span>
                          {tx({
                            vi: 'Tùy chỉnh bảo mật & trộn đề nâng cao',
                            en: 'Advanced Security & Shuffling Options',
                            zh: '高级防作弊与乱序设置',
                          })}
                        </span>
                      </span>
                      <ChevronDown
                        className={`w-4 h-4 text-ink-500 transition-transform ${
                          showAdvancedExamSettings ? 'rotate-180' : ''
                        }`}
                      />
                    </button>
                  </div>

                  {showAdvancedExamSettings && (
                  <div className="space-y-3 pt-1">
                  <div className="space-y-2.5">
                    <div>
                      <label className="flex items-center gap-1.5 font-semibold mb-1.5">
                        <span>
                          {tx({
                            vi: 'Kiểu trộn thứ tự câu (có thể chọn 1 hoặc nhiều)',
                            en: 'Question order shuffling (select one or more)',
                            zh: '题目乱序方式（可单选或组合）',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Quy tắc chọn Kiểu trộn thứ tự câu',
                            en: 'Question shuffling rules',
                            zh: '题目乱序规则说明',
                          })}
                          text={tx({
                            vi: '• Không trộn đề: Giữ nguyên thứ tự câu hỏi gốc từ ngân hàng đề (sẽ tự tắt các ô trộn khác).\n• Trộn toàn bộ đề / Trộn trong từng Chương: Chọn 1 trong 2 kiểu này để mỗi sinh viên có thứ tự câu hỏi khác nhau.\n• Đưa Tự luận xuống cuối: Có thể tick kết hợp cùng 1 trong 2 kiểu trộn trên (hoặc chọn riêng) để dồn hết câu Tự luận về cuối bài thi.',
                            en: '• No Shuffle: Keeps original question order (clears other shuffle options).\n• Shuffle All / Shuffle Within Chapters: Choose one so every student gets a unique question order.\n• Essay Last: Combine with either shuffle mode (or alone) to place all Essay questions at the end.',
                            zh: '• 不打乱：保留题库原始题目顺序（会自动取消其他乱序选项）。\n• 整卷随机 / 按章节内部随机：二选一，让每位学生看到不同的题目顺序。\n• 简答题置后：可与上述任一乱序方式组合（或单独勾选），将所有简答题移至试卷末尾。',
                          })}
                        />
                      </label>
                      {(() => {
                        const rawTokens = selectedExam.shuffleQuestions === false
                          ? ['NONE']
                          : String(selectedExam.shuffleMode || 'FULL_RANDOM')
                              .split('+')
                              .map((s) => s.trim())
                              .filter(Boolean);
                        const selectedSet = new Set<ShuffleModeOption>(
                          rawTokens.length > 0 ? (rawTokens as ShuffleModeOption[]) : ['NONE'],
                        );
                        const toggleShuffleOption = (opt: ShuffleModeOption) => {
                          const next = new Set<ShuffleModeOption>(selectedSet);
                          if (opt === 'NONE') {
                            saveExamSetting({
                              ...selectedExam,
                              shuffleMode: 'NONE',
                              shuffleQuestions: false,
                            });
                            return;
                          }
                          next.delete('NONE');
                          if (next.has(opt)) {
                            next.delete(opt);
                          } else {
                            if (opt === 'FULL_RANDOM') next.delete('BY_CHAPTER');
                            if (opt === 'BY_CHAPTER') next.delete('FULL_RANDOM');
                            next.add(opt);
                          }
                          if (next.size === 0) {
                            saveExamSetting({
                              ...selectedExam,
                              shuffleMode: 'NONE',
                              shuffleQuestions: false,
                            });
                            return;
                          }
                          const orderedOpts = (['FULL_RANDOM', 'BY_CHAPTER', 'ESSAY_LAST'] as ShuffleModeOption[]).filter(
                            (k) => next.has(k),
                          );
                          saveExamSetting({
                            ...selectedExam,
                            shuffleMode: orderedOpts.join('+'),
                            shuffleQuestions: true,
                          });
                        };

                        const shuffleChoices: { value: ShuffleModeOption; label: string }[] = [
                          {
                            value: 'NONE',
                            label: tx({ vi: 'Không trộn đề', en: 'No Shuffle', zh: '不打乱' }),
                          },
                          {
                            value: 'FULL_RANDOM',
                            label: tx({ vi: 'Trộn toàn bộ đề', en: 'Shuffle All', zh: '整卷乱序' }),
                          },
                          {
                            value: 'BY_CHAPTER',
                            label: tx({
                              vi: 'Trộn trong từng Chương',
                              en: 'Shuffle by Chapter',
                              zh: '按章节内部乱序',
                            }),
                          },
                          {
                            value: 'ESSAY_LAST',
                            label: tx({
                              vi: 'Đưa Tự luận xuống cuối',
                              en: 'Essays Last',
                              zh: '简答题置后',
                            }),
                          },
                        ];

                        return (
                          <div className="flex flex-wrap gap-1.5">
                            {shuffleChoices.map((ch) => {
                              const active = selectedSet.has(ch.value);
                              return (
                                <label
                                  key={ch.value}
                                  className={`inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border text-[11px] font-bold cursor-pointer select-none transition ${
                                    active
                                      ? 'bg-brand-50 border-brand-500 text-brand-800'
                                      : 'bg-white border-slate-300 text-ink-700 hover:border-brand-300'
                                  }`}
                                >
                                  <input
                                    type="checkbox"
                                    checked={active}
                                    onChange={() => toggleShuffleOption(ch.value)}
                                    className="w-3.5 h-3.5 accent-brand-600 rounded"
                                  />
                                  <span>{ch.label}</span>
                                </label>
                              );
                            })}
                          </div>
                        );
                      })()}
                    </div>
                    <div>
                      <label className="flex items-center gap-1.5 font-semibold mb-1">
                        <span>
                          {tx({
                            vi: 'Chế độ gửi Email SV',
                            en: 'Student Score Email Mode',
                            zh: '学生成绩邮件发送模式',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Cách trả kết quả thi qua Email cho sinh viên',
                            en: 'How exam results are emailed to students',
                            zh: '如何通过邮件向学生发放考试结果',
                          })}
                          text={tx({
                            vi: '• Gửi điểm ngay: Sinh viên bấm Nộp bài xong là nhận được điểm chi tiết qua Email luôn.\n• Biên nhận trước, điểm khi đóng ca: Lúc nộp chỉ gửi giấy xác nhận "Đã nộp bài" (tránh lộ đáp án/điểm cho các bạn thi sau). Khi thầy/cô bấm "Kết thúc Ca thi" ở tab Giám sát, cả lớp mới đồng loạt nhận điểm.',
                            en: '• Immediate: Students receive detailed scores via email right after submitting.\n• Receipt first, scores on close: Submission only sends a "Submitted" receipt (preventing score/answer leaks). Scores are sent in batch when you close the shift.',
                            zh: '• 立即发分：学生交卷后即刻通过邮件收到详细成绩。\n• 先发回执，结场再发分：交卷时仅发送“已交卷”回执（防止泄露答案给后续场次），待教师在监考页点击“结束场次”后再统一群发成绩。',
                          })}
                        />
                      </label>
                      <select
                        value={selectedExam.emailDeliveryMode}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            emailDeliveryMode: e.target.value as EmailDeliveryMode,
                          })
                        }
                        className="w-full h-9 px-2 rounded-lg border border-slate-300 font-semibold"
                      >
                        <option value="IMMEDIATE">
                          {tx({
                            vi: 'Gửi điểm ngay',
                            en: 'Send score immediately',
                            zh: '交卷后立即发送成绩',
                          })}
                        </option>
                        <option value="DELAYED_BATCH">
                          {tx({
                            vi: 'Biên nhận trước, điểm khi đóng ca',
                            en: 'Receipt first, scores when shift closes',
                            zh: '先发交卷回执，结场后统一发分',
                          })}
                        </option>
                      </select>
                    </div>
                  </div>

                  <div className="grid grid-cols-2 gap-2.5">
                    <div>
                      <label className="flex items-center gap-1.5 font-semibold mb-1">
                        <span>
                          {tx({
                            vi: 'PIN cứu hộ (4–6 số)',
                            en: 'Rescue PIN (4–6 digits)',
                            zh: '现场解锁救援 PIN（4–6 位）',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'PIN cứu hộ mở khóa tại chỗ',
                            en: 'On-site Rescue Unlock PIN',
                            zh: '现场应急解锁 PIN 码',
                          })}
                          text={tx({
                            vi: '• Mã bí mật chỉ riêng giảng viên biết (tuyệt đối không đọc to cho cả lớp).\n• Khi sinh viên bị khóa màn hình vì rời tab, thầy/cô tới tận bàn nhập mã này lên máy sinh viên để mở khóa thi tiếp ngay lập tức.',
                            en: '• Secret code known only to the instructor (never announce aloud).\n• If a student screen locks due to tab switching, enter this PIN directly on their device to unlock immediately.',
                            zh: '• 仅限教师知晓的保密代码（切勿对全班念出）。\n• 当学生因切屏被锁屏时，教师可在学生设备当场输入此码立即解锁。',
                          })}
                        />
                      </label>
                      <input
                        type="text"
                        inputMode="numeric"
                        maxLength={6}
                        value={selectedExam.unlockPin}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            unlockPin: e.target.value.replace(/\D/g, '').slice(0, 6),
                          })
                        }
                        placeholder="8888"
                        className="w-full h-9 px-2.5 rounded-lg border border-slate-300 font-mono font-bold tracking-wider"
                      />
                    </div>
                    <div>
                      <label className="flex items-center gap-1.5 font-semibold mb-1">
                        <span>
                          {tx({
                            vi: 'Tổng giây vắng mặt tối đa',
                            en: 'Max cumulative away seconds',
                            zh: '累计离开屏幕最长时间（秒）',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Ngưỡng khóa theo Tổng thời gian ở ngoài màn hình thi',
                            en: 'Lock threshold by total time outside exam screen',
                            zh: '按离开考场屏幕累计时长的锁定阈值',
                          })}
                          text={tx({
                            vi: '• Ví dụ đặt = 45 giây: Dù sinh viên chỉ rời màn hình 1–2 lần nhưng mỗi lần thoát ra lâu cộng dồn vượt quá 45 giây, bài thi vẫn tự động khóa lại chờ thầy/cô duyệt.',
                            en: '• Example = 45s: Even if a student only leaves 1–2 times, if total cumulative away time exceeds 45 seconds, the exam locks for your review.',
                            zh: '• 例如设为 45 秒：即使学生仅切屏 1–2 次，只要累计离开时间超过 45 秒，考卷仍会自动锁定等待教师审核。',
                          })}
                        />
                      </label>
                      <input
                        type="number"
                        min={5}
                        max={600}
                        value={selectedExam.maxAwaySeconds}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            maxAwaySeconds: Math.max(5, Number(e.target.value) || 5),
                          })
                        }
                        className="w-full h-9 px-2.5 rounded-lg border border-slate-300 font-mono font-bold"
                      />
                    </div>
                    <div>
                      <label className="flex items-center gap-1.5 font-semibold mb-1">
                        <span>
                          {tx({
                            vi: 'Khóa vào phòng muộn sau (phút)',
                            en: 'Lock late entry after (minutes)',
                            zh: '迟到禁止入场时长（分钟）',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Chặn sinh viên đi muộn tự ý vào phòng',
                            en: 'Block latecomers from entering',
                            zh: '禁止迟到学生自行入场',
                          })}
                          text={tx({
                            vi: '• Đặt = 0: Không giới hạn (miễn phòng còn ĐANG MỞ).\n• Ví dụ đặt = 10: Sau khi mở ca thi hoặc sau giờ hẹn mở 10 phút, sinh viên mới vào sẽ bị chặn (sinh viên bị rớt mạng thi lại vẫn vào bình thường).',
                            en: '• Set = 0: Unlimited while room is OPEN.\n• Example = 10: 10 minutes after shift start or scheduled open time, new entries are blocked (disconnected students resuming are still allowed).',
                            zh: '• 设为 0：不限制（只要考场处于开放中）。\n• 例如设为 10：开考或预约开始时间 10 分钟后，新考生将被禁止进入（断网重连的考生仍可正常继续）。',
                          })}
                        />
                      </label>
                      <input
                        type="number"
                        min={0}
                        max={180}
                        value={selectedExam.lateEntryMinutes ?? 0}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            lateEntryMinutes: Math.max(0, Number(e.target.value) || 0),
                          })
                        }
                        placeholder="0"
                        className="w-full h-9 px-2.5 rounded-lg border border-slate-300 font-mono font-bold"
                      />
                    </div>
                  </div>

                  {/* Scheduled Auto Open / Close Window */}
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                      <label className="flex items-center gap-1.5 font-semibold mb-1">
                        <span>
                          {tx({
                            vi: 'Hẹn giờ mở tự động (tùy chọn)',
                            en: 'Scheduled auto-open (optional)',
                            zh: '定时自动开考（可选）',
                          })}
                        </span>
                        <InfoHint
                          title={tx({
                            vi: 'Tự động mở phòng thi đúng lịch',
                            en: 'Automatically open exam room on schedule',
                            zh: '按计划定时自动开启考场',
                          })}
                          text={tx({
                            vi: '• Bỏ trống nếu thầy/cô tự bấm Mở/Đóng thủ công.\n• Nếu đặt giờ, sinh viên bấm vào trước giờ hẹn sẽ được thông báo chờ đúng khung giờ.',
                            en: '• Leave blank if you open/close manually.\n• If set, students joining before the scheduled time will see a countdown until open.',
                            zh: '• 若由教师手动开关考场请留空。\n• 若设置时间，提前进入的学生将收到提示等待至开考时间。',
                          })}
                        />
                      </label>
                      <input
                        type="datetime-local"
                        value={(() => {
                          if (!selectedExam.scheduledStartAt) return '';
                          const d = new Date(selectedExam.scheduledStartAt);
                          if (Number.isNaN(d.getTime())) return '';
                          const p = (n: number) => String(n).padStart(2, '0');
                          return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())}T${p(d.getHours())}:${p(d.getMinutes())}`;
                        })()}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            scheduledStartAt: e.target.value
                              ? new Date(e.target.value).toISOString()
                              : '',
                          })
                        }
                        className="w-full h-9 px-2.5 rounded-lg border border-slate-300 font-mono text-xs"
                      />
                    </div>
                    <div>
                      <label className="flex items-center gap-1.5 font-semibold mb-1">
                        <span>
                          {tx({
                            vi: 'Hẹn giờ đóng tự động (tùy chọn)',
                            en: 'Scheduled auto-close (optional)',
                            zh: '定时自动关闭（可选）',
                          })}
                        </span>
                      </label>
                      <input
                        type="datetime-local"
                        value={(() => {
                          if (!selectedExam.scheduledEndAt) return '';
                          const d = new Date(selectedExam.scheduledEndAt);
                          if (Number.isNaN(d.getTime())) return '';
                          const p = (n: number) => String(n).padStart(2, '0');
                          return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())}T${p(d.getHours())}:${p(d.getMinutes())}`;
                        })()}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            scheduledEndAt: e.target.value
                              ? new Date(e.target.value).toISOString()
                              : '',
                          })
                        }
                        className="w-full h-9 px-2.5 rounded-lg border border-slate-300 font-mono text-xs"
                      />
                    </div>
                  </div>

                  {/* Chế độ Thi giám sát vs Bài tập tự luyện (Homework) */}
                  <div className="rounded-xl border border-indigo-200 bg-indigo-50/50 p-3 space-y-2.5">
                    <div className="flex flex-wrap items-center justify-between gap-2">
                      <span className="font-bold text-indigo-950 flex items-center gap-1.5">
                        {tx({
                          vi: 'Chế độ tổ chức bài',
                          en: 'Delivery Mode',
                          zh: '考核组织模式',
                        })}
                        <InfoHint
                          title={tx({
                            vi: 'Thi giám sát (Proctored) vs Bài tập tự luyện (Homework)',
                            en: 'Proctored Exam vs Self-Paced Homework',
                            zh: '监考考试 (Proctored) 与课后练习 (Homework)',
                          })}
                          text={tx({
                            vi: '• Thi giám sát: Làm 1 lần, bật chống gian lận chuyển tab/toàn màn hình.\n• Bài tập tự luyện (Homework): Làm theo hạn chót, cho phép làm nhiều lần theo cách tính điểm (Cao nhất/Cuối/TB) và có thể tắt khóa rời màn hình để tự luyện tại nhà.',
                            en: '• Proctored Exam: Single attempt with tab-switch & fullscreen anti-cheat.\n• Homework Mode: Deadline-based, allows multiple attempts (Highest/Latest/Average scoring) and optional relaxed anti-cheat for home practice.',
                            zh: '• 监考考试：限考 1 次，开启切屏与全屏防作弊。\n• 课后练习（作业模式）：按截止日期提交，支持多次作答（取最高分/最后一次/平均分）并可关闭离屏锁定以便居家自主练习。',
                          })}
                        />
                      </span>
                      <div className="inline-flex rounded-lg bg-white border border-indigo-200 p-0.5">
                        <button
                          type="button"
                          onClick={() =>
                            saveExamSetting({
                              ...selectedExam,
                              examMode: 'PROCTORED',
                              disableAntiCheat: false,
                            })
                          }
                          className={`px-2.5 py-1 rounded-md text-[11px] font-bold transition ${
                            (selectedExam.examMode ?? 'PROCTORED') === 'PROCTORED'
                              ? 'bg-brand-600 text-white'
                              : 'text-ink-700 hover:bg-slate-50'
                          }`}
                        >
                          {tx({
                            vi: 'Thi giám sát',
                            en: 'Proctored Exam',
                            zh: '监考考试',
                          })}
                        </button>
                        <button
                          type="button"
                          onClick={() =>
                            saveExamSetting({
                              ...selectedExam,
                              examMode: 'HOMEWORK',
                              allowReviewAfterSubmit: true,
                              disableAntiCheat: true,
                              maxAttempts:
                                selectedExam.maxAttempts === undefined ||
                                selectedExam.maxAttempts === 1
                                  ? 3
                                  : selectedExam.maxAttempts,
                            })
                          }
                          className={`px-2.5 py-1 rounded-md text-[11px] font-bold transition ${
                            selectedExam.examMode === 'HOMEWORK'
                              ? 'bg-indigo-600 text-white'
                              : 'text-ink-700 hover:bg-slate-50'
                          }`}
                        >
                          {tx({
                            vi: 'Bài tập tự luyện (Homework)',
                            en: 'Homework Mode',
                            zh: '课后自主练习 (Homework)',
                          })}
                        </button>
                      </div>
                    </div>

                    {selectedExam.examMode === 'HOMEWORK' && (
                      <div className="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-1">
                        <div>
                          <label className="block font-semibold text-indigo-950 mb-1">
                            {tx({
                              vi: 'Số lần làm tối đa',
                              en: 'Max attempts',
                              zh: '最多作答次数',
                            })}
                          </label>
                          <select
                            value={selectedExam.maxAttempts ?? 3}
                            onChange={(e) =>
                              saveExamSetting({
                                ...selectedExam,
                                maxAttempts: Number(e.target.value),
                              })
                            }
                            className="w-full h-9 px-2 rounded-lg border border-indigo-200 bg-white text-xs font-semibold"
                          >
                            <option value={1}>
                              {tx({ vi: '1 lần', en: '1 attempt', zh: '1 次' })}
                            </option>
                            <option value={2}>
                              {tx({ vi: '2 lần', en: '2 attempts', zh: '2 次' })}
                            </option>
                            <option value={3}>
                              {tx({ vi: '3 lần', en: '3 attempts', zh: '3 次' })}
                            </option>
                            <option value={5}>
                              {tx({ vi: '5 lần', en: '5 attempts', zh: '5 次' })}
                            </option>
                            <option value={0}>
                              {tx({ vi: 'Không giới hạn', en: 'Unlimited', zh: '不限次数' })}
                            </option>
                          </select>
                        </div>
                        <div>
                          <label className="block font-semibold text-indigo-950 mb-1">
                            {tx({
                              vi: 'Cách tính điểm',
                              en: 'Grading policy',
                              zh: '计分方式',
                            })}
                          </label>
                          <select
                            value={selectedExam.scorePolicy ?? 'HIGHEST'}
                            onChange={(e) =>
                              saveExamSetting({
                                ...selectedExam,
                                scorePolicy: e.target.value as 'HIGHEST' | 'LATEST' | 'AVERAGE',
                              })
                            }
                            className="w-full h-9 px-2 rounded-lg border border-indigo-200 bg-white text-xs font-semibold"
                          >
                            <option value="HIGHEST">
                              {tx({
                                vi: 'Điểm cao nhất',
                                en: 'Highest score',
                                zh: '取最高分',
                              })}
                            </option>
                            <option value="LATEST">
                              {tx({
                                vi: 'Lần nộp cuối',
                                en: 'Latest attempt',
                                zh: '取最后一次',
                              })}
                            </option>
                            <option value="AVERAGE">
                              {tx({
                                vi: 'Trung bình các lần',
                                en: 'Average of attempts',
                                zh: '取平均分',
                              })}
                            </option>
                          </select>
                        </div>
                        <div>
                          <label className="block font-semibold text-indigo-950 mb-1">
                            {tx({
                              vi: 'Ngưỡng đạt (Hệ 10)',
                              en: 'Passing score (Scale 10)',
                              zh: '及格分数线（10 分制）',
                            })}
                          </label>
                          <input
                            type="number"
                            min={0}
                            max={10}
                            step={0.5}
                            value={selectedExam.passScore ?? 5}
                            onChange={(e) =>
                              saveExamSetting({
                                ...selectedExam,
                                passScore: Math.max(
                                  0,
                                  Math.min(10, Number(e.target.value) || 0),
                                ),
                              })
                            }
                            className="w-full h-9 px-2.5 rounded-lg border border-indigo-200 bg-white font-mono text-xs"
                          />
                        </div>
                        <label className="sm:col-span-3 flex items-center gap-2 font-semibold text-indigo-950 pt-0.5">
                          <input
                            type="checkbox"
                            checked={Boolean(selectedExam.disableAntiCheat)}
                            onChange={(e) =>
                              saveExamSetting({
                                ...selectedExam,
                                disableAntiCheat: e.target.checked,
                              })
                            }
                          />
                          <span>
                            {tx({
                              vi: 'Tắt giám sát rời màn hình & Fullscreen (cho phép tự luyện thoải mái tại nhà)',
                              en: 'Disable tab-leave & fullscreen monitoring (relaxed home practice)',
                              zh: '关闭离开屏幕及全屏监控（方便学生居家自由练习）',
                            })}
                          </span>
                        </label>
                      </div>
                    )}
                  </div>

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <label className="flex items-center gap-2 font-semibold">
                      <input
                        type="checkbox"
                        checked={selectedExam.shuffleOptions}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            shuffleOptions: e.target.checked,
                          })
                        }
                      />
                      <span>
                        {tx({
                          vi: 'Trộn A/B/C/D (ghim cuối)',
                          en: 'Shuffle A/B/C/D (pin last)',
                          zh: '打乱 A/B/C/D 选项（置底项除外）',
                        })}
                      </span>
                      <InfoHint
                        title={tx({
                          vi: 'Trộn vị trí đáp án A, B, C, D',
                          en: 'Shuffle option order A, B, C, D',
                          zh: '随机打乱 A、B、C、D 选项顺序',
                        })}
                        text={tx({
                          vi: '• Xáo trộn ngẫu nhiên thứ tự 4 đáp án A, B, C, D cho từng sinh viên để tránh nhìn bài hoặc nhắc nhau kiểu "Câu 1 chọn C".\n• Các phương án đánh dấu "Ghim cuối" (như "Tất cả đều đúng") luôn tự động giữ nằm ở dưới cùng.',
                          en: '• Randomly shuffles options A, B, C, D per student to deter copying.\n• Options marked "Pin to end" (e.g., "All of the above") always stay at the bottom.',
                          zh: '• 为每位学生随机打乱 A、B、C、D 四个选项顺序，防止偷看或口头报答案。\n• 标记“固定在末尾”的选项（如“以上都对”）将始终保持在最底部。',
                        })}
                      />
                    </label>
                    <label className="flex items-center gap-2 font-semibold">
                      <input
                        type="checkbox"
                        checked={selectedExam.canvasAntiOcr}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            canvasAntiOcr: e.target.checked,
                          })
                        }
                      />
                      <span>
                        {tx({
                          vi: 'Chống chụp màn hình & Canvas Anti-OCR',
                          en: 'Screenshot Guard & Canvas Anti-OCR',
                          zh: '防截屏与 Canvas 抗 OCR 保护',
                        })}
                      </span>
                      <InfoHint
                        title={tx({
                          vi: 'Chống chụp màn hình, Anti-OCR & Truy vết thủy vân vi điểm',
                          en: 'Anti-Screenshot, Anti-OCR & Micro-Watermark Tracing',
                          zh: '防截屏、抗 OCR 及微点水印溯源',
                        })}
                        text={tx({
                          vi: '• Vẽ câu hỏi lẫn các phương án trả lời lên ảnh Canvas kèm lưới nhiễu Moiré và thủy vân vi điểm 2 lớp chống cắt ảnh.\n• Che đen đón đầu tổ hợp phím chụp ảnh (Win+Shift+S, Cmd+Shift+4), chặn API chia sẻ màn hình và tự làm mờ câu hỏi sau 12 giây không tương tác.',
                          en: '• Renders questions & options onto Canvas with Moire noise and dual-layer micro-watermarks.\n• Intercepts screenshot shortcuts (Win+Shift+S, Cmd+Shift+4), blocks screen-share APIs, and blurs questions after 12s of inactivity.',
                          zh: '• 将题干和选项绘制为带莫尔干扰网格与双层微点水印的 Canvas 图像，防止裁剪翻拍。\n• 拦截常用截屏快捷键 (Win+Shift+S, Cmd+Shift+4)、禁用屏幕共享 API，并在 12 秒无操作后自动模糊试题。',
                        })}
                      />
                    </label>
                    <label className="flex items-center gap-2 font-semibold">
                      <input
                        type="checkbox"
                        checked={Boolean(selectedExam.requireFullscreen)}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            requireFullscreen: e.target.checked,
                          })
                        }
                      />
                      <span>
                        {tx({
                          vi: 'Bắt buộc Toàn màn hình (PC)',
                          en: 'Require Fullscreen (Desktop)',
                          zh: '强制全屏作答（电脑端）',
                        })}
                      </span>
                      <InfoHint
                        title={tx({
                          vi: 'Khóa chế độ Toàn màn hình trên máy tính',
                          en: 'Enforce Desktop Fullscreen Mode',
                          zh: '电脑端强制全屏锁定',
                        })}
                        text={tx({
                          vi: '• Khi bật, sinh viên dùng máy tính/laptop phải mở Toàn màn hình mới làm bài được; nếu bấm Esc thoát ra để mở công cụ chụp màn hình sẽ bị ghi nhận vi phạm ngay.\n• Tự động bỏ qua trên iPhone/iPad vì Safari di động không hỗ trợ API toàn màn hình.',
                          en: '• Desktop/laptop students must stay in fullscreen; pressing Esc to exit logs an immediate violation.\n• Automatically skipped on iPhone/iPad since mobile Safari lacks the Fullscreen API.',
                          zh: '• 开启后，电脑端考生必须保持全屏才能作答；若按 Esc 退出全屏将立即记录违规。\n• iPhone/iPad 端因 Safari 不支持全屏 API 将自动跳过。',
                        })}
                      />
                    </label>
                    <label className="flex items-center gap-2 font-semibold">
                      <input
                        type="checkbox"
                        checked={Boolean(selectedExam.allowReviewAfterSubmit)}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            allowReviewAfterSubmit: e.target.checked,
                          })
                        }
                      />
                      <span>
                        {tx({
                          vi: 'Cho xem lại đề & bài làm',
                          en: 'Allow post-submit review',
                          zh: '允许交卷后回看试卷',
                        })}
                      </span>
                      <InfoHint
                        title={tx({
                          vi: 'Cho phép sinh viên xem lại bài làm sau khi nộp',
                          en: 'Allow students to review answers after submitting',
                          zh: '允许学生在交卷后回看题目与作答',
                        })}
                        text={tx({
                          vi: '• Mặc định TẮT để bảo mật ngân hàng đề khi thi thật.\n• Nếu BẬT (phù hợp bài luyện tập / kiểm tra nhanh có công bố điểm ngay): sinh viên sau khi nộp sẽ thấy lại nội dung từng câu hỏi và đáp án mình đã chọn/điền.',
                          en: '• Off by default to protect the question bank during formal exams.\n• When On (ideal for practice/quizzes), students can review questions and their submitted answers after finishing.',
                          zh: '• 正式考试默认关闭以保护题库安全。\n• 开启后（适合练习或随堂小测），学生交卷后可回看每道题目及自己的作答内容。',
                        })}
                      />
                    </label>
                    <label className="flex items-center gap-2 font-semibold">
                      <input
                        type="checkbox"
                        checked={selectedExam.oneWayMode}
                        onChange={(e) =>
                          saveExamSetting({
                            ...selectedExam,
                            oneWayMode: e.target.checked,
                          })
                        }
                      />
                      <span>
                        {tx({
                          vi: 'Điều hướng 1 chiều',
                          en: 'One-way navigation',
                          zh: '单向答题模式',
                        })}
                      </span>
                      <InfoHint
                        title={tx({
                          vi: 'Thi 1 chiều (Không cho quay lại sửa câu cũ)',
                          en: 'One-way test (No backtracking)',
                          zh: '单向答题（不可返回修改上一题）',
                        })}
                        text={tx({
                          vi: '• Khi tick bật: Sinh viên làm xong câu nào và bấm Qua câu tiếp sẽ KHÔNG thể quay ngược lại để xem hay sửa câu trước đó.\n• Mặc định nên để tắt cho các bài thi thông thường để sinh viên rà soát lại bài.',
                          en: '• When enabled, once a student advances to the next question, they CANNOT go back to view or edit previous questions.\n• Keep disabled for normal exams so students can review before submitting.',
                          zh: '• 勾选启用后，学生进入下一题后将无法返回查看或修改前面的题目。\n• 常规考试建议保持关闭，以便学生检查答卷。',
                        })}
                      />
                    </label>
                  </div>

                  <div>
                    <label className="flex items-center gap-1.5 font-semibold mb-1">
                      <span>
                        {tx({
                          vi: 'Whitelist MSSV (tùy chọn, phân tách dấu phẩy/dòng; để trống = cho phép tự do)',
                          en: 'Student ID Whitelist (optional, comma/newline separated; empty = open entry)',
                          zh: '学号白名单（可选，逗号或换行分隔；留空表示不限制）',
                        })}
                      </span>
                      <InfoHint
                        title={tx({
                          vi: 'Giới hạn đúng Mã sinh viên được phép thi',
                          en: 'Restrict allowed Student IDs',
                          zh: '限制允许参加考试的学号',
                        })}
                        text={tx({
                          vi: '• Cách 1 (Nhanh): Dán danh sách MSSV cần cho thi vào ô này.\n• Cách 2 (Đầy đủ thông tin nhất): Sang Tab 4 "Giám sát Live" để import file Excel danh sách lớp — hệ thống sẽ kiểm tra khớp cả MSSV, Họ tên, Giới tính, Ngày sinh.\n• Nếu để trống: Bất kỳ ai biết mã PIN 6 số đều vào thi được.',
                          en: '• Option 1 (Quick): Paste allowed Student IDs here.\n• Option 2 (Full roster): Use Tab 4 "Live Proctoring" to import an Excel roster checking Student ID, Name, Gender & DOB.\n• If empty: Anyone with the 6-digit PIN can enter.',
                          zh: '• 方式 1（快速）：在此直接粘贴允许参考的学号列表。\n• 方式 2（完整核验）：前往第 4 标签页“实时监考”导入 Excel 班级名单，系统将核对学号、姓名、性别与出生日期。\n• 若留空：任何知道 6 位 PIN 码的人均可进入。',
                        })}
                      />
                    </label>
                    <textarea
                      rows={2}
                      value={selectedExam.rosterWhitelist.join(', ')}
                      onChange={(e) =>
                        saveExamSetting({
                          ...selectedExam,
                          rosterWhitelist: e.target.value
                            .split(/[\s,;]+/)
                            .map((s) => s.trim())
                            .filter(Boolean),
                        })
                      }
                      placeholder={tx({
                        vi: 'VD: 3122102001, 3122102008',
                        en: 'e.g., 3122102001, 3122102008',
                        zh: '例如：3122102001, 3122102008',
                      })}
                      className="w-full p-2 rounded-lg border border-slate-300 font-mono text-[11px]"
                    />
                  </div>
                  </div>
                  )}
                </div>
                <div className="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                  <span
                    className={`text-[11px] font-semibold flex items-center gap-1 ${
                      lastSavedTimeLabel ? 'text-support-700' : 'text-ink-500'
                    }`}
                  >
                    <CheckCircle2 className="w-3.5 h-3.5 shrink-0" />
                    {lastSavedTimeLabel
                      ? tx({
                          vi: `Đã đồng bộ lên máy chủ lúc ${lastSavedTimeLabel}`,
                          en: `Synced to server at ${lastSavedTimeLabel}`,
                          zh: `已于 ${lastSavedTimeLabel} 同步至服务器`,
                        })
                      : tx({
                          vi: 'Tự động lưu khi sửa hoặc bấm nút bên phải để xác nhận ngay',
                          en: 'Auto-saves on edit, or click Save on the right to confirm now',
                          zh: '修改时自动保存，或点击右侧按钮立即确认保存',
                        })}
                  </span>
                  <button
                    type="button"
                    data-tour="exams-btn-save-config"
                    disabled={savingExamConfig}
                    onClick={() => void handleExplicitSaveExam()}
                    className="h-9 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-xs disabled:opacity-50 shrink-0"
                  >
                    <Save className="w-3.5 h-3.5" />
                    <span>
                      {savingExamConfig
                        ? tx({ vi: 'Đang lưu...', en: 'Saving...', zh: '保存中...' })
                        : tx({
                            vi: 'Lưu cấu hình ca thi',
                            en: 'Save Exam Config',
                            zh: '保存考场配置',
                          })}
                    </span>
                  </button>
                </div>
              </div>
            </div>
            </div>
            )}
          </div>
        )}

        {/* TAB 2: QUESTION BANK (INDEPENDENT OF EXAM) */}
        {activeTab === 'BANK' && (
          <div className="space-y-4">
            {!selectedCourse ? (
              <div className="bg-white rounded-2xl border border-slate-200 p-8 text-center space-y-3">
                <p className="text-sm font-bold text-ink-800">
                  {tx({
                    vi: 'Chưa có học phần nào',
                    en: 'No courses yet',
                    zh: '暂无课程',
                  })}
                </p>
                <p className="text-xs text-ink-500">
                  {tx({
                    vi: 'Hãy tạo học phần trước ở tab ',
                    en: 'Create a course first in tab ',
                    zh: '请先前往 ',
                  })}
                  <strong>
                    {tx({
                      vi: '1. Học phần',
                      en: '1. Courses',
                      zh: '1. 课程管理',
                    })}
                  </strong>{' '}
                  {tx({
                    vi: 'để nhập ngân hàng câu hỏi.',
                    en: 'before importing questions.',
                    zh: '标签页创建课程，再导入题库。',
                  })}
                </p>
                <button
                  type="button"
                  onClick={() => setActiveTab('COURSES')}
                  className="h-9 px-4 rounded-xl bg-brand-600 text-white text-xs font-bold"
                >
                  {tx({
                    vi: 'Đi tới tab 1. Học phần',
                    en: 'Go to 1. Courses',
                    zh: '前往 1. 课程管理',
                  })}
                </button>
              </div>
            ) : (
              <div data-tour="analytics-chapter-card" className="bg-white rounded-2xl border border-slate-200 shadow-card p-5 space-y-4">
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <div>
                    <h2 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
                      <BookOpen className="w-4 h-4 text-brand-600" />
                      {tx({
                        vi: `Ngân hàng Câu hỏi: ${selectedCourse.code} — ${selectedCourse.name}`,
                        en: `Question Bank: ${selectedCourse.code} — ${selectedCourse.name}`,
                        zh: `题库管理：${selectedCourse.code} — ${selectedCourse.name}`,
                      })}
                    </h2>
                    <p className="text-[11px] text-ink-500">
                      {tx({
                        vi: `Tổng ${courseQuestions.length} câu thuộc ${chapterGroups.length} Chương`,
                        en: `Total ${courseQuestions.length} questions across ${chapterGroups.length} chapters`,
                        zh: `共 ${courseQuestions.length} 道题目，分布于 ${chapterGroups.length} 个章节`,
                      })}
                    </p>
                  </div>

                  <div className="flex flex-wrap gap-2 text-xs">
                    <button
                      type="button"
                      data-tour="bank-btn-livegame"
                      onClick={() => {
                        if (courseQuestions.length === 0) {
                          setActiveTab('LIVE_GAME');
                          return;
                        }
                        setGameModalConfig({
                          title: `${tx({ vi: 'Ôn tập:', en: 'Review:', zh: '复习：' })} ${selectedCourse.name}`,
                          courseId: selectedCourse.id,
                          questions:
                            filteredCourseQuestions.length > 0
                              ? filteredCourseQuestions
                              : courseQuestions,
                        });
                      }}
                      className="px-3 py-1.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white font-bold flex items-center gap-1.5 shadow-sm"
                    >
                      <Gamepad2 className="w-3.5 h-3.5" />{' '}
                      {tx({
                        vi: 'Mở Live Game',
                        en: 'Open Live Game',
                        zh: '开启课堂互动游戏',
                      })}
                    </button>
                    <button
                      type="button"
                      data-tour="bank-btn-chapter"
                      onClick={() => {
                        if (!requireOfficialOrPrompt()) return;
                        setNewChapterName(
                          `${tx({ vi: 'Chương', en: 'Chapter', zh: '第' })} ${chapterGroups.length + 1}${tx({ vi: ': ', en: ': ', zh: '章：' })}`,
                        );
                        setNewChapterOpen((o) => !o);
                      }}
                      className="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-ink-800 font-bold flex items-center gap-1 hover:border-brand-300"
                    >
                      <Plus className="w-3.5 h-3.5" />{' '}
                      {tx({
                        vi: 'Thêm Chương',
                        en: 'Add Chapter',
                        zh: '添加章节',
                      })}
                      <InfoHint
                        title={tx({
                          vi: 'Thêm Chương mới',
                          en: 'Add New Chapter',
                          zh: '添加新章节',
                        })}
                        text={tx({
                          vi: '• Tạo nhanh một Chương hoặc Chuyên đề mới để phân loại câu hỏi (ví dụ: "Chương 2: Cung - Cầu").\n• Chương mới tạo xong sẽ hiện ngay bên Tab "Tạo Đề thi" để thầy/cô chia số lượng câu cần lấy.',
                          en: '• Quickly create a new chapter or topic to organize questions (e.g., "Chapter 2: Supply & Demand").\n• Newly added chapters appear immediately in the "Create Exam" tab for matrix allocation.',
                          zh: '• 快速创建新章节或专题用于分类题目（例如：“第 2 章：供求关系”）。\n• 新建章节将立即显示在“创建试卷”标签页中，便于分配抽题数量。',
                        })}
                      />
                    </button>
                    <div ref={bankMoreMenuRef} className="relative">
                      <button
                        type="button"
                        data-tour="bank-btn-tools"
                        onClick={() => setBankMoreMenuOpen((o) => !o)}
                        className="px-3 py-1.5 rounded-xl border border-slate-300 bg-white text-ink-700 font-bold flex items-center gap-1.5 hover:bg-slate-50"
                      >
                        <Download className="w-3.5 h-3.5 text-brand-600" />
                        <span>
                          {tx({
                            vi: 'Công cụ Excel / JSON',
                            en: 'Excel / JSON Tools',
                            zh: 'Excel / JSON 工具',
                          })}
                        </span>
                        <span className="text-[10px]">▾</span>
                      </button>
                      {bankMoreMenuOpen && (
                        <div className="absolute right-0 mt-1.5 w-64 rounded-xl border border-slate-200 bg-white shadow-xl p-1.5 z-30 space-y-1 text-xs">
                          <button
                            type="button"
                            onClick={() => {
                              setTemplateBoxOpen((o) => !o);
                              setBankMoreMenuOpen(false);
                            }}
                            className="w-full text-left px-3 py-2 rounded-lg hover:bg-brand-50 text-brand-800 font-bold flex items-center gap-2"
                          >
                            <Download className="w-3.5 h-3.5 shrink-0" />
                            <span>
                              {tx({
                                vi: 'Chọn & Tải Mẫu Excel',
                                en: 'Choose & Download Excel Template',
                                zh: '选择并下载 Excel 模板',
                              })}
                            </span>
                          </button>
                          <button
                            type="button"
                            disabled={courseQuestions.length === 0}
                            onClick={async () => {
                              setBankMoreMenuOpen(false);
                              const { exportCourseQuestionsToXlsx } = await import(
                                '../utils/excelQuestionBank'
                              );
                              exportCourseQuestionsToXlsx(
                                courseQuestions,
                                selectedCourse?.code ?? 'COURSE',
                                selectedCourse?.name ??
                                  tx({ vi: 'Học phần', en: 'Course', zh: '课程' }),
                                Array.from(
                                  new Set([
                                    ...chapterGroups.map(([name]) => name),
                                    ...(selectedExam?.chapterMatrix.map(
                                      (r) => r.chapterCategory,
                                    ) ?? []),
                                  ]),
                                ),
                              );
                            }}
                            className="w-full text-left px-3 py-2 rounded-lg hover:bg-support-50 text-support-800 font-bold flex items-center gap-2 disabled:opacity-45"
                          >
                            <FileSpreadsheet className="w-3.5 h-3.5 shrink-0" />
                            <span>
                              {tx({
                                vi: 'Xuất Ngân hàng ra Excel (.xlsx)',
                                en: 'Export Bank to Excel (.xlsx)',
                                zh: '导出题库至 Excel (.xlsx)',
                              })}
                            </span>
                          </button>
                          <button
                            type="button"
                            onClick={() => {
                              setBankMoreMenuOpen(false);
                              exportQuestionBankJson(
                                courseQuestions,
                                selectedCourse?.code ?? 'COURSE',
                              );
                            }}
                            className="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-50 text-ink-700 font-bold flex items-center gap-2"
                          >
                            <FileJson className="w-3.5 h-3.5 shrink-0" />
                            <span>
                              {tx({
                                vi: 'Sao lưu kỹ thuật (.JSON)',
                                en: 'Technical Backup (.JSON)',
                                zh: '技术备份 (.JSON)',
                              })}
                            </span>
                          </button>
                        </div>
                      )}
                    </div>
                    <button
                      type="button"
                      data-tour="bank-btn-ai"
                      onClick={() => {
                        if (!requireOfficialOrPrompt()) return;
                        setAiAuthoringOpen(true);
                      }}
                      className="px-3 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold flex items-center gap-1 shadow-xs"
                    >
                      <Sparkles className="w-3.5 h-3.5" />{' '}
                      {tx({
                        vi: 'Trợ lý AI',
                        en: 'AI Assistant',
                        zh: 'AI 出题助手',
                      })}
                      <InfoHint
                        title={tx({
                          vi: 'Trợ lý AI soạn & rà soát câu hỏi',
                          en: 'AI Question Authoring & Review Assistant',
                          zh: 'AI 智能出题与审题助手',
                        })}
                        text={tx({
                          vi: '• Nhập chủ đề, dán đoạn giáo trình hoặc đề cương để AI tự sinh bộ câu hỏi trắc nghiệm / điền khuyết / tự luận theo mức độ Dễ–TB–Khó.\n• Có thể xem trước, chỉnh sửa rồi lưu thẳng vào Ngân hàng câu hỏi của Học phần.',
                          en: '• Enter a topic or paste syllabus/textbook excerpts for AI to generate MCQs, fill-in-the-blank, or short essays across Easy–Medium–Hard levels.\n• Preview, edit, and save directly into your Course Question Bank.',
                          zh: '• 输入主题或粘贴教材大纲片段，AI 即可按易/中/难梯度自动生成选择题、填空题和简答题。\n• 支持预览编辑，确认后直接存入课程题库。',
                        })}
                      />
                    </button>
                    <button
                      type="button"
                      data-tour="bank-btn-import"
                      onClick={() => setExcelModalOpen(true)}
                      className="px-3 py-1.5 rounded-xl bg-support-600 hover:bg-support-700 text-white font-bold flex items-center gap-1 shadow-xs"
                    >
                      <Upload className="w-3.5 h-3.5" />{' '}
                      {tx({
                        vi: 'Import Excel',
                        en: 'Import Excel',
                        zh: '导入 Excel',
                      })}
                      <InfoHint
                        title={tx({
                          vi: 'Nạp hàng loạt câu hỏi từ Excel',
                          en: 'Bulk Import Questions from Excel',
                          zh: '从 Excel 批量导入题目',
                        })}
                        text={tx({
                          vi: '• Đưa nhanh hàng chục đến hàng trăm câu hỏi từ file Excel vào ngân hàng chỉ trong vài giây.\n• Hỗ trợ cả kéo thả file .xlsx lẫn copy-paste (Ctrl+C -> Ctrl+V) trực tiếp từ Excel/Google Sheets.',
                          en: '• Import dozens or hundreds of questions from Excel into your bank in seconds.\n• Supports both .xlsx drag-and-drop and direct copy-paste (Ctrl+C -> Ctrl+V) from Excel/Google Sheets.',
                          zh: '• 几秒内将数十至数百道题目从 Excel 批量导入题库。\n• 支持拖拽上传 .xlsx 文件，也支持从 Excel / Google Sheets 直接复制粘贴 (Ctrl+C -> Ctrl+V)。',
                        })}
                      />
                    </button>
                    <button
                      type="button"
                      data-tour="bank-btn-add"
                      onClick={() => {
                        if (!requireOfficialOrPrompt()) return;
                        setEditingQuestion(undefined);
                        setQuestionModalDefaultChapter(undefined);
                        setQuestionModalOpen(true);
                      }}
                      className="px-3.5 py-1.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold flex items-center gap-1"
                    >
                      <Plus className="w-3.5 h-3.5" />{' '}
                      {tx({
                        vi: 'Thêm câu lẻ',
                        en: 'Add Question',
                        zh: '单题添加',
                      })}
                      <InfoHint
                        title={tx({
                          vi: 'Soạn từng câu hỏi trực tiếp trên web',
                          en: 'Author individual questions directly in browser',
                          zh: '在网页端逐题编写试题',
                        })}
                        text={tx({
                          vi: '• Mở cửa sổ soạn từng câu hỏi (phù hợp khi cần thêm nhanh 1–2 câu mới hoặc cài câu hỏi Tính toán biến số động {a}, {b}, Điền từ và Tự luận ngắn Rubric).',
                          en: '• Opens the question editor modal (ideal for quickly adding 1–2 items or configuring Dynamic Numerical {a}, {b}, Fill-in-Blank, and Rubric Essay questions).',
                          zh: '• 打开单题编辑窗口（适合快速新增 1–2 道题，或设置带动态变量 {a}、{b} 的数值计算题、填空题和简答题评分标准）。',
                        })}
                      />
                    </button>
                  </div>
                </div>

                {newChapterOpen && selectedCourse && (
                  <div className="p-3 bg-slate-50 rounded-xl border border-slate-200 flex flex-wrap items-center gap-2 text-xs">
                    <input
                      type="text"
                      value={newChapterName}
                      onChange={(e) => setNewChapterName(e.target.value)}
                      placeholder={tx({
                        vi: 'VD: Chương 2: Cung - Cầu & Cân bằng',
                        en: 'e.g., Chapter 2: Supply, Demand & Equilibrium',
                        zh: '例如：第 2 章：供求与市场均衡',
                      })}
                      className="flex-1 min-w-[200px] h-9 px-3 rounded-lg border border-slate-300 bg-white font-semibold"
                    />
                    <button
                      type="button"
                      onClick={() => setNewChapterOpen(false)}
                      className="h-9 px-3 rounded-lg border border-slate-200 bg-white text-ink-600 font-semibold"
                    >
                      {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
                    </button>
                    <button
                      type="button"
                      onClick={() => {
                        const clean = newChapterName.trim();
                        if (!clean) {
                          showToast(
                            tx({
                              vi: 'Vui lòng nhập tên Chương.',
                              en: 'Please enter a chapter name.',
                              zh: '请输入章节名称。',
                            }),
                          );
                          return;
                        }
                        setCustomChaptersByCourse((prev) => {
                          const existing = prev[selectedCourse.id] ?? [];
                          if (existing.includes(clean)) return prev;
                          return { ...prev, [selectedCourse.id]: [...existing, clean] };
                        });
                        setNewChapterOpen(false);
                        setNewChapterName('');
                        setEditingQuestion(undefined);
                        setQuestionModalDefaultChapter(clean);
                        setQuestionModalOpen(true);
                        showToast(
                          tx({
                            vi: `Đã thêm "${clean}". Bạn có thể nhập câu hỏi ngay.`,
                            en: `Added "${clean}". You can add a question right away.`,
                            zh: `已添加“${clean}”，现在即可录入题目。`,
                          }),
                        );
                      }}
                      className="h-9 px-3.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-bold"
                    >
                      {tx({
                        vi: 'Lưu & Thêm câu hỏi',
                        en: 'Save & Add Question',
                        zh: '保存并添加题目',
                      })}
                    </button>
                  </div>
                )}

                {newCourseOpen && (
                  <div className="p-3 bg-slate-50 rounded-xl border flex flex-wrap gap-2 text-xs">
                    <input
                      value={newCourseCode}
                      onChange={(e) => setNewCourseCode(e.target.value)}
                      placeholder={tx({
                        vi: 'Mã HP (VD: FIN101)',
                        en: 'Course Code (e.g., FIN101)',
                        zh: '课程代码（如 FIN101）',
                      })}
                      className="w-28 min-w-0 px-2.5 py-1.5 border rounded-lg font-mono"
                    />
                    <input
                      value={newCourseName}
                      onChange={(e) => setNewCourseName(e.target.value)}
                      placeholder={tx({
                        vi: 'Tên học phần mới...',
                        en: 'New course name...',
                        zh: '新课程名称...',
                      })}
                      className="flex-1 min-w-0 px-2.5 py-1.5 border rounded-lg"
                    />
                    <button
                      type="button"
                      onClick={() => {
                        if (!newCourseCode.trim() || !newCourseName.trim()) return;
                        addCourse({
                          code: newCourseCode.trim().toUpperCase(),
                          name: newCourseName.trim(),
                          semester: 'HK1 2026-2027',
                          credits: 3,
                        });
                        setNewCourseCode('');
                        setNewCourseName('');
                        setNewCourseOpen(false);
                        showToast(
                          tx({
                            vi: 'Đã tạo học phần mới.',
                            en: 'Created new course.',
                            zh: '已创建新课程。',
                          }),
                        );
                      }}
                      className="px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold shrink-0 whitespace-nowrap"
                    >
                      {tx({ vi: 'Lưu', en: 'Save', zh: '保存' })}
                    </button>
                  </div>
                )}

                {/* Collapsible Template Type Selector Box for Quick Excel Export */}
                {templateBoxOpen && (
                  <div className="p-3.5 rounded-xl border border-brand-200 bg-brand-50/60 space-y-2.5 text-xs">
                  <div className="flex items-start justify-between flex-wrap gap-2">
                    <div>
                      <p className="font-extrabold text-brand-900">
                        {tx({
                          vi: 'Tải File Mẫu Excel Để Nhập Ngân Hàng Đề — Tick chọn loại câu hỏi có trong đề:',
                          en: 'Download Excel Import Template — Check the question types you need:',
                          zh: '下载题库导入 Excel 模板 — 请勾选需要的题型：',
                        })}
                      </p>
                      <p className="text-[11px] text-ink-600 mt-0.5">
                        {tx({
                          vi: 'Nếu thầy/cô không tick chọn loại nào, hệ thống mặc định xuất file mẫu chỉ gồm câu hỏi ',
                          en: 'If no type is checked, the default template contains only ',
                          zh: '若未勾选任何题型，系统默认仅导出包含 ',
                        })}
                        <strong>
                          {tx({
                            vi: 'Trắc nghiệm 4 phương án',
                            en: '4-Option Multiple Choice',
                            zh: '四选一单选题',
                          })}
                        </strong>{' '}
                        {tx({
                          vi: '(10 cột gọn, có sẵn ô xổ xuống A/B/C/D).',
                          en: '(compact 10-column sheet with A/B/C/D dropdowns).',
                          zh: '的精简模板（共 10 列，含 A/B/C/D 下拉选择）。',
                        })}
                      </p>
                    </div>
                    <div className="flex items-center gap-2 shrink-0">
                      <button
                        type="button"
                        onClick={() => setBankTemplateTypes([])}
                        className={`text-[11px] font-bold px-2.5 py-1 rounded-lg border transition ${
                          bankTemplateTypes.length === 0
                            ? 'bg-white border-brand-300 text-brand-800'
                            : 'bg-white/60 border-slate-200 text-ink-600 hover:bg-white'
                        }`}
                      >
                        {tx({
                          vi: 'Bỏ tick (Mặc định 4 phương án)',
                          en: 'Clear (Default 4-option)',
                          zh: '清空（默认四选一）',
                        })}
                      </button>
                      <button
                        type="button"
                        onClick={() =>
                          setBankTemplateTypes(BANK_TEMPLATE_TYPE_OPTIONS.map((o) => o.type))
                        }
                        className={`text-[11px] font-bold px-2.5 py-1 rounded-lg border transition ${
                          bankTemplateTypes.length === BANK_TEMPLATE_TYPE_OPTIONS.length
                            ? 'bg-white border-brand-300 text-brand-800'
                            : 'bg-white/60 border-slate-200 text-ink-600 hover:bg-white'
                        }`}
                      >
                        {tx({
                          vi: 'Tick tất cả',
                          en: 'Select All',
                          zh: '全选',
                        })}
                      </button>
                      <button
                        type="button"
                        onClick={handleDownloadTemplateXlsx}
                        className="px-3 py-1.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold flex items-center gap-1.5 shadow-xs"
                      >
                        <Download className="w-3.5 h-3.5" />
                        {isDefaultFourOptionTemplate
                          ? tx({
                              vi: 'Tải File Mẫu (4 ĐA)',
                              en: 'Download Template (4 Opts)',
                              zh: '下载模板（四选一）',
                            })
                          : tx({
                              vi: `Tải File Mẫu (${effectiveBankTemplateTypes.length} loại)`,
                              en: `Download Template (${effectiveBankTemplateTypes.length} types)`,
                              zh: `下载模板（${effectiveBankTemplateTypes.length} 种题型）`,
                            })}
                      </button>
                    </div>
                  </div>

                  <div className="flex flex-wrap gap-2 pt-1">
                    {BANK_TEMPLATE_TYPE_OPTIONS.map((opt) => {
                      const checked = bankTemplateTypes.includes(opt.type);
                      return (
                        <label
                          key={opt.type}
                          className={`inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border text-[11px] font-bold cursor-pointer select-none transition ${
                            checked
                              ? 'bg-white border-brand-500 text-brand-900 shadow-xs'
                              : 'bg-white/80 border-slate-200 text-ink-700 hover:border-brand-300 hover:bg-white'
                          }`}
                        >
                          <input
                            type="checkbox"
                            checked={checked}
                            onChange={() => toggleBankTemplateType(opt.type)}
                            className="w-4 h-4 accent-brand-600 rounded cursor-pointer"
                          />
                          <span>{tx(opt.label)}</span>
                        </label>
                      );
                    })}
                  </div>
                </div>
                )}

                {/* Search + Chapter & Type Filter Bar */}
                <div data-tour="bank-filter-bar" className="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5 text-xs">
                  <div className="flex flex-wrap gap-2">
                    <div className="relative flex-1 min-w-[200px]">
                      <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
                      <input
                        value={bankSearch}
                        onChange={(e) => {
                          setBankSearch(e.target.value);
                          setBankPage(1);
                        }}
                        placeholder={tx({
                          vi: 'Tìm theo nội dung, chương hoặc mã câu hỏi...',
                          en: 'Search by question text, chapter, or ID...',
                          zh: '按题目内容、章节或编号搜索...',
                        })}
                        className="w-full h-9 pl-8 pr-3 rounded-lg border border-slate-300 bg-white text-xs"
                      />
                    </div>
                    <select
                      value={bankChapterFilter}
                      onChange={(e) => {
                        setBankChapterFilter(e.target.value);
                        setBankPage(1);
                      }}
                      className="h-9 px-2.5 rounded-lg border border-slate-300 bg-white font-semibold max-w-[220px]"
                    >
                      <option value="ALL">
                        {tx({
                          vi: `Tất cả Chương (${courseQuestions.length})`,
                          en: `All Chapters (${courseQuestions.length})`,
                          zh: `全部章节 (${courseQuestions.length})`,
                        })}
                      </option>
                      {chapterGroups.map(([chName, qs]) => (
                        <option key={chName} value={chName}>
                          {chName} ({qs.length})
                        </option>
                      ))}
                    </select>
                    <select
                      value={bankDifficultyFilter}
                      onChange={(e) => {
                        setBankDifficultyFilter(e.target.value as 'ALL' | DifficultyLevel);
                        setBankPage(1);
                      }}
                      className="h-9 px-2.5 rounded-lg border border-slate-300 bg-white font-semibold"
                      aria-label={tx({
                        vi: 'Lọc theo độ khó',
                        en: 'Filter by difficulty',
                        zh: '按难度筛选',
                      })}
                    >
                      <option value="ALL">
                        {tx({ vi: 'Mọi độ khó', en: 'All difficulties', zh: '全部难度' })}
                      </option>
                      <option value="EASY">
                        {tx({ vi: 'Dễ (EASY)', en: 'Easy (EASY)', zh: '容易 (EASY)' })}
                      </option>
                      <option value="MEDIUM">
                        {tx({ vi: 'Trung bình (MEDIUM)', en: 'Medium (MEDIUM)', zh: '中等 (MEDIUM)' })}
                      </option>
                      <option value="HARD">
                        {tx({ vi: 'Khó (HARD)', en: 'Hard (HARD)', zh: '困难 (HARD)' })}
                      </option>
                    </select>
                    {(bankSearch ||
                      bankChapterFilter !== 'ALL' ||
                      bankTypeFilter !== 'ALL' ||
                      bankDifficultyFilter !== 'ALL') && (
                      <button
                        type="button"
                        onClick={() => {
                          setBankSearch('');
                          setBankChapterFilter('ALL');
                          setBankTypeFilter('ALL');
                          setBankDifficultyFilter('ALL');
                          setBankPage(1);
                        }}
                        className="h-9 px-2.5 rounded-lg border border-slate-300 bg-white text-ink-600 hover:bg-slate-100 font-semibold"
                      >
                        {tx({ vi: 'Xóa lọc', en: 'Clear filters', zh: '清除筛选' })}
                      </button>
                    )}
                  </div>

                  <div className="flex flex-wrap gap-1.5">
                    {(
                      [
                        ['ALL', tx({ vi: 'Tất cả', en: 'All', zh: '全部' })],
                        ['SINGLE_CHOICE', tx({ vi: '1 Đáp án', en: 'Single Choice', zh: '单选题' })],
                        ['MULTI_CHOICE', tx({ vi: 'Nhiều ĐA', en: 'Multi Choice', zh: '多选题' })],
                        ['TRUE_FALSE', tx({ vi: 'Đúng / Sai', en: 'True / False', zh: '判断题' })],
                        ['NUMERICAL', tx({ vi: 'Tính toán động', en: 'Dynamic Numerical', zh: '动态计算' })],
                        ['FILL_IN_BLANK', tx({ vi: 'Điền từ', en: 'Fill in Blank', zh: '填空题' })],
                        ['ESSAY', tx({ vi: 'Tự luận Rubric', en: 'Rubric Essay', zh: '评分简答' })],
                      ] as const
                    ).map(([typeVal, label]) => (
                      <button
                        key={typeVal}
                        type="button"
                        onClick={() => {
                          setBankTypeFilter(typeVal);
                          setBankPage(1);
                        }}
                        className={`px-2.5 py-1 rounded-full font-bold text-[11px] border transition ${
                          bankTypeFilter === typeVal
                            ? 'bg-brand-600 text-white border-brand-600'
                            : 'bg-white text-ink-600 border-slate-200 hover:border-brand-300'
                        }`}
                      >
                        {label}
                      </button>
                    ))}
                  </div>
                </div>

                {pagedChapterGroups.length === 0 ? (
                  <div className="p-8 text-center rounded-xl border border-dashed border-slate-300 text-xs text-ink-500">
                    {tx({
                      vi: 'Không tìm thấy câu hỏi nào khớp bộ lọc hiện tại. Hãy đổi bộ lọc hoặc bấm ',
                      en: 'No questions match the current filters. Adjust filters or click ',
                      zh: '没有符合当前筛选条件的题目。请调整筛选或点击 ',
                    })}
                    <strong>
                      {tx({ vi: 'Import Excel', en: 'Import Excel', zh: '导入 Excel' })}
                    </strong>{' '}
                    {tx({
                      vi: 'để nạp câu hỏi mới.',
                      en: 'to add new questions.',
                      zh: '导入新题目。',
                    })}
                  </div>
                ) : (
                  <div className="space-y-4">
                    {pagedChapterGroups.map(([chName, qs]) => {
                      const totalInChapter = filteredChapterCountMap.get(chName) ?? qs.length;
                      return (
                        <div key={chName} className="space-y-2">
                          <div className="flex items-center justify-between px-3 py-1.5 bg-slate-100 rounded-lg text-xs font-extrabold text-ink-800">
                            <span>{chName}</span>
                            <span className="font-mono text-brand-700">
                              {qs.length === totalInChapter
                                ? `${qs.length} ${tx({ vi: 'câu', en: 'qs', zh: '题' })}`
                                : tx({
                                    vi: `${qs.length}/${totalInChapter} câu (trang này)`,
                                    en: `${qs.length}/${totalInChapter} qs (this page)`,
                                    zh: `本页 ${qs.length}/${totalInChapter} 题`,
                                  })}
                            </span>
                          </div>
                          <div className="space-y-2">
                          {qs.map((q) => (
                            <div
                              key={q.id}
                              className="p-3 rounded-xl border border-slate-200 bg-white hover:border-brand-300 transition flex items-start justify-between gap-3 text-xs"
                            >
                              <div className="space-y-1 flex-1">
                                <div className="flex flex-wrap items-center gap-1.5">
                                  <span className="font-mono font-bold px-2 py-0.5 rounded bg-brand-50 text-brand-700 text-[10px]">
                                    {q.type}
                                  </span>
                                  <span className="px-2 py-0.5 rounded bg-slate-100 text-ink-600 font-semibold text-[10px]">
                                    {q.difficulty}
                                  </span>
                                  <span className="font-mono font-bold px-2 py-0.5 rounded bg-slate-100 text-ink-700 text-[10px]">
                                    {q.points}{tx({ vi: 'đ', en: 'pt', zh: '分' })}
                                  </span>
                                  {q.dynamicVars && (
                                    <span className="px-2 py-0.5 rounded bg-support-50 text-support-700 font-bold text-[10px]">
                                      {tx({
                                        vi: 'Biến số động',
                                        en: 'Dynamic Vars',
                                        zh: '动态变量',
                                      })}
                                    </span>
                                  )}
                                  {q.type === 'ESSAY' && (
                                    <span className="px-2 py-0.5 rounded bg-amber-50 text-amber-800 font-bold text-[10px]">
                                      {tx({
                                        vi: `Rubric ${q.gradingRubric?.length ?? 0} ý`,
                                        en: `Rubric (${q.gradingRubric?.length ?? 0} pts)`,
                                        zh: `评分标准 ${q.gradingRubric?.length ?? 0} 项`,
                                      })}
                                    </span>
                                  )}
                                  <span className="font-mono text-[10px] text-ink-400">
                                    #{q.id}
                                  </span>
                                </div>
                                <p className="font-semibold text-ink-900 leading-snug">
                                  {q.content}
                                </p>
                                {q.numericalFormula && (
                                  <p className="text-[11px] font-mono text-support-700">
                                    {tx({ vi: 'CT:', en: 'Formula:', zh: '公式：' })} {q.numericalFormula} {q.numericalUnit ? `(${q.numericalUnit})` : ''}
                                  </p>
                                )}
                                {q.type === 'FILL_IN_BLANK' && q.blankSlots && q.blankSlots.length > 0 && (
                                  <p className="text-[11px] font-mono text-brand-700">
                                    {tx({
                                      vi: 'Đáp án ô trống:',
                                      en: 'Blank answers:',
                                      zh: '填空答案：',
                                    })}{' '}
                                    {q.blankSlots
                                      .map((b, bi) => `#${bi + 1}: ${b.acceptedAnswers.join(' | ')}`)
                                      .join(' ; ')}
                                  </p>
                                )}
                                {q.type === 'ESSAY' && q.sampleAnswer && (
                                  <p className="text-[11px] text-ink-500 line-clamp-1">
                                    {tx({ vi: 'Mẫu:', en: 'Sample:', zh: '参考答案：' })} {q.sampleAnswer}
                                  </p>
                                )}
                              </div>
                              <div className="flex items-center gap-1 shrink-0">
                                <button
                                  type="button"
                                  onClick={() => handleDuplicateQuestion(q)}
                                  className="p-1.5 rounded-lg border border-slate-200 text-ink-600 hover:border-brand-400 hover:text-brand-700"
                                  title={tx({
                                    vi: 'Nhân bản câu hỏi',
                                    en: 'Duplicate question',
                                    zh: '复制题目',
                                  })}
                                >
                                  <Copy className="w-3.5 h-3.5" />
                                </button>
                                <button
                                  type="button"
                                  onClick={() => {
                                    setEditingQuestion(q);
                                    setQuestionModalOpen(true);
                                  }}
                                  className="px-2.5 py-1 rounded-lg border border-slate-200 font-bold text-ink-700 hover:border-brand-400"
                                >
                                  {tx({ vi: 'Sửa', en: 'Edit', zh: '编辑' })}
                                </button>
                                <button
                                  type="button"
                                  onClick={() => deleteQuestion(q.id)}
                                  className="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50"
                                  title={tx({
                                    vi: 'Xóa câu hỏi',
                                    en: 'Delete question',
                                    zh: '删除题目',
                                  })}
                                >
                                  <Trash2 className="w-3.5 h-3.5" />
                                </button>
                              </div>
                            </div>
                          ))}
                        </div>
                      </div>
                    );
                    })}
                    <PaginationBar
                      currentPage={pagedBank.safePage}
                      totalItems={sortedFilteredCourseQuestions.length}
                      pageSize={bankPageSize}
                      onPageChange={setBankPage}
                      onPageSizeChange={(size) => {
                        setBankPageSize(size);
                        setBankPage(1);
                      }}
                      pageSizeOptions={[15, 30, 50, 100]}
                      itemLabel={tx({
                        vi: 'câu hỏi',
                        en: 'questions',
                        zh: '道题目',
                      })}
                    />
                  </div>
                )}
              </div>
            )}
          </div>
        )}

        {/* TAB 5: CHAPTER MASTERY ANALYTICS & CSV EXPORT */}
        {selectedExam && activeTab === 'ANALYTICS_ESSAY' && (
          <div className="space-y-5">
            {/* Shift Switcher Bar */}
            <div className="bg-white rounded-2xl border border-slate-200 shadow-2xs p-3.5 flex flex-wrap items-center justify-between gap-2">
              <span className="text-xs font-extrabold text-ink-800">
                {tx({
                  vi: 'Chọn Ca thi cần xem thống kê & xuất điểm:',
                  en: 'Select Exam Shift to view analytics & export scores:',
                  zh: '选择要查看统计与导出成绩的考试场次：',
                })}
              </span>
              <div className="flex flex-wrap gap-1.5">
                {courseShifts.length === 0 ? (
                  <span className="text-xs text-ink-500">
                    {tx({
                      vi: 'Chưa có Ca thi nào (Đề thi gốc ở Tab 3 vẫn giữ nguyên).',
                      en: 'No exam shifts yet (Base exam in Tab 3 remains intact).',
                      zh: '暂无考试场次（第 3 标签页中的原试卷保持不变）。',
                    })}
                  </span>
                ) : (
                  courseShifts.map((sh) => {
                    const active = selectedShift ? sh.id === selectedShift.id : false;
                    return (
                      <div
                        key={sh.id}
                        className={`inline-flex items-stretch rounded-xl border text-xs font-bold transition overflow-hidden ${
                          active
                            ? 'bg-brand-600 text-white border-brand-600 shadow-xs'
                            : 'bg-slate-50 text-ink-700 border-slate-200 hover:border-brand-300'
                        }`}
                      >
                        <button
                          type="button"
                          onClick={() => setSelectedShiftId(sh.id)}
                          className="px-3 py-1.5"
                        >
                          {sh.title} (PIN {sh.roomPin})
                        </button>
                        <button
                          type="button"
                          title={tx({
                            vi: `Xóa ca thi "${sh.title}" (PIN ${sh.roomPin}) — giữ nguyên Đề thi gốc`,
                            en: `Delete shift "${sh.title}" (PIN ${sh.roomPin}) — keeps base exam`,
                            zh: `删除场次“${sh.title}” (PIN ${sh.roomPin}) — 保留原试卷`,
                          })}
                          aria-label={tx({
                            vi: `Xóa ca thi ${sh.title}`,
                            en: `Delete shift ${sh.title}`,
                            zh: `删除场次 ${sh.title}`,
                          })}
                          onClick={(e) => {
                            e.stopPropagation();
                            if (!requireOfficialOrPrompt()) return;
                            if (
                              !window.confirm(
                                tx({
                                  vi: `Xóa ca thi "${sh.title}" (PIN ${sh.roomPin}) và bài làm của ca này? (Đề thi gốc vẫn được giữ nguyên)`,
                                  en: `Delete shift "${sh.title}" (PIN ${sh.roomPin}) and its attempts? (Base exam will be preserved)`,
                                  zh: `确定删除场次“${sh.title}” (PIN ${sh.roomPin}) 及其答卷吗？（原试卷将保留）`,
                                }),
                              )
                            )
                              return;
                            void deleteShift(sh.id).then((res) => {
                              if (!res.ok) {
                                showToast(
                                  res.error ||
                                    tx({
                                      vi: 'Không thể xóa ca thi.',
                                      en: 'Unable to delete shift.',
                                      zh: '无法删除场次。',
                                    }),
                                );
                              } else {
                                showToast(
                                  tx({
                                    vi: `Đã xóa ca thi "${sh.title}" (Đề thi gốc vẫn còn nguyên).`,
                                    en: `Deleted shift "${sh.title}" (base exam preserved).`,
                                    zh: `已删除场次“${sh.title}”（原试卷保持不变）。`,
                                  }),
                                );
                              }
                            });
                          }}
                          className={`px-2 flex items-center justify-center border-l transition ${
                            active
                              ? 'border-white/20 text-white/80 hover:bg-rose-600 hover:text-white'
                              : 'border-slate-200 text-ink-400 hover:bg-rose-50 hover:text-rose-600'
                          }`}
                        >
                          <Trash2 className="w-3.5 h-3.5" />
                        </button>
                      </div>
                    );
                  })
                )}
              </div>
            </div>

            <div data-tour="analytics-charts-box">
            <Suspense
              fallback={
                <div className="p-6 text-center text-xs text-ink-500">
                  {tx({
                    vi: 'Đang tải biểu đồ phân tích...',
                    en: 'Loading analytics charts...',
                    zh: '正在加载分析图表...',
                  })}
                </div>
              }
            >
              <ExamAnalyticsCharts
                exam={shiftScopedExam ?? selectedExam}
                attempts={shiftScopedAttempts}
                itemAnalysisRows={itemAnalysisRows}
                questions={questions}
              />
            </Suspense>
            </div>

            <div data-tour="analytics-chapter-card" className="bg-white rounded-2xl border border-slate-200 shadow-card p-5 space-y-4">
              <div className="flex flex-wrap items-center justify-between gap-3">
                <div>
                  <h2 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5 flex-wrap">
                    <span>
                      {tx({
                        vi: 'Thống kê Năng lực Sinh viên theo Chương (Chapter Mastery Analytics)',
                        en: 'Chapter Mastery Analytics',
                        zh: '按章节学生掌握度分析 (Chapter Mastery)',
                      })}
                    </span>
                    <InfoHint
                      title={tx({
                        vi: 'Đánh giá mức độ hiểu bài theo từng Chương',
                        en: 'Assess class comprehension by Chapter',
                        zh: '按章节评估班级掌握程度',
                      })}
                      text={tx({
                        vi: '• Tính % số điểm trung bình mà cả lớp đạt được ở riêng từng Chương.\n• Màu Xanh (≥ 70%): Lớp nắm vững. Màu Vàng (50–69%): Mức trung bình. Màu Đỏ (< 50%): Phần kiến thức này lớp làm sai nhiều, thầy/cô nên ôn tập lại trên giảng đường.',
                        en: '• Computes the class average score percentage for each Chapter.\n• Green (≥ 70%): Strong mastery. Yellow (50–69%): Moderate. Red (< 50%): Many mistakes — consider reviewing this chapter in class.',
                        zh: '• 计算全班在各个章节的平均得分率。\n• 绿色 (≥ 70%)：掌握扎实；黄色 (50–69%)：掌握一般；红色 (< 50%)：错误率较高，建议教师在课堂重点复盘讲解。',
                      })}
                    />
                  </h2>
                  <p className="text-xs text-ink-500">
                    {tx({
                      vi: 'Tổng hợp tỷ lệ điểm trung bình ở từng Chương của các bài đã hoàn thành để kịp thời củng cố kiến thức.',
                      en: 'Aggregates average score percentages per chapter across completed submissions for timely review.',
                      zh: '汇总已完成答卷的各章节平均得分率，便于及时查漏补缺。',
                    })}
                  </p>
                </div>
                <div className="flex flex-wrap items-center gap-2">
                  <button
                    type="button"
                    data-tour="analytics-btn-export-xlsx"
                    onClick={() => {
                      void exportExamGradebookXlsx(
                        shiftScopedExam ?? selectedExam,
                        selectedShift ? shiftScopedAttempts : attempts,
                        chapterMasteryStats,
                        questions,
                      );
                    }}
                    className="px-3.5 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1.5"
                  >
                    <FileSpreadsheet className="w-4 h-4" />
                    <span>
                      {tx({
                        vi: 'Xuất Excel (.xlsx)',
                        en: 'Export Excel (.xlsx)',
                        zh: '导出 Excel (.xlsx)',
                      })}
                    </span>
                    <InfoHint
                      title={tx({
                        vi: 'Tải Sổ điểm Excel 3 trang (Khuyên dùng)',
                        en: 'Download 3-Sheet Excel Gradebook (Recommended)',
                        zh: '下载 3 工作表 Excel 成绩单（推荐）',
                      })}
                      text={tx({
                        vi: '• Xuất file Excel (.xlsx) đẹp chuẩn văn phòng gồm 3 sheet riêng:\n  1) Tổng hợp chung ca thi\n  2) Bảng điểm chi tiết từng sinh viên\n  3) Thống kê theo từng Chương để lưu hồ sơ khoa/bộ môn.',
                        en: '• Exports a formatted Excel (.xlsx) workbook with 3 sheets:\n  1) Shift summary\n  2) Per-student detailed scores\n  3) Per-chapter statistics for department records.',
                        zh: '• 导出规范的 Excel (.xlsx) 成绩册，包含 3 个独立工作表：\n  1) 场次总览\n  2) 学生明细成绩表\n  3) 各章节统计，便于院系归档。',
                      })}
                    />
                  </button>
                  <button
                    type="button"
                    data-tour="analytics-btn-export-csv"
                    onClick={() => {
                      const activeExportExam = shiftScopedExam ?? selectedExam;
                      const csv = buildExamCsvContent(
                        activeExportExam,
                        selectedShift ? shiftScopedAttempts : attempts,
                        chapterMasteryStats,
                        questions,
                      );
                      downloadTextFile(
                        `VNE_BangDiem_${activeExportExam.roomPin}.csv`,
                        csv,
                        'text/csv;charset=utf-8;',
                      );
                    }}
                    className="px-3.5 py-2 rounded-xl bg-support-600 hover:bg-support-700 text-white text-xs font-bold flex items-center gap-1.5"
                  >
                    <Download className="w-4 h-4" />
                    <span>
                      {tx({
                        vi: 'Xuất CSV (.csv)',
                        en: 'Export CSV (.csv)',
                        zh: '导出 CSV (.csv)',
                      })}
                    </span>
                    <InfoHint
                      title={tx({
                        vi: 'Tải file bảng dữ liệu nhẹ (.csv)',
                        en: 'Download lightweight CSV table (.csv)',
                        zh: '下载轻量级表格文件 (.csv)',
                      })}
                      text={tx({
                        vi: '• File văn bản dạng bảng (phân tách dấu phẩy, có sẵn mã UTF-8 để không lỗi font tiếng Việt).\n• Phù hợp khi thầy/cô cần nạp điểm nhanh vào cổng đào tạo hoặc hệ thống LMS của trường.',
                        en: '• Comma-separated UTF-8 text file for clean character encoding.\n• Ideal for quick score import into university portals or LMS platforms.',
                        zh: '• 带 UTF-8 编码的逗号分隔文本表格，避免乱码。\n• 适合快速将成绩导入教务系统或学校 LMS 平台。',
                      })}
                    />
                  </button>
                </div>
              </div>

              {chapterMasteryStats.length === 0 ? (
                <p className="text-xs text-ink-500 py-4">
                  {tx({
                    vi: 'Chưa có bài thi đã nộp trong ca này để thống kê theo chương.',
                    en: 'No submitted attempts in this shift yet for chapter analytics.',
                    zh: '本场次暂无已提交答卷，无法生成章节统计。',
                  })}
                </p>
              ) : (
                <div className="space-y-3">
                  {chapterMasteryStats.map((st) => (
                    <div key={st.chapterCategory} className="space-y-1">
                      <div className="flex items-center justify-between text-xs font-bold">
                        <span className="text-ink-900">{st.chapterCategory}</span>
                        <span className="font-mono text-brand-700">
                          {st.masteryPercent}% ({st.earnedPoints}/{st.maxPoints}
                          {tx({ vi: 'đ', en: 'pts', zh: '分' })} • {st.totalGradedQuestions}{' '}
                          {tx({ vi: 'lượt', en: 'graded', zh: '题次' })})
                        </span>
                      </div>
                      <div className="h-3 rounded-full bg-slate-100 overflow-hidden">
                        <div
                          style={{ width: `${Math.min(100, st.masteryPercent)}%` }}
                          className={`h-full rounded-full ${
                            st.masteryPercent >= 70
                              ? 'bg-support-600'
                              : st.masteryPercent >= 50
                                ? 'bg-amber-500'
                                : 'bg-rose-500'
                          }`}
                        />
                      </div>
                    </div>
                  ))}
                </div>
              )}
            </div>

            {/* Item Analysis Card */}
            <div className="bg-white rounded-2xl border border-slate-200 shadow-card p-5 space-y-3">
              <div className="flex flex-wrap items-center justify-between gap-2.5">
                <div>
                  <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5 flex-wrap">
                    <span>
                      {tx({
                        vi: 'Phân tích Chất lượng Câu hỏi (Item Analysis)',
                        en: 'Question Quality & Item Analysis',
                        zh: '试题质量与区分度分析 (Item Analysis)',
                      })}
                    </span>
                    <InfoHint
                      title={tx({
                        vi: 'Cách đọc Độ khó (p) & Độ phân cách (D) chuẩn khảo thí',
                        en: 'Reading Difficulty (p) & Discrimination (D) metrics',
                        zh: '如何解读难度 (p) 与区分度 (D) 指标',
                      })}
                      text={tx({
                        vi: '• Tỷ lệ đúng (p): % sinh viên trả lời đúng câu đó. Nếu p < 20% ("Cần rà soát"), có thể câu hỏi bị lỗi đề hoặc nhầm đáp án gốc.\n• Độ phân cách (D): Đo xem câu hỏi có tách được sinh viên giỏi với nhóm yếu hay không. D < 0 nghĩa là nhóm yếu làm đúng nhiều hơn nhóm giỏi — dấu hiệu rất rõ của câu sai đáp án.',
                        en: '• Correct rate (p): % of students answering correctly. If p < 20% ("Needs Review"), the prompt or answer key may have an error.\n• Discrimination index (D): Measures how well the item separates high vs. low performers. D < 0 means lower-scoring students answered better — a strong sign of a miskeyed answer.',
                        zh: '• 正确率 (p)：答对该题的学生比例。若 p < 20%（“待核查”），可能存在题干有误或标准答案标错。\n• 区分度 (D)：衡量试题区分高分组与低分组的能力。D < 0 表示低分组正确率反而高于高分组，通常是答案设置错误的重要信号。',
                      })}
                    />
                  </h3>
                  <p className="text-xs text-ink-500">
                    {tx({
                      vi: 'Sắp xếp từ câu có tỷ lệ làm đúng thấp nhất lên cao nhất; cho phép sửa đáp án gốc và chấm lại toàn bộ ca thi chỉ với 1 chạm.',
                      en: 'Sorted from lowest to highest correct rate; edit any answer key and regrade the entire shift in 1 click.',
                      zh: '按正确率从低到高排序；支持一键修改原题答案并重新批改整场答卷。',
                    })}
                  </p>
                </div>
                <button
                  type="button"
                  disabled={regradingExam || !selectedExam}
                  onClick={() => {
                    if (!requireOfficialOrPrompt() || !selectedExam) return;
                    setRegradingExam(true);
                    void regradeExamAttempts(selectedExam.id, selectedShift?.id).then((res) => {
                      setRegradingExam(false);
                      showToast(
                        tx({
                          vi: `Đã chấm lại toàn bộ ${res.regradedCount} bài đã nộp theo đáp án mới nhất!`,
                          en: `Regraded all ${res.regradedCount} submitted attempts using the latest answer keys!`,
                          zh: `已按最新标准答案重新批改全部 ${res.regradedCount} 份已交答卷！`,
                        }),
                      );
                    });
                  }}
                  className="h-9 px-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-50 text-white text-xs font-bold flex items-center gap-1.5 shadow-xs shrink-0"
                >
                  <RefreshCw className={`w-3.5 h-3.5 ${regradingExam ? 'animate-spin' : ''}`} />
                  <span>
                    {regradingExam
                      ? tx({ vi: 'Đang chấm lại...', en: 'Regrading...', zh: '重新批改中...' })
                      : tx({
                          vi: 'Chấm lại toàn bộ ca thi',
                          en: 'Regrade Entire Shift',
                          zh: '重新批改本场全部答卷',
                        })}
                  </span>
                </button>
              </div>
              {(() => {
                const suspectItems = itemAnalysisRows.filter(
                  (r) =>
                    r.correctRatePercent < 20 ||
                    (r.discriminationIndex !== null && r.discriminationIndex < 0),
                );
                if (suspectItems.length === 0) return null;
                return (
                  <div className="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-900 flex items-start gap-2">
                    <AlertTriangle className="w-4 h-4 text-rose-600 shrink-0 mt-0.5" />
                    <div>
                      <strong>
                        {tx({
                          vi: 'Cảnh báo Hậu kiểm Khảo thí:',
                          en: 'Post-Exam Quality Alert:',
                          zh: '考后质量核查预警：',
                        })}
                      </strong>{' '}
                      {tx({ vi: 'Phát hiện', en: 'Detected', zh: '发现' })}{' '}
                      <strong>
                        {suspectItems.length}{' '}
                        {tx({ vi: 'câu hỏi', en: 'questions', zh: '道题目' })}
                      </strong>{' '}
                      {tx({
                        vi: 'có tỷ lệ đúng dưới 20% hoặc Độ phân cách âm (',
                        en: 'with correct rate under 20% or negative discrimination (',
                        zh: '正确率低于 20% 或区分度为负（',
                      })}
                      <em>D &lt; 0</em>{' '}
                      {tx({
                        vi: '— sinh viên điểm cao làm sai nhiều hơn sinh viên điểm thấp). Thầy/cô nên bấm ',
                        en: '— high scorers missed it more often than low scorers). Click ',
                        zh: '— 高分考生错得比低分考生更多）。建议点击下方 ',
                      })}
                      <strong>
                        {tx({
                          vi: 'Sửa & Chấm lại',
                          en: 'Edit & Regrade',
                          zh: '修改并重批',
                        })}
                      </strong>{' '}
                      {tx({
                        vi: 'ở bảng dưới để kiểm tra khóa đáp án!',
                        en: 'in the table below to verify the answer key!',
                        zh: '核对标准答案！',
                      })}
                    </div>
                  </div>
                );
              })()}
              {itemAnalysisRows.length === 0 ? (
                <p className="text-xs text-ink-500 py-3">
                  {tx({
                    vi: 'Chưa có bài thi đã nộp để tính độ khó và độ phân cách từng câu.',
                    en: 'No submitted attempts yet to compute item difficulty and discrimination.',
                    zh: '暂无已提交答卷，无法计算单题难度与区分度。',
                  })}
                </p>
              ) : (
                <div className="space-y-3">
                  <div className="flex flex-wrap items-center gap-2 text-xs">
                    <div className="relative flex-1 min-w-[200px]">
                      <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
                      <input
                        value={itemSearch}
                        onChange={(e) => {
                          setItemSearch(e.target.value);
                          setItemPage(1);
                        }}
                        placeholder={tx({
                          vi: 'Tìm theo nội dung câu hỏi hoặc chương...',
                          en: 'Search by question text or chapter...',
                          zh: '按题目内容或章节搜索...',
                        })}
                        className="w-full h-9 pl-8 pr-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-xs"
                      />
                    </div>
                    <select
                      value={itemStatusFilter}
                      onChange={(e) => {
                        setItemStatusFilter(
                          e.target.value as 'ALL' | 'SUSPECT' | 'POOR' | 'GOOD' | 'EASY',
                        );
                        setItemPage(1);
                      }}
                      className="h-9 px-3 rounded-xl border border-slate-200 bg-white font-semibold"
                    >
                      <option value="ALL">
                        {tx({
                          vi: `Tất cả mức đánh giá (${itemAnalysisRows.length})`,
                          en: `All ratings (${itemAnalysisRows.length})`,
                          zh: `全部评级 (${itemAnalysisRows.length})`,
                        })}
                      </option>
                      <option value="SUSPECT">
                        {tx({
                          vi: 'Nghi sai / Cần rà soát',
                          en: 'Suspect / Needs review',
                          zh: '疑似有误 / 待核查',
                        })}
                      </option>
                      <option value="POOR">
                        {tx({
                          vi: 'Phân hóa kém',
                          en: 'Poor discrimination',
                          zh: '区分度较差',
                        })}
                      </option>
                      <option value="GOOD">
                        {tx({
                          vi: 'Đạt chuẩn',
                          en: 'Good',
                          zh: '达标',
                        })}
                      </option>
                      <option value="EASY">
                        {tx({
                          vi: 'Quá dễ',
                          en: 'Too easy',
                          zh: '过于简单',
                        })}
                      </option>
                    </select>
                    {(itemSearch || itemStatusFilter !== 'ALL') && (
                      <button
                        type="button"
                        onClick={() => {
                          setItemSearch('');
                          setItemStatusFilter('ALL');
                          setItemPage(1);
                        }}
                        className="h-9 px-3 rounded-xl border border-slate-200 bg-white text-ink-600 hover:bg-slate-50 font-semibold"
                      >
                        {tx({ vi: 'Xóa lọc', en: 'Clear filters', zh: '清除筛选' })}
                      </button>
                    )}
                  </div>

                  {filteredItemAnalysisRows.length === 0 ? (
                    <p className="text-xs text-ink-500 py-4 text-center border border-dashed border-slate-200 rounded-xl">
                      {tx({
                        vi: 'Không có câu hỏi nào khớp điều kiện lọc.',
                        en: 'No questions match the filter criteria.',
                        zh: '没有符合筛选条件的题目。',
                      })}
                    </p>
                  ) : (
                    <>
                      <div className="overflow-x-auto border border-slate-200 rounded-xl">
                        <table className="w-full text-left border-collapse text-xs">
                          <thead>
                            <tr className="bg-slate-50 border-b border-slate-200 text-ink-600 font-bold">
                              <th className="py-2.5 px-3">
                                {tx({ vi: 'Câu hỏi', en: 'Question', zh: '题目' })}
                              </th>
                              <th className="py-2.5 px-3">
                                {tx({ vi: 'Chương', en: 'Chapter', zh: '章节' })}
                              </th>
                              <th className="py-2.5 px-3 text-center">
                                {tx({ vi: 'Lượt thi', en: 'Attempts', zh: '作答人次' })}
                              </th>
                              <th className="py-2.5 px-3 text-center">
                                {tx({ vi: 'Tỷ lệ đúng (p)', en: 'Correct (p)', zh: '正确率 (p)' })}
                              </th>
                              <th className="py-2.5 px-3 text-center">
                                {tx({ vi: 'Phân cách (D)', en: 'Discrim. (D)', zh: '区分度 (D)' })}
                              </th>
                              <th className="py-2.5 px-3 text-right">
                                {tx({ vi: 'Đánh giá', en: 'Rating', zh: '评估' })}
                              </th>
                              <th className="py-2.5 px-3 text-right">
                                {tx({ vi: 'Hành động', en: 'Action', zh: '操作' })}
                              </th>
                            </tr>
                          </thead>
                          <tbody className="divide-y divide-slate-100">
                            {pagedItemAnalysis.pageItems.map((row) => {
                        const qObj = questions.find((q) => q.id === row.questionId);
                        const isSuspect =
                          row.correctRatePercent < 20 ||
                          (row.discriminationIndex !== null && row.discriminationIndex < 0);
                        const localizedStatusTag =
                          row.statusTag === 'Cần rà soát'
                            ? tx({ vi: 'Cần rà soát', en: 'Needs review', zh: '待核查' })
                            : row.statusTag === 'Phân hóa kém'
                              ? tx({ vi: 'Phân hóa kém', en: 'Poor discrimination', zh: '区分度较差' })
                              : row.statusTag === 'Quá dễ'
                                ? tx({ vi: 'Quá dễ', en: 'Too easy', zh: '过于简单' })
                                : tx({ vi: 'Tốt', en: 'Good', zh: '良好' });
                        return (
                          <tr
                            key={row.questionId}
                            className={isSuspect ? 'bg-rose-50/40 hover:bg-rose-50/70' : 'hover:bg-slate-50/70'}
                          >
                            <td className="py-2.5 px-3 max-w-[320px]">
                              <p className="font-semibold text-ink-900 line-clamp-2">{row.content}</p>
                            </td>
                            <td className="py-2.5 px-3 text-[11px] text-ink-600 whitespace-nowrap">
                              {row.chapterCategory}
                            </td>
                            <td className="py-2.5 px-3 text-center font-mono">{row.attemptCount}</td>
                            <td className="py-2.5 px-3 text-center font-mono font-bold text-ink-900">
                              {row.correctRatePercent}%
                            </td>
                            <td
                              className={`py-2.5 px-3 text-center font-mono ${
                                row.discriminationIndex !== null && row.discriminationIndex < 0
                                  ? 'text-rose-700 font-extrabold'
                                  : 'text-ink-700'
                              }`}
                            >
                              {row.discriminationIndex !== null ? row.discriminationIndex.toFixed(2) : '—'}
                            </td>
                            <td className="py-2.5 px-3 text-right whitespace-nowrap">
                              <span
                                className={`px-2 py-0.5 rounded-full text-[10px] font-bold ${
                                  row.statusTag === 'Cần rà soát' || isSuspect
                                    ? 'bg-rose-100 text-rose-800'
                                    : row.statusTag === 'Phân hóa kém'
                                      ? 'bg-amber-100 text-amber-800'
                                      : row.statusTag === 'Quá dễ'
                                        ? 'bg-sky-100 text-sky-800'
                                        : 'bg-support-100 text-support-800'
                                }`}
                              >
                                {isSuspect
                                  ? tx({
                                      vi: 'Nghi sai đáp án / Cần sửa',
                                      en: 'Suspect Key / Needs Fix',
                                      zh: '疑似答案有误 / 待修改',
                                    })
                                  : localizedStatusTag}
                              </span>
                            </td>
                            <td className="py-2.5 px-3 text-right whitespace-nowrap">
                              {qObj && (
                                <button
                                  type="button"
                                  onClick={() => {
                                    if (!requireOfficialOrPrompt()) return;
                                    setEditingQuestion(qObj);
                                    setQuestionModalOpen(true);
                                  }}
                                  className="px-2.5 py-1 rounded-lg border border-brand-200 bg-brand-50 hover:bg-brand-100 text-brand-700 font-bold text-[11px]"
                                >
                                  {tx({
                                    vi: 'Sửa & Chấm lại',
                                    en: 'Edit & Regrade',
                                    zh: '修改并重批',
                                  })}
                                </button>
                              )}
                            </td>
                          </tr>
                              );
                            })}
                          </tbody>
                        </table>
                      </div>
                      <PaginationBar
                        currentPage={pagedItemAnalysis.safePage}
                        totalItems={filteredItemAnalysisRows.length}
                        pageSize={itemPageSize}
                        onPageChange={setItemPage}
                        onPageSizeChange={(size) => {
                          setItemPageSize(size);
                          setItemPage(1);
                        }}
                        pageSizeOptions={[10, 20, 50]}
                        itemLabel={tx({ vi: 'câu hỏi', en: 'questions', zh: '道题目' })}
                      />
                    </>
                  )}
                </div>
              )}
            </div>

            {/* Per-Student Per-Question Matrix */}
            <div data-tour="analytics-student-matrix">
            <Suspense
              fallback={
                <div className="p-6 text-center text-xs text-ink-500">
                  {tx({
                    vi: 'Đang tải ma trận kết quả...',
                    en: 'Loading student-question matrix...',
                    zh: '正在加载作答结果矩阵...',
                  })}
                </div>
              }
            >
              <StudentQuestionMatrixCard
                exam={shiftScopedExam ?? selectedExam}
                attempts={shiftScopedAttempts}
                questions={questions}
              />
            </Suspense>
            </div>

            <div data-tour="analytics-essay-card" className="bg-white rounded-2xl border border-slate-200 shadow-card p-5 space-y-3">
              {(() => {
                const qTypeMap = new Map(questions.map((q) => [q.id, q.type]));
                const essayAttempts = (
                  selectedShift
                    ? shiftScopedAttempts
                    : attempts.filter((a) => a.examId === selectedExam.id)
                ).filter((a) =>
                  a.assignedQuestions.some(
                    (s) => qTypeMap.get(s.questionId) === 'ESSAY',
                  ),
                );
                const essayTerm = essaySearch.trim().toLowerCase();
                const filteredEssayAttempts = essayTerm
                  ? essayAttempts.filter((a) =>
                      `${a.studentCode} ${a.studentName}`
                        .toLowerCase()
                        .includes(essayTerm),
                    )
                  : essayAttempts;
                const pagedEssays = paginateSlice(
                  filteredEssayAttempts,
                  essayPage,
                  essayPageSize,
                );
                return (
                  <>
                    <div className="flex flex-wrap items-center justify-between gap-2">
                      <h3 className="text-sm font-extrabold text-ink-900">
                        {tx({
                          vi: `Danh sách Bài thi có Câu Tự luận Ngắn (${essayAttempts.length}) — Rà soát Highlight & Làm giàu Rubric`,
                          en: `Submissions with Short Essay Questions (${essayAttempts.length}) — Highlight Review & Rubric Tuning`,
                          zh: `含简答题答卷列表 (${essayAttempts.length}) — 关键词高亮复核与评分标准优化`,
                        })}
                      </h3>
                      {essayAttempts.length > 0 && (
                        <div className="relative w-full sm:w-64">
                          <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
                          <input
                            value={essaySearch}
                            onChange={(e) => {
                              setEssaySearch(e.target.value);
                              setEssayPage(1);
                            }}
                            placeholder={tx({
                              vi: 'Tìm MSSV hoặc họ tên...',
                              en: 'Search Student ID or name...',
                              zh: '搜索学号或姓名...',
                            })}
                            className="w-full h-8 pl-8 pr-3 rounded-lg border border-slate-200 bg-slate-50 focus:bg-white text-xs"
                          />
                        </div>
                      )}
                    </div>
                    {essayAttempts.length === 0 ? (
                      <p className="text-xs text-ink-500 py-3">
                        {tx({
                          vi: 'Ca thi này không có bài thi nào chứa câu hỏi Tự luận ngắn (ESSAY).',
                          en: 'No submissions in this shift contain Short Essay (ESSAY) questions.',
                          zh: '本场次中没有包含简答题 (ESSAY) 的答卷。',
                        })}
                      </p>
                    ) : filteredEssayAttempts.length === 0 ? (
                      <p className="text-xs text-ink-500 py-4 text-center border border-dashed border-slate-200 rounded-xl">
                        {tx({
                          vi: `Không có bài thi nào khớp từ khóa "${essaySearch}".`,
                          en: `No submissions match "${essaySearch}".`,
                          zh: `没有匹配“${essaySearch}”的答卷。`,
                        })}
                      </p>
                    ) : (
                      <>
                        <div className="divide-y divide-slate-100">
                          {pagedEssays.pageItems.map((a) => (
                            <div
                              key={a.id}
                              className="py-3 flex flex-wrap items-center justify-between gap-2 text-xs"
                            >
                              <div>
                                <span className="font-bold text-ink-900">
                                  {a.studentName} ({a.studentCode})
                                </span>
                                <span className="text-ink-500 ml-2">
                                  {tx({
                                    vi: 'Điểm tự luận Rubric:',
                                    en: 'Rubric essay score:',
                                    zh: '简答题得分：',
                                  })}{' '}
                                  <strong className="font-mono text-brand-700">
                                    {a.essayScore}{tx({ vi: 'đ', en: 'pts', zh: '分' })}
                                  </strong>{' '}
                                  •{' '}
                                  {tx({
                                    vi: 'Tổng hệ 10:',
                                    en: 'Total (scale 10):',
                                    zh: '10 分制总分：',
                                  })}{' '}
                                  <strong className="font-mono">{a.scale10Score.toFixed(2)}</strong>
                                </span>
                              </div>
                              <button
                                type="button"
                                onClick={() => setEssayModalAttemptId(a.id)}
                                className="px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold"
                              >
                                {tx({
                                  vi: 'Mở Highlight & Chấm lại',
                                  en: 'Review Highlights & Regrade',
                                  zh: '查看高亮并复核评分',
                                })}
                              </button>
                            </div>
                          ))}
                        </div>
                        <PaginationBar
                          currentPage={pagedEssays.safePage}
                          totalItems={filteredEssayAttempts.length}
                          pageSize={essayPageSize}
                          onPageChange={setEssayPage}
                          onPageSizeChange={(size) => {
                            setEssayPageSize(size);
                            setEssayPage(1);
                          }}
                          pageSizeOptions={[10, 20, 50]}
                          itemLabel={tx({
                            vi: 'bài thi tự luận',
                            en: 'essay attempts',
                            zh: '份简答题答卷',
                          })}
                        />
                      </>
                    )}
                  </>
                );
              })()}
            </div>
          </div>
        )}

        {/* TAB 6: EMAIL LOGS */}
        {activeTab === 'EMAILS' && (
          <Suspense
            fallback={
              <div className="p-6 text-center text-xs text-ink-500">
                {tx({
                  vi: 'Đang tải nhật ký Email...',
                  en: 'Loading email logs...',
                  zh: '正在加载邮件记录...',
                })}
              </div>
            }
          >
            <EmailLogsTabPanel
              emailLogs={emailLogs}
              onOpenTestMailer={() => {
                const defaultEmail = isDemoMode
                  ? ''
                  : selectedExam?.instructorEmail || instructorUser?.email || '';
                setTestMailerEmail(defaultEmail);
                setTestMailerError('');
                setTestMailerSuccess('');
                setTestMailerModalOpen(true);
                if (isDemoMode) {
                  setTestMailerQuota({ loading: true, allowed: true });
                  void checkDemoMailerQuota().then((q) => {
                    setTestMailerQuota({
                      loading: false,
                      allowed: q.allowed,
                      alreadyTestedRecipient: q.alreadyTestedRecipient,
                      message: q.message,
                    });
                  });
                } else {
                  setTestMailerQuota({ loading: false, allowed: true });
                }
              }}
            />
          </Suspense>
        )}

        {/* TAB 7: LIVE GAME, MINIGAME & QUICK POLL */}
        {activeTab === 'LIVE_GAME' && (
          <Suspense
            fallback={
              <div className="p-6 text-center text-xs text-ink-500">
                {tx({
                  vi: 'Đang tải Live Game & Công cụ lớp học...',
                  en: 'Loading Live Game & Classroom Tools...',
                  zh: '正在加载互动游戏与课堂工具...',
                })}
              </div>
            }
          >
            <LiveGameHubTabPanel
              courses={courses}
              exams={exams}
              allQuestions={questions}
              selectedCourse={selectedCourse}
              selectedExam={selectedExam}
              courseQuestions={courseQuestions}
              isDemoMode={isDemoMode}
              instructorUser={instructorUser}
              onRequireOfficialLogin={() => {
                requireOfficialOrPrompt();
              }}
              onOpenGameModal={setGameModalConfig}
              onSaveToCourseBank={(courseId, _chapter, qs) => {
                if (!requireOfficialOrPrompt()) return;
                importQuestionsBulk(qs, { mode: 'APPEND', courseId });
                setSelectedCourseId(courseId);
              }}
              onCreateCourseQuick={async (code, name) => {
                if (!requireOfficialOrPrompt()) return null;
                const created = addCourse({
                  code,
                  name,
                  semester: 'HK1',
                  credits: 3,
                });
                setSelectedCourseId(created.id);
                return created;
              }}
              onToast={showToast}
              studioInitialDeck={studioInitialDeck}
            />
          </Suspense>
        )}

        {/* TAB 8: SMART QR ATTENDANCE */}
        {activeTab === 'ATTENDANCE' && (
          <Suspense
            fallback={
              <div className="p-6 text-center text-xs text-ink-500">
                {tx({
                  vi: 'Đang tải mô-đun Điểm danh...',
                  en: 'Loading Attendance module...',
                  zh: '正在加载扫码签到模块...',
                })}
              </div>
            }
          >
            <AttendanceTabPanel
              defaultInstructorName={instructorUser?.name ?? ''}
              onToast={showToast}
            />
          </Suspense>
        )}

        {/* TAB 9: UNIFIED GRADEBOOK */}
        {activeTab === 'GRADEBOOK' && (
          <Suspense
            fallback={
              <div className="p-6 text-center text-xs text-ink-500">
                {tx({
                  vi: 'Đang tải Sổ điểm tổng hợp...',
                  en: 'Loading Unified Gradebook...',
                  zh: '正在加载综合成绩单...',
                })}
              </div>
            }
          >
            <UnifiedGradebookPanel onToast={showToast} />
          </Suspense>
        )}

        {/* TAB 10: PEER REVIEW & PRESENTATION */}
        {activeTab === 'PEER_REVIEW' && (
          <Suspense
            fallback={
              <div className="p-6 text-center text-xs text-ink-500">
                {tx({
                  vi: 'Đang tải Chấm thuyết trình nhóm...',
                  en: 'Loading Group Presentation & Peer Review...',
                  zh: '正在加载小组展示与同伴互评...',
                })}
              </div>
            }
          >
            <PeerReviewTabPanel />
          </Suspense>
        )}

        {/* TAB 11: GROUP DISCUSSION (PADLET-STYLE) */}
        {activeTab === 'GROUP_DISCUSSION' && (
          <Suspense
            fallback={
              <div className="p-6 text-center text-xs text-ink-500">
                {tx({
                  vi: 'Đang tải Bảng thảo luận nhóm...',
                  en: 'Loading Group Discussion Board...',
                  zh: '正在加载小组讨论板...',
                })}
              </div>
            }
          >
            <DiscussionHubPanel embeddedInAdmin />
          </Suspense>
        )}

        {/* TAB 12: LMS & STUDENT REVIEW PORTAL */}
        {activeTab === 'LMS' && (
          <Suspense
            fallback={
              <div className="p-6 text-center text-xs text-ink-500">
                {tx({
                  vi: 'Đang tải Hệ thống LMS...',
                  en: 'Loading LMS Portal...',
                  zh: '正在加载 LMS 系统...',
                })}
              </div>
            }
          >
            <LmsInstructorPanel selectedCourseId={selectedCourseId} />
          </Suspense>
        )}

        {/* TAB 13: ACADEMY PRO SUITE (DROPDOWN OF 5 INTERNATIONAL MODULES) */}
        {activeTab === 'ACADEMY_PRO' && (
          <Suspense
            fallback={
              <div className="p-6 text-center text-xs text-ink-500">
                {tx({
                  vi: 'Đang tải Bộ công cụ Học thuật Pro...',
                  en: 'Loading Academic Pro Suite...',
                  zh: '正在加载教学进阶套件...',
                })}
              </div>
            }
          >
            <AcademyProHubPanel
              activeTool={academyProTool}
              onSelectTool={setAcademyProTool}
              selectedCourse={selectedCourse}
              questions={courseQuestions}
              attempts={attempts}
            />
          </Suspense>
        )}
          </>
        )}
      </main>

      {selectedCourse && aiAuthoringOpen && (
        <Suspense fallback={null}>
          <AiAuthoringModal
            isOpen={aiAuthoringOpen}
            courseId={selectedCourse.id}
            existingChapters={chapterGroups.map(([name]) => name)}
            onClose={() => setAiAuthoringOpen(false)}
            onImportQuestions={async (qs) => {
              importQuestionsBulk(qs, { mode: 'APPEND', courseId: selectedCourse.id });
              showToast(
                tx({
                  vi: `Đã nạp ${qs.length} câu hỏi AI vào Ngân hàng!`,
                  en: `Imported ${qs.length} AI-generated questions into the Bank!`,
                  zh: `已将 ${qs.length} 道 AI 生成题目导入题库！`,
                }),
              );
            }}
          />
        </Suspense>
      )}

      {selectedCourse && questionModalOpen && (
        <Suspense fallback={null}>
          <QuestionEditorModal
            key={`${editingQuestion?.id ?? 'new'}_${questionModalDefaultChapter ?? ''}`}
            isOpen={questionModalOpen}
            courseId={selectedCourse.id}
            existingChapters={chapterGroups.map(([name]) => name)}
            defaultChapter={questionModalDefaultChapter}
            initialQuestion={editingQuestion}
            onClose={() => setQuestionModalOpen(false)}
            onSave={async (q) => {
              await upsertQuestion(q);
              const isExistingUsedInExam =
                Boolean(editingQuestion) &&
                Boolean(selectedExam) &&
                attempts.some(
                  (a) =>
                    a.examId === selectedExam?.id &&
                    (a.status === 'SUBMITTED' || a.status === 'AUTO_SUBMITTED') &&
                    a.assignedQuestions.some((s) => s.questionId === q.id),
                );
              if (isExistingUsedInExam && selectedExam) {
                const res = await regradeExamAttempts(selectedExam.id, selectedShift?.id);
                showToast(
                  tx({
                    vi: `Đã cập nhật đáp án câu hỏi và tự động chấm lại ${res.regradedCount} bài đã nộp!`,
                    en: `Updated question answer key and auto-regraded ${res.regradedCount} submitted attempts!`,
                    zh: `已更新题目答案并自动重批 ${res.regradedCount} 份已交答卷！`,
                  }),
                );
              } else {
                showToast(
                  tx({
                    vi: 'Đã lưu câu hỏi vào ngân hàng.',
                    en: 'Saved question to bank.',
                    zh: '已将题目保存至题库。',
                  }),
                );
              }
            }}
          />
        </Suspense>
      )}

      {selectedCourse && excelModalOpen && (
        <Suspense fallback={null}>
          <ExcelQuestionBankModal
            open={excelModalOpen}
          onClose={() => setExcelModalOpen(false)}
          course={selectedCourse}
          courseQuestions={courseQuestions}
          examTitle={selectedExam?.title || selectedCourse.name}
          selectedTemplateTypes={bankTemplateTypes}
          onChangeSelectedTemplateTypes={setBankTemplateTypes}
          onConfirmImport={(imported, opts) => {
            const summary = importQuestionsBulk(imported, {
              mode: opts.mode,
              courseId: selectedCourse.id,
              syncExamId: opts.syncChapters ? selectedExam?.id : undefined,
            });
            showToast(
              tx({
                vi: `Đã thêm ${summary.addedCount} câu, cập nhật ${summary.updatedCount} câu${
                  summary.syncedChapters > 0
                    ? ` (+${summary.syncedChapters} Chương mới vào Ma trận đề)`
                    : ''
                }.`,
                en: `Added ${summary.addedCount} questions, updated ${summary.updatedCount}${
                  summary.syncedChapters > 0
                    ? ` (+${summary.syncedChapters} new chapters synced to Exam Matrix)`
                    : ''
                }.`,
                zh: `已新增 ${summary.addedCount} 题，更新 ${summary.updatedCount} 题${
                  summary.syncedChapters > 0
                    ? `（已同步 ${summary.syncedChapters} 个新章节至组卷矩阵）`
                    : ''
                }。`,
              }),
            );
          }}
          />
        </Suspense>
      )}

      {selectedExam && essayModalAttemptId && (
        <Suspense fallback={null}>
          <EssayGradingModal
            isOpen={Boolean(essayModalAttemptId)}
            examId={selectedExam.id}
            attempt={essayAttemptTarget}
            questions={questions}
            onClose={() => setEssayModalAttemptId(null)}
            onOverrideScore={overrideEssayScore}
            onEnrichRubricAndRegrade={enrichRubricAndRegradeExam}
          />
        </Suspense>
      )}

      {/* Paper Exam (.docx + OMR) Export Modal */}
      {paperExportOpen && selectedExam && (
        <Suspense fallback={null}>
          <PaperExamExportModal
            open={paperExportOpen}
            exam={selectedExam}
            course={selectedCourse}
            allQuestions={questions}
            onClose={() => setPaperExportOpen(false)}
            onSuccessToast={(msg) => showToast(msg)}
          />
        </Suspense>
      )}

      {/* Camera OMR Sheet Scanner Modal (Batch 6) */}
      {omrScannerOpen && selectedExam && (
        <Suspense fallback={null}>
          <OmrSheetScannerModal
            open={omrScannerOpen}
            exam={selectedExam}
            questions={questions}
            onClose={() => setOmrScannerOpen(false)}
            onSavedSuccess={(msg) => {
              showToast(msg);
            }}
          />
        </Suspense>
      )}

      {/* Preview Mode Simulator Modal */}
      {previewOpen && (
        <div className="fixed inset-0 z-[95] bg-ink-900/70 flex items-center justify-center p-3 sm:p-4">
          <div className="w-full max-w-sm bg-white rounded-[28px] border-4 border-ink-900 shadow-2xl overflow-hidden flex flex-col max-h-[88dvh]">
            <div className="bg-ink-900 text-white px-4 py-3 flex items-center justify-between gap-2 text-xs shrink-0">
              <span className="font-bold flex items-center gap-1.5 truncate">
                <Smartphone className="w-4 h-4 text-support-500 shrink-0" />
                {tx({
                  vi: `Preview Đề Mobile (${previewAssigned.length} câu)`,
                  en: `Mobile Exam Preview (${previewAssigned.length} qs)`,
                  zh: `手机端试卷预览（${previewAssigned.length} 题）`,
                })}
              </span>
              <button
                type="button"
                onClick={() => setPreviewOpen(false)}
                className="p-1 rounded hover:bg-white/10 shrink-0"
              >
                <X className="w-4 h-4" />
              </button>
            </div>
            <div className="p-3 bg-slate-50 border-b flex items-center gap-2 text-xs shrink-0">
              <span className="font-bold shrink-0">
                {tx({
                  vi: 'Test Seed MSSV:',
                  en: 'Test Student ID Seed:',
                  zh: '测试学号种子：',
                })}
              </span>
              <input
                value={previewStudentCode}
                onChange={(e) => setPreviewStudentCode(e.target.value)}
                className="flex-1 min-w-0 px-2 py-1 border rounded font-mono"
              />
            </div>
            <div className="p-4 overflow-y-auto space-y-3 text-xs">
              {previewAssigned.map((snap, i) => (
                <div
                  key={snap.questionId}
                  className="p-3 rounded-xl border border-slate-200 bg-white space-y-1.5"
                >
                  <div className="flex justify-between font-bold text-brand-700 text-[11px]">
                    <span>
                      {tx({ vi: 'Câu', en: 'Q', zh: '第' })} {i + 1}
                      {tx({ vi: '', en: '', zh: ' 题' })} • {snap.chapterCategory}
                    </span>
                    <span>
                      {snap.maxPoints}{tx({ vi: 'đ', en: 'pts', zh: '分' })}
                    </span>
                  </div>
                  <p className="font-semibold text-ink-900">{snap.renderedContent}</p>
                  {Object.keys(snap.seedVars).length > 0 && (
                    <p className="font-mono text-[10px] text-support-700">
                      {tx({
                        vi: 'Biến số sinh ra:',
                        en: 'Generated variables:',
                        zh: '生成变量：',
                      })}{' '}
                      {JSON.stringify(snap.seedVars)}
                    </p>
                  )}
                </div>
              ))}
            </div>
          </div>
        </div>
      )}

      {/* Modal: Create Official Exam */}
      {createExamModalOpen && (
        <div className="fixed inset-0 z-[100] bg-ink-900/60 flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
          <div className="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-2xl p-4 sm:p-5 space-y-4 max-h-[92dvh] overflow-y-auto">
            <div className="flex items-center justify-between gap-2">
              <h2 className="text-base font-extrabold text-ink-900">
                {tx({
                  vi: 'Tạo Đề thi Chính thức Mới',
                  en: 'Create New Official Exam',
                  zh: '创建新正式试卷',
                })}
              </h2>
              <div className="flex items-center gap-1.5 shrink-0">
                <ModalTourButton
                  tourId={MODAL_TOUR_IDS.CREATE_EXAM}
                  steps={CREATE_EXAM_MODAL_STEPS}
                />
                <button
                  type="button"
                  onClick={() => setCreateExamModalOpen(false)}
                  className="p-1 rounded-lg hover:bg-slate-100"
                >
                  <X className="w-4 h-4" />
                </button>
              </div>
            </div>
            <form
              onSubmit={async (e) => {
                e.preventDefault();
                if (!newExamTitle.trim() || !/^\d{6}$/.test(newExamPin.trim())) {
                  showToast(
                    tx({
                      vi: 'Vui lòng nhập tiêu đề và mã phòng 6 chữ số hợp lệ.',
                      en: 'Please enter an exam title and a valid 6-digit room PIN.',
                      zh: '请输入试卷标题及有效的 6 位数字考场 PIN 码。',
                    }),
                  );
                  return;
                }
                const chosenCourseId = newExamCourseId || courses[0]?.id || '';
                if (!chosenCourseId) {
                  setModalCourseOpen(true);
                  showToast(
                    tx({
                      vi: 'Vui lòng bấm "Thêm học phần mới" để tạo học phần trước khi tạo đề.',
                      en: 'Please click "Add New Course" to create a course before creating an exam.',
                      zh: '请先点击“添加新课程”创建课程，然后再创建试卷。',
                    }),
                  );
                  return;
                }
                const newId = `exm_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`;
                const courseChapters = Array.from(
                  new Set(
                    questions
                      .filter((q) => q.courseId === chosenCourseId)
                      .map((q) => q.chapterCategory),
                  ),
                );
                const createdExam = {
                  id: newId,
                  courseId: chosenCourseId,
                  ownerId: instructorUser?.id,
                  title: newExamTitle.trim(),
                  roomPin: newExamPin.trim(),
                  unlockPin: selectedExam?.unlockPin ?? String(Math.floor(1000 + Math.random() * 9000)),
                  instructorEmail:
                    instructorUser?.email && instructorUser.email !== 'demo@vneconomics.com'
                      ? instructorUser.email
                      : selectedExam?.instructorEmail || 'giangvien@vneconomics.com',
                  durationMinutes: Math.max(5, newExamDuration),
                  chapterMatrix: courseChapters.map((ch) => ({
                    chapterCategory: ch,
                    questionCount: 1,
                    percent: 0,
                    pointsPerQuestion: 1,
                  })),
                  pinnedQuestionIds: [],
                  shuffleQuestions: selectedExam?.shuffleQuestions ?? true,
                  shuffleMode: selectedExam?.shuffleMode ?? ('ESSAY_LAST' as const),
                  shuffleOptions: selectedExam?.shuffleOptions ?? true,
                  maxLeaveCount: selectedExam?.maxLeaveCount ?? 3,
                  maxAwaySeconds: selectedExam?.maxAwaySeconds ?? 45,
                  gracePeriodMs: selectedExam?.gracePeriodMs ?? 2500,
                  oneWayMode: selectedExam?.oneWayMode ?? false,
                  perQuestionSeconds: selectedExam?.perQuestionSeconds ?? 60,
                  canvasAntiOcr: selectedExam?.canvasAntiOcr ?? false,
                  emailDeliveryMode: selectedExam?.emailDeliveryMode ?? ('IMMEDIATE' as const),
                  rosterWhitelist: [],
                  rosterEntries: [],
                  requiresRosterVerification: false,
                  status: newExamStatus,
                  reportSentStatus: 'PENDING' as const,
                  createdAt: new Date().toISOString(),
                };
                const saveRes = await upsertExam(createdExam);
                if (!saveRes.ok) {
                  showToast(
                    saveRes.error ||
                      tx({
                        vi: 'Không thể lưu đề thi lên máy chủ.',
                        en: 'Unable to save exam to server.',
                        zh: '无法将试卷保存至服务器。',
                      }),
                  );
                  return;
                }
                const shiftRes = await createShiftForExam(
                  newId,
                  `${createdExam.title} — ${tx({ vi: 'Ca', en: 'Shift', zh: '场次' })} 1`,
                  newExamStatus,
                );
                setSelectedCourseId(createdExam.courseId);
                setSelectedExamId(newId);
                if (shiftRes.shift) {
                  setSelectedShiftId(shiftRes.shift.id);
                }
                setCreateExamModalOpen(false);
                if (!shiftRes.shift) {
                  showToast(
                    shiftRes.error ||
                      tx({
                        vi: `Đã tạo đề thi [${createdExam.roomPin}], nhưng chưa tạo được ca thi đầu tiên.`,
                        en: `Created exam [${createdExam.roomPin}], but failed to create the initial shift.`,
                        zh: `已创建试卷 [${createdExam.roomPin}]，但未能创建首个场次。`,
                      }),
                  );
                  return;
                }
                showToast(
                  tx({
                    vi: `Đã tạo đề thi chính thức [${createdExam.roomPin}]!`,
                    en: `Created official exam [${createdExam.roomPin}]!`,
                    zh: `已成功创建正式试卷 [${createdExam.roomPin}]！`,
                  }),
                );
              }}
              className="space-y-3 text-xs"
            >
              <div data-tour="create-exam-course">
                <div className="flex items-center justify-between gap-2 mb-1">
                  <label className="block font-bold text-ink-700">
                    {tx({ vi: 'Học phần', en: 'Course', zh: '课程' })}
                  </label>
                  <button
                    type="button"
                    onClick={() => setModalCourseOpen((o) => !o)}
                    className="text-[11px] font-bold text-brand-700 hover:underline flex items-center gap-1 shrink-0 whitespace-nowrap"
                  >
                    <Plus className="w-3 h-3" />
                    {modalCourseOpen
                      ? tx({ vi: 'Đóng', en: 'Close', zh: '关闭' })
                      : tx({
                          vi: 'Thêm học phần mới',
                          en: 'Add New Course',
                          zh: '添加新课程',
                        })}
                  </button>
                </div>
                <select
                  value={newExamCourseId || courses[0]?.id || ''}
                  onChange={(e) => setNewExamCourseId(e.target.value)}
                  className="w-full h-10 px-3 rounded-xl border border-slate-300 bg-white font-semibold"
                >
                  {courses.map((c) => (
                    <option key={c.id} value={c.id}>
                      {c.code} — {c.name}
                    </option>
                  ))}
                </select>
                {modalCourseOpen && (
                  <div className="mt-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <div className="flex gap-2">
                      <input
                        type="text"
                        value={modalCourseCode}
                        onChange={(e) => setModalCourseCode(e.target.value)}
                        placeholder={tx({
                          vi: 'Mã HP (VD: FIN101)',
                          en: 'Course Code (e.g., FIN101)',
                          zh: '课程代码（如 FIN101）',
                        })}
                        className="w-28 min-w-0 h-9 px-2.5 rounded-lg border border-slate-300 bg-white font-mono uppercase"
                      />
                      <input
                        type="text"
                        value={modalCourseName}
                        onChange={(e) => setModalCourseName(e.target.value)}
                        placeholder={tx({
                          vi: 'Tên học phần mới...',
                          en: 'New course name...',
                          zh: '新课程名称...',
                        })}
                        className="flex-1 min-w-0 h-9 px-2.5 rounded-lg border border-slate-300 bg-white"
                      />
                    </div>
                    <div className="flex justify-end gap-2">
                      <button
                        type="button"
                        onClick={() => {
                          setModalCourseOpen(false);
                          setModalCourseCode('');
                          setModalCourseName('');
                        }}
                        className="px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-ink-600 font-semibold"
                      >
                        {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
                      </button>
                      <button
                        type="button"
                        onClick={() => {
                          if (!modalCourseCode.trim() || !modalCourseName.trim()) {
                            showToast(
                              tx({
                                vi: 'Vui lòng nhập đủ Mã HP và Tên học phần.',
                                en: 'Please enter both Course Code and Course Name.',
                                zh: '请填写完整的课程代码和课程名称。',
                              }),
                            );
                            return;
                          }
                          const created = addCourse({
                            code: modalCourseCode.trim().toUpperCase(),
                            name: modalCourseName.trim(),
                            semester: 'HK1 2026-2027',
                            credits: 3,
                          });
                          setNewExamCourseId(created.id);
                          setModalCourseCode('');
                          setModalCourseName('');
                          setModalCourseOpen(false);
                          showToast(
                            tx({
                              vi: `Đã thêm học phần ${created.code} — ${created.name}.`,
                              en: `Added course ${created.code} — ${created.name}.`,
                              zh: `已添加课程 ${created.code} — ${created.name}。`,
                            }),
                          );
                        }}
                        className="px-3 py-1 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-bold"
                      >
                        {tx({
                          vi: 'Lưu học phần',
                          en: 'Save Course',
                          zh: '保存课程',
                        })}
                      </button>
                    </div>
                  </div>
                )}
              </div>
              <div data-tour="create-exam-title">
                <label className="block font-bold text-ink-700 mb-1">
                  {tx({
                    vi: 'Tên kỳ thi / ca thi',
                    en: 'Exam / Shift Title',
                    zh: '考试 / 场次名称',
                  })}
                </label>
                <input
                  type="text"
                  required
                  value={newExamTitle}
                  onChange={(e) => setNewExamTitle(e.target.value)}
                  placeholder={tx({
                    vi: 'VD: Kiểm tra Giữa kỳ Kinh tế Vi mô — Nhóm 02',
                    en: 'e.g., Microeconomics Midterm — Section 02',
                    zh: '例如：微观经济学期中考试 — 02 班',
                  })}
                  className="w-full h-10 px-3 rounded-xl border border-slate-300"
                />
              </div>
              <div data-tour="create-exam-pin" className="grid grid-cols-3 gap-2.5">
                <div>
                  <label className="block font-bold text-ink-700 mb-1">
                    {tx({
                      vi: 'Mã PIN (6 số)',
                      en: 'PIN (6 digits)',
                      zh: 'PIN 码（6 位）',
                    })}
                  </label>
                  <input
                    type="text"
                    required
                    maxLength={6}
                    value={newExamPin}
                    onChange={(e) => setNewExamPin(e.target.value.replace(/\D/g, ''))}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300 font-mono font-bold"
                  />
                </div>
                <div>
                  <label className="block font-bold text-ink-700 mb-1">
                    {tx({
                      vi: 'Phút làm bài',
                      en: 'Duration (min)',
                      zh: '时长（分钟）',
                    })}
                  </label>
                  <input
                    type="number"
                    min={5}
                    max={240}
                    value={newExamDuration}
                    onChange={(e) => setNewExamDuration(Number(e.target.value))}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300 font-mono font-bold"
                  />
                </div>
                <div>
                  <label className="block font-bold text-ink-700 mb-1">
                    {tx({ vi: 'Trạng thái', en: 'Status', zh: '状态' })}
                  </label>
                  <select
                    value={newExamStatus}
                    onChange={(e) => setNewExamStatus(e.target.value as 'OPEN' | 'WAITING' | 'DRAFT')}
                    className="w-full h-10 px-2.5 rounded-xl border border-slate-300 font-bold"
                  >
                    <option value="OPEN">
                      {tx({ vi: 'ĐANG MỞ', en: 'OPEN', zh: '开放中' })}
                    </option>
                    <option value="WAITING">
                      {tx({
                        vi: 'PHÒNG CHỜ (Điểm danh)',
                        en: 'LOBBY (Check-in)',
                        zh: '候考室（签到）',
                      })}
                    </option>
                    <option value="DRAFT">
                      {tx({ vi: 'NHÁP', en: 'DRAFT', zh: '草稿' })}
                    </option>
                  </select>
                </div>
              </div>
              <div className="flex justify-end gap-2 pt-2">
                <button
                  type="button"
                  onClick={() => setCreateExamModalOpen(false)}
                  className="px-4 py-2 rounded-xl border border-slate-200 font-bold text-ink-700"
                >
                  {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
                </button>
                <button
                  type="submit"
                  data-tour="create-exam-submit"
                  className="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold"
                >
                  {tx({
                    vi: 'Tạo Đề Chính Thức',
                    en: 'Create Official Exam',
                    zh: '创建正式试卷',
                  })}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Modal: Test Mailer */}
      {testMailerModalOpen && (
        <div className="fixed inset-0 z-[105] bg-ink-900/60 flex items-center justify-center p-4">
          <div className="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-2xl p-5 sm:p-6 space-y-4">
            <div className="flex items-start justify-between gap-2">
              <div>
                <span
                  className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold ${
                    isDemoMode
                      ? 'bg-amber-100 text-amber-900'
                      : 'bg-support-100 text-support-800'
                  }`}
                >
                  {isDemoMode
                    ? tx({
                        vi: 'CHẾ ĐỘ DEMO • GIỚI HẠN 1 LẦN / NGÀY / TRÌNH DUYỆT',
                        en: 'DEMO MODE • LIMIT 1 / DAY / BROWSER',
                        zh: '演示模式 • 每个浏览器每日限 1 次',
                      })
                    : tx({
                        vi: 'GIẢNG VIÊN CHÍNH THỨC • TEST SMTP',
                        en: 'OFFICIAL INSTRUCTOR • SMTP TEST',
                        zh: '正式教师 • SMTP 邮件测试',
                      })}
                </span>
                <h2 className="text-base font-extrabold text-ink-900 mt-1.5">
                  {tx({
                    vi: 'Kiểm thử Gửi Email (Test Mailer)',
                    en: 'Test Email Delivery (Test Mailer)',
                    zh: '测试邮件发送 (Test Mailer)',
                  })}
                </h2>
                <p className="text-xs text-ink-600 mt-1">
                  {isDemoMode
                    ? tx({
                        vi: 'Nhập địa chỉ Email của thầy/cô để nhận thư thử nghiệm trực tiếp từ hệ thống (mỗi trình duyệt được dùng 1 lần/ngày để chống spam).',
                        en: 'Enter your email address to receive a live test email from the system (limited to once per day per browser to prevent spam).',
                        zh: '输入您的邮箱地址以接收系统发送的实时测试邮件（为防垃圾邮件，每个浏览器每天限测 1 次）。',
                      })
                    : tx({
                        vi: 'Nhập địa chỉ Email cần kiểm tra kết nối gửi thư tự động trước giờ mở phòng thi.',
                        en: 'Enter an email address to verify automated SMTP delivery before opening the exam room.',
                        zh: '在开放考场前，输入邮箱地址以测试自动邮件发送连接。',
                      })}
                </p>
              </div>
              <button
                type="button"
                onClick={() => setTestMailerModalOpen(false)}
                className="p-1 rounded-lg hover:bg-slate-100 shrink-0"
              >
                <X className="w-4 h-4" />
              </button>
            </div>

            {isDemoMode && testMailerQuota.loading ? (
              <div className="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-ink-600">
                {tx({
                  vi: 'Đang kiểm tra lượt gửi thử hôm nay của trình duyệt...',
                  en: "Checking today's test-send quota for this browser...",
                  zh: '正在检查当前浏览器今日的测试发送额度...',
                })}
              </div>
            ) : isDemoMode && !testMailerQuota.allowed && !testMailerSuccess ? (
              <div className="space-y-3">
                <div className="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-1.5">
                  <p className="font-extrabold">
                    {tx({
                      vi: 'Trình duyệt này đã dùng hết 1/1 lượt gửi Email thử Demo hôm nay',
                      en: 'This browser has used its 1/1 Demo test email quota for today',
                      zh: '该浏览器今日的 1/1 次演示测试邮件额度已用完',
                    })}
                  </p>
                  {testMailerQuota.alreadyTestedRecipient && (
                    <p>
                      {tx({ vi: 'Đã gửi tới:', en: 'Sent to:', zh: '已发送至：' })}{' '}
                      <strong className="font-mono">
                        {testMailerQuota.alreadyTestedRecipient}
                      </strong>
                    </p>
                  )}
                  <p className="text-amber-800">
                    {testMailerQuota.message ||
                      tx({
                        vi: 'Thầy/cô có thể thử lại vào ngày mai (00:00), hoặc đăng nhập tài khoản Giảng viên chính thức để gửi kiểm tra không giới hạn.',
                        en: 'You can try again tomorrow (00:00), or sign in with an official Instructor account for unlimited test emails.',
                        zh: '您可于明日（00:00）再试，或登录正式教师账号以享受无限制邮件测试。',
                      })}
                  </p>
                </div>
                <div className="flex flex-wrap justify-end gap-2">
                  <button
                    type="button"
                    onClick={() => setTestMailerModalOpen(false)}
                    className="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-ink-700"
                  >
                    {tx({ vi: 'Đóng', en: 'Close', zh: '关闭' })}
                  </button>
                  <button
                    type="button"
                    onClick={() => {
                      setTestMailerModalOpen(false);
                      setUpgradeModalOpen(true);
                    }}
                    className="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold"
                  >
                    {tx({
                      vi: 'Đăng nhập tài khoản Giảng viên',
                      en: 'Sign in as Instructor',
                      zh: '登录教师账号',
                    })}
                  </button>
                </div>
              </div>
            ) : (
              <form
                onSubmit={async (e) => {
                  e.preventDefault();
                  setTestMailerError('');
                  setTestMailerSuccess('');
                  const clean = testMailerEmail.trim();
                  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(clean)) {
                    setTestMailerError(
                      tx({
                        vi: 'Vui lòng nhập đúng định dạng Email (VD: ten@ueh.edu.vn).',
                        en: 'Please enter a valid email address (e.g., name@university.edu).',
                        zh: '请输入正确的邮箱格式（例如：name@university.edu）。',
                      }),
                    );
                    return;
                  }
                  setTestMailerSending(true);
                  const res = await sendTestMailer(clean);
                  setTestMailerSending(false);
                  if (res.ok) {
                    setTestMailerSuccess(
                      tx({
                        vi: `Đã gửi Email thử nghiệm tới ${clean}. Thầy/cô vui lòng kiểm tra hộp thư đến (hoặc mục Thư rác/Spam nếu chưa thấy).`,
                        en: `Sent test email to ${clean}. Please check your inbox (or Spam folder if not visible).`,
                        zh: `已向 ${clean} 发送测试邮件。请查收收件箱（若未收到请检查垃圾邮件箱）。`,
                      }),
                    );
                    if (isDemoMode) {
                      setTestMailerQuota({
                        loading: false,
                        allowed: false,
                        alreadyTestedRecipient: clean,
                      });
                    }
                    showToast(
                      tx({
                        vi: `Đã gửi Email thử nghiệm tới ${clean}`,
                        en: `Sent test email to ${clean}`,
                        zh: `已发送测试邮件至 ${clean}`,
                      }),
                    );
                  } else {
                    setTestMailerError(
                      res.error ||
                        tx({
                          vi: 'Không thể gửi Email thử nghiệm.',
                          en: 'Unable to send test email.',
                          zh: '无法发送测试邮件。',
                        }),
                    );
                    if (res.quotaExceeded) {
                      setTestMailerQuota({
                        loading: false,
                        allowed: false,
                        alreadyTestedRecipient: res.alreadyTestedRecipient,
                        message: res.error,
                      });
                    }
                  }
                }}
                className="space-y-3 text-xs"
              >
                <div>
                  <label className="block font-bold text-ink-700 mb-1">
                    {tx({
                      vi: 'Email nhận thư thử nghiệm *',
                      en: 'Recipient test email *',
                      zh: '接收测试邮件的邮箱 *',
                    })}
                  </label>
                  <input
                    type="email"
                    required
                    value={testMailerEmail}
                    onChange={(e) => setTestMailerEmail(e.target.value)}
                    placeholder={tx({
                      vi: 'VD: giangvien@ueh.edu.vn',
                      en: 'e.g., instructor@university.edu',
                      zh: '例如：instructor@university.edu',
                    })}
                    disabled={testMailerSending || Boolean(testMailerSuccess)}
                    className="w-full h-10 px-3 rounded-xl border border-slate-300 bg-white font-semibold disabled:bg-slate-50"
                  />
                </div>

                {testMailerError && (
                  <div className="p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 font-semibold">
                    {testMailerError}
                  </div>
                )}

                {testMailerSuccess && (
                  <div className="p-3 rounded-xl bg-support-50 border border-support-200 text-support-800 font-semibold">
                    {testMailerSuccess}
                  </div>
                )}

                <div className="flex justify-end gap-2 pt-1">
                  <button
                    type="button"
                    onClick={() => setTestMailerModalOpen(false)}
                    className="px-4 py-2 rounded-xl border border-slate-200 font-bold text-ink-700"
                  >
                    {tx({ vi: 'Đóng', en: 'Close', zh: '关闭' })}
                  </button>
                  {!testMailerSuccess && (
                    <button
                      type="submit"
                      disabled={testMailerSending}
                      className="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white font-bold flex items-center gap-1.5"
                    >
                      <Mail className="w-3.5 h-3.5" />
                      {testMailerSending
                        ? tx({ vi: 'Đang gửi...', en: 'Sending...', zh: '发送中...' })
                        : tx({
                            vi: 'Gửi Email Thử Nghiệm',
                            en: 'Send Test Email',
                            zh: '发送测试邮件',
                          })}
                    </button>
                  )}
                </div>
              </form>
            )}
          </div>
        </div>
      )}

      {/* Modal: Upgrade from Demo to Official Instructor Account */}
      {upgradeModalOpen && (
        <div className="fixed inset-0 z-[110] bg-ink-900/65 flex items-center justify-center p-4">
          <div className="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-2xl p-5 sm:p-6 space-y-4">
            <div className="flex items-start justify-between gap-2">
              <div>
                <span className="inline-flex items-center px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold">
                  {tx({
                    vi: 'YÊU CẦU TÀI KHOẢN GIẢNG VIÊN',
                    en: 'INSTRUCTOR ACCOUNT REQUIRED',
                    zh: '需要正式教师账号',
                  })}
                </span>
                <h2 className="text-base font-extrabold text-ink-900 mt-1.5">
                  {tx({
                    vi: 'Đăng ký / Đăng nhập để tạo Đề thi Chính thức',
                    en: 'Sign Up / Sign In to Create Official Exams',
                    zh: '注册 / 登录以创建正式试卷',
                  })}
                </h2>
                <p className="text-xs text-ink-600 mt-1">
                  {tx({
                    vi: 'Bạn đang ở chế độ ',
                    en: 'You are currently in ',
                    zh: '您当前处于 ',
                  })}
                  <strong>Demo (vne2026)</strong>
                  {tx({
                    vi: '. Hãy đăng nhập bằng Google hoặc đăng ký tài khoản Giảng viên riêng để tạo học phần và phòng thi chính thức.',
                    en: ' mode. Sign in with Google or register your own Instructor account to create official courses and exam rooms.',
                    zh: ' 演示模式。请使用 Google 登录或注册您的专属教师账号，以创建正式课程与考场。',
                  })}
                </p>
              </div>
              <button
                type="button"
                onClick={() => setUpgradeModalOpen(false)}
                className="p-1 rounded-lg hover:bg-slate-100 shrink-0"
              >
                <X className="w-4 h-4" />
              </button>
            </div>

            <div className="grid grid-cols-2 p-1 bg-slate-100 rounded-xl text-xs font-bold">
              <button
                type="button"
                onClick={() => {
                  setAuthTab('REGISTER');
                  setAuthError('');
                }}
                className={`py-1.5 rounded-lg transition ${
                  authTab === 'REGISTER'
                    ? 'bg-white text-brand-700 shadow-2xs'
                    : 'text-ink-600'
                }`}
              >
                {tx({ vi: 'Đăng ký mới', en: 'Sign Up', zh: '注册新账号' })}
              </button>
              <button
                type="button"
                onClick={() => {
                  setAuthTab('LOGIN');
                  setAuthError('');
                }}
                className={`py-1.5 rounded-lg transition ${
                  authTab === 'LOGIN'
                    ? 'bg-white text-brand-700 shadow-2xs'
                    : 'text-ink-600'
                }`}
              >
                {tx({ vi: 'Đã có tài khoản', en: 'Sign In', zh: '已有账号' })}
              </button>
            </div>

            <GoogleSignInButton
              googleClientId={googleClientId}
              disabled={authLoading}
              onCredential={async (credential) => {
                setAuthError('');
                setAuthLoading(true);
                const res = await instructorGoogleLogin(credential);
                setAuthLoading(false);
                if (res.ok) {
                  setUpgradeModalOpen(false);
                  showToast(
                    tx({
                      vi: 'Đã đăng nhập bằng Google — có thể tạo đề thi chính thức!',
                      en: 'Signed in with Google — you can now create official exams!',
                      zh: '已通过 Google 登录 — 您现在可以创建正式试卷！',
                    }),
                  );
                } else {
                  setAuthError(
                    res.error ??
                      tx({
                        vi: 'Đăng nhập Google thất bại.',
                        en: 'Google sign-in failed.',
                        zh: 'Google 登录失败。',
                      }),
                  );
                }
              }}
            />

            <form
              onSubmit={async (e) => {
                e.preventDefault();
                setAuthError('');
                setAuthLoading(true);
                const res =
                  authTab === 'REGISTER'
                    ? await instructorRegister(
                        authFullName,
                        authEmail,
                        authPassword,
                        captchaToken,
                        captchaAnswer,
                      )
                    : await instructorLogin(
                        authEmail,
                        authPassword,
                        captchaToken,
                        captchaAnswer,
                      );
                setAuthLoading(false);
                if (res.ok) {
                  setUpgradeModalOpen(false);
                  showToast(
                    tx({
                      vi: 'Đã kích hoạt phiên Giảng viên chính thức!',
                      en: 'Official Instructor session activated!',
                      zh: '已激活正式教师会话！',
                    }),
                  );
                } else {
                  setAuthError(
                    res.error ??
                      tx({
                        vi: 'Không thể xác thực tài khoản.',
                        en: 'Unable to authenticate account.',
                        zh: '无法验证账号。',
                      }),
                  );
                  setCaptchaRefreshKey((k) => k + 1);
                }
              }}
              className="space-y-2.5 text-xs"
            >
              {authTab === 'REGISTER' && (
                <input
                  type="text"
                  required
                  value={authFullName}
                  onChange={(e) => setAuthFullName(e.target.value)}
                  placeholder={tx({
                    vi: 'Họ và tên giảng viên',
                    en: 'Instructor full name',
                    zh: '教师姓名',
                  })}
                  className="w-full h-10 px-3 rounded-xl border border-slate-300"
                />
              )}
              <input
                type="email"
                required
                value={authEmail}
                onChange={(e) => setAuthEmail(e.target.value)}
                placeholder={tx({
                  vi: 'Email giảng viên',
                  en: 'Instructor email',
                  zh: '教师邮箱',
                })}
                className="w-full h-10 px-3 rounded-xl border border-slate-300"
              />
              <input
                type="password"
                required
                minLength={6}
                value={authPassword}
                onChange={(e) => setAuthPassword(e.target.value)}
                placeholder={tx({
                  vi: 'Mật khẩu (tối thiểu 6 ký tự)',
                  en: 'Password (minimum 6 characters)',
                  zh: '密码（至少 6 位字符）',
                })}
                className="w-full h-10 px-3 rounded-xl border border-slate-300"
              />
              <CaptchaField
                answer={captchaAnswer}
                onAnswerChange={setCaptchaAnswer}
                onTokenChange={setCaptchaToken}
                refreshKey={captchaRefreshKey}
                disabled={authLoading}
              />
              {authError && (
                <p className="text-xs text-rose-600 font-semibold">{authError}</p>
              )}
              <button
                type="submit"
                disabled={authLoading}
                className="w-full h-10 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white font-bold"
              >
                {authLoading
                  ? tx({
                      vi: 'Đang xác thực...',
                      en: 'Authenticating...',
                      zh: '正在验证...',
                    })
                  : authTab === 'REGISTER'
                    ? tx({
                        vi: 'Đăng ký & Mở khóa tạo đề chính thức',
                        en: 'Sign Up & Unlock Official Exams',
                        zh: '注册并解锁正式出卷功能',
                      })
                    : tx({
                        vi: 'Đăng nhập & Mở khóa',
                        en: 'Sign In & Unlock',
                        zh: '登录并解锁',
                      })}
              </button>
            </form>
          </div>
        </div>
      )}

      {gameModalConfig && (
        <Suspense fallback={null}>
          <CreateGameModal
            open={true}
            onClose={() => setGameModalConfig(null)}
            defaultTitle={gameModalConfig.title}
            courseId={gameModalConfig.courseId}
            sourceQuestions={gameModalConfig.questions}
            onOpenInStudio={(deck) => {
              setStudioInitialDeck(deck);
              setActiveTab('LIVE_GAME');
            }}
          />
        </Suspense>
      )}

      {projectorModalOpen && (selectedShift || selectedExam) && (
        <Suspense fallback={null}>
          <ExamProjectorModal
            selectedCourse={selectedCourse}
            selectedShift={selectedShift}
            selectedExam={selectedExam}
            shiftScopedAttempts={shiftScopedAttempts}
            onClose={() => setProjectorModalOpen(false)}
          />
        </Suspense>
      )}

      <Suspense fallback={null}>
        <TeacherStageToolbar />
      </Suspense>
    </div>
  );
};

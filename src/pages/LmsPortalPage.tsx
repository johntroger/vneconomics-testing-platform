import React, { useEffect, useMemo, useRef, useState } from 'react';
import { ContentLicenseFooter } from '../components/common/ContentLicenseNotice';
import { RelatedInternalLinks } from '../components/common/RelatedInternalLinks';
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  ArrowLeft,
  ArrowRight,
  Award,
  BookOpen,
  Calendar,
  CheckCircle2,
  ChevronLeft,
  ChevronRight,
  Circle,
  ClipboardCheck,
  Compass,
  Copy,
  Download,
  ExternalLink,
  FileText,
  GraduationCap,
  Layers,
  Link2,
  ListChecks,
  Loader2,
  Lock,
  LogOut,
  Megaphone,
  MessageSquare,
  PanelLeft,
  PanelRight,
  Pin,
  Plus,
  Puzzle,
  RotateCcw,
  Search,
  Send,
  SlidersHorizontal,
  Sparkles,
  Star,
  Trophy,
  User,
  Video,
  X,
  Check,
} from 'lucide-react';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { MathText } from '../components/common/MathText';
import { LmsRichContent } from '../components/lms/LmsRichContent';
import { LmsFlashcardDeck } from '../components/lms/LmsFlashcardDeck';
import { LmsPracticeQuizPlayer } from '../components/lms/LmsPracticeQuizPlayer';
import { LmsStudentAuthGate } from '../components/lms/LmsStudentAuthGate';
import { H5pStandalonePlayer } from '../components/lms/H5pStandalonePlayer';
import { LmsCertificateModal } from '../components/lms/LmsCertificateModal';
import { LmsHeaderRewards } from '../components/lms/LmsHeaderRewards';
import { LmsRewardsCard } from '../components/lms/LmsRewardsCard';
import { LmsCourseReviewsPanel } from '../components/lms/LmsCourseReviewsPanel';
import { LmsInteractiveVideoPlayer } from '../components/lms/LmsInteractiveVideoPlayer';
import { LmsApa7CoachWidget } from '../components/lms/LmsApa7CoachWidget';
import { useLmsTranslations } from '../hooks/useLmsTranslations';
import {
  LMS_CATALOG_CATEGORIES,
  countCatalogFacets,
  filterAndSortCatalog,
  getCatalogCategoryMeta,
  resolveCatalogCategory,
  type LmsCatalogCategoryId,
  type LmsCatalogEnrollFilter,
  type LmsCatalogSortOption,
} from '../utils/lmsCatalogFilter';
import { useTranslation } from '../i18n';
import {
  LMS_POINTS_EVENT,
  clearStoredStudentSession,
  fetchPublicLmsCatalog,
  fetchStudentClassView,
  fetchStudentDashboard,
  fetchStudentMe,
  getStoredStudentProfile,
  isDemoStudentSession,
  lookupLmsClassByCode,
  saveStudentProgress,
  studentJoinClass,
  studentPostQa,
  studentUpdateProfile,
} from '../services/lmsApi';
import { fetchStudentRewards } from '../services/lmsRewardsApi';
import type { LmsStudentRewards } from '../types/lmsRewards';
import { localizeLmsClass, localizeLmsContent } from '../utils/lmsLocalize';
import { buildStudentProfilePath } from '../utils/profileUsername';
import {
  LMS_COVER_THEMES,
  type LmsCatalogCourse,
  type LmsClass,
  type LmsCourseReviewSummary,
  type LmsItem,
  type LmsItemType,
  type LmsProgressRecord,
  type LmsStudentClassView,
  type LmsStudentDashboardClass,
  type LmsStudentDashboardStats,
  type LmsStudentUser,
} from '../types/lms';
import {
  computeClassProgressStats,
  computeCourseBadges,
  computeWeightedCourseGrade,
  downloadLmsDeadlinesIcs,
  getDeadlineStatus,
  getEffectiveSyllabus,
  getUpcomingDeadlines,
  isItemLockedByPrerequisite,
  parseDocumentPreviewUrl,
  parseH5pEmbedUrl,
  parseVideoEmbedUrl,
} from '../utils/lmsHelpers';
import { runGuidedTour } from '../utils/guidedTour';

type ClassSubTab = 'COURSE' | 'SYLLABUS' | 'GRADES' | 'ANNOUNCEMENTS' | 'WRONG_BOOK' | 'QA' | 'REVIEWS';

const ITEM_STYLE: Record<
  LmsItemType,
  { Icon: typeof FileText; iconBg: string; label: { vi: string; en: string; zh: string } }
> = {
  DOCUMENT: {
    Icon: FileText,
    iconBg: 'bg-blue-600 text-white',
    label: { vi: 'Tài liệu', en: 'Document', zh: '文档' },
  },
  VIDEO: {
    Icon: Video,
    iconBg: 'bg-rose-600 text-white',
    label: { vi: 'Video', en: 'Video', zh: '视频' },
  },
  ARTICLE: {
    Icon: BookOpen,
    iconBg: 'bg-emerald-600 text-white',
    label: { vi: 'Bài học', en: 'Lesson', zh: '课程' },
  },
  PRACTICE_QUIZ: {
    Icon: ListChecks,
    iconBg: 'bg-indigo-600 text-white',
    label: { vi: 'Quiz ôn tập', en: 'Practice Quiz', zh: '练习测验' },
  },
  FLASHCARDS: {
    Icon: Layers,
    iconBg: 'bg-amber-500 text-white',
    label: { vi: 'Flashcards', en: 'Flashcards', zh: '记忆闪卡' },
  },
  ASSIGNMENT: {
    Icon: ClipboardCheck,
    iconBg: 'bg-orange-600 text-white',
    label: { vi: 'Bài tập', en: 'Assignment', zh: '作业' },
  },
  H5P: {
    Icon: Puzzle,
    iconBg: 'bg-cyan-600 text-white',
    label: { vi: 'H5P', en: 'H5P', zh: 'H5P' },
  },
  EXAM_LINK: {
    Icon: Link2,
    iconBg: 'bg-violet-600 text-white',
    label: { vi: 'Phòng thi', en: 'Exam', zh: '考场' },
  },
};

export const LmsPortalPage: React.FC = () => {
  const { joinCode: routeJoinCode } = useParams<{ joinCode?: string }>();
  const navigate = useNavigate();
  const { tx, lang } = useTranslation();

  const [booting, setBooting] = useState(true);
  const [student, setStudent] = useState<LmsStudentUser | null>(null);
  const [toast, setToast] = useState('');

  // Dashboard state
  const [rawClasses, setClasses] = useState<LmsStudentDashboardClass[]>([]);
  const [rawCatalog, setPublicCatalog] = useState<LmsCatalogCourse[]>([]);
  const [enrollingCode, setEnrollingCode] = useState('');
  const [rawInviteCourse, setInviteCourse] = useState<(LmsClass & { studentsCount?: number }) | null>(null);
  const lastOpenedCodeRef = useRef<string>('');
  const [stats, setStats] = useState<LmsStudentDashboardStats>({
    enrolledCount: 0,
    pendingCount: 0,
    completedItems: 0,
    totalItems: 0,
    overallPercent: 0,
  });
  const [joinInput, setJoinInput] = useState((routeJoinCode || '').toUpperCase());
  const [joining, setJoining] = useState(false);
  const [catalogPage, setCatalogPage] = useState(1);
  const [catalogSearch, setCatalogSearch] = useState('');
  const [catalogEnrollFilter, setCatalogEnrollFilter] = useState<LmsCatalogEnrollFilter>('ALL');
  const [catalogCategories, setCatalogCategories] = useState<LmsCatalogCategoryId[]>([]);
  const [catalogCreditFilter, setCatalogCreditFilter] = useState<number | null>(null);
  const [catalogMinRating, setCatalogMinRating] = useState<number | null>(null);
  const [catalogSort, setCatalogSort] = useState<LmsCatalogSortOption>('NEWEST');
  const [mobileCatalogFilterOpen, setMobileCatalogFilterOpen] = useState(false);
  const catalogSectionRef = useRef<HTMLElement | null>(null);
  const LMS_COURSES_PER_PAGE = 9;

  // Active class state (Moodle 4.5 + ACCEES-LMS Tile Grid)
  const [rawClassView, setActiveClassView] = useState<LmsStudentClassView | null>(null);

  // Dữ liệu gốc là tiếng Việt; mọi phần hiển thị bên dưới dùng bản theo ngôn ngữ đang chọn.
  const lmsDict = useLmsTranslations(rawClassView?.lmsClass.joinCode);
  const classes = useMemo(
    () => rawClasses.map((c) => localizeLmsClass(c, lmsDict)),
    [rawClasses, lmsDict],
  );
  const publicCatalog = useMemo(
    () => rawCatalog.map((c) => localizeLmsClass(c, lmsDict)),
    [rawCatalog, lmsDict],
  );
  const inviteCourse = useMemo(
    () => rawInviteCourse && localizeLmsClass(rawInviteCourse, lmsDict),
    [rawInviteCourse, lmsDict],
  );
  const activeClassView = useMemo(
    () => rawClassView && localizeLmsContent(rawClassView, lmsDict),
    [rawClassView, lmsDict],
  );
  const [loadingClass, setLoadingClass] = useState(false);
  const [classSubTab, setClassSubTab] = useState<ClassSubTab>('COURSE');
  const [selectedItemId, setSelectedItemId] = useState<string>(''); // '' = Course Topics Tile Grid
  const [activeTopicId, setActiveTopicId] = useState<string>('');
  const [showLeftDrawer, setShowLeftDrawer] = useState(true);
  const [showRightDrawer, setShowRightDrawer] = useState(true);
  const [qaInput, setQaInput] = useState('');
  const [lessonQaInput, setLessonQaInput] = useState('');
  const [activeReviewSummary, setActiveReviewSummary] = useState<LmsCourseReviewSummary | null>(null);

  // Assignment submission state
  const [assignUrl, setAssignUrl] = useState('');
  const [assignNote, setAssignNote] = useState('');
  const [submittingAssign, setSubmittingAssign] = useState(false);

  // Profile modal & Certificate modal
  const [profileOpen, setProfileOpen] = useState(false);
  const [certModalOpen, setCertModalOpen] = useState(false);
  const [profName, setProfName] = useState('');
  const [profCode, setProfCode] = useState('');
  const [profClass, setProfClass] = useState('');

  const showToast = (msg: string) => {
    setToast(msg);
    window.setTimeout(() => setToast((cur) => (cur === msg ? '' : cur)), 3000);
  };

  // Điểm và ví dùng chung cho menu trên cùng và thẻ ở bảng điều khiển
  const [rewards, setRewards] = useState<LmsStudentRewards | null>(null);
  const [rewardsError, setRewardsError] = useState('');
  useEffect(() => {
    setRewards(null);
    setRewardsError('');
    if (!student || isDemoStudentSession()) return;
    let live = true;
    const load = () =>
      void fetchStudentRewards().then((r) => {
        if (!live) return;
        if (r.ok) setRewards(r.data);
        setRewardsError(r.ok ? '' : r.error);
      });
    const onPoints = (e: Event) => {
      showToast(`+${(e as CustomEvent<number>).detail} VNE Points`);
      load();
    };
    load();
    window.addEventListener(LMS_POINTS_EVENT, onPoints);
    return () => {
      live = false;
      window.removeEventListener(LMS_POINTS_EVENT, onPoints);
    };
  }, [student?.id]);
  const rewardsProps = { data: rewards, error: rewardsError, onData: setRewards, onToast: (msg: string) => showToast(msg) };

  useEffect(() => {
    const cached = getStoredStudentProfile();
    if (cached) setStudent(cached);
    void fetchStudentMe()
      .then((me) => setStudent(me))
      .finally(() => setBooting(false));
  }, []);

  const loadDashboard = async () => {
    const [res, catalog] = await Promise.all([
      fetchStudentDashboard(),
      fetchPublicLmsCatalog(),
    ]);
    setClasses(res.classes);
    setStats(res.stats);
    setPublicCatalog(catalog);
    return res.classes;
  };

  useEffect(() => {
    if (!student) return;
    const clean = (routeJoinCode || '').trim().toUpperCase();
    if (!clean) {
      lastOpenedCodeRef.current = '';
      setInviteCourse(null);
      setActiveClassView(null);
      void loadDashboard();
      return;
    }
    if (lastOpenedCodeRef.current === clean) {
      return;
    }
    setJoinInput(clean);
    void loadDashboard().then(async (list) => {
      const already = list.find(
        (c) => c.joinCode.toUpperCase() === clean && c.enrollmentStatus === 'ACTIVE',
      );
      if (already) {
        setInviteCourse(null);
        await openClass(already.id, { syncUrl: false });
      } else {
        setActiveClassView(null);
        const lookup = await lookupLmsClassByCode(clean);
        if (lookup.ok) {
          setInviteCourse(lookup.lmsClass);
        } else {
          setInviteCourse(null);
          showToast(lookup.error);
        }
      }
    });
  }, [student?.id, routeJoinCode]);

  const openClass = async (classId: string, options?: { syncUrl?: boolean }) => {
    setLoadingClass(true);
    setClassSubTab('COURSE');
    setActiveReviewSummary(null);
    const res = await fetchStudentClassView(classId);
    setLoadingClass(false);
    if (res.ok) {
      const code = res.data.lmsClass.joinCode.trim().toUpperCase();
      lastOpenedCodeRef.current = code;
      setInviteCourse(null);
      setActiveClassView(res.data);
      setSelectedItemId(''); // Open ACCEES-LMS Topic Tile Grid first
      setActiveTopicId(res.data.modules[0]?.id || '');
      if (options?.syncUrl !== false && (routeJoinCode || '').trim().toUpperCase() !== code) {
        navigate(`/lms/${encodeURIComponent(code)}`);
      }
    } else {
      showToast(res.error);
    }
  };

  const goToDashboard = () => {
    lastOpenedCodeRef.current = '';
    setActiveClassView(null);
    setInviteCourse(null);
    if (routeJoinCode) {
      navigate('/lms');
    } else {
      void loadDashboard();
    }
  };

  const handleCopyCourseUrl = async (joinCode: string) => {
    const clean = joinCode.trim().toUpperCase();
    const url = `${window.location.origin}/lms/${encodeURIComponent(clean)}`;
    try {
      await navigator.clipboard.writeText(url);
      showToast(
        tx({
          vi: `Đã chép URL khóa học: ${url}`,
          en: `Copied course URL: ${url}`,
          zh: `已复制课程链接：${url}`,
        }),
      );
    } catch {
      showToast(url);
    }
  };

  const handleEnrollCatalogCourse = async (course: LmsCatalogCourse) => {
    const existing = classes.find((c) => c.id === course.id);
    if (existing) {
      await openClass(existing.id);
      return;
    }
    setEnrollingCode(course.joinCode);
    const res = await studentJoinClass(course.joinCode);
    setEnrollingCode('');
    if (res.ok) {
      await loadDashboard();
      showToast(
        tx({
          vi: `Đã ghi danh miễn phí vào "${localizeLmsClass(res.lmsClass, lmsDict).title}"!`,
          en: `Enrolled free in "${localizeLmsClass(res.lmsClass, lmsDict).title}"!`,
          zh: `已免费报名“${localizeLmsClass(res.lmsClass, lmsDict).title}”！`,
        }),
      );
      if (res.status === 'ACTIVE') {
        await openClass(res.lmsClass.id);
      }
    } else {
      showToast(res.error);
    }
  };

  const handleJoinClass = async (e?: React.FormEvent) => {
    e?.preventDefault();
    const code = joinInput.trim().toUpperCase();
    if (!code) return;
    setJoining(true);
    const res = await studentJoinClass(code);
    setJoining(false);
    if (res.ok) {
      setJoinInput('');
      await loadDashboard();
      if (res.status === 'ACTIVE') {
        showToast(
          tx({
            vi: `Đã tham gia lớp "${localizeLmsClass(res.lmsClass, lmsDict).title}"!`,
            en: `Joined "${localizeLmsClass(res.lmsClass, lmsDict).title}"!`,
            zh: `已加入班级“${localizeLmsClass(res.lmsClass, lmsDict).title}”！`,
          }),
        );
        await openClass(res.lmsClass.id);
      } else {
        showToast(
          tx({
            vi: 'Đã gửi yêu cầu tham gia lớp. Vui lòng chờ giảng viên duyệt.',
            en: 'Join request sent. Please wait for instructor approval.',
            zh: '已发送加入申请，请等待教师审核。',
          }),
        );
      }
    } else {
      showToast(res.error);
    }
  };

  const handleLogout = () => {
    clearStoredStudentSession();
    setStudent(null);
    setActiveClassView(null);
    setClasses([]);
  };

  const handleSaveProfile = async (e: React.FormEvent) => {
    e.preventDefault();
    const res = await studentUpdateProfile({
      fullName: profName.trim(),
      studentCode: profCode.trim(),
      className: profClass.trim(),
    });
    if (res.ok) {
      setStudent(res.student);
      setProfileOpen(false);
      showToast(tx({ vi: 'Đã cập nhật hồ sơ sinh viên.', en: 'Profile updated.', zh: '资料已更新。' }));
    } else {
      showToast(res.error);
    }
  };

  const startLmsTour = () => {
    runGuidedTour('lms_student_portal', [
      {
        selector: '[data-tour="lms-join-box"]',
        title: tx({ vi: 'Tham gia lớp ôn tập bằng Mã 6 ký tự', en: 'Join a Class with 6-Char Code', zh: '凭 6 位代码加入复习班' }),
        description: tx({
          vi: 'Nhập mã lớp do giảng viên chiếu trên bảng (ví dụ: <b>VNE101</b>) rồi bấm <b>Tham gia</b> để mở toàn bộ khóa học chuẩn Moodle.',
          en: 'Enter the 6-character code shared by your instructor (e.g., <b>VNE101</b>) and click <b>Join</b> to open the Moodle-style course.',
          zh: '输入教师投影的 6 位加入码（例如：<b>VNE101</b>），点击<b>加入</b>即可进入 Moodle 风格课程。',
        }),
        side: 'bottom',
      },
      {
        selector: '[data-tour="lms-header-points"]',
        title: tx({ vi: 'VNE Points trên menu', en: 'VNE Points in the Menu', zh: '菜单中的 VNE Points' }),
        description: tx({
          vi: 'Số điểm luôn hiện ở đây. Bấm vào để điểm danh và xem hạng, kể cả khi đang học bài.',
          en: 'Your points are always shown here. Click to check in and see your tier, even during a lesson.',
          zh: '积分始终显示在此。即使正在学习，也可点击签到并查看等级。',
        }),
        side: 'bottom',
      },
      {
        selector: '[data-tour="lms-header-wallet"]',
        title: tx({ vi: 'Kết nối ví blockchain', en: 'Connect Your Blockchain Wallet', zh: '连接区块链钱包' }),
        description: tx({
          vi: 'Bấm để nối ví MetaMask nhận chứng chỉ NFT. Máy chưa có ví thì cửa sổ mở ra cho bạn dán địa chỉ ví.',
          en: 'Click to connect MetaMask and receive NFT certificates. Without a wallet here, a window opens so you can paste an address.',
          zh: '点击连接 MetaMask 以领取 NFT 证书。若本机没有钱包，将打开窗口供你粘贴地址。',
        }),
        side: 'bottom',
      },
      {
        selector: '[data-tour="lms-rewards"]',
        title: tx({ vi: 'VNE Points và chứng chỉ NFT', en: 'VNE Points and NFT Certificates', zh: 'VNE Points 与 NFT 证书' }),
        description: tx({
          vi: 'Hoàn thành bài học và <b>điểm danh mỗi ngày</b> để tích điểm, lên hạng. Lưu <b>địa chỉ ví</b> tại đây để nhận chứng chỉ và huy hiệu dạng NFT khi giảng viên cấp.',
          en: 'Finish lessons and <b>check in daily</b> to earn points and climb tiers. Save your <b>wallet address</b> here to receive certificates and badges as NFTs when your instructor issues them.',
          zh: '完成课程并<b>每日签到</b>即可累积积分、提升等级。在此保存<b>钱包地址</b>，教师签发后即可领取 NFT 证书与徽章。',
        }),
        side: 'top',
      },
      {
        selector: '[data-tour="lms-catalog-search"]',
        title: tx({ vi: 'Tìm khóa học', en: 'Find a Course', zh: '查找课程' }),
        description: tx({
          vi: 'Gõ <b>tên môn</b> hoặc <b>mã học phần</b>, danh sách bên dưới lọc ngay khi bạn gõ. Không cần gõ dấu, ví dụ: <b>luat kinh doanh</b>.',
          en: 'Type a <b>course title</b> or <b>course ID</b>. The list below updates as you type.',
          zh: '输入<b>课程名称</b>或<b>课程编号</b>，下方列表会随输入即时更新。',
        }),
        side: 'bottom',
      },
      {
        selector: '[data-tour="lms-open-catalog"]',
        title: tx({ vi: 'Kho Khóa học Mở Miễn phí', en: 'Open Free Course Catalog', zh: '公开免费课程目录' }),
        description: tx({
          vi: 'Dùng <b>bộ lọc</b> để chọn lĩnh vực, trạng thái ghi danh và số tín chỉ. <b>Con số</b> cạnh mỗi mục là số khóa bạn sẽ thấy khi chọn mục đó. Ô <b>Sắp xếp</b> nằm ngay trên danh sách. Mỗi trang hiển thị tối đa <b>9 khóa mở</b> và tự động phân trang khi có nhiều hơn 9 khóa.',
          en: 'Use the <b>filters</b> to choose subject area, enrollment status and credits. The <b>number</b> beside each option is how many courses you will see if you pick it. <b>Sort by</b> sits just above the list. Displays up to <b>9 open courses per page</b> with automatic pagination.',
          zh: '使用<b>筛选栏</b>选择学科领域、报名状态和学分。每个选项旁的<b>数字</b>表示选中后会显示的课程数。<b>排序</b>位于列表上方。每页最多显示 <b>9 门公开课</b>并自动分页。',
        }),
        side: 'bottom',
      },
      {
        selector: '[data-tour="lms-classes-filter"]',
        title: tx({ vi: 'Bộ lọc khóa học bên trái', en: 'Left Course Filter Sidebar', zh: '左侧课程筛选栏' }),
        description: tx({
          vi: 'Tìm theo tên/mã lớp, lọc theo trạng thái (<b>Tất cả</b>, <b>Đang học</b>, <b>Chưa bắt đầu</b>, <b>Hoàn thành</b>), sắp xếp và chuyển chế độ Lưới/Danh sách ngay ở thanh bên trái.',
          en: 'Search by title or code, filter by status, sort courses, and switch Grid/List view from the left sidebar.',
          zh: '在左侧栏快速搜索名称/代码、按状态筛选、排序并切换网格/列表视图。',
        }),
        side: 'right',
      },
      {
        selector: '[data-tour="lms-classes-grid"]',
        title: tx({ vi: 'Danh sách khóa học (tối đa 9 khóa/trang)', en: 'Your Courses (Up to 9 per Page)', zh: '课程列表（每页最多 9 门）' }),
        description: tx({
          vi: 'Mỗi trang hiển thị tối đa <b>9 khóa học</b> cho gọn mắt. Khi có nhiều hơn 9 khóa, thanh <b>Phân trang</b> sẽ tự động xuất hiện bên dưới.',
          en: 'Each page shows up to <b>9 courses</b>. When there are more than 9 courses, pagination controls appear automatically below.',
          zh: '每页最多显示 <b>9 门课程</b>。课程超过 9 门时，底部会自动显示分页控件。',
        }),
        side: 'top',
      },
    ]);
  };

  const progressMap = useMemo(() => {
    const map: Record<string, LmsProgressRecord> = {};
    if (!activeClassView) return map;
    for (const p of activeClassView.progress) {
      map[p.itemId] = p;
    }
    return map;
  }, [activeClassView]);

  const classStats = useMemo(() => {
    if (!activeClassView) return null;
    return computeClassProgressStats(activeClassView.items, progressMap);
  }, [activeClassView, progressMap]);

  const effectiveSyllabus = useMemo(
    () => getEffectiveSyllabus(activeClassView?.lmsClass.syllabus),
    [activeClassView?.lmsClass.syllabus],
  );

  const weightedGrade = useMemo(() => {
    if (!activeClassView) return null;
    return computeWeightedCourseGrade(
      activeClassView.items,
      progressMap,
      activeClassView.lmsClass.syllabus,
    );
  }, [activeClassView, progressMap]);

  const courseBadges = useMemo(() => {
    if (!activeClassView) return [];
    return computeCourseBadges(activeClassView.items, progressMap);
  }, [activeClassView, progressMap]);

  const upcomingDeadlines = useMemo(() => {
    if (!activeClassView) return [];
    return getUpcomingDeadlines(activeClassView.items, progressMap);
  }, [activeClassView, progressMap]);

  const orderedItems = useMemo(() => {
    if (!activeClassView) return [];
    const out: LmsItem[] = [];
    for (const m of activeClassView.modules) {
      const mItems = activeClassView.items.filter((i) => i.moduleId === m.id);
      out.push(...mItems);
    }
    return out;
  }, [activeClassView]);

  const selectedItem = orderedItems.find((i) => i.id === selectedItemId) || null;
  const selectedIndex = selectedItem ? orderedItems.findIndex((i) => i.id === selectedItem.id) : -1;

  // Sync assignment form when selecting an assignment item
  useEffect(() => {
    if (selectedItem?.itemType === 'ASSIGNMENT') {
      const pr = progressMap[selectedItem.id];
      setAssignUrl(pr?.payload?.submissionUrl || '');
      setAssignNote(pr?.payload?.submissionNote || '');
    }
  }, [selectedItem?.id]);

  // Load official H5P resizer script & listen for xAPI completion/score events
  useEffect(() => {
    if (selectedItem?.itemType !== 'H5P' || !activeClassView) return;
    if (!document.querySelector('script[data-vne-h5p-resizer="1"]')) {
      const script = document.createElement('script');
      script.src = 'https://h5p.org/sites/all/modules/h5p/library/js/h5p-resizer.js';
      script.async = true;
      script.dataset.vneH5pResizer = '1';
      document.head.appendChild(script);
    }
    const handleH5pMessage = (ev: MessageEvent) => {
      const data = ev.data as
        | {
            context?: string;
            statement?: {
              verb?: { id?: string };
              result?: { completion?: boolean; score?: { raw?: number; max?: number } };
            };
          }
        | undefined;
      const stmt = data?.statement;
      if (!stmt) return;
      const verbId = String(stmt.verb?.id || '').toLowerCase();
      const rawScore = stmt.result?.score?.raw;
      const maxScore = stmt.result?.score?.max;
      const isComplete =
        stmt.result?.completion === true ||
        verbId.endsWith('/completed') ||
        verbId.endsWith('/passed');
      if (isComplete || typeof rawScore === 'number') {
        void saveStudentProgress({
          classId: activeClassView.lmsClass.id,
          itemId: selectedItem.id,
          status: isComplete ? 'COMPLETED' : 'IN_PROGRESS',
          score: typeof rawScore === 'number' ? rawScore : null,
          maxScore: typeof maxScore === 'number' ? maxScore : (selectedItem.config?.maxPoints ?? null),
          incrementAttempt: isComplete,
        }).then((saved) => {
          if (saved) upsertLocalProgress(saved);
        });
      }
    };
    window.addEventListener('message', handleH5pMessage);
    return () => window.removeEventListener('message', handleH5pMessage);
  }, [selectedItem?.id, selectedItem?.itemType, activeClassView?.lmsClass.id]);

  const dashboardCounts = useMemo(() => {
    const active = classes.filter((c) => c.enrollmentStatus === 'ACTIVE');
    const completed = active.filter((c) => c.completionPercent >= 100).length;
    const inProgress = active.filter((c) => c.completionPercent > 0 && c.completionPercent < 100).length;
    const notStarted = active.filter((c) => c.completionPercent === 0).length;
    return { all: classes.length, inProgress, notStarted, completed };
  }, [classes]);

  const enrolledClassIdSet = useMemo(
    () => new Set(classes.map((c) => c.id)),
    [classes]
  );

  const catalogFilters = useMemo(
    () => ({
      search: catalogSearch,
      enroll: catalogEnrollFilter,
      categories: catalogCategories,
      credits: catalogCreditFilter,
      minRating: catalogMinRating,
      sort: catalogSort,
    }),
    [catalogSearch, catalogEnrollFilter, catalogCategories, catalogCreditFilter, catalogMinRating, catalogSort]
  );

  const filteredCatalog = useMemo(
    () => filterAndSortCatalog(publicCatalog, enrolledClassIdSet, catalogFilters, lang),
    [publicCatalog, enrolledClassIdSet, catalogFilters, lang]
  );

  const catalogFacets = useMemo(
    () => countCatalogFacets(publicCatalog, enrolledClassIdSet, catalogFilters),
    [publicCatalog, enrolledClassIdSet, catalogFilters]
  );

  // Rating options stay hidden until a course has a review: before that they always return nothing.
  const catalogHasRatings = useMemo(
    () => publicCatalog.some((c) => (c.averageRating ?? 0) > 0),
    [publicCatalog]
  );

  const totalCatalogPages = Math.max(1, Math.ceil(filteredCatalog.length / LMS_COURSES_PER_PAGE));
  const safeCatalogPage = Math.min(catalogPage, totalCatalogPages);
  const paginatedCatalog = useMemo(() => {
    const start = (safeCatalogPage - 1) * LMS_COURSES_PER_PAGE;
    return filteredCatalog.slice(start, start + LMS_COURSES_PER_PAGE);
  }, [filteredCatalog, safeCatalogPage]);

  useEffect(() => {
    setCatalogPage(1);
  }, [catalogFilters]);

  const activeCatalogFilterCount =
    (catalogSearch.trim() !== '' ? 1 : 0) +
    (catalogEnrollFilter !== 'ALL' ? 1 : 0) +
    catalogCategories.length +
    (catalogCreditFilter !== null ? 1 : 0) +
    (catalogMinRating !== null ? 1 : 0);

  const hasActiveCatalogFilters = activeCatalogFilterCount > 0;
  // The search box sits outside the filter panel, so the panel's badge does not count it.
  const catalogPanelFilterCount = activeCatalogFilterCount - (catalogSearch.trim() !== '' ? 1 : 0);

  const resetCatalogFilters = () => {
    setCatalogSearch('');
    setCatalogEnrollFilter('ALL');
    setCatalogCategories([]);
    setCatalogCreditFilter(null);
    setCatalogMinRating(null);
  };

  const toggleCatalogCategory = (categoryId: LmsCatalogCategoryId) => {
    setCatalogCategories((prev) =>
      prev.includes(categoryId) ? prev.filter((id) => id !== categoryId) : [...prev, categoryId]
    );
  };

  const getPageNumbers = (current: number, total: number): (number | '...')[] => {
    if (total <= 7) {
      return Array.from({ length: total }, (_, idx) => idx + 1);
    }
    const pages: (number | '...')[] = [1];
    if (current > 3) pages.push('...');
    const start = Math.max(2, current - 1);
    const end = Math.min(total - 1, current + 1);
    for (let p = start; p <= end; p++) pages.push(p);
    if (current < total - 2) pages.push('...');
    pages.push(total);
    return pages;
  };

  const wrongNotebookEntries = useMemo(() => {
    if (!activeClassView) return [];
    const entries: {
      itemTitle: string;
      itemId: string;
      questionContent: string;
      explanation: string;
      answerHint: string;
    }[] = [];
    for (const it of activeClassView.items) {
      if (it.itemType !== 'PRACTICE_QUIZ') continue;
      const prog = progressMap[it.id];
      const wrongIds = prog?.payload?.wrongQuestionIds || [];
      if (!wrongIds.length) continue;
      const wSet = new Set(wrongIds);
      for (const q of it.config?.questions || []) {
        if (!wSet.has(q.id)) continue;
        let answerHint = q.sampleAnswer || '';
        if (!answerHint && q.options && q.correctOptionIds?.length) {
          const cs = new Set(q.correctOptionIds);
          answerHint = q.options
            .filter((o) => cs.has(o.id))
            .map((o) => o.text)
            .join('; ');
        }
        entries.push({
          itemTitle: it.title,
          itemId: it.id,
          questionContent: q.content,
          explanation: q.explanation || '',
          answerHint,
        });
      }
    }
    return entries;
  }, [activeClassView, progressMap]);

  const gradedItems = useMemo(() => {
    if (!activeClassView) return [];
    return orderedItems.filter(
      (i) => i.itemType === 'PRACTICE_QUIZ' || i.itemType === 'ASSIGNMENT',
    );
  }, [activeClassView, orderedItems]);

  const upsertLocalProgress = (saved: LmsProgressRecord) => {
    setActiveClassView((prev) => {
      if (!prev) return prev;
      const exists = prev.progress.some((p) => p.itemId === saved.itemId);
      const next = exists
        ? prev.progress.map((p) => (p.itemId === saved.itemId ? saved : p))
        : [...prev.progress, saved];
      return { ...prev, progress: next };
    });
  };

  const handleToggleComplete = async (item: LmsItem) => {
    if (!activeClassView) return;
    const isDone = progressMap[item.id]?.status === 'COMPLETED';
    const nextStatus = isDone ? 'IN_PROGRESS' : 'COMPLETED';
    const saved = await saveStudentProgress({
      classId: activeClassView.lmsClass.id,
      itemId: item.id,
      status: nextStatus,
    });
    if (saved) {
      upsertLocalProgress(saved);
      showToast(
        nextStatus === 'COMPLETED'
          ? tx({ vi: 'Đã đánh dấu hoàn thành ✓', en: 'Marked as completed ✓', zh: '已标记为完成 ✓' })
          : tx({ vi: 'Đã bỏ đánh dấu hoàn thành.', en: 'Marked as in progress.', zh: '已取消完成标记。' }),
      );
    }
  };

  const handleSubmitAssignment = async (e: React.FormEvent, item: LmsItem) => {
    e.preventDefault();
    if (!activeClassView || !assignUrl.trim()) return;
    setSubmittingAssign(true);
    const existing = progressMap[item.id];
    const saved = await saveStudentProgress({
      classId: activeClassView.lmsClass.id,
      itemId: item.id,
      status: existing?.score !== null && existing?.score !== undefined ? 'COMPLETED' : 'IN_PROGRESS',
      score: existing?.score ?? null,
      maxScore: item.config?.maxPoints ?? 10,
      incrementAttempt: true,
      payload: {
        ...(existing?.payload || {}),
        submissionUrl: assignUrl.trim(),
        submissionNote: assignNote.trim(),
        submittedAt: new Date().toISOString(),
      },
    });
    setSubmittingAssign(false);
    if (saved) {
      upsertLocalProgress(saved);
      showToast(
        tx({
          vi: 'Đã nộp link bài tập thành công! Chờ giảng viên chấm điểm.',
          en: 'Assignment link submitted! Waiting for instructor grading.',
          zh: '作业链接已提交！等待教师批改。',
        }),
      );
    }
  };

  const handlePostQa = async (itemId: string, content: string, clearFn: () => void) => {
    if (!activeClassView || !content.trim()) return;
    const res = await studentPostQa({
      classId: activeClassView.lmsClass.id,
      itemId,
      content: content.trim(),
    });
    if (res.ok) {
      clearFn();
      setActiveClassView((prev) =>
        prev ? { ...prev, qaPosts: [...prev.qaPosts, res.qaPost] } : prev,
      );
      showToast(tx({ vi: 'Đã gửi câu hỏi tới giảng viên.', en: 'Question posted.', zh: '问题已提交给教师。' }));
    } else {
      showToast(res.error);
    }
  };

  const handleSelectItemSafe = (item: LmsItem) => {
    if (!activeClassView) return;
    const lock = isItemLockedByPrerequisite(item, activeClassView.items, progressMap);
    if (lock.locked) {
      showToast(
        tx({
          vi: `Bạn cần hoàn thành "${lock.requiredTitle}" trước khi mở mục này.`,
          en: `Please complete "${lock.requiredTitle}" first to unlock this activity.`,
          zh: `请先完成“${lock.requiredTitle}”以解锁此项活动。`,
        }),
      );
      return;
    }
    setSelectedItemId(item.id);
    setClassSubTab('COURSE');
  };

  if (booting) {
    return (
      <div className="min-h-screen bg-slate-50 flex items-center justify-center p-6">
        <div className="flex items-center gap-2.5 px-4 py-3 rounded-xl bg-white border border-slate-200 shadow-sm text-xs font-bold text-ink-700">
          <Loader2 className="w-4 h-4 animate-spin text-indigo-600" />
          {tx({ vi: 'Đang kiểm tra phiên đăng nhập LMS...', en: 'Checking LMS session...', zh: '正在检查 LMS 登录状态...' })}
        </div>
      </div>
    );
  }

  if (!student) {
    return (
      <LmsStudentAuthGate
        pendingJoinCode={routeJoinCode}
        onAuthenticated={(stu) => setStudent(stu)}
      />
    );
  }

  return (
    <div className="min-h-screen bg-slate-100/70 dark:bg-transparent flex flex-col">
      {toast && (
        <div className="fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold shadow-xl">
          {toast}
        </div>
      )}

      {/* Moodle 4.5 Primary Navigation Header */}
      <header className="sticky top-0 z-30 bg-white border-b border-slate-200 px-3 sm:px-6 h-14 flex items-center justify-between gap-2 shadow-xs">
        <div className="flex items-center gap-3 min-w-0">
          <button
            type="button"
            onClick={goToDashboard}
            className="flex items-center gap-2 text-left shrink-0"
          >
            <div className="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-blue-600 text-white flex items-center justify-center shadow-sm">
              <GraduationCap className="w-5 h-5" />
            </div>
            <div className="hidden sm:block">
              <div className="text-sm font-extrabold text-ink-900 leading-none">
                VNEconomics LMS
              </div>
              <div className="text-[10px] font-bold text-indigo-600 mt-0.5">
                {tx({ vi: 'Moodle 4.5 Learning Hub', en: 'Moodle 4.5 Learning Hub', zh: 'Moodle 4.5 学习中心' })}
              </div>
            </div>
          </button>

          <nav className="hidden lg:flex items-center gap-1 ml-2 min-w-0">
            <button
              type="button"
              onClick={goToDashboard}
              className={`px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap transition ${
                !activeClassView
                  ? 'bg-indigo-50 text-indigo-700'
                  : 'text-ink-600 hover:bg-slate-100'
              }`}
            >
              {tx({ vi: 'Bảng điều khiển', en: 'Dashboard', zh: '控制面板' })}
            </button>
            {activeClassView && (
              <span className="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold truncate max-w-[260px] hidden xl:inline">
                {activeClassView.lmsClass.title}
              </span>
            )}
          </nav>

          {isDemoStudentSession() && (
            <span className="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">
              DEMO
            </span>
          )}
        </div>

        <div className="flex items-center gap-1.5 sm:gap-2">
          <LmsHeaderRewards {...rewardsProps} />
          <LanguageSwitcher />
          <button
            type="button"
            onClick={startLmsTour}
            className="px-2.5 py-1.5 rounded-xl border border-indigo-200 bg-indigo-50 text-indigo-700 text-xs font-bold hidden sm:flex items-center gap-1"
          >
            <Compass className="w-3.5 h-3.5" />
            <span className="hidden md:inline">Tour</span>
          </button>
          <Link
            to={buildStudentProfilePath(student.email)}
            className="px-2.5 py-1.5 rounded-xl border border-brand-200 bg-brand-50 hover:bg-brand-100 text-xs font-bold text-brand-700 flex items-center gap-1.5 max-w-[190px] transition"
            title={tx({
              vi: 'Mở trang cá nhân & khóa học đã đăng ký',
              en: 'Open personal profile & enrolled courses',
              zh: '打开个人主页与已报名课程',
            })}
          >
            <User className="w-3.5 h-3.5 text-brand-600 shrink-0" />
            <span className="truncate hidden sm:inline">{student.fullName}</span>
          </Link>
          <button
            type="button"
            onClick={handleLogout}
            className="hidden sm:block p-2 rounded-xl border border-slate-200 text-rose-600 hover:bg-rose-50"
            title={tx({ vi: 'Đăng xuất', en: 'Sign out', zh: '退出登录' })}
          >
            <LogOut className="w-4 h-4" />
          </button>
          <Link
            to="/"
            className="hidden sm:inline-flex items-center whitespace-nowrap px-2.5 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-ink-600 hover:bg-slate-50"
          >
            {tx({ vi: 'Trang chủ', en: 'Home', zh: '首页' })}
          </Link>
        </div>
      </header>

      {/* ================================================================= */}
      {/* MOODLE 4.5 3-COLUMN COURSE WORKSPACE                              */}
      {/* ================================================================= */}
      {loadingClass ? (
        <div className="flex-1 flex items-center justify-center p-10 text-sm text-ink-500 gap-2">
          <Loader2 className="w-5 h-5 animate-spin text-indigo-600" />
          {tx({ vi: 'Đang mở khóa học...', en: 'Opening course...', zh: '正在打开课程...' })}
        </div>
      ) : activeClassView ? (
        <div className="flex-1 flex flex-col">
          {/* Course Hero + Secondary Navigation Tabs + Drawer Toggles */}
          <div className="bg-white border-b border-slate-200">
            <div
              className={`bg-gradient-to-r ${
                (LMS_COVER_THEMES[activeClassView.lmsClass.coverTheme] || LMS_COVER_THEMES['ocean-indigo']).gradient
              } text-white px-4 sm:px-6 py-4`}
            >
              <div className="w-full flex flex-wrap items-center justify-between gap-3">
                <div className="space-y-1 min-w-0">
                  {/* Breadcrumb */}
                  <div className="flex flex-wrap items-center gap-1.5 text-[11px] text-white/85 font-semibold">
                    <Link
                      to={buildStudentProfilePath(student.email)}
                      className="hover:underline"
                    >
                      {tx({ vi: 'Khóa học của tôi', en: 'My Courses', zh: '我的课程' })}
                    </Link>
                    <span>/</span>
                    <button
                      type="button"
                      onClick={() => {
                        setSelectedItemId('');
                        setClassSubTab('COURSE');
                      }}
                      className="hover:underline truncate max-w-[200px]"
                    >
                      {activeClassView.lmsClass.title}
                    </button>
                    {selectedItem && (
                      <>
                        <span>/</span>
                        <span className="text-white font-bold truncate max-w-[200px]">
                          {selectedItem.title}
                        </span>
                      </>
                    )}
                  </div>
                  <h1 className="text-xl sm:text-2xl font-extrabold tracking-tight truncate">
                    {activeClassView.lmsClass.title}
                  </h1>
                </div>

                {/* Drawer toggles & Share Course URL */}
                <div className="flex items-center gap-2">
                  <button
                    type="button"
                    onClick={() => handleCopyCourseUrl(activeClassView.lmsClass.joinCode)}
                    className="px-2.5 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold flex items-center gap-1.5 transition"
                    title={tx({
                      vi: 'Chép đường dẫn riêng của khóa học này',
                      en: 'Copy direct URL for this course',
                      zh: '复制本课程专属链接',
                    })}
                  >
                    <Copy className="w-3.5 h-3.5" />
                    <span className="hidden sm:inline">{tx({ vi: 'Chép link', en: 'Copy link', zh: '复制链接' })}</span>
                  </button>
                  <button
                    type="button"
                    onClick={() => setShowLeftDrawer((v) => !v)}
                    className={`px-2.5 py-1.5 rounded-xl text-xs font-bold flex items-center gap-1.5 transition ${
                      showLeftDrawer ? 'bg-white text-indigo-800' : 'bg-white/15 text-white hover:bg-white/25'
                    }`}
                  >
                    <PanelLeft className="w-3.5 h-3.5" />
                    <span className="hidden sm:inline">{tx({ vi: 'Mục lục', en: 'Index', zh: '目录' })}</span>
                  </button>
                  <button
                    type="button"
                    onClick={() => setShowRightDrawer((v) => !v)}
                    className={`px-2.5 py-1.5 rounded-xl text-xs font-bold flex items-center gap-1.5 transition ${
                      showRightDrawer ? 'bg-white text-indigo-800' : 'bg-white/15 text-white hover:bg-white/25'
                    }`}
                  >
                    <PanelRight className="w-3.5 h-3.5" />
                    <span className="hidden sm:inline">{tx({ vi: 'Khối tiện ích', en: 'Blocks', zh: '侧边模块' })}</span>
                  </button>
                </div>
              </div>
            </div>

            {/* Moodle Secondary Tabs */}
            <div className="w-full px-4 sm:px-6 lg:px-8 flex items-center gap-1 overflow-x-auto">
              {(
                [
                  { id: 'COURSE' as const, Icon: BookOpen, label: tx({ vi: 'Khóa học', en: 'Course', zh: '课程' }) },
                  { id: 'SYLLABUS' as const, Icon: FileText, label: tx({ vi: 'Đề cương', en: 'Syllabus', zh: '大纲' }) },
                  { id: 'GRADES' as const, Icon: Award, label: `${tx({ vi: 'Điểm số', en: 'Grades', zh: '成绩' })} (${gradedItems.length})` },
                  { id: 'ANNOUNCEMENTS' as const, Icon: Megaphone, label: `${tx({ vi: 'Thông báo', en: 'Announcements', zh: '公告' })} (${activeClassView.announcements.length})` },
                  { id: 'WRONG_BOOK' as const, Icon: Sparkles, label: `${tx({ vi: 'Sổ câu làm sai', en: 'Wrong Notebook', zh: '错题本' })} (${wrongNotebookEntries.length})` },
                  { id: 'QA' as const, Icon: MessageSquare, label: `${tx({ vi: 'Hỏi đáp (Q&A)', en: 'Q&A', zh: '答疑' })} (${activeClassView.qaPosts.filter((q) => !q.parentId).length})` },
                  {
                    id: 'REVIEWS' as const,
                    Icon: Star,
                    label:
                      activeReviewSummary && activeReviewSummary.totalReviews > 0
                        ? `${tx({ vi: 'Đánh giá', en: 'Reviews', zh: '评价' })} (${activeReviewSummary.averageRating.toFixed(1)} ★)`
                        : tx({ vi: 'Đánh giá', en: 'Reviews', zh: '评价' }),
                  },
                ]
              ).map(({ id, Icon, label }) => {
                const active = classSubTab === id;
                return (
                  <button
                    key={id}
                    type="button"
                    data-tour={id === 'REVIEWS' ? 'lms-tab-reviews' : undefined}
                    onClick={() => setClassSubTab(id)}
                    className={`px-3.5 py-3 text-xs font-extrabold border-b-2 flex items-center gap-1.5 whitespace-nowrap transition ${
                      active
                        ? 'border-indigo-600 text-indigo-700'
                        : 'border-transparent text-ink-600 hover:text-ink-900 hover:border-slate-300'
                    }`}
                  >
                    <Icon className="w-3.5 h-3.5" />
                    <span>{label}</span>
                  </button>
                );
              })}
            </div>
          </div>

          {/* 3-Column Moodle Body (Fixed-width slim sidebars + spacious flexible center) */}
          <div className="w-full px-3 sm:px-6 lg:px-8 py-5 flex-1 flex flex-col lg:flex-row gap-5 items-start">
            {/* LEFT DRAWER: MOODLE COURSE INDEX (Full viewport height sticky) */}
            {showLeftDrawer && (
              <aside className="w-full lg:w-[270px] xl:w-[290px] shrink-0 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col lg:sticky lg:top-[72px] lg:max-h-[calc(100vh-88px)]">
                <div className="px-4 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between shrink-0">
                  <span className="text-xs font-extrabold uppercase tracking-wider text-ink-700">
                    {tx({ vi: 'Mục lục khóa học', en: 'Course Index', zh: '课程目录' })}
                  </span>
                  <button
                    type="button"
                    onClick={() => {
                      setSelectedItemId('');
                      setClassSubTab('COURSE');
                    }}
                    className={`text-[11px] font-bold px-2 py-0.5 rounded-md ${
                      selectedItemId === '' && classSubTab === 'COURSE'
                        ? 'bg-indigo-600 text-white'
                        : 'text-indigo-600 hover:bg-indigo-50'
                    }`}
                  >
                    {tx({ vi: 'Tổng quan', en: 'All Topics', zh: '全部主题' })}
                  </button>
                </div>

                <div className="flex-1 min-h-0 max-h-[55vh] lg:max-h-none overflow-y-auto divide-y divide-slate-100">
                  {activeClassView.modules.map((mod) => {
                    const mItems = activeClassView.items.filter((i) => i.moduleId === mod.id);
                    const doneInMod = mItems.filter(
                      (i) => progressMap[i.id]?.status === 'COMPLETED',
                    ).length;
                    return (
                      <div key={mod.id} className="p-2.5 space-y-1">
                        <div className="px-2 py-1 flex items-center justify-between gap-2 text-[11px] font-extrabold text-ink-800">
                          <span className="truncate">{mod.title}</span>
                          <span className="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-ink-500 shrink-0">
                            {doneInMod}/{mItems.length}
                          </span>
                        </div>
                        <div className="space-y-0.5">
                          {mItems.map((it) => {
                            const done = progressMap[it.id]?.status === 'COMPLETED';
                            const lock = isItemLockedByPrerequisite(it, activeClassView.items, progressMap);
                            const active = selectedItemId === it.id && classSubTab === 'COURSE';
                            return (
                              <button
                                key={it.id}
                                type="button"
                                onClick={() => handleSelectItemSafe(it)}
                                className={`w-full text-left px-2.5 py-2 rounded-xl flex items-start gap-2 text-xs transition ${
                                  active
                                    ? 'bg-indigo-50 text-indigo-800 font-bold'
                                    : lock.locked
                                      ? 'text-ink-400 hover:bg-slate-50'
                                      : 'text-ink-700 hover:bg-slate-50'
                                }`}
                              >
                                {lock.locked ? (
                                  <Lock className="w-3.5 h-3.5 text-slate-400 shrink-0 mt-0.5" />
                                ) : done ? (
                                  <CheckCircle2 className="w-3.5 h-3.5 text-emerald-600 shrink-0 mt-0.5" />
                                ) : (
                                  <Circle className="w-3.5 h-3.5 text-slate-300 shrink-0 mt-0.5" />
                                )}
                                <span className="line-clamp-2 leading-snug">{it.title}</span>
                              </button>
                            );
                          })}
                        </div>
                      </div>
                    );
                  })}
                </div>
              </aside>
            )}

            {/* CENTER CONTENT AREA (Expands to fill all remaining width) */}
            <section className="w-full flex-1 min-w-0 space-y-4">
              {/* TAB: COURSE — ACCEES-LMS HERO SYLLABUS + 3-COL TOPIC TILE GRID + ACTIVE TOPIC PANEL */}
              {classSubTab === 'COURSE' && !selectedItem && (() => {
                const currentTopicId =
                  activeTopicId && activeClassView.modules.some((m) => m.id === activeTopicId)
                    ? activeTopicId
                    : activeClassView.modules[0]?.id || '';
                const activeModIdx = activeClassView.modules.findIndex((m) => m.id === currentTopicId);
                const activeMod = activeModIdx >= 0 ? activeClassView.modules[activeModIdx] : null;
                const activeModItems = activeMod
                  ? activeClassView.items.filter((i) => i.moduleId === activeMod.id)
                  : [];

                return (
                  <div className="space-y-5">
                    {/* ACCEES-LMS Hero Syllabus Banner Card */}
                    <div className="rounded-2xl bg-white border border-slate-200 border-t-4 border-t-blue-700 p-5 shadow-xs space-y-4">
                      <div className="flex flex-wrap items-center justify-between gap-2">
                        <div className="flex flex-wrap items-center gap-2 text-xs">
                          <span className="px-2.5 py-1 rounded-lg bg-orange-50 border border-orange-200 text-orange-700 font-mono font-extrabold">
                            # {activeClassView.lmsClass.joinCode}
                          </span>
                          {effectiveSyllabus.instructorName && (
                            <span className="px-2.5 py-1 rounded-lg bg-slate-100 text-ink-700 font-semibold">
                              👤 {effectiveSyllabus.instructorName}
                            </span>
                          )}
                          {effectiveSyllabus.certificateEnabled && (
                            <span className="px-2.5 py-1 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold">
                              ✓ {tx({ vi: 'Đạt chuẩn:', en: 'Passing:', zh: '结业标准：' })} ≥{effectiveSyllabus.certificateMinCompletion}% • ≥{effectiveSyllabus.certificateMinScore10}/10
                            </span>
                          )}
                        </div>
                        <button
                          type="button"
                          onClick={() => setClassSubTab('SYLLABUS')}
                          className="text-xs font-extrabold text-blue-700 hover:underline"
                        >
                          {tx({ vi: 'Xem Đề cương & CLO →', en: 'Full Syllabus & CLOs →', zh: '查看完整大纲 →' })}
                        </button>
                      </div>

                      {activeClassView.lmsClass.description && (
                        <p className="text-xs sm:text-sm text-ink-600 leading-relaxed">
                          {activeClassView.lmsClass.description}
                        </p>
                      )}

                      {/* 2-Column Inline Progress & CLOs Summary (ACCEES-LMS signature) */}
                      <div className="grid grid-cols-1 md:grid-cols-2 gap-3 pt-1">
                        {classStats && (
                          <div className="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                            <div className="flex items-center justify-between text-xs font-extrabold">
                              <span className="text-ink-700">
                                {tx({ vi: 'Tiến độ hoàn thành khóa học', en: 'Course Completion Progress', zh: '课程完成进度' })}
                              </span>
                              <span className="text-emerald-700">{classStats.completionPercent}%</span>
                            </div>
                            <div className="h-2.5 bg-slate-200 rounded-full overflow-hidden">
                              <div
                                className="h-full bg-emerald-600 rounded-full transition-all duration-300"
                                style={{ width: `${classStats.completionPercent}%` }}
                              />
                            </div>
                            <div className="flex items-center justify-between text-[11px] text-ink-500">
                              <span>
                                {tx({ vi: 'Đã xong', en: 'Completed', zh: '已完成' })}{' '}
                                <strong>{classStats.completedCount}/{classStats.totalCount}</strong>{' '}
                                {tx({ vi: 'hoạt động', en: 'activities', zh: '项活动' })}
                              </span>
                              {weightedGrade && (
                                <span className="font-extrabold text-blue-700">
                                  {weightedGrade.weightedScore10}/10 ({weightedGrade.letterGrade})
                                </span>
                              )}
                            </div>
                          </div>
                        )}

                        <div className="p-3.5 rounded-xl bg-blue-50/50 border border-blue-200/80 space-y-1.5">
                          <div className="text-xs font-extrabold text-blue-900">
                            {tx({ vi: 'Chuẩn đầu ra khóa học (CLOs)', en: 'Learning Outcomes (CLOs)', zh: '课程学习目标 (CLOs)' })}
                          </div>
                          {effectiveSyllabus.learningOutcomes.length > 0 ? (
                            <ul className="space-y-1 text-[11px] text-blue-950/90">
                              {effectiveSyllabus.learningOutcomes.slice(0, 2).map((clo, i) => (
                                <li key={i} className="line-clamp-1 flex items-center gap-1.5">
                                  <CheckCircle2 className="w-3.5 h-3.5 text-emerald-600 shrink-0" />
                                  <span className="truncate">{clo}</span>
                                </li>
                              ))}
                              {effectiveSyllabus.learningOutcomes.length > 2 && (
                                <li className="text-blue-700 font-bold">
                                  +{effectiveSyllabus.learningOutcomes.length - 2}{' '}
                                  {tx({ vi: 'chuẩn đầu ra khác...', en: 'more outcomes...', zh: '项其他目标...' })}
                                </li>
                              )}
                            </ul>
                          ) : (
                            <p className="text-[11px] text-blue-900/75">
                              {tx({
                                vi: 'Trọng số mặc định: Quiz 30% • Bài tập 40% • Hoàn thành 30%.',
                                en: 'Default weights: Quiz 30% • Assignments 40% • Completion 30%.',
                                zh: '默认权重：测验 30% • 作业 40% • 完成度 30%。',
                              })}
                            </p>
                          )}
                        </div>
                      </div>

                      {/* ACCEES-LMS Pedagogical Anchor: One Real-World Scenario */}
                      {effectiveSyllabus.capstoneScenario && (
                        <div className="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200 space-y-2">
                          <div className="flex flex-wrap items-center gap-2">
                            <span className="px-2 py-0.5 rounded-md bg-amber-600 text-white text-[10px] font-extrabold uppercase tracking-wider">
                              {tx({ vi: 'Dự án xuyên suốt học kỳ', en: 'Semester Scenario Thread', zh: '贯穿学期的实战场景' })}
                            </span>
                            <span className="text-xs font-extrabold text-amber-950">
                              {effectiveSyllabus.capstoneScenario.title}
                            </span>
                          </div>
                          <p className="text-[11px] text-amber-900/90 leading-relaxed">
                            {effectiveSyllabus.capstoneScenario.description}
                          </p>
                          {effectiveSyllabus.capstoneScenario.deliverables.length > 0 && (
                            <div className="flex flex-wrap gap-1.5 pt-0.5">
                              {effectiveSyllabus.capstoneScenario.deliverables.map((deliv, i) => (
                                <span
                                  key={i}
                                  className="px-2 py-0.5 rounded-full bg-white border border-amber-200 text-[10px] font-bold text-amber-900"
                                >
                                  ✓ {deliv}
                                </span>
                              ))}
                            </div>
                          )}
                        </div>
                      )}

                      {/* ACCEES-LMS Categorized Open Data & Reference Portals */}
                      {effectiveSyllabus.resourcePortals.length > 0 && (
                        <div className="space-y-1.5">
                          <div className="text-[10px] font-extrabold uppercase tracking-wider text-ink-500">
                            {tx({ vi: 'Kho dữ liệu & Tài liệu chuẩn khóa học', en: 'Curated Data & Reference Portals', zh: '课程权威数据与参考资源库' })}
                          </div>
                          <div className="flex flex-wrap gap-2">
                            {effectiveSyllabus.resourcePortals.map((portal, i) => (
                              <a
                                key={i}
                                href={portal.url}
                                target="_blank"
                                rel="noreferrer"
                                className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-300 text-[11px] font-bold text-ink-700 hover:text-blue-800 transition"
                              >
                                <span className="px-1.5 py-0.2 rounded-full bg-blue-100 text-blue-800 text-[9px] font-extrabold">
                                  {portal.category}
                                </span>
                                <span>{portal.name}</span>
                                <ExternalLink className="w-3 h-3 opacity-60" />
                              </a>
                            ))}
                          </div>
                        </div>
                      )}
                    </div>

                    {/* Section Eyebrow (ACCEES-LMS Orange Eyebrow) */}
                    <div className="space-y-3">
                      <div className="flex flex-wrap items-end justify-between gap-2">
                        <div>
                          <div className="text-[10px] font-extrabold uppercase tracking-widest text-orange-600">
                            {tx({ vi: 'CẤU TRÚC KHÓA HỌC & HỌC LIỆU', en: 'COURSE STRUCTURE & LEARNING MATERIALS', zh: '课程结构与学习资料' })}
                          </div>
                          <h3 className="text-base font-extrabold text-ink-900">
                            {tx({ vi: 'Chọn chủ đề để xem chi tiết bài học', en: 'Select a topic tile to explore activities', zh: '选择主题卡片查看课程活动' })}
                          </h3>
                        </div>
                        <span className="text-xs font-bold text-ink-500">
                          {activeClassView.modules.length} {tx({ vi: 'chủ đề', en: 'topics', zh: '个主题' })}
                        </span>
                      </div>

                      {/* 3-4 Column ACCEES-LMS Topic Tile Grid with Circular Progress Rings */}
                      <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-3.5">
                        {activeClassView.modules.map((mod, idx) => {
                          const mItems = activeClassView.items.filter((i) => i.moduleId === mod.id);
                          const doneCount = mItems.filter(
                            (i) => progressMap[i.id]?.status === 'COMPLETED',
                          ).length;
                          const pct = mItems.length > 0 ? Math.round((doneCount / mItems.length) * 100) : 0;
                          const isSelected = mod.id === currentTopicId;
                          const isAllDone = mItems.length > 0 && doneCount === mItems.length;

                          return (
                            <button
                              key={mod.id}
                              type="button"
                              onClick={() => setActiveTopicId(mod.id)}
                              className={`text-left p-4 rounded-2xl bg-white border transition flex flex-col justify-between gap-3 border-t-4 ${
                                isAllDone ? 'border-t-emerald-600' : 'border-t-blue-700'
                              } ${
                                isSelected
                                  ? 'border-blue-600 ring-2 ring-blue-200 shadow-md'
                                  : 'border-slate-200 hover:border-blue-300 hover:shadow-sm'
                              }`}
                            >
                              <div className="flex items-start justify-between gap-2 w-full">
                                <span className="px-2 py-0.5 rounded-md bg-blue-50 text-blue-800 text-[10px] font-extrabold uppercase tracking-wider">
                                  {idx === 0 && mod.id.endsWith('_m00')
                                    ? tx({ vi: 'GIỚI THIỆU', en: 'INTRODUCTION', zh: '课程导览' })
                                    : `${tx({ vi: 'CHỦ ĐỀ', en: 'TOPIC', zh: '主题' })} ${String(
                                        activeClassView.modules[0]?.id.endsWith('_m00') ? idx : idx + 1,
                                      ).padStart(2, '0')}`}
                                </span>
                                {/* Circular Progress Ring */}
                                <div className="relative w-10 h-10 shrink-0">
                                  <svg viewBox="0 0 36 36" className="w-10 h-10 -rotate-90">
                                    <path
                                      d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                      fill="none"
                                      stroke="#e2e8f0"
                                      strokeWidth="3.5"
                                    />
                                    <path
                                      d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                      fill="none"
                                      stroke={isAllDone ? '#16a34a' : '#1d4ed8'}
                                      strokeWidth="3.5"
                                      strokeLinecap="round"
                                      strokeDasharray={`${pct}, 100`}
                                    />
                                  </svg>
                                  <div className="absolute inset-0 flex items-center justify-center text-[10px] font-extrabold text-ink-800">
                                    {pct}%
                                  </div>
                                </div>
                              </div>

                              <div className="space-y-1">
                                <div className="text-sm font-extrabold text-ink-900 line-clamp-2 leading-snug">
                                  {mod.title}
                                </div>
                              </div>

                              <div className="flex items-center justify-between text-[11px] pt-2 border-t border-slate-100 w-full">
                                <span className="font-bold text-ink-500">
                                  {doneCount} / {mItems.length} {tx({ vi: 'mục', en: 'items', zh: '项' })}
                                </span>
                                <span
                                  className={`px-2 py-0.5 rounded-full font-extrabold text-[10px] ${
                                    isAllDone
                                      ? 'bg-emerald-100 text-emerald-800'
                                      : doneCount > 0
                                        ? 'bg-orange-100 text-orange-800'
                                        : 'bg-blue-50 text-blue-700'
                                  }`}
                                >
                                  {isAllDone
                                    ? tx({ vi: 'Hoàn thành', en: 'Completed', zh: '已完成' })
                                    : doneCount > 0
                                      ? tx({ vi: 'Đang học', en: 'In Progress', zh: '学习中' })
                                      : tx({ vi: 'Sẵn sàng', en: 'Ready', zh: '就绪' })}
                                </span>
                              </div>
                            </button>
                          );
                        })}
                      </div>
                    </div>

                    {/* Active Topic Activity Panel with 4px Left Accent Bar Cards */}
                    {activeMod && (
                      <div className="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
                        <div className="px-4 sm:px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                          <div>
                            <div className="text-[10px] font-extrabold uppercase tracking-widest text-blue-700">
                              {tx({ vi: 'NỘI DUNG CHỦ ĐỀ ĐANG CHỌN', en: 'ACTIVE TOPIC ACTIVITIES', zh: '当前主题学习活动' })}
                            </div>
                            <h4 className="text-sm sm:text-base font-extrabold text-ink-900">
                              {activeMod.title}
                            </h4>
                          </div>
                          <div className="flex items-center gap-1.5">
                            <button
                              type="button"
                              disabled={activeModIdx <= 0}
                              onClick={() => setActiveTopicId(activeClassView.modules[activeModIdx - 1].id)}
                              className="px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 text-[11px] font-bold text-ink-700 hover:bg-slate-100 disabled:opacity-40"
                            >
                              ← {tx({ vi: 'Chủ đề trước', en: 'Prev topic', zh: '上一主题' })}
                            </button>
                            <button
                              type="button"
                              disabled={activeModIdx < 0 || activeModIdx + 1 >= activeClassView.modules.length}
                              onClick={() => setActiveTopicId(activeClassView.modules[activeModIdx + 1].id)}
                              className="px-2.5 py-1.5 rounded-lg bg-blue-700 text-white text-[11px] font-bold hover:bg-blue-800 disabled:opacity-40"
                            >
                              {tx({ vi: 'Chủ đề tiếp', en: 'Next topic', zh: '下一主题' })} →
                            </button>
                          </div>
                        </div>

                        <div className="p-3.5 sm:p-4 space-y-2.5">
                          {activeModItems.length === 0 ? (
                            <div className="p-6 text-center text-xs text-ink-400">
                              {tx({ vi: 'Chủ đề này chưa có hoạt động nào.', en: 'No activities in this topic yet.', zh: '本主题暂无活动。' })}
                            </div>
                          ) : (
                            activeModItems.map((it) => {
                              const st = ITEM_STYLE[it.itemType] || ITEM_STYLE.DOCUMENT;
                              const Icon = st.Icon;
                              const prog = progressMap[it.id];
                              const done = prog?.status === 'COMPLETED';
                              const lock = isItemLockedByPrerequisite(it, activeClassView.items, progressMap);
                              const dl = getDeadlineStatus(it.config?.dueDate);

                              return (
                                <div
                                  key={it.id}
                                  className={`p-3.5 rounded-xl border border-l-4 transition flex flex-wrap items-center justify-between gap-3 ${
                                    lock.locked
                                      ? 'bg-slate-50 border-slate-200 border-l-slate-400 opacity-75'
                                      : done
                                        ? 'bg-white border-slate-200 border-l-emerald-600 hover:shadow-xs'
                                        : 'bg-white border-slate-200 border-l-blue-700 hover:border-blue-300 hover:shadow-xs'
                                  }`}
                                >
                                  <button
                                    type="button"
                                    onClick={() => handleSelectItemSafe(it)}
                                    className="flex items-start gap-3 text-left min-w-0 flex-1"
                                  >
                                    <div className={`w-10 h-10 rounded-xl ${st.iconBg} flex items-center justify-center shadow-xs shrink-0`}>
                                      {lock.locked ? <Lock className="w-5 h-5" /> : <Icon className="w-5 h-5" />}
                                    </div>
                                    <div className="min-w-0 space-y-1">
                                      <div className="flex flex-wrap items-center gap-1.5">
                                        <span className="text-[10px] font-extrabold uppercase tracking-wider px-1.5 py-0.5 rounded bg-slate-100 text-ink-600">
                                          {tx(st.label)}
                                        </span>
                                        <span className="text-sm font-extrabold text-ink-900 hover:text-blue-700">
                                          {it.title}
                                        </span>
                                      </div>
                                      {it.summary && (
                                        <p className="text-xs text-ink-500 line-clamp-1">{it.summary}</p>
                                      )}
                                      <div className="flex flex-wrap items-center gap-2 text-[11px] text-ink-500">
                                        <span>⏱ {it.estimatedMinutes}m</span>
                                        {dl.urgency !== 'NONE' && (
                                          <span
                                            className={`inline-flex items-center gap-1 px-2 py-0.5 rounded-md font-bold ${
                                              done
                                                ? 'bg-emerald-50 text-emerald-700'
                                                : dl.urgency === 'OVERDUE'
                                                  ? 'bg-rose-100 text-rose-800'
                                                  : dl.urgency === 'DUE_SOON'
                                                    ? 'bg-amber-100 text-amber-800'
                                                    : 'bg-sky-50 text-sky-700'
                                            }`}
                                          >
                                            <Calendar className="w-3 h-3" />
                                            {tx({ vi: 'Hạn:', en: 'Due:', zh: '截止：' })} {dl.formatted}
                                          </span>
                                        )}
                                        {lock.locked && (
                                          <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 font-bold">
                                            <Lock className="w-3 h-3" />
                                            {tx({ vi: 'Cần xong:', en: 'Requires:', zh: '需完成：' })} {lock.requiredTitle}
                                          </span>
                                        )}
                                      </div>
                                    </div>
                                  </button>

                                  {/* Explicit Status Pill */}
                                  <div className="shrink-0">
                                    {lock.locked ? (
                                      <span className="px-3 py-1.5 rounded-xl bg-slate-200 text-slate-600 text-[11px] font-bold inline-flex items-center gap-1">
                                        <Lock className="w-3 h-3" />
                                        {tx({ vi: 'Đang khóa', en: 'Locked', zh: '已锁定' })}
                                      </span>
                                    ) : it.itemType === 'PRACTICE_QUIZ' || it.itemType === 'ASSIGNMENT' ? (
                                      <button
                                        type="button"
                                        onClick={() => handleSelectItemSafe(it)}
                                        className={`px-3 py-1.5 rounded-xl text-[11px] font-extrabold border transition ${
                                          done
                                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                            : 'bg-blue-50 text-blue-700 border-blue-200 hover:bg-blue-100'
                                        }`}
                                      >
                                        {done
                                          ? `✓ ${prog?.score ?? prog?.bestScore ?? ''}/${prog?.maxScore ?? it.config?.maxPoints ?? ''}`
                                          : it.itemType === 'ASSIGNMENT'
                                            ? prog?.payload?.submissionUrl
                                              ? tx({ vi: 'Đã nộp (Chờ chấm)', en: 'Submitted', zh: '已提交' })
                                              : tx({ vi: 'Nộp bài →', en: 'Submit →', zh: '去提交 →' })
                                            : tx({ vi: 'Làm Quiz →', en: 'Start Quiz →', zh: '开始测验 →' })}
                                      </button>
                                    ) : (
                                      <button
                                        type="button"
                                        onClick={() => handleToggleComplete(it)}
                                        className={`px-3 py-1.5 rounded-xl text-[11px] font-extrabold border transition inline-flex items-center gap-1 ${
                                          done
                                            ? 'bg-emerald-600 text-white border-emerald-600'
                                            : 'bg-orange-50 text-orange-700 border-orange-200 hover:bg-orange-100'
                                        }`}
                                      >
                                        {done && <CheckCircle2 className="w-3.5 h-3.5" />}
                                        {done
                                          ? tx({ vi: 'Hoàn thành', en: 'Completed', zh: '已完成' })
                                          : tx({ vi: 'Chưa hoàn thành', en: 'Mark Done', zh: '未完成' })}
                                      </button>
                                    )}
                                  </div>
                                </div>
                              );
                            })
                          )}
                        </div>
                      </div>
                    )}
                  </div>
                );
              })()}

              {/* TAB: COURSE — FOCUSED ACTIVITY VIEWER */}
              {classSubTab === 'COURSE' && selectedItem && (
                <>
                  <div className="bg-white rounded-3xl border border-slate-200 shadow-xs p-5 sm:p-7 space-y-5">
                    <div className="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-slate-100">
                      <div className="space-y-1.5 min-w-0">
                        <button
                          type="button"
                          onClick={() => setSelectedItemId('')}
                          className="inline-flex items-center gap-1 text-[11px] font-bold text-indigo-600 hover:underline"
                        >
                          <ArrowLeft className="w-3.5 h-3.5" />
                          {tx({ vi: 'Quay lại toàn bộ chủ đề khóa học', en: 'Back to all course topics', zh: '返回全部课程主题' })}
                        </button>
                        <h2 className="text-xl sm:text-2xl font-extrabold text-ink-900">
                          {selectedItem.title}
                        </h2>
                        {selectedItem.summary && (
                          <p className="text-xs sm:text-sm text-ink-600">{selectedItem.summary}</p>
                        )}
                      </div>
                      {selectedItem.itemType !== 'PRACTICE_QUIZ' && selectedItem.itemType !== 'ASSIGNMENT' && (
                        <button
                          type="button"
                          onClick={() => handleToggleComplete(selectedItem)}
                          className={`px-4 py-2 rounded-xl text-xs font-extrabold flex items-center gap-1.5 shrink-0 transition ${
                            progressMap[selectedItem.id]?.status === 'COMPLETED'
                              ? 'bg-emerald-100 text-emerald-800 border border-emerald-200'
                              : 'bg-indigo-600 hover:bg-indigo-700 text-white'
                          }`}
                        >
                          <CheckCircle2 className="w-4 h-4" />
                          {progressMap[selectedItem.id]?.status === 'COMPLETED'
                            ? tx({ vi: 'Đã hoàn thành', en: 'Completed', zh: '已完成' })
                            : tx({ vi: 'Đánh dấu hoàn thành', en: 'Mark Complete', zh: '标记完成' })}
                        </button>
                      )}
                    </div>

                    {/* DOCUMENT viewer */}
                    {selectedItem.itemType === 'DOCUMENT' && (() => {
                      const preview = parseDocumentPreviewUrl(
                        selectedItem.fileUrl,
                        selectedItem.externalUrl,
                        selectedItem.fileMime,
                      );
                      return (
                        <div className="space-y-4">
                          {preview.url && (
                            <div className="flex flex-wrap items-center justify-between gap-3 p-3.5 rounded-2xl bg-blue-50 border border-blue-200">
                              <div className="text-xs font-bold text-blue-900 truncate">
                                📎 {selectedItem.fileName || selectedItem.title}
                              </div>
                              <a
                                href={preview.url}
                                target="_blank"
                                rel="noreferrer"
                                className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold inline-flex items-center gap-1.5 shrink-0"
                              >
                                <Download className="w-3.5 h-3.5" />
                                {tx({ vi: 'Mở tài liệu toàn màn hình', en: 'Open Document', zh: '新窗口打开资料' })}
                              </a>
                            </div>
                          )}
                          {preview.strategy === 'PDF_EMBED' || preview.strategy === 'GOOGLE_DRIVE_EMBED' ? (
                            <iframe
                              src={preview.url}
                              title={selectedItem.title}
                              className="w-full h-[540px] rounded-2xl border border-slate-200 bg-slate-100"
                            />
                          ) : preview.strategy === 'IMAGE' ? (
                            <img
                              src={preview.url}
                              alt={selectedItem.title}
                              className="max-h-[580px] mx-auto rounded-2xl border border-slate-200"
                            />
                          ) : !preview.url ? (
                            <div className="p-8 text-center text-xs text-ink-500 bg-slate-50 rounded-2xl">
                              {tx({ vi: 'Chưa có đường dẫn tài liệu.', en: 'No document link attached yet.', zh: '暂无资料链接。' })}
                            </div>
                          ) : null}
                          {selectedItem.contentText && (
                            <div className="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200">
                              <LmsRichContent
                                text={selectedItem.contentText}
                                selfPath={activeClassView?.lmsClass.joinCode ? `/lms/${activeClassView.lmsClass.joinCode}` : '/lms'}
                              />
                            </div>
                          )}
                        </div>
                      );
                    })()}

                    {/* VIDEO viewer */}
                    {selectedItem.itemType === 'VIDEO' && (() => {
                      const v = parseVideoEmbedUrl(selectedItem.externalUrl);
                      const checkpoints = selectedItem.config?.videoCheckpoints ?? [];
                      const pr = progressMap[selectedItem.id];
                      return (
                        <div className="space-y-4">
                          {v.embedUrl ? (
                            checkpoints.length > 0 ? (
                              <LmsInteractiveVideoPlayer
                                embedUrl={v.embedUrl}
                                title={selectedItem.title}
                                checkpoints={checkpoints}
                                preventSkipping={selectedItem.config?.preventSkipping !== false}
                                pauseOnTabSwitch={selectedItem.config?.pauseOnTabSwitch !== false}
                                initialMaxWatchedSec={pr?.payload?.videoMaxWatchedSec ?? 0}
                                initialAnswers={pr?.payload?.videoCheckpointAnswers ?? {}}
                                onCheckpointProgress={(vp) => {
                                  if (!activeClassView) return;
                                  void saveStudentProgress({
                                    classId: activeClassView.lmsClass.id,
                                    itemId: selectedItem.id,
                                    status: 'IN_PROGRESS',
                                    payload: {
                                      ...(pr?.payload ?? {}),
                                      videoMaxWatchedSec: vp.maxWatchedSec,
                                      videoRewindBuckets: vp.rewindBuckets,
                                      videoCheckpointAnswers: vp.checkpointAnswers,
                                    },
                                  });
                                }}
                              />
                            ) : (
                              <div className="aspect-video w-full rounded-2xl overflow-hidden border border-slate-200 bg-black shadow-sm">
                                <iframe
                                  src={v.embedUrl}
                                  title={selectedItem.title}
                                  className="w-full h-full"
                                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                  allowFullScreen
                                />
                              </div>
                            )
                          ) : (
                            selectedItem.externalUrl && (
                              <a
                                href={selectedItem.externalUrl}
                                target="_blank"
                                rel="noreferrer"
                                className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-600 text-white text-xs font-bold"
                              >
                                <ExternalLink className="w-4 h-4" />
                                {tx({ vi: 'Mở video bài giảng', en: 'Open Video Lecture', zh: '打开视频课程' })}
                              </a>
                            )
                          )}
                          {selectedItem.contentText && (
                            <div className="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200">
                              <LmsRichContent
                                text={selectedItem.contentText}
                                selfPath={activeClassView?.lmsClass.joinCode ? `/lms/${activeClassView.lmsClass.joinCode}` : '/lms'}
                              />
                            </div>
                          )}
                        </div>
                      );
                    })()}

                    {/* ARTICLE viewer (with optional embedded YouTube video) */}
                    {selectedItem.itemType === 'ARTICLE' && (() => {
                      const v = parseVideoEmbedUrl(selectedItem.externalUrl);
                      return (
                        <div className="space-y-5">
                          {v.embedUrl && (
                            <div className="aspect-video w-full rounded-2xl overflow-hidden border border-slate-200 bg-black shadow-sm">
                              <iframe
                                src={v.embedUrl}
                                title={selectedItem.title}
                                className="w-full h-full"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowFullScreen
                              />
                            </div>
                          )}
                          {selectedItem.contentText && (
                            <div className="max-w-none">
                              <LmsRichContent
                                text={selectedItem.contentText}
                                selfPath={activeClassView?.lmsClass.joinCode ? `/lms/${activeClassView.lmsClass.joinCode}` : '/lms'}
                              />
                            </div>
                          )}
                        </div>
                      );
                    })()}

                    {/* PRACTICE QUIZ player (ACCEES-LMS Landing Card -> Full-Screen Timed Exam Room) */}
                    {selectedItem.itemType === 'PRACTICE_QUIZ' && (
                      <LmsPracticeQuizPlayer
                        key={selectedItem.id}
                        title={selectedItem.title}
                        courseTitle={activeClassView.lmsClass.title}
                        questions={selectedItem.config?.questions || []}
                        passPercent={selectedItem.config?.passPercent ?? 70}
                        timeLimitMinutes={selectedItem.config?.timeLimitMinutes ?? selectedItem.estimatedMinutes ?? 10}
                        shuffleQuestions={Boolean(selectedItem.config?.shuffleQuestions)}
                        initialWrongIds={progressMap[selectedItem.id]?.payload?.wrongQuestionIds || []}
                        bestScore={progressMap[selectedItem.id]?.bestScore}
                        attemptsCount={progressMap[selectedItem.id]?.attemptsCount || 0}
                        onFinishAttempt={async ({ score, maxScore, passed, payload }) => {
                          const saved = await saveStudentProgress({
                            classId: activeClassView.lmsClass.id,
                            itemId: selectedItem.id,
                            status: passed ? 'COMPLETED' : 'IN_PROGRESS',
                            score,
                            maxScore,
                            incrementAttempt: true,
                            payload,
                          });
                          if (saved) upsertLocalProgress(saved);
                        }}
                      />
                    )}

                    {/* FLASHCARDS viewer */}
                    {selectedItem.itemType === 'FLASHCARDS' && (
                      <LmsFlashcardDeck
                        key={selectedItem.id}
                        cards={selectedItem.config?.flashcards || []}
                        initialRatings={progressMap[selectedItem.id]?.payload?.flashcardRatings || {}}
                        onRatingsChange={async (ratings, masteredAll) => {
                          const saved = await saveStudentProgress({
                            classId: activeClassView.lmsClass.id,
                            itemId: selectedItem.id,
                            status: masteredAll ? 'COMPLETED' : 'IN_PROGRESS',
                            payload: { flashcardRatings: ratings },
                          });
                          if (saved) upsertLocalProgress(saved);
                        }}
                      />
                    )}

                    {/* ASSIGNMENT (Moodle Link-Only Submission + Grade Status Table) */}
                    {selectedItem.itemType === 'ASSIGNMENT' && (() => {
                      const pr = progressMap[selectedItem.id];
                      const maxPts = selectedItem.config?.maxPoints ?? 10;
                      const dl = getDeadlineStatus(selectedItem.config?.dueDate);
                      return (
                        <div className="space-y-5">
                          {selectedItem.contentText && (
                            <div className="p-4 sm:p-5 rounded-2xl bg-orange-50/50 border border-orange-200">
                              <LmsRichContent
                                text={selectedItem.contentText}
                                selfPath={activeClassView?.lmsClass.joinCode ? `/lms/${activeClassView.lmsClass.joinCode}` : '/lms'}
                              />
                            </div>
                          )}

                          {selectedItem.externalUrl && (
                            <a
                              href={selectedItem.externalUrl}
                              target="_blank"
                              rel="noreferrer"
                              className="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-orange-300 text-orange-800 text-xs font-bold hover:bg-orange-50"
                            >
                              <ExternalLink className="w-3.5 h-3.5" />
                              {tx({ vi: 'Mở tài liệu hướng dẫn / mẫu bài tập', en: 'Open Reference Material', zh: '打开作业参考模板' })}
                            </a>
                          )}

                          {/* Client-side APA 7th Pre-Submission Citation Coach */}
                          <LmsApa7CoachWidget />

                          {/* Moodle Submission Status Table */}
                          <div className="rounded-2xl border border-slate-200 overflow-hidden text-xs">
                            <div className="grid grid-cols-3 border-b border-slate-200">
                              <div className="p-3 bg-slate-50 font-bold text-ink-600">
                                {tx({ vi: 'Trạng thái nộp bài', en: 'Submission status', zh: '提交状态' })}
                              </div>
                              <div className="col-span-2 p-3 font-bold">
                                {pr?.payload?.submissionUrl ? (
                                  <span className="text-emerald-700">
                                    ✓ {tx({ vi: 'Đã nộp bài', en: 'Submitted for grading', zh: '已提交等待批改' })}
                                  </span>
                                ) : (
                                  <span className="text-amber-700">
                                    {tx({ vi: 'Chưa nộp bài', en: 'No attempt yet', zh: '尚未提交' })}
                                  </span>
                                )}
                              </div>
                            </div>
                            <div className="grid grid-cols-3 border-b border-slate-200">
                              <div className="p-3 bg-slate-50 font-bold text-ink-600">
                                {tx({ vi: 'Trạng thái chấm điểm', en: 'Grading status', zh: '评分状态' })}
                              </div>
                              <div className="col-span-2 p-3 font-extrabold">
                                {pr?.score !== null && pr?.score !== undefined ? (
                                  <span className="text-indigo-700">
                                    {pr.score} / {pr.maxScore ?? maxPts}
                                  </span>
                                ) : (
                                  <span className="text-ink-500">
                                    {tx({ vi: 'Chưa chấm điểm', en: 'Not graded yet', zh: '尚未评分' })}
                                  </span>
                                )}
                              </div>
                            </div>
                            {dl.urgency !== 'NONE' && (
                              <div className="grid grid-cols-3 border-b border-slate-200">
                                <div className="p-3 bg-slate-50 font-bold text-ink-600">
                                  {tx({ vi: 'Hạn nộp', en: 'Due date', zh: '截止日期' })}
                                </div>
                                <div className="col-span-2 p-3 font-bold text-ink-800">{dl.formatted}</div>
                              </div>
                            )}
                            {pr?.payload?.teacherFeedback && (
                              <div className="grid grid-cols-3">
                                <div className="p-3 bg-slate-50 font-bold text-ink-600">
                                  {tx({ vi: 'Nhận xét giảng viên', en: 'Instructor feedback', zh: '教师评语' })}
                                </div>
                                <div className="col-span-2 p-3 text-emerald-900 bg-emerald-50/60 font-medium">
                                  {pr.payload.teacherFeedback}
                                </div>
                              </div>
                            )}
                          </div>

                          {/* ACCEES-LMS Pre-Submission Structured Rubric Table */}
                          {selectedItem.config?.rubric && selectedItem.config.rubric.length > 0 && (
                            <div className="rounded-2xl border border-indigo-200 overflow-hidden bg-white">
                              <div className="px-4 py-2.5 bg-indigo-50/80 border-b border-indigo-200 flex items-center justify-between">
                                <span className="text-xs font-extrabold text-indigo-950">
                                  📋 {tx({ vi: 'Bảng tiêu chí chấm điểm (Rubric)', en: 'Grading Rubric Criteria', zh: '作业评分标准 (Rubric)' })}
                                </span>
                                <span className="text-[11px] font-bold text-indigo-700">
                                  {tx({ vi: 'Tổng:', en: 'Total:', zh: '总分：' })} {maxPts} {tx({ vi: 'điểm', en: 'pts', zh: '分' })}
                                </span>
                              </div>
                              <div className="overflow-x-auto">
                                <table className="w-full text-xs text-left">
                                  <thead className="bg-slate-50 border-b border-slate-200 text-[10px] uppercase tracking-wider text-ink-500">
                                    <tr>
                                      <th className="px-3.5 py-2 font-extrabold">{tx({ vi: 'Tiêu chí', en: 'Criterion', zh: '评分项' })}</th>
                                      <th className="px-3 py-2 font-extrabold text-center">{tx({ vi: 'Trọng số', en: 'Weight', zh: '权重' })}</th>
                                      <th className="px-3 py-2 font-extrabold text-center">{tx({ vi: 'Điểm', en: 'Max', zh: '满分' })}</th>
                                      <th className="px-3.5 py-2 font-extrabold">{tx({ vi: 'Mô tả đạt chuẩn', en: 'Expectation', zh: '达标要求' })}</th>
                                    </tr>
                                  </thead>
                                  <tbody className="divide-y divide-slate-100">
                                    {selectedItem.config.rubric.map((r, idx) => (
                                      <tr key={idx} className="hover:bg-slate-50/70">
                                        <td className="px-3.5 py-2.5 font-extrabold text-ink-900 whitespace-nowrap">
                                          {r.criterion}
                                        </td>
                                        <td className="px-3 py-2.5 text-center font-bold text-indigo-700">
                                          {r.weightPercent}%
                                        </td>
                                        <td className="px-3 py-2.5 text-center font-extrabold text-ink-800">
                                          {r.maxPoints}
                                        </td>
                                        <td className="px-3.5 py-2.5 text-ink-600 leading-snug">
                                          {r.description}
                                        </td>
                                      </tr>
                                    ))}
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          )}

                          {/* Link-Only Submission Form */}
                          <form
                            onSubmit={(e) => handleSubmitAssignment(e, selectedItem)}
                            className="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3"
                          >
                            <div className="text-xs font-extrabold text-ink-900">
                              {tx({
                                vi: 'Nộp bài qua đường dẫn chia sẻ (Google Docs / Drive / Canva / GitHub / YouTube)',
                                en: 'Submit via Shared Link (Google Docs / Drive / Canva / GitHub / YouTube)',
                                zh: '通过分享链接提交作业（Google Docs / Drive / Canva / GitHub）',
                              })}
                            </div>
                            <input
                              type="url"
                              required
                              value={assignUrl}
                              onChange={(e) => setAssignUrl(e.target.value)}
                              placeholder={
                                selectedItem.config?.submissionHint ||
                                'https://docs.google.com/document/d/...'
                              }
                              className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-xs"
                            />
                            <textarea
                              rows={2}
                              value={assignNote}
                              onChange={(e) => setAssignNote(e.target.value)}
                              placeholder={tx({
                                vi: 'Ghi chú kèm theo cho giảng viên (không bắt buộc)...',
                                en: 'Optional note for your instructor...',
                                zh: '给教师的附加说明（选填）...',
                              })}
                              className="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                            />
                            <div className="flex justify-end">
                              <button
                                type="submit"
                                disabled={submittingAssign}
                                className="px-5 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-extrabold flex items-center gap-1.5 disabled:opacity-60"
                              >
                                {submittingAssign && <Loader2 className="w-3.5 h-3.5 animate-spin" />}
                                {pr?.payload?.submissionUrl
                                  ? tx({ vi: 'Cập nhật bài nộp', en: 'Update Submission', zh: '更新提交' })
                                  : tx({ vi: 'Nộp bài tập', en: 'Submit Assignment', zh: '提交作业' })}
                              </button>
                            </div>
                          </form>
                        </div>
                      );
                    })()}

                    {/* H5P INTERACTIVE viewer (Hybrid: Cloudflare R2 Standalone or External Embed) */}
                    {selectedItem.itemType === 'H5P' && (() => {
                      const isStandalone = selectedItem.config?.h5pMode === 'STANDALONE';
                      const h5p = parseH5pEmbedUrl(selectedItem.externalUrl);
                      return (
                        <div className="space-y-4">
                          {isStandalone && selectedItem.externalUrl ? (
                            <H5pStandalonePlayer
                              h5pFolderUrl={selectedItem.externalUrl}
                              onXApiEvent={({ completed, score, maxScore }) => {
                                void saveStudentProgress({
                                  classId: activeClassView.lmsClass.id,
                                  itemId: selectedItem.id,
                                  status: completed ? 'COMPLETED' : 'IN_PROGRESS',
                                  score,
                                  maxScore: maxScore ?? (selectedItem.config?.maxPoints ?? null),
                                  incrementAttempt: completed,
                                }).then((saved) => {
                                  if (saved) upsertLocalProgress(saved);
                                });
                              }}
                            />
                          ) : h5p.isValid ? (
                            <div className="rounded-2xl overflow-hidden border border-cyan-200 bg-white shadow-sm">
                              <div className="px-4 py-2 bg-cyan-50 border-b border-cyan-200 flex items-center justify-between gap-2 text-xs">
                                <span className="font-extrabold text-cyan-900 flex items-center gap-1.5">
                                  <Puzzle className="w-3.5 h-3.5 text-cyan-600" />
                                  {tx({ vi: 'Nội dung tương tác H5P', en: 'H5P Interactive Content', zh: 'H5P 互动内容' })}
                                </span>
                                <a
                                  href={h5p.embedUrl}
                                  target="_blank"
                                  rel="noreferrer"
                                  className="text-cyan-700 font-bold hover:underline inline-flex items-center gap-1"
                                >
                                  <ExternalLink className="w-3 h-3" />
                                  {tx({ vi: 'Mở toàn màn hình', en: 'Open Fullscreen', zh: '全屏打开' })}
                                </a>
                              </div>
                              <iframe
                                src={h5p.embedUrl}
                                title={selectedItem.title}
                                className="w-full h-[540px]"
                                allowFullScreen
                                allow="geolocation *; microphone *; camera *; midi *; encrypted-media *"
                              />
                            </div>
                          ) : (
                            <div className="p-8 text-center text-xs text-ink-500 bg-slate-50 rounded-2xl">
                              {tx({ vi: 'Chưa có đường dẫn H5P hợp lệ.', en: 'No valid H5P link attached.', zh: '暂无有效的 H5P 链接。' })}
                            </div>
                          )}
                          {selectedItem.contentText && (
                            <div className="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200">
                              <LmsRichContent
                                text={selectedItem.contentText}
                                selfPath={activeClassView?.lmsClass.joinCode ? `/lms/${activeClassView.lmsClass.joinCode}` : '/lms'}
                              />
                            </div>
                          )}
                        </div>
                      );
                    })()}

                    {/* EXAM LINK viewer */}
                    {selectedItem.itemType === 'EXAM_LINK' && (
                      <div className="p-8 rounded-3xl bg-gradient-to-br from-violet-50 via-white to-indigo-50 border border-violet-200 text-center space-y-4">
                        <Link2 className="w-10 h-10 text-violet-600 mx-auto" />
                        <div className="space-y-1">
                          <h3 className="text-lg font-extrabold text-ink-900">
                            {selectedItem.config?.examTitle || selectedItem.title}
                          </h3>
                          <p className="text-xs text-ink-600">
                            {tx({ vi: 'Mã phòng thi:', en: 'Room PIN:', zh: '考场码：' })}{' '}
                            <span className="font-mono font-extrabold text-violet-800">
                              {selectedItem.config?.roomPin || '—'}
                            </span>{' '}
                            {selectedItem.config?.durationMinutes
                              ? `• ${selectedItem.config.durationMinutes} ${tx({ vi: 'phút', en: 'min', zh: '分钟' })}`
                              : ''}
                          </p>
                        </div>
                        <Link
                          to={selectedItem.config?.roomPin ? `/?pin=${selectedItem.config.roomPin}` : '/'}
                          className="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-sm font-extrabold shadow-sm"
                        >
                          {tx({ vi: 'Vào phòng thi ngay', en: 'Enter Exam Room', zh: '立即进入考场' })}
                          <ArrowRight className="w-4 h-4" />
                        </Link>
                      </div>
                    )}
                  </div>

                  {/* Prev / Jump-to Dropdown / Next navigation (ACCEES-LMS standard) */}
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <button
                      type="button"
                      disabled={selectedIndex <= 0}
                      onClick={() => handleSelectItemSafe(orderedItems[selectedIndex - 1])}
                      className="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-ink-700 hover:bg-slate-50 disabled:opacity-40 flex items-center gap-1.5"
                    >
                      <ArrowLeft className="w-3.5 h-3.5" />
                      {tx({ vi: 'Hoạt động trước', en: 'Previous', zh: '上一项' })}
                    </button>
                    <select
                      aria-label={tx({ vi: 'Nhảy tới hoạt động', en: 'Jump to activity', zh: '跳转到学习活动' })}
                      value={selectedItem.id}
                      onChange={(e) => {
                        const target = orderedItems.find((it) => it.id === e.target.value);
                        if (target) handleSelectItemSafe(target);
                      }}
                      className="flex-1 min-w-[180px] max-w-sm px-3 py-2.5 rounded-xl bg-white border border-slate-300 text-xs font-bold text-ink-700"
                    >
                      {orderedItems.map((it, i) => (
                        <option key={it.id} value={it.id}>
                          {i + 1}. {it.title}
                        </option>
                      ))}
                    </select>
                    <button
                      type="button"
                      disabled={selectedIndex < 0 || selectedIndex + 1 >= orderedItems.length}
                      onClick={() => handleSelectItemSafe(orderedItems[selectedIndex + 1])}
                      className="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold disabled:opacity-40 flex items-center gap-1.5"
                    >
                      {tx({ vi: 'Hoạt động tiếp theo', en: 'Next Activity', zh: '下一项' })}
                      <ArrowRight className="w-3.5 h-3.5" />
                    </button>
                  </div>

                  {/* Inline Lesson Q&A */}
                  {activeClassView.lmsClass.allowQa && (
                    <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-3">
                      <div className="text-xs font-extrabold text-ink-900 flex items-center gap-1.5">
                        <MessageSquare className="w-4 h-4 text-indigo-600" />
                        {tx({ vi: 'Thắc mắc về bài học này?', en: 'Questions about this activity?', zh: '对本节有疑问？' })}
                      </div>
                      <div className="flex gap-2">
                        <input
                          type="text"
                          value={lessonQaInput}
                          onChange={(e) => setLessonQaInput(e.target.value)}
                          placeholder={tx({ vi: 'Gửi câu hỏi cho giảng viên...', en: 'Ask your instructor...', zh: '向教师提问...' })}
                          className="flex-1 px-3 py-2 rounded-xl border border-slate-300 text-xs"
                        />
                        <button
                          type="button"
                          onClick={() => handlePostQa(selectedItem.id, lessonQaInput, () => setLessonQaInput(''))}
                          className="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-bold flex items-center gap-1"
                        >
                          <Send className="w-3.5 h-3.5" />
                          {tx({ vi: 'Gửi', en: 'Ask', zh: '提问' })}
                        </button>
                      </div>
                    </div>
                  )}
                </>
              )}

              {/* TAB: INTERNATIONAL SYLLABUS & CLOs */}
              {classSubTab === 'SYLLABUS' && (
                <div className="space-y-4">
                  <div className="p-5 sm:p-6 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-5">
                    <div className="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                      <div>
                        <h3 className="text-lg font-extrabold text-ink-900">
                          {tx({ vi: 'Đề cương khóa học (Course Syllabus)', en: 'Course Syllabus', zh: '课程教学大纲' })}
                        </h3>
                        <p className="text-xs text-ink-500 mt-0.5">
                          {activeClassView.lmsClass.description}
                        </p>
                      </div>
                      {weightedGrade?.certificateEligible && (
                        <button
                          type="button"
                          onClick={() => setCertModalOpen(true)}
                          className="px-4 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white text-xs font-extrabold flex items-center gap-1.5 shadow-sm"
                        >
                          <Award className="w-4 h-4" />
                          {tx({ vi: 'Xem Chứng nhận (PDF)', en: 'View Certificate', zh: '查看结业证书' })}
                        </button>
                      )}
                    </div>

                    {/* Instructor info card */}
                    {(effectiveSyllabus.instructorName || effectiveSyllabus.officeHours || effectiveSyllabus.contactEmail) && (
                      <div className="p-4 rounded-2xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        <div>
                          <div className="text-[10px] font-bold uppercase text-ink-400">{tx({ vi: 'Giảng viên', en: 'Instructor', zh: '主讲教师' })}</div>
                          <div className="font-extrabold text-ink-900 mt-0.5">{effectiveSyllabus.instructorName || '—'}</div>
                          {effectiveSyllabus.instructorTitle && (
                            <div className="text-[11px] text-ink-500">{effectiveSyllabus.instructorTitle}</div>
                          )}
                        </div>
                        <div>
                          <div className="text-[10px] font-bold uppercase text-ink-400">{tx({ vi: 'Giờ tiếp sinh viên', en: 'Office Hours', zh: '答疑时间' })}</div>
                          <div className="font-bold text-ink-800 mt-0.5">{effectiveSyllabus.officeHours || '—'}</div>
                        </div>
                        <div>
                          <div className="text-[10px] font-bold uppercase text-ink-400">Email</div>
                          <div className="font-bold text-indigo-700 mt-0.5">{effectiveSyllabus.contactEmail || '—'}</div>
                        </div>
                      </div>
                    )}

                    {/* CLOs */}
                    {effectiveSyllabus.learningOutcomes.length > 0 && (
                      <div className="space-y-2">
                        <h4 className="text-xs font-extrabold uppercase tracking-wider text-ink-700">
                          {tx({ vi: 'Chuẩn đầu ra khóa học (CLOs)', en: 'Course Learning Outcomes (CLOs)', zh: '课程学习目标 (CLOs)' })}
                        </h4>
                        <div className="space-y-1.5">
                          {effectiveSyllabus.learningOutcomes.map((clo, idx) => (
                            <div key={idx} className="p-3 rounded-xl bg-emerald-50/60 border border-emerald-200 text-xs text-emerald-950 flex items-start gap-2">
                              <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                              <span>{clo}</span>
                            </div>
                          ))}
                        </div>
                      </div>
                    )}

                    {/* Grading Weights Bar */}
                    <div className="space-y-2">
                      <h4 className="text-xs font-extrabold uppercase tracking-wider text-ink-700">
                        {tx({ vi: 'Cơ cấu tính điểm tổng kết LMS', en: 'Grading Breakdown', zh: '综合成绩权重构成' })}
                      </h4>
                      <div className="h-3 rounded-full overflow-hidden flex bg-slate-200">
                        <div
                          className="bg-indigo-600"
                          style={{ width: `${effectiveSyllabus.gradingWeights.quizPercent}%` }}
                          title={`Quiz ${effectiveSyllabus.gradingWeights.quizPercent}%`}
                        />
                        <div
                          className="bg-orange-500"
                          style={{ width: `${effectiveSyllabus.gradingWeights.assignmentPercent}%` }}
                          title={`Assignments ${effectiveSyllabus.gradingWeights.assignmentPercent}%`}
                        />
                        <div
                          className="bg-emerald-500"
                          style={{ width: `${effectiveSyllabus.gradingWeights.completionPercent}%` }}
                          title={`Completion ${effectiveSyllabus.gradingWeights.completionPercent}%`}
                        />
                      </div>
                      <div className="flex flex-wrap gap-3 text-xs font-bold">
                        <span className="text-indigo-700">● Quiz: {effectiveSyllabus.gradingWeights.quizPercent}%</span>
                        <span className="text-orange-700">● {tx({ vi: 'Bài tập:', en: 'Assignments:', zh: '作业：' })} {effectiveSyllabus.gradingWeights.assignmentPercent}%</span>
                        <span className="text-emerald-700">● {tx({ vi: 'Hoàn thành bài học:', en: 'Completion:', zh: '完成度：' })} {effectiveSyllabus.gradingWeights.completionPercent}%</span>
                      </div>
                    </div>

                    {/* Certificate policy */}
                    {effectiveSyllabus.certificateEnabled && (
                      <div className="p-4 rounded-2xl bg-amber-50/70 border border-amber-200 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div className="space-y-0.5">
                          <div className="font-extrabold text-amber-950 flex items-center gap-1.5">
                            <Award className="w-4 h-4 text-amber-600" />
                            {tx({ vi: 'Điều kiện nhận Chứng nhận hoàn thành', en: 'Certificate Eligibility Criteria', zh: '结业证书获取条件' })}
                          </div>
                          <div className="text-amber-900">
                            {tx({ vi: 'Tiến độ', en: 'Completion', zh: '完成度' })} ≥ <strong>{effectiveSyllabus.certificateMinCompletion}%</strong> &amp;{' '}
                            {tx({ vi: 'Điểm tổng kết', en: 'Weighted Score', zh: '综合成绩' })} ≥ <strong>{effectiveSyllabus.certificateMinScore10}/10</strong>
                          </div>
                        </div>
                        {weightedGrade && (
                          <span className={`px-3 py-1 rounded-full font-extrabold ${weightedGrade.certificateEligible ? 'bg-emerald-600 text-white' : 'bg-white text-amber-800 border border-amber-300'}`}>
                            {weightedGrade.certificateEligible
                              ? tx({ vi: '✓ Đủ điều kiện cấp', en: '✓ Eligible', zh: '✓ 已达标' })
                              : `${weightedGrade.completionPercent}% • ${weightedGrade.weightedScore10}/10`}
                          </span>
                        )}
                      </div>
                    )}
                  </div>
                </div>
              )}

              {/* TAB: MOODLE USER GRADES REPORT */}
              {classSubTab === 'GRADES' && (
                <div className="rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-xs">
                  <div className="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <h3 className="text-sm font-extrabold text-ink-900">
                      {tx({ vi: 'Bảng điểm cá nhân (User Grade Report)', en: 'User Grade Report', zh: '个人成绩单' })}
                    </h3>
                    <div className="flex flex-wrap items-center gap-2">
                      {weightedGrade && (
                        <span className="px-2.5 py-1 rounded-full bg-indigo-100 text-indigo-800 text-xs font-extrabold">
                          {tx({ vi: 'Tổng kết:', en: 'Weighted:', zh: '综合：' })} {weightedGrade.weightedScore10}/10 ({weightedGrade.letterGrade})
                        </span>
                      )}
                      {weightedGrade?.certificateEligible && (
                        <button
                          type="button"
                          onClick={() => setCertModalOpen(true)}
                          className="px-3 py-1 rounded-full bg-amber-500 hover:bg-amber-600 text-white text-xs font-extrabold inline-flex items-center gap-1"
                        >
                          <Award className="w-3.5 h-3.5" />
                          {tx({ vi: 'Chứng nhận PDF', en: 'Certificate', zh: '结业证书' })}
                        </button>
                      )}
                    </div>
                  </div>
                  <div className="overflow-x-auto">
                    <table className="w-full text-xs text-left">
                      <thead className="bg-slate-50 text-ink-600 border-b border-slate-200">
                        <tr>
                          <th className="px-4 py-2.5 font-bold">{tx({ vi: 'Hoạt động chấm điểm', en: 'Grade Item', zh: '评分项目' })}</th>
                          <th className="px-4 py-2.5 font-bold">{tx({ vi: 'Điểm số', en: 'Grade', zh: '得分' })}</th>
                          <th className="px-4 py-2.5 font-bold">{tx({ vi: 'Tỷ lệ', en: 'Percentage', zh: '百分比' })}</th>
                          <th className="px-4 py-2.5 font-bold">{tx({ vi: 'Nhận xét', en: 'Feedback', zh: '评语' })}</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-slate-100">
                        {gradedItems.length === 0 ? (
                          <tr>
                            <td colSpan={4} className="px-4 py-8 text-center text-ink-400">
                              {tx({ vi: 'Chưa có bài Quiz hoặc Bài tập chấm điểm nào.', en: 'No graded quizzes or assignments yet.', zh: '暂无评分测验或作业。' })}
                            </td>
                          </tr>
                        ) : (
                          gradedItems.map((it) => {
                            const pr = progressMap[it.id];
                            const sc = pr?.bestScore ?? pr?.score ?? null;
                            const max = pr?.maxScore ?? it.config?.maxPoints ?? it.config?.questions?.length ?? 10;
                            const pct = sc !== null && max > 0 ? Math.round((sc / max) * 100) : null;
                            return (
                              <tr key={it.id} className="hover:bg-slate-50">
                                <td className="px-4 py-3">
                                  <button
                                    type="button"
                                    onClick={() => handleSelectItemSafe(it)}
                                    className="font-bold text-indigo-700 hover:underline text-left"
                                  >
                                    {it.title}
                                  </button>
                                </td>
                                <td className="px-4 py-3 font-extrabold text-ink-900">
                                  {sc !== null ? `${sc} / ${max}` : '—'}
                                </td>
                                <td className="px-4 py-3 font-bold text-emerald-700">
                                  {pct !== null ? `${pct}%` : '—'}
                                </td>
                                <td className="px-4 py-3 text-ink-600">
                                  {pr?.payload?.teacherFeedback || '—'}
                                </td>
                              </tr>
                            );
                          })
                        )}
                      </tbody>
                    </table>
                  </div>
                </div>
              )}

              {/* TAB: ANNOUNCEMENTS */}
              {classSubTab === 'ANNOUNCEMENTS' && (
                <div className="space-y-3">
                  {activeClassView.announcements.length === 0 ? (
                    <div className="p-8 rounded-2xl bg-white border border-dashed border-slate-300 text-center text-xs text-ink-500">
                      {tx({ vi: 'Chưa có thông báo nào từ giảng viên.', en: 'No announcements yet.', zh: '暂无教师公告。' })}
                    </div>
                  ) : (
                    activeClassView.announcements.map((ann) => (
                      <div key={ann.id} className="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-2">
                        <div className="flex items-center gap-2">
                          {ann.isPinned && <Pin className="w-4 h-4 text-amber-600" />}
                          <h3 className="text-base font-extrabold text-ink-900">{ann.title}</h3>
                        </div>
                        <p className="text-sm text-ink-700 whitespace-pre-line leading-relaxed">{ann.content}</p>
                        <div className="text-[11px] text-ink-400">
                          {ann.authorName} • {ann.createdAt.slice(0, 16).replace('T', ' ')}
                        </div>
                      </div>
                    ))
                  )}
                </div>
              )}

              {/* TAB: WRONG-ANSWER NOTEBOOK */}
              {classSubTab === 'WRONG_BOOK' && (
                <div className="space-y-3">
                  {wrongNotebookEntries.length === 0 ? (
                    <div className="p-10 rounded-2xl bg-emerald-50 border border-emerald-200 text-center space-y-1">
                      <div className="text-base font-extrabold text-emerald-900">
                        {tx({ vi: 'Sổ câu làm sai đang trống 🎉', en: 'Your Wrong-Answer Notebook is empty 🎉', zh: '您的错题本目前为空 🎉' })}
                      </div>
                      <p className="text-xs text-emerald-700">
                        {tx({
                          vi: 'Mỗi khi bạn trả lời sai câu nào trong Quiz ôn tập, hệ thống sẽ tự động lưu lại đây để bạn ôn kỹ trước khi thi.',
                          en: 'Any question you miss in a Practice Quiz is automatically saved here for focused review.',
                          zh: '您在练习测验中答错的题目会自动收录于此，方便考前重点复习。',
                        })}
                      </p>
                    </div>
                  ) : (
                    wrongNotebookEntries.map((entry, i) => (
                      <div key={`${entry.itemId}_${i}`} className="p-5 rounded-2xl bg-white border border-rose-200 shadow-xs space-y-2">
                        <div className="flex items-center justify-between gap-2">
                          <span className="px-2 py-0.5 rounded bg-rose-50 text-rose-700 text-[10px] font-bold">
                            {entry.itemTitle}
                          </span>
                          <button
                            type="button"
                            onClick={() => {
                              setSelectedItemId(entry.itemId);
                              setClassSubTab('COURSE');
                            }}
                            className="text-xs font-bold text-indigo-600 hover:underline"
                          >
                            {tx({ vi: 'Làm lại Quiz →', en: 'Retry Quiz →', zh: '重做测验 →' })}
                          </button>
                        </div>
                        <div className="text-sm font-bold text-ink-900">
                          <MathText text={entry.questionContent} />
                        </div>
                        {entry.answerHint && (
                          <div className="text-xs text-emerald-800 bg-emerald-50 border border-emerald-200 px-3 py-2 rounded-xl">
                            <strong>{tx({ vi: 'Đáp án đúng:', en: 'Answer:', zh: '参考答案：' })}</strong>{' '}
                            <MathText text={entry.answerHint} />
                          </div>
                        )}
                        {entry.explanation && (
                          <div className="text-xs text-ink-600 leading-relaxed">
                            <MathText text={entry.explanation} />
                          </div>
                        )}
                      </div>
                    ))
                  )}
                </div>
              )}

              {/* TAB: CLASS Q&A */}
              {classSubTab === 'QA' && (
                <div className="space-y-4">
                  <div className="p-4 rounded-2xl bg-white border border-slate-200 flex gap-2">
                    <input
                      type="text"
                      value={qaInput}
                      onChange={(e) => setQaInput(e.target.value)}
                      placeholder={tx({
                        vi: 'Đặt câu hỏi thảo luận chung cho lớp...',
                        en: 'Ask a general question for the class...',
                        zh: '向班级提出讨论问题...',
                      })}
                      className="flex-1 px-3 py-2 rounded-xl border border-slate-300 text-xs"
                    />
                    <button
                      type="button"
                      onClick={() => handlePostQa('', qaInput, () => setQaInput(''))}
                      className="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-bold flex items-center gap-1"
                    >
                      <Send className="w-3.5 h-3.5" />
                      {tx({ vi: 'Đăng', en: 'Post', zh: '发布' })}
                    </button>
                  </div>

                  {activeClassView.qaPosts
                    .filter((q) => !q.parentId)
                    .map((q) => {
                      const replies = activeClassView.qaPosts.filter((r) => r.parentId === q.id);
                      return (
                        <div key={q.id} className="p-4 rounded-2xl bg-white border border-slate-200 space-y-2.5">
                          <div className="flex items-center justify-between gap-2 text-xs">
                            <span className="font-extrabold text-ink-900">
                              {q.authorName}
                              {q.studentCode ? ` • ${q.studentCode}` : ''}
                            </span>
                            {q.isResolved && (
                              <span className="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                                ✓ {tx({ vi: 'Đã giải đáp', en: 'Resolved', zh: '已解答' })}
                              </span>
                            )}
                          </div>
                          <p className="text-sm text-ink-800 whitespace-pre-line">{q.content}</p>
                          {replies.length > 0 && (
                            <div className="pl-4 border-l-2 border-indigo-200 space-y-1.5 pt-1">
                              {replies.map((r) => (
                                <div key={r.id} className="p-2.5 rounded-xl bg-slate-50 text-xs">
                                  <span
                                    className={`font-bold mr-1.5 ${
                                      r.authorRole === 'INSTRUCTOR' ? 'text-indigo-700' : 'text-ink-800'
                                    }`}
                                  >
                                    {r.authorName}
                                    {r.authorRole === 'INSTRUCTOR' ? ' (GV)' : ''}:
                                  </span>
                                  <span className="text-ink-700">{r.content}</span>
                                </div>
                              ))}
                            </div>
                          )}
                        </div>
                      );
                    })}
                </div>
              )}

              {/* REVIEWS & STAR RATINGS TAB */}
              {classSubTab === 'REVIEWS' && (
                <LmsCourseReviewsPanel
                  classId={activeClassView.lmsClass.id}
                  student={student}
                  onRequireLogin={handleLogout}
                  onSummaryChange={setActiveReviewSummary}
                />
              )}
            </section>

            {/* RIGHT DRAWER: MOODLE BLOCK DRAWER (Slim fixed width, full-height sticky) */}
            {showRightDrawer && (
              <aside className="w-full lg:w-[270px] xl:w-[290px] shrink-0 space-y-4 lg:sticky lg:top-[72px] lg:max-h-[calc(100vh-88px)] lg:overflow-y-auto">
                {/* Block 1: Course Completion Ring */}
                {classStats && (
                  <div className="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-3">
                    <div className="text-xs font-extrabold uppercase tracking-wider text-ink-600">
                      {tx({ vi: 'Tiến độ hoàn thành', en: 'Course Completion', zh: '课程完成度' })}
                    </div>
                    <div className="flex items-center gap-4">
                      <div className="relative w-16 h-16 shrink-0">
                        <svg viewBox="0 0 36 36" className="w-16 h-16 -rotate-90">
                          <path
                            d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                            fill="none"
                            stroke="#e2e8f0"
                            strokeWidth="3.2"
                          />
                          <path
                            d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                            fill="none"
                            stroke="#4f46e5"
                            strokeWidth="3.2"
                            strokeLinecap="round"
                            strokeDasharray={`${classStats.completionPercent}, 100`}
                          />
                        </svg>
                        <div className="absolute inset-0 flex items-center justify-center text-sm font-extrabold text-indigo-700">
                          {classStats.completionPercent}%
                        </div>
                      </div>
                      <div className="text-xs space-y-1">
                        <div className="font-extrabold text-ink-900">
                          {classStats.completedCount}/{classStats.totalCount}{' '}
                          {tx({ vi: 'hoạt động xong', en: 'completed', zh: '项已完成' })}
                        </div>
                        {classStats.avgQuizPercent !== null && (
                          <div className="text-ink-500">
                            {tx({ vi: 'Quiz TB:', en: 'Avg Quiz:', zh: '测验均分：' })}{' '}
                            <strong className="text-violet-700">{classStats.avgQuizPercent}%</strong>
                          </div>
                        )}
                        <div className="text-ink-500">
                          {tx({ vi: 'Thẻ đã thuộc:', en: 'Cards mastered:', zh: '已掌握闪卡：' })}{' '}
                          <strong className="text-amber-600">{classStats.masteredFlashcards}</strong>
                        </div>
                        {weightedGrade && (
                          <div className="text-ink-500">
                            {tx({ vi: 'Điểm tổng kết:', en: 'Grade:', zh: '综合分：' })}{' '}
                            <strong className="text-indigo-700">
                              {weightedGrade.weightedScore10}/10 ({weightedGrade.letterGrade})
                            </strong>
                          </div>
                        )}
                      </div>
                    </div>
                    {weightedGrade?.certificateEligible && (
                      <button
                        type="button"
                        onClick={() => setCertModalOpen(true)}
                        className="w-full py-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white text-xs font-extrabold flex items-center justify-center gap-1.5 shadow-xs"
                      >
                        <Award className="w-4 h-4" />
                        {tx({ vi: 'Tải Chứng nhận (PDF + QR)', en: 'Download Certificate', zh: '下载结业证书' })}
                      </button>
                    )}
                  </div>
                )}

                {/* Block 2: Upcoming Deadlines (Moodle Timeline + .ics Export) */}
                <div className="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-2.5">
                  <div className="flex items-center justify-between gap-2">
                    <div className="text-xs font-extrabold uppercase tracking-wider text-ink-600 flex items-center gap-1.5">
                      <Calendar className="w-3.5 h-3.5 text-indigo-600" />
                      {tx({ vi: 'Sự kiện & Hạn nộp', en: 'Upcoming Events', zh: '近期截止事项' })}
                    </div>
                    {upcomingDeadlines.length > 0 && (
                      <button
                        type="button"
                        onClick={() =>
                          downloadLmsDeadlinesIcs(activeClassView.lmsClass, activeClassView.items)
                        }
                        className="text-[10px] font-extrabold text-indigo-700 hover:underline inline-flex items-center gap-1"
                        title={tx({ vi: 'Xuất file lịch .ics cho Google Calendar / Apple Calendar', en: 'Export .ics for Google/Apple Calendar', zh: '导出 .ics 日历文件' })}
                      >
                        <Download className="w-3 h-3" />
                        .ics
                      </button>
                    )}
                  </div>
                  {upcomingDeadlines.length === 0 ? (
                    <p className="text-xs text-ink-400">
                      {tx({ vi: 'Không có hạn nộp nào sắp tới.', en: 'No upcoming deadlines.', zh: '暂无近期截止事项。' })}
                    </p>
                  ) : (
                    <div className="space-y-2">
                      {upcomingDeadlines.slice(0, 5).map(({ item, urgency, formatted, completed }) => (
                        <button
                          key={item.id}
                          type="button"
                          onClick={() => handleSelectItemSafe(item)}
                          className="w-full text-left p-2.5 rounded-xl border border-slate-100 hover:border-indigo-200 hover:bg-indigo-50/40 transition space-y-0.5"
                        >
                          <div className="text-xs font-bold text-ink-900 line-clamp-1">{item.title}</div>
                          <div
                            className={`text-[10px] font-bold ${
                              completed
                                ? 'text-emerald-600'
                                : urgency === 'OVERDUE'
                                  ? 'text-rose-600'
                                  : urgency === 'DUE_SOON'
                                    ? 'text-amber-600'
                                    : 'text-sky-600'
                            }`}
                          >
                            {completed ? '✓ ' : ''}
                            {formatted}
                          </div>
                        </button>
                      ))}
                    </div>
                  )}
                </div>

                {/* Block 3: Moodle Course Badges */}
                <div className="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-2.5">
                  <div className="text-xs font-extrabold uppercase tracking-wider text-ink-600 flex items-center gap-1.5">
                    <Trophy className="w-3.5 h-3.5 text-amber-500" />
                    {tx({ vi: 'Huy hiệu khóa học', en: 'Course Badges', zh: '课程徽章' })}
                  </div>
                  <div className="grid grid-cols-2 gap-2">
                    {courseBadges.map((b) => (
                      <div
                        key={b.id}
                        title={tx(b.description)}
                        className={`p-2.5 rounded-xl border text-center space-y-1 transition ${
                          b.earned
                            ? `bg-gradient-to-br ${b.color} text-white border-transparent shadow-xs`
                            : 'bg-slate-50 text-ink-400 border-slate-200 opacity-60 grayscale'
                        }`}
                      >
                        <Award className="w-5 h-5 mx-auto" />
                        <div className="text-[10px] font-extrabold leading-tight">{tx(b.title)}</div>
                      </div>
                    ))}
                  </div>
                </div>

                {/* Block 4: Latest Announcements */}
                {activeClassView.announcements.length > 0 && (
                  <div className="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-2">
                    <div className="flex items-center justify-between">
                      <span className="text-xs font-extrabold uppercase tracking-wider text-ink-600">
                        {tx({ vi: 'Thông báo mới', en: 'Latest News', zh: '最新公告' })}
                      </span>
                      <button
                        type="button"
                        onClick={() => setClassSubTab('ANNOUNCEMENTS')}
                        className="text-[11px] font-bold text-indigo-600 hover:underline"
                      >
                        {tx({ vi: 'Xem hết', en: 'All', zh: '全部' })}
                      </button>
                    </div>
                    {activeClassView.announcements.slice(0, 2).map((ann) => (
                      <div key={ann.id} className="p-2.5 rounded-xl bg-slate-50 space-y-0.5">
                        <div className="text-xs font-bold text-ink-900 line-clamp-1">{ann.title}</div>
                        <div className="text-[11px] text-ink-500 line-clamp-2">{ann.content}</div>
                      </div>
                    ))}
                  </div>
                )}
              </aside>
            )}
          </div>
        </div>
      ) : (
        /* ================================================================= */
        /* MOODLE 4.5 STUDENT DASHBOARD ("My Courses")                       */
        /* ================================================================= */
        <main className="w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6 flex-1">
          {inviteCourse && (
            <div className="p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-indigo-300 shadow-xs flex flex-wrap items-center justify-between gap-4">
              <div className="space-y-1 min-w-0 flex-1">
                <div className="flex flex-wrap items-center gap-2 text-[10px] font-extrabold uppercase tracking-wider text-indigo-700">
                  <span>{tx({ vi: 'Liên kết khóa học trực tiếp', en: 'Direct Course Link', zh: '课程直达链接' })}</span>
                  <span className="px-2 py-0.5 rounded bg-white border border-indigo-200 font-mono">
                    /lms/{inviteCourse.joinCode}
                  </span>
                  {inviteCourse.enrollmentMode === 'OPEN_CATALOG' && (
                    <span className="px-2 py-0.5 rounded-full bg-emerald-600 text-white">
                      {tx({ vi: 'MIỄN PHÍ', en: 'FREE', zh: '免费' })}
                    </span>
                  )}
                </div>
                <h2 className="text-base font-extrabold text-ink-900 truncate">{inviteCourse.title}</h2>
                {inviteCourse.description && (
                  <p className="text-xs text-ink-600 line-clamp-2">{inviteCourse.description}</p>
                )}
              </div>
              <div className="flex items-center gap-2 shrink-0">
                <button
                  type="button"
                  disabled={joining}
                  onClick={async () => {
                    setJoining(true);
                    const res = await studentJoinClass(inviteCourse.joinCode);
                    setJoining(false);
                    if (res.ok) {
                      await loadDashboard();
                      if (res.status === 'ACTIVE') {
                        showToast(
                          tx({
                            vi: `Đã ghi danh vào "${localizeLmsClass(res.lmsClass, lmsDict).title}"!`,
                            en: `Enrolled in "${localizeLmsClass(res.lmsClass, lmsDict).title}"!`,
                            zh: `已加入“${localizeLmsClass(res.lmsClass, lmsDict).title}”！`,
                          }),
                        );
                        await openClass(res.lmsClass.id);
                      } else {
                        setInviteCourse(null);
                        showToast(
                          tx({
                            vi: 'Đã gửi yêu cầu tham gia lớp. Vui lòng chờ giảng viên duyệt.',
                            en: 'Join request sent. Please wait for instructor approval.',
                            zh: '已发送加入申请，请等待教师审核。',
                          }),
                        );
                      }
                    } else {
                      showToast(res.error);
                    }
                  }}
                  className="px-4 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-extrabold flex items-center gap-1.5 shadow-xs disabled:opacity-60"
                >
                  {joining ? <Loader2 className="w-3.5 h-3.5 animate-spin" /> : <ArrowRight className="w-3.5 h-3.5" />}
                  {inviteCourse.enrollmentMode === 'OPEN_CATALOG'
                    ? tx({ vi: 'Ghi danh miễn phí & Vào học', en: 'Enroll Free & Open', zh: '免费报名并进入' })
                    : tx({ vi: 'Tham gia khóa học ngay', en: 'Join Course Now', zh: '立即加入课程' })}
                </button>
                <button
                  type="button"
                  onClick={() => {
                    setInviteCourse(null);
                    navigate('/lms', { replace: true });
                  }}
                  className="p-2 rounded-xl border border-indigo-200 bg-white text-ink-500 hover:bg-slate-50"
                  title={tx({ vi: 'Đóng', en: 'Dismiss', zh: '关闭' })}
                >
                  <X className="w-4 h-4" />
                </button>
              </div>
            </div>
          )}
          {!student.studentCode && (
            <div className="p-4 rounded-2xl bg-amber-50 border border-amber-300 flex flex-wrap items-center justify-between gap-3">
              <div className="text-xs text-amber-900">
                <strong>
                  {tx({
                    vi: 'Hoàn tất hồ sơ sinh viên:',
                    en: 'Complete your student profile:',
                    zh: '完善学生资料：',
                  })}
                </strong>{' '}
                {tx({
                  vi: 'Bạn đã đăng nhập bằng Gmail/Google nhưng chưa nhập MSSV. Hãy bổ sung MSSV & Lớp để giảng viên nhận diện trên bảng điểm.',
                  en: 'You signed in with Gmail/Google without a Student ID yet. Add your Student ID & Class so instructors can recognize you on the gradebook.',
                  zh: '您已通过 Gmail/Google 登录，但尚未填写学号。请补充学号和班级以便教师在成绩册中识别。',
                })}
              </div>
              <button
                type="button"
                onClick={() => {
                  setProfName(student.fullName);
                  setProfCode(student.studentCode);
                  setProfClass(student.className);
                  setProfileOpen(true);
                }}
                className="px-3.5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-extrabold shrink-0"
              >
                {tx({ vi: 'Cập nhật MSSV ngay', en: 'Add Student ID', zh: '立即补充学号' })}
              </button>
            </div>
          )}
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
            <div className="lg:col-span-7 rounded-3xl bg-gradient-to-r from-blue-900 via-blue-800 to-indigo-800 border-b-4 border-orange-500 text-white p-6 shadow-md flex flex-col justify-between gap-4">
              <div className="flex flex-wrap items-start justify-between gap-3">
                <div>
                  <div className="text-[10px] font-extrabold uppercase tracking-widest text-orange-300">
                    {tx({ vi: 'KHÔNG GIAN HỌC TẬP CÁ NHÂN • VNECONOMICS LMS', en: 'PERSONAL LEARNING SPACE • VNECONOMICS LMS', zh: '个人学习空间 • VNECONOMICS LMS' })}
                  </div>
                  <h1 className="text-2xl font-extrabold mt-1">{student.fullName}</h1>
                  <div className="text-xs text-white/85 mt-0.5">
                    {student.studentCode ? `MSSV: ${student.studentCode}` : student.email}
                    {student.className ? ` • ${student.className}` : ''}
                  </div>
                </div>
                <Link
                  to={buildStudentProfilePath(student.email)}
                  className="px-3.5 py-2 rounded-xl bg-white text-blue-900 hover:bg-orange-50 text-xs font-extrabold inline-flex items-center gap-1.5 shadow-sm transition shrink-0"
                >
                  <User className="w-3.5 h-3.5 text-orange-600" />
                  <span>
                    {tx({
                      vi: `Khóa học của tôi (${classes.length})`,
                      en: `My Courses (${classes.length})`,
                      zh: `我的课程 (${classes.length})`,
                    })}
                  </span>
                  <ArrowRight className="w-3.5 h-3.5" />
                </Link>
              </div>
              {/* Điện thoại: menu trên cùng nhường chỗ cho điểm và ví nên Tour, Đăng xuất nằm ở đây */}
              <div className="flex sm:hidden gap-2 text-xs font-bold">
                <button type="button" onClick={startLmsTour} className="px-3 py-2 rounded-xl bg-white/15 flex items-center gap-1.5">
                  <Compass className="w-3.5 h-3.5" /> Tour
                </button>
                <button type="button" onClick={handleLogout} className="px-3 py-2 rounded-xl bg-white/15 flex items-center gap-1.5">
                  <LogOut className="w-3.5 h-3.5" /> {tx({ vi: 'Đăng xuất', en: 'Sign out', zh: '退出登录' })}
                </button>
              </div>
              {/* ACCEES-LMS 4-KPI Strip */}
              <div className="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <div className="p-3 rounded-2xl bg-white/10 border border-white/15">
                  <div className="text-xl font-extrabold text-orange-300">{dashboardCounts.inProgress}</div>
                  <div className="text-[10px] font-bold uppercase tracking-wider text-white/80">{tx({ vi: 'Đang học', en: 'In Progress', zh: '学习中' })}</div>
                </div>
                <div className="p-3 rounded-2xl bg-white/10 border border-white/15">
                  <div className="text-xl font-extrabold text-emerald-300">{dashboardCounts.completed}</div>
                  <div className="text-[10px] font-bold uppercase tracking-wider text-white/80">{tx({ vi: 'Hoàn thành', en: 'Completed', zh: '已完成' })}</div>
                </div>
                <div className="p-3 rounded-2xl bg-white/10 border border-white/15">
                  <div className="text-xl font-extrabold text-sky-200">{dashboardCounts.notStarted}</div>
                  <div className="text-[10px] font-bold uppercase tracking-wider text-white/80">{tx({ vi: 'Chưa bắt đầu', en: 'Not Started', zh: '未开始' })}</div>
                </div>
                <div className="p-3 rounded-2xl bg-white/10 border border-white/15">
                  <div className="text-xl font-extrabold text-white">{stats.overallPercent}%</div>
                  <div className="text-[10px] font-bold uppercase tracking-wider text-white/80">{tx({ vi: 'Tổng tiến độ', en: 'Overall', zh: '总进度' })}</div>
                </div>
              </div>
            </div>

            <form
              data-tour="lms-join-box"
              onSubmit={handleJoinClass}
              className="lg:col-span-5 rounded-3xl bg-white border border-slate-200 border-t-4 border-t-orange-500 p-6 shadow-xs flex flex-col justify-center space-y-3"
            >
              <div className="text-[10px] font-extrabold uppercase tracking-widest text-orange-600">
                {tx({ vi: 'GHI DANH NHANH BẰNG MÃ LỚP', en: 'QUICK ENROLLMENT', zh: '快速加入课程' })}
              </div>
              <div className="text-base font-extrabold text-ink-900">
                {tx({ vi: 'Tham gia khóa học / lớp ôn tập mới', en: 'Enroll in a Review Course', zh: '加入新的复习课程' })}
              </div>
              <p className="text-xs text-ink-500">
                {tx({
                  vi: 'Nhập Mã lớp 6 ký tự do giảng viên cung cấp (vd: VNE101).',
                  en: 'Enter the 6-character code from your instructor (e.g., VNE101).',
                  zh: '输入教师提供的 6 位班级加入码（例如：VNE101）。',
                })}
              </p>
              <div className="flex gap-2">
                <input
                  type="text"
                  maxLength={10}
                  value={joinInput}
                  onChange={(e) => setJoinInput(e.target.value.toUpperCase())}
                  placeholder="VNE101"
                  className="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 font-mono text-sm font-bold tracking-widest uppercase focus:outline-none focus:ring-2 focus:ring-blue-600"
                />
                <button
                  type="submit"
                  disabled={joining || !joinInput.trim()}
                  className="px-5 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-extrabold flex items-center gap-1.5 disabled:opacity-50 shadow-xs"
                >
                  {joining ? <Loader2 className="w-4 h-4 animate-spin" /> : <Plus className="w-4 h-4" />}
                  {tx({ vi: 'Tham gia', en: 'Join', zh: '加入' })}
                </button>
              </div>
            </form>
          </div>

          <LmsRewardsCard {...rewardsProps} />

          {/* Open Free Courses Catalog (ACCEES-LMS Style + Left Filter Sidebar + max 9/page) */}
          {publicCatalog.length > 0 && (
            <section ref={catalogSectionRef} className="space-y-4" data-tour="lms-open-catalog">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <div className="flex items-center gap-2">
                  <span className="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow-xs">
                    <Sparkles className="w-4 h-4" />
                  </span>
                  <div>
                    <h2 className="text-base font-extrabold text-ink-900">
                      {tx({
                        vi: 'Khóa học Mở Miễn phí (Open Free Courses)',
                        en: 'Open Free Courses',
                        zh: '公开免费课程',
                      })}
                    </h2>
                    <p className="text-[11px] text-ink-500">
                      {tx({
                        vi: 'Ghi danh 1 chạm không cần mã lớp — học trọn bộ bài giảng, Flashcards, Quiz & nhận chứng nhận.',
                        en: '1-click enrollment with no join code required — full lessons, Flashcards, Quizzes & certificate.',
                        zh: '无需加入码一键免费报名，畅学完整讲义、闪卡、测验并获结业证书。',
                      })}
                    </p>
                  </div>
                </div>
                <span className="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase tracking-wider">
                  {publicCatalog.length} {tx({ vi: 'khóa mở', en: 'open', zh: '门公开课' })}
                </span>
              </div>

              {/* Smart accent-insensitive Search: full width, above the filters and the course grid */}
              <div
                role="search"
                data-tour="lms-catalog-search"
                className="rounded-2xl bg-white border-2 border-emerald-500 shadow-sm p-4 sm:p-5 space-y-2"
              >
                <label htmlFor="lms-catalog-search" className="text-sm sm:text-base font-extrabold text-ink-900 block">
                  {tx({ vi: 'Tìm khóa học', en: 'Find a course', zh: '查找课程' })}
                </label>
                <div className="relative">
                  <Search className="w-5 h-5 text-emerald-700 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" />
                  <input
                    id="lms-catalog-search"
                    type="text"
                    enterKeyHint="search"
                    autoComplete="off"
                    value={catalogSearch}
                    onChange={(e) => setCatalogSearch(e.target.value)}
                    placeholder={tx({
                      vi: 'Tên môn hoặc mã học phần',
                      en: 'Course title or course ID',
                      zh: '输入课程名称或课程编号',
                    })}
                    className={`w-full h-12 sm:h-14 pl-12 ${catalogSearch ? 'pr-12' : 'pr-3'} rounded-xl border border-slate-300 bg-white text-base font-semibold text-ink-900 placeholder:font-normal placeholder:text-ink-500 outline-none focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-600 transition`}
                  />
                  {catalogSearch && (
                    <button
                      type="button"
                      onClick={() => setCatalogSearch('')}
                      aria-label={tx({ vi: 'Xóa từ khóa', en: 'Clear search', zh: '清除关键词' })}
                      className="w-10 h-10 flex items-center justify-center rounded-lg text-ink-500 hover:text-ink-900 hover:bg-slate-100 absolute right-1.5 top-1/2 -translate-y-1/2"
                    >
                      <X className="w-5 h-5" />
                    </button>
                  )}
                </div>
                <p className="text-xs text-ink-500" aria-live="polite">
                  {catalogSearch.trim() !== ''
                    ? tx({
                        vi: `Tìm thấy ${filteredCatalog.length} khóa học phù hợp.`,
                        en: `Matching courses: ${filteredCatalog.length}`,
                        zh: `找到 ${filteredCatalog.length} 门相关课程。`,
                      })
                    : tx({
                        vi: 'Gõ có dấu hay không dấu đều được, ví dụ: "luat kinh doanh" hoặc "077872".',
                        en: 'For example: "marketing" or "077872". You can also type a class code.',
                        zh: '例如：“marketing”或“077872”，也可输入班级代码。',
                      })}
                </p>
              </div>

              <div className="flex flex-col lg:flex-row gap-5 items-start">
                {/* MOBILE COLLAPSIBLE FILTER TOGGLE */}
                <button
                  type="button"
                  onClick={() => setMobileCatalogFilterOpen((v) => !v)}
                  aria-expanded={mobileCatalogFilterOpen}
                  aria-controls="lms-catalog-filter-panel"
                  className="w-full lg:hidden flex items-center justify-between gap-2 px-4 py-3 rounded-2xl bg-white border border-emerald-200 shadow-xs text-xs font-extrabold text-ink-900"
                >
                  <span className="flex items-center gap-2">
                    <span className="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                      <SlidersHorizontal className="w-3.5 h-3.5" />
                    </span>
                    <span>{tx({ vi: 'Bộ lọc khóa mở', en: 'Open Course Filters', zh: '公开课筛选' })}</span>
                    {catalogPanelFilterCount > 0 && (
                      <span className="px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-extrabold">
                        {catalogPanelFilterCount}
                      </span>
                    )}
                  </span>
                  <span className="text-[11px] font-bold text-emerald-700">
                    {mobileCatalogFilterOpen
                      ? tx({ vi: 'Thu gọn', en: 'Hide', zh: '收起' })
                      : tx({ vi: 'Mở bộ lọc', en: 'Show filters', zh: '展开筛选' })}
                  </span>
                </button>

                {/* LEFT FILTER SIDEBAR FOR OPEN FREE COURSES */}
                <aside
                  id="lms-catalog-filter-panel"
                  data-tour="lms-open-catalog-filter"
                  className={`${
                    mobileCatalogFilterOpen ? 'block' : 'hidden'
                  } lg:block w-full lg:w-[278px] xl:w-[296px] shrink-0 lg:sticky lg:top-[72px] lg:max-h-[calc(100dvh-88px)] lg:overflow-y-auto rounded-2xl bg-white border border-emerald-200 shadow-xs p-4 space-y-4`}
                >
                  <div className="flex items-center justify-between gap-2 pb-3 border-b border-emerald-100">
                    <div className="flex items-center gap-2 min-w-0">
                      <span className="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                        <SlidersHorizontal className="w-3.5 h-3.5" />
                      </span>
                      <h3 className="text-sm font-extrabold text-ink-900 truncate">
                        {tx({ vi: 'Bộ lọc khóa mở', en: 'Open Course Filters', zh: '公开课筛选' })}
                      </h3>
                      {catalogPanelFilterCount > 0 && (
                        <span className="px-1.5 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-extrabold shrink-0">
                          {catalogPanelFilterCount}
                        </span>
                      )}
                    </div>
                    {hasActiveCatalogFilters && (
                      <button
                        type="button"
                        onClick={resetCatalogFilters}
                        className="inline-flex items-center gap-1 text-[11px] font-bold text-orange-600 hover:text-orange-700 shrink-0"
                      >
                        <RotateCcw className="w-3 h-3" />
                        <span>{tx({ vi: 'Đặt lại', en: 'Reset', zh: '重置' })}</span>
                      </button>
                    )}
                  </div>

                  {/* Subject / Domain multi-select */}
                  <div role="group" aria-labelledby="lms-filter-subject" className="space-y-1.5">
                    <div className="flex items-baseline justify-between gap-2">
                      <span id="lms-filter-subject" className="text-xs font-bold text-ink-700">
                        {tx({ vi: 'Lĩnh vực', en: 'Subject area', zh: '学科领域' })}
                      </span>
                      <span className="text-[11px] text-ink-500">
                        {tx({ vi: 'Chọn được nhiều', en: 'Pick one or more', zh: '可多选' })}
                      </span>
                    </div>
                    <div className="space-y-1">
                      {LMS_CATALOG_CATEGORIES.map((cat) => {
                        const active = catalogCategories.includes(cat.id);
                        const cnt = catalogFacets.categories[cat.id];
                        return (
                          <button
                            key={cat.id}
                            type="button"
                            onClick={() => toggleCatalogCategory(cat.id)}
                            aria-pressed={active}
                            disabled={cnt === 0 && !active}
                            className={`w-full px-3 py-2.5 lg:py-2 rounded-xl text-xs font-bold flex items-center justify-between gap-2 transition border disabled:opacity-50 disabled:cursor-not-allowed ${
                              active
                                ? 'bg-emerald-50 border-emerald-500 text-emerald-800 shadow-xs'
                                : 'bg-slate-50/80 border-transparent text-ink-700 enabled:hover:bg-slate-100'
                            }`}
                          >
                            <span className="flex items-center gap-2 min-w-0">
                              <span className={`w-2 h-2 rounded-full shrink-0 ${cat.dotClass}`} />
                              <span className="text-left">{tx(cat.label)}</span>
                            </span>
                            {active ? (
                              <span className="inline-flex items-center gap-1 text-[11px] font-extrabold shrink-0">
                                {cnt}
                                <Check className="w-3.5 h-3.5" />
                              </span>
                            ) : (
                              <span className="text-[11px] font-bold text-ink-500 shrink-0">{cnt}</span>
                            )}
                          </button>
                        );
                      })}
                    </div>
                  </div>

                  {/* Single-choice groups: the count is what the student gets by picking that option */}
                  {[
                    {
                      key: 'enroll',
                      label: tx({ vi: 'Ghi danh', en: 'Enrollment', zh: '报名状态' }),
                      options: (
                        [
                          ['ALL', tx({ vi: 'Tất cả', en: 'All', zh: '全部' })],
                          ['ENROLLED', tx({ vi: 'Đã ghi danh', en: 'Enrolled', zh: '已报名' })],
                          ['NOT_ENROLLED', tx({ vi: 'Chưa ghi danh', en: 'Not enrolled', zh: '未报名' })],
                        ] as const
                      ).map(([val, label]) => ({
                        key: val as string,
                        label,
                        count: val === 'ALL' ? null : catalogFacets.enroll[val],
                        active: catalogEnrollFilter === val,
                        pick: () => setCatalogEnrollFilter(val),
                      })),
                    },
                    {
                      key: 'credits',
                      label: tx({ vi: 'Số tín chỉ', en: 'Credits', zh: '学分' }),
                      options: [
                        {
                          key: 'all',
                          label: tx({ vi: 'Tất cả', en: 'All', zh: '全部' }),
                          count: null,
                          active: catalogCreditFilter === null,
                          pick: () => setCatalogCreditFilter(null),
                        },
                        ...catalogFacets.credits.map(({ credits, count }) => ({
                          key: String(credits),
                          label: tx({ vi: `${credits} tín chỉ`, en: `${credits} credits`, zh: `${credits} 学分` }),
                          count,
                          active: catalogCreditFilter === credits,
                          pick: () => setCatalogCreditFilter(credits),
                        })),
                      ],
                    },
                    {
                      key: 'rating',
                      label: tx({ vi: 'Đánh giá', en: 'Rating', zh: '学员评分' }),
                      options: !catalogHasRatings
                        ? []
                        : [null, 4, 4.5].map((min) => ({
                            key: String(min),
                            label:
                              min === null
                                ? tx({ vi: 'Tất cả', en: 'All', zh: '全部' })
                                : tx({ vi: `Từ ${min} ★`, en: `${min} ★ and up`, zh: `${min} ★ 及以上` }),
                            count: min === null ? null : catalogFacets.minRating(min),
                            active: catalogMinRating === min,
                            pick: () => setCatalogMinRating(min),
                          })),
                    },
                  ]
                    .filter((group) => group.options.length > 1)
                    .map((group) => (
                      <div
                        key={group.key}
                        role="group"
                        aria-labelledby={`lms-filter-${group.key}`}
                        className="space-y-1.5 pt-3 border-t border-emerald-100"
                      >
                        <div id={`lms-filter-${group.key}`} className="text-xs font-bold text-ink-700">
                          {group.label}
                        </div>
                        <div className="flex flex-wrap gap-1.5">
                          {group.options.map((opt) => (
                            <button
                              key={opt.key}
                              type="button"
                              onClick={opt.pick}
                              aria-pressed={opt.active}
                              disabled={opt.count === 0 && !opt.active}
                              className={`px-2.5 py-2.5 lg:py-1.5 rounded-xl border text-xs font-bold transition inline-flex items-center gap-1.5 disabled:opacity-50 disabled:cursor-not-allowed ${
                                opt.active
                                  ? 'bg-emerald-50 border-emerald-500 text-emerald-800'
                                  : 'bg-slate-50/80 border-transparent text-ink-700 enabled:hover:bg-slate-100'
                              }`}
                            >
                              <span>{opt.label}</span>
                              {opt.count !== null && (
                                <span className={`text-[11px] ${opt.active ? '' : 'text-ink-500'}`}>{opt.count}</span>
                              )}
                            </button>
                          ))}
                        </div>
                      </div>
                    ))}

                  {/* Phones: the list sits below the panel, so give a way straight to it */}
                  <button
                    type="button"
                    onClick={() => {
                      setMobileCatalogFilterOpen(false);
                      catalogSectionRef.current?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }}
                    className="lg:hidden sticky bottom-3 w-full py-3 rounded-xl bg-emerald-600 text-white text-sm font-extrabold shadow-md"
                  >
                    {tx({
                      vi: `Xem ${filteredCatalog.length} khóa học`,
                      en: `Show courses (${filteredCatalog.length})`,
                      zh: `查看 ${filteredCatalog.length} 门课程`,
                    })}
                  </button>
                </aside>

                {/* RIGHT CATALOG GRID + ACTIVE FILTER CHIPS + PAGINATION */}
                <div className="w-full flex-1 min-w-0 space-y-4">
                  <div className="flex items-center justify-between gap-3">
                    <p className="text-sm font-bold text-ink-900" aria-live="polite">
                      {tx({
                        vi: `${filteredCatalog.length} khóa học`,
                        en: `Courses: ${filteredCatalog.length}`,
                        zh: `${filteredCatalog.length} 门课程`,
                      })}
                    </p>
                    <div className="flex items-center gap-2 min-w-0">
                      <label htmlFor="lms-catalog-sort" className="hidden sm:block text-xs font-bold text-ink-500 shrink-0">
                        {tx({ vi: 'Sắp xếp', en: 'Sort by', zh: '排序' })}
                      </label>
                      <select
                        id="lms-catalog-sort"
                        aria-label={tx({ vi: 'Sắp xếp', en: 'Sort by', zh: '排序' })}
                        value={catalogSort}
                        onChange={(e) => setCatalogSort(e.target.value as LmsCatalogSortOption)}
                        className="min-w-0 px-3 py-2.5 lg:py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold text-ink-700 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/20"
                      >
                        <option value="NEWEST">{tx({ vi: 'Mới nhất', en: 'Newest', zh: '最新上线' })}</option>
                        <option value="NAME">{tx({ vi: 'Tên khóa học (A–Z)', en: 'Course name (A–Z)', zh: '课程名称 (A–Z)' })}</option>
                        <option value="COURSE_CODE">{tx({ vi: 'Mã học phần (tăng dần)', en: 'Course ID (ascending)', zh: '课程编号 (升序)' })}</option>
                        <option value="ITEMS">{tx({ vi: 'Nhiều hoạt động nhất', en: 'Most activities', zh: '活动数量最多' })}</option>
                        {catalogHasRatings && (
                          <option value="RATING">{tx({ vi: 'Đánh giá cao nhất', en: 'Highest rated', zh: '评分最高' })}</option>
                        )}
                      </select>
                    </div>
                  </div>

                  {hasActiveCatalogFilters && (
                    <div className="flex flex-wrap items-center gap-2 px-3.5 py-2.5 rounded-2xl bg-emerald-50 border border-emerald-200/80">
                      <span className="text-[11px] font-extrabold text-emerald-800">
                        {tx({ vi: 'Đang lọc:', en: 'Active:', zh: '当前筛选：' })}
                      </span>
                      {catalogSearch.trim() !== '' && (
                        <button
                          type="button"
                          onClick={() => setCatalogSearch('')}
                          className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white border border-emerald-200 text-[11px] font-bold text-ink-700 hover:border-emerald-400"
                        >
                          <span>“{catalogSearch.trim()}”</span>
                          <X className="w-3 h-3 text-ink-400" />
                        </button>
                      )}
                      {catalogCategories.map((catId) => {
                        const meta = getCatalogCategoryMeta(catId);
                        return (
                          <button
                            key={catId}
                            type="button"
                            onClick={() => toggleCatalogCategory(catId)}
                            className={`inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[11px] font-bold ${meta.badgeClass}`}
                          >
                            <span className={`w-1.5 h-1.5 rounded-full ${meta.dotClass}`} />
                            <span>{tx(meta.shortLabel)}</span>
                            <X className="w-3 h-3 opacity-70" />
                          </button>
                        );
                      })}
                      {catalogEnrollFilter !== 'ALL' && (
                        <button
                          type="button"
                          onClick={() => setCatalogEnrollFilter('ALL')}
                          className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white border border-emerald-200 text-[11px] font-bold text-ink-700 hover:border-emerald-400"
                        >
                          <span>
                            {catalogEnrollFilter === 'ENROLLED'
                              ? tx({ vi: 'Đã ghi danh', en: 'Enrolled', zh: '已报名' })
                              : tx({ vi: 'Chưa ghi danh', en: 'Not enrolled', zh: '未报名' })}
                          </span>
                          <X className="w-3 h-3 text-ink-400" />
                        </button>
                      )}
                      {catalogCreditFilter !== null && (
                        <button
                          type="button"
                          onClick={() => setCatalogCreditFilter(null)}
                          className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white border border-emerald-200 text-[11px] font-bold text-ink-700 hover:border-emerald-400"
                        >
                          <span>
                            {catalogCreditFilter} {tx({ vi: 'Tín chỉ', en: 'Credits', zh: '学分' })}
                          </span>
                          <X className="w-3 h-3 text-ink-400" />
                        </button>
                      )}
                      {catalogMinRating !== null && (
                        <button
                          type="button"
                          onClick={() => setCatalogMinRating(null)}
                          className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-[11px] font-bold text-amber-800"
                        >
                          <span>≥ {catalogMinRating}★</span>
                          <X className="w-3 h-3 opacity-70" />
                        </button>
                      )}
                      <button
                        type="button"
                        onClick={resetCatalogFilters}
                        className="ml-auto inline-flex items-center gap-1 text-[11px] font-bold text-orange-600 hover:text-orange-700"
                      >
                        <RotateCcw className="w-3 h-3" />
                        <span>{tx({ vi: 'Xóa tất cả', en: 'Clear all', zh: '清除全部' })}</span>
                      </button>
                    </div>
                  )}

                  {filteredCatalog.length === 0 ? (
                    <div className="p-10 rounded-3xl bg-white border border-dashed border-emerald-200 text-center space-y-2">
                      <Sparkles className="w-9 h-9 text-emerald-300 mx-auto" />
                      <div className="text-sm font-bold text-ink-800">
                        {tx({
                          vi: 'Không tìm thấy khóa học mở phù hợp',
                          en: 'No matching open courses found',
                          zh: '未找到匹配的公开课程',
                        })}
                      </div>
                      {hasActiveCatalogFilters && (
                        <button
                          type="button"
                          onClick={resetCatalogFilters}
                          className="mt-1 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700"
                        >
                          <RotateCcw className="w-3.5 h-3.5" />
                          <span>{tx({ vi: 'Xóa bộ lọc', en: 'Clear filters', zh: '清除筛选' })}</span>
                        </button>
                      )}
                    </div>
                  ) : (
                    <>
                      <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        {paginatedCatalog.map((course) => {
                  const theme = LMS_COVER_THEMES[course.coverTheme] || LMS_COVER_THEMES['ocean-indigo'];
                  const alreadyEnrolled = classes.some((c) => c.id === course.id);
                  const isEnrolling = enrollingCode === course.joinCode;
                  const categoryMeta = getCatalogCategoryMeta(resolveCatalogCategory(course));
                  return (
                    <div
                      key={course.id}
                      className="rounded-2xl bg-white border border-emerald-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col"
                    >
                      <div className={`p-4 bg-gradient-to-r ${theme.gradient} text-white space-y-2`}>
                        <div className="flex flex-wrap items-center justify-between gap-2 text-[10px]">
                          <div className="flex items-center gap-1.5">
                            <span className="px-2 py-0.5 rounded-full bg-emerald-500 text-white font-extrabold tracking-wide shadow-xs">
                              {tx({ vi: 'MIỄN PHÍ', en: 'FREE', zh: '免费' })}
                            </span>
                            {course.semester && (
                              <span className="px-2 py-0.5 rounded bg-white/20 font-semibold">
                                {course.semester}
                              </span>
                            )}
                          </div>
                          <span className="font-mono font-bold bg-black/20 px-2 py-0.5 rounded">
                            #{course.joinCode}
                          </span>
                        </div>
                        <h3 className="text-base font-extrabold leading-snug line-clamp-2">
                          {course.title}
                        </h3>
                      </div>

                      <div className="p-4 flex-1 flex flex-col justify-between gap-3">
                        <div className="space-y-2">
                          <div className="flex flex-wrap items-center gap-1.5">
                            <span
                              className={`inline-flex items-center gap-1 px-2 py-0.5 rounded-full border text-[10px] font-bold ${categoryMeta.badgeClass}`}
                            >
                              <span className={`w-1.5 h-1.5 rounded-full ${categoryMeta.dotClass}`} />
                              <span>{tx(categoryMeta.shortLabel)}</span>
                            </span>
                          </div>
                          <p className="text-xs text-ink-600 line-clamp-3 leading-relaxed">
                            {course.description}
                          </p>
                          {course.syllabus?.instructorName && (
                            <div className="text-[11px] font-bold text-ink-700 flex items-center gap-1.5">
                              <GraduationCap className="w-3.5 h-3.5 text-blue-700 shrink-0" />
                              <span className="truncate">{course.syllabus.instructorName}</span>
                            </div>
                          )}
                          <div className="flex flex-wrap items-center gap-2 text-[11px] font-bold text-ink-500">
                            <span>
                              {course.modulesCount} {tx({ vi: 'Chủ đề', en: 'Topics', zh: '主题' })}
                            </span>
                            <span>•</span>
                            <span>
                              {course.itemsCount} {tx({ vi: 'Hoạt động', en: 'Activities', zh: '活动' })}
                            </span>
                            {(course.reviewsCount ?? 0) > 0 && (
                              <>
                                <span>•</span>
                                <span className="inline-flex items-center gap-1 text-amber-600 font-extrabold">
                                  <Star className="w-3.5 h-3.5 fill-amber-400 text-amber-400" />
                                  <span>{(course.averageRating ?? 0).toFixed(1)}</span>
                                  <span className="text-ink-400 font-semibold">({course.reviewsCount})</span>
                                </span>
                              </>
                            )}
                          </div>
                        </div>

                        <div className="flex items-center gap-2">
                          <button
                            type="button"
                            disabled={isEnrolling}
                            onClick={() => handleEnrollCatalogCourse(course)}
                            className={`flex-1 py-2.5 rounded-xl text-white text-xs font-extrabold flex items-center justify-center gap-1.5 transition shadow-xs disabled:opacity-60 ${
                              alreadyEnrolled
                                ? 'bg-emerald-600 hover:bg-emerald-700'
                                : 'bg-orange-600 hover:bg-orange-700'
                            }`}
                          >
                            {isEnrolling ? (
                              <Loader2 className="w-3.5 h-3.5 animate-spin" />
                            ) : alreadyEnrolled ? (
                              <>
                                <CheckCircle2 className="w-3.5 h-3.5" />
                                {tx({
                                  vi: 'Đã ghi danh • Vào học →',
                                  en: 'Enrolled • Enter Course →',
                                  zh: '已报名 • 进入学习 →',
                                })}
                              </>
                            ) : (
                              <>
                                {tx({
                                  vi: 'Ghi danh miễn phí →',
                                  en: 'Enroll for Free →',
                                  zh: '免费报名学习 →',
                                })}
                              </>
                            )}
                          </button>
                          <button
                            type="button"
                            onClick={() => handleCopyCourseUrl(course.joinCode)}
                            className="p-2.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-ink-700 shrink-0"
                            title={tx({
                              vi: `Chép link /lms/${course.joinCode}`,
                              en: `Copy link /lms/${course.joinCode}`,
                              zh: `复制链接 /lms/${course.joinCode}`,
                            })}
                          >
                            <Copy className="w-4 h-4" />
                          </button>
                        </div>
                      </div>
                    </div>
                  );
                })}
              </div>

              {totalCatalogPages > 1 && (
                <div className="flex flex-wrap items-center justify-between gap-3 pt-1">
                  <div className="text-xs text-ink-500 font-medium">
                    {tx({
                      vi: `Hiển thị ${(safeCatalogPage - 1) * LMS_COURSES_PER_PAGE + 1}–${Math.min(safeCatalogPage * LMS_COURSES_PER_PAGE, filteredCatalog.length)} / ${filteredCatalog.length} khóa mở`,
                      en: `Showing ${(safeCatalogPage - 1) * LMS_COURSES_PER_PAGE + 1}–${Math.min(safeCatalogPage * LMS_COURSES_PER_PAGE, filteredCatalog.length)} of ${filteredCatalog.length} open courses`,
                      zh: `显示第 ${(safeCatalogPage - 1) * LMS_COURSES_PER_PAGE + 1}–${Math.min(safeCatalogPage * LMS_COURSES_PER_PAGE, filteredCatalog.length)} / 共 ${filteredCatalog.length} 门公开课`,
                    })}
                  </div>
                  <div className="flex items-center gap-1.5">
                    <button
                      type="button"
                      disabled={safeCatalogPage <= 1}
                      onClick={() => {
                        setCatalogPage((p) => Math.max(1, p - 1));
                        catalogSectionRef.current?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                      }}
                      className="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-ink-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed"
                    >
                      <ChevronLeft className="w-3.5 h-3.5" />
                      <span>{tx({ vi: 'Trước', en: 'Prev', zh: '上一页' })}</span>
                    </button>
                    {getPageNumbers(safeCatalogPage, totalCatalogPages).map((pg, idx) =>
                      pg === '...' ? (
                        <span key={`cat-dots-${idx}`} className="px-1.5 text-xs text-ink-400">
                          …
                        </span>
                      ) : (
                        <button
                          key={`cat-pg-${pg}`}
                          type="button"
                          onClick={() => {
                            setCatalogPage(pg);
                            catalogSectionRef.current?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                          }}
                          className={`min-w-[32px] h-8 px-2 rounded-xl text-xs font-extrabold transition ${
                            pg === safeCatalogPage
                              ? 'bg-emerald-600 text-white shadow-xs'
                              : 'bg-white border border-slate-200 text-ink-700 hover:bg-slate-50'
                          }`}
                        >
                          {pg}
                        </button>
                      ),
                    )}
                    <button
                      type="button"
                      disabled={safeCatalogPage >= totalCatalogPages}
                      onClick={() => {
                        setCatalogPage((p) => Math.min(totalCatalogPages, p + 1));
                        catalogSectionRef.current?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                      }}
                      className="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-ink-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed"
                    >
                      <span>{tx({ vi: 'Sau', en: 'Next', zh: '下一页' })}</span>
                      <ChevronRight className="w-3.5 h-3.5" />
                    </button>
                  </div>
                </div>
              )}
                    </>
                  )}
                </div>
              </div>
            </section>
          )}

          {/* Enrolled LMS courses now live inside the student personal profile (/sv/:username) */}
          <section
            data-tour="lms-classes-grid"
            className="rounded-2xl bg-white border border-brand-200/80 shadow-soft p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
          >
            <div className="space-y-1">
              <h2 className="text-sm sm:text-base font-extrabold text-ink-900">
                {tx({
                  vi: `Khóa học bạn đã đăng ký (${classes.length}) nằm tại Trang cá nhân`,
                  en: `Your enrolled courses (${classes.length}) live in your Personal Profile`,
                  zh: `您已报名的课程 (${classes.length}) 已移至个人主页`,
                })}
              </h2>
              <p className="text-xs text-ink-500">
                {tx({
                  vi: 'Quản lý toàn bộ khóa học đã ghi danh, theo dõi tiến độ và vào học tiếp ngay tại đường dẫn cá nhân riêng của bạn.',
                  en: 'Manage all enrolled courses, track your progress, and continue learning from your dedicated personal profile URL.',
                  zh: '在您的专属个人主页链接中管理全部已报名课程、追踪进度并继续学习。',
                })}
              </p>
            </div>
            <Link
              to={buildStudentProfilePath(student.email)}
              className="px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold inline-flex items-center justify-center gap-1.5 shadow-sm transition shrink-0 whitespace-nowrap"
            >
              <User className="w-4 h-4" />
              <span>
                {tx({
                  vi: 'Mở Trang cá nhân',
                  en: 'Open My Profile',
                  zh: '打开个人主页',
                })}{' '}({buildStudentProfilePath(student.email)})
              </span>
              <ArrowRight className="w-3.5 h-3.5" />
            </Link>
          </section>
        </main>
      )}

      {/* Certificate Modal */}
      {certModalOpen && activeClassView && weightedGrade && (
        <LmsCertificateModal
          lmsClass={activeClassView.lmsClass}
          student={student}
          grade={weightedGrade}
          onClose={() => setCertModalOpen(false)}
        />
      )}

      {/* Student Profile Modal */}
      {profileOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <form
            onSubmit={handleSaveProfile}
            className="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden"
          >
            <div className="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
              <h3 className="text-sm font-extrabold text-ink-900">
                {tx({ vi: 'Hồ sơ Sinh viên', en: 'Student Profile', zh: '学生资料' })}
              </h3>
              <button type="button" onClick={() => setProfileOpen(false)}>
                <X className="w-4 h-4" />
              </button>
            </div>
            <div className="p-5 space-y-3">
              <div className="space-y-1">
                <label className="text-xs font-bold text-ink-700">{tx({ vi: 'Họ và tên', en: 'Full Name', zh: '姓名' })}</label>
                <input
                  type="text"
                  required
                  value={profName}
                  onChange={(e) => setProfName(e.target.value)}
                  className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"
                />
              </div>
              <div className="space-y-1">
                <label className="text-xs font-bold text-ink-700">MSSV</label>
                <input
                  type="text"
                  value={profCode}
                  onChange={(e) => setProfCode(e.target.value)}
                  className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-mono"
                />
              </div>
              <div className="space-y-1">
                <label className="text-xs font-bold text-ink-700">{tx({ vi: 'Lớp hành chính', en: 'Class', zh: '班级' })}</label>
                <input
                  type="text"
                  value={profClass}
                  onChange={(e) => setProfClass(e.target.value)}
                  className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"
                />
              </div>
            </div>
            <div className="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
              <button type="button" onClick={() => setProfileOpen(false)} className="px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold">
                {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
              </button>
              <button type="submit" className="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-bold">
                {tx({ vi: 'Lưu thay đổi', en: 'Save', zh: '保存' })}
              </button>
            </div>
          </form>
        </div>
      )}
      {/* Layer 2 Balanced Course Recommendations & Cross-Silo Bridges */}
      <div className="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6">
        <RelatedInternalLinks
          currentPath={
            activeClassView?.lmsClass.joinCode
              ? `/lms/${activeClassView.lmsClass.joinCode}`
              : routeJoinCode
                ? `/lms/${routeJoinCode.toUpperCase()}`
                : '/lms'
          }
          dynamicCourses={rawCatalog}
        />
      </div>
      <ContentLicenseFooter />
    </div>
  );
};

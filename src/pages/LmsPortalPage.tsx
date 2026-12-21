import React, { useEffect, useMemo, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  ArrowLeft,
  ArrowRight,
  BookOpen,
  CheckCircle2,
  Circle,
  Compass,
  Download,
  ExternalLink,
  FileText,
  GraduationCap,
  Layers,
  Link2,
  ListChecks,
  Loader2,
  LogOut,
  Megaphone,
  MessageSquare,
  Pin,
  Plus,
  Send,
  Sparkles,
  User,
  Video,
  X,
} from 'lucide-react';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { MathText } from '../components/common/MathText';
import { LmsFlashcardDeck } from '../components/lms/LmsFlashcardDeck';
import { LmsPracticeQuizPlayer } from '../components/lms/LmsPracticeQuizPlayer';
import { LmsStudentAuthGate } from '../components/lms/LmsStudentAuthGate';
import { useTranslation } from '../i18n';
import {
  clearStoredStudentSession,
  fetchStudentClassView,
  fetchStudentDashboard,
  fetchStudentMe,
  getStoredStudentProfile,
  isDemoStudentSession,
  saveStudentProgress,
  studentJoinClass,
  studentLeaveClass,
  studentPostQa,
  studentUpdateProfile,
} from '../services/lmsApi';
import {
  LMS_COVER_THEMES,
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
  formatFileSize,
  parseDocumentPreviewUrl,
  parseVideoEmbedUrl,
} from '../utils/lmsHelpers';
import { runGuidedTour } from '../utils/guidedTour';

type ClassSubTab = 'LEARN' | 'ANNOUNCEMENTS' | 'WRONG_BOOK' | 'QA';

const ITEM_ICON: Record<LmsItemType, typeof FileText> = {
  DOCUMENT: FileText,
  VIDEO: Video,
  ARTICLE: BookOpen,
  PRACTICE_QUIZ: ListChecks,
  FLASHCARDS: Layers,
  EXAM_LINK: Link2,
};

export const LmsPortalPage: React.FC = () => {
  const { joinCode: routeJoinCode } = useParams<{ joinCode?: string }>();
  const navigate = useNavigate();
  const { tx } = useTranslation();

  const [booting, setBooting] = useState(true);
  const [student, setStudent] = useState<LmsStudentUser | null>(null);
  const [toast, setToast] = useState('');

  // Dashboard state
  const [classes, setClasses] = useState<LmsStudentDashboardClass[]>([]);
  const [stats, setStats] = useState<LmsStudentDashboardStats>({
    enrolledCount: 0,
    pendingCount: 0,
    completedItems: 0,
    totalItems: 0,
    overallPercent: 0,
  });
  const [loadingDashboard, setLoadingDashboard] = useState(false);
  const [joinInput, setJoinInput] = useState((routeJoinCode || '').toUpperCase());
  const [joining, setJoining] = useState(false);

  // Active class state
  const [activeClassView, setActiveClassView] = useState<LmsStudentClassView | null>(null);
  const [loadingClass, setLoadingClass] = useState(false);
  const [classSubTab, setClassSubTab] = useState<ClassSubTab>('LEARN');
  const [selectedItemId, setSelectedItemId] = useState<string>('');
  const [qaInput, setQaInput] = useState('');
  const [lessonQaInput, setLessonQaInput] = useState('');

  // Profile modal
  const [profileOpen, setProfileOpen] = useState(false);
  const [profName, setProfName] = useState('');
  const [profCode, setProfCode] = useState('');
  const [profClass, setProfClass] = useState('');

  const showToast = (msg: string) => {
    setToast(msg);
    window.setTimeout(() => setToast((cur) => (cur === msg ? '' : cur)), 3000);
  };

  useEffect(() => {
    const cached = getStoredStudentProfile();
    if (cached) setStudent(cached);
    void fetchStudentMe()
      .then((me) => setStudent(me))
      .finally(() => setBooting(false));
  }, []);

  const loadDashboard = async () => {
    setLoadingDashboard(true);
    const res = await fetchStudentDashboard();
    setClasses(res.classes);
    setStats(res.stats);
    setLoadingDashboard(false);
    return res.classes;
  };

  useEffect(() => {
    if (!student) return;
    void loadDashboard().then(async (list) => {
      if (routeJoinCode) {
        const clean = routeJoinCode.trim().toUpperCase();
        setJoinInput(clean);
        const already = list.find((c) => c.joinCode.toUpperCase() === clean && c.enrollmentStatus === 'ACTIVE');
        if (already) {
          await openClass(already.id);
        }
      }
    });
  }, [student?.id, routeJoinCode]);

  const openClass = async (classId: string) => {
    setLoadingClass(true);
    setClassSubTab('LEARN');
    const res = await fetchStudentClassView(classId);
    setLoadingClass(false);
    if (res.ok) {
      setActiveClassView(res.data);
      const firstUncompleted = res.data.items.find(
        (it) => res.data.progress.find((p) => p.itemId === it.id)?.status !== 'COMPLETED',
      );
      setSelectedItemId(firstUncompleted?.id || res.data.items[0]?.id || '');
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
            vi: `Đã tham gia lớp "${res.lmsClass.title}"!`,
            en: `Joined "${res.lmsClass.title}"!`,
            zh: `已加入班级“${res.lmsClass.title}”！`,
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
          vi: 'Nhập mã lớp do giảng viên chiếu trên bảng (ví dụ: <b>VNE101</b>) rồi bấm <b>Tham gia lớp</b> để mở toàn bộ tài liệu và Quiz ôn tập.',
          en: 'Enter the 6-character code shared by your instructor (e.g., <b>VNE101</b>) and click <b>Join Class</b> to unlock materials and quizzes.',
          zh: '输入教师投影的 6 位加入码（例如：<b>VNE101</b>），点击<b>加入班级</b>即可解锁全部资料与练习测验。',
        }),
        side: 'bottom',
      },
      {
        selector: '[data-tour="lms-classes-grid"]',
        title: tx({ vi: 'Các lớp ôn tập của bạn', en: 'Your Enrolled Classes', zh: '我的复习班级' }),
        description: tx({
          vi: 'Mỗi thẻ hiển thị thanh tiến độ hoàn thành và bài học tiếp theo. Bấm <b>Vào học</b> để mở không gian học tập theo từng chương.',
          en: 'Each card tracks your completion bar and next lesson. Click <b>Continue</b> to enter the modular classroom.',
          zh: '每张卡片均显示完成进度与下一节课程，点击<b>进入学习</b>即可开启分章节学习空间。',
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

  const wrongNotebookEntries = useMemo(() => {
    if (!activeClassView) return [];
    const entries: { itemTitle: string; itemId: string; questionContent: string; explanation: string; answerHint: string }[] = [];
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
          answerHint = q.options.filter((o) => cs.has(o.id)).map((o) => o.text).join('; ');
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
        onAuthenticated={(stu) => {
          setStudent(stu);
        }}
      />
    );
  }

  return (
    <div className="min-h-screen bg-slate-50 flex flex-col">
      {toast && (
        <div className="fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold shadow-xl">
          {toast}
        </div>
      )}

      {/* Top Navigation Bar */}
      <header className="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200 px-3 sm:px-6 py-2.5 flex flex-wrap items-center justify-between gap-2 shadow-xs">
        <div className="flex items-center gap-2.5 min-w-0">
          <button
            type="button"
            onClick={() => {
              setActiveClassView(null);
              void loadDashboard();
              if (routeJoinCode) navigate('/lms', { replace: true });
            }}
            className="flex items-center gap-2 text-left"
          >
            <div className="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-blue-600 text-white flex items-center justify-center shadow-sm shrink-0">
              <GraduationCap className="w-5 h-5" />
            </div>
            <div className="hidden sm:block">
              <div className="text-sm font-extrabold text-ink-900 leading-none">
                VNEconomics LMS
              </div>
              <div className="text-[10px] font-semibold text-indigo-600 mt-0.5">
                {tx({ vi: 'Cổng Ôn tập Sinh viên', en: 'Student Study Portal', zh: '学生复习门户' })}
              </div>
            </div>
          </button>
          {isDemoStudentSession() && (
            <span className="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">
              DEMO
            </span>
          )}
        </div>

        <div className="flex items-center gap-1.5 sm:gap-2">
          <LanguageSwitcher />
          <button
            type="button"
            onClick={startLmsTour}
            className="px-2.5 py-1.5 rounded-xl border border-indigo-200 bg-indigo-50 text-indigo-700 text-xs font-bold flex items-center gap-1"
          >
            <Compass className="w-3.5 h-3.5" />
            <span className="hidden md:inline">Tour</span>
          </button>
          <button
            type="button"
            onClick={() => {
              setProfName(student.fullName);
              setProfCode(student.studentCode);
              setProfClass(student.className);
              setProfileOpen(true);
            }}
            className="px-2.5 py-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-bold text-ink-800 flex items-center gap-1.5 max-w-[180px]"
          >
            <User className="w-3.5 h-3.5 text-indigo-600 shrink-0" />
            <span className="truncate">{student.fullName}</span>
          </button>
          <button
            type="button"
            onClick={handleLogout}
            className="p-2 rounded-xl border border-slate-200 text-rose-600 hover:bg-rose-50"
            title={tx({ vi: 'Đăng xuất', en: 'Sign out', zh: '退出登录' })}
          >
            <LogOut className="w-4 h-4" />
          </button>
          <Link
            to="/"
            className="hidden sm:inline-flex items-center px-2.5 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-ink-600 hover:bg-slate-50"
          >
            {tx({ vi: 'Trang chủ', en: 'Home', zh: '首页' })}
          </Link>
        </div>
      </header>

      {/* ================================================================= */}
      {/* ACTIVE CLASS WORKSPACE (Canvas-style 2-column)                     */}
      {/* ================================================================= */}
      {loadingClass ? (
        <div className="flex-1 flex items-center justify-center p-10 text-sm text-ink-500 gap-2">
          <Loader2 className="w-5 h-5 animate-spin text-indigo-600" />
          {tx({ vi: 'Đang mở lớp học...', en: 'Opening class workspace...', zh: '正在打开课程空间...' })}
        </div>
      ) : activeClassView ? (
        <div className="flex-1 flex flex-col">
          {/* Class banner */}
          <div
            className={`bg-gradient-to-r ${
              (LMS_COVER_THEMES[activeClassView.lmsClass.coverTheme] || LMS_COVER_THEMES['ocean-indigo']).gradient
            } text-white px-4 sm:px-6 py-4`}
          >
            <div className="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
              <div className="space-y-1 min-w-0">
                <button
                  type="button"
                  onClick={() => {
                    setActiveClassView(null);
                    void loadDashboard();
                  }}
                  className="inline-flex items-center gap-1 text-[11px] font-bold bg-white/15 hover:bg-white/25 px-2.5 py-1 rounded-lg"
                >
                  <ArrowLeft className="w-3 h-3" />
                  {tx({ vi: 'Danh sách lớp của tôi', en: 'My Classes', zh: '我的班级' })}
                </button>
                <h1 className="text-lg sm:text-xl font-extrabold truncate">
                  {activeClassView.lmsClass.title}
                </h1>
              </div>

              {classStats && (
                <div className="flex items-center gap-4 bg-white/15 backdrop-blur-xs rounded-2xl px-4 py-2.5">
                  <div>
                    <div className="text-[10px] font-semibold text-white/80">
                      {tx({ vi: 'Tiến độ lớp', en: 'Progress', zh: '学习进度' })}
                    </div>
                    <div className="text-lg font-extrabold leading-none mt-0.5">
                      {classStats.completionPercent}%
                    </div>
                  </div>
                  <div className="w-24 sm:w-32 h-2 bg-white/25 rounded-full overflow-hidden">
                    <div
                      className="h-full bg-emerald-300 rounded-full transition-all"
                      style={{ width: `${classStats.completionPercent}%` }}
                    />
                  </div>
                  <div className="text-xs font-bold">
                    {classStats.completedCount}/{classStats.totalCount}
                  </div>
                </div>
              )}
            </div>

            {/* Sub-tabs */}
            <div className="max-w-7xl mx-auto flex flex-wrap gap-1.5 mt-3">
              {(
                [
                  { id: 'LEARN' as const, Icon: BookOpen, label: tx({ vi: 'Bài học & Tài liệu', en: 'Lessons', zh: '课程资料' }) },
                  { id: 'ANNOUNCEMENTS' as const, Icon: Megaphone, label: `${tx({ vi: 'Thông báo', en: 'Announcements', zh: '公告' })} (${activeClassView.announcements.length})` },
                  { id: 'WRONG_BOOK' as const, Icon: Sparkles, label: `${tx({ vi: 'Sổ câu làm sai', en: 'Wrong Notebook', zh: '错题本' })} (${wrongNotebookEntries.length})` },
                  { id: 'QA' as const, Icon: MessageSquare, label: `${tx({ vi: 'Hỏi đáp (Q&A)', en: 'Q&A', zh: '答疑' })} (${activeClassView.qaPosts.filter((q) => !q.parentId).length})` },
                ]
              ).map(({ id, Icon, label }) => (
                <button
                  key={id}
                  type="button"
                  onClick={() => setClassSubTab(id)}
                  className={`px-3 py-1.5 rounded-xl text-xs font-bold flex items-center gap-1.5 transition ${
                    classSubTab === id
                      ? 'bg-white text-indigo-800 shadow-xs'
                      : 'bg-white/10 hover:bg-white/20 text-white'
                  }`}
                >
                  <Icon className="w-3.5 h-3.5" />
                  <span>{label}</span>
                </button>
              ))}
            </div>
          </div>

          <div className="max-w-7xl w-full mx-auto px-3 sm:px-6 py-5 flex-1">
            {classSubTab === 'LEARN' && (
              <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                {/* Left sticky curriculum sidebar */}
                <aside className="lg:col-span-4 xl:col-span-3 space-y-3 lg:sticky lg:top-20">
                  {activeClassView.modules.map((mod) => {
                    const mItems = activeClassView.items.filter((i) => i.moduleId === mod.id);
                    return (
                      <div key={mod.id} className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                        <div className="px-3.5 py-2.5 bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-ink-900">
                          {mod.title}
                        </div>
                        <div className="divide-y divide-slate-100">
                          {mItems.map((it) => {
                            const Icon = ITEM_ICON[it.itemType] || FileText;
                            const done = progressMap[it.id]?.status === 'COMPLETED';
                            const active = selectedItemId === it.id;
                            return (
                              <button
                                key={it.id}
                                type="button"
                                onClick={() => setSelectedItemId(it.id)}
                                className={`w-full text-left px-3.5 py-2.5 flex items-start gap-2.5 transition text-xs ${
                                  active
                                    ? 'bg-indigo-50 text-indigo-800 font-bold border-l-4 border-indigo-600'
                                    : 'hover:bg-slate-50 text-ink-700'
                                }`}
                              >
                                {done ? (
                                  <CheckCircle2 className="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" />
                                ) : (
                                  <Circle className="w-4 h-4 text-slate-300 shrink-0 mt-0.5" />
                                )}
                                <div className="min-w-0 flex-1">
                                  <div className="line-clamp-2 leading-snug">{it.title}</div>
                                  <div className="text-[10px] text-ink-400 flex items-center gap-1 mt-0.5">
                                    <Icon className="w-3 h-3" />
                                    <span>{it.estimatedMinutes}m</span>
                                  </div>
                                </div>
                              </button>
                            );
                          })}
                        </div>
                      </div>
                    );
                  })}
                </aside>

                {/* Main Content Viewer */}
                <section className="lg:col-span-8 xl:col-span-9 space-y-4">
                  {!selectedItem ? (
                    <div className="p-10 rounded-2xl bg-white border border-slate-200 text-center text-xs text-ink-500">
                      {tx({ vi: 'Chọn một bài học ở cột bên trái để bắt đầu.', en: 'Select a lesson from the sidebar to begin.', zh: '请从左侧栏选择一节课程开始学习。' })}
                    </div>
                  ) : (
                    <>
                      <div className="bg-white rounded-3xl border border-slate-200 shadow-xs p-5 sm:p-7 space-y-5">
                        <div className="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-slate-100">
                          <div className="space-y-1 min-w-0">
                            <h2 className="text-xl sm:text-2xl font-extrabold text-ink-900">
                              {selectedItem.title}
                            </h2>
                            {selectedItem.summary && (
                              <p className="text-xs sm:text-sm text-ink-600">{selectedItem.summary}</p>
                            )}
                          </div>
                          {selectedItem.itemType !== 'PRACTICE_QUIZ' && (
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
                                    📎 {selectedItem.fileName || selectedItem.title}{' '}
                                    {selectedItem.fileSize > 0 ? `(${formatFileSize(selectedItem.fileSize)})` : ''}
                                  </div>
                                  <a
                                    href={preview.url}
                                    target="_blank"
                                    rel="noreferrer"
                                    className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold inline-flex items-center gap-1.5 shrink-0"
                                  >
                                    <Download className="w-3.5 h-3.5" />
                                    {tx({ vi: 'Tải / Mở toàn màn hình', en: 'Download / Open', zh: '下载 / 新窗口打开' })}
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
                                  {tx({ vi: 'Chưa có tệp đính kèm.', en: 'No file attached yet.', zh: '暂无附件。' })}
                                </div>
                              ) : null}
                            </div>
                          );
                        })()}

                        {/* VIDEO viewer */}
                        {selectedItem.itemType === 'VIDEO' && (() => {
                          const v = parseVideoEmbedUrl(selectedItem.externalUrl);
                          return (
                            <div className="space-y-4">
                              {v.embedUrl ? (
                                <div className="aspect-video w-full rounded-2xl overflow-hidden border border-slate-200 bg-black shadow-sm">
                                  <iframe
                                    src={v.embedUrl}
                                    title={selectedItem.title}
                                    className="w-full h-full"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowFullScreen
                                  />
                                </div>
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
                                <div className="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-ink-800 whitespace-pre-line leading-relaxed">
                                  <MathText text={selectedItem.contentText} />
                                </div>
                              )}
                            </div>
                          );
                        })()}

                        {/* ARTICLE viewer (with optional embedded YouTube/Vimeo/Drive video) */}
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
                                <div className="prose max-w-none text-sm sm:text-base text-ink-800 whitespace-pre-line leading-relaxed">
                                  <MathText text={selectedItem.contentText} />
                                </div>
                              )}
                            </div>
                          );
                        })()}

                        {/* PRACTICE QUIZ player */}
                        {selectedItem.itemType === 'PRACTICE_QUIZ' && (
                          <LmsPracticeQuizPlayer
                            key={selectedItem.id}
                            questions={selectedItem.config?.questions || []}
                            passPercent={selectedItem.config?.passPercent ?? 70}
                            initialWrongIds={progressMap[selectedItem.id]?.payload?.wrongQuestionIds || []}
                            bestScore={progressMap[selectedItem.id]?.bestScore}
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

                      {/* Prev / Next lesson bar */}
                      <div className="flex items-center justify-between gap-2">
                        <button
                          type="button"
                          disabled={selectedIndex <= 0}
                          onClick={() => setSelectedItemId(orderedItems[selectedIndex - 1].id)}
                          className="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-ink-700 hover:bg-slate-50 disabled:opacity-40 flex items-center gap-1.5"
                        >
                          <ArrowLeft className="w-3.5 h-3.5" />
                          {tx({ vi: 'Bài trước', en: 'Previous', zh: '上一节' })}
                        </button>
                        <button
                          type="button"
                          disabled={selectedIndex < 0 || selectedIndex + 1 >= orderedItems.length}
                          onClick={() => setSelectedItemId(orderedItems[selectedIndex + 1].id)}
                          className="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold disabled:opacity-40 flex items-center gap-1.5"
                        >
                          {tx({ vi: 'Bài tiếp theo', en: 'Next Lesson', zh: '下一节' })}
                          <ArrowRight className="w-3.5 h-3.5" />
                        </button>
                      </div>

                      {/* Inline lesson quick Q&A */}
                      {activeClassView.lmsClass.allowQa && (
                        <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-3">
                          <div className="text-xs font-extrabold text-ink-900 flex items-center gap-1.5">
                            <MessageSquare className="w-4 h-4 text-indigo-600" />
                            {tx({ vi: 'Thắc mắc về bài học này?', en: 'Questions about this lesson?', zh: '对本节有疑问？' })}
                          </div>
                          <div className="flex gap-2">
                            <input
                              type="text"
                              value={lessonQaInput}
                              onChange={(e) => setLessonQaInput(e.target.value)}
                              placeholder={tx({
                                vi: 'Gửi câu hỏi cho giảng viên...',
                                en: 'Ask your instructor...',
                                zh: '向教师提问...',
                              })}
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
                </section>
              </div>
            )}

            {/* ANNOUNCEMENTS */}
            {classSubTab === 'ANNOUNCEMENTS' && (
              <div className="max-w-3xl mx-auto space-y-3">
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

            {/* WRONG-ANSWER NOTEBOOK */}
            {classSubTab === 'WRONG_BOOK' && (
              <div className="max-w-4xl mx-auto space-y-3">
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
                            setClassSubTab('LEARN');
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

            {/* CLASS Q&A */}
            {classSubTab === 'QA' && (
              <div className="max-w-3xl mx-auto space-y-4">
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
          </div>
        </div>
      ) : (
        /* ================================================================= */
        /* MY CLASSES DASHBOARD                                              */
        /* ================================================================= */
        <main className="max-w-7xl w-full mx-auto px-4 sm:px-6 py-6 space-y-6 flex-1">
          {/* Welcome + KPIs */}
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
            <div className="lg:col-span-7 rounded-3xl bg-gradient-to-r from-indigo-700 via-blue-700 to-cyan-600 text-white p-6 shadow-md flex flex-col justify-between gap-4">
              <div>
                <div className="text-xs font-bold text-white/80">
                  {tx({ vi: 'Xin chào trở lại,', en: 'Welcome back,', zh: '欢迎回来，' })}
                </div>
                <h1 className="text-2xl font-extrabold mt-0.5">{student.fullName}</h1>
                <div className="text-xs text-white/90 mt-1">
                  {student.studentCode ? `MSSV: ${student.studentCode}` : student.email}
                  {student.className ? ` • ${student.className}` : ''}
                </div>
              </div>
              <div className="grid grid-cols-3 gap-3">
                <div className="p-3 rounded-2xl bg-white/15">
                  <div className="text-xl font-extrabold">{stats.enrolledCount}</div>
                  <div className="text-[11px] text-white/85">{tx({ vi: 'Lớp đang học', en: 'Active Classes', zh: '在学班级' })}</div>
                </div>
                <div className="p-3 rounded-2xl bg-white/15">
                  <div className="text-xl font-extrabold">{stats.completedItems}/{stats.totalItems}</div>
                  <div className="text-[11px] text-white/85">{tx({ vi: 'Bài hoàn thành', en: 'Completed', zh: '已完成' })}</div>
                </div>
                <div className="p-3 rounded-2xl bg-white/15">
                  <div className="text-xl font-extrabold">{stats.overallPercent}%</div>
                  <div className="text-[11px] text-white/85">{tx({ vi: 'Tiến độ chung', en: 'Overall', zh: '总进度' })}</div>
                </div>
              </div>
            </div>

            <form
              data-tour="lms-join-box"
              onSubmit={handleJoinClass}
              className="lg:col-span-5 rounded-3xl bg-white border border-slate-200 p-6 shadow-xs flex flex-col justify-center space-y-3"
            >
              <div className="text-sm font-extrabold text-ink-900">
                {tx({ vi: 'Tham gia lớp ôn tập mới', en: 'Join a Review Class', zh: '加入新的复习班' })}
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
                  className="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 font-mono text-sm font-bold tracking-widest uppercase focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
                <button
                  type="submit"
                  disabled={joining || !joinInput.trim()}
                  className="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold flex items-center gap-1.5 disabled:opacity-50"
                >
                  {joining ? <Loader2 className="w-4 h-4 animate-spin" /> : <Plus className="w-4 h-4" />}
                  {tx({ vi: 'Tham gia', en: 'Join', zh: '加入' })}
                </button>
              </div>
            </form>
          </div>

          {/* Class Cards Grid */}
          <section data-tour="lms-classes-grid" className="space-y-3">
            <h2 className="text-base font-extrabold text-ink-900">
              {tx({ vi: 'Lớp ôn tập của tôi', en: 'My Enrolled Classes', zh: '我加入的复习班' })}
            </h2>
            {loadingDashboard ? (
              <div className="p-10 rounded-2xl bg-white border border-slate-200 text-center text-xs text-ink-500 flex items-center justify-center gap-2">
                <Loader2 className="w-4 h-4 animate-spin" />
                {tx({ vi: 'Đang tải danh sách lớp...', en: 'Loading classes...', zh: '正在加载班级...' })}
              </div>
            ) : classes.length === 0 ? (
              <div className="p-12 rounded-3xl bg-white border border-dashed border-slate-300 text-center space-y-2">
                <GraduationCap className="w-10 h-10 text-indigo-300 mx-auto" />
                <div className="text-sm font-bold text-ink-800">
                  {tx({ vi: 'Bạn chưa tham gia lớp ôn tập nào', en: 'No classes joined yet', zh: '您尚未加入任何复习班' })}
                </div>
                <p className="text-xs text-ink-500">
                  {tx({
                    vi: 'Hãy nhập Mã lớp 6 ký tự từ giảng viên ở ô phía trên.',
                    en: 'Enter your instructor’s 6-character join code above.',
                    zh: '请在上方输入教师提供的 6 位加入码。',
                  })}
                </p>
              </div>
            ) : (
              <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                {classes.map((cls) => {
                  const theme = LMS_COVER_THEMES[cls.coverTheme] || LMS_COVER_THEMES['ocean-indigo'];
                  const pending = cls.enrollmentStatus === 'PENDING';
                  return (
                    <div
                      key={cls.id}
                      className="rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col"
                    >
                      <div className={`p-4 bg-gradient-to-r ${theme.gradient} text-white space-y-2`}>
                        <div className="flex items-center justify-between text-[11px]">
                          <span className="px-2 py-0.5 rounded bg-white/20 font-semibold">
                            {cls.semester || 'LMS'}
                          </span>
                          <span className="font-mono font-bold">{cls.joinCode}</span>
                        </div>
                        <h3 className="text-base font-extrabold line-clamp-2">{cls.title}</h3>
                      </div>
                      <div className="p-4 flex-1 flex flex-col justify-between gap-4">
                        <div className="space-y-2">
                          <div className="flex items-center justify-between text-xs font-bold">
                            <span className="text-ink-600">{tx({ vi: 'Tiến độ học', en: 'Progress', zh: '学习进度' })}</span>
                            <span className="text-indigo-700">
                              {cls.completedItems}/{cls.totalItems} ({cls.completionPercent}%)
                            </span>
                          </div>
                          <div className="h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div
                              className="h-full bg-indigo-600 rounded-full transition-all"
                              style={{ width: `${cls.completionPercent}%` }}
                            />
                          </div>
                          {cls.nextItemTitle && !pending && (
                            <div className="text-[11px] text-ink-500 truncate">
                              {tx({ vi: 'Tiếp theo:', en: 'Next:', zh: '接下来：' })} {cls.nextItemTitle}
                            </div>
                          )}
                        </div>
                        <div className="flex items-center gap-2">
                          {pending ? (
                            <span className="flex-1 py-2 rounded-xl bg-amber-100 text-amber-800 text-xs font-bold text-center">
                              {tx({ vi: 'Đang chờ giảng viên duyệt', en: 'Pending Approval', zh: '等待教师审核' })}
                            </span>
                          ) : (
                            <button
                              type="button"
                              onClick={() => openClass(cls.id)}
                              className="flex-1 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold"
                            >
                              {tx({ vi: 'Tiếp tục học →', en: 'Continue Learning →', zh: '继续学习 →' })}
                            </button>
                          )}
                          <button
                            type="button"
                            onClick={async () => {
                              if (!window.confirm(tx({ vi: 'Rời khỏi lớp học này?', en: 'Leave this class?', zh: '确认退出该班级？' }))) return;
                              await studentLeaveClass(cls.id);
                              await loadDashboard();
                            }}
                            className="p-2 rounded-xl border border-slate-200 text-ink-400 hover:text-rose-600 hover:bg-rose-50"
                            title={tx({ vi: 'Rời lớp', en: 'Leave class', zh: '退出班级' })}
                          >
                            <X className="w-4 h-4" />
                          </button>
                        </div>
                      </div>
                    </div>
                  );
                })}
              </div>
            )}
          </section>
        </main>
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
    </div>
  );
};

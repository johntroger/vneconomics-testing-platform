import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  ArrowLeft,
  ArrowRight,
  Award,
  BookOpen,
  Check,
  Copy,
  GraduationCap,
  Layers,
  Loader2,
  LogOut,
  Plus,
  Search,
  Sparkles,
  User,
  X,
} from 'lucide-react';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useLmsTranslations } from '../hooks/useLmsTranslations';
import { useTranslation } from '../i18n';
import {
  studentJoinClass,
  studentLeaveClass,
  studentUpdateProfile,
} from '../services/lmsApi';
import {
  fetchStudentProfile,
  type StudentProfileResponse,
} from '../services/profileApi';
import { LMS_COVER_THEMES, type LmsCoverTheme } from '../types/lms';
import { localizeLmsClass } from '../utils/lmsLocalize';
import { normalizeProfileUsername } from '../utils/profileUsername';

type CourseStatusFilter = 'ALL' | 'IN_PROGRESS' | 'COMPLETED' | 'NOT_STARTED';

function getInitials(name: string): string {
  const parts = name.trim().split(/\s+/).filter(Boolean);
  if (parts.length === 0) return 'SV';
  if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
  return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
}

export const StudentProfilePage: React.FC = () => {
  const { username: routeUsername } = useParams<{ username: string }>();
  const navigate = useNavigate();
  const { tx } = useTranslation();
  const normalizedUsername = normalizeProfileUsername(routeUsername);

  const [loading, setLoading] = useState(true);
  const [rawData, setData] = useState<StudentProfileResponse | null>(null);
  const lmsDict = useLmsTranslations();
  const data = useMemo(
    () =>
      rawData && {
        ...rawData,
        enrolledCourses: rawData.enrolledCourses.map((c) => localizeLmsClass(c, lmsDict)),
      },
    [rawData, lmsDict],
  );
  const [notFoundError, setNotFoundError] = useState('');
  const [copied, setCopied] = useState(false);
  const [toast, setToast] = useState('');

  // Enrolled courses search & filter
  const [search, setSearch] = useState('');
  const [statusFilter, setStatusFilter] = useState<CourseStatusFilter>('ALL');

  // Quick join by class code (for profile owner)
  const [joinInput, setJoinInput] = useState('');
  const [joining, setJoining] = useState(false);

  // Edit profile modal (for profile owner)
  const [editOpen, setEditOpen] = useState(false);
  const [editName, setEditName] = useState('');
  const [editCode, setEditCode] = useState('');
  const [editClass, setEditClass] = useState('');
  const [savingProfile, setSavingProfile] = useState(false);

  const showToast = useCallback((msg: string) => {
    setToast(msg);
    window.setTimeout(() => setToast(''), 3000);
  }, []);

  const loadProfile = useCallback(async () => {
    setLoading(true);
    setNotFoundError('');
    const res = await fetchStudentProfile(normalizedUsername);
    if (res.ok) {
      setData(res);
    } else {
      setData(null);
      setNotFoundError(res.error);
    }
    setLoading(false);
  }, [normalizedUsername]);

  useEffect(() => {
    void loadProfile();
  }, [loadProfile]);

  const filteredCourses = useMemo(() => {
    if (!data) return [];
    const q = search.trim().toLowerCase();
    return data.enrolledCourses.filter((c) => {
      const isDone = c.totalItems > 0 && c.completedItems >= c.totalItems;
      const isInProgress = !isDone && c.completedItems > 0;
      const isNotStarted = c.completedItems === 0;
      if (statusFilter === 'COMPLETED' && !isDone) return false;
      if (statusFilter === 'IN_PROGRESS' && !isInProgress) return false;
      if (statusFilter === 'NOT_STARTED' && !isNotStarted) return false;
      if (
        q &&
        !c.title.toLowerCase().includes(q) &&
        !c.joinCode.toLowerCase().includes(q) &&
        !c.semester.toLowerCase().includes(q) &&
        !c.instructorName.toLowerCase().includes(q)
      ) {
        return false;
      }
      return true;
    });
  }, [data, search, statusFilter]);

  const profileUrl =
    typeof window !== 'undefined' && data
      ? `${window.location.origin}/sv/${encodeURIComponent(data.profile.username)}`
      : `/sv/${encodeURIComponent(normalizedUsername)}`;

  const handleCopyUrl = () => {
    navigator.clipboard?.writeText(profileUrl).catch(() => {});
    setCopied(true);
    window.setTimeout(() => setCopied(false), 2000);
  };

  const handleQuickJoin = async (e: React.FormEvent) => {
    e.preventDefault();
    const code = joinInput.trim().toUpperCase();
    if (!code) return;
    setJoining(true);
    const res = await studentJoinClass(code);
    setJoining(false);
    if (res.ok) {
      setJoinInput('');
      showToast(
        tx({
          vi: `Đã ghi danh vào khóa "${localizeLmsClass(res.lmsClass, lmsDict).title}".`,
          en: `Enrolled in "${localizeLmsClass(res.lmsClass, lmsDict).title}".`,
          zh: `已成功加入课程“${localizeLmsClass(res.lmsClass, lmsDict).title}”。`,
        }),
      );
      await loadProfile();
    } else {
      showToast(res.error);
    }
  };

  const handleLeaveCourse = async (classId: string, title: string) => {
    const confirmed = window.confirm(
      tx({
        vi: `Rời khỏi khóa học "${title}"?`,
        en: `Leave course "${title}"?`,
        zh: `确定退出课程“${title}”吗？`,
      }),
    );
    if (!confirmed) return;
    const ok = await studentLeaveClass(classId);
    if (ok) {
      showToast(tx({ vi: 'Đã rời khỏi khóa học.', en: 'Left the course.', zh: '已退出课程。' }));
      await loadProfile();
    }
  };

  const handleSaveProfile = async (e: React.FormEvent) => {
    e.preventDefault();
    setSavingProfile(true);
    const res = await studentUpdateProfile({
      fullName: editName.trim(),
      studentCode: editCode.trim(),
      className: editClass.trim(),
    });
    setSavingProfile(false);
    if (res.ok) {
      setEditOpen(false);
      showToast(tx({ vi: 'Đã cập nhật hồ sơ sinh viên.', en: 'Student profile updated.', zh: '学生资料已更新。' }));
      await loadProfile();
    } else {
      showToast(res.error);
    }
  };

  return (
    <div className="min-h-[100dvh] vne-home-canvas flex flex-col">
      {toast && (
        <div className="fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold shadow-xl">
          {toast}
        </div>
      )}

      <header className="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-3 sm:px-6 lg:px-8 py-3">
        <div className="w-full flex flex-wrap items-center justify-between gap-3">
          <div className="flex items-center gap-2.5 min-w-0">
            <Link
              to="/"
              className="w-9 h-9 rounded-xl bg-white border border-slate-200 flex items-center justify-center p-1 shadow-soft shrink-0 overflow-hidden"
            >
              <img src="/logo.png" alt="VNEconomics Logo" className="w-full h-full object-contain" />
            </Link>
            <div className="min-w-0">
              <p className="text-sm font-extrabold text-ink-900 leading-none truncate">
                {tx({ vi: 'Trang cá nhân Sinh viên', en: 'Student Profile', zh: '学生个人主页' })}
              </p>
              <p className="text-[11px] font-mono text-ink-500 mt-1 truncate">
                /sv/{normalizedUsername || '...'}
              </p>
            </div>
          </div>

          <div className="flex items-center gap-2 shrink-0">
            <LanguageSwitcher variant="compact" />
            <Link
              to="/lms"
              className="px-3 py-1.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-sm transition"
            >
              <Sparkles className="w-3.5 h-3.5" />
              <span className="hidden sm:inline">{tx({ vi: 'Kho Khóa học Mở', en: 'Explore LMS Catalog', zh: '探索公开课程' })}</span>
              <span className="sm:hidden">LMS</span>
            </Link>
            <Link
              to="/"
              className="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-ink-700 inline-flex items-center gap-1.5 transition"
            >
              <span>{tx({ vi: 'Trang chủ', en: 'Home', zh: '首页' })}</span>
            </Link>
          </div>
        </div>
      </header>

      <main className="flex-1 w-full px-3 sm:px-6 lg:px-8 py-6 space-y-6">
        {loading ? (
          <div className="flex items-center justify-center py-20">
            <div className="flex items-center gap-2.5 px-4 py-3 rounded-xl bg-white border border-slate-200 shadow-soft text-xs font-bold text-ink-700">
              <Loader2 className="w-4 h-4 animate-spin text-brand-600" />
              <span>{tx({ vi: 'Đang tải trang cá nhân sinh viên...', en: 'Loading student profile...', zh: '正在加载学生主页...' })}</span>
            </div>
          </div>
        ) : !data ? (
          <div className="max-w-lg mx-auto my-12 bg-white rounded-2xl border border-slate-200 shadow-card p-6 sm:p-8 text-center space-y-4">
            <div className="w-12 h-12 rounded-2xl bg-slate-100 text-ink-500 flex items-center justify-center mx-auto">
              <User className="w-6 h-6" />
            </div>
            <div>
              <h1 className="text-lg font-extrabold text-ink-900">
                {tx({ vi: 'Không tìm thấy trang sinh viên', en: 'Student profile not found', zh: '未找到该学生主页' })}
              </h1>
              <p className="text-xs text-ink-500 mt-1.5">
                {notFoundError ||
                  tx({
                    vi: `Tài khoản "/sv/${normalizedUsername}" chưa đăng ký tài khoản LMS.`,
                    en: `Account "/sv/${normalizedUsername}" has not registered an LMS account yet.`,
                    zh: `账号 “/sv/${normalizedUsername}” 尚未注册 LMS 账号。`,
                  })}
              </p>
            </div>
            <div className="flex flex-wrap items-center justify-center gap-2 pt-1">
              <Link
                to="/"
                className="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-ink-700 inline-flex items-center gap-1.5"
              >
                <ArrowLeft className="w-3.5 h-3.5" />
                {tx({ vi: 'Về trang chủ', en: 'Back to Home', zh: '返回首页' })}
              </Link>
              <Link
                to="/lms"
                className="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold"
              >
                {tx({ vi: 'Đăng nhập / Đăng ký LMS', en: 'Sign in / Register LMS', zh: '登录 / 注册 LMS' })}
              </Link>
            </div>
          </div>
        ) : (
          <>
            {/* Profile Hero + Quick Join */}
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
              <section
                className={`${
                  data.profile.isOwner ? 'lg:col-span-8' : 'lg:col-span-12'
                } bg-white rounded-2xl border border-slate-200 border-t-4 border-t-brand-600 shadow-card p-5 sm:p-6 flex flex-col justify-between gap-5`}
              >
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                  <div className="flex items-center gap-4 min-w-0">
                    {data.profile.avatarUrl ? (
                      <img
                        src={data.profile.avatarUrl}
                        alt={data.profile.fullName}
                        className="w-16 h-16 rounded-2xl object-cover border border-slate-200 shadow-sm shrink-0"
                      />
                    ) : (
                      <div className="w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-600 to-indigo-600 text-white text-xl font-extrabold flex items-center justify-center shadow-sm shrink-0">
                        {getInitials(data.profile.fullName)}
                      </div>
                    )}
                    <div className="min-w-0 space-y-1">
                      <div className="flex flex-wrap items-center gap-2">
                        <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-brand-50 border border-brand-100 text-brand-700 text-[11px] font-bold uppercase tracking-wider">
                          <GraduationCap className="w-3 h-3" />
                          {tx({ vi: 'Hồ sơ Học tập Cá nhân', en: 'Personal Learning Profile', zh: '个人学习主页' })}
                        </span>
                        <span className="text-xs font-mono font-semibold text-ink-500">
                          @{data.profile.username}
                        </span>
                      </div>
                      <h1 className="text-xl sm:text-2xl font-extrabold tracking-tight text-ink-900 truncate">
                        {data.profile.fullName}
                      </h1>
                      <div className="flex flex-wrap items-center gap-2 text-xs text-ink-600">
                        {data.profile.studentCode && (
                          <span className="font-mono font-semibold">
                            MSSV: {data.profile.studentCode}
                          </span>
                        )}
                        {data.profile.className && (
                          <span>• {data.profile.className}</span>
                        )}
                      </div>
                    </div>
                  </div>

                  <div className="flex flex-wrap items-center gap-2 shrink-0">
                    <button
                      type="button"
                      onClick={handleCopyUrl}
                      className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-ink-700 transition"
                    >
                      {copied ? <Check className="w-3.5 h-3.5 text-emerald-600" /> : <Copy className="w-3.5 h-3.5 text-brand-600" />}
                      <span className="font-mono">/sv/{data.profile.username}</span>
                    </button>
                    {data.profile.isOwner && (
                      <button
                        type="button"
                        onClick={() => {
                          setEditName(data.profile.fullName);
                          setEditCode(data.profile.studentCode);
                          setEditClass(data.profile.className);
                          setEditOpen(true);
                        }}
                        className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-brand-200 bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold transition"
                      >
                        <User className="w-3.5 h-3.5" />
                        {tx({ vi: 'Sửa hồ sơ', en: 'Edit Profile', zh: '编辑资料' })}
                      </button>
                    )}
                  </div>
                </div>

                {/* 4-KPI Strip */}
                <div className="grid grid-cols-2 sm:grid-cols-4 gap-2.5 tabular-nums">
                  <div className="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div className="text-xl font-extrabold text-amber-600">{data.stats.inProgressCount}</div>
                    <div className="text-[11px] font-semibold text-ink-500">
                      {tx({ vi: 'Đang học', en: 'In Progress', zh: '学习中' })}
                    </div>
                  </div>
                  <div className="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div className="text-xl font-extrabold text-emerald-600">{data.stats.completedCount}</div>
                    <div className="text-[11px] font-semibold text-ink-500">
                      {tx({ vi: 'Hoàn thành', en: 'Completed', zh: '已完成' })}
                    </div>
                  </div>
                  <div className="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div className="text-xl font-extrabold text-brand-600">{data.stats.notStartedCount}</div>
                    <div className="text-[11px] font-semibold text-ink-500">
                      {tx({ vi: 'Chưa bắt đầu', en: 'Not Started', zh: '未开始' })}
                    </div>
                  </div>
                  <div className="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div className="text-xl font-extrabold text-ink-900">{data.stats.overallPercent}%</div>
                    <div className="text-[11px] font-semibold text-ink-500">
                      {tx({ vi: 'Tổng tiến độ', en: 'Overall Progress', zh: '总进度' })}
                    </div>
                  </div>
                </div>
              </section>

              {data.profile.isOwner && (
                <form
                  onSubmit={handleQuickJoin}
                  className="lg:col-span-4 bg-white rounded-2xl border border-slate-200 border-t-4 border-t-support-600 shadow-soft p-5 sm:p-6 flex flex-col justify-center space-y-3"
                >
                  <div className="text-[11px] font-bold uppercase tracking-wider text-support-700">
                    {tx({ vi: 'Ghi danh nhanh bằng mã lớp', en: 'Quick Class Enrollment', zh: '通过加入码快速报名' })}
                  </div>
                  <h2 className="text-base font-extrabold text-ink-900">
                    {tx({ vi: 'Tham gia khóa học mới', en: 'Join a New Course', zh: '加入新课程' })}
                  </h2>
                  <p className="text-xs text-ink-500">
                    {tx({
                      vi: 'Nhập mã lớp 6 ký tự từ giảng viên hoặc khám phá Kho Khóa học Mở ở LMS.',
                      en: 'Enter a 6-character code from your instructor or browse the Open LMS Catalog.',
                      zh: '输入教师提供的 6 位加入码，或前往 LMS 浏览免费公开课程。',
                    })}
                  </p>
                  <div className="flex gap-2">
                    <input
                      type="text"
                      maxLength={10}
                      value={joinInput}
                      onChange={(e) => setJoinInput(e.target.value.toUpperCase())}
                      placeholder="VNE101"
                      className="flex-1 min-w-0 px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-sm font-bold tracking-widest uppercase focus:outline-none focus:ring-2 focus:ring-brand-500/25 focus:border-brand-500"
                    />
                    <button
                      type="submit"
                      disabled={joining || !joinInput.trim()}
                      className="px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-50 text-white text-xs font-extrabold inline-flex items-center gap-1.5 shrink-0 transition"
                    >
                      {joining ? <Loader2 className="w-4 h-4 animate-spin" /> : <Plus className="w-4 h-4" />}
                      <span>{tx({ vi: 'Tham gia', en: 'Join', zh: '加入' })}</span>
                    </button>
                  </div>
                </form>
              )}
            </div>

            {/* Enrolled LMS Courses Section (Owned by Personal Profile!) */}
            <section className="bg-white rounded-2xl border border-slate-200/90 shadow-soft p-5 sm:p-6 space-y-4">
              <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                  <h2 className="text-base sm:text-lg font-extrabold text-ink-900">
                    {tx({
                      vi: `Khóa học LMS đã đăng ký (${data.stats.enrolledCount})`,
                      en: `Enrolled LMS Courses (${data.stats.enrolledCount})`,
                      zh: `已报名的 LMS 课程 (${data.stats.enrolledCount})`,
                    })}
                  </h2>
                  <p className="text-xs text-ink-500 mt-0.5">
                    {tx({
                      vi: 'Toàn bộ các khóa học sinh viên đã ghi danh và tiến độ học tập được lưu gọn tại trang cá nhân này.',
                      en: 'All enrolled LMS courses and learning progress are organized right here in this personal profile.',
                      zh: '学生已报名的全部 LMS 课程与学习进度均集中展示于此个人主页。',
                    })}
                  </p>
                </div>

                <div className="flex flex-wrap items-center gap-2">
                  <div className="flex items-center gap-1 bg-slate-100 p-1 rounded-xl text-[11px] font-bold">
                    {(
                      [
                        ['ALL', tx({ vi: 'Tất cả', en: 'All', zh: '全部' })],
                        ['IN_PROGRESS', tx({ vi: 'Đang học', en: 'In Progress', zh: '学习中' })],
                        ['COMPLETED', tx({ vi: 'Hoàn thành', en: 'Completed', zh: '已完成' })],
                        ['NOT_STARTED', tx({ vi: 'Chưa học', en: 'Not Started', zh: '未开始' })],
                      ] as const
                    ).map(([key, label]) => (
                      <button
                        key={key}
                        type="button"
                        onClick={() => setStatusFilter(key)}
                        className={`px-2.5 py-1 rounded-lg transition whitespace-nowrap ${
                          statusFilter === key
                            ? 'bg-white text-brand-700 shadow-soft'
                            : 'text-ink-600 hover:text-ink-900'
                        }`}
                      >
                        {label}
                      </button>
                    ))}
                  </div>
                  <div className="relative w-full sm:w-56">
                    <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input
                      type="text"
                      value={search}
                      onChange={(e) => setSearch(e.target.value)}
                      placeholder={tx({ vi: 'Tìm khóa học...', en: 'Search courses...', zh: '搜索课程...' })}
                      className="w-full pl-8 pr-3 py-1.5 rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white text-xs outline-none focus:ring-2 focus:ring-brand-500/25 focus:border-brand-500"
                    />
                  </div>
                </div>
              </div>

              {filteredCourses.length === 0 ? (
                <div className="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-8 text-center space-y-3">
                  <BookOpen className="w-8 h-8 text-ink-400 mx-auto" />
                  <p className="text-xs font-semibold text-ink-600">
                    {data.enrolledCourses.length === 0
                      ? tx({
                          vi: 'Chưa có khóa học LMS nào được đăng ký.',
                          en: 'No enrolled LMS courses yet.',
                          zh: '尚未报名任何 LMS 课程。',
                        })
                      : tx({
                          vi: 'Không có khóa học nào khớp bộ lọc hiện tại.',
                          en: 'No courses match your current filter.',
                          zh: '没有符合当前筛选条件的课程。',
                        })}
                  </p>
                  <Link
                    to="/lms"
                    className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition"
                  >
                    <Sparkles className="w-3.5 h-3.5" />
                    {tx({ vi: 'Khám phá Kho Khóa học Mở', en: 'Browse Open LMS Catalog', zh: '浏览 LMS 公开课程' })}
                  </Link>
                </div>
              ) : (
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                  {filteredCourses.map((course) => {
                    const theme =
                      LMS_COVER_THEMES[course.coverTheme as LmsCoverTheme] ||
                      LMS_COVER_THEMES['ocean-indigo'];
                    return (
                      <div
                        key={course.id}
                        className="rounded-2xl border border-slate-200 bg-white overflow-hidden flex flex-col justify-between shadow-soft hover:shadow-card hover:-translate-y-0.5 transition-all"
                      >
                        <div>
                          <div className={`bg-gradient-to-r ${theme.gradient} px-4 py-3 text-white flex items-center justify-between gap-2`}>
                            <span className="font-mono text-[11px] font-bold bg-white/15 px-2 py-0.5 rounded-md">
                              {course.joinCode}
                            </span>
                            <span className="text-[11px] font-extrabold bg-white/20 px-2 py-0.5 rounded-md tabular-nums">
                              {course.percent}%
                            </span>
                          </div>
                          <div className="p-4 space-y-2.5">
                            <h3 className="text-sm font-extrabold text-ink-900 leading-snug line-clamp-2">
                              {course.title}
                            </h3>
                            {course.instructorName && (
                              <div className="text-[11px] text-ink-500">
                                {tx({ vi: 'GV:', en: 'Instructor:', zh: '教师：' })}{' '}
                                {course.instructorUsername ? (
                                  <Link
                                    to={`/gv/${encodeURIComponent(course.instructorUsername)}`}
                                    className="font-semibold text-brand-700 hover:underline"
                                  >
                                    {course.instructorName}
                                  </Link>
                                ) : (
                                  <span className="font-semibold text-ink-700">{course.instructorName}</span>
                                )}
                              </div>
                            )}

                            {/* Progress Bar */}
                            <div className="space-y-1">
                              <div className="h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                <div
                                  className="h-full rounded-full bg-brand-600 transition-all"
                                  style={{ width: `${course.percent}%` }}
                                />
                              </div>
                              <div className="flex items-center justify-between text-[11px] font-semibold text-ink-500 tabular-nums">
                                <span className="inline-flex items-center gap-1">
                                  <Layers className="w-3 h-3 text-brand-600" />
                                  {course.completedItems}/{course.totalItems} {tx({ vi: 'mục', en: 'items', zh: '项' })}
                                </span>
                                {course.avgQuizScore !== null && (
                                  <span className="inline-flex items-center gap-1 text-emerald-700">
                                    <Award className="w-3 h-3" />
                                    {course.avgQuizScore.toFixed(1)}/10
                                  </span>
                                )}
                              </div>
                            </div>
                          </div>
                        </div>

                        <div className="px-4 pb-4 pt-1 flex items-center gap-2">
                          <button
                            type="button"
                            onClick={() => navigate(`/lms/${encodeURIComponent(course.joinCode)}`)}
                            className="flex-1 py-2 px-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition"
                          >
                            <span>{tx({ vi: 'Vào học ngay', en: 'Continue Learning', zh: '继续学习' })}</span>
                            <ArrowRight className="w-3.5 h-3.5" />
                          </button>
                          {data.profile.isOwner && (
                            <button
                              type="button"
                              onClick={() => void handleLeaveCourse(course.id, course.title)}
                              title={tx({ vi: 'Rời khỏi khóa học', en: 'Leave course', zh: '退出课程' })}
                              className="p-2 rounded-xl border border-slate-200 text-ink-400 hover:text-rose-600 hover:bg-rose-50 transition"
                            >
                              <LogOut className="w-3.5 h-3.5" />
                            </button>
                          )}
                        </div>
                      </div>
                    );
                  })}
                </div>
              )}
            </section>
          </>
        )}
      </main>

      {/* Edit Profile Modal (Owner only) */}
      {editOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <form
            onSubmit={handleSaveProfile}
            className="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden"
          >
            <div className="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
              <h3 className="text-sm font-extrabold text-ink-900">
                {tx({ vi: 'Chỉnh sửa hồ sơ sinh viên', en: 'Edit Student Profile', zh: '编辑学生资料' })}
              </h3>
              <button type="button" onClick={() => setEditOpen(false)}>
                <X className="w-4 h-4" />
              </button>
            </div>
            <div className="p-5 space-y-3">
              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({ vi: 'Họ và tên', en: 'Full Name', zh: '姓名' })}
                </label>
                <input
                  type="text"
                  required
                  value={editName}
                  onChange={(e) => setEditName(e.target.value)}
                  className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({ vi: 'Mã số sinh viên (MSSV)', en: 'Student ID', zh: '学号' })}
                </label>
                <input
                  type="text"
                  value={editCode}
                  onChange={(e) => setEditCode(e.target.value)}
                  className="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono text-sm"
                />
              </div>
              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({ vi: 'Lớp học phần', en: 'Class / Section', zh: '班级' })}
                </label>
                <input
                  type="text"
                  value={editClass}
                  onChange={(e) => setEditClass(e.target.value)}
                  className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"
                />
              </div>
              <div className="flex justify-end gap-2 pt-2">
                <button
                  type="button"
                  onClick={() => setEditOpen(false)}
                  className="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-ink-700"
                >
                  {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
                </button>
                <button
                  type="submit"
                  disabled={savingProfile}
                  className="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-50 text-white text-xs font-bold"
                >
                  {savingProfile
                    ? tx({ vi: 'Đang lưu...', en: 'Saving...', zh: '保存中...' })
                    : tx({ vi: 'Lưu thay đổi', en: 'Save Changes', zh: '保存修改' })}
                </button>
              </div>
            </div>
          </form>
        </div>
      )}
    </div>
  );
};

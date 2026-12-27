import React, { useEffect, useMemo, useState } from 'react';
import { ContentLicenseFooter } from '../components/common/ContentLicenseNotice';
import { Link, useParams } from 'react-router-dom';
import {
  ArrowLeft,
  ArrowRight,
  BookOpen,
  Check,
  Copy,
  GraduationCap,
  Layers,
  Loader2,
  Lock,
  Search,
  ShieldCheck,
  Star,
  Users,
} from 'lucide-react';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useTranslation } from '../i18n';
import {
  fetchInstructorProfile,
  type InstructorProfileResponse,
} from '../services/profileApi';
import { LMS_COVER_THEMES, type LmsCoverTheme } from '../types/lms';
import { normalizeProfileUsername } from '../utils/profileUsername';

function getInitials(name: string): string {
  const parts = name.trim().split(/\s+/).filter(Boolean);
  if (parts.length === 0) return 'GV';
  if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
  return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
}

export const InstructorProfilePage: React.FC = () => {
  const { username: routeUsername } = useParams<{ username: string }>();
  const { tx } = useTranslation();
  const normalizedUsername = normalizeProfileUsername(routeUsername);

  const [loading, setLoading] = useState(true);
  const [data, setData] = useState<InstructorProfileResponse | null>(null);
  const [notFoundError, setNotFoundError] = useState('');
  const [copied, setCopied] = useState(false);
  const [search, setSearch] = useState('');

  useEffect(() => {
    let active = true;
    setLoading(true);
    setNotFoundError('');
    void fetchInstructorProfile(normalizedUsername).then((res) => {
      if (!active) return;
      if (res.ok) {
        setData(res);
      } else {
        setData(null);
        setNotFoundError(res.error);
      }
      setLoading(false);
    });
    return () => {
      active = false;
    };
  }, [normalizedUsername]);

  const filteredCourses = useMemo(() => {
    if (!data) return [];
    const q = search.trim().toLowerCase();
    if (!q) return data.courses;
    return data.courses.filter(
      (c) =>
        c.title.toLowerCase().includes(q) ||
        c.description.toLowerCase().includes(q) ||
        c.joinCode.toLowerCase().includes(q) ||
        c.semester.toLowerCase().includes(q),
    );
  }, [data, search]);

  const profileUrl =
    typeof window !== 'undefined' && data
      ? `${window.location.origin}/gv/${encodeURIComponent(data.profile.username)}`
      : `/gv/${encodeURIComponent(normalizedUsername)}`;

  const handleCopyUrl = () => {
    navigator.clipboard?.writeText(profileUrl).catch(() => {});
    setCopied(true);
    window.setTimeout(() => setCopied(false), 2000);
  };

  return (
    <div className="min-h-[100dvh] vne-home-canvas flex flex-col">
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
                {tx({ vi: 'Trang cá nhân Giảng viên', en: 'Instructor Profile', zh: '教师个人主页' })}
              </p>
              <p className="text-[11px] font-mono text-ink-500 mt-1 truncate">
                /gv/{normalizedUsername || '...'}
              </p>
            </div>
          </div>

          <div className="flex items-center gap-2 shrink-0">
            <LanguageSwitcher variant="compact" />
            <Link
              to="/lms"
              className="px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-ink-700 inline-flex items-center gap-1.5 transition"
            >
              <BookOpen className="w-3.5 h-3.5 text-brand-600" />
              <span className="hidden sm:inline">{tx({ vi: 'Kho khóa học LMS', en: 'LMS Catalog', zh: 'LMS 课程库' })}</span>
              <span className="sm:hidden">LMS</span>
            </Link>
            <Link
              to="/admin"
              className="px-3 py-1.5 rounded-xl bg-support-600 hover:bg-support-700 text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-sm transition"
            >
              <Lock className="w-3.5 h-3.5" />
              <span>{tx({ vi: 'Cổng Giảng viên', en: 'Instructor Portal', zh: '教师管理端' })}</span>
            </Link>
          </div>
        </div>
      </header>

      <main className="flex-1 w-full px-3 sm:px-6 lg:px-8 py-6 space-y-6">
        {loading ? (
          <div className="flex items-center justify-center py-20">
            <div className="flex items-center gap-2.5 px-4 py-3 rounded-xl bg-white border border-slate-200 shadow-soft text-xs font-bold text-ink-700">
              <Loader2 className="w-4 h-4 animate-spin text-brand-600" />
              <span>{tx({ vi: 'Đang tải trang cá nhân giảng viên...', en: 'Loading instructor profile...', zh: '正在加载教师主页...' })}</span>
            </div>
          </div>
        ) : !data ? (
          <div className="max-w-lg mx-auto my-12 bg-white rounded-2xl border border-slate-200 shadow-card p-6 sm:p-8 text-center space-y-4">
            <div className="w-12 h-12 rounded-2xl bg-slate-100 text-ink-500 flex items-center justify-center mx-auto">
              <GraduationCap className="w-6 h-6" />
            </div>
            <div>
              <h1 className="text-lg font-extrabold text-ink-900">
                {tx({ vi: 'Không tìm thấy trang giảng viên', en: 'Instructor profile not found', zh: '未找到该教师主页' })}
              </h1>
              <p className="text-xs text-ink-500 mt-1.5">
                {notFoundError ||
                  tx({
                    vi: `Tài khoản "/gv/${normalizedUsername}" chưa đăng ký trên hệ thống.`,
                    en: `Account "/gv/${normalizedUsername}" is not registered on the platform.`,
                    zh: `账号 “/gv/${normalizedUsername}” 尚未在平台注册。`,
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
                to="/admin"
                className="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold"
              >
                {tx({ vi: 'Đăng ký Giảng viên', en: 'Register as Instructor', zh: '注册教师账号' })}
              </Link>
            </div>
          </div>
        ) : (
          <>
            {/* Profile Hero Card */}
            <section className="bg-white rounded-2xl border border-slate-200 border-t-4 border-t-support-600 shadow-card p-5 sm:p-6">
              <div className="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                <div className="flex items-center gap-4 min-w-0">
                  {data.profile.avatarUrl ? (
                    <img
                      src={data.profile.avatarUrl}
                      alt={data.profile.fullName}
                      className="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border border-slate-200 shadow-sm shrink-0"
                    />
                  ) : (
                    <div className="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-support-600 to-brand-600 text-white text-xl sm:text-2xl font-extrabold flex items-center justify-center shadow-sm shrink-0">
                      {getInitials(data.profile.fullName)}
                    </div>
                  )}
                  <div className="min-w-0 space-y-1">
                    <div className="flex flex-wrap items-center gap-2">
                      <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-support-50 border border-support-100 text-support-700 text-[11px] font-bold uppercase tracking-wider">
                        <ShieldCheck className="w-3 h-3" />
                        {data.profile.role === 'DEMO'
                          ? tx({ vi: 'Giảng viên Demo', en: 'Demo Instructor', zh: '演示教师' })
                          : tx({ vi: 'Giảng viên Chính thức', en: 'Verified Instructor', zh: '认证教师' })}
                      </span>
                      <span className="text-xs font-mono font-semibold text-ink-500">
                        @{data.profile.username}
                      </span>
                    </div>
                    <h1 className="text-xl sm:text-2xl font-extrabold tracking-tight text-ink-900 truncate">
                      {data.profile.fullName}
                    </h1>
                    <div className="flex flex-wrap items-center gap-2 pt-0.5">
                      <button
                        type="button"
                        onClick={handleCopyUrl}
                        className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-[11px] font-semibold text-ink-700 transition"
                      >
                        {copied ? <Check className="w-3.5 h-3.5 text-emerald-600" /> : <Copy className="w-3.5 h-3.5 text-brand-600" />}
                        <span className="font-mono">/gv/{data.profile.username}</span>
                        <span>
                          {copied
                            ? tx({ vi: 'Đã sao chép', en: 'Copied', zh: '已复制' })
                            : tx({ vi: 'Chép link', en: 'Copy link', zh: '复制链接' })}
                        </span>
                      </button>
                      {data.profile.isOwner && (
                        <Link
                          to="/admin"
                          className="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-[11px] font-bold transition"
                        >
                          <Lock className="w-3 h-3" />
                          {tx({ vi: 'Quản lý khóa học & đề thi', en: 'Manage Courses & Exams', zh: '管理课程与试卷' })}
                        </Link>
                      )}
                    </div>
                  </div>
                </div>

                {/* Stats Strip */}
                <div className="grid grid-cols-3 gap-2.5 sm:gap-3 shrink-0 tabular-nums">
                  <div className="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                    <div className="text-xl font-extrabold text-brand-700">{data.stats.publishedCourses}</div>
                    <div className="text-[11px] font-semibold text-ink-500 mt-0.5">
                      {tx({ vi: 'Khóa LMS mở', en: 'LMS Courses', zh: 'LMS 课程' })}
                    </div>
                  </div>
                  <div className="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                    <div className="text-xl font-extrabold text-support-700">{data.stats.totalEnrolledStudents}</div>
                    <div className="text-[11px] font-semibold text-ink-500 mt-0.5">
                      {tx({ vi: 'Sinh viên theo học', en: 'Students', zh: '在读学生' })}
                    </div>
                  </div>
                  <div className="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                    <div className="text-xl font-extrabold text-ink-900">{data.stats.totalCourses}</div>
                    <div className="text-[11px] font-semibold text-ink-500 mt-0.5">
                      {tx({ vi: 'Học phần giảng dạy', en: 'Subjects', zh: '任教课程' })}
                    </div>
                  </div>
                </div>
              </div>
            </section>

            {/* Published LMS Courses */}
            <section className="bg-white rounded-2xl border border-slate-200/90 shadow-soft p-5 sm:p-6 space-y-4">
              <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                  <h2 className="text-base sm:text-lg font-extrabold text-ink-900">
                    {tx({
                      vi: `Khóa học LMS của ${data.profile.fullName}`,
                      en: `LMS Courses by ${data.profile.fullName}`,
                      zh: `${data.profile.fullName} 的 LMS 课程`,
                    })}
                  </h2>
                  <p className="text-xs text-ink-500 mt-0.5">
                    {tx({
                      vi: 'Chọn khóa học để xem nội dung bài giảng, ôn tập và ghi danh trực tiếp.',
                      en: 'Select a course to explore lessons, review materials, and enroll directly.',
                      zh: '选择课程以查看讲义内容、复习资料并直接报名学习。',
                    })}
                  </p>
                </div>
                {data.courses.length > 0 && (
                  <div className="relative w-full sm:w-64">
                    <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input
                      type="text"
                      value={search}
                      onChange={(e) => setSearch(e.target.value)}
                      placeholder={tx({ vi: 'Tìm khóa học...', en: 'Search courses...', zh: '搜索课程...' })}
                      className="w-full pl-8 pr-3 py-2 rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white text-xs outline-none focus:ring-2 focus:ring-brand-500/25 focus:border-brand-500"
                    />
                  </div>
                )}
              </div>

              {filteredCourses.length === 0 ? (
                <div className="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-8 text-center text-xs text-ink-500">
                  {tx({
                    vi: 'Giảng viên chưa xuất bản khóa học LMS công khai nào.',
                    en: 'No published LMS courses available yet.',
                    zh: '该教师暂未发布公开的 LMS 课程。',
                  })}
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
                            {course.semester && (
                              <span className="text-[11px] font-semibold text-white/90 truncate">
                                {course.semester}
                              </span>
                            )}
                          </div>
                          <div className="p-4 space-y-2">
                            <h3 className="text-sm font-extrabold text-ink-900 leading-snug line-clamp-2">
                              {course.title}
                            </h3>
                            {course.description && (
                              <p className="text-xs text-ink-600 line-clamp-2 leading-relaxed">
                                {course.description}
                              </p>
                            )}
                            <div className="flex flex-wrap items-center gap-3 pt-1 text-[11px] font-semibold text-ink-500 tabular-nums">
                              <span className="inline-flex items-center gap-1">
                                <Layers className="w-3.5 h-3.5 text-brand-600" />
                                {course.itemCount} {tx({ vi: 'mục học', en: 'items', zh: '项内容' })}
                              </span>
                              <span className="inline-flex items-center gap-1">
                                <Users className="w-3.5 h-3.5 text-support-600" />
                                {course.enrolledCount} {tx({ vi: 'SV', en: 'students', zh: '名学生' })}
                              </span>
                              {course.avgRating !== null && course.totalReviews > 0 && (
                                <span className="inline-flex items-center gap-1 text-amber-600">
                                  <Star className="w-3.5 h-3.5 fill-amber-400 text-amber-400" />
                                  {course.avgRating.toFixed(1)} ({course.totalReviews})
                                </span>
                              )}
                            </div>
                          </div>
                        </div>
                        <div className="px-4 pb-4 pt-1">
                          <Link
                            to={`/lms/${encodeURIComponent(course.joinCode)}`}
                            className="w-full py-2 px-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition"
                          >
                            <span>{tx({ vi: 'Xem & Ghi danh khóa học', en: 'View & Enroll', zh: '查看并报名课程' })}</span>
                            <ArrowRight className="w-3.5 h-3.5" />
                          </Link>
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
      <ContentLicenseFooter />
    </div>
  );
};

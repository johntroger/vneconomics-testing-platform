import React, { useEffect, useState } from 'react';
import { ContentLicenseFooter } from '../common/ContentLicenseNotice';
import { Link } from 'react-router-dom';
import {
  ArrowLeft,
  BookOpen,
  CheckCircle2,
  GraduationCap,
  Loader2,
  Sparkles,
  Users,
} from 'lucide-react';
import { GoogleSignInButton } from '../admin/GoogleSignInButton';
import { LanguageSwitcher } from '../common/LanguageSwitcher';
import { useLmsTranslations } from '../../hooks/useLmsTranslations';
import { useTranslation } from '../../i18n';
import {
  fetchLmsStudentAuthConfig,
  loginAsDemoStudent,
  lookupLmsClassByCode,
  studentGoogleLogin,
  studentLogin,
  studentRegister,
} from '../../services/lmsApi';
import { LMS_COVER_THEMES, type LmsClass, type LmsStudentUser } from '../../types/lms';
import { localizeLmsText } from '../../utils/lmsLocalize';

interface LmsStudentAuthGateProps {
  pendingJoinCode?: string;
  onAuthenticated: (student: LmsStudentUser) => void;
}

export const LmsStudentAuthGate: React.FC<LmsStudentAuthGateProps> = ({
  pendingJoinCode,
  onAuthenticated,
}) => {
  const { tx } = useTranslation();
  const courseDict = useLmsTranslations();
  const [mode, setMode] = useState<'LOGIN' | 'REGISTER'>('LOGIN');
  const [googleClientId, setGoogleClientId] = useState('');
  const [previewClass, setPreviewClass] = useState<(LmsClass & { studentsCount?: number }) | null>(null);

  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [fullName, setFullName] = useState('');
  const [studentCode, setStudentCode] = useState('');
  const [className, setClassName] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState('');

  useEffect(() => {
    void fetchLmsStudentAuthConfig().then((cfg) => setGoogleClientId(cfg.googleClientId));
  }, []);

  useEffect(() => {
    if (!pendingJoinCode) return;
    void lookupLmsClassByCode(pendingJoinCode).then((res) => {
      if (res.ok) setPreviewClass(res.lmsClass);
    });
  }, [pendingJoinCode]);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    setSubmitting(true);
    if (mode === 'LOGIN') {
      const res = await studentLogin({ email, password });
      setSubmitting(false);
      if (res.ok) {
        onAuthenticated(res.student);
      } else {
        setError(res.error);
      }
    } else {
      const res = await studentRegister({
        fullName,
        studentCode,
        className,
        email,
        password,
      });
      setSubmitting(false);
      if (res.ok) {
        onAuthenticated(res.student);
      } else {
        setError(res.error);
      }
    }
  };

  const handleGoogleCredential = async (credential: string) => {
    setError('');
    setSubmitting(true);
    const res = await studentGoogleLogin(credential);
    setSubmitting(false);
    if (res.ok) {
      onAuthenticated(res.student);
    } else {
      setError(res.error);
    }
  };

  const theme = previewClass
    ? LMS_COVER_THEMES[previewClass.coverTheme] || LMS_COVER_THEMES['ocean-indigo']
    : null;

  return (
    <div className="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50/60 to-cyan-50/50 flex flex-col">
      <header className="px-4 sm:px-8 py-4 flex items-center justify-between gap-3">
        <Link
          to="/"
          className="inline-flex items-center gap-2 text-xs font-bold text-ink-700 hover:text-indigo-700 bg-white/90 px-3 py-2 rounded-xl border border-slate-200 shadow-xs"
        >
          <ArrowLeft className="w-3.5 h-3.5" />
          {tx({ vi: 'Về trang chủ', en: 'Back Home', zh: '返回首页' })}
        </Link>
        <div className="flex items-center gap-2">
          <LanguageSwitcher />
          <Link
            to="/admin?tab=LMS"
            className="text-xs font-bold px-3 py-2 rounded-xl bg-slate-900 text-white hover:bg-slate-800"
          >
            {tx({ vi: 'Cổng Giảng viên', en: 'Instructor Portal', zh: '教师端' })}
          </Link>
        </div>
      </header>

      <main className="flex-1 flex items-center justify-center p-4 sm:p-6">
        <div className="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
          {/* Left editorial intro */}
          <div className="lg:col-span-6 space-y-5">
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-100 text-indigo-800 text-xs font-extrabold">
              <GraduationCap className="w-4 h-4" />
              VNEconomics LMS
            </div>
            <h1 className="text-3xl sm:text-4xl font-extrabold text-ink-900 tracking-tight leading-tight">
              {tx({
                vi: 'Không gian Ôn tập & Học liệu dành riêng cho Sinh viên',
                en: 'Dedicated Study & Review Portal for Students',
                zh: '专为学生打造的复习与学习资料门户',
              })}
            </h1>
            <p className="text-sm text-ink-600 leading-relaxed">
              {tx({
                vi: 'Đăng nhập tài khoản sinh viên để lưu tiến độ học tập, tải slide/PDF, luyện Quiz trắc nghiệm chấm ngay, lật Flashcard và quản lý Sổ câu làm sai cá nhân.',
                en: 'Sign in to save your study progress, download lecture PDFs, practice auto-graded quizzes, flip flashcards, and review your personal wrong-answer notebook.',
                zh: '登录学生账号即可保存学习进度、下载课件 PDF、完成即时批改测验、使用记忆闪卡并查看个人错题本。',
              })}
            </p>

            {previewClass && theme && (
              <div className={`p-4 rounded-2xl bg-gradient-to-r ${theme.gradient} text-white shadow-md space-y-1.5`}>
                <div className="text-[10px] font-bold uppercase tracking-wider text-white/80">
                  {tx({ vi: 'Bạn đang được mời tham gia lớp', en: 'You are invited to join', zh: '您受邀加入班级' })}
                </div>
                <div className="text-lg font-extrabold">{localizeLmsText(previewClass.title, courseDict)}</div>
                <div className="flex items-center gap-3 text-xs text-white/90">
                  <span className="font-mono font-bold px-2 py-0.5 rounded bg-white/20">
                    {previewClass.joinCode}
                  </span>
                  {typeof previewClass.studentsCount === 'number' && (
                    <span className="inline-flex items-center gap-1">
                      <Users className="w-3.5 h-3.5" />
                      {previewClass.studentsCount} {tx({ vi: 'sinh viên', en: 'students', zh: '名学生' })}
                    </span>
                  )}
                </div>
              </div>
            )}

            <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
              {[
                {
                  Icon: BookOpen,
                  title: tx({ vi: 'Tài liệu theo Chương', en: 'Modular Notes', zh: '分章节资料' }),
                  desc: tx({ vi: 'PDF, Video, KaTeX', en: 'PDF, Video, Math', zh: 'PDF、视频、公式' }),
                },
                {
                  Icon: CheckCircle2,
                  title: tx({ vi: 'Quiz & Flashcard', en: 'Quiz & Cards', zh: '测验与闪卡' }),
                  desc: tx({ vi: 'Chấm điểm tức thì', en: 'Instant feedback', zh: '即时批改解析' }),
                },
                {
                  Icon: Sparkles,
                  title: tx({ vi: 'Sổ câu làm sai', en: 'Wrong Notebook', zh: '个人错题本' }),
                  desc: tx({ vi: 'Ôn lại chỗ yếu', en: 'Target weak spots', zh: '精准查漏补缺' }),
                },
              ].map(({ Icon, title, desc }) => (
                <div key={title} className="p-3.5 rounded-2xl bg-white/85 border border-slate-200/80 shadow-xs">
                  <Icon className="w-5 h-5 text-indigo-600 mb-1.5" />
                  <div className="text-xs font-extrabold text-ink-900">{title}</div>
                  <div className="text-[11px] text-ink-500 mt-0.5">{desc}</div>
                </div>
              ))}
            </div>
          </div>

          {/* Right auth card */}
          <div className="lg:col-span-6">
            <div className="bg-white rounded-3xl border border-slate-200 shadow-xl p-6 sm:p-7 space-y-5">
              <div className="grid grid-cols-2 p-1 rounded-xl bg-slate-100">
                <button
                  type="button"
                  onClick={() => {
                    setMode('LOGIN');
                    setError('');
                  }}
                  className={`py-2 rounded-lg text-xs font-extrabold transition ${
                    mode === 'LOGIN' ? 'bg-white text-indigo-700 shadow-xs' : 'text-ink-500'
                  }`}
                >
                  {tx({ vi: 'Đăng nhập Sinh viên', en: 'Student Sign In', zh: '学生登录' })}
                </button>
                <button
                  type="button"
                  onClick={() => {
                    setMode('REGISTER');
                    setError('');
                  }}
                  className={`py-2 rounded-lg text-xs font-extrabold transition ${
                    mode === 'REGISTER' ? 'bg-white text-indigo-700 shadow-xs' : 'text-ink-500'
                  }`}
                >
                  {tx({ vi: 'Tạo tài khoản mới', en: 'Create Account', zh: '注册新账号' })}
                </button>
              </div>

              {error && (
                <div className="px-3.5 py-2.5 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700">
                  {error}
                </div>
              )}

              <form onSubmit={handleSubmit} className="space-y-3.5">
                {mode === 'REGISTER' && (
                  <>
                    <div className="space-y-1">
                      <label className="text-xs font-bold text-ink-700">
                        {tx({ vi: 'Họ và tên *', en: 'Full Name *', zh: '姓名 *' })}
                      </label>
                      <input
                        type="text"
                        required
                        value={fullName}
                        onChange={(e) => setFullName(e.target.value)}
                        placeholder={tx({ vi: 'Nguyễn Văn A', en: 'Jane Doe', zh: '张明' })}
                        className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                      />
                    </div>
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                      <div className="space-y-1">
                        <label className="text-xs font-bold text-ink-700">
                          {tx({ vi: 'MSSV *', en: 'Student ID *', zh: '学号 *' })}
                        </label>
                        <input
                          type="text"
                          required
                          value={studentCode}
                          onChange={(e) => setStudentCode(e.target.value)}
                          placeholder="22001234"
                          className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        />
                      </div>
                      <div className="space-y-1">
                        <label className="text-xs font-bold text-ink-700">
                          {tx({ vi: 'Lớp (không bắt buộc)', en: 'Class (optional)', zh: '班级（选填）' })}
                        </label>
                        <input
                          type="text"
                          value={className}
                          onChange={(e) => setClassName(e.target.value)}
                          placeholder="K26-ECO1"
                          className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        />
                      </div>
                    </div>
                  </>
                )}

                <div className="space-y-1.5">
                  <label className="text-xs font-bold text-ink-700">
                    {tx({ vi: 'Email / Gmail *', en: 'Email / Gmail *', zh: '电子邮箱 / Gmail *' })}
                  </label>
                  <input
                    type="email"
                    required
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    placeholder="sinhvien@gmail.com"
                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                  />
                  {mode === 'REGISTER' && (
                    <div className="flex flex-wrap gap-1.5 pt-0.5">
                      {['@gmail.com', '@nttu.edu.vn', '@icloud.com'].map((domain) => (
                        <button
                          key={domain}
                          type="button"
                          onClick={() => {
                            const local = email.split('@')[0]?.trim() || '';
                            setEmail(local ? `${local}${domain}` : domain);
                          }}
                          className="px-2 py-0.5 rounded-md bg-slate-100 hover:bg-indigo-50 hover:text-indigo-700 text-[11px] font-semibold text-ink-600 transition"
                        >
                          {domain}
                        </button>
                      ))}
                    </div>
                  )}
                </div>

                <div className="space-y-1">
                  <label className="text-xs font-bold text-ink-700">
                    {tx({ vi: 'Mật khẩu *', en: 'Password *', zh: '密码 *' })}
                  </label>
                  <input
                    type="password"
                    required
                    minLength={6}
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    placeholder="••••••••"
                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                  />
                </div>

                <button
                  type="submit"
                  disabled={submitting}
                  className="w-full py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white text-sm font-extrabold flex items-center justify-center gap-2 shadow-sm disabled:opacity-60"
                >
                  {submitting && <Loader2 className="w-4 h-4 animate-spin" />}
                  {mode === 'LOGIN'
                    ? tx({ vi: 'Đăng nhập vào LMS', en: 'Sign In to LMS', zh: '登录 LMS' })
                    : tx({ vi: 'Đăng ký & Bắt đầu học', en: 'Register & Start Learning', zh: '注册并开始学习' })}
                </button>
              </form>

              <div className="space-y-2">
                <div className="relative text-center">
                  <span className="px-2 bg-white text-[11px] text-ink-400 font-semibold relative z-10">
                    {mode === 'REGISTER'
                      ? tx({ vi: 'hoặc đăng ký nhanh bằng Gmail', en: 'or register with Google / Gmail', zh: '或使用 Gmail 快速注册' })
                      : tx({ vi: 'hoặc đăng nhập bằng Gmail', en: 'or sign in with Google / Gmail', zh: '或使用 Gmail 登录' })}
                  </span>
                  <div className="border-t border-slate-200 absolute inset-x-0 top-1/2" />
                </div>
                <GoogleSignInButton
                  googleClientId={googleClientId}
                  disabled={submitting}
                  onCredential={handleGoogleCredential}
                />
              </div>

              <div className="pt-2 border-t border-slate-100">
                <button
                  type="button"
                  onClick={() => onAuthenticated(loginAsDemoStudent())}
                  className="w-full py-2.5 rounded-xl border border-indigo-200 bg-indigo-50/70 hover:bg-indigo-100 text-indigo-800 text-xs font-extrabold transition"
                >
                  ✨{' '}
                  {tx({
                    vi: 'Vào học thử với tài khoản Sinh viên Demo (Lớp mẫu VNE101)',
                    en: 'Try Instantly as Demo Student (Sample Class VNE101)',
                    zh: '使用演示学生账号立即体验（示例班 VNE101）',
                  })}
                </button>
              </div>
            </div>
          </div>
        </div>
      </main>
      <ContentLicenseFooter />
    </div>
  );
};

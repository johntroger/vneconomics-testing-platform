import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import { BookOpen } from 'lucide-react';
import { GoogleSignInButton } from '../../components/admin/GoogleSignInButton';
import { CaptchaField } from '../../components/common/CaptchaField';
import { LanguageSwitcher } from '../../components/common/LanguageSwitcher';
import { useTranslation } from '../../i18n';
import type { AuthActionResult } from '../exam/examTypes';

interface AdminAuthGateProps {
  googleClientId: string;
  initialError?: string;
  externalLoading?: boolean;
  onAdminLogin: (passcode: string, captchaToken?: string, captchaAnswer?: string) => Promise<boolean>;
  onInstructorLogin: (
    email: string,
    password: string,
    captchaToken?: string,
    captchaAnswer?: string,
  ) => Promise<AuthActionResult>;
  onInstructorRegister: (
    fullName: string,
    email: string,
    password: string,
    captchaToken?: string,
    captchaAnswer?: string,
  ) => Promise<AuthActionResult>;
  onInstructorGoogleLogin: (credential: string) => Promise<AuthActionResult>;
}

export const AdminAuthGate: React.FC<AdminAuthGateProps> = ({
  googleClientId,
  initialError = '',
  externalLoading = false,
  onAdminLogin,
  onInstructorLogin,
  onInstructorRegister,
  onInstructorGoogleLogin,
}) => {
  const { tx } = useTranslation();
  const [authTab, setAuthTab] = useState<'LOGIN' | 'REGISTER'>('LOGIN');
  const [authFullName, setAuthFullName] = useState('');
  const [authEmail, setAuthEmail] = useState('');
  const [authPassword, setAuthPassword] = useState('');
  const [showPasscodeBox, setShowPasscodeBox] = useState(false);
  const [passcode, setPasscode] = useState('');
  const [authError, setAuthError] = useState(initialError);
  const [authLoading, setAuthLoading] = useState(false);
  const [captchaToken, setCaptchaToken] = useState('');
  const [captchaAnswer, setCaptchaAnswer] = useState('');
  const [captchaRefreshKey, setCaptchaRefreshKey] = useState(0);

  const busy = authLoading || externalLoading;
  const displayError = authError || initialError;

  const handleEmailAuth = async (e: React.FormEvent) => {
    e.preventDefault();
    setAuthError('');
    setAuthLoading(true);
    const res =
      authTab === 'REGISTER'
        ? await onInstructorRegister(
            authFullName,
            authEmail,
            authPassword,
            captchaToken,
            captchaAnswer,
          )
        : await onInstructorLogin(authEmail, authPassword, captchaToken, captchaAnswer);
    setAuthLoading(false);
    if (!res.ok) {
      setAuthError(
        res.error ??
          tx({
            vi: 'Không thể xác thực tài khoản giảng viên.',
            en: 'Unable to authenticate instructor account.',
            zh: '无法验证教师账号。',
          }),
      );
      setCaptchaRefreshKey((k) => k + 1);
    }
  };

  const handleGoogleCredential = async (credential: string) => {
    setAuthError('');
    setAuthLoading(true);
    const res = await onInstructorGoogleLogin(credential);
    setAuthLoading(false);
    if (!res.ok) {
      setAuthError(
        res.error ??
          tx({
            vi: 'Đăng nhập Google thất bại.',
            en: 'Google Sign-In failed.',
            zh: 'Google 登录失败。',
          }),
      );
    }
  };

  const handleAuth = async (e: React.FormEvent) => {
    e.preventDefault();
    setAuthError('');
    setAuthLoading(true);
    const ok = await onAdminLogin(passcode, captchaToken, captchaAnswer);
    setAuthLoading(false);
    if (!ok) {
      setAuthError(
        tx({
          vi: 'Mã khóa hoặc CAPTCHA chưa đúng. Mã Giảng viên Demo công khai: vne2026',
          en: 'Invalid passcode or CAPTCHA. Public Demo Instructor code: vne2026',
          zh: '密钥或验证码不正确。公开演示教师密钥：vne2026',
        }),
      );
      setCaptchaRefreshKey((k) => k + 1);
    }
  };

  const handleDemoLogin = async () => {
    setAuthError('');
    setAuthLoading(true);
    const ok = await onAdminLogin('vne2026');
    setAuthLoading(false);
    if (!ok) {
      setAuthError(
        tx({
          vi: 'Không thể kết nối đăng nhập Giảng viên Demo (vne2026).',
          en: 'Unable to connect Demo Instructor login (vne2026).',
          zh: '无法连接演示教师登录（vne2026）。',
        }),
      );
    }
  };

  return (
    <div className="min-h-screen bg-gradient-to-b from-slate-50 via-surface-100 to-slate-100 flex items-center justify-center p-4 sm:p-6 lg:p-8">
      <div className="w-full max-w-md lg:max-w-4xl bg-white rounded-3xl border border-slate-200 shadow-card overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        {/* Left Panel: Brand, Context, Demo & Quick Links */}
        <div className="lg:col-span-5 bg-gradient-to-br from-slate-50 via-brand-50/40 to-support-50/50 border-b lg:border-b-0 lg:border-r border-slate-200 p-6 sm:p-7 flex flex-col justify-between gap-5">
          <div className="space-y-4">
            <div className="flex items-start justify-between gap-2">
              <div className="flex items-center gap-3 min-w-0">
                <div className="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center p-1.5 shadow-sm shrink-0 overflow-hidden">
                  <img src="/logo.png" alt="VNEconomics Logo" className="w-full h-full object-contain" />
                </div>
                <div className="min-w-0">
                  <h1 className="text-lg font-extrabold text-ink-900 leading-tight truncate">
                    {tx({ vi: 'Cổng Giảng viên', en: 'Instructor Portal', zh: '教师管理端' })}
                  </h1>
                  <p className="text-[11px] font-mono text-ink-500">/admin</p>
                </div>
              </div>
              <div className="lg:hidden shrink-0">
                <LanguageSwitcher variant="compact" />
              </div>
            </div>
            <p className="text-xs text-ink-600 leading-relaxed">
              {tx({
                vi: 'Đăng ký hoặc đăng nhập tài khoản giảng viên để tạo đề thi ma trận, quản lý ngân hàng câu hỏi, giám sát phòng thi trực tuyến & chấm điểm tự động.',
                en: 'Sign in or register an instructor account to build matrix exams, manage question banks, monitor live rooms, and automate grading.',
                zh: '登录或注册教师账号，用于矩阵组卷、题库管理、在线实时监考及自动评分。',
              })}
            </p>

            {/* 1-Tap Public Demo Instructor Box */}
            <div className="rounded-2xl border border-amber-200 bg-amber-50/90 p-3.5 space-y-2.5">
              <div>
                <p className="text-xs font-extrabold text-amber-900">
                  {tx({
                    vi: 'Chỉ muốn xem thử? Dùng Tài khoản Demo (vne2026)',
                    en: 'Just exploring? Try Demo Instructor (vne2026)',
                    zh: '仅想体验？使用演示教师账号 (vne2026)',
                  })}
                </p>
                <p className="text-[11px] text-amber-800 mt-1 leading-relaxed">
                  {tx({
                    vi: 'Chế độ Demo chỉ cho phép trải nghiệm 3 phòng mẫu (101202, 202303, 303404) và không được tạo đề thi chính thức mới.',
                    en: 'Demo mode lets you explore 3 sample rooms (101202, 202303, 303404) without creating live production exams.',
                    zh: '演示模式仅可体验 3 个示例考场（101202、202303、303404），不支持新建正式考试。',
                  })}
                </p>
              </div>
              <button
                type="button"
                disabled={busy}
                onClick={() => void handleDemoLogin()}
                className="w-full h-9 rounded-xl bg-amber-600 hover:bg-amber-700 disabled:opacity-60 text-white text-xs font-bold shadow-xs transition"
              >
                {tx({
                  vi: 'Vào trải nghiệm Chế độ Demo (vne2026)',
                  en: 'Enter Demo Mode (vne2026)',
                  zh: '进入演示模式 (vne2026)',
                })}
              </button>
            </div>
          </div>

          <div className="space-y-2.5 pt-2 border-t border-slate-200/80">
            <div className="flex items-center justify-between text-xs gap-2 flex-wrap">
              <Link to="/" className="font-semibold text-brand-600 hover:underline">
                {tx({
                  vi: '← Cổng thi Sinh viên',
                  en: '← Student Exam Portal',
                  zh: '← 返回学生考试入口',
                })}
              </Link>
              <Link
                to="/huong-dan"
                className="font-semibold text-support-700 hover:underline inline-flex items-center gap-1"
              >
                <BookOpen className="w-3.5 h-3.5" />
                {tx({
                  vi: 'Xem Hướng dẫn GV',
                  en: 'Instructor Guide',
                  zh: '查看教师指南',
                })}
              </Link>
              <button
                type="button"
                onClick={() => setShowPasscodeBox((prev) => !prev)}
                className="font-semibold text-ink-500 hover:text-ink-800"
              >
                {showPasscodeBox
                  ? tx({ vi: 'Ẩn mã khóa riêng', en: 'Hide admin passcode', zh: '隐藏管理密钥' })
                  : tx({ vi: 'Dùng mã khóa quản trị', en: 'Use admin passcode', zh: '使用管理密钥' })}
              </button>
            </div>

            {showPasscodeBox && (
              <form onSubmit={handleAuth} className="space-y-2 pt-1">
                <div className="flex gap-2">
                  <input
                    type="password"
                    autoComplete="current-password"
                    value={passcode}
                    onChange={(e) => setPasscode(e.target.value)}
                    placeholder={tx({
                      vi: 'Nhập mã khóa...',
                      en: 'Enter passcode...',
                      zh: '输入管理密钥...',
                    })}
                    className="flex-1 h-9 px-3 rounded-lg border border-slate-300 bg-white text-xs font-mono"
                  />
                  <button
                    type="submit"
                    disabled={busy}
                    className="h-9 px-3 rounded-lg bg-slate-800 text-white text-xs font-bold"
                  >
                    {tx({ vi: 'Vào', en: 'Go', zh: '进入' })}
                  </button>
                </div>
                {passcode.trim() !== 'vne2026' && (
                  <CaptchaField
                    answer={captchaAnswer}
                    onAnswerChange={setCaptchaAnswer}
                    onTokenChange={setCaptchaToken}
                    refreshKey={captchaRefreshKey}
                    disabled={busy}
                  />
                )}
              </form>
            )}
          </div>
        </div>

        {/* Right Panel: Official Instructor Login / Register Form */}
        <div className="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-center space-y-4">
          <div className="hidden lg:flex justify-end">
            <LanguageSwitcher variant="compact" />
          </div>
          {/* Official Instructor Auth Tabs */}
          <div className="grid grid-cols-2 p-1 bg-slate-100 rounded-xl text-xs font-bold">
            <button
              type="button"
              onClick={() => {
                setAuthTab('LOGIN');
                setAuthError('');
              }}
              className={`py-2.5 rounded-lg transition ${
                authTab === 'LOGIN'
                  ? 'bg-white text-brand-700 shadow-2xs'
                  : 'text-ink-600 hover:text-ink-900'
              }`}
            >
              {tx({
                vi: 'Đăng nhập Giảng viên',
                en: 'Instructor Sign In',
                zh: '教师登录',
              })}
            </button>
            <button
              type="button"
              onClick={() => {
                setAuthTab('REGISTER');
                setAuthError('');
              }}
              className={`py-2.5 rounded-lg transition ${
                authTab === 'REGISTER'
                  ? 'bg-white text-brand-700 shadow-2xs'
                  : 'text-ink-600 hover:text-ink-900'
              }`}
            >
              {tx({
                vi: 'Đăng ký tài khoản mới',
                en: 'Register New Account',
                zh: '注册新账号',
              })}
            </button>
          </div>

          {/* Google Sign-In */}
          <GoogleSignInButton
            googleClientId={googleClientId}
            disabled={busy}
            onCredential={handleGoogleCredential}
          />

          <div className="flex items-center gap-2 text-[11px] text-ink-400">
            <div className="h-px bg-slate-200 flex-1" />
            <span>
              {tx({
                vi: 'Hoặc dùng Email & Mật khẩu',
                en: 'Or use Email & Password',
                zh: '或使用邮箱与密码',
              })}
            </span>
            <div className="h-px bg-slate-200 flex-1" />
          </div>

          <form onSubmit={handleEmailAuth} className="space-y-3">
            {authTab === 'REGISTER' && (
              <input
                type="text"
                required
                autoComplete="name"
                value={authFullName}
                onChange={(e) => setAuthFullName(e.target.value)}
                placeholder={tx({
                  vi: 'Họ và tên giảng viên (VD: TS. Nguyễn Văn A)',
                  en: 'Instructor full name (e.g. Dr. Alex Nguyen)',
                  zh: '教师姓名（例如：张教授）',
                })}
                className="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"
              />
            )}
            <input
              type="email"
              required
              autoComplete="username"
              spellCheck={false}
              value={authEmail}
              onChange={(e) => setAuthEmail(e.target.value)}
              placeholder={tx({
                vi: 'Email giảng viên (@vneconomics.com, @gmail.com...)',
                en: 'Instructor email (@vneconomics.com, @gmail.com...)',
                zh: '教师邮箱（@vneconomics.com, @gmail.com...）',
              })}
              className="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"
            />
            <input
              type="password"
              required
              minLength={6}
              autoComplete={authTab === 'REGISTER' ? 'new-password' : 'current-password'}
              value={authPassword}
              onChange={(e) => setAuthPassword(e.target.value)}
              placeholder={tx({
                vi: 'Mật khẩu (tối thiểu 6 ký tự)',
                en: 'Password (at least 6 characters)',
                zh: '密码（至少 6 位字符）',
              })}
              className="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"
            />
            <CaptchaField
              answer={captchaAnswer}
              onAnswerChange={setCaptchaAnswer}
              onTokenChange={setCaptchaToken}
              refreshKey={captchaRefreshKey}
              disabled={busy}
            />
            {displayError && (
              <p className="text-xs text-rose-600 font-semibold">{displayError}</p>
            )}
            <button
              type="submit"
              disabled={busy}
              className="w-full h-11 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white text-xs font-bold shadow-sm transition"
            >
              {busy
                ? tx({ vi: 'Đang xử lý...', en: 'Processing...', zh: '正在处理...' })
                : authTab === 'REGISTER'
                  ? tx({
                      vi: 'Đăng ký & Vào tạo đề chính thức',
                      en: 'Register & Start Authoring',
                      zh: '注册并进入正式出题',
                    })
                  : tx({
                      vi: 'Đăng nhập Giảng viên',
                      en: 'Sign In as Instructor',
                      zh: '教师登录',
                    })}
            </button>
          </form>
        </div>
      </div>
    </div>
  );
};

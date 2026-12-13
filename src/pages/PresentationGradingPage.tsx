import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import {
  ArrowLeft,
  Check,
  Copy,
  ExternalLink,
  LogOut,
  Presentation,
  ShieldCheck,
} from 'lucide-react';
import { useExamPlatform } from '../context/ExamContext';
import { PeerReviewTabPanel } from '../components/admin/PeerReviewTabPanel';
import { GoogleSignInButton } from '../components/admin/GoogleSignInButton';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useTranslation } from '../i18n';

export const PresentationGradingPage: React.FC = () => {
  const { tx } = useTranslation();
  const {
    isAdminAuthenticated,
    instructorUser,
    adminLogin,
    instructorGoogleLogin,
    googleClientId,
    adminLogout,
  } = useExamPlatform();

  const [demoBusy, setDemoBusy] = useState(false);
  const [authError, setAuthError] = useState('');
  const [copiedUrl, setCopiedUrl] = useState(false);

  const pageUrl =
    typeof window !== 'undefined' ? `${window.location.origin}/cham-thuyet-trinh` : '/cham-thuyet-trinh';

  const handleQuickDemoLogin = async () => {
    setDemoBusy(true);
    setAuthError('');
    const ok = await adminLogin('vne2026');
    setDemoBusy(false);
    if (!ok) {
      setAuthError(
        tx({
          vi: 'Không thể kích hoạt chế độ Demo. Vui lòng thử đăng nhập tại /admin.',
          en: 'Could not activate Demo mode. Please try signing in at /admin.',
          zh: '无法开启演示模式，请尝试前往 /admin 登录。',
        }),
      );
    }
  };

  return (
    <div className="min-h-screen bg-surface-100 text-ink-900">
      <header className="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200 px-4 sm:px-6 py-3">
        <div className="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
          <div className="flex items-center gap-3 min-w-0">
            <Link
              to="/admin"
              className="p-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-ink-700"
              title={tx({
                vi: 'Về Bảng điều khiển Giảng viên',
                en: 'Back to Instructor Dashboard',
                zh: '返回教师控制台',
              })}
            >
              <ArrowLeft className="w-4 h-4" />
            </Link>
            <div className="min-w-0">
              <div className="flex items-center gap-2">
                <Presentation className="w-4 h-4 text-indigo-600 shrink-0" />
                <h1 className="text-sm sm:text-base font-extrabold text-ink-900 truncate">
                  {tx({
                    vi: 'Chấm Thuyết Trình Nhóm (Rubric 4)',
                    en: 'Group Presentation Grading (Rubric 4)',
                    zh: '小组汇报评分 (评分标准 4)',
                  })}
                </h1>
              </div>
              <p className="text-[11px] text-ink-500 truncate">
                {tx({ vi: 'URL riêng:', en: 'Direct URL:', zh: '专属链接：' })}{' '}
                <code className="font-mono font-bold text-indigo-700">/cham-thuyet-trinh</code>
              </p>
            </div>
          </div>

          <div className="flex flex-wrap items-center gap-2">
            <LanguageSwitcher variant="compact" />
            <button
              type="button"
              onClick={() => {
                navigator.clipboard?.writeText(pageUrl).catch(() => {});
                setCopiedUrl(true);
                window.setTimeout(() => setCopiedUrl(false), 1800);
              }}
              className="h-9 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold flex items-center gap-1.5"
            >
              {copiedUrl ? <Check className="w-3.5 h-3.5 text-emerald-600" /> : <Copy className="w-3.5 h-3.5" />}
              {copiedUrl
                ? tx({ vi: 'Đã chép link', en: 'Copied Link', zh: '已复制链接' })
                : tx({ vi: 'Copy link trang', en: 'Copy Page Link', zh: '复制页面链接' })}
            </button>

            <Link
              to="/peer"
              target="_blank"
              rel="noreferrer"
              className="h-9 px-3 rounded-xl bg-indigo-50 border border-indigo-200 hover:bg-indigo-100 text-indigo-700 text-xs font-bold flex items-center gap-1.5"
            >
              <ExternalLink className="w-3.5 h-3.5" />
              {tx({ vi: 'Cổng Sinh viên (/peer)', en: 'Student Portal (/peer)', zh: '学生入口 (/peer)' })}
            </Link>

            {isAdminAuthenticated && (
              <button
                type="button"
                onClick={adminLogout}
                className="h-9 px-3 rounded-xl border border-rose-200 text-rose-700 hover:bg-rose-50 text-xs font-bold flex items-center gap-1.5"
              >
                <LogOut className="w-3.5 h-3.5" />
                {tx({ vi: 'Đăng xuất', en: 'Sign Out', zh: '退出登录' })}
              </button>
            )}
          </div>
        </div>
      </header>

      <main className="max-w-7xl mx-auto p-4 sm:p-6">
        {isAdminAuthenticated ? (
          <div className="space-y-4">
            {instructorUser && (
              <div className="px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                <ShieldCheck className="w-4 h-4 shrink-0" />
                <span>
                  {tx({ vi: 'Đang chấm với tư cách:', en: 'Grading as:', zh: '当前评分身份：' })}{' '}
                  <strong>
                    {instructorUser.name ||
                      instructorUser.email ||
                      tx({ vi: 'Giảng viên', en: 'Instructor', zh: '教师' })}
                  </strong>
                </span>
              </div>
            )}
            <PeerReviewTabPanel />
          </div>
        ) : (
          <div className="max-w-md mx-auto mt-10 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5 text-center">
            <div className="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto">
              <Presentation className="w-6 h-6" />
            </div>
            <div className="space-y-1">
              <h2 className="text-lg font-extrabold text-ink-900">
                {tx({
                  vi: 'Đăng nhập Giảng viên để Chấm Thuyết Trình',
                  en: 'Instructor Sign In for Presentation Grading',
                  zh: '教师登录以进行汇报评分',
                })}
              </h2>
              <p className="text-xs text-ink-500">
                {tx({
                  vi: 'Truy cập trực tiếp Rubric 4 (15% / 35% / 15% / 25% / 10%), mã PIN phòng chấm và đồng bộ Sổ điểm.',
                  en: 'Direct access to Rubric 4 (15% / 35% / 15% / 25% / 10%), grading room PIN, and Gradebook sync.',
                  zh: '直接访问评分标准 4 (15% / 35% / 15% / 25% / 10%)、评分室 PIN 码及成绩册同步。',
                })}
              </p>
            </div>

            {googleClientId && (
              <div className="flex justify-center">
                <GoogleSignInButton
                  googleClientId={googleClientId}
                  onCredential={async (credential: string) => {
                    const res = await instructorGoogleLogin(credential);
                    if (!res.ok) {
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
              </div>
            )}

            <button
              type="button"
              disabled={demoBusy}
              onClick={() => void handleQuickDemoLogin()}
              className="w-full h-11 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-50 text-white text-sm font-extrabold"
            >
              {demoBusy
                ? tx({ vi: 'Đang mở chế độ Demo...', en: 'Opening Demo Mode...', zh: '正在开启演示模式...' })
                : tx({
                    vi: 'Vào nhanh Chế độ Demo (vne2026)',
                    en: 'Quick Enter Demo Mode (vne2026)',
                    zh: '快速进入演示模式 (vne2026)',
                  })}
            </button>

            <Link
              to="/admin"
              className="inline-block text-xs font-bold text-indigo-600 hover:underline"
            >
              {tx({
                vi: 'Hoặc đăng nhập đầy đủ tại /admin →',
                en: 'Or full sign-in at /admin →',
                zh: '或前往 /admin 完整登录 →',
              })}
            </Link>

            {authError && (
              <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                {authError}
              </div>
            )}
          </div>
        )}
      </main>
    </div>
  );
};

export default PresentationGradingPage;

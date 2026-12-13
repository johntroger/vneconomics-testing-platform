import React from 'react';
import { Link } from 'react-router-dom';
import {
  ArrowLeft,
  BarChart3,
  Gamepad2,
  GraduationCap,
  Lock,
  Sparkles,
} from 'lucide-react';
import { QuickPollHubPanel } from '../components/poll/QuickPollHubPanel';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useTranslation } from '../i18n';
import { getStoredAdminToken } from '../services/apiClient';

export const QuickPollHubPage: React.FC = () => {
  const { tx } = useTranslation();
  const isLoggedIn = Boolean(getStoredAdminToken());

  return (
    <div className="min-h-[100dvh] bg-surface-100 text-ink-900 flex flex-col">
      <header className="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-6 py-3.5">
        <div className="w-full lg:px-2 flex flex-wrap items-center justify-between gap-3">
          <div className="flex items-center gap-3 min-w-0">
            <Link
              to="/"
              className="w-9 h-9 rounded-xl bg-gradient-to-br from-cyan-600 to-indigo-600 text-white flex items-center justify-center shadow-sm shrink-0"
              title={tx({ vi: 'Trang chủ', en: 'Home', zh: '首页' })}
            >
              <GraduationCap className="w-5 h-5" />
            </Link>
            <div className="min-w-0">
              <h1 className="text-sm sm:text-base font-black text-ink-900 truncate flex items-center gap-1.5">
                <BarChart3 className="w-4 h-4 text-cyan-600 shrink-0" />
                {tx({
                  vi: 'VNE Quick Poll Studio — Khảo sát Tương tác Live',
                  en: 'VNE Quick Poll Studio — Live Interactive Polls',
                  zh: 'VNE 快速投票工作室 — 实时互动调查',
                })}
              </h1>
              <p className="text-[11px] text-ink-500 truncate">
                {isLoggedIn
                  ? tx({
                      vi: 'Đã đăng nhập Giảng viên • Đồng bộ slide khảo sát theo tài khoản',
                      en: 'Instructor signed in • Poll slides synced to your account',
                      zh: '教师已登录 • 投票幻灯片已与您的账号同步',
                    })
                  : tx({
                      vi: 'Tạo phòng khảo sát thật trên server & chiếu QR 2K cho lớp ngay • Không cần đăng nhập',
                      en: 'Create live poll rooms & project crisp QR codes for class • No sign-in required',
                      zh: '在服务器创建实时投票房间并投屏高清二维码 • 无需登录',
                    })}
              </p>
            </div>
          </div>

          <div className="flex flex-wrap items-center gap-2 shrink-0">
            <LanguageSwitcher variant="compact" />
            <Link
              to="/"
              className="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 flex items-center gap-1"
            >
              <ArrowLeft className="w-3.5 h-3.5" /> {tx({ vi: 'Trang chủ', en: 'Home', zh: '首页' })}
            </Link>
            <Link
              to="/kahoot"
              className="text-xs font-bold px-3 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white flex items-center gap-1.5 shadow-sm"
            >
              <Gamepad2 className="w-3.5 h-3.5" /> Kahoot Studio
            </Link>
            <Link
              to="/minigame"
              className="text-xs font-bold px-3 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white flex items-center gap-1.5 shadow-sm"
            >
              <Sparkles className="w-3.5 h-3.5" /> {tx({ vi: 'Minigame', en: 'Minigames', zh: '课堂小游戏' })}
            </Link>
            <Link
              to={isLoggedIn ? '/admin?tab=LIVE_GAME&sub=POLL' : '/admin'}
              className="text-xs font-bold px-3 py-2 rounded-xl bg-support-600 hover:bg-support-700 text-white flex items-center gap-1.5 shadow-sm"
            >
              <Lock className="w-3.5 h-3.5" />
              {isLoggedIn
                ? tx({ vi: 'Quản trị GV', en: 'Instructor Portal', zh: '教师后台' })
                : tx({ vi: 'Đăng nhập GV', en: 'Instructor Sign In', zh: '教师登录' })}
            </Link>
          </div>
        </div>
      </header>

      <main className="flex-1 w-full px-3 sm:px-6 lg:px-8 py-5">
        <div className="bg-white rounded-3xl border border-slate-200 shadow-card p-4 sm:p-6">
          <QuickPollHubPanel />
        </div>
      </main>
    </div>
  );
};

export default QuickPollHubPage;

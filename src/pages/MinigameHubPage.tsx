import React, { Suspense, lazy } from 'react';
import { Link } from 'react-router-dom';

const TeacherStageToolbar = lazy(() =>
  import('../components/common/TeacherStageToolbar').then((m) => ({
    default: m.TeacherStageToolbar,
  })),
);
import { ArrowLeft, Gamepad2, GraduationCap, Lock, Sparkles } from 'lucide-react';
import { MinigameHubPanel } from '../components/admin/MinigameHubPanel';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useExamPlatform } from '../context/ExamContext';
import { useTranslation } from '../i18n';
import { getStoredAdminToken } from '../services/apiClient';

export const MinigameHubPage: React.FC = () => {
  const { tx } = useTranslation();
  const { exams } = useExamPlatform();
  const isLoggedIn = Boolean(getStoredAdminToken());

  return (
    <div className="min-h-screen bg-surface-100 text-ink-900 flex flex-col">
      <header className="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-6 py-3.5">
        <div className="w-full lg:px-2 flex flex-wrap items-center justify-between gap-3">
          <div className="flex items-center gap-3 min-w-0">
            <Link
              to="/"
              className="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 text-white flex items-center justify-center shadow-sm shrink-0"
              title={tx({ vi: 'Trang chủ', en: 'Home', zh: '首页' })}
            >
              <GraduationCap className="w-5 h-5" />
            </Link>
            <div className="min-w-0">
              <h1 className="text-sm sm:text-base font-black text-ink-900 truncate flex items-center gap-1.5">
                <Sparkles className="w-4 h-4 text-amber-500 shrink-0" />
                {tx({
                  vi: 'VNE Minigame Hub — Gọi tên & Chia nhóm',
                  en: 'VNE Minigame Hub — Random Picker & Team Draft',
                  zh: 'VNE 课堂小游戏中心 — 随机点名与分组',
                })}
              </h1>
              <p className="text-[11px] text-ink-500 truncate">
                {isLoggedIn
                  ? tx({
                      vi: 'Đã đăng nhập Giảng viên • Có thể lấy danh sách từ Đề thi/Lớp sẵn có',
                      en: 'Instructor signed in • Load rosters directly from existing exams & classes',
                      zh: '教师已登录 • 可直接从现有试卷或班级导入学生名单',
                    })
                  : tx({
                      vi: 'Miễn phí cho mọi giảng viên & sinh viên • Không cần đăng nhập',
                      en: 'Free for all instructors & students • No sign-in required',
                      zh: '面向全体师生免费开放 • 无需登录即可使用',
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
              to={isLoggedIn ? '/admin?tab=LIVE_GAME&sub=MINIGAME' : '/admin'}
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

      <main className="flex-1 w-full px-4 sm:px-6 lg:px-8 py-6">
        <div className="bg-white rounded-3xl border border-slate-200 shadow-card p-5 sm:p-6">
          <MinigameHubPanel exams={isLoggedIn ? exams : []} isPublicPage={!isLoggedIn} />
        </div>
      </main>

      <Suspense fallback={null}>
        <TeacherStageToolbar />
      </Suspense>
    </div>
  );
};

export default MinigameHubPage;

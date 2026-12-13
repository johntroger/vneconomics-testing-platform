import React from 'react';
import { Link } from 'react-router-dom';
import {
  ArrowLeft,
  BarChart3,
  Gamepad2,
  GraduationCap,
  Lock,
  Play,
  Sparkles,
} from 'lucide-react';
import { KahootStudioPanel } from '../components/game/KahootStudioPanel';
import { LanguageSwitcher } from '../components/common/LanguageSwitcher';
import { useExamPlatform } from '../context/ExamContext';
import { useTranslation } from '../i18n';
import { getStoredAdminToken } from '../services/apiClient';

export const KahootStudioPage: React.FC = () => {
  const { tx } = useTranslation();
  const { courses, exams, questions, instructorUser, importQuestionsBulk, addCourse } =
    useExamPlatform();
  const isLoggedIn = Boolean(getStoredAdminToken());
  const isOfficial = Boolean(instructorUser && instructorUser.role === 'OFFICIAL');

  return (
    <div className="min-h-[100dvh] bg-surface-100 text-ink-900 flex flex-col">
      <header className="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-6 py-3.5">
        <div className="w-full lg:px-2 flex flex-wrap items-center justify-between gap-3">
          <div className="flex items-center gap-3 min-w-0">
            <Link
              to="/"
              className="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white flex items-center justify-center shadow-sm shrink-0"
              title={tx({ vi: 'Trang chủ', en: 'Home', zh: '首页' })}
            >
              <GraduationCap className="w-5 h-5" />
            </Link>
            <div className="min-w-0">
              <h1 className="text-sm sm:text-base font-black text-ink-900 truncate flex items-center gap-1.5">
                <Gamepad2 className="w-4 h-4 text-indigo-600 shrink-0" />
                {tx({
                  vi: 'VNE Kahoot Live Studio — Soạn câu hỏi & Mở phòng thi đua',
                  en: 'VNE Kahoot Live Studio — Author Questions & Host Live Quiz',
                  zh: 'VNE Kahoot 实时工作室 — 编写题目并开启竞赛房间',
                })}
              </h1>
              <p className="text-[11px] text-ink-500 truncate">
                {isLoggedIn
                  ? tx({
                      vi: 'Đã đăng nhập Giảng viên • Đồng bộ trực tiếp với Ngân hàng câu hỏi & Sổ Điểm Lớp',
                      en: 'Instructor signed in • Synced directly with Question Bank & Class Gradebook',
                      zh: '教师已登录 • 与题库和班级成绩册直接同步',
                    })
                  : tx({
                      vi: 'Miễn phí cho Giảng viên & Nhóm sinh viên thuyết trình • Soạn câu hỏi, dán từ Word/AI & lấy Mã PIN ngay',
                      en: 'Free for Instructors & Student Presenters • Write questions, paste from Word/AI & get a PIN instantly',
                      zh: '教师与学生汇报小组免费使用 • 编写题目、粘贴 Word/AI 内容并立即获取 PIN 码',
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
              to="/play"
              className="text-xs font-bold px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white flex items-center gap-1.5 shadow-sm"
            >
              <Play className="w-3.5 h-3.5 fill-current" />{' '}
              {tx({ vi: 'Nhập PIN Chơi (/play)', en: 'Enter PIN to Play (/play)', zh: '输入 PIN 码加入 (/play)' })}
            </Link>
            <Link
              to="/minigame"
              className="text-xs font-bold px-3 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white flex items-center gap-1.5 shadow-sm"
            >
              <Sparkles className="w-3.5 h-3.5" /> {tx({ vi: 'Minigame', en: 'Minigames', zh: '课堂小游戏' })}
            </Link>
            <Link
              to="/poll"
              className="text-xs font-bold px-3 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-teal-600 hover:from-cyan-700 hover:to-teal-700 text-white flex items-center gap-1.5 shadow-sm"
            >
              <BarChart3 className="w-3.5 h-3.5" /> {tx({ vi: 'Quick Poll', en: 'Quick Poll', zh: '快速投票' })}
            </Link>
            <Link
              to={isLoggedIn ? '/admin?tab=LIVE_GAME' : '/admin'}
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
          <KahootStudioPanel
            courses={isLoggedIn ? courses : []}
            exams={isLoggedIn ? exams : []}
            allQuestions={isLoggedIn ? questions : []}
            isOfficialInstructor={isOfficial}
            onSaveToCourseBank={
              isOfficial
                ? (courseId, _chapter, qs) => {
                    importQuestionsBulk(qs, { mode: 'APPEND', courseId });
                  }
                : undefined
            }
            onCreateCourseQuick={
              isOfficial
                ? async (code, name) =>
                    addCourse({
                      code,
                      name,
                      semester: 'HK1',
                      credits: 3,
                    })
                : undefined
            }
          />
        </div>
      </main>
    </div>
  );
};

export default KahootStudioPage;

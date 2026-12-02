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
import { useExamPlatform } from '../context/ExamContext';
import { ADMIN_TOKEN_KEY } from '../services/apiClient';

export const KahootStudioPage: React.FC = () => {
  const { courses, exams, questions, instructorUser, importQuestionsBulk, addCourse } =
    useExamPlatform();
  const isLoggedIn = Boolean(
    typeof window !== 'undefined' && sessionStorage.getItem(ADMIN_TOKEN_KEY),
  );
  const isOfficial = Boolean(instructorUser && instructorUser.role === 'OFFICIAL');

  return (
    <div className="min-h-[100dvh] bg-surface-100 text-ink-900 flex flex-col">
      <header className="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-6 py-3.5">
        <div className="w-full lg:px-2 flex flex-wrap items-center justify-between gap-3">
          <div className="flex items-center gap-3 min-w-0">
            <Link
              to="/"
              className="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white flex items-center justify-center shadow-sm shrink-0"
              title="Trang chủ"
            >
              <GraduationCap className="w-5 h-5" />
            </Link>
            <div className="min-w-0">
              <h1 className="text-sm sm:text-base font-black text-ink-900 truncate flex items-center gap-1.5">
                <Gamepad2 className="w-4 h-4 text-indigo-600 shrink-0" />
                VNE Kahoot Live Studio — Soạn câu hỏi &amp; Mở phòng thi đua
              </h1>
              <p className="text-[11px] text-ink-500 truncate">
                {isLoggedIn
                  ? 'Đã đăng nhập Giảng viên • Đồng bộ trực tiếp với Ngân hàng câu hỏi & Sổ Điểm Lớp'
                  : 'Miễn phí cho Giảng viên & Nhóm sinh viên thuyết trình • Soạn câu hỏi, dán từ Word/AI & lấy Mã PIN ngay'}
              </p>
            </div>
          </div>

          <div className="flex flex-wrap items-center gap-2 shrink-0">
            <Link
              to="/"
              className="text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 flex items-center gap-1"
            >
              <ArrowLeft className="w-3.5 h-3.5" /> Trang chủ
            </Link>
            <Link
              to="/play"
              className="text-xs font-bold px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white flex items-center gap-1.5 shadow-sm"
            >
              <Play className="w-3.5 h-3.5 fill-current" /> Nhập PIN Chơi (/play)
            </Link>
            <Link
              to="/minigame"
              className="text-xs font-bold px-3 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white flex items-center gap-1.5 shadow-sm"
            >
              <Sparkles className="w-3.5 h-3.5" /> Minigame
            </Link>
            <Link
              to="/poll"
              className="text-xs font-bold px-3 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-teal-600 hover:from-cyan-700 hover:to-teal-700 text-white flex items-center gap-1.5 shadow-sm"
            >
              <BarChart3 className="w-3.5 h-3.5" /> Quick Poll
            </Link>
            <Link
              to={isLoggedIn ? '/admin?tab=LIVE_GAME' : '/admin'}
              className="text-xs font-bold px-3 py-2 rounded-xl bg-support-600 hover:bg-support-700 text-white flex items-center gap-1.5 shadow-sm"
            >
              <Lock className="w-3.5 h-3.5" />
              {isLoggedIn ? 'Quản trị GV' : 'Đăng nhập GV'}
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

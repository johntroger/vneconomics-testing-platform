import React, { Suspense, lazy, useEffect, useMemo, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import { BarChart3, Gamepad2, RefreshCw, Search } from 'lucide-react';
import { fetchInstructorGames, type GameListItem } from '../../services/gameApi';
import type { Course, Exam, InstructorUser, Question } from '../../types/exam';
import { PaginationBar, paginateSlice } from '../common/PaginationBar';

const ClassPointsTabPanel = lazy(() =>
  import('./ClassPointsTabPanel').then((m) => ({
    default: m.ClassPointsTabPanel,
  })),
);
const MinigameHubPanel = lazy(() =>
  import('./MinigameHubPanel').then((m) => ({
    default: m.MinigameHubPanel,
  })),
);
const QuickPollHubPanel = lazy(() =>
  import('../poll/QuickPollHubPanel').then((m) => ({
    default: m.QuickPollHubPanel,
  })),
);

interface LiveGameHubTabPanelProps {
  exams: Exam[];
  selectedCourse?: Course;
  selectedExam?: Exam;
  courseQuestions: Question[];
  isDemoMode: boolean;
  instructorUser: InstructorUser | null;
  onRequireOfficialLogin: () => void;
  onOpenGameModal: (config: {
    title: string;
    courseId?: string;
    questions: Question[];
  }) => void;
}

export const LiveGameHubTabPanel: React.FC<LiveGameHubTabPanelProps> = ({
  exams,
  selectedCourse,
  selectedExam,
  courseQuestions,
  isDemoMode,
  instructorUser,
  onRequireOfficialLogin,
  onOpenGameModal,
}) => {
  const [searchParams] = useSearchParams();
  const [instructorGames, setInstructorGames] = useState<GameListItem[]>([]);
  const [loadingGames, setLoadingGames] = useState(false);
  const [liveGameSubTab, setLiveGameSubTab] = useState<
    'KAHOOT' | 'MINIGAME' | 'POLL' | 'CLASS_POINTS'
  >(() => {
    const sub = searchParams.get('sub');
    if (sub === 'POLL') return 'POLL';
    if (sub === 'MINIGAME') return 'MINIGAME';
    if (sub === 'CLASS_POINTS') return 'CLASS_POINTS';
    return 'KAHOOT';
  });

  const [gameSearch, setGameSearch] = useState('');
  const [gameStateFilter, setGameStateFilter] = useState<'ALL' | 'ACTIVE' | 'ENDED'>('ALL');
  const [gamePage, setGamePage] = useState(1);
  const [gamePageSize, setGamePageSize] = useState(8);

  const loadInstructorGames = async () => {
    setLoadingGames(true);
    const list = await fetchInstructorGames();
    setInstructorGames(list);
    setLoadingGames(false);
  };

  useEffect(() => {
    void loadInstructorGames();
  }, []);

  const filteredInstructorGames = useMemo(() => {
    const term = gameSearch.trim().toLowerCase();
    return instructorGames.filter((g) => {
      if (gameStateFilter === 'ACTIVE' && g.state === 'ENDED') return false;
      if (gameStateFilter === 'ENDED' && g.state !== 'ENDED') return false;
      if (term) {
        const hay = `${g.title} ${g.gamePin} ${g.gameMode}`.toLowerCase();
        if (!hay.includes(term)) return false;
      }
      return true;
    });
  }, [gameSearch, gameStateFilter, instructorGames]);

  const pagedInstructorGames = useMemo(
    () => paginateSlice(filteredInstructorGames, gamePage, gamePageSize),
    [filteredInstructorGames, gamePage, gamePageSize],
  );

  return (
    <div className="bg-white rounded-2xl border border-slate-200 shadow-card p-5 sm:p-6 space-y-5">
      {/* 4 Sub-tabs inside Tab 7 */}
      <div className="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3">
        <button
          type="button"
          onClick={() => setLiveGameSubTab('KAHOOT')}
          className={`px-4 py-2 rounded-xl text-xs font-extrabold flex items-center gap-1.5 transition ${
            liveGameSubTab === 'KAHOOT'
              ? 'bg-indigo-600 text-white shadow-sm'
              : 'bg-slate-100 text-ink-700 hover:bg-slate-200'
          }`}
        >
          <Gamepad2 className="w-4 h-4" />
          1. Kahoot Live Arena (Thi trắc nghiệm)
        </button>
        <button
          type="button"
          onClick={() => setLiveGameSubTab('MINIGAME')}
          className={`px-4 py-2 rounded-xl text-xs font-extrabold flex items-center gap-1.5 transition ${
            liveGameSubTab === 'MINIGAME'
              ? 'bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-sm'
              : 'bg-slate-100 text-ink-700 hover:bg-slate-200'
          }`}
        >
          🎯 2. Gọi tên &amp; Chia nhóm (Minigame)
        </button>
        <button
          type="button"
          onClick={() => setLiveGameSubTab('POLL')}
          className={`px-4 py-2 rounded-xl text-xs font-extrabold flex items-center gap-1.5 transition ${
            liveGameSubTab === 'POLL'
              ? 'bg-gradient-to-r from-cyan-600 to-teal-600 text-white shadow-sm'
              : 'bg-slate-100 text-ink-700 hover:bg-slate-200'
          }`}
        >
          <BarChart3 className="w-4 h-4" />
          3. Quick Poll Tools (Khảo sát Live)
        </button>
        <button
          type="button"
          onClick={() => setLiveGameSubTab('CLASS_POINTS')}
          className={`px-4 py-2 rounded-xl text-xs font-extrabold flex items-center gap-1.5 transition ${
            liveGameSubTab === 'CLASS_POINTS'
              ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-sm'
              : 'bg-slate-100 text-ink-700 hover:bg-slate-200'
          }`}
        >
          🏆 4. Sổ Điểm Lớp {isDemoMode ? '🔒' : ''}
        </button>
      </div>

      {liveGameSubTab === 'CLASS_POINTS' ? (
        <Suspense fallback={<div className="p-6 text-center text-xs text-ink-500">Đang tải Sổ Điểm Lớp...</div>}>
          <ClassPointsTabPanel
            isOfficial={!isDemoMode}
            instructorName={instructorUser?.name ?? ''}
            onRequireOfficialLogin={onRequireOfficialLogin}
            onPlayMinigameWithClass={async (cls) => {
              const [{ fetchClassPointsSummary }, { buildMinigameStoreFromFixedClass, readMinigameStore, writeMinigameStore }] = await Promise.all([
                import('../../services/classPointsApi'),
                import('../../minigames/rosterStorage'),
              ]);
              const sumRes = await fetchClassPointsSummary(cls.id);
              const nextStore = buildMinigameStoreFromFixedClass(
                cls,
                sumRes.ok && sumRes.data ? sumRes.data.students : [],
                readMinigameStore(),
              );
              writeMinigameStore(nextStore);
              setLiveGameSubTab('MINIGAME');
            }}
          />
        </Suspense>
      ) : liveGameSubTab === 'POLL' ? (
        <Suspense fallback={<div className="p-6 text-center text-xs text-ink-500">Đang tải Quick Poll...</div>}>
          <QuickPollHubPanel isAdminEmbedded />
        </Suspense>
      ) : liveGameSubTab === 'MINIGAME' ? (
        <Suspense fallback={<div className="p-6 text-center text-xs text-ink-500">Đang tải Kho Minigame...</div>}>
          <MinigameHubPanel
            exams={exams}
            returnSource="admin"
            isOfficial={!isDemoMode}
            onRequireOfficialLogin={onRequireOfficialLogin}
            onOpenClassPointsTab={() => setLiveGameSubTab('CLASS_POINTS')}
          />
        </Suspense>
      ) : (
        <>
          <div className="flex flex-wrap items-center justify-between gap-4">
            <div>
              <h2 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
                <Gamepad2 className="w-5 h-5 text-indigo-600" />
                Tổ chức Live Game (Kahoot-style)
              </h2>
              <p className="text-xs text-ink-500 mt-1">
                Tạo phòng chơi tương tác trực tiếp trên lớp hoặc học Online từ ngân hàng câu hỏi của học phần đang chọn.
              </p>
            </div>
            <Link
              to="/play"
              target="_blank"
              rel="noreferrer"
              className="px-4 py-2 rounded-xl border border-indigo-200 bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100 transition"
            >
              Mở trang vào PIN cho Sinh viên (/play) ↗
            </Link>
          </div>

          {!selectedCourse ? (
            <div className="p-6 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center text-sm text-ink-600">
              Vui lòng chọn hoặc tạo Học phần trước để lấy câu hỏi cho Live Game.
            </div>
          ) : (
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div className="p-5 rounded-2xl border border-indigo-200 bg-gradient-to-br from-indigo-50/70 to-white space-y-3">
                <div className="text-xs font-bold uppercase tracking-wider text-indigo-600">
                  Từ Ngân hàng câu hỏi Học phần
                </div>
                <div className="font-extrabold text-ink-900">
                  {selectedCourse.code} — {selectedCourse.name}
                </div>
                <div className="text-xs text-ink-600">
                  Hiện có <strong>{courseQuestions.length}</strong> câu hỏi trong học phần này (tự động lọc câu Trắc nghiệm 1 đáp án, Nhiều đáp án &amp; Đúng/Sai).
                </div>
                <button
                  type="button"
                  disabled={courseQuestions.length === 0}
                  onClick={() =>
                    onOpenGameModal({
                      title: `Live Game: ${selectedCourse.name}`,
                      courseId: selectedCourse.id,
                      questions: courseQuestions,
                    })
                  }
                  className="w-full py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white font-bold text-xs flex items-center justify-center gap-2 shadow-sm disabled:opacity-40"
                >
                  <Gamepad2 className="w-4 h-4" />
                  Mở Live Game từ Ngân hàng ({courseQuestions.length} câu)
                </button>
              </div>

              <div className="p-5 rounded-2xl border border-slate-200 bg-slate-50/60 space-y-3">
                <div className="text-xs font-bold uppercase tracking-wider text-slate-500">
                  Từ Đề thi đang chọn
                </div>
                <div className="font-extrabold text-ink-900">
                  {selectedExam ? `${selectedExam.title} (PIN ${selectedExam.roomPin})` : 'Chưa chọn đề thi'}
                </div>
                <div className="text-xs text-ink-600">
                  Sử dụng bộ câu hỏi của học phần gắn với đề thi này để tổ chức ôn tập nhanh trước hoặc sau giờ kiểm tra.
                </div>
                <button
                  type="button"
                  disabled={!selectedExam || courseQuestions.length === 0}
                  onClick={() => {
                    if (!selectedExam) return;
                    onOpenGameModal({
                      title: `Ôn tập: ${selectedExam.title}`,
                      courseId: selectedExam.courseId,
                      questions: courseQuestions,
                    });
                  }}
                  className="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs flex items-center justify-center gap-2 disabled:opacity-40"
                >
                  <Gamepad2 className="w-4 h-4" />
                  Mở Live Game theo Đề thi
                </button>
              </div>
            </div>
          )}

          {/* Recent / Active Game Sessions */}
          <div className="pt-3 border-t border-slate-100 space-y-3">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <h3 className="text-sm font-extrabold text-ink-900">
                Danh sách phòng Game đã tạo ({instructorGames.length})
              </h3>
              <button
                type="button"
                onClick={() => void loadInstructorGames()}
                disabled={loadingGames}
                className="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-ink-700 hover:bg-slate-50 flex items-center gap-1.5"
              >
                <RefreshCw className={`w-3.5 h-3.5 ${loadingGames ? 'animate-spin' : ''}`} />
                Làm mới
              </button>
            </div>

            {instructorGames.length > 0 && (
              <div className="flex flex-wrap items-center gap-2 text-xs">
                <div className="relative flex-1 min-w-[200px]">
                  <Search className="w-3.5 h-3.5 text-ink-400 absolute left-3 top-1/2 -translate-y-1/2" />
                  <input
                    value={gameSearch}
                    onChange={(e) => {
                      setGameSearch(e.target.value);
                      setGamePage(1);
                    }}
                    placeholder="Tìm theo tên phòng game hoặc mã PIN..."
                    className="w-full h-9 pl-8 pr-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-xs"
                  />
                </div>
                <select
                  value={gameStateFilter}
                  onChange={(e) => {
                    setGameStateFilter(e.target.value as 'ALL' | 'ACTIVE' | 'ENDED');
                    setGamePage(1);
                  }}
                  className="h-9 px-3 rounded-xl border border-slate-200 bg-white font-semibold"
                >
                  <option value="ALL">Tất cả trạng thái ({instructorGames.length})</option>
                  <option value="ACTIVE">Đang chờ / Đang diễn ra</option>
                  <option value="ENDED">Đã kết thúc</option>
                </select>
              </div>
            )}

            {instructorGames.length === 0 ? (
              <div className="p-5 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-ink-500">
                Chưa có phòng Game nào được tạo. Hãy bấm nút phía trên để mở phòng đầu tiên.
              </div>
            ) : filteredInstructorGames.length === 0 ? (
              <div className="p-5 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-ink-500">
                Không có phòng Game nào khớp điều kiện lọc.
              </div>
            ) : (
              <div className="space-y-2">
                {pagedInstructorGames.pageItems.map((g) => (
                  <div
                    key={g.id}
                    className="p-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 flex flex-wrap items-center justify-between gap-3"
                  >
                    <div className="min-w-0">
                      <div className="flex items-center gap-2 flex-wrap">
                        <span className="font-extrabold text-sm text-ink-900 truncate">
                          {g.title}
                        </span>
                        <span className="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 font-mono font-bold text-[11px]">
                          PIN: {g.gamePin}
                        </span>
                        <span className="px-2 py-0.5 rounded-md bg-indigo-100 text-indigo-700 font-bold text-[11px]">
                          {g.gameMode === 'TEAM' ? 'Theo Nhóm' : 'Cá nhân'}
                        </span>
                        <span
                          className={`px-2 py-0.5 rounded-md font-bold text-[11px] ${
                            g.state === 'ENDED'
                              ? 'bg-slate-200 text-slate-700'
                              : g.state === 'LOBBY'
                                ? 'bg-emerald-100 text-emerald-700'
                                : 'bg-violet-100 text-violet-700'
                          }`}
                        >
                          {g.state === 'ENDED'
                            ? 'Đã kết thúc'
                            : g.state === 'LOBBY'
                              ? 'Đang chờ (Lobby)'
                              : 'Đang diễn ra'}
                        </span>
                      </div>
                      <div className="text-[11px] text-ink-500 mt-1">
                        {g.totalQuestions} câu hỏi • {g.playerCount} người chơi •{' '}
                        {new Date(g.createdAt).toLocaleString('vi-VN')}
                      </div>
                    </div>

                    <Link
                      to={`/game/host/${g.id}`}
                      className="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shrink-0"
                    >
                      {g.state === 'ENDED' ? 'Xem Podium & Xuất Excel' : 'Vào lại màn hình Host'}
                    </Link>
                  </div>
                ))}
                <PaginationBar
                  currentPage={pagedInstructorGames.safePage}
                  totalItems={filteredInstructorGames.length}
                  pageSize={gamePageSize}
                  onPageChange={setGamePage}
                  onPageSizeChange={(size) => {
                    setGamePageSize(size);
                    setGamePage(1);
                  }}
                  pageSizeOptions={[8, 16, 32]}
                  itemLabel="phòng game"
                />
              </div>
            )}
          </div>
        </>
      )}
    </div>
  );
};

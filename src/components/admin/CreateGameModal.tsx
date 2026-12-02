import React, { useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Edit3, Gamepad2, Music, Play, Shuffle, X } from 'lucide-react';
import { createLiveGame } from '../../services/gameApi';
import type { DifficultyLevel, Question } from '../../types/exam';
import type {
  GameMode,
  GameMusicTheme,
  GameQuestionSnapshot,
} from '../../types/game';
import { unlockGameAudio } from '../../utils/gameAudio';
import { buildGameQuestionsSnapshot } from '../../utils/gameSnapshotBuilder';

const DEFAULT_TEAMS = ['Đội Đỏ', 'Đội Xanh', 'Đội Vàng', 'Đội Lục', 'Đội Tím', 'Đội Cam'];

interface CreateGameModalProps {
  open: boolean;
  onClose: () => void;
  defaultTitle: string;
  courseId?: string;
  sourceQuestions: Question[];
  onOpenInStudio?: (deck: {
    title: string;
    courseId?: string;
    questions: GameQuestionSnapshot[];
  }) => void;
}

export const CreateGameModal: React.FC<CreateGameModalProps> = ({
  open,
  onClose,
  defaultTitle,
  courseId,
  sourceQuestions,
  onOpenInStudio,
}) => {
  const navigate = useNavigate();
  const [title, setTitle] = useState(defaultTitle);
  const [chapterFilter, setChapterFilter] = useState('ALL');
  const [difficultyFilter, setDifficultyFilter] = useState<'ALL' | DifficultyLevel>('ALL');
  const [questionLimit, setQuestionLimit] = useState<number>(15);
  const [shuffleQuestions, setShuffleQuestions] = useState(true);
  const [gameMode, setGameMode] = useState<GameMode>('CLASSIC');
  const [teamNames, setTeamNames] = useState<string[]>(DEFAULT_TEAMS.slice(0, 4));
  const [musicTheme, setMusicTheme] = useState<GameMusicTheme>('ENERGETIC');
  const [showQuestionOnPlayer, setShowQuestionOnPlayer] = useState(true);
  const [requireStudentCode, setRequireStudentCode] = useState(false);
  const [doubleFinalQuestion, setDoubleFinalQuestion] = useState(true);
  const [flattenTrueFalse, setFlattenTrueFalse] = useState(true);
  const [defaultTimeSec, setDefaultTimeSec] = useState(20);
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState('');

  useEffect(() => {
    setTitle(defaultTitle);
  }, [defaultTitle]);

  const chapters = useMemo(
    () =>
      Array.from(new Set(sourceQuestions.map((q) => q.chapterCategory))).sort((a, b) =>
        a.localeCompare(b, 'vi'),
      ),
    [sourceQuestions],
  );

  const filteredQuestions = useMemo(
    () =>
      sourceQuestions.filter((q) => {
        if (chapterFilter !== 'ALL' && q.chapterCategory !== chapterFilter) return false;
        if (difficultyFilter !== 'ALL' && q.difficulty !== difficultyFilter) return false;
        return true;
      }),
    [sourceQuestions, chapterFilter, difficultyFilter],
  );

  const previewSnapshot = useMemo(
    () =>
      buildGameQuestionsSnapshot(filteredQuestions, {
        flattenTrueFalse,
        defaultTimeSec,
        doubleFinalQuestion,
        shuffleQuestions,
        maxQuestions: questionLimit > 0 ? questionLimit : undefined,
      }),
    [
      filteredQuestions,
      flattenTrueFalse,
      defaultTimeSec,
      doubleFinalQuestion,
      shuffleQuestions,
      questionLimit,
    ],
  );

  if (!open) return null;

  const handleLaunch = async (e: React.FormEvent) => {
    e.preventDefault();
    void unlockGameAudio();
    if (previewSnapshot.length === 0) {
      setError('Không có câu hỏi phù hợp theo bộ lọc hiện tại.');
      return;
    }
    const cleanTeams = teamNames.map((t) => t.trim()).filter(Boolean);
    if (gameMode === 'TEAM' && cleanTeams.length < 2) {
      setError('Chế độ Theo Đội cần ít nhất 2 tên đội.');
      return;
    }

    setSubmitting(true);
    setError('');
    const res = await createLiveGame({
      title: title.trim() || 'Live Quiz Game',
      courseId,
      gameMode,
      teamNames: gameMode === 'TEAM' ? cleanTeams : [],
      musicTheme,
      showQuestionOnPlayer,
      requireStudentCode,
      doubleFinalQuestion,
      defaultTimeSec,
      questionsSnapshot: previewSnapshot,
    });
    setSubmitting(false);
    if (!res.ok || !res.sessionId) {
      setError(res.error ?? 'Không thể tạo phòng game.');
      return;
    }
    onClose();
    navigate(`/game/host/${res.sessionId}`);
  };

  return (
    <div className="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
      <div className="bg-white rounded-3xl max-w-xl w-full max-h-[92dvh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden">
        <div className="shrink-0 px-5 py-3.5 bg-gradient-to-r from-indigo-600 to-violet-600 text-white flex items-center justify-between">
          <div className="flex items-center gap-2.5">
            <Gamepad2 className="w-5 h-5" />
            <h3 className="font-black text-base sm:text-lg">Mở Phòng Live Game (Kahoot)</h3>
          </div>
          <button
            type="button"
            onClick={onClose}
            className="p-1.5 rounded-xl hover:bg-white/20 transition"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        <form onSubmit={handleLaunch} className="flex flex-col flex-1 min-h-0 text-slate-800">
          <div className="flex-1 overflow-y-auto px-5 py-4 space-y-3.5">
            <div>
              <label className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                Tên trò chơi
              </label>
              <input
                type="text"
                value={title}
                onChange={(e) => setTitle(e.target.value)}
                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500"
              />
            </div>

            {chapters.length > 1 && (
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div>
                  <label className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                    Lọc theo Chương
                  </label>
                  <select
                    value={chapterFilter}
                    onChange={(e) => setChapterFilter(e.target.value)}
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold"
                  >
                    <option value="ALL">Tất cả chương ({sourceQuestions.length} câu)</option>
                    {chapters.map((ch) => (
                      <option key={ch} value={ch}>
                        {ch}
                      </option>
                    ))}
                  </select>
                </div>
                <div>
                  <label className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                    Lọc Độ khó
                  </label>
                  <select
                    value={difficultyFilter}
                    onChange={(e) =>
                      setDifficultyFilter(e.target.value as 'ALL' | DifficultyLevel)
                    }
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold"
                  >
                    <option value="ALL">Mọi mức độ khó</option>
                    <option value="EASY">Dễ</option>
                    <option value="MEDIUM">Trung bình</option>
                    <option value="HARD">Khó</option>
                  </select>
                </div>
              </div>
            )}

            <div>
              <label className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                Số câu hỏi đưa vào trận đấu
              </label>
              <div className="flex flex-wrap gap-1.5">
                {[5, 10, 15, 20, 30, 0].map((lim) => (
                  <button
                    key={lim}
                    type="button"
                    onClick={() => setQuestionLimit(lim)}
                    className={`px-3 py-1.5 rounded-xl text-xs font-bold border transition ${
                      questionLimit === lim
                        ? 'bg-violet-600 text-white border-violet-600'
                        : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'
                    }`}
                  >
                    {lim === 0 ? 'Tất cả' : `${lim} câu`}
                  </button>
                ))}
              </div>
            </div>

            <div className="bg-indigo-50 border border-indigo-200 rounded-2xl p-3 text-xs flex flex-wrap items-center justify-between gap-2">
              <div>
                Sẵn sàng đưa vào Game:{' '}
                <strong className="text-indigo-700 text-sm">{previewSnapshot.length} câu</strong>
                <span className="block text-[11px] text-slate-500 mt-0.5">
                  Hỗ trợ Trắc nghiệm, Đúng/Sai, Điền từ khuyết, Tính toán số &amp; Tự luận ngắn.
                </span>
              </div>
              {onOpenInStudio && previewSnapshot.length > 0 && (
                <button
                  type="button"
                  onClick={() => {
                    onOpenInStudio({
                      title: title.trim() || 'Live Quiz Game',
                      courseId,
                      questions: previewSnapshot,
                    });
                    onClose();
                  }}
                  className="px-3 py-1.5 rounded-xl bg-white border border-indigo-300 text-indigo-700 hover:bg-indigo-100 font-bold flex items-center gap-1 shrink-0"
                >
                  <Edit3 className="w-3.5 h-3.5" /> Chỉnh câu hỏi trong Studio
                </button>
              )}
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                  Chế độ thi đấu
                </label>
                <div className="grid grid-cols-2 gap-2">
                  <button
                    type="button"
                    onClick={() => setGameMode('CLASSIC')}
                    className={`py-2 px-3 rounded-xl font-bold text-xs border transition ${
                      gameMode === 'CLASSIC'
                        ? 'bg-indigo-600 text-white border-indigo-600'
                        : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'
                    }`}
                  >
                    Cá nhân
                  </button>
                  <button
                    type="button"
                    onClick={() => setGameMode('TEAM')}
                    className={`py-2 px-3 rounded-xl font-bold text-xs border transition ${
                      gameMode === 'TEAM'
                        ? 'bg-indigo-600 text-white border-indigo-600'
                        : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'
                    }`}
                  >
                    Theo Đội
                  </button>
                </div>
              </div>

              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5 flex items-center gap-1">
                  <Music className="w-3.5 h-3.5 text-indigo-500" /> Nhạc nền Sân khấu
                </label>
                <select
                  value={musicTheme}
                  onChange={(e) => setMusicTheme(e.target.value as GameMusicTheme)}
                  className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold"
                >
                  <option value="ENERGETIC">🔥 Sôi động (Kahoot)</option>
                  <option value="TENSE">⚡ Kịch tính (Đấu trí)</option>
                  <option value="VIET_FOLK">🏮 Dân gian Việt</option>
                </select>
              </div>
            </div>

            {gameMode === 'TEAM' && (
              <div className="p-3 rounded-2xl bg-violet-50 border border-violet-200 space-y-2">
                <div className="flex items-center justify-between text-xs">
                  <span className="text-violet-900 font-bold">Số lượng &amp; Tên các đội:</span>
                  <div className="flex gap-1.5">
                    {[2, 3, 4, 6].map((cnt) => (
                      <button
                        key={cnt}
                        type="button"
                        onClick={() =>
                          setTeamNames((prev) =>
                            cnt <= prev.length
                              ? prev.slice(0, cnt)
                              : [...prev, ...DEFAULT_TEAMS.slice(prev.length, cnt)],
                          )
                        }
                        className={`px-2 py-0.5 rounded-lg text-xs font-bold border ${
                          teamNames.length === cnt
                            ? 'bg-violet-600 text-white border-violet-600'
                            : 'bg-white text-slate-700 border-slate-200'
                        }`}
                      >
                        {cnt} đội
                      </button>
                    ))}
                  </div>
                </div>
                <div className="grid grid-cols-2 sm:grid-cols-3 gap-1.5">
                  {teamNames.map((tn, idx) => (
                    <input
                      key={idx}
                      type="text"
                      value={tn}
                      onChange={(e) =>
                        setTeamNames((prev) =>
                          prev.map((item, ii) => (ii === idx ? e.target.value : item)),
                        )
                      }
                      className="px-2.5 py-1.5 rounded-lg border border-violet-200 bg-white text-xs font-bold"
                    />
                  ))}
                </div>
              </div>
            )}

            <div>
              <label className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                Thời gian mặc định mỗi câu
              </label>
              <div className="grid grid-cols-4 gap-2">
                {[15, 20, 30, 45].map((sec) => (
                  <button
                    key={sec}
                    type="button"
                    onClick={() => setDefaultTimeSec(sec)}
                    className={`py-2 rounded-xl font-bold text-sm border transition ${
                      defaultTimeSec === sec
                        ? 'bg-indigo-600 text-white border-indigo-600'
                        : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'
                    }`}
                  >
                    {sec}s
                  </button>
                ))}
              </div>
            </div>

            <div className="space-y-2 pt-1">
              <label className="flex items-start gap-3 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                <input
                  type="checkbox"
                  checked={showQuestionOnPlayer}
                  onChange={(e) => setShowQuestionOnPlayer(e.target.checked)}
                  className="mt-1 h-4 w-4 accent-indigo-600"
                />
                <div>
                  <div className="font-bold text-xs sm:text-sm">
                    Hiện câu hỏi &amp; đáp án trên điện thoại sinh viên
                  </div>
                  <div className="text-[11px] text-slate-500">
                    Khuyên bật để sinh viên ngồi cuối phòng hoặc học Online đều đọc rõ đề.
                  </div>
                </div>
              </label>

              <label className="flex items-start gap-3 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                <input
                  type="checkbox"
                  checked={requireStudentCode}
                  onChange={(e) => setRequireStudentCode(e.target.checked)}
                  className="mt-1 h-4 w-4 accent-indigo-600"
                />
                <div>
                  <div className="font-bold text-xs sm:text-sm">Yêu cầu nhập MSSV khi vào phòng</div>
                  <div className="text-[11px] text-slate-500">
                    Bật nếu cần điểm danh Excel hoặc cộng điểm thẳng vào Sổ Điểm Lớp.
                  </div>
                </div>
              </label>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <label className="flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                  <input
                    type="checkbox"
                    checked={shuffleQuestions}
                    onChange={(e) => setShuffleQuestions(e.target.checked)}
                    className="h-4 w-4 accent-indigo-600"
                  />
                  <span className="font-semibold text-xs flex items-center gap-1">
                    <Shuffle className="w-3.5 h-3.5 text-indigo-600" /> Đảo thứ tự câu hỏi
                  </span>
                </label>

                <label className="flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                  <input
                    type="checkbox"
                    checked={doubleFinalQuestion}
                    onChange={(e) => setDoubleFinalQuestion(e.target.checked)}
                    className="h-4 w-4 accent-indigo-600"
                  />
                  <span className="font-semibold text-xs">Nhân đôi điểm câu cuối (x2)</span>
                </label>
              </div>

              <label className="flex items-center gap-2.5 px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                <input
                  type="checkbox"
                  checked={flattenTrueFalse}
                  onChange={(e) => setFlattenTrueFalse(e.target.checked)}
                  className="h-4 w-4 accent-indigo-600"
                />
                <span className="font-semibold text-xs">
                  Tách cụm câu Đúng/Sai nhiều ý thành từng câu lẻ
                </span>
              </label>
            </div>

            {error && (
              <div className="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                {error}
              </div>
            )}
          </div>

          <div className="shrink-0 px-5 py-3.5 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-2">
            <button
              type="button"
              onClick={onClose}
              className="px-4 py-2 rounded-xl font-bold text-sm text-slate-600 hover:bg-slate-200/70 transition"
            >
              Hủy
            </button>
            <button
              type="submit"
              disabled={submitting || previewSnapshot.length === 0}
              className="px-6 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-black text-sm flex items-center gap-2 shadow-lg disabled:opacity-50 transition"
            >
              <Play className="w-4 h-4 fill-current" />
              {submitting ? 'Đang mở...' : `Tạo phòng Game (${previewSnapshot.length} câu)`}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
};

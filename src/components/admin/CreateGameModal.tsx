import React, { useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Edit3, Gamepad2, Music, Play, Shuffle, X } from 'lucide-react';
import { useTranslation } from '../../i18n';
import { createLiveGame } from '../../services/gameApi';
import type { DifficultyLevel, Question } from '../../types/exam';
import type {
  GameMode,
  GameMusicTheme,
  GameQuestionSnapshot,
} from '../../types/game';
import { unlockGameAudio } from '../../utils/gameAudio';
import { buildGameQuestionsSnapshot } from '../../utils/gameSnapshotBuilder';

const DEFAULT_TEAM_NAMES = [
  { vi: 'Đội Đỏ', en: 'Red Team', zh: '红队' },
  { vi: 'Đội Xanh', en: 'Blue Team', zh: '蓝队' },
  { vi: 'Đội Vàng', en: 'Gold Team', zh: '黄队' },
  { vi: 'Đội Lục', en: 'Green Team', zh: '绿队' },
  { vi: 'Đội Tím', en: 'Purple Team', zh: '紫队' },
  { vi: 'Đội Cam', en: 'Orange Team', zh: '橙队' },
];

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
  const { intlLocale, tx } = useTranslation();
  const navigate = useNavigate();
  const [title, setTitle] = useState(defaultTitle);
  const [chapterFilter, setChapterFilter] = useState('ALL');
  const [difficultyFilter, setDifficultyFilter] = useState<'ALL' | DifficultyLevel>('ALL');
  const [questionLimit, setQuestionLimit] = useState<number>(15);
  const [shuffleQuestions, setShuffleQuestions] = useState(true);
  const [gameMode, setGameMode] = useState<GameMode>('CLASSIC');
  const [teamNames, setTeamNames] = useState<string[]>(() =>
    DEFAULT_TEAM_NAMES.slice(0, 4).map((t) => tx(t)),
  );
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
        a.localeCompare(b, intlLocale),
      ),
    [sourceQuestions, intlLocale],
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
      setError(
        tx({
          vi: 'Không có câu hỏi phù hợp theo bộ lọc hiện tại.',
          en: 'No matching questions found for the current filters.',
          zh: '当前筛选条件下没有符合的题目。',
        }),
      );
      return;
    }
    const cleanTeams = teamNames.map((t) => t.trim()).filter(Boolean);
    if (gameMode === 'TEAM' && cleanTeams.length < 2) {
      setError(
        tx({
          vi: 'Chế độ Theo Đội cần ít nhất 2 tên đội.',
          en: 'Team Mode requires at least 2 team names.',
          zh: '团队模式至少需要 2 支队伍名称。',
        }),
      );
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
      setError(
        res.error ??
          tx({
            vi: 'Không thể tạo phòng game.',
            en: 'Could not create game room.',
            zh: '无法创建游戏房间。',
          }),
      );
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
            <h3 className="font-black text-base sm:text-lg">
              {tx({
                vi: 'Mở Phòng Live Game (Kahoot)',
                en: 'Host Live Game Room (Kahoot)',
                zh: '创建实时互动游戏房间 (Kahoot)',
              })}
            </h3>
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
                {tx({ vi: 'Tên trò chơi', en: 'Game Title', zh: '游戏名称' })}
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
                    {tx({ vi: 'Lọc theo Chương', en: 'Filter by Chapter', zh: '按章节筛选' })}
                  </label>
                  <select
                    value={chapterFilter}
                    onChange={(e) => setChapterFilter(e.target.value)}
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold"
                  >
                    <option value="ALL">
                      {tx({
                        vi: `Tất cả chương (${sourceQuestions.length} câu)`,
                        en: `All chapters (${sourceQuestions.length} items)`,
                        zh: `全部章节（${sourceQuestions.length} 题）`,
                      })}
                    </option>
                    {chapters.map((ch) => (
                      <option key={ch} value={ch}>
                        {ch}
                      </option>
                    ))}
                  </select>
                </div>
                <div>
                  <label className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                    {tx({ vi: 'Lọc Độ khó', en: 'Filter by Difficulty', zh: '按难度筛选' })}
                  </label>
                  <select
                    value={difficultyFilter}
                    onChange={(e) =>
                      setDifficultyFilter(e.target.value as 'ALL' | DifficultyLevel)
                    }
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold"
                  >
                    <option value="ALL">{tx({ vi: 'Mọi mức độ khó', en: 'All difficulties', zh: '全部难度' })}</option>
                    <option value="EASY">{tx({ vi: 'Dễ', en: 'Easy', zh: '简单' })}</option>
                    <option value="MEDIUM">{tx({ vi: 'Trung bình', en: 'Medium', zh: '中等' })}</option>
                    <option value="HARD">{tx({ vi: 'Khó', en: 'Hard', zh: '困难' })}</option>
                  </select>
                </div>
              </div>
            )}

            <div>
              <label className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                {tx({
                  vi: 'Số câu hỏi đưa vào trận đấu',
                  en: 'Questions Included in Match',
                  zh: '本场游戏题数',
                })}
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
                    {lim === 0
                      ? tx({ vi: 'Tất cả', en: 'All', zh: '全部' })
                      : tx({ vi: `${lim} câu`, en: `${lim} Qs`, zh: `${lim} 题` })}
                  </button>
                ))}
              </div>
            </div>

            <div className="bg-indigo-50 border border-indigo-200 rounded-2xl p-3 text-xs flex flex-wrap items-center justify-between gap-2">
              <div>
                {tx({ vi: 'Sẵn sàng đưa vào Game:', en: 'Ready for Game:', zh: '已就绪题量：' })}{' '}
                <strong className="text-indigo-700 text-sm">
                  {previewSnapshot.length} {tx({ vi: 'câu', en: 'questions', zh: '题' })}
                </strong>
                <span className="block text-[11px] text-slate-500 mt-0.5">
                  {tx({
                    vi: 'Hỗ trợ Trắc nghiệm, Đúng/Sai, Điền từ khuyết, Tính toán số & Tự luận ngắn.',
                    en: 'Supports MCQ, True/False, Fill-in-Blank, Numerical & Short Essay.',
                    zh: '支持单选、判断、填空、数值计算与简答题。',
                  })}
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
                  <Edit3 className="w-3.5 h-3.5" />{' '}
                  {tx({
                    vi: 'Chỉnh câu hỏi trong Studio',
                    en: 'Edit Questions in Studio',
                    zh: '在工作室编辑题目',
                  })}
                </button>
              )}
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                  {tx({ vi: 'Chế độ thi đấu', en: 'Game Mode', zh: '竞赛模式' })}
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
                    {tx({ vi: 'Cá nhân', en: 'Classic (Solo)', zh: '个人赛' })}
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
                    {tx({ vi: 'Theo Đội', en: 'Team Mode', zh: '团队赛' })}
                  </button>
                </div>
              </div>

              <div>
                <label className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5 flex items-center gap-1">
                  <Music className="w-3.5 h-3.5 text-indigo-500" />{' '}
                  {tx({ vi: 'Nhạc nền Sân khấu', en: 'Stage Music', zh: '舞台背景音乐' })}
                </label>
                <select
                  value={musicTheme}
                  onChange={(e) => setMusicTheme(e.target.value as GameMusicTheme)}
                  className="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-bold"
                >
                  <option value="ENERGETIC">
                    🔥 {tx({ vi: 'Sôi động (Kahoot)', en: 'Energetic (Kahoot)', zh: '活力动感 (Kahoot)' })}
                  </option>
                  <option value="TENSE">
                    ⚡ {tx({ vi: 'Kịch tính (Đấu trí)', en: 'Tense (Showdown)', zh: '紧张刺激 (智力角逐)' })}
                  </option>
                  <option value="VIET_FOLK">
                    🏮 {tx({ vi: 'Dân gian Việt', en: 'Vietnamese Folk', zh: '越南民俗风' })}
                  </option>
                </select>
              </div>
            </div>

            {gameMode === 'TEAM' && (
              <div className="p-3 rounded-2xl bg-violet-50 border border-violet-200 space-y-2">
                <div className="flex items-center justify-between text-xs">
                  <span className="text-violet-900 font-bold">
                    {tx({
                      vi: 'Số lượng & Tên các đội:',
                      en: 'Team Count & Names:',
                      zh: '队伍数量与队名：',
                    })}
                  </span>
                  <div className="flex gap-1.5">
                    {[2, 3, 4, 6].map((cnt) => (
                      <button
                        key={cnt}
                        type="button"
                        onClick={() =>
                          setTeamNames((prev) =>
                            cnt <= prev.length
                              ? prev.slice(0, cnt)
                              : [...prev, ...DEFAULT_TEAM_NAMES.slice(prev.length, cnt).map((t) => tx(t))],
                          )
                        }
                        className={`px-2 py-0.5 rounded-lg text-xs font-bold border ${
                          teamNames.length === cnt
                            ? 'bg-violet-600 text-white border-violet-600'
                            : 'bg-white text-slate-700 border-slate-200'
                        }`}
                      >
                        {cnt} {tx({ vi: 'đội', en: 'teams', zh: '队' })}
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
                {tx({
                  vi: 'Thời gian mặc định mỗi câu',
                  en: 'Default Time per Question',
                  zh: '每题默认限时',
                })}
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
                    {tx({
                      vi: 'Hiện câu hỏi & đáp án trên điện thoại sinh viên',
                      en: 'Show question & options on student phones',
                      zh: '在学生手机端同步显示题干与选项',
                    })}
                  </div>
                  <div className="text-[11px] text-slate-500">
                    {tx({
                      vi: 'Khuyên bật để sinh viên ngồi cuối phòng hoặc học Online đều đọc rõ đề.',
                      en: 'Recommended so back-row and remote students can read questions clearly.',
                      zh: '建议开启，方便后排或线上同学清晰阅读题目。',
                    })}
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
                  <div className="font-bold text-xs sm:text-sm">
                    {tx({
                      vi: 'Yêu cầu nhập MSSV khi vào phòng',
                      en: 'Require Student ID when joining',
                      zh: '加入房间时要求填写学号',
                    })}
                  </div>
                  <div className="text-[11px] text-slate-500">
                    {tx({
                      vi: 'Bật nếu cần điểm danh Excel hoặc cộng điểm thẳng vào Sổ Điểm Lớp.',
                      en: 'Enable to export attendance sheets or sync points directly to Class Gradebook.',
                      zh: '如需导出考勤表或直接记入班级成绩册请开启此项。',
                    })}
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
                    <Shuffle className="w-3.5 h-3.5 text-indigo-600" />{' '}
                    {tx({
                      vi: 'Đảo thứ tự câu hỏi',
                      en: 'Shuffle question order',
                      zh: '随机打乱题序',
                    })}
                  </span>
                </label>

                <label className="flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                  <input
                    type="checkbox"
                    checked={doubleFinalQuestion}
                    onChange={(e) => setDoubleFinalQuestion(e.target.checked)}
                    className="h-4 w-4 accent-indigo-600"
                  />
                  <span className="font-semibold text-xs">
                    {tx({
                      vi: 'Nhân đôi điểm câu cuối (x2)',
                      en: 'Double points on final question (2x)',
                      zh: '最后一题双倍积分 (x2)',
                    })}
                  </span>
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
                  {tx({
                    vi: 'Tách cụm câu Đúng/Sai nhiều ý thành từng câu lẻ',
                    en: 'Split multi-statement True/False blocks into separate questions',
                    zh: '将多小问判断题拆分为独立单题',
                  })}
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
              {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
            </button>
            <button
              type="submit"
              disabled={submitting || previewSnapshot.length === 0}
              className="px-6 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-black text-sm flex items-center gap-2 shadow-lg disabled:opacity-50 transition"
            >
              <Play className="w-4 h-4 fill-current" />
              {submitting
                ? tx({ vi: 'Đang mở...', en: 'Launching...', zh: '正在开启...' })
                : tx({
                    vi: `Tạo phòng Game (${previewSnapshot.length} câu)`,
                    en: `Create Game Room (${previewSnapshot.length} Qs)`,
                    zh: `创建游戏房间（${previewSnapshot.length} 题）`,
                  })}
            </button>
          </div>
        </form>
      </div>
    </div>
  );
};

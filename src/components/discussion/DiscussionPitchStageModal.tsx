import React, { useEffect, useMemo, useState } from 'react';
import {
  Award,
  CheckCircle2,
  Clock,
  Dices,
  Edit3,
  Eye,
  MessageSquare,
  Mic,
  Play,
  Plus,
  Save,
  Send,
  Sparkles,
  Square,
  Trash2,
  Users,
  X,
} from 'lucide-react';
import { MathText } from '../common/MathText';
import {
  RUBRIC_DISCUSSION_PITCH,
  type DiscussionBoard,
  type DiscussionPitchContribRecord,
  type DiscussionPitchRubricPreset,
  type DiscussionPitchState,
  type DiscussionPitchVoteRecord,
  type DiscussionPost,
  type SavedDiscussionRubric,
} from '../../types/discussion';
import {
  RUBRIC_4_PRESENTATION,
  type PeerCriterion,
} from '../../utils/peerReviewEngine';
import {
  collectColumnMembers,
  computeColumnPitchResult,
} from '../../utils/discussionEngine';
import { ADMIN_TOKEN_KEY } from '../../services/apiClient';
import {
  deleteSavedDiscussionRubric,
  getSavedDiscussionStudentProfile,
  listSavedDiscussionRubrics,
  saveDiscussionRubric,
  saveDiscussionStudentProfile,
} from '../../services/discussionApi';

interface DiscussionPitchStageModalProps {
  board: DiscussionBoard;
  posts: DiscussionPost[];
  pitchState: DiscussionPitchState;
  pitchVotes: DiscussionPitchVoteRecord[];
  pitchContributions: DiscussionPitchContribRecord[];
  isHostView: boolean;
  onUpdatePitchState: (patch: Partial<DiscussionPitchState>) => Promise<void>;
  onSubmitVote: (params: {
    columnId: string;
    voterCode: string;
    voterName: string;
    scores: Record<string, number>;
    questionText?: string;
  }) => Promise<boolean>;
  onSubmitContrib: (params: {
    columnId: string;
    raterCode: string;
    allocations: Record<string, number>;
    note?: string;
  }) => Promise<boolean>;
  onClose: () => void;
}

export const DiscussionPitchStageModal: React.FC<DiscussionPitchStageModalProps> = ({
  board,
  posts,
  pitchState,
  pitchVotes,
  pitchContributions,
  isHostView,
  onUpdatePitchState,
  onSubmitVote,
  onSubmitContrib,
  onClose,
}) => {
  const activeCol = useMemo(
    () =>
      board.columns.find((c) => c.id === pitchState.activeColumnId) ??
      board.columns[0] ??
      null,
    [board.columns, pitchState.activeColumnId],
  );

  const activeColPosts = useMemo(
    () =>
      activeCol
        ? posts.filter(
            (p) => p.columnId === activeCol.id && p.approvalStatus === 'APPROVED',
          )
        : [],
    [activeCol, posts],
  );

  const activeMembers = useMemo(
    () => (activeCol ? collectColumnMembers(activeCol, posts) : []),
    [activeCol, posts],
  );

  // Live countdown timer
  const [remainingSec, setRemainingSec] = useState<number>(pitchState.timerSeconds);
  useEffect(() => {
    const computeLeft = () => {
      if (!pitchState.timerStartedAt) return pitchState.timerSeconds;
      const elapsed = Math.floor(
        (Date.now() - new Date(pitchState.timerStartedAt).getTime()) / 1000,
      );
      return Math.max(0, pitchState.timerSeconds - Math.max(0, elapsed));
    };
    setRemainingSec(computeLeft());
    if (!pitchState.timerStartedAt) return;
    const t = window.setInterval(() => setRemainingSec(computeLeft()), 1000);
    return () => window.clearInterval(t);
  }, [pitchState.timerSeconds, pitchState.timerStartedAt]);

  // Random roulette animation state
  const [rouletteColId, setRouletteColId] = useState<string | null>(null);

  // Host grading state
  const [teacherDraft, setTeacherDraft] = useState<Record<string, number>>({});
  const [savingTeacher, setSavingTeacher] = useState(false);

  // Custom Rubric Editor & Personal Account Library state
  const isInstructorLoggedIn = Boolean(
    typeof window !== 'undefined' && sessionStorage.getItem(ADMIN_TOKEN_KEY),
  );
  const [rubricEditorOpen, setRubricEditorOpen] = useState(false);
  const [draftRubric, setDraftRubric] = useState<PeerCriterion[]>(() =>
    pitchState.rubric.map((c) => ({ ...c })),
  );
  const [rubricTitleDraft, setRubricTitleDraft] = useState('');
  const [editingSavedRubricId, setEditingSavedRubricId] = useState('');
  const [savedRubrics, setSavedRubrics] = useState<SavedDiscussionRubric[]>([]);
  const [savingRubric, setSavingRubric] = useState(false);

  useEffect(() => {
    if (!isHostView || !isInstructorLoggedIn) return;
    void listSavedDiscussionRubrics().then((list) => setSavedRubrics(list));
  }, [isHostView, isInstructorLoggedIn]);

  useEffect(() => {
    if (!activeCol) return;
    const existing = pitchState.teacherScoresByColumn[activeCol.id] ?? {};
    const init: Record<string, number> = {};
    pitchState.rubric.forEach((c) => {
      init[c.id] =
        existing[c.id] !== undefined
          ? existing[c.id]
          : Number((c.maxPoints * 0.75).toFixed(2));
    });
    setTeacherDraft(init);
    // Only reset draft when switching group or rubric preset/criteria count, so live student vote polling never overwrites unsaved instructor scores
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [activeCol?.id, pitchState.rubricPreset, pitchState.rubric.length]);

  // Student profile + vote/contrib states
  const savedProfile = useMemo(() => getSavedDiscussionStudentProfile(), []);
  const [studentCode, setStudentCode] = useState(savedProfile.studentCode);
  const [studentName, setStudentName] = useState(savedProfile.authorName);
  const [studentScores, setStudentScores] = useState<Record<string, number>>({});
  const [questionText, setQuestionText] = useState('');
  const [submittingVote, setSubmittingVote] = useState(false);
  const [studentFeedback, setStudentFeedback] = useState('');

  useEffect(() => {
    const init: Record<string, number> = {};
    pitchState.rubric.forEach((c) => {
      init[c.id] = Number((c.maxPoints * 0.75).toFixed(2));
    });
    setStudentScores(init);
  }, [activeCol?.id, pitchState.rubric]);

  const isPresentingMember = useMemo(() => {
    const code = studentCode.trim().toUpperCase();
    if (!code) return false;
    return activeMembers.some((m) => m.studentCode.trim().toUpperCase() === code);
  }, [activeMembers, studentCode]);

  const [allocations, setAllocations] = useState<Record<string, number>>({});
  const [contribNote, setContribNote] = useState('');
  const [submittingContrib, setSubmittingContrib] = useState(false);

  useEffect(() => {
    if (activeMembers.length === 0) {
      setAllocations({});
      return;
    }
    const equal = Math.floor(100 / activeMembers.length);
    const next: Record<string, number> = {};
    activeMembers.forEach((m, idx) => {
      const key = m.studentCode || m.studentName;
      next[key] =
        idx === activeMembers.length - 1
          ? 100 - equal * (activeMembers.length - 1)
          : equal;
    });
    setAllocations(next);
  }, [activeMembers]);

  const contribSum = useMemo(
    () => Object.values(allocations).reduce((s, v) => s + (Number(v) || 0), 0),
    [allocations],
  );

  const pitchResult = useMemo(() => {
    if (!activeCol) return null;
    const mergedPitch: DiscussionPitchState = isHostView
      ? {
          ...pitchState,
          teacherScoresByColumn: {
            ...pitchState.teacherScoresByColumn,
            [activeCol.id]: teacherDraft,
          },
        }
      : pitchState;
    return computeColumnPitchResult(
      activeCol,
      posts,
      mergedPitch,
      pitchVotes,
      pitchContributions,
      2.0,
    );
  }, [activeCol, isHostView, pitchContributions, pitchState, pitchVotes, posts, teacherDraft]);

  const voteCount = activeCol ? (board.pitchVoteCounts?.[activeCol.id] ?? 0) : 0;
  const colQuestions = activeCol
    ? (board.pitchQuestionsByColumn?.[activeCol.id] ?? [])
    : [];

  const handleSelectGroup = async (colId: string) => {
    await onUpdatePitchState({
      activeColumnId: colId,
      phase: 'PITCHING',
      timerStartedAt: new Date().toISOString(),
    });
  };

  const handleRandomGroup = () => {
    if (board.columns.length === 0) return;
    const unpresented = board.columns.filter(
      (c) => !pitchState.completedColumnIds.includes(c.id),
    );
    const pool = unpresented.length > 0 ? unpresented : board.columns;
    let step = 0;
    const totalSteps = 12;
    const interval = window.setInterval(() => {
      const picked = pool[step % pool.length];
      setRouletteColId(picked.id);
      step++;
      if (step >= totalSteps) {
        window.clearInterval(interval);
        const winner = pool[Math.floor(Math.random() * pool.length)];
        setRouletteColId(null);
        void handleSelectGroup(winner.id);
      }
    }, 95);
  };

  const handleSwitchPreset = async (value: string) => {
    if (value.startsWith('SAVED:')) {
      const savedId = value.slice(6);
      const found = savedRubrics.find((r) => r.id === savedId);
      if (found) {
        setRubricEditorOpen(false);
        await onUpdatePitchState({
          rubricPreset: 'CUSTOM',
          rubric: found.rubric,
        });
      }
      return;
    }
    const preset = value as DiscussionPitchRubricPreset;
    if (preset === 'CUSTOM') {
      setDraftRubric(pitchState.rubric.map((c) => ({ ...c })));
      setRubricEditorOpen(true);
      return;
    }
    const nextRubric =
      preset === 'RUBRIC_4' ? RUBRIC_4_PRESENTATION : RUBRIC_DISCUSSION_PITCH;
    setRubricEditorOpen(false);
    await onUpdatePitchState({
      rubricPreset: preset,
      rubric: nextRubric,
    });
  };

  const handleSaveCustomRubric = async () => {
    const cleaned = draftRubric
      .map((c, idx) => ({
        id: c.id || `crit_${Date.now().toString(36)}_${idx}`,
        label: c.label.trim() || `Tiêu chí ${idx + 1}`,
        maxPoints: Math.max(0.5, Math.min(10, Number(c.maxPoints) || 1)),
      }))
      .slice(0, 12);
    if (cleaned.length === 0) return;
    setSavingRubric(true);
    await onUpdatePitchState({
      rubricPreset: 'CUSTOM',
      rubric: cleaned,
    });
    if (isInstructorLoggedIn) {
      const titleToSave =
        rubricTitleDraft.trim() || `Rubric (${board.title.slice(0, 40)})`;
      const savedRes = await saveDiscussionRubric({
        id: editingSavedRubricId || undefined,
        title: titleToSave,
        rubric: cleaned,
      });
      if (savedRes.ok && savedRes.rubricItem) {
        const list = await listSavedDiscussionRubrics();
        setSavedRubrics(list);
        setEditingSavedRubricId(savedRes.rubricItem.id);
      }
    }
    setSavingRubric(false);
    setRubricEditorOpen(false);
  };

  const handleDeleteSavedRubric = async (id: string) => {
    const res = await deleteSavedDiscussionRubric(id);
    if (res.ok) {
      setSavedRubrics((prev) => prev.filter((r) => r.id !== id));
      if (editingSavedRubricId === id) {
        setEditingSavedRubricId('');
      }
    }
  };

  const handleSaveTeacherAndReveal = async (reveal: boolean) => {
    if (!activeCol) return;
    setSavingTeacher(true);
    const nextCompleted = reveal
      ? Array.from(new Set([...pitchState.completedColumnIds, activeCol.id]))
      : pitchState.completedColumnIds;
    await onUpdatePitchState({
      phase: reveal ? 'REVEALED' : 'PITCHING',
      completedColumnIds: nextCompleted,
      teacherScoresByColumn: {
        ...pitchState.teacherScoresByColumn,
        [activeCol.id]: teacherDraft,
      },
    });
    setSavingTeacher(false);
  };

  const handleStudentVoteSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!activeCol) return;
    const code = studentCode.trim().toUpperCase();
    if (!code) {
      setStudentFeedback('Vui lòng nhập MSSV của bạn để gửi phiếu chấm.');
      return;
    }
    saveDiscussionStudentProfile({
      authorName: studentName.trim() || savedProfile.authorName,
      studentCode: code,
      groupName: savedProfile.groupName,
    });
    setSubmittingVote(true);
    setStudentFeedback('');
    const ok = await onSubmitVote({
      columnId: activeCol.id,
      voterCode: code,
      voterName: studentName.trim() || code,
      scores: studentScores,
      questionText: questionText.trim(),
    });
    setSubmittingVote(false);
    if (ok) {
      setQuestionText('');
      setStudentFeedback(
        '✓ Đã ghi nhận điểm chấm Rubric của bạn' +
          (questionText.trim() ? ' kèm câu hỏi phản biện (+0.25đ gợi ý thưởng)!' : '!'),
      );
    }
  };

  const handleStudentContribSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!activeCol) return;
    const code = studentCode.trim().toUpperCase();
    if (!code) {
      setStudentFeedback('Vui lòng nhập MSSV của bạn.');
      return;
    }
    if (Math.abs(contribSum - 100) > 0.5) {
      setStudentFeedback('Tổng tỷ lệ % đóng góp phải đúng bằng 100%.');
      return;
    }
    setSubmittingContrib(true);
    setStudentFeedback('');
    const ok = await onSubmitContrib({
      columnId: activeCol.id,
      raterCode: code,
      allocations,
      note: contribNote.trim(),
    });
    setSubmittingContrib(false);
    if (ok) {
      setStudentFeedback('✓ Đã ghi nhận đánh giá % đóng góp nội bộ nhóm!');
    }
  };

  const formatClock = (sec: number) => {
    const m = Math.floor(sec / 60);
    const s = sec % 60;
    return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
  };

  return (
    <div className="fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-xs flex items-end sm:items-center justify-center p-0 sm:p-4 overflow-y-auto">
      <div className="bg-white rounded-t-3xl sm:rounded-3xl border border-slate-200 shadow-2xl w-full max-w-6xl max-h-[94dvh] flex flex-col overflow-hidden">
        {/* Top Stage Header */}
        <div className="px-4 sm:px-6 py-3.5 bg-gradient-to-r from-indigo-900 via-brand-900 to-slate-900 text-white flex flex-wrap items-center justify-between gap-3 shrink-0">
          <div className="flex items-center gap-2.5 min-w-0">
            <span className="w-9 h-9 rounded-xl bg-amber-400 text-slate-900 flex items-center justify-center shrink-0">
              <Mic className="w-5 h-5" />
            </span>
            <div className="min-w-0">
              <div className="flex items-center gap-2">
                <h3 className="text-sm sm:text-base font-black truncate">
                  Sân Khấu Trình Bày &amp; Chấm Rubric Live
                </h3>
                {pitchState.phase === 'PITCHING' && (
                  <span className="px-2 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-extrabold animate-pulse">
                    ĐANG BÁO CÁO
                  </span>
                )}
                {pitchState.phase === 'REVEALED' && (
                  <span className="px-2 py-0.5 rounded-full bg-emerald-500 text-white text-[10px] font-extrabold">
                    ĐÃ CÔNG BỐ ĐIỂM
                  </span>
                )}
              </div>
              <p className="text-[11px] text-indigo-200 truncate">
                {activeCol ? `Nhóm đang chọn: ${activeCol.title}` : 'Chọn nhóm lên trình bày'} •{' '}
                {voteCount} phiếu chấm từ lớp
              </p>
            </div>
          </div>

          <div className="flex items-center gap-2 shrink-0">
            <div
              className={`px-3 py-1.5 rounded-xl font-mono text-sm font-black flex items-center gap-1.5 ${
                remainingSec <= 30 && pitchState.timerStartedAt
                  ? 'bg-rose-600 text-white animate-pulse'
                  : 'bg-white/15 text-amber-300'
              }`}
            >
              <Clock className="w-4 h-4" />
              <span>{formatClock(remainingSec)}</span>
            </div>

            {isHostView && (
              <button
                type="button"
                onClick={handleRandomGroup}
                className="h-9 px-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-black inline-flex items-center gap-1.5"
              >
                <Dices className="w-4 h-4" />
                <span className="hidden sm:inline">Quay ngẫu nhiên</span>
              </button>
            )}

            <button
              type="button"
              onClick={onClose}
              className="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white"
              aria-label="Đóng sân khấu"
            >
              <X className="w-4 h-4" />
            </button>
          </div>
        </div>

        {/* Host Group Selector & Timer Bar */}
        {isHostView && (
          <div className="px-4 sm:px-6 py-2.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 shrink-0">
            <div className="flex items-center gap-1.5 overflow-x-auto pb-0.5">
              {board.columns.map((col) => {
                const isSelected = activeCol?.id === col.id;
                const isRoulette = rouletteColId === col.id;
                const isDone = pitchState.completedColumnIds.includes(col.id);
                return (
                  <button
                    key={col.id}
                    type="button"
                    onClick={() => void handleSelectGroup(col.id)}
                    className={`h-8 px-3 rounded-xl text-xs font-extrabold inline-flex items-center gap-1.5 whitespace-nowrap transition ${
                      isRoulette
                        ? 'bg-amber-400 text-slate-900 ring-2 ring-amber-500 scale-105'
                        : isSelected
                          ? 'bg-brand-600 text-white shadow-xs'
                          : isDone
                            ? 'bg-emerald-50 border border-emerald-200 text-emerald-800'
                            : 'bg-white border border-slate-200 text-ink-700 hover:bg-slate-100'
                    }`}
                  >
                    {isDone && <CheckCircle2 className="w-3.5 h-3.5 text-emerald-600" />}
                    <span>{col.title}</span>
                  </button>
                );
              })}
            </div>

            <div className="flex flex-wrap items-center gap-1.5">
              <select
                value={pitchState.rubricPreset}
                onChange={(e) => void handleSwitchPreset(e.target.value)}
                aria-label="Chọn bộ Rubric"
                className="h-8 px-2.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-ink-800 max-w-[230px]"
              >
                <option value="DISCUSSION_PITCH">Rubric Thảo luận nhanh (40/15/25/20)</option>
                <option value="RUBRIC_4">Rubric 4 Thuyết trình Đồ án</option>
                <option value="CUSTOM">Rubric Tùy chỉnh hiện tại</option>
                {savedRubrics.length > 0 && (
                  <optgroup label="Rubric đã lưu của tôi">
                    {savedRubrics.map((r) => (
                      <option key={r.id} value={`SAVED:${r.id}`}>
                        ★ {r.title} ({r.rubric.length} tiêu chí)
                      </option>
                    ))}
                  </optgroup>
                )}
              </select>

              <button
                type="button"
                onClick={() => {
                  if (!rubricEditorOpen) {
                    setDraftRubric(pitchState.rubric.map((c) => ({ ...c })));
                  }
                  setRubricEditorOpen((v) => !v);
                }}
                className={`h-8 px-2.5 rounded-xl border text-xs font-bold inline-flex items-center gap-1 transition ${
                  rubricEditorOpen
                    ? 'bg-indigo-600 border-indigo-600 text-white'
                    : 'bg-white border-slate-200 text-indigo-700 hover:bg-indigo-50'
                }`}
              >
                <Edit3 className="w-3 h-3" />
                <span>Sửa / Tạo Rubric</span>
              </button>

              <select
                value={pitchState.timerSeconds}
                onChange={(e) =>
                  void onUpdatePitchState({
                    timerSeconds: Number(e.target.value),
                    timerStartedAt: new Date().toISOString(),
                  })
                }
                aria-label="Thời gian trình bày"
                className="h-8 px-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-ink-800"
              >
                <option value={120}>2 phút</option>
                <option value={180}>3 phút</option>
                <option value={300}>5 phút</option>
                <option value={600}>10 phút</option>
              </select>

              <button
                type="button"
                onClick={() =>
                  void onUpdatePitchState({
                    timerStartedAt: pitchState.timerStartedAt ? null : new Date().toISOString(),
                  })
                }
                className="h-8 px-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-xs font-bold text-ink-700 inline-flex items-center gap-1"
              >
                {pitchState.timerStartedAt ? (
                  <>
                    <Square className="w-3 h-3 text-rose-600" /> Dừng giờ
                  </>
                ) : (
                  <>
                    <Play className="w-3 h-3 text-emerald-600" /> Bắt đầu
                  </>
                )}
              </button>

              {pitchState.phase !== 'IDLE' && (
                <button
                  type="button"
                  onClick={() =>
                    void onUpdatePitchState({ phase: 'IDLE', timerStartedAt: null })
                  }
                  className="h-8 px-2.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold"
                >
                  Đóng sân khấu
                </button>
              )}
            </div>
          </div>
        )}

        {/* Inline Custom Rubric Editor Panel (Host only) */}
        {isHostView && rubricEditorOpen && (
          <div className="px-4 sm:px-6 py-3.5 bg-indigo-50/70 border-b border-indigo-200 space-y-3 shrink-0">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <div>
                <h4 className="text-xs sm:text-sm font-extrabold text-indigo-950">
                  Tạo / Chỉnh sửa Tiêu chí Rubric {isInstructorLoggedIn ? '(Tự động lưu theo tài khoản của bạn)' : ''}
                </h4>
                <p className="text-[11px] text-indigo-700">
                  Tổng điểm hiện tại:{' '}
                  <strong>
                    {draftRubric.reduce((s, c) => s + (Number(c.maxPoints) || 0), 0).toFixed(2)}đ
                  </strong>{' '}
                  (hệ thống tự quy đổi về thang 10 khi tính điểm thưởng).
                  {!isInstructorLoggedIn && (
                    <span className="ml-1 text-amber-700 font-semibold">
                      • Đăng nhập Giảng viên (/admin) để lưu Rubric dùng lại cho các buổi sau.
                    </span>
                  )}
                </p>
              </div>
              <div className="flex items-center gap-1.5">
                <button
                  type="button"
                  onClick={() =>
                    setDraftRubric((prev) => [
                      ...prev,
                      {
                        id: `crit_${Date.now().toString(36)}`,
                        label: `Tiêu chí ${prev.length + 1}`,
                        maxPoints: 2.0,
                      },
                    ])
                  }
                  className="h-8 px-3 rounded-xl bg-white border border-indigo-300 hover:bg-indigo-100 text-indigo-800 text-xs font-extrabold inline-flex items-center gap-1"
                >
                  <Plus className="w-3.5 h-3.5" /> Thêm tiêu chí
                </button>
                <button
                  type="button"
                  disabled={savingRubric}
                  onClick={() => void handleSaveCustomRubric()}
                  className="h-8 px-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-xs font-extrabold inline-flex items-center gap-1.5"
                >
                  <Save className="w-3.5 h-3.5" />
                  {savingRubric ? 'Đang lưu...' : isInstructorLoggedIn ? 'Lưu & Dùng Rubric' : 'Áp dụng cho bảng'}
                </button>
              </div>
            </div>

            {isInstructorLoggedIn && (
              <div className="flex flex-wrap items-center gap-2">
                <input
                  type="text"
                  value={rubricTitleDraft}
                  onChange={(e) => setRubricTitleDraft(e.target.value)}
                  placeholder="Tên bộ Rubric cá nhân (VD: Rubric Phản biện Kinh tế Vi mô)..."
                  className="flex-1 min-w-[220px] h-8 px-3 rounded-xl border border-indigo-200 bg-white text-xs font-bold text-ink-900"
                />
                {savedRubrics.length > 0 && (
                  <div className="flex flex-wrap items-center gap-1.5">
                    {savedRubrics.map((sr) => (
                      <span
                        key={sr.id}
                        className="inline-flex items-center gap-1 pl-2.5 pr-1 py-1 rounded-lg bg-white border border-indigo-200 text-[11px] font-bold text-indigo-900"
                      >
                        <button
                          type="button"
                          onClick={() => {
                            setEditingSavedRubricId(sr.id);
                            setRubricTitleDraft(sr.title);
                            setDraftRubric(sr.rubric.map((c) => ({ ...c })));
                          }}
                          className="hover:underline"
                          title="Nạp bộ Rubric này để chỉnh sửa"
                        >
                          {sr.title}
                        </button>
                        <button
                          type="button"
                          onClick={() => void handleDeleteSavedRubric(sr.id)}
                          title="Xóa bộ Rubric đã lưu"
                          className="p-0.5 text-rose-500 hover:bg-rose-50 rounded"
                        >
                          <X className="w-3 h-3" />
                        </button>
                      </span>
                    ))}
                  </div>
                )}
              </div>
            )}

            <div className="grid grid-cols-1 md:grid-cols-2 gap-2 max-h-44 overflow-y-auto pr-1">
              {draftRubric.map((crit, idx) => (
                <div
                  key={crit.id}
                  className="flex items-center gap-1.5 bg-white rounded-xl border border-indigo-100 p-2"
                >
                  <input
                    type="text"
                    value={crit.label}
                    onChange={(e) => {
                      const val = e.target.value;
                      setDraftRubric((prev) =>
                        prev.map((c, i) => (i === idx ? { ...c, label: val } : c)),
                      );
                    }}
                    placeholder="Tên tiêu chí..."
                    className="flex-1 h-8 px-2.5 rounded-lg border border-slate-200 text-xs font-bold text-ink-900"
                  />
                  <input
                    type="number"
                    step="0.5"
                    min="0.5"
                    max="10"
                    value={crit.maxPoints}
                    onChange={(e) => {
                      const val = Math.max(0.5, Math.min(10, Number(e.target.value) || 1));
                      setDraftRubric((prev) =>
                        prev.map((c, i) => (i === idx ? { ...c, maxPoints: val } : c)),
                      );
                    }}
                    title="Điểm tối đa"
                    className="w-16 h-8 px-2 rounded-lg border border-slate-200 text-right text-xs font-black text-indigo-700"
                  />
                  {draftRubric.length > 1 && (
                    <button
                      type="button"
                      onClick={() =>
                        setDraftRubric((prev) => prev.filter((_, i) => i !== idx))
                      }
                      title="Xóa tiêu chí"
                      className="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50"
                    >
                      <Trash2 className="w-3.5 h-3.5" />
                    </button>
                  )}
                </div>
              ))}
            </div>
          </div>
        )}

        {/* Main Content Grid: Left = Group's Board Cards, Right = Grading / Bottom Sheet */}
        <div className="flex-1 overflow-y-auto p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-5">
          {/* LEFT: Spotlight Group Work */}
          <div className="lg:col-span-6 space-y-3">
            <div className="flex items-center justify-between">
              <h4 className="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-brand-700 flex items-center gap-1.5">
                <Sparkles className="w-4 h-4" />
                Sản phẩm thảo luận của {activeCol?.title} ({activeColPosts.length} thẻ)
              </h4>
              {activeMembers.length > 0 && (
                <span className="text-[11px] font-bold text-ink-500 flex items-center gap-1">
                  <Users className="w-3.5 h-3.5" /> {activeMembers.length} thành viên
                </span>
              )}
            </div>

            {activeColPosts.length === 0 ? (
              <div className="rounded-2xl border border-dashed border-slate-300 p-6 text-center text-xs text-ink-500">
                Nhóm này chưa đăng thẻ nào lên bảng (hoặc đang trình bày trực tiếp).
              </div>
            ) : (
              <div className="space-y-3">
                {activeColPosts.map((p) => (
                  <div
                    key={p.id}
                    className="rounded-2xl border border-slate-200 bg-slate-50/70 p-3.5 space-y-2"
                  >
                    <div className="flex items-center justify-between text-[11px] text-ink-500 font-bold">
                      <span>{p.authorName}</span>
                      <span>❤️ {p.likeCount}</span>
                    </div>
                    {p.title && (
                      <h5 className="text-sm font-extrabold text-ink-900">
                        <MathText text={p.title} />
                      </h5>
                    )}
                    {p.content && (
                      <p className="text-xs text-ink-800 whitespace-pre-wrap leading-relaxed">
                        <MathText text={p.content} />
                      </p>
                    )}
                    {p.mediaImage && (
                      <img
                        src={p.mediaImage}
                        alt={p.title || 'Minh họa'}
                        className="rounded-xl max-h-56 w-full object-contain bg-white border border-slate-200"
                      />
                    )}
                  </div>
                ))}
              </div>
            )}

            {/* Live Q&A Feed */}
            {colQuestions.length > 0 && (
              <div className="rounded-2xl border border-indigo-200 bg-indigo-50/50 p-3.5 space-y-2">
                <h5 className="text-xs font-extrabold text-indigo-900 flex items-center gap-1.5">
                  <MessageSquare className="w-3.5 h-3.5" />
                  Câu hỏi phản biện từ lớp ({colQuestions.length})
                </h5>
                <div className="space-y-1.5 max-h-48 overflow-y-auto">
                  {colQuestions.map((q) => (
                    <div
                      key={q.id}
                      className="rounded-xl bg-white border border-indigo-100 px-3 py-2 text-xs"
                    >
                      <span className="font-extrabold text-indigo-800">{q.voterName}: </span>
                      <span className="text-ink-800">{q.questionText}</span>
                    </div>
                  ))}
                </div>
              </div>
            )}
          </div>

          {/* RIGHT: Instructor Rubric Grading OR Student Voting / Internal Contrib */}
          <div className="lg:col-span-6 space-y-4">
            {isHostView ? (
              <div className="rounded-2xl border border-slate-200 bg-white p-4 space-y-3.5 shadow-2xs">
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <h4 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
                    <Award className="w-4 h-4 text-amber-600" />
                    Bảng Chấm Giảng Viên (70% GV + 30% Lớp)
                  </h4>
                  <label className="flex items-center gap-1.5 text-[11px] font-bold text-ink-700">
                    <input
                      type="checkbox"
                      checked={pitchState.enableInternalContrib}
                      onChange={(e) =>
                        void onUpdatePitchState({ enableInternalContrib: e.target.checked })
                      }
                    />
                    Mở đánh giá % đóng góp nội bộ
                  </label>
                </div>

                {/* Rubric Criteria Rows */}
                <div className="space-y-3">
                  {pitchState.rubric.map((crit) => {
                    const val = teacherDraft[crit.id] ?? 0;
                    const quickSteps = [
                      { label: 'Kém (0%)', pct: 0 },
                      { label: 'TB (50%)', pct: 0.5 },
                      { label: 'Khá (75%)', pct: 0.75 },
                      { label: 'Tốt (100%)', pct: 1 },
                    ];
                    return (
                      <div
                        key={crit.id}
                        className="rounded-xl border border-slate-200 p-3 space-y-2 bg-slate-50/50"
                      >
                        <div className="flex items-center justify-between gap-2">
                          <span className="text-xs font-extrabold text-ink-900">
                            {crit.label}{' '}
                            <span className="text-ink-400 font-semibold">
                              (tối đa {crit.maxPoints}đ)
                            </span>
                          </span>
                          <input
                            type="number"
                            step="0.25"
                            min="0"
                            max={crit.maxPoints}
                            value={val}
                            onChange={(e) =>
                              setTeacherDraft((prev) => ({
                                ...prev,
                                [crit.id]: Math.max(
                                  0,
                                  Math.min(crit.maxPoints, Number(e.target.value) || 0),
                                ),
                              }))
                            }
                            className="w-16 h-7 px-2 rounded-lg border border-slate-300 text-right text-xs font-black text-brand-700 bg-white"
                          />
                        </div>
                        <div className="grid grid-cols-4 gap-1.5">
                          {quickSteps.map((st) => {
                            const targetVal = Number((crit.maxPoints * st.pct).toFixed(2));
                            const active = Math.abs(val - targetVal) < 0.05;
                            return (
                              <button
                                key={st.label}
                                type="button"
                                onClick={() =>
                                  setTeacherDraft((prev) => ({ ...prev, [crit.id]: targetVal }))
                                }
                                className={`h-7 rounded-lg text-[10px] font-extrabold border transition ${
                                  active
                                    ? 'bg-brand-600 border-brand-600 text-white'
                                    : 'bg-white border-slate-200 text-ink-700 hover:bg-slate-100'
                                }`}
                              >
                                {st.label}
                              </button>
                            );
                          })}
                        </div>
                      </div>
                    );
                  })}
                </div>

                {/* Live Result & Process Bonus Preview */}
                {pitchResult && (
                  <div className="rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-200 p-3.5 space-y-2">
                    <div className="grid grid-cols-3 gap-2 text-center">
                      <div className="bg-white rounded-xl p-2 border border-emerald-100">
                        <p className="text-[10px] font-bold text-ink-500">Điểm GV</p>
                        <p className="text-base font-black text-brand-700">
                          {pitchResult.summary.teacherTotal}/{pitchResult.summary.maxTotal}
                        </p>
                      </div>
                      <div className="bg-white rounded-xl p-2 border border-emerald-100">
                        <p className="text-[10px] font-bold text-ink-500">
                          Trung vị lớp ({pitchResult.summary.voteCount})
                        </p>
                        <p className="text-base font-black text-indigo-700">
                          {pitchResult.summary.voteCount > 0
                            ? `${pitchResult.summary.classMedianTotal}/${pitchResult.summary.maxTotal}`
                            : 'Chưa có'}
                        </p>
                      </div>
                      <div className="bg-white rounded-xl p-2 border border-emerald-200">
                        <p className="text-[10px] font-bold text-emerald-700">
                          Quy đổi Điểm cộng
                        </p>
                        <p className="text-base font-black text-emerald-700">
                          +{pitchResult.groupBaseBonus}đ
                        </p>
                      </div>
                    </div>

                    {pitchResult.memberResults.length > 0 && (
                      <div className="pt-1 space-y-1">
                        <p className="text-[11px] font-extrabold text-emerald-950">
                          Điểm từng thành viên sau quy đổi % đóng góp:
                        </p>
                        <div className="max-h-32 overflow-y-auto space-y-1">
                          {pitchResult.memberResults.map((m) => (
                            <div
                              key={m.studentCode || m.studentName}
                              className="flex items-center justify-between text-[11px] bg-white/90 px-2.5 py-1 rounded-lg border border-emerald-100"
                            >
                              <span className="font-bold text-ink-800 truncate">
                                {m.studentCode} • {m.studentName}
                              </span>
                              <span className="font-mono font-extrabold text-emerald-700 shrink-0">
                                {m.avgContributionPct}% → +{m.bonusPoints}đ
                              </span>
                            </div>
                          ))}
                        </div>
                      </div>
                    )}
                  </div>
                )}

                <div className="flex flex-wrap items-center justify-end gap-2 pt-1">
                  <button
                    type="button"
                    disabled={savingTeacher}
                    onClick={() => void handleSaveTeacherAndReveal(false)}
                    className="h-9 px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-extrabold text-ink-800"
                  >
                    Lưu nháp (Ẩn điểm)
                  </button>
                  <button
                    type="button"
                    disabled={savingTeacher}
                    onClick={() => void handleSaveTeacherAndReveal(true)}
                    className="h-9 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold inline-flex items-center gap-1.5 shadow-xs"
                  >
                    <Eye className="w-3.5 h-3.5" />
                    {savingTeacher ? 'Đang lưu...' : 'Lưu & Công bố điểm'}
                  </button>
                </div>
              </div>
            ) : (
              /* STUDENT VIEW: Revealed Results + Peer Voting OR Internal Contribution */
              <div className="space-y-4">
                {pitchState.phase === 'REVEALED' && pitchResult && (
                  <div className="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 space-y-2">
                    <h4 className="text-xs font-extrabold uppercase tracking-wider text-emerald-800">
                      🎉 Kết quả công bố cho {activeCol?.title}
                    </h4>
                    <div className="flex items-center justify-between">
                      <span className="text-xs font-bold text-ink-700">
                        Điểm tổng hợp Rubric (70% GV + 30% Lớp):
                      </span>
                      <span className="text-lg font-black text-emerald-700">
                        {pitchResult.summary.scale10Score}/10 → +{pitchResult.groupBaseBonus}đ quá trình
                      </span>
                    </div>
                  </div>
                )}

                {/* Student Identity Row */}
                <div className="rounded-2xl border border-slate-200 bg-slate-50 p-3.5 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                  <div>
                    <label className="block text-[11px] font-bold text-ink-700 mb-1">
                      MSSV của bạn *
                    </label>
                    <input
                      type="text"
                      value={studentCode}
                      onChange={(e) => setStudentCode(e.target.value)}
                      placeholder="VD: 22000105"
                      className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-white text-xs font-mono font-bold"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-ink-700 mb-1">
                      Họ và tên
                    </label>
                    <input
                      type="text"
                      value={studentName}
                      onChange={(e) => setStudentName(e.target.value)}
                      placeholder="VD: Nguyễn Văn A"
                      className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-white text-xs font-semibold"
                    />
                  </div>
                </div>

                {isPresentingMember ? (
                  /* INTERNAL GROUP CONTRIBUTION % FORM */
                  pitchState.enableInternalContrib ? (
                    <form
                      onSubmit={(e) => void handleStudentContribSubmit(e)}
                      className="rounded-2xl border-2 border-indigo-200 bg-indigo-50/40 p-4 space-y-3"
                    >
                      <div className="flex items-center justify-between gap-2">
                        <h4 className="text-xs sm:text-sm font-extrabold text-indigo-950">
                          Đánh giá % Đóng góp Nội bộ ({activeCol?.title})
                        </h4>
                        <span
                          className={`text-xs font-black ${
                            Math.abs(contribSum - 100) <= 0.5
                              ? 'text-emerald-700'
                              : 'text-rose-600'
                          }`}
                        >
                          Tổng: {contribSum.toFixed(0)}% / 100%
                        </span>
                      </div>
                      <p className="text-[11px] text-indigo-800">
                        Bạn là thành viên của nhóm đang trình bày nên không tự chấm chéo. Hãy chia 100% mức độ đóng góp công bằng cho các thành viên trong nhóm mình:
                      </p>
                      <div className="space-y-2">
                        {activeMembers.map((m) => {
                          const key = m.studentCode || m.studentName;
                          return (
                            <div
                              key={key}
                              className="flex items-center justify-between gap-2 bg-white rounded-xl px-3 py-2 border border-indigo-100"
                            >
                              <span className="text-xs font-bold text-ink-900 truncate">
                                {m.studentCode} • {m.studentName}
                              </span>
                              <div className="flex items-center gap-1 shrink-0">
                                <input
                                  type="number"
                                  min="0"
                                  max="100"
                                  value={allocations[key] ?? 0}
                                  onChange={(e) =>
                                    setAllocations((prev) => ({
                                      ...prev,
                                      [key]: Math.max(
                                        0,
                                        Math.min(100, Number(e.target.value) || 0),
                                      ),
                                    }))
                                  }
                                  className="w-16 h-8 px-2 rounded-lg border border-slate-300 text-right text-xs font-black"
                                />
                                <span className="text-xs font-bold text-ink-500">%</span>
                              </div>
                            </div>
                          );
                        })}
                      </div>
                      <input
                        type="text"
                        value={contribNote}
                        onChange={(e) => setContribNote(e.target.value)}
                        placeholder="Ghi chú phân công (tùy chọn)..."
                        className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-white text-xs"
                      />
                      <button
                        type="submit"
                        disabled={submittingContrib}
                        className="w-full h-10 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold"
                      >
                        {submittingContrib ? 'Đang gửi...' : 'Gửi Đánh giá % Đóng góp Nội bộ'}
                      </button>
                    </form>
                  ) : (
                    <div className="rounded-2xl border border-slate-200 bg-slate-50 p-5 text-center text-xs text-ink-600">
                      Bạn thuộc nhóm đang trình bày. Hãy lắng nghe nhận xét từ lớp &amp; Giảng viên!
                    </div>
                  )
                ) : (
                  /* AUDIENCE PEER GRADING + Q&A FORM */
                  <form
                    onSubmit={(e) => void handleStudentVoteSubmit(e)}
                    className="rounded-2xl border border-slate-200 bg-white p-4 space-y-3"
                  >
                    <div className="flex items-center justify-between gap-2">
                      <h4 className="text-xs sm:text-sm font-extrabold text-ink-900">
                        Chấm điểm Rubric cho {activeCol?.title}
                      </h4>
                      <span className="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold">
                        +{pitchState.audienceBonusPoints}đ gợi ý thưởng
                      </span>
                    </div>

                    <div className="space-y-2.5">
                      {pitchState.rubric.map((crit) => {
                        const val = studentScores[crit.id] ?? 0;
                        const levels = [
                          { label: 'Kém', pct: 0 },
                          { label: 'TB', pct: 0.5 },
                          { label: 'Khá', pct: 0.75 },
                          { label: 'Tốt', pct: 1 },
                        ];
                        return (
                          <div
                            key={crit.id}
                            className="rounded-xl border border-slate-200 p-2.5 space-y-1.5 bg-slate-50/40"
                          >
                            <div className="flex items-center justify-between text-xs">
                              <span className="font-bold text-ink-900">{crit.label}</span>
                              <span className="font-mono font-extrabold text-brand-700">
                                {val}/{crit.maxPoints}đ
                              </span>
                            </div>
                            <div className="grid grid-cols-4 gap-1.5">
                              {levels.map((lv) => {
                                const target = Number((crit.maxPoints * lv.pct).toFixed(2));
                                const active = Math.abs(val - target) < 0.05;
                                return (
                                  <button
                                    key={lv.label}
                                    type="button"
                                    onClick={() =>
                                      setStudentScores((prev) => ({
                                        ...prev,
                                        [crit.id]: target,
                                      }))
                                    }
                                    className={`h-8 rounded-lg text-[11px] font-extrabold border transition ${
                                      active
                                        ? 'bg-brand-600 border-brand-600 text-white'
                                        : 'bg-white border-slate-200 text-ink-700 hover:bg-slate-100'
                                    }`}
                                  >
                                    {lv.label}
                                  </button>
                                );
                              })}
                            </div>
                          </div>
                        );
                      })}
                    </div>

                    <div>
                      <label className="block text-[11px] font-bold text-ink-700 mb-1">
                        Câu hỏi phản biện / Góp ý cho nhóm (tùy chọn)
                      </label>
                      <textarea
                        rows={2}
                        value={questionText}
                        onChange={(e) => setQuestionText(e.target.value)}
                        placeholder="Đặt câu hỏi phản biện trực tiếp lên màn chiếu..."
                        className="w-full p-2.5 rounded-xl border border-slate-200 text-xs"
                      />
                    </div>

                    <button
                      type="submit"
                      disabled={submittingVote}
                      className="w-full h-10 rounded-xl bg-rose-600 hover:bg-rose-700 disabled:opacity-50 text-white text-xs font-extrabold inline-flex items-center justify-center gap-1.5 shadow-sm"
                    >
                      <Send className="w-3.5 h-3.5" />
                      {submittingVote ? 'Đang gửi phiếu...' : 'Gửi điểm chấm & Phản biện'}
                    </button>
                  </form>
                )}

                {studentFeedback && (
                  <div
                    className={`p-3 rounded-xl text-xs font-bold ${
                      studentFeedback.startsWith('✓')
                        ? 'bg-emerald-50 border border-emerald-200 text-emerald-800'
                        : 'bg-rose-50 border border-rose-200 text-rose-700'
                    }`}
                  >
                    {studentFeedback}
                  </div>
                )}
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
};

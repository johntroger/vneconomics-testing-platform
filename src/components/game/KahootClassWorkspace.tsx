import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  Copy,
  Edit3,
  FolderPlus,
  Layers,
  Play,
  Plus,
  School,
  Trash2,
  Users,
  X,
} from 'lucide-react';
import {
  deleteKahootClass,
  deleteKahootQuiz,
  duplicateKahootQuiz,
  fetchKahootQuizDetail,
  launchKahootQuiz,
  saveKahootClass,
} from '../../services/gameApi';
import type {
  KahootClassColor,
  KahootClassItem,
  KahootQuizDetail,
  KahootQuizSummary,
} from '../../types/game';
import { unlockGameAudio } from '../../utils/gameAudio';

const CLASS_COLORS: Array<{
  id: KahootClassColor;
  label: string;
  pillActive: string;
  dot: string;
}> = [
  {
    id: 'indigo',
    label: 'Chàm',
    pillActive: 'bg-indigo-600 text-white border-indigo-600 shadow-sm',
    dot: 'bg-indigo-500',
  },
  {
    id: 'emerald',
    label: 'Ngọc',
    pillActive: 'bg-emerald-600 text-white border-emerald-600 shadow-sm',
    dot: 'bg-emerald-500',
  },
  {
    id: 'violet',
    label: 'Tím',
    pillActive: 'bg-violet-600 text-white border-violet-600 shadow-sm',
    dot: 'bg-violet-500',
  },
  {
    id: 'amber',
    label: 'Vàng',
    pillActive: 'bg-amber-500 text-slate-950 border-amber-500 shadow-sm',
    dot: 'bg-amber-500',
  },
  {
    id: 'rose',
    label: 'Hồng',
    pillActive: 'bg-rose-600 text-white border-rose-600 shadow-sm',
    dot: 'bg-rose-500',
  },
  {
    id: 'cyan',
    label: 'Xanh biển',
    pillActive: 'bg-cyan-600 text-white border-cyan-600 shadow-sm',
    dot: 'bg-cyan-500',
  },
];

interface KahootClassWorkspaceProps {
  classes: KahootClassItem[];
  quizzes: KahootQuizSummary[];
  selectedClassId: string;
  activeQuizId: string;
  loading?: boolean;
  onSelectClass: (classId: string) => void;
  onRefresh: (preferredClassId?: string) => Promise<void>;
  onCreateNewQuizInClass: (classId: string) => void;
  onEditQuiz: (quiz: KahootQuizDetail) => void;
  onNotify: (msg: string) => void;
  onError: (msg: string) => void;
  classModalExternalOpen?: boolean;
  onCloseExternalClassModal?: () => void;
  onAfterCreateClass?: (created: KahootClassItem) => void;
}

export const KahootClassWorkspace: React.FC<KahootClassWorkspaceProps> = ({
  classes,
  quizzes,
  selectedClassId,
  activeQuizId,
  loading = false,
  onSelectClass,
  onRefresh,
  onCreateNewQuizInClass,
  onEditQuiz,
  onNotify,
  onError,
  classModalExternalOpen = false,
  onCloseExternalClassModal,
  onAfterCreateClass,
}) => {
  const navigate = useNavigate();

  const [classModalOpen, setClassModalOpen] = useState(false);
  const [editingClassId, setEditingClassId] = useState('');
  const [clsName, setClsName] = useState('');
  const [clsCode, setClsCode] = useState('');
  const [clsSemester, setClsSemester] = useState('HK1 2026-2027');
  const [clsColor, setClsColor] = useState<KahootClassColor>('indigo');
  const [clsDesc, setClsDesc] = useState('');
  const [savingClass, setSavingClass] = useState(false);

  const [copyModalQuiz, setCopyModalQuiz] = useState<KahootQuizSummary | null>(null);
  const [copyTargetClassId, setCopyTargetClassId] = useState('');
  const [copyTitle, setCopyTitle] = useState('');
  const [copying, setCopying] = useState(false);
  const [launchingQuizId, setLaunchingQuizId] = useState<string | null>(null);
  const [loadingQuizId, setLoadingQuizId] = useState<string | null>(null);

  const isClassModalVisible = classModalOpen || classModalExternalOpen;
  const selectedClass = classes.find((c) => c.id === selectedClassId) ?? null;
  const visibleQuizzes = selectedClassId
    ? quizzes.filter((q) => q.classId === selectedClassId)
    : [];

  const openCreateClassModal = () => {
    setEditingClassId('');
    setClsName('');
    setClsCode('');
    setClsSemester('HK1 2026-2027');
    setClsColor(CLASS_COLORS[classes.length % CLASS_COLORS.length].id);
    setClsDesc('');
    setClassModalOpen(true);
  };

  const openEditClassModal = (c: KahootClassItem) => {
    setEditingClassId(c.id);
    setClsName(c.name);
    setClsCode(c.classCode);
    setClsSemester(c.semester || 'HK1 2026-2027');
    setClsColor(c.colorTheme || 'indigo');
    setClsDesc(c.description || '');
    setClassModalOpen(true);
  };

  const closeClassModal = () => {
    setClassModalOpen(false);
    onCloseExternalClassModal?.();
  };

  const handleSaveClass = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!clsName.trim()) {
      onError('Vui lòng nhập tên lớp học.');
      return;
    }
    setSavingClass(true);
    const res = await saveKahootClass({
      id: editingClassId || undefined,
      name: clsName.trim(),
      classCode: clsCode.trim(),
      semester: clsSemester.trim(),
      colorTheme: clsColor,
      description: clsDesc.trim(),
    });
    setSavingClass(false);
    if (!res.ok || !res.classItem) {
      onError(res.error ?? 'Không thể lưu lớp học.');
      return;
    }
    closeClassModal();
    await onRefresh(res.classItem.id);
    onNotify(
      editingClassId
        ? `Đã cập nhật lớp "${res.classItem.name}".`
        : `Đã tạo lớp "${res.classItem.name}"! Bạn có thể tạo nhiều bài thi trong lớp này.`,
    );
    if (!editingClassId) {
      onAfterCreateClass?.(res.classItem);
    }
  };

  const handleDeleteClass = async (c: KahootClassItem) => {
    const okConfirm = window.confirm(
      `Xóa lớp "${c.name}" và toàn bộ ${c.quizCount} bài thi Kahoot bên trong lớp này?`,
    );
    if (!okConfirm) return;
    const ok = await deleteKahootClass(c.id);
    if (ok) {
      await onRefresh();
      onNotify(`Đã xóa lớp "${c.name}".`);
    } else {
      onError('Không thể xóa lớp học này.');
    }
  };

  const handleEditQuizClick = async (q: KahootQuizSummary) => {
    setLoadingQuizId(q.id);
    const res = await fetchKahootQuizDetail(q.id);
    setLoadingQuizId(null);
    if (!res.ok || !res.quiz) {
      onError(res.error ?? 'Không tải được nội dung bài thi.');
      return;
    }
    onEditQuiz(res.quiz);
  };

  const handleLaunchQuizClick = async (q: KahootQuizSummary) => {
    void unlockGameAudio();
    setLaunchingQuizId(q.id);
    const res = await launchKahootQuiz(q.id);
    setLaunchingQuizId(null);
    if (!res.ok || !res.sessionId) {
      onError(res.error ?? 'Không thể mở phòng thi cho bài này.');
      return;
    }
    navigate(`/game/host/${res.sessionId}`);
  };

  const handleOpenCopyModal = (q: KahootQuizSummary) => {
    setCopyModalQuiz(q);
    setCopyTargetClassId(q.classId);
    setCopyTitle(`${q.title} (bản sao)`);
  };

  const handleConfirmCopyQuiz = async () => {
    if (!copyModalQuiz || !copyTargetClassId) return;
    setCopying(true);
    const res = await duplicateKahootQuiz(
      copyModalQuiz.id,
      copyTargetClassId,
      copyTitle.trim() || undefined,
    );
    setCopying(false);
    if (!res.ok) {
      onError(res.error ?? 'Không thể nhân bản bài thi.');
      return;
    }
    setCopyModalQuiz(null);
    await onRefresh(copyTargetClassId);
    onNotify('Đã nhân bản / sao chép bài thi thành công!');
  };

  const handleDeleteQuizClick = async (q: KahootQuizSummary) => {
    if (!window.confirm(`Xóa bài thi "${q.title}" khỏi lớp hiện tại?`)) return;
    const ok = await deleteKahootQuiz(q.id);
    if (ok) {
      await onRefresh(selectedClassId);
      onNotify(`Đã xóa bài thi "${q.title}".`);
    }
  };

  return (
    <div className="bg-gradient-to-br from-slate-50 via-white to-indigo-50/40 rounded-3xl border border-slate-200 p-4 sm:p-5 space-y-4 shadow-sm">
      {/* Header */}
      <div className="flex flex-wrap items-center justify-between gap-3">
        <div>
          <div className="text-sm font-black text-ink-900 flex items-center gap-2">
            <School className="w-4 h-4 text-indigo-600" />
            Quản lý Lớp học &amp; Bài thi Kahoot ({classes.length} lớp)
          </div>
          <p className="text-[11px] text-ink-500 mt-0.5">
            Tạo nhiều lớp học trong cùng một tài khoản; mỗi lớp quản lý nhiều bài thi Kahoot độc lập, mở phòng lấy PIN 1 chạm hoặc chép bài sang lớp khác.
          </p>
        </div>

        <button
          type="button"
          onClick={openCreateClassModal}
          className="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold flex items-center gap-1.5 shadow-sm transition"
        >
          <FolderPlus className="w-4 h-4" /> + Tạo Lớp mới
        </button>
      </div>

      {/* Classes Strip */}
      {classes.length === 0 ? (
        <div className="rounded-2xl border border-dashed border-indigo-200 bg-indigo-50/40 p-4 flex flex-wrap items-center justify-between gap-3">
          <div className="text-xs text-ink-700">
            <strong>Chưa có lớp học Kahoot nào.</strong> Hãy tạo lớp đầu tiên (VD: <em>K48 - Kinh tế Vi mô Sáng T2</em>) để tổ chức nhiều bài thi gọn gàng theo từng lớp.
          </div>
          <button
            type="button"
            onClick={openCreateClassModal}
            className="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shrink-0"
          >
            + Tạo Lớp đầu tiên
          </button>
        </div>
      ) : (
        <>
          <div className="flex flex-wrap items-center gap-2">
            {classes.map((cls) => {
              const isSelected = cls.id === selectedClassId;
              const spec =
                CLASS_COLORS.find((c) => c.id === cls.colorTheme) ?? CLASS_COLORS[0];
              return (
                <div
                  key={cls.id}
                  onClick={() => onSelectClass(cls.id)}
                  className={`group px-3.5 py-2 rounded-2xl border cursor-pointer flex items-center gap-2 transition text-xs font-bold ${
                    isSelected
                      ? spec.pillActive
                      : 'bg-white border-slate-200 text-ink-800 hover:border-indigo-300'
                  }`}
                >
                  <span
                    className={`w-2.5 h-2.5 rounded-full shrink-0 ${
                      isSelected ? 'bg-white' : spec.dot
                    }`}
                  />
                  <span className="max-w-[200px] truncate">{cls.name}</span>
                  {cls.classCode && (
                    <span
                      className={`px-1.5 py-0.5 rounded text-[10px] font-mono ${
                        isSelected ? 'bg-black/20 text-white' : 'bg-slate-100 text-slate-600'
                      }`}
                    >
                      {cls.classCode}
                    </span>
                  )}
                  <span
                    className={`px-1.5 py-0.5 rounded-md text-[10px] font-black ${
                      isSelected ? 'bg-white/25 text-white' : 'bg-indigo-50 text-indigo-700'
                    }`}
                  >
                    {cls.quizCount} bài
                  </span>
                </div>
              );
            })}
          </div>

          {/* Selected Class Detail & Quizzes Grid */}
          {selectedClass && (
            <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-3">
              <div className="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                <div className="min-w-0">
                  <div className="flex items-center gap-2 flex-wrap">
                    <h4 className="font-black text-sm text-ink-900">
                      {selectedClass.name}
                    </h4>
                    {selectedClass.semester && (
                      <span className="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11px] font-bold">
                        {selectedClass.semester}
                      </span>
                    )}
                    <button
                      type="button"
                      onClick={() => openEditClassModal(selectedClass)}
                      className="text-[11px] font-bold text-indigo-600 hover:underline flex items-center gap-0.5"
                    >
                      <Edit3 className="w-3 h-3" /> Sửa lớp
                    </button>
                    <button
                      type="button"
                      onClick={() => void handleDeleteClass(selectedClass)}
                      className="text-[11px] font-bold text-rose-500 hover:underline flex items-center gap-0.5"
                    >
                      <Trash2 className="w-3 h-3" /> Xóa lớp
                    </button>
                  </div>
                  {selectedClass.description && (
                    <p className="text-[11px] text-ink-500 mt-0.5">{selectedClass.description}</p>
                  )}
                </div>

                <button
                  type="button"
                  onClick={() => onCreateNewQuizInClass(selectedClass.id)}
                  className="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black flex items-center gap-1.5 shadow-sm transition shrink-0"
                >
                  <Plus className="w-4 h-4" /> Tạo bài thi mới trong lớp này
                </button>
              </div>

              {loading ? (
                <div className="py-4 text-center text-xs text-ink-500">
                  Đang tải danh sách bài thi của lớp...
                </div>
              ) : visibleQuizzes.length === 0 ? (
                <div className="py-5 px-4 rounded-xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-ink-500">
                  Lớp <strong>{selectedClass.name}</strong> chưa có bài thi nào được lưu. Hãy soạn câu hỏi ở Kahoot Studio phía dưới rồi bấm <strong>Lưu bài thi vào lớp</strong>!
                </div>
              ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
                  {visibleQuizzes.map((q) => {
                    const isEditing = q.id === activeQuizId;
                    return (
                      <div
                        key={q.id}
                        className={`rounded-2xl border p-3.5 flex flex-col justify-between gap-3 transition ${
                          isEditing
                            ? 'bg-indigo-50/70 border-indigo-400 ring-2 ring-indigo-500/20'
                            : 'bg-slate-50/60 border-slate-200 hover:border-indigo-300'
                        }`}
                      >
                        <div>
                          <div className="flex items-start justify-between gap-2">
                            <h5 className="font-extrabold text-sm text-ink-900 line-clamp-2">
                              {q.title}
                            </h5>
                            {isEditing && (
                              <span className="px-2 py-0.5 rounded-md bg-indigo-600 text-white text-[10px] font-black shrink-0">
                                Đang soạn
                              </span>
                            )}
                          </div>
                          <div className="flex flex-wrap items-center gap-1.5 mt-2 text-[11px] font-semibold text-ink-600">
                            <span className="px-2 py-0.5 rounded-md bg-white border border-slate-200 flex items-center gap-1">
                              <Layers className="w-3 h-3 text-indigo-500" /> {q.questionCount} câu
                            </span>
                            <span className="px-2 py-0.5 rounded-md bg-white border border-slate-200 flex items-center gap-1">
                              <Users className="w-3 h-3 text-violet-500" />{' '}
                              {q.gameMode === 'TEAM' ? 'Theo Đội' : 'Cá nhân'}
                            </span>
                            {q.playCount > 0 && (
                              <span className="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Đã thi {q.playCount} lần
                              </span>
                            )}
                          </div>
                        </div>

                        <div className="flex flex-wrap items-center gap-1.5 pt-2 border-t border-slate-200/70">
                          <button
                            type="button"
                            disabled={launchingQuizId === q.id}
                            onClick={() => void handleLaunchQuizClick(q)}
                            className="flex-1 py-1.5 px-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black flex items-center justify-center gap-1 shadow-xs disabled:opacity-50"
                          >
                            <Play className="w-3.5 h-3.5 fill-current" />
                            {launchingQuizId === q.id ? 'Đang mở...' : 'Mở thi ngay'}
                          </button>
                          <button
                            type="button"
                            disabled={loadingQuizId === q.id}
                            onClick={() => void handleEditQuizClick(q)}
                            className="py-1.5 px-2.5 rounded-xl bg-white border border-slate-200 hover:bg-indigo-50 hover:border-indigo-300 text-ink-800 text-xs font-bold flex items-center gap-1"
                            title="Nạp bài thi này vào Kahoot Studio để chỉnh sửa câu hỏi"
                          >
                            <Edit3 className="w-3.5 h-3.5" />
                            {loadingQuizId === q.id ? '...' : 'Sửa'}
                          </button>
                          <button
                            type="button"
                            onClick={() => handleOpenCopyModal(q)}
                            className="p-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-600"
                            title="Nhân bản hoặc chép sang lớp khác"
                          >
                            <Copy className="w-3.5 h-3.5" />
                          </button>
                          <button
                            type="button"
                            onClick={() => void handleDeleteQuizClick(q)}
                            className="p-1.5 rounded-xl bg-white border border-rose-200 hover:bg-rose-50 text-rose-500"
                            title="Xóa bài thi này"
                          >
                            <Trash2 className="w-3.5 h-3.5" />
                          </button>
                        </div>
                      </div>
                    );
                  })}
                </div>
              )}
            </div>
          )}
        </>
      )}

      {/* MODAL: CREATE / EDIT CLASS */}
      {isClassModalVisible && (
        <div className="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
          <div className="bg-white rounded-3xl max-w-md w-full shadow-2xl overflow-hidden text-ink-900">
            <div className="px-5 py-3.5 bg-gradient-to-r from-indigo-600 to-violet-600 text-white flex items-center justify-between">
              <div className="font-black text-sm sm:text-base flex items-center gap-2">
                <School className="w-5 h-5" />
                {editingClassId ? 'Chỉnh sửa Lớp học Kahoot' : 'Tạo Lớp học Kahoot mới'}
              </div>
              <button
                type="button"
                onClick={closeClassModal}
                className="p-1 rounded-xl hover:bg-white/20"
              >
                <X className="w-4 h-4" />
              </button>
            </div>
            <form onSubmit={handleSaveClass} className="p-5 space-y-3.5 text-xs">
              <div>
                <label className="block font-bold uppercase text-slate-500 mb-1">
                  Tên lớp học *
                </label>
                <input
                  type="text"
                  required
                  value={clsName}
                  onChange={(e) => setClsName(e.target.value)}
                  placeholder="VD: K48 - Kinh tế Vi mô (Sáng Thứ 2)"
                  autoFocus
                  className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block font-bold uppercase text-slate-500 mb-1">
                    Mã lớp (tùy chọn)
                  </label>
                  <input
                    type="text"
                    value={clsCode}
                    onChange={(e) => setClsCode(e.target.value.toUpperCase())}
                    placeholder="VD: ECO101-01"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono font-bold"
                  />
                </div>
                <div>
                  <label className="block font-bold uppercase text-slate-500 mb-1">
                    Học kỳ
                  </label>
                  <input
                    type="text"
                    value={clsSemester}
                    onChange={(e) => setClsSemester(e.target.value)}
                    placeholder="HK1 2026-2027"
                    className="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold"
                  />
                </div>
              </div>

              <div>
                <label className="block font-bold uppercase text-slate-500 mb-1.5">
                  Màu thẻ nhận diện lớp
                </label>
                <div className="flex flex-wrap gap-2">
                  {CLASS_COLORS.map((c) => (
                    <button
                      key={c.id}
                      type="button"
                      onClick={() => setClsColor(c.id)}
                      className={`px-2.5 py-1.5 rounded-xl border font-bold flex items-center gap-1.5 ${
                        clsColor === c.id
                          ? 'border-slate-900 ring-2 ring-slate-900/20 bg-slate-50'
                          : 'border-slate-200 bg-white'
                      }`}
                    >
                      <span className={`w-3 h-3 rounded-full ${c.dot}`} />
                      {c.label}
                    </button>
                  ))}
                </div>
              </div>

              <div>
                <label className="block font-bold uppercase text-slate-500 mb-1">
                  Ghi chú lớp (tùy chọn)
                </label>
                <input
                  type="text"
                  value={clsDesc}
                  onChange={(e) => setClsDesc(e.target.value)}
                  placeholder="VD: Phòng B302 • 65 sinh viên"
                  className="w-full px-3 py-2 rounded-xl border border-slate-300"
                />
              </div>

              <div className="pt-2 flex justify-end gap-2">
                <button
                  type="button"
                  onClick={closeClassModal}
                  className="px-4 py-2 rounded-xl font-bold text-slate-600 hover:bg-slate-100"
                >
                  Hủy
                </button>
                <button
                  type="submit"
                  disabled={savingClass || !clsName.trim()}
                  className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-black disabled:opacity-50"
                >
                  {savingClass ? 'Đang lưu...' : editingClassId ? 'Cập nhật lớp' : 'Tạo lớp học'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* MODAL: COPY / DUPLICATE QUIZ TO ANOTHER CLASS */}
      {copyModalQuiz && (
        <div className="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
          <div className="bg-white rounded-3xl max-w-md w-full shadow-2xl overflow-hidden text-ink-900">
            <div className="px-5 py-3.5 bg-indigo-600 text-white flex items-center justify-between">
              <div className="font-black text-sm flex items-center gap-2">
                <Copy className="w-4 h-4" /> Nhân bản / Chép bài thi sang lớp khác
              </div>
              <button type="button" onClick={() => setCopyModalQuiz(null)}>
                <X className="w-4 h-4" />
              </button>
            </div>
            <div className="p-5 space-y-3 text-xs">
              <div>
                <label className="block font-bold uppercase text-slate-500 mb-1">
                  Chọn Lớp đích
                </label>
                <select
                  value={copyTargetClassId}
                  onChange={(e) => {
                    const nextCid = e.target.value;
                    setCopyTargetClassId(nextCid);
                    setCopyTitle(
                      nextCid === copyModalQuiz.classId
                        ? `${copyModalQuiz.title} (bản sao)`
                        : copyModalQuiz.title,
                    );
                  }}
                  className="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold"
                >
                  {classes.map((c) => (
                    <option key={c.id} value={c.id}>
                      {c.name} {c.id === copyModalQuiz.classId ? '(Lớp hiện tại)' : ''}
                    </option>
                  ))}
                </select>
              </div>
              <div>
                <label className="block font-bold uppercase text-slate-500 mb-1">
                  Tên bài thi sau khi sao chép
                </label>
                <input
                  type="text"
                  value={copyTitle}
                  onChange={(e) => setCopyTitle(e.target.value)}
                  className="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-bold"
                />
              </div>
            </div>
            <div className="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2 text-xs">
              <button
                type="button"
                onClick={() => setCopyModalQuiz(null)}
                className="px-4 py-2 rounded-xl font-bold text-slate-600"
              >
                Hủy
              </button>
              <button
                type="button"
                disabled={copying || !copyTargetClassId}
                onClick={() => void handleConfirmCopyQuiz()}
                className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-black disabled:opacity-40"
              >
                {copying ? 'Đang sao chép...' : 'Xác nhận sao chép'}
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

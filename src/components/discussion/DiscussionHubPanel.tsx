import React, { useCallback, useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  ArrowRight,
  Check,
  Columns3,
  Copy,
  ExternalLink,
  GitBranch,
  LayoutGrid,
  List,
  Lock,
  MessageSquarePlus,
  Plus,
  RefreshCw,
  ShieldAlert,
  Sparkles,
  Trash2,
  X,
} from 'lucide-react';
import { InfoHint } from '../common/InfoHint';
import { ModalTourButton } from '../common/ModalTourButton';
import {
  DISCUSSION_CREATE_MODAL_STEPS,
  MODAL_TOUR_IDS,
} from '../../data/modalGuidedTours';
import { DiscussionBoardWorkspace } from './DiscussionBoardWorkspace';
import {
  DISCUSSION_BOARD_TEMPLATES,
  DISCUSSION_LAYOUT_SPECS,
  DISCUSSION_WALLPAPERS,
  type DiscussionBoardListItem,
  type DiscussionBoardSnapshot,
  type DiscussionBoardTemplate,
  type DiscussionColumn,
  type DiscussionLayoutMode,
  type DiscussionWallpaperId,
} from '../../types/discussion';
import {
  createDiscussionBoard,
  deleteDiscussionBoard,
  fetchDiscussionBoardByPin,
  fetchHostDiscussionBoard,
  listDiscussionBoards,
  subscribeDiscussionUpdates,
} from '../../services/discussionApi';
import { fetchAttendanceClasses } from '../../services/attendanceApi';
import type { AttendanceClass } from '../../types/attendance';

interface DiscussionHubPanelProps {
  embeddedInAdmin?: boolean;
}

export const DiscussionHubPanel: React.FC<DiscussionHubPanelProps> = ({
  embeddedInAdmin = false,
}) => {
  const navigate = useNavigate();

  const [boards, setBoards] = useState<DiscussionBoardListItem[]>([]);
  const [loading, setLoading] = useState(false);
  const [activeSnapshot, setActiveSnapshot] = useState<DiscussionBoardSnapshot | null>(null);
  const [joinPin, setJoinPin] = useState('');
  const [joinBusy, setJoinBusy] = useState(false);
  const [errorMsg, setErrorMsg] = useState('');
  const [copiedBoardId, setCopiedBoardId] = useState<string | null>(null);

  // Create Board Modal state
  const [createOpen, setCreateOpen] = useState(false);
  const [classes, setClasses] = useState<AttendanceClass[]>([]);
  const [newTitle, setNewTitle] = useState('');
  const [newDesc, setNewDesc] = useState('');
  const [newClassId, setNewClassId] = useState('');
  const [newLayout, setNewLayout] = useState<DiscussionLayoutMode>('SHELF');
  const [newWallpaper, setNewWallpaper] = useState<DiscussionWallpaperId>('cork-warm');
  const [newColumns, setNewColumns] = useState<DiscussionColumn[]>(
    DISCUSSION_BOARD_TEMPLATES[0].columns,
  );
  const [newRequireApproval, setNewRequireApproval] = useState(false);
  const [newHideAuthors, setNewHideAuthors] = useState(false);
  const [newRequireStudentCode, setNewRequireStudentCode] = useState(false);
  const [creatingBusy, setCreatingBusy] = useState(false);

  const loadBoards = useCallback(async () => {
    setLoading(true);
    const list = await listDiscussionBoards();
    setBoards(list);
    setLoading(false);
  }, []);

  useEffect(() => {
    void loadBoards();
    const unsub = subscribeDiscussionUpdates(() => {
      void loadBoards();
    });
    return unsub;
  }, [loadBoards]);

  const openBoardWorkspace = async (item: DiscussionBoardListItem) => {
    if (!embeddedInAdmin) {
      navigate(`/thao-luan-nhom/${encodeURIComponent(item.boardPin)}`);
      return;
    }
    setErrorMsg('');
    const hostRes = await fetchHostDiscussionBoard(item.id);
    if (hostRes.ok && hostRes.snapshot) {
      setActiveSnapshot(hostRes.snapshot);
      return;
    }
    const pubRes = await fetchDiscussionBoardByPin(item.boardPin, {
      preferHost: true,
      boardIdHint: item.id,
    });
    if (pubRes.ok && pubRes.snapshot) {
      setActiveSnapshot(pubRes.snapshot);
    } else {
      setErrorMsg(pubRes.error || 'Không thể mở bảng thảo luận này.');
    }
  };

  const handleJoinByPin = async (e: React.FormEvent) => {
    e.preventDefault();
    const clean = joinPin.trim().toUpperCase();
    if (!clean) {
      setErrorMsg('Vui lòng nhập Mã PIN 6 số của bảng thảo luận.');
      return;
    }
    setErrorMsg('');
    if (!embeddedInAdmin) {
      navigate(`/thao-luan-nhom/${encodeURIComponent(clean)}`);
      return;
    }
    setJoinBusy(true);
    const res = await fetchDiscussionBoardByPin(clean, { preferHost: true });
    setJoinBusy(false);
    if (res.ok && res.snapshot) {
      setActiveSnapshot(res.snapshot);
    } else {
      setErrorMsg(res.error || 'Không tìm thấy bảng với mã PIN này.');
    }
  };

  const openCreateFromTemplate = async (tpl?: DiscussionBoardTemplate) => {
    const chosen = tpl ?? DISCUSSION_BOARD_TEMPLATES[0];
    setNewTitle(chosen.defaultTitle);
    setNewDesc(chosen.defaultDescription);
    setNewLayout(chosen.layoutMode);
    setNewWallpaper(chosen.wallpaperId);
    setNewColumns(chosen.columns.map((c) => ({ ...c })));
    setNewRequireApproval(false);
    setNewHideAuthors(false);
    setNewRequireStudentCode(false);
    setCreateOpen(true);

    const clsRes = await fetchAttendanceClasses();
    if (clsRes.ok && clsRes.classes) {
      setClasses(clsRes.classes);
    }
  };

  const handleCreateSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!newTitle.trim()) return;
    setCreatingBusy(true);
    setErrorMsg('');
    const res = await createDiscussionBoard({
      title: newTitle.trim(),
      description: newDesc.trim(),
      classId: newClassId,
      layoutMode: newLayout,
      wallpaperId: newWallpaper,
      columns: newColumns,
      requireApproval: newRequireApproval,
      hideAuthors: newHideAuthors,
      requireStudentCode: newRequireStudentCode,
      allowComments: true,
      allowReactions: true,
    });
    setCreatingBusy(false);

    if (!res.ok || !res.snapshot) {
      setErrorMsg(res.error || 'Tạo bảng thảo luận thất bại.');
      return;
    }
    setCreateOpen(false);
    await loadBoards();
    if (!embeddedInAdmin) {
      navigate(`/thao-luan-nhom/${encodeURIComponent(res.snapshot.board.boardPin)}`);
    } else {
      setActiveSnapshot(res.snapshot);
    }
  };

  const handleDeleteBoard = async (boardId: string) => {
    const res = await deleteDiscussionBoard(boardId);
    if (res.ok) {
      setBoards((prev) => prev.filter((b) => b.id !== boardId));
    } else if (res.error) {
      setErrorMsg(res.error);
    }
  };

  if (activeSnapshot) {
    return (
      <DiscussionBoardWorkspace
        initialSnapshot={activeSnapshot}
        onBackToHub={() => {
          setActiveSnapshot(null);
          void loadBoards();
        }}
      />
    );
  }

  return (
    <div className="space-y-6">
      {/* Hero Join & Quick Create Banner */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
        {/* Student / Participant Quick PIN Entry */}
        <div className="lg:col-span-5 rounded-3xl bg-gradient-to-br from-indigo-600 via-brand-700 to-violet-800 text-white p-5 sm:p-6 shadow-md flex flex-col justify-between space-y-4">
          <div className="space-y-1.5">
            <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white/15 text-[11px] font-extrabold uppercase tracking-wider">
              <Sparkles className="w-3 h-3" /> Không cần tài khoản Sinh viên
            </span>
            <h2 className="text-lg sm:text-xl font-black leading-snug">
              Tham gia Bảng Thảo Luận Nhóm
            </h2>
            <p className="text-xs text-indigo-100 leading-relaxed">
              Nhập Mã PIN 6 số trên màn chiếu của Giảng viên (hoặc từ Nhóm trưởng) để ghim ý kiến, ảnh chụp, sơ đồ vẽ tay và bình luận trực tiếp.
            </p>
          </div>

          <form data-tour="discussion-join-form" onSubmit={(e) => void handleJoinByPin(e)} className="space-y-2.5">
            <div className="flex items-center gap-2">
              <input
                type="text"
                value={joinPin}
                onChange={(e) => setJoinPin(e.target.value)}
                placeholder="Nhập Mã PIN (VD: 686868)"
                maxLength={12}
                className="flex-1 h-11 px-4 rounded-xl bg-white text-ink-900 font-mono text-base font-extrabold placeholder:font-sans placeholder:text-xs placeholder:font-semibold placeholder:text-ink-400 focus:outline-none ring-2 ring-transparent focus:ring-amber-300"
              />
              <button
                type="submit"
                disabled={joinBusy}
                className="h-11 px-5 rounded-xl bg-amber-400 hover:bg-amber-300 text-ink-900 text-xs sm:text-sm font-black inline-flex items-center gap-1.5 shrink-0 transition shadow"
              >
                <span>{joinBusy ? 'Đang mở...' : 'Vào Bảng'}</span>
                <ArrowRight className="w-4 h-4" />
              </button>
            </div>
            {boards.some((b) => b.boardPin === '686868') && (
              <button
                type="button"
                onClick={() => {
                  setJoinPin('686868');
                  if (!embeddedInAdmin) {
                    navigate('/thao-luan-nhom/686868');
                  }
                }}
                className="text-[11px] text-indigo-100 hover:text-white underline font-semibold"
              >
                Trải nghiệm ngay Bảng mẫu Kinh tế (PIN: 686868) →
              </button>
            )}
          </form>
        </div>

        {/* Studio Intro & Custom Create Card */}
        <div className="lg:col-span-7 rounded-3xl bg-white border border-slate-200 p-5 sm:p-6 shadow-card flex flex-col justify-between space-y-4">
          <div className="flex flex-wrap items-start justify-between gap-3">
            <div className="space-y-1 max-w-xl">
              <div className="flex items-center gap-2">
                <MessageSquarePlus className="w-5 h-5 text-rose-600" />
                <h2 className="text-base sm:text-lg font-extrabold text-ink-900">
                  Studio Bảng Thảo Luận Tương Tác (Kiểu Padlet)
                </h2>
                <InfoHint text="Tạo bảng thảo luận theo 4 bố cục: Chia Cột Nhóm (Shelf), Tường Gạch (Wall), Dòng Tin (Stream) và Sơ đồ Tư duy 2D (Canvas nối mũi tên). Hỗ trợ công thức KaTeX, nén ảnh WebP tự động, bảng vẽ tay, chế độ duyệt bài, ẩn danh sinh viên trên máy chiếu và đẩy điểm thưởng thẳng sang Sổ Điểm Lớp." />
              </div>
              <p className="text-xs text-ink-600 leading-relaxed">
                Tổ chức thảo luận nhóm, phản biện tình huống, thu thập ý tưởng K–W–L hoặc vẽ sơ đồ nguyên nhân – hệ quả trực tiếp trên giảng đường &amp; làm việc nhóm từ xa.
              </p>
            </div>

            <button
              type="button"
              data-tour="discussion-btn-create"
              onClick={() => void openCreateFromTemplate()}
              className="h-10 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold inline-flex items-center gap-1.5 shadow-sm shrink-0"
            >
              <Plus className="w-4 h-4" />
              <span>Tạo Bảng Thảo Luận Mới</span>
            </button>
          </div>

          {/* 4 Layout Highlights */}
          <div data-tour="discussion-layouts" className="grid grid-cols-2 sm:grid-cols-4 gap-2">
            {DISCUSSION_LAYOUT_SPECS.map((spec) => {
              const Icon =
                spec.id === 'SHELF'
                  ? Columns3
                  : spec.id === 'WALL'
                    ? LayoutGrid
                    : spec.id === 'STREAM'
                      ? List
                      : GitBranch;
              return (
                <div
                  key={spec.id}
                  className="p-2.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1"
                >
                  <div className="flex items-center gap-1.5 text-xs font-extrabold text-ink-900">
                    <Icon className="w-3.5 h-3.5 text-brand-600 shrink-0" />
                    <span className="truncate">{spec.shortName}</span>
                  </div>
                  <p className="text-[10px] text-ink-500 leading-snug line-clamp-2">
                    {spec.description}
                  </p>
                </div>
              );
            })}
          </div>
        </div>
      </div>

      {errorMsg && (
        <div className="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold flex items-center justify-between">
          <span>{errorMsg}</span>
          <button type="button" onClick={() => setErrorMsg('')}>
            <X className="w-4 h-4" />
          </button>
        </div>
      )}

      {/* 1-Click Padlet Templates */}
      <section data-tour="discussion-templates-section" className="space-y-3">
        <div className="flex items-center justify-between">
          <h3 className="text-sm font-extrabold text-ink-900">
            Khởi tạo nhanh từ Mẫu kịch bản lớp học (1 chạm)
          </h3>
        </div>
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
          {DISCUSSION_BOARD_TEMPLATES.map((tpl) => {
            const wp =
              DISCUSSION_WALLPAPERS.find((w) => w.id === tpl.wallpaperId) ??
              DISCUSSION_WALLPAPERS[0];
            return (
              <button
                key={tpl.id}
                type="button"
                onClick={() => void openCreateFromTemplate(tpl)}
                className="text-left rounded-2xl border border-slate-200 bg-white hover:border-brand-400 hover:shadow-md transition overflow-hidden flex flex-col justify-between group"
              >
                <div>
                  <div className={`h-8 w-full border-b ${wp.swatchClass}`} />
                  <div className="p-3.5 space-y-1">
                    <span className="inline-block text-[10px] font-extrabold uppercase tracking-wider text-brand-700">
                      {tpl.layoutMode}
                    </span>
                    <h4 className="text-xs font-extrabold text-ink-900 group-hover:text-brand-700 leading-snug">
                      {tpl.name}
                    </h4>
                    <p className="text-[11px] text-ink-500 leading-snug line-clamp-2">
                      {tpl.subtitle}
                    </p>
                  </div>
                </div>
                <div className="px-3.5 pb-3 text-[11px] font-bold text-rose-600 flex items-center gap-1">
                  <span>Dùng mẫu này</span>
                  <ArrowRight className="w-3 h-3" />
                </div>
              </button>
            );
          })}
        </div>
      </section>

      {/* Saved / Instructor Boards List */}
      <section data-tour="discussion-boards-section" className="space-y-3">
        <div className="flex items-center justify-between gap-2">
          <h3 className="text-sm font-extrabold text-ink-900">
            Bảng Thảo Luận Của Tôi ({boards.length})
          </h3>
          <button
            type="button"
            onClick={() => void loadBoards()}
            className="h-8 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-ink-700 inline-flex items-center gap-1.5"
          >
            <RefreshCw className={`w-3.5 h-3.5 ${loading ? 'animate-spin' : ''}`} />
            <span>Làm mới</span>
          </button>
        </div>

        {boards.length === 0 ? (
          <div className="rounded-3xl border border-dashed border-slate-300 bg-white p-8 text-center space-y-2">
            <p className="text-sm font-bold text-ink-700">
              Bạn chưa tạo bảng thảo luận nào trên thiết bị / tài khoản này.
            </p>
            <p className="text-xs text-ink-500">
              Hãy chọn 1 trong 5 mẫu kịch bản phía trên hoặc bấm <strong>Tạo Bảng Thảo Luận Mới</strong> để bắt đầu.
            </p>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            {boards.map((item) => {
              const wp =
                DISCUSSION_WALLPAPERS.find((w) => w.id === item.wallpaperId) ??
                DISCUSSION_WALLPAPERS[0];
              const directLink =
                typeof window !== 'undefined'
                  ? `${window.location.origin}/thao-luan-nhom/${item.boardPin}`
                  : `/thao-luan-nhom/${item.boardPin}`;

              return (
                <div
                  key={item.id}
                  className="rounded-2xl border border-slate-200 bg-white shadow-card hover:shadow-md transition overflow-hidden flex flex-col justify-between"
                >
                  <div>
                    <div className={`h-11 px-4 flex items-center justify-between border-b ${wp.swatchClass}`}>
                      <span className="px-2.5 py-0.5 rounded-full bg-white/90 text-ink-900 font-mono text-xs font-black shadow-2xs">
                        PIN: {item.boardPin}
                      </span>
                      <div className="flex items-center gap-1.5">
                        <span className="px-2 py-0.5 rounded-md bg-black/65 text-white text-[10px] font-extrabold">
                          {item.layoutMode}
                        </span>
                        {item.isLocked && (
                          <span className="px-2 py-0.5 rounded-md bg-rose-600 text-white text-[10px] font-bold inline-flex items-center gap-0.5">
                            <Lock className="w-2.5 h-2.5" /> Khóa
                          </span>
                        )}
                      </div>
                    </div>

                    <div className="p-4 space-y-2">
                      <h4 className="text-sm font-extrabold text-ink-900 line-clamp-2">
                        {item.title}
                      </h4>
                      {item.description && (
                        <p className="text-xs text-ink-500 line-clamp-2">{item.description}</p>
                      )}
                      <div className="flex flex-wrap items-center gap-2 pt-1 text-[11px] font-bold text-ink-600">
                        <span>📌 {item.postCount} bài đăng</span>
                        {item.pendingCount > 0 && (
                          <span className="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 inline-flex items-center gap-1">
                            <ShieldAlert className="w-3 h-3" /> {item.pendingCount} chờ duyệt
                          </span>
                        )}
                      </div>
                    </div>
                  </div>

                  <div className="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                    <div className="flex items-center gap-1.5">
                      <button
                        type="button"
                        onClick={() => void openBoardWorkspace(item)}
                        className="h-8 px-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold"
                      >
                        Mở bảng
                      </button>
                      <button
                        type="button"
                        onClick={() => {
                          navigator.clipboard?.writeText(directLink).catch(() => {});
                          setCopiedBoardId(item.id);
                          window.setTimeout(() => setCopiedBoardId(null), 1600);
                        }}
                        title="Sao chép link /thao-luan-nhom/:pin"
                        className="h-8 px-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-xs font-bold text-ink-700 inline-flex items-center gap-1"
                      >
                        {copiedBoardId === item.id ? (
                          <Check className="w-3.5 h-3.5 text-emerald-600" />
                        ) : (
                          <Copy className="w-3.5 h-3.5" />
                        )}
                        <span>{copiedBoardId === item.id ? 'Đã chép' : 'Link'}</span>
                      </button>
                      {embeddedInAdmin && (
                        <a
                          href={`/thao-luan-nhom/${encodeURIComponent(item.boardPin)}`}
                          target="_blank"
                          rel="noreferrer"
                          title="Mở tab riêng để chiếu toàn màn hình"
                          className="h-8 w-8 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-ink-700 flex items-center justify-center"
                        >
                          <ExternalLink className="w-3.5 h-3.5" />
                        </a>
                      )}
                    </div>

                    <button
                      type="button"
                      onClick={() => void handleDeleteBoard(item.id)}
                      title="Xóa bảng thảo luận"
                      className="h-8 w-8 rounded-xl hover:bg-rose-50 text-ink-400 hover:text-rose-600 flex items-center justify-center"
                    >
                      <Trash2 className="w-3.5 h-3.5" />
                    </button>
                  </div>
                </div>
              );
            })}
          </div>
        )}
      </section>

      {/* Create New Board Modal */}
      {createOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 overflow-y-auto">
          <form
            onSubmit={(e) => void handleCreateSubmit(e)}
            className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[92vh] overflow-y-auto p-5 sm:p-6 space-y-4"
          >
            <div className="flex items-center justify-between gap-2">
              <h3 className="text-base font-extrabold text-ink-900">
                Khởi tạo Bảng Thảo Luận Nhóm mới
              </h3>
              <div className="flex items-center gap-1.5 shrink-0">
                <ModalTourButton
                  tourId={MODAL_TOUR_IDS.DISCUSSION_CREATE}
                  steps={DISCUSSION_CREATE_MODAL_STEPS}
                />
                <button
                  type="button"
                  onClick={() => setCreateOpen(false)}
                  className="p-1.5 rounded-xl hover:bg-slate-100 text-ink-500"
                >
                  <X className="w-4 h-4" />
                </button>
              </div>
            </div>

            <div data-tour="discussion-create-title">
              <label className="block text-xs font-bold text-ink-700 mb-1">
                Tiêu đề Bảng thảo luận *
              </label>
              <input
                type="text"
                required
                value={newTitle}
                onChange={(e) => setNewTitle(e.target.value)}
                placeholder="VD: Thảo luận Tình huống Chương 3 — Độc quyền nhóm"
                className="w-full h-10 px-3 rounded-xl border border-slate-200 text-xs font-bold"
              />
            </div>

            <div>
              <label className="block text-xs font-bold text-ink-700 mb-1">
                Câu hỏi gợi mở / Yêu cầu cho các nhóm (hỗ trợ KaTeX)
              </label>
              <textarea
                rows={3}
                value={newDesc}
                onChange={(e) => setNewDesc(e.target.value)}
                placeholder="Mô tả nhiệm vụ thảo luận, thời gian làm việc và tiêu chí phản biện..."
                className="w-full p-3 rounded-xl border border-slate-200 text-xs"
              />
            </div>

            <div data-tour="discussion-create-layout" className="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  Bố cục bảng (Padlet Layout)
                </label>
                <select
                  value={newLayout}
                  onChange={(e) => setNewLayout(e.target.value as DiscussionLayoutMode)}
                  className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-white text-xs font-bold"
                >
                  {DISCUSSION_LAYOUT_SPECS.map((s) => (
                    <option key={s.id} value={s.id}>
                      {s.name}
                    </option>
                  ))}
                </select>
              </div>

              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  Gắn với Lớp học phần (tùy chọn)
                </label>
                <select
                  value={newClassId}
                  onChange={(e) => setNewClassId(e.target.value)}
                  className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-white text-xs font-bold"
                >
                  <option value="">-- Không bắt buộc --</option>
                  {classes.map((cls) => (
                    <option key={cls.id} value={cls.id}>
                      {cls.classCode} — {cls.title}
                    </option>
                  ))}
                </select>
              </div>
            </div>

            <div>
              <label className="block text-xs font-bold text-ink-700 mb-1.5">Phông nền bảng</label>
              <div className="grid grid-cols-2 sm:grid-cols-3 gap-2">
                {DISCUSSION_WALLPAPERS.map((wp) => (
                  <button
                    key={wp.id}
                    type="button"
                    onClick={() => setNewWallpaper(wp.id)}
                    className={`p-2 rounded-xl border text-left flex items-center gap-2 ${
                      newWallpaper === wp.id
                        ? 'ring-2 ring-brand-600 border-brand-500 bg-brand-50/40'
                        : 'border-slate-200 hover:bg-slate-50'
                    }`}
                  >
                    <span className={`w-5 h-5 rounded-md border shrink-0 ${wp.swatchClass}`} />
                    <span className="text-[11px] font-bold text-ink-800 truncate">{wp.name}</span>
                  </button>
                ))}
              </div>
            </div>

            {newLayout === 'SHELF' && (
              <div className="rounded-2xl border border-slate-200 bg-slate-50 p-3 space-y-2">
                <div className="flex items-center justify-between">
                  <span className="text-xs font-extrabold text-ink-800">
                    Các Cột / Nhóm ({newColumns.length})
                  </span>
                  <div className="flex items-center gap-1.5">
                    <button
                      type="button"
                      onClick={() => {
                        setNewColumns(
                          Array.from({ length: 6 }).map((_, i) => ({
                            id: `col_g${i + 1}`,
                            title: `Nhóm ${i + 1}`,
                            color: (
                              ['indigo', 'emerald', 'amber', 'rose', 'sky', 'violet'] as const
                            )[i % 6],
                          })),
                        );
                      }}
                      className="px-2 py-0.5 rounded bg-white border border-slate-200 text-[10px] font-bold text-ink-700"
                    >
                      Chia nhanh 6 Nhóm
                    </button>
                    <button
                      type="button"
                      onClick={() =>
                        setNewColumns((prev) => [
                          ...prev,
                          {
                            id: `col_${Date.now().toString(36)}`,
                            title: `Nhóm ${prev.length + 1}`,
                            color: 'indigo',
                          },
                        ])
                      }
                      className="px-2 py-0.5 rounded bg-brand-600 text-white text-[10px] font-bold"
                    >
                      + Thêm cột
                    </button>
                  </div>
                </div>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-1.5 max-h-36 overflow-y-auto">
                  {newColumns.map((col, idx) => (
                    <div key={col.id} className="flex items-center gap-1">
                      <input
                        type="text"
                        value={col.title}
                        onChange={(e) => {
                          const v = e.target.value;
                          setNewColumns((prev) =>
                            prev.map((c, i) => (i === idx ? { ...c, title: v } : c)),
                          );
                        }}
                        className="flex-1 h-8 px-2.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold"
                      />
                      {newColumns.length > 1 && (
                        <button
                          type="button"
                          onClick={() =>
                            setNewColumns((prev) => prev.filter((_, i) => i !== idx))
                          }
                          className="p-1 text-rose-500 hover:bg-rose-50 rounded"
                        >
                          <X className="w-3.5 h-3.5" />
                        </button>
                      )}
                    </div>
                  ))}
                </div>
              </div>
            )}

            <div className="grid grid-cols-1 sm:grid-cols-3 gap-2 text-[11px]">
              <label className="flex items-center gap-1.5 p-2 rounded-xl border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={newRequireApproval}
                  onChange={(e) => setNewRequireApproval(e.target.checked)}
                />
                <span className="font-semibold text-ink-800">Duyệt bài trước</span>
              </label>
              <label className="flex items-center gap-1.5 p-2 rounded-xl border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={newHideAuthors}
                  onChange={(e) => setNewHideAuthors(e.target.checked)}
                />
                <span className="font-semibold text-ink-800">Ẩn tên SV trên chiếu</span>
              </label>
              <label className="flex items-center gap-1.5 p-2 rounded-xl border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={newRequireStudentCode}
                  onChange={(e) => setNewRequireStudentCode(e.target.checked)}
                />
                <span className="font-semibold text-ink-800">Bắt buộc MSSV</span>
              </label>
            </div>

            <div className="flex justify-end gap-2 pt-2">
              <button
                type="button"
                onClick={() => setCreateOpen(false)}
                className="h-10 px-4 rounded-xl border border-slate-200 text-xs font-bold text-ink-700"
              >
                Hủy
              </button>
              <button
                type="submit"
                data-tour="discussion-create-submit"
                disabled={creatingBusy}
                className="h-10 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 disabled:opacity-50 text-white text-xs font-extrabold shadow"
              >
                {creatingBusy ? 'Đang khởi tạo...' : 'Mở Bảng Thảo Luận Ngay'}
              </button>
            </div>
          </form>
        </div>
      )}
    </div>
  );
};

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
import { useTranslation } from '../../i18n';
import { DiscussionBoardWorkspace } from './DiscussionBoardWorkspace';
import {
  DISCUSSION_BOARD_TEMPLATES,
  DISCUSSION_LAYOUT_SPECS,
  DISCUSSION_WALLPAPERS,
  getLocalizedBoardLayoutLabel,
  getLocalizedDiscussionTemplate,
  getLocalizedWallpaperName,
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
  const { tx } = useTranslation();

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
      setErrorMsg(
        pubRes.error ||
          tx({
            vi: 'Không thể mở bảng thảo luận này.',
            en: 'Unable to open this discussion board.',
            zh: '无法打开此讨论板。',
          }),
      );
    }
  };

  const handleJoinByPin = async (e: React.FormEvent) => {
    e.preventDefault();
    const clean = joinPin.trim().toUpperCase();
    if (!clean) {
      setErrorMsg(
        tx({
          vi: 'Vui lòng nhập Mã PIN 6 số của bảng thảo luận.',
          en: 'Please enter the 6-digit board PIN.',
          zh: '请输入 6 位讨论板 PIN 码。',
        }),
      );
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
      setErrorMsg(
        res.error ||
          tx({
            vi: 'Không tìm thấy bảng với mã PIN này.',
            en: 'No board found with this PIN.',
            zh: '未找到该 PIN 码对应的讨论板。',
          }),
      );
    }
  };

  const openCreateFromTemplate = async (tpl?: DiscussionBoardTemplate) => {
    const chosen = getLocalizedDiscussionTemplate(tpl ?? DISCUSSION_BOARD_TEMPLATES[0]);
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
      setErrorMsg(
        res.error ||
          tx({
            vi: 'Tạo bảng thảo luận thất bại.',
            en: 'Failed to create discussion board.',
            zh: '创建讨论板失败。',
          }),
      );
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
              <Sparkles className="w-3 h-3" />{' '}
              {tx({
                vi: 'Không cần tài khoản Sinh viên',
                en: 'No student account required',
                zh: '无需学生账号',
              })}
            </span>
            <h2 className="text-lg sm:text-xl font-black leading-snug">
              {tx({
                vi: 'Tham gia Bảng Thảo Luận Nhóm',
                en: 'Join Group Discussion Board',
                zh: '加入小组讨论板',
              })}
            </h2>
            <p className="text-xs text-indigo-100 leading-relaxed">
              {tx({
                vi: 'Nhập Mã PIN 6 số trên màn chiếu của Giảng viên (hoặc từ Nhóm trưởng) để ghim ý kiến, ảnh chụp, sơ đồ vẽ tay và bình luận trực tiếp.',
                en: 'Enter the 6-digit PIN from your instructor’s screen (or team lead) to pin ideas, photos, hand-drawn sketches, and live comments.',
                zh: '输入教师屏幕（或组长）提供的 6 位 PIN 码，即可固定观点、图片、手绘草图并实时评论。',
              })}
            </p>
          </div>

          <form data-tour="discussion-join-form" onSubmit={(e) => void handleJoinByPin(e)} className="space-y-2.5">
            <div className="flex items-center gap-2">
              <input
                type="text"
                value={joinPin}
                onChange={(e) => setJoinPin(e.target.value)}
                placeholder={tx({
                  vi: 'Nhập Mã PIN (VD: 686868)',
                  en: 'Enter PIN (e.g. 686868)',
                  zh: '输入 PIN 码（如：686868）',
                })}
                maxLength={12}
                className="flex-1 h-11 px-4 rounded-xl bg-white text-ink-900 font-mono text-base font-extrabold placeholder:font-sans placeholder:text-xs placeholder:font-semibold placeholder:text-ink-400 focus:outline-none ring-2 ring-transparent focus:ring-amber-300"
              />
              <button
                type="submit"
                disabled={joinBusy}
                className="h-11 px-5 rounded-xl bg-amber-400 hover:bg-amber-300 text-ink-900 text-xs sm:text-sm font-black inline-flex items-center gap-1.5 shrink-0 transition shadow"
              >
                <span>
                  {joinBusy
                    ? tx({ vi: 'Đang mở...', en: 'Opening...', zh: '打开中...' })
                    : tx({ vi: 'Vào Bảng', en: 'Join Board', zh: '进入看板' })}
                </span>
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
                {tx({
                  vi: 'Trải nghiệm ngay Bảng mẫu Kinh tế (PIN: 686868) →',
                  en: 'Try the Economics Sample Board now (PIN: 686868) →',
                  zh: '立即体验经济学示例看板 (PIN: 686868) →',
                })}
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
                  {tx({
                    vi: 'Studio Bảng Thảo Luận Tương Tác (Kiểu Padlet)',
                    en: 'Interactive Discussion Board Studio (Padlet Style)',
                    zh: '互动讨论板工作室（Padlet 风格）',
                  })}
                </h2>
                <InfoHint
                  text={tx({
                    vi: 'Tạo bảng thảo luận theo 4 bố cục: Chia Cột Nhóm (Shelf), Tường Gạch (Wall), Dòng Tin (Stream) và Sơ đồ Tư duy 2D (Canvas nối mũi tên). Hỗ trợ công thức KaTeX, nén ảnh WebP tự động, bảng vẽ tay, chế độ duyệt bài, ẩn danh sinh viên trên máy chiếu và đẩy điểm thưởng thẳng sang Sổ Điểm Lớp.',
                    en: 'Create discussion boards in 4 layouts: Group Columns (Shelf), Brick Wall (Wall), Timeline (Stream), and 2D Mind Map (Canvas with arrow connectors). Supports KaTeX math, automatic WebP image compression, hand-drawn sketchpad, post moderation, projector anonymity, and direct bonus grade sync to the Class Gradebook.',
                    zh: '支持 4 种布局创建讨论板：分组分栏 (Shelf)、砖墙 (Wall)、信息流 (Stream) 和 2D 思维导图 (Canvas 连线)。支持 KaTeX 公式、WebP 图片自动压缩、手绘草图板、发帖审核、投影匿名显示及直接将奖励分同步至班级成绩册。',
                  })}
                />
              </div>
              <p className="text-xs text-ink-600 leading-relaxed">
                {tx({
                  vi: 'Tổ chức thảo luận nhóm, phản biện tình huống, thu thập ý tưởng K–W–L hoặc vẽ sơ đồ nguyên nhân – hệ quả trực tiếp trên giảng đường & làm việc nhóm từ xa.',
                  en: 'Run group discussions, case debates, K–W–L reflections, or cause–effect diagrams live in class or during remote teamwork.',
                  zh: '在课堂现场或远程协作中开展小组讨论、案例辩论、K–W–L 反思或绘制因果关系图。',
                })}
              </p>
            </div>

            <button
              type="button"
              data-tour="discussion-btn-create"
              onClick={() => void openCreateFromTemplate()}
              className="h-10 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold inline-flex items-center gap-1.5 shadow-sm shrink-0"
            >
              <Plus className="w-4 h-4" />
              <span>
                {tx({
                  vi: 'Tạo Bảng Thảo Luận Mới',
                  en: 'Create New Discussion Board',
                  zh: '新建讨论板',
                })}
              </span>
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
              const locSpec = getLocalizedBoardLayoutLabel(spec.id);
              return (
                <div
                  key={spec.id}
                  className="p-2.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1"
                >
                  <div className="flex items-center gap-1.5 text-xs font-extrabold text-ink-900">
                    <Icon className="w-3.5 h-3.5 text-brand-600 shrink-0" />
                    <span className="truncate">{locSpec.shortName}</span>
                  </div>
                  <p className="text-[10px] text-ink-500 leading-snug line-clamp-2">
                    {locSpec.description}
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
            {tx({
              vi: 'Khởi tạo nhanh từ Mẫu kịch bản lớp học (1 chạm)',
              en: 'Quick-Start Class Scenario Templates (1-Click)',
              zh: '课堂场景模板快速创建（一键套用）',
            })}
          </h3>
        </div>
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
          {DISCUSSION_BOARD_TEMPLATES.map((tpl) => {
            const wp =
              DISCUSSION_WALLPAPERS.find((w) => w.id === tpl.wallpaperId) ??
              DISCUSSION_WALLPAPERS[0];
            const locTpl = getLocalizedDiscussionTemplate(tpl);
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
                      {locTpl.name}
                    </h4>
                    <p className="text-[11px] text-ink-500 leading-snug line-clamp-2">
                      {locTpl.subtitle}
                    </p>
                  </div>
                </div>
                <div className="px-3.5 pb-3 text-[11px] font-bold text-rose-600 flex items-center gap-1">
                  <span>
                    {tx({ vi: 'Dùng mẫu này', en: 'Use this template', zh: '使用此模板' })}
                  </span>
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
            {tx({
              vi: `Bảng Thảo Luận Của Tôi (${boards.length})`,
              en: `My Discussion Boards (${boards.length})`,
              zh: `我的讨论板 (${boards.length})`,
            })}
          </h3>
          <button
            type="button"
            onClick={() => void loadBoards()}
            className="h-8 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-ink-700 inline-flex items-center gap-1.5"
          >
            <RefreshCw className={`w-3.5 h-3.5 ${loading ? 'animate-spin' : ''}`} />
            <span>{tx({ vi: 'Làm mới', en: 'Refresh', zh: '刷新' })}</span>
          </button>
        </div>

        {boards.length === 0 ? (
          <div className="rounded-3xl border border-dashed border-slate-300 bg-white p-8 text-center space-y-2">
            <p className="text-sm font-bold text-ink-700">
              {tx({
                vi: 'Bạn chưa tạo bảng thảo luận nào trên thiết bị / tài khoản này.',
                en: 'You have not created any discussion boards on this device/account yet.',
                zh: '您尚未在此设备/账号上创建任何讨论板。',
              })}
            </p>
            <p className="text-xs text-ink-500">
              {tx({
                vi: (
                  <>
                    Hãy chọn 1 trong 5 mẫu kịch bản phía trên hoặc bấm{' '}
                    <strong>Tạo Bảng Thảo Luận Mới</strong> để bắt đầu.
                  </>
                ),
                en: (
                  <>
                    Choose one of the 5 templates above or click{' '}
                    <strong>Create New Discussion Board</strong> to get started.
                  </>
                ),
                zh: (
                  <>
                    请从上方 5 个场景模板中选择其一，或点击<strong>新建讨论板</strong>开始。
                  </>
                ),
              })}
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
                            <Lock className="w-2.5 h-2.5" />{' '}
                            {tx({ vi: 'Khóa', en: 'Locked', zh: '已锁定' })}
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
                        <span>
                          {tx({
                            vi: `📌 ${item.postCount} bài đăng`,
                            en: `📌 ${item.postCount} posts`,
                            zh: `📌 ${item.postCount} 篇帖子`,
                          })}
                        </span>
                        {item.pendingCount > 0 && (
                          <span className="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 inline-flex items-center gap-1">
                            <ShieldAlert className="w-3 h-3" />{' '}
                            {tx({
                              vi: `${item.pendingCount} chờ duyệt`,
                              en: `${item.pendingCount} pending`,
                              zh: `${item.pendingCount} 待审核`,
                            })}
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
                        {tx({ vi: 'Mở bảng', en: 'Open Board', zh: '打开看板' })}
                      </button>
                      <button
                        type="button"
                        onClick={() => {
                          navigator.clipboard?.writeText(directLink).catch(() => {});
                          setCopiedBoardId(item.id);
                          window.setTimeout(() => setCopiedBoardId(null), 1600);
                        }}
                        title={tx({
                          vi: 'Sao chép link /thao-luan-nhom/:pin',
                          en: 'Copy link /thao-luan-nhom/:pin',
                          zh: '复制链接 /thao-luan-nhom/:pin',
                        })}
                        className="h-8 px-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-xs font-bold text-ink-700 inline-flex items-center gap-1"
                      >
                        {copiedBoardId === item.id ? (
                          <Check className="w-3.5 h-3.5 text-emerald-600" />
                        ) : (
                          <Copy className="w-3.5 h-3.5" />
                        )}
                        <span>
                          {copiedBoardId === item.id
                            ? tx({ vi: 'Đã chép', en: 'Copied', zh: '已复制' })
                            : tx({ vi: 'Link', en: 'Link', zh: '链接' })}
                        </span>
                      </button>
                      {embeddedInAdmin && (
                        <a
                          href={`/thao-luan-nhom/${encodeURIComponent(item.boardPin)}`}
                          target="_blank"
                          rel="noreferrer"
                          title={tx({
                            vi: 'Mở tab riêng để chiếu toàn màn hình',
                            en: 'Open in new tab for full-screen projection',
                            zh: '在新标签页打开以全屏投影',
                          })}
                          className="h-8 w-8 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-ink-700 flex items-center justify-center"
                        >
                          <ExternalLink className="w-3.5 h-3.5" />
                        </a>
                      )}
                    </div>

                    <button
                      type="button"
                      onClick={() => void handleDeleteBoard(item.id)}
                      title={tx({
                        vi: 'Xóa bảng thảo luận',
                        en: 'Delete discussion board',
                        zh: '删除讨论板',
                      })}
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
                {tx({
                  vi: 'Khởi tạo Bảng Thảo Luận Nhóm mới',
                  en: 'Create New Group Discussion Board',
                  zh: '创建新小组讨论板',
                })}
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
                {tx({
                  vi: 'Tiêu đề Bảng thảo luận *',
                  en: 'Board Title *',
                  zh: '讨论板标题 *',
                })}
              </label>
              <input
                type="text"
                required
                value={newTitle}
                onChange={(e) => setNewTitle(e.target.value)}
                placeholder={tx({
                  vi: 'VD: Thảo luận Tình huống Chương 3 — Độc quyền nhóm',
                  en: 'e.g. Chapter 3 Case Discussion — Oligopoly',
                  zh: '如：第 3 章案例讨论 — 寡头垄断',
                })}
                className="w-full h-10 px-3 rounded-xl border border-slate-200 text-xs font-bold"
              />
            </div>

            <div>
              <label className="block text-xs font-bold text-ink-700 mb-1">
                {tx({
                  vi: 'Câu hỏi gợi mở / Yêu cầu cho các nhóm (hỗ trợ KaTeX)',
                  en: 'Prompt / Instructions for Groups (supports KaTeX)',
                  zh: '引导问题 / 小组任务要求（支持 KaTeX）',
                })}
              </label>
              <textarea
                rows={3}
                value={newDesc}
                onChange={(e) => setNewDesc(e.target.value)}
                placeholder={tx({
                  vi: 'Mô tả nhiệm vụ thảo luận, thời gian làm việc và tiêu chí phản biện...',
                  en: 'Describe the discussion task, time limit, and critique criteria...',
                  zh: '描述讨论任务、时间安排与互评标准...',
                })}
                className="w-full p-3 rounded-xl border border-slate-200 text-xs"
              />
            </div>

            <div data-tour="discussion-create-layout" className="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({
                    vi: 'Bố cục bảng (Padlet Layout)',
                    en: 'Board Layout',
                    zh: '看板布局',
                  })}
                </label>
                <select
                  value={newLayout}
                  onChange={(e) => setNewLayout(e.target.value as DiscussionLayoutMode)}
                  className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-white text-xs font-bold"
                >
                  {DISCUSSION_LAYOUT_SPECS.map((s) => (
                    <option key={s.id} value={s.id}>
                      {getLocalizedBoardLayoutLabel(s.id).name}
                    </option>
                  ))}
                </select>
              </div>

              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({
                    vi: 'Gắn với Lớp học phần (tùy chọn)',
                    en: 'Link to Class Roster (optional)',
                    zh: '关联教学班级（可选）',
                  })}
                </label>
                <select
                  value={newClassId}
                  onChange={(e) => setNewClassId(e.target.value)}
                  className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-white text-xs font-bold"
                >
                  <option value="">
                    {tx({
                      vi: '-- Không bắt buộc --',
                      en: '-- Optional --',
                      zh: '-- 非必选 --',
                    })}
                  </option>
                  {classes.map((cls) => (
                    <option key={cls.id} value={cls.id}>
                      {cls.classCode} — {cls.title}
                    </option>
                  ))}
                </select>
              </div>
            </div>

            <div>
              <label className="block text-xs font-bold text-ink-700 mb-1.5">
                {tx({ vi: 'Phông nền bảng', en: 'Board Wallpaper', zh: '看板背景' })}
              </label>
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
                    <span className="text-[11px] font-bold text-ink-800 truncate">
                      {getLocalizedWallpaperName(wp.id)}
                    </span>
                  </button>
                ))}
              </div>
            </div>

            {newLayout === 'SHELF' && (
              <div className="rounded-2xl border border-slate-200 bg-slate-50 p-3 space-y-2">
                <div className="flex items-center justify-between">
                  <span className="text-xs font-extrabold text-ink-800">
                    {tx({
                      vi: `Các Cột / Nhóm (${newColumns.length})`,
                      en: `Columns / Groups (${newColumns.length})`,
                      zh: `分栏 / 小组 (${newColumns.length})`,
                    })}
                  </span>
                  <div className="flex items-center gap-1.5">
                    <button
                      type="button"
                      onClick={() => {
                        setNewColumns(
                          Array.from({ length: 6 }).map((_, i) => ({
                            id: `col_g${i + 1}`,
                            title: tx({
                              vi: `Nhóm ${i + 1}`,
                              en: `Group ${i + 1}`,
                              zh: `第 ${i + 1} 组`,
                            }),
                            color: (
                              ['indigo', 'emerald', 'amber', 'rose', 'sky', 'violet'] as const
                            )[i % 6],
                          })),
                        );
                      }}
                      className="px-2 py-0.5 rounded bg-white border border-slate-200 text-[10px] font-bold text-ink-700"
                    >
                      {tx({
                        vi: 'Chia nhanh 6 Nhóm',
                        en: 'Quick 6 Groups',
                        zh: '快速生成 6 组',
                      })}
                    </button>
                    <button
                      type="button"
                      onClick={() =>
                        setNewColumns((prev) => [
                          ...prev,
                          {
                            id: `col_${Date.now().toString(36)}`,
                            title: tx({
                              vi: `Nhóm ${prev.length + 1}`,
                              en: `Group ${prev.length + 1}`,
                              zh: `第 ${prev.length + 1} 组`,
                            }),
                            color: 'indigo',
                          },
                        ])
                      }
                      className="px-2 py-0.5 rounded bg-brand-600 text-white text-[10px] font-bold"
                    >
                      {tx({ vi: '+ Thêm cột', en: '+ Add column', zh: '+ 添加分栏' })}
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
                <span className="font-semibold text-ink-800">
                  {tx({ vi: 'Duyệt bài trước', en: 'Approve posts first', zh: '先审后发' })}
                </span>
              </label>
              <label className="flex items-center gap-1.5 p-2 rounded-xl border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={newHideAuthors}
                  onChange={(e) => setNewHideAuthors(e.target.checked)}
                />
                <span className="font-semibold text-ink-800">
                  {tx({
                    vi: 'Ẩn tên SV trên chiếu',
                    en: 'Hide student names',
                    zh: '投影隐藏学生姓名',
                  })}
                </span>
              </label>
              <label className="flex items-center gap-1.5 p-2 rounded-xl border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={newRequireStudentCode}
                  onChange={(e) => setNewRequireStudentCode(e.target.checked)}
                />
                <span className="font-semibold text-ink-800">
                  {tx({
                    vi: 'Bắt buộc MSSV',
                    en: 'Require Student ID',
                    zh: '强制填写学号',
                  })}
                </span>
              </label>
            </div>

            <div className="flex justify-end gap-2 pt-2">
              <button
                type="button"
                onClick={() => setCreateOpen(false)}
                className="h-10 px-4 rounded-xl border border-slate-200 text-xs font-bold text-ink-700"
              >
                {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
              </button>
              <button
                type="submit"
                data-tour="discussion-create-submit"
                disabled={creatingBusy}
                className="h-10 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 disabled:opacity-50 text-white text-xs font-extrabold shadow"
              >
                {creatingBusy
                  ? tx({ vi: 'Đang khởi tạo...', en: 'Creating...', zh: '创建中...' })
                  : tx({
                      vi: 'Mở Bảng Thảo Luận Ngay',
                      en: 'Launch Discussion Board',
                      zh: '立即开启讨论板',
                    })}
              </button>
            </div>
          </form>
        </div>
      )}
    </div>
  );
};

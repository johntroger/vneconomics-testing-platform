import React, { useMemo, useState } from 'react';
import {
  Award,
  Check,
  Edit3,
  ExternalLink,
  GitBranch,
  GripHorizontal,
  Heart,
  MessageCircle,
  Pin,
  Play,
  Send,
  ShieldCheck,
  Star,
  Trash2,
  X,
} from 'lucide-react';
import { MathText } from '../common/MathText';
import { useTranslation } from '../../i18n';
import {
  DISCUSSION_CARD_COLORS,
  type DiscussionBoard,
  type DiscussionPost,
  type UpdateDiscussionPostInput,
} from '../../types/discussion';
import {
  detectLinkPlatformBadge,
  extractYouTubeVideoId,
  isMyRememberedPostId,
} from '../../services/discussionApi';

interface DiscussionPostCardProps {
  board: DiscussionBoard;
  post: DiscussionPost;
  isHostView: boolean;
  myDeviceHash: string;
  connectSourceId?: string | null;
  onSelectForConnect?: (postId: string) => void;
  onToggleLike: (postId: string) => void;
  onAddComment: (postId: string, content: string) => Promise<void>;
  onDeleteComment: (commentId: string) => void;
  onUpdatePost: (input: UpdateDiscussionPostInput) => Promise<void>;
  onDeletePost: (postId: string) => void;
  onEditPostModal: (post: DiscussionPost) => void;
  onOpenLightbox: (imageUrl: string, title: string) => void;
  dragHandleProps?: React.HTMLAttributes<HTMLDivElement>;
}

function formatRelativeTime(
  iso: string,
  intlLocale: string,
  tx: <T>(variants: { vi: T; en: T; zh?: T }) => T,
): string {
  if (!iso) return '';
  const diffSec = Math.max(0, Math.floor((Date.now() - new Date(iso).getTime()) / 1000));
  if (diffSec < 45) return tx({ vi: 'Vừa xong', en: 'Just now', zh: '刚刚' });
  if (diffSec < 3600) {
    const mins = Math.floor(diffSec / 60);
    return tx({ vi: `${mins} phút trước`, en: `${mins}m ago`, zh: `${mins} 分钟前` });
  }
  if (diffSec < 86400) {
    const hrs = Math.floor(diffSec / 3600);
    return tx({ vi: `${hrs} giờ trước`, en: `${hrs}h ago`, zh: `${hrs} 小时前` });
  }
  return new Date(iso).toLocaleDateString(intlLocale);
}

export const DiscussionPostCard: React.FC<DiscussionPostCardProps> = ({
  board,
  post,
  isHostView,
  myDeviceHash,
  connectSourceId,
  onSelectForConnect,
  onToggleLike,
  onAddComment,
  onDeleteComment,
  onUpdatePost,
  onDeletePost,
  onEditPostModal,
  onOpenLightbox,
  dragHandleProps,
}) => {
  const { tx, intlLocale } = useTranslation();
  const [commentsOpen, setCommentsOpen] = useState(post.comments.length > 0 && post.comments.length <= 2);
  const [commentDraft, setCommentDraft] = useState('');
  const [sendingComment, setSendingComment] = useState(false);
  const [gradePopoverOpen, setGradePopoverOpen] = useState(false);
  const [scoreDraft, setScoreDraft] = useState<string>(
    post.teacherScore !== null ? String(post.teacherScore) : '',
  );
  const [starsDraft, setStarsDraft] = useState<number>(post.teacherStars || 0);
  const [feedbackDraft, setFeedbackDraft] = useState<string>(post.teacherFeedback || '');
  const [savingGrade, setSavingGrade] = useState(false);
  const [ytPlaying, setYtPlaying] = useState(false);

  const colorSpec = useMemo(
    () => DISCUSSION_CARD_COLORS.find((c) => c.id === post.cardColor) ?? DISCUSSION_CARD_COLORS[0],
    [post.cardColor],
  );

  const isMine =
    (myDeviceHash !== '' && post.authorHash === myDeviceHash) || isMyRememberedPostId(post.id);
  const hasLiked = myDeviceHash !== '' && post.likeHashes.includes(myDeviceHash);
  const canAuthorEdit = isMine && !board.isLocked;
  const ytVideoId = useMemo(() => extractYouTubeVideoId(post.linkUrl), [post.linkUrl]);
  const linkPlatform = useMemo(() => detectLinkPlatformBadge(post.linkUrl), [post.linkUrl]);

  const isConnectSource = connectSourceId === post.id;
  const isConnectTargetCandidate = Boolean(connectSourceId && connectSourceId !== post.id);

  const handleCommentSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    const trimmed = commentDraft.trim();
    if (!trimmed || sendingComment) return;
    setSendingComment(true);
    await onAddComment(post.id, trimmed);
    setCommentDraft('');
    setSendingComment(false);
    setCommentsOpen(true);
  };

  const handleSaveGrade = async () => {
    setSavingGrade(true);
    const parsedScore =
      scoreDraft.trim() === '' ? null : Math.max(0, Math.min(100, Number(scoreDraft)));
    await onUpdatePost({
      postId: post.id,
      teacherScore: parsedScore !== null && !Number.isNaN(parsedScore) ? parsedScore : null,
      teacherStars: starsDraft,
      teacherFeedback: feedbackDraft.trim(),
    });
    setSavingGrade(false);
    setGradePopoverOpen(false);
  };

  return (
    <article
      className={`rounded-2xl border shadow-sm transition-all duration-150 overflow-hidden ${colorSpec.cardClass} ${colorSpec.accentBorder} ${
        post.isPinned ? 'ring-2 ring-amber-400/90 shadow-md' : 'hover:shadow-md'
      } ${
        isConnectSource
          ? 'ring-4 ring-indigo-500'
          : isConnectTargetCandidate
            ? 'ring-2 ring-dashed ring-indigo-400 cursor-pointer'
            : ''
      }`}
      onClick={() => {
        if (isConnectTargetCandidate && onSelectForConnect) {
          onSelectForConnect(post.id);
        }
      }}
    >
      {/* Pending Approval Banner (Host only) */}
      {post.approvalStatus === 'PENDING' && (
        <div className="bg-amber-100 border-b border-amber-200 px-3.5 py-2 flex items-center justify-between gap-2">
          <span className="text-[11px] font-extrabold text-amber-900">
            {tx({
              vi: '⏳ Đang chờ Giảng viên duyệt hiển thị',
              en: '⏳ Pending instructor approval',
              zh: '⏳ 等待教师审核显示',
            })}
          </span>
          {isHostView && (
            <div className="flex items-center gap-1.5">
              <button
                type="button"
                onClick={(e) => {
                  e.stopPropagation();
                  void onUpdatePost({ postId: post.id, approvalStatus: 'APPROVED' });
                }}
                className="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold flex items-center gap-1"
              >
                <Check className="w-3 h-3" /> {tx({ vi: 'Duyệt', en: 'Approve', zh: '通过' })}
              </button>
              <button
                type="button"
                onClick={(e) => {
                  e.stopPropagation();
                  onDeletePost(post.id);
                }}
                className="px-2 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold"
              >
                {tx({ vi: 'Từ chối', en: 'Reject', zh: '拒绝' })}
              </button>
            </div>
          )}
        </div>
      )}

      {/* Optional Drag Handle for 2D Canvas mode */}
      {dragHandleProps && (
        <div
          {...dragHandleProps}
          className="px-3 py-1.5 bg-slate-900/5 border-b border-slate-200/60 flex items-center justify-between cursor-grab active:cursor-grabbing select-none touch-none"
        >
          <span className="text-[10px] font-bold text-ink-500 flex items-center gap-1">
            <GripHorizontal className="w-3.5 h-3.5" />{' '}
            {tx({ vi: 'Kéo di chuyển thẻ 2D', en: 'Drag to move 2D card', zh: '拖拽移动 2D 卡片' })}
          </span>
          {onSelectForConnect && (
            <button
              type="button"
              onClick={(e) => {
                e.stopPropagation();
                onSelectForConnect(post.id);
              }}
              className={`px-2 py-0.5 rounded-md text-[10px] font-bold flex items-center gap-1 transition ${
                isConnectSource
                  ? 'bg-indigo-600 text-white'
                  : 'bg-white/90 hover:bg-indigo-50 text-indigo-700 border border-indigo-200'
              }`}
            >
              <GitBranch className="w-3 h-3" />
              {isConnectSource
                ? tx({ vi: 'Đang chọn gốc...', en: 'Source selected...', zh: '已选起点...' })
                : isConnectTargetCandidate
                  ? tx({ vi: 'Nối tới đây', en: 'Connect here', zh: '连线到此' })
                  : tx({ vi: 'Nối mũi tên', en: 'Connect', zh: '连线' })}
            </button>
          )}
        </div>
      )}

      <div className="p-3.5 sm:p-4 space-y-2.5">
        {/* Card Header: Author, Group, Pin & Actions */}
        <div className="flex items-start justify-between gap-2">
          <div className="min-w-0 flex-1">
            <div className="flex flex-wrap items-center gap-1.5">
              <span className="text-xs font-extrabold text-ink-900 truncate max-w-[170px]">
                {post.authorName}
              </span>
              {isHostView && post.studentCode && (
                <span className="px-1.5 py-0.5 rounded bg-slate-100 border border-slate-200 text-[10px] font-mono font-bold text-ink-700">
                  {post.studentCode}
                </span>
              )}
              {post.groupName && (
                <span className="px-2 py-0.5 rounded-full bg-brand-50 border border-brand-200 text-[10px] font-bold text-brand-700">
                  {post.groupName}
                </span>
              )}
              {isMine && (
                <span className="px-1.5 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-[10px] font-bold text-emerald-700">
                  {tx({ vi: 'Của bạn', en: 'Yours', zh: '我的' })}
                </span>
              )}
            </div>
            <p className="text-[10px] text-ink-400 mt-0.5">
              {formatRelativeTime(post.createdAt, intlLocale, tx)}
            </p>
          </div>

          <div className="flex items-center gap-1 shrink-0">
            {post.isPinned && (
              <span
                title={tx({
                  vi: 'Thẻ được Giảng viên ghim nổi bật',
                  en: 'Pinned by instructor',
                  zh: '教师已置顶',
                })}
                className="p-1 rounded-lg bg-amber-100 text-amber-700"
              >
                <Pin className="w-3.5 h-3.5 fill-amber-500" />
              </span>
            )}
            {isHostView && (
              <>
                <button
                  type="button"
                  onClick={(e) => {
                    e.stopPropagation();
                    void onUpdatePost({ postId: post.id, isPinned: !post.isPinned });
                  }}
                  title={
                    post.isPinned
                      ? tx({ vi: 'Bỏ ghim thẻ', en: 'Unpin card', zh: '取消置顶' })
                      : tx({ vi: 'Ghim nổi bật đầu bảng', en: 'Pin to top', zh: '置顶卡片' })
                  }
                  className="p-1 rounded-lg hover:bg-black/5 text-ink-500 hover:text-amber-700"
                >
                  <Pin className="w-3.5 h-3.5" />
                </button>
                <button
                  type="button"
                  onClick={(e) => {
                    e.stopPropagation();
                    setScoreDraft(post.teacherScore !== null ? String(post.teacherScore) : '');
                    setStarsDraft(post.teacherStars || 0);
                    setFeedbackDraft(post.teacherFeedback || '');
                    setGradePopoverOpen((v) => !v);
                  }}
                  title={tx({
                    vi: 'Chấm điểm / gắn sao nhận xét thẻ này',
                    en: 'Grade / rate this card',
                    zh: '为此卡片评分/点评',
                  })}
                  className={`p-1 rounded-lg transition ${
                    post.teacherScore !== null || post.teacherStars > 0
                      ? 'bg-amber-100 text-amber-800'
                      : 'hover:bg-black/5 text-ink-500 hover:text-indigo-700'
                  }`}
                >
                  <Award className="w-3.5 h-3.5" />
                </button>
              </>
            )}
            {(isHostView || canAuthorEdit) && (
              <button
                type="button"
                onClick={(e) => {
                  e.stopPropagation();
                  onEditPostModal(post);
                }}
                title={tx({ vi: 'Chỉnh sửa nội dung thẻ', en: 'Edit card', zh: '编辑卡片' })}
                className="p-1 rounded-lg hover:bg-black/5 text-ink-500 hover:text-brand-700"
              >
                <Edit3 className="w-3.5 h-3.5" />
              </button>
            )}
            {(isHostView || canAuthorEdit) && (
              <button
                type="button"
                onClick={(e) => {
                  e.stopPropagation();
                  onDeletePost(post.id);
                }}
                title={tx({ vi: 'Xóa thẻ', en: 'Delete card', zh: '删除卡片' })}
                className="p-1 rounded-lg hover:bg-rose-50 text-ink-400 hover:text-rose-600"
              >
                <Trash2 className="w-3.5 h-3.5" />
              </button>
            )}
          </div>
        </div>

        {/* Title & Body Content (with KaTeX support) */}
        {post.title && (
          <h3 className="text-sm font-extrabold text-ink-900 leading-snug break-words">
            <MathText text={post.title} />
          </h3>
        )}
        {post.content && (
          <div className="text-xs sm:text-[13px] text-ink-800 leading-relaxed whitespace-pre-wrap break-words">
            <MathText text={post.content} />
          </div>
        )}

        {/* Attached Image or Hand-drawn Sketch */}
        {post.mediaImage && (
          <div className="rounded-xl overflow-hidden border border-slate-200/80 bg-white">
            <button
              type="button"
              onClick={(e) => {
                e.stopPropagation();
                onOpenLightbox(post.mediaImage!, post.title || post.authorName);
              }}
              className="w-full block group relative"
            >
              <img
                src={post.mediaImage}
                alt={
                  post.title ||
                  tx({ vi: 'Đính kèm thảo luận', en: 'Discussion attachment', zh: '讨论附件' })
                }
                loading="lazy"
                className="w-full max-h-64 object-contain bg-slate-50 group-hover:brightness-95 transition"
              />
              <span className="absolute bottom-2 right-2 px-2 py-0.5 rounded-md bg-black/60 text-white text-[10px] font-semibold opacity-0 group-hover:opacity-100 transition">
                {tx({ vi: 'Phóng to', en: 'Zoom', zh: '放大' })}
              </span>
            </button>
          </div>
        )}

        {/* Attached Smart Link / YouTube */}
        {post.linkUrl && (
          <div className="rounded-xl border border-slate-200/90 bg-white/90 overflow-hidden">
            {ytVideoId ? (
              ytPlaying ? (
                <div className="aspect-video w-full bg-black">
                  <iframe
                    src={`https://www.youtube.com/embed/${ytVideoId}?autoplay=1`}
                    title={post.linkLabel || 'YouTube video'}
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowFullScreen
                    className="w-full h-full border-0"
                  />
                </div>
              ) : (
                <button
                  type="button"
                  onClick={(e) => {
                    e.stopPropagation();
                    setYtPlaying(true);
                  }}
                  className="relative w-full aspect-video bg-slate-900 block group overflow-hidden"
                >
                  <img
                    src={`https://img.youtube.com/vi/${ytVideoId}/hqdefault.jpg`}
                    alt="YouTube thumbnail"
                    loading="lazy"
                    className="w-full h-full object-cover opacity-90 group-hover:scale-105 transition duration-300"
                  />
                  <span className="absolute inset-0 flex items-center justify-center">
                    <span className="w-11 h-11 rounded-full bg-rose-600 text-white flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                      <Play className="w-5 h-5 fill-white ml-0.5" />
                    </span>
                  </span>
                </button>
              )
            ) : null}
            <a
              href={post.linkUrl}
              target="_blank"
              rel="noopener noreferrer"
              onClick={(e) => e.stopPropagation()}
              className="px-3 py-2 flex items-center justify-between gap-2 hover:bg-slate-50 transition"
            >
              <div className="min-w-0">
                <span className="inline-block text-[10px] font-extrabold uppercase tracking-wider text-brand-700">
                  {linkPlatform}
                </span>
                <p className="text-xs font-semibold text-ink-800 truncate">
                  {post.linkLabel || post.linkUrl}
                </p>
              </div>
              <ExternalLink className="w-3.5 h-3.5 text-ink-400 shrink-0" />
            </a>
          </div>
        )}

        {/* Teacher Score / Stars / Feedback Badge */}
        {(post.teacherStars > 0 || post.teacherScore !== null || post.teacherFeedback) && (
          <div className="rounded-xl bg-amber-50/90 border border-amber-200 px-3 py-2 space-y-1">
            <div className="flex flex-wrap items-center justify-between gap-1.5">
              <span className="text-[11px] font-extrabold text-amber-900 flex items-center gap-1">
                <ShieldCheck className="w-3.5 h-3.5 text-amber-700" />{' '}
                {tx({ vi: 'Đánh giá Giảng viên', en: 'Instructor Evaluation', zh: '教师评价' })}
              </span>
              <div className="flex items-center gap-2">
                {post.teacherStars > 0 && (
                  <span className="inline-flex items-center gap-0.5 text-amber-500">
                    {Array.from({ length: post.teacherStars }).map((_, idx) => (
                      <Star key={idx} className="w-3.5 h-3.5 fill-amber-400 text-amber-500" />
                    ))}
                  </span>
                )}
                {post.teacherScore !== null && (
                  <span className="px-2 py-0.5 rounded-full bg-amber-600 text-white text-[11px] font-extrabold">
                    {tx({
                      vi: `${post.teacherScore} điểm`,
                      en: `${post.teacherScore} pts`,
                      zh: `${post.teacherScore} 分`,
                    })}
                  </span>
                )}
              </div>
            </div>
            {post.teacherFeedback && (
              <p className="text-xs text-amber-950 leading-snug">{post.teacherFeedback}</p>
            )}
          </div>
        )}

        {/* Inline Host Grading Box */}
        {isHostView && gradePopoverOpen && (
          <div
            onClick={(e) => e.stopPropagation()}
            className="rounded-xl bg-white border-2 border-indigo-200 p-3 space-y-2.5 shadow-sm"
          >
            <div className="flex items-center justify-between">
              <span className="text-xs font-extrabold text-indigo-900">
                {tx({ vi: 'Chấm điểm & Nhận xét thẻ', en: 'Grade & Review Card', zh: '卡片评分与点评' })}
              </span>
              <button
                type="button"
                onClick={() => setGradePopoverOpen(false)}
                className="p-0.5 rounded hover:bg-slate-100 text-ink-500"
              >
                <X className="w-3.5 h-3.5" />
              </button>
            </div>
            <div className="flex items-center justify-between gap-2">
              <div className="flex items-center gap-1">
                {[1, 2, 3, 4, 5].map((st) => (
                  <button
                    key={st}
                    type="button"
                    onClick={() => setStarsDraft(starsDraft === st ? 0 : st)}
                    className="p-0.5"
                  >
                    <Star
                      className={`w-4 h-4 ${
                        st <= starsDraft ? 'fill-amber-400 text-amber-500' : 'text-slate-300'
                      }`}
                    />
                  </button>
                ))}
              </div>
              <div className="flex items-center gap-1.5">
                <label className="text-[11px] font-bold text-ink-600">
                  {tx({ vi: 'Điểm:', en: 'Score:', zh: '分数：' })}
                </label>
                <input
                  type="number"
                  step="0.25"
                  min="0"
                  max="100"
                  value={scoreDraft}
                  onChange={(e) => setScoreDraft(e.target.value)}
                  placeholder={tx({ vi: 'VD: 9.5', en: 'e.g. 9.5', zh: '如：9.5' })}
                  className="w-20 h-7 px-2 rounded-lg border border-slate-200 text-xs font-bold text-ink-900"
                />
              </div>
            </div>
            <input
              type="text"
              value={feedbackDraft}
              onChange={(e) => setFeedbackDraft(e.target.value)}
              placeholder={tx({
                vi: 'Nhận xét ngắn của Giảng viên...',
                en: 'Short instructor feedback...',
                zh: '教师简短评语...',
              })}
              className="w-full h-8 px-2.5 rounded-lg border border-slate-200 text-xs"
            />
            <div className="flex justify-end gap-1.5">
              <button
                type="button"
                disabled={savingGrade}
                onClick={() => void handleSaveGrade()}
                className="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold"
              >
                {savingGrade
                  ? tx({ vi: 'Đang lưu...', en: 'Saving...', zh: '保存中...' })
                  : tx({ vi: 'Lưu đánh giá', en: 'Save Evaluation', zh: '保存评价' })}
              </button>
            </div>
          </div>
        )}

        {/* Footer: Reactions, Comments Count & Move Column */}
        <div className="pt-2 border-t border-slate-200/70 flex items-center justify-between gap-2">
          <div className="flex items-center gap-2">
            {board.allowReactions && (
              <button
                type="button"
                disabled={board.isLocked && !isHostView}
                onClick={(e) => {
                  e.stopPropagation();
                  onToggleLike(post.id);
                }}
                className={`h-7 px-2.5 rounded-full text-xs font-bold inline-flex items-center gap-1 transition ${
                  hasLiked
                    ? 'bg-rose-100 border border-rose-300 text-rose-700'
                    : 'bg-slate-100/90 hover:bg-rose-50 text-ink-600 hover:text-rose-600 border border-transparent'
                }`}
              >
                <Heart className={`w-3.5 h-3.5 ${hasLiked ? 'fill-rose-600 text-rose-600' : ''}`} />
                <span>{post.likeCount}</span>
              </button>
            )}

            {board.allowComments && (
              <button
                type="button"
                onClick={(e) => {
                  e.stopPropagation();
                  setCommentsOpen((v) => !v);
                }}
                className={`h-7 px-2.5 rounded-full text-xs font-bold inline-flex items-center gap-1 transition ${
                  commentsOpen || post.comments.length > 0
                    ? 'bg-brand-50 text-brand-700 border border-brand-200/80'
                    : 'bg-slate-100/90 hover:bg-slate-200/70 text-ink-600'
                }`}
              >
                <MessageCircle className="w-3.5 h-3.5" />
                <span>{post.comments.length}</span>
              </button>
            )}
          </div>

          {isHostView && board.layoutMode === 'SHELF' && board.columns.length > 1 && (
            <select
              value={post.columnId}
              onClick={(e) => e.stopPropagation()}
              onChange={(e) => {
                void onUpdatePost({ postId: post.id, columnId: e.target.value });
              }}
              aria-label={tx({
                vi: 'Chuyển cột thảo luận',
                en: 'Move to column',
                zh: '移动至分栏',
              })}
              className="h-7 max-w-[130px] px-2 rounded-lg border border-slate-200 bg-white/80 text-[11px] font-semibold text-ink-600 truncate"
            >
              {board.columns.map((col) => (
                <option key={col.id} value={col.id}>
                  → {col.title}
                </option>
              ))}
            </select>
          )}
        </div>

        {/* Comments Thread */}
        {board.allowComments && commentsOpen && (
          <div
            onClick={(e) => e.stopPropagation()}
            className="pt-2 border-t border-slate-200/60 space-y-2"
          >
            {post.comments.length > 0 && (
              <div className="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                {post.comments.map((cmt) => {
                  const canDeleteCmt =
                    isHostView || (myDeviceHash !== '' && cmt.authorHash === myDeviceHash);
                  return (
                    <div
                      key={cmt.id}
                      className={`rounded-xl px-2.5 py-1.5 text-xs ${
                        cmt.isHost
                          ? 'bg-emerald-50/90 border border-emerald-200'
                          : 'bg-slate-50/95 border border-slate-200/70'
                      }`}
                    >
                      <div className="flex items-center justify-between gap-1">
                        <div className="flex items-center gap-1.5 min-w-0">
                          <span className="font-extrabold text-ink-900 truncate">
                            {cmt.authorName}
                          </span>
                          {cmt.isHost && (
                            <span className="px-1.5 py-0.2 rounded bg-emerald-600 text-white text-[9px] font-extrabold">
                              {tx({ vi: 'GV', en: 'Host', zh: '教师' })}
                            </span>
                          )}
                          {cmt.groupName && !cmt.isHost && (
                            <span className="text-[10px] font-semibold text-ink-500">
                              • {cmt.groupName}
                            </span>
                          )}
                        </div>
                        {canDeleteCmt && (
                          <button
                            type="button"
                            onClick={() => onDeleteComment(cmt.id)}
                            className="text-ink-400 hover:text-rose-600 p-0.5"
                            title={tx({
                              vi: 'Xóa bình luận',
                              en: 'Delete comment',
                              zh: '删除评论',
                            })}
                          >
                            <X className="w-3 h-3" />
                          </button>
                        )}
                      </div>
                      <p className="text-ink-700 mt-0.5 leading-snug break-words">
                        <MathText text={cmt.content} />
                      </p>
                    </div>
                  );
                })}
              </div>
            )}

            {(!board.isLocked || isHostView) && (
              <form onSubmit={(e) => void handleCommentSubmit(e)} className="flex items-center gap-1.5">
                <input
                  type="text"
                  value={commentDraft}
                  onChange={(e) => setCommentDraft(e.target.value)}
                  placeholder={tx({
                    vi: 'Viết câu hỏi / phản biện...',
                    en: 'Write a question / comment...',
                    zh: '输入问题或评论...',
                  })}
                  className="flex-1 h-8 px-2.5 rounded-xl border border-slate-200 bg-white text-xs text-ink-900 focus:outline-none focus:border-brand-500"
                />
                <button
                  type="submit"
                  disabled={!commentDraft.trim() || sendingComment}
                  className="h-8 w-8 rounded-xl bg-brand-600 hover:bg-brand-700 disabled:opacity-40 text-white flex items-center justify-center shrink-0"
                  aria-label={tx({ vi: 'Gửi bình luận', en: 'Send comment', zh: '发送评论' })}
                >
                  <Send className="w-3.5 h-3.5" />
                </button>
              </form>
            )}
          </div>
        )}
      </div>
    </article>
  );
};

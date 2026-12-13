import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import QRCode from 'qrcode';
import {
  ArrowLeft,
  Award,
  Check,
  Columns3,
  Copy,
  Download,
  EyeOff,
  FileSpreadsheet,
  Filter,
  GitBranch,
  Image as ImageIcon,
  LayoutGrid,
  Link2,
  List,
  Lock,
  Maximize2,
  Mic,
  Paintbrush,
  Plus,
  QrCode,
  RefreshCw,
  Search,
  Settings,
  ShieldAlert,
  Sparkles,
  Trash2,
  Unlock,
  Upload,
  Users,
  X,
} from 'lucide-react';
import { MathText } from '../common/MathText';
import { InfoHint } from '../common/InfoHint';
import { useTranslation } from '../../i18n';
import { SketchPadCanvas } from './SketchPadCanvas';
import { DiscussionPostCard } from './DiscussionPostCard';
import { GroupMembersModal } from './GroupMembersModal';
import { DiscussionPitchStageModal } from './DiscussionPitchStageModal';
import {
  DISCUSSION_CARD_COLORS,
  DISCUSSION_LAYOUT_SPECS,
  DISCUSSION_WALLPAPERS,
  getLocalizedBoardLayoutLabel,
  getLocalizedCardColorLabel,
  getLocalizedColumnColorLabel,
  getLocalizedWallpaperName,
  type DiscussionBoard,
  type DiscussionBoardSnapshot,
  type DiscussionCardColor,
  type DiscussionColumn,
  type DiscussionColumnColor,
  type DiscussionGroupMember,
  type DiscussionLayoutMode,
  type DiscussionMediaKind,
  type DiscussionPitchContribRecord,
  type DiscussionPitchState,
  type DiscussionPitchVoteRecord,
  type DiscussionPost,
  type DiscussionWallpaperId,
  type UpdateDiscussionPostInput,
} from '../../types/discussion';
import {
  addDiscussionComment,
  aggregateDiscussionContributors,
  compressDiscussionImageFile,
  connectDiscussionPosts,
  createDefaultPitchState,
  createDiscussionPost,
  deleteDiscussionComment,
  deleteDiscussionPost,
  exportDiscussionBoardXlsx,
  fetchDiscussionBoardByPin,
  getCachedMyDeviceHash,
  getSavedDiscussionStudentProfile,
  initMyDiscussionDeviceHash,
  moveDiscussionPostCanvas,
  pushDiscussionRewardsToClassPoints,
  saveDiscussionColumnMembers,
  saveDiscussionStudentProfile,
  submitDiscussionPitchContribution,
  submitDiscussionPitchVote,
  subscribeDiscussionRealtime,
  subscribeDiscussionUpdates,
  toggleDiscussionPostLike,
  updateDiscussionBoard,
  updateDiscussionPitchState,
  updateDiscussionPost,
} from '../../services/discussionApi';
import {
  collectColumnMembers,
  computeAudienceReviewerBonuses,
  computeColumnPitchResult,
} from '../../utils/discussionEngine';
import { fetchAttendanceClasses } from '../../services/attendanceApi';
import type { AttendanceClass } from '../../types/attendance';

interface DiscussionBoardWorkspaceProps {
  initialSnapshot: DiscussionBoardSnapshot;
  onBackToHub?: () => void;
}

const COLUMN_HEADER_STYLES: Record<DiscussionColumnColor, string> = {
  indigo: 'bg-indigo-600 text-white',
  emerald: 'bg-emerald-600 text-white',
  amber: 'bg-amber-500 text-white',
  rose: 'bg-rose-600 text-white',
  sky: 'bg-sky-600 text-white',
  violet: 'bg-violet-600 text-white',
  slate: 'bg-slate-700 text-white',
};

export const DiscussionBoardWorkspace: React.FC<DiscussionBoardWorkspaceProps> = ({
  initialSnapshot,
  onBackToHub,
}) => {
  const { tx } = useTranslation();
  const [board, setBoard] = useState<DiscussionBoard>(initialSnapshot.board);
  const [posts, setPosts] = useState<DiscussionPost[]>(initialSnapshot.posts);
  const [pitchVotes, setPitchVotes] = useState<DiscussionPitchVoteRecord[]>(
    initialSnapshot.pitchVotes ?? [],
  );
  const [pitchContributions, setPitchContributions] = useState<DiscussionPitchContribRecord[]>(
    initialSnapshot.pitchContributions ?? [],
  );
  const [isHostView, setIsHostView] = useState<boolean>(initialSnapshot.isHostView);
  const [myDeviceHash, setMyDeviceHash] = useState<string>(() => getCachedMyDeviceHash());

  // Filter & Sort states
  const [searchQuery, setSearchQuery] = useState('');
  const [filterColumnId, setFilterColumnId] = useState<string>('ALL');
  const [sortBy, setSortBy] = useState<'NEWEST' | 'MOST_LIKED' | 'HIGHEST_SCORE'>('NEWEST');
  const [onlyPending, setOnlyPending] = useState(false);
  const [descExpanded, setDescExpanded] = useState(false);

  // Toast / status banner
  const [toast, setToast] = useState<{ text: string; tone: 'ok' | 'warn' } | null>(null);
  const showToast = useCallback((text: string, tone: 'ok' | 'warn' = 'ok') => {
    setToast({ text, tone });
    window.setTimeout(() => {
      setToast((prev) => (prev?.text === text ? null : prev));
    }, 3200);
  }, []);

  // Modals
  const [qrModalOpen, setQrModalOpen] = useState(false);
  const [qrDataUrl, setQrDataUrl] = useState('');
  const [copiedLink, setCopiedLink] = useState(false);
  const [lightbox, setLightbox] = useState<{ url: string; title: string } | null>(null);

  // Composer Modal (Create / Edit Post)
  const [composerOpen, setComposerOpen] = useState(false);
  const [editingPost, setEditingPost] = useState<DiscussionPost | null>(null);
  const [authorName, setAuthorName] = useState('');
  const [studentCode, setStudentCode] = useState('');
  const [groupName, setGroupName] = useState('');
  const [targetColumnId, setTargetColumnId] = useState('');
  const [postTitle, setPostTitle] = useState('');
  const [postContent, setPostContent] = useState('');
  const [cardColor, setCardColor] = useState<DiscussionCardColor>('white');
  const [mediaKind, setMediaKind] = useState<DiscussionMediaKind>('NONE');
  const [mediaImage, setMediaImage] = useState<string | null>(null);
  const [linkUrl, setLinkUrl] = useState('');
  const [linkLabel, setLinkLabel] = useState('');
  const [submittingPost, setSubmittingPost] = useState(false);
  const [composerError, setComposerError] = useState('');

  // Host Settings Modal
  const [settingsOpen, setSettingsOpen] = useState(false);
  const [classes, setClasses] = useState<AttendanceClass[]>([]);
  const [cfgTitle, setCfgTitle] = useState(board.title);
  const [cfgDesc, setCfgDesc] = useState(board.description);
  const [cfgClassId, setCfgClassId] = useState(board.classId);
  const [cfgLayout, setCfgLayout] = useState<DiscussionLayoutMode>(board.layoutMode);
  const [cfgWallpaper, setCfgWallpaper] = useState<DiscussionWallpaperId>(board.wallpaperId);
  const [cfgColumns, setCfgColumns] = useState<DiscussionColumn[]>(board.columns);
  const [cfgLocked, setCfgLocked] = useState(board.isLocked);
  const [cfgApproval, setCfgApproval] = useState(board.requireApproval);
  const [cfgHideAuthors, setCfgHideAuthors] = useState(board.hideAuthors);
  const [cfgReqCode, setCfgReqCode] = useState(board.requireStudentCode);
  const [cfgComments, setCfgComments] = useState(board.allowComments);
  const [cfgReactions, setCfgReactions] = useState(board.allowReactions);
  const [savingSettings, setSavingSettings] = useState(false);

  // Gradebook & Rewards Modal
  const [gradeModalOpen, setGradeModalOpen] = useState(false);
  const [gradeTab, setGradeTab] = useState<'PITCH' | 'AUDIENCE' | 'POSTS'>('PITCH');
  const [maxPitchBonus, setMaxPitchBonus] = useState(2.0);
  const [audienceBonusPts, setAudienceBonusPts] = useState(0.25);
  const [rewardClassId, setRewardClassId] = useState(board.classId || '');
  const [customPointsMap, setCustomPointsMap] = useState<Record<string, number>>({});
  const [pushingPoints, setPushingPoints] = useState(false);

  // Live Presentation Stage & Group Members Modal
  const [pitchStageOpen, setPitchStageOpen] = useState(false);
  const [membersModalColId, setMembersModalColId] = useState<string | null>(null);

  // 2D Canvas Dragging & Connecting
  const [dragPosOverrides, setDragPosOverrides] = useState<Record<string, { x: number; y: number }>>(
    {},
  );
  const dragRef = useRef<{
    postId: string;
    startClientX: number;
    startClientY: number;
    origX: number;
    origY: number;
  } | null>(null);
  const [connectSourceId, setConnectSourceId] = useState<string | null>(null);
  const [pendingConnectTarget, setPendingConnectTarget] = useState<{
    fromId: string;
    toId: string;
  } | null>(null);
  const [connectLabelDraft, setConnectLabelDraft] = useState('');

  const versionRef = useRef<number>(initialSnapshot.board.stateVersion);
  const boardPinRef = useRef<string>(initialSnapshot.board.boardPin);
  const boardIdRef = useRef<string>(initialSnapshot.board.id);
  const isHostRef = useRef<boolean>(initialSnapshot.isHostView);

  useEffect(() => {
    versionRef.current = board.stateVersion;
    boardPinRef.current = board.boardPin;
    boardIdRef.current = board.id;
    isHostRef.current = isHostView;
  }, [board.stateVersion, board.boardPin, board.id, isHostView]);

  useEffect(() => {
    void initMyDiscussionDeviceHash().then((h) => setMyDeviceHash(h));
    const saved = getSavedDiscussionStudentProfile();
    setAuthorName(saved.authorName);
    setStudentCode(saved.studentCode);
    setGroupName(saved.groupName);
  }, []);

  const applySnapshot = useCallback((snap: DiscussionBoardSnapshot) => {
    setBoard(snap.board);
    setPosts(snap.posts);
    setPitchVotes(snap.pitchVotes ?? []);
    setPitchContributions(snap.pitchContributions ?? []);
    setIsHostView(snap.isHostView);
    setDragPosOverrides({});
  }, []);

  const refreshLive = useCallback(
    async (forceFull = false) => {
      if (dragRef.current) return; // Don't overwrite mid-drag
      const res = await fetchDiscussionBoardByPin(boardPinRef.current, {
        preferHost: isHostRef.current,
        boardIdHint: boardIdRef.current,
        sinceVersion: forceFull ? undefined : versionRef.current,
      });
      if (res.ok && !res.unchanged && res.snapshot) {
        applySnapshot(res.snapshot);
      }
    },
    [applySnapshot],
  );

  // Live polling + BroadcastChannel instant sync
  useEffect(() => {
    const unsub = subscribeDiscussionUpdates((updatedId, updatedPin) => {
      if (
        updatedId === '*' ||
        updatedId === boardIdRef.current ||
        (updatedPin && updatedPin.toUpperCase() === boardPinRef.current.toUpperCase())
      ) {
        void refreshLive(true);
      }
    });
    const unsubRealtime = subscribeDiscussionRealtime(board.boardPin, () => {
      void refreshLive(false);
    });
    const timer = window.setInterval(() => {
      if (document.visibilityState === 'visible') {
        void refreshLive(false);
      }
    }, 3500);
    return () => {
      unsub();
      unsubRealtime();
      window.clearInterval(timer);
    };
  }, [board.boardPin, refreshLive]);

  const shareUrl = useMemo(() => {
    const origin = typeof window !== 'undefined' ? window.location.origin : '';
    return `${origin}/thao-luan-nhom/${encodeURIComponent(board.boardPin)}`;
  }, [board.boardPin]);

  useEffect(() => {
    if (!qrModalOpen) return;
    void QRCode.toDataURL(shareUrl, { width: 380, margin: 1 })
      .then((url) => setQrDataUrl(url))
      .catch(() => setQrDataUrl(''));
  }, [qrModalOpen, shareUrl]);

  const loadInstructorClasses = useCallback(async () => {
    const res = await fetchAttendanceClasses();
    if (res.ok && res.classes) {
      setClasses(res.classes);
      if (!rewardClassId && (board.classId || res.classes[0]?.id)) {
        setRewardClassId(board.classId || res.classes[0]?.id || '');
      }
    }
  }, [board.classId, rewardClassId]);

  const wallpaperSpec = useMemo(
    () =>
      DISCUSSION_WALLPAPERS.find((w) => w.id === board.wallpaperId) ?? DISCUSSION_WALLPAPERS[0],
    [board.wallpaperId],
  );

  const filteredPosts = useMemo(() => {
    const q = searchQuery.trim().toLowerCase();
    const list = posts.filter((p) => {
      if (onlyPending && p.approvalStatus !== 'PENDING') return false;
      if (filterColumnId !== 'ALL' && p.columnId !== filterColumnId) return false;
      if (q) {
        const hay = `${p.title} ${p.content} ${p.authorName} ${p.groupName} ${p.studentCode || ''}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });

    return [...list].sort((a, b) => {
      if (a.isPinned !== b.isPinned) return a.isPinned ? -1 : 1;
      if (sortBy === 'MOST_LIKED') {
        return b.likeCount - a.likeCount || b.createdAt.localeCompare(a.createdAt);
      }
      if (sortBy === 'HIGHEST_SCORE') {
        return (b.teacherScore ?? -1) - (a.teacherScore ?? -1) || b.teacherStars - a.teacherStars;
      }
      return b.createdAt.localeCompare(a.createdAt);
    });
  }, [posts, onlyPending, filterColumnId, searchQuery, sortBy]);

  // Open Post Composer (for new card or editing existing card)
  const openCreateComposer = (defaultColId?: string) => {
    if (!isHostView && board.isLocked) {
      showToast(
        tx({
          vi: 'Bảng thảo luận hiện đang khóa đăng bài mới.',
          en: 'This discussion board is currently locked for new posts.',
          zh: '该讨论板当前已锁定，暂停发布新帖。',
        }),
        'warn',
      );
      return;
    }
    setEditingPost(null);
    const col =
      defaultColId ||
      (filterColumnId !== 'ALL' ? filterColumnId : '') ||
      board.columns[0]?.id ||
      '';
    setTargetColumnId(col);
    setPostTitle('');
    setPostContent('');
    setCardColor('white');
    setMediaKind('NONE');
    setMediaImage(null);
    setLinkUrl('');
    setLinkLabel('');
    setComposerError('');
    setComposerOpen(true);
  };

  const openEditComposer = (post: DiscussionPost) => {
    setEditingPost(post);
    setTargetColumnId(post.columnId || board.columns[0]?.id || '');
    setGroupName(post.groupName || groupName);
    setPostTitle(post.title);
    setPostContent(post.content);
    setCardColor(post.cardColor);
    setMediaKind(post.mediaKind);
    setMediaImage(post.mediaImage);
    setLinkUrl(post.linkUrl || '');
    setLinkLabel(post.linkLabel || '');
    setComposerError('');
    setComposerOpen(true);
  };

  const handleImageFileSelect = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    try {
      const webp = await compressDiscussionImageFile(file);
      setMediaImage(webp);
      setMediaKind('IMAGE');
      setComposerError('');
    } catch (err) {
      setComposerError(
        err instanceof Error
          ? err.message
          : tx({
              vi: 'Không thể nén ảnh.',
              en: 'Unable to compress image.',
              zh: '无法压缩图片。',
            }),
      );
    } finally {
      e.target.value = '';
    }
  };

  const handleSubmitComposer = async (e: React.FormEvent) => {
    e.preventDefault();
    setComposerError('');

    if (editingPost) {
      setSubmittingPost(true);
      const res = await updateDiscussionPost(board.id, {
        postId: editingPost.id,
        title: postTitle.trim(),
        content: postContent.trim(),
        cardColor,
        columnId: targetColumnId,
        groupName: groupName.trim(),
      });
      setSubmittingPost(false);
      if (!res.ok) {
        setComposerError(
          res.error ||
            tx({
              vi: 'Cập nhật thẻ thất bại.',
              en: 'Failed to update card.',
              zh: '更新卡片失败。',
            }),
        );
        return;
      }
      if (res.snapshot) applySnapshot(res.snapshot);
      setComposerOpen(false);
      showToast(
        tx({
          vi: 'Đã cập nhật thẻ thảo luận.',
          en: 'Discussion card updated.',
          zh: '讨论卡片已更新。',
        }),
      );
      return;
    }

    const finalAuthor =
      authorName.trim() || (isHostView ? tx({ vi: 'Giảng viên', en: 'Instructor', zh: '教师' }) : '');
    if (!finalAuthor) {
      setComposerError(
        tx({
          vi: 'Vui lòng nhập Họ tên (hoặc Tên hiển thị) của bạn.',
          en: 'Please enter your Full Name (or Display Name).',
          zh: '请输入您的姓名（或显示名称）。',
        }),
      );
      return;
    }
    if (!isHostView && board.requireStudentCode && !studentCode.trim()) {
      setComposerError(
        tx({
          vi: 'Giảng viên yêu cầu nhập Mã số sinh viên (MSSV) trên bảng này.',
          en: 'The instructor requires a Student ID on this board.',
          zh: '教师要求在本看板填写学号。',
        }),
      );
      return;
    }

    saveDiscussionStudentProfile({
      authorName: finalAuthor,
      studentCode: studentCode.trim().toUpperCase(),
      groupName: groupName.trim(),
    });

    setSubmittingPost(true);
    const res = await createDiscussionPost({
      boardId: board.id,
      boardPin: board.boardPin,
      columnId: targetColumnId || board.columns[0]?.id,
      authorName: finalAuthor,
      studentCode: studentCode.trim().toUpperCase(),
      groupName: groupName.trim(),
      title: postTitle.trim(),
      content: postContent.trim(),
      cardColor,
      mediaKind,
      mediaImage: mediaKind === 'IMAGE' || mediaKind === 'SKETCH' ? mediaImage : null,
      linkUrl: mediaKind === 'LINK' ? linkUrl.trim() : null,
      linkLabel: mediaKind === 'LINK' ? linkLabel.trim() : '',
    });
    setSubmittingPost(false);

    if (!res.ok) {
      setComposerError(
        res.error ||
          tx({
            vi: 'Không thể đăng bài.',
            en: 'Unable to publish post.',
            zh: '无法发布帖子。',
          }),
      );
      return;
    }
    if (res.snapshot) {
      applySnapshot(res.snapshot);
      if (res.snapshot.approvalStatus === 'PENDING') {
        showToast(
          tx({
            vi: 'Đã gửi bài! Thẻ của bạn đang chờ Giảng viên duyệt hiển thị.',
            en: 'Submitted! Your card is pending instructor approval.',
            zh: '已提交！您的卡片正在等待教师审核显示。',
          }),
          'warn',
        );
      } else {
        showToast(
          tx({
            vi: 'Đã ghim thẻ ý kiến lên bảng thảo luận!',
            en: 'Your idea card has been pinned to the board!',
            zh: '已将观点卡片固定到讨论板！',
          }),
        );
      }
    }
    setComposerOpen(false);
  };

  const handleToggleLike = async (postId: string) => {
    const res = await toggleDiscussionPostLike(board.id, postId);
    if (res.ok && res.snapshot) {
      applySnapshot(res.snapshot);
    } else if (res.error) {
      showToast(res.error, 'warn');
    }
  };

  const handleAddComment = async (postId: string, content: string) => {
    const saved = getSavedDiscussionStudentProfile();
    const cAuthor =
      saved.authorName ||
      authorName.trim() ||
      (isHostView
        ? tx({ vi: 'Giảng viên', en: 'Instructor', zh: '教师' })
        : tx({ vi: 'Sinh viên', en: 'Student', zh: '学生' }));
    const res = await addDiscussionComment(board.id, {
      postId,
      authorName: cAuthor,
      studentCode: saved.studentCode || studentCode,
      groupName: saved.groupName || groupName,
      content,
    });
    if (res.ok && res.snapshot) {
      applySnapshot(res.snapshot);
    } else if (res.error) {
      showToast(res.error, 'warn');
    }
  };

  const handleDeleteComment = async (commentId: string) => {
    const res = await deleteDiscussionComment(board.id, commentId);
    if (res.ok && res.snapshot) applySnapshot(res.snapshot);
  };

  const handleUpdatePost = async (input: UpdateDiscussionPostInput) => {
    const res = await updateDiscussionPost(board.id, input);
    if (res.ok && res.snapshot) {
      applySnapshot(res.snapshot);
    } else if (res.error) {
      showToast(res.error, 'warn');
    }
  };

  const handleDeletePost = async (postId: string) => {
    const res = await deleteDiscussionPost(board.id, postId);
    if (res.ok && res.snapshot) {
      applySnapshot(res.snapshot);
      showToast(
        tx({
          vi: 'Đã xóa thẻ khỏi bảng.',
          en: 'Card removed from board.',
          zh: '已从看板删除卡片。',
        }),
      );
    } else if (res.error) {
      showToast(res.error, 'warn');
    }
  };

  const handleQuickLayoutChange = async (mode: DiscussionLayoutMode) => {
    if (!isHostView) {
      setBoard((prev) => ({ ...prev, layoutMode: mode }));
      return;
    }
    setBoard((prev) => ({ ...prev, layoutMode: mode }));
    const res = await updateDiscussionBoard({ id: board.id, layoutMode: mode });
    if (res.ok && res.snapshot) applySnapshot(res.snapshot);
  };

  const handleQuickToggleLock = async () => {
    if (!isHostView) return;
    const next = !board.isLocked;
    const res = await updateDiscussionBoard({ id: board.id, isLocked: next });
    if (res.ok && res.snapshot) {
      applySnapshot(res.snapshot);
      showToast(
        next
          ? tx({
              vi: 'Đã khóa bảng thảo luận.',
              en: 'Discussion board locked.',
              zh: '讨论板已锁定。',
            })
          : tx({
              vi: 'Đã mở khóa cho lớp đăng bài.',
              en: 'Board unlocked for class posting.',
              zh: '已解锁，允许班级发帖。',
            }),
      );
    }
  };

  const openHostSettings = () => {
    setCfgTitle(board.title);
    setCfgDesc(board.description);
    setCfgClassId(board.classId);
    setCfgLayout(board.layoutMode);
    setCfgWallpaper(board.wallpaperId);
    setCfgColumns(board.columns.map((c) => ({ ...c })));
    setCfgLocked(board.isLocked);
    setCfgApproval(board.requireApproval);
    setCfgHideAuthors(board.hideAuthors);
    setCfgReqCode(board.requireStudentCode);
    setCfgComments(board.allowComments);
    setCfgReactions(board.allowReactions);
    void loadInstructorClasses();
    setSettingsOpen(true);
  };

  const handleSaveSettings = async (e: React.FormEvent) => {
    e.preventDefault();
    setSavingSettings(true);
    const res = await updateDiscussionBoard({
      id: board.id,
      title: cfgTitle.trim() || board.title,
      description: cfgDesc.trim(),
      classId: cfgClassId,
      layoutMode: cfgLayout,
      wallpaperId: cfgWallpaper,
      columns: cfgColumns,
      isLocked: cfgLocked,
      requireApproval: cfgApproval,
      hideAuthors: cfgHideAuthors,
      requireStudentCode: cfgReqCode,
      allowComments: cfgComments,
      allowReactions: cfgReactions,
    });
    setSavingSettings(false);
    if (res.ok && res.snapshot) {
      applySnapshot(res.snapshot);
      setSettingsOpen(false);
      showToast(
        tx({
          vi: 'Đã lưu cấu hình Bảng thảo luận!',
          en: 'Board settings saved!',
          zh: '讨论板设置已保存！',
        }),
      );
    } else if (res.error) {
      showToast(res.error, 'warn');
    }
  };

  // 2D Canvas Drag handlers
  const startCanvasDrag = (post: DiscussionPost, e: React.PointerEvent<HTMLDivElement>) => {
    if (!isHostView && board.isLocked) return;
    e.stopPropagation();
    e.currentTarget.setPointerCapture(e.pointerId);
    const curOverride = dragPosOverrides[post.id];
    dragRef.current = {
      postId: post.id,
      startClientX: e.clientX,
      startClientY: e.clientY,
      origX: curOverride ? curOverride.x : post.posX,
      origY: curOverride ? curOverride.y : post.posY,
    };
  };

  const moveCanvasDrag = (e: React.PointerEvent<HTMLDivElement>) => {
    const active = dragRef.current;
    if (!active) return;
    const dx = e.clientX - active.startClientX;
    const dy = e.clientY - active.startClientY;
    const nextX = Math.max(16, Math.min(2600, Math.round(active.origX + dx)));
    const nextY = Math.max(16, Math.min(1900, Math.round(active.origY + dy)));
    setDragPosOverrides((prev) => ({
      ...prev,
      [active.postId]: { x: nextX, y: nextY },
    }));
  };

  const endCanvasDrag = async () => {
    const active = dragRef.current;
    if (!active) return;
    dragRef.current = null;
    const finalPos = dragPosOverrides[active.postId];
    if (!finalPos) return;
    if (Math.abs(finalPos.x - active.origX) < 3 && Math.abs(finalPos.y - active.origY) < 3) {
      return;
    }
    const res = await moveDiscussionPostCanvas(board.id, active.postId, finalPos.x, finalPos.y);
    if (res.ok && res.snapshot) {
      applySnapshot(res.snapshot);
    }
  };

  const handleSelectForConnect = (postId: string) => {
    if (!connectSourceId) {
      setConnectSourceId(postId);
      showToast(
        tx({
          vi: 'Hãy bấm vào thẻ đích thứ 2 để vẽ mũi tên liên kết.',
          en: 'Click a second target card to draw a connecting arrow.',
          zh: '请点击第二张目标卡片以绘制连接箭头。',
        }),
      );
      return;
    }
    if (connectSourceId === postId) {
      setConnectSourceId(null);
      return;
    }
    setPendingConnectTarget({ fromId: connectSourceId, toId: postId });
    setConnectLabelDraft('');
    setConnectSourceId(null);
  };

  const confirmCreateConnection = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!pendingConnectTarget) return;
    const res = await connectDiscussionPosts(board.id, {
      fromPostId: pendingConnectTarget.fromId,
      toPostId: pendingConnectTarget.toId,
      label: connectLabelDraft.trim(),
    });
    setPendingConnectTarget(null);
    setConnectLabelDraft('');
    if (res.ok && res.snapshot) {
      applySnapshot(res.snapshot);
      showToast(
        tx({
          vi: 'Đã nối mũi tên liên kết giữa 2 thẻ!',
          en: 'Arrow connection created between the two cards!',
          zh: '已在两张卡片之间建立箭头连线！',
        }),
      );
    } else if (res.error) {
      showToast(res.error, 'warn');
    }
  };

  const handleRemoveConnection = async (connId: string) => {
    const res = await connectDiscussionPosts(board.id, { removeConnectionId: connId });
    if (res.ok && res.snapshot) applySnapshot(res.snapshot);
  };

  // Contributors leaderboard for Gradebook Sync
  const contributors = useMemo(() => aggregateDiscussionContributors(posts), [posts]);

  const effectivePitchState = useMemo(
    () => board.pitchState ?? createDefaultPitchState(),
    [board.pitchState],
  );

  const pitchResultsByColumn = useMemo(() => {
    const presentedCols = board.columns.filter(
      (c) =>
        effectivePitchState.completedColumnIds.includes(c.id) ||
        c.id === effectivePitchState.activeColumnId ||
        Boolean(effectivePitchState.teacherScoresByColumn[c.id]) ||
        pitchVotes.some((v) => v.columnId === c.id),
    );
    return presentedCols.map((col) =>
      computeColumnPitchResult(
        col,
        posts,
        effectivePitchState,
        pitchVotes,
        pitchContributions,
        maxPitchBonus,
      ),
    );
  }, [board.columns, effectivePitchState, maxPitchBonus, pitchContributions, pitchVotes, posts]);

  const audienceBonuses = useMemo(
    () =>
      computeAudienceReviewerBonuses(
        pitchVotes,
        posts,
        board.columns,
        audienceBonusPts,
      ),
    [audienceBonusPts, board.columns, pitchVotes, posts],
  );

  const handleSaveColumnMembers = async (
    columnId: string,
    members: DiscussionGroupMember[],
  ) => {
    const res = await saveDiscussionColumnMembers(board.id, columnId, members);
    if (res.ok && res.snapshot) {
      applySnapshot(res.snapshot);
      showToast(
        tx({
          vi: 'Đã lưu danh sách thành viên nhóm!',
          en: 'Group member list saved!',
          zh: '小组成员列表已保存！',
        }),
      );
    } else if (res.error) {
      showToast(res.error, 'warn');
    }
  };

  const handleUpdatePitchState = async (patch: Partial<DiscussionPitchState>) => {
    const res = await updateDiscussionPitchState(board.id, patch);
    if (res.ok && res.snapshot) {
      applySnapshot(res.snapshot);
    } else if (res.error) {
      showToast(res.error, 'warn');
    }
  };

  const handleSubmitPitchVote = async (params: {
    columnId: string;
    voterCode: string;
    voterName: string;
    scores: Record<string, number>;
    questionText?: string;
  }): Promise<boolean> => {
    const res = await submitDiscussionPitchVote({ boardId: board.id, ...params });
    if (res.ok && res.snapshot) {
      applySnapshot(res.snapshot);
      return true;
    }
    if (res.error) showToast(res.error, 'warn');
    return false;
  };

  const handleSubmitPitchContrib = async (params: {
    columnId: string;
    raterCode: string;
    allocations: Record<string, number>;
    note?: string;
  }): Promise<boolean> => {
    const res = await submitDiscussionPitchContribution({ boardId: board.id, ...params });
    if (res.ok && res.snapshot) {
      applySnapshot(res.snapshot);
      return true;
    }
    if (res.error) showToast(res.error, 'warn');
    return false;
  };

  const handlePushToClassPoints = async () => {
    if (!rewardClassId) {
      showToast(
        tx({
          vi: 'Vui lòng chọn Lớp học phần để đẩy điểm.',
          en: 'Please select a Class to push grades.',
          zh: '请选择要同步分数的教学班级。',
        }),
        'warn',
      );
      return;
    }
    const mergedMap = new Map<
      string,
      { studentCode: string; studentName: string; groupName: string; points: number; reasons: string[] }
    >();

    const upsertReward = (
      codeRaw: string,
      name: string,
      group: string,
      pts: number,
      reason: string,
    ) => {
      const code = codeRaw.trim().toUpperCase();
      if (!code || pts <= 0) return;
      const cur = mergedMap.get(code);
      if (!cur) {
        mergedMap.set(code, {
          studentCode: code,
          studentName: name || code,
          groupName: group,
          points: Number(pts.toFixed(2)),
          reasons: [reason],
        });
      } else {
        cur.points = Number((cur.points + pts).toFixed(2));
        cur.reasons.push(reason);
      }
    };

    // 1. Presenting group members (converted Rubric bonus * internal contribution)
    for (const grp of pitchResultsByColumn) {
      for (const m of grp.memberResults) {
        const key = `pitch:${grp.columnId}:${m.studentCode}`;
        const pts =
          customPointsMap[key] !== undefined ? customPointsMap[key] : m.bonusPoints;
        upsertReward(
          m.studentCode,
          m.studentName,
          grp.columnTitle,
          pts,
          tx({
            vi: `Trình bày ${grp.columnTitle} (${grp.summary.scale10Score}/10, đóng góp ${m.avgContributionPct}%)`,
            en: `Presented ${grp.columnTitle} (${grp.summary.scale10Score}/10, contrib ${m.avgContributionPct}%)`,
            zh: `汇报 ${grp.columnTitle}（${grp.summary.scale10Score}/10，贡献度 ${m.avgContributionPct}%）`,
          }),
        );
      }
    }

    // 2. Audience reviewers (+0.25đ active grading & Q&A)
    for (const aud of audienceBonuses) {
      const key = `aud:${aud.studentCode}`;
      const pts =
        customPointsMap[key] !== undefined ? customPointsMap[key] : aud.suggestedBonus;
      upsertReward(
        aud.studentCode,
        aud.studentName,
        '',
        pts,
        tx({
          vi: `Chấm & phản biện ${aud.votesCast} nhóm (${aud.questionsAsked} câu hỏi)`,
          en: `Rated & critiqued ${aud.votesCast} groups (${aud.questionsAsked} questions)`,
          zh: `互评与提问 ${aud.votesCast} 个小组（${aud.questionsAsked} 个问题）`,
        }),
      );
    }

    // 3. Padlet card authors (only if not already rewarded via Pitch or if customized)
    for (const row of contributors) {
      if (!row.studentCode.trim()) continue;
      const pts =
        customPointsMap[row.key] !== undefined
          ? customPointsMap[row.key]
          : pitchResultsByColumn.length === 0
            ? row.suggestedBonusPoints
            : 0;
      if (pts > 0) {
        upsertReward(
          row.studentCode,
          row.studentName,
          row.groupName,
          pts,
          tx({
            vi: `Thảo luận "${board.title}" (${row.postCount} bài, ${row.likesReceived} tim)`,
            en: `Discussion "${board.title}" (${row.postCount} posts, ${row.likesReceived} likes)`,
            zh: `讨论 "${board.title}"（${row.postCount} 帖，${row.likesReceived} 赞）`,
          }),
        );
      }
    }

    const entries = Array.from(mergedMap.values()).map((item) => ({
      studentCode: item.studentCode,
      studentName: item.studentName,
      groupName: item.groupName,
      points: item.points,
      reason: item.reasons.join(' + '),
    }));

    if (entries.length === 0) {
      showToast(
        tx({
          vi: 'Chưa có sinh viên nào có MSSV kèm điểm > 0. Hãy kiểm tra danh sách Thành viên nhóm hoặc người chấm.',
          en: 'No students with a Student ID and points > 0 found. Check group member lists or peer raters.',
          zh: '尚无带学号且分数 > 0 的学生。请检查小组成员列表或评分记录。',
        }),
        'warn',
      );
      return;
    }

    setPushingPoints(true);
    const res = await pushDiscussionRewardsToClassPoints({
      boardId: board.id,
      classId: rewardClassId,
      boardTitle: board.title,
      entries,
    });
    setPushingPoints(false);
    if (res.ok) {
      const count = res.insertedCount ?? entries.length;
      showToast(
        tx({
          vi: `Đã đẩy điểm thưởng cho ${count} sinh viên vào Sổ Điểm Lớp!`,
          en: `Synced bonus points for ${count} students to Class Gradebook!`,
          zh: `已将 ${count} 名学生的奖励分同步至班级成绩册！`,
        }),
      );
      setGradeModalOpen(false);
    } else {
      showToast(
        res.error ||
          tx({
            vi: 'Đồng bộ điểm thất bại.',
            en: 'Failed to sync grades.',
            zh: '同步分数失败。',
          }),
        'warn',
      );
    }
  };

  return (
    <div className={`min-h-[78vh] rounded-2xl sm:rounded-3xl border border-slate-200/90 overflow-hidden flex flex-col relative ${wallpaperSpec.boardBgClass}`}>
      {/* Top Padlet Board Header */}
      <div className={`md:sticky md:top-0 z-20 backdrop-blur-md border-b px-3 sm:px-6 py-3 sm:py-3.5 ${wallpaperSpec.headerSurfaceClass}`}>
        <div className="flex flex-col md:flex-row md:items-start md:justify-between gap-2.5 sm:gap-3">
          <div className="flex items-start gap-2.5 min-w-0 w-full md:w-auto md:flex-1">
            {onBackToHub && (
              <button
                type="button"
                onClick={onBackToHub}
                title={tx({
                  vi: 'Quay lại danh sách Bảng thảo luận',
                  en: 'Back to Discussion Boards',
                  zh: '返回讨论板列表',
                })}
                className={`mt-0.5 p-2 rounded-xl border transition shrink-0 ${
                  wallpaperSpec.isDarkSurface
                    ? 'border-white/20 hover:bg-white/10 text-white'
                    : 'border-slate-200 hover:bg-slate-100 text-ink-700'
                }`}
              >
                <ArrowLeft className="w-4 h-4" />
              </button>
            )}
            <div className="min-w-0 flex-1 space-y-1">
              <div className="flex flex-wrap items-center gap-1.5 sm:gap-2">
                <h2 className="text-sm sm:text-lg font-extrabold leading-snug break-words">
                  {board.title}
                </h2>
                <span className="px-2.5 py-0.5 rounded-full bg-brand-600 text-white text-[11px] sm:text-xs font-mono font-extrabold whitespace-nowrap shrink-0">
                  PIN: {board.boardPin}
                </span>
                {board.isLocked && (
                  <span className="px-2 py-0.5 rounded-full bg-rose-600 text-white text-[11px] font-bold inline-flex items-center gap-1 whitespace-nowrap shrink-0">
                    <Lock className="w-3 h-3" /> {tx({ vi: 'Đã khóa', en: 'Locked', zh: '已锁定' })}
                  </span>
                )}
                {board.hideAuthors && (
                  <span className="px-2 py-0.5 rounded-full bg-violet-600 text-white text-[11px] font-bold inline-flex items-center gap-1 whitespace-nowrap shrink-0">
                    <EyeOff className="w-3 h-3" />{' '}
                    {tx({ vi: 'Ẩn danh SV', en: 'Anonymous', zh: '匿名模式' })}
                  </span>
                )}
                {isHostView && board.pendingCount > 0 && (
                  <button
                    type="button"
                    onClick={() => setOnlyPending((v) => !v)}
                    className={`px-2.5 py-0.5 rounded-full text-[11px] font-extrabold inline-flex items-center gap-1 whitespace-nowrap shrink-0 transition ${
                      onlyPending
                        ? 'bg-amber-600 text-white ring-2 ring-amber-300'
                        : 'bg-amber-100 text-amber-900 hover:bg-amber-200'
                    }`}
                  >
                    <ShieldAlert className="w-3 h-3" />{' '}
                    {tx({
                      vi: `Chờ duyệt (${board.pendingCount})`,
                      en: `Pending (${board.pendingCount})`,
                      zh: `待审核 (${board.pendingCount})`,
                    })}
                  </button>
                )}
              </div>
              {board.description && (
                <div>
                  <p
                    className={`text-xs leading-relaxed max-w-4xl ${
                      !descExpanded ? 'line-clamp-2 sm:line-clamp-none' : ''
                    } ${wallpaperSpec.isDarkSurface ? 'text-slate-200' : 'text-ink-600'}`}
                  >
                    <MathText text={board.description} />
                  </p>
                  {board.description.length > 90 && (
                    <button
                      type="button"
                      onClick={() => setDescExpanded((v) => !v)}
                      className={`sm:hidden text-[11px] font-bold mt-0.5 ${
                        wallpaperSpec.isDarkSurface ? 'text-amber-300' : 'text-brand-600'
                      }`}
                    >
                      {descExpanded
                        ? tx({
                            vi: 'Thu gọn mô tả',
                            en: 'Collapse description',
                            zh: '收起描述',
                          })
                        : tx({
                            vi: 'Xem thêm mô tả...',
                            en: 'Read more...',
                            zh: '展开更多...',
                          })}
                    </button>
                  )}
                </div>
              )}
            </div>
          </div>

          {/* Right Action Controls */}
          <div className="flex flex-wrap items-center gap-1.5 w-full md:w-auto shrink-0">
            <button
              type="button"
              onClick={() => setQrModalOpen(true)}
              className="h-8 sm:h-9 px-2.5 sm:px-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold inline-flex items-center gap-1.5 shadow-xs whitespace-nowrap"
            >
              <QrCode className="w-3.5 h-3.5" />
              <span>{tx({ vi: 'Chiếu QR & PIN', en: 'QR & PIN', zh: '投影二维码与 PIN' })}</span>
            </button>

            <button
              type="button"
              onClick={() => openCreateComposer()}
              disabled={!isHostView && board.isLocked}
              className="h-8 sm:h-9 px-3 sm:px-3.5 rounded-xl bg-rose-600 hover:bg-rose-700 disabled:opacity-45 text-white text-xs font-extrabold inline-flex items-center gap-1.5 shadow-xs whitespace-nowrap"
            >
              <Plus className="w-4 h-4" />
              <span>{tx({ vi: 'Đăng ý kiến', en: 'Post Idea', zh: '发表观点' })}</span>
            </button>

            {isHostView && (
              <>
                <button
                  type="button"
                  onClick={() => {
                    void loadInstructorClasses();
                    if (effectivePitchState.phase === 'IDLE' && board.columns[0]) {
                      void handleUpdatePitchState({
                        activeColumnId:
                          effectivePitchState.activeColumnId || board.columns[0].id,
                        phase: 'PITCHING',
                        timerStartedAt: new Date().toISOString(),
                      });
                    }
                    setPitchStageOpen(true);
                  }}
                  className="h-8 sm:h-9 px-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-black inline-flex items-center gap-1.5 shadow-xs whitespace-nowrap"
                >
                  <Mic className="w-3.5 h-3.5" />
                  <span>
                    {tx({
                      vi: 'Gọi trình bày & Rubric',
                      en: 'Stage & Rubric',
                      zh: '上台汇报与量规',
                    })}
                  </span>
                </button>

                <button
                  type="button"
                  onClick={() => void handleQuickToggleLock()}
                  title={
                    board.isLocked
                      ? tx({ vi: 'Mở khóa bảng', en: 'Unlock board', zh: '解锁看板' })
                      : tx({
                          vi: 'Khóa bảng ngừng nhận bài',
                          en: 'Lock board to stop new posts',
                          zh: '锁定看板停止接收新帖',
                        })
                  }
                  className={`h-8 sm:h-9 px-2.5 rounded-xl border text-xs font-bold inline-flex items-center gap-1 whitespace-nowrap ${
                    board.isLocked
                      ? 'bg-amber-100 border-amber-300 text-amber-900'
                      : 'bg-white/90 border-slate-200 text-ink-700 hover:bg-slate-100'
                  }`}
                >
                  {board.isLocked ? <Unlock className="w-3.5 h-3.5" /> : <Lock className="w-3.5 h-3.5" />}
                  <span className="hidden sm:inline">
                    {board.isLocked
                      ? tx({ vi: 'Mở bảng', en: 'Unlock', zh: '解锁' })
                      : tx({ vi: 'Khóa', en: 'Lock', zh: '锁定' })}
                  </span>
                </button>

                <button
                  type="button"
                  onClick={() => {
                    void loadInstructorClasses();
                    setGradeModalOpen(true);
                  }}
                  className="h-8 sm:h-9 px-2.5 sm:px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold inline-flex items-center gap-1.5 whitespace-nowrap"
                >
                  <Award className="w-3.5 h-3.5" />
                  <span className="hidden md:inline">
                    {tx({ vi: 'Điểm & Excel', en: 'Grades & Excel', zh: '成绩与 Excel' })}
                  </span>
                </button>

                <button
                  type="button"
                  onClick={openHostSettings}
                  title={tx({
                    vi: 'Cài đặt bố cục, hình nền, cột nhóm & kiểm duyệt',
                    en: 'Configure layout, wallpaper, columns & moderation',
                    zh: '配置布局、背景、分栏与审核',
                  })}
                  className="h-8 sm:h-9 px-2.5 rounded-xl bg-white/90 border border-slate-200 hover:bg-slate-100 text-ink-800 text-xs font-bold inline-flex items-center gap-1 whitespace-nowrap"
                >
                  <Settings className="w-3.5 h-3.5" />
                  <span className="hidden lg:inline">
                    {tx({ vi: 'Cấu hình', en: 'Settings', zh: '设置' })}
                  </span>
                </button>
              </>
            )}
          </div>
        </div>

        {/* Sub-toolbar: Layout Switcher + Search + Column Filter + Sort */}
        <div className="mt-2.5 pt-2.5 border-t border-slate-200/30 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-2">
          <div className="grid grid-cols-4 sm:flex items-center gap-1 bg-black/5 p-1 rounded-xl w-full sm:w-auto">
            {DISCUSSION_LAYOUT_SPECS.map((spec) => {
              const Icon =
                spec.id === 'SHELF'
                  ? Columns3
                  : spec.id === 'WALL'
                    ? LayoutGrid
                    : spec.id === 'STREAM'
                      ? List
                      : GitBranch;
              const active = board.layoutMode === spec.id;
              const locSpec = getLocalizedBoardLayoutLabel(spec.id);
              return (
                <button
                  key={spec.id}
                  type="button"
                  onClick={() => void handleQuickLayoutChange(spec.id)}
                  title={locSpec.description}
                  className={`h-7 px-1.5 sm:px-2.5 rounded-lg text-[10px] sm:text-[11px] font-extrabold inline-flex items-center justify-center gap-1 transition whitespace-nowrap ${
                    active
                      ? 'bg-white text-brand-700 shadow-2xs'
                      : wallpaperSpec.isDarkSurface
                        ? 'text-slate-200 hover:bg-white/10'
                        : 'text-ink-600 hover:bg-white/60'
                  }`}
                >
                  <Icon className="w-3.5 h-3.5 shrink-0" />
                  <span className="truncate">{locSpec.shortName}</span>
                </button>
              );
            })}
          </div>

          <div className="flex flex-wrap items-center gap-1.5 sm:gap-2 w-full lg:w-auto">
            <div className="relative flex-1 sm:flex-initial min-w-[140px]">
              <Search className="w-3.5 h-3.5 text-ink-400 absolute left-2.5 top-1/2 -translate-y-1/2" />
              <input
                type="text"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder={tx({
                  vi: 'Tìm thẻ, nhóm, tác giả...',
                  en: 'Search cards, groups, authors...',
                  zh: '搜索卡片、小组、作者...',
                })}
                className="h-8 pl-8 pr-3 w-full sm:w-52 rounded-xl border border-slate-200 bg-white text-ink-900 text-xs focus:outline-none focus:border-brand-500"
              />
            </div>

            {board.columns.length > 1 && board.layoutMode !== 'SHELF' && (
              <div className="flex items-center gap-1">
                <Filter className="w-3.5 h-3.5 text-ink-400" />
                <select
                  value={filterColumnId}
                  onChange={(e) => setFilterColumnId(e.target.value)}
                  aria-label={tx({
                    vi: 'Lọc theo cột nhóm',
                    en: 'Filter by column',
                    zh: '按分栏筛选',
                  })}
                  className="h-8 px-2.5 rounded-xl border border-slate-200 bg-white text-ink-800 text-xs font-semibold"
                >
                  <option value="ALL">
                    {tx({
                      vi: 'Tất cả nhóm/cột',
                      en: 'All groups/columns',
                      zh: '全部分组/分栏',
                    })}
                  </option>
                  {board.columns.map((c) => (
                    <option key={c.id} value={c.id}>
                      {c.title}
                    </option>
                  ))}
                </select>
              </div>
            )}

            <select
              value={sortBy}
              onChange={(e) => setSortBy(e.target.value as typeof sortBy)}
              aria-label={tx({ vi: 'Sắp xếp thẻ', en: 'Sort cards', zh: '排序卡片' })}
              className="h-8 px-2.5 rounded-xl border border-slate-200 bg-white text-ink-800 text-xs font-semibold"
            >
              <option value="NEWEST">
                {tx({ vi: 'Mới nhất trước', en: 'Newest first', zh: '最新发布' })}
              </option>
              <option value="MOST_LIKED">
                {tx({ vi: 'Nhiều tim nhất', en: 'Most liked', zh: '最多点赞' })}
              </option>
              <option value="HIGHEST_SCORE">
                {tx({
                  vi: 'Điểm GV cao nhất',
                  en: 'Highest host score',
                  zh: '教师评分最高',
                })}
              </option>
            </select>

            <button
              type="button"
              onClick={() => void refreshLive(true)}
              title={tx({ vi: 'Làm mới tức thì', en: 'Refresh now', zh: '立即刷新' })}
              className="h-8 w-8 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-ink-700 flex items-center justify-center"
            >
              <RefreshCw className="w-3.5 h-3.5" />
            </button>
          </div>
        </div>
      </div>

      {/* Toast Notification */}
      {toast && (
        <div
          className={`mx-4 mt-3 px-4 py-2.5 rounded-xl text-xs font-bold flex items-center justify-between gap-2 shadow-sm ${
            toast.tone === 'warn'
              ? 'bg-amber-100 border border-amber-300 text-amber-950'
              : 'bg-emerald-600 text-white'
          }`}
        >
          <span>{toast.text}</span>
          <button type="button" onClick={() => setToast(null)}>
            <X className="w-3.5 h-3.5" />
          </button>
        </div>
      )}

      {/* 2D Canvas Connect Helper Banner */}
      {board.layoutMode === 'CANVAS' && connectSourceId && (
        <div className="mx-4 mt-3 px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-xs font-bold flex items-center justify-between gap-2 shadow">
          <span>
            {tx({
              vi: '🔗 Đang nối mũi tên ý tưởng: Hãy bấm vào một thẻ khác trên bảng để tạo liên kết!',
              en: '🔗 Connecting ideas: Click another card on the board to draw a link!',
              zh: '🔗 正在连接观点：请点击看板上的另一张卡片以建立连线！',
            })}
          </span>
          <button
            type="button"
            onClick={() => setConnectSourceId(null)}
            className="px-2.5 py-1 rounded-lg bg-white/20 hover:bg-white/30 text-[11px]"
          >
            {tx({ vi: 'Hủy nối', en: 'Cancel', zh: '取消连线' })}
          </button>
        </div>
      )}

      {/* =========================================================
          BOARD BODY — 4 PADLET LAYOUT MODES
         ========================================================= */}
      <div className="flex-1 p-3 sm:p-6 overflow-x-auto">
        {/* MODE 1: SHELF (Columns by Group / Topic) */}
        {board.layoutMode === 'SHELF' && (
          <div className="flex items-start gap-3 sm:gap-4 min-h-[58vh] pb-8 snap-x snap-mandatory">
            {board.columns.map((col) => {
              const colPosts = filteredPosts.filter((p) => p.columnId === col.id);
              const headerCls = COLUMN_HEADER_STYLES[col.color] || COLUMN_HEADER_STYLES.indigo;
              return (
                <section
                  key={col.id}
                  className="w-[85vw] sm:w-[336px] snap-center shrink-0 rounded-2xl bg-white/70 backdrop-blur-xs border border-white/80 shadow-xs flex flex-col max-h-[75vh]"
                >
                  <div className={`px-3.5 py-2.5 rounded-t-2xl flex items-center justify-between gap-2 ${headerCls}`}>
                    <h3 className="text-xs sm:text-sm font-extrabold truncate">{col.title}</h3>
                    <div className="flex items-center gap-1.5 shrink-0">
                      <button
                        type="button"
                        onClick={() => {
                          void loadInstructorClasses();
                          setMembersModalColId(col.id);
                        }}
                        title={tx({
                          vi: 'Quản lý thành viên trong nhóm này',
                          en: 'Manage members in this group',
                          zh: '管理此小组成员',
                        })}
                        className="px-2 py-0.5 rounded-full bg-black/20 hover:bg-black/35 text-[10px] font-bold inline-flex items-center gap-1"
                      >
                        <Users className="w-3 h-3" />
                        <span>{collectColumnMembers(col, posts).length}</span>
                      </button>
                      <span className="px-2 py-0.5 rounded-full bg-black/20 text-[11px] font-bold">
                        {colPosts.length}
                      </span>
                    </div>
                  </div>

                  {(!board.isLocked || isHostView) && (
                    <div className="p-2.5 pb-1">
                      <button
                        type="button"
                        onClick={() => openCreateComposer(col.id)}
                        className="w-full py-2 rounded-xl border-2 border-dashed border-slate-300 bg-white/80 hover:bg-white hover:border-brand-400 text-xs font-extrabold text-ink-700 hover:text-brand-700 flex items-center justify-center gap-1.5 transition"
                      >
                        <Plus className="w-3.5 h-3.5" />{' '}
                        {tx({
                          vi: `Thêm ý kiến vào ${col.title}`,
                          en: `Add idea to ${col.title}`,
                          zh: `向 ${col.title} 添加观点`,
                        })}
                      </button>
                    </div>
                  )}

                  <div className="p-2.5 space-y-3 overflow-y-auto flex-1">
                    {colPosts.length === 0 ? (
                      <div className="py-8 text-center text-xs text-ink-400 font-medium">
                        {tx({
                          vi: 'Chưa có thẻ nào trong cột này.',
                          en: 'No cards in this column yet.',
                          zh: '此分栏暂无卡片。',
                        })}
                      </div>
                    ) : (
                      colPosts.map((post) => (
                        <DiscussionPostCard
                          key={post.id}
                          board={board}
                          post={post}
                          isHostView={isHostView}
                          myDeviceHash={myDeviceHash}
                          onToggleLike={handleToggleLike}
                          onAddComment={handleAddComment}
                          onDeleteComment={handleDeleteComment}
                          onUpdatePost={handleUpdatePost}
                          onDeletePost={handleDeletePost}
                          onEditPostModal={openEditComposer}
                          onOpenLightbox={(url, title) => setLightbox({ url, title })}
                        />
                      ))
                    )}
                  </div>
                </section>
              );
            })}

            {isHostView && (
              <button
                type="button"
                onClick={openHostSettings}
                className="w-[240px] shrink-0 py-6 px-4 rounded-2xl border-2 border-dashed border-slate-300/90 bg-white/50 hover:bg-white/80 text-xs font-extrabold text-ink-700 flex flex-col items-center justify-center gap-2 transition"
              >
                <Plus className="w-5 h-5 text-brand-600" />
                <span>
                  {tx({
                    vi: '+ Thêm / Sửa Cột Nhóm',
                    en: '+ Add / Edit Columns',
                    zh: '+ 添加 / 编辑分栏',
                  })}
                </span>
              </button>
            )}
          </div>
        )}

        {/* MODE 2: WALL (Masonry Multi-column Grid) */}
        {board.layoutMode === 'WALL' && (
          <div>
            {filteredPosts.length === 0 ? (
              <div className="max-w-md mx-auto my-16 bg-white/90 rounded-3xl border border-slate-200 p-8 text-center space-y-3 shadow-sm">
                <Sparkles className="w-8 h-8 text-brand-600 mx-auto" />
                <h3 className="text-base font-extrabold text-ink-900">
                  {tx({
                    vi: 'Bảng tường đang chờ ý tưởng đầu tiên!',
                    en: 'The wall is waiting for its first idea!',
                    zh: '砖墙正在等待第一条创意！',
                  })}
                </h3>
                <p className="text-xs text-ink-600">
                  {tx({
                    vi: (
                      <>
                        Bấm nút <strong>+ Đăng ý kiến</strong> để ghim ghi chú, ảnh chụp, bản vẽ
                        tay hoặc video lên bảng.
                      </>
                    ),
                    en: (
                      <>
                        Click <strong>+ Post Idea</strong> to pin notes, photos, hand-drawn
                        sketches, or videos to the board.
                      </>
                    ),
                    zh: (
                      <>
                        点击 <strong>+ 发表观点</strong>{' '}
                        即可将笔记、照片、手绘草图或视频固定到看板。
                      </>
                    ),
                  })}
                </p>
                {(!board.isLocked || isHostView) && (
                  <button
                    type="button"
                    onClick={() => openCreateComposer()}
                    className="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold inline-flex items-center gap-1.5"
                  >
                    <Plus className="w-4 h-4" />{' '}
                    {tx({
                      vi: 'Đăng thẻ đầu tiên',
                      en: 'Post first card',
                      zh: '发布首张卡片',
                    })}
                  </button>
                )}
              </div>
            ) : (
              <div className="columns-1 sm:columns-2 lg:columns-3 2xl:columns-4 gap-4 space-y-4 pb-14">
                {filteredPosts.map((post) => (
                  <div key={post.id} className="break-inside-avoid">
                    <DiscussionPostCard
                      board={board}
                      post={post}
                      isHostView={isHostView}
                      myDeviceHash={myDeviceHash}
                      onToggleLike={handleToggleLike}
                      onAddComment={handleAddComment}
                      onDeleteComment={handleDeleteComment}
                      onUpdatePost={handleUpdatePost}
                      onDeletePost={handleDeletePost}
                      onEditPostModal={openEditComposer}
                      onOpenLightbox={(url, title) => setLightbox({ url, title })}
                    />
                  </div>
                ))}
              </div>
            )}
          </div>
        )}

        {/* MODE 3: STREAM (Single-column Editorial Feed) */}
        {board.layoutMode === 'STREAM' && (
          <div className="max-w-2xl mx-auto space-y-4 pb-14">
            {(!board.isLocked || isHostView) && (
              <button
                type="button"
                onClick={() => openCreateComposer()}
                className="w-full p-4 rounded-2xl bg-white/95 border border-slate-200 hover:border-brand-400 shadow-xs flex items-center justify-between text-left transition"
              >
                <span className="text-xs sm:text-sm font-semibold text-ink-500">
                  {tx({
                    vi: 'Chia sẻ bài phân tích, công thức hoặc đặt câu hỏi thảo luận cho lớp...',
                    en: 'Share an analysis, formula, or discussion question with the class...',
                    zh: '向班级分享分析、公式或讨论问题...',
                  })}
                </span>
                <span className="px-3 py-1.5 rounded-xl bg-rose-600 text-white text-xs font-extrabold shrink-0">
                  {tx({ vi: '+ Đăng bài', en: '+ Post', zh: '+ 发帖' })}
                </span>
              </button>
            )}

            {filteredPosts.length === 0 ? (
              <div className="bg-white/90 rounded-2xl border border-slate-200 p-8 text-center text-xs text-ink-500">
                {tx({
                  vi: 'Chưa có bài đăng nào trong dòng thảo luận.',
                  en: 'No posts in the discussion stream yet.',
                  zh: '讨论流中暂无帖子。',
                })}
              </div>
            ) : (
              filteredPosts.map((post) => (
                <DiscussionPostCard
                  key={post.id}
                  board={board}
                  post={post}
                  isHostView={isHostView}
                  myDeviceHash={myDeviceHash}
                  onToggleLike={handleToggleLike}
                  onAddComment={handleAddComment}
                  onDeleteComment={handleDeleteComment}
                  onUpdatePost={handleUpdatePost}
                  onDeletePost={handleDeletePost}
                  onEditPostModal={openEditComposer}
                  onOpenLightbox={(url, title) => setLightbox({ url, title })}
                />
              ))
            )}
          </div>
        )}

        {/* MODE 4: CANVAS (2D Freeform Drag & Directed Connectors) */}
        {board.layoutMode === 'CANVAS' && (
          <div className="overflow-auto rounded-2xl border border-white/30 bg-black/5">
            <div className="relative min-w-[1440px] min-h-[820px] p-6">
              {/* SVG Directed Connectors Layer */}
              <svg className="absolute inset-0 w-full h-full pointer-events-none z-0">
                <defs>
                  <marker
                    id="disc-arrowhead"
                    markerWidth="10"
                    markerHeight="8"
                    refX="9"
                    refY="4"
                    orient="auto"
                  >
                    <polygon points="0 0, 10 4, 0 8" fill="#6366f1" />
                  </marker>
                </defs>
                {board.connections.map((conn) => {
                  const fromPost = filteredPosts.find((p) => p.id === conn.fromPostId);
                  const toPost = filteredPosts.find((p) => p.id === conn.toPostId);
                  if (!fromPost || !toPost) return null;

                  const fromPos = dragPosOverrides[fromPost.id] ?? {
                    x: fromPost.posX,
                    y: fromPost.posY,
                  };
                  const toPos = dragPosOverrides[toPost.id] ?? {
                    x: toPost.posX,
                    y: toPost.posY,
                  };

                  const x1 = fromPos.x + 150;
                  const y1 = fromPos.y + 70;
                  const x2 = toPos.x + 150;
                  const y2 = toPos.y + 70;
                  const midX = (x1 + x2) / 2;
                  const midY = (y1 + y2) / 2 - 22;
                  const pathD = `M ${x1} ${y1} Q ${midX} ${midY} ${x2} ${y2}`;

                  return (
                    <g key={conn.id}>
                      <path
                        d={pathD}
                        fill="none"
                        stroke="#6366f1"
                        strokeWidth={2.6}
                        strokeDasharray="6 4"
                        markerEnd="url(#disc-arrowhead)"
                      />
                    </g>
                  );
                })}
              </svg>

              {/* Connector Midpoint Badges (Interactive) */}
              {board.connections.map((conn) => {
                const fromPost = filteredPosts.find((p) => p.id === conn.fromPostId);
                const toPost = filteredPosts.find((p) => p.id === conn.toPostId);
                if (!fromPost || !toPost) return null;
                const fromPos = dragPosOverrides[fromPost.id] ?? {
                  x: fromPost.posX,
                  y: fromPost.posY,
                };
                const toPos = dragPosOverrides[toPost.id] ?? { x: toPost.posX, y: toPost.posY };
                const midX = (fromPos.x + toPos.x) / 2 + 150;
                const midY = (fromPos.y + toPos.y) / 2 + 56;

                return (
                  <div
                    key={`lbl_${conn.id}`}
                    style={{ left: `${midX}px`, top: `${midY}px` }}
                    className="absolute -translate-x-1/2 -translate-y-1/2 z-10 px-2.5 py-0.5 rounded-full bg-indigo-600 text-white text-[10px] font-bold shadow flex items-center gap-1"
                  >
                    <span>
                      {conn.label || tx({ vi: 'Liên kết', en: 'Link', zh: '关联' })}
                    </span>
                    {(isHostView || !board.isLocked) && (
                      <button
                        type="button"
                        onClick={() => void handleRemoveConnection(conn.id)}
                        title={tx({
                          vi: 'Xóa mũi tên nối',
                          en: 'Remove connector',
                          zh: '删除连线',
                        })}
                        className="hover:text-rose-200"
                      >
                        <X className="w-3 h-3" />
                      </button>
                    )}
                  </div>
                );
              })}

              {/* Positioned Draggable Cards */}
              {filteredPosts.map((post) => {
                const pos = dragPosOverrides[post.id] ?? { x: post.posX, y: post.posY };
                return (
                  <div
                    key={post.id}
                    style={{ left: `${pos.x}px`, top: `${pos.y}px` }}
                    className="absolute w-[300px] z-10"
                  >
                    <DiscussionPostCard
                      board={board}
                      post={post}
                      isHostView={isHostView}
                      myDeviceHash={myDeviceHash}
                      connectSourceId={connectSourceId}
                      onSelectForConnect={
                        !board.isLocked || isHostView ? handleSelectForConnect : undefined
                      }
                      onToggleLike={handleToggleLike}
                      onAddComment={handleAddComment}
                      onDeleteComment={handleDeleteComment}
                      onUpdatePost={handleUpdatePost}
                      onDeletePost={handleDeletePost}
                      onEditPostModal={openEditComposer}
                      onOpenLightbox={(url, title) => setLightbox({ url, title })}
                      dragHandleProps={{
                        onPointerDown: (e) => startCanvasDrag(post, e),
                        onPointerMove: moveCanvasDrag,
                        onPointerUp: () => void endCanvasDrag(),
                        onPointerCancel: () => void endCanvasDrag(),
                      }}
                    />
                  </div>
                );
              })}

              {filteredPosts.length === 0 && (
                <div className="max-w-md mx-auto mt-24 bg-white/95 rounded-3xl p-7 text-center space-y-3 shadow">
                  <GitBranch className="w-8 h-8 text-indigo-600 mx-auto" />
                  <h3 className="text-sm font-extrabold text-ink-900">
                    {tx({
                      vi: 'Không gian Bảng ghim 2D & Sơ đồ Tư duy',
                      en: '2D Pinboard & Mind Map Space',
                      zh: '2D 自由贴板与思维导图空间',
                    })}
                  </h3>
                  <p className="text-xs text-ink-600">
                    {tx({
                      vi: (
                        <>
                          Đăng các thẻ ý tưởng, kéo sắp xếp tự do trên mặt phẳng 2D và bấm{' '}
                          <strong>Nối mũi tên</strong> để thể hiện mối quan hệ nhân – quả.
                        </>
                      ),
                      en: (
                        <>
                          Post idea cards, arrange them freely on the 2D plane, and click{' '}
                          <strong>Connect</strong> to show cause–effect relationships.
                        </>
                      ),
                      zh: (
                        <>
                          发布观点卡片，在 2D 平面自由拖拽排列，并点击<strong>连线</strong>
                          展示因果关系。
                        </>
                      ),
                    })}
                  </p>
                </div>
              )}
            </div>
          </div>
        )}
      </div>

      {/* Floating Padlet "+" Action Button */}
      {(!board.isLocked || isHostView) && (
        <button
          type="button"
          onClick={() => openCreateComposer()}
          title={tx({
            vi: 'Đăng thẻ thảo luận mới',
            en: 'Post a new discussion card',
            zh: '发布新讨论卡片',
          })}
          className={`fixed right-4 sm:right-6 z-30 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-gradient-to-br from-rose-500 to-pink-600 hover:from-rose-600 hover:to-pink-700 text-white shadow-xl flex items-center justify-center transition transform hover:scale-105 ${
            isHostView ? 'bottom-20' : 'bottom-5 sm:bottom-6'
          }`}
        >
          <Plus className="w-7 h-7" />
        </button>
      )}

      {/* =========================================================
          MODAL 1: CREATE / EDIT POST COMPOSER
         ========================================================= */}
      {composerOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 overflow-y-auto">
          <div className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[92vh] overflow-y-auto p-5 sm:p-6 space-y-4">
            <div className="flex items-center justify-between gap-2">
              <h3 className="text-base font-extrabold text-ink-900">
                {editingPost
                  ? tx({
                      vi: 'Chỉnh sửa thẻ thảo luận',
                      en: 'Edit Discussion Card',
                      zh: '编辑讨论卡片',
                    })
                  : tx({
                      vi: 'Ghim thẻ ý kiến mới lên bảng',
                      en: 'Pin New Idea Card',
                      zh: '固定新观点卡片到看板',
                    })}
              </h3>
              <button
                type="button"
                onClick={() => setComposerOpen(false)}
                className="p-1.5 rounded-xl hover:bg-slate-100 text-ink-500"
              >
                <X className="w-4 h-4" />
              </button>
            </div>

            <form onSubmit={(e) => void handleSubmitComposer(e)} className="space-y-3.5">
              {!editingPost && (
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                  <div>
                    <label className="block text-[11px] font-bold text-ink-700 mb-1">
                      {tx({ vi: 'Họ và tên *', en: 'Full Name *', zh: '姓名 *' })}
                    </label>
                    <input
                      type="text"
                      value={authorName}
                      onChange={(e) => setAuthorName(e.target.value)}
                      placeholder={tx({
                        vi: 'VD: Nguyễn Văn A',
                        en: 'e.g. Alex Nguyen',
                        zh: '如：张伟',
                      })}
                      className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs font-semibold"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-ink-700 mb-1">
                      {tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' })}{' '}
                      {board.requireStudentCode && !isHostView
                        ? '*'
                        : tx({
                            vi: '(để cộng điểm)',
                            en: '(for bonus pts)',
                            zh: '（用于加分）',
                          })}
                    </label>
                    <input
                      type="text"
                      value={studentCode}
                      onChange={(e) => setStudentCode(e.target.value)}
                      placeholder={tx({
                        vi: 'VD: 22000123',
                        en: 'e.g. 22000123',
                        zh: '如：22000123',
                      })}
                      className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs font-mono font-semibold"
                    />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-ink-700 mb-1">
                      {tx({
                        vi: 'Tên Nhóm (nếu có)',
                        en: 'Group Name (optional)',
                        zh: '小组名称（可选）',
                      })}
                    </label>
                    <input
                      type="text"
                      value={groupName}
                      onChange={(e) => setGroupName(e.target.value)}
                      placeholder={tx({
                        vi: 'VD: Nhóm 1',
                        en: 'e.g. Group 1',
                        zh: '如：第 1 组',
                      })}
                      className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs font-semibold"
                    />
                  </div>
                </div>
              )}

              {board.columns.length > 1 && (
                <div>
                  <label className="block text-[11px] font-bold text-ink-700 mb-1">
                    {tx({
                      vi: 'Đăng vào Cột / Chủ đề',
                      en: 'Post to Column / Topic',
                      zh: '发布到分栏 / 主题',
                    })}
                  </label>
                  <select
                    value={targetColumnId}
                    onChange={(e) => setTargetColumnId(e.target.value)}
                    className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-white text-xs font-bold text-ink-800"
                  >
                    {board.columns.map((c) => (
                      <option key={c.id} value={c.id}>
                        {c.title}
                      </option>
                    ))}
                  </select>
                </div>
              )}

              <div>
                <label className="block text-[11px] font-bold text-ink-700 mb-1">
                  {tx({
                    vi: 'Tiêu đề ngắn / Luận điểm chính',
                    en: 'Short Title / Main Argument',
                    zh: '简短标题 / 核心论点',
                  })}
                </label>
                <input
                  type="text"
                  value={postTitle}
                  onChange={(e) => setPostTitle(e.target.value)}
                  placeholder={tx({
                    vi: 'VD: Giải pháp giảm chi phí logistics cho nông sản...',
                    en: 'e.g. Solutions to cut agricultural logistics costs...',
                    zh: '如：降低农产品物流成本的方案...',
                  })}
                  className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs font-bold"
                />
              </div>

              <div>
                <div className="flex items-center justify-between mb-1">
                  <label className="text-[11px] font-bold text-ink-700">
                    {tx({
                      vi: (
                        <>
                          Nội dung chi tiết (hỗ trợ công thức LaTeX như{' '}
                          <code className="font-mono">$P = MC$</code>)
                        </>
                      ),
                      en: (
                        <>
                          Detailed Content (supports LaTeX math like{' '}
                          <code className="font-mono">$P = MC$</code>)
                        </>
                      ),
                      zh: (
                        <>
                          详细内容（支持 LaTeX 公式，如{' '}
                          <code className="font-mono">$P = MC$</code>）
                        </>
                      ),
                    })}
                  </label>
                </div>
                <textarea
                  rows={4}
                  value={postContent}
                  onChange={(e) => setPostContent(e.target.value)}
                  placeholder={tx({
                    vi: 'Nhập phân tích, dẫn chứng số liệu hoặc câu hỏi thảo luận của nhóm...',
                    en: 'Enter your group analysis, data evidence, or discussion question...',
                    zh: '输入小组分析、数据论据或讨论问题...',
                  })}
                  className="w-full p-3 rounded-xl border border-slate-200 text-xs leading-relaxed"
                />
              </div>

              {/* Card Color Picker */}
              <div>
                <span className="block text-[11px] font-bold text-ink-700 mb-1.5">
                  {tx({ vi: 'Màu nền thẻ', en: 'Card Color', zh: '卡片颜色' })}
                </span>
                <div className="flex flex-wrap items-center gap-2">
                  {DISCUSSION_CARD_COLORS.map((c) => (
                    <button
                      key={c.id}
                      type="button"
                      onClick={() => setCardColor(c.id)}
                      className={`h-7 px-2.5 rounded-full border text-[11px] font-bold inline-flex items-center gap-1.5 transition ${
                        cardColor === c.id
                          ? 'ring-2 ring-brand-600 border-brand-500 bg-brand-50/40'
                          : 'border-slate-200 hover:bg-slate-50'
                      }`}
                    >
                      <span className={`w-3.5 h-3.5 rounded-full border ${c.dotClass}`} />
                      <span>{getLocalizedCardColorLabel(c.id)}</span>
                    </button>
                  ))}
                </div>
              </div>

              {/* Attachment Tabs (only on new post) */}
              {!editingPost && (
                <div className="space-y-2.5 pt-1">
                  <span className="block text-[11px] font-bold text-ink-700">
                    {tx({
                      vi: 'Đính kèm đa phương tiện (tùy chọn)',
                      en: 'Rich Media Attachment (optional)',
                      zh: '多媒体附件（可选）',
                    })}
                  </span>
                  <div className="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                    <button
                      type="button"
                      onClick={() => {
                        setMediaKind('NONE');
                        setMediaImage(null);
                      }}
                      className={`h-8 rounded-xl border text-xs font-bold ${
                        mediaKind === 'NONE'
                          ? 'bg-slate-800 text-white border-slate-800'
                          : 'bg-white border-slate-200 text-ink-700 hover:bg-slate-50'
                      }`}
                    >
                      {tx({ vi: 'Chỉ văn bản', en: 'Text Only', zh: '仅文本' })}
                    </button>
                    <label
                      className={`h-8 rounded-xl border text-xs font-bold flex items-center justify-center gap-1 cursor-pointer ${
                        mediaKind === 'IMAGE'
                          ? 'bg-brand-600 text-white border-brand-600'
                          : 'bg-white border-slate-200 text-ink-700 hover:bg-slate-50'
                      }`}
                    >
                      <Upload className="w-3.5 h-3.5" />{' '}
                      {tx({ vi: 'Tải Ảnh', en: 'Upload Image', zh: '上传图片' })}
                      <input
                        type="file"
                        accept="image/*"
                        onChange={(e) => void handleImageFileSelect(e)}
                        className="hidden"
                      />
                    </label>
                    <button
                      type="button"
                      onClick={() => {
                        setMediaKind('SKETCH');
                        setMediaImage(null);
                      }}
                      className={`h-8 rounded-xl border text-xs font-bold flex items-center justify-center gap-1 ${
                        mediaKind === 'SKETCH'
                          ? 'bg-violet-600 text-white border-violet-600'
                          : 'bg-white border-slate-200 text-ink-700 hover:bg-slate-50'
                      }`}
                    >
                      <Paintbrush className="w-3.5 h-3.5" />{' '}
                      {tx({ vi: 'Vẽ tay', en: 'Sketch', zh: '手绘' })}
                    </button>
                    <button
                      type="button"
                      onClick={() => {
                        setMediaKind('LINK');
                        setMediaImage(null);
                      }}
                      className={`h-8 rounded-xl border text-xs font-bold flex items-center justify-center gap-1 ${
                        mediaKind === 'LINK'
                          ? 'bg-emerald-600 text-white border-emerald-600'
                          : 'bg-white border-slate-200 text-ink-700 hover:bg-slate-50'
                      }`}
                    >
                      <Link2 className="w-3.5 h-3.5" />{' '}
                      {tx({ vi: 'Đính Link', en: 'Attach Link', zh: '添加链接' })}
                    </button>
                  </div>

                  {mediaKind === 'IMAGE' && mediaImage && (
                    <div className="relative rounded-2xl border border-slate-200 p-2 bg-slate-50">
                      <img
                        src={mediaImage}
                        alt="Preview"
                        className="max-h-48 mx-auto rounded-xl object-contain"
                      />
                      <button
                        type="button"
                        onClick={() => {
                          setMediaImage(null);
                          setMediaKind('NONE');
                        }}
                        className="absolute top-3 right-3 p-1 rounded-lg bg-rose-600 text-white"
                      >
                        <Trash2 className="w-3.5 h-3.5" />
                      </button>
                      <p className="text-[10px] text-emerald-700 font-semibold text-center mt-1">
                        {tx({
                          vi: '✓ Đã tự động nén chuẩn WebP siêu nhẹ',
                          en: '✓ Automatically compressed to lightweight WebP',
                          zh: '✓ 已自动压缩为轻量 WebP 格式',
                        })}
                      </p>
                    </div>
                  )}

                  {mediaKind === 'IMAGE' && !mediaImage && (
                    <label className="block rounded-2xl border-2 border-dashed border-brand-300 bg-brand-50/40 p-5 text-center cursor-pointer hover:bg-brand-50">
                      <ImageIcon className="w-6 h-6 text-brand-600 mx-auto mb-1" />
                      <span className="text-xs font-bold text-brand-800">
                        {tx({
                          vi: 'Bấm chọn ảnh chụp sơ đồ / bài làm trên máy hoặc điện thoại',
                          en: 'Click to select a diagram or worksheet photo from your device',
                          zh: '点击从电脑或手机选择图表或作业照片',
                        })}
                      </span>
                      <input
                        type="file"
                        accept="image/*"
                        onChange={(e) => void handleImageFileSelect(e)}
                        className="hidden"
                      />
                    </label>
                  )}

                  {mediaKind === 'SKETCH' && (
                    <SketchPadCanvas onChangeDataUrl={(url) => setMediaImage(url)} />
                  )}

                  {mediaKind === 'LINK' && (
                    <div className="rounded-2xl border border-slate-200 bg-slate-50 p-3 space-y-2">
                      <input
                        type="text"
                        value={linkUrl}
                        onChange={(e) => setLinkUrl(e.target.value)}
                        placeholder={tx({
                          vi: 'Dán link YouTube, Google Drive, Docs, Slides, Canva hoặc bài báo...',
                          en: 'Paste a YouTube, Google Drive, Docs, Slides, Canva, or article link...',
                          zh: '粘贴 YouTube、Google Drive、Docs、Slides、Canva 或文章链接...',
                        })}
                        className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-white text-xs"
                      />
                      <input
                        type="text"
                        value={linkLabel}
                        onChange={(e) => setLinkLabel(e.target.value)}
                        placeholder={tx({
                          vi: 'Tên hiển thị cho liên kết (tùy chọn)',
                          en: 'Display label for link (optional)',
                          zh: '链接显示名称（可选）',
                        })}
                        className="w-full h-8 px-3 rounded-xl border border-slate-200 bg-white text-xs"
                      />
                    </div>
                  )}
                </div>
              )}

              {composerError && (
                <div className="p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                  {composerError}
                </div>
              )}

              <div className="flex justify-end gap-2 pt-2">
                <button
                  type="button"
                  onClick={() => setComposerOpen(false)}
                  className="h-10 px-4 rounded-xl border border-slate-200 text-xs font-bold text-ink-700 hover:bg-slate-50"
                >
                  {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
                </button>
                <button
                  type="submit"
                  disabled={submittingPost}
                  className="h-10 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 disabled:opacity-50 text-white text-xs font-extrabold shadow-sm"
                >
                  {submittingPost
                    ? tx({ vi: 'Đang lưu...', en: 'Saving...', zh: '保存中...' })
                    : editingPost
                      ? tx({ vi: 'Lưu chỉnh sửa', en: 'Save Changes', zh: '保存修改' })
                      : tx({
                          vi: 'Ghim lên Bảng thảo luận',
                          en: 'Pin to Discussion Board',
                          zh: '发布到讨论板',
                        })}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* =========================================================
          MODAL 2: 2K PROJECTOR QR & PIN
         ========================================================= */}
      {qrModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
          <div className="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 text-center space-y-5 shadow-2xl">
            <div className="flex items-center justify-between">
              <span className="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-extrabold">
                {tx({
                  vi: 'Quét QR Tham Gia Thảo Luận Nhóm',
                  en: 'Scan QR to Join Group Discussion',
                  zh: '扫码加入小组讨论',
                })}
              </span>
              <button
                type="button"
                onClick={() => setQrModalOpen(false)}
                className="p-1.5 rounded-xl hover:bg-slate-100 text-ink-500"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <h3 className="text-lg sm:text-xl font-black text-ink-900 leading-snug">
              {board.title}
            </h3>

            {qrDataUrl && (
              <div className="inline-block p-4 rounded-3xl border-2 border-indigo-100 bg-white shadow-md">
                <img
                  src={qrDataUrl}
                  alt={tx({
                    vi: 'QR Code Bảng thảo luận',
                    en: 'Discussion Board QR Code',
                    zh: '讨论板二维码',
                  })}
                  className="w-64 h-64 mx-auto"
                />
              </div>
            )}

            <div className="bg-slate-50 rounded-2xl p-4 border border-slate-200 space-y-1">
              <p className="text-xs font-bold text-ink-500 uppercase tracking-wider">
                {tx({
                  vi: (
                    <>
                      Hoặc truy cập <span className="text-indigo-700">/thao-luan-nhom</span> và nhập
                      Mã PIN
                    </>
                  ),
                  en: (
                    <>
                      Or visit <span className="text-indigo-700">/thao-luan-nhom</span> and enter
                      PIN
                    </>
                  ),
                  zh: (
                    <>
                      或访问 <span className="text-indigo-700">/thao-luan-nhom</span> 并输入 PIN 码
                    </>
                  ),
                })}
              </p>
              <p className="text-4xl font-mono font-black tracking-widest text-indigo-700">
                {board.boardPin}
              </p>
            </div>

            <div className="flex items-center justify-center gap-2">
              <button
                type="button"
                onClick={() => {
                  navigator.clipboard?.writeText(shareUrl).catch(() => {});
                  setCopiedLink(true);
                  window.setTimeout(() => setCopiedLink(false), 1800);
                }}
                className="h-10 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold inline-flex items-center gap-1.5"
              >
                {copiedLink ? <Check className="w-4 h-4" /> : <Copy className="w-4 h-4" />}
                {copiedLink
                  ? tx({
                      vi: 'Đã sao chép Link bảng!',
                      en: 'Board link copied!',
                      zh: '已复制看板链接！',
                    })
                  : tx({
                      vi: 'Sao chép Link trực tiếp',
                      en: 'Copy Direct Link',
                      zh: '复制直达链接',
                    })}
              </button>
            </div>
          </div>
        </div>
      )}

      {/* =========================================================
          MODAL 3: HOST SETTINGS & COLUMNS EDITOR
         ========================================================= */}
      {settingsOpen && isHostView && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 overflow-y-auto">
          <form
            onSubmit={(e) => void handleSaveSettings(e)}
            className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-2xl max-h-[92vh] overflow-y-auto p-5 sm:p-6 space-y-4"
          >
            <div className="flex items-center justify-between">
              <h3 className="text-base font-extrabold text-ink-900 flex items-center gap-2">
                <Settings className="w-4 h-4 text-brand-600" />
                {tx({
                  vi: 'Cấu hình Bảng Thảo Luận & Kiểm Duyệt Lớp Học',
                  en: 'Board Settings & Class Moderation',
                  zh: '讨论板设置与课堂审核',
                })}
              </h3>
              <button
                type="button"
                onClick={() => setSettingsOpen(false)}
                className="p-1.5 rounded-xl hover:bg-slate-100 text-ink-500"
              >
                <X className="w-4 h-4" />
              </button>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div className="sm:col-span-2">
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({ vi: 'Tiêu đề bảng', en: 'Board Title', zh: '看板标题' })}
                </label>
                <input
                  type="text"
                  value={cfgTitle}
                  onChange={(e) => setCfgTitle(e.target.value)}
                  className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs font-bold"
                />
              </div>

              <div className="sm:col-span-2">
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({
                    vi: 'Đề bài / Câu hỏi gợi mở (hỗ trợ KaTeX)',
                    en: 'Prompt / Guiding Questions (supports KaTeX)',
                    zh: '题目 / 引导问题（支持 KaTeX）',
                  })}
                </label>
                <textarea
                  rows={2}
                  value={cfgDesc}
                  onChange={(e) => setCfgDesc(e.target.value)}
                  className="w-full p-2.5 rounded-xl border border-slate-200 text-xs"
                />
              </div>

              <div>
                <label className="block text-xs font-bold text-ink-700 mb-1">
                  {tx({
                    vi: 'Bố cục mặc định (Padlet Layout)',
                    en: 'Default Layout',
                    zh: '默认布局',
                  })}
                </label>
                <select
                  value={cfgLayout}
                  onChange={(e) => setCfgLayout(e.target.value as DiscussionLayoutMode)}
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
                    vi: 'Liên kết Lớp học phần (Sổ điểm)',
                    en: 'Link to Class (Gradebook)',
                    zh: '关联班级（成绩册）',
                  })}
                </label>
                <select
                  value={cfgClassId}
                  onChange={(e) => setCfgClassId(e.target.value)}
                  className="w-full h-9 px-3 rounded-xl border border-slate-200 bg-white text-xs font-bold"
                >
                  <option value="">
                    {tx({
                      vi: '-- Chưa gắn lớp cụ thể --',
                      en: '-- Not linked to a class --',
                      zh: '-- 暂未关联班级 --',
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

            {/* Wallpaper Picker */}
            <div>
              <label className="block text-xs font-bold text-ink-700 mb-1.5">
                {tx({ vi: 'Phông nền Bảng thảo luận', en: 'Board Wallpaper', zh: '看板背景' })}
              </label>
              <div className="grid grid-cols-2 sm:grid-cols-3 gap-2">
                {DISCUSSION_WALLPAPERS.map((wp) => (
                  <button
                    key={wp.id}
                    type="button"
                    onClick={() => setCfgWallpaper(wp.id)}
                    className={`p-2 rounded-xl border text-left flex items-center gap-2 transition ${
                      cfgWallpaper === wp.id
                        ? 'ring-2 ring-brand-600 border-brand-500 bg-brand-50/40'
                        : 'border-slate-200 hover:bg-slate-50'
                    }`}
                  >
                    <span className={`w-6 h-6 rounded-lg border shrink-0 ${wp.swatchClass}`} />
                    <span className="text-xs font-bold text-ink-800 truncate">
                      {getLocalizedWallpaperName(wp.id)}
                    </span>
                  </button>
                ))}
              </div>
            </div>

            {/* Columns Manager */}
            <div className="rounded-2xl border border-slate-200 bg-slate-50 p-3.5 space-y-2.5">
              <div className="flex items-center justify-between">
                <span className="text-xs font-extrabold text-ink-800">
                  {tx({
                    vi: `Danh sách Cột / Nhóm (${cfgColumns.length})`,
                    en: `Columns / Groups (${cfgColumns.length})`,
                    zh: `分栏 / 小组列表 (${cfgColumns.length})`,
                  })}
                </span>
                <button
                  type="button"
                  onClick={() => {
                    const colors: DiscussionColumnColor[] = [
                      'indigo',
                      'emerald',
                      'amber',
                      'rose',
                      'sky',
                      'violet',
                    ];
                    setCfgColumns((prev) => [
                      ...prev,
                      {
                        id: `col_${Date.now().toString(36)}`,
                        title: tx({
                          vi: `Nhóm ${prev.length + 1}`,
                          en: `Group ${prev.length + 1}`,
                          zh: `第 ${prev.length + 1} 组`,
                        }),
                        color: colors[prev.length % colors.length],
                      },
                    ]);
                  }}
                  className="px-2.5 py-1 rounded-lg bg-brand-600 text-white text-[11px] font-bold"
                >
                  {tx({ vi: '+ Thêm cột mới', en: '+ Add column', zh: '+ 添加新分栏' })}
                </button>
              </div>
              <div className="space-y-1.5 max-h-44 overflow-y-auto pr-1">
                {cfgColumns.map((col, idx) => (
                  <div key={col.id} className="flex items-center gap-2">
                    <input
                      type="text"
                      value={col.title}
                      onChange={(e) => {
                        const val = e.target.value;
                        setCfgColumns((prev) =>
                          prev.map((c, i) => (i === idx ? { ...c, title: val } : c)),
                        );
                      }}
                      className="flex-1 h-8 px-2.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold"
                    />
                    <select
                      value={col.color}
                      onChange={(e) => {
                        const val = e.target.value as DiscussionColumnColor;
                        setCfgColumns((prev) =>
                          prev.map((c, i) => (i === idx ? { ...c, color: val } : c)),
                        );
                      }}
                      className="h-8 px-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold"
                    >
                      <option value="indigo">{getLocalizedColumnColorLabel('indigo')}</option>
                      <option value="emerald">{getLocalizedColumnColorLabel('emerald')}</option>
                      <option value="amber">{getLocalizedColumnColorLabel('amber')}</option>
                      <option value="rose">{getLocalizedColumnColorLabel('rose')}</option>
                      <option value="sky">{getLocalizedColumnColorLabel('sky')}</option>
                      <option value="violet">{getLocalizedColumnColorLabel('violet')}</option>
                      <option value="slate">{getLocalizedColumnColorLabel('slate')}</option>
                    </select>
                    {cfgColumns.length > 1 && (
                      <button
                        type="button"
                        onClick={() =>
                          setCfgColumns((prev) => prev.filter((_, i) => i !== idx))
                        }
                        className="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50"
                      >
                        <Trash2 className="w-3.5 h-3.5" />
                      </button>
                    )}
                  </div>
                ))}
              </div>
            </div>

            {/* Moderation Toggles */}
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
              <label className="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={cfgApproval}
                  onChange={(e) => setCfgApproval(e.target.checked)}
                  className="rounded text-brand-600"
                />
                <span className="font-semibold text-ink-800">
                  {tx({
                    vi: 'Duyệt bài trước khi hiện công khai',
                    en: 'Approve posts before public display',
                    zh: '公开发布前需先审核',
                  })}
                </span>
              </label>

              <label className="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={cfgHideAuthors}
                  onChange={(e) => setCfgHideAuthors(e.target.checked)}
                  className="rounded text-brand-600"
                />
                <span className="font-semibold text-ink-800">
                  {tx({
                    vi: 'Ẩn tên SV trên máy chiếu (GV vẫn thấy)',
                    en: 'Hide student names on projector (Host still sees)',
                    zh: '投影端隐藏学生姓名（教师仍可见）',
                  })}
                </span>
              </label>

              <label className="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={cfgReqCode}
                  onChange={(e) => setCfgReqCode(e.target.checked)}
                  className="rounded text-brand-600"
                />
                <span className="font-semibold text-ink-800">
                  {tx({
                    vi: 'Bắt buộc nhập MSSV khi đăng bài',
                    en: 'Require Student ID when posting',
                    zh: '发帖时强制填写学号',
                  })}
                </span>
              </label>

              <label className="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={cfgLocked}
                  onChange={(e) => setCfgLocked(e.target.checked)}
                  className="rounded text-brand-600"
                />
                <span className="font-semibold text-ink-800">
                  {tx({
                    vi: 'Khóa bảng (ngừng nhận bài & bình luận)',
                    en: 'Lock board (stop new posts & comments)',
                    zh: '锁定看板（停止接收新帖与评论）',
                  })}
                </span>
              </label>

              <label className="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={cfgReactions}
                  onChange={(e) => setCfgReactions(e.target.checked)}
                  className="rounded text-brand-600"
                />
                <span className="font-semibold text-ink-800">
                  {tx({
                    vi: 'Cho phép thả tim / bình chọn thẻ',
                    en: 'Allow likes / card reactions',
                    zh: '允许点赞 / 卡片互动',
                  })}
                </span>
              </label>

              <label className="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer">
                <input
                  type="checkbox"
                  checked={cfgComments}
                  onChange={(e) => setCfgComments(e.target.checked)}
                  className="rounded text-brand-600"
                />
                <span className="font-semibold text-ink-800">
                  {tx({
                    vi: 'Cho phép bình luận phản biện chéo',
                    en: 'Allow peer comments & critiques',
                    zh: '允许交叉思辨评论',
                  })}
                </span>
              </label>
            </div>

            <div className="flex justify-end gap-2 pt-2">
              <button
                type="button"
                onClick={() => setSettingsOpen(false)}
                className="h-10 px-4 rounded-xl border border-slate-200 text-xs font-bold text-ink-700"
              >
                {tx({ vi: 'Đóng', en: 'Close', zh: '关闭' })}
              </button>
              <button
                type="submit"
                disabled={savingSettings}
                className="h-10 px-5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold"
              >
                {savingSettings
                  ? tx({ vi: 'Đang lưu...', en: 'Saving...', zh: '保存中...' })
                  : tx({
                      vi: 'Lưu cấu hình bảng',
                      en: 'Save Board Settings',
                      zh: '保存看板设置',
                    })}
              </button>
            </div>
          </form>
        </div>
      )}

      {/* =========================================================
          MODAL 4: GRADEBOOK SYNC & EXCEL EXPORT
         ========================================================= */}
      {gradeModalOpen && isHostView && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 overflow-y-auto">
          <div className="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-3xl max-h-[92vh] overflow-y-auto p-5 sm:p-6 space-y-4">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <div className="flex items-center gap-2">
                <Award className="w-5 h-5 text-emerald-600" />
                <h3 className="text-base font-extrabold text-ink-900">
                  {tx({
                    vi: 'Tổng hợp Đóng góp Thảo luận & Đồng bộ Sổ Điểm Lớp',
                    en: 'Discussion Contributions & Class Gradebook Sync',
                    zh: '讨论贡献汇总与班级成绩同步',
                  })}
                </h3>
                <InfoHint
                  text={tx({
                    vi: 'Hệ thống tự động tổng hợp số bài đăng, bình luận phản biện, lượt tim và điểm GV chấm trên từng thẻ. Thầy/cô có thể sửa lại cột Điểm thưởng rồi đẩy thẳng vào Sổ Điểm Lớp (Tab 7 & Tab 9) hoặc tải file Excel (.xlsx).',
                    en: 'Automatically aggregates posts, critique comments, likes, and instructor card scores. You can adjust the bonus points column before pushing directly to the Class Gradebook (Tab 7 & Tab 9) or exporting to Excel (.xlsx).',
                    zh: '系统自动汇总发帖数、思辨评论、点赞数及教师卡片评分。您可以调整奖励分栏后直接同步至班级成绩册（第 7 与第 9 标签页）或导出为 Excel (.xlsx)。',
                  })}
                />
              </div>
              <button
                type="button"
                onClick={() => setGradeModalOpen(false)}
                className="p-1.5 rounded-xl hover:bg-slate-100 text-ink-500"
              >
                <X className="w-4 h-4" />
              </button>
            </div>

            <div className="flex flex-wrap items-center justify-between gap-3 bg-emerald-50/70 border border-emerald-200 rounded-2xl p-3.5">
              <div className="flex items-center gap-2 min-w-0 flex-1">
                <Users className="w-4 h-4 text-emerald-700 shrink-0" />
                <select
                  value={rewardClassId}
                  onChange={(e) => setRewardClassId(e.target.value)}
                  className="flex-1 h-9 px-3 rounded-xl border border-emerald-300 bg-white text-xs font-bold text-ink-900"
                >
                  <option value="">
                    {tx({
                      vi: '-- Chọn Lớp học phần để đồng bộ điểm cộng --',
                      en: '-- Select a Class to sync bonus points --',
                      zh: '-- 选择要同步奖励分的班级 --',
                    })}
                  </option>
                  {classes.map((cls) => (
                    <option key={cls.id} value={cls.id}>
                      {cls.classCode} — {cls.title} ({cls.semester})
                    </option>
                  ))}
                </select>
              </div>
              <div className="flex items-center gap-2">
                <button
                  type="button"
                  onClick={() => void exportDiscussionBoardXlsx(board, posts)}
                  className="h-9 px-3.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-ink-800 text-xs font-extrabold inline-flex items-center gap-1.5"
                >
                  <FileSpreadsheet className="w-3.5 h-3.5 text-emerald-700" />
                  {tx({
                    vi: 'Xuất Excel (.xlsx)',
                    en: 'Export Excel (.xlsx)',
                    zh: '导出 Excel (.xlsx)',
                  })}
                </button>
                <button
                  type="button"
                  disabled={pushingPoints}
                  onClick={() => void handlePushToClassPoints()}
                  className="h-9 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-xs font-extrabold inline-flex items-center gap-1.5"
                >
                  <Download className="w-3.5 h-3.5" />
                  {pushingPoints
                    ? tx({ vi: 'Đang đồng bộ...', en: 'Syncing...', zh: '同步中...' })
                    : tx({
                        vi: 'Đẩy tất cả vào Sổ Điểm Lớp',
                        en: 'Push All to Class Gradebook',
                        zh: '全部同步至班级成绩册',
                      })}
                </button>
              </div>
            </div>

            {/* 3 Tabs inside Gradebook Sync */}
            <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-2">
              <div className="flex items-center gap-1.5">
                <button
                  type="button"
                  onClick={() => setGradeTab('PITCH')}
                  className={`h-8 px-3 rounded-xl text-xs font-extrabold transition ${
                    gradeTab === 'PITCH'
                      ? 'bg-brand-600 text-white'
                      : 'bg-slate-100 text-ink-700 hover:bg-slate-200'
                  }`}
                >
                  {tx({
                    vi: `1. Trình bày & % Đóng góp (${pitchResultsByColumn.length})`,
                    en: `1. Presentations & % Contrib (${pitchResultsByColumn.length})`,
                    zh: `1. 汇报与贡献度 % (${pitchResultsByColumn.length})`,
                  })}
                </button>
                <button
                  type="button"
                  onClick={() => setGradeTab('AUDIENCE')}
                  className={`h-8 px-3 rounded-xl text-xs font-extrabold transition ${
                    gradeTab === 'AUDIENCE'
                      ? 'bg-brand-600 text-white'
                      : 'bg-slate-100 text-ink-700 hover:bg-slate-200'
                  }`}
                >
                  {tx({
                    vi: `2. Thưởng Lớp Chấm (+${audienceBonusPts}đ) (${audienceBonuses.length})`,
                    en: `2. Audience Reviewers (+${audienceBonusPts} pts) (${audienceBonuses.length})`,
                    zh: `2. 课堂评分奖励 (+${audienceBonusPts} 分) (${audienceBonuses.length})`,
                  })}
                </button>
                <button
                  type="button"
                  onClick={() => setGradeTab('POSTS')}
                  className={`h-8 px-3 rounded-xl text-xs font-extrabold transition ${
                    gradeTab === 'POSTS'
                      ? 'bg-brand-600 text-white'
                      : 'bg-slate-100 text-ink-700 hover:bg-slate-200'
                  }`}
                >
                  {tx({
                    vi: `3. Đóng góp Thẻ Padlet (${contributors.length})`,
                    en: `3. Board Card Contributors (${contributors.length})`,
                    zh: `3. 看板发帖贡献 (${contributors.length})`,
                  })}
                </button>
              </div>

              {gradeTab === 'PITCH' && (
                <div className="flex items-center gap-1.5 text-xs">
                  <span className="font-bold text-ink-600">
                    {tx({ vi: 'Trần điểm cộng:', en: 'Max bonus cap:', zh: '加分上限：' })}
                  </span>
                  <select
                    value={maxPitchBonus}
                    onChange={(e) => setMaxPitchBonus(Number(e.target.value))}
                    className="h-7 px-2 rounded-lg border border-slate-200 font-bold text-emerald-700"
                  >
                    <option value={1.0}>
                      {tx({ vi: 'Tối đa +1.0đ', en: 'Max +1.0 pt', zh: '最高 +1.0 分' })}
                    </option>
                    <option value={1.5}>
                      {tx({ vi: 'Tối đa +1.5đ', en: 'Max +1.5 pts', zh: '最高 +1.5 分' })}
                    </option>
                    <option value={2.0}>
                      {tx({ vi: 'Tối đa +2.0đ', en: 'Max +2.0 pts', zh: '最高 +2.0 分' })}
                    </option>
                  </select>
                </div>
              )}

              {gradeTab === 'AUDIENCE' && (
                <div className="flex items-center gap-1.5 text-xs">
                  <span className="font-bold text-ink-600">
                    {tx({
                      vi: 'Mức thưởng SV chấm:',
                      en: 'Reviewer bonus:',
                      zh: '学生互评奖励：',
                    })}
                  </span>
                  <select
                    value={audienceBonusPts}
                    onChange={(e) => setAudienceBonusPts(Number(e.target.value))}
                    className="h-7 px-2 rounded-lg border border-slate-200 font-bold text-emerald-700"
                  >
                    <option value={0.25}>
                      {tx({ vi: '+0.25đ', en: '+0.25 pts', zh: '+0.25 分' })}
                    </option>
                    <option value={0.5}>
                      {tx({ vi: '+0.50đ', en: '+0.50 pts', zh: '+0.50 分' })}
                    </option>
                    <option value={0}>
                      {tx({
                        vi: 'Không thưởng (0đ)',
                        en: 'No bonus (0 pts)',
                        zh: '不加分 (0 分)',
                      })}
                    </option>
                  </select>
                </div>
              )}
            </div>

            {gradeTab === 'PITCH' && (
              <div className="space-y-3">
                {pitchResultsByColumn.length === 0 ? (
                  <div className="rounded-2xl border border-dashed border-slate-300 p-6 text-center text-xs text-ink-500">
                    {tx({
                      vi: (
                        <>
                          Chưa có nhóm nào trình bày. Hãy bấm{' '}
                          <strong>Gọi trình bày &amp; Rubric</strong> để chấm điểm.
                        </>
                      ),
                      en: (
                        <>
                          No groups have presented yet. Click <strong>Stage &amp; Rubric</strong>{' '}
                          to grade.
                        </>
                      ),
                      zh: (
                        <>
                          尚无小组汇报。请点击 <strong>上台汇报与量规</strong> 进行评分。
                        </>
                      ),
                    })}
                  </div>
                ) : (
                  pitchResultsByColumn.map((grp) => (
                    <div key={grp.columnId} className="rounded-2xl border border-slate-200 overflow-hidden">
                      <div className="px-4 py-2.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span className="font-extrabold text-ink-900">{grp.columnTitle}</span>
                        <div className="flex items-center gap-2">
                          <span className="px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-800 font-bold">
                            Rubric: {grp.summary.scale10Score}/10
                          </span>
                          <span className="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold">
                            {tx({
                              vi: `Quy đổi: +${grp.groupBaseBonus}đ quá trình`,
                              en: `Converted: +${grp.groupBaseBonus} process pts`,
                              zh: `折算：+${grp.groupBaseBonus} 平时分`,
                            })}
                          </span>
                        </div>
                      </div>
                      {grp.memberResults.length === 0 ? (
                        <div className="p-3 text-xs text-amber-700 bg-amber-50/50">
                          {tx({
                            vi: 'Nhóm này chưa khai báo MSSV thành viên. Bấm biểu tượng 👥 trên cột nhóm để thêm MSSV.',
                            en: 'No member Student IDs listed for this group. Click the 👥 icon on the group column to add them.',
                            zh: '该小组尚未登记成员学号。请点击小组分栏上的 👥 图标添加学号。',
                          })}
                        </div>
                      ) : (
                        <table className="w-full text-xs text-left">
                          <thead className="bg-white border-b border-slate-100 text-ink-500 font-bold">
                            <tr>
                              <th className="px-3 py-2">
                                {tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' })}
                              </th>
                              <th className="px-3 py-2">
                                {tx({ vi: 'Họ tên', en: 'Full Name', zh: '姓名' })}
                              </th>
                              <th className="px-3 py-2 text-center">
                                {tx({
                                  vi: '% Đóng góp',
                                  en: '% Contribution',
                                  zh: '贡献度 %',
                                })}
                              </th>
                              <th className="px-3 py-2 text-right">
                                {tx({
                                  vi: 'Điểm cộng quá trình',
                                  en: 'Process Bonus Points',
                                  zh: '平时加分',
                                })}
                              </th>
                            </tr>
                          </thead>
                          <tbody className="divide-y divide-slate-100">
                            {grp.memberResults.map((m) => {
                              const key = `pitch:${grp.columnId}:${m.studentCode}`;
                              const val =
                                customPointsMap[key] !== undefined
                                  ? customPointsMap[key]
                                  : m.bonusPoints;
                              return (
                                <tr key={key}>
                                  <td className="px-3 py-2 font-mono font-bold">{m.studentCode}</td>
                                  <td className="px-3 py-2 font-semibold">{m.studentName}</td>
                                  <td className="px-3 py-2 text-center font-bold text-indigo-700">
                                    {tx({
                                      vi: `${m.avgContributionPct}% (${m.raterCount} phiếu)`,
                                      en: `${m.avgContributionPct}% (${m.raterCount} votes)`,
                                      zh: `${m.avgContributionPct}% (${m.raterCount} 票)`,
                                    })}
                                  </td>
                                  <td className="px-3 py-2 text-right">
                                    <input
                                      type="number"
                                      step="0.25"
                                      min="0"
                                      max="5"
                                      value={val}
                                      onChange={(e) =>
                                        setCustomPointsMap((prev) => ({
                                          ...prev,
                                          [key]: Math.max(0, Number(e.target.value) || 0),
                                        }))
                                      }
                                      className="w-20 h-7 px-2 rounded-lg border border-slate-200 text-right font-extrabold text-emerald-700"
                                    />
                                  </td>
                                </tr>
                              );
                            })}
                          </tbody>
                        </table>
                      )}
                    </div>
                  ))
                )}
              </div>
            )}

            {gradeTab === 'AUDIENCE' && (
              <div className="rounded-2xl border border-slate-200 overflow-x-auto">
                <table className="w-full text-xs text-left">
                  <thead className="bg-slate-50 border-b border-slate-200 text-ink-600 font-extrabold">
                    <tr>
                      <th className="px-3 py-2.5">
                        {tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' })}
                      </th>
                      <th className="px-3 py-2.5">
                        {tx({ vi: 'Họ và tên', en: 'Full Name', zh: '姓名' })}
                      </th>
                      <th className="px-3 py-2.5 text-center">
                        {tx({
                          vi: 'Số nhóm đã chấm',
                          en: 'Groups Rated',
                          zh: '已评小组数',
                        })}
                      </th>
                      <th className="px-3 py-2.5 text-center">
                        {tx({
                          vi: 'Câu hỏi phản biện',
                          en: 'Critique Questions',
                          zh: '思辨提问数',
                        })}
                      </th>
                      <th className="px-3 py-2.5 text-right">
                        {tx({
                          vi: 'Thưởng tích cực',
                          en: 'Participation Bonus',
                          zh: '积极参与奖励',
                        })}
                      </th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-100">
                    {audienceBonuses.length === 0 ? (
                      <tr>
                        <td colSpan={5} className="px-4 py-8 text-center text-ink-400">
                          {tx({
                            vi: 'Chưa có sinh viên dưới lớp nào gửi phiếu chấm Rubric.',
                            en: 'No audience students have submitted a Rubric rating yet.',
                            zh: '尚无台下学生提交量规评分。',
                          })}
                        </td>
                      </tr>
                    ) : (
                      audienceBonuses.map((aud) => {
                        const key = `aud:${aud.studentCode}`;
                        const val =
                          customPointsMap[key] !== undefined
                            ? customPointsMap[key]
                            : aud.suggestedBonus;
                        return (
                          <tr key={key}>
                            <td className="px-3 py-2 font-mono font-bold">{aud.studentCode}</td>
                            <td className="px-3 py-2 font-bold">{aud.studentName}</td>
                            <td className="px-3 py-2 text-center font-bold">{aud.votesCast}</td>
                            <td className="px-3 py-2 text-center text-indigo-700 font-bold">
                              {aud.questionsAsked}
                            </td>
                            <td className="px-3 py-2 text-right">
                              <input
                                type="number"
                                step="0.25"
                                min="0"
                                max="2"
                                value={val}
                                onChange={(e) =>
                                  setCustomPointsMap((prev) => ({
                                    ...prev,
                                    [key]: Math.max(0, Number(e.target.value) || 0),
                                  }))
                                }
                                className="w-20 h-7 px-2 rounded-lg border border-slate-200 text-right font-extrabold text-emerald-700"
                              />
                            </td>
                          </tr>
                        );
                      })
                    )}
                  </tbody>
                </table>
              </div>
            )}

            {gradeTab === 'POSTS' && (
              <div className="rounded-2xl border border-slate-200 overflow-x-auto">
                <table className="w-full text-xs text-left">
                  <thead className="bg-slate-50 border-b border-slate-200 text-ink-600 font-extrabold">
                    <tr>
                      <th className="px-3 py-2.5">
                        {tx({ vi: 'MSSV', en: 'Student ID', zh: '学号' })}
                      </th>
                      <th className="px-3 py-2.5">
                        {tx({ vi: 'Họ và tên', en: 'Full Name', zh: '姓名' })}
                      </th>
                      <th className="px-3 py-2.5">
                        {tx({ vi: 'Nhóm', en: 'Group', zh: '小组' })}
                      </th>
                      <th className="px-3 py-2.5 text-center">
                        {tx({ vi: 'Bài đăng', en: 'Posts', zh: '发帖' })}
                      </th>
                      <th className="px-3 py-2.5 text-center">
                        {tx({ vi: 'Phản biện', en: 'Comments', zh: '评论' })}
                      </th>
                      <th className="px-3 py-2.5 text-center">
                        {tx({ vi: 'Tim', en: 'Likes', zh: '点赞' })}
                      </th>
                      <th className="px-3 py-2.5 text-right">
                        {tx({
                          vi: 'Điểm đẩy Sổ điểm',
                          en: 'Gradebook Points',
                          zh: '同步分数',
                        })}
                      </th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-100">
                    {contributors.length === 0 ? (
                      <tr>
                        <td colSpan={7} className="px-4 py-8 text-center text-ink-400">
                          {tx({
                            vi: 'Chưa có dữ liệu đóng góp trên bảng thảo luận này.',
                            en: 'No contribution data on this discussion board yet.',
                            zh: '此讨论板暂无贡献数据。',
                          })}
                        </td>
                      </tr>
                    ) : (
                      contributors.map((row) => {
                        const val =
                          customPointsMap[row.key] !== undefined
                            ? customPointsMap[row.key]
                            : row.suggestedBonusPoints;
                        return (
                          <tr key={row.key} className="hover:bg-slate-50/70">
                            <td className="px-3 py-2 font-mono font-bold text-ink-800">
                              {row.studentCode || (
                                <span className="text-amber-600 text-[10px]">
                                  {tx({
                                    vi: 'Chưa nhập MSSV',
                                    en: 'Missing ID',
                                    zh: '未填学号',
                                  })}
                                </span>
                              )}
                            </td>
                            <td className="px-3 py-2 font-bold text-ink-900">{row.studentName}</td>
                            <td className="px-3 py-2 text-ink-600">{row.groupName || '—'}</td>
                            <td className="px-3 py-2 text-center font-bold">{row.postCount}</td>
                            <td className="px-3 py-2 text-center">{row.commentCount}</td>
                            <td className="px-3 py-2 text-center text-rose-600 font-bold">
                              {row.likesReceived}
                            </td>
                            <td className="px-3 py-2 text-right">
                              <input
                                type="number"
                                step="0.25"
                                min="0"
                                max="20"
                                value={val}
                                onChange={(e) =>
                                  setCustomPointsMap((prev) => ({
                                    ...prev,
                                    [row.key]: Math.max(0, Number(e.target.value) || 0),
                                  }))
                                }
                                className="w-20 h-7 px-2 rounded-lg border border-slate-200 text-right font-extrabold text-emerald-700"
                              />
                            </td>
                          </tr>
                        );
                      })
                    )}
                  </tbody>
                </table>
              </div>
            )}
          </div>
        </div>
      )}

      {/* =========================================================
          MODAL 5: 2D CANVAS CONNECTOR LABEL PROMPT
         ========================================================= */}
      {pendingConnectTarget && (
        <div className="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
          <form
            onSubmit={(e) => void confirmCreateConnection(e)}
            className="bg-white rounded-2xl border border-slate-200 p-5 w-full max-w-sm space-y-3 shadow-xl"
          >
            <h4 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
              <GitBranch className="w-4 h-4 text-indigo-600" />{' '}
              {tx({
                vi: 'Nhãn mũi tên liên kết (tùy chọn)',
                en: 'Connector Arrow Label (optional)',
                zh: '连线箭头标签（可选）',
              })}
            </h4>
            <input
              type="text"
              autoFocus
              value={connectLabelDraft}
              onChange={(e) => setConnectLabelDraft(e.target.value)}
              placeholder={tx({
                vi: 'VD: Nguyên nhân dẫn tới / Hỗ trợ...',
                en: 'e.g. Causes / Supports...',
                zh: '如：导致 / 支持...',
              })}
              className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs font-semibold"
            />
            <div className="flex justify-end gap-2">
              <button
                type="button"
                onClick={() => setPendingConnectTarget(null)}
                className="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-ink-600"
              >
                {tx({ vi: 'Hủy', en: 'Cancel', zh: '取消' })}
              </button>
              <button
                type="submit"
                className="px-4 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-extrabold"
              >
                {tx({ vi: 'Tạo liên kết', en: 'Create Link', zh: '创建连线' })}
              </button>
            </div>
          </form>
        </div>
      )}

      {/* =========================================================
          MODAL 6: IMAGE / SKETCH LIGHTBOX
         ========================================================= */}
      {lightbox && (
        <div
          onClick={() => setLightbox(null)}
          className="fixed inset-0 z-50 bg-black/85 flex items-center justify-center p-4"
        >
          <div className="relative max-w-5xl max-h-[90vh]">
            <button
              type="button"
              onClick={() => setLightbox(null)}
              className="absolute -top-10 right-0 px-3 py-1 rounded-lg bg-white/20 text-white text-xs font-bold inline-flex items-center gap-1"
            >
              <Maximize2 className="w-3.5 h-3.5" />{' '}
              {tx({
                vi: `Đóng (${lightbox.title})`,
                en: `Close (${lightbox.title})`,
                zh: `关闭 (${lightbox.title})`,
              })}
            </button>
            <img
              src={lightbox.url}
              alt={lightbox.title}
              className="max-w-full max-h-[85vh] rounded-2xl object-contain bg-white"
            />
          </div>
        </div>
      )}

      {/* =========================================================
          FLOATING LIVE PITCH BAR FOR STUDENTS (1-THUMB BOTTOM BAR)
         ========================================================= */}
      {effectivePitchState.phase !== 'IDLE' && !pitchStageOpen && (
        <div className="fixed bottom-4 left-3 right-24 sm:left-1/2 sm:right-auto sm:-translate-x-1/2 z-30">
          <button
            type="button"
            onClick={() => setPitchStageOpen(true)}
            className="w-full sm:w-auto px-4 py-3 rounded-2xl bg-gradient-to-r from-indigo-700 via-brand-700 to-violet-700 hover:from-indigo-800 hover:to-violet-800 text-white shadow-xl border border-white/20 flex items-center justify-between gap-3 transition"
          >
            <div className="flex items-center gap-2 min-w-0">
              <span className="w-7 h-7 rounded-xl bg-amber-400 text-slate-900 flex items-center justify-center shrink-0">
                <Mic className="w-4 h-4" />
              </span>
              <div className="text-left min-w-0">
                <p className="text-[11px] font-extrabold text-amber-300 uppercase tracking-wider truncate">
                  {effectivePitchState.phase === 'REVEALED'
                    ? tx({
                        vi: '🎉 Đã công bố điểm',
                        en: '🎉 Scores Revealed',
                        zh: '🎉 成绩已公布',
                      })
                    : tx({
                        vi: '🔴 Đang thuyết trình Live',
                        en: '🔴 Live Presentation',
                        zh: '🔴 正在实时汇报',
                      })}
                </p>
                <p className="text-xs font-bold truncate">
                  {board.columns.find((c) => c.id === effectivePitchState.activeColumnId)?.title ||
                    tx({
                      vi: 'Nhóm báo cáo',
                      en: 'Presenting Group',
                      zh: '汇报小组',
                    })}{' '}
                  •{' '}
                  {tx({
                    vi: 'Bấm chấm Rubric',
                    en: 'Tap to rate Rubric',
                    zh: '点击进行量规评分',
                  })}
                </p>
              </div>
            </div>
            <span className="px-2.5 py-1 rounded-xl bg-white/20 text-[11px] font-black shrink-0">
              {tx({ vi: 'Chấm điểm →', en: 'Rate Now →', zh: '去评分 →' })}
            </span>
          </button>
        </div>
      )}

      {/* =========================================================
          MODAL 7: GROUP MEMBERS ROSTER MODAL
         ========================================================= */}
      {membersModalColId && (
        (() => {
          const targetCol = board.columns.find((c) => c.id === membersModalColId);
          if (!targetCol) return null;
          const linkedCls = classes.find((c) => c.id === board.classId) ?? null;
          return (
            <GroupMembersModal
              column={targetCol}
              posts={posts}
              linkedClass={linkedCls}
              canEdit={isHostView || !board.isLocked}
              onSave={handleSaveColumnMembers}
              onClose={() => setMembersModalColId(null)}
            />
          );
        })()
      )}

      {/* =========================================================
          MODAL 8: LIVE PRESENTATION SPOTLIGHT & RUBRIC STAGE
         ========================================================= */}
      {pitchStageOpen && (
        <DiscussionPitchStageModal
          board={board}
          posts={posts}
          pitchState={effectivePitchState}
          pitchVotes={pitchVotes}
          pitchContributions={pitchContributions}
          isHostView={isHostView}
          onUpdatePitchState={handleUpdatePitchState}
          onSubmitVote={handleSubmitPitchVote}
          onSubmitContrib={handleSubmitPitchContrib}
          onClose={() => setPitchStageOpen(false)}
        />
      )}
    </div>
  );
};

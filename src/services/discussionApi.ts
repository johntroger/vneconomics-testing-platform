import {
  apiRequestDetailed,
  getOrCreateDeviceToken,
  pingPhpApi,
} from './apiClient';
import {
  publishRealtimeSignal,
  subscribeRealtimeSignal,
} from './firebaseRealtime';
import {
  RUBRIC_DISCUSSION_PITCH,
  type CreateDiscussionBoardInput,
  type CreateDiscussionPostInput,
  type DiscussionBoard,
  type DiscussionBoardListItem,
  type DiscussionBoardSnapshot,
  type DiscussionColumn,
  type DiscussionComment,
  type DiscussionConnection,
  type DiscussionGroupMember,
  type DiscussionPitchContribRecord,
  type DiscussionPitchQuestionItem,
  type DiscussionPitchState,
  type DiscussionPitchVoteRecord,
  type DiscussionPost,
  type DiscussionRewardEntry,
  type SavedDiscussionRubric,
  type UpdateDiscussionBoardInput,
  type UpdateDiscussionPostInput,
} from '../types/discussion';
import type { PeerCriterion } from '../utils/peerReviewEngine';

const LOCAL_BOARDS_KEY = 'vne_discussion_boards_demo_v1';
const DISCUSSION_HOST_KEYS_STORAGE = 'vne_discussion_host_keys_v1';
const DISCUSSION_MY_POSTS_KEY = 'vne_discussion_my_posts_v1';
const DISCUSSION_SYNC_CHANNEL = 'vne_discussion_sync_channel';
const STUDENT_PROFILE_KEY = 'vne_discussion_student_profile_v1';

interface LocalDiscussionRecord {
  board: DiscussionBoard;
  hostKey: string;
  posts: (DiscussionPost & { rawDeviceToken?: string; rawAuthorName?: string; rawStudentCode?: string })[];
  pitchVotes?: DiscussionPitchVoteRecord[];
  pitchContributions?: DiscussionPitchContribRecord[];
}

export function createDefaultPitchState(): DiscussionPitchState {
  return {
    activeColumnId: '',
    phase: 'IDLE',
    rubricPreset: 'DISCUSSION_PITCH',
    rubric: RUBRIC_DISCUSSION_PITCH.map((r) => ({ ...r })),
    teacherWeight: 70,
    outlierTrim: true,
    enableInternalContrib: true,
    audienceBonusPoints: 0.25,
    timerSeconds: 180,
    timerStartedAt: null,
    completedColumnIds: [],
    teacherScoresByColumn: {},
  };
}

export interface SavedDiscussionStudentProfile {
  authorName: string;
  studentCode: string;
  groupName: string;
}

let phpAvailableCache: boolean | null = null;
let cachedMyDeviceHash = '';

export async function initMyDiscussionDeviceHash(): Promise<string> {
  if (cachedMyDeviceHash) return cachedMyDeviceHash;
  const dt = getOrCreateDeviceToken();
  try {
    if (typeof crypto !== 'undefined' && crypto.subtle) {
      const data = new TextEncoder().encode(`vne_disc_dt|${dt}`);
      const digest = await crypto.subtle.digest('SHA-256', data);
      const hex = Array.from(new Uint8Array(digest))
        .map((b) => b.toString(16).padStart(2, '0'))
        .join('');
      cachedMyDeviceHash = hex.slice(0, 12);
      return cachedMyDeviceHash;
    }
  } catch {
    // Fallback hash below
  }
  let h = 2166136261;
  for (let i = 0; i < dt.length; i++) {
    h ^= dt.charCodeAt(i);
    h = Math.imul(h, 16777619);
  }
  cachedMyDeviceHash = `fb_${(h >>> 0).toString(16).padStart(8, '0')}`;
  return cachedMyDeviceHash;
}

export function getCachedMyDeviceHash(): string {
  return cachedMyDeviceHash;
}

async function isPhpDiscussionAvailable(): Promise<boolean> {
  if (phpAvailableCache !== null) return phpAvailableCache;
  phpAvailableCache = await pingPhpApi();
  return phpAvailableCache;
}

export function getSavedDiscussionStudentProfile(): SavedDiscussionStudentProfile {
  try {
    const raw = localStorage.getItem(STUDENT_PROFILE_KEY);
    if (!raw) return { authorName: '', studentCode: '', groupName: '' };
    const parsed = JSON.parse(raw) as Partial<SavedDiscussionStudentProfile>;
    return {
      authorName: typeof parsed.authorName === 'string' ? parsed.authorName : '',
      studentCode: typeof parsed.studentCode === 'string' ? parsed.studentCode : '',
      groupName: typeof parsed.groupName === 'string' ? parsed.groupName : '',
    };
  } catch {
    return { authorName: '', studentCode: '', groupName: '' };
  }
}

export function saveDiscussionStudentProfile(profile: SavedDiscussionStudentProfile): void {
  try {
    localStorage.setItem(STUDENT_PROFILE_KEY, JSON.stringify(profile));
  } catch {
    // Ignore storage error
  }
}

export function getSavedDiscussionHostKeys(): Record<string, string> {
  try {
    const raw = localStorage.getItem(DISCUSSION_HOST_KEYS_STORAGE);
    return raw ? (JSON.parse(raw) as Record<string, string>) : {};
  } catch {
    return {};
  }
}

export function getSavedDiscussionHostKey(boardId: string): string {
  return getSavedDiscussionHostKeys()[boardId] ?? '';
}

export function saveDiscussionHostKey(boardId: string, hostKey: string): void {
  if (!boardId || !hostKey) return;
  try {
    const map = getSavedDiscussionHostKeys();
    map[boardId] = hostKey;
    localStorage.setItem(DISCUSSION_HOST_KEYS_STORAGE, JSON.stringify(map));
  } catch {
    // Ignore storage error
  }
}

export function rememberMyCreatedPostId(postId: string): void {
  if (!postId) return;
  try {
    const raw = localStorage.getItem(DISCUSSION_MY_POSTS_KEY);
    const list = raw ? (JSON.parse(raw) as string[]) : [];
    if (!list.includes(postId)) {
      list.push(postId);
      localStorage.setItem(DISCUSSION_MY_POSTS_KEY, JSON.stringify(list.slice(-300)));
    }
  } catch {
    // Ignore
  }
}

export function isMyRememberedPostId(postId: string): boolean {
  try {
    const raw = localStorage.getItem(DISCUSSION_MY_POSTS_KEY);
    if (!raw) return false;
    const list = JSON.parse(raw) as string[];
    return Array.isArray(list) && list.includes(postId);
  } catch {
    return false;
  }
}

function broadcastDiscussionUpdate(boardId: string, boardPin?: string): void {
  try {
    const ch = new BroadcastChannel(DISCUSSION_SYNC_CHANNEL);
    ch.postMessage({ type: 'DISCUSSION_UPDATED', boardId, boardPin, at: Date.now() });
    ch.close();
  } catch {
    // Ignore if unsupported
  }
  const channel = boardPin ? `disc_${boardPin.toUpperCase()}` : `disc_${boardId}`;
  void publishRealtimeSignal(channel, 'DISCUSSION');
}

export function subscribeDiscussionUpdates(
  onUpdate: (boardId: string, boardPin?: string) => void,
): () => void {
  let ch: BroadcastChannel | null = null;
  try {
    ch = new BroadcastChannel(DISCUSSION_SYNC_CHANNEL);
    ch.onmessage = (ev) => {
      if (ev.data?.type === 'DISCUSSION_UPDATED' && typeof ev.data.boardId === 'string') {
        onUpdate(
          ev.data.boardId,
          typeof ev.data.boardPin === 'string' ? ev.data.boardPin : undefined,
        );
      }
    };
  } catch {
    ch = null;
  }
  const onStorage = (e: StorageEvent) => {
    if (e.key === LOCAL_BOARDS_KEY) {
      onUpdate('*');
    }
  };
  window.addEventListener('storage', onStorage);
  return () => {
    window.removeEventListener('storage', onStorage);
    try {
      ch?.close();
    } catch {
      // Ignore
    }
  };
}

export function subscribeDiscussionRealtime(
  boardPin: string,
  onSignal: () => void,
): () => void {
  return subscribeRealtimeSignal(`disc_${boardPin.toUpperCase()}`, onSignal);
}

// ------------------------------------------------------------------
// Local fallback storage (for Vite offline / local preview without PHP)
// ------------------------------------------------------------------
function seedDemoLocalBoards(): LocalDiscussionRecord[] {
  const now = new Date().toISOString();
  const demoBoardId = 'disc_demo_eco101';
  const demoHostKey = 'demo_host_key_vne2026';
  saveDiscussionHostKey(demoBoardId, demoHostKey);
  return [
    {
      hostKey: demoHostKey,
      board: {
        id: demoBoardId,
        ownerId: 'SYSTEM_DEMO',
        classId: '',
        title: 'Thảo luận Nhóm: Tác động của Thuế Carbon tới Xuất khẩu Việt Nam',
        description:
          'Mỗi nhóm phân tích cơ hội, thách thức và đề xuất giải pháp thích ứng cơ chế CBAM cho doanh nghiệp Việt Nam. Có thể gõ công thức như $\\Delta CS + \\Delta PS$ nếu cần minh họa phúc lợi ròng.',
        boardPin: '686868',
        layoutMode: 'SHELF',
        wallpaperId: 'cork-warm',
        columns: [
          { id: 'col_g1', title: 'Nhóm 1 — Ngành Thép & Xi măng', color: 'indigo' },
          { id: 'col_g2', title: 'Nhóm 2 — Dệt may & Da giày', color: 'emerald' },
          { id: 'col_g3', title: 'Nhóm 3 — Nông sản & Thủy sản', color: 'amber' },
          { id: 'col_g4', title: 'Nhóm 4 — Giải pháp Chính sách', color: 'rose' },
        ],
        connections: [
          {
            id: 'conn_demo_1',
            fromPostId: 'dpost_demo_1',
            toPostId: 'dpost_demo_3',
            label: 'Thúc đẩy chuyển đổi xanh',
          },
        ],
        isLocked: false,
        requireApproval: false,
        hideAuthors: false,
        requireStudentCode: false,
        allowComments: true,
        allowReactions: true,
        stateVersion: 3,
        status: 'ACTIVE',
        pendingCount: 0,
        createdAt: now,
        updatedAt: now,
      },
      posts: [
        {
          id: 'dpost_demo_1',
          boardId: demoBoardId,
          columnId: 'col_g1',
          authorName: 'Nguyễn Minh Anh',
          studentCode: '22000101',
          groupName: 'Nhóm 1',
          authorHash: 'demo_h1',
          title: 'Áp lực chi phí chứng chỉ CBAM giai đoạn 2026–2030',
          content:
            'Doanh nghiệp thép lò cao truyền thống sẽ chịu chi phí phát thải trực tiếp lớn, làm dịch chuyển đường cung sang trái $S_1 \\to S_2$ tại thị trường EU nếu không chuyển sang lò điện hồ quang.',
          cardColor: 'amber',
          mediaKind: 'NONE',
          mediaImage: null,
          linkUrl: null,
          linkLabel: '',
          posX: 60,
          posY: 70,
          isPinned: true,
          approvalStatus: 'APPROVED',
          teacherScore: 9.5,
          teacherStars: 5,
          teacherFeedback: 'Vận dụng mô hình cung cầu và thực tiễn ngành thép rất sắc bén!',
          likeCount: 6,
          likeHashes: ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
          comments: [
            {
              id: 'dcmt_demo_1',
              postId: 'dpost_demo_1',
              authorName: 'Trần Quốc Bảo',
              studentCode: '22000108',
              groupName: 'Nhóm 4',
              authorHash: 'demo_h2',
              isHost: false,
              content: 'Nhóm 1 cho hỏi chi phí đầu tư lò điện EAF ước tính hoàn vốn trong bao lâu?',
              createdAt: now,
            },
          ],
          createdAt: now,
          updatedAt: now,
        },
        {
          id: 'dpost_demo_2',
          boardId: demoBoardId,
          columnId: 'col_g2',
          authorName: 'Lê Thảo Vy',
          studentCode: '22000115',
          groupName: 'Nhóm 2',
          authorHash: 'demo_h3',
          title: 'Tận dụng điện mặt trời mái nhà khu công nghiệp',
          content:
            'Các nhà máy dệt nhuộm chuyển sang sinh khối (biomass) và điện áp mái giúp đạt chứng chỉ xanh LEED, giữ đơn hàng từ các nhãn hàng Bắc Âu.',
          cardColor: 'emerald',
          mediaKind: 'NONE',
          mediaImage: null,
          linkUrl: null,
          linkLabel: '',
          posX: 400,
          posY: 90,
          isPinned: false,
          approvalStatus: 'APPROVED',
          teacherScore: 9.0,
          teacherStars: 4,
          teacherFeedback: '',
          likeCount: 4,
          likeHashes: ['h1', 'h2', 'h3', 'h4'],
          comments: [],
          createdAt: now,
          updatedAt: now,
        },
        {
          id: 'dpost_demo_3',
          boardId: demoBoardId,
          columnId: 'col_g4',
          authorName: 'Phạm Hoàng Nam',
          studentCode: '22000129',
          groupName: 'Nhóm 4',
          authorHash: 'demo_h4',
          title: 'Sàn giao dịch tín chỉ Carbon nội địa & Tín dụng xanh',
          content:
            'Nhà nước cần vận hành sàn tín chỉ carbon tự nguyện song song ưu đãi lãi suất tín dụng xanh để giảm chi phí cận biên $MC$ cho doanh nghiệp vừa và nhỏ.',
          cardColor: 'sky',
          mediaKind: 'NONE',
          mediaImage: null,
          linkUrl: null,
          linkLabel: '',
          posX: 740,
          posY: 120,
          isPinned: false,
          approvalStatus: 'APPROVED',
          teacherScore: null,
          teacherStars: 0,
          teacherFeedback: '',
          likeCount: 5,
          likeHashes: ['h1', 'h2', 'h3', 'h4', 'h5'],
          comments: [],
          createdAt: now,
          updatedAt: now,
        },
      ],
    },
  ];
}

function readLocalBoards(): LocalDiscussionRecord[] {
  try {
    const raw = localStorage.getItem(LOCAL_BOARDS_KEY);
    if (!raw) {
      const seeded = seedDemoLocalBoards();
      localStorage.setItem(LOCAL_BOARDS_KEY, JSON.stringify(seeded));
      return seeded;
    }
    const parsed = JSON.parse(raw) as LocalDiscussionRecord[];
    return Array.isArray(parsed) ? parsed : [];
  } catch {
    return seedDemoLocalBoards();
  }
}

function writeLocalBoards(records: LocalDiscussionRecord[]): void {
  try {
    localStorage.setItem(LOCAL_BOARDS_KEY, JSON.stringify(records));
  } catch {
    // Ignore quota errors
  }
}

function formatLocalSnapshot(
  rec: LocalDiscussionRecord,
  isHostView: boolean,
): DiscussionBoardSnapshot {
  const hideAuthors = rec.board.hideAuthors && !isHostView;
  const visiblePosts = rec.posts
    .filter((p) => isHostView || p.approvalStatus === 'APPROVED')
    .map((p) => ({
      ...p,
      authorName: hideAuthors
        ? p.groupName
          ? `Thành viên ${p.groupName}`
          : 'Sinh viên ẩn danh'
        : p.rawAuthorName || p.authorName,
      studentCode: isHostView ? p.rawStudentCode || p.studentCode || '' : '',
      comments: p.comments.map((c) => ({
        ...c,
        authorName:
          hideAuthors && !c.isHost
            ? c.groupName
              ? `Thành viên ${c.groupName}`
              : 'Sinh viên ẩn danh'
            : c.authorName,
        studentCode: isHostView ? c.studentCode || '' : '',
      })),
    }));
  const pendingCount = rec.posts.filter((p) => p.approvalStatus === 'PENDING').length;
  const rawPitch = rec.board.pitchState ?? createDefaultPitchState();
  const isRevealed = rawPitch.phase === 'REVEALED';
  const allVotes = rec.pitchVotes ?? [];
  const allContribs = rec.pitchContributions ?? [];

  const voteCounts: Record<string, number> = {};
  const questionsByCol: Record<string, DiscussionPitchQuestionItem[]> = {};
  for (const v of allVotes) {
    voteCounts[v.columnId] = (voteCounts[v.columnId] ?? 0) + 1;
    if (v.questionText?.trim()) {
      if (!questionsByCol[v.columnId]) questionsByCol[v.columnId] = [];
      questionsByCol[v.columnId].push({
        id: v.id,
        columnId: v.columnId,
        voterName: hideAuthors ? 'Sinh viên lớp' : v.voterName,
        voterCode: isHostView ? v.voterCode : '',
        questionText: v.questionText.trim(),
        createdAt: v.createdAt,
      });
    }
  }

  return {
    ok: true,
    isHostView,
    board: {
      ...rec.board,
      pitchState:
        isHostView || isRevealed
          ? rawPitch
          : { ...rawPitch, teacherScoresByColumn: {} },
      pitchVoteCounts: voteCounts,
      pitchQuestionsByColumn: questionsByCol,
      pendingCount,
    },
    posts: visiblePosts,
    pitchVotes: isHostView || isRevealed ? allVotes : [],
    pitchContributions: isHostView ? allContribs : [],
  };
}

function hostHeaders(boardId?: string): Record<string, string> {
  const hk = boardId ? getSavedDiscussionHostKey(boardId) : '';
  return hk ? { 'X-Discussion-Host-Key': hk } : {};
}

// ------------------------------------------------------------------
// Public API client methods
// ------------------------------------------------------------------
export async function listDiscussionBoards(): Promise<DiscussionBoardListItem[]> {
  await initMyDiscussionDeviceHash();
  const hostKeys = getSavedDiscussionHostKeys();
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<{ ok: boolean; boards: DiscussionBoardListItem[] }>(
      '/api/discussion.php?action=list_boards',
      {
        method: 'POST',
        body: JSON.stringify({ hostKeys }),
      },
    );
    if (res.ok && res.data?.boards) {
      return res.data.boards;
    }
  }
  return readLocalBoards().map((r) => ({
    id: r.board.id,
    classId: r.board.classId,
    title: r.board.title,
    description: r.board.description,
    boardPin: r.board.boardPin,
    layoutMode: r.board.layoutMode,
    wallpaperId: r.board.wallpaperId,
    isLocked: r.board.isLocked,
    requireApproval: r.board.requireApproval,
    hideAuthors: r.board.hideAuthors,
    postCount: r.posts.filter((p) => p.approvalStatus === 'APPROVED').length,
    pendingCount: r.posts.filter((p) => p.approvalStatus === 'PENDING').length,
    createdAt: r.board.createdAt,
    updatedAt: r.board.updatedAt,
  }));
}

export async function createDiscussionBoard(
  input: CreateDiscussionBoardInput,
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  await initMyDiscussionDeviceHash();
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=create_board',
      {
        method: 'POST',
        body: JSON.stringify(input),
      },
    );
    if (res.ok && res.data?.board) {
      if (res.data.hostKey) {
        saveDiscussionHostKey(res.data.board.id, res.data.hostKey);
      }
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể tạo bảng thảo luận.' };
  }

  const records = readLocalBoards();
  const now = new Date().toISOString();
  const id = `disc_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`;
  const pin = String(Math.floor(100000 + Math.random() * 900000));
  const hostKey = `hk_${Math.random().toString(36).slice(2, 14)}`;
  saveDiscussionHostKey(id, hostKey);

  const cols: DiscussionColumn[] =
    input.columns && input.columns.length > 0
      ? input.columns
      : [
          { id: 'col_1', title: 'Nhóm 1', color: 'indigo' },
          { id: 'col_2', title: 'Nhóm 2', color: 'emerald' },
          { id: 'col_3', title: 'Nhóm 3', color: 'amber' },
          { id: 'col_4', title: 'Nhóm 4', color: 'rose' },
        ];

  const rec: LocalDiscussionRecord = {
    hostKey,
    board: {
      id,
      ownerId: 'LOCAL_DEMO',
      classId: input.classId ?? '',
      title: input.title.trim() || 'Bảng thảo luận mới',
      description: input.description?.trim() ?? '',
      boardPin: pin,
      layoutMode: input.layoutMode ?? 'SHELF',
      wallpaperId: input.wallpaperId ?? 'cork-warm',
      columns: cols,
      connections: [],
      isLocked: false,
      requireApproval: Boolean(input.requireApproval),
      hideAuthors: Boolean(input.hideAuthors),
      requireStudentCode: Boolean(input.requireStudentCode),
      allowComments: input.allowComments !== false,
      allowReactions: input.allowReactions !== false,
      stateVersion: 1,
      status: 'ACTIVE',
      pendingCount: 0,
      createdAt: now,
      updatedAt: now,
    },
    posts: [],
  };
  records.unshift(rec);
  writeLocalBoards(records);
  broadcastDiscussionUpdate(id, pin);
  return { ok: true, snapshot: formatLocalSnapshot(rec, true) };
}

export async function fetchDiscussionBoardByPin(
  pin: string,
  options: { preferHost?: boolean; boardIdHint?: string; sinceVersion?: number } = {},
): Promise<{
  ok: boolean;
  unchanged?: boolean;
  snapshot?: DiscussionBoardSnapshot;
  error?: string;
}> {
  await initMyDiscussionDeviceHash();
  const cleanPin = pin.trim().toUpperCase();
  if (!cleanPin) return { ok: false, error: 'Mã PIN trống.' };

  if (await isPhpDiscussionAvailable()) {
    const savedKeys = getSavedDiscussionHostKeys();
    const hintKey = options.boardIdHint ? savedKeys[options.boardIdHint] : '';
    const hasAdminToken = Boolean(
      typeof window !== 'undefined' && sessionStorage.getItem('vne_admin_bearer_token'),
    );

    if (options.preferHost && (hasAdminToken || hintKey)) {
      const qs = new URLSearchParams({ action: 'host_board', pin: cleanPin });
      if (options.sinceVersion) qs.set('sinceVersion', String(options.sinceVersion));
      const hostRes = await apiRequestDetailed<
        DiscussionBoardSnapshot & { unchanged?: boolean; stateVersion?: number }
      >(`/api/discussion.php?${qs.toString()}`, {
        method: 'GET',
        headers: hintKey ? { 'X-Discussion-Host-Key': hintKey } : {},
      });
      if (hostRes.ok && hostRes.data) {
        if (hostRes.data.unchanged) {
          return { ok: true, unchanged: true };
        }
        return { ok: true, snapshot: hostRes.data };
      }
    }

    const qs = new URLSearchParams({ action: 'live_board', pin: cleanPin });
    if (options.sinceVersion) qs.set('sinceVersion', String(options.sinceVersion));
    const pubRes = await apiRequestDetailed<
      DiscussionBoardSnapshot & { unchanged?: boolean; stateVersion?: number }
    >(`/api/discussion.php?${qs.toString()}`);

    if (pubRes.ok && pubRes.data) {
      if (pubRes.data.unchanged) {
        return { ok: true, unchanged: true };
      }
      // Upgrade to host view automatically if we discover we hold the hostKey for this boardId!
      const discoveredKey = savedKeys[pubRes.data.board.id];
      if ((discoveredKey || hasAdminToken) && !options.sinceVersion) {
        const upRes = await apiRequestDetailed<DiscussionBoardSnapshot>(
          `/api/discussion.php?action=host_board&id=${encodeURIComponent(pubRes.data.board.id)}`,
          {
            method: 'GET',
            headers: discoveredKey ? { 'X-Discussion-Host-Key': discoveredKey } : {},
          },
        );
        if (upRes.ok && upRes.data?.board) {
          return { ok: true, snapshot: upRes.data };
        }
      }
      return { ok: true, snapshot: pubRes.data };
    }
    return { ok: false, error: pubRes.error || 'Không tìm thấy bảng thảo luận với mã PIN này.' };
  }

  const records = readLocalBoards();
  const found = records.find((r) => r.board.boardPin.toUpperCase() === cleanPin);
  if (!found) {
    return { ok: false, error: 'Không tìm thấy bảng thảo luận với mã PIN này.' };
  }
  const hasHost =
    Boolean(getSavedDiscussionHostKey(found.board.id)) ||
    Boolean(sessionStorage.getItem('vne_admin_bearer_token'));
  if (options.sinceVersion && found.board.stateVersion === options.sinceVersion) {
    return { ok: true, unchanged: true };
  }
  return { ok: true, snapshot: formatLocalSnapshot(found, hasHost) };
}

export async function fetchHostDiscussionBoard(
  boardId: string,
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  await initMyDiscussionDeviceHash();
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      `/api/discussion.php?action=host_board&id=${encodeURIComponent(boardId)}`,
      {
        method: 'GET',
        headers: hostHeaders(boardId),
      },
    );
    if (res.ok && res.data?.board) {
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không tải được bảng quản trị.' };
  }
  const found = readLocalBoards().find((r) => r.board.id === boardId);
  if (!found) return { ok: false, error: 'Không tìm thấy bảng thảo luận.' };
  return { ok: true, snapshot: formatLocalSnapshot(found, true) };
}

export async function updateDiscussionBoard(
  input: UpdateDiscussionBoardInput,
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=update_board',
      {
        method: 'POST',
        headers: hostHeaders(input.id),
        body: JSON.stringify({ ...input, hostKey: getSavedDiscussionHostKey(input.id) }),
      },
    );
    if (res.ok && res.data?.board) {
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể lưu cấu hình bảng.' };
  }

  const records = readLocalBoards();
  const idx = records.findIndex((r) => r.board.id === input.id);
  if (idx < 0) return { ok: false, error: 'Không tìm thấy bảng.' };
  const cur = records[idx];
  cur.board = {
    ...cur.board,
    ...(input.title !== undefined ? { title: input.title } : {}),
    ...(input.description !== undefined ? { description: input.description } : {}),
    ...(input.classId !== undefined ? { classId: input.classId } : {}),
    ...(input.layoutMode !== undefined ? { layoutMode: input.layoutMode } : {}),
    ...(input.wallpaperId !== undefined ? { wallpaperId: input.wallpaperId } : {}),
    ...(input.columns !== undefined ? { columns: input.columns } : {}),
    ...(input.connections !== undefined ? { connections: input.connections } : {}),
    ...(input.isLocked !== undefined ? { isLocked: input.isLocked } : {}),
    ...(input.requireApproval !== undefined ? { requireApproval: input.requireApproval } : {}),
    ...(input.hideAuthors !== undefined ? { hideAuthors: input.hideAuthors } : {}),
    ...(input.requireStudentCode !== undefined
      ? { requireStudentCode: input.requireStudentCode }
      : {}),
    ...(input.allowComments !== undefined ? { allowComments: input.allowComments } : {}),
    ...(input.allowReactions !== undefined ? { allowReactions: input.allowReactions } : {}),
    stateVersion: cur.board.stateVersion + 1,
    updatedAt: new Date().toISOString(),
  };
  writeLocalBoards(records);
  broadcastDiscussionUpdate(cur.board.id, cur.board.boardPin);
  return { ok: true, snapshot: formatLocalSnapshot(cur, true) };
}

export async function deleteDiscussionBoard(boardId: string): Promise<{ ok: boolean; error?: string }> {
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<{ ok: boolean }>(
      '/api/discussion.php?action=delete_board',
      {
        method: 'POST',
        headers: hostHeaders(boardId),
        body: JSON.stringify({ id: boardId, hostKey: getSavedDiscussionHostKey(boardId) }),
      },
    );
    if (res.ok) {
      broadcastDiscussionUpdate(boardId);
      return { ok: true };
    }
    return { ok: false, error: res.error || 'Không thể xóa bảng.' };
  }
  const records = readLocalBoards().filter((r) => r.board.id !== boardId);
  writeLocalBoards(records);
  broadcastDiscussionUpdate(boardId);
  return { ok: true };
}

export async function createDiscussionPost(
  input: CreateDiscussionPostInput,
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  const myHash = await initMyDiscussionDeviceHash();
  const deviceToken = getOrCreateDeviceToken();

  if (await isPhpDiscussionAvailable()) {
    const bId = input.boardId ?? '';
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=create_post',
      {
        method: 'POST',
        headers: hostHeaders(bId),
        body: JSON.stringify({
          ...input,
          deviceToken,
          hostKey: bId ? getSavedDiscussionHostKey(bId) : '',
        }),
      },
    );
    if (res.ok && res.data?.board) {
      if (res.data.createdPostId) {
        rememberMyCreatedPostId(res.data.createdPostId);
      }
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể đăng thẻ ý kiến.' };
  }

  const records = readLocalBoards();
  const rec = records.find(
    (r) =>
      (input.boardId && r.board.id === input.boardId) ||
      (input.boardPin && r.board.boardPin.toUpperCase() === input.boardPin.toUpperCase()),
  );
  if (!rec) return { ok: false, error: 'Không tìm thấy bảng thảo luận.' };

  const isHost =
    Boolean(getSavedDiscussionHostKey(rec.board.id)) ||
    Boolean(sessionStorage.getItem('vne_admin_bearer_token'));
  if (!isHost && rec.board.isLocked) {
    return { ok: false, error: 'Bảng thảo luận đang khóa.' };
  }
  if (!isHost && rec.board.requireStudentCode && !input.studentCode?.trim()) {
    return { ok: false, error: 'Bảng này yêu cầu nhập MSSV khi đăng ý kiến.' };
  }

  const now = new Date().toISOString();
  const postId = `dpost_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 6)}`;
  const approvalStatus = isHost || !rec.board.requireApproval ? 'APPROVED' : 'PENDING';
  const colId = input.columnId || rec.board.columns[0]?.id || 'col_1';

  rec.posts.unshift({
    id: postId,
    boardId: rec.board.id,
    columnId: colId,
    authorName: input.authorName.trim() || (isHost ? 'Giảng viên' : 'Sinh viên'),
    rawAuthorName: input.authorName.trim() || (isHost ? 'Giảng viên' : 'Sinh viên'),
    studentCode: (input.studentCode ?? '').trim().toUpperCase(),
    rawStudentCode: (input.studentCode ?? '').trim().toUpperCase(),
    groupName: (input.groupName ?? '').trim(),
    authorHash: myHash,
    rawDeviceToken: deviceToken,
    title: (input.title ?? '').trim(),
    content: (input.content ?? '').trim(),
    cardColor: input.cardColor ?? 'white',
    mediaKind: input.mediaKind ?? 'NONE',
    mediaImage: input.mediaImage ?? null,
    linkUrl: input.linkUrl ?? null,
    linkLabel: (input.linkLabel ?? '').trim(),
    posX: input.posX ?? Math.round(60 + Math.random() * 480),
    posY: input.posY ?? Math.round(60 + Math.random() * 280),
    isPinned: false,
    approvalStatus,
    teacherScore: null,
    teacherStars: 0,
    teacherFeedback: '',
    likeCount: 0,
    likeHashes: [],
    comments: [],
    createdAt: now,
    updatedAt: now,
  });
  rec.board.stateVersion += 1;
  rec.board.updatedAt = now;
  rememberMyCreatedPostId(postId);
  writeLocalBoards(records);
  broadcastDiscussionUpdate(rec.board.id, rec.board.boardPin);
  const snap = formatLocalSnapshot(rec, isHost);
  snap.createdPostId = postId;
  snap.approvalStatus = approvalStatus;
  return { ok: true, snapshot: snap };
}

export async function updateDiscussionPost(
  boardId: string,
  input: UpdateDiscussionPostInput,
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  const deviceToken = getOrCreateDeviceToken();
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=update_post',
      {
        method: 'POST',
        headers: hostHeaders(boardId),
        body: JSON.stringify({
          ...input,
          deviceToken,
          hostKey: getSavedDiscussionHostKey(boardId),
        }),
      },
    );
    if (res.ok && res.data?.board) {
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể cập nhật thẻ.' };
  }

  const records = readLocalBoards();
  const rec = records.find((r) => r.board.id === boardId);
  if (!rec) return { ok: false, error: 'Không tìm thấy bảng.' };
  const post = rec.posts.find((p) => p.id === input.postId);
  if (!post) return { ok: false, error: 'Không tìm thấy thẻ.' };

  if (input.title !== undefined) post.title = input.title;
  if (input.content !== undefined) post.content = input.content;
  if (input.cardColor !== undefined) post.cardColor = input.cardColor;
  if (input.columnId !== undefined) post.columnId = input.columnId;
  if (input.groupName !== undefined) post.groupName = input.groupName;
  if (input.isPinned !== undefined) post.isPinned = input.isPinned;
  if (input.approvalStatus !== undefined) post.approvalStatus = input.approvalStatus;
  if (input.teacherScore !== undefined) post.teacherScore = input.teacherScore;
  if (input.teacherStars !== undefined) post.teacherStars = input.teacherStars;
  if (input.teacherFeedback !== undefined) post.teacherFeedback = input.teacherFeedback;
  post.updatedAt = new Date().toISOString();

  rec.posts.sort((a, b) => Number(b.isPinned) - Number(a.isPinned));
  rec.board.stateVersion += 1;
  rec.board.updatedAt = post.updatedAt;
  writeLocalBoards(records);
  broadcastDiscussionUpdate(rec.board.id, rec.board.boardPin);
  return { ok: true, snapshot: formatLocalSnapshot(rec, true) };
}

export async function moveDiscussionPostCanvas(
  boardId: string,
  postId: string,
  posX: number,
  posY: number,
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=move_post_canvas',
      {
        method: 'POST',
        headers: hostHeaders(boardId),
        body: JSON.stringify({
          postId,
          posX,
          posY,
          hostKey: getSavedDiscussionHostKey(boardId),
        }),
      },
    );
    if (res.ok && res.data?.board) {
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể lưu vị trí thẻ.' };
  }

  const records = readLocalBoards();
  const rec = records.find((r) => r.board.id === boardId);
  if (!rec) return { ok: false, error: 'Không tìm thấy bảng.' };
  const post = rec.posts.find((p) => p.id === postId);
  if (!post) return { ok: false, error: 'Không tìm thấy thẻ.' };
  post.posX = Math.round(posX);
  post.posY = Math.round(posY);
  rec.board.stateVersion += 1;
  writeLocalBoards(records);
  broadcastDiscussionUpdate(rec.board.id, rec.board.boardPin);
  const isHost = Boolean(getSavedDiscussionHostKey(boardId));
  return { ok: true, snapshot: formatLocalSnapshot(rec, isHost) };
}

export async function connectDiscussionPosts(
  boardId: string,
  params: { fromPostId?: string; toPostId?: string; label?: string; removeConnectionId?: string },
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=connect_posts',
      {
        method: 'POST',
        headers: hostHeaders(boardId),
        body: JSON.stringify({
          boardId,
          ...params,
          hostKey: getSavedDiscussionHostKey(boardId),
        }),
      },
    );
    if (res.ok && res.data?.board) {
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể cập nhật mũi tên nối ý tưởng.' };
  }

  const records = readLocalBoards();
  const rec = records.find((r) => r.board.id === boardId);
  if (!rec) return { ok: false, error: 'Không tìm thấy bảng.' };
  if (params.removeConnectionId) {
    rec.board.connections = rec.board.connections.filter((c) => c.id !== params.removeConnectionId);
  } else if (params.fromPostId && params.toPostId && params.fromPostId !== params.toPostId) {
    const exists = rec.board.connections.some(
      (c) => c.fromPostId === params.fromPostId && c.toPostId === params.toPostId,
    );
    if (!exists) {
      const nextConn: DiscussionConnection = {
        id: `conn_${Date.now().toString(36)}`,
        fromPostId: params.fromPostId,
        toPostId: params.toPostId,
        label: params.label ?? '',
      };
      rec.board.connections.push(nextConn);
    }
  }
  rec.board.stateVersion += 1;
  writeLocalBoards(records);
  broadcastDiscussionUpdate(rec.board.id, rec.board.boardPin);
  const isHost = Boolean(getSavedDiscussionHostKey(boardId));
  return { ok: true, snapshot: formatLocalSnapshot(rec, isHost) };
}

export async function deleteDiscussionPost(
  boardId: string,
  postId: string,
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  const deviceToken = getOrCreateDeviceToken();
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=delete_post',
      {
        method: 'POST',
        headers: hostHeaders(boardId),
        body: JSON.stringify({
          postId,
          deviceToken,
          hostKey: getSavedDiscussionHostKey(boardId),
        }),
      },
    );
    if (res.ok && res.data?.board) {
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể xóa thẻ.' };
  }

  const records = readLocalBoards();
  const rec = records.find((r) => r.board.id === boardId);
  if (!rec) return { ok: false, error: 'Không tìm thấy bảng.' };
  rec.posts = rec.posts.filter((p) => p.id !== postId);
  rec.board.connections = rec.board.connections.filter(
    (c) => c.fromPostId !== postId && c.toPostId !== postId,
  );
  rec.board.stateVersion += 1;
  writeLocalBoards(records);
  broadcastDiscussionUpdate(rec.board.id, rec.board.boardPin);
  const isHost = Boolean(getSavedDiscussionHostKey(boardId));
  return { ok: true, snapshot: formatLocalSnapshot(rec, isHost) };
}

export async function toggleDiscussionPostLike(
  boardId: string,
  postId: string,
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  const myHash = await initMyDiscussionDeviceHash();
  const deviceToken = getOrCreateDeviceToken();
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=toggle_like',
      {
        method: 'POST',
        headers: hostHeaders(boardId),
        body: JSON.stringify({
          postId,
          deviceToken,
          hostKey: getSavedDiscussionHostKey(boardId),
        }),
      },
    );
    if (res.ok && res.data?.board) {
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể thả tim thẻ này.' };
  }

  const records = readLocalBoards();
  const rec = records.find((r) => r.board.id === boardId);
  if (!rec) return { ok: false, error: 'Không tìm thấy bảng.' };
  const post = rec.posts.find((p) => p.id === postId);
  if (!post) return { ok: false, error: 'Không tìm thấy thẻ.' };
  const idx = post.likeHashes.indexOf(myHash);
  if (idx >= 0) {
    post.likeHashes.splice(idx, 1);
  } else {
    post.likeHashes.push(myHash);
  }
  post.likeCount = post.likeHashes.length;
  rec.board.stateVersion += 1;
  writeLocalBoards(records);
  broadcastDiscussionUpdate(rec.board.id, rec.board.boardPin);
  const isHost = Boolean(getSavedDiscussionHostKey(boardId));
  return { ok: true, snapshot: formatLocalSnapshot(rec, isHost) };
}

export async function addDiscussionComment(
  boardId: string,
  params: {
    postId: string;
    authorName: string;
    studentCode?: string;
    groupName?: string;
    content: string;
  },
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  const myHash = await initMyDiscussionDeviceHash();
  const deviceToken = getOrCreateDeviceToken();
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=add_comment',
      {
        method: 'POST',
        headers: hostHeaders(boardId),
        body: JSON.stringify({
          ...params,
          deviceToken,
          hostKey: getSavedDiscussionHostKey(boardId),
        }),
      },
    );
    if (res.ok && res.data?.board) {
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể gửi bình luận.' };
  }

  const records = readLocalBoards();
  const rec = records.find((r) => r.board.id === boardId);
  if (!rec) return { ok: false, error: 'Không tìm thấy bảng.' };
  const post = rec.posts.find((p) => p.id === params.postId);
  if (!post) return { ok: false, error: 'Không tìm thấy thẻ.' };
  const isHost = Boolean(getSavedDiscussionHostKey(boardId));
  const cmt: DiscussionComment = {
    id: `dcmt_${Date.now().toString(36)}`,
    postId: params.postId,
    authorName: params.authorName.trim() || (isHost ? 'Giảng viên' : 'Sinh viên'),
    studentCode: (params.studentCode ?? '').trim().toUpperCase(),
    groupName: (params.groupName ?? '').trim(),
    authorHash: myHash,
    isHost,
    content: params.content.trim(),
    createdAt: new Date().toISOString(),
  };
  post.comments.push(cmt);
  rec.board.stateVersion += 1;
  writeLocalBoards(records);
  broadcastDiscussionUpdate(rec.board.id, rec.board.boardPin);
  return { ok: true, snapshot: formatLocalSnapshot(rec, isHost) };
}

export async function deleteDiscussionComment(
  boardId: string,
  commentId: string,
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  const deviceToken = getOrCreateDeviceToken();
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=delete_comment',
      {
        method: 'POST',
        headers: hostHeaders(boardId),
        body: JSON.stringify({
          commentId,
          deviceToken,
          hostKey: getSavedDiscussionHostKey(boardId),
        }),
      },
    );
    if (res.ok && res.data?.board) {
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể xóa bình luận.' };
  }

  const records = readLocalBoards();
  const rec = records.find((r) => r.board.id === boardId);
  if (!rec) return { ok: false, error: 'Không tìm thấy bảng.' };
  rec.posts.forEach((p) => {
    p.comments = p.comments.filter((c) => c.id !== commentId);
  });
  rec.board.stateVersion += 1;
  writeLocalBoards(records);
  broadcastDiscussionUpdate(rec.board.id, rec.board.boardPin);
  const isHost = Boolean(getSavedDiscussionHostKey(boardId));
  return { ok: true, snapshot: formatLocalSnapshot(rec, isHost) };
}

export async function saveDiscussionColumnMembers(
  boardId: string,
  columnId: string,
  members: DiscussionGroupMember[],
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=save_column_members',
      {
        method: 'POST',
        headers: hostHeaders(boardId),
        body: JSON.stringify({
          boardId,
          columnId,
          members,
          hostKey: getSavedDiscussionHostKey(boardId),
        }),
      },
    );
    if (res.ok && res.data?.board) {
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể lưu danh sách thành viên nhóm.' };
  }

  const records = readLocalBoards();
  const rec = records.find((r) => r.board.id === boardId);
  if (!rec) return { ok: false, error: 'Không tìm thấy bảng.' };
  rec.board.columns = rec.board.columns.map((c) =>
    c.id === columnId ? { ...c, members } : c,
  );
  rec.board.stateVersion += 1;
  writeLocalBoards(records);
  broadcastDiscussionUpdate(rec.board.id, rec.board.boardPin);
  const isHost = Boolean(getSavedDiscussionHostKey(boardId));
  return { ok: true, snapshot: formatLocalSnapshot(rec, isHost) };
}

export async function updateDiscussionPitchState(
  boardId: string,
  pitchState: Partial<DiscussionPitchState>,
): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=update_pitch_state',
      {
        method: 'POST',
        headers: hostHeaders(boardId),
        body: JSON.stringify({
          boardId,
          pitchState,
          hostKey: getSavedDiscussionHostKey(boardId),
        }),
      },
    );
    if (res.ok && res.data?.board) {
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể cập nhật sân khấu thuyết trình.' };
  }

  const records = readLocalBoards();
  const rec = records.find((r) => r.board.id === boardId);
  if (!rec) return { ok: false, error: 'Không tìm thấy bảng.' };
  const current = rec.board.pitchState ?? createDefaultPitchState();
  rec.board.pitchState = { ...current, ...pitchState };
  rec.board.stateVersion += 1;
  writeLocalBoards(records);
  broadcastDiscussionUpdate(rec.board.id, rec.board.boardPin);
  return { ok: true, snapshot: formatLocalSnapshot(rec, true) };
}

export async function submitDiscussionPitchVote(params: {
  boardId: string;
  columnId: string;
  voterCode: string;
  voterName: string;
  scores: Record<string, number>;
  questionText?: string;
}): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  const deviceToken = getOrCreateDeviceToken();
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=submit_pitch_vote',
      {
        method: 'POST',
        headers: hostHeaders(params.boardId),
        body: JSON.stringify({
          ...params,
          deviceToken,
          hostKey: getSavedDiscussionHostKey(params.boardId),
        }),
      },
    );
    if (res.ok && res.data?.board) {
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể gửi phiếu chấm điểm.' };
  }

  const records = readLocalBoards();
  const rec = records.find((r) => r.board.id === params.boardId);
  if (!rec) return { ok: false, error: 'Không tìm thấy bảng.' };
  if (!rec.pitchVotes) rec.pitchVotes = [];
  const code = params.voterCode.trim().toUpperCase();
  const existing = rec.pitchVotes.find(
    (v) => v.columnId === params.columnId && v.voterCode === code,
  );
  const now = new Date().toISOString();
  if (existing) {
    existing.voterName = params.voterName.trim() || code;
    existing.scores = params.scores;
    existing.questionText = params.questionText?.trim() ?? '';
    existing.createdAt = now;
  } else {
    rec.pitchVotes.unshift({
      id: `dpv_${Date.now().toString(36)}`,
      columnId: params.columnId,
      voterCode: code,
      voterName: params.voterName.trim() || code,
      scores: params.scores,
      questionText: params.questionText?.trim() ?? '',
      createdAt: now,
    });
  }
  rec.board.stateVersion += 1;
  writeLocalBoards(records);
  broadcastDiscussionUpdate(rec.board.id, rec.board.boardPin);
  const isHost = Boolean(getSavedDiscussionHostKey(params.boardId));
  return { ok: true, snapshot: formatLocalSnapshot(rec, isHost) };
}

export async function submitDiscussionPitchContribution(params: {
  boardId: string;
  columnId: string;
  raterCode: string;
  allocations: Record<string, number>;
  note?: string;
}): Promise<{ ok: boolean; snapshot?: DiscussionBoardSnapshot; error?: string }> {
  const deviceToken = getOrCreateDeviceToken();
  if (await isPhpDiscussionAvailable()) {
    const res = await apiRequestDetailed<DiscussionBoardSnapshot>(
      '/api/discussion.php?action=submit_pitch_contrib',
      {
        method: 'POST',
        headers: hostHeaders(params.boardId),
        body: JSON.stringify({
          ...params,
          deviceToken,
          hostKey: getSavedDiscussionHostKey(params.boardId),
        }),
      },
    );
    if (res.ok && res.data?.board) {
      broadcastDiscussionUpdate(res.data.board.id, res.data.board.boardPin);
      return { ok: true, snapshot: res.data };
    }
    return { ok: false, error: res.error || 'Không thể lưu % đóng góp nội bộ.' };
  }

  const records = readLocalBoards();
  const rec = records.find((r) => r.board.id === params.boardId);
  if (!rec) return { ok: false, error: 'Không tìm thấy bảng.' };
  if (!rec.pitchContributions) rec.pitchContributions = [];
  const code = params.raterCode.trim().toUpperCase();
  const existing = rec.pitchContributions.find(
    (c) => c.columnId === params.columnId && c.raterCode === code,
  );
  const now = new Date().toISOString();
  if (existing) {
    existing.allocations = params.allocations;
    existing.note = params.note?.trim() ?? '';
    existing.createdAt = now;
  } else {
    rec.pitchContributions.unshift({
      id: `dpc_${Date.now().toString(36)}`,
      columnId: params.columnId,
      raterCode: code,
      allocations: params.allocations,
      note: params.note?.trim() ?? '',
      createdAt: now,
    });
  }
  rec.board.stateVersion += 1;
  writeLocalBoards(records);
  broadcastDiscussionUpdate(rec.board.id, rec.board.boardPin);
  const isHost = Boolean(getSavedDiscussionHostKey(params.boardId));
  return { ok: true, snapshot: formatLocalSnapshot(rec, isHost) };
}

export async function listSavedDiscussionRubrics(): Promise<SavedDiscussionRubric[]> {
  if (!(await isPhpDiscussionAvailable())) {
    return [];
  }
  const res = await apiRequestDetailed<{ ok: boolean; rubrics: SavedDiscussionRubric[] }>(
    '/api/discussion.php?action=list_rubrics',
  );
  if (res.ok && res.data?.rubrics) {
    return res.data.rubrics;
  }
  return [];
}

export async function saveDiscussionRubric(params: {
  id?: string;
  title: string;
  rubric: PeerCriterion[];
}): Promise<{ ok: boolean; rubricItem?: SavedDiscussionRubric; error?: string }> {
  if (!(await isPhpDiscussionAvailable())) {
    return {
      ok: false,
      error: 'Cần kết nối máy chủ để lưu Rubric vào tài khoản.',
    };
  }
  const res = await apiRequestDetailed<{ ok: boolean; rubricItem: SavedDiscussionRubric }>(
    '/api/discussion.php?action=save_rubric',
    {
      method: 'POST',
      body: JSON.stringify(params),
    },
  );
  if (res.ok && res.data?.rubricItem) {
    return { ok: true, rubricItem: res.data.rubricItem };
  }
  return { ok: false, error: res.error || 'Không thể lưu bộ Rubric.' };
}

export async function deleteSavedDiscussionRubric(
  id: string,
): Promise<{ ok: boolean; error?: string }> {
  if (!(await isPhpDiscussionAvailable())) {
    return { ok: false };
  }
  const res = await apiRequestDetailed<{ ok: boolean }>(
    '/api/discussion.php?action=delete_rubric',
    {
      method: 'POST',
      body: JSON.stringify({ id }),
    },
  );
  return { ok: res.ok, error: res.error };
}

export async function pushDiscussionRewardsToClassPoints(params: {
  boardId: string;
  classId: string;
  boardTitle: string;
  entries: DiscussionRewardEntry[];
}): Promise<{ ok: boolean; insertedCount?: number; error?: string }> {
  if (!(await isPhpDiscussionAvailable())) {
    return {
      ok: false,
      error: 'Cần kết nối máy chủ VNEconomics và đăng nhập Giảng viên để lưu vào Sổ Điểm Lớp.',
    };
  }
  const res = await apiRequestDetailed<{ ok: boolean; insertedCount: number }>(
    '/api/discussion.php?action=push_to_class_points',
    {
      method: 'POST',
      body: JSON.stringify(params),
    },
  );
  if (res.ok && res.data) {
    return { ok: true, insertedCount: res.data.insertedCount };
  }
  return { ok: false, error: res.error || 'Đồng bộ điểm thưởng thất bại.' };
}

// ------------------------------------------------------------------
// Media compression & Smart Link helpers
// ------------------------------------------------------------------
export async function compressDiscussionImageFile(file: File, maxDim = 960): Promise<string> {
  if (!file.type.startsWith('image/')) {
    throw new Error('Vui lòng chọn tệp hình ảnh hợp lệ (.png, .jpg, .webp).');
  }
  const dataUrl = await new Promise<string>((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = () => resolve(String(reader.result || ''));
    reader.onerror = () => reject(new Error('Không thể đọc tệp ảnh.'));
    reader.readAsDataURL(file);
  });

  const img = await new Promise<HTMLImageElement>((resolve, reject) => {
    const el = new Image();
    el.onload = () => resolve(el);
    el.onerror = () => reject(new Error('Định dạng ảnh không được hỗ trợ.'));
    el.src = dataUrl;
  });

  let width = img.naturalWidth || img.width;
  let height = img.naturalHeight || img.height;
  if (width > maxDim || height > maxDim) {
    const ratio = Math.min(maxDim / width, maxDim / height);
    width = Math.max(1, Math.round(width * ratio));
    height = Math.max(1, Math.round(height * ratio));
  }

  const canvas = document.createElement('canvas');
  canvas.width = width;
  canvas.height = height;
  const ctx = canvas.getContext('2d');
  if (!ctx) return dataUrl;
  ctx.drawImage(img, 0, 0, width, height);

  let compressed = canvas.toDataURL('image/webp', 0.82);
  if (!compressed.startsWith('data:image/webp')) {
    compressed = canvas.toDataURL('image/jpeg', 0.82);
  }
  return compressed;
}

import {
  aggregateDiscussionContributors,
  detectLinkPlatformBadge,
  extractYouTubeVideoId,
  type AggregatedStudentDiscussionRow,
} from '../utils/discussionEngine';

export {
  aggregateDiscussionContributors,
  detectLinkPlatformBadge,
  extractYouTubeVideoId,
  type AggregatedStudentDiscussionRow,
};

export async function exportDiscussionBoardXlsx(
  board: DiscussionBoard,
  posts: DiscussionPost[],
): Promise<void> {
  const XLSX = await import('xlsx');
  const colMap = new Map(board.columns.map((c) => [c.id, c.title]));
  const postRows = posts.map((p, idx) => ({
    STT: idx + 1,
    'Cột / Chủ đề': colMap.get(p.columnId) ?? 'Chung',
    'Nhóm': p.groupName || '',
    'MSSV': p.studentCode || '',
    'Họ và tên': p.authorName,
    'Tiêu đề thẻ': p.title || '',
    'Nội dung ý kiến': p.content || '',
    'Liên kết đính kèm': p.linkUrl || '',
    'Loại đính kèm': p.mediaKind,
    'Lượt thả tim': p.likeCount,
    'Số bình luận': p.comments.length,
    'Sao đánh giá GV': p.teacherStars || '',
    'Điểm GV chấm': p.teacherScore !== null ? p.teacherScore : '',
    'Nhận xét GV': p.teacherFeedback || '',
    'Trạng thái': p.approvalStatus === 'APPROVED' ? 'Đã duyệt' : 'Chờ duyệt',
    'Thời gian đăng': p.createdAt,
  }));

  const summaryRows = aggregateDiscussionContributors(posts).map((s, idx) => ({
    STT: idx + 1,
    MSSV: s.studentCode,
    'Họ và tên': s.studentName,
    Nhóm: s.groupName,
    'Số bài đăng': s.postCount,
    'Số bình luận phản biện': s.commentCount,
    'Tổng lượt tim nhận được': s.likesReceived,
    'Sao cao nhất': s.maxStars || '',
    'Điểm GV chấm': s.maxTeacherScore !== null ? s.maxTeacherScore : '',
    'Điểm thưởng đề xuất': s.suggestedBonusPoints,
  }));

  const wb = XLSX.utils.book_new();
  const wsPosts = XLSX.utils.json_to_sheet(
    postRows.length > 0 ? postRows : [{ Thông_báo: 'Chưa có bài đăng nào trên bảng.' }],
  );
  const wsSummary = XLSX.utils.json_to_sheet(
    summaryRows.length > 0 ? summaryRows : [{ Thông_báo: 'Chưa có dữ liệu tổng hợp sinh viên.' }],
  );

  XLSX.utils.book_append_sheet(wb, wsPosts, 'Bai_Dang_Thao_Luan');
  XLSX.utils.book_append_sheet(wb, wsSummary, 'Tong_Hop_Diem_SV');

  const safePin = board.boardPin || 'board';
  XLSX.writeFile(wb, `Thao_Luan_Nhom_${safePin}.xlsx`);
}

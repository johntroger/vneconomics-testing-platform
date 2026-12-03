import type { PeerCriterion } from '../utils/peerReviewEngine';

export type DiscussionLayoutMode = 'SHELF' | 'WALL' | 'STREAM' | 'CANVAS';

export type DiscussionWallpaperId =
  | 'cork-warm'
  | 'aurora-slate'
  | 'blueprint-grid'
  | 'mint-meadow'
  | 'sunset-pastel'
  | 'chalkboard-emerald';

export type DiscussionCardColor =
  | 'white'
  | 'amber'
  | 'rose'
  | 'emerald'
  | 'sky'
  | 'violet'
  | 'orange';

export type DiscussionMediaKind = 'NONE' | 'IMAGE' | 'SKETCH' | 'LINK';

export type DiscussionColumnColor =
  | 'indigo'
  | 'emerald'
  | 'amber'
  | 'rose'
  | 'sky'
  | 'violet'
  | 'slate';

export interface DiscussionGroupMember {
  studentCode: string;
  studentName: string;
}

export interface DiscussionColumn {
  id: string;
  title: string;
  color: DiscussionColumnColor;
  members?: DiscussionGroupMember[];
}

export type DiscussionPitchPhase = 'IDLE' | 'PITCHING' | 'REVEALED';
export type DiscussionPitchRubricPreset = 'DISCUSSION_PITCH' | 'RUBRIC_4' | 'CUSTOM';

export interface DiscussionPitchState {
  activeColumnId: string;
  phase: DiscussionPitchPhase;
  rubricPreset: DiscussionPitchRubricPreset;
  rubric: PeerCriterion[];
  teacherWeight: number;
  outlierTrim: boolean;
  enableInternalContrib: boolean;
  audienceBonusPoints: number;
  timerSeconds: number;
  timerStartedAt: string | null;
  completedColumnIds: string[];
  teacherScoresByColumn: Record<string, Record<string, number>>;
}

export interface DiscussionPitchQuestionItem {
  id: string;
  columnId: string;
  voterName: string;
  voterCode?: string;
  questionText: string;
  createdAt: string;
}

export interface DiscussionPitchVoteRecord {
  id: string;
  columnId: string;
  voterCode: string;
  voterName: string;
  scores: Record<string, number>;
  questionText?: string;
  createdAt: string;
}

export interface DiscussionPitchContribRecord {
  id: string;
  columnId: string;
  raterCode: string;
  allocations: Record<string, number>;
  note?: string;
  createdAt: string;
}

export interface SavedDiscussionRubric {
  id: string;
  ownerId: string;
  title: string;
  rubric: PeerCriterion[];
  createdAt: string;
  updatedAt: string;
}

export const RUBRIC_DISCUSSION_PITCH: PeerCriterion[] = [
  {
    id: 'dp_argument',
    label: 'Lập luận & Dẫn chứng thảo luận',
    weightPct: 40,
    maxPoints: 4.0,
    levels: [
      {
        label: 'Tốt',
        percent: 100,
        description: 'Lập luận sắc bén, bám sát trọng tâm, có số liệu/ví dụ thực tế thuyết phục.',
      },
      {
        label: 'Khá',
        percent: 75,
        description: 'Lập luận rõ ràng, có dẫn chứng minh họa nhưng phân tích còn ở mức khá.',
      },
      {
        label: 'Trung bình',
        percent: 50,
        description: 'Nêu được ý chính nhưng lập luận còn rời rạc, thiếu dẫn chứng cụ thể.',
      },
      {
        label: 'Kém',
        percent: 0,
        description: 'Lạc đề hoặc thiếu lập luận và dẫn chứng khoa học.',
      },
    ],
  },
  {
    id: 'dp_visual',
    label: 'Trực quan hóa bảng & Sơ đồ',
    weightPct: 15,
    maxPoints: 1.5,
    levels: [
      {
        label: 'Tốt',
        percent: 100,
        description: 'Thẻ Padlet / sơ đồ vẽ tay / hình ảnh trình bày khoa học, dễ theo dõi.',
      },
      {
        label: 'Khá',
        percent: 75,
        description: 'Trình bày trên bảng gọn gàng, có phân tách ý rõ.',
      },
      {
        label: 'Trung bình',
        percent: 50,
        description: 'Chỉ có chữ thuần túy, bố cục hơi rối.',
      },
      {
        label: 'Kém',
        percent: 0,
        description: 'Thẻ sơ sài, không có cấu trúc trực quan.',
      },
    ],
  },
  {
    id: 'dp_delivery',
    label: 'Kỹ năng trình bày & Phối hợp',
    weightPct: 25,
    maxPoints: 2.5,
    levels: [
      {
        label: 'Tốt',
        percent: 100,
        description: 'Trình bày tự tin, mạch lạc, tương tác tốt với lớp và phối hợp nhịp nhàng.',
      },
      {
        label: 'Khá',
        percent: 75,
        description: 'Nói rõ ràng, đúng trọng tâm nhưng tương tác lớp còn hạn chế.',
      },
      {
        label: 'Trung bình',
        percent: 50,
        description: 'Còn phụ thuộc đọc chữ trên bảng, phối hợp nhóm chưa đều.',
      },
      {
        label: 'Kém',
        percent: 0,
        description: 'Trình bày lúng túng, thiếu phối hợp hoặc không rõ ý.',
      },
    ],
  },
  {
    id: 'dp_qa_time',
    label: 'Trả lời phản biện & Thời gian',
    weightPct: 20,
    maxPoints: 2.0,
    levels: [
      {
        label: 'Tốt',
        percent: 100,
        description: 'Trả lời thẳng vào câu hỏi phản biện của lớp/GV và kiểm soát đúng thời gian.',
      },
      {
        label: 'Khá',
        percent: 75,
        description: 'Trả lời được phần lớn câu hỏi, quá giờ nhẹ (< 1 phút).',
      },
      {
        label: 'Trung bình',
        percent: 50,
        description: 'Trả lời còn né tránh trọng tâm hoặc quá giờ đáng kể.',
      },
      {
        label: 'Kém',
        percent: 0,
        description: 'Không trả lời được phản biện hoặc vi phạm thời gian nghiêm trọng.',
      },
    ],
  },
];

export interface DiscussionConnection {
  id: string;
  fromPostId: string;
  toPostId: string;
  label?: string;
}

export interface DiscussionComment {
  id: string;
  postId: string;
  authorName: string;
  studentCode?: string;
  groupName: string;
  authorHash: string;
  isHost: boolean;
  content: string;
  createdAt: string;
}

export interface DiscussionPost {
  id: string;
  boardId: string;
  columnId: string;
  authorName: string;
  studentCode?: string;
  groupName: string;
  authorHash: string;
  title: string;
  content: string;
  cardColor: DiscussionCardColor;
  mediaKind: DiscussionMediaKind;
  mediaImage: string | null;
  linkUrl: string | null;
  linkLabel: string;
  posX: number;
  posY: number;
  isPinned: boolean;
  approvalStatus: 'APPROVED' | 'PENDING';
  teacherScore: number | null;
  teacherStars: number;
  teacherFeedback: string;
  likeCount: number;
  likeHashes: string[];
  comments: DiscussionComment[];
  createdAt: string;
  updatedAt: string;
}

export interface DiscussionBoard {
  id: string;
  ownerId: string;
  classId: string;
  title: string;
  description: string;
  boardPin: string;
  layoutMode: DiscussionLayoutMode;
  wallpaperId: DiscussionWallpaperId;
  columns: DiscussionColumn[];
  connections: DiscussionConnection[];
  pitchState?: DiscussionPitchState;
  pitchVoteCounts?: Record<string, number>;
  pitchQuestionsByColumn?: Record<string, DiscussionPitchQuestionItem[]>;
  isLocked: boolean;
  requireApproval: boolean;
  hideAuthors: boolean;
  requireStudentCode: boolean;
  allowComments: boolean;
  allowReactions: boolean;
  stateVersion: number;
  status: string;
  pendingCount: number;
  createdAt: string;
  updatedAt: string;
}

export interface DiscussionBoardListItem {
  id: string;
  classId: string;
  title: string;
  description: string;
  boardPin: string;
  layoutMode: DiscussionLayoutMode;
  wallpaperId: DiscussionWallpaperId;
  isLocked: boolean;
  requireApproval: boolean;
  hideAuthors: boolean;
  postCount: number;
  pendingCount: number;
  createdAt: string;
  updatedAt: string;
}

export interface DiscussionBoardSnapshot {
  ok: boolean;
  isHostView: boolean;
  board: DiscussionBoard;
  posts: DiscussionPost[];
  pitchVotes?: DiscussionPitchVoteRecord[];
  pitchContributions?: DiscussionPitchContribRecord[];
  hostKey?: string;
  createdPostId?: string;
  approvalStatus?: 'APPROVED' | 'PENDING';
}

export interface CreateDiscussionBoardInput {
  title: string;
  description?: string;
  classId?: string;
  layoutMode?: DiscussionLayoutMode;
  wallpaperId?: DiscussionWallpaperId;
  columns?: DiscussionColumn[];
  requireApproval?: boolean;
  hideAuthors?: boolean;
  requireStudentCode?: boolean;
  allowComments?: boolean;
  allowReactions?: boolean;
}

export interface UpdateDiscussionBoardInput {
  id: string;
  title?: string;
  description?: string;
  classId?: string;
  layoutMode?: DiscussionLayoutMode;
  wallpaperId?: DiscussionWallpaperId;
  columns?: DiscussionColumn[];
  connections?: DiscussionConnection[];
  isLocked?: boolean;
  requireApproval?: boolean;
  hideAuthors?: boolean;
  requireStudentCode?: boolean;
  allowComments?: boolean;
  allowReactions?: boolean;
}

export interface CreateDiscussionPostInput {
  boardId?: string;
  boardPin?: string;
  columnId?: string;
  authorName: string;
  studentCode?: string;
  groupName?: string;
  title?: string;
  content?: string;
  cardColor?: DiscussionCardColor;
  mediaKind?: DiscussionMediaKind;
  mediaImage?: string | null;
  linkUrl?: string | null;
  linkLabel?: string;
  posX?: number;
  posY?: number;
}

export interface UpdateDiscussionPostInput {
  postId: string;
  title?: string;
  content?: string;
  cardColor?: DiscussionCardColor;
  columnId?: string;
  groupName?: string;
  isPinned?: boolean;
  approvalStatus?: 'APPROVED' | 'PENDING';
  teacherScore?: number | null;
  teacherStars?: number;
  teacherFeedback?: string;
}

export interface DiscussionRewardEntry {
  studentCode: string;
  studentName: string;
  groupName?: string;
  points: number;
  reason: string;
}

export interface DiscussionWallpaperSpec {
  id: DiscussionWallpaperId;
  name: string;
  boardBgClass: string;
  headerSurfaceClass: string;
  isDarkSurface: boolean;
  swatchClass: string;
}

export const DISCUSSION_WALLPAPERS: DiscussionWallpaperSpec[] = [
  {
    id: 'cork-warm',
    name: 'Bảng Bần Ấm Áp',
    boardBgClass:
      'bg-[#f6efe4] bg-[radial-gradient(#d6c2a5_1px,transparent_1px)] [background-size:18px_18px]',
    headerSurfaceClass: 'bg-white/95 border-amber-200/80 text-ink-900',
    isDarkSurface: false,
    swatchClass: 'bg-gradient-to-br from-amber-100 via-orange-100 to-amber-200 border-amber-300',
  },
  {
    id: 'blueprint-grid',
    name: 'Giấy Kẻ Ô Kỹ Thuật',
    boardBgClass:
      'bg-slate-50 bg-[linear-gradient(to_right,#e2e8f0_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f0_1px,transparent_1px)] [background-size:24px_24px]',
    headerSurfaceClass: 'bg-white/95 border-slate-200 text-ink-900',
    isDarkSurface: false,
    swatchClass: 'bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100 border-slate-300',
  },
  {
    id: 'mint-meadow',
    name: 'Xanh Ngọc Học Đường',
    boardBgClass: 'bg-gradient-to-br from-emerald-50 via-teal-50/70 to-cyan-50',
    headerSurfaceClass: 'bg-white/95 border-emerald-200 text-ink-900',
    isDarkSurface: false,
    swatchClass: 'bg-gradient-to-br from-emerald-200 to-cyan-200 border-emerald-400',
  },
  {
    id: 'sunset-pastel',
    name: 'Hoàng Hôn Sáng Tạo',
    boardBgClass: 'bg-gradient-to-br from-rose-50 via-amber-50/60 to-violet-50',
    headerSurfaceClass: 'bg-white/95 border-rose-200 text-ink-900',
    isDarkSurface: false,
    swatchClass: 'bg-gradient-to-br from-rose-200 via-amber-100 to-violet-200 border-rose-300',
  },
  {
    id: 'chalkboard-emerald',
    name: 'Bảng Phấn Giảng Đường',
    boardBgClass:
      'bg-[#13332a] bg-[radial-gradient(rgba(255,255,255,0.08)_1px,transparent_1px)] [background-size:22px_22px]',
    headerSurfaceClass: 'bg-[#0e261f]/95 border-emerald-800/80 text-white',
    isDarkSurface: true,
    swatchClass: 'bg-gradient-to-br from-emerald-900 to-teal-950 border-emerald-700',
  },
  {
    id: 'aurora-slate',
    name: 'Không Gian Đêm 2K',
    boardBgClass:
      'bg-slate-900 bg-[radial-gradient(rgba(148,163,184,0.14)_1px,transparent_1px)] [background-size:22px_22px]',
    headerSurfaceClass: 'bg-slate-900/95 border-slate-700 text-white',
    isDarkSurface: true,
    swatchClass: 'bg-gradient-to-br from-slate-800 via-indigo-950 to-slate-900 border-indigo-700',
  },
];

export const DISCUSSION_CARD_COLORS: {
  id: DiscussionCardColor;
  label: string;
  cardClass: string;
  dotClass: string;
  accentBorder: string;
}[] = [
  {
    id: 'white',
    label: 'Trắng chuẩn',
    cardClass: 'bg-white border-slate-200/90 text-ink-900',
    dotClass: 'bg-white border-slate-300',
    accentBorder: 'border-t-4 border-t-slate-300',
  },
  {
    id: 'amber',
    label: 'Vàng Ghi chú',
    cardClass: 'bg-[#fffbeb] border-amber-200 text-ink-900',
    dotClass: 'bg-amber-300 border-amber-400',
    accentBorder: 'border-t-4 border-t-amber-400',
  },
  {
    id: 'rose',
    label: 'Hồng Phản biện',
    cardClass: 'bg-[#fff1f2] border-rose-200 text-ink-900',
    dotClass: 'bg-rose-300 border-rose-400',
    accentBorder: 'border-t-4 border-t-rose-400',
  },
  {
    id: 'emerald',
    label: 'Xanh Giải pháp',
    cardClass: 'bg-[#ecfdf5] border-emerald-200 text-ink-900',
    dotClass: 'bg-emerald-300 border-emerald-400',
    accentBorder: 'border-t-4 border-t-emerald-500',
  },
  {
    id: 'sky',
    label: 'Xanh Dữ liệu',
    cardClass: 'bg-[#f0f9ff] border-sky-200 text-ink-900',
    dotClass: 'bg-sky-300 border-sky-400',
    accentBorder: 'border-t-4 border-t-sky-500',
  },
  {
    id: 'violet',
    label: 'Tím Ý tưởng',
    cardClass: 'bg-[#f5f3ff] border-violet-200 text-ink-900',
    dotClass: 'bg-violet-300 border-violet-400',
    accentBorder: 'border-t-4 border-t-violet-500',
  },
  {
    id: 'orange',
    label: 'Cam Nổi bật',
    cardClass: 'bg-[#fff7ed] border-orange-200 text-ink-900',
    dotClass: 'bg-orange-300 border-orange-400',
    accentBorder: 'border-t-4 border-t-orange-500',
  },
];

export const DISCUSSION_LAYOUT_SPECS: {
  id: DiscussionLayoutMode;
  name: string;
  shortName: string;
  description: string;
}[] = [
  {
    id: 'SHELF',
    name: 'Chia Cột theo Nhóm (Shelf)',
    shortName: 'Cột Nhóm',
    description: 'Mỗi nhóm hoặc chủ đề có một cột riêng để đăng bài có cấu trúc rõ ràng.',
  },
  {
    id: 'WALL',
    name: 'Tường Gạch Tự Do (Wall)',
    shortName: 'Tường Gạch',
    description: 'Xếp thẻ tự động dạng lưới gạch nhiều cột giống Padlet Wall truyền thống.',
  },
  {
    id: 'STREAM',
    name: 'Dòng Thời Gian (Stream)',
    shortName: 'Dòng Tin',
    description: 'Hiển thị dọc từ trên xuống dễ đọc chi tiết bài phân tích dài trên điện thoại.',
  },
  {
    id: 'CANVAS',
    name: 'Bảng Ghim 2D & Nối Ý Tưởng (Canvas)',
    shortName: 'Canvas 2D',
    description: 'Kéo-thả thẻ tự do trên mặt phẳng 2D và vẽ mũi tên liên kết sơ đồ tư duy.',
  },
];

export interface DiscussionBoardTemplate {
  id: string;
  name: string;
  subtitle: string;
  layoutMode: DiscussionLayoutMode;
  wallpaperId: DiscussionWallpaperId;
  defaultTitle: string;
  defaultDescription: string;
  columns: DiscussionColumn[];
}

export const DISCUSSION_BOARD_TEMPLATES: DiscussionBoardTemplate[] = [
  {
    id: 'four-groups',
    name: 'Thảo luận Chia Nhóm (4–8 Nhóm)',
    subtitle: 'Mỗi nhóm nộp kết quả thảo luận vào đúng cột nhóm mình',
    layoutMode: 'SHELF',
    wallpaperId: 'cork-warm',
    defaultTitle: 'Thảo luận tình huống thực tế theo Nhóm',
    defaultDescription:
      'Mỗi nhóm thảo luận trong 10 phút, đăng kết quả phân tích vào cột nhóm mình và bình luận phản biện ít nhất 1 nhóm khác.',
    columns: [
      { id: 'col_g1', title: 'Nhóm 1', color: 'indigo' },
      { id: 'col_g2', title: 'Nhóm 2', color: 'emerald' },
      { id: 'col_g3', title: 'Nhóm 3', color: 'amber' },
      { id: 'col_g4', title: 'Nhóm 4', color: 'rose' },
    ],
  },
  {
    id: 'pros-cons-solution',
    name: 'Phân tích Đa chiều (Ưu – Nhược – Giải pháp)',
    subtitle: 'Tranh biện tình huống Kinh tế, Quản trị & Marketing',
    layoutMode: 'SHELF',
    wallpaperId: 'blueprint-grid',
    defaultTitle: 'Phân tích Chính sách & Giải pháp Doanh nghiệp',
    defaultDescription:
      'Hãy đăng góc nhìn của bạn vào 1 trong 3 khía cạnh dưới đây và thả tim cho lập luận thuyết phục nhất.',
    columns: [
      { id: 'col_pros', title: 'Lợi ích / Cơ hội', color: 'emerald' },
      { id: 'col_cons', title: 'Rủi ro / Thách thức', color: 'rose' },
      { id: 'col_sol', title: 'Giải pháp Đề xuất', color: 'indigo' },
    ],
  },
  {
    id: 'kwl-reflection',
    name: 'Mô hình K – W – L Đầu & Cuối buổi học',
    subtitle: 'Đã biết gì (Know) • Muốn hỏi gì (Want) • Đúc kết (Learned)',
    layoutMode: 'SHELF',
    wallpaperId: 'mint-meadow',
    defaultTitle: 'Bảng Phản tư Bài học (K – W – L)',
    defaultDescription:
      'Chia sẻ điều bạn đã biết đầu giờ, câu hỏi còn thắc mắc và kiến thức tâm đắc nhất cuối buổi học.',
    columns: [
      { id: 'col_k', title: 'K — Điều em đã biết', color: 'sky' },
      { id: 'col_w', title: 'W — Câu hỏi muốn giải đáp', color: 'amber' },
      { id: 'col_l', title: 'L — Bài học rút ra hôm nay', color: 'violet' },
    ],
  },
  {
    id: 'brainstorm-wall',
    name: 'Tường Ý Tưởng Nhanh (Padlet Wall)',
    subtitle: 'Thu thập nhanh 50–100 ý kiến cá nhân hiển thị tức thì lên màn chiếu',
    layoutMode: 'WALL',
    wallpaperId: 'sunset-pastel',
    defaultTitle: 'Động não nhanh: Ý tưởng Khởi nghiệp & Đổi mới Sáng tạo',
    defaultDescription:
      'Mỗi sinh viên ghim ít nhất 1 thẻ ý tưởng kèm hình minh họa hoặc phác thảo nhanh.',
    columns: [{ id: 'col_main', title: 'Ý tưởng chung', color: 'indigo' }],
  },
  {
    id: 'mindmap-canvas',
    name: 'Sơ đồ Tư duy & Nối Mũi tên 2D (Canvas)',
    subtitle: 'Kéo thả thẻ tự do và nối quan hệ Nguyên nhân → Hệ quả',
    layoutMode: 'CANVAS',
    wallpaperId: 'aurora-slate',
    defaultTitle: 'Bản đồ Nguyên nhân – Hệ quả Kinh tế Vĩ mô',
    defaultDescription:
      'Đăng các biến số kinh tế lên mặt phẳng 2D, kéo sắp xếp vị trí và dùng công cụ "Nối ý tưởng" để chỉ ra chiều tác động.',
    columns: [{ id: 'col_canvas', title: 'Không gian 2D', color: 'indigo' }],
  },
];

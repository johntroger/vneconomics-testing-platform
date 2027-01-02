import type {
  FsrsCardState,
  PeerAssignmentConfig,
  VideoCheckpoint,
  VideoCheckpointAnswer,
} from './academyPro';

export type LmsCoverTheme =
  | 'ocean-indigo'
  | 'emerald-forest'
  | 'sunset-amber'
  | 'royal-violet'
  | 'rose-coral'
  | 'slate-midnight';

export type LmsEnrollmentMode = 'OPEN_CATALOG' | 'OPEN_CODE' | 'APPROVAL' | 'LOCKED';
export type LmsClassStatus = 'PUBLISHED' | 'DRAFT' | 'ARCHIVED';
export type LmsEnrollmentStatus = 'ACTIVE' | 'PENDING' | 'REMOVED';
export type LmsItemType =
  | 'DOCUMENT'
  | 'VIDEO'
  | 'ARTICLE'
  | 'PRACTICE_QUIZ'
  | 'FLASHCARDS'
  | 'ASSIGNMENT'
  | 'H5P'
  | 'EXAM_LINK';
export type LmsProgressStatus = 'NOT_STARTED' | 'IN_PROGRESS' | 'COMPLETED';
export type LmsFlashcardRating = 'AGAIN' | 'HARD' | 'MASTERED';

export interface LmsStudentUser {
  id: string;
  email: string;
  studentCode: string;
  fullName: string;
  className: string;
  authProvider: 'LOCAL' | 'GOOGLE' | 'DEMO' | string;
  avatarUrl?: string;
  createdAt?: string;
  lastLoginAt?: string;
}

export interface LmsPracticeQuestion {
  id: string;
  type: 'SINGLE_CHOICE' | 'MULTI_CHOICE' | 'TRUE_FALSE' | 'FILL_IN_BLANK';
  chapterCategory?: string;
  difficulty?: string;
  content: string;
  imageUrl?: string;
  options?: { id: string; text: string }[];
  correctOptionIds?: string[];
  trueFalseItems?: { id: string; statement: string; isTrue: boolean }[];
  sampleAnswer?: string;
  explanation?: string;
}

export interface LmsFlashcard {
  id: string;
  front: string;
  back: string;
  hint?: string;
  chapterCategory?: string;
}

export interface LmsRubricCriterion {
  criterion: string;
  weightPercent: number;
  maxPoints: number;
  description: string;
}

export interface LmsCapstoneScenario {
  title: string;
  description: string;
  deliverables: string[];
}

export interface LmsResourcePortal {
  name: string;
  url: string;
  category: string;
}

export interface LmsItemConfig {
  questions?: LmsPracticeQuestion[];
  passPercent?: number;
  /** Time limit in minutes for dedicated full-screen timed Quiz exam mode (0 = untimed) */
  timeLimitMinutes?: number;
  shuffleQuestions?: boolean;
  flashcards?: LmsFlashcard[];
  examId?: string;
  roomPin?: string;
  examTitle?: string;
  durationMinutes?: number;
  /** Moodle-style deadline ISO date or YYYY-MM-DDTHH:mm */
  dueDate?: string;
  /** Moodle-style Restrict Access: requires completing another item first */
  prerequisiteItemId?: string;
  /** Assignment max score (default 10) */
  maxPoints?: number;
  /** Assignment submission hint (e.g., Google Docs / Drive / Canva link) */
  submissionHint?: string;
  /** ACCEES-LMS structured grading rubric displayed before submission */
  rubric?: LmsRubricCriterion[];
  /** H5P delivery mode: external iframe embed vs self-hosted .h5p folder (R2/local) */
  h5pMode?: 'EMBED' | 'STANDALONE';
  h5pStorage?: 'CLOUDFLARE_R2' | 'LOCAL';
  h5pBytes?: number;
  /** Interactive Video Studio (Edpuzzle/Panopto-style checkpoints) */
  videoCheckpoints?: VideoCheckpoint[];
  preventSkipping?: boolean;
  pauseOnTabSwitch?: boolean;
  /** Calibrated Double-Blind Peer Review & APA 7 Coach for Assignments */
  peerReviewConfig?: PeerAssignmentConfig;
  apa7CoachEnabled?: boolean;
}

export interface LmsSyllabus {
  instructorName?: string;
  instructorTitle?: string;
  officeHours?: string;
  contactEmail?: string;
  learningOutcomes?: string[];
  gradingWeights?: {
    quizPercent: number;
    assignmentPercent: number;
    completionPercent: number;
  };
  certificateEnabled?: boolean;
  certificateMinCompletion?: number;
  certificateMinScore10?: number;
  weeklySchedule?: { week: string; topic: string; activity: string }[];
  /** ACCEES-LMS pedagogical anchor: one real-world scenario threaded across assignments */
  capstoneScenario?: LmsCapstoneScenario | null;
  /** Categorized open data / reference portals displayed as pill links */
  resourcePortals?: LmsResourcePortal[];
}

export interface LmsClass {
  id: string;
  ownerId: string;
  courseId: string;
  title: string;
  description: string;
  semester: string;
  joinCode: string;
  coverTheme: LmsCoverTheme;
  enrollmentMode: LmsEnrollmentMode;
  status: LmsClassStatus;
  allowQa: boolean;
  syllabus?: LmsSyllabus | null;
  createdAt: string;
  updatedAt: string;
}

export interface LmsClassSummary extends LmsClass {
  modulesCount: number;
  itemsCount: number;
  studentsCount: number;
  pendingCount: number;
  qaUnresolvedCount: number;
}

export interface LmsCatalogCourse extends LmsClass {
  modulesCount: number;
  itemsCount: number;
  studentsCount: number;
  averageRating?: number;
  reviewsCount?: number;
}

export interface LmsModule {
  id: string;
  classId: string;
  title: string;
  description: string;
  sortOrder: number;
  isPublished: boolean;
  createdAt: string;
  updatedAt: string;
}

export interface LmsItem {
  id: string;
  classId: string;
  moduleId: string;
  itemType: LmsItemType;
  title: string;
  summary: string;
  contentText: string;
  fileUrl: string;
  fileName: string;
  fileSize: number;
  fileMime: string;
  externalUrl: string;
  config: LmsItemConfig;
  estimatedMinutes: number;
  sortOrder: number;
  isPublished: boolean;
  createdAt: string;
  updatedAt: string;
}

export interface LmsProgressPayload {
  wrongQuestionIds?: string[];
  lastAnswers?: Record<string, string[] | Record<string, boolean> | string>;
  flashcardRatings?: Record<string, LmsFlashcardRating>;
  notes?: string;
  /** Moodle Assignment link submission */
  submissionUrl?: string;
  submissionNote?: string;
  submittedAt?: string;
  teacherFeedback?: string;
  gradedAt?: string;
  gradedBy?: string;
  /** Interactive Video high-water-mark, rewind heatmap & checkpoint answers */
  videoMaxWatchedSec?: number;
  videoDurationSec?: number;
  videoRewindBuckets?: Record<string, number>;
  videoCheckpointAnswers?: Record<string, VideoCheckpointAnswer>;
  /** FSRS-5 DSR spaced repetition card states */
  fsrsState?: Record<string, FsrsCardState>;
}

export interface LmsProgressRecord {
  id: string;
  classId: string;
  itemId: string;
  studentId: string;
  status: LmsProgressStatus;
  score: number | null;
  maxScore: number | null;
  attemptsCount: number;
  bestScore: number | null;
  payload: LmsProgressPayload;
  completedAt: string;
  updatedAt: string;
}

export interface LmsAnnouncement {
  id: string;
  classId: string;
  authorName: string;
  title: string;
  content: string;
  isPinned: boolean;
  createdAt: string;
}

export interface LmsQaPost {
  id: string;
  classId: string;
  itemId: string;
  parentId: string;
  authorRole: 'STUDENT' | 'INSTRUCTOR';
  authorId: string;
  authorName: string;
  studentCode: string;
  content: string;
  isResolved: boolean;
  isPinned: boolean;
  createdAt: string;
}

export interface LmsEnrollmentSummary {
  id: string;
  classId: string;
  studentId: string;
  email: string;
  studentCode: string;
  fullName: string;
  className: string;
  avatarUrl?: string;
  status: LmsEnrollmentStatus;
  enrolledAt: string;
  lastAccessedAt: string;
  completedItems: number;
  totalItems: number;
  completionPercent: number;
  avgQuizPercent: number | null;
}

export interface LmsStudentDashboardClass extends LmsClass {
  enrollmentStatus: LmsEnrollmentStatus;
  enrolledAt: string;
  lastAccessedAt: string;
  totalItems: number;
  completedItems: number;
  completionPercent: number;
  avgQuizPercent: number | null;
  nextItemTitle: string;
  averageRating?: number;
  reviewsCount?: number;
}

export interface LmsStudentDashboardStats {
  enrolledCount: number;
  pendingCount: number;
  completedItems: number;
  totalItems: number;
  overallPercent: number;
}

export interface LmsStudentClassView {
  lmsClass: LmsClass;
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
  progress: LmsProgressRecord[];
  qaPosts: LmsQaPost[];
}

export interface LmsInstructorClassDetail {
  lmsClass: LmsClass;
  modules: LmsModule[];
  items: LmsItem[];
  announcements: LmsAnnouncement[];
  enrollments: LmsEnrollmentSummary[];
  progressList?: LmsProgressRecord[];
  qaPosts: LmsQaPost[];
}

export interface LmsBadge {
  id: string;
  title: { vi: string; en: string; zh: string };
  description: { vi: string; en: string; zh: string };
  color: string;
  earned: boolean;
}

export interface LmsClassProgressStats {
  completedCount: number;
  totalCount: number;
  completionPercent: number;
  avgQuizPercent: number | null;
  masteredFlashcards: number;
  wrongQuestionsCount: number;
}

export interface LmsCourseReview {
  id: string;
  classId: string;
  studentId: string;
  studentName: string;
  studentCode: string;
  rating: number;
  comment: string;
  createdAt: string;
  updatedAt: string;
}

export interface LmsCourseReviewSummary {
  averageRating: number;
  totalReviews: number;
  distribution: Record<1 | 2 | 3 | 4 | 5, number>;
}

export const LMS_COVER_THEMES: Record<
  LmsCoverTheme,
  { label: { vi: string; en: string; zh: string }; gradient: string; accent: string }
> = {
  'ocean-indigo': {
    label: { vi: 'Xanh Đại dương', en: 'Ocean Indigo', zh: '海洋靛蓝' },
    gradient: 'from-blue-600 via-indigo-600 to-violet-700',
    accent: 'text-indigo-700 bg-indigo-50 border-indigo-200',
  },
  'emerald-forest': {
    label: { vi: 'Xanh Ngọc bích', en: 'Emerald Forest', zh: '翡翠森林' },
    gradient: 'from-emerald-600 via-teal-600 to-cyan-700',
    accent: 'text-emerald-700 bg-emerald-50 border-emerald-200',
  },
  'sunset-amber': {
    label: { vi: 'Cam Hoàng hôn', en: 'Sunset Amber', zh: '日落琥珀' },
    gradient: 'from-amber-500 via-orange-500 to-rose-600',
    accent: 'text-amber-700 bg-amber-50 border-amber-200',
  },
  'royal-violet': {
    label: { vi: 'Tím Hoàng gia', en: 'Royal Violet', zh: '皇家紫罗兰' },
    gradient: 'from-violet-600 via-purple-600 to-fuchsia-700',
    accent: 'text-violet-700 bg-violet-50 border-violet-200',
  },
  'rose-coral': {
    label: { vi: 'Hồng San hô', en: 'Rose Coral', zh: '珊瑚玫红' },
    gradient: 'from-rose-500 via-pink-600 to-red-600',
    accent: 'text-rose-700 bg-rose-50 border-rose-200',
  },
  'slate-midnight': {
    label: { vi: 'Xám Đêm tối', en: 'Midnight Slate', zh: '午夜岩灰' },
    gradient: 'from-slate-700 via-slate-800 to-indigo-950',
    accent: 'text-slate-700 bg-slate-100 border-slate-300',
  },
};

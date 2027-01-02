import type { LmsPracticeQuestion } from './lms';

export type AcademyProToolId =
  | 'VIDEO_STUDIO'
  | 'FSRS_MEMORY'
  | 'OBE_AUNQA'
  | 'EARLY_WARNING'
  | 'PEER_APA7';

// ============================================================================
// 1. INTERACTIVE VIDEO STUDIO (Edpuzzle Pro + Panopto Knowledge Insights)
// ============================================================================

export type VideoCheckpointKind = 'QUESTION' | 'CALLOUT' | 'CHAPTER';

export interface VideoCheckpoint {
  id: string;
  timestampSec: number;
  kind: VideoCheckpointKind;
  title?: string;
  noteText?: string;
  rewatchFromSec?: number;
  question?: LmsPracticeQuestion;
}

export interface VideoCheckpointAnswer {
  checkpointId: string;
  answeredAt: string;
  isCorrect: boolean;
  attempts: number;
  selectedPayload?: string[] | Record<string, boolean> | string;
}

export interface InteractiveVideoAnalyticsBucket {
  bucketIndex: number;
  startSec: number;
  endSec: number;
  rewindCount: number;
}

// ============================================================================
// 2. FSRS-5 SPACED REPETITION (DSR Memory Model)
// ============================================================================

export type FsrsRating = 1 | 2 | 3 | 4; // 1=Again, 2=Hard, 3=Good, 4=Easy

export interface FsrsCardState {
  cardId: string;
  stability: number; // S in days
  difficulty: number; // D in [1, 10]
  reps: number;
  lapses: number;
  lastReviewAt: string; // ISO
  dueAt: string; // ISO
  lastRating: FsrsRating;
}

export interface FsrsReviewItem {
  cardId: string;
  sourceType: 'FLASHCARD' | 'WRONG_QUESTION';
  classId: string;
  classTitle: string;
  itemId: string;
  chapterCategory: string;
  front: string;
  back: string;
  hint?: string;
  state?: FsrsCardState;
}

export interface WeakChapterRemediation {
  chapter: string;
  bloomLevel?: string;
  correctCount: number;
  totalCount: number;
  accuracyPercent: number;
}

// ============================================================================
// 3. OBE & ACCREDITATION HUB (AACSB AoL + AUN-QA v4.0 PDCA)
// ============================================================================

export type PloContributionLevel = 'I' | 'R' | 'M'; // Introduced / Reinforced / Mastered

export interface CloDefinition {
  code: string; // e.g. CLO1
  description: string;
  bloomTarget: string; // e.g. APPLY, ANALYZE, EVALUATE
  mappedPlos: Array<{ ploCode: string; level: PloContributionLevel; weight: number }>;
  studentPassThreshold: number; // e.g. 60 (%)
  cohortTargetPercent: number; // e.g. 70 (%)
}

export interface ObeIndirectRating {
  cloCode: string;
  averageLikert5: number; // 1..5
  responsesCount: number;
}

export interface ObeCqiAction {
  cloCode: string;
  rootCause: string;
  plannedAction: string;
  owner: string;
  targetTerm: string;
  status: 'PLANNED' | 'IN_PROGRESS' | 'VERIFIED';
}

export interface ObeCourseConfig {
  courseId: string;
  programName: string;
  academicYear: string;
  semester: string;
  accreditationFramework: 'AUN_QA_V4' | 'AACSB_AOL' | 'ABET';
  clos: CloDefinition[];
  indirectRatings: ObeIndirectRating[];
  cqiActions: ObeCqiAction[];
  updatedAt: string;
}

export interface CloAttainmentResult {
  cloCode: string;
  description: string;
  bloomTarget: string;
  assessedStudents: number;
  directAveragePercent: number;
  cohortPassRatePercent: number;
  cohortTargetPercent: number;
  studentPassThreshold: number;
  targetMet: boolean;
  bands: {
    exemplary: number; // >= 85%
    proficient: number; // 70 - 84.99%
    developing: number; // 55 - 69.99%
    unsatisfactory: number; // < 55%
  };
  indirectPercent: number | null;
  indirectResponses: number;
  directIndirectGap: number | null;
  weakestQuestionIds: string[];
}

export interface PloAttainmentSummary {
  ploCode: string;
  contributingClos: string[];
  weightedAttainmentPercent: number;
  status: 'MET' | 'WATCH' | 'BELOW_TARGET';
}

// ============================================================================
// 4. EXIT TICKET 60s & EXPLAINABLE EARLY-WARNING RADAR
// ============================================================================

export interface ExitTicketEntry {
  id: string;
  sessionId: string;
  classId: string;
  studentCode: string;
  studentName: string;
  understandingScore: number; // 1..5
  keyTakeaway: string;
  muddiestPoint: string;
  createdAt: string;
}

export interface MuddiestPointCluster {
  keyword: string;
  count: number;
  sampleQuotes: string[];
}

export type RiskSeverity = 'LOW' | 'WATCH' | 'HIGH' | 'CRITICAL';

export interface StudentRiskReason {
  code:
    | 'HIGH_ABSENCE'
    | 'CONSECUTIVE_ABSENCE'
    | 'LOW_LMS_PROGRESS'
    | 'LOW_EXAM_SCORE'
    | 'LOW_UNDERSTANDING';
  weight: number;
  label: { vi: string; en: string; zh: string };
}

export interface StudentEarlyWarningProfile {
  studentCode: string;
  studentName: string;
  studentEmail?: string;
  className?: string;
  riskScore: number; // 0..100
  severity: RiskSeverity;
  absencePercent: number;
  lmsCompletionPercent: number;
  examScore10: number | null;
  recentUnderstandingAvg: number | null;
  reasons: StudentRiskReason[];
}

// ============================================================================
// 5. CALIBRATED PEER REVIEW (Peerceptiv/Kritik) & APA 7 COACH
// ============================================================================

export interface PeerAssignmentConfig {
  enabled: boolean;
  reviewsPerStudent: number; // default 3
  creationWeightPercent: number; // default 80
  reviewingWeightPercent: number; // default 20
  divergenceFlagThreshold: number; // default 1.8 (on 10-pt scale)
  apa7CoachRequired: boolean;
}

export interface PeerReviewSubmissionInput {
  anonId: string;
  authorId: string;
  authorName?: string;
  submissionUrl: string;
  submittedAt: string;
}

export interface PeerReviewBallot {
  id: string;
  anonId: string;
  reviewerId: string;
  reviewerName?: string;
  criterionScores: Record<string, number>;
  totalScore10: number;
  comment: string;
  isInstructorAnchor?: boolean;
  createdAt: string;
}

export interface ReviewerPowerResult {
  reviewerId: string;
  reviewerName?: string;
  reviewsCompleted: number;
  meanAbsoluteDeviation: number;
  isFlatlinePenalty: boolean;
  gradingPower: number; // [0.25, 1.50]
  reviewingGrade10: number;
}

export interface CalibratedSubmissionResult {
  anonId: string;
  authorId: string;
  authorName?: string;
  reviewsCount: number;
  rawMedian10: number;
  calibratedCreation10: number;
  instructorAnchor10: number | null;
  stdDev: number;
  needsArbitration: boolean;
  finalCombined10: number;
}

export interface Apa7Diagnostic {
  id: string;
  severity: 'ERROR' | 'WARNING' | 'INFO';
  ruleCode:
    | 'MISSING_IN_REFERENCES'
    | 'UNCITED_REFERENCE'
    | 'AMPERSAND_MISUSE'
    | 'ET_AL_REQUIRED'
    | 'LEGACY_DOI_FORMAT'
    | 'UNSORTED_REFERENCES'
    | 'DUPLICATE_YEAR_DISAMBIGUATION';
  snippet: string;
  message: { vi: string; en: string; zh: string };
  suggestion: { vi: string; en: string; zh: string };
}

export interface Apa7CoachReport {
  readinessScore: number; // 0..100
  inTextCitationsCount: number;
  referencesCount: number;
  matchedCount: number;
  diagnostics: Apa7Diagnostic[];
}

export type LmsNftNetwork = 'sepolia' | 'base';
export type LmsBadgeId = 'starter' | 'quiz_ace' | 'flashcard_master' | 'halfway' | 'completer';

export interface LmsPointsSummary {
  total: number;
  tier: number;
  streak: number;
  checkedInToday: boolean;
  recent: { points: number; action: 'LESSON' | 'CHECKIN' | 'CERTIFICATE'; label: string; createdAt: string }[];
}

export interface LmsCredential {
  code: string;
  classId: string;
  studentId: string;
  kind: 'CERTIFICATE' | 'BADGE';
  badgeId: LmsBadgeId | '';
  studentName: string;
  courseTitle: string;
  joinCode: string;
  issuerName: string;
  issuedAt: string;
  proof: string;
  status: 'ISSUED' | 'REVOKED';
  revokeReason: string;
  chainStatus: 'NONE' | 'PENDING' | 'MINTED';
  network: LmsNftNetwork | '';
  contract: string;
  tokenId: string;
  owner: string;
  txHash: string;
}

export interface LmsStudentRewards {
  points: LmsPointsSummary;
  wallet: string;
  credentials: LmsCredential[];
}

export interface LmsNftSettings {
  network: LmsNftNetwork;
  contract: string;
  owner: string;
  updatedAt: string;
}

export interface LmsCredentialCandidate {
  studentId: string;
  fullName: string;
  studentCode: string;
  className: string;
  email: string;
  wallet: string;
  completionPercent: number;
  score10: number;
  letterGrade: string;
  certificateEligible: boolean;
  badges: LmsBadgeId[];
}

export interface LmsCredentialBoard {
  settings: LmsNftSettings | null;
  canConfigure: boolean;
  students: LmsCredentialCandidate[];
  credentials: LmsCredential[];
  issued?: number;
  skipped?: number;
  chainReachable?: boolean;
}

export type LmsChainState = 'none' | 'pending' | 'minted' | 'burned' | 'revoked' | 'mismatch' | 'unavailable';

export interface LmsCredentialCheck {
  credential: Omit<LmsCredential, 'studentId' | 'classId'>;
  chain: { state: LmsChainState; tokenId?: string; owner?: string };
}

import type {
  DiscussionColumn,
  DiscussionGroupMember,
  DiscussionPitchContribRecord,
  DiscussionPitchState,
  DiscussionPitchVoteRecord,
  DiscussionPost,
} from '../types/discussion.ts';
import { tx } from '../i18n/i18nService.ts';
import {
  computeGroupScoreBreakdown,
  computeIndividualPeerScores,
  type GroupScoreSummary,
  type IndividualPeerScoreRow,
  type PeerContributionRecord,
  type PeerVoteRecord,
} from './peerReviewEngine.ts';

export function extractYouTubeVideoId(url: string | null | undefined): string | null {
  if (!url) return null;
  const m = url.match(
    /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/,
  );
  return m?.[1] ?? null;
}

export function detectLinkPlatformBadge(url: string | null | undefined): string {
  if (!url) return tx({ vi: 'Liên kết', en: 'Link', zh: '链接' });
  const lower = url.toLowerCase();
  if (lower.includes('youtube.com') || lower.includes('youtu.be')) return 'YouTube Video';
  if (lower.includes('docs.google.com/presentation')) return 'Google Slides';
  if (lower.includes('docs.google.com/spreadsheets')) return 'Google Sheets';
  if (lower.includes('docs.google.com/document')) return 'Google Docs';
  if (lower.includes('drive.google.com')) return 'Google Drive';
  if (lower.includes('canva.com')) return 'Canva Design';
  return tx({ vi: 'Liên kết Web', en: 'Web Link', zh: '网页链接' });
}

export interface AggregatedStudentDiscussionRow {
  key: string;
  studentCode: string;
  studentName: string;
  groupName: string;
  postCount: number;
  commentCount: number;
  likesReceived: number;
  maxTeacherScore: number | null;
  maxStars: number;
  suggestedBonusPoints: number;
}

export function aggregateDiscussionContributors(
  posts: DiscussionPost[],
  options: { bonusPerApprovedPost?: number; bonusTopLikes?: number } = {},
): AggregatedStudentDiscussionRow[] {
  const perPost = options.bonusPerApprovedPost ?? 0.5;
  const topLikesBonus = options.bonusTopLikes ?? 0.5;
  const map = new Map<string, AggregatedStudentDiscussionRow>();

  const fallbackStudent = tx({ vi: 'Sinh viên', en: 'Student', zh: '学生' });
  const ensureRow = (code: string, name: string, group: string): AggregatedStudentDiscussionRow => {
    const cleanCode = code.trim().toUpperCase();
    const cleanName = name.trim() || fallbackStudent;
    const key = cleanCode || `NAME:${cleanName.toLowerCase()}|${group.trim().toLowerCase()}`;
    let existing = map.get(key);
    if (!existing) {
      existing = {
        key,
        studentCode: cleanCode,
        studentName: cleanName,
        groupName: group.trim(),
        postCount: 0,
        commentCount: 0,
        likesReceived: 0,
        maxTeacherScore: null,
        maxStars: 0,
        suggestedBonusPoints: 0,
      };
      map.set(key, existing);
    } else {
      if (!existing.groupName && group.trim()) existing.groupName = group.trim();
      if (existing.studentName === fallbackStudent && cleanName !== fallbackStudent) {
        existing.studentName = cleanName;
      }
    }
    return existing;
  };

  for (const p of posts) {
    if (p.approvalStatus !== 'APPROVED') continue;
    const row = ensureRow(p.studentCode ?? '', p.authorName, p.groupName);
    row.postCount += 1;
    row.likesReceived += p.likeCount;
    if (p.teacherScore !== null) {
      row.maxTeacherScore =
        row.maxTeacherScore === null
          ? p.teacherScore
          : Math.max(row.maxTeacherScore, p.teacherScore);
    }
    if (p.teacherStars > row.maxStars) {
      row.maxStars = p.teacherStars;
    }
    for (const c of p.comments) {
      if (c.isHost) continue;
      const cRow = ensureRow(c.studentCode ?? '', c.authorName, c.groupName);
      cRow.commentCount += 1;
    }
  }

  const list = Array.from(map.values());
  for (const item of list) {
    let pts = 0;
    if (item.maxTeacherScore !== null) {
      pts = item.maxTeacherScore;
    } else {
      pts = Math.min(2.0, item.postCount * perPost + (item.commentCount > 0 ? 0.25 : 0));
      if (item.likesReceived >= 3 || item.maxStars >= 4) {
        pts += topLikesBonus;
      }
    }
    item.suggestedBonusPoints = Math.round(pts * 100) / 100;
  }

  return list.sort(
    (a, b) =>
      b.suggestedBonusPoints - a.suggestedBonusPoints ||
      b.likesReceived - a.likesReceived ||
      b.postCount - a.postCount,
  );
}

// ------------------------------------------------------------------
// Live Presentation Rubric + Process Bonus (+0.5 -> +2.0) + Audience (+0.25)
// ------------------------------------------------------------------

export function collectColumnMembers(
  column: DiscussionColumn,
  posts: DiscussionPost[],
): DiscussionGroupMember[] {
  const map = new Map<string, DiscussionGroupMember>();
  for (const m of column.members ?? []) {
    const code = (m.studentCode || '').trim().toUpperCase();
    const name = (m.studentName || '').trim();
    if (!code && !name) continue;
    const key = code || `N:${name.toLowerCase()}`;
    if (!map.has(key)) {
      map.set(key, { studentCode: code, studentName: name || code });
    }
  }
  for (const p of posts) {
    if (p.columnId !== column.id || p.approvalStatus !== 'APPROVED') continue;
    const code = (p.studentCode || '').trim().toUpperCase();
    if (!code) continue;
    if (!map.has(code)) {
      map.set(code, {
        studentCode: code,
        studentName: p.authorName.trim() || code,
      });
    }
  }
  return Array.from(map.values());
}

/**
 * Quy đổi điểm thuyết trình thang 10 sang điểm cộng thưởng quá trình (+0.5đ đến +2.0đ).
 */
export function convertScale10ToProcessBonus(
  scale10Score: number,
  maxBonus = 2.0,
): number {
  if (!Number.isFinite(scale10Score) || scale10Score < 5.0 || maxBonus <= 0) {
    return 0;
  }
  let ratio = 0.25; // 5.0 - 6.99 -> 0.5 / 2.0
  if (scale10Score >= 9.0) ratio = 1.0;
  else if (scale10Score >= 8.0) ratio = 0.75;
  else if (scale10Score >= 7.0) ratio = 0.5;
  const raw = maxBonus * ratio;
  return Number((Math.round(raw * 4) / 4).toFixed(2));
}

export interface PitchMemberBonusRow extends IndividualPeerScoreRow {
  bonusPoints: number;
}

export interface ColumnPitchResult {
  columnId: string;
  columnTitle: string;
  summary: GroupScoreSummary;
  groupBaseBonus: number;
  memberResults: PitchMemberBonusRow[];
}

export function computeColumnPitchResult(
  column: DiscussionColumn,
  posts: DiscussionPost[],
  pitchState: DiscussionPitchState,
  allVotes: DiscussionPitchVoteRecord[],
  allContribs: DiscussionPitchContribRecord[],
  maxBonus = 2.0,
): ColumnPitchResult {
  const colVotes: PeerVoteRecord[] = allVotes
    .filter((v) => v.columnId === column.id)
    .map((v) => ({
      id: v.id,
      groupId: column.id,
      voterCode: v.voterCode,
      voterName: v.voterName,
      scores: v.scores,
      questionText: v.questionText,
      createdAt: v.createdAt,
    }));

  const teacherScores = pitchState.teacherScoresByColumn[column.id] ?? {};
  const summary = computeGroupScoreBreakdown(
    pitchState.rubric,
    teacherScores,
    colVotes,
    pitchState.teacherWeight,
    pitchState.outlierTrim,
  );

  const members = collectColumnMembers(column, posts);
  const colContribs: PeerContributionRecord[] = allContribs
    .filter((c) => c.columnId === column.id)
    .map((c) => ({
      id: c.id,
      groupId: column.id,
      raterCode: c.raterCode,
      allocations: c.allocations,
      note: c.note,
      createdAt: c.createdAt,
    }));

  const groupBaseBonus = convertScale10ToProcessBonus(summary.scale10Score, maxBonus);
  const individualRows = computeIndividualPeerScores(
    summary.scale10Score,
    members,
    pitchState.enableInternalContrib ? colContribs : [],
  );

  const memberResults: PitchMemberBonusRow[] = individualRows.map((row) => {
    const scaledBonus = Math.min(
      maxBonus,
      Math.max(0, Number((Math.round(groupBaseBonus * row.multiplier * 4) / 4).toFixed(2))),
    );
    return {
      ...row,
      bonusPoints: scaledBonus,
    };
  });

  return {
    columnId: column.id,
    columnTitle: column.title,
    summary,
    groupBaseBonus,
    memberResults,
  };
}

export interface AudienceReviewerBonusRow {
  studentCode: string;
  studentName: string;
  votesCast: number;
  questionsAsked: number;
  suggestedBonus: number;
}

export function computeAudienceReviewerBonuses(
  votes: DiscussionPitchVoteRecord[],
  posts: DiscussionPost[],
  columns: DiscussionColumn[],
  bonusPerActiveStudent = 0.25,
): AudienceReviewerBonusRow[] {
  const memberCodesByCol = new Map<string, Set<string>>();
  for (const col of columns) {
    const set = new Set<string>();
    for (const m of collectColumnMembers(col, posts)) {
      if (m.studentCode) set.add(m.studentCode.toUpperCase());
    }
    memberCodesByCol.set(col.id, set);
  }

  const map = new Map<string, AudienceReviewerBonusRow>();
  for (const v of votes) {
    const code = (v.voterCode || '').trim().toUpperCase();
    if (!code) continue;
    // Skip if student voted for their own column
    const ownSet = memberCodesByCol.get(v.columnId);
    if (ownSet?.has(code)) continue;

    let row = map.get(code);
    if (!row) {
      row = {
        studentCode: code,
        studentName: (v.voterName || '').trim() || code,
        votesCast: 0,
        questionsAsked: 0,
        suggestedBonus: bonusPerActiveStudent,
      };
      map.set(code, row);
    }
    row.votesCast += 1;
    if ((v.questionText || '').trim() !== '') {
      row.questionsAsked += 1;
    }
    if (row.studentName === code && v.voterName.trim()) {
      row.studentName = v.voterName.trim();
    }
  }

  return Array.from(map.values()).sort(
    (a, b) => b.questionsAsked - a.questionsAsked || b.votesCast - a.votesCast,
  );
}

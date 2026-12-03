import type { DiscussionPost } from '../types/discussion.ts';

export function extractYouTubeVideoId(url: string | null | undefined): string | null {
  if (!url) return null;
  const m = url.match(
    /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/,
  );
  return m?.[1] ?? null;
}

export function detectLinkPlatformBadge(url: string | null | undefined): string {
  if (!url) return 'Liên kết';
  const lower = url.toLowerCase();
  if (lower.includes('youtube.com') || lower.includes('youtu.be')) return 'YouTube Video';
  if (lower.includes('docs.google.com/presentation')) return 'Google Slides';
  if (lower.includes('docs.google.com/spreadsheets')) return 'Google Sheets';
  if (lower.includes('docs.google.com/document')) return 'Google Docs';
  if (lower.includes('drive.google.com')) return 'Google Drive';
  if (lower.includes('canva.com')) return 'Canva Design';
  return 'Liên kết Web';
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

  const ensureRow = (code: string, name: string, group: string): AggregatedStudentDiscussionRow => {
    const cleanCode = code.trim().toUpperCase();
    const cleanName = name.trim() || 'Sinh viên';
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
      if (existing.studentName === 'Sinh viên' && cleanName !== 'Sinh viên') {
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

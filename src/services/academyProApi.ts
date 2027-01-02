import { apiRequestDetailed } from './apiClient';
import type {
  ExitTicketEntry,
  ObeCourseConfig,
  PeerReviewBallot,
} from '../types/academyPro';

const LOCAL_EXIT_TICKETS_KEY = 'vne_academy_exit_tickets_v1';
const LOCAL_OBE_CONFIGS_KEY = 'vne_academy_obe_configs_v1';
const LOCAL_PEER_BALLOTS_KEY = 'vne_academy_peer_ballots_v1';

function readLocalJson<T>(key: string, fallback: T): T {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    return JSON.parse(raw) as T;
  } catch {
    return fallback;
  }
}

function writeLocalJson<T>(key: string, value: T): void {
  try {
    localStorage.setItem(key, JSON.stringify(value));
  } catch {
    // ignore quota errors
  }
}

export async function submitExitTicket(input: {
  sessionId: string;
  classId: string;
  studentCode: string;
  studentName: string;
  understandingScore: number;
  keyTakeaway: string;
  muddiestPoint: string;
}): Promise<{ ok: boolean; ticket?: ExitTicketEntry; error?: string }> {
  const res = await apiRequestDetailed<{ ok: boolean; ticket?: ExitTicketEntry; error?: string }>(
    '/api/academy_pro.php?action=submit_exit_ticket',
    {
      method: 'POST',
      body: JSON.stringify(input),
    },
  );
  if (res.reachedJson && res.ok && res.data?.ticket) {
    return { ok: true, ticket: res.data.ticket };
  }
  // Demo / offline fallback
  const localTicket: ExitTicketEntry = {
    id: `et_local_${Date.now()}`,
    ...input,
    createdAt: new Date().toISOString(),
  };
  const existing = readLocalJson<ExitTicketEntry[]>(LOCAL_EXIT_TICKETS_KEY, []);
  writeLocalJson(LOCAL_EXIT_TICKETS_KEY, [localTicket, ...existing].slice(0, 200));
  return { ok: true, ticket: localTicket };
}

export async function fetchExitTickets(classId?: string): Promise<ExitTicketEntry[]> {
  const qs = classId ? `&classId=${encodeURIComponent(classId)}` : '';
  const res = await apiRequestDetailed<{ ok: boolean; tickets?: ExitTicketEntry[] }>(
    `/api/academy_pro.php?action=list_exit_tickets${qs}`,
    { method: 'GET' },
  );
  if (res.reachedJson && res.ok && Array.isArray(res.data?.tickets)) {
    return res.data.tickets;
  }
  const local = readLocalJson<ExitTicketEntry[]>(LOCAL_EXIT_TICKETS_KEY, []);
  return classId ? local.filter((t) => !t.classId || t.classId === classId) : local;
}

export async function fetchObeCourseConfig(courseId: string): Promise<ObeCourseConfig | null> {
  const res = await apiRequestDetailed<{ ok: boolean; config?: ObeCourseConfig | null }>(
    `/api/academy_pro.php?action=get_obe_config&courseId=${encodeURIComponent(courseId)}`,
    { method: 'GET' },
  );
  if (res.reachedJson && res.ok && res.data?.config) {
    return res.data.config;
  }
  const map = readLocalJson<Record<string, ObeCourseConfig>>(LOCAL_OBE_CONFIGS_KEY, {});
  return map[courseId] ?? null;
}

export async function saveObeCourseConfig(
  courseId: string,
  config: ObeCourseConfig,
): Promise<{ ok: boolean; config: ObeCourseConfig }> {
  const updated: ObeCourseConfig = {
    ...config,
    courseId,
    updatedAt: new Date().toISOString(),
  };
  const map = readLocalJson<Record<string, ObeCourseConfig>>(LOCAL_OBE_CONFIGS_KEY, {});
  map[courseId] = updated;
  writeLocalJson(LOCAL_OBE_CONFIGS_KEY, map);

  const res = await apiRequestDetailed<{ ok: boolean; config?: ObeCourseConfig }>(
    '/api/academy_pro.php?action=save_obe_config',
    {
      method: 'POST',
      body: JSON.stringify({ courseId, config: updated }),
    },
  );
  if (res.reachedJson && res.ok && res.data?.config) {
    return { ok: true, config: res.data.config };
  }
  return { ok: true, config: updated };
}

export async function fetchPeerBallots(
  classId: string,
  itemId: string,
): Promise<PeerReviewBallot[]> {
  const res = await apiRequestDetailed<{ ok: boolean; ballots?: PeerReviewBallot[] }>(
    `/api/academy_pro.php?action=peer_summary&classId=${encodeURIComponent(classId)}&itemId=${encodeURIComponent(itemId)}`,
    { method: 'GET' },
  );
  if (res.reachedJson && res.ok && Array.isArray(res.data?.ballots)) {
    return res.data.ballots;
  }
  const all = readLocalJson<Record<string, PeerReviewBallot[]>>(LOCAL_PEER_BALLOTS_KEY, {});
  return all[`${classId}:${itemId}`] ?? [];
}

export async function savePeerBallot(input: {
  classId: string;
  itemId: string;
  anonId: string;
  authorId: string;
  reviewerId: string;
  reviewerName: string;
  criterionScores: Record<string, number>;
  totalScore10: number;
  comment: string;
  isInstructorAnchor?: boolean;
}): Promise<{ ok: boolean }> {
  const key = `${input.classId}:${input.itemId}`;
  const all = readLocalJson<Record<string, PeerReviewBallot[]>>(LOCAL_PEER_BALLOTS_KEY, {});
  const list = (all[key] ?? []).filter(
    (b) => !(b.anonId === input.anonId && b.reviewerId === input.reviewerId),
  );
  list.push({
    id: `prb_${Date.now()}`,
    anonId: input.anonId,
    reviewerId: input.reviewerId,
    reviewerName: input.reviewerName,
    criterionScores: input.criterionScores,
    totalScore10: input.totalScore10,
    comment: input.comment,
    isInstructorAnchor: input.isInstructorAnchor,
    createdAt: new Date().toISOString(),
  });
  all[key] = list;
  writeLocalJson(LOCAL_PEER_BALLOTS_KEY, all);

  await apiRequestDetailed('/api/academy_pro.php?action=peer_save_ballot', {
    method: 'POST',
    body: JSON.stringify(input),
  });
  return { ok: true };
}

export async function queueEarlyWarningNudges(
  recipients: Array<{ email: string; subject: string; bodyHtml: string }>,
): Promise<{ ok: boolean; queued: number; demoSkipped?: boolean; error?: string }> {
  const res = await apiRequestDetailed<{
    ok: boolean;
    queued?: number;
    demoSkipped?: boolean;
    error?: string;
  }>('/api/academy_pro.php?action=send_nudge_emails', {
    method: 'POST',
    body: JSON.stringify({ recipients }),
  });
  if (res.reachedJson && res.ok && res.data?.ok) {
    return {
      ok: true,
      queued: res.data.queued ?? recipients.length,
      demoSkipped: res.data.demoSkipped,
    };
  }
  return {
    ok: true,
    queued: recipients.length,
    demoSkipped: true,
  };
}

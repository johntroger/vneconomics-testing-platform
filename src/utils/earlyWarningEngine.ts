import { tx } from '../i18n/i18nService.ts';
import type {
  ExitTicketEntry,
  MuddiestPointCluster,
  RiskSeverity,
  StudentEarlyWarningProfile,
  StudentRiskReason,
} from '../types/academyPro.ts';

/**
 * Explainable Early-Warning Advising Engine (Starfish / Georgia State model)
 * & Client-Side Exit Ticket Keyword Clusterer (Harvard One-Minute Paper).
 */

export interface StudentRiskSignalInput {
  studentCode: string;
  studentName: string;
  studentEmail?: string;
  className?: string;
  absencePercent: number; // 0..100
  consecutiveAbsences: number;
  lmsCompletionPercent: number; // 0..100
  examScore10: number | null;
  classMedianExam10: number | null;
  recentUnderstandingScores: number[]; // 1..5 from Exit Tickets
}

export function computeStudentRiskProfile(
  input: StudentRiskSignalInput,
): StudentEarlyWarningProfile {
  const reasons: StudentRiskReason[] = [];
  let riskScore = 0;

  if (input.absencePercent >= 20) {
    riskScore += 35;
    reasons.push({
      code: 'HIGH_ABSENCE',
      weight: 35,
      label: {
        vi: `Vắng ${input.absencePercent}% (nguy cơ cấm thi)`,
        en: `${input.absencePercent}% absence (exam ban risk)`,
        zh: `缺勤 ${input.absencePercent}%（禁考风险）`,
      },
    });
  } else if (input.absencePercent >= 12) {
    riskScore += 18;
    reasons.push({
      code: 'HIGH_ABSENCE',
      weight: 18,
      label: {
        vi: `Tỷ lệ vắng tăng cao (${input.absencePercent}%)`,
        en: `Elevated absence rate (${input.absencePercent}%)`,
        zh: `缺勤率偏高 (${input.absencePercent}%)`,
      },
    });
  }

  if (input.consecutiveAbsences >= 2) {
    riskScore += 20;
    reasons.push({
      code: 'CONSECUTIVE_ABSENCE',
      weight: 20,
      label: {
        vi: `Vắng ${input.consecutiveAbsences} buổi liên tiếp`,
        en: `Missed ${input.consecutiveAbsences} consecutive sessions`,
        zh: `连续缺勤 ${input.consecutiveAbsences} 次`,
      },
    });
  }

  if (input.lmsCompletionPercent < 35) {
    const pts = input.lmsCompletionPercent < 15 ? 25 : 15;
    riskScore += pts;
    reasons.push({
      code: 'LOW_LMS_PROGRESS',
      weight: pts,
      label: {
        vi: `Tiến độ tự học LMS thấp (${input.lmsCompletionPercent}%)`,
        en: `Low LMS self-study progress (${input.lmsCompletionPercent}%)`,
        zh: `LMS 自学进度偏低 (${input.lmsCompletionPercent}%)`,
      },
    });
  }

  if (input.examScore10 !== null) {
    const belowPass = input.examScore10 < 5.0;
    const farBelowMedian =
      input.classMedianExam10 !== null &&
      input.classMedianExam10 > 0 &&
      input.examScore10 < input.classMedianExam10 * 0.7;
    if (belowPass || farBelowMedian) {
      const pts = belowPass ? 25 : 15;
      riskScore += pts;
      reasons.push({
        code: 'LOW_EXAM_SCORE',
        weight: pts,
        label: {
          vi: `Điểm kiểm tra thấp (${input.examScore10.toFixed(1)}/10)`,
          en: `Low assessment score (${input.examScore10.toFixed(1)}/10)`,
          zh: `测验成绩偏低 (${input.examScore10.toFixed(1)}/10)`,
        },
      });
    }
  }

  const recentAvg =
    input.recentUnderstandingScores.length > 0
      ? Number(
          (
            input.recentUnderstandingScores.reduce((a, b) => a + b, 0) /
            input.recentUnderstandingScores.length
          ).toFixed(2),
        )
      : null;

  if (recentAvg !== null && recentAvg <= 2.5) {
    riskScore += 15;
    reasons.push({
      code: 'LOW_UNDERSTANDING',
      weight: 15,
      label: {
        vi: `Exit Ticket báo khó hiểu (${recentAvg}/5)`,
        en: `Low Exit Ticket comprehension (${recentAvg}/5)`,
        zh: `课后反馈理解度低 (${recentAvg}/5)`,
      },
    });
  }

  const clamped = Math.min(100, riskScore);
  const severity: RiskSeverity =
    clamped >= 70
      ? 'CRITICAL'
      : clamped >= 45
        ? 'HIGH'
        : clamped >= 20
          ? 'WATCH'
          : 'LOW';

  return {
    studentCode: input.studentCode,
    studentName: input.studentName,
    studentEmail: input.studentEmail,
    className: input.className,
    riskScore: clamped,
    severity,
    absencePercent: input.absencePercent,
    lmsCompletionPercent: input.lmsCompletionPercent,
    examScore10: input.examScore10,
    recentUnderstandingAvg: recentAvg,
    reasons,
  };
}

const STOPWORDS = new Set([
  // Vietnamese
  'cua', 'la', 'va', 'co', 'khong', 'trong', 'cho', 'duoc', 'nhung', 'cac', 'mot',
  'voi', 'khi', 'nay', 'do', 've', 'phan', 'bai', 'em', 'thay', 'co', 'chua', 'ro',
  'hieu', 'lam', 'sao', 'de', 'tai', 'vi', 'nhu', 'the', 'nao', 'cung', 'rat', 'con',
  // English
  'the', 'and', 'for', 'that', 'this', 'with', 'from', 'have', 'not', 'are', 'was',
  'how', 'why', 'what', 'when', 'about', 'still', 'bit', 'very', 'more', 'part',
  'lesson', 'today', 'understand', 'clear', 'confused',
]);

function normalizeToken(raw: string): string {
  return raw
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/đ/g, 'd')
    .replace(/[^a-z0-9\u4e00-\u9fff]/g, '');
}

/**
 * Cluster recurring "Muddiest Point" themes from Exit Tickets using fast local token frequency.
 */
export function clusterExitTicketResponses(
  tickets: ExitTicketEntry[],
  topN = 6,
): {
  averageUnderstanding: number;
  distribution: Record<1 | 2 | 3 | 4 | 5, number>;
  clusters: MuddiestPointCluster[];
} {
  const distribution: Record<1 | 2 | 3 | 4 | 5, number> = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 };
  let sum = 0;

  const termBuckets = new Map<string, { display: string; count: number; quotes: Set<string> }>();

  for (const tk of tickets) {
    const score = Math.min(5, Math.max(1, Math.round(tk.understandingScore))) as 1 | 2 | 3 | 4 | 5;
    distribution[score] += 1;
    sum += score;

    const text = (tk.muddiestPoint || '').trim();
    if (!text) continue;

    const rawWords = text.split(/[\s,.;:!?()[\]{}"'\/\\–—-]+/).filter(Boolean);
    const seenInTicket = new Set<string>();

    // Prefer meaningful bigrams & single keywords
    for (let i = 0; i < rawWords.length; i += 1) {
      const w1 = normalizeToken(rawWords[i]);
      if (w1.length < 3 || STOPWORDS.has(w1)) continue;
      if (!seenInTicket.has(w1)) {
        seenInTicket.add(w1);
        const cur = termBuckets.get(w1) ?? {
          display: rawWords[i].toLowerCase(),
          count: 0,
          quotes: new Set<string>(),
        };
        cur.count += 1;
        if (cur.quotes.size < 3) cur.quotes.add(text);
        termBuckets.set(w1, cur);
      }
    }
  }

  const clusters: MuddiestPointCluster[] = Array.from(termBuckets.values())
    .sort((a, b) => b.count - a.count)
    .slice(0, topN)
    .map((b) => ({
      keyword: b.display,
      count: b.count,
      sampleQuotes: Array.from(b.quotes),
    }));

  return {
    averageUnderstanding:
      tickets.length > 0 ? Number((sum / tickets.length).toFixed(2)) : 0,
    distribution,
    clusters,
  };
}

/**
 * Generate a warm, supportive Behavioral Advising nudge email (trilingual VI/EN/ZH).
 */
export function buildBehavioralNudgeEmail(
  profile: StudentEarlyWarningProfile,
  courseTitle: string,
  lmsUrl: string,
): { subject: string; bodyHtml: string } {
  const reasonList = profile.reasons.map((r) => `<li>${tx(r.label)}</li>`).join('');
  const subject = tx({
    vi: `[${courseTitle}] Nhắc nhở đồng hành học tập dành cho ${profile.studentName}`,
    en: `[${courseTitle}] Supportive Study Check-In for ${profile.studentName}`,
    zh: `[${courseTitle}] 给 ${profile.studentName} 的学习关怀提醒`,
  });

  const bodyHtml = tx({
    vi: `<p>Chào <b>${profile.studentName}</b> (${profile.studentCode}),</p>
<p>Giảng viên nhận thấy gần đây tiến độ học tập môn <b>${courseTitle}</b> của bạn có một vài tín hiệu cần lưu ý:</p>
<ul>${reasonList}</ul>
<p>Bạn vẫn còn nhiều thời gian để bứt phá! Hãy dành 10–15 phút ôn lại các nội dung trọng tâm trên cổng LMS tại: <a href="${lmsUrl}">${lmsUrl}</a> hoặc nhắn trực tiếp cho giảng viên nếu cần hỗ trợ thêm nhé.</p>`,
    en: `<p>Hi <b>${profile.studentName}</b> (${profile.studentCode}),</p>
<p>We noticed a few early signals in <b>${courseTitle}</b> that we want to help you get ahead of:</p>
<ul>${reasonList}</ul>
<p>You still have plenty of time to get back on track! Spend 10–15 minutes reviewing the key lessons on LMS: <a href="${lmsUrl}">${lmsUrl}</a>, or reach out during office hours.</p>`,
    zh: `<p>你好 <b>${profile.studentName}</b> (${profile.studentCode})，</p>
<p>老师注意到你近期在 <b>${courseTitle}</b> 课程中出现以下值得关注的信号：</p>
<ul>${reasonList}</ul>
<p>现在调整完全来得及！建议花 10–15 分钟登录 LMS 复习重点内容：<a href="${lmsUrl}">${lmsUrl}</a>，如有困难欢迎随时联系老师。</p>`,
  });

  return { subject, bodyHtml };
}

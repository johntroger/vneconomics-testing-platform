export interface PeerRubricLevel {
  label: string;
  percent: number;
  description: string;
}

export interface PeerCriterion {
  id: string;
  label: string;
  maxPoints: number;
  weightPct?: number;
  levels?: PeerRubricLevel[];
}

export const RUBRIC_4_PRESENTATION: PeerCriterion[] = [
  {
    id: 'r4_format',
    label: 'Hình thức trình bày thuyết trình',
    weightPct: 15,
    maxPoints: 1.5,
    levels: [
      {
        label: 'Tốt',
        percent: 100,
        description:
          'Font chữ, màu sắc sáng rõ. Kết cấu nội dung trình bày logic. Kết hợp chữ, hình ảnh minh họa và thông tin thể hiện qua bảng – biểu đồ hợp lý.',
      },
      {
        label: 'Khá',
        percent: 75,
        description:
          'Font chữ, màu sắc sáng rõ. Kết cấu nội dung trình bày logic. Kết hợp chữ, hình ảnh minh họa và thông tin thể hiện qua bảng – biểu đồ chưa hợp lý.',
      },
      {
        label: 'Trung bình',
        percent: 50,
        description:
          'Font chữ, màu sắc không rõ. Kết cấu nội dung chưa trình bày logic. Chưa có nhiều thông tin thể hiện qua bảng – biểu đồ hợp lý.',
      },
      {
        label: 'Kém',
        percent: 0,
        description:
          'Font chữ, màu sắc không rõ. Kết cấu nội dung trình bày không logic. Không có nhiều thông tin thể hiện qua bảng – biểu đồ hợp lý.',
      },
    ],
  },
  {
    id: 'r4_content',
    label: 'Nội dung trình bày',
    weightPct: 35,
    maxPoints: 3.5,
    levels: [
      {
        label: 'Tốt',
        percent: 100,
        description:
          'Có thông tin, số liệu minh họa cập nhật. Có nhận định riêng của nhóm. Đề xuất kế hoạch.',
      },
      {
        label: 'Khá',
        percent: 75,
        description:
          'Có thông tin, số liệu minh họa nhưng chưa cập nhật. Có nhận định riêng của nhóm nhưng chưa rõ, chưa đúng trọng tâm.',
      },
      {
        label: 'Trung bình',
        percent: 50,
        description:
          'Có thông tin, số liệu minh họa nhưng chưa cập nhật. Không có nhận định riêng của nhóm.',
      },
      {
        label: 'Kém',
        percent: 0,
        description:
          'Không có thông tin, số liệu minh họa nhưng chưa cập nhật. Không có nhận định riêng của nhóm.',
      },
    ],
  },
  {
    id: 'r4_tech',
    label: 'Hỗ trợ kĩ thuật',
    weightPct: 15,
    maxPoints: 1.5,
    levels: [
      {
        label: 'Tốt',
        percent: 100,
        description:
          'PowerPoint, phim, ảnh, mô hình, nhạc... Phối hợp tốt và ấn tượng các công cụ hỗ trợ.',
      },
      {
        label: 'Khá',
        percent: 75,
        description:
          'PowerPoint, phim, ảnh, mô hình, nhạc... Phối hợp khá tốt và ấn tượng các công cụ hỗ trợ.',
      },
      {
        label: 'Trung bình',
        percent: 50,
        description: 'Chỉ trình chiếu PowerPoint.',
      },
      {
        label: 'Kém',
        percent: 0,
        description: 'Không có bất kì thiết bị hỗ trợ nào.',
      },
    ],
  },
  {
    id: 'r4_delivery',
    label: 'Kỹ năng thuyết trình',
    weightPct: 25,
    maxPoints: 2.5,
    levels: [
      {
        label: 'Tốt',
        percent: 100,
        description:
          'Trình bày rất thuyết phục (rõ ràng, rành mạch, đi vào trọng tâm). Phân bố thời gian và nội dung thuyết trình hợp lý. Có sự giao lưu và tương tác với lớp. Lắng nghe và trả lời câu hỏi thấu đáo. Phối hợp nhóm tốt.',
      },
      {
        label: 'Khá',
        percent: 75,
        description:
          'Trình bày rất thuyết phục (rõ ràng, rành mạch, đi vào trọng tâm). Phân bố thời gian và nội dung thuyết trình hợp lý. Có sự giao lưu và tương tác với lớp. Lắng nghe và trả lời câu hỏi nhưng chưa thấu đáo. Phối hợp nhóm khá tốt.',
      },
      {
        label: 'Trung bình',
        percent: 50,
        description:
          'Trình bày thuyết phục (rõ ràng, rành mạch, đi vào trọng tâm). Phân bố thời gian và nội dung thuyết trình chưa hợp lý. Có sự giao lưu và tương tác với lớp. Lắng nghe và trả lời câu hỏi chưa thấu đáo. Phối hợp nhóm chưa tốt.',
      },
      {
        label: 'Kém',
        percent: 0,
        description:
          'Trình bày không rõ ràng, rành mạch, chưa đi vào trọng tâm. Không phân bố thời gian và nội dung thuyết trình. Không có sự giao lưu và tương tác với lớp. Không lắng nghe, trả lời câu hỏi sai và lấp liếm. Các thành viên không phối hợp.',
      },
    ],
  },
  {
    id: 'r4_time',
    label: 'Thời gian',
    weightPct: 10,
    maxPoints: 1.0,
    levels: [
      { label: 'Tốt', percent: 100, description: 'Đúng giờ.' },
      { label: 'Khá', percent: 75, description: 'Quá thời gian gần 3 phút.' },
      { label: 'Trung bình', percent: 50, description: 'Quá thời gian từ 3–5 phút.' },
      { label: 'Kém', percent: 0, description: 'Quá thời gian gần 10 phút.' },
    ],
  },
];

export interface PeerGroupMember {
  studentCode: string;
  studentName: string;
}

export interface PeerGroup {
  id: string;
  name: string;
  topic: string;
  members: PeerGroupMember[];
  teacherScores: Record<string, number>;
}

export interface PeerVoteRecord {
  id: string;
  groupId: string;
  voterCode: string;
  voterName: string;
  scores: Record<string, number>;
  questionText?: string;
  createdAt: string;
}

export interface PeerContributionRecord {
  id: string;
  groupId: string;
  raterCode: string;
  allocations: Record<string, number>;
  note?: string;
  createdAt: string;
}

export function computeTrimmedMedian(values: number[], trimOutliers = true): number {
  const clean = values.filter((v) => Number.isFinite(v)).sort((a, b) => a - b);
  if (clean.length === 0) return 0;

  let working = clean;
  if (trimOutliers && clean.length >= 5) {
    const trimEachSide = Math.max(1, Math.floor(clean.length * 0.1));
    if (clean.length - trimEachSide * 2 >= 1) {
      working = clean.slice(trimEachSide, clean.length - trimEachSide);
    }
  }

  const mid = Math.floor(working.length / 2);
  if (working.length % 2 === 1) {
    return Number(working[mid].toFixed(2));
  }
  return Number(((working[mid - 1] + working[mid]) / 2).toFixed(2));
}

export interface CriterionBreakdown {
  criterionId: string;
  label: string;
  maxPoints: number;
  weightPct?: number;
  levels?: PeerRubricLevel[];
  teacherScore: number;
  classMedian: number;
  combinedScore: number;
}

export interface GroupScoreSummary {
  maxTotal: number;
  teacherTotal: number;
  classMedianTotal: number;
  combinedTotal: number;
  scale10Score: number;
  voteCount: number;
  criteriaBreakdown: CriterionBreakdown[];
}

export function computeGroupScoreBreakdown(
  rubric: PeerCriterion[],
  teacherScores: Record<string, number>,
  votes: PeerVoteRecord[],
  teacherWeightPercent = 70,
  trimOutliers = true,
): GroupScoreSummary {
  const wTeacher = Math.max(0, Math.min(100, teacherWeightPercent)) / 100;
  const wClass = votes.length > 0 ? 1 - wTeacher : 0;
  const effectiveTeacherW = votes.length > 0 ? wTeacher : 1;

  let maxTotal = 0;
  let teacherTotal = 0;
  let classMedianTotal = 0;
  let combinedTotal = 0;

  const criteriaBreakdown: CriterionBreakdown[] = rubric.map((crit) => {
    const maxP = Math.max(0.5, Number(crit.maxPoints) || 1);
    const tVal = Math.max(0, Math.min(maxP, Number(teacherScores[crit.id] ?? 0)));
    const voteVals = votes
      .map((v) => v.scores[crit.id])
      .filter((x) => typeof x === 'number' && Number.isFinite(x))
      .map((x) => Math.max(0, Math.min(maxP, x)));
    const cMed = voteVals.length > 0 ? computeTrimmedMedian(voteVals, trimOutliers) : 0;
    const combined = Number((tVal * effectiveTeacherW + cMed * wClass).toFixed(2));

    maxTotal += maxP;
    teacherTotal += tVal;
    classMedianTotal += cMed;
    combinedTotal += combined;

    return {
      criterionId: crit.id,
      label: crit.label,
      maxPoints: maxP,
      weightPct: crit.weightPct,
      levels: crit.levels,
      teacherScore: Number(tVal.toFixed(2)),
      classMedian: cMed,
      combinedScore: combined,
    };
  });

  const scale10Score =
    maxTotal > 0 ? Number(Math.min(10, (combinedTotal / maxTotal) * 10).toFixed(2)) : 0;

  return {
    maxTotal: Number(maxTotal.toFixed(2)),
    teacherTotal: Number(teacherTotal.toFixed(2)),
    classMedianTotal: Number(classMedianTotal.toFixed(2)),
    combinedTotal: Number(combinedTotal.toFixed(2)),
    scale10Score,
    voteCount: votes.length,
    criteriaBreakdown,
  };
}

export interface IndividualPeerScoreRow {
  studentCode: string;
  studentName: string;
  avgContributionPct: number;
  equalSharePct: number;
  multiplier: number;
  finalScore10: number;
  raterCount: number;
}

export function computeIndividualPeerScores(
  groupScale10Score: number,
  members: PeerGroupMember[],
  contributions: PeerContributionRecord[],
): IndividualPeerScoreRow[] {
  if (members.length === 0) return [];
  const equalShare = Number((100 / members.length).toFixed(2));

  return members.map((m) => {
    const codeUpper = m.studentCode.trim().toUpperCase();
    const received = contributions
      .map((c) => {
        const matchKey = Object.keys(c.allocations).find(
          (k) => k.trim().toUpperCase() === codeUpper,
        );
        return matchKey ? Number(c.allocations[matchKey]) : NaN;
      })
      .filter((val) => Number.isFinite(val) && val >= 0 && val <= 100);

    const avgPct =
      received.length > 0
        ? Number((received.reduce((s, x) => s + x, 0) / received.length).toFixed(2))
        : equalShare;

    const rawMult = equalShare > 0 ? avgPct / equalShare : 1;
    const multiplier = Number(Math.max(0.5, Math.min(1.25, rawMult)).toFixed(3));
    const finalScore10 = Number(Math.min(10, Math.max(0, groupScale10Score * multiplier)).toFixed(2));

    return {
      studentCode: m.studentCode,
      studentName: m.studentName,
      avgContributionPct: avgPct,
      equalSharePct: equalShare,
      multiplier,
      finalScore10,
      raterCount: received.length,
    };
  });
}

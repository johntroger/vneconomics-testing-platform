import type {
  CalibratedSubmissionResult,
  PeerAssignmentConfig,
  PeerReviewBallot,
  PeerReviewSubmissionInput,
  ReviewerPowerResult,
} from '../types/academyPro.ts';

/**
 * Calibrated Double-Blind Peer Assessment Engine (Peerceptiv / Kritik Grading Power model).
 * - Uses trimmed median consensus + instructor anchor benchmarks.
 * - Dynamically computes Reviewer Grading Power w_r in [0.25, 1.50].
 * - Penalizes flat-line/lazy reviewers who assign identical scores to all submissions.
 * - Flags high-divergence submissions (stdDev > threshold) for instructor arbitration.
 */

export const DEFAULT_PEER_ASSIGNMENT_CONFIG: PeerAssignmentConfig = {
  enabled: false,
  reviewsPerStudent: 3,
  creationWeightPercent: 80,
  reviewingWeightPercent: 20,
  divergenceFlagThreshold: 1.8,
  apa7CoachRequired: false,
};

function computeTrimmedMedian(values: number[]): number {
  if (values.length === 0) return 0;
  const sorted = [...values].sort((a, b) => a - b);
  const trimmed = sorted.length >= 5 ? sorted.slice(1, -1) : sorted;
  const mid = Math.floor(trimmed.length / 2);
  if (trimmed.length % 2 === 1) return trimmed[mid];
  return (trimmed[mid - 1] + trimmed[mid]) / 2;
}

function computeStdDev(values: number[]): number {
  if (values.length <= 1) return 0;
  const mean = values.reduce((a, b) => a + b, 0) / values.length;
  const variance =
    values.reduce((acc, v) => acc + Math.pow(v - mean, 2), 0) / values.length;
  return Math.sqrt(variance);
}

export function computeCalibratedPeerGrades(
  submissions: PeerReviewSubmissionInput[],
  ballots: PeerReviewBallot[],
  config: PeerAssignmentConfig = DEFAULT_PEER_ASSIGNMENT_CONFIG,
): {
  submissionResults: CalibratedSubmissionResult[];
  reviewerPowers: ReviewerPowerResult[];
} {
  const bySubmission = new Map<string, PeerReviewBallot[]>();
  const byReviewer = new Map<string, PeerReviewBallot[]>();

  for (const b of ballots) {
    const list = bySubmission.get(b.anonId) ?? [];
    list.push(b);
    bySubmission.set(b.anonId, list);

    if (!b.isInstructorAnchor) {
      const rList = byReviewer.get(b.reviewerId) ?? [];
      rList.push(b);
      byReviewer.set(b.reviewerId, rList);
    }
  }

  // Pass 1: initial consensus (instructor anchor takes precedence, else trimmed median)
  const initialConsensus = new Map<string, number>();
  for (const sub of submissions) {
    const list = bySubmission.get(sub.anonId) ?? [];
    const anchor = list.find((b) => b.isInstructorAnchor);
    if (anchor) {
      initialConsensus.set(sub.anonId, anchor.totalScore10);
    } else {
      const peerScores = list.map((b) => b.totalScore10);
      initialConsensus.set(sub.anonId, computeTrimmedMedian(peerScores));
    }
  }

  // Pass 2: compute each reviewer's Grading Power w_r in [0.25, 1.50]
  const powerMap = new Map<string, ReviewerPowerResult>();
  for (const [reviewerId, rBallots] of byReviewer.entries()) {
    const devs = rBallots.map((b) => {
      const target = initialConsensus.get(b.anonId) ?? b.totalScore10;
      return Math.abs(b.totalScore10 - target);
    });
    const mad =
      devs.length > 0 ? devs.reduce((a, b) => a + b, 0) / devs.length : 0;

    // Detect lazy flat-line grading (>= 3 reviews with near-zero spread)
    const scores = rBallots.map((b) => b.totalScore10);
    const spread = scores.length >= 3 ? Math.max(...scores) - Math.min(...scores) : 1;
    const isFlatlinePenalty = scores.length >= 3 && spread < 0.05;

    // Accuracy mapping: MAD=0 -> power=1.50; MAD=2.5 -> power=0.50; flatline penalty halves power
    let rawPower = 1.5 - mad * 0.4;
    if (isFlatlinePenalty) {
      rawPower *= 0.5;
    }
    const gradingPower = Number(Math.min(1.5, Math.max(0.25, rawPower)).toFixed(2));
    const reviewingGrade10 = Number(
      Math.min(10, Math.max(0, (10 - mad * 2.2) * (isFlatlinePenalty ? 0.65 : 1))).toFixed(2),
    );

    powerMap.set(reviewerId, {
      reviewerId,
      reviewerName: rBallots[0]?.reviewerName,
      reviewsCompleted: rBallots.length,
      meanAbsoluteDeviation: Number(mad.toFixed(2)),
      isFlatlinePenalty,
      gradingPower,
      reviewingGrade10,
    });
  }

  // Pass 3: compute calibrated weighted creation score + final combined grade
  const creationW = config.creationWeightPercent / 100;
  const reviewingW = config.reviewingWeightPercent / 100;

  const submissionResults: CalibratedSubmissionResult[] = submissions.map((sub) => {
    const list = bySubmission.get(sub.anonId) ?? [];
    const anchor = list.find((b) => b.isInstructorAnchor);
    const peerBallots = list.filter((b) => !b.isInstructorAnchor);
    const peerScores = peerBallots.map((b) => b.totalScore10);

    const rawMedian10 = Number(computeTrimmedMedian(peerScores).toFixed(2));
    const stdDev = Number(computeStdDev(peerScores).toFixed(2));

    let calibratedCreation10 = rawMedian10;
    if (anchor) {
      calibratedCreation10 = Number(anchor.totalScore10.toFixed(2));
    } else if (peerBallots.length > 0) {
      let wSum = 0;
      let wTotal = 0;
      for (const b of peerBallots) {
        const w = powerMap.get(b.reviewerId)?.gradingPower ?? 1.0;
        wSum += b.totalScore10 * w;
        wTotal += w;
      }
      calibratedCreation10 =
        wTotal > 0 ? Number((wSum / wTotal).toFixed(2)) : rawMedian10;
    }

    const authorReviewPower = powerMap.get(sub.authorId);
    const reviewingPart = authorReviewPower
      ? authorReviewPower.reviewingGrade10
      : calibratedCreation10;

    const finalCombined10 = Number(
      (calibratedCreation10 * creationW + reviewingPart * reviewingW).toFixed(2),
    );

    return {
      anonId: sub.anonId,
      authorId: sub.authorId,
      authorName: sub.authorName,
      reviewsCount: peerBallots.length,
      rawMedian10,
      calibratedCreation10,
      instructorAnchor10: anchor ? anchor.totalScore10 : null,
      stdDev,
      needsArbitration:
        !anchor &&
        peerBallots.length >= 2 &&
        stdDev >= config.divergenceFlagThreshold,
      finalCombined10,
    };
  });

  const reviewerPowers = Array.from(powerMap.values()).sort(
    (a, b) => b.gradingPower - a.gradingPower,
  );

  return { submissionResults, reviewerPowers };
}

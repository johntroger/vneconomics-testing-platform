import React, { useMemo, useState } from 'react';
import {
  AlertCircle,
  BookMarked,
  CheckCircle2,
  Scale,
  ShieldAlert,
  Sparkles,
} from 'lucide-react';
import { useTranslation } from '../../i18n';
import { analyzeApa7Compliance } from '../../utils/apa7CoachEngine';
import { computeCalibratedPeerGrades } from '../../utils/calibratedPeerEngine';
import type {
  PeerReviewBallot,
  PeerReviewSubmissionInput,
} from '../../types/academyPro';

const SAMPLE_SUBMISSIONS: PeerReviewSubmissionInput[] = [
  { anonId: 'SUB-A1', authorId: 'sv1', authorName: 'Submission #A1', submissionUrl: 'https://docs.google.com/sample-1', submittedAt: '2027-01-01T10:00:00Z' },
  { anonId: 'SUB-A2', authorId: 'sv2', authorName: 'Submission #A2', submissionUrl: 'https://docs.google.com/sample-2', submittedAt: '2027-01-01T10:05:00Z' },
  { anonId: 'SUB-A3', authorId: 'sv3', authorName: 'Submission #A3', submissionUrl: 'https://docs.google.com/sample-3', submittedAt: '2027-01-01T10:10:00Z' },
];

const SAMPLE_BALLOTS: PeerReviewBallot[] = [
  { id: 'b0', anonId: 'SUB-A1', reviewerId: 'inst', reviewerName: 'Instructor Anchor', criterionScores: {}, totalScore10: 8.2, comment: 'Strong empirical evidence', isInstructorAnchor: true, createdAt: '' },
  { id: 'b1', anonId: 'SUB-A1', reviewerId: 'rev1', reviewerName: 'Reviewer #01', criterionScores: {}, totalScore10: 8.0, comment: 'Clear structure', createdAt: '' },
  { id: 'b2', anonId: 'SUB-A2', reviewerId: 'rev1', reviewerName: 'Reviewer #01', criterionScores: {}, totalScore10: 6.2, comment: 'Needs stronger data', createdAt: '' },
  { id: 'b3', anonId: 'SUB-A3', reviewerId: 'rev1', reviewerName: 'Reviewer #01', criterionScores: {}, totalScore10: 9.0, comment: 'Excellent synthesis', createdAt: '' },
  { id: 'b4', anonId: 'SUB-A1', reviewerId: 'rev2', reviewerName: 'Reviewer #02', criterionScores: {}, totalScore10: 10.0, comment: 'good', createdAt: '' },
  { id: 'b5', anonId: 'SUB-A2', reviewerId: 'rev2', reviewerName: 'Reviewer #02', criterionScores: {}, totalScore10: 10.0, comment: 'good', createdAt: '' },
  { id: 'b6', anonId: 'SUB-A3', reviewerId: 'rev2', reviewerName: 'Reviewer #02', criterionScores: {}, totalScore10: 10.0, comment: 'good', createdAt: '' },
];

export const CalibratedPeerApaPanel: React.FC = () => {
  const { tx } = useTranslation();
  const [bodyDraft, setBodyDraft] = useState(
    'Empirical evidence (Smith and Jones, 2024) shows strong elasticity effects. Tran & Le (2023) further noted policy lags, while (Alpha, Beta, & Gamma, 2025) extended the framework.',
  );
  const [refsDraft, setRefsDraft] = useState(
    'Smith, J., & Jones, K. (2024). Market elasticity revisited. Journal of Economics. doi:10.1000/econ2024\nAlpha, A., Beta, B., & Gamma, C. (2025). Policy lag dynamics. https://doi.org/10.1000/lag2025\nTran, T., & Le, L. (2023). Fiscal stabilization. https://doi.org/10.1000/fiscal2023',
  );

  const calibrated = useMemo(
    () => computeCalibratedPeerGrades(SAMPLE_SUBMISSIONS, SAMPLE_BALLOTS),
    [],
  );

  const apaReport = useMemo(
    () => analyzeApa7Compliance(bodyDraft, refsDraft),
    [bodyDraft, refsDraft],
  );

  return (
    <div className="space-y-4">
      {/* Section 1: Calibrated Double-Blind Peer Assessment */}
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4">
        <div>
          <div className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-[11px] font-bold mb-1.5">
            <Scale className="w-3.5 h-3.5" />
            <span>Peerceptiv / Kritik Grading Power · True Double-Blind</span>
          </div>
          <h3 className="text-base font-extrabold text-ink-900">
            {tx({
              vi: '13.5 Chấm Chéo Hiệu chuẩn (Grading Power) & Trình Rà Chuẩn APA 7',
              en: '13.5 Calibrated Peer Review (Grading Power) & APA 7th Coach',
              zh: '13.5 校准双盲互评（评分权重）与 APA 7 学术引用校验',
            })}
          </h3>
          <p className="text-xs text-ink-600 mt-0.5">
            {tx({
              vi: 'Tự tính trọng số uy tín người chấm (0.25–1.50), phát hiện chấm đồng loạt 10/10, lọc riêng bài phân kỳ cao cho giảng viên duyệt và kiểm tra trích dẫn APA 7 ngay trên trình duyệt.',
              en: 'Computes Reviewer Grading Power (0.25–1.50), penalizes flat-line graders, flags high-divergence papers for instructor arbitration, and validates APA 7 citations locally.',
              zh: '动态计算评阅者权重 (0.25–1.50)，自动惩罚敷衍打分，标记分歧较大的作业供教师复核，并在浏览器端实时校验 APA 第 7 版引用规范。',
            })}
          </p>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
          {/* Submission Arbitration Table */}
          <div className="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
            <div className="text-xs font-extrabold text-ink-800">
              {tx({
                vi: 'Kết quả Hiệu chuẩn & Hộp thư Duyệt Ngoại lệ',
                en: 'Calibrated Grades & Instructor Arbitration Inbox',
                zh: '校准成绩与教师复核队列',
              })}
            </div>
            <div className="space-y-2">
              {calibrated.submissionResults.map((sub) => (
                <div
                  key={sub.anonId}
                  className={`p-2.5 rounded-xl border bg-white flex items-center justify-between gap-2 ${
                    sub.needsArbitration ? 'border-rose-300 bg-rose-50/40' : 'border-slate-200'
                  }`}
                >
                  <div>
                    <div className="text-xs font-extrabold text-ink-900">
                      {sub.anonId}{' '}
                      {sub.instructorAnchor10 !== null && (
                        <span className="ml-1 px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px]">
                          Anchor {sub.instructorAnchor10}
                        </span>
                      )}
                    </div>
                    <div className="text-[11px] text-ink-500">
                      Raw Median: {sub.rawMedian10} · σ={sub.stdDev}
                    </div>
                  </div>
                  <div className="text-right">
                    <div className="text-sm font-black text-brand-700">
                      {sub.calibratedCreation10}/10
                    </div>
                    {sub.needsArbitration && (
                      <span className="inline-flex items-center gap-1 text-[10px] font-bold text-rose-700">
                        <ShieldAlert className="w-3 h-3" />
                        {tx({ vi: 'Cần GV duyệt', en: 'Needs Arbitration', zh: '需教师复核' })}
                      </span>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </div>

          {/* Reviewer Grading Power Leaderboard */}
          <div className="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
            <div className="text-xs font-extrabold text-ink-800">
              {tx({
                vi: 'Hệ số Uy tín Người chấm (Reviewer Grading Power)',
                en: 'Reviewer Grading Power (w_r)',
                zh: '评阅者信度权重 (Grading Power)',
              })}
            </div>
            <div className="space-y-2">
              {calibrated.reviewerPowers.map((rp) => (
                <div
                  key={rp.reviewerId}
                  className="p-2.5 rounded-xl border border-slate-200 bg-white flex items-center justify-between gap-2"
                >
                  <div>
                    <div className="text-xs font-extrabold text-ink-900">
                      {rp.reviewerName || rp.reviewerId}
                    </div>
                    <div className="text-[11px] text-ink-500">
                      MAD: {rp.meanAbsoluteDeviation} · {rp.reviewsCompleted}{' '}
                      {tx({ vi: 'bài chấm', en: 'reviews', zh: '份评阅' })}
                    </div>
                  </div>
                  <div className="text-right">
                    <span
                      className={`px-2 py-0.5 rounded-full text-[11px] font-black ${
                        rp.isFlatlinePenalty
                          ? 'bg-rose-100 text-rose-800'
                          : 'bg-emerald-100 text-emerald-800'
                      }`}
                    >
                      w = {rp.gradingPower}x
                    </span>
                    {rp.isFlatlinePenalty && (
                      <div className="text-[10px] font-bold text-rose-600 mt-0.5">
                        {tx({ vi: 'Phạt chấm đồng loạt', en: 'Flat-line Penalty', zh: '敷衍打分扣权' })}
                      </div>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>

      {/* Section 2: Client-Side APA 7th Citation & Reference Coach */}
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-3">
        <div className="flex flex-wrap items-center justify-between gap-2">
          <div className="flex items-center gap-2">
            <BookMarked className="w-4 h-4 text-brand-600" />
            <h4 className="text-sm font-extrabold text-ink-900">
              {tx({
                vi: 'Trình Rà Chuẩn Trích dẫn APA 7th Edition (100% Cục bộ, 0 AI Key)',
                en: 'APA 7th Edition Citation & Reference Coach (100% Client-Side)',
                zh: 'APA 第 7 版学术引用与参考文献校验器（纯本地零 API 费用）',
              })}
            </h4>
          </div>
          <span
            className={`px-3 py-1 rounded-full text-xs font-black ${
              apaReport.readinessScore >= 85
                ? 'bg-emerald-100 text-emerald-800'
                : apaReport.readinessScore >= 60
                  ? 'bg-amber-100 text-amber-900'
                  : 'bg-rose-100 text-rose-800'
            }`}
          >
            APA 7 Score: {apaReport.readinessScore}/100
          </span>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-2 gap-3">
          <div>
            <label className="block text-[11px] font-bold text-ink-600 mb-1">
              {tx({ vi: 'Đoạn nội dung bài viết (In-text Citations)', en: 'Manuscript Body Text (In-text Citations)', zh: '正文内容（含文内引用）' })}
            </label>
            <textarea
              rows={4}
              value={bodyDraft}
              onChange={(e) => setBodyDraft(e.target.value)}
              className="w-full p-2.5 rounded-xl border border-slate-200 text-xs font-mono"
            />
          </div>
          <div>
            <label className="block text-[11px] font-bold text-ink-600 mb-1">
              {tx({ vi: 'Danh mục Tài liệu tham khảo (References)', en: 'References List (one per line)', zh: '参考文献列表（每行一条）' })}
            </label>
            <textarea
              rows={4}
              value={refsDraft}
              onChange={(e) => setRefsDraft(e.target.value)}
              className="w-full p-2.5 rounded-xl border border-slate-200 text-xs font-mono"
            />
          </div>
        </div>

        <div className="space-y-2">
          {apaReport.diagnostics.length === 0 ? (
            <div className="px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-1.5">
              <CheckCircle2 className="w-4 h-4 shrink-0" />
              <span>
                {tx({
                  vi: 'Tuyệt vời! Không phát hiện lỗi trích dẫn APA 7 nào.',
                  en: 'Excellent! Zero APA 7th citation issues detected.',
                  zh: '非常好！未检测到 APA 第 7 版引用格式问题。',
                })}
              </span>
            </div>
          ) : (
            apaReport.diagnostics.map((d) => (
              <div
                key={d.id}
                className={`p-2.5 rounded-xl border text-xs flex items-start gap-2 ${
                  d.severity === 'ERROR'
                    ? 'bg-rose-50/70 border-rose-200 text-rose-900'
                    : 'bg-amber-50/70 border-amber-200 text-amber-900'
                }`}
              >
                {d.severity === 'ERROR' ? (
                  <AlertCircle className="w-4 h-4 shrink-0 mt-0.5 text-rose-600" />
                ) : (
                  <Sparkles className="w-4 h-4 shrink-0 mt-0.5 text-amber-600" />
                )}
                <div className="space-y-0.5">
                  <div className="font-bold">{tx(d.message)}</div>
                  <div className="text-[11px] opacity-85">{tx(d.suggestion)}</div>
                </div>
              </div>
            ))
          )}
        </div>
      </div>
    </div>
  );
};

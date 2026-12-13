import React, { useMemo, useState } from 'react';
import { BarChart3, Download, Eye, Sparkles } from 'lucide-react';
import { useTranslation } from '../../i18n';
import type { Exam, ExamAttempt, Question } from '../../types/exam';
import type { ItemAnalysisRow } from '../../utils/dynamicQuestionEngine';
import {
  computeCloBloomAttainment,
  computeExamAnalytics,
  DEMO_SAMPLE_ANALYTICS,
  DEMO_SAMPLE_ITEMS,
  exportCloBloomSpecXlsx,
} from '../../utils/examAnalytics';
import { InfoHint } from '../common/InfoHint';

interface ExamAnalyticsChartsProps {
  exam: Exam;
  attempts: ExamAttempt[];
  itemAnalysisRows: ItemAnalysisRow[];
  questions?: Question[];
}

export const ExamAnalyticsCharts: React.FC<ExamAnalyticsChartsProps> = ({
  exam,
  attempts,
  itemAnalysisRows,
  questions = [],
}) => {
  const { tx } = useTranslation();

  const translateMetricLabel = (raw: string): string => {
    const map: Record<string, { vi: string; en: string; zh: string }> = {
      'Giỏi / Xuất sắc': { vi: 'Giỏi / Xuất sắc', en: 'Excellent / Good', zh: '优秀 / 良好' },
      'Xuất sắc / Giỏi': { vi: 'Xuất sắc / Giỏi', en: 'Excellent', zh: '优秀' },
      'Khá': { vi: 'Khá', en: 'Good', zh: '良好' },
      'Trung bình': { vi: 'Trung bình', en: 'Average', zh: '中等' },
      'Chưa đạt': { vi: 'Chưa đạt', en: 'Below Pass', zh: '未达标' },
      'Rất nhanh': { vi: 'Rất nhanh', en: 'Very Fast', zh: '极快' },
      'Siêu nhanh': { vi: 'Siêu nhanh', en: 'Ultra Fast', zh: '极快' },
      'Nhanh': { vi: 'Nhanh', en: 'Fast', zh: '较快' },
      'Tiêu chuẩn': { vi: 'Tiêu chuẩn', en: 'Standard', zh: '标准' },
      'Hợp lý': { vi: 'Hợp lý', en: 'Optimal', zh: '合理' },
      'Sát giờ': { vi: 'Sát giờ', en: 'Near Limit', zh: '压线' },
      '< 30% giờ': { vi: '< 30% giờ', en: '< 30% time', zh: '< 30% 时长' },
      '30–60% giờ': { vi: '30–60% giờ', en: '30–60% time', zh: '30–60% 时长' },
      '60–90% giờ': { vi: '60–90% giờ', en: '60–90% time', zh: '60–90% 时长' },
      '≥ 90% giờ': { vi: '≥ 90% giờ', en: '≥ 90% time', zh: '≥ 90% 时长' },
      'An toàn (≥ 85%)': { vi: 'An toàn (≥ 85%)', en: 'Trusted (≥ 85%)', zh: '可信 (≥ 85%)' },
      'An toàn (85–100%)': { vi: 'An toàn (85–100%)', en: 'Trusted (85–100%)', zh: '可信 (85–100%)' },
      'Cần lưu ý (60–84%)': { vi: 'Cần lưu ý (60–84%)', en: 'Review (60–84%)', zh: '需留意 (60–84%)' },
      'Cần chú ý (60–84%)': { vi: 'Cần chú ý (60–84%)', en: 'Review (60–84%)', zh: '需留意 (60–84%)' },
      'Nghi vấn cao (< 60% / Cờ AI)': {
        vi: 'Nghi vấn cao (< 60% / Cờ AI)',
        en: 'High Risk (< 60% / AI Flag)',
        zh: '高风险 (< 60% / AI 预警)',
      },
      'Nghi vấn cao (< 60%)': { vi: 'Nghi vấn cao (< 60%)', en: 'High Risk (< 60%)', zh: '高风险 (< 60%)' },
      'Cần rà soát': { vi: 'Cần rà soát', en: 'Needs Review', zh: '需复查' },
      'Phân hóa kém': { vi: 'Phân hóa kém', en: 'Low Discrim.', zh: '区分度低' },
      'Quá dễ': { vi: 'Quá dễ', en: 'Too Easy', zh: '过易' },
      'Tốt': { vi: 'Tốt', en: 'Optimal', zh: '理想' },
    };
    return map[raw] ? tx(map[raw]) : raw;
  };

  const translateBloomLabel = (key: string, fallback: string): string => {
    const map: Record<string, { vi: string; en: string; zh: string }> = {
      REMEMBER: { vi: '1. Nhận biết', en: '1. Remember', zh: '1. 记忆' },
      UNDERSTAND: { vi: '2. Thông hiểu', en: '2. Understand', zh: '2. 理解' },
      APPLY: { vi: '3. Vận dụng', en: '3. Apply', zh: '3. 应用' },
      ANALYZE: { vi: '4. Vận dụng cao', en: '4. Analyze', zh: '4. 分析应用' },
      UNSET: { vi: 'Chưa gắn bậc Bloom', en: 'Unassigned Bloom', zh: '未指定层次' },
    };
    return map[key] ? tx(map[key]) : fallback;
  };
  const realSummary = useMemo(
    () => computeExamAnalytics(exam, attempts),
    [exam, attempts],
  );
  const cloBloomStats = useMemo(
    () => computeCloBloomAttainment(exam, attempts, questions),
    [exam, attempts, questions],
  );
  const hasRealData = realSummary.submittedCount > 0;
  const [forceSample, setForceSample] = useState(false);

  const showingSample = !hasRealData || forceSample;
  const data = showingSample ? DEMO_SAMPLE_ANALYTICS : realSummary;
  const itemsForChart = showingSample
    ? DEMO_SAMPLE_ITEMS
    : itemAnalysisRows.length > 0
      ? itemAnalysisRows
      : [];

  const maxBucketCount = Math.max(1, ...data.scoreBuckets.map((b) => b.count));

  // SVG Donut geometry
  const radius = 42;
  const circumference = 2 * Math.PI * radius;
  const totalTierCount = Math.max(
    1,
    data.gradeTiers.reduce((s, t) => s + t.count, 0),
  );
  let cumulativeOffset = 0;

  const durationCap = Math.max(10, exam.durationMinutes || 45);

  return (
    <div className="space-y-4">
      {/* Banner + Sample Mode Switcher */}
      <div
        className={`rounded-2xl border p-3.5 flex flex-wrap items-center justify-between gap-2.5 text-xs ${
          showingSample
            ? 'bg-amber-50/80 border-amber-200 text-amber-950'
            : 'bg-white border-slate-200 text-ink-800 shadow-2xs'
        }`}
      >
        <div className="flex items-center gap-2 min-w-0">
          {showingSample ? (
            <Sparkles className="w-4 h-4 text-amber-600 shrink-0" />
          ) : (
            <BarChart3 className="w-4 h-4 text-brand-600 shrink-0" />
          )}
          <div>
            <span className="font-extrabold">
              {showingSample
                ? tx({
                    vi: 'Đang xem Biểu đồ Minh họa Mẫu (28 sinh viên)',
                    en: 'Viewing Sample Demo Charts (28 students)',
                    zh: '正在查看示例图表演示（28 名学生）',
                  })
                : tx({
                    vi: `Biểu đồ Phân tích Kết quả Thực tế (${data.submittedCount} bài đã nộp)`,
                    en: `Live Exam Analytics (${data.submittedCount} submissions)`,
                    zh: `实测成绩分析图表（已提交 ${data.submittedCount} 份）`,
                  })}
            </span>
            <p className="text-[11px] opacity-80">
              {showingSample
                ? hasRealData
                  ? tx({
                      vi: 'Thầy/cô đang bật chế độ xem mẫu minh họa. Bấm nút bên phải để quay về số liệu thật của ca thi.',
                      en: 'Sample preview mode is active. Click the button on the right to return to real shift metrics.',
                      zh: '当前为示例预览模式。点击右侧按钮即可切换回本场考试的真实数据。',
                    })
                  : tx({
                      vi: 'Ca thi này chưa có bài nộp thật, hệ thống hiển thị sẵn biểu đồ mẫu để thầy cô dễ hình dung các chỉ số phân tích.',
                      en: 'No real submissions yet for this shift — showing sample charts to preview the analytics layout.',
                      zh: '本场考试尚无真实交卷，系统预展示示例图表以便提前预览分析维度。',
                    })
                : tx({
                    vi: 'Số liệu được tính trực tiếp từ các bài đã nộp của ca thi hiện tại.',
                    en: 'Calculated live from submitted attempts in the current exam shift.',
                    zh: '指标直接根据本场考试当前已交卷答卷实时计算。',
                  })}
            </p>
          </div>
        </div>
        {hasRealData && (
          <button
            type="button"
            onClick={() => setForceSample((v) => !v)}
            className="px-3 py-1.5 rounded-xl border border-slate-300 bg-white hover:border-brand-400 text-ink-800 font-bold text-xs flex items-center gap-1.5 shrink-0"
          >
            <Eye className="w-3.5 h-3.5" />
            {forceSample
              ? tx({ vi: 'Xem dữ liệu thật', en: 'View Real Data', zh: '查看真实数据' })
              : tx({ vi: 'Xem biểu đồ mẫu', en: 'Preview Sample', zh: '查看示例图表' })}
          </button>
        )}
      </div>

      {/* 6 KPI Summary Cards */}
      <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
        <div className="bg-white rounded-xl border border-slate-200 p-3 shadow-2xs">
          <div className="text-[11px] font-bold text-ink-500">
            {tx({ vi: 'Bài đã nộp', en: 'Submitted', zh: '已交卷数' })}
          </div>
          <div className="text-xl font-mono font-extrabold text-ink-900 mt-0.5">
            {data.submittedCount}
            {data.rosterTotal ? (
              <span className="text-xs font-normal text-ink-400">/{data.rosterTotal}</span>
            ) : null}
          </div>
        </div>
        <div className="bg-white rounded-xl border border-slate-200 p-3 shadow-2xs">
          <div className="text-[11px] font-bold text-ink-500">
            {tx({ vi: 'Điểm TB (Mean)', en: 'Mean Score', zh: '平均分 (Mean)' })}
          </div>
          <div className="text-xl font-mono font-extrabold text-brand-700 mt-0.5">
            {data.mean.toFixed(2)}
          </div>
        </div>
        <div className="bg-white rounded-xl border border-slate-200 p-3 shadow-2xs">
          <div className="text-[11px] font-bold text-ink-500">
            {tx({ vi: 'Trung vị (Median)', en: 'Median Score', zh: '中位数 (Median)' })}
          </div>
          <div className="text-xl font-mono font-extrabold text-ink-900 mt-0.5">
            {data.median.toFixed(2)}
          </div>
        </div>
        <div className="bg-white rounded-xl border border-slate-200 p-3 shadow-2xs">
          <div className="text-[11px] font-bold text-ink-500">
            {tx({ vi: 'Độ lệch chuẩn', en: 'Std. Deviation', zh: '标准差' })}
          </div>
          <div className="text-xl font-mono font-extrabold text-ink-700 mt-0.5">
            {data.stdDev.toFixed(2)}
          </div>
        </div>
        <div className="bg-white rounded-xl border border-slate-200 p-3 shadow-2xs">
          <div className="text-[11px] font-bold text-ink-500">
            {tx({ vi: 'Thấp / Cao nhất', en: 'Min / Max', zh: '最低 / 最高分' })}
          </div>
          <div className="text-lg font-mono font-extrabold text-ink-900 mt-0.5">
            {data.min.toFixed(1)} – {data.max.toFixed(1)}
          </div>
        </div>
        <div className="bg-support-50 rounded-xl border border-support-200 p-3 shadow-2xs">
          <div className="text-[11px] font-bold text-support-700">
            {tx({ vi: 'Tỷ lệ Đạt (≥ 5.0)', en: 'Pass Rate (≥ 5.0)', zh: '及格率 (≥ 5.0)' })}
          </div>
          <div className="text-xl font-mono font-extrabold text-support-700 mt-0.5">
            {data.passRate.toFixed(1)}%
          </div>
        </div>
      </div>

      {/* Row 1: Score Histogram + Grade Tier Donut */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-4">
        {/* Chart 1: Score Distribution Histogram */}
        <div className="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-card p-4 sm:p-5 space-y-3">
          <div className="flex items-center justify-between gap-2">
            <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
              <span>
                {tx({
                  vi: '1. Phổ điểm bài thi (Thang 10)',
                  en: '1. Score Distribution (10-Point Scale)',
                  zh: '1. 成绩分布直方图（10分制）',
                })}
              </span>
              <InfoHint
                title={tx({ vi: 'Biểu đồ Phổ điểm', en: 'Score Histogram', zh: '成绩分布直方图' })}
                text={tx({
                  vi: 'Cho biết số lượng sinh viên rơi vào từng khoảng điểm. Phổ điểm đẹp thường tập trung ở khoảng 6.0–8.0 (hình chuông); nếu dồn hết về < 5.0 là đề quá khó hoặc có lỗi câu hỏi.',
                  en: 'Shows student counts across score bands. Healthy bell curves peak around 6.0–8.0; heavy clustering below 5.0 may indicate excessive difficulty or broken items.',
                  zh: '展示各分数段人数分布。健康的正态分布多集中于 6.0–8.0 之间；若集中在 5.0 以下则说明试题偏难或存在异常。',
                })}
              />
            </h3>
            <span className="text-[11px] font-mono text-ink-500">
              {data.submittedCount} {tx({ vi: 'bài', en: 'papers', zh: '份' })}
            </span>
          </div>

          <div className="pt-4 pb-1">
            <div className="h-44 flex items-end justify-between gap-2 border-b border-slate-200 px-1">
              {data.scoreBuckets.map((b) => {
                const heightPct = Math.round((b.count / maxBucketCount) * 100);
                return (
                  <div
                    key={b.label}
                    className="flex-1 flex flex-col items-center justify-end h-full group"
                  >
                    <span className="text-[10px] font-mono font-bold text-ink-700 mb-1">
                      {b.count > 0 ? b.count : ''}
                    </span>
                    <div
                      style={{
                        height: `${b.count > 0 ? Math.max(8, heightPct) : 2}%`,
                        backgroundColor: b.count > 0 ? b.barColor : '#e2e8f0',
                      }}
                      title={`${b.label}: ${b.count} ${tx({ vi: 'SV', en: 'students', zh: '人' })} (${b.percent}%)`}
                      className="w-full max-w-[38px] rounded-t-lg transition-all duration-300"
                    />
                  </div>
                );
              })}
            </div>
            <div className="flex items-center justify-between gap-2 px-1 pt-2">
              {data.scoreBuckets.map((b) => (
                <div key={b.label} className="flex-1 text-center">
                  <div className="text-[10px] font-mono font-bold text-ink-700">
                    {b.label}
                  </div>
                  <div className="text-[9px] text-ink-400">{b.percent}%</div>
                </div>
              ))}
            </div>
          </div>
        </div>

        {/* Chart 2: Grade Tier Donut */}
        <div className="lg:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-card p-4 sm:p-5 space-y-3">
          <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
            <span>
              {tx({
                vi: '2. Phân loại Kết quả Học lực',
                en: '2. Academic Performance Breakdown',
                zh: '2. 成绩等级占比分类',
              })}
            </span>
            <InfoHint
              title={tx({
                vi: 'Tỷ trọng xếp loại',
                en: 'Grade Tier Breakdown',
                zh: '成绩等级比例',
              })}
              text={tx({
                vi: 'Tóm tắt tỷ lệ Giỏi/Xuất sắc, Khá, Trung bình và Chưa đạt để giảng viên tổng hợp báo cáo kết quả học phần.',
                en: 'Summarizes Excellent, Good, Average, and Below-Pass cohorts for course outcome reporting.',
                zh: '汇总优秀、良好、中等及不及格比例，便于教师整理课程教学总结报告。',
              })}
            />
          </h3>

          <div className="flex flex-col sm:flex-row items-center gap-4 pt-1">
            <div className="relative w-32 h-32 shrink-0">
              <svg viewBox="0 0 110 110" className="w-full h-full -rotate-90">
                <circle
                  cx="55"
                  cy="55"
                  r={radius}
                  fill="none"
                  stroke="#f1f5f9"
                  strokeWidth="16"
                />
                {data.gradeTiers.map((tier) => {
                  const segLen = (tier.count / totalTierCount) * circumference;
                  const dashArray = `${segLen} ${circumference - segLen}`;
                  const dashOffset = -cumulativeOffset;
                  cumulativeOffset += segLen;
                  if (tier.count === 0) return null;
                  return (
                    <circle
                      key={tier.label}
                      cx="55"
                      cy="55"
                      r={radius}
                      fill="none"
                      stroke={tier.strokeColor}
                      strokeWidth="16"
                      strokeDasharray={dashArray}
                      strokeDashoffset={dashOffset}
                    />
                  );
                })}
              </svg>
              <div className="absolute inset-0 flex flex-col items-center justify-center text-center">
                <span className="text-lg font-mono font-extrabold text-ink-900 leading-none">
                  {data.passRate.toFixed(0)}%
                </span>
                <span className="text-[10px] font-bold text-ink-500 mt-0.5">
                  {tx({ vi: 'Đạt', en: 'Pass', zh: '及格' })}
                </span>
              </div>
            </div>

            <div className="flex-1 w-full space-y-2 text-xs">
              {data.gradeTiers.map((tier) => (
                <div
                  key={tier.label}
                  className="flex items-center justify-between gap-2"
                >
                  <div className="flex items-center gap-2 min-w-0">
                    <span className={`w-2.5 h-2.5 rounded-full shrink-0 ${tier.bgClass}`} />
                    <span className="font-semibold text-ink-800 truncate">
                      {translateMetricLabel(tier.label)}
                    </span>
                    <span className="text-[10px] font-mono text-ink-400">
                      ({tier.range})
                    </span>
                  </div>
                  <span className="font-mono font-bold text-ink-900 shrink-0">
                    {tier.count} ({tier.percent}%)
                  </span>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>

      {/* Row 2: Time-on-Task vs Score + Integrity Correlation */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-4">
        {/* Chart 3: Time-on-Task */}
        <div className="lg:col-span-6 bg-white rounded-2xl border border-slate-200 shadow-card p-4 sm:p-5 space-y-3">
          <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
            <span>
              {tx({
                vi: '3. Thời gian làm bài vs. Điểm số',
                en: '3. Completion Time vs. Score',
                zh: '3. 答题用时与成绩关联',
              })}
            </span>
            <InfoHint
              title={tx({
                vi: 'Phân tích Tốc độ làm bài',
                en: 'Pacing Analysis',
                zh: '答题速度分析',
              })}
              text={tx({
                vi: 'So sánh điểm trung bình giữa nhóm nộp rất nhanh (<30% giờ) và nhóm làm đủ giờ. Nếu nhóm nộp quá nhanh mà điểm cao vọt, cần kiểm tra độ tin cậy.',
                en: 'Compares average scores across completion pace buckets. Suspiciously high scores with very short times may warrant proctoring review.',
                zh: '对比极快交卷 (<30% 时长) 与足时答题学生的均分；若极短用时且异常高分，建议复查考场诚信记录。',
              })}
            />
          </h3>
          <div className="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
            {data.timeBuckets.map((tb) => (
              <div
                key={tb.label}
                className="rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-center space-y-0.5"
              >
                <div className="font-bold text-ink-800">{translateMetricLabel(tb.label)}</div>
                <div className="text-[10px] text-ink-500">{translateMetricLabel(tb.subLabel)}</div>
                <div className="text-sm font-mono font-extrabold text-brand-700 pt-1">
                  {tb.count > 0 ? `${tb.avgScore.toFixed(2)}${tx({ vi: 'đ', en: '', zh: '分' })}` : '—'}
                </div>
                <div className="text-[10px] text-ink-500">
                  {tb.count} {tx({ vi: 'SV', en: 'stu.', zh: '人' })}
                </div>
              </div>
            ))}
          </div>
          {data.timeScatter.length > 0 && (
            <div className="pt-1">
              <svg
                viewBox="0 0 360 115"
                className="w-full h-28 bg-slate-50/70 rounded-xl border border-slate-200"
              >
                {/* Grid */}
                <line x1="34" y1="12" x2="34" y2="95" stroke="#cbd5e1" strokeWidth="1" />
                <line x1="34" y1="95" x2="345" y2="95" stroke="#cbd5e1" strokeWidth="1" />
                <line x1="34" y1="53" x2="345" y2="53" stroke="#e2e8f0" strokeDasharray="3 3" />
                <text x="6" y="16" fontSize="9" fill="#64748b">10</text>
                <text x="10" y="56" fontSize="9" fill="#64748b">5</text>
                <text x="14" y="96" fontSize="9" fill="#64748b">0</text>
                <text x="34" y="108" fontSize="9" fill="#64748b">0m</text>
                <text x="315" y="108" fontSize="9" fill="#64748b">{durationCap}m</text>

                {data.timeScatter.map((pt) => {
                  const x = 38 + Math.min(1, pt.minutes / durationCap) * 300;
                  const y = 92 - Math.min(10, Math.max(0, pt.score)) * 7.8;
                  const color =
                    pt.integrityScore >= 85
                      ? '#10b981'
                      : pt.integrityScore >= 60
                        ? '#f59e0b'
                        : '#ef4444';
                  return (
                    <circle key={`${pt.studentCode}_${pt.minutes}`} cx={x} cy={y} r="4.5" fill={color} opacity="0.85">
                      <title>
                        {pt.studentName} ({pt.studentCode}): {pt.score.toFixed(2)} | {pt.minutes}m •{' '}
                        {tx({ vi: 'Tin cậy', en: 'Trust', zh: '可信度' })} {pt.integrityScore}%
                      </title>
                    </circle>
                  );
                })}
              </svg>
            </div>
          )}
        </div>

        {/* Chart 4: Integrity vs Score */}
        <div className="lg:col-span-6 bg-white rounded-2xl border border-slate-200 shadow-card p-4 sm:p-5 space-y-3">
          <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
            <span>
              {tx({
                vi: '4. Tương quan Độ tin cậy & Điểm số',
                en: '4. Exam Integrity vs. Score Correlation',
                zh: '4. 考场可信度与成绩相关性',
              })}
            </span>
            <InfoHint
              title={tx({
                vi: 'Kiểm chứng Điểm số vs. Rời màn hình',
                en: 'Score vs. Focus Compliance Check',
                zh: '得分与切屏违规核验',
              })}
              text={tx({
                vi: 'Chia thí sinh theo mức độ tuân thủ quy chế phòng thi để giảng viên kiểm tra xem nhóm có nhiều vi phạm có đạt điểm cao bất thường hay không.',
                en: 'Groups students by proctoring integrity tier so instructors can spot whether high-violation cohorts scored anomalously high.',
                zh: '按考场纪律合规等级分组，协助教师排查高违规群体是否存在异常高分。',
              })}
            />
          </h3>
          <div className="space-y-3 pt-1">
            {data.integrityTiers.map((it) => {
              const pct =
                data.submittedCount > 0
                  ? Math.round((it.count / data.submittedCount) * 100)
                  : 0;
              return (
                <div key={it.label} className="space-y-1.5">
                  <div className="flex items-center justify-between gap-2 text-xs">
                    <span
                      className={`px-2 py-0.5 rounded-full border text-[11px] font-bold ${it.badgeClass}`}
                    >
                      {translateMetricLabel(it.label)}
                    </span>
                    <span className="font-mono text-ink-700 font-bold">
                      {it.count} {tx({ vi: 'SV', en: 'stu.', zh: '人' })} ({pct}%) •{' '}
                      {tx({ vi: 'TB:', en: 'Avg:', zh: '均分：' })}{' '}
                      <strong className="text-ink-900">
                        {it.count > 0 ? `${it.avgScore.toFixed(2)}${tx({ vi: 'đ', en: '', zh: '分' })}` : '—'}
                      </strong>
                    </span>
                  </div>
                  <div className="h-2.5 rounded-full bg-slate-100 overflow-hidden">
                    <div
                      style={{
                        width: `${pct}%`,
                        backgroundColor: it.barColor,
                      }}
                      className="h-full rounded-full transition-all"
                    />
                  </div>
                </div>
              );
            })}
          </div>
          <p className="text-[11px] text-ink-500 pt-1">
            {tx({
              vi: 'Gợi ý: Nếu nhóm Nghi vấn cao có điểm TB cao hơn hẳn nhóm An toàn, thầy/cô nên mở bảng Giám sát để hậu kiểm.',
              en: 'Tip: If the High Risk group averages significantly higher than the Trusted group, open the Live Proctor Log to audit attempts.',
              zh: '提示：如果高风险组平均分明显高于可信组，建议打开实时监考日志进行复核。',
            })}
          </p>
        </div>
      </div>

      {/* Chart 5: Psychometric Item Quadrant (p vs D) */}
      <div className="bg-white rounded-2xl border border-slate-200 shadow-card p-4 sm:p-5 space-y-3">
        <div className="flex flex-wrap items-center justify-between gap-2">
          <h3 className="text-sm font-extrabold text-ink-900 flex items-center gap-1.5">
            <span>
              {tx({
                vi: '5. Biểu đồ Tọa độ Chất lượng Câu hỏi (Độ khó p vs. Độ phân cách D)',
                en: '5. Item Psychometric Quadrant (Difficulty p vs. Discrimination D)',
                zh: '5. 试题质量象限图（难度 p vs. 区分度 D）',
              })}
            </span>
            <InfoHint
              title={tx({
                vi: 'Bản đồ Câu hỏi Chuẩn Khảo thí',
                en: 'Psychometric Item Quality Map',
                zh: '教育测量试题质量分布图',
              })}
              text={tx({
                vi: 'Vùng xanh lá (Tỷ lệ đúng 25%–90% và Độ phân cách D ≥ 0.2) là vùng câu hỏi phân loại thí sinh tốt. Các chấm đỏ nằm ngoài vùng này cần xem xét chỉnh sửa đề hoặc đáp án.',
                en: 'The green zone (p between 25%–90% and Discrimination D ≥ 0.2) contains well-calibrated items. Red dots outside may need stem or answer-key review.',
                zh: '绿色区域（正确率 25%–90% 且区分度 D ≥ 0.2）代表命题质量理想；区域外的红点建议复核题干或参考答案。',
              })}
            />
          </h3>
          <div className="flex flex-wrap items-center gap-3 text-[11px] font-semibold text-ink-600">
            <span className="inline-flex items-center gap-1">
              <span className="w-2.5 h-2.5 rounded-full bg-emerald-500" />{' '}
              {tx({ vi: 'Tốt', en: 'Optimal', zh: '理想' })}
            </span>
            <span className="inline-flex items-center gap-1">
              <span className="w-2.5 h-2.5 rounded-full bg-sky-500" />{' '}
              {tx({ vi: 'Quá dễ', en: 'Too Easy', zh: '过易' })}
            </span>
            <span className="inline-flex items-center gap-1">
              <span className="w-2.5 h-2.5 rounded-full bg-amber-500" />{' '}
              {tx({ vi: 'Phân hóa kém', en: 'Low Discrim.', zh: '区分度低' })}
            </span>
            <span className="inline-flex items-center gap-1">
              <span className="w-2.5 h-2.5 rounded-full bg-rose-500" />{' '}
              {tx({ vi: 'Cần rà soát', en: 'Needs Review', zh: '需复查' })}
            </span>
          </div>
        </div>

        {itemsForChart.length === 0 ? (
          <p className="text-xs text-ink-500 py-3">
            {tx({
              vi: 'Chưa đủ dữ liệu câu hỏi để vẽ tọa độ chất lượng.',
              en: 'Not enough item response data to plot psychometric quadrant yet.',
              zh: '题目作答数据不足，暂无法绘制试题质量象限图。',
            })}
          </p>
        ) : (
          <div className="overflow-x-auto">
            <svg
              viewBox="0 0 600 190"
              className="w-full min-w-[460px] h-48 bg-slate-50/70 rounded-xl border border-slate-200"
            >
              {/* Ideal zone: p in [25, 90], D >= 0.2 */}
              <rect
                x={45 + 0.25 * 520}
                y={15}
                width={(0.9 - 0.25) * 520}
                height={102}
                fill="#dcfce7"
                opacity="0.55"
              />
              <text
                x={45 + 0.52 * 520}
                y={30}
                fontSize="10"
                fontWeight="bold"
                fill="#15803d"
                textAnchor="middle"
              >
                {tx({
                  vi: 'Vùng câu hỏi chuẩn mực (p: 25–90%, D ≥ 0.20)',
                  en: 'Ideal Calibration Zone (p: 25–90%, D ≥ 0.20)',
                  zh: '理想试题标准区间 (p: 25–90%, D ≥ 0.20)',
                })}
              </text>

              {/* Axes */}
              <line x1="45" y1="15" x2="45" y2="160" stroke="#94a3b8" strokeWidth="1" />
              <line x1="45" y1="160" x2="575" y2="160" stroke="#94a3b8" strokeWidth="1" />
              {/* D = 0.2 threshold */}
              <line x1="45" y1="117" x2="575" y2="117" stroke="#64748b" strokeDasharray="4 3" />
              <text x="8" y="22" fontSize="9" fill="#64748b">D=1.0</text>
              <text x="8" y="120" fontSize="9" fill="#64748b">D=0.2</text>
              <text x="8" y="160" fontSize="9" fill="#64748b">D=-0.2</text>
              <text x="45" y="176" fontSize="9" fill="#64748b">0%</text>
              <text x="170" y="176" fontSize="9" fill="#64748b">
                {tx({ vi: '25% (Khó)', en: '25% (Hard)', zh: '25% (较难)' })}
              </text>
              <text x="505" y="176" fontSize="9" fill="#64748b">
                {tx({ vi: '90% (Dễ)', en: '90% (Easy)', zh: '90% (较易)' })}
              </text>
              <text x="558" y="176" fontSize="9" fill="#64748b">100%</text>

              {itemsForChart.map((item) => {
                const pRatio = Math.max(0, Math.min(1, item.correctRatePercent / 100));
                const dVal = item.discriminationIndex ?? 0.25;
                const clampedD = Math.max(-0.2, Math.min(1.0, dVal));
                const cx = 45 + pRatio * 520;
                const cy = 160 - ((clampedD + 0.2) / 1.2) * 145;
                const color =
                  item.statusTag === 'Cần rà soát'
                    ? '#ef4444'
                    : item.statusTag === 'Phân hóa kém'
                      ? '#f59e0b'
                      : item.statusTag === 'Quá dễ'
                        ? '#0ea5e9'
                        : '#10b981';
                return (
                  <circle key={item.questionId} cx={cx} cy={cy} r="6" fill={color} stroke="#ffffff" strokeWidth="1.5">
                    <title>
                      {item.content} | p: {item.correctRatePercent}% | D:{' '}
                      {item.discriminationIndex !== null ? item.discriminationIndex.toFixed(2) : 'N/A'} (
                      {translateMetricLabel(item.statusTag)})
                    </title>
                  </circle>
                );
              })}
            </svg>
          </div>
        )}
      </div>

      {/* Section 6: CLO & Bloom Attainment */}
      {!showingSample && (cloBloomStats.cloRows.length > 0 || cloBloomStats.bloomRows.length > 0) && (
        <div className="bg-white rounded-2xl border border-slate-200 shadow-card p-4 sm:p-5 space-y-4">
          <div className="flex flex-wrap items-center justify-between gap-2">
            <div>
              <h3 className="text-sm font-extrabold text-ink-900">
                {tx({
                  vi: '6. Mức độ Đạt Chuẩn đầu ra (CLO) & Phân tầng Bloom',
                  en: '6. Learning Outcome (CLO) & Bloom Taxonomy Attainment',
                  zh: '6. 课程目标 (CLO) 与布鲁姆认知层次达成度',
                })}
              </h3>
              <p className="text-[11px] text-ink-500">
                {tx({
                  vi: 'Thống kê tỷ lệ điểm đạt được theo từng Chuẩn đầu ra và bậc nhận thức phục vụ kiểm định AUN-QA / Công văn 7991.',
                  en: 'Attainment percentages across Course Learning Outcomes and Bloom cognitive levels for QA accreditation.',
                  zh: '按课程教学目标与认知层次统计得分达成率，服务质量评估认证。',
                })}
              </p>
            </div>
            <button
              type="button"
              onClick={() => void exportCloBloomSpecXlsx(exam, attempts, questions)}
              className="px-3 py-1.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1.5 shadow-xs"
            >
              <Download className="w-3.5 h-3.5" />{' '}
              {tx({
                vi: 'Xuất Bảng đặc tả & CLO (.xlsx)',
                en: 'Export Spec & CLO Matrix (.xlsx)',
                zh: '导出双向细目表与 CLO (.xlsx)',
              })}
            </button>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div className="space-y-2">
              <p className="text-xs font-bold text-ink-700 uppercase tracking-wider">
                {tx({
                  vi: 'Theo Chuẩn đầu ra (CLO)',
                  en: 'By Course Learning Outcome (CLO)',
                  zh: '按课程教学目标 (CLO)',
                })}
              </p>
              {cloBloomStats.cloRows.map((row) => (
                <div key={row.key} className="space-y-1">
                  <div className="flex items-center justify-between text-xs">
                    <span className="font-bold text-ink-800">
                      {row.key === 'CHUA_GAN_CLO'
                        ? tx({ vi: 'Chưa gắn CLO', en: 'Unassigned CLO', zh: '未绑定 CLO' })
                        : row.label}{' '}
                      <span className="font-normal text-ink-500">
                        ({row.questionCount} {tx({ vi: 'câu', en: 'items', zh: '题' })})
                      </span>
                    </span>
                    <span className="font-mono font-bold text-brand-700">{row.attainmentPercent}%</span>
                  </div>
                  <div className="h-2 rounded-full bg-slate-100 overflow-hidden">
                    <div
                      className={`h-full rounded-full ${row.attainmentPercent >= 70 ? 'bg-emerald-500' : row.attainmentPercent >= 50 ? 'bg-amber-500' : 'bg-rose-500'}`}
                      style={{ width: `${Math.min(100, row.attainmentPercent)}%` }}
                    />
                  </div>
                </div>
              ))}
            </div>

            <div className="space-y-2">
              <p className="text-xs font-bold text-ink-700 uppercase tracking-wider">
                {tx({
                  vi: 'Theo Mức độ Bloom',
                  en: 'By Bloom Cognitive Level',
                  zh: '按布鲁姆认知层次',
                })}
              </p>
              {cloBloomStats.bloomRows.map((row) => (
                <div key={row.key} className="space-y-1">
                  <div className="flex items-center justify-between text-xs">
                    <span className="font-bold text-ink-800">
                      {translateBloomLabel(row.key, row.label)}{' '}
                      <span className="font-normal text-ink-500">
                        ({row.questionCount} {tx({ vi: 'câu', en: 'items', zh: '题' })})
                      </span>
                    </span>
                    <span className="font-mono font-bold text-indigo-700">{row.attainmentPercent}%</span>
                  </div>
                  <div className="h-2 rounded-full bg-slate-100 overflow-hidden">
                    <div
                      className="h-full rounded-full bg-indigo-500"
                      style={{ width: `${Math.min(100, row.attainmentPercent)}%` }}
                    />
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

import React, { useEffect, useMemo, useState } from 'react';
import {
  Award,
  CheckCircle2,
  Download,
  Plus,
  Save,
  ShieldCheck,
  Trash2,
} from 'lucide-react';
import { useTranslation } from '../../i18n';
import {
  fetchObeCourseConfig,
  saveObeCourseConfig,
} from '../../services/academyProApi';
import {
  buildObeAccreditationDocxBytes,
  computeObeAttainment,
} from '../../utils/obeAccreditationEngine';
import type {
  CloDefinition,
  ObeCourseConfig,
  ObeCqiAction,
} from '../../types/academyPro';
import type { Course, ExamAttempt, Question } from '../../types/exam';

interface Props {
  selectedCourse: Course | undefined;
  questions: Question[];
  attempts: ExamAttempt[];
}

function buildDefaultObeConfig(courseId: string, questions: Question[]): ObeCourseConfig {
  const discoveredClos = Array.from(
    new Set(
      questions
        .map((q) => (q.cloCode ?? '').trim().toUpperCase())
        .filter(Boolean),
    ),
  ).sort();
  const baseCodes = discoveredClos.length > 0 ? discoveredClos : ['CLO1', 'CLO2', 'CLO3'];
  return {
    courseId,
    programName: 'Economics & Business Administration',
    academicYear: '2026-2027',
    semester: 'HK1',
    accreditationFramework: 'AUN_QA_V4',
    clos: baseCodes.map((code, idx) => ({
      code,
      description: `Learning outcome ${code}`,
      bloomTarget: idx === 0 ? 'UNDERSTAND' : idx === 1 ? 'APPLY' : 'ANALYZE',
      mappedPlos: [{ ploCode: `PLO${idx + 1}`, level: idx === 0 ? 'I' : idx === 1 ? 'R' : 'M', weight: 1 }],
      studentPassThreshold: 60,
      cohortTargetPercent: 70,
    })),
    indirectRatings: [],
    cqiActions: [],
    updatedAt: new Date().toISOString(),
  };
}

export const ObeAccreditationPanel: React.FC<Props> = ({
  selectedCourse,
  questions,
  attempts,
}) => {
  const { tx } = useTranslation();
  const courseId = selectedCourse?.id ?? 'default';
  const [config, setConfig] = useState<ObeCourseConfig>(() =>
    buildDefaultObeConfig(courseId, questions),
  );
  const [saving, setSaving] = useState(false);
  const [savedMsg, setSavedMsg] = useState('');

  useEffect(() => {
    let active = true;
    void fetchObeCourseConfig(courseId).then((loaded) => {
      if (!active) return;
      setConfig(loaded ?? buildDefaultObeConfig(courseId, questions));
    });
    return () => {
      active = false;
    };
  }, [courseId, questions]);

  const { cloResults, ploResults, overallMetCount } = useMemo(
    () => computeObeAttainment(config, questions, attempts),
    [config, questions, attempts],
  );

  const handleSave = async () => {
    setSaving(true);
    setSavedMsg('');
    const res = await saveObeCourseConfig(courseId, config);
    setSaving(false);
    if (res.ok) {
      setConfig(res.config);
      setSavedMsg(
        tx({
          vi: 'Đã lưu cấu hình chuẩn đầu ra OBE & hành động CQI.',
          en: 'Saved OBE CLO-PLO matrix and CQI actions.',
          zh: '已保存 OBE 成果矩阵与 CQI 改进计划。',
        }),
      );
    }
  };

  const handleDownloadDocx = () => {
    const bytes = buildObeAccreditationDocxBytes({
      courseCode: selectedCourse?.code ?? 'COURSE',
      courseName: selectedCourse?.name ?? 'Economics',
      config,
      cloResults,
      ploResults,
    });
    const blob = new Blob([bytes.buffer as ArrayBuffer], {
      type: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `OBE_${selectedCourse?.code ?? 'Course'}_${config.accreditationFramework}.docx`;
    a.click();
    window.setTimeout(() => URL.revokeObjectURL(url), 5000);
  };

  const addClo = () => {
    const nextNum = config.clos.length + 1;
    const next: CloDefinition = {
      code: `CLO${nextNum}`,
      description: `Outcome CLO${nextNum}`,
      bloomTarget: 'ANALYZE',
      mappedPlos: [{ ploCode: `PLO${nextNum}`, level: 'R', weight: 1 }],
      studentPassThreshold: 60,
      cohortTargetPercent: 70,
    };
    setConfig((prev) => ({ ...prev, clos: [...prev.clos, next] }));
  };

  const addCqiAction = (cloCode: string) => {
    const next: ObeCqiAction = {
      cloCode,
      rootCause: '',
      plannedAction: '',
      owner: '',
      targetTerm: config.academicYear,
      status: 'PLANNED',
    };
    setConfig((prev) => ({ ...prev, cqiActions: [...prev.cqiActions, next] }));
  };

  return (
    <div className="space-y-4">
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4">
        <div className="flex flex-wrap items-start justify-between gap-3">
          <div>
            <div className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold mb-1.5">
              <Award className="w-3.5 h-3.5" />
              <span>AACSB AoL · AUN-QA v4.0 (PDCA) · ABET</span>
            </div>
            <h3 className="text-base font-extrabold text-ink-900">
              {tx({
                vi: '13.3 Trung tâm Đo lường Chuẩn đầu ra OBE (CLO–PLO & CQI)',
                en: '13.3 OBE Accreditation Hub (CLO-PLO Direct/Indirect & CQI)',
                zh: '13.3 OBE 成果导向评估与国际认证中心 (CLO-PLO & CQI)',
              })}
            </h3>
            <p className="text-xs text-ink-600 mt-0.5">
              {tx({
                vi: 'Tự động bóc tách điểm thực tế theo từng mã CLO của câu hỏi thi, kết hợp khảo sát gián tiếp của sinh viên và xuất báo cáo kiểm định .docx 1-chạm.',
                en: 'Computes question-level direct CLO attainment, triangulates indirect student surveys, rolls up to PLO, and exports a 1-click .docx accreditation report.',
                zh: '自动按试题 CLO 标签汇总直接达成度，结合学生间接自评并一键导出国际认证 .docx 报告。',
              })}
            </p>
          </div>
          <div className="flex flex-wrap items-center gap-2">
            <button
              type="button"
              onClick={handleSave}
              disabled={saving}
              className="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-ink-800 inline-flex items-center gap-1.5"
            >
              <Save className="w-3.5 h-3.5" />
              <span>{tx({ vi: 'Lưu cấu hình', en: 'Save Matrix', zh: '保存配置' })}</span>
            </button>
            <button
              type="button"
              onClick={handleDownloadDocx}
              className="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center gap-1.5"
            >
              <Download className="w-3.5 h-3.5" />
              <span>
                {tx({
                  vi: 'Xuất Báo cáo AUN-QA (.docx)',
                  en: 'Export AUN-QA Report (.docx)',
                  zh: '导出 AUN-QA 报告 (.docx)',
                })}
              </span>
            </button>
          </div>
        </div>

        {/* Framework & Summary KPIs */}
        <div className="grid grid-cols-1 sm:grid-cols-4 gap-3">
          <div>
            <label className="block text-[11px] font-bold text-ink-600 mb-1">
              {tx({ vi: 'Bộ tiêu chuẩn kiểm định', en: 'Accreditation Standard', zh: '认证标准体系' })}
            </label>
            <select
              value={config.accreditationFramework}
              onChange={(e) =>
                setConfig((prev) => ({
                  ...prev,
                  accreditationFramework: e.target.value as ObeCourseConfig['accreditationFramework'],
                }))
              }
              className="w-full h-9 px-3 rounded-xl border border-slate-200 text-xs font-bold bg-white"
            >
              <option value="AUN_QA_V4">AUN-QA v4.0 (PDCA)</option>
              <option value="AACSB_AOL">AACSB Assurance of Learning</option>
              <option value="ABET">ABET Outcome Standard</option>
            </select>
          </div>
          <div className="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
            <div className="text-[11px] font-bold text-emerald-700">
              {tx({ vi: 'CLO đạt mục tiêu', en: 'CLOs Meeting Target', zh: '达标 CLO 数量' })}
            </div>
            <div className="text-lg font-black text-emerald-900">
              {overallMetCount} / {cloResults.length}
            </div>
          </div>
          <div className="p-3 rounded-xl bg-indigo-50 border border-indigo-200">
            <div className="text-[11px] font-bold text-indigo-700">
              {tx({ vi: 'PLO được ánh xạ', en: 'Mapped PLOs', zh: '关联 PLO 数量' })}
            </div>
            <div className="text-lg font-black text-indigo-900">{ploResults.length}</div>
          </div>
          <div className="p-3 rounded-xl bg-amber-50 border border-amber-200">
            <div className="text-[11px] font-bold text-amber-800">
              {tx({ vi: 'Hành động CQI đã lập', en: 'Logged CQI Actions', zh: '已记录 CQI 行动' })}
            </div>
            <div className="text-lg font-black text-amber-900">{config.cqiActions.length}</div>
          </div>
        </div>

        {savedMsg && (
          <div className="px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-1.5">
            <CheckCircle2 className="w-4 h-4 shrink-0" />
            <span>{savedMsg}</span>
          </div>
        )}
      </div>

      {/* CLO Direct + Indirect Attainment Table */}
      <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-3">
        <div className="flex items-center justify-between">
          <h4 className="text-xs font-extrabold text-ink-800">
            {tx({
              vi: 'Bảng Đo lường Trực tiếp & Gián tiếp theo từng CLO',
              en: 'CLO Direct & Indirect Attainment Matrix',
              zh: '各 CLO 直接与间接达成度评估表',
            })}
          </h4>
          <button
            type="button"
            onClick={addClo}
            className="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-ink-800 inline-flex items-center gap-1"
          >
            <Plus className="w-3.5 h-3.5" />
            <span>{tx({ vi: 'Thêm CLO', en: 'Add CLO', zh: '新增 CLO' })}</span>
          </button>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full text-xs border-collapse">
            <thead>
              <tr className="border-b border-slate-200 text-left text-[11px] text-ink-500">
                <th className="py-2 pr-3">CLO</th>
                <th className="py-2 pr-3">{tx({ vi: 'Mô tả & PLO', en: 'Description & PLO', zh: '描述与 PLO' })}</th>
                <th className="py-2 pr-3">{tx({ vi: 'Trực tiếp (Đạt %)', en: 'Direct Pass %', zh: '直接达标率' })}</th>
                <th className="py-2 pr-3">{tx({ vi: '4 Bậc Năng lực', en: '4 Bands (E/P/D/U)', zh: '四级能力分布' })}</th>
                <th className="py-2 pr-3">{tx({ vi: 'Khảo sát SV (1-5)', en: 'Indirect (1-5)', zh: '学生自评 (1-5)' })}</th>
                <th className="py-2">{tx({ vi: 'Trạng thái', en: 'Status', zh: '状态' })}</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {config.clos.map((clo, idx) => {
                const r = cloResults[idx];
                const ind = config.indirectRatings.find((x) => x.cloCode === clo.code);
                return (
                  <tr key={clo.code + idx} className="align-top">
                    <td className="py-2.5 pr-3 font-extrabold text-brand-700 whitespace-nowrap">
                      {clo.code}
                    </td>
                    <td className="py-2.5 pr-3 min-w-[200px] space-y-1">
                      <input
                        type="text"
                        value={clo.description}
                        onChange={(e) => {
                          const v = e.target.value;
                          setConfig((prev) => ({
                            ...prev,
                            clos: prev.clos.map((c, i) => (i === idx ? { ...c, description: v } : c)),
                          }));
                        }}
                        className="w-full px-2 py-1 rounded-lg border border-slate-200 text-xs"
                      />
                      <div className="text-[10px] text-ink-500">
                        Bloom: <b>{clo.bloomTarget}</b> · PLO:{' '}
                        <b>{clo.mappedPlos.map((m) => `${m.ploCode}(${m.level})`).join(', ')}</b>
                      </div>
                    </td>
                    <td className="py-2.5 pr-3 whitespace-nowrap">
                      <div className="font-extrabold text-ink-900">
                        {r?.cohortPassRatePercent ?? 0}%{' '}
                        <span className="text-[10px] font-normal text-ink-500">
                          (N={r?.assessedStudents ?? 0})
                        </span>
                      </div>
                      <div className="text-[10px] text-ink-500">
                        Target ≥ {clo.cohortTargetPercent}%
                      </div>
                    </td>
                    <td className="py-2.5 pr-3 whitespace-nowrap text-[11px] font-mono">
                      {r
                        ? `${r.bands.exemplary}/${r.bands.proficient}/${r.bands.developing}/${r.bands.unsatisfactory}`
                        : '0/0/0/0'}
                    </td>
                    <td className="py-2.5 pr-3">
                      <input
                        type="number"
                        min={1}
                        max={5}
                        step={0.1}
                        value={ind?.averageLikert5 ?? ''}
                        placeholder="4.2"
                        onChange={(e) => {
                          const val = Number(e.target.value);
                          setConfig((prev) => {
                            const others = prev.indirectRatings.filter((x) => x.cloCode !== clo.code);
                            if (!val) return { ...prev, indirectRatings: others };
                            return {
                              ...prev,
                              indirectRatings: [
                                ...others,
                                { cloCode: clo.code, averageLikert5: val, responsesCount: 30 },
                              ],
                            };
                          });
                        }}
                        className="w-16 px-2 py-1 rounded-lg border border-slate-200 text-xs"
                      />
                    </td>
                    <td className="py-2.5 whitespace-nowrap">
                      {r?.targetMet ? (
                        <span className="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold">
                          {tx({ vi: 'Đạt chuẩn', en: 'MET', zh: '已达标' })}
                        </span>
                      ) : (
                        <button
                          type="button"
                          onClick={() => addCqiAction(clo.code)}
                          className="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold hover:bg-amber-200"
                        >
                          + {tx({ vi: 'Lập CQI', en: 'Add CQI', zh: '添加 CQI' })}
                        </button>
                      )}
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>
      </div>

      {/* CQI / PDCA Loop Actions */}
      {config.cqiActions.length > 0 && (
        <div className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-3">
          <div className="text-xs font-extrabold text-ink-800 flex items-center gap-1.5">
            <ShieldCheck className="w-4 h-4 text-amber-600" />
            <span>
              {tx({
                vi: 'Kế hoạch Cải tiến Liên tục (Closing the CQI / PDCA Loop)',
                en: 'Continuous Quality Improvement Log (Closing the CQI Loop)',
                zh: '持续质量改进闭环记录 (CQI / PDCA)',
              })}
            </span>
          </div>
          {config.cqiActions.map((act, idx) => (
            <div
              key={`${act.cloCode}_${idx}`}
              className="grid grid-cols-1 md:grid-cols-12 gap-2 p-3 rounded-xl bg-amber-50/50 border border-amber-200 items-center"
            >
              <div className="md:col-span-1 font-extrabold text-xs text-amber-900">
                {act.cloCode}
              </div>
              <input
                type="text"
                value={act.rootCause}
                onChange={(e) => {
                  const v = e.target.value;
                  setConfig((prev) => ({
                    ...prev,
                    cqiActions: prev.cqiActions.map((a, i) => (i === idx ? { ...a, rootCause: v } : a)),
                  }));
                }}
                placeholder={tx({ vi: 'Nguyên nhân chưa đạt...', en: 'Root cause...', zh: '未达标原因...' })}
                className="md:col-span-5 px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs bg-white"
              />
              <input
                type="text"
                value={act.plannedAction}
                onChange={(e) => {
                  const v = e.target.value;
                  setConfig((prev) => ({
                    ...prev,
                    cqiActions: prev.cqiActions.map((a, i) => (i === idx ? { ...a, plannedAction: v } : a)),
                  }));
                }}
                placeholder={tx({ vi: 'Hành động cải tiến kỳ tới...', en: 'Planned action for next term...', zh: '下学期改进措施...' })}
                className="md:col-span-5 px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs bg-white"
              />
              <button
                type="button"
                onClick={() =>
                  setConfig((prev) => ({
                    ...prev,
                    cqiActions: prev.cqiActions.filter((_, i) => i !== idx),
                  }))
                }
                className="md:col-span-1 p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg justify-self-end"
              >
                <Trash2 className="w-3.5 h-3.5" />
              </button>
            </div>
          ))}
        </div>
      )}
    </div>
  );
};

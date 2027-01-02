import React, { useMemo, useState } from 'react';
import { AlertCircle, BookMarked, CheckCircle2, ChevronDown, ChevronUp } from 'lucide-react';
import { useTranslation } from '../../i18n';
import { analyzeApa7Compliance } from '../../utils/apa7CoachEngine';

export const LmsApa7CoachWidget: React.FC = () => {
  const { tx } = useTranslation();
  const [open, setOpen] = useState(false);
  const [bodyText, setBodyText] = useState('');
  const [refsText, setRefsText] = useState('');

  const report = useMemo(() => {
    if (!bodyText.trim() && !refsText.trim()) return null;
    return analyzeApa7Compliance(bodyText, refsText);
  }, [bodyText, refsText]);

  return (
    <div className="rounded-2xl border border-indigo-200 bg-indigo-50/40 overflow-hidden">
      <button
        type="button"
        onClick={() => setOpen((v) => !v)}
        className="w-full px-4 py-3 flex items-center justify-between gap-2 text-left hover:bg-indigo-50/80 transition"
      >
        <div className="flex items-center gap-2 min-w-0">
          <BookMarked className="w-4 h-4 text-indigo-600 shrink-0" />
          <div className="min-w-0">
            <div className="text-xs font-extrabold text-indigo-900">
              {tx({
                vi: 'Tự rà chuẩn Trích dẫn APA 7th trước khi nộp bài (Miễn phí, cục bộ)',
                en: 'Pre-Submission APA 7th Citation Coach (Instant & Private)',
                zh: '提交前 APA 第 7 版学术引用自查（本地实时校验）',
              })}
            </div>
            <div className="text-[11px] text-indigo-700 truncate">
              {tx({
                vi: 'Kiểm tra trích dẫn thiếu trong References, dấu "&" vs "and", et al. và định dạng DOI.',
                en: 'Checks missing references, "&" vs "and", 3+ author et al., and https://doi.org/ formatting.',
                zh: '自动检查正文与参考文献对照、& 与 and 用法、et al. 缩写及 DOI 格式。',
              })}
            </div>
          </div>
        </div>
        {open ? (
          <ChevronUp className="w-4 h-4 text-indigo-600 shrink-0" />
        ) : (
          <ChevronDown className="w-4 h-4 text-indigo-600 shrink-0" />
        )}
      </button>

      {open && (
        <div className="p-4 pt-2 border-t border-indigo-200/70 space-y-3 bg-white">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
              <label className="block text-[11px] font-bold text-ink-600 mb-1">
                {tx({ vi: 'Dán đoạn nội dung có trích dẫn', en: 'Paste manuscript excerpt', zh: '粘贴含引用的正文段落' })}
              </label>
              <textarea
                rows={4}
                value={bodyText}
                onChange={(e) => setBodyText(e.target.value)}
                placeholder="(Smith, 2024) ..."
                className="w-full p-2.5 rounded-xl border border-slate-200 text-xs"
              />
            </div>
            <div>
              <label className="block text-[11px] font-bold text-ink-600 mb-1">
                {tx({ vi: 'Dán danh mục Tài liệu tham khảo (References)', en: 'Paste References list', zh: '粘贴参考文献列表' })}
              </label>
              <textarea
                rows={4}
                value={refsText}
                onChange={(e) => setRefsText(e.target.value)}
                placeholder="Smith, J. (2024). Title. https://doi.org/..."
                className="w-full p-2.5 rounded-xl border border-slate-200 text-xs"
              />
            </div>
          </div>

          {report && (
            <div className="space-y-2">
              <div className="flex items-center justify-between text-xs font-extrabold">
                <span>
                  {tx({ vi: 'Điểm sẵn sàng APA 7', en: 'APA 7 Readiness Score', zh: 'APA 7 合规评分' })}:{' '}
                  <span className="text-brand-700">{report.readinessScore}/100</span>
                </span>
                <span className="text-ink-500">
                  {report.inTextCitationsCount} citations · {report.referencesCount} refs
                </span>
              </div>
              {report.diagnostics.length === 0 ? (
                <div className="px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-1.5">
                  <CheckCircle2 className="w-4 h-4 shrink-0" />
                  <span>
                    {tx({ vi: 'Chuẩn APA 7 — không phát hiện lỗi!', en: 'Looks great — zero APA 7 issues found!', zh: '符合 APA 7 规范，未发现格式错误！' })}
                  </span>
                </div>
              ) : (
                report.diagnostics.map((d) => (
                  <div
                    key={d.id}
                    className="p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-950 text-xs flex items-start gap-2"
                  >
                    <AlertCircle className="w-4 h-4 text-amber-700 shrink-0 mt-0.5" />
                    <div>
                      <div className="font-bold">{tx(d.message)}</div>
                      <div className="text-[11px] opacity-85">{tx(d.suggestion)}</div>
                    </div>
                  </div>
                ))
              )}
            </div>
          )}
        </div>
      )}
    </div>
  );
};

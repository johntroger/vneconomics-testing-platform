import React, { useMemo } from 'react';
import { Link } from 'react-router-dom';
import { ArrowUpRight, BookOpen, Compass, Gamepad2, Sparkles } from 'lucide-react';
import { useTranslation } from '../../i18n';
import type { LmsCatalogCourse } from '../../types/lms';
import { getSiteBalancedGraph } from '../../utils/internalLinkCatalog';
import {
  canonicalizeInternalPath,
  type InternalLinkNode,
  type LinkLang,
  type LinkSilo,
} from '../../utils/internalLinkEngine';

interface RelatedInternalLinksProps {
  /** Canonical path of the current page, e.g. '/lms/MACRO1', '/minigame/wheel', '/huong-dan' */
  currentPath: string;
  /** Optional live LMS courses fetched from API so future courses join the graph immediately */
  dynamicCourses?: LmsCatalogCourse[];
  /** Visual variant: 'default' for light pages, 'stage-dark' for minigame stage */
  variant?: 'default' | 'stage-dark';
  /** Max primary related links to display (default 4) */
  maxRelated?: number;
  /** Max cross-silo bridge links to display (default 2) */
  maxCrossSilo?: number;
  className?: string;
}

const SILO_BADGE: Record<LinkSilo, { vi: string; en: string; zh: string }> = {
  COURSE: { vi: 'Khóa học Mở', en: 'Open Course', zh: '开放课程' },
  MINIGAME: { vi: 'Minigame', en: 'Minigame', zh: '课堂小游戏' },
  TOOL: { vi: 'Công cụ Lớp học', en: 'Classroom Tool', zh: '课堂工具' },
  HUB: { vi: 'Trung tâm', en: 'Platform Hub', zh: '平台中心' },
};

const SiloIcon: React.FC<{ silo: LinkSilo; className?: string }> = ({ silo, className }) => {
  if (silo === 'COURSE') return <BookOpen className={className} />;
  if (silo === 'MINIGAME') return <Gamepad2 className={className} />;
  return <Compass className={className} />;
};

/**
 * Layer 2 Balanced Recommendation & Cross-Silo Bridge Strip.
 * Displays semantically related items balanced with soft in-degree penalty + zero-orphan rescue.
 */
export const RelatedInternalLinks: React.FC<RelatedInternalLinksProps> = ({
  currentPath,
  dynamicCourses,
  variant = 'default',
  maxRelated = 4,
  maxCrossSilo = 2,
  className = '',
}) => {
  const { lang: currentLang, tx } = useTranslation();
  const lang: LinkLang = currentLang === 'en' || currentLang === 'zh' ? currentLang : 'vi';

  const { relatedNodes, bridgeNodes } = useMemo(() => {
    const canon = canonicalizeInternalPath(currentPath);
    const { graph, nodeMap } = getSiteBalancedGraph(dynamicCourses);
    const primary = (graph.edges[canon] || [])
      .slice(0, maxRelated)
      .map((rec) => nodeMap.get(rec.path))
      .filter((n): n is InternalLinkNode => Boolean(n));
    const bridges = (graph.crossSilo[canon] || [])
      .slice(0, maxCrossSilo)
      .map((rec) => nodeMap.get(rec.path))
      .filter((n): n is InternalLinkNode => Boolean(n));
    return { relatedNodes: primary, bridgeNodes: bridges };
  }, [currentPath, dynamicCourses, maxRelated, maxCrossSilo]);

  if (relatedNodes.length === 0 && bridgeNodes.length === 0) return null;

  if (variant === 'stage-dark') {
    return (
      <section
        aria-label={tx({
          vi: 'Trò chơi tương tự và công cụ lớp học',
          en: 'Similar games and classroom tools',
          zh: '相似小游戏与课堂工具',
        })}
        className={`w-full rounded-2xl border border-white/10 bg-black/25 backdrop-blur-md px-3.5 py-3 space-y-2.5 ${className}`}
      >
        <div className="flex flex-wrap items-center justify-between gap-2">
          <div className="flex items-center gap-1.5 text-xs font-extrabold text-amber-200/95">
            <Sparkles className="w-3.5 h-3.5 text-amber-300" />
            <span>
              {tx({
                vi: 'Đổi gió nhanh với trò chơi & công cụ liên quan',
                en: 'Explore related games & classroom tools',
                zh: '快速切换相关小游戏与课堂工具',
              })}
            </span>
          </div>
          <Link
            to="/minigame"
            className="text-[11px] font-bold text-sky-300 hover:text-sky-200 inline-flex items-center gap-1"
          >
            <span>
              {tx({ vi: 'Tất cả 54+ Minigame', en: 'All 54+ Minigames', zh: '全部 54+ 款小游戏' })}
            </span>
            <ArrowUpRight className="w-3 h-3" />
          </Link>
        </div>

        <div className="flex flex-wrap gap-2">
          {relatedNodes.map((node) => (
            <Link
              key={node.path}
              to={node.path}
              data-internal-link="true"
              className="group inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 text-xs font-semibold text-white/95 transition"
            >
              <SiloIcon silo={node.silo} className="w-3.5 h-3.5 text-amber-300 shrink-0" />
              <span className="truncate max-w-[190px]">
                {node.shortTitle?.[lang] || node.title[lang]}
              </span>
            </Link>
          ))}
          {bridgeNodes.map((node) => (
            <Link
              key={node.path}
              to={node.path}
              data-internal-link="true"
              className="group inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-indigo-500/20 hover:bg-indigo-500/35 border border-indigo-400/30 text-xs font-semibold text-indigo-100 transition"
            >
              <SiloIcon silo={node.silo} className="w-3.5 h-3.5 text-indigo-300 shrink-0" />
              <span className="truncate max-w-[200px]">
                {node.shortTitle?.[lang] || node.title[lang]}
              </span>
            </Link>
          ))}
        </div>
      </section>
    );
  }

  return (
    <section
      aria-label={tx({
        vi: 'Nội dung & Công cụ liên quan',
        en: 'Related Content & Classroom Tools',
        zh: '相关内容与课堂工具',
      })}
      className={`rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs space-y-4 ${className}`}
    >
      <div className="flex flex-wrap items-center justify-between gap-2">
        <div className="flex items-center gap-2">
          <span className="w-7 h-7 rounded-lg bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center">
            <Sparkles className="w-4 h-4" />
          </span>
          <div>
            <h2 className="text-sm sm:text-base font-extrabold text-ink-900">
              {tx({
                vi: 'Gợi ý khám phá tiếp theo',
                en: 'Recommended Next Explorations',
                zh: '推荐继续探索',
              })}
            </h2>
            <p className="text-[11px] text-ink-500">
              {tx({
                vi: 'Liên kết ngữ nghĩa tự động theo chủ đề và hệ sinh thái học tập VNEconomics',
                en: 'Semantic recommendations across related courses and classroom tools',
                zh: '按主题语义智能关联的相关课程与课堂互动工具',
              })}
            </p>
          </div>
        </div>
      </div>

      {relatedNodes.length > 0 && (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
          {relatedNodes.map((node) => (
            <Link
              key={node.path}
              to={node.path}
              data-internal-link="true"
              className="group flex flex-col justify-between rounded-xl border border-slate-200 bg-slate-50/60 hover:bg-indigo-50/50 hover:border-indigo-300 p-3.5 transition-all"
            >
              <div className="space-y-1.5">
                <div className="flex items-center justify-between gap-2">
                  <span className="inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wide text-indigo-700 bg-indigo-50 border border-indigo-200/80 px-2 py-0.5 rounded-full">
                    <SiloIcon silo={node.silo} className="w-3 h-3" />
                    {tx(SILO_BADGE[node.silo])}
                  </span>
                  <ArrowUpRight className="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 transition-colors shrink-0" />
                </div>
                <p className="text-xs sm:text-sm font-bold text-ink-900 group-hover:text-indigo-800 line-clamp-2">
                  {node.shortTitle?.[lang] || node.title[lang]}
                </p>
                <p className="text-[11px] text-ink-500 line-clamp-2 leading-relaxed">
                  {node.description[lang]}
                </p>
              </div>
            </Link>
          ))}
        </div>
      )}

      {bridgeNodes.length > 0 && (
        <div className="pt-2 border-t border-slate-100 flex flex-wrap items-center gap-2">
          <span className="text-[11px] font-bold text-ink-500 mr-1">
            {tx({
              vi: 'Kết nối hệ sinh thái:',
              en: 'Ecosystem bridges:',
              zh: '生态延伸工具：',
            })}
          </span>
          {bridgeNodes.map((node) => (
            <Link
              key={node.path}
              to={node.path}
              data-internal-link="true"
              className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 hover:border-indigo-300 text-xs font-semibold text-ink-700 hover:text-indigo-700 transition-colors"
            >
              <SiloIcon silo={node.silo} className="w-3.5 h-3.5 text-indigo-500 shrink-0" />
              <span>{node.shortTitle?.[lang] || node.title[lang]}</span>
              <ArrowUpRight className="w-3 h-3 opacity-60" />
            </Link>
          ))}
        </div>
      )}
    </section>
  );
};

import React, { useMemo } from 'react';
import { Link } from 'react-router-dom';
import {
  AlertTriangle,
  BookOpen,
  Calculator,
  ExternalLink,
  Lightbulb,
  Quote,
} from 'lucide-react';
import { MathText } from '../common/MathText';
import { tx, useTranslation } from '../../i18n';
import { getSiteLexiconTrie } from '../../utils/internalLinkCatalog';
import {
  autoLinkPlainText,
  createLinkBudget,
  type LexiconTrie,
  type LinkBudgetState,
  type LinkLang,
} from '../../utils/internalLinkEngine';
import {
  parseRichBlocks,
  parseRichInline,
  type RichBlock,
  type RichCalloutVariant,
  type RichInlineNode,
} from '../../utils/lmsRichContentParser';

interface LmsRichContentProps {
  text: string;
  className?: string;
  /** Canonical path of current course/page to enable Layer 1 contextual internal linking */
  selfPath?: string;
  /** Max contextual links inserted per lesson block (default 4) */
  maxInternalLinks?: number;
}

interface ContextualLinkCtx {
  trie: LexiconTrie;
  budget: LinkBudgetState;
}

const CALLOUT_STYLES: Record<
  RichCalloutVariant,
  {
    wrapper: string;
    titleColor: string;
    defaultTitle: { vi: string; en: string; zh: string };
    Icon: React.FC<{ className?: string }>;
  }
> = {
  NOTE: {
    wrapper: 'bg-indigo-50/70 border-indigo-400 text-ink-800',
    titleColor: 'text-indigo-800',
    defaultTitle: { vi: 'Ghi chú học thuật', en: 'Academic note', zh: '学术笔记' },
    Icon: BookOpen,
  },
  TIP: {
    wrapper: 'bg-emerald-50/70 border-emerald-400 text-ink-800',
    titleColor: 'text-emerald-800',
    defaultTitle: { vi: 'Mẹo học & Góc nhìn thực tiễn', en: 'Study tip & real-world view', zh: '学习技巧与现实视角' },
    Icon: Lightbulb,
  },
  WARNING: {
    wrapper: 'bg-amber-50/80 border-amber-400 text-ink-800',
    titleColor: 'text-amber-900',
    defaultTitle: { vi: 'Lưu ý & Lỗi hay gặp khi thi', en: 'Watch out: common exam mistakes', zh: '注意：考试常见错误' },
    Icon: AlertTriangle,
  },
  EXAMPLE: {
    wrapper: 'bg-sky-50/75 border-sky-400 text-ink-800',
    titleColor: 'text-sky-900',
    defaultTitle: { vi: 'Ví dụ tính toán có lời giải', en: 'Worked example', zh: '例题详解' },
    Icon: Calculator,
  },
  QUOTE: {
    wrapper: 'bg-slate-50 border-slate-400 text-ink-700 italic',
    titleColor: 'text-slate-700 not-italic',
    defaultTitle: { vi: 'Trích dẫn kinh điển', en: 'Classic quotation', zh: '经典引文' },
    Icon: Quote,
  },
};

const renderInlineNodes = (
  nodes: RichInlineNode[],
  keyPrefix: string,
  linkCtx?: ContextualLinkCtx,
): React.ReactNode =>
  nodes.map((node, idx) => {
    const key = `${keyPrefix}-${idx}`;
    switch (node.type) {
      case 'text': {
        if (!linkCtx || linkCtx.budget.totalLinked >= linkCtx.budget.maxLinks) {
          return <React.Fragment key={key}>{node.value}</React.Fragment>;
        }
        const segs = autoLinkPlainText(node.value, linkCtx.trie, linkCtx.budget);
        return (
          <React.Fragment key={key}>
            {segs.map((seg, sIdx) =>
              seg.type === 'text' ? (
                <React.Fragment key={`${key}-t-${sIdx}`}>{seg.value}</React.Fragment>
              ) : (
                <Link
                  key={`${key}-il-${sIdx}`}
                  to={seg.href}
                  title={seg.title}
                  data-internal-link="true"
                  className="font-semibold text-indigo-700 underline decoration-indigo-300/80 underline-offset-2 hover:text-indigo-900 hover:decoration-indigo-600 transition-colors"
                >
                  {seg.label}
                </Link>
              ),
            )}
          </React.Fragment>
        );
      }
      case 'math':
        return (
          <MathText
            key={key}
            text={node.display ? `$$${node.value}$$` : `$${node.value}$`}
          />
        );
      case 'bold':
        return (
          <strong key={key} className="font-bold text-ink-900">
            {/* Layer 1 guardrail: never insert internal links inside <strong> */}
            {renderInlineNodes(node.children, key)}
          </strong>
        );
      case 'italic':
        return (
          <em key={key} className="italic text-ink-700">
            {renderInlineNodes(node.children, key, linkCtx)}
          </em>
        );
      case 'strike':
        return (
          <del key={key} className="line-through text-ink-400">
            {renderInlineNodes(node.children, key)}
          </del>
        );
      case 'code':
        return (
          <code
            key={key}
            className="px-1.5 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-[0.88em] font-mono [font-variant-ligatures:none] text-indigo-700"
          >
            {node.value}
          </code>
        );
      case 'link':
        return (
          <a
            key={key}
            href={node.href}
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-1 font-semibold text-indigo-700 underline decoration-indigo-300 underline-offset-2 hover:text-indigo-900 hover:decoration-indigo-600 transition-colors break-words"
          >
            <span>{node.label}</span>
            <ExternalLink className="w-3.5 h-3.5 shrink-0 inline-block opacity-75" />
          </a>
        );
      default:
        return null;
    }
  });

const InlineText: React.FC<{
  text: string;
  keyPrefix: string;
  linkCtx?: ContextualLinkCtx;
}> = ({ text, keyPrefix, linkCtx }) => {
  const nodes = useMemo(() => parseRichInline(text), [text]);
  return <>{renderInlineNodes(nodes, keyPrefix, linkCtx)}</>;
};

const renderBlock = (
  block: RichBlock,
  idx: number,
  linkCtx?: ContextualLinkCtx,
): React.ReactNode => {
  const key = `blk-${idx}`;
  switch (block.type) {
    case 'heading': {
      if (block.level === 1) {
        return (
          <h2
            key={key}
            className="text-lg sm:text-xl font-extrabold text-ink-900 pt-2 pb-1.5 border-b border-slate-200"
          >
            <InlineText text={block.text} keyPrefix={key} />
          </h2>
        );
      }
      if (block.level === 2) {
        return (
          <h3
            key={key}
            className="text-base sm:text-lg font-extrabold text-ink-900 pt-2 flex items-center gap-2"
          >
            <span className="w-1 h-5 rounded-full bg-indigo-500 shrink-0" aria-hidden="true" />
            <span>
              <InlineText text={block.text} keyPrefix={key} />
            </span>
          </h3>
        );
      }
      return (
        <h4 key={key} className="text-sm sm:text-base font-bold text-indigo-950 pt-1.5">
          <InlineText text={block.text} keyPrefix={key} />
        </h4>
      );
    }

    case 'callout': {
      const style = CALLOUT_STYLES[block.variant];
      const Icon = style.Icon;
      return (
        <div
          key={key}
          className={`rounded-2xl border-l-4 px-4 py-3.5 shadow-2xs space-y-1.5 ${style.wrapper}`}
        >
          <div className={`flex items-center gap-2 text-xs sm:text-sm font-extrabold ${style.titleColor}`}>
            <Icon className="w-4 h-4 shrink-0" />
            <span>{block.title || tx(style.defaultTitle)}</span>
          </div>
          {block.lines.length > 0 && (
            <div className="space-y-1 text-sm leading-relaxed">
              {block.lines.map((ln, lIdx) =>
                ln.trim() ? (
                  <p key={`${key}-l-${lIdx}`}>
                    <InlineText text={ln} keyPrefix={`${key}-l-${lIdx}`} linkCtx={linkCtx} />
                  </p>
                ) : (
                  <div key={`${key}-l-${lIdx}`} className="h-1" />
                ),
              )}
            </div>
          )}
        </div>
      );
    }

    case 'blockquote':
      return (
        <blockquote
          key={key}
          className="border-l-4 border-indigo-400 bg-indigo-50/40 rounded-r-xl px-4 py-3 text-sm text-ink-700 italic space-y-1"
        >
          {block.lines.map((ln, lIdx) => (
            <p key={`${key}-q-${lIdx}`} className="leading-relaxed">
              <InlineText text={ln} keyPrefix={`${key}-q-${lIdx}`} />
            </p>
          ))}
        </blockquote>
      );

    case 'ul':
      return (
        <ul key={key} className="space-y-1.5 pl-1">
          {block.items.map((item, iIdx) => (
            <li key={`${key}-u-${iIdx}`} className="flex items-start gap-2.5 leading-relaxed">
              <span
                className="w-1.5 h-1.5 rounded-full bg-indigo-500 mt-2 shrink-0"
                aria-hidden="true"
              />
              <span className="flex-1 min-w-0">
                <InlineText text={item} keyPrefix={`${key}-u-${iIdx}`} linkCtx={linkCtx} />
              </span>
            </li>
          ))}
        </ul>
      );

    case 'ol':
      return (
        <ol key={key} className="space-y-1.5 list-decimal pl-5 marker:font-bold marker:text-indigo-600">
          {block.items.map((item, iIdx) => (
            <li key={`${key}-o-${iIdx}`} className="leading-relaxed pl-1">
              <InlineText text={item} keyPrefix={`${key}-o-${iIdx}`} linkCtx={linkCtx} />
            </li>
          ))}
        </ol>
      );

    case 'table':
      return (
        <div key={key} className="overflow-x-auto rounded-xl border border-slate-200 bg-white">
          <table className="w-full text-xs sm:text-sm text-left border-collapse">
            <thead>
              <tr className="bg-slate-50 border-b border-slate-200">
                {block.headers.map((h, hIdx) => (
                  <th key={`${key}-th-${hIdx}`} className="px-3.5 py-2.5 font-extrabold text-ink-900">
                    <InlineText text={h} keyPrefix={`${key}-th-${hIdx}`} />
                  </th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {block.rows.map((row, rIdx) => (
                <tr key={`${key}-tr-${rIdx}`} className="hover:bg-slate-50/70">
                  {row.map((cell, cIdx) => (
                    <td key={`${key}-td-${rIdx}-${cIdx}`} className="px-3.5 py-2.5 text-ink-700 align-top">
                      <InlineText text={cell} keyPrefix={`${key}-td-${rIdx}-${cIdx}`} />
                    </td>
                  ))}
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      );

    case 'code':
      return (
        <pre
          key={key}
          tabIndex={0}
          className="overflow-x-auto rounded-xl bg-slate-900 text-slate-100 px-4 py-3.5 text-xs sm:text-[13px] leading-relaxed font-mono [font-variant-ligatures:none]"
        >
          <code>{block.code}</code>
        </pre>
      );

    case 'hr':
      return <hr key={key} className="border-t border-slate-200 my-2" />;

    case 'paragraph':
      return (
        <p key={key} className="leading-relaxed whitespace-pre-line">
          <InlineText text={block.text} keyPrefix={key} linkCtx={linkCtx} />
        </p>
      );

    default:
      return null;
  }
};

const LmsRichContentInner: React.FC<LmsRichContentProps> = ({
  text,
  className = '',
  selfPath,
  maxInternalLinks = 4,
}) => {
  const { lang: currentLang } = useTranslation();
  const lang: LinkLang = currentLang === 'en' || currentLang === 'zh' ? currentLang : 'vi';
  const blocks = useMemo(() => parseRichBlocks(text), [text]);
  if (blocks.length === 0) return null;

  const linkCtx: ContextualLinkCtx | undefined = selfPath
    ? {
        trie: getSiteLexiconTrie(lang),
        budget: createLinkBudget(selfPath, maxInternalLinks, 2),
      }
    : undefined;

  return (
    <div className={`space-y-3 text-sm sm:text-[15px] text-ink-800 ${className}`}>
      {blocks.map((block, idx) => renderBlock(block, idx, linkCtx))}
    </div>
  );
};

export const LmsRichContent = React.memo(LmsRichContentInner);

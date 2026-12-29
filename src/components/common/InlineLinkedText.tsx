import React, { useMemo } from 'react';
import { Link } from 'react-router-dom';
import { useTranslation } from '../../i18n';
import { getSiteLexiconTrie } from '../../utils/internalLinkCatalog';
import {
  autoLinkPlainText,
  createLinkBudget,
  type LinkBudgetState,
  type LinkLang,
} from '../../utils/internalLinkEngine';

interface InlineLinkedTextProps {
  text: string;
  selfPath?: string;
  maxLinks?: number;
  maxPerBlock?: number;
  /** Optional shared budget across sibling paragraphs/items */
  budget?: LinkBudgetState;
  linkClassName?: string;
}

/**
 * Layer 1 Contextual Auto-Linker for plain text segments.
 * Uses the Longest-Match-First Trie with Smart Word Boundaries and SPA `<Link>` navigation.
 */
export const InlineLinkedText: React.FC<InlineLinkedTextProps> = ({
  text,
  selfPath,
  maxLinks = 3,
  maxPerBlock = 2,
  budget,
  linkClassName = 'font-semibold text-indigo-700 underline decoration-indigo-300/80 underline-offset-2 hover:text-indigo-900 hover:decoration-indigo-600 transition-colors',
}) => {
  const { lang: currentLang } = useTranslation();
  const lang: LinkLang = currentLang === 'en' || currentLang === 'zh' ? currentLang : 'vi';

  const segments = useMemo(() => {
    if (!text) return [];
    const trie = getSiteLexiconTrie(lang);
    const activeBudget = budget ?? createLinkBudget(selfPath, maxLinks, maxPerBlock);
    return autoLinkPlainText(text, trie, activeBudget);
  }, [text, lang, selfPath, maxLinks, maxPerBlock, budget]);

  return (
    <>
      {segments.map((seg, idx) =>
        seg.type === 'text' ? (
          <React.Fragment key={idx}>{seg.value}</React.Fragment>
        ) : (
          <Link
            key={`${seg.href}-${idx}`}
            to={seg.href}
            title={seg.title}
            data-internal-link="true"
            className={linkClassName}
          >
            {seg.label}
          </Link>
        ),
      )}
    </>
  );
};

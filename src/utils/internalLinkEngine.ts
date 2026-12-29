/**
 * Two-Layer Hybrid Internal Linking Engine (Zero-DOM, Deterministic, Trilingual vi/en/zh)
 *
 * Layer 1 (Contextual Auto-Linker):
 *   Entity Lexicon + Zero False-Positive Guardrails + Longest-Match-First Trie
 *   + Smart Word Boundaries + HTML/PlainText AST Safe Scanner + Link Budget.
 *
 * Layer 2 (Balanced Similarity Graph + Cross-Silo Bridges):
 *   Unified TF-IDF Sparse Vectors (Inverted Index, top-32 L2-normalized) + Facet Overlap
 *   + Soft In-Degree Penalty ln(1 + inDegree) + Zero-Orphan Rescue + Cross-Silo Bridges.
 */

export type LinkLang = 'vi' | 'en' | 'zh';
export type LinkSilo = 'HUB' | 'TOOL' | 'COURSE' | 'MINIGAME';

export interface InternalLinkNode {
  /** Canonical path starting with '/', e.g. '/lms/MACRO1', '/minigame/wheel', '/poll' */
  path: string;
  silo: LinkSilo;
  /** Group / category within the silo, e.g. 'ECONOMICS', 'WHEEL_AIM', 'PLATFORM' */
  group: string;
  title: Record<LinkLang, string>;
  shortTitle?: Partial<Record<LinkLang, string>>;
  description: Record<LinkLang, string>;
  tags: string[];
  /** Optional quality / flagship score in [0, 1] */
  quality?: number;
  /** Optional progression series, e.g. 'ENGLISH_LEVEL' with sequenceOrder 1..6 */
  sequenceGroup?: string;
  sequenceOrder?: number;
  extraText?: Partial<Record<LinkLang, string>>;
}

export interface StrategicConcept {
  term: string;
  href: string;
  priority?: number;
  caseSensitive?: boolean;
  title?: string;
}

export interface LexiconEntry {
  term: string;
  href: string;
  priority: number;
  caseSensitive: boolean;
  title?: string;
}

export interface LexiconTrieNode {
  children: Map<string, LexiconTrieNode>;
  entries: LexiconEntry[];
}

export interface LexiconTrie {
  root: LexiconTrieNode;
  entryCount: number;
}

export type InlineLinkSegment =
  | { type: 'text'; value: string }
  | { type: 'link'; label: string; href: string; title?: string };

export interface LinkBudgetState {
  seenTargets: Set<string>;
  totalLinked: number;
  maxLinks: number;
  maxPerBlock: number;
}

export interface GraphRecommendation {
  path: string;
  score: number;
  reason: 'RELATED' | 'CROSS_SILO' | 'RESCUE';
}

export interface BalancedGraphStats {
  nodeCount: number;
  edgeCount: number;
  crossSiloCount: number;
  minInDegree: number;
  medianInDegree: number;
  maxInDegree: number;
  orphanCount: number;
}

export interface BalancedLinkGraph {
  /** Primary same-silo (or hub) related links per canonical path */
  edges: Record<string, GraphRecommendation[]>;
  /** Cross-silo bridges (e.g. Course <-> Tool/Minigame, Minigame <-> Tool/Course) */
  crossSilo: Record<string, GraphRecommendation[]>;
  /** Combined incoming link count (edges + crossSilo) per canonical path */
  inDegree: Record<string, number>;
  stats: BalancedGraphStats;
}

// ---------------------------------------------------------------------------
// 1. Canonical Route Normalization & Deterministic Hashing
// ---------------------------------------------------------------------------

/** Legacy/redirect aliases normalized so the engine NEVER emits 301/redirect links. */
export const ROUTE_ALIASES: Record<string, string> = {
  '/on-tap': '/lms',
  '/guide': '/huong-dan',
  '/passport': '/tra-cuu',
  '/gioi-thieu': '/founder',
};

export function canonicalizeInternalPath(rawPath: string): string {
  if (!rawPath) return '/';
  let p = rawPath.trim();
  // Strip origin if full URL on same domain
  p = p.replace(/^https?:\/\/[^/]+/i, '');
  // Strip query and hash for canonical comparison
  const qIdx = p.indexOf('?');
  if (qIdx >= 0) p = p.slice(0, qIdx);
  const hIdx = p.indexOf('#');
  if (hIdx >= 0) p = p.slice(0, hIdx);
  if (!p.startsWith('/')) p = `/${p}`;
  if (p.length > 1 && p.endsWith('/')) p = p.slice(0, -1);
  // Normalize /lms/<joinCode> joinCode to uppercase
  if (p.startsWith('/lms/') && p.length > 5) {
    p = `/lms/${p.slice(5).toUpperCase()}`;
  }
  const lower = p.toLowerCase();
  if (ROUTE_ALIASES[lower]) return ROUTE_ALIASES[lower];
  return p;
}

/** Deterministic FNV-1a 32-bit hash */
export function fnv1a32(input: string): number {
  let hash = 0x811c9dc5;
  for (let i = 0; i < input.length; i++) {
    hash ^= input.charCodeAt(i);
    hash = Math.imul(hash, 0x01000193);
  }
  return hash >>> 0;
}

/** Deterministic tie-breaker in [0, 1) */
export function detHash01(u: string, v: string): number {
  return fnv1a32(`${u}=>${v}`) / 0xffffffff;
}

// ---------------------------------------------------------------------------
// 2. Layer 1: Entity Lexicon, Guardrails, Longest-Match-First Trie & AST Scanner
// ---------------------------------------------------------------------------

const VI_DIACRITIC_RE =
  /[àáạảãâầấậẩẫăằắặẳẵèéẹẻẽêềếệểễìíịỉĩòóọỏõôồốộổỗơờớợởỡùúụủũưừứựửữỳýỵỷỹđÀÁẠẢÃÂẦẤẬẨẪĂẰẮẶẲẴÈÉẸẺẼÊỀẾỆỂỄÌÍỊỈĨÒÓỌỎÕÔỒỐỘỔỖƠỜỚỢỞỠÙÚỤỦŨƯỪỨỰỬỮỲÝỴỶỸĐ]/;
const CJK_RE = /[\u4e00-\u9fff]/;

export const AMBIGUOUS_STOPLIST = new Set<string>([
  // Common English ambiguous words
  'act', 'age', 'all', 'app', 'art', 'box', 'cap', 'cat', 'class', 'cloud',
  'code', 'continue', 'course', 'data', 'doc', 'docs', 'egg', 'exam', 'excel',
  'flow', 'free', 'game', 'games', 'gold', 'guide', 'hand', 'home', 'hub',
  'info', 'jan', 'law', 'lens', 'link', 'live', 'lms', 'map', 'match', 'new',
  'open', 'order', 'outline', 'pair', 'pass', 'peer', 'pin', 'plane', 'play',
  'point', 'points', 'poll', 'portal', 'pot', 'quiz', 'race', 'rank', 'risk',
  'scan', 'score', 'slot', 'star', 'test', 'team', 'time', 'tool', 'tools',
  'tour', 'turn', 'user', 'verify', 'vote', 'wheel', 'whisper', 'word', 'work',
  // Common Vietnamese ambiguous short words
  'bài', 'bạn', 'bảng', 'câu', 'chơi', 'chọn', 'công cụ', 'điểm', 'đề', 'đua',
  'giảng viên', 'học', 'học phần', 'hướng dẫn', 'khóa học', 'kiểm tra', 'lớp',
  'lớp học', 'mã', 'môn', 'môn học', 'người', 'nhóm', 'ôn tập', 'phòng',
  'sinh viên', 'sổ điểm', 'thi', 'trang', 'trang chủ', 'trò chơi', 'vòng',
  // Common Chinese ambiguous short words
  '课程', '考试', '学生', '教师', '首页', '工具', '游戏', '指南', '班级', '成绩', '测验',
]);

export function isTermLanguagePure(term: string, lang: LinkLang): boolean {
  const trimmed = term.trim();
  if (!trimmed) return false;
  if (lang === 'en') {
    return !VI_DIACRITIC_RE.test(trimmed) && !CJK_RE.test(trimmed);
  }
  if (lang === 'zh') {
    return !VI_DIACRITIC_RE.test(trimmed);
  }
  // vi: disallow CJK characters
  return !CJK_RE.test(trimmed);
}

function isCjkChar(ch: string): boolean {
  if (!ch) return false;
  const code = ch.charCodeAt(0);
  return code >= 0x4e00 && code <= 0x9fff;
}

function isWordChar(ch: string): boolean {
  if (!ch) return false;
  if (isCjkChar(ch)) return false; // CJK has no space boundaries
  return /[\p{L}\p{N}_]/u.test(ch);
}

/** Extract clean short entity name before ':', '—', '–', '(' */
export function extractShortEntityName(fullTitle: string): string {
  const cleaned = fullTitle
    .replace(/\s*\([^)]*\)\s*/g, ' ')
    .split(/\s*[—–:|]\s*/)[0]
    .replace(/\s+/g, ' ')
    .trim();
  return cleaned;
}

function shouldBeCaseSensitive(term: string): boolean {
  if (CJK_RE.test(term)) return false;
  const isSingleWord = !/\s/.test(term);
  if (!isSingleWord) return false;
  // Short single-word brands/acronyms (3-5 chars) or camelCase/mixed-case (e.g. vLLM, KaTeX, Padlet, OMR)
  if (term.length <= 5) return true;
  const hasInternalUpper = /[a-z][A-Z]/.test(term) || /^[A-Z0-9]{3,}$/.test(term);
  return hasInternalUpper;
}

function isValidLexiconTerm(term: string, lang: LinkLang, isHubOrCategory: boolean): boolean {
  const trimmed = term.trim();
  if (!trimmed) return false;
  if (!isTermLanguagePure(trimmed, lang)) return false;
  const isCjk = CJK_RE.test(trimmed);
  const minLen = isCjk ? 3 : isHubOrCategory ? 6 : 3;
  if (trimmed.length < minLen) return false;
  if (AMBIGUOUS_STOPLIST.has(trimmed.toLowerCase())) return false;
  return true;
}

export function buildEntityLexicon(
  nodes: InternalLinkNode[],
  lang: LinkLang,
  strategicConcepts: StrategicConcept[] = [],
): LexiconEntry[] {
  const byKey = new Map<string, LexiconEntry>();

  const register = (entry: LexiconEntry, isHubOrCategory = false) => {
    const term = entry.term.trim();
    const href = canonicalizeInternalPath(entry.href);
    if (!isValidLexiconTerm(term, lang, isHubOrCategory)) return;
    const key = entry.caseSensitive ? `CS:${term}` : `CI:${term.toLowerCase()}`;
    const existing = byKey.get(key);
    if (!existing || entry.priority > existing.priority) {
      byKey.set(key, { ...entry, term, href });
    }
  };

  // Source 1: Strategic concepts (highest priority = 100)
  for (const sc of strategicConcepts) {
    register(
      {
        term: sc.term,
        href: sc.href,
        priority: sc.priority ?? 100,
        caseSensitive: sc.caseSensitive ?? shouldBeCaseSensitive(sc.term),
        title: sc.title,
      },
      false,
    );
  }

  // Source 2..4: Nodes (Courses, Minigames, Hubs/Tools)
  for (const node of nodes) {
    const rawTitle = node.title[lang] || '';
    const shortName = node.shortTitle?.[lang] || extractShortEntityName(rawTitle);
    const isHub = node.silo === 'HUB' || node.silo === 'TOOL';
    const basePriority =
      node.silo === 'COURSE' ? 80 : node.silo === 'MINIGAME' ? 75 : 65;

    if (shortName) {
      register(
        {
          term: shortName,
          href: node.path,
          priority: basePriority,
          caseSensitive: shouldBeCaseSensitive(shortName),
          title: rawTitle,
        },
        isHub,
      );
    }

    if (rawTitle && rawTitle !== shortName && rawTitle.length <= 60) {
      register(
        {
          term: rawTitle,
          href: node.path,
          priority: basePriority - 5,
          caseSensitive: false,
          title: rawTitle,
        },
        isHub,
      );
    }
  }

  return Array.from(byKey.values());
}

export function buildLexiconTrie(entries: LexiconEntry[]): LexiconTrie {
  const root: LexiconTrieNode = { children: new Map(), entries: [] };
  for (const entry of entries) {
    const keyStr = entry.term.toLowerCase();
    let cur = root;
    for (let i = 0; i < keyStr.length; i++) {
      const ch = keyStr[i];
      let next = cur.children.get(ch);
      if (!next) {
        next = { children: new Map(), entries: [] };
        cur.children.set(ch, next);
      }
      cur = next;
    }
    cur.entries.push(entry);
  }
  return { root, entryCount: entries.length };
}

function hasValidSmartBoundary(text: string, start: number, end: number): boolean {
  const matched = text.slice(start, end);
  const firstIsCjk = isCjkChar(matched[0]);
  const lastIsCjk = isCjkChar(matched[matched.length - 1]);

  const prev = start > 0 ? text[start - 1] : '';
  const next = end < text.length ? text[end] : '';
  const nextNext = end + 1 < text.length ? text[end + 1] : '';

  // Block URL / email / CLI flag / hyphenated prefix before match
  if (prev === '/' || prev === '@' || prev === '-' || prev === '.') return false;
  if (!firstIsCjk && isWordChar(prev)) return false;

  // Block URL / path / email / hyphenated suffix after match
  if (next === '/' || next === '@' || next === '-') return false;
  // Allow trailing period at end of sentence ("Kinh tế Vĩ mô."), block domain/file ("ollama.com", "script.py")
  if (next === '.' && isWordChar(nextNext)) return false;
  if (!lastIsCjk && isWordChar(next)) return false;

  // Avoid matching inside HTML entities like &amp; or &#39;
  if (prev === '&' || next === ';') return false;

  return true;
}

export function createLinkBudget(
  selfPath?: string,
  maxLinks = 4,
  maxPerBlock = 2,
  preExistingTargets: Iterable<string> = [],
): LinkBudgetState {
  const seenTargets = new Set<string>();
  if (selfPath) {
    seenTargets.add(canonicalizeInternalPath(selfPath));
  }
  for (const t of preExistingTargets) {
    seenTargets.add(canonicalizeInternalPath(t));
  }
  return {
    seenTargets,
    totalLinked: 0,
    maxLinks,
    maxPerBlock,
  };
}

/**
 * Layer 1 Plain-Text Auto-Linker (Longest-Match-First Trie, O(L)).
 * Preserves verbatim matched text (`text.slice(start, end)`) and updates shared LinkBudgetState.
 */
export function autoLinkPlainText(
  text: string,
  trie: LexiconTrie,
  budget: LinkBudgetState,
): InlineLinkSegment[] {
  if (!text || trie.entryCount === 0 || budget.totalLinked >= budget.maxLinks) {
    return text ? [{ type: 'text', value: text }] : [];
  }

  const lower = text.toLowerCase();
  const segments: InlineLinkSegment[] = [];
  let cursor = 0;
  let i = 0;
  let linkedInBlock = 0;

  while (i < text.length) {
    if (budget.totalLinked >= budget.maxLinks || linkedInBlock >= budget.maxPerBlock) {
      break;
    }

    let node: LexiconTrieNode | undefined = trie.root;
    let bestMatch: { end: number; entry: LexiconEntry } | null = null;
    let j = i;

    while (j < lower.length && node) {
      node = node.children.get(lower[j]);
      if (!node) break;
      j++;

      if (node.entries.length > 0 && hasValidSmartBoundary(text, i, j)) {
        const rawSlice = text.slice(i, j);
        for (const candidate of node.entries) {
          if (candidate.caseSensitive && rawSlice !== candidate.term) continue;
          if (budget.seenTargets.has(candidate.href)) continue;
          if (
            !bestMatch ||
            j > bestMatch.end ||
            (j === bestMatch.end && candidate.priority > bestMatch.entry.priority)
          ) {
            bestMatch = { end: j, entry: candidate };
          }
        }
      }
    }

    if (bestMatch) {
      if (i > cursor) {
        segments.push({ type: 'text', value: text.slice(cursor, i) });
      }
      segments.push({
        type: 'link',
        label: text.slice(i, bestMatch.end),
        href: bestMatch.entry.href,
        title: bestMatch.entry.title,
      });
      budget.seenTargets.add(bestMatch.entry.href);
      budget.totalLinked++;
      linkedInBlock++;
      cursor = bestMatch.end;
      i = bestMatch.end;
    } else {
      i++;
    }
  }

  if (cursor < text.length) {
    segments.push({ type: 'text', value: text.slice(cursor) });
  }
  return segments;
}

const ALLOWED_PROSE_TAGS = new Set(['p', 'li', 'dd']);
const FORBIDDEN_LINK_TAGS = new Set([
  'a', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
  'code', 'pre', 'kbd', 'script', 'style',
  'button', 'strong', 'b', 'th', 'dt', 'figcaption',
]);
const VOID_HTML_TAGS = new Set([
  'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr',
]);

function escapeHtmlAttr(str: string): string {
  return str
    .replace(/&/g, '&amp;')
    .replace(/"/g, '&quot;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;');
}

/**
 * Layer 1 HTML AST Safe Scanner:
 * Tokenizes `<!-- comment --> | <tag ...> | text node`, only inserts links inside <p>, <li>, <dd>,
 * never inside forbidden tags (a, h1-h6, code, pre, kbd, script, style, button, strong, b, th, dt, figcaption),
 * protects HTML entities, records existing internal <a href="/..."> targets, and enforces Link Budget.
 */
export function autoLinkHtml(
  html: string,
  trie: LexiconTrie,
  options: {
    selfPath?: string;
    maxLinks?: number;
    maxPerParagraph?: number;
  } = {},
): { html: string; linksInserted: number; targets: string[] } {
  if (!html || trie.entryCount === 0) {
    return { html, linksInserted: 0, targets: [] };
  }

  const maxLinks = options.maxLinks ?? 4;
  const maxPerParagraph = options.maxPerParagraph ?? 2;

  // Pre-scan existing internal <a href="/..."> so we never duplicate targets already linked in HTML
  const preExisting: string[] = [];
  const existingHrefRe = /<a\b[^>]*\bhref\s*=\s*["'](\/[^"'#?]*)/gi;
  let m: RegExpExecArray | null;
  while ((m = existingHrefRe.exec(html)) !== null) {
    preExisting.push(canonicalizeInternalPath(m[1]));
  }

  const budget = createLinkBudget(options.selfPath, maxLinks, maxPerParagraph, preExisting);
  const insertedTargets: string[] = [];

  const tokenRe = /(<!--[\s\S]*?-->|<\/?[a-zA-Z][a-zA-Z0-9-]*(?:\s[^<>]*?)?>)/g;
  const tokens = html.split(tokenRe);

  let allowedDepth = 0;
  let forbiddenDepth = 0;
  let blockLinkedCount = 0;
  const out: string[] = [];

  for (const tok of tokens) {
    if (!tok) continue;

    if (tok.startsWith('<!--')) {
      out.push(tok);
      continue;
    }

    if (tok.startsWith('<')) {
      const tagMatch = tok.match(/^<(\/?)([a-zA-Z][a-zA-Z0-9-]*)/);
      if (tagMatch) {
        const isClosing = tagMatch[1] === '/';
        const tagName = tagMatch[2].toLowerCase();
        const isSelfClosing = tok.endsWith('/>') || VOID_HTML_TAGS.has(tagName);

        if (!isSelfClosing) {
          if (ALLOWED_PROSE_TAGS.has(tagName)) {
            if (isClosing) {
              allowedDepth = Math.max(0, allowedDepth - 1);
              blockLinkedCount = 0;
            } else {
              allowedDepth++;
              blockLinkedCount = 0;
            }
          } else if (FORBIDDEN_LINK_TAGS.has(tagName)) {
            if (isClosing) {
              forbiddenDepth = Math.max(0, forbiddenDepth - 1);
            } else {
              forbiddenDepth++;
            }
          }
        }
      }
      out.push(tok);
      continue;
    }

    // Text node
    if (
      allowedDepth > 0 &&
      forbiddenDepth === 0 &&
      budget.totalLinked < budget.maxLinks &&
      blockLinkedCount < maxPerParagraph
    ) {
      const remainingInBlock = maxPerParagraph - blockLinkedCount;
      const localBudget: LinkBudgetState = {
        seenTargets: budget.seenTargets,
        totalLinked: budget.totalLinked,
        maxLinks: budget.maxLinks,
        maxPerBlock: remainingInBlock,
      };
      // Protect HTML entities by splitting around them so matches never cut through &amp; / &#39;
      const entityParts = tok.split(/(&(?:#\d+|#x[\da-fA-F]+|[a-zA-Z][a-zA-Z0-9]+);)/g);
      const renderedParts: string[] = [];
      for (const part of entityParts) {
        if (!part) continue;
        if (part.startsWith('&') && part.endsWith(';')) {
          renderedParts.push(part);
          continue;
        }
        const segs = autoLinkPlainText(part, trie, localBudget);
        for (const seg of segs) {
          if (seg.type === 'text') {
            renderedParts.push(seg.value);
          } else {
            const titleAttr = seg.title ? ` title="${escapeHtmlAttr(seg.title)}"` : '';
            renderedParts.push(
              `<a href="${escapeHtmlAttr(seg.href)}" data-internal-link="true"${titleAttr}>${seg.label}</a>`,
            );
            insertedTargets.push(seg.href);
            blockLinkedCount++;
          }
        }
      }
      budget.totalLinked = localBudget.totalLinked;
      out.push(renderedParts.join(''));
    } else {
      out.push(tok);
    }
  }

  return {
    html: out.join(''),
    linksInserted: insertedTargets.length,
    targets: insertedTargets,
  };
}

// ---------------------------------------------------------------------------
// 3. Layer 2: Unified TF-IDF Sparse Vectors + Multi-Signal Balanced Graph
// ---------------------------------------------------------------------------

const TFIDF_STOPWORDS = new Set<string>([
  // Vietnamese
  'và', 'của', 'cho', 'các', 'với', 'trong', 'trên', 'từ', 'theo', 'khi', 'được', 'là', 'có',
  'một', 'những', 'để', 'về', 'tại', 'qua', 'này', 'đó', 'như', 'không', 'hay', 'hoặc', 'bằng',
  'sau', 'trước', 'giữa', 'đến', 'ra', 'vào', 'lên', 'xuống', 'miễn', 'phí', 'khóa', 'học', 'mở',
  'chuẩn', 'tín', 'chỉ', 'giờ', 'chương', 'tích', 'hợp', 'chi', 'tiết', 'bài', 'giảng', 'vneconomics',
  // English
  'the', 'and', 'for', 'with', 'from', 'into', 'that', 'this', 'your', 'are', 'you', 'can', 'use',
  'open', 'free', 'course', 'credits', 'hours', 'chapters', 'modules', 'lms', 'vneconomics', 'with',
  'about', 'their', 'which', 'will', 'more', 'all', 'has', 'have', 'not', 'but', 'our', 'per',
]);

export function tokenizeForTfIdf(text: string): string[] {
  if (!text) return [];
  const tokens: string[] = [];
  const lower = text.toLowerCase();

  // Latin / Vietnamese words (>= 2 chars)
  const wordMatches = lower.match(/[\p{L}\p{N}]+/gu) || [];
  for (const w of wordMatches) {
    if (CJK_RE.test(w)) {
      // CJK bigrams for Chinese text
      if (w.length === 1) {
        tokens.push(w);
      } else {
        for (let i = 0; i < w.length - 1; i++) {
          tokens.push(w.slice(i, i + 2));
        }
      }
      continue;
    }
    if (w.length < 2 || /^\d+$/.test(w)) continue;
    if (TFIDF_STOPWORDS.has(w)) continue;
    tokens.push(w);
  }
  return tokens;
}

export function buildTfIdfVectors(
  nodes: InternalLinkNode[],
  lang: LinkLang = 'vi',
): Map<string, Map<string, number>> {
  const N = nodes.length;
  if (N === 0) return new Map();

  // Field weights: title (3.0), tags/facets (2.5), description (1.6), extra (0.8)
  const docTermWeights = new Map<string, Map<string, number>>();
  const df = new Map<string, number>();

  for (const node of nodes) {
    const tf = new Map<string, number>();
    const addWeighted = (text: string, weight: number) => {
      const toks = tokenizeForTfIdf(text);
      for (const tok of toks) {
        tf.set(tok, (tf.get(tok) || 0) + weight);
      }
    };

    addWeighted(node.title[lang] || node.title.vi, 3.0);
    // Also include English title lightly so cross-language acronyms/terms align
    if (lang !== 'en' && node.title.en) {
      addWeighted(node.title.en, 1.2);
    }
    addWeighted(`${node.group} ${node.tags.join(' ')}`, 2.5);
    addWeighted(node.description[lang] || node.description.vi, 1.6);
    if (node.extraText?.[lang]) {
      addWeighted(node.extraText[lang]!, 0.8);
    }

    docTermWeights.set(node.path, tf);
    for (const term of tf.keys()) {
      df.set(term, (df.get(term) || 0) + 1);
    }
  }

  const maxDf = Math.max(2, Math.floor(N * 0.6));
  const vectors = new Map<string, Map<string, number>>();

  for (const node of nodes) {
    const tf = docTermWeights.get(node.path);
    if (!tf) {
      vectors.set(node.path, new Map());
      continue;
    }

    const weighted: Array<[string, number]> = [];
    for (const [term, rawW] of tf.entries()) {
      const termDf = df.get(term) || 1;
      if (N > 10 && termDf > maxDf) continue;
      const idf = Math.log((N + 1) / (termDf + 1)) + 1;
      weighted.push([term, Math.log1p(rawW) * idf]);
    }

    // Keep top 32 highest-weight features and L2-normalize
    weighted.sort((a, b) => b[1] - a[1] || a[0].localeCompare(b[0]));
    const top = weighted.slice(0, 32);
    let normSq = 0;
    for (const [, v] of top) normSq += v * v;
    const norm = Math.sqrt(normSq) || 1;

    const vec = new Map<string, number>();
    for (const [term, v] of top) {
      vec.set(term, v / norm);
    }
    vectors.set(node.path, vec);
  }

  return vectors;
}

function buildInvertedIndex(vectors: Map<string, Map<string, number>>): Map<string, Array<[string, number]>> {
  const index = new Map<string, Array<[string, number]>>();
  for (const [path, vec] of vectors.entries()) {
    for (const [term, w] of vec.entries()) {
      let list = index.get(term);
      if (!list) {
        list = [];
        index.set(term, list);
      }
      list.push([path, w]);
    }
  }
  return index;
}

function computeFacetOverlap(a: InternalLinkNode, b: InternalLinkNode): number {
  if (a.tags.length === 0 || b.tags.length === 0) return 0;
  const setA = new Set(a.tags.map((t) => t.toLowerCase()));
  let shared = 0;
  for (const t of b.tags) {
    if (setA.has(t.toLowerCase())) shared++;
  }
  const union = setA.size + b.tags.length - shared;
  return union > 0 ? shared / union : 0;
}

function computeSequenceBonus(a: InternalLinkNode, b: InternalLinkNode): number {
  if (!a.sequenceGroup || a.sequenceGroup !== b.sequenceGroup) return 0;
  if (typeof a.sequenceOrder !== 'number' || typeof b.sequenceOrder !== 'number') return 0;
  const diff = Math.abs(a.sequenceOrder - b.sequenceOrder);
  if (diff === 1) return 1.8; // Immediate prerequisite / next level
  if (diff === 2) return 0.7;
  return 0.2;
}

export interface BalancedGraphOptions {
  /** Number of primary related links per silo */
  kPerSilo?: Partial<Record<LinkSilo, number>>;
  /** Number of cross-silo bridge links per page */
  crossSiloK?: number;
  /** Minimum incoming links guaranteed by Phase 2 Zero-Orphan Rescue */
  minInDegree?: number;
  /** Soft in-degree penalty coefficient lambda (recommended 1.8..2.5) */
  lambda?: number;
  /** Max top raw candidates evaluated per source node */
  candidateCap?: number;
  lang?: LinkLang;
}

/**
 * Layer 2 Balanced Directed Graph + Cross-Silo Bridges:
 *   S(u, v) = w1 * Cosine_TFIDF(u, v) + w2 * FacetOverlap(u, v) + w3 * I(sameGroup) + w4 * Quality(v) + SeqBonus
 *   EffectiveScore(u -> v) = S(u, v) - lambda * ln(1 + inDegree(v)) + 1e-4 * detHash01(u, v)
 *   Followed by Phase 2 Zero-Orphan Rescue so every node has inDegree >= minInDegree.
 */
export function buildBalancedInternalLinkGraph(
  rawNodes: InternalLinkNode[],
  options: BalancedGraphOptions = {},
): BalancedLinkGraph {
  // Deduplicate by canonical path
  const nodeMap = new Map<string, InternalLinkNode>();
  for (const n of rawNodes) {
    const canon = canonicalizeInternalPath(n.path);
    nodeMap.set(canon, { ...n, path: canon });
  }
  const nodes = Array.from(nodeMap.values()).sort((a, b) => a.path.localeCompare(b.path));
  const N = nodes.length;

  const kPerSilo: Record<LinkSilo, number> = {
    HUB: options.kPerSilo?.HUB ?? 4,
    TOOL: options.kPerSilo?.TOOL ?? 4,
    COURSE: options.kPerSilo?.COURSE ?? 4,
    MINIGAME: options.kPerSilo?.MINIGAME ?? 4,
  };
  const crossSiloK = options.crossSiloK ?? 2;
  const minInDegree = Math.min(options.minInDegree ?? 2, Math.max(0, N - 1));
  const lambda = options.lambda ?? 2.0;
  const candidateCap = options.candidateCap ?? 48;
  const lang = options.lang ?? 'vi';

  const vectors = buildTfIdfVectors(nodes, lang);
  const invIndex = buildInvertedIndex(vectors);

  // Precompute cosine similarities via inverted index
  const getCosineMap = (sourcePath: string): Map<string, number> => {
    const vec = vectors.get(sourcePath);
    const sims = new Map<string, number>();
    if (!vec) return sims;
    for (const [term, wA] of vec.entries()) {
      const postings = invIndex.get(term);
      if (!postings) continue;
      for (const [targetPath, wB] of postings) {
        if (targetPath === sourcePath) continue;
        sims.set(targetPath, (sims.get(targetPath) || 0) + wA * wB);
      }
    }
    return sims;
  };

  // Multi-signal similarity S(u, v)
  const scorePair = (u: InternalLinkNode, v: InternalLinkNode, cosine: number): number => {
    const w1 = 6.0;
    const w2 = 3.2;
    const w3 = u.group === v.group ? 2.4 : 0;
    const w4 = 0.45 * (v.quality ?? 0.5);
    const seq = computeSequenceBonus(u, v);
    return w1 * cosine + w2 * computeFacetOverlap(u, v) + w3 + w4 + seq;
  };

  // Build candidate lists per node (same-silo for primary edges; different-silo for cross-silo bridges)
  const primaryCandidates = new Map<string, Array<{ target: InternalLinkNode; rawScore: number }>>();
  const crossCandidates = new Map<string, Array<{ target: InternalLinkNode; rawScore: number }>>();

  for (const u of nodes) {
    const cosines = getCosineMap(u.path);
    const sameList: Array<{ target: InternalLinkNode; rawScore: number }> = [];
    const crossList: Array<{ target: InternalLinkNode; rawScore: number }> = [];

    for (const v of nodes) {
      if (u.path === v.path) continue;
      const cos = cosines.get(v.path) || 0;
      const raw = scorePair(u, v, cos);
      const isPrimaryPool =
        u.silo === v.silo ||
        ((u.silo === 'HUB' || u.silo === 'TOOL') && (v.silo === 'HUB' || v.silo === 'TOOL'));

      if (isPrimaryPool) {
        sameList.push({ target: v, rawScore: raw });
      } else {
        crossList.push({ target: v, rawScore: raw });
      }
    }

    sameList.sort(
      (a, b) =>
        b.rawScore - a.rawScore ||
        detHash01(u.path, b.target.path) - detHash01(u.path, a.target.path),
    );
    crossList.sort(
      (a, b) =>
        b.rawScore - a.rawScore ||
        detHash01(u.path, b.target.path) - detHash01(u.path, a.target.path),
    );

    primaryCandidates.set(u.path, sameList.slice(0, candidateCap));
    crossCandidates.set(u.path, crossList.slice(0, candidateCap));
  }

  // Niche-first ordering: sort source nodes by sum of top-5 candidate raw scores ascending
  const orderedSources = [...nodes].sort((a, b) => {
    const sumA = (primaryCandidates.get(a.path) || [])
      .slice(0, 5)
      .reduce((acc, c) => acc + c.rawScore, 0);
    const sumB = (primaryCandidates.get(b.path) || [])
      .slice(0, 5)
      .reduce((acc, c) => acc + c.rawScore, 0);
    return sumA - sumB || a.path.localeCompare(b.path);
  });

  const inDegree: Record<string, number> = {};
  const edges: Record<string, GraphRecommendation[]> = {};
  const crossSilo: Record<string, GraphRecommendation[]> = {};
  for (const n of nodes) {
    inDegree[n.path] = 0;
    edges[n.path] = [];
    crossSilo[n.path] = [];
  }

  // Phase 1A: Greedy primary edges with soft in-degree penalty ln(1 + inDegree(v))
  for (const u of orderedSources) {
    const k = kPerSilo[u.silo] ?? 4;
    const pool = primaryCandidates.get(u.path) || [];
    const chosen = new Set<string>();

    for (let slot = 0; slot < k; slot++) {
      let best: { target: InternalLinkNode; rawScore: number; eff: number } | null = null;
      for (const cand of pool) {
        if (chosen.has(cand.target.path)) continue;
        const eff =
          cand.rawScore -
          lambda * Math.log(1 + inDegree[cand.target.path]) +
          1e-4 * detHash01(u.path, cand.target.path);
        if (!best || eff > best.eff) {
          best = { target: cand.target, rawScore: cand.rawScore, eff };
        }
      }
      if (!best) break;
      chosen.add(best.target.path);
      edges[u.path].push({
        path: best.target.path,
        score: Number(best.rawScore.toFixed(3)),
        reason: 'RELATED',
      });
      inDegree[best.target.path]++;
    }
  }

  // Phase 1B: Cross-silo bridges (also balanced with soft in-degree penalty)
  if (crossSiloK > 0) {
    for (const u of orderedSources) {
      const pool = crossCandidates.get(u.path) || [];
      const chosen = new Set<string>(edges[u.path].map((e) => e.path));

      for (let slot = 0; slot < crossSiloK; slot++) {
        let best: { target: InternalLinkNode; rawScore: number; eff: number } | null = null;
        for (const cand of pool) {
          if (chosen.has(cand.target.path)) continue;
          const eff =
            cand.rawScore -
            lambda * 0.85 * Math.log(1 + inDegree[cand.target.path]) +
            1e-4 * detHash01(u.path, cand.target.path);
          if (!best || eff > best.eff) {
            best = { target: cand.target, rawScore: cand.rawScore, eff };
          }
        }
        if (!best) break;
        chosen.add(best.target.path);
        crossSilo[u.path].push({
          path: best.target.path,
          score: Number(best.rawScore.toFixed(3)),
          reason: 'CROSS_SILO',
        });
        inDegree[best.target.path]++;
      }
    }
  }

  // Phase 2: Zero-Orphan Rescue (guarantee every node has inDegree >= minInDegree)
  if (minInDegree > 0 && N > 1) {
    // Build reverse similarity lists so each under-linked node w can find its closest donors u
    const underLinked = nodes
      .filter((w) => inDegree[w.path] < minInDegree)
      .sort((a, b) => inDegree[a.path] - inDegree[b.path] || a.path.localeCompare(b.path));

    for (const w of underLinked) {
      if (inDegree[w.path] >= minInDegree) continue;

      const cosines = getCosineMap(w.path);
      const donors = nodes
        .filter((u) => u.path !== w.path)
        .map((u) => {
          const samePool =
            u.silo === w.silo ||
            ((u.silo === 'HUB' || u.silo === 'TOOL') && (w.silo === 'HUB' || w.silo === 'TOOL'));
          const raw = scorePair(u, w, cosines.get(u.path) || 0) + (samePool ? 2.0 : 0);
          return { u, raw, samePool };
        })
        .sort(
          (a, b) =>
            b.raw - a.raw || detHash01(b.u.path, w.path) - detHash01(a.u.path, w.path),
        );

      for (const { u, raw, samePool } of donors) {
        if (inDegree[w.path] >= minInDegree) break;
        const alreadyLinked =
          edges[u.path].some((e) => e.path === w.path) ||
          crossSilo[u.path].some((e) => e.path === w.path);
        if (alreadyLinked) continue;

        const targetList = samePool ? edges[u.path] : crossSilo[u.path];
        if (targetList.length === 0) continue;

        // Find the last slot whose current target has surplus in-degree (> minInDegree)
        let swapIdx = -1;
        for (let idx = targetList.length - 1; idx >= 0; idx--) {
          const dropPath = targetList[idx].path;
          if (inDegree[dropPath] > minInDegree) {
            swapIdx = idx;
            break;
          }
        }
        if (swapIdx === -1) continue;

        const dropped = targetList[swapIdx];
        inDegree[dropped.path]--;
        targetList[swapIdx] = {
          path: w.path,
          score: Number(raw.toFixed(3)),
          reason: 'RESCUE',
        };
        inDegree[w.path]++;
      }
    }
  }

  // Compute graph summary stats
  const degs = nodes.map((n) => inDegree[n.path]).sort((a, b) => a - b);
  const edgeCount = Object.values(edges).reduce((acc, list) => acc + list.length, 0);
  const crossSiloCount = Object.values(crossSilo).reduce((acc, list) => acc + list.length, 0);
  const medianInDegree =
    degs.length === 0
      ? 0
      : degs.length % 2 === 1
        ? degs[(degs.length - 1) / 2]
        : (degs[degs.length / 2 - 1] + degs[degs.length / 2]) / 2;

  return {
    edges,
    crossSilo,
    inDegree,
    stats: {
      nodeCount: N,
      edgeCount,
      crossSiloCount,
      minInDegree: degs[0] ?? 0,
      medianInDegree,
      maxInDegree: degs[degs.length - 1] ?? 0,
      orphanCount: degs.filter((d) => d === 0).length,
    },
  };
}

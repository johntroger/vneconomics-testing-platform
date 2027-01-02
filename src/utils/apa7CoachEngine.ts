import type { Apa7CoachReport, Apa7Diagnostic } from '../types/academyPro.ts';

/**
 * Client-Side APA 7th Edition Academic Citation & Reference Coach (Turnitin Draft Coach style).
 * 100% deterministic local parser — zero server storage, zero AI API key usage.
 */

interface ParsedCitation {
  raw: string;
  firstAuthorKey: string;
  year: string;
  isParenthetical: boolean;
}

interface ParsedReference {
  raw: string;
  firstAuthorKey: string;
  firstAuthorDisplay: string;
  year: string;
  index: number;
}

function normalizeSurname(raw: string): string {
  return raw
    .trim()
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/đ/g, 'd')
    .replace(/[^a-z0-9]/g, '');
}

function extractInTextCitations(bodyText: string): ParsedCitation[] {
  const results: ParsedCitation[] = [];

  // 1. Parenthetical citations: (Smith, 2024), (Le & Pham, 2023; Tran et al., 2025a)
  const parenRe = /\(([^()]{3,160}?\b(?:19|20)\d{2}[a-z]?(?:\s*,\s*p{1,2}\.\s*\d+(?:-\d+)?)?(?:\s*;\s*[^()]{3,120}?\b(?:19|20)\d{2}[a-z]?)*)\)/g;
  let match: RegExpExecArray | null;
  while ((match = parenRe.exec(bodyText)) !== null) {
    const inner = match[1];
    const segments = inner.split(';');
    for (const seg of segments) {
      const cleaned = seg.trim();
      const ym = cleaned.match(/^(.+?),\s*((?:19|20)\d{2}[a-z]?)(?:\b|$)/);
      if (!ym) continue;
      const authorPart = ym[1].replace(/^(?:e\.g\.|see|cf\.|ví dụ)\s*,?\s*/i, '').trim();
      const firstToken = authorPart.split(/\s+|,|&/)[0] ?? '';
      const key = normalizeSurname(firstToken);
      if (key.length >= 2) {
        results.push({
          raw: `(${cleaned})`,
          firstAuthorKey: key,
          year: ym[2].toLowerCase(),
          isParenthetical: true,
        });
      }
    }
  }

  // 2. Narrative citations: Smith (2024), Nguyen et al. (2025), Le and Pham (2023)
  const narrRe = /\b([A-ZÀ-Ỹ][A-Za-zÀ-ỹ'-]{1,28}(?:\s+(?:et\s+al\.|(?:and|và|&)\s+[A-ZÀ-Ỹ][A-Za-zÀ-ỹ'-]{1,28}))?)\s*\(((?:19|20)\d{2}[a-z]?)\)/g;
  while ((match = narrRe.exec(bodyText)) !== null) {
    const authorPart = match[1].trim();
    const firstToken = authorPart.split(/\s+/)[0] ?? '';
    const key = normalizeSurname(firstToken);
    if (key.length >= 2) {
      results.push({
        raw: `${authorPart} (${match[2]})`,
        firstAuthorKey: key,
        year: match[2].toLowerCase(),
        isParenthetical: false,
      });
    }
  }

  return results;
}

function parseReferenceList(referencesText: string): ParsedReference[] {
  const lines = referencesText
    .split(/\r?\n/)
    .map((l) => l.trim())
    .filter((l) => l.length > 10);

  const refs: ParsedReference[] = [];
  lines.forEach((line, idx) => {
    const ym = line.match(/\(((?:19|20)\d{2}[a-z]?|n\.d\.)\)/i);
    if (!ym) return;
    const beforeYear = line.slice(0, ym.index).trim();
    const firstAuthorRaw = beforeYear.split(',')[0]?.trim() ?? '';
    const firstWord = firstAuthorRaw.split(/\s+/)[0] ?? firstAuthorRaw;
    const key = normalizeSurname(firstWord);
    if (key.length >= 2) {
      refs.push({
        raw: line,
        firstAuthorKey: key,
        firstAuthorDisplay: firstAuthorRaw,
        year: ym[1].toLowerCase(),
        index: idx,
      });
    }
  });
  return refs;
}

export function analyzeApa7Compliance(
  bodyText: string,
  referencesText: string,
): Apa7CoachReport {
  const diagnostics: Apa7Diagnostic[] = [];
  let diagCounter = 1;
  const pushDiag = (d: Omit<Apa7Diagnostic, 'id'>) => {
    diagnostics.push({ id: `apa_${diagCounter++}`, ...d });
  };

  const citations = extractInTextCitations(bodyText);
  const references = parseReferenceList(referencesText);

  const refKeySet = new Set(references.map((r) => `${r.firstAuthorKey}|${r.year}`));
  const citeKeySet = new Set(citations.map((c) => `${c.firstAuthorKey}|${c.year}`));

  // Rule 1: Missing in References (cited in body but absent in References)
  let matchedCount = 0;
  const reportedMissing = new Set<string>();
  for (const c of citations) {
    const k = `${c.firstAuthorKey}|${c.year}`;
    if (refKeySet.has(k)) {
      matchedCount += 1;
    } else if (!reportedMissing.has(k)) {
      reportedMissing.add(k);
      pushDiag({
        severity: 'ERROR',
        ruleCode: 'MISSING_IN_REFERENCES',
        snippet: c.raw,
        message: {
          vi: `Trích dẫn "${c.raw}" có trong bài viết nhưng thiếu trong Danh mục Tài liệu tham khảo.`,
          en: `In-text citation "${c.raw}" is missing from the References list.`,
          zh: `正文引用“${c.raw}”未出现在参考文献列表中。`,
        },
        suggestion: {
          vi: 'Bổ sung đầy đủ mục tài liệu tham khảo tương ứng theo chuẩn APA 7.',
          en: 'Add the matching full entry to your References list in APA 7 format.',
          zh: '请按 APA 第 7 版格式补充对应的完整参考文献条目。',
        },
      });
    }
  }

  // Rule 2: Uncited Reference (in References but never cited in body)
  for (const r of references) {
    const k = `${r.firstAuthorKey}|${r.year}`;
    if (!citeKeySet.has(k)) {
      pushDiag({
        severity: 'WARNING',
        ruleCode: 'UNCITED_REFERENCE',
        snippet: `${r.firstAuthorDisplay} (${r.year})`,
        message: {
          vi: `Tài liệu "${r.firstAuthorDisplay} (${r.year})" có trong Danh mục nhưng chưa được trích dẫn trong bài.`,
          en: `Reference "${r.firstAuthorDisplay} (${r.year})" is listed but never cited in the text.`,
          zh: `参考文献“${r.firstAuthorDisplay} (${r.year})”在正文中从未被引用。`,
        },
        suggestion: {
          vi: 'Trích dẫn nguồn này trong bài hoặc xóa khỏi danh mục Tài liệu tham khảo.',
          en: 'Either cite this work in the body text or remove it from References.',
          zh: '请在正文中引用该文献，或将其从参考文献列表中移除。',
        },
      });
    }
  }

  // Rule 3: APA 7 Ampersand (&) vs "and" rule
  const badParenAnd = bodyText.match(/\([^()]*\b(?:and|và)\b[^()]*,\s*(?:19|20)\d{2}[a-z]?\)/gi) ?? [];
  for (const sn of badParenAnd.slice(0, 5)) {
    pushDiag({
      severity: 'ERROR',
      ruleCode: 'AMPERSAND_MISUSE',
      snippet: sn,
      message: {
        vi: `Trong ngoặc đơn "${sn}" phải dùng dấu "&" thay cho "and/và" theo chuẩn APA 7.`,
        en: `Parenthetical citation "${sn}" must use "&" instead of "and" in APA 7.`,
        zh: `括号内引用“${sn}”按 APA 7 规范应使用“&”而非“and”。`,
      },
      suggestion: {
        vi: 'Đổi "and / và" thành "&", ví dụ: (Le & Pham, 2026).',
        en: 'Replace "and" with "&", e.g., (Le & Pham, 2026).',
        zh: '将“and”替换为“&”，例如：(Le & Pham, 2026)。',
      },
    });
  }

  const badNarrAmp = bodyText.match(/\b[A-ZÀ-Ỹ][A-Za-zÀ-ỹ'-]+\s*&\s*[A-ZÀ-Ỹ][A-Za-zÀ-ỹ'-]+\s*\((?:19|20)\d{2}[a-z]?\)/g) ?? [];
  for (const sn of badNarrAmp.slice(0, 5)) {
    pushDiag({
      severity: 'ERROR',
      ruleCode: 'AMPERSAND_MISUSE',
      snippet: sn,
      message: {
        vi: `Trích dẫn tường thuật ngoài ngoặc "${sn}" phải viết "and" (hoặc "và"), không dùng "&".`,
        en: `Narrative citation "${sn}" must use "and" instead of "&" outside parentheses.`,
        zh: `叙述性引用“${sn}”在括号外应使用“and”而非“&”。`,
      },
      suggestion: {
        vi: 'Đổi "&" thành "and" hoặc "và", ví dụ: Le and Pham (2026).',
        en: 'Replace "&" with "and", e.g., Le and Pham (2026).',
        zh: '将“&”改为“and”，例如：Le and Pham (2026)。',
      },
    });
  }

  // Rule 4: APA 7 requires "et al." from FIRST citation for 3+ authors
  const threeAuthorsRe = /\(([A-ZÀ-Ỹ][A-Za-zÀ-ỹ'-]+,\s*[A-ZÀ-Ỹ][A-Za-zÀ-ỹ'-]+,?\s*(?:&|and)\s*[A-ZÀ-Ỹ][A-Za-zÀ-ỹ'-]+,\s*(?:19|20)\d{2}[a-z]?)\)/g;
  let m3: RegExpExecArray | null;
  while ((m3 = threeAuthorsRe.exec(bodyText)) !== null) {
    pushDiag({
      severity: 'WARNING',
      ruleCode: 'ET_AL_REQUIRED',
      snippet: m3[0],
      message: {
        vi: `Chuẩn APA 7 yêu cầu rút gọn "et al." ngay từ lần đầu cho nhóm từ 3 tác giả trở lên: "${m3[0]}".`,
        en: `APA 7 requires using "et al." from the very first citation for 3+ authors: "${m3[0]}".`,
        zh: `APA 第 7 版要求 3 位及以上作者从首次引用起即缩写为“et al.”：“${m3[0]}”。`,
      },
      suggestion: {
        vi: 'Rút gọn thành (Tác giả 1 et al., Năm).',
        en: 'Shorten to (FirstAuthor et al., Year).',
        zh: '缩写为 (第一作者 et al., 年份)。',
      },
    });
  }

  // Rule 5: Legacy DOI format (APA 7 mandates https://doi.org/...)
  const legacyDoiRe = /\b(?:doi:\s*10\.\d{4,9}\/\S+|https?:\/\/dx\.doi\.org\/\S+)/gi;
  let md: RegExpExecArray | null;
  while ((md = legacyDoiRe.exec(referencesText)) !== null) {
    pushDiag({
      severity: 'WARNING',
      ruleCode: 'LEGACY_DOI_FORMAT',
      snippet: md[0],
      message: {
        vi: `Định dạng DOI cũ "${md[0]}" không còn dùng trong APA 7.`,
        en: `Legacy DOI format "${md[0]}" is deprecated in APA 7.`,
        zh: `旧版 DOI 格式“${md[0]}”在 APA 第 7 版中已弃用。`,
      },
      suggestion: {
        vi: 'Chuẩn hóa sang đường dẫn trực tiếp: https://doi.org/10.xxxx/...',
        en: 'Format as a full URL: https://doi.org/10.xxxx/...',
        zh: '请统一为完整链接格式：https://doi.org/10.xxxx/...',
      },
    });
  }

  // Rule 6: Alphabetical ordering & duplicate author-year disambiguation
  const seenAuthorYear = new Map<string, number>();
  for (let i = 0; i < references.length; i += 1) {
    const cur = references[i];
    if (i > 0) {
      const prev = references[i - 1];
      if (cur.firstAuthorKey.localeCompare(prev.firstAuthorKey) < 0) {
        pushDiag({
          severity: 'WARNING',
          ruleCode: 'UNSORTED_REFERENCES',
          snippet: `${prev.firstAuthorDisplay} -> ${cur.firstAuthorDisplay}`,
          message: {
            vi: `Danh mục Tài liệu tham khảo chưa xếp đúng thứ tự A–Z tại "${cur.firstAuthorDisplay}".`,
            en: `References list is out of alphabetical order at "${cur.firstAuthorDisplay}".`,
            zh: `参考文献列表在“${cur.firstAuthorDisplay}”处未按字母顺序排列。`,
          },
          suggestion: {
            vi: 'Sắp xếp danh mục theo thứ tự bảng chữ cái họ tác giả đầu tiên.',
            en: 'Sort references alphabetically by the first author surname.',
            zh: '请按第一作者姓氏的字母顺序排列参考文献。',
          },
        });
      }
    }
    const ayKey = `${cur.firstAuthorKey}|${cur.year}`;
    const count = (seenAuthorYear.get(ayKey) ?? 0) + 1;
    seenAuthorYear.set(ayKey, count);
    if (count === 2 && !/[a-z]$/.test(cur.year)) {
      pushDiag({
        severity: 'ERROR',
        ruleCode: 'DUPLICATE_YEAR_DISAMBIGUATION',
        snippet: `${cur.firstAuthorDisplay} (${cur.year})`,
        message: {
          vi: `Trùng tác giả và năm "${cur.firstAuthorDisplay} (${cur.year})" nhưng thiếu hậu tố phân biệt a, b.`,
          en: `Duplicate author & year "${cur.firstAuthorDisplay} (${cur.year})" requires a/b suffixes.`,
          zh: `同一作者同年文献“${cur.firstAuthorDisplay} (${cur.year})”缺少 a/b 区分后缀。`,
        },
        suggestion: {
          vi: `Đánh dấu (${cur.year}a) và (${cur.year}b) ở cả bài viết lẫn Danh mục.`,
          en: `Label as (${cur.year}a) and (${cur.year}b) in both text and References.`,
          zh: `请在正文与参考文献中标注 (${cur.year}a) 与 (${cur.year}b)。`,
        },
      });
    }
  }

  const errorPenalty = diagnostics.filter((d) => d.severity === 'ERROR').length * 14;
  const warnPenalty = diagnostics.filter((d) => d.severity === 'WARNING').length * 6;
  const readinessScore = Math.max(0, Math.min(100, 100 - errorPenalty - warnPenalty));

  return {
    readinessScore,
    inTextCitationsCount: citations.length,
    referencesCount: references.length,
    matchedCount,
    diagnostics,
  };
}

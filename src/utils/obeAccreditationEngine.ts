import { strToU8, zipSync } from 'fflate';
import { tx } from '../i18n/i18nService.ts';
import type {
  CloAttainmentResult,
  ObeCourseConfig,
  PloAttainmentSummary,
} from '../types/academyPro.ts';
import type { ExamAttempt, Question } from '../types/exam.ts';

/**
 * AACSB Assurance of Learning (AoL) & AUN-QA v4.0 (PDCA) OBE Engine.
 * Computes Direct + Indirect CLO/PLO attainment with dual benchmarks
 * and exports a valid OOXML (.docx) accreditation report client-side.
 */

export function computeObeAttainment(
  config: ObeCourseConfig,
  questions: Question[],
  attempts: ExamAttempt[],
): {
  cloResults: CloAttainmentResult[];
  ploResults: PloAttainmentSummary[];
  overallMetCount: number;
} {
  const qMap = new Map<string, Question>();
  for (const q of questions) {
    qMap.set(q.id, q);
  }

  const submittedAttempts = attempts.filter(
    (a) => a.status === 'SUBMITTED' || a.status === 'AUTO_SUBMITTED',
  );

  // Per CLO -> per student earned/max points, and per question accuracy
  const cloResults: CloAttainmentResult[] = config.clos.map((clo) => {
    const normalizedClo = clo.code.trim().toUpperCase();
    const studentScores = new Map<string, { earned: number; max: number }>();
    const questionStats = new Map<string, { earned: number; max: number }>();

    for (const att of submittedAttempts) {
      const stuKey = (att.studentCode || att.id).trim().toUpperCase();
      for (const snap of att.assignedQuestions) {
        const q = qMap.get(snap.questionId);
        const qClo = (q?.cloCode ?? '').trim().toUpperCase();
        if (qClo !== normalizedClo) continue;

        const ans = att.answers[snap.questionId];
        const earned = ans ? Number(ans.earnedPoints || 0) : 0;
        const max = Number(snap.maxPoints || q?.points || 1);

        const sAcc = studentScores.get(stuKey) ?? { earned: 0, max: 0 };
        sAcc.earned += earned;
        sAcc.max += max;
        studentScores.set(stuKey, sAcc);

        const qAcc = questionStats.get(snap.questionId) ?? { earned: 0, max: 0 };
        qAcc.earned += earned;
        qAcc.max += max;
        questionStats.set(snap.questionId, qAcc);
      }
    }

    const bands = { exemplary: 0, proficient: 0, developing: 0, unsatisfactory: 0 };
    let sumPct = 0;
    let passedCount = 0;

    for (const { earned, max } of studentScores.values()) {
      const pct = max > 0 ? (earned / max) * 100 : 0;
      sumPct += pct;
      if (pct >= clo.studentPassThreshold) passedCount += 1;
      if (pct >= 85) bands.exemplary += 1;
      else if (pct >= 70) bands.proficient += 1;
      else if (pct >= 55) bands.developing += 1;
      else bands.unsatisfactory += 1;
    }

    const assessedStudents = studentScores.size;
    const directAveragePercent =
      assessedStudents > 0 ? Number((sumPct / assessedStudents).toFixed(1)) : 0;
    const cohortPassRatePercent =
      assessedStudents > 0
        ? Number(((passedCount / assessedStudents) * 100).toFixed(1))
        : 0;

    const indirect = config.indirectRatings.find(
      (r) => r.cloCode.trim().toUpperCase() === normalizedClo,
    );
    const indirectPercent =
      indirect && indirect.responsesCount > 0
        ? Number(((indirect.averageLikert5 / 5) * 100).toFixed(1))
        : null;
    const directIndirectGap =
      indirectPercent !== null && assessedStudents > 0
        ? Number((directAveragePercent - indirectPercent).toFixed(1))
        : null;

    const weakestQuestionIds = Array.from(questionStats.entries())
      .map(([qid, st]) => ({
        qid,
        pct: st.max > 0 ? (st.earned / st.max) * 100 : 0,
      }))
      .sort((a, b) => a.pct - b.pct)
      .slice(0, 3)
      .map((x) => x.qid);

    return {
      cloCode: clo.code,
      description: clo.description,
      bloomTarget: clo.bloomTarget,
      assessedStudents,
      directAveragePercent,
      cohortPassRatePercent,
      cohortTargetPercent: clo.cohortTargetPercent,
      studentPassThreshold: clo.studentPassThreshold,
      targetMet: assessedStudents > 0 && cohortPassRatePercent >= clo.cohortTargetPercent,
      bands,
      indirectPercent,
      indirectResponses: indirect?.responsesCount ?? 0,
      directIndirectGap,
      weakestQuestionIds,
    };
  });

  // Roll up CLO -> PLO attainment matrix
  const ploMap = new Map<
    string,
    { weightedSum: number; totalWeight: number; clos: Set<string> }
  >();
  for (const clo of config.clos) {
    const res = cloResults.find((r) => r.cloCode === clo.code);
    if (!res) continue;
    for (const m of clo.mappedPlos) {
      const code = m.ploCode.trim().toUpperCase();
      if (!code) continue;
      const w = Math.max(0.1, Number(m.weight || 1));
      const cur = ploMap.get(code) ?? {
        weightedSum: 0,
        totalWeight: 0,
        clos: new Set<string>(),
      };
      cur.weightedSum += res.cohortPassRatePercent * w;
      cur.totalWeight += w;
      cur.clos.add(clo.code);
      ploMap.set(code, cur);
    }
  }

  const ploResults: PloAttainmentSummary[] = Array.from(ploMap.entries())
    .map(([ploCode, agg]) => {
      const pct =
        agg.totalWeight > 0
          ? Number((agg.weightedSum / agg.totalWeight).toFixed(1))
          : 0;
      const status: PloAttainmentSummary['status'] =
        pct >= 70 ? 'MET' : pct >= 55 ? 'WATCH' : 'BELOW_TARGET';
      return {
        ploCode,
        contributingClos: Array.from(agg.clos),
        weightedAttainmentPercent: pct,
        status,
      };
    })
    .sort((a, b) => a.ploCode.localeCompare(b.ploCode));

  const overallMetCount = cloResults.filter((r) => r.targetMet).length;
  return { cloResults, ploResults, overallMetCount };
}

function escapeXml(str: string): string {
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&apos;');
}

function makeParagraph(text: string, opts?: { bold?: boolean; sizeHalfPt?: number }): string {
  const sz = opts?.sizeHalfPt ?? 22;
  const b = opts?.bold ? '<w:b/>' : '';
  return `<w:p><w:r><w:rPr>${b}<w:sz w:val="${sz}"/><w:szCs w:val="${sz}"/></w:rPr><w:t xml:space="preserve">${escapeXml(text)}</w:t></w:r></w:p>`;
}

/**
 * Generate a lightweight, valid OOXML (.docx) AUN-QA v4.0 / AACSB Course Assessment & CQI Report.
 */
export function buildObeAccreditationDocxBytes(params: {
  courseCode: string;
  courseName: string;
  config: ObeCourseConfig;
  cloResults: CloAttainmentResult[];
  ploResults: PloAttainmentSummary[];
}): Uint8Array {
  const { courseCode, courseName, config, cloResults, ploResults } = params;

  const title = tx({
    vi: `BÁO CÁO ĐÁNH GIÁ CHUẨN ĐẦU RA HỌC PHẦN (OBE / ${config.accreditationFramework})`,
    en: `COURSE LEARNING OUTCOMES ASSESSMENT REPORT (OBE / ${config.accreditationFramework})`,
    zh: `课程学习成果达成度评估报告 (OBE / ${config.accreditationFramework})`,
  });

  const lines: string[] = [
    makeParagraph(title, { bold: true, sizeHalfPt: 28 }),
    makeParagraph(
      `${tx({ vi: 'Học phần', en: 'Course', zh: '课程' })}: ${courseCode} — ${courseName}`,
      { bold: true },
    ),
    makeParagraph(
      `${tx({ vi: 'Chương trình đào tạo', en: 'Program', zh: '专业项目' })}: ${config.programName || 'Economics & Business'} | ${config.semester} (${config.academicYear})`,
    ),
    makeParagraph(''),
    makeParagraph(
      tx({
        vi: '1. KẾT QUẢ ĐO LƯỜNG CHUẨN ĐẦU RA HỌC PHẦN (CLO — DIRECT & INDIRECT)',
        en: '1. COURSE LEARNING OUTCOMES ATTAINMENT (CLO — DIRECT & INDIRECT)',
        zh: '1. 课程学习成果达成度 (CLO — 直接与间接评估)',
      }),
      { bold: true, sizeHalfPt: 24 },
    ),
  ];

  for (const r of cloResults) {
    const statusLabel = r.targetMet
      ? tx({ vi: 'ĐẠT MỤC TIÊU', en: 'MET', zh: '达标' })
      : tx({ vi: 'CẦN CẢI TIẾN (CQI)', en: 'BELOW TARGET (CQI)', zh: '需持续改进 (CQI)' });
    lines.push(
      makeParagraph(
        `• ${r.cloCode} (${r.bloomTarget}): ${r.description}`,
        { bold: true },
      ),
    );
    lines.push(
      makeParagraph(
        `   - ${tx({ vi: 'Đo lường trực tiếp', en: 'Direct Attainment', zh: '直接评估' })}: ${r.cohortPassRatePercent}% (${tx({ vi: 'Mục tiêu', en: 'Target', zh: '目标' })} >= ${r.cohortTargetPercent}%, N=${r.assessedStudents}, Avg=${r.directAveragePercent}%) => [${statusLabel}]`,
      ),
    );
    lines.push(
      makeParagraph(
        `   - ${tx({ vi: 'Phân tầng năng lực', en: 'Performance Bands', zh: '能力分布' })}: Exemplary=${r.bands.exemplary} | Proficient=${r.bands.proficient} | Developing=${r.bands.developing} | Unsatisfactory=${r.bands.unsatisfactory}`,
      ),
    );
    if (r.indirectPercent !== null) {
      lines.push(
        makeParagraph(
          `   - ${tx({ vi: 'Đo lường gián tiếp (Khảo sát SV)', en: 'Indirect Survey', zh: '学生自评问卷' })}: ${r.indirectPercent}% (N=${r.indirectResponses}, Gap=${r.directIndirectGap ?? 0}%)`,
        ),
      );
    }
  }

  lines.push(makeParagraph(''));
  lines.push(
    makeParagraph(
      tx({
        vi: '2. TỔNG HỢP ĐÓNG GÓP LÊN CHUẨN ĐẦU RA CHƯƠNG TRÌNH (PLO MATRIX)',
        en: '2. PROGRAMME LEARNING OUTCOMES CONTRIBUTION (PLO MATRIX)',
        zh: '2. 专业培养目标贡献汇总 (PLO 矩阵)',
      }),
      { bold: true, sizeHalfPt: 24 },
    ),
  );
  for (const p of ploResults) {
    lines.push(
      makeParagraph(
        `• ${p.ploCode}: ${p.weightedAttainmentPercent}% [${p.status}] — CLOs: ${p.contributingClos.join(', ')}`,
      ),
    );
  }

  lines.push(makeParagraph(''));
  lines.push(
    makeParagraph(
      tx({
        vi: '3. KẾ HOẠCH CẢI TIẾN LIÊN TỤC (CLOSING THE CQI / PDCA LOOP)',
        en: '3. CONTINUOUS QUALITY IMPROVEMENT ACTIONS (CLOSING THE CQI / PDCA LOOP)',
        zh: '3. 持续质量改进行动计划 (CQI / PDCA 闭环)',
      }),
      { bold: true, sizeHalfPt: 24 },
    ),
  );
  if (config.cqiActions.length === 0) {
    lines.push(
      makeParagraph(
        tx({
          vi: 'Chưa ghi nhận hành động CQI bổ sung.',
          en: 'No additional CQI actions recorded yet.',
          zh: '暂未记录额外的 CQI 改进行动。',
        }),
      ),
    );
  } else {
    for (const act of config.cqiActions) {
      lines.push(
        makeParagraph(
          `• [${act.cloCode}] (${act.status}) ${act.rootCause} -> ${act.plannedAction} (${act.owner} | ${act.targetTerm})`,
        ),
      );
    }
  }

  const documentXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:body>
    ${lines.join('\n    ')}
    <w:sectPr><w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1134" w:right="1134" w:bottom="1134" w:left="1134"/></w:sectPr>
  </w:body>
</w:document>`;

  const contentTypesXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
</Types>`;

  const relsXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>`;

  return zipSync({
    '[Content_Types].xml': strToU8(contentTypesXml),
    '_rels/.rels': strToU8(relsXml),
    'word/document.xml': strToU8(documentXml),
  });
}

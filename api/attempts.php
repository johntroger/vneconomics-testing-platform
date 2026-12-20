<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - Attempts, Shuffling, Submission Grading,
 * 5-Minute Email Correction & Orphaned Attempt Sweeper API
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_auth.php';
require_once __DIR__ . '/exams.php';
require_once __DIR__ . '/essay_grader.php';
require_once __DIR__ . '/mailer.php';

/**
 * 32-bit FNV-1a & Mulberry32 deterministic PRNG matching dynamicQuestionEngine.ts
 */
function imul32(int $a, int $b): int
{
    $a &= 0xFFFFFFFF;
    $b &= 0xFFFFFFFF;
    $ah = ($a >> 16) & 0xFFFF;
    $al = $a & 0xFFFF;
    $bh = ($b >> 16) & 0xFFFF;
    $bl = $b & 0xFFFF;
    $res = (($al * $bl) + (((($ah * $bl) + ($al * $bh)) & 0xFFFF) << 16)) & 0xFFFFFFFF;
    if ($res & 0x80000000) {
        return $res - 0x100000000;
    }
    return $res;
}

function fnv1aHashPhp(string $input): int
{
    $hash = 0x811c9dc5;
    $len = strlen($input);
    for ($i = 0; $i < $len; $i++) {
        $hash ^= ord($input[$i]);
        $hash = imul32($hash, 0x01000193) & 0xFFFFFFFF;
    }
    return $hash & 0xFFFFFFFF;
}

function createSeededRngPhp(string $seedStr): callable
{
    $state = fnv1aHashPhp($seedStr);
    if ($state === 0) {
        $state = 1;
    }
    if ($state & 0x80000000) {
        $state -= 0x100000000;
    }

    return static function () use (&$state): float {
        $state = ($state + 0x6d2b79f5) & 0xFFFFFFFF;
        if ($state & 0x80000000) {
            $state -= 0x100000000;
        }
        $u = ($state & 0xFFFFFFFF) >> 15;
        $t = imul32($state ^ $u, 1 | $state);
        $tu = ($t & 0xFFFFFFFF) >> 7;
        $t = (imul32($t ^ $tu, 61 | $t) + $t) & 0xFFFFFFFF;
        if ($t & 0x80000000) {
            $t -= 0x100000000;
        }
        $x = ($t ^ (($t & 0xFFFFFFFF) >> 14)) & 0xFFFFFFFF;
        return $x / 4294967296.0;
    };
}

function seededShufflePhp(array $items, callable $rng): array
{
    $arr = array_values($items);
    for ($i = count($arr) - 1; $i > 0; $i--) {
        $j = (int) floor($rng() * ($i + 1));
        [$arr[$i], $arr[$j]] = [$arr[$j], $arr[$i]];
    }
    return $arr;
}

function buildAssignedQuestionsPhp(array $exam, array $courseQuestions, string $studentCode): array
{
    $byId = [];
    foreach ($courseQuestions as $q) {
        $byId[$q['id']] = $q;
    }

    $slotPointLookup = [];
    foreach ($exam['chapterMatrix'] ?? [] as $rule) {
        if (!empty($rule['pointsPerQuestion']) && (float) $rule['pointsPerQuestion'] > 0) {
            $slotPointLookup[(string) $rule['chapterCategory']] = (float) $rule['pointsPerQuestion'];
        }
    }

    $picked = [];
    $usedIds = [];
    foreach ($exam['pinnedQuestionIds'] ?? [] as $pid) {
        if (isset($byId[$pid]) && empty($usedIds[$pid])) {
            $usedIds[$pid] = true;
            $q = $byId[$pid];
            $picked[] = [
                'question' => $q,
                'slotPoints' => $slotPointLookup[$q['chapterCategory']] ?? (float) $q['points'],
            ];
        }
    }

    $matrix = $exam['chapterMatrix'] ?? [];
    if (count($matrix) > 0) {
        foreach ($matrix as $rule) {
            $cat = (string) ($rule['chapterCategory'] ?? '');
            $already = 0;
            foreach ($picked as $p) {
                if ($p['question']['chapterCategory'] === $cat) {
                    $already++;
                }
            }
            $rem = max(0, ((int) ($rule['questionCount'] ?? 0)) - $already);
            if ($rem === 0) {
                continue;
            }
            $pool = array_values(array_filter(
                $courseQuestions,
                static fn ($q) => $q['chapterCategory'] === $cat && empty($usedIds[$q['id']])
            ));
            $rng = createSeededRngPhp($studentCode . '::' . $exam['id'] . '::pool::' . $cat);
            $doShuffle = !empty($exam['shuffleQuestions']) && (($exam['shuffleMode'] ?? 'FULL_RANDOM') !== 'NONE');
            $reqEasy = max(0, (int) ($rule['easyCount'] ?? 0));
            $reqMed = max(0, (int) ($rule['mediumCount'] ?? 0));
            $reqHard = max(0, (int) ($rule['hardCount'] ?? 0));
            if ($reqEasy + $reqMed + $reqHard > 0) {
                $easyPool = array_values(array_filter($pool, static fn ($q) => ($q['difficulty'] ?? 'MEDIUM') === 'EASY'));
                $medPool = array_values(array_filter($pool, static fn ($q) => ($q['difficulty'] ?? 'MEDIUM') === 'MEDIUM'));
                $hardPool = array_values(array_filter($pool, static fn ($q) => !in_array($q['difficulty'] ?? 'MEDIUM', ['EASY', 'MEDIUM'], true)));
                if ($doShuffle) {
                    $easyPool = seededShufflePhp($easyPool, $rng);
                    $medPool = seededShufflePhp($medPool, $rng);
                    $hardPool = seededShufflePhp($hardPool, $rng);
                }
                $pickedDiff = array_merge(
                    array_slice($easyPool, 0, $reqEasy),
                    array_slice($medPool, 0, $reqMed),
                    array_slice($hardPool, 0, $reqHard)
                );
                $diffIds = [];
                foreach ($pickedDiff as $pd) {
                    $diffIds[$pd['id']] = true;
                }
                $restPool = $doShuffle ? seededShufflePhp($pool, $rng) : $pool;
                $leftovers = array_values(array_filter($restPool, static fn ($q) => empty($diffIds[$q['id']])));
                $selected = array_merge($pickedDiff, $leftovers);
            } elseif ($doShuffle) {
                $easy = seededShufflePhp(array_values(array_filter($pool, static fn ($q) => ($q['difficulty'] ?? 'MEDIUM') === 'EASY')), $rng);
                $medium = seededShufflePhp(array_values(array_filter($pool, static fn ($q) => ($q['difficulty'] ?? 'MEDIUM') === 'MEDIUM')), $rng);
                $hard = seededShufflePhp(array_values(array_filter($pool, static fn ($q) => !in_array($q['difficulty'] ?? 'MEDIUM', ['EASY', 'MEDIUM'], true))), $rng);
                $buckets = seededShufflePhp([$easy, $medium, $hard], $rng);
                $balanced = [];
                $round = 0;
                while (count($balanced) < count($pool)) {
                    $added = false;
                    foreach ($buckets as $b) {
                        if ($round < count($b)) {
                            $balanced[] = $b[$round];
                            $added = true;
                        }
                    }
                    if (!$added) {
                        break;
                    }
                    $round++;
                }
                $selected = $balanced;
            } else {
                $selected = $pool;
            }
            foreach (array_slice($selected, 0, $rem) as $q) {
                $usedIds[$q['id']] = true;
                $pts = !empty($rule['pointsPerQuestion']) && (float) $rule['pointsPerQuestion'] > 0
                    ? (float) $rule['pointsPerQuestion']
                    : (float) $q['points'];
                $picked[] = ['question' => $q, 'slotPoints' => $pts];
            }
        }
    } else {
        foreach ($courseQuestions as $q) {
            if (empty($usedIds[$q['id']])) {
                $usedIds[$q['id']] = true;
                $picked[] = ['question' => $q, 'slotPoints' => (float) $q['points']];
            }
        }
    }

    $orderRng = createSeededRngPhp($studentCode . '::' . $exam['id'] . '::order');
    $ordered = $picked;
    $modeStr = (string) ($exam['shuffleMode'] ?? 'FULL_RANDOM');
    $activeModes = array_values(array_filter(array_map('trim', explode('+', $modeStr))));
    if (!empty($exam['shuffleQuestions']) && !in_array('NONE', $activeModes, true)) {
        $shuffleByChapter = static function (array $list) use ($orderRng): array {
            $chapters = [];
            foreach ($list as $p) {
                $ch = $p['question']['chapterCategory'];
                if (!in_array($ch, $chapters, true)) {
                    $chapters[] = $ch;
                }
            }
            $out = [];
            foreach ($chapters as $ch) {
                $sub = array_values(array_filter($list, static fn ($p) => $p['question']['chapterCategory'] === $ch));
                foreach (seededShufflePhp($sub, $orderRng) as $item) {
                    $out[] = $item;
                }
            }
            return $out;
        };

        if (in_array('ESSAY_LAST', $activeModes, true)) {
            $nonEssayRaw = array_values(array_filter($picked, static fn ($p) => $p['question']['type'] !== 'ESSAY'));
            $essayRaw = array_values(array_filter($picked, static fn ($p) => $p['question']['type'] === 'ESSAY'));
            $nonEssay = in_array('BY_CHAPTER', $activeModes, true)
                ? $shuffleByChapter($nonEssayRaw)
                : seededShufflePhp($nonEssayRaw, $orderRng);
            $essay = in_array('BY_CHAPTER', $activeModes, true)
                ? $shuffleByChapter($essayRaw)
                : seededShufflePhp($essayRaw, $orderRng);
            $ordered = array_merge($nonEssay, $essay);
        } elseif (in_array('BY_CHAPTER', $activeModes, true)) {
            $ordered = $shuffleByChapter($picked);
        } elseif (in_array('FULL_RANDOM', $activeModes, true)) {
            $ordered = seededShufflePhp($picked, $orderRng);
        }
    }

    $assigned = [];
    foreach ($ordered as $idx => $entry) {
        $q = $entry['question'];
        $vars = [];
        if (is_array($q['dynamicVars'] ?? null)) {
            $varRng = createSeededRngPhp($studentCode . '::' . $exam['id'] . '::' . $q['id'] . '::vars');
            foreach ($q['dynamicVars'] as $spec) {
                $step = ($spec['step'] ?? 1) > 0 ? (float) $spec['step'] : 1.0;
                $stepsCount = max(0, (int) floor(((float) $spec['max'] - (float) $spec['min']) / $step));
                $k = (int) floor($varRng() * ($stepsCount + 1));
                $val = (float) $spec['min'] + $k * $step;
                $vars[(string) $spec['name']] = round($val, 3);
            }
        }

        $optOrderIds = null;
        if (is_array($q['options'] ?? null) && count($q['options']) > 0) {
            $optRng = createSeededRngPhp($studentCode . '::' . $exam['id'] . '::' . $q['id'] . '::opts');
            if (!empty($exam['shuffleOptions'])) {
                $regular = [];
                $pinned = [];
                foreach ($q['options'] as $opt) {
                    $txt = (string) ($opt['text'] ?? '');
                    if (!empty($opt['pinLast']) || preg_match('/tất cả.*(trên|đều đúng)|cả [abc].*đều đúng|không có phương án nào/iu', $txt) === 1) {
                        $pinned[] = $opt;
                    } else {
                        $regular[] = $opt;
                    }
                }
                $shuffled = array_merge(seededShufflePhp($regular, $optRng), $pinned);
                $optOrderIds = array_map(static fn ($o) => (string) $o['id'], $shuffled);
            } else {
                $optOrderIds = array_map(static fn ($o) => (string) $o['id'], $q['options']);
            }
        }

        $assigned[] = [
            'questionId' => $q['id'],
            'chapterCategory' => $q['chapterCategory'],
            'orderIndex' => $idx,
            'maxPoints' => round((float) $entry['slotPoints'], 2),
            'seedVars' => count($vars) > 0 ? $vars : new stdClass(),
            'renderedContent' => interpolateTemplateVars((string) $q['content'], $vars),
            'optionOrderIds' => $optOrderIds,
        ];
    }

    return $assigned;
}

function finalizeAndGradeAttempt(
    PDO $pdo,
    string $attemptId,
    bool $forcedByRejectOrSweep = false,
    ?array $clientAnswers = null,
    ?array $clientViolations = null,
    ?array $preloadedExamRow = null,
    ?array $preloadedQMap = null
): array {
    $stmt = $pdo->prepare('SELECT * FROM exam_attempts WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $attemptId]);
    $attRow = $stmt->fetch();
    if (!$attRow) {
        throw new RuntimeException('Không tìm thấy bài làm.');
    }

    if ($preloadedExamRow !== null) {
        $examRow = $preloadedExamRow;
    } else {
        $examStmt = $pdo->prepare('SELECT * FROM exams WHERE id = :id LIMIT 1');
        $examStmt->execute([':id' => $attRow['exam_id']]);
        $examRow = $examStmt->fetch();
    }
    $exam = $examRow ? formatExamRow($examRow, false) : ['title' => 'Bài kiểm tra', 'emailDeliveryMode' => 'IMMEDIATE', 'status' => 'OPEN'];

    $assigned = decodeJsonSafe($attRow['assigned_questions_json'] ?? null, []);
    $qMap = [];
    if ($preloadedQMap !== null) {
        $qMap = $preloadedQMap;
    } elseif ($examRow && is_array($assigned) && count($assigned) > 0) {
        $assignedIds = [];
        foreach ($assigned as $slot) {
            $sqid = trim((string) ($slot['questionId'] ?? ''));
            if ($sqid !== '') {
                $assignedIds[$sqid] = $sqid;
            }
        }
        $idList = array_values($assignedIds);
        if (count($idList) > 0) {
            foreach (array_chunk($idList, 200) as $idChunk) {
                $ph = implode(',', array_fill(0, count($idChunk), '?'));
                $qStmt = $pdo->prepare(
                    "SELECT id, course_id, owner_id, chapter_category, difficulty, type, content, options_json, correct_option_ids_json, true_false_items_json, blank_slots_json, numerical_template, numerical_params_json, numerical_formula, numerical_unit, sample_answer, grading_rubric_json, points, max_chars, is_dynamic_formula, created_at
                     FROM questions WHERE id IN ($ph)"
                );
                $qStmt->execute($idChunk);
                foreach ($qStmt->fetchAll() as $qr) {
                    $qMap[(string) $qr['id']] = formatQuestionRow($qr, false);
                }
            }
        }
    }

    // Load existing answers in DB
    $ansStmt = $pdo->prepare('SELECT * FROM attempt_answers WHERE attempt_id = :aid');
    $ansStmt->execute([':aid' => $attemptId]);
    $dbAnswers = [];
    foreach ($ansStmt->fetchAll() as $ar) {
        $dbAnswers[(string) $ar['question_id']] = $ar;
    }

    if (getDbDriver() === 'mysql') {
        $upsertAns = $pdo->prepare(
            'INSERT INTO attempt_answers (id, attempt_id, question_id, chapter_category, rendered_seed_vars, answer_payload, keystroke_telemetry, is_correct, max_points, earned_points, grading_feedback, grading_status, rubric_breakdown_json, matched_highlights_json, blocked_highlights_json, honeypot_triggered)
             VALUES (:id, :attempt_id, :question_id, :chapter_category, :rendered_seed_vars, :answer_payload, :keystroke_telemetry, :is_correct, :max_points, :earned_points, :grading_feedback, :grading_status, :rubric_breakdown_json, :matched_highlights_json, :blocked_highlights_json, :honeypot_triggered)
             ON DUPLICATE KEY UPDATE
                rendered_seed_vars = VALUES(rendered_seed_vars),
                answer_payload = VALUES(answer_payload),
                keystroke_telemetry = VALUES(keystroke_telemetry),
                is_correct = VALUES(is_correct),
                max_points = VALUES(max_points),
                earned_points = VALUES(earned_points),
                grading_feedback = VALUES(grading_feedback),
                grading_status = VALUES(grading_status),
                rubric_breakdown_json = VALUES(rubric_breakdown_json),
                matched_highlights_json = VALUES(matched_highlights_json),
                blocked_highlights_json = VALUES(blocked_highlights_json),
                honeypot_triggered = VALUES(honeypot_triggered)'
        );
    } else {
        $upsertAns = $pdo->prepare(
            'INSERT INTO attempt_answers (id, attempt_id, question_id, chapter_category, rendered_seed_vars, answer_payload, keystroke_telemetry, is_correct, max_points, earned_points, grading_feedback, grading_status, rubric_breakdown_json, matched_highlights_json, blocked_highlights_json, honeypot_triggered)
             VALUES (:id, :attempt_id, :question_id, :chapter_category, :rendered_seed_vars, :answer_payload, :keystroke_telemetry, :is_correct, :max_points, :earned_points, :grading_feedback, :grading_status, :rubric_breakdown_json, :matched_highlights_json, :blocked_highlights_json, :honeypot_triggered)
             ON CONFLICT(attempt_id, question_id) DO UPDATE SET
                rendered_seed_vars = excluded.rendered_seed_vars,
                answer_payload = excluded.answer_payload,
                keystroke_telemetry = excluded.keystroke_telemetry,
                is_correct = excluded.is_correct,
                max_points = excluded.max_points,
                earned_points = excluded.earned_points,
                grading_feedback = excluded.grading_feedback,
                grading_status = excluded.grading_status,
                rubric_breakdown_json = excluded.rubric_breakdown_json,
                matched_highlights_json = excluded.matched_highlights_json,
                blocked_highlights_json = excluded.blocked_highlights_json,
                honeypot_triggered = excluded.honeypot_triggered'
        );
    }

    $autoScore = 0.0;
    $essayScore = 0.0;
    $maxTotal = 0.0;
    $aiHoneypot = false;
    $formattedAnswers = [];

    foreach ($assigned as $slot) {
        $qid = (string) ($slot['questionId'] ?? '');
        $maxPts = (float) ($slot['maxPoints'] ?? 1.0);
        $maxTotal += $maxPts;
        $seedVars = is_array($slot['seedVars'] ?? null) ? $slot['seedVars'] : [];
        $existingDb = $dbAnswers[$qid] ?? null;
        $clientAns = is_array($clientAnswers) && isset($clientAnswers[$qid]) ? $clientAnswers[$qid] : null;

        $payload = $clientAns['answerPayload'] ?? ($existingDb ? decodeJsonSafe($existingDb['answer_payload'] ?? null, '') : '');
        $telemetry = $clientAns['keystrokeTelemetry'] ?? ($existingDb ? decodeJsonSafe($existingDb['keystroke_telemetry'] ?? null, null) : null);

        // Respect MANUAL_OVERRIDE if instructor already overrode
        if ($existingDb && ($existingDb['grading_status'] ?? '') === 'MANUAL_OVERRIDE') {
            $earned = (float) $existingDb['earned_points'];
            $essayScore += $earned;
            $formattedAnswers[] = [
                'questionId' => $qid,
                'chapterCategory' => (string) ($slot['chapterCategory'] ?? ''),
                'isCorrect' => $existingDb['is_correct'] === null ? null : (bool) $existingDb['is_correct'],
                'maxPoints' => $maxPts,
                'earnedPoints' => $earned,
                'gradingFeedback' => (string) ($existingDb['grading_feedback'] ?? ''),
                'gradingStatus' => 'MANUAL_OVERRIDE',
                'rubricBreakdown' => decodeJsonSafe($existingDb['rubric_breakdown_json'] ?? null, null),
                'matchedHighlights' => decodeJsonSafe($existingDb['matched_highlights_json'] ?? null, null),
                'blockedHighlights' => decodeJsonSafe($existingDb['blocked_highlights_json'] ?? null, null),
                'honeypotTriggered' => (bool) ($existingDb['honeypot_triggered'] ?? false),
            ];
            continue;
        }

        $q = $qMap[$qid] ?? null;
        if ($q !== null) {
            $graded = gradeAnyQuestionPhp($q, $payload, $seedVars, $maxPts);
        } else {
            // Security: Never trust client-supplied earnedPoints/isCorrect when question is missing in DB
            $graded = [
                'isCorrect' => false,
                'maxPoints' => $maxPts,
                'earnedPoints' => 0.0,
                'gradingStatus' => 'AUTO',
                'gradingFeedback' => 'Câu hỏi không còn tồn tại trong ngân hàng đề',
                'honeypotTriggered' => false,
            ];
        }

        if (!empty($graded['honeypotTriggered'])) {
            $aiHoneypot = true;
        }

        if (($graded['gradingStatus'] ?? 'AUTO') === 'AUTO') {
            $autoScore += (float) $graded['earnedPoints'];
        } else {
            $essayScore += (float) $graded['earnedPoints'];
        }

        $upsertAns->execute([
            ':id' => $existingDb['id'] ?? generateId('ans'),
            ':attempt_id' => $attemptId,
            ':question_id' => $qid,
            ':chapter_category' => (string) ($slot['chapterCategory'] ?? ''),
            ':rendered_seed_vars' => json_encode($seedVars, JSON_UNESCAPED_UNICODE),
            ':answer_payload' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            ':keystroke_telemetry' => $telemetry ? json_encode($telemetry, JSON_UNESCAPED_UNICODE) : null,
            ':is_correct' => $graded['isCorrect'] ? 1 : 0,
            ':max_points' => $maxPts,
            ':earned_points' => (float) $graded['earnedPoints'],
            ':grading_feedback' => (string) ($graded['gradingFeedback'] ?? ''),
            ':grading_status' => (string) ($graded['gradingStatus'] ?? 'AUTO'),
            ':rubric_breakdown_json' => isset($graded['rubricBreakdown']) ? json_encode($graded['rubricBreakdown'], JSON_UNESCAPED_UNICODE) : null,
            ':matched_highlights_json' => isset($graded['matchedHighlights']) ? json_encode($graded['matchedHighlights'], JSON_UNESCAPED_UNICODE) : null,
            ':blocked_highlights_json' => isset($graded['blockedHighlights']) ? json_encode($graded['blockedHighlights'], JSON_UNESCAPED_UNICODE) : null,
            ':honeypot_triggered' => !empty($graded['honeypotTriggered']) ? 1 : 0,
        ]);

        $formattedAnswers[] = [
            'questionId' => $qid,
            'chapterCategory' => (string) ($slot['chapterCategory'] ?? ''),
            'isCorrect' => $graded['isCorrect'] ?? null,
            'maxPoints' => $maxPts,
            'earnedPoints' => (float) $graded['earnedPoints'],
            'gradingFeedback' => (string) ($graded['gradingFeedback'] ?? ''),
            'gradingStatus' => (string) ($graded['gradingStatus'] ?? 'AUTO'),
            'rubricBreakdown' => $graded['rubricBreakdown'] ?? null,
            'matchedHighlights' => $graded['matchedHighlights'] ?? null,
            'blockedHighlights' => $graded['blockedHighlights'] ?? null,
            'honeypotTriggered' => !empty($graded['honeypotTriggered']),
        ];
    }

    // Sync client-recorded violations if provided during offline-first submit
    if (is_array($clientViolations) && count($clientViolations) > 0) {
        $chkV = $pdo->prepare('SELECT COUNT(*) FROM violation_logs WHERE id = :id');
        $insV = $pdo->prepare('INSERT INTO violation_logs (id, attempt_id, severity, event_type, duration_seconds, detail, occurred_at) VALUES (:id, :aid, :sev, :et, :dur, :det, :occ)');
        foreach ($clientViolations as $v) {
            $vid = (string) ($v['id'] ?? generateId('vio'));
            $chkV->execute([':id' => $vid]);
            if ((int) $chkV->fetchColumn() === 0) {
                $insV->execute([
                    ':id' => $vid,
                    ':aid' => $attemptId,
                    ':sev' => (string) ($v['severity'] ?? 'MAJOR_LEAVE'),
                    ':et' => (string) ($v['eventType'] ?? 'CLIENT_SYNC'),
                    ':dur' => (int) ($v['durationSeconds'] ?? 0),
                    ':det' => (string) ($v['detail'] ?? ''),
                    ':occ' => (string) ($v['occurredAt'] ?? nowIso()),
                ]);
            }
        }
    }

    $autoScore = round($autoScore, 2);
    $essayScore = round($essayScore, 2);
    $totalScore = round($autoScore + $essayScore, 2);
    $maxTotal = max(0.01, round($maxTotal, 2));
    $scale10 = round(($totalScore / $maxTotal) * 10, 2);
    $now = nowIso();
    $status = $forcedByRejectOrSweep ? 'AUTO_SUBMITTED' : 'SUBMITTED';
    $isDemoExam = isDemoExamRecord($exam);
    $isDelayed = ($exam['emailDeliveryMode'] ?? 'IMMEDIATE') === 'DELAYED_BATCH' && ($exam['status'] ?? 'OPEN') !== 'CLOSED';
    $emailStatus = $isDemoExam ? 'DEMO_SKIPPED' : ($isDelayed ? 'RECEIPT_SENT' : 'SENT');

    $updAtt = $pdo->prepare(
        'UPDATE exam_attempts SET status=:st, locked_at=NULL, auto_score=:as, essay_score=:es, total_score=:ts, max_total_score=:mts, scale10_score=:s10, ai_flag=CASE WHEN ai_flag=1 OR :hp=1 THEN 1 ELSE 0 END, email_sent_status=:ess, email_sent_at=:esa, submitted_at=COALESCE(submitted_at, :sub) WHERE id=:id'
    );
    $updAtt->execute([
        ':st' => $status,
        ':as' => $autoScore,
        ':es' => $essayScore,
        ':ts' => $totalScore,
        ':mts' => $maxTotal,
        ':s10' => $scale10,
        ':hp' => $aiHoneypot ? 1 : 0,
        ':ess' => $emailStatus,
        ':esa' => $now,
        ':sub' => $now,
        ':id' => $attemptId,
    ]);

    $fresh = $pdo->prepare('SELECT * FROM exam_attempts WHERE id = :id LIMIT 1');
    $fresh->execute([':id' => $attemptId]);
    $finalRow = $fresh->fetch();

    return [
        'attempt' => [
            'id' => $finalRow['id'],
            'examId' => $finalRow['exam_id'],
            'studentCode' => $finalRow['student_code'],
            'studentName' => $finalRow['student_name'],
            'studentEmail' => $finalRow['student_email'],
            'className' => $finalRow['class_name'],
            'status' => $finalRow['status'],
            'autoScore' => (float) $finalRow['auto_score'],
            'essayScore' => (float) $finalRow['essay_score'],
            'totalScore' => (float) $finalRow['total_score'],
            'maxTotalScore' => (float) $finalRow['max_total_score'],
            'scale10Score' => (float) $finalRow['scale10_score'],
            'integrityScore' => (int) $finalRow['integrity_score'],
            'submittedAt' => $finalRow['submitted_at'],
            'emailSentStatus' => $finalRow['email_sent_status'],
        ],
        'exam' => $exam,
        'answers' => $formattedAnswers,
        'isDelayed' => $isDelayed,
    ];
}

function formatAttemptAnswerRowPhp(array $a, bool $includeGrading = true): array
{
    $rsv = decodeJsonSafe($a['rendered_seed_vars'] ?? null, []);
    $kt = decodeJsonSafe($a['keystroke_telemetry'] ?? null, null);
    $entry = [
        'questionId' => $a['question_id'],
        'chapterCategory' => (string) ($a['chapter_category'] ?? ''),
        'renderedSeedVars' => (is_array($rsv) && count($rsv) > 0) ? $rsv : new stdClass(),
        'answerPayload' => decodeJsonSafe($a['answer_payload'] ?? null, ''),
        'isCorrect' => $includeGrading ? ($a['is_correct'] === null ? null : (bool) $a['is_correct']) : null,
        'maxPoints' => (float) $a['max_points'],
        'earnedPoints' => $includeGrading ? (float) $a['earned_points'] : 0.0,
        'gradingFeedback' => $includeGrading ? ($a['grading_feedback'] ?? '') : '',
        'gradingStatus' => $includeGrading ? (string) ($a['grading_status'] ?: 'AUTO') : 'AUTO',
        'honeypotTriggered' => $includeGrading ? (bool) ($a['honeypot_triggered'] ?? false) : false,
    ];
    if ($kt !== null) {
        $entry['keystrokeTelemetry'] = $kt;
    }
    if ($includeGrading) {
        $rb = decodeJsonSafe($a['rubric_breakdown_json'] ?? null, null);
        $mh = decodeJsonSafe($a['matched_highlights_json'] ?? null, null);
        $bh = decodeJsonSafe($a['blocked_highlights_json'] ?? null, null);
        if ($rb !== null) {
            $entry['rubricBreakdown'] = $rb;
        }
        if ($mh !== null) {
            $entry['matchedHighlights'] = $mh;
        }
        if ($bh !== null) {
            $entry['blockedHighlights'] = $bh;
        }
    }
    return $entry;
}

/**
 * Batch-load attempt_answers for many attempts in 200-ID chunks (eliminates N+1 queries).
 * Returns [attemptId => [questionId => formattedAnswer]].
 */
function fetchAttemptAnswersBatchPhp(PDO $pdo, array $attemptIds, bool $includeGrading = true): array
{
    $grouped = [];
    if (count($attemptIds) === 0) {
        return $grouped;
    }
    foreach (array_chunk(array_values(array_unique($attemptIds)), 200) as $chunk) {
        $ph = implode(',', array_fill(0, count($chunk), '?'));
        $stmt = $pdo->prepare("SELECT * FROM attempt_answers WHERE attempt_id IN ($ph)");
        $stmt->execute($chunk);
        foreach ($stmt->fetchAll() as $a) {
            $aid = (string) $a['attempt_id'];
            $grouped[$aid][(string) $a['question_id']] = formatAttemptAnswerRowPhp($a, $includeGrading);
        }
    }
    return $grouped;
}

/**
 * Hydrate attempt_answers keyed by questionId so proctor/resume endpoints share one mapper.
 */
function fetchAttemptAnswersMapPhp(PDO $pdo, string $attemptId, bool $includeGrading = true): array
{
    $batch = fetchAttemptAnswersBatchPhp($pdo, [$attemptId], $includeGrading);
    return $batch[$attemptId] ?? [];
}

function normalizeRosterTextPhp(string $val): string
{
    $collapsed = trim(preg_replace('/\s+/u', ' ', $val) ?? $val);
    return function_exists('mb_strtolower') ? mb_strtolower($collapsed, 'UTF-8') : strtolower($collapsed);
}

function normalizeRosterDobPhp(string $val): string
{
    $s = trim($val);
    if ($s === '') {
        return '';
    }
    if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $s, $m)) {
        return sprintf('%02d-%02d-%04d', (int) $m[1], (int) $m[2], (int) $m[3]);
    }
    if (preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/', $s, $m)) {
        return sprintf('%02d-%02d-%04d', (int) $m[3], (int) $m[2], (int) $m[1]);
    }
    return normalizeRosterTextPhp($s);
}

function appendLoginDevicePhp(?string $rawJson, string $deviceToken, string $deviceLabel, ?float $lat, ?float $lng): array
{
    $list = decodeJsonSafe($rawJson, []);
    if (!is_array($list)) {
        $list = [];
    }
    $cleanLabel = $deviceLabel !== '' ? $deviceLabel : 'Trình duyệt không xác định';
    $found = false;
    foreach ($list as &$item) {
        if (($item['deviceToken'] ?? '') === $deviceToken && ($item['deviceLabel'] ?? '') === $cleanLabel) {
            $item['at'] = nowIso();
            if ($lat !== null && $lng !== null) {
                $item['lat'] = $lat;
                $item['lng'] = $lng;
            }
            $found = true;
            break;
        }
    }
    unset($item);
    if (!$found) {
        $list[] = [
            'deviceToken' => $deviceToken,
            'deviceLabel' => $cleanLabel,
            'lat' => $lat,
            'lng' => $lng,
            'at' => nowIso(),
        ];
    }
    return $list;
}

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    applyCorsHeaders();
    $pdo = getDb();
    $action = $_GET['action'] ?? '';
    $body = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' ? [] : readJsonBody();

    if ($action === 'start') {
        checkIpRateLimit('exam_start', 30, 60);
        try {
        $pin = strtoupper(trim((string) ($body['pin'] ?? '')));
        $examIdParam = trim((string) ($body['examId'] ?? ''));
        $studentCode = strtoupper(trim((string) ($body['studentCode'] ?? '')));
        $lastName = trim((string) ($body['lastName'] ?? ''));
        $firstName = trim((string) ($body['firstName'] ?? ''));
        $gender = trim((string) ($body['gender'] ?? ''));
        $dob = trim((string) ($body['dob'] ?? ''));
        $studentName = trim((string) ($body['studentName'] ?? ''));
        if ($studentName === '' && ($lastName !== '' || $firstName !== '')) {
            $studentName = trim($lastName . ' ' . $firstName);
        }
        $studentEmail = strtolower(trim((string) ($body['studentEmail'] ?? '')));
        $className = trim((string) ($body['className'] ?? ''));
        $deviceToken = trim((string) ($body['deviceToken'] ?? generateId('dev')));
        $deviceLabel = trim((string) ($body['deviceLabel'] ?? ''));
        $locationLat = isset($body['locationLat']) && is_numeric($body['locationLat']) ? (float) $body['locationLat'] : null;
        $locationLng = isset($body['locationLng']) && is_numeric($body['locationLng']) ? (float) $body['locationLng'] : null;
        $locationAccuracy = isset($body['locationAccuracy']) && is_numeric($body['locationAccuracy']) ? (float) $body['locationAccuracy'] : null;

        if ($studentCode === '' || $studentEmail === '') {
            jsonError('Thiếu MSSV hoặc Email sinh viên.', 400);
        }

        $examRow = null;
        $requestedShiftId = trim((string) ($body['shiftId'] ?? ''));
        $shiftRow = null;
        if ($requestedShiftId !== '') {
            $sStmt = $pdo->prepare('SELECT * FROM exam_shifts WHERE id = :sid LIMIT 1');
            $sStmt->execute([':sid' => $requestedShiftId]);
            $shiftRow = $sStmt->fetch() ?: null;
            if ($shiftRow && $examIdParam === '') {
                $examIdParam = (string) $shiftRow['exam_id'];
            }
        }
        if ($examIdParam !== '') {
            $stmtE = $pdo->prepare('SELECT * FROM exams WHERE id = :id LIMIT 1');
            $stmtE->execute([':id' => $examIdParam]);
            $examRow = $stmtE->fetch() ?: null;
        }
        if (!$examRow && $pin !== '') {
            $sPinStmt = $pdo->prepare("SELECT * FROM exam_shifts WHERE UPPER(room_pin) = :pin ORDER BY (CASE WHEN status IN ('OPEN', 'WAITING') THEN 0 ELSE 1 END), created_at DESC LIMIT 1");
            $sPinStmt->execute([':pin' => $pin]);
            $pinShift = $sPinStmt->fetch() ?: null;
            if ($pinShift) {
                $shiftRow = $shiftRow ?: $pinShift;
                $stmtE = $pdo->prepare('SELECT * FROM exams WHERE id = :id LIMIT 1');
                $stmtE->execute([':id' => $pinShift['exam_id']]);
                $examRow = $stmtE->fetch() ?: null;
            }
        }
        if (!$examRow && $pin !== '') {
            $stmtE = $pdo->prepare('SELECT * FROM exams WHERE UPPER(room_pin) = :pin LIMIT 1');
            $stmtE->execute([':pin' => $pin]);
            $examRow = $stmtE->fetch() ?: null;
        }

        // If frontend hybrid sent an ID of an exam not yet synced to DB, allow sync fallback? Reject if invalid PIN on server mode.
        if (!$examRow) {
            if ($pin !== '') {
                jsonError('Không tìm thấy phòng thi với mã PIN này.', 404);
            }
            jsonResponse(['ok' => true, 'synced' => false, 'reason' => 'exam_not_in_server_db']);
        }

        $exam = formatExamRow($examRow, false);
        if (!$shiftRow && $requestedShiftId !== '') {
            $sStmt = $pdo->prepare('SELECT * FROM exam_shifts WHERE id = :sid AND exam_id = :eid LIMIT 1');
            $sStmt->execute([':sid' => $requestedShiftId, ':eid' => $exam['id']]);
            $shiftRow = $sStmt->fetch() ?: null;
        }
        if (!$shiftRow && $pin !== '') {
            $sStmt = $pdo->prepare("SELECT * FROM exam_shifts WHERE exam_id = :eid AND UPPER(room_pin) = :pin ORDER BY (CASE WHEN status IN ('OPEN', 'WAITING') THEN 0 ELSE 1 END), created_at DESC LIMIT 1");
            $sStmt->execute([':eid' => $exam['id'], ':pin' => $pin]);
            $shiftRow = $sStmt->fetch() ?: null;
        }
        if (!$shiftRow) {
            $sStmt = $pdo->prepare("SELECT * FROM exam_shifts WHERE exam_id = :eid ORDER BY (CASE WHEN status IN ('OPEN', 'WAITING') THEN 0 ELSE 1 END), created_at DESC LIMIT 1");
            $sStmt->execute([':eid' => $exam['id']]);
            $shiftRow = $sStmt->fetch() ?: null;
        }
        $resolvedShiftId = $shiftRow ? (string) $shiftRow['id'] : null;
        if ($shiftRow) {
            $exam['status'] = (string) ($shiftRow['status'] ?? $exam['status']);
            $exam['roomPin'] = (string) ($shiftRow['room_pin'] ?? $exam['roomPin']);
            $exam['lateEntryMinutes'] = max(0, (int) ($shiftRow['late_entry_minutes'] ?? $exam['lateEntryMinutes'] ?? 0));
            $exam['scheduledStartAt'] = !empty($shiftRow['scheduled_start_at']) ? (string) $shiftRow['scheduled_start_at'] : ($exam['scheduledStartAt'] ?? '');
            $exam['scheduledEndAt'] = !empty($shiftRow['scheduled_end_at']) ? (string) $shiftRow['scheduled_end_at'] : ($exam['scheduledEndAt'] ?? '');
            $exam['rosterWhitelist'] = decodeJsonSafe($shiftRow['roster_whitelist_json'] ?? null, []);
            $exam['rosterEntries'] = decodeJsonSafe($shiftRow['roster_entries_json'] ?? null, []);
        }
        $nowTs = time();
        $schedStart = !empty($exam['scheduledStartAt']) ? strtotime((string) $exam['scheduledStartAt']) : false;
        $schedEnd = !empty($exam['scheduledEndAt']) ? strtotime((string) $exam['scheduledEndAt']) : false;
        if ($exam['status'] !== 'CLOSED') {
            if ($schedEnd !== false && $nowTs > $schedEnd) {
                $exam['status'] = 'CLOSED';
            } elseif ($schedStart !== false && $nowTs < $schedStart) {
                jsonError('Chưa tới giờ mở phòng thi theo lịch hẹn.', 403);
            } elseif ($schedStart !== false && $nowTs >= $schedStart && $exam['status'] === 'DRAFT') {
                $exam['status'] = 'OPEN';
            }
        }
        if (!in_array($exam['status'], ['OPEN', 'WAITING'], true)) {
            jsonError(
                $exam['status'] === 'CLOSED'
                    ? 'Ca thi này đã kết thúc và đóng cổng nộp bài.'
                    : 'Phòng thi đang ở trạng thái Nháp, giảng viên chưa mở phòng.',
                403
            );
        }
        $examRow['status'] = $exam['status'];

        $whitelist = array_map(static fn ($s) => strtoupper(trim((string) $s)), $exam['rosterWhitelist'] ?? []);
        if (count($whitelist) > 0 && !in_array($studentCode, $whitelist, true)) {
            jsonError("MSSV $studentCode không có tên trong danh sách ca thi này.", 403);
        }

        $rosterEntries = is_array($exam['rosterEntries'] ?? null) ? $exam['rosterEntries'] : [];
        if (count($rosterEntries) > 0) {
            $matchedRoster = null;
            foreach ($rosterEntries as $entry) {
                if (strtoupper(trim((string) ($entry['studentCode'] ?? ''))) === $studentCode) {
                    $matchedRoster = $entry;
                    break;
                }
            }
            if (!$matchedRoster) {
                jsonError("MSSV $studentCode không có tên trong danh sách sinh viên được phép thi ca này.", 403);
            }
            $mismatches = [];
            if (normalizeRosterTextPhp($lastName) !== normalizeRosterTextPhp((string) ($matchedRoster['lastName'] ?? ''))) {
                $mismatches[] = 'Họ đệm';
            }
            if (normalizeRosterTextPhp($firstName) !== normalizeRosterTextPhp((string) ($matchedRoster['firstName'] ?? ''))) {
                $mismatches[] = 'Tên';
            }
            if (normalizeRosterTextPhp($gender) !== normalizeRosterTextPhp((string) ($matchedRoster['gender'] ?? ''))) {
                $mismatches[] = 'Giới tính';
            }
            if (normalizeRosterDobPhp($dob) !== normalizeRosterDobPhp((string) ($matchedRoster['dob'] ?? ''))) {
                $mismatches[] = 'Ngày sinh';
            }
            if (count($mismatches) > 0) {
                jsonError('Thông tin sinh viên không khớp với danh sách ca thi (kiểm tra lại: ' . implode(', ', $mismatches) . ').', 403);
            }
        }

        if ($resolvedShiftId !== null) {
            $existingStmt = $pdo->prepare('SELECT * FROM exam_attempts WHERE shift_id = :sid AND UPPER(student_code) = :sc ORDER BY started_at DESC');
            $existingStmt->execute([':sid' => $resolvedShiftId, ':sc' => $studentCode]);
        } else {
            $existingStmt = $pdo->prepare('SELECT * FROM exam_attempts WHERE exam_id = :eid AND UPPER(student_code) = :sc ORDER BY started_at DESC');
            $existingStmt->execute([':eid' => $exam['id'], ':sc' => $studentCode]);
        }
        $allStudentAttempts = $existingStmt->fetchAll();
        $activeAttempt = null;
        $submittedAttempts = [];
        foreach ($allStudentAttempts as $rowAtt) {
            if (in_array($rowAtt['status'], ['SUBMITTED', 'AUTO_SUBMITTED'], true)) {
                $submittedAttempts[] = $rowAtt;
            } else {
                if ($activeAttempt === null) {
                    $activeAttempt = $rowAtt;
                }
            }
        }
        $submittedCount = count($submittedAttempts);
        $isHomeworkMode = ($exam['examMode'] ?? 'PROCTORED') === 'HOMEWORK';
        $maxHomeworkAttempts = isset($exam['maxAttempts']) ? (int) $exam['maxAttempts'] : 1;
        $canRetakeHomework = $isHomeworkMode && ($maxHomeworkAttempts === 0 || $submittedCount < $maxHomeworkAttempts);
        $wantsRetake = !empty($body['retake']);

        if ($activeAttempt !== null) {
            $existing = $activeAttempt;
        } elseif ($submittedCount > 0 && !($wantsRetake && $canRetakeHomework)) {
            $existing = $submittedAttempts[0];
        } else {
            $existing = null;
        }

        if (!$existing && $exam['status'] === 'OPEN' && ((int) ($exam['lateEntryMinutes'] ?? 0)) > 0) {
            $lateLimitSec = ((int) $exam['lateEntryMinutes']) * 60;
            $anchorTs = $schedStart !== false ? $schedStart : false;
            if ($anchorTs === false) {
                if ($resolvedShiftId !== null) {
                    $firstStmt = $pdo->prepare('SELECT MIN(started_at) FROM exam_attempts WHERE shift_id = :sid');
                    $firstStmt->execute([':sid' => $resolvedShiftId]);
                } else {
                    $firstStmt = $pdo->prepare('SELECT MIN(started_at) FROM exam_attempts WHERE exam_id = :eid');
                    $firstStmt->execute([':eid' => $exam['id']]);
                }
                $firstIso = $firstStmt->fetchColumn();
                if ($firstIso) {
                    $anchorTs = strtotime((string) $firstIso);
                }
            }
            if ($anchorTs !== false && ($nowTs - $anchorTs) > $lateLimitSec) {
                jsonError("Đã quá thời gian cho phép vào thi muộn ({$exam['lateEntryMinutes']} phút). Vui lòng liên hệ giám thị.", 403);
            }
        }

        if ($existing) {
            if (in_array($existing['status'], ['SUBMITTED', 'AUTO_SUBMITTED'], true)) {
                $ansMap = fetchAttemptAnswersMapPhp($pdo, $existing['id'], true);
                jsonResponse([
                    'ok' => true,
                    'resumed' => true,
                    'alreadySubmitted' => true,
                    'canRetake' => $canRetakeHomework,
                    'attemptsUsed' => $submittedCount,
                    'maxAttempts' => $maxHomeworkAttempts,
                    'attemptId' => $existing['id'],
                    'attemptToken' => issueAttemptToken((string) $existing['id'], $deviceToken),
                    'examId' => $exam['id'],
                    'shiftId' => !empty($existing['shift_id']) ? (string) $existing['shift_id'] : $resolvedShiftId,
                    'exam' => formatExamRow($examRow, true),
                    'attempt' => [
                        'id' => $existing['id'],
                        'examId' => $existing['exam_id'],
                        'studentCode' => $existing['student_code'],
                        'studentName' => $existing['student_name'],
                        'studentEmail' => $existing['student_email'],
                        'className' => $existing['class_name'],
                        'deviceToken' => $existing['device_token'] ?? '',
                        'assignedQuestions' => decodeJsonSafe($existing['assigned_questions_json'] ?? null, []),
                        'answers' => count($ansMap) > 0 ? $ansMap : new stdClass(),
                        'status' => $existing['status'],
                        'currentQuestionIndex' => (int) $existing['current_question_index'],
                        'flaggedQuestionIds' => decodeJsonSafe($existing['flagged_question_ids_json'] ?? null, []),
                        'leaveCount' => (int) $existing['leave_count'],
                        'extraLeaveAllowance' => (int) $existing['extra_leave_allowance'],
                        'minorBlurCount' => (int) $existing['minor_blur_count'],
                        'totalAwaySeconds' => (int) $existing['total_away_seconds'],
                        'lockedWaitSeconds' => (int) $existing['locked_wait_seconds'],
                        'bonusSeconds' => (int) $existing['bonus_seconds'],
                        'integrityScore' => (int) $existing['integrity_score'],
                        'aiFlag' => (bool) $existing['ai_flag'],
                        'aiFlagReason' => $existing['ai_flag_reason'] ?: null,
                        'autoScore' => (float) $existing['auto_score'],
                        'essayScore' => (float) $existing['essay_score'],
                        'totalScore' => (float) $existing['total_score'],
                        'maxTotalScore' => (float) $existing['max_total_score'],
                        'scale10Score' => (float) $existing['scale10_score'],
                        'emailSentStatus' => $existing['email_sent_status'],
                        'emailSentAt' => $existing['email_sent_at'] ?: null,
                        'emailEditCount' => (int) ($existing['email_edit_count'] ?? 0),
                        'startedAt' => $existing['started_at'],
                        'submittedAt' => $existing['submitted_at'] ?: null,
                    ],
                ]);
            }
            $updatedDevices = appendLoginDevicePhp(
                $existing['login_devices_json'] ?? null,
                $deviceToken,
                $deviceLabel,
                $locationLat,
                $locationLng
            );
            $updatedDevicesJson = json_encode($updatedDevices, JSON_UNESCAPED_UNICODE);

            if ((string) $existing['device_token'] !== '' && $existing['device_token'] !== $deviceToken) {
                $pdo->prepare('UPDATE exam_attempts SET login_devices_json = :ld, ai_flag = 1, ai_flag_reason = :reason WHERE id = :id')
                    ->execute([
                        ':ld' => $updatedDevicesJson,
                        ':reason' => 'Phát hiện đăng nhập trên nhiều thiết bị / trình duyệt (' . count($updatedDevices) . ')',
                        ':id' => $existing['id'],
                    ]);
                $pdo->prepare('INSERT INTO violation_logs (id, attempt_id, severity, event_type, duration_seconds, detail, occurred_at) VALUES (:id, :aid, :sev, :et, 0, :det, :occ)')
                    ->execute([
                        ':id' => generateId('vio'),
                        ':aid' => $existing['id'],
                        ':sev' => 'DUPLICATE_DEVICE',
                        ':et' => 'SECOND_DEVICE_LOGIN',
                        ':det' => 'Phát hiện đăng nhập từ thiết bị/trình duyệt khác (' . ($deviceLabel ?: 'Không rõ') . ') trong khi bài thi đang diễn ra.',
                        ':occ' => nowIso(),
                    ]);
                jsonError('Tài khoản đang thi trên một thiết bị hoặc trình duyệt khác. Liên hệ giám thị để reset thiết bị.', 409);
            }

            // Resume existing attempt (update device/location tracking)
            $resumeSql = 'UPDATE exam_attempts SET login_devices_json = :ld';
            $resumeParams = [':ld' => $updatedDevicesJson, ':id' => $existing['id']];
            if ($existing['device_token'] === '') {
                $resumeSql .= ', device_token = :dt, device_label = :dl';
                $resumeParams[':dt'] = $deviceToken;
                $resumeParams[':dl'] = $deviceLabel;
            }
            if ($locationLat !== null && $locationLng !== null) {
                $resumeSql .= ', location_lat = COALESCE(location_lat, :lat), location_lng = COALESCE(location_lng, :lng), location_accuracy = COALESCE(location_accuracy, :acc)';
                $resumeParams[':lat'] = $locationLat;
                $resumeParams[':lng'] = $locationLng;
                $resumeParams[':acc'] = $locationAccuracy;
            }
            if (count($updatedDevices) > 1) {
                $resumeSql .= ', ai_flag = 1, ai_flag_reason = :reason';
                $resumeParams[':reason'] = 'Phát hiện đăng nhập trên nhiều thiết bị / trình duyệt (' . count($updatedDevices) . ')';
            }
            $resumeSql .= ' WHERE id = :id';
            $pdo->prepare($resumeSql)->execute($resumeParams);
            $assigned = decodeJsonSafe($existing['assigned_questions_json'], []);
            $ansMap = fetchAttemptAnswersMapPhp($pdo, $existing['id'], false);
            jsonResponse([
                'ok' => true,
                'resumed' => true,
                'attemptId' => $existing['id'],
                'attemptToken' => issueAttemptToken((string) $existing['id'], $deviceToken),
                'shiftId' => !empty($existing['shift_id']) ? (string) $existing['shift_id'] : $resolvedShiftId,
                'exam' => formatExamRow($examRow, true),
                'assignedQuestions' => $assigned,
                'answers' => count($ansMap) > 0 ? $ansMap : new stdClass(),
                'status' => $existing['status'],
                'currentQuestionIndex' => (int) $existing['current_question_index'],
                'flaggedQuestionIds' => decodeJsonSafe($existing['flagged_question_ids_json'] ?? null, []),
                'leaveCount' => (int) $existing['leave_count'],
                'extraLeaveAllowance' => (int) $existing['extra_leave_allowance'],
                'minorBlurCount' => (int) $existing['minor_blur_count'],
                'totalAwaySeconds' => (int) $existing['total_away_seconds'],
                'lockedAt' => $existing['locked_at'] ?: null,
                'lockedWaitSeconds' => (int) $existing['locked_wait_seconds'],
                'bonusSeconds' => (int) $existing['bonus_seconds'],
                'unlockRequestNote' => $existing['unlock_request_note'] ?: null,
                'integrityScore' => (int) $existing['integrity_score'],
                'loginDevices' => $updatedDevices,
                'startedAt' => $existing['started_at'],
                'serverNow' => nowIso(),
            ]);
        }

        $qRows = $pdo->prepare('SELECT * FROM questions WHERE course_id = :cid');
        $qRows->execute([':cid' => $exam['courseId']]);
        $courseQuestions = array_map(static fn ($qr) => formatQuestionRow($qr, false), $qRows->fetchAll());

        // Always generate assignedQuestions deterministically on server when questions exist in DB
        $assigned = count($courseQuestions) > 0
            ? buildAssignedQuestionsPhp($exam, $courseQuestions, $studentCode)
            : (is_array($body['assignedQuestions'] ?? null) ? $body['assignedQuestions'] : []);

        $maxTotal = 0.0;
        foreach ($assigned as $aSlot) {
            $maxTotal += (float) ($aSlot['maxPoints'] ?? 0);
        }
        $attemptId = generateId('att');
        $startedAt = nowIso();

        $initialDevices = appendLoginDevicePhp(null, $deviceToken, $deviceLabel, $locationLat, $locationLng);
        $ins = $pdo->prepare(
            'INSERT INTO exam_attempts (id, exam_id, shift_id, student_code, student_name, student_email, class_name, device_token, device_label, location_lat, location_lng, location_accuracy, login_devices_json, assigned_questions_json, flagged_question_ids_json, status, max_total_score, started_at)
             VALUES (:id, :exam_id, :shift_id, :student_code, :student_name, :student_email, :class_name, :device_token, :device_label, :location_lat, :location_lng, :location_accuracy, :login_devices_json, :assigned_json, :flagged_json, :status, :max_total, :started_at)'
        );
        $ins->execute([
            ':id' => $attemptId,
            ':exam_id' => $exam['id'],
            ':shift_id' => $resolvedShiftId,
            ':student_code' => $studentCode,
            ':student_name' => $studentName ?: $studentCode,
            ':student_email' => $studentEmail,
            ':class_name' => $className,
            ':device_token' => $deviceToken,
            ':device_label' => $deviceLabel,
            ':location_lat' => $locationLat,
            ':location_lng' => $locationLng,
            ':location_accuracy' => $locationAccuracy,
            ':login_devices_json' => json_encode($initialDevices, JSON_UNESCAPED_UNICODE),
            ':assigned_json' => json_encode($assigned, JSON_UNESCAPED_UNICODE),
            ':flagged_json' => json_encode([], JSON_UNESCAPED_UNICODE),
            ':status' => 'IN_PROGRESS',
            ':max_total' => round($maxTotal, 2),
            ':started_at' => $startedAt,
        ]);

        invalidateLobbySnapshot((string) $exam['id'], $resolvedShiftId);
        bumpProctorLiveVersion((string) $exam['id'], (string) ($examRow['owner_id'] ?? ''));
        jsonResponse([
            'ok' => true,
            'resumed' => false,
            'attemptId' => $attemptId,
            'attemptToken' => issueAttemptToken($attemptId, $deviceToken),
            'shiftId' => $resolvedShiftId,
            'exam' => formatExamRow($examRow, true),
            'assignedQuestions' => $assigned,
            'startedAt' => $startedAt,
            'serverNow' => nowIso(),
        ]);
        } catch (Throwable $e) {
            error_log('[VNE_ATTEMPT_START_ERR] ' . $e->getMessage());
            jsonError('Lỗi khởi tạo bài thi. Vui lòng thử lại sau giây lát.', 500);
        }
    }

    if ($action === 'begin') {
        $attemptId = trim((string) ($body['attemptId'] ?? ''));
        if ($attemptId === '') {
            jsonError('Thiếu attemptId.', 400);
        }
        requireAttemptToken($attemptId, $body);

        $stmt = $pdo->prepare(
            'SELECT a.id, a.status, a.leave_count, a.minor_blur_count, a.total_away_seconds, a.started_at,
                    COALESCE(s.status, e.status) AS effective_exam_status
             FROM exam_attempts a
             LEFT JOIN exams e ON e.id = a.exam_id
             LEFT JOIN exam_shifts s ON s.id = a.shift_id
             WHERE a.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $attemptId]);
        $attRow = $stmt->fetch();
        if (!$attRow) {
            jsonError('Không tìm thấy phiên thi.', 404);
        }

        $effectiveStatus = (string) ($attRow['effective_exam_status'] ?? 'OPEN');
        if ($effectiveStatus === 'WAITING') {
            jsonError('Phòng thi đang ở chế độ Phòng chờ điểm danh. Vui lòng đợi Giảng viên bấm Phát đề.', 403);
        }
        if ($effectiveStatus === 'CLOSED') {
            jsonError('Ca thi này đã kết thúc.', 403);
        }

        $ansCountStmt = $pdo->prepare('SELECT COUNT(*) FROM attempt_answers WHERE attempt_id = :aid');
        $ansCountStmt->execute([':aid' => $attemptId]);
        $answerCount = (int) $ansCountStmt->fetchColumn();

        $startedAt = (string) ($attRow['started_at'] ?? nowIso());
        if (
            ($attRow['status'] ?? '') === 'IN_PROGRESS' &&
            (int) ($attRow['leave_count'] ?? 0) === 0 &&
            (int) ($attRow['minor_blur_count'] ?? 0) === 0 &&
            (int) ($attRow['total_away_seconds'] ?? 0) === 0 &&
            $answerCount === 0
        ) {
            $startedAt = nowIso();
            $pdo->prepare('UPDATE exam_attempts SET started_at = :sa WHERE id = :id')
                ->execute([':sa' => $startedAt, ':id' => $attemptId]);
        }

        jsonResponse([
            'ok' => true,
            'attemptId' => $attemptId,
            'startedAt' => $startedAt,
            'serverNow' => nowIso(),
        ]);
    }

    if ($action === 'heartbeat') {
        recordLoadGuardHit(1);
        $attemptId = trim((string) ($body['attemptId'] ?? ''));
        if ($attemptId === '') {
            jsonError('Thiếu attemptId.', 400);
        }
        requireAttemptToken($attemptId, $body);
        $hasIndex = isset($body['currentQuestionIndex']);
        $hasQuestion = isset($body['questionId']);
        $startedTx = false;
        if ($hasIndex && $hasQuestion && !$pdo->inTransaction()) {
            $pdo->beginTransaction();
            $startedTx = true;
        }
        try {
            if ($hasIndex) {
                $pdo->prepare('UPDATE exam_attempts SET current_question_index = :idx WHERE id = :id')
                    ->execute([':idx' => (int) $body['currentQuestionIndex'], ':id' => $attemptId]);
            }
            if ($hasQuestion) {
                $qid = (string) $body['questionId'];
                $payload = json_encode($body['answerPayload'] ?? '', JSON_UNESCAPED_UNICODE);
                $tel = isset($body['keystrokeTelemetry']) ? json_encode($body['keystrokeTelemetry'], JSON_UNESCAPED_UNICODE) : null;
                $seedVars = isset($body['renderedSeedVars']) ? json_encode($body['renderedSeedVars'], JSON_UNESCAPED_UNICODE) : '{}';
                $upsertSql = getDbDriver() === 'mysql'
                    ? 'INSERT INTO attempt_answers (id, attempt_id, question_id, chapter_category, rendered_seed_vars, answer_payload, keystroke_telemetry, max_points)
                       VALUES (:id, :aid, :qid, :ch, :sv, :ap, :kt, :mp)
                       ON DUPLICATE KEY UPDATE answer_payload = VALUES(answer_payload), keystroke_telemetry = VALUES(keystroke_telemetry)'
                    : 'INSERT INTO attempt_answers (id, attempt_id, question_id, chapter_category, rendered_seed_vars, answer_payload, keystroke_telemetry, max_points)
                       VALUES (:id, :aid, :qid, :ch, :sv, :ap, :kt, :mp)
                       ON CONFLICT(attempt_id, question_id) DO UPDATE SET answer_payload = excluded.answer_payload, keystroke_telemetry = excluded.keystroke_telemetry';
                $pdo->prepare($upsertSql)->execute([
                    ':id' => generateId('ans'),
                    ':aid' => $attemptId,
                    ':qid' => $qid,
                    ':ch' => (string) ($body['chapterCategory'] ?? ''),
                    ':sv' => $seedVars,
                    ':ap' => $payload,
                    ':kt' => $tel,
                    ':mp' => (float) ($body['maxPoints'] ?? 1.0),
                ]);
            }
            if ($startedTx) {
                $pdo->commit();
            }
        } catch (Throwable $txErr) {
            if ($startedTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $txErr;
        }
        $scopeStmt = $pdo->prepare('SELECT a.exam_id, e.owner_id FROM exam_attempts a JOIN exams e ON e.id = a.exam_id WHERE a.id = :id LIMIT 1');
        $scopeStmt->execute([':id' => $attemptId]);
        $scopeRow = $scopeStmt->fetch();
        bumpProctorLiveVersion((string) ($scopeRow['exam_id'] ?? ''), (string) ($scopeRow['owner_id'] ?? ''));
        jsonResponse(['ok' => true, 'savedAt' => nowIso()]);
    }

    if ($action === 'submit') {
        recordLoadGuardHit(1);
        $attemptId = trim((string) ($body['attemptId'] ?? ($body['id'] ?? '')));
        if ($attemptId === '') {
            jsonError('Thiếu attemptId.', 400);
        }
        requireAttemptToken($attemptId, $body);

        // Security: Attempts must originate from action=start; reject fabricated submissions
        $chk = $pdo->prepare('SELECT a.status, a.email_sent_status, a.exam_id, e.owner_id FROM exam_attempts a JOIN exams e ON e.id = a.exam_id WHERE a.id = :id LIMIT 1');
        $chk->execute([':id' => $attemptId]);
        $existingAtt = $chk->fetch();
        if (!$existingAtt) {
            jsonError('Không tìm thấy bài thi hợp lệ trên hệ thống.', 404);
        }
        $alreadySentEmail = in_array($existingAtt['email_sent_status'] ?? '', ['SENT', 'RECEIPT_SENT'], true);

        $result = finalizeAndGradeAttempt(
            $pdo,
            $attemptId,
            !empty($body['forcedByRejectOrSweep']) || ($body['status'] ?? '') === 'AUTO_SUBMITTED',
            is_array($body['answers'] ?? null) ? $body['answers'] : null,
            is_array($body['violations'] ?? null) ? $body['violations'] : null
        );
        invalidateLobbySnapshot((string) ($result['exam']['id'] ?? ''), !empty($result['attempt']['shiftId']) ? (string) $result['attempt']['shiftId'] : null);
        bumpProctorLiveVersion((string) ($existingAtt['exam_id'] ?? ''), (string) ($existingAtt['owner_id'] ?? ''));

        // Return immediate HTTP response to student, then flush SMTP email cleanly if FastCGI supports it
        $payloadOut = json_encode(
            ['ok' => true, 'result' => $result['attempt'], 'answers' => $result['answers']],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
        header('Content-Type: application/json; charset=utf-8');
        echo $payloadOut;

        $recipient = (string) ($result['attempt']['studentEmail'] ?? '');
        $isDemoExam = isDemoExamRecord($result['exam']);
        if (!$isDemoExam && !$alreadySentEmail && $recipient !== '' && filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            runAfterResponse(static function () use ($pdo, $result, $recipient): void {
                $examTitle = (string) ($result['exam']['title'] ?? 'Bài thi');
                if ($result['isDelayed']) {
                    $subj = '[VNEconomics] Biên nhận nộp bài: ' . $examTitle;
                    $html = '<p>Hệ thống đã thu bài thành công cho <strong>' . htmlspecialchars((string) $result['attempt']['studentName'], ENT_QUOTES, 'UTF-8') . '</strong> lúc ' . nowIso() . '. Điểm chi tiết sẽ gửi sau khi kết thúc ca thi.</p>';
                    enqueueEmailAndDrainBounded($pdo, $recipient, $subj, $html, 'STUDENT_RECEIPT', 'Biên nhận thu bài ' . $result['attempt']['studentCode']);
                } else {
                    $subj = '[VNEconomics] Kết quả bài thi: ' . $examTitle;
                    $html = buildStudentScoreEmailHtml($result['exam'], $result['attempt'], $result['answers']);
                    $summary = 'Điểm hệ 10: ' . $result['attempt']['scale10Score'] . '/10 (' . $result['attempt']['totalScore'] . '/' . $result['attempt']['maxTotalScore'] . 'đ)';
                    enqueueEmailAndDrainBounded($pdo, $recipient, $subj, $html, 'STUDENT_SCORE', $summary);
                }
            });
        }
        exit;
    }

    if ($action === 'correct_email') {
        $attemptId = trim((string) ($body['attemptId'] ?? ''));
        $newEmail = strtolower(trim((string) ($body['newEmail'] ?? '')));
        if ($attemptId === '') {
            jsonError('Thiếu attemptId.', 400);
        }
        requireAttemptToken($attemptId, $body);
        if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            jsonError('Địa chỉ email mới không hợp lệ.', 400);
        }

        $stmt = $pdo->prepare('SELECT * FROM exam_attempts WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $attemptId]);
        $att = $stmt->fetch();
        if (!$att) {
            jsonError('Không tìm thấy bài thi.', 404);
        }
        if ((int) ($att['email_edit_count'] ?? 0) >= 1) {
            jsonError('Mỗi bài thi chỉ được phép đính chính email tối đa 1 lần.', 409);
        }
        if (!empty($att['submitted_at'])) {
            $elapsed = time() - strtotime((string) $att['submitted_at']);
            if ($elapsed > 300) {
                jsonError('Đã quá cửa sổ 5 phút đính chính email sau khi nộp bài.', 403);
            }
        }

        $pdo->prepare('UPDATE exam_attempts SET student_email = :email, email_edit_count = email_edit_count + 1 WHERE id = :id')
            ->execute([':email' => $newEmail, ':id' => $attemptId]);

        $res = finalizeAndGradeAttempt($pdo, $attemptId, ($att['status'] ?? '') === 'AUTO_SUBMITTED');
        $isDemoExam = isDemoExamRecord($res['exam']);
        $subj = '[VNEconomics] (Gửi lại) Kết quả bài thi: ' . ($res['exam']['title'] ?? '');
        $html = buildStudentScoreEmailHtml($res['exam'], $res['attempt'], $res['answers']);
        enqueueAndSendEmail($pdo, $newEmail, $subj, $html, 'STUDENT_SCORE', 'Gửi lại sau đính chính email', null, null, true, $isDemoExam);

        jsonResponse(['ok' => true, 'email' => $newEmail, 'demoSkipped' => $isDemoExam]);
    }

    if ($action === 'sweep') {
        $auth = requireOfficialInstructor();
        $actorId = (string) ($auth['instructorId'] ?? '');
        $examId = trim((string) ($body['examId'] ?? ''));
        $shiftId = trim((string) ($body['shiftId'] ?? ''));
        $examStmt = $pdo->prepare('SELECT * FROM exams WHERE id = :id LIMIT 1');
        $examStmt->execute([':id' => $examId]);
        $examRow = $examStmt->fetch();
        if (!$examRow) {
            jsonError('Không tìm thấy kỳ thi.', 404);
        }
        if ($actorId !== 'MASTER_ADMIN' && (string) ($examRow['owner_id'] ?? '') !== $actorId) {
            jsonError('Không có quyền thu bài kỳ thi của giảng viên khác.', 403);
        }
        $isDemoContext = isDemoExamRecord($examRow);

        $shiftRow = null;
        if ($shiftId !== '') {
            $sGet = $pdo->prepare('SELECT * FROM exam_shifts WHERE id = :sid AND exam_id = :eid LIMIT 1');
            $sGet->execute([':sid' => $shiftId, ':eid' => $examId]);
            $shiftRow = $sGet->fetch() ?: null;
            if (!$shiftRow) {
                jsonError('Không tìm thấy ca thi thuộc đề thi này.', 404);
            }
            $pdo->prepare("UPDATE exam_shifts SET status = 'CLOSED' WHERE id = :sid")->execute([':sid' => $shiftId]);
            $openStmt = $pdo->prepare("SELECT id FROM exam_attempts WHERE shift_id = :sid AND status IN ('IN_PROGRESS', 'PAUSED', 'LOCKED')");
            $openStmt->execute([':sid' => $shiftId]);
        } else {
            $pdo->prepare("UPDATE exams SET status = 'CLOSED' WHERE id = :id")->execute([':id' => $examId]);
            $pdo->prepare("UPDATE exam_shifts SET status = 'CLOSED' WHERE exam_id = :id")->execute([':id' => $examId]);
            $openStmt = $pdo->prepare("SELECT id FROM exam_attempts WHERE exam_id = :eid AND status IN ('IN_PROGRESS', 'PAUSED', 'LOCKED')");
            $openStmt->execute([':eid' => $examId]);
        }
        $openIds = $openStmt->fetchAll(PDO::FETCH_COLUMN);

        // Preload course question map once (without base64 image_url) to eliminate N full-table scans
        $preloadedQMap = [];
        if (count($openIds) > 0 && !empty($examRow['course_id'])) {
            $pqStmt = $pdo->prepare(
                'SELECT id, course_id, owner_id, chapter_category, difficulty, type, content, options_json, correct_option_ids_json, true_false_items_json, blank_slots_json, numerical_template, numerical_params_json, numerical_formula, numerical_unit, sample_answer, grading_rubric_json, points, max_chars, is_dynamic_formula, created_at
                 FROM questions WHERE course_id = :cid'
            );
            $pqStmt->execute([':cid' => $examRow['course_id']]);
            foreach ($pqStmt->fetchAll() as $qr) {
                $preloadedQMap[(string) $qr['id']] = formatQuestionRow($qr, false);
            }
        }

        $emailPayloads = [];
        foreach ($openIds as $aid) {
            $res = finalizeAndGradeAttempt($pdo, (string) $aid, true, null, null, $examRow, $preloadedQMap);
            $email = (string) ($res['attempt']['studentEmail'] ?? '');
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emailPayloads[] = [
                    'email' => $email,
                    'subject' => '[VNEconomics] Kết quả bài thi: ' . ($res['exam']['title'] ?? ''),
                    'html' => buildStudentScoreEmailHtml($res['exam'], $res['attempt'], $res['answers']),
                ];
            }
        }

        // Send aggregate CSV report scoped strictly to the swept shift (or full exam if no shiftId)
        if ($shiftId !== '') {
            $allAttStmt = $pdo->prepare('SELECT * FROM exam_attempts WHERE shift_id = :sid ORDER BY student_code ASC');
            $allAttStmt->execute([':sid' => $shiftId]);
        } else {
            $allAttStmt = $pdo->prepare('SELECT * FROM exam_attempts WHERE exam_id = :eid ORDER BY student_code ASC');
            $allAttStmt->execute([':eid' => $examId]);
        }
        $allAttempts = $allAttStmt->fetchAll();

        $instEmail = trim((string) ($examRow['instructor_email'] ?? ''));
        invalidateLobbySnapshot($examId, $shiftId !== '' ? $shiftId : null);
        bumpProctorLiveVersion($examId, (string) ($examRow['owner_id'] ?? ''));

        // Enqueue all emails to email_queue first (<100ms), then return HTTP immediately
        if (!$isDemoContext) {
            foreach ($emailPayloads as $ep) {
                enqueueAndSendEmail($pdo, $ep['email'], $ep['subject'], $ep['html'], 'STUDENT_SCORE', 'Thu bài tự động (Sweeper)', null, null, false);
            }
        }

        // Flush HTTP response immediately before Gmail SMTP drain (prevents 504 timeout at 300+ students)
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode([
            'ok' => true,
            'sweptCount' => count($openIds),
            'totalAttempts' => count($allAttempts),
            'queuedEmails' => $isDemoContext ? 0 : count($emailPayloads),
            'demoSkipped' => $isDemoContext,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        } else {
            @ob_flush();
            @flush();
        }

        @ignore_user_abort(true);
        @set_time_limit(0);

        $reportTitle = $shiftRow ? (string) $shiftRow['title'] : (string) $examRow['title'];
        $reportPin = $shiftRow ? (string) $shiftRow['room_pin'] : (string) $examRow['room_pin'];
        $reportExamMeta = $examRow;
        $reportExamMeta['title'] = $reportTitle;
        $reportExamMeta['room_pin'] = $reportPin;

        if (!$isDemoContext) {
            // Send instructor CSV report first so lecturer gets it promptly via Gmail SMTP
            if ($instEmail !== '' && filter_var($instEmail, FILTER_VALIDATE_EMAIL)) {
                $csv = buildInstructorCsvAttachment($reportExamMeta, $allAttempts, $pdo);
                $csvFile = 'bao_cao_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $reportPin) . '_' . date('Ymd_Hi') . '.csv';
                $html = '<h3>Báo cáo tổng hợp kết quả ca thi: ' . htmlspecialchars($reportTitle, ENT_QUOTES, 'UTF-8') . '</h3>'
                    . '<p>Tổng số thí sinh đã ghi nhận: <strong>' . count($allAttempts) . '</strong>. Đính kèm file CSV chuẩn UTF-8 BOM mở trực tiếp trong Excel.</p>';
                $reportResult = enqueueAndSendEmail(
                    $pdo,
                    $instEmail,
                    '[VNEconomics] Báo cáo tổng hợp & CSV ca thi: ' . $reportTitle,
                    $html,
                    'INSTRUCTOR_REPORT',
                    'Tổng hợp ' . count($allAttempts) . ' thí sinh (' . count($openIds) . ' bài sweep)',
                    $csv,
                    $csvFile,
                    true
                );
                $statusVal = ($reportResult['status'] === 'SENT' ? 'SENT' : 'FAILED');
                $nowVal = nowIso();
                if ($shiftId !== '') {
                    $pdo->prepare('UPDATE exam_shifts SET report_sent_status = :rs, report_sent_at = :ra WHERE id = :sid')
                        ->execute([':rs' => $statusVal, ':ra' => $nowVal, ':sid' => $shiftId]);
                } else {
                    $pdo->prepare('UPDATE exams SET report_sent_status = :rs, report_sent_at = :ra WHERE id = :id')
                        ->execute([':rs' => $statusVal, ':ra' => $nowVal, ':id' => $examId]);
                }
            }

            // Drain queued student emails in bounded batches (respects Gmail SMTP rate limits & avoids worker hang)
            $cfg = getAppConfig();
            if (empty($cfg['email_queue_worker_enabled']) && count($emailPayloads) > 0) {
                $maxPerSweep = 25;
                $pending = min($maxPerSweep, count($emailPayloads));
                if (function_exists('processEmailQueueBatch')) {
                    processEmailQueueBatch($pdo, $pending);
                }
            }
        } elseif ($instEmail !== '' && filter_var($instEmail, FILTER_VALIDATE_EMAIL)) {
            $nowVal = nowIso();
            if ($shiftId !== '') {
                $pdo->prepare("UPDATE exam_shifts SET report_sent_status = 'DEMO_SKIPPED', report_sent_at = :ra WHERE id = :sid")
                    ->execute([':ra' => $nowVal, ':sid' => $shiftId]);
            } else {
                $pdo->prepare("UPDATE exams SET report_sent_status = 'DEMO_SKIPPED', report_sent_at = :ra WHERE id = :id")
                    ->execute([':ra' => $nowVal, ':id' => $examId]);
            }
        }
        exit;
    }

    if ($action === 'import_omr_attempt' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $official = requireOfficialInstructor();
        $actorId = (string) ($official['instructorId'] ?? '');
        $examId = trim((string) ($body['examId'] ?? ''));
        $studentCode = trim((string) ($body['studentCode'] ?? ''));
        $studentName = trim((string) ($body['studentName'] ?? ''));
        $className = trim((string) ($body['className'] ?? ''));
        $examCode = trim((string) ($body['examCode'] ?? '101'));
        $items = is_array($body['items'] ?? null) ? $body['items'] : [];
        if ($examId === '' || $studentCode === '' || count($items) === 0) {
            jsonError('Thiếu examId, studentCode hoặc danh sách câu trả lời OMR.', 400);
        }

        $examStmt = $pdo->prepare('SELECT id, title, owner_id FROM exams WHERE id = :id LIMIT 1');
        $examStmt->execute([':id' => $examId]);
        $omrExam = $examStmt->fetch();
        if (!$omrExam) {
            jsonError('Không tìm thấy đề thi.', 404);
        }
        if ($actorId !== 'MASTER_ADMIN' && (string) ($omrExam['owner_id'] ?? '') !== $actorId) {
            jsonError('Không có quyền nhập phiếu OMR vào đề thi của giảng viên khác.', 403);
        }

        $correctCount = 0;
        $totalCount = count($items);
        $assignedIds = [];
        foreach ($items as $it) {
            if (!empty($it['isCorrect'])) {
                $correctCount++;
            }
            $assignedIds[] = (string) ($it['questionId'] ?? ('omr_q_' . (string) ($it['questionNumber'] ?? '0')));
        }
        $scale10 = $totalCount > 0 ? round(($correctCount / $totalCount) * 10, 2) : 0.0;
        $attemptId = generateId('att_omr');
        $now = nowIso();

        $pdo->prepare(
            'INSERT INTO exam_attempts (id, exam_id, student_code, student_name, student_email, class_name, device_token, device_label, assigned_questions_json, status, integrity_score, auto_score, essay_score, total_score, max_total_score, scale10_score, email_sent_status, started_at, submitted_at)
             VALUES (:id, :eid, :sc, :sn, :se, :cn, :dt, :dl, :aq, :st, 100, :au, 0, :ts, :mts, :s10, :es, :sa, :sb)'
        )->execute([
            ':id' => $attemptId,
            ':eid' => $examId,
            ':sc' => $studentCode,
            ':sn' => $studentName !== '' ? $studentName : ('Thí sinh OMR ' . $studentCode),
            ':se' => '',
            ':cn' => $className,
            ':dt' => 'omr_' . $examCode . '_' . $studentCode,
            ':dl' => 'Phiếu giấy OMR (Mã đề ' . $examCode . ')',
            ':aq' => json_encode($assignedIds, JSON_UNESCAPED_UNICODE),
            ':st' => 'SUBMITTED',
            ':au' => (float) $correctCount,
            ':ts' => (float) $correctCount,
            ':mts' => (float) $totalCount,
            ':s10' => $scale10,
            ':es' => 'OMR_IMPORTED',
            ':sa' => $now,
            ':sb' => $now,
        ]);

        $ansStmt = $pdo->prepare(
            'INSERT INTO attempt_answers (id, attempt_id, question_id, chapter_category, answer_payload, is_correct, max_points, earned_points, grading_feedback, grading_status)
             VALUES (:id, :aid, :qid, :cc, :ap, :ic, 1.0, :ep, :gf, :gs)'
        );
        foreach ($items as $idx => $it) {
            $qid = (string) ($it['questionId'] ?? ('omr_q_' . ($idx + 1)));
            $isCorr = !empty($it['isCorrect']) ? 1 : 0;
            $sel = (string) ($it['selectedLetter'] ?? '');
            $corr = (string) ($it['correctLetter'] ?? '');
            $ansStmt->execute([
                ':id' => generateId('ans_omr'),
                ':aid' => $attemptId,
                ':qid' => $qid,
                ':cc' => (string) ($it['chapterCategory'] ?? ''),
                ':ap' => json_encode(['omrLetter' => $sel, 'examCode' => $examCode], JSON_UNESCAPED_UNICODE),
                ':ic' => $isCorr,
                ':ep' => $isCorr ? 1.0 : 0.0,
                ':gf' => $isCorr ? 'OMR: Đúng (' . $sel . ')' : 'OMR: Chọn ' . ($sel !== '' ? $sel : 'Trống') . ' / Đáp án ' . $corr,
                ':gs' => 'AUTO',
            ]);
        }

        jsonResponse([
            'ok' => true,
            'attemptId' => $attemptId,
            'studentCode' => $studentCode,
            'examCode' => $examCode,
            'correctCount' => $correctCount,
            'totalQuestions' => $totalCount,
            'scale10Score' => $scale10,
        ]);
    }

    jsonError('Action attempts không hợp lệ.', 400);
}

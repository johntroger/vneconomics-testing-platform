<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - Unified Gradebook & Student/Parent Passport API
 *
 * Admin endpoints (Bearer HMAC):
 *   - GET  ?action=get_gradebook&classId=...
 *   - POST ?action=save_config
 *
 * Public Student/Parent Passport endpoint (IP rate-limited):
 *   - POST ?action=passport_lookup
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_auth.php';

applyCorsHeaders();

function gbResolveOwnerId(array $auth): string
{
    if (($auth['role'] ?? 'DEMO') !== 'OFFICIAL') {
        return 'SYSTEM_DEMO';
    }
    return (string) ($auth['instructorId'] ?? 'SYSTEM_DEMO');
}

function gbDefaultConfig(): array
{
    return [
        'attendanceWeight' => 10,
        'bonusMode' => 'ADD_TO_PROCESS',
        'bonusWeight' => 0,
        'bonusConversionDivisor' => 10,
        'bonusMaxScore' => 2,
        'attendanceBaseScore' => 10,
        'deductPerUnexcused' => 1.5,
        'deductPerExcused' => 0.5,
        'deductPerLate' => 0.25,
        'banAbsencePercent' => 20,
        'countExcusedInBan' => true,
        'roundingStep' => 0.1,
        'allowCodeOnlyLookup' => false,
        'examColumns' => [],
    ];
}

function gbNormalizeDob(string $raw): string
{
    $s = trim($raw);
    if ($s === '') {
        return '';
    }
    if (preg_match('/^(\d{4})[-\/](\d{1,2})[-\/](\d{1,2})$/', $s, $m)) {
        return sprintf('%04d-%02d-%02d', (int) $m[1], (int) $m[2], (int) $m[3]);
    }
    if (preg_match('/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})$/', $s, $m)) {
        return sprintf('%04d-%02d-%02d', (int) $m[3], (int) $m[2], (int) $m[1]);
    }
    return strtolower($s);
}

function gbDecodeRoster(?string $json): array
{
    $raw = json_decode((string) ($json ?? '[]'), true);
    if (!is_array($raw)) {
        return [];
    }
    $out = [];
    foreach ($raw as $item) {
        if (!is_array($item)) {
            continue;
        }
        $code = strtoupper(trim((string) ($item['studentCode'] ?? '')));
        if ($code === '') {
            continue;
        }
        $last = trim((string) ($item['lastName'] ?? ''));
        $first = trim((string) ($item['firstName'] ?? ''));
        $full = trim((string) ($item['fullName'] ?? $item['name'] ?? trim($last . ' ' . $first)));
        $out[] = [
            'studentCode' => $code,
            'lastName' => $last,
            'firstName' => $first,
            'fullName' => $full !== '' ? $full : $code,
            'className' => trim((string) ($item['className'] ?? '')),
            'gender' => trim((string) ($item['gender'] ?? '')),
            'dob' => trim((string) ($item['dob'] ?? '')),
            'email' => trim((string) ($item['email'] ?? '')),
        ];
    }
    return $out;
}

function gbLoadConfig(PDO $pdo, string $ownerId, string $classId): array
{
    $stmt = $pdo->prepare('SELECT config_json FROM gradebook_configs WHERE owner_id = :oid AND class_id = :cid LIMIT 1');
    $stmt->execute([':oid' => $ownerId, ':cid' => $classId]);
    $raw = $stmt->fetchColumn();
    if (!is_string($raw) || $raw === '') {
        return gbDefaultConfig();
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return gbDefaultConfig();
    }
    return array_merge(gbDefaultConfig(), $decoded);
}

try {
    $pdo = getDb();
    $action = $_GET['action'] ?? '';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    // =========================================================================
    // PUBLIC: Student / Parent Learning Passport Lookup
    // =========================================================================
    if ($action === 'passport_lookup') {
        if ($method !== 'POST') {
            jsonError('Yêu cầu POST cho tra cứu hộ chiếu học tập.', 405);
        }
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        checkIpRateLimit('passport_lookup_' . $ip, 30, 60);

        $body = readJsonBody();
        $classCode = trim((string) ($body['classCode'] ?? ''));
        $studentCode = strtoupper(trim((string) ($body['studentCode'] ?? '')));
        $verifyValue = trim((string) ($body['verifyValue'] ?? ''));

        if ($classCode === '' || $studentCode === '') {
            jsonError('Vui lòng nhập đầy đủ Mã lớp học phần và MSSV / Mã học sinh.', 400);
        }

        // Lookup class by class_code (case-insensitive) or exact id
        $clsStmt = $pdo->prepare(
            'SELECT * FROM attendance_classes WHERE UPPER(TRIM(class_code)) = UPPER(:code) OR id = :raw ORDER BY created_at DESC LIMIT 1'
        );
        $clsStmt->execute([':code' => $classCode, ':raw' => $classCode]);
        $classRow = $clsStmt->fetch();
        if (!$classRow) {
            jsonError('Không tìm thấy lớp học phần với mã "' . $classCode . '".', 404);
        }

        $ownerId = (string) $classRow['owner_id'];
        $classId = (string) $classRow['id'];
        $config = gbLoadConfig($pdo, $ownerId, $classId);
        $roster = gbDecodeRoster($classRow['roster_entries_json'] ?? '[]');

        $studentEntry = null;
        foreach ($roster as $r) {
            if ($r['studentCode'] === $studentCode) {
                $studentEntry = $r;
                break;
            }
        }
        if (!$studentEntry) {
            jsonError('Không tìm thấy sinh viên/học sinh mã "' . $studentCode . '" trong danh sách lớp này.', 404);
        }

        // Gather student's submitted exam attempts for this owner (used for email fallback & scores)
        $attExamStmt = $pdo->prepare(
            "SELECT ea.id, ea.exam_id, ea.student_name, ea.email, ea.scale10_score, ea.total_score, ea.max_total_score,
                    ea.assigned_questions_json, ea.status, ea.submitted_at, e.title AS exam_title, e.course_id
             FROM exam_attempts ea
             INNER JOIN exams e ON e.id = ea.exam_id
             WHERE e.owner_id = :oid AND UPPER(TRIM(ea.student_code)) = :scode
               AND ea.status IN ('SUBMITTED', 'AUTO_SUBMITTED')
             ORDER BY ea.submitted_at DESC"
        );
        $attExamStmt->execute([':oid' => $ownerId, ':scode' => $studentCode]);
        $attemptRows = $attExamStmt->fetchAll();

        // Identity verification (DOB or Email unless allowCodeOnlyLookup is enabled and no DOB/Email on file)
        $allowCodeOnly = !empty($config['allowCodeOnlyLookup']);
        $expectedDob = gbNormalizeDob((string) ($studentEntry['dob'] ?? ''));
        $expectedEmails = [];
        if (($studentEntry['email'] ?? '') !== '') {
            $expectedEmails[] = strtolower(trim((string) $studentEntry['email']));
        }
        foreach ($attemptRows as $ar) {
            $em = strtolower(trim((string) ($ar['email'] ?? '')));
            if ($em !== '') {
                $expectedEmails[] = $em;
            }
        }
        $expectedEmails = array_values(array_unique($expectedEmails));

        $hasCredentialOnFile = $expectedDob !== '' || count($expectedEmails) > 0;
        if (!$allowCodeOnly) {
            if ($verifyValue === '') {
                jsonError('Vui lòng nhập Ngày sinh (DD/MM/YYYY) hoặc Email để xác thực danh tính.', 400);
            }
            if (!$hasCredentialOnFile) {
                jsonError(
                    'Lớp này chưa cập nhật Ngày sinh hoặc Email trong danh sách lớp. Vui lòng liên hệ giảng viên.',
                    403
                );
            }
            $normInputDob = gbNormalizeDob($verifyValue);
            $normInputEmail = strtolower($verifyValue);
            $dobMatch = $expectedDob !== '' && hash_equals($expectedDob, $normInputDob);
            $emailMatch = in_array($normInputEmail, $expectedEmails, true);
            if (!$dobMatch && !$emailMatch) {
                jsonError('Ngày sinh hoặc Email xác thực không khớp với hồ sơ sinh viên.', 403);
            }
        }

        // Attendance records for this student in this class
        $sesStmt = $pdo->prepare(
            'SELECT id, title, session_date, periods_count FROM attendance_sessions WHERE class_id = :cid ORDER BY session_date ASC, created_at ASC'
        );
        $sesStmt->execute([':cid' => $classId]);
        $sessions = $sesStmt->fetchAll();

        $recStmt = $pdo->prepare(
            "SELECT ar.session_id, ar.attendance_status, ar.checked_in_at, ar.note
             FROM attendance_records ar
             INNER JOIN attendance_sessions s ON s.id = ar.session_id
             WHERE s.class_id = :cid AND UPPER(TRIM(ar.student_code)) = :scode"
        );
        $recStmt->execute([':cid' => $classId, ':scode' => $studentCode]);
        $recBySession = [];
        foreach ($recStmt->fetchAll() as $rec) {
            $recBySession[(string) $rec['session_id']] = $rec;
        }

        $presentCount = 0;
        $lateCount = 0;
        $excusedCount = 0;
        $unexcusedCount = 0;
        $sessionHistory = [];
        foreach ($sessions as $s) {
            $sid = (string) $s['id'];
            $rec = $recBySession[$sid] ?? null;
            $status = $rec ? (string) $rec['attendance_status'] : 'ABSENT_UNEXCUSED';
            if ($status === 'PRESENT') {
                $presentCount++;
            } elseif ($status === 'LATE') {
                $lateCount++;
            } elseif ($status === 'ABSENT_EXCUSED') {
                $excusedCount++;
            } else {
                $unexcusedCount++;
            }
            $sessionHistory[] = [
                'sessionId' => $sid,
                'title' => (string) $s['title'],
                'sessionDate' => (string) $s['session_date'],
                'status' => $status,
                'checkedInAt' => $rec['checked_in_at'] ?? null,
            ];
        }

        // Point ledger entries for this student in this class
        $ptStmt = $pdo->prepare(
            'SELECT id, source_type, source_title, point_type, delta_points, reason, occurred_date, created_at
             FROM class_point_ledger
             WHERE owner_id = :oid AND class_id = :cid AND UPPER(TRIM(student_code)) = :scode
             ORDER BY occurred_date DESC, created_at DESC
             LIMIT 50'
        );
        $ptStmt->execute([':oid' => $ownerId, ':cid' => $classId, ':scode' => $studentCode]);
        $pointEntries = [];
        $rewardPoints = 0.0;
        $penaltyPoints = 0.0;
        foreach ($ptStmt->fetchAll() as $pr) {
            $delta = (float) $pr['delta_points'];
            if ($delta >= 0) {
                $rewardPoints += $delta;
            } else {
                $penaltyPoints += abs($delta);
            }
            $pointEntries[] = [
                'id' => (string) $pr['id'],
                'sourceType' => (string) $pr['source_type'],
                'sourceTitle' => (string) $pr['source_title'],
                'pointType' => (string) $pr['point_type'],
                'deltaPoints' => round($delta, 2),
                'reason' => (string) $pr['reason'],
                'occurredDate' => (string) $pr['occurred_date'],
            ];
        }
        $netPoints = round($rewardPoints - $penaltyPoints, 2);

        // Exam scores map (best score per examId) + Chapter/CLO mastery across attempts
        $bestByExam = [];
        $attemptIds = [];
        foreach ($attemptRows as $ar) {
            $eid = (string) $ar['exam_id'];
            $sc = round((float) $ar['scale10_score'], 2);
            if (!isset($bestByExam[$eid]) || $sc > $bestByExam[$eid]['score']) {
                $bestByExam[$eid] = [
                    'examId' => $eid,
                    'examTitle' => (string) $ar['exam_title'],
                    'score' => $sc,
                    'submittedAt' => (string) ($ar['submitted_at'] ?? ''),
                ];
            }
            $attemptIds[] = (string) $ar['id'];
        }

        $chapterMastery = [];
        $cloMastery = [];
        if (count($attemptIds) > 0) {
            $placeholders = implode(',', array_fill(0, count($attemptIds), '?'));
            $ansStmt = $pdo->prepare(
                "SELECT aa.attempt_id, aa.question_id, aa.is_correct, aa.points_earned, aa.max_points,
                        q.chapter, q.clo_code
                 FROM attempt_answers aa
                 LEFT JOIN questions q ON q.id = aa.question_id
                 WHERE aa.attempt_id IN ($placeholders)"
            );
            $ansStmt->execute($attemptIds);
            foreach ($ansStmt->fetchAll() as $ans) {
                $earned = (float) ($ans['points_earned'] ?? 0);
                $maxPts = max(0.0, (float) ($ans['max_points'] ?? 1));
                $isCorrect = (int) ($ans['is_correct'] ?? 0) === 1;
                $chapter = trim((string) ($ans['chapter'] ?? ''));
                $clo = trim((string) ($ans['clo_code'] ?? ''));

                if ($chapter !== '') {
                    if (!isset($chapterMastery[$chapter])) {
                        $chapterMastery[$chapter] = ['label' => $chapter, 'correct' => 0, 'total' => 0, 'earned' => 0.0, 'max' => 0.0];
                    }
                    $chapterMastery[$chapter]['total']++;
                    if ($isCorrect) {
                        $chapterMastery[$chapter]['correct']++;
                    }
                    $chapterMastery[$chapter]['earned'] += $earned;
                    $chapterMastery[$chapter]['max'] += $maxPts;
                }
                if ($clo !== '') {
                    if (!isset($cloMastery[$clo])) {
                        $cloMastery[$clo] = ['label' => $clo, 'correct' => 0, 'total' => 0, 'earned' => 0.0, 'max' => 0.0];
                    }
                    $cloMastery[$clo]['total']++;
                    if ($isCorrect) {
                        $cloMastery[$clo]['correct']++;
                    }
                    $cloMastery[$clo]['earned'] += $earned;
                    $cloMastery[$clo]['max'] += $maxPts;
                }
            }
        }

        $formatMastery = static function (array $map): array {
            $list = [];
            foreach ($map as $item) {
                $rate = $item['max'] > 0
                    ? round(($item['earned'] / $item['max']) * 100, 1)
                    : ($item['total'] > 0 ? round(($item['correct'] / $item['total']) * 100, 1) : 0.0);
                $list[] = [
                    'label' => $item['label'],
                    'correct' => $item['correct'],
                    'total' => $item['total'],
                    'masteryPercent' => $rate,
                ];
            }
            return $list;
        };

        jsonResponse([
            'classInfo' => [
                'id' => $classId,
                'classCode' => (string) $classRow['class_code'],
                'title' => (string) $classRow['title'],
                'semester' => (string) $classRow['semester'],
                'credits' => (int) ($classRow['credits'] ?? 3),
                'instructorName' => (string) ($classRow['instructor_name'] ?? ''),
            ],
            'student' => [
                'studentCode' => $studentEntry['studentCode'],
                'fullName' => $studentEntry['fullName'],
                'className' => $studentEntry['className'],
            ],
            'config' => $config,
            'attendance' => [
                'totalSessions' => count($sessions),
                'present' => $presentCount,
                'late' => $lateCount,
                'excused' => $excusedCount,
                'unexcused' => $unexcusedCount,
                'sessions' => $sessionHistory,
            ],
            'points' => [
                'rewardPoints' => round($rewardPoints, 2),
                'penaltyPoints' => round($penaltyPoints, 2),
                'netPoints' => $netPoints,
                'entries' => $pointEntries,
            ],
            'examScoresByExamId' => $bestByExam,
            'chapterMastery' => $formatMastery($chapterMastery),
            'cloMastery' => $formatMastery($cloMastery),
        ]);
    }

    // =========================================================================
    // ADMIN ENDPOINTS (Authenticated Instructor / Demo)
    // =========================================================================
    $auth = requireAdminAuth();
    $ownerId = gbResolveOwnerId($auth);

    if ($action === 'get_gradebook') {
        $classId = trim((string) ($_GET['classId'] ?? ''));
        if ($classId === '') {
            jsonError('Thiếu tham số classId.', 400);
        }

        $clsStmt = $pdo->prepare('SELECT * FROM attendance_classes WHERE id = :id AND owner_id = :oid LIMIT 1');
        $clsStmt->execute([':id' => $classId, ':oid' => $ownerId]);
        $classRow = $clsStmt->fetch();
        if (!$classRow) {
            jsonError('Không tìm thấy lớp học phần hoặc bạn không có quyền truy cập.', 404);
        }

        $config = gbLoadConfig($pdo, $ownerId, $classId);
        $roster = gbDecodeRoster($classRow['roster_entries_json'] ?? '[]');

        // 1. Attendance aggregation per student
        $sesStmt = $pdo->prepare('SELECT id FROM attendance_sessions WHERE class_id = :cid');
        $sesStmt->execute([':cid' => $classId]);
        $sessionIds = $sesStmt->fetchAll(PDO::FETCH_COLUMN);
        $totalSessions = count($sessionIds);

        $attByStudent = [];
        foreach ($roster as $r) {
            $attByStudent[$r['studentCode']] = [
                'present' => 0,
                'late' => 0,
                'excused' => 0,
                'unexcused' => 0,
                'recorded' => 0,
            ];
        }

        if ($totalSessions > 0) {
            $recStmt = $pdo->prepare(
                'SELECT ar.student_code, ar.attendance_status
                 FROM attendance_records ar
                 INNER JOIN attendance_sessions s ON s.id = ar.session_id
                 WHERE s.class_id = :cid'
            );
            $recStmt->execute([':cid' => $classId]);
            foreach ($recStmt->fetchAll() as $rec) {
                $sc = strtoupper(trim((string) $rec['student_code']));
                if (!isset($attByStudent[$sc])) {
                    $attByStudent[$sc] = ['present' => 0, 'late' => 0, 'excused' => 0, 'unexcused' => 0, 'recorded' => 0];
                }
                $attByStudent[$sc]['recorded']++;
                $st = (string) $rec['attendance_status'];
                if ($st === 'PRESENT') {
                    $attByStudent[$sc]['present']++;
                } elseif ($st === 'LATE') {
                    $attByStudent[$sc]['late']++;
                } elseif ($st === 'ABSENT_EXCUSED') {
                    $attByStudent[$sc]['excused']++;
                } else {
                    $attByStudent[$sc]['unexcused']++;
                }
            }
            // Sessions without a record for a student count as unexcused
            foreach ($attByStudent as $sc => $agg) {
                $missing = max(0, $totalSessions - $agg['recorded']);
                if ($missing > 0) {
                    $attByStudent[$sc]['unexcused'] += $missing;
                }
            }
        }

        // 2. Class Point Ledger aggregation per student
        $ptStmt = $pdo->prepare(
            'SELECT UPPER(TRIM(student_code)) AS scode,
                    SUM(CASE WHEN delta_points > 0 THEN delta_points ELSE 0 END) AS reward_pts,
                    SUM(CASE WHEN delta_points < 0 THEN ABS(delta_points) ELSE 0 END) AS penalty_pts,
                    SUM(delta_points) AS net_pts,
                    COUNT(*) AS entry_count
             FROM class_point_ledger
             WHERE owner_id = :oid AND class_id = :cid
             GROUP BY UPPER(TRIM(student_code))'
        );
        $ptStmt->execute([':oid' => $ownerId, ':cid' => $classId]);
        $pointsByStudent = [];
        foreach ($ptStmt->fetchAll() as $row) {
            $sc = (string) $row['scode'];
            $pointsByStudent[$sc] = [
                'rewardPoints' => round((float) $row['reward_pts'], 2),
                'penaltyPoints' => round((float) $row['penalty_pts'], 2),
                'netPoints' => round((float) $row['net_pts'], 2),
                'entryCount' => (int) $row['entry_count'],
            ];
        }

        // 3. Available exams owned by instructor
        $exStmt = $pdo->prepare(
            'SELECT id, course_id, title, room_pin, status, created_at FROM exams WHERE owner_id = :oid ORDER BY created_at DESC'
        );
        $exStmt->execute([':oid' => $ownerId]);
        $availableExams = [];
        $examIds = [];
        foreach ($exStmt->fetchAll() as $ex) {
            $eid = (string) $ex['id'];
            $examIds[] = $eid;
            $availableExams[] = [
                'id' => $eid,
                'courseId' => (string) $ex['course_id'],
                'title' => (string) $ex['title'],
                'roomPin' => (string) ($ex['room_pin'] ?? ''),
                'status' => (string) $ex['status'],
                'createdAt' => (string) $ex['created_at'],
            ];
        }

        // 4. Exam scores (best score per student per exam)
        $examScoresByExamId = [];
        if (count($examIds) > 0) {
            $ph = implode(',', array_fill(0, count($examIds), '?'));
            $scStmt = $pdo->prepare(
                "SELECT exam_id, UPPER(TRIM(student_code)) AS scode, MAX(scale10_score) AS best_score
                 FROM exam_attempts
                 WHERE exam_id IN ($ph) AND status IN ('SUBMITTED', 'AUTO_SUBMITTED')
                 GROUP BY exam_id, UPPER(TRIM(student_code))"
            );
            $scStmt->execute($examIds);
            foreach ($scStmt->fetchAll() as $sr) {
                $eid = (string) $sr['exam_id'];
                $sc = (string) $sr['scode'];
                if (!isset($examScoresByExamId[$eid])) {
                    $examScoresByExamId[$eid] = [];
                }
                $examScoresByExamId[$eid][$sc] = round((float) $sr['best_score'], 2);
            }
        }

        jsonResponse([
            'classInfo' => [
                'id' => $classId,
                'courseId' => $classRow['course_id'] ?? null,
                'classCode' => (string) ($classRow['class_code'] ?? ''),
                'title' => (string) $classRow['title'],
                'semester' => (string) ($classRow['semester'] ?? ''),
                'credits' => (int) ($classRow['credits'] ?? 3),
                'instructorName' => (string) ($classRow['instructor_name'] ?? ''),
                'roster' => $roster,
            ],
            'config' => $config,
            'totalSessions' => $totalSessions,
            'attendanceByStudent' => $attByStudent,
            'pointsByStudent' => $pointsByStudent,
            'availableExams' => $availableExams,
            'examScoresByExamId' => $examScoresByExamId,
        ]);
    }

    if ($action === 'save_config') {
        if ($method !== 'POST') {
            jsonError('Yêu cầu POST.', 405);
        }
        $body = readJsonBody();
        $classId = trim((string) ($body['classId'] ?? ''));
        $config = $body['config'] ?? null;
        if ($classId === '' || !is_array($config)) {
            jsonError('Thiếu classId hoặc config.', 400);
        }

        $clsStmt = $pdo->prepare('SELECT id FROM attendance_classes WHERE id = :id AND owner_id = :oid LIMIT 1');
        $clsStmt->execute([':id' => $classId, ':oid' => $ownerId]);
        if (!$clsStmt->fetchColumn()) {
            jsonError('Không tìm thấy lớp học phần.', 404);
        }

        $merged = array_merge(gbDefaultConfig(), $config);
        $now = nowIso();
        $json = json_encode($merged, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $existStmt = $pdo->prepare('SELECT id FROM gradebook_configs WHERE owner_id = :oid AND class_id = :cid LIMIT 1');
        $existStmt->execute([':oid' => $ownerId, ':cid' => $classId]);
        $existingId = $existStmt->fetchColumn();

        if (is_string($existingId) && $existingId !== '') {
            $upd = $pdo->prepare('UPDATE gradebook_configs SET config_json = :cfg, updated_at = :at WHERE id = :id');
            $upd->execute([':cfg' => $json, ':at' => $now, ':id' => $existingId]);
        } else {
            $ins = $pdo->prepare(
                'INSERT INTO gradebook_configs (id, owner_id, class_id, config_json, updated_at) VALUES (:id, :oid, :cid, :cfg, :at)'
            );
            $ins->execute([
                ':id' => 'gb_' . bin2hex(random_bytes(8)),
                ':oid' => $ownerId,
                ':cid' => $classId,
                ':cfg' => $json,
                ':at' => $now,
            ]);
        }

        jsonResponse(['ok' => true, 'config' => $merged, 'updatedAt' => $now]);
    }

    jsonError('Action không hợp lệ.', 400);
} catch (Throwable $e) {
    jsonError('Lỗi hệ thống Sổ điểm: ' . $e->getMessage(), 500);
}

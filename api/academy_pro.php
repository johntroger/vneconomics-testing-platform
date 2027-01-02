<?php
declare(strict_types=1);

/**
 * VNEconomics Academy Pro Suite API
 * Endpoints for:
 *  - Exit Ticket 60s (submit_exit_ticket, list_exit_tickets)
 *  - OBE / AUN-QA v4.0 Config (get_obe_config, save_obe_config)
 *  - Calibrated Double-Blind Peer Review (peer_summary, peer_save_ballot)
 *  - Explainable Early-Warning Behavioral Nudge Mailer (send_nudge_emails)
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_auth.php';
require_once __DIR__ . '/src/Core/LoadGuard.php';

applyCorsHeaders();

function apResolveOwnerId(array $auth): string
{
    if (($auth['role'] ?? 'DEMO') !== 'OFFICIAL') {
        return 'SYSTEM_DEMO';
    }
    return (string) ($auth['instructorId'] ?? 'SYSTEM_DEMO');
}

try {
    $pdo = getDb();
    $driver = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    ensureAcademyProSchema($pdo, $driver);

    $action = (string) ($_GET['action'] ?? '');
    $method = (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET');

    // =========================================================================
    // 1. PUBLIC/STUDENT: Submit 60-Second Exit Ticket (after QR Check-in)
    // =========================================================================
    if ($action === 'submit_exit_ticket') {
        if ($method !== 'POST') {
            jsonError('Method not allowed.', 405);
        }
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        checkIpRateLimit('exit_ticket_' . $ip, 25, 60);

        $body = readJsonBody();
        $sessionId = trim((string) ($body['sessionId'] ?? ''));
        $classId = trim((string) ($body['classId'] ?? ''));
        $studentCode = strtoupper(trim((string) ($body['studentCode'] ?? '')));
        $studentName = trim((string) ($body['studentName'] ?? ''));
        $score = (int) ($body['understandingScore'] ?? 3);
        $score = max(1, min(5, $score));
        $keyTakeaway = mb_substr(trim((string) ($body['keyTakeaway'] ?? '')), 0, 600);
        $muddiestPoint = mb_substr(trim((string) ($body['muddiestPoint'] ?? '')), 0, 600);

        if ($studentCode === '') {
            jsonError('Vui lòng nhập MSSV hợp lệ trước khi gửi phản hồi cuối buổi.', 400);
        }

        // Resolve owner_id from attendance_sessions if present
        $ownerId = 'SYSTEM_DEMO';
        if ($sessionId !== '') {
            try {
                $sStmt = $pdo->prepare('SELECT owner_id, class_id FROM attendance_sessions WHERE id = :sid LIMIT 1');
                $sStmt->execute([':sid' => $sessionId]);
                $sRow = $sStmt->fetch();
                if ($sRow) {
                    $ownerId = (string) ($sRow['owner_id'] ?? 'SYSTEM_DEMO');
                    if ($classId === '') {
                        $classId = (string) ($sRow['class_id'] ?? '');
                    }
                }
            } catch (Throwable) {
                // Keep default ownerId
            }
        }

        $id = generateId('et');
        $now = nowIso();
        $stmt = $pdo->prepare(
            'INSERT INTO exit_tickets (id, session_id, class_id, owner_id, student_code, student_name, understanding_score, key_takeaway, muddiest_point, created_at)
             VALUES (:id, :sid, :cid, :oid, :sc, :sn, :us, :kt, :mp, :ca)'
        );
        $stmt->execute([
            ':id' => $id,
            ':sid' => $sessionId,
            ':cid' => $classId,
            ':oid' => $ownerId,
            ':sc' => $studentCode,
            ':sn' => $studentName,
            ':us' => $score,
            ':kt' => $keyTakeaway,
            ':mp' => $muddiestPoint,
            ':ca' => $now,
        ]);

        jsonResponse([
            'ok' => true,
            'ticket' => [
                'id' => $id,
                'sessionId' => $sessionId,
                'classId' => $classId,
                'studentCode' => $studentCode,
                'studentName' => $studentName,
                'understandingScore' => $score,
                'keyTakeaway' => $keyTakeaway,
                'muddiestPoint' => $muddiestPoint,
                'createdAt' => $now,
            ],
        ]);
    }

    // =========================================================================
    // 2. INSTRUCTOR: List Exit Tickets
    // =========================================================================
    if ($action === 'list_exit_tickets') {
        $auth = requireAdminAuth();
        $ownerId = apResolveOwnerId($auth);
        $classId = trim((string) ($_GET['classId'] ?? ''));

        if ($classId !== '') {
            $stmt = $pdo->prepare(
                'SELECT * FROM exit_tickets WHERE owner_id = :oid AND class_id = :cid ORDER BY created_at DESC LIMIT 300'
            );
            $stmt->execute([':oid' => $ownerId, ':cid' => $classId]);
        } else {
            $stmt = $pdo->prepare(
                'SELECT * FROM exit_tickets WHERE owner_id = :oid ORDER BY created_at DESC LIMIT 300'
            );
            $stmt->execute([':oid' => $ownerId]);
        }

        $rows = $stmt->fetchAll();
        $tickets = array_map(static function (array $r): array {
            return [
                'id' => (string) $r['id'],
                'sessionId' => (string) ($r['session_id'] ?? ''),
                'classId' => (string) ($r['class_id'] ?? ''),
                'studentCode' => (string) $r['student_code'],
                'studentName' => (string) ($r['student_name'] ?? ''),
                'understandingScore' => (int) ($r['understanding_score'] ?? 3),
                'keyTakeaway' => (string) ($r['key_takeaway'] ?? ''),
                'muddiestPoint' => (string) ($r['muddiest_point'] ?? ''),
                'createdAt' => (string) $r['created_at'],
            ];
        }, $rows);

        jsonResponse(['ok' => true, 'tickets' => $tickets]);
    }

    // =========================================================================
    // 3. INSTRUCTOR: Get / Save OBE Course Config (CLO-PLO & CQI Loop)
    // =========================================================================
    if ($action === 'get_obe_config') {
        $auth = requireAdminAuth();
        $ownerId = apResolveOwnerId($auth);
        $courseId = trim((string) ($_GET['courseId'] ?? ''));
        if ($courseId === '') {
            jsonError('Thiếu mã học phần để tải cấu hình chuẩn đầu ra OBE.', 400);
        }

        $stmt = $pdo->prepare(
            'SELECT config_json, updated_at FROM obe_configs WHERE owner_id = :oid AND course_id = :cid LIMIT 1'
        );
        $stmt->execute([':oid' => $ownerId, ':cid' => $courseId]);
        $row = $stmt->fetch();
        $config = null;
        if ($row && is_string($row['config_json'])) {
            $decoded = json_decode($row['config_json'], true);
            if (is_array($decoded)) {
                $config = $decoded;
            }
        }
        jsonResponse(['ok' => true, 'config' => $config]);
    }

    if ($action === 'save_obe_config') {
        if ($method !== 'POST') {
            jsonError('Method not allowed.', 405);
        }
        $auth = requireAdminAuth();
        $ownerId = apResolveOwnerId($auth);
        $body = readJsonBody();
        $courseId = trim((string) ($body['courseId'] ?? ''));
        $config = $body['config'] ?? null;

        if ($courseId === '' || !is_array($config)) {
            jsonError('Dữ liệu cấu hình chuẩn đầu ra OBE chưa hợp lệ.', 400);
        }

        $now = nowIso();
        $config['courseId'] = $courseId;
        $config['updatedAt'] = $now;
        $json = json_encode($config, JSON_UNESCAPED_UNICODE);

        $sql = $driver === 'mysql'
            ? 'INSERT INTO obe_configs (owner_id, course_id, config_json, updated_at)
               VALUES (:oid, :cid, :cfg, :at)
               ON DUPLICATE KEY UPDATE config_json = VALUES(config_json), updated_at = VALUES(updated_at)'
            : 'INSERT INTO obe_configs (owner_id, course_id, config_json, updated_at)
               VALUES (:oid, :cid, :cfg, :at)
               ON CONFLICT(owner_id, course_id) DO UPDATE SET config_json = excluded.config_json, updated_at = excluded.updated_at';
        $pdo->prepare($sql)->execute([
            ':oid' => $ownerId,
            ':cid' => $courseId,
            ':cfg' => $json,
            ':at' => $now,
        ]);

        jsonResponse(['ok' => true, 'config' => $config]);
    }

    // =========================================================================
    // 4. INSTRUCTOR: Calibrated Peer Review Summary & Anchor Grading
    // =========================================================================
    if ($action === 'peer_summary') {
        $auth = requireAdminAuth();
        $ownerId = apResolveOwnerId($auth);
        $classId = trim((string) ($_GET['classId'] ?? ''));
        $itemId = trim((string) ($_GET['itemId'] ?? ''));
        if ($classId === '' || $itemId === '') {
            jsonError('Thiếu thông tin lớp hoặc bài tập để tổng hợp chấm chéo.', 400);
        }

        $stmt = $pdo->prepare(
            'SELECT * FROM lms_peer_reviews WHERE owner_id = :oid AND class_id = :cid AND item_id = :iid ORDER BY created_at ASC'
        );
        $stmt->execute([':oid' => $ownerId, ':cid' => $classId, ':iid' => $itemId]);
        $rows = $stmt->fetchAll();

        $ballots = array_map(static function (array $r): array {
            $scores = json_decode((string) ($r['criterion_scores_json'] ?? '{}'), true);
            return [
                'id' => (string) $r['id'],
                'anonId' => (string) $r['anon_id'],
                'authorId' => (string) $r['author_student_id'],
                'reviewerId' => (string) $r['reviewer_student_id'],
                'reviewerName' => (string) ($r['reviewer_name'] ?? ''),
                'criterionScores' => is_array($scores) ? $scores : [],
                'totalScore10' => (float) ($r['total_score'] ?? 0),
                'comment' => (string) ($r['comment'] ?? ''),
                'isInstructorAnchor' => ((int) ($r['is_instructor_anchor'] ?? 0)) === 1,
                'createdAt' => (string) $r['created_at'],
            ];
        }, $rows);

        jsonResponse(['ok' => true, 'ballots' => $ballots]);
    }

    if ($action === 'peer_save_ballot') {
        if ($method !== 'POST') {
            jsonError('Method not allowed.', 405);
        }
        $auth = requireAdminAuth();
        $ownerId = apResolveOwnerId($auth);
        $body = readJsonBody();

        $classId = trim((string) ($body['classId'] ?? ''));
        $itemId = trim((string) ($body['itemId'] ?? ''));
        $anonId = trim((string) ($body['anonId'] ?? ''));
        $authorId = trim((string) ($body['authorId'] ?? $anonId));
        $reviewerId = trim((string) ($body['reviewerId'] ?? (string) ($auth['instructorId'] ?? 'INSTRUCTOR')));
        $reviewerName = trim((string) ($body['reviewerName'] ?? (string) ($auth['name'] ?? 'Instructor')));
        $totalScore = max(0.0, min(10.0, (float) ($body['totalScore10'] ?? 0)));
        $comment = mb_substr(trim((string) ($body['comment'] ?? '')), 0, 1000);
        $isAnchor = !empty($body['isInstructorAnchor']) ? 1 : 0;
        $scoresJson = json_encode(is_array($body['criterionScores'] ?? null) ? $body['criterionScores'] : [], JSON_UNESCAPED_UNICODE);

        if ($classId === '' || $itemId === '' || $anonId === '') {
            jsonError('Thiếu thông tin bài nộp khi lưu phiếu chấm chéo.', 400);
        }

        $id = generateId('prb');
        $now = nowIso();
        $sql = $driver === 'mysql'
            ? 'INSERT INTO lms_peer_reviews (id, owner_id, class_id, item_id, anon_id, author_student_id, reviewer_student_id, reviewer_name, criterion_scores_json, total_score, comment, is_instructor_anchor, created_at, updated_at)
               VALUES (:id, :oid, :cid, :iid, :aid, :auid, :rid, :rname, :scj, :ts, :cmt, :anc, :ca, :ua)
               ON DUPLICATE KEY UPDATE criterion_scores_json = VALUES(criterion_scores_json), total_score = VALUES(total_score), comment = VALUES(comment), is_instructor_anchor = VALUES(is_instructor_anchor), updated_at = VALUES(updated_at)'
            : 'INSERT INTO lms_peer_reviews (id, owner_id, class_id, item_id, anon_id, author_student_id, reviewer_student_id, reviewer_name, criterion_scores_json, total_score, comment, is_instructor_anchor, created_at, updated_at)
               VALUES (:id, :oid, :cid, :iid, :aid, :auid, :rid, :rname, :scj, :ts, :cmt, :anc, :ca, :ua)
               ON CONFLICT(item_id, anon_id, reviewer_student_id) DO UPDATE SET criterion_scores_json = excluded.criterion_scores_json, total_score = excluded.total_score, comment = excluded.comment, is_instructor_anchor = excluded.is_instructor_anchor, updated_at = excluded.updated_at';
        $pdo->prepare($sql)->execute([
            ':id' => $id,
            ':oid' => $ownerId,
            ':cid' => $classId,
            ':iid' => $itemId,
            ':aid' => $anonId,
            ':auid' => $authorId,
            ':rid' => $reviewerId,
            ':rname' => $reviewerName,
            ':scj' => $scoresJson,
            ':ts' => $totalScore,
            ':cmt' => $comment,
            ':anc' => $isAnchor,
            ':ca' => $now,
            ':ua' => $now,
        ]);

        jsonResponse(['ok' => true, 'savedAt' => $now]);
    }

    // =========================================================================
    // 5. INSTRUCTOR: Queue Early-Warning Behavioral Nudge Emails (LoadGuard-safe)
    // =========================================================================
    if ($action === 'send_nudge_emails') {
        if ($method !== 'POST') {
            jsonError('Method not allowed.', 405);
        }
        $auth = requireAdminAuth();
        enforceLoadGuardForFeature('BULK_EMAIL');

        $body = readJsonBody();
        $recipients = is_array($body['recipients'] ?? null) ? $body['recipients'] : [];
        if (count($recipients) === 0) {
            jsonError('Vui lòng chọn ít nhất 1 sinh viên có email hợp lệ để gửi nhắc nhở.', 400);
        }

        $isDemo = (($auth['role'] ?? 'DEMO') !== 'OFFICIAL');
        $queued = 0;
        $now = nowIso();
        $ins = $pdo->prepare(
            'INSERT INTO email_queue (id, recipient, subject, body_html, kind, status, summary, created_at)
             VALUES (:id, :rec, :sub, :html, :kind, :st, :sum, :ca)'
        );

        foreach (array_slice($recipients, 0, 50) as $item) {
            if (!is_array($item)) continue;
            $email = trim((string) ($item['email'] ?? ''));
            $subject = trim((string) ($item['subject'] ?? ''));
            $html = trim((string) ($item['bodyHtml'] ?? ''));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $html === '') {
                continue;
            }
            $ins->execute([
                ':id' => generateId('mail'),
                ':rec' => $email,
                ':sub' => mb_substr($subject, 0, 240),
                ':html' => $html,
                ':kind' => 'EARLY_WARNING_NUDGE',
                ':st' => $isDemo ? 'DEMO_SKIPPED' : 'PENDING',
                ':sum' => 'Early-Warning Nudge',
                ':ca' => $now,
            ]);
            $queued += 1;
        }

        jsonResponse([
            'ok' => true,
            'queued' => $queued,
            'demoSkipped' => $isDemo,
        ]);
    }

    jsonError('Action không hợp lệ.', 400);
} catch (Throwable $e) {
    jsonError('Lỗi máy chủ Academy Pro: ' . $e->getMessage(), 500);
}

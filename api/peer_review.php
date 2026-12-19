<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - Live Presentation Rubric & Peer Contribution API
 *
 * Admin endpoints (Bearer HMAC):
 *   - GET  ?action=list_sessions
 *   - POST ?action=save_session
 *   - POST ?action=save_teacher_scores
 *   - POST ?action=delete_session
 *   - POST ?action=push_to_class_points
 *
 * Public Student endpoints:
 *   - GET  ?action=join_by_pin&pin=...
 *   - POST ?action=submit_peer_vote
 *   - POST ?action=submit_contribution
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_auth.php';

applyCorsHeaders();

function prResolveOwnerId(array $auth): string
{
    if (($auth['role'] ?? 'DEMO') !== 'OFFICIAL') {
        return 'SYSTEM_DEMO';
    }
    return (string) ($auth['instructorId'] ?? 'SYSTEM_DEMO');
}

function prGeneratePin(PDO $pdo): string
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    for ($attempt = 0; $attempt < 15; $attempt++) {
        $pin = '';
        for ($i = 0; $i < 6; $i++) {
            $pin .= $chars[random_int(0, strlen($chars) - 1)];
        }
        $stmt = $pdo->prepare('SELECT 1 FROM peer_sessions WHERE room_pin = :pin LIMIT 1');
        $stmt->execute([':pin' => $pin]);
        if (!$stmt->fetchColumn()) {
            return $pin;
        }
    }
    return strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}

function prDecodeJsonSafe(?string $raw, array $fallback = []): array
{
    if ($raw === null || $raw === '') {
        return $fallback;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : $fallback;
}

function prFormatSession(array $row, array $votes = [], array $contributions = [], bool $isPublic = false): array
{
    $rubric = prDecodeJsonSafe($row['rubric_json'] ?? null, []);
    $groups = prDecodeJsonSafe($row['groups_json'] ?? null, []);
    if ($isPublic && is_array($groups)) {
        $groups = array_map(static function ($g) {
            if (!is_array($g)) return $g;
            unset($g['teacherScores']);
            return $g;
        }, $groups);
    }

    return [
        'id' => (string) $row['id'],
        'ownerId' => (string) ($row['owner_id'] ?? 'SYSTEM_DEMO'),
        'classId' => !empty($row['class_id']) ? (string) $row['class_id'] : '',
        'title' => (string) $row['title'],
        'roomPin' => (string) $row['room_pin'],
        'rubric' => is_array($rubric) ? $rubric : [],
        'groups' => is_array($groups) ? $groups : [],
        'teacherWeight' => (int) ($row['teacher_weight'] ?? 70),
        'outlierTrim' => (bool) ($row['outlier_trim'] ?? true),
        'activeGroupId' => !empty($row['active_group_id']) ? (string) $row['active_group_id'] : '',
        'status' => (string) ($row['status'] ?? 'OPEN'),
        'createdAt' => (string) ($row['created_at'] ?? ''),
        'updatedAt' => (string) ($row['updated_at'] ?? ''),
        'votes' => $votes,
        'contributions' => $contributions,
    ];
}

try {
    $pdo = getDb();
    $action = $_GET['action'] ?? '';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    // ---------------------------------------------------------
    // PUBLIC STUDENT ENDPOINTS
    // ---------------------------------------------------------
    if ($action === 'join_by_pin') {
        $pin = strtoupper(trim((string) ($_GET['pin'] ?? '')));
        if ($pin === '') {
            jsonError('Vui lòng nhập mã PIN phòng thuyết trình.', 400);
        }
        $stmt = $pdo->prepare('SELECT * FROM peer_sessions WHERE UPPER(room_pin) = :pin LIMIT 1');
        $stmt->execute([':pin' => $pin]);
        $row = $stmt->fetch();
        if (!$row) {
            jsonError('Không tìm thấy phòng thuyết trình với mã PIN này.', 404);
        }
        $vStmt = $pdo->prepare('SELECT id, group_id, voter_name, question_text, created_at FROM peer_votes WHERE session_id = :sid ORDER BY created_at DESC LIMIT 60');
        $vStmt->execute([':sid' => $row['id']]);
        $questions = [];
        foreach ($vStmt->fetchAll() as $vr) {
            $qt = trim((string) ($vr['question_text'] ?? ''));
            if ($qt !== '') {
                $questions[] = [
                    'id' => (string) $vr['id'],
                    'groupId' => (string) $vr['group_id'],
                    'voterName' => (string) ($vr['voter_name'] ?: 'Sinh viên'),
                    'questionText' => $qt,
                    'createdAt' => (string) $vr['created_at'],
                ];
            }
        }
        jsonResponse([
            'ok' => true,
            'session' => prFormatSession($row, [], [], true),
            'questions' => $questions,
        ]);
    }

    if ($action === 'submit_peer_vote' && $method === 'POST') {
        $body = readJsonBody();
        $sessionId = trim((string) ($body['sessionId'] ?? ''));
        $groupId = trim((string) ($body['groupId'] ?? ''));
        $voterCode = strtoupper(trim((string) ($body['voterCode'] ?? '')));
        $voterName = trim((string) ($body['voterName'] ?? ''));
        $deviceToken = trim((string) ($body['deviceToken'] ?? ''));
        $scores = is_array($body['scores'] ?? null) ? $body['scores'] : [];
        $questionText = trim((string) ($body['questionText'] ?? ''));

        if ($sessionId === '' || $groupId === '' || $voterCode === '' || $deviceToken === '') {
            jsonError('Thiếu thông tin phòng, nhóm, MSSV hoặc mã thiết bị.', 400);
        }

        $sStmt = $pdo->prepare('SELECT * FROM peer_sessions WHERE id = :id LIMIT 1');
        $sStmt->execute([':id' => $sessionId]);
        $sess = $sStmt->fetch();
        if (!$sess) {
            jsonError('Không tìm thấy phiên thuyết trình.', 404);
        }
        if (($sess['status'] ?? 'OPEN') === 'CLOSED') {
            jsonError('Phiên thuyết trình này đã đóng chấm điểm.', 403);
        }

        $checkStmt = $pdo->prepare('SELECT id FROM peer_votes WHERE session_id = :sid AND group_id = :gid AND (device_token = :dt OR UPPER(voter_code) = :vc) LIMIT 1');
        $checkStmt->execute([
            ':sid' => $sessionId,
            ':gid' => $groupId,
            ':dt' => $deviceToken,
            ':vc' => $voterCode,
        ]);
        $existingId = $checkStmt->fetchColumn();
        $now = nowIso();
        $scoresJson = json_encode($scores, JSON_UNESCAPED_UNICODE);

        if ($existingId) {
            $pdo->prepare('UPDATE peer_votes SET voter_code = :vc, voter_name = :vn, scores_json = :sj, question_text = :qt, created_at = :at WHERE id = :id')
                ->execute([
                    ':vc' => $voterCode,
                    ':vn' => $voterName,
                    ':sj' => $scoresJson,
                    ':qt' => $questionText,
                    ':at' => $now,
                    ':id' => $existingId,
                ]);
        } else {
            $pdo->prepare('INSERT INTO peer_votes (id, session_id, group_id, voter_code, voter_name, device_token, scores_json, question_text, created_at) VALUES (:id, :sid, :gid, :vc, :vn, :dt, :sj, :qt, :at)')
                ->execute([
                    ':id' => generateId('pv2'),
                    ':sid' => $sessionId,
                    ':gid' => $groupId,
                    ':vc' => $voterCode,
                    ':vn' => $voterName,
                    ':dt' => $deviceToken,
                    ':sj' => $scoresJson,
                    ':qt' => $questionText,
                    ':at' => $now,
                ]);
        }

        jsonResponse(['ok' => true, 'savedAt' => $now]);
    }

    if ($action === 'submit_contribution' && $method === 'POST') {
        $body = readJsonBody();
        $sessionId = trim((string) ($body['sessionId'] ?? ''));
        $groupId = trim((string) ($body['groupId'] ?? ''));
        $raterCode = strtoupper(trim((string) ($body['raterCode'] ?? '')));
        $allocations = is_array($body['allocations'] ?? null) ? $body['allocations'] : [];
        $note = trim((string) ($body['note'] ?? ''));

        if ($sessionId === '' || $groupId === '' || $raterCode === '' || count($allocations) === 0) {
            jsonError('Vui lòng nhập đầy đủ MSSV, nhóm và tỷ lệ % đóng góp.', 400);
        }

        $sum = 0.0;
        foreach ($allocations as $val) {
            $sum += (float) $val;
        }
        if (abs($sum - 100.0) > 0.5) {
            jsonError('Tổng tỷ lệ đóng góp nội bộ nhóm phải đúng bằng 100%.', 400);
        }

        $sStmt = $pdo->prepare('SELECT status FROM peer_sessions WHERE id = :id LIMIT 1');
        $sStmt->execute([':id' => $sessionId]);
        $st = $sStmt->fetchColumn();
        if (!$st) {
            jsonError('Không tìm thấy phiên thuyết trình.', 404);
        }
        if ($st === 'CLOSED') {
            jsonError('Phiên đã đóng đánh giá.', 403);
        }

        $checkStmt = $pdo->prepare('SELECT id FROM peer_contributions WHERE session_id = :sid AND group_id = :gid AND UPPER(rater_code) = :rc LIMIT 1');
        $checkStmt->execute([
            ':sid' => $sessionId,
            ':gid' => $groupId,
            ':rc' => $raterCode,
        ]);
        $existingId = $checkStmt->fetchColumn();
        $now = nowIso();
        $allocJson = json_encode($allocations, JSON_UNESCAPED_UNICODE);

        if ($existingId) {
            $pdo->prepare('UPDATE peer_contributions SET allocations_json = :aj, note = :nt, created_at = :at WHERE id = :id')
                ->execute([':aj' => $allocJson, ':nt' => $note, ':at' => $now, ':id' => $existingId]);
        } else {
            $pdo->prepare('INSERT INTO peer_contributions (id, session_id, group_id, rater_code, allocations_json, note, created_at) VALUES (:id, :sid, :gid, :rc, :aj, :nt, :at)')
                ->execute([
                    ':id' => generateId('pc'),
                    ':sid' => $sessionId,
                    ':gid' => $groupId,
                    ':rc' => $raterCode,
                    ':aj' => $allocJson,
                    ':nt' => $note,
                    ':at' => $now,
                ]);
        }

        jsonResponse(['ok' => true, 'savedAt' => $now]);
    }

    // ---------------------------------------------------------
    // ADMIN ENDPOINTS (Bearer HMAC)
    // ---------------------------------------------------------
    $auth = requireAdminAuth();
    $ownerId = prResolveOwnerId($auth);

    if ($action === 'list_sessions') {
        $stmt = $pdo->prepare('SELECT * FROM peer_sessions WHERE owner_id = :oid ORDER BY updated_at DESC');
        $stmt->execute([':oid' => $ownerId]);
        $rows = $stmt->fetchAll();

        $sessions = [];
        foreach ($rows as $row) {
            $sid = (string) $row['id'];
            $vStmt = $pdo->prepare('SELECT * FROM peer_votes WHERE session_id = :sid ORDER BY created_at DESC');
            $vStmt->execute([':sid' => $sid]);
            $votes = array_map(static function ($v) {
                return [
                    'id' => (string) $v['id'],
                    'groupId' => (string) $v['group_id'],
                    'voterCode' => (string) $v['voter_code'],
                    'voterName' => (string) $v['voter_name'],
                    'scores' => prDecodeJsonSafe($v['scores_json'] ?? null, []),
                    'questionText' => (string) ($v['question_text'] ?? ''),
                    'createdAt' => (string) $v['created_at'],
                ];
            }, $vStmt->fetchAll());

            $cStmt = $pdo->prepare('SELECT * FROM peer_contributions WHERE session_id = :sid ORDER BY created_at DESC');
            $cStmt->execute([':sid' => $sid]);
            $contribs = array_map(static function ($c) {
                return [
                    'id' => (string) $c['id'],
                    'groupId' => (string) $c['group_id'],
                    'raterCode' => (string) $c['rater_code'],
                    'allocations' => prDecodeJsonSafe($c['allocations_json'] ?? null, []),
                    'note' => (string) ($c['note'] ?? ''),
                    'createdAt' => (string) $c['created_at'],
                ];
            }, $cStmt->fetchAll());

            $sessions[] = prFormatSession($row, $votes, $contribs, false);
        }

        jsonResponse(['ok' => true, 'sessions' => $sessions]);
    }

    if ($action === 'save_session' && $method === 'POST') {
        $body = readJsonBody();
        $id = trim((string) ($body['id'] ?? ''));
        $title = trim((string) ($body['title'] ?? ''));
        if ($title === '') {
            jsonError('Vui lòng nhập tên phiên thuyết trình.', 400);
        }
        $classId = trim((string) ($body['classId'] ?? ''));
        $rubric = is_array($body['rubric'] ?? null) ? $body['rubric'] : [];
        $groups = is_array($body['groups'] ?? null) ? $body['groups'] : [];
        $teacherWeight = max(0, min(100, (int) ($body['teacherWeight'] ?? 70)));
        $outlierTrim = !empty($body['outlierTrim']) ? 1 : 0;
        $activeGroupId = trim((string) ($body['activeGroupId'] ?? ''));
        $status = strtoupper(trim((string) ($body['status'] ?? 'OPEN'))) === 'CLOSED' ? 'CLOSED' : 'OPEN';
        $now = nowIso();

        if ($id !== '') {
            $check = $pdo->prepare('SELECT id FROM peer_sessions WHERE id = :id AND owner_id = :oid LIMIT 1');
            $check->execute([':id' => $id, ':oid' => $ownerId]);
            if ($check->fetchColumn()) {
                $pdo->prepare('UPDATE peer_sessions SET class_id = :cid, title = :t, rubric_json = :rj, groups_json = :gj, teacher_weight = :tw, outlier_trim = :ot, active_group_id = :ag, status = :st, updated_at = :up WHERE id = :id AND owner_id = :oid')
                    ->execute([
                        ':cid' => $classId !== '' ? $classId : null,
                        ':t' => $title,
                        ':rj' => json_encode($rubric, JSON_UNESCAPED_UNICODE),
                        ':gj' => json_encode($groups, JSON_UNESCAPED_UNICODE),
                        ':tw' => $teacherWeight,
                        ':ot' => $outlierTrim,
                        ':ag' => $activeGroupId !== '' ? $activeGroupId : null,
                        ':st' => $status,
                        ':up' => $now,
                        ':id' => $id,
                        ':oid' => $ownerId,
                    ]);
                jsonResponse(['ok' => true, 'id' => $id]);
            }
        }

        $newId = $id !== '' ? $id : generateId('peer');
        $pin = prGeneratePin($pdo);
        $pdo->prepare('INSERT INTO peer_sessions (id, owner_id, class_id, title, room_pin, rubric_json, groups_json, teacher_weight, outlier_trim, active_group_id, status, created_at, updated_at) VALUES (:id, :oid, :cid, :t, :pin, :rj, :gj, :tw, :ot, :ag, :st, :cr, :up)')
            ->execute([
                ':id' => $newId,
                ':oid' => $ownerId,
                ':cid' => $classId !== '' ? $classId : null,
                ':t' => $title,
                ':pin' => $pin,
                ':rj' => json_encode($rubric, JSON_UNESCAPED_UNICODE),
                ':gj' => json_encode($groups, JSON_UNESCAPED_UNICODE),
                ':tw' => $teacherWeight,
                ':ot' => $outlierTrim,
                ':ag' => $activeGroupId !== '' ? $activeGroupId : null,
                ':st' => $status,
                ':cr' => $now,
                ':up' => $now,
            ]);
        jsonResponse(['ok' => true, 'id' => $newId, 'roomPin' => $pin]);
    }

    if ($action === 'delete_session' && $method === 'POST') {
        $body = readJsonBody();
        $id = trim((string) ($body['id'] ?? ''));
        if ($id === '') {
            jsonError('Thiếu ID phiên.', 400);
        }
        $pdo->prepare('DELETE FROM peer_votes WHERE session_id = :id')->execute([':id' => $id]);
        $pdo->prepare('DELETE FROM peer_contributions WHERE session_id = :id')->execute([':id' => $id]);
        $pdo->prepare('DELETE FROM peer_sessions WHERE id = :id AND owner_id = :oid')->execute([':id' => $id, ':oid' => $ownerId]);
        jsonResponse(['ok' => true]);
    }

    if ($action === 'push_to_class_points' && $method === 'POST') {
        $body = readJsonBody();
        $sessionId = trim((string) ($body['sessionId'] ?? ''));
        $classId = trim((string) ($body['classId'] ?? ''));
        $sessionTitle = trim((string) ($body['sessionTitle'] ?? 'Thuyết trình nhóm'));
        $entries = is_array($body['entries'] ?? null) ? $body['entries'] : [];

        if ($sessionId === '' || $classId === '' || count($entries) === 0) {
            jsonError('Vui lòng chọn Lớp học phần và đảm bảo có ít nhất 1 sinh viên có điểm.', 400);
        }

        $pdo->prepare("DELETE FROM class_point_ledger WHERE owner_id = :oid AND class_id = :cid AND source_type = 'PEER_REVIEW' AND source_id = :sid")
            ->execute([':oid' => $ownerId, ':cid' => $classId, ':sid' => $sessionId]);

        $today = substr(nowIso(), 0, 10);
        $now = nowIso();
        $ins = $pdo->prepare('INSERT INTO class_point_ledger (id, owner_id, class_id, student_code, student_name, source_type, source_id, source_title, point_type, delta_points, reason, occurred_date, created_at) VALUES (:id, :oid, :cid, :sc, :sn, :st, :sid, :title, :pt, :dp, :rs, :od, :cr)');

        $inserted = 0;
        foreach ($entries as $e) {
            $sc = strtoupper(trim((string) ($e['studentCode'] ?? '')));
            $sn = trim((string) ($e['studentName'] ?? ''));
            $pts = (float) ($e['points'] ?? 0);
            if ($sc === '' || $pts <= 0) continue;
            $ins->execute([
                ':id' => generateId('cpl'),
                ':oid' => $ownerId,
                ':cid' => $classId,
                ':sc' => $sc,
                ':sn' => $sn,
                ':st' => 'PEER_REVIEW',
                ':sid' => $sessionId,
                ':title' => $sessionTitle,
                ':pt' => 'REWARD',
                ':dp' => round($pts, 2),
                ':rs' => trim((string) ($e['reason'] ?? 'Điểm thuyết trình & đóng góp nhóm')),
                ':od' => $today,
                ':cr' => $now,
            ]);
            $inserted++;
        }

        jsonResponse(['ok' => true, 'insertedCount' => $inserted]);
    }

    jsonError('Hành động không hợp lệ.', 400);
} catch (Throwable $e) {
    jsonError('Lỗi máy chủ peer_review: ' . $e->getMessage(), 500);
}

<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - Group Discussion Board (Padlet-style) API
 *
 * Public / Student endpoints:
 *   - GET  ?action=live_board&pin=...&sinceVersion=... (file-cached <2ms)
 *   - GET  ?action=lookup_pin&pin=...
 *   - POST ?action=create_board
 *   - POST ?action=create_post
 *   - POST ?action=update_post
 *   - POST ?action=move_post_canvas
 *   - POST ?action=connect_posts
 *   - POST ?action=delete_post
 *   - POST ?action=toggle_like
 *   - POST ?action=add_comment
 *   - POST ?action=delete_comment
 *
 * Host / Instructor endpoints (Bearer HMAC or X-Discussion-Host-Key):
 *   - GET|POST ?action=list_boards
 *   - GET|POST ?action=host_board
 *   - POST     ?action=update_board
 *   - POST     ?action=delete_board
 *   - POST     ?action=push_to_class_points
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_auth.php';
require_once __DIR__ . '/media.php';

function discCachePath(string $pin): string
{
    $safePin = preg_replace('/[^a-zA-Z0-9_-]/', '', strtoupper($pin));
    return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_disc_' . $safePin . '.json';
}

function discDeviceShortHash(string $deviceToken): string
{
    if ($deviceToken === '') {
        return '';
    }
    return substr(hash('sha256', 'vne_disc_dt|' . $deviceToken), 0, 12);
}

function discSanitizeLayoutMode(mixed $raw): string
{
    $val = strtoupper(trim((string) ($raw ?? '')));
    return in_array($val, ['SHELF', 'WALL', 'STREAM', 'CANVAS'], true) ? $val : 'SHELF';
}

function discSanitizeWallpaperId(mixed $raw): string
{
    $valid = [
        'cork-warm',
        'aurora-slate',
        'blueprint-grid',
        'mint-meadow',
        'sunset-pastel',
        'chalkboard-emerald',
    ];
    $val = is_string($raw) ? trim($raw) : '';
    return in_array($val, $valid, true) ? $val : 'cork-warm';
}

function discSanitizeCardColor(mixed $raw): string
{
    $valid = ['white', 'amber', 'rose', 'emerald', 'sky', 'violet', 'orange'];
    $val = strtolower(trim((string) ($raw ?? '')));
    return in_array($val, $valid, true) ? $val : 'white';
}

function discSanitizeMediaKind(mixed $raw): string
{
    $val = strtoupper(trim((string) ($raw ?? '')));
    return in_array($val, ['NONE', 'IMAGE', 'SKETCH', 'LINK'], true) ? $val : 'NONE';
}

function discDecodeJsonArray(?string $raw, array $fallback = []): array
{
    if ($raw === null || $raw === '') {
        return $fallback;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : $fallback;
}

function discSanitizeColumns(mixed $raw): array
{
    if (!is_array($raw)) {
        return [
            ['id' => 'col_1', 'title' => 'Nhóm 1', 'color' => 'indigo'],
            ['id' => 'col_2', 'title' => 'Nhóm 2', 'color' => 'emerald'],
            ['id' => 'col_3', 'title' => 'Nhóm 3', 'color' => 'amber'],
            ['id' => 'col_4', 'title' => 'Nhóm 4', 'color' => 'rose'],
        ];
    }
    $validColors = ['indigo', 'emerald', 'amber', 'rose', 'sky', 'violet', 'slate'];
    $out = [];
    $seen = [];
    foreach ($raw as $idx => $item) {
        if (!is_array($item)) {
            continue;
        }
        $id = preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string) ($item['id'] ?? '')));
        if ($id === '' || isset($seen[$id])) {
            $id = 'col_' . ($idx + 1) . '_' . substr(bin2hex(random_bytes(2)), 0, 4);
        }
        $seen[$id] = true;
        $title = mb_substr(trim((string) ($item['title'] ?? '')), 0, 80);
        if ($title === '') {
            $title = 'Cột ' . (count($out) + 1);
        }
        $color = strtolower(trim((string) ($item['color'] ?? 'indigo')));
        if (!in_array($color, $validColors, true)) {
            $color = $validColors[count($out) % count($validColors)];
        }
        $members = [];
        if (isset($item['members']) && is_array($item['members'])) {
            $seenCodes = [];
            foreach ($item['members'] as $m) {
                if (!is_array($m)) {
                    continue;
                }
                $mCode = strtoupper(mb_substr(trim((string) ($m['studentCode'] ?? '')), 0, 40));
                $mName = mb_substr(trim((string) ($m['studentName'] ?? '')), 0, 100);
                if ($mCode === '' && $mName === '') {
                    continue;
                }
                $dedupKey = $mCode !== '' ? ('C:' . $mCode) : ('N:' . mb_strtolower($mName));
                if (isset($seenCodes[$dedupKey])) {
                    continue;
                }
                $seenCodes[$dedupKey] = true;
                $members[] = [
                    'studentCode' => $mCode,
                    'studentName' => $mName !== '' ? $mName : $mCode,
                ];
                if (count($members) >= 40) {
                    break;
                }
            }
        }
        $out[] = [
            'id' => $id,
            'title' => $title,
            'color' => $color,
            'members' => $members,
        ];
        if (count($out) >= 20) {
            break;
        }
    }
    if (count($out) === 0) {
        $out[] = ['id' => 'col_1', 'title' => 'Ý kiến chung', 'color' => 'indigo'];
    }
    return $out;
}

function discDefaultPitchRubric(): array
{
    return [
        [
            'id' => 'dp_argument',
            'label' => 'Lập luận & Dẫn chứng thảo luận',
            'weightPct' => 40,
            'maxPoints' => 4.0,
        ],
        [
            'id' => 'dp_visual',
            'label' => 'Trực quan hóa bảng & Sơ đồ',
            'weightPct' => 15,
            'maxPoints' => 1.5,
        ],
        [
            'id' => 'dp_delivery',
            'label' => 'Kỹ năng trình bày & Phối hợp',
            'weightPct' => 25,
            'maxPoints' => 2.5,
        ],
        [
            'id' => 'dp_qa_time',
            'label' => 'Trả lời phản biện & Thời gian',
            'weightPct' => 20,
            'maxPoints' => 2.0,
        ],
    ];
}

function discSanitizePitchState(mixed $raw): array
{
    $data = is_array($raw) ? $raw : [];
    $phase = strtoupper(trim((string) ($data['phase'] ?? 'IDLE')));
    if (!in_array($phase, ['IDLE', 'PITCHING', 'REVEALED'], true)) {
        $phase = 'IDLE';
    }
    $preset = strtoupper(trim((string) ($data['rubricPreset'] ?? 'DISCUSSION_PITCH')));
    if (!in_array($preset, ['DISCUSSION_PITCH', 'RUBRIC_4', 'CUSTOM'], true)) {
        $preset = 'DISCUSSION_PITCH';
    }
    $rubric = is_array($data['rubric'] ?? null) && count($data['rubric']) > 0
        ? $data['rubric']
        : discDefaultPitchRubric();

    $completed = [];
    if (is_array($data['completedColumnIds'] ?? null)) {
        foreach ($data['completedColumnIds'] as $cid) {
            if (is_string($cid) && trim($cid) !== '') {
                $completed[] = trim($cid);
            }
        }
        $completed = array_values(array_unique($completed));
    }

    $teacherScoresByColumn = [];
    if (is_array($data['teacherScoresByColumn'] ?? null)) {
        foreach ($data['teacherScoresByColumn'] as $colId => $scoresMap) {
            if (!is_string($colId) || !is_array($scoresMap)) {
                continue;
            }
            $cleanMap = [];
            foreach ($scoresMap as $critId => $val) {
                if (is_string($critId) && is_numeric($val)) {
                    $cleanMap[$critId] = round(max(0.0, min(10.0, (float) $val)), 2);
                }
            }
            $teacherScoresByColumn[$colId] = $cleanMap;
        }
    }

    return [
        'activeColumnId' => trim((string) ($data['activeColumnId'] ?? '')),
        'phase' => $phase,
        'rubricPreset' => $preset,
        'rubric' => $rubric,
        'teacherWeight' => max(0, min(100, (int) ($data['teacherWeight'] ?? 70))),
        'outlierTrim' => ($data['outlierTrim'] ?? true) !== false,
        'enableInternalContrib' => ($data['enableInternalContrib'] ?? true) !== false,
        'audienceBonusPoints' => round(max(0.0, min(2.0, (float) ($data['audienceBonusPoints'] ?? 0.25))), 2),
        'timerSeconds' => max(30, min(1800, (int) ($data['timerSeconds'] ?? 180))),
        'timerStartedAt' => !empty($data['timerStartedAt']) ? (string) $data['timerStartedAt'] : null,
        'completedColumnIds' => $completed,
        'teacherScoresByColumn' => $teacherScoresByColumn,
    ];
}

function discSanitizeConnections(mixed $raw): array
{
    if (!is_array($raw)) {
        return [];
    }
    $out = [];
    $seenPairs = [];
    foreach ($raw as $item) {
        if (!is_array($item)) {
            continue;
        }
        $fromId = preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string) ($item['fromPostId'] ?? '')));
        $toId = preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string) ($item['toPostId'] ?? '')));
        if ($fromId === '' || $toId === '' || $fromId === $toId) {
            continue;
        }
        $pairKey = $fromId . '->' . $toId;
        if (isset($seenPairs[$pairKey])) {
            continue;
        }
        $seenPairs[$pairKey] = true;
        $id = preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string) ($item['id'] ?? '')));
        if ($id === '') {
            $id = 'conn_' . substr(hash('sha256', $pairKey), 0, 10);
        }
        $label = mb_substr(trim((string) ($item['label'] ?? '')), 0, 60);
        $out[] = [
            'id' => $id,
            'fromPostId' => $fromId,
            'toPostId' => $toId,
            'label' => $label,
        ];
        if (count($out) >= 150) {
            break;
        }
    }
    return $out;
}

function discResolveOwnerId(?array $auth): string
{
    if ($auth === null) {
        return 'PUBLIC_ANON';
    }
    if (($auth['role'] ?? 'DEMO') !== 'OFFICIAL') {
        return 'SYSTEM_DEMO';
    }
    return (string) ($auth['instructorId'] ?? 'SYSTEM_DEMO');
}

function discGetHostKey(array $body = []): string
{
    $candidates = [
        $_SERVER['HTTP_X_DISCUSSION_HOST_KEY'] ?? null,
        $_GET['hostKey'] ?? null,
        $body['hostKey'] ?? null,
    ];
    foreach ($candidates as $c) {
        if (is_string($c) && trim($c) !== '') {
            return trim($c);
        }
    }
    return '';
}

function discCanManageBoard(array $boardRow, ?array $auth, string $hostKey): bool
{
    if ($auth !== null) {
        $instId = (string) ($auth['instructorId'] ?? '');
        if ($instId === 'MASTER_ADMIN') {
            return true;
        }
        $resolvedOwner = discResolveOwnerId($auth);
        $boardOwner = (string) ($boardRow['owner_id'] ?? '');
        if ($boardOwner !== '' && $boardOwner !== 'PUBLIC_ANON' && $boardOwner === $resolvedOwner) {
            return true;
        }
    }
    $hash = (string) ($boardRow['host_key_hash'] ?? '');
    if ($hostKey !== '' && $hash !== '') {
        return hash_equals($hash, hash('sha256', $hostKey));
    }
    return false;
}

function discGeneratePin(PDO $pdo): string
{
    for ($attempt = 0; $attempt < 20; $attempt++) {
        $pin = (string) random_int(100000, 999999);
        $stmt = $pdo->prepare('SELECT 1 FROM discussion_boards WHERE board_pin = :pin LIMIT 1');
        $stmt->execute([':pin' => $pin]);
        if (!$stmt->fetchColumn()) {
            return $pin;
        }
    }
    return (string) random_int(100000, 999999);
}

function discFormatBoardPayload(PDO $pdo, array $boardRow, bool $isHostView): array
{
    $boardId = (string) $boardRow['id'];
    $hideAuthors = ((int) ($boardRow['hide_authors'] ?? 0)) === 1;
    $columns = discSanitizeColumns(discDecodeJsonArray($boardRow['columns_json'] ?? null, []));
    $connections = discSanitizeConnections(discDecodeJsonArray($boardRow['connections_json'] ?? null, []));
    $pitchState = discSanitizePitchState(discDecodeJsonArray($boardRow['pitch_state_json'] ?? null, []));

    // Load live pitch votes & internal contributions
    $pvStmt = $pdo->prepare(
        'SELECT * FROM discussion_pitch_votes WHERE board_id = :bid ORDER BY created_at DESC LIMIT 1200'
    );
    $pvStmt->execute([':bid' => $boardId]);
    $pvRows = $pvStmt->fetchAll();

    $voteCountByCol = [];
    $questionsByCol = [];
    $pitchVotesFormatted = [];
    $isRevealed = ($pitchState['phase'] ?? 'IDLE') === 'REVEALED';

    foreach ($pvRows as $vr) {
        $colId = (string) ($vr['column_id'] ?? '');
        if ($colId === '') {
            continue;
        }
        $voteCountByCol[$colId] = ($voteCountByCol[$colId] ?? 0) + 1;
        $qText = trim((string) ($vr['question_text'] ?? ''));
        if ($qText !== '') {
            $rawVoter = (string) ($vr['voter_name'] ?: 'Sinh viên');
            $questionsByCol[$colId][] = [
                'id' => (string) $vr['id'],
                'columnId' => $colId,
                'voterName' => (!$isHostView && $hideAuthors) ? 'Sinh viên lớp' : $rawVoter,
                'voterCode' => $isHostView ? (string) ($vr['voter_code'] ?? '') : '',
                'questionText' => $qText,
                'createdAt' => (string) ($vr['created_at'] ?? ''),
            ];
        }
        if ($isHostView || $isRevealed) {
            $pitchVotesFormatted[] = [
                'id' => (string) $vr['id'],
                'columnId' => $colId,
                'voterCode' => $isHostView ? (string) ($vr['voter_code'] ?? '') : '',
                'voterName' => $isHostView ? (string) ($vr['voter_name'] ?? '') : 'Sinh viên',
                'scores' => discDecodeJsonArray($vr['scores_json'] ?? null, []),
                'questionText' => $qText,
                'createdAt' => (string) ($vr['created_at'] ?? ''),
            ];
        }
    }

    $pitchContribsFormatted = [];
    if ($isHostView) {
        $pcStmt = $pdo->prepare(
            'SELECT * FROM discussion_pitch_contributions WHERE board_id = :bid ORDER BY created_at DESC LIMIT 600'
        );
        $pcStmt->execute([':bid' => $boardId]);
        foreach ($pcStmt->fetchAll() as $cr) {
            $pitchContribsFormatted[] = [
                'id' => (string) $cr['id'],
                'columnId' => (string) ($cr['column_id'] ?? ''),
                'raterCode' => (string) ($cr['rater_code'] ?? ''),
                'allocations' => discDecodeJsonArray($cr['allocations_json'] ?? null, []),
                'note' => (string) ($cr['note'] ?? ''),
                'createdAt' => (string) ($cr['created_at'] ?? ''),
            ];
        }
    }

    if (!$isHostView && !$isRevealed) {
        // Prevent anchoring bias before the instructor reveals scores
        $pitchState['teacherScoresByColumn'] = [];
    }

    if ($isHostView) {
        $pStmt = $pdo->prepare(
            'SELECT * FROM discussion_posts
             WHERE board_id = :bid
             ORDER BY is_pinned DESC, sort_order ASC, created_at DESC
             LIMIT 400'
        );
        $pStmt->execute([':bid' => $boardId]);
    } else {
        $pStmt = $pdo->prepare(
            "SELECT * FROM discussion_posts
             WHERE board_id = :bid AND approval_status = 'APPROVED'
             ORDER BY is_pinned DESC, sort_order ASC, created_at DESC
             LIMIT 400"
        );
        $pStmt->execute([':bid' => $boardId]);
    }
    $postRows = $pStmt->fetchAll();

    $cStmt = $pdo->prepare(
        'SELECT * FROM discussion_comments
         WHERE board_id = :bid
         ORDER BY created_at ASC
         LIMIT 1200'
    );
    $cStmt->execute([':bid' => $boardId]);
    $commentRows = $cStmt->fetchAll();

    $commentsByPost = [];
    foreach ($commentRows as $cr) {
        $pid = (string) $cr['post_id'];
        $isCommentHost = ((int) ($cr['is_host'] ?? 0)) === 1;
        $rawAuthor = (string) ($cr['author_name'] ?: 'Sinh viên');
        $groupName = (string) ($cr['group_name'] ?? '');
        $maskedAuthor = $rawAuthor;
        if (!$isHostView && $hideAuthors && !$isCommentHost) {
            $maskedAuthor = $groupName !== '' ? ('Thành viên ' . $groupName) : 'Sinh viên ẩn danh';
        }
        $commentsByPost[$pid][] = [
            'id' => (string) $cr['id'],
            'postId' => $pid,
            'authorName' => $maskedAuthor,
            'studentCode' => $isHostView ? (string) ($cr['student_code'] ?? '') : '',
            'groupName' => $groupName,
            'authorHash' => discDeviceShortHash((string) ($cr['device_token'] ?? '')),
            'isHost' => $isCommentHost,
            'content' => (string) ($cr['content'] ?? ''),
            'createdAt' => (string) ($cr['created_at'] ?? ''),
        ];
    }

    $posts = [];
    $pendingCount = 0;
    foreach ($postRows as $pr) {
        $status = (string) ($pr['approval_status'] ?? 'APPROVED');
        if ($status === 'PENDING') {
            $pendingCount++;
        }
        $pid = (string) $pr['id'];
        $likesRaw = discDecodeJsonArray($pr['likes_json'] ?? null, []);
        $likeHashes = [];
        $seenHash = [];
        foreach ($likesRaw as $tok) {
            if (!is_string($tok) || $tok === '') {
                continue;
            }
            $h = discDeviceShortHash($tok);
            if ($h !== '' && !isset($seenHash[$h])) {
                $seenHash[$h] = true;
                $likeHashes[] = $h;
            }
        }

        $rawAuthor = (string) ($pr['author_name'] ?: 'Sinh viên');
        $groupName = (string) ($pr['group_name'] ?? '');
        $displayAuthor = (!$isHostView && $hideAuthors)
            ? ($groupName !== '' ? ('Thành viên ' . $groupName) : 'Sinh viên ẩn danh')
            : $rawAuthor;

        $posts[] = [
            'id' => $pid,
            'boardId' => $boardId,
            'columnId' => (string) ($pr['column_id'] ?? ''),
            'authorName' => $displayAuthor,
            'studentCode' => $isHostView ? (string) ($pr['student_code'] ?? '') : '',
            'groupName' => $groupName,
            'authorHash' => discDeviceShortHash((string) ($pr['device_token'] ?? '')),
            'title' => (string) ($pr['title'] ?? ''),
            'content' => (string) ($pr['content'] ?? ''),
            'cardColor' => discSanitizeCardColor($pr['card_color'] ?? 'white'),
            'mediaKind' => discSanitizeMediaKind($pr['media_kind'] ?? 'NONE'),
            'mediaImage' => $pr['media_image'] !== null ? (string) $pr['media_image'] : null,
            'linkUrl' => $pr['link_url'] !== null ? (string) $pr['link_url'] : null,
            'linkLabel' => (string) ($pr['link_label'] ?? ''),
            'posX' => round((float) ($pr['pos_x'] ?? 80), 1),
            'posY' => round((float) ($pr['pos_y'] ?? 80), 1),
            'isPinned' => ((int) ($pr['is_pinned'] ?? 0)) === 1,
            'approvalStatus' => $status,
            'teacherScore' => $pr['teacher_score'] !== null ? (float) $pr['teacher_score'] : null,
            'teacherStars' => (int) ($pr['teacher_stars'] ?? 0),
            'teacherFeedback' => $pr['teacher_feedback'] !== null ? (string) $pr['teacher_feedback'] : '',
            'likeCount' => count($likeHashes),
            'likeHashes' => $likeHashes,
            'comments' => $commentsByPost[$pid] ?? [],
            'createdAt' => (string) ($pr['created_at'] ?? ''),
            'updatedAt' => (string) ($pr['updated_at'] ?? ''),
        ];
    }

    return [
        'ok' => true,
        'isHostView' => $isHostView,
        'board' => [
            'id' => $boardId,
            'ownerId' => (string) ($boardRow['owner_id'] ?? 'PUBLIC_ANON'),
            'classId' => $boardRow['class_id'] !== null ? (string) $boardRow['class_id'] : '',
            'title' => (string) ($boardRow['title'] ?? ''),
            'description' => (string) ($boardRow['description'] ?? ''),
            'boardPin' => (string) ($boardRow['board_pin'] ?? ''),
            'layoutMode' => discSanitizeLayoutMode($boardRow['layout_mode'] ?? 'SHELF'),
            'wallpaperId' => discSanitizeWallpaperId($boardRow['wallpaper_id'] ?? 'cork-warm'),
            'columns' => $columns,
            'connections' => $connections,
            'pitchState' => $pitchState,
            'pitchVoteCounts' => $voteCountByCol,
            'pitchQuestionsByColumn' => $questionsByCol,
            'isLocked' => ((int) ($boardRow['is_locked'] ?? 0)) === 1,
            'requireApproval' => ((int) ($boardRow['require_approval'] ?? 0)) === 1,
            'hideAuthors' => $hideAuthors,
            'requireStudentCode' => ((int) ($boardRow['require_student_code'] ?? 0)) === 1,
            'allowComments' => ((int) ($boardRow['allow_comments'] ?? 1)) === 1,
            'allowReactions' => ((int) ($boardRow['allow_reactions'] ?? 1)) === 1,
            'stateVersion' => (int) ($boardRow['state_version'] ?? 1),
            'status' => (string) ($boardRow['status'] ?? 'ACTIVE'),
            'pendingCount' => $pendingCount,
            'createdAt' => (string) ($boardRow['created_at'] ?? ''),
            'updatedAt' => (string) ($boardRow['updated_at'] ?? ''),
        ],
        'posts' => $posts,
        'pitchVotes' => $pitchVotesFormatted,
        'pitchContributions' => $pitchContribsFormatted,
    ];
}

function discBumpAndRefreshCache(PDO $pdo, string $boardId): array
{
    $now = nowIso();
    $pdo->prepare(
        'UPDATE discussion_boards
         SET state_version = state_version + 1, updated_at = :uat
         WHERE id = :id'
    )->execute([':uat' => $now, ':id' => $boardId]);

    $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $boardId]);
    $row = $stmt->fetch();
    if (!$row) {
        return [];
    }

    $publicPayload = discFormatBoardPayload($pdo, $row, false);
    $pin = (string) ($row['board_pin'] ?? '');
    if ($pin !== '') {
        writeVersionedSnapshot(
            discCachePath($pin),
            (int) ($row['state_version'] ?? 1),
            (string) json_encode($publicPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
    }
    return $row;
}

// Guard so tests/php_smoke.php can safely require_once helper functions without executing HTTP routing
if (PHP_SAPI === 'cli' && realpath((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) !== __FILE__) {
    return;
}

// Ultra-fast 2-file versioned cache path before DB connection for student/projector polling
if (($_GET['action'] ?? '') === 'live_board') {
    applyCorsHeaders();
    $pin = preg_replace('/[^a-zA-Z0-9]/', '', strtoupper((string) ($_GET['pin'] ?? '')));
    $sinceVersion = isset($_GET['sinceVersion']) ? (int) $_GET['sinceVersion'] : 0;
    if ($pin !== '') {
        $cacheFile = discCachePath($pin);
        $curVersion = readVersionedSnapshotVersion($cacheFile);
        if ($sinceVersion > 0 && $curVersion > 0 && $curVersion === $sinceVersion && is_file($cacheFile)) {
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store, no-cache, must-revalidate');
            echo json_encode([
                'ok' => true,
                'unchanged' => true,
                'stateVersion' => $curVersion,
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        if ($curVersion > 0 && is_file($cacheFile) && @filesize($cacheFile) > 2) {
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store, no-cache, must-revalidate');
            @readfile($cacheFile);
            exit;
        }
    }
}

applyCorsHeaders();

try {
    $pdo = getDb();
    $driver = getDbDriver();
    ensureDiscussionSchema($pdo, $driver);

    $action = (string) ($_GET['action'] ?? '');
    $method = (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET');
    $body = $method === 'GET' ? [] : readJsonBody();
    $optionalAuth = verifyAdminTokenPayload(extractBearerToken());
    $hostKey = discGetHostKey($body);

    // ---------------------------------------------------------
    // 1. PUBLIC LIVE BOARD (DB fallback when cache cold)
    // ---------------------------------------------------------
    if ($action === 'live_board') {
        $pin = preg_replace('/[^a-zA-Z0-9]/', '', strtoupper((string) ($_GET['pin'] ?? '')));
        if ($pin === '') {
            jsonError('Vui lòng nhập mã PIN bảng thảo luận.', 400);
        }
        $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE UPPER(board_pin) = :pin LIMIT 1');
        $stmt->execute([':pin' => $pin]);
        $row = $stmt->fetch();
        if (!$row) {
            jsonError('Không tìm thấy bảng thảo luận với mã PIN này.', 404);
        }
        $payload = discFormatBoardPayload($pdo, $row, false);
        writeVersionedSnapshot(
            discCachePath((string) $row['board_pin']),
            (int) ($payload['board']['stateVersion'] ?? 1),
            (string) json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
        $sinceVersion = isset($_GET['sinceVersion']) ? (int) $_GET['sinceVersion'] : 0;
        $curVersion = (int) ($payload['board']['stateVersion'] ?? 0);
        if ($sinceVersion > 0 && $curVersion === $sinceVersion) {
            jsonResponse(['ok' => true, 'unchanged' => true, 'stateVersion' => $curVersion]);
        }
        jsonResponse($payload);
    }

    // ---------------------------------------------------------
    // 2. LOOKUP PIN
    // ---------------------------------------------------------
    if ($action === 'lookup_pin') {
        $pin = preg_replace('/[^a-zA-Z0-9]/', '', strtoupper((string) ($_GET['pin'] ?? '')));
        if ($pin === '') {
            jsonError('Vui lòng nhập mã PIN bảng thảo luận.', 400);
        }
        $stmt = $pdo->prepare('SELECT id, title, description, board_pin, layout_mode, is_locked FROM discussion_boards WHERE UPPER(board_pin) = :pin LIMIT 1');
        $stmt->execute([':pin' => $pin]);
        $row = $stmt->fetch();
        if (!$row) {
            jsonError('Mã PIN bảng thảo luận không tồn tại.', 404);
        }
        jsonResponse([
            'ok' => true,
            'board' => [
                'id' => (string) $row['id'],
                'title' => (string) $row['title'],
                'description' => (string) ($row['description'] ?? ''),
                'boardPin' => (string) $row['board_pin'],
                'layoutMode' => discSanitizeLayoutMode($row['layout_mode']),
                'isLocked' => ((int) ($row['is_locked'] ?? 0)) === 1,
            ],
        ]);
    }

    // ---------------------------------------------------------
    // 3. LIST BOARDS (Instructor + Local HostKeys)
    // ---------------------------------------------------------
    if ($action === 'list_boards') {
        $hostKeysMap = is_array($body['hostKeys'] ?? null) ? $body['hostKeys'] : [];
        $rowsById = [];

        if ($optionalAuth !== null) {
            $ownerId = discResolveOwnerId($optionalAuth);
            $stmt = $pdo->prepare(
                'SELECT b.*,
                        (SELECT COUNT(*) FROM discussion_posts dp WHERE dp.board_id = b.id AND dp.approval_status = \'APPROVED\') AS post_count,
                        (SELECT COUNT(*) FROM discussion_posts dp2 WHERE dp2.board_id = b.id AND dp2.approval_status = \'PENDING\') AS pending_count
                 FROM discussion_boards b
                 WHERE b.owner_id = :owner
                 ORDER BY b.updated_at DESC
                 LIMIT 60'
            );
            $stmt->execute([':owner' => $ownerId]);
            foreach ($stmt->fetchAll() as $r) {
                $rowsById[(string) $r['id']] = $r;
            }
        }

        if (count($hostKeysMap) > 0) {
            $keyIds = array_slice(array_keys($hostKeysMap), 0, 40);
            $placeholders = implode(',', array_fill(0, count($keyIds), '?'));
            $kStmt = $pdo->prepare(
                "SELECT b.*,
                        (SELECT COUNT(*) FROM discussion_posts dp WHERE dp.board_id = b.id AND dp.approval_status = 'APPROVED') AS post_count,
                        (SELECT COUNT(*) FROM discussion_posts dp2 WHERE dp2.board_id = b.id AND dp2.approval_status = 'PENDING') AS pending_count
                 FROM discussion_boards b
                 WHERE b.id IN ($placeholders)"
            );
            $kStmt->execute($keyIds);
            foreach ($kStmt->fetchAll() as $r) {
                $bid = (string) $r['id'];
                if (isset($rowsById[$bid])) {
                    continue;
                }
                $candidateKey = is_string($hostKeysMap[$bid] ?? null) ? trim($hostKeysMap[$bid]) : '';
                if (discCanManageBoard($r, $optionalAuth, $candidateKey)) {
                    $rowsById[$bid] = $r;
                }
            }
        }

        $boards = array_values($rowsById);
        usort($boards, static fn (array $a, array $b): int => strcmp((string) ($b['updated_at'] ?? ''), (string) ($a['updated_at'] ?? '')));

        $formatted = array_map(static function (array $r): array {
            return [
                'id' => (string) $r['id'],
                'classId' => $r['class_id'] !== null ? (string) $r['class_id'] : '',
                'title' => (string) $r['title'],
                'description' => (string) ($r['description'] ?? ''),
                'boardPin' => (string) $r['board_pin'],
                'layoutMode' => discSanitizeLayoutMode($r['layout_mode'] ?? 'SHELF'),
                'wallpaperId' => discSanitizeWallpaperId($r['wallpaper_id'] ?? 'cork-warm'),
                'isLocked' => ((int) ($r['is_locked'] ?? 0)) === 1,
                'requireApproval' => ((int) ($r['require_approval'] ?? 0)) === 1,
                'hideAuthors' => ((int) ($r['hide_authors'] ?? 0)) === 1,
                'postCount' => (int) ($r['post_count'] ?? 0),
                'pendingCount' => (int) ($r['pending_count'] ?? 0),
                'createdAt' => (string) ($r['created_at'] ?? ''),
                'updatedAt' => (string) ($r['updated_at'] ?? ''),
            ];
        }, $boards);

        jsonResponse(['ok' => true, 'boards' => $formatted]);
    }

    // ---------------------------------------------------------
    // 4. HOST VIEW (Full unmasked authors, studentCodes & pending posts)
    // ---------------------------------------------------------
    if ($action === 'host_board') {
        $boardId = trim((string) ($_GET['id'] ?? $body['id'] ?? ''));
        $pin = preg_replace('/[^a-zA-Z0-9]/', '', strtoupper((string) ($_GET['pin'] ?? $body['pin'] ?? '')));

        if ($boardId !== '') {
            $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => $boardId]);
        } elseif ($pin !== '') {
            $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE UPPER(board_pin) = :pin LIMIT 1');
            $stmt->execute([':pin' => $pin]);
        } else {
            jsonError('Thiếu ID hoặc mã PIN bảng thảo luận.', 400);
        }

        $row = $stmt->fetch();
        if (!$row) {
            jsonError('Không tìm thấy bảng thảo luận.', 404);
        }
        if (!discCanManageBoard($row, $optionalAuth, $hostKey)) {
            jsonError('Bạn không có quyền quản trị bảng thảo luận này.', 403);
        }

        $sinceVersion = isset($_GET['sinceVersion']) ? (int) $_GET['sinceVersion'] : 0;
        $curVersion = (int) ($row['state_version'] ?? 1);
        if ($sinceVersion > 0 && $curVersion === $sinceVersion) {
            jsonResponse(['ok' => true, 'unchanged' => true, 'stateVersion' => $curVersion]);
        }

        jsonResponse(discFormatBoardPayload($pdo, $row, true));
    }

    // ---------------------------------------------------------
    // 5. CREATE BOARD
    // ---------------------------------------------------------
    if ($action === 'create_board' && $method === 'POST') {
        enforceLoadGuardForFeature('CREATE_DISCUSSION');
        $title = mb_substr(trim((string) ($body['title'] ?? '')), 0, 200);
        if ($title === '') {
            jsonError('Vui lòng nhập tiêu đề bảng thảo luận.', 400);
        }
        $description = mb_substr(trim((string) ($body['description'] ?? '')), 0, 2000);
        $classId = trim((string) ($body['classId'] ?? ''));
        $layoutMode = discSanitizeLayoutMode($body['layoutMode'] ?? 'SHELF');
        $wallpaperId = discSanitizeWallpaperId($body['wallpaperId'] ?? 'cork-warm');
        $columns = discSanitizeColumns($body['columns'] ?? null);
        $requireApproval = !empty($body['requireApproval']) ? 1 : 0;
        $hideAuthors = !empty($body['hideAuthors']) ? 1 : 0;
        $requireStudentCode = !empty($body['requireStudentCode']) ? 1 : 0;
        $allowComments = ($body['allowComments'] ?? true) !== false ? 1 : 0;
        $allowReactions = ($body['allowReactions'] ?? true) !== false ? 1 : 0;

        $boardId = generateId('disc');
        $pin = discGeneratePin($pdo);
        $rawHostKey = bin2hex(random_bytes(16));
        $hostKeyHash = hash('sha256', $rawHostKey);
        $ownerId = discResolveOwnerId($optionalAuth);
        $now = nowIso();

        $pdo->prepare(
            'INSERT INTO discussion_boards (
                id, owner_id, host_key_hash, class_id, title, description, board_pin,
                layout_mode, wallpaper_id, columns_json, connections_json,
                is_locked, require_approval, hide_authors, require_student_code,
                allow_comments, allow_reactions, state_version, status, created_at, updated_at
             ) VALUES (
                :id, :owner, :hkh, :cid, :title, :desc, :pin,
                :lm, :wp, :cols, :conns,
                0, :req_app, :hide_auth, :req_sc,
                :allow_cmt, :allow_rx, 1, \'ACTIVE\', :cat, :uat
             )'
        )->execute([
            ':id' => $boardId,
            ':owner' => $ownerId,
            ':hkh' => $hostKeyHash,
            ':cid' => $classId !== '' ? $classId : null,
            ':title' => $title,
            ':desc' => $description,
            ':pin' => $pin,
            ':lm' => $layoutMode,
            ':wp' => $wallpaperId,
            ':cols' => json_encode($columns, JSON_UNESCAPED_UNICODE),
            ':conns' => '[]',
            ':req_app' => $requireApproval,
            ':hide_auth' => $hideAuthors,
            ':req_sc' => $requireStudentCode,
            ':allow_cmt' => $allowComments,
            ':allow_rx' => $allowReactions,
            ':cat' => $now,
            ':uat' => $now,
        ]);

        $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $boardId]);
        $row = $stmt->fetch();
        $publicPayload = discFormatBoardPayload($pdo, $row, false);
        writeVersionedSnapshot(
            discCachePath($pin),
            (int) ($publicPayload['board']['stateVersion'] ?? 1),
            (string) json_encode($publicPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
        $hostPayload = discFormatBoardPayload($pdo, $row, true);
        $hostPayload['hostKey'] = $rawHostKey;
        jsonResponse($hostPayload);
    }

    // ---------------------------------------------------------
    // 6. UPDATE BOARD (Host only)
    // ---------------------------------------------------------
    if ($action === 'update_board' && $method === 'POST') {
        $boardId = trim((string) ($body['id'] ?? $body['boardId'] ?? ''));
        if ($boardId === '') {
            jsonError('Thiếu ID bảng thảo luận.', 400);
        }
        $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $boardId]);
        $row = $stmt->fetch();
        if (!$row) {
            jsonError('Không tìm thấy bảng thảo luận.', 404);
        }
        if (!discCanManageBoard($row, $optionalAuth, $hostKey)) {
            jsonError('Bạn không có quyền chỉnh sửa cấu hình bảng này.', 403);
        }

        $title = isset($body['title']) ? mb_substr(trim((string) $body['title']), 0, 200) : (string) $row['title'];
        if ($title === '') {
            $title = (string) $row['title'];
        }
        $description = isset($body['description'])
            ? mb_substr(trim((string) $body['description']), 0, 2000)
            : (string) ($row['description'] ?? '');
        $classId = array_key_exists('classId', $body)
            ? trim((string) ($body['classId'] ?? ''))
            : (string) ($row['class_id'] ?? '');
        $layoutMode = isset($body['layoutMode'])
            ? discSanitizeLayoutMode($body['layoutMode'])
            : discSanitizeLayoutMode($row['layout_mode']);
        $wallpaperId = isset($body['wallpaperId'])
            ? discSanitizeWallpaperId($body['wallpaperId'])
            : discSanitizeWallpaperId($row['wallpaper_id']);
        $columns = isset($body['columns'])
            ? discSanitizeColumns($body['columns'])
            : discSanitizeColumns(discDecodeJsonArray($row['columns_json'] ?? null, []));
        $connections = isset($body['connections'])
            ? discSanitizeConnections($body['connections'])
            : discSanitizeConnections(discDecodeJsonArray($row['connections_json'] ?? null, []));

        $isLocked = array_key_exists('isLocked', $body) ? (!empty($body['isLocked']) ? 1 : 0) : (int) $row['is_locked'];
        $requireApproval = array_key_exists('requireApproval', $body) ? (!empty($body['requireApproval']) ? 1 : 0) : (int) $row['require_approval'];
        $hideAuthors = array_key_exists('hideAuthors', $body) ? (!empty($body['hideAuthors']) ? 1 : 0) : (int) $row['hide_authors'];
        $requireStudentCode = array_key_exists('requireStudentCode', $body) ? (!empty($body['requireStudentCode']) ? 1 : 0) : (int) $row['require_student_code'];
        $allowComments = array_key_exists('allowComments', $body) ? (!empty($body['allowComments']) ? 1 : 0) : (int) $row['allow_comments'];
        $allowReactions = array_key_exists('allowReactions', $body) ? (!empty($body['allowReactions']) ? 1 : 0) : (int) $row['allow_reactions'];

        $pdo->prepare(
            'UPDATE discussion_boards
             SET class_id = :cid, title = :title, description = :desc,
                 layout_mode = :lm, wallpaper_id = :wp,
                 columns_json = :cols, connections_json = :conns,
                 is_locked = :locked, require_approval = :req_app,
                 hide_authors = :hide_auth, require_student_code = :req_sc,
                 allow_comments = :allow_cmt, allow_reactions = :allow_rx
             WHERE id = :id'
        )->execute([
            ':cid' => $classId !== '' ? $classId : null,
            ':title' => $title,
            ':desc' => $description,
            ':lm' => $layoutMode,
            ':wp' => $wallpaperId,
            ':cols' => json_encode($columns, JSON_UNESCAPED_UNICODE),
            ':conns' => json_encode($connections, JSON_UNESCAPED_UNICODE),
            ':locked' => $isLocked,
            ':req_app' => $requireApproval,
            ':hide_auth' => $hideAuthors,
            ':req_sc' => $requireStudentCode,
            ':allow_cmt' => $allowComments,
            ':allow_rx' => $allowReactions,
            ':id' => $boardId,
        ]);

        $updatedRow = discBumpAndRefreshCache($pdo, $boardId);
        jsonResponse(discFormatBoardPayload($pdo, $updatedRow, true));
    }

    // ---------------------------------------------------------
    // 7. DELETE BOARD (Host only)
    // ---------------------------------------------------------
    if ($action === 'delete_board' && $method === 'POST') {
        $boardId = trim((string) ($body['id'] ?? $body['boardId'] ?? ''));
        if ($boardId === '') {
            jsonError('Thiếu ID bảng thảo luận.', 400);
        }
        $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $boardId]);
        $row = $stmt->fetch();
        if (!$row) {
            jsonError('Không tìm thấy bảng thảo luận.', 404);
        }
        if (!discCanManageBoard($row, $optionalAuth, $hostKey)) {
            jsonError('Bạn không có quyền xóa bảng thảo luận này.', 403);
        }

        $pin = (string) ($row['board_pin'] ?? '');
        $pdo->prepare('DELETE FROM discussion_pitch_votes WHERE board_id = :id')->execute([':id' => $boardId]);
        $pdo->prepare('DELETE FROM discussion_pitch_contributions WHERE board_id = :id')->execute([':id' => $boardId]);
        $pdo->prepare('DELETE FROM discussion_comments WHERE board_id = :id')->execute([':id' => $boardId]);
        $pdo->prepare('DELETE FROM discussion_posts WHERE board_id = :id')->execute([':id' => $boardId]);
        $pdo->prepare('DELETE FROM discussion_boards WHERE id = :id')->execute([':id' => $boardId]);
        if ($pin !== '') {
            invalidateVersionedSnapshot(discCachePath($pin));
        }
        jsonResponse(['ok' => true]);
    }

    // ---------------------------------------------------------
    // 8. CREATE POST (Student or Host)
    // ---------------------------------------------------------
    if ($action === 'create_post' && $method === 'POST') {
        $boardId = trim((string) ($body['boardId'] ?? ''));
        $pin = preg_replace('/[^a-zA-Z0-9]/', '', strtoupper((string) ($body['boardPin'] ?? '')));
        if ($boardId !== '') {
            $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => $boardId]);
        } else {
            $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE UPPER(board_pin) = :pin LIMIT 1');
            $stmt->execute([':pin' => $pin]);
        }
        $boardRow = $stmt->fetch();
        if (!$boardRow) {
            jsonError('Không tìm thấy bảng thảo luận.', 404);
        }

        $isHost = discCanManageBoard($boardRow, $optionalAuth, $hostKey);
        if (!$isHost && ((int) ($boardRow['is_locked'] ?? 0)) === 1) {
            jsonError('Bảng thảo luận hiện đang khóa, không nhận thêm bài đăng mới.', 403);
        }

        $authorName = mb_substr(trim((string) ($body['authorName'] ?? '')), 0, 100);
        $studentCode = strtoupper(mb_substr(trim((string) ($body['studentCode'] ?? '')), 0, 40));
        $groupName = mb_substr(trim((string) ($body['groupName'] ?? '')), 0, 80);
        $deviceToken = mb_substr(trim((string) ($body['deviceToken'] ?? '')), 0, 120);
        if ($deviceToken === '') {
            $deviceToken = 'anon_' . bin2hex(random_bytes(6));
        }
        if ($authorName === '') {
            $authorName = $isHost ? 'Giảng viên' : 'Sinh viên';
        }
        if (!$isHost && ((int) ($boardRow['require_student_code'] ?? 0)) === 1 && $studentCode === '') {
            jsonError('Bảng này yêu cầu nhập Mã số sinh viên (MSSV) khi đăng ý kiến.', 400);
        }

        $postTitle = mb_substr(trim((string) ($body['title'] ?? '')), 0, 200);
        $content = mb_substr(trim((string) ($body['content'] ?? '')), 0, 6000);
        $cardColor = discSanitizeCardColor($body['cardColor'] ?? 'white');
        $mediaKind = discSanitizeMediaKind($body['mediaKind'] ?? 'NONE');
        $mediaImage = isset($body['mediaImage']) && is_string($body['mediaImage']) ? trim($body['mediaImage']) : '';
        $linkUrl = isset($body['linkUrl']) && is_string($body['linkUrl']) ? trim($body['linkUrl']) : '';
        $linkLabel = mb_substr(trim((string) ($body['linkLabel'] ?? '')), 0, 200);

        if ($mediaImage !== '') {
            if (!isAllowedMediaImageValue($mediaImage, 1600000)) {
                jsonError('Ảnh/bản vẽ đính kèm không hợp lệ hoặc vượt quá giới hạn dung lượng (tối đa ~1.2MB sau nén).', 400);
            }
            $mediaImage = persistBase64ImageToStaticUrl($mediaImage, 'disc', 1600000);
        }
        if ($linkUrl !== '' && !preg_match('#^https?://#i', $linkUrl)) {
            $linkUrl = 'https://' . $linkUrl;
        }
        if ($postTitle === '' && $content === '' && $mediaImage === '' && $linkUrl === '') {
            jsonError('Vui lòng nhập tiêu đề, nội dung hoặc đính kèm ảnh / liên kết.', 400);
        }

        $columns = discSanitizeColumns(discDecodeJsonArray($boardRow['columns_json'] ?? null, []));
        $columnId = trim((string) ($body['columnId'] ?? ''));
        $validColIds = array_column($columns, 'id');
        if ($columnId === '' || !in_array($columnId, $validColIds, true)) {
            $columnId = (string) ($columns[0]['id'] ?? 'col_1');
        }

        $posX = isset($body['posX']) ? max(16.0, min(3200.0, (float) $body['posX'])) : (float) random_int(40, 620);
        $posY = isset($body['posY']) ? max(16.0, min(2400.0, (float) $body['posY'])) : (float) random_int(40, 380);

        $approvalStatus = ($isHost || ((int) ($boardRow['require_approval'] ?? 0)) === 0) ? 'APPROVED' : 'PENDING';
        $postId = generateId('dpost');
        $now = nowIso();

        $pdo->prepare(
            'INSERT INTO discussion_posts (
                id, board_id, column_id, author_name, student_code, group_name, device_token,
                title, content, card_color, media_kind, media_image, link_url, link_label,
                pos_x, pos_y, is_pinned, approval_status, teacher_score, teacher_stars, teacher_feedback,
                likes_json, sort_order, created_at, updated_at
             ) VALUES (
                :id, :bid, :col, :author, :sc, :grp, :dt,
                :title, :content, :color, :mk, :mi, :lu, :ll,
                :px, :py, 0, :app, NULL, 0, NULL,
                \'[]\', 0, :cat, :uat
             )'
        )->execute([
            ':id' => $postId,
            ':bid' => (string) $boardRow['id'],
            ':col' => $columnId,
            ':author' => $authorName,
            ':sc' => $studentCode,
            ':grp' => $groupName,
            ':dt' => $deviceToken,
            ':title' => $postTitle,
            ':content' => $content,
            ':color' => $cardColor,
            ':mk' => $mediaKind,
            ':mi' => $mediaImage !== '' ? $mediaImage : null,
            ':lu' => $linkUrl !== '' ? $linkUrl : null,
            ':ll' => $linkLabel,
            ':px' => $posX,
            ':py' => $posY,
            ':app' => $approvalStatus,
            ':cat' => $now,
            ':uat' => $now,
        ]);

        $updatedBoard = discBumpAndRefreshCache($pdo, (string) $boardRow['id']);
        $payload = discFormatBoardPayload($pdo, $updatedBoard, $isHost);
        $payload['createdPostId'] = $postId;
        $payload['approvalStatus'] = $approvalStatus;
        jsonResponse($payload);
    }

    // ---------------------------------------------------------
    // 9. UPDATE POST (Edit / Approve / Pin / Move Column / Grade)
    // ---------------------------------------------------------
    if ($action === 'update_post' && $method === 'POST') {
        $postId = trim((string) ($body['postId'] ?? $body['id'] ?? ''));
        if ($postId === '') {
            jsonError('Thiếu ID thẻ bài đăng.', 400);
        }
        $pStmt = $pdo->prepare('SELECT * FROM discussion_posts WHERE id = :id LIMIT 1');
        $pStmt->execute([':id' => $postId]);
        $postRow = $pStmt->fetch();
        if (!$postRow) {
            jsonError('Không tìm thấy thẻ bài đăng.', 404);
        }

        $bStmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $bStmt->execute([':id' => $postRow['board_id']]);
        $boardRow = $bStmt->fetch();
        if (!$boardRow) {
            jsonError('Không tìm thấy bảng thảo luận.', 404);
        }

        $isHost = discCanManageBoard($boardRow, $optionalAuth, $hostKey);
        $deviceToken = trim((string) ($body['deviceToken'] ?? ''));
        $isAuthor = $deviceToken !== '' && hash_equals((string) $postRow['device_token'], $deviceToken);

        if (!$isHost && !$isAuthor) {
            jsonError('Bạn không có quyền chỉnh sửa thẻ này.', 403);
        }
        if (!$isHost && ((int) ($boardRow['is_locked'] ?? 0)) === 1) {
            jsonError('Bảng đã khóa, không thể chỉnh sửa thẻ.', 403);
        }

        $newTitle = isset($body['title']) ? mb_substr(trim((string) $body['title']), 0, 200) : (string) $postRow['title'];
        $newContent = isset($body['content']) ? mb_substr(trim((string) $body['content']), 0, 6000) : (string) $postRow['content'];
        $newColor = isset($body['cardColor']) ? discSanitizeCardColor($body['cardColor']) : (string) $postRow['card_color'];
        $newColId = isset($body['columnId']) ? trim((string) $body['columnId']) : (string) $postRow['column_id'];
        $newGroup = isset($body['groupName']) ? mb_substr(trim((string) $body['groupName']), 0, 80) : (string) $postRow['group_name'];

        $newPinned = $isHost && array_key_exists('isPinned', $body)
            ? (!empty($body['isPinned']) ? 1 : 0)
            : (int) $postRow['is_pinned'];
        $newApproval = $isHost && isset($body['approvalStatus']) && in_array($body['approvalStatus'], ['APPROVED', 'PENDING'], true)
            ? (string) $body['approvalStatus']
            : (string) $postRow['approval_status'];

        $newScore = $postRow['teacher_score'] !== null ? (float) $postRow['teacher_score'] : null;
        if ($isHost && array_key_exists('teacherScore', $body)) {
            if ($body['teacherScore'] === null || $body['teacherScore'] === '') {
                $newScore = null;
            } else {
                $newScore = round(max(0.0, min(100.0, (float) $body['teacherScore'])), 2);
            }
        }

        $newStars = (int) ($postRow['teacher_stars'] ?? 0);
        if ($isHost && array_key_exists('teacherStars', $body)) {
            $newStars = max(0, min(5, (int) $body['teacherStars']));
        }

        $newFeedback = $postRow['teacher_feedback'] !== null ? (string) $postRow['teacher_feedback'] : null;
        if ($isHost && array_key_exists('teacherFeedback', $body)) {
            $fb = mb_substr(trim((string) ($body['teacherFeedback'] ?? '')), 0, 1000);
            $newFeedback = $fb !== '' ? $fb : null;
        }

        $now = nowIso();
        $pdo->prepare(
            'UPDATE discussion_posts
             SET column_id = :col, group_name = :grp, title = :title, content = :content,
                 card_color = :color, is_pinned = :pin, approval_status = :app,
                 teacher_score = :score, teacher_stars = :stars, teacher_feedback = :fb,
                 updated_at = :uat
             WHERE id = :id'
        )->execute([
            ':col' => $newColId,
            ':grp' => $newGroup,
            ':title' => $newTitle,
            ':content' => $newContent,
            ':color' => $newColor,
            ':pin' => $newPinned,
            ':app' => $newApproval,
            ':score' => $newScore,
            ':stars' => $newStars,
            ':fb' => $newFeedback,
            ':uat' => $now,
            ':id' => $postId,
        ]);

        $updatedBoard = discBumpAndRefreshCache($pdo, (string) $boardRow['id']);
        jsonResponse(discFormatBoardPayload($pdo, $updatedBoard, $isHost));
    }

    // ---------------------------------------------------------
    // 10. MOVE POST ON 2D CANVAS
    // ---------------------------------------------------------
    if ($action === 'move_post_canvas' && $method === 'POST') {
        $postId = trim((string) ($body['postId'] ?? ''));
        if ($postId === '') {
            jsonError('Thiếu ID thẻ.', 400);
        }
        $pStmt = $pdo->prepare('SELECT * FROM discussion_posts WHERE id = :id LIMIT 1');
        $pStmt->execute([':id' => $postId]);
        $postRow = $pStmt->fetch();
        if (!$postRow) {
            jsonError('Không tìm thấy thẻ.', 404);
        }

        $bStmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $bStmt->execute([':id' => $postRow['board_id']]);
        $boardRow = $bStmt->fetch();
        if (!$boardRow) {
            jsonError('Không tìm thấy bảng.', 404);
        }

        $isHost = discCanManageBoard($boardRow, $optionalAuth, $hostKey);
        if (!$isHost && ((int) ($boardRow['is_locked'] ?? 0)) === 1) {
            jsonError('Bảng đang khóa di chuyển thẻ.', 403);
        }

        $posX = round(max(12.0, min(3600.0, (float) ($body['posX'] ?? $postRow['pos_x']))), 1);
        $posY = round(max(12.0, min(2800.0, (float) ($body['posY'] ?? $postRow['pos_y']))), 1);

        $pdo->prepare('UPDATE discussion_posts SET pos_x = :px, pos_y = :py WHERE id = :id')
            ->execute([':px' => $posX, ':py' => $posY, ':id' => $postId]);

        $updatedBoard = discBumpAndRefreshCache($pdo, (string) $boardRow['id']);
        jsonResponse(discFormatBoardPayload($pdo, $updatedBoard, $isHost));
    }

    // ---------------------------------------------------------
    // 11. CONNECT / DISCONNECT POSTS ON 2D CANVAS
    // ---------------------------------------------------------
    if ($action === 'connect_posts' && $method === 'POST') {
        $boardId = trim((string) ($body['boardId'] ?? ''));
        $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $boardId]);
        $boardRow = $stmt->fetch();
        if (!$boardRow) {
            jsonError('Không tìm thấy bảng thảo luận.', 404);
        }

        $isHost = discCanManageBoard($boardRow, $optionalAuth, $hostKey);
        if (!$isHost && ((int) ($boardRow['is_locked'] ?? 0)) === 1) {
            jsonError('Bảng đang khóa liên kết thẻ.', 403);
        }

        $connections = discSanitizeConnections(discDecodeJsonArray($boardRow['connections_json'] ?? null, []));
        $removeId = trim((string) ($body['removeConnectionId'] ?? ''));

        if ($removeId !== '') {
            $connections = array_values(array_filter(
                $connections,
                static fn (array $c): bool => ($c['id'] ?? '') !== $removeId
            ));
        } else {
            $fromId = preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string) ($body['fromPostId'] ?? '')));
            $toId = preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string) ($body['toPostId'] ?? '')));
            $label = mb_substr(trim((string) ($body['label'] ?? '')), 0, 60);
            if ($fromId === '' || $toId === '' || $fromId === $toId) {
                jsonError('Vui lòng chọn 2 thẻ khác nhau để nối ý tưởng.', 400);
            }
            $connections[] = [
                'id' => generateId('conn'),
                'fromPostId' => $fromId,
                'toPostId' => $toId,
                'label' => $label,
            ];
            $connections = discSanitizeConnections($connections);
        }

        $pdo->prepare('UPDATE discussion_boards SET connections_json = :conns WHERE id = :id')
            ->execute([
                ':conns' => json_encode($connections, JSON_UNESCAPED_UNICODE),
                ':id' => $boardId,
            ]);

        $updatedBoard = discBumpAndRefreshCache($pdo, $boardId);
        jsonResponse(discFormatBoardPayload($pdo, $updatedBoard, $isHost));
    }

    // ---------------------------------------------------------
    // 12. DELETE POST (Author when unlocked, or Host anytime)
    // ---------------------------------------------------------
    if ($action === 'delete_post' && $method === 'POST') {
        $postId = trim((string) ($body['postId'] ?? $body['id'] ?? ''));
        if ($postId === '') {
            jsonError('Thiếu ID thẻ cần xóa.', 400);
        }
        $pStmt = $pdo->prepare('SELECT * FROM discussion_posts WHERE id = :id LIMIT 1');
        $pStmt->execute([':id' => $postId]);
        $postRow = $pStmt->fetch();
        if (!$postRow) {
            jsonError('Thẻ không tồn tại.', 404);
        }

        $bStmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $bStmt->execute([':id' => $postRow['board_id']]);
        $boardRow = $bStmt->fetch();
        if (!$boardRow) {
            jsonError('Bảng không tồn tại.', 404);
        }

        $isHost = discCanManageBoard($boardRow, $optionalAuth, $hostKey);
        $deviceToken = trim((string) ($body['deviceToken'] ?? ''));
        $isAuthor = $deviceToken !== '' && hash_equals((string) $postRow['device_token'], $deviceToken);

        if (!$isHost && !$isAuthor) {
            jsonError('Bạn chỉ có thể xóa thẻ do chính mình tạo.', 403);
        }
        if (!$isHost && ((int) ($boardRow['is_locked'] ?? 0)) === 1) {
            jsonError('Bảng đang khóa, không thể xóa thẻ.', 403);
        }

        $boardId = (string) $boardRow['id'];
        $pdo->prepare('DELETE FROM discussion_comments WHERE post_id = :pid')->execute([':pid' => $postId]);
        $pdo->prepare('DELETE FROM discussion_posts WHERE id = :id')->execute([':id' => $postId]);

        // Clean up any 2D Canvas connectors referencing deleted post
        $connections = discSanitizeConnections(discDecodeJsonArray($boardRow['connections_json'] ?? null, []));
        $filtered = array_values(array_filter(
            $connections,
            static fn (array $c): bool => ($c['fromPostId'] ?? '') !== $postId && ($c['toPostId'] ?? '') !== $postId
        ));
        if (count($filtered) !== count($connections)) {
            $pdo->prepare('UPDATE discussion_boards SET connections_json = :conns WHERE id = :id')
                ->execute([':conns' => json_encode($filtered, JSON_UNESCAPED_UNICODE), ':id' => $boardId]);
        }

        $updatedBoard = discBumpAndRefreshCache($pdo, $boardId);
        jsonResponse(discFormatBoardPayload($pdo, $updatedBoard, $isHost));
    }

    // ---------------------------------------------------------
    // 13. TOGGLE LIKE / UPVOTE
    // ---------------------------------------------------------
    if ($action === 'toggle_like' && $method === 'POST') {
        $postId = trim((string) ($body['postId'] ?? ''));
        $deviceToken = mb_substr(trim((string) ($body['deviceToken'] ?? '')), 0, 120);
        if ($postId === '' || $deviceToken === '') {
            jsonError('Thiếu thông tin bình chọn thẻ.', 400);
        }

        $pStmt = $pdo->prepare('SELECT * FROM discussion_posts WHERE id = :id LIMIT 1');
        $pStmt->execute([':id' => $postId]);
        $postRow = $pStmt->fetch();
        if (!$postRow) {
            jsonError('Không tìm thấy thẻ.', 404);
        }

        $bStmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $bStmt->execute([':id' => $postRow['board_id']]);
        $boardRow = $bStmt->fetch();
        if (!$boardRow) {
            jsonError('Không tìm thấy bảng.', 404);
        }

        $isHost = discCanManageBoard($boardRow, $optionalAuth, $hostKey);
        if (!$isHost && ((int) ($boardRow['is_locked'] ?? 0)) === 1) {
            jsonError('Bảng đang khóa bình chọn.', 403);
        }
        if (((int) ($boardRow['allow_reactions'] ?? 1)) === 0) {
            jsonError('Giảng viên đã tắt tính năng thả tim trên bảng này.', 403);
        }

        $likes = discDecodeJsonArray($postRow['likes_json'] ?? null, []);
        $idx = array_search($deviceToken, $likes, true);
        if ($idx !== false) {
            array_splice($likes, (int) $idx, 1);
        } else {
            $likes[] = $deviceToken;
            if (count($likes) > 1000) {
                $likes = array_slice($likes, -1000);
            }
        }

        $pdo->prepare('UPDATE discussion_posts SET likes_json = :lj WHERE id = :id')
            ->execute([
                ':lj' => json_encode(array_values($likes), JSON_UNESCAPED_UNICODE),
                ':id' => $postId,
            ]);

        $updatedBoard = discBumpAndRefreshCache($pdo, (string) $boardRow['id']);
        jsonResponse(discFormatBoardPayload($pdo, $updatedBoard, $isHost));
    }

    // ---------------------------------------------------------
    // 14. ADD COMMENT
    // ---------------------------------------------------------
    if ($action === 'add_comment' && $method === 'POST') {
        $postId = trim((string) ($body['postId'] ?? ''));
        $content = mb_substr(trim((string) ($body['content'] ?? '')), 0, 1500);
        if ($postId === '' || $content === '') {
            jsonError('Vui lòng nhập nội dung bình luận phản biện.', 400);
        }

        $pStmt = $pdo->prepare('SELECT * FROM discussion_posts WHERE id = :id LIMIT 1');
        $pStmt->execute([':id' => $postId]);
        $postRow = $pStmt->fetch();
        if (!$postRow) {
            jsonError('Không tìm thấy thẻ để bình luận.', 404);
        }

        $bStmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $bStmt->execute([':id' => $postRow['board_id']]);
        $boardRow = $bStmt->fetch();
        if (!$boardRow) {
            jsonError('Không tìm thấy bảng thảo luận.', 404);
        }

        $isHost = discCanManageBoard($boardRow, $optionalAuth, $hostKey);
        if (!$isHost && ((int) ($boardRow['is_locked'] ?? 0)) === 1) {
            jsonError('Bảng đang khóa bình luận.', 403);
        }
        if (!$isHost && ((int) ($boardRow['allow_comments'] ?? 1)) === 0) {
            jsonError('Giảng viên đã tắt bình luận trên bảng này.', 403);
        }

        $authorName = mb_substr(trim((string) ($body['authorName'] ?? '')), 0, 100);
        if ($authorName === '') {
            $authorName = $isHost ? 'Giảng viên' : 'Sinh viên';
        }
        $studentCode = strtoupper(mb_substr(trim((string) ($body['studentCode'] ?? '')), 0, 40));
        $groupName = mb_substr(trim((string) ($body['groupName'] ?? '')), 0, 80);
        $deviceToken = mb_substr(trim((string) ($body['deviceToken'] ?? '')), 0, 120);
        if ($deviceToken === '') {
            $deviceToken = 'anon_' . bin2hex(random_bytes(6));
        }

        $pdo->prepare(
            'INSERT INTO discussion_comments (
                id, board_id, post_id, author_name, student_code, group_name, device_token, is_host, content, created_at
             ) VALUES (
                :id, :bid, :pid, :author, :sc, :grp, :dt, :ih, :content, :cat
             )'
        )->execute([
            ':id' => generateId('dcmt'),
            ':bid' => (string) $boardRow['id'],
            ':pid' => $postId,
            ':author' => $authorName,
            ':sc' => $studentCode,
            ':grp' => $groupName,
            ':dt' => $deviceToken,
            ':ih' => $isHost ? 1 : 0,
            ':content' => $content,
            ':cat' => nowIso(),
        ]);

        $updatedBoard = discBumpAndRefreshCache($pdo, (string) $boardRow['id']);
        jsonResponse(discFormatBoardPayload($pdo, $updatedBoard, $isHost));
    }

    // ---------------------------------------------------------
    // 15. DELETE COMMENT
    // ---------------------------------------------------------
    if ($action === 'delete_comment' && $method === 'POST') {
        $commentId = trim((string) ($body['commentId'] ?? ''));
        if ($commentId === '') {
            jsonError('Thiếu ID bình luận.', 400);
        }
        $cStmt = $pdo->prepare('SELECT * FROM discussion_comments WHERE id = :id LIMIT 1');
        $cStmt->execute([':id' => $commentId]);
        $cRow = $cStmt->fetch();
        if (!$cRow) {
            jsonError('Không tìm thấy bình luận.', 404);
        }

        $bStmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $bStmt->execute([':id' => $cRow['board_id']]);
        $boardRow = $bStmt->fetch();
        if (!$boardRow) {
            jsonError('Không tìm thấy bảng.', 404);
        }

        $isHost = discCanManageBoard($boardRow, $optionalAuth, $hostKey);
        $deviceToken = trim((string) ($body['deviceToken'] ?? ''));
        $isAuthor = $deviceToken !== '' && hash_equals((string) $cRow['device_token'], $deviceToken);

        if (!$isHost && !$isAuthor) {
            jsonError('Bạn không có quyền xóa bình luận này.', 403);
        }

        $pdo->prepare('DELETE FROM discussion_comments WHERE id = :id')->execute([':id' => $commentId]);
        $updatedBoard = discBumpAndRefreshCache($pdo, (string) $boardRow['id']);
        jsonResponse(discFormatBoardPayload($pdo, $updatedBoard, $isHost));
    }

    // ---------------------------------------------------------
    // 16. SAVE COLUMN MEMBERS (Group leader / Student / Host)
    // ---------------------------------------------------------
    if ($action === 'save_column_members' && $method === 'POST') {
        $boardId = trim((string) ($body['boardId'] ?? ''));
        $columnId = trim((string) ($body['columnId'] ?? ''));
        $membersInput = is_array($body['members'] ?? null) ? $body['members'] : [];
        if ($boardId === '' || $columnId === '') {
            jsonError('Thiếu ID bảng hoặc cột nhóm.', 400);
        }
        $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $boardId]);
        $boardRow = $stmt->fetch();
        if (!$boardRow) {
            jsonError('Không tìm thấy bảng thảo luận.', 404);
        }
        $isHost = discCanManageBoard($boardRow, $optionalAuth, $hostKey);
        if (!$isHost && ((int) ($boardRow['is_locked'] ?? 0)) === 1) {
            jsonError('Bảng đang khóa, không thể sửa thành viên nhóm.', 403);
        }

        $columns = discSanitizeColumns(discDecodeJsonArray($boardRow['columns_json'] ?? null, []));
        $foundCol = false;
        foreach ($columns as &$col) {
            if (($col['id'] ?? '') === $columnId) {
                $col['members'] = $membersInput;
                $foundCol = true;
                break;
            }
        }
        unset($col);
        if (!$foundCol) {
            jsonError('Không tìm thấy cột nhóm.', 404);
        }
        $sanitizedCols = discSanitizeColumns($columns);
        $pdo->prepare('UPDATE discussion_boards SET columns_json = :cols WHERE id = :id')
            ->execute([
                ':cols' => json_encode($sanitizedCols, JSON_UNESCAPED_UNICODE),
                ':id' => $boardId,
            ]);
        $updatedBoard = discBumpAndRefreshCache($pdo, $boardId);
        jsonResponse(discFormatBoardPayload($pdo, $updatedBoard, $isHost));
    }

    // ---------------------------------------------------------
    // 17. UPDATE PITCH / PRESENTATION STAGE STATE (Host only)
    // ---------------------------------------------------------
    if ($action === 'update_pitch_state' && $method === 'POST') {
        $boardId = trim((string) ($body['boardId'] ?? $body['id'] ?? ''));
        if ($boardId === '') {
            jsonError('Thiếu ID bảng thảo luận.', 400);
        }
        $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $boardId]);
        $boardRow = $stmt->fetch();
        if (!$boardRow) {
            jsonError('Không tìm thấy bảng thảo luận.', 404);
        }
        if (!discCanManageBoard($boardRow, $optionalAuth, $hostKey)) {
            jsonError('Chỉ Giảng viên / Chủ bảng mới được điều khiển sân khấu thuyết trình.', 403);
        }

        $existingPitch = discSanitizePitchState(discDecodeJsonArray($boardRow['pitch_state_json'] ?? null, []));
        $incoming = is_array($body['pitchState'] ?? null) ? $body['pitchState'] : [];
        $merged = array_merge($existingPitch, $incoming);
        $sanitizedPitch = discSanitizePitchState($merged);

        $pdo->prepare('UPDATE discussion_boards SET pitch_state_json = :ps WHERE id = :id')
            ->execute([
                ':ps' => json_encode($sanitizedPitch, JSON_UNESCAPED_UNICODE),
                ':id' => $boardId,
            ]);
        $updatedBoard = discBumpAndRefreshCache($pdo, $boardId);
        jsonResponse(discFormatBoardPayload($pdo, $updatedBoard, true));
    }

    // ---------------------------------------------------------
    // 18. SUBMIT PITCH PEER VOTE (Student audience)
    // ---------------------------------------------------------
    if ($action === 'submit_pitch_vote' && $method === 'POST') {
        $boardId = trim((string) ($body['boardId'] ?? ''));
        $columnId = trim((string) ($body['columnId'] ?? ''));
        $voterCode = strtoupper(mb_substr(trim((string) ($body['voterCode'] ?? '')), 0, 40));
        $voterName = mb_substr(trim((string) ($body['voterName'] ?? '')), 0, 100);
        $deviceToken = mb_substr(trim((string) ($body['deviceToken'] ?? '')), 0, 120);
        $scores = is_array($body['scores'] ?? null) ? $body['scores'] : [];
        $questionText = mb_substr(trim((string) ($body['questionText'] ?? '')), 0, 800);

        if ($boardId === '' || $columnId === '' || $voterCode === '' || $deviceToken === '') {
            jsonError('Vui lòng nhập đầy đủ MSSV để chấm điểm nhóm đang trình bày.', 400);
        }

        $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $boardId]);
        $boardRow = $stmt->fetch();
        if (!$boardRow) {
            jsonError('Không tìm thấy bảng thảo luận.', 404);
        }

        $cleanScores = [];
        foreach ($scores as $k => $v) {
            if (is_string($k) && is_numeric($v)) {
                $cleanScores[$k] = round(max(0.0, min(10.0, (float) $v)), 2);
            }
        }

        $checkStmt = $pdo->prepare(
            'SELECT id FROM discussion_pitch_votes
             WHERE board_id = :bid AND column_id = :cid AND (device_token = :dt OR UPPER(voter_code) = :vc)
             LIMIT 1'
        );
        $checkStmt->execute([
            ':bid' => $boardId,
            ':cid' => $columnId,
            ':dt' => $deviceToken,
            ':vc' => $voterCode,
        ]);
        $existingId = $checkStmt->fetchColumn();
        $now = nowIso();
        $scoresJson = json_encode($cleanScores, JSON_UNESCAPED_UNICODE);

        if ($existingId) {
            $pdo->prepare(
                'UPDATE discussion_pitch_votes
                 SET voter_code = :vc, voter_name = :vn, scores_json = :sj, question_text = :qt, created_at = :at
                 WHERE id = :id'
            )->execute([
                ':vc' => $voterCode,
                ':vn' => $voterName !== '' ? $voterName : $voterCode,
                ':sj' => $scoresJson,
                ':qt' => $questionText,
                ':at' => $now,
                ':id' => $existingId,
            ]);
        } else {
            $pdo->prepare(
                'INSERT INTO discussion_pitch_votes (
                    id, board_id, column_id, voter_code, voter_name, device_token, scores_json, question_text, created_at
                 ) VALUES (
                    :id, :bid, :cid, :vc, :vn, :dt, :sj, :qt, :at
                 )'
            )->execute([
                ':id' => generateId('dpv'),
                ':bid' => $boardId,
                ':cid' => $columnId,
                ':vc' => $voterCode,
                ':vn' => $voterName !== '' ? $voterName : $voterCode,
                ':dt' => $deviceToken,
                ':sj' => $scoresJson,
                ':qt' => $questionText,
                ':at' => $now,
            ]);
        }

        $isHost = discCanManageBoard($boardRow, $optionalAuth, $hostKey);
        $updatedBoard = discBumpAndRefreshCache($pdo, $boardId);
        jsonResponse(discFormatBoardPayload($pdo, $updatedBoard, $isHost));
    }

    // ---------------------------------------------------------
    // 19. SUBMIT INTERNAL GROUP CONTRIBUTION % (Group members)
    // ---------------------------------------------------------
    if ($action === 'submit_pitch_contrib' && $method === 'POST') {
        $boardId = trim((string) ($body['boardId'] ?? ''));
        $columnId = trim((string) ($body['columnId'] ?? ''));
        $raterCode = strtoupper(mb_substr(trim((string) ($body['raterCode'] ?? '')), 0, 40));
        $deviceToken = mb_substr(trim((string) ($body['deviceToken'] ?? '')), 0, 120);
        $allocations = is_array($body['allocations'] ?? null) ? $body['allocations'] : [];
        $note = mb_substr(trim((string) ($body['note'] ?? '')), 0, 400);

        if ($boardId === '' || $columnId === '' || $raterCode === '' || count($allocations) === 0) {
            jsonError('Vui lòng nhập MSSV và phân bổ đủ 100% tỷ lệ đóng góp.', 400);
        }

        $sum = 0.0;
        $cleanAlloc = [];
        foreach ($allocations as $k => $v) {
            $pct = max(0.0, min(100.0, (float) $v));
            $cleanAlloc[strtoupper(trim((string) $k))] = round($pct, 2);
            $sum += $pct;
        }
        if (abs($sum - 100.0) > 0.5) {
            jsonError('Tổng tỷ lệ % đóng góp nội bộ nhóm phải đúng bằng 100%.', 400);
        }

        $stmt = $pdo->prepare('SELECT * FROM discussion_boards WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $boardId]);
        $boardRow = $stmt->fetch();
        if (!$boardRow) {
            jsonError('Không tìm thấy bảng thảo luận.', 404);
        }

        $checkStmt = $pdo->prepare(
            'SELECT id FROM discussion_pitch_contributions
             WHERE board_id = :bid AND column_id = :cid AND UPPER(rater_code) = :rc
             LIMIT 1'
        );
        $checkStmt->execute([
            ':bid' => $boardId,
            ':cid' => $columnId,
            ':rc' => $raterCode,
        ]);
        $existingId = $checkStmt->fetchColumn();
        $now = nowIso();
        $allocJson = json_encode($cleanAlloc, JSON_UNESCAPED_UNICODE);

        if ($existingId) {
            $pdo->prepare(
                'UPDATE discussion_pitch_contributions
                 SET allocations_json = :aj, note = :nt, created_at = :at
                 WHERE id = :id'
            )->execute([
                ':aj' => $allocJson,
                ':nt' => $note,
                ':at' => $now,
                ':id' => $existingId,
            ]);
        } else {
            $pdo->prepare(
                'INSERT INTO discussion_pitch_contributions (
                    id, board_id, column_id, rater_code, device_token, allocations_json, note, created_at
                 ) VALUES (
                    :id, :bid, :cid, :rc, :dt, :aj, :nt, :at
                 )'
            )->execute([
                ':id' => generateId('dpc'),
                ':bid' => $boardId,
                ':cid' => $columnId,
                ':rc' => $raterCode,
                ':dt' => $deviceToken,
                ':aj' => $allocJson,
                ':nt' => $note,
                ':at' => $now,
            ]);
        }

        $isHost = discCanManageBoard($boardRow, $optionalAuth, $hostKey);
        $updatedBoard = discBumpAndRefreshCache($pdo, $boardId);
        jsonResponse(discFormatBoardPayload($pdo, $updatedBoard, $isHost));
    }

    // ---------------------------------------------------------
    // 20. SAVED PERSONAL RUBRICS PER LOGGED-IN INSTRUCTOR
    // ---------------------------------------------------------
    if ($action === 'list_rubrics') {
        if ($optionalAuth === null) {
            jsonResponse(['ok' => true, 'rubrics' => []]);
        }
        $ownerId = discResolveOwnerId($optionalAuth);
        $stmt = $pdo->prepare(
            'SELECT id, owner_id, title, rubric_json, created_at, updated_at
             FROM discussion_rubrics
             WHERE owner_id = :oid
             ORDER BY updated_at DESC
             LIMIT 50'
        );
        $stmt->execute([':oid' => $ownerId]);
        $rubrics = [];
        foreach ($stmt->fetchAll() as $r) {
            $rubrics[] = [
                'id' => (string) $r['id'],
                'ownerId' => (string) $r['owner_id'],
                'title' => (string) $r['title'],
                'rubric' => discDecodeJsonArray($r['rubric_json'] ?? null, []),
                'createdAt' => (string) ($r['created_at'] ?? ''),
                'updatedAt' => (string) ($r['updated_at'] ?? ''),
            ];
        }
        jsonResponse(['ok' => true, 'rubrics' => $rubrics]);
    }

    if ($action === 'save_rubric' && $method === 'POST') {
        if ($optionalAuth === null) {
            jsonError('Vui lòng đăng nhập tài khoản Giảng viên để lưu bộ Rubric riêng.', 401);
        }
        $ownerId = discResolveOwnerId($optionalAuth);
        $id = trim((string) ($body['id'] ?? ''));
        $title = mb_substr(trim((string) ($body['title'] ?? '')), 0, 180);
        $rubric = is_array($body['rubric'] ?? null) ? $body['rubric'] : [];
        if ($title === '' || count($rubric) === 0) {
            jsonError('Vui lòng nhập tên bộ Rubric và ít nhất 1 tiêu chí.', 400);
        }

        $cleanRubric = [];
        foreach (array_slice($rubric, 0, 12) as $idx => $item) {
            if (!is_array($item)) continue;
            $cid = preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string) ($item['id'] ?? '')));
            if ($cid === '') $cid = 'crit_' . ($idx + 1);
            $cLabel = mb_substr(trim((string) ($item['label'] ?? '')), 0, 120);
            if ($cLabel === '') $cLabel = 'Tiêu chí ' . ($idx + 1);
            $cMax = round(max(0.5, min(10.0, (float) ($item['maxPoints'] ?? 1))), 2);
            $cleanRubric[] = [
                'id' => $cid,
                'label' => $cLabel,
                'maxPoints' => $cMax,
            ];
        }
        if (count($cleanRubric) === 0) {
            jsonError('Danh sách tiêu chí Rubric không hợp lệ.', 400);
        }

        $now = nowIso();
        $rubricJson = json_encode($cleanRubric, JSON_UNESCAPED_UNICODE);
        $updated = false;
        if ($id !== '') {
            $chk = $pdo->prepare('SELECT created_at FROM discussion_rubrics WHERE id = :id AND owner_id = :oid LIMIT 1');
            $chk->execute([':id' => $id, ':oid' => $ownerId]);
            $existingCreated = $chk->fetchColumn();
            if ($existingCreated !== false) {
                $pdo->prepare(
                    'UPDATE discussion_rubrics SET title = :title, rubric_json = :rj, updated_at = :uat WHERE id = :id AND owner_id = :oid'
                )->execute([
                    ':title' => $title,
                    ':rj' => $rubricJson,
                    ':uat' => $now,
                    ':id' => $id,
                    ':oid' => $ownerId,
                ]);
                $createdAt = (string) $existingCreated;
                $updated = true;
            }
        }
        if (!$updated) {
            $id = generateId('drub');
            $createdAt = $now;
            $pdo->prepare(
                'INSERT INTO discussion_rubrics (id, owner_id, title, rubric_json, created_at, updated_at)
                 VALUES (:id, :oid, :title, :rj, :cat, :uat)'
            )->execute([
                ':id' => $id,
                ':oid' => $ownerId,
                ':title' => $title,
                ':rj' => $rubricJson,
                ':cat' => $createdAt,
                ':uat' => $now,
            ]);
        }

        jsonResponse([
            'ok' => true,
            'rubricItem' => [
                'id' => $id,
                'ownerId' => $ownerId,
                'title' => $title,
                'rubric' => $cleanRubric,
                'createdAt' => $createdAt,
                'updatedAt' => $now,
            ],
        ]);
    }

    if ($action === 'delete_rubric' && $method === 'POST') {
        if ($optionalAuth === null) {
            jsonError('Vui lòng đăng nhập để xóa bộ Rubric.', 401);
        }
        $ownerId = discResolveOwnerId($optionalAuth);
        $id = trim((string) ($body['id'] ?? ''));
        if ($id === '') {
            jsonError('Thiếu ID bộ Rubric.', 400);
        }
        $pdo->prepare('DELETE FROM discussion_rubrics WHERE id = :id AND owner_id = :oid')
            ->execute([':id' => $id, ':oid' => $ownerId]);
        jsonResponse(['ok' => true]);
    }

    // ---------------------------------------------------------
    // 21. PUSH DISCUSSION REWARD POINTS TO CLASS POINT LEDGER
    // ---------------------------------------------------------
    if ($action === 'push_to_class_points' && $method === 'POST') {
        if ($optionalAuth === null) {
            jsonError('Vui lòng đăng nhập tài khoản Giảng viên để đồng bộ điểm vào Sổ Điểm Lớp.', 401);
        }
        ensureExamSchema($pdo, $driver);

        $boardId = trim((string) ($body['boardId'] ?? ''));
        $classId = trim((string) ($body['classId'] ?? ''));
        $boardTitle = trim((string) ($body['boardTitle'] ?? 'Thảo luận nhóm'));
        $entries = is_array($body['entries'] ?? null) ? $body['entries'] : [];

        if ($boardId === '' || $classId === '' || count($entries) === 0) {
            jsonError('Vui lòng chọn Lớp học phần và đảm bảo có ít nhất 1 sinh viên đủ MSSV & điểm thưởng.', 400);
        }

        $ownerId = discResolveOwnerId($optionalAuth);
        $pdo->prepare(
            "DELETE FROM class_point_ledger
             WHERE owner_id = :oid AND class_id = :cid AND source_type = 'GROUP_DISCUSSION' AND source_id = :sid"
        )->execute([
            ':oid' => $ownerId,
            ':cid' => $classId,
            ':sid' => $boardId,
        ]);

        $today = substr(nowIso(), 0, 10);
        $now = nowIso();
        $ins = $pdo->prepare(
            'INSERT INTO class_point_ledger (
                id, owner_id, class_id, student_code, student_name,
                source_type, source_id, source_title, point_type,
                delta_points, reason, occurred_date, created_at
             ) VALUES (
                :id, :oid, :cid, :sc, :sn,
                :st, :sid, :title, :pt,
                :dp, :rs, :od, :cr
             )'
        );

        $inserted = 0;
        foreach ($entries as $e) {
            if (!is_array($e)) {
                continue;
            }
            $sc = strtoupper(trim((string) ($e['studentCode'] ?? '')));
            $sn = trim((string) ($e['studentName'] ?? ''));
            $pts = round((float) ($e['points'] ?? 0), 2);
            if ($sc === '' || $pts <= 0) {
                continue;
            }
            $ins->execute([
                ':id' => generateId('cpl'),
                ':oid' => $ownerId,
                ':cid' => $classId,
                ':sc' => $sc,
                ':sn' => $sn !== '' ? $sn : $sc,
                ':st' => 'GROUP_DISCUSSION',
                ':sid' => $boardId,
                ':title' => $boardTitle,
                ':pt' => 'REWARD',
                ':dp' => $pts,
                ':rs' => mb_substr(trim((string) ($e['reason'] ?? 'Đóng góp xuất sắc trên Bảng thảo luận nhóm')), 0, 240),
                ':od' => $today,
                ':cr' => $now,
            ]);
            $inserted++;
        }

        jsonResponse(['ok' => true, 'insertedCount' => $inserted]);
    }

    jsonError('Hành động không hợp lệ trên api/discussion.php.', 400);
} catch (Throwable $e) {
    jsonError('Lỗi máy chủ thảo luận nhóm: ' . $e->getMessage(), 500);
}

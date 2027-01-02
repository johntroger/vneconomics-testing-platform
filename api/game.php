<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - Kahoot-style Live Game Arena API
 * Public endpoints: ?action=poll (file-cached <2ms), ?action=lookup_pin, ?action=join, ?action=player_state, ?action=answer, ?action=use_fifty_fifty, ?action=react, ?action=create
 * Host endpoints (Bearer HMAC or X-Game-Host-Key): ?action=list, ?action=host_view, ?action=next_state, ?action=adjust_timer, ?action=update_music, ?action=toggle_lock, ?action=kick_player, ?action=replay, ?action=get_deck, ?action=delete
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_auth.php';
require_once __DIR__ . '/essay_grader.php';

function gameNowMs(): int
{
    return (int) round(microtime(true) * 1000);
}

function gameCachePath(string $pin): string
{
    $safePin = preg_replace('/[^a-zA-Z0-9_-]/', '', $pin);
    return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_game_' . $safePin . '.json';
}

function gameRxCachePath(string $pin): string
{
    $safePin = preg_replace('/[^a-zA-Z0-9_-]/', '', $pin);
    return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_game_' . $safePin . '_rx.json';
}

function sanitizeGameMusicTheme(mixed $raw): string
{
    $val = strtoupper(trim((string) ($raw ?? '')));
    return in_array($val, ['ENERGETIC', 'TENSE', 'VIET_FOLK'], true) ? $val : 'ENERGETIC';
}

function getOptionalGameAdminAuth(): ?array
{
    return verifyAdminTokenPayload(extractBearerToken());
}

function getGameHostKey(array $body = []): string
{
    $candidates = [
        $_SERVER['HTTP_X_GAME_HOST_KEY'] ?? null,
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

function canManageGame(array $row, ?array $auth, string $hostKey): bool
{
    if ($auth !== null) {
        $instId = (string) ($auth['instructorId'] ?? '');
        if ($instId === 'MASTER_ADMIN') {
            return true;
        }
        $ownerId = (string) ($row['owner_id'] ?? '');
        if ($ownerId !== '' && $ownerId !== 'PUBLIC_ANON' && $ownerId === $instId) {
            return true;
        }
    }
    $hash = (string) ($row['host_key_hash'] ?? '');
    if ($hostKey !== '' && $hash !== '') {
        return hash_equals($hash, hash('sha256', $hostKey));
    }
    return false;
}

function readRecentReactions(string $pin): array
{
    $file = gameRxCachePath($pin);
    if (!is_file($file)) {
        return [];
    }
    $raw = @file_get_contents($file);
    $list = is_string($raw) ? json_decode($raw, true) : null;
    if (!is_array($list)) {
        return [];
    }
    $cutoff = gameNowMs() - 5000;
    return array_values(array_filter($list, static fn (array $r): bool => ((int) ($r['t'] ?? 0)) >= $cutoff));
}

function writeGamePollCache(PDO $pdo, array $sessionRow): void
{
    $pin = (string) ($sessionRow['game_pin'] ?? '');
    if ($pin === '') {
        return;
    }

    $sid = (string) $sessionRow['id'];
    $qIdx = (int) $sessionRow['current_q_index'];

    $pcStmt = $pdo->prepare('SELECT COUNT(*) FROM game_players WHERE session_id = :sid AND is_kicked = 0');
    $pcStmt->execute([':sid' => $sid]);
    $playerCount = (int) $pcStmt->fetchColumn();

    $acStmt = $pdo->prepare('SELECT COUNT(*) FROM game_answers WHERE session_id = :sid AND question_index = :qi');
    $acStmt->execute([':sid' => $sid, ':qi' => $qIdx]);
    $answeredCount = (int) $acStmt->fetchColumn();

    $payload = [
        'ok' => true,
        'id' => $sid,
        's' => (string) $sessionRow['state'],
        'q' => $qIdx,
        'v' => (int) $sessionRow['state_version'],
        'start' => (int) $sessionRow['question_started_at_ms'],
        'end' => (int) $sessionRow['question_ends_at_ms'],
        'pc' => $playerCount,
        'ac' => $answeredCount,
        'lk' => (int) ($sessionRow['is_locked'] ?? 0),
        'pa' => (int) ($sessionRow['is_paused'] ?? 0),
        'rem' => (int) ($sessionRow['paused_remaining_ms'] ?? 0),
    ];

    atomicWriteFile(gameCachePath($pin), (string) json_encode($payload, JSON_UNESCAPED_UNICODE));
}

function normalizeShortGameTextPhp(string $s, bool $caseSensitive = false): string
{
    $clean = preg_replace('/\s+/u', ' ', trim($s)) ?? trim($s);
    $clean = trim($clean, " \t\n\r\0\x0B\"'“”‘’.");
    return $caseSensitive ? $clean : mb_strtolower($clean, 'UTF-8');
}

function sanitizeIncomingGameQuestions(array $rawList, int $defaultTimeSec): array
{
    $validTypes = ['SINGLE_CHOICE', 'MULTI_CHOICE', 'TRUE_FALSE', 'NUMERICAL', 'FILL_IN_BLANK', 'ESSAY'];
    $out = [];
    $slice = array_slice($rawList, 0, 80);

    foreach ($slice as $idx => $q) {
        if (!is_array($q)) {
            continue;
        }
        $type = strtoupper(trim((string) ($q['type'] ?? 'SINGLE_CHOICE')));
        if (!in_array($type, $validTypes, true)) {
            continue;
        }
        $content = mb_substr(trim((string) ($q['content'] ?? '')), 0, 1200, 'UTF-8');
        if ($content === '') {
            continue;
        }

        $rawImg = trim((string) ($q['imageUrl'] ?? ''));
        $imageUrl = '';
        if ($rawImg !== '' && strlen($rawImg) <= 280000 && (
            str_starts_with($rawImg, 'https://') ||
            str_starts_with($rawImg, '/') ||
            str_starts_with($rawImg, 'data:image/')
        )) {
            $imageUrl = $rawImg;
        }

        $explanation = mb_substr(trim((string) ($q['explanation'] ?? '')), 0, 800, 'UTF-8');
        $timeLimitSec = max(5, min(180, (int) ($q['timeLimitSec'] ?? $defaultTimeSec)));

        $item = [
            'id' => trim((string) ($q['id'] ?? '')) !== '' ? mb_substr(trim((string) $q['id']), 0, 64, 'UTF-8') : ('gq_' . ($idx + 1)),
            'sourceQuestionId' => mb_substr(trim((string) ($q['sourceQuestionId'] ?? $q['id'] ?? ('gq_' . ($idx + 1)))), 0, 64, 'UTF-8'),
            'type' => $type,
            'content' => $content,
            'timeLimitSec' => $timeLimitSec,
            'isDoublePoints' => !empty($q['isDoublePoints']),
        ];
        if ($imageUrl !== '') {
            $item['imageUrl'] = $imageUrl;
        }
        if ($explanation !== '') {
            $item['explanation'] = $explanation;
        }

        if ($type === 'SINGLE_CHOICE' || $type === 'MULTI_CHOICE') {
            $rawOpts = is_array($q['options'] ?? null) ? array_slice($q['options'], 0, 6) : [];
            $opts = [];
            foreach ($rawOpts as $oi => $o) {
                if (!is_array($o)) {
                    continue;
                }
                $ot = mb_substr(trim((string) ($o['text'] ?? '')), 0, 300, 'UTF-8');
                if ($ot === '') {
                    continue;
                }
                $oid = trim((string) ($o['id'] ?? '')) !== '' ? mb_substr(trim((string) $o['id']), 0, 48, 'UTF-8') : ('opt_' . ($oi + 1));
                $opts[] = ['id' => $oid, 'text' => $ot];
            }
            if (count($opts) < 2) {
                continue;
            }
            $validIds = array_column($opts, 'id');
            $rawCorrect = is_array($q['correctOptionIds'] ?? null) ? $q['correctOptionIds'] : [];
            $correctIds = array_values(array_filter(array_map('strval', $rawCorrect), static fn (string $cid): bool => in_array($cid, $validIds, true)));
            if (count($correctIds) === 0) {
                $correctIds = [$opts[0]['id']];
            }
            $item['options'] = $opts;
            $item['correctOptionIds'] = $correctIds;
        } elseif ($type === 'TRUE_FALSE') {
            $rawTf = is_array($q['trueFalseItems'] ?? null) ? array_slice($q['trueFalseItems'], 0, 6) : [];
            $tfs = [];
            foreach ($rawTf as $ti => $tf) {
                if (!is_array($tf)) {
                    continue;
                }
                $st = mb_substr(trim((string) ($tf['statement'] ?? '')), 0, 400, 'UTF-8');
                $tid = trim((string) ($tf['id'] ?? '')) !== '' ? mb_substr(trim((string) $tf['id']), 0, 48, 'UTF-8') : ('tf_' . ($ti + 1));
                $tfs[] = [
                    'id' => $tid,
                    'statement' => $st !== '' ? $st : $content,
                    'answer' => !empty($tf['answer']),
                ];
            }
            if (count($tfs) === 0) {
                $tfs[] = ['id' => 'tf_1', 'statement' => $content, 'answer' => true];
            }
            $item['trueFalseItems'] = $tfs;
        } elseif ($type === 'NUMERICAL') {
            $item['numericalUnit'] = mb_substr(trim((string) ($q['numericalUnit'] ?? '')), 0, 40, 'UTF-8');
            $item['expectedValue'] = (float) ($q['expectedValue'] ?? 0.0);
            $item['tolerance'] = max(0.0, (float) ($q['tolerance'] ?? 0.01));
        } elseif ($type === 'FILL_IN_BLANK' || $type === 'ESSAY') {
            $rawAcc = is_array($q['acceptedAnswers'] ?? null) ? $q['acceptedAnswers'] : [];
            $acc = array_values(array_filter(array_map(static fn ($a) => mb_substr(trim((string) $a), 0, 160, 'UTF-8'), $rawAcc)));
            if (count($acc) > 0) {
                $item['acceptedAnswers'] = array_slice($acc, 0, 12);
            }
            if (is_array($q['blankSlots'] ?? null) && count($q['blankSlots']) > 0) {
                $item['blankSlots'] = array_slice($q['blankSlots'], 0, 8);
            }
            if (is_array($q['gradingRubric'] ?? null) && count($q['gradingRubric']) > 0) {
                $item['gradingRubric'] = array_slice($q['gradingRubric'], 0, 10);
            }
            $sample = mb_substr(trim((string) ($q['sampleAnswer'] ?? '')), 0, 400, 'UTF-8');
            if ($sample !== '') {
                $item['sampleAnswer'] = $sample;
            }
        }

        $out[] = $item;
    }

    return $out;
}

function sanitizeQuestionForPlayer(array $q, bool $showQuestionOnPlayer, bool $revealAnswer): array
{
    $type = (string) ($q['type'] ?? 'SINGLE_CHOICE');
    $out = [
        'id' => (string) ($q['id'] ?? ''),
        'sourceQuestionId' => (string) ($q['sourceQuestionId'] ?? $q['id'] ?? ''),
        'type' => $type,
        'timeLimitSec' => (int) ($q['timeLimitSec'] ?? 20),
        'isDoublePoints' => (bool) ($q['isDoublePoints'] ?? false),
        'content' => ($showQuestionOnPlayer || $type === 'TRUE_FALSE' || $type === 'FILL_IN_BLANK') ? (string) ($q['content'] ?? '') : '',
    ];
    if (!empty($q['imageUrl']) && $showQuestionOnPlayer) {
        $out['imageUrl'] = (string) $q['imageUrl'];
    }
    if ($revealAnswer && !empty($q['explanation'])) {
        $out['explanation'] = (string) $q['explanation'];
    }

    if ($type === 'SINGLE_CHOICE' || $type === 'MULTI_CHOICE') {
        $opts = is_array($q['options'] ?? null) ? $q['options'] : [];
        $out['options'] = array_map(static function (array $opt) use ($showQuestionOnPlayer): array {
            return [
                'id' => (string) ($opt['id'] ?? ''),
                'text' => $showQuestionOnPlayer ? (string) ($opt['text'] ?? '') : '',
            ];
        }, $opts);
        if ($revealAnswer) {
            $out['correctOptionIds'] = array_values($q['correctOptionIds'] ?? []);
        }
    } elseif ($type === 'TRUE_FALSE') {
        $items = is_array($q['trueFalseItems'] ?? null) ? $q['trueFalseItems'] : [];
        $out['trueFalseItems'] = array_map(static function (array $item) use ($showQuestionOnPlayer, $revealAnswer, $items): array {
            $row = [
                'id' => (string) ($item['id'] ?? ''),
                'statement' => ($showQuestionOnPlayer || count($items) > 1) ? (string) ($item['statement'] ?? '') : '',
            ];
            if ($revealAnswer) {
                $row['answer'] = (bool) ($item['answer'] ?? false);
            }
            return $row;
        }, $items);
    } elseif ($type === 'NUMERICAL') {
        $out['numericalUnit'] = (string) ($q['numericalUnit'] ?? '');
        if ($revealAnswer) {
            $out['expectedValue'] = $q['expectedValue'] ?? null;
            $out['tolerance'] = (float) ($q['tolerance'] ?? 0.01);
        }
    } elseif ($type === 'FILL_IN_BLANK' || $type === 'ESSAY') {
        if ($revealAnswer) {
            $out['sampleAnswer'] = (string) ($q['sampleAnswer'] ?? '');
            if (!empty($q['acceptedAnswers']) && is_array($q['acceptedAnswers'])) {
                $out['acceptedAnswers'] = array_values($q['acceptedAnswers']);
            }
        }
    }

    return $out;
}

function gradeGameAnswer(array $q, mixed $payload): array
{
    $type = (string) ($q['type'] ?? 'SINGLE_CHOICE');

    if ($type === 'SINGLE_CHOICE') {
        $chosen = is_string($payload) ? trim($payload) : '';
        $correctIds = array_map('strval', $q['correctOptionIds'] ?? []);
        $ok = $chosen !== '' && in_array($chosen, $correctIds, true);
        return ['isCorrect' => $ok, 'earnedRatio' => $ok ? 1.0 : 0.0];
    }

    if ($type === 'MULTI_CHOICE') {
        $selected = is_array($payload) ? array_values(array_unique(array_map('strval', $payload))) : [];
        $correctIds = array_map('strval', $q['correctOptionIds'] ?? []);
        if (count($correctIds) === 0) {
            return ['isCorrect' => false, 'earnedRatio' => 0.0];
        }
        $hasWrong = false;
        $hits = 0;
        foreach ($selected as $sid) {
            if (in_array($sid, $correctIds, true)) {
                $hits++;
            } else {
                $hasWrong = true;
            }
        }
        $isExact = !$hasWrong && $hits === count($correctIds);
        $ratio = $isExact ? 1.0 : max(0.0, ($hits - ($hasWrong ? 1 : 0)) / count($correctIds));
        return ['isCorrect' => $isExact, 'earnedRatio' => round($ratio, 4)];
    }

    if ($type === 'TRUE_FALSE') {
        $map = is_array($payload) ? $payload : [];
        $items = is_array($q['trueFalseItems'] ?? null) ? $q['trueFalseItems'] : [];
        if (count($items) === 0) {
            return ['isCorrect' => false, 'earnedRatio' => 0.0];
        }
        $correctCount = 0;
        foreach ($items as $item) {
            $id = (string) ($item['id'] ?? '');
            $expected = (bool) ($item['answer'] ?? false);
            if (array_key_exists($id, $map) && (bool) $map[$id] === $expected) {
                $correctCount++;
            }
        }
        $isExact = $correctCount === count($items);
        if (count($items) === 4) {
            $weights = [0 => 0.0, 1 => 0.1, 2 => 0.25, 3 => 0.5, 4 => 1.0];
            $ratio = $weights[$correctCount] ?? 0.0;
        } else {
            $ratio = $correctCount / count($items);
        }
        return ['isCorrect' => $isExact, 'earnedRatio' => round($ratio, 4)];
    }

    if ($type === 'NUMERICAL') {
        $raw = is_string($payload) ? trim($payload) : (is_numeric($payload) ? (string) $payload : '');
        $normalized = str_replace([' ', ','], ['', '.'], $raw);
        if ($normalized === '' || !is_numeric($normalized)) {
            return ['isCorrect' => false, 'earnedRatio' => 0.0];
        }
        $val = (float) $normalized;
        $expected = (float) ($q['expectedValue'] ?? 0.0);
        $tol = (float) ($q['tolerance'] ?? 0.01);
        $ok = abs($val - $expected) <= $tol;
        return ['isCorrect' => $ok, 'earnedRatio' => $ok ? 1.0 : 0.0];
    }

    if ($type === 'FILL_IN_BLANK') {
        $raw = is_string($payload) ? trim($payload) : '';
        if ($raw === '') {
            return ['isCorrect' => false, 'earnedRatio' => 0.0];
        }
        $slots = is_array($q['blankSlots'] ?? null) ? $q['blankSlots'] : [];
        if (count($slots) > 1) {
            $parts = preg_split('/[,;|\/]+/u', $raw) ?: [$raw];
            $matched = 0;
            foreach ($slots as $idx => $slot) {
                $studentPart = (string) ($parts[$idx] ?? '');
                $caseFlag = !empty($slot['caseSensitive']);
                $normStudent = normalizeShortGameTextPhp($studentPart, $caseFlag);
                $accepted = is_array($slot['acceptedAnswers'] ?? null) ? $slot['acceptedAnswers'] : [];
                foreach ($accepted as $acc) {
                    if ($normStudent !== '' && $normStudent === normalizeShortGameTextPhp((string) $acc, $caseFlag)) {
                        $matched++;
                        break;
                    }
                }
            }
            $ratio = $matched / count($slots);
            return ['isCorrect' => $matched === count($slots), 'earnedRatio' => round($ratio, 4)];
        }

        $normStudent = normalizeShortGameTextPhp($raw, false);
        $accepted = is_array($q['acceptedAnswers'] ?? null) ? $q['acceptedAnswers'] : [];
        if (count($slots) === 1 && is_array($slots[0]['acceptedAnswers'] ?? null)) {
            $accepted = array_merge($accepted, $slots[0]['acceptedAnswers']);
        }
        if (empty($accepted) && !empty($q['sampleAnswer'])) {
            $accepted = preg_split('/[|;\/]+/u', (string) $q['sampleAnswer']) ?: [(string) $q['sampleAnswer']];
        }
        foreach ($accepted as $acc) {
            $normAcc = normalizeShortGameTextPhp((string) $acc, false);
            if ($normAcc !== '' && $normStudent === $normAcc) {
                return ['isCorrect' => true, 'earnedRatio' => 1.0];
            }
        }
        return ['isCorrect' => false, 'earnedRatio' => 0.0];
    }

    if ($type === 'ESSAY') {
        $raw = is_string($payload) ? trim($payload) : '';
        if ($raw === '') {
            return ['isCorrect' => false, 'earnedRatio' => 0.0];
        }
        $normStudent = normalizeShortGameTextPhp($raw, false);
        $accepted = is_array($q['acceptedAnswers'] ?? null) ? $q['acceptedAnswers'] : [];
        foreach ($accepted as $acc) {
            $normAcc = normalizeShortGameTextPhp((string) $acc, false);
            if ($normAcc !== '' && $normStudent === $normAcc) {
                return ['isCorrect' => true, 'earnedRatio' => 1.0];
            }
        }
        if (!empty($q['gradingRubric']) && is_array($q['gradingRubric'])) {
            $res = gradeMicroEssayRubricPhp([
                'points' => 1.0,
                'gradingRubric' => $q['gradingRubric'],
            ], $raw, [], 1.0);
            $earned = (float) ($res['earnedPoints'] ?? 0.0);
            $max = max(0.0001, (float) ($res['maxPoints'] ?? 1.0));
            $ratio = max(0.0, min(1.0, $earned / $max));
            return ['isCorrect' => $ratio >= 0.999, 'earnedRatio' => round($ratio, 4)];
        }
        if (!empty($q['sampleAnswer'])) {
            $parts = preg_split('/[|;\/]+/u', (string) $q['sampleAnswer']) ?: [(string) $q['sampleAnswer']];
            foreach ($parts as $p) {
                $normP = normalizeShortGameTextPhp((string) $p, false);
                if ($normP !== '' && ($normStudent === $normP || mb_strpos($normStudent, $normP, 0, 'UTF-8') !== false)) {
                    return ['isCorrect' => true, 'earnedRatio' => 1.0];
                }
            }
        }
        return ['isCorrect' => false, 'earnedRatio' => 0.0];
    }

    return ['isCorrect' => false, 'earnedRatio' => 0.0];
}

function getRankedPlayers(PDO $pdo, string $sessionId): array
{
    $stmt = $pdo->prepare(
        'SELECT id, nickname, student_code, team_name, avatar_id, score, prev_rank, streak, correct_count, joined_at
         FROM game_players
         WHERE session_id = :sid AND is_kicked = 0
         ORDER BY score DESC, correct_count DESC, joined_at ASC'
    );
    $stmt->execute([':sid' => $sessionId]);
    $rows = $stmt->fetchAll();
    $ranked = [];
    $rank = 1;
    foreach ($rows as $r) {
        $ranked[] = [
            'id' => (string) $r['id'],
            'nickname' => (string) $r['nickname'],
            'studentCode' => (string) $r['student_code'],
            'teamName' => (string) ($r['team_name'] ?? ''),
            'avatarId' => (string) ($r['avatar_id'] ?? 'fox'),
            'score' => (int) $r['score'],
            'prevRank' => (int) $r['prev_rank'],
            'rank' => $rank++,
            'streak' => (int) $r['streak'],
            'correctCount' => (int) $r['correct_count'],
        ];
    }
    return $ranked;
}

function getTeamStandings(array $rankedPlayers, array $teamNames): array
{
    $buckets = [];
    foreach ($teamNames as $tn) {
        $name = trim((string) $tn);
        if ($name !== '') {
            $buckets[$name] = ['teamName' => $name, 'memberCount' => 0, 'totalScore' => 0, 'avgScore' => 0];
        }
    }
    foreach ($rankedPlayers as $p) {
        $tn = trim((string) ($p['teamName'] ?? ''));
        if ($tn === '') {
            continue;
        }
        if (!isset($buckets[$tn])) {
            $buckets[$tn] = ['teamName' => $tn, 'memberCount' => 0, 'totalScore' => 0, 'avgScore' => 0];
        }
        $buckets[$tn]['memberCount']++;
        $buckets[$tn]['totalScore'] += (int) $p['score'];
    }
    $list = [];
    foreach ($buckets as $b) {
        $b['avgScore'] = $b['memberCount'] > 0 ? (int) round($b['totalScore'] / $b['memberCount']) : 0;
        $list[] = $b;
    }
    usort($list, static fn (array $a, array $b): int => $b['avgScore'] <=> $a['avgScore'] ?: $b['totalScore'] <=> $a['totalScore']);
    $rank = 1;
    foreach ($list as &$item) {
        $item['rank'] = $rank++;
    }
    return $list;
}

function generateUniqueGamePin(PDO $pdo): string
{
    for ($attempt = 0; $attempt < 15; $attempt++) {
        $candidate = (string) random_int(100000, 999999);
        $chk = $pdo->prepare("SELECT id FROM game_sessions WHERE game_pin = :pin AND state <> 'ENDED' LIMIT 1");
        $chk->execute([':pin' => $candidate]);
        if (!$chk->fetch()) {
            return $candidate;
        }
    }
    return (string) random_int(100000, 999999);
}

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    applyCorsHeaders();
    $action = (string) ($_GET['action'] ?? '');

    // Ultra-fast zero-DB poll path
    if ($action === 'poll') {
        $pin = trim((string) ($_GET['pin'] ?? ''));
        if ($pin === '') {
            jsonError('Thiếu mã PIN.', 400);
        }
        $cacheFile = gameCachePath($pin);
        if (is_file($cacheFile)) {
            $raw = @file_get_contents($cacheFile);
            $decoded = is_string($raw) ? json_decode($raw, true) : null;
            if (is_array($decoded) && !empty($decoded['ok'])) {
                $decoded['now'] = gameNowMs();
                $decoded['rx'] = readRecentReactions($pin);
                jsonResponse($decoded);
            }
        }

        // Fallback to DB if cache missing
        $pdo = getDb();
        ensureGameSchema($pdo, getDbDriver());
        $stmt = $pdo->prepare('SELECT * FROM game_sessions WHERE game_pin = :pin ORDER BY created_at DESC LIMIT 1');
        $stmt->execute([':pin' => $pin]);
        $row = $stmt->fetch();
        if (!$row) {
            jsonError('Không tìm thấy phòng game.', 404);
        }
        writeGamePollCache($pdo, $row);
        $raw = @file_get_contents($cacheFile);
        $decoded = is_string($raw) ? json_decode($raw, true) : [
            'ok' => true,
            's' => $row['state'],
            'q' => (int) $row['current_q_index'],
            'v' => (int) $row['state_version'],
            'pa' => (int) ($row['is_paused'] ?? 0),
            'rem' => (int) ($row['paused_remaining_ms'] ?? 0),
        ];
        $decoded['now'] = gameNowMs();
        $decoded['rx'] = readRecentReactions($pin);
        jsonResponse($decoded);
    }

    if ($action === 'react') {
        $body = readJsonBody();
        $pin = trim((string) ($body['gamePin'] ?? ''));
        $emoji = trim((string) ($body['emoji'] ?? ''));
        $allowed = ['👏', '🔥', '🚀', '❤️', '😂'];
        if ($pin === '' || !in_array($emoji, $allowed, true)) {
            jsonError('Reaction không hợp lệ.', 400);
        }
        $list = readRecentReactions($pin);
        $list[] = [
            'id' => generateId('rx'),
            'e' => $emoji,
            't' => gameNowMs(),
        ];
        if (count($list) > 25) {
            $list = array_slice($list, -25);
        }
        atomicWriteFile(gameRxCachePath($pin), (string) json_encode($list, JSON_UNESCAPED_UNICODE));
        jsonResponse(['ok' => true]);
    }

    $pdo = getDb();
    $driver = getDbDriver();
    ensureGameSchema($pdo, $driver);
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $body = $method === 'GET' ? [] : readJsonBody();
    $optionalAuth = getOptionalGameAdminAuth();
    $hostKey = getGameHostKey($body);

    if ($action === 'list') {
        $hostKeysMap = is_array($body['hostKeys'] ?? null) ? $body['hostKeys'] : [];
        $rowsById = [];

        if ($optionalAuth !== null) {
            $ownerId = (string) ($optionalAuth['instructorId'] ?? '');
            if ($ownerId !== '') {
                $stmt = $pdo->prepare(
                    'SELECT gs.id, gs.course_id, gs.class_id, gs.quiz_id, gs.title, gs.game_pin, gs.game_mode, gs.music_theme, gs.state, gs.questions_snapshot_json, gs.created_at,
                            (SELECT COUNT(*) FROM game_players gp WHERE gp.session_id = gs.id AND gp.is_kicked = 0) AS player_count
                     FROM game_sessions gs
                     WHERE gs.owner_id = :owner
                     ORDER BY gs.created_at DESC
                     LIMIT 50'
                );
                $stmt->execute([':owner' => $ownerId]);
                foreach ($stmt->fetchAll() as $r) {
                    $rowsById[(string) $r['id']] = $r;
                }
            }
        }

        if (count($hostKeysMap) > 0) {
            $keyIds = array_slice(array_keys($hostKeysMap), 0, 35);
            $placeholders = implode(',', array_fill(0, count($keyIds), '?'));
            $kStmt = $pdo->prepare(
                "SELECT gs.id, gs.owner_id, gs.host_key_hash, gs.course_id, gs.class_id, gs.quiz_id, gs.title, gs.game_pin, gs.game_mode, gs.music_theme, gs.state, gs.questions_snapshot_json, gs.created_at,
                        (SELECT COUNT(*) FROM game_players gp WHERE gp.session_id = gs.id AND gp.is_kicked = 0) AS player_count
                 FROM game_sessions gs
                 WHERE gs.id IN ($placeholders)"
            );
            $kStmt->execute(array_map('strval', $keyIds));
            foreach ($kStmt->fetchAll() as $r) {
                $sid = (string) $r['id'];
                if (isset($rowsById[$sid])) {
                    continue;
                }
                $candidateKey = is_string($hostKeysMap[$sid] ?? null) ? trim($hostKeysMap[$sid]) : '';
                if (canManageGame($r, $optionalAuth, $candidateKey)) {
                    $rowsById[$sid] = $r;
                }
            }
        }

        $allRows = array_values($rowsById);
        usort($allRows, static fn (array $a, array $b): int => strcmp((string) $b['created_at'], (string) $a['created_at']));
        $allRows = array_slice($allRows, 0, 35);

        $items = [];
        foreach ($allRows as $r) {
            $qs = json_decode((string) $r['questions_snapshot_json'], true);
            $items[] = [
                'id' => (string) $r['id'],
                'courseId' => (string) ($r['course_id'] ?? ''),
                'classId' => (string) ($r['class_id'] ?? ''),
                'quizId' => (string) ($r['quiz_id'] ?? ''),
                'title' => (string) $r['title'],
                'gamePin' => (string) $r['game_pin'],
                'gameMode' => (string) ($r['game_mode'] ?? 'CLASSIC'),
                'musicTheme' => sanitizeGameMusicTheme($r['music_theme'] ?? 'ENERGETIC'),
                'state' => (string) $r['state'],
                'totalQuestions' => is_array($qs) ? count($qs) : 0,
                'playerCount' => (int) ($r['player_count'] ?? 0),
                'createdAt' => (string) $r['created_at'],
            ];
        }
        jsonResponse(['ok' => true, 'games' => $items]);
    }

    // ==================== KAHOOT CLASSES & MULTI-QUIZ MANAGEMENT ====================
    if ($action === 'list_classes') {
        $admin = requireAdminAuth();
        $ownerId = (string) ($admin['instructorId'] ?? 'DEMO_INSTRUCTOR');
        $stmt = $pdo->prepare(
            'SELECT kc.*,
                    (SELECT COUNT(*) FROM kahoot_quizzes kq WHERE kq.class_id = kc.id) AS quiz_count,
                    (SELECT COUNT(*) FROM game_sessions gs WHERE gs.class_id = kc.id) AS session_count
             FROM kahoot_classes kc
             WHERE kc.owner_id = :owner
             ORDER BY kc.updated_at DESC, kc.created_at DESC'
        );
        $stmt->execute([':owner' => $ownerId]);
        $classes = [];
        foreach ($stmt->fetchAll() as $r) {
            $classes[] = [
                'id' => (string) $r['id'],
                'ownerId' => (string) $r['owner_id'],
                'name' => (string) $r['name'],
                'classCode' => (string) ($r['class_code'] ?? ''),
                'semester' => (string) ($r['semester'] ?? ''),
                'colorTheme' => (string) ($r['color_theme'] ?? 'indigo'),
                'description' => (string) ($r['description'] ?? ''),
                'quizCount' => (int) ($r['quiz_count'] ?? 0),
                'sessionCount' => (int) ($r['session_count'] ?? 0),
                'createdAt' => (string) $r['created_at'],
                'updatedAt' => (string) $r['updated_at'],
            ];
        }
        jsonResponse(['ok' => true, 'classes' => $classes]);
    }

    if ($action === 'save_class') {
        $admin = requireAdminAuth();
        $ownerId = (string) ($admin['instructorId'] ?? 'DEMO_INSTRUCTOR');
        $id = trim((string) ($body['id'] ?? ''));
        $name = mb_substr(trim((string) ($body['name'] ?? '')), 0, 180, 'UTF-8');
        if ($name === '') {
            jsonError('Vui lòng nhập tên lớp học.', 400);
        }
        $classCode = mb_substr(trim((string) ($body['classCode'] ?? '')), 0, 64, 'UTF-8');
        $semester = mb_substr(trim((string) ($body['semester'] ?? '')), 0, 64, 'UTF-8');
        $allowedColors = ['indigo', 'emerald', 'amber', 'rose', 'violet', 'cyan'];
        $colorTheme = in_array((string) ($body['colorTheme'] ?? ''), $allowedColors, true)
            ? (string) $body['colorTheme']
            : 'indigo';
        $description = mb_substr(trim((string) ($body['description'] ?? '')), 0, 500, 'UTF-8');
        $now = nowIso();

        if ($id !== '') {
            $chk = $pdo->prepare('SELECT owner_id, created_at FROM kahoot_classes WHERE id = :id LIMIT 1');
            $chk->execute([':id' => $id]);
            $existing = $chk->fetch();
            if (!$existing) {
                jsonError('Không tìm thấy lớp học.', 404);
            }
            if ((string) $existing['owner_id'] !== $ownerId && $ownerId !== 'MASTER_ADMIN') {
                jsonError('Bạn không có quyền sửa lớp học này.', 403);
            }
            $pdo->prepare(
                'UPDATE kahoot_classes
                 SET name = :name, class_code = :code, semester = :sem, color_theme = :col, description = :desc, updated_at = :uat
                 WHERE id = :id'
            )->execute([
                ':name' => $name,
                ':code' => $classCode,
                ':sem' => $semester,
                ':col' => $colorTheme,
                ':desc' => $description,
                ':uat' => $now,
                ':id' => $id,
            ]);
            $createdAt = (string) $existing['created_at'];
        } else {
            $id = generateId('kcls');
            $createdAt = $now;
            $pdo->prepare(
                'INSERT INTO kahoot_classes (id, owner_id, name, class_code, semester, color_theme, description, created_at, updated_at)
                 VALUES (:id, :owner, :name, :code, :sem, :col, :desc, :cat, :uat)'
            )->execute([
                ':id' => $id,
                ':owner' => $ownerId,
                ':name' => $name,
                ':code' => $classCode,
                ':sem' => $semester,
                ':col' => $colorTheme,
                ':desc' => $description,
                ':cat' => $createdAt,
                ':uat' => $now,
            ]);
        }

        $qCntStmt = $pdo->prepare('SELECT COUNT(*) FROM kahoot_quizzes WHERE class_id = :cid');
        $qCntStmt->execute([':cid' => $id]);
        $sCntStmt = $pdo->prepare('SELECT COUNT(*) FROM game_sessions WHERE class_id = :cid');
        $sCntStmt->execute([':cid' => $id]);

        jsonResponse([
            'ok' => true,
            'classItem' => [
                'id' => $id,
                'ownerId' => $ownerId,
                'name' => $name,
                'classCode' => $classCode,
                'semester' => $semester,
                'colorTheme' => $colorTheme,
                'description' => $description,
                'quizCount' => (int) $qCntStmt->fetchColumn(),
                'sessionCount' => (int) $sCntStmt->fetchColumn(),
                'createdAt' => $createdAt,
                'updatedAt' => $now,
            ],
        ]);
    }

    if ($action === 'delete_class') {
        $admin = requireAdminAuth();
        $ownerId = (string) ($admin['instructorId'] ?? 'DEMO_INSTRUCTOR');
        $classId = trim((string) ($body['classId'] ?? ''));
        if ($classId === '') {
            jsonError('Thiếu mã lớp.', 400);
        }
        $chk = $pdo->prepare('SELECT owner_id FROM kahoot_classes WHERE id = :id LIMIT 1');
        $chk->execute([':id' => $classId]);
        $owner = $chk->fetchColumn();
        if ($owner === false) {
            jsonError('Không tìm thấy lớp học.', 404);
        }
        if ((string) $owner !== $ownerId && $ownerId !== 'MASTER_ADMIN') {
            jsonError('Bạn không có quyền xóa lớp học này.', 403);
        }
        $pdo->prepare('DELETE FROM kahoot_quizzes WHERE class_id = :cid')->execute([':cid' => $classId]);
        $pdo->prepare('DELETE FROM kahoot_classes WHERE id = :cid')->execute([':cid' => $classId]);
        jsonResponse(['ok' => true]);
    }

    if ($action === 'list_quizzes') {
        $admin = requireAdminAuth();
        $ownerId = (string) ($admin['instructorId'] ?? 'DEMO_INSTRUCTOR');
        $classId = trim((string) ($_GET['classId'] ?? ($body['classId'] ?? '')));

        if ($classId !== '') {
            $stmt = $pdo->prepare(
                'SELECT * FROM kahoot_quizzes WHERE owner_id = :owner AND class_id = :cid ORDER BY updated_at DESC, created_at DESC'
            );
            $stmt->execute([':owner' => $ownerId, ':cid' => $classId]);
        } else {
            $stmt = $pdo->prepare(
                'SELECT * FROM kahoot_quizzes WHERE owner_id = :owner ORDER BY updated_at DESC, created_at DESC LIMIT 120'
            );
            $stmt->execute([':owner' => $ownerId]);
        }

        $quizzes = [];
        foreach ($stmt->fetchAll() as $r) {
            $qs = json_decode((string) $r['questions_json'], true);
            $tn = json_decode((string) ($r['team_names_json'] ?? '[]'), true);
            $quizzes[] = [
                'id' => (string) $r['id'],
                'classId' => (string) $r['class_id'],
                'ownerId' => (string) $r['owner_id'],
                'title' => (string) $r['title'],
                'description' => (string) ($r['description'] ?? ''),
                'gameMode' => (string) ($r['game_mode'] ?? 'CLASSIC'),
                'teamNames' => is_array($tn) ? $tn : [],
                'musicTheme' => sanitizeGameMusicTheme($r['music_theme'] ?? 'ENERGETIC'),
                'showQuestionOnPlayer' => (bool) $r['show_question_on_player'],
                'requireStudentCode' => (bool) $r['require_student_code'],
                'doubleFinalQuestion' => (bool) $r['double_final_question'],
                'defaultTimeSec' => (int) ($r['default_time_sec'] ?? 20),
                'questionCount' => is_array($qs) ? count($qs) : 0,
                'playCount' => (int) ($r['play_count'] ?? 0),
                'lastPlayedAt' => $r['last_played_at'] ? (string) $r['last_played_at'] : null,
                'createdAt' => (string) $r['created_at'],
                'updatedAt' => (string) $r['updated_at'],
            ];
        }
        jsonResponse(['ok' => true, 'quizzes' => $quizzes]);
    }

    if ($action === 'get_quiz') {
        $admin = requireAdminAuth();
        $ownerId = (string) ($admin['instructorId'] ?? 'DEMO_INSTRUCTOR');
        $quizId = trim((string) ($_GET['quizId'] ?? ($body['quizId'] ?? '')));
        $stmt = $pdo->prepare('SELECT * FROM kahoot_quizzes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $quizId]);
        $r = $stmt->fetch();
        if (!$r) {
            jsonError('Không tìm thấy bài thi Kahoot.', 404);
        }
        if ((string) $r['owner_id'] !== $ownerId && $ownerId !== 'MASTER_ADMIN') {
            jsonError('Bạn không có quyền xem bài thi này.', 403);
        }
        $qs = json_decode((string) $r['questions_json'], true);
        $tn = json_decode((string) ($r['team_names_json'] ?? '[]'), true);
        jsonResponse([
            'ok' => true,
            'quiz' => [
                'id' => (string) $r['id'],
                'classId' => (string) $r['class_id'],
                'ownerId' => (string) $r['owner_id'],
                'title' => (string) $r['title'],
                'description' => (string) ($r['description'] ?? ''),
                'gameMode' => (string) ($r['game_mode'] ?? 'CLASSIC'),
                'teamNames' => is_array($tn) ? $tn : [],
                'musicTheme' => sanitizeGameMusicTheme($r['music_theme'] ?? 'ENERGETIC'),
                'showQuestionOnPlayer' => (bool) $r['show_question_on_player'],
                'requireStudentCode' => (bool) $r['require_student_code'],
                'doubleFinalQuestion' => (bool) $r['double_final_question'],
                'defaultTimeSec' => (int) ($r['default_time_sec'] ?? 20),
                'questionsSnapshot' => is_array($qs) ? $qs : [],
                'questionCount' => is_array($qs) ? count($qs) : 0,
                'playCount' => (int) ($r['play_count'] ?? 0),
                'lastPlayedAt' => $r['last_played_at'] ? (string) $r['last_played_at'] : null,
                'createdAt' => (string) $r['created_at'],
                'updatedAt' => (string) $r['updated_at'],
            ],
        ]);
    }

    if ($action === 'save_quiz') {
        $admin = requireAdminAuth();
        $ownerId = (string) ($admin['instructorId'] ?? 'DEMO_INSTRUCTOR');
        $id = trim((string) ($body['id'] ?? ''));
        $classId = trim((string) ($body['classId'] ?? ''));
        $title = mb_substr(trim((string) ($body['title'] ?? '')), 0, 220, 'UTF-8');
        if ($classId === '') {
            jsonError('Vui lòng chọn lớp học cho bài thi.', 400);
        }
        if ($title === '') {
            jsonError('Vui lòng nhập tên bài thi Kahoot.', 400);
        }

        // Verify class belongs to owner
        $clsChk = $pdo->prepare('SELECT owner_id FROM kahoot_classes WHERE id = :cid LIMIT 1');
        $clsChk->execute([':cid' => $classId]);
        $clsOwner = $clsChk->fetchColumn();
        if ($clsOwner === false) {
            jsonError('Lớp học không tồn tại.', 404);
        }
        if ((string) $clsOwner !== $ownerId && $ownerId !== 'MASTER_ADMIN') {
            jsonError('Bạn không có quyền thêm bài thi vào lớp này.', 403);
        }

        $description = mb_substr(trim((string) ($body['description'] ?? '')), 0, 500, 'UTF-8');
        $gameMode = strtoupper(trim((string) ($body['gameMode'] ?? 'CLASSIC'))) === 'TEAM' ? 'TEAM' : 'CLASSIC';
        $rawTeamNames = is_array($body['teamNames'] ?? null) ? $body['teamNames'] : [];
        $teamNames = array_values(array_filter(array_map(static fn ($t) => mb_substr(trim((string) $t), 0, 40, 'UTF-8'), $rawTeamNames)));
        $musicTheme = sanitizeGameMusicTheme($body['musicTheme'] ?? 'ENERGETIC');
        $showQuestionOnPlayer = !empty($body['showQuestionOnPlayer']) ? 1 : 0;
        $requireStudentCode = !empty($body['requireStudentCode']) ? 1 : 0;
        $doubleFinalQuestion = array_key_exists('doubleFinalQuestion', $body) ? (!empty($body['doubleFinalQuestion']) ? 1 : 0) : 1;
        $defaultTimeSec = max(5, min(180, (int) ($body['defaultTimeSec'] ?? 20)));
        $rawQs = is_array($body['questionsSnapshot'] ?? null) ? $body['questionsSnapshot'] : [];
        $questionsSnapshot = sanitizeIncomingGameQuestions($rawQs, $defaultTimeSec);
        if (count($questionsSnapshot) === 0) {
            jsonError('Bài thi cần ít nhất 1 câu hỏi hợp lệ.', 400);
        }

        $now = nowIso();
        $playCount = 0;
        $lastPlayedAt = null;
        $createdAt = $now;

        if ($id !== '') {
            $chk = $pdo->prepare('SELECT owner_id, play_count, last_played_at, created_at FROM kahoot_quizzes WHERE id = :id LIMIT 1');
            $chk->execute([':id' => $id]);
            $existing = $chk->fetch();
            if (!$existing) {
                jsonError('Không tìm thấy bài thi cần cập nhật.', 404);
            }
            if ((string) $existing['owner_id'] !== $ownerId && $ownerId !== 'MASTER_ADMIN') {
                jsonError('Bạn không có quyền sửa bài thi này.', 403);
            }
            $playCount = (int) ($existing['play_count'] ?? 0);
            $lastPlayedAt = $existing['last_played_at'] ? (string) $existing['last_played_at'] : null;
            $createdAt = (string) $existing['created_at'];

            $pdo->prepare(
                'UPDATE kahoot_quizzes
                 SET class_id = :cid, title = :title, description = :desc, game_mode = :gm, team_names_json = :tn,
                     music_theme = :mt, show_question_on_player = :sqp, require_student_code = :rsc,
                     double_final_question = :dfq, default_time_sec = :dts, questions_json = :qs, updated_at = :uat
                 WHERE id = :id'
            )->execute([
                ':cid' => $classId,
                ':title' => $title,
                ':desc' => $description,
                ':gm' => $gameMode,
                ':tn' => json_encode($teamNames, JSON_UNESCAPED_UNICODE),
                ':mt' => $musicTheme,
                ':sqp' => $showQuestionOnPlayer,
                ':rsc' => $requireStudentCode,
                ':dfq' => $doubleFinalQuestion,
                ':dts' => $defaultTimeSec,
                ':qs' => json_encode($questionsSnapshot, JSON_UNESCAPED_UNICODE),
                ':uat' => $now,
                ':id' => $id,
            ]);
        } else {
            $id = generateId('kquiz');
            $pdo->prepare(
                'INSERT INTO kahoot_quizzes (
                    id, class_id, owner_id, title, description, game_mode, team_names_json,
                    music_theme, show_question_on_player, require_student_code, double_final_question,
                    default_time_sec, questions_json, play_count, last_played_at, created_at, updated_at
                 ) VALUES (
                    :id, :cid, :owner, :title, :desc, :gm, :tn,
                    :mt, :sqp, :rsc, :dfq,
                    :dts, :qs, 0, NULL, :cat, :uat
                 )'
            )->execute([
                ':id' => $id,
                ':cid' => $classId,
                ':owner' => $ownerId,
                ':title' => $title,
                ':desc' => $description,
                ':gm' => $gameMode,
                ':tn' => json_encode($teamNames, JSON_UNESCAPED_UNICODE),
                ':mt' => $musicTheme,
                ':sqp' => $showQuestionOnPlayer,
                ':rsc' => $requireStudentCode,
                ':dfq' => $doubleFinalQuestion,
                ':dts' => $defaultTimeSec,
                ':qs' => json_encode($questionsSnapshot, JSON_UNESCAPED_UNICODE),
                ':cat' => $createdAt,
                ':uat' => $now,
            ]);
        }

        $pdo->prepare('UPDATE kahoot_classes SET updated_at = :uat WHERE id = :cid')->execute([':uat' => $now, ':cid' => $classId]);

        jsonResponse([
            'ok' => true,
            'quiz' => [
                'id' => $id,
                'classId' => $classId,
                'ownerId' => $ownerId,
                'title' => $title,
                'description' => $description,
                'gameMode' => $gameMode,
                'teamNames' => $teamNames,
                'musicTheme' => $musicTheme,
                'showQuestionOnPlayer' => (bool) $showQuestionOnPlayer,
                'requireStudentCode' => (bool) $requireStudentCode,
                'doubleFinalQuestion' => (bool) $doubleFinalQuestion,
                'defaultTimeSec' => $defaultTimeSec,
                'questionsSnapshot' => $questionsSnapshot,
                'questionCount' => count($questionsSnapshot),
                'playCount' => $playCount,
                'lastPlayedAt' => $lastPlayedAt,
                'createdAt' => $createdAt,
                'updatedAt' => $now,
            ],
        ]);
    }

    if ($action === 'duplicate_quiz') {
        $admin = requireAdminAuth();
        $ownerId = (string) ($admin['instructorId'] ?? 'DEMO_INSTRUCTOR');
        $quizId = trim((string) ($body['quizId'] ?? ''));
        $targetClassId = trim((string) ($body['targetClassId'] ?? ''));
        $stmt = $pdo->prepare('SELECT * FROM kahoot_quizzes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $quizId]);
        $src = $stmt->fetch();
        if (!$src) {
            jsonError('Không tìm thấy bài thi gốc.', 404);
        }
        if ((string) $src['owner_id'] !== $ownerId && $ownerId !== 'MASTER_ADMIN') {
            jsonError('Bạn không có quyền nhân bản bài thi này.', 403);
        }
        $destClassId = $targetClassId !== '' ? $targetClassId : (string) $src['class_id'];
        $clsChk = $pdo->prepare('SELECT owner_id FROM kahoot_classes WHERE id = :cid LIMIT 1');
        $clsChk->execute([':cid' => $destClassId]);
        $clsOwner = $clsChk->fetchColumn();
        if ($clsOwner === false || ((string) $clsOwner !== $ownerId && $ownerId !== 'MASTER_ADMIN')) {
            jsonError('Lớp học đích không hợp lệ.', 403);
        }

        $newId = generateId('kquiz');
        $newTitle = trim((string) ($body['title'] ?? ''));
        if ($newTitle === '') {
            $newTitle = $destClassId === (string) $src['class_id']
                ? ((string) $src['title'] . ' (bản sao)')
                : (string) $src['title'];
        }
        $now = nowIso();
        $pdo->prepare(
            'INSERT INTO kahoot_quizzes (
                id, class_id, owner_id, title, description, game_mode, team_names_json,
                music_theme, show_question_on_player, require_student_code, double_final_question,
                default_time_sec, questions_json, play_count, last_played_at, created_at, updated_at
             ) VALUES (
                :id, :cid, :owner, :title, :desc, :gm, :tn,
                :mt, :sqp, :rsc, :dfq,
                :dts, :qs, 0, NULL, :cat, :uat
             )'
        )->execute([
            ':id' => $newId,
            ':cid' => $destClassId,
            ':owner' => $ownerId,
            ':title' => mb_substr($newTitle, 0, 220, 'UTF-8'),
            ':desc' => (string) ($src['description'] ?? ''),
            ':gm' => (string) ($src['game_mode'] ?? 'CLASSIC'),
            ':tn' => (string) ($src['team_names_json'] ?? '[]'),
            ':mt' => sanitizeGameMusicTheme($src['music_theme'] ?? 'ENERGETIC'),
            ':sqp' => (int) ($src['show_question_on_player'] ?? 1),
            ':rsc' => (int) ($src['require_student_code'] ?? 0),
            ':dfq' => (int) ($src['double_final_question'] ?? 1),
            ':dts' => (int) ($src['default_time_sec'] ?? 20),
            ':qs' => (string) $src['questions_json'],
            ':cat' => $now,
            ':uat' => $now,
        ]);

        jsonResponse(['ok' => true, 'quizId' => $newId, 'classId' => $destClassId]);
    }

    if ($action === 'delete_quiz') {
        $admin = requireAdminAuth();
        $ownerId = (string) ($admin['instructorId'] ?? 'DEMO_INSTRUCTOR');
        $quizId = trim((string) ($body['quizId'] ?? ''));
        $chk = $pdo->prepare('SELECT owner_id FROM kahoot_quizzes WHERE id = :id LIMIT 1');
        $chk->execute([':id' => $quizId]);
        $owner = $chk->fetchColumn();
        if ($owner === false) {
            jsonError('Không tìm thấy bài thi.', 404);
        }
        if ((string) $owner !== $ownerId && $ownerId !== 'MASTER_ADMIN') {
            jsonError('Bạn không có quyền xóa bài thi này.', 403);
        }
        $pdo->prepare('DELETE FROM kahoot_quizzes WHERE id = :id')->execute([':id' => $quizId]);
        jsonResponse(['ok' => true]);
    }

    if ($action === 'launch_quiz') {
        $admin = requireAdminAuth();
        $ownerId = (string) ($admin['instructorId'] ?? 'DEMO_INSTRUCTOR');
        $quizId = trim((string) ($body['quizId'] ?? ''));
        $stmt = $pdo->prepare('SELECT * FROM kahoot_quizzes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $quizId]);
        $quiz = $stmt->fetch();
        if (!$quiz) {
            jsonError('Không tìm thấy bài thi Kahoot.', 404);
        }
        if ((string) $quiz['owner_id'] !== $ownerId && $ownerId !== 'MASTER_ADMIN') {
            jsonError('Bạn không có quyền mở phòng từ bài thi này.', 403);
        }
        $questions = json_decode((string) $quiz['questions_json'], true) ?: [];
        if (count($questions) === 0) {
            jsonError('Bài thi chưa có câu hỏi nào.', 400);
        }
        if (!empty($body['shuffleQuestions'])) {
            shuffle($questions);
        }
        if ((int) ($quiz['double_final_question'] ?? 1) === 1) {
            $questions[count($questions) - 1]['isDoublePoints'] = true;
        }

        $pin = generateUniqueGamePin($pdo);
        $newId = generateId('game');
        $newHostKey = 'ghk_' . bin2hex(random_bytes(16));
        $now = nowIso();

        $pdo->prepare(
            'INSERT INTO game_sessions (
                id, owner_id, host_key_hash, course_id, class_id, quiz_id, title, game_pin, game_mode, team_names_json,
                music_theme, show_question_on_player, require_student_code, is_locked, is_paused, paused_remaining_ms,
                double_final_question, default_time_sec, questions_snapshot_json, state, current_q_index,
                question_started_at_ms, question_ends_at_ms, state_version, created_at
            ) VALUES (
                :id, :owner, :hkh, \'\', :clid, :qzid, :title, :pin, :gm, :tn,
                :mt, :sqp, :rsc, 0, 0, 0,
                :dfq, :dts, :qs, :st, 0,
                0, 0, 1, :cat
            )'
        )->execute([
            ':id' => $newId,
            ':owner' => $ownerId,
            ':hkh' => hash('sha256', $newHostKey),
            ':clid' => (string) $quiz['class_id'],
            ':qzid' => (string) $quiz['id'],
            ':title' => (string) $quiz['title'],
            ':pin' => $pin,
            ':gm' => (string) ($quiz['game_mode'] ?? 'CLASSIC'),
            ':tn' => (string) ($quiz['team_names_json'] ?? '[]'),
            ':mt' => sanitizeGameMusicTheme($quiz['music_theme'] ?? 'ENERGETIC'),
            ':sqp' => (int) ($quiz['show_question_on_player'] ?? 1),
            ':rsc' => (int) ($quiz['require_student_code'] ?? 0),
            ':dfq' => (int) ($quiz['double_final_question'] ?? 1),
            ':dts' => (int) ($quiz['default_time_sec'] ?? 20),
            ':qs' => json_encode($questions, JSON_UNESCAPED_UNICODE),
            ':st' => 'LOBBY',
            ':cat' => $now,
        ]);

        $pdo->prepare('UPDATE kahoot_quizzes SET play_count = play_count + 1, last_played_at = :lpa WHERE id = :id')
            ->execute([':lpa' => $now, ':id' => $quizId]);

        $rowStmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $rowStmt->execute([':id' => $newId]);
        $newRow = $rowStmt->fetch();
        if ($newRow) {
            writeGamePollCache($pdo, $newRow);
        }

        jsonResponse([
            'ok' => true,
            'sessionId' => $newId,
            'gamePin' => $pin,
            'hostKey' => $newHostKey,
        ]);
    }

    if ($action === 'lookup_pin') {
        checkIpRateLimit('game_lookup', 45, 60);
        $pin = trim((string) ($_GET['pin'] ?? ''));
        if ($pin === '') {
            jsonError('Vui lòng nhập mã PIN.', 400);
        }
        $stmt = $pdo->prepare('SELECT id, title, game_pin, game_mode, team_names_json, music_theme, show_question_on_player, require_student_code, is_locked, state FROM game_sessions WHERE game_pin = :pin ORDER BY created_at DESC LIMIT 1');
        $stmt->execute([':pin' => $pin]);
        $row = $stmt->fetch();
        if (!$row || $row['state'] === 'ENDED') {
            jsonError('Mã PIN không tồn tại hoặc trò chơi đã kết thúc.', 404);
        }
        $teamNames = json_decode((string) ($row['team_names_json'] ?? '[]'), true);
        if (!is_array($teamNames)) {
            $teamNames = [];
        }
        jsonResponse([
            'ok' => true,
            'sessionId' => $row['id'],
            'title' => $row['title'],
            'gamePin' => $row['game_pin'],
            'gameMode' => (string) ($row['game_mode'] ?? 'CLASSIC'),
            'teamNames' => $teamNames,
            'musicTheme' => sanitizeGameMusicTheme($row['music_theme'] ?? 'ENERGETIC'),
            'showQuestionOnPlayer' => (bool) $row['show_question_on_player'],
            'requireStudentCode' => (bool) $row['require_student_code'],
            'isLocked' => (bool) $row['is_locked'],
            'state' => $row['state'],
        ]);
    }

    if ($action === 'create') {
        enforceLoadGuardForFeature('CREATE_GAME');
        if ($optionalAuth === null) {
            checkIpRateLimit('game_create_public', 15, 60);
        }
        $ownerId = $optionalAuth !== null
            ? (string) ($optionalAuth['instructorId'] ?? 'DEMO_INSTRUCTOR')
            : 'PUBLIC_ANON';

        $title = mb_substr(trim((string) ($body['title'] ?? 'Live Quiz Game')), 0, 200, 'UTF-8') ?: 'Live Quiz Game';
        $courseId = mb_substr(trim((string) ($body['courseId'] ?? '')), 0, 64, 'UTF-8');
        $classId = mb_substr(trim((string) ($body['classId'] ?? '')), 0, 64, 'UTF-8');
        $quizId = mb_substr(trim((string) ($body['quizId'] ?? '')), 0, 64, 'UTF-8');
        $gameMode = strtoupper(trim((string) ($body['gameMode'] ?? 'CLASSIC'))) === 'TEAM' ? 'TEAM' : 'CLASSIC';
        $musicTheme = sanitizeGameMusicTheme($body['musicTheme'] ?? 'ENERGETIC');
        $rawTeamNames = is_array($body['teamNames'] ?? null) ? $body['teamNames'] : [];
        $teamNames = array_values(array_filter(array_map(static fn ($t) => mb_substr(trim((string) $t), 0, 40, 'UTF-8'), $rawTeamNames)));
        if ($gameMode === 'TEAM' && count($teamNames) < 2) {
            $teamNames = ['Đội Đỏ', 'Đội Xanh', 'Đội Vàng', 'Đội Lục'];
        }
        $showQuestionOnPlayer = !empty($body['showQuestionOnPlayer']) ? 1 : 0;
        $requireStudentCode = !empty($body['requireStudentCode']) ? 1 : 0;
        $doubleFinalQuestion = array_key_exists('doubleFinalQuestion', $body) ? (!empty($body['doubleFinalQuestion']) ? 1 : 0) : 1;
        $defaultTimeSec = max(5, min(180, (int) ($body['defaultTimeSec'] ?? 20)));
        $rawSnapshot = is_array($body['questionsSnapshot'] ?? null) ? $body['questionsSnapshot'] : [];
        $questionsSnapshot = sanitizeIncomingGameQuestions($rawSnapshot, $defaultTimeSec);

        if (count($questionsSnapshot) === 0) {
            jsonError('Cần ít nhất 1 câu hỏi hợp lệ để tạo phòng Game.', 400);
        }
        if ($doubleFinalQuestion === 1) {
            $questionsSnapshot[count($questionsSnapshot) - 1]['isDoublePoints'] = true;
        }

        // Cleanup old ENDED sessions (> 30 days)
        $cutoffIso = gmdate('c', time() - 30 * 86400);
        try {
            $pdo->prepare("DELETE FROM game_answers WHERE session_id IN (SELECT id FROM game_sessions WHERE state = 'ENDED' AND created_at < :cut)")->execute([':cut' => $cutoffIso]);
            $pdo->prepare("DELETE FROM game_players WHERE session_id IN (SELECT id FROM game_sessions WHERE state = 'ENDED' AND created_at < :cut)")->execute([':cut' => $cutoffIso]);
            $pdo->prepare("DELETE FROM game_sessions WHERE state = 'ENDED' AND created_at < :cut")->execute([':cut' => $cutoffIso]);
        } catch (Throwable) {
            // Non-critical cleanup
        }

        $pin = generateUniqueGamePin($pdo);
        $id = generateId('game');
        $newHostKey = 'ghk_' . bin2hex(random_bytes(16));
        $hostKeyHash = hash('sha256', $newHostKey);
        $now = nowIso();

        $stmt = $pdo->prepare(
            'INSERT INTO game_sessions (
                id, owner_id, host_key_hash, course_id, class_id, quiz_id, title, game_pin, game_mode, team_names_json,
                music_theme, show_question_on_player, require_student_code, is_locked, is_paused, paused_remaining_ms,
                double_final_question, default_time_sec, questions_snapshot_json, state, current_q_index,
                question_started_at_ms, question_ends_at_ms, state_version, created_at
            ) VALUES (
                :id, :owner, :hkh, :cid, :clid, :qzid, :title, :pin, :gm, :tn,
                :mt, :sqp, :rsc, 0, 0, 0,
                :dfq, :dts, :qs, :st, 0,
                0, 0, 1, :cat
            )'
        );
        $stmt->execute([
            ':id' => $id,
            ':owner' => $ownerId,
            ':hkh' => $hostKeyHash,
            ':cid' => $courseId,
            ':clid' => $classId,
            ':qzid' => $quizId,
            ':title' => $title,
            ':pin' => $pin,
            ':gm' => $gameMode,
            ':tn' => json_encode($teamNames, JSON_UNESCAPED_UNICODE),
            ':mt' => $musicTheme,
            ':sqp' => $showQuestionOnPlayer,
            ':rsc' => $requireStudentCode,
            ':dfq' => $doubleFinalQuestion,
            ':dts' => $defaultTimeSec,
            ':qs' => json_encode($questionsSnapshot, JSON_UNESCAPED_UNICODE),
            ':st' => 'LOBBY',
            ':cat' => $now,
        ]);

        if ($quizId !== '') {
            try {
                $pdo->prepare('UPDATE kahoot_quizzes SET play_count = play_count + 1, last_played_at = :lpa WHERE id = :qid')
                    ->execute([':lpa' => $now, ':qid' => $quizId]);
            } catch (Throwable) {
                // Non-critical
            }
        }

        $rowStmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $rowStmt->execute([':id' => $id]);
        $row = $rowStmt->fetch();
        if ($row) {
            writeGamePollCache($pdo, $row);
        }

        jsonResponse([
            'ok' => true,
            'sessionId' => $id,
            'gamePin' => $pin,
            'hostKey' => $newHostKey,
        ]);
    }

    if ($action === 'replay') {
        $sid = trim((string) ($body['sessionId'] ?? ''));
        $stmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $sid]);
        $src = $stmt->fetch();
        if (!$src) {
            jsonError('Không tìm thấy phòng game gốc.', 404);
        }
        if (!canManageGame($src, $optionalAuth, $hostKey)) {
            jsonError('Bạn không có quyền tổ chức lại phòng game này.', 403);
        }

        $questions = json_decode((string) $src['questions_snapshot_json'], true) ?: [];
        if (count($questions) === 0) {
            jsonError('Phòng game gốc không có câu hỏi.', 400);
        }
        if (!empty($body['shuffleQuestions'])) {
            shuffle($questions);
            if ((int) ($src['double_final_question'] ?? 1) === 1) {
                foreach ($questions as $qi => &$qItem) {
                    $qItem['isDoublePoints'] = ($qi === count($questions) - 1) ? true : !empty($qItem['isDoublePoints']);
                }
                unset($qItem);
            }
        }

        $newTitle = trim((string) ($body['title'] ?? ''));
        if ($newTitle === '') {
            $newTitle = (string) $src['title'];
        }
        $pin = generateUniqueGamePin($pdo);
        $newId = generateId('game');
        $newHostKey = 'ghk_' . bin2hex(random_bytes(16));
        $ownerId = $optionalAuth !== null
            ? (string) ($optionalAuth['instructorId'] ?? $src['owner_id'])
            : (string) $src['owner_id'];

        $ins = $pdo->prepare(
            'INSERT INTO game_sessions (
                id, owner_id, host_key_hash, course_id, class_id, quiz_id, title, game_pin, game_mode, team_names_json,
                music_theme, show_question_on_player, require_student_code, is_locked, is_paused, paused_remaining_ms,
                double_final_question, default_time_sec, questions_snapshot_json, state, current_q_index,
                question_started_at_ms, question_ends_at_ms, state_version, created_at
            ) VALUES (
                :id, :owner, :hkh, :cid, :clid, :qzid, :title, :pin, :gm, :tn,
                :mt, :sqp, :rsc, 0, 0, 0,
                :dfq, :dts, :qs, :st, 0,
                0, 0, 1, :cat
            )'
        );
        $ins->execute([
            ':id' => $newId,
            ':owner' => $ownerId,
            ':hkh' => hash('sha256', $newHostKey),
            ':cid' => (string) ($src['course_id'] ?? ''),
            ':clid' => (string) ($src['class_id'] ?? ''),
            ':qzid' => (string) ($src['quiz_id'] ?? ''),
            ':title' => mb_substr($newTitle, 0, 200, 'UTF-8'),
            ':pin' => $pin,
            ':gm' => (string) ($src['game_mode'] ?? 'CLASSIC'),
            ':tn' => (string) ($src['team_names_json'] ?? '[]'),
            ':mt' => sanitizeGameMusicTheme($src['music_theme'] ?? 'ENERGETIC'),
            ':sqp' => (int) ($src['show_question_on_player'] ?? 0),
            ':rsc' => (int) ($src['require_student_code'] ?? 0),
            ':dfq' => (int) ($src['double_final_question'] ?? 1),
            ':dts' => (int) ($src['default_time_sec'] ?? 20),
            ':qs' => json_encode($questions, JSON_UNESCAPED_UNICODE),
            ':st' => 'LOBBY',
            ':cat' => nowIso(),
        ]);

        $rowStmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $rowStmt->execute([':id' => $newId]);
        $newRow = $rowStmt->fetch();
        if ($newRow) {
            writeGamePollCache($pdo, $newRow);
        }

        jsonResponse([
            'ok' => true,
            'sessionId' => $newId,
            'gamePin' => $pin,
            'hostKey' => $newHostKey,
        ]);
    }

    if ($action === 'get_deck') {
        $sid = trim((string) ($_GET['sessionId'] ?? ($body['sessionId'] ?? '')));
        $stmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $sid]);
        $src = $stmt->fetch();
        if (!$src) {
            jsonError('Không tìm thấy phòng game.', 404);
        }
        if (!canManageGame($src, $optionalAuth, $hostKey)) {
            jsonError('Bạn không có quyền truy cập bộ đề của phòng game này.', 403);
        }
        $teamNames = json_decode((string) ($src['team_names_json'] ?? '[]'), true);
        $questions = json_decode((string) ($src['questions_snapshot_json'] ?? '[]'), true);
        jsonResponse([
            'ok' => true,
            'deck' => [
                'title' => (string) $src['title'],
                'courseId' => (string) ($src['course_id'] ?? ''),
                'gameMode' => (string) ($src['game_mode'] ?? 'CLASSIC'),
                'teamNames' => is_array($teamNames) ? $teamNames : [],
                'musicTheme' => sanitizeGameMusicTheme($src['music_theme'] ?? 'ENERGETIC'),
                'showQuestionOnPlayer' => (bool) $src['show_question_on_player'],
                'requireStudentCode' => (bool) $src['require_student_code'],
                'doubleFinalQuestion' => (bool) $src['double_final_question'],
                'defaultTimeSec' => (int) ($src['default_time_sec'] ?? 20),
                'questionsSnapshot' => is_array($questions) ? $questions : [],
            ],
        ]);
    }

    if ($action === 'delete') {
        $sid = trim((string) ($body['sessionId'] ?? ''));
        $stmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $sid]);
        $session = $stmt->fetch();
        if (!$session) {
            jsonError('Không tìm thấy phòng game.', 404);
        }
        if (!canManageGame($session, $optionalAuth, $hostKey)) {
            jsonError('Bạn không có quyền xóa phòng game này.', 403);
        }
        $pin = (string) ($session['game_pin'] ?? '');
        $pdo->prepare('DELETE FROM game_answers WHERE session_id = :sid')->execute([':sid' => $sid]);
        $pdo->prepare('DELETE FROM game_players WHERE session_id = :sid')->execute([':sid' => $sid]);
        $pdo->prepare('DELETE FROM game_sessions WHERE id = :sid')->execute([':sid' => $sid]);
        if ($pin !== '') {
            @unlink(gameCachePath($pin));
            @unlink(gameRxCachePath($pin));
        }
        jsonResponse(['ok' => true]);
    }

    if ($action === 'join') {
        $pin = trim((string) ($body['gamePin'] ?? ''));
        $nickname = trim((string) ($body['nickname'] ?? ''));
        $studentCode = strtoupper(trim((string) ($body['studentCode'] ?? '')));
        $avatarId = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim((string) ($body['avatarId'] ?? 'fox')))) ?: 'fox';
        $deviceToken = trim((string) ($body['deviceToken'] ?? ''));

        if ($pin === '' || $nickname === '') {
            jsonError('Vui lòng nhập mã PIN và tên hiển thị.', 400);
        }
        if ($deviceToken === '') {
            $deviceToken = generateId('dev');
        }

        $stmt = $pdo->prepare('SELECT * FROM game_sessions WHERE game_pin = :pin ORDER BY created_at DESC LIMIT 1');
        $stmt->execute([':pin' => $pin]);
        $session = $stmt->fetch();
        if (!$session || $session['state'] === 'ENDED') {
            jsonError('Phòng game không tồn tại hoặc đã kết thúc.', 404);
        }

        // Check reconnect by deviceToken OR by studentCode (when provided)
        $existingStmt = $pdo->prepare('SELECT * FROM game_players WHERE session_id = :sid AND device_token = :dt LIMIT 1');
        $existingStmt->execute([':sid' => $session['id'], ':dt' => $deviceToken]);
        $existing = $existingStmt->fetch();

        if (!$existing && $studentCode !== '') {
            $scStmt = $pdo->prepare('SELECT * FROM game_players WHERE session_id = :sid AND student_code = :sc LIMIT 1');
            $scStmt->execute([':sid' => $session['id'], ':sc' => $studentCode]);
            $existing = $scStmt->fetch();
            if ($existing && (int) $existing['is_kicked'] === 0) {
                $pdo->prepare('UPDATE game_players SET device_token = :dt WHERE id = :pid')
                    ->execute([':dt' => $deviceToken, ':pid' => $existing['id']]);
            }
        }

        if ($existing) {
            if ((int) $existing['is_kicked'] === 1) {
                jsonError('Bạn đã bị giảng viên mời khỏi phòng chơi này.', 403);
            }
            jsonResponse([
                'ok' => true,
                'reconnected' => true,
                'sessionId' => $session['id'],
                'playerId' => $existing['id'],
                'nickname' => $existing['nickname'],
                'studentCode' => $existing['student_code'],
                'teamName' => (string) ($existing['team_name'] ?? ''),
                'avatarId' => (string) ($existing['avatar_id'] ?? 'fox'),
            ]);
        }

        if ((int) $session['is_locked'] === 1) {
            jsonError('Phòng chơi đã khóa, không thể tham gia thêm.', 403);
        }
        if ((int) $session['require_student_code'] === 1 && $studentCode === '') {
            jsonError('Phòng này yêu cầu nhập Mã số sinh viên (MSSV).', 400);
        }

        $requestedTeam = trim((string) ($body['teamName'] ?? ''));
        $assignedTeam = '';
        if ((string) ($session['game_mode'] ?? 'CLASSIC') === 'TEAM') {
            $teamNames = json_decode((string) ($session['team_names_json'] ?? '[]'), true);
            if (!is_array($teamNames) || count($teamNames) === 0) {
                $teamNames = ['Đội Đỏ', 'Đội Xanh', 'Đội Vàng', 'Đội Lục'];
            }
            if ($requestedTeam !== '' && in_array($requestedTeam, $teamNames, true)) {
                $assignedTeam = $requestedTeam;
            } else {
                $counts = array_fill_keys($teamNames, 0);
                $cntStmt = $pdo->prepare('SELECT team_name, COUNT(*) AS c FROM game_players WHERE session_id = :sid AND is_kicked = 0 GROUP BY team_name');
                $cntStmt->execute([':sid' => $session['id']]);
                foreach ($cntStmt->fetchAll() as $cr) {
                    $tn = (string) ($cr['team_name'] ?? '');
                    if (isset($counts[$tn])) {
                        $counts[$tn] = (int) $cr['c'];
                    }
                }
                asort($counts);
                $assignedTeam = (string) array_key_first($counts);
            }
        }

        $playerId = generateId('gpl');
        $pdo->prepare(
            'INSERT INTO game_players (id, session_id, nickname, student_code, team_name, avatar_id, powerup_type, fifty_fifty_used, device_token, score, prev_rank, streak, correct_count, is_kicked, joined_at)
             VALUES (:id, :sid, :nick, :code, :team, :av, \'\', 0, :dt, 0, 0, 0, 0, 0, :jat)'
        )->execute([
            ':id' => $playerId,
            ':sid' => $session['id'],
            ':nick' => mb_substr($nickname, 0, 40, 'UTF-8'),
            ':code' => mb_substr($studentCode, 0, 32, 'UTF-8'),
            ':team' => $assignedTeam,
            ':av' => $avatarId,
            ':dt' => $deviceToken,
            ':jat' => nowIso(),
        ]);

        writeGamePollCache($pdo, $session);

        jsonResponse([
            'ok' => true,
            'reconnected' => false,
            'sessionId' => $session['id'],
            'playerId' => $playerId,
            'nickname' => mb_substr($nickname, 0, 40, 'UTF-8'),
            'studentCode' => mb_substr($studentCode, 0, 32, 'UTF-8'),
            'teamName' => $assignedTeam,
            'avatarId' => $avatarId,
        ]);
    }

    if ($action === 'toggle_lock') {
        $sid = trim((string) ($body['sessionId'] ?? ''));
        $stmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $sid]);
        $session = $stmt->fetch();
        if (!$session) {
            jsonError('Không tìm thấy phòng game.', 404);
        }
        if (!canManageGame($session, $optionalAuth, $hostKey)) {
            jsonError('Bạn không có quyền điều khiển phòng game này.', 403);
        }
        $nextLock = ((int) $session['is_locked'] === 1) ? 0 : 1;
        $nextVer = (int) $session['state_version'] + 1;
        $pdo->prepare('UPDATE game_sessions SET is_locked = :lk, state_version = :v WHERE id = :id')
            ->execute([':lk' => $nextLock, ':v' => $nextVer, ':id' => $sid]);
        $session['is_locked'] = $nextLock;
        $session['state_version'] = $nextVer;
        writeGamePollCache($pdo, $session);
        jsonResponse(['ok' => true, 'isLocked' => (bool) $nextLock]);
    }

    if ($action === 'kick_player') {
        $sid = trim((string) ($body['sessionId'] ?? ''));
        $pid = trim((string) ($body['playerId'] ?? ''));
        $stmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $sid]);
        $session = $stmt->fetch();
        if (!$session) {
            jsonError('Không tìm thấy phòng game.', 404);
        }
        if (!canManageGame($session, $optionalAuth, $hostKey)) {
            jsonError('Bạn không có quyền điều khiển phòng game này.', 403);
        }
        $pdo->prepare('UPDATE game_players SET is_kicked = 1 WHERE id = :pid AND session_id = :sid')
            ->execute([':pid' => $pid, ':sid' => $sid]);
        $nextVer = (int) $session['state_version'] + 1;
        $pdo->prepare('UPDATE game_sessions SET state_version = :v WHERE id = :id')->execute([':v' => $nextVer, ':id' => $sid]);
        $session['state_version'] = $nextVer;
        writeGamePollCache($pdo, $session);
        jsonResponse(['ok' => true]);
    }

    if ($action === 'adjust_timer') {
        $sid = trim((string) ($body['sessionId'] ?? ''));
        $mode = strtoupper(trim((string) ($body['mode'] ?? '')));
        $addSec = max(5, min(60, (int) ($body['addSec'] ?? 10)));
        $stmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $sid]);
        $session = $stmt->fetch();
        if (!$session) {
            jsonError('Không tìm thấy phòng game.', 404);
        }
        if (!canManageGame($session, $optionalAuth, $hostKey)) {
            jsonError('Bạn không có quyền điều khiển phòng game này.', 403);
        }
        if ((string) $session['state'] !== 'QUESTION_ACTIVE') {
            jsonError('Chỉ có thể chỉnh đồng hồ khi câu hỏi đang diễn ra.', 409);
        }

        $nowMs = gameNowMs();
        $isPaused = (int) ($session['is_paused'] ?? 0);
        $pausedRem = (int) ($session['paused_remaining_ms'] ?? 0);
        $startedMs = (int) $session['question_started_at_ms'];
        $endsMs = (int) $session['question_ends_at_ms'];

        if ($mode === 'PAUSE' && $isPaused === 0) {
            $pausedRem = max(1000, $endsMs - $nowMs);
            $isPaused = 1;
        } elseif ($mode === 'RESUME' && $isPaused === 1) {
            $rem = max(1000, $pausedRem);
            $totalSpan = max($rem, $endsMs - $startedMs);
            $endsMs = $nowMs + $rem;
            $startedMs = $endsMs - $totalSpan;
            $isPaused = 0;
            $pausedRem = 0;
        } elseif ($mode === 'ADD_TIME') {
            $deltaMs = $addSec * 1000;
            if ($isPaused === 1) {
                $pausedRem += $deltaMs;
            } else {
                $endsMs = max($nowMs, $endsMs) + $deltaMs;
            }
        }

        $nextVer = (int) $session['state_version'] + 1;
        $pdo->prepare(
            'UPDATE game_sessions
             SET is_paused = :pa, paused_remaining_ms = :rem, question_started_at_ms = :sm, question_ends_at_ms = :em, state_version = :v
             WHERE id = :id'
        )->execute([
            ':pa' => $isPaused,
            ':rem' => $pausedRem,
            ':sm' => $startedMs,
            ':em' => $endsMs,
            ':v' => $nextVer,
            ':id' => $sid,
        ]);

        $session['is_paused'] = $isPaused;
        $session['paused_remaining_ms'] = $pausedRem;
        $session['question_started_at_ms'] = $startedMs;
        $session['question_ends_at_ms'] = $endsMs;
        $session['state_version'] = $nextVer;
        writeGamePollCache($pdo, $session);

        jsonResponse([
            'ok' => true,
            'isPaused' => (bool) $isPaused,
            'pausedRemainingMs' => $pausedRem,
            'questionEndsAtMs' => $endsMs,
        ]);
    }

    if ($action === 'update_music') {
        $sid = trim((string) ($body['sessionId'] ?? ''));
        $musicTheme = sanitizeGameMusicTheme($body['musicTheme'] ?? 'ENERGETIC');
        $stmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $sid]);
        $session = $stmt->fetch();
        if (!$session) {
            jsonError('Không tìm thấy phòng game.', 404);
        }
        if (!canManageGame($session, $optionalAuth, $hostKey)) {
            jsonError('Bạn không có quyền chỉnh nhạc phòng game này.', 403);
        }
        $nextVer = (int) $session['state_version'] + 1;
        $pdo->prepare('UPDATE game_sessions SET music_theme = :mt, state_version = :v WHERE id = :id')
            ->execute([':mt' => $musicTheme, ':v' => $nextVer, ':id' => $sid]);
        $session['music_theme'] = $musicTheme;
        $session['state_version'] = $nextVer;
        writeGamePollCache($pdo, $session);
        jsonResponse(['ok' => true, 'musicTheme' => $musicTheme]);
    }

    if ($action === 'next_state') {
        $sid = trim((string) ($body['sessionId'] ?? ''));
        $targetState = trim((string) ($body['targetState'] ?? ''));
        $stmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $sid]);
        $session = $stmt->fetch();
        if (!$session) {
            jsonError('Không tìm thấy phòng game.', 404);
        }
        if (!canManageGame($session, $optionalAuth, $hostKey)) {
            jsonError('Bạn không có quyền điều khiển phòng game này.', 403);
        }

        $questions = json_decode((string) $session['questions_snapshot_json'], true) ?: [];
        $totalQ = count($questions);
        $curState = (string) $session['state'];
        $curIdx = (int) $session['current_q_index'];
        $startedMs = (int) $session['question_started_at_ms'];
        $endsMs = (int) $session['question_ends_at_ms'];
        $nowMs = gameNowMs();

        if ($targetState !== '') {
            $nextState = $targetState;
        } else {
            if ($curState === 'LOBBY') {
                $curIdx = 0;
                $nextState = 'QUESTION_INTRO';
                $startedMs = $nowMs;
                $endsMs = $nowMs + 3000;
            } elseif ($curState === 'QUESTION_INTRO') {
                $nextState = 'QUESTION_ACTIVE';
                $qTime = (int) ($questions[$curIdx]['timeLimitSec'] ?? $session['default_time_sec'] ?? 20);
                $startedMs = $nowMs;
                $endsMs = $nowMs + ($qTime * 1000);
                $ranked = getRankedPlayers($pdo, $sid);
                $updRank = $pdo->prepare('UPDATE game_players SET prev_rank = :pr WHERE id = :pid');
                foreach ($ranked as $rp) {
                    $updRank->execute([':pr' => $rp['rank'], ':pid' => $rp['id']]);
                }
            } elseif ($curState === 'QUESTION_ACTIVE') {
                $nextState = 'QUESTION_RESULT';
                $endsMs = $nowMs;
            } elseif ($curState === 'QUESTION_RESULT') {
                $nextState = ($curIdx + 1 >= $totalQ) ? 'ENDED' : 'LEADERBOARD';
            } elseif ($curState === 'LEADERBOARD') {
                if ($curIdx + 1 >= $totalQ) {
                    $nextState = 'ENDED';
                } else {
                    $curIdx++;
                    $nextState = 'QUESTION_INTRO';
                    $startedMs = $nowMs;
                    $endsMs = $nowMs + 3000;
                }
            } else {
                $nextState = 'ENDED';
            }
        }

        if ($nextState === 'QUESTION_ACTIVE' && $curState !== 'QUESTION_INTRO') {
            $qTime = (int) ($questions[$curIdx]['timeLimitSec'] ?? $session['default_time_sec'] ?? 20);
            $startedMs = $nowMs;
            $endsMs = $nowMs + ($qTime * 1000);
        }

        $nextVer = (int) $session['state_version'] + 1;
        $pdo->prepare(
            'UPDATE game_sessions
             SET state = :st, current_q_index = :qi, is_paused = 0, paused_remaining_ms = 0,
                 question_started_at_ms = :sm, question_ends_at_ms = :em, state_version = :v
             WHERE id = :id'
        )->execute([
            ':st' => $nextState,
            ':qi' => $curIdx,
            ':sm' => $startedMs,
            ':em' => $endsMs,
            ':v' => $nextVer,
            ':id' => $sid,
        ]);

        $session['state'] = $nextState;
        $session['current_q_index'] = $curIdx;
        $session['is_paused'] = 0;
        $session['paused_remaining_ms'] = 0;
        $session['question_started_at_ms'] = $startedMs;
        $session['question_ends_at_ms'] = $endsMs;
        $session['state_version'] = $nextVer;
        writeGamePollCache($pdo, $session);

        jsonResponse([
            'ok' => true,
            'state' => $nextState,
            'currentQIndex' => $curIdx,
            'stateVersion' => $nextVer,
        ]);
    }

    if ($action === 'host_view') {
        $sid = trim((string) ($_GET['sessionId'] ?? ($body['sessionId'] ?? '')));
        $stmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $sid]);
        $session = $stmt->fetch();
        if (!$session) {
            jsonError('Không tìm thấy phòng game.', 404);
        }
        if (!canManageGame($session, $optionalAuth, $hostKey)) {
            jsonError('Bạn không có quyền xem màn hình điều khiển của phòng game này.', 403);
        }

        $questions = json_decode((string) $session['questions_snapshot_json'], true) ?: [];
        $curIdx = (int) $session['current_q_index'];
        $curQ = $questions[$curIdx] ?? null;
        $ranked = getRankedPlayers($pdo, $sid);

        $ansStmt = $pdo->prepare('SELECT answer_payload_json, is_correct FROM game_answers WHERE session_id = :sid AND question_index = :qi');
        $ansStmt->execute([':sid' => $sid, ':qi' => $curIdx]);
        $ansRows = $ansStmt->fetchAll();

        $optionCounts = [];
        $textBuckets = [];
        $correctAnswered = 0;
        foreach ($ansRows as $ar) {
            $isCor = (int) $ar['is_correct'] === 1;
            if ($isCor) {
                $correctAnswered++;
            }
            $p = json_decode((string) $ar['answer_payload_json'], true);
            if (is_string($p) && $p !== '') {
                $optionCounts[$p] = ($optionCounts[$p] ?? 0) + 1;
                $label = mb_substr(trim($p), 0, 60, 'UTF-8');
                $key = mb_strtolower($label, 'UTF-8');
                if (!isset($textBuckets[$key])) {
                    $textBuckets[$key] = ['label' => $label, 'count' => 0, 'isCorrect' => $isCor];
                }
                $textBuckets[$key]['count']++;
                if ($isCor) {
                    $textBuckets[$key]['isCorrect'] = true;
                }
            } elseif (is_array($p)) {
                foreach ($p as $k => $v) {
                    if (is_int($k) && is_string($v)) {
                        $optionCounts[$v] = ($optionCounts[$v] ?? 0) + 1;
                    } elseif (is_string($k) && is_bool($v)) {
                        $key = $k . ':' . ($v ? 'T' : 'F');
                        $optionCounts[$key] = ($optionCounts[$key] ?? 0) + 1;
                    }
                }
            }
        }

        $topAnswers = array_values($textBuckets);
        usort($topAnswers, static fn (array $a, array $b): int => $b['count'] <=> $a['count']);
        $topAnswers = array_slice($topAnswers, 0, 5);

        $teamNames = json_decode((string) ($session['team_names_json'] ?? '[]'), true);
        if (!is_array($teamNames)) {
            $teamNames = [];
        }
        $gameMode = (string) ($session['game_mode'] ?? 'CLASSIC');
        $teamLeaderboard = $gameMode === 'TEAM' ? getTeamStandings($ranked, $teamNames) : [];

        $questionStats = [];
        if ((string) $session['state'] === 'ENDED') {
            $statStmt = $pdo->prepare(
                'SELECT question_index, COUNT(*) AS cnt, SUM(is_correct) AS cor, AVG(response_time_ms) AS avg_ms
                 FROM game_answers
                 WHERE session_id = :sid
                 GROUP BY question_index'
            );
            $statStmt->execute([':sid' => $sid]);
            $statMap = [];
            foreach ($statStmt->fetchAll() as $sr) {
                $statMap[(int) $sr['question_index']] = $sr;
            }
            foreach ($questions as $qi => $qObj) {
                $sr = $statMap[$qi] ?? null;
                $tot = $sr ? (int) $sr['cnt'] : 0;
                $cor = $sr ? (int) $sr['cor'] : 0;
                $questionStats[] = [
                    'questionIndex' => $qi,
                    'content' => (string) ($qObj['content'] ?? ''),
                    'type' => (string) ($qObj['type'] ?? 'SINGLE_CHOICE'),
                    'totalAnswered' => $tot,
                    'correctCount' => $cor,
                    'accuracyPct' => $tot > 0 ? (int) round(($cor / $tot) * 100) : 0,
                    'avgResponseMs' => $sr ? (int) round((float) $sr['avg_ms']) : 0,
                ];
            }
        }

        jsonResponse([
            'ok' => true,
            'session' => [
                'id' => $session['id'],
                'courseId' => (string) ($session['course_id'] ?? ''),
                'title' => $session['title'],
                'gamePin' => $session['game_pin'],
                'gameMode' => $gameMode,
                'teamNames' => $teamNames,
                'musicTheme' => sanitizeGameMusicTheme($session['music_theme'] ?? 'ENERGETIC'),
                'showQuestionOnPlayer' => (bool) $session['show_question_on_player'],
                'requireStudentCode' => (bool) $session['require_student_code'],
                'isLocked' => (bool) $session['is_locked'],
                'isPaused' => (bool) ($session['is_paused'] ?? 0),
                'pausedRemainingMs' => (int) ($session['paused_remaining_ms'] ?? 0),
                'doubleFinalQuestion' => (bool) $session['double_final_question'],
                'state' => $session['state'],
                'currentQIndex' => $curIdx,
                'totalQuestions' => count($questions),
                'questionStartedAtMs' => (int) $session['question_started_at_ms'],
                'questionEndsAtMs' => (int) $session['question_ends_at_ms'],
                'stateVersion' => (int) $session['state_version'],
                'serverNowMs' => gameNowMs(),
            ],
            'currentQuestion' => $curQ,
            'players' => $ranked,
            'teamLeaderboard' => $teamLeaderboard,
            'answeredCount' => count($ansRows),
            'correctAnsweredCount' => $correctAnswered,
            'optionCounts' => $optionCounts,
            'topAnswers' => $topAnswers,
            'questionStats' => $questionStats,
        ]);
    }

    if ($action === 'player_state') {
        $sid = trim((string) ($_GET['sessionId'] ?? ''));
        $pid = trim((string) ($_GET['playerId'] ?? ''));
        $sStmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $sStmt->execute([':id' => $sid]);
        $session = $sStmt->fetch();
        if (!$session) {
            jsonError('Không tìm thấy phòng game.', 404);
        }

        $pStmt = $pdo->prepare('SELECT * FROM game_players WHERE id = :pid AND session_id = :sid LIMIT 1');
        $pStmt->execute([':pid' => $pid, ':sid' => $sid]);
        $player = $pStmt->fetch();
        if (!$player || (int) $player['is_kicked'] === 1) {
            jsonError('Người chơi không tồn tại hoặc đã bị mời ra khỏi phòng.', 403);
        }

        $stateVersion = (int) $session['state_version'];
        $state = (string) $session['state'];
        $curIdx = (int) $session['current_q_index'];
        $reveal = in_array($state, ['QUESTION_RESULT', 'LEADERBOARD', 'ENDED'], true);

        // Cache shared question + ranked leaderboard snapshot per (sessionId, stateVersion)
        // Eliminates O(N^2) getRankedPlayers() DB storm on 300-500 concurrent student transitions
        $snapFile = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_game_pstate_' . md5($sid . '|' . $stateVersion) . '.json';
        $sharedSnap = null;
        if (is_file($snapFile) && (time() - (int) @filemtime($snapFile)) <= 120) {
            $rawSnap = @file_get_contents($snapFile);
            $decSnap = is_string($rawSnap) ? json_decode($rawSnap, true) : null;
            if (is_array($decSnap) && (int) ($decSnap['v'] ?? -1) === $stateVersion) {
                $sharedSnap = $decSnap;
            }
        }
        if ($sharedSnap === null) {
            $questions = json_decode((string) $session['questions_snapshot_json'], true) ?: [];
            $curQ = $questions[$curIdx] ?? null;
            $ranked = getRankedPlayers($pdo, $sid);
            $rankMap = [];
            foreach ($ranked as $i => $rp) {
                $rankMap[$rp['id']] = [
                    'rank' => (int) $rp['rank'],
                    'gap' => $i > 0 ? max(0, (int) $ranked[$i - 1]['score'] - (int) $rp['score']) : 0,
                ];
            }
            $teamNames = json_decode((string) ($session['team_names_json'] ?? '[]'), true);
            if (!is_array($teamNames)) {
                $teamNames = [];
            }
            $gameMode = (string) ($session['game_mode'] ?? 'CLASSIC');
            $teamRankMap = [];
            if ($gameMode === 'TEAM') {
                foreach (getTeamStandings($ranked, $teamNames) as $tl) {
                    $teamRankMap[(string) $tl['teamName']] = (int) $tl['rank'];
                }
            }
            $sharedSnap = [
                'v' => $stateVersion,
                'totalQ' => count($questions),
                'question' => $curQ ? sanitizeQuestionForPlayer($curQ, (bool) $session['show_question_on_player'], $reveal) : null,
                'rankMap' => $rankMap,
                'totalPlayers' => count($ranked),
                'teamNames' => $teamNames,
                'gameMode' => $gameMode,
                'teamRankMap' => $teamRankMap,
            ];
            atomicWriteFile($snapFile, (string) json_encode($sharedSnap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        }

        $ansStmt = $pdo->prepare('SELECT * FROM game_answers WHERE session_id = :sid AND player_id = :pid AND question_index = :qi LIMIT 1');
        $ansStmt->execute([':sid' => $sid, ':pid' => $pid, ':qi' => $curIdx]);
        $myAns = $ansStmt->fetch();

        $myRankInfo = $sharedSnap['rankMap'][$pid] ?? ['rank' => 0, 'gap' => 0];
        $myRank = (int) ($myRankInfo['rank'] ?? 0);
        $gapToAbove = (int) ($myRankInfo['gap'] ?? 0);
        $teamNames = $sharedSnap['teamNames'];
        $gameMode = (string) $sharedSnap['gameMode'];
        $myTeamName = (string) ($player['team_name'] ?? '');
        $myTeamRank = (int) ($sharedSnap['teamRankMap'][$myTeamName] ?? 0);

        jsonResponse([
            'ok' => true,
            'session' => [
                'id' => $session['id'],
                'title' => $session['title'],
                'gamePin' => $session['game_pin'],
                'gameMode' => $gameMode,
                'teamNames' => $teamNames,
                'musicTheme' => sanitizeGameMusicTheme($session['music_theme'] ?? 'ENERGETIC'),
                'showQuestionOnPlayer' => (bool) $session['show_question_on_player'],
                'requireStudentCode' => (bool) $session['require_student_code'],
                'isLocked' => (bool) $session['is_locked'],
                'isPaused' => (bool) ($session['is_paused'] ?? 0),
                'pausedRemainingMs' => (int) ($session['paused_remaining_ms'] ?? 0),
                'doubleFinalQuestion' => (bool) $session['double_final_question'],
                'state' => $state,
                'currentQIndex' => $curIdx,
                'totalQuestions' => (int) $sharedSnap['totalQ'],
                'questionStartedAtMs' => (int) $session['question_started_at_ms'],
                'questionEndsAtMs' => (int) $session['question_ends_at_ms'],
                'stateVersion' => $stateVersion,
                'serverNowMs' => gameNowMs(),
            ],
            'player' => [
                'id' => $player['id'],
                'nickname' => $player['nickname'],
                'studentCode' => $player['student_code'],
                'teamName' => $myTeamName,
                'teamRank' => $myTeamRank,
                'avatarId' => (string) ($player['avatar_id'] ?? 'fox'),
                'powerupType' => (string) ($player['powerup_type'] ?? ''),
                'fiftyFiftyUsed' => ((int) ($player['fifty_fifty_used'] ?? 0)) === 1,
                'score' => (int) $player['score'],
                'prevRank' => (int) $player['prev_rank'],
                'rank' => $myRank,
                'gapToAbove' => $gapToAbove,
                'streak' => (int) $player['streak'],
                'correctCount' => (int) $player['correct_count'],
                'totalPlayers' => (int) $sharedSnap['totalPlayers'],
            ],
            'question' => $sharedSnap['question'],
            'myAnswer' => $myAns ? [
                'answerPayload' => json_decode((string) $myAns['answer_payload_json'], true),
                'isCorrect' => (bool) $myAns['is_correct'],
                'earnedRatio' => (float) $myAns['earned_ratio'],
                'pointsEarned' => (int) $myAns['points_earned'],
            ] : null,
        ]);
    }

    if ($action === 'use_fifty_fifty') {
        $sid = trim((string) ($body['sessionId'] ?? ''));
        $pid = trim((string) ($body['playerId'] ?? ''));
        $qIdx = (int) ($body['questionIndex'] ?? -1);

        $sStmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $sStmt->execute([':id' => $sid]);
        $session = $sStmt->fetch();
        if (!$session || (string) $session['state'] !== 'QUESTION_ACTIVE' || (int) $session['current_q_index'] !== $qIdx) {
            jsonError('Không thể dùng trợ giúp 50:50 ở thời điểm này.', 409);
        }

        $pStmt = $pdo->prepare('SELECT * FROM game_players WHERE id = :pid AND session_id = :sid AND is_kicked = 0 LIMIT 1');
        $pStmt->execute([':pid' => $pid, ':sid' => $sid]);
        $player = $pStmt->fetch();
        if (!$player) {
            jsonError('Người chơi không hợp lệ.', 403);
        }
        if ((int) ($player['fifty_fifty_used'] ?? 0) === 1) {
            jsonError('Bạn đã sử dụng trợ giúp 50:50 trong trận này rồi.', 409);
        }

        $questions = json_decode((string) $session['questions_snapshot_json'], true) ?: [];
        $curQ = $questions[$qIdx] ?? null;
        if (!$curQ || ($curQ['type'] ?? '') !== 'SINGLE_CHOICE') {
            jsonError('Trợ giúp 50:50 chỉ áp dụng cho câu hỏi chọn 1 đáp án.', 400);
        }
        $opts = is_array($curQ['options'] ?? null) ? $curQ['options'] : [];
        if (count($opts) < 3) {
            jsonError('Câu hỏi cần có ít nhất 3 phương án để dùng 50:50.', 400);
        }

        $correctIds = array_map('strval', $curQ['correctOptionIds'] ?? []);
        $wrongIds = [];
        foreach ($opts as $opt) {
            $oid = (string) ($opt['id'] ?? '');
            if ($oid !== '' && !in_array($oid, $correctIds, true)) {
                $wrongIds[] = $oid;
            }
        }
        shuffle($wrongIds);
        $removeCount = min(2, count($wrongIds), count($opts) - 2);
        $hiddenOptionIds = array_slice($wrongIds, 0, max(1, $removeCount));

        $pdo->prepare('UPDATE game_players SET fifty_fifty_used = 1 WHERE id = :pid')->execute([':pid' => $pid]);

        jsonResponse([
            'ok' => true,
            'hiddenOptionIds' => $hiddenOptionIds,
        ]);
    }

    if ($action === 'answer') {
        $sid = trim((string) ($body['sessionId'] ?? ''));
        $pid = trim((string) ($body['playerId'] ?? ''));
        $qIdx = (int) ($body['questionIndex'] ?? -1);
        $payload = $body['answerPayload'] ?? null;

        $sStmt = $pdo->prepare('SELECT * FROM game_sessions WHERE id = :id LIMIT 1');
        $sStmt->execute([':id' => $sid]);
        $session = $sStmt->fetch();
        if (!$session) {
            jsonError('Không tìm thấy phòng game.', 404);
        }

        $nowMs = gameNowMs();
        $curIdx = (int) $session['current_q_index'];
        $state = (string) $session['state'];
        $isPaused = (int) ($session['is_paused'] ?? 0) === 1;
        $endsMs = (int) $session['question_ends_at_ms'];
        $startedMs = (int) $session['question_started_at_ms'];

        if ($qIdx !== $curIdx) {
            jsonError('Câu hỏi đã chuyển sang lượt khác.', 409);
        }
        if ($isPaused) {
            jsonError('Trò chơi đang tạm dừng, vui lòng chờ giảng viên tiếp tục.', 409);
        }
        if ($state !== 'QUESTION_ACTIVE' && !($state === 'QUESTION_RESULT' && $nowMs <= $endsMs + 1500)) {
            jsonError('Đã hết thời gian trả lời câu hỏi này.', 409);
        }
        if ($nowMs > $endsMs + 1500) {
            jsonError('Đã hết thời gian trả lời.', 409);
        }

        $pStmt = $pdo->prepare('SELECT * FROM game_players WHERE id = :pid AND session_id = :sid AND is_kicked = 0 LIMIT 1');
        $pStmt->execute([':pid' => $pid, ':sid' => $sid]);
        $player = $pStmt->fetch();
        if (!$player) {
            jsonError('Người chơi không hợp lệ.', 403);
        }

        $dupStmt = $pdo->prepare('SELECT id FROM game_answers WHERE session_id = :sid AND player_id = :pid AND question_index = :qi LIMIT 1');
        $dupStmt->execute([':sid' => $sid, ':pid' => $pid, ':qi' => $qIdx]);
        if ($dupStmt->fetch()) {
            jsonResponse(['ok' => true, 'duplicate' => true]);
        }

        $questions = json_decode((string) $session['questions_snapshot_json'], true) ?: [];
        $curQ = $questions[$qIdx] ?? null;
        if (!$curQ) {
            jsonError('Không tìm thấy câu hỏi.', 404);
        }

        $timeLimitMs = max(1000, ((int) ($curQ['timeLimitSec'] ?? $session['default_time_sec'] ?? 20)) * 1000);
        $responseTimeMs = max(0, min($timeLimitMs, $nowMs - $startedMs));

        $encodedPayload = (string) json_encode($payload, JSON_UNESCAPED_UNICODE);
        if (strlen($encodedPayload) > 800) {
            jsonError('Dữ liệu trả lời vượt quá giới hạn.', 400);
        }

        $grade = gradeGameAnswer($curQ, $payload);
        $earnedRatio = (float) $grade['earnedRatio'];
        $isCorrect = (bool) $grade['isCorrect'];

        $isFinal = ($qIdx === count($questions) - 1);
        $isDoubleQuestion = !empty($curQ['isDoublePoints']) || ($isFinal && (int) $session['double_final_question'] === 1);
        $multiplier = $isDoubleQuestion ? 2 : 1;
        $basePoints = 1000 * $multiplier;

        $currentStreak = (int) $player['streak'];
        $ownedPowerup = (string) ($player['powerup_type'] ?? '');
        $requestedPowerup = trim((string) ($body['usePowerup'] ?? ''));
        $usedPowerup = ($requestedPowerup !== '' && $requestedPowerup === $ownedPowerup) ? $requestedPowerup : '';
        $nextPowerup = $usedPowerup !== '' ? '' : $ownedPowerup;

        $pointsEarned = 0;
        $newStreak = 0;

        if ($earnedRatio > 0) {
            $timeRatio = min(1.0, max(0.0, $responseTimeMs / $timeLimitMs));
            $speedScore = (int) round($basePoints * $earnedRatio * (1.0 - ($timeRatio / 2.0)));
            if ($earnedRatio >= 0.999) {
                $newStreak = $currentStreak + 1;
                $streakBonus = min(($newStreak - 1) * 100, 300);
            } elseif ($earnedRatio >= 0.5) {
                $newStreak = $currentStreak;
                $streakBonus = 0;
            } else {
                $newStreak = ($usedPowerup === 'SHIELD') ? $currentStreak : 0;
                $streakBonus = 0;
            }
            $pointsEarned = $speedScore + $streakBonus;
            if ($usedPowerup === 'DOUBLE_PTS') {
                $pointsEarned *= 2;
            }
        } elseif ($usedPowerup === 'SHIELD') {
            $newStreak = $currentStreak;
        }

        if ($newStreak >= 2 && $newStreak % 2 === 0 && $nextPowerup === '') {
            $nextPowerup = (random_int(0, 1) === 0) ? 'DOUBLE_PTS' : 'SHIELD';
        }

        $pdo->prepare(
            'INSERT INTO game_answers (id, session_id, player_id, question_index, answer_payload_json, is_correct, earned_ratio, response_time_ms, points_earned, answered_at)
             VALUES (:id, :sid, :pid, :qi, :ap, :ic, :er, :rt, :pe, :at)'
        )->execute([
            ':id' => generateId('gans'),
            ':sid' => $sid,
            ':pid' => $pid,
            ':qi' => $qIdx,
            ':ap' => $encodedPayload,
            ':ic' => $isCorrect ? 1 : 0,
            ':er' => $earnedRatio,
            ':rt' => $responseTimeMs,
            ':pe' => $pointsEarned,
            ':at' => nowIso(),
        ]);

        $pdo->prepare(
            'UPDATE game_players
             SET score = score + :pe, streak = :st, correct_count = correct_count + :cc, powerup_type = :pu
             WHERE id = :pid'
        )->execute([
            ':pe' => $pointsEarned,
            ':st' => $newStreak,
            ':cc' => $isCorrect ? 1 : 0,
            ':pu' => $nextPowerup,
            ':pid' => $pid,
        ]);

        writeGamePollCache($pdo, $session);

        jsonResponse([
            'ok' => true,
            'recorded' => true,
        ]);
    }

    jsonError('Hành động không hợp lệ.', 400);
}

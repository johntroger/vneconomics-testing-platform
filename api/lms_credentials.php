<?php
declare(strict_types=1);

/**
 * Chứng chỉ khóa học và huy hiệu của LMS, có thể đưa lên blockchain thử nghiệm dưới dạng NFT.
 *
 * Phân vai:
 *   - Máy chủ tính điều kiện, tạo hồ sơ chứng chỉ, và đọc blockchain để biết NFT nào đã có thật.
 *   - Ví của giảng viên (trong trình duyệt) ký giao dịch cấp NFT. Máy chủ không giữ khóa bí mật nào.
 *   - Hợp đồng contracts/VNELmsCredential.sol chỉ nhận lệnh cấp từ ví được cấp quyền.
 * Tên sinh viên, email, MSSV và điểm số không được ghi lên chuỗi hay vào metadata.
 */

require_once __DIR__ . '/lms_points.php';

const LMS_NFT_NETWORKS = [
    'sepolia' => [
        'chainId' => 11155111,
        'rpc' => ['https://ethereum-sepolia-rpc.publicnode.com', 'https://sepolia.drpc.org', 'https://1rpc.io/sepolia'],
    ],
    'base' => [
        'chainId' => 84532,
        'rpc' => ['https://sepolia.base.org', 'https://base-sepolia-rpc.publicnode.com', 'https://base-sepolia.drpc.org'],
    ],
];
const LMS_NFT_SEL_VERSION = '0xccebf7eb';  // CREDENTIAL_VERSION()
const LMS_NFT_SEL_OWNER = '0x8da5cb5b';    // owner()
const LMS_NFT_SEL_STATUS = '0xc0dbf1ff';   // statusOf(bytes32[])
const LMS_NFT_SITE = 'https://staging-store.vneconomics.com';
const LMS_NFT_BATCH = 50;

const LMS_BADGE_TITLES = [
    'starter' => 'Khởi hành',
    'quiz_ace' => 'Cao thủ Quiz',
    'flashcard_master' => 'Siêu trí nhớ',
    'halfway' => 'Nửa chặng đường',
    'completer' => 'Chinh phục 100%',
];

function ensureLmsCredentialSchema(PDO $pdo, string $driver): void
{
    $my = $driver === 'mysql';
    $s = static fn(int $n): string => $my ? "VARCHAR($n)" : 'TEXT';
    $end = $my ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
    $pdo->exec("CREATE TABLE IF NOT EXISTS lms_point_events (
        id {$s(64)} PRIMARY KEY,
        student_id {$s(64)} NOT NULL,
        class_id {$s(64)} NOT NULL DEFAULT '',
        points INT NOT NULL,
        action_type {$s(24)} NOT NULL,
        label {$s(255)} NOT NULL DEFAULT '',
        idem_key {$s(190)} NOT NULL UNIQUE,
        vn_date {$s(10)} NOT NULL,
        created_at {$s(40)} NOT NULL" . ($my ? ', INDEX idx_lms_pt_stu (student_id, action_type, vn_date)' : '') . "
    )$end");
    $pdo->exec("CREATE TABLE IF NOT EXISTS lms_wallets (
        student_id {$s(64)} PRIMARY KEY,
        address {$s(42)} NOT NULL,
        updated_at {$s(40)} NOT NULL
    )$end");
    $pdo->exec("CREATE TABLE IF NOT EXISTS lms_nft_settings (
        id INT PRIMARY KEY,
        network {$s(24)} NOT NULL,
        contract_address {$s(42)} NOT NULL,
        contract_owner {$s(42)} NOT NULL DEFAULT '',
        updated_by {$s(255)} NOT NULL DEFAULT '',
        updated_at {$s(40)} NOT NULL
    )$end");
    $pdo->exec("CREATE TABLE IF NOT EXISTS lms_credentials (
        code {$s(40)} PRIMARY KEY,
        uniq_key {$s(190)} NOT NULL UNIQUE,
        class_id {$s(64)} NOT NULL,
        student_id {$s(64)} NOT NULL,
        kind {$s(16)} NOT NULL,
        badge_id {$s(32)} NOT NULL DEFAULT '',
        student_name {$s(255)} NOT NULL,
        course_title {$s(255)} NOT NULL,
        join_code {$s(16)} NOT NULL DEFAULT '',
        completion_percent INT NOT NULL DEFAULT 0,
        score10 DOUBLE NOT NULL DEFAULT 0,
        letter_grade {$s(4)} NOT NULL DEFAULT '',
        issuer_name {$s(255)} NOT NULL DEFAULT '',
        issued_at {$s(40)} NOT NULL,
        proof {$s(64)} NOT NULL,
        status {$s(16)} NOT NULL DEFAULT 'ISSUED',
        revoked_at {$s(40)} NULL,
        revoke_reason {$s(500)} NOT NULL DEFAULT '',
        chain_status {$s(16)} NOT NULL DEFAULT 'NONE',
        network {$s(24)} NOT NULL DEFAULT '',
        contract_address {$s(42)} NOT NULL DEFAULT '',
        token_id {$s(80)} NOT NULL DEFAULT '',
        owner_address {$s(42)} NOT NULL DEFAULT '',
        tx_hash {$s(66)} NOT NULL DEFAULT '',
        tx_sent_at {$s(40)} NULL" . ($my ? ', INDEX idx_lms_cred_cls (class_id), INDEX idx_lms_cred_stu (student_id)' : '') . "
    )$end");
    if (!$my) {
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_lms_pt_stu ON lms_point_events(student_id, action_type, vn_date)');
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_lms_cred_cls ON lms_credentials(class_id)');
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_lms_cred_stu ON lms_credentials(student_id)');
    }
}

// ------------------------------------------------------------------ Điều kiện cấp

/** Làm tròn giống Math.round của JavaScript để máy chủ và trình duyệt ra cùng một điểm. */
function lmsJsRound(float $v): float
{
    return floor($v + 0.5);
}

/**
 * Bản PHP của computeWeightedCourseGrade và computeCourseBadges trong src/utils/lmsHelpers.ts.
 * tests/fixtures/lms_credentials_cases.json giữ hai bản khớp nhau.
 * @param list<array<string,mixed>> $items    kết quả lmsMapItem
 * @param list<array<string,mixed>> $progress kết quả lmsMapProgress của một sinh viên
 */
function lmsEvaluateStudent(array $items, array $progress, ?array $syllabus): array
{
    $by = [];
    foreach ($progress as $p) {
        $by[$p['itemId']] = $p;
    }
    $total = $done = $quizItems = $quizN = $assignItems = $assignN = 0;
    $quizSum = $assignSum = 0.0;
    $ace = $cardsMastered = false;

    foreach ($items as $it) {
        if (empty($it['isPublished'])) {
            continue;
        }
        $total++;
        $type = $it['itemType'];
        $quizItems += $type === 'PRACTICE_QUIZ' ? 1 : 0;
        $assignItems += $type === 'ASSIGNMENT' ? 1 : 0;
        $p = $by[$it['id']] ?? null;
        if ($p === null) {
            continue;
        }
        $done += $p['status'] === 'COMPLETED' ? 1 : 0;
        if ($type === 'PRACTICE_QUIZ' && $p['bestScore'] !== null && ($p['maxScore'] ?? 0) > 0) {
            $quizSum += $p['bestScore'] / $p['maxScore'] * 100;
            $quizN++;
            $ace = $ace || $p['bestScore'] / $p['maxScore'] >= 0.8;
        }
        if ($type === 'ASSIGNMENT' && $p['score'] !== null) {
            $max = (float) ($p['maxScore'] ?: (($it['config']['maxPoints'] ?? 0) ?: 10));
            if ($max > 0) {
                $assignSum += $p['score'] / $max * 100;
                $assignN++;
            }
        }
        $cards = $type === 'FLASHCARDS' ? ($it['config']['flashcards'] ?? []) : [];
        if ($cards) {
            $ratings = $p['payload']['flashcardRatings'] ?? [];
            $cardsMastered = $cardsMastered || array_reduce(
                $cards,
                static fn(bool $ok, $c): bool => $ok && ($ratings[$c['id'] ?? ''] ?? '') === 'MASTERED',
                true
            );
        }
    }

    $completion = $total > 0 ? (int) lmsJsRound($done / $total * 100) : 0;
    $avgQuiz = $quizN > 0 ? lmsJsRound($quizSum / $quizN * 10) / 10 : 0.0;
    $avgAssign = $assignN > 0 ? lmsJsRound($assignSum / $assignN * 10) / 10 : 0.0;
    $w = $syllabus['gradingWeights'] ?? [];
    $wQuiz = $quizItems > 0 ? (float) ($w['quizPercent'] ?? 30) : 0.0;
    $wAssign = $assignItems > 0 ? (float) ($w['assignmentPercent'] ?? 40) : 0.0;
    $wComp = (float) ($w['completionPercent'] ?? 30);
    $sum = $wQuiz + $wAssign + $wComp;
    $pct = $sum > 0 ? ($avgQuiz * $wQuiz + $avgAssign * $wAssign + $completion * $wComp) / $sum : (float) $completion;
    $score = lmsJsRound($pct / 10 * 10) / 10;
    $letter = 'F';
    foreach ([['A', 8.5], ['B+', 8.0], ['B', 7.0], ['C+', 6.5], ['C', 5.5], ['D', 4.0]] as [$l, $min]) {
        if ($score >= $min) {
            $letter = $l;
            break;
        }
    }

    return [
        'completionPercent' => $completion,
        'score10' => $score,
        'letterGrade' => $letter,
        'certificateEligible' => ($syllabus['certificateEnabled'] ?? true) !== false
            && $total > 0
            && $completion >= ($syllabus['certificateMinCompletion'] ?? 80)
            && $score >= ($syllabus['certificateMinScore10'] ?? 5.0),
        'badges' => array_values(array_filter([
            $done >= 1 ? 'starter' : null,
            $ace ? 'quiz_ace' : null,
            $cardsMastered ? 'flashcard_master' : null,
            $total > 0 && $completion >= 50 ? 'halfway' : null,
            $total > 0 && $completion === 100 ? 'completer' : null,
        ])),
    ];
}

/** Dấu vân tay SHA-256 ghi lên chuỗi. Ai có trang xác thực cũng tính lại được. */
function lmsCredentialProof(array $c): string
{
    return hash('sha256', implode("\n", [
        'vne-lms-credential-v1', $c['code'], $c['kind'], $c['badge_id'],
        $c['student_name'], $c['course_title'], $c['join_code'], $c['issued_at'],
    ]));
}

function lmsCleanLine(string $s): string
{
    return trim((string) preg_replace('/\s+/u', ' ', $s));
}

// ------------------------------------------------------------------ Đọc blockchain

function lmsNftWord(string $hex, int $i): string
{
    return substr($hex, $i * 64, 64);
}

/** Gọi một phương thức RPC, lần lượt thử các nút. ['state' => ok|revert|down, 'result' => mixed] */
function lmsNftRpc(string $network, string $method, array $params): array
{
    $cfg = getAppConfig();
    $urls = $cfg['nft_rpc_urls'][$network] ?? LMS_NFT_NETWORKS[$network]['rpc'] ?? [];
    $body = (string) json_encode(['jsonrpc' => '2.0', 'id' => 1, 'method' => $method, 'params' => $params], JSON_UNESCAPED_SLASHES);
    foreach ($urls as $url) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $raw = curl_exec($ch);
        curl_close($ch);
        $j = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($j)) {
            continue;
        }
        if (array_key_exists('result', $j)) {
            return ['state' => 'ok', 'result' => $j['result']];
        }
        $err = is_array($j['error'] ?? null) ? $j['error'] : [];
        if ((int) ($err['code'] ?? 0) === 3 || stripos((string) ($err['message'] ?? ''), 'revert') !== false) {
            return ['state' => 'revert', 'result' => null];
        }
    }
    return ['state' => 'down', 'result' => null];
}

/** statusOf(bytes32[]) dưới dạng dữ liệu gọi hàm. @param list<string> $proofs */
function lmsNftEncodeStatus(array $proofs): string
{
    return LMS_NFT_SEL_STATUS . str_pad('20', 64, '0', STR_PAD_LEFT)
        . str_pad(dechex(count($proofs)), 64, '0', STR_PAD_LEFT) . implode('', $proofs);
}

/** @return list<array{tokenId:string,owner:string,revoked:bool}>|null */
function lmsNftDecodeStatus(mixed $hex, int $n): ?array
{
    if (!is_string($hex) || strlen($hex) !== 2 + 64 * (3 + 3 * ($n + 1))) {
        return null;
    }
    $d = substr($hex, 2);
    $out = [];
    for ($i = 0; $i < $n; $i++) {
        $out[] = [
            'tokenId' => (string) hexdec(substr(lmsNftWord($d, 4 + $i), -12)),
            'owner' => '0x' . substr(lmsNftWord($d, 5 + $n + $i), -40),
            'revoked' => str_ends_with(lmsNftWord($d, 6 + 2 * $n + $i), '1'),
        ];
    }
    return $out;
}

/** Trạng thái trên chuỗi của nhiều dấu vân tay; null khi chưa đọc được. @param list<string> $proofs */
function lmsNftReadStatus(string $network, string $contract, array $proofs): ?array
{
    $out = [];
    foreach (array_chunk($proofs, LMS_NFT_BATCH) as $chunk) {
        $r = lmsNftRpc($network, 'eth_call', [['to' => $contract, 'data' => lmsNftEncodeStatus($chunk)], 'latest']);
        $dec = $r['state'] === 'ok' ? lmsNftDecodeStatus($r['result'], count($chunk)) : null;
        if ($dec === null) {
            return null;
        }
        array_push($out, ...$dec);
    }
    return $out;
}

const LMS_NFT_ZERO = '0x0000000000000000000000000000000000000000';

// ------------------------------------------------------------------ Hồ sơ và cài đặt

function lmsNftSettings(PDO $pdo): ?array
{
    $row = $pdo->query('SELECT * FROM lms_nft_settings WHERE id = 1')->fetch(PDO::FETCH_ASSOC);
    if (!$row || !isset(LMS_NFT_NETWORKS[$row['network']])) {
        return null;
    }
    return [
        'network' => (string) $row['network'],
        'contract' => (string) $row['contract_address'],
        'owner' => (string) $row['contract_owner'],
        'updatedAt' => (string) $row['updated_at'],
    ];
}

function lmsMapCredential(array $r): array
{
    return [
        'code' => (string) $r['code'],
        'classId' => (string) $r['class_id'],
        'studentId' => (string) $r['student_id'],
        'kind' => (string) $r['kind'],
        'badgeId' => (string) $r['badge_id'],
        'studentName' => (string) $r['student_name'],
        'courseTitle' => (string) $r['course_title'],
        'joinCode' => (string) $r['join_code'],
        'issuerName' => (string) $r['issuer_name'],
        'issuedAt' => (string) $r['issued_at'],
        'proof' => (string) $r['proof'],
        'status' => (string) $r['status'],
        'revokeReason' => (string) $r['revoke_reason'],
        'chainStatus' => (string) $r['chain_status'],
        'network' => (string) $r['network'],
        'contract' => (string) $r['contract_address'],
        'tokenId' => (string) $r['token_id'],
        'owner' => (string) $r['owner_address'],
        'txHash' => (string) $r['tx_hash'],
    ];
}

function lmsFindCredential(PDO $pdo, string $code): ?array
{
    if (preg_match('/^VNE-(CERT|BADGE)-[A-Z0-9]{12}$/', $code) !== 1) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT * FROM lms_credentials WHERE code = ? LIMIT 1');
    $stmt->execute([$code]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function lmsNewCredentialCode(string $kind): string
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $code = $kind === 'CERTIFICATE' ? 'VNE-CERT-' : 'VNE-BADGE-';
    for ($i = 0; $i < 12; $i++) {
        $code .= $chars[random_int(0, 31)];
    }
    return $code;
}

/** Đánh giá mọi sinh viên đang học của một lớp. @return array<string, array> */
function lmsEvaluateClass(PDO $pdo, array $clsRow): array
{
    $classId = (string) $clsRow['id'];
    $i = $pdo->prepare('SELECT * FROM lms_items WHERE class_id = ?');
    $i->execute([$classId]);
    $items = array_map('lmsMapItem', $i->fetchAll(PDO::FETCH_ASSOC));
    $p = $pdo->prepare('SELECT * FROM lms_progress WHERE class_id = ?');
    $p->execute([$classId]);
    $prog = [];
    foreach ($p->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $prog[(string) $row['student_id']][] = lmsMapProgress($row);
    }
    $syllabus = lmsDecodeJson($clsRow['syllabus_json'] ?? null, null);
    $s = $pdo->prepare(
        "SELECT s.id, s.full_name, s.student_code, s.class_name, s.email, w.address
         FROM lms_enrollments e
         INNER JOIN lms_students s ON s.id = e.student_id
         LEFT JOIN lms_wallets w ON w.student_id = s.id
         WHERE e.class_id = ? AND e.status = 'ACTIVE' ORDER BY s.full_name"
    );
    $s->execute([$classId]);
    $out = [];
    foreach ($s->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $sid = (string) $r['id'];
        $out[$sid] = [
            'studentId' => $sid,
            'fullName' => (string) $r['full_name'],
            'studentCode' => (string) $r['student_code'],
            'className' => (string) $r['class_name'],
            'email' => (string) $r['email'],
            'wallet' => (string) ($r['address'] ?? ''),
        ] + lmsEvaluateStudent($items, $prog[$sid] ?? [], is_array($syllabus) ? $syllabus : null);
    }
    return $out;
}

/** @return list<array> hồ sơ đã cấp của một lớp */
function lmsClassCredentials(PDO $pdo, string $classId): array
{
    $c = $pdo->prepare('SELECT * FROM lms_credentials WHERE class_id = ? ORDER BY issued_at DESC, kind DESC, code');
    $c->execute([$classId]);
    return $c->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Cấp một chứng chỉ hoặc huy hiệu. Trả về mã, hoặc null khi đã cấp rồi.
 * @param array $eval một phần tử của lmsEvaluateClass
 */
function lmsIssueCredential(PDO $pdo, array $clsRow, array $eval, string $kind, string $badgeId, string $issuer): ?string
{
    $c = [
        'code' => lmsNewCredentialCode($kind),
        'kind' => $kind,
        'badge_id' => $badgeId,
        'student_name' => lmsCleanLine($eval['fullName']),
        'course_title' => lmsCleanLine((string) $clsRow['title']),
        'join_code' => (string) $clsRow['join_code'],
        'issued_at' => gmdate('Y-m-d\TH:i:s\Z'),
    ];
    $sid = $eval['studentId'];
    try {
        $pdo->prepare(
            'INSERT INTO lms_credentials (code, uniq_key, class_id, student_id, kind, badge_id, student_name, course_title, join_code,
                completion_percent, score10, letter_grade, issuer_name, issued_at, proof)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $c['code'], "{$clsRow['id']}:{$sid}:{$kind}:{$badgeId}", $clsRow['id'], $sid, $kind, $badgeId,
            $c['student_name'], $c['course_title'], $c['join_code'],
            $eval['completionPercent'], $eval['score10'], $eval['letterGrade'], $issuer, $c['issued_at'], lmsCredentialProof($c),
        ]);
    } catch (PDOException $e) {
        if (str_starts_with((string) $e->getCode(), '23')) {
            return null;
        }
        throw $e;
    }
    if ($kind === 'CERTIFICATE') {
        lmsPointsAward($pdo, $sid, (string) $clsRow['id'], LMS_POINTS_CERTIFICATE, 'CERTIFICATE', $c['course_title'], "cert:{$sid}:{$clsRow['id']}");
    }
    return $c['code'];
}

/** Đối chiếu hồ sơ của lớp với hợp đồng hiện tại. Trả về false khi chưa đọc được blockchain. */
function lmsNftSync(PDO $pdo, string $classId, array $settings): bool
{
    $rows = array_values(array_filter(
        lmsClassCredentials($pdo, $classId),
        static fn($r) => $r['status'] === 'ISSUED'
            && !($r['chain_status'] === 'MINTED' && $r['contract_address'] === $settings['contract'] && $r['network'] === $settings['network'])
    ));
    if (!$rows) {
        return true;
    }
    $st = lmsNftReadStatus($settings['network'], $settings['contract'], array_column($rows, 'proof'));
    if ($st === null) {
        return false;
    }
    foreach ($rows as $i => $r) {
        if ($st[$i]['tokenId'] !== '0') {
            $pdo->prepare("UPDATE lms_credentials SET chain_status = 'MINTED', network = ?, contract_address = ?, token_id = ?, owner_address = ? WHERE code = ?")
                ->execute([$settings['network'], $settings['contract'], $st[$i]['tokenId'], $st[$i]['owner'], $r['code']]);
            continue;
        }
        if ($r['chain_status'] !== 'PENDING') {
            continue;
        }
        // Chưa thấy trên chuỗi: chỉ cho gửi lại khi giao dịch đã bị từ chối hoặc mất tích quá 1 giờ
        $rc = lmsNftRpc((string) $r['network'], 'eth_getTransactionReceipt', [(string) $r['tx_hash']]);
        $failed = $rc['state'] === 'ok' && (is_array($rc['result'])
            ? ($rc['result']['status'] ?? '') === '0x0'
            : strtotime((string) $r['tx_sent_at']) < time() - 3600);
        if ($failed) {
            $pdo->prepare("UPDATE lms_credentials SET chain_status = 'NONE', network = '', contract_address = '', tx_hash = '' WHERE code = ? AND tx_hash = ?")
                ->execute([$r['code'], $r['tx_hash']]);
        }
    }
    return true;
}

/** Kết luận công khai về bản trên chuỗi của một hồ sơ. */
function lmsNftVerify(array $row): array
{
    if ($row['chain_status'] === 'NONE') {
        return ['state' => 'none'];
    }
    // Tính lại dấu vân tay từ nội dung đang hiển thị, để sửa cơ sở dữ liệu thì không còn khớp với chuỗi
    $st = lmsNftReadStatus((string) $row['network'], (string) $row['contract_address'], [lmsCredentialProof($row)]);
    if ($st === null) {
        return ['state' => 'unavailable'];
    }
    $s = $st[0];
    $state = match (true) {
        $s['tokenId'] === '0' => $row['chain_status'] === 'PENDING' ? 'pending' : 'mismatch',
        $s['revoked'] => 'revoked',
        $s['owner'] === LMS_NFT_ZERO => 'burned',
        default => 'minted',
    };
    return ['state' => $state, 'tokenId' => $s['tokenId'], 'owner' => $s['owner']];
}

// ------------------------------------------------------------------ Metadata và ảnh

function lmsNftMetadata(array $row): array
{
    $isCert = $row['kind'] === 'CERTIFICATE';
    $label = $isCert ? 'Chứng nhận hoàn thành' : 'Huy hiệu ' . (LMS_BADGE_TITLES[$row['badge_id']] ?? $row['badge_id']);
    return [
        'name' => $label . ' - ' . $row['course_title'],
        'description' => 'Cấp bởi giảng viên trên VNEconomics LMS. NFT trên mạng thử nghiệm, không có giá trị tiền tệ, không chuyển nhượng được.'
            . ($row['status'] === 'REVOKED' ? ' ĐÃ THU HỒI.' : ''),
        'image' => LMS_NFT_SITE . '/api/lms.php?action=nft_art&code=' . rawurlencode((string) $row['code']),
        'external_url' => LMS_NFT_SITE . '/verify/' . rawurlencode((string) $row['code']),
        'attributes' => [
            ['trait_type' => 'Type', 'value' => $isCert ? 'Certificate' : 'Badge'],
            ['trait_type' => 'Course', 'value' => (string) $row['course_title']],
            ['trait_type' => 'Course Code', 'value' => (string) $row['join_code']],
            ['trait_type' => 'Issued', 'value' => substr((string) $row['issued_at'], 0, 10)],
            ['trait_type' => 'Status', 'value' => $row['status'] === 'REVOKED' ? 'Revoked' : 'Valid'],
            ['trait_type' => 'SHA256 Proof', 'value' => (string) $row['proof']],
        ],
    ];
}

/** Ảnh vẽ từ dấu vân tay, theo nft_art.php của vneconomics.com: cùng dấu vân tay luôn ra cùng hoa văn. */
function lmsNftArt(array $row): string
{
    $h = (string) $row['proof'];
    $b = array_map('hexdec', str_split(substr($h, 0, 16), 2));
    $isCert = $row['kind'] === 'CERTIFICATE';
    $hue = $isCert ? 168 : (['starter' => 205, 'quiz_ace' => 250, 'flashcard_master' => 28, 'halfway' => 150, 'completer' => 345][$row['badge_id']] ?? 215);
    $hue2 = ($hue + 25 + $b[0] % 50) % 360;
    $esc = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');

    $k = 5 + $b[1] % 9;
    $amp = 14 + $b[2] % 26;
    $paths = '';
    for ($i = 0; $i < 14; $i++) {
        $d = '';
        for ($j = 0; $j <= 240; $j++) {
            $a = 2 * M_PI * $j / 240;
            $q = 50 + $i * 6.5 + $amp * sin($k * $a + $i * (0.12 + ($b[3] % 20) / 100));
            $d .= ($j ? 'L' : 'M') . round(300 + $q * cos($a), 1) . ',' . round(250 + $q * sin($a), 1);
        }
        $paths .= '<path d="' . $d . 'Z" fill="none" stroke="hsl(' . (($hue2 + $i * 4) % 360) . ' 85% 76%)" stroke-opacity="' . round(0.25 + $i * 0.045, 2) . '" stroke-width="1.4"/>';
    }

    $lines = [''];
    foreach (explode(' ', (string) $row['course_title']) as $word) {
        $cur = count($lines) - 1;
        if ($lines[$cur] !== '' && mb_strlen($lines[$cur] . ' ' . $word) > 44) {
            $lines[] = $word;
        } else {
            $lines[$cur] = trim($lines[$cur] . ' ' . $word);
        }
    }
    if (count($lines) > 2) {
        $lines = [$lines[0], mb_substr($lines[1], 0, 42) . '…'];
    }
    $text = '';
    foreach ($lines as $i => $line) {
        $text .= '<text x="60" y="' . (500 + $i * 25) . '" fill="#fff" font-size="19">' . $esc($line) . '</text>';
    }
    $label = $isCert ? 'CHỨNG NHẬN HOÀN THÀNH' : 'HUY HIỆU: ' . mb_strtoupper(LMS_BADGE_TITLES[$row['badge_id']] ?? (string) $row['badge_id']);
    $revoked = $row['status'] === 'REVOKED'
        ? '<text x="300" y="265" text-anchor="middle" fill="#fecaca" stroke="#7f1d1d" stroke-width="2" font-size="58" font-weight="700" transform="rotate(-18 300 250)">ĐÃ THU HỒI</text>'
        : '';

    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600" width="600" height="600" font-family="Arial, Helvetica, sans-serif">'
        . '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="hsl(' . $hue . ' 62% 13%)"/><stop offset="1" stop-color="hsl(' . $hue2 . ' 62% 30%)"/></linearGradient></defs>'
        . '<rect width="600" height="600" fill="url(#g)"/>' . $paths
        . '<circle cx="300" cy="250" r="44" fill="hsl(' . $hue . ' 62% 13%)" stroke="#fff" stroke-opacity=".7"/>'
        . '<text x="300" y="260" text-anchor="middle" fill="#fff" font-size="28" font-weight="700">VNE</text>'
        . '<text x="60" y="70" fill="#fff" font-size="24" font-weight="700">VNEconomics LMS</text>'
        . '<text x="60" y="466" fill="#FCD34D" font-size="20" font-weight="700" letter-spacing="1">' . $esc($label) . '</text>' . $text
        . '<text x="60" y="566" fill="#fff" fill-opacity=".8" font-size="14" font-family="Consolas, Menlo, monospace">' . $esc((string) $row['code']) . '  TESTNET</text>'
        . $revoked . '</svg>';
}

// ------------------------------------------------------------------ Các action của api/lms.php

function lmsHandlePublicCredentialAction(PDO $pdo, string $action): void
{
    if (!in_array($action, ['nft_verify', 'nft_metadata', 'nft_art'], true)) {
        return;
    }
    checkIpRateLimit('lms_nft_public', 90, 60);
    $row = lmsFindCredential($pdo, strtoupper(trim((string) ($_GET['code'] ?? ''))));
    if ($row === null) {
        jsonError('Không tìm thấy chứng chỉ hoặc huy hiệu với mã này.', 404);
    }
    if ($action === 'nft_metadata') {
        header('Access-Control-Allow-Origin: *');
        jsonResponse(lmsNftMetadata($row));
    }
    if ($action === 'nft_art') {
        header('Content-Type: image/svg+xml; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        header('Access-Control-Allow-Origin: *');
        header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'");
        echo lmsNftArt($row);
        exit;
    }
    $c = lmsMapCredential($row);
    unset($c['studentId'], $c['classId']);
    jsonResponse(['ok' => true, 'credential' => $c, 'chain' => lmsNftVerify($row)]);
}

function lmsHandleStudentRewardAction(PDO $pdo, string $action, string $method): void
{
    if (!in_array($action, ['student_rewards', 'student_checkin', 'student_set_wallet'], true)) {
        return;
    }
    $sid = requireLmsStudentAuth($pdo)['id'];
    $awarded = 0;

    if ($action === 'student_checkin' && $method === 'POST') {
        $today = lmsPointsToday();
        $awarded = lmsPointsAward($pdo, $sid, '', LMS_POINTS_CHECKIN, 'CHECKIN', '', "checkin:{$sid}:{$today}");
    }
    if ($action === 'student_set_wallet' && $method === 'POST') {
        $addr = strtolower(trim((string) (readJsonBody()['address'] ?? '')));
        if ($addr !== '' && (preg_match('/^0x[0-9a-f]{40}$/', $addr) !== 1 || $addr === LMS_NFT_ZERO)) {
            jsonError('Địa chỉ ví không hợp lệ. Địa chỉ ví EVM bắt đầu bằng 0x và có 42 ký tự.', 400);
        }
        $pdo->prepare('DELETE FROM lms_wallets WHERE student_id = ?')->execute([$sid]);
        if ($addr !== '') {
            $pdo->prepare('INSERT INTO lms_wallets (student_id, address, updated_at) VALUES (?, ?, ?)')->execute([$sid, $addr, lmsNowIso()]);
        }
    }

    $w = $pdo->prepare('SELECT address FROM lms_wallets WHERE student_id = ?');
    $w->execute([$sid]);
    $c = $pdo->prepare('SELECT * FROM lms_credentials WHERE student_id = ? ORDER BY issued_at DESC, kind DESC, code');
    $c->execute([$sid]);
    jsonResponse([
        'ok' => true,
        'pointsAwarded' => $awarded,
        'points' => lmsPointsSummary($pdo, $sid),
        'wallet' => (string) ($w->fetchColumn() ?: ''),
        'credentials' => array_map('lmsMapCredential', $c->fetchAll(PDO::FETCH_ASSOC)),
    ]);
}

function lmsHandleInstructorCredentialAction(PDO $pdo, string $action, string $method): void
{
    if (!in_array($action, ['nft_class', 'nft_issue', 'nft_mark_sent', 'nft_sync', 'nft_revoke', 'nft_save_contract'], true)) {
        return;
    }
    $auth = requireAdminAuth();
    $master = isMasterAdminUser($auth);
    if (!$master && ($auth['role'] ?? 'DEMO') !== 'OFFICIAL') {
        jsonError('Tài khoản Demo không cấp được chứng chỉ. Vui lòng đăng nhập bằng tài khoản giảng viên chính thức.', 403);
    }
    $body = $method === 'POST' ? readJsonBody() : [];

    if ($action === 'nft_save_contract' && $method === 'POST') {
        if (!$master) {
            jsonError('Chỉ quản trị viên chính mới khai báo được hợp đồng NFT.', 403);
        }
        $network = (string) ($body['network'] ?? '');
        $contract = strtolower(trim((string) ($body['contract'] ?? '')));
        if (!isset(LMS_NFT_NETWORKS[$network]) || preg_match('/^0x[0-9a-f]{40}$/', $contract) !== 1) {
            jsonError('Mạng hoặc địa chỉ hợp đồng không hợp lệ.', 400);
        }
        $v = lmsNftRpc($network, 'eth_call', [['to' => $contract, 'data' => LMS_NFT_SEL_VERSION], 'latest']);
        $o = lmsNftRpc($network, 'eth_call', [['to' => $contract, 'data' => LMS_NFT_SEL_OWNER], 'latest']);
        if ($v['state'] === 'down' || $o['state'] === 'down') {
            jsonError('Chưa kết nối được mạng blockchain. Hãy thử lại sau ít phút.', 503);
        }
        if (!is_string($v['result']) || strlen($v['result']) !== 66 || hexdec(substr($v['result'], -8)) !== 1 || strlen((string) $o['result']) !== 66) {
            jsonError('Địa chỉ này không phải hợp đồng chứng chỉ của VNEconomics LMS trên mạng đã chọn.', 422);
        }
        $pdo->prepare('DELETE FROM lms_nft_settings WHERE id = 1')->execute();
        $pdo->prepare('INSERT INTO lms_nft_settings (id, network, contract_address, contract_owner, updated_by, updated_at) VALUES (1, ?, ?, ?, ?, ?)')
            ->execute([$network, $contract, '0x' . substr((string) $o['result'], -40), (string) ($auth['email'] ?? ''), lmsNowIso()]);
        jsonResponse(['ok' => true, 'settings' => lmsNftSettings($pdo)]);
    }

    $classId = trim((string) ($body['classId'] ?? $_GET['classId'] ?? ''));
    $cls = lmsInstructorOwnsClass($pdo, $auth, $classId);
    $settings = lmsNftSettings($pdo);
    $extra = [];

    if ($action === 'nft_issue' && $method === 'POST') {
        $evals = lmsEvaluateClass($pdo, $cls);
        $issued = 0;
        $skipped = 0;
        foreach (array_slice(is_array($body['items'] ?? null) ? $body['items'] : [], 0, 500) as $it) {
            $ev = $evals[(string) ($it['studentId'] ?? '')] ?? null;
            $badge = (string) ($it['badgeId'] ?? '');
            $kind = $badge === '' ? 'CERTIFICATE' : 'BADGE';
            $ok = $ev !== null && ($badge === '' ? $ev['certificateEligible'] : in_array($badge, $ev['badges'], true));
            if ($ok && lmsIssueCredential($pdo, $cls, $ev, $kind, $badge, lmsCleanLine((string) ($auth['name'] ?? ''))) !== null) {
                $issued++;
            } else {
                $skipped++;
            }
        }
        $extra = ['issued' => $issued, 'skipped' => $skipped];
    }

    if ($action === 'nft_mark_sent' && $method === 'POST') {
        $tx = strtolower(trim((string) ($body['txHash'] ?? '')));
        if ($settings === null || preg_match('/^0x[0-9a-f]{64}$/', $tx) !== 1) {
            jsonError('Mã giao dịch không hợp lệ.', 400);
        }
        $up = $pdo->prepare(
            "UPDATE lms_credentials SET chain_status = 'PENDING', network = ?, contract_address = ?, token_id = '', owner_address = '', tx_hash = ?, tx_sent_at = ?
             WHERE code = ? AND class_id = ? AND status = 'ISSUED'"
        );
        foreach (array_slice(is_array($body['codes'] ?? null) ? $body['codes'] : [], 0, LMS_NFT_BATCH) as $code) {
            $up->execute([$settings['network'], $settings['contract'], $tx, lmsNowIso(), (string) $code, $classId]);
        }
    }

    if ($action === 'nft_sync' && $method === 'POST' && $settings !== null) {
        $extra = ['chainReachable' => lmsNftSync($pdo, $classId, $settings)];
    }

    if ($action === 'nft_revoke' && $method === 'POST') {
        $code = (string) ($body['code'] ?? '');
        $reason = mb_substr(lmsCleanLine((string) ($body['reason'] ?? '')), 0, 300);
        $row = lmsFindCredential($pdo, $code);
        if ($row !== null && $row['class_id'] === $classId && $row['chain_status'] === 'PENDING') {
            jsonError('Giao dịch cấp NFT đang chờ xử lý. Hãy bấm "Đối chiếu blockchain" rồi thu hồi sau.', 409);
        }
        // Đổi uniq_key để có thể cấp lại một chứng chỉ mới, đúng thông tin hơn
        $pdo->prepare("UPDATE lms_credentials SET status = 'REVOKED', revoked_at = ?, revoke_reason = ?, uniq_key = ? WHERE code = ? AND class_id = ? AND status = 'ISSUED'")
            ->execute([lmsNowIso(), $reason, 'revoked:' . $code, $code, $classId]);
    }

    jsonResponse([
        'ok' => true,
        'settings' => $settings,
        'canConfigure' => $master,
        'students' => array_values(lmsEvaluateClass($pdo, $cls)),
        'credentials' => array_map('lmsMapCredential', lmsClassCredentials($pdo, $classId)),
    ] + $extra);
}

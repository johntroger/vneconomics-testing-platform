<?php
declare(strict_types=1);

/**
 * Kiểm tra điểm VNE và chứng chỉ LMS trên SQLite. tests/php_smoke.php gọi tệp này;
 * chạy riêng: php tests/php_lms_credentials.php [tệp ca kiểm thử khác]
 */

require_once __DIR__ . '/../api/db.php';
require_once __DIR__ . '/../api/lms_credentials.php';

function lmsCredCheck(bool $ok, string $what): void
{
    if (!$ok) {
        fwrite(STDERR, "LMS credentials check failed: {$what}\n");
        exit(1);
    }
}

// Cùng bộ ca với tests/lmsRewards.test.ts: máy chủ và giao diện phải ra cùng kết quả
$casesFile = isset($argv[1]) && realpath($argv[0]) === __FILE__ ? $argv[1] : __DIR__ . '/fixtures/lms_credentials_cases.json';
foreach (json_decode((string) file_get_contents($casesFile), true) as $case) {
    $got = lmsEvaluateStudent($case['items'], $case['progress'], $case['syllabus']);
    lmsCredCheck($got == $case['expected'], "{$case['name']}: " . json_encode([$got, $case['expected']]));
}

$db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
ensureLmsCredentialSchema($db, 'sqlite');
ensureLmsCredentialSchema($db, 'sqlite');
$db->exec("CREATE TABLE lms_items (id TEXT, class_id TEXT, title TEXT, item_type TEXT, is_published INT)");
for ($i = 1; $i <= 32; $i++) {
    $db->exec("INSERT INTO lms_items VALUES ('i{$i}', 'c1', 'Bài {$i}', 'ARTICLE', 1)");
}
$db->exec("INSERT INTO lms_items VALUES ('hw', 'c1', 'Bài tập', 'ASSIGNMENT', 1), ('hid', 'c1', 'Bài ẩn', 'ARTICLE', 0)");

lmsCredCheck(lmsPointsForItem($db, 's1', 'c1', 'i1') === 10, 'first completion earns 10');
lmsCredCheck(lmsPointsForItem($db, 's1', 'c1', 'i1') === 0, 'same lesson earns once');
lmsCredCheck(lmsPointsForItem($db, 's1', 'c1', 'hw') === 0, 'ungraded assignment earns nothing');
lmsCredCheck(lmsPointsForItem($db, 's1', 'c1', 'hid') === 0, 'hidden lesson earns nothing');
lmsCredCheck(lmsPointsForItem($db, 's1', 'c2', 'i2') === 0, 'lesson of another class earns nothing');
for ($i = 2; $i <= 32; $i++) {
    lmsPointsForItem($db, 's1', 'c1', "i{$i}");
}
lmsCredCheck(lmsPointsSummary($db, 's1')['total'] === 300, 'daily cap of 30 lessons');
lmsCredCheck(lmsPointsForItem($db, 's1', 'c1', 'hw', true) === 10, 'graded assignment earns 10 beyond the cap');
lmsCredCheck(array_map('lmsPointsTier', [0, 89, 90, 200, 399, 400]) === [1, 1, 2, 3, 3, 4], 'tiers');

$week = array_map(static fn(int $d) => sprintf('2026-12-%02d', $d), range(1, 7));
lmsCredCheck(lmsPointsStreak($week, '2026-12-08') === 7, 'streak survives until the end of the next day');
lmsCredCheck(lmsPointsStreak($week, '2026-12-09') === 7, 'one freeze after 7 days covers one missed day');
lmsCredCheck(lmsPointsStreak($week, '2026-12-10') === 0, 'two missed days break the streak');

$cls = ['id' => 'c1', 'title' => "Kinh tế\n vĩ mô", 'join_code' => 'ECO101'];
$eval = ['studentId' => 's1', 'fullName' => ' Nguyễn  Văn A ', 'completionPercent' => 100, 'score10' => 9.0, 'letterGrade' => 'A'];
$code = (string) lmsIssueCredential($db, $cls, $eval, 'CERTIFICATE', '', 'GV');
$row = lmsFindCredential($db, $code);
lmsCredCheck($row !== null && $row['student_name'] === 'Nguyễn Văn A' && $row['course_title'] === 'Kinh tế vĩ mô', 'issued certificate');
lmsCredCheck(lmsIssueCredential($db, $cls, $eval, 'CERTIFICATE', '', 'GV') === null, 'no duplicate certificate');
lmsCredCheck(lmsPointsSummary($db, 's1')['total'] === 430, 'certificate earns 120');
lmsCredCheck($row['proof'] === lmsCredentialProof($row), 'proof is reproducible');
lmsCredCheck(lmsCredentialProof(['student_name' => 'Người khác'] + $row) !== $row['proof'], 'proof binds the name');
$public = json_encode(lmsNftMetadata($row), JSON_UNESCAPED_UNICODE) . lmsNftArt($row);
lmsCredCheck(!str_contains($public, 'Nguyễn'), 'metadata and art carry no student name');
lmsCredCheck(simplexml_load_string(lmsNftArt(['course_title' => 'A & B <c>'] + $row)) !== false, 'art is valid XML');

// statusOf: hai dấu vân tay, cái đầu là NFT số 7, cái sau chưa cấp
$w = static fn(string $h): string => str_pad($h, 64, '0', STR_PAD_LEFT);
$hex = '0x' . implode('', array_map($w, ['60', 'c0', '120', '2', '7', '0', '2', str_repeat('ab', 20), '0', '2', '1', '0']));
lmsCredCheck(lmsNftDecodeStatus($hex, 2) === [
    ['tokenId' => '7', 'owner' => '0x' . str_repeat('ab', 20), 'revoked' => true],
    ['tokenId' => '0', 'owner' => LMS_NFT_ZERO, 'revoked' => false],
], 'statusOf decoding');
lmsCredCheck(lmsNftDecodeStatus('0x', 2) === null, 'empty chain answer is not a status');

echo "LMS points and credentials checks passed.\n";

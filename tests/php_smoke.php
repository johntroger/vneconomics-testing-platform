<?php
declare(strict_types=1);

/**
 * Runtime integration smoke test for VNEconomics PHP backend (runs on SQLite in CI).
 * Catches runtime fatals (missing functions, undefined constants, broken SQL/migrations)
 * that `php -l` alone cannot detect.
 */

require_once __DIR__ . '/../api/db.php';
require_once __DIR__ . '/../api/mailer.php';

$tmpDb = tempnam(sys_get_temp_dir(), 'vne_ci_') . '.sqlite';
try {
    $pdo = new PDO('sqlite:' . $tmpDb, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    ensureExamSchema($pdo, 'sqlite');
    ensureGameSchema($pdo, 'sqlite');
    ensurePollSchema($pdo, 'sqlite');

    $hasFastFlag = (bool) $pdo
        ->query("SELECT 1 FROM schema_migrations WHERE version = 'v2026_12_02_01_fast_schema' LIMIT 1")
        ->fetchColumn();
    if (!$hasFastFlag) {
        fwrite(STDERR, "Expected v2026_12_02_01_fast_schema marker in schema_migrations.\n");
        exit(1);
    }

    $courseCount = (int) $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
    if ($courseCount < 1) {
        fwrite(STDERR, "Expected seeded demo courses after ensureExamSchema().\n");
        exit(1);
    }

    $tmpCache = tempnam(sys_get_temp_dir(), 'vne_cache_');
    if (!atomicWriteFile($tmpCache, '{"ok":true}') || file_get_contents($tmpCache) !== '{"ok":true}') {
        fwrite(STDERR, "atomicWriteFile roundtrip failed.\n");
        @unlink($tmpCache);
        exit(1);
    }
    @unlink($tmpCache);

    $formatted = formatStudentAnswerForReportPhp('opt_1', [
        'type' => 'SINGLE_CHOICE',
        'options_json' => json_encode([['id' => 'opt_1', 'text' => 'Đường cầu dịch phải']]),
    ]);
    if ($formatted !== 'Đường cầu dịch phải') {
        fwrite(STDERR, "Unexpected formatStudentAnswerForReportPhp result: $formatted\n");
        exit(1);
    }

    echo "PHP runtime smoke test passed (courses={$courseCount}).\n";
} finally {
    @unlink($tmpDb);
    @unlink($tmpDb . '-wal');
    @unlink($tmpDb . '-shm');
}

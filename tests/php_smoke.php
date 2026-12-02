<?php
declare(strict_types=1);

/**
 * Runtime integration smoke test for VNEconomics PHP backend (runs on SQLite in CI).
 * Catches runtime fatals (missing functions, undefined constants, broken SQL/migrations)
 * that `php -l` alone cannot detect.
 */

require_once __DIR__ . '/../api/db.php';
require_once __DIR__ . '/../api/mailer.php';
require_once __DIR__ . '/../api/game.php';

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
        ->query("SELECT 1 FROM schema_migrations WHERE version LIKE 'v2026_12_02_%' LIMIT 1")
        ->fetchColumn();
    if (!$hasFastFlag) {
        fwrite(STDERR, "Expected v2026_12_02_* marker in schema_migrations.\n");
        exit(1);
    }

    // Verify Batch 3, 4 & 5 schema additions (gradebook_configs, exams homework, peer_review)
    $pdo->query('SELECT COUNT(*) FROM gradebook_configs')->fetchColumn();
    $pdo->query('SELECT exam_mode, max_attempts, score_policy, pass_score, disable_anti_cheat FROM exams LIMIT 1')->fetchAll();
    $pdo->query('SELECT COUNT(*) FROM peer_sessions')->fetchColumn();
    $pdo->query('SELECT COUNT(*) FROM peer_votes')->fetchColumn();
    $pdo->query('SELECT COUNT(*) FROM peer_contributions')->fetchColumn();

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

    // Verify upgraded Kahoot Live Game grading & question sanitization
    $sanitizedQs = sanitizeIncomingGameQuestions([
        [
            'type' => 'FILL_IN_BLANK',
            'content' => 'Điểm giao cung cầu là điểm ___',
            'acceptedAnswers' => ['cân bằng', 'can bang'],
            'timeLimitSec' => 25,
            'isDoublePoints' => true,
            'explanation' => 'Tại đó Qs = Qd.',
        ],
    ], 20);
    if (count($sanitizedQs) !== 1 || empty($sanitizedQs[0]['isDoublePoints'])) {
        fwrite(STDERR, "sanitizeIncomingGameQuestions failed for FILL_IN_BLANK.\n");
        exit(1);
    }
    $gradeBlank = gradeGameAnswer($sanitizedQs[0], '  Cân   bằng. ');
    if (empty($gradeBlank['isCorrect']) || (float) $gradeBlank['earnedRatio'] < 0.999) {
        fwrite(STDERR, "gradeGameAnswer failed for FILL_IN_BLANK.\n");
        exit(1);
    }

    // Verify kahoot_classes & kahoot_quizzes tables exist
    $pdo->exec("INSERT INTO kahoot_classes (id, owner_id, name, class_code, semester, color_theme, description, created_at, updated_at) VALUES ('kcls_smoke', 'DEMO_INSTRUCTOR', 'Lớp Smoke', 'SMK101', 'HK1', 'indigo', '', '2026-12-02T00:00:00Z', '2026-12-02T00:00:00Z')");
    $pdo->exec("INSERT INTO kahoot_quizzes (id, class_id, owner_id, title, description, game_mode, team_names_json, music_theme, show_question_on_player, require_student_code, double_final_question, default_time_sec, questions_json, play_count, last_played_at, created_at, updated_at) VALUES ('kquiz_smoke', 'kcls_smoke', 'DEMO_INSTRUCTOR', 'Bài 1', '', 'CLASSIC', '[]', 'ENERGETIC', 1, 0, 1, 20, '[]', 0, NULL, '2026-12-02T00:00:00Z', '2026-12-02T00:00:00Z')");
    if ((int) $pdo->query("SELECT COUNT(*) FROM kahoot_quizzes WHERE class_id = 'kcls_smoke'")->fetchColumn() !== 1) {
        fwrite(STDERR, "kahoot_classes / kahoot_quizzes smoke insert failed.\n");
        exit(1);
    }

    echo "PHP runtime smoke test passed (courses={$courseCount}).\n";
} finally {
    @unlink($tmpDb);
    @unlink($tmpDb . '-wal');
    @unlink($tmpDb . '-shm');
}

<?php
declare(strict_types=1);

/**
 * Runtime integration smoke test for VNEconomics PHP backend (runs on SQLite in CI).
 * Catches runtime fatals (missing functions, undefined constants, broken SQL/migrations)
 * that `php -l` alone cannot detect.
 */

require_once __DIR__ . '/../api/db.php';
require_once __DIR__ . '/../api/media.php';
require_once __DIR__ . '/../api/mailer.php';
require_once __DIR__ . '/../api/game.php';
require_once __DIR__ . '/../api/discussion.php';
foreach (glob(__DIR__ . '/../api/lms_seed_*.php') ?: [] as $lmsSeedFile) {
    require_once $lmsSeedFile;
}
require __DIR__ . '/php_lms_credentials.php';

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
    ensureDiscussionSchema($pdo, 'sqlite');

    // Nạp 10 khóa học mở như api/lms.php vẫn làm ở mỗi lượt gọi
    ensureLmsSchema($pdo, 'sqlite');
    $lmsSeeders = [
        'ensureMacroEconomicsFreeCourse', 'ensureMicroEconomicsFreeCourse', 'ensureBusinessStatsFreeCourse',
        'ensureResearchMethodsFreeCourse', 'ensureCriticalThinkingFreeCourse', 'ensureInternationalEconomicsFreeCourse',
        'ensureDigitalMarketingFreeCourse', 'ensureMarketingPrinciplesFreeCourse',
        'ensureEcommerceFreeCourse', 'ensureBlockchainFreeCourse',
        'ensureEnglishDigitalEconomicsFreeCourse', 'ensureDatabasesEconomicsFreeCourse',
        'ensureIntroDigitalEconomicsFreeCourse', 'ensureMultimediaCommFreeCourse',
        'ensureProfessionalEtiquetteFreeCourse', 'ensureProjectManagementFreeCourse',
        'ensureCrmFreeCourse', 'ensureExportImportFreeCourse', 'ensureCustomerCareFreeCourse', 'ensurePublicRelationsFreeCourse', 'ensureServicesMarketingFreeCourse', 'ensureInternationalMarketingFreeCourse', 'ensureProductManagementFreeCourse', 'ensureRiskManagementFreeCourse', 'ensureInternationalBusinessLawFreeCourse', 'ensureOperationsQualityFreeCourse', 'ensureIntegratedMarketingCommFreeCourse', 'ensureEventManagementFreeCourse', 'ensureBrandManagementFreeCourse', 'ensureEnglishLevel1FreeCourse', 'ensureEnglishLevel2FreeCourse', 'ensureEnglishLevel3FreeCourse', 'ensureEnglishLevel4FreeCourse', 'ensureEnglishLevel5FreeCourse', 'ensureEnglishLevel6FreeCourse', 'ensureHoChiMinhIdeologyFreeCourse', 'ensureScientificSocialismFreeCourse', 'ensureProbabilityStatisticsFreeCourse', 'ensureBigDataAnalyticsFreeCourse', 'ensureDigitalTransformationFreeCourse', 'ensureAiInBusinessFreeCourse', 'ensurePoliticalEconomyFreeCourse', 'ensureDigitalStrategyFreeCourse', 'ensureAccountingPrinciplesFreeCourse', 'ensurePartyHistoryFreeCourse', 'ensureFinancialTechnologyFreeCourse', 'ensureGeneralLawFreeCourse', 'ensureMultichannelSalesFreeCourse', 'ensureBusinessIntelligenceFreeCourse', 'ensureManagementInfoSystemsFreeCourse', 'ensureEcommerceSecurityFreeCourse', 'ensureLeadershipFreeCourse', 'ensureDigitalEconomicsProjectFreeCourse', 'ensureOrganizationalBehaviorFreeCourse',
    ];
    foreach ($lmsSeeders as $lmsSeeder) {
        $lmsSeeder($pdo);
    }
    $lmsCourses = (int) $pdo->query("SELECT COUNT(*) FROM lms_classes WHERE enrollment_mode = 'OPEN_CATALOG'")->fetchColumn();
    $lmsEmpty = (int) $pdo->query('SELECT COUNT(*) FROM lms_modules m WHERE NOT EXISTS (SELECT 1 FROM lms_items i WHERE i.module_id = m.id)')->fetchColumn();
    if ($lmsCourses !== count($lmsSeeders) || $lmsEmpty > 0) {
        fwrite(STDERR, "LMS seed check failed: {$lmsCourses} open courses, {$lmsEmpty} empty modules.\n");
        exit(1);
    }

    $hasFastFlag = (bool) $pdo
        ->query("SELECT 1 FROM schema_migrations WHERE version = 'v2026_12_09_01_scale_indexes' LIMIT 1")
        ->fetchColumn();
    if (!$hasFastFlag) {
        fwrite(STDERR, "Expected v2026_12_09_01_scale_indexes marker in schema_migrations.\n");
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
    writeVersionedSnapshot($tmpCache, 7, '{"ok":true,"v":7}');
    if (readVersionedSnapshotVersion($tmpCache) !== 7) {
        fwrite(STDERR, "writeVersionedSnapshot/readVersionedSnapshotVersion failed.\n");
        invalidateVersionedSnapshot($tmpCache);
        exit(1);
    }
    invalidateVersionedSnapshot($tmpCache);

    // Verify static media offload with a valid 1x1 PNG data URI
    $tinyPng = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+X2dIAAAAASUVORK5CYII=';
    $staticUrl = persistBase64ImageToStaticUrl($tinyPng, 'ci_smoke', 100000);
    if (!str_starts_with($staticUrl, '/uploads/ci_smoke/') || !isAllowedMediaImageValue($staticUrl)) {
        fwrite(STDERR, "persistBase64ImageToStaticUrl failed: got {$staticUrl}\n");
        exit(1);
    }
    $savedFile = dirname(__DIR__) . str_replace('/', DIRECTORY_SEPARATOR, $staticUrl);
    if (!is_file($savedFile)) {
        fwrite(STDERR, "Expected uploaded static media file at {$savedFile}\n");
        exit(1);
    }
    @unlink($savedFile);
    @rmdir(dirname($savedFile));
    @rmdir(dirname($savedFile, 2));

    // Verify LoadGuard status evaluation & manual override roundtrip
    setLoadGuardManualOverride('HIGH', 60, 'CI smoke test');
    $lgHigh = evaluateSystemLoadStatus(false);
    if (($lgHigh['level'] ?? '') !== 'HIGH' || empty($lgHigh['lockedFeatures'])) {
        fwrite(STDERR, "Expected LoadGuard HIGH override to lock non-critical features.\n");
        setLoadGuardManualOverride('AUTO');
        exit(1);
    }
    setLoadGuardManualOverride('AUTO');
    $lgAuto = evaluateSystemLoadStatus(false);
    if (!in_array($lgAuto['level'] ?? '', ['NORMAL', 'ELEVATED', 'HIGH', 'CRITICAL'], true)) {
        fwrite(STDERR, "Expected valid LoadGuard level after reset to AUTO.\n");
        exit(1);
    }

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

    // Verify Group Discussion (Padlet-style) tables & privacy masking
    $pdo->exec("INSERT INTO discussion_boards (id, owner_id, host_key_hash, class_id, title, description, board_pin, layout_mode, wallpaper_id, columns_json, connections_json, is_locked, require_approval, hide_authors, require_student_code, allow_comments, allow_reactions, state_version, status, created_at, updated_at) VALUES ('disc_smoke', 'SYSTEM_DEMO', 'hash_demo', NULL, 'Bảng Smoke', 'Mô tả', '123456', 'SHELF', 'cork-warm', '[{\"id\":\"col_1\",\"title\":\"Nhóm 1\",\"color\":\"indigo\"}]', '[]', 0, 0, 1, 0, 1, 1, 1, 'ACTIVE', '2026-12-03T00:00:00Z', '2026-12-03T00:00:00Z')");
    $pdo->exec("INSERT INTO discussion_posts (id, board_id, column_id, author_name, student_code, group_name, device_token, title, content, card_color, media_kind, media_image, link_url, link_label, pos_x, pos_y, is_pinned, approval_status, teacher_score, teacher_stars, teacher_feedback, likes_json, sort_order, created_at, updated_at) VALUES ('dpost_smoke', 'disc_smoke', 'col_1', 'Nguyễn Văn Thật', '22000999', 'Nhóm 1', 'dev_smoke_1', 'Ý kiến 1', 'Nội dung', 'amber', 'NONE', NULL, NULL, '', 80, 80, 0, 'APPROVED', 9.0, 5, 'Tốt', '[\"dev_smoke_1\"]', 0, '2026-12-03T00:00:00Z', '2026-12-03T00:00:00Z')");
    $bRow = $pdo->query("SELECT * FROM discussion_boards WHERE id = 'disc_smoke'")->fetch();
    $pubSnap = discFormatBoardPayload($pdo, $bRow, false);
    $hostSnap = discFormatBoardPayload($pdo, $bRow, true);
    if (($pubSnap['posts'][0]['authorName'] ?? '') !== 'Thành viên Nhóm 1' || ($pubSnap['posts'][0]['studentCode'] ?? '') !== '') {
        fwrite(STDERR, "discFormatBoardPayload failed to mask student identity on public view when hide_authors=1.\n");
        exit(1);
    }
    if (($hostSnap['posts'][0]['authorName'] ?? '') !== 'Nguyễn Văn Thật' || ($hostSnap['posts'][0]['studentCode'] ?? '') !== '22000999') {
        fwrite(STDERR, "discFormatBoardPayload failed to reveal real student identity on host view.\n");
        exit(1);
    }

    // Verify Pitch Stage anti-anchoring masking & tables
    $pdo->query('SELECT COUNT(*) FROM discussion_pitch_votes')->fetchColumn();
    $pdo->query('SELECT COUNT(*) FROM discussion_pitch_contributions')->fetchColumn();
    $pdo->exec("UPDATE discussion_boards SET pitch_state_json = '{\"phase\":\"PITCHING\",\"activeColumnId\":\"col_1\",\"teacherScoresByColumn\":{\"col_1\":{\"dp_argument\":4}}}' WHERE id = 'disc_smoke'");
    $bRowPitch = $pdo->query("SELECT * FROM discussion_boards WHERE id = 'disc_smoke'")->fetch();
    $pubPitchSnap = discFormatBoardPayload($pdo, $bRowPitch, false);
    if (!empty($pubPitchSnap['board']['pitchState']['teacherScoresByColumn'])) {
        fwrite(STDERR, "discFormatBoardPayload leaked teacherScoresByColumn while PITCHING.\n");
        exit(1);
    }

    // Verify per-instructor saved discussion_rubrics table
    $pdo->exec("INSERT INTO discussion_rubrics (id, owner_id, title, rubric_json, created_at, updated_at) VALUES ('drub_1', 'inst_A', 'Rubric GV A', '[{\"id\":\"c1\",\"label\":\"T1\",\"maxPoints\":5}]', '2026-12-03T00:00:00Z', '2026-12-03T00:00:00Z')");
    $pdo->exec("INSERT INTO discussion_rubrics (id, owner_id, title, rubric_json, created_at, updated_at) VALUES ('drub_2', 'inst_B', 'Rubric GV B', '[{\"id\":\"c2\",\"label\":\"T2\",\"maxPoints\":5}]', '2026-12-03T00:00:00Z', '2026-12-03T00:00:00Z')");
    if ((int) $pdo->query("SELECT COUNT(*) FROM discussion_rubrics WHERE owner_id = 'inst_A'")->fetchColumn() !== 1) {
        fwrite(STDERR, "discussion_rubrics owner isolation smoke check failed.\n");
        exit(1);
    }

    echo "PHP runtime smoke test passed (courses={$courseCount}).\n";
} finally {
    @unlink($tmpDb);
    @unlink($tmpDb . '-wal');
    @unlink($tmpDb . '-shm');
}

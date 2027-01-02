<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - Database Schema & Safe Idempotent Migration
 * Ensures all 7 tables exist cleanly on both SQLite (WAL) and MySQL 8+ (InnoDB utf8mb4).
 */

function ensureExamSchema(PDO $pdo, string $driver): void
{
    static $checked = false;
    if ($checked) {
        return;
    }

    // Fast single-query schema version check (eliminates 16+ metadata queries per request)
    try {
        if ($pdo->query("SELECT 1 FROM schema_migrations WHERE version = 'v2026_12_09_01_scale_indexes' LIMIT 1")->fetchColumn()) {
            $checked = true;
            return;
        }
    } catch (Throwable) {
        // Proceed with DDL creation & idempotent migrations
    }

    if ($driver === 'mysql') {
        $statements = [
            "CREATE TABLE IF NOT EXISTS instructors (
                id VARCHAR(64) PRIMARY KEY,
                email VARCHAR(255) NOT NULL UNIQUE,
                full_name VARCHAR(255) NOT NULL,
                password_hash VARCHAR(255) NULL,
                google_sub VARCHAR(128) NULL,
                avatar_url TEXT NULL,
                auth_provider VARCHAR(32) NOT NULL DEFAULT 'LOCAL',
                status VARCHAR(32) NOT NULL DEFAULT 'ACTIVE',
                created_at VARCHAR(40) NOT NULL,
                last_login_at VARCHAR(40) NULL,
                INDEX idx_inst_email (email),
                INDEX idx_inst_google (google_sub)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS courses (
                id VARCHAR(64) PRIMARY KEY,
                code VARCHAR(64) NOT NULL,
                name VARCHAR(255) NOT NULL,
                semester VARCHAR(64) DEFAULT '',
                credits INT NOT NULL DEFAULT 3,
                owner_id VARCHAR(64) NOT NULL DEFAULT 'SYSTEM_DEMO'
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS questions (
                id VARCHAR(64) PRIMARY KEY,
                course_id VARCHAR(64) NOT NULL,
                chapter_category VARCHAR(255) NOT NULL DEFAULT 'Chương 1: Cơ bản',
                difficulty VARCHAR(16) NOT NULL DEFAULT 'MEDIUM',
                type VARCHAR(32) NOT NULL DEFAULT 'SINGLE_CHOICE',
                content TEXT NOT NULL,
                options_json LONGTEXT NULL,
                correct_option_ids_json LONGTEXT NULL,
                true_false_items_json LONGTEXT NULL,
                dynamic_vars_json LONGTEXT NULL,
                numerical_formula TEXT NULL,
                numerical_unit VARCHAR(64) NULL,
                tolerance DOUBLE NOT NULL DEFAULT 0.01,
                sample_answer TEXT NULL,
                grading_rubric_json LONGTEXT NULL,
                max_chars INT NULL,
                ai_honeypot_text TEXT NULL,
                ai_honeypot_option_id VARCHAR(64) NULL,
                ai_honeypot_keyword VARCHAR(255) NULL,
                image_url MEDIUMTEXT NULL,
                explanation TEXT NULL,
                clo_code VARCHAR(32) NOT NULL DEFAULT '',
                bloom_level VARCHAR(24) NOT NULL DEFAULT '',
                points DOUBLE NOT NULL DEFAULT 1.0,
                INDEX idx_q_course_cat (course_id, chapter_category(100))
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS exams (
                id VARCHAR(64) PRIMARY KEY,
                course_id VARCHAR(64) NOT NULL,
                title VARCHAR(255) NOT NULL,
                room_pin VARCHAR(32) NOT NULL,
                unlock_pin VARCHAR(32) NOT NULL DEFAULT '8888',
                instructor_email VARCHAR(255) NOT NULL DEFAULT '',
                duration_minutes INT NOT NULL DEFAULT 45,
                chapter_matrix_json LONGTEXT NULL,
                pinned_question_ids_json LONGTEXT NULL,
                shuffle_questions TINYINT(1) NOT NULL DEFAULT 1,
                shuffle_mode VARCHAR(32) NOT NULL DEFAULT 'BY_CHAPTER',
                shuffle_options TINYINT(1) NOT NULL DEFAULT 1,
                max_leave_count INT NOT NULL DEFAULT 3,
                max_away_seconds INT NOT NULL DEFAULT 25,
                grace_period_ms INT NOT NULL DEFAULT 2000,
                one_way_mode TINYINT(1) NOT NULL DEFAULT 0,
                per_question_seconds INT NOT NULL DEFAULT 0,
                canvas_anti_ocr TINYINT(1) NOT NULL DEFAULT 1,
                email_delivery_mode VARCHAR(32) NOT NULL DEFAULT 'IMMEDIATE',
                roster_whitelist_json LONGTEXT NULL,
                roster_entries_json LONGTEXT NULL,
                status VARCHAR(32) NOT NULL DEFAULT 'DRAFT',
                report_sent_status VARCHAR(32) NOT NULL DEFAULT 'PENDING',
                report_sent_at VARCHAR(40) NULL,
                created_at VARCHAR(40) NOT NULL,
                INDEX idx_exams_pin (room_pin)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS exam_attempts (
                id VARCHAR(64) PRIMARY KEY,
                exam_id VARCHAR(64) NOT NULL,
                student_code VARCHAR(64) NOT NULL,
                student_name VARCHAR(255) NOT NULL,
                student_email VARCHAR(255) NOT NULL,
                class_name VARCHAR(128) DEFAULT '',
                device_token VARCHAR(128) NOT NULL,
                device_label VARCHAR(160) NULL,
                location_lat DOUBLE NULL,
                location_lng DOUBLE NULL,
                location_accuracy DOUBLE NULL,
                login_devices_json LONGTEXT NULL,
                assigned_questions_json LONGTEXT NOT NULL,
                flagged_question_ids_json LONGTEXT NULL,
                status VARCHAR(32) NOT NULL DEFAULT 'IN_PROGRESS',
                current_question_index INT NOT NULL DEFAULT 0,
                leave_count INT NOT NULL DEFAULT 0,
                extra_leave_allowance INT NOT NULL DEFAULT 0,
                minor_blur_count INT NOT NULL DEFAULT 0,
                total_away_seconds INT NOT NULL DEFAULT 0,
                locked_at VARCHAR(40) NULL,
                locked_wait_seconds INT NOT NULL DEFAULT 0,
                bonus_seconds INT NOT NULL DEFAULT 0,
                unlock_request_note TEXT NULL,
                integrity_score INT NOT NULL DEFAULT 100,
                ai_flag TINYINT(1) NOT NULL DEFAULT 0,
                ai_flag_reason VARCHAR(255) NULL,
                auto_score DOUBLE NOT NULL DEFAULT 0,
                essay_score DOUBLE NOT NULL DEFAULT 0,
                total_score DOUBLE NOT NULL DEFAULT 0,
                max_total_score DOUBLE NOT NULL DEFAULT 10,
                scale10_score DOUBLE NOT NULL DEFAULT 0,
                email_sent_status VARCHAR(32) NOT NULL DEFAULT 'PENDING',
                email_sent_at VARCHAR(40) NULL,
                email_edit_count INT NOT NULL DEFAULT 0,
                started_at VARCHAR(40) NOT NULL,
                submitted_at VARCHAR(40) NULL,
                INDEX idx_att_exam (exam_id),
                INDEX idx_att_student (exam_id, student_code)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS attempt_answers (
                id VARCHAR(64) PRIMARY KEY,
                attempt_id VARCHAR(64) NOT NULL,
                question_id VARCHAR(64) NOT NULL,
                chapter_category VARCHAR(255) NOT NULL DEFAULT '',
                rendered_seed_vars LONGTEXT NULL,
                answer_payload LONGTEXT NULL,
                keystroke_telemetry LONGTEXT NULL,
                is_correct TINYINT(1) NULL,
                max_points DOUBLE NOT NULL DEFAULT 1.0,
                earned_points DOUBLE NOT NULL DEFAULT 0,
                grading_feedback TEXT NULL,
                grading_status VARCHAR(32) NOT NULL DEFAULT 'AUTO',
                rubric_breakdown_json LONGTEXT NULL,
                matched_highlights_json LONGTEXT NULL,
                blocked_highlights_json LONGTEXT NULL,
                honeypot_triggered TINYINT(1) NOT NULL DEFAULT 0,
                UNIQUE KEY uq_att_q (attempt_id, question_id),
                INDEX idx_ans_att (attempt_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS violation_logs (
                id VARCHAR(64) PRIMARY KEY,
                attempt_id VARCHAR(64) NOT NULL,
                severity VARCHAR(32) NOT NULL DEFAULT 'MAJOR_LEAVE',
                event_type VARCHAR(64) NOT NULL,
                duration_seconds INT NOT NULL DEFAULT 0,
                detail TEXT NULL,
                occurred_at VARCHAR(40) NOT NULL,
                INDEX idx_vlogs_att (attempt_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS email_queue (
                id VARCHAR(64) PRIMARY KEY,
                recipient VARCHAR(255) NOT NULL,
                subject VARCHAR(255) NOT NULL,
                body_html LONGTEXT NOT NULL,
                csv_attachment LONGTEXT NULL,
                csv_filename VARCHAR(255) NULL,
                kind VARCHAR(32) NOT NULL DEFAULT 'STUDENT_SCORE',
                status VARCHAR(32) NOT NULL DEFAULT 'PENDING',
                summary TEXT NULL,
                error_message TEXT NULL,
                created_at VARCHAR(40) NOT NULL,
                sent_at VARCHAR(40) NULL,
                INDEX idx_email_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS demo_mailer_quota (
                id VARCHAR(80) PRIMARY KEY,
                browser_id VARCHAR(80) NOT NULL,
                ip_address VARCHAR(64) NOT NULL,
                recipient VARCHAR(190) NOT NULL,
                test_date VARCHAR(10) NOT NULL,
                created_at VARCHAR(40) NOT NULL,
                INDEX idx_demo_mailer_browser_date (browser_id, test_date),
                INDEX idx_demo_mailer_ip_date (ip_address, test_date),
                INDEX idx_demo_mailer_recipient_date (recipient, test_date)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS used_captcha_nonces (
                nonce VARCHAR(64) PRIMARY KEY,
                used_at INT NOT NULL,
                INDEX idx_captcha_used_at (used_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        ];
    } else {
        $statements = [
            "CREATE TABLE IF NOT EXISTS courses (
                id TEXT PRIMARY KEY,
                code TEXT NOT NULL,
                name TEXT NOT NULL,
                semester TEXT DEFAULT '',
                credits INTEGER NOT NULL DEFAULT 3
            )",
            "CREATE TABLE IF NOT EXISTS questions (
                id TEXT PRIMARY KEY,
                course_id TEXT NOT NULL,
                chapter_category TEXT NOT NULL DEFAULT 'Chương 1: Cơ bản',
                difficulty TEXT NOT NULL DEFAULT 'MEDIUM',
                type TEXT NOT NULL DEFAULT 'SINGLE_CHOICE',
                content TEXT NOT NULL,
                options_json TEXT NULL,
                correct_option_ids_json TEXT NULL,
                true_false_items_json TEXT NULL,
                dynamic_vars_json TEXT NULL,
                numerical_formula TEXT NULL,
                numerical_unit TEXT NULL,
                tolerance REAL NOT NULL DEFAULT 0.01,
                sample_answer TEXT NULL,
                grading_rubric_json TEXT NULL,
                max_chars INTEGER NULL,
                ai_honeypot_text TEXT NULL,
                ai_honeypot_option_id TEXT NULL,
                ai_honeypot_keyword TEXT NULL,
                image_url TEXT NULL,
                explanation TEXT NULL,
                clo_code TEXT NOT NULL DEFAULT '',
                bloom_level TEXT NOT NULL DEFAULT '',
                points REAL NOT NULL DEFAULT 1.0
            )",
            "CREATE INDEX IF NOT EXISTS idx_q_course_cat ON questions(course_id, chapter_category)",
            "CREATE TABLE IF NOT EXISTS exams (
                id TEXT PRIMARY KEY,
                course_id TEXT NOT NULL,
                title TEXT NOT NULL,
                room_pin TEXT NOT NULL,
                unlock_pin TEXT NOT NULL DEFAULT '8888',
                instructor_email TEXT NOT NULL DEFAULT '',
                duration_minutes INTEGER NOT NULL DEFAULT 45,
                chapter_matrix_json TEXT NULL,
                pinned_question_ids_json TEXT NULL,
                shuffle_questions INTEGER NOT NULL DEFAULT 1,
                shuffle_mode TEXT NOT NULL DEFAULT 'BY_CHAPTER',
                shuffle_options INTEGER NOT NULL DEFAULT 1,
                max_leave_count INTEGER NOT NULL DEFAULT 3,
                max_away_seconds INTEGER NOT NULL DEFAULT 25,
                grace_period_ms INTEGER NOT NULL DEFAULT 2000,
                one_way_mode INTEGER NOT NULL DEFAULT 0,
                per_question_seconds INTEGER NOT NULL DEFAULT 0,
                canvas_anti_ocr INTEGER NOT NULL DEFAULT 1,
                email_delivery_mode TEXT NOT NULL DEFAULT 'IMMEDIATE',
                roster_whitelist_json TEXT NULL,
                roster_entries_json TEXT NULL,
                status TEXT NOT NULL DEFAULT 'DRAFT',
                report_sent_status TEXT NOT NULL DEFAULT 'PENDING',
                report_sent_at TEXT NULL,
                created_at TEXT NOT NULL
            )",
            "CREATE TABLE IF NOT EXISTS exam_attempts (
                id TEXT PRIMARY KEY,
                exam_id TEXT NOT NULL,
                student_code TEXT NOT NULL,
                student_name TEXT NOT NULL,
                student_email TEXT NOT NULL,
                class_name TEXT DEFAULT '',
                device_token TEXT NOT NULL,
                device_label TEXT NULL,
                location_lat REAL NULL,
                location_lng REAL NULL,
                location_accuracy REAL NULL,
                login_devices_json TEXT NULL,
                assigned_questions_json TEXT NOT NULL,
                flagged_question_ids_json TEXT NULL,
                status TEXT NOT NULL DEFAULT 'IN_PROGRESS',
                current_question_index INTEGER NOT NULL DEFAULT 0,
                leave_count INTEGER NOT NULL DEFAULT 0,
                extra_leave_allowance INTEGER NOT NULL DEFAULT 0,
                minor_blur_count INTEGER NOT NULL DEFAULT 0,
                total_away_seconds INTEGER NOT NULL DEFAULT 0,
                locked_at TEXT NULL,
                locked_wait_seconds INTEGER NOT NULL DEFAULT 0,
                bonus_seconds INTEGER NOT NULL DEFAULT 0,
                unlock_request_note TEXT NULL,
                integrity_score INTEGER NOT NULL DEFAULT 100,
                ai_flag INTEGER NOT NULL DEFAULT 0,
                ai_flag_reason TEXT NULL,
                auto_score REAL NOT NULL DEFAULT 0,
                essay_score REAL NOT NULL DEFAULT 0,
                total_score REAL NOT NULL DEFAULT 0,
                max_total_score REAL NOT NULL DEFAULT 10,
                scale10_score REAL NOT NULL DEFAULT 0,
                email_sent_status TEXT NOT NULL DEFAULT 'PENDING',
                email_sent_at TEXT NULL,
                email_edit_count INTEGER NOT NULL DEFAULT 0,
                started_at TEXT NOT NULL,
                submitted_at TEXT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_att_exam ON exam_attempts(exam_id)",
            "CREATE INDEX IF NOT EXISTS idx_att_student ON exam_attempts(exam_id, student_code)",
            "CREATE TABLE IF NOT EXISTS attempt_answers (
                id TEXT PRIMARY KEY,
                attempt_id TEXT NOT NULL,
                question_id TEXT NOT NULL,
                chapter_category TEXT NOT NULL DEFAULT '',
                rendered_seed_vars TEXT NULL,
                answer_payload TEXT NULL,
                keystroke_telemetry TEXT NULL,
                is_correct INTEGER NULL,
                max_points REAL NOT NULL DEFAULT 1.0,
                earned_points REAL NOT NULL DEFAULT 0,
                grading_feedback TEXT NULL,
                grading_status TEXT NOT NULL DEFAULT 'AUTO',
                rubric_breakdown_json TEXT NULL,
                matched_highlights_json TEXT NULL,
                blocked_highlights_json TEXT NULL,
                honeypot_triggered INTEGER NOT NULL DEFAULT 0,
                UNIQUE(attempt_id, question_id)
            )",
            "CREATE INDEX IF NOT EXISTS idx_ans_att ON attempt_answers(attempt_id)",
            "CREATE TABLE IF NOT EXISTS violation_logs (
                id TEXT PRIMARY KEY,
                attempt_id TEXT NOT NULL,
                severity TEXT NOT NULL DEFAULT 'MAJOR_LEAVE',
                event_type TEXT NOT NULL,
                duration_seconds INTEGER NOT NULL DEFAULT 0,
                detail TEXT NULL,
                occurred_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_vlogs_att ON violation_logs(attempt_id)",
            "CREATE TABLE IF NOT EXISTS email_queue (
                id TEXT PRIMARY KEY,
                recipient TEXT NOT NULL,
                subject TEXT NOT NULL,
                body_html TEXT NOT NULL,
                csv_attachment TEXT NULL,
                csv_filename TEXT NULL,
                kind TEXT NOT NULL DEFAULT 'STUDENT_SCORE',
                status TEXT NOT NULL DEFAULT 'PENDING',
                summary TEXT NULL,
                error_message TEXT NULL,
                created_at TEXT NOT NULL,
                sent_at TEXT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_email_status ON email_queue(status)",
            "CREATE TABLE IF NOT EXISTS demo_mailer_quota (
                id TEXT PRIMARY KEY,
                browser_id TEXT NOT NULL,
                ip_address TEXT NOT NULL,
                recipient TEXT NOT NULL,
                test_date TEXT NOT NULL,
                created_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_demo_mailer_browser_date ON demo_mailer_quota(browser_id, test_date)",
            "CREATE INDEX IF NOT EXISTS idx_demo_mailer_ip_date ON demo_mailer_quota(ip_address, test_date)",
            "CREATE INDEX IF NOT EXISTS idx_demo_mailer_recipient_date ON demo_mailer_quota(recipient, test_date)",
            "CREATE TABLE IF NOT EXISTS used_captcha_nonces (
                nonce TEXT PRIMARY KEY,
                used_at INTEGER NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_captcha_used_at ON used_captcha_nonces(used_at)",
        ];
    }

    foreach ($statements as $sql) {
        $pdo->exec($sql);
    }

    // Safe idempotent migrations for existing SQLite / MySQL tables
    if ($driver !== 'mysql') {
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS instructors (
                id TEXT PRIMARY KEY,
                email TEXT NOT NULL UNIQUE,
                full_name TEXT NOT NULL,
                password_hash TEXT NULL,
                google_sub TEXT NULL,
                avatar_url TEXT NULL,
                auth_provider TEXT NOT NULL DEFAULT 'LOCAL',
                status TEXT NOT NULL DEFAULT 'ACTIVE',
                created_at TEXT NOT NULL,
                last_login_at TEXT NULL
            )"
        );
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_inst_google ON instructors(google_sub)");
    }

    try {
        $shiftTables = $driver === 'mysql'
            ? [
                "CREATE TABLE IF NOT EXISTS exam_shifts (
                    id VARCHAR(64) PRIMARY KEY,
                    exam_id VARCHAR(64) NOT NULL,
                    owner_id VARCHAR(64) NOT NULL DEFAULT 'SYSTEM_DEMO',
                    title VARCHAR(255) NOT NULL,
                    room_pin VARCHAR(32) NOT NULL,
                    unlock_pin VARCHAR(32) NOT NULL DEFAULT '8888',
                    status VARCHAR(32) NOT NULL DEFAULT 'DRAFT',
                    roster_whitelist_json LONGTEXT NULL,
                    roster_entries_json LONGTEXT NULL,
                    report_sent_status VARCHAR(32) NOT NULL DEFAULT 'PENDING',
                    report_sent_at VARCHAR(40) NULL,
                    created_at VARCHAR(40) NOT NULL,
                    INDEX idx_shifts_exam (exam_id),
                    INDEX idx_shifts_pin (room_pin)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                "CREATE TABLE IF NOT EXISTS schema_migrations (
                    version VARCHAR(64) PRIMARY KEY,
                    applied_at VARCHAR(40) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            ]
            : [
                "CREATE TABLE IF NOT EXISTS exam_shifts (
                    id TEXT PRIMARY KEY,
                    exam_id TEXT NOT NULL,
                    owner_id TEXT NOT NULL DEFAULT 'SYSTEM_DEMO',
                    title TEXT NOT NULL,
                    room_pin TEXT NOT NULL,
                    unlock_pin TEXT NOT NULL DEFAULT '8888',
                    status TEXT NOT NULL DEFAULT 'DRAFT',
                    roster_whitelist_json TEXT NULL,
                    roster_entries_json TEXT NULL,
                    report_sent_status TEXT NOT NULL DEFAULT 'PENDING',
                    report_sent_at TEXT NULL,
                    created_at TEXT NOT NULL
                )",
                "CREATE INDEX IF NOT EXISTS idx_shifts_exam ON exam_shifts(exam_id)",
                "CREATE INDEX IF NOT EXISTS idx_shifts_pin ON exam_shifts(room_pin)",
                "CREATE TABLE IF NOT EXISTS schema_migrations (
                    version TEXT PRIMARY KEY,
                    applied_at TEXT NOT NULL
                )"
            ];
        foreach ($shiftTables as $sql) {
            $pdo->exec($sql);
        }
        unset($shiftTables);
    } catch (Throwable) {
        // Non-fatal
    }

    // Smart QR Attendance tables
    try {
        $attendanceTables = $driver === 'mysql'
            ? [
                "CREATE TABLE IF NOT EXISTS attendance_classes (
                    id VARCHAR(64) PRIMARY KEY,
                    owner_id VARCHAR(64) NOT NULL DEFAULT 'SYSTEM_DEMO',
                    course_id VARCHAR(64) NULL,
                    class_code VARCHAR(64) NOT NULL DEFAULT '',
                    title VARCHAR(255) NOT NULL,
                    semester VARCHAR(64) NOT NULL DEFAULT '',
                    credits INT NOT NULL DEFAULT 3,
                    instructor_name VARCHAR(160) NOT NULL DEFAULT '',
                    roster_entries_json LONGTEXT NULL,
                    created_at VARCHAR(40) NOT NULL,
                    INDEX idx_att_cls_owner (owner_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                "CREATE TABLE IF NOT EXISTS attendance_sessions (
                    id VARCHAR(64) PRIMARY KEY,
                    class_id VARCHAR(64) NOT NULL,
                    owner_id VARCHAR(64) NOT NULL DEFAULT 'SYSTEM_DEMO',
                    title VARCHAR(255) NOT NULL,
                    session_date VARCHAR(20) NOT NULL DEFAULT '',
                    periods_count INT NOT NULL DEFAULT 3,
                    checkin_pin VARCHAR(16) NOT NULL,
                    session_passcode VARCHAR(32) NULL,
                    qr_secret VARCHAR(64) NOT NULL DEFAULT '',
                    rotate_qr_seconds INT NOT NULL DEFAULT 0,
                    status VARCHAR(32) NOT NULL DEFAULT 'OPEN',
                    require_roster_match TINYINT(1) NOT NULL DEFAULT 1,
                    require_gps TINYINT(1) NOT NULL DEFAULT 1,
                    block_duplicate_device TINYINT(1) NOT NULL DEFAULT 1,
                    instructor_lat DOUBLE NULL,
                    instructor_lng DOUBLE NULL,
                    max_distance_meters INT NOT NULL DEFAULT 200,
                    late_after_minutes INT NOT NULL DEFAULT 15,
                    opened_at VARCHAR(40) NOT NULL,
                    closed_at VARCHAR(40) NULL,
                    created_at VARCHAR(40) NOT NULL,
                    INDEX idx_att_ses_cls (class_id),
                    INDEX idx_att_ses_pin (checkin_pin)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                "CREATE TABLE IF NOT EXISTS attendance_records (
                    id VARCHAR(64) PRIMARY KEY,
                    session_id VARCHAR(64) NOT NULL,
                    student_code VARCHAR(64) NOT NULL,
                    student_name VARCHAR(255) NOT NULL,
                    last_name VARCHAR(160) NOT NULL DEFAULT '',
                    first_name VARCHAR(80) NOT NULL DEFAULT '',
                    gender VARCHAR(32) NOT NULL DEFAULT '',
                    dob VARCHAR(32) NOT NULL DEFAULT '',
                    class_name VARCHAR(128) NOT NULL DEFAULT '',
                    attendance_status VARCHAR(32) NOT NULL DEFAULT 'ABSENT_UNEXCUSED',
                    note TEXT NULL,
                    check_in_source VARCHAR(32) NOT NULL DEFAULT 'MANUAL_ADMIN',
                    device_token VARCHAR(128) NULL,
                    browser_id VARCHAR(128) NULL,
                    hardware_fingerprint VARCHAR(128) NULL,
                    device_label VARCHAR(160) NULL,
                    ip_address VARCHAR(64) NULL,
                    location_lat DOUBLE NULL,
                    location_lng DOUBLE NULL,
                    location_accuracy DOUBLE NULL,
                    distance_meters INT NULL,
                    device_flag VARCHAR(64) NULL,
                    location_flag VARCHAR(64) NULL,
                    checked_in_at VARCHAR(40) NULL,
                    updated_at VARCHAR(40) NOT NULL,
                    UNIQUE KEY uq_att_ses_stu (session_id, student_code),
                    INDEX idx_att_rec_ses (session_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                "CREATE TABLE IF NOT EXISTS class_point_ledger (
                    id VARCHAR(64) PRIMARY KEY,
                    owner_id VARCHAR(64) NOT NULL,
                    class_id VARCHAR(64) NOT NULL,
                    student_code VARCHAR(64) NOT NULL,
                    student_name VARCHAR(255) NOT NULL,
                    source_type VARCHAR(32) NOT NULL DEFAULT 'MINIGAME',
                    source_id VARCHAR(64) NOT NULL DEFAULT '',
                    source_title VARCHAR(255) NOT NULL DEFAULT '',
                    point_type VARCHAR(16) NOT NULL DEFAULT 'REWARD',
                    delta_points DOUBLE NOT NULL DEFAULT 0,
                    reason VARCHAR(255) NOT NULL DEFAULT '',
                    occurred_date VARCHAR(10) NOT NULL,
                    created_at VARCHAR(40) NOT NULL,
                    INDEX idx_cpl_owner_cls (owner_id, class_id),
                    INDEX idx_cpl_cls_date (class_id, occurred_date),
                    INDEX idx_cpl_cls_stu (class_id, student_code)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                "CREATE TABLE IF NOT EXISTS gradebook_configs (
                    id VARCHAR(64) PRIMARY KEY,
                    owner_id VARCHAR(64) NOT NULL DEFAULT 'SYSTEM_DEMO',
                    class_id VARCHAR(64) NOT NULL,
                    config_json LONGTEXT NOT NULL,
                    updated_at VARCHAR(40) NOT NULL,
                    UNIQUE KEY uq_gb_owner_cls (owner_id, class_id),
                    INDEX idx_gb_class (class_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                "CREATE TABLE IF NOT EXISTS peer_sessions (
                    id VARCHAR(64) PRIMARY KEY,
                    owner_id VARCHAR(64) NOT NULL DEFAULT 'SYSTEM_DEMO',
                    class_id VARCHAR(64) NULL,
                    title VARCHAR(255) NOT NULL,
                    room_pin VARCHAR(16) NOT NULL,
                    rubric_json LONGTEXT NOT NULL,
                    groups_json LONGTEXT NOT NULL,
                    teacher_weight INT NOT NULL DEFAULT 70,
                    outlier_trim TINYINT(1) NOT NULL DEFAULT 1,
                    active_group_id VARCHAR(64) NULL,
                    status VARCHAR(24) NOT NULL DEFAULT 'OPEN',
                    created_at VARCHAR(40) NOT NULL,
                    updated_at VARCHAR(40) NOT NULL,
                    INDEX idx_peer_pin (room_pin),
                    INDEX idx_peer_owner (owner_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                "CREATE TABLE IF NOT EXISTS peer_votes (
                    id VARCHAR(64) PRIMARY KEY,
                    session_id VARCHAR(64) NOT NULL,
                    group_id VARCHAR(64) NOT NULL,
                    voter_code VARCHAR(64) NOT NULL,
                    voter_name VARCHAR(160) NOT NULL DEFAULT '',
                    device_token VARCHAR(128) NOT NULL,
                    scores_json LONGTEXT NOT NULL,
                    question_text TEXT NULL,
                    created_at VARCHAR(40) NOT NULL,
                    INDEX idx_pv2_sess_grp (session_id, group_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                "CREATE TABLE IF NOT EXISTS peer_contributions (
                    id VARCHAR(64) PRIMARY KEY,
                    session_id VARCHAR(64) NOT NULL,
                    group_id VARCHAR(64) NOT NULL,
                    rater_code VARCHAR(64) NOT NULL,
                    allocations_json LONGTEXT NOT NULL,
                    note TEXT NULL,
                    created_at VARCHAR(40) NOT NULL,
                    INDEX idx_pc_sess_grp (session_id, group_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            ]
            : [
                "CREATE TABLE IF NOT EXISTS attendance_classes (
                    id TEXT PRIMARY KEY,
                    owner_id TEXT NOT NULL DEFAULT 'SYSTEM_DEMO',
                    course_id TEXT NULL,
                    class_code TEXT NOT NULL DEFAULT '',
                    title TEXT NOT NULL,
                    semester TEXT NOT NULL DEFAULT '',
                    credits INTEGER NOT NULL DEFAULT 3,
                    instructor_name TEXT NOT NULL DEFAULT '',
                    roster_entries_json TEXT NULL,
                    created_at TEXT NOT NULL
                )",
                "CREATE INDEX IF NOT EXISTS idx_att_cls_owner ON attendance_classes(owner_id)",
                "CREATE TABLE IF NOT EXISTS attendance_sessions (
                    id TEXT PRIMARY KEY,
                    class_id TEXT NOT NULL,
                    owner_id TEXT NOT NULL DEFAULT 'SYSTEM_DEMO',
                    title TEXT NOT NULL,
                    session_date TEXT NOT NULL DEFAULT '',
                    periods_count INTEGER NOT NULL DEFAULT 3,
                    checkin_pin TEXT NOT NULL,
                    session_passcode TEXT NULL,
                    qr_secret TEXT NOT NULL DEFAULT '',
                    rotate_qr_seconds INTEGER NOT NULL DEFAULT 0,
                    status TEXT NOT NULL DEFAULT 'OPEN',
                    require_roster_match INTEGER NOT NULL DEFAULT 1,
                    require_gps INTEGER NOT NULL DEFAULT 1,
                    block_duplicate_device INTEGER NOT NULL DEFAULT 1,
                    instructor_lat REAL NULL,
                    instructor_lng REAL NULL,
                    max_distance_meters INTEGER NOT NULL DEFAULT 200,
                    late_after_minutes INTEGER NOT NULL DEFAULT 15,
                    opened_at TEXT NOT NULL,
                    closed_at TEXT NULL,
                    created_at TEXT NOT NULL
                )",
                "CREATE INDEX IF NOT EXISTS idx_att_ses_cls ON attendance_sessions(class_id)",
                "CREATE INDEX IF NOT EXISTS idx_att_ses_pin ON attendance_sessions(checkin_pin)",
                "CREATE TABLE IF NOT EXISTS attendance_records (
                    id TEXT PRIMARY KEY,
                    session_id TEXT NOT NULL,
                    student_code TEXT NOT NULL,
                    student_name TEXT NOT NULL,
                    last_name TEXT NOT NULL DEFAULT '',
                    first_name TEXT NOT NULL DEFAULT '',
                    gender TEXT NOT NULL DEFAULT '',
                    dob TEXT NOT NULL DEFAULT '',
                    class_name TEXT NOT NULL DEFAULT '',
                    attendance_status TEXT NOT NULL DEFAULT 'ABSENT_UNEXCUSED',
                    note TEXT NULL,
                    check_in_source TEXT NOT NULL DEFAULT 'MANUAL_ADMIN',
                    device_token TEXT NULL,
                    browser_id TEXT NULL,
                    hardware_fingerprint TEXT NULL,
                    device_label TEXT NULL,
                    ip_address TEXT NULL,
                    location_lat REAL NULL,
                    location_lng REAL NULL,
                    location_accuracy REAL NULL,
                    distance_meters INTEGER NULL,
                    device_flag TEXT NULL,
                    location_flag TEXT NULL,
                    checked_in_at TEXT NULL,
                    updated_at TEXT NOT NULL,
                    UNIQUE(session_id, student_code)
                )",
                "CREATE INDEX IF NOT EXISTS idx_att_rec_ses ON attendance_records(session_id)",
                "CREATE TABLE IF NOT EXISTS class_point_ledger (
                    id TEXT PRIMARY KEY,
                    owner_id TEXT NOT NULL,
                    class_id TEXT NOT NULL,
                    student_code TEXT NOT NULL,
                    student_name TEXT NOT NULL,
                    source_type TEXT NOT NULL DEFAULT 'MINIGAME',
                    source_id TEXT NOT NULL DEFAULT '',
                    source_title TEXT NOT NULL DEFAULT '',
                    point_type TEXT NOT NULL DEFAULT 'REWARD',
                    delta_points REAL NOT NULL DEFAULT 0,
                    reason TEXT NOT NULL DEFAULT '',
                    occurred_date TEXT NOT NULL,
                    created_at TEXT NOT NULL
                )",
                "CREATE INDEX IF NOT EXISTS idx_cpl_owner_cls ON class_point_ledger(owner_id, class_id)",
                "CREATE INDEX IF NOT EXISTS idx_cpl_cls_date ON class_point_ledger(class_id, occurred_date)",
                "CREATE INDEX IF NOT EXISTS idx_cpl_cls_stu ON class_point_ledger(class_id, student_code)",
                "CREATE TABLE IF NOT EXISTS gradebook_configs (
                    id TEXT PRIMARY KEY,
                    owner_id TEXT NOT NULL DEFAULT 'SYSTEM_DEMO',
                    class_id TEXT NOT NULL,
                    config_json TEXT NOT NULL,
                    updated_at TEXT NOT NULL,
                    UNIQUE(owner_id, class_id)
                )",
                "CREATE INDEX IF NOT EXISTS idx_gb_class ON gradebook_configs(class_id)",
                "CREATE TABLE IF NOT EXISTS peer_sessions (
                    id TEXT PRIMARY KEY,
                    owner_id TEXT NOT NULL DEFAULT 'SYSTEM_DEMO',
                    class_id TEXT NULL,
                    title TEXT NOT NULL,
                    room_pin TEXT NOT NULL,
                    rubric_json TEXT NOT NULL,
                    groups_json TEXT NOT NULL,
                    teacher_weight INTEGER NOT NULL DEFAULT 70,
                    outlier_trim INTEGER NOT NULL DEFAULT 1,
                    active_group_id TEXT NULL,
                    status TEXT NOT NULL DEFAULT 'OPEN',
                    created_at TEXT NOT NULL,
                    updated_at TEXT NOT NULL
                )",
                "CREATE INDEX IF NOT EXISTS idx_peer_pin ON peer_sessions(room_pin)",
                "CREATE INDEX IF NOT EXISTS idx_peer_owner ON peer_sessions(owner_id)",
                "CREATE TABLE IF NOT EXISTS peer_votes (
                    id TEXT PRIMARY KEY,
                    session_id TEXT NOT NULL,
                    group_id TEXT NOT NULL,
                    voter_code TEXT NOT NULL,
                    voter_name TEXT NOT NULL DEFAULT '',
                    device_token TEXT NOT NULL,
                    scores_json TEXT NOT NULL,
                    question_text TEXT NULL,
                    created_at TEXT NOT NULL
                )",
                "CREATE INDEX IF NOT EXISTS idx_pv2_sess_grp ON peer_votes(session_id, group_id)",
                "CREATE TABLE IF NOT EXISTS peer_contributions (
                    id TEXT PRIMARY KEY,
                    session_id TEXT NOT NULL,
                    group_id TEXT NOT NULL,
                    rater_code TEXT NOT NULL,
                    allocations_json TEXT NOT NULL,
                    note TEXT NULL,
                    created_at TEXT NOT NULL
                )",
                "CREATE INDEX IF NOT EXISTS idx_pc_sess_grp ON peer_contributions(session_id, group_id)"
            ];
        foreach ($attendanceTables as $sql) {
            $pdo->exec($sql);
        }
        unset($attendanceTables);
    } catch (Throwable) {
        // Non-fatal
    }

    $ownerMigrations = $driver === 'mysql'
        ? [
            "ALTER TABLE courses ADD COLUMN owner_id VARCHAR(64) NOT NULL DEFAULT 'SYSTEM_DEMO'",
            "ALTER TABLE questions ADD COLUMN owner_id VARCHAR(64) NOT NULL DEFAULT 'SYSTEM_DEMO'",
            "ALTER TABLE exams ADD COLUMN owner_id VARCHAR(64) NOT NULL DEFAULT 'SYSTEM_DEMO'",
            "ALTER TABLE exams ADD COLUMN roster_entries_json LONGTEXT NULL",
            "ALTER TABLE exam_attempts ADD COLUMN device_label VARCHAR(160) NULL",
            "ALTER TABLE exam_attempts ADD COLUMN location_lat DOUBLE NULL",
            "ALTER TABLE exam_attempts ADD COLUMN location_lng DOUBLE NULL",
            "ALTER TABLE exam_attempts ADD COLUMN location_accuracy DOUBLE NULL",
            "ALTER TABLE exam_attempts ADD COLUMN login_devices_json LONGTEXT NULL",
            "ALTER TABLE exam_attempts ADD COLUMN shift_id VARCHAR(64) NULL",
            "ALTER TABLE questions ADD COLUMN blank_slots_json LONGTEXT NULL",
            "ALTER TABLE questions ADD COLUMN blank_all_or_nothing TINYINT(1) NOT NULL DEFAULT 0",
            "ALTER TABLE questions ADD COLUMN variant_group VARCHAR(120) NULL",
            "ALTER TABLE exams ADD COLUMN allow_review_after_submit TINYINT(1) NOT NULL DEFAULT 0",
            "ALTER TABLE exams ADD COLUMN require_fullscreen TINYINT(1) NOT NULL DEFAULT 0",
            "ALTER TABLE exams ADD COLUMN late_entry_minutes INT NOT NULL DEFAULT 0",
            "ALTER TABLE exams ADD COLUMN scheduled_start_at VARCHAR(40) NULL",
            "ALTER TABLE exams ADD COLUMN scheduled_end_at VARCHAR(40) NULL",
            "ALTER TABLE exam_shifts ADD COLUMN late_entry_minutes INT NOT NULL DEFAULT 0",
            "ALTER TABLE exam_shifts ADD COLUMN scheduled_start_at VARCHAR(40) NULL",
            "ALTER TABLE exam_shifts ADD COLUMN scheduled_end_at VARCHAR(40) NULL",
            "ALTER TABLE questions ADD COLUMN image_url MEDIUMTEXT NULL",
            "ALTER TABLE questions ADD COLUMN explanation TEXT NULL",
            "ALTER TABLE questions ADD COLUMN clo_code VARCHAR(32) NOT NULL DEFAULT ''",
            "ALTER TABLE questions ADD COLUMN bloom_level VARCHAR(24) NOT NULL DEFAULT ''",
            "ALTER TABLE exams ADD COLUMN exam_mode VARCHAR(24) NOT NULL DEFAULT 'PROCTORED'",
            "ALTER TABLE exams ADD COLUMN max_attempts INT NOT NULL DEFAULT 1",
            "ALTER TABLE exams ADD COLUMN score_policy VARCHAR(24) NOT NULL DEFAULT 'HIGHEST'",
            "ALTER TABLE exams ADD COLUMN pass_score DOUBLE NOT NULL DEFAULT 5.0",
            "ALTER TABLE exams ADD COLUMN disable_anti_cheat TINYINT(1) NOT NULL DEFAULT 0",
        ]
        : [
            "ALTER TABLE courses ADD COLUMN owner_id TEXT NOT NULL DEFAULT 'SYSTEM_DEMO'",
            "ALTER TABLE questions ADD COLUMN owner_id TEXT NOT NULL DEFAULT 'SYSTEM_DEMO'",
            "ALTER TABLE exams ADD COLUMN owner_id TEXT NOT NULL DEFAULT 'SYSTEM_DEMO'",
            "ALTER TABLE exams ADD COLUMN roster_entries_json TEXT NULL",
            "ALTER TABLE exam_attempts ADD COLUMN device_label TEXT NULL",
            "ALTER TABLE exam_attempts ADD COLUMN location_lat REAL NULL",
            "ALTER TABLE exam_attempts ADD COLUMN location_lng REAL NULL",
            "ALTER TABLE exam_attempts ADD COLUMN location_accuracy REAL NULL",
            "ALTER TABLE exam_attempts ADD COLUMN login_devices_json TEXT NULL",
            "ALTER TABLE exam_attempts ADD COLUMN shift_id TEXT NULL",
            "ALTER TABLE questions ADD COLUMN blank_slots_json TEXT NULL",
            "ALTER TABLE questions ADD COLUMN blank_all_or_nothing INTEGER NOT NULL DEFAULT 0",
            "ALTER TABLE questions ADD COLUMN variant_group TEXT NULL",
            "ALTER TABLE exams ADD COLUMN allow_review_after_submit INTEGER NOT NULL DEFAULT 0",
            "ALTER TABLE exams ADD COLUMN require_fullscreen INTEGER NOT NULL DEFAULT 0",
            "ALTER TABLE exams ADD COLUMN late_entry_minutes INTEGER NOT NULL DEFAULT 0",
            "ALTER TABLE exams ADD COLUMN scheduled_start_at TEXT NULL",
            "ALTER TABLE exams ADD COLUMN scheduled_end_at TEXT NULL",
            "ALTER TABLE exam_shifts ADD COLUMN late_entry_minutes INTEGER NOT NULL DEFAULT 0",
            "ALTER TABLE exam_shifts ADD COLUMN scheduled_start_at TEXT NULL",
            "ALTER TABLE exam_shifts ADD COLUMN scheduled_end_at TEXT NULL",
            "ALTER TABLE questions ADD COLUMN image_url TEXT NULL",
            "ALTER TABLE questions ADD COLUMN explanation TEXT NULL",
            "ALTER TABLE questions ADD COLUMN clo_code TEXT NOT NULL DEFAULT ''",
            "ALTER TABLE questions ADD COLUMN bloom_level TEXT NOT NULL DEFAULT ''",
            "ALTER TABLE exams ADD COLUMN exam_mode TEXT NOT NULL DEFAULT 'PROCTORED'",
            "ALTER TABLE exams ADD COLUMN max_attempts INTEGER NOT NULL DEFAULT 1",
            "ALTER TABLE exams ADD COLUMN score_policy TEXT NOT NULL DEFAULT 'HIGHEST'",
            "ALTER TABLE exams ADD COLUMN pass_score REAL NOT NULL DEFAULT 5.0",
            "ALTER TABLE exams ADD COLUMN disable_anti_cheat INTEGER NOT NULL DEFAULT 0",
        ];
    foreach ($ownerMigrations as $alterSql) {
        try {
            $pdo->exec($alterSql);
        } catch (Throwable) {
            // Column already exists
        }
    }

    // Versioned schema_migrations tracking table (prevents future column/backfill drift)
    try {
        if ($driver === 'mysql') {
            $pdo->exec(
                "CREATE TABLE IF NOT EXISTS schema_migrations (
                    version VARCHAR(64) PRIMARY KEY,
                    applied_at VARCHAR(40) NOT NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            );
            $pdo->prepare("INSERT IGNORE INTO schema_migrations (version, applied_at) VALUES (:v, :at)")
                ->execute([':v' => 'v2026_11_16_01_fill_blank_and_review', ':at' => nowIso()]);
        } else {
            $pdo->exec(
                "CREATE TABLE IF NOT EXISTS schema_migrations (
                    version TEXT PRIMARY KEY,
                    applied_at TEXT NOT NULL
                )"
            );
            $pdo->prepare("INSERT OR IGNORE INTO schema_migrations (version, applied_at) VALUES (:v, :at)")
                ->execute([':v' => 'v2026_11_16_01_fill_blank_and_review', ':at' => nowIso()]);
        }

        // One-time backfill: create 1 exam_shift per existing exam and link exam_attempts.shift_id
        $hasShiftMig = (bool) $pdo->query("SELECT 1 FROM schema_migrations WHERE version = 'v2026_11_16_02_exam_shifts' LIMIT 1")->fetchColumn();
        if (!$hasShiftMig) {
            $allExams = $pdo->query('SELECT * FROM exams')->fetchAll();
            $insShiftSql = $driver === 'mysql'
                ? 'INSERT IGNORE INTO exam_shifts (id, exam_id, owner_id, title, room_pin, unlock_pin, status, roster_whitelist_json, roster_entries_json, report_sent_status, report_sent_at, created_at)
                   VALUES (:id, :exam_id, :owner_id, :title, :room_pin, :unlock_pin, :status, :rw, :re, :rss, :rsa, :ca)'
                : 'INSERT OR IGNORE INTO exam_shifts (id, exam_id, owner_id, title, room_pin, unlock_pin, status, roster_whitelist_json, roster_entries_json, report_sent_status, report_sent_at, created_at)
                   VALUES (:id, :exam_id, :owner_id, :title, :room_pin, :unlock_pin, :status, :rw, :re, :rss, :rsa, :ca)';
            $insShift = $pdo->prepare($insShiftSql);
            foreach ($allExams as $ex) {
                $sid = 'shift_' . (string) $ex['id'];
                $insShift->execute([
                    ':id' => $sid,
                    ':exam_id' => (string) $ex['id'],
                    ':owner_id' => (string) ($ex['owner_id'] ?? 'SYSTEM_DEMO'),
                    ':title' => (string) ($ex['title'] ?? 'Ca thi 1'),
                    ':room_pin' => (string) ($ex['room_pin'] ?? ''),
                    ':unlock_pin' => (string) ($ex['unlock_pin'] ?? '8888'),
                    ':status' => (string) ($ex['status'] ?? 'DRAFT'),
                    ':rw' => $ex['roster_whitelist_json'] ?? '[]',
                    ':re' => $ex['roster_entries_json'] ?? '[]',
                    ':rss' => (string) ($ex['report_sent_status'] ?? 'PENDING'),
                    ':rsa' => $ex['report_sent_at'] ?? null,
                    ':ca' => (string) ($ex['created_at'] ?? nowIso()),
                ]);
                $pdo->prepare('UPDATE exam_attempts SET shift_id = :sid WHERE exam_id = :eid AND (shift_id IS NULL OR shift_id = \'\')')
                    ->execute([':sid' => $sid, ':eid' => (string) $ex['id']]);
            }
            $migSql = $driver === 'mysql'
                ? 'INSERT IGNORE INTO schema_migrations (version, applied_at) VALUES (:v, :at)'
                : 'INSERT OR IGNORE INTO schema_migrations (version, applied_at) VALUES (:v, :at)';
            $pdo->prepare($migSql)->execute([':v' => 'v2026_11_16_02_exam_shifts', ':at' => nowIso()]);
        }
    } catch (Throwable) {
        // Non-fatal
    }

    // Drop legacy UNIQUE index on exams.room_pin so multiple courses/exams may share a PIN
    try {
        if ($driver === 'mysql') {
            $idxRows = $pdo->query("SHOW INDEX FROM exams WHERE Column_name = 'room_pin' AND Non_unique = 0")->fetchAll();
            foreach ($idxRows as $idxRow) {
                $keyName = preg_replace('/[^a-zA-Z0-9_]/', '', (string) ($idxRow['Key_name'] ?? ''));
                if ($keyName !== '' && strtoupper($keyName) !== 'PRIMARY') {
                    $pdo->exec("ALTER TABLE exams DROP INDEX `$keyName`");
                }
            }
            $hasNonUnique = $pdo->query("SHOW INDEX FROM exams WHERE Key_name = 'idx_exams_pin'")->fetch();
            if (!$hasNonUnique) {
                $pdo->exec('CREATE INDEX idx_exams_pin ON exams(room_pin)');
            }
        } else {
            $idxList = $pdo->query("PRAGMA index_list('exams')")->fetchAll();
            $hasUniqueRoomPin = false;
            foreach ($idxList as $idx) {
                if ((int) ($idx['unique'] ?? 0) === 1) {
                    $idxName = preg_replace('/[^a-zA-Z0-9_]/', '', (string) ($idx['name'] ?? ''));
                    if ($idxName !== '') {
                        $cols = $pdo->query("PRAGMA index_info('$idxName')")->fetchAll();
                        foreach ($cols as $c) {
                            if (($c['name'] ?? '') === 'room_pin') {
                                $hasUniqueRoomPin = true;
                            }
                        }
                    }
                }
            }
            if ($hasUniqueRoomPin) {
                $pdo->beginTransaction();
                $pdo->exec("CREATE TABLE exams_new (
                    id TEXT PRIMARY KEY,
                    course_id TEXT NOT NULL,
                    title TEXT NOT NULL,
                    room_pin TEXT NOT NULL,
                    unlock_pin TEXT NOT NULL DEFAULT '8888',
                    instructor_email TEXT NOT NULL DEFAULT '',
                    duration_minutes INTEGER NOT NULL DEFAULT 45,
                    chapter_matrix_json TEXT NULL,
                    pinned_question_ids_json TEXT NULL,
                    shuffle_questions INTEGER NOT NULL DEFAULT 1,
                    shuffle_mode TEXT NOT NULL DEFAULT 'BY_CHAPTER',
                    shuffle_options INTEGER NOT NULL DEFAULT 1,
                    max_leave_count INTEGER NOT NULL DEFAULT 3,
                    max_away_seconds INTEGER NOT NULL DEFAULT 25,
                    grace_period_ms INTEGER NOT NULL DEFAULT 2000,
                    one_way_mode INTEGER NOT NULL DEFAULT 0,
                    per_question_seconds INTEGER NOT NULL DEFAULT 0,
                    canvas_anti_ocr INTEGER NOT NULL DEFAULT 1,
                    email_delivery_mode TEXT NOT NULL DEFAULT 'IMMEDIATE',
                    roster_whitelist_json TEXT NULL,
                    status TEXT NOT NULL DEFAULT 'DRAFT',
                    report_sent_status TEXT NOT NULL DEFAULT 'PENDING',
                    report_sent_at TEXT NULL,
                    created_at TEXT NOT NULL,
                    owner_id TEXT NOT NULL DEFAULT 'SYSTEM_DEMO'
                )");
                $pdo->exec("INSERT INTO exams_new (id, course_id, title, room_pin, unlock_pin, instructor_email, duration_minutes, chapter_matrix_json, pinned_question_ids_json, shuffle_questions, shuffle_mode, shuffle_options, max_leave_count, max_away_seconds, grace_period_ms, one_way_mode, per_question_seconds, canvas_anti_ocr, email_delivery_mode, roster_whitelist_json, status, report_sent_status, report_sent_at, created_at, owner_id)
                    SELECT id, course_id, title, room_pin, unlock_pin, instructor_email, duration_minutes, chapter_matrix_json, pinned_question_ids_json, shuffle_questions, shuffle_mode, shuffle_options, max_leave_count, max_away_seconds, grace_period_ms, one_way_mode, per_question_seconds, canvas_anti_ocr, email_delivery_mode, roster_whitelist_json, status, report_sent_status, report_sent_at, created_at, COALESCE(owner_id, 'SYSTEM_DEMO') FROM exams");
                $pdo->exec('DROP TABLE exams');
                $pdo->exec('ALTER TABLE exams_new RENAME TO exams');
                $pdo->exec('CREATE INDEX IF NOT EXISTS idx_exams_pin ON exams(room_pin)');
                $pdo->commit();
            }
        }
    } catch (Throwable) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }

    require_once __DIR__ . '/seed_demo.php';
    seedDefaultEconomicsData($pdo);

    // High-concurrency composite indexes (idempotent across MySQL & SQLite)
    $scaleIndexes = [
        'CREATE INDEX idx_att_exam_shift_started ON exam_attempts(exam_id, shift_id, started_at)',
        'CREATE INDEX idx_att_shift_status ON exam_attempts(shift_id, status)',
        'CREATE INDEX idx_att_rec_sess_device ON attendance_records(session_id, device_token)',
        'CREATE INDEX idx_att_rec_sess_browser ON attendance_records(session_id, browser_id)',
        'CREATE INDEX idx_pv2_sess_grp_voter ON peer_votes(session_id, group_id, voter_code)',
        'CREATE INDEX idx_email_status_created ON email_queue(status, created_at)',
    ];
    foreach ($scaleIndexes as $idxSql) {
        try {
            $pdo->exec($idxSql);
        } catch (Throwable) {
            // Index already exists or table not yet created
        }
    }

    try {
        $markSql = $driver === 'mysql'
            ? 'INSERT IGNORE INTO schema_migrations (version, applied_at) VALUES (:v, :at)'
            : 'INSERT OR IGNORE INTO schema_migrations (version, applied_at) VALUES (:v, :at)';
        $pdo->prepare($markSql)->execute([
            ':v' => 'v2026_12_09_01_scale_indexes',
            ':at' => nowIso(),
        ]);
    } catch (Throwable) {
        // Non-fatal
    }

    $checked = true;
}


/**
 * Ensure Kahoot-style Live Game tables exist (idempotent for MySQL 8+ & SQLite WAL).
 * Kept separate from ensureExamSchema so fast game polling never runs DDL checks.
 */
function ensureGameSchema(PDO $pdo, string $driver): void
{
    static $checked = false;
    if ($checked) {
        return;
    }

    try {
        $pdo->query('SELECT id, game_pin, state_version, double_final_question, game_mode, team_names_json, host_key_hash, is_paused, paused_remaining_ms, music_theme, class_id, quiz_id FROM game_sessions LIMIT 1');
        $pdo->query('SELECT id, prev_rank, streak, is_kicked, team_name, avatar_id, powerup_type, fifty_fifty_used FROM game_players LIMIT 1');
        $pdo->query('SELECT id, answer_payload_json, earned_ratio FROM game_answers LIMIT 1');
        $pdo->query('SELECT id, owner_id, name, color_theme FROM kahoot_classes LIMIT 1');
        $pdo->query('SELECT id, class_id, owner_id, title, play_count FROM kahoot_quizzes LIMIT 1');
        $checked = true;
        return;
    } catch (Throwable) {
        // Proceed with DDL creation
    }

    if ($driver === 'mysql') {
        $statements = [
            "CREATE TABLE IF NOT EXISTS game_sessions (
                id VARCHAR(64) PRIMARY KEY,
                owner_id VARCHAR(64) NOT NULL DEFAULT 'DEMO_INSTRUCTOR',
                host_key_hash VARCHAR(64) NOT NULL DEFAULT '',
                course_id VARCHAR(64) NOT NULL DEFAULT '',
                class_id VARCHAR(64) NOT NULL DEFAULT '',
                quiz_id VARCHAR(64) NOT NULL DEFAULT '',
                title VARCHAR(255) NOT NULL,
                game_pin VARCHAR(16) NOT NULL,
                game_mode VARCHAR(16) NOT NULL DEFAULT 'CLASSIC',
                team_names_json TEXT NULL,
                music_theme VARCHAR(24) NOT NULL DEFAULT 'ENERGETIC',
                show_question_on_player TINYINT(1) NOT NULL DEFAULT 0,
                require_student_code TINYINT(1) NOT NULL DEFAULT 0,
                is_locked TINYINT(1) NOT NULL DEFAULT 0,
                is_paused TINYINT(1) NOT NULL DEFAULT 0,
                paused_remaining_ms BIGINT NOT NULL DEFAULT 0,
                double_final_question TINYINT(1) NOT NULL DEFAULT 1,
                default_time_sec INT NOT NULL DEFAULT 20,
                questions_snapshot_json LONGTEXT NOT NULL,
                state VARCHAR(32) NOT NULL DEFAULT 'LOBBY',
                current_q_index INT NOT NULL DEFAULT 0,
                question_started_at_ms BIGINT NOT NULL DEFAULT 0,
                question_ends_at_ms BIGINT NOT NULL DEFAULT 0,
                state_version INT NOT NULL DEFAULT 1,
                created_at VARCHAR(40) NOT NULL,
                INDEX idx_game_pin (game_pin),
                INDEX idx_game_owner (owner_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS game_players (
                id VARCHAR(64) PRIMARY KEY,
                session_id VARCHAR(64) NOT NULL,
                nickname VARCHAR(100) NOT NULL,
                student_code VARCHAR(64) NOT NULL DEFAULT '',
                team_name VARCHAR(64) NOT NULL DEFAULT '',
                avatar_id VARCHAR(32) NOT NULL DEFAULT 'fox',
                powerup_type VARCHAR(24) NOT NULL DEFAULT '',
                fifty_fifty_used TINYINT(1) NOT NULL DEFAULT 0,
                device_token VARCHAR(128) NOT NULL,
                score INT NOT NULL DEFAULT 0,
                prev_rank INT NOT NULL DEFAULT 0,
                streak INT NOT NULL DEFAULT 0,
                correct_count INT NOT NULL DEFAULT 0,
                is_kicked TINYINT(1) NOT NULL DEFAULT 0,
                joined_at VARCHAR(40) NOT NULL,
                INDEX idx_gp_session (session_id),
                INDEX idx_gp_device (session_id, device_token)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS game_answers (
                id VARCHAR(64) PRIMARY KEY,
                session_id VARCHAR(64) NOT NULL,
                player_id VARCHAR(64) NOT NULL,
                question_index INT NOT NULL,
                answer_payload_json TEXT NOT NULL,
                is_correct TINYINT(1) NOT NULL DEFAULT 0,
                earned_ratio DOUBLE NOT NULL DEFAULT 0,
                response_time_ms INT NOT NULL DEFAULT 0,
                points_earned INT NOT NULL DEFAULT 0,
                answered_at VARCHAR(40) NOT NULL,
                UNIQUE KEY uq_game_ans (session_id, player_id, question_index),
                INDEX idx_ga_session_q (session_id, question_index)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS kahoot_classes (
                id VARCHAR(64) PRIMARY KEY,
                owner_id VARCHAR(64) NOT NULL,
                name VARCHAR(180) NOT NULL,
                class_code VARCHAR(64) NOT NULL DEFAULT '',
                semester VARCHAR(64) NOT NULL DEFAULT '',
                color_theme VARCHAR(24) NOT NULL DEFAULT 'indigo',
                description TEXT NULL,
                created_at VARCHAR(40) NOT NULL,
                updated_at VARCHAR(40) NOT NULL,
                INDEX idx_kc_owner (owner_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS kahoot_quizzes (
                id VARCHAR(64) PRIMARY KEY,
                class_id VARCHAR(64) NOT NULL,
                owner_id VARCHAR(64) NOT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT NULL,
                game_mode VARCHAR(16) NOT NULL DEFAULT 'CLASSIC',
                team_names_json TEXT NULL,
                music_theme VARCHAR(24) NOT NULL DEFAULT 'ENERGETIC',
                show_question_on_player TINYINT(1) NOT NULL DEFAULT 1,
                require_student_code TINYINT(1) NOT NULL DEFAULT 0,
                double_final_question TINYINT(1) NOT NULL DEFAULT 1,
                default_time_sec INT NOT NULL DEFAULT 20,
                questions_json LONGTEXT NOT NULL,
                play_count INT NOT NULL DEFAULT 0,
                last_played_at VARCHAR(40) NULL,
                created_at VARCHAR(40) NOT NULL,
                updated_at VARCHAR(40) NOT NULL,
                INDEX idx_kq_class (class_id),
                INDEX idx_kq_owner (owner_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        ];
    } else {
        $statements = [
            "CREATE TABLE IF NOT EXISTS game_sessions (
                id TEXT PRIMARY KEY,
                owner_id TEXT NOT NULL DEFAULT 'DEMO_INSTRUCTOR',
                host_key_hash TEXT NOT NULL DEFAULT '',
                course_id TEXT NOT NULL DEFAULT '',
                class_id TEXT NOT NULL DEFAULT '',
                quiz_id TEXT NOT NULL DEFAULT '',
                title TEXT NOT NULL,
                game_pin TEXT NOT NULL,
                game_mode TEXT NOT NULL DEFAULT 'CLASSIC',
                team_names_json TEXT NULL,
                music_theme TEXT NOT NULL DEFAULT 'ENERGETIC',
                show_question_on_player INTEGER NOT NULL DEFAULT 0,
                require_student_code INTEGER NOT NULL DEFAULT 0,
                is_locked INTEGER NOT NULL DEFAULT 0,
                is_paused INTEGER NOT NULL DEFAULT 0,
                paused_remaining_ms INTEGER NOT NULL DEFAULT 0,
                double_final_question INTEGER NOT NULL DEFAULT 1,
                default_time_sec INTEGER NOT NULL DEFAULT 20,
                questions_snapshot_json TEXT NOT NULL,
                state TEXT NOT NULL DEFAULT 'LOBBY',
                current_q_index INTEGER NOT NULL DEFAULT 0,
                question_started_at_ms INTEGER NOT NULL DEFAULT 0,
                question_ends_at_ms INTEGER NOT NULL DEFAULT 0,
                state_version INTEGER NOT NULL DEFAULT 1,
                created_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_game_pin ON game_sessions(game_pin)",
            "CREATE INDEX IF NOT EXISTS idx_game_owner ON game_sessions(owner_id)",

            "CREATE TABLE IF NOT EXISTS game_players (
                id TEXT PRIMARY KEY,
                session_id TEXT NOT NULL,
                nickname TEXT NOT NULL,
                student_code TEXT NOT NULL DEFAULT '',
                team_name TEXT NOT NULL DEFAULT '',
                avatar_id TEXT NOT NULL DEFAULT 'fox',
                powerup_type TEXT NOT NULL DEFAULT '',
                fifty_fifty_used INTEGER NOT NULL DEFAULT 0,
                device_token TEXT NOT NULL,
                score INTEGER NOT NULL DEFAULT 0,
                prev_rank INTEGER NOT NULL DEFAULT 0,
                streak INTEGER NOT NULL DEFAULT 0,
                correct_count INTEGER NOT NULL DEFAULT 0,
                is_kicked INTEGER NOT NULL DEFAULT 0,
                joined_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_gp_session ON game_players(session_id)",
            "CREATE INDEX IF NOT EXISTS idx_gp_device ON game_players(session_id, device_token)",

            "CREATE TABLE IF NOT EXISTS game_answers (
                id TEXT PRIMARY KEY,
                session_id TEXT NOT NULL,
                player_id TEXT NOT NULL,
                question_index INTEGER NOT NULL,
                answer_payload_json TEXT NOT NULL,
                is_correct INTEGER NOT NULL DEFAULT 0,
                earned_ratio REAL NOT NULL DEFAULT 0,
                response_time_ms INTEGER NOT NULL DEFAULT 0,
                points_earned INTEGER NOT NULL DEFAULT 0,
                answered_at TEXT NOT NULL,
                UNIQUE(session_id, player_id, question_index)
            )",
            "CREATE INDEX IF NOT EXISTS idx_ga_session_q ON game_answers(session_id, question_index)",

            "CREATE TABLE IF NOT EXISTS kahoot_classes (
                id TEXT PRIMARY KEY,
                owner_id TEXT NOT NULL,
                name TEXT NOT NULL,
                class_code TEXT NOT NULL DEFAULT '',
                semester TEXT NOT NULL DEFAULT '',
                color_theme TEXT NOT NULL DEFAULT 'indigo',
                description TEXT NULL,
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_kc_owner ON kahoot_classes(owner_id)",

            "CREATE TABLE IF NOT EXISTS kahoot_quizzes (
                id TEXT PRIMARY KEY,
                class_id TEXT NOT NULL,
                owner_id TEXT NOT NULL,
                title TEXT NOT NULL,
                description TEXT NULL,
                game_mode TEXT NOT NULL DEFAULT 'CLASSIC',
                team_names_json TEXT NULL,
                music_theme TEXT NOT NULL DEFAULT 'ENERGETIC',
                show_question_on_player INTEGER NOT NULL DEFAULT 1,
                require_student_code INTEGER NOT NULL DEFAULT 0,
                double_final_question INTEGER NOT NULL DEFAULT 1,
                default_time_sec INTEGER NOT NULL DEFAULT 20,
                questions_json TEXT NOT NULL,
                play_count INTEGER NOT NULL DEFAULT 0,
                last_played_at TEXT NULL,
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_kq_class ON kahoot_quizzes(class_id)",
            "CREATE INDEX IF NOT EXISTS idx_kq_owner ON kahoot_quizzes(owner_id)",
        ];
    }

    foreach ($statements as $sql) {
        $pdo->exec($sql);
    }

    // Safe idempotent column migrations for Team Mode, Studio Host Keys, Pause, 50:50 & Class/Quiz links
    $alterStatements = $driver === 'mysql'
        ? [
            "ALTER TABLE game_sessions ADD COLUMN game_mode VARCHAR(16) NOT NULL DEFAULT 'CLASSIC'",
            "ALTER TABLE game_sessions ADD COLUMN team_names_json TEXT NULL",
            "ALTER TABLE game_sessions ADD COLUMN host_key_hash VARCHAR(64) NOT NULL DEFAULT ''",
            "ALTER TABLE game_sessions ADD COLUMN music_theme VARCHAR(24) NOT NULL DEFAULT 'ENERGETIC'",
            "ALTER TABLE game_sessions ADD COLUMN is_paused TINYINT(1) NOT NULL DEFAULT 0",
            "ALTER TABLE game_sessions ADD COLUMN paused_remaining_ms BIGINT NOT NULL DEFAULT 0",
            "ALTER TABLE game_sessions ADD COLUMN class_id VARCHAR(64) NOT NULL DEFAULT ''",
            "ALTER TABLE game_sessions ADD COLUMN quiz_id VARCHAR(64) NOT NULL DEFAULT ''",
            "ALTER TABLE game_players ADD COLUMN team_name VARCHAR(64) NOT NULL DEFAULT ''",
            "ALTER TABLE game_players ADD COLUMN avatar_id VARCHAR(32) NOT NULL DEFAULT 'fox'",
            "ALTER TABLE game_players ADD COLUMN powerup_type VARCHAR(24) NOT NULL DEFAULT ''",
            "ALTER TABLE game_players ADD COLUMN fifty_fifty_used TINYINT(1) NOT NULL DEFAULT 0",
        ]
        : [
            "ALTER TABLE game_sessions ADD COLUMN game_mode TEXT NOT NULL DEFAULT 'CLASSIC'",
            "ALTER TABLE game_sessions ADD COLUMN team_names_json TEXT NULL",
            "ALTER TABLE game_sessions ADD COLUMN host_key_hash TEXT NOT NULL DEFAULT ''",
            "ALTER TABLE game_sessions ADD COLUMN music_theme TEXT NOT NULL DEFAULT 'ENERGETIC'",
            "ALTER TABLE game_sessions ADD COLUMN is_paused INTEGER NOT NULL DEFAULT 0",
            "ALTER TABLE game_sessions ADD COLUMN paused_remaining_ms INTEGER NOT NULL DEFAULT 0",
            "ALTER TABLE game_sessions ADD COLUMN class_id TEXT NOT NULL DEFAULT ''",
            "ALTER TABLE game_sessions ADD COLUMN quiz_id TEXT NOT NULL DEFAULT ''",
            "ALTER TABLE game_players ADD COLUMN team_name TEXT NOT NULL DEFAULT ''",
            "ALTER TABLE game_players ADD COLUMN avatar_id TEXT NOT NULL DEFAULT 'fox'",
            "ALTER TABLE game_players ADD COLUMN powerup_type TEXT NOT NULL DEFAULT ''",
            "ALTER TABLE game_players ADD COLUMN fifty_fifty_used INTEGER NOT NULL DEFAULT 0",
        ];
    foreach ($alterStatements as $alter) {
        try {
            $pdo->exec($alter);
        } catch (Throwable) {
            // Column already exists
        }
    }

    $checked = true;
}

/**
 * Ensure Quick Poll Tools tables exist (idempotent for MySQL 8+ & SQLite WAL).
 * Kept separate from ensureExamSchema & ensureGameSchema so fast polling never runs unrelated DDL.
 */
function ensurePollSchema(PDO $pdo, string $driver): void
{
    static $checked = false;
    if ($checked) {
        return;
    }

    try {
        $pdo->query('SELECT id, poll_pin, theme_id, state_version, host_key_hash, expires_at FROM poll_sessions LIMIT 1');
        $pdo->query('SELECT id, session_id, question_index, device_token FROM poll_votes LIMIT 1');
        $checked = true;
        return;
    } catch (Throwable) {
        // Proceed with DDL creation
    }

    if ($driver === 'mysql') {
        $statements = [
            "CREATE TABLE IF NOT EXISTS poll_sessions (
                id VARCHAR(64) PRIMARY KEY,
                owner_id VARCHAR(64) NOT NULL DEFAULT 'PUBLIC_ANON',
                host_key_hash VARCHAR(64) NOT NULL,
                title VARCHAR(255) NOT NULL,
                poll_pin VARCHAR(16) NOT NULL,
                theme_id VARCHAR(48) NOT NULL DEFAULT 'aurora-midnight',
                questions_json LONGTEXT NOT NULL,
                current_q_index INT NOT NULL DEFAULT 0,
                is_locked TINYINT(1) NOT NULL DEFAULT 0,
                hide_results TINYINT(1) NOT NULL DEFAULT 0,
                allow_multiple_votes TINYINT(1) NOT NULL DEFAULT 0,
                hidden_items_json TEXT NULL,
                pinned_items_json TEXT NULL,
                state_version INT NOT NULL DEFAULT 1,
                status VARCHAR(24) NOT NULL DEFAULT 'ACTIVE',
                created_at VARCHAR(40) NOT NULL,
                updated_at VARCHAR(40) NOT NULL,
                expires_at VARCHAR(40) NULL,
                INDEX idx_poll_pin (poll_pin),
                INDEX idx_poll_owner (owner_id),
                INDEX idx_poll_expires (expires_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS poll_votes (
                id VARCHAR(64) PRIMARY KEY,
                session_id VARCHAR(64) NOT NULL,
                question_index INT NOT NULL,
                device_token VARCHAR(128) NOT NULL,
                voter_name VARCHAR(100) NOT NULL DEFAULT '',
                payload_json TEXT NOT NULL,
                created_at VARCHAR(40) NOT NULL,
                INDEX idx_pv_session_q (session_id, question_index),
                INDEX idx_pv_device (session_id, question_index, device_token)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        ];
    } else {
        $statements = [
            "CREATE TABLE IF NOT EXISTS poll_sessions (
                id TEXT PRIMARY KEY,
                owner_id TEXT NOT NULL DEFAULT 'PUBLIC_ANON',
                host_key_hash TEXT NOT NULL,
                title TEXT NOT NULL,
                poll_pin TEXT NOT NULL,
                theme_id TEXT NOT NULL DEFAULT 'aurora-midnight',
                questions_json TEXT NOT NULL,
                current_q_index INTEGER NOT NULL DEFAULT 0,
                is_locked INTEGER NOT NULL DEFAULT 0,
                hide_results INTEGER NOT NULL DEFAULT 0,
                allow_multiple_votes INTEGER NOT NULL DEFAULT 0,
                hidden_items_json TEXT NULL,
                pinned_items_json TEXT NULL,
                state_version INTEGER NOT NULL DEFAULT 1,
                status TEXT NOT NULL DEFAULT 'ACTIVE',
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL,
                expires_at TEXT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_poll_pin ON poll_sessions(poll_pin)",
            "CREATE INDEX IF NOT EXISTS idx_poll_owner ON poll_sessions(owner_id)",
            "CREATE INDEX IF NOT EXISTS idx_poll_expires ON poll_sessions(expires_at)",

            "CREATE TABLE IF NOT EXISTS poll_votes (
                id TEXT PRIMARY KEY,
                session_id TEXT NOT NULL,
                question_index INTEGER NOT NULL,
                device_token TEXT NOT NULL,
                voter_name TEXT NOT NULL DEFAULT '',
                payload_json TEXT NOT NULL,
                created_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_pv_session_q ON poll_votes(session_id, question_index)",
            "CREATE INDEX IF NOT EXISTS idx_pv_device ON poll_votes(session_id, question_index, device_token)",
        ];
    }

    foreach ($statements as $sql) {
        $pdo->exec($sql);
    }

    // Safe idempotent column migration for existing poll_sessions tables
    $pollAlters = $driver === 'mysql'
        ? ["ALTER TABLE poll_sessions ADD COLUMN theme_id VARCHAR(48) NOT NULL DEFAULT 'aurora-midnight'"]
        : ["ALTER TABLE poll_sessions ADD COLUMN theme_id TEXT NOT NULL DEFAULT 'aurora-midnight'"];
    foreach ($pollAlters as $alter) {
        try {
            $pdo->exec($alter);
        } catch (Throwable) {
            // Column already exists
        }
    }

    $checked = true;
}

/**
 * Ensure Group Discussion (Padlet-style) tables exist (idempotent for MySQL 8+ & SQLite WAL).
 * Kept separate from ensureExamSchema & ensureGameSchema so fast polling never runs unrelated DDL.
 */
function ensureDiscussionSchema(PDO $pdo, string $driver): void
{
    static $checked = false;
    if ($checked) {
        return;
    }

    try {
        $pdo->query('SELECT id, board_pin, layout_mode, wallpaper_id, state_version, host_key_hash, pitch_state_json FROM discussion_boards LIMIT 1');
        $pdo->query('SELECT id, board_id, column_id, approval_status, teacher_score FROM discussion_posts LIMIT 1');
        $pdo->query('SELECT id, board_id, post_id FROM discussion_comments LIMIT 1');
        $pdo->query('SELECT id, board_id, column_id FROM discussion_pitch_votes LIMIT 1');
        $pdo->query('SELECT id, board_id, column_id FROM discussion_pitch_contributions LIMIT 1');
        $pdo->query('SELECT id, owner_id, title FROM discussion_rubrics LIMIT 1');
        $checked = true;
        return;
    } catch (Throwable) {
        // Proceed with DDL creation
    }

    if ($driver === 'mysql') {
        $statements = [
            "CREATE TABLE IF NOT EXISTS discussion_boards (
                id VARCHAR(64) PRIMARY KEY,
                owner_id VARCHAR(64) NOT NULL DEFAULT 'PUBLIC_ANON',
                host_key_hash VARCHAR(64) NOT NULL,
                class_id VARCHAR(64) NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT NULL,
                board_pin VARCHAR(16) NOT NULL,
                layout_mode VARCHAR(24) NOT NULL DEFAULT 'SHELF',
                wallpaper_id VARCHAR(48) NOT NULL DEFAULT 'cork-warm',
                columns_json LONGTEXT NOT NULL,
                connections_json LONGTEXT NULL,
                pitch_state_json LONGTEXT NULL,
                is_locked TINYINT(1) NOT NULL DEFAULT 0,
                require_approval TINYINT(1) NOT NULL DEFAULT 0,
                hide_authors TINYINT(1) NOT NULL DEFAULT 0,
                require_student_code TINYINT(1) NOT NULL DEFAULT 0,
                allow_comments TINYINT(1) NOT NULL DEFAULT 1,
                allow_reactions TINYINT(1) NOT NULL DEFAULT 1,
                state_version INT NOT NULL DEFAULT 1,
                status VARCHAR(24) NOT NULL DEFAULT 'ACTIVE',
                created_at VARCHAR(40) NOT NULL,
                updated_at VARCHAR(40) NOT NULL,
                INDEX idx_disc_pin (board_pin),
                INDEX idx_disc_owner (owner_id),
                INDEX idx_disc_class (class_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS discussion_posts (
                id VARCHAR(64) PRIMARY KEY,
                board_id VARCHAR(64) NOT NULL,
                column_id VARCHAR(64) NOT NULL DEFAULT '',
                author_name VARCHAR(120) NOT NULL,
                student_code VARCHAR(64) NOT NULL DEFAULT '',
                group_name VARCHAR(100) NOT NULL DEFAULT '',
                device_token VARCHAR(128) NOT NULL,
                title VARCHAR(255) NOT NULL DEFAULT '',
                content TEXT NOT NULL,
                card_color VARCHAR(24) NOT NULL DEFAULT 'white',
                media_kind VARCHAR(24) NOT NULL DEFAULT 'NONE',
                media_image MEDIUMTEXT NULL,
                link_url TEXT NULL,
                link_label VARCHAR(255) NOT NULL DEFAULT '',
                pos_x DOUBLE NOT NULL DEFAULT 80,
                pos_y DOUBLE NOT NULL DEFAULT 80,
                is_pinned TINYINT(1) NOT NULL DEFAULT 0,
                approval_status VARCHAR(24) NOT NULL DEFAULT 'APPROVED',
                teacher_score DOUBLE NULL,
                teacher_stars INT NOT NULL DEFAULT 0,
                teacher_feedback TEXT NULL,
                likes_json LONGTEXT NULL,
                sort_order INT NOT NULL DEFAULT 0,
                created_at VARCHAR(40) NOT NULL,
                updated_at VARCHAR(40) NOT NULL,
                INDEX idx_dp_board (board_id, approval_status),
                INDEX idx_dp_device (board_id, device_token)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS discussion_comments (
                id VARCHAR(64) PRIMARY KEY,
                board_id VARCHAR(64) NOT NULL,
                post_id VARCHAR(64) NOT NULL,
                author_name VARCHAR(120) NOT NULL,
                student_code VARCHAR(64) NOT NULL DEFAULT '',
                group_name VARCHAR(100) NOT NULL DEFAULT '',
                device_token VARCHAR(128) NOT NULL,
                is_host TINYINT(1) NOT NULL DEFAULT 0,
                content TEXT NOT NULL,
                created_at VARCHAR(40) NOT NULL,
                INDEX idx_dc_board (board_id),
                INDEX idx_dc_post (post_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS discussion_pitch_votes (
                id VARCHAR(64) PRIMARY KEY,
                board_id VARCHAR(64) NOT NULL,
                column_id VARCHAR(64) NOT NULL,
                voter_code VARCHAR(64) NOT NULL,
                voter_name VARCHAR(120) NOT NULL DEFAULT '',
                device_token VARCHAR(128) NOT NULL,
                scores_json LONGTEXT NOT NULL,
                question_text TEXT NULL,
                created_at VARCHAR(40) NOT NULL,
                INDEX idx_dpv_board_col (board_id, column_id),
                INDEX idx_dpv_voter (board_id, column_id, voter_code)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS discussion_pitch_contributions (
                id VARCHAR(64) PRIMARY KEY,
                board_id VARCHAR(64) NOT NULL,
                column_id VARCHAR(64) NOT NULL,
                rater_code VARCHAR(64) NOT NULL,
                device_token VARCHAR(128) NOT NULL DEFAULT '',
                allocations_json LONGTEXT NOT NULL,
                note TEXT NULL,
                created_at VARCHAR(40) NOT NULL,
                INDEX idx_dpc_board_col (board_id, column_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS discussion_rubrics (
                id VARCHAR(64) PRIMARY KEY,
                owner_id VARCHAR(64) NOT NULL,
                title VARCHAR(200) NOT NULL,
                rubric_json LONGTEXT NOT NULL,
                created_at VARCHAR(40) NOT NULL,
                updated_at VARCHAR(40) NOT NULL,
                INDEX idx_dr_owner (owner_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        ];
    } else {
        $statements = [
            "CREATE TABLE IF NOT EXISTS discussion_boards (
                id TEXT PRIMARY KEY,
                owner_id TEXT NOT NULL DEFAULT 'PUBLIC_ANON',
                host_key_hash TEXT NOT NULL,
                class_id TEXT NULL,
                title TEXT NOT NULL,
                description TEXT NULL,
                board_pin TEXT NOT NULL,
                layout_mode TEXT NOT NULL DEFAULT 'SHELF',
                wallpaper_id TEXT NOT NULL DEFAULT 'cork-warm',
                columns_json TEXT NOT NULL,
                connections_json TEXT NULL,
                pitch_state_json TEXT NULL,
                is_locked INTEGER NOT NULL DEFAULT 0,
                require_approval INTEGER NOT NULL DEFAULT 0,
                hide_authors INTEGER NOT NULL DEFAULT 0,
                require_student_code INTEGER NOT NULL DEFAULT 0,
                allow_comments INTEGER NOT NULL DEFAULT 1,
                allow_reactions INTEGER NOT NULL DEFAULT 1,
                state_version INTEGER NOT NULL DEFAULT 1,
                status TEXT NOT NULL DEFAULT 'ACTIVE',
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_disc_pin ON discussion_boards(board_pin)",
            "CREATE INDEX IF NOT EXISTS idx_disc_owner ON discussion_boards(owner_id)",
            "CREATE INDEX IF NOT EXISTS idx_disc_class ON discussion_boards(class_id)",

            "CREATE TABLE IF NOT EXISTS discussion_posts (
                id TEXT PRIMARY KEY,
                board_id TEXT NOT NULL,
                column_id TEXT NOT NULL DEFAULT '',
                author_name TEXT NOT NULL,
                student_code TEXT NOT NULL DEFAULT '',
                group_name TEXT NOT NULL DEFAULT '',
                device_token TEXT NOT NULL,
                title TEXT NOT NULL DEFAULT '',
                content TEXT NOT NULL,
                card_color TEXT NOT NULL DEFAULT 'white',
                media_kind TEXT NOT NULL DEFAULT 'NONE',
                media_image TEXT NULL,
                link_url TEXT NULL,
                link_label TEXT NOT NULL DEFAULT '',
                pos_x REAL NOT NULL DEFAULT 80,
                pos_y REAL NOT NULL DEFAULT 80,
                is_pinned INTEGER NOT NULL DEFAULT 0,
                approval_status TEXT NOT NULL DEFAULT 'APPROVED',
                teacher_score REAL NULL,
                teacher_stars INTEGER NOT NULL DEFAULT 0,
                teacher_feedback TEXT NULL,
                likes_json TEXT NULL,
                sort_order INTEGER NOT NULL DEFAULT 0,
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_dp_board ON discussion_posts(board_id, approval_status)",
            "CREATE INDEX IF NOT EXISTS idx_dp_device ON discussion_posts(board_id, device_token)",

            "CREATE TABLE IF NOT EXISTS discussion_comments (
                id TEXT PRIMARY KEY,
                board_id TEXT NOT NULL,
                post_id TEXT NOT NULL,
                author_name TEXT NOT NULL,
                student_code TEXT NOT NULL DEFAULT '',
                group_name TEXT NOT NULL DEFAULT '',
                device_token TEXT NOT NULL,
                is_host INTEGER NOT NULL DEFAULT 0,
                content TEXT NOT NULL,
                created_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_dc_board ON discussion_comments(board_id)",
            "CREATE INDEX IF NOT EXISTS idx_dc_post ON discussion_comments(post_id)",

            "CREATE TABLE IF NOT EXISTS discussion_pitch_votes (
                id TEXT PRIMARY KEY,
                board_id TEXT NOT NULL,
                column_id TEXT NOT NULL,
                voter_code TEXT NOT NULL,
                voter_name TEXT NOT NULL DEFAULT '',
                device_token TEXT NOT NULL,
                scores_json TEXT NOT NULL,
                question_text TEXT NULL,
                created_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_dpv_board_col ON discussion_pitch_votes(board_id, column_id)",
            "CREATE INDEX IF NOT EXISTS idx_dpv_voter ON discussion_pitch_votes(board_id, column_id, voter_code)",

            "CREATE TABLE IF NOT EXISTS discussion_pitch_contributions (
                id TEXT PRIMARY KEY,
                board_id TEXT NOT NULL,
                column_id TEXT NOT NULL,
                rater_code TEXT NOT NULL,
                device_token TEXT NOT NULL DEFAULT '',
                allocations_json TEXT NOT NULL,
                note TEXT NULL,
                created_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_dpc_board_col ON discussion_pitch_contributions(board_id, column_id)",

            "CREATE TABLE IF NOT EXISTS discussion_rubrics (
                id TEXT PRIMARY KEY,
                owner_id TEXT NOT NULL,
                title TEXT NOT NULL,
                rubric_json TEXT NOT NULL,
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_dr_owner ON discussion_rubrics(owner_id)",
        ];
    }

    foreach ($statements as $sql) {
        $pdo->exec($sql);
    }

    $discAlters = $driver === 'mysql'
        ? [
            "ALTER TABLE discussion_boards ADD COLUMN pitch_state_json LONGTEXT NULL",
            "CREATE INDEX idx_dp_board_status_pin ON discussion_posts(board_id, approval_status, is_pinned, sort_order)",
        ]
        : [
            "ALTER TABLE discussion_boards ADD COLUMN pitch_state_json TEXT NULL",
            "CREATE INDEX IF NOT EXISTS idx_dp_board_status_pin ON discussion_posts(board_id, approval_status, is_pinned, sort_order)",
        ];
    foreach ($discAlters as $alter) {
        try {
            $pdo->exec($alter);
        } catch (Throwable) {
            // Column already exists
        }
    }

    $checked = true;
}

/**
 * VNEconomics LMS & Student Review Hub Schema (MySQL 8+ & SQLite dual-compatible).
 * 8 tables supporting Instructor Course/Class management, Modules, Typed Learning Items,
 * Student Accounts (separate auth), Enrollments, Progress/Quiz/Flashcards, Announcements & Q&A.
 */
function ensureLmsSchema(PDO $pdo, string $driver): void
{
    static $checked = false;
    if ($checked) {
        return;
    }

    if ($driver === 'mysql') {
        $statements = [
            "CREATE TABLE IF NOT EXISTS lms_students (
                id VARCHAR(64) PRIMARY KEY,
                email VARCHAR(255) NOT NULL UNIQUE,
                student_code VARCHAR(64) NOT NULL DEFAULT '',
                full_name VARCHAR(255) NOT NULL,
                class_name VARCHAR(128) NOT NULL DEFAULT '',
                password_hash VARCHAR(255) NULL,
                google_sub VARCHAR(128) NULL,
                avatar_url TEXT NULL,
                auth_provider VARCHAR(32) NOT NULL DEFAULT 'LOCAL',
                status VARCHAR(32) NOT NULL DEFAULT 'ACTIVE',
                created_at VARCHAR(40) NOT NULL,
                last_login_at VARCHAR(40) NULL,
                INDEX idx_lms_stu_email (email),
                INDEX idx_lms_stu_code (student_code),
                INDEX idx_lms_stu_google (google_sub)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS lms_classes (
                id VARCHAR(64) PRIMARY KEY,
                owner_id VARCHAR(64) NOT NULL,
                course_id VARCHAR(64) NOT NULL DEFAULT '',
                title VARCHAR(255) NOT NULL,
                description TEXT NULL,
                semester VARCHAR(64) NOT NULL DEFAULT '',
                join_code VARCHAR(16) NOT NULL UNIQUE,
                cover_theme VARCHAR(40) NOT NULL DEFAULT 'ocean-indigo',
                enrollment_mode VARCHAR(24) NOT NULL DEFAULT 'OPEN_CODE',
                status VARCHAR(24) NOT NULL DEFAULT 'PUBLISHED',
                allow_qa TINYINT(1) NOT NULL DEFAULT 1,
                created_at VARCHAR(40) NOT NULL,
                updated_at VARCHAR(40) NOT NULL,
                INDEX idx_lms_cls_owner (owner_id),
                INDEX idx_lms_cls_code (join_code)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS lms_enrollments (
                id VARCHAR(64) PRIMARY KEY,
                class_id VARCHAR(64) NOT NULL,
                student_id VARCHAR(64) NOT NULL,
                status VARCHAR(24) NOT NULL DEFAULT 'ACTIVE',
                enrolled_at VARCHAR(40) NOT NULL,
                last_accessed_at VARCHAR(40) NULL,
                UNIQUE KEY uq_lms_enr (class_id, student_id),
                INDEX idx_lms_enr_student (student_id, status),
                INDEX idx_lms_enr_class (class_id, status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS lms_modules (
                id VARCHAR(64) PRIMARY KEY,
                class_id VARCHAR(64) NOT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT NULL,
                sort_order INT NOT NULL DEFAULT 0,
                is_published TINYINT(1) NOT NULL DEFAULT 1,
                created_at VARCHAR(40) NOT NULL,
                updated_at VARCHAR(40) NOT NULL,
                INDEX idx_lms_mod_class (class_id, sort_order)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS lms_items (
                id VARCHAR(64) PRIMARY KEY,
                class_id VARCHAR(64) NOT NULL,
                module_id VARCHAR(64) NOT NULL,
                item_type VARCHAR(32) NOT NULL DEFAULT 'DOCUMENT',
                title VARCHAR(255) NOT NULL,
                summary TEXT NULL,
                content_text LONGTEXT NULL,
                file_url TEXT NULL,
                file_name VARCHAR(255) NULL,
                file_size INT NOT NULL DEFAULT 0,
                file_mime VARCHAR(128) NULL,
                external_url TEXT NULL,
                config_json LONGTEXT NULL,
                estimated_minutes INT NOT NULL DEFAULT 10,
                sort_order INT NOT NULL DEFAULT 0,
                is_published TINYINT(1) NOT NULL DEFAULT 1,
                created_at VARCHAR(40) NOT NULL,
                updated_at VARCHAR(40) NOT NULL,
                INDEX idx_lms_item_mod (module_id, sort_order),
                INDEX idx_lms_item_cls (class_id, sort_order)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS lms_progress (
                id VARCHAR(64) PRIMARY KEY,
                class_id VARCHAR(64) NOT NULL,
                item_id VARCHAR(64) NOT NULL,
                student_id VARCHAR(64) NOT NULL,
                status VARCHAR(24) NOT NULL DEFAULT 'NOT_STARTED',
                score DOUBLE NULL,
                max_score DOUBLE NULL,
                attempts_count INT NOT NULL DEFAULT 0,
                best_score DOUBLE NULL,
                payload_json LONGTEXT NULL,
                completed_at VARCHAR(40) NULL,
                updated_at VARCHAR(40) NOT NULL,
                UNIQUE KEY uq_lms_prog (item_id, student_id),
                INDEX idx_lms_prog_cls_stu (class_id, student_id),
                INDEX idx_lms_prog_stu (student_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS lms_announcements (
                id VARCHAR(64) PRIMARY KEY,
                class_id VARCHAR(64) NOT NULL,
                author_name VARCHAR(255) NOT NULL,
                title VARCHAR(255) NOT NULL,
                content LONGTEXT NOT NULL,
                is_pinned TINYINT(1) NOT NULL DEFAULT 0,
                created_at VARCHAR(40) NOT NULL,
                INDEX idx_lms_ann_cls (class_id, is_pinned, created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS lms_qa (
                id VARCHAR(64) PRIMARY KEY,
                class_id VARCHAR(64) NOT NULL,
                item_id VARCHAR(64) NOT NULL DEFAULT '',
                parent_id VARCHAR(64) NOT NULL DEFAULT '',
                author_role VARCHAR(24) NOT NULL DEFAULT 'STUDENT',
                author_id VARCHAR(64) NOT NULL,
                author_name VARCHAR(255) NOT NULL,
                student_code VARCHAR(64) NOT NULL DEFAULT '',
                content LONGTEXT NOT NULL,
                is_resolved TINYINT(1) NOT NULL DEFAULT 0,
                is_pinned TINYINT(1) NOT NULL DEFAULT 0,
                created_at VARCHAR(40) NOT NULL,
                INDEX idx_lms_qa_cls_item (class_id, item_id),
                INDEX idx_lms_qa_parent (parent_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS lms_reviews (
                id VARCHAR(64) PRIMARY KEY,
                class_id VARCHAR(64) NOT NULL,
                student_id VARCHAR(64) NOT NULL,
                student_name VARCHAR(255) NOT NULL,
                student_code VARCHAR(64) NOT NULL DEFAULT '',
                rating TINYINT NOT NULL,
                comment LONGTEXT NOT NULL,
                created_at VARCHAR(40) NOT NULL,
                updated_at VARCHAR(40) NOT NULL,
                UNIQUE KEY uq_lms_rev_cls_stu (class_id, student_id),
                INDEX idx_lms_rev_cls (class_id, updated_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        ];
    } else {
        $statements = [
            "CREATE TABLE IF NOT EXISTS lms_students (
                id TEXT PRIMARY KEY,
                email TEXT NOT NULL UNIQUE,
                student_code TEXT NOT NULL DEFAULT '',
                full_name TEXT NOT NULL,
                class_name TEXT NOT NULL DEFAULT '',
                password_hash TEXT NULL,
                google_sub TEXT NULL,
                avatar_url TEXT NULL,
                auth_provider TEXT NOT NULL DEFAULT 'LOCAL',
                status TEXT NOT NULL DEFAULT 'ACTIVE',
                created_at TEXT NOT NULL,
                last_login_at TEXT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_lms_stu_code ON lms_students(student_code)",
            "CREATE INDEX IF NOT EXISTS idx_lms_stu_google ON lms_students(google_sub)",

            "CREATE TABLE IF NOT EXISTS lms_classes (
                id TEXT PRIMARY KEY,
                owner_id TEXT NOT NULL,
                course_id TEXT NOT NULL DEFAULT '',
                title TEXT NOT NULL,
                description TEXT NULL,
                semester TEXT NOT NULL DEFAULT '',
                join_code TEXT NOT NULL UNIQUE,
                cover_theme TEXT NOT NULL DEFAULT 'ocean-indigo',
                enrollment_mode TEXT NOT NULL DEFAULT 'OPEN_CODE',
                status TEXT NOT NULL DEFAULT 'PUBLISHED',
                allow_qa INTEGER NOT NULL DEFAULT 1,
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_lms_cls_owner ON lms_classes(owner_id)",

            "CREATE TABLE IF NOT EXISTS lms_enrollments (
                id TEXT PRIMARY KEY,
                class_id TEXT NOT NULL,
                student_id TEXT NOT NULL,
                status TEXT NOT NULL DEFAULT 'ACTIVE',
                enrolled_at TEXT NOT NULL,
                last_accessed_at TEXT NULL,
                UNIQUE(class_id, student_id)
            )",
            "CREATE INDEX IF NOT EXISTS idx_lms_enr_student ON lms_enrollments(student_id, status)",
            "CREATE INDEX IF NOT EXISTS idx_lms_enr_class ON lms_enrollments(class_id, status)",

            "CREATE TABLE IF NOT EXISTS lms_modules (
                id TEXT PRIMARY KEY,
                class_id TEXT NOT NULL,
                title TEXT NOT NULL,
                description TEXT NULL,
                sort_order INTEGER NOT NULL DEFAULT 0,
                is_published INTEGER NOT NULL DEFAULT 1,
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_lms_mod_class ON lms_modules(class_id, sort_order)",

            "CREATE TABLE IF NOT EXISTS lms_items (
                id TEXT PRIMARY KEY,
                class_id TEXT NOT NULL,
                module_id TEXT NOT NULL,
                item_type TEXT NOT NULL DEFAULT 'DOCUMENT',
                title TEXT NOT NULL,
                summary TEXT NULL,
                content_text TEXT NULL,
                file_url TEXT NULL,
                file_name TEXT NULL,
                file_size INTEGER NOT NULL DEFAULT 0,
                file_mime TEXT NULL,
                external_url TEXT NULL,
                config_json TEXT NULL,
                estimated_minutes INTEGER NOT NULL DEFAULT 10,
                sort_order INTEGER NOT NULL DEFAULT 0,
                is_published INTEGER NOT NULL DEFAULT 1,
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_lms_item_mod ON lms_items(module_id, sort_order)",
            "CREATE INDEX IF NOT EXISTS idx_lms_item_cls ON lms_items(class_id, sort_order)",

            "CREATE TABLE IF NOT EXISTS lms_progress (
                id TEXT PRIMARY KEY,
                class_id TEXT NOT NULL,
                item_id TEXT NOT NULL,
                student_id TEXT NOT NULL,
                status TEXT NOT NULL DEFAULT 'NOT_STARTED',
                score REAL NULL,
                max_score REAL NULL,
                attempts_count INTEGER NOT NULL DEFAULT 0,
                best_score REAL NULL,
                payload_json TEXT NULL,
                completed_at TEXT NULL,
                updated_at TEXT NOT NULL,
                UNIQUE(item_id, student_id)
            )",
            "CREATE INDEX IF NOT EXISTS idx_lms_prog_cls_stu ON lms_progress(class_id, student_id)",
            "CREATE INDEX IF NOT EXISTS idx_lms_prog_stu ON lms_progress(student_id)",

            "CREATE TABLE IF NOT EXISTS lms_announcements (
                id TEXT PRIMARY KEY,
                class_id TEXT NOT NULL,
                author_name TEXT NOT NULL,
                title TEXT NOT NULL,
                content TEXT NOT NULL,
                is_pinned INTEGER NOT NULL DEFAULT 0,
                created_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_lms_ann_cls ON lms_announcements(class_id, is_pinned, created_at)",

            "CREATE TABLE IF NOT EXISTS lms_qa (
                id TEXT PRIMARY KEY,
                class_id TEXT NOT NULL,
                item_id TEXT NOT NULL DEFAULT '',
                parent_id TEXT NOT NULL DEFAULT '',
                author_role TEXT NOT NULL DEFAULT 'STUDENT',
                author_id TEXT NOT NULL,
                author_name TEXT NOT NULL,
                student_code TEXT NOT NULL DEFAULT '',
                content TEXT NOT NULL,
                is_resolved INTEGER NOT NULL DEFAULT 0,
                is_pinned INTEGER NOT NULL DEFAULT 0,
                created_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_lms_qa_cls_item ON lms_qa(class_id, item_id)",
            "CREATE INDEX IF NOT EXISTS idx_lms_qa_parent ON lms_qa(parent_id)",

            "CREATE TABLE IF NOT EXISTS lms_reviews (
                id TEXT PRIMARY KEY,
                class_id TEXT NOT NULL,
                student_id TEXT NOT NULL,
                student_name TEXT NOT NULL,
                student_code TEXT NOT NULL DEFAULT '',
                rating INTEGER NOT NULL,
                comment TEXT NOT NULL DEFAULT '',
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL,
                UNIQUE(class_id, student_id)
            )",
            "CREATE INDEX IF NOT EXISTS idx_lms_rev_cls ON lms_reviews(class_id, updated_at)",
        ];
    }

    foreach ($statements as $sql) {
        $pdo->exec($sql);
    }

    // Idempotent column migration: Instructor plan tier (FREE | PREMIUM) for LMS .h5p uploads
    try {
        $planAlter = $driver === 'mysql'
            ? "ALTER TABLE instructors ADD COLUMN plan VARCHAR(16) NOT NULL DEFAULT 'FREE'"
            : "ALTER TABLE instructors ADD COLUMN plan TEXT NOT NULL DEFAULT 'FREE'";
        $pdo->exec($planAlter);
    } catch (Throwable) {
        // Column already exists
    }

    // Idempotent column migration: International Syllabus / CLOs / Grading Weights JSON on lms_classes
    try {
        $sylAlter = $driver === 'mysql'
            ? "ALTER TABLE lms_classes ADD COLUMN syllabus_json LONGTEXT NULL"
            : "ALTER TABLE lms_classes ADD COLUMN syllabus_json TEXT NULL";
        $pdo->exec($sylAlter);
    } catch (Throwable) {
        // Column already exists
    }

    $checked = true;
}

/**
 * Academy Pro Suite Schema (MySQL 8+ & SQLite dual-compatible):
 * - exit_tickets: 60-second One-Minute Paper responses tied to attendance sessions
 * - obe_configs: AACSB / AUN-QA v4.0 CLO-PLO matrix, indirect ratings & CQI action logs
 * - lms_peer_reviews: True API-level Double-Blind Calibrated Peer Review ballots
 */
function ensureAcademyProSchema(PDO $pdo, string $driver): void
{
    static $checked = false;
    if ($checked) {
        return;
    }

    try {
        $pdo->query('SELECT id FROM exit_tickets LIMIT 1');
        $pdo->query('SELECT course_id FROM obe_configs LIMIT 1');
        $pdo->query('SELECT id FROM lms_peer_reviews LIMIT 1');
        $checked = true;
        return;
    } catch (Throwable) {
        // Proceed with idempotent table creation
    }

    if ($driver === 'mysql') {
        $statements = [
            "CREATE TABLE IF NOT EXISTS exit_tickets (
                id VARCHAR(64) PRIMARY KEY,
                session_id VARCHAR(64) NOT NULL DEFAULT '',
                class_id VARCHAR(64) NOT NULL DEFAULT '',
                owner_id VARCHAR(64) NOT NULL DEFAULT 'SYSTEM_DEMO',
                student_code VARCHAR(64) NOT NULL,
                student_name VARCHAR(255) NOT NULL DEFAULT '',
                understanding_score TINYINT NOT NULL DEFAULT 3,
                key_takeaway TEXT NULL,
                muddiest_point TEXT NULL,
                created_at VARCHAR(40) NOT NULL,
                INDEX idx_et_owner_class (owner_id, class_id),
                INDEX idx_et_session (session_id),
                INDEX idx_et_student (student_code)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS obe_configs (
                owner_id VARCHAR(64) NOT NULL,
                course_id VARCHAR(64) NOT NULL,
                config_json LONGTEXT NOT NULL,
                updated_at VARCHAR(40) NOT NULL,
                PRIMARY KEY (owner_id, course_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

            "CREATE TABLE IF NOT EXISTS lms_peer_reviews (
                id VARCHAR(64) PRIMARY KEY,
                owner_id VARCHAR(64) NOT NULL DEFAULT 'SYSTEM_DEMO',
                class_id VARCHAR(64) NOT NULL,
                item_id VARCHAR(64) NOT NULL,
                anon_id VARCHAR(32) NOT NULL,
                author_student_id VARCHAR(64) NOT NULL,
                reviewer_student_id VARCHAR(64) NOT NULL,
                reviewer_name VARCHAR(255) NOT NULL DEFAULT '',
                criterion_scores_json LONGTEXT NULL,
                total_score DOUBLE NOT NULL DEFAULT 0,
                comment TEXT NULL,
                is_instructor_anchor TINYINT(1) NOT NULL DEFAULT 0,
                created_at VARCHAR(40) NOT NULL,
                updated_at VARCHAR(40) NOT NULL,
                UNIQUE KEY uq_peer_item_anon_rev (item_id, anon_id, reviewer_student_id),
                INDEX idx_peer_cls_item (class_id, item_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        ];
    } else {
        $statements = [
            "CREATE TABLE IF NOT EXISTS exit_tickets (
                id TEXT PRIMARY KEY,
                session_id TEXT NOT NULL DEFAULT '',
                class_id TEXT NOT NULL DEFAULT '',
                owner_id TEXT NOT NULL DEFAULT 'SYSTEM_DEMO',
                student_code TEXT NOT NULL,
                student_name TEXT NOT NULL DEFAULT '',
                understanding_score INTEGER NOT NULL DEFAULT 3,
                key_takeaway TEXT NULL,
                muddiest_point TEXT NULL,
                created_at TEXT NOT NULL
            )",
            "CREATE INDEX IF NOT EXISTS idx_et_owner_class ON exit_tickets(owner_id, class_id)",
            "CREATE INDEX IF NOT EXISTS idx_et_session ON exit_tickets(session_id)",

            "CREATE TABLE IF NOT EXISTS obe_configs (
                owner_id TEXT NOT NULL,
                course_id TEXT NOT NULL,
                config_json TEXT NOT NULL,
                updated_at TEXT NOT NULL,
                PRIMARY KEY (owner_id, course_id)
            )",

            "CREATE TABLE IF NOT EXISTS lms_peer_reviews (
                id TEXT PRIMARY KEY,
                owner_id TEXT NOT NULL DEFAULT 'SYSTEM_DEMO',
                class_id TEXT NOT NULL,
                item_id TEXT NOT NULL,
                anon_id TEXT NOT NULL,
                author_student_id TEXT NOT NULL,
                reviewer_student_id TEXT NOT NULL,
                reviewer_name TEXT NOT NULL DEFAULT '',
                criterion_scores_json TEXT NULL,
                total_score REAL NOT NULL DEFAULT 0,
                comment TEXT NULL,
                is_instructor_anchor INTEGER NOT NULL DEFAULT 0,
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL,
                UNIQUE(item_id, anon_id, reviewer_student_id)
            )",
            "CREATE INDEX IF NOT EXISTS idx_peer_cls_item ON lms_peer_reviews(class_id, item_id)",
        ];
    }

    foreach ($statements as $sql) {
        $pdo->exec($sql);
    }

    $checked = true;
}

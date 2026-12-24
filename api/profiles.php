<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - Personal Profile API
 *
 * Endpoints:
 * - GET ?action=instructor&username=<email-local-part>  -> /gv/:username
 * - GET ?action=student&username=<email-local-part>     -> /sv/:username
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_auth.php';

applyCorsHeaders();

function extractProfileStudentToken(): ?string
{
    $hdr = $_SERVER['HTTP_X_STUDENT_TOKEN'] ?? '';
    if (is_string($hdr) && trim($hdr) !== '') {
        return trim($hdr);
    }
    if (!empty($_GET['studentToken']) && is_string($_GET['studentToken'])) {
        return trim((string) $_GET['studentToken']);
    }
    return null;
}

function verifyProfileStudentToken(?string $token): ?array
{
    if ($token === null || $token === '' || !str_contains($token, '.')) {
        return null;
    }
    [$payloadB64, $sigB64] = explode('.', $token, 2);
    $cfg = getAppConfig();
    $secret = (string) $cfg['hmac_secret'];
    $expectedSig = base64UrlEncode(hash_hmac('sha256', $payloadB64, $secret, true));
    if (!hash_equals($expectedSig, $sigB64)) {
        return null;
    }
    $decoded = base64UrlDecode($payloadB64);
    if ($decoded === false) {
        return null;
    }
    $payload = json_decode($decoded, true);
    if (!is_array($payload) || ($payload['sub'] ?? '') !== 'vne_lms_student') {
        return null;
    }
    if ((int) ($payload['exp'] ?? 0) < time()) {
        return null;
    }
    return [
        'id' => (string) ($payload['studentId'] ?? ''),
        'email' => (string) ($payload['email'] ?? ''),
        'studentCode' => (string) ($payload['studentCode'] ?? ''),
        'fullName' => (string) ($payload['fullName'] ?? ''),
    ];
}

function extractEmailUsername(string $email): string
{
    $raw = strtolower(trim($email));
    if ($raw === '') {
        return '';
    }
    $pos = strpos($raw, '@');
    $local = $pos !== false ? substr($raw, 0, $pos) : $raw;
    return preg_replace('/[^a-z0-9._-]/', '', $local) ?: '';
}

function normalizeRouteUsername(string $raw): string
{
    $decoded = strtolower(trim(urldecode($raw)));
    $decoded = ltrim($decoded, '@');
    return preg_replace('/[^a-z0-9._-]/', '', $decoded) ?: '';
}

function fetchInstructorClassesWithStats(PDO $pdo, string $ownerId): array
{
    $stmt = $pdo->prepare(
        "SELECT id, owner_id, course_id, title, description, semester, join_code, cover_theme,
                enrollment_mode, status, allow_qa, created_at, updated_at
         FROM lms_classes
         WHERE owner_id = ? AND status = 'PUBLISHED'
         ORDER BY updated_at DESC, created_at DESC"
    );
    $stmt->execute([$ownerId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

    $out = [];
    foreach ($rows as $row) {
        $cid = (string) $row['id'];

        $enrStmt = $pdo->prepare("SELECT COUNT(*) FROM lms_enrollments WHERE class_id = ? AND status = 'ACTIVE'");
        $enrStmt->execute([$cid]);
        $enrolledCount = (int) $enrStmt->fetchColumn();

        $itemStmt = $pdo->prepare('SELECT COUNT(*) FROM lms_items WHERE class_id = ? AND is_published = 1');
        $itemStmt->execute([$cid]);
        $itemCount = (int) $itemStmt->fetchColumn();

        $avgRating = null;
        $totalReviews = 0;
        try {
            $revStmt = $pdo->prepare('SELECT AVG(rating) AS avg_r, COUNT(*) AS cnt FROM lms_course_reviews WHERE class_id = ?');
            $revStmt->execute([$cid]);
            $rev = $revStmt->fetch(PDO::FETCH_ASSOC);
            if ($rev && (int) ($rev['cnt'] ?? 0) > 0) {
                $totalReviews = (int) $rev['cnt'];
                $avgRating = round((float) $rev['avg_r'], 2);
            }
        } catch (Throwable) {
            // Optional table
        }

        $out[] = [
            'id' => $cid,
            'ownerId' => (string) $row['owner_id'],
            'courseId' => (string) ($row['course_id'] ?? ''),
            'title' => (string) $row['title'],
            'description' => (string) ($row['description'] ?? ''),
            'semester' => (string) ($row['semester'] ?? ''),
            'joinCode' => (string) $row['join_code'],
            'coverTheme' => (string) ($row['cover_theme'] ?? 'ocean-indigo'),
            'enrollmentMode' => (string) ($row['enrollment_mode'] ?? 'OPEN_CODE'),
            'status' => (string) ($row['status'] ?? 'PUBLISHED'),
            'enrolledCount' => $enrolledCount,
            'itemCount' => $itemCount,
            'avgRating' => $avgRating,
            'totalReviews' => $totalReviews,
            'createdAt' => (string) ($row['created_at'] ?? ''),
            'updatedAt' => (string) ($row['updated_at'] ?? ''),
        ];
    }

    return $out;
}

function fetchStudentEnrolledCourses(PDO $pdo, string $studentId): array
{
    $stmt = $pdo->prepare(
        "SELECT c.id, c.owner_id, c.course_id, c.title, c.description, c.semester, c.join_code,
                c.cover_theme, c.enrollment_mode, c.status, c.created_at, c.updated_at,
                e.status AS enrollment_status, e.enrolled_at, e.last_accessed_at,
                i.full_name AS instructor_name, i.email AS instructor_email
         FROM lms_enrollments e
         INNER JOIN lms_classes c ON c.id = e.class_id
         LEFT JOIN instructors i ON i.id = c.owner_id
         WHERE e.student_id = ? AND e.status = 'ACTIVE'
         ORDER BY COALESCE(e.last_accessed_at, e.enrolled_at) DESC"
    );
    $stmt->execute([$studentId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

    $classes = [];
    $totalItemsAll = 0;
    $completedItemsAll = 0;
    $inProgressCount = 0;
    $completedCount = 0;
    $notStartedCount = 0;

    foreach ($rows as $row) {
        $cid = (string) $row['id'];

        $itemStmt = $pdo->prepare('SELECT COUNT(*) FROM lms_items WHERE class_id = ? AND is_published = 1');
        $itemStmt->execute([$cid]);
        $totalItems = (int) $itemStmt->fetchColumn();

        $doneStmt = $pdo->prepare("SELECT COUNT(*) FROM lms_progress WHERE class_id = ? AND student_id = ? AND status = 'COMPLETED'");
        $doneStmt->execute([$cid, $studentId]);
        $completedItems = (int) $doneStmt->fetchColumn();

        $quizStmt = $pdo->prepare(
            "SELECT AVG(CASE WHEN max_score > 0 THEN (score / max_score) * 10 ELSE NULL END)
             FROM lms_progress
             WHERE class_id = ? AND student_id = ? AND score IS NOT NULL"
        );
        $quizStmt->execute([$cid, $studentId]);
        $avgRaw = $quizStmt->fetchColumn();
        $avgQuizScore = $avgRaw !== false && $avgRaw !== null ? round((float) $avgRaw, 2) : null;

        $percent = $totalItems > 0 ? (int) round(($completedItems / $totalItems) * 100) : 0;
        if ($percent > 100) {
            $percent = 100;
        }

        $totalItemsAll += $totalItems;
        $completedItemsAll += $completedItems;
        if ($totalItems > 0 && $completedItems >= $totalItems) {
            $completedCount++;
        } elseif ($completedItems > 0) {
            $inProgressCount++;
        } else {
            $notStartedCount++;
        }

        $instructorEmail = (string) ($row['instructor_email'] ?? '');
        $classes[] = [
            'id' => $cid,
            'ownerId' => (string) $row['owner_id'],
            'courseId' => (string) ($row['course_id'] ?? ''),
            'title' => (string) $row['title'],
            'description' => (string) ($row['description'] ?? ''),
            'semester' => (string) ($row['semester'] ?? ''),
            'joinCode' => (string) $row['join_code'],
            'coverTheme' => (string) ($row['cover_theme'] ?? 'ocean-indigo'),
            'status' => (string) ($row['status'] ?? 'PUBLISHED'),
            'enrolledAt' => (string) ($row['enrolled_at'] ?? ''),
            'lastAccessedAt' => (string) ($row['last_accessed_at'] ?? ''),
            'instructorName' => (string) ($row['instructor_name'] ?? ''),
            'instructorUsername' => extractEmailUsername($instructorEmail),
            'totalItems' => $totalItems,
            'completedItems' => $completedItems,
            'percent' => $percent,
            'avgQuizScore' => $avgQuizScore,
        ];
    }

    $overallPercent = $totalItemsAll > 0 ? (int) round(($completedItemsAll / $totalItemsAll) * 100) : 0;

    return [
        'classes' => $classes,
        'stats' => [
            'enrolledCount' => count($classes),
            'inProgressCount' => $inProgressCount,
            'completedCount' => $completedCount,
            'notStartedCount' => $notStartedCount,
            'totalItems' => $totalItemsAll,
            'completedItems' => $completedItemsAll,
            'overallPercent' => min(100, $overallPercent),
        ],
    ];
}

try {
    $pdo = getDbConnection();
    $action = strtolower(trim((string) ($_GET['action'] ?? '')));
    $username = normalizeRouteUsername((string) ($_GET['username'] ?? ''));

    if ($username === '') {
        jsonError('Thiếu tên người dùng (username).', 400);
    }

    if ($action === 'instructor') {
        $adminToken = null;
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (is_string($authHeader) && preg_match('/Bearer\s+(.+)/i', $authHeader, $m)) {
            $adminToken = trim($m[1]);
        } elseif (!empty($_SERVER['HTTP_X_ADMIN_TOKEN'])) {
            $adminToken = trim((string) $_SERVER['HTTP_X_ADMIN_TOKEN']);
        }
        $viewerAuth = verifyAdminTokenPayload($adminToken);

        $driver = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        $sql = $driver === 'mysql'
            ? "SELECT id, email, full_name, avatar_url, auth_provider, status, created_at
               FROM instructors
               WHERE LOWER(SUBSTRING_INDEX(email, '@', 1)) = ? AND status = 'ACTIVE'
               LIMIT 1"
            : "SELECT id, email, full_name, avatar_url, auth_provider, status, created_at
               FROM instructors
               WHERE LOWER(SUBSTR(email, 1, INSTR(email, '@') - 1)) = ? AND status = 'ACTIVE'
               LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $inst = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$inst && ($username === 'demo' || $username === 'demo_instructor')) {
            $classes = fetchInstructorClassesWithStats($pdo, 'DEMO_INSTRUCTOR');
            $totalStudents = 0;
            foreach ($classes as $c) {
                $totalStudents += (int) $c['enrolledCount'];
            }
            jsonResponse([
                'ok' => true,
                'profile' => [
                    'id' => 'DEMO_INSTRUCTOR',
                    'username' => 'demo',
                    'fullName' => 'Giảng viên Demo',
                    'avatarUrl' => '',
                    'role' => 'DEMO',
                    'createdAt' => '',
                    'isOwner' => $viewerAuth !== null && ($viewerAuth['instructorId'] ?? '') === 'DEMO_INSTRUCTOR',
                ],
                'stats' => [
                    'publishedCourses' => count($classes),
                    'totalEnrolledStudents' => $totalStudents,
                    'totalCourses' => count($classes),
                ],
                'courses' => $classes,
            ]);
        }

        if (!$inst) {
            jsonError('Không tìm thấy trang cá nhân giảng viên này.', 404);
        }

        $instId = (string) $inst['id'];
        $instEmail = (string) $inst['email'];
        $classes = fetchInstructorClassesWithStats($pdo, $instId);
        $totalStudents = 0;
        foreach ($classes as $c) {
            $totalStudents += (int) $c['enrolledCount'];
        }

        $courseCount = 0;
        try {
            $cStmt = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE owner_id = ?');
            $cStmt->execute([$instId]);
            $courseCount = (int) $cStmt->fetchColumn();
        } catch (Throwable) {
            $courseCount = count($classes);
        }

        $isOwner = $viewerAuth !== null && (
            ($viewerAuth['instructorId'] ?? '') === $instId
            || extractEmailUsername((string) ($viewerAuth['email'] ?? '')) === $username
        );

        jsonResponse([
            'ok' => true,
            'profile' => [
                'id' => $instId,
                'username' => extractEmailUsername($instEmail),
                'fullName' => (string) $inst['full_name'],
                'avatarUrl' => (string) ($inst['avatar_url'] ?? ''),
                'role' => 'OFFICIAL',
                'createdAt' => (string) ($inst['created_at'] ?? ''),
                'isOwner' => $isOwner,
            ],
            'stats' => [
                'publishedCourses' => count($classes),
                'totalEnrolledStudents' => $totalStudents,
                'totalCourses' => max($courseCount, count($classes)),
            ],
            'courses' => $classes,
        ]);
    }

    if ($action === 'student') {
        $viewerStudent = verifyProfileStudentToken(extractProfileStudentToken());

        $driver = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        $sql = $driver === 'mysql'
            ? "SELECT id, email, student_code, full_name, class_name, avatar_url, auth_provider, status, created_at
               FROM lms_students
               WHERE LOWER(SUBSTRING_INDEX(email, '@', 1)) = ? AND status = 'ACTIVE'
               LIMIT 1"
            : "SELECT id, email, student_code, full_name, class_name, avatar_url, auth_provider, status, created_at
               FROM lms_students
               WHERE LOWER(SUBSTR(email, 1, INSTR(email, '@') - 1)) = ? AND status = 'ACTIVE'
               LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $stu = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$stu) {
            jsonError('Không tìm thấy trang cá nhân sinh viên này.', 404);
        }

        $studentId = (string) $stu['id'];
        $studentEmail = (string) $stu['email'];
        $isOwner = $viewerStudent !== null && (
            ($viewerStudent['id'] ?? '') === $studentId
            || extractEmailUsername((string) ($viewerStudent['email'] ?? '')) === $username
        );

        $enrolled = fetchStudentEnrolledCourses($pdo, $studentId);

        jsonResponse([
            'ok' => true,
            'profile' => [
                'id' => $studentId,
                'username' => extractEmailUsername($studentEmail),
                'fullName' => (string) $stu['full_name'],
                'studentCode' => (string) ($stu['student_code'] ?? ''),
                'className' => (string) ($stu['class_name'] ?? ''),
                'avatarUrl' => (string) ($stu['avatar_url'] ?? ''),
                'createdAt' => (string) ($stu['created_at'] ?? ''),
                'isOwner' => $isOwner,
                // Only expose raw email to the logged-in owner
                'email' => $isOwner ? $studentEmail : '',
            ],
            'stats' => $enrolled['stats'],
            'enrolledCourses' => $enrolled['classes'],
        ]);
    }

    jsonError('Hành động không hợp lệ (hỗ trợ action=instructor hoặc action=student).', 400);
} catch (Throwable $e) {
    jsonError('Lỗi máy chủ khi tải trang cá nhân: ' . $e->getMessage(), 500);
}

<?php
declare(strict_types=1);

/**
 * VNEconomics LMS & Student Review Hub API
 *
 * Dual-auth model:
 * - Instructors authenticate with existing Admin Bearer HMAC token (Authorization: Bearer ...)
 * - Students authenticate with separate Student HMAC token (X-Student-Token: ...)
 *   so an instructor can preview /lms in the same browser without losing /admin login.
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_auth.php';
require_once __DIR__ . '/media.php';
require_once __DIR__ . '/r2_storage.php';
require_once __DIR__ . '/lms_credentials.php';
require_once __DIR__ . '/lms_seed_macro.php';
require_once __DIR__ . '/lms_seed_micro.php';
require_once __DIR__ . '/lms_seed_stat.php';
require_once __DIR__ . '/lms_seed_research.php';
require_once __DIR__ . '/lms_seed_critical.php';
require_once __DIR__ . '/lms_seed_intecon.php';
require_once __DIR__ . '/lms_seed_digmkt.php';
require_once __DIR__ . '/lms_seed_ecommerce.php';
require_once __DIR__ . '/lms_seed_blockchain.php';
require_once __DIR__ . '/lms_seed_mktprin.php';
require_once __DIR__ . '/lms_seed_engdig.php';
require_once __DIR__ . '/lms_seed_dbecon.php';
require_once __DIR__ . '/lms_seed_digec.php';
require_once __DIR__ . '/lms_seed_mmed.php';
require_once __DIR__ . '/lms_seed_prof.php';
require_once __DIR__ . '/lms_seed_proj.php';
require_once __DIR__ . '/lms_seed_crm.php';
require_once __DIR__ . '/lms_seed_exim.php';
require_once __DIR__ . '/lms_seed_care.php';
require_once __DIR__ . '/lms_seed_pr.php';
require_once __DIR__ . '/lms_seed_svmk.php';
require_once __DIR__ . '/lms_seed_imkt.php';
require_once __DIR__ . '/lms_seed_prod.php';
require_once __DIR__ . '/lms_seed_risk.php';
require_once __DIR__ . '/lms_seed_iblaw.php';
require_once __DIR__ . '/lms_seed_operations.php';
require_once __DIR__ . '/lms_seed_imc.php';
require_once __DIR__ . '/lms_seed_event.php';
require_once __DIR__ . '/lms_seed_brand.php';
require_once __DIR__ . '/lms_seed_english1.php';
require_once __DIR__ . '/lms_seed_english2.php';
require_once __DIR__ . '/lms_seed_english3.php';
require_once __DIR__ . '/lms_seed_english4.php';
require_once __DIR__ . '/lms_seed_english5.php';
require_once __DIR__ . '/lms_seed_english6.php';
require_once __DIR__ . '/lms_seed_hcm.php';
require_once __DIR__ . '/lms_seed_scisoc.php';
require_once __DIR__ . '/lms_seed_probstat.php';
require_once __DIR__ . '/lms_seed_bigdata.php';
require_once __DIR__ . '/lms_seed_digitrans.php';
require_once __DIR__ . '/lms_seed_aibusiness.php';
require_once __DIR__ . '/lms_seed_polecon.php';
require_once __DIR__ . '/lms_seed_digstrategy.php';
require_once __DIR__ . '/lms_seed_accounting.php';
require_once __DIR__ . '/lms_seed_partyhistory.php';
require_once __DIR__ . '/lms_seed_fintech.php';
require_once __DIR__ . '/lms_seed_genlaw.php';
require_once __DIR__ . '/lms_seed_multisales.php';
require_once __DIR__ . '/lms_seed_busintel.php';
require_once __DIR__ . '/lms_seed_mis.php';
require_once __DIR__ . '/lms_seed_ecsec.php';
require_once __DIR__ . '/lms_seed_leadership.php';
require_once __DIR__ . '/lms_seed_deproject.php';
require_once __DIR__ . '/lms_seed_orgbeh.php';

applyCorsHeaders();

const LMS_STUDENT_TOKEN_TTL = 2592000; // 30 days
const LMS_H5P_MAX_ZIP_BYTES = 26214400; // 25 MB
const LMS_H5P_MAX_FILES = 800;
const LMS_H5P_MAX_UNCOMPRESSED_BYTES = 83886080; // 80 MB

function lmsGetInstructorPlan(PDO $pdo, array $auth): string
{
    if (isMasterAdminUser($auth)) {
        return 'PREMIUM';
    }
    $id = (string) ($auth['instructorId'] ?? '');
    if ($id === '' || $id === 'DEMO_INSTRUCTOR') {
        return 'FREE';
    }
    try {
        $stmt = $pdo->prepare('SELECT plan FROM instructors WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $val = strtoupper(trim((string) ($stmt->fetchColumn() ?: 'FREE')));
        return $val === 'PREMIUM' ? 'PREMIUM' : 'FREE';
    } catch (Throwable) {
        return 'FREE';
    }
}

function lmsIsSafeH5pEntry(string $entryName): bool
{
    if ($entryName === '' || str_contains($entryName, "\0")) {
        return false;
    }
    if (str_contains($entryName, '\\') || str_starts_with($entryName, '/')) {
        return false;
    }
    $parts = explode('/', $entryName);
    foreach ($parts as $p) {
        if ($p === '..' || $p === '.') {
            return false;
        }
    }
    $ext = strtolower(pathinfo($entryName, PATHINFO_EXTENSION));
    if ($ext === '') {
        return false;
    }
    $allowed = [
        'json', 'js', 'mjs', 'css',
        'png', 'jpg', 'jpeg', 'webp', 'gif', 'svg',
        'woff', 'woff2', 'ttf', 'otf', 'eot',
        'mp3', 'wav', 'ogg', 'mp4', 'webm',
        'pdf', 'txt', 'vtt', 'srt',
    ];
    return in_array($ext, $allowed, true);
}

function lmsNowIso(): string
{
    return gmdate('Y-m-d\TH:i:s\Z');
}

function lmsId(string $prefix): string
{
    return $prefix . '_' . bin2hex(random_bytes(8));
}

function lmsGenerateJoinCode(): string
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $max = strlen($chars) - 1;
    $code = '';
    for ($i = 0; $i < 6; $i++) {
        $code .= $chars[random_int(0, $max)];
    }
    return $code;
}

function lmsEnsureUniqueJoinCode(PDO $pdo): string
{
    for ($i = 0; $i < 20; $i++) {
        $code = lmsGenerateJoinCode();
        $stmt = $pdo->prepare('SELECT 1 FROM lms_classes WHERE join_code = ? LIMIT 1');
        $stmt->execute([$code]);
        if (!$stmt->fetchColumn()) {
            return $code;
        }
    }
    return strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}

function issueLmsStudentToken(array $student, int $ttlSeconds = LMS_STUDENT_TOKEN_TTL): string
{
    $cfg = getAppConfig();
    $secret = (string) $cfg['hmac_secret'];
    $now = time();
    $payload = [
        'sub' => 'vne_lms_student',
        'studentId' => (string) ($student['id'] ?? ''),
        'email' => (string) ($student['email'] ?? ''),
        'studentCode' => (string) ($student['studentCode'] ?? $student['student_code'] ?? ''),
        'fullName' => (string) ($student['fullName'] ?? $student['full_name'] ?? ''),
        'className' => (string) ($student['className'] ?? $student['class_name'] ?? ''),
        'authProvider' => (string) ($student['authProvider'] ?? $student['auth_provider'] ?? 'LOCAL'),
        'avatarUrl' => (string) ($student['avatarUrl'] ?? $student['avatar_url'] ?? ''),
        'iat' => $now,
        'exp' => $now + $ttlSeconds,
    ];
    $payloadB64 = base64UrlEncode((string) json_encode($payload, JSON_UNESCAPED_UNICODE));
    $sig = hash_hmac('sha256', $payloadB64, $secret, true);
    return $payloadB64 . '.' . base64UrlEncode($sig);
}

function extractLmsStudentToken(): ?string
{
    $hdr = $_SERVER['HTTP_X_STUDENT_TOKEN'] ?? '';
    if (is_string($hdr) && trim($hdr) !== '') {
        return trim($hdr);
    }
    if (!empty($_GET['studentToken']) && is_string($_GET['studentToken'])) {
        return trim($_GET['studentToken']);
    }
    return null;
}

function verifyLmsStudentToken(?string $token): ?array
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
        'className' => (string) ($payload['className'] ?? ''),
        'authProvider' => (string) ($payload['authProvider'] ?? 'LOCAL'),
        'avatarUrl' => (string) ($payload['avatarUrl'] ?? ''),
    ];
}

function requireLmsStudentAuth(PDO $pdo): array
{
    $payload = verifyLmsStudentToken(extractLmsStudentToken());
    if ($payload === null || $payload['id'] === '') {
        jsonError('Vui lòng đăng nhập tài khoản Sinh viên để tiếp tục.', 401);
    }
    $stmt = $pdo->prepare('SELECT * FROM lms_students WHERE id = ? LIMIT 1');
    $stmt->execute([$payload['id']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        jsonError('Tài khoản sinh viên không tồn tại hoặc đã bị khóa.', 401);
    }
    return lmsMapStudent($row);
}

function lmsMapStudent(array $row): array
{
    return [
        'id' => (string) $row['id'],
        'email' => (string) $row['email'],
        'studentCode' => (string) ($row['student_code'] ?? ''),
        'fullName' => (string) ($row['full_name'] ?? ''),
        'className' => (string) ($row['class_name'] ?? ''),
        'authProvider' => (string) ($row['auth_provider'] ?? 'LOCAL'),
        'avatarUrl' => (string) ($row['avatar_url'] ?? ''),
        'createdAt' => (string) ($row['created_at'] ?? ''),
        'lastLoginAt' => (string) ($row['last_login_at'] ?? ''),
    ];
}

function lmsMapClass(array $row): array
{
    return [
        'id' => (string) $row['id'],
        'ownerId' => (string) $row['owner_id'],
        'courseId' => (string) ($row['course_id'] ?? ''),
        'title' => (string) $row['title'],
        'description' => (string) ($row['description'] ?? ''),
        'semester' => (string) ($row['semester'] ?? ''),
        'joinCode' => (string) $row['join_code'],
        'coverTheme' => (string) ($row['cover_theme'] ?? 'ocean-indigo'),
        'enrollmentMode' => (string) ($row['enrollment_mode'] ?? 'OPEN_CODE'),
        'status' => (string) ($row['status'] ?? 'PUBLISHED'),
        'allowQa' => ((int) ($row['allow_qa'] ?? 1)) === 1,
        'syllabus' => lmsDecodeJson($row['syllabus_json'] ?? null, null),
        'createdAt' => (string) ($row['created_at'] ?? ''),
        'updatedAt' => (string) ($row['updated_at'] ?? ''),
    ];
}

function lmsMapModule(array $row): array
{
    return [
        'id' => (string) $row['id'],
        'classId' => (string) $row['class_id'],
        'title' => (string) $row['title'],
        'description' => (string) ($row['description'] ?? ''),
        'sortOrder' => (int) ($row['sort_order'] ?? 0),
        'isPublished' => ((int) ($row['is_published'] ?? 1)) === 1,
        'createdAt' => (string) ($row['created_at'] ?? ''),
        'updatedAt' => (string) ($row['updated_at'] ?? ''),
    ];
}

function lmsDecodeJson(mixed $raw, mixed $fallback = null): mixed
{
    if (!is_string($raw) || trim($raw) === '') {
        return $fallback;
    }
    $decoded = json_decode($raw, true);
    return json_last_error() === JSON_ERROR_NONE ? $decoded : $fallback;
}

function lmsMapItem(array $row): array
{
    return [
        'id' => (string) $row['id'],
        'classId' => (string) $row['class_id'],
        'moduleId' => (string) $row['module_id'],
        'itemType' => (string) ($row['item_type'] ?? 'DOCUMENT'),
        'title' => (string) $row['title'],
        'summary' => (string) ($row['summary'] ?? ''),
        'contentText' => (string) ($row['content_text'] ?? ''),
        'fileUrl' => (string) ($row['file_url'] ?? ''),
        'fileName' => (string) ($row['file_name'] ?? ''),
        'fileSize' => (int) ($row['file_size'] ?? 0),
        'fileMime' => (string) ($row['file_mime'] ?? ''),
        'externalUrl' => (string) ($row['external_url'] ?? ''),
        'config' => lmsDecodeJson($row['config_json'] ?? null, []),
        'estimatedMinutes' => (int) ($row['estimated_minutes'] ?? 10),
        'sortOrder' => (int) ($row['sort_order'] ?? 0),
        'isPublished' => ((int) ($row['is_published'] ?? 1)) === 1,
        'createdAt' => (string) ($row['created_at'] ?? ''),
        'updatedAt' => (string) ($row['updated_at'] ?? ''),
    ];
}

function lmsMapProgress(array $row): array
{
    return [
        'id' => (string) $row['id'],
        'classId' => (string) $row['class_id'],
        'itemId' => (string) $row['item_id'],
        'studentId' => (string) $row['student_id'],
        'status' => (string) ($row['status'] ?? 'NOT_STARTED'),
        'score' => $row['score'] !== null ? (float) $row['score'] : null,
        'maxScore' => $row['max_score'] !== null ? (float) $row['max_score'] : null,
        'attemptsCount' => (int) ($row['attempts_count'] ?? 0),
        'bestScore' => $row['best_score'] !== null ? (float) $row['best_score'] : null,
        'payload' => lmsDecodeJson($row['payload_json'] ?? null, []),
        'completedAt' => (string) ($row['completed_at'] ?? ''),
        'updatedAt' => (string) ($row['updated_at'] ?? ''),
    ];
}

function lmsMapAnnouncement(array $row): array
{
    return [
        'id' => (string) $row['id'],
        'classId' => (string) $row['class_id'],
        'authorName' => (string) ($row['author_name'] ?? 'Giảng viên'),
        'title' => (string) $row['title'],
        'content' => (string) $row['content'],
        'isPinned' => ((int) ($row['is_pinned'] ?? 0)) === 1,
        'createdAt' => (string) ($row['created_at'] ?? ''),
    ];
}

function lmsMapQa(array $row): array
{
    return [
        'id' => (string) $row['id'],
        'classId' => (string) $row['class_id'],
        'itemId' => (string) ($row['item_id'] ?? ''),
        'parentId' => (string) ($row['parent_id'] ?? ''),
        'authorRole' => (string) ($row['author_role'] ?? 'STUDENT'),
        'authorId' => (string) ($row['author_id'] ?? ''),
        'authorName' => (string) ($row['author_name'] ?? ''),
        'studentCode' => (string) ($row['student_code'] ?? ''),
        'content' => (string) ($row['content'] ?? ''),
        'isResolved' => ((int) ($row['is_resolved'] ?? 0)) === 1,
        'isPinned' => ((int) ($row['is_pinned'] ?? 0)) === 1,
        'createdAt' => (string) ($row['created_at'] ?? ''),
    ];
}

function lmsMapReview(array $row): array
{
    return [
        'id' => (string) ($row['id'] ?? ''),
        'classId' => (string) ($row['class_id'] ?? ''),
        'studentId' => (string) ($row['student_id'] ?? ''),
        'studentName' => (string) ($row['student_name'] ?? ''),
        'studentCode' => (string) ($row['student_code'] ?? ''),
        'rating' => max(1, min(5, (int) ($row['rating'] ?? 5))),
        'comment' => (string) ($row['comment'] ?? ''),
        'createdAt' => (string) ($row['created_at'] ?? ''),
        'updatedAt' => (string) ($row['updated_at'] ?? ''),
    ];
}

function lmsBuildReviewSummary(PDO $pdo, string $classId): array
{
    $stmt = $pdo->prepare(
        'SELECT rating, COUNT(*) AS cnt FROM lms_reviews WHERE class_id = ? GROUP BY rating'
    );
    $stmt->execute([$classId]);
    $dist = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
    $total = 0;
    $sum = 0;
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $star = (int) ($r['rating'] ?? 0);
        $cnt = (int) ($r['cnt'] ?? 0);
        if ($star >= 1 && $star <= 5) {
            $dist[$star] = $cnt;
            $total += $cnt;
            $sum += $star * $cnt;
        }
    }
    $avg = $total > 0 ? round($sum / $total, 1) : 0.0;
    return [
        'averageRating' => $avg,
        'totalReviews' => $total,
        'distribution' => $dist,
    ];
}

function lmsInstructorOwnsClass(PDO $pdo, array $auth, string $classId): array
{
    $stmt = $pdo->prepare('SELECT * FROM lms_classes WHERE id = ? LIMIT 1');
    $stmt->execute([$classId]);
    $cls = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$cls) {
        jsonError('Không tìm thấy lớp LMS.', 404);
    }
    if (!isMasterAdminUser($auth) && (string) $cls['owner_id'] !== (string) $auth['instructorId']) {
        jsonError('Bạn không có quyền thao tác trên lớp LMS này.', 403);
    }
    return $cls;
}

function lmsSanitizeCoverTheme(mixed $raw): string
{
    $valid = ['ocean-indigo', 'emerald-forest', 'sunset-amber', 'royal-violet', 'rose-coral', 'slate-midnight'];
    $v = is_string($raw) ? trim($raw) : '';
    return in_array($v, $valid, true) ? $v : 'ocean-indigo';
}

function lmsSanitizeItemType(mixed $raw): string
{
    $valid = ['DOCUMENT', 'VIDEO', 'ARTICLE', 'PRACTICE_QUIZ', 'FLASHCARDS', 'ASSIGNMENT', 'H5P', 'EXAM_LINK'];
    $v = strtoupper(trim((string) ($raw ?? 'DOCUMENT')));
    return in_array($v, $valid, true) ? $v : 'DOCUMENT';
}

function lmsSanitizeUrl(mixed $raw): string
{
    $u = trim((string) ($raw ?? ''));
    if ($u === '') {
        return '';
    }
    if (str_starts_with($u, '/uploads/') && !str_contains($u, '..')) {
        return mb_substr($u, 0, 500);
    }
    if (preg_match('#^https?://#i', $u)) {
        return mb_substr($u, 0, 1000);
    }
    return '';
}

function lmsVerifyGoogleIdToken(string $idToken, string $expectedClientId): ?array
{
    if ($idToken === '' || $expectedClientId === '') {
        return null;
    }
    $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($idToken);
    $ctx = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
    $raw = @file_get_contents($url, false, $ctx);
    if (!is_string($raw) || $raw === '') {
        return null;
    }
    $info = json_decode($raw, true);
    if (!is_array($info)) {
        return null;
    }
    if (($info['aud'] ?? '') !== $expectedClientId) {
        return null;
    }
    if (($info['email_verified'] ?? 'false') !== 'true' && ($info['email_verified'] ?? false) !== true) {
        return null;
    }
    return $info;
}

try {
    $pdo = getDb();
    $driver = getDbDriver();
    ensureLmsSchema($pdo, $driver);
    ensureLmsCredentialSchema($pdo, $driver);
    ensureMacroEconomicsFreeCourse($pdo);
    ensureMicroEconomicsFreeCourse($pdo);
    ensureBusinessStatsFreeCourse($pdo);
    ensureResearchMethodsFreeCourse($pdo);
    ensureCriticalThinkingFreeCourse($pdo);
    ensureInternationalEconomicsFreeCourse($pdo);
    ensureDigitalMarketingFreeCourse($pdo);
    ensureMarketingPrinciplesFreeCourse($pdo);
    ensureEcommerceFreeCourse($pdo);
    ensureBlockchainFreeCourse($pdo);
    ensureEnglishDigitalEconomicsFreeCourse($pdo);
    ensureDatabasesEconomicsFreeCourse($pdo);
    ensureIntroDigitalEconomicsFreeCourse($pdo);
    ensureMultimediaCommFreeCourse($pdo);
    ensureProfessionalEtiquetteFreeCourse($pdo);
    ensureProjectManagementFreeCourse($pdo);
    ensureCrmFreeCourse($pdo);
    ensureExportImportFreeCourse($pdo);
    ensureCustomerCareFreeCourse($pdo);
    ensurePublicRelationsFreeCourse($pdo);
    ensureServicesMarketingFreeCourse($pdo);
    ensureInternationalMarketingFreeCourse($pdo);
    ensureProductManagementFreeCourse($pdo);
    ensureRiskManagementFreeCourse($pdo);
    ensureInternationalBusinessLawFreeCourse($pdo);
    ensureOperationsQualityFreeCourse($pdo);
    ensureIntegratedMarketingCommFreeCourse($pdo);
    ensureEventManagementFreeCourse($pdo);
    ensureBrandManagementFreeCourse($pdo);
    ensureEnglishLevel1FreeCourse($pdo);
    ensureEnglishLevel2FreeCourse($pdo);
    ensureEnglishLevel3FreeCourse($pdo);
    ensureEnglishLevel4FreeCourse($pdo);
    ensureEnglishLevel5FreeCourse($pdo);
    ensureEnglishLevel6FreeCourse($pdo);
    ensureHoChiMinhIdeologyFreeCourse($pdo);
    ensureScientificSocialismFreeCourse($pdo);
    ensureProbabilityStatisticsFreeCourse($pdo);
    ensureBigDataAnalyticsFreeCourse($pdo);
    ensureDigitalTransformationFreeCourse($pdo);
    ensureAiInBusinessFreeCourse($pdo);
    ensurePoliticalEconomyFreeCourse($pdo);
    ensureDigitalStrategyFreeCourse($pdo);
    ensureAccountingPrinciplesFreeCourse($pdo);
    ensurePartyHistoryFreeCourse($pdo);
    ensureFinancialTechnologyFreeCourse($pdo);
    ensureGeneralLawFreeCourse($pdo);
    ensureMultichannelSalesFreeCourse($pdo);
    ensureBusinessIntelligenceFreeCourse($pdo);
    ensureManagementInfoSystemsFreeCourse($pdo);
    ensureEcommerceSecurityFreeCourse($pdo);
    ensureLeadershipFreeCourse($pdo);
    ensureDigitalEconomicsProjectFreeCourse($pdo);
    ensureOrganizationalBehaviorFreeCourse($pdo);

    $action = trim((string) ($_GET['action'] ?? ''));
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    // Điểm VNE, chứng chỉ và huy hiệu NFT (api/lms_points.php, api/lms_credentials.php)
    lmsHandlePublicCredentialAction($pdo, $action);
    lmsHandleStudentRewardAction($pdo, $action, $method);
    lmsHandleInstructorCredentialAction($pdo, $action, $method);

    // =========================================================================
    // 1. STUDENT AUTHENTICATION ENDPOINTS
    // =========================================================================

    if ($action === 'student_auth_config') {
        $cfg = getAppConfig();
        jsonResponse([
            'ok' => true,
            'googleClientId' => (string) ($cfg['google_client_id'] ?? ''),
        ]);
    }

    if ($action === 'student_register' && $method === 'POST') {
        $body = readJsonBody();
        $email = strtolower(trim((string) ($body['email'] ?? '')));
        $password = (string) ($body['password'] ?? '');
        $fullName = mb_substr(trim((string) ($body['fullName'] ?? '')), 0, 120);
        $studentCode = mb_substr(strtoupper(trim((string) ($body['studentCode'] ?? ''))), 0, 40);
        $className = mb_substr(trim((string) ($body['className'] ?? '')), 0, 80);

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            jsonError('Email không hợp lệ.', 400);
        }
        if (strlen($password) < 6) {
            jsonError('Mật khẩu cần tối thiểu 6 ký tự.', 400);
        }
        if ($fullName === '') {
            jsonError('Vui lòng nhập Họ và tên.', 400);
        }
        if ($studentCode === '') {
            jsonError('Vui lòng nhập Mã số sinh viên (MSSV).', 400);
        }

        $dup = $pdo->prepare('SELECT id FROM lms_students WHERE email = ? LIMIT 1');
        $dup->execute([$email]);
        if ($dup->fetchColumn()) {
            jsonError('Email này đã được đăng ký. Vui lòng chuyển sang tab Đăng nhập.', 409);
        }

        $id = lmsId('stu');
        $now = lmsNowIso();
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare(
            'INSERT INTO lms_students (id, email, student_code, full_name, class_name, password_hash, auth_provider, status, created_at, last_login_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$id, $email, $studentCode, $fullName, $className, $hash, 'LOCAL', 'ACTIVE', $now, $now]);

        $student = [
            'id' => $id,
            'email' => $email,
            'studentCode' => $studentCode,
            'fullName' => $fullName,
            'className' => $className,
            'authProvider' => 'LOCAL',
            'avatarUrl' => '',
            'createdAt' => $now,
            'lastLoginAt' => $now,
        ];
        jsonResponse([
            'ok' => true,
            'token' => issueLmsStudentToken($student),
            'student' => $student,
        ]);
    }

    if ($action === 'student_login' && $method === 'POST') {
        $body = readJsonBody();
        $email = strtolower(trim((string) ($body['email'] ?? '')));
        $password = (string) ($body['password'] ?? '');
        if ($email === '' || $password === '') {
            jsonError('Vui lòng nhập đầy đủ Email và Mật khẩu.', 400);
        }
        $stmt = $pdo->prepare('SELECT * FROM lms_students WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            jsonError('Email hoặc mật khẩu không chính xác.', 401);
        }
        if (empty($row['password_hash'])) {
            jsonError('Tài khoản này đăng ký bằng Gmail (Google). Vui lòng bấm "Tiếp tục với Google" để đăng nhập.', 401);
        }
        if (!password_verify($password, (string) $row['password_hash'])) {
            jsonError('Email hoặc mật khẩu không chính xác.', 401);
        }
        $now = lmsNowIso();
        $pdo->prepare('UPDATE lms_students SET last_login_at = ? WHERE id = ?')->execute([$now, $row['id']]);
        $row['last_login_at'] = $now;
        $student = lmsMapStudent($row);
        jsonResponse([
            'ok' => true,
            'token' => issueLmsStudentToken($student),
            'student' => $student,
        ]);
    }

    if ($action === 'student_google_login' && $method === 'POST') {
        $body = readJsonBody();
        $credential = trim((string) ($body['credential'] ?? ''));
        $cfg = getAppConfig();
        $clientId = trim((string) ($cfg['google_client_id'] ?? ''));
        if ($clientId === '') {
            jsonError('Máy chủ chưa cấu hình Google Sign-In.', 400);
        }
        try {
            $info = verifyGoogleIdToken($credential, $clientId);
        } catch (Throwable $e) {
            jsonError($e->getMessage() ?: 'Không thể xác thực tài khoản Google. Vui lòng thử lại.', 401);
        }
        $email = strtolower(trim((string) ($info['email'] ?? '')));
        $googleSub = trim((string) ($info['sub'] ?? ''));
        $fullName = mb_substr(trim((string) ($info['name'] ?? $email)), 0, 120);
        $avatarUrl = mb_substr(trim((string) ($info['picture'] ?? '')), 0, 500);
        $now = lmsNowIso();

        $stmt = $pdo->prepare('SELECT * FROM lms_students WHERE email = ? OR google_sub = ? LIMIT 1');
        $stmt->execute([$email, $googleSub]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $pdo->prepare(
                'UPDATE lms_students SET google_sub = ?, avatar_url = ?, last_login_at = ? WHERE id = ?'
            )->execute([$googleSub, $avatarUrl !== '' ? $avatarUrl : ($row['avatar_url'] ?? ''), $now, $row['id']]);
            $row['google_sub'] = $googleSub;
            $row['avatar_url'] = $avatarUrl !== '' ? $avatarUrl : ($row['avatar_url'] ?? '');
            $row['last_login_at'] = $now;
            $student = lmsMapStudent($row);
        } else {
            $id = lmsId('stu');
            $pdo->prepare(
                'INSERT INTO lms_students (id, email, student_code, full_name, class_name, google_sub, avatar_url, auth_provider, status, created_at, last_login_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([$id, $email, '', $fullName, '', $googleSub, $avatarUrl, 'GOOGLE', 'ACTIVE', $now, $now]);
            $student = [
                'id' => $id,
                'email' => $email,
                'studentCode' => '',
                'fullName' => $fullName,
                'className' => '',
                'authProvider' => 'GOOGLE',
                'avatarUrl' => $avatarUrl,
                'createdAt' => $now,
                'lastLoginAt' => $now,
            ];
        }

        jsonResponse([
            'ok' => true,
            'token' => issueLmsStudentToken($student),
            'student' => $student,
        ]);
    }

    if ($action === 'student_me') {
        $student = requireLmsStudentAuth($pdo);
        jsonResponse(['ok' => true, 'student' => $student]);
    }

    if ($action === 'student_update_profile' && $method === 'POST') {
        $student = requireLmsStudentAuth($pdo);
        $body = readJsonBody();
        $fullName = mb_substr(trim((string) ($body['fullName'] ?? $student['fullName'])), 0, 120);
        $studentCode = mb_substr(strtoupper(trim((string) ($body['studentCode'] ?? $student['studentCode']))), 0, 40);
        $className = mb_substr(trim((string) ($body['className'] ?? $student['className'])), 0, 80);
        if ($fullName === '') {
            jsonError('Họ tên không được để trống.', 400);
        }
        $pdo->prepare('UPDATE lms_students SET full_name = ?, student_code = ?, class_name = ? WHERE id = ?')
            ->execute([$fullName, $studentCode, $className, $student['id']]);
        $student['fullName'] = $fullName;
        $student['studentCode'] = $studentCode;
        $student['className'] = $className;
        jsonResponse([
            'ok' => true,
            'token' => issueLmsStudentToken($student),
            'student' => $student,
        ]);
    }

    // =========================================================================
    // 2. PUBLIC CLASS PREVIEW BY JOIN CODE
    // =========================================================================

    if ($action === 'public_catalog') {
        $stmt = $pdo->query(
            "SELECT c.*,
                (SELECT COUNT(*) FROM lms_modules m WHERE m.class_id = c.id AND m.is_published = 1) AS modules_count,
                (SELECT COUNT(*) FROM lms_items i WHERE i.class_id = c.id AND i.is_published = 1) AS items_count,
                (SELECT COUNT(*) FROM lms_enrollments e WHERE e.class_id = c.id AND e.status = 'ACTIVE') AS students_count,
                (SELECT COUNT(*) FROM lms_reviews r WHERE r.class_id = c.id) AS reviews_count,
                (SELECT AVG(r.rating) FROM lms_reviews r WHERE r.class_id = c.id) AS avg_rating
             FROM lms_classes c
             WHERE c.enrollment_mode = 'OPEN_CATALOG' AND c.status = 'PUBLISHED'
             ORDER BY c.created_at DESC"
        );
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $courses = [];
        foreach ($rows as $row) {
            $mapped = lmsMapClass($row);
            $mapped['modulesCount'] = (int) ($row['modules_count'] ?? 0);
            $mapped['itemsCount'] = (int) ($row['items_count'] ?? 0);
            $mapped['studentsCount'] = (int) ($row['students_count'] ?? 0);
            $mapped['reviewsCount'] = (int) ($row['reviews_count'] ?? 0);
            $mapped['averageRating'] = $row['avg_rating'] !== null ? round((float) $row['avg_rating'], 1) : 0.0;
            $courses[] = $mapped;
        }
        jsonResponse(['ok' => true, 'courses' => $courses]);
    }

    if ($action === 'course_reviews') {
        $classId = trim((string) ($_GET['classId'] ?? ''));
        if ($classId === '') {
            jsonError('Thiếu mã khóa học (classId).', 400);
        }
        $summary = lmsBuildReviewSummary($pdo, $classId);
        $rStmt = $pdo->prepare(
            'SELECT * FROM lms_reviews WHERE class_id = ? ORDER BY updated_at DESC, created_at DESC LIMIT 200'
        );
        $rStmt->execute([$classId]);
        $reviews = array_map('lmsMapReview', $rStmt->fetchAll(PDO::FETCH_ASSOC));
        jsonResponse([
            'ok' => true,
            'summary' => $summary,
            'reviews' => $reviews,
        ]);
    }

    if ($action === 'lookup_class') {
        $code = strtoupper(trim((string) ($_GET['joinCode'] ?? '')));
        if ($code === '') {
            jsonError('Vui lòng nhập mã lớp.', 400);
        }
        $stmt = $pdo->prepare(
            "SELECT c.*, (SELECT COUNT(*) FROM lms_enrollments e WHERE e.class_id = c.id AND e.status = 'ACTIVE') AS students_count
             FROM lms_classes c WHERE UPPER(c.join_code) = ? LIMIT 1"
        );
        $stmt->execute([$code]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            jsonError('Không tìm thấy lớp ôn tập với mã này.', 404);
        }
        $mapped = lmsMapClass($row);
        $mapped['studentsCount'] = (int) ($row['students_count'] ?? 0);
        jsonResponse(['ok' => true, 'lmsClass' => $mapped]);
    }

    // =========================================================================
    // 3. INSTRUCTOR ENDPOINTS (requireAdminAuth)
    // =========================================================================

    if (in_array($action, [
        'instructor_classes',
        'lms_storage_status',
        'set_instructor_plan',
        'upload_h5p',
        'create_class',
        'update_class',
        'delete_class',
        'instructor_class_detail',
        'save_module',
        'delete_module',
        'reorder_modules',
        'save_item',
        'delete_item',
        'save_announcement',
        'delete_announcement',
        'update_enrollment',
        'instructor_grade_submission',
        'instructor_reply_qa',
        'toggle_resolve_qa',
        'delete_qa',
    ], true)) {
        $auth = requireAdminAuth();
        $ownerId = (string) ($auth['instructorId'] ?? 'DEMO_INSTRUCTOR');

        if ($action === 'lms_storage_status') {
            $plan = lmsGetInstructorPlan($pdo, $auth);
            jsonResponse([
                'ok' => true,
                'plan' => $plan,
                'isMasterAdmin' => isMasterAdminUser($auth),
                'r2Configured' => isR2Configured(),
                'maxH5pMb' => 25,
            ]);
        }

        if ($action === 'set_instructor_plan' && $method === 'POST') {
            if (!isMasterAdminUser($auth)) {
                jsonError('Chỉ Master Admin mới có quyền nâng/hạ gói Premium cho giảng viên.', 403);
            }
            $body = readJsonBody();
            $targetEmail = strtolower(trim((string) ($body['email'] ?? '')));
            $targetId = trim((string) ($body['instructorId'] ?? ''));
            $plan = strtoupper(trim((string) ($body['plan'] ?? 'FREE'))) === 'PREMIUM' ? 'PREMIUM' : 'FREE';
            if ($targetId !== '') {
                $stmt = $pdo->prepare('UPDATE instructors SET plan = ? WHERE id = ?');
                $stmt->execute([$plan, $targetId]);
            } elseif ($targetEmail !== '') {
                $stmt = $pdo->prepare('UPDATE instructors SET plan = ? WHERE LOWER(email) = ?');
                $stmt->execute([$plan, $targetEmail]);
            } else {
                jsonError('Thiếu email hoặc instructorId.', 400);
            }
            jsonResponse(['ok' => true, 'plan' => $plan]);
        }

        if ($action === 'upload_h5p' && $method === 'POST') {
            $plan = lmsGetInstructorPlan($pdo, $auth);
            if ($plan !== 'PREMIUM') {
                jsonError('Tính năng tải trực tiếp file .h5p chỉ dành cho tài khoản Premium để giúp giảm tải cho website. Tài khoản miễn phí vui lòng dán link/iframe H5P.', 403);
            }
            if (!class_exists('ZipArchive')) {
                jsonError('Máy chủ PHP chưa bật extension ZipArchive để giải nén gói .h5p.', 500);
            }
            if (empty($_FILES['file']) || !is_array($_FILES['file'])) {
                jsonError('Không tìm thấy tệp .h5p tải lên.', 400);
            }
            $file = $_FILES['file'];
            if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                jsonError('Tải tệp thất bại (mã lỗi ' . (int) $file['error'] . ').', 400);
            }
            $size = (int) ($file['size'] ?? 0);
            if ($size <= 0 || $size > LMS_H5P_MAX_ZIP_BYTES) {
                jsonError('Dung lượng gói .h5p vượt quá giới hạn 25 MB.', 400);
            }
            $origName = basename((string) ($file['name'] ?? 'content.h5p'));
            if (strtolower(pathinfo($origName, PATHINFO_EXTENSION)) !== 'h5p') {
                jsonError('Chỉ chấp nhận định dạng tệp .h5p hợp lệ.', 400);
            }

            $zip = new ZipArchive();
            if ($zip->open((string) $file['tmp_name']) !== true) {
                jsonError('Không thể mở gói .h5p (tệp có thể bị hỏng).', 400);
            }

            // Pre-validate archive structure & security rules
            $hasH5pJson = false;
            $validEntries = [];
            $totalUncompressed = 0;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                if (!is_array($stat)) {
                    continue;
                }
                $name = (string) ($stat['name'] ?? '');
                if ($name === '' || str_ends_with($name, '/')) {
                    continue;
                }
                if (strtolower($name) === 'h5p.json') {
                    $hasH5pJson = true;
                }
                if (!lmsIsSafeH5pEntry($name)) {
                    continue; // Skip unsafe / unsupported file types safely
                }
                $entrySize = max(0, (int) ($stat['size'] ?? 0));
                $totalUncompressed += $entrySize;
                if ($totalUncompressed > LMS_H5P_MAX_UNCOMPRESSED_BYTES) {
                    $zip->close();
                    jsonError('Gói .h5p sau giải nén vượt quá giới hạn 80 MB.', 400);
                }
                $validEntries[] = $name;
                if (count($validEntries) > LMS_H5P_MAX_FILES) {
                    $zip->close();
                    jsonError('Gói .h5p chứa quá nhiều tệp con (tối đa 800 tệp).', 400);
                }
            }

            if (!$hasH5pJson || count($validEntries) === 0) {
                $zip->close();
                jsonError('Tệp không đúng cấu trúc gói H5P (thiếu h5p.json).', 400);
            }

            $packageId = bin2hex(random_bytes(8));
            $ownerHash = substr(hash('sha256', $ownerId), 0, 10);
            $useR2 = isR2Configured();

            if ($useR2) {
                $r2Cfg = getR2Config();
                $prefix = "h5p/{$ownerHash}/{$packageId}";
                foreach ($validEntries as $relPath) {
                    $bytes = $zip->getFromName($relPath);
                    if ($bytes === false) {
                        continue;
                    }
                    $ct = r2GuessContentType($relPath);
                    $up = r2PutObject("{$prefix}/{$relPath}", $bytes, $ct);
                    if (empty($up['ok'])) {
                        $zip->close();
                        jsonError((string) ($up['error'] ?? 'Lỗi tải tệp H5P lên Cloudflare R2.'), 502);
                    }
                }
                $zip->close();
                jsonResponse([
                    'ok' => true,
                    'storage' => 'CLOUDFLARE_R2',
                    'h5pUrl' => $r2Cfg['public_base_url'] . '/' . $prefix,
                    'packageId' => $packageId,
                    'fileCount' => count($validEntries),
                    'totalBytes' => $totalUncompressed,
                ]);
            }

            // Local fallback inside /uploads/h5p/<packageId>/ (PHP execution disabled via .htaccess)
            $uploadsRoot = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';
            $targetRoot = $uploadsRoot . DIRECTORY_SEPARATOR . 'h5p' . DIRECTORY_SEPARATOR . $packageId;
            if (!is_dir($targetRoot) && !@mkdir($targetRoot, 0755, true) && !is_dir($targetRoot)) {
                $zip->close();
                jsonError('Máy chủ không thể tạo thư mục lưu gói H5P.', 500);
            }
            ensureUploadsSecurityHtaccess($uploadsRoot);
            foreach ($validEntries as $relPath) {
                $bytes = $zip->getFromName($relPath);
                if ($bytes === false) {
                    continue;
                }
                $dest = $targetRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relPath);
                $destDir = dirname($dest);
                if (!is_dir($destDir)) {
                    @mkdir($destDir, 0755, true);
                }
                @file_put_contents($dest, $bytes);
            }
            $zip->close();
            jsonResponse([
                'ok' => true,
                'storage' => 'LOCAL',
                'h5pUrl' => '/uploads/h5p/' . $packageId,
                'packageId' => $packageId,
                'fileCount' => count($validEntries),
                'totalBytes' => $totalUncompressed,
            ]);
        }

        if ($action === 'instructor_classes') {
            if (isMasterAdminUser($auth)) {
                $stmt = $pdo->query('SELECT * FROM lms_classes ORDER BY updated_at DESC');
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } else {
                $stmt = $pdo->prepare('SELECT * FROM lms_classes WHERE owner_id = ? ORDER BY updated_at DESC');
                $stmt->execute([$ownerId]);
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }

            $list = [];
            foreach ($rows as $row) {
                $cid = (string) $row['id'];
                $mc = $pdo->prepare('SELECT COUNT(*) FROM lms_modules WHERE class_id = ?');
                $mc->execute([$cid]);
                $ic = $pdo->prepare('SELECT COUNT(*) FROM lms_items WHERE class_id = ?');
                $ic->execute([$cid]);
                $sc = $pdo->prepare("SELECT COUNT(*) FROM lms_enrollments WHERE class_id = ? AND status = 'ACTIVE'");
                $sc->execute([$cid]);
                $pc = $pdo->prepare("SELECT COUNT(*) FROM lms_enrollments WHERE class_id = ? AND status = 'PENDING'");
                $pc->execute([$cid]);
                $qc = $pdo->prepare("SELECT COUNT(*) FROM lms_qa WHERE class_id = ? AND parent_id = '' AND is_resolved = 0");
                $qc->execute([$cid]);

                $item = lmsMapClass($row);
                $item['modulesCount'] = (int) $mc->fetchColumn();
                $item['itemsCount'] = (int) $ic->fetchColumn();
                $item['studentsCount'] = (int) $sc->fetchColumn();
                $item['pendingCount'] = (int) $pc->fetchColumn();
                $item['qaUnresolvedCount'] = (int) $qc->fetchColumn();
                $list[] = $item;
            }
            jsonResponse(['ok' => true, 'classes' => $list]);
        }

        if ($action === 'create_class' && $method === 'POST') {
            $body = readJsonBody();
            $title = mb_substr(trim((string) ($body['title'] ?? '')), 0, 200);
            if ($title === '') {
                jsonError('Vui lòng nhập tên lớp LMS / lớp ôn tập.', 400);
            }
            $courseId = mb_substr(trim((string) ($body['courseId'] ?? '')), 0, 64);
            $description = mb_substr(trim((string) ($body['description'] ?? '')), 0, 2000);
            $semester = mb_substr(trim((string) ($body['semester'] ?? '')), 0, 60);
            $coverTheme = lmsSanitizeCoverTheme($body['coverTheme'] ?? 'ocean-indigo');
            $enrollmentMode = in_array(strtoupper((string) ($body['enrollmentMode'] ?? 'OPEN_CODE')), ['OPEN_CATALOG', 'OPEN_CODE', 'APPROVAL', 'LOCKED'], true)
                ? strtoupper((string) $body['enrollmentMode'])
                : 'OPEN_CODE';
            $status = in_array(strtoupper((string) ($body['status'] ?? 'PUBLISHED')), ['PUBLISHED', 'DRAFT', 'ARCHIVED'], true)
                ? strtoupper((string) $body['status'])
                : 'PUBLISHED';
            $allowQa = !isset($body['allowQa']) || !empty($body['allowQa']) ? 1 : 0;

            $id = lmsId('lcls');
            $joinCode = lmsEnsureUniqueJoinCode($pdo);
            $now = lmsNowIso();

            $pdo->prepare(
                'INSERT INTO lms_classes (id, owner_id, course_id, title, description, semester, join_code, cover_theme, enrollment_mode, status, allow_qa, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([$id, $ownerId, $courseId, $title, $description, $semester, $joinCode, $coverTheme, $enrollmentMode, $status, $allowQa, $now, $now]);

            // Create a welcoming starter module so instructor can add materials right away
            $modId = lmsId('lmod');
            $pdo->prepare(
                'INSERT INTO lms_modules (id, class_id, title, description, sort_order, is_published, created_at, updated_at)
                 VALUES (?, ?, ?, ?, 0, 1, ?, ?)'
            )->execute([$modId, $id, 'Chương 1: Tài liệu tổng quan & Đề cương ôn tập', 'Thêm slide bài giảng, tài liệu PDF hoặc bài quiz ôn tập vào đây.', $now, $now]);

            $stmt = $pdo->prepare('SELECT * FROM lms_classes WHERE id = ? LIMIT 1');
            $stmt->execute([$id]);
            $created = lmsMapClass($stmt->fetch(PDO::FETCH_ASSOC));
            $created['modulesCount'] = 1;
            $created['itemsCount'] = 0;
            $created['studentsCount'] = 0;
            $created['pendingCount'] = 0;
            $created['qaUnresolvedCount'] = 0;
            jsonResponse(['ok' => true, 'lmsClass' => $created]);
        }

        if ($action === 'update_class' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['id'] ?? $body['classId'] ?? ''));
            $existing = lmsInstructorOwnsClass($pdo, $auth, $classId);

            $title = mb_substr(trim((string) ($body['title'] ?? $existing['title'])), 0, 200);
            if ($title === '') {
                jsonError('Tên lớp không được để trống.', 400);
            }
            $courseId = mb_substr(trim((string) ($body['courseId'] ?? $existing['course_id'])), 0, 64);
            $description = mb_substr(trim((string) ($body['description'] ?? $existing['description'])), 0, 2000);
            $semester = mb_substr(trim((string) ($body['semester'] ?? $existing['semester'])), 0, 60);
            $coverTheme = lmsSanitizeCoverTheme($body['coverTheme'] ?? $existing['cover_theme']);
            $enrollmentMode = in_array(strtoupper((string) ($body['enrollmentMode'] ?? $existing['enrollment_mode'])), ['OPEN_CATALOG', 'OPEN_CODE', 'APPROVAL', 'LOCKED'], true)
                ? strtoupper((string) ($body['enrollmentMode'] ?? $existing['enrollment_mode']))
                : (string) $existing['enrollment_mode'];
            $status = in_array(strtoupper((string) ($body['status'] ?? $existing['status'])), ['PUBLISHED', 'DRAFT', 'ARCHIVED'], true)
                ? strtoupper((string) ($body['status'] ?? $existing['status']))
                : (string) $existing['status'];
            $allowQa = isset($body['allowQa']) ? (!empty($body['allowQa']) ? 1 : 0) : (int) $existing['allow_qa'];
            $syllabusJson = array_key_exists('syllabus', $body)
                ? json_encode($body['syllabus'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                : ($existing['syllabus_json'] ?? null);
            $now = lmsNowIso();

            $pdo->prepare(
                'UPDATE lms_classes SET course_id=?, title=?, description=?, semester=?, cover_theme=?, enrollment_mode=?, status=?, allow_qa=?, syllabus_json=?, updated_at=? WHERE id=?'
            )->execute([$courseId, $title, $description, $semester, $coverTheme, $enrollmentMode, $status, $allowQa, $syllabusJson, $now, $classId]);

            $stmt = $pdo->prepare('SELECT * FROM lms_classes WHERE id = ? LIMIT 1');
            $stmt->execute([$classId]);
            jsonResponse(['ok' => true, 'lmsClass' => lmsMapClass($stmt->fetch(PDO::FETCH_ASSOC))]);
        }

        if ($action === 'delete_class' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? $body['id'] ?? ''));
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            foreach (['lms_qa', 'lms_announcements', 'lms_progress', 'lms_items', 'lms_modules', 'lms_enrollments'] as $tbl) {
                $pdo->prepare("DELETE FROM {$tbl} WHERE class_id = ?")->execute([$classId]);
            }
            $pdo->prepare('DELETE FROM lms_classes WHERE id = ?')->execute([$classId]);
            jsonResponse(['ok' => true]);
        }

        if ($action === 'instructor_class_detail') {
            $classId = trim((string) ($_GET['classId'] ?? ''));
            $clsRow = lmsInstructorOwnsClass($pdo, $auth, $classId);

            $mStmt = $pdo->prepare('SELECT * FROM lms_modules WHERE class_id = ? ORDER BY sort_order ASC, created_at ASC');
            $mStmt->execute([$classId]);
            $modules = array_map('lmsMapModule', $mStmt->fetchAll(PDO::FETCH_ASSOC));

            $iStmt = $pdo->prepare('SELECT * FROM lms_items WHERE class_id = ? ORDER BY sort_order ASC, created_at ASC');
            $iStmt->execute([$classId]);
            $items = array_map('lmsMapItem', $iStmt->fetchAll(PDO::FETCH_ASSOC));

            $aStmt = $pdo->prepare('SELECT * FROM lms_announcements WHERE class_id = ? ORDER BY is_pinned DESC, created_at DESC');
            $aStmt->execute([$classId]);
            $announcements = array_map('lmsMapAnnouncement', $aStmt->fetchAll(PDO::FETCH_ASSOC));

            $qStmt = $pdo->prepare('SELECT * FROM lms_qa WHERE class_id = ? ORDER BY is_pinned DESC, created_at ASC');
            $qStmt->execute([$classId]);
            $qaPosts = array_map('lmsMapQa', $qStmt->fetchAll(PDO::FETCH_ASSOC));

            $eStmt = $pdo->prepare(
                'SELECT e.*, s.email, s.student_code, s.full_name, s.class_name, s.avatar_url
                 FROM lms_enrollments e
                 INNER JOIN lms_students s ON s.id = e.student_id
                 WHERE e.class_id = ?
                 ORDER BY e.enrolled_at DESC'
            );
            $eStmt->execute([$classId]);
            $enrRows = $eStmt->fetchAll(PDO::FETCH_ASSOC);

            $pStmt = $pdo->prepare('SELECT * FROM lms_progress WHERE class_id = ?');
            $pStmt->execute([$classId]);
            $allProg = $pStmt->fetchAll(PDO::FETCH_ASSOC);
            $progByStudent = [];
            foreach ($allProg as $pr) {
                $progByStudent[(string) $pr['student_id']][] = $pr;
            }

            $totalPublishedItems = count(array_filter($items, static fn($it) => $it['isPublished']));
            $itemTypes = [];
            foreach ($items as $it) {
                $itemTypes[$it['id']] = $it['itemType'];
            }

            $enrollments = [];
            foreach ($enrRows as $er) {
                $sid = (string) $er['student_id'];
                $stuProgs = $progByStudent[$sid] ?? [];
                $completed = 0;
                $quizPctSum = 0.0;
                $quizCount = 0;
                foreach ($stuProgs as $sp) {
                    if (($sp['status'] ?? '') === 'COMPLETED') {
                        $completed++;
                    }
                    $itType = $itemTypes[(string) $sp['item_id']] ?? '';
                    if ($itType === 'PRACTICE_QUIZ' && $sp['best_score'] !== null && (float) ($sp['max_score'] ?? 0) > 0) {
                        $quizPctSum += ((float) $sp['best_score'] / (float) $sp['max_score']) * 100.0;
                        $quizCount++;
                    }
                }
                $enrollments[] = [
                    'id' => (string) $er['id'],
                    'classId' => $classId,
                    'studentId' => $sid,
                    'email' => (string) $er['email'],
                    'studentCode' => (string) ($er['student_code'] ?? ''),
                    'fullName' => (string) ($er['full_name'] ?? ''),
                    'className' => (string) ($er['class_name'] ?? ''),
                    'avatarUrl' => (string) ($er['avatar_url'] ?? ''),
                    'status' => (string) $er['status'],
                    'enrolledAt' => (string) $er['enrolled_at'],
                    'lastAccessedAt' => (string) ($er['last_accessed_at'] ?? ''),
                    'completedItems' => $completed,
                    'totalItems' => $totalPublishedItems,
                    'completionPercent' => $totalPublishedItems > 0 ? round(($completed / $totalPublishedItems) * 100) : 0,
                    'avgQuizPercent' => $quizCount > 0 ? round($quizPctSum / $quizCount, 1) : null,
                ];
            }

            jsonResponse([
                'ok' => true,
                'lmsClass' => lmsMapClass($clsRow),
                'modules' => $modules,
                'items' => $items,
                'announcements' => $announcements,
                'enrollments' => $enrollments,
                'progressList' => array_map('lmsMapProgress', $allProg),
                'qaPosts' => $qaPosts,
            ]);
        }

        if ($action === 'save_module' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            $id = trim((string) ($body['id'] ?? ''));
            $title = mb_substr(trim((string) ($body['title'] ?? '')), 0, 200);
            if ($title === '') {
                jsonError('Vui lòng nhập tên chương / module.', 400);
            }
            $description = mb_substr(trim((string) ($body['description'] ?? '')), 0, 1000);
            $isPublished = !isset($body['isPublished']) || !empty($body['isPublished']) ? 1 : 0;
            $now = lmsNowIso();

            if ($id !== '') {
                $sortOrder = isset($body['sortOrder']) ? (int) $body['sortOrder'] : 0;
                $pdo->prepare('UPDATE lms_modules SET title=?, description=?, sort_order=?, is_published=?, updated_at=? WHERE id=? AND class_id=?')
                    ->execute([$title, $description, $sortOrder, $isPublished, $now, $id, $classId]);
            } else {
                $id = lmsId('lmod');
                $maxStmt = $pdo->prepare('SELECT COALESCE(MAX(sort_order), -1) FROM lms_modules WHERE class_id = ?');
                $maxStmt->execute([$classId]);
                $sortOrder = isset($body['sortOrder']) ? (int) $body['sortOrder'] : ((int) $maxStmt->fetchColumn() + 1);
                $pdo->prepare(
                    'INSERT INTO lms_modules (id, class_id, title, description, sort_order, is_published, created_at, updated_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                )->execute([$id, $classId, $title, $description, $sortOrder, $isPublished, $now, $now]);
            }
            $pdo->prepare('UPDATE lms_classes SET updated_at = ? WHERE id = ?')->execute([$now, $classId]);
            $stmt = $pdo->prepare('SELECT * FROM lms_modules WHERE id = ? LIMIT 1');
            $stmt->execute([$id]);
            jsonResponse(['ok' => true, 'module' => lmsMapModule($stmt->fetch(PDO::FETCH_ASSOC))]);
        }

        if ($action === 'delete_module' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $moduleId = trim((string) ($body['moduleId'] ?? $body['id'] ?? ''));
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            $pdo->prepare('DELETE FROM lms_items WHERE class_id = ? AND module_id = ?')->execute([$classId, $moduleId]);
            $pdo->prepare('DELETE FROM lms_modules WHERE class_id = ? AND id = ?')->execute([$classId, $moduleId]);
            jsonResponse(['ok' => true]);
        }

        if ($action === 'reorder_modules' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $orderedIds = is_array($body['orderedIds'] ?? null) ? $body['orderedIds'] : [];
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            $stmt = $pdo->prepare('UPDATE lms_modules SET sort_order = ? WHERE id = ? AND class_id = ?');
            foreach (array_values($orderedIds) as $idx => $mid) {
                $stmt->execute([(int) $idx, (string) $mid, $classId]);
            }
            jsonResponse(['ok' => true]);
        }

        if ($action === 'save_item' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $moduleId = trim((string) ($body['moduleId'] ?? ''));
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            if ($moduleId === '') {
                jsonError('Thiếu moduleId.', 400);
            }
            $id = trim((string) ($body['id'] ?? ''));
            $itemType = lmsSanitizeItemType($body['itemType'] ?? 'DOCUMENT');
            $title = mb_substr(trim((string) ($body['title'] ?? '')), 0, 220);
            if ($title === '') {
                jsonError('Vui lòng nhập tiêu đề tài liệu / bài học.', 400);
            }
            $summary = mb_substr(trim((string) ($body['summary'] ?? '')), 0, 1000);
            $contentText = (string) ($body['contentText'] ?? '');
            $fileUrl = lmsSanitizeUrl($body['fileUrl'] ?? '');
            $fileName = mb_substr(trim((string) ($body['fileName'] ?? '')), 0, 255);
            $fileSize = max(0, (int) ($body['fileSize'] ?? 0));
            $fileMime = mb_substr(trim((string) ($body['fileMime'] ?? '')), 0, 120);
            $externalUrl = lmsSanitizeUrl($body['externalUrl'] ?? '');
            $configJson = json_encode($body['config'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $estimatedMinutes = max(1, min(600, (int) ($body['estimatedMinutes'] ?? 10)));
            $isPublished = !isset($body['isPublished']) || !empty($body['isPublished']) ? 1 : 0;
            $now = lmsNowIso();

            if ($id !== '') {
                $sortOrder = isset($body['sortOrder']) ? (int) $body['sortOrder'] : 0;
                $pdo->prepare(
                    'UPDATE lms_items SET module_id=?, item_type=?, title=?, summary=?, content_text=?, file_url=?, file_name=?, file_size=?, file_mime=?, external_url=?, config_json=?, estimated_minutes=?, sort_order=?, is_published=?, updated_at=?
                     WHERE id=? AND class_id=?'
                )->execute([$moduleId, $itemType, $title, $summary, $contentText, $fileUrl, $fileName, $fileSize, $fileMime, $externalUrl, $configJson, $estimatedMinutes, $sortOrder, $isPublished, $now, $id, $classId]);
            } else {
                $id = lmsId('litm');
                $maxStmt = $pdo->prepare('SELECT COALESCE(MAX(sort_order), -1) FROM lms_items WHERE module_id = ?');
                $maxStmt->execute([$moduleId]);
                $sortOrder = isset($body['sortOrder']) ? (int) $body['sortOrder'] : ((int) $maxStmt->fetchColumn() + 1);
                $pdo->prepare(
                    'INSERT INTO lms_items (id, class_id, module_id, item_type, title, summary, content_text, file_url, file_name, file_size, file_mime, external_url, config_json, estimated_minutes, sort_order, is_published, created_at, updated_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                )->execute([$id, $classId, $moduleId, $itemType, $title, $summary, $contentText, $fileUrl, $fileName, $fileSize, $fileMime, $externalUrl, $configJson, $estimatedMinutes, $sortOrder, $isPublished, $now, $now]);
            }
            $pdo->prepare('UPDATE lms_classes SET updated_at = ? WHERE id = ?')->execute([$now, $classId]);
            $stmt = $pdo->prepare('SELECT * FROM lms_items WHERE id = ? LIMIT 1');
            $stmt->execute([$id]);
            jsonResponse(['ok' => true, 'item' => lmsMapItem($stmt->fetch(PDO::FETCH_ASSOC))]);
        }

        if ($action === 'delete_item' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $itemId = trim((string) ($body['itemId'] ?? $body['id'] ?? ''));
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            $pdo->prepare('DELETE FROM lms_progress WHERE class_id = ? AND item_id = ?')->execute([$classId, $itemId]);
            $pdo->prepare('DELETE FROM lms_qa WHERE class_id = ? AND item_id = ?')->execute([$classId, $itemId]);
            $pdo->prepare('DELETE FROM lms_items WHERE class_id = ? AND id = ?')->execute([$classId, $itemId]);
            jsonResponse(['ok' => true]);
        }

        if ($action === 'save_announcement' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            $title = mb_substr(trim((string) ($body['title'] ?? '')), 0, 200);
            $content = trim((string) ($body['content'] ?? ''));
            if ($title === '' || $content === '') {
                jsonError('Vui lòng nhập đầy đủ tiêu đề và nội dung thông báo.', 400);
            }
            $isPinned = !empty($body['isPinned']) ? 1 : 0;
            $authorName = (string) ($auth['name'] ?? 'Giảng viên');
            $id = lmsId('lann');
            $now = lmsNowIso();
            $pdo->prepare(
                'INSERT INTO lms_announcements (id, class_id, author_name, title, content, is_pinned, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            )->execute([$id, $classId, $authorName, $title, $content, $isPinned, $now]);
            jsonResponse([
                'ok' => true,
                'announcement' => [
                    'id' => $id,
                    'classId' => $classId,
                    'authorName' => $authorName,
                    'title' => $title,
                    'content' => $content,
                    'isPinned' => $isPinned === 1,
                    'createdAt' => $now,
                ],
            ]);
        }

        if ($action === 'delete_announcement' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $id = trim((string) ($body['id'] ?? ''));
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            $pdo->prepare('DELETE FROM lms_announcements WHERE id = ? AND class_id = ?')->execute([$id, $classId]);
            jsonResponse(['ok' => true]);
        }

        if ($action === 'update_enrollment' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $enrollmentId = trim((string) ($body['enrollmentId'] ?? ''));
            $status = strtoupper(trim((string) ($body['status'] ?? 'ACTIVE')));
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            if (!in_array($status, ['ACTIVE', 'PENDING', 'REMOVED'], true)) {
                jsonError('Trạng thái không hợp lệ.', 400);
            }
            if ($status === 'REMOVED') {
                $pdo->prepare('DELETE FROM lms_enrollments WHERE id = ? AND class_id = ?')->execute([$enrollmentId, $classId]);
            } else {
                $pdo->prepare('UPDATE lms_enrollments SET status = ? WHERE id = ? AND class_id = ?')->execute([$status, $enrollmentId, $classId]);
            }
            jsonResponse(['ok' => true]);
        }

        if ($action === 'instructor_grade_submission' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $itemId = trim((string) ($body['itemId'] ?? ''));
            $studentId = trim((string) ($body['studentId'] ?? ''));
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            if ($itemId === '' || $studentId === '') {
                jsonError('Thiếu itemId hoặc studentId.', 400);
            }
            $score = isset($body['score']) && $body['score'] !== null ? (float) $body['score'] : null;
            $maxScore = isset($body['maxScore']) && $body['maxScore'] !== null ? (float) $body['maxScore'] : 10.0;
            $feedback = mb_substr(trim((string) ($body['teacherFeedback'] ?? '')), 0, 2000);
            $now = lmsNowIso();
            $graderName = (string) ($auth['name'] ?? 'Giảng viên');

            $exStmt = $pdo->prepare('SELECT * FROM lms_progress WHERE item_id = ? AND student_id = ? LIMIT 1');
            $exStmt->execute([$itemId, $studentId]);
            $ex = $exStmt->fetch(PDO::FETCH_ASSOC);

            if ($ex) {
                $payload = lmsDecodeJson($ex['payload_json'] ?? null, []);
                if (!is_array($payload)) {
                    $payload = [];
                }
                $payload['teacherFeedback'] = $feedback;
                $payload['gradedAt'] = $now;
                $payload['gradedBy'] = $graderName;
                $payloadJson = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $bestScore = $score !== null ? max((float) ($ex['best_score'] ?? 0), $score) : ($ex['best_score'] !== null ? (float) $ex['best_score'] : null);
                $completedAt = (string) ($ex['completed_at'] ?: $now);
                $pdo->prepare(
                    'UPDATE lms_progress SET status=?, score=?, max_score=?, best_score=?, payload_json=?, completed_at=?, updated_at=? WHERE id=?'
                )->execute(['COMPLETED', $score, $maxScore, $bestScore, $payloadJson, $completedAt, $now, $ex['id']]);
                $id = (string) $ex['id'];
            } else {
                $id = lmsId('lprg');
                $payloadJson = json_encode([
                    'teacherFeedback' => $feedback,
                    'gradedAt' => $now,
                    'gradedBy' => $graderName,
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $pdo->prepare(
                    'INSERT INTO lms_progress (id, class_id, item_id, student_id, status, score, max_score, attempts_count, best_score, payload_json, completed_at, updated_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?, ?)'
                )->execute([$id, $classId, $itemId, $studentId, 'COMPLETED', $score, $maxScore, $score, $payloadJson, $now, $now]);
            }

            $outStmt = $pdo->prepare('SELECT * FROM lms_progress WHERE id = ? LIMIT 1');
            lmsPointsForItem($pdo, $studentId, $classId, $itemId, true);
            $outStmt->execute([$id]);
            jsonResponse(['ok' => true, 'progress' => lmsMapProgress($outStmt->fetch(PDO::FETCH_ASSOC))]);
        }

        if ($action === 'instructor_reply_qa' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $parentId = trim((string) ($body['parentId'] ?? ''));
            $itemId = trim((string) ($body['itemId'] ?? ''));
            $content = trim((string) ($body['content'] ?? ''));
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            if ($content === '') {
                jsonError('Nội dung phản hồi không được để trống.', 400);
            }
            $id = lmsId('lqa');
            $now = lmsNowIso();
            $authorName = (string) ($auth['name'] ?? 'Giảng viên');
            $pdo->prepare(
                'INSERT INTO lms_qa (id, class_id, item_id, parent_id, author_role, author_id, author_name, student_code, content, is_resolved, is_pinned, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 0, ?)'
            )->execute([$id, $classId, $itemId, $parentId, 'INSTRUCTOR', $ownerId, $authorName, 'GV', $content, $now]);
            if ($parentId !== '') {
                $pdo->prepare('UPDATE lms_qa SET is_resolved = 1 WHERE id = ? AND class_id = ?')->execute([$parentId, $classId]);
            }
            jsonResponse([
                'ok' => true,
                'qaPost' => [
                    'id' => $id,
                    'classId' => $classId,
                    'itemId' => $itemId,
                    'parentId' => $parentId,
                    'authorRole' => 'INSTRUCTOR',
                    'authorId' => $ownerId,
                    'authorName' => $authorName,
                    'studentCode' => 'GV',
                    'content' => $content,
                    'isResolved' => false,
                    'isPinned' => false,
                    'createdAt' => $now,
                ],
            ]);
        }

        if ($action === 'toggle_resolve_qa' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $id = trim((string) ($body['id'] ?? ''));
            $isResolved = !empty($body['isResolved']) ? 1 : 0;
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            $pdo->prepare('UPDATE lms_qa SET is_resolved = ? WHERE id = ? AND class_id = ?')->execute([$isResolved, $id, $classId]);
            jsonResponse(['ok' => true]);
        }

        if ($action === 'delete_qa' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $id = trim((string) ($body['id'] ?? ''));
            lmsInstructorOwnsClass($pdo, $auth, $classId);
            $pdo->prepare('DELETE FROM lms_qa WHERE (id = ? OR parent_id = ?) AND class_id = ?')->execute([$id, $id, $classId]);
            jsonResponse(['ok' => true]);
        }
    }

    // =========================================================================
    // 4. STUDENT LEARNING ENDPOINTS (requireLmsStudentAuth)
    // =========================================================================

    if (in_array($action, [
        'student_dashboard',
        'join_class',
        'leave_class',
        'student_class_view',
        'save_progress',
        'post_qa',
        'save_review',
        'delete_review',
    ], true)) {
        $student = requireLmsStudentAuth($pdo);
        $studentId = $student['id'];

        if ($action === 'student_dashboard') {
            $stmt = $pdo->prepare(
                "SELECT c.*, e.status AS enrollment_status, e.enrolled_at, e.last_accessed_at
                 FROM lms_enrollments e
                 INNER JOIN lms_classes c ON c.id = e.class_id
                 WHERE e.student_id = ? AND e.status IN ('ACTIVE', 'PENDING')
                 ORDER BY e.enrolled_at DESC"
            );
            $stmt->execute([$studentId]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $classes = [];
            $totalCompletedAll = 0;
            $totalItemsAll = 0;

            foreach ($rows as $row) {
                $cid = (string) $row['id'];
                $itStmt = $pdo->prepare('SELECT id, title, item_type FROM lms_items WHERE class_id = ? AND is_published = 1 ORDER BY sort_order ASC');
                $itStmt->execute([$cid]);
                $pubItems = $itStmt->fetchAll(PDO::FETCH_ASSOC);

                $pStmt = $pdo->prepare('SELECT * FROM lms_progress WHERE class_id = ? AND student_id = ?');
                $pStmt->execute([$cid, $studentId]);
                $progs = $pStmt->fetchAll(PDO::FETCH_ASSOC);
                $progMap = [];
                foreach ($progs as $pr) {
                    $progMap[(string) $pr['item_id']] = $pr;
                }

                $completed = 0;
                $quizPctSum = 0.0;
                $quizCount = 0;
                $nextItemTitle = '';
                foreach ($pubItems as $pi) {
                    $iid = (string) $pi['id'];
                    $pr = $progMap[$iid] ?? null;
                    if ($pr && ($pr['status'] ?? '') === 'COMPLETED') {
                        $completed++;
                    } elseif ($nextItemTitle === '') {
                        $nextItemTitle = (string) $pi['title'];
                    }
                    if ($pr && ($pi['item_type'] ?? '') === 'PRACTICE_QUIZ' && $pr['best_score'] !== null && (float) ($pr['max_score'] ?? 0) > 0) {
                        $quizPctSum += ((float) $pr['best_score'] / (float) $pr['max_score']) * 100.0;
                        $quizCount++;
                    }
                }

                $total = count($pubItems);
                if (($row['enrollment_status'] ?? '') === 'ACTIVE') {
                    $totalCompletedAll += $completed;
                    $totalItemsAll += $total;
                }

                $revStmt = $pdo->prepare('SELECT COUNT(*) AS cnt, AVG(rating) AS avg_r FROM lms_reviews WHERE class_id = ?');
                $revStmt->execute([$cid]);
                $revRow = $revStmt->fetch(PDO::FETCH_ASSOC);

                $mapped = lmsMapClass($row);
                $mapped['enrollmentStatus'] = (string) $row['enrollment_status'];
                $mapped['enrolledAt'] = (string) $row['enrolled_at'];
                $mapped['lastAccessedAt'] = (string) ($row['last_accessed_at'] ?? '');
                $mapped['totalItems'] = $total;
                $mapped['completedItems'] = $completed;
                $mapped['completionPercent'] = $total > 0 ? round(($completed / $total) * 100) : 0;
                $mapped['avgQuizPercent'] = $quizCount > 0 ? round($quizPctSum / $quizCount, 1) : null;
                $mapped['nextItemTitle'] = $nextItemTitle;
                $mapped['reviewsCount'] = (int) ($revRow['cnt'] ?? 0);
                $mapped['averageRating'] = isset($revRow['avg_r']) && $revRow['avg_r'] !== null ? round((float) $revRow['avg_r'], 1) : 0.0;
                $classes[] = $mapped;
            }

            jsonResponse([
                'ok' => true,
                'classes' => $classes,
                'stats' => [
                    'enrolledCount' => count(array_filter($classes, static fn($c) => $c['enrollmentStatus'] === 'ACTIVE')),
                    'pendingCount' => count(array_filter($classes, static fn($c) => $c['enrollmentStatus'] === 'PENDING')),
                    'completedItems' => $totalCompletedAll,
                    'totalItems' => $totalItemsAll,
                    'overallPercent' => $totalItemsAll > 0 ? round(($totalCompletedAll / $totalItemsAll) * 100) : 0,
                ],
            ]);
        }

        if ($action === 'join_class' && $method === 'POST') {
            $body = readJsonBody();
            $code = strtoupper(trim((string) ($body['joinCode'] ?? '')));
            if ($code === '') {
                jsonError('Vui lòng nhập Mã lớp (6 ký tự).', 400);
            }
            $stmt = $pdo->prepare('SELECT * FROM lms_classes WHERE UPPER(join_code) = ? LIMIT 1');
            $stmt->execute([$code]);
            $cls = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$cls) {
                jsonError('Không tìm thấy lớp ôn tập với mã này.', 404);
            }
            $mode = (string) ($cls['enrollment_mode'] ?? 'OPEN_CODE');
            if ($mode === 'LOCKED') {
                jsonError('Lớp này hiện đang khóa nhận sinh viên mới.', 403);
            }
            $cid = (string) $cls['id'];
            $enrStmt = $pdo->prepare('SELECT * FROM lms_enrollments WHERE class_id = ? AND student_id = ? LIMIT 1');
            $enrStmt->execute([$cid, $studentId]);
            $existing = $enrStmt->fetch(PDO::FETCH_ASSOC);
            $now = lmsNowIso();
            $status = $mode === 'APPROVAL' ? 'PENDING' : 'ACTIVE';

            if ($existing) {
                if (($existing['status'] ?? '') === 'REMOVED') {
                    $pdo->prepare('UPDATE lms_enrollments SET status = ?, enrolled_at = ? WHERE id = ?')->execute([$status, $now, $existing['id']]);
                } else {
                    $status = (string) $existing['status'];
                }
            } else {
                $pdo->prepare(
                    'INSERT INTO lms_enrollments (id, class_id, student_id, status, enrolled_at, last_accessed_at)
                     VALUES (?, ?, ?, ?, ?, ?)'
                )->execute([lmsId('lenr'), $cid, $studentId, $status, $now, $now]);
            }

            jsonResponse([
                'ok' => true,
                'status' => $status,
                'lmsClass' => lmsMapClass($cls),
            ]);
        }

        if ($action === 'leave_class' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $pdo->prepare('DELETE FROM lms_enrollments WHERE class_id = ? AND student_id = ?')->execute([$classId, $studentId]);
            jsonResponse(['ok' => true]);
        }

        if ($action === 'student_class_view') {
            $classId = trim((string) ($_GET['classId'] ?? ''));
            $enrStmt = $pdo->prepare("SELECT * FROM lms_enrollments WHERE class_id = ? AND student_id = ? AND status = 'ACTIVE' LIMIT 1");
            $enrStmt->execute([$classId, $studentId]);
            if (!$enrStmt->fetch(PDO::FETCH_ASSOC)) {
                jsonError('Bạn chưa tham gia lớp này hoặc đang chờ giảng viên duyệt.', 403);
            }
            $pdo->prepare('UPDATE lms_enrollments SET last_accessed_at = ? WHERE class_id = ? AND student_id = ?')
                ->execute([lmsNowIso(), $classId, $studentId]);

            $cStmt = $pdo->prepare('SELECT * FROM lms_classes WHERE id = ? LIMIT 1');
            $cStmt->execute([$classId]);
            $clsRow = $cStmt->fetch(PDO::FETCH_ASSOC);
            if (!$clsRow) {
                jsonError('Không tìm thấy lớp học.', 404);
            }

            $mStmt = $pdo->prepare('SELECT * FROM lms_modules WHERE class_id = ? AND is_published = 1 ORDER BY sort_order ASC, created_at ASC');
            $mStmt->execute([$classId]);
            $modules = array_map('lmsMapModule', $mStmt->fetchAll(PDO::FETCH_ASSOC));

            $iStmt = $pdo->prepare('SELECT * FROM lms_items WHERE class_id = ? AND is_published = 1 ORDER BY sort_order ASC, created_at ASC');
            $iStmt->execute([$classId]);
            $items = array_map('lmsMapItem', $iStmt->fetchAll(PDO::FETCH_ASSOC));

            $aStmt = $pdo->prepare('SELECT * FROM lms_announcements WHERE class_id = ? ORDER BY is_pinned DESC, created_at DESC');
            $aStmt->execute([$classId]);
            $announcements = array_map('lmsMapAnnouncement', $aStmt->fetchAll(PDO::FETCH_ASSOC));

            $pStmt = $pdo->prepare('SELECT * FROM lms_progress WHERE class_id = ? AND student_id = ?');
            $pStmt->execute([$classId, $studentId]);
            $progress = array_map('lmsMapProgress', $pStmt->fetchAll(PDO::FETCH_ASSOC));

            $qStmt = $pdo->prepare('SELECT * FROM lms_qa WHERE class_id = ? ORDER BY is_pinned DESC, created_at ASC');
            $qStmt->execute([$classId]);
            $qaPosts = array_map('lmsMapQa', $qStmt->fetchAll(PDO::FETCH_ASSOC));

            jsonResponse([
                'ok' => true,
                'lmsClass' => lmsMapClass($clsRow),
                'modules' => $modules,
                'items' => $items,
                'announcements' => $announcements,
                'progress' => $progress,
                'qaPosts' => $qaPosts,
            ]);
        }

        if ($action === 'save_progress' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $itemId = trim((string) ($body['itemId'] ?? ''));
            $status = strtoupper(trim((string) ($body['status'] ?? 'COMPLETED')));
            if (!in_array($status, ['NOT_STARTED', 'IN_PROGRESS', 'COMPLETED'], true)) {
                $status = 'COMPLETED';
            }
            $score = isset($body['score']) && $body['score'] !== null ? (float) $body['score'] : null;
            $maxScore = isset($body['maxScore']) && $body['maxScore'] !== null ? (float) $body['maxScore'] : null;
            $incrementAttempt = !empty($body['incrementAttempt']);
            $payloadJson = json_encode($body['payload'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            $enrStmt = $pdo->prepare("SELECT 1 FROM lms_enrollments WHERE class_id = ? AND student_id = ? AND status = 'ACTIVE' LIMIT 1");
            $enrStmt->execute([$classId, $studentId]);
            if (!$enrStmt->fetchColumn()) {
                jsonError('Bạn chưa có quyền ghi nhận tiến độ ở lớp này.', 403);
            }

            $now = lmsNowIso();
            $exStmt = $pdo->prepare('SELECT * FROM lms_progress WHERE item_id = ? AND student_id = ? LIMIT 1');
            $exStmt->execute([$itemId, $studentId]);
            $ex = $exStmt->fetch(PDO::FETCH_ASSOC);

            if ($ex) {
                $attempts = (int) ($ex['attempts_count'] ?? 0) + ($incrementAttempt ? 1 : 0);
                $bestScore = $ex['best_score'] !== null ? (float) $ex['best_score'] : null;
                if ($score !== null) {
                    $bestScore = $bestScore === null ? $score : max($bestScore, $score);
                }
                $completedAt = ($status === 'COMPLETED') ? ((string) ($ex['completed_at'] ?: $now)) : (string) ($ex['completed_at'] ?? '');
                $pdo->prepare(
                    'UPDATE lms_progress SET status=?, score=?, max_score=?, attempts_count=?, best_score=?, payload_json=?, completed_at=?, updated_at=? WHERE id=?'
                )->execute([$status, $score, $maxScore, $attempts, $bestScore, $payloadJson, $completedAt ?: null, $now, $ex['id']]);
                $id = (string) $ex['id'];
            } else {
                $id = lmsId('lprg');
                $attempts = $incrementAttempt ? 1 : 0;
                $bestScore = $score;
                $completedAt = ($status === 'COMPLETED') ? $now : null;
                $pdo->prepare(
                    'INSERT INTO lms_progress (id, class_id, item_id, student_id, status, score, max_score, attempts_count, best_score, payload_json, completed_at, updated_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                )->execute([$id, $classId, $itemId, $studentId, $status, $score, $maxScore, $attempts, $bestScore, $payloadJson, $completedAt, $now]);
            }

            $outStmt = $pdo->prepare('SELECT * FROM lms_progress WHERE id = ? LIMIT 1');
            $pointsAwarded = $status === 'COMPLETED' ? lmsPointsForItem($pdo, $studentId, $classId, $itemId) : 0;
            $outStmt->execute([$id]);
            jsonResponse(['ok' => true, 'progress' => lmsMapProgress($outStmt->fetch(PDO::FETCH_ASSOC)), 'pointsAwarded' => $pointsAwarded]);
        }

        if ($action === 'post_qa' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $itemId = trim((string) ($body['itemId'] ?? ''));
            $parentId = trim((string) ($body['parentId'] ?? ''));
            $content = mb_substr(trim((string) ($body['content'] ?? '')), 0, 2000);
            if ($content === '') {
                jsonError('Vui lòng nhập nội dung câu hỏi / bình luận.', 400);
            }
            $enrStmt = $pdo->prepare("SELECT 1 FROM lms_enrollments WHERE class_id = ? AND student_id = ? AND status = 'ACTIVE' LIMIT 1");
            $enrStmt->execute([$classId, $studentId]);
            if (!$enrStmt->fetchColumn()) {
                jsonError('Bạn chưa tham gia lớp này.', 403);
            }
            $id = lmsId('lqa');
            $now = lmsNowIso();
            $pdo->prepare(
                'INSERT INTO lms_qa (id, class_id, item_id, parent_id, author_role, author_id, author_name, student_code, content, is_resolved, is_pinned, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 0, ?)'
            )->execute([$id, $classId, $itemId, $parentId, 'STUDENT', $studentId, $student['fullName'], $student['studentCode'], $content, $now]);

            jsonResponse([
                'ok' => true,
                'qaPost' => [
                    'id' => $id,
                    'classId' => $classId,
                    'itemId' => $itemId,
                    'parentId' => $parentId,
                    'authorRole' => 'STUDENT',
                    'authorId' => $studentId,
                    'authorName' => $student['fullName'],
                    'studentCode' => $student['studentCode'],
                    'content' => $content,
                    'isResolved' => false,
                    'isPinned' => false,
                    'createdAt' => $now,
                ],
            ]);
        }

        if ($action === 'save_review' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            $rating = (int) ($body['rating'] ?? 0);
            $comment = mb_substr(trim((string) ($body['comment'] ?? '')), 0, 1500);
            if ($classId === '') {
                jsonError('Thiếu mã khóa học.', 400);
            }
            if ($rating < 1 || $rating > 5) {
                jsonError('Số sao đánh giá phải từ 1 đến 5.', 400);
            }
            $cStmt = $pdo->prepare('SELECT id FROM lms_classes WHERE id = ? LIMIT 1');
            $cStmt->execute([$classId]);
            if (!$cStmt->fetchColumn()) {
                jsonError('Không tìm thấy khóa học.', 404);
            }
            $now = lmsNowIso();
            $exStmt = $pdo->prepare('SELECT id, created_at FROM lms_reviews WHERE class_id = ? AND student_id = ? LIMIT 1');
            $exStmt->execute([$classId, $studentId]);
            $ex = $exStmt->fetch(PDO::FETCH_ASSOC);
            if ($ex) {
                $id = (string) $ex['id'];
                $pdo->prepare(
                    'UPDATE lms_reviews SET student_name=?, student_code=?, rating=?, comment=?, updated_at=? WHERE id=?'
                )->execute([$student['fullName'], $student['studentCode'], $rating, $comment, $now, $id]);
            } else {
                $id = lmsId('lrev');
                $pdo->prepare(
                    'INSERT INTO lms_reviews (id, class_id, student_id, student_name, student_code, rating, comment, created_at, updated_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
                )->execute([$id, $classId, $studentId, $student['fullName'], $student['studentCode'], $rating, $comment, $now, $now]);
            }
            $outStmt = $pdo->prepare('SELECT * FROM lms_reviews WHERE id = ? LIMIT 1');
            $outStmt->execute([$id]);
            $summary = lmsBuildReviewSummary($pdo, $classId);
            jsonResponse([
                'ok' => true,
                'review' => lmsMapReview($outStmt->fetch(PDO::FETCH_ASSOC)),
                'summary' => $summary,
            ]);
        }

        if ($action === 'delete_review' && $method === 'POST') {
            $body = readJsonBody();
            $classId = trim((string) ($body['classId'] ?? ''));
            if ($classId === '') {
                jsonError('Thiếu mã khóa học.', 400);
            }
            $pdo->prepare('DELETE FROM lms_reviews WHERE class_id = ? AND student_id = ?')
                ->execute([$classId, $studentId]);
            $summary = lmsBuildReviewSummary($pdo, $classId);
            jsonResponse([
                'ok' => true,
                'summary' => $summary,
            ]);
        }
    }

    jsonError('Hành động LMS không hợp lệ: ' . $action, 400);
} catch (Throwable $e) {
    error_log('[VNE_LMS_ERROR] ' . $e->getMessage());
    jsonError('Lỗi máy chủ LMS: ' . $e->getMessage(), 500);
}

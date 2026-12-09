<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - Database & Core HTTP Utilities
 * Supports Multi-Level Config Loading (outside webroot on Plesk) and Dual PDO (SQLite WAL / MySQL).
 */

@ini_set('display_errors', '0');
@ini_set('html_errors', '0');

require_once __DIR__ . '/schema.php';

/**
 * Resolve application config using Multi-Level Config Loader:
 * checks ./config.php -> ../config.php -> ../../config.php -> ../../../config.php
 * (keeping secrets safe outside httpdocs on Plesk shared hosting).
 */
function getAppConfig(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $defaults = [
        'db_driver' => 'sqlite',
        'sqlite_path' => '',
        'mysql' => [
            'host' => 'localhost',
            'port' => 3306,
            'dbname' => 'vne35060_wp_udx1z',
            'charset' => 'utf8mb4',
            'username' => '',
            'password' => '',
        ],
        'admin_passcodes' => ['vne2026', '8888'],
        'hmac_secret' => hash('sha256', __DIR__ . '|vneconomics-testing-platform-default-secret'),
        'cors_origins' => [
            'https://staging-store.vneconomics.com',
            'https://vneconomics.com',
            'http://localhost:3000',
            'http://127.0.0.1:3000',
            'http://localhost:5173',
            'http://127.0.0.1:5173',
        ],
        'default_instructor_email' => 'giangvien@vneconomics.com',
        'google_client_id' => '',
        'smtp' => [
            'enabled' => false,
            'host' => '',
            'port' => 465,
            'encryption' => 'ssl',
            'username' => '',
            'password' => '',
            'from_email' => 'noreply@vneconomics.com',
            'from_name' => 'VNEconomics Testing Platform',
            'timeout' => 12,
        ],
    ];

    $candidates = [
        __DIR__ . '/config.php',
        __DIR__ . '/.exam_config.php',
        dirname(__DIR__) . '/config.php',
        dirname(__DIR__) . '/.exam_config.php',
        dirname(__DIR__, 2) . '/config.php',
        dirname(__DIR__, 2) . '/.exam_config.php',
        dirname(__DIR__, 3) . '/config.php',
        dirname(__DIR__, 3) . '/.exam_config.php',
    ];

    $loaded = [];
    foreach ($candidates as $file) {
        if (@is_file($file) && @is_readable($file)) {
            $data = require $file;
            if (is_array($data)) {
                $loaded = $data;
                break;
            }
        }
    }

    $merged = array_replace_recursive($defaults, $loaded);
    if (isset($loaded['admin_passcodes']) && is_array($loaded['admin_passcodes'])) {
        $merged['admin_passcodes'] = array_values($loaded['admin_passcodes']);
    }

    $allowPublicDemo = ($merged['allow_public_demo_admin'] ?? true) !== false;
    if ($allowPublicDemo) {
        $passcodes = is_array($merged['admin_passcodes'] ?? null) ? $merged['admin_passcodes'] : [];
        if (!in_array('vne2026', $passcodes, true)) {
            $passcodes[] = 'vne2026';
        }
        $merged['admin_passcodes'] = $passcodes;
    }

    $cached = $merged;
    return $cached;
}

function applyCorsHeaders(): void
{
    $cfg = getAppConfig();
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $allowed = $cfg['cors_origins'] ?? [];

    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');

    if ($origin !== '' && (in_array($origin, $allowed, true) || str_starts_with($origin, 'http://localhost:') || str_starts_with($origin, 'http://127.0.0.1:'))) {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Vary: Origin');
    }

    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Admin-Token, X-Poll-Host-Key, X-Discussion-Host-Key, X-Requested-With');
    header('Access-Control-Max-Age: 3600');

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}

function jsonResponse(mixed $data, int $status = 200): never
{
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate');
    }
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function jsonError(string $message, int $status = 400, array $extra = []): never
{
    jsonResponse(array_merge(['ok' => false, 'error' => $message], $extra), $status);
}

function readJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        jsonError('Payload JSON không hợp lệ.', 400);
    }
    return $decoded;
}

function nowIso(): string
{
    return gmdate('Y-m-d\TH:i:s\Z');
}

function generateId(string $prefix = 'id'): string
{
    return $prefix . '_' . bin2hex(random_bytes(8));
}

function getClientIpAddress(): string
{
    $candidates = [
        $_SERVER['HTTP_CF_CONNECTING_IP'] ?? '',
        explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? ''))[0] ?? '',
        $_SERVER['REMOTE_ADDR'] ?? '',
    ];
    foreach ($candidates as $raw) {
        $ip = trim((string) $raw);
        if ($ip !== '' && filter_var($ip, FILTER_VALIDATE_IP)) {
            return substr($ip, 0, 64);
        }
    }
    return '0.0.0.0';
}

/**
 * Write cache/state files atomically via temp file + rename so concurrent readers
 * never observe a half-written or truncated 0-byte file.
 */
function atomicWriteFile(string $path, string $content): bool
{
    $dir = dirname($path);
    $tmp = $dir . DIRECTORY_SEPARATOR . '.' . basename($path) . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (@file_put_contents($tmp, $content, LOCK_EX) === false) {
        return @file_put_contents($path, $content, LOCK_EX) !== false;
    }
    if (@rename($tmp, $path)) {
        return true;
    }
    @unlink($tmp);
    return @file_put_contents($path, $content, LOCK_EX) !== false;
}

/**
 * 2-File Versioned Snapshot Cache:
 * - <jsonPath>.ver (<=16 bytes): monotonic version stamp for O(1) zero-decode unchanged checks.
 * - <jsonPath>: pre-serialized JSON payload streamed directly on cache hit.
 */
function writeVersionedSnapshot(string $jsonPath, int $version, string $jsonPayload): void
{
    atomicWriteFile($jsonPath, $jsonPayload);
    atomicWriteFile($jsonPath . '.ver', (string) $version);
}

function readVersionedSnapshotVersion(string $jsonPath): int
{
    $verPath = $jsonPath . '.ver';
    if (!is_file($verPath)) {
        return 0;
    }
    $raw = @file_get_contents($verPath);
    return is_string($raw) ? (int) trim($raw) : 0;
}

function invalidateVersionedSnapshot(string $jsonPath): void
{
    @unlink($jsonPath . '.ver');
    @unlink($jsonPath);
}

function lobbySnapshotPath(string $examId, ?string $shiftId = null): string
{
    $key = md5($examId . '|' . ($shiftId ?? ''));
    return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_lobby_' . $key . '.json';
}

function invalidateLobbySnapshot(string $examId, ?string $shiftId = null): void
{
    if ($examId === '') {
        return;
    }
    if ($shiftId !== null && $shiftId !== '') {
        invalidateVersionedSnapshot(lobbySnapshotPath($examId, $shiftId));
    }
    invalidateVersionedSnapshot(lobbySnapshotPath($examId, null));
}

function proctorLiveVersionFile(): string
{
    return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_proctor_live.ver';
}

function getProctorLiveVersion(): int
{
    $file = proctorLiveVersionFile();
    if (!is_file($file)) {
        return 0;
    }
    $raw = @file_get_contents($file);
    return is_string($raw) ? (int) trim($raw) : 0;
}

function bumpProctorLiveVersion(): int
{
    $next = (int) round(microtime(true) * 1000);
    $prev = getProctorLiveVersion();
    if ($next <= $prev) {
        $next = $prev + 1;
    }
    atomicWriteFile(proctorLiveVersionFile(), (string) $next);
    return $next;
}

/**
 * Lightweight file-backed sliding window IP rate limiter for public PIN lookup / join endpoints.
 */
function checkIpRateLimit(string $bucket, int $maxHits = 45, int $windowSec = 60): void
{
    if ($maxHits <= 0 || $windowSec <= 0) {
        return;
    }
    $ip = getClientIpAddress();
    if ($ip === '127.0.0.1' || $ip === '::1') {
        return;
    }
    $key = md5($bucket . '|' . $ip);
    $file = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_rl_' . $key . '.json';
    $now = time();
    $hits = [];

    $fp = @fopen($file, 'c+');
    if ($fp) {
        if (@flock($fp, LOCK_EX)) {
            $raw = stream_get_contents($fp);
            $decoded = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
            if (is_array($decoded)) {
                foreach ($decoded as $ts) {
                    $t = (int) $ts;
                    if ($t >= $now - $windowSec) {
                        $hits[] = $t;
                    }
                }
            }
            if (count($hits) >= $maxHits) {
                @flock($fp, LOCK_UN);
                @fclose($fp);
                jsonError('Bạn thao tác quá nhanh. Vui lòng chờ vài giây rồi thử lại.', 429);
            }
            $hits[] = $now;
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($hits));
            fflush($fp);
            @flock($fp, LOCK_UN);
        }
        @fclose($fp);
    }
}

/**
 * Resolve SQLite storage path outside webroot when writable, falling back to protected ./data/.
 */
function resolveSqlitePath(array $cfg): string
{
    $custom = trim((string) ($cfg['sqlite_path'] ?? ''));
    if ($custom !== '') {
        $dir = dirname($custom);
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        return $custom;
    }

    // Outside webroot on Plesk: <domain_root>/.exam_data/vne_testing.sqlite
    $outsideDir = dirname(__DIR__, 2) . '/.exam_data';
    if (!is_dir($outsideDir)) {
        @mkdir($outsideDir, 0750, true);
    }
    if (is_dir($outsideDir) && is_writable($outsideDir)) {
        return $outsideDir . '/vne_testing.sqlite';
    }

    // Local fallback inside api/.data protected by .htaccess
    $localDir = __DIR__ . '/.data';
    if (!is_dir($localDir)) {
        @mkdir($localDir, 0750, true);
    }
    $htaccess = $localDir . '/.htaccess';
    if (!is_file($htaccess)) {
        @file_put_contents($htaccess, "Order deny,allow\nDeny from all\n");
    }
    return $localDir . '/vne_testing.sqlite';
}

function getDbDriver(): string
{
    $cfg = getAppConfig();
    $driver = strtolower((string) ($cfg['db_driver'] ?? 'sqlite'));
    return $driver === 'mysql' ? 'mysql' : 'sqlite';
}

function getDb(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $cfg = getAppConfig();
    $driver = getDbDriver();

    try {
        if ($driver === 'mysql') {
            $m = $cfg['mysql'];
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $m['host'] ?? 'localhost',
                (int) ($m['port'] ?? 3306),
                $m['dbname'] ?? 'vne35060_wp_udx1z',
                $m['charset'] ?? 'utf8mb4'
            );
            $pdo = new PDO($dsn, (string) ($m['username'] ?? ''), (string) ($m['password'] ?? ''), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 10,
            ]);
        } else {
            $path = resolveSqlitePath($cfg);
            $pdo = new PDO('sqlite:' . $path, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            $pdo->exec('PRAGMA journal_mode = WAL;');
            $pdo->exec('PRAGMA synchronous = NORMAL;');
            $pdo->exec('PRAGMA foreign_keys = ON;');
            $pdo->exec('PRAGMA busy_timeout = 10000;');
            $pdo->exec('PRAGMA temp_store = MEMORY;');
            $pdo->exec('PRAGMA cache_size = -16000;');
        }
    } catch (Throwable $e) {
        error_log('[VNE_TESTING_DB_ERROR] ' . $e->getMessage());
        jsonError('Không thể kết nối cơ sở dữ liệu hệ thống thi.', 500);
    }

    ensureExamSchema($pdo, $driver);
    return $pdo;
}

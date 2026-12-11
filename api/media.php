<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - Static Media Storage Helper & Upload Endpoint
 *
 * Offloads Base64 data:image/* payloads into static files under /uploads/<subdir>/<YYYYMM>/
 * served directly by Nginx/Apache with immutable browser caching (0 PHP RAM on polls).
 */

require_once __DIR__ . '/db.php';

function ensureUploadsSecurityHtaccess(string $uploadsRoot): void
{
    $htaccessPath = $uploadsRoot . DIRECTORY_SEPARATOR . '.htaccess';
    if (is_file($htaccessPath)) {
        return;
    }
    $rules = <<<'HTACCESS'
Options -Indexes
<IfModule mod_php.c>
    php_flag engine off
</IfModule>
<FilesMatch "\.(php|phtml|php3|php4|php5|phar|cgi|pl|sh)$">
    <IfModule mod_authz_core.c>
        Require all denied
    </IfModule>
    <IfModule !mod_authz_core.c>
        Order deny,allow
        Deny from all
    </IfModule>
</FilesMatch>
<IfModule mod_headers.c>
    <FilesMatch "\.(webp|png|jpe?g|gif)$">
        Header set Cache-Control "public, max-age=31536000, immutable"
        Header set X-Content-Type-Options "nosniff"
    </FilesMatch>
</IfModule>
HTACCESS;
    @file_put_contents($htaccessPath, $rules . "\n");
}

/**
 * Convert a validated Base64 data:image/* string into a static /uploads/... URL.
 * - Existing /uploads/... or https://... URLs are returned unchanged.
 * - Deduplicates identical images by SHA-256 content hash.
 * - Falls back gracefully to the original data URI if disk is not writable.
 */
function persistBase64ImageToStaticUrl(string $raw, string $subdir = 'misc', int $maxBytes = 1600000): string
{
    $trimmed = trim($raw);
    if ($trimmed === '' || !str_starts_with($trimmed, 'data:image/')) {
        return $trimmed;
    }

    if (!preg_match('#^data:image/(png|jpeg|jpg|webp|gif);base64,([A-Za-z0-9+/=\s]+)$#i', $trimmed, $m)) {
        return $trimmed;
    }

    $bytes = base64_decode($m[2], true);
    if ($bytes === false || $bytes === '' || strlen($bytes) > $maxBytes) {
        return $trimmed;
    }

    $imgInfo = @getimagesizefromstring($bytes);
    if (!is_array($imgInfo) || empty($imgInfo[2])) {
        return $trimmed;
    }

    $extMap = [
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_WEBP => 'webp',
        IMAGETYPE_GIF => 'gif',
    ];
    $ext = $extMap[(int) $imgInfo[2]] ?? null;
    if ($ext === null) {
        return $trimmed;
    }

    $safeSubdir = preg_replace('/[^a-z0-9_-]/i', '', strtolower($subdir)) ?: 'misc';
    $ym = gmdate('Ym');
    $uploadsRoot = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';
    $targetDir = $uploadsRoot . DIRECTORY_SEPARATOR . $safeSubdir . DIRECTORY_SEPARATOR . $ym;

    if (!is_dir($targetDir) && !@mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
        return $trimmed;
    }
    if (!is_writable($targetDir)) {
        return $trimmed;
    }

    ensureUploadsSecurityHtaccess($uploadsRoot);

    $filename = substr(hash('sha256', $bytes), 0, 20) . '_' . strlen($bytes) . '.' . $ext;
    $fullPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

    if (!is_file($fullPath)) {
        if (!atomicWriteFile($fullPath, $bytes)) {
            return $trimmed;
        }
    }

    return '/uploads/' . $safeSubdir . '/' . $ym . '/' . $filename;
}

function isAllowedMediaImageValue(string $val, int $maxDataUriLen = 1600000): bool
{
    if ($val === '') {
        return true;
    }
    if (str_starts_with($val, '/uploads/') && strlen($val) <= 255 && !str_contains($val, '..')) {
        return (bool) preg_match('#^/uploads/[a-z0-9_-]+/[0-9]{6}/[a-f0-9_]+\.(png|jpg|webp|gif)$#i', $val);
    }
    if (str_starts_with($val, 'https://') && strlen($val) <= 1024) {
        return true;
    }
    if (str_starts_with($val, 'data:image/') && strlen($val) <= $maxDataUriLen) {
        return true;
    }
    return false;
}

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    applyCorsHeaders();
    $action = (string) ($_GET['action'] ?? 'upload');
    $method = (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($action === 'upload' && $method === 'POST') {
        checkIpRateLimit('media_upload', 30, 60);
        $body = readJsonBody();
        $imageData = is_string($body['imageData'] ?? null) ? trim($body['imageData']) : '';
        $folder = is_string($body['folder'] ?? null) ? trim($body['folder']) : 'misc';
        $allowedFolders = ['disc', 'poll', 'questions', 'misc'];
        if (!in_array($folder, $allowedFolders, true)) {
            $folder = 'misc';
        }
        if ($imageData === '' || !str_starts_with($imageData, 'data:image/') || strlen($imageData) > 1600000) {
            jsonError('Ảnh tải lên không hợp lệ hoặc vượt quá dung lượng cho phép.', 400);
        }
        $url = persistBase64ImageToStaticUrl($imageData, $folder, 1600000);
        if (!str_starts_with($url, '/uploads/')) {
            jsonError('Không thể lưu ảnh tĩnh trên máy chủ lúc này.', 500);
        }
        jsonResponse(['ok' => true, 'url' => $url]);
    }

    jsonError('Action media không hợp lệ.', 400);
}

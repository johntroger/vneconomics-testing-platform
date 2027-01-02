<?php
declare(strict_types=1);

/**
 * Pure-PHP Cloudflare R2 (S3-compatible) SigV4 Object Uploader.
 * Zero Composer dependencies — uses PHP curl + hash_hmac('sha256').
 */

require_once __DIR__ . '/db.php';

function getR2Config(): array
{
    $cfg = getAppConfig();
    $r2 = is_array($cfg['cloudflare_r2'] ?? null) ? $cfg['cloudflare_r2'] : [];
    return [
        'enabled' => !empty($r2['enabled']),
        'account_id' => trim((string) ($r2['account_id'] ?? '')),
        'access_key_id' => trim((string) ($r2['access_key_id'] ?? '')),
        'secret_access_key' => trim((string) ($r2['secret_access_key'] ?? '')),
        'bucket' => trim((string) ($r2['bucket'] ?? '')),
        'public_base_url' => rtrim(trim((string) ($r2['public_base_url'] ?? '')), '/'),
    ];
}

function isR2Configured(): bool
{
    $r2 = getR2Config();
    return $r2['enabled']
        && $r2['account_id'] !== ''
        && $r2['access_key_id'] !== ''
        && $r2['secret_access_key'] !== ''
        && $r2['bucket'] !== ''
        && $r2['public_base_url'] !== '';
}

function r2GuessContentType(string $filename): string
{
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $map = [
        'json' => 'application/json; charset=utf-8',
        'js' => 'application/javascript; charset=utf-8',
        'mjs' => 'application/javascript; charset=utf-8',
        'css' => 'text/css; charset=utf-8',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'otf' => 'font/otf',
        'eot' => 'application/vnd.ms-fontobject',
        'mp3' => 'audio/mpeg',
        'wav' => 'audio/wav',
        'ogg' => 'audio/ogg',
        'mp4' => 'video/mp4',
        'webm' => 'video/webm',
        'pdf' => 'application/pdf',
        'txt' => 'text/plain; charset=utf-8',
        'vtt' => 'text/vtt; charset=utf-8',
        'srt' => 'text/plain; charset=utf-8',
    ];
    return $map[$ext] ?? 'application/octet-stream';
}

function r2EncodePath(string $objectKey): string
{
    $segments = explode('/', ltrim($objectKey, '/'));
    return implode('/', array_map('rawurlencode', $segments));
}

/**
 * Upload raw bytes to Cloudflare R2 via AWS Signature Version 4 PUT.
 *
 * @return array{ok: bool, url?: string, error?: string, status?: int}
 */
function r2PutObject(string $objectKey, string $body, string $contentType = 'application/octet-stream'): array
{
    $r2 = getR2Config();
    if (!isR2Configured()) {
        return ['ok' => false, 'error' => 'Cloudflare R2 chưa được cấu hình.'];
    }
    if (!function_exists('curl_init')) {
        return ['ok' => false, 'error' => 'Máy chủ PHP chưa bật extension cURL để tải lên R2.'];
    }

    $region = 'auto';
    $service = 's3';
    $host = $r2['account_id'] . '.r2.cloudflarestorage.com';
    $encodedKey = r2EncodePath($objectKey);
    $canonicalUri = '/' . rawurlencode($r2['bucket']) . '/' . $encodedKey;
    $endpointUrl = 'https://' . $host . $canonicalUri;

    $amzDate = gmdate('Ymd\THis\Z');
    $dateStamp = gmdate('Ymd');
    $payloadHash = hash('sha256', $body);
    $cacheControl = 'public, max-age=31536000, immutable';

    $canonicalHeaders =
        "cache-control:{$cacheControl}\n" .
        "content-type:{$contentType}\n" .
        "host:{$host}\n" .
        "x-amz-content-sha256:{$payloadHash}\n" .
        "x-amz-date:{$amzDate}\n";
    $signedHeaders = 'cache-control;content-type;host;x-amz-content-sha256;x-amz-date';

    $canonicalRequest =
        "PUT\n" .
        "{$canonicalUri}\n" .
        "\n" .
        "{$canonicalHeaders}\n" .
        "{$signedHeaders}\n" .
        "{$payloadHash}";

    $algorithm = 'AWS4-HMAC-SHA256';
    $credentialScope = "{$dateStamp}/{$region}/{$service}/aws4_request";
    $stringToSign =
        "{$algorithm}\n" .
        "{$amzDate}\n" .
        "{$credentialScope}\n" .
        hash('sha256', $canonicalRequest);

    $kDate = hash_hmac('sha256', $dateStamp, 'AWS4' . $r2['secret_access_key'], true);
    $kRegion = hash_hmac('sha256', $region, $kDate, true);
    $kService = hash_hmac('sha256', $service, $kRegion, true);
    $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);
    $signature = hash_hmac('sha256', $stringToSign, $kSigning);

    $authorization =
        "{$algorithm} Credential={$r2['access_key_id']}/{$credentialScope}, " .
        "SignedHeaders={$signedHeaders}, Signature={$signature}";

    $headers = [
        "Host: {$host}",
        "Content-Type: {$contentType}",
        "Cache-Control: {$cacheControl}",
        "x-amz-content-sha256: {$payloadHash}",
        "x-amz-date: {$amzDate}",
        "Authorization: {$authorization}",
        'Content-Length: ' . strlen($body),
    ];

    $ch = curl_init($endpointUrl);
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => 'PUT',
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
    ]);
    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($response === false || $curlErr !== '') {
        return ['ok' => false, 'error' => 'Lỗi kết nối Cloudflare R2: ' . $curlErr, 'status' => 0];
    }
    if ($httpCode < 200 || $httpCode >= 300) {
        return [
            'ok' => false,
            'error' => "Cloudflare R2 từ chối tải tệp (HTTP {$httpCode}).",
            'status' => $httpCode,
        ];
    }

    return [
        'ok' => true,
        'url' => $r2['public_base_url'] . '/' . $encodedKey,
        'status' => $httpCode,
    ];
}

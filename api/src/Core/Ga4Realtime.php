<?php
declare(strict_types=1);

/**
 * GA4 Realtime (Data API v1beta runRealtimeReport) client — activeUsers in last 30 minutes / 5 minutes.
 *
 * Config (api/config.php, outside webroot):
 *   'ga4' => [
 *     'property_id' => '123456789',                       // GA4 numeric Property ID (not G-XXXX)
 *     'service_account_json_path' => '/path/outside/webroot/ga4-sa.json',
 *     'cache_seconds' => 45,
 *   ]
 * The service account email must be added as "Viewer" on the GA4 property.
 * Fails soft: returns null when not configured or on any error (LoadGuard falls back to RPS).
 */

function ga4Config(): array
{
    $cfg = function_exists('getAppConfig') ? getAppConfig() : [];
    $g = is_array($cfg['ga4'] ?? null) ? $cfg['ga4'] : [];
    return [
        'property_id' => preg_replace('/\D/', '', (string) ($g['property_id'] ?? '')),
        'sa_path' => trim((string) ($g['service_account_json_path'] ?? '')),
        'cache_seconds' => max(20, min(300, (int) ($g['cache_seconds'] ?? 45))),
    ];
}

function ga4IsConfigured(): bool
{
    $c = ga4Config();
    return $c['property_id'] !== '' && $c['sa_path'] !== '' && @is_readable($c['sa_path']);
}

function ga4CacheFile(): string
{
    return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_ga4_realtime.json';
}

function ga4Base64Url(string $raw): string
{
    return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
}

function ga4HttpPost(string $url, string $body, array $headers, int $timeout = 6): ?array
{
    $ch = curl_init($url);
    if ($ch === false) {
        return null;
    }
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => $timeout,
        CURLOPT_CONNECTTIMEOUT => 4,
    ]);
    $resp = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if (!is_string($resp) || $code < 200 || $code >= 300) {
        return null;
    }
    $json = json_decode($resp, true);
    return is_array($json) ? $json : null;
}

function ga4AccessToken(array $sa): ?string
{
    $tokenCache = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_ga4_token.json';
    if (is_file($tokenCache)) {
        $c = json_decode((string) @file_get_contents($tokenCache), true);
        if (is_array($c) && !empty($c['token']) && (int) ($c['exp'] ?? 0) > time() + 60) {
            return (string) $c['token'];
        }
    }
    $email = (string) ($sa['client_email'] ?? '');
    $key = (string) ($sa['private_key'] ?? '');
    if ($email === '' || $key === '' || !function_exists('openssl_sign')) {
        return null;
    }
    $now = time();
    $header = ga4Base64Url((string) json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
    $claims = ga4Base64Url((string) json_encode([
        'iss' => $email,
        'scope' => 'https://www.googleapis.com/auth/analytics.readonly',
        'aud' => 'https://oauth2.googleapis.com/token',
        'iat' => $now,
        'exp' => $now + 3600,
    ]));
    $sig = '';
    if (!@openssl_sign($header . '.' . $claims, $sig, $key, OPENSSL_ALGO_SHA256)) {
        return null;
    }
    $jwt = $header . '.' . $claims . '.' . ga4Base64Url($sig);
    $res = ga4HttpPost(
        'https://oauth2.googleapis.com/token',
        http_build_query(['grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $jwt]),
        ['Content-Type: application/x-www-form-urlencoded']
    );
    $token = is_array($res) ? (string) ($res['access_token'] ?? '') : '';
    if ($token === '') {
        return null;
    }
    atomicWriteFile($tokenCache, (string) json_encode(['token' => $token, 'exp' => $now + (int) ($res['expires_in'] ?? 3000)]));
    return $token;
}

/**
 * @return array{activeUsers30m:int, activeUsers5m:int, fetchedAt:int}|null
 */
function fetchGa4RealtimeActiveUsers(): ?array
{
    if (!ga4IsConfigured() || !function_exists('curl_init')) {
        return null;
    }
    $cfg = ga4Config();
    $cacheFile = ga4CacheFile();
    $staleData = null;
    if (is_file($cacheFile)) {
        $c = json_decode((string) @file_get_contents($cacheFile), true);
        if (is_array($c)) {
            $staleData = $c['data'] ?? null;
            if (isset($c['fetchedAt']) && (time() - (int) $c['fetchedAt']) < $cfg['cache_seconds']) {
                return $staleData;
            }
        }
    }

    // Stale-while-revalidate singleflight lock prevents thundering herd on Google OAuth/GA4 API
    $lockFile = $cacheFile . '.lock';
    $lockFp = @fopen($lockFile, 'c+');
    if ($lockFp && !@flock($lockFp, LOCK_EX | LOCK_NB)) {
        @fclose($lockFp);
        return $staleData;
    }

    $data = null;
    $sa = json_decode((string) @file_get_contents($cfg['sa_path']), true);
    $token = is_array($sa) ? ga4AccessToken($sa) : null;
    if ($token !== null) {
        $res = ga4HttpPost(
            'https://analyticsdata.googleapis.com/v1beta/properties/' . $cfg['property_id'] . ':runRealtimeReport',
            (string) json_encode([
                'metrics' => [['name' => 'activeUsers']],
                'minuteRanges' => [
                    ['name' => 'last30', 'startMinutesAgo' => 29, 'endMinutesAgo' => 0],
                    ['name' => 'last5', 'startMinutesAgo' => 4, 'endMinutesAgo' => 0],
                ],
            ]),
            ['Authorization: Bearer ' . $token, 'Content-Type: application/json']
        );
        if (is_array($res)) {
            $u30 = 0;
            $u5 = 0;
            foreach (($res['rows'] ?? []) as $row) {
                $range = (string) ($row['dimensionValues'][0]['value'] ?? '');
                $val = (int) ($row['metricValues'][0]['value'] ?? 0);
                if ($range === 'last30') {
                    $u30 = $val;
                } elseif ($range === 'last5') {
                    $u5 = $val;
                }
            }
            $data = ['activeUsers30m' => $u30, 'activeUsers5m' => $u5, 'fetchedAt' => time()];
        }
    }

    // Cache result (even a failure) so GA4 quota (and page latency) is never hammered
    atomicWriteFile($cacheFile, (string) json_encode(['fetchedAt' => time(), 'data' => $data]));
    if ($lockFp) {
        @flock($lockFp, LOCK_UN);
        @fclose($lockFp);
    }
    return $data;
}

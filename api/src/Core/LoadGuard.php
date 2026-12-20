<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - Adaptive Load Shedding & Admission Control
 *
 * Zero-DB, rolling 60-second request rate + Linux CPU load monitor backed by a
 * tiny atomic JSON file in sys_get_temp_dir(). Protects ongoing exams (heartbeat,
 * submit, live proctoring) by temporarily gating new/heavy non-critical actions
 * when server load approaches saturation.
 */

function loadGuardMetricsFile(): string
{
    return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_load_metrics.json';
}

function loadGuardOverrideFile(): string
{
    return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_load_override.json';
}

function getLoadGuardConfig(): array
{
    $cfg = function_exists('getAppConfig') ? getAppConfig() : [];
    $lg = is_array($cfg['load_guard'] ?? null) ? $cfg['load_guard'] : [];
    return [
        'enabled' => ($lg['enabled'] ?? true) !== false,
        'warn_rps' => max(10, (int) ($lg['warn_rps'] ?? 60)),
        'shed_rps' => max(20, (int) ($lg['shed_rps'] ?? 95)),
        'critical_rps' => max(30, (int) ($lg['critical_rps'] ?? 140)),
        'warn_cpu_per_core' => max(0.3, (float) ($lg['warn_cpu_per_core'] ?? 0.90)),
        'shed_cpu_per_core' => max(0.5, (float) ($lg['shed_cpu_per_core'] ?? 1.35)),
        'critical_cpu_per_core' => max(0.8, (float) ($lg['critical_cpu_per_core'] ?? 1.90)),
        'min_rps_for_cpu_shed' => max(0.0, (float) ($lg['min_rps_for_cpu_shed'] ?? 8.0)),
        // GA4 realtime concurrent users (last 5 min) -> capacity thresholds (EP=40 plan ~ 1000-1500 CCU)
        'ga4_warn_users' => max(10, (int) ($lg['ga4_warn_users'] ?? 500)),
        'ga4_shed_users' => max(20, (int) ($lg['ga4_shed_users'] ?? 900)),
        'ga4_critical_users' => max(30, (int) ($lg['ga4_critical_users'] ?? 1300)),
        'retry_after_seconds' => max(10, min(180, (int) ($lg['retry_after_seconds'] ?? 30))),
        'manual_override' => strtoupper(trim((string) ($lg['manual_override'] ?? ''))),
    ];
}

function readLoadGuardManualOverride(): ?array
{
    $cfg = getLoadGuardConfig();
    if (in_array($cfg['manual_override'], ['NORMAL', 'ELEVATED', 'HIGH', 'CRITICAL'], true)) {
        return [
            'level' => $cfg['manual_override'],
            'reason' => 'Cấu hình bảo vệ tải từ máy chủ.',
            'expiresAt' => null,
            'source' => 'CONFIG',
        ];
    }
    $file = loadGuardOverrideFile();
    if (!is_file($file)) {
        return null;
    }
    $raw = @file_get_contents($file);
    $data = is_string($raw) ? json_decode($raw, true) : null;
    if (!is_array($data)) {
        return null;
    }
    $exp = isset($data['expiresAt']) ? (int) $data['expiresAt'] : 0;
    if ($exp > 0 && time() > $exp) {
        @unlink($file);
        return null;
    }
    $lvl = strtoupper(trim((string) ($data['level'] ?? '')));
    if (!in_array($lvl, ['NORMAL', 'ELEVATED', 'HIGH', 'CRITICAL'], true)) {
        return null;
    }
    return [
        'level' => $lvl,
        'reason' => (string) ($data['reason'] ?? 'Quản trị viên bật chế độ bảo vệ tải tạm thời.'),
        'expiresAt' => $exp > 0 ? $exp : null,
        'source' => 'ADMIN',
    ];
}

function setLoadGuardManualOverride(string $level, int $durationSec = 600, string $reason = ''): void
{
    $clean = strtoupper(trim($level));
    $file = loadGuardOverrideFile();
    if ($clean === '' || $clean === 'AUTO') {
        @unlink($file);
        return;
    }
    if (!in_array($clean, ['NORMAL', 'ELEVATED', 'HIGH', 'CRITICAL'], true)) {
        return;
    }
    $payload = [
        'level' => $clean,
        'reason' => trim($reason) !== '' ? trim($reason) : 'Quản trị viên kích hoạt chế độ điều tiết tải.',
        'expiresAt' => $durationSec > 0 ? (time() + min(3600, max(30, $durationSec))) : 0,
        'updatedAt' => time(),
    ];
    atomicWriteFile($file, (string) json_encode($payload, JSON_UNESCAPED_UNICODE));
}

/**
 * Record 1 incoming API hit into a 5-second rolling bucket (kept for 60s) and return recent 15s RPS.
 */
function recordLoadGuardHit(int $weight = 1): float
{
    $file = loadGuardMetricsFile();
    $now = time();
    $bucketKey = (string) (intdiv($now, 5) * 5);
    $cutoff = $now - 60;
    $recentCutoff = $now - 15;
    $recentHits = $weight;

    $fp = @fopen($file, 'c+');
    if ($fp) {
        if (@flock($fp, LOCK_EX | LOCK_NB)) {
            $raw = stream_get_contents($fp);
            $buckets = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
            if (!is_array($buckets)) {
                $buckets = [];
            }
            $pruned = [];
            foreach ($buckets as $k => $v) {
                $ts = (int) $k;
                if ($ts >= $cutoff) {
                    $pruned[(string) $ts] = (int) $v;
                }
            }
            $pruned[$bucketKey] = ($pruned[$bucketKey] ?? 0) + $weight;
            $recentHits = 0;
            foreach ($pruned as $k => $v) {
                if ((int) $k >= $recentCutoff) {
                    $recentHits += (int) $v;
                }
            }
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, (string) json_encode($pruned));
            fflush($fp);
            @flock($fp, LOCK_UN);
        } else {
            @fclose($fp);
            return readCurrentRollingRps();
        }
        @fclose($fp);
    }

    return round($recentHits / 15.0, 2);
}

function readCurrentRollingRps(): float
{
    $file = loadGuardMetricsFile();
    if (!is_file($file)) {
        return 0.0;
    }
    $raw = @file_get_contents($file);
    $buckets = is_string($raw) ? json_decode($raw, true) : null;
    if (!is_array($buckets)) {
        return 0.0;
    }
    $recentCutoff = time() - 15;
    $sum = 0;
    foreach ($buckets as $k => $v) {
        if ((int) $k >= $recentCutoff) {
            $sum += (int) $v;
        }
    }
    return round($sum / 15.0, 2);
}

function readSystemCpuLoad1m(): ?float
{
    if (!function_exists('sys_getloadavg')) {
        return null;
    }
    $avg = @sys_getloadavg();
    if (is_array($avg) && isset($avg[0]) && is_numeric($avg[0])) {
        return round((float) $avg[0], 2);
    }
    return null;
}

function readSystemCpuCoreCount(): int
{
    static $cachedCores = null;
    if ($cachedCores !== null) {
        return $cachedCores;
    }
    $cores = 0;
    if (@is_readable('/proc/cpuinfo')) {
        $info = @file_get_contents('/proc/cpuinfo');
        if (is_string($info) && $info !== '') {
            $cores = preg_match_all('/^processor\s*:/m', $info);
        }
    }
    if ($cores < 1) {
        $envCores = (int) getenv('NUMBER_OF_PROCESSORS');
        $cores = $envCores >= 1 ? $envCores : 8;
    }
    $cachedCores = max(1, $cores);
    return $cachedCores;
}

/**
 * Evaluate current system load status without touching the database.
 */
function evaluateSystemLoadStatus(bool $recordHit = false, int $hitWeight = 1): array
{
    $cfg = getLoadGuardConfig();
    $rps = $recordHit ? recordLoadGuardHit($hitWeight) : readCurrentRollingRps();
    $cpuLoad = readSystemCpuLoad1m();
    $cpuCores = readSystemCpuCoreCount();
    $cpuPerCore = $cpuLoad !== null ? round($cpuLoad / $cpuCores, 2) : null;

    require_once __DIR__ . '/Ga4Realtime.php';
    $ga4 = fetchGa4RealtimeActiveUsers();
    $ga4Users5m = $ga4 !== null ? (int) $ga4['activeUsers5m'] : null;
    $ga4Users30m = $ga4 !== null ? (int) $ga4['activeUsers30m'] : null;
    $ga4Ratio = $ga4Users5m !== null && $cfg['ga4_shed_users'] > 0
        ? ($ga4Users5m / $cfg['ga4_shed_users']) * 85.0
        : 0.0;

    $rpsRatio = $cfg['shed_rps'] > 0 ? ($rps / $cfg['shed_rps']) * 85.0 : 0.0;
    $cpuRatio = ($cpuPerCore !== null && $cfg['shed_cpu_per_core'] > 0)
        ? ($cpuPerCore / $cfg['shed_cpu_per_core']) * 85.0
        : 0.0;

    // On shared Plesk hosts, host-level sys_getloadavg() includes unrelated tenants.
    // Base loadPercent strictly on THIS app's own RPS unless our app is actively under load
    // (rps >= min_rps_for_cpu_shed), so 1 user / idle traffic reports 0-2% instead of shared-host noise.
    $appIsBusy = $rps >= $cfg['min_rps_for_cpu_shed'];
    $loadPercent = $appIsBusy
        ? (int) min(100, max(0, round(max($rpsRatio, $cpuRatio, $ga4Ratio))))
        : (int) min(100, max(0, round(max($rpsRatio, $ga4Ratio))));

    $level = 'NORMAL';
    if ($cfg['enabled']) {
        $cpuCritical = $appIsBusy && $cpuPerCore !== null && $cpuPerCore >= $cfg['critical_cpu_per_core'];
        $cpuHigh = $appIsBusy && $cpuPerCore !== null && $cpuPerCore >= $cfg['shed_cpu_per_core'];
        $cpuElevated = $appIsBusy && $cpuPerCore !== null && $cpuPerCore >= $cfg['warn_cpu_per_core'];

        $ga4Critical = $ga4Users5m !== null && $ga4Users5m >= $cfg['ga4_critical_users'];
        $ga4High = $ga4Users5m !== null && $ga4Users5m >= $cfg['ga4_shed_users'];
        $ga4Elevated = $ga4Users5m !== null && $ga4Users5m >= $cfg['ga4_warn_users'];

        if ($rps >= $cfg['critical_rps'] || $cpuCritical || $ga4Critical) {
            $level = 'CRITICAL';
        } elseif ($rps >= $cfg['shed_rps'] || $cpuHigh || $ga4High) {
            $level = 'HIGH';
        } elseif ($rps >= $cfg['warn_rps'] || $cpuElevated || $ga4Elevated) {
            $level = 'ELEVATED';
        }
    }

    $override = readLoadGuardManualOverride();
    $isOverride = false;
    $overrideExpiresIn = null;
    if ($override !== null) {
        $level = $override['level'];
        $isOverride = true;
        if ($override['expiresAt'] !== null) {
            $overrideExpiresIn = max(0, $override['expiresAt'] - time());
        }
        if ($level === 'ELEVATED') {
            $loadPercent = max($loadPercent, 75);
        } elseif ($level === 'HIGH') {
            $loadPercent = max($loadPercent, 88);
        } elseif ($level === 'CRITICAL') {
            $loadPercent = max($loadPercent, 96);
        } elseif ($level === 'NORMAL') {
            $loadPercent = min($loadPercent, 35);
        }
    }

    $lockedFeatures = [];
    $retryAfterSec = 0;
    $message = 'Hệ thống đang hoạt động ổn định.';

    if ($level === 'ELEVATED') {
        $message = 'Hệ thống đang có lượng truy cập cao. Các ca thi đang diễn ra vẫn ổn định; giảng viên nên hạn chế mở thêm phiên nặng cùng lúc.';
    } elseif ($level === 'HIGH') {
        $lockedFeatures = ['CREATE_EXAM', 'IMPORT_BANK', 'CREATE_GAME', 'CREATE_POLL', 'CREATE_DISCUSSION', 'CREATE_ATTENDANCE', 'HEAVY_REGRADE'];
        $retryAfterSec = $cfg['retry_after_seconds'];
        $message = 'Hệ thống đang gần đạt ngưỡng chịu tải tối đa. Để đảm bảo các ca thi đang diễn ra mượt mà, tính năng tạo mới đề thi, game, khảo sát, thảo luận và nhập file lớn được tạm khóa trong ít giây. Vui lòng đợi hệ thống giảm tải rồi thử lại.';
    } elseif ($level === 'CRITICAL') {
        $lockedFeatures = ['CREATE_EXAM', 'IMPORT_BANK', 'CREATE_GAME', 'CREATE_POLL', 'CREATE_DISCUSSION', 'CREATE_ATTENDANCE', 'HEAVY_REGRADE', 'NEW_NON_EXAM_SESSION'];
        $retryAfterSec = max(45, $cfg['retry_after_seconds']);
        $message = 'Hệ thống đang ở ngưỡng chịu tải rất cao. Hiện chỉ ưu tiên 100% tài nguyên cho sinh viên đang làm bài và nộp bài thi. Vui lòng đợi khoảng ' . $retryAfterSec . ' giây để hệ thống giảm tải trước khi thực hiện tiếp.';
    }

    return [
        'ok' => true,
        'enabled' => $cfg['enabled'],
        'level' => $level,
        'loadPercent' => $loadPercent,
        'rps' => $rps,
        'cpuLoad' => $cpuLoad,
        'ga4Configured' => $ga4 !== null,
        'activeUsers5m' => $ga4Users5m,
        'activeUsers30m' => $ga4Users30m,
        'cpuCores' => $cpuCores,
        'cpuPerCore' => $cpuPerCore,
        'lockedFeatures' => $lockedFeatures,
        'retryAfterSec' => $retryAfterSec,
        'message' => $message,
        'isOverride' => $isOverride,
        'overrideExpiresIn' => $overrideExpiresIn,
        'updatedAt' => nowIso(),
    ];
}

/**
 * Guard a non-critical or heavy endpoint action.
 * Never call this on active exam heartbeat/submit/proctoring endpoints!
 *
 * @param string $featureKey Feature code (e.g. 'CREATE_GAME', 'CREATE_DISCUSSION', 'IMPORT_BANK')
 * @param string $minBlockLevel 'HIGH' (default) or 'CRITICAL'
 */
function enforceLoadGuardForFeature(string $featureKey, string $minBlockLevel = 'HIGH'): void
{
    $status = evaluateSystemLoadStatus(true, 1);
    if (!$status['enabled']) {
        return;
    }

    $level = $status['level'];
    $shouldBlock = ($minBlockLevel === 'CRITICAL')
        ? ($level === 'CRITICAL')
        : ($level === 'HIGH' || $level === 'CRITICAL');

    if (!$shouldBlock) {
        return;
    }

    $retry = max(15, (int) ($status['retryAfterSec'] ?: 30));
    if (!headers_sent()) {
        header('Retry-After: ' . $retry);
    }
    jsonResponse([
        'ok' => false,
        'loadShed' => true,
        'featureKey' => $featureKey,
        'loadLevel' => $level,
        'loadPercent' => $status['loadPercent'],
        'retryAfterSec' => $retry,
        'error' => $status['message'],
    ], 503);
}

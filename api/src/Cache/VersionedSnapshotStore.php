<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - 2-File Versioned Snapshot Store
 *
 * Modular cache layer supporting O(1) zero-decode unchanged polling checks:
 *   - <jsonPath>.ver (<=16 bytes): monotonic version stamp
 *   - <jsonPath>: pre-serialized JSON payload streamed directly on cache hit
 *
 * Designed so future scale upgrades (>2,000 CCU) can swap the storage driver
 * to APCu / Redis inside this single module without changing endpoint code.
 */

if (!function_exists('atomicWriteFile')) {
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
}

function maybeCleanupStaleTempFiles(): void
{
    try {
        if (random_int(1, 500) !== 1) {
            return;
        }
    } catch (Throwable) {
        return;
    }
    $dir = rtrim(sys_get_temp_dir(), '/\\');
    $patterns = ['vne_rl_*.json', 'vne_game_pstate_*.json', 'vne_lobby_*.json', 'vne_game_poll_*.json'];
    $cutoff = time() - 172800; // 48 hours
    $deleted = 0;
    foreach ($patterns as $pat) {
        $files = @glob($dir . DIRECTORY_SEPARATOR . $pat);
        if (!is_array($files)) {
            continue;
        }
        foreach ($files as $f) {
            if ($deleted >= 200) {
                return;
            }
            $mt = @filemtime($f);
            if ($mt !== false && $mt < $cutoff) {
                @unlink($f);
                $deleted++;
            }
        }
    }
}

function writeVersionedSnapshot(string $jsonPath, int $version, string $jsonPayload): void
{
    atomicWriteFile($jsonPath, $jsonPayload);
    atomicWriteFile($jsonPath . '.ver', (string) $version);
    maybeCleanupStaleTempFiles();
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

function proctorLiveVersionFile(string $scope = 'global'): string
{
    $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $scope) ?: 'global';
    if ($safe === 'global') {
        return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_proctor_live.ver';
    }
    return rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_proctor_live_' . substr(md5($safe), 0, 16) . '.ver';
}

function getProctorLiveVersion(string $scope = 'global'): int
{
    $file = proctorLiveVersionFile($scope);
    if (!is_file($file)) {
        return 0;
    }
    $raw = @file_get_contents($file);
    return is_string($raw) ? (int) trim($raw) : 0;
}

function bumpProctorLiveVersion(string $examId = '', string $ownerId = ''): int
{
    $next = (int) round(microtime(true) * 1000);
    $prevGlobal = getProctorLiveVersion('global');
    if ($next <= $prevGlobal) {
        $next = $prevGlobal + 1;
    }
    atomicWriteFile(proctorLiveVersionFile('global'), (string) $next);
    if ($examId !== '') {
        atomicWriteFile(proctorLiveVersionFile('exam_' . $examId), (string) $next);
    }
    if ($ownerId !== '') {
        atomicWriteFile(proctorLiveVersionFile('owner_' . $ownerId), (string) $next);
    }
    return $next;
}

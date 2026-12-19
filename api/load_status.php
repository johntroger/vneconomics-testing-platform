<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - Live System Load Status & Adaptive Guard API
 *
 * Public/Admin GET:
 *   - GET /api/load_status.php -> zero-DB current load status (<1ms)
 *
 * Master Admin POST (Bearer HMAC required):
 *   - POST /api/load_status.php?action=set_override { level: 'AUTO'|'NORMAL'|'ELEVATED'|'HIGH'|'CRITICAL', durationSec?: 600, reason?: string }
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/admin_auth.php';

applyCorsHeaders();

$method = (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET');
$action = (string) ($_GET['action'] ?? 'status');

if ($method === 'GET' && ($action === '' || $action === 'status')) {
    jsonResponse(evaluateSystemLoadStatus(false));
}

if ($method === 'POST' && $action === 'set_override') {
    $auth = requireOfficialInstructor();
    if (($auth['instructorId'] ?? '') !== 'MASTER_ADMIN') {
        jsonError('Chỉ Quản trị viên Hệ thống (Master Admin) mới được điều chỉnh chế độ bảo vệ tải.', 403);
    }
    $body = readJsonBody();
    $level = strtoupper(trim((string) ($body['level'] ?? 'AUTO')));
    $durationSec = isset($body['durationSec']) ? (int) $body['durationSec'] : 600;
    $reason = trim((string) ($body['reason'] ?? ''));

    if (!in_array($level, ['AUTO', 'NORMAL', 'ELEVATED', 'HIGH', 'CRITICAL'], true)) {
        jsonError('Mức tải không hợp lệ (AUTO, NORMAL, ELEVATED, HIGH, CRITICAL).', 400);
    }

    setLoadGuardManualOverride($level, $durationSec, $reason);
    jsonResponse(evaluateSystemLoadStatus(false));
}

jsonError('Action load_status không hợp lệ.', 400);

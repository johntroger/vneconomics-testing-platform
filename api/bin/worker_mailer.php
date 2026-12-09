<?php
declare(strict_types=1);

/**
 * VNEconomics Testing Platform - Standalone CLI / Cron Email Queue Worker
 *
 * Usage on Plesk Scheduled Tasks (every 1 minute):
 *   php /path/to/httpdocs/api/bin/worker_mailer.php
 *
 * Optional: set `'email_queue_worker_enabled' => true` in config.php so HTTP submit
 * requests strictly enqueue emails without holding any PHP-FPM worker for SMTP.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    echo "CLI only.\n";
    exit(1);
}

require_once dirname(__DIR__) . '/db.php';
require_once dirname(__DIR__) . '/mailer.php';

$lockFile = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'vne_worker_mailer.lock';
$fp = @fopen($lockFile, 'c+');
if (!$fp || !@flock($fp, LOCK_EX | LOCK_NB)) {
    exit(0);
}

try {
    $pdo = getDb();
    $stats = drainPendingEmailQueue($pdo, 50, 45);
    if (($stats['processed'] ?? 0) > 0) {
        echo sprintf(
            "[%s] Processed %d emails (%d sent).\n",
            nowIso(),
            (int) $stats['processed'],
            (int) $stats['sentCount']
        );
    }
} finally {
    @flock($fp, LOCK_UN);
    @fclose($fp);
}

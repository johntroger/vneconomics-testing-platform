<?php
/**
 * VNEconomics Testing Platform - Configuration Template
 * Copy this file outside webroot (e.g. ../config.php or ../../config.php) on Plesk
 * and fill in production database, HMAC secret, admin passcode, and SMTP credentials.
 */
return [
    // 'sqlite' (zero-setup WAL mode outside webroot) or 'mysql'
    'db_driver' => 'mysql',

    // Used when db_driver === 'sqlite'. Leave empty to auto-place in ../../.exam_data/vne_testing.sqlite
    'sqlite_path' => '',

    // Used when db_driver === 'mysql' (Plesk WordPress / App DB)
    'mysql' => [
        'host' => 'localhost',
        'port' => 3306,
        'dbname' => 'vne35060_wp_udx1z',
        'charset' => 'utf8mb4',
        'username' => 'REPLACE_WITH_DB_USER',
        'password' => 'REPLACE_WITH_DB_PASSWORD',
    ],

    // Admin login passcodes (change on production)
    'admin_passcodes' => [
        'vne2026',
        '8888',
    ],

    // Generate a 64-char random hex string for production HMAC token signing
    'hmac_secret' => 'REPLACE_WITH_LONG_RANDOM_SECRET_KEY_2026',

    // Allowed CORS origins
    'cors_origins' => [
        'https://staging-store.vneconomics.com',
        'https://vneconomics.com',
        'http://localhost:3000',
        'http://127.0.0.1:3000',
        'http://localhost:5173',
        'http://127.0.0.1:5173',
    ],

    // Optional: GA4 Realtime concurrent users feed for LoadGuard (service account must be Viewer on the property)
    // 'ga4' => [
    //     'property_id' => '123456789',
    //     'service_account_json_path' => '/var/www/vhosts/vneconomics.com/.secrets/ga4-sa.json',
    //     'cache_seconds' => 45,
    // ],

    // Default instructor email for aggregate CSV reports
    'default_instructor_email' => 'giangvien@vneconomics.com',

    // Google OAuth 2.0 Web Client ID (for "Đăng nhập bằng Google" on /admin and /lms)
    // Get from Google Cloud Console -> APIs & Services -> Credentials -> OAuth 2.0 Client IDs
    'google_client_id' => '',

    // Optional: Cloudflare R2 object storage for Premium .h5p packages (zero egress fee)
    // 'cloudflare_r2' => [
    //     'enabled' => true,
    //     'account_id' => 'YOUR_CLOUDFLARE_ACCOUNT_ID',
    //     'access_key_id' => 'YOUR_R2_ACCESS_KEY_ID',
    //     'secret_access_key' => 'YOUR_R2_SECRET_ACCESS_KEY',
    //     'bucket' => 'vneconomics-lms',
    //     'public_base_url' => 'https://cdn.vneconomics.com', // or https://pub-xxxx.r2.dev
    // ],

    // Optional: own RPC nodes for reading LMS NFT certificates (public nodes are used by default)
    // 'nft_rpc_urls' => ['sepolia' => ['https://YOUR_RPC_NODE'], 'base' => ['https://YOUR_RPC_NODE']],

    // SMTP configuration (native TLS/SSL socket client in mailer.php, falls back to mail())
    'smtp' => [
        'enabled' => false,
        'host' => 'smtp.gmail.com',
        'port' => 465,
        'encryption' => 'ssl', // 'ssl' (465), 'tls' (587), or 'none'
        'username' => '',
        'password' => '',
        'from_email' => 'noreply@vneconomics.com',
        'from_name' => 'VNEconomics Testing Platform',
        'timeout' => 12,
    ],
];

<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Istanbul');
setlocale(LC_TIME, 'tr_TR.UTF-8', 'tr_TR', 'tr', 'turkish');

// App
define('APP_ENV', getenv('APP_ENV') ?: 'production');
define('APP_NAME', getenv('APP_NAME') ?: 'Yemekhane Sistemi');
define('APP_ROOT', dirname(__DIR__));
define('PUBLIC_ROOT', APP_ROOT);

// Database
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
// Default values are taken from the legacy project (root config.php)
define('DB_NAME', getenv('DB_NAME') ?: 'okuma');
define('DB_USER', getenv('DB_USER') ?: 'okuma');
define('DB_PASS', getenv('DB_PASS') ?: 'okuma!');
define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');

// Site
define('SITE_URL', getenv('SITE_URL') ?: 'https://ayavas.gen.tr');

// SMTP
define('SMTP_HOST', getenv('SMTP_HOST') ?: 'mail.ayavas.gen.tr');
define('SMTP_USER', getenv('SMTP_USER') ?: 'noreply@ayavas.gen.tr');
define('SMTP_PASS', getenv('SMTP_PASS') ?: 'noreply_1234');
define('SMTP_PORT', (int)(getenv('SMTP_PORT') ?: 465));
define('SMTP_FROM_EMAIL', getenv('SMTP_FROM_EMAIL') ?: 'noreply@ayavas.gen.tr');
define('SMTP_FROM_NAME', getenv('SMTP_FROM_NAME') ?: 'Yemekhane Sistemi');

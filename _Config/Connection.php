<?php

$projectRoot = dirname(__DIR__);
require_once $projectRoot . '/vendor/autoload.php';

\Dotenv\Dotenv::createImmutable($projectRoot)->safeLoad();

$url_server = trim((string) ($_ENV['API_SERVER_URL'] ?? ''));
$user_key_server = trim((string) ($_ENV['API_USER_KEY'] ?? ''));
$password_server = (string) ($_ENV['API_PASSWORD'] ?? '');

if ($url_server === '' || $user_key_server === '' || $password_server === '') {
    throw new RuntimeException('Konfigurasi API belum lengkap. Jalankan `php install.php` terlebih dahulu.');
}

$url_server = rtrim($url_server, '/');

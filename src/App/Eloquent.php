<?php
declare(strict_types=1);

use Illuminate\Database\Capsule\Manager as Capsule;

// Ambil nilai dari env
$dbHost = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?? '127.0.0.1';
$dbName = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?? 'slim_crud';
$dbUser = $_ENV['DB_USER'] ?? getenv('DB_USER') ?? 'root';
$dbPass = $_ENV['DB_PASS'] ?? getenv('DB_PASS') ?? '';
$dbPort = $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?? '3306';

// Jika belum ada Capsule yang booted, buat dan boot
// (cek class saja; ini tidak sempurna untuk semua kasus tapi cukup untuk setup biasa)
if (!class_exists('\Illuminate\Database\Capsule\Manager')) {
    // package Illuminate harus tersedia lewat composer
    throw new \RuntimeException('Illuminate\Database\Capsule\Manager tidak ditemukan. Jalankan composer install.');
}

$capsule = new Capsule();

// Cek apakah sudah ada koneksi yang di-set (simple check)
try {
    // Jika sudah ada koneksi aktif, skip (cek Schema facade membutuhkan lebih konfigurasi, jadi kita cek dengan try/catch)
    $capsule->getConnection();
    // jika tidak melempar, berarti sudah ter-setup — kita tidak lakukan apa-apa
} catch (\Throwable $e) {
    // belum ter-setup, buat koneksi baru
    $capsule->addConnection([
        'driver'    => 'mysql',
        'host'      => $dbHost,
        'database'  => $dbName,
        'username'  => $dbUser,
        'password'  => $dbPass,
        'charset'   => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix'    => '',
        'port'      => (int)$dbPort,
    ]);
    $capsule->setAsGlobal();
    $capsule->bootEloquent();
}

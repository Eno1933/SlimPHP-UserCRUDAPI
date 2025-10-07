<?php
declare(strict_types=1);

$baseDir = __DIR__ . '/../../';

if (class_exists(\Dotenv\Dotenv::class)) {
    $dotenv = \Dotenv\Dotenv::createImmutable($baseDir);
    // safeLoad agar tidak error bila .env tidak ada
    $dotenv->safeLoad();
} else {
    // fallback: jika kamu punya implementasi DotEnv custom, bisa require di sini
    // require_once __DIR__ . '/DotEnvCustom.php';
}

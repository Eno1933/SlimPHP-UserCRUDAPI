<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

// Bootstrap aplikasi
$app = require __DIR__ . '/../src/App/App.php';

// Jalankan aplikasi Slim
$app->run();

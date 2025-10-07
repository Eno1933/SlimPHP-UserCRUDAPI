<?php
declare(strict_types=1);

use Pimple\Container;
use Illuminate\Database\Capsule\Manager as Capsule;

// Ambil nilai dari $_ENV (Dotenv harus sudah di-load)
$dbHost = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?? '127.0.0.1';
$dbName = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?? 'slim_crud';
$dbUser = $_ENV['DB_USER'] ?? getenv('DB_USER') ?? 'root';
$dbPass = $_ENV['DB_PASS'] ?? getenv('DB_PASS') ?? '';
$dbPort = $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?? '3306';

// Setup Eloquent (Capsule)
$capsule = new Capsule();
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

// Pastikan $container tersedia (didefinisikan di Container.php)
if (isset($container) && $container instanceof Container) {
    /** @var Container $container */
    $container['db'] = static function () use ($dbHost, $dbName, $dbUser, $dbPass, $dbPort) : PDO {
        $dsn = sprintf('mysql:host=%s;dbname=%s;port=%s;charset=utf8mb4', $dbHost, $dbName, $dbPort);
        $pdo = new PDO($dsn, $dbUser, $dbPass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        return $pdo;
    };
}

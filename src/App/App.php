<?php
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

if (class_exists(\Dotenv\Dotenv::class)) {
    $dotenv = \Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
    $dotenv->safeLoad();
}

$app = require __DIR__ . '/Container.php';

$customErrorHandler = null;
if (file_exists(__DIR__ . '/ErrorHandler.php')) {
    $customErrorHandler = require __DIR__ . '/ErrorHandler.php';
}

if (file_exists(__DIR__ . '/Middlewares.php')) {
    (require __DIR__ . '/Middlewares.php')($app, $customErrorHandler);
}

if (file_exists(__DIR__ . '/Cors.php')) {
    (require __DIR__ . '/Cors.php')($app);
}

if (file_exists(__DIR__ . '/Database.php')) {
    require __DIR__ . '/Database.php';
}

if (file_exists(__DIR__ . '/Routes.php')) {
    (require __DIR__ . '/Routes.php')($app);
}

if (file_exists(__DIR__ . '/NotFound.php')) {
    (require __DIR__ . '/NotFound.php')($app);
}

return $app;

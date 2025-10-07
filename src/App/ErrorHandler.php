<?php
declare(strict_types=1);

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Psr7\Response;

/**
 * Custom JSON error handler untuk Slim
 */
return function (
    ServerRequestInterface $request,
    \Throwable $exception,   // langsung pakai \Throwable
    bool $displayErrorDetails,
    bool $logErrors,
    bool $logErrorDetails
): ResponseInterface {
    $status = 500;

    // Jika exception adalah HttpException Slim
    if (method_exists($exception, 'getStatusCode')) {
        $status = (int) $exception->getStatusCode();
    } elseif (is_int($exception->getCode()) && $exception->getCode() >= 100 && $exception->getCode() <= 599) {
        // Gunakan code exception hanya kalau valid HTTP code
        $status = (int) $exception->getCode();
    }

    $payload = [
        'status'  => 'error',
        'message' => $exception->getMessage() ?: 'An error occurred',
    ];

    // Debug mode: tampilkan trace lengkap
    $display = filter_var($_ENV['APP_DEBUG'] ?? ($_SERVER['DISPLAY_ERROR_DETAILS'] ?? false), FILTER_VALIDATE_BOOLEAN);
    if ($display) {
        $payload['exception'] = [
            'type'  => get_class($exception),
            'file'  => $exception->getFile(),
            'line'  => $exception->getLine(),
            'trace' => explode("\n", $exception->getTraceAsString()),
        ];
    }

    $response = new Response($status);
    $response->getBody()->write(json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

    return $response->withHeader('Content-Type', 'application/json');
};

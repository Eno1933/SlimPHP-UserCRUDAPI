<?php
declare(strict_types=1);

use Slim\App;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;
use Selective\BasePath\BasePathMiddleware;

return function (App $app, $customErrorHandler): void {
    // Routing & base path
    $app->addRoutingMiddleware();
    $app->add(new BasePathMiddleware($app));

    // Body parsing
    $app->addBodyParsingMiddleware();

    // Error middleware
    $displayError = filter_var(
        $_ENV['APP_DEBUG'] ?? ($_SERVER['APP_DEBUG'] ?? false),
        FILTER_VALIDATE_BOOLEAN
    );

    $errorMiddleware = $app->addErrorMiddleware($displayError, true, true);

    if (is_callable($customErrorHandler)) {
        $errorMiddleware->setDefaultErrorHandler($customErrorHandler);
    }

    // Twig
    $twig = Twig::create(__DIR__ . '/../View/', ['cache' => false]);
    $app->add(TwigMiddleware::create($app, $twig));
};

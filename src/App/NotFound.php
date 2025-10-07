<?php
declare(strict_types=1);

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;

return function (App $app): void {
    // Fallback route untuk 404 (hanya GET, POST, PUT, PATCH, DELETE)
    $app->map(['GET','POST','PUT','PATCH','DELETE'], '/{routes:.+}', function (Request $request, Response $response): Response {
        $data = [
            'status' => false,
            'message' => 'Not Found',
            'path' => (string)$request->getUri()->getPath()
        ];
        $response->getBody()->write(json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
    });
};

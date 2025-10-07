<?php

use App\Controller\HomeController;
use App\Controller\AuthController;
use App\Controller\UserController;
use App\Controller\RoleController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

/**
 * Routing Slim 4
 * Return closure agar bisa dipanggil di App.php
 */
return function (\Slim\App $app) {

    // HOME
    $app->get('/', [HomeController::class, 'index']);

    // AUTH
    $app->post('/login', [AuthController::class, 'login']);
    $app->post('/register', [AuthController::class, 'register']);

    // USER CRUD
    $app->get('/users', [UserController::class, 'index']);
    $app->get('/users/{id}', [UserController::class, 'show']);
    $app->post('/users', [UserController::class, 'create']);   // sebelumnya store
    $app->put('/users/{id}', [UserController::class, 'update']);
    $app->delete('/users/{id}', [UserController::class, 'delete']);

    // ROLE CRUD
    $app->get('/roles', [RoleController::class, 'index']);
    $app->get('/roles/{id}', [RoleController::class, 'show']);
    $app->post('/roles', [RoleController::class, 'create']);
    $app->put('/roles/{id}', [RoleController::class, 'update']);
    $app->delete('/roles/{id}', [RoleController::class, 'delete']);

    // TEST DB CONNECTION
    $app->get('/test-db', function (Request $request, Response $response) {
        try {
            $pdo = new PDO(
                sprintf(
                    'mysql:host=%s;dbname=%s;port=%s;charset=utf8mb4',
                    $_ENV['DB_HOST'],
                    $_ENV['DB_NAME'],
                    $_ENV['DB_PORT']
                ),
                $_ENV['DB_USER'],
                $_ENV['DB_PASS']
            );
            $response->getBody()->write(json_encode([
                'status' => 'success',
                'message' => 'Database connected'
            ]));
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]));
            return $response->withStatus(500)->withHeader('Content-Type', 'application/json');
        }

        return $response->withHeader('Content-Type', 'application/json');
    });
};

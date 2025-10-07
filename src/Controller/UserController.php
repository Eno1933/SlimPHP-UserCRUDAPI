<?php
namespace App\Controller;

use App\Model\User;
use App\Model\RoleUser;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class UserController
{
    // Helper: format data user
    private function formatUser($user)
    {
        return [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'roles' => array_map(fn($role) => [
                'id'   => $role['id'],
                'name' => $role['name'],
            ], $user['roles'] ?? []),
            'created_at' => $user['created_at'] ?? null,
        ];
    }

    // GET /users
    public function index(Request $request, Response $response): Response
    {
        try {
            $users = User::with('roles')->get()->toArray();

            $payload = [
                'status'  => true,
                'message' => 'Data user berhasil diambil',
                'data'    => array_map(fn($u) => $this->formatUser($u), $users),
            ];

            $response->getBody()->write(json_encode($payload));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => $e->getMessage()
            ]));
            return $response->withStatus(500)->withHeader('Content-Type', 'application/json');
        }
    }

    // GET /users/{id}
    public function show(Request $request, Response $response, array $args): Response
    {
        $user = User::with('roles')->find($args['id']);

        if (!$user) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'User tidak ditemukan'
            ]));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }

        $payload = [
            'status'  => true,
            'message' => 'Data user berhasil diambil',
            'data'    => $this->formatUser($user->toArray())
        ];

        $response->getBody()->write(json_encode($payload));
        return $response->withHeader('Content-Type', 'application/json');
    }

    // POST /users
    public function create(Request $request, Response $response): Response
    {
        try {
            $data = (array) $request->getParsedBody();

            if (isset($data['password'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
            }

            $roles = $data['roles'] ?? [];
            unset($data['roles']);

            $user = User::create($data);

            foreach ($roles as $roleId) {
                RoleUser::create([
                    'user_id' => $user->id,
                    'role_id' => $roleId,
                ]);
            }

            $user->load('roles');

            $payload = [
                'status'  => true,
                'message' => 'User berhasil dibuat',
                'data'    => $this->formatUser($user->toArray())
            ];

            $response->getBody()->write(json_encode($payload));
            return $response->withStatus(201)->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'Gagal membuat user: ' . $e->getMessage()
            ]));
            return $response->withStatus(500)->withHeader('Content-Type', 'application/json');
        }
    }

    // PUT /users/{id}
    public function update(Request $request, Response $response, array $args): Response
    {
        $user = User::find($args['id']);

        if (!$user) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'User tidak ditemukan'
            ]));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }

        try {
            $data = (array) $request->getParsedBody();

            if (isset($data['password'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
            }

            $roles = $data['roles'] ?? [];
            unset($data['roles']);

            $user->update($data);

            // update role melalui tabel pivot
            RoleUser::where('user_id', $user->id)->delete();
            foreach ($roles as $roleId) {
                RoleUser::create([
                    'user_id' => $user->id,
                    'role_id' => $roleId,
                ]);
            }

            $user->load('roles');

            $payload = [
                'status'  => true,
                'message' => 'User berhasil diperbarui',
                'data'    => $this->formatUser($user->toArray())
            ];

            $response->getBody()->write(json_encode($payload));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'Gagal memperbarui user: ' . $e->getMessage()
            ]));
            return $response->withStatus(500)->withHeader('Content-Type', 'application/json');
        }
    }

    // DELETE /users/{id}
    public function delete(Request $request, Response $response, array $args): Response
    {
        $user = User::find($args['id']);

        if (!$user) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'User tidak ditemukan'
            ]));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }

        try {
            RoleUser::where('user_id', $user->id)->delete();
            $user->delete();

            $response->getBody()->write(json_encode([
                'status'  => true,
                'message' => 'User berhasil dihapus'
            ]));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'Gagal menghapus user: ' . $e->getMessage()
            ]));
            return $response->withStatus(500)->withHeader('Content-Type', 'application/json');
        }
    }
}

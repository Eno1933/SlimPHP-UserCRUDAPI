<?php
namespace App\Controller;

use App\Model\Role;
use App\Model\RoleUser;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class RoleController
{
    // Helper: format role
    private function formatRole($role, $withUsers = true)
    {
        $formatted = [
            'id'         => $role['id'],
            'name'       => $role['name'],
            'created_at' => $role['created_at'] ?? null,
        ];

        if ($withUsers && isset($role['users'])) {
            $formatted['users'] = array_map(fn($u) => [
                'id'    => $u['id'],
                'name'  => $u['name'],
                'email' => $u['email'],
            ], $role['users']);
        }

        return $formatted;
    }

    // GET /roles
    public function index(Request $request, Response $response): Response
    {
        try {
            $roles = Role::with('users')->get()->toArray();

            $payload = [
                'status'  => true,
                'message' => 'Data role berhasil diambil',
                'data'    => array_map(fn($r) => $this->formatRole($r), $roles),
            ];

            $response->getBody()->write(json_encode($payload));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'Gagal mengambil data role: ' . $e->getMessage()
            ]));
            return $response->withStatus(500)->withHeader('Content-Type', 'application/json');
        }
    }

    // GET /roles/{id}
    public function show(Request $request, Response $response, array $args): Response
    {
        $role = Role::with('users')->find($args['id']);

        if (!$role) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'Role tidak ditemukan'
            ]));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }

        $payload = [
            'status'  => true,
            'message' => 'Data role berhasil diambil',
            'data'    => $this->formatRole($role->toArray())
        ];

        $response->getBody()->write(json_encode($payload));
        return $response->withHeader('Content-Type', 'application/json');
    }

    // POST /roles
    public function create(Request $request, Response $response): Response
    {
        try {
            $data = (array) $request->getParsedBody();
            $role = Role::create($data);

            $payload = [
                'status'  => true,
                'message' => 'Role berhasil dibuat',
                'data'    => $this->formatRole($role->toArray(), false)
            ];

            $response->getBody()->write(json_encode($payload));
            return $response->withStatus(201)->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'Gagal membuat role: ' . $e->getMessage()
            ]));
            return $response->withStatus(500)->withHeader('Content-Type', 'application/json');
        }
    }

    // PUT /roles/{id}
    public function update(Request $request, Response $response, array $args): Response
    {
        $role = Role::find($args['id']);

        if (!$role) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'Role tidak ditemukan'
            ]));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }

        try {
            $data = (array) $request->getParsedBody();
            $role->update($data);

            $payload = [
                'status'  => true,
                'message' => 'Role berhasil diperbarui',
                'data'    => $this->formatRole($role->toArray(), false)
            ];

            $response->getBody()->write(json_encode($payload));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'Gagal memperbarui role: ' . $e->getMessage()
            ]));
            return $response->withStatus(500)->withHeader('Content-Type', 'application/json');
        }
    }

    // DELETE /roles/{id}
    public function delete(Request $request, Response $response, array $args): Response
    {
        $role = Role::find($args['id']);

        if (!$role) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'Role tidak ditemukan'
            ]));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }

        try {
            RoleUser::where('role_id', $role->id)->delete();
            $role->delete();

            $response->getBody()->write(json_encode([
                'status'  => true,
                'message' => 'Role berhasil dihapus'
            ]));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'status'  => false,
                'message' => 'Gagal menghapus role: ' . $e->getMessage()
            ]));
            return $response->withStatus(500)->withHeader('Content-Type', 'application/json');
        }
    }
}

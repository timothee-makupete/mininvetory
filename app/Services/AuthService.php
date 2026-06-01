<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\UserModel;

class AuthService
{
    public function __construct(
        private ?UserModel $userModel = null,
        private ?JwtService $jwt = null,
        private ?TenantContext $tenant = null,
    ) {
        $this->userModel = $userModel ?? model(UserModel::class);
        $this->jwt       = $jwt ?? service('jwt');
        $this->tenant    = $tenant ?? service('tenant');
    }

    /**
     * @param array{name: string, email: string, password: string, company_id: int} $data
     * @return array{user: array<string, mixed>, token: string}
     */
    public function register(array $data): array
    {
        $userId = $this->userModel->insert([
            'company_id' => (int) $data['company_id'],
            'name'       => $data['name'],
            'email'      => $data['email'],
            'password'   => password_hash($data['password'], PASSWORD_DEFAULT),
        ], true);

        $user = $this->userModel->find($userId);
        $token = $this->jwt->createToken(
            (int) $user['id'],
            (int) $user['company_id'],
            $user['email'],
        );

        $this->establishSession($user, $token);

        return [
            'user'  => $this->sanitizeUser($user),
            'token' => $token,
        ];
    }

    /**
     * @return array{user: array<string, mixed>, token: string}|null
     */
    public function login(string $email, string $password): ?array
    {
        $user = $this->userModel->findByEmail($email);

        if ($user === null || ! password_verify($password, $user['password'])) {
            return null;
        }

        $token = $this->jwt->createToken(
            (int) $user['id'],
            (int) $user['company_id'],
            $user['email'],
        );

        $this->establishSession($user, $token);

        return [
            'user'  => $this->sanitizeUser($user),
            'token' => $token,
        ];
    }

    public function logout(): void
    {
        session()->destroy();
        $this->tenant->clear();
    }

    /**
     * @param array<string, mixed> $user
     */
    private function establishSession(array $user, string $token): void
    {
        session()->set([
            'user_id'      => (int) $user['id'],
            'company_id'   => (int) $user['company_id'],
            'user_name'    => $user['name'],
            'email'        => $user['email'],
            'jwt_token'    => $token,
            'is_logged_in' => true,
        ]);

        $this->tenant->setUser(
            (int) $user['id'],
            (int) $user['company_id'],
            $user['email'],
            $user['name'],
        );
    }

    /**
     * @param array<string, mixed> $user
     * @return array<string, mixed>
     */
    private function sanitizeUser(array $user): array
    {
        unset($user['password']);

        return $user;
    }
}

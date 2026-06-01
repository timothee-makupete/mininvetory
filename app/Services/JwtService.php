<?php

declare(strict_types=1);

namespace App\Services;

use Config\Jwt as JwtConfig;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use stdClass;

class JwtService
{
    private JwtConfig $config;

    public function __construct(?JwtConfig $config = null)
    {
        $this->config = $config ?? config(JwtConfig::class);
    }

    public function createToken(int $userId, int $companyId, string $email): string
    {
        $secret = $this->getSecret();
        $issued = time();

        $payload = [
            'iss'        => base_url(),
            'iat'        => $issued,
            'exp'        => $issued + $this->config->expire,
            'user_id'    => $userId,
            'company_id' => $companyId,
            'email'      => $email,
        ];

        return JWT::encode($payload, $secret, 'HS256');
    }

    /**
     * @return array{user_id: int, company_id: int, email: string}
     */
    public function decodeToken(string $token): array
    {
        $decoded = JWT::decode($token, new Key($this->getSecret(), 'HS256'));

        if (! $decoded instanceof stdClass) {
            throw new \InvalidArgumentException('Invalid token payload.');
        }

        return [
            'user_id'    => (int) $decoded->user_id,
            'company_id' => (int) $decoded->company_id,
            'email'      => (string) $decoded->email,
        ];
    }

    private function getSecret(): string
    {
        $secret = $this->config->secret;

        if ($secret === '' && env('jwt.secret')) {
            $secret = (string) env('jwt.secret');
        }

        if ($secret === '') {
            throw new \RuntimeException('JWT secret is not configured.');
        }

        // php-jwt v7+ enforces RFC 7518 minimum key lengths for HS256 (32+ bytes).
        if (strlen($secret) < 32) {
            throw new \RuntimeException('JWT secret must be at least 32 characters. Update jwt.secret in .env');
        }

        return $secret;
    }
}

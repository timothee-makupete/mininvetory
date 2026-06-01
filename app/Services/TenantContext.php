<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

/**
 * Holds the authenticated tenant context for the current request.
 * company_id is NEVER read from request input — only session/JWT.
 */
class TenantContext
{
    private ?int $userId = null;

    private ?int $companyId = null;

    private ?string $email = null;

    private ?string $userName = null;

    public function setUser(int $userId, int $companyId, string $email, string $userName): void
    {
        $this->userId    = $userId;
        $this->companyId = $companyId;
        $this->email     = $email;
        $this->userName  = $userName;
    }

    public function clear(): void
    {
        $this->userId    = null;
        $this->companyId = null;
        $this->email     = null;
        $this->userName  = null;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getCompanyId(): int
    {
        if ($this->companyId === null) {
            throw new RuntimeException('Tenant context not initialized.');
        }

        return $this->companyId;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getUserName(): ?string
    {
        return $this->userName;
    }

    public function isAuthenticated(): bool
    {
        return $this->companyId !== null && $this->userId !== null;
    }
}

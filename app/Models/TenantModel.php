<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\TenantContext;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Model;
use RuntimeException;

/**
 * Base model that enforces multi-tenant company_id isolation on all queries.
 */
abstract class TenantModel extends Model
{
    protected bool $tenantScoped = true;

    protected TenantContext $tenant;

    public function __construct(?TenantContext $tenant = null)
    {
        parent::__construct();
        $this->tenant = $tenant ?? service('tenant');
    }

    protected function applyTenantScope(BaseBuilder $builder): BaseBuilder
    {
        if (! $this->tenantScoped) {
            return $builder;
        }

        if (! $this->tenant->isAuthenticated()) {
            throw new RuntimeException('Cannot query tenant data without authentication.');
        }

        return $builder->where($this->table . '.company_id', $this->tenant->getCompanyId());
    }

    public function builder(?string $table = null): BaseBuilder
    {
        $builder = parent::builder($table);

        return $this->applyTenantScope($builder);
    }

    public function insert($data = null, bool $returnID = true)
    {
        if (is_array($data)) {
            // Always force tenant company — never trust client input.
            $data['company_id'] = $this->tenant->getCompanyId();
        }

        return parent::insert($data, $returnID);
    }

    public function update($id = null, $data = null): bool
    {
        $this->assertBelongsToTenant((int) $id);

        return parent::update($id, $data);
    }

    public function delete($id = null, bool $purge = false)
    {
        if ($id !== null) {
            $this->assertBelongsToTenant((int) $id);
        }

        return parent::delete($id, $purge);
    }

    public function assertBelongsToTenant(int $id): void
    {
        $row = $this->builder()
            ->where($this->primaryKey, $id)
            ->get()
            ->getRowArray();

        if ($row === null) {
            throw new RuntimeException('Record not found or access denied.');
        }
    }
}

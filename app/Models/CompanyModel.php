<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table            = 'companies';

    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;

    protected $returnType       = 'array';

    protected $useSoftDeletes   = false;

    protected $protectFields    = true;

    protected $allowedFields    = ['company_name'];

    protected bool $allowEmptyInserts = false;

    protected $useTimestamps = true;

    protected $createdField  = 'created_at';

    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'company_name' => 'required|min_length[2]|max_length[150]',
    ];

    public function findForTenant(int $companyId): ?array
    {
        return $this->find($companyId);
    }
}

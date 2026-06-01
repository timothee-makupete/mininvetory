<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';

    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;

    protected $returnType       = 'array';

    protected $useSoftDeletes   = false;

    protected $protectFields    = true;

    protected $allowedFields    = ['company_id', 'name', 'email', 'password'];

    protected bool $allowEmptyInserts = false;

    protected $useTimestamps = true;

    protected $createdField  = 'created_at';

    protected $updatedField  = 'updated_at';

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    public function findWithCompany(int $userId): ?array
    {
        return $this->select('users.*, companies.company_name')
            ->join('companies', 'companies.id = users.company_id')
            ->where('users.id', $userId)
            ->first();
    }
}

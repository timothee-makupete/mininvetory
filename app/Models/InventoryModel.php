<?php

declare(strict_types=1);

namespace App\Models;

class InventoryModel extends TenantModel
{
    protected $table            = 'inventory';

    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;

    protected $returnType       = 'array';

    protected $useSoftDeletes   = false;

    protected $protectFields    = true;

    protected $allowedFields    = ['item_name', 'quantity', 'company_id'];

    protected bool $allowEmptyInserts = false;

    protected $useTimestamps = true;

    protected $createdField  = 'created_at';

    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'item_name' => 'required|min_length[1]|max_length[200]',
        'quantity'  => 'required|integer|greater_than_equal_to[0]',
    ];
}

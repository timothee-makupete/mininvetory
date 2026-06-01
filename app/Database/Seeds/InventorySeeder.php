<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('inventory')->insertBatch([
            [
                'company_id' => 1,
                'item_name'  => 'Widget A',
                'quantity'   => 100,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'company_id' => 1,
                'item_name'  => 'Widget B',
                'quantity'   => 50,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'company_id' => 2,
                'item_name'  => 'Gadget X',
                'quantity'   => 25,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}

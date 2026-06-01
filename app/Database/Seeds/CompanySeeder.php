<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('companies')->insertBatch([
            [
                'company_name' => 'Acme Corporation',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'company_name' => 'Globex Industries',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'company_name' => 'Initech LLC',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ]);
    }
}

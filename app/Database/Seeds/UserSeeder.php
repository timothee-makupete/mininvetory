<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $password = password_hash('password123', PASSWORD_DEFAULT);

        $this->db->table('users')->insertBatch([
            [
                'company_id' => 1,
                'name'       => 'Alice Admin',
                'email'      => 'alice@acme.com',
                'password'   => $password,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'company_id' => 2,
                'name'       => 'Bob Manager',
                'email'      => 'bob@globex.com',
                'password'   => $password,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}

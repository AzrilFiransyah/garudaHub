<?php

namespace Database\Seeders;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      $roles = [
            ['nama_role' => 'client'],
            ['nama_role' => 'developer'],
            ['nama_role' => 'admin']
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['nama_role' => $role['nama_role']],
                $role
            );
        }
    }
}

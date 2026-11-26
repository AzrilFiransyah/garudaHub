<?php

namespace Database\Seeders;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientRole = Role::where('nama_role', 'client')->first();
        $developerRole = Role::where('nama_role', 'developer')->first();
        $adminRole = Role::where('nama_role', 'admin')->first();

        if ($clientRole) {
            User::firstOrCreate(
                ['email' => 'client@garudahub.id'],
                [
                    'nama' => 'Budi Santoso',
                    'email' => 'client@garudahub.id',
                    'password' => Hash::make('password123'),
                    'role_id' => $clientRole->id,
                ]
            );
        }

        if ($developerRole) {
            User::firstOrCreate(
                ['email' => 'dev@garudahub.id'],
                [
                    'nama' => 'Raka Pratama',
                    'email' => 'dev@garudahub.id',
                    'password' => Hash::make('password123'),
                    'role_id' => $developerRole->id,
                ]
            );
        }
        if ($adminRole) {
            User::firstOrCreate(
                ['email' => 'admin@garudahub.id'],
                [
                    'nama' => 'Admin User',
                    'email' => 'admin@garudahub.id',
                    'password' => Hash::make('password123'),
                    'role_id' => $adminRole->id,
                ]
            );
        }
    }
}

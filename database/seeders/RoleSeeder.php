<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'jemaat']);
        Role::firstOrCreate(['name' => 'tamu']);

        // Create admin user if not exists
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@gmitpelita.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('password'),
            ]
        );

        if (!$adminUser->hasRole('admin')) {
            $adminUser->assignRole('admin');
        }
    }
}

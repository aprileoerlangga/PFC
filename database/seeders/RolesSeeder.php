<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['admin', 'admin-mamorasoft'];
        foreach ($roles as $role) {
            $cekRole = Role::where('name', $role)->first();
            if ($cekRole == null) {
                Role::firstOrCreate([
                        'name' => $role, 
                        'guard_name' => 'web',
                ]);
                echo "Create role.\n" . $role;
            }
        }
        echo "Roles seeded successfully.\n";
    }
}

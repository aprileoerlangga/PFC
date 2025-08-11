<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $user = [
            [
                'email' => 'admin@example.com',
                'name' => 'Admin User',
                'password' => bcrypt('12345678'),
                'username' => 'admin'
            ],
            [
                'email' => 'adminMamorasoft@example.com',
                'name' => 'Admin Mamorasoft',
                'password' => bcrypt('12345678'),
                'username' => 'admin-mamorasoft'
            ],
        ];

        foreach ($user as $key => $value) {
            $cekUser = User::where('username', $value['username'])->first();
            if ($cekUser == null) {
                $newUser = new User();
                $newUser->email = $value['email'];
                $newUser->name = $value['name'];
                $newUser->password = $value['password'];
                $newUser->username = $value['username'];
                $newUser->save();
                $newUser->assignRole($newUser->username);
                echo "Users and roles seeded successfully.\n" . $value['username'] . "\n";
            }
        }
    }
}

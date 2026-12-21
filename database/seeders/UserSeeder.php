<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed test users with roles.
     */
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Developer',
                'email'    => 'dev@example.com',
                'username' => 'developer',
                'password' => bcrypt('password'),
                'role'     => 'developer',
            ],
            [
                'name'     => 'Super Admin',
                'email'    => 'superadmin@example.com',
                'username' => 'superadmin',
                'password' => bcrypt('password'),
                'role'     => 'superadmin',
            ],
            [
                'name'     => 'Admin',
                'email'    => 'admin@example.com',
                'username' => 'admin',
                'password' => bcrypt('password'),
                'role'     => 'admin',
            ],
            [
                'name'     => 'User',
                'email'    => 'user@example.com',
                'username' => 'user',
                'password' => bcrypt('password'),
                'role'     => 'user',
            ],
        ];

        foreach ($users as $data) {
            $role = $data['role'];
            unset($data['role']);

            $user = User::updateOrCreate(
                ['email' => $data['email']],
                $data,
            );

            $user->syncRoles($role);
        }
    }
}

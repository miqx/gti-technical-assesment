<?php

namespace Database\Seeders;

use App\Enum\UserRoles;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a user with the role "Admin"
        \App\Models\User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@test.com',
            'role' => UserRoles::ADMIN->value,
            'password' => bcrypt('123password'),
        ]);

        // Create a user with the role "user"
        \App\Models\User::factory()->create([
            'name' => 'user',
            'email' => 'user@test.com',
            'role' => UserRoles::USER->value,
            'password' => bcrypt('123password'),
        ]);
    }
}

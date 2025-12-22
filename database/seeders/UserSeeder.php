<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::factory()->create([
            'email' => 'manager@test.com',
        ]);
        $manager->assignRole('Manager');

        $employee = User::factory()->create([
            'email' => 'employee@test.com',
        ]);
        $employee->assignRole('Employee');

        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);

        $user->assignRole('Manager');

    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Enums\UserRole;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create an Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@nextstep.com',
            'role' => UserRole::ADMIN,
        ]);

        // Create a Coordinator
        $coord = User::factory()->create([
            'name' => 'Lead Coordinator',
            'email' => 'coord@nextstep.com',
            'role' => UserRole::COORDINATOR,
        ]);

        // Create a Teacher and link them to the Coordinator
        $teacher = User::factory()->create([
            'name' => 'English Teacher',
            'email' => 'teacher@nextstep.com',
            'role' => UserRole::TEACHER,
        ]);

        $coord->teachers()->attach($teacher);
    }
}
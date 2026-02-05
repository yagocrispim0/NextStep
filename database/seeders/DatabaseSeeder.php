<?php

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 2. Create a Coordinator
        $coordinator1 = User::create([
            'name' => 'Sarah Coordinator',
            'email' => 'sarah@nextstep.com',
            'password' => Hash::make('password'),
            'role' => UserRole::COORDINATOR,
        ]);

        // 2. Create a Coordinator
        $coordinator2 = User::create([
            'name' => 'Brenda Coordinator',
            'email' => 'brenda@nextstep.com',
            'password' => Hash::make('password'),
            'role' => UserRole::COORDINATOR,
        ]);

        // 3. Create Teachers
        $teacher1 = User::create([
            'name' => 'John Teacher',
            'email' => 'john@nextstep.com',
            'password' => Hash::make('password'),
            'role' => UserRole::TEACHER,
        ]);

        // 3. Create Teachers
        $teacher2 = User::create([
            'name' => 'Laura Teacher',
            'email' => 'laura@nextstep.com',
            'password' => Hash::make('password'),
            'role' => UserRole::TEACHER,
        ]);

        // 3. Create Teachers
        $teacher3 = User::create([
            'name' => 'Carlos Teacher',
            'email' => 'carlos@nextstep.com',
            'password' => Hash::make('password'),
            'role' => UserRole::TEACHER,
        ]);

        $teacher4 = User::create([
            'name' => 'Jane Teacher',
            'email' => 'jane@nextstep.com',
            'password' => Hash::make('password'),
            'role' => UserRole::TEACHER,
        ]);

        // 4. Link Teachers to the Coordinator (Pivot Table)
        $coordinator1->teachers()->attach([$teacher1->id, $teacher2->id]);
        $coordinator2->teachers()->attach([$teacher3->id, $teacher4->id]);
    }
}

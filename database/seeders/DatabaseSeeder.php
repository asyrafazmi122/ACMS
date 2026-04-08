<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create the Roles
        $adminRole = Role::create(['name' => 'admin']);
        $doctorRole = Role::create(['name' => 'doctor']);
        $nurseRole = Role::create(['name' => 'nurse']);

        // 2. Create the Admin account
        User::create([
            'name' => 'System Admin',
            'login_id' => 'ADMIN01', // Use this to log in
            'password' => Hash::make('123'),
            'role_id' => $adminRole->id,
        ]);

        // 3. Create a Test Doctor account
        User::create([
            'name' => 'Dr. Muhammad Izzat',
            'login_id' => 'DOC001', // Use this to log in
            'password' => Hash::make('123'),
            'role_id' => $doctorRole->id,
        ]);

        // 4. Create a Test Nurse account
        User::create([
            'name' => 'Nurse Siti',
            'login_id' => 'NURSE01', // Use this to log in
            'password' => Hash::make('123'),
            'role_id' => $nurseRole->id,
        ]);
    }
}
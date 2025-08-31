<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;                // ეს აკლდა
use Illuminate\Support\Facades\Hash; // ესეც აკლდა

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }
}

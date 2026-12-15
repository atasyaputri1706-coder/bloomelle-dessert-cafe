<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@bloomelle.com'],
            [
                'name' => 'Admin Bloomelle',
                'username' => 'admin',
                'password' => Hash::make('Bloomelle123'),
                'is_admin' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}

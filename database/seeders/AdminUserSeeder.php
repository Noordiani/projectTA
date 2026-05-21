<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'], 
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'), 
                'roles' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}

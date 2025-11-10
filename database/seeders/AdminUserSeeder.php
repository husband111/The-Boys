<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (!User::where('email', 'admin@gmail.com')->exists()) {

            User::create([
                'name' => 'Super Admin',
                'email' => 'SuperAdmin@gmail.com',
                'password' => Hash::make('%Super&&Admin%'),
                'role' => 'admin',
            ]);
        }
    }
}

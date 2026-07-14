<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('123'),
            'is_admin' => true
        ]);
    }
}
//untuk user login
//1. user@gmail.com
//password
//2. smith@gmail.com
//smith123
//3. cosmic69@gmail.com
//cosmic123
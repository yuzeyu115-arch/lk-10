<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'status' => 'active',
            'role' => 'admin',
            'password' => bcrypt('admin'),
        ]);

        User::create([
            'name' => 'staff',
            'email' => 'staff@gmail.com',
            'status' => 'active',
            'role' => 'staff',
            'password' => bcrypt('staff'),
        ]);

        User::create([
            'name' => 'customer',
            'email' => 'customer@gmail.com',
            'status' => 'active',
            'role' => 'customer',
            'password' => bcrypt('customer'),
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'username' => 'admin',
                'email' => 'admin@blogsphere.com',
                'password' => Hash::make('password123'), // Change this password!
                'display_name' => 'Administrator',
                'role' => 'admin',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'author1',
                'email' => 'author@blogsphere.com',
                'password' => Hash::make('password123'),
                'display_name' => 'John Writer',
                'role' => 'author',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
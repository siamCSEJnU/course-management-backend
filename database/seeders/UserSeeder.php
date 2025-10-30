<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Siam Ahmed',
            'email' => 'siam@gmail.com',
            'password' => bcrypt('1234'),
            'role' => 'admin',
        ]);


        User::create([
            'name' => 'Nahid Ahmed',
            'email' => 'nahid@gmail.com',
            'password' => bcrypt('1234'),
            'role' => 'student',
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'example@gmail.com',
            'password' => Hash::make('123456789'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'John Does',
            'email' => 'examole@gmail.com',
            'password' => Hash::make('123456789'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Jane Does',
            'email' => 'exam@gmail.com',
            'password' => Hash::make('123456789'),
            'role' => 'user',
        ]);
        User::create([
            'name' => 'Lọ Ng',
            'email' => 'examsocloole@gmail.com',
            'password' => Hash::make('123456789'),
            'role' => 'user',
        ]);
        User::create([
            'name' => 'Hùng Phập',
            'email' => 'examollovuonge@gmail.com',
            'password' => Hash::make('123456789'),
            'role' => 'user',
        ]);
    }
}

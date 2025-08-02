<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@comfeed.com',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Karyawan 1',
            'email' => 'karyawan@comfeed.com',
            'username' => 'karyawan1',
            'password' => Hash::make('karyawan123'),
            'role' => 'karyawan'
        ]);
    }
}
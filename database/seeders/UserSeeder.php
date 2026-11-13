<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate([
            'name'     => 'Admin Penerbit',
            'email'    => 'admin@penerbit.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::forceCreate([
            'name'     => 'Petugas Penerbit',
            'email'    => 'petugas@penerbit.test',
            'password' => Hash::make('password'),
            'role'     => 'petugas',
        ]);
    }
}

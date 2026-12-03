<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@mi-kampus-c.sch.id'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('password'),
                'role'     => 'superadmin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@mi-kampus-c.sch.id'],
            [
                'name'     => 'Pengguna Home',
                'password' => Hash::make('password'),
                'role'     => 'user',
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@lpknusantara.id'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@lpknusantara.id',
                'password' => Hash::make('admin12345'),
                'role'     => 'admin',
            ]
        );

        // Akun User demo
        User::updateOrCreate(
            ['email' => 'user@lpknusantara.id'],
            [
                'name'     => 'User Demo',
                'email'    => 'user@lpknusantara.id',
                'password' => Hash::make('user12345'),
                'role'     => 'user',
            ]
        );
    }
}

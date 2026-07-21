<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@biblio.com'],
            [
                'nom' => 'Administrateur',
                'prenom' => 'Principal',
                'telephone' => '70000011',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
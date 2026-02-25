<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder; 
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class AdminSeeder extends Seeder
{
    
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@agencia.com'],
            [
                'name' => 'Administrador Sistemas',
                'password' => Hash::make('Admin12345!'),
                'rol' => 'ADMIN',
                'estatus' => 'ACTIVO',
            ]
        );
    }
}

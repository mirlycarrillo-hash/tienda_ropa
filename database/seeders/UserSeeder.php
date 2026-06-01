<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name'     => 'Administrador',
                'email'    => 'admin@tienda.com',
                'password' => Hash::make('admin1234'),
                'role'     => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'     => 'Usuario Normal',
                'email'    => 'usuario@tienda.com',
                'password' => Hash::make('user1234'),
                'role'     => 'usuario',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
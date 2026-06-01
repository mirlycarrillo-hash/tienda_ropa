<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categorias')->insert([
            [
                'nombre'      => 'Camisas',
                'descripcion' => 'Camisas de todo tipo y estilo',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'nombre'      => 'Pantalones',
                'descripcion' => 'Pantalones formales y casuales',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'nombre'      => 'Vestidos',
                'descripcion' => 'Vestidos para toda ocasión',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);

        DB::table('prendas')->insert([
            [
                'nombre'       => 'Camisa Blanca Clásica',
                'talla'        => 'M',
                'precio'       => 45.00,
                'stock'        => 20,
                'foto'         => null,
                'categoria_id' => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nombre'       => 'Camisa Negra Slim',
                'talla'        => 'L',
                'precio'       => 50.00,
                'stock'        => 15,
                'foto'         => null,
                'categoria_id' => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nombre'       => 'Jean Clásico Azul',
                'talla'        => '32',
                'precio'       => 89.90,
                'stock'        => 10,
                'foto'         => null,
                'categoria_id' => 2,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nombre'       => 'Pantalón Gris Formal',
                'talla'        => '34',
                'precio'       => 79.00,
                'stock'        => 8,
                'foto'         => null,
                'categoria_id' => 2,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nombre'       => 'Vestido Floral Rosa',
                'talla'        => 'S',
                'precio'       => 120.00,
                'stock'        => 5,
                'foto'         => null,
                'categoria_id' => 3,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}
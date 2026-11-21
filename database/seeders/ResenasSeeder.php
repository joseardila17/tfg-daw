<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResenasSeeder extends Seeder
{
    public function run()
    {
        $fechaActual = Carbon::now();

        $resenas = [
            [
                'producto_id' => 1,
                'usuario_id' => 1,
                'calificacion' => 5,
                'comentario' => 'Excelente producto, muy cómodo y de buena calidad.',
                'fecha' => $fechaActual->copy()->subDays(10),
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual
            ],
            [
                'producto_id' => 2,
                'usuario_id' => 2,
                'calificacion' => 4,
                'comentario' => 'Muy buen producto, aunque un poco caro.',
                'fecha' => $fechaActual->copy()->subDays(9),
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual
            ],
            [
                'producto_id' => 3,
                'usuario_id' => 1,
                'calificacion' => 3,
                'comentario' => 'El producto es bueno, pero esperaba más por el precio.',
                'fecha' => $fechaActual->copy()->subDays(8),
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual
            ],
            [
                'producto_id' => 4,
                'usuario_id' => 1,
                'calificacion' => 5,
                'comentario' => 'Producto excelente, cumple con mis expectativas.',
                'fecha' => $fechaActual->copy()->subDays(7),
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual
            ],
            [
                'producto_id' => 5,
                'usuario_id' => 2,
                'calificacion' => 4,
                'comentario' => 'Muy buen rendimiento, aunque es un poco pesado.',
                'fecha' => $fechaActual->copy()->subDays(6),
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual
            ],
            [
                'producto_id' => 6,
                'usuario_id' => 2,
                'calificacion' => 2,
                'comentario' => 'No me ha convencido del todo, esperaba algo más duradero.',
                'fecha' => $fechaActual->copy()->subDays(5),
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual
            ],
            [
                'producto_id' => 7,
                'usuario_id' => 1,
                'calificacion' => 5,
                'comentario' => 'Muy buena calidad y diseño atractivo.',
                'fecha' => $fechaActual->copy()->subDays(4),
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual
            ],
            [
                'producto_id' => 8,
                'usuario_id' => 2,
                'calificacion' => 3,
                'comentario' => 'Aceptable para el precio, pero esperaba algo mejor.',
                'fecha' => $fechaActual->copy()->subDays(3),
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual
            ],
            [
                'producto_id' => 9,
                'usuario_id' => 1,
                'calificacion' => 4,
                'comentario' => 'Cómodo y útil, lo recomiendo para principiantes.',
                'fecha' => $fechaActual->copy()->subDays(2),
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual
            ],
            [
                'producto_id' => 10,
                'usuario_id' => 2,
                'calificacion' => 5,
                'comentario' => 'Superó mis expectativas, muy satisfecho con la compra.',
                'fecha' => $fechaActual->copy()->subDay(),
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual
            ],
        ];

        DB::table('resenas')->insert($resenas);
    }
}

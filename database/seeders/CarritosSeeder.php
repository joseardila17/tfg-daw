<?php

namespace Database\Seeders;

use Carbon\Carbon;
use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarritosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener la fecha actual
        $fechaActual = Carbon::now();

        $carritos = [
            [
                'usuario_id' => 1,  // Usuario 1
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual
            ],
            [
                'usuario_id' => 2,  // Usuario 2
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual
            ]
        ];

        DB::table('carritos')->insert($carritos);
    }
}

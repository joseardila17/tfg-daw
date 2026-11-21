<?php

namespace Database\Seeders;

use Carbon\Carbon;
use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ListaDeseosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fechaActual = Carbon::now();

        // Obtener 5 IDs aleatorios de productos
        $productoIds = DB::table('productos')->pluck('id')->shuffle()->take(5)->values();

        if ($productoIds->count() < 5) {
            $this->command->error('Se requieren al menos 5 productos en la tabla "productos".');
            return;
        }

        $listaDeseos = [];

        foreach ($productoIds as $productoId) {
            // Fecha aleatoria en los últimos 60 días
            $fechaAgregado = $fechaActual->copy()->subDays(rand(0, 60))->toDateString();

            $listaDeseos[] = [
                'usuario_id' => 1,
                'producto_id' => $productoId,
                'fecha_agregado' => $fechaAgregado,
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual,
            ];
        }

        DB::table('lista_deseos')->insert($listaDeseos);
    }
}

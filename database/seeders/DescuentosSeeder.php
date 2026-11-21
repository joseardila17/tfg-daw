<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DescuentosSeeder extends Seeder
{
    public function run()
    {
        $fechaActual = Carbon::now();

        // Obtener IDs de productos y asegurarse que haya al menos 8
        $productoIds = DB::table('productos')->pluck('id');

        if ($productoIds->count() < 8) {
            $this->command->error('Se requieren al menos 8 productos en la tabla "productos".');
            return;
        }

        // Mezclar los IDs y tomar 8 únicos
        $productoIds = $productoIds->shuffle()->take(8)->values();

        // Crear 8 descuentos únicos
        $descuentos = [];
        for ($i = 0; $i < 8; $i++) {
            $inicio = $fechaActual->copy()->subDays(rand(5, 10)); // inicio entre 5 y 10 días atrás
            $fin = $inicio->copy()->addDays(rand(5, 10));         // fin 5-10 días después del inicio

            $descuentos[] = [
                'valor' => rand(5, 50), // valor entre 5% y 50%
                'fecha_inicio' => $inicio,
                'fecha_fin' => $fin,
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual,
            ];
        }

        // Insertar descuentos
        DB::table('descuentos')->insert($descuentos);

        // Obtener los últimos 8 descuentos insertados (asumiendo que no hay inserciones concurrentes)
        $descuentoIds = DB::table('descuentos')
            ->orderBy('id', 'desc')
            ->take(8)
            ->pluck('id')
            ->reverse()
            ->values();

        // Relacionar cada producto con un descuento
        $timestamp = now();
        $descuentosAplicados = [];
        foreach ($productoIds as $index => $productoId) {
            $descuentosAplicados[] = [
                'producto_id' => $productoId,
                'descuento_id' => $descuentoIds[$index],
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        DB::table('descuentos_aplicados')->insert($descuentosAplicados);
    }
}

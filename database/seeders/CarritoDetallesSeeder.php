<?php

namespace Database\Seeders;

use Carbon\Carbon;
use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarritoDetallesSeeder extends Seeder
{
    public function run(): void
    {
        $fechaActual = Carbon::now();

        // Obtener 5 IDs aleatorios de productos_tallas
        $productoTallaIds = DB::table('productos_tallas')->pluck('id')->shuffle()->take(5)->values();

        // Si no hay suficientes tallas, mostrar error y salir
        if ($productoTallaIds->count() < 5) {
            $this->command->error('Se requieren al menos 5 registros en la tabla "productos_tallas".');
            return;
        }

        $carritoDetalles = [];

        foreach ($productoTallaIds as $productoTallaId) {
            $carritoDetalles[] = [
                'carrito_id' => 1,  // Carrito del usuario 1
                'producto_talla_id' => $productoTallaId,
                'cantidad' => rand(1, 5),  // Cantidad aleatoria entre 1 y 5
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual,
            ];
        }

        DB::table('carrito_detalle')->insert($carritoDetalles);
    }
}

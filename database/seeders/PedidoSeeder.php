<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pedido;
use App\Models\PedidoDetalle;
use App\Models\ProductosTalla;
use Carbon\Carbon;

class PedidoSeeder extends Seeder
{
    public function run()
    {
        $usuarioId = 1; // Usuario fijo

        $fechaActual = Carbon::now();

        // Obtener al menos 4 productos talla diferentes
        $productosTalla = ProductosTalla::inRandomOrder()->take(6)->get();

        if ($productosTalla->count() < 4) {
            $this->command->error('Se requieren al menos 4 productos con talla para crear pedidos.');
            return;
        }

        // Función para generar un detalle aleatorio de pedido
        $generarDetalle = function ($pedidoId, $productoTalla) {
            $cantidad = rand(1, 3);
            $precioBase = rand(20, 100);
            $iva = round($precioBase * 0.21, 2); // 21% IVA típico
            $precioUnitario = $precioBase + $iva;
            $precioTotal = $precioUnitario * $cantidad;

            return [
                'pedido_id' => $pedidoId,
                'producto_talla_id' => $productoTalla->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $precioUnitario,
                'iva' => $iva * $cantidad,
                'precio_base' => $precioBase * $cantidad,
                'precio_iva' => $iva * $cantidad,
                'precio_total' => $precioTotal,
                'devuelto' => false,
                'cantidad_devuelta' => 0,
            ];
        };

        // Crear primer pedido
        $pedido1 = Pedido::create([
            'usuario_id' => $usuarioId,
            'fecha' => $fechaActual,
            'total' => 0, // Se actualizará luego
            'estado' => 'pendiente',
            'direccion_envio' => 'Calle Ficticia 123, Ciudad Ejemplo, País',
        ]);

        $detallesPedido1 = [];
        $productosParaPedido1 = $productosTalla->take(3);
        $totalPedido1 = 0;

        foreach ($productosParaPedido1 as $productoTalla) {
            $detalle = $generarDetalle($pedido1->id, $productoTalla);
            $totalPedido1 += $detalle['precio_total'];
            $detallesPedido1[] = $detalle;
        }
        PedidoDetalle::insert($detallesPedido1);

        $pedido1->update(['total' => $totalPedido1]);


        // Crear segundo pedido
        $pedido2 = Pedido::create([
            'usuario_id' => $usuarioId,
            'fecha' => $fechaActual->copy()->subMonths(rand(1, 6)),
            'total' => 0,
            'estado' => 'enviado',
            'direccion_envio' => 'Avenida Ejemplo 456, Ciudad Modelo, País',
        ]);

        $detallesPedido2 = [];
        $productosParaPedido2 = $productosTalla->slice(3, 3);
        $totalPedido2 = 0;

        foreach ($productosParaPedido2 as $productoTalla) {
            $detalle = $generarDetalle($pedido2->id, $productoTalla);
            $totalPedido2 += $detalle['precio_total'];
            $detallesPedido2[] = $detalle;
        }
        PedidoDetalle::insert($detallesPedido2);

        $pedido2->update(['total' => $totalPedido2]);
    }
}

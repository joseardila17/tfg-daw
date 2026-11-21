<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\CarritoDetalle;
use App\Models\Fabricante;
use App\Models\ListaDeseo;
use App\Models\Producto;
use App\Models\Resena;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AppComposer
{
    public function compose(View $view)
    {
        $carritoCount = 0;
        $wishlistCount = 0;
        $notificacionesCount = 0;
        $notificaciones = [];
        $carritoProductos = [];
        $wishlistProductos = [];

        if (Auth::check()) {
            $user = Auth::user();

            $carrito = $user->carrito;

            if ($carrito) {
                $detalles = CarritoDetalle::where('carrito_id', $carrito->id)->get();

                foreach ($detalles as $detalle) {
                    $carritoCount += $detalle->cantidad;
                }

                $carritoProductos = Auth::user()->carrito
                    ->carrito_detalles()
                    ->with('productos_talla.producto')
                    ->get();
            }

            $wishlistProductos = $user->lista_deseos()
                ->with('producto')
                ->get();

            $wishlistCount = ListaDeseo::where('usuario_id', $user->id)->count();
            $notificacionesLeidas = $user->notifications()->whereNotNull('read_at')->get();
            $notificacionesNoLeidas = $user->notifications()->whereNull('read_at')->get();
            $notificaciones = $notificacionesLeidas->merge($notificacionesNoLeidas);
            $notificacionesCount = $user->unreadNotifications()->count();
        }

        $productos = DB::table('productos')
            ->where('activo', 1)
            ->get();

        // Iniciar un arreglo para almacenar los productos que no tienen descuento activo
        $productosSinDescuentoActivo = [];

        foreach ($productos as $producto) {
            // Revisar si algún descuento está activo en este producto
            $descuentoActivo = DB::table('descuentos_aplicados')
                ->join('descuentos', 'descuentos_aplicados.descuento_id', '=', 'descuentos.id')
                ->where('descuentos_aplicados.producto_id', $producto->id)
                ->where('descuentos.fecha_inicio', '<=', Carbon::now())
                ->where('descuentos.fecha_fin', '>=', Carbon::now())
                ->exists();

            // Si no hay descuentos activos, agregar el producto a la lista de productos sin descuento
            if (!$descuentoActivo) {
                $productosSinDescuentoActivo[] = $producto->id;
            }
        }

        // Si hay productos sin descuento activo, actualizarlos en una sola operación
        if (!empty($productosSinDescuentoActivo)) {
            DB::table('productos')
                ->whereIn('id', $productosSinDescuentoActivo)
                ->update(['en_oferta' => false]);
        }

        $categorias = DB::table('categorias')
            ->where('activo', 1)
            ->get();

        // Paginar de 6 en 6 usando Eloquent paginate
        $reseñas = Resena::with('producto', 'usuario')
            ->orderByDesc('calificacion')
            ->paginate(4);

        $fabricantes = Fabricante::where('activo', 1)->get();

        $productosEnOferta = Producto::with(['descuentos_aplicados.descuento'])
            ->where('en_oferta', 1)
            ->where('activo', 1)
            ->whereHas('descuentos_aplicados.descuento', function ($query) {
                $query->where('activo', 1);
            })
            ->get();

        $view->with([
            'carritoCount' => $carritoCount,
            'wishlistCount' => $wishlistCount,
            'notificaciones' => $notificaciones,
            'notificacionesCount' => $notificacionesCount,
            'categorias' => $categorias,
            'reseñas' => $reseñas,
            'fabricantes' => $fabricantes,
            'productosEnOferta' => $productosEnOferta,
            'carritoProductos' => $carritoProductos,
            'wishlistProductos' => $wishlistProductos
        ]);
    }
}

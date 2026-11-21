<?php

namespace App\Http\Controllers\Productos;

use App\Models\Pedido;
use App\Models\PedidoDetalle;
use App\Models\ProductosTalla;
use App\Models\User;
use App\Notifications\SolicitudDevolucion as NotificationsSolicitudDevolucion;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

// Controlador para gestionar los pedidos de los usuarios
class PedidosController extends Controller
{
    // Devolver un pedido
    public function devolver($id, Request $request)
    {
        // Verificar que el usuario esté autenticado
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para realizar una compra.');
        }

        $pedido = Pedido::with('pedido_detalles')->findOrFail($id);

        // Verifica que el pedido no tenga más de 30 días
        if ($pedido->fecha < now()->subMonth()) {
            return redirect()->back()->withErrors(['pedido' => 'El período para devolver este pedido ha expirado.']);
        }

        // Verifica que haya al menos un producto con cantidad > 0 (es decir, aún no devuelto completamente)
        $totalDisponible = $pedido->pedido_detalles->sum(function ($detalle) {
            return max(0, $detalle->cantidad); // cantidad aún no devuelta
        });

        if ($totalDisponible === 0) {
            return redirect()->back()->withErrors(['pedido' => 'Este pedido ya no tiene productos disponibles para devolver.']);
        }

        $request->validate([
            'motivo' => 'required|string|max:1000',
            'producto_id' => 'required',
            'cantidad' => 'required_if:producto_id,!todos|integer|min:1',
        ], [
            'motivo.required' => 'El motivo de la devolución es obligatorio.',
            'motivo.string' => 'El motivo debe ser un texto válido.',
            'motivo.max' => 'El motivo no puede superar los 1000 caracteres.',

            'producto_id.required' => 'Debes seleccionar un producto o la opción "todos".',

            'cantidad.required_if' => 'Debes indicar la cantidad a devolver para el producto seleccionado.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad mínima a devolver es 1.',
        ]);

        $motivo = $request->input('motivo');
        $productoId = $request->input('producto_id');
        $cantidad = $request->input('cantidad');

        if ($productoId === 'todos') {
            foreach ($pedido->pedido_detalles as $detalle) {
                if ($detalle->cantidad > 0) {
                    $detalle->cantidad_devuelta += $detalle->cantidad;
                    $detalle->cantidad = 0;
                    $detalle->devuelto = true;
                    $detalle->save();
                }
            }
        } else {
            $detalle = PedidoDetalle::where('pedido_id', $id)
                ->where('producto_talla_id', $productoId)
                ->first();

            if (!$detalle) {
                return redirect()->back()->withErrors(['producto_id' => 'Producto no encontrado en el pedido.']);
            }

            $cantidadDisponible = $detalle->cantidad - $detalle->cantidad_devuelta;

            if ($cantidad > $cantidadDisponible) {
                return redirect()->back()->withErrors(['cantidad' => "La cantidad a devolver no puede ser mayor a $cantidadDisponible."]);
            }

            $detalle->cantidad_devuelta += $cantidad;
            $detalle->cantidad -= $cantidad;

            if ($detalle->cantidad <= 0) {
                $detalle->devuelto = true;
                $detalle->cantidad = 0;
            }

            $detalle->save();
        }

        Auth::user()->notify(new NotificationsSolicitudDevolucion($id, $motivo));

        return redirect()->back()->with('success', 'La solicitud de devolución fue enviada correctamente.');
    }

    public function generarFactura($pedidoId)
    {
        // Verificar que el usuario esté autenticado
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para generar una factura de compra.');
        }

        // Obtener el pedido con los detalles necesarios
        $pedido = Pedido::with('pedido_detalles.productos_talla.producto')->findOrFail($pedidoId);

        // Procesar productos para la factura
        $productos = $pedido->pedido_detalles->map(function ($detalle) {
            return [
                'nombre' => $detalle->productos_talla->producto->nombre,
                'talla' => $detalle->productos_talla->talla,
                'cantidad' => $detalle->cantidad + $detalle->cantidad_devuelta,
                'cantidad_original' => $detalle->cantidad,
                'cantidad_devuelta' => $detalle->cantidad_devuelta,
                'precio_unitario' => number_format($detalle->precio_unitario, 2),
                'precio_base' => number_format($detalle->precio_base, 2),
                'iva' => number_format($detalle->iva, 2),
                'precio_iva' => number_format($detalle->precio_iva, 2),
                'precio_total' => number_format($detalle->precio_total, 2),
            ];
        });

        // Cargar vista y generar PDF
        $pdf = Pdf::loadView('facturas.factura', compact('pedido', 'productos'));

        return $pdf->download('factura_' . $pedido->id . '.pdf');
    }

    public function generarFacturaDevolucion($pedidoId)
    {
        // Verificar que el usuario esté autenticado
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para generar una factura de devolución de una compra.');
        }

        // Obtener el pedido con los detalles necesarios
        $pedido = Pedido::with('pedido_detalles.productos_talla.producto')->findOrFail($pedidoId);

        // Filtrar productos con devoluciones
        $detallesDevueltos = $pedido->pedido_detalles->filter(function ($detalle) {
            return $detalle->cantidad_devuelta > 0;
        });

        // Si no hay devoluciones, podrías redirigir o lanzar un error (opcional)
        if ($detallesDevueltos->isEmpty()) {
            abort(404, 'No hay devoluciones para este pedido.');
        }

        // Procesar productos devueltos para la factura
        $productos = $detallesDevueltos->map(function ($detalle) {
            return [
                'nombre' => $detalle->productos_talla->producto->nombre,
                'talla' => $detalle->productos_talla->talla,
                'cantidad_devuelta' => $detalle->cantidad_devuelta,
                'precio_unitario' => number_format($detalle->precio_unitario, 2),
                'precio_base' => number_format($detalle->precio_base, 2),
                'iva' => number_format($detalle->iva, 2),
                'precio_iva' => number_format($detalle->precio_iva, 2),
                'precio_total' => number_format($detalle->precio_total, 2),
            ];
        });

        // Cargar vista específica para devoluciones y generar PDF
        $pdf = PDF::loadView('facturas.factura_devolucion', compact('pedido', 'productos'));

        return $pdf->download('factura_devolucion_' . $pedido->id . '.pdf');
    }

    public function indexCrud(Request $request)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $pedidos = Pedido::with('pedido_detalles.productos_talla.producto')->paginate(10);

        // Retornar la vista con los pedidos filtrados
        return view('pedidos.indexCrud', compact('pedidos'));
    }

    public function show($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $pedido = Pedido::with('pedido_detalles.productos_talla.producto')->findOrFail($id);

        return view('pedidos.show', compact('pedido'));
    }

    public function edit($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $pedido = Pedido::with('pedido_detalles.productos_talla.producto')->findOrFail($id);

        return view('pedidos.edit', compact('pedido'));
    }

    public function update(Request $request, $id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $pedido = Pedido::findOrFail($id);

        $request->validate([
            'direccion_envio' => 'required|string|max:255',
            'estado' => 'required|in:pendiente,enviado,entregado,cancelado',
            'cantidades' => 'required|array',
            'cantidades.*' => 'required|integer|min:0',
        ], [
            'direccion_envio.required' => 'La dirección de envío es obligatoria.',
            'direccion_envio.string' => 'La dirección de envío debe ser un texto válido.',
            'direccion_envio.max' => 'La dirección de envío no puede superar los 255 caracteres.',

            'estado.required' => 'El estado del pedido es obligatorio.',
            'estado.in' => 'El estado seleccionado no es válido.',

            'cantidades.required' => 'Debes indicar las cantidades de los productos.',
            'cantidades.array' => 'Las cantidades deben enviarse en formato de arreglo.',
            'cantidades.*.required' => 'La cantidad de cada producto es obligatoria.',
            'cantidades.*.integer' => 'La cantidad debe ser un número entero.',
            'cantidades.*.min' => 'La cantidad mínima permitida es 0.',
        ]);

        $pedido->direccion_envio = $request->direccion_envio;
        $pedido->estado = $request->estado;
        $pedido->save();

        // Actualizar productos del pedido
        if ($request->has('cantidades')) {
            foreach ($request->cantidades as $detalleId => $cantidad) {
                $detalle = PedidoDetalle::find($detalleId);

                if ($detalle && $detalle->pedido_id == $pedido->id) {
                    if ($cantidad == 0) {
                        // Si la cantidad es 0, se devuelve todo lo que queda por devolver
                        $detalle->cantidad_devuelta += $detalle->cantidad;
                        $detalle->cantidad = 0;
                        $detalle->devuelto = true;
                        $detalle->save();
                    } else {
                        // Calcular la cantidad devuelta
                        $cantidadDevuelta = ($detalle->cantidad + $detalle->cantidad_devuelta) - $cantidad;

                        // Actualizar campos
                        $detalle->cantidad_devuelta = max(0, $cantidadDevuelta);
                        $detalle->cantidad = $cantidad;
                        $detalle->precio_total = $detalle->precio_unitario * $cantidad * (1 + $detalle->iva / 100);

                        // Solo marcar como devuelto si se ha devuelto algo o si la cantidad es 0
                        $detalle->devuelto = ($detalle->cantidad == 0 || $detalle->cantidad_devuelta > 0);

                        $detalle->save();
                    }
                }
            }
        }

        foreach ($pedido->pedido_detalles as $detalle) {
            // Calcular precio base (sin IVA)
            $detalle->precio_base = $detalle->precio_unitario * $detalle->cantidad;

            // Calcular precio IVA (solo el IVA)
            $detalle->precio_iva = $detalle->precio_base * ($detalle->iva / 100);

            // Calcular precio total (con IVA)
            $detalle->precio_total = $detalle->precio_base + $detalle->precio_iva;

            $detalle->save();
        }

        // Actualizar el total del pedido sumando los precios totales de los detalles
        $pedido->total = $pedido->pedido_detalles->sum('precio_total');
        $pedido->save();

        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido actualizado correctamente.');
    }

    public function destroy($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $pedido = Pedido::findOrFail($id);
        $pedido->estado = 'cancelado';
        $pedido->save();

        return redirect()->route('pedidos.index')->with('success', 'Pedido cancelado correctamente.');
    }

    public function create()
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Obtener todos los productos activos
        $productosTalla = ProductosTalla::with('producto')
            ->whereHas('producto', function ($query) {
                $query->where('activo', true);
            })
            ->orderBy('producto_id')
            ->get();

        $usuarios = User::all();

        return view('pedidos.create', compact('productosTalla', 'usuarios'));
    }

    public function store(Request $request)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $request->validate([
            'usuario_id' => 'required|exists:users,id',
            'direccion_envio' => 'required|string|max:255',
            'cantidades' => 'array',
            'cantidades.*.producto_id' => 'required|exists:productos,id',
            'cantidades.*.cantidad' => 'required|integer|min:1',
            'cantidades.*.precio_unitario' => 'required|numeric|min:0',
            'cantidades.*.iva' => 'required|numeric|min:0',
        ], [
            'usuario_id.required' => 'El usuario es obligatorio.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',

            'direccion_envio.required' => 'La dirección de envío es obligatoria.',
            'direccion_envio.string' => 'La dirección de envío debe ser un texto válido.',
            'direccion_envio.max' => 'La dirección de envío no puede superar los 255 caracteres.',

            'cantidades.array' => 'Las cantidades deben enviarse en formato de arreglo.',
            'cantidades.*.producto_id.required' => 'Falta el producto en una línea.',
            'cantidades.*.producto_id.exists' => 'Uno de los productos no existe.',
            'cantidades.*.cantidad.required' => 'La cantidad es obligatoria.',
            'cantidades.*.cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidades.*.cantidad.min' => 'La cantidad mínima permitida es 1.',
            'cantidades.*.precio_unitario.required' => 'El precio unitario es obligatorio.',
            'cantidades.*.precio_unitario.numeric' => 'El precio unitario debe ser numérico.',
            'cantidades.*.iva.required' => 'El IVA es obligatorio.',
            'cantidades.*.iva.numeric' => 'El IVA debe ser un valor numérico.',
        ]);

        $pedido = new Pedido();
        $pedido->usuario_id = $request->usuario_id;
        $pedido->fecha = now();
        $pedido->direccion_envio = $request->direccion_envio;
        $pedido->estado = "pendiente";
        $pedido->total = 0;
        $pedido->save();

        $totalPedido = 0;

        if ($request->has('productos')) {
            foreach ($request->productos as $item) {
                $productoTalla = ProductosTalla::findOrFail($item['producto_talla_id']);

                $detalle = new PedidoDetalle();
                $detalle->pedido_id = $pedido->id;
                $detalle->producto_talla_id = $productoTalla->id; // si tu modelo tiene este campo
                $detalle->cantidad = $item['cantidad'];
                $detalle->precio_unitario = $productoTalla->producto->precio_base;
                $detalle->iva = $productoTalla->producto->iva;

                $detalle->precio_base = $detalle->precio_unitario * $detalle->cantidad;
                $detalle->precio_iva = $detalle->precio_base * ($detalle->iva / 100);
                $detalle->precio_total = $detalle->precio_base + $detalle->precio_iva;

                $detalle->save();

                $totalPedido += $detalle->precio_total;
            }
        }

        $pedido->total = $totalPedido;
        $pedido->save();

        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido creado correctamente.');
    }
}

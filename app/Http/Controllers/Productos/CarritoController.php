<?php

namespace App\Http\Controllers\Productos;

use App\Models\CarritoDetalle;
use App\Models\ProductosTalla;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

// Controlador para gestionar el carrito de compras
class CarritoController extends Controller
{
    // Método para añadir productos al carrito
    public function agregar(Request $request, $productoId)
    {
        // Asegurarse de que el usuario haya iniciado sesión
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'Debes iniciar sesión para agregar productos al carrito.');
        }

        // Validar la talla y la cantidad recibidas del formulario
        $request->validate([
            'talla' => 'required|string|max:10',
            'cantidad' => 'required|integer|min:1',
        ], [
            'talla.required' => 'Debes seleccionar una talla.',
            'cantidad.required' => 'Debes indicar una cantidad.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser al menos 1.',
        ]);

        // Buscar la talla del producto seleccionada
        $productoTalla = ProductosTalla::where('producto_id', $productoId)
            ->where('talla', $request->talla)
            ->first();

        // Verificar que la talla exista
        if (!$productoTalla) {
            return redirect()->back()->with('error', 'La talla seleccionada no está disponible.');
        }

        // Validar que haya stock suficiente
        if ($productoTalla->stock < $request->cantidad) {
            return redirect()->back()->with('error', 'Stock insuficiente para la cantidad solicitada.');
        }

        // Obtener el carrito del usuario
        $carritoId = Auth::user()->carrito->id;

        // Verificar si ya existe un registro con el mismo producto y talla
        $carritoDetalle = CarritoDetalle::where('carrito_id', $carritoId)
            ->where('producto_talla_id', $productoTalla->id)
            ->first();

        if ($carritoDetalle) {
            // Si ya existe, se incrementa la cantidad
            $carritoDetalle->cantidad += $request->cantidad;
        } else {
            // Si no existe, se crea un nuevo detalle
            $carritoDetalle = new CarritoDetalle();
            $carritoDetalle->carrito_id = $carritoId;
            $carritoDetalle->producto_talla_id = $productoTalla->id;
            $carritoDetalle->cantidad = $request->cantidad;
        }

        // Guardar el detalle del carrito
        $carritoDetalle->save();

        // Actualizar el stock del producto
        $productoTalla->stock -= $request->cantidad;
        $productoTalla->save();

        // Redirigir con mensaje de éxito
        return redirect()->back()->with('success', 'Producto añadido al carrito correctamente.');
    }

    // Elimina un producto del carrito
    public function eliminar($id)
    {
        // Verificar autenticación
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'Debes iniciar sesión para eliminar productos del carrito.');
        }

        // Buscar el detalle del carrito
        $producto = CarritoDetalle::find($id);

        // Si no existe el producto, mostrar mensaje al cliente
        if (!$producto) {
            return redirect()->back()->with('error', 'El producto que intentas eliminar no se encuentra en tu carrito.');
        }

        // Validar que el producto pertenezca al carrito del usuario
        if ($producto->carrito->usuario_id !== Auth::id()) {
            // Aquí sí corresponde lanzar un error 403 por intento de acceso indebido
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        // Eliminar el producto usando el método correspondiente
        return $this->eliminarProducto($producto);
    }

    // Elimina un producto del carrito y actualiza el stock
    private function eliminarProducto($producto)
    {
        // Buscar la relación con la talla del producto
        $productoTalla = ProductosTalla::find($producto->producto_talla_id);

        if ($productoTalla) {
            // Restaurar el stock sumando la cantidad eliminada del carrito
            $productoTalla->stock += $producto->cantidad;
            $productoTalla->save();
        }

        // Eliminar el producto del carrito
        $producto->delete();

        // Redirigir con mensaje de confirmación
        return redirect()->back()->with('success', 'Producto eliminado del carrito.');
    }

    // Muestra el contenido del carrito del usuario
    public function show()
    {
        // Verificar que el usuario esté autenticado
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'Debes iniciar sesión para ver el carrito.');
        }

        // Obtener el carrito del usuario con sus detalles, tallas y productos asociados
        $carrito = Auth::user()
            ->carrito()
            ->with('carrito_detalles.productos_talla.producto')
            ->first();

        // Mostrar la vista del carrito
        return view('carritos.show', compact('carrito'));
    }

    // Actualiza la cantidad de un producto en el carrito
    public function actualizar(Request $request, $id)
    {
        // Verificar autenticación
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'Debes iniciar sesión para actualizar cantidades del carrito.');
        }

        // Validar que la cantidad sea un número entero positivo
        $request->validate([
            'cantidad' => 'required|integer|min:1',
        ], [
            'cantidad.required' => 'Debes indicar una cantidad.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser al menos 1.',
        ]);

        // Buscar el detalle del carrito
        $carritoDetalle = CarritoDetalle::find($id);

        // Si no se encuentra, mostrar mensaje amigable
        if (!$carritoDetalle) {
            return redirect()->back()->with('error', 'El producto que intentas modificar no se encuentra en tu carrito.');
        }

        // Verificar que el producto pertenezca al carrito del usuario
        if ($carritoDetalle->carrito->usuario_id !== Auth::id()) {
            abort(403, 'No tienes permiso para modificar este producto.');
        }

        $nuevaCantidad = $request->input('cantidad');
        $productoTalla = $carritoDetalle->productos_talla;

        // Validar disponibilidad de stock (sumando lo que ya estaba reservado)
        $stockDisponible = $productoTalla->stock + $carritoDetalle->cantidad;
        if ($nuevaCantidad > $stockDisponible) {
            return redirect()->back()->with('error', 'No hay suficiente stock disponible para esa cantidad.');
        }

        // Actualizar el stock: liberar la cantidad actual y reservar la nueva
        $productoTalla->stock = $stockDisponible - $nuevaCantidad;
        $productoTalla->save();

        // Actualizar la cantidad en el carrito
        $carritoDetalle->cantidad = $nuevaCantidad;
        $carritoDetalle->save();

        // Confirmar al usuario
        return redirect()->back()->with('success', 'Cantidad actualizada correctamente.');
    }

    // Aplica un cupón de descuento si es válido
    public function aplicarCupon(Request $request)
    {
        // Verificar autenticación
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'Debes iniciar sesión para aplicar cupones de compra.');
        }

        // Validar que se haya ingresado un código de cupón
        $request->validate([
            'cupon' => 'required|string',
        ], [
            'cupon.required' => 'Debes ingresar un cupón.',
            'cupon.string' => 'El cupón debe ser un texto válido.',
        ]);

        // Validar el código del cupón (sin importar mayúsculas o minúsculas)
        if (strcasecmp($request->cupon, 'BIENVENIDO') !== 0) {
            return redirect()->back()->with('error', 'El cupón ingresado no es válido.');
        }

        // Verificar autenticación del usuario
        $user = Auth::user();
        if (!$user) {
            return redirect()->back()->with('error', 'Debes iniciar sesión para aplicar un cupón.');
        }

        // Validar que sea la primera compra
        if ($user->primera_compra === true) {
            return redirect()->back()->with('error', 'Este cupón solo puede usarse en tu primera compra.');
        }

        // Verificar si ya se aplicó el cupón en esta sesión
        if (session('cupon_aplicado') === true) {
            return redirect()->back()->with('error', 'Ya aplicaste este cupón anteriormente.');
        }

        // Aplicar descuento y registrar el uso del cupón
        session()->put('descuento', 10); // 10% de descuento
        session()->put('cupon_aplicado', true);

        return back()->with('success', '¡Cupón aplicado correctamente!');
    }
}

<?php

namespace App\Http\Controllers\Productos;

use App\Models\Carrito;
use App\Models\CarritoDetalle;
use App\Models\Pedido;
use App\Models\PedidoDetalle;
use App\Models\ProductosTalla;
use App\Notifications\PedidoRealizado;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Validator;

// Controlador para gestionar los pagos de los usuarios
class PagoController extends Controller
{
    // Mostrar la página principal de pago
    public function index()
    {
        // Verificar que el usuario esté autenticado
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para acceder al pago.');
        }

        // Obtener el carrito del usuario autenticado
        $carrito = Auth::user()->carrito;

        // Comprobar que el carrito existe y no está vacío
        if (!$carrito || $carrito->carrito_detalles->isEmpty()) {
            return redirect()->route('productos.index')->with('error', 'Tu carrito está vacío');
        }

        // Pasar el carrito a la vista
        return view('pago.index', compact('carrito'));
    }

    // Confirmar el pago
    public function confirmar(Request $request)
    {
        // Verificar que el usuario esté autenticado
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para realizar una compra.');
        }

        // Validación de los datos recibidos
        $validator = Validator::make($request->all(), [
            'nombre_completo' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:15|regex:/^[679]\d{8}$/',
            'metodo_pago' => 'required|string|in:tarjeta,paypal,transferencia',
            'numero_cuenta' => 'nullable|string|max:20',
            'titular_cuenta' => 'nullable|string|max:255',
            'numero_tarjeta' => 'nullable|string|digits_between:13,19',
            'fecha_expiracion' => 'nullable|date|after:today',
            'cvv' => 'nullable|digits_between:3,4',
        ], [
            'nombre_completo.required' => 'El nombre completo es obligatorio.',
            'nombre_completo.string' => 'El nombre completo debe ser una cadena de texto válida.',
            'nombre_completo.max' => 'El nombre completo no puede tener más de 255 caracteres.',

            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debes proporcionar un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede tener más de 255 caracteres.',

            'direccion.required' => 'La dirección es obligatoria.',
            'direccion.string' => 'La dirección debe ser una cadena de texto válida.',
            'direccion.max' => 'La dirección no puede tener más de 255 caracteres.',

            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.regex' => 'El teléfono debe comenzar con 6, 7 o 9 y tener 9 dígitos.',
            'telefono.max' => 'El teléfono no puede tener más de 15 caracteres.',

            'metodo_pago.required' => 'El método de pago es obligatorio.',
            'metodo_pago.in' => 'El método de pago debe ser uno de los siguientes: tarjeta, paypal o transferencia.',

            'numero_cuenta.required' => 'El número de cuenta es obligatorio si seleccionas transferencia como método de pago.',
            'numero_cuenta.string' => 'El número de cuenta debe ser una cadena de texto.',
            'numero_cuenta.max' => 'El número de cuenta no puede tener más de 20 caracteres.',

            'numero_tarjeta.required' => 'El número de tarjeta es obligatorio si seleccionas tarjeta como método de pago.',
            'numero_tarjeta.string' => 'El número de tarjeta debe ser una cadena de texto.',
            'numero_tarjeta.digits_between' => 'El número de tarjeta debe tener entre 13 y 19 dígitos.',

            'fecha_expiracion.required' => 'La fecha de expiración es obligatoria.',
            'fecha_expiracion.date' => 'La fecha de expiración debe ser una fecha válida.',
            'fecha_expiracion.after' => 'La fecha de expiración debe ser una fecha futura.',

            'cvv.required' => 'El CVV es obligatorio.',
            'cvv.digits_between' => 'El CVV debe tener entre 3 y 4 dígitos.',
        ]);

        // Validaciones condicionales
        $validator->sometimes('numero_cuenta', 'required|string|max:20', function ($input) {
            return $input->metodo_pago === 'transferencia';
        });

        $validator->sometimes('numero_tarjeta', 'required|string|digits_between:13,19', function ($input) {
            return $input->metodo_pago === 'tarjeta';
        });

        $validator->sometimes('fecha_expiracion', 'required|date|after:today', function ($input) {
            return $input->metodo_pago === 'tarjeta';
        });

        $validator->sometimes('cvv', 'required|digits_between:3,4', function ($input) {
            return $input->metodo_pago === 'tarjeta';
        });

        // Si la validación falla, redirigir con los errores
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Crear un nuevo pedido
        $pedido = new Pedido();
        $pedido->usuario_id = Auth::id(); // Usamos el ID del usuario autenticado
        $pedido->fecha = now(); // Fecha actual
        $pedido->total = 0;
        $pedido->direccion_envio = $request->direccion;
        $pedido->estado = 'pendiente';
        $pedido->save();

        // Crear los detalles del pedido basados en el carrito o productos seleccionados
        $productosCarrito = $this->obtenerProductosCarrito(); // Método que obtiene los productos del carrito
        $precioTotal = 0;

        // Verificar si hay un descuento activo en la sesión
        $descuentoActivo = session()->get('descuento', 0); // Obtener el descuento desde la sesión, por defecto 0 si no existe

        foreach ($productosCarrito as $producto) {
            // Obtener el modelo ProductoTalla junto con el producto y sus descuentos
            $productoTalla = ProductosTalla::with('producto.descuentos_aplicados.descuento')
                ->find($producto->producto_talla_id);

            $productoBase = $productoTalla->producto;

            // Obtener el precio con descuento solo si hay descuentos activos
            $precioUnitario = $productoBase->precio_con_descuento;

            // Aplicar el descuento de la sesión al precio unitario
            if ($descuentoActivo > 0) {
                $precioUnitario *= (1 - $descuentoActivo / 100); // Reducir el precio según el descuento
            }

            $pedidoDetalle = new PedidoDetalle();
            $pedidoDetalle->pedido_id = $pedido->id;
            $pedidoDetalle->producto_talla_id = $producto->producto_talla_id;
            $pedidoDetalle->cantidad = $producto->cantidad;
            $pedidoDetalle->precio_unitario = $precioUnitario;
            $pedidoDetalle->iva = $producto->iva;
            $pedidoDetalle->precio_base = $producto->precio_base;
            $pedidoDetalle->precio_iva = $producto->precio_iva;
            $pedidoDetalle->precio_total = $precioUnitario * $producto->cantidad;
            $pedidoDetalle->save();

            $precioTotal += $pedidoDetalle->precio_total;
        }

        $pedido->total = $precioTotal;
        $pedido->save();

        // Vaciar el carrito del usuario
        $carrito = Carrito::where('usuario_id', Auth::id())->first();
        CarritoDetalle::where('carrito_id', $carrito->id)->delete();

        session()->forget('descuento'); // Borra el descuento almacenado
        session()->forget('cupón_aplicado'); // Borra la marca de que el cupón ha sido aplicado

        $user = Auth::user();
        $user->primera_compra = true;
        $user->save();

        // Notificar al usuario del pedido realizado
        Auth::user()->notify(new PedidoRealizado($pedido->id, $pedido->total));

        // Mostrar una notificación de éxito
        return redirect()->route('perfil.show')->with('success', 'Pago realizado con éxito');
    }

    // Obtener productos desde el carrito
    private function obtenerProductosCarrito()
    {
        // Obtener el carrito del usuario autenticado
        $carrito = Carrito::where('usuario_id', Auth::id())->first();

        // Si no hay carrito, regresamos un arreglo vacío
        if (!$carrito) {
            return [];
        }

        // Obtenemos los detalles del carrito con los productos y sus tallas
        return $carrito->carrito_detalles->map(function ($detalle) {
            // Obtener los productos relacionados con las tallas
            $productoTalla = $detalle->productos_talla;

            return (object) [
                'producto_talla_id' => $productoTalla->id,
                'cantidad' => $detalle->cantidad,
                'precio_unitario' => '',
                'iva' => $productoTalla->producto->iva,
                'precio_base' => $productoTalla->producto->precio_base,
                'precio_iva' => $productoTalla->producto->precio_iva,
                'precio_total' => ''
            ];
        });
    }
}

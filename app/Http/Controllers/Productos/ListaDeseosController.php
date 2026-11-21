<?php

namespace App\Http\Controllers\Productos;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

// Controlador para gestionar la lista de deseos de los usuarios
class ListaDeseosController extends Controller
{
    // Agregar productos a la lista de deseos
    public function agregar($productoId)
    {
        // Comprobar que el usuario está autenticado
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'Debes iniciar sesión para agregar productos a la lista de deseos.');
        }

        // Verificar si el producto ya está en la lista de deseos del usuario
        $existe = Auth::user()->lista_deseos()->where('producto_id', $productoId)->exists();

        if ($existe) {
            return redirect()->back()->with('info', 'El producto ya está en tu lista de deseos.');
        }

        // Añadir el producto a la lista de deseos del usuario
        Auth::user()->lista_deseos()->create([
            'producto_id' => $productoId,
        ]);

        // Redirigir de vuelta con mensaje de éxito
        return redirect()->back()->with('success', 'Producto añadido a la lista de deseos');
    }

    // Eliminar productos de la lista de deseos
    public function eliminar($id)
    {
        // Verificar que el usuario esté autenticado
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'Debes iniciar sesión para eliminar productos de la lista de deseos.');
        }

        // Buscar la entrada correspondiente en la lista de deseos del usuario
        $entrada = Auth::user()->lista_deseos()->find($id);

        // Si no se encuentra la entrada, informar al usuario
        if (!$entrada) {
            return redirect()->back()->with('error', 'El producto no está en tu lista de deseos.');
        }

        // Eliminar la entrada de la lista de deseos
        $entrada->delete();

        // Redirigir con mensaje de éxito
        return redirect()->back()->with('success', 'Producto eliminado de la lista de deseos');
    }

    // Ver la lista de deseos
    public function show()
    {
        // Verificar que el usuario esté autenticado
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para ver la lista de deseos.');
        }

        // Obtener la lista de deseos del usuario con detalles del producto
        $listaDeseos = Auth::user()->lista_deseos()->with('producto')->get();

        // Enviar los datos a la vista correspondiente
        return view('listaDeseos.show', compact('listaDeseos'));
    }
}

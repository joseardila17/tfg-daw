<?php

namespace App\Http\Controllers\Productos;

use App\Models\Producto;
use App\Models\Resena;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

// Controlador para gestionar las reseñas de los productos
class ResenaController extends Controller
{
    public function store(Request $request, Producto $producto)
    {
        // Validación para cliente autenticado
        $request->validate([
            'calificacion' => 'required|integer|min:1|max:5',
            'comentario' => 'required|string|max:1000',
        ], [
            'calificacion.required' => 'La calificación es obligatoria.',
            'calificacion.min' => 'La calificación mínima es 1 estrella.',
            'comentario.required' => 'El comentario es obligatorio.',
            'comentario.max' => 'El comentario no puede tener más de 1000 caracteres.',
        ]);

        $usuarioId = Auth::id();
        $productoId = $producto->id;

        // Verificar si ya existe reseña
        $resena = Resena::where('usuario_id', $usuarioId)
            ->where('producto_id', $productoId)
            ->first();

        if ($resena) {
            // Actualizar reseña
            $resena->update([
                'calificacion' => $request->calificacion,
                'comentario' => $request->comentario,
                'fecha' => now(),
            ]);
        } else {
            // Crear nueva reseña
            Resena::create([
                'usuario_id'   => $usuarioId,
                'producto_id'  => $productoId,
                'calificacion' => $request->calificacion,
                'comentario'   => $request->comentario,
                'fecha'        => now(),
            ]);
        }

        return back()->with('success', '¡Reseña publicada con éxito!');
    }

    public function destroy(Resena $resena)
    {
        // Solo permitir que el autor o un administrador eliminen la reseña
        if (!Auth::check() || (Auth::id() !== $resena->usuario_id)) {
            abort(403, 'No estás autorizado para eliminar esta reseña.');
        }

        $resena->delete();

        return back()->with('success', 'Reseña eliminada correctamente.');
    }

    public function index()
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $reseñasCrud = Resena::with(['producto', 'usuario'])->paginate(10);

        return view('reseñas.index', compact('reseñasCrud'));
    }

    public function show(Resena $reseña)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        return view('reseñas.show', compact('reseña'));
    }
}

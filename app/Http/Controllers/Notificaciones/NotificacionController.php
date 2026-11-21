<?php

namespace App\Http\Controllers\Notificaciones;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class NotificacionController extends Controller
{
    // public function index()
    // {
    //     return response()->json([
    //         'notificaciones' => Auth::user()->unreadNotifications,
    //         'count' => Auth::user()->unreadNotifications->count(),
    //     ]);
    // }

    // Método para leer una notificación
    public function marcarComoLeida($id)
    {
        // Verificar si estás autenticado
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'Debes iniciar sesión para hacer esto.');
        }

        // Obtener tu usuario autenticado
        $user = Auth::user();

        // Verificar si tienes notificaciones no leídas
        if ($user->unreadNotifications->isEmpty()) {
            return redirect()->back()->with('error', 'No tienes notificaciones sin leer.');
        }

        // Buscar la notificación no leída por ID
        $notificacion = $user->unreadNotifications->find($id);

        if ($notificacion) {
            // Marcar la notificación como leída
            $notificacion->markAsRead();
            return redirect()->back()->with('success', 'Has marcado la notificación como leída.');
        }

        // Si la notificación no existe o ya la has leído
        return redirect()->back()->with('error', 'No se encontró la notificación o ya la has leído.');
    }

    // Método para eliminar una notificación
    public function eliminar($id)
    {
        // Verificar si estás autenticado
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'Debes iniciar sesión para hacer esto.');
        }

        // Obtener tu usuario autenticado
        $user = Auth::user();

        // Verificar si tienes notificaciones
        if ($user->notifications->isEmpty()) {
            return redirect()->back()->with('error', 'No tienes notificaciones para eliminar.');
        }

        // Buscar la notificación por ID (puede estar leída o no)
        $notificacion = $user->notifications->find($id);

        if ($notificacion) {
            // Eliminar la notificación
            $notificacion->delete();
            return redirect()->back()->with('success', 'Has eliminado la notificación correctamente.');
        }

        // Si no se encontró la notificación
        return redirect()->back()->with('error', 'No se encontró la notificación o no se pudo eliminar.');
    }
}

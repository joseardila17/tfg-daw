<?php

namespace App\Http\Controllers\Registro;

use App\Notifications\UsuarioSuscrito;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class SuscribirseController extends Controller
{
    public function suscribirse(Request $request)
    {
        // Validación
        $request->validate([
            'emailSub' => 'required|email:rfc,dns|max:255',
        ], [
            'emailSub.required' => 'El correo electrónico es obligatorio.',
            'emailSub.email' => 'Debes proporcionar un correo electrónico válido.',
            'emailSub.max' => 'El correo electrónico no puede tener más de 255 caracteres.',
        ]);

        // Notificación
        (new \Illuminate\Notifications\AnonymousNotifiable)
            ->route('mail', $request->input('emailSub'))
            ->notify(new UsuarioSuscrito());

        // Agregar mensaje de éxito en la sesión
        return redirect('/')->with('success', '¡Te has suscrito con éxito! Revisa tu correo electrónico para más detalles.');
    }
}

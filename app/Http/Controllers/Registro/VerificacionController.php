<?php

namespace App\Http\Controllers\Registro;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\UsuarioRegistrado;
use Auth;

class VerificacionController extends Controller
{
    /**
     * Mostrar el formulario de verificación.
     *
     * @return \Illuminate\View\View
     */
    public function showVerificationForm(Request $request)
    {
        if (Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('home')->with('error', '¡Ya estás verificado!');
        }

        return view('login.verificar-codigo');
    }

    /**
     * Manejar la verificación del código.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verificar(Request $request)
    {
        if (Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('home')->with('error', '¡Ya estás verificado!');
        }

        // Validación del código con mensajes personalizados
        $request->validate([
            'codigo' => 'required|digits:6',
        ], [
            'codigo.required' => 'El campo código es obligatorio.',
            'codigo.digits' => 'El código debe contener exactamente 6 dígitos.',
        ]);

        // Obtener el correo electrónico de la sesión
        $email = session('email');
        $user = User::where('email', $email)->first();

        // Verificar si el usuario existe
        if (!$user) {
            return redirect()->route('login')->with('error', 'Usuario no encontrado.');
        }

        // Verificar si el usuario ya está verificado
        if ($user->email_verificado) {
            return redirect()->route('login')->with('success', 'Tu cuenta ya está verificada.');
        }

        // Verificar el código
        if ($user->codigo_verificacion == $request->codigo) {
            $user->email_verificado = true;
            $user->codigo_verificacion = null;
            $user->save();

            // Crearle un carrito cuando el usuario se verifique
            $user->carrito()->create();

            return redirect()->route('login')->with('success', '¡Cuenta verificada! Ya puedes iniciar sesión.');
        }

        // Si el código es incorrecto, redirigir de nuevo con un mensaje de error y conservar el input
        return redirect()->back()
            ->with('error', 'El código es incorrecto. Inténtalo de nuevo.')
            ->withInput();
    }

    /**
     * Manejar el reenvío del código de verificación.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reenviar(Request $request)
    {
        if (Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('home')->with('error', '¡Ya estás verificado!');
        }

        // Validación del correo electrónico
        $email = session('email');

        // Verificar si el correo electrónico está en la sesión
        if (!$email) {
            return redirect()->route('login')->with('error', 'Correo electrónico no encontrado.');
        }

        // Obtener el usuario por correo electrónico
        $user = User::where('email', $email)->first();

        // Verificar si el usuario existe
        if (!$user) {
            return redirect()->route('login')->with('error', 'Usuario no encontrado.');
        }

        // Verificar si el usuario ya está verificado
        if ($user->email_verificado) {
            return redirect()->route('login')->with('success', 'Tu cuenta ya está verificada.');
        }

        // Generar un nuevo código
        $codigo_verificacion = random_int(100000, 999999);
        $user->codigo_verificacion = $codigo_verificacion;
        $user->save();

        // Enviar notificación
        $user->notify(new UsuarioRegistrado($codigo_verificacion));

        // Redirigir al usuario con un mensaje de éxito
        return redirect()->route('verificar.codigo')->with('success', 'Nuevo código enviado a tu correo electrónico.');
    }
}

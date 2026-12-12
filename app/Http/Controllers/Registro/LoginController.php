<?php

namespace App\Http\Controllers\Registro;

use App\Notifications\UsuarioRegistrado;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Mostrar el formulario de inicio de sesión.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('home')->with('error', '¡Ya estás logueado!');
        }

        return view('login.login');
    }

    /**
     * Manejar la autenticación del usuario.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        if (Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('home')->with('error', '¡Ya estás logueado!');
        }

        // Validación
        $request->validate([
            // Al iniciar sesión basta con validar el formato: comprobar el DNS del dominio
            // obliga a tener internet y no aporta nada (el usuario ya existe en la base de datos).
            'email' => 'required|email:rfc|max:255',
            'password' => 'required',
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debes introducir un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede tener más de 255 caracteres.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        // Intentar autenticar
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ], $request->remember)) {
            // Verificar si el usuario está verificado
            $user = Auth::user();

            if (!$user->email_verificado) {
                Auth::logout();  // Cerrar sesión si no está verificado
                $user->notify(new UsuarioRegistrado($user->codigo_verificacion)); // Enviar notificación
                session(['email' => $user->email]);
                return redirect()->route('verificar.codigo')
                    ->with('error', 'Por favor, verifica tu correo electrónico para poder iniciar sesión.');
            }

            // Verificar si el usuario está activo
            if (!$user->activo) {
                Auth::logout();  // Cerrar sesión si no está activo
                return redirect()->route('login')
                    ->with('error', 'Tu cuenta está desactivada. Por favor, crea una cuenta nueva.');
            }

            // Redirigir al usuario a la página anterior si está verificado y activo
            return redirect()->route('home');
        }

        // Si la autenticación falla, mantener campos rellenados
        return redirect()->route('login')
            ->with('error', 'Email o contraseña incorrectos.')
            ->withInput();
    }

    /**
     * Cerrar sesión del usuario.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        if (!Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('home')->with('error', '¡No estás logueado!');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

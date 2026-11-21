<?php

namespace App\Http\Controllers\Registro;

use App\Models\User;
use App\Notifications\CustomResetPassword;
use App\Notifications\PasswordResetSuccess;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /**
     * Mostrar el formulario para solicitar un enlace de restablecimiento de contraseña.
     *
     * @return \Illuminate\View\View
     */
    public function showLinkRequestForm()
    {
        if (Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('home')->with('error', '¡Ya estás logueado! Si deseas cambiar tu contraseña, accede a tu perfil.');
        }

        return view('login.password.reset');
    }

    /**
     * Manejar la solicitud de restablecimiento de contraseña.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        if (Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('home')->with('error', '¡Ya estás logueado! Si deseas cambiar tu contraseña, accede a tu perfil.');
        }

        // Validación
        $request->validate([
            'email' => 'required|email:rfc,dns|max:255',
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debes proporcionar un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede tener más de 255 caracteres.',
        ]);

        // Enviar enlace de restablecimiento
        $response = Password::sendResetLink($request->only('email'), function ($user, $token) {
            $user->notify(new CustomResetPassword($token));
        });

        // Verificar si el enlace fue enviado correctamente
        if ($response == Password::RESET_LINK_SENT) {
            return back()->with('success', 'Hemos enviado un enlace de restablecimiento a tu correo.');
        }

        // Si hubo un error, redirigir de nuevo con un mensaje de error
        return back()->with('error', 'No podemos encontrar un usuario con ese correo.');
    }

    /**
     * Mostrar el formulario para cambiar la contraseña.
     *
     * @return \Illuminate\View\View
     */
    public function showResetForm($token)
    {
        if (Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('home')->with('error', '¡Ya estás logueado! Si deseas cambiar tu contraseña, accede a tu perfil.');
        }

        return view('login.password.new')->with(['token' => $token, 'email' => request('email')]);
    }

    /**
     * Manejar el restablecimiento de contraseña.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reset(Request $request)
    {
        if (Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('home')->with('error', '¡Ya estás logueado! Si deseas cambiar tu contraseña, accede a tu perfil.');
        }
        
        // Validación
        $request->validate(
            [
                'email' => 'required|email:rfc,dns|max:255',
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                    'max:255',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).+$/'
                ],
                'token' => 'required',
            ],
            [
                'email.required' => 'El correo electrónico es obligatorio.',
                'email.email' => 'Debes proporcionar un correo electrónico válido.',
                'email.max' => 'El correo electrónico no puede tener más de 255 caracteres.',

                'password.required' => 'La contraseña es obligatoria.',
                'password.string' => 'La contraseña debe ser una cadena de texto.',
                'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
                'password.confirmed' => 'Las contraseñas no coinciden.',
                'password.max' => 'La contraseña no puede superar los 255 caracteres.',
                'password.regex' => 'La contraseña debe tener al menos una letra mayúscula, una letra minúscula y un carácter especial.',

                'token.required' => 'El token es obligatorio.',
            ]
        );

        // Restablecer contraseña
        $response = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = bcrypt($password);
                $user->save();
            }
        );

        // Verificar si la contraseña fue restablecida correctamente
        if ($response == Password::PASSWORD_RESET) {
            // Enviar notificación de éxito
            $user = User::where('email', $request->email)->first();
            $user->notify(new PasswordResetSuccess());

            return redirect('/login')->with('success', 'Contraseña restablecida exitosamente.');
        }

        // Error en la contraseña
        return back()->with('error', 'Error al restablecer la contraseña. Revisa que la contraseña coincida y el correo electrónico sea reciente.');
    }
}

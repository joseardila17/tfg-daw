<?php

namespace App\Http\Controllers\Registro;

use App\Models\User;
use App\Notifications\UsuarioRegistrado;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    /**
     * Mostrar el formulario de registro.
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('home')->with('error', '¡Ya estás registrado!');
        }

        return view('login.register');
    }

    /**
     * Manejar el registro del usuario.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        if (Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('home')->with('error', '¡Ya estás registrado!');
        }

        $request->fecha_nacimiento = date('Y-m-d', strtotime($request->fecha_nacimiento));

        // Validación
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:150',
            'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
                Rule::unique('users', 'email')->where('activo', true),
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'max:255',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).+$/'
            ],
            'telefono' => [
                'required',
                'string',
                'max:15',
                'regex:/^[679]\d{8}$/',
            ],
            'direccion' => 'required|string',
            'fecha_nacimiento' => 'required|date|before_or_equal:today',
            'genero' => 'required|string|in:masculino,femenino,otro',
            'acepto_terminos' => 'required|accepted', // Validación para los términos y condiciones
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede tener más de 100 caracteres.',

            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.string' => 'Los apellidos deben ser una cadena de texto.',
            'apellidos.max' => 'Los apellidos no pueden tener más de 150 caracteres.',

            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debes proporcionar un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede tener más de 255 caracteres.',
            'email.unique' => 'Este correo electrónico ya está registrado.',

            'password.required' => 'La contraseña es obligatoria.',
            'password.string' => 'La contraseña debe ser una cadena de texto.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.max' => 'La contraseña no puede superar los 255 caracteres.',
            'password.regex' => 'La contraseña debe tener al menos una letra mayúscula, una letra minúscula y un carácter especial.',

            'telefono.required' => 'El número de teléfono es obligatorio.',
            'telefono.string' => 'El teléfono debe ser una cadena de texto.',
            'telefono.max' => 'El teléfono no puede tener más de 15 caracteres.',
            'telefono.regex' => 'El teléfono debe comenzar con 6, 7 o 9 y tener 9 dígitos.',

            'direccion.required' => 'La dirección es obligatoria.',
            'direccion.string' => 'La dirección debe ser una cadena de texto.',

            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date' => 'Debes proporcionar una fecha válida.',
            'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento debe ser anterior o igual a hoy.',

            'genero.required' => 'El género es obligatorio.',
            'genero.string' => 'El género debe ser una cadena de texto.',
            'genero.in' => 'El género seleccionado no es válido.',

            'acepto_terminos.required' => 'Debes aceptar los términos y condiciones.',
            'acepto_terminos.accepted' => 'Debes aceptar los términos y condiciones para continuar.',
        ]);

        // Generar código de verificación
        $codigo_verificacion = random_int(100000, 999999);

        // Crear el nuevo usuario
        $user = User::create([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'genero' => $request->genero,
            'email_verificado' => false,
            'codigo_verificacion' => $codigo_verificacion,
            'fecha_registro' => now(),
            'rol' => 'cliente',
            'primera_compra' => false,
            'activo' => true
        ]);

        // Enviar notificación
        $user->notify(new UsuarioRegistrado($codigo_verificacion));

        // Redirigir al usuario a la página de verificación
        session(['email' => $user->email]);
        return redirect()->route('verificar.codigo');
    }
}

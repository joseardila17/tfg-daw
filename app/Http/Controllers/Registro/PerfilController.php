<?php

namespace App\Http\Controllers\Registro;

use Hash;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Validator;

class PerfilController extends Controller
{
    /**
     * Mostrar el perfil del usuario.
     *
     * @return \Illuminate\View\View
     */
    public function showProfile()
    {
        if (!Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect('/')->with('error', 'Debes iniciar sesión para ver tu perfil.');
        }

        // Obtener el usuario autenticado
        $user = Auth::user();
        $pedidos = $user->pedidos;
        return view('perfil.show', compact('user', 'pedidos'))->with('isIndex', true);
    }

    /**
     * Mostrar el formulario de edición del perfil.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        if (!Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para editar tu perfil.');
        }

        $usuario = Auth::user();
        return view('perfil.edit', compact('usuario'));
    }

    public function update(Request $request)
    {
        if (!Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para editar tu perfil.');
        }

        $request->fecha_nacimiento = date('Y-m-d', strtotime($request->fecha_nacimiento));

        // Validación con mensajes personalizados usando el método validate
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:150',
            'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
                Rule::unique('users', 'email')
                    ->where('activo', true)
                    ->ignore(Auth::id()),
            ],
            'telefono' => [
                'required',
                'string',
                'max:15',
                'regex:/^[679]\d{8}$/',
            ],
            'direccion' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|date|before_or_equal:today',
            'genero' => 'required|string|in:masculino,femenino,otro',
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
            'email.unique' => 'Este correo electrónico ya está en uso por otro usuario activo.',

            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.string' => 'El teléfono debe ser una cadena de texto.',
            'telefono.max' => 'El teléfono no puede tener más de 15 caracteres.',
            'telefono.regex' => 'El teléfono debe comenzar con 6, 7, o 9 y debe tener 9 dígitos.',

            'direccion.required' => 'La dirección es obligatoria.',
            'direccion.string' => 'La dirección debe ser una cadena de texto.',
            'direccion.max' => 'La dirección no puede tener más de 255 caracteres.',

            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date' => 'Debes proporcionar una fecha válida.',
            'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento debe ser anterior o igual a hoy.',

            'genero.required' => 'El género es obligatorio.',
            'genero.string' => 'El género debe ser una cadena de texto.',
            'genero.in' => 'El género seleccionado no es válido. Debe ser masculino, femenino u otro.',
        ]);

        // Si la validación pasa, actualiza el usuario
        $user = Auth::user();
        $user->update($request->only('nombre', 'apellidos', 'email', 'telefono', 'direccion', 'fecha_nacimiento', 'genero'));

        return redirect()->route('perfil.show')->with('success', 'Perfil actualizado con éxito.');
    }

    /**
     * Mostrar el formulario para cambiar la contraseña.
     *
     * @return \Illuminate\View\View
     */
    public function changePasswordForm()
    {
        if (!Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para cambiar la contraseña desde tu perfil.');
        }

        return view('perfil.changePassword');
    }

    /**
     * Manejar el cambio de contraseña.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function changePassword(Request $request)
    {
        if (!Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para cambiar la contraseña desde tu perfil.');
        }

        // Validación
        $request->validate(
            [
                'current_password' => 'required',
                'password' => [
                    'required',
                    'min:8',
                    'max:255',
                    'confirmed',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).+$/'
                ],
            ],
            [
                'current_password.required' => 'La contraseña actual es obligatoria.',
                'password.required' => 'La nueva contraseña es obligatoria.',
                'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
                'password.max' => 'La nueva contraseña no puede superar los 255 caracteres.',
                'password.confirmed' => 'La confirmación de la contraseña no coincide.',
                'password.regex' => 'La contraseña debe tener al menos una letra mayúscula, una letra minúscula y un carácter especial.',
            ]
        );

        $user = Auth::user();

        // Validación adicional: que no sea igual a la actual
        if (Hash::check($request->password, $user->password)) {
            return back()->with('error', 'La nueva contraseña no puede ser igual a la actual.');
        }

        // Verificar la contraseña actual
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'La contraseña actual es incorrecta.');
        }

        // Actualizar la contraseña
        $user->password = Hash::make($request->password);
        $user->save();

        // Redirigir con éxito
        return redirect()->route('perfil.show')->with('success', 'Contraseña actualizada correctamente.');
    }

    /**
     * Eliminar la cuenta.
     *
     * @return \Illuminate\View\View
     */
    public function destroy()
    {
        if (!Auth::check()) {
            // Redirigir a la página de inicio con un mensaje de error
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para eliminar la cuenta.');
        }

        $user = Auth::user();

        if ($user->rol == 'administrador') {
            return redirect()->route('perfil.show')->with('error', 'Los administradores no pueden eliminar su cuenta.');
        }

        // Eliminar el carrito y sus detalles
        $user->carrito()->delete();

        // Eliminar la lista de deseos
        $user->lista_deseos()->delete();

        // Eliminar notificaciones
        $user->notifications()->delete();

        // Marcar usuario como inactivo
        $user->activo = false;
        $user->save();

        // Cerrar sesión
        Auth::logout();

        return redirect('/')->with('success', 'Tu cuenta ha sido eliminada con éxito. ¡Hasta pronto!.');
    }
}

<?php

namespace App\Http\Controllers\Usuarios;

use App\Models\Categoria;
use App\Models\Fabricante;
use App\Models\Producto;
use App\Models\ProductosTalla;
use App\Models\Subcategoria;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UsuariosController extends Controller
{
    public function indexCrud()
    {
        // Restringir acceso a usuarios no autenticados o que no sean administradores
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        $usuarios = User::paginate(10);
        return view('usuarios.indexCrud', compact('usuarios'))->with('isIndex', true);
    }

    public function create()
    {
        // Restringir acceso a usuarios no autenticados o que no sean administradores
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        return view('usuarios.nuevoCrud');
    }

    public function edit()
    {
        // Restringir acceso a usuarios no autenticados o que no sean administradores
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        $usuario = User::findOrFail(request()->id);

        if (!$usuario->activo) {
            return redirect()->back()->with('error', 'El usuario está inactivo.');
        }

        return view('usuarios.editCrud', compact('usuario'));
    }

    public function show($id)
    {
        // Restringir acceso a usuarios no autenticados o que no sean administradores
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        $usuario = User::findOrFail($id);

        if (!$usuario->activo) {
            return redirect()->back()->with('error', 'El usuario está inactivo.');
        }

        return view('usuarios.showCrud', compact('usuario'));
    }


    public function store(Request $request)
    {
        // Restringir acceso a usuarios no autenticados o que no sean administradores
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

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
            'rol' => 'required|string|in:cliente,administrador',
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

            'rol.required' => 'El rol es obligatorio.',
            'rol.string' => 'El rol debe ser una cadena de texto.',
            'rol.in' => 'El rol seleccionado no es válido.',

            'acepto_terminos.required' => 'Debes aceptar los términos y condiciones.',
            'acepto_terminos.accepted' => 'Debes aceptar los términos y condiciones para continuar.',
        ]);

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
            'email_verificado' => true,
            'codigo_verificacion' => null,
            'fecha_registro' => now(),
            'rol' => $request->rol,
            'primera_compra' => false,
            'activo' => true
        ]);

        // Crearle un carrito
        $user->carrito()->create();

        return redirect()->route('usuarios-crud.indexCrud')->with('success', 'Usuario creado correctamente.');
    }

    public function update(Request $request, $id)
    {
        // Restringir acceso a usuarios no autenticados o que no sean administradores
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        $request->fecha_nacimiento = date('Y-m-d', strtotime($request->fecha_nacimiento));

        $usuario = User::findOrFail($id);

        if (!$usuario->activo) {
            return redirect()->back()->with('error', 'El usuario está inactivo.');
        }

        // Validación
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:150',
            'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
                Rule::unique('users', 'email')->where('activo', true)->ignore($usuario->id),
            ],
            'password' => [
                'nullable', // Se puede dejar vacío si no se desea cambiar la contraseña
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
            'rol' => 'required|string|in:cliente,administrador',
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

            'rol.required' => 'El rol es obligatorio.',
            'rol.string' => 'El rol debe ser una cadena de texto.',
            'rol.in' => 'El rol seleccionado no es válido.',
        ]);

        // Actualizar usuario
        $usuario->update([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'email' => $request->email,
            'password' => $request->filled('password') ? Hash::make($request->password) : $usuario->password,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'genero' => $request->genero,
            'rol' => $request->rol
        ]);

        return redirect()->route('usuarios-crud.indexCrud')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy($id)
    {
        // Restringir acceso a usuarios no autenticados o que no sean administradores
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
        
        $user = User::findOrFail($id);

        if ($user->rol == 'administrador') {
            return redirect()->route('usuarios-crud.indexCrud')->with('error', 'Los administradores no pueden eliminar su cuenta.');
        }

        if (Auth::check() && Auth::user()->rol != 'administrador') {
            abort(403, 'No autorizado.');
        }

        if (!$user->activo) {
            return redirect()->back()->with('error', 'El usuario ya está inactivo.');
        }

        // Eliminar relaciones si existen
        $user->carrito()->delete();
        $user->lista_deseos()->delete();
        $user->notifications()->delete();

        $user->pedidos()->where('estado', '!=', 'entregado')->update(['estado' => 'cancelado']);

        // Marcar como inactivo
        $user->activo = false;
        $user->save();

        // Cerrar sesión si el usuario se elimina a sí mismo
        if (Auth::id() === $user->id) {
            Auth::logout();
            return redirect('/')->with('success', 'Tu cuenta ha sido eliminada con éxito. ¡Hasta pronto!');
        }

        return redirect()->route('usuarios-crud.indexCrud')->with('success', 'Usuario eliminado correctamente.');
    }
}

<?php

namespace App\Http\Controllers\Productos;

use App\Models\Fabricante;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

// Controlador para gestionar los fabricantes de los productos
class FabricantesController extends Controller
{
    // Mostrar listado paginado de fabricantes (solo administradores)
    public function index(Request $request)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Obtenemos la lista de fabricantes, paginados 10 por página
        $fabricantesPaginados = Fabricante::paginate(10);

        // Retornamos la vista con los fabricantes paginados
        return view('fabricantes.index', compact('fabricantesPaginados'));
    }

    // "Eliminar" fabricante: se marca como inactivo (soft delete lógico)
    public function destroy($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta acción.');
        }

        // Buscamos el fabricante por ID o lanzamos error 404 si no existe
        $fabricante = Fabricante::findOrFail($id);

        // Marcamos el fabricante como inactivo en lugar de eliminarlo físicamente
        $fabricante->activo = false;
        $fabricante->save();

        // Redirigimos a la lista de fabricantes con mensaje de éxito
        return redirect()->route('fabricantes.index')->with('success', 'Fabricante desactivado correctamente.');
    }

    // Reactivar fabricante desactivado
    public function activar($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta acción.');
        }

        // Buscamos el fabricante por ID o lanzamos error 404 si no existe
        $fabricante = Fabricante::findOrFail($id);

        // Marcamos el fabricante como activo
        $fabricante->activo = true;
        $fabricante->save();

        // Redirigimos a la lista de fabricantes con mensaje de éxito
        return redirect()->route('fabricantes.index')->with('success', 'Fabricante activado correctamente.');
    }

    // Mostrar detalles de un fabricante
    public function show($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Buscamos el fabricante por ID o lanzamos error 404 si no existe
        $fabricante = Fabricante::findOrFail($id);

        // Retornamos la vista con los datos del fabricante
        return view('fabricantes.show', compact('fabricante'));
    }

    // Mostrar formulario para editar fabricante
    public function edit($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Buscamos el fabricante por ID o lanzamos error 404 si no existe
        $fabricante = Fabricante::findOrFail($id);

        // Retornamos la vista para editar el fabricante
        return view('fabricantes.edit', compact('fabricante'));
    }

    // Actualizar datos de fabricante
    public function update(Request $request, $id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        // Buscamos el fabricante por ID o lanzamos error 404 si no existe
        $fabricante = Fabricante::findOrFail($id);

        // Validamos los datos recibidos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'logo.image' => 'El archivo debe ser una imagen.',
            'logo.mimes' => 'El logo debe ser un archivo de tipo: jpg, jpeg, png, gif.',
            'logo.max' => 'El logo no debe superar los 2MB.',
        ]);

        // Actualizamos el nombre del fabricante
        $fabricante->nombre = $request->nombre;

        // Si se sube un nuevo logo, eliminamos el anterior y guardamos el nuevo
        if ($request->hasFile('logo')) {
            if ($fabricante->logo && file_exists(public_path('images/fabricantes/' . $fabricante->logo))) {
                unlink(public_path('images/fabricantes/' . $fabricante->logo));
            }

            $logo = $request->file('logo');
            $nombreLogo = time() . '_' . $logo->getClientOriginalName();
            $logo->move(public_path('images/fabricantes'), $nombreLogo);
            $fabricante->logo = $nombreLogo;
        }

        // Guardamos los cambios en la base de datos
        $fabricante->save();

        // Redirigimos a la lista de fabricantes con mensaje de éxito
        return redirect()->route('fabricantes.index')->with('success', 'Fabricante actualizado correctamente.');
    }

    // Mostrar formulario para crear un nuevo fabricante
    public function create()
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Retornamos la vista para crear un nuevo fabricante
        return view('fabricantes.create');
    }

    // Guardar nuevo fabricante
    public function store(Request $request)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        // Validamos los datos enviados
        $request->validate([
            'nombre' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'logo.required' => 'El logo es obligatorio.',
            'logo.image' => 'El archivo debe ser una imagen.',
            'logo.mimes' => 'El logo debe ser un archivo de tipo: jpg, jpeg, png, gif.',
            'logo.max' => 'El logo no debe superar los 2MB.',
        ]);

        // Creamos una instancia nueva de Fabricante
        $fabricante = new Fabricante();
        $fabricante->nombre = $request->nombre;

        // Si se sube un logo, lo guardamos en la carpeta pública y asignamos el nombre al fabricante
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $nombreLogo = time() . '_' . $logo->getClientOriginalName();
            $logo->move(public_path('images/fabricantes'), $nombreLogo);
            $fabricante->logo = $nombreLogo;
        }

        // Por defecto, el fabricante queda activo
        $fabricante->activo = true;

        // Guardamos el fabricante en la base de datos
        $fabricante->save();

        // Redirigimos a la lista de fabricantes con mensaje de éxito
        return redirect()->route('fabricantes.index')->with('success', 'Fabricante creado correctamente.');
    }
}

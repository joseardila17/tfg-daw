<?php

namespace App\Http\Controllers\Productos;

use App\Models\Categoria;
use App\Models\Subcategoria;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

// Controlador para gestionar las categorías de los productos
class CategoriasController extends Controller
{
    // Muestra una lista paginada de categorías (solo para administradores)
    public function index(Request $request)
    {
        // Restringir acceso a usuarios no autenticados o que no sean administradores
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        // Obtener las categorías con sus subcategorías, paginadas
        $categoriasPaginadas = Categoria::with('subcategorias')->paginate(10);

        return view('categorias.index', compact('categoriasPaginadas'));
    }

    // Muestra los detalles de una categoría (solo para administradores)
    public function show($id)
    {
        // Restringir acceso a usuarios no autenticados o sin rol de administrador
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        // Buscar la categoría junto con sus subcategorías o lanzar error 404 si no existe
        $categoria = Categoria::with('subcategorias')->findOrFail($id);

        return view('categorias.show', compact('categoria'));
    }

    // Muestra el formulario para editar una categoría (solo para administradores)
    public function edit($id)
    {
        // Verificar que el usuario sea administrador y esté autenticado
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        // Obtener la categoría junto con sus subcategorías o lanzar 404 si no existe
        $categoria = Categoria::with('subcategorias')->findOrFail($id);

        // Obtener todas las subcategorías para selección en el formulario
        $subcategorias = Subcategoria::all();

        return view('categorias.edit', compact('categoria', 'subcategorias'));
    }

    // Actualiza una categoría y sus subcategorías (solo para administradores)
    public function update(Request $request, $id)
    {
        // Verificar permisos de administrador y autenticación
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        // Validar los datos enviados en la solicitud
        $request->validate([
            'nombre' => 'required|string|max:255',
            'subcategorias' => 'array',
            'subcategorias.*' => 'exists:subcategorias,id',
            'nuevas_subcategorias' => 'nullable|string',
        ], [
            'nombre.required' => 'El nombre de la categoría es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede exceder los 255 caracteres.',
            'subcategorias.array' => 'Las subcategorías deben ser un arreglo.',
            'subcategorias.*.exists' => 'Alguna de las subcategorías seleccionadas no existe.',
            'nuevas_subcategorias.string' => 'Las nuevas subcategorías deben ser texto.',
        ]);

        // Obtener subcategorías seleccionadas y procesar nuevas subcategorías ingresadas
        $subcategoriasSeleccionadas = $request->input('subcategorias', []);
        $nuevasSubcategorias = collect(explode(',', $request->input('nuevas_subcategorias') ?? ''))
            ->map(fn($nombre) => trim($nombre))
            ->filter()
            ->unique();

        // Validar que exista al menos una subcategoría seleccionada o nueva
        if (empty($subcategoriasSeleccionadas) && $nuevasSubcategorias->isEmpty()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['subcategorias' => 'Debes seleccionar o ingresar al menos una subcategoría.']);
        }

        // Buscar la categoría a actualizar o lanzar error 404 si no existe
        $categoria = Categoria::findOrFail($id);

        // Actualizar el nombre de la categoría
        $categoria->nombre = $request->input('nombre');
        $categoria->save();

        // Asociar las subcategorías existentes a la categoría actualizada
        if (!empty($subcategoriasSeleccionadas)) {
            Subcategoria::whereIn('id', $subcategoriasSeleccionadas)
                ->update(['categoria_padre_id' => $categoria->id]);
        }

        // Crear y asociar nuevas subcategorías
        if ($nuevasSubcategorias->isNotEmpty()) {
            foreach ($nuevasSubcategorias as $nombre) {
                Subcategoria::create([
                    'nombre' => $nombre,
                    'categoria_padre_id' => $categoria->id,
                ]);
            }
        }

        // Redirigir con mensaje de éxito
        return redirect()->route('categorias.index')->with('success', 'Categoría actualizada correctamente.');
    }

    // Desactiva una categoría sin eliminarla (solo para administradores)
    public function destroy($id)
    {
        // Verificar que el usuario esté autenticado y sea administrador
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Buscar la categoría o lanzar error 404 si no existe
        $categoria = Categoria::findOrFail($id);

        // Desactivar la categoría
        $categoria->activo = false;
        $categoria->save();

        // Redirigir con mensaje de éxito
        return redirect()->route('categorias.index')->with('success', 'Categoría desactivada correctamente.');
    }

    // Activa una categoría previamente desactivada (solo para administradores)
    public function activar($id)
    {
        // Verificar que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Buscar la categoría o lanzar error 404 si no se encuentra
        $categoria = Categoria::findOrFail($id);

        // Activar la categoría
        $categoria->activo = true;
        $categoria->save();

        // Redirigir a la lista de categorías con mensaje de éxito
        return redirect()->route('categorias.index')->with('success', 'Categoría activada correctamente.');
    }

    // Muestra el formulario para crear una nueva categoría (solo para administradores)
    public function create()
    {
        // Verificar que el usuario esté autenticado y sea administrador
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Obtener todas las subcategorías para mostrarlas en el formulario
        $subcategorias = Subcategoria::all();

        // Mostrar la vista con el formulario de creación
        return view('categorias.create', compact('subcategorias'));
    }

    // Almacena una nueva categoría y asocia subcategorías (solo para administradores)
    public function store(Request $request)
    {
        // Verificar que el usuario esté autenticado y sea administrador
        if (!Auth::check() || Auth::user()->rol !== 'administrador') {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        // Validar los datos recibidos
        $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre',
            'subcategorias' => 'array',
            'subcategorias.*' => 'exists:subcategorias,id',
            'nuevas_subcategorias' => 'nullable|string',
        ], [
            'nombre.required' => 'El nombre de la categoría es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.max' => 'El nombre no puede exceder los 255 caracteres.',
            'nombre.unique' => 'Ya existe una categoría con ese nombre.',
            'subcategorias.array' => 'Las subcategorías deben enviarse como un arreglo.',
            'subcategorias.*.exists' => 'Alguna de las subcategorías seleccionadas no es válida.',
            'nuevas_subcategorias.string' => 'Las nuevas subcategorías deben ser texto válido.',
        ]);

        // Crear la categoría con el nombre proporcionado
        $categoria = Categoria::create([
            'nombre' => $request->nombre,
        ]);

        // Asociar las subcategorías existentes seleccionadas a esta categoría
        if ($request->has('subcategorias')) {
            Subcategoria::whereIn('id', $request->subcategorias)
                ->update(['categoria_padre_id' => $categoria->id]);
        }

        // Procesar nuevas subcategorías ingresadas como texto separado por comas
        if (!empty($request->nuevas_subcategorias)) {
            $nuevas = array_filter(array_map('trim', explode(',', $request->nuevas_subcategorias)));

            foreach ($nuevas as $nombreSub) {
                Subcategoria::create([
                    'nombre' => $nombreSub,
                    'categoria_padre_id' => $categoria->id,
                ]);
            }
        }

        // Redirigir a la lista de categorías con mensaje de éxito
        return redirect()->route('categorias.index')
            ->with('success', 'Categoría creada correctamente.');
    }
}

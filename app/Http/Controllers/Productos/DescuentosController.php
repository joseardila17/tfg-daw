<?php

namespace App\Http\Controllers\Productos;

use App\Models\Descuento;
use App\Models\DescuentosAplicado;
use App\Models\Producto;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

// Controlador para gestionar los descuentos de los productos
class DescuentosController extends Controller
{
    // Método para listar los descuentos con paginación y relaciones, solo para administradores
    public function index(Request $request)
    {
        // Verificamos que el usuario esté autenticado y sea administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Obtenemos los descuentos junto con sus productos relacionados, paginados de 10 en 10
        $descuentos = Descuento::with('productos')->paginate(10);

        // Retornamos la vista 'descuentos.index' pasando los descuentos obtenidos
        return view('descuentos.index', compact('descuentos'));
    }

    // Método para mostrar detalle de un descuento con sus aplicaciones, solo para administradores
    public function show($id)
    {
        // Verificamos que el usuario esté autenticado y sea administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Obtenemos el descuento por su ID, cargando la relación 'descuentos_aplicados'
        $descuento = Descuento::with('descuentos_aplicados')->findOrFail($id);

        // Retornamos la vista 'descuentos.show' pasando el descuento encontrado
        return view('descuentos.show', compact('descuento'));
    }

    // Método para mostrar el formulario de edición de un descuento, solo para administradores
    public function edit($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Obtenemos el descuento según su ID, o lanzamos error si no existe
        $descuento = Descuento::findOrFail($id);

        // Obtenemos los productos que NO están relacionados en descuentos_aplicados
        $productos = Producto::with(['subcategoria', 'fabricante'])
            ->whereNotIn('id', function ($query) {
                $query->select('producto_id')->from('descuentos_aplicados');
            })
            ->get();

        // Retornamos la vista para editar, enviando descuento y lista de productos disponibles
        return view('descuentos.edit', compact('descuento', 'productos'));
    }

    // Método para eliminar la asociación de un producto a un descuento
    public function quitarProducto($descuentoId, $productoId)
    {
        // Comprobamos que el usuario esté autenticado y sea administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta acción.');
        }

        // Buscamos el descuento por ID, o lanzamos error si no existe
        $descuento = Descuento::findOrFail($descuentoId);

        // Removemos la relación entre el descuento y el producto indicado
        $descuento->productos()->detach($productoId);

        // Volvemos a la página anterior con mensaje de éxito
        return back()->with('success', 'Producto eliminado del descuento.');
    }

    // Método para actualizar los datos de un descuento, validando y agregando producto si se indica
    public function update(Request $request, $id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Validamos los datos recibidos del formulario
        $request->validate([
            'valor' => 'required|numeric|min:1|max:100',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'nuevo_producto_id' => 'nullable|exists:productos,id',
        ], [
            'valor.required' => 'El valor del descuento es obligatorio.',
            'valor.numeric' => 'El valor debe ser un número.',
            'valor.min' => 'El valor debe ser al menos 1.',
            'valor.max' => 'El valor no puede ser mayor que 100.',
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',
            'fecha_fin.required' => 'La fecha de fin es obligatoria.',
            'fecha_fin.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la fecha de inicio.',
            'nuevo_producto_id.exists' => 'El producto seleccionado no existe.',
        ]);

        // Buscamos el descuento a actualizar, o lanzamos error si no existe
        $descuento = Descuento::findOrFail($id);

        // Actualizamos los campos del descuento con los datos recibidos
        $descuento->valor = $request->input('valor');
        $descuento->fecha_inicio = $request->input('fecha_inicio');
        $descuento->fecha_fin = $request->input('fecha_fin');
        $descuento->save();

        $nuevoProductoId = $request->input('nuevo_producto_id');

        if ($nuevoProductoId) {
            // Verificamos si el producto ya tiene otro descuento aplicado (excluyendo este descuento)
            $descuentoAplicado = DescuentosAplicado::where('descuento_id', $descuento->id)->first();

            $existe = DescuentosAplicado::where('producto_id', $nuevoProductoId)
                ->where('id', '!=', $descuentoAplicado?->id)
                ->exists();

            if ($existe) {
                // Obtenemos el producto para mostrar un mensaje específico
                $producto = Producto::find($nuevoProductoId);
                return redirect()->back()->withErrors([
                    'nuevo_producto_id' => "El producto '{$producto->nombre}' ya tiene otro descuento aplicado.",
                ])->withInput();
            }

            // Actualizamos o creamos el registro en la tabla intermedia descuentos_aplicados
            if ($descuentoAplicado) {
                $descuentoAplicado->producto_id = $nuevoProductoId;
                $descuentoAplicado->save();
            } else {
                DescuentosAplicado::create([
                    'descuento_id' => $descuento->id,
                    'producto_id' => $nuevoProductoId,
                ]);
            }

            // Marcamos el producto como en oferta
            Producto::where('id', $nuevoProductoId)->update(['en_oferta' => true]);
        }

        // Redirigimos a la lista de descuentos con mensaje de éxito
        return redirect()->route('descuentos.index')->with('success', 'Descuento actualizado correctamente.');
    }

    // Método para eliminar un descuento junto con sus descuentos aplicados relacionados
    public function destroy($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta acción.');
        }

        // Buscamos el descuento por ID o lanzamos error 404 si no existe
        $descuento = Descuento::findOrFail($id);

        // Eliminamos todas las relaciones de descuentos aplicados vinculadas a este descuento
        $descuento->descuentos_aplicados()->delete();

        // Eliminamos el descuento
        $descuento->delete();

        // Redirigimos a la lista de descuentos con mensaje de confirmación
        return redirect()->route('descuentos.index')->with('success', 'Descuento eliminado correctamente.');
    }

    // Método para mostrar el formulario para crear un nuevo descuento
    public function create()
    {
        // Verificamos que el usuario esté autenticado y sea administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Obtenemos los productos que no están marcados como en oferta
        $productos = Producto::with('subcategoria', 'fabricante')
            ->where('en_oferta', false)
            ->get();

        // Retornamos la vista para crear descuentos, enviando la lista de productos disponibles
        return view('descuentos.create', compact('productos'));
    }

    // Método para guardar un nuevo descuento y asociar un producto
    public function store(Request $request)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        // Validamos los datos recibidos del formulario
        $request->validate([
            'valor' => 'required|numeric|min:1|max:100',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'nuevo_producto_id' => 'required|exists:productos,id',
        ], [
            'valor.required' => 'El valor del descuento es obligatorio.',
            'valor.numeric' => 'El valor debe ser un número.',
            'valor.min' => 'El valor debe ser al menos 1.',
            'valor.max' => 'El valor no puede ser mayor que 100.',
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',
            'fecha_fin.required' => 'La fecha de fin es obligatoria.',
            'fecha_fin.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la fecha de inicio.',
            'nuevo_producto_id.required' => 'Debes seleccionar al menos un producto.',
            'nuevo_producto_id.exists' => 'El producto seleccionado no existe.',
        ]);

        $productoId = $request->input('nuevo_producto_id');

        // Verificamos si el producto ya tiene un descuento asignado
        $yaTieneDescuento = DescuentosAplicado::where('producto_id', $productoId)->exists();

        if ($yaTieneDescuento) {
            // Obtenemos el producto para mostrar un mensaje específico
            $producto = Producto::find($productoId);
            return redirect()->back()->withErrors([
                'nuevo_producto_id' => "El producto '{$producto->nombre}' ya tiene un descuento aplicado.",
            ])->withInput();
        }

        // Creamos el nuevo descuento con los datos validados
        $descuento = Descuento::create([
            'valor' => $request->input('valor'),
            'fecha_inicio' => $request->input('fecha_inicio'),
            'fecha_fin' => $request->input('fecha_fin'),
        ]);

        // Asociamos el producto con el descuento creado en la tabla intermedia
        DescuentosAplicado::create([
            'descuento_id' => $descuento->id,
            'producto_id' => $productoId,
        ]);

        // Marcamos el producto como en oferta
        Producto::where('id', $productoId)->update(['en_oferta' => true]);

        // Redirigimos a la lista de descuentos con mensaje de éxito
        return redirect()->route('descuentos.index')->with('success', 'Descuento creado correctamente.');
    }
}

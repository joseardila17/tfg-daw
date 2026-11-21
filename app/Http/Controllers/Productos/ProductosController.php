<?php

namespace App\Http\Controllers\Productos;

use App\Models\Categoria;
use App\Models\Fabricante;
use App\Models\Producto;
use App\Models\ProductosTalla;
use App\Models\Subcategoria;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;

// Controlador para gestionar los productos de la página
class ProductosController extends Controller
{
    public function buscar(Request $request)
    {
        $termino = $request->input('q');
        $palabras = preg_split('/\s+/', $termino);

        $resultados = \App\Models\Producto::with(['fabricante', 'productos_tallas', 'descuentos_aplicados.descuento'])
            ->where('activo', true)
            ->where(function ($query) use ($palabras) {
                foreach ($palabras as $palabra) {
                    $query->where(function ($q) use ($palabra) {
                        $q->where('nombre', 'LIKE', '%' . $palabra . '%')
                            ->orWhereHas('fabricante', function ($q2) use ($palabra) {
                                $q2->where('nombre', 'LIKE', '%' . $palabra . '%');
                            });
                    });
                }
            })
            ->get()
            ->map(function ($producto) {
                $stockTotal = $producto->productos_tallas->sum('stock');

                return [
                    'producto_id' => $producto->id,
                    'producto_nombre' => $producto->nombre,
                    'fabricante_nombre' => $producto->fabricante->nombre,
                    'imagen' => $producto->imagen,
                    'stock_total' => $stockTotal,
                    'precio_total' => $producto->precio_total,
                    'precio_con_descuento' => $producto->precio_con_descuento,
                ];
            });

        return response()->json($resultados);
    }

    public function show($id)
    {
        $producto = Producto::with(['resenas.usuario', 'fabricante', 'subcategoria.categoria', 'productos_tallas'])
            ->findOrFail($id);

        $resenas = $producto->resenas()
            ->with('usuario')
            ->orderByDesc('fecha')
            ->paginate(5);

        // Luego, obtén relacionados con ese producto ya definido:
        $relacionados = Producto::where('categoria_id', $producto->categoria_id)
            ->where('id', '!=', $producto->id)
            ->where('activo', 1)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('productos.show', compact('producto', 'resenas', 'relacionados'));
    }

    // public function mostrar($id, Request $request)
    // {
    //     $producto = Producto::with('productos_tallas')->findOrFail($id);
    //     $tallaSeleccionada = $request->input('talla');

    //     // Si la talla está disponible en la selección, obtenemos el stock para esa talla
    //     if ($tallaSeleccionada) {
    //         $stockPorTalla = $producto->productos_tallas->pluck('stock', 'talla');
    //         $stock = $stockPorTalla[$tallaSeleccionada] ?? 0; // Obtén el stock para la talla seleccionada
    //     } else {
    //         // Si no se seleccionó talla, mostramos el stock de la primera talla
    //         $stock = $producto->productos_tallas->first()->stock ?? 0;
    //     }

    //     // Pasar el stock y el producto a la vista
    //     return view('productos.show', compact('producto', 'stock', 'tallaSeleccionada'));
    // }

    public function index(Request $request)
    {
        // Construir la consulta base
        $productos = Producto::query();

        // Filtro por categoría (filtrar productos por la categoría de su subcategoría)
        if ($request->has('categoria') && $request->categoria != '') {
            // Obtener ids de subcategorías que pertenecen a la categoría seleccionada
            $subcategoriasIds = Subcategoria::where('categoria_padre_id', $request->categoria)->pluck('id');

            // Filtrar productos que tengan el 'categoria_id' que en realidad es subcategoria_id
            $productos->whereIn('categoria_id', $subcategoriasIds);
        }

        // Filtro por subcategoría
        if ($request->has('subcategoria') && $request->subcategoria != '') {
            $productos->where('categoria_id', $request->subcategoria);
        }

        // Filtro por precio mínimo y máximo
        if ($request->has('precio_min') && $request->precio_min != '') {
            $productos->where('precio_total', '>=', $request->precio_min);
        }
        if ($request->has('precio_max') && $request->precio_max != '') {
            $productos->where('precio_total', '<=', $request->precio_max);
        }

        // Filtro por orden (precio ascendente/descendente)
        if (in_array($request->orden, ['asc', 'desc'])) {
            $productos->orderBy('precio_total', $request->orden);
        }

        // Filtro por fabricante
        if ($request->has('fabricante') && $request->fabricante != '') {
            $productos->where('fabricante_id', $request->fabricante);
        }

        // Filtro por talla
        if ($request->has('talla') && $request->talla != '') {
            $productos->whereHas('productos_tallas', function ($query) use ($request) {
                $query->where('talla', $request->talla);
            });
        }

        // Filtro por oferta (en descuento)
        if ($request->has('en_oferta')) {
            $enOferta = $request->en_oferta;

            if ($enOferta == '1' || $enOferta == '0') {
                $productos->where('en_oferta', $enOferta);
            }
        }

        // Obtener los productos con los filtros aplicados
        $productos = $productos->paginate(8);

        // Obtener todas las categorías, subcategorías y fabricantes para mostrarlas en los filtros
        $categorias = Categoria::all();
        $subcategorias = Subcategoria::all();
        $fabricantes = Fabricante::all();
        $tallas = ProductosTalla::distinct()->pluck('talla');

        // Retornar la vista con los productos filtrados
        return view('productos.index', compact('productos', 'categorias', 'subcategorias', 'fabricantes', 'tallas'))->with('isIndex', true);
    }

    public function indexCrud(Request $request)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $productos = Producto::with(['subcategoria', 'fabricante', 'productos_tallas'])->paginate(10);

        // Retornar la vista con los productos filtrados
        return view('productos.indexCrud', compact('productos'));
    }

    public function showCrud(Producto $producto)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $producto->load(['subcategoria', 'fabricante', 'productos_tallas']);

        return view('productos.showCrud', compact('producto'));
    }

    public function editCrud(Producto $producto)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        if (!$producto->activo) {
            return redirect()->back()->with('error', 'El producto está inactivo.');
        }

        $fabricantes = Fabricante::all();
        $categorias = Categoria::all();
        $subcategorias = Subcategoria::all();

        return view('productos.editCrud', compact('producto', 'fabricantes', 'categorias', 'subcategorias'));
    }

    public function updateCrud(Request $request, $id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $producto = Producto::findOrFail($id);

        if (!$producto->activo) {
            return redirect()->back()->with('error', 'El producto está inactivo.');
        }

        // Validar datos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'subcategoria_id' => 'required|exists:subcategorias,id',
            'fabricante_id' => 'required|exists:fabricantes,id',
            'iva' => 'required|numeric|min:0|max:100',
            'precio_base' => 'required|numeric|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:255',
        ], [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto válida.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',

            'descripcion.required' => 'La descripción del producto es obligatoria.',
            'descripcion.string' => 'La descripción debe ser una cadena de texto válida.',

            'subcategoria_id.required' => 'La subcategoría es obligatoria.',
            'subcategoria_id.exists' => 'La subcategoría seleccionada no existe.',

            'fabricante_id.required' => 'El fabricante es obligatorio.',
            'fabricante_id.exists' => 'El fabricante seleccionado no existe.',

            'iva.required' => 'El IVA es obligatorio.',
            'iva.numeric' => 'El IVA debe ser un valor numérico.',
            'iva.min' => 'El IVA no puede ser negativo.',
            'iva.max' => 'El IVA no puede superar el 100%.',

            'precio_base.required' => 'El precio base es obligatorio.',
            'precio_base.numeric' => 'El precio base debe ser un valor numérico.',
            'precio_base.min' => 'El precio base no puede ser negativo.',

            'imagen.image' => 'El archivo debe ser una imagen válida.',
            'imagen.mimes' => 'La imagen debe estar en uno de los siguientes formatos: jpeg, png, jpg, gif, svg o webp.',
            'imagen.max' => 'El tamaño de la imagen no puede superar los 255 KB.',
        ]);

        if ($request->hasFile('imagen')) {
            // Obtener la imagen subida
            $imagen = $request->file('imagen');
            // Generar un nombre único para la imagen usando la fecha y el nombre original
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();

            // Mover la imagen a la carpeta de productos
            $imagen->move(public_path('images/productos'), $nombreImagen);

            // Eliminar la imagen anterior si no es la imagen por defecto
            if ($producto->imagen && $producto->imagen !== 'producto_por_defecto.png') {
                $imagenAnteriorPath = public_path('images/productos/' . $producto->imagen);
                if (file_exists($imagenAnteriorPath)) {
                    unlink($imagenAnteriorPath); // Eliminar la imagen anterior
                }
            }

            // Actualizar el nombre de la imagen en el producto
            $producto->imagen = $nombreImagen;
        } else {
            // Si no se ha cargado una nueva imagen, se deja la que ya tenía
            // Si el producto no tiene imagen, se le asigna la imagen por defecto
            if (!$producto->imagen) {
                $producto->imagen = 'producto_por_defecto.png';
            }
        }

        $producto->nombre = $request->nombre;
        $producto->descripcion = $request->descripcion;
        $producto->fabricante_id = $request->fabricante_id;
        $producto->categoria_id = $request->subcategoria_id;
        $producto->iva = $request->iva;
        $producto->precio_base = $request->precio_base;
        $producto->precio_iva = $producto->precio_base * ($producto->iva / 100);
        $producto->precio_total = $producto->precio_base + $producto->precio_iva;
        $producto->save();

        return redirect()->route('productos.indexCrud')->with('success', 'Producto actualizado correctamente.');
    }

    public function actualizarTallas(Request $request, $id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $producto = Producto::findOrFail($id);

        if (!$producto->activo) {
            return redirect()->back()->with('error', 'El producto está inactivo.');
        }

        // Validar datos
        $request->validate([
            'tallas' => 'required|array',
            'tallas.*.talla' => [
                'required',
                'string',
                'max:10',
                function ($attribute, $value, $fail) use ($producto) {
                    $tallasDisponibles = $producto->productos_tallas->pluck('talla')->toArray();
                    if (!in_array($value, $tallasDisponibles)) {
                        $fail("La talla '$value' no está disponible para este producto.");
                    }
                },
            ],
            'tallas.*.stock' => 'required|integer|min:0',
        ], [
            'tallas.*.talla.required' => 'La talla es obligatoria.',
            'tallas.*.talla.string' => 'La talla debe ser una cadena de texto válida.',
            'tallas.*.talla.max' => 'La talla no puede superar los 10 caracteres.',
            'tallas.*.stock.required' => 'El stock es obligatorio.',
            'tallas.*.stock.integer' => 'El stock debe ser un número entero.',
            'tallas.*.stock.min' => 'El stock no puede ser negativo.',
        ]);

        // Actualizar cada talla
        foreach ($request->tallas as $tallaData) {
            $productoTalla = $producto->productos_tallas()
                ->where('talla', $tallaData['talla'])
                ->first();

            if ($productoTalla) {
                $productoTalla->stock = $tallaData['stock'];
                $productoTalla->save();
            }
        }

        return redirect()->route('productos.indexCrud')->with('success', 'Tallas actualizadas correctamente.');
    }

    public function destroyCrud($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $producto = Producto::findOrFail($id);

        if (!$producto->activo) {
            return redirect()->back()->with('error', 'El producto ya está inactivo.');
        }

        // Marcar como inactivo
        $producto->activo = false;
        $producto->save();

        return redirect()->route('productos.indexCrud')->with('success', 'Producto eliminado correctamente.');
    }

    public function activar(Producto $producto)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $producto->activo = true;
        $producto->save();

        return redirect()->back()->with('success', 'Producto activado correctamente.');
    }

    public function create()
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $fabricantes = Fabricante::all();
        $subcategorias = Subcategoria::all();

        return view('productos.create', compact('fabricantes', 'subcategorias'));
    }

    public function storeCrud(Request $request)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Validar datos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'subcategoria_id' => 'required|exists:subcategorias,id',
            'fabricante_id' => 'required|exists:fabricantes,id',
            'iva' => 'required|numeric|min:0|max:100',
            'precio_base' => 'required|numeric|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:255',
            'tallas' => 'required|array|min:1',
            'tallas.*.talla' => [
                'required',
                'string',
                'max:10',
                Rule::in(array_merge(
                    ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'único'],
                    array_map('strval', range(28, 48))
                )),
            ],
            'tallas.*.stock' => 'required|integer|min:0',
        ], [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto válida.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',

            'descripcion.required' => 'La descripción del producto es obligatoria.',
            'descripcion.string' => 'La descripción debe ser una cadena de texto válida.',

            'subcategoria_id.required' => 'La subcategoría es obligatoria.',
            'subcategoria_id.exists' => 'La subcategoría seleccionada no existe.',

            'fabricante_id.required' => 'El fabricante es obligatorio.',
            'fabricante_id.exists' => 'El fabricante seleccionado no existe.',

            'iva.required' => 'El IVA es obligatorio.',
            'iva.numeric' => 'El IVA debe ser un valor numérico.',
            'iva.min' => 'El IVA no puede ser negativo.',
            'iva.max' => 'El IVA no puede superar el 100%.',

            'precio_base.required' => 'El precio base es obligatorio.',
            'precio_base.numeric' => 'El precio base debe ser un valor numérico.',
            'precio_base.min' => 'El precio base no puede ser negativo.',

            'imagen.image' => 'El archivo debe ser una imagen válida.',
            'imagen.mimes' => 'La imagen debe estar en uno de los siguientes formatos: jpeg, png, jpg, gif, svg o webp.',
            'imagen.max' => 'El tamaño de la imagen no puede superar los 255 KB.',

            'tallas.required' => 'Debes añadir al menos una talla.',
            'tallas.array' => 'El formato de tallas no es válido.',
            'tallas.*.talla.required' => 'La talla es obligatoria.',
            'tallas.*.talla.string' => 'La talla debe ser un texto válido.',
            'tallas.*.talla.max' => 'La talla no puede tener más de 10 caracteres.',
            'tallas.*.talla.in' => 'La talla seleccionada no es válida. Debe ser una talla estándar o un número entre 28 y 48.',
            'tallas.*.stock.required' => 'El stock es obligatorio.',
            'tallas.*.stock.integer' => 'El stock debe ser un número entero.',
            'tallas.*.stock.min' => 'El stock no puede ser negativo.',
        ]);

        $producto = new Producto();

        // Subir imagen si existe, si no, asignar imagen por defecto
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $imagen->move(public_path('images/productos'), $nombreImagen);
            $producto->imagen = $nombreImagen;
        } else {
            // Si no se sube imagen, usar imagen por defecto
            $producto->imagen = 'producto_por_defecto.png';
        }

        // Guardar campos del producto
        $producto->nombre = $request->nombre;
        $producto->descripcion = $request->descripcion;
        $producto->fabricante_id = $request->fabricante_id;
        $producto->categoria_id = $request->subcategoria_id;

        $producto->iva = $request->iva;
        $producto->precio_base = $request->precio_base;
        $producto->precio_iva = $producto->precio_base * ($producto->iva / 100);
        $producto->precio_total = $producto->precio_base + $producto->precio_iva;

        $producto->activo = true;

        $producto->save();

        // Insertar tallas con stock
        foreach ($request->tallas as $tallaData) {
            $producto->productos_tallas()->create([
                'talla' => $tallaData['talla'],
                'stock' => $tallaData['stock'],
            ]);
        }

        return redirect()->route('productos.indexCrud')->with('success', 'Producto creado correctamente.');
    }

    public function createTalla()
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $productos = Producto::with(['subcategoria', 'fabricante'])->get();

        return view('productos.createTalla', compact('productos'));
    }

    public function storeTallaCrud(Request $request)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tallas' => 'required|array|min:1',
            'tallas.*.talla' => [
                'required',
                'string',
                'max:10',
                Rule::in(array_merge(
                    ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'único'],
                    array_map('strval', range(28, 48))
                )),
            ],
            'tallas.*.stock' => 'required|integer|min:0',
        ], [
            'producto_id.required' => 'El producto es obligatorio.',
            'producto_id.exists' => 'El producto seleccionado no existe.',
            'tallas.required' => 'Debes añadir al menos una talla.',
            'tallas.array' => 'El formato de tallas no es válido.',
            'tallas.*.talla.required' => 'La talla es obligatoria.',
            'tallas.*.talla.string' => 'La talla debe ser un texto válido.',
            'tallas.*.talla.max' => 'La talla no puede tener más de 10 caracteres.',
            'tallas.*.talla.in' => 'La talla seleccionada no es válida.',
            'tallas.*.stock.required' => 'El stock es obligatorio.',
            'tallas.*.stock.integer' => 'El stock debe ser un número entero.',
            'tallas.*.stock.min' => 'El stock no puede ser negativo.',
        ]);

        $producto = Producto::findOrFail($request->producto_id);

        foreach ($request->tallas as $tallaData) {
            $tallaExistente = $producto->productos_tallas()
                ->where('talla', $tallaData['talla'])
                ->first();

            if ($tallaExistente) {
                // Si existe, actualizamos el stock
                $tallaExistente->stock += $tallaData['stock'];
                $tallaExistente->save();
            } else {
                // Si no existe, la creamos
                $producto->productos_tallas()->create([
                    'talla' => $tallaData['talla'],
                    'stock' => $tallaData['stock'],
                    'iva' => $producto->iva,
                    'precio_base' => $producto->precio_base,
                    'precio_iva' => $producto->precio_iva,
                    'precio_total' => $producto->precio_total,
                ]);
            }
        }

        return redirect()->route('productos.indexCrud')->with('success', 'Tallas actualizadas correctamente.');
    }
}

<?php

namespace App\Http\Controllers\Productos;

use App\Models\CompraDetalle;
use App\Models\CompraProveedor;
use App\Models\ProductosTalla;
use App\Models\Proveedor;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

// Controlador para gestionar los proveedores de los productos
class ProveedoresController extends Controller
{
    public function index()
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Paginamos para que sea más cómodo navegar
        $proveedores = Proveedor::orderBy('nombre')->paginate(10);

        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        return view('proveedores.create');
    }

    public function store(Request $request)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Validación
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'contacto' => 'required|string|max:255',
        ], [
            'nombre.required' => 'El nombre del proveedor es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'contacto.required' => 'El campo de contacto es obligatorio.',
            'contacto.string' => 'El contacto debe ser un texto válido.',
            'contacto.max' => 'El contacto no puede tener más de 255 caracteres.',
        ]);

        // Crear y guardar proveedor
        $proveedor = new Proveedor;
        $proveedor->nombre = $validated['nombre'];
        $proveedor->contacto = $validated['contacto'];
        $proveedor->save();

        // Redirigir con mensaje de éxito
        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor creado correctamente.');
    }

    public function activar(Proveedor $proveedor)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $proveedor->activo = true;
        $proveedor->save();

        return redirect()->back()->with('success', 'Proveedor activado correctamente.');
    }

    public function destroy($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $proveedor = Proveedor::findOrFail($id);
        $proveedor->activo = false;
        $proveedor->save();

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor desactivado correctamente.');
    }

    public function createCompra()
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Obtener todos los proveedores activos
        $proveedores = Proveedor::where('activo', true)->orderBy('nombre')->get();

        // Obtener todos los productos activos
        $productosTalla = ProductosTalla::with('producto')
            ->whereHas('producto', function ($query) {
                $query->where('activo', true);
            })
            ->orderBy('producto_id')
            ->get();

        return view('proveedores.createCompra', compact('proveedores', 'productosTalla'));
    }

    public function storeCompra(Request $request)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $request->validate([
            'productos' => 'required|array|min:1',
            'productos.*.producto_talla_id' => 'required|exists:productos_tallas,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio_unitario' => 'required|numeric|min:0',
        ], [
            'productos.required' => 'Debe seleccionar al menos un producto.',
            'productos.*.producto_talla_id.required' => 'Debe seleccionar un producto.',
            'productos.*.producto_talla_id.exists' => 'Algún producto seleccionado no existe.',
            'productos.*.cantidad.required' => 'Debe ingresar la cantidad de cada producto.',
            'productos.*.cantidad.integer' => 'La cantidad debe ser un número entero.',
            'productos.*.cantidad.min' => 'La cantidad debe ser al menos 1.',
            'productos.*.precio_unitario.required' => 'Debe ingresar el precio unitario de cada producto.',
            'productos.*.precio_unitario.numeric' => 'El precio unitario debe ser un número.',
            'productos.*.precio_unitario.min' => 'El precio unitario no puede ser negativo.',
        ]);

        // Iniciar total
        $totalCompra = 0;

        // Crear la compra sin total aún
        $compra = CompraProveedor::create([
            'proveedor_id' => $request->proveedor_id,
            'fecha' => now(),
            'total' => 0, // temporal
        ]);

        // Procesar los detalles
        foreach ($request->productos as $detalle) {
            $productoTallaId = $detalle['producto_talla_id'];
            $cantidad = $detalle['cantidad'];
            $precioUnitario = $detalle['precio_unitario'];

            $precioBase = $precioUnitario * $cantidad;
            $precioIVA = $precioBase * (21 / 100);
            $precioTotal = $precioBase + $precioIVA;

            // Sumar al total de la compra
            $totalCompra += $precioTotal;

            // Crear el detalle
            CompraDetalle::create([
                'compra_id' => $compra->id,
                'producto_talla_id' => $productoTallaId,
                'cantidad' => $cantidad,
                'precio_unitario' => $precioUnitario,
                'iva' => 21,
                'precio_base' => $precioBase,
                'precio_iva' => $precioIVA,
                'precio_total' => $precioTotal,
            ]);

            // Actualizar stock
            $pt = ProductosTalla::find($productoTallaId);
            $pt->stock += $cantidad;
            $pt->save();
        }

        // Actualizar el total en la compra
        $compra->total = $totalCompra;
        $compra->save();

        return redirect()->route('proveedores.index')
            ->with('success', 'Compra registrada correctamente.');
    }

    public function show($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $proveedor = Proveedor::findOrFail($id);

        return view('proveedores.show', compact('proveedor'));
    }

    public function edit($id)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        $proveedor = Proveedor::findOrFail($id);

        return view('proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        // Verificamos que el usuario esté autenticado y tenga rol de administrador
        if (!Auth::check() || Auth::user()->rol != 'administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Validación
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'contacto' => 'required|string|max:255',
        ], [
            'nombre.required' => 'El nombre del proveedor es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'contacto.required' => 'El campo de contacto es obligatorio.',
            'contacto.string' => 'El contacto debe ser un texto válido.',
            'contacto.max' => 'El contacto no puede tener más de 255 caracteres.',
        ]);

        // Actualizar proveedor
        $proveedor->nombre = $validated['nombre'];
        $proveedor->contacto = $validated['contacto'];
        $proveedor->save();

        // Redirigir con mensaje de éxito
        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }
}

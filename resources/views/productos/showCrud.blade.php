@extends('components.layout')

@section('title', 'Ver Producto - Sportify')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-3xl font-bold text-orange-500 mb-8 flex items-center gap-3">
            <i class="fas fa-box"></i> Detalles del Producto
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-400">Nombre</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $producto->nombre }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Fabricante</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $producto->fabricante->nombre }}</p>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-400">Descripción</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $producto->descripcion }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Categoría y Subcategoría</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $producto->subcategoria->categoria->nombre }} -
                    {{ $producto->subcategoria->nombre }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Activo</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    @if ($producto->activo)
                        <span class="text-green-400"><i class="fas fa-check-circle mr-1"></i> Sí</span>
                    @else
                        <span class="text-red-400"><i class="fas fa-times-circle mr-1"></i> No</span>
                    @endif
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">En oferta</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    @if ($producto->en_oferta)
                        <span class="text-green-400"><i class="fas fa-check-circle mr-1"></i> Sí</span>
                    @else
                        <span class="text-red-400"><i class="fas fa-times-circle mr-1"></i> No</span>
                    @endif
                </p>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-400">Imagen</label>
                <div class="mt-1 p-3 bg-gray-800 rounded-md">
                    <img src="{{ asset('images/productos/' . $producto->imagen) }}" alt="Imagen del producto"
                        class="max-w-xs rounded-lg shadow-md">
                </div>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-400">Tallas y Precios</label>
                <div class="mt-1 p-3 bg-gray-800 rounded-md">
                    <table class="w-full text-sm text-white">
                        <thead>
                            <tr class="text-left border-b border-gray-600">
                                <th class="py-2">Talla</th>
                                <th>Stock</th>
                                <th>IVA</th>
                                <th>Precio Base</th>
                                <th>Precio con IVA</th>
                                <th>Precio Total</th>
                                @if ($producto->en_oferta)
                                    <th>Precio con Oferta</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($producto->productos_tallas as $talla)
                                <tr class="border-b border-gray-700">
                                    <td class="py-2">{{ Str::ucfirst($talla->talla) }}</td>
                                    <td>{{ $talla->stock }}</td>
                                    <td>{{ $producto->iva }}%</td>
                                    <td>{{ number_format($producto->precio_base, 2) }} €</td>
                                    <td>{{ number_format($producto->precio_iva, 2) }} €</td>
                                    <td>{{ number_format($producto->precio_total, 2) }} €</td>
                                    @if ($producto->en_oferta)
                                        <td>{{ number_format($producto->precio_con_descuento, 2) }} €</td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-10 flex justify-between flex-wrap gap-4">
            <a href="{{ route('productos.indexCrud') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i> Volver
            </a>

            <div class="flex gap-4">
                <a href="{{ route('productos.editCrud', $producto) }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-edit mr-2"></i> Editar
                </a>

                <form method="POST" action="{{ route('productos.destroyCrud', $producto) }}">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                        class="delete-btn bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer"
                        data-nombre="{{ $producto->nombre }}" data-source="su ficha de producto"
                        data-titulo="¿Eliminar producto?" title="Eliminar producto">
                        <i class="fas fa-trash-alt mr-2"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

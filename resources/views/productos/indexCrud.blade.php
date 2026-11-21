@extends('components.layout')

@section('title', 'Productos - Sportify')

@section('content')
    <div class="w-full max-w-full mx-auto py-6 px-2 sm:px-6 lg:px-8">
        <h1
            class="text-3xl sm:text-4xl font-bold text-center text-orange-500 mb-6 flex items-center justify-center gap-3 mt-3">
            <i class="fas fa-box"></i>
            Gestión de Productos
        </h1>

        <div class="bg-gray-700 shadow-lg rounded-lg overflow-hidden mb-6">
            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-center px-4 sm:px-6 py-4 bg-gray-800 gap-3 sm:gap-0">
                <h2 class="text-2xl sm:text-3xl font-bold text-orange-400">Lista de Productos</h2>
                <a href="{{ route('productos.createCrud') }}"
                    class="bg-orange-500 text-white px-4 py-2 rounded-full font-semibold hover:bg-orange-600 transition duration-300 ease-in-out text-sm sm:text-base">
                    <i class="fas fa-plus-circle"></i> Nuevo Producto
                </a>

                <a href="{{ route('productos.createTallaCrud') }}"
                    class="bg-orange-500 text-white px-4 py-2 rounded-full font-semibold hover:bg-orange-600 transition duration-300 ease-in-out text-sm sm:text-base">
                    <i class="fas fa-plus-circle"></i> Nueva Talla de Producto
                </a>
            </div>

            <!-- responsive -->
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-white">
                    <thead class="bg-gray-900 text-gray-300 text-xs uppercase">
                        <tr>
                            <th class="p-4 text-left">Imagen</th>
                            <th class="p-4 text-left">Nombre</th>
                            <th class="p-4 text-left hidden lg:table-cell">Categoría</th>
                            <th class="p-4 text-left hidden lg:table-cell">Fabricante</th>
                            <th class="p-4 text-left hidden xl:table-cell">Precio Total</th>
                            <th class="p-4 text-left hidden xl:table-cell">Tallas y Stock</th>
                            <th class="p-4 text-left">Activo</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($productos as $producto)
                            <tr class="border-b border-gray-900 hover:bg-gray-600 transition">
                                <td class="p-4">
                                    <img src="{{ asset('images/productos/' . $producto->imagen) }}"
                                        alt="{{ $producto->nombre }}" class="w-16 h-16 object-cover rounded">
                                </td>
                                <td class="p-4 font-semibold text-orange-300">
                                    <a href="{{ route('productos.show', $producto->id) }}"
                                        class="hover:underline hover:text-orange-500 transition-colors duration-200">
                                        {{ $producto->nombre }}
                                    </a>
                                </td>
                                <td class="p-4 hidden lg:table-cell">
                                    {{ $producto->subcategoria->nombre ?? '—' }}
                                </td>
                                <td class="p-4 hidden lg:table-cell">
                                    {{ $producto->fabricante->nombre ?? '—' }}
                                </td>
                                <td class="p-4 hidden xl:table-cell">
                                    @php
                                        $precioOriginal = $producto->precio_total ?? 0;
                                        $precioConDescuento = $producto->getPrecioConDescuentoAttribute();
                                    @endphp

                                    @if ($precioConDescuento < $precioOriginal)
                                        <div class="flex flex-col">
                                            <span class="text-red-400 font-bold">
                                                {{ number_format($precioConDescuento, 2) }} €
                                            </span>
                                            <span class="text-gray-400 line-through text-sm">
                                                {{ number_format($precioOriginal, 2) }} €
                                            </span>
                                            <span class="text-orange-400 text-xs font-semibold">
                                                -{{ round(100 - ($precioConDescuento / $precioOriginal) * 100) }}%
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-orange-300 font-semibold">
                                            {{ number_format($precioOriginal, 2) }} €
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 hidden xl:table-cell">
                                    @php
                                        $tallas = $producto->productos_tallas
                                            ->groupBy('talla')
                                            ->map(function ($items, $key) {
                                                return [
                                                    'talla' => $key,
                                                    'stock' => $items->first()->stock,
                                                ];
                                            })
                                            ->values();
                                    @endphp
                                    <div x-data="{
                                        tallas: {{ json_encode($tallas) }},
                                        seleccionada: '{{ (string) $tallas->first()['talla'] }}',
                                        get stockActual() {
                                            const seleccion = this.tallas.find(t => String(t.talla) === String(this.seleccionada));
                                            return seleccion ? seleccion.stock : 0;
                                        }
                                    }" class="flex flex-col gap-2">
                                        @if ($tallas->count() === 1)
                                            <span class="text-white font-medium">
                                                {{ Str::ucfirst($tallas->first()['talla']) }}
                                            </span>
                                            <span class="text-gray-300">
                                                Stock:
                                                <span
                                                    :class="stockActual == 0 ?
                                                        'text-red-500' :
                                                        (stockActual <= 10 ?
                                                            'text-yellow-400' :
                                                            'text-green-500')"
                                                    x-text="stockActual"></span>
                                            </span>
                                        @else
                                            <div class="flex flex-col gap-2">
                                                <div>
                                                    <select x-model="seleccionada"
                                                        class="bg-gray-800 text-white border border-gray-600 rounded px-2 py-1">
                                                        @foreach ($tallas as $talla)
                                                            <option value="{{ $talla['talla'] }}">{{ $talla['talla'] }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <span class="text-gray-300">
                                                        Stock:
                                                        <span
                                                            :class="stockActual == 0 ?
                                                                'text-red-500' :
                                                                (stockActual <= 10 ?
                                                                    'text-yellow-400' :
                                                                    'text-green-500')"
                                                            x-text="stockActual"></span>
                                                    </span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span
                                        class="text-sm px-2 py-1 rounded-full font-semibold {{ $producto->activo ? 'bg-green-600' : 'bg-red-600' }}">
                                        {{ $producto->activo ? 'Sí' : 'No' }}
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    @if (!$producto->activo)
                                        <form method="POST" action="{{ route('productos.activar', $producto) }}"
                                            class="inline-block mt-1">
                                            @csrf
                                            <button type="submit"
                                                class="cursor-pointer text-green-500 hover:text-green-700 mx-1 transition-colors duration-200"
                                                title="Activar producto">
                                                <i class="fas fa-check-circle"></i> Activar producto
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('productos.showCrud', $producto) }}" title="Ver producto"
                                            class="text-blue-400 hover:text-blue-600 mx-1 transition-colors duration-200">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('productos.editCrud', $producto) }}" title="Editar producto"
                                            class="text-yellow-400 hover:text-yellow-600 mx-1 transition-colors duration-200">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('productos.destroyCrud', $producto) }}"
                                            class="delete-form inline-block mt-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                class="cursor-pointer text-red-500 hover:text-red-700 mx-1 transition-colors duration-200 delete-btn"
                                                data-nombre="{{ $producto->nombre }}" data-source="la lista de productos"
                                                data-titulo="¿Eliminar {{ $producto->nombre }}?"
                                                title="Eliminar producto">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-6 text-center text-gray-400 italic">
                                    No hay productos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 sm:px-6 py-4 bg-gray-800">
                {{ $productos->links() }}
            </div>
        </div>
    </div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

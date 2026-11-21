@extends('components.layout')

@section('title', 'Ver Descuento - Sportify')

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-3xl font-bold text-orange-500 mb-8 flex items-center gap-3">
            <i class="fas fa-percentage"></i> Detalles del Descuento
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-400">ID</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $descuento->id }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Tipo</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md capitalize">
                    <i class="fas fa-tag text-yellow-400 mr-1"></i>
                    {{ $descuento->tipo }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Valor</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    {{ $descuento->tipo === 'porcentaje' ? $descuento->valor . '%' : $descuento->valor . ' €' }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Fecha de Inicio</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    {{ \Carbon\Carbon::parse($descuento->fecha_inicio)->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Fecha de Fin</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    {{ \Carbon\Carbon::parse($descuento->fecha_fin)->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}
                </p>
            </div>
        </div>

        {{-- Productos asociados al descuento --}}
        @if ($descuento->descuentos_aplicados->count())
            <h2 class="text-2xl font-semibold text-blue-400 mt-12 mb-4 flex items-center gap-2">
                <i class="fas fa-boxes-stacked"></i> Productos con este descuento
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach ($descuento->descuentos_aplicados as $aplicacion)
                    @php
                        $producto = $aplicacion->producto;
                    @endphp

                    <div class="bg-gray-800 rounded-lg p-4 shadow-md flex gap-4">
                        <img src="{{ $producto->imagen ? asset('public/images/' . $producto->imagen) : asset('images/no-image.png') }}"
                            alt="{{ $producto->nombre }}" class="w-20 h-20 object-cover rounded-md border border-gray-700">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-white">{{ $producto->nombre }}</h3>
                            <p class="text-sm text-gray-400 mt-1">
                                Precio:
                                <span class="text-green-400 font-semibold">
                                    {{ number_format($producto->precio_con_descuento ?? 0, 2) }} €
                                </span>
                            </p>
                            <a href="{{ route('productos.show', $producto->id) }}"
                                class="text-orange-400 hover:underline text-sm mt-2 inline-block">
                                <i class="fas fa-eye mr-1"></i> Ver producto
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400 mt-10 italic">
                <i class="fas fa-info-circle mr-2"></i>No hay productos asociados a este descuento.
            </p>
        @endif

        <div class="mt-12 flex justify-between flex-wrap gap-4">
            <a href="{{ route('descuentos.index') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i> Volver
            </a>

            <div class="flex gap-4">
                <a href="{{ route('descuentos.edit', $descuento) }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-edit mr-2"></i> Editar
                </a>

                <form method="POST" action="{{ route('descuentos.destroy', $descuento) }}">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                        class="delete-btn bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer"
                        data-nombre="el descuento ID {{ $descuento->id }}" data-source="su ficha de descuento"
                        data-titulo="¿Eliminar descuento?" title="Eliminar descuento">
                        <i class="fas fa-trash-alt mr-2"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

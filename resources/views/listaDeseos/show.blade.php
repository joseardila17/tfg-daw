@extends('components.layout')

@section('title', 'Lista de Deseos - Sportify')

@section('content')
    <div class="container mx-auto py-6 px-4">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-10 flex items-center justify-center gap-3">
            <i class="fas fa-heart animate-bounce text-5xl text-orange-500"></i>
            Tu Lista de deseos
        </h1>

        @if ($listaDeseos->isEmpty())
            <div class="text-center text-white">
                <p>No tienes productos en tu lista de deseos.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($listaDeseos as $deseo)
                    <div class="bg-gray-800 p-4 rounded-lg shadow-md hover:shadow-lg transition">
                        <img src="{{ asset('images/productos/' . $deseo->producto->imagen) }}"
                            alt="Imagen de {{ $deseo->producto->nombre }}" class="w-full h-64 object-cover rounded-md mb-4">

                        <h2 class="text-lg font-semibold">
                            <a href="{{ route('productos.show', $deseo->producto->id) }}"
                                class="text-orange-500 hover:text-orange-400 hover:underline">
                                {{ $deseo->producto->nombre }}
                            </a>
                        </h2>
                        <p class="text-gray-400 text-sm mb-4">
                            {{ Str::limit($deseo->producto->descripcion, 100) }}
                        </p>

                        <div class="flex items-center gap-2">
                            @if ($deseo->producto->precio_con_descuento && $deseo->producto->precio_con_descuento < $deseo->producto->precio_total)
                                <span class="text-sm text-gray-500 line-through">
                                    {{ number_format($deseo->producto->precio_total, 2) }} €
                                </span>
                                <span class="text-xl font-semibold text-orange-500">
                                    {{ number_format($deseo->producto->precio_con_descuento, 2) }} €
                                </span>
                                <span class="text-xs text-green-800 bg-yellow-300 px-2 py-1 rounded">¡Oferta!</span>
                            @else
                                <span class="text-xl font-semibold text-orange-500">
                                    {{ number_format($deseo->producto->precio_total, 2) }} €
                                </span>
                            @endif
                        </div>

                        <div class="mt-4">
                            <form action="{{ route('wishlist.eliminar', $deseo->id) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="delete-btn text-gray-400 hover:text-red-500 text-xl transition cursor-pointer"
                                    data-nombre="{{ $deseo->producto->nombre }}" data-source="tu lista de deseos"
                                    data-titulo="¿Eliminar producto?">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="flex justify-center mt-10">
            <a href="{{ route('productos.index') }}"
                class="bg-gray-800 text-white px-6 py-2 rounded-2xl hover:bg-gray-700 shadow transition flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Continuar comprando
            </a>
        </div>
    </div>
@endsection

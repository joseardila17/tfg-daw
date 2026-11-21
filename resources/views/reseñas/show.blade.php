@extends('components.layout')

@section('title', 'Ver Reseña - Sportify')

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-3xl font-bold text-orange-500 mb-8 flex items-center gap-3">
            <i class="fas fa-star"></i> Detalles de la Reseña
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <div>
                <label class="block text-sm font-medium text-gray-400">Usuario</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $reseña->usuario->nombre }} {{ $reseña->usuario->apellidos }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Producto</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $reseña->producto->nombre }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Calificación</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md flex items-center gap-2">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $reseña->calificacion)
                            <i class="fas fa-star text-yellow-400"></i>
                        @else
                            <i class="far fa-star text-yellow-400"></i>
                        @endif
                    @endfor
                    <span class="ml-2 text-sm text-gray-300">({{ $reseña->calificacion }} / 5)</span>
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Fecha</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    {{ \Carbon\Carbon::parse($reseña->created_at)->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}
                </p>
            </div>
        </div>

        <div class="mb-10">
            <label class="block text-sm font-medium text-gray-400">Comentario</label>
            <p class="mt-1 p-4 bg-gray-800 rounded-md whitespace-pre-line">{{ $reseña->comentario }}</p>
        </div>

        <div class="mt-10 flex justify-between flex-wrap gap-4">
            <a href="{{ route('reseñas.index') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i> Volver
            </a>
        </div>
    </div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

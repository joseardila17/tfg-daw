@extends('components.layout')

@section('title', 'Reseñas - Sportify')

@section('content')
    <div class="w-full max-w-full mx-auto py-6 px-2 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold text-center text-orange-500 mb-6 flex items-center justify-center gap-3">
            <i class="fas fa-star text-orange-500 text-2xl sm:text-3xl"></i>
            Gestión de Reseñas
        </h1>

        <div class="bg-gray-700 shadow-lg rounded-lg overflow-hidden mb-6">
            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-center px-4 sm:px-6 py-4 bg-gray-800 gap-3 sm:gap-0">
                <h2 class="text-2xl sm:text-3xl font-bold text-orange-400">Lista de Reseñas</h2>
            </div>

            <!-- Tabla responsive -->
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-white">
                    <thead class="bg-gray-900 text-gray-300 text-xs uppercase">
                        <tr>
                            <th class="p-4 sm:p-6 text-left">ID</th>
                            <th class="p-4 sm:p-6 text-left">Usuario</th>
                            <th class="p-4 sm:p-6 text-left">Producto</th>
                            <th class="p-4 sm:p-6 text-left">Calificación</th>
                            <th class="p-4 sm:p-6 text-left hidden md:table-cell">Comentario</th>
                            <th class="p-4 sm:p-6 text-left">Fecha</th>
                            <th class="p-4 sm:p-6 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reseñasCrud as $reseña)
                            <tr class="border-b border-gray-900 hover:bg-gray-600 transition">
                                <td class="p-4 sm:p-6">{{ $reseña->id }}</td>
                                <td class="p-4 sm:p-6">{{ $reseña->usuario->nombre ?? 'N/A' }}</td>
                                <td class="p-4 sm:p-6">{{ $reseña->producto->nombre ?? 'N/A' }}</td>
                                <td class="p-4 sm:p-6">
                                    <span class="text-yellow-400">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fas fa-star {{ $i <= $reseña->calificacion ? '' : 'text-gray-400' }}"></i>
                                        @endfor
                                    </span>
                                </td>
                                <td class="p-4 sm:p-6 hidden md:table-cell">
                                    {{ Str::limit($reseña->comentario, 60) }}
                                </td>
                                <td class="p-4 sm:p-6">{{ \Carbon\Carbon::parse($reseña->fecha)->format('d/m/Y') }}</td>
                                <td class="p-4 text-center">
                                    <a href="{{ route('reseñas.show', $reseña) }}" title="Ver reseña"
                                        class="text-blue-400 hover:text-blue-600 mx-1 transition-colors duration-200">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-400">No hay reseñas registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="px-4 sm:px-6 py-4 bg-gray-800">
                    {{ $reseñasCrud->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

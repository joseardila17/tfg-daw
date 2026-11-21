@extends('components.layout')

@section('title', 'Gestión de Categorías - Sportify')

@section('content')
    <div class="w-full max-w-full mx-auto py-6 px-2 sm:px-6 lg:px-8">
        <h1
            class="text-3xl sm:text-4xl font-bold text-center text-orange-500 mb-6 flex items-center justify-center gap-3 mt-3">
            <i class="fas fa-tags"></i> Gestión de Categorías
        </h1>

        <div class="bg-gray-700 shadow-lg rounded-lg overflow-hidden mb-6">
            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-center px-4 sm:px-6 py-4 bg-gray-800 gap-3 sm:gap-0">
                <h2 class="text-2xl sm:text-3xl font-bold text-orange-400">Lista de Categorías</h2>
                <a href="{{ route('categorias.create') }}"
                    class="bg-orange-500 text-white px-4 py-2 rounded-full font-semibold hover:bg-orange-600 transition duration-300 ease-in-out text-sm sm:text-base">
                    <i class="fas fa-plus-circle"></i> Nueva Categoría
                </a>
            </div>

            <!-- Tabla responsive -->
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-white">
                    <thead class="bg-gray-900 text-gray-300 text-xs uppercase">
                        <tr>
                            <th class="p-4 text-left">ID</th>
                            <th class="p-4 text-left">Nombre</th>
                            <th class="p-4 text-left">Activo</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categoriasPaginadas as $categoria)
                            <tr class="border-b border-gray-900 hover:bg-gray-600 transition">
                                <td class="p-4">{{ $categoria->id }}</td>
                                <td class="p-4">{{ $categoria->nombre }}</td>
                                <td class="p-4 sm:p-6">
                                    <span
                                        class="text-sm px-2 py-1 rounded-full font-semibold {{ $categoria->activo ? 'bg-green-600' : 'bg-red-600' }}">
                                        {{ $categoria->activo ? 'Sí' : 'No' }}
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    @if (!$categoria->activo)
                                        <form method="POST" action="{{ route('categorias.activar', $categoria) }}"
                                            class="inline-block mt-1">
                                            @csrf
                                            <button type="submit"
                                                class="cursor-pointer text-green-500 hover:text-green-700 mx-1 transition-colors duration-200"
                                                title="Activar categoría">
                                                <i class="fas fa-check-circle"></i> Activar categoría
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('categorias.show', $categoria) }}" title="Ver categoría"
                                            class="text-blue-400 hover:text-blue-600 mx-1 transition-colors duration-200">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('categorias.edit', $categoria) }}" title="Editar categoría"
                                            class="text-yellow-400 hover:text-yellow-600 mx-1 transition-colors duration-200">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('categorias.destroy', $categoria) }}"
                                            class="delete-form inline-block mt-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                class="cursor-pointer text-red-500 hover:text-red-700 mx-1 transition-colors duration-200 delete-btn"
                                                data-nombre="{{ $categoria->nombre }}" data-source="la lista de categorías"
                                                data-titulo="¿Eliminar {{ $categoria->nombre }}?"
                                                title="Eliminar categoría">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @if ($categoria->subcategorias && $categoria->subcategorias->count())
                                <tr class="bg-gray-800">
                                    <td></td>
                                    <td colspan="3" class="p-4">
                                        <div class="ml-4">
                                            <span class="font-semibold text-orange-300">Subcategorías:</span>
                                            <ul class="list-disc list-inside mt-1 text-gray-200 text-sm">
                                                @foreach ($categoria->subcategorias as $subcat)
                                                    <li>
                                                        {{ $subcat->nombre }}
                                                        @if (isset($subcat->activo))
                                                            <span
                                                                class="ml-2 text-xs {{ $subcat->activo ? 'text-green-400' : 'text-red-400' }}">
                                                                {{ $subcat->activo ? 'Activa' : 'Inactiva' }}
                                                            </span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400">No hay categorías registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 sm:px-6 py-4 bg-gray-800">
                {{ $categoriasPaginadas->links() }}
            </div>
        </div>
    </div>
@endsection

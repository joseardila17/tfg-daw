@extends('components.layout')

@section('title', 'Gestión de Fabricantes - Sportify')

@section('content')
    <div class="w-full max-w-full mx-auto py-6 px-2 sm:px-6 lg:px-8">
        <h1
            class="text-3xl sm:text-4xl font-bold text-center text-orange-500 mb-6 flex items-center justify-center gap-3 mt-3">
            <i class="fas fa-industry"></i> Gestión de Fabricantes
        </h1>

        <div class="bg-gray-700 shadow-lg rounded-lg overflow-hidden mb-6">
            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-center px-4 sm:px-6 py-4 bg-gray-800 gap-3 sm:gap-0">
                <h2 class="text-2xl sm:text-3xl font-bold text-orange-400">Lista de Fabricantes</h2>
                <a href="{{ route('fabricantes.create') }}"
                    class="bg-orange-500 text-white px-4 py-2 rounded-full font-semibold hover:bg-orange-600 transition duration-300 ease-in-out text-sm sm:text-base">
                    <i class="fas fa-plus-circle"></i> Nuevo Fabricante
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-white">
                    <thead class="bg-gray-900 text-gray-300 text-xs uppercase">
                        <tr>
                            <th class="p-4 text-left">ID</th>
                            <th class="p-4 text-left">Nombre</th>
                            <th class="p-4 text-left">Logo</th>
                            <th class="p-4 text-left">Activo</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($fabricantesPaginados as $fabricante)
                            <tr class="border-b border-gray-900 hover:bg-gray-600 transition">
                                <td class="p-4">{{ $fabricante->id }}</td>
                                <td class="p-4">{{ $fabricante->nombre }}</td>
                                <td class="p-4">
                                    @if ($fabricante->logo)
                                        <img src="{{ asset('images/fabricantes/' . $fabricante->logo) }}" alt="Logo"
                                            class="h-10 w-auto rounded shadow">
                                    @else
                                        <span class="text-gray-400 italic">Sin logo</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <span
                                        class="text-sm px-2 py-1 rounded-full font-semibold {{ $fabricante->activo ? 'bg-green-600' : 'bg-red-600' }}">
                                        {{ $fabricante->activo ? 'Sí' : 'No' }}
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    @if (!$fabricante->activo)
                                        <form method="POST" action="{{ route('fabricantes.activar', $fabricante) }}"
                                            class="inline-block mt-1">
                                            @csrf
                                            <button type="submit"
                                                class="cursor-pointer text-green-500 hover:text-green-700 mx-1 transition-colors duration-200"
                                                title="Activar fabricante">
                                                <i class="fas fa-check-circle"></i> Activar fabricante
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('fabricantes.show', $fabricante) }}" title="Ver fabricante"
                                            class="text-blue-400 hover:text-blue-600 mx-1 transition-colors duration-200">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('fabricantes.edit', $fabricante) }}" title="Editar fabricante"
                                            class="text-yellow-400 hover:text-yellow-600 mx-1 transition-colors duration-200">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('fabricantes.destroy', $fabricante) }}"
                                            class="delete-form inline-block mt-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                class="cursor-pointer text-red-500 hover:text-red-700 mx-1 transition-colors duration-200 delete-btn"
                                                data-nombre="{{ $fabricante->nombre }}"
                                                data-source="la lista de fabricantes" data-titulo="¿Eliminar fabricante?"
                                                title="Eliminar fabricante">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400">No hay fabricantes registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 sm:px-6 py-4 bg-gray-800">
                {{ $fabricantesPaginados->links() }}
            </div>
        </div>
    </div>
@endsection

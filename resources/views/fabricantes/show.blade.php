@extends('components.layout')

@section('title', 'Ver Fabricante - Sportify')

@section('content')
    <div class="max-w-3xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-3xl font-bold text-orange-500 mb-8 flex items-center gap-3">
            <i class="fas fa-industry"></i> Detalles del Fabricante
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-400">Nombre</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $fabricante->nombre }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Activo</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    @if ($fabricante->activo)
                        <span class="text-green-400"><i class="fas fa-check-circle mr-1"></i> Sí</span>
                    @else
                        <span class="text-red-400"><i class="fas fa-times-circle mr-1"></i> No</span>
                    @endif
                </p>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-400">Logo</label>
                <div class="mt-2 bg-gray-800 p-4 rounded-md flex justify-center items-center">
                    @if ($fabricante->logo)
                        <img src="{{ asset('images/fabricantes/' . $fabricante->logo) }}" alt="Logo de {{ $fabricante->nombre }}"
                            class="h-24 object-contain">
                    @else
                        <p class="text-gray-400 italic">No hay logo disponible</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-10 flex justify-between flex-wrap gap-4">
            <a href="{{ route('fabricantes.index') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i> Volver
            </a>

            <div class="flex gap-4">
                <a href="{{ route('fabricantes.edit', $fabricante) }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-edit mr-2"></i> Editar
                </a>

                <form method="POST" action="{{ route('fabricantes.destroy', $fabricante) }}">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                        class="delete-btn bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer"
                        data-nombre="{{ $fabricante->nombre }}" data-source="su ficha de fabricante"
                        data-titulo="¿Eliminar fabricante?" title="Eliminar fabricante">
                        <i class="fas fa-trash-alt mr-2"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

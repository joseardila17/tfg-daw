@extends('components.layout')

@section('title', 'Editar Fabricante - Sportify')

@section('content')
    <div class="max-w-3xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-8 flex items-center justify-center gap-3">
            <i class="fas fa-industry"></i> Editar Fabricante
        </h1>

        <form action="{{ route('fabricantes.update', $fabricante->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div class="mb-6">
                <label for="nombre" class="block text-sm font-medium text-gray-300">Nombre</label>
                <div class="relative mt-2">
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $fabricante->nombre) }}"
                        required placeholder="Nombre del fabricante"
                        class="w-full p-3 pl-10 pr-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 {{ $errors->has('nombre') ? 'border border-red-500 ring-red-500' : 'focus:ring-orange-500' }} transition duration-300 ease-in-out">
                    <i class="fas fa-tag absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
                @error('nombre')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Logo actual -->
            @if ($fabricante->logo)
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-300">Logo actual</label>
                    <div class="mt-2 p-3 bg-gray-800 rounded-md">
                        <img src="{{ asset('images/fabricantes/' . $fabricante->logo) }}" alt="Logo del fabricante"
                            class="max-w-xs rounded-lg shadow-md">
                    </div>
                </div>
            @endif

            <!-- Subir nuevo logo -->
            <div class="mb-6">
                <label for="logo" class="block text-sm font-medium text-gray-300">Nuevo logo (opcional)</label>
                <input type="file" id="logo" name="logo" accept="image/*"
                    class="w-full p-3 pl-10 pr-10 mt-2 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 {{ $errors->has('password_confirmation') ? 'border border-red-500 ring-red-500' : 'focus:ring-orange-500' }} transition duration-300 ease-in-out">
                @error('logo')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Botones -->
            <div class="mt-8 flex justify-between">
                <a href="{{ route('fabricantes.index') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Volver
                </a>
                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded-lg transition duration-300 cursor-pointer">
                    <i class="fas fa-save mr-2"></i>Guardar cambios
                </button>
            </div>
        </form>
    </div>
@endsection

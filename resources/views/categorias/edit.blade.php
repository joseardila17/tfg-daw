@extends('components.layout')

@section('title', 'Editar Categoría - Sportify')

@section('content')
    <div class="max-w-3xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-8 flex items-center justify-center gap-3">
            <i class="fas fa-folder-open ml-2"></i>
            Editar Categoría
        </h1>

        <form action="{{ route('categorias.update', $categoria->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nombre de la categoría --}}
            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-300">Nombre</label>
                <div class="relative mt-2">
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $categoria->nombre) }}"
                        required placeholder="Nombre de la categoría"
                        class="w-full p-3 pl-10 bg-gray-700 text-white placeholder-gray-400 focus:placeholder-transparent
                rounded-md border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500
                transition duration-300 ease-in-out @error('nombre') border-red-500 @enderror">
                    <i class="fas fa-tag absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
                @error('nombre')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Subcategorías existentes --}}
            <div class="mt-8">
                <label class="block text-sm font-medium text-gray-300 mb-2">Subcategorías existentes</label>
                <div
                    class="grid grid-cols-2 gap-4 max-h-64 overflow-y-auto p-3 bg-gray-800 rounded-md border border-gray-600">
                    @foreach ($subcategorias as $subcategoria)
                        <label
                            class="flex items-center gap-2 cursor-pointer transition duration-300 ease-in-out hover:bg-gray-700 px-2 py-1 rounded-md">
                            <input type="checkbox" name="subcategorias[]" value="{{ $subcategoria->id }}"
                                {{ in_array($subcategoria->id, old('subcategorias', $categoria->subcategorias->pluck('id')->toArray())) ? 'checked' : '' }}
                                class="form-checkbox text-orange-500 rounded transition duration-200 ease-in-out focus:ring-orange-500">
                            <span class="text-gray-300">{{ $subcategoria->nombre }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Nuevas subcategorías --}}
            <div class="mt-8">
                <label for="nuevas_subcategorias" class="block text-sm font-medium text-gray-300 mb-2">Añadir nuevas
                    subcategorías</label>
                <input type="text" name="nuevas_subcategorias" id="nuevas_subcategorias"
                    placeholder="Ej: Running, Fitness, Deportes Acuáticos" value="{{ old('nuevas_subcategorias') }}"
                    class="w-full p-3 bg-gray-700 text-white placeholder-gray-400 focus:placeholder-transparent
            rounded-md border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500
            transition duration-300 ease-in-out @error('nuevas_subcategorias') border-red-500 @enderror">
                <p class="text-sm text-gray-400 mt-1">Escribe nuevas subcategorías separadas por comas.</p>
                @error('nuevas_subcategorias')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Botones --}}
            <div class="mt-10 flex justify-between">
                <a href="{{ route('categorias.index') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i> Volver
                </a>

                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer">
                    <i class="fas fa-save mr-2"></i> Guardar cambios
                </button>
            </div>
        </form>
    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
@endsection

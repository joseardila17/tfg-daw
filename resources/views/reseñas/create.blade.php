@extends('components.layout')

@section('title', 'Crear Reseña - Sportify')

@section('content')
    <div class="max-w-3xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-8 flex items-center justify-center gap-3">
            <i class="fas fa-star"></i>
            Crear Reseña
        </h1>

        <form action="{{ route('reseñas.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-6">
                <!-- Usuario -->
                <div>
                    <label for="usuario_id" class="block text-sm font-medium text-gray-300">Usuario</label>
                    <div class="relative mt-2">
                        <select id="usuario_id" name="usuario_id"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border
            {{ $errors->has('usuario_id') ? 'border-red-500' : 'border-gray-600' }}
            focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out">
                            <option value="">Selecciona un usuario</option>
                            @foreach ($usuarios as $usuario)
                                <option value="{{ $usuario->id }}"
                                    {{ old('usuario_id') == $usuario->id ? 'selected' : '' }}>
                                    {{ $usuario->nombre }} {{ $usuario->apellidos }} ({{ $usuario->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('usuario_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Producto -->
                <div>
                    <label for="producto_id" class="block text-sm font-medium text-gray-300">Producto</label>
                    <div class="relative mt-2">
                        <select id="producto_id" name="producto_id"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border
            {{ $errors->has('producto_id') ? 'border-red-500' : 'border-gray-600' }}
            focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out">
                            <option value="">Selecciona un producto</option>
                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}"
                                    {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                                    {{ $producto->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('producto_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Calificación -->
                <div>
                    <label for="calificacion" class="block text-sm font-medium text-gray-300">Calificación (1 a 5
                        estrellas)</label>
                    <div class="relative mt-2">
                        <select id="calificacion" name="calificacion" required
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border
                            {{ $errors->has('calificacion') ? 'border-red-500' : 'border-gray-600' }}
                            focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out">
                            <option value="">Selecciona una calificación</option>
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ old('calificacion') == $i ? 'selected' : '' }}>
                                    {{ $i }} estrella{{ $i > 1 ? 's' : '' }}
                                </option>
                            @endfor
                        </select>
                        <i class="fas fa-star absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('calificacion')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Comentario -->
                <div>
                    <label for="comentario" class="block text-sm font-medium text-gray-300">Comentario</label>
                    <div class="relative mt-2">
                        <textarea id="comentario" name="comentario" rows="6" placeholder="Escribe tu reseña..." required
                            class="w-full p-3 pl-10 pr-4 bg-gray-700 text-white rounded-md border
                            {{ $errors->has('comentario') ? 'border-red-500' : 'border-gray-600' }}
                            focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 resize-none">{{ old('comentario') }}</textarea>
                        <i class="fas fa-comment-dots absolute left-3 top-4 text-gray-400"></i>
                    </div>
                    @error('comentario')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="mt-10 flex justify-between">
                <a href="{{ route('reseñas.index') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300 flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>

                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer flex items-center gap-2">
                    <i class="fas fa-comment-dots"></i> Registrar reseña
                </button>
            </div>
        </form>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function customSearchFn(value, choices) {
            // Elimina tildes y pasa a minúsculas para una mejor búsqueda
            const normalize = str => str.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();

            const input = normalize(value);
            return choices.filter(choice => {
                const choiceText = normalize(choice.label || choice.value);
                return choiceText.includes(input);
            });
        }

        new Choices('#usuario_id', {
            searchEnabled: true,
            itemSelectText: '',
            noResultsText: 'No se encontraron resultados',
            noChoicesText: 'No hay opciones disponibles',
            searchChoices: true,
            searchFields: ['label', 'value'],
            searchFn: customSearchFn,
        });

        new Choices('#producto_id', {
            searchEnabled: true,
            itemSelectText: '',
            noResultsText: 'No se encontraron resultados',
            noChoicesText: 'No hay opciones disponibles',
            searchChoices: true,
            searchFields: ['label', 'value'],
            searchFn: customSearchFn
        });
    });
</script>

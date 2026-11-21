@extends('components.layout')

@section('title', 'Editar Productos - Sportify')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-8 flex items-center justify-center gap-3">
            <i class="fas fa-user-plus ml-2"></i>
            Editar Producto
        </h1>

        <form action="{{ route('productos.updateCrud', $producto->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Nombre -->
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-300">Nombre</label>
                    <div class="relative mt-2">
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $producto->nombre) }}"
                            required
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('nombre') border-red-500 @enderror">
                        <i class="fas fa-tag absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('nombre')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fabricante -->
                <div>
                    <label for="fabricante_id" class="block text-sm font-medium text-gray-300">Fabricante</label>
                    <div class="relative mt-2">
                        <select id="fabricante_id" name="fabricante_id" required
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('fabricante_id') border-red-500 @enderror">
                            @foreach ($fabricantes as $fabricante)
                                <option value="{{ $fabricante->id }}"
                                    {{ $producto->fabricante->id == $fabricante->id ? 'selected' : '' }}>
                                    {{ $fabricante->nombre }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-industry absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('fabricante_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Descripción -->
                <div class="col-span-2">
                    <label for="descripcion" class="block text-sm font-medium text-gray-300">Descripción</label>
                    <div class="relative mt-2">
                        <textarea id="descripcion" name="descripcion" rows="4" required
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500 resize-none @error('descripcion') border-red-500 @enderror">{{ old('descripcion', $producto->descripcion) }}</textarea>
                        <i class="fas fa-align-left absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    @error('descripcion')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Subcategoría -->
                <div>
                    <label for="subcategoria_id" class="block text-sm font-medium text-gray-300">Subcategoría</label>
                    <div class="relative mt-2">
                        <select id="subcategoria_id" name="subcategoria_id" required
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('subcategoria_id') border-red-500 @enderror">
                            @foreach ($subcategorias as $subcategoria)
                                <option value="{{ $subcategoria->id }}"
                                    {{ $producto->subcategoria->id == $subcategoria->id ? 'selected' : '' }}>
                                    {{ $subcategoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-list-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('subcategoria_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Imagen actual -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-400">Imagen actual</label>
                    <div class="mt-1 p-3 bg-gray-800 rounded-md">
                        <img src="{{ asset('images/productos/' . $producto->imagen) }}" alt="Imagen del producto"
                            class="max-w-xs rounded-lg shadow-md">
                    </div>
                </div>

                <!-- Subir nueva imagen -->
                <div class="md:col-span-2">
                    <label for="imagen" class="block text-sm font-medium text-gray-300">Subir nueva imagen</label>
                    <div class="relative mt-2">
                        <input type="file" id="imagen" name="imagen" accept="image/*"
                            class="w-full p-3 bg-gray-700 text-white rounded-md border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('imagen') border-red-500 @enderror">
                    </div>
                    @error('imagen')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- IVA -->
                <div>
                    <label for="iva" class="block text-sm font-medium text-gray-300">IVA (%)</label>
                    <div class="relative mt-2">
                        <input type="number" id="iva" name="iva" step="0.01" min="0" max="100"
                            value="{{ old('iva', $producto->iva) }}" required
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('iva') border-red-500 @enderror">
                        <i class="fas fa-percent absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('iva')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Precio Base -->
                <div>
                    <label for="precio_base" class="block text-sm font-medium text-gray-300">Precio Base (€)</label>
                    <div class="relative mt-2">
                        <input type="number" id="precio_base" name="precio_base" step="0.01" min="0"
                            value="{{ old('precio_base', $producto->precio_base) }}" required
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('precio_base') border-red-500 @enderror">
                        <i class="fas fa-euro-sign absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('precio_base')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-10 flex justify-between">
                <a href="{{ route('productos.indexCrud') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i> Volver
                </a>

                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer">
                    <i class="fas fa-save mr-2"></i> Guardar cambios
                </button>
            </div>
        </form>

        <form action="{{ route('productos.actualizarTallas', $producto->id) }}" method="POST" class="mt-10">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <label class="block text-sm font-medium text-gray-300 mb-2">Tallas y Stock</label>

                @php
                    $tallas = $producto->productos_tallas
                        ->groupBy('talla')
                        ->map(function ($items, $key) {
                            return [
                                'talla' => $key,
                                'stock' => $items->first()->stock,
                            ];
                        })
                        ->values();
                @endphp

                @foreach ($tallas as $index => $talla)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center bg-gray-800 p-4 rounded-md shadow">
                        <!-- Nombre de la talla -->
                        <div>
                            <label class="text-gray-300 block mb-1">Talla</label>
                            <input type="text" name="tallas[{{ $index }}][talla]"
                                value="{{ $talla['talla'] }}" readonly
                                class="w-full p-3 bg-gray-700 text-white rounded-md border border-gray-600 cursor-not-allowed">
                        </div>

                        <!-- Input editable de stock -->
                        <div>
                            <label class="text-gray-300 block mb-1">Stock</label>
                            <input type="number" name="tallas[{{ $index }}][stock]"
                                value="{{ $talla['stock'] }}" min="0" required
                                class="w-full p-3 bg-gray-700 text-white rounded-md border border-gray-600 focus:ring-2 focus:ring-orange-500">
                        </div>
                        @error('tallas.' . $index . '.stock')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer">
                    <i class="fas fa-save mr-2"></i> Guardar cambios en tallas
                </button>
            </div>
        </form>
    </div>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
@endsection

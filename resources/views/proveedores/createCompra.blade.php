@extends('components.layout')

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-8 flex items-center justify-center gap-3">
            <i class="fas fa-file-invoice-dollar text-orange-500 text-2xl"></i>
            Registrar Compra a Proveedor
        </h1>

        {{-- @if ($errors->any())
            <div class="mb-6">
                <div class="bg-red-600 text-white rounded-lg px-4 py-3 mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif --}}

        <form action="{{ route('proveedores.storeCompra') }}" method="POST" x-data="{ productos: [{ producto_talla_id: '', cantidad: 1, precio_unitario: 0 }] }">
            @csrf

            <!-- Selección del proveedor -->
            <div class="mb-6">
                <label for="proveedor_id" class="block text-sm font-medium text-gray-300">Selecciona un proveedor</label>
                <div class="relative mt-2">
                    <select id="proveedor_id" name="proveedor_id" required
                        class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border 
            focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out 
            {{ $errors->has('proveedor_id') ? 'border-red-500' : 'border-gray-600' }}">
                        <option value="">Elige un proveedor</option>
                        @foreach ($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}"
                                {{ old('proveedor_id') == $proveedor->id ? 'selected' : '' }}>
                                {{ $proveedor->nombre }} {{ $proveedor->contacto ? '(' . $proveedor->contacto . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('proveedor_id')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Productos -->
            <div class="bg-gray-900 p-4 mt-4 rounded-lg text-white">
                <h3 class="text-lg font-semibold mb-4">Detalles de productos</h3>

                <div id="productos-container">
                    @foreach (old('productos', [['producto_talla_id' => '', 'cantidad' => 1, 'precio_unitario' => 0]]) as $index => $detalle)
                        <div class="producto-item grid grid-cols-5 gap-2 mb-2 items-center">
                            <!-- Producto y Talla -->
                            <select name="productos[{{ $index }}][producto_talla_id]"
                                class="col-span-2 p-2 rounded bg-gray-700 text-white border-gray-600" required>
                                <option value="" disabled selected>Producto y talla</option>
                                @foreach ($productosTalla as $pt)
                                    <option value="{{ $pt->id }}"
                                        {{ old("productos.$index.producto_talla_id") == $pt->id ? 'selected' : '' }}>
                                        [#{{ $pt->id }}] {{ $pt->producto->nombre }} - Talla: {{ $pt->talla }}
                                        ({{ $pt->stock }})
                                    </option>
                                @endforeach
                            </select>

                            <!-- Cantidad -->
                            <input type="number" name="productos[{{ $index }}][cantidad]" min="1"
                                class="col-span-1 p-2 rounded bg-gray-700 text-white border-gray-600" placeholder="Cantidad"
                                required>

                            <!-- Precio unitario -->
                            <input type="number" name="productos[{{ $index }}][precio_unitario]" min="0"
                                step="0.01" class="col-span-1 p-2 rounded bg-gray-700 text-white border-gray-600"
                                placeholder="Precio €" required>

                            <!-- Botón eliminar -->
                            <button type="button" class="btn-eliminar text-red-500 hover:text-red-700 text-lg"
                                onclick="eliminarFila(this)"
                                style="{{ count(old('productos') ?? []) <= 1 ? 'display:none;' : '' }}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <!-- Botón añadir producto -->
                <div class="mt-4">
                    <button type="button" id="btn-añadir-producto" onclick="añadirProducto()"
                        class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2 rounded transition-colors cursor-pointer">
                        <i class="fas fa-plus-circle mr-2"></i> Añadir producto
                    </button>
                </div>
            </div>

            <!-- Botones de acción -->
            <div class="mt-10 flex justify-between">
                <a href="{{ route('proveedores.index') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i> Volver
                </a>

                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer">
                    <i class="fas fa-save mr-2"></i> Registrar compra
                </button>
            </div>
        </form>
    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
@endsection

@section('scripts')
    <script>
        function eliminarFila(boton) {
            const fila = boton.closest('.producto-item');
            fila.remove();
        }

        function añadirProducto() {
            const container = document.getElementById('productos-container');
            const index = container.children.length;
            const nuevaFila = document.createElement('div');
            nuevaFila.className = 'producto-item grid grid-cols-5 gap-2 mb-2 items-center';

            nuevaFila.innerHTML = `
            <select name="productos[${index}][producto_talla_id]"
                class="col-span-2 p-2 rounded bg-gray-700 text-white border-gray-600" required>
                <option value="" disabled selected>Producto y talla</option>
                @foreach ($productosTalla as $pt)
                    <option value="{{ $pt->id }}">
                        [#{{ $pt->id }}] {{ $pt->producto->nombre }} - Talla: {{ $pt->talla }}
                    </option>
                @endforeach
            </select>

            <input type="number" name="productos[${index}][cantidad]" min="1"
                class="col-span-1 p-2 rounded bg-gray-700 text-white border-gray-600"
                placeholder="Cantidad" required>

            <input type="number" name="productos[${index}][precio_unitario]" min="0" step="0.01"
                class="col-span-1 p-2 rounded bg-gray-700 text-white border-gray-600"
                placeholder="Precio €" required>

            <button type="button" class="btn-eliminar text-red-500 hover:text-red-700 text-lg cursor-pointer" onclick="eliminarFila(this)">
                <i class="fas fa-trash-alt"></i>
            </button>
        `;

            container.appendChild(nuevaFila);
        }

        document.addEventListener('DOMContentLoaded', function() {
            function customSearchFn(value, choices) {
                const normalize = str => str.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
                const input = normalize(value);
                return choices.filter(choice => {
                    const choiceText = normalize(choice.label || choice.value);
                    return choiceText.includes(input);
                });
            }

            new Choices('#proveedor_id', {
                searchEnabled: true,
                itemSelectText: '',
                noResultsText: 'No se encontraron resultados',
                noChoicesText: 'No hay opciones disponibles',
                searchChoices: true,
                searchFields: ['label', 'value'],
                searchFn: customSearchFn,
            });
        });
    </script>
@endsection

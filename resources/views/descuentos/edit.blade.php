@extends('components.layout')

@section('title', 'Editar Descuento - Sportify')

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-8 flex items-center justify-center gap-3">
            <i class="fas fa-percent"></i>
            Editar Descuento
        </h1>

        <form action="{{ route('descuentos.update', $descuento->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Valor -->
                <div>
                    <label for="valor" class="block text-sm font-medium text-gray-300">Valor del Descuento (%)</label>
                    <div class="relative mt-2">
                        <input type="number" name="valor" id="valor" min="1" max="100"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 {{ $errors->has('valor') ? 'border border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                            placeholder="Introduce el porcentaje de descuento" value="{{ old('valor', $descuento->valor) }}"
                            required>
                        <i class="fas fa-percent absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('valor')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fecha de inicio -->
                <div>
                    <label for="fecha_inicio" class="block text-sm font-medium text-gray-300">Fecha de inicio</label>
                    <div class="relative mt-2">
                        <input type="text" name="fecha_inicio" id="fecha_inicio"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 {{ $errors->has('fecha_inicio') ? 'border border-red-500 ring-red-500' : '' }}"
                            value="{{ old('fecha_inicio', $descuento->fecha_inicio) }}"
                            placeholder="Selecciona la fecha de inicio" readonly required>
                        <i class="fas fa-calendar-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('fecha_inicio')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fecha de fin -->
                <div>
                    <label for="fecha_fin" class="block text-sm font-medium text-gray-300">Fecha de fin</label>
                    <div class="relative mt-2">
                        <input type="text" name="fecha_fin" id="fecha_fin"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 {{ $errors->has('fecha_fin') ? 'border border-red-500 ring-red-500' : '' }}"
                            value="{{ old('fecha_fin', $descuento->fecha_fin) }}" placeholder="Selecciona la fecha de fin"
                            readonly required>
                        <i class="fas fa-calendar-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('fecha_fin')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Añadir producto -->
                <div>
                    <label for="nuevo_producto_id" class="block text-sm font-medium text-gray-300">
                        Añadir nuevo producto al descuento
                    </label>
                    <div class="relative mt-2">
                        <select id="nuevo_producto_id" name="nuevo_producto_id"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border focus:outline-none 
            focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out 
            {{ $errors->has('nuevo_producto_id') ? 'border-red-500' : 'border-gray-600' }}">
                            <option value="">Selecciona un producto (déjalo vacío si no quieres cambiar el producto)</option>
                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}"
                                    {{ old('nuevo_producto_id') == $producto->id ? 'selected' : '' }}>
                                    [#{{ $producto->id }}] {{ $producto->nombre }} |
                                    {{ $producto->subcategoria->nombre }} | {{ $producto->fabricante->nombre }} |
                                    {{ number_format($producto->precio_total, 2) }}€
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('nuevo_producto_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-10 flex justify-between">
                <a href="{{ route('descuentos.index') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i> Volver
                </a>

                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer">
                    <i class="fas fa-save mr-2"></i> Guardar cambios
                </button>
            </div>
        </form>

        {{-- Lista de productos ya asociados al descuento --}}
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-orange-400 mb-4 flex items-center gap-2">
                <i class="fas fa-tags"></i> Productos en este descuento
            </h2>
            @if ($descuento->productos && $descuento->productos->count())
                <ul class="divide-y divide-gray-700">
                    @foreach ($descuento->productos as $producto)
                        <li class="py-3 flex justify-between items-center">
                            <span>
                                [#{{ $producto->id }}] {{ $producto->nombre }} |
                                {{ $producto->subcategoria->nombre }} | {{ $producto->fabricante->nombre }} |
                                {{ $producto->precio_total }}€
                            </span>
                            <form action="{{ route('descuentos.quitarProducto', [$descuento->id, $producto->id]) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-red-500 hover:text-red-700 transition duration-200 text-l cursor-pointer delete-btn"
                                    data-nombre="{{ $producto->nombre }}" data-source="los descuentos"
                                    data-titulo="¿Eliminar descuento?">
                                    <i class="fas fa-trash-alt mr-1"></i> Quitar
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-400">Este descuento no tiene productos asociados actualmente.</p>
            @endif
        </div>
    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
@endsection

@section('scripts')
    <script>
        flatpickr("#fecha_inicio", {
            locale: {
                firstDayOfWeek: 1,
                weekdays: {
                    shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                    longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                },
                months: {
                    shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                    longhand: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto',
                        'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                    ],
                },
            },
            allowInput: false,
            theme: "dark",
            onChange: function(selectedDates, dateStr, instance) {
                document.getElementById("fecha_inicio").value = instance.formatDate(selectedDates[0], "Y-m-d");
            }
        });

        flatpickr("#fecha_fin", {
            locale: {
                firstDayOfWeek: 1,
                weekdays: {
                    shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                    longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                },
                months: {
                    shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                    longhand: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto',
                        'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                    ],
                },
            },
            allowInput: false,
            theme: "dark",
            onChange: function(selectedDates, dateStr, instance) {
                document.getElementById("fecha_fin").value = instance.formatDate(selectedDates[0], "Y-m-d");
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            function normalizar(str) {
                return str.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
            }

            function busquedaSinTildes(value, choices) {
                const input = normalizar(value);
                return choices.filter(choice => {
                    const text = normalizar(choice.label || choice.value);
                    return text.includes(input);
                });
            }

            new Choices('#nuevo_producto_id', {
                searchEnabled: true,
                itemSelectText: '',
                noResultsText: 'No se encontraron resultados',
                noChoicesText: 'No hay productos disponibles',
                searchChoices: true,
                searchFields: ['label', 'value'],
                searchFn: busquedaSinTildes,
            });
        });
    </script>
@endsection

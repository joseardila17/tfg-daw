@extends('components.layout')

@section('title', 'Crear Productos - Sportify')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-8 flex items-center justify-center gap-3">
            <i class="fas fa-box"></i>
            Crear Producto
        </h1>

        <form action="{{ route('productos.storeCrud') }}" method="POST" enctype="multipart/form-data" x-data="{ tallas: @json(old('tallas', [])) }">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Nombre -->
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-300">Nombre</label>
                    <div class="relative mt-2">
                        <input type="text" id="nombre" name="nombre" required
                            placeholder="Ingresa el nombre del producto" value="{{ old('nombre') }}"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border {{ $errors->has('nombre') ? 'border-red-500' : 'border-gray-600' }} 
           focus:outline-none focus:ring-2 focus:ring-orange-500 
           transition duration-300 ease-in-out">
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
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border 
           focus:outline-none focus:ring-2 focus:ring-orange-500 
           transition duration-300 ease-in-out {{ $errors->has('fabricante_id') ? 'border-red-500' : 'border-gray-600' }}">
                            @foreach ($fabricantes as $fabricante)
                                <option value="{{ $fabricante->id }}"
                                    {{ old('fabricante_id') == $fabricante->id ? 'selected' : '' }}>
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

                <!-- Subcategoría -->
                <div>
                    <label for="subcategoria_id" class="block text-sm font-medium text-gray-300">Subcategoría</label>
                    <div class="relative mt-2">
                        <select id="subcategoria_id" name="subcategoria_id" required
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border 
           focus:outline-none focus:ring-2 focus:ring-orange-500 
           transition duration-300 ease-in-out {{ $errors->has('subcategoria_id') ? 'border-red-500' : 'border-gray-600' }}">
                            @foreach ($subcategorias as $categoria)
                                <option value="{{ $categoria->id }}"
                                    {{ old('subcategoria_id') == $categoria->id ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-th-large absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('subcategoria_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Descripción -->
                <div class="col-span-2">
                    <label for="descripcion" class="block text-sm font-medium text-gray-300">Descripción</label>
                    <div class="relative mt-2">
                        <textarea id="descripcion" name="descripcion" rows="4" required placeholder="Ingresa la descripción del producto"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border 
           focus:outline-none focus:ring-2 focus:ring-orange-500 resize-none 
           transition duration-300 ease-in-out {{ $errors->has('descripcion') ? 'border-red-500' : 'border-gray-600' }}">{{ old('descripcion') }}</textarea>
                        <i class="fas fa-align-left absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    @error('descripcion')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Subir imagen -->
                <div class="col-span-2">
                    <label for="imagen" class="block text-sm font-medium text-gray-300">Imagen del producto</label>
                    <div class="relative mt-2">
                        <input type="file" id="imagen" name="imagen" accept="image/*"
                            class="w-full p-3 bg-gray-700 text-white rounded-md border 
           {{ $errors->has('imagen') ? 'border-red-500' : 'border-gray-600' }}
           focus:outline-none focus:ring-2 focus:ring-orange-500 
           transition duration-300 ease-in-out">
                    </div>
                    @error('imagen')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Precio Base -->
                <div class="mt-4">
                    <label for="precio_base" class="block text-sm font-medium text-gray-300">Precio base (€)</label>
                    <input type="number" step="0.01" id="precio_base" name="precio_base" required
                        placeholder="Ingresa el precio base del producto" value="{{ old('precio_base') }}"
                        class="w-full p-3 bg-gray-700 text-white rounded-md border 
           {{ $errors->has('precio_base') ? 'border-red-500' : 'border-gray-600' }}
           focus:outline-none focus:ring-2 focus:ring-orange-500 
           transition duration-300 ease-in-out">
                    @error('precio_base')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- IVA -->
                <div class="mt-4">
                    <label for="iva" class="block text-sm font-medium text-gray-300">IVA (%)</label>
                    <input type="number" step="0.01" id="iva" name="iva" required
                        placeholder="Ingresa el IVA del producto" value="{{ old('iva') }}"
                        class="w-full p-3 bg-gray-700 text-white rounded-md border {{ $errors->has('iva') ? 'border-red-500' : 'border-gray-600' }}
           focus:outline-none focus:ring-2 focus:ring-orange-500 
           transition duration-300 ease-in-out">
                    @error('iva')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            @php
                $tallasAntiguas = old('tallas', [['tipo' => '', 'talla' => '', 'stock' => 0]]);
                $opcionesTallas = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'Único'];
            @endphp

            <div class="bg-gray-900 p-4 mt-6 rounded-lg text-white">
                <h3 class="text-lg font-semibold mb-4">Detalles por talla</h3>

                <div id="tallas-container">
                    @foreach ($tallasAntiguas as $index => $talla)
                        <div class="talla-item grid grid-cols-5 gap-2 mb-2 items-center"
                            data-talla="{{ $talla['talla'] }}">
                            {{-- Tipo --}}
                            <select name="tallas[{{ $index }}][tipo]"
                                class="tipo-select col-span-1 p-2 rounded bg-gray-700 text-white border-gray-600"
                                onchange="actualizarOpcionesTalla(this)" required>
                                <option value="" disabled {{ $talla['tipo'] === '' ? 'selected' : '' }}>Tipo
                                </option>
                                <option value="prenda" {{ $talla['tipo'] === 'prenda' ? 'selected' : '' }} selected>Prenda
                                </option>
                                <option value="calzado" {{ $talla['tipo'] === 'calzado' ? 'selected' : '' }}>Calzado
                                </option>
                                <option value="única" {{ $talla['tipo'] === 'única' ? 'selected' : '' }}>Único</option>
                            </select>
                            @error("tallas.$index.tipo")
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror

                            {{-- Talla --}}
                            <select name="tallas[{{ $index }}][talla]"
                                class="talla-select col-span-1 p-2 rounded bg-gray-700 text-white border-gray-600" required>
                                {{-- Opciones llenadas con JS --}}
                            </select>
                            @error("tallas.$index.talla")
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror

                            {{-- Stock --}}
                            <input type="number" name="tallas[{{ $index }}][stock]"
                                class="col-span-2 p-2 rounded bg-gray-700 text-white border-gray-600" placeholder="Stock"
                                min="0" value="{{ $talla['stock'] > 0 ? $talla['stock'] : '' }}" required>
                            @error("tallas.$index.stock")
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror

                            {{-- Botón eliminar --}}
                            <button type="button" class="btn-eliminar text-red-500 hover:text-red-700 text-lg"
                                onclick="eliminarFila(this)"
                                style="{{ count($tallasAntiguas) <= 1 ? 'display:none;' : '' }}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    <button type="button" id="btn-añadir-talla" onclick="añadirTalla()"
                        class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2 rounded transition-colors cursor-pointer">
                        <i class="fas fa-plus-circle mr-2"></i> Añadir talla
                    </button>
                </div>
            </div>

            <div class="mt-10 flex justify-between">
                <a href="{{ route('productos.indexCrud') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i> Volver
                </a>

                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer">
                    <i class="fas fa-plus mr-2"></i> Crear producto
                </button>
            </div>
        </form>
    </div>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
@endsection

@section('scripts')
    <script>
        const tallasSeleccionadas = @json(array_column($tallasAntiguas, 'talla'));

        let contadorTallas = {{ count($tallasAntiguas) }};
        const opcionesPorTipo = {
            prenda: ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
            calzado: ['36', '37', '38', '39', '40', '41', '42', '43', '44'],
            única: ['único']
        };

        // Llenar las tallas ya cargadas (iniciales)
        document.addEventListener('DOMContentLoaded', function() {
            const items = document.querySelectorAll('.talla-item');
            items.forEach((item, index) => {
                const tipoSelect = item.querySelector('select[name$="[tipo]"]');
                const tallaSelect = item.querySelector('.talla-select');
                const seleccionada = tallasSeleccionadas[index] || '';

                if (tipoSelect && tallaSelect) {
                    actualizarOpcionesTalla(tipoSelect, tallaSelect, seleccionada);
                }
            });

            actualizarBotonesEliminar();
        });

        function actualizarOpcionesTalla(selectTipo, selectTalla = null, seleccionada = '') {
            const tipo = selectTipo.value;
            const parent = selectTipo.closest('.talla-item');
            const tallaSelect = selectTalla || parent.querySelector('.talla-select');

            tallaSelect.innerHTML = '<option value="" disabled>Selecciona talla</option>';

            if (opcionesPorTipo[tipo]) {
                opcionesPorTipo[tipo].forEach(opcion => {
                    const opt = document.createElement('option');
                    opt.value = opcion;
                    opt.textContent = opcion;
                    if (opcion === seleccionada) opt.selected = true;
                    tallaSelect.appendChild(opt);
                });
            }

            // Lógica para tipo "única"
            if (tipo === 'única') {
                const todasLasFilas = document.querySelectorAll('.talla-item');

                // Si hay más de una fila, eliminar todas excepto la actual
                todasLasFilas.forEach(fila => {
                    if (fila !== parent) {
                        fila.remove();
                    }
                });
            }

            actualizarBotonesEliminar();
            comprobarTipoUnica();
        }

        function añadirTalla() {
            const contenedor = document.getElementById('tallas-container');

            const div = document.createElement('div');
            div.className = 'grid grid-cols-5 gap-2 mb-2 items-center talla-item';

            // Tipo
            const selectTipo = document.createElement('select');
            selectTipo.name = `tallas[${contadorTallas}][tipo]`;
            selectTipo.required = true;
            selectTipo.className = 'col-span-1 p-2 rounded bg-gray-700 text-white border-gray-600';
            selectTipo.innerHTML = `
            <option value="" disabled selected>Tipo</option>
    <option value="prenda">Prenda</option>
    <option value="calzado">Calzado</option>
    <option value="única">Única</option>
        `;
            selectTipo.onchange = () => actualizarOpcionesTalla(selectTipo);

            // Talla
            const selectTalla = document.createElement('select');
            selectTalla.name = `tallas[${contadorTallas}][talla]`;
            selectTalla.className = 'col-span-1 p-2 rounded bg-gray-700 text-white border-gray-600 talla-select';
            selectTalla.required = true;
            selectTalla.innerHTML = '<option value="" disabled selected>Selecciona talla</option>';

            // Stock
            const inputStock = document.createElement('input');
            inputStock.type = 'number';
            inputStock.name = `tallas[${contadorTallas}][stock]`;
            inputStock.placeholder = 'Stock';
            inputStock.min = 0;
            inputStock.required = true;
            inputStock.className = 'col-span-2 p-2 rounded bg-gray-700 text-white border-gray-600';

            // Botón eliminar
            const boton = document.createElement('button');
            boton.type = 'button';
            boton.className = 'text-red-500 hover:text-red-700 text-lg cursor-pointer eliminar-btn';
            boton.innerHTML = '<i class="fas fa-trash-alt"></i>';
            boton.onclick = () => eliminarTalla(boton);

            div.appendChild(selectTipo);
            div.appendChild(selectTalla);
            div.appendChild(inputStock);
            div.appendChild(boton);

            contenedor.appendChild(div);

            contadorTallas++;
            actualizarBotonesEliminar();
        }

        function eliminarTalla(boton) {
            const items = document.querySelectorAll('.talla-item');
            if (items.length <= 1) return; // No permitir eliminar si es la única

            boton.closest('.talla-item').remove();
            actualizarBotonesEliminar();
            comprobarTipoUnica(); // <- IMPORTANTE
        }

        function actualizarBotonesEliminar() {
            const items = document.querySelectorAll('.talla-item');
            const botones = document.querySelectorAll('.eliminar-btn');

            if (items.length <= 1) {
                botones.forEach(boton => {
                    boton.style.display = 'none';
                });
            } else {
                botones.forEach(boton => {
                    boton.style.display = '';
                });
            }
        }

        function comprobarTipoUnica() {
            const tipos = Array.from(document.querySelectorAll('select[name$="[tipo]"]')).map(s => s.value);
            const botonAñadir = document.getElementById('btn-añadir-talla');

            if (tipos.includes('única')) {
                botonAñadir.style.display = 'none';
            } else {
                botonAñadir.style.display = 'inline-block';
            }
        }
    </script>
@endsection

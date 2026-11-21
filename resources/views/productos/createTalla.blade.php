@extends('components.layout')

@section('title', 'Añadir Talla a Producto - Sportify')

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-8 flex items-center justify-center gap-3">
            <i class="fas fa-plus-circle text-orange-500 text-2xl"></i>
            Añadir Talla a Producto
        </h1>

        <form action="{{ route('productos.storeTallaCrud') }}" method="POST" x-data="{ tallas: {!! json_encode(old('tallas', [['tipo' => '', 'talla' => '', 'stock' => 0]])) !!} }">
            @csrf

            <!-- Producto existente -->
            <div class="mb-6">
                <label for="producto_id" class="block text-sm font-medium text-gray-300">Selecciona un producto</label>
                <div class="relative mt-2">
                    <select id="producto_id" name="producto_id" required
                        class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border 
            focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out 
            {{ $errors->has('producto_id') ? 'border-red-500' : 'border-gray-600' }}">
                        <option value="" disabled selected>Elige un producto</option>
                        @foreach ($productos as $producto)
                            <option value="{{ $producto->id }}" {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                                [#{{ $producto->id }}] {{ $producto->nombre }} | {{ $producto->descripcion }} |
                                {{ $producto->subcategoria->nombre }} | {{ $producto->fabricante->nombre }} |
                                {{ number_format($producto->precio_total, 2) }}€
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('producto_id')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-gray-900 p-4 mt-4 rounded-lg text-white">
                <h3 class="text-lg font-semibold mb-4">Detalles por talla</h3>

                <div id="tallas-container">
                    @foreach (old('tallas', [['tipo' => '', 'talla' => '', 'stock' => 0]]) as $index => $talla)
                        <div class="talla-item grid grid-cols-5 gap-2 mb-2 items-center">
                            <!-- Tipo -->
                            <select name="tallas[{{ $index }}][tipo]"
                                class="col-span-1 p-2 rounded bg-gray-700 text-white border-gray-600"
                                onchange="actualizarOpcionesTalla(this)" required>
                                <option value="" disabled {{ $talla['tipo'] === '' ? 'selected' : '' }}>Tipo</option>
                                <option value="prenda" {{ $talla['tipo'] === 'prenda' ? 'selected' : '' }}>Prenda</option>
                                <option value="calzado" {{ $talla['tipo'] === 'calzado' ? 'selected' : '' }}>Calzado
                                </option>
                                <option value="única" {{ $talla['tipo'] === 'única' ? 'selected' : '' }}>Único</option>
                            </select>

                            <!-- Talla -->
                            <select name="tallas[{{ $index }}][talla]"
                                class="col-span-1 p-2 rounded bg-gray-700 text-white border-gray-600" required>
                            </select>

                            <!-- Stock -->
                            <input type="number" name="tallas[{{ $index }}][stock]"
                                class="col-span-1 p-2 rounded bg-gray-700 text-white border-gray-600" placeholder="Stock"
                                min="1" required>

                            <!-- Botón eliminar -->
                            <button type="button" class="btn-eliminar text-red-500 hover:text-red-700 text-lg"
                                onclick="eliminarFila(this)"
                                style="{{ count(old('tallas') ?? []) <= 1 ? 'display:none;' : '' }}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <!-- Botón añadir talla -->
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
                    <i class="fas fa-plus mr-2"></i> Crear talla de producto
                </button>
            </div>
        </form>
    </div>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
@endsection

@section('scripts')
    <script>
        const opcionesPorTipo = {
            prenda: ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
            calzado: ['36', '37', '38', '39', '40', '41', '42', '43', '44'],
            única: ['único']
        };

        // Para que funcione correctamente el índice de tallas nuevas
        let contadorTallas = document.querySelectorAll('.talla-item').length;

        document.addEventListener('DOMContentLoaded', function() {
            const items = document.querySelectorAll('.talla-item');

            items.forEach((item, index) => {
                const tipoSelect = item.querySelector('select[name$="[tipo]"]');
                const tallaSelect = item.querySelector('select[name$="[talla]"]');

                if (tipoSelect && tallaSelect) {
                    const valorSeleccionado = "{{ old('tallas.' . $index . '.talla') }}";
                    actualizarOpcionesTalla(tipoSelect, tallaSelect, valorSeleccionado);
                }
            });

            actualizarBotonesEliminar();
            comprobarTipoUnica();
        });

        function actualizarOpcionesTalla(selectTipo, selectTalla = null, seleccionada = '') {
            const tipo = selectTipo.value;
            const parent = selectTipo.closest('.talla-item');
            const tallaSelect = selectTalla || parent.querySelector('select[name$="[talla]"]');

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

            if (tipo === 'única') {
                // Eliminar todas las filas excepto la actual
                document.querySelectorAll('.talla-item').forEach(fila => {
                    if (fila !== parent) fila.remove();
                });
                contadorTallas = 1;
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
            selectTalla.required = true;
            selectTalla.className = 'col-span-1 p-2 rounded bg-gray-700 text-white border-gray-600';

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
            comprobarTipoUnica();
        }

        function eliminarTalla(boton) {
            const items = document.querySelectorAll('.talla-item');
            if (items.length <= 1) return;
            boton.closest('.talla-item').remove();
            actualizarBotonesEliminar();
            comprobarTipoUnica();
        }

        function actualizarBotonesEliminar() {
            const items = document.querySelectorAll('.talla-item');
            const botones = document.querySelectorAll('.eliminar-btn');

            botones.forEach(boton => {
                boton.style.display = (items.length <= 1) ? 'none' : '';
            });
        }

        function comprobarTipoUnica() {
            const tipos = Array.from(document.querySelectorAll('select[name$="[tipo]"]')).map(s => s.value);
            const botonAñadir = document.getElementById('btn-añadir-talla');
            botonAñadir.style.display = tipos.includes('única') ? 'none' : 'inline-block';
        }

        document.addEventListener('DOMContentLoaded', function() {
            function normalizar(str) {
                return str.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
            }

            function busquedaSinTildes(value, choices) {
                const input = normalizar(value);
                return choices.filter(choice => {
                    const texto = normalizar(choice.label || choice.value);
                    return texto.includes(input);
                });
            }

            new Choices('#producto_id', {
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

@extends('components.layout')

@section('title', 'Detalles del producto ' . $producto->nombre . ' - Sportify')

@section('content')
    <div class="container mx-auto px-4 py-10 text-white">
        <div class="max-w-7xl mx-auto px-6 py-10">
            <div class="grid md:grid-cols-2 gap-12">
                <!-- Imagen producto -->
                <div class="relative group w-full max-w-[650px] h-[600px] overflow-hidden rounded-lg shadow-lg mx-auto">
                    <img src="{{ asset('images/productos/' . $producto->imagen) }}"
                        alt="Imagen del producto: {{ $producto->nombre }}"
                        class="w-full h-full object-cover transition-transform duration-200 ease-out scale-100 group-hover:scale-150 transform origin-center cursor-zoom-in"
                        id="zoom-image">
                </div>

                <!-- Info producto -->
                <section class="flex flex-col justify-center space-y-6 text-gray-300">
                    <h2
                        class="text-xl sm:text-2xl font-bold text-orange-400 uppercase tracking-wider border-l-4 border-orange-500 pl-4 mb-4">
                        Detalles del producto
                    </h2>

                    <h1
                        class="text-3xl sm:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-orange-400 via-pink-500 to-yellow-400 tracking-tight leading-tight drop-shadow">
                        {{ $producto->nombre }}
                    </h1>

                    <!-- Calificación promedio -->
                    @if ($producto->resenas_count > 0)
                        <div class="flex items-center space-x-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <i
                                    class="fas fa-star {{ $i <= $producto->promedio_calificacion ? 'text-yellow-400' : 'text-gray-500' }}"></i>
                            @endfor
                            <span class="text-sm text-gray-400">({{ $producto->resenas_count }} reseñas)</span>
                        </div>
                    @endif

                    <div class="flex flex-wrap gap-4 text-sm sm:text-base">
                        <a href="{{ route('productos.index', ['fabricante' => $producto->fabricante->id]) }}"
                            class="bg-gray-800 hover:bg-gray-700 px-4 py-1 rounded-full transition-colors duration-200">
                            Marca: <span class="font-semibold text-orange-400">{{ $producto->fabricante->nombre }}</span>
                        </a>

                        <a href="{{ route('productos.index', ['categoria' => $producto->subcategoria->categoria->id]) }}"
                            class="bg-gray-800 hover:bg-gray-700 px-4 py-1 rounded-full transition-colors duration-200">
                            Categoría: <span
                                class="font-semibold text-orange-400">{{ $producto->subcategoria->categoria->nombre }} -
                                {{ $producto->subcategoria->nombre }}</span>
                        </a>
                    </div>

                    <p class="leading-relaxed text-gray-400 max-w-prose">{{ $producto->descripcion }}</p>

                    @php $precioConDescuento = $producto->getPrecioConDescuentoAttribute(); @endphp

                    <!-- Precio -->
                    <div>
                        @if ($precioConDescuento < $producto->precio_total)
                            <div class="flex items-center space-x-4">
                                <p class="text-3xl font-extrabold text-red-500">
                                    {{ number_format($precioConDescuento, 2) }} €
                                </p>
                                <p class="text-gray-500 line-through text-lg">
                                    {{ number_format($producto->precio_total, 2) }} €
                                </p>
                                <span
                                    class="inline-block bg-red-600 text-white text-xs font-bold rounded-full px-3 py-1 select-none">
                                    -{{ round(100 - ($precioConDescuento / $producto->precio_total) * 100) }}%
                                </span>
                            </div>
                        @else
                            <p class="text-3xl font-extrabold text-orange-400">
                                {{ number_format($producto->precio_total, 2) }} €
                            </p>
                        @endif
                    </div>

                    <!-- Seguridad -->
                    <div class="flex items-center gap-2 text-green-400 text-sm">
                        <i class="fas fa-shield-alt"></i>
                        <span>Compra segura - Garantía de devolución</span>
                    </div>

                    <!-- Selección talla -->
                    @php
                        $stockTotal = $producto->productos_tallas->sum('stock');
                        $tallaUnica =
                            $producto->productos_tallas->count() === 1 ? $producto->productos_tallas->first() : null;
                    @endphp

                    <div class="space-y-2">
                        @if ($producto->productos_tallas->count() > 1)
                            <label for="talla" class="block text-sm font-medium text-gray-400">Selecciona talla</label>
                            <select id="talla" name="talla" form="form-carrito" required
                                class="w-full bg-gray-700 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-orange-500 transition">
                                @foreach ($producto->productos_tallas as $talla)
                                    <option value="{{ $talla->talla }}">{{ Str::ucfirst($talla->talla) }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="hidden" name="talla" value="{{ $tallaUnica->talla ?? 'único' }}"
                                form="form-carrito" />
                            <p class="text-gray-400">
                                Talla: <span class="font-semibold text-white">{{ Str::ucfirst($tallaUnica->talla) }}</span>
                            </p>
                        @endif
                    </div>

                    <!-- Stock y cantidad -->
                    <div class="space-y-1">
                        <p id="stock-total-mensaje" class="text-sm font-semibold text-yellow-400 mt-2"></p>

                        <p class="text-sm text-gray-400">
                            Stock disponible para la talla seleccionada:
                            <span id="stock-talla" class="font-semibold text-white ml-1"></span>
                        </p>
                        <p id="stock-mensaje" class="text-sm font-semibold text-red-400"></p>

                        <label for="cantidad" class="block text-sm font-medium text-gray-400 mt-4">Cantidad</label>
                        <input type="number" id="cantidad" name="cantidad" form="form-carrito" value="1"
                            min="1" max="{{ $stockTotal }}" required
                            class="w-24 rounded-3xl bg-gray-700 text-white px-5 py-2 focus:ring-2 focus:ring-orange-500 transition" />
                        @error('cantidad')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Botones acción -->
                    <div class="flex flex-wrap gap-4 mt-6">
                        <form method="POST" action="{{ route('carrito.agregar', $producto->id) }}" id="form-carrito"
                            class="flex-grow sm:flex-grow-0">
                            @csrf
                            <button type="submit" id="boton-carrito" title="Añadir al carrito"
                                aria-label="Agregar al carrito"
                                class="w-full sm:w-auto flex items-center justify-center gap-3 bg-orange-500 hover:bg-orange-600 active:bg-orange-700 disabled:cursor-not-allowed disabled:opacity-50 text-white font-semibold rounded-full px-8 py-3 shadow-lg transition focus:outline-none focus:ring-4 focus:ring-orange-400 cursor-pointer">
                                <i class="fas fa-cart-plus text-lg"></i> Añadir al carrito
                            </button>
                        </form>

                        <form method="POST" action="{{ route('lista-deseos.agregar', $producto->id) }}"
                            class="flex-grow sm:flex-grow-0">
                            @csrf
                            <button type="submit" title="Añadir a la lista de deseos"
                                aria-label="Agregar a la lista de deseos"
                                class="w-full sm:w-auto flex items-center justify-center gap-3 bg-pink-600 hover:bg-pink-700 active:bg-pink-800 text-white font-semibold rounded-full px-8 py-3 shadow-lg transition focus:outline-none focus:ring-4 focus:ring-pink-500 cursor-pointer">
                                <i class="fas fa-heart text-lg"></i> Añadir a deseos
                            </button>
                        </form>
                    </div>
                </section>
            </div>
        </div>

        <!-- Reseñas -->
        @if ($producto->resenas->count() > 0)
            <!-- Reseñas -->
            <section class="mt-16">
                <h2
                    class="text-2xl sm:text-3xl font-bold text-orange-400 uppercase tracking-wider border-l-4 border-orange-500 pl-4 mb-8">
                    Reseñas
                </h2>

                @php
                    $totalResenas = $resenas->total();
                    $promedio = $totalResenas > 0 ? round($producto->resenas()->avg('calificacion'), 1) : 0;
                @endphp

                @if ($totalResenas > 0)
                    <!-- Calificación promedio -->
                    <div class="flex items-center gap-3 mb-8">
                        <div class="flex text-yellow-400 text-xl">
                            @for ($i = 1; $i <= 5; $i++)
                                <i
                                    class="fas fa-star {{ $i <= floor($promedio) ? 'text-yellow-400' : 'text-gray-600' }}"></i>
                            @endfor
                            @if ($promedio - floor($promedio) >= 0.5)
                                <i class="fas fa-star-half-alt text-yellow-400"></i>
                            @endif
                        </div>
                        <span class="text-white text-base font-semibold">
                            {{ $promedio }} / 5 · basado en {{ $totalResenas }}
                            reseña{{ $totalResenas > 1 ? 's' : '' }}
                        </span>
                    </div>

                    <!-- Listado reseñas -->
                    <div class="space-y-8">
                        @foreach ($resenas as $resena)
                            <article class="bg-gray-800 rounded-xl shadow-lg p-6 w-full break-words">
                                <header class="flex justify-between items-start mb-4">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-12 h-12 rounded-full bg-orange-500 flex items-center justify-center font-bold text-white text-xl select-none">
                                            {{ strtoupper(substr($resena->usuario->nombre, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-white font-semibold leading-none">{{ $resena->usuario->nombre }}
                                            </p>
                                            <time datetime="{{ $resena->fecha->toDateString() }}"
                                                class="text-gray-400 text-sm">
                                                {{ $resena->fecha->translatedFormat('d \d\e F \d\e Y') }}
                                            </time>
                                        </div>
                                    </div>

                                    @auth
                                        @if (auth()->id() === $resena->usuario_id)
                                            <form action="{{ route('resenas.destroy', $resena) }}" method="POST"
                                                class="inline-block delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="delete-btn bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded mt-4 cursor-pointer"
                                                    data-nombre="tu reseña" data-source="este producto"
                                                    data-titulo="¿Eliminar reseña?" aria-label="Eliminar esta reseña"
                                                    title="Eliminar reseña">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </header>

                                <div class="flex mb-3 text-yellow-400 text-lg">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                            class="fas fa-star {{ $i <= $resena->calificacion ? 'text-yellow-400' : 'text-gray-600' }}"></i>
                                    @endfor
                                </div>

                                <p class="text-gray-300 leading-relaxed break-words">
                                    {{ $resena->comentario }}
                                </p>
                            </article>
                        @endforeach
                    </div>

                    <!-- Paginación -->
                    <div class="mt-10">
                        {{ $resenas->links('pagination::tailwind') }}
                    </div>
                @else
                    <p class="text-gray-300 text-lg sm:text-xl leading-relaxed break-words">
                        Este producto aún no tiene reseñas.<br class="hidden sm:inline" />
                        <span class="text-orange-400 font-semibold">¡Sé el primero en compartir tu experiencia!</span>
                    </p>
                @endif
            </section>
        @else
            <section class="mt-16">
                <h2
                    class="text-2xl sm:text-3xl font-bold text-orange-400 uppercase tracking-wider border-l-4 border-orange-500 pl-4 mb-8">
                    Reseñas
                </h2>
                <p class="text-gray-300 text-lg sm:text-xl leading-relaxed break-words">
                    Este producto aún no tiene reseñas.<br class="hidden sm:inline" />
                    <span class="text-orange-400 font-semibold">¡Sé el primero en compartir tu experiencia!</span>
                </p>
            </section>
        @endif

        @auth
            <div id="form-resena" class="mt-12">
                <h2
                    class="text-2xl sm:text-3xl font-bold text-orange-400 uppercase tracking-wider border-l-4 border-orange-500 pl-4 mb-8">
                    Añadir una reseña
                </h2>

                <form method="POST" action="{{ route('resenas.store', $producto->id) }}" x-data="{ rating: {{ old('calificacion', 0) }}, hoverRating: 0, submitting: false }"
                    @submit.prevent="submitting = true; $event.target.submit()">
                    @csrf

                    <!-- Calificación -->
                    <div class="mb-6">
                        <label for="calificacion" class="block text-sm text-gray-300 mb-1">Calificación:</label>
                        <div class="flex items-center space-x-1 text-2xl">
                            @for ($i = 1; $i <= 5; $i++)
                                <div class="cursor-pointer transition-colors duration-200"
                                    :class="{
                                        'text-yellow-400': hoverRating >= {{ $i }} || (!hoverRating &&
                                            rating >= {{ $i }}),
                                        'text-gray-500': hoverRating < {{ $i }} && rating <
                                            {{ $i }}
                                    }"
                                    @mouseover="hoverRating = {{ $i }}" @mouseleave="hoverRating = 0"
                                    @click="rating = {{ $i }}"
                                    title="{{ $i }} estrella{{ $i > 1 ? 's' : '' }}"
                                    aria-label="Seleccionar {{ $i }} estrella{{ $i > 1 ? 's' : '' }}">
                                    <i class="fas fa-star"></i>
                                </div>
                            @endfor
                        </div>
                        <input type="hidden" name="calificacion" :value="rating" required>

                        @error('calificacion')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Comentario -->
                    <div class="mb-6">
                        <label for="comentario" class="block text-sm text-gray-300 mb-1">Comentario:</label>
                        <textarea name="comentario" id="comentario" rows="4" required placeholder="Escribe tu reseña aquí..."
                            class="w-full p-4 bg-gray-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 resize-none @error('comentario') border border-red-500 @enderror">{{ old('comentario') }}</textarea>
                        @error('comentario')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-semibold text-base transition disabled:opacity-50 cursor-pointer"
                        title="Enviar tu reseña" :disabled="submitting">
                        <i class="fas fa-paper-plane"></i>
                        Enviar reseña
                    </button>
                </form>
            </div>
        @endauth

        @if (count($relacionados) > 0)
            <section class="mt-20">
                <h2
                    class="text-2xl sm:text-3xl font-bold text-orange-400 uppercase tracking-wider border-l-4 border-orange-500 pl-4 mb-8">
                    Productos relacionados
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
                    @foreach ($relacionados as $rel)
                        <a href="{{ route('productos.show', $rel->id) }}" title="Ver más sobre {{ $rel->nombre }}"
                            class="group bg-gray-800 hover:bg-gray-700 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition duration-300 flex flex-col">

                            <div class="relative">
                                <img src="{{ asset('images/productos/' . $rel->imagen) }}" alt="{{ $rel->nombre }}"
                                    class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300 ease-in-out">
                            </div>

                            <div class="p-4 flex flex-col flex-grow justify-between">
                                <h3 class="text-white font-semibold text-lg mb-1 truncate" title="{{ $rel->nombre }}">
                                    {{ $rel->nombre }}
                                </h3>

                                @php
                                    $precioDescuento = $rel->getPrecioConDescuentoAttribute();
                                @endphp

                                <div class="mt-1">
                                    <span class="text-lg font-bold text-orange-400">
                                        {{ number_format($precioDescuento, 2) }} €
                                    </span>

                                    @if ($precioDescuento < $rel->precio_total)
                                        <span class="ml-2 text-sm line-through text-gray-400">
                                            {{ number_format($rel->precio_total, 2) }} €
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const image = document.getElementById('zoom-image');
            const container = image.parentElement;

            container.addEventListener('mousemove', (e) => {
                const rect = container.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;

                image.style.transformOrigin = `${x}% ${y}%`;
            });

            container.addEventListener('mouseleave', () => {
                image.style.transformOrigin = 'center';
            });

            const selectTalla = document.getElementById('talla');
            const stockTexto = document.getElementById('stock-talla');
            const stockMensaje = document.getElementById('stock-mensaje');
            const botonCarrito = document.getElementById('boton-carrito');
            const inputCantidad = document.getElementById('cantidad');

            // Objeto con stock por talla (mapa talla => stock)
            const tallas = @json($producto->productos_tallas->mapWithKeys(fn($t) => [$t->talla => $t->stock]));

            // Ejemplo de objeto tallas, normalmente ya lo tienes definido
            // const tallas = { 'S': 3, 'M': 5, 'L': 2, 'XL': 0 };

            function actualizarStock(tallaSeleccionada) {
                const stock = tallas[tallaSeleccionada] ?? 0;
                stockTexto.textContent = stock + ' unidades';

                if (stock <= 0) {
                    stockMensaje.textContent = 'Producto agotado';
                    stockMensaje.classList.add('text-red-500');
                    stockMensaje.classList.remove('text-yellow-500');
                    botonCarrito.disabled = true;
                    inputCantidad.disabled = true;
                } else if (stock > 0 && stock <= 5) {
                    stockMensaje.textContent = '¡Últimas unidades disponibles!';
                    stockMensaje.classList.remove('text-red-500');
                    stockMensaje.classList.add('text-yellow-500');
                    botonCarrito.disabled = false;
                    inputCantidad.disabled = false;

                    inputCantidad.max = stock;
                    if (parseInt(inputCantidad.value) > stock) {
                        inputCantidad.value = stock;
                    }
                } else {
                    stockMensaje.textContent = '';
                    stockMensaje.classList.remove('text-red-500', 'text-yellow-500');
                    botonCarrito.disabled = false;
                    inputCantidad.disabled = false;

                    inputCantidad.max = stock;
                    if (parseInt(inputCantidad.value) > stock) {
                        inputCantidad.value = stock;
                    }
                }

                // Calcular stock total sumando todas las tallas
                const stockTotal = Object.values(tallas).reduce((acc, val) => acc + val, 0);
                const stockTotalMensaje = document.getElementById('stock-total-mensaje');

                stockTotalMensaje.textContent = `Stock total disponible: ${stockTotal} unidades`;
            }

            if (selectTalla) {
                // Para productos con varias tallas
                selectTalla.addEventListener('change', function() {
                    actualizarStock(this.value);
                });

                // Mostrar stock inicial
                actualizarStock(selectTalla.value);
            } else {
                // Para productos con talla única
                const tallaUnica = "{{ $tallaUnica->talla ?? 'único' }}";
                actualizarStock(tallaUnica);
            }

            // También controlar el input cantidad para desactivar botón si cantidad es 0 o inválida
            inputCantidad.addEventListener('input', function() {
                const cantidad = parseInt(this.value) || 0;
                if (cantidad <= 0 || cantidad > parseInt(this.max)) {
                    botonCarrito.disabled = true;
                } else {
                    // Solo habilitar si hay stock
                    const tallaActual = selectTalla ? selectTalla.value :
                        "{{ $tallaUnica->talla ?? 'único' }}";
                    if ((tallas[tallaActual] ?? 0) > 0) {
                        botonCarrito.disabled = false;
                    }
                }
            });
        });
    </script>

    @if ($errors->has('comentario') || $errors->has('calificacion'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const formulario = document.getElementById('form-resena');
                if (formulario) {
                    const yOffset = -200;
                    const y = formulario.getBoundingClientRect().top + window.pageYOffset + yOffset;

                    window.scrollTo({
                        top: y,
                        behavior: 'smooth'
                    });
                }
            });
        </script>
    @endif
@endsection

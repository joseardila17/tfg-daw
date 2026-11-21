@props(['productos'])

<section class="my-16 bg-gradient-to-br from-gray-800/70 via-gray-900/70 to-gray-800/70 rounded-2xl shadow-inner backdrop-blur-sm px-4 py-10">
    <h2 class="text-4xl sm:text-5xl font-extrabold text-center text-white mb-14">
        <span class="inline-block border-b-4 border-orange-500 pb-2 text-shadow-orange">
            <i class="fas fa-tag text-orange-400 mr-3"></i>
            Productos en Oferta
        </span>
    </h2>

    @if ($productos->isEmpty())
        <p class="text-center text-lg text-gray-400 italic mt-10">
            <i class="fas fa-box-open text-gray-500 mr-2"></i>
            No hay productos en oferta en este momento.
        </p>
    @else
        <div class="text-center mb-8">
            <p
                class="text-2xl text-orange-400 font-semibold italic flex justify-center items-center gap-3 animate-pulse">
                <i class="fas fa-fire text-orange-500 text-2xl"></i>
                ¡Aprovecha nuestras ofertas limitadas!
            </p>
        </div>

        <div class="relative">
            <!-- Swiper container -->
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    @foreach ($productos as $producto)
                        <div title="Al quitar el ratón, el carrusel volverá a moverse automáticamente"
                            class="swiper-slide w-[320px] sm:w-[350px] bg-gray-700 rounded-lg overflow-hidden shadow-lg shadow-gray-900/30 transition-transform relative border border-gray-600 cursor-grab animate-fade-in-up">
                            <div class="relative">
                                <img src="{{ asset('images/productos/' . $producto->imagen) }}"
                                    alt="Imagen de {{ $producto->nombre }}" class="w-full h-56 object-cover"
                                    loading="lazy">

                                @if ($producto->getPrecioConDescuentoAttribute() < $producto->precio_total)
                                    <span
                                        class="absolute top-2 left-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full shadow animate-pulse z-10">
                                        🔥 ¡Oferta!
                                    </span>
                                @endif
                            </div>

                            <div class="p-5 space-y-3">
                                <h3
                                    class="text-lg font-extrabold text-white tracking-tight hover:text-orange-400 transition-colors duration-300">
                                    {{ $producto->nombre }}
                                </h3>

                                <div class="space-y-1">
                                    <div class="text-sm text-gray-300 flex flex-col gap-1">
                                        <span class="bg-gray-700 px-2 py-1 rounded-md inline-block w-fit">
                                            <i class="fas fa-folder-open mr-1 text-orange-400"></i>
                                            Categoría:
                                            {{ $producto->subcategoria->categoria->nombre ?? 'Sin categoría' }}
                                        </span>
                                        <span class="bg-gray-700 px-2 py-1 rounded-md inline-block w-fit">
                                            <i class="fas fa-layer-group mr-1 text-orange-300"></i>
                                            Subcategoría: {{ $producto->subcategoria->nombre ?? 'Sin categoría' }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Precio -->
                                <div>
                                    @if ($producto->getPrecioConDescuentoAttribute() < $producto->precio_total)
                                        <p class="text-red-400 font-semibold">
                                            Ahorra:
                                            -{{ round(100 - ($producto->getPrecioConDescuentoAttribute() / $producto->precio_total) * 100) }}%
                                        </p>
                                        <p class="text-2xl text-orange-400 font-bold">
                                            {{ number_format($producto->getPrecioConDescuentoAttribute(), 2) }} €
                                        </p>
                                        <p class="text-sm text-gray-500 line-through">
                                            {{ number_format($producto->precio_total, 2) }} €
                                        </p>
                                    @else
                                        <p class="text-2xl text-orange-400 font-bold">
                                            {{ number_format($producto->precio_total, 2) }} €
                                        </p>
                                    @endif
                                </div>

                                @php
                                    $promedio = round($producto->resenas->avg('calificacion'), 1);
                                @endphp

                                <!-- Calificación real con promedio -->
                                <div class="flex items-center gap-2 text-yellow-400 mb-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                            class="fas fa-star {{ $i <= $promedio ? 'text-yellow-400' : 'text-gray-600' }}"></i>
                                    @endfor
                                    <span class="text-sm text-gray-300 ml-1">({{ $promedio }} / 5)</span>
                                </div>

                                @if ($producto->resenas->count() > 0)
                                    <p class="text-xs text-gray-500">
                                        Basado en {{ $producto->resenas->count() }}
                                        {{ Str::plural('reseña', $producto->resenas->count()) }}
                                    </p>
                                @else
                                    <p class="text-xs text-gray-500 italic">Sin reseñas aún</p>
                                @endif

                                <a href="{{ route('productos.show', $producto) }}"
                                    aria-label="Ver más sobre {{ $producto->nombre }}"
                                    class="boton-ver-mas group block mt-4 bg-orange-500 hover:bg-orange-600 text-white py-2 px-4 rounded-lg text-center transition duration-300 ease-in-out transform hover:scale-105"
                                    title="Ver más sobre {{ $producto->nombre }}">
                                    Ver más
                                    <i
                                        class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</section>

<style>
    .text-shadow-orange {
        text-shadow: 0 0 8px rgba(255, 165, 0, 0.5);
    }

    .swiper-slide:active {
        cursor: grabbing !important;
    }
</style>

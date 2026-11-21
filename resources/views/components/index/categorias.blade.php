@props(['categorias'])

<section
    class="my-16 bg-gradient-to-br from-gray-800/70 via-gray-900/70 to-gray-800/70 rounded-2xl shadow-inner backdrop-blur-sm px-4 py-10">
    <h2 class="text-4xl sm:text-5xl font-extrabold text-center text-white mb-14">
        <span class="inline-block border-b-4 border-orange-500 pb-2 text-shadow-orange">
            <i class="fas fa-compass text-orange-400 mr-2"></i>
            Explora nuestras categorías
        </span>
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach ($categorias as $categoria)
            @php
                $iconos = [
                    'Deportes de equipo' => 'fas fa-users',
                    'Fitness' => 'fas fa-dumbbell',
                    'Aventura y Outdoor' => 'fas fa-hiking',
                    'Natación' => 'fas fa-swimmer',
                    'Ciclismo' => 'fas fa-bicycle',
                    'Esquí y Snowboard' => 'fas fa-skiing',
                    'Artes Marciales' => 'fas fa-hand-rock',
                    'Deportes acuáticos' => 'fas fa-water',
                    'Deportes de raqueta' => 'fas fa-table-tennis',
                    'Motor' => 'fas fa-helmet-safety',
                ];
                $icono = $iconos[$categoria->nombre] ?? 'fas fa-tag';
            @endphp

            <div class="flip-card w-full h-52 sm:h-30 animate-fade-in-up">
                <div class="flip-card-inner group w-full h-full">
                    <!-- Cara frontal -->
                    <a href="{{ route('productos.index', ['categoria' => $categoria->id]) }}"
                        class="flip-card-front w-full h-full bg-gray-800 rounded-2xl overflow-hidden shadow-md border border-gray-700 p-6 text-center flex flex-col items-center justify-center transition-colors duration-300">
                        <div
                            class="text-3xl text-orange-500 mb-3 transition-transform duration-300 group-hover:rotate-6">
                            <i class="{{ $icono }}" title="{{ $categoria->nombre }}"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-white group-hover:text-orange-500">
                            {{ $categoria->nombre }}
                        </h3>
                    </a>

                    <!-- Cara trasera -->
                    <a href="{{ route('productos.index', ['categoria' => $categoria->id]) }}"
                        title="Ver productos de {{ $categoria->nombre }}"
                        class="flip-card-back w-full h-full bg-[#a64518] text-white rounded-2xl p-6 flex items-center justify-center text-center">
                        <span class="text-lg font-semibold">
                            Ver productos de<br>
                            <span class="text-xl font-bold">{{ $categoria->nombre }}</span>
                        </span>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>

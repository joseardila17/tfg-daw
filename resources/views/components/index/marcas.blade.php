@props(['fabricantes'])

<style>
    .perspective {
        perspective: 1000px;
    }

    .transform-style {
        transform-style: preserve-3d;
    }

    .backface-hidden {
        backface-visibility: hidden;
    }

    .rotate-y-180 {
        transform: rotateY(180deg);
    }

    .flip-container {
        transition: transform 0.8s;
    }

    .group:hover .flip-container {
        transform: rotateY(180deg);
    }
</style>

<section
    class="my-16 bg-gradient-to-br from-gray-800/70 via-gray-900/70 to-gray-800/70 rounded-2xl shadow-inner backdrop-blur-sm px-4 py-10">
    <h2 class="text-4xl sm:text-5xl font-extrabold text-center text-white mb-14">
        <span class="inline-block border-b-4 border-orange-500 pb-2 text-shadow-orange">
            <i class="fas fa-star text-orange-500 mr-2"></i>
            Nuestras Marcas
        </span>
    </h2>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-8">
        @foreach ($fabricantes as $fabricante)
            <div class="group perspective">
                <div class="relative w-full h-44 rounded-2xl flip-container transform-style preserve-3d">
                    <!-- Cara frontal -->
                    <a href="{{ route('productos.index', ['fabricante' => $fabricante->id]) }}"
                        title="Ver productos de {{ $fabricante->nombre }}"
                        class="absolute w-full h-full backface-hidden bg-gray-800 border border-gray-600 rounded-2xl p-6 flex flex-col items-center justify-center transition-colors duration-300">
                        <img src="{{ asset('images/fabricantes/' . $fabricante->logo) }}"
                            alt="Logo de {{ $fabricante->nombre }}"
                            class="h-20 object-contain transition-opacity duration-300 hover:opacity-80" />
                        <p class="mt-3 text-white font-semibold text-sm">{{ $fabricante->nombre }}</p>
                    </a>

                    <!-- Cara trasera -->
                    <a href="{{ route('productos.index', ['fabricante' => $fabricante->id]) }}"
                        title="Ver productos de {{ $fabricante->nombre }}"
                        class="absolute w-full h-full backface-hidden rotate-y-180 bg-[#a64518] text-white rounded-2xl flex items-center justify-center text-center p-4">
                        <span class="text-sm font-semibold leading-snug">
                            Ver productos de<br>
                            <span class="text-lg font-bold">{{ $fabricante->nombre }}</span>
                        </span>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>

@props(['resenas'])

@if ($resenas->count() > 0)
    <section
        class="my-16 bg-gradient-to-br from-gray-800/70 via-gray-900/70 to-gray-800/70 rounded-2xl shadow-inner backdrop-blur-sm px-4 py-10">

        <h2 class="text-4xl sm:text-5xl font-extrabold text-center text-white mb-6">
            <span class="inline-block border-b-4 border-orange-500 pb-2 text-shadow-orange">
                <i class="fas fa-comments text-orange-500 mr-2"></i>
                Opiniones de nuestros clientes
            </span>
        </h2>

        <div class="flex md:grid md:grid-cols-2 gap-10 overflow-x-auto md:overflow-visible snap-x snap-mandatory pb-2">
            @foreach ($resenas as $resena)
                <div class="bg-gray-800 p-6 rounded-2xl shadow-md hover:shadow-xl transition-shadow border border-gray-700 flex-shrink-0 w-[90%] md:w-full snap-start animate-fade-in-up"
                    x-data="{ expand: false }">

                    <div class="flex items-center mb-5">
                        <div
                            class="w-12 h-12 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold text-lg shadow-inner">
                            {{ strtoupper(substr($resena->usuario->nombre, 0, 1)) }}
                        </div>
                        <div class="ml-4">
                            <p class="text-white font-semibold">{{ $resena->usuario->nombre }}</p>
                            <p class="text-sm text-gray-400">
                                {{ $resena->fecha->translatedFormat('d \d\e F \d\e Y') }}
                            </p>
                        </div>
                    </div>

                    <!-- Calificación -->
                    <div class="flex items-center mb-3">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 {{ $i <= $resena->calificacion ? 'text-yellow-400' : 'text-gray-600' }}"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.175 3.617a1 1 0 00.95.69h3.8c.969 0 1.371 1.24.588 1.81l-3.073 2.236a1 1 0 00-.364 1.118l1.175 3.617c.3.921-.755 1.688-1.538 1.118l-3.073-2.236a1 1 0 00-1.175 0l-3.073 2.236c-.783.57-1.838-.197-1.538-1.118l1.175-3.617a1 1 0 00-.364-1.118L2.336 9.044c-.783-.57-.38-1.81.588-1.81h3.8a1 1 0 00.95-.69l1.175-3.617z" />
                            </svg>
                        @endfor
                    </div>

                    <!-- Comentario con Leer más -->
                    @php
                        $comentarioCorto = Str::limit($resena->comentario, 160);
                        $esLargo = strlen($resena->comentario) > 160;
                    @endphp

                    <blockquote x-data="{ expand: false }"
                        class="text-gray-300 italic leading-relaxed border-l-4 border-orange-500 pl-4 relative">

                        <p x-show="!expand">
                            “{{ $comentarioCorto }}”
                            @if ($esLargo)
                                <button class="text-orange-400 hover:underline ml-2 text-sm" @click="expand = true">
                                    Leer más
                                </button>
                            @endif
                        </p>

                        <p x-show="expand" x-cloak>
                            “{{ $resena->comentario }}”
                            <button class="text-orange-400 hover:underline ml-2 text-sm" @click="expand = false">
                                Leer menos
                            </button>
                        </p>
                    </blockquote>

                    <!-- Producto reseñado -->
                    <div class="mt-4 text-sm">
                        <span class="font-semibold text-orange-400">Producto: </span>
                        <a href="{{ route('productos.show', $resena->producto) }}"
                            class="text-orange-500 hover:text-orange-400 underline transition duration-300">
                            {{ $resena->producto->nombre }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="mt-12">
            {{ $resenas->links() }}
        </div>
    </section>
@endif

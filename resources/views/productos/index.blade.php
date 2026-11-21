@extends('components.layout')

@section('title', 'Productos - Sportify')

@section('content')
    <div x-data="{ mostrarFiltros: false }" class="container mx-auto py-6 px-4 lg:px-8">
        <!-- Botón mostrar filtros en móvil -->
        <div class="mb-4 block lg:hidden">
            <button @click="mostrarFiltros = !mostrarFiltros"
                class="bg-orange-500 text-white px-6 py-3 rounded-lg w-full flex items-center justify-center gap-2 hover:bg-orange-600 transition duration-300 ease-in-out">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 5h18M3 10h18M3 15h18M3 20h18"></path>
                </svg>
                <span x-text="mostrarFiltros ? 'Ocultar filtros' : 'Ver filtros'"></span>
            </button>
        </div>

        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Filtros -->
            <div :class="{
                'block': mostrarFiltros,
                'hidden': !mostrarFiltros
            }"
                class="lg:block bg-gray-800 text-white p-6 rounded-lg shadow-lg w-full lg:w-1/4 z-10 relative">
                <!-- Cierre en móvil -->
                <div class="flex justify-end lg:hidden mb-4">
                    <button @click="mostrarFiltros = false" class="text-gray-300 hover:text-red-500 transition">
                        ✕
                    </button>
                </div>

                <!-- Contenido original de filtros -->
                {{-- todo tu contenido de filtros aquí sin cambios --}}
                <form action="{{ route('productos.index') }}" method="GET"
                    class="space-y-6 bg-gray-800 p-6 rounded-2xl shadow-xl">
                    <!-- Título elegante -->
                    <h2
                        class="text-2xl font-extrabold text-white flex items-center gap-3 mb-8 px-4 py-3 rounded-lg shadow-lg bg-gradient-to-r from-gray-900 to-gray-800 border-l-4 border-orange-500 tracking-wide uppercase">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-orange-400 flex-shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 13.414V20l-6-3v-3.586L3.293 6.707A1 1 0 013 6V4z" />
                        </svg>
                        Filtros disponibles
                    </h2>

                    <!-- Grupo de campo reutilizable -->
                    @php
                        $inputClass =
                            'w-full bg-gray-700 border border-gray-600 text-white px-4 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out';
                        $labelClass = 'block mb-1 font-semibold text-sm text-white tracking-wide';
                    @endphp

                    <!-- Categoría -->
                    <div>
                        <label for="categoria" class="{{ $labelClass }}">Categoría</label>
                        <select name="categoria" id="categoria" class="{{ $inputClass }}">
                            <option value="">Todas las categorías</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}"
                                    {{ request()->categoria == $categoria->id ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Subcategoría -->
                    <div>
                        <label for="subcategoria" class="{{ $labelClass }}">Subcategoría</label>
                        <select name="subcategoria" id="subcategoria" class="{{ $inputClass }}">
                            <option value="">Todas las subcategorías</option>
                            @foreach ($subcategorias as $subcategoria)
                                <option value="{{ $subcategoria->id }}"
                                    {{ request()->subcategoria == $subcategoria->id ? 'selected' : '' }}>
                                    {{ $subcategoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Precio -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="precio_min" class="{{ $labelClass }}">Precio mínimo (€)</label>
                            <input type="number" name="precio_min" id="precio_min" min="0" step="0.01"
                                value="{{ request()->precio_min }}" class="{{ $inputClass }}">
                        </div>
                        <div>
                            <label for="precio_max" class="{{ $labelClass }}">Precio máximo (€)</label>
                            <input type="number" name="precio_max" id="precio_max" min="0" step="0.01"
                                value="{{ request()->precio_max }}" class="{{ $inputClass }}">
                        </div>
                    </div>

                    <!-- Orden -->
                    <div>
                        <label for="orden" class="{{ $labelClass }}">Ordenar por</label>
                        <select name="orden" id="orden" class="{{ $inputClass }}">
                            <option value="">Ninguno</option>
                            <option value="asc" {{ request()->orden == 'asc' ? 'selected' : '' }}>Precio ascendente
                            </option>
                            <option value="desc" {{ request()->orden == 'desc' ? 'selected' : '' }}>Precio descendente
                            </option>
                        </select>
                    </div>

                    <!-- Fabricante -->
                    <div>
                        <label for="fabricante" class="{{ $labelClass }}">Fabricante</label>
                        <select name="fabricante" id="fabricante" class="{{ $inputClass }}">
                            <option value="">Todos los fabricantes</option>
                            @foreach ($fabricantes as $fabricante)
                                <option value="{{ $fabricante->id }}"
                                    {{ request()->fabricante == $fabricante->id ? 'selected' : '' }}>
                                    {{ $fabricante->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tallas -->
                    <div>
                        <label class="{{ $labelClass }} mb-2">Tallas</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($tallas as $talla)
                                <label
                                    class="flex items-center gap-2 bg-gray-700 text-white px-4 py-2 rounded-full text-sm shadow hover:bg-orange-500 cursor-pointer transition duration-300 ease-in-out">
                                    <input type="checkbox" name="talla[]" value="{{ $talla }}"
                                        class="form-checkbox accent-orange-500 focus:ring-2 focus:ring-orange-400"
                                        {{ collect(request()->input('talla', []))->contains($talla) ? 'checked' : '' }}>
                                    <span class="capitalize">{{ $talla }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Oferta -->
                    <div>
                        <label for="en_oferta" class="{{ $labelClass }}">Oferta</label>
                        <select name="en_oferta" id="en_oferta" class="{{ $inputClass }}">
                            <option value="">Todos</option>
                            <option value="1" {{ request()->en_oferta == '1' ? 'selected' : '' }}>En oferta</option>
                            <option value="0" {{ request()->en_oferta == '0' ? 'selected' : '' }}>Sin oferta</option>
                        </select>
                    </div>

                    <!-- Botón de enviar -->
                    <div>
                        <button type="submit"
                            class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-3 rounded-xl flex items-center justify-center gap-2 shadow-md transition duration-300 ease-in-out cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5h18M3 10h18M3 15h18M3 20h18"></path>
                            </svg>
                            Aplicar filtros
                        </button>
                    </div>
                </form>
            </div>

            <!-- Productos -->
            <div class="w-full lg:w-3/4">
                <!-- Encabezado -->
                <h1 class="text-4xl font-extrabold text-white text-center mb-10">
                    <div
                        class="inline-flex items-center gap-3 px-6 py-3 rounded-xl border border-orange-500 bg-gradient-to-r from-gray-900 to-gray-800 shadow-md">
                        <i class="fas fa-box-open text-2xl text-orange-400"></i>
                        <span class="uppercase tracking-wide">Catálogo de productos</span>
                    </div>
                </h1>

                @php
                    use Illuminate\Support\Arr;

                    $currentQuery = request()->query();
                    $filtros = [];

                    if (
                        request()->categoria &&
                        ($nombre = optional($categorias->firstWhere('id', request()->categoria))->nombre)
                    ) {
                        $filtros[] = [
                            'label' => 'Categoría',
                            'valor' => $nombre,
                            'url' => route('productos.index', Arr::except($currentQuery, 'categoria')),
                        ];
                    }

                    if (
                        request()->subcategoria &&
                        ($nombre = optional($subcategorias->firstWhere('id', request()->subcategoria))->nombre)
                    ) {
                        $filtros[] = [
                            'label' => 'Subcategoría',
                            'valor' => $nombre,
                            'url' => route('productos.index', Arr::except($currentQuery, 'subcategoria')),
                        ];
                    }

                    if (request()->precio_min) {
                        $filtros[] = [
                            'label' => 'Precio mínimo',
                            'valor' => '€' . request()->precio_min,
                            'url' => route('productos.index', Arr::except($currentQuery, 'precio_min')),
                        ];
                    }

                    if (request()->precio_max) {
                        $filtros[] = [
                            'label' => 'Precio máximo',
                            'valor' => '€' . request()->precio_max,
                            'url' => route('productos.index', Arr::except($currentQuery, 'precio_max')),
                        ];
                    }

                    if (request()->orden) {
                        $ordenTexto = request()->orden === 'asc' ? 'Precio Ascendente' : 'Precio Descendente';
                        $filtros[] = [
                            'label' => 'Orden',
                            'valor' => $ordenTexto,
                            'url' => route('productos.index', Arr::except($currentQuery, 'orden')),
                        ];
                    }

                    if (
                        request()->fabricante &&
                        ($nombre = optional($fabricantes->firstWhere('id', request()->fabricante))->nombre)
                    ) {
                        $filtros[] = [
                            'label' => 'Fabricante',
                            'valor' => $nombre,
                            'url' => route('productos.index', Arr::except($currentQuery, 'fabricante')),
                        ];
                    }

                    if (request()->en_oferta !== null && request()->en_oferta !== '') {
                        $estado = request()->en_oferta ? 'En oferta' : 'No en oferta';
                        $filtros[] = [
                            'label' => 'Oferta',
                            'valor' => $estado,
                            'url' => route('productos.index', Arr::except($currentQuery, 'en_oferta')),
                        ];
                    }

                    if (collect(request()->talla)->filter()->isNotEmpty()) {
                        foreach (request()->talla as $talla) {
                            $tallasRestantes = collect(request()->talla)
                                ->reject(fn($val) => $val === $talla)
                                ->values()
                                ->all();
                            $queryConTallasRestantes = $currentQuery;
                            $queryConTallasRestantes['talla'] = $tallasRestantes;

                            $filtros[] = [
                                'label' => 'Talla',
                                'valor' => Str::ucfirst($talla),
                                'url' => route(
                                    'productos.index',
                                    $tallasRestantes ? $queryConTallasRestantes : Arr::except($currentQuery, 'talla'),
                                ),
                            ];
                        }
                    }
                @endphp

                <!-- Filtros activos -->
                @if (count($filtros))
                    <div class="mb-8">
                        <div
                            class="flex flex-wrap gap-3 items-center justify-start bg-gray-800 px-4 py-3 rounded-lg shadow-inner">
                            @foreach ($filtros as $filtro)
                                <div
                                    class="flex items-center gap-2 bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm font-medium shadow-sm">
                                    <span>{{ $filtro['label'] }}:</span>
                                    <span class="font-semibold">{{ $filtro['valor'] }}</span>
                                    <a href="{{ $filtro['url'] }}"
                                        class="text-red-600 hover:text-red-800 transition">&times;</a>
                                </div>
                            @endforeach

                            <a href="{{ route('productos.index') }}"
                                class="ml-auto bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded-full text-sm font-semibold transition">
                                Borrar todos
                            </a>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach ($productos as $producto)
                        <a href="{{ route('productos.show', $producto) }}" title="Ver más sobre {{ $producto->nombre }}"
                            class="group block bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transform transition duration-300 ease-in-out hover:scale-[1.02] border border-gray-700">

                            <!-- Imagen -->
                            <div class="relative">
                                <img src="{{ asset('images/productos/' . $producto->imagen) }}"
                                    alt="{{ $producto->nombre }}"
                                    class="w-full h-56 object-cover group-hover:opacity-90 transition duration-300 rounded-t-2xl">

                                @if ($producto->precio_total != $producto->precio_con_descuento)
                                    <span
                                        class="absolute top-3 left-3 bg-gradient-to-r from-red-600 to-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg animate-pulse">
                                        ¡Oferta!
                                    </span>
                                @endif
                            </div>

                            <!-- Contenido -->
                            <div class="p-5 flex flex-col h-full space-y-3">
                                <!-- Nombre -->
                                <h2
                                    class="text-white text-lg font-semibold truncate group-hover:text-orange-400 transition">
                                    {{ $producto->nombre }}
                                </h2>

                                <!-- Descripción -->
                                <p class="text-gray-400 text-sm line-clamp-2">
                                    {{ $producto->descripcion }}
                                </p>

                                <!-- Detalles -->
                                <div class="text-gray-300 text-sm space-y-1 leading-tight">
                                    <p><span class="text-orange-400 font-semibold">Subcategoría:</span>
                                        {{ $producto->subcategoria->nombre ?? '-' }}</p>
                                    <p><span class="text-orange-400 font-semibold">Fabricante:</span>
                                        {{ $producto->fabricante->nombre ?? '-' }}</p>
                                    <p><span class="text-orange-400 font-semibold">Tallas:</span>
                                        @if ($producto->productos_tallas && count($producto->productos_tallas))
                                            {{ Str::ucfirst(implode(', ', $producto->productos_tallas->pluck('talla')->toArray())) }}
                                        @else
                                            -
                                        @endif
                                    </p>
                                    <p><span class="text-orange-400 font-semibold">Stock:</span>
                                        {{ $producto->productos_tallas ? $producto->productos_tallas->sum('stock') : '-' }}
                                    </p>

                                    <!-- Precio -->
                                    <div class="mt-auto text-xl font-bold text-orange-400">
                                        @if ($producto->precio_total != $producto->precio_con_descuento)
                                            <span class="text-gray-400 line-through mr-2 text-base font-normal">
                                                {{ number_format($producto->precio_total, 2) }} €
                                            </span>
                                        @endif
                                        {{ number_format($producto->precio_con_descuento, 2) }} €
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if ($productos->isEmpty())
                    <p class="text-center text-gray-400 py-6 text-lg">No se han encontrado productos para tu búsqueda.</p>
                @endif

                <div class="mt-10">
                    {{ $productos->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

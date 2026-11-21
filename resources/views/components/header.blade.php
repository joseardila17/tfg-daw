<header class="bg-gray-900 text-white shadow-md w-full">
    <div class="w-full mx-auto flex items-center justify-between h-16 px-4 gap-x-10">
        <!-- Logo con icono mejorado -->
        <div class="flex items-center gap-3 flex-shrink-0">
            <a href="{{ url('/') }}"
                class="group flex items-center gap-2 text-3xl font-bold text-white transition-all duration-300 hover:scale-105">
                <span
                    class="flex items-center justify-center w-10 h-10 bg-gradient-to-br from-orange-500 to-yellow-400 text-white rounded-full shadow-lg transition-transform duration-300 group-hover:rotate-6">
                    <i class="fas fa-running"></i>
                </span>
                <span class="bg-gradient-to-r from-orange-500 to-yellow-400 text-transparent bg-clip-text">
                    Sportify
                </span>
            </a>
        </div>

        <!-- Menú de navegación (PC) -->
        <nav class="flex-1 hidden md:flex items-center justify-center gap-8 text-base font-medium">
            <a href="{{ url('/') }}"
                class="{{ request()->is('/') ? 'text-orange-500 font-semibold' : 'text-white hover:text-orange-400 transition' }}">
                <i class="fas fa-home mr-1"></i> Inicio
            </a>

            <a href="{{ url('/productos') }}"
                class="{{ request()->is('productos') ? 'text-orange-500 font-semibold' : 'text-white hover:text-orange-400 transition' }}">
                <i class="fas fa-box-open mr-1"></i> Productos
            </a>

            <a href="{{ route('contacto.formulario') }}"
                class="{{ request()->is('contacto') ? 'text-orange-500 font-semibold' : 'text-white hover:text-orange-400 transition' }}">
                <i class="fas fa-envelope mr-1"></i> Contacto
            </a>

            <!-- Categorías -->
            <div class="relative group" id="menu-categorias">
                <span class="hover:text-orange-400 cursor-pointer">
                    <i class="fas fa-list mr-1"></i> Categorías
                </span>
                <i class="fas fa-chevron-down ml-1 text-xs"></i>
                <ul id="categorias-menu"
                    class="absolute left-0 hidden mt-2 space-y-2 bg-gray-800 text-white rounded-md shadow-lg w-48 py-2 z-50 transition-opacity duration-300 opacity-0">
                    @foreach ($categorias as $categoria)
                        <li>
                            <a href="{{ route('productos.index', ['categoria' => $categoria->id]) }}"
                                class="block px-4 py-2 hover:bg-orange-400">{{ $categoria->nombre }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Menú de administración -->
            @auth
                @if (auth()->user()->rol === 'administrador')
                    <div class="relative group" id="menu-administracion">
                        <span class="hover:text-orange-400 cursor-pointer">
                            <i class="fas fa-cogs mr-1"></i> Administración
                        </span>
                        <i class="fas fa-chevron-down ml-1 text-xs"></i>

                        <!-- Menú desplegable -->
                        <ul id="administracion-menu"
                            class="absolute left-0 hidden mt-2 space-y-2 bg-gray-800 text-white rounded-md shadow-lg w-48 py-2 z-50 transition-opacity duration-300 opacity-0">
                            <li><a href="{{ route('usuarios-crud.indexCrud') }}"
                                    class="block px-4 py-2 hover:bg-orange-400"><i class="fas fa-users mr-1"></i>
                                    Usuarios</a></li>
                            <li><a href="{{ route('productos.indexCrud') }}" class="block px-4 py-2 hover:bg-orange-400"><i
                                        class="fas fa-box-open mr-1"></i> Productos</a></li>
                            <li><a href="{{ route('pedidos.index') }}" class="block px-4 py-2 hover:bg-orange-400"><i
                                        class="fas fa-shopping-cart mr-1"></i> Pedidos</a></li>
                            <li><a href="{{ route('descuentos.index') }}" class="block px-4 py-2 hover:bg-orange-400"><i
                                        class="fas fa-tags mr-1"></i> Descuentos</a></li>
                            <li><a href="{{ route('proveedores.index') }}" class="block px-4 py-2 hover:bg-orange-400"><i
                                        class="fas fa-truck mr-1"></i> Proveedores</a></li>
                            <li><a href="{{ route('categorias.index') }}" class="block px-4 py-2 hover:bg-orange-400"><i
                                        class="fas fa-list mr-1"></i> Categorías</a></li>
                            <li><a href="{{ route('fabricantes.index') }}" class="block px-4 py-2 hover:bg-orange-400"><i
                                        class="fas fa-industry mr-1"></i> Fabricantes</a></li>
                            <li><a href="{{ route('reseñas.index') }}" class="block px-4 py-2 hover:bg-orange-400"><i
                                        class="fas fa-star mr-1"></i> Reseñas</a></li>
                        </ul>
                    </div>
                @endif
            @endauth

            <!-- Buscador -->
            <div class="relative w-64 hidden xl:block">
                <input type="text" placeholder="Buscar productos..."
                    class="bg-gray-700 text-white rounded-full py-2 pl-4 pr-10 w-full
           focus:outline-none focus:ring-2 focus:ring-orange-500 placeholder:text-gray-400
           transition duration-300 ease-in-out"
                    id="search-input" aria-label="Buscar productos" autocomplete="off" />
                <button type="submit"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white transition"
                    aria-label="Buscar">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </nav>

        <!-- Área derecha -->
        <div class="hidden md:flex items-center space-x-4">
            <!-- Wishlist y Carrito solo para usuarios -->
            @auth
                <div class="relative group">
                    <!-- Icono de notificaciones -->
                    <button class="relative hover:text-amber-400 cursor-pointer focus:outline-none"
                        aria-label="Ver notificaciones">
                        <i class="fas fa-bell text-xl"></i>
                        @if ($notificacionesCount > 0)
                            <span
                                class="absolute -top-2 -right-2 bg-amber-600 text-gray-900 text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse font-semibold">
                                {{ $notificacionesCount }}
                            </span>
                        @endif
                    </button>

                    <!-- Menú desplegable de notificaciones -->
                    <div
                        class="absolute right-0 mt-2 w-96 bg-gray-800 text-gray-200 shadow-lg rounded-xl z-50 opacity-0 scale-95 invisible group-hover:visible group-hover:opacity-100 group-hover:scale-100 transition-all duration-200 ease-out delay-100 pointer-events-auto">
                        <ul
                            class="p-4 space-y-3 max-h-96 overflow-y-auto text-sm scrollbar-thin scrollbar-thumb-amber-500 scrollbar-track-gray-700">
                            @forelse($notificaciones as $notification)
                                <li class="border-b border-gray-700 pb-2">
                                    <div class="text-sm text-amber-400 font-semibold">
                                        {{ $notification->data['mensaje'] }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </div>
                                    <div class="flex justify-end gap-2 mt-2">
                                        @if ($notification->unread())
                                            <form action="{{ route('notificaciones.marcar', $notification->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="bg-gray-700 hover:bg-gray-600 text-amber-300 text-xs px-3 py-1 rounded-full transition duration-200 shadow-sm cursor-pointer flex items-center gap-1">
                                                    <i class="fas fa-check"></i>
                                                    Marcar como leído
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('notificaciones.eliminar', $notification->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-700 hover:bg-red-600 text-gray-200 text-xs px-3 py-1 rounded-full transition duration-200 shadow-sm cursor-pointer delete-btn flex items-center gap-1"
                                                data-nombre="esta notificación" data-source="tus notificaciones"
                                                data-titulo="¿Eliminar notificación?">
                                                <i class="fas fa-trash-alt"></i>
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            @empty
                                <li class="text-center text-amber-400 text-base font-medium py-4">
                                    No tienes notificaciones.
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <!-- Carrito con vista previa mejorada -->
                <div class="relative group">
                    <a href="{{ url('/carrito') }}" class="relative hover:text-amber-400 transition"
                        aria-label="Ir al carrito">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        @if ($carritoCount > 0)
                            <span
                                class="absolute -top-2 -right-2 bg-amber-600 text-gray-900 text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse font-semibold">
                                {{ $carritoCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Vista previa del carrito -->
                    <div class="absolute right-0 mt-2 w-80 bg-gray-800 text-gray-200 rounded-lg shadow-lg p-4 z-50 opacity-0 scale-95 invisible group-hover:visible group-hover:opacity-100 group-hover:scale-100 transition-all duration-200 ease-out delay-100"
                        role="tooltip">
                        <h4 class="font-semibold text-lg mb-4 border-b border-gray-700 pb-2 text-amber-400">Tu Carrito</h4>

                        <ul
                            class="max-h-64 overflow-y-auto space-y-3 pr-1 text-sm scrollbar-thin scrollbar-thumb-gray-700 scrollbar-track-gray-800">
                            @php $precioTotal = 0; @endphp
                            @forelse ($carritoProductos as $item)
                                @php
                                    $producto = $item->productos_talla->producto;
                                    $precioUnitario = $producto->precio_con_descuento ?? 0;
                                    $subtotal = $precioUnitario * $item->cantidad;
                                    $precioTotal += $subtotal;
                                @endphp

                                <li class="flex items-center justify-between gap-3 border-b border-gray-700 pb-2">
                                    <div class="flex items-center gap-3">
                                        @if ($producto->imagen)
                                            <img src="{{ asset('images/productos/' . $producto->imagen) }}"
                                                alt="{{ $producto->nombre }}"
                                                class="w-12 h-12 object-cover rounded-md border border-gray-600">
                                        @else
                                            <div
                                                class="w-12 h-12 bg-gray-700 rounded-md flex items-center justify-center text-gray-500 text-xs">
                                                Sin imagen
                                            </div>
                                        @endif
                                        <div>
                                            @if (isset($producto))
                                                <a href="{{ route('productos.show', $producto->id) }}"
                                                    class="text-sm font-semibold text-amber-400 hover:underline block truncate max-w-[150px]">
                                                    {{ $producto->nombre }}
                                                </a>
                                            @else
                                                <p class="text-sm font-semibold text-gray-500 truncate max-w-[150px]">
                                                    Producto eliminado
                                                </p>
                                            @endif
                                            <p class="text-xs text-gray-400">Cantidad: x{{ $item->cantidad }} (Talla:
                                                {{ $item->productos_talla->talla }})
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        @php $precioConDescuento = $producto->getPrecioConDescuentoAttribute(); @endphp
                                        @if ($precioConDescuento < $producto->precio_total)
                                            <p class="text-xs font-extrabold text-red-500">
                                                {{ number_format($precioConDescuento, 2) }} €
                                            </p>
                                        @else
                                            <p class="text-xs font-extrabold text-orange-400">
                                                {{ number_format($producto->precio_total, 2) }} €
                                            </p>
                                        @endif
                                        <form method="POST" action="{{ route('carrito.eliminar', $item->id) }}"
                                            class="delete-form mt-1">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="talla"
                                                value="{{ $item->productos_talla->talla }}">
                                            <button type="submit"
                                                class="bg-red-700 hover:bg-red-600 text-gray-200 px-2 py-1 rounded-md text-xs transition flex items-center gap-1 cursor-pointer delete-btn"
                                                data-nombre="{{ $producto->nombre }}" data-source="tu carrito"
                                                data-titulo="¿Eliminar producto del carrito?">
                                                <i class="fas fa-trash-alt text-xs"></i> Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            @empty
                                <li class="text-gray-400 text-sm text-center py-4">Tu carrito está vacío.</li>
                            @endforelse
                        </ul>

                        @if ($carritoProductos->count() > 0)
                            <div class="mt-4 pt-3 border-t border-gray-700 text-sm">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-400">Total estimado:</span>
                                    <span class="font-bold text-amber-400">{{ number_format($precioTotal, 2) }} €</span>
                                </div>
                                <div class="flex flex-col gap-2">
                                    <a href="{{ route('carritos.show') }}"
                                        class="flex items-center justify-center gap-2 bg-amber-600 hover:bg-amber-700 text-gray-900 font-semibold py-2 px-4 rounded-md transition">
                                        <i class="fas fa-shopping-basket"></i> Ir al carrito
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Wishlist con vista previa estilo carrito -->
                <div class="relative group">
                    <a href="{{ url('/wishlist') }}" class="relative hover:text-amber-400 transition"
                        aria-label="Ir a la lista de deseos">
                        <i class="fas fa-heart text-xl"></i>
                        @if ($wishlistCount > 0)
                            <span
                                class="absolute -top-2 -right-2 bg-amber-600 text-gray-900 text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse font-semibold">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Vista previa de la wishlist -->
                    <div class="absolute right-0 mt-2 w-80 bg-gray-800 text-gray-200 rounded-lg shadow-lg p-4 z-50 opacity-0 scale-95 invisible
        group-hover:visible group-hover:opacity-100 group-hover:scale-100 transition-all duration-200 ease-out delay-100"
                        role="tooltip">
                        <h4 class="font-semibold text-lg mb-4 border-b border-gray-700 pb-2 text-amber-400">Tu Lista de
                            Deseos</h4>

                        <ul
                            class="max-h-64 overflow-y-auto space-y-3 pr-1 text-sm scrollbar-thin scrollbar-thumb-gray-700 scrollbar-track-gray-800">
                            @forelse ($wishlistProductos as $item)
                                @php
                                    $producto = $item->producto;
                                @endphp
                                <li class="flex items-center justify-between gap-3 border-b border-gray-700 pb-2">
                                    <div class="flex items-center gap-3">
                                        @if ($producto && $producto->imagen)
                                            <img src="{{ asset('images/productos/' . $producto->imagen) }}"
                                                alt="{{ $producto->nombre }}"
                                                class="w-12 h-12 object-cover rounded-md border border-gray-600" />
                                        @else
                                            <div
                                                class="w-12 h-12 bg-gray-700 rounded-md flex items-center justify-center text-gray-400 text-xs">
                                                Sin imagen
                                            </div>
                                        @endif

                                        <div>
                                            @if ($producto)
                                                <a href="{{ route('productos.show', $producto->id) }}"
                                                    class="text-sm font-semibold text-amber-400 hover:underline block truncate max-w-[150px]">
                                                    {{ $producto->nombre }}
                                                </a>
                                                @php $precioConDescuento = $producto->getPrecioConDescuentoAttribute(); @endphp
                                                @if ($precioConDescuento < $producto->precio_total)
                                                    <div class="flex items-center space-x-4">
                                                        <p class="text-xs font-extrabold text-red-500">
                                                            {{ number_format($precioConDescuento, 2) }} €
                                                        </p>
                                                        <span
                                                            class="inline-block bg-red-600 text-white text-xs font-bold rounded-full px-3 select-none">
                                                            -{{ round(100 - ($precioConDescuento / $producto->precio_total) * 100) }}%
                                                        </span>
                                                    </div>
                                                @else
                                                    <p class="text-xs font-extrabold text-orange-400">
                                                        {{ number_format($producto->precio_total, 2) }} €
                                                    </p>
                                                @endif
                                            @else
                                                <p class="text-sm font-semibold text-gray-500 truncate max-w-[150px]">
                                                    Producto eliminado
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    <form method="POST" action="{{ route('wishlist.eliminar', $item->id) }}"
                                        class="mt-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-700 hover:bg-red-600 text-gray-200 px-2 py-1 rounded-md text-xs transition flex items-center gap-1 cursor-pointer delete-btn"
                                            data-nombre="{{ $producto->nombre ?? 'Producto' }}"
                                            data-source="tu lista de deseos"
                                            data-titulo="¿Eliminar producto de la lista de deseos?">
                                            <i class="fas fa-trash-alt text-xs"></i> Eliminar
                                        </button>
                                    </form>
                                </li>
                            @empty
                                <li class="text-gray-400 text-sm text-center py-4">Tu lista está vacía.</li>
                            @endforelse
                        </ul>

                        @if ($wishlistCount > 0)
                            <div class="mt-4 pt-3 border-t border-gray-700 text-sm">
                                <a href="{{ route('listaDeseos.show') }}"
                                    class="flex items-center justify-center gap-2 bg-amber-600 hover:bg-amber-700 text-gray-900 font-semibold py-2 px-4 rounded-md transition">
                                    <i class="fas fa-heart"></i> Ir a la lista de deseos
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Menú desplegable usuario con colores del carrito -->
                <div class="relative group">
                    <button type="button" class="hover:text-amber-400 focus:outline-none cursor-pointer"
                        aria-haspopup="true" aria-expanded="false" aria-label="Menú de usuario">
                        <i class="fas fa-user text-xl"></i>
                    </button>

                    <!-- Menú de usuario con transición y estilo profesional -->
                    <ul id="usuario-menu"
                        class="absolute right-0 mt-2 w-52 bg-gray-800 text-gray-200 rounded-lg shadow-lg z-50 opacity-0 scale-95 invisible
               group-hover:visible group-hover:opacity-100 group-hover:scale-100 transition-all duration-200 ease-out delay-100 py-2 divide-y divide-gray-700">

                        <li>
                            <a href="{{ route('perfil.show') }}"
                                class="block px-5 py-2 hover:bg-amber-600 hover:text-gray-900 transition-colors duration-200 flex items-center gap-2">
                                <i class="fas fa-user-circle"></i> Perfil
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-5 py-2 text-red-600 hover:bg-red-700 hover:text-gray-200 transition-colors duration-200 cursor-pointer flex items-center gap-2">
                                    <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="relative hover:text-amber-400 transition">
                    <i class="fas fa-user text-xl"></i>
                </a>
            @endauth
        </div>

        <!-- Botón menú móvil -->
        <div class="md:hidden flex items-center">
            <button id="mobile-menu-button" class="text-white focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
    </div>

    <!-- Menú móvil -->
    <div id="mobile-menu" class="hidden md:hidden bg-gray-800 text-white px-4 py-4 space-y-4">
        <a href="{{ url('/') }}" class="block hover:text-orange-400">Inicio</a>
        <a href="{{ url('/productos') }}" class="block hover:text-orange-400">Productos</a>
        <a href="{{ route('contacto.formulario') }}" class="block hover:text-orange-400">Contacto</a>

        <!-- Categorías -->
        <div>
            <p class="font-semibold">Categorías</p>
            <ul class="space-y-2 pl-4">
                @foreach ($categorias as $categoria)
                    <li>
                        <a href="{{ route('productos.index', ['categoria' => $categoria->id]) }}"
                            class="block hover:text-orange-400">
                            {{ $categoria->nombre }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Administración (solo para administradores autenticados) -->
        @auth
            @if (auth()->user()->rol === 'administrador')
                <div>
                    <p class="font-semibold">Administración</p>
                    <ul class="space-y-2 pl-4">
                        <li><a href="{{ route('usuarios-crud.indexCrud') }}"
                                class="block hover:text-orange-400">Usuarios</a></li>
                        <li><a href="{{ route('productos.indexCrud') }}"
                                class="block hover:text-orange-400">Productos</a></li>
                        <li><a href="{{ route('pedidos.index') }}" class="block hover:text-orange-400">Pedidos</a></li>
                        <li><a href="{{ route('descuentos.index') }}" class="block hover:text-orange-400">Descuentos</a>
                        </li>
                        <li><a href="{{ route('proveedores.index') }}"
                                class="block hover:text-orange-400">Proveedores</a></li>
                        <li><a href="{{ route('categorias.index') }}" class="block hover:text-orange-400">Categorías</a>
                        </li>
                        <li><a href="{{ route('fabricantes.index') }}"
                                class="block hover:text-orange-400">Fabricantes</a></li>
                        <li><a href="{{ route('reseñas.index') }}" class="block hover:text-orange-400">Reseñas</a></li>
                    </ul>
                </div>
            @endif
        @endauth

        <!-- Buscador móvil -->
        <div class="relative w-full">
            <input type="text" placeholder="Buscar productos..."
                class="bg-gray-700 text-white rounded-full py-2 px-4 w-full focus:outline-none focus:ring-2 focus:ring-orange-500"
                id="search-input-mobile">
            <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 p-2"
                aria-label="Buscar">
                <i class="fas fa-search text-gray-300"></i>
            </button>
        </div>

        <!-- Iconos móviles -->
        <div class="flex space-x-6 items-center justify-start pt-2">
            @auth
                <!-- Notificaciones Móvil -->
                <div class="relative">
                    <button id="notificacionesBtnMobile" class="relative hover:text-orange-400 cursor-pointer"
                        aria-label="Notificaciones">
                        <i class="fas fa-bell text-xl"></i>
                        @if (auth()->user()->unreadNotifications->count() > 0)
                            <span
                                class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    </button>

                    <!-- Menú con animación -->
                    <div id="notificacionesMenuMobile"
                        class="absolute left-0 mt-2 w-80 bg-gray-800 text-white shadow-lg rounded-xl z-50 max-h-64 overflow-y-auto transition-all transform origin-top opacity-0 scale-95 pointer-events-none scrollbar-thin scrollbar-thumb-gray-600 scrollbar-track-gray-700">
                        <ul class="p-4 space-y-3 text-sm">
                            @forelse(auth()->user()->notifications as $notification)
                                <li class="border-b border-gray-600 pb-2">
                                    <div class="text-sm">{{ $notification->data['mensaje'] }}</div>
                                    <div class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}
                                    </div>
                                    <div class="flex justify-end gap-3 mt-1">
                                        @if ($notification->unread())
                                            <form action="{{ route('notificaciones.marcar', $notification->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    class="text-blue-400 hover:text-blue-300 text-xs font-medium transition duration-150 ease-in-out">
                                                    Marcar como leído
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('notificaciones.eliminar', $notification->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                class="text-red-500 hover:text-red-400 text-xs font-medium transition duration-150 ease-in-out delete-btn"
                                                data-nombre="esta notificación" data-source="tus notificaciones"
                                                data-titulo="¿Eliminar notificación?">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            @empty
                                <li class="text-center text-gray-400">No tienes notificaciones.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <!-- Carrito -->
                <a href="{{ url('/carrito') }}" class="relative hover:text-orange-400">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    @if ($carritoCount > 0)
                        <span
                            class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse">
                            {{ $carritoCount }}
                        </span>
                    @endif
                </a>

                <!-- Wishlist -->
                <a href="{{ url('/wishlist') }}" class="relative hover:text-orange-400">
                    <i class="fas fa-heart text-xl"></i>
                    @if ($wishlistCount > 0)
                        <span
                            class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse">
                            {{ $wishlistCount }}
                        </span>
                    @endif
                </a>

                <!-- Usuario móvil -->
                <div class="relative">
                    <button id="usuarioBtnMobile" class="relative hover:text-orange-400 cursor-pointer"
                        aria-label="Usuario">
                        <i class="fas fa-user text-xl"></i>
                    </button>

                    <!-- Menú desplegable usuario móvil con animación y enlaces igual que en escritorio -->
                    <ul id="usuarioMenuMobile"
                        class="absolute left-0 mt-2 w-52 bg-gray-700 text-white rounded-xl shadow-xl z-50 opacity-0 scale-95 pointer-events-none transition-all duration-200 ease-out delay-100 py-2 divide-y divide-gray-600">
                        <li>
                            <a href="{{ route('perfil.show') }}"
                                class="block px-5 py-2 hover:bg-orange-500 hover:text-white transition-colors duration-200">
                                <i class="fas fa-user-circle mr-2"></i> Perfil
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-5 py-2 text-red-400 hover:bg-red-600 hover:text-white transition-colors duration-200 cursor-pointer">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Cerrar sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="hover:text-orange-400" aria-label="Iniciar sesión">
                    <i class="fas fa-user text-xl"></i>
                </a>
            @endauth
        </div>
    </div>
</header>

<script>
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenu.classList.toggle('hidden');
    });

    // Cerrar menú móvil al hacer clic en un enlace
    document.querySelectorAll('#mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.add('hidden');
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const inputs = [document.getElementById('search-input')];

        inputs.forEach(input => {
            if (!input) return;

            input.addEventListener('input', function() {
                const query = this.value.trim();
                const parent = this.parentNode;

                if (query.length > 0) {
                    // Mostrar loader
                    if (!parent.querySelector('#loader')) {
                        const loader = document.createElement('div');
                        loader.id = 'loader';
                        loader.innerHTML = `
            <svg class="animate-spin h-5 w-5 text-orange-400 absolute right-10 top-1/2 transform -translate-y-1/2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
            </svg>
          `;
                        parent.appendChild(loader);
                    }

                    fetch(`/buscar-productos?q=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            ocultarLoader(parent);
                            mostrarResultados(data, input);
                        });
                } else {
                    ocultarLoader(parent);
                    ocultarResultados(input);
                }
            });
        });

        function ocultarLoader(parent) {
            const loader = parent.querySelector('#loader');
            if (loader) loader.remove();
        }

        function mostrarResultados(productos, input) {
            let resultadosDiv = input.parentNode.querySelector('.resultados-busqueda');
            if (!resultadosDiv) {
                resultadosDiv = document.createElement('div');
                resultadosDiv.className =
                    'resultados-busqueda absolute bg-white text-black mt-1 rounded-md shadow-lg w-full z-50 max-h-64 overflow-y-auto border border-gray-300';
                input.parentNode.appendChild(resultadosDiv);
            }

            resultadosDiv.innerHTML = '';
            if (productos.length === 0) {
                resultadosDiv.innerHTML = '<p class="px-4 py-2 text-gray-600">No se encontraron resultados</p>';
                return;
            }

            productos.forEach(producto => {
                const item = document.createElement('a');
                item.href = `/productos/${producto.producto_id}`;
                item.className =
                    'flex items-center px-4 py-2 hover:bg-orange-100 gap-4 border-b border-gray-200 last:border-none rounded transition-colors duration-200';

                const imagen = document.createElement('img');
                imagen.src = `/images/productos/${producto.imagen}`;
                imagen.alt = producto.producto_nombre;
                imagen.className = 'w-12 h-12 object-cover rounded';

                const info = document.createElement('div');

                if (producto.precio_con_descuento < producto.precio_total) {
                    info.innerHTML = `
          <div class="flex items-center justify-between">
            <p class="font-semibold">${producto.producto_nombre} - ${producto.fabricante_nombre}</p>
            <span class="bg-orange-100 text-orange-600 text-xs font-bold px-2 py-0.5 rounded-full select-none">¡Oferta!</span>
          </div>
          <p class="text-sm text-gray-600">Stock: ${producto.stock_total}</p>
          <p class="text-sm text-orange-500 font-bold">
            ${parseFloat(producto.precio_con_descuento).toFixed(2)} €
            <span class="text-gray-400 line-through text-xs ml-2">${parseFloat(producto.precio_total).toFixed(2)} €</span>
          </p>`;
                } else {
                    info.innerHTML = `
          <p class="font-semibold">${producto.producto_nombre} - ${producto.fabricante_nombre}</p>
          <p class="text-sm text-gray-600">Stock: ${producto.stock_total}</p>
          <p class="text-sm text-orange-500 font-bold">${parseFloat(producto.precio_total).toFixed(2)} €</p>`;
                }

                item.appendChild(imagen);
                item.appendChild(info);
                resultadosDiv.appendChild(item);
            });
        }

        function ocultarResultados(input) {
            const resultadosDiv = input.parentNode.querySelector('.resultados-busqueda');
            if (resultadosDiv) resultadosDiv.remove();
        }

        document.addEventListener('click', function(e) {
            inputs.forEach(input => {
                if (input && !input.contains(e.target)) {
                    ocultarResultados(input);
                    ocultarLoader(input.parentNode);
                }
            });
        });
    });

    // Hover menú de categorías
    const menuContainer = document.getElementById('menu-categorias');
    const menu = document.getElementById('categorias-menu');
    let hideTimeout;

    menuContainer.addEventListener('mouseenter', () => {
        clearTimeout(hideTimeout);
        menu.classList.remove('hidden');
        menu.previousElementSibling.setAttribute('aria-expanded', 'true');
        setTimeout(() => {
            menu.classList.add('opacity-100');
        }, 10);
    });

    menuContainer.addEventListener('mouseleave', () => {
        menu.classList.remove('opacity-100');
        menu.previousElementSibling.setAttribute('aria-expanded', 'false');
        hideTimeout = setTimeout(() => {
            menu.classList.add('hidden');
        }, 150);
    });

    // Toggle menú usuario
    document.addEventListener('DOMContentLoaded', () => {
        const notificacionesBtnMobile = document.getElementById('notificacionesBtnMobile');
        const notificacionesMenuMobile = document.getElementById('notificacionesMenuMobile');

        notificacionesBtnMobile.addEventListener('click', (e) => {
            e.stopPropagation();
            const visible = notificacionesMenuMobile.classList.contains('opacity-100');

            notificacionesMenuMobile.classList.toggle('opacity-100', !visible);
            notificacionesMenuMobile.classList.toggle('scale-100', !visible);
            notificacionesMenuMobile.classList.toggle('opacity-0', visible);
            notificacionesMenuMobile.classList.toggle('scale-95', visible);
            notificacionesMenuMobile.classList.toggle('pointer-events-none', visible);
        });

        document.addEventListener('click', (e) => {
            if (!notificacionesMenuMobile.contains(e.target) && !notificacionesBtnMobile.contains(e
                    .target)) {
                notificacionesMenuMobile.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                notificacionesMenuMobile.classList.remove('opacity-100', 'scale-100');
            }
        });
    });

    // Toggle menú usuario móvil
    document.addEventListener('DOMContentLoaded', () => {
        const usuarioBtnMobile = document.getElementById('usuarioBtnMobile');
        const usuarioMenuMobile = document.getElementById('usuarioMenuMobile');

        usuarioBtnMobile.addEventListener('click', (e) => {
            e.stopPropagation();
            const visible = usuarioMenuMobile.classList.contains('opacity-100');

            usuarioMenuMobile.classList.toggle('opacity-100', !visible);
            usuarioMenuMobile.classList.toggle('scale-100', !visible);
            usuarioMenuMobile.classList.toggle('opacity-0', visible);
            usuarioMenuMobile.classList.toggle('scale-95', visible);
            usuarioMenuMobile.classList.toggle('pointer-events-none', visible);
        });

        document.addEventListener('click', (e) => {
            if (!usuarioMenuMobile.contains(e.target) && !usuarioBtnMobile.contains(e.target)) {
                usuarioMenuMobile.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                usuarioMenuMobile.classList.remove('opacity-100', 'scale-100');
            }
        });
    });
</script>

@if (Auth::check() && Auth::user()->rol === 'administrador')
    <script>
        const menuAdminContainer = document.getElementById('menu-administracion');
        const menuAdmin = document.getElementById('administracion-menu');

        menuAdminContainer.addEventListener('mouseenter', () => {
            clearTimeout(hideTimeout);
            menuAdmin.classList.remove('hidden');
            menuAdmin.previousElementSibling.setAttribute('aria-expanded', 'true');
            setTimeout(() => {
                menuAdmin.classList.add('opacity-100');
            }, 10);
        });

        menuAdminContainer.addEventListener('mouseleave', () => {
            menuAdmin.classList.remove('opacity-100');
            menuAdmin.previousElementSibling.setAttribute('aria-expanded', 'false');
            hideTimeout = setTimeout(() => {
                menuAdmin.classList.add('hidden');
            }, 150);
        });
    </script>
@endif

<style>
    @keyframes slideBounce {
        0% {
            transform: translateX(-100%);
            opacity: 0;
        }

        80% {
            transform: translateX(10%);
        }

        100% {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .animate-slideBounce {
        animation: slideBounce 0.7s ease-out;
    }

    @media (max-width: 1214px) {
        .xl\:block {
            display: none !important;
        }
    }
</style>

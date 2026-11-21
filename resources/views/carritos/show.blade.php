@extends('components.layout')

@section('title', 'Carrito - Sportify')

@section('content')
    <div class="container mx-auto py-8 px-4">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-10 flex items-center justify-center gap-3">
            <i class="fas fa-shopping-cart animate-bounce text-5xl text-orange-500"></i>
            Tu Carrito de Compras
        </h1>

        @if ($carrito && $carrito->carrito_detalles->count())
            <!-- Encima de "Pago Seguro" -->
            <div class="mb-10 flex justify-center items-center text-sm text-gray-300 uppercase tracking-wide space-x-4">
                <div class="flex items-center gap-2">
                    <span
                        class="w-6 h-6 flex items-center justify-center rounded-full bg-orange-500 text-white font-bold">1</span>
                    <span>Carrito</span>
                </div>
                <span>→</span>
                <div class="flex items-center gap-2">
                    <span
                        class="w-6 h-6 flex items-center justify-center rounded-full bg-gray-600 text-white font-bold">2</span>
                    <span>Pago</span>
                </div>
                <span>→</span>
                <div class="flex items-center gap-2">
                    <span
                        class="w-6 h-6 flex items-center justify-center rounded-full bg-gray-600 text-white font-bold">3</span>
                    <span>Confirmación</span>
                </div>
            </div>

            <div class="bg-gray-800 shadow-xl rounded-lg overflow-hidden border border-gray-700">
                <table class="min-w-full text-sm text-white">
                    <thead class="bg-gray-900 text-orange-400 uppercase text-xs">
                        <tr>
                            <th class="p-4 text-left">Producto</th>
                            <th class="p-4 text-center">Talla</th>
                            <th class="p-4 text-center">Cantidad</th>
                            <th class="p-4 text-center">Precio</th>
                            <th class="p-4 text-center">Subtotal</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach ($carrito->carrito_detalles as $detalle)
                            @php
                                $producto = $detalle->productos_talla->producto;
                                $talla = $detalle->productos_talla->talla;
                                $precio = $producto->precio_con_descuento;
                                $subtotal = $precio * $detalle->cantidad;
                                $total += $subtotal;
                            @endphp
                            <tr class="border-b border-gray-700 hover:bg-gray-700 transition duration-300">
                                <td class="p-4 flex items-center gap-3">
                                    <img src="{{ asset('images/productos/' . $producto->imagen) }}"
                                        alt="{{ $producto->nombre }}" class="w-16 h-16 object-cover rounded shadow">
                                    <div>
                                        <a href="{{ route('productos.show', $producto->id) }}"
                                            class="text-orange-400 hover:underline font-semibold text-lg">
                                            {{ $producto->nombre }}
                                        </a>
                                        <p class="text-sm text-gray-400">Stock restante ({{ $talla }}):
                                            {{ $detalle->productos_talla->stock }}</p>
                                    </div>
                                </td>
                                <td class="p-4 text-center capitalize text-lg">{{ $talla }}</td>
                                <td class="p-4 text-center">
                                    <form action="{{ route('carrito.actualizar', $detalle->id) }}" method="POST"
                                        class="flex items-center justify-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="cantidad"
                                            class="bg-gray-900 text-white rounded px-3 py-1 text-sm border border-gray-600 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-500"
                                            onchange="this.form.submit()" required>
                                            @for ($i = 1; $i <= $detalle->productos_talla->stock + $detalle->cantidad; $i++)
                                                <option value="{{ $i }}"
                                                    {{ $i == $detalle->cantidad ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </form>
                                </td>
                                <td class="p-4 text-center text-lg">
                                    @if ($producto->precio_total > $producto->precio_con_descuento)
                                        <span class="line-through text-gray-500 text-sm mr-1">
                                            {{ number_format($producto->precio_total, 2) }} €
                                        </span>
                                    @endif
                                    <span class="text-green-400">{{ number_format($precio, 2) }} €</span>
                                </td>
                                <td class="p-4 text-center text-lg">{{ number_format($subtotal, 2) }} €</td>
                                <td class="p-4 text-center">
                                    <form action="{{ route('carrito.eliminar', $detalle->id) }}" method="POST"
                                        class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-500 hover:text-red-700 transition duration-200 text-xl cursor-pointer delete-btn"
                                            data-nombre="{{ $producto->nombre }}" data-source="tu carrito de compras"
                                            data-titulo="¿Eliminar producto?" title="Eliminar de tu carrito">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Resumen total --}}
                <div class="p-6 bg-gray-900 border-t border-gray-700">
                    <div class="text-right">
                        <p class="text-lg text-gray-400">Total sin descuento:</p>
                        <p class="text-2xl text-orange-400 font-bold mb-2">{{ number_format($total, 2) }} €</p>

                        @if (session('descuento'))
                            @php
                                $descuento = session('descuento');
                                $totalConDescuento = $total - $total * ($descuento / 100);
                            @endphp
                            <p class="text-sm text-gray-400">Descuento aplicado ({{ $descuento }}%)</p>
                            <p class="text-lg text-red-400">-{{ number_format($total - $totalConDescuento, 2) }} €</p>
                            <p class="text-2xl text-green-500 font-bold mt-2">
                                Total con descuento: {{ number_format($totalConDescuento, 2) }} €
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Cupón --}}
            <div class="mt-8 bg-gray-800 p-4 rounded-lg shadow border border-gray-700">
                <form action="{{ route('carrito.aplicarCupon') }}" method="POST"
                    class="flex flex-col sm:flex-row items-center gap-4">
                    @csrf
                    <input type="text" name="cupon" id="cupon" placeholder="Introduce tu código de cupón"
                        class="w-full sm:w-64 bg-gray-900 text-white px-4 py-2 rounded-lg border focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 placeholder-gray-500 {{ $errors->has('cupon') ? 'border-red-500 ring-red-500' : 'border-gray-600' }}"
                        required>
                    <button type="submit"
                        class="w-full sm:w-auto bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 cursor-pointer">
                        Aplicar Cupón
                    </button>
                </form>
            </div>

            {{-- Botones de acción --}}
            <div class="mt-10 flex flex-col sm:flex-row justify-between items-center gap-6">
                <a href="{{ route('productos.index') }}"
                    class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-full shadow-md flex items-center gap-2 transition">
                    <i class="fas fa-arrow-left"></i> Seguir comprando
                </a>

                <a href="{{ route('pago.index') }}"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-full shadow-md flex items-center gap-2 transition">
                    <i class="fas fa-credit-card"></i> Finalizar compra
                </a>
            </div>
        @else
            <div class="text-center text-gray-400 mt-10 flex flex-col items-center">
                <i class="fas fa-shopping-basket text-6xl text-orange-500 mb-4 animate-pulse"></i>
                <p class="text-lg">Tu carrito está vacío.</p>
                <a href="{{ route('productos.index') }}"
                    class="mt-4 text-orange-400 hover:underline font-semibold text-lg">¡Empieza a comprar ahora!</a>
            </div>
        @endif
    </div>
@endsection

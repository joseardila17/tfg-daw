@extends('components.layout')

@section('title', 'Pago - Sportify')

@section('content')
    <div class="container mx-auto py-12 px-6 max-w-7xl">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-10 flex items-center justify-center gap-3">
            <i class="fas fa-credit-card text-orange-500 text-4xl"></i>
            Pago Seguro
        </h1>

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
                    class="w-6 h-6 flex items-center justify-center rounded-full bg-orange-500 text-white font-bold">2</span>
                <span>Pago</span>
            </div>
            <span>→</span>
            <div class="flex items-center gap-2">
                <span class="w-6 h-6 flex items-center justify-center rounded-full bg-gray-600 text-white font-bold">3</span>
                <span>Confirmación</span>
            </div>
        </div>

        @if ($carrito && $carrito->carrito_detalles->count())
            <section aria-label="Resumen de pedido"
                class="mb-12 bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-700">
                <header class="bg-gradient-to-r from-orange-600 to-orange-400 p-6">
                    <h2 class="text-2xl font-semibold text-white text-center tracking-wide">Resumen de tu pedido</h2>
                </header>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm md:text-base border-collapse">
                        <thead class="bg-gray-900 text-gray-300 uppercase text-left">
                            <tr>
                                <th class="p-5">Producto</th>
                                <th class="p-5 text-center">Talla</th>
                                <th class="p-5 text-center">Cantidad</th>
                                <th class="p-5 text-center">Precio</th>
                                <th class="p-5 text-center">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @php $total = 0; @endphp
                            @foreach ($carrito->carrito_detalles as $detalle)
                                @php
                                    $producto = $detalle->productos_talla->producto;
                                    $talla = $detalle->productos_talla->talla;
                                    $precio = $producto->precio_con_descuento;
                                    $subtotal = $precio * $detalle->cantidad;
                                    $total += $subtotal;
                                @endphp
                                <tr class="hover:bg-gray-700 transition duration-300 ease-in-out">
                                    <td class="p-5 flex items-center gap-5">
                                        <img src="{{ asset('images/productos/' . $producto->imagen) }}"
                                            alt="{{ $producto->nombre }}"
                                            class="w-20 h-20 object-cover rounded-lg shadow-md border border-gray-600" />
                                        <div>
                                            <a href="{{ route('productos.show', $producto->id) }}"
                                                class="text-orange-400 font-semibold hover:underline text-lg line-clamp-2"
                                                title="{{ $producto->nombre }}">
                                                {{ $producto->nombre }}
                                            </a>
                                        </div>
                                    </td>
                                    <td class="p-5 text-center align-middle font-medium text-gray-300">
                                        {{ Str::ucfirst($talla) }}</td>
                                    <td class="p-5 text-center align-middle font-medium text-gray-300">
                                        {{ $detalle->cantidad }}</td>
                                    <td class="p-5 text-center align-middle font-semibold text-gray-200">
                                        @if ($producto->precio_total > $producto->precio_con_descuento)
                                            <span
                                                class="line-through text-gray-500 mr-2">{{ number_format($producto->precio_total, 2) }}
                                                €</span>
                                        @endif
                                        <span class="text-orange-400">{{ number_format($precio, 2) }} €</span>
                                    </td>
                                    <td class="p-5 text-center align-middle font-bold text-orange-400">
                                        {{ number_format($subtotal, 2) }} €</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div
                    class="p-6 bg-gray-900 border-t border-gray-700 flex flex-col md:flex-row md:justify-between md:items-center">
                    <div class="text-gray-400 text-lg font-semibold">
                        Total:
                        <span class="text-3xl text-orange-400 font-extrabold ml-3">{{ number_format($total, 2) }} €</span>
                    </div>

                    @if (session('descuento'))
                        @php
                            $descuento = session('descuento');
                            $totalConDescuento = $total - $total * ($descuento / 100);
                        @endphp
                        <div class="mt-4 md:mt-0 text-right space-y-1">
                            <p class="text-lg text-gray-400 font-semibold">
                                Descuento <span class="text-orange-500">({{ $descuento }}%)</span>:
                                <span class="text-red-500 font-bold">{{ number_format($total - $totalConDescuento, 2) }}
                                    €</span>
                            </p>
                            <p class="text-xl font-bold text-green-500">
                                Total con descuento:
                                <span>{{ number_format($totalConDescuento, 2) }} €</span>
                            </p>
                        </div>
                    @endif
                </div>
            </section>

            <section aria-label="Formulario de datos de facturación"
                class="bg-gray-800 rounded-2xl shadow-xl border border-gray-700 p-8 max-w-4xl mx-auto">
                <h2 class="text-2xl font-semibold text-center text-orange-400 mb-8 tracking-wide">Datos de Facturación</h2>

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
                            class="w-6 h-6 flex items-center justify-center rounded-full bg-orange-500 text-white font-bold">2</span>
                        <span>Pago</span>
                    </div>
                    <span>→</span>
                    <div class="flex items-center gap-2">
                        <span
                            class="w-6 h-6 flex items-center justify-center rounded-full bg-orange-500 text-white font-bold">3</span>
                        <span>Confirmación</span>
                    </div>
                </div>

                <p class="text-center text-gray-400 text-sm mt-2 mb-6">
                    <i class="fas fa-lock mr-1 text-green-400"></i> Tu información está cifrada y protegida.
                </p>

                <form action="{{ route('pago.confirmar') }}" method="POST" class="space-y-8" x-data="{ metodoPago: '{{ old('metodo_pago', 'tarjeta') }}' }"
                    novalidate>
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Nombre completo -->
                        <div>
                            <label for="nombre_completo" class="block mb-2 text-gray-400 font-semibold">Nombre
                                completo</label>
                            <input type="text" id="nombre_completo" name="nombre_completo"
                                placeholder="Ingresa tu nombre completo" required
                                value="{{ old('nombre_completo', auth()->user()->nombre . ' ' . auth()->user()->apellidos) }}"
                                class="w-full rounded-lg bg-gray-700 text-white p-4 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out {{ $errors->has('nombre_completo') ? 'border border-red-600 ring-red-600' : 'border border-transparent' }}" />
                            @error('nombre_completo')
                                <p class="mt-1 text-red-500 text-sm font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Correo electrónico -->
                        <div>
                            <label for="email" class="block mb-2 text-gray-400 font-semibold">Correo electrónico</label>
                            <input type="email" id="email" name="email" placeholder="Ingresa tu correo electrónico"
                                required value="{{ old('email', auth()->user()->email) }}"
                                class="w-full rounded-lg bg-gray-700 text-white p-4 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out {{ $errors->has('email') ? 'border border-red-600 ring-red-600' : 'border border-transparent' }}" />
                            @error('email')
                                <p class="mt-1 text-red-500 text-sm font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Dirección de envío -->
                        <div>
                            <label for="direccion" class="block mb-2 text-gray-400 font-semibold">Dirección de envío</label>
                            <input type="text" id="direccion" name="direccion"
                                placeholder="Ingresa tu dirección de envío" required
                                value="{{ old('direccion', auth()->user()->direccion) }}"
                                class="w-full rounded-lg bg-gray-700 text-white p-4 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out {{ $errors->has('direccion') ? 'border border-red-600 ring-red-600' : 'border border-transparent' }}" />
                            @error('direccion')
                                <p class="mt-1 text-red-500 text-sm font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Teléfono -->
                        <div>
                            <label for="telefono" class="block mb-2 text-gray-400 font-semibold">Teléfono</label>
                            <input type="tel" id="telefono" name="telefono" placeholder="Ingresa tu número de teléfono"
                                required value="{{ old('telefono', auth()->user()->telefono) }}"
                                class="w-full rounded-lg bg-gray-700 text-white p-4 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out {{ $errors->has('telefono') ? 'border border-red-600 ring-red-600' : 'border border-transparent' }}" />
                            @error('telefono')
                                <p class="mt-1 text-red-500 text-sm font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Método de pago -->
                        <div class="md:col-span-2">
                            <label for="metodo_pago" class="block mb-2 text-gray-400 font-semibold">Método de pago</label>
                            <select id="metodo_pago" name="metodo_pago" x-model="metodoPago" required
                                class="w-full rounded-lg bg-gray-700 text-white p-4 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out {{ $errors->has('metodo_pago') ? 'border border-red-600 ring-red-600' : 'border border-transparent' }}">
                                <option value="tarjeta" {{ old('metodo_pago') == 'tarjeta' ? 'selected' : '' }}>Tarjeta de
                                    crédito/débito</option>
                                <option value="paypal" {{ old('metodo_pago') == 'paypal' ? 'selected' : '' }}>PayPal
                                </option>
                                <option value="transferencia"
                                    {{ old('metodo_pago') == 'transferencia' ? 'selected' : '' }}>Transferencia bancaria
                                </option>
                            </select>
                            @error('metodo_pago')
                                <p class="mt-1 text-red-500 text-sm font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Campos para Transferencia Bancaria -->
                        <div x-show="metodoPago === 'transferencia'" x-transition
                            class="md:col-span-2 space-y-6 pt-4 border-t border-gray-700">
                            <div>
                                <label for="numero_cuenta" class="block mb-2 text-gray-400 font-semibold">Número de
                                    cuenta</label>
                                <input type="text" id="numero_cuenta" name="numero_cuenta"
                                    placeholder="Ingresa tu número de cuenta" value="{{ old('numero_cuenta') }}"
                                    class="w-full rounded-lg bg-gray-700 text-white p-4 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out {{ $errors->has('numero_cuenta') ? 'border border-red-600 ring-red-600' : 'border border-transparent' }}" />
                                @error('numero_cuenta')
                                    <p class="mt-1 text-red-500 text-sm font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <p class="text-sm text-gray-400">Una vez realizada la transferencia, recibirás un correo de
                                confirmación.</p>
                        </div>

                        <!-- Campos para Tarjeta (simples, por ejemplo, número y fecha de expiración) -->
                        <div x-show="metodoPago === 'tarjeta'" x-transition
                            class="md:col-span-2 space-y-6 pt-4 border-t border-gray-700">
                            <div>
                                <label for="numero_tarjeta" class="block mb-2 text-gray-400 font-semibold">Número de
                                    tarjeta</label>
                                <input type="text" id="numero_tarjeta" name="numero_tarjeta"
                                    placeholder="1234 5678 9012 3456" maxlength="19" value="{{ old('numero_tarjeta') }}"
                                    class="w-full rounded-lg bg-gray-700 text-white p-4 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out {{ $errors->has('numero_tarjeta') ? 'border border-red-600 ring-red-600' : 'border border-transparent' }}" />
                                @error('numero_tarjeta')
                                    <p class="mt-1 text-red-500 text-sm font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label for="fecha_expiracion" class="block mb-2 text-gray-400 font-semibold">Fecha
                                        expiración</label>
                                    <input type="month" id="fecha_expiracion" name="fecha_expiracion"
                                        value="{{ old('fecha_expiracion') }}" min="{{ date('Y-m') }}"
                                        class="w-full rounded-lg bg-gray-700 text-white p-4 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out {{ $errors->has('fecha_expiracion') ? 'border border-red-600 ring-red-600' : 'border border-transparent' }}" />
                                    @error('fecha_expiracion')
                                        <p class="mt-1 text-red-500 text-sm font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="cvv" class="block mb-2 text-gray-400 font-semibold">CVV
                                        <i class="fas fa-info-circle text-gray-400"
                                            title="Código de 3 o 4 dígitos detrás de tu tarjeta"></i></label>
                                    <input type="password" id="cvv" name="cvv" maxlength="4"
                                        placeholder="123¿4?" value="{{ old('cvv') }}"
                                        class="w-full rounded-lg bg-gray-700 text-white p-4 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out {{ $errors->has('cvv') ? 'border border-red-600 ring-red-600' : 'border border-transparent' }}" />
                                    @error('cvv')
                                        <p class="mt-1 text-red-500 text-sm font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Campos para PayPal (por simplicidad, no se piden datos extra, se redirige) -->
                        <p x-show="metodoPago === 'paypal'"
                            class="md:col-span-2 text-center text-orange-400 font-semibold text-lg pt-6">
                            Serás redirigido a PayPal para completar tu pago de forma segura.
                        </p>
                    </div>

                    <div class="text-center mt-12">
                        <button type="submit" id="submitBtn"
                            class="bg-orange-500 text-white px-8 py-3 rounded-full font-semibold uppercase tracking-wider hover:bg-orange-600 transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-opacity-50 cursor-pointer">
                            <i class="fas fa-check-circle mr-2"></i>
                            Confirmar pago
                        </button>
                    </div>
                </form>
            </section>
        @else
            <p class="text-center text-gray-400 text-xl py-24">No tienes productos en el carrito para realizar el pago.</p>
        @endif
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('paymentForm', () => ({
                metodoPago: '{{ old('metodo_pago', 'tarjeta') }}',
            }));
        });
    </script>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const firstError = document.querySelector('.border-red-600');
                if (firstError) {
                    firstError.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    firstError.focus();
                }
            });
        </script>
    @endif
@endsection

<style>
    .quick-preview {
        pointer-events: auto;
    }
</style>

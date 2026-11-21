@extends('components.layout')

@section('title', 'Perfil de Usuario - Sportify')

@section('content')
    {{-- Mensaje de error --}}
    @if ($errors->any())
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
            class="fixed top-6 left-1/2 transform -translate-x-1/2 flex items-center gap-3 bg-red-600 text-white px-6 py-3 rounded-xl shadow-lg shadow-red-800/30 z-50">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <div class="w-full px-6 mt-10 mb-10">
        <div
            class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 p-12 rounded-3xl shadow-2xl border border-orange-600/50">

            {{-- Título principal --}}
            <h1
                class="text-5xl font-extrabold text-center text-gradient-to-r from-orange-400 via-yellow-400 to-orange-500 mb-16 flex items-center justify-center gap-5 select-none drop-shadow-[0_2px_4px_rgba(255,140,0,0.7)]">
                <i class="fas fa-user-circle text-6xl"></i>
                Perfil de Usuario
            </h1>

            {{-- Información y acciones --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-14 mb-16">
                {{-- Datos personales --}}
                <div class="bg-gray-850 rounded-xl p-8 shadow-lg border border-orange-600/40">
                    <h2
                        class="text-3xl font-bold text-orange-400 border-b border-orange-600 pb-4 mb-8 select-none flex items-center gap-3">
                        <i class="fas fa-id-card-alt text-3xl"></i> Información Personal
                    </h2>
                    <ul class="space-y-5 text-gray-300 text-lg leading-relaxed">
                        <li><span class="font-semibold text-orange-400">Nombre:</span> {{ Auth::user()->nombre }}
                            {{ Auth::user()->apellidos }}</li>
                        <li><span class="font-semibold text-orange-400">Email:</span> {{ Auth::user()->email }}</li>
                        <li><span class="font-semibold text-orange-400">Teléfono:</span> {{ Auth::user()->telefono }}</li>
                        <li><span class="font-semibold text-orange-400">Dirección:</span> {{ Auth::user()->direccion }}</li>
                        <li><span class="font-semibold text-orange-400">Nacimiento:</span>
                            {{ Auth::user()->fecha_nacimiento->format('d/m/Y') }}</li>
                        <li><span class="font-semibold text-orange-400">Género:</span>
                            {{ Str::ucfirst(Auth::user()->genero) }}</li>
                    </ul>
                </div>

                {{-- Acciones --}}
                <div class="bg-gray-850 rounded-xl p-8 shadow-lg border border-orange-600/40 flex flex-col justify-between">
                    <h2
                        class="text-3xl font-bold text-orange-400 border-b border-orange-600 pb-4 mb-10 select-none flex items-center gap-3">
                        <i class="fas fa-cogs text-3xl"></i> Acciones
                    </h2>
                    <div class="space-y-6">
                        <a href="{{ route('perfil.edit') }}"
                            class="block bg-yellow-700 hover:bg-yellow-600 text-white font-semibold text-center py-4 px-8 rounded-xl shadow-md transition duration-300">
                            <i class="fas fa-edit mr-3"></i> Editar perfil
                        </a>
                        <a href="{{ route('perfil.changePassword') }}"
                            class="block bg-blue-800 hover:bg-blue-700 text-white font-semibold text-center py-4 px-8 rounded-xl shadow-md transition duration-300">
                            <i class="fas fa-key mr-3"></i> Cambiar contraseña
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="">
                            @csrf
                            <button type="submit"
                                class="w-full bg-red-600 hover:bg-red-500 text-white font-semibold py-4 rounded-xl shadow-md transition duration-300 cursor-pointer">
                                <i class="fas fa-sign-out-alt mr-3"></i> Cerrar sesión
                            </button>
                        </form>

                        <form action="{{ route('perfil.eliminarCuenta') }}" method="POST" id="eliminarCuentaForm">
                            @csrf
                            @method('DELETE')
                            <button type="button" id="eliminarCuentaBtn"
                                class="w-full bg-red-800 hover:bg-red-700 text-white font-semibold py-4 rounded-xl shadow-md transition duration-300 cursor-pointer disabled:bg-gray-600 disabled:cursor-not-allowed"
                                @if (Auth::user()->rol == 'administrador') disabled title="No puedes eliminar una cuenta de administrador" @endif>
                                <i class="fas fa-trash-alt mr-3"></i> Eliminar cuenta
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Historial de pedidos --}}
            <div class="bg-gray-850 rounded-xl p-8 shadow-lg border border-orange-600/40">
                <h2 class="text-4xl font-bold text-orange-400 mb-8 select-none flex items-center gap-4">
                    <i class="fas fa-box-open text-4xl"></i> Historial de Pedidos
                </h2>

                @if ($pedidos->isEmpty())
                    <p class="text-gray-400 italic text-lg">No has realizado ningún pedido aún.</p>
                @else
                    <div class="overflow-x-auto rounded-lg border border-orange-600">
                        <table class="min-w-full divide-y divide-orange-600 text-sm text-gray-300">
                            <thead class="bg-gray-900 text-orange-400 text-left uppercase tracking-wide">
                                <tr>
                                    <th class="px-7 py-4 font-semibold">#</th>
                                    <th class="px-7 py-4 font-semibold">Fecha</th>
                                    <th class="px-7 py-4 font-semibold">Estado</th>
                                    <th class="px-7 py-4 font-semibold">Total</th>
                                    <th class="px-7 py-4 font-semibold">Productos</th>
                                    <th class="px-7 py-4 font-semibold">Devueltas</th>
                                    <th class="px-7 py-4 font-semibold">Dirección</th>
                                    <th class="px-7 py-4 font-semibold text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-orange-600">
                                @foreach ($pedidos as $pedido)
                                    <tr class="hover:bg-orange-900/20 transition-colors duration-300">
                                        <td class="px-7 py-5 font-semibold text-white whitespace-nowrap">
                                            #{{ $pedido->id }}</td>
                                        <td class="px-7 py-5 whitespace-nowrap">{{ $pedido->fecha->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-7 py-5 whitespace-nowrap">
                                            <span
                                                class="inline-block px-4 py-1 rounded-full bg-orange-500/30 text-orange-300 text-xs font-semibold tracking-wide">
                                                {{ ucfirst($pedido->estado) }}
                                            </span>
                                        </td>
                                        <td class="px-7 py-5 whitespace-nowrap font-mono">
                                            {{ number_format($pedido->total, 2) }} €</td>
                                        <td class="px-7 py-5 max-w-xs space-y-2 text-sm leading-snug">
                                            @foreach ($pedido->pedido_detalles as $detalle)
                                                <div class="truncate">
                                                    - <span
                                                        class="font-semibold text-orange-400">{{ $detalle->productos_talla->producto->nombre }}</span>
                                                    (Talla: <span
                                                        class="italic">{{ $detalle->productos_talla->talla }}</span>,
                                                    Cant: {{ $detalle->cantidad }})
                                                </div>
                                            @endforeach
                                        </td>
                                        <td
                                            class="px-7 py-5 max-w-xs space-y-2 text-sm leading-snug text-red-400 font-semibold">
                                            @foreach ($pedido->pedido_detalles as $detalle)
                                                @if ($detalle->cantidad_devuelta > 0)
                                                    <div class="truncate">
                                                        - {{ $detalle->cantidad_devuelta }}
                                                    </div>
                                                @else
                                                    <div class="truncate text-gray-600">- 0</div>
                                                @endif
                                            @endforeach
                                        </td>
                                        <td class="px-7 py-5 max-w-xs truncate">{{ $pedido->direccion_envio }}</td>
                                        <td class="px-7 py-5 text-center whitespace-nowrap">
                                            @php
                                                $puedeDevolver = \Carbon\Carbon::parse($pedido->fecha)->greaterThan(
                                                    \Carbon\Carbon::now()->subMonth(),
                                                );
                                                $productosData = $pedido->pedido_detalles->map(
                                                    fn($detalle) => [
                                                        'id' => $detalle->productos_talla->id,
                                                        'nombre' => $detalle->productos_talla->producto->nombre,
                                                        'cantidad' => $detalle->cantidad,
                                                        'talla' => $detalle->productos_talla->talla,
                                                    ],
                                                );
                                                $tieneDevoluciones =
                                                    $pedido->pedido_detalles->sum('cantidad_devuelta') > 0;
                                                $hayCantidad = $pedido->pedido_detalles->sum('cantidad') > 0;
                                            @endphp

                                            <div class="flex flex-wrap justify-center gap-3">
                                                <button type="button"
                                                    class="text-white font-semibold py-2 px-4 rounded-md
                                        {{ !$puedeDevolver || !$hayCantidad ? 'bg-gray-700 hover:bg-gray-700 cursor-not-allowed' : 'bg-red-600 hover:bg-red-700 cursor-pointer' }} devolver-btn shadow-md transition duration-300"
                                                    data-pedido-id="{{ $pedido->id }}"
                                                    data-nombre="Pedido #{{ $pedido->id }}"
                                                    data-fecha="{{ $pedido->fecha->format('d/m/Y') }}"
                                                    data-productos='@json($productosData)'
                                                    {{ !$puedeDevolver || !$hayCantidad ? 'disabled' : '' }}
                                                    title="{{ !$puedeDevolver ? 'El periodo de devolución ha expirado' : (!$hayCantidad ? 'Este pedido no tiene productos disponibles para devolver' : '') }}">
                                                    <i class="fas fa-undo mr-1"></i>
                                                    {{ !$puedeDevolver ? 'Expirado' : (!$hayCantidad ? 'No disponible' : 'Devolver') }}
                                                </button>

                                                <a href="{{ route('factura.generar', $pedido->id) }}"
                                                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md shadow-md transition duration-300 flex items-center gap-2">
                                                    <i class="fas fa-file-invoice"></i> Factura
                                                </a>

                                                @if ($tieneDevoluciones)
                                                    <a href="{{ route('factura.devolucion', $pedido->id) }}"
                                                        class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold py-2 px-4 rounded-md shadow-md transition duration-300 flex items-center gap-2">
                                                        <i class="fas fa-file-invoice-dollar"></i> Factura devolución
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Eliminar cuenta
        const eliminarCuentaBtn = document.getElementById('eliminarCuentaBtn');
        const eliminarCuentaForm = document.getElementById('eliminarCuentaForm');

        eliminarCuentaBtn.addEventListener('click', function(e) {
            e.preventDefault();

            Swal.fire({
                title: '¿Estás seguro de eliminar tu cuenta?',
                text: 'Esta acción no se puede deshacer. ¿Estás seguro de que deseas eliminar tu cuenta?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Eliminar cuenta',
                cancelButtonText: 'Cancelar',
                focusConfirm: false,
                customClass: {
                    actions: 'flex justify-end space-x-3 mt-3',
                    confirmButton: 'bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md focus:outline-none text-base cursor-pointer',
                    cancelButton: 'bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md focus:outline-none text-base cursor-pointer',
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    eliminarCuentaForm.submit();
                }
            });
        });

        // Solicitar devolución
        const botonesDevolver = document.querySelectorAll('.devolver-btn');

        botonesDevolver.forEach(btn => {
            btn.addEventListener('click', function() {
                const pedidoId = this.dataset.pedidoId;
                const nombrePedido = this.dataset.nombre;
                const fecha = this.dataset.fecha;
                const productos = JSON.parse(this.dataset.productos || '[]');

                const selectHtml = `
            <label for="productoSeleccionado" class="block mb-1 text-left">Producto a devolver:</label>
            <select id="productoSeleccionado" class="swal2-select mb-3 w-48">
                <option value="todos">Todos</option>
                ${productos.map(p => `<option value="${p.id}">${p.nombre} (${p.talla})</option>`).join('')}
            </select>
            <div id="contenedorCantidad" class="hidden">
                <label for="cantidadSeleccionada" class="block mb-1 text-left">Cantidad:</label>
                <select id="cantidadSeleccionada" name="cantidad" class="swal2-select mb-3 w-48">
                    <!-- Se llenará dinámicamente -->
                </select>
            </div>
        `;

                Swal.fire({
                    title: 'Solicitar devolución',
                    html: `
                <form id="formDevolucion" method="POST" action="/pedidos/${pedidoId}/devolver">
                    @csrf
                    <p class="mb-2">¿Deseas solicitar la devolución de <strong>${nombrePedido}</strong> realizado el <strong>${fecha}</strong>?</p>
                    ${selectHtml}
                    <textarea id="motivoDevolucion" name="motivo" class="swal2-textarea w-full" placeholder="Ingresa el motivo de la devolución" required></textarea>
                </form>
            `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Enviar solicitud',
                    cancelButtonText: 'Cancelar',
                    focusConfirm: false,
                    preConfirm: () => {
                        const motivo = document.getElementById('motivoDevolucion')
                            .value;
                        const productoId = document.getElementById(
                            'productoSeleccionado').value;

                        if (!productoId || !motivo.trim()) {
                            Swal.showValidationMessage(
                                'Selecciona un producto y escribe el motivo');
                            return false;
                        }

                        const form = document.getElementById('formDevolucion');

                        const inputProducto = document.createElement('input');
                        inputProducto.type = 'hidden';
                        inputProducto.name = 'producto_id';
                        inputProducto.value = productoId;
                        form.appendChild(inputProducto);

                        if (productoId !== 'todos') {
                            const cantidad = document.getElementById(
                                'cantidadSeleccionada').value;
                            const inputCantidad = document.createElement('input');
                            inputCantidad.type = 'hidden';
                            inputCantidad.name = 'cantidad';
                            inputCantidad.value = cantidad;
                            form.appendChild(inputCantidad);
                        }

                        return true;
                    },
                    didOpen: () => {
                        const selectProducto = document.getElementById(
                            'productoSeleccionado');
                        const contenedorCantidad = document.getElementById(
                            'contenedorCantidad');
                        const selectCantidad = document.getElementById(
                            'cantidadSeleccionada');

                        selectProducto.addEventListener('change', function() {
                            const productoId = this.value;
                            contenedorCantidad.classList.add('hidden');
                            selectCantidad.innerHTML = '';

                            if (productoId === 'todos') return;

                            const producto = productos.find(p => p.id ==
                                productoId);
                            if (producto && producto.cantidad) {
                                for (let i = 1; i <= producto
                                    .cantidad; i++) {
                                    const option = document.createElement(
                                        'option');
                                    option.value = i;
                                    option.textContent = i;
                                    selectCantidad.appendChild(option);
                                }
                                contenedorCantidad.classList.remove(
                                    'hidden');
                            }
                        });
                    },
                    customClass: {
                        actions: 'flex justify-end space-x-3 mt-3',
                        confirmButton: 'bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-md focus:outline-none text-base cursor-pointer',
                        cancelButton: 'bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md focus:outline-none text-base cursor-pointer',
                    },
                    buttonsStyling: false
                }).then(result => {
                    if (result.isConfirmed) {
                        document.getElementById('formDevolucion').submit();
                    }
                });
            });
        });
    });
</script>

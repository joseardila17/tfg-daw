@extends('components.layout')

@section('title', 'Ver Pedidos - Sportify')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-3xl font-bold text-orange-500 mb-8 flex items-center gap-3">
            <i class="fas fa-receipt"></i> Detalles del Pedido
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-400">Nombre completo</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $pedido->usuario->nombre }} {{ $pedido->usuario->apellidos }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Fecha</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">
                    {{ \Carbon\Carbon::parse($pedido->pedido)->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Total</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $pedido->total }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Dirección envío</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $pedido->direccion_envio }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Estado</label>
                <p
                    class="mt-1 p-3 bg-gray-800 rounded-md
                                        @if ($pedido->estado == 'entregado') pedido-bg-entregado
                                        @elseif ($pedido->estado == 'pendiente')
                                            pedido-bg-pendiente
                                        @elseif ($pedido->estado == 'cancelado')
                                            pedido-bg-cancelado
                                        @elseif ($pedido->estado == 'enviado')
                                            pedido-bg-enviado
                                        @else
                                            pedido-bg-otro @endif">
                    {{ ucfirst($pedido->estado) }}
                </p>
            </div>
        </div>

        <h2 class="text-2xl font-semibold text-orange-400 mt-16 mb-6 flex items-center gap-2">
            <i class="fas fa-box-open"></i> Productos del Pedido
        </h2>

        <div class="overflow-x-auto rounded-lg">
            <table class="min-w-full divide-y divide-gray-700 bg-gray-800 text-white rounded-lg overflow-hidden">
                <thead class="bg-gray-700 text-sm uppercase text-gray-300">
                    <tr>
                        <th class="px-4 py-3 text-left">Producto</th>
                        <th class="px-4 py-3 text-left">Talla</th>
                        <th class="px-4 py-3 text-right">Cantidad</th>
                        <th class="px-4 py-3 text-right">Cantidad Devuelta</th>
                        <th class="px-4 py-3 text-right">Precio Unitario</th>
                        <th class="px-4 py-3 text-right">IVA</th>
                        <th class="px-4 py-3 text-right">Precio Base</th>
                        <th class="px-4 py-3 text-right">Precio IVA</th>
                        <th class="px-4 py-3 text-right">Precio Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @foreach ($pedido->pedido_detalles as $detalle)
                        <tr>
                            <td class="px-4 py-3">
                                {{ $detalle->productos_talla->producto->nombre }}
                            </td>
                            <td class="px-4 py-3">
                                {{ Str::ucfirst($detalle->productos_talla->talla) }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                {{ $detalle->cantidad }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                {{ $detalle->cantidad_devuelta ?? 0 }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                {{ number_format($detalle->precio_unitario, 2) }} €
                            </td>
                            <td class="px-4 py-3 text-right">
                                {{ $detalle->iva }}%
                            </td>
                            <td class="px-4 py-3 text-right">
                                {{ number_format($detalle->precio_base, 2) }} €
                            </td>
                            <td class="px-4 py-3 text-right">
                                {{ number_format($detalle->precio_iva, 2) }} €
                            </td>
                            <td class="px-4 py-3 text-right font-semibold">
                                {{ number_format($detalle->precio_total, 2) }} €
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-10 flex justify-between flex-wrap gap-4">
            <a href="{{ route('pedidos.index') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i> Volver
            </a>

            <div class="flex gap-4">
                <a href="{{ route('pedidos.edit', $pedido->id) }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-edit mr-2"></i> Editar
                </a>

                <form method="POST" action="{{ route('pedidos.destroy', $pedido->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                        class="delete-btn bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer"
                        data-nombre="este pedido" data-source="su lista de pedidos" data-titulo="¿Eliminar pedido?"
                        title="Eliminar pedido">
                        <i class="fas fa-trash-alt mr-2"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .pedido-bg-entregado {
        background-color: #16a34a;
    }

    /* green-600 */
    .pedido-bg-pendiente {
        background-color: #ca8a04;
    }

    /* yellow-600 */
    .pedido-bg-cancelado {
        background-color: #dc2626;
    }

    /* red-600 */
    .pedido-bg-enviado {
        background-color: #2563eb;
    }

    /* blue-600 */
    .pedido-bg-otro {
        background-color: #6b7280;
    }

    /* gray-500 */
</style>

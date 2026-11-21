@extends('components.layout')

@section('title', 'Ver Pedidos - Sportify')

@section('content')
    <form action="{{ route('pedidos.update', $pedido->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="max-w-5xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
            <h1 class="text-3xl font-bold text-orange-500 mb-8 flex items-center gap-3">
                <i class="fas fa-receipt"></i> Editar Pedido
            </h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400">Total</label>
                    <p class="mt-1 p-3 bg-gray-800 rounded-md font-semibold">{{ number_format($pedido->total, 2) }} €</p>
                </div>

                <div>
                    <label for="direccion_envio" class="block text-sm font-medium text-gray-400">Dirección envío</label>
                    <input type="text" name="direccion_envio" id="direccion_envio"
                        class="mt-1 p-3 bg-gray-800 rounded-md w-full text-white focus:outline-none focus:ring-2 focus:ring-orange-400"
                        value="{{ old('direccion_envio', $pedido->direccion_envio) }}">
                    @error('direccion_envio')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="estado" class="block text-sm font-medium text-gray-400">Estado</label>
                    <select name="estado" id="estado"
                        class="mt-1 p-3 bg-gray-800 rounded-md w-full text-white focus:outline-none focus:ring-2 focus:ring-orange-400">
                        @foreach (['pendiente', 'enviado', 'entregado', 'cancelado'] as $estado)
                            <option value="{{ $estado }}" {{ $pedido->estado === $estado ? 'selected' : '' }}>
                                {{ ucfirst($estado) }}
                            </option>
                        @endforeach
                    </select>
                    @error('estado')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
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
                            <th class="px-4 py-3 text-right">Precio Unitario</th>
                            <th class="px-4 py-3 text-right">IVA</th>
                            <th class="px-4 py-3 text-right">Total</th>
                            <th class="px-4 py-3 text-right">Cantidad Devuelta</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach ($pedido->pedido_detalles as $detalle)
                            <tr>
                                <td class="px-4 py-3">
                                    {{ $detalle->productos_talla->producto->nombre }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ ucfirst($detalle->productos_talla->talla) }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <input type="number" name="cantidades[{{ $detalle->id }}]"
                                        class="w-20 text-right p-1 bg-gray-700 rounded text-white" min="0"
                                        value="{{ $detalle->cantidad }}">
                                    @error('cantidades.' . $detalle->id)
                                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                                    @enderror
                                </td>
                                <td class="px-4 py-3 text-right">
                                    {{ number_format($detalle->precio_unitario, 2) }} €
                                </td>
                                <td class="px-4 py-3 text-right">
                                    {{ $detalle->iva }}%
                                </td>
                                <td class="px-4 py-3 text-right font-semibold">
                                    {{ number_format($detalle->precio_total, 2) }} €
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if(isset($detalle->cantidad_devuelta) && $detalle->cantidad_devuelta > 0)
                                        {{ $detalle->cantidad_devuelta }}
                                    @endif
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

                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer">
                    <i class="fas fa-save mr-2"></i> Guardar cambios
                </button>
            </div>
        </div>
    </form>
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

@extends('components.layout')

@section('title', 'Ver Proveedores - Sportify')

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-3xl font-bold text-orange-500 mb-8 flex items-center gap-3">
            <i class="fas fa-industry"></i> Detalles del Proveedor
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <div>
                <label class="block text-sm font-medium text-gray-400">Nombre</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $proveedor->nombre }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400">Contacto</label>
                <p class="mt-1 p-3 bg-gray-800 rounded-md">{{ $proveedor->contacto }}</p>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-blue-400 mb-4 flex items-center gap-2">
            <i class="fas fa-boxes"></i> Compras Realizadas
        </h2>

        @if (empty($proveedor->compras_proveedores) || $proveedor->compras_proveedores->isEmpty())
            <p class="text-gray-400">Este proveedor aún no tiene compras registradas.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-800 text-gray-300 uppercase text-xs">
                        <tr>
                            <th class="p-3">#ID</th>
                            <th class="p-3">Fecha</th>
                            <th class="p-3">Productos</th>
                            <th class="p-3">Total (€)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach ($proveedor->compras_proveedores as $compra)
                            <tr class="hover:bg-gray-800 transition">
                                <td class="p-3">{{ $compra->id }}</td>
                                <td class="p-3">
                                    {{ \Carbon\Carbon::parse($compra->fecha)->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}
                                </td>
                                <td class="p-3">
                                    <ul class="list-disc pl-4">
                                        @foreach ($compra->compra_detalles as $detalle)
                                            <li>
                                                {{ $detalle->producto_talla->producto->nombre }} - Talla
                                                {{ $detalle->producto_talla->talla }}:
                                                {{ $detalle->cantidad }} x
                                                {{ number_format($detalle->precio_unitario, 2) }}€
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="p-3 font-semibold text-green-400">
                                    {{ number_format($compra->compra_detalles->sum(fn($d) => $d->cantidad * $d->precio_unitario), 2) }}
                                    €
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="mt-10 flex justify-between flex-wrap gap-4">
            <a href="{{ route('proveedores.index') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i> Volver
            </a>

            <div class="flex gap-4">
                <a href="{{ route('proveedores.edit', $proveedor) }}"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-edit mr-2"></i> Editar
                </a>

                <form method="POST" action="{{ route('proveedores.destroy', $proveedor) }}">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                        class="delete-btn bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer"
                        data-nombre="{{ $proveedor->nombre }}" data-source="su ficha de proveedor"
                        data-titulo="¿Eliminar proveedor?" title="Eliminar proveedor">
                        <i class="fas fa-trash-alt mr-2"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

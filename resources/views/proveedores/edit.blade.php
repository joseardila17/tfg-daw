@extends('components.layout')

@section('content')
    <div class="max-w-3xl mx-auto px-6 py-10 bg-gray-900 rounded-xl shadow-md text-white">
        <h1 class="text-4xl font-bold text-center text-orange-500 mb-8 flex items-center justify-center gap-3">
            <i class="fas fa-truck"></i>
            Editar Proveedor
        </h1>

        <form action="{{ route('proveedores.update', $proveedor) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <!-- Nombre -->
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-300">Nombre</label>
                    <div class="relative mt-2">
                        <input type="text" id="nombre" name="nombre" required placeholder="Nombre del proveedor"
                            value="{{ old('nombre', $proveedor->nombre) }}"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border
                            {{ $errors->has('nombre') ? 'border-red-500' : 'border-gray-600' }}
                            focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out">
                        <i
                            class="fas fa-truck-loading absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('nombre')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contacto -->
                <div>
                    <label for="contacto" class="block text-sm font-medium text-gray-300">Contacto</label>
                    <div class="relative mt-2">
                        <input type="text" id="contacto" name="contacto" placeholder="Teléfono, email u otro contacto"
                            value="{{ old('contacto', $proveedor->contacto) }}"
                            class="w-full p-3 pl-10 bg-gray-700 text-white rounded-md border
                            {{ $errors->has('contacto') ? 'border-red-500' : 'border-gray-600' }}
                            focus:outline-none focus:ring-2 focus:ring-orange-500 transition duration-300 ease-in-out">
                        <i class="fas fa-address-book absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    @error('contacto')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-10 flex justify-between">
                <a href="{{ route('proveedores.index') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i> Volver
                </a>

                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-6 rounded-lg transition duration-300 cursor-pointer">
                    <i class="fas fa-save mr-2"></i> Guardar cambios
                </button>
            </div>
        </form>
    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
@endsection

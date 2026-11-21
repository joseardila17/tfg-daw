@extends('components.layout')

@section('title', 'Contacto - Sportify')

@section('content')
    <div
        class="max-w-3xl mt-5 mb-5 mx-auto p-8 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-xl border border-gray-700 backdrop-blur-sm relative">

        <div
            class="absolute -top-8 left-1/2 transform -translate-x-1/2 w-16 h-16 bg-gradient-to-br from-orange-600 to-orange-500 text-white rounded-full flex items-center justify-center shadow-xl ring-4 ring-gray-900">
            <i class="fas fa-headset text-3xl"></i>
        </div>

        <h2 class="text-4xl font-extrabold text-center text-orange-500 mt-12 mb-3 tracking-tight drop-shadow-sm">
            Contáctanos
        </h2>
        <p class="text-center text-gray-400 mb-8 text-base leading-relaxed">
            ¿Tienes dudas o sugerencias? Completa el formulario y te responderemos pronto.
            <br>
            ¡Gracias por confiar en <span class="text-orange-400 font-semibold">Sportify</span>!
        </p>

        @if (session('success'))
            <div
                class="flex items-center gap-3 bg-green-600/90 text-white px-4 py-3 mb-5 rounded-lg text-sm font-medium shadow-lg border-green-400 animate-fade-in">
                <i class="fas fa-check-circle text-white text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-center gap-3 bg-red-600/90 text-white px-4 py-3 mb-5 rounded-lg text-sm font-medium shadow-lg border-red-400 animate-fade-in">
                <i class="fas fa-exclamation-circle text-white text-lg"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('contacto.enviar') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Nombre -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Nombre completo</label>
                <div class="relative">
                    <input type="text" name="nombre" value="{{ old('nombre') }}" required
                        placeholder="Ingresa tu nombre completo"
                        class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
                        {{ $errors->has('nombre') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}">
                    <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                </div>
                @error('nombre')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Correo electrónico</label>
                <div class="relative">
                    <input type="email" name="email" value="{{ old('email') }}" required
                        placeholder="Ingresa tu correo electrónico"
                        class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
                        {{ $errors->has('email') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}">
                    <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                </div>
                @error('email')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mensaje -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Mensaje</label>
                <div class="relative">
                    <textarea name="mensaje" rows="5" required placeholder="Escribe tu mensaje con claridad..."
                        class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out resize-none
                        {{ $errors->has('mensaje') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}">{{ old('mensaje') }}</textarea>
                    <i class="fas fa-comment-dots absolute left-4 top-4 text-orange-400 text-base"></i>
                </div>
                @error('mensaje')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-700 my-6"></div>

            <!-- Botón -->
            <div class="text-center">
                <button type="submit"
                    class="inline-flex items-center justify-center bg-gradient-to-r from-orange-500 to-orange-600 text-white px-10 py-3 rounded-full font-semibold uppercase tracking-wider shadow-lg hover:from-orange-600 hover:to-orange-700 transition duration-500 ease-in-out transform hover:scale-105 cursor-pointer">
                    <i class="fas fa-paper-plane mr-2 text-lg"></i>
                    Enviar mensaje
                </button>
            </div>
        </form>
    </div>
@endsection

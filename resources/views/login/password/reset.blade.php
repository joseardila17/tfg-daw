@extends('components.layout')

@section('title', 'Restablecer contraseña - Sportify')

@section('content')
    <div
        class="max-w-lg mx-auto p-8 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-xl border border-gray-700 backdrop-blur-sm relative">

        <!-- Ícono principal -->
        <div
            class="absolute -top-6 left-1/2 transform -translate-x-1/2 w-14 h-14 bg-orange-500 text-white rounded-full flex items-center justify-center shadow-lg">
            <i class="fas fa-unlock-alt text-2xl"></i>
        </div>

        <h2 class="text-4xl font-extrabold text-center text-orange-500 mt-12 mb-3 tracking-tight drop-shadow-sm">
            Restablecer contraseña
        </h2>
        <p class="text-center text-gray-400 mb-10 text-base leading-relaxed max-w-md mx-auto px-4">
            Si olvidaste tu contraseña, no te preocupes. Ingresa tu correo y te enviaremos un enlace para restablecerla.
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

        <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">
                    Correo electrónico
                </label>
                <div class="relative">
                    <input type="email" name="email" id="email" autocomplete="email" autofocus
                        placeholder="Ingresa tu correo electrónico" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('email') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}">
                    <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                </div>
                @error('email')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-700 my-6"></div>

            {{-- Botón --}}
            <div class="text-center">
                <button type="submit" id="submitBtn"
                    class="inline-flex items-center justify-center bg-gradient-to-r from-orange-500 to-orange-600 text-white px-10 py-3 rounded-full font-semibold uppercase tracking-wider shadow-lg hover:from-orange-600 hover:to-orange-700 transition duration-500 ease-in-out transform hover:scale-105 cursor-pointer">
                    <i class="fas fa-paper-plane mr-1"></i>
                    Enviar enlace
                </button>
            </div>

            <!-- Enlace login -->
            <p class="mt-6 text-sm text-center text-gray-300">
                ¿Ya tienes una cuenta?
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 text-orange-400 font-semibold transition duration-300 hover:text-orange-500 ml-1">
                    <span
                        class="relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[2px] after:bg-orange-500 after:transition-all after:duration-300 hover:after:w-full">
                        Inicia sesión aquí
                    </span>
                    <i class="fas fa-sign-in-alt animate-bounce-slow"></i>
                </a>
            </p>
        </form>
    </div>
@endsection

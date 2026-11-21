@extends('components.layout')

@section('title', 'Verificar código - Sportify')

@section('content')
    <div
        class="max-w-md mx-auto p-8 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-xl border border-gray-700 backdrop-blur-sm relative">

        <div
            class="absolute -top-6 left-1/2 transform -translate-x-1/2 w-14 h-14 bg-orange-500 text-white rounded-full flex items-center justify-center shadow-lg">
            <i class="fas fa-key text-2xl"></i>
        </div>

        <h2 class="text-4xl font-extrabold text-center text-orange-500 mt-12 mb-3 tracking-tight drop-shadow-sm">
            Verifica tu cuenta
        </h2>
        <p class="text-center text-gray-400 mb-10 text-base leading-relaxed">
            Hemos enviado un código de verificación a tu correo. Por favor, ingrésalo para activar tu cuenta.
        </p>

        @if (session('success'))
            <div
                class="flex items-center gap-3 bg-green-600/90 text-white px-4 py-3 mb-5 rounded-lg text-sm font-medium shadow-lg border-green-400 animate-fade-in max-w-md mx-auto">
                <i class="fas fa-check-circle text-white text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="flex items-center gap-3 bg-red-600/90 text-white px-4 py-3 mb-5 rounded-lg text-sm font-medium shadow-lg border-red-400 animate-fade-in max-w-md mx-auto">
                <i class="fas fa-exclamation-circle text-white text-lg"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('verificar.codigo.post') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Campo oculto del email -->
            <input type="hidden" name="email" value="{{ session('email') }}">

            <!-- Código -->
            <div class="mb-6">
                <label for="codigo" class="block text-sm font-semibold text-gray-300 mb-2 text-center">
                    Código de verificación
                </label>
                <div class="flex justify-between space-x-2 max-w-xs mx-auto">
                    @for ($i = 0; $i < 6; $i++)
                        <input type="text" name="codigo[]" maxlength="1" pattern="[0-9]" inputmode="numeric"
                            class="w-12 h-14 text-center text-white bg-gray-800 rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out focus:ring-orange-500 text-2xl font-semibold"
                            required autocomplete="off" aria-label="Código dígito {{ $i + 1 }}">
                    @endfor
                </div>
                @error('codigo')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-700 my-6"></div>

            {{-- Botón --}}
            <div class="text-center">
                <button type="submit" id="submitBtn"
                    class="inline-flex items-center justify-center bg-gradient-to-r from-orange-500 to-orange-600 text-white px-10 py-3 rounded-full font-semibold uppercase tracking-wider shadow-lg hover:from-orange-600 hover:to-orange-700 transition duration-500 ease-in-out transform hover:scale-105 cursor-pointer">
                    <i class="fas fa-check-circle mr-1"></i>
                    Verificar código
                </button>
            </div>

            <!-- Reenviar código -->
            <p class="text-center text-sm text-gray-400 mt-6">
                ¿No recibiste el código?
                <a href="{{ route('reenviar.codigo') }}"
                    class="inline-flex items-center gap-2 text-orange-400 font-semibold transition duration-300 ease-in-out hover:text-orange-500">
                    <span
                        class="relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[2px] after:bg-orange-500 after:transition-all after:duration-300 hover:after:w-full">
                        Reenviar código
                    </span>
                    <i class="fas fa-redo animate-bounce-slow"></i>
                </a>
            </p>
        </form>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const inputs = document.querySelectorAll('input[name="codigo[]"]');
        const form = inputs[0].closest('form');

        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                const value = e.target.value;

                // Permitir sólo dígitos
                if (!/^\d$/.test(value)) {
                    e.target.value = '';
                    return;
                }

                // Mover foco al siguiente input si no es el último
                if (index < inputs.length - 1 && value) {
                    inputs[index + 1].focus();
                }

                // Si todos los inputs tienen valor, enviar formulario
                const allFilled = Array.from(inputs).every(i => i.value !== '');
                if (allFilled) {
                    // Concatenar valores en un campo oculto para enviar como string
                    let codigoCompleto = Array.from(inputs).map(i => i.value).join('');
                    let hiddenCodigo = form.querySelector('input[name="codigo"]');

                    if (!hiddenCodigo) {
                        hiddenCodigo = document.createElement('input');
                        hiddenCodigo.type = 'hidden';
                        hiddenCodigo.name = 'codigo';
                        form.appendChild(hiddenCodigo);
                    }

                    hiddenCodigo.value = codigoCompleto;

                    // Enviar formulario
                    form.submit();
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });

            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const paste = e.clipboardData.getData('text').trim();
                if (!/^\d+$/.test(paste)) return;

                for (let i = 0; i < inputs.length; i++) {
                    inputs[i].value = paste[i] || '';
                }
                inputs[inputs.length - 1].focus();

                // Trigger input event para verificar si hay que enviar formulario
                inputs[inputs.length - 1].dispatchEvent(new Event('input'));
            });
        });
    });
</script>

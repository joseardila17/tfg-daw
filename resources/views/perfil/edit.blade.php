@extends('components.layout')

@section('title', 'Editar Perfil - Sportify')

@section('content')
    <div
        class="max-w-3xl mx-auto p-8 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-xl border border-gray-700 backdrop-blur-sm relative">

        <div
            class="absolute -top-6 left-1/2 transform -translate-x-1/2 w-14 h-14 bg-orange-500 text-white rounded-full flex items-center justify-center shadow-lg">
            <i class="fas fa-user-plus text-2xl"></i>
        </div>

        <h2 class="text-4xl font-extrabold text-center text-orange-500 mt-12 mb-3 tracking-tight drop-shadow-sm">
            Editar Perfil
        </h2>
        <p class="text-center text-gray-400 mb-10 text-base leading-relaxed">
            Actualiza tu información personal en <span class="font-semibold text-orange-400">Sportify</span>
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

        <form action="{{ route('perfil.update') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div class="mb-2">
                <label for="nombre" class="block text-sm font-semibold text-gray-300 mb-2">
                    Nombre
                </label>
                <div class="relative">
                    <input type="text" name="nombre" id="nombre" value="{{ old('nombre', auth()->user()->nombre) }}"
                        class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('nombre') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                        placeholder="Ingresa tu nombre" required>
                    <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                </div>
                @error('nombre')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Apellidos -->
            <div class="mb-2">
                <label for="apellidos" class="block text-sm font-semibold text-gray-300 mb-2">
                    Apellidos
                </label>
                <div class="relative">
                    <input type="text" name="apellidos" id="apellidos"
                        value="{{ old('apellidos', auth()->user()->apellidos) }}"
                        class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('apellidos') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                        placeholder="Ingresa tus apellidos" required>
                    <i class="fas fa-user-friends absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                </div>
                @error('apellidos')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-2">
                <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">
                    Correo electrónico
                </label>
                <div class="relative">
                    <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}"
                        class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('email') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                        placeholder="Ingresa tu correo electrónico" required>
                    <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                </div>
                @error('email')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Teléfono -->
            <div class="mb-2">
                <label for="telefono" class="block text-sm font-semibold text-gray-300 mb-2">
                    Teléfono
                </label>
                <div class="relative">
                    <input type="text" name="telefono" id="telefono"
                        value="{{ old('telefono', auth()->user()->telefono) }}"
                        class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('telefono') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                        placeholder="Ingresa tu número de teléfono" required>
                    <i class="fas fa-phone-alt absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                </div>
                @error('telefono')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Dirección -->
            <div class="mb-2">
                <label for="direccion" class="block text-sm font-semibold text-gray-300 mb-2">
                    Dirección
                </label>
                <div class="relative">
                    <input type="text" name="direccion" id="direccion"
                        value="{{ old('direccion', auth()->user()->direccion) }}"
                        class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('direccion') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                        placeholder="Ingresa tu dirección" required>
                    <i class="fas fa-map-marker-alt absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                </div>
                @error('direccion')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Fecha de nacimiento -->
            <div class="mb-2">
                <label for="fecha_nacimiento" class="block text-sm font-semibold text-gray-300 mb-2">
                    Fecha de nacimiento
                </label>
                <div class="relative">
                    <input type="text" name="fecha_nacimiento" id="fecha_nacimiento"
                        value="{{ old('fecha_nacimiento', auth()->user()->fecha_nacimiento) }}"
                        class="w-full px-4 py-3 pl-11 bg-gray-800 text-white rounded-xl border border-gray-700 focus:outline-none focus:ring-2 transition duration-300 ease-in-out
            {{ $errors->has('fecha_nacimiento') ? 'border-red-500 ring-red-500' : 'focus:ring-orange-500' }}"
                        placeholder="Selecciona tu fecha de nacimiento" readonly required>
                    <i class="fas fa-calendar-alt absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 text-base"></i>
                </div>
                @error('fecha_nacimiento')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Género -->
            <div class="mb-2">
                <label class="block text-sm font-semibold text-gray-300 mb-2">Género</label>
                <div class="flex items-center gap-4">
                    <!-- Masculino -->
                    <label class="cursor-pointer">
                        <input type="radio" name="genero" value="masculino" class="hidden peer"
                            {{ old('genero', auth()->user()->genero) == 'masculino' ? 'checked' : '' }}>
                        <span
                            class="inline-block px-5 py-2 rounded-xl bg-gray-800 text-white border border-gray-700 transition duration-300 ease-in-out
                peer-checked:bg-orange-500 peer-checked:text-white peer-checked:border-orange-500">
                            Masculino
                        </span>
                    </label>

                    <!-- Femenino -->
                    <label class="cursor-pointer">
                        <input type="radio" name="genero" value="femenino" class="hidden peer"
                            {{ old('genero', auth()->user()->genero) == 'femenino' ? 'checked' : '' }}>
                        <span
                            class="inline-block px-5 py-2 rounded-xl bg-gray-800 text-white border border-gray-700 transition duration-300 ease-in-out
                peer-checked:bg-orange-500 peer-checked:text-white peer-checked:border-orange-500">
                            Femenino
                        </span>
                    </label>

                    <!-- Otro -->
                    <label class="cursor-pointer">
                        <input type="radio" name="genero" value="otro" class="hidden peer"
                            {{ old('genero', auth()->user()->genero) == 'otro' ? 'checked' : '' }}>
                        <span
                            class="inline-block px-5 py-2 rounded-xl bg-gray-800 text-white border border-gray-700 transition duration-300 ease-in-out
                peer-checked:bg-orange-500 peer-checked:text-white peer-checked:border-orange-500">
                            Otro
                        </span>
                    </label>
                </div>
                @error('genero')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-700 col-span-2"></div>

            <!-- Botón para enviar el formulario -->
            <div class="text-center col-span-2">
                <button type="submit" id="submitBtn"
                    class="inline-flex items-center justify-center bg-gradient-to-r from-orange-500 to-orange-600 text-white px-10 py-3 rounded-full font-semibold uppercase tracking-wider shadow-lg hover:from-orange-600 hover:to-orange-700 transition duration-500 ease-in-out transform hover:scale-105 cursor-pointer">
                    <i class="fas fa-save mr-2"></i>
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        flatpickr("#fecha_nacimiento", {
            maxDate: "today", // No permite seleccionar fechas futuras
            locale: {
                firstDayOfWeek: 1, // Comienza la semana en lunes
                weekdays: {
                    shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                    longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                },
                months: {
                    shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                    longhand: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto',
                        'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                    ],
                },
            }, // Español
            allowInput: false, // Deshabilitar la entrada manual de fecha
            theme: "dark", // Tema oscuro
            onChange: function(selectedDates, dateStr, instance) {
                // Cuando se seleccione la fecha, la fecha se enviará al backend en formato Y-m-d
                document.getElementById("fecha_nacimiento").value = instance.formatDate(selectedDates[0],
                    "d-m-Y");
            }
        });

        const validation = new JustValidate('#miFormulario');

        validation
            .addField('#nombre', [{
                rule: 'required',
                errorMessage: 'El nombre es obligatorio',
            }, ])
            .onSuccess((event) => {
                event.target.submit();
            });
    </script>
@endsection

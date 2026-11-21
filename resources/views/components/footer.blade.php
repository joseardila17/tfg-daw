<footer class="bg-gray-900 text-white pt-16 pb-10 border-t border-gray-800 shadow-inner">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-10">

        <!-- Tienda -->
        <div>
            <h3 class="text-xl font-bold text-orange-500 mb-4">Sportify</h3>
            <p class="text-gray-400 text-sm leading-relaxed">Tu tienda en línea de artículos deportivos. Encuentra todo
                lo que necesitas para tus entrenamientos, actividades y pasatiempos.</p>

            <div class="mt-6 flex space-x-4">
                <a href="https://www.facebook.com" class="text-orange-500 hover:text-white transition transform hover:scale-110"
                    aria-label="Facebook" title="Facebook" target="_blank" rel="noopener">
                    <i class="fab fa-facebook fa-2x"></i>
                </a>
                <a href="https://twitter.com" class="text-orange-500 hover:text-white transition transform hover:scale-110"
                    aria-label="Twitter" title="Twitter" target="_blank" rel="noopener">
                    <i class="fab fa-x-twitter fa-2x"></i>
                </a>
                <a href="https://www.instagram.com" class="text-orange-500 hover:text-white transition transform hover:scale-110"
                    aria-label="Instagram" title="Instagram" target="_blank" rel="noopener">
                    <i class="fab fa-instagram fa-2x"></i>
                </a>
                <a href="https://www.youtube.com/" class="text-orange-500 hover:text-white transition transform hover:scale-110"
                    aria-label="YouTube" title="YouTube" target="_blank" rel="noopener">
                    <i class="fab fa-youtube fa-2x"></i>
                </a>
            </div>
        </div>

        <!-- Enlaces -->
        <div>
            <h3 class="text-lg font-semibold text-orange-500 mb-4">Enlaces útiles</h3>
            <ul class="space-y-2 text-sm text-gray-400">
                <li><a href="{{ route('productos.index') }}" class="hover:text-orange-400 transition">Productos</a></li>
                <li><a href="{{ route('contacto.formulario') }}" class="hover:text-orange-400 transition">Contacto</a>
                </li>
                <li><a href="{{ url('/politica-privacidad') }}" class="hover:text-orange-400 transition">Política de
                        privacidad</a></li>
                <li><a href="{{ url('/terminos-y-condiciones') }}" class="hover:text-orange-400 transition">Términos y
                        condiciones</a></li>
            </ul>
        </div>

        <!-- Contacto -->
        <div>
            <h3 class="text-lg font-semibold text-orange-500 mb-4">Contáctanos</h3>
            <ul class="space-y-2 text-sm text-gray-400">
                <li><i class="fas fa-phone-alt mr-2 text-orange-500"></i> +34 123 456 789</li>
                <li><i class="fas fa-envelope mr-2 text-orange-500"></i> contacto@sportify.com</li>
                <li>
                    <i class="fas fa-map-marker-alt mr-2 text-orange-500"></i>
                    <a href="https://goo.gl/maps/MXGZAZLtJEnmUR9E7" target="_blank"
                        class="hover:text-orange-400 transition">
                        Calle Carrera, 12, Antequera, España
                    </a>
                </li>
                <li><i class="fas fa-clock mr-2 text-orange-500"></i> Lunes a Viernes: 9:00 - 18:00</li>
            </ul>
        </div>

        <!-- Suscripción -->
        <div id="form-suscripcion">
            <h3 class="text-lg font-semibold text-orange-500 mb-4">Suscríbete</h3>
            <p class="text-gray-400 text-sm mb-4">Recibe ofertas y novedades deportivas cada semana.</p>
            <form action="{{ route('suscribir.suscribirse') }}" method="POST" class="flex flex-col space-y-3">
                @csrf
                <input type="email" name="emailSub" placeholder="Ingresa tu correo electrónico" value="{{ old('emailSub') }}"
                    class="px-4 py-2 rounded-lg bg-gray-800 text-white placeholder-gray-500 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-500 w-full text-sm
                    {{ $errors->has('emailSub') ? 'border-red-500 ring-red-500' : '' }} transition duration-300 ease-in-out "
                    required>
                @error('emailSub')
                    <p class="text-red-500 text-xs">{{ $message }}</p>
                @enderror
                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white py-2 rounded-lg font-semibold text-sm transition cursor-pointer">
                    Suscribirme
                </button>
            </form>
        </div>
    </div>

    <div
        class="mt-12 border-t border-gray-700 pt-6 text-gray-400 text-sm flex flex-col md:flex-row items-center justify-between px-4 max-w-7xl mx-auto">
        <p>&copy; 2025 <a href="/" class="text-orange-500 hover:underline">Sportify</a>. Todos los derechos
            reservados.</p>
        <a href="#top"
            class="mt-4 md:mt-0 flex items-center gap-2 text-orange-500 hover:text-white transition hover:scale-105"
            title="Volver arriba">
            <i class="fas fa-arrow-up"></i> Subir
        </a>
    </div>
</footer>

<script>
    document.querySelector('a[href="#top"]').addEventListener('click', function(event) {
        event.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>

@if ($errors->has('emailSub'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('form-suscripcion');
            if (form) {
                const offset = -100;
                const top = form.getBoundingClientRect().top + window.scrollY + offset;
                window.scrollTo({
                    top: top,
                    behavior: 'smooth'
                });
            }
        });
    </script>
@endif

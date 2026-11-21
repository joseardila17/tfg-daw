@extends('components.layout')

@section('content')
    <div class="relative overflow-hidden py-20 px-6 md:px-16 bg-gradient-to-br from-[#0f172a] via-[#1e3a8a] to-[#0f766e] shadow-2xl rounded-3xl border border-blue-800"
        style="font-family: 'Poppins', sans-serif;">

        {{-- Elemento decorativo animado --}}
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-cyan-400 opacity-10 rounded-full blur-3xl animate-pulse z-0">
        </div>
        <div class="absolute -bottom-10 -right-10 w-52 h-52 bg-orange-400 opacity-10 rounded-full blur-3xl animate-ping z-0">
        </div>
        <div id="particles-js" class="absolute inset-0 z-0"></div>

        <div class="relative z-10 text-center text-white max-w-4xl mx-auto animate-fade-in-up">
            <h2 class="text-5xl md:text-6xl font-black tracking-tight drop-shadow-xl mb-6 leading-tight" aria-label="Bienvenido a Sportify">
                <i class="fas fa-bolt text-yellow-400"></i> ¡Bienvenido a <span class="text-orange-400">Sportify</span>!
            </h2>

            @if (auth()->check() && !auth()->user()->primera_compra)
                <p class="text-xl md:text-2xl mb-8 leading-relaxed text-gray-200">
                    Como nuevo cliente, consigue un <span class="font-bold text-yellow-400">10% de descuento</span> con el
                    código
                    <span id="discount-code" title="Haz clic para copiar" onclick="copyDiscountCode()"
                        class="cursor-pointer font-extrabold text-orange-400 hover:text-yellow-300 transition-colors duration-300 select-all underline decoration-dotted">
                        BIENVENIDO
                    </span>.
                </p>
            @else
                <p class="text-xl md:text-2xl mb-8 leading-relaxed text-gray-300">
                    Explora las últimas <span class="text-orange-400 font-bold">ofertas exclusivas</span> solo para ti.
                </p>
            @endif

            <a href="{{ route('productos.index') }}"
                class="inline-block mt-4 rounded-full bg-orange-500 hover:bg-orange-600 px-10 py-4 text-lg font-bold uppercase tracking-wide text-white shadow-lg transform transition hover:scale-105 duration-300">
                <i class="fas fa-shopping-cart mr-2"></i> ¡Explora ahora!
            </a>
        </div>
    </div>

    <!-- Notificación de copiado flotante -->
    <div id="copy-status"
        class="fixed bottom-6 right-6 bg-blue-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 opacity-0">
        <i class="fas fa-info-circle"></i> ¡Copiado!
    </div>

    <!-- Sección de productos en oferta -->
    <x-ofertas :productos="$productosEnOferta" />

    <!-- Categorías principales -->
    <x-categorias :categorias="$categorias" />

    <!-- Sección de reseñas -->
    <x-resenas :resenas="$reseñas" />

    <!-- Sección de Marcas -->
    <x-marcas :fabricantes="$fabricantes" />
@endsection

@section('scripts')
    <script>
        // Swiper para productos en oferta
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 10,
            loop: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 4,
                    spaceBetween: 40,
                },
            },
        });

        document.addEventListener('DOMContentLoaded', () => {
            const tarjetas = document.querySelectorAll('.swiper-slide');

            tarjetas.forEach(tarjeta => {
                tarjeta.addEventListener('mouseenter', () => {
                    swiper.autoplay.stop();
                });

                tarjeta.addEventListener('mouseleave', () => {
                    swiper.autoplay.start();
                });
            });
        });

        function copyDiscountCode() {
            const discountCode = 'BIENVENIDO'; // Sin las comillas visuales

            // Crear un elemento de input oculto para copiar al portapapeles
            const tempInput = document.createElement('input');
            tempInput.value = discountCode; // Solo el texto, sin las comillas
            document.body.appendChild(tempInput);

            // Seleccionar el texto y copiarlo
            tempInput.select();
            document.execCommand('copy');

            // Eliminar el input temporal
            document.body.removeChild(tempInput);

            // Mostrar el mensaje de "¡Copiado!"
            const copyStatus = document.getElementById('copy-status');
            copyStatus.classList.remove('opacity-0');
            copyStatus.classList.add('opacity-100');

            // Opcional: Ocultar el mensaje después de 2 segundos
            setTimeout(() => {
                copyStatus.classList.remove('opacity-100');
                copyStatus.classList.add('opacity-0');
            }, 2000);
        }

        particlesJS("particles-js", {
            particles: {
                number: {
                    value: 60,
                    density: {
                        enable: true,
                        value_area: 800
                    }
                },
                color: {
                    value: "#ffffff"
                },
                shape: {
                    type: "circle"
                },
                opacity: {
                    value: 0.6, // antes 0.1
                    random: false
                },
                size: {
                    value: 3,
                    random: false
                },
                line_linked: {
                    enable: true,
                    distance: 130,
                    color: "#ffffff",
                    opacity: 0.4, // antes 0.05
                    width: 1.2
                },
                move: {
                    enable: true,
                    speed: 1.5, // un poco más fluido
                    direction: "none",
                    random: false,
                    straight: false,
                    out_mode: "out",
                    bounce: false
                }
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    onhover: {
                        enable: true,
                        mode: "grab" // más visual
                    },
                    onclick: {
                        enable: true,
                        mode: "push"
                    },
                    resize: true
                },
                modes: {
                    grab: {
                        distance: 140,
                        line_linked: {
                            opacity: 0.7
                        }
                    },
                    push: {
                        particles_nb: 4
                    }
                }
            },
            retina_detect: true
        });
    </script>
@endsection

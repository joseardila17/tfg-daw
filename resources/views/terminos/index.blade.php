@extends('components.layout')

@section('title', 'Términos y Condiciones - Sportify')

@section('content')
    <div class="max-w-5xl mx-auto py-12 px-6 lg:px-12">
        <div class="bg-gray-900 shadow-xl rounded-3xl p-10 lg:p-14 transition-all">
            <h1 class="text-4xl lg:text-5xl font-bold text-center text-orange-500 mb-10">Términos y Condiciones</h1>

            <p class="text-gray-300 text-lg leading-relaxed mb-8 text-center">
                Gracias por confiar en <span class="font-semibold text-orange-500">Sportify</span>. Al utilizar este sitio
                web, aceptas los siguientes términos. Si no estás de acuerdo, te recomendamos no continuar con el uso de
                nuestros servicios.
            </p>

            <div class="space-y-10">
                <section>
                    <h2 class="text-2xl font-semibold text-orange-400 mb-2">1. Introducción</h2>
                    <p class="text-gray-300 leading-relaxed">
                        Estas condiciones regulan el uso de la plataforma Sportify, incluyendo funcionalidades, compras y
                        acceso al sitio web.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-semibold text-orange-400 mb-2">2. Definiciones</h2>
                    <ul class="list-disc list-inside text-gray-300 space-y-1">
                        <li><strong>Usuario:</strong> Persona que navega o interactúa con nuestro sitio.</li>
                        <li><strong>Producto:</strong> Artículo disponible para compra en nuestra tienda online.</li>
                        <li><strong>Cuenta:</strong> Perfil registrado por el usuario para acceder a funciones avanzadas.
                        </li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-semibold text-orange-400 mb-2">3. Uso del Sitio Web</h2>
                    <p class="text-gray-300 leading-relaxed">
                        El usuario se compromete a utilizar el sitio de manera ética y legal, sin realizar actividades que
                        puedan perjudicar a terceros o violar la ley.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-semibold text-orange-400 mb-2">4. Cuenta de Usuario</h2>
                    <p class="text-gray-300 leading-relaxed">
                        Es responsabilidad del usuario mantener la confidencialidad de sus datos de acceso. Cualquier uso
                        indebido será responsabilidad del titular de la cuenta.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-semibold text-orange-400 mb-2">5. Proceso de Compra</h2>
                    <p class="text-gray-300 leading-relaxed">
                        Para realizar una compra, añade los productos al carrito, completa los datos requeridos y finaliza
                        el pago. Recibirás una confirmación por email.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-semibold text-orange-400 mb-2">6. Envíos y Entregas</h2>
                    <p class="text-gray-300 leading-relaxed">
                        Los pedidos serán enviados a la dirección proporcionada. Los plazos dependen del destino y del
                        método de envío seleccionado al momento de la compra.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-semibold text-orange-400 mb-2">7. Devoluciones y Reembolsos</h2>
                    <p class="text-gray-300 leading-relaxed">
                        Tienes derecho a devolver un producto en un plazo de 30 días desde la recepción. El producto debe
                        estar en perfectas condiciones. El reembolso se procesará tras la validación del estado del
                        artículo.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-semibold text-orange-400 mb-2">8. Propiedad Intelectual</h2>
                    <p class="text-gray-300 leading-relaxed">
                        Todo el contenido del sitio es propiedad exclusiva de Sportify. Queda prohibida su reproducción,
                        distribución o modificación sin autorización previa.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-semibold text-orange-400 mb-2">9. Responsabilidad Limitada</h2>
                    <p class="text-gray-300 leading-relaxed">
                        Sportify no se responsabiliza por daños indirectos derivados del uso del sitio ni por interrupciones
                        de servicio causadas por factores externos.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-semibold text-orange-400 mb-2">10. Ley Aplicable</h2>
                    <p class="text-gray-300 leading-relaxed">
                        Estos términos están sujetos a las leyes españolas. Cualquier conflicto será resuelto por los
                        tribunales de Madrid.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-semibold text-orange-400 mb-2">11. Modificaciones</h2>
                    <p class="text-gray-300 leading-relaxed">
                        Sportify se reserva el derecho de modificar estas condiciones en cualquier momento. Las versiones
                        actualizadas se publicarán en esta página.
                    </p>
                </section>

                <footer class="text-center pt-8 border-t border-gray-700 mt-12">
                    <p class="text-sm text-gray-400">
                        Última actualización: {{ now()->format('d/m/Y') }}
                    </p>
                </footer>
            </div>
        </div>
    </div>
@endsection

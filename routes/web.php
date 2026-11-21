<?php

use App\Http\Controllers\Productos\CarritoController;
use App\Http\Controllers\Productos\ListaDeseosController;
use App\Http\Controllers\Notificaciones\NotificacionController;
use App\Http\Controllers\Productos\CategoriasController;
use App\Http\Controllers\Productos\DescuentosController;
use App\Http\Controllers\Productos\FabricantesController;
use App\Http\Controllers\Productos\PagoController;
use App\Http\Controllers\Productos\PedidosController;
use App\Http\Controllers\Productos\ProductosController;
use App\Http\Controllers\Productos\ProveedoresController;
use App\Http\Controllers\Productos\ResenaController;
use App\Http\Controllers\Registro\ContactoController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Registro\LoginController;
use App\Http\Controllers\Registro\RegisterController;
use App\Http\Controllers\Registro\ForgotPasswordController;
use App\Http\Controllers\Registro\PaginaController;
use App\Http\Controllers\Registro\PerfilController;
use App\Http\Controllers\Registro\SuscribirseController;
use App\Http\Controllers\Registro\VerificacionController;
use App\Http\Controllers\Usuarios\UsuariosController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/

// Página principal
Route::get('/', [WelcomeController::class, 'index'])->name('home');

// Autenticación - Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Registro
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// Verificación de correo
Route::get('/verificar-codigo', [VerificacionController::class, 'showVerificationForm'])->name('verificar.codigo');
Route::post('/verificar-codigo', [VerificacionController::class, 'verificar'])->name('verificar.codigo.post');
Route::get('/reenviar-codigo', [VerificacionController::class, 'reenviar'])->name('reenviar.codigo');

// Recuperación de contraseña
Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [ForgotPasswordController::class, 'reset'])->name('password.update');

// Productos
Route::get('/productos', [ProductosController::class, 'index'])->name('productos.index');
Route::get('/buscar-productos', [ProductosController::class, 'buscar'])->name('productos.buscar');
Route::get('/productos/{producto}', [ProductosController::class, 'show'])->name('productos.show');
// Route::get('/producto/{id}', [ProductosController::class, 'mostrar'])->name('productos.mostrar');

// Suscripción y contacto
Route::post('/suscribirse', [SuscribirseController::class, 'suscribirse'])->name('suscribir.suscribirse');
Route::get('/contacto', [ContactoController::class, 'index'])->name('contacto.formulario');
Route::post('/contacto', [ContactoController::class, 'enviar'])->name('contacto.enviar');

// Páginas legales
Route::get('/politica-privacidad', [PaginaController::class, 'politicaPrivacidad'])->name('politica.privacidad');
Route::get('/terminos-y-condiciones', [PaginaController::class, 'terminosCondiciones'])->name('terminos.condiciones');

/*
|--------------------------------------------------------------------------
| Rutas Autenticadas
|--------------------------------------------------------------------------
*/

// Perfil
Route::get('/perfil', [PerfilController::class, 'showProfile'])->name('perfil.show');
Route::get('perfil/editar', [PerfilController::class, 'edit'])->name('perfil.edit');
Route::put('perfil/editar', [PerfilController::class, 'update'])->name('perfil.update');
Route::get('perfil/cambiar-contraseña', [PerfilController::class, 'changePasswordForm'])->name('perfil.changePasswordForm');
Route::post('perfil/cambiar-contraseña', [PerfilController::class, 'changePassword'])->name('perfil.changePassword');
Route::get('/perfil/eliminar-cuenta', [PerfilController::class, 'deleteAccount'])->name('perfil.eliminarCuenta');
Route::delete('/perfil/eliminar-cuenta', [PerfilController::class, 'destroy'])->name('perfil.destroy');

// Carrito
Route::get('/carrito', [CarritoController::class, 'show'])->name('carritos.show');
Route::post('/carrito/agregar/{productoId}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::delete('carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::put('/carrito/actualizar/{id}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::post('/carrito/aplicar-cupon', [CarritoController::class, 'aplicarCupon'])->name('carrito.aplicarCupon');

// Lista de deseos
Route::get('/wishlist', [ListaDeseosController::class, 'show'])->name('listaDeseos.show');
Route::post('/lista-deseos/agregar/{productoId}', [ListaDeseosController::class, 'agregar'])->name('lista-deseos.agregar');
Route::delete('wishlist/eliminar/{id}', [ListaDeseosController::class, 'eliminar'])->name('wishlist.eliminar');

// Reseñas
Route::post('/productos/{producto}/resenas', [ResenaController::class, 'store'])->name('resenas.store');
Route::delete('/resenas/delete/{resena}', [ResenaController::class, 'destroy'])->name('resenas.destroy');

// Pedidos
Route::get('/pedidos/create', [PedidosController::class, 'create'])->name('pedidos.create');
Route::post('/pedidos/{pedido}/devolver', [PedidosController::class, 'devolver'])->name('pedidos.devolver');
Route::get('/factura/{pedidoId}/generar', [PedidosController::class, 'generarFactura'])->name('factura.generar');
Route::get('/factura/devolucion/{pedido}', [PedidosController::class, 'generarFacturaDevolucion'])
    ->name('factura.devolucion');
Route::get('/pedidos', [PedidosController::class, 'indexCrud'])->name('pedidos.index');
Route::get('/pedidos/{pedido}', [PedidosController::class, 'show'])->name('pedidos.show');
Route::get('/pedidos/{pedido}/edit', [PedidosController::class, 'edit'])->name('pedidos.edit');
Route::put('/pedidos/{pedido}', [PedidosController::class, 'update'])->name('pedidos.update');
Route::delete('/pedidos/{pedido}', [PedidosController::class, 'destroy'])->name('pedidos.destroy');
Route::post('/pedidos', [PedidosController::class, 'store'])->name('pedidos.store');

// Pago
Route::get('/pago', [PagoController::class, 'index'])->name('pago.index');
Route::post('/pago/confirmar', [PagoController::class, 'confirmar'])->name('pago.confirmar');

// Notificaciones
Route::patch('/notificacion/{id}/marcar', [NotificacionController::class, 'marcarComoLeida'])->name('notificaciones.marcar');
Route::delete('/notificacion/{id}', [NotificacionController::class, 'eliminar'])->name('notificaciones.eliminar');

/*
|--------------------------------------------------------------------------
| Rutas de Administración (CRUD)
|--------------------------------------------------------------------------
*/

// Usuarios
Route::get('/usuarios-crud', [UsuariosController::class, 'indexCrud'])->name('usuarios-crud.indexCrud');
Route::get('/usuarios/crear', [UsuariosController::class, 'create'])->name('usuarios.create');
Route::post('/usuarios', [UsuariosController::class, 'store'])->name('usuarios.store');
Route::get('/usuarios/{id}/edit', [UsuariosController::class, 'edit'])->name('usuarios.edit');
Route::put('/usuarios/{id}', [UsuariosController::class, 'update'])->name('usuarios.update');
Route::get('/usuarios/{id}/show', [UsuariosController::class, 'show'])->name('usuarios.show');
Route::delete('/usuarios/{id}', [UsuariosController::class, 'destroy'])->name('usuarios.destroy');

// Productos
Route::get('/productos-crud', [ProductosController::class, 'indexCrud'])->name('productos.indexCrud');
Route::get('/productos-crud/create', [ProductosController::class, 'create'])->name('productos.createCrud');
Route::get('/productos-crud/createTalla', [ProductosController::class, 'createTalla'])->name('productos.createTallaCrud');
Route::post('/productos-crud', [ProductosController::class, 'storeCrud'])->name('productos.storeCrud');
Route::post('/productos-crud/talla', [ProductosController::class, 'storeTallaCrud'])->name('productos.storeTallaCrud');
Route::get('/productos-crud/{producto}', [ProductosController::class, 'showCrud'])->name('productos.showCrud');
Route::get('/productos-crud/{producto}/edit', [ProductosController::class, 'editCrud'])->name('productos.editCrud');
Route::put('/productos/{producto}/update-crud', [ProductosController::class, 'updateCrud'])->name('productos.updateCrud');
Route::delete('/productos/{producto}', [ProductosController::class, 'destroyCrud'])->name('productos.destroyCrud');
Route::post('/productos/{producto}/activar', [ProductosController::class, 'activar'])->name('productos.activar');
Route::put('/productos/{producto}/tallas', [ProductosController::class, 'actualizarTallas'])->name('productos.actualizarTallas');

// Descuentos
Route::resource('descuentos', DescuentosController::class);
Route::delete('/descuentos/{descuento}/producto/{producto}', [DescuentosController::class, 'quitarProducto'])->name('descuentos.quitarProducto');

// Proveedores
Route::post('/proveedores/compras', [ProveedoresController::class, 'storeCompra'])->name('proveedores.storeCompra');
Route::get('/proveedores/crear-compra', [ProveedoresController::class, 'createCompra'])->name('proveedores.createCompra');
Route::post('/proveedores/{proveedor}/activar', [ProveedoresController::class, 'activar'])->name('proveedor.activar');
Route::put('/proveedores/{proveedor}', [ProveedoresController::class, 'update'])->name('proveedores.update');
Route::resource('proveedores', ProveedoresController::class);

// Categorías
Route::resource('categorias', CategoriasController::class);
Route::post('/categorias/{categoria}/activar', [CategoriasController::class, 'activar'])->name('categorias.activar');

// Fabricantes
Route::resource('fabricantes', FabricantesController::class);
Route::post('/fabricantes/{fabricante}/activar', [FabricantesController::class, 'activar'])->name('fabricantes.activar');

// Reseñas
Route::resource('reseñas', ResenaController::class);
Route::put('/reseñas/{reseña}', [ResenaController::class, 'update'])->name('reseñas.update');

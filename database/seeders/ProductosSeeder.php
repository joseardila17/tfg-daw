<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductosSeeder extends Seeder
{
    public function run()
    {
        $fechaActual = Carbon::now();

        // Obtener IDs de fabricantes por nombre
        $fabricantes = DB::table('fabricantes')->pluck('id', 'nombre')->toArray();

        // Obtener IDs de categorías y subcategorías por nombre
        // Se unen categorías y subcategorías en un solo array para facilidad
        $categorias = DB::table('categorias')->pluck('id', 'nombre')->toArray();
        $subcategorias = DB::table('subcategorias')->pluck('id', 'nombre')->toArray();

        $productos = [
            [
                'nombre' => 'Balón de fútbol',
                'descripcion' => 'Balón resistente ideal para entrenamientos.',
                'imagen' => 'balon_futbol.jpg',
                'talla_tipo' => 'único',
                'precio_base' => 19.99,
                'categoria' => $subcategorias['Fútbol'] ?? $categorias['Deportes de equipo'],
                'fabricante' => $fabricantes['Nike'],
                'en_oferta' => true,
            ],
            [
                'nombre' => 'Camiseta deportiva',
                'descripcion' => 'Camiseta transpirable para entrenamiento.',
                'imagen' => 'camiseta_deportiva.jpg',
                'talla_tipo' => 'ropa',
                'precio_base' => 14.50,
                'categoria' => $subcategorias['Fútbol'] ?? $categorias['Fitness'],
                'fabricante' => $fabricantes['Adidas'],
            ],
            [
                'nombre' => 'Zapatillas running',
                'descripcion' => 'Calzado cómodo para correr largas distancias.',
                'imagen' => 'zapatillas_running.jpg',
                'talla_tipo' => 'calzado',
                'precio_base' => 59.95,
                'categoria' => $subcategorias['Cardio'] ?? $categorias['Fitness'],
                'fabricante' => $fabricantes['Nike'],
            ],
            [
                'nombre' => 'Bicicleta de montaña',
                'descripcion' => 'Ideal para senderos y caminos rurales.',
                'imagen' => 'bicicleta_montana.jpg',
                'talla_tipo' => 'único',
                'precio_base' => 349.99,
                'categoria' => $subcategorias['Ciclismo de montaña'] ?? $categorias['Ciclismo'],
                'fabricante' => $fabricantes['Decathlon'],
            ],
            [
                'nombre' => 'Mochila trekking',
                'descripcion' => 'Resistente al agua y con múltiples bolsillos.',
                'imagen' => 'mochila_trekking.jpg',
                'talla_tipo' => 'único',
                'precio_base' => 34.90,
                'categoria' => $subcategorias['Senderismo'] ?? $categorias['Aventura y Outdoor'],
                'fabricante' => $fabricantes['Salomon'],
            ],
            [
                'nombre' => 'Traje de neopreno',
                'descripcion' => 'Perfecto para deportes acuáticos.',
                'imagen' => 'traje_neopreno.jpg',
                'talla_tipo' => 'ropa',
                'precio_base' => 89.00,
                'categoria' => $subcategorias['Surf'] ??  $categorias['Deportes acuáticos'],
                'fabricante' => $fabricantes['Decathlon'],
            ],
            [
                'nombre' => 'Raqueta de tenis',
                'descripcion' => 'Ligera y potente para todo tipo de juego.',
                'imagen' => 'raqueta_tenis.jpg',
                'talla_tipo' => 'único',
                'precio_base' => 74.50,
                'categoria' => $subcategorias['Tenis'] ?? $categorias['Deportes de raqueta'],
                'fabricante' => $fabricantes['Wilson'],
            ],
            [
                'nombre' => 'Pantalón corto',
                'descripcion' => 'Cómodo y ligero para entrenamientos intensos.',
                'imagen' => 'pantalon_corto.jpg',
                'talla_tipo' => 'ropa',
                'precio_base' => 18.75,
                'categoria' => $subcategorias['Baloncesto'] ?? $categorias['Fitness'],
                'fabricante' => $fabricantes['Puma'],
            ],
            [
                'nombre' => 'Gafas de natación',
                'descripcion' => 'Antivaho y ajuste perfecto.',
                'imagen' => 'gafas_natacion.jpg',
                'talla_tipo' => 'único',
                'precio_base' => 12.60,
                'categoria' => $subcategorias['Buceo'] ?? $categorias['Natación'],
                'fabricante' => $fabricantes['Speedo'],
            ],
            [
                'nombre' => 'Zapatillas trail',
                'descripcion' => 'Excelente agarre para montaña.',
                'imagen' => 'zapatillas_trail.jpg',
                'talla_tipo' => 'calzado',
                'precio_base' => 65.00,
                'categoria' => $subcategorias['Senderismo'] ?? $categorias['Aventura y Outdoor'],
                'fabricante' => $fabricantes['Salomon'],
            ],
            [
                'nombre' => 'Pala de pádel',
                'descripcion' => 'Gran control y potencia.',
                'imagen' => 'pala_padel.jpg',
                'talla_tipo' => 'único',
                'precio_base' => 98.99,
                'categoria' => $subcategorias['Pádel'] ?? $categorias['Deportes de raqueta'],
                'fabricante' => $fabricantes['Babolat'],
            ],
            [
                'nombre' => 'Sudadera térmica',
                'descripcion' => 'Ideal para entrenamiento en climas fríos.',
                'imagen' => 'sudadera_termica.jpg',
                'talla_tipo' => 'ropa',
                'precio_base' => 29.95,
                'categoria' => $categorias['Fitness'],
                'fabricante' => $fabricantes['Under Armour'],
            ],
            [
                'nombre' => 'Zapatillas de baloncesto',
                'descripcion' => 'Mayor sujeción y amortiguación.',
                'imagen' => 'zapatillas_baloncesto.jpg',
                'talla_tipo' => 'calzado',
                'precio_base' => 72.40,
                'categoria' => $subcategorias['Baloncesto'] ?? $categorias['Deportes de equipo'],
                'fabricante' => $fabricantes['Nike'],
            ],
            [
                'nombre' => 'Chaleco reflectante',
                'descripcion' => 'Alta visibilidad en carretera.',
                'imagen' => 'chaleco_reflectante.jpg',
                'talla_tipo' => 'ropa',
                'precio_base' => 9.99,
                'categoria' => $subcategorias['Campismo'] ?? $categorias['Aventura y Outdoor'],
                'fabricante' => $fabricantes['Decathlon'],
            ],
            [
                'nombre' => 'Balón de baloncesto',
                'descripcion' => 'Uso interior/exterior.',
                'imagen' => 'balon_baloncesto.jpg',
                'talla_tipo' => 'único',
                'precio_base' => 22.00,
                'categoria' => $subcategorias['Baloncesto'] ?? $categorias['Deportes de equipo'],
                'fabricante' => $fabricantes['Spalding'],
            ],
            [
                'nombre' => 'Guantes de boxeo',
                'descripcion' => 'Con acolchado extra.',
                'imagen' => 'guantes_boxeo.jpg',
                'talla_tipo' => 'único',
                'precio_base' => 39.90,
                'categoria' => $subcategorias['Judo'] ??  $categorias['Artes Marciales'],
                'fabricante' => $fabricantes['Everlast'],
            ],
            [
                'nombre' => 'Casco ciclismo',
                'descripcion' => 'Alta protección y ventilación.',
                'imagen' => 'casco_ciclismo.jpg',
                'talla_tipo' => 'único',
                'precio_base' => 45.00,
                'categoria' => $subcategorias['Ciclismo de ruta'] ?? $categorias['Ciclismo'],
                'fabricante' => $fabricantes['Giro'],
            ],
            [
                'nombre' => 'Camiseta térmica',
                'descripcion' => 'Mantiene el calor corporal.',
                'imagen' => 'camiseta_termica.jpg',
                'talla_tipo' => 'ropa',
                'precio_base' => 21.00,
                'categoria' => $subcategorias['Baloncesto'] ?? $categorias['Deportes de equipo'],
                'fabricante' => $fabricantes['Under Armour'],
            ],
            [
                'nombre' => 'Zapatillas de senderismo',
                'descripcion' => 'Impermeables y resistentes.',
                'imagen' => 'zapatillas_senderismo.jpg',
                'talla_tipo' => 'calzado',
                'precio_base' => 69.90,
                'categoria' => $subcategorias['Senderismo'] ?? $categorias['Aventura y Outdoor'],
                'fabricante' => $fabricantes['Keen'],
            ],
            [
                'nombre' => 'Balón de rugby',
                'descripcion' => 'Uso profesional.',
                'imagen' => 'balon_rugby.jpg',
                'talla_tipo' => 'único',
                'precio_base' => 29.99,
                'categoria' => $subcategorias['Fútbol'] ?? $categorias['Deportes de equipo'],
                'fabricante' => $fabricantes['Gilbert'],
            ],
        ];

        foreach ($productos as $producto) {
            // Insertar producto en la tabla 'productos'
            $productoId = DB::table('productos')->insertGetId([
                'nombre' => $producto['nombre'],
                'descripcion' => $producto['descripcion'],
                'categoria_id' => $producto['categoria'],
                'fabricante_id' => $producto['fabricante'],
                'imagen' => $producto['imagen'],
                'iva' => round($producto['precio_base'] * 0.21, 2),
                'precio_base' => $producto['precio_base'],
                'precio_iva' => round($producto['precio_base'] * 1.21, 2),
                'precio_total' => round($producto['precio_base'] * 1.21, 2),
                'activo' => true,
                'en_oferta' => true,
                'created_at' => $fechaActual,
                'updated_at' => $fechaActual,
            ]);

            // Insertar las tallas en la tabla 'productos_tallas'
            $tallas = match ($producto['talla_tipo']) {
                'ropa' => ['S', 'M', 'L', 'XL'],
                'calzado' => ['38', '39', '40', '41', '42'],
                default => ['único'],
            };

            foreach ($tallas as $talla) {
                DB::table('productos_tallas')->insert([
                    'producto_id' => $productoId,
                    'talla' => $talla,
                    'stock' => rand(5, 20),
                    'created_at' => $fechaActual,
                    'updated_at' => $fechaActual,
                ]);
            }
        }
    }
}

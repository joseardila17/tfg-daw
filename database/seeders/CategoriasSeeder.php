<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CategoriasSeeder extends Seeder
{
    public function run()
    {
        $fechaActual = Carbon::now();

        // Categorías principales
        $categorias = [
            ['nombre' => 'Deportes de equipo', 'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Fitness', 'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Aventura y Outdoor', 'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Natación', 'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Ciclismo', 'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Esquí y Snowboard', 'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Artes Marciales', 'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Deportes acuáticos', 'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Deportes de raqueta', 'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Motor', 'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual]
        ];

        DB::table('categorias')->insert($categorias);

        // Obtener IDs
        $ids = DB::table('categorias')->pluck('id', 'nombre');

        // Subcategorías actualizadas y ampliadas
        $subcategorias = [
            ['nombre' => 'Fútbol', 'categoria_padre_id' => $ids['Deportes de equipo'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Baloncesto', 'categoria_padre_id' => $ids['Deportes de equipo'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Voleibol', 'categoria_padre_id' => $ids['Deportes de equipo'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],

            ['nombre' => 'Musculación', 'categoria_padre_id' => $ids['Fitness'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Cardio', 'categoria_padre_id' => $ids['Fitness'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Crossfit', 'categoria_padre_id' => $ids['Fitness'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],

            ['nombre' => 'Escalada', 'categoria_padre_id' => $ids['Aventura y Outdoor'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Senderismo', 'categoria_padre_id' => $ids['Aventura y Outdoor'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Campismo', 'categoria_padre_id' => $ids['Aventura y Outdoor'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],

            ['nombre' => 'Natación recreativa', 'categoria_padre_id' => $ids['Natación'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Buceo', 'categoria_padre_id' => $ids['Deportes acuáticos'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Surf', 'categoria_padre_id' => $ids['Deportes acuáticos'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Kayak', 'categoria_padre_id' => $ids['Deportes acuáticos'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],

            ['nombre' => 'Ciclismo de ruta', 'categoria_padre_id' => $ids['Ciclismo'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Ciclismo de montaña', 'categoria_padre_id' => $ids['Ciclismo'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Triatlón', 'categoria_padre_id' => $ids['Ciclismo'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],

            ['nombre' => 'Esquí alpino', 'categoria_padre_id' => $ids['Esquí y Snowboard'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Snowboard', 'categoria_padre_id' => $ids['Esquí y Snowboard'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],

            ['nombre' => 'Karate', 'categoria_padre_id' => $ids['Artes Marciales'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Judo', 'categoria_padre_id' => $ids['Artes Marciales'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Taekwondo', 'categoria_padre_id' => $ids['Artes Marciales'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],

            ['nombre' => 'Tenis', 'categoria_padre_id' => $ids['Deportes de raqueta'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Pádel', 'categoria_padre_id' => $ids['Deportes de raqueta'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Bádminton', 'categoria_padre_id' => $ids['Deportes de raqueta'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],

            ['nombre' => 'Fórmula 1', 'categoria_padre_id' => $ids['Motor'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Motocross', 'categoria_padre_id' => $ids['Motor'], 'created_at' => $fechaActual, 'updated_at' => $fechaActual]
        ];

        DB::table('subcategorias')->insert($subcategorias);
    }
}

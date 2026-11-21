<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FabricantesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $fechaActual = Carbon::now();

        $fabricantes = [
            ['nombre' => 'Adidas',         'logo' => 'adidas.png',         'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Babolat',        'logo' => 'babolat.png',        'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Decathlon',      'logo' => 'decathlon.png',      'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Everlast',       'logo' => 'everlast.png',       'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Giro',           'logo' => 'giro.png',           'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Gilbert',        'logo' => 'gilbert.png',        'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Keen',           'logo' => 'keen.png',           'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Nike',           'logo' => 'nike.png',           'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Puma',           'logo' => 'puma.png',           'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Reebok',         'logo' => 'reebok.png',         'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Salomon',        'logo' => 'salomon.png',        'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Speedo',         'logo' => 'speedo.png',         'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Spalding',       'logo' => 'spalding.png',       'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Under Armour',   'logo' => 'under_armour.png',   'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
            ['nombre' => 'Wilson',         'logo' => 'wilson.png',         'activo' => true, 'created_at' => $fechaActual, 'updated_at' => $fechaActual],
        ];

        DB::table('fabricantes')->insert($fabricantes);
    }
}

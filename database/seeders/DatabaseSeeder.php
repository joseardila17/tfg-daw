<?php

namespace Database\Seeders;

use App\Models\PedidoDetalle;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        $this->call(CategoriasSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(FabricantesSeeder::class);
        $this->call(ProductosSeeder::class);
        $this->call(ResenasSeeder::class);
        $this->call(DescuentosSeeder::class);
        $this->call(CarritosSeeder::class);
        $this->call(CarritoDetallesSeeder::class);
        $this->call(ListaDeseosSeeder::class);
        $this->call(PedidoSeeder::class);
        $this->call(ProveedorSeeder::class);
    }
}

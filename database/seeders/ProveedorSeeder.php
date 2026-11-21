<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Proveedor;

class ProveedorSeeder extends Seeder
{
    public function run()
    {
        $proveedores = [
            [
                'nombre' => 'Sport Supplies S.A.',
                'contacto' => 'contacto@sportsupplies.com',
                'activo' => true,
            ],
            [
                'nombre' => 'Equipamientos Deportivos SL',
                'contacto' => 'ventas@equipamientosdep.com',
                'activo' => true,
            ],
            [
                'nombre' => 'Proveedores Atléticos',
                'contacto' => 'info@proveedoresatleticos.com',
                'activo' => false,
            ],
            [
                'nombre' => 'Deportes y Más',
                'contacto' => 'contacto@deportesymas.com',
                'activo' => true,
            ],
            [
                'nombre' => 'Suministros Fitness',
                'contacto' => 'info@suministrosfitness.com',
                'activo' => true,
            ],
        ];

        foreach ($proveedores as $proveedor) {
            Proveedor::create($proveedor);
        }
    }
}

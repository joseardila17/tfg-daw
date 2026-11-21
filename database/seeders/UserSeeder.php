<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario cliente
        User::create([
            'nombre' => 'José Manuel',
            'apellidos' => 'Ardila Alba',
            'email' => 'josemanuel.ardila@cliente.com',
            'password' => Hash::make('Cliente123+'),
            'telefono' => '611222333',
            'direccion' => 'Calle Antequera 11, Villanueva del Trabuco',
            'fecha_nacimiento' => '2004-01-24',
            'genero' => 'masculino',
            'email_verificado' => true,
            'codigo_verificacion' => null,
            'fecha_registro' => now(),
            'rol' => 'cliente',
            'primera_compra' => false,
            'activo' => true
        ]);

        // Crear usuario administrador
        User::create([
            'nombre' => 'Elena',
            'apellidos' => 'Fernández Caro',
            'email' => 'elena.fernandez@admin.com',
            'password' => Hash::make('Admin123+'),
            'telefono' => '699888777',
            'direccion' => 'Calle García Lorca 10, Villanueva del Rosario',
            'fecha_nacimiento' => '2005-07-01',
            'genero' => 'femenino',
            'email_verificado' => true,
            'codigo_verificacion' => null,
            'fecha_registro' => now(),
            'rol' => 'administrador',
            'primera_compra' => true,
            'activo' => true
        ]);
    }
}

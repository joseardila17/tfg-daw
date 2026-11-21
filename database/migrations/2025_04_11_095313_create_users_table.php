<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('nombre', 100);
            $table->string('apellidos', 150);
            $table->string('email')->unique('email');
            $table->string('password');
            $table->string('telefono', 15)->nullable();
            $table->text('direccion')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->enum('genero', ['masculino', 'femenino', 'otro'])->nullable()->default('otro');
            $table->boolean('email_verificado')->nullable()->default(false);
            $table->string('codigo_verificacion', 6)->nullable();
            $table->dateTime('fecha_registro')->nullable()->useCurrent();
            $table->enum('rol', ['cliente', 'administrador'])->default('cliente');
            $table->boolean('primera_compra')->default(false);
            $table->boolean('activo')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

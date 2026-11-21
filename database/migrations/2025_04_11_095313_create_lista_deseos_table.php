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
        Schema::create('lista_deseos', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('usuario_id')->index('usuario_id');
            $table->integer('producto_id')->index('producto_id');
            $table->dateTime('fecha_agregado')->useCurrent();
            $table->timestamps();

            // Índice único compuesto para evitar duplicados por usuario+producto
            $table->unique(['usuario_id', 'producto_id'], 'usuario_producto_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lista_deseos');
    }
};

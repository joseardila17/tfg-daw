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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('usuario_id')->nullable()->index('usuario_id');
            $table->dateTime('fecha')->nullable()->useCurrent();
            $table->decimal('total', 10);
            $table->string('direccion_envio', 255)->nullable();
            $table->enum('estado', ['pendiente', 'enviado', 'entregado', 'cancelado'])->nullable()->default('pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};

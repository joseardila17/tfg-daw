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
        Schema::create('pedido_detalle', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('pedido_id')->nullable()->index('pedido_id');
            $table->integer('producto_talla_id')->nullable()->index('producto_talla_id');
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10);
            $table->decimal('iva', 10)->nullable();
            $table->decimal('precio_base', 10)->nullable();
            $table->decimal('precio_iva', 10)->nullable();
            $table->decimal('precio_total', 10)->nullable();
            $table->boolean('devuelto')->default(false);
            $table->integer('cantidad_devuelta')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedido_detalle');
    }
};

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
        Schema::create('carrito_detalle', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('carrito_id')->nullable()->index('carrito_id');
            $table->integer('producto_talla_id')->nullable()->index('producto_talla_id');
            $table->integer('cantidad');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carrito_detalle');
    }
};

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
        Schema::table('compra_detalle', function (Blueprint $table) {
            $table->foreign(['compra_id'], 'compra_detalle_ibfk_1')->references(['id'])->on('compras_proveedores')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['producto_talla_id'], 'compra_detalle_ibfk_2')->references(['id'])->on('productos_tallas')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('compra_detalle', function (Blueprint $table) {
            $table->dropForeign('compra_detalle_ibfk_1');
            $table->dropForeign('compra_detalle_ibfk_2');
        });
    }
};

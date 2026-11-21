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
        Schema::table('compras_proveedores', function (Blueprint $table) {
            $table->foreign(['proveedor_id'], 'compras_proveedores_ibfk_1')->references(['id'])->on('proveedores')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('compras_proveedores', function (Blueprint $table) {
            $table->dropForeign('compras_proveedores_ibfk_1');
        });
    }
};

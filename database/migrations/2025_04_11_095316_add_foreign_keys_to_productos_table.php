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
        Schema::table('productos', function (Blueprint $table) {
            $table->foreign(['categoria_id'], 'productos_ibfk_1')->references(['id'])->on('subcategorias')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['fabricante_id'], 'productos_ibfk_2')->references(['id'])->on('fabricantes')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropForeign('productos_ibfk_1');
            $table->dropForeign('productos_ibfk_2');
        });
    }
};

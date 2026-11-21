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
        Schema::table('productos_tallas', function (Blueprint $table) {
            $table->foreign(['producto_id'], 'productos_tallas_ibfk_1')->references(['id'])->on('productos')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos_tallas', function (Blueprint $table) {
            $table->dropForeign('productos_tallas_ibfk_1');
        });
    }
};

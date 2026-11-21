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
        Schema::table('descuentos_aplicados', function (Blueprint $table) {
            $table->foreign(['producto_id'], 'descuentos_aplicados_ibfk_1')->references(['id'])->on('productos')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['descuento_id'], 'descuentos_aplicados_ibfk_2')->references(['id'])->on('descuentos')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('descuentos_aplicados', function (Blueprint $table) {
            $table->dropForeign('descuentos_aplicados_ibfk_1');
            $table->dropForeign('descuentos_aplicados_ibfk_2');
        });
    }
};

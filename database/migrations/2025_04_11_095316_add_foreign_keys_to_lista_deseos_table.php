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
        Schema::table('lista_deseos', function (Blueprint $table) {
            $table->foreign(['usuario_id'], 'lista_deseos_ibfk_1')->references(['id'])->on('users')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['producto_id'], 'lista_deseos_ibfk_2')->references(['id'])->on('productos')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lista_deseos', function (Blueprint $table) {
            $table->dropForeign('lista_deseos_ibfk_1');
            $table->dropForeign('lista_deseos_ibfk_2');
        });
    }
};

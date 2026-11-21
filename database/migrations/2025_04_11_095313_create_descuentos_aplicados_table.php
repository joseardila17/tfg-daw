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
        Schema::create('descuentos_aplicados', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('producto_id')->nullable()->index('producto_id');
            $table->integer('descuento_id')->nullable()->index('descuento_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('descuentos_aplicados');
    }
};

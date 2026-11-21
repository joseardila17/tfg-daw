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
        Schema::create('compras_proveedores', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('proveedor_id')->nullable()->index('proveedor_id');
            $table->dateTime('fecha')->nullable()->useCurrent();
            $table->decimal('total', 10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compras_proveedores');
    }
};

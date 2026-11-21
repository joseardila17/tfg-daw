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
        Schema::create('productos', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->decimal('iva', 10)->nullable();
            $table->decimal('precio_base', 10)->nullable();
            $table->decimal('precio_iva', 10)->nullable();
            $table->decimal('precio_total', 10)->nullable();
            $table->integer('categoria_id')->index('categoria_id');
            $table->integer('fabricante_id')->index('fabricante_id');
            $table->string('imagen')->nullable();
            $table->boolean('activo')->default(true);
            $table->boolean('en_oferta')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};

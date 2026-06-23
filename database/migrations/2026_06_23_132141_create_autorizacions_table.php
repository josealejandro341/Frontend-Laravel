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
        Schema::create('autorizaciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombreAfiliado', 255);
            $table->string('documentoAfiliado', 20);
            // Relación con la tabla servicios
            $table->unsignedBigInteger('servicioAutorizado');
            $table->boolean('estadoAutorizacion')->default(0);
            $table->timestamps();

            // Creamos la llave foránea (opcional pero recomendado)
            $table->foreign('servicioAutorizado')->references('id')->on('servicios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autorizacions');
    }
};

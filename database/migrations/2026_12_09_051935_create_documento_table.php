<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documento', function (Blueprint $table) {
            $table->id('id_documento');
            $table->string('tipo_documento', 80);
            $table->string('titulo', 200);
            $table->longText('contenido')->nullable();
            $table->string('estado', 40);
            $table->dateTime('fecha_creacion')->useCurrent();
            $table->dateTime('fecha_actualizacion')->useCurrent();
            $table->string('ruta_archivo', 500)->nullable();
            $table->foreignId('id_proceso')->constrained('expediente', 'id_proceso')->cascadeOnDelete();
            $table->foreignId('id_plantilla')->constrained('plantilla', 'id_plantilla')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documento');
    }
};

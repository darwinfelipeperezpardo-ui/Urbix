<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plantilla', function (Blueprint $table) {
            $table->id('id_plantilla');
            $table->string('nombre', 150);
            $table->string('tipo_documento', 50);
            $table->string('archivo', 255);
            $table->boolean('es_predeterminada')->default(false);
            $table->foreignId('id_administrador')->constrained('usuario', 'id_usuario')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plantilla');
    }
};

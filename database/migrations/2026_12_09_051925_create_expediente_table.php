<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expediente', function (Blueprint $table) {
            $table->id('id_proceso');
            $table->foreignId('id_inmueble')->constrained('inmueble', 'id_inmueble')->cascadeOnDelete();
            $table->string('tipo_proceso', 100);
            $table->string('estado', 50);
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->string('rol_expediente', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expediente');
    }
};

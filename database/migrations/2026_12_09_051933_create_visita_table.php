<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visita', function (Blueprint $table) {
            $table->id('id_visita');
            $table->dateTime('fecha_visita');
            $table->string('estado', 40);
            $table->text('observaciones')->nullable();
            $table->foreignId('id_inmueble')->constrained('inmueble', 'id_inmueble')->cascadeOnDelete();
            $table->foreignId('id_usuario')->constrained('usuario', 'id_usuario')->cascadeOnDelete();
            $table->foreignId('id_proceso')->constrained('expediente', 'id_proceso')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visita');
    }
};

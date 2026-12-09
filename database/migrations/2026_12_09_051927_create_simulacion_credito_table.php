<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simulacion_credito', function (Blueprint $table) {
            $table->id('id_simulacion');
            $table->decimal('valor_inmueble', 15, 2);
            $table->decimal('cuota_inicial', 15, 2);
            $table->integer('plazo_meses');
            $table->decimal('tasa_interes', 5, 2);
            $table->decimal('cuota_estimada', 15, 2);
            $table->dateTime('fecha_simulacion')->useCurrent();
            $table->foreignId('id_usuario')->constrained('usuario', 'id_usuario')->cascadeOnDelete();
            $table->foreignId('id_inmueble')->constrained('inmueble', 'id_inmueble')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulacion_credito');
    }
};

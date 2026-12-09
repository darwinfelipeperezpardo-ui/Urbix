<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario_expediente', function (Blueprint $table) {
            $table->foreignId('idusuario')->constrained('usuario', 'id_usuario')->cascadeOnDelete();
            $table->foreignId('idproceso')->constrained('expediente', 'id_proceso')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario_expediente');
    }
};

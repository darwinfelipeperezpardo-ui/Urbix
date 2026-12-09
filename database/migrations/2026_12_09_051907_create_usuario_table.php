<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->string('correo', 150)->unique();
            $table->string('contrasena', 255);
            $table->string('telefono', 20)->nullable();
            $table->dateTime('fecha_registro')->useCurrent();
            $table->boolean('estado')->default(true);
            $table->string('n_documento', 45)->unique();
            $table->string('tipo_documento', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};

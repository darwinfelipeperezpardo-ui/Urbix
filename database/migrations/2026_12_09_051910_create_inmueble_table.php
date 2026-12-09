<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inmueble', function (Blueprint $table) {
            $table->id('id_inmueble');
            $table->string('titulo', 200);
            $table->text('descripcion')->nullable();
            $table->string('tipo_inmueble', 50);
            $table->decimal('precio', 15, 2);
            $table->string('direccion', 200);
            $table->string('ciudad', 100);
            $table->string('estado', 30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inmueble');
    }
};

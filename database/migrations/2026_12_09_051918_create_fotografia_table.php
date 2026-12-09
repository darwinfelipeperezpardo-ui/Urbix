<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fotografia', function (Blueprint $table) {
            $table->id('id_foto');
            $table->foreignId('id_inmueble')->constrained('inmueble', 'id_inmueble')->cascadeOnDelete();
            $table->string('url', 500);
            $table->string('descripcion', 255)->nullable();
            $table->integer('orden')->default(1);
            $table->dateTime('fecha_publicacion')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fotografia');
    }
};

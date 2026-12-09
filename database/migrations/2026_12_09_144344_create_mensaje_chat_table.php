<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mensaje_chat', function (Blueprint $table): void {
            $table->id('id_mensaje');
            $table->foreignId('id_cliente')->constrained('usuario', 'id_usuario')->cascadeOnDelete();
            $table->foreignId('id_remitente')->constrained('usuario', 'id_usuario')->cascadeOnDelete();
            $table->string('remitente_rol', 30);
            $table->text('mensaje');
            $table->foreignId('id_inmueble')->nullable()->constrained('inmueble', 'id_inmueble')->nullOnDelete();
            $table->boolean('leido_admin')->default(false);
            $table->boolean('leido_cliente')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensaje_chat');
    }
};

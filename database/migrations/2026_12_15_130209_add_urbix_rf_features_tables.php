<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inmueble', function (Blueprint $table): void {
            $table->boolean('destacado')->default(false)->after('estado');
            $table->unsignedInteger('vistas_count')->default(0)->after('destacado');
        });

        Schema::table('expediente', function (Blueprint $table): void {
            $table->text('observacion_admin')->nullable()->after('rol_expediente');
        });

        Schema::create('preferencia_usuario', function (Blueprint $table): void {
            $table->id('id_preferencia');
            $table->foreignId('id_usuario')->nullable()->constrained('usuario', 'id_usuario')->nullOnDelete();
            $table->foreignId('id_inmueble')->nullable()->constrained('inmueble', 'id_inmueble')->cascadeOnDelete();
            $table->string('tipo_evento', 30);
            $table->string('ciudad', 100)->nullable();
            $table->string('tipo_inmueble', 50)->nullable();
            $table->decimal('presupuesto_max', 14, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('notificacion', function (Blueprint $table): void {
            $table->id('id_notificacion');
            $table->foreignId('id_usuario')->constrained('usuario', 'id_usuario')->cascadeOnDelete();
            $table->string('titulo', 180);
            $table->text('mensaje');
            $table->string('tipo', 40);
            $table->boolean('leida')->default(false);
            $table->timestamps();
        });

        Schema::create('auditoria_actividad', function (Blueprint $table): void {
            $table->id('id_auditoria');
            $table->foreignId('id_usuario')->nullable()->constrained('usuario', 'id_usuario')->nullOnDelete();
            $table->string('accion', 100);
            $table->string('entidad', 60);
            $table->unsignedBigInteger('id_entidad')->nullable();
            $table->text('detalle')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditoria_actividad');
        Schema::dropIfExists('notificacion');
        Schema::dropIfExists('preferencia_usuario');

        Schema::table('expediente', function (Blueprint $table): void {
            $table->dropColumn('observacion_admin');
        });

        Schema::table('inmueble', function (Blueprint $table): void {
            $table->dropColumn(['destacado', 'vistas_count']);
        });
    }
};

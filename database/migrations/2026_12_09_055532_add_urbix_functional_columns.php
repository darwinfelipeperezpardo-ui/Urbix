<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuario', function (Blueprint $table): void {
            $table->string('razon_social', 150)->nullable()->after('apellido');
        });

        Schema::table('inmueble', function (Blueprint $table): void {
            $table->unsignedInteger('area_m2')->nullable()->after('ciudad');
            $table->unsignedTinyInteger('habitaciones')->nullable()->after('area_m2');
            $table->unsignedTinyInteger('banos')->nullable()->after('habitaciones');
            $table->unsignedTinyInteger('garajes')->nullable()->after('banos');
        });

        Schema::table('solicitud', function (Blueprint $table): void {
            $table->foreignId('id_usuario')->nullable()->after('id_solicitud')->constrained('usuario', 'id_usuario')->nullOnDelete();
            $table->text('respuesta')->nullable()->after('estado');
            $table->dateTime('respondida_at')->nullable()->after('respuesta');
        });
    }

    public function down(): void
    {
        Schema::table('solicitud', function (Blueprint $table): void {
            $table->dropForeign(['id_usuario']);
            $table->dropColumn(['id_usuario', 'respuesta', 'respondida_at']);
        });

        Schema::table('inmueble', function (Blueprint $table): void {
            $table->dropColumn(['area_m2', 'habitaciones', 'banos', 'garajes']);
        });

        Schema::table('usuario', function (Blueprint $table): void {
            $table->dropColumn('razon_social');
        });
    }
};

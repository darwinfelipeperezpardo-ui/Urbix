<?php

namespace App\Services;

use App\Models\Documento;
use App\Models\Expediente;
use App\Models\Plantilla;

class DocumentoService
{
    public function generateFromTemplate(Expediente $expediente, Plantilla $plantilla, string $titulo, ?string $notasAdicionales = null): Documento
    {
        $expediente->loadMissing(['inmueble.propietarios', 'usuarios']);

        $inmueble = $expediente->inmueble;
        $cliente = $expediente->usuarios->first();
        $propietario = $inmueble?->propietarios->first();

        $clienteNombre = $cliente ? $cliente->nombreCompleto() : 'Cliente registrado';
        $clienteDoc = $cliente ? $cliente->tipo_documento.' '.$cliente->n_documento : 'Sin documento';
        $propietarioNombre = $propietario ? $propietario->nombreCompleto() : 'Urbix Real Estate S.A.S.';

        $contenido = implode("\n\n", array_filter([
            "URBIX REAL ESTATE — {$plantilla->tipo_documento}",
            "Expediente N° #{$expediente->id_proceso} | Fecha de emisión: ".now()->format('Y-m-d H:i'),
            "PARTES INTERVINIENTES:\n• Propietario / Comercializador: {$propietarioNombre}\n• Cliente / Solicitante: {$clienteNombre} ({$clienteDoc})",
            "OBJETO INMOBILIARIO:\n• Inmueble: {$inmueble?->titulo} ({$inmueble?->tipo_inmueble})\n• Dirección: {$inmueble?->direccion}, {$inmueble?->ciudad}\n• Valor comercial: {$inmueble?->formattedPrice()}",
            "MODALIDAD DEL PROCESO:\n• Tipo de operación: {$expediente->tipo_proceso}\n• Estado actual del expediente: {$expediente->estado}",
            $notasAdicionales ? "CLÁUSULAS Y OBSERVACIONES ADICIONALES:\n{$notasAdicionales}" : null,
            'Documento generado electrónicamente a través de la plataforma Urbix.',
        ]));

        return Documento::create([
            'tipo_documento' => $plantilla->tipo_documento,
            'titulo' => trim($titulo),
            'contenido' => $contenido,
            'estado' => 'Emitido',
            'fecha_creacion' => now(),
            'fecha_actualizacion' => now(),
            'id_proceso' => $expediente->id_proceso,
            'id_plantilla' => $plantilla->id_plantilla,
        ]);
    }
}

<?php

namespace App\Services;

use App\Models\AuditoriaActividad;
use App\Models\Usuario;

class AuditoriaService
{
    public function log(?Usuario $user, string $accion, string $entidad, ?int $idEntidad = null, ?string $detalle = null): void
    {
        AuditoriaActividad::create([
            'id_usuario' => $user?->id_usuario,
            'accion' => $accion,
            'entidad' => $entidad,
            'id_entidad' => $idEntidad,
            'detalle' => $detalle,
            'created_at' => now(),
        ]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documento extends Model
{
    protected $table = 'documento';

    protected $primaryKey = 'id_documento';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'tipo_documento',
        'titulo',
        'contenido',
        'estado',
        'fecha_creacion',
        'fecha_actualizacion',
        'ruta_archivo',
        'id_proceso',
        'id_plantilla',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_creacion' => 'datetime',
            'fecha_actualizacion' => 'datetime',
        ];
    }

    public function expediente(): BelongsTo
    {
        return $this->belongsTo(Expediente::class, 'id_proceso', 'id_proceso');
    }

    public function plantilla(): BelongsTo
    {
        return $this->belongsTo(Plantilla::class, 'id_plantilla', 'id_plantilla');
    }
}

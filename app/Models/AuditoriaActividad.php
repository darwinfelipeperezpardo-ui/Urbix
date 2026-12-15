<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditoriaActividad extends Model
{
    public $timestamps = false;

    protected $table = 'auditoria_actividad';

    protected $primaryKey = 'id_auditoria';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_usuario',
        'accion',
        'entidad',
        'id_entidad',
        'detalle',
        'created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visita extends Model
{
    protected $table = 'visita';

    protected $primaryKey = 'id_visita';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'fecha_visita',
        'estado',
        'observaciones',
        'id_inmueble',
        'id_usuario',
        'id_proceso',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_visita' => 'datetime',
        ];
    }

    public function inmueble(): BelongsTo
    {
        return $this->belongsTo(Inmueble::class, 'id_inmueble', 'id_inmueble');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function expediente(): BelongsTo
    {
        return $this->belongsTo(Expediente::class, 'id_proceso', 'id_proceso');
    }
}

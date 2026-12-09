<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Solicitud extends Model
{
    protected $table = 'solicitud';

    protected $primaryKey = 'id_solicitud';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_usuario',
        'nombre',
        'email',
        'tipo',
        'mensaje',
        'estado',
        'respuesta',
        'respondida_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'respondida_at' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}

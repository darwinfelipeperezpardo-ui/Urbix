<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreferenciaUsuario extends Model
{
    protected $table = 'preferencia_usuario';

    protected $primaryKey = 'id_preferencia';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_usuario',
        'id_inmueble',
        'tipo_evento',
        'ciudad',
        'tipo_inmueble',
        'presupuesto_max',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'presupuesto_max' => 'decimal:2',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function inmueble(): BelongsTo
    {
        return $this->belongsTo(Inmueble::class, 'id_inmueble', 'id_inmueble');
    }
}

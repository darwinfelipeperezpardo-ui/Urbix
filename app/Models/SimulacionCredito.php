<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimulacionCredito extends Model
{
    protected $table = 'simulacion_credito';

    protected $primaryKey = 'id_simulacion';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'valor_inmueble',
        'cuota_inicial',
        'plazo_meses',
        'tasa_interes',
        'cuota_estimada',
        'fecha_simulacion',
        'id_usuario',
        'id_inmueble',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'valor_inmueble' => 'decimal:2',
            'cuota_inicial' => 'decimal:2',
            'plazo_meses' => 'integer',
            'tasa_interes' => 'decimal:2',
            'cuota_estimada' => 'decimal:2',
            'fecha_simulacion' => 'datetime',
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

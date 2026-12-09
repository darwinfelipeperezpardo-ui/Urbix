<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MensajeChat extends Model
{
    protected $table = 'mensaje_chat';

    protected $primaryKey = 'id_mensaje';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_cliente',
        'id_remitente',
        'remitente_rol',
        'mensaje',
        'id_inmueble',
        'leido_admin',
        'leido_cliente',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'leido_admin' => 'boolean',
            'leido_cliente' => 'boolean',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_cliente', 'id_usuario');
    }

    public function remitente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_remitente', 'id_usuario');
    }

    public function inmueble(): BelongsTo
    {
        return $this->belongsTo(Inmueble::class, 'id_inmueble', 'id_inmueble');
    }
}

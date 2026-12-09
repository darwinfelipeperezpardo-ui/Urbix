<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fotografia extends Model
{
    protected $table = 'fotografia';

    protected $primaryKey = 'id_foto';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_inmueble',
        'url',
        'descripcion',
        'orden',
        'fecha_publicacion',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'orden' => 'integer',
            'fecha_publicacion' => 'datetime',
        ];
    }

    public function inmueble(): BelongsTo
    {
        return $this->belongsTo(Inmueble::class, 'id_inmueble', 'id_inmueble');
    }
}

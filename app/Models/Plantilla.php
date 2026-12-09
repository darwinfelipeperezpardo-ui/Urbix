<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plantilla extends Model
{
    protected $table = 'plantilla';

    protected $primaryKey = 'id_plantilla';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'tipo_documento',
        'archivo',
        'es_predeterminada',
        'id_administrador',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'es_predeterminada' => 'boolean',
        ];
    }

    public function administrador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_administrador', 'id_usuario');
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class, 'id_plantilla', 'id_plantilla');
    }
}

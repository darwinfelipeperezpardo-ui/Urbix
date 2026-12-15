<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expediente extends Model
{
    protected $table = 'expediente';

    protected $primaryKey = 'id_proceso';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_inmueble',
        'tipo_proceso',
        'estado',
        'fecha_inicio',
        'fecha_fin',
        'rol_expediente',
        'observacion_admin',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
        ];
    }

    public function inmueble(): BelongsTo
    {
        return $this->belongsTo(Inmueble::class, 'id_inmueble', 'id_inmueble');
    }

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'usuario_expediente', 'idproceso', 'idusuario')
            ->withTimestamps();
    }

    public function visitas(): HasMany
    {
        return $this->hasMany(Visita::class, 'id_proceso', 'id_proceso');
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class, 'id_proceso', 'id_proceso');
    }
}

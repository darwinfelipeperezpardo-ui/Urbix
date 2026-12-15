<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inmueble extends Model
{
    protected $table = 'inmueble';

    protected $primaryKey = 'id_inmueble';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'titulo',
        'descripcion',
        'tipo_inmueble',
        'precio',
        'direccion',
        'ciudad',
        'area_m2',
        'habitaciones',
        'banos',
        'garajes',
        'estado',
        'destacado',
        'vistas_count',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'area_m2' => 'integer',
            'habitaciones' => 'integer',
            'banos' => 'integer',
            'garajes' => 'integer',
            'destacado' => 'boolean',
            'vistas_count' => 'integer',
        ];
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('estado', '!=', 'Borrador');
    }

    #[Scope]
    protected function featured(Builder $query): Builder
    {
        return $query->published()->where('destacado', true);
    }

    public function fotografias(): HasMany
    {
        return $this->hasMany(Fotografia::class, 'id_inmueble', 'id_inmueble')->orderBy('orden');
    }

    public function expedientes(): HasMany
    {
        return $this->hasMany(Expediente::class, 'id_inmueble', 'id_inmueble');
    }

    public function visitas(): HasMany
    {
        return $this->hasMany(Visita::class, 'id_inmueble', 'id_inmueble');
    }

    public function propietarios(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'propietario_inmueble', 'id_inmueble', 'id_usuario')
            ->withPivot('fecha_registro')
            ->withTimestamps();
    }

    public function simulaciones(): HasMany
    {
        return $this->hasMany(SimulacionCredito::class, 'id_inmueble', 'id_inmueble');
    }

    public static function resolvePhotoUrl(?string $url): string
    {
        $trimmed = trim((string) $url);
        if ($trimmed === '') {
            return (string) config('urbix.default_property_photo');
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        return asset(ltrim($trimmed, '/'));
    }

    public function coverPhotoUrl(): string
    {
        return self::resolvePhotoUrl($this->fotografias->first()?->url);
    }

    public function formattedPrice(): string
    {
        return '$'.number_format((float) $this->precio, 0, ',', '.').' COP';
    }

    public function isOwnedBy(Usuario $usuario): bool
    {
        return $this->propietarios->contains(
            fn (Usuario $owner): bool => (int) $owner->id_usuario === (int) $usuario->id_usuario
        );
    }
}

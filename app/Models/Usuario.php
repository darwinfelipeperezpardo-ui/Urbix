<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuario';

    protected $primaryKey = 'id_usuario';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'apellido',
        'razon_social',
        'correo',
        'contrasena',
        'telefono',
        'fecha_registro',
        'estado',
        'n_documento',
        'tipo_documento',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'contrasena',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_registro' => 'datetime',
            'estado' => 'boolean',
            'contrasena' => 'hashed',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->contrasena;
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->correo;
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Rol::class, 'usuario_rol', 'id_usuario', 'id_rol')
            ->withPivot('fecha_asignacion')
            ->withTimestamps();
    }

    public function expedientes(): BelongsToMany
    {
        return $this->belongsToMany(Expediente::class, 'usuario_expediente', 'idusuario', 'idproceso')
            ->withTimestamps();
    }

    public function visitas(): HasMany
    {
        return $this->hasMany(Visita::class, 'id_usuario', 'id_usuario');
    }

    public function propiedades(): BelongsToMany
    {
        return $this->belongsToMany(Inmueble::class, 'propietario_inmueble', 'id_usuario', 'id_inmueble')
            ->withPivot('fecha_registro')
            ->withTimestamps();
    }

    public function simulaciones(): HasMany
    {
        return $this->hasMany(SimulacionCredito::class, 'id_usuario', 'id_usuario');
    }

    public function solicitudes(): HasMany
    {
        return $this->hasMany(Solicitud::class, 'id_usuario', 'id_usuario');
    }

    public function mensajesChat(): HasMany
    {
        return $this->hasMany(MensajeChat::class, 'id_cliente', 'id_usuario');
    }

    public function notificaciones(): HasMany
    {
        return $this->hasMany(Notificacion::class, 'id_usuario', 'id_usuario');
    }

    public function preferencias(): HasMany
    {
        return $this->hasMany(PreferenciaUsuario::class, 'id_usuario', 'id_usuario');
    }

    public function nombreCompleto(): string
    {
        return trim($this->nombre.' '.$this->apellido);
    }

    public function hasRole(string $roleName): bool
    {
        return $this->roles->contains(fn (Rol $rol): bool => $rol->nombre === $roleName);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('Administrador');
    }

    public function isClient(): bool
    {
        return $this->hasRole('Cliente');
    }

    public function primaryRoleName(): string
    {
        return $this->roles->first()?->nombre ?? 'Cliente';
    }

    public function dashboardRouteName(): string
    {
        if ($this->isAdmin()) {
            return 'admin.dashboard';
        }

        return 'cliente.dashboard';
    }

    public function whatsappUrl(?string $message = null): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->telefono);
        if ($digits === '') {
            return '#';
        }

        if (strlen($digits) === 10 && ! str_starts_with($digits, '57')) {
            $digits = '57'.$digits;
        }

        $text = $message ?? "Hola {$this->nombreCompleto()}, te escribimos desde Urbix.";

        return "https://wa.me/{$digits}?text=".rawurlencode($text);
    }
}

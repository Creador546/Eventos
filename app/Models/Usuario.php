<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';

    protected $fillable = [
        'id_rol',
        'nombre',
        'correo',
        'contrasena',
        'estado',
    ];

    protected $hidden = [
        'contrasena',
    ];

    public function getAuthPassword(): string
    {
        return $this->contrasena;
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    /**
     * Verifica el rol por su nombre, sin depender de que los IDs autoincrementales
     * de la tabla roles sean siempre 1, 2 y 3.
     */
    public function tieneRol(string $nombre, ?int $idAnterior = null): bool
    {
        $nombreActual = $this->rol?->nombre;

        if ($nombreActual !== null) {
            if (strcasecmp($nombreActual, $nombre) === 0) {
                return true;
            }

            // Compatibilidad para los datos de prueba históricos, que usan
            // nombres como "Rol 1" y sí dependen de su ID.
            if (in_array($nombreActual, ['Rol 1', 'Rol 2', 'Rol 3'], true)) {
                return $idAnterior !== null && (int) $this->id_rol === $idAnterior;
            }

            return false;
        }

        return $idAnterior !== null && (int) $this->id_rol === $idAnterior;
    }

    public function eventosCreados(): HasMany
    {
        return $this->hasMany(Evento::class, 'id_usuario_creador', 'id_usuario');
    }

    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class, 'id_usuario', 'id_usuario');
    }

    public function asistenciasRegistradas(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'id_usuario_registro', 'id_usuario');
    }
}

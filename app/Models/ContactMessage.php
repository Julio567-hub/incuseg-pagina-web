<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'nombre', 'empresa', 'email', 'telefono', 'servicio', 'mensaje', 'ip', 'user_agent',
    ];

    protected function casts(): array
    {
        return ['atendido_at' => 'datetime'];
    }

    /** Nombre legible del servicio elegido. */
    public function getServicioTituloAttribute(): string
    {
        return config("incuseg.services.{$this->servicio}.title") ?? 'Otro / no especificado';
    }
}

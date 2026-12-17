<?php

namespace App\Models;

use App\Enums\OperationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Operation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'servicio', 'referencia', 'origen', 'destino', 'programada_at', 'estado', 'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'programada_at' => 'datetime',
            'estado' => OperationStatus::class,
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(OperationDocument::class)->latest();
    }

    /** Nombre legible del servicio (config/incuseg.php). */
    public function getServicioTituloAttribute(): string
    {
        return config("incuseg.services.{$this->servicio}.title") ?? ucfirst(str_replace('-', ' ', $this->servicio));
    }

    /** Filtros de los listados: ?estado=...&q=... */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['estado'] ?? null, fn (Builder $q, string $estado) => $q->where('estado', $estado))
            ->when($filters['q'] ?? null, function (Builder $q, string $term) {
                $q->where(function (Builder $q) use ($term) {
                    $q->where('referencia', 'like', "%{$term}%")
                        ->orWhere('origen', 'like', "%{$term}%")
                        ->orWhere('destino', 'like', "%{$term}%");
                });
            });
    }
}

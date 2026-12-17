{{-- Lista compacta de operaciones. Recibe $items y $empty --}}
@forelse ($items as $op)
    <a class="op-row" href="{{ route('portal.operations.show', $op) }}">
        <div>
            <strong>{{ $op->referencia }}</strong>
            <span>{{ $op->servicio_titulo }} · {{ $op->origen ?: '—' }} → {{ $op->destino ?: '—' }}</span>
        </div>
        <div class="op-meta">
            <x-status :status="$op->estado" />
            <small>{{ $op->programada_at?->format('d/m/Y H:i') ?? 'Sin fecha' }}</small>
        </div>
    </a>
@empty
    <p class="empty">{{ $empty }}</p>
@endforelse

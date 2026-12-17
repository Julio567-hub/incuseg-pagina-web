@extends('layouts.portal', ['title' => $operation->referencia, 'crumb' => $operation->servicio_titulo])

@section('actions')
    <a class="btn btn-outline btn-sm" href="{{ auth()->user()->isAdmin() ? route('admin.operations.edit', $operation) : route('portal.operations') }}">← Volver</a>
@endsection

@section('content')
<div class="grid-2">
    <section class="panel">
        <div class="panel-head"><h2>Detalle de la operación</h2><x-status :status="$operation->estado" /></div>
        <dl class="dl">
            <dt>Servicio</dt><dd>{{ $operation->servicio_titulo }}</dd>
            <dt>Referencia</dt><dd>{{ $operation->referencia }}</dd>
            <dt>Origen</dt><dd>{{ $operation->origen ?: '—' }}</dd>
            <dt>Destino</dt><dd>{{ $operation->destino ?: '—' }}</dd>
            <dt>Fecha programada</dt><dd>{{ $operation->programada_at?->format('d/m/Y H:i') ?? '—' }}</dd>
            <dt>Última actualización</dt><dd>{{ $operation->updated_at->format('d/m/Y H:i') }}</dd>
        </dl>
        @if ($operation->observaciones)
            <h3 class="sub">Observaciones</h3>
            <p class="pre">{{ $operation->observaciones }}</p>
        @endif
    </section>

    <section class="panel">
        <div class="panel-head"><h2>Documentos y reportes</h2></div>
        @forelse ($operation->documents as $doc)
            <a class="doc-row" href="{{ route('portal.documents.download', $doc) }}">
                <x-icon name="file" />
                <div><strong>{{ $doc->nombre }}</strong><span>{{ $doc->size_human }} · {{ $doc->created_at->format('d/m/Y H:i') }}</span></div>
                <span class="doc-dl">Descargar</span>
            </a>
        @empty
            <p class="empty">Todavía no hay documentos para esta operación.</p>
        @endforelse
    </section>
</div>
@endsection

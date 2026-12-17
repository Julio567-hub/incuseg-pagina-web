@extends('layouts.portal', ['title' => 'Mis operaciones', 'crumb' => auth()->user()->empresa])

@section('content')
<section class="panel">
    @include('portal.operations._filters', ['action' => route('portal.operations')])

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Referencia</th><th>Servicio</th><th>Ruta</th><th>Fecha</th><th>Estado</th><th>Docs</th></tr>
            </thead>
            <tbody>
                @forelse ($operations as $op)
                    <tr>
                        <td><a class="strong" href="{{ route('portal.operations.show', $op) }}">{{ $op->referencia }}</a></td>
                        <td>{{ $op->servicio_titulo }}</td>
                        <td>{{ $op->origen ?: '—' }} → {{ $op->destino ?: '—' }}</td>
                        <td>{{ $op->programada_at?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td><x-status :status="$op->estado" /></td>
                        <td>{{ $op->documents_count ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">No se encontraron operaciones.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $operations->links('partials.pagination') }}
</section>
@endsection

@extends('layouts.portal', ['title' => 'Operaciones', 'crumb' => 'Administración'])

@section('actions')
    <a class="btn btn-gold btn-sm" href="{{ route('admin.operations.create') }}">+ Nueva operación</a>
@endsection

@section('content')
<section class="panel">
    @include('portal.operations._filters', ['action' => route('admin.operations.index'), 'clients' => $clients])

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Referencia</th><th>Cliente</th><th>Servicio</th><th>Ruta</th><th>Fecha</th><th>Estado</th><th>Docs</th></tr></thead>
            <tbody>
                @forelse ($operations as $op)
                    <tr>
                        <td><a class="strong" href="{{ route('admin.operations.edit', $op) }}">{{ $op->referencia }}</a></td>
                        <td>{{ $op->cliente->empresa ?: $op->cliente->name }}</td>
                        <td>{{ $op->servicio_titulo }}</td>
                        <td>{{ $op->origen ?: '—' }} → {{ $op->destino ?: '—' }}</td>
                        <td>{{ $op->programada_at?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td><x-status :status="$op->estado" /></td>
                        <td>{{ $op->documents_count ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">No se encontraron operaciones.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $operations->links('partials.pagination') }}
</section>
@endsection

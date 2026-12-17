@extends('layouts.portal', ['title' => 'Resumen', 'crumb' => 'Administración'])

@section('actions')
    <a class="btn btn-gold btn-sm" href="{{ route('admin.operations.create') }}">+ Nueva operación</a>
@endsection

@section('content')
<div class="kpis">
    <a class="kpi" href="{{ route('admin.clients.index') }}"><span>Clientes</span><strong>{{ $clients }}</strong></a>
    <a class="kpi kpi-gold" href="{{ route('admin.operations.index', ['estado' => 'en_curso']) }}"><span>Operaciones activas</span><strong>{{ $activeOps }}</strong></a>
    <a class="kpi kpi-red" href="{{ route('admin.operations.index', ['estado' => 'novedad']) }}"><span>Con novedad</span><strong>{{ $incidents }}</strong></a>
    <a class="kpi kpi-blue" href="{{ route('admin.messages.index') }}"><span>Mensajes web pendientes</span><strong>{{ $pendingMessages }}</strong></a>
</div>

<section class="panel">
    <div class="panel-head"><h2>Últimas operaciones actualizadas</h2><a href="{{ route('admin.operations.index') }}">Ver todas →</a></div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Referencia</th><th>Cliente</th><th>Servicio</th><th>Fecha</th><th>Estado</th></tr></thead>
            <tbody>
                @forelse ($recent as $op)
                    <tr>
                        <td><a class="strong" href="{{ route('admin.operations.edit', $op) }}">{{ $op->referencia }}</a></td>
                        <td>{{ $op->cliente->empresa ?: $op->cliente->name }}</td>
                        <td>{{ $op->servicio_titulo }}</td>
                        <td>{{ $op->programada_at?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td><x-status :status="$op->estado" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Aún no hay operaciones. <a href="{{ route('admin.operations.create') }}">Registre la primera</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@extends('layouts.portal', ['title' => 'Clientes', 'crumb' => 'Administración'])

@section('actions')
    <a class="btn btn-gold btn-sm" href="{{ route('admin.clients.create') }}">+ Nuevo cliente</a>
@endsection

@section('content')
<section class="panel">
    <form class="filters" method="get">
        <input type="search" name="q" value="{{ $q }}" placeholder="Buscar por empresa, nombre, correo o RUC…">
        <button class="btn btn-gold btn-sm" type="submit">Buscar</button>
        @if ($q)<a class="link-muted" href="{{ route('admin.clients.index') }}">Limpiar</a>@endif
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Empresa</th><th>Contacto</th><th>Correo</th><th>Operaciones</th><th>Último ingreso</th><th>Estado</th></tr></thead>
            <tbody>
                @forelse ($clients as $c)
                    <tr>
                        <td><a class="strong" href="{{ route('admin.clients.edit', $c) }}">{{ $c->empresa ?: '—' }}</a><br><small class="muted">{{ $c->ruc }}</small></td>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->email }}</td>
                        <td><a href="{{ route('admin.operations.index', ['cliente' => $c->id]) }}">{{ $c->operations_count }}</a></td>
                        <td>{{ $c->last_login_at?->diffForHumans() ?? 'Nunca' }}</td>
                        <td>@if ($c->activo)<span class="badge badge-green">Activo</span>@else<span class="badge badge-gray">Inactivo</span>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">No hay clientes. <a href="{{ route('admin.clients.create') }}">Cree el primero</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $clients->links('partials.pagination') }}
</section>
@endsection

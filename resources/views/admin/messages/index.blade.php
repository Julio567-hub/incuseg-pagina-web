@extends('layouts.portal', ['title' => 'Mensajes del sitio web', 'crumb' => 'Administración'])

@section('actions')
    <a class="btn btn-sm {{ $pending ? 'btn-gold' : 'btn-outline' }}" href="{{ route('admin.messages.index') }}">Pendientes</a>
    <a class="btn btn-sm {{ $pending ? 'btn-outline' : 'btn-gold' }}" href="{{ route('admin.messages.index', ['ver' => 'todos']) }}">Todos</a>
@endsection

@section('content')
@forelse ($messages as $m)
    <article @class(['panel', 'msg', 'is-done' => $m->atendido_at])>
        <div class="panel-head">
            <div>
                <h2>{{ $m->nombre }} @if ($m->empresa)<small class="muted">· {{ $m->empresa }}</small>@endif</h2>
                <p class="muted small">
                    <a href="mailto:{{ $m->email }}">{{ $m->email }}</a>
                    @if ($m->telefono) · {{ $m->telefono }} @endif
                    · {{ $m->servicio_titulo }} · {{ $m->created_at->format('d/m/Y H:i') }}
                </p>
            </div>
            <form method="post" action="{{ route('admin.messages.toggle', $m) }}">
                @csrf @method('PATCH')
                <button class="btn btn-sm {{ $m->atendido_at ? 'btn-outline' : 'btn-gold' }}" type="submit">
                    {{ $m->atendido_at ? 'Marcar pendiente' : 'Marcar atendido' }}
                </button>
            </form>
        </div>
        <p class="pre">{{ $m->mensaje }}</p>
    </article>
@empty
    <section class="panel"><p class="empty">{{ $pending ? 'No hay mensajes pendientes.' : 'Aún no hay mensajes.' }}</p></section>
@endforelse
{{ $messages->links('partials.pagination') }}
@endsection

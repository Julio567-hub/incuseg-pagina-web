@extends('layouts.portal', ['title' => 'Hola, '.strtok(auth()->user()->name, ' '), 'crumb' => auth()->user()->empresa])

@section('content')
<div class="kpis">
    <div class="kpi"><span>Total operaciones</span><strong>{{ $total }}</strong></div>
    @foreach ([\App\Enums\OperationStatus::EnCurso, \App\Enums\OperationStatus::Programada, \App\Enums\OperationStatus::Completada, \App\Enums\OperationStatus::Novedad] as $st)
        <a class="kpi kpi-{{ $st->color() }}" href="{{ route('portal.operations', ['estado' => $st->value]) }}">
            <span>{{ $st->label() }}</span><strong>{{ $counts[$st->value] ?? 0 }}</strong>
        </a>
    @endforeach
</div>

<div class="grid-2">
    <section class="panel">
        <div class="panel-head"><h2>Próximas y en curso</h2><a href="{{ route('portal.operations') }}">Ver todas →</a></div>
        @include('portal.operations._list', ['items' => $upcoming, 'empty' => 'No tiene operaciones programadas.'])
    </section>
    <section class="panel">
        <div class="panel-head"><h2>Actualizadas recientemente</h2></div>
        @include('portal.operations._list', ['items' => $recent, 'empty' => 'Aún no hay operaciones registradas.'])
    </section>
</div>

<section class="panel panel-cta">
    <div>
        <h2>¿Necesita un nuevo servicio?</h2>
        <p class="muted">Solicite una custodia, sellos satelitales o una verificación.</p>
    </div>
    <a class="btn btn-gold btn-sm" href="{{ route('contacto') }}">Solicitar servicio</a>
</section>
@endsection

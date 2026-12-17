@extends('layouts.app', ['title' => $s['title'], 'description' => $s['short']])

@section('content')

<section class="page-hero" style="--bg:url('{{ incuseg_photo($s['photo'], $s['placeholder']) }}')">
    <div class="container">
        <p class="eyebrow">{{ $s['category'] }}</p>
        <h1>{{ $s['hero'] }}</h1>
        <p class="lead">{{ $s['intro'] }}</p>
        <div class="actions">
            <a class="btn btn-gold" href="{{ route('contacto', ['servicio' => $slug]) }}">Cotizar {{ $s['title'] }} <x-icon name="arrow" size="sm" /></a>
        </div>
        <ul class="chips">
            @foreach ($s['features'] as [$ic, $txt])
                <li><x-icon :name="$ic" size="sm" /> {{ $txt }}</li>
            @endforeach
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">Qué incluye</p>
            <h2>{{ $s['title'] }}</h2>
        </div>
        @include('partials.details', ['items' => $s['details']])
    </div>
</section>

<section class="section section-dark">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">Integración</p>
            <h2>Más control combinando soluciones.</h2>
            <p>Cada servicio funciona solo o integrado con el resto del ecosistema INCUSEG.</p>
        </div>
        <div class="mini-grid">
            @foreach ($others as $otherSlug => $o)
                <a class="mini-card reveal" href="{{ route('servicio', $otherSlug) }}">
                    <small>{{ $o['category'] }}</small>
                    <strong>{{ $o['title'] }}</strong>
                    <span><x-icon name="arrow" size="sm" /></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

@endsection

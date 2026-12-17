@extends('layouts.app', ['bodyClass' => 'home'])

@php($c = config('incuseg.contact'))

@section('content')

{{-- HERO --}}
<section class="hero" style="--bg:url('{{ incuseg_photo('hero', 'hero-bg.svg') }}')">
    <div class="hero-hud" aria-hidden="true">
        <div class="hud-box">
            <span>Monitoreo activo</span>
            <strong>24/7</strong>
        </div>
        <div class="hud-radar"></div>
        <div class="hud-coords">
            <span>Coordenadas</span>
            <strong>{{ number_format($c['lat'], 4) }}, {{ number_format($c['lng'], 4) }}</strong>
        </div>
    </div>

    <div class="container hero-content">
        <p class="hero-loc"><x-icon name="pin" size="sm" />
            <span>{{ mb_strtoupper($c['city']) }}<br>{{ incuseg_dms($c['lat'], 'N', 'S') }} &nbsp;{{ incuseg_dms($c['lng'], 'E', 'O') }}</span>
        </p>
        <p class="eyebrow">Seguridad <i>•</i> Tecnología <i>•</i> Inteligencia</p>
        <h1>Protegemos lo que mueve su empresa.</h1>
        <p class="lead">Soluciones integrales de seguridad, tecnología e inteligencia para proteger personas, empresas y operaciones logísticas en todo Ecuador.</p>
        <div class="actions">
            <a class="btn btn-gold" href="{{ route('contacto') }}">Solicitar asesoría <x-icon name="arrow" size="sm" /></a>
            <a class="btn btn-outline" href="#soluciones">Conocer soluciones <x-icon name="arrow" size="sm" /></a>
        </div>
        <p class="hero-pillars">Información para decidir <i>•</i> Tecnología para controlar <i>•</i> Seguridad para proteger</p>
    </div>
</section>

{{-- CIFRAS --}}
@include('partials.stats', ['withText' => true])

{{-- VISIÓN --}}
<section class="section section-light">
    <div class="container vision">
        <div class="reveal">
            <p class="eyebrow">Una visión integral del riesgo</p>
            <h2>Seguridad que empieza antes de la operación.</h2>
            <p>La protección no comienza cuando un vehículo sale a carretera. Comienza identificando riesgos, validando información, controlando activos y manteniendo capacidad de respuesta durante toda la operación.</p>
            <p><strong>Por eso integramos seguridad física, tecnología e inteligencia dentro de un mismo ecosistema.</strong></p>
        </div>
        <div class="pillars reveal">
            @foreach (config('incuseg.pillars') as $p)
                <div class="pillar">
                    <span class="pillar-ring"><x-icon :name="$p['icon']" /></span>
                    <strong>{{ $p['title'] }}</strong>
                    <span>{{ $p['sub'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ECOSISTEMA --}}
<section class="section" id="soluciones">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">Nuestro ecosistema</p>
            <h2>Un ecosistema. Cuatro soluciones estratégicas.</h2>
            <p>Servicios que pueden operar de manera independiente o integrarse para proporcionar mayor control sobre personas, empresas, activos y operaciones.</p>
        </div>

        <div class="service-track" data-track>
            @foreach ($services as $slug => $s)
                <article @class(['service-card', 'reveal', 'is-intel' => ! empty($s['dark'])]) style="--bg:url('{{ incuseg_photo($s['photo'], $s['placeholder']) }}')">
                    <div class="service-body">
                        <small>{{ $s['category'] }}</small>
                        <h3>{{ $s['title'] }}</h3>
                        <p>{{ $s['short'] }}</p>
                        <ul>
                            @foreach ($s['features'] as [$ic, $txt])
                                <li><x-icon :name="$ic" size="sm" /> {{ $txt }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ route('servicio', $slug) }}">Conocer {{ $s['title'] }} <x-icon name="arrow" size="sm" /></a>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="track-dots" data-dots aria-hidden="true"></div>
    </div>
</section>

{{-- MODELO --}}
<section class="section section-dark">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">El modelo INCUSEG</p>
            <h2>Prevenir. Controlar. Proteger.</h2>
        </div>
        <div class="process">
            @foreach (config('incuseg.process') as $p)
                <article class="step reveal">
                    <span>{{ $p['n'] }}</span>
                    <h3>{{ $p['title'] }}</h3>
                    <p>{{ $p['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

@endsection

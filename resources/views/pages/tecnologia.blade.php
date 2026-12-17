@extends('layouts.app', ['title' => 'Tecnología', 'description' => 'Central de monitoreo 24/7, sellos satelitales y plataforma de trazabilidad INCUSEG.'])

@section('content')

<section class="page-hero" style="--bg:url('{{ incuseg_photo('tecnologia', 'ph-verificacion.svg') }}')">
    <div class="container">
        <p class="eyebrow">Tecnología para controlar</p>
        <h1>Visibilidad de su operación en tiempo real.</h1>
        <p class="lead">Nuestra central de operaciones integra posicionamiento satelital, alertas y comunicación con el personal en campo para reaccionar a tiempo.</p>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">Centro de monitoreo</p>
            <h2>Una central. Todas sus operaciones.</h2>
        </div>
        @include('partials.details', ['items' => [
            ['monitor', 'Monitoreo 24/7', 'Operadores dedicados al seguimiento de cada servicio activo.'],
            ['gps', 'Rastreo satelital', 'Posición de vehículos y contenedores en tiempo real.'],
            ['pin', 'Geocercas', 'Alertas automáticas por desvíos de ruta y paradas no autorizadas.'],
            ['alert', 'Gestión de eventos', 'Protocolos de reacción y escalamiento ante novedades.'],
            ['file', 'Reportes', 'Historial de recorridos y eventos disponible para el cliente.'],
            ['lock', 'Portal seguro', 'Acceso de clientes con autenticación y roles.'],
        ]])
    </div>
</section>

@endsection

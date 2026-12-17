@extends('layouts.app', ['title' => 'Nosotros', 'description' => 'Conozca a INCUSEG: seguridad, tecnología e inteligencia desde Guayaquil para todo Ecuador.'])

@section('content')

<section class="page-hero" style="--bg:url('{{ incuseg_photo('nosotros', 'hero-bg.svg') }}')">
    <div class="container">
        <p class="eyebrow">Nosotros</p>
        <h1>Personas, procesos y tecnología al servicio de su operación.</h1>
        <p class="lead">{{ config('incuseg.legal_name') }}. es una empresa ecuatoriana con base en Guayaquil que protege mercancías, instalaciones y personas, y entrega información para tomar decisiones seguras.</p>
    </div>
</section>

@include('partials.stats')

<section class="section section-light">
    <div class="container two-col">
        <div class="reveal">
            <p class="eyebrow">Misión</p>
            <h2>Proteger lo que mueve a las empresas.</h2>
            <p>Brindar soluciones integrales de seguridad física, tecnología e inteligencia que reduzcan el riesgo de nuestros clientes en cada etapa de su operación.</p>
        </div>
        <div class="reveal">
            <p class="eyebrow">Visión</p>
            <h2>Ser el aliado de referencia en seguridad logística.</h2>
            <p>Consolidarnos como la empresa que integra información, control y protección en un solo ecosistema para las operaciones del país.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head center reveal">
            <p class="eyebrow">Nuestros valores</p>
            <h2>Lo que nos define.</h2>
        </div>
        @include('partials.details', ['items' => [
            ['shield', 'Confianza', 'Manejo confidencial de la información y de la carga de cada cliente.'],
            ['clock', 'Disponibilidad', 'Central de operaciones activa las 24 horas, todos los días.'],
            ['check', 'Rigor', 'Procedimientos definidos, personal acreditado y supervisión constante.'],
            ['chip', 'Innovación', 'Tecnología aplicada para controlar y anticiparnos al riesgo.'],
        ]])
    </div>
</section>

@endsection

@extends('layouts.app', ['title' => 'Portal de clientes', 'description' => 'Acceso seguro al portal de clientes de INCUSEG.'])

{{-- La URL del login se cambia en .env → INCUSEG_PORTAL_URL --}}
@section('content')

<section class="page-hero page-hero-sm" style="--bg:url('{{ incuseg_photo('portal', 'hero-bg.svg') }}')">
    <div class="container">
        <p class="eyebrow">Acceso seguro</p>
        <h1>Portal de clientes.</h1>
        <p class="lead">Consulte el estado de sus servicios, reportes y novedades de su operación.</p>
    </div>
</section>

<section class="section section-light">
    <div class="container portal">
        <div class="portal-card reveal">
            <span class="detail-icon"><x-icon name="lock" /></span>
            <h2>Ingresar al portal</h2>
            <p>Use las credenciales entregadas por INCUSEG. Si no tiene acceso, solicítelo a su ejecutivo de cuenta.</p>
            <a class="btn btn-gold" href="{{ config('incuseg.portal_url') }}">Iniciar sesión <x-icon name="arrow" size="sm" /></a>
            <p class="muted">¿Problemas para ingresar? Escríbanos a <a href="mailto:{{ config('incuseg.contact.email') }}">{{ config('incuseg.contact.email') }}</a></p>
        </div>
    </div>
</section>

@endsection

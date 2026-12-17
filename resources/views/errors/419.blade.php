@extends('layouts.app', ['title' => 'Sesión expirada'])

@section('content')
<section class="page-hero page-hero-sm" style="--bg:url('{{ incuseg_asset('img/hero-bg.svg') }}')">
    <div class="container">
        <p class="eyebrow">Error 419</p>
        <h1>La sesión expiró.</h1>
        <p class="lead">Recargue la página e intente de nuevo.</p>
        <div class="actions"><a class="btn btn-gold" href="{{ route('contacto') }}">Volver a contacto <x-icon name="arrow" size="sm" /></a></div>
    </div>
</section>
@endsection

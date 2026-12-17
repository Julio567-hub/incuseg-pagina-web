@extends('layouts.app', ['title' => 'Demasiados intentos'])

@section('content')
<section class="page-hero page-hero-sm" style="--bg:url('{{ incuseg_asset('img/hero-bg.svg') }}')">
    <div class="container">
        <p class="eyebrow">Error 429</p>
        <h1>Demasiados envíos.</h1>
        <p class="lead">Espere un minuto e intente de nuevo.</p>
        <div class="actions"><a class="btn btn-gold" href="{{ route('contacto') }}">Volver a contacto <x-icon name="arrow" size="sm" /></a></div>
    </div>
</section>
@endsection

@extends('layouts.app', ['title' => 'Página no encontrada'])

@section('content')
<section class="page-hero page-hero-sm" style="--bg:url('{{ incuseg_asset('img/hero-bg.svg') }}')">
    <div class="container">
        <p class="eyebrow">Error 404</p>
        <h1>Esta página no existe.</h1>
        <p class="lead">Es posible que el enlace haya cambiado.</p>
        <div class="actions"><a class="btn btn-gold" href="{{ route('home') }}">Volver al inicio <x-icon name="arrow" size="sm" /></a></div>
    </div>
</section>
@endsection

@php
    $siteName = config('incuseg.site_name');
    $fullTitle = isset($title) && $title ? $title.' | '.$siteName : $siteName.' | '.config('incuseg.tagline');
    $desc = $description ?? 'Soluciones integrales de seguridad, tecnología e inteligencia para proteger personas, empresas y operaciones logísticas en Ecuador.';
@endphp
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $desc }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta name="theme-color" content="#0a0a0a">
    <link rel="icon" href="{{ incuseg_asset('img/logo-mark.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ incuseg_asset('css/styles.css') }}">
    @stack('head')
</head>
<body class="{{ $bodyClass ?? '' }}">

    @include('partials.header')

    <main id="contenido">
        @yield('content')
    </main>

    @include('partials.footer')

    @if ($wa = incuseg_whatsapp())
        <a class="wa-float" href="{{ $wa }}" target="_blank" rel="noopener" aria-label="Escríbanos por WhatsApp"><x-icon name="whatsapp" /></a>
    @endif

    <script src="{{ incuseg_asset('js/main.js') }}" defer></script>
    @stack('scripts')
</body>
</html>

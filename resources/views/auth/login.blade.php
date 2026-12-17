<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Portal de clientes | INCUSEG</title>
    <link rel="icon" href="{{ incuseg_asset('img/logo-mark.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ incuseg_asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ incuseg_asset('css/portal.css') }}">
</head>
<body class="auth-page" style="--bg:url('{{ incuseg_photo('portal', 'hero-bg.svg') }}')">
    <main class="auth-wrap">
        <a class="brand auth-brand" href="{{ route('home') }}">
            <img src="{{ incuseg_asset('img/logo-mark.svg') }}" alt="" width="40" height="44">
            <span class="brand-text"><strong>INCUSEG</strong><small>{{ config('incuseg.tagline') }}</small></span>
        </a>

        <div class="auth-card">
            <p class="eyebrow">Acceso seguro</p>
            <h1>Portal de clientes</h1>
            <p class="muted">Consulte sus operaciones, estados y reportes.</p>

            @if (session('status'))
                <div class="alert alert-ok"><x-icon name="check" /> {{ session('status') }}</div>
            @endif

            <form method="post" action="{{ route('login.attempt') }}" novalidate>
                @csrf
                <label class="field">
                    <span>Correo</span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                    @error('email')<small class="err">{{ $message }}</small>@enderror
                </label>
                <label class="field">
                    <span>Contraseña</span>
                    <input type="password" name="password" required autocomplete="current-password">
                    @error('password')<small class="err">{{ $message }}</small>@enderror
                </label>
                <label class="check">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))> Mantener sesión iniciada
                </label>
                <button class="btn btn-gold btn-block" type="submit">Ingresar <x-icon name="arrow" size="sm" /></button>
            </form>

            <p class="muted small">¿No tiene acceso u olvidó su contraseña? Escríbanos a
                <a href="mailto:{{ config('incuseg.contact.email') }}">{{ config('incuseg.contact.email') }}</a>.</p>
        </div>

        <a class="auth-back" href="{{ route('home') }}">← Volver al sitio</a>
    </main>
</body>
</html>

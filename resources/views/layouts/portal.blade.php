@php($user = auth()->user())
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title ?? 'Panel' }} | INCUSEG</title>
    <link rel="icon" href="{{ incuseg_asset('img/logo-mark.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ incuseg_asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ incuseg_asset('css/portal.css') }}">
</head>
<body class="app">
    <aside class="side" id="side">
        <a class="brand" href="{{ $user->homeRoute() }}">
            <img src="{{ incuseg_asset('img/logo-mark.svg') }}" alt="" width="34" height="38">
            <span class="brand-text"><strong>INCUSEG</strong><small>{{ $user->isAdmin() ? 'Administración' : 'Portal de clientes' }}</small></span>
        </a>

        <nav class="side-nav">
            @if ($user->isAdmin())
                <a @class(['is-active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}"><x-icon name="radar" /> Resumen</a>
                <a @class(['is-active' => request()->routeIs('admin.operations.*')]) href="{{ route('admin.operations.index') }}"><x-icon name="truck" /> Operaciones</a>
                <a @class(['is-active' => request()->routeIs('admin.clients.*')]) href="{{ route('admin.clients.index') }}"><x-icon name="building" /> Clientes</a>
                <a @class(['is-active' => request()->routeIs('admin.messages.*')]) href="{{ route('admin.messages.index') }}"><x-icon name="mail" /> Mensajes web</a>
            @else
                <a @class(['is-active' => request()->routeIs('portal.dashboard')]) href="{{ route('portal.dashboard') }}"><x-icon name="radar" /> Resumen</a>
                <a @class(['is-active' => request()->routeIs('portal.operations*')]) href="{{ route('portal.operations') }}"><x-icon name="truck" /> Mis operaciones</a>
            @endif
            <a @class(['is-active' => request()->routeIs('portal.profile')]) href="{{ route('portal.profile') }}"><x-icon name="user" /> Mi perfil</a>
        </nav>

        <div class="side-foot">
            <div class="who">
                <strong>{{ $user->name }}</strong>
                <span>{{ $user->empresa ?: $user->email }}</span>
            </div>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline btn-sm btn-block" type="submit">Cerrar sesión</button>
            </form>
            <a class="side-site" href="{{ route('home') }}">← Ir al sitio web</a>
        </div>
    </aside>

    <div class="app-main">
        <header class="topbar">
            <button class="side-toggle" type="button" aria-controls="side" aria-expanded="false" aria-label="Menú"><x-icon name="menu" /></button>
            <div>
                @isset($crumb)<p class="crumb">{{ $crumb }}</p>@endisset
                <h1>{{ $title ?? 'Panel' }}</h1>
            </div>
            <div class="topbar-actions">@yield('actions')</div>
        </header>

        <div class="app-content">
            @include('partials.flash')
            @yield('content')
        </div>
    </div>

    <script>
        // Menú lateral en celular
        (() => {
            const btn = document.querySelector('.side-toggle'), side = document.getElementById('side');
            btn?.addEventListener('click', () => {
                const open = side.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', String(open));
            });
            // Confirmación para formularios destructivos: <form data-confirm="¿Seguro?">
            document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {
                if (!confirm(f.dataset.confirm)) e.preventDefault();
            }));
        })();
    </script>
</body>
</html>

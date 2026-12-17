<header class="site-header" id="top">
    <div class="container nav">
        <a class="brand" href="{{ route('home') }}" aria-label="INCUSEG — Inicio">
            <img src="{{ incuseg_asset('img/logo-mark.svg') }}" alt="" width="40" height="44">
            <span class="brand-text">
                <strong>INCUSEG</strong>
                <small>{{ config('incuseg.tagline') }}</small>
            </span>
        </a>

        <nav class="menu" id="menu" aria-label="Principal">
            <a @class(['menu-link', 'is-active' => request()->routeIs('home')]) href="{{ route('home') }}">Inicio</a>

            <div class="menu-drop">
                <button @class(['menu-link', 'is-active' => request()->routeIs('servicio')]) type="button" aria-expanded="false">
                    Soluciones <x-icon name="chevron" size="sm" />
                </button>
                <div class="drop-panel">
                    @foreach (config('incuseg.services') as $slug => $item)
                        <a href="{{ route('servicio', $slug) }}">
                            <span>{{ $item['category'] }}</span>
                            {{ $item['title'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <a @class(['menu-link', 'is-active' => request()->routeIs('nosotros')]) href="{{ route('nosotros') }}">Nosotros</a>
            <a @class(['menu-link', 'is-active' => request()->routeIs('tecnologia')]) href="{{ route('tecnologia') }}">Tecnología</a>
            <a @class(['menu-link', 'is-active' => request()->routeIs('contacto')]) href="{{ route('contacto') }}">Contacto</a>

            <div class="menu-cta">
                @auth
                    <a class="btn btn-outline btn-sm" href="{{ auth()->user()->homeRoute() }}">Mi panel <x-icon name="user" size="sm" /></a>
                @else
                    <a class="btn btn-outline btn-sm" href="{{ route('login') }}">Portal clientes <x-icon name="lock" size="sm" /></a>
                @endauth
                <a class="btn btn-gold btn-sm" href="{{ route('contacto') }}">Solicitar asesoría</a>
            </div>
        </nav>

        <button class="menu-toggle" type="button" aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
            <x-icon name="menu" />
        </button>
    </div>
</header>

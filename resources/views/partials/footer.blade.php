@php($c = config('incuseg.contact'))

<section class="cta-band">
    <div class="container cta-inner reveal">
        <div>
            <p class="eyebrow">Hablemos de su operación</p>
            <h2>¿Qué necesita proteger?</h2>
            <p>Cuéntenos su requerimiento y diseñamos una solución a la medida de sus riesgos.</p>
        </div>
        <a class="btn btn-gold" href="{{ route('contacto') }}">Solicitar asesoría <x-icon name="arrow" size="sm" /></a>
    </div>
</section>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ incuseg_asset('img/logo-mark.svg') }}" alt="" width="40" height="44">
                <span class="brand-text"><strong>INCUSEG</strong><small>{{ config('incuseg.tagline') }}</small></span>
            </a>
            <p class="footer-claim">Información para decidir.<br>Tecnología para controlar.<br>Seguridad para proteger.</p>
        </div>

        <div>
            <h3>Soluciones</h3>
            @foreach (config('incuseg.services') as $slug => $item)
                <a href="{{ route('servicio', $slug) }}">{{ $item['title'] }}</a>
            @endforeach
        </div>

        <div>
            <h3>Empresa</h3>
            <a href="{{ route('nosotros') }}">Nosotros</a>
            <a href="{{ route('tecnologia') }}">Tecnología</a>
            <a href="{{ route('login') }}">Portal de clientes</a>
            <a href="{{ route('contacto') }}">Contacto</a>
        </div>

        <div>
            <h3>Contacto</h3>
            <a href="mailto:{{ $c['email'] }}"><x-icon name="mail" size="sm" /> {{ $c['email'] }}</a>
            @if ($c['phone'])
                <a href="tel:{{ preg_replace('/[^\d+]/', '', $c['phone']) }}"><x-icon name="phone" size="sm" /> {{ $c['phone'] }}</a>
            @endif
            <span><x-icon name="pin" size="sm" /> {{ $c['address'] ?: $c['city'] }}</span>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© {{ date('Y') }} {{ config('incuseg.legal_name') }}. Todos los derechos reservados.</span>
        <a href="#top">Volver arriba ↑</a>
    </div>
</footer>

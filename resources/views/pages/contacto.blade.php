@extends('layouts.app', ['title' => 'Contacto', 'description' => 'Solicite asesoría en seguridad, tecnología e inteligencia para su operación.'])

@php($c = config('incuseg.contact'))
@php($current = old('servicio', $selected))

@section('content')

<section class="page-hero page-hero-sm" style="--bg:url('{{ incuseg_photo('contacto', 'hero-bg.svg') }}')">
    <div class="container">
        <p class="eyebrow">Hablemos de su operación</p>
        <h1>¿Qué necesita proteger?</h1>
        <p class="lead">Cuéntenos su requerimiento y nuestro equipo le contactará para orientarle.</p>
    </div>
</section>

<section class="section section-light">
    <div class="container contact-grid">
        <aside class="contact-info reveal">
            <h2>Conversemos.</h2>
            <p>Atendemos empresas de logística, comercio exterior, industria y servicios en todo Ecuador.</p>
            <ul>
                <li><x-icon name="mail" /><a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></li>
                @if ($c['phone'])
                    <li><x-icon name="phone" /><a href="tel:{{ preg_replace('/[^\d+]/', '', $c['phone']) }}">{{ $c['phone'] }}</a></li>
                @endif
                @if ($wa = incuseg_whatsapp())
                    <li><x-icon name="whatsapp" /><a href="{{ $wa }}" target="_blank" rel="noopener">Escríbanos por WhatsApp</a></li>
                @endif
                <li><x-icon name="pin" /><span>{{ $c['address'] ?: $c['city'] }}</span></li>
                <li><x-icon name="clock" /><span>Central de operaciones 24/7</span></li>
            </ul>
        </aside>

        <div class="form-card reveal">
            @if (session('sent'))
                <div class="alert alert-ok"><x-icon name="check" /> Gracias. Recibimos su mensaje y le contactaremos pronto.</div>
            @endif

            <h2>Solicitar asesoría</h2>
            <form method="post" action="{{ route('contacto.store') }}" novalidate>
                @csrf
                <div class="hp" aria-hidden="true"><label>Web <input name="website" tabindex="-1" autocomplete="off"></label></div>

                <div class="form-row">
                    <label class="field">
                        <span>Nombre *</span>
                        <input name="nombre" value="{{ old('nombre') }}" required maxlength="120" autocomplete="name">
                        @error('nombre')<small class="err">{{ $message }}</small>@enderror
                    </label>
                    <label class="field">
                        <span>Empresa</span>
                        <input name="empresa" value="{{ old('empresa') }}" maxlength="150" autocomplete="organization">
                        @error('empresa')<small class="err">{{ $message }}</small>@enderror
                    </label>
                </div>
                <div class="form-row">
                    <label class="field">
                        <span>Email *</span>
                        <input type="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email">
                        @error('email')<small class="err">{{ $message }}</small>@enderror
                    </label>
                    <label class="field">
                        <span>Teléfono</span>
                        <input type="tel" name="telefono" value="{{ old('telefono') }}" maxlength="20" autocomplete="tel">
                        @error('telefono')<small class="err">{{ $message }}</small>@enderror
                    </label>
                </div>
                <label class="field">
                    <span>Servicio de interés</span>
                    <select name="servicio">
                        <option value="">Seleccione…</option>
                        @foreach (config('incuseg.services') as $slug => $s)
                            <option value="{{ $slug }}" @selected($current === $slug)>{{ $s['title'] }}</option>
                        @endforeach
                        <option value="otro" @selected($current === 'otro')>Otro</option>
                    </select>
                    @error('servicio')<small class="err">{{ $message }}</small>@enderror
                </label>
                <label class="field">
                    <span>Mensaje *</span>
                    <textarea name="mensaje" rows="5" required maxlength="3000">{{ old('mensaje') }}</textarea>
                    @error('mensaje')<small class="err">{{ $message }}</small>@enderror
                </label>
                <button class="btn btn-gold" type="submit">Enviar solicitud <x-icon name="arrow" size="sm" /></button>
            </form>
        </div>
    </div>
</section>

@endsection

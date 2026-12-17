@extends('layouts.portal', ['title' => 'Mi perfil'])

@section('content')
<div class="grid-2">
    <section class="panel">
        <div class="panel-head"><h2>Datos de la cuenta</h2></div>
        <dl class="dl">
            <dt>Nombre</dt><dd>{{ $user->name }}</dd>
            <dt>Empresa</dt><dd>{{ $user->empresa ?: '—' }}</dd>
            <dt>RUC / Cédula</dt><dd>{{ $user->ruc ?: '—' }}</dd>
            <dt>Correo</dt><dd>{{ $user->email }}</dd>
            <dt>Teléfono</dt><dd>{{ $user->telefono ?: '—' }}</dd>
            <dt>Rol</dt><dd>{{ $user->role->label() }}</dd>
        </dl>
        @unless ($user->isAdmin())
            <p class="muted small">Para cambiar estos datos, escríbanos a {{ config('incuseg.contact.email') }}.</p>
        @endunless
    </section>

    <section class="panel">
        <div class="panel-head"><h2>Cambiar contraseña</h2></div>
        <form method="post" action="{{ route('portal.profile.password') }}">
            @csrf @method('PUT')
            <label class="field"><span>Contraseña actual</span>
                <input type="password" name="current_password" required autocomplete="current-password">
                @error('current_password')<small class="err">{{ $message }}</small>@enderror
            </label>
            <label class="field"><span>Nueva contraseña</span>
                <input type="password" name="password" required autocomplete="new-password">
                @error('password')<small class="err">{{ $message }}</small>@enderror
            </label>
            <label class="field"><span>Repetir nueva contraseña</span>
                <input type="password" name="password_confirmation" required autocomplete="new-password">
            </label>
            <p class="muted small">Mínimo 8 caracteres, con letras y números.</p>
            <button class="btn btn-gold btn-sm" type="submit">Actualizar contraseña</button>
        </form>
    </section>
</div>
@endsection

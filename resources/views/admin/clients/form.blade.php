@php($editing = $client->exists)
@extends('layouts.portal', ['title' => $editing ? ($client->empresa ?: $client->name) : 'Nuevo cliente', 'crumb' => 'Clientes'])

@section('actions')
    @if ($editing)
        <a class="btn btn-gold btn-sm" href="{{ route('admin.operations.create', ['cliente' => $client->id]) }}">+ Operación para este cliente</a>
    @endif
    <a class="btn btn-outline btn-sm" href="{{ route('admin.clients.index') }}">← Clientes</a>
@endsection

@section('content')
<div class="grid-2">
    <section class="panel">
        <div class="panel-head"><h2>Datos del cliente</h2></div>
        <form method="post" action="{{ $editing ? route('admin.clients.update', $client) : route('admin.clients.store') }}">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="form-row">
                <label class="field"><span>Empresa *</span>
                    <input name="empresa" value="{{ old('empresa', $client->empresa) }}" required maxlength="150">
                    @error('empresa')<small class="err">{{ $message }}</small>@enderror
                </label>
                <label class="field"><span>RUC / Cédula</span>
                    <input name="ruc" value="{{ old('ruc', $client->ruc) }}" inputmode="numeric" maxlength="13">
                    @error('ruc')<small class="err">{{ $message }}</small>@enderror
                </label>
            </div>
            <div class="form-row">
                <label class="field"><span>Nombre del contacto *</span>
                    <input name="name" value="{{ old('name', $client->name) }}" required maxlength="120">
                    @error('name')<small class="err">{{ $message }}</small>@enderror
                </label>
                <label class="field"><span>Teléfono</span>
                    <input name="telefono" value="{{ old('telefono', $client->telefono) }}" maxlength="20">
                    @error('telefono')<small class="err">{{ $message }}</small>@enderror
                </label>
            </div>
            <label class="field"><span>Correo (usuario de acceso) *</span>
                <input type="email" name="email" value="{{ old('email', $client->email) }}" required maxlength="150" autocomplete="off">
                @error('email')<small class="err">{{ $message }}</small>@enderror
            </label>
            <div class="form-row">
                <label class="field"><span>{{ $editing ? 'Nueva contraseña (dejar vacío = no cambiar)' : 'Contraseña *' }}</span>
                    <input type="password" name="password" autocomplete="new-password" {{ $editing ? '' : 'required' }}>
                    @error('password')<small class="err">{{ $message }}</small>@enderror
                </label>
                <label class="field"><span>Repetir contraseña</span>
                    <input type="password" name="password_confirmation" autocomplete="new-password">
                </label>
            </div>
            <label class="check">
                <input type="hidden" name="activo" value="0">
                <input type="checkbox" name="activo" value="1" @checked(old('activo', $client->activo))> Acceso activo al portal
            </label>
            <button class="btn btn-gold btn-sm" type="submit">{{ $editing ? 'Guardar cambios' : 'Crear cliente' }}</button>
        </form>
    </section>

    @if ($editing)
        <section class="panel">
            <div class="panel-head"><h2>Últimas operaciones</h2><a href="{{ route('admin.operations.index', ['cliente' => $client->id]) }}">Ver todas →</a></div>
            @forelse ($operations as $op)
                <a class="op-row" href="{{ route('admin.operations.edit', $op) }}">
                    <div><strong>{{ $op->referencia }}</strong><span>{{ $op->servicio_titulo }}</span></div>
                    <div class="op-meta"><x-status :status="$op->estado" /><small>{{ $op->programada_at?->format('d/m/Y') ?? 'Sin fecha' }}</small></div>
                </a>
            @empty
                <p class="empty">Este cliente aún no tiene operaciones.</p>
            @endforelse
            <p class="muted small">Último ingreso: {{ $client->last_login_at?->format('d/m/Y H:i') ?? 'nunca' }}</p>
        </section>
    @endif
</div>
@endsection

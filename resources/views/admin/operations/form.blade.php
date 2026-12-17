@php($editing = $operation->exists)
@extends('layouts.portal', ['title' => $editing ? $operation->referencia : 'Nueva operación', 'crumb' => 'Operaciones'])

@section('actions')
    @if ($editing)
        <a class="btn btn-outline btn-sm" href="{{ route('portal.operations.show', $operation) }}">Ver como cliente</a>
    @endif
    <a class="btn btn-outline btn-sm" href="{{ route('admin.operations.index') }}">← Operaciones</a>
@endsection

@section('content')
<div class="grid-2">
    <section class="panel">
        <div class="panel-head"><h2>Datos de la operación</h2>@if ($editing)<x-status :status="$operation->estado" />@endif</div>

        @if ($clients->isEmpty())
            <p class="empty">Primero <a href="{{ route('admin.clients.create') }}">cree un cliente</a>.</p>
        @else
        <form method="post" action="{{ $editing ? route('admin.operations.update', $operation) : route('admin.operations.store') }}">
            @csrf
            @if ($editing) @method('PUT') @endif

            <label class="field"><span>Cliente *</span>
                <select name="user_id" required>
                    <option value="">Seleccione…</option>
                    @foreach ($clients as $c)
                        <option value="{{ $c->id }}" @selected((string) old('user_id', $operation->user_id) === (string) $c->id)>{{ $c->empresa ?: $c->name }}</option>
                    @endforeach
                </select>
                @error('user_id')<small class="err">{{ $message }}</small>@enderror
            </label>
            <div class="form-row">
                <label class="field"><span>Servicio *</span>
                    <select name="servicio" required>
                        @foreach (config('incuseg.services') as $slug => $s)
                            <option value="{{ $slug }}" @selected(old('servicio', $operation->servicio) === $slug)>{{ $s['title'] }}</option>
                        @endforeach
                    </select>
                    @error('servicio')<small class="err">{{ $message }}</small>@enderror
                </label>
                <label class="field"><span>Estado *</span>
                    <select name="estado" required>
                        @foreach (\App\Enums\OperationStatus::cases() as $st)
                            <option value="{{ $st->value }}" @selected(old('estado', $operation->estado?->value) === $st->value)>{{ $st->label() }}</option>
                        @endforeach
                    </select>
                    @error('estado')<small class="err">{{ $message }}</small>@enderror
                </label>
            </div>
            <div class="form-row">
                <label class="field"><span>Referencia * <small>(contenedor, booking, placa)</small></span>
                    <input name="referencia" value="{{ old('referencia', $operation->referencia) }}" required maxlength="100">
                    @error('referencia')<small class="err">{{ $message }}</small>@enderror
                </label>
                <label class="field"><span>Fecha y hora programada</span>
                    <input type="datetime-local" name="programada_at" value="{{ old('programada_at', $operation->programada_at?->format('Y-m-d\TH:i')) }}">
                    @error('programada_at')<small class="err">{{ $message }}</small>@enderror
                </label>
            </div>
            <div class="form-row">
                <label class="field"><span>Origen</span>
                    <input name="origen" value="{{ old('origen', $operation->origen) }}" maxlength="150">
                </label>
                <label class="field"><span>Destino</span>
                    <input name="destino" value="{{ old('destino', $operation->destino) }}" maxlength="150">
                </label>
            </div>
            <label class="field"><span>Observaciones <small>(el cliente las ve)</small></span>
                <textarea name="observaciones" rows="4" maxlength="5000">{{ old('observaciones', $operation->observaciones) }}</textarea>
                @error('observaciones')<small class="err">{{ $message }}</small>@enderror
            </label>
            <button class="btn btn-gold btn-sm" type="submit">{{ $editing ? 'Guardar cambios' : 'Registrar operación' }}</button>
        </form>
        @endif

        @if ($editing)
            <form class="danger-zone" method="post" action="{{ route('admin.operations.destroy', $operation) }}" data-confirm="¿Eliminar esta operación y todos sus documentos? No se puede deshacer.">
                @csrf @method('DELETE')
                <button class="btn-link-danger" type="submit">Eliminar operación</button>
            </form>
        @endif
    </section>

    <section class="panel">
        <div class="panel-head"><h2>Documentos y reportes</h2></div>
        @if ($editing)
            <form class="upload" method="post" action="{{ route('admin.operations.upload', $operation) }}" enctype="multipart/form-data">
                @csrf
                <input type="file" name="archivo" required accept=".pdf,.jpg,.jpeg,.png,.webp,.xlsx,.xls,.docx,.doc">
                <button class="btn btn-gold btn-sm" type="submit">Subir</button>
                @error('archivo')<small class="err">{{ $message }}</small>@enderror
                <small class="muted">PDF, imagen, Excel o Word · máx. 10 MB. El cliente podrá descargarlo.</small>
            </form>

            @forelse ($operation->documents as $doc)
                <div class="doc-row">
                    <x-icon name="file" />
                    <div>
                        <a class="strong" href="{{ route('portal.documents.download', $doc) }}">{{ $doc->nombre }}</a>
                        <span>{{ $doc->size_human }} · {{ $doc->created_at->format('d/m/Y H:i') }}{{ $doc->uploader ? ' · '.$doc->uploader->name : '' }}</span>
                    </div>
                    <form method="post" action="{{ route('admin.documents.destroy', $doc) }}" data-confirm="¿Eliminar {{ $doc->nombre }}?">
                        @csrf @method('DELETE')
                        <button class="btn-link-danger" type="submit">Eliminar</button>
                    </form>
                </div>
            @empty
                <p class="empty">Sin documentos todavía.</p>
            @endforelse
        @else
            <p class="empty">Guarde la operación para poder adjuntar documentos.</p>
        @endif
    </section>
</div>
@endsection

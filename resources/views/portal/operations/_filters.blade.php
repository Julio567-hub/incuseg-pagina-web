{{-- Filtros GET reutilizables. Recibe $action, $filters y opcional $clients --}}
<form class="filters" method="get" action="{{ $action }}">
    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar referencia, origen o destino…">
    <select name="estado">
        <option value="">Todos los estados</option>
        @foreach (\App\Enums\OperationStatus::cases() as $st)
            <option value="{{ $st->value }}" @selected(($filters['estado'] ?? '') === $st->value)>{{ $st->label() }}</option>
        @endforeach
    </select>
    @isset($clients)
        <select name="cliente">
            <option value="">Todos los clientes</option>
            @foreach ($clients as $c)
                <option value="{{ $c->id }}" @selected((string) ($filters['cliente'] ?? '') === (string) $c->id)>{{ $c->empresa ?: $c->name }}</option>
            @endforeach
        </select>
    @endisset
    <button class="btn btn-gold btn-sm" type="submit">Filtrar</button>
    @if (array_filter($filters))
        <a class="link-muted" href="{{ $action }}">Limpiar</a>
    @endif
</form>

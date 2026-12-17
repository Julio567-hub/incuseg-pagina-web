{{-- Grilla de tarjetas con ícono. Recibe $items = [[icono, título, texto], ...] --}}
<div class="detail-grid">
    @foreach ($items as [$ic, $t, $txt])
        <article class="detail reveal">
            <span class="detail-icon"><x-icon :name="$ic" /></span>
            <h3>{{ $t }}</h3>
            <p>{{ $txt }}</p>
        </article>
    @endforeach
</div>

<section class="stats">
    <div class="container stats-grid">
        @foreach (config('incuseg.stats') as $st)
            @continue(! $st['show'])
            <div class="stat reveal">
                <span class="stat-icon"><x-icon :name="$st['icon']" /></span>
                <strong data-count="{{ $st['value'] }}">{{ $st['value'] }}</strong>
                <h3>{{ $st['label'] }}</h3>
                @if (! empty($withText))
                    <p>{{ $st['text'] }}</p>
                @endif
            </div>
        @endforeach
    </div>
</section>

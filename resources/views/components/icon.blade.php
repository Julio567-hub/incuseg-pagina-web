@props(['name', 'size' => null])
{{-- Uso: <x-icon name="arrow" size="sm" />  (íconos en config/icons.php) --}}
<svg {{ $attributes->merge(['class' => 'icon'.($size === 'sm' ? ' icon-sm' : '')]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! config('icons.'.$name, config('icons.shield')) !!}</svg>

@props(['status'])
{{-- <x-status :status="$operation->estado" /> --}}
<span class="badge badge-{{ $status->color() }}">{{ $status->label() }}</span>

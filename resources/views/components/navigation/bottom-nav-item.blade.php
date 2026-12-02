{{-- Item tab navigasi bawah. href diisi untuk link, biarkan kosong untuk tombol. --}}
@props(['href' => null, 'active' => false, 'icon'])

@php
    $base =
        'flex flex-col items-center gap-1 py-2.5 text-[11px] focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-orange';
@endphp

@if ($href)
    <a href="{{ $href }}" @if ($active) aria-current="page" @endif
        {{ $attributes->merge(['class' => $base . ' font-semibold ' . ($active ? 'text-brand-orange-700' : 'text-stone-400')]) }}>
        <x-ui.fa :name="$icon" class="size-6" />
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $base . ' font-medium']) }}>
        <x-ui.fa :name="$icon" class="size-6" />
        {{ $slot }}
    </button>
@endif

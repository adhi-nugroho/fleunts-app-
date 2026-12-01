{{-- Input + error inline; tipe dinamis, value lama otomatis dari old() --}}
@props([
    'name',
    'type' => 'text',
    'value' => null,
])

@php
    $error = $errors->first($name);
    $border = $error
        ? 'border-red-300 focus:border-red-500 focus:ring-red-500'
        : 'border-stone-200 focus:border-brand-orange focus:ring-brand-orange';
@endphp

<div>
    <div class="relative">
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
            @if ($error) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
            {{ $attributes->merge(['class' => "block w-full rounded-xl {$border} px-4 py-2.5 shadow-sm"]) }}>
        {{ $trailing ?? '' }}
    </div>

    @if ($error)
        <p id="{{ $name }}-error" class="mt-1.5 text-xs font-medium text-red-600">{{ $error }}</p>
    @endif
</div>

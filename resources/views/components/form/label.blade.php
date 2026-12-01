{{-- Label form; class bisa di-overwrite lewat atribut class --}}
@props(['for' => null])

<label @if ($for) for="{{ $for }}" @endif
    {{ $attributes->merge(['class' => 'block text-sm font-semibold text-stone-900']) }}>{{ $slot }}</label>

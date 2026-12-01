{{-- Style dasar ada di .ui-button (app.css). Caller cukup kirim delta:
     width, padding, background, text color, ukuran teks, dll. --}}
@props(['type' => 'button'])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'ui-button']) }}>{{ $slot }}</button>

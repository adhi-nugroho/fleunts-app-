{{-- href ada: render <a>. Tanpa href: render <button>. Style dasar ada di .ui-button-link
     (app.css), caller boleh kirim delta class karena utility menang atas @layer components. --}}
@props(['href' => null])

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'ui-button-link']) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => 'ui-button-link']) }}>{{ $slot }}</button>
@endif

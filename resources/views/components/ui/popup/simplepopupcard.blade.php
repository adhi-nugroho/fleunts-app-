{{-- Panel melayang nempel ke tombol pemicu. `show` = nama state Alpine milik induk. --}}
@props(['show', 'label'])

<div x-show="{{ $show }}" x-transition.origin.bottom.left @click.outside="{{ $show }} = false"
    @keydown.escape.window="{{ $show }} = false"
    {{ $attributes->merge(['class' => 'absolute bottom-8 left-full z-40 ml-2 w-56 overflow-hidden rounded-xl bg-brand-milk shadow-2xl']) }}
    role="menu" aria-label="{{ $label }}" x-cloak>
    {{ $slot }}
</div>

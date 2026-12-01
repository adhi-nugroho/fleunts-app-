@props(['action', 'value' => '', 'placeholder' => 'Cari'])

<form method="GET" action="{{ $action }}" {{ $attributes->merge(['class' => 'relative']) }} role="search">
    {{ $slot }}
    <input type="search" name="q" value="{{ $value }}" placeholder="{{ $placeholder }}"
        aria-label="{{ $placeholder }}"
        class="w-full rounded-xl border border-stone-300 bg-white py-2.5 pl-4 pr-11 text-sm focus:border-blue-800 focus:outline-none focus:ring-1 focus:ring-blue-800">
    <button type="submit" aria-label="Cari"
        class="absolute right-0.5 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-lg text-stone-400 hover:text-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800">
        <x-ui.fa name="magnifying-glass" class="size-5" />
    </button>
</form>

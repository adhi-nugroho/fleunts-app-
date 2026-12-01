@php
$items = [
    ['label' => 'Beranda', 'href' => route('index'), 'active' => true, 'icon' => 'house'],
    ['label' => 'Kursus Saya', 'href' => null, 'active' => false, 'icon' => 'book-open'],
    ['label' => 'Jadwal Live', 'href' => null, 'active' => false, 'icon' => 'calendar-days'],
    ['label' => 'Sertifikat', 'href' => null, 'active' => false, 'icon' => 'award'],
];
@endphp

<nav class="flex-1 space-y-1 px-3 py-4" aria-label="{{ $label ?? 'Navigasi utama' }}">
    @foreach ($items as $item)
        @if ($item['href'])
            <a href="{{ $item['href'] }}" @if ($item['active']) aria-current="page" @endif class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ $item['active'] ? 'bg-emerald-500/15 text-emerald-300' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }} focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-400">
                <x-fa :name="$item['icon']" class="size-5 shrink-0" />
                {{ $item['label'] }}
            </a>
        @else
            <span class="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-stone-500" title="Segera hadir">
                <x-fa :name="$item['icon']" class="size-5 shrink-0" />
                {{ $item['label'] }}
                <span class="ml-auto rounded-full bg-stone-800 px-2 py-0.5 text-[11px] font-semibold text-stone-400">Segera</span>
            </span>
        @endif
    @endforeach
</nav>

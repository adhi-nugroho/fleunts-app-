@php
$items = [
    ['label' => 'Beranda', 'href' => route('index'), 'route' => 'index', 'icon' => 'house'],
    ['label' => 'Forum', 'href' => route('forum.index'), 'route' => 'forum.*', 'icon' => 'comments'],
    ['label' => 'Kursus Saya', 'href' => route('courses.index'), 'route' => 'courses.*', 'icon' => 'book-open'],
    ['label' => 'Jadwal Live', 'href' => route('schedules.index'), 'route' => 'schedules.*', 'icon' => 'calendar-days'],
];
@endphp

<nav class="flex-1 space-y-1 px-3 py-4" aria-label="{{ $label ?? 'Navigasi utama' }}">
    @foreach ($items as $item)
        @php($active = $item['route'] && request()->routeIs($item['route']))
        @if ($item['href'])
            <a wire:navigate href="{{ $item['href'] }}" @if ($active) aria-current="page" @endif
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm {{ $active ? 'bg-white/10 font-semibold text-white' : 'font-medium text-white/70 hover:bg-white/5 hover:text-white' }} focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800">
                <x-fa :name="$item['icon']" class="size-5 shrink-0" />
                {{ $item['label'] }}
            </a>
        @else
            <span
                class="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/50"
                title="Segera hadir">
                <x-fa :name="$item['icon']" class="size-5 shrink-0" />
                {{ $item['label'] }}
                <span
                    class="ml-auto rounded-full bg-white/10 px-2 py-0.5 text-[11px] font-semibold text-white/70">Segera</span>
            </span>
        @endif
    @endforeach
</nav>

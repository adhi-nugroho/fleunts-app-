@php
    $items = [
        ['label' => 'Beranda', 'href' => route('index'), 'route' => 'index', 'icon' => 'house'],
        ['label' => 'Connect', 'href' => route('forum.index'), 'route' => 'forum.*', 'icon' => 'comments'],
        ['label' => 'Kursus Saya', 'href' => route('courses.index'), 'route' => 'courses.*', 'icon' => 'book-open'],
        [
            'label' => 'Jadwal Live',
            'href' => route('schedules.index'),
            'route' => 'schedules.*',
            'icon' => 'calendar-days',
        ],
    ];
@endphp

<nav class="flex-1 space-y-1 px-3 py-4" aria-label="{{ $label ?? 'Navigasi utama' }}">
    @foreach ($items as $item)
        @php($active = $item['route'] && request()->routeIs($item['route']))
        @if ($item['href'])
            <a href="{{ $item['href'] }}" @if ($active) aria-current="page" @endif
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm {{ $active ? 'bg-brand-milk/20 font-semibold text-brand-orange' : 'font-medium text-brand-milk hover:bg-brand-milk/20 hover:text-brand-orange/70' }} focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                <x-ui.fa :name="$item['icon']" class="size-5 shrink-0" />
                {{ $item['label'] }}
            </a>
        @else
            <span
                class="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-brand-milk/5"
                title="Segera hadir">
                <x-ui.fa :name="$item['icon']" class="size-5 shrink-0" />
                {{ $item['label'] }}
                <span
                    class="ml-auto rounded-full bg-brand-milk px-2 py-0.5 text-[11px] font-semibold text-brand-milk">Segera</span>
            </span>
        @endif
    @endforeach
</nav>

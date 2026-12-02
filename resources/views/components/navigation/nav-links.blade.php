@props(['label' => null, 'tone' => 'sidebar'])

@php
    $groups = [
        [
            'items' => [
                ['label' => 'Beranda', 'href' => route('home.index'), 'route' => 'home.*', 'icon' => 'house'],
                ['label' => 'Connect', 'href' => route('forum.index'), 'route' => 'forum.*', 'icon' => 'comments'],
            ],
        ],
        [
            'label' => 'Learning',
            'items' => [
                [
                    'label' => 'Kursus Saya',
                    'href' => route('courses.index'),
                    'route' => 'courses.*',
                    'icon' => 'book-open',
                ],
                ['label' => 'Kelas', 'href' => route('kelas.index'), 'route' => 'kelas.*', 'icon' => 'academic-cap'],
                [
                    'label' => 'Learning Path',
                    'href' => route('learning-paths.index'),
                    'route' => 'learning-paths.*',
                    'icon' => 'map',
                ],
            ],
        ],
        [
            'label' => 'Catalog',
            'items' => [
                [
                    'label' => 'Event',
                    'href' => route('schedules.index'),
                    'route' => 'schedules.*',
                    'icon' => 'calendar-days',
                ],
            ],
        ],
    ];
@endphp

@php
    $isMenu = $tone === 'menu';
    $groupLabel = $isMenu ? 'text-stone-400' : 'text-brand-milk/40';
    $separator = $isMenu ? 'border-stone-200' : 'border-brand-milk/10';
    $active = $isMenu
        ? 'bg-brand-orange/10 font-semibold text-brand-orange-700 hover:bg-brand-orange/10 hover:text-brand-orange-700'
        : 'bg-brand-milk/20 font-bold text-brand-milk hover:bg-brand-milk/20 hover:text-brand-milk';
    $idle = $isMenu
        ? 'font-medium text-stone-400 hover:bg-stone-50 hover:text-stone-600'
        : 'font-medium text-brand-milk hover:bg-brand-milk/20 hover:text-brand-milk';
    $disabled = $isMenu ? 'text-stone-400' : 'text-brand-milk/40';
    $badge = $isMenu ? 'bg-stone-100 text-stone-500' : 'bg-brand-milk/10 text-brand-milk/70';
@endphp

<nav class="scrollbar-none min-h-0 flex-1 space-y-4 overflow-y-auto px-3 py-4"
    aria-label="{{ $label ?? 'Navigasi utama' }}">
    @foreach ($groups as $group)
        <div class="space-y-1 {{ $loop->first ? '' : 'border-t ' . $separator . ' pt-3' }}">
            @if (!empty($group['label']))
                <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider {{ $groupLabel }}">
                    {{ $group['label'] }}
                </p>
            @endif

            @foreach ($group['items'] as $item)
                @php($isActive = $item['route'] && request()->routeIs($item['route']))
                @if ($item['href'])
                    <x-ui.button.buttonlink :href="$item['href']" :aria-current="$isActive ? 'page' : null"
                        class="rounded-lg px-3 {{ $isActive ? $active : $idle }} focus-visible:outline-offset-2">
                        <x-ui.fa :name="$item['icon']" class="size-5 shrink-0" />
                        {{ $item['label'] }}
                    </x-ui.button.buttonlink>
                @else
                    <span
                        class="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ $disabled }}"
                        title="Segera hadir">
                        <x-ui.fa :name="$item['icon']" class="size-5 shrink-0" />
                        {{ $item['label'] }}
                        <span
                            class="ml-auto rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $badge }}">Segera</span>
                    </span>
                @endif
            @endforeach
        </div>
    @endforeach
</nav>

<header
    class="sticky top-0 z-20 -mx-5 border-b border-stone-200/70 bg-brand-milk/90 px-5 backdrop-blur sm:-mx-8 sm:px-8 lg:-mx-10 lg:px-10">
    <div class="flex h-16 items-center gap-3 px-5 sm:px-8 lg:px-10">
        <div class="min-w-0">
            <h1 class="truncate text-base font-bold sm:text-lg">{{ $title ?? 'Beranda' }}</h1>
            @if (!empty($subtitle))
                <p class="truncate text-xs text-stone-500">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
</header>

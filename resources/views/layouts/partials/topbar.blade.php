<header
    class="sticky top-0 z-20 -mx-5 border-b border-stone-200 bg-stone-100/90 px-5 backdrop-blur sm:-mx-8 sm:px-8 lg:-mx-10 lg:px-10">
    <div class="flex h-16 items-center gap-3 px-5 sm:px-8 lg:px-10">
        <div class="min-w-0">
            <h1 class="truncate text-base font-bold sm:text-lg">{{ $title ?? 'Beranda' }}</h1>
            <p class="hidden text-xs text-stone-500 sm:block">Lanjutkan progres belajarmu hari ini</p>
        </div>
        <div class="ml-auto flex items-center gap-2">
            <a href="{{ route('index') }}"
                class="hidden rounded-lg bg-stone-950 px-3.5 py-2 text-sm font-semibold text-white hover:bg-stone-800 sm:inline-block focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">Lanjut
                belajar</a>
        </div>
    </div>
</header>

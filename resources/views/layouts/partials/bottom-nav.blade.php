<nav class="fixed inset-x-0 bottom-0 z-30 border-t border-stone-200 bg-brand-milk pb-[env(safe-area-inset-bottom)] backdrop-blur lg:hidden"
    aria-label="Navigasi bawah">
    <div class="grid grid-cols-5 items-stretch">
        <a href="{{ route('index') }}" @if (request()->routeIs('index')) aria-current="page" @endif
            class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold {{ request()->routeIs('index') ? 'text-brand-orange-700' : 'text-stone-400' }} focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-orange">
            <x-ui.fa name="house" class="size-6" />
            Beranda
        </a>
        <a href="{{ route('forum.index') }}" @if (request()->routeIs('forum.*')) aria-current="page" @endif
            class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold {{ request()->routeIs('forum.*') ? 'text-brand-orange-700' : 'text-stone-400' }} focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-orange">
            <x-ui.fa name="comments" class="size-6" />
            Forum
        </a>
        <a href="{{ route('courses.index') }}" @if (request()->routeIs('courses.*')) aria-current="page" @endif
            class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold {{ request()->routeIs('courses.*') ? 'text-brand-orange-700' : 'text-stone-400' }} focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-orange">
            <x-ui.fa name="book-open" class="size-6" />
            Kursus
        </a>
        <a href="{{ route('schedules.index') }}" @if (request()->routeIs('schedules.*')) aria-current="page" @endif
            class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold {{ request()->routeIs('schedules.*') ? 'text-brand-orange-700' : 'text-stone-400' }} focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-orange">
            <x-ui.fa name="calendar-days" class="size-6" />
            Jadwal
        </a>
        <button type="button" @click="othermenu = true"
            class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-medium text-stone-500 hover:text-stone-900 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-orange"
            aria-label="Buka menu lainnya">
            <x-ui.fa name="ellipsis" class="size-6" />
            Lainnya
        </button>
    </div>
</nav>

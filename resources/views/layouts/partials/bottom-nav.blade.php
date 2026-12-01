<nav class="fixed inset-x-0 bottom-0 z-30 border-t border-stone-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur lg:hidden" aria-label="Navigasi bawah">
    <div class="grid grid-cols-5 items-stretch">
        <a href="{{ route('index') }}" aria-current="page" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold text-emerald-600 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-emerald-600">
            <x-fa name="house" class="size-6" />
            Beranda
        </a>
        <span class="flex cursor-not-allowed flex-col items-center gap-1 py-2.5 text-[11px] font-medium text-stone-400" title="Segera hadir">
            <x-fa name="book-open" class="size-6" />
            Kursus
        </span>
        <span class="flex cursor-not-allowed flex-col items-center gap-1 py-2.5 text-[11px] font-medium text-stone-400" title="Segera hadir">
            <x-fa name="calendar-days" class="size-6" />
            Jadwal
        </span>
        <span class="flex cursor-not-allowed flex-col items-center gap-1 py-2.5 text-[11px] font-medium text-stone-400" title="Segera hadir">
            <x-fa name="award" class="size-6" />
            Sertifikat
        </span>
        <button type="button" @click="sidebar = true" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-medium text-stone-500 hover:text-stone-900 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-emerald-600" aria-label="Buka menu lainnya">
            <x-fa name="ellipsis" class="size-6" />
            Lainnya
        </button>
    </div>
</nav>

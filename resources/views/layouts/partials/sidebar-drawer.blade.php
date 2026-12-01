<div x-show="sidebar" class="fixed inset-0 z-40 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi">
    <div x-show="sidebar" x-transition.opacity class="absolute inset-0 bg-stone-950/60" @click="sidebar = false"></div>
    <aside x-show="sidebar" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="absolute inset-y-0 left-0 flex w-64 flex-col bg-stone-950 text-stone-200">
        <div class="flex h-16 items-center justify-between px-5">
            <span class="text-lg font-bold tracking-tight text-white">Fluentz</span>
            <button type="button" @click="sidebar = false" class="rounded-lg p-2 text-stone-400 hover:bg-stone-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-400" aria-label="Tutup menu">
                <x-fa name="xmark" class="size-5" />
            </button>
        </div>

        <x-nav-links label="Navigasi utama seluler" />
    </aside>
</div>

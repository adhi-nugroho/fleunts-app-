<div x-show="othermenu" class="fixed inset-0 z-40 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu lainnya">
    <div x-show="othermenu" x-transition.opacity class="absolute inset-0 bg-stone-950/40" @click="othermenu = false"></div>
    <div x-show="othermenu" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        class="absolute inset-x-0 bottom-0 flex max-h-[85dvh] flex-col overflow-y-auto rounded-t-3xl border-t border-stone-200 bg-brand-milk text-stone-600 shadow-2xl">
        <div class="flex shrink-0 flex-col items-center gap-1.5 px-5 pt-3 pb-1" aria-hidden="true">
            <span class="h-1.5 w-12 rounded-full bg-stone-300"></span>
        </div>
        <div class="flex h-14 shrink-0 items-center justify-between px-5">
            <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz" class="h-8 w-auto">
            <button type="button" @click="othermenu = false"
                class="rounded-lg p-2 text-stone-500 hover:bg-stone-100 hover:text-stone-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange"
                aria-label="Tutup menu">
                Tutup
            </button>
        </div>

        <x-navigation.nav-links label="Menu lainnya" />
    </div>
</div>

<div x-show="othermenu" class="fixed inset-0 z-40 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu lainnya">
    <div x-show="othermenu" x-transition.opacity class="absolute inset-0 bg-stone-950/40" @click="othermenu = false"></div>
    <div x-show="othermenu" x-data="{ dy: 0, from: null }" :style="dy > 0 ? `transform: translateY(${dy}px)` : null"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        class="absolute inset-x-0 bottom-0 flex max-h-[85dvh] flex-col overflow-hidden rounded-t-3xl border-t border-stone-200 bg-brand-milk text-stone-600 shadow-2xl">
        <div class="flex shrink-0 touch-none flex-col items-center gap-1.5 px-5 pt-3 pb-1" aria-hidden="true"
            @touchstart.passive="from = $event.touches[0].clientY"
            @touchmove.passive="if (from !== null) dy = Math.max(0, $event.touches[0].clientY - from)"
            @touchend="othermenu = dy > 100 ? false : othermenu; dy = 0; from = null"
            @touchcancel="dy = 0; from = null">
            <span class="h-1.5 w-12 rounded-full bg-stone-300"></span>
        </div>
        <x-navigation.nav-links label="Menu lainnya" tone="menu" />
    </div>
</div>

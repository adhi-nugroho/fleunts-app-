<div x-show="othermenu" x-cloak class="fixed inset-0 z-40 lg:hidden" role="dialog" aria-modal="true"
    aria-label="Menu lainnya">
    <div x-show="othermenu" x-cloak x-transition.opacity class="absolute inset-0 bg-stone-950/40"
        @click="othermenu = false"></div>

    <div x-show="othermenu" x-cloak x-data="{ dy: 0, from: null, akun: false }" x-effect="akun = othermenu ? akun : false"
        :style="dy > 0 ? `transform: translateY(${dy}px)` : null" x-transition:enter="transition ease-out duration-200"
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

        <button type="button" @click="akun = !akun" :aria-expanded="akun" aria-controls="menu-akun"
            class="mx-3 mb-1 flex shrink-0 items-center gap-3 rounded-xl p-2 text-left hover:bg-stone-50 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-orange">
            <span
                class="grid size-9 shrink-0 place-items-center rounded-full bg-brand-orange/10 text-xs font-bold text-brand-orange-800">AN</span>
            <span class="min-w-0 flex-1">
                <span class="block truncate text-sm font-semibold text-stone-900">Adhi Nugroho</span>
                <span class="block truncate text-xs text-stone-500">adhi@example.com</span>
            </span>
            <x-ui.fa name="chevron-down" class="size-4 shrink-0 text-stone-400 transition-transform"
                x-bind:class="akun ? 'rotate-180' : ''" />
        </button>

        <div x-show="!akun" x-cloak class="flex min-h-0 flex-1 flex-col">
            <x-navigation.nav-links label="Menu lainnya" tone="menu" />
        </div>

        <div x-show="akun" x-cloak id="menu-akun" class="min-h-0 flex-1 space-y-0.5 overflow-y-auto p-3">
            <x-ui.button.buttonlink :href="route('account.show')">
                <x-ui.fa name="user" class="size-4 shrink-0" />
                Akun saya
            </x-ui.button.buttonlink>

            <x-ui.button.buttonlink :href="route('settings.show')">
                <x-ui.fa name="gear" class="size-4 shrink-0" />
                Pengaturan
            </x-ui.button.buttonlink>

            @if (auth()->user()?->role === 'admin')
                <x-ui.button.buttonlink :href="route('admin.courses.index')">
                    <x-ui.fa name="shield-check" class="size-4 shrink-0" />
                    Admin panel
                </x-ui.button.buttonlink>
            @endif

            <form method="POST" action="#" role="none">
                @csrf
                <x-ui.button.buttonlink type="submit"
                    class="w-full text-red-600 hover:bg-red-50 hover:text-red-600 focus-visible:outline-red-600">
                    <x-ui.fa name="right-from-bracket" class="size-4 shrink-0" />
                    Keluar
                </x-ui.button.buttonlink>
            </form>
        </div>
    </div>
</div>

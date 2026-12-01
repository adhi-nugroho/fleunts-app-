<aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col bg-stone-900 text-stone-600 lg:flex" aria-label="Sidebar">
    <div class="flex h-16 items-center gap-2.5 px-5">
        <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz" class="h-9 w-auto">
    </div>

    <x-nav-links label="Navigasi utama" />

    <div class="relative border-t border-white/10 p-4" x-data="{ account: false }">
        <button type="button" @click="account = !account" :aria-expanded="account" aria-haspopup="menu"
            class="flex w-full items-center gap-3 rounded-lg p-1 text-left hover:bg-white/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800">
            <span
                class="grid size-10 shrink-0 place-items-center rounded-full bg-white/15 text-sm font-bold text-white">AN</span>
            <span class="min-w-0 flex-1">
                <span class="block truncate text-sm font-semibold text-white">Adhi Nugroho</span> <span
                    class="block truncate text-xs text-white/60">Paket Pro</span>
            </span>
            <x-fa name="chevron-right" class="size-4 shrink-0 text-white/50 transition-transform" ::class="account ? 'rotate-90' : ''" />
        </button>

        <div x-show="account" x-transition.origin.bottom.left @click.outside="account = false"
            @keydown.escape.window="account = false"
            class="absolute bottom-8 left-full z-40 ml-2 w-56 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-xl"
            role="menu" aria-label="Menu akun" x-cloak>
            <div class="border-b border-stone-100 px-4 py-3">
                <p class="truncate text-sm font-semibold text-white">Adhi Nugroho</p>
                <p class="truncate text-xs text-stone-500">adhi@example.com</p>
            </div>
            <a wire:navigate href="{{ route('account.show') }}" role="menuitem"
                class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-stone-600 hover:bg-stone-50 hover:text-stone-900 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-blue-800">
                <x-fa name="user" class="size-4 shrink-0" />
                Akun saya
            </a>
            <a wire:navigate href="{{ route('settings.show') }}" role="menuitem"
                class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-stone-600 hover:bg-stone-50 hover:text-stone-900 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-blue-800">
                <x-fa name="gear" class="size-4 shrink-0" />
                Pengaturan
            </a>
            <form method="POST" action="#" role="none">
                @csrf
                <button type="submit" role="menuitem"
                    class="flex w-full items-center gap-3 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-red-600">
                    <x-fa name="right-from-bracket" class="size-4 shrink-0" />
                    Keluar
                </button>
            </form>
        </div>
    </div>
</aside>

<aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col bg-stone-900 text-stone-600 lg:flex" aria-label="Sidebar">
    <div class="flex h-16 items-center gap-2.5 px-5">
        <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz" class="h-9 w-auto">
    </div>

    <x-navigation.nav-links label="Navigasi utama" />

    <div class="relative border-t border-brand-milk/10 p-4" x-data="{ account: false }">
        <button type="button" @click="account = !account" :aria-expanded="account" aria-haspopup="menu"
            class="group flex w-full items-center gap-3 rounded-lg p-1 text-left cursor-pointer hover:bg-brand-milk/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
            <span
                class="grid size-10 shrink-0 place-items-center rounded-full bg-brand-milk text-sm font-bold text-brand-orange transition-colors group-hover:text-brand-orange">AN</span>
            <span class="min-w-0 flex-1">
                <span
                    class="block truncate text-sm font-semibold text-brand-milk transition-colors group-hover:text-brand-orange">Adhi
                    Nugroho</span>
                <span class="block truncate text-xs text-brand-milk transition-colors group-hover:text-brand-orange">
                    adhi@example.com
                </span>
            </span>
        </button>

        <x-ui.popup.simplepopupcard show="account" label="Menu akun">
            <div class="border-b border-stone-100 px-4 py-3">
                <p class="truncate text-sm font-semibold text-black">Adhi Nugroho</p>
                <p class="truncate text-xs text-stone-500">adhi@example.com</p>
            </div>
            <x-ui.button.buttonlink :href="route('account.show')" role="menuitem">
                <x-ui.fa name="user" class="size-4 shrink-0" />
                Akun saya
            </x-ui.button.buttonlink>
            <x-ui.button.buttonlink :href="route('settings.show')" role="menuitem">
                <x-ui.fa name="gear" class="size-4 shrink-0" />
                Pengaturan
            </x-ui.button.buttonlink>
            @if (auth()->user()?->role === 'admin')
                <x-ui.button.buttonlink :href="route('admin.courses.index')" role="menuitem">
                    <x-ui.fa name="shield-check" class="size-4 shrink-0" />
                    Admin panel
                </x-ui.button.buttonlink>
            @endif
            <form method="POST" action="#" role="none">
                @csrf
                <x-ui.button.buttonlink type="submit" role="menuitem"
                    class="w-full text-red-600 hover:bg-red-50 hover:text-red-600 focus-visible:outline-red-600">
                    <x-ui.fa name="right-from-bracket" class="size-4 shrink-0" />
                    Keluar
                </x-ui.button.buttonlink>
            </form>
        </x-ui.popup.simplepopupcard>
    </div>
</aside>

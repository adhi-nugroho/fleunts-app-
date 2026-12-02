<nav class="fixed inset-x-0 bottom-0 z-30 border-t border-stone-200 bg-brand-milk pb-[env(safe-area-inset-bottom)] backdrop-blur lg:hidden"
    aria-label="Navigasi bawah">
    <div class="grid grid-cols-5 items-stretch">
        <x-navigation.bottom-nav-item :href="route('home.index')" :active="request()->routeIs('home.*')" icon="house">
            Beranda
        </x-navigation.bottom-nav-item>
        <x-navigation.bottom-nav-item :href="route('forum.index')" :active="request()->routeIs('forum.*')" icon="comments">
            Forum
        </x-navigation.bottom-nav-item>
        <x-navigation.bottom-nav-item :href="route('courses.index')" :active="request()->routeIs('courses.*')" icon="book-open">
            Kursus
        </x-navigation.bottom-nav-item>
        <x-navigation.bottom-nav-item :href="route('schedules.index')" :active="request()->routeIs('schedules.*')" icon="calendar-days">
            Jadwal
        </x-navigation.bottom-nav-item>
        <x-navigation.bottom-nav-item icon="ellipsis" @click="othermenu = true" aria-label="Buka menu lainnya"
            class="text-stone-500 hover:text-stone-900">
            Lainnya
        </x-navigation.bottom-nav-item>
    </div>
</nav>

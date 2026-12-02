<x-app-layout title="Jadwal" subtitle="Live class, try out, dan webinar yang bisa kamu ikuti.">

    <nav class="flex gap-2 overflow-x-auto" aria-label="Filter jadwal">
        @foreach ($filters as $item)
            <a href="{{ route('schedules.index', ['filter' => $item['key']]) }}"
                @if ($filter === $item['key']) aria-current="page" @endif
                class="shrink-0 rounded-full px-4 py-2 text-sm font-semibold {{ $filter === $item['key'] ? 'bg-brand-orange-800 text-brand-milk' : 'bg-brand-milk text-stone-500 ring-1 ring-stone-200 hover:ring-stone-300' }} focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="mt-5 space-y-3">
        @forelse ($sessions as $session)
            <article
                class="flex items-start gap-4 rounded-2xl border border-stone-200 bg-brand-milk p-4 transition-colors hover:border-brand-orange/30 sm:p-5">
                <div
                    class="grid w-16 shrink-0 place-items-center rounded-xl bg-brand-orange-800 text-brand-milk px-2 py-2.5 text-center text-brand-milk">
                    <div>
                        <p class="text-lg font-extrabold leading-none">
                            {{ explode(',', $session->date)[1] ?? $session->date }}</p>
                    </div>
                </div>
                <div class="min-w-0 flex-1">
                    <p
                        class="inline-block rounded-full bg-brand-orange/10 px-2.5 py-1 text-[11px] font-bold text-brand-orange-800">
                        {{ $session->type }}</p>
                    <h3 class="mt-1.5 font-bold leading-snug">{{ $session->title }}</h3>
                    <p class="mt-0.5 text-xs text-stone-500">{{ $session->date }} · {{ $session->time }}</p>
                    <p class="mt-0.5 text-xs text-stone-500">{{ $session->tutor }} · {{ $session->slot }}</p>
                </div>
                <div class="shrink-0 self-center">
                    @if ($session->status === 'buka')
                        <a href="#"
                            class="rounded-lg bg-brand-orange-700 px-4 py-2 text-sm font-semibold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Ikut</a>
                    @else
                        <span
                            class="rounded-lg bg-stone-100 px-4 py-2 text-sm font-semibold text-stone-400">Penuh</span>
                    @endif
                </div>
            </article>
        @empty
            <x-ui.empty-state title="Tidak ada jadwal" message="Belum ada sesi di kategori ini. Coba filter lain."
                icon="calendar-days" />
        @endforelse
    </div>

</x-app-layout>

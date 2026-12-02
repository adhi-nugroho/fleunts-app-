<x-app-layout>

    {{-- Progres belajar --}}
    <section aria-labelledby="progress-heading">
        <div class="flex items-center justify-between gap-3">
            <h2 id="progress-heading" class="text-lg font-bold tracking-tight">Progres belajar</h2>
            <a href="#"
                class="rounded-lg px-3 py-1.5 text-sm font-semibold text-brand-orange-800 hover:bg-brand-orange/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Lihat
                semua</a>
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            @forelse ($progressCourses as $course)
                <article class="rounded-2xl border border-stone-200 bg-brand-milk p-5">
                    <h3 class="font-bold leading-snug">{{ $course['title'] }}</h3>
                    <p class="mt-0.5 text-xs font-medium text-stone-500">Level {{ $course['level'] }} · Berikutnya:
                        {{ $course['next'] }}</p>
                    <div class="mt-4 flex items-center gap-3">
                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-stone-100" role="progressbar"
                            aria-valuenow="{{ $course['progress'] }}" aria-valuemin="0" aria-valuemax="100"
                            aria-label="Progres {{ $course['title'] }}">
                            <div class="h-full rounded-full bg-brand-orange-700"
                                style="width: {{ $course['progress'] }}%">
                            </div>
                        </div>
                        <span class="text-sm font-bold tabular-nums">{{ $course['progress'] }}%</span>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('courses.show', $course['slug']) }}"
                            class="inline-block rounded-lg bg-brand-orange-700 px-4 py-2 text-sm font-semibold text-brand-milk hover:bg-brand-orange-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Buka
                            materi</a>
                    </div>
                </article>
            @empty
                <div
                    class="rounded-2xl border border-dashed border-stone-300 bg-brand-milk p-8 text-center sm:col-span-2">
                    <p class="font-semibold">Belum ada kursus berjalan</p>
                    <p class="mt-1 text-sm text-stone-500">Pilih kursus pertamamu untuk mulai mencatat progres di sini.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-5 lg:gap-6">

        {{-- Rekomendasi kelas --}}
        <section class="space-y-4 lg:col-span-3" aria-labelledby="recommend-heading">
            <h2 id="recommend-heading" class="text-lg font-bold tracking-tight">Rekomendasi kelas</h2>
            <div class="space-y-3">
                @forelse ($recommendations as $rec)
                    <article
                        class="group flex items-start gap-4 rounded-2xl border border-stone-200 bg-brand-milk p-4 transition-colors hover:border-brand-orange/30 sm:p-5">
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold leading-snug">{{ $rec['title'] }}</h3>
                            <p class="mt-0.5 text-xs text-stone-500">{{ $rec['meta'] }}</p>
                            <span
                                class="mt-2 inline-block rounded-full bg-stone-100 px-2.5 py-1 text-[11px] font-semibold text-stone-600">{{ $rec['tag'] }}</span>
                        </div>
                        <a href="#"
                            class="shrink-0 self-center rounded-lg bg-brand-orange/10 px-3.5 py-2 text-sm font-semibold text-brand-orange-800 hover:bg-brand-orange-700 hover:text-brand-milk focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Lihat</a>
                    </article>
                @empty
                    <p class="text-sm text-stone-500">Belum ada rekomendasi. Selesaikan satu unit biar sistem bisa
                        menyarankan kelas berikutnya.</p>
                @endforelse
            </div>
        </section>

        {{-- Daily check-in --}}
        <div class="lg:col-span-2">
            <livewire:daily-check-in />
        </div>
    </div>

    {{-- Event mendatang --}}
    <section class="mt-8 space-y-4" aria-labelledby="event-heading">
        <div class="flex items-center justify-between gap-3">
            <h2 id="event-heading" class="text-lg font-bold tracking-tight">Event mendatang</h2>
            <a href="#"
                class="rounded-lg px-3 py-1.5 text-sm font-semibold text-brand-orange-800 hover:bg-brand-orange/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Kalender</a>
        </div>
        <div class="space-y-3">
            @forelse ($events as $event)
                <article
                    class="flex items-start gap-4 rounded-2xl border border-stone-200 bg-brand-milk p-4 transition-colors hover:border-brand-orange/30 sm:p-5">
                    <span
                        class="grid w-14 shrink-0 place-items-center self-start rounded-xl bg-brand-orange-700 px-2 py-2 text-center text-xs font-bold leading-tight text-brand-milk">{{ $event['date'] }}</span>
                    <div class="min-w-0 flex-1">
                        <h3 class="font-bold leading-snug text-stone-900">{{ $event['title'] }}</h3>
                        <p class="mt-0.5 text-xs text-stone-500">{{ $event['meta'] }}</p>
                    </div>
                    <a href="#"
                        class="shrink-0 self-center rounded-lg bg-brand-orange/10 px-3.5 py-2 text-sm font-semibold text-brand-orange-800 hover:bg-brand-orange-700 hover:text-brand-milk focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Ikut</a>
                </article>
            @empty
                <p class="text-sm text-stone-500">Belum ada event terjadwal.</p>
            @endforelse
        </div>
    </section>

</x-app-layout>

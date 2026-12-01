<x-app-layout title="Beranda">

    {{-- Sapaan: satu titik fokus layar --}}
    <section class="overflow-hidden rounded-2xl bg-stone-950 p-6 text-white sm:p-8" aria-labelledby="greeting">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="max-w-xl">
                <p class="text-sm font-medium text-emerald-300">Selamat pagi, Adhi</p>
                <h2 id="greeting" class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Siap lanjut 25 menit hari ini?</h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-300">Unit 8 Small Talk tinggal separuh. Selesaikan satu sesi biar runtutan 12 harimu tidak putus.</p>
            </div>
            <a href="{{ route('index') }}#lanjut" class="rounded-xl bg-emerald-400 px-5 py-3 text-sm font-bold text-stone-950 hover:bg-emerald-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-200">Lanjut Unit 8</a>
        </div>
    </section>

    {{-- Statistik ringkas --}}
    <section class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4" aria-label="Ringkasan belajar">
        @foreach ($stats as $stat)
            <div class="rounded-2xl border border-stone-200 bg-white p-4 sm:p-5">
                <p class="text-xs font-medium text-stone-500">{{ $stat['label'] }}</p>
                <p class="mt-1 text-2xl font-extrabold tracking-tight">{{ $stat['value'] }}</p>
                <p class="mt-0.5 text-xs text-stone-500">{{ $stat['hint'] }}</p>
            </div>
        @endforeach
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">

        {{-- Lanjutkan belajar --}}
        <section id="lanjut" class="space-y-4 lg:col-span-2" aria-labelledby="continue-heading">
            <div class="flex items-baseline justify-between">
                <h3 id="continue-heading" class="text-lg font-bold tracking-tight">Lanjutkan belajar</h3>
            </div>

            @forelse ($continueCourses as $course)
                <article class="rounded-2xl border border-stone-200 bg-white p-5">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <h4 class="font-bold leading-snug">{{ $course['title'] }}</h4>
                            <p class="mt-0.5 text-xs font-medium text-stone-500">Level {{ $course['level'] }} · Berikutnya: {{ $course['next'] }}</p>
                        </div>
                        <span class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-semibold text-stone-600">{{ $course['minutes_left'] }} mnt</span>
                    </div>
                    <div class="mt-4 flex items-center gap-3">
                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-stone-100" role="progressbar" aria-valuenow="{{ $course['progress'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres {{ $course['title'] }}">
                            <div class="h-full rounded-full bg-emerald-500" style="width: {{ $course['progress'] }}%"></div>
                        </div>
                        <span class="text-sm font-bold tabular-nums">{{ $course['progress'] }}%</span>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('index') }}#lanjut" class="inline-block rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold hover:border-stone-950 hover:bg-stone-950 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">Buka materi</a>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-stone-300 bg-white p-8 text-center">
                    <p class="font-semibold">Belum ada kursus berjalan</p>
                    <p class="mt-1 text-sm text-stone-500">Pilih kursus pertamamu untuk mulai mencatat progres di sini.</p>
                </div>
            @endforelse
        </section>

        {{-- Kolom samping: jadwal --}}
        <aside class="space-y-4" aria-labelledby="schedule-heading">
            <h3 id="schedule-heading" class="text-lg font-bold tracking-tight">Jadwal terdekat</h3>
            <div class="rounded-2xl border border-stone-200 bg-white p-5">
                @forelse ($schedule as $item)
                    <div class="flex gap-3 py-3 first:pt-0 last:pb-0 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-stone-100">
                        <span class="w-12 shrink-0 rounded-lg bg-stone-950 px-2 py-1.5 text-center text-xs font-bold text-white">{{ $item['time'] }}</span>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold leading-snug">{{ $item['title'] }}</p>
                            <p class="mt-0.5 text-xs text-stone-500">{{ $item['meta'] }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">Tidak ada jadwal minggu ini. Waktu yang pas buat kejar materi mandiri.</p>
                @endforelse
            </div>

            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                <p class="text-sm font-bold text-amber-900">Kuis Unit 8 dibuka</p>
                <p class="mt-1 text-sm leading-relaxed text-amber-800">20 soal, tenggat besok 23:59. Nilai minimal 80 buat buka Unit 9.</p>
            </div>
        </aside>
    </div>

</x-app-layout>

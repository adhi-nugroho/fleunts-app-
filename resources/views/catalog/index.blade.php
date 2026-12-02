<x-site-layout title="Katalog Kelas">

    <section class="rounded-3xl bg-brand-orange/10">
        <div class="grid items-center gap-8 p-6 sm:p-10 lg:grid-cols-[minmax(0,1fr)_22rem]">
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-brand-orange-800">Katalog kelas</p>
                <h1 class="mt-3 max-w-2xl text-3xl font-extrabold leading-[1.05] tracking-tight sm:text-5xl">
                    Temukan kelas bahasa Inggris yang cocok untukmu.
                </h1>
                <p class="mt-4 max-w-lg text-sm leading-relaxed text-stone-600">
                    Sembilan program, materi bertahap, dan kuis singkat. Semua kelas gratis untuk dicoba.
                </p>

                <form method="GET" action="{{ route('index') }}"
                    class="mt-6 flex flex-col gap-2 sm:flex-row sm:items-start" role="search">
                    <label class="relative min-w-0 flex-1">
                        <span class="sr-only">Cari kelas</span>
                        <input type="search" name="q" value="{{ $q }}" placeholder="Cari kelas, mis. TOEFL"
                            class="w-full rounded-xl border border-stone-300 bg-brand-milk py-2.5 pl-4 pr-11 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                        <button type="submit" aria-label="Cari kelas"
                            class="absolute right-0.5 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-lg text-stone-400 hover:text-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                            <x-ui.fa name="magnifying-glass" class="size-4" />
                        </button>
                    </label>

                    <x-form.select name="program" :options="$programs->all()" :value="$program"
                        placeholder="Semua program" autosubmit class="sm:w-56" />
                </form>

                <p class="mt-3 text-xs font-semibold text-stone-500">
                    {{ $courses->count() }} kelas tersedia
                </p>
            </div>

            <div class="relative hidden min-h-56 lg:block">
                <div class="absolute left-2 top-2 size-40 rounded-full bg-brand-orange/30 blur-2xl"></div>
                <div class="absolute bottom-0 right-10 size-32 rounded-full bg-stone-900/10 blur-xl"></div>

                <div class="absolute right-2 top-0 w-40 rotate-3 rounded-2xl bg-brand-orange p-4 shadow-xl">
                    <p class="text-3xl font-extrabold leading-none text-brand-milk">9</p>
                    <p class="mt-1 text-xs font-semibold text-brand-milk/80">Program</p>
                </div>

                <div class="absolute left-0 top-16 w-44 -rotate-2 rounded-2xl bg-stone-900 p-4 shadow-xl">
                    <p class="text-3xl font-extrabold leading-none text-brand-milk">{{ $courses->count() }}</p>
                    <p class="mt-1 text-xs font-semibold text-brand-milk/70">Kelas</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-8">
        <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Program yang tersedia</p>
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach ($programs as $slug => $name)
                <a href="{{ route('index', ['program' => $slug] + ($q !== '' ? ['q' => $q] : [])) }}"
                    @if ($program === $slug) aria-current="page" @endif
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $program === $slug ? 'bg-brand-orange-800 text-brand-milk' : 'bg-brand-milkwhite text-stone-600 ring-1 ring-stone-200 hover:ring-stone-300' }} focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">{{ $name }}</a>
            @endforeach
        </div>
    </section>

    <section class="mt-10" aria-labelledby="kelas-heading">
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h2 id="kelas-heading" class="text-lg font-extrabold tracking-tight">
                    @if ($programName || $q !== '')
                        Hasil pencarian
                    @else
                        Kelas terbaru
                    @endif
                </h2>

                @if ($programName || $q !== '')
                    <p class="mt-1 text-sm text-stone-500">
                        {{ $courses->count() }} kelas
                        @if ($programName)
                            di program {{ $programName }}
                        @endif
                        @if ($q !== '')
                            untuk "{{ $q }}"
                        @endif
                        <a href="{{ route('index') }}"
                            class="ml-1 font-semibold text-brand-orange-800 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Reset</a>
                    </p>
                @endif
            </div>
        </div>

        @if ($courses->isEmpty())
            <p class="mt-4 rounded-2xl border border-dashed border-stone-300 bg-brand-milkwhite p-6 text-sm text-stone-600">
                Tidak ada kelas yang cocok. Coba kata kunci lain atau
                <a href="{{ route('index') }}" class="font-semibold text-brand-orange-800 hover:underline">reset filter</a>.
            </p>
        @else
            <div class="mt-4 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($courses as $course)
                    <a href="{{ route('kelas.show', $course->slug) }}"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-brand-milkwhite transition-colors hover:border-brand-orange/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                        <div
                            class="relative aspect-[16/9] bg-gradient-to-br from-stone-900 via-stone-900 to-brand-orange-900 p-4">
                            <span
                                class="inline-block rounded-full bg-brand-orange px-2.5 py-1 text-[11px] font-bold text-brand-milk">{{ $course->category }}</span>
                            <p
                                class="absolute inset-x-4 bottom-4 text-xl font-extrabold leading-tight tracking-tight text-brand-milk">
                                {{ $programs[$course->program] ?? 'Fluentz' }}</p>
                        </div>

                        <div class="flex flex-1 flex-col p-4">
                            <p class="text-xs font-semibold text-stone-500">Level {{ $course->level }}</p>
                            <h3 class="mt-1.5 text-lg font-extrabold leading-snug">{{ $course->title }}</h3>
                            <p class="mt-1 text-xs text-stone-500">{{ $course->tutor }}</p>

                            <div class="mt-auto flex items-center justify-between gap-2 pt-4">
                                <span class="text-xs font-bold text-brand-orange-800">Gratis</span>
                                <span
                                    class="grid size-9 place-items-center rounded-full bg-brand-orange/10 text-brand-orange-800 transition-transform group-hover:translate-x-0.5">
                                    <x-ui.fa name="arrow-right" class="size-4" />
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

</x-site-layout>

<x-app-layout title="Kursus Saya">

    <div class="flex flex-wrap items-center gap-3">
        {{-- Tab --}}
        <nav class="inline-flex min-w-0 max-w-full gap-1 overflow-x-auto rounded-xl bg-stone-200/80 p-1"
            aria-label="Filter kursus">
            @foreach ($tabs as $item)
                <a href="{{ route('courses.index', ['tab' => $item['key']] + ($q !== '' ? ['q' => $q] : []) + ($program !== '' ? ['program' => $program] : [])) }}"
                    @if ($tab === $item['key']) aria-current="page" @endif
                    class="shrink-0 whitespace-nowrap rounded-lg px-4 py-2 text-sm font-semibold transition-colors {{ $tab === $item['key'] ? 'bg-brand-milk text-brand-orange-800 shadow-sm' : 'text-stone-600 hover:bg-brand-milk hover:text-stone-900' }} focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Cari --}}
        <x-form.search-bar action="{{ route('courses.index') }}" :value="$q" placeholder="Cari kursus saya"
            class="w-full sm:ml-auto sm:w-72">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="hidden" name="program" value="{{ $program }}">
            <input type="hidden" name="kategori" value="{{ $category }}">
            <input type="hidden" name="kemajuan" value="{{ $level }}">
            <input type="hidden" name="instruktur" value="{{ $tutor }}">
            <input type="hidden" name="sort" value="{{ $sort }}">
        </x-form.search-bar>
    </div>

    @if ($programName)
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <span
                class="inline-flex items-center gap-1.5 rounded-full bg-brand-orange/10 px-3 py-1.5 text-xs font-semibold text-brand-orange-800">
                Program: {{ $programName }}
            </span>
            <a href="{{ route('courses.index', ['tab' => $tab]) }}"
                class="rounded-lg px-3 py-1.5 text-xs font-semibold text-stone-600 hover:bg-stone-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Hapus
                filter program</a>
        </div>
    @endif

    {{-- Filter --}}
    <div class="mt-5">
        <p class="text-xs font-semibold text-stone-500">Tampilkan hasil dengan kategori ini</p>
        <div class="mt-2 flex flex-wrap gap-2">
            <label class="relative w-full min-w-0 sm:w-auto">
                <span class="sr-only">Kategori</span>
                <select name="kategori" form="filter-form" onchange="this.form.submit()"
                    class="w-full appearance-none rounded-xl border border-stone-300 bg-brand-milk py-2.5 pl-4 pr-9 text-sm font-medium focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange sm:w-auto">
                    <option value="Semua">Kategori: Semua</option>
                    @foreach ($filterOptions['kategori'] as $option)
                        <option value="{{ $option }}" @selected($category === $option)>Kategori: {{ $option }}
                        </option>
                    @endforeach
                </select>
                <x-ui.fa name="chevron-down"
                    class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-stone-400" />
            </label>
            <label class="relative w-full min-w-0 sm:w-auto">
                <span class="sr-only">Kemajuan</span>
                <select name="kemajuan" form="filter-form" onchange="this.form.submit()"
                    class="w-full appearance-none rounded-xl border border-stone-300 bg-brand-milk py-2.5 pl-4 pr-9 text-sm font-medium focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange sm:w-auto">
                    <option value="Semua">Kemajuan: Semua</option>
                    @foreach ($filterOptions['kemajuan'] as $option)
                        <option value="{{ $option }}" @selected($level === $option)>Kemajuan: {{ $option }}
                        </option>
                    @endforeach
                </select>
                <x-ui.fa name="chevron-down"
                    class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-stone-400" />
            </label>
            <label class="relative w-full min-w-0 sm:w-auto">
                <span class="sr-only">Instruktur</span>
                <select name="instruktur" form="filter-form" onchange="this.form.submit()"
                    class="w-full appearance-none rounded-xl border border-stone-300 bg-brand-milk py-2.5 pl-4 pr-9 text-sm font-medium focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange sm:w-auto">
                    <option value="Semua">Instruktur: Semua</option>
                    @foreach ($filterOptions['instruktur'] as $option)
                        <option value="{{ $option }}" @selected($tutor === $option)>Instruktur:
                            {{ $option }}</option>
                    @endforeach
                </select>
                <x-ui.fa name="chevron-down"
                    class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-stone-400" />
            </label>
            <label class="relative w-full min-w-0 sm:w-auto">
                <span class="sr-only">Urutkan kursus</span>
                <select name="sort" form="filter-form" onchange="this.form.submit()"
                    class="w-full appearance-none rounded-xl border border-stone-300 bg-brand-milk py-2.5 pl-4 pr-9 text-sm font-medium focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange sm:w-auto">
                    <option value="terakhir" @selected($sort === 'terakhir')>Urutkan: Terakhir Diakses</option>
                    <option value="nama" @selected($sort === 'nama')>Urutkan: Nama A-Z</option>
                    <option value="progres" @selected($sort === 'progres')>Urutkan: Progres Tertinggi</option>
                </select>
                <x-ui.fa name="chevron-down"
                    class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-stone-400" />
            </label>
        </div>
    </div>
    <form id="filter-form" method="GET" action="{{ route('courses.index') }}">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="hidden" name="program" value="{{ $program }}">
        <input type="hidden" name="q" value="{{ $q }}">
    </form>

    {{-- Grid kursus --}}
    <p class="mt-6 text-sm font-bold">{{ $courses->count() }} kursus</p>
    <div class="mt-3 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($courses as $course)
            <article
                class="group overflow-hidden rounded-2xl border border-stone-200 bg-brand-milk transition-colors hover:border-brand-orange/30">
                <div
                    class="relative flex h-36 items-center justify-center bg-gradient-to-br from-brand-orange-700 to-brand-orange-900">
                    <span
                        class="px-4 text-center text-lg font-extrabold tracking-tight text-brand-milk">{{ $course->level }}</span>
                    <button type="button"
                        class="absolute right-2.5 top-2.5 grid size-8 place-items-center rounded-lg bg-brand-milk text-stone-600 transition-opacity hover:text-stone-900 focus-visible:opacity-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange lg:opacity-0 lg:group-hover:opacity-100"
                        aria-label="Opsi {{ $course->title }}">
                        <x-ui.fa name="ellipsis-vertical" class="size-4" />
                    </button>
                </div>
                <div class="h-1.5 bg-stone-100" role="progressbar" aria-valuenow="{{ $course->progress }}"
                    aria-valuemin="0" aria-valuemax="100" aria-label="Progres {{ $course->title }}">
                    <div class="h-full {{ $course->progress === 100 ? 'bg-emerald-500' : 'bg-brand-orange-700' }}"
                        style="width: {{ $course->progress }}%"></div>
                </div>
                <div class="p-4">
                    <h3 class="font-bold leading-snug">{{ $course->title }}</h3>
                    <p class="mt-1 text-xs text-stone-500">{{ $course->tutor }}</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @if ($course->progress === 100)
                            <a href="{{ route('courses.show', $course->slug) }}"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-brand-orange-700 px-3.5 py-2 text-xs font-bold text-brand-milk/60 hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Lihat
                                course</a>
                            <a href="#"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-stone-300 px-3.5 py-2 text-xs font-bold text-stone-700 hover:bg-stone-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                                <x-ui.fa name="arrow-down-tray" class="size-4" />
                                Download sertifikat
                            </a>
                        @elseif ($course->progress > 0)
                            <a href="{{ route('courses.show', $course->slug) }}"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-brand-orange-700 px-3.5 py-2 text-xs font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Lanjutkan
                                pembelajaran</a>
                        @else
                            <a href="{{ route('courses.show', $course->slug) }}"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-brand-orange-700 px-3.5 py-2 text-xs font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Mulai
                                belajar</a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="sm:col-span-2 xl:col-span-3">
                <x-ui.empty-state title="Tidak ketemu" message="Coba kata kunci lain atau ganti tab filternya."
                    icon="magnifying-glass" />
            </div>
        @endforelse
    </div>

</x-app-layout>

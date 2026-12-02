@php($appChrome = $appChrome ?? true)


    <section class="grid gap-6 lg:grid-cols-[minmax(0,24rem)_minmax(0,1fr)] lg:items-start">
        <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-gradient-to-br from-stone-900 via-stone-900 to-brand-orange-900 p-5">
            <span
                class="inline-block rounded-full bg-brand-milk px-3 py-1 text-xs font-bold text-stone-900">Gratis</span>

            <div class="absolute inset-x-5 bottom-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-milk/70">{{ $programName }}</p>
                <p class="mt-1 text-2xl font-extrabold leading-tight tracking-tight text-brand-milk">
                    {{ $course['title'] }}</p>
                <p
                    class="mt-2 inline-block rounded bg-brand-orange px-2 py-1 text-[11px] font-bold uppercase tracking-wider text-brand-milk">
                    {{ count($modules) }} modul · {{ collect($modules)->sum(fn ($module) => count($module['items'])) }}
                    materi
                </p>
            </div>
        </div>

        <div class="min-w-0">
            <p class="text-sm font-semibold text-stone-500">{{ $programName }}</p>
            <h1 class="mt-2 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">{{ $course['title'] }}
            </h1>

            <div class="mt-5 flex items-center gap-3">
                <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz"
                    class="size-10 rounded-full bg-stone-100 object-contain p-1">
                <div>
                    <p class="text-xs text-stone-500">Institusi</p>
                    <p class="text-sm font-bold">Fluentz Learning Center</p>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap items-end justify-between gap-6 border-t border-stone-200 pt-4">
                <div>
                    <p class="text-xs font-semibold text-stone-500">Pelaksanaan</p>
                    <div class="mt-1 flex flex-wrap items-center gap-2 text-sm font-bold">
                        <span>01 Januari 2026</span>
                        <x-ui.fa name="arrow-right" class="size-4 text-stone-400" />
                        <span>31 Desember 2026</span>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xs font-semibold text-stone-500">Harga</p>
                    <p class="mt-1 text-xl font-extrabold text-brand-orange-800">Rp 0</p>
                </div>
            </div>
        </div>
    </section>

    <div x-data="courseDetail">
        <div
            class="sticky {{ $appChrome ? 'top-16' : 'top-0' }} z-10 -mx-5 mt-6 flex flex-wrap items-center gap-3 border-y border-stone-200 bg-brand-milk/95 px-5 py-2 backdrop-blur sm:-mx-8 sm:px-8 lg:-mx-10 lg:px-10">
            <nav class="flex min-w-0 flex-1 gap-1 overflow-x-auto" aria-label="Bagian kelas">
                @foreach ([['overview', 'Overview'], ['deskripsi', 'Deskripsi'], ['benefit', 'Benefit'], ['materi', 'Materi'], ['disclaimer', 'Disclaimer']] as [$id, $label])
                    <a href="#{{ $id }}" @click="active = '{{ $id }}'"
                        class="shrink-0 whitespace-nowrap border-b-2 px-3 py-2 text-sm font-semibold transition-colors"
                        :class="active === '{{ $id }}' ? 'border-brand-orange text-stone-900' :
                            'border-transparent text-stone-500 hover:text-stone-800'">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="ml-auto flex shrink-0 items-center gap-4">
                <div class="hidden text-right sm:block">
                    <p class="text-[11px] text-stone-500">Harga</p>
                    <p class="text-sm font-extrabold text-brand-orange-800">Rp 0</p>
                </div>
                <a href="{{ auth()->check() ? route('courses.show', $course['slug']) : route('login') }}"
                    class="inline-flex items-center gap-2 rounded-full bg-brand-orange-700 py-1.5 pl-5 pr-1.5 text-sm font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                    Ikuti Pelatihan
                    <span class="grid size-8 place-items-center rounded-full bg-brand-milk text-brand-orange-800">
                        <x-ui.fa name="chevron-right" class="size-4" />
                    </span>
                </a>
            </div>
        </div>

        <div class="mt-8 grid gap-10 lg:grid-cols-[minmax(0,1fr)_16rem]">
            <div class="min-w-0 space-y-10">
                <section id="overview" data-section class="{{ $appChrome ? 'scroll-mt-36' : 'scroll-mt-24' }}">
                    <h2 class="text-xl font-extrabold tracking-tight">Overview</h2>
                    <p class="mt-3 max-w-prose text-sm leading-relaxed text-stone-600">
                        Program ini dirancang untuk membangun kemampuan {{ $course['category'] }} dari dasar sampai
                        siap dipakai. Setiap modul menggabungkan penjelasan singkat, contoh nyata, dan latihan, supaya
                        kamu bisa langsung mempraktikkan apa yang dipelajari di kelas maupun di percakapan harian.
                    </p>
                </section>

                <section id="deskripsi" data-section class="{{ $appChrome ? 'scroll-mt-36' : 'scroll-mt-24' }}">
                    <h2 class="text-xl font-extrabold tracking-tight">Deskripsi</h2>
                    <div class="mt-3 max-w-prose space-y-3 text-sm leading-relaxed text-stone-600">
                        <p>
                            Kelas {{ $course['title'] }} membahas pola {{ strtolower($course['category']) }} yang
                            paling sering muncul di situasi nyata, mulai dari kesalahan umum, cara memperbaiki, sampai
                            variasi yang dipakai penutur asli.
                        </p>
                        <p>
                            Materi disusun bertahap: konsep dasar di modul awal, latihan terbimbing di tengah, lalu
                            evaluasi berupa kuis di akhir setiap modul. Kamu bisa mengulang materi kapan saja tanpa
                            kehilangan progres.
                        </p>
                        <p>
                            Kelas ini cocok untuk level {{ strtolower($course['level']) }} yang ingin memperbaiki
                            kemampuan {{ strtolower($course['category']) }} secara terstruktur, bukan sekadar
                            menghafal daftar kosakata.
                        </p>
                    </div>
                </section>

                <section id="benefit" data-section class="{{ $appChrome ? 'scroll-mt-36' : 'scroll-mt-24' }}">
                    <h2 class="text-xl font-extrabold tracking-tight">Benefit</h2>
                    <p class="mt-3 max-w-prose text-sm leading-relaxed text-stone-600">Peserta akan mendapatkan
                        manfaat berupa:</p>

                    <p class="mt-5 text-sm font-semibold text-stone-700">Manfaat Pengetahuan:</p>
                    <ul class="mt-2 space-y-2 text-sm text-stone-600">
                        @foreach ([
            'Memahami pola ' . strtolower($course['category']) . ' yang paling sering dipakai di percakapan nyata',
            'Mengenali kesalahan umum dan cara memperbaikinya tanpa kehilangan kelancaran',
            'Menguasai variasi ungkapan untuk situasi formal dan santai',
            'Mengetahui standar penilaian ' . strtoupper($course['category']) . ' level ' . $course['level'],
        ] as $benefit)
                            <li class="flex gap-2">
                                <x-ui.fa name="chevron-down" class="mt-0.5 size-4 shrink-0 text-brand-orange" />
                                <span>{{ $benefit }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <p class="mt-5 text-sm font-semibold text-stone-700">Manfaat Praktis:</p>
                    <ul class="mt-2 space-y-2 text-sm text-stone-600">
                        @foreach ([
            'Lebih percaya diri saat memakai bahasa Inggris di kelas dan di tempat kerja',
            'Punya rutinitas latihan yang bisa diselesaikan dalam 15 menit per hari',
            'Progres terukur lewat kuis dan status materi yang tersimpan',
            'Umpan balik langsung dari tutor lewat sesi tanya jawab',
        ] as $benefit)
                            <li class="flex gap-2">
                                <x-ui.fa name="chevron-down" class="mt-0.5 size-4 shrink-0 text-brand-orange" />
                                <span>{{ $benefit }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <section id="materi" data-section class="{{ $appChrome ? 'scroll-mt-36' : 'scroll-mt-24' }}">
                    <h2 class="text-xl font-extrabold tracking-tight">Materi</h2>

                    @foreach ($modules as $module)
                        <div class="mt-6">
                            <h3 class="text-sm font-bold">{{ $module['title'] }}</h3>
                            <div class="mt-3 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                                @foreach ($module['items'] as $item)
                                    <a href="{{ route($item['type'] === 'lesson' ? 'courses.lessons.show' : 'courses.quizzes.show', [$course['slug'], $item['slug']]) }}"
                                        class="group flex items-start gap-3 rounded-2xl bg-stone-100 p-4 transition-colors hover:bg-stone-200/70 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-sm font-semibold leading-snug">{{ $item['title'] }}</span>
                                            <span class="mt-1 block text-xs text-stone-500">
                                                {{ $item['type'] === 'quiz' ? 'Kuis' : ($item['format'] === 'video' ? 'Video' : 'Bacaan') }}
                                                ·
                                                {{ $item['type'] === 'quiz' ? $item['minutes'] . ' menit' : $item['duration'] }}
                                            </span>
                                        </span>
                                        <span
                                            class="grid size-8 shrink-0 place-items-center rounded-full bg-brand-milk text-stone-500 group-hover:text-brand-orange-800">
                                            <x-ui.fa :name="$item['type'] === 'quiz'
                                                ? 'pencil-square'
                                                : ($item['format'] === 'video'
                                                    ? 'play-circle'
                                                    : 'document-text')"
                                                class="size-4" />
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </section>

                <section id="disclaimer" data-section class="{{ $appChrome ? 'scroll-mt-36' : 'scroll-mt-24' }}">
                    <h2 class="text-xl font-extrabold tracking-tight">Disclaimer</h2>
                    <p class="mt-3 max-w-prose text-sm leading-relaxed text-stone-600">
                        Seluruh isi materi adalah tanggung jawab penulis dan institusi pemilik program. Materi tidak
                        mewakili pendapat atau informasi resmi dari Fluentz, dan dapat berubah tanpa pemberitahuan.
                    </p>
                </section>
            </div>

            <aside class="lg:sticky lg:self-start {{ $appChrome ? 'lg:top-36' : 'lg:top-24' }}">
                <h2 class="text-sm font-bold">Instruktur</h2>
                <div class="mt-3 flex items-center gap-3">
                    <span
                        class="grid size-11 shrink-0 place-items-center rounded-full bg-brand-orange/10 text-sm font-bold text-brand-orange-800">
                        {{ collect(explode(' ', preg_replace('/^(Ms\.|Mr\.)\s*/', '', $course['tutor'])))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold">{{ $course['tutor'] }}</p>
                        <p class="text-xs text-stone-500">Tutor {{ $programName }}</p>
                    </div>
                </div>
            </aside>
        </div>

        <section class="mt-16 border-t border-stone-200 pt-10">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Program lainnya.</h2>
                <a href="{{ route('learning-paths.index') }}"
                    class="rounded-full border border-brand-orange-700 px-4 py-2 text-sm font-bold text-brand-orange-800 hover:bg-brand-orange/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                    Jelajahi Program
                </a>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($others as $other)
                    <a href="{{ route('kelas.show', $other->slug) }}"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-brand-milk transition-colors hover:border-brand-orange/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                        <div class="flex items-center justify-between gap-2 p-4">
                            <span
                                class="rounded-full bg-brand-orange px-2.5 py-1 text-[11px] font-bold text-brand-milk">{{ $other->category }}</span>
                            <span
                                class="rounded-full bg-amber-200 px-2.5 py-1 text-[11px] font-bold text-amber-900">{{ $other->level }}</span>
                        </div>
                        <div class="px-4">
                            <h3 class="text-lg font-extrabold leading-snug">{{ $other->title }}</h3>
                        </div>
                        <div
                            class="mt-4 flex items-center justify-between gap-2 border-t border-stone-100 p-4 text-sm">
                            <span class="truncate text-stone-600">{{ $other->tutor }}</span>
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-brand-orange/10">
                                <x-ui.fa name="arrow-right"
                                    class="size-4 text-brand-orange-800 transition-transform group-hover:translate-x-0.5" />
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('courseDetail', () => ({
                active: 'overview',
                init() {
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) this.active = entry.target.id;
                        });
                    }, {
                        rootMargin: '-120px 0px -60% 0px'
                    });

                    this.$el.querySelectorAll('[data-section]').forEach((section) => observer.observe(section));
                },
            }));
        });
    </script>

<x-course-layout :course="$course" :modules="$modules" :current="$current" :item="$item">

    <div x-data="quizAttempt({{ Js::from($item['questions']) }}, {{ $item['passing'] }})" @quiz-timeout.window="submit()">

        <audio x-ref="alarm" src="{{ asset('assets/audio/sound-civil-war.mp3') }}" preload="auto" class="hidden"></audio>

        <div x-show="!finished" x-cloak :class="away ? 'pointer-events-none select-none blur-[3px]' : ''"
            class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_17rem] lg:items-start">

            <div class="min-w-0">
                <div
                    class="flex items-center gap-4 rounded-2xl bg-gradient-to-br from-brand-orange-700 to-brand-orange-900 p-5 sm:p-6">
                    <span
                        class="grid size-11 shrink-0 place-items-center rounded-full bg-brand-milk/15 text-brand-milk">
                        <x-ui.fa name="question-mark-circle" class="size-6" />
                    </span>
                    <div class="min-w-0">
                        <p class="text-xl font-extrabold tracking-tight text-brand-milk sm:text-2xl"
                            x-text="'Soal Nomor ' + (current + 1)">Soal Nomor 1</p>
                        <span
                            class="mt-1 inline-block rounded-full bg-emerald-300/20 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-emerald-100">Pilihan
                            Ganda</span>
                    </div>
                </div>

                <div class="mt-4 rounded-2xl border border-stone-200 bg-brand-milk p-5 sm:p-6">
                    @foreach ($item['questions'] as $index => $question)
                        <div x-show="current === {{ $index }}" x-cloak>
                            @include('courses.quiz.type.' . ($question['type'] ?? 'pilihan-ganda'), [
                                'question' => $question,
                                'index' => $index,
                            ])
                        </div>
                    @endforeach

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-stone-100 pt-4">
                        <button type="button" @click="current--" :disabled="current === 0"
                            class="ui-button border-stone-300 disabled:opacity-40">
                            <x-ui.fa name="chevron-left" class="size-4" />
                            Sebelumnya
                        </button>

                        <button type="button" @click="flags[current] = !flags[current]"
                            class="inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange"
                            :class="flags[current] ? 'border-amber-400 bg-amber-50 text-amber-700' :
                                'border-stone-300 text-stone-700 hover:bg-stone-50'">
                            <x-ui.fa name="flag" class="size-4" />
                            <span x-text="flags[current] ? 'Ditandai' : 'Tandai'">Tandai</span>
                        </button>

                        <button type="button" @click="current++" x-show="current < {{ count($item['questions']) - 1 }}"
                            x-cloak
                            class="inline-flex items-center gap-2 rounded-xl bg-brand-orange-700 px-4 py-2.5 text-sm font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                            Selanjutnya
                            <x-ui.fa name="chevron-right" class="size-4" />
                        </button>

                        <button type="button" @click="submit()"
                            x-show="current === {{ count($item['questions']) - 1 }}" x-cloak
                            class="inline-flex items-center gap-2 rounded-xl bg-brand-orange-700 px-4 py-2.5 text-sm font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                            <x-ui.fa name="paper-airplane" class="size-4" />
                            Kumpulkan
                        </button>
                    </div>
                </div>
            </div>

            <aside class="space-y-4">
                <div class="rounded-2xl border border-stone-200 bg-brand-milk p-5">
                    <div class="flex items-center gap-2">
                        <span
                            class="grid size-8 place-items-center rounded-lg bg-brand-orange/10 text-brand-orange-800">
                            <x-ui.fa name="academic-cap" class="size-4" />
                        </span>
                        <p class="text-sm font-bold">Informasi Kuis</p>
                    </div>

                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs font-semibold text-stone-500">Poin</dt>
                            <dd class="font-bold tabular-nums">
                                {{ (int) round(100 / count($item['questions'])) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-stone-500">Waktu Tersisa</dt>
                            <dd><livewire:quiz-timer :minutes="$item['minutes']" /></dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl border border-stone-200 bg-brand-milk p-5">
                    <div class="flex items-center gap-2">
                        <x-ui.fa name="list-bullet" class="size-4 text-stone-600" />
                        <p class="text-sm font-bold">Daftar Soal</p>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <span
                            class="rounded-full bg-brand-orange/10 px-2.5 py-1 text-[11px] font-bold text-brand-orange-800">Soal
                            Kuis</span>
                        <span class="text-xs text-stone-500">{{ count($item['questions']) }} soal</span>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-1.5" aria-label="Navigasi soal">
                        @foreach ($item['questions'] as $index => $question)
                            <button type="button" @click="current = {{ $index }}"
                                class="grid size-9 shrink-0 place-items-center rounded-lg border text-sm font-bold tabular-nums transition-colors"
                                :class="answers[{{ $index }}] ? 'border-emerald-500 bg-emerald-50 text-emerald-700' :
                                    (flags[{{ $index }}] ? 'border-amber-400 bg-amber-50 text-amber-700' :
                                        'border-stone-200 text-stone-500 hover:bg-stone-50')"
                                :aria-current="current === {{ $index }} ? 'true' : null">{{ $index + 1 }}</button>
                        @endforeach
                    </div>

                    <div class="mt-4 border-t border-stone-100 pt-3">
                        <p class="text-xs font-bold">Keterangan</p>
                        <ul class="mt-2 space-y-1.5 text-xs text-stone-600">
                            <li class="flex items-center gap-2">
                                <span class="size-3.5 rounded border border-stone-300 bg-brand-milkwhite"></span>
                                Belum dijawab
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="size-3.5 rounded border border-emerald-500 bg-emerald-500"></span>
                                Sudah dijawab
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="size-3.5 rounded border border-amber-400 bg-amber-400"></span>
                                Ditandai untuk ditinjau
                            </li>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>

        <div x-show="finished" x-cloak
            class="mx-auto max-w-xl rounded-2xl border border-stone-200 bg-brand-milk p-6 text-center">
            <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Hasil kuis</p>
            <p class="mt-2 text-5xl font-extrabold tabular-nums" x-text="score">0</p>
            <p class="text-sm text-stone-500">dari 100</p>

            <p class="mt-3 inline-block rounded-full px-3 py-1 text-xs font-bold"
                :class="passed ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'"
                x-text="passed ? 'Lulus' : 'Belum lulus'"></p>

            <p class="mt-3 text-sm text-stone-600"><span class="font-bold" x-text="correct">0</span> dari
                <span x-text="gradable.length">0</span> jawaban benar. Nilai lulus {{ $item['passing'] }}.
            </p>
            <p class="mt-1 text-xs text-stone-400" x-show="essayCount > 0" x-cloak><span x-text="essayCount">0</span>
                soal esai menunggu penilaian tutor.</p>
            <p class="mt-1 text-xs text-stone-400" x-show="awayCount > 0" x-cloak>Terpantau keluar tab
                <span x-text="awayCount">0</span> kali selama pengerjaan.
            </p>
            <p class="mt-1 text-xs text-stone-400">Percobaan ini belum tersimpan, masih UI.</p>

            <div class="mt-6 flex flex-wrap justify-center gap-2">
                <button type="button" @click="retry()" class="ui-button border-stone-300">
                    <x-ui.fa name="arrow-path" class="size-4" />
                    Ulangi
                </button>
                <a href="{{ route('courses.quizzes.show', [$course['slug'], $item['slug']]) }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand-orange-700 px-4 py-2.5 text-sm font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                    Kembali ke aturan
                </a>
            </div>
        </div>

        <div x-show="away" x-cloak
            class="fixed inset-0 z-[60] grid place-items-center bg-stone-950/70 p-4 backdrop-blur-sm"
            role="alertdialog" aria-modal="true" aria-labelledby="anti-cheat-title">
            <div class="w-full max-w-md rounded-2xl border border-stone-200 bg-brand-milk p-6 text-center shadow-2xl">
                <span class="mx-auto grid size-12 place-items-center rounded-full bg-red-100 text-red-600">
                    <x-ui.fa name="exclamation-triangle" class="size-6" />
                </span>

                <p id="anti-cheat-title" class="mt-4 text-lg font-extrabold leading-snug">
                    Maaf, jangan pergi dari tab ini selagi mengerjakan quiz
                </p>
                <p class="mt-1.5 text-sm leading-relaxed text-stone-600">
                    Waktu kuis tetap berjalan. Kembali ke tab ini dan tunggu hitungan selesai untuk melanjutkan.
                </p>

                <p class="mt-4 text-xs font-semibold text-stone-500" x-show="awayCount > 1" x-cloak>
                    Peringatan ke-<span x-text="awayCount">1</span>
                </p>

                <button type="button" @click="resume()" :disabled="awayLeft > 0"
                    class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-orange-700 px-4 py-2.5 text-sm font-bold text-brand-milk transition-opacity hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange disabled:cursor-not-allowed disabled:opacity-50">
                    <span x-text="awayLeft > 0 ? 'Tunggu ' + awayLeft + ' detik' : 'Saya mengerti, lanjutkan'">Tunggu
                        5 detik</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('quizAttempt', (questions, passing) => ({
                questions,
                passing,
                answers: {},
                flags: {},
                current: 0,
                finished: false,
                away: false,
                awayLeft: 0,
                awayCount: 0,
                awayTimer: null,
                get gradable() {
                    return this.questions
                        .map((question, index) => ({
                            question,
                            index
                        }))
                        .filter((item) => item.question.answer);
                },
                get essayCount() {
                    return this.questions.filter((question) => question.type === 'essay').length;
                },
                get correct() {
                    return this.gradable.filter((item) => this.answers[item.index] === item.question
                            .answer)
                        .length;
                },
                get score() {
                    return this.gradable.length ? Math.round((this.correct / this.gradable.length) *
                        100) : 0;
                },
                get passed() {
                    return this.score >= this.passing;
                },
                init() {
                    this.onBlur = () => this.detectAway();
                    this.onVisibility = () => {
                        if (document.hidden) this.detectAway();
                    };
                    // Anti-cheat mati selama development: listener tidak dipasang.
                    // window.addEventListener('blur', this.onBlur);
                    // document.addEventListener('visibilitychange', this.onVisibility);
                },
                destroy() {
                    clearInterval(this.awayTimer);
                    window.removeEventListener('blur', this.onBlur);
                    document.removeEventListener('visibilitychange', this.onVisibility);
                },
                detectAway() {
                    if (this.finished || this.away) return;

                    this.away = true;
                    this.awayCount++;
                    this.awayLeft = 5;

                    const alarm = this.$refs.alarm;
                    if (alarm) {
                        alarm.currentTime = 0;
                        alarm.play().catch(() => {});
                    }

                    clearInterval(this.awayTimer);
                    this.awayTimer = setInterval(() => {
                        if (this.awayLeft > 0) this.awayLeft--;
                        if (this.awayLeft === 0) clearInterval(this.awayTimer);
                    }, 1000);
                },
                resume() {
                    if (this.awayLeft > 0) return;

                    this.away = false;
                    clearInterval(this.awayTimer);

                    const alarm = this.$refs.alarm;
                    if (alarm) {
                        alarm.pause();
                        alarm.currentTime = 0;
                    }
                },
                submit() {
                    this.finished = true;
                },
                retry() {
                    this.answers = {};
                    this.flags = {};
                    this.current = 0;
                    this.finished = false;
                    window.dispatchEvent(new CustomEvent('timer-restart'));
                },
            }));
        });
    </script>

</x-course-layout>

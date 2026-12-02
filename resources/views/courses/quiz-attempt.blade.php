<x-course-layout :course="$course" :modules="$modules" :current="$current" :item="$item">

    <div x-data="quizAttempt({{ Js::from($item['questions']) }}, {{ $item['passing'] }}, {{ $item['minutes'] * 60 }})">

        <div x-show="!finished" x-cloak>
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <a href="{{ route('courses.quizzes.show', [$course['slug'], $item['slug']]) }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-stone-500 hover:text-stone-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                        <x-ui.fa name="arrow-left" class="size-4" />
                        Aturan kuis
                    </a>
                    <h1 class="mt-1 text-xl font-extrabold tracking-tight sm:text-2xl">{{ $item['title'] }}</h1>
                </div>

                <div class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-bold tabular-nums"
                    :class="left < 60 ? 'bg-red-50 text-red-700' : 'bg-stone-100 text-stone-700'">
                    <x-ui.fa name="clock" class="size-4" />
                    <span x-text="clock">--:--</span>
                </div>
            </div>

            <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-stone-100" aria-hidden="true">
                <div class="h-full rounded-full bg-brand-orange transition-all duration-300"
                    :style="`width: ${((current + 1) / questions.length) * 100}%`"></div>
            </div>

            <div class="mt-5 rounded-2xl border border-stone-200 bg-brand-milk p-5 sm:p-6">
                @foreach ($item['questions'] as $index => $question)
                    <fieldset x-show="current === {{ $index }}" x-cloak>
                        <legend class="text-xs font-bold uppercase tracking-wider text-brand-orange-800">Soal
                            {{ $index + 1 }} dari {{ count($item['questions']) }}</legend>
                        <p class="mt-2 text-lg font-bold leading-snug">{{ $question['prompt'] }}</p>

                        <div class="mt-4 space-y-2">
                            @foreach ($question['options'] as $letter => $option)
                                <label
                                    class="flex cursor-pointer items-start gap-3 rounded-xl border p-3.5 text-sm transition-colors"
                                    :class="answers[{{ $index }}] === '{{ $letter }}' ? 'border-brand-orange bg-brand-orange/5 font-semibold' :
                                        'border-stone-200 hover:bg-stone-50'">
                                    <input type="radio" name="q{{ $index }}" value="{{ $letter }}"
                                        x-model="answers[{{ $index }}]"
                                        class="mt-0.5 size-4 border-stone-300 text-brand-orange focus:ring-brand-orange">
                                    <span><span class="font-bold uppercase">{{ $letter }}.</span> {{ $option }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-1.5" aria-label="Navigasi soal">
                @foreach ($item['questions'] as $index => $question)
                    <button type="button" @click="current = {{ $index }}"
                        class="grid size-9 place-items-center rounded-lg border text-sm font-bold tabular-nums transition-colors"
                        :class="answers[{{ $index }}] ? 'border-brand-orange/40 bg-brand-orange/10 text-brand-orange-800' :
                            'border-stone-200 text-stone-500 hover:bg-stone-50'"
                        :aria-current="current === {{ $index }} ? 'true' : null">{{ $index + 1 }}</button>
                @endforeach
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-stone-200 pt-4">
                <button type="button" @click="current--" :disabled="current === 0"
                    class="ui-button border-stone-300 disabled:opacity-40">
                    <x-ui.fa name="chevron-left" class="size-4" />
                    Sebelumnya
                </button>

                <div class="flex flex-wrap items-center gap-3">
                    <p class="text-xs font-semibold text-stone-500"><span x-text="answeredCount">0</span> dari
                        {{ count($item['questions']) }} terjawab</p>

                    <button type="button" @click="current++" x-show="current < {{ count($item['questions']) - 1 }}"
                        x-cloak
                        class="inline-flex items-center gap-2 rounded-xl bg-brand-orange-700 px-4 py-2.5 text-sm font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                        Selanjutnya
                        <x-ui.fa name="chevron-right" class="size-4" />
                    </button>

                    <button type="button" @click="submit()" x-show="current === {{ count($item['questions']) - 1 }}"
                        x-cloak
                        class="inline-flex items-center gap-2 rounded-xl bg-brand-orange-700 px-4 py-2.5 text-sm font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                        <x-ui.fa name="paper-airplane" class="size-4" />
                        Kumpulkan
                    </button>
                </div>
            </div>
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
                {{ count($item['questions']) }} jawaban benar. Nilai lulus {{ $item['passing'] }}.</p>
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
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('quizAttempt', (questions, passing, seconds) => ({
                questions,
                passing,
                seconds,
                answers: {},
                current: 0,
                left: seconds,
                finished: false,
                timer: null,
                get answeredCount() {
                    return Object.keys(this.answers).length;
                },
                get correct() {
                    return this.questions.filter((question, index) => this.answers[index] === question.answer)
                        .length;
                },
                get score() {
                    return Math.round((this.correct / this.questions.length) * 100);
                },
                get passed() {
                    return this.score >= this.passing;
                },
                get clock() {
                    const minutes = String(Math.floor(this.left / 60)).padStart(2, '0');
                    const secondsLeft = String(this.left % 60).padStart(2, '0');
                    return `${minutes}:${secondsLeft}`;
                },
                init() {
                    this.start();
                },
                destroy() {
                    clearInterval(this.timer);
                },
                start() {
                    clearInterval(this.timer);
                    this.timer = setInterval(() => {
                        if (this.finished) return;
                        if (this.left > 0) {
                            this.left--;
                        } else {
                            this.submit();
                        }
                    }, 1000);
                },
                submit() {
                    this.finished = true;
                    clearInterval(this.timer);
                },
                retry() {
                    this.answers = {};
                    this.current = 0;
                    this.left = this.seconds;
                    this.finished = false;
                    this.start();
                },
            }));
        });
    </script>

</x-course-layout>

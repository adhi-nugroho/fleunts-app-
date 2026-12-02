<div role="radiogroup" aria-labelledby="soal-{{ $index }}-label">
    <p id="soal-{{ $index }}-label" class="text-lg font-bold leading-snug sm:text-xl">{{ $question['prompt'] }}</p>

    <div class="mt-3">
        @include('courses.quiz.audio', ['src' => $question['audio'] ?? null])
    </div>

    <div class="mt-4 space-y-2.5 border-t border-stone-100 pt-4">
        @foreach ($question['options'] as $letter => $option)
            <label
                class="flex cursor-pointer items-center gap-3 rounded-xl border bg-brand-milkwhite p-3.5 shadow-sm transition-colors focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-brand-orange"
                :class="answers[{{ $index }}] === '{{ $letter }}' ? 'border-brand-orange bg-brand-orange/5' :
                    'border-stone-200 hover:border-stone-300'">
                <input type="radio" name="q{{ $index }}" value="{{ $letter }}"
                    x-model="answers[{{ $index }}]" class="sr-only">
                <span
                    class="grid size-9 shrink-0 place-items-center rounded-full border text-sm font-bold uppercase transition-colors"
                    :class="answers[{{ $index }}] === '{{ $letter }}' ?
                        'border-brand-orange bg-brand-orange text-brand-milk' :
                        'border-stone-300 text-stone-500'">{{ $letter }}</span>
                <span class="min-w-0 flex-1">
                    <span class="mb-1.5 block text-xs font-semibold text-stone-500">{{ $option['label'] }}</span>
                    @include('courses.quiz.audio', ['src' => $option['audio'] ?? null])
                </span>
            </label>
        @endforeach
    </div>
</div>

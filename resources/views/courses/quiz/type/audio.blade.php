<div role="radiogroup" aria-labelledby="soal-{{ $index }}-label">
    <p id="soal-{{ $index }}-label" class="text-lg font-bold leading-snug sm:text-xl">{{ $question['prompt'] }}</p>

    <div class="mt-3">
        @include('courses.quiz.audio', ['src' => $question['audio'] ?? null])
    </div>

    <div class="mt-4 space-y-2.5 border-t border-stone-100 pt-4">
        @foreach ($question['options'] as $letter => $option)
            @include('courses.quiz.option-text', ['letter' => $letter, 'option' => $option, 'index' => $index])
        @endforeach
    </div>
</div>

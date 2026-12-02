<div role="radiogroup" aria-labelledby="soal-{{ $index }}-label">
    <p id="soal-{{ $index }}-label" class="text-lg font-bold leading-snug sm:text-xl">{{ $question['prompt'] }}</p>

    @if (!empty($question['image']))
        <div class="mt-3 overflow-hidden rounded-xl border border-stone-200 bg-stone-50">
            @if (file_exists(public_path($question['image'])))
                <img src="{{ asset($question['image']) }}" alt="Gambar soal"
                    class="max-h-64 w-full object-contain">
            @else
                <div class="grid h-40 place-items-center gap-1 text-xs font-semibold text-stone-400">
                    <x-ui.fa name="photo" class="size-6" />
                    Gambar soal belum tersedia
                </div>
            @endif
        </div>
    @endif

    <div class="mt-4 grid gap-2.5 border-t border-stone-100 pt-4 sm:grid-cols-2">
        @foreach ($question['options'] as $letter => $option)
            <label
                class="flex cursor-pointer items-start gap-3 rounded-xl border bg-brand-milkwhite p-3 shadow-sm transition-colors focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-brand-orange"
                :class="answers[{{ $index }}] === '{{ $letter }}' ? 'border-brand-orange bg-brand-orange/5' :
                    'border-stone-200 hover:border-stone-300'">
                <input type="radio" name="q{{ $index }}" value="{{ $letter }}"
                    x-model="answers[{{ $index }}]" class="sr-only">
                <span
                    class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-full border text-sm font-bold uppercase transition-colors"
                    :class="answers[{{ $index }}] === '{{ $letter }}' ?
                        'border-brand-orange bg-brand-orange text-brand-milk' :
                        'border-stone-300 text-stone-500'">{{ $letter }}</span>
                <span class="min-w-0 flex-1">
                    @if (!empty($option['image']) && file_exists(public_path($option['image'])))
                        <img src="{{ asset($option['image']) }}" alt="{{ $option['label'] ?? 'Opsi ' . $letter }}"
                            class="h-28 w-full rounded-lg object-cover">
                    @else
                        <span class="grid h-28 place-items-center rounded-lg bg-stone-100 text-xs font-semibold text-stone-400">
                            Gambar belum tersedia
                        </span>
                    @endif
                    <span class="mt-1.5 block text-xs font-semibold text-stone-500">{{ $option['label'] ?? '' }}</span>
                </span>
            </label>
        @endforeach
    </div>
</div>

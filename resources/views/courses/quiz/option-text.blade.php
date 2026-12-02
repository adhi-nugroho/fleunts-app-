<label
    class="flex cursor-pointer items-center gap-3 rounded-xl border bg-brand-milkwhite p-4 text-sm shadow-sm transition-colors focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-brand-orange"
    :class="answers[{{ $index }}] === '{{ $letter }}' ? 'border-brand-orange bg-brand-orange/5' :
        'border-stone-200 hover:border-stone-300'">
    <input type="radio" name="q{{ $index }}" value="{{ $letter }}" x-model="answers[{{ $index }}]"
        class="sr-only">
    <span
        class="grid size-9 shrink-0 place-items-center rounded-full border text-sm font-bold uppercase transition-colors"
        :class="answers[{{ $index }}] === '{{ $letter }}' ? 'border-brand-orange bg-brand-orange text-brand-milk' :
            'border-stone-300 text-stone-500'">{{ $letter }}</span>
    <span class="min-w-0">{{ $option }}</span>
</label>

<div>
    <p class="text-lg font-bold leading-snug sm:text-xl">{{ $question['prompt'] }}</p>

    <div class="mt-4 border-t border-stone-100 pt-4">
        <label for="essay-{{ $index }}" class="sr-only">Jawaban esai</label>
        <textarea id="essay-{{ $index }}" rows="4" x-model="answers[{{ $index }}]"
            placeholder="Tulis jawabanmu di sini..."
            class="w-full rounded-xl border border-stone-300 bg-brand-milkwhite p-3.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange"></textarea>
        <p class="mt-1.5 text-xs text-stone-400">Jawaban esai dinilai manual oleh tutor.</p>
    </div>
</div>

<article class="rounded-2xl border border-stone-200 bg-brand-milk p-5 sm:p-6">
    <p class="text-xs font-bold uppercase tracking-wider text-brand-orange-800">Overview module</p>
    <h2 class="mt-1 text-xl font-extrabold tracking-tight sm:text-2xl">{{ $current['title'] }}</h2>
    <p class="mt-2 max-w-prose text-sm leading-relaxed text-stone-600">{{ $current['description'] }}</p>

    <ul class="mt-5 divide-y divide-stone-100 border-t border-stone-100">
        @foreach ($current['items'] as $index => $entry)
            <li>
                <a href="{{ route($entry['type'] === 'lesson' ? 'courses.lessons.show' : 'courses.quizzes.show', [$course['slug'], $entry['slug']]) }}"
                    class="flex items-center gap-3 py-3 hover:bg-stone-50 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-orange">
                    <span
                        class="grid size-8 shrink-0 place-items-center rounded-full bg-stone-100 text-xs font-bold text-stone-600">{{ $index + 1 }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold">{{ $entry['title'] }}</span>
                        <span class="text-xs text-stone-500">
                            {{ $entry['type'] === 'quiz' ? 'Kuis' : ($entry['format'] === 'video' ? 'Video' : 'Bacaan') }}
                            · {{ $entry['type'] === 'quiz' ? $entry['minutes'] . ' menit' : $entry['duration'] }}
                            @if ($entry['type'] === 'quiz')
                                · {{ count($entry['questions']) }} soal
                            @endif
                        </span>
                    </span>
                    @if (!empty($entry['done']))
                        <x-ui.fa name="check-circle" class="size-5 shrink-0 text-emerald-600" />
                    @else
                        <x-ui.fa name="chevron-right" class="size-4 shrink-0 text-stone-300" />
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</article>

<div class="border-b border-brand-milk/10 pb-5">
    <div class="flex items-center justify-between gap-2 text-xs font-semibold">
        <span class="text-brand-milk/60">Progres kursus</span>
        <span class="tabular-nums text-brand-milk">{{ $course['progress'] }}%</span>
    </div>
    <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-brand-milk/10" role="progressbar"
        aria-valuenow="{{ $course['progress'] }}" aria-valuemin="0" aria-valuemax="100"
        aria-label="Progres {{ $course['title'] }}">
        <div class="h-full rounded-full bg-brand-orange" style="width: {{ $course['progress'] }}%"></div>
    </div>
</div>

<nav aria-label="Silabus kursus" class="mt-5 space-y-5">
    @foreach ($modules as $module)
        @php($moduleActive = $current['slug'] === $module['slug'])
        <div>
            <a href="{{ route('courses.modules.show', [$course['slug'], $module['slug']]) }}"
                @if ($moduleActive && !$item) aria-current="page" @endif
                class="block rounded-lg px-2 py-1.5 text-sm font-bold {{ $moduleActive ? 'bg-brand-milk/10 text-brand-milk' : 'text-brand-milk/80 hover:bg-brand-milk/5 hover:text-brand-milk' }} focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                {{ $module['title'] }}
            </a>

            <ul class="mt-1 space-y-0.5 border-l border-brand-milk/10 pl-2">
                @foreach ($module['items'] as $entry)
                    @php($entryActive = $item && $item['slug'] === $entry['slug'])
                    <li>
                        <a href="{{ route($entry['type'] === 'lesson' ? 'courses.lessons.show' : 'courses.quizzes.show', [$course['slug'], $entry['slug']]) }}"
                            @if ($entryActive) aria-current="page" @endif
                            class="flex items-start gap-2 rounded-lg px-2 py-1.5 text-sm {{ $entryActive ? 'bg-brand-milk/10 font-bold text-brand-milk' : 'text-brand-milk/70 hover:bg-brand-milk/5 hover:text-brand-milk' }} focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                            @if (!empty($entry['done']))
                                <x-ui.fa name="check-circle" class="mt-0.5 size-4 shrink-0 text-emerald-400" />
                            @elseif ($entry['type'] === 'quiz')
                                <x-ui.fa name="pencil-square"
                                    class="mt-0.5 size-4 shrink-0 {{ $entryActive ? 'text-brand-milk' : 'text-brand-milk/40' }}" />
                            @elseif ($entry['format'] === 'video')
                                <x-ui.fa name="play-circle"
                                    class="mt-0.5 size-4 shrink-0 {{ $entryActive ? 'text-brand-milk' : 'text-brand-milk/40' }}" />
                            @else
                                <x-ui.fa name="document-text"
                                    class="mt-0.5 size-4 shrink-0 {{ $entryActive ? 'text-brand-milk' : 'text-brand-milk/40' }}" />
                            @endif
                            <span class="min-w-0">{{ $entry['title'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</nav>

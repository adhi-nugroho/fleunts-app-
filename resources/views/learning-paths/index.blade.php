<x-app-layout title="Learning Path"
    subtitle="Sembilan program Fluentz. Klik satu program untuk melihat kelasnya di Kursus Saya.">

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($programs as $program)
                <a href="{{ route('courses.index', ['program' => $program['slug']]) }}"
                    class="group flex items-center gap-4 rounded-2xl border border-stone-200 bg-brand-milk p-4 transition-colors hover:border-brand-orange/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange sm:p-5">
                    <span
                        class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand-orange/10 text-brand-orange-800">
                        <x-ui.fa name="academic-cap" class="size-5" />
                    </span>
                    <span class="min-w-0 flex-1 font-bold leading-snug">{{ $program['name'] }}</span>
                    <x-ui.fa name="arrow-right"
                        class="size-4 shrink-0 text-stone-400 transition-colors group-hover:text-brand-orange-700" />
                </a>
            @endforeach
    </div>

</x-app-layout>

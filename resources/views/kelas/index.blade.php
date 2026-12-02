<x-app-layout title="Kelas" subtitle="Daftar kelas yang tersedia di Fluentz. Pilih satu untuk melihat materinya.">

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($courses as $course)
                <article
                    class="group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-brand-milk transition-colors hover:border-brand-orange/30">
                    <div class="p-5">
                        <span
                            class="inline-block rounded-full bg-brand-orange/10 px-2.5 py-1 text-[11px] font-semibold text-brand-orange-800">
                            {{ $programs[$course->program] ?? 'Fluentz' }}
                        </span>
                        <h3 class="mt-3 font-bold leading-snug">{{ $course->title }}</h3>
                        <p class="mt-1 text-xs text-stone-500">{{ $course->tutor }} · Level {{ $course->level }}</p>
                        <span
                            class="mt-3 inline-block rounded-full bg-stone-100 px-2.5 py-1 text-[11px] font-semibold text-stone-600">{{ $course->category }}</span>
                    </div>
                    <div class="mt-auto border-t border-stone-100 p-4">
                        <a href="{{ route('courses.show', $course->slug) }}"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-brand-orange-700 px-3.5 py-2 text-xs font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Lihat
                            kelas</a>
                    </div>
                </article>
            @empty
                <div class="sm:col-span-2 xl:col-span-3">
                    <x-ui.empty-state title="Belum ada kelas" message="Kelas akan muncul di sini setelah ditambahkan."
                        icon="academic-cap" />
                </div>
            @endforelse
    </div>

</x-app-layout>

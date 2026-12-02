<x-app-layout title="{{ $category->name }}">

    <a href="{{ route('forum.index') }}"
        class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-orange-800 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
        <x-ui.fa name="chevron-left" class="size-4" />
        Semua kategori
    </a>
    <h2 class="mt-2 text-xl font-bold tracking-tight">{{ $category->name }}</h2>

    <div class="mt-5 space-y-3">
        @forelse ($threads as $thread)
            <a href="{{ route('forum.thread', [$category->slug, $thread->id]) }}"
                class="block rounded-2xl border border-stone-200 bg-brand-milk p-4 transition-colors hover:border-brand-orange/30 sm:p-5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                <span class="block font-bold leading-snug">{{ $thread->title }}</span>
                <span class="mt-1 block text-xs text-stone-500">{{ $thread->user->name }} · {{ $thread->replies_count }}
                    balasan · {{ $thread->created_human }}</span>
            </a>
        @empty
            <x-ui.empty-state title="Belum ada thread" message="Jadi yang pertama buka diskusi di kategori ini."
                icon="comments" />
        @endforelse
    </div>

    <p
        class="mt-8 rounded-2xl border border-dashed border-stone-300 bg-brand-milk p-5 text-center text-sm text-stone-500">
        <a href="#" class="font-bold text-brand-orange-800 hover:underline">Masuk</a> buat buka thread baru.</p>

</x-app-layout>

<x-app-layout title="{{ $thread->title }}">

    <a href="{{ route('forum.category', $category->slug) }}"
        class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-orange-800 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
        <x-ui.fa name="chevron-left" class="size-4" />
        {{ $category->name }}
    </a>
    <h2 class="mt-2 text-xl font-bold tracking-tight">{{ $thread->title }}</h2>
    <p class="mt-1 text-xs text-stone-500">{{ $thread->user->name }} · {{ $thread->created_human }}</p>

    <article class="mt-4 rounded-2xl border border-stone-200 bg-brand-milk p-5 sm:p-6">
        <p class="whitespace-pre-line text-sm leading-relaxed">{{ $thread->body }}</p>
    </article>

    <h3 class="mt-8 font-bold">{{ $thread->replies->count() }} Balasan</h3>
    <div class="mt-3 space-y-3">
        @forelse ($thread->replies as $reply)
            <article class="rounded-2xl border border-stone-200 bg-brand-milk p-4 sm:p-5">
                <p class="text-xs font-semibold text-stone-500">{{ $reply->user->name }} · {{ $reply->created_human }}
                </p>
                <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed">{{ $reply->body }}</p>
            </article>
        @empty
            <x-ui.empty-state title="Belum ada balasan" message="Jadi yang pertama jawab thread ini." icon="comments" />
        @endforelse
    </div>

    <p
        class="mt-6 rounded-2xl border border-dashed border-stone-300 bg-brand-milk p-5 text-center text-sm text-stone-500">
        <a href="#" class="font-bold text-brand-orange-800 hover:underline">Masuk</a> buat ikut balas.</p>

</x-app-layout>

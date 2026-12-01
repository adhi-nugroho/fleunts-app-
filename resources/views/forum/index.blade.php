<x-app-layout title="Forum" subtitle="Diskusi bahasa Inggris bareng murid, guru, dan moderator.">
    <div class="space-y-3">
        @forelse ($categories as $category)
            <a wire:navigate href="{{ route('forum.category', $category->slug) }}"
                class="flex items-center gap-4 rounded-2xl border border-stone-200 bg-white p-4 transition-colors hover:border-blue-200 sm:p-5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-blue-800/10 text-blue-900">
                    <x-fa name="comments" class="size-5" />
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block font-bold leading-snug">{{ $category->name }}</span>
                    <span class="mt-0.5 block text-xs text-stone-500">{{ $category->threads_count }} thread</span>
                </span>
                <x-fa name="chevron-right" class="size-4 shrink-0 text-stone-300" />
            </a>
        @empty
            <x-empty-state title="Belum ada kategori" message="Kategori forum akan muncul di sini setelah ditambahkan."
                icon="comments" />
        @endforelse
    </div>

</x-app-layout>

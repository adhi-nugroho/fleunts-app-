<x-admin-layout title="Kelola forum" subtitle="Kategori resmi tempat siswa berdiskusi">

    @if (session('status'))
        <p class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700"
            role="status">
            {{ session('status') }}
        </p>
    @endif

    <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_320px]">

        <section class="overflow-hidden rounded-2xl border border-stone-200 bg-brand-milk"
            aria-labelledby="categories-heading">
            <div class="flex items-center justify-between border-b border-stone-200 px-5 py-4">
                <h2 id="categories-heading" class="text-base font-bold">Kategori forum</h2>
                <span
                    class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-semibold tabular-nums text-stone-600">{{ $categories->count() }}</span>
            </div>

            <ul class="divide-y divide-stone-100">
                @forelse ($categories as $category)
                    <li class="flex items-center gap-3 px-5 py-3.5">
                        <span
                            class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand-orange/10 text-xs font-bold uppercase text-brand-orange-800">{{ substr($category->name, 0, 2) }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $category->name }}</p>
                            <p class="truncate text-xs text-stone-500">/{{ $category->slug }}</p>
                        </div>
                        <span
                            class="shrink-0 rounded-full bg-stone-100 px-2.5 py-1 text-xs font-semibold tabular-nums text-stone-600">{{ $category->threads_count }}
                            topik</span>
                    </li>
                @empty
                    <li class="px-5 py-16 text-center">
                        <p class="text-sm font-semibold text-stone-700">Belum ada kategori</p>
                        <p class="mt-1 text-xs text-stone-500">Buat kategori pertama lewat form di samping.</p>
                    </li>
                @endforelse
            </ul>
        </section>

        <form method="POST" action="{{ route('admin.forum.store') }}"
            class="self-start space-y-4 rounded-2xl border border-stone-200 bg-brand-milk p-6">
            @csrf
            <div>
                <h2 class="text-base font-bold">Kategori baru</h2>
                <p class="mt-1 text-xs text-stone-500">Slug URL dibuat otomatis dari nama kategori.</p>
            </div>
            <div>
                <label for="name" class="text-sm font-bold">Nama kategori <span class="text-red-500">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                    placeholder="Weekly Forum"
                    class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-brand-milk px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                @error('name')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                class="w-full rounded-lg bg-brand-orange-800 px-5 py-2.5 text-sm font-semibold text-brand-milk hover:bg-brand-orange-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                Buat kategori
            </button>
        </form>
    </div>

</x-admin-layout>

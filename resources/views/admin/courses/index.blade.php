<x-admin-layout title="Kelola kursus" :subtitle="$courses->total() . ' kursus terdaftar'">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="max-w-prose text-sm text-stone-600">Semua kursus dari program E-Learning. Level dan rekomendasi CEFR
            tampil di card kursus siswa.</p>
        <a href="{{ route('admin.courses.create') }}"
            class="inline-flex items-center gap-1.5 rounded-xl bg-brand-orange-800 px-4 py-2.5 text-sm font-semibold text-brand-milk hover:bg-brand-orange-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
            <x-ui.fa name="plus" class="size-4" />
            Tambah kursus
        </a>
    </div>

    @if (session('status'))
        <p class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700"
            role="status">
            {{ session('status') }}
        </p>
    @endif

    <div class="mt-5 overflow-hidden rounded-2xl border border-stone-200 bg-brand-milk">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="border-b border-stone-200 bg-stone-100/60 text-[11px] uppercase tracking-wide text-stone-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Kursus</th>
                        <th class="px-5 py-3 font-semibold">Level</th>
                        <th class="px-5 py-3 font-semibold">Tutor</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-white/60">
                            <td class="px-5 py-4">
                                <p class="font-semibold">{{ $course->title }}</p>
                                <p class="mt-0.5 text-xs text-stone-500">{{ $course->program->name }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    <span
                                        class="rounded-md bg-stone-200/80 px-2 py-0.5 text-xs font-semibold text-stone-700">{{ $course->level }}</span>
                                    <span
                                        class="rounded-md bg-brand-orange/10 px-2 py-0.5 text-xs font-bold text-brand-orange-800">CEFR
                                        {{ $course->cefr }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-stone-600">{{ $course->tutor }}</td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('admin.courses.edit', $course) }}" title="Edit kursus"
                                        aria-label="Edit {{ $course->title }}"
                                        class="grid size-9 place-items-center rounded-lg text-stone-500 hover:bg-white hover:text-stone-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                                        <x-ui.fa name="pencil-square" class="size-4" />
                                    </a>
                                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                                        onsubmit="return confirm('Hapus kursus ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus kursus"
                                            aria-label="Hapus {{ $course->title }}"
                                            class="grid size-9 place-items-center rounded-lg text-stone-500 hover:bg-red-50 hover:text-red-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                            <x-ui.fa name="trash" class="size-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-16 text-center">
                                <p class="text-sm font-semibold text-stone-700">Belum ada kursus</p>
                                <p class="mt-1 text-xs text-stone-500">Tambahkan kursus pertama lewat tombol di atas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($courses->hasPages())
            <div class="border-t border-stone-200 px-5 py-3">{{ $courses->links() }}</div>
        @endif
    </div>

</x-admin-layout>

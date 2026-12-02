<x-admin-layout :title="$heading" subtitle="Level kursus dan rekomendasi CEFR tampil di card kursus siswa">

    <a href="{{ route('admin.courses.index') }}"
        class="inline-flex items-center gap-1.5 text-sm font-semibold text-stone-600 hover:text-stone-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
        <x-ui.fa name="arrow-left" class="size-4" />
        Kembali ke daftar kursus
    </a>

    <form method="POST" action="{{ $action }}"
        class="mt-4 max-w-3xl overflow-hidden rounded-2xl border border-stone-200 bg-brand-milk">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        <div class="border-b border-stone-200 px-6 py-4">
            <h2 class="text-base font-bold">Informasi kursus</h2>
        </div>

        <div class="space-y-5 p-6">
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="program_id" class="text-sm font-bold">Program <span class="text-red-500">*</span></label>
                    <select id="program_id" name="program_id" required
                        class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-brand-milk px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}" @selected(old('program_id', $course->program_id) == $program->id)>
                                {{ $program->name }}</option>
                        @endforeach
                    </select>
                    @error('program_id')
                        <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="tutor" class="text-sm font-bold">Tutor <span class="text-red-500">*</span></label>
                    <input id="tutor" name="tutor" type="text" value="{{ old('tutor', $course->tutor) }}" required
                        placeholder="Ms. Sarah"
                        class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-brand-milk px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                    @error('tutor')
                        <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="title" class="text-sm font-bold">Judul kursus <span class="text-red-500">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $course->title) }}" required
                    placeholder="Bahasa Inggris untuk Percakapan Sehari-hari"
                    class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-brand-milk px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                @error('title')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="level" class="text-sm font-bold">Level kursus <span class="text-red-500">*</span></label>
                    <select id="level" name="level" required
                        class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-brand-milk px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                        @foreach (['Dasar', 'Menengah', 'Lanjutan'] as $level)
                            <option value="{{ $level }}" @selected(old('level', $course->level) === $level)>{{ $level }}
                            </option>
                        @endforeach
                    </select>
                    @error('level')
                        <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="cefr" class="text-sm font-bold">Rekomendasi level CEFR <span
                            class="text-red-500">*</span></label>
                    <select id="cefr" name="cefr" required
                        class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-brand-milk px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                        @foreach (['A1', 'A2', 'B1', 'B2', 'C1', 'C2'] as $cefr)
                            <option value="{{ $cefr }}" @selected(old('cefr', $course->cefr) === $cefr)>{{ $cefr }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-xs text-stone-500">Kemampuan Bahasa Inggris minimum yang disarankan.</p>
                    @error('cefr')
                        <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="text-sm font-bold">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                    placeholder="Ringkasan singkat isi kursus dan target pembelajarannya."
                    class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-brand-milk px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">{{ old('description', $course->description) }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex flex-wrap justify-end gap-2 border-t border-stone-200 px-6 py-4">
            <a href="{{ route('admin.courses.index') }}"
                class="rounded-lg border border-stone-300 px-5 py-2.5 text-sm font-semibold text-stone-700 hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Batal</a>
            <button type="submit"
                class="rounded-lg bg-brand-orange-800 px-5 py-2.5 text-sm font-semibold text-brand-milk hover:bg-brand-orange-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                {{ $method === 'POST' ? 'Simpan kursus' : 'Simpan perubahan' }}
            </button>
        </div>
    </form>

</x-admin-layout>

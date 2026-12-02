@php($attempts = $item['attempts'])
@php($remaining = max(0, $item['max_attempts'] - count($attempts)))

<div class="space-y-5">
    <article class="rounded-2xl border border-stone-200 bg-brand-milk p-5 sm:p-6">
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <span class="rounded-full bg-stone-100 px-2.5 py-1 text-stone-600">Kuis</span>
            <span class="text-stone-500">{{ $item['duration'] }}</span>
        </div>

        <h2 class="mt-3 text-xl font-extrabold tracking-tight sm:text-2xl">{{ $item['title'] }}</h2>
        <p class="mt-2 max-w-prose text-sm leading-relaxed text-stone-600">Baca aturan di bawah dulu, ya. Setelah
            kuis dibuka, timer langsung berjalan.</p>

        <dl class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="rounded-xl bg-stone-50 p-3">
                <dt class="text-xs font-semibold text-stone-500">Jumlah soal</dt>
                <dd class="mt-0.5 text-lg font-bold tabular-nums">{{ $item['questions'] }}</dd>
            </div>
            <div class="rounded-xl bg-stone-50 p-3">
                <dt class="text-xs font-semibold text-stone-500">Durasi</dt>
                <dd class="mt-0.5 text-lg font-bold">{{ $item['duration'] }}</dd>
            </div>
            <div class="rounded-xl bg-stone-50 p-3">
                <dt class="text-xs font-semibold text-stone-500">Nilai lulus</dt>
                <dd class="mt-0.5 text-lg font-bold tabular-nums">{{ $item['passing'] }}</dd>
            </div>
            <div class="rounded-xl bg-stone-50 p-3">
                <dt class="text-xs font-semibold text-stone-500">Sisa percobaan</dt>
                <dd class="mt-0.5 text-lg font-bold tabular-nums">{{ $remaining }} dari {{ $item['max_attempts'] }}</dd>
            </div>
        </dl>

        <ul class="mt-4 list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-stone-600">
            <li>Kuis bisa dikerjakan maksimal {{ $item['max_attempts'] }} kali. Nilai terbaik yang dipakai.</li>
            <li>Timer berjalan sejak kuis dibuka dan tidak berhenti walau halaman ditutup.</li>
            <li>Skor {{ $item['passing'] }} atau lebih dianggap lulus.</li>
            <li>Jawaban tidak bisa diubah setelah dikirim.</li>
        </ul>

        <a href="#"
            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-brand-orange-700 px-4 py-2.5 text-sm font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
            <x-ui.fa :name="count($attempts) ? 'arrow-path' : 'pencil-square'" class="size-4" />
            {{ count($attempts) ? 'Ambil ulang kuis' : 'Kerjakan kuis' }}
        </a>
        <p class="mt-2 text-xs text-stone-400">Layar soal belum dibuat. Tombol ini masih penanda UI.</p>
    </article>

    <section aria-labelledby="riwayat-heading">
        <h3 id="riwayat-heading" class="text-sm font-bold">Riwayat percobaan</h3>

        @if (count($attempts) === 0)
            <p class="mt-2 rounded-xl border border-dashed border-stone-300 p-4 text-sm text-stone-500">
                Belum ada percobaan. Setelah kuis dikerjakan, hasilnya muncul di sini.
            </p>
        @else
            <div class="mt-2 overflow-hidden rounded-xl border border-stone-200 bg-brand-milk">
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 text-xs uppercase tracking-wider text-stone-500">
                        <tr>
                            <th scope="col" class="px-4 py-2 font-semibold">Tanggal</th>
                            <th scope="col" class="px-4 py-2 font-semibold">Skor</th>
                            <th scope="col" class="px-4 py-2 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($attempts as $attempt)
                            <tr>
                                <td class="px-4 py-2.5 text-stone-600">{{ $attempt['date'] }}</td>
                                <td class="px-4 py-2.5 font-bold tabular-nums">{{ $attempt['score'] }}</td>
                                <td class="px-4 py-2.5">
                                    <span
                                        class="inline-block rounded-full px-2.5 py-1 text-[11px] font-bold {{ $attempt['passed'] ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                        {{ $attempt['passed'] ? 'Lulus' : 'Belum lulus' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>

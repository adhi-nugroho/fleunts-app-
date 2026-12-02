<x-app-layout title="Akun saya">

    {{-- Kepala profil --}}
    <section class="overflow-hidden rounded-2xl bg-brand-orange-800 text-brand-milk" aria-labelledby="profile-name">
        <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:p-8">
            <div class="relative shrink-0">
                <span
                    class="grid size-24 place-items-center rounded-full bg-brand-milk text-3xl font-extrabold text-brand-milk/15 sm:size-28">AN</span>
                <button type="button"
                    class="absolute -bottom-1 -right-1 grid size-9 place-items-center rounded-full border-2 border-brand-orange-800 bg-brand-milk text-brand-orange-800 hover:bg-brand-orange/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-milk"
                    aria-label="Ubah foto profil">
                    <x-ui.fa name="pencil" class="size-4" />
                </button>
            </div>
            <div class="min-w-0">
                <h2 id="profile-name" class="text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $user['name'] }}
                </h2>
                <p class="mt-1 text-sm font-medium text-brand-milk/80">{{ $user['headline'] }}</p>
                <dl class="mt-3 space-y-1.5 text-sm text-brand-milk">
                    <div class="flex items-center gap-2">
                        <x-ui.fa name="bolt" class="size-4 shrink-0 text-amber-300" />
                        <dt class="sr-only">XP</dt>
                        <dd class="font-semibold">{{ number_format($user['xp'], 0, ',', '.') }} XP</dd>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-ui.fa name="circle-check" class="size-4 shrink-0 text-emerald-300" />
                        <dt class="sr-only">Bergabung</dt>
                        <dd>{{ $user['joined'] }}</dd>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-ui.fa name="location-dot" class="size-4 shrink-0 text-brand-milk/90" />
                        <dt class="sr-only">Lokasi</dt>
                        <dd>{{ $user['location'] }}</dd>
                    </div>
                </dl>
            </div>
        </div>
        <div class="border-t border-brand-milk px-6 py-4 sm:px-8">
            <h3 class="text-sm font-bold">Tentang saya</h3>
            <p class="mt-1 max-w-2xl text-sm leading-relaxed text-brand-milk">{{ $user['about'] }}</p>
        </div>
    </section>

    {{-- Tab statistik --}}
    <nav class="mt-6 flex gap-2 overflow-x-auto" aria-label="Statistik akun">
        @foreach ($tabs as $item)
            <a href="{{ route('account.show', ['tab' => $item['key']]) }}"
                @if ($tab === $item['key']) aria-current="page" @endif
                class="flex shrink-0 items-center gap-1.5 rounded-lg px-4 py-2 text-sm font-semibold text-brand-milk {{ $tab === $item['key'] ? 'bg-brand-orange-800' : 'bg-brand-orange-800/70 hover:bg-brand-orange-700' }} focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                {{ $item['label'] }}
                <span class="text-brand-milk/80">{{ $item['count'] }}</span>
            </a>
        @endforeach
    </nav>

    @if ($tab === 'kursus')
        {{-- Daftar kursus --}}
        <section class="mt-6 grid gap-4 sm:grid-cols-2" aria-label="Kursus yang diikuti">
            @forelse ($courses as $course)
                <article class="flex flex-col rounded-2xl border border-stone-200 bg-brand-milk p-5">
                    <p
                        class="inline-flex items-center gap-1.5 text-xs font-bold {{ $course['status'] === 'Lulus' ? 'text-emerald-600' : 'text-brand-orange-700' }}">
                        <x-ui.fa name="{{ $course['status'] === 'Lulus' ? 'circle-check' : 'spinner' }}"
                            class="size-4" />
                        {{ $course['status'] }}
                    </p>
                    <h3 class="mt-2 font-bold leading-snug">{{ $course['title'] }}</h3>
                    <p class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs font-medium text-stone-500">
                        <span class="inline-flex items-center gap-1.5"><x-ui.fa name="clock"
                                class="size-3.5" />{{ $course['hours'] }}</span>
                        <span class="inline-flex items-center gap-1.5"><x-ui.fa name="star"
                                class="size-3.5 text-amber-400" />{{ $course['rating'] }}</span>
                        <span class="inline-flex items-center gap-1.5"><x-ui.fa name="signal"
                                class="size-3.5" />{{ $course['level'] }}</span>
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-stone-600">{{ $course['description'] }}</p>
                    <div class="mt-4 flex items-center gap-3">
                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-stone-100" role="progressbar"
                            aria-valuenow="{{ $course['progress'] }}" aria-valuemin="0" aria-valuemax="100"
                            aria-label="Progres {{ $course['title'] }}">
                            <div class="h-full rounded-full {{ $course['status'] === 'Lulus' ? 'bg-emerald-500' : 'bg-brand-orange-700' }}"
                                style="width: {{ $course['progress'] }}%"></div>
                        </div>
                        <span class="text-sm font-bold tabular-nums">{{ $course['progress'] }}%</span>
                    </div>
                    <a href="#"
                        class="mt-4 inline-block self-start rounded-lg {{ $course['status'] === 'Lulus' ? 'bg-emerald-500/10 text-emerald-700 hover:bg-emerald-500 hover:text-brand-milk/10' : 'bg-brand-orange/10 text-brand-orange-800 hover:bg-brand-orange-700 hover:text-brand-milk' }} px-4 py-2 text-sm font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">{{ $course['status'] === 'Lulus' ? 'Lihat sertifikat' : 'Lanjut belajar' }}</a>
                </article>
            @empty
                <p class="text-sm text-stone-500 sm:col-span-2">Belum ada kursus yang diikuti.</p>
            @endforelse
        </section>
    @elseif ($tab === 'event')
        <section class="mt-6" aria-label="Event yang diikuti">
            <x-ui.empty-state title="Belum ada event"
                message="Event speaking club dan try out yang kamu ikuti akan tercatat di sini." icon="calendar-days"
                actionLabel="Lihat event" actionHref="#" />
        </section>
    @endif

</x-app-layout>

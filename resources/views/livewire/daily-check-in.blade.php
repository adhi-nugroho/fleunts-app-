<aside aria-labelledby="checkin-heading">
    <h2 id="checkin-heading" class="text-lg font-bold tracking-tight">Daily check-in</h2>
    <div class="mt-4 rounded-2xl border border-brand-orange/30 bg-brand-orange/10 p-5 sm:p-6">
        <div class="flex items-center gap-3">
            <x-gamification.streak-flame :days="$streak" />
            <div>
                <p class="text-2xl font-extrabold tracking-tight text-stone-900">{{ $streak }} <span
                        class="text-sm font-medium text-stone-500">hari</span></p>
                <p class="text-xs text-stone-500">Runtutan belajarmu</p>
            </div>
        </div>
        <div class="mt-4 grid grid-cols-7 gap-1.5" role="list" aria-label="Check-in 7 hari terakhir">
            @foreach ($this->week as [$day, $done])
                <span role="listitem" class="flex flex-col items-center gap-1">
                    @if ($done)
                        <x-gamification.streak-day :streak="$streak" />
                    @else
                        <span
                            class="grid size-9 place-items-center rounded-full bg-brand-milk text-[11px] font-bold text-stone-400 ring-1 ring-stone-200">{{ $day }}</span>
                    @endif
                    <span class="text-[10px] font-bold text-stone-500">{{ $day }}</span>
                </span>
            @endforeach
        </div>
        @if ($checkedInToday)
            <p class="mt-5 rounded-xl bg-emerald-500/10 px-5 py-3 text-center text-sm font-bold text-emerald-700">Sudah
                check-in hari ini. Keren, streak naik jadi {{ $streak }} hari.</p>
        @else
            <button type="button" wire:click="checkIn"
                class="mt-5 w-full rounded-xl bg-brand-orange-700 px-5 py-3 text-sm font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Check-in
                hari ini</button>
        @endif
        <p class="mt-2.5 text-center text-xs text-stone-500">Check-in tiap hari biar streak tidak putus</p>
    </div>
</aside>

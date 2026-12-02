{{-- Panel brand halaman auth: login, lupa password, reset password. --}}
<div class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-stone-900 p-10 lg:flex">
    <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz" class="h-auto w-44">

    <div class="max-w-md">
        <h2 class="text-3xl leading-tight font-semibold text-brand-milk">
            Satu langkah kecil tiap hari, lama kelamaan lancar
        </h2>
        <p class="mt-3 text-sm text-stone-400">
            Lanjutkan progres belajarmu, jaga streak, dan capai target bahasa impianmu.
        </p>

        <div class="mt-8 rounded-2xl border border-brand-milk/10 bg-brand-milk p-5">
            <div class="flex items-center gap-3">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand-orange/15">
                    <x-ui.fa name="fire" class="size-6 text-brand-orange" />
                </span>
                <div>
                    <p class="text-2xl font-semibold tabular-nums text-brand-milk/5">
                        9 <span class="text-sm font-medium text-stone-400">hari</span>
                    </p>
                    <p class="text-xs text-stone-400">Runtutan belajar</p>
                </div>
            </div>

            <div class="mt-4 flex gap-1.5" aria-hidden="true">
                @foreach (range(1, 7) as $day)
                    <span @class([
                        'h-1.5 flex-1 rounded-full',
                        'bg-brand-orange' => $day < 7,
                        'bg-brand-milk' => $day === 7,
                    ])></span>
                @endforeach
            </div>
        </div>
    </div>

    <p class="text-xs text-stone-400">&copy; {{ date('Y') }} Fluentz</p>
</div>

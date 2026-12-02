<article class="rounded-2xl border border-stone-200 bg-brand-milk p-5 sm:p-6">
    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
        <span class="rounded-full bg-stone-100 px-2.5 py-1 text-stone-600">
            {{ $item['format'] === 'video' ? 'Video' : 'Bacaan' }}
        </span>
        <span class="text-stone-500">{{ $item['duration'] }}</span>
        @if (!empty($item['done']))
            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-emerald-700">
                <x-ui.fa name="check-circle" class="size-3.5" />
                Selesai
            </span>
        @endif
    </div>

    <h2 class="mt-3 text-xl font-extrabold tracking-tight sm:text-2xl">{{ $item['title'] }}</h2>

    <div class="mt-5 space-y-4 text-[15px] leading-relaxed text-stone-700">
        @if ($item['format'] === 'video')
            <video controls preload="metadata" @ended="selesai = true" class="w-full rounded-xl bg-black">
                <source src="{{ asset('assets/materi/' . $item['video']) }}" type="video/mp4">
            </video>
            <p class="text-xs text-stone-500">Video otomatis ditandai selesai setelah diputar habis, atau klik "Tandai
                selesai" di bawah.</p>
        @endif

        @foreach ($item['body'] as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach

        @if (!empty($item['tips']))
            <div class="rounded-xl bg-stone-50 p-4">
                <p class="text-sm font-bold text-stone-900">Tips</p>
                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-stone-600">
                    @foreach ($item['tips'] as $tip)
                        <li>{{ $tip }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-stone-100 pt-5">
        @if ($prev)
            <a href="{{ $prev['url'] }}" title="{{ $prev['title'] }}"
                class="inline-flex items-center gap-2 rounded-xl border border-stone-300 px-4 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                <x-ui.fa name="chevron-left" class="size-4" />
                Sebelumnya
            </a>
        @else
            <span></span>
        @endif

        <div class="flex flex-wrap items-center gap-2">
            <x-button type="button" @click="selesai = true" x-show="!selesai" x-cloak class="border-stone-300">
                <x-ui.fa name="check-circle" class="size-4" />
                Tandai selesai
            </x-button>

            <span x-show="selesai" x-cloak
                class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 px-3.5 py-2.5 text-sm font-semibold text-emerald-700">
                <x-ui.fa name="check-circle" class="size-4" />
                Materi selesai
            </span>

            @if ($next)
                <a href="{{ $next['url'] }}" :class="selesai ? '' : 'pointer-events-none opacity-40'"
                    :aria-disabled="!selesai" :tabindex="selesai ? 0 : -1" title="{{ $next['title'] }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand-orange-700 px-4 py-2.5 text-sm font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                    Selanjutnya
                    <x-ui.fa name="chevron-right" class="size-4" />
                </a>
            @endif
        </div>
    </div>
</article>

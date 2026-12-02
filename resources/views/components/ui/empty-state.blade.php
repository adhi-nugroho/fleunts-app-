<div
    class="grid items-center gap-6 rounded-2xl border border-stone-200 bg-brand-milk p-6 sm:grid-cols-2 sm:gap-8 sm:p-8">
    <div class="min-w-0 text-left">
        <p
            class="inline-block rounded-full bg-brand-orange/10 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-brand-orange-800">
            Kosong</p>
        <p class="mt-3 text-xl font-extrabold tracking-tight text-stone-900 sm:text-2xl">{{ $title }}</p>
        <p class="mt-1.5 max-w-sm text-sm leading-relaxed text-stone-500">{{ $message }}</p>
        @if ($actionLabel && $actionHref)
            <a href="{{ $actionHref }}"
                class="mt-5 inline-block rounded-xl bg-brand-orange-700 px-5 py-2.5 text-sm font-semibold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">{{ $actionLabel }}</a>
        @endif
    </div>
    <div class="overflow-hidden rounded-xl">
        <img src="{{ asset('assets/404.png') }}" alt="Ilustrasi {{ $title }}" class="h-auto w-full object-cover"
            loading="lazy">
    </div>
</div>

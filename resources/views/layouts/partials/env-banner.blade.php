@if (!app()->isProduction())
    <div class="flex shrink-0 items-center gap-2 bg-stone-900 px-3 py-1.5 text-[11px] font-semibold text-amber-200"
        role="status">
        <span class="h-4 w-8 shrink-0 rounded-sm bg-[repeating-linear-gradient(45deg,#fcd34d_0_5px,#111827_5px_10px)]"
            aria-hidden="true"></span>
        <span
            class="rounded bg-amber-300 px-1.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-stone-900">{{ app()->environment() }}</span>
        <p class="min-w-0 truncate">Bukan production. Data & aksi di sini bukan data sebenarnya.</p>
    </div>
@endif

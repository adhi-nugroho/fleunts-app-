@php($available = !empty($src) && file_exists(public_path($src)))

@if ($available)
    <audio controls preload="metadata" class="w-full">
        <source src="{{ asset($src) }}">
    </audio>
@else
    <div
        class="flex items-center gap-2 rounded-xl border border-dashed border-stone-300 bg-stone-50 px-3.5 py-3 text-xs font-semibold text-stone-500">
        <x-ui.fa name="speaker-wave" class="size-4" />
        Audio belum tersedia
    </div>
@endif

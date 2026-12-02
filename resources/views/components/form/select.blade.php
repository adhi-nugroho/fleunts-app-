@props(['name', 'options' => [], 'value' => '', 'placeholder' => 'Semua', 'autosubmit' => false])

@php($selectedLabel = $value !== '' && isset($options[$value]) ? $options[$value] : $placeholder)
@php($submit = $autosubmit ? ' $nextTick(() => $el.closest(\'form\').submit());' : '')

<div x-data="{ open: false, selected: '{{ $value }}', label: '{{ $selectedLabel }}', query: '' }"
    @click.outside="open = false; query = ''" @keydown.escape="open = false; query = ''"
    {{ $attributes->merge(['class' => 'relative']) }}>
    <input type="hidden" name="{{ $name }}" value="{{ $value }}" x-model="selected">

    <button type="button"
        @click="open = !open; query = ''; open && $nextTick(() => $refs.search.focus())" :aria-expanded="open"
        class="flex w-full items-center justify-between gap-2 rounded-xl border border-stone-300 bg-brand-milk py-2.5 pl-4 pr-3 text-left text-sm font-medium focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
        <span class="truncate" x-text="label">{{ $selectedLabel }}</span>
        <x-ui.fa name="chevron-down" class="size-4 shrink-0 text-stone-400 transition-transform"
            x-bind:class="open ? 'rotate-180' : ''" />
    </button>

    <div x-show="open" x-cloak
        class="absolute right-0 z-30 mt-1 w-full min-w-56 overflow-hidden rounded-xl border border-stone-200 bg-brand-milk shadow-xl">
        <div class="border-b border-stone-100 p-2">
            <input type="text" x-model="query" x-ref="search" placeholder="Cari program" aria-label="Cari program"
                class="w-full rounded-lg border border-stone-200 px-3 py-1.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
        </div>

        <div class="scrollbar-slim max-h-64 overflow-y-auto py-1">
            <button type="button"
                @click="selected = ''; label = '{{ $placeholder }}'; open = false;{!! $submit !!}"
                x-show="query === ''"
                class="flex w-full items-center justify-between gap-3 px-4 py-2 text-left text-sm text-stone-600 hover:bg-stone-50">
                <span>{{ $placeholder }}</span>
                <x-ui.fa name="check" class="size-4 shrink-0 text-brand-orange-800" x-show="selected === ''" />
            </button>

            @foreach ($options as $key => $option)
                <button type="button"
                    @click="selected = '{{ $key }}'; label = '{{ $option }}'; open = false;{!! $submit !!}"
                    x-show="query === '' || '{{ strtolower($option) }}'.includes(query.toLowerCase())"
                    class="flex w-full items-center justify-between gap-3 px-4 py-2 text-left text-sm text-stone-600 hover:bg-stone-50">
                    <span class="truncate">{{ $option }}</span>
                    <x-ui.fa name="check" class="size-4 shrink-0 text-brand-orange-800"
                        x-show="selected === '{{ $key }}'" />
                </button>
            @endforeach
        </div>
    </div>
</div>

@props(['title' => 'Admin', 'subtitle' => null])

@php
    $items = [
        ['label' => 'Kursus', 'route' => 'admin.courses.*', 'href' => route('admin.courses.index'), 'icon' => 'book-open'],
        ['label' => 'Forum', 'route' => 'admin.forum.*', 'href' => route('admin.forum.index'), 'icon' => 'comments'],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title . ' · Admin · ' . config('app.name', 'Fluentz') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="fixed inset-0 overflow-hidden bg-stone-900 p-0 font-sans text-stone-900 antialiased lg:p-3">
    <div class="flex h-full">

        <aside class="hidden w-64 shrink-0 flex-col bg-stone-900 lg:flex" aria-label="Navigasi admin">
            <div class="flex h-16 items-center gap-2.5 px-5">
                <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz" class="h-9 w-auto">
                <span
                    class="rounded-md bg-brand-orange/15 px-2 py-0.5 text-[11px] font-bold uppercase tracking-wide text-brand-orange">Admin</span>
            </div>

            <nav class="flex-1 space-y-1 px-3 py-4" aria-label="Menu admin">
                @foreach ($items as $item)
                    @php($active = request()->routeIs($item['route']))
                    <a href="{{ $item['href'] }}" @if ($active) aria-current="page" @endif
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm {{ $active ? 'bg-brand-milk font-semibold text-stone-900' : 'font-medium text-brand-milk/70 hover:bg-brand-milk/10 hover:text-brand-milk' }} focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                        <x-ui.fa :name="$item['icon']" class="size-5 shrink-0" />
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-brand-milk/10 p-4">
                <div class="flex items-center gap-3 px-1">
                    <span
                        class="grid size-10 shrink-0 place-items-center rounded-full bg-brand-milk/10 text-sm font-bold text-brand-milk">{{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-brand-milk">{{ auth()->user()?->name ?? 'Admin' }}</p>
                        <p class="truncate text-xs text-brand-milk/60">{{ auth()->user()?->email }}</p>
                    </div>
                </div>
                <a href="{{ route('home.index') }}"
                    class="mt-3 flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-semibold text-brand-milk/70 hover:bg-brand-milk/10 hover:text-brand-milk focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                    <x-ui.fa name="arrow-left" class="size-4 shrink-0" />
                    Kembali ke aplikasi
                </a>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col overflow-hidden bg-brand-milk lg:rounded-2xl">
            @include('layouts.partials.env-banner')

            <header class="sticky top-0 z-20 border-b border-stone-200/70 bg-brand-milk/90 px-5 pt-3 backdrop-blur sm:px-8 lg:px-10">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz" class="h-7 w-auto lg:hidden">
                    <div class="min-w-0">
                        <h1 class="truncate text-base font-bold sm:text-lg">{{ $title }}</h1>
                        @if ($subtitle)
                            <p class="truncate text-xs text-stone-500">{{ $subtitle }}</p>
                        @endif
                    </div>
                    <a href="{{ route('home.index') }}"
                        class="ml-auto inline-flex items-center gap-1.5 rounded-lg border border-stone-300 px-3 py-1.5 text-xs font-semibold text-stone-700 hover:bg-white lg:hidden">
                        <x-ui.fa name="arrow-left" class="size-3.5" />
                        Aplikasi
                    </a>
                </div>

                <nav class="mt-3 flex gap-1 overflow-x-auto pb-2 lg:hidden" aria-label="Menu admin">
                    @foreach ($items as $item)
                        @php($active = request()->routeIs($item['route']))
                        <a href="{{ $item['href'] }}" @if ($active) aria-current="page" @endif
                            class="flex shrink-0 items-center gap-2 rounded-lg px-3 py-1.5 text-sm font-semibold {{ $active ? 'bg-white text-stone-900 shadow-sm ring-1 ring-stone-200' : 'text-stone-600 hover:bg-white/60' }}">
                            <x-ui.fa :name="$item['icon']" class="size-4" />
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </header>

            <main class="flex-1 overflow-y-auto px-5 py-6 sm:px-8 lg:px-10">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>

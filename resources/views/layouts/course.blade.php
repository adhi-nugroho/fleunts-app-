<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $course['title'] }} · {{ config('app.name', 'Fluentz') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans antialiased fixed inset-0 overflow-hidden bg-stone-900 p-0 text-stone-900 lg:pt-3 lg:pr-3">
    <div x-data="{ syllabus: false }" @keydown.escape.window="syllabus = false" class="flex h-dvh">

        <aside class="hidden w-72 shrink-0 overflow-y-auto px-4 py-5 lg:block" aria-label="Silabus kursus">
            @include('courses.partials.syllabus')
        </aside>

        <div class="flex h-dvh flex-1 flex-col overflow-y-auto overflow-x-hidden overscroll-contain bg-brand-milk lg:rounded-t-2xl">
            @include('layouts.partials.env-banner')

            <header
                class="sticky top-0 z-20 flex items-center gap-2 border-b border-stone-200/70 bg-brand-milk/90 px-5 py-3 backdrop-blur sm:px-8 lg:px-10">
                <a href="{{ route('courses.index') }}"
                    class="flex min-w-0 items-center gap-2 rounded-lg text-sm font-bold text-stone-900 hover:text-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                    <x-ui.fa name="arrow-left" class="size-4 shrink-0" />
                    <span class="truncate">{{ $course['title'] }}</span>
                </a>

                <button type="button" @click="syllabus = true" aria-label="Buka silabus"
                    class="ml-auto grid shrink-0 place-items-center rounded-lg p-1.5 text-stone-600 hover:bg-stone-100 hover:text-stone-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange lg:hidden">
                    <x-ui.fa name="bars-3" class="size-5" />
                </button>
            </header>

            <main class="px-5 pt-6 pb-10 sm:px-8 lg:px-10">
                {{ $slot }}
            </main>
        </div>

        <div x-show="syllabus" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true"
            aria-label="Silabus kursus">
            <div x-show="syllabus" x-cloak x-transition.opacity class="absolute inset-0 bg-stone-950/40"
                @click="syllabus = false"></div>
            <div x-show="syllabus" x-cloak x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="absolute inset-y-0 left-0 w-72 max-w-[85vw] overflow-y-auto bg-stone-900 p-4 shadow-2xl">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-bold text-brand-milk">Silabus</p>
                    <button type="button" @click="syllabus = false" aria-label="Tutup silabus"
                        class="rounded-lg p-2 text-brand-milk/60 hover:bg-brand-milk/10 hover:text-brand-milk focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                        <x-ui.fa name="x-mark" class="size-5" />
                    </button>
                </div>
                <div class="mt-4">
                    @include('courses.partials.syllabus')
                </div>
            </div>
        </div>
    </div>

    @livewireScripts
</body>

</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ ($title ?? 'Katalog Kelas') . ' · ' . config('app.name', 'Fluentz') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-dvh bg-brand-milk font-sans text-stone-900 antialiased">
    @include('layouts.partials.env-banner')
    <header class="border-b border-stone-200">
        <div class="mx-auto flex h-16 max-w-7xl items-center gap-4 px-5 sm:px-8">
            <a href="{{ route('index') }}"
                class="flex shrink-0 items-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz" class="h-8 w-auto">
            </a>

            @auth
                <a href="{{ route('home.index') }}"
                    class="ml-auto inline-flex items-center gap-2 rounded-full bg-brand-orange-700 px-4 py-2 text-sm font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                    Beranda
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="ml-auto inline-flex items-center gap-2 rounded-full bg-brand-orange-700 px-4 py-2 text-sm font-bold text-brand-milk hover:bg-brand-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                    Login
                </a>
            @endauth
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-5 pt-10 pb-16 sm:px-8 sm:pt-12">
        {{ $slot }}
    </main>

    @livewireScripts
</body>

</html>

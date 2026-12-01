<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ ($title ?? 'Beranda') . ' · ' . config('app.name', 'Fluentz') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans antialiased fixed inset-0 overflow-hidden bg-stone-900 p-0 text-stone-900 lg:pt-3 lg:pr-3">
    <div x-data="{ othermenu: false }" class="min-h-screen lg:flex">

        @include('layouts.partials.sidebar')
        @include('layouts.partials.other-menu')

        <div
            class="h-dvh flex-1 flex-col overflow-y-auto overscroll-contain bg-stone-50 scrollbar-none lg:ml-64 lg:rounded-t-2xl [&::-webkit-scrollbar]:hidden">
            @include('layouts.partials.topbar')

            <main class="px-5 pt-7 pb-28 sm:px-8 lg:px-10 lg:pt-10 lg:pb-10">
                {{ $slot }}
            </main>
        </div>

        @include('layouts.partials.bottom-nav')
    </div>

    @livewireScripts
    <script>
        document.addEventListener('livewire:navigated', () => {
            document.body.classList.remove('othermenu-open');
            document.querySelectorAll('[x-data]').forEach((el) => {
                if (el.__x) {
                    el.__x.$data.othermenu = false;
                }
            });
        });
    </script>
</body>

</html>

<x-guest-layout>
    <div class="flex min-h-dvh">
        @include('layouts.partials.auth-aside')

        <main class="flex w-full flex-col justify-center px-5 py-12 sm:px-10 lg:w-1/2">
            <div class="mx-auto w-full max-w-md">
                <div class="lg:hidden">
                    <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz" class="w-44 h-auto">
                </div>

                <a href="{{ route('login') }}"
                    class="mt-8 inline-flex items-center gap-1.5 text-sm font-semibold text-stone-600 hover:text-brand-orange hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange lg:mt-0">
                    <x-ui.fa name="arrow-left" class="size-4" />
                    Kembali ke halaman masuk
                </a>

                <h1 class="mt-6 text-2xl font-bold tracking-tight">Lupa password?</h1>
                <p class="mt-1.5 text-sm text-stone-500">
                    Masukkan email yang terdaftar. Kami akan mengirim link untuk mengatur ulang password kamu.
                </p>

                <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5" novalidate>
                    @csrf

                    @if (session('status'))
                        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800"
                            role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div>
                        <x-form.label for="email">Email</x-form.label>
                        <x-form.input name="email" type="email" autocomplete="email" placeholder="nama@email.com" autofocus class="mt-2" />
                    </div>

                    <x-button type="submit" class="w-full bg-brand-orange-700 text-brand-milk hover:bg-brand-orange-800">
                        Kirim link reset
                    </x-button>
                </form>

                <p class="mt-8 text-sm text-stone-500">
                    Sudah ingat passwordnya?
                    <a href="{{ route('login') }}"
                        class="font-semibold text-stone-600 hover:text-brand-orange hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Masuk
                        di sini</a>
                </p>
            </div>
        </main>
    </div>
</x-guest-layout>

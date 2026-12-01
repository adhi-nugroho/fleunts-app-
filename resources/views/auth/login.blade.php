<x-guest-layout>
    <div class="flex min-h-dvh">
        @include('layouts.partials.auth-aside')

        <main class="flex w-full flex-col justify-center px-5 py-12 sm:px-10 lg:w-1/2">
            <div class="mx-auto w-full max-w-md">
                <div class="lg:hidden">
                    <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz" class="h-auto w-44">
                </div>

                <h1 class="mt-8 text-2xl font-semibold lg:mt-0">Masuk ke Fluentz</h1>
                <p class="mt-1.5 text-sm text-stone-500">Lanjutkan progres, jaga streak, dan kejar target belajarmu.</p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5" novalidate>
                    @csrf

                    @if (session('status'))
                        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800"
                            role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div>
                        <x-form.label for="email">Email</x-form.label>
                        <x-form.input name="email" type="email" autocomplete="email" placeholder="nama@email.com"
                            autofocus class="mt-2" />
                    </div>

                    <div x-data="{ show: false }">
                        <div class="flex items-baseline justify-between gap-4">
                            <x-form.label for="password">Password</x-form.label>
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-medium text-stone-600 underline-offset-2 hover:text-stone-900 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Lupa
                                password?</a>
                        </div>
                        <x-form.input name="password" type="password" autocomplete="current-password"
                            x-bind:type="show ? 'text' : 'password'" class="mt-2 pr-11">
                            <x-slot:trailing>
                                <x-button @click="show = !show"
                                    x-bind:aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                                    aria-label="Tampilkan password"
                                    class="absolute inset-y-0 right-0 bg-transparent px-3.5 text-stone-400 hover:bg-transparent hover:text-stone-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                                    <x-ui.fa name="eye" class="size-5" x-show="!show" x-cloak />
                                    <x-ui.fa name="eye-slash" class="size-5" x-show="show" x-cloak />
                                </x-button>
                            </x-slot:trailing>
                        </x-form.input>
                    </div>

                    <label class="flex items-center gap-2.5 text-sm font-medium text-stone-600">
                        <input type="checkbox" name="remember"
                            class="size-4 rounded border-stone-300 text-brand-orange focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">
                        Ingat saya
                    </label>

                    <x-button type="submit"
                        class="w-full bg-brand-orange-700 text-white hover:bg-brand-orange-800">
                        Masuk
                    </x-button>
                </form>

                <p class="mt-8 text-sm text-stone-500">
                    Baru di Fluentz? Akun dibuatkan oleh admin, hubungi pengelola kelasmu.
                </p>
            </div>
        </main>
    </div>
</x-guest-layout>

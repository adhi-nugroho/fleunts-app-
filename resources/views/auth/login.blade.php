<x-guest-layout>
    <div class="flex min-h-dvh">
        {{-- Panel brand --}}
        <div class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-stone-900 p-10 lg:flex">
            <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz" class="w-16 h-auto">
            <div>
                <h2 class="max-w-md text-3xl font-bold leading-tight text-white">
                    Satu langkah kecil tiap hari, lama kelamaan lancar.
                </h2>
                <p class="mt-3 max-w-sm text-sm text-stone-400">
                    Lanjutkan progres belajarmu, jaga streak, dan capai target bahasa impianmu.
                </p>
            </div>
            <p class="text-xs text-stone-600">&copy; {{ date('Y') }} Fluentz</p>
            <div class="pointer-events-none absolute -top-24 -right-24 size-96 rounded-full bg-blue-800/20 blur-3xl"
                aria-hidden="true"></div>
        </div>

        {{-- Form login --}}
        <main class="flex w-full flex-col justify-center px-5 py-12 sm:px-10 lg:w-1/2">
            <div class="mx-auto w-full max-w-md">
                <div class="lg:hidden">
                    <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz" class="w-16 h-auto">
                </div>

                <h1 class="mt-8 text-2xl font-bold tracking-tight lg:mt-0">Selamat datang kembali</h1>
                <p class="mt-1.5 text-sm text-stone-500">Masuk untuk melanjutkan belajarmu.</p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5" novalidate>
                    @csrf

                    @if ($errors->any())
                        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800"
                            role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div>
                        <label for="email" class="block text-sm font-semibold">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" required
                            value="{{ old('email') }}" autofocus
                            class="mt-2 block w-full rounded-xl border-stone-200 px-4 py-2.5 shadow-sm focus:border-blue-800 focus:ring-blue-800"
                            placeholder="nama@email.com">
                    </div>

                    <div x-data="{ show: false }">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-sm font-semibold">Password</label>
                            <a href="#"
                                class="text-xs font-semibold text-blue-900 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800">Lupa
                                password?</a>
                        </div>
                        <div class="relative mt-2">
                            <input id="password" name="password" required autocomplete="current-password"
                                x-data x-bind:type="show ? 'text' : 'password'"
                                class="block w-full rounded-xl border-stone-200 px-4 py-2.5 pr-11 shadow-sm focus:border-blue-800 focus:ring-blue-800"
                                placeholder="Password kamu">
                            <button type="button" @click="show = !show"
                                :aria-pressed="show" aria-label="Tampilkan password"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-stone-400 hover:text-stone-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800">
                                <x-fa name="eye" class="size-5" x-show="!show" x-cloak />
                                <x-fa name="eye-slash" class="size-5" x-show="show" x-cloak />
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center gap-2.5 text-sm font-medium text-stone-600">
                        <input type="checkbox" name="remember"
                            class="size-4 rounded border-stone-300 text-blue-800 focus:ring-blue-800">
                        Ingat saya
                    </label>

                    <button type="submit"
                        class="w-full rounded-xl bg-blue-800 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800">
                        Masuk
                    </button>
                </form>

                <p class="mt-8 text-sm text-stone-500">
                    Belum punya akun?
                    <a href="#"
                        class="font-semibold text-blue-900 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800">Daftar
                        sekarang</a>
                </p>
            </div>
        </main>
    </div>
</x-guest-layout>

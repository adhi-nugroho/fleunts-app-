<x-guest-layout>
    <div class="flex min-h-dvh">
        @include('layouts.partials.auth-aside')

        <main class="flex w-full flex-col justify-center px-5 py-12 sm:px-10 lg:w-1/2">
            <div class="mx-auto w-full max-w-md">
                <div class="lg:hidden">
                    <img src="{{ asset('assets/logo.webp') }}" alt="Logo Fluentz" class="w-44 h-auto">
                </div>

                <h1 class="mt-8 text-2xl font-bold tracking-tight lg:mt-0">Atur ulang password</h1>
                <p class="mt-1.5 text-sm text-stone-500">
                    Buat password baru untuk akun <span class="font-semibold text-stone-700">{{ $email }}</span>.
                </p>

                <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-5" novalidate>
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div>
                        <x-form.label for="email">Email</x-form.label>
                        <x-form.input name="email" type="email" autocomplete="email" :value="$email" readonly class="mt-2 bg-stone-100 text-stone-600" />
                    </div>

                    <div>
                        <x-form.label for="password">Password baru</x-form.label>
                        <x-form.input name="password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter" autofocus class="mt-2" />
                    </div>

                    <div>
                        <x-form.label for="password_confirmation">Ulangi password baru</x-form.label>
                        <x-form.input name="password_confirmation" type="password" autocomplete="new-password" placeholder="Ketik ulang password baru" class="mt-2" />
                    </div>

                    <x-button type="submit" class="w-full bg-brand-orange-700 text-brand-milk hover:bg-brand-orange-800">
                        Simpan password baru
                    </x-button>
                </form>
            </div>
        </main>
    </div>
</x-guest-layout>

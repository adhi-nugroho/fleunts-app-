<x-app-layout title="Pengaturan">

    <h2 class="text-xl font-bold tracking-tight">Pengaturan</h2>

    <div class="mt-4 grid gap-6 lg:grid-cols-[220px_minmax(0,1fr)]">

        {{-- Sidebar pengaturan: sticky --}}
        <nav class="lg:sticky lg:top-20 lg:self-start" aria-label="Menu pengaturan">
            <div class="flex gap-1 overflow-x-auto lg:flex-col lg:overflow-visible">
                @foreach ($tabs as $item)
                    <a href="{{ route('settings.show', ['tab' => $item['key']]) }}"
                        @if ($tab === $item['key']) aria-current="page" @endif
                        class="flex shrink-0 items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-semibold {{ $tab === $item['key'] ? 'bg-brand-milk text-stone-900 shadow-sm ring-1 ring-stone-200 lg:border-l-4 lg:border-amber-500 lg:rounded-l-none' : 'text-stone-500 hover:bg-brand-milk hover:text-stone-900' }} focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500">
                        <x-ui.fa :name="$item['icon']"
                            class="size-4 shrink-0 {{ $tab === $item['key'] ? 'text-amber-500' : '' }}" />
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>

        {{-- Konten --}}
        <div class="min-w-0 space-y-6">

            @if ($tab === 'profil')
                <section class="rounded-2xl border border-stone-200 bg-brand-milk p-6"
                    aria-labelledby="profile-heading">
                    <h3 id="profile-heading" class="border-b border-stone-200 pb-3 text-base font-bold">Profil Pengguna
                    </h3>

                    <div class="mt-5">
                        <p class="text-sm font-bold">Foto Diri</p>
                        <div class="mt-2 flex items-start gap-4">
                            <span
                                class="grid size-20 shrink-0 place-items-center overflow-hidden rounded-lg bg-stone-200 text-stone-400">
                                <x-ui.fa name="user" class="size-10" />
                            </span>
                            <div>
                                <button type="button"
                                    class="rounded-lg bg-brand-orange-800 px-4 py-2 text-sm font-semibold text-brand-milk hover:bg-brand-orange-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Pilih
                                    Foto</button>
                                <p class="mt-2 max-w-xs text-xs text-stone-500">Gambar profil sebaiknya rasio 1:1 dan
                                    tidak lebih dari 2MB.</p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="#" class="mt-6 max-w-lg space-y-5">
                        @csrf
                        <div>
                            <label for="name" class="text-sm font-bold">Nama Lengkap <span
                                    class="text-red-500">*</span></label>
                            <input id="name" name="name" type="text" value="{{ $profile['name'] }}" required
                                class="mt-1.5 block w-full rounded-lg border border-stone-300 px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                        </div>
                        <div>
                            <label for="username" class="text-sm font-bold">Username <span
                                    class="text-red-500">*</span></label>
                            <input id="username" name="username" type="text" value="{{ $profile['username'] }}"
                                required
                                class="mt-1.5 block w-full rounded-lg border border-stone-300 px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                        </div>
                        <div>
                            <label for="email" class="text-sm font-bold">Email</label>
                            <input id="email" type="email" value="{{ $profile['email'] }}" disabled
                                class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-stone-100 px-3.5 py-2.5 text-sm text-stone-500">
                            <p class="mt-1.5 text-xs text-stone-500">Ubah alamat email lewat menu <a
                                    href="{{ route('settings.show', ['tab' => 'akun']) }}"
                                    class="font-semibold text-brand-orange-700 hover:underline">Akun</a>.</p>
                        </div>
                        <div>
                            <label for="headline" class="text-sm font-bold">Headline</label>
                            <input id="headline" name="headline" type="text" value="{{ $profile['headline'] }}"
                                class="mt-1.5 block w-full rounded-lg border border-stone-300 px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                            <p class="mt-1.5 text-xs text-stone-500">Contoh: English Learner, TOEFL 550, atau level
                                belajarmu.</p>
                        </div>
                        <button type="submit"
                            class="rounded-lg bg-brand-orange-800 px-5 py-2.5 text-sm font-semibold text-brand-milk hover:bg-brand-orange-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Simpan
                            Perubahan</button>
                    </form>
                </section>
            @endif

            @if ($tab === 'data-pribadi')
                <section class="rounded-2xl border border-stone-200 bg-brand-milk p-6"
                    aria-labelledby="personal-heading">
                    <h3 id="personal-heading" class="border-b border-stone-200 pb-3 text-base font-bold">Data Pribadi
                    </h3>

                    <form method="POST" action="#" class="mt-5 max-w-lg space-y-5">
                        @csrf
                        <div>
                            <label for="phone" class="text-sm font-bold">No. Telepon</label>
                            <div class="mt-1.5 flex">
                                <span
                                    class="inline-flex shrink-0 items-center gap-1.5 rounded-l-lg border border-r-0 border-stone-300 bg-stone-100 px-3 text-sm font-semibold">🇮🇩
                                    +62</span>
                                <input id="phone" name="phone" type="tel" value="{{ $personal['phone'] }}"
                                    class="block w-full rounded-r-lg border border-stone-300 px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                            </div>
                            <label class="mt-2.5 flex cursor-pointer items-start gap-2.5 text-sm text-stone-600">
                                <input type="checkbox"
                                    class="mt-0.5 size-4 rounded border-stone-300 accent-brand-orange-800">
                                Saya tertarik mendapatkan info kelas baru lewat no. telepon ini.
                            </label>
                        </div>
                        <div>
                            <label for="city_now" class="text-sm font-bold">Kota/Kabupaten saat ini <span
                                    class="text-red-500">*</span></label>
                            <select id="city_now" name="city_now" required
                                class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-brand-milk px-3.5 py-2.5 text-sm font-semibold focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                                <option>{{ $personal['city_now'] }}</option>
                            </select>
                            <p class="mt-1.5 text-xs text-stone-500">Isi dengan kota/kabupaten tempat tinggalmu saat
                                ini.</p>
                        </div>
                        <div>
                            <label for="birth_place" class="text-sm font-bold">Tempat Lahir</label>
                            <select id="birth_place" name="birth_place"
                                class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-brand-milk px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                                <option>{{ $personal['birth_place'] }}</option>
                            </select>
                        </div>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="birth_date" class="text-sm font-bold">Tanggal Lahir</label>
                                <input id="birth_date" name="birth_date" type="text"
                                    value="{{ $personal['birth_date'] }}" placeholder="DD-MM-YYYY"
                                    class="mt-1.5 block w-full rounded-lg border border-stone-300 px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                            </div>
                            <fieldset>
                                <legend class="text-sm font-bold">Jenis Kelamin</legend>
                                <div class="mt-2 space-y-2 text-sm">
                                    @foreach (['Laki-laki', 'Perempuan', 'Tidak menyebutkan'] as $g)
                                        <label class="flex cursor-pointer items-center gap-2.5">
                                            <input type="radio" name="gender" value="{{ $g }}"
                                                @checked($personal['gender'] === $g)
                                                class="size-4 border-stone-300 accent-brand-orange-800">
                                            {{ $g }}
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        </div>
                        <div>
                            <label for="education" class="text-sm font-bold">Pendidikan Terakhir</label>
                            <select id="education" name="education"
                                class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-brand-milk px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                                <option>{{ $personal['education'] }}</option>
                            </select>
                        </div>
                        <div>
                            <label for="job" class="text-sm font-bold">Pekerjaan/Profesi Saat Ini</label>
                            <select id="job" name="job"
                                class="mt-1.5 block w-full rounded-lg border border-stone-300 bg-brand-milk px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                                <option>{{ $personal['job'] }}</option>
                            </select>
                            <p class="mt-1.5 text-xs text-stone-500">Pilih pelajar jika masih sekolah atau kuliah.</p>
                        </div>
                        <button type="submit"
                            class="rounded-lg bg-brand-orange-800 px-5 py-2.5 text-sm font-semibold text-brand-milk hover:bg-brand-orange-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Simpan
                            Perubahan</button>
                    </form>
                </section>
            @endif

            @if ($tab === 'akun')
                <section class="rounded-2xl border border-stone-200 bg-brand-milk p-6"
                    aria-labelledby="email-main-heading">
                    <h3 id="email-main-heading" class="border-b border-stone-200 pb-3 text-base font-bold">Ubah email
                        utama</h3>
                    <p class="mt-3 text-sm text-stone-500">Email ini jadi prioritas utama buat login dan menerima
                        notifikasi dari Fluentz.</p>
                    <div class="mt-3 flex max-w-md">
                        <input type="email" value="adhin5045@gmail.com" disabled
                            class="w-full rounded-l-lg border border-stone-300 bg-stone-100 px-3.5 py-2.5 text-sm text-stone-500">
                        <button type="button"
                            class="shrink-0 rounded-r-lg border border-l-0 border-stone-300 px-3.5 text-stone-500 hover:bg-stone-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange"
                            aria-label="Ubah email">
                            <x-ui.fa name="pencil" class="size-4" />
                        </button>
                    </div>
                    <p class="mt-2 max-w-lg text-xs text-stone-500">Perubahan berlaku setelah verifikasi email baru.
                    </p>
                </section>

                <section class="rounded-2xl border border-stone-200 bg-brand-milk p-6"
                    aria-labelledby="password-heading">
                    <h3 id="password-heading" class="border-b border-stone-200 pb-3 text-base font-bold">Ubah Password
                    </h3>
                    <p class="mt-3 max-w-md rounded-lg bg-amber-100 px-4 py-2.5 text-sm font-medium text-amber-800">Isi
                        jika ingin mengubah password.</p>
                    <form method="POST" action="#" class="mt-4 max-w-md space-y-4" x-data="{ show1: false, show2: false }">
                        @csrf
                        <div>
                            <label for="password" class="text-sm font-bold">Password Baru <span
                                    class="text-red-500">*</span></label>
                            <div class="mt-1.5 flex">
                                <input id="password" name="password" :type="show1 ? 'text' : 'password'"
                                    placeholder="Masukkan password baru" required
                                    class="w-full rounded-l-lg border border-stone-300 px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                                <button type="button" @click="show1 = !show1"
                                    class="shrink-0 rounded-r-lg border border-l-0 border-stone-300 px-3.5 text-stone-500 hover:bg-stone-50"
                                    :aria-label="show1 ? 'Sembunyikan' : 'Tampilkan'">
                                    <x-ui.fa name="eye" class="size-4" />
                                </button>
                            </div>
                            <p class="mt-1.5 text-xs text-stone-500">Minimal 8 karakter, kombinasi huruf dan angka.</p>
                        </div>
                        <div>
                            <label for="password_confirmation" class="text-sm font-bold">Konfirmasi Password Baru
                                <span class="text-red-500">*</span></label>
                            <div class="mt-1.5 flex">
                                <input id="password_confirmation" name="password_confirmation"
                                    :type="show2 ? 'text' : 'password'" placeholder="Konfirmasi password" required
                                    class="w-full rounded-l-lg border border-stone-300 px-3.5 py-2.5 text-sm focus:border-brand-orange focus:outline-none focus:ring-1 focus:ring-brand-orange">
                                <button type="button" @click="show2 = !show2"
                                    class="shrink-0 rounded-r-lg border border-l-0 border-stone-300 px-3.5 text-stone-500 hover:bg-stone-50"
                                    :aria-label="show2 ? 'Sembunyikan' : 'Tampilkan'">
                                    <x-ui.fa name="eye" class="size-4" />
                                </button>
                            </div>
                        </div>
                        <button type="submit"
                            class="rounded-lg bg-brand-orange-800 px-5 py-2.5 text-sm font-semibold text-brand-milk hover:bg-brand-orange-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange">Simpan
                            Password</button>
                    </form>
                </section>
            @endif

            @if ($tab === 'academy')
                <section class="rounded-2xl border border-stone-200 bg-brand-milk p-6"
                    aria-labelledby="cert-name-heading">
                    <h3 id="cert-name-heading" class="border-b border-stone-200 pb-3 text-base font-bold">Verifikasi
                        Nama Sertifikat</h3>
                    <p class="mt-3 max-w-xl rounded-lg bg-amber-100 px-4 py-2.5 text-sm text-amber-800">Namamu sudah
                        terverifikasi dan tidak dapat diubah. Kalau ada kesalahan, <a href="#"
                            class="font-bold hover:underline">hubungi kami</a> sertakan dokumen identitas asli.</p>
                    <input type="text" value="ADHI NUGROHO" disabled
                        class="mt-3 w-full max-w-md rounded-lg border border-stone-300 bg-stone-100 px-3.5 py-2.5 text-sm font-semibold tracking-wide text-stone-600">
                </section>

                <section class="rounded-2xl border border-stone-200 bg-brand-milk p-6"
                    aria-labelledby="interest-heading">
                    <h3 id="interest-heading" class="border-b border-stone-200 pb-3 text-base font-bold">Minat Belajar
                    </h3>
                    <p class="mt-3 text-sm text-stone-500">Pilih minat biar kami bisa merekomendasikan kelas bahasa
                        Inggris yang tepat.</p>
                    <div class="mt-4 flex flex-wrap gap-2" role="group" aria-label="Pilihan minat belajar">
                        @foreach ($interests as $interest)
                            <button type="button"
                                class="flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold ring-1 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange {{ $interest['active'] ? 'bg-brand-orange-800 text-brand-milk ring-brand-orange-800' : 'bg-brand-milk text-stone-600 ring-stone-300 hover:ring-stone-400' }}">
                                <x-ui.fa :name="$interest['icon']" class="size-4" />
                                {{ $interest['label'] }}
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-3 text-xs text-stone-500">Bisa pilih lebih dari 1 minat.</p>
                </section>

                <section class="rounded-2xl border border-stone-200 bg-brand-milk p-6"
                    aria-labelledby="skill-heading">
                    <h3 id="skill-heading" class="border-b border-stone-200 pb-3 text-base font-bold">Skill yang
                        dikuasai</h3>
                    <div
                        class="mt-4 flex max-w-lg flex-wrap items-center gap-1.5 rounded-lg border border-stone-300 px-3 py-2">
                        @foreach (['speaking', 'listening', 'grammar'] as $skill)
                            <span
                                class="inline-flex items-center gap-1.5 rounded-md bg-stone-900 px-2.5 py-1 text-xs font-semibold text-brand-milk">{{ $skill }}<button
                                    type="button" class="hover:text-stone-300"
                                    aria-label="Hapus {{ $skill }}">×</button></span>
                        @endforeach
                        <input type="text" placeholder="Ketik skill, pisahkan koma"
                            class="min-w-32 flex-1 bg-transparent px-1 py-1 text-sm focus:outline-none">
                    </div>
                    <p class="mt-1.5 text-xs text-stone-500">Contoh: speaking, toefl, presentation.</p>
                </section>
            @endif

        </div>
    </div>

</x-app-layout>

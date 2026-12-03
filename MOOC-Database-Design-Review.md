# Review: MOOC-Database-Design.md

Catatan hasil pelajari `MOOC-Database-Design.md` (452 baris). Dokumen ini ringkasan, bukan pengganti dokumen aslinya. Semua rujukan bagian (`bagian 4.5`, `bagian 7`, dst.) mengacu ke file asli.

| | |
|---|---|
| Sumber | `MOOC-Database-Design.md` |
| Status dokumen asli | Keputusan produk final dari Din, 2026-12-02 |
| Skema SQL | Sudah ditulis dan diuji di MariaDB 10.4.32, belum dijalankan di DB dev/prod (12.0.2) |
| Scope review | Hanya file desain. Repo, SQL, dan kode belum dicek |

## 1. TL;DR

- Ada **6 tabel baru** (`mooc_course`, `mooc_package`, `mooc_chapter`, `mooc_question`, `mooc_enrollment`, `mooc_progress`) dan **1 enum lama diubah** (`m_voucher.jenis_transaksi` ditambah `mooc`).
- **Course = konten, package = unit jual 1:1** (harga ada di package), chapter = materi, enrollment = hak akses, progress = belajar. Tidak ada tabel order baru, pembayaran tetap lewat `t_tagihan`.
- Titik paling sensitif: **cabang `mooc` di `BillingPaymentService::markPaid`**. Urutan deploy wajib: SQL -> web (`markPaid`) -> admin -> aktifkan course. Kalau salah urutan, tagihan MOOC bisa masuk blok `else` dan mengubah registrasi kursus lain.
- Status "final" itu final di level skema. Di level operasional masih ada **8 asumsi di bagian 14**, plus beberapa "usulan" (1 voucher per tagihan, sertifikat setelah expired, YouTube).
- Skema diklaim sudah diuji di **MariaDB 10.4.32**, belum di **12.0.2** (versi dev). SQL-nya juga **tidak masuk Git** karena `database/*` di-ignore.

## 2. Peta isi dokumen

| Bagian | Isi |
|---|---|
| 1-2 | Ringkasan dan keputusan produk final |
| 3 | Diagram relasi dan alur pembayaran |
| 4 | Detail 6 tabel baru, satu per satu |
| 5 | Tabel lama yang dipakai dan yang diubah |
| 6 | Alur end-to-end: katalog, beli, voucher, gratis, voucher 100%, belajar, sertifikat, expired |
| 7 | Aturan bisnis dan rumus |
| 8 | Empat sumber video dan perlindungannya |
| 9 | Checklist keamanan sebelum merge |
| 10 | Dampak ke sistem lama dan urutan deploy |
| 11 | Usulan pembagian kerja dan test minimum |
| 12 | Query referensi |
| 13 | Cara menjalankan SQL, verifikasi, rollback |
| 14 | Asumsi yang perlu dikonfirmasi ke Din |
| 15 | Temuan bug lama di `markPaid` (`side_product`) |
| 16 | Glosarium |

Dokumen asli meminta bagian 1-7 dibaca sebelum menulis kode.

## 3. Yang harus diketahui

### 3.1 Model data

- 1 course = 1 package (`UNIQUE id_course`). Kalau nanti butuh multi-package, cukup drop index, tidak perlu migrasi data.
- Harga hanya di `mooc_package`: `price_full` (coret), `price_disc` (jual). `price_disc = 0` berarti gratis. Hemat dihitung saat tampil, tidak disimpan.
- `access_days NULL` = akses selamanya. Akses dicek dari `expires_at`, bukan status, dan **tidak ada cron**.
- Chapter maksimal 1 video + 1 kuis. Kuis pakai `mooc_question`, opsi jawaban JSON, bukan `t_quiz`. Tidak ada flag `has_quiz`; kuis dianggap ada kalau ada baris `mooc_question` aktif.
- Course, package, chapter **tidak dihapus**. Nonaktifkan lewat `status` / `is_active`. Chapter yang sudah punya progress tidak bisa dihapus karena FK.
- `m_register`, `m_paket`, dan `t_quiz*` tidak dipakai. Paket kelas (`m_paket`) tidak berhubungan dengan MOOC.

### 3.2 Pembayaran

- `t_tagihan` kategori `mooc`, `id_referensi = mooc_package.id`, `gateway_name` dari package. Kolom `t_tagihan` tidak boleh diubah, harus tetap murni.
- Voucher pakai `m_voucher`, `selected_product` CSV id package, validasi pakai `FIND_IN_SET` (bukan `LIKE`). Maksimal 1 voucher per tagihan (masih usulan).
- Voucher 100%: total jadi 0, panggil `markPaid`, batalkan transaksi PG pending. Perilaku `FinanceJournal` dengan total 0 belum diverifikasi.
- Course gratis: klaim langsung bikin enrollment, tanpa tagihan, tanpa jurnal, tanpa voucher. Tetap perlu rate limit.
- Enrollment dibuat **saat lunas atau klaim**, bukan saat checkout. `UNIQUE (id_account, id_course)`, perpanjangan update baris yang sama. `markPaid` sudah idempotent, unique jadi lapis kedua.
- Tagihan `waiting_payment` yang belum kedaluwarsa dipakai ulang untuk akun dan paket yang sama, jangan bikin tagihan baru tiap klik.
- Opsi transfer manual harus disembunyikan untuk `mooc`; hanya metode otomatis lewat PG.

### 3.3 Akses, progress, sertifikat

- Boleh akses = `status = 'active'` dan (`expires_at IS NULL` atau `expires_at > NOW()`). Cek wajib di server pada setiap endpoint video, kuis, chapter, bukan cuma di Blade.
- Progress per (enrollment, chapter), pakai upsert. Video heartbeat sekitar 10 detik, posisi tidak boleh mundur, 90% durasi = `video_done_at`. Kuis simpan `quiz_attempts`, `quiz_best_score`, `quiz_passed_at`; riwayat jawaban tidak disimpan.
- Chapter selesai = tidak ada video atau video selesai, DAN tidak ada soal aktif atau kuis lulus. Chapter teks-only diselesaikan lewat tombol "Tandai selesai".
- `progress_pct` = chapter selesai / chapter aktif. `final_score` = rata-rata best score. `completed_at` dan `cert_no` tidak dicabut walau admin menambah chapter baru.
- Sertifikat: `cert_no` unik, format usulan `FZ-MOOC-{YYYYMM}-{id enrollment 6 digit}`, PDF dirender saat diminta, tidak disimpan.
- Setelah kedaluwarsa murid melihat tombol "Perpanjang"; progress tetap tersimpan dan aturan perpanjangan ada di tabel 4.5.

### 3.4 Keamanan

- Anti-IDOR: jangan percaya `id_chapter` dari request; pastikan chapter itu milik course dari enrollment akun yang login.
- Jangan kirim `correct` dan `explanation` sebelum submit. Wajib ada test yang memeriksa JSON response.
- Rate limit heartbeat, `quiz/start`, `quiz/submit`, klaim gratis.
- Escape output admin. Kalau deskripsi boleh HTML, sanitasi dengan whitelist.
- Mass assignment: `id_account`, `status`, `cert_no`, `expires_at`, `id_package` hanya diisi eksplisit di service, jangan dari `$request->all()`.
- Uang selalu integer rupiah, tidak ada float.
- Transaksi + `lockForUpdate` + upsert untuk enrollment, progress, sertifikat.
- Callback ganda wajib dites: enrollment tidak dobel, masa akses tidak diperpanjang dua kali.
- Video: admin memasukkan ID atau URL, aplikasi mengekstrak dan memvalidasi ID, lalu hanya menyimpan ID. Jangan merakit `src` iframe dari teks bebas.

### 3.5 Operasional

- SQL dijalankan **manual oleh Din**, bukan agen. File SQL ada di `fluentz_web/database/seeders/sql/mooc_schema.sql`, tidak masuk Git.
- Deploy order: SQL -> web dengan cabang `mooc` di `markPaid` -> admin -> aktifkan course.
- Titik lain yang bercabang per kategori dan perlu dicek: `PaymentDetail`, `PaymentInfo`, `SelectPayment`, `PaymentController`, `PaymentRedirect`, `UploadPaymentConfirmation`, `FinanceJournal`.
- Dashboard order admin masih hard-code kategori, jadi pendapatan MOOC belum muncul sampai daftarnya ditambah.
- Voucher MOOC tidak tampil di halaman voucher kursus/ujian. Perlu halaman ketiga atau generalisasi halaman yang ada.
- `fluentz-exam-upgrade` tidak terdampak.
- Ada temuan lama: `side_product` juga jatuh ke blok `else` `markPaid`, perlu dicek terpisah.

## 4. Yang belum final

Dokumen sendiri menandai ini di bagian 14:

1. Satu video per chapter. Kalau butuh banyak, harus tambah `mooc_lesson`.
2. Urutan belajar bebas atau harus berurutan.
3. Sertifikat tetap bisa diunduh setelah akses kedaluwarsa (asumsi: ya).
4. Satu voucher per tagihan (asumsi: ya).
5. Desain dan isi sertifikat belum ada.
6. UI refund / pencabutan akses belum ada.
7. Akun pendapatan finance untuk kategori `mooc` belum ditentukan.
8. Tanpa riwayat jawaban kuis, hanya nilai terbaik dan jumlah percobaan.

Plus yang masih pending:

- Risiko YouTube unlisted.
- Angka rate limit.
- Test di MariaDB 12.0.2.
- Perilaku `FinanceJournal::postBillJournal` untuk tagihan total 0.

## 5. Ambigu yang ditemukan

### 5.1 Ngeblok, butuh jawaban sebelum ngoding

1. **Chapter teks-only.** Bagian 4.3 dan 7 bilang chapter tanpa video dan tanpa soal selesai lewat tombol "Tandai selesai". Tapi rumus di bagian 7, kalau dibaca literal, otomatis true untuk chapter tanpa video dan tanpa soal. Jadi `completed_at` chapter teks-only hanya boleh diisi oleh aksi tombol, dan rumus itu dianggap berlaku hanya untuk chapter yang punya video/kuis? Ini menentukan logika `syncChapterCompletion`.

2. **Status selesai setelah admin nambah chapter.** Bagian 4.5 bilang `completed_at` permanen dan UI tetap "Selesai" walau `progress_pct` di bawah 100. Tapi query di bagian 12 bilang "0 chapter aktif belum selesai = course selesai". Kalau query itu dipakai untuk ngecek, course jadi "belum selesai" lagi setelah chapter baru. Mana source of truth-nya? Saran: `completed_at` untuk status, query 12 cuma untuk kelayakan pertama kali.

3. **Jam expired mulai kapan.** Bagian 4.2 bilang `access_days` dihitung "sejak bayar atau klaim". Bagian 4.5 bilang `started_at` = "awal akses pertama", tapi baris baru `expires_at = NOW() + access_days` saat `markPaid`. Berarti expiry mulai dari bayar, bukan akses pertama. `started_at` diisi apa saat enrollment dibuat? Waktu bayar, atau waktu pertama buka course?

4. **Quiz timer.** `start` mengisi `quiz_started_at` kalau ada durasi. Kalau murid klik start lagi sebelum submit, timer reset atau lanjut sisa waktu? Ini bisa jadi celah unlimited time. Juga submit telat: `quiz_attempts` naik, `quiz_best_score` tidak berubah, `quiz_started_at` dikosongkan? Dokumen cuma bilang "ditolak dan tetap dihitung sebagai satu percobaan".

5. **Anti-curang heartbeat.** Formula di bagian 7 (`pos_baru <= pos_tersimpan + selisih waktu + 5 detik`) harus diterapkan di app sebelum upsert. SQL di bagian 12 cuma `GREATEST`, tidak punya cap lonjakan. Kalau request ditolak, `updated_at` jangan di-update, kan? Kalau iya, SQL 12 hanya boleh dipakai setelah validasi app, bukan sebagai satu-satunya guard.

### 5.2 Perlu konfirmasi, tapi bisa pakai default dokumen

6. **Revoke / refund.** `status = 'revoked'` disiapkan, tapi sertifikat yang sudah terbit dan `completed_at` ikut dicabut atau tetap? Dokumen cuma bilang progress dipertahankan saat re-aktif.

7. **Perpanjang saat course/package deactive.** Murid lama tetap bisa belajar kalau course `deactive`. Tapi tombol "Perpanjang" dan pembelian paket `deactive` boleh atau tidak? Tidak diatur.

8. **Update enrollment.** `source` dan `id_package` itu nilai terakhir. Saat klaim gratis atau perpanjang, selalu ditimpa? Kalau murid sudah bayar lalu harga turun jadi 0 dan dia klaim, `source` jadi `free`? `expires_at` ikut aturan paket gratis?

9. **Course tanpa chapter aktif.** `progress_pct = round(100 * selesai / aktif)` bisa bagi nol. Nilainya 0, 100, atau course langsung `completed_at`?

10. **FK dan timestamps.** `id_account` benar-benar FK ke `m_account` atau cuma kolom bigint? `created_at` / `updated_at` tidak didaftar di 4.1 sampai 4.6, padahal query 12 memakai `created_at` dan `updated_at` di `mooc_progress`. Konfirmasi semua tabel pakai timestamps.

### 5.3 Catatan implementasi

- `selected_product` kosong = semua paket, tapi `FIND_IN_SET('', ...)` hasilnya 0. Harus special-case.
- `gateway_name` `ENUM('ptpiawai')` itu nama rekening pencairan, bukan nama PG. Jangan dipakai untuk logika PG.
- Angka rate limit belum ditentukan.
- YouTube unlisted risk perlu keputusan Din.
- Test di MariaDB 12.0.2 belum ada.
- Query heartbeat di bagian 12 hanya menjaga posisi tidak mundur. Cap lonjakan tetap tanggung jawab aplikasi.

## 6. Pertanyaan terbuka

Prioritas 1-5, karena memengaruhi logika inti:

1. Chapter teks-only: wajib tombol atau otomatis selesai?
2. Setelah admin nambah chapter: status "Selesai" ikut `completed_at` atau hitungan chapter?
3. Jam expired mulai dari bayar/klaim atau akses pertama? `started_at` diisi kapan?
4. Quiz: `start` berulang reset timer? Submit telat menaikkan `quiz_attempts`?
5. Heartbeat: validasi lonjakan di app, dan `updated_at` tidak di-update saat request ditolak?

Prioritas 6-10 bisa dijawab sambil jalan:

6. Revoke/refund mencabut sertifikat atau tidak?
7. Perpanjang saat course/package deactive boleh atau tidak?
8. `source` dan `id_package` selalu ditimpa nilai terakhir?
9. Course tanpa chapter aktif: `progress_pct` berapa?
10. `id_account` FK atau bukan? Semua tabel pakai timestamps?

## 7. Catatan verifikasi

- Review ini murni dari dokumen. Repo `fluentz_web` / `fluentz_admin`, file SQL `mooc_schema.sql`, dan kode belum dicek.
- Skema baru diuji di MariaDB 10.4.32, belum di 12.0.2.
- Dokumen asli menyebut SQL tidak masuk Git, jadi salinan kanonik skema hanya ada di sisi Din.
- Dokumen asli melarang agen mengeksekusi DDL. SQL dijalankan manual oleh Din.

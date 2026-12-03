# MOOC (E-Learning) Fluentz: Desain Database dan Alur

Dokumen untuk tim yang mengerjakan fitur MOOC. Baca dari atas sampai bagian 7 sebelum menulis kode.

| | |
|---|---|
| Status | Keputusan produk final dari Din (2026-12-02). Skema SQL sudah ditulis dan diuji, belum dijalankan di DB dev/prod. |
| Repo | `fluentz_web` (katalog, beli, belajar, markPaid) dan `fluentz_admin` (kelola konten, harga, voucher). `fluentz-exam-upgrade` tidak terdampak. |
| File SQL | `fluentz_web/database/seeders/sql/mooc_schema.sql` (dijalankan manual oleh Din, tidak masuk Git karena `database/*` di-ignore) |
| Database | MariaDB 12.0.2 (dev), InnoDB, `utf8mb4_unicode_ci` |

## 1. Ringkasan

Murid membeli satu **course** (satu harga, boleh harga coret, boleh gratis). Course berisi banyak **chapter**. Setiap chapter punya video (opsional) dan kuis (opsional). Setelah semua chapter selesai dan semua kuis lulus (sesuai passing grade), murid mendapat sertifikat.

Pembelian memakai jalur pembayaran yang sudah ada (`t_tagihan`, `t_tagihan_detail`, `t_payment_transaction`, multi-PG). **Tidak ada tabel order baru.**

6 tabel baru, 1 tabel lama diubah (hanya menambah nilai enum):

| Tabel | Fungsi | Siapa menulis |
|---|---|---|
| `mooc_course` | Konten dan metadata course: nama, kategori, level rekomendasi, status | Admin |
| `mooc_package` | Master paket yang dijual: harga coret, harga jual, masa akses | Admin |
| `mooc_chapter` | Silabus: daftar chapter, video, pengaturan kuis | Admin |
| `mooc_question` | Soal kuis per chapter | Admin |
| `mooc_enrollment` | Hak akses murid ke course + status selesai + sertifikat | Sistem (saat lunas / klaim gratis) |
| `mooc_progress` | Progress murid per chapter: posisi video, nilai kuis | Sistem (saat murid belajar) |
| `m_voucher` (lama) | Tambah nilai enum `jenis_transaksi = 'mooc'` | Admin (form voucher) |

## 2. Keputusan produk (sudah final)

1. Satu course = satu harga. Di dalamnya banyak chapter.
2. Pembayaran hanya otomatis lewat PG. Tidak ada transfer manual.
3. Video bisa dari semua sumber: YouTube, Vimeo, Bunny, atau file unggahan sendiri.
4. Kuis memakai tabel baru (`mooc_question`), bukan `t_quiz`. Tidak setiap chapter punya kuis.
5. Masa paket boleh selamanya. Paket boleh gratis (harga 0).
6. Voucher memakai tabel `m_voucher` yang sekarang.
7. Paket belajar kelas (`m_paket`) dijual terpisah. **Tidak ada hubungan** antara MOOC dan paket kelas: membeli kelas tidak memberi akses MOOC, dan sebaliknya.
8. Murid hanya bisa mengakses course yang sudah dibeli atau diklaim (ada baris `mooc_enrollment` aktif).

Catatan desain: karena satu course hanya punya satu harga, `mooc_package` dibuat unik per course (`UNIQUE id_course`). Pemisahan tabel tetap dipertahankan atas permintaan Din: paket adalah unit yang dijual, dipilih di checkout, dan menjadi sasaran voucher (sama seperti `m_paket` untuk kursus), sedangkan course adalah konten. Kalau suatu hari butuh beberapa paket per course (misal 1 bulan dan selamanya), cukup `ALTER TABLE mooc_package DROP INDEX uq_mooc_package_course` dan ganti dengan index biasa. Tidak perlu migrasi data.

## 3. Diagram

```mermaid
erDiagram
    mooc_course ||--|| mooc_package : "dijual sebagai (1:1)"
    mooc_course ||--o{ mooc_chapter : "silabus"
    mooc_chapter ||--o{ mooc_question : "kuis (opsional)"
    mooc_course ||--o{ mooc_enrollment : "diakses lewat"
    mooc_package ||--o{ mooc_enrollment : "dibeli lewat"
    mooc_enrollment ||--o{ mooc_progress : "progress"
    mooc_chapter ||--o{ mooc_progress : "per chapter"
    mooc_enrollment }o--|| m_account : "id_account"
    mooc_enrollment }o--o| t_tagihan : "id_billing (pembayaran terakhir)"
    t_tagihan ||--o{ t_tagihan_detail : "id_billing"
    t_tagihan ||--o{ t_payment_transaction : "id_billing"
    m_voucher }o..o{ mooc_package : "selected_product (CSV id paket)"
```

Alur pembelian berbayar:

```mermaid
sequenceDiagram
    participant S as Murid
    participant W as fluentz_web
    participant PG as Duitku/DOKU/Xendit PG
    S->>W: pilih course, (opsional) pasang voucher
    W->>W: buat t_tagihan kategori 'mooc', id_referensi = mooc_package.id
    S->>PG: bayar (VA/QRIS/e-wallet/dst.)
    PG->>W: callback
    W->>W: BillingPaymentService::markPaid (cabang 'mooc')
    W->>W: buat / perbarui mooc_enrollment
    S->>W: buka course (cek enrollment aktif)
```

## 4. Tabel baru, satu per satu

### 4.1 `mooc_course`

Konten dan metadata course. **Tidak ada harga di sini** (harga ada di `mooc_package`).

| Kolom | Tipe | Arti |
|---|---|---|
| `id` | INT UNSIGNED PK | |
| `slug` | VARCHAR(160) UNIQUE | untuk URL katalog |
| `name` | VARCHAR(200) | nama course |
| `category` | VARCHAR(30) | salah satu dari: `active_english`, `fluentkidz`, `toefl_itp`, `toeic`, `duolingo`, `ielts_academic`, `ielts_general`, `toefl_ibt`, `pearson_pte`. Daftar ini dijaga di aplikasi (satu Enum PHP), bukan di database, supaya menambah kategori tidak perlu DDL. |
| `level_from`, `level_to` | ENUM A1..C2 | rekomendasi level kemahiran Bahasa Inggris (misal A2 sampai B1). Di-CHECK `level_from <= level_to`. |
| `description` | MEDIUMTEXT | deskripsi course |
| `thumbnail` | VARCHAR(255) | path gambar |
| `certificate` | TINYINT(1) | 1 = lulus semua chapter menghasilkan sertifikat |
| `status` | ENUM | `draft` (belum tampil), `active` (tampil dan bisa dibeli), `deactive` (disembunyikan; murid yang sudah punya akses tetap bisa belajar) |
| `sort_order` | SMALLINT | urutan di katalog |

Aturan:
- Course hanya muncul di katalog bila `status='active'` DAN paketnya `status='active'`.
- Course tidak dihapus dari database. Nonaktifkan lewat `status`.
- Kategori sengaja bukan tabel master dan bukan `m_program`: `m_program` tidak punya Duolingo, tidak memisah IELTS Academic dan General, dan menambah baris di sana akan mengotori daftar program pendaftaran kelas.

### 4.2 `mooc_package`

Master paket: yang dipilih di checkout, memuat harga, dan sasaran voucher.

| Kolom | Tipe | Arti |
|---|---|---|
| `id` | INT UNSIGNED PK | dipakai sebagai `t_tagihan.id_referensi` dan `m_voucher.selected_product` |
| `id_course` | INT UNSIGNED UNIQUE FK | satu course satu paket |
| `code` | VARCHAR(40) UNIQUE | kode paket, mis. `MOOC-TOEFLITP-01` |
| `name` | VARCHAR(200) | nama yang tampil di tagihan |
| `access_days` | SMALLINT UNSIGNED NULL | lama akses sejak bayar atau klaim. **NULL = selamanya.** |
| `price_full` | INT UNSIGNED | harga coret (rupiah) |
| `price_disc` | INT UNSIGNED | harga jual (rupiah). **0 = gratis.** |
| `gateway_name` | ENUM('ptpiawai') | nama rekening pencairan, **bukan nama PG**. Ikut pola `m_paket.gateway_name`. Jangan dipakai untuk logika PG. |
| `status` | ENUM | `active` / `deactive` |

Aturan:
- `price_disc <= price_full` (di-CHECK database). Kalau tidak ada harga coret, isi `price_full = price_disc`.
- Hemat dan persen diskon **dihitung saat tampil** (`price_full - price_disc`), tidak disimpan. (`m_paket.price_save` menyimpannya dan bisa tidak sinkron; jangan ditiru.)
- Uang selalu integer rupiah, tidak pernah float.
- Harga yang dibayar murid tersimpan di `t_tagihan` dan `t_tagihan_detail`. Mengubah harga paket tidak mengubah transaksi lama.
- Paket tidak dihapus, hanya dinonaktifkan.

### 4.3 `mooc_chapter`

Silabus course. Satu baris = satu chapter. Satu chapter punya **paling banyak satu video** dan **paling banyak satu kuis**.

| Kolom | Tipe | Arti |
|---|---|---|
| `id` | INT UNSIGNED PK | |
| `id_course` | INT UNSIGNED FK | |
| `title` | VARCHAR(200) | judul chapter |
| `description` | TEXT NULL | ringkasan materi |
| `video_provider` | VARCHAR(20) NULL | `youtube`, `vimeo`, `bunny`, `upload` (whitelist di aplikasi) |
| `video_ref` | VARCHAR(500) NULL | ID video di penyedia, atau path file bila `upload`. **Jangan simpan URL mentah dari input pengguna**; simpan ID hasil validasi (lihat bagian 8). |
| `duration_sec` | INT UNSIGNED NULL | durasi video. Aplikasi mewajibkan terisi bila ada video (dipakai menghitung 90%). |
| `quiz_passing_score` | TINYINT UNSIGNED, default 70 | nilai minimal kuis chapter ini, 0 sampai 100 |
| `quiz_duration_min` | SMALLINT UNSIGNED NULL | batas waktu kuis dalam menit. NULL = tanpa batas. |
| `sort_order` | SMALLINT UNSIGNED | urutan chapter |
| `is_active` | TINYINT(1) | 0 = disembunyikan |

Aturan:
- `video_provider` dan `video_ref` harus terisi bersamaan atau kosong bersamaan (di-CHECK).
- **Chapter punya kuis bila ada baris aktif di `mooc_question` untuk chapter itu.** Tidak ada flag `has_quiz`, supaya tidak bisa tidak sinkron.
- Chapter yang sudah punya progress murid **tidak boleh dihapus** (FK menolak). Sembunyikan dengan `is_active = 0`.
- Chapter tanpa video dan tanpa soal (hanya teks) diselesaikan murid dengan tombol "Tandai selesai".

### 4.4 `mooc_question`

Soal kuis per chapter. Pilihan jawaban disimpan sebagai JSON di kolom `options` (tidak ada tabel opsi).

| Kolom | Tipe | Arti |
|---|---|---|
| `id` | INT UNSIGNED PK | |
| `id_chapter` | INT UNSIGNED FK | |
| `type` | ENUM | `single` (satu jawaban benar) atau `multiple` (semua jawaban benar harus dipilih) |
| `question_text` | TEXT | teks soal |
| `options` | LONGTEXT (JSON, di-CHECK `JSON_VALID`) | lihat contoh |
| `explanation` | TEXT NULL | pembahasan, **hanya ditampilkan setelah kuis dikirim** |
| `sort_order` | SMALLINT UNSIGNED | |
| `is_active` | TINYINT(1) | |

Contoh `options`:

```json
[
  {"key": "a", "text": "He go",   "correct": false},
  {"key": "b", "text": "He goes", "correct": true}
]
```

Aturan:
- **Flag `correct` dan `explanation` tidak boleh pernah dikirim ke browser sebelum jawaban dikirim.** Buat DTO/Resource khusus untuk soal yang ke klien dan jangan pernah `toArray()` model langsung.
- Minimal 2 pilihan, minimal 1 `correct`. `single` tepat 1 `correct`. Validasi di form admin (database hanya mengecek JSON valid).
- Belum ada soal esai atau gambar/audio. Itu sengaja belum dibuat karena esai butuh penilaian manual.

### 4.5 `mooc_enrollment`

Hak akses murid ke course. **Baris dibuat saat lunas** (atau saat klaim course gratis), bukan saat checkout, sehingga tidak ada baris "pending" yatim dari tagihan yang tidak dibayar. Satu akun satu baris per course.

| Kolom | Tipe | Arti |
|---|---|---|
| `id` | BIGINT UNSIGNED PK | |
| `id_account` | BIGINT | `m_account.id` (bigint signed, sama dengan `m_account`) |
| `id_course` | INT UNSIGNED FK | |
| `id_package` | INT UNSIGNED FK | paket yang dibeli/diklaim terakhir |
| `source` | ENUM | `purchase` (lewat tagihan) atau `free` (klaim gratis) |
| `id_billing` | VARCHAR(50) NULL | `t_tagihan.id_billing` pembayaran terakhir. NULL untuk course gratis. |
| `status` | ENUM | `active` atau `revoked` (dicabut, misal refund). **Kedaluwarsa tidak disimpan di sini**, dihitung dari `expires_at`. |
| `started_at` | DATETIME | awal akses pertama |
| `expires_at` | DATETIME NULL | NULL = selamanya |
| `progress_pct` | TINYINT UNSIGNED | cache untuk daftar "Course Saya". Dihitung ulang di transaksi yang sama dengan penulisan progress. |
| `completed_at` | DATETIME NULL | terisi saat semua chapter aktif selesai |
| `final_score` | TINYINT UNSIGNED NULL | rata-rata nilai terbaik kuis. NULL bila course tanpa kuis. |
| `cert_no` | VARCHAR(40) UNIQUE NULL | nomor sertifikat |
| `cert_issued_at` | DATETIME NULL | |

Aturan:
- **Boleh akses** = ada baris dengan `status='active'` dan (`expires_at IS NULL` atau `expires_at > NOW()`). Cek ini wajib di server pada **setiap** endpoint video, kuis, dan chapter. Bukan hanya di Blade.
- `UNIQUE (id_account, id_course)`: pembelian ulang (perpanjangan) memperbarui baris yang sama, tidak membuat baris baru.
- Aturan perpanjangan saat lunas, pembelian paket `P` oleh akun yang sudah punya baris:

| Kondisi baris lama | `expires_at` baru |
|---|---|
| Tidak ada baris | baru: `NULL` bila `P.access_days IS NULL`, selain itu `NOW() + access_days` |
| Aktif, `expires_at` NULL (selamanya) | tetap NULL |
| Aktif, berbatas, `P` selamanya | NULL |
| Aktif, berbatas, `P` berbatas | `GREATEST(NOW(), expires_at lama) + access_days` |
| Sudah kedaluwarsa | `NOW() + access_days` (atau NULL bila `P` selamanya) |
| `revoked` | diaktifkan kembali: `status='active'`, `expires_at` dihitung seperti "tidak ada baris", progress lama dipertahankan |

- `completed_at` dan `cert_no` yang sudah terbit **tidak dicabut** walau admin menambah chapter baru. UI menampilkan "Selesai" bila `completed_at` terisi, `progress_pct` boleh tampil di bawah 100 setelah ada chapter baru.
- Sertifikat yang sudah terbit tetap bisa diunduh setelah akses kedaluwarsa (asumsi; konfirmasi ke Din bila perlu).

### 4.6 `mooc_progress`

Progress per (enrollment, chapter). Satu baris dibuat saat murid pertama kali menyentuh chapter.

| Kolom | Tipe | Arti |
|---|---|---|
| `id` | BIGINT UNSIGNED PK | |
| `id_enrollment` | BIGINT UNSIGNED FK (CASCADE) | |
| `id_chapter` | INT UNSIGNED FK | |
| `video_pos_sec` | INT UNSIGNED | posisi terjauh video. Dipakai untuk "lanjut nonton". |
| `video_done_at` | DATETIME NULL | terisi saat posisi >= 90% `duration_sec` |
| `quiz_started_at` | DATETIME NULL | awal percobaan kuis yang sedang berjalan (hanya untuk menegakkan batas waktu) |
| `quiz_attempts` | SMALLINT UNSIGNED | jumlah percobaan |
| `quiz_best_score` | TINYINT UNSIGNED NULL | nilai terbaik |
| `quiz_passed_at` | DATETIME NULL | terisi saat nilai >= `quiz_passing_score` |
| `completed_at` | DATETIME NULL | chapter selesai |

Aturan:
- `UNIQUE (id_enrollment, id_chapter)`. Penulisan memakai upsert (`INSERT ... ON DUPLICATE KEY UPDATE`) supaya request ganda tidak membuat baris dobel.
- Posisi video hanya boleh naik: `video_pos_sec = GREATEST(video_pos_sec, :baru)`.
- Riwayat tiap percobaan kuis **tidak disimpan**, hanya jumlah percobaan dan nilai terbaik. Cukup untuk sertifikat. Bila nanti perlu riwayat jawaban, tambahkan tabel `mooc_quiz_attempt`.

## 5. Tabel lama yang dipakai

| Tabel/komponen | Dipakai untuk | Yang diubah |
|---|---|---|
| `t_tagihan` | Satu baris per pembelian berbayar. `kategori='mooc'`, `id_referensi = mooc_package.id`, `gateway_name` dari paket, `total_tagihan` = harga jual dikurangi voucher. | **Tidak ada kolom diubah.** `t_tagihan` harus tetap murni. |
| `t_tagihan_detail` | Baris debet harga paket, baris kredit voucher (`kode_voucher` terisi), baris `payment_fee` bila fee ditanggung customer. | Tidak ada. |
| `t_payment_transaction`, `m_payment_gateway`, `m_payment_gateway_channel` | Transaksi PG (VA, QRIS, e-wallet, dst.) lewat `id_billing`. | Tidak ada. |
| `BillingPaymentService::markPaid` | Satu-satunya titik "lunas" untuk callback Duitku, DOKU, Xendit PG. | **Tambah cabang `kategori == 'mooc'`.** |
| `FinanceJournal::postBillJournal` | Jurnal keuangan otomatis saat lunas. | Perlu keputusan akun pendapatan untuk `mooc` (tanya tim finance). |
| `m_voucher` | Voucher MOOC. | Enum `jenis_transaksi` ditambah `'mooc'`. |
| `m_account` | Identitas murid (`id_account`). Nama murid di sertifikat diambil dari sini. | Tidak ada. |
| `m_register` | **Tidak dipakai.** Itu alur pendaftaran kelas (cabang, jadwal, pengajar). | |
| `t_quiz*` | **Tidak dipakai.** Itu kuis kelas dan tidak disentuh. | |

## 6. Alur end-to-end

### A. Katalog dan halaman course
Tampilkan course dengan `mooc_course.status='active'` dan paket `active`. Tampilkan nama, kategori, rekomendasi level (`A2 - B1`), harga coret dicoret, harga jual, hemat, dan **daftar chapter** (judul dan durasi) sebagai silabus. Video dan soal tidak boleh bisa diakses dari halaman ini.

### B. Beli (harga jual > 0)
1. Murid menekan Beli. Cek: course dan paket aktif; murid belum punya akses selamanya.
2. Buat `t_tagihan` lewat helper pembuat tagihan yang sudah ada (`BillHelper::createBill`), prefix id tagihan `MOOC`, `kategori='mooc'`, `id_referensi = mooc_package.id`. **Pakai ulang tagihan `waiting_payment` yang belum kedaluwarsa** untuk akun dan paket yang sama, jangan buat tagihan baru tiap klik.
3. Murid memilih metode bayar di halaman pembayaran yang sudah ada (multi-PG). Hanya metode otomatis. Opsi transfer manual harus disembunyikan untuk `mooc`.
4. PG memanggil callback, service PG memanggil `BillingPaymentService::markPaid`. Cabang `mooc` membuat atau memperbarui `mooc_enrollment` sesuai tabel perpanjangan di 4.5, di dalam transaksi yang sama dengan `markPaid`.
5. `markPaid` sudah idempotent (tagihan yang sudah `payment_complete` ditolak) dan `UNIQUE (id_account, id_course)` menjadi lapis kedua. Callback ganda tidak membuat enrollment ganda dan tidak memperpanjang dua kali.

### C. Voucher
- Admin membuat voucher dengan `jenis_transaksi='mooc'`. `selected_product` berisi CSV `mooc_package.id` (kosong = berlaku untuk semua paket MOOC).
- Validasi voucher MOOC mengikuti validasi voucher kursus di `PaymentDetail::addVoucher` (status, jadwal `valid_from`/`valid_until`, `limit`, `limit_user`, `min_spend`, `max_discount`, produk terpilih), dengan tiga perbedaan: filter `jenis_transaksi = 'mooc'`, cek `selected_product` dengan **`FIND_IN_SET`** (jangan `LIKE '%id%'` seperti `getVoucher`, karena id `1` ikut cocok dengan `11` dan `21`), dan maksimal **1 voucher per tagihan** (usulan; konfirmasi ke Din).
- Efek voucher: baris kredit di `t_tagihan_detail` dengan `kode_voucher`, `total_tagihan` dikurangi, dan `m_voucher.usage` naik. Pola penghitungan penggunaan per akun (`limit_user`) membaca `t_tagihan_detail.kode_voucher`, jadi baris itu wajib ada.
- Saran: jangan menyalin 400 baris logika voucher dari `PaymentDetail`. Ekstrak ke satu service (mis. `VoucherService::validate($jenis, ...)`) untuk MOOC. Merapikan kode kursus bukan bagian tugas ini.

### D. Course gratis (harga jual = 0)
Tidak membuat tagihan dan tidak lewat PG. Tombol "Klaim" memanggil satu action: dalam transaksi, buat atau perbarui `mooc_enrollment` dengan `source='free'`, `id_billing=NULL`, `expires_at` sesuai `access_days`. Beri rate limit. Karena tidak ada tagihan, tidak ada jurnal keuangan dan tidak ada voucher.

### E. Voucher 100% pada course berbayar
Total tagihan menjadi 0. Pola yang sudah ada: kursus dan ujian menandai tagihan lunas tanpa PG bila total 0. Untuk MOOC, panggil `BillingPaymentService::markPaid($id_billing)` (satu jalur), jangan menyalin logika inline seperti `PaymentDetail` kursus. Batalkan transaksi PG yang pending (`PaymentGatewayService::cancelPending`). Perlu dites: `FinanceJournal::postBillJournal` dengan total 0 (perilakunya belum diverifikasi).

### F. Belajar
- Halaman belajar: daftar chapter + status tiap chapter. Cek enrollment aktif di server.
- **Video:** browser mengirim heartbeat posisi tiap sekitar 10 detik ke endpoint server. Server menerapkan batas lonjakan (bagian 7). Saat posisi >= 90% `duration_sec`, isi `video_done_at`.
- **Kuis:** `start` (mengisi `quiz_started_at` bila ada batas waktu, mengembalikan soal tanpa flag `correct`) lalu `submit` (satu request berisi semua jawaban). Server menilai, menaikkan `quiz_attempts`, memperbarui `quiz_best_score` (ambil yang terbesar), dan mengisi `quiz_passed_at` bila lulus. Kuis boleh diulang tanpa batas.
- Setelah setiap perubahan, hitung ulang selesai-tidaknya chapter. Semua di satu transaksi dengan `lockForUpdate` pada baris `mooc_enrollment`.

### G. Selesai dan sertifikat
Bila semua chapter aktif selesai dan `completed_at` masih kosong: isi `completed_at`, hitung `final_score`, dan bila `mooc_course.certificate = 1` buat `cert_no` (format usulan `FZ-MOOC-{YYYYMM}-{id enrollment 6 digit}`) dan `cert_issued_at`. `UNIQUE cert_no` mencegah dobel. PDF sertifikat dirender saat diminta dari data enrollment (nama dari `m_account.name`, nama course, nilai, tanggal), tidak disimpan. Halaman verifikasi publik berdasarkan `cert_no` adalah tahap berikutnya.

### H. Kedaluwarsa
Tidak ada cron. Akses dicek dari `expires_at` setiap request. Setelah kedaluwarsa murid melihat tombol "Perpanjang" (beli lagi paket yang sama), aturannya di tabel 4.5. Progress tetap tersimpan.

## 7. Aturan bisnis dan rumus

- **Boleh akses:** `status='active' AND (expires_at IS NULL OR expires_at > NOW())`.
- **Chapter selesai** = (tidak ada video ATAU `video_done_at` terisi) DAN (tidak ada soal aktif ATAU `quiz_passed_at` terisi). Chapter tanpa video dan tanpa soal selesai lewat tombol "Tandai selesai".
- **Skor kuis** = `round(100 * jumlah soal benar / jumlah soal aktif)`. `single` benar bila pilihan sama dengan kunci. `multiple` benar bila himpunan pilihan **sama persis** dengan himpunan kunci (tidak ada nilai sebagian). Soal dan kunci dibaca dari database saat submit.
- **Batas waktu kuis:** bila `quiz_duration_min` terisi, submit yang datang setelah `quiz_started_at + durasi + 30 detik` ditolak dan tetap dihitung sebagai satu percobaan.
- **`progress_pct`** = `round(100 * chapter selesai / chapter aktif)`.
- **`final_score`** = `round(rata-rata quiz_best_score)` dari chapter yang punya kuis. NULL bila tidak ada kuis.
- **Anti-curang video:** server menerima posisi baru hanya bila `pos_baru <= pos_tersimpan + (sekarang - updated_at) + 5 detik`. Tujuannya mencegah satu request manual yang langsung melompat ke akhir video. Ini **tidak** bisa mencegah murid memutar video lalu tidak menontonnya; posisi dikirim oleh klien.
- **Hemat:** `price_full - price_disc`. **Persen:** `round(100 * hemat / price_full)`, tampil 0 bila `price_full = 0`.

## 8. Video: empat sumber

Buat satu antarmuka `VideoProvider` dengan satu implementasi per sumber (Strategy). Controller tidak boleh tahu detail sumbernya.

| Sumber | `video_ref` berisi | Cara memutar | Perlindungan |
|---|---|---|---|
| `youtube` | ID 11 karakter (`^[A-Za-z0-9_-]{11}$`) | iframe `youtube-nocookie.com/embed/{id}` | **Lemah.** Video unlisted bisa dibagikan lewat ID. Pakai hanya bila Din menerima risikonya. |
| `vimeo` | ID angka | iframe `player.vimeo.com/video/{id}` | Cukup bila privasi Vimeo diatur "hide from Vimeo" + batasi domain embed ke domain Fluentz. |
| `bunny` | GUID video | iframe/HLS dengan **URL bertoken berumur pendek** yang dibuat server | Baik, bila token signing Bunny diaktifkan. |
| `upload` | path file di storage privat | HTML5 `<video>` ke route server yang mengecek enrollment dan melayani Range request | Baik, tidak ada URL publik. |

Wajib:
- Admin memasukkan ID atau URL; aplikasi **mengekstrak dan memvalidasi ID** sesuai pola sumbernya, lalu hanya menyimpan ID. Jangan pernah merakit `src` iframe dari teks bebas.
- Bila aplikasi memasang Content-Security-Policy, batasi `frame-src` hanya ke domain penyedia yang dipakai.
- Untuk `upload`: validasi MIME dan ekstensi (mp4/webm), nama file acak, simpan di luar `public/`, sajikan lewat controller, jangan lewat URL storage publik.
- `duration_sec` wajib diisi admin (atau diambil dari API penyedia) bila ada video.

## 9. Checklist keamanan (wajib lulus sebelum merge)

- [ ] Setiap endpoint chapter/video/kuis memeriksa enrollment aktif untuk **akun yang login** dan memastikan chapter itu milik course dari enrollment tersebut (anti-IDOR: jangan percaya `id_chapter` dari request).
- [ ] Soal ke klien tanpa `correct` dan tanpa `explanation` sebelum submit. Ada test yang memeriksa respons JSON.
- [ ] Rate limit: heartbeat, `quiz/start`, `quiz/submit`, klaim gratis.
- [ ] Output teks dari admin (judul, deskripsi, soal) di-escape (`{{ }}`). Bila deskripsi boleh HTML, sanitasi dengan whitelist.
- [ ] Mass assignment: model memakai `$guarded` sesuai konvensi, tetapi kolom sensitif (`id_account`, `status`, `cert_no`, `expires_at`, `id_package`) hanya diisi eksplisit di service, **tidak pernah** dari `$request->all()`.
- [ ] Uang integer rupiah, tidak ada float.
- [ ] Penulisan enrollment, progress, dan sertifikat memakai transaksi + `lockForUpdate` + upsert.
- [ ] Callback ganda dites: enrollment tidak dobel dan masa akses tidak diperpanjang dua kali.

## 10. Dampak ke sistem yang ada dan urutan deploy

**Modul pembayaran adalah modul paling sensitif.**

- **Urutan deploy yang wajib:**
  1. Din menjalankan `mooc_schema.sql`.
  2. Deploy `fluentz_web` dengan cabang `mooc` di `markPaid` **sebelum** ada tagihan `mooc` yang bisa dibuat.
  3. Deploy `fluentz_admin` (kelola konten, harga, voucher).
  4. Aktifkan course (`status='active'`).
- **Kenapa urutan 2 penting:** tanpa cabang `mooc`, kategori `mooc` jatuh ke blok `else` di `markPaid` yang mencari `m_register` dengan `id_referensi` = id paket. Bila id itu kebetulan ada di `m_register` dengan `skema = 'full'`, registrasi kursus orang lain bisa ikut diubah. Letakkan cabang `mooc` **sebelum** blok `else`.
- **Tagihan pending dan callback dalam perjalanan:** tidak terdampak. `mooc` kategori baru, tagihan lama tidak berubah, dan callback tagihan lama tidak melewati cabang baru.
- **Rekonsiliasi dan disbursement:** `pg-finance`, penarikan, dan data settlement bekerja per `t_tagihan`, jadi transaksi MOOC ikut otomatis. Voucher 100% menghasilkan tagihan Rp 0 berstatus `not_settled` (sama seperti voucher 100% kursus; `markPaid` sudah mengisi status itu).
- **Titik lain yang bercabang per `kategori` dan perlu dicek:** `PaymentDetail`, `PaymentInfo`, `SelectPayment`, `PaymentController` (sekitar baris 316), `PaymentRedirect`, `UploadPaymentConfirmation`, `FinanceJournal`.
- **Laporan di `fluentz_admin`:** dashboard order memfilter `kategori` dengan daftar hard-code (contoh `OrderController`: `registrasi`, `perpanjang paket`, `ict`). Pendapatan MOOC **tidak akan muncul** di sana sampai daftarnya ditambah.
- **`fluentz-exam-upgrade`:** tidak terdampak. Voucher `mooc` tidak bocor ke kursus maupun ujian: `fluentz_web` (`PaymentDetail`, `PaymentInfo`, `Students/Extension/Form`) hard-code `course` dan `fluentz-exam-upgrade` (`PaymentDetail`, `PaymentInfo`, `Register/Payment`) hard-code `exam`.

## 11. Usulan pembagian kerja

Urutan yang disarankan, karena konten harus ada sebelum bisa dijual:

| Tahap | Repo | Pekerjaan |
|---|---|---|
| 0 | - | Din menjalankan `mooc_schema.sql`. Model Eloquent (`App\Models\Mooc\*`: `MoocCourse`, `MoocPackage`, `MoocChapter`, `MoocQuestion`, `MoocEnrollment`, `MoocProgress`) di kedua repo, `$guarded`. |
| 1 | `fluentz_admin` | CRUD course + paket (harga, masa akses, status), urutan chapter, input video (validasi ID per sumber), editor soal (validasi `options`), halaman voucher MOOC (lihat catatan di bawah tabel). |
| 2 | `fluentz_web` | **Cabang `mooc` di `markPaid` lebih dulu** + test. Lalu service enrollment (aturan perpanjangan 4.5). |
| 3 | `fluentz_web` | Katalog + halaman course, checkout (`createBill`), voucher MOOC, klaim gratis, penyesuaian halaman pembayaran untuk `mooc`. |
| 4 | `fluentz_web` | Halaman belajar: provider video, heartbeat, kuis, hitung selesai. |
| 5 | `fluentz_web` | Sertifikat PDF, "Course Saya", (opsional) verifikasi publik. |
| 6 | `fluentz_admin` | Laporan MOOC (pendapatan, enrollment, kelulusan), tambah `mooc` ke daftar `kategori` laporan order. |

Catatan voucher di `fluentz_admin`: voucher kursus dan ujian dikelola di halaman terpisah (`VoucherController` dan `VoucherExamController`), dan `VoucherDatatable` memfilter per `jenis_transaksi`. Voucher `mooc` tidak akan tampil di kedua halaman itu. Perlu halaman ketiga (controller, route, dan menu RBAC) atau menggeneralisasi halaman yang ada, plus cabang `mooc` di `Vouchers/Form.php` yang mendaftar `mooc_package` (cabang `course` mendaftar `m_paket`, cabang `exam` mendaftar `m_katalog_test`). `CronController` (sekitar baris 729) membuat voucher `course` otomatis; tidak terkait MOOC.

Test minimum (feature test, `Http::fake()` untuk PG):
1. Callback ganda untuk tagihan `mooc`: satu enrollment, masa akses tidak dobel.
2. Tabel perpanjangan 4.5: semua enam kondisi.
3. Paket gratis: klaim membuat enrollment tanpa tagihan; klaim dua kali tidak membuat baris dobel.
4. Voucher `mooc` tidak muncul di checkout kursus/ujian dan sebaliknya; `FIND_IN_SET` id 1 vs 11.
5. Voucher 100%: tagihan lunas lewat `markPaid`, enrollment terbuat, tidak ada transaksi PG tersisa.
6. Akses: tanpa enrollment, kedaluwarsa, `revoked`, dan chapter milik course lain semuanya ditolak server.
7. Kuis: `single`, `multiple` (harus persis), batas waktu, ulang, nilai terbaik, respons tanpa `correct`.
8. Heartbeat: lonjakan posisi ditolak, posisi tidak mundur, selesai di 90%.
9. Sertifikat: terbit sekali, `cert_no` unik, tidak terbit bila `certificate = 0`.

## 12. Query referensi

```sql
-- Katalog (course aktif + paket aktif + hemat)
SELECT c.id, c.slug, c.name, c.category, CONCAT(c.level_from,' - ',c.level_to) AS level,
       p.price_full, p.price_disc, (p.price_full - p.price_disc) AS hemat
FROM mooc_course c
JOIN mooc_package p ON p.id_course = c.id AND p.status = 'active'
WHERE c.status = 'active'
ORDER BY c.sort_order, c.id;

-- Boleh akses? (1 = boleh)
SELECT COUNT(*) FROM mooc_enrollment
WHERE id_account = :acc AND id_course = :course AND status = 'active'
  AND (expires_at IS NULL OR expires_at > NOW());

-- Heartbeat video (idempotent, posisi tidak mundur)
INSERT INTO mooc_progress (id_enrollment, id_chapter, video_pos_sec, created_at, updated_at)
VALUES (:enr, :ch, :pos, NOW(), NOW())
ON DUPLICATE KEY UPDATE video_pos_sec = GREATEST(video_pos_sec, VALUES(video_pos_sec)), updated_at = NOW();

-- Chapter aktif yang belum selesai (0 = course selesai)
SELECT COUNT(*) FROM mooc_chapter ch
LEFT JOIN mooc_progress pr ON pr.id_chapter = ch.id AND pr.id_enrollment = :enr
WHERE ch.id_course = :course AND ch.is_active = 1 AND pr.completed_at IS NULL;

-- Chapter ini punya kuis?
SELECT EXISTS(SELECT 1 FROM mooc_question WHERE id_chapter = :ch AND is_active = 1);
```

## 13. Menjalankan SQL, verifikasi, rollback

Dijalankan **manual oleh Din** (agen tidak mengeksekusi DDL). Urutan sudah benar dari atas ke bawah di `mooc_schema.sql`.

Dampak: 6 tabel baru kosong dan satu `ALTER` metadata pada `m_voucher` (54 baris di dev) dengan `ALGORITHM=INSTANT`, jadi tidak ada lock panjang. Statement akan **gagal**, bukan merebuild tabel, bila ternyata tidak bisa instan. Tidak ada kolom lama yang berubah.

Hasil uji: skema dijalankan di MariaDB 10.4.32 lokal (instance sementara, bukan DB Din) dengan tabel `m_voucher` tiruan. Semua tabel terbentuk, enum `m_voucher` menjadi `('course','exam','mooc')`, dan 19 skenario lolos sesuai harapan: setiap CHECK dan UNIQUE menolak data yang salah (level terbalik, harga jual lebih besar dari coret, paket kedua untuk course yang sama, video setengah terisi, passing score di atas 100, `options` bukan JSON, enrollment dan sertifikat ganda), FK menolak chapter yang punya progress untuk dihapus, hapus enrollment ikut menghapus progress-nya, upsert progress tidak memundurkan posisi, dan perhitungan perpanjangan akses benar. **Belum diuji di 12.0.2** (versi dev); fitur yang dipakai (CHECK, `JSON_VALID`, FK, `INSTANT`) semuanya ada di versi itu.

Verifikasi setelah dijalankan:

```sql
SHOW TABLES LIKE 'mooc_%';                              -- 6 baris
SHOW COLUMNS FROM m_voucher LIKE 'jenis_transaksi';     -- enum('course','exam','mooc')
SELECT table_name, engine, table_collation
FROM information_schema.tables
WHERE table_schema = DATABASE() AND table_name LIKE 'mooc_%';   -- InnoDB, utf8mb4_unicode_ci
```

Rollback (menghapus semua data MOOC; voucher `mooc` harus dihapus lebih dulu):

```sql
DROP TABLE mooc_progress;
DROP TABLE mooc_enrollment;
DROP TABLE mooc_question;
DROP TABLE mooc_chapter;
DROP TABLE mooc_package;
DROP TABLE mooc_course;
DELETE FROM m_voucher WHERE jenis_transaksi = 'mooc';   -- bila ada
ALTER TABLE m_voucher MODIFY jenis_transaksi ENUM('course','exam') NOT NULL;
```

## 14. Asumsi yang perlu dikonfirmasi ke Din sebelum tahap terkait

Tidak mengubah skema sekarang, tapi mengubah perilaku atau menambah tabel nanti:

1. **Satu video per chapter.** Bila satu chapter perlu beberapa video, harus ada tabel `mooc_lesson` di bawah chapter (migrasi data kecil). Lebih murah memecah menjadi beberapa chapter.
2. **Urutan belajar:** bebas, atau harus berurutan (chapter N terbuka setelah N-1 selesai)? Tidak ada dampak skema, hanya aturan di aplikasi.
3. **Sertifikat tetap bisa diunduh setelah akses kedaluwarsa** (asumsi: ya).
4. **Satu voucher per tagihan** (asumsi: ya, seperti perpanjangan paket kursus).
5. **Desain dan isi sertifikat** (logo, tanda tangan, nama pejabat) belum ada.
6. **Pencabutan akses / refund** belum punya UI. `status='revoked'` disiapkan, tapi prosedurnya (siapa, kapan) belum ditentukan.
7. **Akun finance:** akun pendapatan untuk kategori `mooc` di jurnal otomatis.
8. **Tanpa riwayat jawaban kuis** (hanya nilai terbaik dan jumlah percobaan). Bila dibutuhkan, tambah `mooc_quiz_attempt`.

## 15. Temuan terkait (bukan bagian MOOC, belum diverifikasi dampaknya)

`markPaid` punya blok `else` untuk semua kategori selain `registrasi`, `perpanjang paket`, `certificate_purchase`, `test`. Kategori `side_product` ikut jatuh ke sana, padahal `id_referensi`-nya adalah `m_register_product.id`. Blok itu mencari `m_register` dengan id yang sama dan, bila `skema = 'full'`, menjalankan `createCheckingData` untuk registrasi yang tidak berhubungan. Perlu dicek terpisah apakah pernah terjadi pada tagihan `side_product` yang sudah lunas. Karena tim akan membuka `markPaid` untuk cabang `mooc`, sekalian pastikan cabang baru diletakkan **di atas** blok `else`.

## 16. Glosarium

- **Course:** satu produk e-learning (konten). **Paket:** unit yang dijual dan dipilih di checkout (harga dan masa akses). **Chapter:** satu unit materi di dalam course. **Enrollment:** hak akses seorang murid ke satu course.
- **Harga coret:** `price_full`, ditampilkan dicoret. **Harga jual:** `price_disc`, yang dibayar murid.
- **PG / PJP:** payment gateway / penyedia jasa pembayaran (Duitku, DOKU, Xendit PG).
- **Idempotent:** diproses berkali-kali hasilnya sama dengan sekali.

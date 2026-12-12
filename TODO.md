# TODO — Sistem E-Voting BEM

Daftar progres, perbaikan bug, dan rencana pengembangan aplikasi **E-Voting BEM** (Laravel 12).

---

## 1. Fitur yang Sudah Selesai

- [x] **Autentikasi & Hak Akses**
  - [x] Login menggunakan `nim` dan `password` (`AuthController@login`)
  - [x] Penolakan login otomatis untuk mahasiswa yang sudah memilih (`has_voted = true`)
  - [x] Logout & invalidasi session (`AuthController@logout`)
  - [x] Middleware `IsAdmin` (`admin`) dan `EnsureHasNotVoted` (`belum_memilih`)
- [x] **Database & Model**
  - [x] Migrasi tabel `users` (`nim`, `name`, `password`, `role`, `has_voted`)
  - [x] Migrasi tabel `candidates` (`nomor_urut`, `ketua_name`, `wakil_name`, `photo`, `visi`, `misi`)
  - [x] Migrasi tabel `votes` (`user_id` unique, `candidate_id`)
  - [x] Migrasi tabel `election_settings` & `audit_logs`
  - [x] Seeder idempoten untuk Admin KPUM, contoh pemilih, pengaturan awal, dan `CandidateSeeder`
- [x] **Halaman Mahasiswa (Pemilih)**
  - [x] Portal login split-screen bertema kampus (`auth/login.blade.php`) & halaman ubah password (`auth/password.blade.php`)
  - [x] Dashboard profil paslon bertema kampus (`campus-bg.jpg`), efek *card hover* & *pop-out* foto saat diklik dengan visi-misi muncul dari bawah foto (`user/dashboard.blade.php`)
  - [x] Halaman bilik voting bertema kampus dengan pre-select `?paslon=ID`, modal konfirmasi kirim suara, dan proteksi mode pratinjau admin (`user/voting.blade.php`)
  - [x] Penyimpanan suara dalam `DB::transaction`, penguncian akun permanen, dan auto-logout (`VotingController@store`)
  - [x] Halaman bukti partisipasi / konfirmasi setelah voting (`user/thankyou.blade.php`)
- [x] **Panel Admin**
  - [x] Ringkasan statistik & tingkat partisipasi DPT (`admin/partials/stats.blade.php`)
  - [x] Grafik persentase suara, export CSV (Suara & DPT), dan cetak Berita Acara KPUM (`admin/report.blade.php`)
  - [x] Tambah, edit (modal), dan hapus kandidat termasuk upload & hapus foto (`AdminController`)
  - [x] Manajemen DPT lengkap (import CSV format SIAKAD `No.;NIM;Nama;Program Studi` maupun `nim,nama,kelas,jurusan,password`, unduh template, pilihan kelas termasuk `Reguler B` & jurusan Teknik Informatika / Sistem Informasi, pencarian & filter status, reset password, dan `Reset Vote`) (`AdminVoterController`)
  - [x] Penyajian foto kandidat melalui route media Laravel `/media/candidates/{filename}` agar bebas kendala symlink Apache XAMPP (`Candidate::photoUrl`)

---

## 2. Perbaikan Kode & Bug Ringan

- [x] **Hapus teks nyasar `[cite: 3]`** di `resources/views/user/voting.blade.php`.
- [x] **Bersihkan duplikasi `namespace App\Models;` dan `use`** di `app/Models/Vote.php`.
- [x] **Sesuaikan `database/factories/UserFactory.php`** agar memakai kolom `nim`, `role`, dan `has_voted`, serta tambah `CandidateFactory`.
- [x] **Perbaiki `tests/Feature/ExampleTest.php`** agar sesuai dengan redirect `GET /` ke `/login`.
- [x] **Batasi akses langsung ke `/terima-kasih`** (`routes/web.php` — `vote.success`) menggunakan flash session `vote_submitted`.

---

## 3. Keamanan & Integritas Voting

- [x] **Pencegahan race condition saat voting**: `User::whereKey($user->id)->lockForUpdate()->firstOrFail()` di dalam `DB::transaction` pada `VotingController@store`.
- [x] **Rate limiting login**: `RateLimiter::for('login', ...)` (5 percobaan per menit per NIM + IP) pada route `POST /login`.
- [x] **Audit log aktivitas admin**: mencatat aksi sensitif (`candidate.*`, `voter.*`, `election.updated`, `report.*`, `password.changed`) ke tabel `audit_logs`.
- [x] **Fitur ubah password**: halaman dan endpoint `/password` untuk admin dan pemilih.

---

## 4. Pengujian, Build & Dokumentasi

- [x] **Feature Tests (PHPUnit)**: `ExampleTest`, `AuthTest`, `VotingFlowTest`, dan `AdminManagementTest` seluruhnya lulus (`php artisan test`).
- [x] **Layout Bersama & Dukungan Vite**: shared layout `layouts/app.blade.php` mendukung `@vite` dengan fallback otomatis Tailwind CDN jika `public/build/manifest.json` belum di-build.
- [x] **Dokumentasi & Aturan Proyek**: `README.md` diperbarui dan rule proyek ditambahkan di `.agent/rules/evoting-bem.md`.
- [x] **Penyelesaian Tampilan Admin Lintas Periode**:
  - [x] Form `admin/partials/settings.blade.php` diperbarui dengan input `institution_name`, `organizer_name`, `period`, serta tombol **Reset Semua Suara (Periode Baru)** (`admin.settings.reset-votes`).
  - [x] Kop `admin/report.blade.php` menampilkan nama institusi, penyelenggara KPUM, dan periode secara dinamis.
  - [x] Panel DPT menggunakan **Import DPT Massal (CSV)** + grafik per jurusan & per kelas, dan panel Rekap & Hasil Suara menggunakan grafik & statistik interaktif (`Chart.js`).
  - [x] Auto-refresh otomatis saat jadwal `voting_start_at` dimulai dan saat `voting_end_at` berakhir pada halaman login, dashboard, dan bilik voting.
  - [x] Optimasi tampilan mobile (`390x844`) termasuk perbaikan `thankyou.blade.php` & `report.blade.php`, penghapusan teks nama institusi, serta desain kartu kandidat & tombol solid (*anti-slop*) (lihat juga `TODO_MOBILE.md`).
  - [x] Seluruh `php artisan test` lulus (17 passed, 121 assertions).
- [ ] **Operasional Server Lokal (XAMPP / Produksi)**:
  - [ ] Jalankan `php artisan migrate --seed` pada database MySQL target Anda (`evoting_bem`) untuk membuat tabel baru (`election_settings`, `audit_logs`) dan kolom baru (`kelas`, `jurusan`, `institution_name`, `organizer_name`, `period`).
  - [ ] *(Opsional untuk intranet tanpa internet)* Jalankan `npm install && npm run build` untuk menghasilkan bundle Vite lokal.

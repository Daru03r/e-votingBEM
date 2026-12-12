# Aturan Proyek E-Voting BEM

1. **Bahasa & Tema Kampus**
   - Gunakan Bahasa Indonesia yang formal dan jelas untuk seluruh antarmuka (UI), pesan validasi, notifikasi, serta dokumentasi.
   - Pertahankan identitas kampus (logo, latar `public/images/campus-bg.jpg`, serta konfigurasi `ElectionSetting` untuk nama institusi, penyelenggara KPUM, dan periode).

2. **Keamanan & Integritas Pemilihan**
   - Setiap proses pencatatan suara (`VotingController@store`) wajib berjalan di dalam `DB::transaction` dengan `lockForUpdate()` pada baris `User` untuk mencegah *race condition* dan menjaga prinsip *1 NIM = 1 Suara*.
   - Lindungi rute admin dengan middleware `admin` (`IsAdmin`) dan rute pemilih dengan `belum_memilih` (`EnsureHasNotVoted`).
   - Catat setiap aksi administratif sensitif (CRUD kandidat, manajemen DPT, reset vote/password, pengaturan pemilihan, dan ekspor laporan) ke `AuditLog`.

3. **Media, Tampilan & Keberlanjutan**
   - Sajikan foto kandidat melalui route `/media/candidates/{filename}` (`Candidate::photoUrl()`) agar tetap tampil di XAMPP tanpa bergantung pada symlink `public/storage`.
   - Gunakan shared layout `resources/views/layouts/app.blade.php` yang mendukung `@vite` sekaligus fallback Tailwind CDN.
   - Pastikan data pemilih (DPT) mendukung kolom `kelas` dan `jurusan` (`Teknik Informatika` dan `Sistem Informasi`).

4. **Kualitas Kode & Pengujian**
   - Rapikan kode PHP menggunakan `./vendor/bin/pint` dan verifikasi seluruh fitur dengan `php artisan test` setelah melakukan perubahan.

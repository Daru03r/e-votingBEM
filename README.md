# Sistem E-Voting BEM

Aplikasi web pemungutan suara elektronik (**E-Voting**) untuk Pemilihan Ketua & Wakil Ketua BEM berbasis **Laravel 12** dan **Tailwind CSS**.

## Fitur Utama

### Pemilih (Mahasiswa)
- **Login berbasis NIM & Password** dengan proteksi *rate limiting* (maksimal 5 percobaan per menit).
- **Dashboard Kandidat**: menampilkan foto, nomor urut, nama pasangan calon, visi, dan misi lengkap.
- **Bilik Voting Resmi**: mendukung pemilihan langsung maupun pra-pilih dari dashboard, dilengkapi konfirmasi persetujuan dan proteksi *double-submit*.
- **Integritas Hak Suara**: transaksi database dengan *row locking* (`lockForUpdate`), otomatis mengunci akun (`has_voted = true`), dan langsung logout setelah suara masuk.
- **Ubah Password**: pengguna dapat memperbarui password akunnya sendiri.

### Panel Admin KPUM
- **Rekapitulasi Real-Time**: kartu statistik partisipasi DPT, grafik batang perolehan suara, ekspor hasil suara & daftar DPT ke CSV, serta halaman **Cetak Berita Acara** siap cetak/PDF.
- **Kelola Kandidat (CRUD)**: tambah, edit (melalui modal), hapus paslon, serta unggah/ganti/hapus foto.
- **Manajemen DPT**: tambah pemilih manual, edit data pemilih, hapus pemilih (jika belum memilih), reset password, reset hak suara (*Reset Vote*), pencarian & filter status, serta **Import DPT massal via CSV** (termasuk unduh template CSV).
- **Jadwal & Pengaturan Pemilihan**: ubah judul pemilihan, buka/tutup bilik suara secara manual, serta atur rentang waktu mulai dan selesai voting.
- **Audit Log**: mencatat seluruh aksi administratif penting beserta waktu, pelaku admin, dan alamat IP.

---

## Persyaratan Sistem
- PHP `^8.2`
- Composer
- MySQL / MariaDB (mis. XAMPP) atau SQLite
- Node.js & npm (opsional untuk kompilasi aset Vite lokal)

---

## Panduan Instalasi & Menjalankan Aplikasi

1. **Masuk ke direktori proyek dan pasang dependensi PHP**
   ```bash
   composer install
   ```

2. **Konfigurasi file `.env`**
   Salin `.env.example` menjadi `.env` jika belum ada, lalu sesuaikan koneksi database (`DB_DATABASE=evoting_bem`, `DB_USERNAME=root`, dll.).

3. **Generate Application Key & Storage Link**
   ```bash
   php artisan key:generate
   php artisan storage:link
   ```

4. **Jalankan Migrasi & Seeder Database**
   ```bash
   php artisan migrate --seed
   ```

5. *(Opsional untuk produksi / intranet tanpa internet)* **Build aset Tailwind CSS via Vite**
   ```bash
   npm install
   npm run build
   ```
   > Jika `public/build/manifest.json` belum dibuat, layout otomatis menggunakan Tailwind CDN agar aplikasi tetap dapat langsung dijalankan di XAMPP.

6. **Jalankan Server Lokal**
   - Melalui XAMPP: buka `http://localhost/evoting-bem/public`
   - Atau via Artisan: `php artisan serve` lalu buka `http://127.0.0.1:8000`

---

## Akun Default Seeder (`DatabaseSeeder`)

> **Penting:** Segera ubah password akun Admin sebelum digunakan pada pemilihan resmi.

| Peran | NIM / Username | Password Default |
| --- | --- | --- |
| Admin KPUM | `admin` | `admin123` |
| Pemilih Contoh 1 | `2024001` | `123456` |
| Pemilih Contoh 2 | `2024002` | `123456` |
| Pemilih Contoh 3 | `2024003` | `123456` |

---

## Pengujian Otomatis

Jalankan seluruh *unit* dan *feature test* menggunakan PHPUnit (memakai SQLite `:memory:` sesuai `phpunit.xml`):

```bash
php artisan test
```

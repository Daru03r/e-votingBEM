# TODO Mobile — Optimasi Tampilan HP (E-Voting BEM)

Daftar progres dan rencana penyempurnaan antarmuka **E-Voting BEM** khusus untuk perangkat mobile / layar kecil (`< 768px`).

---

## 1. Sudah Selesai (`[x]`)

- [x] **Latar Belakang & Performa Scroll Mobile**
  - [x] Menonaktifkan `background-attachment: fixed` pada layar `<= 768px` di `user/dashboard.blade.php` dan `user/voting.blade.php` agar *scrolling* di HP Android/iOS halus tanpa lag.
- [x] **Header & Navigasi Pemilih**
  - [x] Pembatasan lebar pill nama pemilih (`max-w-[165px]` + `truncate`) di `user/dashboard.blade.php` agar nama mahasiswa yang panjang tidak mendesak tombol **Keluar**.
- [x] **Bilik Voting Mobile**
  - [x] Urutan tombol aksi menggunakan `flex-col-reverse sm:flex-row` di `user/voting.blade.php` sehingga tombol utama **Kirim Suara Sekarang** berada di atas dan lebih mudah dijangkau jempol.
- [x] **Jadwal Otomatis di Mobile**
  - [x] Auto-refresh saat `voting_start_at` dimulai dan saat `voting_end_at` berakhir di `auth/login.blade.php`, `user/dashboard.blade.php`, dan `user/voting.blade.php`.

---

## 2. Rencana Peningkatan Mobile

- [x] **Kartu Kandidat & Touch Interaction (`user/dashboard.blade.php`)**
  - [x] Efek *pop-out* foto disesuaikan pada layar sempit (`< 640px`, `margin: -10px 8px 0 8px`) agar tidak terpotong di `320px–360px`.
  - [x] Ditambahkan *auto-scroll* halus (`scrollIntoView`) ke kartu yang baru diklik pada layar HP (`< 768px`) agar Visi, Misi, dan tombol **Vote** langsung terlihat.
- [x] **Halaman Login Mobile (`auth/login.blade.php`)**
  - [x] Tinggi panel banner kampus diringkas di layar `< 1024px` (`p-5`, `my-4`, deskripsi disembunyikan di `< sm`) agar form **NIM** dan **Password** langsung terlihat tanpa scroll panjang.
- [x] **Panel Admin Mobile (`admin/dashboard.blade.php` & partials)**
  - [x] Navigasi tab admin diubah menjadi *horizontal scrollable tabs* (`flex-nowrap md:flex-wrap overflow-x-auto`) di layar HP.
  - [x] Tinggi minimum grafik Chart.js diatur `min-h-[220px] sm:min-h-[260px]` agar grafik tetap proporsional di layar HP.
- [ ] **Uji Tampilan Multi-Ukuran (Manual di Browser)**
  - [ ] Uji seluruh alur (Login → Dashboard → Voting → Terima Kasih → Admin) pada viewport `360x800` (Android), `390x844` (iPhone), dan `768x1024` (Tablet).

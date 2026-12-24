# DOKUMENTASI APLIKASI — Sinar Bahari POS

> Penjelasan sederhana untuk orang awam. Tidak perlu paham coding — cukup baca untuk tahu aplikasi ini ngapain, pakai apa, dan gimana cara kerjanya.

---

## 1. Aplikasi Ini Apa Sih?

**Nama:** Sinar Bahari POS  
**Untuk:** Toko Bakso Ikan Sinar Bahari, Bandung  
**Jenis:** Aplikasi Kasir di Browser (bukan di HP Play Store — bukanya lewat Chrome di laptop/tablet)  
**Fungsi inti:** Ganti catat manual pakai buku → jadi catat otomatis: jualan, stok, pengeluaran, dan laporan laba.

**Slogan:** Simple — Clean — Functional — Mudah dipelajari.

Aplikasi ini **bukan** sistem besar seperti ERP. Tujuannya POS sederhana untuk portfolio & latihan, tapi sudah siap pakai jualan harian.

---

## 2. Untuk Siapa?

Aplikasi punya **2 peran (role):**

| Peran | Siapa | Boleh Ngapain |
|---|---|---|
| **Admin** | Pemilik / Manager | Semua: atur produk, stok, pengeluaran, laporan, batalkan transaksi, lihat dashboard |
| **Kasir** | Petugas toko | Hanya jualan: buka Kasir/POS, lihat riwayat & struk, lihat dashboard ringkas |

> Satu email = satu peran. Kasir tidak bisa buka menu Admin — otomatis disembunyikan.

---

## 3. Fitur Lengkap

### A. Login & Keamanan
- Login pakai Email + Password.
- Cek otomatis: jika akun `nonaktif` → ditolak.
- Kasir salah buka halaman Admin → ditolak.
- Logout menghapus sesi.

### B. Dashboard (Halaman Utama Setelah Login)
- **4 Kartu Ringkas:** Penjualan Hari Ini (Rp), Total Transaksi, Pengeluaran Hari Ini, Total Produk + info stok menipis.
- **Tombol Aksi Cepat:** Langsung ke Kasir atau Tambah Produk.
- **Grafik 7 Hari Terakhir:** Garis biru naik-turun pendapatan harian (pakai Chart.js).
- **Produk Terlaris:** Top 5 paling banyak terjual + total Rp.
- **Peringatan Stok Menipis:** Tabel produk stok <= 10 (merah).
- **Transaksi Terbaru:** 5 struk terakhir + metode bayar.

### C. Kasir / POS (Terminal Jualan)
- **Katalog Produk:** Grid kartu (foto, kode, nama, kategori, harga, stok). Bisa **cari** dan **filter kategori**.
- **Keranjang:** Tambah dengan klik. Atur qty pakai - / +. Hapus pakai X. Kosongkan semua.
- **Produk Timbangan:** Jika satuan `kg/gram/ons/liter` → klik muncul **Popup Berat** (ketik 0.5 kg, pilih preset 250g/500g/1kg, tombol +/- halus, lihat subtotal live).
- **Total Otomatis:** Total Item + Total Tagihan (Rp).
- **Metode Bayar:** Tunai / QRIS / Transfer. Tunai wajib isi Uang Diterima, QRIS/Transfer otomatis = Total.
- **Tombol Cepat Nominal:** Uang Pas, 20rb, 50rb, 100rb.
- **Kembalian Otomatis:** Hitung `Dibayar - Total` (merah jika kurang).
- **Catatan:** Misal "Bungkus / Meja 3".
- **Proses Bayar:** Validasi stok & uang cukup → simpan transaksi → kurangi stok otomatis → buat struk → redirect ke halaman struk.
- **Responsif:** Di HP ada tab Katalog/Keranjang + bar biru "Bayar" mengambang.

### D. Struk
- Muncul setelah bayar: Nama toko, No. Invoice (`INV-YYYYMMDD-XXXX`), tanggal/jam, nama kasir, daftar produk (harga×qty=subtotal), Total, Metode, Dibayar, Kembalian.
- Tombol **Cetak Struk** → pakai print browser (cocok printer thermal 58mm/80mm).
- Bisa **cetak ulang** dari Riwayat.

### E. Riwayat Transaksi
- List semua transaksi terbaru di atas, pagination 10/hal.
- Filter: cari invoice, metode bayar, rentang tanggal.
- Klik **Detail** → lihat lengkap + cetak ulang.
- **Batalkan (Admin only):** Ubah status jadi `cancelled`, stok balik otomatis, tidak dihitung di laporan.

### F. Produk
- List + cari + filter kategori + pagination 10.
- **Tambah:** Kode (auto P001...), Nama, Kategori, HPP, Harga Jual, Stok + Satuan, Status (active/inactive), Foto (opsional jpg/png/webp max 2MB).
- **Peringatan:** Jika Harga Jual < HPP → kuning "akan rugi" tapi tetap bisa simpan.
- **Edit:** Ganti data/foto (foto lama auto hapus).
- **Hapus / Nonaktifkan:** Hapus permanen atau set `inactive` supaya hilang dari Kasir.

### G. Kategori Produk
- CRUD kategori (Nama → Slug otomatis). Dipakai filter Kasir & Produk.

### H. Manajemen Stok
- **Riwayat Pergerakan:** Tabel waktu, produk, user, jenis (in/out/sale/adjustment), qty (+/-), catatan. Filter produk & jenis, pagination 15.
- **Stok Masuk:** Pilih produk active + qty >0 + catatan → stok nambah.
- **Stok Keluar:** Pilih produk + qty → cek stok cukup → stok kurang.
- **Otomatis dari Penjualan:** Tiap transaksi sukses → stok berkurang + tercatat `sale`.
- **Otomatis dari Pembatalan:** `adjustment` + stok balik.
- Semua pakai `DB::transaction` + `lockForUpdate` (aman, tidak bisa minus).

### I. Pengeluaran
- List + filter tanggal & kategori, total sesuai filter.
- **Tambah:** Judul, Nominal, Kategori (bebas ketik), Tanggal, Catatan. Simpan → masuk laporan keuangan.
- **Hapus:** Hapus baris → laporan menyesuaikan.

### J. Laporan Penjualan
- Filter tanggal (default bulan ini).
- Ringkas: Total Omzet + Total Transaksi.
- Rincian per produk (qty & Rp, urut paling laku).
- Rincian harian (per tanggal: berapa transaksi & total Rp).

### K. Laporan Keuangan
- Filter tanggal (default bulan ini).
- Hitung otomatis (bukan tabel terpisah):
  - **Omzet** = sum transaksi sukses
  - **HPP** = sum(cost_price × qty) dari detail
  - **Laba Kotor** = Omzet - HPP
  - **Pengeluaran** = sum expenses
  - **Laba Bersih** = Laba Kotor - Pengeluaran
- Rincian pengeluaran per kategori.

> **Penting:** Laporan & Dashboard **tidak simpan tabel khusus** — dihitung live dari `transactions`, `transaction_details`, `expenses`, `products`. Jadi selalu akurat & tidak duplikat.

---

## 4. Teknologi yang Dipakai (Dijelaskan Sederhana)

| Teknologi | Ibaratnya | Fungsi di Aplikasi |
|---|---|---|
| **Laravel 12** | Rangka mobil | Framework PHP yang mengatur semua alur (login, rute, database) |
| **PHP 8.2** | Mesin mobil | Bahasa pemrograman di server |
| **MySQL / SQLite** | Gudang data | Tempat simpan produk, transaksi, stok (file `database.sqlite` untuk coba-coba, MySQL untuk produksi) |
| **Eloquent ORM** | Penerjemah | Cara Laravel ngobrol dengan database tanpa tulis SQL manual |
| **Blade** | Cetakan HTML | Template halaman (dashboard.blade.php, pos/index.blade.php, dll) |
| **Tailwind CSS 4 + Vite** | Cat & desain | Bikin tampilan biru-putih modern, rapi di HP & laptop |
| **JavaScript** | Otak interaktif | Keranjang, popup timbangan, hitung kembalian, filter kategori (tanpa reload) |
| **Chart.js** | Alat grafik | Gambar grafik 7 hari di dashboard |
| **Material Symbols** | Ikon | Ikon dashboard, kasir, stok, dll |
| **Bootstrap 5** (di PRD) | — | Di kode aktual sudah pakai Tailwind (lebih modern) |

**Pola:** MVC — Model (data) → Controller (logika) → View (tampilan). Kode rapi, mudah dirawat pemula Laravel.

---

## 5. Cara Kerja Jualan (Alur Sederhana)

```
Pelanggan datang
      ↓
Kasir klik produk di Katalog (cek stok dulu)
      ↓
Masuk Keranjang → atur qty / berat → lihat Total
      ↓
Pilih Tunai/QRIS/Transfer → isi Uang Diterima → lihat Kembalian
      ↓
Klik Proses Pembayaran
      ↓
Sistem (di belakang layar):
  1. Kunci stok (lockForUpdate)
  2. Cek stok cukup?
  3. Cek uang cukup?
  4. Buat nomor invoice INV-YYYYMMDD-XXXX
  5. Simpan transaksi + detail (salin nama, harga, HPP saat itu)
  6. Kurangi stok produk
  7. Catat pergerakan stok (sale)
  Jika salah satu gagal → semua dibatalkan (rollback)
      ↓
Struk muncul → Cetak → Selesai
      ↓
Dashboard & Laporan otomatis terupdate
```

Jika **dibatalkan** (Admin):
```
Transaksi → status cancelled → stok balik +qty → catat adjustment → tidak dihitung laporan
```

---

## 6. Struktur Menu (Sidebar)

```
Dashboard
Kasir / POS
Riwayat Transaksi

— Manajemen Produk (Admin) —
Kategori Produk
Daftar Produk
Manajemen Stok ( + Stok Masuk / Stok Keluar )

— Keuangan & Laporan (Admin) —
Pengeluaran
Laporan Penjualan
Laporan Keuangan

[Profil User + Logout]
```

Header atas: Judul halaman + tanggal & jam live (update tiap detik).

---

## 7. Data yang Disimpan (6 Tabel Utama)

1. **users** — akun (name, email, password hash, role admin/kasir, status active/inactive)
2. **categories** — kategori (name, slug, description)
3. **products** — produk (code, name, category_id + category text, cost_price/HPP, selling_price, stock decimal, unit, status, image)
4. **transactions** — header struk (invoice_number unik, user_id kasir, total_amount, paid_amount, change_amount, payment_method cash/qris/transfer, notes, status success/cancelled)
5. **transaction_details** — isi struk per produk (transaction_id, product_id, product_name salinan, cost_price salinan, selling_price salinan, quantity decimal, subtotal)
6. **stock_movements** — jejak stok (product_id, user_id, type in/out/sale/adjustment, quantity +/- , notes)
7. **expenses** — pengeluaran (user_id, title, amount, category, date, notes)

> Relasi: User 1—N Transaction/Expense/StockMovement, Product 1—N TransactionDetail/StockMovement, Transaction 1—N TransactionDetail.

**Seeder awal:** 2 user (Admin & Kasir) + Kategori + 5 produk (Bakso Jando, Mercon, Sedang, Kecil, Ikan Hitam) + data contoh transaksi & pengeluaran (lihat `database/seeders/`).

---

## 8. Keamanan & Aturan Bisnis

- Password di-hash, tidak disimpan plain.
- Stok **tidak boleh negatif** — tiap tambah/kurang dicek.
- Qty harus >0, tidak boleh melebihi stok.
- Pembayaran Tunai: `paid < total` → ditolak.
- Harga/HPP/stok tidak boleh negatif (validasi form).
- Transaksi pakai `DB::transaction` → jika error di tengah, semua batal (tidak setengah jadi).
- Role middleware `CheckRole:admin` → kasir tidak bisa akses produk/stok/laporan.

---

## 9. Cara Menjalankan (Ringkas untuk Programmer / Admin Teknis)

```bash
# 1. Install
composer install
npm install
copy .env.example .env   # atau pakai .env yang sudah ada
php artisan key:generate
php artisan migrate --seed
php artisan storage:link   # supaya foto produk bisa tampil

# 2. Jalankan
php artisan serve          # buka http://localhost:8000
npm run dev                # di terminal kedua (Vite + Tailwind)

# Build produksi
npm run build
```

- Default DB di `.env.example` pakai **SQLite** (`database/database.sqlite`) — cocok untuk coba cepat. Ganti ke MySQL jika pakai Laragon/XAMPP: set `DB_CONNECTION=mysql`, `DB_DATABASE=web_kasir`, dll.
- Login awal lihat `database/seeders/UserSeeder.php` (biasanya admin@example.com / password).

---

## 10. Yang BELUM Ada (Sengaja Tidak Dibuat di MVP)

- Kelola Supplier & Customer
- Multi-cabang / multi-gudang
- Barcode scanner
- Payment gateway online
- Loyalty / poin
- Notifikasi WhatsApp
- Akuntansi double-entry / payroll / PO

Semua bisa ditambah nanti tanpa bongkar struktur sekarang — desain sudah siap.

---

## 11. Desain & Tampilan

- Warna utama **Biru (#0037b0)** + Putih + Abu — modern, clean, profesional.
- Layout: Sidebar kiri + Header atas + Konten tengah.
- Ikon Material Symbols, font Inter.
- Responsif: enak di desktop (prioritas POS) tapi tetap rapi di tablet/HP (grid 2 kolom, tab switch, bottom bar).

---

## 12. File Penting (Jika Mau Ngulik)

```
app/Models/         → User, Product, Category, Transaction, TransactionDetail, StockMovement, Expense
app/Http/Controllers/ → Auth, Dashboard, Pos, Product, Category, Stock, Transaction, Expense, Report
routes/web.php      → daftar alamat URL & role
resources/views/    → layouts/app.blade.php, dashboard, pos/index & receipt, products, stock, transactions, reports, expenses
database/migrations/ → struktur 6 tabel + update decimal untuk stok timbangan
database/seeders/   → data awal
prd.md & schema-database.md → spesifikasi lengkap (sudah ada di project)
```

---

## 13. Glosarium (Istilah Awam)

- **HPP** = Harga Modal / Cost — berapa modal bikin 1 pcs/kg.
- **Omzet** = Total uang penjualan (belum dikurangi modal & pengeluaran).
- **Laba Kotor** = Omzet - HPP.
- **Laba Bersih** = Laba Kotor - Pengeluaran.
- **Stok Masuk/Out** = Tambah/kurang stok manual (bukan dari jualan).
- **Invoice** = Nomor struk unik.

---

*Dokumen ini dibuat otomatis dari analisis kode aktual di `C:\laragon\www\web_kasir` + `prd.md` & `schema-database.md` — tanpa mengubah kode apapun. Jika ada yang tidak sesuai di lapangan, cek `routes/web.php` dan `app/Http/Controllers/` sebagai sumber kebenaran.*

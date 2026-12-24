# PANDUAN ADMIN — Sinar Bahari POS (Bakso Ikan Sinar Bahari)

> Untuk Admin / Pemilik Toko. Bahasa sederhana, langkah demi langkah.
> Admin = yang mengatur barang, stok, uang keluar, dan laporan. Kasir hanya jualan.

---

## 1. Peran Admin vs Kasir

| Admin (Anda) | Kasir |
|---|---|
| Semua menu bisa dibuka | Hanya Dashboard, Kasir/POS, Riwayat Transaksi |
| Atur produk & kategori | Tidak bisa ubah produk |
| Atur stok masuk/keluar | Tidak bisa ubah stok |
| Catat & hapus pengeluaran | Tidak bisa lihat pengeluaran |
| Lihat laporan penjualan & keuangan | Tidak bisa lihat laporan |
| Bisa **membatalkan** transaksi | Tidak bisa membatalkan |

> Jika login sebagai Kasir, menu Admin otomatis hilang. Itu normal.

---

## 2. Cara Login Admin

1. Buka browser (Chrome) → ketik alamat toko (contoh `http://localhost:8000/login`).
2. Isi **Email Admin** dan **Password** (dibuat saat instal / oleh programmer).
3. Klik **Login** → masuk ke **Dashboard**.
4. Cek pojok kiri bawah: ada inisial nama dan badge **ADMIN**.

**Logout:** klik ikon pintu keluar di bawah profil.

> Jika akun "dinonaktifkan" → minta programmer aktifkan di database (`users.status = active`).

---

## 3. Dashboard — Baca Kondisi Toko Hari Ini

Buka menu **Dashboard** (ikon kotak-kotak).

**4 Kartu Atas:**
- **Penjualan Hari Ini (Rp)** — total uang masuk hari ini dari transaksi sukses + berapa transaksi.
- **Total Transaksi** — jumlah struk hari ini.
- **Pengeluaran Hari Ini (Rp)** — total yang Anda catat di menu Pengeluaran (gas, bahan baku, dll).
- **Total Produk** — jumlah produk aktif + peringatan **"X produk stok menipis"** (stok <= 10).

**Banner Biru "Aksi Cepat":**
- Tombol **Mulai Kasir POS** → langsung jualan.
- Tombol **Tambah Produk** → buat produk baru.

**Grafik Penjualan 7 Hari Terakhir:**
- Garis biru naik-turun = pendapatan harian 7 hari kebelakang. Cocok untuk lihat tren.

**Produk Terlaris (kanan):**
- 5 produk paling banyak terjual (qty) + total Rp. Contoh: "Bakso Jando — 120 terjual — Rp 2.400.000".

**Peringatan Stok Menipis (kiri bawah):**
- Tabel Kode / Nama / Kategori / Sisa Stok (habis = merah). Jika ada, segera **Tambah Stok**.

**Transaksi Terbaru (kanan bawah):**
- 5 struk terakhir: nomor invoice, jam, nama kasir, total, metode bayar. Klik **Lihat Semua** untuk detail.

---

## 4. Kelola Kategori Produk

Menu **Kategori Produk** (ikon label).

- **Lihat daftar** semua kategori (contoh: Bakso, Timbangan, Minuman).
- **Tambah Kategori:** klik Tambah → isi Nama (misal "Bakso Goreng") → Simpan. Slug otomatis jadi `bakso-goreng`.
- **Edit:** klik Edit → ubah nama → Simpan.
- **Hapus:** klik Hapus → konfirmasi. Jika masih dipakai produk, hapus/ganti produk dulu.

> Kategori dipakai untuk filter di halaman Kasir dan Produk.

---

## 5. Kelola Daftar Produk

Menu **Daftar Produk**.

### 5.1 Melihat & Mencari
- Tabel menampilkan Kode, Nama, Kategori, Harga Jual, HPP, Stok + Unit, Status.
- **Cari:** ketik nama/kode di kolom search.
- **Filter Kategori:** pilih dropdown kategori.
- Pagination 10 per halaman.

### 5.2 Tambah Produk Baru
Klik **Tambah Produk** → isi form:

| Field | Contoh | Keterangan |
|---|---|---|
| **Kode** | `P006` | Otomatis `P00X`, bisa ubah. Harus unik. |
| **Nama** | Bakso Ikan Hitam | Wajib. |
| **Kategori** | Bakso | Pilih dari daftar. |
| **HPP (Modal)** | 10000 | Harga modal per unit (angka, boleh 0). |
| **Harga Jual** | 20000 | Harga ke pelanggan. Jika **lebih murah dari HPP**, muncul peringatan kuning "akan rugi" tapi tetap bisa simpan. |
| **Stok Awal** | 50 | Angka, bisa desimal untuk timbangan (misal 25.5). |
| **Satuan (Unit)** | pcs / kg / gram / ons / liter | Wajib. Jika pakai `kg/gram/ons/liter` → otomatis jadi produk **timbangan**. |
| **Status** | active / inactive | `inactive` = tidak muncul di Kasir. |
| **Foto** | upload jpg/png/webp max 2MB | Opsional. |

Klik **Simpan** → stok awal otomatis tercatat sebagai **Stok Masuk** (riwayat stok).

### 5.3 Edit Produk
- Klik **Edit** pada baris produk → ubah data → Simpan.
- Jika ganti foto, foto lama otomatis terhapus.
- **Catatan:** stok tidak diubah di sini — ubah stok lewat menu **Manajemen Stok**.

### 5.4 Hapus / Nonaktifkan
- **Hapus:** klik Hapus → foto ikut terhapus. Riwayat transaksi lama tetap aman (nama & harga sudah disalin ke struk).
- **Alternatif aman:** ubah Status jadi `inactive` saja — produk hilang dari Kasir tapi data tetap ada.

---

## 6. Manajemen Stok

Menu **Manajemen Stok** (ikon gudang).

### 6.1 Riwayat Pergerakan Stok
Halaman utama stok menampilkan:
- **Filter Produk** dan **Filter Jenis** (in/out/sale/adjustment).
- Tabel: Waktu, Produk, User yang input, Jenis, Jumlah (+/-), Catatan.
- Jenis:
  - `in` = stok masuk manual
  - `out` = stok keluar manual
  - `sale` = berkurang karena penjualan (otomatis)
  - `adjustment` = koreksi karena transaksi dibatalkan

### 6.2 Stok Masuk (Tambah Stok)
Klik **Stok Masuk** → isi:

- **Produk** (pilih yang status active)
- **Jumlah** (misal 50 atau 2.5 kg — harus >0)
- **Catatan** (misal "Produksi baru 2 Sep")

Klik **Simpan** → stok produk bertambah, tercatat di riwayat.

### 6.3 Stok Keluar (Kurangi Stok)
Klik **Stok Keluar** → isi:

- **Produk**, **Jumlah**, **Catatan** (misal "Rusak / hilang / pakai internal")

Klik **Simpan** → sistem cek stok dulu. Jika stok tidak cukup → gagal dengan pesan "Stok tidak mencukupi". Jika cukup → stok berkurang.

> Semua perubahan stok **tidak bisa negatif** dan selalu tercatat. Ini bukti audit sederhana.

---

## 7. Pengeluaran (Biaya Operasional)

Menu **Pengeluaran** (ikon dompet).

### Melihat
- Tabel: Tanggal, Judul, Kategori, Nominal, User input.
- Filter **Tanggal** (dari–sampai) dan **Kategori**.
- Total pengeluaran sesuai filter tampil di atas.

### Menambah
Klik **Tambah** (atau form di halaman) → isi:

- **Judul** (misal "Beli Gas 2 tabung")
- **Nominal (Rp)** (misal 50000)
- **Kategori** (ketik bebas, contoh: Bahan Baku, Gas, Listrik, Air, Transportasi, Kemasan, Peralatan, Lainnya)
- **Tanggal** (wajib)
- **Catatan** (opsional)

Klik **Simpan**.

### Menghapus
Klik **Hapus** pada baris pengeluaran → data hilang, laporan keuangan otomatis menyesuaikan.

> Pemasukan **tidak** dicatat di sini — pemasukan otomatis dari transaksi Kasir.

---

## 8. Laporan Penjualan

Menu **Laporan Penjualan** (ikon grafik batang).

**Filter Tanggal:** isi **Dari** dan **Sampai** (default bulan ini).

**Ringkasan Atas:**
- **Total Omzet** (Rp) — jumlah semua transaksi sukses di periode.
- **Total Transaksi** — berapa struk.

**Tabel Rincian Produk Terjual:**
- Kolom: Nama Produk, Total Qty terjual, Total Rp. Diurut dari paling laku.

**Tabel Harian:**
- Per tanggal: jumlah transaksi + total Rp hari itu.

> Cocok untuk jawab: "Bulan ini paling laku apa? Hari mana paling ramai?"

---

## 9. Laporan Keuangan

Menu **Laporan Keuangan** (ikon analytics).

**Filter Tanggal** sama (default bulan ini).

**5 Angka Penting (otomatis hitung):**

1. **Omzet** = `SUM(transactions.total_amount)` status sukses.
2. **HPP (Modal)** = `SUM(cost_price × quantity)` dari detail transaksi (harga modal saat transaksi, bukan harga sekarang).
3. **Laba Kotor** = Omzet − HPP.
4. **Pengeluaran** = `SUM(expenses.amount)` di periode.
5. **Laba Bersih** = Laba Kotor − Pengeluaran.

**Contoh tampil:**
```
Omzet        Rp 4.200.000
HPP          Rp   850.000
Laba Kotor   Rp 3.350.000
Pengeluaran  Rp   500.000
---------------------------
Laba Bersih  Rp 2.850.000
```

**Bawah:** rincian pengeluaran **per kategori** (misal Gas Rp 200rb, Bahan Baku Rp 300rb).

> Jika HPP terlihat aneh, cek apakah produk punya HPP yang benar saat transaksi terjadi — HPP lama tidak berubah walau harga produk sekarang diubah.

---

## 10. Riwayat Transaksi & Pembatalan

Menu **Riwayat Transaksi**.

- Cari invoice, filter metode bayar & tanggal.
- Klik **Detail** untuk lihat: nomor invoice, kasir, tanggal, daftar produk (nama, harga, qty, subtotal), total, dibayar, kembalian, status.
- Tombol **Cetak Struk** untuk cetak ulang.

### Membatalkan Transaksi (Hanya Admin)
Jika kasir salah input:

1. Buka detail transaksi → klik **Batalkan Transaksi**.
2. Status jadi `cancelled`.
3. **Stok otomatis kembali** (misal jual 3 → stok balik +3).
4. Tercatat sebagai `adjustment` di riwayat stok.
5. Transaksi yang dibatalkan **tidak dihitung** di Dashboard & Laporan.

> Jangan hapus transaksi dari database. Pakai fitur Batal — itu jejak audit.

---

## 11. Checklist Harian Admin (5 Menit)

1. Buka Dashboard → cek stok menipis → tambah stok jika perlu.
2. Cek Pengeluaran kemarin → sudah dicatat?
3. Buka Laporan Penjualan → cocokkan dengan uang cash di laci.
4. Jika ada transaksi salah → batalkan segera.

---

## 12. Masalah Umum & Solusi

| Masalah | Solusi |
|---|---|
| Produk tidak muncul di Kasir | Cek Status = `active` dan Stok >0 |
| Harga jual < HPP muncul warning | Boleh simpan, tapi cek kembali — nanti laba bisa minus |
| Stok keluar gagal "tidak mencukupi" | Kurangi jumlah atau cek stok aktual |
| Laporan kosong | Cek filter tanggal, pastikan ada transaksi status `success` |
| Foto tidak muncul | Pastikan file `storage/app/public/products` ada dan `php artisan storage:link` sudah jalan |

---

*Simpan panduan ini. Jika butuh fitur user baru / ganti password, hubungi programmer.*

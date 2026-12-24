# PANDUAN KASIR — Sinar Bahari POS (Bakso Ikan Sinar Bahari)

> Untuk Kasir / Petugas Toko. Bahasa sederhana, langkah demi langkah.
> Anda **TIDAK perlu paham komputer** — cukup ikuti urutan di bawah.

---

## 1. Apa itu Aplikasi Ini?

Aplikasi kasir di browser (Chrome / laptop / tablet) untuk jualan bakso ikan. Tugas kasir: **pilih produk → masuk keranjang → bayar → cetak struk.**

Alamat aplikasi: buka browser, ketik alamat yang diberikan Admin (contoh: `http://localhost:8000` atau alamat toko).

---

## 2. Cara Login

1. Buka halaman **Login**.
2. Masukkan **Email** dan **Password** yang diberikan Admin.
3. Centang "Ingat saya" jika pakai laptop toko yang sama.
4. Klik **Login**.
5. Jika berhasil:
   - Kasir otomatis masuk ke halaman **Kasir / POS**.
   - Admin masuk ke **Dashboard**.

> Jika muncul "Akun dinonaktifkan" → hubungi Admin.
> Jika "Email atau password salah" → cek ketik huruf besar/kecil.

**Logout:** klik ikon orang di pojok kiri bawah sidebar → klik ikon **Logout**.

---

## 3. Mengenal Layar Kasir (POS)

Layar kasir dibagi 2 bagian:

**Kiri = Katalog Produk**
- Kotak **Cari** (ketik nama bakso misal "Jando" atau kode "P001").
- Tombol **Kategori** (Semua Produk, Bakso, dll) — klik untuk filter.
- **Kartu Produk**: foto (jika ada), kode, nama, kategori, harga, sisa stok. Klik kartu untuk tambah ke keranjang.

**Kanan = Keranjang & Pembayaran**
- Daftar barang yang dibeli pelanggan.
- **Total Item** dan **Total Tagihan**.
- **Metode Pembayaran**: Tunai / QRIS / Transfer.
- **Uang Diterima** dan **Kembalian** (otomatis hitung).
- Kolom **Catatan** (opsional, misal "Bungkus / Meja 3").
- Tombol biru **Proses Pembayaran**.

Di HP/Tablet: ada tombol **Katalog Menu** dan **Keranjang** di atas untuk ganti tampilan, plus bar biru **Bayar** yang mengambang di bawah.

---

## 4. Cara Melayani Pelanggan (Langkah Wajib)

### Langkah 1 — Tambah Produk ke Keranjang

**Produk biasa (pcs/bungkus):**
1. Klik kartu produk 1 kali → otomatis masuk keranjang 1 pcs.
2. Klik lagi → jumlah jadi 2, 3, dst.
3. Atur jumlah pakai tombol **-** dan **+** di keranjang. Jika 0 → otomatis terhapus.

**Produk timbangan (kg / gram / ons / liter):**
- Kartu produk ada badge biru **Timbangan**.
- Klik kartu → muncul **Popup Input Berat**.
- Ketik angka, misal `0.5` untuk setengah kg.
- Pakai tombol cepat: `0.25 kg`, `0.5 kg`, `1 kg`, dll.
- Pakai tombol halus `+0.1 / -0.1` untuk koreksi.
- Lihat **Estimasi Subtotal** di bawah (contoh: `0.5 kg × Rp 20.000 = Rp 10.000`).
- Klik **Simpan ke Keranjang**.
- Untuk ubah berat di keranjang: klik angka beratnya → popup muncul lagi.

> Jika stok tidak cukup → muncul peringatan **"Stok tidak mencukupi"**. Kurangi jumlah.

### Langkah 2 — Cek Keranjang

- Pastikan nama produk, harga per unit, jumlah, dan subtotal sudah benar.
- Hapus yang salah pakai tombol **X**.
- Tombol **Kosongkan** untuk mengosongkan semua (akan minta konfirmasi).

### Langkah 3 — Pilih Metode Pembayaran

Klik salah satu:
- **Tunai** (Cash) → harus isi **Uang Diterima**.
- **QRIS** → Uang Diterima otomatis = Total Tagihan.
- **Transfer** → Uang Diterima otomatis = Total Tagihan.

### Langkah 4 — Isi Uang Diterima (khusus Tunai)

- Ketik nominal uang dari pelanggan, misal `50000`.
- Atau klik tombol cepat: **Uang Pas** (otomatis isi = Total Tagihan), **20rb**, **50rb**, **100rb**.
- Lihat kotak **Kembalian**: biru = kembalian untuk pelanggan. Merah (minus) = uang kurang, belum bisa diproses.

### Langkah 5 — Proses Pembayaran

1. Pastikan **Kembalian** tidak minus (tidak merah).
2. Isi **Catatan** jika perlu.
3. Klik **Proses Pembayaran** (tombol biru).
4. Tunggu tulisan "Memproses..." → jika berhasil langsung pindah ke halaman **Struk**.

> Jika gagal "Jumlah pembayaran kurang" → tambah Uang Diterima.
> Jika gagal jaringan → cek internet, coba lagi. Jangan klik dua kali cepat.

---

## 5. Struk & Cetak

Setelah bayar, muncul halaman struk berisi:
- Nama toko "Sinar Bahari", nomor invoice (contoh `INV-20260902-1234`), tanggal/jam, nama kasir.
- Daftar produk (nama, harga, jumlah, subtotal), Total, Metode Bayar, Dibayar, Kembalian.

**Cara cetak:**
- Klik tombol **Cetak Struk** → jendela print browser muncul → pilih printer thermal / printer biasa → Cetak.
- Struk juga bisa dilihat lagi dari **Riwayat Transaksi**.

---

## 6. Riwayat Transaksi

Menu **Riwayat Transaksi** (ikon struk di sidebar):

- Lihat semua penjualan, terbaru di atas.
- **Cari** pakai nomor invoice (ketik di kolom search).
- **Filter** pakai Metode Pembayaran (Cash/QRIS/Transfer) dan rentang **Tanggal**.
- Klik **Lihat / Detail** pada baris transaksi untuk melihat rincian lengkap.
- Di halaman detail bisa **Cetak Struk Ulang**.

> Kasir **tidak bisa** membatalkan transaksi. Jika salah input, minta Admin untuk membatalkan.

---

## 7. Dashboard (Ringkasan untuk Kasir)

Menu **Dashboard** menampilkan (hanya lihat, tidak bisa edit):

- **Penjualan Hari Ini** (Rp) dan jumlah transaksi hari ini.
- **Total Transaksi** hari ini.
- **Pengeluaran Hari Ini** (jika Admin sudah input).
- **Total Produk** aktif dan berapa yang stoknya menipis.
- **Grafik Penjualan 7 Hari Terakhir** (garis biru).
- **Produk Terlaris** (nama, berapa terjual, total Rp).
- **Peringatan Stok Menipis** (stok <= 10) — beri tahu Admin jika ada.
- **Transaksi Terbaru** 5 terakhir.

Ada tombol **Mulai Kasir POS** untuk langsung jualan.

---

## 8. Hal yang Sering Ditanya (FAQ Kasir)

**Q: Stok habis (0) tidak bisa diklik?**
A: Ya, sistem menolak. Beri tahu Admin untuk tambah stok.

**Q: Pelanggan mau beli 1.5 kg tapi tombol hanya 1 kg?**
A: Ketik manual `1.5` di popup berat, atau pakai tombol `+0.5`.

**Q: Salah pilih metode bayar?**
A: Klik metode lain sebelum klik Proses Pembayaran. Jika sudah terlanjur, minta Admin batalkan dan ulang transaksi.

**Q: Kembalian minus terus?**
A: Uang Diterima masih kurang dari Total Tagihan. Tambah nominal atau klik Uang Pas.

**Q: Listrik mati saat transaksi?**
A: Cek di Riwayat Transaksi apakah invoice terakhir sudah masuk. Jika belum, ulang transaksi. Semua proses aman karena sistem pakai pengaman database.

---

## 9. Aturan Penting Kasir

1. Jangan bagikan password.
2. Selalu cek kembalian sebelum klik Proses.
3. Jika stok menipis (muncul di Dashboard), lapor Admin.
4. Logout jika ganti shift / selesai jaga toko.

---

*Butuh bantuan? Hubungi Admin toko.*

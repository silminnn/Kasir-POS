# PRD — Sinar Bahari POS

## 1. Informasi Project

**Nama Project:** Sinar Bahari POS  
**Jenis:** Web-based Point of Sale (POS)  
**Bisnis:** Bakso Ikan Sinar Bahari  
**Lokasi:** Tasikmalaya  
**Tujuan:** Portfolio dan latihan pengembangan aplikasi Laravel

### Tech Stack

- Laravel
- PHP
- MySQL
- Laravel Blade
- Bootstrap 5
- JavaScript
- Chart.js
- Eloquent ORM

---

# 2. Latar Belakang

Sinar Bahari POS adalah aplikasi kasir sederhana untuk membantu pengelolaan penjualan Bakso Ikan Sinar Bahari.

Aplikasi dibuat untuk menggantikan pencatatan transaksi secara manual serta menyediakan informasi penjualan, stok, pengeluaran, dan keuntungan dalam satu sistem.

Aplikasi juga memiliki dashboard untuk memberikan gambaran kondisi bisnis secara ringkas.

---

# 3. Tujuan Project

Tujuan utama aplikasi:

1. Mempermudah proses transaksi penjualan.
2. Mengelola data produk.
3. Mengelola stok produk.
4. Mencatat stok masuk dan stok keluar.
5. Mencatat pengeluaran.
6. Menampilkan riwayat transaksi.
7. Mencetak struk transaksi.
8. Menampilkan laporan penjualan.
9. Menampilkan laporan keuangan sederhana.
10. Menampilkan analisis penjualan pada dashboard.

Project tidak ditujukan sebagai sistem ERP atau sistem bisnis berskala besar.

Fokus utama adalah aplikasi POS sederhana, mudah digunakan, dan dapat dikembangkan menggunakan Laravel MVC.

---

# 4. Target User

Aplikasi memiliki dua role:

## Admin

Admin dapat:

- Melihat dashboard
- Mengelola produk
- Mengelola stok
- Melihat transaksi
- Mengelola pengeluaran
- Melihat laporan penjualan
- Melihat laporan keuangan

## Kasir

Kasir dapat:

- Login
- Melihat dashboard
- Melakukan transaksi
- Melihat riwayat transaksi
- Melihat detail transaksi
- Mencetak struk

---

# 5. Scope MVP

Fitur utama MVP:

```text
Authentication
Dashboard
Produk
Kasir
Pembayaran
Struk
Riwayat Transaksi
Stok
Stok Masuk
Stok Keluar
Pengeluaran
Laporan Penjualan
Laporan Keuangan
````

---

# 6. Authentication

Halaman:

```text
Login
```

Field:

* Email
* Password

Fitur:

* Login
* Logout
* Session authentication
* Role-based authorization

User tidak dapat mengakses halaman yang tidak sesuai dengan role-nya.

---

# 7. Dashboard

Dashboard menjadi halaman utama setelah login.

Dashboard menampilkan ringkasan kondisi bisnis berdasarkan periode yang dipilih.

## Filter Periode

Tersedia:

* Hari Ini
* Minggu Ini
* Bulan Ini
* Custom

## KPI Cards

Dashboard menampilkan:

### Omzet

Total nilai penjualan pada periode.

### Transaksi

Jumlah transaksi berhasil.

### Produk Terjual

Jumlah seluruh produk yang terjual.

### Pengeluaran

Total pengeluaran pada periode.

### Laba Bersih

Perhitungan:

```text
Laba Bersih =
Omzet - HPP - Pengeluaran
```

## Grafik

### Penjualan 7 Hari Terakhir

Menampilkan grafik jumlah/nilai penjualan selama 7 hari terakhir.

### Produk Terlaris

Menampilkan produk berdasarkan jumlah unit terjual.

Contoh:

```text
Bakso Jando
Bakso Mercon
Bakso Sedang
Bakso Ikan Hitam
Bakso Kecil
```

## Tabel Dashboard

### Transaksi Terbaru

Menampilkan beberapa transaksi terbaru.

Kolom:

* ID transaksi
* Waktu
* Total
* Pembayaran
* Status

### Stok Menipis

Menampilkan produk yang stoknya berada di bawah atau sama dengan minimum stock.

Kolom:

* Produk
* Stok saat ini
* Minimum stok
* Status

Status:

```text
AMAN
MENIPIS
HABIS
```

---

# 8. Produk

Halaman digunakan untuk mengelola produk.

## Produk Awal

Produk yang tersedia:

1. Bakso Jando
2. Bakso Mercon
3. Bakso Sedang
4. Bakso Kecil
5. Bakso Ikan Hitam

## Data Produk

Setiap produk memiliki:

* Nama produk
* Foto produk
* Harga jual
* HPP
* Stok
* Minimum stok
* Status

## Fitur

* Melihat daftar produk
* Menambah produk
* Mengubah produk
* Menghapus/nonaktifkan produk
* Mencari produk

---

# 9. Tambah Produk

Form:

* Nama produk
* Foto produk
* Harga jual
* HPP
* Stok awal
* Minimum stok
* Status

Validasi:

* Nama wajib diisi.
* Harga jual wajib berupa angka.
* HPP wajib berupa angka.
* Stok tidak boleh negatif.
* Minimum stok tidak boleh negatif.

---

# 10. Kasir

Halaman Kasir digunakan untuk melakukan transaksi penjualan.

## Tampilan

Kasir menampilkan daftar produk yang dapat dipilih.

Setiap produk menampilkan:

* Foto
* Nama
* Harga
* Stok

## Keranjang

Kasir dapat:

* Menambahkan produk
* Mengubah jumlah
* Mengurangi jumlah
* Menghapus produk
* Melihat subtotal

## Validasi Stok

Jumlah produk yang dimasukkan ke keranjang tidak boleh melebihi stok yang tersedia.

Contoh:

```text
Stok Bakso Jando: 5

Kasir memasukkan: 7

Sistem:
Stok tidak mencukupi.
```

---

# 11. Pembayaran

Setelah keranjang selesai, kasir masuk ke halaman pembayaran.

Informasi:

* Subtotal
* Diskon
* Total
* Metode pembayaran
* Jumlah pembayaran
* Kembalian

## Metode Pembayaran

* Cash
* QRIS
* Transfer

Untuk pembayaran non-cash:

```text
Jumlah pembayaran = total transaksi
```

Untuk cash:

```text
Kembalian =
Jumlah Pembayaran - Total
```

Pembayaran tidak dapat diproses jika jumlah pembayaran kurang dari total.

---

# 12. Transaksi

Ketika pembayaran berhasil:

1. Sistem membuat transaksi.
2. Sistem membuat detail transaksi.
3. Sistem mengurangi stok produk.
4. Sistem mencatat stock movement.
5. Sistem menyimpan HPP pada detail transaksi.
6. Sistem menampilkan halaman struk.

Seluruh proses menggunakan database transaction Laravel.

Contoh:

```php
DB::transaction(function () {
    // create transaction
    // create transaction details
    // update stock
    // create stock movements
});
```

Jika terjadi error, seluruh proses dibatalkan.

---

# 13. Struk

Setelah transaksi berhasil, sistem menampilkan struk.

Struk berisi:

* Nama bisnis
* Nomor transaksi
* Tanggal dan waktu
* Nama kasir
* Produk
* Quantity
* Harga
* Subtotal
* Total
* Metode pembayaran
* Jumlah bayar
* Kembalian

Tersedia tombol:

```text
Cetak Struk
```

Struk harus dapat dicetak menggunakan browser print.

---

# 14. Riwayat Transaksi

Halaman untuk melihat transaksi yang telah dilakukan.

Fitur:

* Daftar transaksi
* Pencarian nomor transaksi
* Filter tanggal
* Filter metode pembayaran
* Filter status
* Melihat detail transaksi
* Mencetak ulang struk

Kolom:

* Nomor transaksi
* Tanggal
* Kasir
* Total
* Metode pembayaran
* Status
* Action

Status:

```text
Selesai
Dibatalkan
```

---

# 15. Detail Transaksi

Menampilkan informasi lengkap suatu transaksi.

Informasi:

### Informasi transaksi

* Nomor transaksi
* Tanggal
* Kasir
* Metode pembayaran
* Status

### Detail produk

* Produk
* Harga
* Quantity
* Subtotal

### Pembayaran

* Subtotal
* Diskon
* Total
* Dibayar
* Kembalian

Action:

* Cetak struk
* Kembali ke riwayat

---

# 16. Stok

Halaman untuk melihat kondisi stok seluruh produk.

Informasi:

* Nama produk
* Stok saat ini
* Minimum stok
* Status

Tersedia action:

```text
+ Stok Masuk
- Stok Keluar
```

## Status Stok

```text
AMAN

stock > minimum_stock
```

```text
MENIPIS

stock > 0
dan
stock <= minimum_stock
```

```text
HABIS

stock = 0
```

---

# 17. Stok Masuk

Digunakan untuk menambahkan stok secara manual.

Form:

* Produk
* Jumlah
* Tanggal
* Catatan

Contoh:

```text
Produk    : Bakso Jando
Jumlah    : 50
Tanggal   : 2026-09-02
Catatan   : Produksi baru
```

Ketika disimpan:

```text
stock bertambah
```

dan sistem membuat record pada:

```text
stock_movements
```

Dengan:

```text
type = in
reason = restock
```

---

# 18. Stok Keluar

Digunakan untuk mengurangi stok secara manual.

Form:

* Produk
* Jumlah
* Alasan
* Tanggal
* Catatan

Alasan:

* Produk rusak
* Produk hilang
* Penggunaan internal
* Koreksi stok

Ketika disimpan:

```text
stock berkurang
```

dan sistem membuat record:

```text
stock_movements
```

Dengan:

```text
type = out
```

---

# 19. Stock Movement dari Penjualan

Stok yang berkurang karena transaksi penjualan tidak dilakukan secara manual.

Ketika transaksi berhasil:

```text
Transaction
     ↓
Product Stock berkurang
     ↓
Stock Movement
```

Record:

```text
type = out
reason = sale
reference_type = transaction
reference_id = transaction.id
```

---

# 20. Pengeluaran

Halaman digunakan untuk mencatat pengeluaran operasional.

Contoh:

* Bahan baku
* Gas
* Listrik
* Air
* Transportasi
* Kemasan
* Peralatan
* Lainnya

Form:

* Kategori
* Nominal
* Tanggal
* Keterangan
* Bukti pengeluaran (opsional)

## Kategori

```text
Bahan Baku
Gas
Listrik
Air
Transportasi
Kemasan
Peralatan
Lainnya
```

---

# 21. Laporan Penjualan

Laporan penjualan digunakan untuk menganalisis transaksi penjualan.

## Filter

* Hari Ini
* Minggu Ini
* Bulan Ini
* Custom

## Summary

Menampilkan:

* Total transaksi
* Produk terjual
* Total omzet

## Tabel

Kolom:

* Nomor transaksi
* Tanggal
* Kasir
* Total
* Metode pembayaran
* Status

## Produk Terlaris

Menampilkan produk berdasarkan jumlah unit terjual.

Contoh:

```text
Bakso Jando       120 porsi
Bakso Mercon       95 porsi
Bakso Sedang       88 porsi
Bakso Ikan Hitam   60 porsi
Bakso Kecil        50 porsi
```

---

# 22. Laporan Keuangan

Laporan keuangan memberikan ringkasan sederhana mengenai kondisi keuangan bisnis.

## Filter

* Hari Ini
* Minggu Ini
* Bulan Ini
* Custom

## Informasi

### Omzet

```text
SUM(transactions.total)
```

### HPP

```text
SUM(
    transaction_details.cost_price
    ×
    transaction_details.quantity
)
```

### Laba Kotor

```text
Omzet - HPP
```

### Pengeluaran

```text
SUM(expenses.amount)
```

### Laba Bersih

```text
Laba Kotor - Pengeluaran
```

## Contoh

```text
Omzet        Rp 4.200.000
HPP          Rp   850.000
Laba Kotor   Rp 3.350.000
Pengeluaran  Rp   500.000
---------------------------
Laba Bersih  Rp 2.850.000
```

---

# 23. Laporan Tidak Disimpan sebagai Tabel

Sistem tidak membuat tabel:

```text
laporan_penjualan
laporan_keuangan
dashboard
```

Laporan dihitung berdasarkan data transaksi yang tersedia.

Sumber data:

```text
transactions
transaction_details
products
expenses
```

Keuntungan:

* Database lebih sederhana.
* Tidak terjadi duplikasi data.
* Data laporan selalu mengikuti transaksi terbaru.
* Cocok untuk latihan Laravel Eloquent dan Query Builder.

---

# 24. Dashboard Analytics

Dashboard menggunakan data aktual dari database.

Data:

```text
Omzet
Transaksi
Produk Terjual
Pengeluaran
Laba Bersih
```

Analisis:

```text
Penjualan 7 hari terakhir
Produk terlaris
Transaksi terbaru
Stok menipis
```

Dashboard harus mendukung filter periode.

---

# 25. Perhitungan Keuangan

## Omzet

```text
Omzet = Total transaksi completed
```

Transaksi `cancelled` tidak dihitung.

## HPP

```text
HPP =
SUM(cost_price × quantity)
```

## Laba Kotor

```text
Laba Kotor =
Omzet - HPP
```

## Laba Bersih

```text
Laba Bersih =
Omzet - HPP - Pengeluaran
```

---

# 26. Pembatalan Transaksi

Transaksi yang telah selesai tidak dihapus dari database.

Jika dibatalkan:

```text
status = cancelled
```

Stok yang sebelumnya berkurang harus dikembalikan.

Contoh:

```text
Stok sebelum transaksi = 100
Terjual                = 3
Stok setelah transaksi = 97
```

Jika transaksi dibatalkan:

```text
97 + 3 = 100
```

Sistem juga mencatat stock movement untuk pengembalian stok.

---

# 27. Business Rules

## Produk

* Harga jual tidak boleh negatif.
* HPP tidak boleh negatif.
* Stok tidak boleh negatif.
* Minimum stok tidak boleh negatif.

## Transaksi

* Transaksi harus memiliki minimal satu produk.
* Quantity harus lebih dari 0.
* Quantity tidak boleh melebihi stok.
* Transaksi yang dibatalkan tidak dihitung sebagai omzet.
* Transaksi yang dibatalkan tidak dihitung dalam laporan penjualan.

## Stok

* Stok tidak boleh negatif.
* Setiap perubahan stok harus memiliki stock movement.
* Penjualan otomatis menghasilkan stock movement.

## Pengeluaran

* Nominal harus lebih besar dari 0.
* Tanggal pengeluaran wajib diisi.

---

# 28. Navigation

Sidebar aplikasi:

```text
Dashboard

Kasir

Riwayat Transaksi

Produk

Stok

Pengeluaran

Laporan
 ├── Laporan Penjualan
 └── Laporan Keuangan

Settings

Logout
```

---

# 29. UI / Design System

Desain mengikuti desain yang dibuat menggunakan Google Stitch.

## Tema

Warna utama:

```text
Biru
Hitam / Navy
Putih
Abu-abu
```

Karakter desain:

* Modern
* Clean
* Professional
* Minimal
* Tidak terlihat seperti template admin generik
* Fokus pada kemudahan penggunaan

## Layout

Menggunakan:

```text
Sidebar
Navbar
Main Content
```

Sidebar digunakan sebagai navigasi utama.

Dashboard menggunakan:

* KPI cards
* Charts
* Tables
* Status badges

---

# 30. Responsive Design

Aplikasi harus dapat digunakan pada:

* Desktop
* Laptop
* Tablet
* Mobile

Prioritas utama adalah desktop/laptop karena aplikasi digunakan sebagai POS.

Halaman Kasir harus tetap mudah digunakan pada layar yang lebih kecil.

---

# 31. Laravel Architecture

Project menggunakan pola MVC Laravel.

```text
Model
  ↓
Controller
  ↓
Blade View
```

Contoh:

```text
Product.php
     ↓
ProductController.php
     ↓
products/index.blade.php
```

---

# 32. Struktur View

Struktur Blade yang disarankan:

```text
resources/views/

├── layouts/
│   └── app.blade.php
│
├── components/
│   ├── sidebar.blade.php
│   ├── navbar.blade.php
│   ├── stat-card.blade.php
│   ├── status-badge.blade.php
│   └── pagination.blade.php
│
├── auth/
│   └── login.blade.php
│
├── dashboard/
│   └── index.blade.php
│
├── products/
│   ├── index.blade.php
│   └── form.blade.php
│
├── cashier/
│   ├── index.blade.php
│   └── payment.blade.php
│
├── transactions/
│   ├── index.blade.php
│   ├── show.blade.php
│   └── receipt.blade.php
│
├── inventory/
│   ├── index.blade.php
│   ├── stock-in.blade.php
│   └── stock-out.blade.php
│
├── expenses/
│   └── index.blade.php
│
└── reports/
    ├── sales.blade.php
    └── finance.blade.php
```

---

# 33. Reusable Components

Komponen yang digunakan berulang harus dibuat reusable.

Contoh:

```text
Sidebar
Navbar
Stat Card
Button
Modal
Status Badge
Table
Pagination
Alert
Form Input
```

Hindari menyalin HTML yang sama ke banyak halaman.

---

# 34. Database

Database menggunakan:

```text
users
products
transactions
transaction_details
stock_movements
expenses
```

Detail schema database terdapat pada:

```text
schema-database.md
```

`schema-database.md` menjadi referensi utama struktur database.

---

# 35. Tidak Termasuk MVP

Fitur berikut tidak diperlukan untuk versi awal:

* Supplier management
* Customer management
* Multi-cabang
* Multi-gudang
* Loyalty customer
* Payment gateway
* Integrasi marketplace
* WhatsApp notification
* Akuntansi double-entry
* Payroll
* Purchase order
* Barcode scanner
* Multi-currency
* Audit log kompleks

Fitur dapat ditambahkan pada versi berikutnya jika dibutuhkan.

---

# 36. Development Priority

Implementasi dilakukan secara bertahap.

## Phase 1 — Foundation

```text
Laravel Setup
Authentication
Layout
Sidebar
Navbar
Design System
```

## Phase 2 — Product

```text
Product Migration
Product Model
Product CRUD
Product UI
```

## Phase 3 — Inventory

```text
Stock Management
Stock In
Stock Out
Stock Movement
```

## Phase 4 — Cashier

```text
Product Selection
Cart
Checkout
Payment
Transaction
Transaction Detail
```

## Phase 5 — Receipt

```text
Receipt
Print Receipt
```

## Phase 6 — Expenses

```text
Expense CRUD
Expense Categories
```

## Phase 7 — Reports

```text
Sales Report
Financial Report
```

## Phase 8 — Dashboard

```text
Revenue
Transactions
Products Sold
Expenses
Profit
Sales Chart
Best Selling Products
Recent Transactions
Low Stock
```

---

# 37. Definition of Done

Project dianggap selesai jika:

### Authentication

* [ ] User dapat login.
* [ ] User dapat logout.
* [ ] Role admin dan kasir bekerja.

### Product

* [ ] Admin dapat menambah produk.
* [ ] Admin dapat mengubah produk.
* [ ] Admin dapat menonaktifkan produk.
* [ ] Produk memiliki harga jual dan HPP.
* [ ] Produk memiliki stok.

### Inventory

* [ ] Stok masuk bekerja.
* [ ] Stok keluar bekerja.
* [ ] Stok tidak dapat menjadi negatif.
* [ ] Stock movement tercatat.
* [ ] Stok otomatis berkurang ketika terjadi penjualan.

### Cashier

* [ ] Kasir dapat memilih produk.
* [ ] Kasir dapat mengatur quantity.
* [ ] Sistem menghitung subtotal.
* [ ] Sistem menghitung total.
* [ ] Sistem memvalidasi stok.
* [ ] Pembayaran dapat diproses.
* [ ] Kembalian dihitung untuk pembayaran cash.

### Transaction

* [ ] Transaksi tersimpan.
* [ ] Detail transaksi tersimpan.
* [ ] Harga dan HPP tersimpan pada detail transaksi.
* [ ] Transaksi memiliki nomor invoice.
* [ ] Transaksi dapat dilihat kembali.

### Receipt

* [ ] Struk dapat ditampilkan.
* [ ] Struk dapat dicetak.

### Expense

* [ ] Pengeluaran dapat ditambahkan.
* [ ] Pengeluaran dapat diedit.
* [ ] Pengeluaran dapat dihapus.

### Reports

* [ ] Laporan penjualan dapat ditampilkan.
* [ ] Laporan dapat difilter berdasarkan tanggal.
* [ ] Laporan keuangan dapat ditampilkan.
* [ ] Omzet dihitung dengan benar.
* [ ] HPP dihitung dengan benar.
* [ ] Laba bersih dihitung dengan benar.

### Dashboard

* [ ] KPI menampilkan data aktual.
* [ ] Grafik penjualan bekerja.
* [ ] Produk terlaris bekerja.
* [ ] Transaksi terbaru bekerja.
* [ ] Stok menipis bekerja.
* [ ] Filter periode bekerja.

---

# 38. Prinsip Pengembangan

1. Jangan membuat fitur di luar scope tanpa alasan yang jelas.
2. Prioritaskan fitur yang dibutuhkan untuk MVP.
3. Gunakan Laravel MVC.
4. Gunakan Eloquent untuk relationship.
5. Gunakan Form Request untuk validasi jika diperlukan.
6. Gunakan database transaction untuk proses transaksi.
7. Jangan menyimpan data laporan secara redundant.
8. Jangan membuat tabel baru jika data dapat dihitung dari tabel yang sudah ada.
9. Gunakan reusable Blade components.
10. Jangan mengubah desain UI utama tanpa alasan UX yang jelas.
11. Gunakan desain Google Stitch sebagai referensi visual.
12. Jangan mengubah project menjadi React atau SPA.
13. Kode harus mudah dipahami dan dipelajari oleh developer pemula Laravel.
14. Hindari over-engineering.

---

# 39. Prinsip Utama Project

Sinar Bahari POS adalah project portfolio dan pembelajaran.

Prioritas:

```text
Simple
↓
Clean
↓
Functional
↓
Maintainable
↓
Easy to understand
```

Bukan:

```text
Complex
↓
Enterprise
↓
Over-engineered
```

Aplikasi harus cukup sederhana untuk diselesaikan tetapi cukup lengkap untuk menunjukkan kemampuan:

* Laravel
* MVC
* Eloquent
* MySQL
* CRUD
* Authentication
* Database relationship
* Transaction handling
* Stock management
* Reporting
* Data visualization
* Responsive UI
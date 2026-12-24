# `schema-database.md`

````md
# Database Schema — Sinar Bahari POS

## 1. Informasi Project

**Nama:** Sinar Bahari POS  
**Database:** MySQL  
**Framework:** Laravel  
**ORM:** Eloquent  
**Status:** MVP / Portfolio Project

Sistem digunakan untuk mengelola:

- Produk
- Stok
- Transaksi penjualan
- Pembayaran
- Pengeluaran
- Dashboard
- Laporan penjualan
- Laporan keuangan

---

# 2. Prinsip Database

Database dirancang dengan prinsip sederhana agar mudah dikembangkan menggunakan Laravel MVC.

Data laporan tidak disimpan dalam tabel khusus.

Contoh:

Laporan Penjualan dihitung dari:

```text
transactions
+
transaction_details
+
products
````

Laporan Keuangan dihitung dari:

```text
transactions
+
transaction_details
+
expenses
+
HPP produk
```

Dashboard mengambil data agregasi dari tabel-tabel tersebut.

---

# 3. Entity Relationship Diagram

Relasi utama:

```text
┌──────────────┐
│    users     │
└──────┬───────┘
       │
       │ 1:N
       ▼
┌──────────────────┐
│   transactions   │
└────────┬─────────┘
         │
         │ 1:N
         ▼
┌────────────────────────┐
│  transaction_details   │
└────────────┬───────────┘
             │
             │ N:1
             ▼
       ┌────────────┐
       │  products  │
       └─────┬──────┘
             │
             │ 1:N
             ▼
    ┌───────────────────┐
    │ stock_movements   │
    └───────────────────┘


┌──────────────┐
│    users     │
└──────┬───────┘
       │
       │ 1:N
       ▼
┌──────────────────┐
│     expenses     │
└──────────────────┘
```

---

# 4. Tables

Database terdiri dari:

1. `users`
2. `products`
3. `transactions`
4. `transaction_details`
5. `stock_movements`
6. `expenses`

---

# 5. Table: users

Digunakan untuk menyimpan akun pengguna aplikasi.

Laravel sudah menyediakan migration `users` secara default.

## Structure

| Column         | Type         | Attribute          | Description            |
| -------------- | ------------ | ------------------ | ---------------------- |
| id             | BIGINT       | PK, AUTO_INCREMENT | ID user                |
| name           | VARCHAR(255) | NOT NULL           | Nama user              |
| email          | VARCHAR(255) | UNIQUE             | Email                  |
| password       | VARCHAR(255) | NOT NULL           | Password ter-hash      |
| role           | ENUM         | NOT NULL           | admin / kasir          |
| status         | ENUM         | DEFAULT active     | active / inactive      |
| remember_token | VARCHAR(100) | NULL               | Laravel authentication |
| created_at     | TIMESTAMP    | NULL               | Waktu dibuat           |
| updated_at     | TIMESTAMP    | NULL               | Waktu diperbarui       |

## Role

```text
admin
kasir
```

### Admin

Dapat:

* Dashboard
* Produk
* Stok
* Transaksi
* Pengeluaran
* Laporan

### Kasir

Dapat:

* Dashboard
* Kasir
* Riwayat transaksi
* Detail transaksi
* Cetak struk

---

# 6. Table: products

Menyimpan data produk yang dijual.

## Structure

| Column        | Type          | Attribute          | Description        |
| ------------- | ------------- | ------------------ | ------------------ |
| id            | BIGINT        | PK, AUTO_INCREMENT | ID produk          |
| name          | VARCHAR(255)  | NOT NULL           | Nama produk        |
| image         | VARCHAR(255)  | NULL               | Path foto produk   |
| selling_price | DECIMAL(12,2) | NOT NULL           | Harga jual         |
| cost_price    | DECIMAL(12,2) | NOT NULL           | HPP                |
| stock         | INT           | DEFAULT 0          | Stok saat ini      |
| minimum_stock | INT           | DEFAULT 0          | Batas minimum stok |
| status        | ENUM          | DEFAULT active     | active / inactive  |
| created_at    | TIMESTAMP     | NULL               | Waktu dibuat       |
| updated_at    | TIMESTAMP     | NULL               | Waktu diperbarui   |

## Produk Awal

```text
Bakso Jando
Bakso Mercon
Bakso Sedang
Bakso Kecil
Bakso Ikan Hitam
```

## Catatan

`selling_price` digunakan sebagai harga jual saat ini.

`cost_price` digunakan sebagai HPP saat ini.

Ketika transaksi dibuat, harga jual dan HPP harus disalin ke `transaction_details`.

Hal ini penting agar perubahan harga produk di masa depan tidak mengubah histori transaksi lama.

---

# 7. Table: transactions

Menyimpan transaksi penjualan.

## Structure

| Column           | Type          | Attribute          | Description            |
| ---------------- | ------------- | ------------------ | ---------------------- |
| id               | BIGINT        | PK, AUTO_INCREMENT | ID transaksi           |
| invoice_number   | VARCHAR(50)   | UNIQUE             | Nomor transaksi        |
| user_id          | BIGINT        | FK                 | Kasir                  |
| subtotal         | DECIMAL(12,2) | DEFAULT 0          | Subtotal               |
| discount         | DECIMAL(12,2) | DEFAULT 0          | Diskon                 |
| total            | DECIMAL(12,2) | DEFAULT 0          | Total pembayaran       |
| payment_method   | ENUM          | NOT NULL           | cash / qris / transfer |
| amount_paid      | DECIMAL(12,2) | DEFAULT 0          | Uang dibayar           |
| change_amount    | DECIMAL(12,2) | DEFAULT 0          | Kembalian              |
| status           | ENUM          | DEFAULT completed  | completed / cancelled  |
| cancelled_reason | TEXT          | NULL               | Alasan pembatalan      |
| created_at       | TIMESTAMP     | NULL               | Waktu transaksi        |
| updated_at       | TIMESTAMP     | NULL               | Waktu diperbarui       |

## Payment Method

```text
cash
qris
transfer
```

## Status

```text
completed
cancelled
```

---

# 8. Table: transaction_details

Menyimpan detail produk dari setiap transaksi.

Satu transaksi dapat memiliki banyak produk.

## Structure

| Column         | Type          | Attribute          | Description                |
| -------------- | ------------- | ------------------ | -------------------------- |
| id             | BIGINT        | PK, AUTO_INCREMENT | ID detail                  |
| transaction_id | BIGINT        | FK                 | ID transaksi               |
| product_id     | BIGINT        | FK                 | ID produk                  |
| product_name   | VARCHAR(255)  | NOT NULL           | Nama produk saat transaksi |
| selling_price  | DECIMAL(12,2) | NOT NULL           | Harga jual saat transaksi  |
| cost_price     | DECIMAL(12,2) | NOT NULL           | HPP saat transaksi         |
| quantity       | INT           | NOT NULL           | Jumlah                     |
| subtotal       | DECIMAL(12,2) | NOT NULL           | Harga × quantity           |
| created_at     | TIMESTAMP     | NULL               | Waktu dibuat               |
| updated_at     | TIMESTAMP     | NULL               | Waktu diperbarui           |

## Formula

```text
subtotal =
selling_price × quantity
```

## HPP

```text
total_hpp =
cost_price × quantity
```

---

# 9. Table: stock_movements

Menyimpan seluruh pergerakan stok.

Daripada membuat tabel terpisah untuk stok masuk dan stok keluar, gunakan satu tabel dengan tipe pergerakan.

## Structure

| Column         | Type        | Attribute          | Description                                             |
| -------------- | ----------- | ------------------ | ------------------------------------------------------- |
| id             | BIGINT      | PK, AUTO_INCREMENT | ID movement                                             |
| product_id     | BIGINT      | FK                 | Produk                                                  |
| user_id        | BIGINT      | FK                 | User yang melakukan perubahan                           |
| type           | ENUM        | NOT NULL           | in / out                                                |
| quantity       | INT         | NOT NULL           | Jumlah perubahan                                        |
| reason         | ENUM        | NULL               | sale / restock / damaged / lost / internal / correction |
| reference_type | VARCHAR(50) | NULL               | Sumber movement                                         |
| reference_id   | BIGINT      | NULL               | ID sumber                                               |
| notes          | TEXT        | NULL               | Catatan                                                 |
| created_at     | TIMESTAMP   | NULL               | Waktu movement                                          |
| updated_at     | TIMESTAMP   | NULL               | Waktu diperbarui                                        |

## Type

```text
in
out
```

## Reason

```text
sale
restock
damaged
lost
internal
correction
```

---

# 10. Contoh Stock Movement

## Stok Masuk

Misalnya membeli/menambah 50 Bakso Jando.

```text
product_id     = 1
type           = in
quantity       = 50
reason         = restock
```

Stok:

```text
100 + 50 = 150
```

---

## Stok Keluar karena Penjualan

Kasir menjual 3 Bakso Jando.

```text
product_id     = 1
type           = out
quantity       = 3
reason         = sale
reference_type = transaction
reference_id   = 25
```

Stok:

```text
150 - 3 = 147
```

---

## Stok Keluar karena Produk Rusak

```text
product_id = 1
type       = out
quantity   = 2
reason     = damaged
```

Stok:

```text
147 - 2 = 145
```

---

# 11. Table: expenses

Menyimpan pengeluaran operasional.

Pemasukan penjualan TIDAK perlu dimasukkan secara manual ke tabel ini.

Pemasukan berasal dari transaksi.

## Structure

| Column       | Type          | Attribute          | Description            |
| ------------ | ------------- | ------------------ | ---------------------- |
| id           | BIGINT        | PK, AUTO_INCREMENT | ID pengeluaran         |
| user_id      | BIGINT        | FK                 | User yang membuat      |
| category     | ENUM          | NOT NULL           | Kategori pengeluaran   |
| amount       | DECIMAL(12,2) | NOT NULL           | Nominal                |
| expense_date | DATE          | NOT NULL           | Tanggal pengeluaran    |
| description  | TEXT          | NULL               | Keterangan             |
| receipt      | VARCHAR(255)  | NULL               | Path bukti pengeluaran |
| created_at   | TIMESTAMP     | NULL               | Waktu dibuat           |
| updated_at   | TIMESTAMP     | NULL               | Waktu diperbarui       |

## Expense Category

```text
raw_material
gas
electricity
water
transportation
packaging
equipment
other
```

---

# 12. Foreign Key

Relasi foreign key:

```text
transactions.user_id
    → users.id

transaction_details.transaction_id
    → transactions.id

transaction_details.product_id
    → products.id

stock_movements.product_id
    → products.id

stock_movements.user_id
    → users.id

expenses.user_id
    → users.id
```

---

# 13. Relationship Laravel Eloquent

## User

```php
User hasMany Transaction
User hasMany Expense
User hasMany StockMovement
```

---

## Product

```php
Product hasMany TransactionDetail
Product hasMany StockMovement
```

---

## Transaction

```php
Transaction belongsTo User
Transaction hasMany TransactionDetail
```

---

## TransactionDetail

```php
TransactionDetail belongsTo Transaction
TransactionDetail belongsTo Product
```

---

## StockMovement

```php
StockMovement belongsTo Product
StockMovement belongsTo User
```

---

## Expense

```php
Expense belongsTo User
```

---

# 14. Dashboard Data

Dashboard tidak menggunakan tabel khusus.

Semua data dihitung dari database.

## Omzet

```text
SUM(transactions.total)
WHERE status = completed
```

Contoh:

```text
Rp 4.200.000
```

---

# 15. Total Transaksi

```text
COUNT(transactions)
WHERE status = completed
```

Contoh:

```text
128 transaksi
```

---

# 16. Produk Terjual

Dihitung dari:

```text
SUM(transaction_details.quantity)
```

dengan transaksi berstatus:

```text
completed
```

Contoh:

```text
450 pcs
```

---

# 17. Pengeluaran

Dihitung dari:

```text
SUM(expenses.amount)
```

berdasarkan periode.

Contoh:

```text
Rp 850.000
```

---

# 18. HPP

HPP dihitung berdasarkan HPP yang tersimpan pada detail transaksi.

```text
SUM(
    transaction_details.cost_price
    ×
    transaction_details.quantity
)
```

---

# 19. Laba Kotor

```text
Laba Kotor = Omzet - HPP
```

Contoh:

```text
Omzet       Rp 4.200.000
HPP         Rp   850.000
-------------------------
Laba Kotor  Rp 3.350.000
```

---

# 20. Laba Bersih

```text
Laba Bersih = Laba Kotor - Pengeluaran
```

Contoh:

```text
Laba Kotor    Rp 3.350.000
Pengeluaran   Rp   850.000
---------------------------
Laba Bersih   Rp 2.500.000
```

---

# 21. Laporan Penjualan

Laporan penjualan tidak memiliki tabel sendiri.

Data berasal dari:

```text
transactions
transaction_details
products
users
```

Filter:

```text
Hari Ini
Minggu Ini
Bulan Ini
Custom
```

Informasi:

* Nomor transaksi
* Tanggal
* Kasir
* Produk
* Jumlah
* Total
* Metode pembayaran
* Status

Summary:

```text
Total Transaksi
Produk Terjual
Total Omzet
```

---

# 22. Laporan Keuangan

Laporan keuangan juga tidak memiliki tabel sendiri.

Data berasal dari:

```text
transactions
transaction_details
expenses
```

Perhitungan:

```text
Omzet
   ↓
- HPP
   ↓
Laba Kotor
   ↓
- Pengeluaran
   ↓
Laba Bersih
```

Filter berdasarkan:

```text
Hari Ini
Minggu Ini
Bulan Ini
Custom
```

---

# 23. Produk Terlaris

Produk terlaris dihitung dari:

```text
transaction_details
```

Dengan:

```text
SUM(quantity)
GROUP BY product_id
ORDER BY SUM(quantity) DESC
```

Contoh dashboard:

```text
Bakso Jando       120 porsi
Bakso Mercon       95 porsi
Bakso Sedang       88 porsi
Bakso Ikan Hitam   60 porsi
Bakso Kecil        50 porsi
```

---

# 24. Stok Menipis

Produk dianggap menipis jika:

```text
stock <= minimum_stock
```

Status:

```text
Jika stock > minimum_stock
    → AMAN

Jika stock > 0 dan stock <= minimum_stock
    → MENIPIS

Jika stock = 0
    → HABIS
```

---

# 25. Transaction Flow

Ketika kasir melakukan transaksi:

```text
Kasir memilih produk
        ↓
Masukkan quantity
        ↓
Sistem cek stok
        ↓
Hitung subtotal
        ↓
Hitung total
        ↓
Kasir memilih metode pembayaran
        ↓
Pembayaran valid
        ↓
Buat transaction
        ↓
Buat transaction_details
        ↓
Kurangi stock products
        ↓
Buat stock_movement
        ↓
Transaksi berhasil
        ↓
Cetak struk
```

Seluruh proses penyimpanan transaksi harus menggunakan:

```php
DB::transaction()
```

agar jika salah satu proses gagal, perubahan database dapat di-rollback.

---

# 26. Cancel Transaction Flow

Jika transaksi dibatalkan:

```text
Transaksi
    ↓
Status = cancelled
    ↓
Stok dikembalikan
    ↓
Stock Movement dibuat
```

Contoh:

Transaksi sebelumnya:

```text
Bakso Jando × 3
```

Stok sebelum transaksi:

```text
100
```

Setelah transaksi:

```text
97
```

Jika transaksi dibatalkan:

```text
97 + 3 = 100
```

Jangan menghapus transaksi secara permanen.

---

# 27. Product Stock Rules

Stok tidak boleh negatif.

Sebelum transaksi:

```text
requested_quantity <= current_stock
```

Jika tidak mencukupi:

```text
Transaksi tidak dapat dilanjutkan.
```

Contoh:

```text
Stok tersedia: 5
Diminta: 7

Error:
Stok Bakso Jando tidak mencukupi.
```

---

# 28. Index yang Disarankan

Tambahkan index pada kolom yang sering digunakan untuk pencarian/filter.

## transactions

```text
invoice_number
user_id
payment_method
status
created_at
```

## transaction_details

```text
transaction_id
product_id
```

## stock_movements

```text
product_id
user_id
type
reason
created_at
```

## expenses

```text
user_id
category
expense_date
```

---

# 29. Migration Order

Migration disarankan dibuat dengan urutan:

```text
1. users
2. products
3. transactions
4. transaction_details
5. stock_movements
6. expenses
```

---

# 30. Seeder

Gunakan Laravel Seeder untuk membuat data awal.

## User

```text
Admin
Kasir
```

## Products

```text
Bakso Jando
Bakso Mercon
Bakso Sedang
Bakso Kecil
Bakso Ikan Hitam
```

Contoh data:

```text
Bakso Jando
Harga Jual : Rp20.000
HPP        : Rp10.000
Stok       : 50
Min Stok   : 10

Bakso Mercon
Harga Jual : Rp18.000
HPP        : Rp9.000
Stok       : 50
Min Stok   : 10
```

---

# 31. Database Scope MVP

Database MVP sengaja tidak memiliki:

* customers
* suppliers
* categories
* payments table
* report tables
* dashboard tables
* notifications
* audit logs
* multi branch
* multi warehouse
* loyalty
* payment gateway

Fitur tersebut dapat ditambahkan pada versi berikutnya jika diperlukan.

---

# 32. Final Database Structure

```text
users
│
├── transactions
│     │
│     └── transaction_details
│             │
│             └── products
│                    │
│                    └── stock_movements
│
├── expenses
│
└── stock_movements
```

Database ini sudah cukup untuk mendukung:

```text
LOGIN
  ↓
DASHBOARD
  ↓
PRODUK
  ↓
STOK
  ↓
KASIR
  ↓
PEMBAYARAN
  ↓
TRANSAKSI
  ↓
STRUK
  ↓
PENGELUARAN
  ↓
LAPORAN PENJUALAN
  ↓
LAPORAN KEUANGAN
```

````

### Ada satu hal yang sengaja saya ubah dari rancangan sebelumnya

Saya **tidak membuat tabel `laporan_penjualan` dan `laporan_keuangan`**.

Itu menurut saya keputusan yang lebih baik untuk project kamu.

Misalnya halaman **Laporan Keuangan** di Stitch menampilkan:

```text
┌──────────────┐ ┌──────────────┐
│ OMZET        │ │ PENGELUARAN  │
│ Rp 4.2M      │ │ Rp 850K      │
└──────────────┘ └──────────────┘

┌────────────────────────────────┐
│ Laba Bersih                    │
│ Rp 3.35M                       │
└────────────────────────────────┘
````

Data tersebut **dihitung saat halaman dibuka**, bukan disimpan di tabel laporan.

Begitu juga **Laporan Penjualan**. Dia tinggal melakukan query terhadap `transactions` dan `transaction_details`.

---

### Dan desain Dashboard kamu sudah cocok dengan schema ini

Dari screenshot yang kamu kirim, misalnya:

**Omzet Rp 4.2M**

→ `SUM(transactions.total)`

**128 transaksi**

→ `COUNT(transactions.id)`

**450 produk terjual**

→ `SUM(transaction_details.quantity)`

**Pengeluaran Rp 850K**

→ `SUM(expenses.amount)`

**Laba bersih Rp 3.35M**

→ omzet − HPP − pengeluaran

**Produk terlaris**

→ `transaction_details` + `products`

**Transaksi terbaru**

→ `transactions`

**Stok menipis**

→ `products.stock <= products.minimum_stock`
# 🌿 GreenShop Product Catalog

## Advanced Mobile Application Development - UAS

### Nama
Dasti Rahma Aulia

### Program Studi
Sistem Informasi

---

# Deskripsi Project

GreenShop Product Catalog merupakan aplikasi web sederhana berbasis Laravel yang digunakan untuk mengelola data produk dan kategori. Aplikasi ini dikembangkan sebagai implementasi materi optimasi performa Laravel pada mata kuliah Advanced Mobile Application Development.

Project ini tidak hanya menampilkan data produk, tetapi juga menerapkan beberapa teknik optimasi untuk meningkatkan performa aplikasi, mengurangi jumlah query database, mempercepat waktu respons, serta mengurangi transfer data yang tidak diperlukan.

---

# Fitur Aplikasi

Aplikasi memiliki fitur sebagai berikut.

- Menampilkan daftar produk
- Relasi Product dengan Category
- Pagination (10 data per halaman)
- Menambah produk baru
- Mengubah data produk
- Menghapus produk
- Menampilkan kategori produk
- Format harga Rupiah
- Badge warna pada stok
- Konfirmasi sebelum menghapus data

---

# Teknologi yang Digunakan

- PHP 8
- Laravel 12
- MySQL
- Bootstrap 5
- Laravel Eloquent ORM
- Laravel Cache
- Laravel Debugbar

---

# Struktur Database

Project menggunakan dua tabel utama.

## Categories

| Field | Tipe |
|------|------|
| id | bigint |
| name | varchar |
| created_at | timestamp |
| updated_at | timestamp |

## Products

| Field | Tipe |
|------|------|
| id | bigint |
| category_id | bigint |
| name | varchar |
| price | decimal |
| stock | integer |
| created_at | timestamp |
| updated_at | timestamp |

Relasi database:

- Satu Category memiliki banyak Product (One to Many)
- Setiap Product hanya memiliki satu Category (Many to One)

---

# Cara Instalasi

Clone project atau ekstrak file ZIP.

Masuk ke folder project.

```bash
cd greenshop
```

Install dependency.

```bash
composer install
```

Copy file environment.

```bash
copy .env.example .env
```

Generate application key.

```bash
php artisan key:generate
```

Atur konfigurasi database pada file `.env`.

Contoh:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=greenshop
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migration dan seeder.

```bash
php artisan migrate:fresh --seed
```

Jalankan aplikasi.

```bash
php artisan serve
```

Buka browser.

```
http://127.0.0.1:8000/products
```

---

# Optimasi yang Diterapkan

Project ini menerapkan beberapa teknik optimasi performa Laravel. Optimasi dilakukan untuk meningkatkan performa aplikasi dengan mengurangi jumlah query database, mempercepat waktu respons, serta mengurangi transfer data yang tidak diperlukan.

## 1. Eager Loading

Menggunakan:

```php
Product::with('category')
```

Tujuan:

- Menghilangkan N+1 Query Problem
- Mengurangi jumlah query database

---

## 2. Cache

Menggunakan:

```php
Cache::remember()
```

Tujuan:

- Menyimpan hasil query
- Mengurangi akses database pada request berikutnya

---

## 3. Pagination

Menggunakan:

```php
paginate(10)
```

Tujuan:

- Mengurangi jumlah data yang ditampilkan
- Mengurangi transfer data
- Mempercepat proses rendering halaman

---

## 4. Select Kolom

Menggunakan:

```php
select('id','category_id','name','price','stock')
```

Tujuan:

- Mengambil hanya kolom yang diperlukan
- Mengurangi penggunaan memori

---

## 5. Database Index

Menambahkan index pada kolom Foreign Key.

Tujuan:

- Mempercepat proses JOIN
- Mempercepat pencarian data





---

## Perbandingan Sebelum dan Sesudah Optimasi

Berikut merupakan hasil perbandingan performa aplikasi setelah dilakukan optimasi.

![Comparison Table](screenshots/06-comparison-table.png)

Berdasarkan hasil pengujian menggunakan Laravel Debugbar, terlihat bahwa jumlah query berhasil dikurangi secara signifikan setelah menerapkan Eager Loading dan Cache. Selain itu, Pagination membuat jumlah data yang dikirim ke browser menjadi lebih sedikit sehingga proses rendering halaman menjadi lebih efisien.

> **Catatan:** Nilai response time dapat berbeda pada setiap komputer maupun setiap proses pengujian.

---

# Analisis Hasil Optimasi

Sebelum dilakukan optimasi, aplikasi mengalami **N+1 Query Problem** yang menyebabkan jumlah query mencapai lebih dari seratus query. Setiap produk melakukan query tambahan untuk mengambil informasi kategori sehingga performa aplikasi menjadi kurang efisien.

Setelah menerapkan **Eager Loading**, seluruh data kategori dimuat bersamaan dengan data produk sehingga jumlah query turun secara drastis. Hal ini menunjukkan bahwa penggunaan relasi Eloquent yang tepat mampu mengurangi komunikasi antara aplikasi dan database.

Selanjutnya dilakukan penerapan **Cache** menggunakan `Cache::remember()`. Pada tahap ini data hasil query disimpan sementara sehingga request berikutnya tidak perlu kembali mengambil data dari database. Dampaknya adalah waktu respons aplikasi menjadi lebih cepat dan beban database semakin ringan.

Tahap terakhir adalah penerapan **Pagination**, **Select Kolom**, dan **Database Index**. Walaupun jumlah query sedikit bertambah karena pagination melakukan proses perhitungan jumlah data, data yang dikirim ke browser jauh lebih sedikit sehingga proses rendering halaman menjadi lebih cepat dan penggunaan resource server menjadi lebih efisien.

Secara keseluruhan seluruh optimasi yang diterapkan berhasil meningkatkan performa aplikasi baik dari sisi query database, waktu respons maupun efisiensi transfer data.

---

# Dokumentasi Hasil

## 1. Sebelum Optimasi

!![alt text](01-before-optimization.png)

**Hasil:**

- Query masih tinggi.
- Terjadi N+1 Query Problem.
- Response time relatif lebih lama.

---

## 2. Setelah Eager Loading

![Eager Loading](screenshots/02-eager-loading.png)

**Hasil:**

- Query berkurang drastis.
- Relasi kategori dimuat sekaligus.
- Waktu respons menurun.

---

## 3. Setelah Cache

![Cache](screenshots/03-cache.png)

**Hasil:**

- Query semakin sedikit.
- Data berhasil diambil dari cache.
- Beban database berkurang.

---

## 4. Setelah Pagination

![Pagination](screenshots/04-pagination.png)

**Hasil:**

- Data ditampilkan sebanyak 10 item per halaman.
- Transfer data menjadi lebih efisien.
- Halaman lebih cepat ditampilkan.

---

## 5. Tampilan Akhir Aplikasi

![Final Application](screenshots/05-final-application.png)

Fitur yang telah tersedia pada aplikasi:

- Menampilkan daftar produk.
- Menampilkan kategori produk.
- Menambah produk baru.
- Mengubah data produk.
- Menghapus produk.
- Pagination.
- Badge stok.
- Format harga Rupiah.
- Konfirmasi penghapusan data.

---

# Kesimpulan

Project GreenShop Product Catalog berhasil dibangun menggunakan framework Laravel dengan menerapkan konsep CRUD, relasi antar tabel menggunakan Eloquent ORM, pagination, cache, dan optimasi query.

Hasil pengujian menunjukkan bahwa penerapan **Eager Loading**, **Cache**, **Pagination**, **Select Kolom**, dan **Database Index** mampu meningkatkan performa aplikasi secara signifikan. Jumlah query berhasil dikurangi, waktu respons menjadi lebih cepat, serta proses transfer data menjadi lebih efisien.

Dengan demikian tujuan praktikum untuk mengimplementasikan optimasi performa pada aplikasi Laravel telah berhasil dicapai.

---

# Struktur Project

```
greenshop
│
├── app
├── database
├── public
├── resources
├── routes
├── screenshots
├── README.md
└── artisan
```

---

# Author

**Nama:** Dasti Rahma Aulia

**Program Studi:** Sistem Informasi

**Mata Kuliah:** Sustainable Application

**Framework:** Laravel 12
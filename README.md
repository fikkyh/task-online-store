# Online Store API

Project ini merupakan REST API sederhana menggunakan Laravel untuk simulasi sistem toko online.

## Fitur

- Menampilkan daftar produk.
- Membuat order pembelian produk.
- Mengurangi stok secara otomatis setelah order berhasil.
- Menggunakan Database Transaction.
- Menggunakan `lockForUpdate()` untuk mencegah race condition saat banyak user melakukan checkout bersamaan.
- Tersedia Seeder untuk data dummy.
- Tersedia Feature Test.

---

# Teknologi yang Digunakan

- Laravel 13
- PHP 8.3
- MySQL
- Eloquent ORM

---

# Cara Menjalankan Project

## 1. Clone Repository

```bash
git clone https://github.com/fikkyh/task-online-store.git
```

Masuk ke folder project

```bash
cd task-online-store
```

---

## 2. Install Dependency

```bash
composer install
```

---

## 3. Copy File Environment

Windows

```bash
copy .env.example .env
```

Linux / Mac

```bash
cp .env.example .env
```

---

## 4. Generate Application Key

```bash
php artisan key:generate
```

---

## 5. Konfigurasi Database

Buat database baru, misalnya:

```
online_store
```

Kemudian ubah konfigurasi database pada file `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=online_store
DB_USERNAME=root
DB_PASSWORD=
```

---

## 6. Migration dan Seeder

Project ini sudah menyediakan migration dan seeder sehingga tidak perlu mengisi data produk secara manual.

Jalankan:

```bash
php artisan migrate --seed
```

Atau jika ingin menghapus seluruh tabel kemudian membuat ulang database beserta data dummy:

```bash
php artisan migrate:fresh --seed
```

Seeder akan membuat data berikut:

| Produk | Stok |
|---------|-----:|
| Gitar Listrik Epiphone | 5 |
| Gitar Listrik Gibson | 5 |
| Gitar Listrik Lakewood | 5 |
| Jersey Timnas Jepang 2026 | 10 |

---

# Menjalankan Aplikasi

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```
http://127.0.0.1:8000
```

---

# Menjalankan Testing

Untuk memastikan seluruh fitur berjalan dengan baik, jalankan:

```bash
php artisan test
```

Apabila berhasil akan muncul hasil seperti berikut:

```
PASS Tests\Feature\OrderTest

Tests: 3 passed
```

---

# Endpoint API

## Menampilkan Daftar Produk

```
GET /api/products
```

---

## Membuat Order

```
POST /api/orders
```

Contoh Request

```json
{
    "items": [
        {
            "product_id": 1,
            "quantity": 2
        },
        {
            "product_id": 4,
            "quantity": 1
        }
    ]
}
```

Contoh Response Berhasil

```json
{
    "message": "Order berhasil dibuat",
    "order_id": 1,
    "total_price": 15450000
}
```

Contoh Response Gagal

```json
{
    "message": "Stock Gitar Listrik Epiphone tidak mencukupi. Sisa stock: 1"
}
```

---

# Catatan

Project ini dibuat untuk memenuhi kebutuhan technical test dengan fokus pada penanganan race condition saat proses checkout.

Race condition ditangani menggunakan:

- Database Transaction
- `lockForUpdate()`

Dengan pendekatan tersebut, stok produk tidak akan menjadi minus meskipun terdapat banyak request yang melakukan checkout secara bersamaan.

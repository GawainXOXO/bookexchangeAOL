# bookexchange 📚

Toko buku online sederhana berbasis **Laravel 9**, dibuat untuk tugas kelompok mata kuliah Web Programming.
Pembeli bisa menjelajah koleksi, mencari buku, melihat detail, lalu checkout. Admin bisa mengelola buku,
kategori, dan melihat daftar pesanan.

![Halaman koleksi](docs/screenshots/shop.jpg)

## Fitur

**Untuk pembeli**
- Katalog buku dengan cover, harga, dan filter kategori
- Pencarian berdasarkan judul atau penulis
- Halaman detail buku (penerbit, ISBN, halaman, berat, dimensi)
- Checkout dengan validasi stok: stok berkurang otomatis dan tidak bisa minus

**Untuk admin** (`/admin`)
- Tambah, edit, dan hapus buku lengkap dengan upload cover
- Kelola kategori (kategori yang masih dipakai tidak bisa dihapus)
- Daftar pembeli beserta buku yang dipesan

**REST API** (`/api/books`)
- `GET /api/books` · `GET /api/books/{id}` · `POST /api/books` · `PUT /api/books/{id}` · `DELETE /api/books/{id}`

## Preview

| Detail buku | Checkout |
| --- | --- |
| ![Detail buku](docs/screenshots/detail.jpg) | ![Checkout](docs/screenshots/checkout.jpg) |

| Admin: kelola buku | Admin: edit buku |
| --- | --- |
| ![Admin kelola buku](docs/screenshots/admin-books.jpg) | ![Admin edit buku](docs/screenshots/admin-edit.jpg) |

| Admin: kategori | Admin: pembeli | Mobile |
| --- | --- | --- |
| ![Kategori](docs/screenshots/admin-categories.jpg) | ![Pembeli](docs/screenshots/admin-readers.jpg) | ![Mobile](docs/screenshots/shop-mobile.jpg) |

## Cuplikan kode

Checkout dibungkus transaksi database dan mengunci baris buku, jadi dua pembeli yang menekan tombol
bersamaan tidak bisa membuat stok minus ([`ShopController`](app/Http/Controllers/ShopController.php)):

```php
DB::transaction(function () use ($data, $book) {
    $book = Book::lockForUpdate()->findOrFail($book->id);
    abort_if($book->stock < $data['quantity'], 422, 'Stok tidak cukup.');

    $reader = Reader::create(collect($data)->except('quantity')->all());
    $reader->books()->attach($book->id, ['quantity' => $data['quantity']]);
    $book->decrement('stock', $data['quantity']);
});
```

Validasi buku dipakai bersama oleh halaman admin dan API lewat satu Form Request
([`BookRequest`](app/Http/Requests/BookRequest.php)), termasuk aturan unik yang mengabaikan buku itu sendiri saat edit:

```php
'title' => ['required', 'string', 'max:255', Rule::unique('books', 'title')->ignore($book)],
'isbn'  => ['required', 'digits:13', Rule::unique('books', 'isbn')->ignore($book)],
'image' => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
```

## Struktur

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── ShopController.php        # halaman pembeli + checkout
│   │   ├── Admin/                    # BookController, CategoryController, ReaderController
│   │   └── Api/BookController.php    # REST API
│   └── Requests/                     # BookRequest, CheckoutRequest (validasi)
├── Models/                           # Book, Category, Format, Reader
└── Services/BookImageService.php     # simpan & hapus cover
resources/views/
├── layouts/ · partials/ · components/   # layout, navbar, flash, input form
├── shop/                                # koleksi, detail, checkout
└── admin/                               # books, categories, readers
tests/Feature/                           # 14 test: toko, admin, API
```

## Menjalankan secara lokal

Butuh PHP 8.1+ dan Composer. Default-nya pakai SQLite, jadi tidak perlu install MySQL.

```bash
git clone https://github.com/GawainXOXO/bookexchangeAOL.git
cd bookexchangeAOL
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # Windows: type nul > database\database.sqlite
php artisan migrate --seed            # isi 10 buku contoh
php artisan storage:link              # supaya cover hasil upload bisa tampil
php artisan serve
```

Buka http://localhost:8000 untuk toko dan http://localhost:8000/admin untuk admin.

Mau pakai MySQL? Ubah `DB_CONNECTION=mysql` dan isi `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`.

## Testing

```bash
php artisan test
```

Test juga otomatis jalan di GitHub Actions setiap push.

## Catatan

- Halaman admin belum memakai login, karena di luar cakupan tugas aslinya.
- Repo ini fork dari proyek kelompok; perapian kode dilakukan di fork ini saja.

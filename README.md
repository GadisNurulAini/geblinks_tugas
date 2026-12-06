# Website Toko Aksesoris Geblinks

Website toko **Geblinks** (aksesoris) dibangun dengan **Laravel 13**, Blade, dan CSS biasa dengan tema **hijau matcha & pink**.
Tidak memakai Node.js / npm / Vite, jadi cukup PHP + Composer.

## Fitur

- **Beranda** (`/`): logo Geblinks dan 5 produk pilihan, tombol *Lihat produk*
- **Tentang** (`/tentang`): profil toko, kategori produk, cara memesan, kontak
- **Produk** (`/produk`): 10 produk, 5 per halaman = 2 halaman, ada tombol *Selanjutnya* / *Sebelumnya*
- Klik produk → popup detail (harga, deskripsi, keunggulan) + tombol **Beli di Tokopedia** dan **Tanya lewat WhatsApp**
- Tombol WhatsApp melayang → popup → **Chat sekarang** (0858-9284-3259)
- Ikon Instagram dan TikTok `@geblinkss`, tombol Google Maps
- Responsif (HP, tablet, laptop) dan 3 tes otomatis

## Kebutuhan

| Perangkat lunak | Versi | Catatan |
|---|---|---|
| PHP | 8.3 atau lebih baru | ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip` aktif |
| Composer | 2.x | https://getcomposer.org |
| VS Code | terbaru | ekstensi berguna: *PHP Intelephense*, *Laravel Blade Snippets* |

Cek di terminal: `php -v` dan `composer -V`.
Pengguna XAMPP/Laragon: pastikan folder `php` sudah masuk PATH, atau pakai terminal bawaan Laragon.

## Menjalankan di VS Code

1. Ekstrak file zip, lalu di VS Code pilih **File → Open Folder…** dan buka folder `geblinks`.
2. Buka terminal: **Terminal → New Terminal** (`` Ctrl+` ``).
3. Jalankan satu per satu:

```bash
# 1. Pasang dependensi PHP
composer install

# 2. Salin file pengaturan
#    Windows (CMD / PowerShell):
copy .env.example .env
#    macOS / Linux:
# cp .env.example .env

# 3. Buat kunci aplikasi
php artisan key:generate

# 4. Buat file database SQLite (kosong)
#    Windows PowerShell:
New-Item database/database.sqlite -ItemType File
#    Windows CMD:
# type nul > database\database.sqlite
#    macOS / Linux:
# touch database/database.sqlite

# 5. Buat tabel dan isi 10 produk contoh
php artisan migrate --seed

# 6. Jalankan website
php artisan serve
```

4. Buka **http://127.0.0.1:8000** di browser.

Cara singkat: `composer setup` menjalankan langkah 1–5 sekaligus, lalu `php artisan serve`.

### Menjalankan tes

```bash
php artisan test
```

### Masalah yang sering muncul

| Pesan / gejala | Solusi |
|---|---|
| `could not find driver` | Buka `php.ini`, hapus tanda `;` pada `extension=pdo_sqlite` dan `extension=sqlite3`, lalu buka ulang terminal. |
| `No application encryption key has been specified` | Jalankan `php artisan key:generate`. |
| `Database file ... does not exist` | Buat file `database/database.sqlite` (langkah 4). |
| Halaman error `no such table: products` | Jalankan `php artisan migrate --seed`. |
| Port 8000 dipakai | `php artisan serve --port=8001` |
| Perubahan seeder tidak tampil | `php artisan migrate:fresh --seed` |

### Memakai MySQL (XAMPP / Laragon) — opsional

Buat database kosong, misalnya `geblinks`, lalu ubah di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=geblinks
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan `php artisan migrate --seed`.

## Mengubah isi website

| Yang ingin diubah | File |
|---|---|
| Nomor WhatsApp, link Instagram/TikTok/Tokopedia/Maps | `config/company.php` |
| Nama, harga, deskripsi 10 produk | `database/seeders/ProductSeeder.php` (lalu `php artisan migrate:fresh --seed`) |
| Link Tokopedia per produk | isi `tokopedia_url` di seeder (kosong = pakai link toko) |
| Warna tema | `public/css/style.css` (bagian `:root`) |
| Teks beranda / tentang / produk | `resources/views/home.blade.php`, `about.blade.php`, `products.blade.php` |
| Jumlah produk per halaman / di beranda | `app/Http/Controllers/ShopController.php` (`paginate(5)`, `take(5)`) |
| Header, footer, judul | `resources/views/layouts/app.blade.php` |
| Popup WhatsApp | `resources/views/partials/whatsapp.blade.php` |
| Logo | ganti `public/images/logo.png` |

## Menambahkan foto produk

Taruh foto di `public/images/products/` dengan nama **sama dengan slug produk** (huruf kecil, spasi jadi tanda hubung).
Format: `.webp`, `.jpg`, `.jpeg`, `.png`. Disarankan rasio 1:1 (kotak). Tanpa foto, kartu menampilkan emoji.

| Produk | Nama file |
|---|---|
| Jepit Rambut Pita | `jepit-rambut-pita.jpg` |
| Kalung Mutiara Mini | `kalung-mutiara-mini.jpg` |
| Gelang Manik Bunga | `gelang-manik-bunga.jpg` |
| Cincin Set Minimalis | `cincin-set-minimalis.jpg` |
| Anting Bulat Pastel | `anting-bulat-pastel.jpg` |
| Scrunchie Satin | `scrunchie-satin.jpg` |
| Bandana Cantik | `bandana-cantik.jpg` |
| Gantungan Kunci Lucu | `gantungan-kunci-lucu.jpg` |
| Kacamata Fashion | `kacamata-fashion.jpg` |
| Tas Selempang Mini | `tas-selempang-mini.jpg` |

## Struktur penting

```
app/Http/Controllers/ShopController.php   ← mengambil produk dari database
app/Models/Product.php                    ← model produk (harga, foto, link)
database/migrations/...create_products    ← struktur tabel produk
database/seeders/ProductSeeder.php        ← 10 produk contoh
routes/web.php                            ← rute halaman
resources/views/                          ← tampilan Blade
public/css/style.css, public/js/app.js    ← gaya dan popup
config/company.php                        ← data toko
```

> **Penting:** nama produk, harga, dan deskripsi adalah **contoh**. Alamat Tokopedia (`tokopedia.com/gebliks`) serta link Instagram/TikTok juga perlu dicek ulang. Logo di file asli bertuliskan "flowers & bouqet"; ganti `public/images/logo.png` jika memakai logo lain.

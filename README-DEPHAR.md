# Public Gold - Link in Bio (Laravel)

Versi Laravel dari website Link in Bio Public Gold milik Depi Hariyanto.
Struktur aslinya (HTML statis) sudah diubah menjadi:

- `routes/web.php` → route `/` mengarah ke `ProfileController@index`
- `app/Http/Controllers/ProfileController.php` → data profil & daftar tombol link (mudah diedit di sini, tidak perlu sentuh HTML)
- `resources/views/profile.blade.php` → tampilan Blade (looping otomatis untuk tombol link)
- `public/css/styles.css` → CSS asli (tidak diubah)
- `public/assets/` → gambar logo & foto profil

## Cara menjalankan

1. Pastikan Composer & PHP sudah terpasang.
2. Install dependency:
   ```
   composer install
   ```
3. Salin file environment lalu generate key:
   ```
   cp .env.example .env
   php artisan key:generate
   ```
4. Jalankan server lokal:
   ```
   php artisan serve
   ```
5. Buka `http://localhost:8000` di browser.

## Cara mengganti/menambah tombol link

Buka `app/Http/Controllers/ProfileController.php`, edit array `$links`.
Setiap item punya 3 bagian: `label` (teks tombol), `url` (link tujuan), `icon` (emoji/ikon).

**Catatan:** URL untuk tombol "Hubungi Saya" (WhatsApp), "Instagram", dan "TikTok"
masih placeholder — ganti dengan link asli Bapak sebelum di-deploy.

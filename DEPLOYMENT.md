# Hosting LibLove di Vercel

Proyek ini menggunakan Laravel 10. Untuk production, Vercel menjalankan aplikasi melalui container FrankenPHP dan terhubung ke Neon PostgreSQL; database dan file upload disimpan di layanan eksternal agar tidak hilang saat container diganti.

## 1. Siapkan repository

Push source code ke repository GitHub. Jangan commit `.env`, kredensial, atau file hasil upload.

## 2. Siapkan Neon PostgreSQL

Di Neon Console, buat project/database lalu pilih **Connect**. Gunakan connection string **pooled** yang berisi host dengan akhiran `-pooler` untuk aplikasi yang berjalan di Vercel. Simpan connection string tersebut sebagai rahasia; jangan commit atau membagikannya.

## 3. Import project ke Vercel

Di Vercel, pilih **Add New → Project**, import repository GitHub, dan gunakan root directory project ini. Build memakai `Dockerfile` dan `vercel.json` yang sudah disediakan.

Tambahkan Environment Variables untuk Production:

- `APP_KEY` — buat sekali dengan `php artisan key:generate --show`; simpan nilainya di Vercel, jangan di source code.
- `APP_URL` — URL deployment Vercel, misalnya `https://nama-project.vercel.app`.
- `APP_ENV` — `production`.
- `APP_DEBUG` — `false`.
- `DB_CONNECTION` — `pgsql`.
- `DATABASE_URL` — connection string pooled dari Neon. Biarkan parameter `sslmode=require` di connection string.
- `DB_SSLMODE` — `require`.
- Variabel `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`, dan `GOOGLE_ADMIN_EMAIL` jika fitur Google Login dipakai. Atur callback OAuth ke `https://nama-project.vercel.app/auth/google/callback`.

Jangan masukkan kredensial production ke chat atau commit Git. Tambahkan variabel yang sama pada Preview jika deployment Preview juga perlu memakai database.

## 4. Jalankan migrasi production

Setelah environment variables disiapkan, jalankan migrasi **satu kali** terhadap Neon dari lingkungan tepercaya yang dapat terhubung ke database dan memiliki ekstensi PHP `pdo_pgsql`:

```powershell
php artisan migrate --force
```

Jangan menjalankan migrasi otomatis saat container mulai, karena beberapa instance Vercel bisa hidup bersamaan. Data MySQL lokal Laragon dan akun admin lokal tidak ikut terunggah ke Neon; migrasikan atau buat ulang secara terpisah jika dibutuhkan.

## 5. Deploy dan verifikasi

Deploy dari dashboard Vercel atau gunakan Vercel CLI:

```powershell
npx vercel
npx vercel --prod
```

Periksa homepage, login/logout, `/katalog`, dan `/admin/login`. Tabel `sessions` dibuat melalui migrasi agar login dapat bertahan antar-request dan instance.

## Catatan file sampul

Container Vercel tidak menyediakan penyimpanan file permanen. Upload sampul buku yang saat ini memakai disk lokal dapat hilang saat container diperbarui atau request dilayani instance lain. Gunakan object storage eksternal sebelum mengandalkan upload sampul di production.

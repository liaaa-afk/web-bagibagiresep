# BagiBagiResep - Website Resep Makanan

Website resep makanan interaktif dengan fitur lengkap untuk menampilkan, mencari, dan mengelola resep masakan.

## Fitur Utama

### Frontend
- **Home Page**: Hero section, resep trending, resep favorit, fun fact, dan promo section
- **Kategori**: Filter resep berdasarkan asal makanan, metode memasak, tingkat kesulitan, dan pencarian
- **Detail Resep**: Informasi lengkap resep, bahan-bahan, langkah memasak, dan video tutorial
- **Favorite**: Koleksi resep favorit user dengan pencarian
- **Scroll to Top**: Tombol untuk kembali ke atas (mobile only)

### Backend Admin
- **Dashboard**: Statistik resep, bahan, user, dan favorit
- **Kelola Resep**: CRUD lengkap dengan upload gambar, manajemen bahan, dan langkah memasak
- **Kelola Bahan**: CRUD bahan makanan
- **Kelola User**: Manajemen user dan role (admin/user)

## Teknologi

- **Framework**: Laravel 10
- **Database**: SQLite (default) / MySQL / PostgreSQL
- **Frontend**: Bootstrap 5, Font Awesome 6
- **Admin Panel**: AdminLTE 3

## Instalasi

### 1. Clone Repository
```bash
git clone <repository-url>
cd WebResepMakanan
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=sqlite
DB_DATABASE=absolute/path/to/database.sqlite
# atau untuk MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=bagibagiresep
# DB_USERNAME=root
# DB_PASSWORD=
```

Jika menggunakan SQLite, buat file database:
```bash
touch database/database.sqlite
```

### 5. Run Migrations
```bash
php artisan migrate
```

### 6. Seed Database
```bash
php artisan db:seed
```

### 7. Create Storage Link
**PENTING**: Pastikan menjalankan perintah ini agar gambar bisa diakses:
```bash
php artisan storage:link
```

### 8. Serve Application
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## Kredensial Default

### Admin
- **Email**: `admin@bagibagiresep.com`
- **Password**: `admin123`

### User Test
- **Email**: `user@test.com`
- **Password**: `password`

## Struktur Database

### Tabel Utama
- **users**: User dengan role (admin/user) dan soft deletes
- **recipes**: Resep dengan slug unik, soft deletes
- **ingredients**: Bahan makanan
- **recipe_ingredients**: Pivot table dengan quantity
- **recipe_steps**: Langkah memasak dengan step_number
- **favorites**: Pivot table user-recipe

## Fitur Upload Gambar

- Gambar disimpan di `storage/app/public/recipes/`
- Nama file unik: `timestamp_slug-title.extension`
- Path relatif disimpan di database: `recipes/xxx.jpg`
- Cache busting dengan timestamp untuk menghindari gambar lama
- Lazy loading di frontend untuk performa lebih baik
- Fallback ke placeholder jika gambar tidak ditemukan

## Routes

### Frontend
- `/` - Home
- `/kategori` - Kategori resep dengan filter
- `/resep/{slug}` - Detail resep
- `/favorite` - Resep favorit (requires auth)
- `/login` - Login
- `/register` - Registrasi

### Admin
- `/admin` - Dashboard admin (requires auth + admin role)
- `/admin/recipes` - Kelola resep
- `/admin/ingredients` - Kelola bahan
- `/admin/users` - Kelola user

### API
- `/api/ingredients?term=` - Pencarian bahan (untuk Select2)

## Catatan Penting

1. **Storage Link**: Pastikan menjalankan `php artisan storage:link` setelah setup
2. **Permissions**: Pastikan folder `storage/app/public/recipes` memiliki permission write
3. **Cache**: Clear cache jika ada masalah dengan gambar: `php artisan cache:clear`
4. **Admin Access**: Hanya user dengan `role = 'admin'` yang bisa mengakses `/admin/*`

## Troubleshooting

### Gambar tidak muncul
1. Pastikan storage link sudah dibuat: `php artisan storage:link`
2. Cek folder `storage/app/public/recipes/` ada dan bisa ditulis
3. Clear cache: `php artisan cache:clear`
4. Cek log di `storage/logs/laravel.log` untuk error upload

### Route tidak ditemukan
- Pastikan semua migrations sudah dijalankan: `php artisan migrate`
- Clear route cache: `php artisan route:clear`

### Permission denied
- Pastikan folder `storage` dan `bootstrap/cache` memiliki permission write

## License

MIT License

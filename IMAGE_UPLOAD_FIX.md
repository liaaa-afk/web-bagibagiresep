# Perbaikan Sistem Upload & Display Image

## Masalah yang Ditemukan

1. Image yang diupload tidak muncul di web/dashboard
2. Selalu muncul default image placeholder
3. File sudah tersimpan di storage tapi tidak ditampilkan

## Root Cause

Accessor `getImageUrlAttribute()` di model Recipe menggunakan logic yang terlalu ketat dengan pengecekan `exists()`, yang mungkin gagal karena:
- Path format yang tidak konsisten
- Storage link issue
- Timing issue saat file baru diupload

## Solusi yang Diterapkan

### 1. Perbaikan Model Recipe (app/Models/Recipe.php)

**Sebelum:**
- Mengecek `Storage::disk('public')->exists()` sebelum return URL
- Jika file tidak ditemukan, langsung return placeholder

**Sesudah:**
- Tidak mengecek exists (biarkan browser handle 404 jika file tidak ada)
- Hanya return placeholder jika `$this->image` benar-benar null/empty
- Selalu return URL dari path yang ada di database
- Normalisasi path untuk handle berbagai format

### 2. Perbaikan Controller (app/Http/Controllers/Admin/RecipeController.php)

**Store Method:**
- Menggunakan `Storage::disk('public')->putFileAs()` untuk upload
- Nama file unik: `time() . '_' . Str::slug($title) . '.' . extension`
- Sanitasi filename dengan `preg_replace()`
- Simpan path relatif: `recipes/xxx.jpg` (bukan full path)
- Verifikasi file tersimpan sebelum commit
- Logging lengkap untuk debugging

**Update Method:**
- Jika upload gambar baru: hapus file lama dengan `Storage::disk('public')->delete()`
- Jika tidak upload baru: pertahankan `$oldImagePath`
- Semua dalam `DB::transaction()`

### 3. Perbaikan Views

**Frontend (home, category, favorite, RD):**
- Semua `<img>` menggunakan `{{ $recipe->image_url }}`
- Lazy loading: `loading="lazy"`
- Error handling: `onerror="this.src='placeholder'"`

**Admin:**
- Preview client-side dengan FileReader
- Preview server-side di form edit
- Cache busting dengan timestamp di index

### 4. Storage Link

Pastikan symbolic link sudah dibuat:
```bash
php artisan storage:link
```

Link akan membuat: `public/storage` → `storage/app/public`

## Alur Upload Image

1. **User upload file** → Form dengan `enctype="multipart/form-data"`
2. **Controller menerima** → `$request->hasFile('image')`
3. **Generate filename** → `time() . '_' . Str::slug($title) . '.' . extension`
4. **Simpan ke storage** → `Storage::disk('public')->putFileAs('recipes', $file, $filename)`
5. **Simpan path ke DB** → `recipes/xxx.jpg` (relative path)
6. **Accessor generate URL** → `asset('storage/recipes/xxx.jpg')`
7. **View menampilkan** → `<img src="{{ $recipe->image_url }}">`

## Format Path di Database

- ✅ **Benar**: `recipes/1762677797_nasi-goreng-spesial.jpg`
- ❌ **Salah**: `public/recipes/xxx.jpg`
- ❌ **Salah**: `storage/recipes/xxx.jpg`
- ❌ **Salah**: Full absolute path

## Testing

Setelah perbaikan, test dengan:

1. **Upload gambar baru:**
   - Buka `/admin/recipes/create`
   - Upload gambar
   - Submit form
   - Cek apakah gambar muncul di index dan frontend

2. **Update gambar:**
   - Edit resep yang sudah ada
   - Upload gambar baru
   - Pastikan gambar lama terhapus
   - Gambar baru muncul

3. **Edit tanpa upload:**
   - Edit resep
   - Jangan upload gambar baru
   - Submit form
   - Pastikan gambar lama tetap ada

## Troubleshooting

Jika gambar masih tidak muncul:

1. **Cek storage link:**
   ```bash
   php artisan storage:link
   ```

2. **Cek file di storage:**
   ```bash
   ls storage/app/public/recipes/
   ```

3. **Cek file di public:**
   ```bash
   ls public/storage/recipes/
   ```

4. **Cek log:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

5. **Clear cache:**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan view:clear
   ```

6. **Cek permissions:**
   - Pastikan folder `storage/app/public/recipes` bisa ditulis
   - Pastikan `public/storage` adalah symbolic link yang valid

## Catatan Penting

- Path di database harus relatif: `recipes/xxx.jpg`
- Accessor akan otomatis prepend `storage/` untuk URL
- Tidak perlu mengecek exists di accessor (biarkan browser handle)
- Selalu gunakan `asset('storage/...')` untuk URL
- Storage link harus dibuat setelah setup


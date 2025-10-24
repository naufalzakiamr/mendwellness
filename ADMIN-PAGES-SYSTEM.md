# Sistem Admin Pages - Mend Wellness Clinic

## Overview
Sistem manajemen halaman dinamis yang memungkinkan admin untuk menambah, edit, dan mengelola halaman website melalui panel admin. Halaman yang dibuat akan otomatis muncul di menu navigasi website publik.

## Fitur Utama

### ✅ Panel Admin
- **Login Admin**: Akses melalui `/admin/dashboard`
- **Kelola Halaman**: Menu "Kelola Halaman" di sidebar admin
- **CRUD Operations**: Create, Read, Update, Delete halaman
- **Preview**: Lihat halaman sebelum publish
- **Status Control**: Aktif/nonaktif halaman

### ✅ Manajemen Konten
- **Rich Text Editor**: Support HTML untuk formatting
- **SEO Friendly**: Meta description dan slug otomatis
- **Sort Order**: Atur urutan menu navigasi
- **Auto Slug**: URL otomatis dari judul halaman

### ✅ Website Publik
- **Menu Dinamis**: Halaman otomatis muncul di navigasi
- **Responsive Design**: Tampilan optimal di semua device
- **SEO Optimized**: Meta tags dan struktur yang baik
- **Clean URLs**: Format `/pages/slug-halaman`

## Struktur Database

### Tabel: `pages`
```sql
- id (bigint, primary key)
- title (string) - Judul halaman
- slug (string, unique) - URL slug
- content (longtext) - Konten HTML
- meta_description (string, nullable) - Deskripsi SEO
- is_active (boolean) - Status aktif/nonaktif
- sort_order (integer) - Urutan di menu
- created_at (timestamp)
- updated_at (timestamp)
```

## File Structure

### Models
- `app/Models/Page.php` - Model untuk halaman

### Controllers
- `app/Http/Controllers/Admin/PageController.php` - Admin CRUD
- `app/Http/Controllers/PageController.php` - Public display

### Views
- `resources/views/admin/pages/index.blade.php` - List halaman
- `resources/views/admin/pages/create.blade.php` - Form tambah
- `resources/views/admin/pages/edit.blade.php` - Form edit
- `resources/views/pages/show.blade.php` - Tampilan publik

### Routes
```php
// Admin routes (requires auth + admin permission)
Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('pages', AdminPageController::class);
});

// Public routes
Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');
```

## Cara Penggunaan

### 1. Akses Admin Panel
1. Login sebagai admin di `/admin/dashboard`
2. Klik menu "Kelola Halaman" di sidebar

### 2. Tambah Halaman Baru
1. Klik tombol "Tambah Halaman Baru"
2. Isi form:
   - **Judul Halaman**: Akan menjadi judul dan URL
   - **Deskripsi Meta**: Untuk SEO (opsional)
   - **Konten**: Gunakan HTML untuk formatting
   - **Urutan Menu**: Angka kecil muncul lebih dulu
   - **Status**: Centang untuk mengaktifkan
3. Klik "Simpan Halaman"

### 3. Edit Halaman
1. Di list halaman, klik tombol edit (ikon pensil)
2. Ubah konten sesuai kebutuhan
3. Klik "Simpan Perubahan"

### 4. Mengelola Status
- **Aktif**: Halaman muncul di menu navigasi
- **Nonaktif**: Halaman tersembunyi dari publik
- **Urutan**: Kontrol posisi di menu navigasi

## HTML Tips untuk Konten

### Struktur Dasar
```html
<h2>Judul Bagian</h2>
<p>Paragraf teks dengan <strong>teks tebal</strong> dan <em>teks miring</em>.</p>

<h3>Sub Judul</h3>
<ul>
    <li>Item list pertama</li>
    <li>Item list kedua</li>
</ul>
```

### Link dan Gambar
```html
<a href="/kontak">Link ke halaman kontak</a>
<img src="/assets/gambar.jpg" alt="Deskripsi gambar" style="max-width: 100%;">
```

### Tabel
```html
<table class="table">
    <thead>
        <tr>
            <th>Kolom 1</th>
            <th>Kolom 2</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Data 1</td>
            <td>Data 2</td>
        </tr>
    </tbody>
</table>
```

## Styling Otomatis

Halaman publik menggunakan CSS khusus untuk:
- Typography yang konsisten
- Spacing yang baik
- Responsive images
- Styled tables
- Blockquotes
- List formatting

## Keamanan

### Akses Control
- Hanya admin yang dapat mengelola halaman
- Middleware `auth` dan `can:admin` melindungi routes
- Validasi input untuk mencegah XSS

### Validasi
- Title: Required, max 255 karakter
- Content: Required
- Meta description: Optional, max 255 karakter
- Sort order: Integer, minimum 0

## SEO Features

### Auto-Generated Slug
- Slug dibuat otomatis dari judul
- Format: lowercase, strip special chars, replace spaces with hyphens
- Unique constraint mencegah duplikasi

### Meta Tags
- Title tag menggunakan judul halaman
- Meta description untuk search engines
- Clean URL structure

## Instalasi & Setup

### 1. Jalankan Migration
```bash
php artisan migrate
```

### 2. Seed Data Contoh
```bash
php artisan db:seed --class=PageSeeder
```

### 3. Akses Admin
1. Login sebagai admin
2. Buka `/admin/dashboard`
3. Klik "Kelola Halaman"

## Contoh Halaman

Seeder akan membuat 1 halaman contoh:
1. **Dokter Kami** (`/pages/dokter-kami`)

Admin dapat menambahkan halaman lain seperti:
- Layanan Kami
- Fasilitas
- Galeri
- Berita
- Dan halaman lainnya sesuai kebutuhan

## Troubleshooting

### Halaman Tidak Muncul di Menu
- Pastikan status halaman "Aktif"
- Check sort_order untuk urutan yang benar
- Clear cache jika diperlukan

### Error 404 pada Halaman
- Pastikan slug unik dan valid
- Check route configuration
- Verify halaman status aktif

### Permission Denied
- Pastikan user memiliki role admin
- Check middleware configuration
- Verify authentication

## Future Enhancements

Fitur yang bisa ditambahkan:
- Rich text editor (TinyMCE/CKEditor)
- Image upload manager
- Page templates
- Categories/tags
- Search functionality
- Page analytics
- Revision history
- Bulk operations

---

**Status**: ✅ Ready to Use
**Version**: 1.0
**Last Updated**: October 2024
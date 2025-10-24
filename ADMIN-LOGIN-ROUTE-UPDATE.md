# Update Admin Login Route

## Perubahan yang Dilakukan

Sistem login admin telah diubah agar menggunakan route `/admin` langsung untuk login, bukan `/admin/login`.

### Perubahan Route (routes/web.php)

**Sebelum:**
```php
Route::get('/admin', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('admin.login');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    // ...
});
```

**Sesudah:**
```php
Route::get('/admin', [AdminAuthController::class, 'showLoginOrDashboard'])->name('admin');
Route::post('/admin', [AdminAuthController::class, 'login'])->name('admin.login.post');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        // ...
    });
});
```

### Perubahan Controller (AdminAuthController.php)

- Ditambahkan method `showLoginOrDashboard()` yang menangani logika:
  - Jika sudah login → redirect ke dashboard
  - Jika belum login → tampilkan form login
- Method `logout()` sekarang redirect ke `/admin` bukan `/admin/login`

### Cara Kerja Baru

1. **Akses `/admin`:**
   - Jika belum login → tampil form login
   - Jika sudah login → redirect ke dashboard

2. **Submit form login:**
   - POST ke `/admin`
   - Jika berhasil → redirect ke `/admin/dashboard`
   - Jika gagal → kembali ke form login dengan error

3. **Logout:**
   - Redirect ke `/admin` (form login)

### Keuntungan

- URL lebih sederhana dan intuitif
- Admin tidak perlu mengingat `/admin/login`
- Konsisten dengan ekspektasi pengguna
- Mengurangi kebingungan routing
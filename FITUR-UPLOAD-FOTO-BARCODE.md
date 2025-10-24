# Fitur Upload Foto Barcode

## Deskripsi
Fitur ini memungkinkan pengguna untuk mengambil foto barcode QR pada halaman reservasi untuk mempermudah akses di kemudian hari.

## Fitur yang Ditambahkan

### 1. UI Upload Foto
- Area upload dengan drag & drop styling
- Tombol untuk mengambil foto dari kamera atau galeri
- Preview foto sebelum disimpan
- Tombol simpan dan ambil ulang

### 2. Functionality
- **Ambil Foto**: Menggunakan kamera device atau pilih dari galeri
- **Preview**: Menampilkan foto sebelum disimpan
- **Upload**: Menyimpan foto ke server
- **Feedback**: Notifikasi sukses/gagal upload

### 3. Backend Support
- Route: `POST /reservasi/upload-barcode-photo`
- Controller: `ReservasiController@uploadBarcodePhoto`
- Validasi: Image files (jpeg, png, jpg, gif) max 2MB
- Storage: `public/uploads/barcode-photos/`

## Cara Penggunaan

1. **Akses halaman**: `/reservasi-sekarang`
2. **Upload foto**: 
   - Tap area "Upload Foto Barcode"
   - Pilih "Ambil foto" atau "Pilih dari galeri"
   - Preview foto akan muncul
3. **Simpan**: Klik tombol "Simpan" untuk upload ke server
4. **Ambil ulang**: Klik "Ambil Ulang" jika ingin foto baru

## Technical Details

### File yang Dimodifikasi
- `resources/views/reservasi/barcode.blade.php` - UI dan JavaScript
- `app/Http/Controllers/ReservasiController.php` - Upload handler
- `routes/web.php` - Route upload

### Validasi Upload
- Format: JPEG, PNG, JPG, GIF
- Ukuran maksimal: 2MB
- Nama file: `barcode_timestamp.extension`

### Response Format
```json
{
    "success": true,
    "message": "Foto berhasil disimpan!",
    "filename": "barcode_1698123456.jpg",
    "path": "/uploads/barcode-photos/barcode_1698123456.jpg"
}
```

## Styling
- Konsisten dengan tema hijau klinik
- Responsive design untuk mobile
- Animasi dan feedback visual
- Bootstrap icons untuk UI elements
# Editor Troubleshooting Guide

## Masalah: TinyMCE Tidak Bisa Diketik

### 🔍 **Kemungkinan Penyebab:**

1. **JavaScript Error** - TinyMCE tidak load dengan benar
2. **CDN Issue** - Koneksi ke CDN TinyMCE bermasalah  
3. **Browser Compatibility** - Browser tidak support
4. **Conflict** - Konflik dengan JavaScript lain

### 🛠️ **Solusi yang Sudah Diterapkan:**

#### **1. Downgrade ke TinyMCE 5**
- Menggunakan versi yang lebih stabil
- Konfigurasi yang disederhanakan
- Error handling yang lebih baik

#### **2. DOMContentLoaded Wrapper**
```javascript
document.addEventListener('DOMContentLoaded', function() {
    tinymce.init({
        // konfigurasi
    });
});
```

#### **3. Setup Callback**
```javascript
setup: function (editor) {
    editor.on('init', function () {
        console.log('TinyMCE initialized successfully');
        editor.focus();
    });
}
```

### 🔧 **Cara Testing:**

#### **1. Cek Console Browser**
1. Buka Developer Tools (F12)
2. Lihat tab Console
3. Cari error JavaScript
4. Jika ada error TinyMCE, laporkan

#### **2. Test Simple Editor**
Jika TinyMCE masih bermasalah, gunakan editor sederhana:
```
http://127.0.0.1:8000/admin/pages-simple/create
```

#### **3. Manual Check**
1. Buka halaman admin
2. Klik "Tambah Halaman Baru"  
3. Tunggu 3-5 detik untuk TinyMCE load
4. Klik di area editor
5. Coba ketik

### 🚀 **Alternative Solutions:**

#### **Option 1: Simple HTML Editor**
- Toolbar dengan button formatting
- Upload gambar dengan preview
- Template cepat untuk konten
- Akses: `/admin/pages-simple/create`

#### **Option 2: Textarea + Toolbar**
- Textarea biasa dengan HTML
- Button untuk insert HTML tags
- Image upload dengan base64
- Lebih reliable, tapi perlu basic HTML knowledge

#### **Option 3: Different WYSIWYG**
Jika TinyMCE tetap bermasalah, bisa ganti ke:
- **CKEditor** - Alternative populer
- **Quill.js** - Lightweight editor
- **Summernote** - Bootstrap-based editor

### 📋 **Quick Fix Steps:**

#### **Step 1: Clear Cache**
```bash
# Clear browser cache
Ctrl + F5 (hard refresh)

# Clear Laravel cache (if any)
php artisan cache:clear
php artisan view:clear
```

#### **Step 2: Check Network**
1. Buka Developer Tools → Network tab
2. Refresh halaman
3. Cek apakah `tinymce.min.js` berhasil load
4. Jika gagal, ada masalah koneksi CDN

#### **Step 3: Test Different Browser**
- Chrome
- Firefox  
- Edge
- Safari (Mac)

### 🎯 **Current Status:**

#### **TinyMCE Configuration:**
- ✅ Downgrade ke versi 5 (lebih stabil)
- ✅ DOMContentLoaded wrapper
- ✅ Error handling & callbacks
- ✅ Simplified toolbar
- ✅ Image upload support

#### **Fallback Options:**
- ✅ Simple HTML editor tersedia
- ✅ Manual HTML input
- ✅ Template shortcuts
- ✅ Image upload working

### 💡 **Recommendations:**

#### **For Admin Users:**
1. **Try TinyMCE first** - Tunggu 5 detik untuk load
2. **If not working** - Gunakan simple editor
3. **Basic HTML** - Pelajari tag dasar: `<h2>`, `<p>`, `<strong>`, `<ul>`, `<li>`

#### **For Developers:**
1. **Monitor console** untuk error JavaScript
2. **Test different CDN** jika koneksi bermasalah
3. **Consider local TinyMCE** untuk production

---

**Current Working Solutions:**
- ✅ Simple Editor: `/admin/pages-simple/create`
- ✅ TinyMCE (if working): `/admin/pages/create`
- ✅ Both support image upload and formatting
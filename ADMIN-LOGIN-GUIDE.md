# Admin Login Guide - Mend Wellness Clinic

## 🔐 **Kredensial Admin**

### **Email:** `mendwellnessadmin@gmail.com`
### **Password:** `admin123`

## 🚀 **Cara Login Admin**

### **Step 1: Akses Halaman Login**
```
http://127.0.0.1:8000/admin/login
```

### **Step 2: Masukkan Kredensial**
- **Email:** mendwellnessadmin@gmail.com
- **Password:** admin123

### **Step 3: Klik "Masuk ke Admin Panel"**
- Akan redirect ke dashboard admin
- Sekarang bisa kelola halaman

## 📋 **Fitur Admin Panel**

### **1. Dashboard Admin**
- Statistik halaman (total, aktif, draft)
- Quick actions untuk kelola konten
- Monitor menu navigasi saat ini

### **2. Kelola Halaman**
- **Tambah halaman baru** dengan editor yang reliable
- **Edit halaman** existing
- **Hapus halaman** yang tidak diperlukan
- **Aktifkan/nonaktifkan** halaman

### **3. Simple HTML Editor**
- ✅ **Toolbar Visual** - Bold, Italic, Heading, List, Image
- ✅ **Upload Gambar** - Klik ikon gambar → Browse file
- ✅ **HTML Support** - Bisa ketik HTML langsung
- ✅ **Real-time Preview** - Lihat hasil di website

## 🎯 **Cara Menggunakan Editor**

### **Text Formatting:**
1. **Bold:** Pilih teks → Klik tombol **B**
2. **Italic:** Pilih teks → Klik tombol *I*
3. **Heading:** Klik H2 atau H3 → Otomatis insert heading

### **Lists:**
1. **Bullet List:** Klik ikon bullet (•)
2. **Numbered List:** Klik ikon numbering (1,2,3)

### **Images:**
1. **Klik ikon gambar** di toolbar
2. **Browse file** dari komputer
3. **Gambar otomatis insert** ke konten
4. **Responsive** - Otomatis resize untuk mobile

### **HTML Manual:**
```html
<h2>Judul Bagian</h2>
<p>Paragraf teks dengan <strong>bold</strong> dan <em>italic</em>.</p>
<ul>
    <li>Item list 1</li>
    <li>Item list 2</li>
</ul>
<img src="path/to/image.jpg" alt="Deskripsi" style="max-width: 100%;">
```

## 🔧 **Workflow Admin**

### **Membuat Halaman Baru:**
1. Login → Dashboard → "Kelola Halaman"
2. Klik "Tambah Halaman Baru"
3. Isi judul: "Layanan Kami"
4. Gunakan toolbar untuk formatting:
   - Ketik teks
   - Pilih teks → Bold/Italic
   - Klik H2 untuk heading
   - Upload gambar
5. Set status "Aktif" ✅
6. Klik "Simpan Halaman"
7. **Halaman otomatis muncul di menu navigasi!**

### **Edit Halaman Existing:**
1. Dashboard → "Kelola Halaman"
2. Klik ikon pensil di halaman yang ingin diedit
3. Edit konten dengan toolbar
4. Klik "Simpan Perubahan"

### **Logout:**
- Klik tombol "Logout" di pojok kanan atas admin panel

## 🎨 **Tips Konten**

### **Struktur Halaman yang Baik:**
```html
<h2>Judul Utama</h2>
<p>Paragraf pembuka yang menarik...</p>

<img src="gambar.jpg" alt="Deskripsi" style="max-width: 100%;">

<h3>Sub Bagian</h3>
<ul>
    <li>Point penting 1</li>
    <li>Point penting 2</li>
    <li>Point penting 3</li>
</ul>

<p><strong>Call to action atau kesimpulan.</strong></p>
```

### **Upload Gambar:**
- **Format:** JPG, PNG, GIF, WebP
- **Ukuran:** Maksimal 2MB per gambar
- **Otomatis responsive** untuk semua device

## 🔒 **Keamanan**

### **Akses Terbatas:**
- Hanya email `mendwellnessadmin@gmail.com` yang bisa login
- Password terenkripsi di database
- Session timeout otomatis

### **Logout Otomatis:**
- Session akan expire setelah tidak aktif
- Klik "Logout" untuk keluar manual

## 🚀 **Status**

**✅ READY TO USE**

- Login admin berfungsi dengan kredensial yang diberikan
- Editor HTML reliable tanpa dependency external
- Upload gambar working
- Menu navigasi otomatis update
- Logout system implemented

---

**Login Credentials:**
- **URL:** `http://127.0.0.1:8000/admin/login`
- **Email:** `mendwellnessadmin@gmail.com`
- **Password:** `admin123`
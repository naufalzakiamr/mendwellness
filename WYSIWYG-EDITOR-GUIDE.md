# WYSIWYG Editor Guide - Mend Wellness Clinic

## Overview
Sistem editor WYSIWYG (What You See Is What You Get) yang memungkinkan admin menambahkan konten dengan mudah tanpa perlu coding HTML. Editor menggunakan TinyMCE yang user-friendly seperti Microsoft Word.

## ✅ Fitur Editor

### **📝 Text Editing**
- **Bold & Italic**: Pilih teks → Klik B atau I
- **Headings**: Pilih "Blocks" → Pilih Heading 1, 2, 3, dst
- **Colors**: Pilih teks → Klik ikon warna
- **Alignment**: Left, Center, Right, Justify

### **🖼️ Image Upload**
- **Cara 1**: Klik ikon gambar di toolbar → Browse file → Select
- **Cara 2**: Drag & drop gambar langsung ke editor
- **Format**: JPG, PNG, GIF, WebP (max 2MB)
- **Auto Resize**: Gambar otomatis responsive

### **📋 Lists & Structure**
- **Bullet Lists**: Klik ikon bullet (•)
- **Numbered Lists**: Klik ikon numbering (1,2,3)
- **Indent/Outdent**: Atur level list dengan indent

### **🔗 Links**
- Pilih teks → Klik ikon link → Masukkan URL
- Support internal links (/tentang) dan external (https://...)

### **📊 Tables**
- Klik ikon table → Pilih ukuran → Insert
- Right-click pada table untuk edit properties

## 🎯 Cara Menggunakan

### **1. Membuat Halaman Baru**
1. Login admin → `/admin`
2. Klik "Kelola Halaman" → "Tambah Halaman Baru"
3. Isi judul halaman
4. Gunakan editor untuk konten:

#### **Contoh: Membuat Halaman Layanan**
```
1. Ketik judul: "Layanan Kami"
2. Di editor, ketik: "Layanan Kesehatan Terpadu"
3. Pilih teks → Blocks → Heading 2
4. Enter → Ketik paragraf deskripsi
5. Klik ikon gambar → Upload foto klinik
6. Ketik "Poli Spesialis" → Jadikan Heading 3
7. Klik bullet list → Ketik daftar poli
```

### **2. Menambah Gambar**
1. **Posisikan cursor** di tempat yang diinginkan
2. **Klik ikon gambar** di toolbar
3. **Browse file** → Pilih gambar dari komputer
4. **Gambar otomatis muncul** di konten
5. **Klik gambar** untuk resize atau edit properties

### **3. Formatting Text**
```
Bold: Pilih teks → Klik B
Italic: Pilih teks → Klik I
Heading: Pilih teks → Blocks → Heading 2
Color: Pilih teks → Klik ikon warna → Pilih warna
```

### **4. Membuat List**
```
1. Ketik item pertama
2. Klik ikon bullet (•) atau numbering (1,2,3)
3. Enter → Ketik item berikutnya
4. Enter 2x untuk keluar dari list
```

## 📋 Template Konten

### **Template Layanan Medis**
```
Judul: Layanan Kami

Konten:
[Heading 2] Layanan Kesehatan Terpadu
[Paragraf] Mend Wellness Clinic menyediakan berbagai layanan kesehatan komprehensif untuk memenuhi kebutuhan Anda dan keluarga.

[Gambar] Upload foto klinik atau fasilitas

[Heading 3] Poli Umum
[Paragraf] Pelayanan kesehatan dasar dengan dokter umum berpengalaman.

[Heading 3] Poli Spesialis
[Bullet List]
• Poli Anak
• Poli Kandungan  
• Poli Gigi
• Poli Mata
• Poli THT
```

### **Template Profil Dokter**
```
Judul: Dr. Nama Dokter

Konten:
[Gambar] Foto dokter

[Heading 2] Dr. Nama Dokter, Sp.XX
[Paragraf] Spesialisasi: Spesialis...
[Paragraf] Pengalaman: ... tahun

[Heading 3] Pendidikan
[Bullet List]
• S1 Kedokteran - Universitas...
• Spesialis - Universitas...
• Fellowship - ...

[Heading 3] Keahlian
[Bullet List]
• Keahlian 1
• Keahlian 2
```

### **Template Fasilitas**
```
Judul: Fasilitas Kami

Konten:
[Heading 2] Fasilitas Modern untuk Kesehatan Anda
[Paragraf] Mend Wellness Clinic dilengkapi dengan fasilitas medis terdepan.

[Gambar] Foto fasilitas utama

[Heading 3] Teknologi Medis Terkini
[Bullet List]
• MRI 1.5 Tesla - Untuk pemeriksaan detail
• CT-Scan 64 Slice - Imaging berkualitas tinggi
• USG 4D - Pemeriksaan kandungan

[Gambar] Foto peralatan medis
```

## 🎨 Tips Design

### **Struktur Konten yang Baik**
1. **Heading 2** untuk judul utama
2. **Paragraf** untuk deskripsi
3. **Gambar** untuk visual menarik
4. **Heading 3** untuk sub-bagian
5. **Lists** untuk informasi terstruktur

### **Penggunaan Gambar**
- **Ukuran**: Maksimal 2MB per gambar
- **Format**: JPG untuk foto, PNG untuk logo/grafik
- **Posisi**: Letakkan setelah heading atau paragraf
- **Alt Text**: Otomatis menggunakan nama file

### **Typography**
- **Heading 2**: Untuk judul utama halaman
- **Heading 3**: Untuk sub-bagian
- **Bold**: Untuk penekanan penting
- **Lists**: Untuk informasi yang mudah dibaca

## 🔧 Technical Details

### **TinyMCE Configuration**
- **Height**: 400px
- **Plugins**: Image, Lists, Links, Tables, etc.
- **Toolbar**: Simplified untuk kemudahan
- **Templates**: Pre-built content templates

### **Image Handling**
- **Client-side**: Base64 encoding untuk preview
- **Server-side**: Upload ke `/public/uploads/images/`
- **Responsive**: Auto-resize untuk mobile

### **Content Storage**
- **Format**: HTML disimpan di database
- **Sanitization**: TinyMCE built-in security
- **Validation**: Laravel validation rules

## 🚀 Workflow Admin

### **Membuat Halaman Baru**
1. `/admin` → "Kelola Halaman" → "Tambah Halaman Baru"
2. Isi judul (slug otomatis dibuat)
3. Gunakan editor WYSIWYG untuk konten
4. Set urutan menu dan status aktif
5. Save → Halaman otomatis muncul di navigasi

### **Edit Halaman Existing**
1. `/admin` → "Kelola Halaman" → Klik edit (ikon pensil)
2. Edit konten dengan editor
3. Preview perubahan
4. Save → Perubahan langsung terlihat

### **Mengelola Gambar**
- Gambar tersimpan di `/public/uploads/images/`
- Nama file: `timestamp_random.extension`
- Akses via URL: `/uploads/images/filename.jpg`

## ✅ Status

**🎉 READY TO USE**

- WYSIWYG Editor terintegrasi
- Image upload berfungsi
- Templates tersedia
- User-friendly interface
- No coding required!

---

**Admin dapat langsung mulai membuat konten tanpa perlu pengetahuan HTML!** 🚀
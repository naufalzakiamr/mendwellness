# 📚 Panduan Lengkap Admin: Mengelola Website Mend Wellness Clinic

## 🚀 Cara Login Admin

1. Buka browser dan ketik: `http://localhost/admin/login`
2. Masukkan kredensial:
   - **Email:** `mendwellnessadmin@gmail.com`
   - **Password:** `admin123`
3. Klik "Login"

---

## 📝 Menambah Halaman Baru (TANPA CODING!)

### Langkah 1: Masuk ke Kelola Halaman
1. Setelah login, klik **"Kelola Halaman"** di sidebar
2. Klik tombol **"Tambah Halaman Baru"**

### Langkah 2: Isi Informasi Dasar
1. **Judul Halaman:** Ketik judul yang ingin muncul di menu
   - Contoh: "Profil Dokter Kami", "Jadwal Praktek", "Fasilitas Klinik"
2. **Deskripsi Singkat:** (Opsional) Deskripsi untuk Google

### Langkah 3: Tulis Konten
Gunakan tombol-tombol di toolbar untuk menambah konten:

#### 🔤 **Tombol "Judul"**
- Klik untuk menambah judul bagian
- Akan muncul: `<h2>Judul Bagian</h2>`
- Ganti "Judul Bagian" dengan judul yang Anda inginkan

#### 📄 **Tombol "Paragraf"**
- Klik untuk menambah paragraf
- Akan muncul template paragraf
- Ganti dengan teks Anda sendiri

#### 📋 **Tombol "Daftar"**
- Klik untuk membuat daftar/list
- Akan muncul 3 poin, edit sesuai kebutuhan
- Tambah atau kurangi poin sesuai kebutuhan

#### 🖼️ **Tombol "Gambar"**
- Klik tombol "Gambar"
- Masukkan URL gambar (contoh: https://example.com/foto.jpg)
- Gambar akan otomatis muncul di konten

### Langkah 4: Pengaturan Menu

#### ✅ **Tampilkan di Menu Website**
- **CENTANG** = Halaman muncul di menu utama
- **TIDAK CENTANG** = Halaman tersembunyi dari menu

#### 📍 **Posisi di Menu**
Pilih posisi dari dropdown:
- **Posisi 1** = Paling kiri (setelah "Beranda")
- **Posisi 5** = Di tengah
- **Posisi 10** = Paling kanan (sebelum "Kontak")

#### 🔄 **Aktifkan Halaman**
- **CENTANG** = Pengunjung bisa mengakses halaman
- **TIDAK CENTANG** = Halaman tidak bisa diakses (draft)

### Langkah 5: Simpan
1. Klik tombol **"Simpan Halaman"**
2. Sistem akan memberikan notifikasi:
   - ✅ **Jika ditampilkan di menu:** "Halaman sudah muncul di menu navigasi!"
   - ℹ️ **Jika tidak di menu:** "Halaman berhasil disimpan tapi tidak di menu"

---

## 🔧 Mengedit Halaman yang Sudah Ada

1. Masuk ke **"Kelola Halaman"**
2. Cari halaman yang ingin diedit
3. Klik tombol **pensil (✏️)** di kolom "Aksi"
4. Edit konten atau pengaturan
5. Klik **"Simpan Perubahan"**

---

## 🗑️ Menghapus Halaman

1. Masuk ke **"Kelola Halaman"**
2. Cari halaman yang ingin dihapus
3. Klik tombol **tong sampah (🗑️)** di kolom "Aksi"
4. Konfirmasi penghapusan

---

## 🧭 Mengatur Urutan Menu

### Cara Mengubah Urutan:
1. Edit halaman yang ingin dipindah
2. Ubah **"Posisi di Menu"** ke nomor yang diinginkan
3. Simpan perubahan

### Contoh Urutan Menu yang Baik:
```
Beranda | Tentang Kami | Layanan | Dokter Kami | Jadwal | Fasilitas | Kontak
   1           2           3           4          5         6         7
```

---

## 📖 Template Konten Siap Pakai

### Template 1: Profil Dokter
```
<h2>Dr. [Nama Dokter]</h2>
<p><strong>Spesialisasi:</strong> [Spesialisasi]</p>
<p><strong>Pengalaman:</strong> [Tahun] tahun</p>

<h3>Pendidikan</h3>
<ul>
<li>[Universitas] - [Gelar]</li>
<li>[Universitas] - [Gelar Spesialis]</li>
</ul>

<h3>Jadwal Praktek</h3>
<ul>
<li>Senin - Jumat: 08.00 - 16.00</li>
<li>Sabtu: 08.00 - 12.00</li>
</ul>
```

### Template 2: Layanan Medis
```
<h2>[Nama Layanan]</h2>
<p>[Deskripsi singkat layanan]</p>

<h3>Fasilitas yang Tersedia</h3>
<ul>
<li>[Fasilitas 1]</li>
<li>[Fasilitas 2]</li>
<li>[Fasilitas 3]</li>
</ul>

<h3>Jam Operasional</h3>
<p>Senin - Sabtu: 08.00 - 20.00</p>
<p>Minggu: 08.00 - 12.00</p>
```

### Template 3: Informasi Umum
```
<h2>[Judul Informasi]</h2>
<p>[Paragraf pembuka yang menjelaskan topik]</p>

<h3>Poin-Poin Penting</h3>
<ul>
<li>[Poin penting 1]</li>
<li>[Poin penting 2]</li>
<li>[Poin penting 3]</li>
</ul>

<p>Untuk informasi lebih lanjut, silakan hubungi kami di nomor telepon yang tersedia.</p>
```

---

## 🎯 Tips untuk Admin

### ✅ **Yang Sebaiknya Dilakukan:**
- Gunakan judul yang jelas dan mudah dipahami
- Buat konten yang informatif dan bermanfaat
- Atur urutan menu secara logis
- Selalu cek hasil di website setelah menyimpan

### ❌ **Yang Sebaiknya Dihindari:**
- Jangan gunakan judul yang terlalu panjang
- Jangan buat terlalu banyak menu (maksimal 8-10)
- Jangan lupa mengaktifkan halaman setelah selesai
- Jangan hapus halaman penting tanpa backup

### 🔍 **Cara Cek Hasil:**
1. Setelah menyimpan halaman, klik **"Cek Website"**
2. Lihat apakah menu sudah muncul dengan benar
3. Klik menu baru untuk memastikan halaman bisa diakses
4. Cek tampilan di HP dan komputer

---

## 🚨 Troubleshooting

### Masalah: Halaman tidak muncul di menu
**Solusi:**
1. Edit halaman tersebut
2. Pastikan **"Tampilkan di Menu Website"** dicentang
3. Pastikan **"Aktifkan Halaman"** dicentang
4. Simpan perubahan

### Masalah: Gambar tidak muncul
**Solusi:**
1. Pastikan URL gambar benar dan bisa diakses
2. Coba buka URL gambar di browser baru
3. Gunakan gambar dari sumber yang reliable (Google Drive, website resmi, dll)

### Masalah: Urutan menu tidak sesuai
**Solusi:**
1. Edit halaman yang posisinya salah
2. Ubah **"Posisi di Menu"** ke nomor yang benar
3. Ingat: nomor kecil = posisi kiri, nomor besar = posisi kanan

---

## 📞 Bantuan

Jika mengalami kesulitan:
1. Baca panduan ini kembali
2. Coba logout dan login ulang
3. Refresh halaman browser
4. Hubungi developer untuk bantuan teknis

---

**💡 Ingat:** Semua perubahan langsung terlihat di website. Selalu cek hasilnya setelah menyimpan!
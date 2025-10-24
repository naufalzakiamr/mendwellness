@extends('layouts.admin')

@section('title', 'Edit Halaman')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">✏️ Edit Halaman: {{ $page->title }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a href="/pages/{{ $page->slug }}" target="_blank" class="btn btn-outline-info">
                <i class="bi bi-eye"></i> Lihat Halaman
            </a>
        </div>
    </div>

    {{-- Alert untuk panduan --}}
    <div class="alert alert-warning mb-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-pencil-square fs-4 me-3"></i>
            <div>
                <h6 class="alert-heading mb-1">📝 Mode Edit</h6>
                <p class="mb-0">Anda sedang mengedit halaman "<strong>{{ $page->title }}</strong>". Perubahan akan langsung terlihat di website setelah disimpan.</p>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.pages.update', $page) }}" method="POST" id="pageForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-8">
                {{-- Informasi Dasar --}}
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informasi Dasar Halaman</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">
                                <strong>Judul Halaman</strong> <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $page->title) }}" required
                                   placeholder="Contoh: Profil Dokter Kami">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-info-circle"></i> URL saat ini: <code>/pages/{{ $page->slug }}</code>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Deskripsi Singkat (Opsional)</label>
                            <input type="text" class="form-control @error('meta_description') is-invalid @enderror" 
                                   id="meta_description" name="meta_description" 
                                   value="{{ old('meta_description', $page->meta_description) }}" 
                                   maxlength="255" placeholder="Deskripsi singkat tentang halaman ini">
                            @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Deskripsi ini akan muncul di hasil pencarian Google</div>
                        </div>
                    </div>
                </div>

                {{-- Konten Halaman --}}
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="bi bi-file-text me-2"></i>Konten Halaman</h6>
                    </div>
                    <div class="card-body">
                        {{-- Toolbar Sederhana --}}
                        <div class="mb-3">
                            <label class="form-label"><strong>Toolbar Formatting</strong></label>
                            <div class="btn-toolbar mb-2" role="toolbar">
                                <div class="btn-group me-2" role="group">
                                    <button type="button" class="btn btn-outline-dark btn-sm" onclick="insertText('heading')" title="Judul Besar">
                                        <i class="bi bi-type-h1"></i> Judul
                                    </button>
                                    <button type="button" class="btn btn-outline-dark btn-sm" onclick="insertText('paragraph')" title="Paragraf">
                                        <i class="bi bi-paragraph"></i> Paragraf
                                    </button>
                                </div>
                                <div class="btn-group me-2" role="group">
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="insertText('list')" title="Daftar">
                                        <i class="bi bi-list-ul"></i> Daftar
                                    </button>
                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="insertText('image')" title="Gambar">
                                        <i class="bi bi-image"></i> Gambar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">
                                <strong>Isi Konten</strong> <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" name="content" rows="12" required 
                                      placeholder="Ketik konten halaman di sini atau gunakan tombol di atas untuk menambah elemen...">{{ old('content', $page->content) }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                {{-- Status Halaman --}}
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="bi bi-info-square me-2"></i>Status Halaman</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Dibuat:</strong></td>
                                <td>{{ $page->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Diperbarui:</strong></td>
                                <td>{{ $page->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status Saat Ini:</strong></td>
                                <td>
                                    @if($page->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                    @if($page->show_in_navigation)
                                        <span class="badge bg-primary">Di Menu</span>
                                    @else
                                        <span class="badge bg-warning">Tidak di Menu</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- Pengaturan Menu --}}
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0"><i class="bi bi-menu-button-wide me-2"></i>Pengaturan Menu</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="show_in_navigation" 
                                       name="show_in_navigation" {{ old('show_in_navigation', $page->show_in_navigation ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="show_in_navigation">
                                    <strong>Tampilkan di Menu Website</strong>
                                </label>
                            </div>
                            <div class="form-text">
                                <i class="bi bi-info-circle text-primary"></i> 
                                Jika dicentang, halaman akan muncul di menu navigasi utama website
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="menu_position" class="form-label">Posisi di Menu</label>
                            <select class="form-select @error('menu_position') is-invalid @enderror" 
                                    id="menu_position" name="menu_position">
                                <option value="1" {{ old('menu_position', $page->sort_order) == '1' ? 'selected' : '' }}>1️⃣ Posisi 1 (Paling Kiri)</option>
                                <option value="2" {{ old('menu_position', $page->sort_order) == '2' ? 'selected' : '' }}>2️⃣ Posisi 2</option>
                                <option value="3" {{ old('menu_position', $page->sort_order) == '3' ? 'selected' : '' }}>3️⃣ Posisi 3</option>
                                <option value="4" {{ old('menu_position', $page->sort_order) == '4' ? 'selected' : '' }}>4️⃣ Posisi 4</option>
                                <option value="5" {{ old('menu_position', $page->sort_order) == '5' ? 'selected' : '' }}>5️⃣ Posisi 5</option>
                                <option value="6" {{ old('menu_position', $page->sort_order) == '6' ? 'selected' : '' }}>6️⃣ Posisi 6</option>
                                <option value="7" {{ old('menu_position', $page->sort_order) == '7' ? 'selected' : '' }}>7️⃣ Posisi 7</option>
                                <option value="8" {{ old('menu_position', $page->sort_order) == '8' ? 'selected' : '' }}>8️⃣ Posisi 8</option>
                                <option value="9" {{ old('menu_position', $page->sort_order) == '9' ? 'selected' : '' }}>9️⃣ Posisi 9</option>
                                <option value="10" {{ old('menu_position', $page->sort_order) == '10' ? 'selected' : '' }}>🔟 Posisi 10 (Paling Kanan)</option>
                            </select>
                            @error('menu_position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                       {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    <strong>Aktifkan Halaman</strong>
                                </label>
                            </div>
                            <div class="form-text">
                                <i class="bi bi-shield-check text-success"></i> 
                                Halaman yang tidak aktif tidak bisa diakses pengunjung
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Preview Menu --}}
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0"><i class="bi bi-eye me-2"></i>Preview Menu</h6>
                    </div>
                    <div class="card-body">
                        <div class="small">
                            <strong>Menu website akan terlihat seperti:</strong>
                            <div class="mt-2 p-2 bg-light rounded">
                                <span class="badge bg-primary me-1">Beranda</span>
                                <span class="badge bg-secondary me-1">Tentang</span>
                                <span class="badge bg-secondary me-1">Layanan</span>
                                <span class="badge bg-warning text-dark me-1" id="preview-page">{{ $page->title }}</span>
                                <span class="badge bg-secondary me-1">Kontak</span>
                            </div>
                            <div class="mt-2 text-muted">
                                <i class="bi bi-info-circle"></i> Preview akan update otomatis saat Anda mengetik judul
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Panduan Cepat --}}
                <div class="card">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="bi bi-question-circle me-2"></i>Panduan Cepat</h6>
                    </div>
                    <div class="card-body">
                        <div class="small">
                            <div class="mb-2">
                                <strong>📝 Menulis Konten:</strong><br>
                                Ketik langsung seperti di Microsoft Word
                            </div>
                            <div class="mb-2">
                                <strong>🖼️ Menambah Gambar:</strong><br>
                                Klik tombol "Gambar" → Masukkan URL gambar
                            </div>
                            <div class="mb-2">
                                <strong>📋 Membuat Daftar:</strong><br>
                                Klik tombol "Daftar" → Edit sesuai kebutuhan
                            </div>
                            <div>
                                <strong>💡 Tips:</strong><br>
                                Gunakan "Judul" untuk membuat bagian yang jelas
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex gap-3 justify-content-center">
                            <button type="submit" class="btn btn-success btn-lg px-4">
                                <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- JavaScript untuk kemudahan admin --}}
<script>
// Update preview saat mengetik judul
document.getElementById('title').addEventListener('input', function() {
    const title = this.value || '{{ $page->title }}';
    document.getElementById('preview-page').textContent = title;
});

// Fungsi untuk menambah konten dengan mudah
function insertText(type) {
    const textarea = document.getElementById('content');
    const cursorPos = textarea.selectionStart;
    let textToInsert = '';
    
    switch(type) {
        case 'heading':
            textToInsert = '\n\n<h2>Judul Bagian</h2>\n\n';
            break;
        case 'paragraph':
            textToInsert = '\n\n<p>Tulis paragraf di sini. Anda bisa menjelaskan informasi penting tentang topik yang sedang dibahas.</p>\n\n';
            break;
        case 'list':
            textToInsert = '\n\n<ul>\n<li>Poin pertama</li>\n<li>Poin kedua</li>\n<li>Poin ketiga</li>\n</ul>\n\n';
            break;
        case 'image':
            const imageUrl = prompt('Masukkan URL gambar (contoh: https://example.com/gambar.jpg):');
            if (imageUrl && imageUrl.trim() !== '') {
                textToInsert = '\n\n<img src="' + imageUrl.trim() + '" alt="Gambar" style="max-width: 100%; height: auto; border-radius: 8px; margin: 10px 0;">\n\n';
            }
            break;
    }
    
    if (textToInsert) {
        const newValue = textarea.value.substring(0, cursorPos) + textToInsert + textarea.value.substring(cursorPos);
        textarea.value = newValue;
        textarea.focus();
        textarea.setSelectionRange(cursorPos + textToInsert.length, cursorPos + textToInsert.length);
        
        // Tampilkan pesan sukses
        showSuccessMessage('Konten berhasil ditambahkan!');
    }
}

// Fungsi untuk menampilkan pesan sukses
function showSuccessMessage(message) {
    // Hapus pesan lama jika ada
    const oldAlert = document.querySelector('.temp-alert');
    if (oldAlert) {
        oldAlert.remove();
    }
    
    // Buat pesan baru
    const alertHtml = `
        <div class="alert alert-success alert-dismissible fade show temp-alert" role="alert">
            <i class="bi bi-check-circle me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Tambahkan di atas form
    const form = document.getElementById('pageForm');
    form.insertAdjacentHTML('afterbegin', alertHtml);
    
    // Auto remove setelah 3 detik
    setTimeout(function() {
        const alert = document.querySelector('.temp-alert');
        if (alert) {
            alert.remove();
        }
    }, 3000);
}

// Validasi form sebelum submit
document.getElementById('pageForm').addEventListener('submit', function(e) {
    const title = document.getElementById('title').value.trim();
    const content = document.getElementById('content').value.trim();
    
    if (!title) {
        e.preventDefault();
        alert('❌ Judul halaman harus diisi!');
        document.getElementById('title').focus();
        return;
    }
    
    if (!content) {
        e.preventDefault();
        alert('❌ Konten halaman harus diisi!');
        document.getElementById('content').focus();
        return;
    }
    
    // Tampilkan loading
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Menyimpan...';
    submitBtn.disabled = true;
});
</script>
@endsection
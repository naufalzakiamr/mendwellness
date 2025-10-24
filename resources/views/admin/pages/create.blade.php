@extends('layouts.admin')

@section('title', 'Tambah Halaman Baru')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Tambah Halaman Baru</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.pages.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Halaman <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Judul akan otomatis menjadi URL halaman</div>
                        </div>

                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Deskripsi Meta</label>
                            <input type="text" class="form-control @error('meta_description') is-invalid @enderror" 
                                   id="meta_description" name="meta_description" value="{{ old('meta_description') }}" 
                                   maxlength="255">
                            @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Deskripsi singkat untuk SEO (opsional)</div>
                        </div>

                        {{-- Editor Toolbar --}}
                        <div class="mb-2">
                            <label for="content" class="form-label">Konten Halaman <span class="text-danger">*</span></label>
                            <div class="btn-toolbar mb-2" role="toolbar">
                                <div class="btn-group me-2" role="group">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="formatText('bold')" title="Bold">
                                        <i class="bi bi-type-bold"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="formatText('italic')" title="Italic">
                                        <i class="bi bi-type-italic"></i>
                                    </button>
                                </div>
                                <div class="btn-group me-2" role="group">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="insertHeading(2)" title="Heading 2">
                                        H2
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="insertHeading(3)" title="Heading 3">
                                        H3
                                    </button>
                                </div>
                                <div class="btn-group me-2" role="group">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="insertList('ul')" title="Bullet List">
                                        <i class="bi bi-list-ul"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="insertList('ol')" title="Numbered List">
                                        <i class="bi bi-list-ol"></i>
                                    </button>
                                </div>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="insertImage()" title="Insert Image">
                                        <i class="bi bi-image"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" name="content" rows="15" required 
                                      style="font-family: monospace;">{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Gunakan toolbar di atas untuk formatting atau ketik HTML langsung</div>
                        </div>

                        {{-- Hidden file input for image upload --}}
                        <input type="file" id="imageInput" accept="image/*" style="display: none;">

                        {{-- Pengaturan Navigasi Menu --}}
                        <div class="card mb-4" style="background-color: #f8f9fa;">
                            <div class="card-header">
                                <h6 class="mb-0">🧭 Pengaturan Menu Navigasi</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="show_in_navigation" 
                                                       name="show_in_navigation" {{ old('show_in_navigation', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="show_in_navigation">
                                                    <strong>Tampilkan di Menu Navigasi</strong>
                                                </label>
                                            </div>
                                            <div class="form-text">Centang jika ingin halaman ini muncul di menu utama website</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="menu_position" class="form-label">Posisi di Menu</label>
                                            <select class="form-select @error('menu_position') is-invalid @enderror" 
                                                    id="menu_position" name="menu_position">
                                                <option value="1" {{ old('menu_position') == '1' ? 'selected' : '' }}>Posisi 1 (Paling Kiri)</option>
                                                <option value="2" {{ old('menu_position') == '2' ? 'selected' : '' }}>Posisi 2</option>
                                                <option value="3" {{ old('menu_position') == '3' ? 'selected' : '' }}>Posisi 3</option>
                                                <option value="4" {{ old('menu_position') == '4' ? 'selected' : '' }}>Posisi 4</option>
                                                <option value="5" {{ old('menu_position') == '5' ? 'selected' : '' }}>Posisi 5</option>
                                                <option value="6" {{ old('menu_position') == '6' ? 'selected' : '' }}>Posisi 6</option>
                                                <option value="7" {{ old('menu_position') == '7' ? 'selected' : '' }}>Posisi 7</option>
                                                <option value="8" {{ old('menu_position') == '8' ? 'selected' : '' }}>Posisi 8</option>
                                                <option value="9" {{ old('menu_position') == '9' ? 'selected' : '' }}>Posisi 9</option>
                                                <option value="10" {{ old('menu_position') == '10' ? 'selected' : '' }}>Posisi 10 (Paling Kanan)</option>
                                            </select>
                                            @error('menu_position')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Pilih posisi menu dari kiri ke kanan</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    <strong>Aktifkan Halaman</strong>
                                                </label>
                                            </div>
                                            <div class="form-text">Halaman yang tidak aktif tidak akan bisa diakses pengunjung</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Simpan Halaman
                            </button>
                            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">Cara Menggunakan Editor</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small">
                        <li class="mb-3">
                            <strong>📝 Menulis Teks:</strong><br>
                            Ketik langsung di editor seperti Microsoft Word. Gunakan toolbar untuk formatting.
                        </li>
                        <li class="mb-3">
                            <strong>🖼️ Menambah Gambar:</strong><br>
                            Klik ikon gambar di toolbar → Masukkan URL gambar → Gambar otomatis muncul di konten.
                            <br><small class="text-muted">Contoh URL: https://example.com/gambar.jpg</small>
                        </li>
                        <li class="mb-3">
                            <strong>🎨 Formatting:</strong><br>
                            • <strong>Bold/Italic</strong>: Pilih teks → Klik B atau I<br>
                            • <strong>Heading</strong>: Pilih "Blocks" → Pilih Heading<br>
                            • <strong>List</strong>: Klik ikon bullet atau numbering
                        </li>
                        <li class="mb-3">
                            <strong>🔗 Link:</strong><br>
                            Pilih teks → Klik ikon link → Masukkan URL
                        </li>
                        <li>
                            <strong>💡 Tips:</strong><br>
                            • Gunakan Heading untuk struktur yang jelas<br>
                            • Tambahkan gambar untuk menarik perhatian<br>
                            • Gunakan list untuk informasi yang mudah dibaca
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Simple HTML Editor --}}
<script>
let contentTextarea = document.getElementById('content');

function formatText(command) {
    let textarea = contentTextarea;
    let start = textarea.selectionStart;
    let end = textarea.selectionEnd;
    let selectedText = textarea.value.substring(start, end);
    
    if (selectedText) {
        let formattedText;
        if (command === 'bold') {
            formattedText = '<strong>' + selectedText + '</strong>';
        } else if (command === 'italic') {
            formattedText = '<em>' + selectedText + '</em>';
        }
        
        textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
        textarea.focus();
        // Set cursor after the inserted text
        textarea.setSelectionRange(start + formattedText.length, start + formattedText.length);
    } else {
        alert('Pilih teks terlebih dahulu untuk formatting');
    }
}

function insertHeading(level) {
    let textarea = contentTextarea;
    let start = textarea.selectionStart;
    let end = textarea.selectionEnd;
    let selectedText = textarea.value.substring(start, end);
    
    let headingText = selectedText || 'Judul Heading';
    let formattedText = '<h' + level + '>' + headingText + '</h' + level + '>\n\n';
    
    textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
    textarea.focus();
    textarea.setSelectionRange(start + formattedText.length, start + formattedText.length);
}

function insertList(type) {
    let textarea = contentTextarea;
    let start = textarea.selectionStart;
    
    let listHtml;
    if (type === 'ul') {
        listHtml = '<ul>\n<li>Item 1</li>\n<li>Item 2</li>\n<li>Item 3</li>\n</ul>\n\n';
    } else {
        listHtml = '<ol>\n<li>Item 1</li>\n<li>Item 2</li>\n<li>Item 3</li>\n</ol>\n\n';
    }
    
    textarea.value = textarea.value.substring(0, start) + listHtml + textarea.value.substring(start);
    textarea.focus();
    textarea.setSelectionRange(start + listHtml.length, start + listHtml.length);
}

function insertImage() {
    // Tampilkan dialog sederhana untuk URL gambar
    let imageUrl = prompt('Masukkan URL gambar (contoh: https://example.com/gambar.jpg):');
    
    if (imageUrl && imageUrl.trim() !== '') {
        let textarea = contentTextarea;
        let start = textarea.selectionStart;
        let imageHtml = '<img src="' + imageUrl.trim() + '" alt="Gambar" style="max-width: 100%; height: auto; margin: 10px 0; border-radius: 8px;">\n\n';
        
        textarea.value = textarea.value.substring(0, start) + imageHtml + textarea.value.substring(start);
        textarea.focus();
        textarea.setSelectionRange(start + imageHtml.length, start + imageHtml.length);
        
        // Tampilkan pesan sukses
        showMessage('Gambar berhasil ditambahkan!', 'success');
    }
}

// Fungsi untuk menampilkan pesan
function showMessage(message, type) {
    let alertClass = type === 'success' ? 'alert-success' : 'alert-info';
    let alertHtml = '<div class="alert ' + alertClass + ' alert-dismissible fade show mt-2" role="alert">' +
                   '<i class="bi bi-check-circle me-2"></i>' + message +
                   '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                   '</div>';
    
    // Tambahkan alert di atas form
    let form = document.querySelector('form');
    form.insertAdjacentHTML('afterbegin', alertHtml);
    
    // Auto remove after 3 seconds
    setTimeout(function() {
        let alert = document.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 3000);
}

// Auto-generate slug preview
document.getElementById('title').addEventListener('input', function() {
    const title = this.value;
    const slug = title.toLowerCase()
                     .replace(/[^a-z0-9\s-]/g, '')
                     .replace(/\s+/g, '-')
                     .replace(/-+/g, '-')
                     .trim('-');
    
    console.log('URL akan menjadi: /pages/' + slug);
});
</script>
@endsection
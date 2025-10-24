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
                        </div>

                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Deskripsi Meta</label>
                            <input type="text" class="form-control @error('meta_description') is-invalid @enderror" 
                                   id="meta_description" name="meta_description" value="{{ old('meta_description') }}" 
                                   maxlength="255">
                            @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Urutan Menu</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               {{ old('is_active', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Aktifkan Halaman
                                        </label>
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
                    <h6 class="card-title mb-0">Cara Menulis Konten</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>📝 Teks Biasa:</strong><br>
                        <small>Ketik langsung untuk paragraf</small>
                    </div>
                    
                    <div class="mb-3">
                        <strong>🎨 Formatting:</strong><br>
                        <small>Pilih teks → Klik <strong>B</strong> untuk bold</small><br>
                        <small>Pilih teks → Klik <em>I</em> untuk italic</small>
                    </div>
                    
                    <div class="mb-3">
                        <strong>📋 Heading:</strong><br>
                        <small>Klik H2 atau H3 untuk judul bagian</small>
                    </div>
                    
                    <div class="mb-3">
                        <strong>📝 List:</strong><br>
                        <small>Klik ikon bullet atau numbering</small>
                    </div>
                    
                    <div class="mb-3">
                        <strong>🖼️ Gambar:</strong><br>
                        <small>Klik ikon gambar → Upload file</small>
                    </div>

                    <hr>
                    
                    <div class="mb-3">
                        <strong>💡 Template Cepat:</strong><br>
                        <button type="button" class="btn btn-outline-primary btn-sm mb-1" onclick="insertTemplate('layanan')">
                            Layanan
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm mb-1" onclick="insertTemplate('dokter')">
                            Dokter
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm mb-1" onclick="insertTemplate('fasilitas')">
                            Fasilitas
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Hidden file input for image upload --}}
<input type="file" id="imageInput" accept="image/*" style="display: none;">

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
    } else {
        alert('Pilih teks terlebih dahulu');
    }
}

function insertHeading(level) {
    let textarea = contentTextarea;
    let start = textarea.selectionStart;
    let end = textarea.selectionEnd;
    let selectedText = textarea.value.substring(start, end);
    
    let headingText = selectedText || 'Judul Heading';
    let formattedText = '<h' + level + '>' + headingText + '</h' + level + '>\n';
    
    textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
    textarea.focus();
}

function insertList(type) {
    let textarea = contentTextarea;
    let start = textarea.selectionStart;
    
    let listHtml;
    if (type === 'ul') {
        listHtml = '<ul>\n<li>Item 1</li>\n<li>Item 2</li>\n<li>Item 3</li>\n</ul>\n';
    } else {
        listHtml = '<ol>\n<li>Item 1</li>\n<li>Item 2</li>\n<li>Item 3</li>\n</ol>\n';
    }
    
    textarea.value = textarea.value.substring(0, start) + listHtml + textarea.value.substring(start);
    textarea.focus();
}

function insertImage() {
    document.getElementById('imageInput').click();
}

document.getElementById('imageInput').addEventListener('change', function(e) {
    let file = e.target.files[0];
    if (file) {
        let reader = new FileReader();
        reader.onload = function(e) {
            let textarea = contentTextarea;
            let start = textarea.selectionStart;
            let imageHtml = '<img src="' + e.target.result + '" alt="' + file.name + '" style="max-width: 100%; height: auto;">\n';
            
            textarea.value = textarea.value.substring(0, start) + imageHtml + textarea.value.substring(start);
            textarea.focus();
        };
        reader.readAsDataURL(file);
    }
});

function insertTemplate(type) {
    let template = '';
    
    if (type === 'layanan') {
        template = '<h2>Nama Layanan</h2>\n<p>Deskripsi layanan medis yang ditawarkan oleh Mend Wellness Clinic.</p>\n\n<h3>Keunggulan</h3>\n<ul>\n<li>Keunggulan 1</li>\n<li>Keunggulan 2</li>\n<li>Keunggulan 3</li>\n</ul>\n\n<p><strong>Untuk informasi lebih lanjut, hubungi kami.</strong></p>\n';
    } else if (type === 'dokter') {
        template = '<h2>Dr. Nama Dokter</h2>\n<p><strong>Spesialisasi:</strong> Spesialis...</p>\n<p><strong>Pengalaman:</strong> ... tahun</p>\n\n<h3>Pendidikan</h3>\n<ul>\n<li>S1 Kedokteran - Universitas...</li>\n<li>Spesialis - Universitas...</li>\n</ul>\n\n<h3>Keahlian</h3>\n<ul>\n<li>Keahlian 1</li>\n<li>Keahlian 2</li>\n</ul>\n';
    } else if (type === 'fasilitas') {
        template = '<h2>Nama Fasilitas</h2>\n<p>Deskripsi fasilitas medis yang tersedia di Mend Wellness Clinic.</p>\n\n<h3>Spesifikasi</h3>\n<ul>\n<li>Spesifikasi 1</li>\n<li>Spesifikasi 2</li>\n<li>Spesifikasi 3</li>\n</ul>\n\n<p>Fasilitas ini tersedia 24 jam untuk melayani kebutuhan kesehatan Anda.</p>\n';
    }
    
    let textarea = contentTextarea;
    let start = textarea.selectionStart;
    textarea.value = textarea.value.substring(0, start) + template + textarea.value.substring(start);
    textarea.focus();
}
</script>
@endsection
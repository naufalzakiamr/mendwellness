@extends('layouts.admin')

@section('title', 'Edit Halaman ' . ucfirst($pageKey))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Edit Halaman {{ ucfirst($pageKey) }}</h1>
                    <p class="text-muted">Kelola konten halaman {{ ucfirst($pageKey) }}</p>
                </div>
                <a href="{{ route('admin.navigation.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Navigasi
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('admin.static-pages.update', $pageKey) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Basic Information -->
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Informasi Dasar</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Judul Halaman <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('title') is-invalid @enderror" 
                                           id="title" 
                                           name="title" 
                                           value="{{ old('title', $pageContent->title ?? '') }}" 
                                           required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="meta_description" class="form-label">Meta Description</label>
                                    <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                              id="meta_description" 
                                              name="meta_description" 
                                              rows="3"
                                              placeholder="Deskripsi singkat untuk SEO (maksimal 160 karakter)">{{ old('meta_description', $pageContent->meta_description ?? '') }}</textarea>
                                    @error('meta_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="seo_keywords" class="form-label">SEO Keywords</label>
                                    <input type="text" 
                                           class="form-control @error('seo_keywords') is-invalid @enderror" 
                                           id="seo_keywords" 
                                           name="seo_keywords" 
                                           value="{{ old('seo_keywords', $pageContent->seo_keywords ?? '') }}" 
                                           placeholder="kata kunci, dipisah, dengan, koma">
                                    @error('seo_keywords')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Hero Section -->
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Hero Section</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="hero_title" class="form-label">Judul Hero</label>
                                    <input type="text" 
                                           class="form-control @error('hero_title') is-invalid @enderror" 
                                           id="hero_title" 
                                           name="hero_title" 
                                           value="{{ old('hero_title', $pageContent->hero_title ?? '') }}">
                                    @error('hero_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="hero_subtitle" class="form-label">Subtitle Hero</label>
                                    <textarea class="form-control @error('hero_subtitle') is-invalid @enderror" 
                                              id="hero_subtitle" 
                                              name="hero_subtitle" 
                                              rows="3">{{ old('hero_subtitle', $pageContent->hero_subtitle ?? '') }}</textarea>
                                    @error('hero_subtitle')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="hero_image" class="form-label">Gambar Hero</label>
                                    <input type="file" 
                                           class="form-control @error('hero_image') is-invalid @enderror" 
                                           id="hero_image" 
                                           name="hero_image" 
                                           accept="image/*">
                                    @if($pageContent && $pageContent->hero_image)
                                        <div class="mt-2">
                                            <img src="{{ asset($pageContent->hero_image) }}" 
                                                 alt="Hero Image" 
                                                 class="img-thumbnail" 
                                                 style="max-height: 100px;">
                                            <small class="text-muted d-block">Gambar saat ini</small>
                                        </div>
                                    @endif
                                    @error('hero_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Content Sections -->
                        <div class="card shadow mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-primary">Konten Sections</h6>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="add-section">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Section
                                </button>
                            </div>
                            <div class="card-body">
                                <div id="content-sections">
                                    @if($pageContent && $pageContent->content_sections)
                                        @foreach($pageContent->content_sections as $index => $section)
                                            <div class="section-item border rounded p-3 mb-3">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="mb-0">Section {{ $index + 1 }}</h6>
                                                    <button type="button" class="btn btn-sm btn-outline-danger remove-section">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Judul Section</label>
                                                    <input type="text" 
                                                           class="form-control" 
                                                           name="sections[{{ $index }}][title]" 
                                                           value="{{ old('sections.' . $index . '.title', $section['title'] ?? '') }}">
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Deskripsi</label>
                                                    <textarea class="form-control" 
                                                              name="sections[{{ $index }}][description]" 
                                                              rows="4">{{ old('sections.' . $index . '.description', $section['description'] ?? '') }}</textarea>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label">Gambar Section</label>
                                                    <input type="file" 
                                                           class="form-control" 
                                                           name="sections[{{ $index }}][image]" 
                                                           accept="image/*">
                                                    @if(isset($section['image']) && $section['image'])
                                                        <input type="hidden" name="sections[{{ $index }}][existing_image]" value="{{ $section['image'] }}">
                                                        <div class="mt-2">
                                                            <img src="{{ asset($section['image']) }}" 
                                                                 alt="Section Image" 
                                                                 class="img-thumbnail" 
                                                                 style="max-height: 80px;">
                                                            <small class="text-muted d-block">Gambar saat ini</small>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                
                                @if(!$pageContent || !$pageContent->content_sections || count($pageContent->content_sections) === 0)
                                    <div class="text-center py-4" id="no-sections">
                                        <i class="bi bi-file-earmark-text fa-2x text-gray-300 mb-2"></i>
                                        <p class="text-muted">Belum ada content section</p>
                                        <button type="button" class="btn btn-outline-primary" onclick="addSection()">
                                            <i class="bi bi-plus-lg me-1"></i>Tambah Section Pertama
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <!-- Publish Settings -->
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Pengaturan</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="is_active" 
                                               name="is_active" 
                                               value="1" 
                                               {{ old('is_active', $pageContent->is_active ?? true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Aktifkan halaman
                                        </label>
                                    </div>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                                    </button>
                                    <a href="{{ route('admin.navigation.index') }}" class="btn btn-secondary">
                                        Batal
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Preview -->
                        <div class="card shadow">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Preview</h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small">
                                    Lihat halaman ini di website:
                                </p>
                                @php
                                    $previewUrls = [
                                        'home' => '/',
                                        'about' => '/tentang',
                                        'services' => '/layanan',
                                        'clinic' => '/klinik-kami',
                                        'contact' => '/kontak'
                                    ];
                                @endphp
                                @if(isset($previewUrls[$pageKey]))
                                    <a href="{{ $previewUrls[$pageKey] }}" 
                                       target="_blank" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye me-1"></i>Lihat Halaman
                                        <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
let sectionIndex = {{ $pageContent && $pageContent->content_sections ? count($pageContent->content_sections) : 0 }};

document.addEventListener('DOMContentLoaded', function() {
    // Add section button
    document.getElementById('add-section').addEventListener('click', addSection);
    
    // Remove section buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-section')) {
            e.target.closest('.section-item').remove();
            updateSectionNumbers();
            
            // Show no-sections message if no sections left
            if (document.querySelectorAll('.section-item').length === 0) {
                document.getElementById('no-sections').style.display = 'block';
            }
        }
    });
});

function addSection() {
    const noSections = document.getElementById('no-sections');
    if (noSections) {
        noSections.style.display = 'none';
    }
    
    const sectionsContainer = document.getElementById('content-sections');
    const sectionHtml = `
        <div class="section-item border rounded p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Section ${sectionIndex + 1}</h6>
                <button type="button" class="btn btn-sm btn-outline-danger remove-section">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Judul Section</label>
                <input type="text" 
                       class="form-control" 
                       name="sections[${sectionIndex}][title]" 
                       placeholder="Masukkan judul section">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" 
                          name="sections[${sectionIndex}][description]" 
                          rows="4"
                          placeholder="Masukkan deskripsi section"></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Gambar Section</label>
                <input type="file" 
                       class="form-control" 
                       name="sections[${sectionIndex}][image]" 
                       accept="image/*">
            </div>
        </div>
    `;
    
    sectionsContainer.insertAdjacentHTML('beforeend', sectionHtml);
    sectionIndex++;
}

function updateSectionNumbers() {
    const sections = document.querySelectorAll('.section-item');
    sections.forEach((section, index) => {
        const title = section.querySelector('h6');
        title.textContent = `Section ${index + 1}`;
    });
}
</script>
@endpush
@endsection
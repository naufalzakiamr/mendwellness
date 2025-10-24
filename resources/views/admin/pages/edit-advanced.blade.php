@extends('layouts.admin')

@section('title', 'Edit Halaman: ' . $page->title)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i> Edit Halaman: {{ $page->title }}
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data" id="pageForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Informasi Dasar -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Dasar</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Judul Halaman *</label>
                                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                                   id="title" name="title" value="{{ old('title', $page->title) }}" required>
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="meta_description" class="form-label">Deskripsi Singkat</label>
                                            <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                                      id="meta_description" name="meta_description" rows="3" 
                                                      placeholder="Deskripsi singkat untuk SEO dan preview">{{ old('meta_description', $page->meta_description) }}</textarea>
                                            @error('meta_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-header bg-success text-white">
                                        <h5 class="mb-0"><i class="fas fa-cog"></i> Pengaturan</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="sort_order" class="form-label">Urutan di Menu</label>
                                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                                   id="sort_order" name="sort_order" value="{{ old('sort_order', $page->sort_order) }}" min="0">
                                            <small class="text-muted">Angka kecil akan muncul lebih dulu</small>
                                            @error('sort_order')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" id="show_in_navigation" 
                                                   name="show_in_navigation" value="1" {{ old('show_in_navigation', $page->show_in_navigation) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="show_in_navigation">
                                                Tampilkan di Menu Navigasi
                                            </label>
                                        </div>
                                        
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="is_active" 
                                                   name="is_active" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">
                                                Aktifkan Halaman
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hero Image -->
                        <div class="card border-info mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-image"></i> Gambar Utama (Opsional)</h5>
                            </div>
                            <div class="card-body">
                                @if($page->hero_image)
                                <div class="mb-3">
                                    <label class="form-label">Gambar Saat Ini:</label>
                                    <div>
                                        <img src="{{ asset($page->hero_image) }}" alt="Hero Image" class="img-thumbnail" style="max-height: 200px;">
                                    </div>
                                </div>
                                @endif
                                
                                <div class="mb-3">
                                    <label for="hero_image" class="form-label">{{ $page->hero_image ? 'Ganti Gambar Utama' : 'Upload Gambar Utama' }}</label>
                                    <input type="file" class="form-control @error('hero_image') is-invalid @enderror" 
                                           id="hero_image" name="hero_image" accept="image/*">
                                    <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                                    @error('hero_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div id="hero_preview" class="mt-2" style="display: none;">
                                    <img id="hero_preview_img" src="" alt="Preview" class="img-thumbnail" style="max-height: 200px;">
                                </div>
                            </div>
                        </div>

                        <!-- Content Sections -->
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">
                                    <i class="fas fa-edit"></i> Konten Halaman
                                    <button type="button" class="btn btn-sm btn-outline-dark float-end" id="addSection">
                                        <i class="fas fa-plus"></i> Tambah Konten
                                    </button>
                                </h5>
                            </div>
                            <div class="card-body">
                                <div id="contentSections">
                                    <!-- Existing sections will be loaded here -->
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Batal
                                    </a>
                                    <div>
                                        <a href="/pages/{{ $page->slug }}" target="_blank" class="btn btn-info me-2">
                                            <i class="fas fa-eye"></i> Preview
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Update Halaman
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section Template -->
<template id="sectionTemplate">
    <div class="content-section border rounded p-3 mb-3" style="background-color: #f8f9fa;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0"><i class="fas fa-paragraph"></i> Konten <span class="section-number"></span></h6>
            <button type="button" class="btn btn-sm btn-outline-danger remove-section">
                <i class="fas fa-trash"></i> Hapus
            </button>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Judul Konten</label>
                    <input type="text" class="form-control section-title" name="sections[INDEX][title]" placeholder="Masukkan judul konten">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control section-description" name="sections[INDEX][description]" rows="4" placeholder="Masukkan deskripsi konten"></textarea>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Gambar (Opsional)</label>
                    <input type="file" class="form-control section-image" name="sections[INDEX][image]" accept="image/*">
                    <input type="hidden" class="existing-image" name="sections[INDEX][existing_image]">
                </div>
                
                <div class="section-image-preview mt-2" style="display: none;">
                    <img src="" alt="Preview" class="img-thumbnail" style="max-height: 150px;">
                </div>
            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let sectionIndex = 0;
    
    // Load existing sections
    const existingSections = @json($page->content_sections ?? []);
    
    if (existingSections && existingSections.length > 0) {
        existingSections.forEach(section => {
            addSection(section);
        });
    } else {
        // Add initial empty section if no existing sections
        addSection();
    }
    
    // Add section button
    document.getElementById('addSection').addEventListener('click', () => addSection());
    
    // Hero image preview
    document.getElementById('hero_image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('hero_preview_img').src = e.target.result;
                document.getElementById('hero_preview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            document.getElementById('hero_preview').style.display = 'none';
        }
    });
    
    function addSection(existingData = null) {
        const template = document.getElementById('sectionTemplate');
        const clone = template.content.cloneNode(true);
        
        // Update section number
        clone.querySelector('.section-number').textContent = sectionIndex + 1;
        
        // Update input names with current index
        clone.querySelectorAll('input, textarea').forEach(input => {
            if (input.name) {
                input.name = input.name.replace('INDEX', sectionIndex);
            }
        });
        
        // Fill existing data if provided
        if (existingData) {
            clone.querySelector('.section-title').value = existingData.title || '';
            clone.querySelector('.section-description').value = existingData.description || '';
            
            if (existingData.image) {
                clone.querySelector('.existing-image').value = existingData.image;
                const preview = clone.querySelector('.section-image-preview');
                const previewImg = preview.querySelector('img');
                previewImg.src = '{{ asset("") }}' + existingData.image;
                preview.style.display = 'block';
            }
        }
        
        // Add remove functionality
        clone.querySelector('.remove-section').addEventListener('click', function() {
            this.closest('.content-section').remove();
            updateSectionNumbers();
        });
        
        // Add image preview functionality
        const imageInput = clone.querySelector('.section-image');
        const imagePreview = clone.querySelector('.section-image-preview');
        const previewImg = imagePreview.querySelector('img');
        
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    imagePreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                // Show existing image if no new file selected
                const existingImage = clone.querySelector('.existing-image').value;
                if (existingImage) {
                    previewImg.src = '{{ asset("") }}' + existingImage;
                    imagePreview.style.display = 'block';
                } else {
                    imagePreview.style.display = 'none';
                }
            }
        });
        
        document.getElementById('contentSections').appendChild(clone);
        sectionIndex++;
    }
    
    function updateSectionNumbers() {
        const sections = document.querySelectorAll('.content-section');
        sections.forEach((section, index) => {
            section.querySelector('.section-number').textContent = index + 1;
            
            // Update input names
            section.querySelectorAll('input, textarea').forEach(input => {
                if (input.name) {
                    input.name = input.name.replace(/\[\d+\]/, '[' + index + ']');
                }
            });
        });
    }
});
</script>

<style>
.content-section {
    transition: all 0.3s ease;
}

.content-section:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.section-image-preview img {
    border-radius: 8px;
}

#hero_preview img {
    border-radius: 8px;
}
</style>
@endsection
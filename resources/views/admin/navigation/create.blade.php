@extends('layouts.admin')

@section('title', 'Tambah Menu Navigasi')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Tambah Menu Navigasi</h1>
                    <p class="text-muted">Buat menu navigasi baru untuk website</p>
                </div>
                <a href="{{ route('admin.navigation.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow">
                        <div class="card-header">
                            <h6 class="m-0 font-weight-bold text-primary">Informasi Menu</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.navigation.store') }}" method="POST">
                                @csrf
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Judul Menu <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('title') is-invalid @enderror" 
                                                   id="title" 
                                                   name="title" 
                                                   value="{{ old('title') }}" 
                                                   required>
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="url" class="form-label">URL <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('url') is-invalid @enderror" 
                                                   id="url" 
                                                   name="url" 
                                                   value="{{ old('url') }}" 
                                                   placeholder="/halaman-baru atau https://example.com"
                                                   required>
                                            @error('url')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="type" class="form-label">Tipe Menu <span class="text-danger">*</span></label>
                                            <select class="form-select @error('type') is-invalid @enderror" 
                                                    id="type" 
                                                    name="type" 
                                                    required>
                                                <option value="">Pilih Tipe Menu</option>
                                                <option value="static" {{ old('type') === 'static' ? 'selected' : '' }}>
                                                    Halaman Statis
                                                </option>
                                                <option value="dynamic" {{ old('type') === 'dynamic' ? 'selected' : '' }}>
                                                    Halaman Dinamis (CMS)
                                                </option>
                                                <option value="external" {{ old('type') === 'external' ? 'selected' : '' }}>
                                                    Link Eksternal
                                                </option>
                                            </select>
                                            @error('type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="target" class="form-label">Target Link</label>
                                            <select class="form-select @error('target') is-invalid @enderror" 
                                                    id="target" 
                                                    name="target">
                                                <option value="_self" {{ old('target') === '_self' ? 'selected' : '' }}>
                                                    Buka di halaman yang sama
                                                </option>
                                                <option value="_blank" {{ old('target') === '_blank' ? 'selected' : '' }}>
                                                    Buka di tab baru
                                                </option>
                                            </select>
                                            @error('target')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Dynamic Page Selection -->
                                <div class="mb-3" id="page-selection" style="display: none;">
                                    <label for="page_id" class="form-label">Pilih Halaman CMS</label>
                                    <select class="form-select @error('page_id') is-invalid @enderror" 
                                            id="page_id" 
                                            name="page_id">
                                        <option value="">Pilih Halaman</option>
                                        @foreach($pages as $page)
                                            <option value="{{ $page->id }}" {{ old('page_id') == $page->id ? 'selected' : '' }}>
                                                {{ $page->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('page_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Static Page Key -->
                                <div class="mb-3" id="static-page-key" style="display: none;">
                                    <label for="static_page_key" class="form-label">Kunci Halaman Statis</label>
                                    <select class="form-select @error('static_page_key') is-invalid @enderror" 
                                            id="static_page_key" 
                                            name="static_page_key">
                                        <option value="">Pilih Halaman Statis</option>
                                        <option value="home" {{ old('static_page_key') === 'home' ? 'selected' : '' }}>
                                            Beranda
                                        </option>
                                        <option value="about" {{ old('static_page_key') === 'about' ? 'selected' : '' }}>
                                            Tentang
                                        </option>
                                        <option value="services" {{ old('static_page_key') === 'services' ? 'selected' : '' }}>
                                            Layanan
                                        </option>
                                        <option value="clinic" {{ old('static_page_key') === 'clinic' ? 'selected' : '' }}>
                                            Klinik
                                        </option>
                                        <option value="contact" {{ old('static_page_key') === 'contact' ? 'selected' : '' }}>
                                            Kontak
                                        </option>
                                    </select>
                                    @error('static_page_key')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="icon" class="form-label">Icon (Bootstrap Icons)</label>
                                            <input type="text" 
                                                   class="form-control @error('icon') is-invalid @enderror" 
                                                   id="icon" 
                                                   name="icon" 
                                                   value="{{ old('icon') }}" 
                                                   placeholder="bi-house, bi-info-circle, dll">
                                            <small class="form-text text-muted">
                                                Gunakan class Bootstrap Icons, contoh: bi-house
                                            </small>
                                            @error('icon')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="sort_order" class="form-label">Urutan</label>
                                            <input type="number" 
                                                   class="form-control @error('sort_order') is-invalid @enderror" 
                                                   id="sort_order" 
                                                   name="sort_order" 
                                                   value="{{ old('sort_order') }}" 
                                                   min="0">
                                            <small class="form-text text-muted">
                                                Kosongkan untuk otomatis di akhir
                                            </small>
                                            @error('sort_order')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="is_visible" 
                                               name="is_visible" 
                                               value="1" 
                                               {{ old('is_visible', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_visible">
                                            Tampilkan di navigasi
                                        </label>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('admin.navigation.index') }}" class="btn btn-secondary me-2">
                                        Batal
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-lg me-2"></i>Simpan Menu
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow">
                        <div class="card-header">
                            <h6 class="m-0 font-weight-bold text-primary">Bantuan</h6>
                        </div>
                        <div class="card-body">
                            <h6>Tipe Menu:</h6>
                            <ul class="list-unstyled">
                                <li><strong>Halaman Statis:</strong> Halaman yang sudah ada dalam kode (Beranda, Tentang, dll)</li>
                                <li><strong>Halaman Dinamis:</strong> Halaman yang dibuat melalui CMS</li>
                                <li><strong>Link Eksternal:</strong> Link ke website lain</li>
                            </ul>

                            <h6 class="mt-3">Format URL:</h6>
                            <ul class="list-unstyled">
                                <li><code>/halaman</code> - URL internal</li>
                                <li><code>https://example.com</code> - URL eksternal</li>
                            </ul>

                            <h6 class="mt-3">Icon:</h6>
                            <p class="small text-muted">
                                Gunakan class Bootstrap Icons. 
                                <a href="https://icons.getbootstrap.com/" target="_blank">
                                    Lihat daftar icon <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const pageSelection = document.getElementById('page-selection');
    const staticPageKey = document.getElementById('static-page-key');
    const urlInput = document.getElementById('url');

    typeSelect.addEventListener('change', function() {
        const selectedType = this.value;
        
        // Hide all conditional fields
        pageSelection.style.display = 'none';
        staticPageKey.style.display = 'none';
        
        // Show relevant fields based on type
        if (selectedType === 'dynamic') {
            pageSelection.style.display = 'block';
        } else if (selectedType === 'static') {
            staticPageKey.style.display = 'block';
        }
        
        // Auto-fill URL based on selection
        if (selectedType === 'static') {
            const staticSelect = document.getElementById('static_page_key');
            staticSelect.addEventListener('change', function() {
                const pageKey = this.value;
                const urlMap = {
                    'home': '/',
                    'about': '/tentang',
                    'services': '/layanan',
                    'clinic': '/klinik-kami',
                    'contact': '/kontak'
                };
                if (urlMap[pageKey]) {
                    urlInput.value = urlMap[pageKey];
                }
            });
        }
    });

    // Trigger change event on page load to show correct fields
    typeSelect.dispatchEvent(new Event('change'));
});
</script>
@endpush
@endsection
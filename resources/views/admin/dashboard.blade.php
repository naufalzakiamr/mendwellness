@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-1 text-gray-800">Dashboard Admin</h1>
                <p class="text-muted mb-0">Selamat datang kembali! Kelola konten website dengan mudah.</p>
            </div>
            <div>
                <a href="/" target="_blank" class="btn btn-outline-success">
                    <i class="bi bi-globe me-1"></i>Lihat Website
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Success Notification --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show admin-card mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
            <div class="flex-grow-1">
                <h6 class="alert-heading mb-1">Berhasil!</h6>
                <p class="mb-0">{{ session('success') }}</p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Stats Cards --}}
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="admin-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-gradient rounded-3 p-3">
                            <i class="bi bi-file-earmark-text text-white fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="small text-muted">Total Halaman</div>
                        <div class="h4 mb-0">{{ \App\Models\Page::count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="admin-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-gradient rounded-3 p-3">
                            <i class="bi bi-check-circle text-white fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="small text-muted">Halaman Aktif</div>
                        <div class="h4 mb-0">{{ \App\Models\Page::where('is_active', true)->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="admin-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-gradient rounded-3 p-3">
                            <i class="bi bi-list text-white fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="small text-muted">Menu Navigasi</div>
                        <div class="h4 mb-0">{{ \App\Models\Page::where('show_in_navigation', true)->where('is_active', true)->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="admin-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-gradient rounded-3 p-3">
                            <i class="bi bi-pencil-square text-white fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="small text-muted">Draft</div>
                        <div class="h4 mb-0">{{ \App\Models\Page::where('is_active', false)->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-lightning-charge me-2"></i>Aksi Cepat
                </h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="{{ route('admin.pages.create') }}" class="btn btn-admin-primary w-100 py-3">
                            <i class="bi bi-plus-circle me-2"></i>
                            <div>
                                <div class="fw-bold">Tambah Halaman Baru</div>
                                <small class="opacity-75">Buat halaman dengan konten per kotak</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-primary w-100 py-3">
                            <i class="bi bi-list-ul me-2"></i>
                            <div>
                                <div class="fw-bold">Kelola Halaman</div>
                                <small class="text-muted">Edit atau hapus halaman existing</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card h-100">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-list me-2"></i>Menu Navigasi
                </h5>
                <div class="small text-muted mb-3">Menu yang tampil di website:</div>
                
                {{-- Static Menus --}}
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-house text-primary me-2"></i>
                    <span class="me-auto">Home</span>
                    <span class="badge bg-light text-dark">Tetap</span>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-info-circle text-primary me-2"></i>
                    <span class="me-auto">Tentang & Layanan</span>
                    <span class="badge bg-light text-dark">Tetap</span>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-lightbulb text-primary me-2"></i>
                    <span class="me-auto">Edukasi & Tips</span>
                    <span class="badge bg-light text-dark">Tetap</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-telephone text-primary me-2"></i>
                    <span class="me-auto">Kontak</span>
                    <span class="badge bg-light text-dark">Tetap</span>
                </div>

                {{-- Dynamic Menus --}}
                @php
                    $dynamicPages = \App\Models\Page::where('show_in_navigation', true)->where('is_active', true)->orderBy('sort_order')->get();
                @endphp
                
                @if($dynamicPages->count() > 0)
                    <hr class="my-3">
                    <div class="small text-muted mb-2">Menu dinamis:</div>
                    @foreach($dynamicPages as $page)
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-file-earmark-text text-success me-2"></i>
                            <span class="me-auto">{{ $page->title }}</span>
                            <span class="badge bg-success">Dinamis</span>
                        </div>
                    @endforeach
                @else
                    <hr class="my-3">
                    <div class="text-center text-muted py-2">
                        <i class="bi bi-info-circle"></i>
                        <div class="small">Belum ada menu dinamis</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Recent Pages --}}
@if(\App\Models\Page::count() > 0)
<div class="admin-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title mb-0">
                <i class="bi bi-clock-history me-2"></i>Halaman Terbaru
            </h5>
            <span class="badge bg-primary">{{ \App\Models\Page::count() }} Total</span>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Halaman</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(\App\Models\Page::latest()->take(5)->get() as $page)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($page->created_at->diffInHours() < 1)
                                    <span class="badge bg-warning me-2">Baru</span>
                                @endif
                                <div>
                                    <div class="fw-bold">{{ $page->title }}</div>
                                    <small class="text-muted">/pages/{{ $page->slug }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($page->is_active)
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>Aktif
                                </span>
                                @if($page->show_in_navigation)
                                    <br><small class="text-success">Di menu navigasi</small>
                                @endif
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td>
                            <div>{{ $page->created_at->format('d/m/Y') }}</div>
                            <small class="text-muted">{{ $page->created_at->diffForHumans() }}</small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="/pages/{{ $page->slug }}" class="btn btn-outline-info" target="_blank" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if(\App\Models\Page::count() > 5)
            <div class="text-center mt-3">
                <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-primary">
                    Lihat Semua Halaman ({{ \App\Models\Page::count() }})
                </a>
            </div>
        @endif
    </div>
</div>
@else
<div class="admin-card">
    <div class="card-body text-center py-5">
        <i class="bi bi-file-earmark-text display-1 text-muted mb-3"></i>
        <h5 class="text-muted">Belum Ada Halaman</h5>
        <p class="text-muted mb-4">Mulai dengan menambahkan halaman pertama untuk website Anda.</p>
        <a href="{{ route('admin.pages.create') }}" class="btn btn-admin-primary">
            <i class="bi bi-plus-circle me-2"></i>Tambah Halaman Pertama
        </a>
    </div>
</div>
@endif

<style>
.text-gray-800 {
    color: #5a5c69 !important;
}

.btn-admin-primary {
    background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%);
    border: none;
    color: white;
    transition: all 0.3s ease;
}

.btn-admin-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
    color: white;
}

.admin-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 20px rgba(0,0,0,0.05);
    border: none;
}

.table th {
    border-top: none;
    font-weight: 600;
    font-size: 0.875rem;
    color: #6c757d;
}

.badge {
    font-size: 0.75rem;
}
</style>
@endsection
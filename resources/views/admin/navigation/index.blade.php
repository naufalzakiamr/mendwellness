@extends('layouts.admin')

@section('title', 'Kelola Navigasi')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Kelola Navigasi Website</h1>
                    <p class="text-muted">Atur menu navigasi dan halaman website</p>
                </div>
                <a href="{{ route('admin.navigation.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Menu Baru
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Menu
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $navigationItems->count() }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-list-ul fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Menu Aktif
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $totalVisible }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-eye fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Menu Tersembunyi
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $totalHidden }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-eye-slash fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Items Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Menu Navigasi</h6>
                    <small class="text-muted">Drag & drop untuk mengubah urutan</small>
                </div>
                <div class="card-body">
                    @if($navigationItems->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" id="navigationTable">
                                <thead>
                                    <tr>
                                        <th width="50">Urutan</th>
                                        <th>Judul</th>
                                        <th>URL</th>
                                        <th>Tipe</th>
                                        <th>Status</th>
                                        <th width="200">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="sortable-navigation">
                                    @foreach($navigationItems as $item)
                                        <tr data-id="{{ $item->id }}" class="sortable-row">
                                            <td class="text-center">
                                                <i class="bi bi-grip-vertical text-muted drag-handle" style="cursor: move;"></i>
                                                <span class="sort-order">{{ $item->sort_order }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($item->icon)
                                                        <i class="{{ $item->icon }} me-2"></i>
                                                    @endif
                                                    <strong>{{ $item->title }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                <code>{{ $item->url }}</code>
                                                @if($item->target === '_blank')
                                                    <i class="bi bi-box-arrow-up-right ms-1 text-muted" title="Buka di tab baru"></i>
                                                @endif
                                            </td>
                                            <td>
                                                @if($item->type === 'static')
                                                    <span class="badge bg-primary">Halaman Statis</span>
                                                @elseif($item->type === 'dynamic')
                                                    <span class="badge bg-success">Halaman Dinamis</span>
                                                @else
                                                    <span class="badge bg-info">Link Eksternal</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input visibility-toggle" 
                                                           type="checkbox" 
                                                           data-id="{{ $item->id }}"
                                                           {{ $item->is_visible ? 'checked' : '' }}>
                                                    <label class="form-check-label">
                                                        <span class="visibility-text">
                                                            {{ $item->is_visible ? 'Tampil' : 'Tersembunyi' }}
                                                        </span>
                                                    </label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    @if($item->type === 'static')
                                                        <a href="{{ route('admin.static-pages.edit', $item->static_page_key) }}" 
                                                           class="btn btn-sm btn-outline-primary" 
                                                           title="Edit Konten">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                    @endif
                                                    <a href="{{ route('admin.navigation.edit', $item) }}" 
                                                       class="btn btn-sm btn-outline-secondary" 
                                                       title="Edit Menu">
                                                        <i class="bi bi-gear"></i>
                                                    </a>
                                                    <form action="{{ route('admin.navigation.destroy', $item) }}" 
                                                          method="POST" 
                                                          class="d-inline"
                                                          onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-outline-danger" 
                                                                title="Hapus">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-list-ul fa-3x text-gray-300 mb-3"></i>
                            <h5 class="text-gray-600">Belum ada menu navigasi</h5>
                            <p class="text-muted">Tambahkan menu navigasi pertama Anda</p>
                            <a href="{{ route('admin.navigation.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-2"></i>Tambah Menu Baru
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Halaman Statis</h6>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <a href="{{ route('admin.static-pages.edit', 'home') }}" class="list-group-item list-group-item-action">
                                    <i class="bi bi-house me-2"></i>Edit Halaman Beranda
                                </a>
                                <a href="{{ route('admin.static-pages.edit', 'about') }}" class="list-group-item list-group-item-action">
                                    <i class="bi bi-info-circle me-2"></i>Edit Halaman Tentang
                                </a>
                                <a href="{{ route('admin.static-pages.edit', 'services') }}" class="list-group-item list-group-item-action">
                                    <i class="bi bi-heart-pulse me-2"></i>Edit Halaman Layanan
                                </a>
                                <a href="{{ route('admin.static-pages.edit', 'clinic') }}" class="list-group-item list-group-item-action">
                                    <i class="bi bi-building me-2"></i>Edit Halaman Klinik
                                </a>
                                <a href="{{ route('admin.static-pages.edit', 'contact') }}" class="list-group-item list-group-item-action">
                                    <i class="bi bi-telephone me-2"></i>Edit Halaman Kontak
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="m-0 font-weight-bold text-primary">Kelola Halaman Dinamis</h6>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">Kelola halaman yang dibuat melalui CMS</p>
                            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-primary">
                                <i class="bi bi-file-earmark-text me-2"></i>Kelola Halaman CMS
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize sortable
    const sortableElement = document.getElementById('sortable-navigation');
    if (sortableElement) {
        const sortable = Sortable.create(sortableElement, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function(evt) {
                updateNavigationOrder();
            }
        });
    }

    // Handle visibility toggle
    document.querySelectorAll('.visibility-toggle').forEach(function(toggle) {
        toggle.addEventListener('change', function() {
            const itemId = this.dataset.id;
            const isVisible = this.checked;
            
            fetch(`/admin/navigation/${itemId}/toggle-visibility`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const textElement = this.parentElement.querySelector('.visibility-text');
                    textElement.textContent = data.is_visible ? 'Tampil' : 'Tersembunyi';
                    
                    // Show toast notification
                    showToast(data.message, 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.checked = !isVisible; // Revert toggle
                showToast('Gagal mengubah status menu', 'error');
            });
        });
    });

    function updateNavigationOrder() {
        const items = Array.from(document.querySelectorAll('#sortable-navigation tr')).map(row => row.dataset.id);
        
        fetch('/admin/navigation/update-order', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ items: items })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update sort order numbers
                document.querySelectorAll('#sortable-navigation .sort-order').forEach((element, index) => {
                    element.textContent = index + 1;
                });
                showToast(data.message, 'success');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Gagal mengubah urutan menu', 'error');
        });
    }

    function showToast(message, type) {
        // Simple toast notification
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${message}
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
});
</script>
@endpush
@endsection
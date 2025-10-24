@extends('layouts.admin')

@section('title', 'Kelola Halaman')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Kelola Halaman</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Halaman Baru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
                <div class="flex-grow-1">
                    <h6 class="alert-heading mb-1">Berhasil!</h6>
                    <p class="mb-0">{{ session('success') }}</p>
                    @if(session('page_url'))
                        <div class="mt-2">
                            <a href="{{ session('page_url') }}" target="_blank" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-eye me-1"></i>Lihat Halaman
                            </a>
                            <a href="/" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-house me-1"></i>Lihat Website
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($pages->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Slug</th>
                                <th>Status</th>
                                <th>Urutan</th>
                                <th>Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pages as $page)
                                <tr>
                                    <td>
                                        <strong>{{ $page->title }}</strong>
                                        @if($page->meta_description)
                                            <br><small class="text-muted">{{ Str::limit($page->meta_description, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <code>{{ $page->slug }}</code>
                                        <br><small><a href="/pages/{{ $page->slug }}" target="_blank" class="text-decoration-none">Lihat Halaman <i class="bi bi-box-arrow-up-right"></i></a></small>
                                    </td>
                                    <td>
                                        @if($page->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        @endif
                                        <br>
                                        @if($page->show_in_navigation ?? true)
                                            <small class="text-success"><i class="bi bi-check-circle"></i> Di Menu</small>
                                        @else
                                            <small class="text-muted"><i class="bi bi-x-circle"></i> Tidak di Menu</small>
                                        @endif
                                    </td>
                                    <td>{{ $page->sort_order }}</td>
                                    <td>{{ $page->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Yakin ingin menghapus halaman ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger">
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
                    <i class="bi bi-file-earmark-text display-1 text-muted"></i>
                    <h4 class="mt-3">Belum Ada Halaman</h4>
                    <p class="text-muted">Mulai dengan menambahkan halaman pertama Anda.</p>
                    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Halaman Baru
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Toast Notification --}}
@if(session('success'))
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1050">
    <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="false">
        <div class="toast-header {{ session('show_in_nav') ? 'bg-success' : 'bg-info' }} text-white">
            <i class="bi bi-{{ session('show_in_nav') ? 'check-circle-fill' : 'info-circle-fill' }} me-2"></i>
            <strong class="me-auto">
                @if(session('show_in_nav'))
                    Halaman Ditambahkan ke Menu!
                @else
                    Halaman Berhasil Disimpan!
                @endif
            </strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">
            @if(session('show_in_nav'))
                <p class="mb-2"><strong>{{ session('page_title') }}</strong> sudah muncul di menu navigasi website!</p>
                <div class="alert alert-light mb-2 py-2">
                    <small><i class="bi bi-lightbulb"></i> <strong>Tips:</strong> Pengunjung sekarang bisa mengakses halaman ini melalui menu utama website.</small>
                </div>
            @else
                <p class="mb-2"><strong>{{ session('page_title') }}</strong> berhasil disimpan tapi tidak ditampilkan di menu navigasi.</p>
                <div class="alert alert-warning mb-2 py-2">
                    <small><i class="bi bi-info-circle"></i> Halaman ini hanya bisa diakses melalui link langsung.</small>
                </div>
            @endif
            
            @if(session('page_url'))
                <div class="d-flex gap-2">
                    <a href="{{ session('page_url') }}" target="_blank" class="btn btn-sm btn-success">
                        <i class="bi bi-eye me-1"></i>Lihat Halaman
                    </a>
                    <a href="/" target="_blank" class="btn btn-sm btn-primary">
                        <i class="bi bi-house me-1"></i>Cek Website
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
// Auto show toast notification
document.addEventListener('DOMContentLoaded', function() {
    var toastEl = document.querySelector('.toast');
    if (toastEl) {
        var toast = new bootstrap.Toast(toastEl, {
            autohide: false // Don't auto hide so admin can read the message
        });
        toast.show();
    }
});
</script>
@endif

@endsection
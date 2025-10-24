@extends('layouts.main')

@section('title', 'Layanan')
@section('layanan-active', 'active')

@section('content')
<div class="container">
    {{-- Header Section --}}
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">Layanan Kami</h1>
        <p class="lead text-muted">Pelayanan kesehatan terpadu dengan fasilitas modern dan tenaga medis profesional</p>
        <hr class="my-4">
    </div>

    {{-- Poli Umum Section --}}
    <div class="row mb-5">
        <div class="col-lg-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary text-white rounded-circle p-3 me-3">
                            <i class="bi bi-heart-pulse fs-4"></i>
                        </div>
                        <h3 class="card-title mb-0">Poli Umum</h3>
                    </div>
                    <p class="card-text">Pelayanan kesehatan dasar dengan dokter umum berpengalaman. Tersedia setiap hari dengan sistem reservasi online 24 jam.</p>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle text-success me-2"></i>Konsultasi kesehatan umum</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Pemeriksaan rutin</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Pengobatan penyakit ringan</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Rujukan ke spesialis</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success text-white rounded-circle p-3 me-3">
                            <i class="bi bi-clock fs-4"></i>
                        </div>
                        <h3 class="card-title mb-0">Layanan 24 Jam</h3>
                    </div>
                    <p class="card-text">Unit Gawat Darurat yang siap melayani Anda 24 jam setiap hari dengan tenaga medis yang kompeten.</p>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle text-success me-2"></i>IGD 24 jam</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Ambulans siaga</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Farmasi 24 jam</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Laboratorium darurat</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Poli Spesialis Section --}}
    <div class="mb-5">
        <h2 class="text-center mb-4">Poli Spesialis</h2>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-person-hearts text-primary fs-1 mb-3"></i>
                        <h5 class="card-title">Poli Anak</h5>
                        <p class="card-text">Pelayanan kesehatan khusus untuk bayi, anak, dan remaja dengan dokter spesialis anak.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-gender-female text-primary fs-1 mb-3"></i>
                        <h5 class="card-title">Poli Kandungan</h5>
                        <p class="card-text">Pelayanan kesehatan reproduksi wanita, kehamilan, dan persalinan.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-tooth text-primary fs-1 mb-3"></i>
                        <h5 class="card-title">Poli Gigi</h5>
                        <p class="card-text">Perawatan kesehatan gigi dan mulut dengan peralatan modern.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-eye text-primary fs-1 mb-3"></i>
                        <h5 class="card-title">Poli Mata</h5>
                        <p class="card-text">Pemeriksaan dan pengobatan gangguan mata oleh dokter spesialis mata.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-ear text-primary fs-1 mb-3"></i>
                        <h5 class="card-title">Poli THT</h5>
                        <p class="card-text">Pelayanan kesehatan telinga, hidung, dan tenggorokan.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-heart text-primary fs-1 mb-3"></i>
                        <h5 class="card-title">Poli Jantung</h5>
                        <p class="card-text">Pemeriksaan dan pengobatan penyakit jantung dan pembuluh darah.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Fasilitas Penunjang Section --}}
    <div class="mb-5">
        <h2 class="text-center mb-4">Fasilitas Penunjang</h2>
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="d-flex align-items-start">
                    <div class="bg-info text-white rounded-circle p-3 me-3 flex-shrink-0">
                        <i class="bi bi-clipboard2-pulse fs-5"></i>
                    </div>
                    <div>
                        <h5>Laboratorium Lengkap</h5>
                        <p class="text-muted">Pemeriksaan darah, urine, dan berbagai tes laboratorium dengan hasil cepat dan akurat.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="d-flex align-items-start">
                    <div class="bg-warning text-white rounded-circle p-3 me-3 flex-shrink-0">
                        <i class="bi bi-camera fs-5"></i>
                    </div>
                    <div>
                        <h5>Radiologi</h5>
                        <p class="text-muted">Rontgen, USG, CT-Scan, dan MRI dengan teknologi terdepan untuk diagnosis yang tepat.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="d-flex align-items-start">
                    <div class="bg-success text-white rounded-circle p-3 me-3 flex-shrink-0">
                        <i class="bi bi-capsule fs-5"></i>
                    </div>
                    <div>
                        <h5>Farmasi 24 Jam</h5>
                        <p class="text-muted">Apotek lengkap dengan obat-obatan berkualitas dan pelayanan farmasis profesional.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="d-flex align-items-start">
                    <div class="bg-danger text-white rounded-circle p-3 me-3 flex-shrink-0">
                        <i class="bi bi-truck fs-5"></i>
                    </div>
                    <div>
                        <h5>Ambulans Siaga</h5>
                        <p class="text-muted">Layanan ambulans 24 jam dengan peralatan medis lengkap dan tenaga medis terlatih.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CTA Section --}}
    <div class="text-center bg-light p-5 rounded">
        <h3 class="mb-3">Butuh Konsultasi Medis?</h3>
        <p class="lead mb-4">Tim medis profesional kami siap membantu Anda 24/7</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/pages/dokter-kami" class="btn btn-primary btn-lg">
                <i class="bi bi-people me-2"></i>Lihat Dokter Kami
            </a>
            <a href="/klinik-kami" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-building me-2"></i>Lihat Klinik Kami
            </a>
        </div>
    </div>
</div>
@endsection
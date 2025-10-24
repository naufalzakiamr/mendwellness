@extends('layouts.main')

@section('title', 'Reservasi Online')
@section('reservasi-active', 'active')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold text-brand-green">Reservasi Online</h1>
                <p class="lead text-muted">Mudah, Cepat, dan Terpercaya</p>
            </div>

            <!-- Informasi Reservasi -->
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="card-title text-brand-green mb-3">
                                <i class="bi bi-calendar-check me-2"></i>
                                Reservasi Poli Umum
                            </h3>
                            <p class="card-text mb-3">
                                Lakukan reservasi online untuk mendapatkan pelayanan terbaik di Mend Wellness Clinic. 
                                Sistem reservasi kami tersedia 24 jam untuk kemudahan Anda.
                            </p>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Reservasi 24 jam online
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Konfirmasi langsung via WhatsApp
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Dokter berpengalaman
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-4 text-center">
                            <img src="/assets/front-features-carousel/reservasi.jpg" 
                                 alt="Reservasi Online" 
                                 class="img-fluid rounded shadow-sm">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cara Reservasi -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-brand-lightblue">
                    <h4 class="mb-0 text-white">
                        <i class="bi bi-info-circle me-2"></i>
                        Cara Melakukan Reservasi
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex mb-3">
                                <div class="flex-shrink-0">
                                    <span class="badge bg-brand-green rounded-pill fs-6 me-3">1</span>
                                </div>
                                <div>
                                    <h6>Klik Tombol Reservasi</h6>
                                    <p class="text-muted small mb-0">Klik tombol "Reservasi Sekarang" di bawah</p>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="flex-shrink-0">
                                    <span class="badge bg-brand-green rounded-pill fs-6 me-3">2</span>
                                </div>
                                <div>
                                    <h6>Chat via WhatsApp</h6>
                                    <p class="text-muted small mb-0">Anda akan diarahkan ke WhatsApp kami</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex mb-3">
                                <div class="flex-shrink-0">
                                    <span class="badge bg-brand-green rounded-pill fs-6 me-3">3</span>
                                </div>
                                <div>
                                    <h6>Isi Data Diri</h6>
                                    <p class="text-muted small mb-0">Berikan informasi yang diperlukan</p>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="flex-shrink-0">
                                    <span class="badge bg-brand-green rounded-pill fs-6 me-3">4</span>
                                </div>
                                <div>
                                    <h6>Konfirmasi Jadwal</h6>
                                    <p class="text-muted small mb-0">Dapatkan konfirmasi jadwal reservasi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Reservasi -->
            <div class="text-center mb-5">
                <a href="{{ route('reservasi.barcode') }}" 
                   class="btn btn-success btn-lg px-5 py-3 shadow-sm">
                    <i class="bi bi-qr-code me-2"></i>
                    Reservasi Sekarang
                </a>
                <p class="text-muted mt-2 small">
                    <i class="bi bi-shield-check me-1"></i>
                    Aman dan terpercaya
                </p>
            </div>

            <!-- Jadwal Pelayanan -->
            <div class="card shadow-sm">
                <div class="card-header bg-brand-blue">
                    <h4 class="mb-0 text-white">
                        <i class="bi bi-clock me-2"></i>
                        Jadwal Pelayanan
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-brand-green">Hari Kerja</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Senin - Kamis</span>
                                <span class="fw-bold">08.00 - 17.00 WIB</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Jumat</span>
                                <span class="fw-bold">07.30 - 17.00 WIB</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-brand-green">Akhir Pekan</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Sabtu</span>
                                <span class="fw-bold">08.00 - 15.00 WIB</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Minggu</span>
                                <span class="text-danger fw-bold">Tutup</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
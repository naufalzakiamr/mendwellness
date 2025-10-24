@extends('layouts.main')

@section('title', 'Edukasi & Tips')
@section('klinik-active', 'active')

@section('content')
<div class="container">
    {{-- Header Section --}}
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">Edukasi & Tips Kesehatan</h1>
        <p class="lead text-muted">Informasi kesehatan terpercaya dan tips hidup sehat dari para ahli medis</p>
        <hr class="my-4">
    </div>

    {{-- Featured Tips Section --}}
    <div class="row mb-5">
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary text-white rounded-circle p-3 me-3">
                            <i class="bi bi-lightbulb fs-4"></i>
                        </div>
                        <div>
                            <h3 class="card-title mb-1">Tips Utama Hari Ini</h3>
                            <small class="text-muted">Rekomendasi dari Tim Medis Kami</small>
                        </div>
                    </div>
                    <h4 class="text-primary mb-3">5 Langkah Mudah Menjaga Kesehatan Jantung</h4>
                    <p class="card-text mb-3">Jantung adalah organ vital yang memompa darah ke seluruh tubuh. Menjaga kesehatan jantung sangat penting untuk kehidupan yang berkualitas. Berikut adalah tips sederhana yang bisa Anda lakukan setiap hari.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Olahraga teratur minimal 30 menit setiap hari</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Konsumsi makanan rendah garam dan lemak jenuh</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Hindari merokok dan batasi konsumsi alkohol</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Kelola stress dengan baik</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Rutin check-up kesehatan</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-check text-primary fs-1 mb-3"></i>
                    <h5 class="card-title">Jadwal Check-up Rutin</h5>
                    <p class="card-text">Lakukan pemeriksaan kesehatan rutin untuk deteksi dini penyakit.</p>
                    <ul class="list-unstyled text-start">
                        <li class="mb-2"><strong>Usia 20-30:</strong> 2 tahun sekali</li>
                        <li class="mb-2"><strong>Usia 30-40:</strong> 1 tahun sekali</li>
                        <li class="mb-2"><strong>Usia 40+:</strong> 6 bulan sekali</li>
                    </ul>
                    <a href="/kontak" class="btn btn-primary btn-sm">Jadwalkan Sekarang</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Health Categories --}}
    <div class="mb-5">
        <h2 class="text-center mb-4"><i class="bi bi-grid me-2"></i>Kategori Edukasi Kesehatan</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-heart-pulse text-danger fs-1 mb-3"></i>
                        <h5 class="card-title">Kesehatan Jantung</h5>
                        <p class="card-text">Tips menjaga kesehatan jantung, pencegahan penyakit kardiovaskular, dan gaya hidup sehat.</p>
                        <div class="mt-3">
                            <span class="badge bg-light text-dark me-1">Diet Sehat</span>
                            <span class="badge bg-light text-dark me-1">Olahraga</span>
                            <span class="badge bg-light text-dark">Check-up</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-apple text-success fs-1 mb-3"></i>
                        <h5 class="card-title">Nutrisi & Diet</h5>
                        <p class="card-text">Panduan nutrisi seimbang, tips diet sehat, dan informasi gizi untuk berbagai kondisi kesehatan.</p>
                        <div class="mt-3">
                            <span class="badge bg-light text-dark me-1">Gizi Seimbang</span>
                            <span class="badge bg-light text-dark me-1">Menu Sehat</span>
                            <span class="badge bg-light text-dark">Vitamin</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-person-arms-up text-primary fs-1 mb-3"></i>
                        <h5 class="card-title">Kesehatan Mental</h5>
                        <p class="card-text">Tips mengelola stress, menjaga kesehatan mental, dan mencapai keseimbangan hidup yang baik.</p>
                        <div class="mt-3">
                            <span class="badge bg-light text-dark me-1">Stress Management</span>
                            <span class="badge bg-light text-dark me-1">Mindfulness</span>
                            <span class="badge bg-light text-dark">Relaksasi</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-people text-info fs-1 mb-3"></i>
                        <h5 class="card-title">Kesehatan Keluarga</h5>
                        <p class="card-text">Panduan kesehatan untuk seluruh keluarga, dari bayi hingga lansia, termasuk tips parenting sehat.</p>
                        <div class="mt-3">
                            <span class="badge bg-light text-dark me-1">Anak Sehat</span>
                            <span class="badge bg-light text-dark me-1">Ibu Hamil</span>
                            <span class="badge bg-light text-dark">Lansia</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-shield-check text-warning fs-1 mb-3"></i>
                        <h5 class="card-title">Pencegahan Penyakit</h5>
                        <p class="card-text">Informasi tentang pencegahan penyakit, vaksinasi, dan langkah-langkah menjaga daya tahan tubuh.</p>
                        <div class="mt-3">
                            <span class="badge bg-light text-dark me-1">Vaksinasi</span>
                            <span class="badge bg-light text-dark me-1">Imunitas</span>
                            <span class="badge bg-light text-dark">Higienis</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-activity text-success fs-1 mb-3"></i>
                        <h5 class="card-title">Olahraga & Fitness</h5>
                        <p class="card-text">Panduan olahraga yang aman, program fitness untuk berbagai usia, dan tips menjaga kebugaran tubuh.</p>
                        <div class="mt-3">
                            <span class="badge bg-light text-dark me-1">Cardio</span>
                            <span class="badge bg-light text-dark me-1">Strength</span>
                            <span class="badge bg-light text-dark">Flexibility</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Tips Section --}}
    <div class="mb-5">
        <h2 class="text-center mb-4"><i class="bi bi-lightning me-2"></i>Tips Cepat Harian</h2>
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="d-flex align-items-start">
                    <div class="bg-success text-white rounded-circle p-3 me-3 flex-shrink-0">
                        <i class="bi bi-droplet fs-5"></i>
                    </div>
                    <div>
                        <h5>Minum Air Putih yang Cukup</h5>
                        <p class="text-muted mb-2">Konsumsi minimal 8 gelas air putih per hari untuk menjaga hidrasi tubuh dan membantu fungsi organ optimal.</p>
                        <small class="text-success"><i class="bi bi-clock me-1"></i>Mulai hari dengan 2 gelas air putih</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="d-flex align-items-start">
                    <div class="bg-primary text-white rounded-circle p-3 me-3 flex-shrink-0">
                        <i class="bi bi-moon fs-5"></i>
                    </div>
                    <div>
                        <h5>Tidur Berkualitas</h5>
                        <p class="text-muted mb-2">Tidur 7-9 jam setiap malam dengan jadwal yang konsisten untuk pemulihan tubuh dan kesehatan mental.</p>
                        <small class="text-primary"><i class="bi bi-clock me-1"></i>Matikan gadget 1 jam sebelum tidur</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="d-flex align-items-start">
                    <div class="bg-warning text-white rounded-circle p-3 me-3 flex-shrink-0">
                        <i class="bi bi-sun fs-5"></i>
                    </div>
                    <div>
                        <h5>Paparan Sinar Matahari</h5>
                        <p class="text-muted mb-2">Dapatkan sinar matahari pagi 10-15 menit untuk vitamin D alami yang penting untuk tulang dan imunitas.</p>
                        <small class="text-warning"><i class="bi bi-clock me-1"></i>Waktu terbaik: 06:00-09:00</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="d-flex align-items-start">
                    <div class="bg-info text-white rounded-circle p-3 me-3 flex-shrink-0">
                        <i class="bi bi-hand-thumbs-up fs-5"></i>
                    </div>
                    <div>
                        <h5>Cuci Tangan Teratur</h5>
                        <p class="text-muted mb-2">Cuci tangan dengan sabun minimal 20 detik, terutama sebelum makan dan setelah beraktivitas.</p>
                        <small class="text-info"><i class="bi bi-shield-check me-1"></i>Pencegahan penyakit paling efektif</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Health Alert Section --}}
    <div class="alert alert-info border-0 shadow-sm mb-5" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-info-circle fs-4 me-3"></i>
            <div>
                <h5 class="alert-heading mb-2">Kapan Harus Konsultasi Dokter?</h5>
                <p class="mb-2">Jangan tunda untuk berkonsultasi dengan dokter jika mengalami:</p>
                <ul class="mb-0">
                    <li>Demam tinggi lebih dari 3 hari</li>
                    <li>Nyeri dada atau sesak napas</li>
                    <li>Penurunan berat badan drastis tanpa sebab</li>
                    <li>Perubahan pola buang air besar atau kecil</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Newsletter Section --}}
    <div class="bg-primary text-white p-5 rounded mb-5">
        <div class="text-center">
            <h3 class="mb-3"><i class="bi bi-envelope me-2"></i>Dapatkan Tips Kesehatan Terbaru</h3>
            <p class="lead mb-4">Berlangganan newsletter kami untuk mendapatkan tips kesehatan, artikel medis, dan informasi terbaru dari Mend Wellness Clinic.</p>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Masukkan email Anda">
                        <button class="btn btn-light" type="button">
                            <i class="bi bi-send me-1"></i>Berlangganan
                        </button>
                    </div>
                    <small class="text-light opacity-75 mt-2 d-block">Kami menghormati privasi Anda. Tidak ada spam!</small>
                </div>
            </div>
        </div>
    </div>

    {{-- CTA Section --}}
    <div class="text-center">
        <h3 class="mb-3">Butuh Konsultasi Langsung?</h3>
        <p class="lead mb-4">Tim medis profesional kami siap membantu menjawab pertanyaan kesehatan Anda</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="/tentang" class="btn btn-primary btn-lg">
                <i class="bi bi-heart-pulse me-2"></i>Lihat Layanan Kami
            </a>
            <a href="/pages/dokter-kami" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-people me-2"></i>Konsultasi Dokter
            </a>
            <a href="/kontak" class="btn btn-success btn-lg">
                <i class="bi bi-telephone me-2"></i>Hubungi Kami
            </a>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.badge {
    font-size: 0.75rem;
}

.alert {
    border-left: 4px solid #0dcaf0;
}
</style>
@endsection
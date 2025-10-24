@extends('layouts.main')

@section('title', 'Tentang & Layanan')
@section('tentang-active', 'active')

@section('content')
    <div class="container">
        {{-- Header Section --}}
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-primary">Tentang & Layanan Kami</h1>
            <p class="lead text-muted">Profil lengkap dan pelayanan kesehatan terpadu di <strong>Mend Wellness Clinic</strong></p>
            <hr class="my-4">
        </div>

        {{-- SECTION Profile --}}
        <div class="row mb-5">
            <div class="col-lg-5 col-md-6 mb-4 mb-md-0 text-center">
                <img src="./assets/brand-logo-about.svg" class="img-fluid" style="max-width: 300px;">
            </div>
            <div class="col-lg-7 col-md-6">
                <h3 class="text-primary mb-3">Kesehatan Anda Adalah Prioritas Kami</h3>
                <p class="mb-4">
                    <strong>Mend Wellness Clinic</strong> merupakan klinik kesehatan yang paling terpercaya di Kota
                    Surakarta, memiliki pengalaman lebih dari 1 hari dengan sertifikasi klinik A++.
                    <strong>Mend Wellness Clinic</strong> juga dilengkapi fasilitas modern seperti MRI dan CT-scan untuk
                    menunjang kesehatan anda. <strong>Mend Wellness Clinic</strong> memiliki lebih dari 100 dokter
                    berpengalaman yang tersebar di 10 poli.
                </p>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h5 class="text-success"><i class="bi bi-eye me-2"></i>Visi</h5>
                        <p class="small">
                            Menjadi <strong>klinik pelayanan kesehatan terbaik</strong> dengan mengedepankan profesionalisme,
                            keilmuan dan orientasi pasien
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h5 class="text-success"><i class="bi bi-target me-2"></i>Misi</h5>
                        <p class="small mb-2">
                            1. Melaksanakan kerjasama tim yang professional, dinamis dan berdedikasi untuk memberikan hasil terbaik
                            untuk pasien.
                        </p>
                        <p class="small">
                            2. Menyediakan jasa layanan kesehatan sesuai dengan kebutuhan pasien.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION Layanan Utama --}}
        <div class="mb-5">
            <h2 class="text-center mb-4"><i class="bi bi-heart-pulse me-2"></i>Layanan Utama Kami</h2>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle p-3 me-3">
                                    <i class="bi bi-heart-pulse fs-4"></i>
                                </div>
                                <h4 class="card-title mb-0">Poli Umum</h4>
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
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success text-white rounded-circle p-3 me-3">
                                    <i class="bi bi-clock fs-4"></i>
                                </div>
                                <h4 class="card-title mb-0">Layanan 24 Jam</h4>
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
        </div>

        {{-- SECTION Poli Spesialis --}}
        <div class="mb-5">
            <h2 class="text-center mb-4"><i class="bi bi-people me-2"></i>Poli Spesialis</h2>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-person-hearts text-primary fs-1 mb-3"></i>
                            <h5 class="card-title">Poli Anak</h5>
                            <p class="card-text">Pelayanan kesehatan khusus untuk bayi, anak, dan remaja dengan dokter spesialis anak.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-gender-female text-primary fs-1 mb-3"></i>
                            <h5 class="card-title">Poli Kandungan</h5>
                            <p class="card-text">Pelayanan kesehatan reproduksi wanita, kehamilan, dan persalinan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-tooth text-primary fs-1 mb-3"></i>
                            <h5 class="card-title">Poli Gigi</h5>
                            <p class="card-text">Perawatan kesehatan gigi dan mulut dengan peralatan modern.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-eye text-primary fs-1 mb-3"></i>
                            <h5 class="card-title">Poli Mata</h5>
                            <p class="card-text">Pemeriksaan dan pengobatan gangguan mata oleh dokter spesialis mata.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-ear text-primary fs-1 mb-3"></i>
                            <h5 class="card-title">Poli THT</h5>
                            <p class="card-text">Pelayanan kesehatan telinga, hidung, dan tenggorokan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-heart text-primary fs-1 mb-3"></i>
                            <h5 class="card-title">Poli Jantung</h5>
                            <p class="card-text">Pemeriksaan dan pengobatan penyakit jantung dan pembuluh darah.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION Fasilitas Penunjang --}}
        <div class="mb-5">
            <h2 class="text-center mb-4"><i class="bi bi-building me-2"></i>Fasilitas Penunjang</h2>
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

        {{-- SECTION FAQ --}}
        <div class="mb-5">
            <h2 class="text-center mb-4"><i class="bi bi-question-circle me-2"></i>Frequently Asked Questions</h2>
            <p class="text-center text-muted mb-4">Pertanyaan yang sering kami dapatkan</p>
            <div class="accordion col-lg-8 offset-lg-2" id="accordionExample">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne">
                            Mengapa harus Mend Wellness Clinic?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Karena <strong>Mend Wellness Clinic</strong> merupakan klinik kesehatan yang paling terpercaya di Kota
                            Surakarta, memiliki pengalaman lebih dari 1 hari dengan sertifikasi klinik A++.
                            <strong>Mend Wellness Clinic</strong> juga dilengkapi fasilitas modern seperti MRI dan CT-scan untuk
                            menunjang kesehatan anda. <strong>Mend Wellness Clinic</strong> juga memiliki lebih dari 100 dokter
                            berpengalaman yang tersebar di 10 poli.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo">
                            Bagaimana cara reservasi Poli Umum online?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Anda dapat reservasi waktu Poli Umum anda dengan memasuki menu <strong>Reservasi</strong> pada
                            bar navigasi. Anda akan dipandu untuk mendaftar sebagai pasien <strong>Mend Wellness Clinic</strong> atau
                            login jika belum. Setelah itu, anda akan diarahkan untuk mengisi tanggal rencana kedatangan pada
                            formulir reservasi. Setelah itu, pastikan anda datang ke <strong>Mend Wellness Clinic</strong> tepat waktu untuk
                            mendapatkan perawatan pada Poli Umum kami!
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseThree">
                            Bagaimana alur rujuk Poli?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Di <strong>Mend Wellness Clinic</strong>, kami sangat berorientasi pada kesehatan Anda. Oleh karena itu,
                            jika pada kedatangan Poli Umum kami menilai butuh dilakukan tindakan lebih lanjut, anda akan
                            dirujuk ke 10 Poli Bagian kami. Prosesnya pun sangat mudah, Anda hanya harus mengikuti arahan dokter
                            umum yang merawat Anda di Poli Umum dan sistem <strong>Mend Wellness Clinic</strong> akan melakukan
                            pekerjaannya untuk Anda!
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CTA Section --}}
        <div class="text-center bg-light p-5 rounded mb-5">
            <h3 class="mb-3">Butuh Konsultasi Medis?</h3>
            <p class="lead mb-4">Tim medis profesional kami siap membantu Anda 24/7</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="/pages/dokter-kami" class="btn btn-primary btn-lg">
                    <i class="bi bi-people me-2"></i>Lihat Dokter Kami
                </a>
                <a href="/klinik-kami" class="btn btn-outline-primary btn-lg">
                    <i class="bi bi-lightbulb me-2"></i>Edukasi & Tips
                </a>
                <a href="/kontak" class="btn btn-success btn-lg">
                    <i class="bi bi-telephone me-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </div>
@endsection
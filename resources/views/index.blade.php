@extends('layouts.main')

@section('title', 'Beranda')
@section('beranda-active', 'active')

@section('content')
    {{-- SECTION Bootstrap Carousel --}}
    <div id="carouselExampleCaptions" class="carousel slide carousel-fade mb-5" data-bs-ride="carousel"
        style="margin-top: -76px; padding-top: 76px;">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0"
                class="active"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="3000">
                <picture>
                    <source class="d-block w-100" media="(min-width: 768px)" srcset="./assets/front-carousel/1.jpg">
                    <img class="d-block w-100" src="./assets/front-carousel/1-lg.jpg">
                </picture>
                <div class="carousel-overlay-container d-flex align-items-end flex-column">
                    <p class="carousel-overlay-heading mb-0">Mend Wellness Clinic</p>
                    <p class="carousel-overlay-content text-end">Pusat fisioterapi terpercaya untuk pemulihan optimal</p>
                </div>
            </div>
            <div class="carousel-item" data-bs-interval="3000">
                <picture>
                    <source class="d-block w-100" media="(min-width: 768px)" srcset="./assets/front-carousel/2.jpg">
                    <img class="d-block w-100" src="./assets/front-carousel/2-lg.jpg">
                </picture>
                <div class="carousel-overlay-container d-flex align-items-end flex-column">
                    <p class="carousel-overlay-heading mb-0">Terapi Komprehensif</p>
                    <p class="carousel-overlay-content text-end mb-0">Terapi manual, elektroterapi, hidroterapi,</p>
                    <p class="carousel-overlay-content text-end">dan latihan terapeutik</p>
                </div>
            </div>
            <div class="carousel-item" data-bs-interval="3000">
                <picture>
                    <source class="d-block w-100" media="(min-width: 768px)" srcset="./assets/front-carousel/3.jpg">
                    <img class="d-block w-100" src="./assets/front-carousel/3-lg.jpg">
                </picture>
                <div class="carousel-overlay-container d-flex align-items-end flex-column">
                    <p class="carousel-overlay-heading mb-0">Konsultasi Online</p>
                    <p class="carousel-overlay-content text-end">Konsultasi dan reservasi fisioterapi mudah dan cepat</p>
                    <a href="{{ route('reservasi.barcode') }}" class="btn btn-sm btn-light">Konsultasi Sekarang!</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    {{-- !SECTION Bootstrap Carousel --}}

    {{-- SECTION Important Infos Card --}}
    <div class="container mb-5">
        <div class="row justify-content-center">
            <h2 class="text-center mb-1">Jadwal <strong>Fisioterapi</strong></h2>
            <p class="text-center text-muted mb-3">Selalu di sisi Anda</p>
            <div class="card card-front-info bg-brand-lightblue col-md-6">
                <div class="card-body">
                    <div class="mb-1">
                        <i class="bi bi-clock fs-1 pb-1"></i>
                    </div>
                    <div class="d-flex align-items-center">
                        <h3 class="mb-2">Jam Fisioterapi</h3>
                        <p class="ms-2 mb-2">(WIB)</p>
                    </div>
                    <div class="d-flex flex-column">
                        <div class="d-flex flex-fill justify-content-between">
                            <div>Senin - Kamis</div>
                            <div>08.00 - 17.00</div>
                        </div>
                        <hr class="my-1">
                        <div class="d-flex flex-fill justify-content-between">
                            <div>Jumat</div>
                            <div>07.30 - 17.00</div>
                        </div>
                        <hr class="my-1">
                        <div class="d-flex flex-fill justify-content-between">
                            <div>Sabtu</div>
                            <div>08.00 - 15.00</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card card-front-info bg-brand-blue col-md-6">
                <div class="card-body">
                    <div class="mb-1">
                        <i class="bi bi-bandaid fs-1"></i>
                    </div>
                    <h3>Konsultasi 24 Jam</h3>
                    Konsultasi dan reservasi fisioterapi <strong>24 jam x 7 hari</strong> (kecuali maintenance) melalui website
                    Mend Wellness Clinic
                </div>
            </div>
        </div>
    </div>
    {{-- !SECTION Important Infos Card --}}

    {{-- SECTION Services Information --}}
    <div class="container mb-3">
        <h2 class="text-center mb-1"><strong>Fisioterapi</strong> Kami</h2>
        <p class="text-center text-muted">Kami menyediakan fisioterapi yang terbaik untuk anda</p>
        <div class="slick-front">
            <div class="card slick-front-item">
                <img src="./assets/front-features-carousel/reservasi.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Terapi Manual</h5>
                    <p class="card-text">Teknik terapi dengan <strong>sentuhan tangan ahli</strong> untuk mengatasi nyeri dan kekakuan sendi</p>
                </div>
            </div>
            <div class="card slick-front-item">
                <img src="./assets/front-features-carousel/pembelian-obat.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Elektroterapi</h5>
                    <p class="card-text">Terapi menggunakan <strong>stimulasi listrik</strong> untuk mengurangi nyeri dan mempercepat penyembuhan</p>
                </div>
            </div>
            <div class="card slick-front-item">
                <img src="./assets/front-features-carousel/poli.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Latihan Terapeutik</h5>
                    <p class="card-text">Program <strong>latihan khusus</strong> yang disesuaikan dengan kondisi dan kebutuhan pasien</p>
                </div>
            </div>
            <div class="card slick-front-item">
                <img src="./assets/front-features-carousel/rm-digital.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Hidroterapi</h5>
                    <p class="card-text">Terapi dalam air untuk <strong>rehabilitasi yang aman</strong> dan efektif bagi semua usia</p>
                </div>
            </div>
            <div class="card slick-front-item">
                <img src="./assets/front-features-carousel/fasilitas-kesehatan.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Peralatan Modern</h5>
                    <p class="card-text">Fasilitas dan peralatan fisioterapi <strong>terbaru dan terbaik</strong> untuk hasil optimal</p>
                </div>
            </div>
            <div class="card slick-front-item">
                <img src="./assets/front-features-carousel/tenaga-kompeten.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Fisioterapis Bersertifikat</h5>
                    <p class="card-text">Tim fisioterapis <strong>profesional dan berpengalaman</strong> dengan sertifikasi internasional</p>
                </div>
            </div>
        </div>
    </div>
    {{-- !SECTION Services Information --}}

    {{-- SECTION Health Education --}}
    <div class="mb-5">
        <div class="container">
            <h2 class="text-center mb-1"><strong>Edukasi</strong> Kesehatan</h2>
            <p class="text-center text-muted">Informasi singkat untuk membantu Anda menjaga kesehatan</p>
        </div>
        <div class="testimonial-container py-3">
            <div class="container">
                <div class="slick-testimonials">
                    <div class="card testimonial-card text-center">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="bi bi-heart-pulse fs-1 text-primary"></i>
                            </div>
                            <h5 class="card-title">Apa itu Fisioterapi?</h5>
                            <h6 class="card-subtitle mb-2 text-muted">Artikel Mini</h6>
                            <p class="card-text mb-1">Fisioterapi adalah terapi yang menggunakan latihan fisik dan teknik manual untuk memulihkan fungsi tubuh. Sangat efektif untuk mengatasi nyeri punggung dan cedera olahraga.</p>
                        </div>
                    </div>
                    <div class="card testimonial-card text-center">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="bi bi-person-walking fs-1 text-success"></i>
                            </div>
                            <h5 class="card-title">Manfaat Fisioterapi</h5>
                            <h6 class="card-subtitle mb-2 text-muted">Artikel Mini</h6>
                            <p class="card-text mb-1">Fisioterapi membantu mengurangi nyeri, meningkatkan mobilitas, dan mempercepat pemulihan pasca cedera. Cocok untuk semua usia dari anak hingga lansia.</p>
                        </div>
                    </div>
                    <div class="card testimonial-card text-center">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="bi bi-activity fs-1 text-warning"></i>
                            </div>
                            <h5 class="card-title">Kapan Perlu Fisioterapi?</h5>
                            <h6 class="card-subtitle mb-2 text-muted">Artikel Mini</h6>
                            <p class="card-text mb-1">Fisioterapi diperlukan saat mengalami nyeri sendi, cedera olahraga, pasca operasi, atau gangguan keseimbangan. Konsultasi dini dapat mencegah komplikasi lebih lanjut.</p>
                        </div>
                    </div>
                    <div class="card testimonial-card text-center">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="bi bi-bandaid fs-1 text-info"></i>
                            </div>
                            <h5 class="card-title">Jenis Terapi Fisioterapi</h5>
                            <h6 class="card-subtitle mb-2 text-muted">Artikel Mini</h6>
                            <p class="card-text mb-1">Terapi manual, latihan terapeutik, elektroterapi, dan hidroterapi adalah beberapa metode fisioterapi. Setiap metode disesuaikan dengan kondisi dan kebutuhan pasien.</p>
                        </div>
                    </div>
                    <div class="card testimonial-card text-center">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="bi bi-shield-check fs-1 text-danger"></i>
                            </div>
                            <h5 class="card-title">Tips Pencegahan Cedera</h5>
                            <h6 class="card-subtitle mb-2 text-muted">Artikel Mini</h6>
                            <p class="card-text mb-1">Lakukan pemanasan sebelum olahraga, jaga postur tubuh yang baik, dan hindari gerakan berulang yang berlebihan. Istirahat cukup juga penting untuk pemulihan otot.</p>
                        </div>
                    </div>
                    <div class="card testimonial-card text-center">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="bi bi-house-heart fs-1 text-secondary"></i>
                            </div>
                            <h5 class="card-title">Latihan di Rumah</h5>
                            <h6 class="card-subtitle mb-2 text-muted">Artikel Mini</h6>
                            <p class="card-text mb-1">Stretching ringan, latihan kekuatan dengan berat badan, dan jalan kaki teratur dapat dilakukan di rumah. Konsistensi lebih penting daripada intensitas tinggi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- !SECTION Health Education --}}

    {{-- SECTION FAQ --}}
    <div class="container">
        <div>
            <h2 class="text-center mb-1">Frequently <strong>Asked</strong> Question</h2>
            <p class="text-center text-muted">Pertanyaan yang sering kami dapatkan</p>
        </div>
        <div class="accordion col-lg-6 offset-lg-3" id="accordionExample">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                        Mengapa harus Mend Wellness Clinic?
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <strong>Mend Wellness Clinic</strong> adalah pusat fisioterapi terpercaya dengan tim fisioterapis 
                        bersertifikat internasional dan pengalaman lebih dari 10 tahun. Kami dilengkapi peralatan fisioterapi 
                        modern seperti ultrasound therapy, TENS, dan kolam hidroterapi. <strong>Mend Wellness Clinic</strong> 
                        menangani berbagai kondisi mulai dari nyeri punggung, cedera olahraga, hingga rehabilitasi pasca operasi.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTwo">
                        Bagaimana cara reservasi fisioterapi online?
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Anda dapat melakukan reservasi fisioterapi melalui menu <strong>Konsultasi</strong> pada website kami. 
                        Anda akan dipandu untuk mendaftar sebagai pasien <strong>Mend Wellness Clinic</strong> atau login 
                        jika sudah memiliki akun. Setelah itu, pilih jenis terapi yang dibutuhkan dan jadwal yang tersedia. 
                        Pastikan datang tepat waktu untuk mendapatkan terapi fisioterapi terbaik!
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseThree">
                        Berapa lama durasi terapi fisioterapi?
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Durasi terapi fisioterapi bervariasi tergantung kondisi pasien. Umumnya satu sesi berlangsung 45-60 menit. 
                        Untuk hasil optimal, biasanya diperlukan 6-12 sesi terapi dengan frekuensi 2-3 kali per minggu. 
                        <strong>Fisioterapis kami</strong> akan mengevaluasi kondisi Anda dan memberikan program terapi yang 
                        disesuaikan dengan kebutuhan spesifik Anda.
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- !SECTION FAQ --}}
@endsection

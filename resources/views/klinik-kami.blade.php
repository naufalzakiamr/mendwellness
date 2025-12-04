@extends('layouts.main')

@section('title', 'Edukasi & Tips Fisioterapi')
@section('klinik-active', 'active')

@section('content')
<div class="container my-5">
    <!-- Header Section -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-dark mb-4">📚 Edukasi & Tips Fisioterapi</h1>
        <p class="lead text-muted">
            Edukasi Kesehatan dan Tips Cepat Harian untuk membantu Anda memahami kondisi medis dan menjaga kesehatan tubuh dengan baik.
        </p>
        <hr class="my-4">
    </div>

    <!-- Category Overview -->
    <div class="row mb-5">
        <div class="col-lg-6 mb-4">
            <div class="card h-100 border-primary border-start border-4">
                <div class="card-body bg-light">
                    <h2 class="card-title text-primary fw-bold mb-3">📚 Kategori: Edukasi Kesehatan</h2>
                    <p class="card-text text-primary mb-4">
                        Edukasi Kesehatan bertujuan membantu pasien memahami kondisi medis mereka secara lebih benar dan ilmiah. 
                        Materi disusun oleh fisioterapis profesional dan didasarkan pada pendekatan medis serta evidence-based practice.
                    </p>
                    
                    <!-- Topik Edukasi -->
                    <div class="mb-4">
                        <h5 class="fw-semibold text-primary mb-3">Topik Edukasi:</h5>
                        <div class="small text-primary">
                            <div class="mb-3">
                                <strong>🦵 Knee & Spine Care</strong><br>
                                • Penyebab nyeri lutut dan punggung<br>
                                • Kenapa HNP terjadi dan bagaimana mencegahnya<br>
                                • Cara menjaga kekuatan otot inti untuk melindungi tulang belakang
                            </div>
                            
                            <div class="mb-3">
                                <strong>🏃 Sport Injury</strong><br>
                                • Penyebab cedera saat olahraga<br>
                                • Teknik pemanasan dan pendinginan yang benar<br>
                                • Bagaimana proses pemulihan cedera olahraga terjadi
                            </div>
                            
                            <div class="mb-3">
                                <strong>🧍 Posture Problem</strong><br>
                                • Dampak duduk terlalu lama pada postur<br>
                                • Cara memperbaiki postur tubuh dengan latihan sederhana<br>
                                • Hubungan postur dengan nyeri punggung dan leher
                            </div>
                            
                            <div class="mb-3">
                                <strong>🎖 TNI & POLRI – Anthropometry</strong><br>
                                • Standarisasi ukuran tubuh dan kebugaran<br>
                                • Penilaian fisik untuk persiapan tes<br>
                                • Cara meningkatkan ketahanan, kekuatan, dan stamina
                            </div>
                            
                            <div class="mb-3">
                                <strong>🧠 Bobath & Neurologi</strong><br>
                                • Proses pemulihan pasca stroke<br>
                                • Latihan untuk meningkatkan fungsi gerak<br>
                                • Pentingnya neuroplasticity dalam rehabilitasi saraf
                            </div>
                            
                            <div class="mb-3">
                                <strong>🌿 General Physiotherapy</strong><br>
                                • Cara mencegah nyeri otot berulang<br>
                                • Manfaat fisioterapi dalam pemulihan operasi<br>
                                • Perbedaan jenis alat terapi fisioterapi dan manfaatnya
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="card h-100 border-success border-start border-4">
                <div class="card-body bg-light">
                    <h2 class="card-title text-success fw-bold mb-3">⚡ Kategori: Tips Cepat Harian</h2>
                    <p class="card-text text-success mb-4">
                        Tips singkat dan praktis yang bisa dilakukan pasien setiap hari untuk menjaga kondisi tubuh dan mendukung hasil terapi.
                    </p>
                    
                    <!-- Tips per Kategori -->
                    <div class="mb-4">
                        <h5 class="fw-semibold text-success mb-3">Tips untuk Setiap Kategori:</h5>
                        <div class="small text-success">
                            <div class="mb-3">
                                <strong>Knee & Spine Care:</strong><br>
                                • Lakukan bridging 10–15 repetisi untuk memperkuat punggung bawah<br>
                                • Gunakan kompres hangat 10–15 menit untuk nyeri otot<br>
                                • Hindari posisi duduk membungkuk lebih dari 30 menit
                            </div>
                            
                            <div class="mb-3">
                                <strong>Sport Injury:</strong><br>
                                • Kompres dingin 10 menit jika terjadi memar atau bengkak<br>
                                • Lakukan peregangan dinamis sebelum olahraga<br>
                                • Jangan kembali berlatih terlalu cepat sebelum pemulihan optimal
                            </div>
                            
                            <div class="mb-3">
                                <strong>Posture Problem:</strong><br>
                                • Tempel pengingat "duduk tegak" di monitor komputer<br>
                                • Atur tinggi layar setara dengan mata<br>
                                • Lakukan shoulder retraction 10–15 repetisi setiap jam
                            </div>
                            
                            <div class="mb-3">
                                <strong>TNI & POLRI:</strong><br>
                                • Lakukan plank 30–60 detik untuk memperkuat otot inti<br>
                                • Perbanyak latihan bodyweight training<br>
                                • Pastikan hidrasi cukup untuk menjaga performa fisik
                            </div>
                            
                            <div class="mb-3">
                                <strong>Bobath & Neurologi:</strong><br>
                                • Lakukan latihan perlahan, bertahap, dan fokus pada kualitas gerak<br>
                                • Latih sisi tubuh yang lemah secara rutin<br>
                                • Istirahat cukup untuk mendukung neuroplasticity
                            </div>
                            
                            <div class="mb-3">
                                <strong>General Physiotherapy:</strong><br>
                                • Jalan kaki 20–30 menit setiap hari<br>
                                • Minum 6–8 gelas air untuk hidrasi sendi dan otot<br>
                                • Gunakan alas kaki yang sesuai aktivitas<br>
                                • Tidur minimal 7 jam agar pemulihan maksimal
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Topik Edukasi Detail -->
    <div class="mb-5">
        <h2 class="text-center mb-4 fw-bold text-dark">📚 Topik Edukasi Kesehatan</h2>
        <div class="row g-4">
            <!-- Knee & Spine Care -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="bg-primary text-white rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                            <span class="fs-3">🦵</span>
                        </div>
                        <h5 class="card-title fw-bold">Knee & Spine Care</h5>
                        <ul class="list-unstyled text-start small text-muted">
                            <li class="mb-2">• Penyebab nyeri lutut dan punggung</li>
                            <li class="mb-2">• Kenapa HNP terjadi dan bagaimana mencegahnya</li>
                            <li class="mb-2">• Cara menjaga kekuatan otot inti untuk melindungi tulang belakang</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Sport Injury -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="bg-success text-white rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                            <span class="fs-3">🏃</span>
                        </div>
                        <h5 class="card-title fw-bold">Sport Injury</h5>
                        <ul class="list-unstyled text-start small text-muted">
                            <li class="mb-2">• Penyebab cedera saat olahraga</li>
                            <li class="mb-2">• Teknik pemanasan dan pendinginan yang benar</li>
                            <li class="mb-2">• Bagaimana proses pemulihan cedera olahraga terjadi</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Posture Problem -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="bg-warning text-white rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                            <span class="fs-3">🧍</span>
                        </div>
                        <h5 class="card-title fw-bold">Posture Problem</h5>
                        <ul class="list-unstyled text-start small text-muted">
                            <li class="mb-2">• Dampak duduk terlalu lama pada postur</li>
                            <li class="mb-2">• Cara memperbaiki postur tubuh dengan latihan sederhana</li>
                            <li class="mb-2">• Hubungan postur dengan nyeri punggung dan leher</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- TNI & POLRI -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="bg-secondary text-white rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                            <span class="fs-3">🎖</span>
                        </div>
                        <h5 class="card-title fw-bold">TNI & POLRI – Anthropometry</h5>
                        <ul class="list-unstyled text-start small text-muted">
                            <li class="mb-2">• Standarisasi ukuran tubuh dan kebugaran</li>
                            <li class="mb-2">• Penilaian fisik untuk persiapan tes</li>
                            <li class="mb-2">• Cara meningkatkan ketahanan, kekuatan, dan stamina</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Bobath & Neurologi -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="bg-info text-white rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                            <span class="fs-3">🧠</span>
                        </div>
                        <h5 class="card-title fw-bold">Bobath & Neurologi</h5>
                        <ul class="list-unstyled text-start small text-muted">
                            <li class="mb-2">• Proses pemulihan pasca stroke</li>
                            <li class="mb-2">• Latihan untuk meningkatkan fungsi gerak</li>
                            <li class="mb-2">• Pentingnya neuroplasticity dalam rehabilitasi saraf</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- General Physiotherapy -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="bg-success text-white rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                            <span class="fs-3">🌿</span>
                        </div>
                        <h5 class="card-title fw-bold">General Physiotherapy</h5>
                        <ul class="list-unstyled text-start small text-muted">
                            <li class="mb-2">• Cara mencegah nyeri otot berulang</li>
                            <li class="mb-2">• Manfaat fisioterapi dalam pemulihan operasi</li>
                            <li class="mb-2">• Perbedaan jenis alat terapi fisioterapi dan manfaatnya</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tujuan dan Manfaat -->
    <div class="row mb-5">
        <div class="col-lg-6 mb-4">
            <div class="card border-primary border-start border-4">
                <div class="card-body bg-light">
                    <h3 class="card-title text-primary fw-bold mb-4">Tujuan Edukasi:</h3>
                    <div class="text-primary">
                        <div class="d-flex align-items-center mb-3">
                            <span class="text-success me-3 fs-5">✔</span>
                            <span>Memberikan pengetahuan kesehatan yang benar</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="text-success me-3 fs-5">✔</span>
                            <span>Membantu pasien memahami kondisi dan proses pemulihan</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="text-success me-3 fs-5">✔</span>
                            <span>Mendukung perubahan kebiasaan agar lebih sehat</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-success me-3 fs-5">✔</span>
                            <span>Mencegah cedera atau kekambuhan terjadi kembali</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card border-success border-start border-4">
                <div class="card-body bg-light">
                    <h3 class="card-title text-success fw-bold mb-4">Manfaat Tips Harian:</h3>
                    <div class="text-success">
                        <div class="d-flex align-items-center mb-3">
                            <span class="text-success me-3 fs-5">✔</span>
                            <span>Membantu pemulihan lebih cepat</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="text-success me-3 fs-5">✔</span>
                            <span>Mengurangi rasa nyeri dan kekakuan</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <span class="text-success me-3 fs-5">✔</span>
                            <span>Menjaga hasil terapi maksimal</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-success me-3 fs-5">✔</span>
                            <span>Mudah dilakukan kapan saja dan untuk semua usia</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="text-center">
        <div class="card bg-primary text-white">
            <div class="card-body p-5">
                <h3 class="card-title fw-bold mb-4">Butuh Konsultasi Fisioterapi Profesional?</h3>
                <p class="card-text mb-4">
                    Tim fisioterapis profesional kami siap membantu Anda dengan program rehabilitasi yang tepat dan personal.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <a href="/kontak" class="btn btn-light btn-lg px-4">
                        <i class="bi bi-telephone me-2"></i>Konsultasi Sekarang
                    </a>
                    <a href="/layanan" class="btn btn-warning btn-lg px-4">
                        <i class="bi bi-heart-pulse me-2"></i>Lihat Layanan Kami
                    </a>
                    <a href="/edukasi" class="btn btn-success btn-lg px-4">
                        <i class="bi bi-book me-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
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

.border-start {
    border-left-width: 4px !important;
}
</style>
@endsection
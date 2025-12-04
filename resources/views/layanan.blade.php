@extends('layouts.main')

@section('title', 'Layanan')
@section('layanan-active', 'active')

@section('content')
<div class="container">
    {{-- Header Section --}}
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">Layanan FisioterapiKami</h1>
        <p class="lead text-muted">Pusat rehabilitasi medis profesional dengan pendekatan holistik dan teknologi modern</p>
        <div class="d-flex justify-content-center gap-3 mt-3 mb-4">
            <span class="badge bg-primary fs-6">Profesional & Berstandar Medis</span>
            <span class="badge bg-success fs-6">Berorientasi pada Pasien</span>
            <span class="badge bg-info fs-6">Bukti Ilmiah & Teknologi Modern</span>
        </div>
        <hr class="my-4">
    </div>

    {{-- Hero Fisioterapi Section --}}
    <div class="row mb-5 align-items-center">
        <div class="col-lg-6 mb-4">
            <div class="card bg-gradient-green text-white h-100">
                <div class="card-body p-5">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-white text-primary rounded-circle p-3 me-3">
                            <i class="bi bi-heart-pulse fs-2"></i>
                        </div>
                        <div>
                            <h2 class="card-title mb-0">FisioterapiKami</h2>
                            <p class="mb-0">Rehabilitasi medis profesional & terpercaya</p>
                        </div>
                    </div>
                    <p class="card-text fs-5">Layanan fisioterapi profesional dengan pendekatan medis modern dan berbasis bukti ilmiah. Setiap program terapi dibuat berdasarkan kondisi, kebutuhan, dan tujuan pemulihan masing-masing pasien.</p>
                    <div class="d-flex gap-2 mt-4 flex-wrap">
                        <span class="badge bg-white text-primary fs-6">Tenaga Berlisensi</span>
                        <span class="badge bg-white text-primary fs-6">Pendekatan Holistik</span>
                        <span class="badge bg-white text-primary fs-6">Hasil Nyata</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="text-primary mb-4">🌱 Nilai & Komitmen Kami – FisioterapiKami</h3>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="bi bi-shield-check text-primary me-3 fs-5"></i>
                            <strong>Profesional & Berstandar Medis</strong><br>
                            <small class="text-muted">Setiap layanan dilakukan oleh tenaga fisioterapis berlisensi dengan standar pelayanan kesehatan terbaik</small>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-person-heart text-success me-3 fs-5"></i>
                            <strong>Berorientasi pada Pasien</strong><br>
                            <small class="text-muted">Setiap program terapi dibuat berdasarkan kondisi, kebutuhan, dan tujuan pemulihan masing-masing pasien</small>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-heart-pulse text-info me-3 fs-5"></i>
                            <strong>Pendekatan Holistik</strong><br>
                            <small class="text-muted">Kami tidak hanya mengatasi gejala, tetapi mencari dan menangani akar permasalahan untuk pemulihan optimal</small>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-gear text-warning me-3 fs-5"></i>
                            <strong>Bukti Ilmiah & Teknologi Modern</strong><br>
                            <small class="text-muted">Menggunakan metode terapi terbaru yang didukung penelitian ilmiah dan teknologi rehabilitasi modern</small>
                        </li>
                        <li class="mb-0">
                            <i class="bi bi-trophy text-danger me-3 fs-5"></i>
                            <strong>Komitmen Hasil yang Nyata</strong><br>
                            <small class="text-muted">Kami berkomitmen memberikan hasil terapi yang terukur dan berkelanjutan untuk kualitas hidup yang lebih baik</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Layanan Fisioterapi Utama --}}
    <div class="mb-5">
        <h2 class="text-center mb-5">Layanan Fisioterapi Kami</h2>
        <div class="row">
            {{-- Knee & Spine Care --}}
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary text-white rounded-circle p-4 mx-auto mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person-standing fs-2"></i>
                        </div>
                        <h4 class="card-title text-primary">Knee & Spine Care</h4>
                        <p class="card-text">Perawatan khusus untuk masalah lutut dan tulang belakang dengan pendekatan medis terpadu dan teknologi modern.</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Nyeri Lutut (Knee Pain)</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Nyeri Punggung (Back Pain)</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>HNP (Hernia Nucleus Pulposus)</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Skoliosis (Scoliosis)</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Osteoarthritis & Degenerative Joint Disease</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Sport Injury Management --}}
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-success text-white rounded-circle p-4 mx-auto mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-trophy fs-2"></i>
                        </div>
                        <h4 class="card-title text-primary">Sport Injury Management</h4>
                        <p class="card-text">Rehabilitasi cedera olahraga dengan program khusus untuk atlet dan pecinta olahraga aktif.</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Strain & Sprain</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>ACL Injury</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Shoulder Injury</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Calf Injury</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Post-Surgery Rehabilitation</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Posture Correction --}}
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-info text-white rounded-circle p-4 mx-auto mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person-check fs-2"></i>
                        </div>
                        <h4 class="card-title text-primary">Posture Correction</h4>
                        <p class="card-text">Koreksi postur tubuh untuk mengatasi masalah akibat gaya hidup modern dan kebiasaan kerja.</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Hunched Back (Bungkuk)</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Shoulder Imbalance</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Pelvic Tilt</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>X/O Legs</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Forward Head Posture (Text Neck)</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- TNI & POLRI Anthropometry --}}
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-warning text-white rounded-circle p-4 mx-auto mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-shield-check fs-2"></i>
                        </div>
                        <h4 class="card-title text-primary">TNI & POLRI Anthropometry</h4>
                        <p class="card-text">Program khusus untuk memenuhi persyaratan kesehatan fisik TNI dan POLRI dengan standar antropometri.</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Physical Health Assessment</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Body Measurement</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Physical Conditioning</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Fitness Preparation</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Medical Clearance Support</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Bobath for Stroke & Neurology --}}
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-danger text-white rounded-circle p-4 mx-auto mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-heart-pulse fs-2"></i>
                        </div>
                        <h4 class="card-title text-primary">Bobath for Stroke & Neurology</h4>
                        <p class="card-text">Terapi khusus untuk kondisi neurologis menggunakan metode Bobath yang terbukti efektif.</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Stroke Rehabilitation</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Parkinson's Disease</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Bell's Palsy</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Cerebral Palsy</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Paralysis Recovery</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- General Physiotherapy --}}
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-secondary text-white rounded-circle p-4 mx-auto mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-heart fs-2"></i>
                        </div>
                        <h4 class="card-title text-primary">General Physiotherapy</h4>
                        <p class="card-text">Layanan fisioterapi umum untuk berbagai kondisi rehabilitasi dan pemulihan kesehatan.</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Muscle & Joint Pain</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Post-Surgery Rehabilitation</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Daily Activity Recovery</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Mobility Improvement</li>
                            <li><i class="bi bi-arrow-right text-success me-2"></i>Pain Management</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Fasilitas Penunjang Fisioterapi --}}
    <div class="mb-5">
        <h2 class="text-center mb-5">🏥 Fasilitas Penunjang Fisioterapi</h2>
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary text-white rounded-circle p-4 mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-house-heart fs-2"></i>
                        </div>
                        <h5 class="text-primary">Comfortable & Private Therapy Rooms</h5>
                        <p class="text-muted">Ruang terapi yang nyaman dan privat untuk kenyamanan maksimal pasien selama sesi terapi</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li><i class="bi bi-check text-success me-2"></i>Ruang terapi private individual</li>
                            <li><i class="bi bi-check text-success me-2"></i>AC dan ventilasi optimal</li>
                            <li><i class="bi bi-check text-success me-2"></i>Bed terapi ergonomis adjustable</li>
                            <li><i class="bi bi-check text-success me-2"></i>Pencahayaan natural & buatan</li>
                            <li><i class="bi bi-check text-success me-2"></i>Sound system untuk relaksasi</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-success text-white rounded-circle p-4 mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-gear fs-2"></i>
                        </div>
                        <h5 class="text-success">Modern Therapy Equipment</h5>
                        <p class="text-muted">Peralatan fisioterapi modern dan canggih untuk hasil terapi yang optimal dan efektif</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li><i class="bi bi-check text-success me-2"></i>TENS (Transcutaneous Electrical Nerve Stimulation)</li>
                            <li><i class="bi bi-check text-success me-2"></i>Therapeutic Ultrasound</li>
                            <li><i class="bi bi-check text-success me-2"></i>Infrared Therapy</li>
                            <li><i class="bi bi-check text-success me-2"></i>Functional Electrical Stimulation (FES)</li>
                            <li><i class="bi bi-check text-success me-2"></i>Thermotherapy & Cryotherapy</li>
                            <li><i class="bi bi-check text-success me-2"></i>Low-Level Laser Therapy (LLLT)</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-info text-white rounded-circle p-4 mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person-arms-up fs-2"></i>
                        </div>
                        <h5 class="text-info">Gym & Exercise Area</h5>
                        <p class="text-muted">Fasilitas gym rehabilitasi lengkap dengan peralatan khusus untuk penguatan dan pemulihan fungsi</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li><i class="bi bi-check text-success me-2"></i>Muscle Strengthening Equipment</li>
                            <li><i class="bi bi-check text-success me-2"></i>Flexibility Training Tools</li>
                            <li><i class="bi bi-check text-success me-2"></i>Posture Correction Equipment</li>
                            <li><i class="bi bi-check text-success me-2"></i>Balance Training Tools</li>
                            <li><i class="bi bi-check text-success me-2"></i>Cardio Rehabilitation Machines</li>
                            <li><i class="bi bi-check text-success me-2"></i>Functional Movement Training</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-lift">
                    <div class="card-body text-center p-4">
                        <div class="bg-warning text-white rounded-circle p-4 mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-clipboard-data fs-2"></i>
                        </div>
                        <h5 class="text-warning">Monitoring & Evaluation System</h5>
                        <p class="text-muted">Sistem monitoring dan evaluasi komprehensif untuk tracking perkembangan pasien secara real-time</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li><i class="bi bi-check text-success me-2"></i>Digital Progress Tracking</li>
                            <li><i class="bi bi-check text-success me-2"></i>Regular Assessment Tools</li>
                            <li><i class="bi bi-check text-success me-2"></i>Detailed Progress Reports</li>
                            <li><i class="bi bi-check text-success me-2"></i>Outcome Measurement</li>
                            <li><i class="bi bi-check text-success me-2"></i>Patient Data Management</li>
                            <li><i class="bi bi-check text-success me-2"></i>Treatment Plan Adjustment</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Proses Terapi --}}
    <div class="mb-5">
        <h2 class="text-center mb-5">Proses Terapi Fisioterapi</h2>
        <p class="text-center text-muted mb-5">Alur terapi yang terstruktur dan sistematis untuk hasil pemulihan yang optimal</p>
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center h-100 border-primary shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <span class="fw-bold fs-3">1</span>
                        </div>
                        <h5 class="text-primary mb-3">Assessment</h5>
                        <p class="card-text">Evaluasi kondisi menyeluruh meliputi riwayat medis, pemeriksaan fisik, dan analisis fungsional untuk menentukan kondisi pasien secara akurat.</p>
                        <ul class="list-unstyled text-start mt-3 small">
                            <li><i class="bi bi-check-circle text-primary me-2"></i>Medical History Review</li>
                            <li><i class="bi bi-check-circle text-primary me-2"></i>Physical Examination</li>
                            <li><i class="bi bi-check-circle text-primary me-2"></i>Functional Assessment</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center h-100 border-success shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-success text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <span class="fw-bold fs-3">2</span>
                        </div>
                        <h5 class="text-success mb-3">Diagnosis & Goal Setting</h5>
                        <p class="card-text">Menentukan diagnosis fisioterapi berdasarkan hasil assessment dan menetapkan target pemulihan yang realistis dan terukur.</p>
                        <ul class="list-unstyled text-start mt-3 small">
                            <li><i class="bi bi-check-circle text-success me-2"></i>Physiotherapy Diagnosis</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i>SMART Goals Setting</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i>Treatment Planning</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center h-100 border-warning shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-warning text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <span class="fw-bold fs-3">3</span>
                        </div>
                        <h5 class="text-warning mb-3">Therapy Program</h5>
                        <p class="card-text">Pelaksanaan program terapi yang disesuaikan dengan kondisi individual, menggunakan berbagai modalitas dan teknik terapi modern.</p>
                        <ul class="list-unstyled text-start mt-3 small">
                            <li><i class="bi bi-check-circle text-warning me-2"></i>Manual Therapy</li>
                            <li><i class="bi bi-check-circle text-warning me-2"></i>Exercise Therapy</li>
                            <li><i class="bi bi-check-circle text-warning me-2"></i>Electrotherapy</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center h-100 border-info shadow-sm">
                    <div class="card-body p-4">
                        <div class="bg-info text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <span class="fw-bold fs-3">4</span>
                        </div>
                        <h5 class="text-info mb-3">Evaluation & Follow-up</h5>
                        <p class="card-text">Monitoring progress secara berkala dan penyesuaian program terapi berdasarkan perkembangan kondisi pasien untuk hasil optimal.</p>
                        <ul class="list-unstyled text-start mt-3 small">
                            <li><i class="bi bi-check-circle text-info me-2"></i>Progress Monitoring</li>
                            <li><i class="bi bi-check-circle text-info me-2"></i>Program Adjustment</li>
                            <li><i class="bi bi-check-circle text-info me-2"></i>Outcome Measurement</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Paket Layanan --}}
    <div class="mb-5">
        <h2 class="text-center mb-5">Paket Layanan Fisioterapi</h2>
        <p class="text-center text-muted mb-5">Pilih paket layanan yang sesuai dengan kebutuhan terapi dan kondisi Anda</p>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-primary">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-1">Paket Basic</h4>
                        <p class="mb-0 small">Untuk pemulihan ringan & maintenance</p>
                    </div>
                    <div class="card-body text-center p-4">
                        <div class="display-6 text-primary mb-2">Rp 150K</div>
                        <p class="text-muted mb-4">per sesi (60 menit)</p>
                        <ul class="list-unstyled text-start">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Konsultasi fisioterapis berlisensi</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Assessment kondisi komprehensif</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Terapi manual dasar</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Exercise therapy individual</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Program latihan rumah</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Follow-up 1 minggu</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Progress evaluation</li>
                        </ul>
                        <div class="mt-4">
                            <a href="{{ route('reservasi') }}" class="btn btn-primary w-100 py-2">Pilih Paket Basic</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-lg border-success position-relative">
                    <div class="position-absolute top-0 start-50 translate-middle">
                        <span class="badge bg-warning text-dark px-3 py-2 fs-6">MOST POPULAR</span>
                    </div>
                    <div class="card-header bg-success text-white text-center py-3">
                        <h4 class="mb-1">Paket Premium</h4>
                        <p class="mb-0 small">Untuk rehabilitasi optimal & comprehensive</p>
                    </div>
                    <div class="card-body text-center p-4">
                        <div class="display-6 text-success mb-2">Rp 250K</div>
                        <p class="text-muted mb-4">per sesi (90 menit)</p>
                        <ul class="list-unstyled text-start">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Semua fitur Paket Basic</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Elektroterapi lengkap (TENS, Ultrasound)</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Infrared & heating therapy</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Gym rehabilitation session</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Advanced exercise equipment</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Digital progress monitoring</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Nutritional consultation</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Bi-weekly progress report</li>
                        </ul>
                        <div class="mt-4">
                            <a href="{{ route('reservasi') }}" class="btn btn-success w-100 py-2">Pilih Paket Premium</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-warning">
                    <div class="card-header bg-warning text-dark text-center py-3">
                        <h4 class="mb-1">Paket VIP</h4>
                        <p class="mb-0 small">Untuk perawatan eksklusif & personalized</p>
                    </div>
                    <div class="card-body text-center p-4">
                        <div class="display-6 text-warning mb-2">Rp 400K</div>
                        <p class="text-muted mb-4">per sesi (120 menit)</p>
                        <ul class="list-unstyled text-start">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Semua fitur Paket Premium</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Ruang terapi private eksklusif</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Senior physiotherapist dedicated</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Home visit service (dalam radius 10km)</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Personalized exercise program</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>24/7 consultation hotline</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Comprehensive progress documentation</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Priority booking & scheduling</li>
                        </ul>
                        <div class="mt-4">
                            <a href="{{ route('reservasi') }}" class="btn btn-warning w-100 py-2">Pilih Paket VIP</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Testimoni Pasien --}}
    <div class="mb-5">
        <h2 class="text-center mb-5">Testimoni Pasien FisioterapiKami</h2>
        <p class="text-center text-muted mb-5">Pengalaman nyata pasien yang telah merasakan manfaat terapi fisioterapi profesional</p>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <span class="fw-bold">AS</span>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0">Ahmad Santoso</h6>
                                <small class="text-muted">Herniated Nucleus Pulposus (HNP)</small>
                                <div class="text-warning">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                        </div>
                        <p class="card-text">"Setelah 3 bulan terapi di FisioterapiKami, nyeri punggung akibat HNP saya sudah 90% berkurang. Sekarang bisa beraktivitas normal tanpa khawatir kambuh lagi. Terima kasih tim fisioterapis yang profesional!"</p>
                    </div>available</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>24/7 online consultation</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Detailed progress report weekly</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Personalized treatment plan</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Priority booking & scheduling</li>
                        </ul>
                        <div class="mt-4">
                            <a href="{{ route('reservasi') }}" class="btn btn-warning w-100 py-2">Pilih Paket VIP</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Package Comparison Note --}}
        <div class="row mt-5">
            <div class="col-12">
                <div class="alert alert-info">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle fs-4 me-3"></i>
                        <div>
                            <h6 class="mb-1">Informasi Paket Layanan</h6>
                            <p class="mb-0 small">Semua paket sudah termasuk konsultasi awal, assessment, dan program latihan rumah. Harga dapat disesuaikan untuk paket multiple sessions. Hubungi kami untuk konsultasi pemilihan paket yang tepat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FAQ Fisioterapi --}}
    <div class="mb-5">
        <h2 class="text-center mb-5">FAQ Layanan Fisioterapi</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="physioFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="physioOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePhysioOne">
                                Berapa lama durasi satu sesi fisioterapi?
                            </button>
                        </h2>
                        <div id="collapsePhysioOne" class="accordion-collapse collapse show" data-bs-parent="#physioFAQ">
                            <div class="accordion-body">
                                Durasi sesi fisioterapi bervariasi tergantung kondisi dan jenis terapi:
                                <ul class="mt-2">
                                    <li><strong>Terapi Manual:</strong> 45-60 menit</li>
                                    <li><strong>Elektroterapi:</strong> 30-45 menit</li>
                                    <li><strong>Hidroterapi:</strong> 30-45 menit</li>
                                    <li><strong>Latihan Terapeutik:</strong> 60-90 menit</li>
                                </ul>
                                Fisioterapis akan menjelaskan durasi yang dibutuhkan sesuai dengan program terapi Anda.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="physioTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePhysioTwo">
                                Berapa kali seminggu harus fisioterapi?
                            </button>
                        </h2>
                        <div id="collapsePhysioTwo" class="accordion-collapse collapse" data-bs-parent="#physioFAQ">
                            <div class="accordion-body">
                                Frekuensi fisioterapi disesuaikan dengan kondisi dan fase pemulihan:
                                <ul class="mt-2">
                                    <li><strong>Fase Akut:</strong> 3-5x per minggu</li>
                                    <li><strong>Fase Sub-akut:</strong> 2-3x per minggu</li>
                                    <li><strong>Fase Pemeliharaan:</strong> 1-2x per minggu</li>
                                    <li><strong>Kondisi Kronis:</strong> 1-2x per minggu</li>
                                </ul>
                                Fisioterapis akan menentukan frekuensi optimal berdasarkan evaluasi kondisi Anda.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="physioThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePhysioThree">
                                Apakah fisioterapi terasa sakit?
                            </button>
                        </h2>
                        <div id="collapsePhysioThree" class="accordion-collapse collapse" data-bs-parent="#physioFAQ">
                            <div class="accordion-body">
                                Fisioterapi umumnya tidak menyakitkan, namun:
                                <ul class="mt-2">
                                    <li>Mungkin ada sedikit ketidaknyamanan saat mobilisasi sendi yang kaku</li>
                                    <li>Latihan penguatan dapat menyebabkan kelelahan otot yang normal</li>
                                    <li>Terapis akan selalu memantau tingkat nyeri dan menyesuaikan intensitas</li>
                                    <li>Komunikasi terbuka dengan terapis sangat penting</li>
                                </ul>
                                Prinsip kami adalah "no pain, more gain" - terapi efektif tanpa rasa sakit berlebihan.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="physioFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePhysioFour">
                                Kapan bisa melihat hasil fisioterapi?
                            </button>
                        </h2>
                        <div id="collapsePhysioFour" class="accordion-collapse collapse" data-bs-parent="#physioFAQ">
                            <div class="accordion-body">
                                Waktu melihat hasil bervariasi tergantung kondisi:
                                <ul class="mt-2">
                                    <li><strong>Nyeri Akut:</strong> 1-2 minggu</li>
                                    <li><strong>Cedera Olahraga:</strong> 2-6 minggu</li>
                                    <li><strong>Kondisi Kronis:</strong> 4-12 minggu</li>
                                    <li><strong>Pasca Operasi:</strong> 6-16 minggu</li>
                                    <li><strong>Stroke/Neurologis:</strong> 3-6 bulan</li>
                                </ul>
                                Perbaikan bertahap akan terasa sejak sesi pertama, dengan kemajuan signifikan sesuai timeline di atas.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Testimoni --}}
    <div class="mb-5">
        <h2 class="text-center mb-5">Testimoni Pasien</h2>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <span class="fw-bold">AS</span>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0">Andi Setiawan</h6>
                                <small class="text-muted">Pasien Stroke</small>
                                <div class="text-warning">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                        </div>
                        <p class="card-text">"Setelah stroke, saya hampir putus asa. Tapi berkat fisioterapi di Mend Wellness, sekarang saya bisa berjalan normal lagi. Tim fisioterapisnya sangat profesional dan sabar."</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <span class="fw-bold">SR</span>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0">Sari Rahayu</h6>
                                <small class="text-muted">Frozen Shoulder</small>
                                <div class="text-warning">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                        </div>
                        <p class="card-text">"Frozen shoulder saya sudah 6 bulan tidak membaik. Setelah terapi di sini selama 2 bulan, bahu saya sudah bisa bergerak normal. Terima kasih Mend Wellness!"</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <span class="fw-bold">BP</span>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0">Budi Pratama</h6>
                                <small class="text-muted">Cedera ACL</small>
                                <div class="text-warning">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                        </div>
                        <p class="card-text">"Sebagai atlet, cedera ACL sangat menakutkan. Tapi dengan program rehabilitasi yang tepat di Mend Wellness, saya bisa kembali bermain sepak bola dengan percaya diri."</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CTA Section --}}
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-5 rounded">
        <div class="text-center">
            <h3 class="mb-3">🚀 Siap Memulai Perjalanan Pemulihan Bersama FisioterapiKami?</h3>
            <p class="lead mb-4">Konsultasikan kondisi Anda dengan fisioterapis profesional berlisensi kami untuk mendapatkan program terapi yang tepat</p>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="d-flex justify-content-center gap-3 flex-wrap mb-4">
                        <a href="{{ route('reservasi') }}" class="btn btn-light btn-lg">
                            <i class="bi bi-calendar-check me-2"></i>Reservasi Konsultasi FisioterapiKami
                        </a>
                        <a href="https://wa.me/6281234567890?text=Halo%20FisioterapiKami,%20saya%20ingin%20konsultasi%20tentang%20layanan%20fisioterapi" class="btn btn-outline-light btn-lg" target="_blank">
                            <i class="bi bi-whatsapp me-2"></i>Chat WhatsApp
                        </a>
                        <a href="#" class="btn btn-success btn-lg">
                            <i class="bi bi-book me-2"></i>Panduan Latihan Fisioterapi
                        </a>
                    </div>
                    <div class="row text-center">
                        <div class="col-md-3 mb-2">
                            <i class="bi bi-clock me-2"></i>
                            <small>Senin-Sabtu: 08.00-17.00 WIB</small>
                        </div>
                        <div class="col-md-3 mb-2">
                            <i class="bi bi-telephone me-2"></i>
                            <small>(0274) 123-456</small>
                        </div>
                        <div class="col-md-3 mb-2">
                            <i class="bi bi-geo-alt me-2"></i>
                            <small>Surakarta, Jawa Tengah</small>
                        </div>
                        <div class="col-md-3 mb-2">
                            <i class="bi bi-envelope me-2"></i>
                            <small>info@fisioterapikami.com</small>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-light">
                            <i class="bi bi-shield-check me-2"></i>
                            Layanan fisioterapi profesional dengan tenaga berlisensi dan teknologi modern
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
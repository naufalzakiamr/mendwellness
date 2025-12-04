@extends('layouts.main')

@section('title', 'Tentang & Layanan')
@section('tentang-active', 'active')

@section('content')
    <div class="container">
        {{-- Header Section --}}
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-primary">Tentang FisioterapiKami</h1>
            <p class="lead text-muted">Pusat rehabilitasi fisioterapi profesional dengan standar medis internasional di <strong>FisioterapiKami</strong></p>
            <hr class="my-4">
        </div>

        {{-- SECTION Profile --}}
        <div class="row mb-5">
            <div class="col-lg-5 col-md-6 mb-4 mb-md-0 text-center">
                <img src="./assets/brand-logo-about.svg" class="img-fluid" style="max-width: 300px;">
                <div class="mt-4">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="bg-primary text-white rounded p-3">
                                <h4 class="mb-0">15+</h4>
                                <small>Tahun Pengalaman Fisioterapi</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-success text-white rounded p-3">
                                <h4 class="mb-0">12+</h4>
                                <small>Fisioterapis Bersertifikat</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-info text-white rounded p-3">
                                <h4 class="mb-0">8K+</h4>
                                <small>Pasien Pulih Optimal</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 col-md-6">
                <h3 class="text-primary mb-3">Pemulihan Optimal Adalah Komitmen Kami</h3>
                <p class="mb-4">
                    <strong>FisioterapiKami</strong> adalah pusat rehabilitasi fisioterapi spesialis yang telah melayani masyarakat 
                    selama lebih dari 15 tahun dengan fokus pada pemulihan fungsi optimal. Kami berkomitmen memberikan layanan 
                    fisioterapi berkualitas tinggi dengan menggabungkan evidence-based medicine, teknologi terapi modern, dan 
                    pendekatan holistik yang mengutamakan hasil nyata bagi setiap pasien.
                </p>
                
                <div class="mb-4">
                    <h5 class="text-primary mb-3"><i class="bi bi-award me-2"></i>Keunggulan FisioterapiKami</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Fisioterapis berlisensi dengan sertifikasi internasional (Manual Therapy, Sports Physiotherapy)</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Peralatan terapi modern: TENS, Ultrasound Therapy, Infrared Therapy, Electrical Stimulation</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Spesialisasi lengkap: Ortopedi, Neurologi, Olahraga, dan Kesehatan Wanita</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Sistem monitoring progress objektif dengan dokumentasi medis lengkap</li>
                    </ul>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h5 class="text-success"><i class="bi bi-eye me-2"></i>Visi</h5>
                        <p class="small">
                            Menjadi <strong>pusat rehabilitasi fisioterapi terdepan</strong> yang memberikan pelayanan berkualitas 
                            internasional dengan pendekatan evidence-based medicine untuk pemulihan optimal setiap pasien.
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h5 class="text-success"><i class="bi bi-target me-2"></i>Misi</h5>
                        <p class="small mb-2">
                            1. Memberikan terapi fisioterapi holistik dengan standar medis internasional
                        </p>
                        <p class="small mb-2">
                            2. Menggunakan teknologi terapi modern dan metode evidence-based untuk hasil optimal
                        </p>
                        <p class="small">
                            3. Membangun kepercayaan pasien melalui pelayanan profesional dan hasil nyata yang terukur
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION Layanan Fisioterapi Utama --}}
        <div class="mb-5">
            <h2 class="text-center mb-4"><i class="bi bi-heart-pulse me-2"></i>Layanan Fisioterapi Unggulan</h2>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 hover-lift">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle p-3 me-3">
                                    <i class="bi bi-person-walking fs-4"></i>
                                </div>
                                <h4 class="card-title mb-0">Knee & Spine Care</h4>
                            </div>
                            <p class="card-text">Spesialisasi penanganan nyeri lutut dan tulang belakang dengan teknologi terapi modern dan pendekatan holistik.</p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle text-success me-2"></i>Knee Pain & Osteoarthritis</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Back Pain & HNP</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Scoliosis Correction</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Degenerative Conditions</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 hover-lift">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success text-white rounded-circle p-3 me-3">
                                    <i class="bi bi-trophy fs-4"></i>
                                </div>
                                <h4 class="card-title mb-0">Sport Injury Management</h4>
                            </div>
                            <p class="card-text">Rehabilitasi cedera olahraga dengan fisioterapis bersertifikat sports physiotherapy untuk atlet dan masyarakat umum.</p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle text-success me-2"></i>ACL & Ligament Injury</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Muscle Strain/Sprain</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Shoulder & Calf Injury</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Post-Surgery Rehab</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 hover-lift">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-info text-white rounded-circle p-3 me-3">
                                    <i class="bi bi-person-standing fs-4"></i>
                                </div>
                                <h4 class="card-title mb-0">Posture Correction</h4>
                            </div>
                            <p class="card-text">Program koreksi postur komprehensif untuk mengatasi masalah postural dan mencegah komplikasi jangka panjang.</p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle text-success me-2"></i>Hunched Back Correction</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Shoulder Imbalance</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Pelvic Tilt Correction</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>X/O Legs Treatment</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION Nilai & Komitmen FisioterapiKami --}}
        <div class="mb-5">
            <div class="bg-light rounded p-5">
                <h2 class="text-center mb-5"><i class="bi bi-heart me-2"></i>Nilai & Komitmen FisioterapiKami</h2>
                <div class="row">
                    <div class="col-lg-2 col-md-6 mb-4">
                        <div class="text-center">
                            <div class="bg-primary text-white rounded-circle p-4 mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-shield-check fs-2"></i>
                            </div>
                            <h5 class="text-primary">Professional & Medical Standards</h5>
                            <p class="text-muted">Menerapkan standar medis internasional dengan fisioterapis berlisensi dan bersertifikat. Setiap terapi mengikuti protokol evidence-based medicine dengan dokumentasi lengkap untuk memastikan keamanan dan efektivitas treatment.</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-4">
                        <div class="text-center">
                            <div class="bg-success text-white rounded-circle p-4 mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-heart-fill fs-2"></i>
                            </div>
                            <h5 class="text-success">Patient-Oriented</h5>
                            <p class="text-muted">Mengutamakan kebutuhan dan kenyamanan pasien dalam setiap sesi terapi. Program rehabilitasi disesuaikan dengan kondisi individual, lifestyle, dan target pemulihan yang realistis untuk mencapai hasil optimal.</p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-4">
                        <div class="text-center">
                            <div class="bg-info text-white rounded-circle p-4 mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-activity fs-2"></i>
                            </div>
                            <h5 class="text-info">Holistic Approach</h5>
                            <p class="text-muted">Menangani pasien secara menyeluruh, tidak hanya fokus pada area yang sakit tetapi juga mempertimbangkan postur, gaya hidup, dan faktor psikologis yang mempengaruhi proses pemulihan dan pencegahan cedera berulang.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="text-center">
                            <div class="bg-warning text-white rounded-circle p-4 mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-gear-fill fs-2"></i>
                            </div>
                            <h5 class="text-warning">Scientific Evidence & Modern Technology</h5>
                            <p class="text-muted">Menggunakan peralatan terapi modern (TENS, Ultrasound Therapy, Infrared Therapy, Electrical Stimulation) dan metode terapi terkini yang telah terbukti secara ilmiah. Evaluasi progress menggunakan sistem monitoring objektif untuk hasil yang terukur.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="text-center">
                            <div class="bg-danger text-white rounded-circle p-4 mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-trophy-fill fs-2"></i>
                            </div>
                            <h5 class="text-danger">Commitment to Real Results</h5>
                            <p class="text-muted">Berkomitmen memberikan hasil nyata yang dapat dirasakan pasien. Setiap program terapi memiliki target yang jelas dan terukur dengan timeline yang realistis. Kami tidak hanya mengurangi nyeri, tetapi memastikan pemulihan fungsi optimal.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION Tim Fisioterapi Spesialis --}}
        <div class="mb-5">
            <h2 class="text-center mb-5"><i class="bi bi-people me-2"></i>Tim Fisioterapi Spesialis FisioterapiKami</h2>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card text-center shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <div class="position-relative mb-4">
                                <img src="./assets/doctors/doctor-1.jpg" 
                                     alt="Dr. Sarah Wijaya, Sp.KFR" 
                                     class="rounded-circle mx-auto d-block shadow-sm" 
                                     style="width: 120px; height: 120px; object-fit: cover;"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="bg-primary text-white rounded-circle mx-auto shadow-sm" 
                                     style="width: 120px; height: 120px; display: none; align-items: center; justify-content: center;">
                                    <i class="bi bi-person-badge fs-1"></i>
                                </div>
                            </div>
                            <h5 class="card-title text-primary">Dr. Sarah Wijaya, Sp.KFR</h5>
                            <p class="text-muted mb-2">Spesialis Kedokteran Fisik & Rehabilitasi</p>
                            <small class="text-muted">
                                <strong>Sertifikasi:</strong> Sp.KFR (PERDOSRI), Orthopedic Manual Therapy Certificate<br>
                                <strong>Keahlian:</strong> Rehabilitasi neurologis, spinal disorders, stroke rehabilitation, dan Bobath Concept therapy. 
                                Berpengalaman 15+ tahun menangani kasus kompleks dengan pendekatan evidence-based practice.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card text-center shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <div class="position-relative mb-4">
                                <img src="./assets/doctors/doctor-2.jpg" 
                                     alt="Ahmad Setiawan, S.Ft, M.Fis" 
                                     class="rounded-circle mx-auto d-block shadow-sm" 
                                     style="width: 120px; height: 120px; object-fit: cover;"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="bg-success text-white rounded-circle mx-auto shadow-sm" 
                                     style="width: 120px; height: 120px; display: none; align-items: center; justify-content: center;">
                                    <i class="bi bi-person-badge fs-1"></i>
                                </div>
                            </div>
                            <h5 class="card-title text-primary">Ahmad Setiawan, S.Ft, M.Fis</h5>
                            <p class="text-muted mb-2">Fisioterapis Senior - Sport Injury Specialist</p>
                            <small class="text-muted">
                                <strong>Sertifikasi:</strong> Sports Physiotherapy Certificate, Dry Needling Certification, Kinesio Taping Method<br>
                                <strong>Keahlian:</strong> Sports injury rehabilitation, post-ACL reconstruction therapy, shoulder impingement syndrome, dan postural dysfunction correction. 
                                Menangani atlet profesional dan recreational athletes dengan 12+ tahun pengalaman.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card text-center shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <div class="position-relative mb-4">
                                <img src="./assets/doctors/doctor-3.jpg" 
                                     alt="Lisa Handayani, S.Ft" 
                                     class="rounded-circle mx-auto d-block shadow-sm" 
                                     style="width: 120px; height: 120px; object-fit: cover;"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="bg-info text-white rounded-circle mx-auto shadow-sm" 
                                     style="width: 120px; height: 120px; display: none; align-items: center; justify-content: center;">
                                    <i class="bi bi-person-badge fs-1"></i>
                                </div>
                            </div>
                            <h5 class="card-title text-primary">Lisa Handayani, S.Ft</h5>
                            <p class="text-muted mb-2">Fisioterapis Spesialis Wanita & Ortopedi</p>
                            <small class="text-muted">
                                <strong>Sertifikasi:</strong> Women's Health Physiotherapy Certificate, Orthopedic Manual Therapy Certification<br>
                                <strong>Keahlian:</strong> Pelvic floor dysfunction therapy, postpartum rehabilitation, musculoskeletal disorders, dan chronic pain management. 
                                Berpengalaman 10+ tahun dengan pendekatan holistik dan patient-centered care.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION Layanan Fisioterapi Spesialis --}}
        <div class="mb-5">
            <h2 class="text-center mb-4"><i class="bi bi-heart-pulse me-2"></i>Layanan Fisioterapi Spesialis</h2>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-shield-plus text-primary fs-1 mb-3"></i>
                            <h5 class="card-title">TNI & POLRI Anthropometry</h5>
                            <p class="card-text">Program khusus untuk memenuhi standar kesehatan fisik TNI/POLRI dengan pengukuran antropometri dan conditioning.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-brain text-primary fs-1 mb-3"></i>
                            <h5 class="card-title">Bobath for Stroke & Neurology</h5>
                            <p class="card-text">Terapi Bobath untuk rehabilitasi stroke, Parkinson's, Bell's Palsy, cerebral palsy, dan kondisi neurologis lainnya.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-person-check text-primary fs-1 mb-3"></i>
                            <h5 class="card-title">General Physiotherapy</h5>
                            <p class="card-text">Fisioterapi umum untuk nyeri otot/sendi, rehabilitasi pasca operasi, dan pemulihan aktivitas harian.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        {{-- SECTION Fasilitas Fisioterapi --}}
        <div class="mb-5">
            <h2 class="text-center mb-4"><i class="bi bi-building me-2"></i>Fasilitas & Peralatan Fisioterapi</h2>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="d-flex align-items-start">
                        <div class="bg-primary text-white rounded-circle p-3 me-3 flex-shrink-0">
                            <i class="bi bi-house-door fs-5"></i>
                        </div>
                        <div>
                            <h5>Ruang Terapi Nyaman & Privat</h5>
                            <p class="text-muted">
                                Ruang terapi individual ber-AC dengan privacy terjaga, bed terapi adjustable, dan pencahayaan optimal. 
                                Dilengkapi sistem ventilasi HEPA filter untuk kenyamanan dan keamanan pasien selama sesi terapi.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="d-flex align-items-start">
                        <div class="bg-success text-white rounded-circle p-3 me-3 flex-shrink-0">
                            <i class="bi bi-gear-wide-connected fs-5"></i>
                        </div>
                        <div>
                            <h5>Peralatan Terapi Modern</h5>
                            <p class="text-muted">
                                <strong>Electrotherapy:</strong> TENS, Ultrasound Therapy, Infrared Therapy, Electrical Stimulation, SWD<br>
                                <strong>Manual Therapy:</strong> Heating therapy, Cold therapy, Paraffin bath<br>
                                <strong>Exercise Equipment:</strong> Parallel bars, therapeutic exercise balls, resistance bands, therapeutic weights
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="d-flex align-items-start">
                        <div class="bg-info text-white rounded-circle p-3 me-3 flex-shrink-0">
                            <i class="bi bi-activity fs-5"></i>
                        </div>
                        <div>
                            <h5>Gym & Area Latihan</h5>
                            <p class="text-muted">
                                <strong>Strength Training:</strong> Cable machine, free weights, resistance equipment<br>
                                <strong>Flexibility & Balance:</strong> Yoga mats, balance boards, stability balls<br>
                                <strong>Cardio Rehab:</strong> Treadmill, stationary bike, elliptical trainer untuk conditioning
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="d-flex align-items-start">
                        <div class="bg-warning text-white rounded-circle p-3 me-3 flex-shrink-0">
                            <i class="bi bi-graph-up fs-5"></i>
                        </div>
                        <div>
                            <h5>Sistem Monitoring & Evaluasi</h5>
                            <p class="text-muted">
                                <strong>Progress Tracking:</strong> Digital goniometer, Visual Analog Scale (VAS), functional outcome measures<br>
                                <strong>Documentation:</strong> Electronic Medical Records (EMR) system terintegrasi<br>
                                <strong>Outcome Measures:</strong> Pre-post therapy comparison dengan objective assessment tools
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION FAQ Fisioterapi --}}
        <div class="mb-5">
            <h2 class="text-center mb-4"><i class="bi bi-question-circle me-2"></i>Frequently Asked Questions</h2>
            <p class="text-center text-muted mb-4">Pertanyaan yang sering kami dapatkan tentang layanan fisioterapi</p>
            <div class="accordion col-lg-8 offset-lg-2" id="accordionExample">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne">
                            Mengapa harus memilih FisioterapiKami untuk rehabilitasi?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <strong>FisioterapiKami</strong> adalah pilihan terbaik untuk rehabilitasi karena:
                            <ul class="mt-2">
                                <li>Tim fisioterapis berlisensi dengan sertifikasi internasional (Manual Therapy, Sports Physiotherapy)</li>
                                <li>Peralatan terapi modern: TENS, Ultrasound Therapy, Infrared Therapy, Electrical Stimulation</li>
                                <li>Pendekatan holistik dengan evidence-based medicine</li>
                                <li>Program terapi individual sesuai kondisi dan target pemulihan</li>
                                <li>Sistem monitoring progress objektif dengan dokumentasi lengkap</li>
                                <li>Spesialisasi lengkap: ortopedi, neurologi, olahraga, dan wanita</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo">
                            Berapa lama durasi terapi fisioterapi yang dibutuhkan?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Durasi terapi bervariasi tergantung kondisi dan target pemulihan:
                            <ul class="mt-2">
                                <li><strong>Nyeri Akut (strain/sprain):</strong> 4-6 sesi (2-3 minggu)</li>
                                <li><strong>Nyeri Kronis (back pain, knee pain):</strong> 8-12 sesi (4-6 minggu)</li>
                                <li><strong>Post-Surgery Rehabilitation:</strong> 12-20 sesi (6-10 minggu)</li>
                                <li><strong>Stroke/Neurological:</strong> 20+ sesi (3-6 bulan) dengan evaluasi berkala</li>
                                <li><strong>Posture Correction:</strong> 10-15 sesi (5-8 minggu)</li>
                            </ul>
                            Setiap sesi berlangsung 45-60 menit dengan evaluasi progress setiap 4-5 sesi.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseThree">
                            Seberapa sering harus datang untuk terapi fisioterapi?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Frekuensi terapi disesuaikan dengan kondisi dan fase pemulihan:
                            <ul class="mt-2">
                                <li><strong>Fase Akut:</strong> 3x seminggu untuk mengurangi inflamasi dan nyeri</li>
                                <li><strong>Fase Subakut:</strong> 2-3x seminggu untuk pemulihan fungsi</li>
                                <li><strong>Fase Maintenance:</strong> 1-2x seminggu untuk strengthening dan conditioning</li>
                                <li><strong>Kasus Neurologi:</strong> 3-5x seminggu untuk neuroplasticity optimal</li>
                                <li><strong>Prevention/Wellness:</strong> 1x seminggu untuk maintenance</li>
                            </ul>
                            Fisioterapis akan menyesuaikan jadwal berdasarkan response terapi dan kemajuan pasien.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFour">
                            Apakah terapi fisioterapi menimbulkan rasa sakit?
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Tingkat nyeri selama terapi bervariasi dan dapat dikelola:
                            <ul class="mt-2">
                                <li><strong>Manual Therapy:</strong> Mild discomfort (skala 3-4/10) yang normal dan therapeutic</li>
                                <li><strong>Exercise Therapy:</strong> Muscle fatigue yang wajar, bukan nyeri tajam</li>
                                <li><strong>Electrotherapy:</strong> Sensasi tingling/warming yang nyaman</li>
                                <li><strong>Stretching:</strong> Tension feeling yang dapat ditoleransi</li>
                            </ul>
                            <strong>Prinsip "No Pain, No Gain" vs "Good Pain vs Bad Pain":</strong><br>
                            Fisioterapis akan mengajarkan perbedaan nyeri therapeutic vs nyeri berbahaya. 
                            Komunikasi terbuka dengan terapis sangat penting untuk adjustment intensitas terapi.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFive">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFive">
                            Kapan bisa melihat hasil dari terapi fisioterapi?
                        </button>
                    </h2>
                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Timeline hasil terapi bervariasi berdasarkan kondisi dan konsistensi:
                            <ul class="mt-2">
                                <li><strong>Pain Relief:</strong> 2-3 sesi pertama (1-2 minggu)</li>
                                <li><strong>Improved Mobility:</strong> 4-6 sesi (2-3 minggu)</li>
                                <li><strong>Functional Improvement:</strong> 6-10 sesi (3-5 minggu)</li>
                                <li><strong>Strength & Endurance:</strong> 8-12 sesi (4-6 minggu)</li>
                                <li><strong>Complete Recovery:</strong> 12-20 sesi (6-10 minggu)</li>
                            </ul>
                            <strong>Faktor yang mempengaruhi:</strong> Usia, kondisi awal, konsistensi terapi, 
                            home exercise compliance, dan lifestyle modification. Evaluasi objektif dilakukan 
                            setiap 4-5 sesi untuk tracking progress yang terukur.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Call-to-Action Section --}}
        <div class="bg-primary text-white rounded p-5 text-center">
            <h2 class="mb-4">Siap Memulai Perjalanan Pemulihan Anda?</h2>
            <p class="lead mb-4">Bergabunglah dengan ribuan pasien yang telah merasakan pemulihan optimal bersama FisioterapiKami</p>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('reservasi') }}" class="btn btn-light btn-lg">
                            <i class="bi bi-calendar-check me-2"></i>Reservasi Fisioterapi
                        </a>
                        <a href="https://wa.me/6281234567890" class="btn btn-outline-light btn-lg" target="_blank">
                            <i class="bi bi-whatsapp me-2"></i>Chat WhatsApp
                        </a>
                        <a href="{{ route('layanan') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-heart-pulse me-2"></i>Lihat Layanan Fisioterapi
                        </a>
                    </div>
                    <div class="mt-4">
                        <p class="mb-2"><i class="bi bi-clock me-2"></i><strong>Jam Operasional:</strong></p>
                        <p class="mb-1">Senin - Jumat: 08.00 - 20.00 WIB</p>
                        <p class="mb-1">Sabtu: 08.00 - 16.00 WIB</p>
                        <p class="mb-0">Minggu & Hari Libur: 08.00 - 12.00 WIB</p>
                        <p class="mt-2"><i class="bi bi-telephone me-2"></i><strong>Emergency Consultation:</strong> (0274) 123-456</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
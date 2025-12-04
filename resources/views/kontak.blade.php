@extends('layouts.main')

@section('title', 'Kontak')
@section('kontak-active', 'active')

@section('content')
    <div class="container">
        <div class="mb-5">
            <h1 class="text-center mb-1"><strong>Kontak</strong> Kami</h1>
            <p class="text-center text-muted">Hubungi Mend Wellness Clinic untuk konsultasi dan reservasi terapi</p>
        </div>
        
        <div class="row justify-content-center">
            <!-- Contact Information -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-telephone-fill fs-1 text-primary"></i>
                        </div>
                        <h5 class="card-title">Nomor Telepon</h5>
                        <p class="card-text">
                            <strong>Telepon:</strong><br>
                            <a href="tel:+62274123456" class="text-decoration-none">(0274) 123-456</a>
                        </p>
                        <p class="card-text">
                            <strong>WhatsApp:</strong><br>
                            <a href="https://wa.me/6281234567890" class="text-decoration-none" target="_blank">+62 812-3456-7890</a>
                        </p>
                        <small class="text-muted">Senin - Sabtu: 08.00 - 17.00 WIB</small>
                    </div>
                </div>
            </div>
            
            <!-- Address Information -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-geo-alt-fill fs-1 text-success"></i>
                        </div>
                        <h5 class="card-title">Alamat Pusat Fisioterapi</h5>
                        <p class="card-text">
                            <strong>Mend Wellness Clinic</strong><br>
                            Jl. Cempedak No. 317<br>
                            RT.09/RW.03, Tempel, Caturtunggal<br>
                            Kec. Depok, Kab. Sleman<br>
                            D.I. Yogyakarta 55281
                        </p>
                        <small class="text-muted">Lokasi strategis dengan akses mudah dan parkir luas</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Google Maps -->
        <div class="row justify-content-center mt-4">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-map me-2"></i>Lokasi Mend Wellness Clinic</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="ratio ratio-16x9">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.0123456789!2d110.3876543!3d-7.7654321!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a59c123456789%3A0xabcdef123456789!2sJl.%20Cempedak%20No.317%2C%20Tempel%2C%20Caturtunggal%2C%20Kec.%20Depok%2C%20Kabupaten%20Sleman%2C%20Daerah%20Istimewa%20Yogyakarta%2055281!5e0!3m2!1sid!2sid!4v1699123456789!5m2!1sid!2sid"
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                    <div class="card-footer text-muted">
                        <small><i class="bi bi-info-circle me-1"></i>Klik pada peta untuk membuka di Google Maps</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Additional Contact Methods -->
        <div class="row justify-content-center mt-4">
            <div class="col-lg-8">
                <div class="alert alert-info">
                    <h6 class="alert-heading"><i class="bi bi-clock me-2"></i>Jam Fisioterapi</h6>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Senin - Kamis:</strong> 08.00 - 17.00 WIB</p>
                            <p class="mb-1"><strong>Jumat:</strong> 07.30 - 17.00 WIB</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Sabtu:</strong> 08.00 - 15.00 WIB</p>
                            <p class="mb-0"><strong>Minggu:</strong> Tutup</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

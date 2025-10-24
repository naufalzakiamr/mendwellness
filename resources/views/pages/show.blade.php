@extends('layouts.main')

@section('title', $page->title)
@section('meta_description', $page->meta_description)

@section('content')
<div class="container">
    <!-- Hero Section -->
    @if($page->hero_image)
    <div class="row mb-5">
        <div class="col-12">
            <div class="hero-section position-relative">
                <img src="{{ asset($page->hero_image) }}" alt="{{ $page->title }}" 
                     class="img-fluid w-100 rounded" style="max-height: 400px; object-fit: cover;">
                <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-end" 
                     style="background: linear-gradient(transparent, rgba(0,0,0,0.7)); border-radius: 0.375rem;">
                    <div class="container">
                        <div class="text-white p-4">
                            <h1 class="display-4 fw-bold">{{ $page->title }}</h1>
                            @if($page->meta_description)
                                <p class="lead">{{ $page->meta_description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Header without hero image -->
    <div class="row mb-5">
        <div class="col-lg-10 offset-lg-1 text-center">
            <h1 class="display-5 fw-bold text-primary">{{ $page->title }}</h1>
            @if($page->meta_description)
                <p class="lead text-muted">{{ $page->meta_description }}</p>
            @endif
            <hr class="my-4">
        </div>
    </div>
    @endif

    <!-- Content Sections -->
    @if($page->content_sections && count($page->content_sections) > 0)
        <div class="row justify-content-center">
            <div class="col-lg-10">
                @foreach($page->content_sections as $index => $section)
                    @if(!empty($section['title']) || !empty($section['description']))
                    <div class="content-section mb-5 {{ $index % 2 == 0 ? 'row' : 'row flex-row-reverse' }}">
                        @if(!empty($section['image']))
                        <div class="col-lg-6 mb-4 mb-lg-0">
                            <img src="{{ asset($section['image']) }}" alt="{{ $section['title'] ?? 'Gambar konten' }}" 
                                 class="img-fluid rounded shadow">
                        </div>
                        @endif
                        
                        <div class="col-lg-{{ !empty($section['image']) ? '6' : '12' }}">
                            <div class="content-text h-100 d-flex flex-column justify-content-center {{ $index % 2 == 0 ? 'pe-lg-4' : 'ps-lg-4' }}">
                                @if(!empty($section['title']))
                                    <h2 class="h3 fw-bold text-primary mb-3">{{ $section['title'] }}</h2>
                                @endif
                                
                                @if(!empty($section['description']))
                                    <div class="text-muted lh-lg">
                                        {!! nl2br(e($section['description'])) !!}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @if($index < count($page->content_sections) - 1)
                        <hr class="my-5">
                    @endif
                    @endif
                @endforeach
            </div>
        </div>
    @else
        <!-- Fallback to regular content -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="page-content">
                    {!! $page->content !!}
                </div>
            </div>
        </div>
    @endif

    <!-- Footer -->
    <div class="row justify-content-center mt-5">
        <div class="col-lg-10">
            <footer class="pt-4 border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Terakhir diperbarui: {{ $page->updated_at->format('d F Y') }}
                    </small>
                    <a href="/" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>
            </footer>
        </div>
    </div>
</div>

<style>
.content-section {
    animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hero-section {
    overflow: hidden;
}

.hero-section img {
    transition: transform 0.3s ease;
}

.hero-section:hover img {
    transform: scale(1.02);
}

.page-content {
    font-size: 1.1rem;
    line-height: 1.7;
}

.page-content h1,
.page-content h2,
.page-content h3,
.page-content h4,
.page-content h5,
.page-content h6 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    color: #2c3e50;
}

.page-content h2 {
    border-bottom: 2px solid #4CAF50;
    padding-bottom: 0.5rem;
}

.page-content p {
    margin-bottom: 1.5rem;
    text-align: justify;
}

.page-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin: 1rem 0;
}

.content-text {
    font-size: 1.1rem;
    line-height: 1.7;
}
</style>
@endsection
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @section('title', 'Tukang Listrik Bandung - Layanan Instalasi & Perbaikan Listrik Profesional')
    @section('meta_description', 'Jasa tukang listrik profesional di Bandung dengan layanan instalasi, perbaikan, dan perawatan listrik rumah dan kantor. Bergaransi dan harga terjangkau. Layanan kami meliputi: ' . implode(', ', $services->pluck('name')->toArray()) . '.')
    @section('meta_keywords', 'tukang listrik bandung, jasa listrik bandung, instalasi listrik, perbaikan listrik, perawatan listrik, teknisi listrik bandung, jasa listrik murah bandung, ' . implode(', ', $services->pluck('name')->toArray()))
    @section('og_image', asset('assets/images/logo.png'))
    <link rel="canonical" href="{{ url()->current() }}" />
    <link rel="alternate" hreflang="id" href="{{ url()->current() }}" />
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Tukang Listrik Bandung - Jasa Instalasi & Perbaikan Listrik Profesional">
    <meta property="og:description" content="Jasa tukang listrik profesional di Bandung dengan layanan instalasi, perbaikan, dan perawatan listrik rumah dan kantor. Bergaransi dan harga terjangkau.">
    <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="Tukang Listrik Bandung - Jasa Instalasi & Perbaikan Listrik Profesional">
    <meta property="twitter:description" content="Jasa tukang listrik profesional di Bandung dengan layanan instalasi, perbaikan, dan perawatan listrik rumah dan kantor. Bergaransi dan harga terjangkau.">
    <meta property="twitter:image" content="{{ asset('assets/images/logo.png') }}">

    <title>Tukang Listrik Bandung - Jasa Instalasi & Perbaikan Listrik Profesional di Bandung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Service Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Service",
        "serviceType": "Jasa Listrik",
        "provider": {
            "@type": "LocalBusiness",
            "name": "Tukang Listrik Bandung"
        },
        "areaServed": {
            "@type": "City",
            "name": "Bandung"
        },
        "hasOfferCatalog": {
            "@type": "OfferCatalog",
            "name": "Layanan Listrik",
            "itemListElement": [
                @foreach($services as $service)
                {
                    "@type": "Offer",
                    "itemOffered": {
                        "@type": "Service",
                        "name": "{{ $service->name }}",
                        "description": "{{ $service->description }}"
                    }
                }@if(!$loop->last),@endif
                @endforeach
            ]
        }
    }
    </script>
    <style>
        .hero-section {
            background-color: #f8f9fa;
            padding: 100px 0;
        }
        .service-card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            height: 100%;
        }
        .service-card:hover {
            transform: translateY(-5px);
        }
        .btn-primary {
            background-color: #0063cc;
            border-color: #0063cc;
        }
        .btn-primary:hover {
            background-color: #0052a8;
            border-color: #0052a8;
        }
        .carousel-item img {
            height: 400px;
            object-fit: cover;
        }
        .carousel-item::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(to top, rgba(0,0,0,0.7), rgba(0,0,0,0));
            pointer-events: none;
        }
        .carousel-indicators {
            margin-bottom: 0.5rem;
        }
        .carousel-indicators [data-bs-target] {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.5);
            margin: 0 5px;
        }
        .carousel-indicators .active {
            background-color: #fff;
        }
        @media (max-width: 768px) {
            .carousel-indicators [data-bs-target] {
                width: 40px !important;
                height: 30px !important;
                margin: 0 2px !important;
            }
            .carousel-caption {
                padding: 5px;
                bottom: 10px;
            }
            .carousel-caption h5 {
                font-size: 1rem;
                margin-bottom: 0.25rem;
            }
            .carousel-caption p {
                font-size: 0.8rem;
                margin-bottom: 0;
            }
        }
        .carousel-caption {
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 5px;
            padding: 10px;
            bottom: 20px;
        }
        .carousel-loading {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(255, 255, 255, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1;
        }
        .spinner-border {
            width: 3rem;
            height: 3rem;
        }
        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: #0063cc;
        }
        .testimonial-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
        }
        .contact-section {
            background-color: #f8f9fa;
        }
        .navbar {
            padding: 15px 0;
        }
        .navbar-brand {
            font-weight: 700;
            color: #0063cc;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">Tukang Listrik Bandung</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#layanan">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimoni">Testimoni</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>
                </ul>
                <a href="#kontak" class="btn btn-primary ms-lg-3">Hubungi Kami</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">{{ $slider->name ?? "" }}</h1>
                    <p class="lead mb-4">{{ $slider->description ?? "" }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#kontak" class="btn btn-primary btn-lg">Pesan Sekarang</a>
                        <a href="#layanan" class="btn btn-outline-primary btn-lg">Lihat Layanan</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    @if($slider)
                        <img src="{{ url('file/sliders/' . $slider->image) }}" alt="Tukang Listrik Bandung" class="img-fluid rounded shadow">
                    @endif
                </div>
            </div>
            
            <!-- FAQ Schema for SEO -->
            <div class="mt-5">
                <div itemscope itemtype="https://schema.org/FAQPage" class="d-none">
                    <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <h4 itemprop="name">Apa saja layanan kelistrikan yang ditawarkan di Bandung?</h4>
                        <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <div itemprop="text">
                                <p>Kami menawarkan berbagai layanan kelistrikan di Bandung meliputi: {{ implode(', ', $services->pluck('name')->toArray()) }}. Semua layanan kami dilakukan oleh teknisi berpengalaman dan bergaransi.</p>
                            </div>
                        </div>
                    </div>
                    <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <h4 itemprop="name">Berapa biaya jasa tukang listrik di Bandung?</h4>
                        <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <div itemprop="text">
                                <p>Biaya jasa tukang listrik di Bandung bervariasi tergantung jenis layanan. Kami menawarkan harga yang kompetitif dan transparan. Silakan hubungi kami untuk mendapatkan penawaran harga sesuai kebutuhan Anda.</p>
                            </div>
                        </div>
                    </div>
                    <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <h4 itemprop="name">Apakah layanan tukang listrik di Bandung bergaransi?</h4>
                        <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <div itemprop="text">
                                <p>Ya, semua layanan kelistrikan yang kami berikan dilengkapi dengan garansi. Kami berkomitmen untuk memberikan layanan berkualitas dan kepuasan pelanggan adalah prioritas utama kami.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="layanan" class="py-5">
        <div class="container py-5">
            <!-- Breadcrumb Schema for SEO -->
            <nav aria-label="breadcrumb" class="d-none">
                <ol class="breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">
                    <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <a itemprop="item" href="{{ url('/') }}">
                            <span itemprop="name">Beranda</span>
                        </a>
                        <meta itemprop="position" content="1" />
                    </li>
                    <li class="breadcrumb-item active" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                        <span itemprop="name">Layanan Kami</span>
                        <meta itemprop="position" content="2" />
                    </li>
                </ol>
            </nav>
            <div class="row mb-5">
                <div class="col-lg-6">
                    <h2 class="section-title">Layanan Kami</h2>
                    <p>Kami menawarkan berbagai layanan kelistrikan untuk memenuhi kebutuhan rumah dan bisnis Anda di Bandung dan sekitarnya.</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach($services as $service)
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card p-4" itemscope itemtype="https://schema.org/Service">
                        <div class="card-body">
                            <div class="mb-4">
                                <i class="{{ $service->icon }} display-6 text-primary" aria-hidden="true"></i>
                            </div>
                            <h3 class="h4" itemprop="name">
                                <a href="{{ route('service.detail', $service->slug) }}" class="text-decoration-none text-dark" title="{{ $service->name }}">
                                    {{ $service->name }}
                                </a>
                            </h3>
                            <p itemprop="description">{{ Str::limit($service->description, 100) }}</p>
                            <a href="{{ route('service.detail', $service->slug) }}" class="btn btn-sm btn-outline-primary mt-2" title="Detail {{ $service->name }}">
                                Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                            <meta itemprop="serviceType" content="Jasa Listrik">
                            <div itemprop="provider" itemscope itemtype="https://schema.org/LocalBusiness">
                                <meta itemprop="name" content="Tukang Listrik Bandung">
                                <meta itemprop="areaServed" content="Bandung, Jawa Barat">
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="py-5 bg-light">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    @if($aboutUs && count($aboutUs->images) > 0)
                        <div id="aboutUsCarousel" class="carousel slide carousel-fade position-relative" data-bs-ride="carousel" data-bs-interval="5000">
                            <div id="carouselLoading" class="carousel-loading">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                            <div class="carousel-indicators">
                                @foreach($aboutUs->images as $key => $image)
                                    <button type="button" data-bs-target="#aboutUsCarousel" data-bs-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }} position-relative overflow-hidden" aria-current="{{ $key == 0 ? 'true' : 'false' }}" aria-label="Slide {{ $key + 1 }}" style="width: 60px; height: 40px; border-radius: 3px; margin: 0 3px;">
                                        <img src="{{ url('file/about-us/' . $image->image) }}" alt="Thumbnail {{ $key + 1 }}" class="position-absolute w-100 h-100" style="object-fit: cover; top: 0; left: 0;">
                                        <span class="position-absolute w-100 h-100 bg-dark" style="opacity: 0.4; top: 0; left: 0;"></span>
                                    </button>
                                @endforeach
                            </div>
                            <div class="carousel-inner rounded shadow">
                                @foreach($aboutUs->images as $key => $image)
                                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                        <img src="{{ url('file/about-us/' . $image->image) }}" alt="{{ $aboutUs->title ?? 'Tukang Listrik Bandung' }} - Jasa Instalasi dan Perbaikan Listrik Profesional di Bandung" class="d-block w-100" loading="{{ $key == 0 ? 'eager' : 'lazy' }}" onload="this.parentElement.classList.contains('active') && hideCarouselLoading()">
                                    </div>
                                @endforeach
                            </div>
                            @if(count($aboutUs->images) > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#aboutUsCarousel" data-bs-slide="prev" style="width: 50px;">
                                    <div style="background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 10px;">
                                        <span class="carousel-control-prev-icon" aria-hidden="true" style="width: 2rem; height: 2rem;"></span>
                                    </div>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#aboutUsCarousel" data-bs-slide="next" style="width: 50px;">
                                    <div style="background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 10px;">
                                        <span class="carousel-control-next-icon" aria-hidden="true" style="width: 2rem; height: 2rem;"></span>
                                    </div>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title">Tentang Kami</h2>
                    <p class="lead" style="text-align: justify;">{{ $aboutUs->description ?? "" }}</p>
                    {{-- <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Teknisi bersertifikat dan berpengalaman</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Garansi untuk setiap pekerjaan</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Harga transparan tanpa biaya tersembunyi</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Layanan cepat 24/7 untuk keadaan darurat</li>
                    </ul> --}}
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimoni" class="py-5">
        <div class="container py-5">
            <div class="row mb-5">
                <div class="col-lg-6 mx-auto text-center">
                    <h2 class="section-title mx-auto" style="width: fit-content;">Testimoni Pelanggan</h2>
                    <p>Apa kata pelanggan tentang layanan kami</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach($testimonies as $testimony)
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <p class="mb-4">"{{ $testimony->description }}"</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <img src="https://placehold.co/50x50/0063cc/white?text={{ getFirstChar($testimony->name) }}" alt="Avatar" class="rounded-circle">
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-0">{{ $testimony->name }}</h5>
                                <p class="text-muted mb-0">{{ $testimony->location }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="kontak" class="contact-section py-5">
        <div class="container py-5">
            <div class="row mb-5">
                <div class="col-lg-6 mx-auto text-center">
                    <h2 class="section-title mx-auto" style="width: fit-content;">Hubungi Kami</h2>
                    <p>Silakan hubungi kami langsung melalui WhatsApp untuk konsultasi dan penawaran harga</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 mx-auto text-center">
                    @if($setting)
                    <a href="https://wa.me/{{ $setting->phone }}?text=Halo%20saya%20mau%20konsultasi%20tentang%20layanan%20Tukang%20Listrik"
                        target="_blank"
                        class="btn btn-success btn-lg px-5 py-3">
                        <i class="bi bi-whatsapp me-2"></i> Chat via WhatsApp
                    </a>
                    @else
                    <a href="#"
                        target="_blank"
                        class="btn btn-success btn-lg px-5 py-3">
                        <i class="bi bi-whatsapp me-2"></i> Chat via WhatsApp
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    @if($setting)
                    <h3 class="h4 mb-4">{{ $setting->name }}</h3>
                    <p>{{ $setting->description }}</p>
                        <div class="d-flex gap-3 mt-4">
                            @if($setting->facebook)
                            <a href="{{ $setting->facebook }}" class="text-white"><i class="bi bi-facebook fs-5"></i></a>
                            @endif
                            @if($setting->instagram)
                            <a href="{{ $setting->instagram }}" class="text-white"><i class="bi bi-instagram fs-5"></i></a>
                            @endif
                            @if($setting->phone)
                            <a href="https://wa.me/{{ $setting->phone }}?text=Halo%20saya%20mau%20konsultasi%20tentang%20layanan%20Tukang%20Listrik"
                                target="_blank"
                                class="text-white">
                                <i class="bi bi-whatsapp fs-5"></i>
                            </a>
                            @endif
                            @if($setting->twitter)
                            <a href="{{ $setting->twitter }}" class="text-white"><i class="bi bi-twitter fs-5"></i></a>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h4 class="h5 mb-4">Tautan Cepat</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="#layanan" class="text-white text-decoration-none">Layanan</a></li>
                        <li class="mb-2"><a href="#tentang" class="text-white text-decoration-none">Tentang Kami</a></li>
                        <li class="mb-2"><a href="#testimoni" class="text-white text-decoration-none">Testimoni</a></li>
                        <li class="mb-2"><a href="#kontak" class="text-white text-decoration-none">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h4 class="h5 mb-4">Kontak</h4>
                    @if($setting)
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="bi bi-geo-alt-fill me-2"></i>
                            <span>{{ $setting->address }}</span>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-telephone-fill me-2"></i>
                            <span>{{ readablePhone($setting->phone) }}</span>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-envelope-fill me-2"></i>
                            <span>{{ $setting->email }}</span>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-clock-fill me-2"></i>
                            <span>{{ $setting->open_hours }}</span>
                        </li>
                    </ul>
                    @endif
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; 2025 Tukang Listrik Bandung. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Function to hide carousel loading spinner
        function hideCarouselLoading() {
            var loadingElement = document.getElementById('carouselLoading');
            if (loadingElement) {
                loadingElement.style.display = 'none';
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize carousel
            var aboutUsCarousel = document.getElementById('aboutUsCarousel');
            if (aboutUsCarousel) {
                var carousel = new bootstrap.Carousel(aboutUsCarousel, {
                    interval: 5000,
                    wrap: true
                });
                
                // Add touch swipe support for mobile devices
                var touchStartX = 0;
                var touchEndX = 0;
                
                aboutUsCarousel.addEventListener('touchstart', function(e) {
                    touchStartX = e.changedTouches[0].screenX;
                }, false);
                
                aboutUsCarousel.addEventListener('touchend', function(e) {
                    touchEndX = e.changedTouches[0].screenX;
                    handleSwipe();
                }, false);
                
                function handleSwipe() {
                    if (touchEndX < touchStartX - 50) {
                        // Swipe left - next slide
                        carousel.next();
                    }
                    if (touchEndX > touchStartX + 50) {
                        // Swipe right - previous slide
                        carousel.prev();
                    }
                }
                
                // Hide loading spinner after a timeout in case images are cached
                setTimeout(hideCarouselLoading, 1000);
                
                // Handle slide change events
                aboutUsCarousel.addEventListener('slid.bs.carousel', function() {
                    // Ensure active slide image is loaded
                    var activeSlide = aboutUsCarousel.querySelector('.carousel-item.active img');
                    if (activeSlide && activeSlide.complete) {
                        hideCarouselLoading();
                    }
                });
                
                // Add keyboard navigation for accessibility
                document.addEventListener('keydown', function(e) {
                    if (isElementInViewport(aboutUsCarousel)) {
                        if (e.key === 'ArrowLeft') {
                            carousel.prev();
                        } else if (e.key === 'ArrowRight') {
                            carousel.next();
                        }
                    }
                });
                
                // Helper function to check if element is in viewport
                function isElementInViewport(el) {
                    var rect = el.getBoundingClientRect();
                    return (
                        rect.top >= 0 &&
                        rect.left >= 0 &&
                        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
                        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
                    );
                }
            }
        });
    </script>
</body>
</html>
@extends('layouts.app')

@section('title', $service->name . ' - Tukang Listrik Bandung')
@section('meta_description', strip_tags($service->description))
@section('meta_keywords', 'tukang listrik bandung, ' . strtolower($service->name) . ', jasa listrik bandung, instalasi listrik, perbaikan listrik')
@section('og_image', asset('assets/images/logo.png'))

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:title" content="{{ $service->name }} - Tukang Listrik Bandung">
<meta property="og:description" content="{{ Str::limit($service->description, 160) }}">
<meta property="og:image" content="{{ asset('assets/images/logo.png') }}">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ url()->current() }}">
<meta property="twitter:title" content="{{ $service->name }} - Tukang Listrik Bandung">
<meta property="twitter:description" content="{{ Str::limit($service->description, 160) }}">
<meta property="twitter:image" content="{{ asset('assets/images/logo.png') }}">

<link rel="canonical" href="{{ url()->current() }}" />
<link rel="alternate" hreflang="id" href="{{ url()->current() }}" />

@section('content')
<!-- Service Detail Header -->
<section class="py-5 bg-primary text-white">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4">{{ $service->name }}</h1>
                <nav aria-label="breadcrumb" class="mt-3">
                    <ol class="breadcrumb justify-content-center bg-transparent" itemscope itemtype="https://schema.org/BreadcrumbList">
                        <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a itemprop="item" href="{{ route('index') }}" class="text-white">
                                <span itemprop="name">Beranda</span>
                            </a>
                            <meta itemprop="position" content="1" />
                        </li>
                        <li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <a itemprop="item" href="{{ url('/#layanan') }}" class="text-white">
                                <span itemprop="name">Layanan</span>
                            </a>
                            <meta itemprop="position" content="2" />
                        </li>
                        <li class="breadcrumb-item active text-white" aria-current="page" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                            <span itemprop="name">{{ $service->name }}</span>
                            <meta itemprop="position" content="3" />
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Service Detail Content -->
<section class="py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8" itemscope itemtype="https://schema.org/Service">
                <meta itemprop="serviceType" content="Jasa Listrik" />
                <div class="mb-5">
                    <div class="service-icon mb-4">
                        <i class="{{ $service->icon }} display-1 text-primary"></i>
                    </div>
                    <h2 class="h3 mb-4" itemprop="name">{{ $service->name }}</h2>
                    <div class="service-description" itemprop="description">
                        <p>{{ $service->description }}</p>
                    </div>
                </div>
                
                <div class="service-features mb-5">
                    <h3 class="h4 mb-4">Keunggulan Layanan</h3>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex">
                                <div class="me-3">
                                    <i class="fas fa-check-circle text-primary"></i>
                                </div>
                                <div>
                                    <h4 class="h6">Teknisi Berpengalaman</h4>
                                    <p class="small">Ditangani oleh teknisi profesional dengan pengalaman bertahun-tahun.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <div class="me-3">
                                    <i class="fas fa-check-circle text-primary"></i>
                                </div>
                                <div>
                                    <h4 class="h6">Bergaransi</h4>
                                    <p class="small">Semua pekerjaan kami dilengkapi dengan garansi untuk ketenangan Anda.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <div class="me-3">
                                    <i class="fas fa-check-circle text-primary"></i>
                                </div>
                                <div>
                                    <h4 class="h6">Harga Transparan</h4>
                                    <p class="small">Tidak ada biaya tersembunyi, kami memberikan penawaran harga di awal.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <div class="me-3">
                                    <i class="fas fa-check-circle text-primary"></i>
                                </div>
                                <div>
                                    <h4 class="h6">Respons Cepat</h4>
                                    <p class="small">Layanan tanggap darurat untuk kebutuhan mendesak Anda.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="service-cta mb-5">
                    <div class="card bg-light">
                        <div class="card-body p-4">
                            <h3 class="h4 mb-3">Butuh {{ $service->name }}?</h3>
                            <p>Hubungi kami sekarang untuk mendapatkan penawaran terbaik dan jadwalkan kunjungan teknisi.</p>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp ?? '6281234567890') }}?text=Halo,%20saya%20tertarik%20dengan%20layanan%20{{ urlencode($service->name) }}" class="btn btn-primary" target="_blank" rel="noopener">
                                <i class="fab fa-whatsapp me-2"></i> Hubungi via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- FAQ Section with Schema.org markup -->
                <div class="service-faq mb-5">
                    <h3 class="h4 mb-4">Pertanyaan Umum tentang {{ $service->name }}</h3>
                    <div class="accordion" id="faqAccordion" itemscope itemtype="https://schema.org/FAQPage">
                        <div class="accordion-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                            <h2 class="accordion-header" id="faqHeading1">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="false" aria-controls="faqCollapse1" itemprop="name">
                                    Berapa biaya untuk layanan {{ $service->name }}?
                                </button>
                            </h2>
                            <div id="faqCollapse1" class="accordion-collapse collapse" aria-labelledby="faqHeading1" data-bs-parent="#faqAccordion">
                                <div class="accordion-body" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">
                                        <p>Biaya untuk layanan {{ $service->name }} bervariasi tergantung pada kompleksitas pekerjaan, material yang digunakan, dan lokasi. Kami menawarkan konsultasi gratis dan penawaran harga transparan sebelum memulai pekerjaan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                            <h2 class="accordion-header" id="faqHeading2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2" itemprop="name">
                                    Berapa lama waktu yang dibutuhkan untuk menyelesaikan {{ $service->name }}?
                                </button>
                            </h2>
                            <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#faqAccordion">
                                <div class="accordion-body" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">
                                        <p>Waktu penyelesaian untuk {{ $service->name }} tergantung pada skala dan kompleksitas pekerjaan. Untuk pekerjaan sederhana, kami biasanya dapat menyelesaikannya dalam waktu beberapa jam. Untuk proyek yang lebih besar, mungkin memerlukan beberapa hari. Teknisi kami akan memberikan estimasi waktu yang akurat setelah melihat kondisi di lokasi.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                            <h2 class="accordion-header" id="faqHeading3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3" itemprop="name">
                                    Apakah layanan {{ $service->name }} bergaransi?
                                </button>
                            </h2>
                            <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#faqAccordion">
                                <div class="accordion-body" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                    <div itemprop="text">
                                        <p>Ya, semua layanan {{ $service->name }} yang kami berikan dilengkapi dengan garansi. Kami berkomitmen untuk memberikan layanan berkualitas dan kepuasan pelanggan adalah prioritas utama kami. Jika ada masalah setelah pekerjaan selesai, kami akan kembali untuk memperbaikinya tanpa biaya tambahan selama masa garansi.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Provider Information with Schema.org markup -->
                <div itemprop="provider" itemscope itemtype="https://schema.org/LocalBusiness">
                    <meta itemprop="name" content="Tukang Listrik Bandung" />
                    <meta itemprop="telephone" content="{{ $setting->whatsapp ?? '+6281234567890' }}" />
                    <meta itemprop="email" content="{{ $setting->email ?? 'info@tukanglistrikbandung.id' }}" />
                    <div itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
                        <meta itemprop="streetAddress" content="{{ $setting->address ?? 'Bandung' }}" />
                        <meta itemprop="addressLocality" content="Bandung" />
                        <meta itemprop="addressRegion" content="Jawa Barat" />
                        <meta itemprop="addressCountry" content="ID" />
                    </div>
                    <meta itemprop="priceRange" content="Rp" />
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 2rem;">
                    <!-- Contact Card -->
                    <div class="card mb-4 shadow-sm">
                        <div class="card-body p-4">
                            <h3 class="h5 mb-3">Hubungi Kami</h3>
                            <ul class="list-unstyled mb-4">
                                @if($setting->whatsapp)
                                <li class="mb-2">
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}" class="text-decoration-none d-flex align-items-center" target="_blank" rel="noopener">
                                        <i class="fab fa-whatsapp text-primary me-2"></i>
                                        <span>{{ $setting->whatsapp }}</span>
                                    </a>
                                </li>
                                @endif
                                @if($setting->phone)
                                <li class="mb-2">
                                    <a href="tel:{{ $setting->phone }}" class="text-decoration-none d-flex align-items-center">
                                        <i class="fas fa-phone-alt text-primary me-2"></i>
                                        <span>{{ $setting->phone }}</span>
                                    </a>
                                </li>
                                @endif
                                @if($setting->email)
                                <li class="mb-2">
                                    <a href="mailto:{{ $setting->email }}" class="text-decoration-none d-flex align-items-center">
                                        <i class="fas fa-envelope text-primary me-2"></i>
                                        <span>{{ $setting->email }}</span>
                                    </a>
                                </li>
                                @endif
                                @if($setting->address)
                                <li class="d-flex">
                                    <i class="fas fa-map-marker-alt text-primary me-2 mt-1"></i>
                                    <span>{{ $setting->address }}</span>
                                </li>
                                @endif
                            </ul>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp ?? '6281234567890') }}?text=Halo,%20saya%20tertarik%20dengan%20layanan%20{{ urlencode($service->name) }}" class="btn btn-primary w-100" target="_blank" rel="noopener">
                                <i class="fab fa-whatsapp me-2"></i> Chat Sekarang
                            </a>
                        </div>
                    </div>
                    
                    <!-- Related Services -->
                    @if($relatedServices->count() > 0)
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h3 class="h5 mb-3">Layanan Terkait</h3>
                            <ul class="list-unstyled">
                                @foreach($relatedServices as $relatedService)
                                <li class="mb-3">
                                    <a href="{{ route('service.detail', $relatedService->slug) }}" class="text-decoration-none d-flex align-items-center">
                                        <i class="{{ $relatedService->icon }} text-primary me-2"></i>
                                        <span>{{ $relatedService->name }}</span>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="mb-4">Butuh Bantuan untuk Masalah Listrik Lainnya?</h2>
                <p class="lead mb-4">Kami menyediakan berbagai layanan kelistrikan untuk rumah dan bisnis Anda di Bandung dan sekitarnya.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ url('/#layanan') }}" class="btn btn-outline-primary">Lihat Semua Layanan</a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp ?? '6281234567890') }}?text=Halo,%20saya%20ingin%20bertanya%20tentang%20layanan%20listrik" class="btn btn-primary" target="_blank" rel="noopener">
                        <i class="fab fa-whatsapp me-2"></i> Konsultasi Gratis
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- JSON-LD for Service -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "name": "{{ $service->name }}",
    "description": "{{ strip_tags($service->description) }}",
    "provider": {
        "@type": "LocalBusiness",
        "name": "Tukang Listrik Bandung",
        "telephone": "{{ $setting->whatsapp ?? '+6281234567890' }}",
        "email": "{{ $setting->email ?? 'info@tukanglistrikbandung.id' }}",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "{{ $setting->address ?? 'Bandung' }}",
            "addressLocality": "Bandung",
            "addressRegion": "Jawa Barat",
            "addressCountry": "ID"
        },
        "priceRange": "Rp",
        "image": "{{ asset('assets/images/logo.png') }}",
        "url": "{{ url('/') }}"
    },
    "areaServed": {
        "@type": "City",
        "name": "Bandung"
    },
    "serviceType": "Jasa Listrik",
    "offers": {
        "@type": "Offer",
        "priceCurrency": "IDR"
    }
}
</script>
@endsection
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tukang Listrik Bandung - Layanan Profesional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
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
                    <h1 class="display-4 fw-bold mb-4">Layanan Tukang Listrik Profesional di Bandung</h1>
                    <p class="lead mb-4">Kami menyediakan jasa perbaikan, pemasangan, dan perawatan instalasi listrik untuk rumah dan bisnis Anda dengan harga terjangkau dan garansi terjamin.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#kontak" class="btn btn-primary btn-lg">Pesan Sekarang</a>
                        <a href="#layanan" class="btn btn-outline-primary btn-lg">Lihat Layanan</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <img src="https://placehold.co/600x400/0063cc/white?text=Tukang+Listrik+Profesional" alt="Tukang Listrik Bandung" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="layanan" class="py-5">
        <div class="container py-5">
            <div class="row mb-5">
                <div class="col-lg-6">
                    <h2 class="section-title">Layanan Kami</h2>
                    <p>Kami menawarkan berbagai layanan kelistrikan untuk memenuhi kebutuhan rumah dan bisnis Anda di Bandung dan sekitarnya.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card p-4">
                        <div class="card-body">
                            <div class="mb-4">
                                <i class="bi bi-lightning-charge-fill display-6 text-primary"></i>
                            </div>
                            <h3 class="h4">Instalasi Listrik</h3>
                            <p>Pemasangan instalasi listrik baru untuk rumah, kantor, atau gedung dengan standar keamanan terbaik.</p>
                            <a href="#" class="btn btn-link p-0 text-decoration-none">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card p-4">
                        <div class="card-body">
                            <div class="mb-4">
                                <i class="bi bi-tools display-6 text-primary"></i>
                            </div>
                            <h3 class="h4">Perbaikan Listrik</h3>
                            <p>Perbaikan kerusakan listrik, troubleshooting, dan pemecahan masalah instalasi listrik dengan cepat.</p>
                            <a href="#" class="btn btn-link p-0 text-decoration-none">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card p-4">
                        <div class="card-body">
                            <div class="mb-4">
                                <i class="bi bi-house-gear-fill display-6 text-primary"></i>
                            </div>
                            <h3 class="h4">Pemasangan CCTV</h3>
                            <p>Jasa pemasangan sistem keamanan CCTV untuk rumah dan bisnis dengan kualitas terjamin.</p>
                            <a href="#" class="btn btn-link p-0 text-decoration-none">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card p-4">
                        <div class="card-body">
                            <div class="mb-4">
                                <i class="bi bi-lightbulb-fill display-6 text-primary"></i>
                            </div>
                            <h3 class="h4">Penerangan</h3>
                            <p>Desain dan pemasangan sistem pencahayaan untuk interior dan eksterior properti Anda.</p>
                            <a href="#" class="btn btn-link p-0 text-decoration-none">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card p-4">
                        <div class="card-body">
                            <div class="mb-4">
                                <i class="bi bi-hammer display-6 text-primary"></i>
                            </div>
                            <h3 class="h4">Perawatan Berkala</h3>
                            <p>Layanan perawatan rutin untuk memastikan sistem kelistrikan Anda selalu dalam kondisi terbaik.</p>
                            <a href="#" class="btn btn-link p-0 text-decoration-none">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card p-4">
                        <div class="card-body">
                            <div class="mb-4">
                                <i class="bi bi-lightning-charge display-6 text-primary"></i>
                            </div>
                            <h3 class="h4">Panel Listrik</h3>
                            <p>Perancangan, pemasangan, dan perbaikan panel listrik untuk kebutuhan industri dan rumah.</p>
                            <a href="#" class="btn btn-link p-0 text-decoration-none">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="py-5 bg-light">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <img src="https://placehold.co/600x400/0063cc/white?text=Tentang+Kami" alt="Tentang Tukang Listrik Bandung" class="img-fluid rounded shadow">
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title">Tentang Kami</h2>
                    <p class="lead">Tukang Listrik Bandung adalah penyedia jasa layanan kelistrikan profesional yang telah berpengalaman melayani pelanggan di Bandung dan sekitarnya sejak 2010.</p>
                    <p>Kami memiliki tim teknisi yang terampil, bersertifikat, dan selalu mengutamakan keselamatan dalam setiap pekerjaan. Dengan menggunakan peralatan modern dan material berkualitas, kami menjamin kepuasan pelanggan untuk setiap layanan yang kami berikan.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Teknisi bersertifikat dan berpengalaman</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Garansi untuk setiap pekerjaan</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Harga transparan tanpa biaya tersembunyi</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Layanan cepat 24/7 untuk keadaan darurat</li>
                    </ul>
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
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div class="d-flex mb-4">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="mb-4">"Sangat profesional dan cepat tanggap. Listrik rumah yang sering mati akhirnya teratasi berkat jasa mereka. Harganya juga sangat reasonable."</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <img src="https://placehold.co/50x50/0063cc/white?text=A" alt="Avatar" class="rounded-circle">
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-0">Ahmad S</h5>
                                <p class="text-muted mb-0">Bandung</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div class="d-flex mb-4">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="mb-4">"Pemasangan listrik untuk usaha kopi saya dilakukan dengan rapi dan tepat waktu. Tidak ada kendala sama sekali. Recommended banget!"</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <img src="https://placehold.co/50x50/0063cc/white?text=D" alt="Avatar" class="rounded-circle">
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-0">Dewi Lestari</h5>
                                <p class="text-muted mb-0">Cimahi</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div class="d-flex mb-4">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-half text-warning"></i>
                        </div>
                        <p class="mb-4">"Teknisinya ramah dan menjelaskan dengan detail masalah yang terjadi pada instalasi listrik rumah saya. Sekarang listrik lebih stabil."</p>
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <img src="https://placehold.co/50x50/0063cc/white?text=R" alt="Avatar" class="rounded-circle">
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-0">Rudi H</h5>
                                <p class="text-muted mb-0">Bandung Barat</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="kontak" class="contact-section py-5">
        <div class="container py-5">
            <div class="row mb-5">
                <div class="col-lg-6 mx-auto text-center">
                    <h2 class="section-title mx-auto" style="width: fit-content;">Hubungi Kami</h2>
                    <p>Silakan hubungi kami untuk konsultasi dan penawaran harga</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow border-0">
                        <div class="card-body p-5">
                            <form>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" id="name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Nomor Telepon</label>
                                        <input type="tel" class="form-control" id="phone" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="service" class="form-label">Jenis Layanan</label>
                                        <select class="form-select" id="service" required>
                                            <option value="" selected disabled>Pilih layanan...</option>
                                            <option value="instalasi">Instalasi Listrik</option>
                                            <option value="perbaikan">Perbaikan Listrik</option>
                                            <option value="cctv">Pemasangan CCTV</option>
                                            <option value="penerangan">Penerangan</option>
                                            <option value="perawatan">Perawatan Berkala</option>
                                            <option value="panel">Panel Listrik</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label for="message" class="form-label">Pesan</label>
                                        <textarea class="form-control" id="message" rows="5" required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary btn-lg">Kirim Pesan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h3 class="h4 mb-4">Tukang Listrik Bandung</h3>
                    <p>Layanan jasa tukang listrik profesional untuk wilayah Bandung dan sekitarnya. Melayani perbaikan, instalasi, dan perawatan sistem kelistrikan.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="text-white"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-whatsapp fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-twitter fs-5"></i></a>
                    </div>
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
                <div class="col-lg-3 col-md-4 mb-4 mb-md-0">
                    <h4 class="h5 mb-4">Layanan Kami</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Instalasi Listrik</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Perbaikan Listrik</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Pemasangan CCTV</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Sistem Penerangan</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Perawatan Berkala</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h4 class="h5 mb-4">Kontak</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="bi bi-geo-alt-fill me-2"></i>
                            <span>Jl. Sukajadi No. 123, Bandung</span>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-telephone-fill me-2"></i>
                            <span>+62 822 4567 8901</span>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-envelope-fill me-2"></i>
                            <span>info@tukanglistrikbandung.com</span>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-clock-fill me-2"></i>
                            <span>Buka 24/7</span>
                        </li>
                    </ul>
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
</body>
</html>
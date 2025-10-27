<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bintang Kreasi Multivision - Event Organizer Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --black-primary: #0a0a0a;
            --black-secondary: #1a1a1a;
            --black-tertiary: #2a2a2a;
            --gold-primary: #d4af37;
            --gold-secondary: #ffd700;
            --gold-accent: #f9d877;
            --gold-light: #fff9e6;
            --gradient-primary: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            --gradient-secondary: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
            --gradient-gold: linear-gradient(135deg, #d4af37 0%, #ffd700 50%, #f9d877 100%);
            --gradient-gold-vertical: linear-gradient(to bottom, #d4af37 0%, #ffd700 100%);
            --gradient-hero: linear-gradient(135deg, rgba(10, 10, 10, 0.85) 0%, rgba(26, 26, 26, 0.85) 100%);
            --shadow-light: 0 5px 15px rgba(0, 0, 0, 0.3);
            --shadow-medium: 0 10px 25px rgba(0, 0, 0, 0.4);
            --shadow-strong: 0 15px 35px rgba(0, 0, 0, 0.5);
            --shadow-gold: 0 5px 15px rgba(212, 175, 55, 0.3);
            --shadow-gold-strong: 0 8px 25px rgba(212, 175, 55, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* FIX: Struktur layout yang tepat */
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #e0e0e0;
            line-height: 1.6;
            overflow-x: hidden;
            background-color: var(--black-primary);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* FIX: Main content area yang flexible */
        .main-wrapper {
            flex: 1 0 auto;
            width: 100%;
        }

        /* FIX: Footer tetap di bawah */
        .footer-wrapper {
            flex-shrink: 0;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .navbar {
            background: rgba(10, 10, 10, 0.95);
            padding: 1rem 0;
            box-shadow: var(--shadow-medium);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }

        .navbar.scrolled {
            padding: 0.7rem 0;
            background: rgba(10, 10, 10, 0.98);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: white !important;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
        }

        .navbar-brand img {
            height: 90px;
            transition: all 0.3s ease;
        }

        @media (max-width: 768px) {
            .navbar-brand img {
                height: 75px;
            }
        }

        .nav-link {
            color: #e0e0e0 !important;
            font-weight: 500;
            margin: 0 10px;
            position: relative;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background: var(--gradient-gold);
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: var(--gold-primary) !important;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link.active {
            color: var(--gold-primary) !important;
        }

        .nav-link.active::after {
            width: 100%;
        }

        .hero-section {
            background: var(--gradient-hero), url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 200px 0 150px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23d4af37' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.3;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
            letter-spacing: -0.5px;
            background: var(--gradient-gold);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-subtitle {
            font-size: 1.5rem;
            font-weight: 400;
            margin-bottom: 40px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            color: #e0e0e0;
        }

        .section-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: white;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 80px;
            height: 4px;
            background: var(--gradient-gold);
            bottom: -15px;
            left: 0;
            border-radius: 2px;
        }

        .section-title.center::after {
            left: 50%;
            transform: translateX(-50%);
        }

        .service-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            transition: all 0.4s ease;
            height: 100%;
            border: none;
            background: var(--black-secondary);
            position: relative;
            border: 1px solid rgba(212, 175, 55, 0.1);
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient-gold);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-strong);
            border-color: rgba(212, 175, 55, 0.3);
        }

        .service-icon {
            font-size: 3.5rem;
            background: var(--gradient-gold);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 20px;
            display: inline-block;
        }

        .client-logo {
            height: 70px;
            margin: 15px;
            filter: grayscale(100%) brightness(0.8);
            transition: all 0.3s ease;
            opacity: 0.7;
        }

        .client-logo:hover {
            filter: grayscale(0%) brightness(1);
            opacity: 1;
            transform: scale(1.1);
        }

        .highlight-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            margin-bottom: 30px;
            border: none;
            transition: all 0.3s ease;
            background: var(--black-secondary);
            border: 1px solid rgba(212, 175, 55, 0.1);
        }

        .highlight-card:hover {
            box-shadow: var(--shadow-medium);
            border-color: rgba(212, 175, 55, 0.3);
        }

        .btn-primary-custom {
            background: var(--gradient-gold);
            border: none;
            padding: 14px 40px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-gold);
            letter-spacing: 0.5px;
            color: var(--black-primary);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient-gold-vertical);
            z-index: -1;
            transition: opacity 0.3s ease;
            opacity: 1;
        }

        .btn-primary-custom:hover::before {
            opacity: 0.9;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-gold-strong);
            color: var(--black-primary);
        }

        .btn-outline-custom {
            border: 2px solid var(--gold-primary);
            color: var(--gold-primary);
            background: transparent;
            padding: 12px 35px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn-outline-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0%;
            height: 100%;
            background: var(--gradient-gold);
            transition: all 0.3s ease;
            z-index: -1;
        }

        .btn-outline-custom:hover::before {
            width: 100%;
        }

        .btn-outline-custom:hover {
            color: var(--black-primary);
            transform: translateY(-3px);
            box-shadow: var(--shadow-gold);
            border-color: transparent;
        }

        /* Enhanced Logo Styling */
        .logo-enhanced {
            height: 80px;
            width: auto;
            display: block;
            transition: all 0.3s ease;
        }

        .logo-gold-frame {
            background: linear-gradient(135deg, var(--gold-primary), var(--gold-secondary));
            padding: 8px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
            position: relative;
            overflow: hidden;
            display: inline-block;
        }

        .logo-gold-frame::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s;
        }

        .logo-gold-frame:hover::before {
            transform: translateX(100%);
        }

        @media (min-width: 768px) {
            .logo-enhanced {
                height: 95px;
            }

            .logo-gold-frame {
                padding: 10px;
                border-radius: 15px;
            }
        }

        /* PERBAIKAN: Footer Logo berwarna (menghapus filter) */
        .footer-logo {
            height: 80px;
            margin-bottom: 15px;
            /* Menghapus filter untuk logo berwarna */
            transition: all 0.3s ease;
        }

        .footer-logo:hover {
            transform: scale(1.05);
        }

        footer {
            background: var(--gradient-primary);
            color: #e0e0e0;
            padding: 40px 0 20px;
            position: relative;
            border-top: 1px solid rgba(212, 175, 55, 0.2);
            width: 100%;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient-gold);
        }

        /* PERBAIKAN: Mengatur posisi kontak footer lebih ke atas */
        .footer-contact {
            margin-top: 0;
            padding-top: 0;
        }

        .footer-contact p {
            margin-bottom: 8px;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            color: #e0e0e0;
            margin-right: 10px;
            transition: all 0.3s ease;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        .social-icons a:hover {
            background: var(--gradient-gold);
            color: var(--black-primary);
            transform: translateY(-3px);
            box-shadow: var(--shadow-gold);
        }

        /* Animations */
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

        .fade-in-up {
            animation: fadeInUp 0.8s ease forwards;
        }

        .delay-1 {
            animation-delay: 0.2s;
        }

        .delay-2 {
            animation-delay: 0.4s;
        }

        .delay-3 {
            animation-delay: 0.6s;
        }

        /* Section Styles */
        .section-dark {
            background: var(--gradient-hero), url('{{ asset('image/ball.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 200px 0 150px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .section-2 {
            background: var(--gradient-hero), url('{{ asset('image/work.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 200px 0 150px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .section-3 {
            background: var(--gradient-primary);
            color: white;
            padding: 5rem 0;
        }

        .section-light {
            background-color: var(--black-secondary);
            padding: 5rem 0;
        }

        .section {
            padding: 5rem 0;
            min-height: 50vh;
        }

        .btn-contact {
            background: var(--gradient-gold);
            color: var(--black-primary);
            padding: 14px 40px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-gold);
        }

        .btn-contact:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-gold-strong);
            color: var(--black-primary);
        }

        /* FIX: Back to top button positioning */
        .back-to-top {
            position: fixed;
            bottom: 80px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--gradient-gold);
            color: var(--black-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: var(--shadow-gold-strong);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }

        /* Gold accent elements */
        .gold-accent {
            color: var(--gold-primary);
        }

        .gold-border {
            border: 2px solid var(--gold-primary);
        }

        .gold-bg {
            background-color: rgba(212, 175, 55, 0.1);
        }

        /* Additional Black Gold Elements */
        .gold-texture {
            position: relative;
        }

        .gold-texture::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23d4af37' fill-opacity='0.03' fill-rule='evenodd'%3E%3Ccircle cx='3' cy='3' r='3'/%3E%3Ccircle cx='13' cy='13' r='3'/%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        .card-gold {
            border: 1px solid rgba(212, 175, 55, 0.3);
            background: linear-gradient(145deg, #1a1a1a, #0f0f0f);
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.5), -5px -5px 15px rgba(40, 40, 40, 0.1);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.8rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .section-title {
                font-size: 2.2rem;
            }

            .section {
                padding: 3rem 0;
                min-height: 40vh;
            }

            .back-to-top {
                bottom: 70px;
                right: 20px;
            }
            
            .footer-logo {
                height: 60px;
            }
        }
    </style>
</head>

<body class="gold-texture">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <!-- Logo berwarna -->
                <img src="{{ asset('image/bkm.png') }}" alt="BINTANG KREASI MULTIVISION" class="logo-enhanced">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('why-us') }}">Why Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('featured') }}">Featured Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('blog.index') }}">Event Information</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- FIX: Main content wrapper -->
    <div class="main-wrapper">
        <main>
            @yield('content')
        </main>

        <!-- CTA Section -->
        <section class="section-3">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8">
                        <h2 class="mb-4 gold-accent">Siap Bekerjasama dengan Kami?</h2>
                        <p class="lead mb-4">Konsultasikan kebutuhan acara Anda dengan tim profesional kami</p>
                        <div class="d-flex justify-content-center flex-wrap gap-3">
                            <a href="https://wa.me/628118821453?text=Halo%20Bintang%20Kreasi%20Multivision,%20saya%20ingin%20konsultasi%20tentang%20acara"
                                class="btn btn-primary-custom" target="_blank">
                                <i class="fab fa-whatsapp me-2"></i>Hubungi WhatsApp
                            </a>
                            <a href="mailto: bintangkreasimultivision@gmail.com" class="btn btn-outline-custom">
                                <i class="fas fa-envelope me-2"></i>Email Kami
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- FIX: Footer wrapper -->
    <div class="footer-wrapper">
        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <!-- Logo dan kontak dikeatasin -->
                        <div class="footer-contact">
                            <!-- PERBAIKAN: Logo footer berwarna -->
                            <img src="{{ asset('image/bkm.png') }}" alt="BINTANG KREASI MULTIVISION" class="footer-logo">
                            <p><i class="fas fa-envelope me-2"></i> bintangkreasimultivision@gmail.com</p>
                            <p><i class="fas fa-phone me-2"></i> +62 811 882 1453</p>
                            <p><i class="fas fa-map-marker-alt me-2"></i>Grand Artzimar, Jl. Artzimar II No.24 Blok A
                                No. 3,
                                RT.01/RW.01, Tegal Gundil, Kec. Bogor Utara, Kota Bogor, Jawa Barat 16152</p>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <h4 class="mb-3">Tentang Kami</h4>
                        <p class="mb-4">
                            Bintang Kreasi Multivision adalah perusahaan event organizer terkemuka
                            yang berdedikasi untuk menciptakan pengalaman acara yang tak terlupakan.
                            Dengan tim profesional yang berpengalaman, kami siap mewujudkan visi
                            Anda menjadi kenyataan.
                        </p>
                    </div>
                    <div class="col-lg-4">
                        <h4 class="mb-3">Ikuti Kami</h4>
                        <p class="mb-3">Tetap terhubung dengan kami melalui media sosial:</p>
                        <div class="social-icons">
                            <a href="https://www.instagram.com/bintangkreasimultivision"><i
                                    class="fab fa-instagram"></i></a>
                            <a
                                href="https://www.linkedin.com/company/bintang-kreasi-multivision-creative-eo/?originalSubdomain=id"><i
                                    class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                <hr class="mt-4 mb-3" style="border-color: rgba(212, 175, 55, 0.2);">
                <div class="text-center">
                    <p>&copy; 2025 Bintang Kreasi Multivision. Semua Hak Dilindungi.</p>
                </div>
            </div>
        </footer>
    </div>

    <!-- Back to top button -->
    <a href="#" class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function () {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Back to top button
        const backToTopButton = document.querySelector('.back-to-top');

        window.addEventListener('scroll', function () {
            if (window.scrollY > 300) {
                backToTopButton.classList.add('active');
            } else {
                backToTopButton.classList.remove('active');
            }
        });

        backToTopButton.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Add animation to elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                }
            });
        }, observerOptions);

        // Observe elements that should animate on scroll
        document.addEventListener('DOMContentLoaded', function () {
            const elementsToAnimate = document.querySelectorAll('.service-card, .highlight-card, .section-title');
            elementsToAnimate.forEach(el => {
                observer.observe(el);
            });
        });
    </script>
</body>

</html>
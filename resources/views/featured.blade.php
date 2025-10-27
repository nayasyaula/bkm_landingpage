@extends('layouts.app')

@section('content')
    <!-- Hero Section dengan background gambar lokal dan tema hitam-emas -->
    <section class="hero-section" style="background: var(--gradient-hero), url('{{ asset('image/epson/epson8.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; padding: 150px 0 100px;">
        <div class="container">
            <div class="text-center">
                <h1 class="hero-title fade-in-up">ACARA UTAMA</h1>
                <p class="hero-subtitle fade-in-up delay-1">Portfolio Acara Terbaik yang Telah Kami Selenggarakan</p>
            </div>
        </div>
    </section>

    <!-- Featured Events Section -->
    <section class="section-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">FEATURED EVENTS</h2>
                <p class="lead" style="color: #e0e0e0;">Acara-acara unggulan yang menjadi bukti kualitas dan pengalaman kami
                </p>
            </div>

            <!-- Main Featured Events - EPSON & FIBERSTAR -->
            <div class="row g-4">
                <!-- EPSON Event -->
                <div class="col-lg-6">
                    <div class="service-card p-0 overflow-hidden card-gold h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80"
                                class="img-fluid w-100" alt="EPSON Event" style="height: 300px; object-fit: cover;">
                        </div>
                        <div class="p-4 p-lg-5">
                            <h3 class="mb-3 gold-accent text-center">EVENT EPSON</h3>
                            <p class="mb-4 text-light">Mendorong Penggunaan Produk TKDN Menuju Indonesia Emas 2045</p>

                            <div class="row mb-4">
                                <div class="col-12 col-sm-6 mb-3 mb-sm-0">
                                    <small class="gold-accent">📍 Lokasi</small>
                                    <p class="mb-2 text-light"><strong>IPB International Convention Center Bogor</strong>
                                    </p>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <small class="gold-accent">📅 Hari / Tanggal</small>
                                    <p class="mb-2 text-light"><strong>Kamis, 26 September 2024</strong></p>
                                </div>
                            </div>

                            <div class="mt-4 d-flex flex-column flex-sm-row gap-2">
                                <a href="{{ route('featured.event.detail', ['event' => 'epson']) }}"
                                    class="btn btn-primary-custom me-0 me-sm-2">
                                    <i class="fas fa-info-circle me-1"></i>Lihat Detail
                                </a>
                                <a href="{{ route('featured.event.gallery', ['event' => 'epson']) }}"
                                    class="btn btn-outline-custom">
                                    <i class="fas fa-images me-1"></i>Galeri
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FIBERSTAR Event -->
                <div class="col-lg-6">
                    <div class="service-card p-0 overflow-hidden card-gold h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80"
                                class="img-fluid w-100" alt="FIBERSTAR Event" style="height: 300px; object-fit: cover;">
                        </div>
                        <div class="p-4 p-lg-5">
                            <h3 class="mb-3 gold-accent text-center">EVENT FIBERSTAR</h3>
                            <p class="mb-4 text-light">Pemerataan Infrastruktur Digitalisasi Data Kesehatan Menuju Indonesia
                                Emas 2045</p>

                            <div class="row mb-4">
                                <div class="col-12 col-sm-6 mb-3 mb-sm-0">
                                    <small class="gold-accent">📍 Lokasi</small>
                                    <p class="mb-2 text-light"><strong>IPB International Convention Center Bogor</strong>
                                    </p>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <small class="gold-accent">📅 Hari / Tanggal</small>
                                    <p class="mb-2 text-light"><strong>Kamis, 28 November 2024</strong></p>
                                </div>
                            </div>
                            <div class="mt-4 d-flex flex-column flex-sm-row gap-2">
                                <a href="{{ route('featured.event.detail', ['event' => 'fiberstar']) }}"
                                    class="btn btn-primary-custom me-0 me-sm-2">
                                    <i class="fas fa-info-circle me-1"></i>Lihat Detail
                                </a>
                                <a href="{{ route('featured.event.gallery', ['event' => 'fiberstar']) }}" 
                                    class="btn btn-outline-custom">
                                    <i class="fas fa-images me-1"></i>Galeri
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Hero Section dengan tema hitam-emas */
        .hero-section {
            background: var(--gradient-hero), url('{{ asset('image/epson/epson8.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 200px 0 150px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .section-light {
            background-color: var(--black-secondary);
            padding: 5rem 0;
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

        .card-gold {
            border: 1px solid rgba(212, 175, 55, 0.3);
            background: linear-gradient(145deg, #1a1a1a, #0f0f0f);
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.5), -5px -5px 15px rgba(40, 40, 40, 0.1);
        }

        .gold-accent {
            color: var(--gold-primary);
        }

        .text-light {
            color: #e0e0e0 !important;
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
            text-decoration: none;
            display: inline-flex;
            align-items: center;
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
            text-decoration: none;
            display: inline-flex;
            align-items: center;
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

        /* Animations */
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }

        .delay-1 {
            animation-delay: 0.2s;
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

        @media (max-width: 768px) {
            .hero-section {
                padding: 150px 0 100px;
                background-attachment: scroll;
            }

            .hero-title {
                font-size: 2.8rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .section-title {
                font-size: 2.2rem;
            }

            .btn-primary-custom,
            .btn-outline-custom {
                width: 100%;
                justify-content: center;
                padding: 12px 20px;
            }
        }

        @media (max-width: 576px) {
            .hero-section {
                padding: 120px 0 80px;
            }

            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }
        }
    </style>
@endsection
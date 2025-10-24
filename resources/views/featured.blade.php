@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="section-dark" style="padding: 150px 0 100px;">
        <div class="container">
            <div class="text-center">
                <h1 class="hero-title fade-in-up">ACARA UTAMA</h1>
                <p class="hero-subtitle fade-in-up delay-1">Portfolio Acara Terbaik yang Telah Kami Selenggarakan</p>
            </div>
        </div>
    </section>

    <!-- Featured Events Section -->
    <section class="section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">FEATURED EVENTS</h2>
                <p class="lead" style="color: #e0e0e0;">Acara-acara unggulan yang menjadi bukti kualitas dan pengalaman kami</p>
            </div>

            <!-- Main Featured Event -->
            <div class="row mb-5">
                <div class="col-lg-12">
                    <div class="service-card p-0 overflow-hidden card-gold">
                        <div class="row g-0">
                            <div class="col-md-6 position-relative">
                                <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" 
                                     class="img-fluid h-100" alt="INDOSEC 2024" style="object-fit: cover; min-height: 400px;">
                                <div class="position-absolute top-0 start-0 bg-dark text-white px-3 py-2 m-3 rounded gold-border">
                                    <small class="gold-accent">FEATURED</small>
                                </div>
                                <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white p-3">
                                    <h4 class="mb-1 gold-accent">INDOSEC 2024</h4>
                                    <p class="mb-0 text-light">Indonesia Security Summit & Expo</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 p-lg-5 h-100 d-flex flex-column justify-content-center">
                                    <span class="badge gold-bg gold-border gold-accent mb-2 align-self-start">CONFEX</span>
                                    <h3 class="mb-3 gold-accent">INDOSEC 2024</h3>
                                    <p class="mb-4 text-light">Indonesia Security Summit & Expo di JCC Senayan - Acara keamanan siber terbesar di Indonesia yang menghadirkan para ahli dan praktisi keamanan digital.</p>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <small class="gold-accent">📍 Lokasi</small>
                                            <p class="mb-0 text-light"><strong>JCC Senayan, Jakarta</strong></p>
                                        </div>
                                        <div class="col-6">
                                            <small class="gold-accent">📅 Tanggal</small>
                                            <p class="mb-0 text-light"><strong>Mei 2024</strong></p>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <small class="gold-accent">👥 Peserta</small>
                                            <p class="mb-0 text-light"><strong>5,000+</strong></p>
                                        </div>
                                        <div class="col-6">
                                            <small class="gold-accent">🏢 Exhibitor</small>
                                            <p class="mb-0 text-light"><strong>150+</strong></p>
                                        </div>
                                    </div>
                                    <div class="mt-auto">
                                        <a href="#" class="btn btn-primary-custom me-2">Lihat Detail Acara</a>
                                        <a href="#" class="btn btn-outline-custom">
                                            <i class="fas fa-images me-1"></i>Galeri
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other Featured Events -->
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="service-card h-100 card-gold">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" 
                                 class="card-img-top" alt="DeepSeek Conference" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 bg-dark text-white px-2 py-1 m-2 rounded gold-border">
                                <small class="gold-accent">TECH</small>
                            </div>
                        </div>
                        <div class="card-body">
                            <span class="badge gold-bg gold-border gold-accent mb-2">CONFEX</span>
                            <h5 class="card-title gold-accent">DeepSeek | 深度求索</h5>
                            <p class="card-text text-light">Konferensi AI dan teknologi machine learning terdepan dengan pembicara internasional.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-light">Jakarta Convention Center</small>
                                <a href="#" class="btn btn-sm btn-outline-custom">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="service-card h-100 card-gold">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" 
                                 class="card-img-top" alt="Proteikan Deakin" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 bg-dark text-white px-2 py-1 m-2 rounded gold-border">
                                <small class="gold-accent">EDUCATION</small>
                            </div>
                        </div>
                        <div class="card-body">
                            <span class="badge gold-bg gold-border gold-accent mb-2">FESTIVAL</span>
                            <h5 class="card-title gold-accent">Proteikan Deakin World</h5>
                            <p class="card-text text-light">Festival edukasi dan inovasi dengan workshop dan exhibitor dari berbagai universitas ternama.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-light">ICE BSD City</small>
                                <a href="#" class="btn btn-sm btn-outline-custom">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="service-card h-100 card-gold">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" 
                                 class="card-img-top" alt="Company Profile" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 bg-dark text-white px-2 py-1 m-2 rounded gold-border">
                                <small class="gold-accent">CORPORATE</small>
                            </div>
                        </div>
                        <div class="card-body">
                            <span class="badge gold-bg gold-border gold-accent mb-2">INTERNAL</span>
                            <h5 class="card-title gold-accent">8034 Company Profile Launch</h5>
                            <p class="card-text text-light">Peluncuran company profile dan rebranding perusahaan dengan konsep futuristik.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-light">The Ritz Carlton</small>
                                <a href="#" class="btn btn-sm btn-outline-custom">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Event Categories Section -->
    <section class="section-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">KATEGORI ACARA</h2>
                <p class="lead" style="color: #e0e0e0;">Berbagai jenis acara yang telah kami handle dengan sukses</p>
            </div>

            <div class="row g-4">
                <!-- Travel Events -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card p-4 h-100 text-center card-gold">
                        <div class="service-icon mb-3">
                            <i class="fas fa-plane"></i>
                        </div>
                        <h4 class="mb-3 gold-accent">TRAVEL EVENTS</h4>
                        <div class="event-category-card bg-dark gold-border text-white p-3 rounded mb-3">
                            <h5 class="mb-1 gold-accent">ASM GOES TO BANYUWANGI</h5>
                            <small class="text-light">Company Retreat & Team Building</small>
                        </div>
                        <p class="mb-3 text-light">Acara perjalanan perusahaan yang menggabungkan kerja tim dengan pengalaman budaya lokal.</p>
                        <a href="#" class="btn btn-sm btn-outline-custom">Lihat Acara Travel</a>
                    </div>
                </div>

                <!-- Government Events -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card p-4 h-100 text-center card-gold">
                        <div class="service-icon mb-3">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <h4 class="mb-3 gold-accent">GOVERNMENT EVENTS</h4>
                        <div class="event-category-card bg-dark gold-border text-white p-3 rounded mb-3">
                            <h5 class="mb-1 gold-accent">LAUNCHING 1000 STARTUP</h5>
                            <small class="text-light">Government Program Launch</small>
                        </div>
                        <p class="mb-3 text-light">Program pemerintah untuk mendukung pertumbuhan startup lokal dengan dukungan penuh.</p>
                        <a href="#" class="btn btn-sm btn-outline-custom">Lihat Acara Government</a>
                    </div>
                </div>

                <!-- Award Events -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card p-4 h-100 text-center card-gold">
                        <div class="service-icon mb-3">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h4 class="mb-3 gold-accent">AWARD EVENTS</h4>
                        <div class="event-category-card bg-dark gold-border text-white p-3 rounded mb-3">
                            <h5 class="mb-1 gold-accent">DYNATECH AWARDS</h5>
                            <small class="text-light">Technology Excellence Awards</small>
                        </div>
                        <div class="event-category-card bg-dark gold-border text-white p-3 rounded mb-3">
                            <h5 class="mb-1 gold-accent">GREAT PLACE TO WORK</h5>
                            <small class="text-light">Employee Satisfaction Awards</small>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-custom">Lihat Acara Award</a>
                    </div>
                </div>

                <!-- Internal Events -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card p-4 h-100 text-center card-gold">
                        <div class="service-icon mb-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4 class="mb-3 gold-accent">INTERNAL EVENTS</h4>
                        <div class="event-category-card bg-dark gold-border text-white p-3 rounded mb-3">
                            <h5 class="mb-1 gold-accent">OCTOBER MADNESS</h5>
                            <small class="text-light">Internal Company Festival</small>
                        </div>
                        <div class="event-category-card bg-dark gold-border text-white p-3 rounded mb-3">
                            <h5 class="mb-1 gold-accent">DB OLYMPICS</h5>
                            <small class="text-light">Internal Sports Competition</small>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-custom">Lihat Acara Internal</a>
                    </div>
                </div>

                <!-- Conference & Expo -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card p-4 h-100 text-center card-gold">
                        <div class="service-icon mb-3">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h4 class="mb-3 gold-accent">CONFERENCE & EXPO</h4>
                        <div class="event-category-card bg-dark gold-border text-white p-3 rounded mb-3">
                            <h5 class="mb-1 gold-accent">INDONESIA RETAIL & E-COMMERCE</h5>
                            <small class="text-light">Retail Industry Conference</small>
                        </div>
                        <div class="event-category-card bg-dark gold-border text-white p-3 rounded mb-3">
                            <h5 class="mb-1 gold-accent">GET REAL WITH BRAZE</h5>
                            <small class="text-light">Marketing Technology Summit</small>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-custom">Lihat CONFEX</a>
                    </div>
                </div>

                <!-- Marketing Events -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card p-4 h-100 text-center card-gold">
                        <div class="service-icon mb-3">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h4 class="mb-3 gold-accent">MARKETING EVENTS</h4>
                        <div class="event-category-card bg-dark gold-border text-white p-3 rounded mb-3">
                            <h5 class="mb-1 gold-accent">ASTRA AUTO FEST</h5>
                            <small class="text-light">Automotive Marketing Festival</small>
                        </div>
                        <div class="event-category-card bg-dark gold-border text-white p-3 rounded mb-3">
                            <h5 class="mb-1 gold-accent">YOUNG LEADER FEST</h5>
                            <small class="text-light">Youth Leadership Marketing</small>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-custom">Lihat Acara Marketing</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional CONFEX Events -->
    <section class="section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">CONFERENCE & EXHIBITION</h2>
                <p class="lead" style="color: #e0e0e0;">Acara konferensi dan pameran profesional yang telah kami selenggarakan</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="service-card text-center h-100 card-gold">
                        <div class="card-body">
                            <span class="badge gold-bg gold-border gold-accent mb-3">CONFEX</span>
                            <h5 class="gold-accent">INDONESIA RETAIL & E-COMMERCE</h5>
                            <p class="mb-3 text-light">Konferensi retail dan e-commerce terbesar dengan 500+ peserta industri.</p>
                            <small class="gold-accent">📅 November 2024</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="service-card text-center h-100 card-gold">
                        <div class="card-body">
                            <span class="badge gold-bg gold-border gold-accent mb-3">CONFEX</span>
                            <h5 class="gold-accent">GET REAL WITH BRAZE</h5>
                            <p class="mb-3 text-light">Customer engagement platform summit dengan workshop interaktif.</p>
                            <small class="gold-accent">📅 September 2024</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="service-card text-center h-100 card-gold">
                        <div class="card-body">
                            <span class="badge gold-bg gold-border gold-accent mb-3">CONFEX</span>
                            <h5 class="gold-accent">NXT CX SUMMIT</h5>
                            <p class="mb-3 text-light">Next generation customer experience summit dengan case study terbaru.</p>
                            <small class="gold-accent">📅 Agustus 2024</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="service-card text-center h-100 card-gold">
                        <div class="card-body">
                            <span class="badge gold-bg gold-border gold-accent mb-3">CONFEX</span>
                            <h5 class="gold-accent">INDONESIA PRODUCT CONFERENCE</h5>
                            <p class="mb-3 text-light">Product management conference dengan pembicara dari unicorn Indonesia.</p>
                            <small class="gold-accent">📅 Juli 2024</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .event-category-card {
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        
        .event-category-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-gold);
        }
        
        .service-card .badge {
            font-size: 0.7rem;
            padding: 0.4rem 0.8rem;
        }
        
        .card-img-top {
            border-bottom: 3px solid var(--gold-primary);
        }
        
        .bg-purple {
            background: linear-gradient(135deg, #6f42c1 0%, #8e44ad 100%) !important;
        }
    </style>
@endsection 
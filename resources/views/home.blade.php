@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title fade-in-up">BINTANG KREASI MULTIVISION</h1>
            <p class="hero-subtitle fade-in-up delay-1">Event Organizer Profesional dengan Pengalaman Lebih dari Satu Dekade</p>
            <div class="fade-in-up delay-2">
                <a href="#about" class="btn btn-primary-custom me-3">Jelajahi Layanan Kami</a>
                <a href="{{ route('why-us') }}" class="btn btn-outline-custom">Mengapa Memilih Kami</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="section-title">Kami Adalah Event Organizer Bogor!</h2>
                    <p class="lead mb-4" style="color: #e0e0e0;">
                        Dengan Pengalaman Lebih dari Satu Dekade di Industri MICE,
                        kami sangat bersemangat dan siap membantu Anda mencapai tujuan
                        melalui <strong class="gold-accent">EVENT YANG LUAR BIASA</strong>
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle gold-accent me-2"></i>
                            <span class="text-light">Profesional & Berpengalaman</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle gold-accent me-2"></i>
                            <span class="text-light">Inovatif & Kreatif</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle gold-accent me-2"></i>
                            <span class="text-light">Solusi Lengkap</span>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <a href="{{ route('why-us') }}" class="btn btn-outline-custom">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80"
                            class="img-fluid rounded-3 shadow-lg" alt="Event Organizer">
                        {{-- <div class="position-absolute bottom-0 start-0 bg-dark p-3 m-3 rounded-2 gold-border">
                            <h5 class="mb-1 gold-accent">10+ Tahun</h5>
                            <p class="mb-0 text-light">Pengalaman</p>
                        </div>
                        <div class="position-absolute top-0 end-0 bg-dark p-3 m-3 rounded-2 gold-border">
                            <h5 class="mb-1 gold-accent">300+</h5>
                            <p class="mb-0 text-light">Projek Sukses</p>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section-light">
        <div class="container">
            <h2 class="section-title text-center">Layanan Kami</h2>
            <p class="text-center lead mb-5" style="color: #e0e0e0;">Solusi lengkap untuk semua kebutuhan acara Anda</p>

            <!-- Virtual Events -->
            <div class="row mb-5">
                <div class="col-lg-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <div class="service-icon text-center">
                            <i class="fas fa-desktop"></i>
                        </div>
                        <h3 class="text-center mb-4 gold-accent">VIRTUAL EVENTS</h3>
                        <p class="text-center mb-4 text-light">
                            Pandemi membatasi pertemuan tatap muka. Acara virtual menjadi solusi
                            untuk menjaga keterlibatan audiens. Lebih dari sekadar siaran acara,
                            kami menambahkan kreativitas dan menjaga interaksi untuk mempertahankan
                            kegembiraan dalam acara.
                        </p>
                        <div class="two-column-list">
                            <ul class="service-list">
                                <li>Live Streaming</li>
                                <li>Virtual Meeting</li>
                                <li>Online Concert</li>
                                <li>Virtual Platform Development</li>
                            </ul>
                            <ul class="service-list">
                                <li>Virtual Wedding Ceremony</li>
                                <li>Virtual Gathering</li>
                                <li>Virtual Funeral Ceremony</li>
                                <li>Virtual Presscon</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Internal Events -->
                <div class="col-lg-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <div class="service-icon text-center">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="text-center mb-4 gold-accent">INTERNAL EVENTS</h3>
                        <p class="text-center mb-4 text-light">
                            Acara dapat menjadi pendorong dalam membentuk tim super dengan
                            kinerja yang sangat baik dan pencapaian maksimal. Layanan ini
                            membantu Anda menyelenggarakan acara internal perusahaan.
                        </p>
                        <div class="two-column-list">
                            <ul class="service-list">
                                <li>Training & Workshop</li>
                                <li>Team Building</li>
                                <li>Gala Dinner</li>
                                <li>Kick Off Meeting</li>
                                <li>Annual Meeting</li>
                            </ul>
                            <ul class="service-list">
                                <li>Entertainment Night</li>
                                <li>Region Meeting</li>
                                <li>Family Gathering</li>
                                <li>Tour & Traveling</li>
                                <li>Employee Gathering</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Marketing Events -->
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <div class="service-icon text-center">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h3 class="text-center mb-4 gold-accent">MARKETING EVENTS</h3>
                        <p class="text-center mb-4 text-light">
                            Libatkan merek atau produk Anda ke pasar yang tersegmentasi dengan acara yang efektif.
                            Tetapkan target Anda, dan kami akan mencapainya bersama melalui acara marketing yang powerful.
                        </p>
                        <div class="two-column-list">
                            <ul class="service-list">
                                <li>Product Launching</li>
                                <li>Promotion Event</li>
                                <li>Exhibitions</li>
                                <li>Off-Air Events</li>
                            </ul>
                            <ul class="service-list">
                                <li>On-Air Events</li>
                                <li>Brand Activation</li>
                                <li>Conference</li>
                                <li>Market Penetration</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Event Support -->
                <div class="col-lg-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <div class="service-icon text-center">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h3 class="text-center mb-4 gold-accent">EVENT SUPPORT</h3>
                        <p class="text-center mb-4 text-light">
                            Ketika Anda hanya membutuhkan bantuan tertentu untuk mendukung produksi acara, kami bisa menjadi
                            partner yang menyediakan berbagai kebutuhan secara parsial.
                        </p>
                        <div class="two-column-list">
                            <ul class="service-list">
                                <li>Stage Production</li>
                                <li>Booth Production</li>
                                <li>Video Production</li>
                                <li>LED Production</li>
                            </ul>
                            <ul class="service-list">
                                <li>Lighting, Sound & Multimedia</li>
                                <li>Executive Liaison Officer</li>
                                <li>Usher & Model Management</li>
                                <li>Talent Management</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Clients Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title text-center">Klien Kami</h2>
            <p class="text-center lead mb-5" style="color: #e0e0e0;">
                Dipercaya oleh perusahaan ternama di berbagai industri
            </p>

            <div class="row justify-content-center align-items-center text-center">
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <img src="{{ asset('image/telkom.webp') }}" class="client-logo"
                        alt="Telkomsel">
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <img src="{{ asset('image/combiphar.png') }}" class="client-logo"
                        alt="Combiphar">
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <img src="{{ asset('image/kisel.png') }}" class="client-logo"
                        alt="Kisel Group">
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <img src="{{ asset('image/koni.jpeg') }}" class="client-logo"
                        alt="KONI">
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <img src="{{ asset('image/YLKI.jpg') }}" class="client-logo"
                        alt="Yayasan Lembaga Konsumen Indonesia">
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <img src="{{ asset('image/tda.png') }}" class="client-logo"
                        alt="TDA Enterpreneur">
                </div>
            </div>

            <div class="row justify-content-center align-items-center text-center">
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <img src="{{ asset('image/sttbt.png') }}" class="client-logo"
                        alt="Sttbt">
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <img src="{{ asset('image/CIMB_Niaga.svg') }}" class="client-logo"
                        alt="Cimb Niaga">
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <img src="{{ asset('image/Epson.png') }}" class="client-logo"
                        alt="Epson">
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <img src="{{ asset('image/fiberstar.jpg') }}" class="client-logo"
                        alt="Fiberstar">
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-placeholder bg-dark gold-border rounded d-flex align-items-center justify-content-center" style="height: 70px;">
                        <span class="gold-accent fw-bold">NextGen</span>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-placeholder bg-dark gold-border rounded d-flex align-items-center justify-content-center" style="height: 70px;">
                        <span class="gold-accent fw-bold">FutureTech</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Highlights -->
    <section class="section-light">
        <div class="container">
            <h2 class="section-title text-center">Sorotan Acara</h2>
            <p class="text-center lead mb-5" style="color: #e0e0e0;">Beberapa proyek terbaik yang telah kami kerjakan</p>

            <div class="row">
                <!-- Conference -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="highlight-card h-100 card-gold">
                        <div class="position-relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80"
                                class="card-img-top" alt="Conference" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 bg-dark text-white px-3 py-2 m-2 rounded gold-border">
                                <small class="gold-accent">Konsultan Acara</small>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title gold-accent">World Financial Innovation Series</h5>
                            <p class="card-text text-light">Konferensi internasional tentang inovasi keuangan dengan peserta dari 30+ negara</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-light">Konsultan Acara - Manajemen Acara - Produksi Acara</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Micro Financial Innovation Series -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="highlight-card h-100 card-gold">
                        <div class="position-relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80"
                                class="card-img-top" alt="Financial Innovation" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 bg-dark text-white px-3 py-2 m-2 rounded gold-border">
                                <small class="gold-accent">Produksi Acara</small>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title gold-accent">MICRO FINANCIAL INNOVATION SERIES – 2024</h5>
                            <p class="card-text text-light">Mempercepat Revolusi Keuangan Indonesia melalui inovasi mikro finansial</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-light">Konsultan Acara - Manajemen Acara - Produksi Acara</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Program Launching -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="highlight-card h-100 card-gold">
                        <div class="position-relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80"
                                class="card-img-top" alt="Program Launching" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 bg-dark text-white px-3 py-2 m-2 rounded gold-border">
                                <small class="gold-accent">Manajemen Acara</small>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title gold-accent">Peluncuran Program Nasional</h5>
                            <p class="card-text text-light">1000 Startup Menyalakan Bangsa - Program pemerintah untuk mendukung startup lokal</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-light">Konsultan Acara - Manajemen Acara - Produksi Acara</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('featured') }}" class="btn btn-primary-custom">Lihat Portfolio Lainnya</a>
            </div>
        </div>
    </section>
@endsection
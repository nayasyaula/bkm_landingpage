@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title fade-in-up">BINTANG KREASI MULTIVISION</h1>
            <p class="hero-subtitle fade-in-up delay-1">Event Organizer Profesional dengan Pengalaman Lebih dari Satu Dekade
            </p>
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

                    <!-- Visi Misi Section -->
                    <div class="visi-misi-section mb-4">
                        <!-- Visi -->
                        <div class="visi-misi-card mb-3">
                            <div class="d-flex align-items-start">
                                <div class="visi-misi-icon me-2">
                                    <i class="fas fa-bullseye gold-accent"></i>
                                </div>
                                <div>
                                    <h5 class="gold-accent mb-1">Visi Kami</h5>
                                    <p class="text-light mb-0 small-text" style="line-height: 1.5;">
                                        Memberikan pelayanan yang berfokus kepada kualitas, kenyamanan, dan kepuasan
                                        pelanggan
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Misi -->
                        <div class="visi-misi-card">
                            <div class="d-flex align-items-start">
                                <div class="visi-misi-icon me-2">
                                    <i class="fas fa-flag gold-accent"></i>
                                </div>
                                <div>
                                    <h5 class="gold-accent mb-2">Misi Kami</h5>
                                    <div class="misi-list">
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="fas fa-check-circle gold-accent me-2 small-icon"></i>
                                            <span class="text-light small-text">Meningkatkan kualitas produksi dan
                                                marketing</span>
                                        </div>
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="fas fa-check-circle gold-accent me-2 small-icon"></i>
                                            <span class="text-light small-text">Memberikan kenyamanan pada pelanggan</span>
                                        </div>
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="fas fa-check-circle gold-accent me-2 small-icon"></i>
                                            <span class="text-light small-text">Menjalin kerjasama yang saling menguntungkan
                                                ke berbagai pihak</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pelayanan Kami Section -->
    <section class="section-light">
        <div class="container">
            <h2 class="section-title text-center">Pelayanan Kami</h2>
            <p class="text-center lead mb-5" style="color: #e0e0e0;">
                Apapun bidang perusahaan Anda, kami akan memberikan ide dan konsep brilian dan fleksibel
            </p>

            <div class="row">
                <!-- Pameran -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <h4 class="text-center mb-3 gold-accent">Pameran</h4>
                        <p class="text-center text-light">
                            Mengadakan acara pameran yang dapat memuaskan mata merupakan tugas yang bisa Anda serahkan
                            kepada kami
                        </p>
                    </div>
                </div>

                <!-- Komunitas -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <h4 class="text-center mb-3 gold-accent">Komunitas</h4>
                        <p class="text-center text-light">
                            Acara komunitas sempurna untuk mempromosikan perubahan positif. dan akan ada peluang untuk
                            perbaikan di setiap komunitas
                        </p>
                    </div>
                </div>

                <!-- Virtual Events -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <h4 class="text-center mb-3 gold-accent">Virtual Events</h4>
                        <p class="text-center text-light">
                            Penonton online merupakan salah satu keuntungan dari menjalankan acara di era modern seperti ini
                        </p>
                    </div>
                </div>

                <!-- Acara Penghargaan -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <h4 class="text-center mb-3 gold-accent">Acara Penghargaan</h4>
                        <p class="text-center text-light">
                            Acara yang elegan serta suasana yang mewah merupakan hal yang tidak boleh dilewatkan dalam
                            menjalankan acara penghargaan
                        </p>
                    </div>
                </div>

                <!-- Peluncuran Produk -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <h4 class="text-center mb-3 gold-accent">Peluncuran Produk</h4>
                        <p class="text-center text-light">
                            Proporsi yang tepat antara informasi dan hiburan dalam acara peluncuran sangatlah penting untuk
                            kesuksesan acara peluncuran
                        </p>
                    </div>
                </div>

                <!-- Desain Logo -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <h4 class="text-center mb-3 gold-accent">Desain Logo</h4>
                        <p class="text-center text-light">
                            Membuat desain logo yang eye catching dapat menarik perhatian bagi target market yang sudah
                            ditetapkan
                        </p>
                    </div>
                </div>

                <!-- Website Development -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <h4 class="text-center mb-3 gold-accent">Website Development</h4>
                        <p class="text-center text-light">
                            Dengan adanya website dapat memudahkan calon pembeli untuk memilih produk yang diinginkan
                        </p>
                    </div>
                </div>

                <!-- Desain Produk -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <h4 class="text-center mb-3 gold-accent">Desain Produk</h4>
                        <p class="text-center text-light">
                            Mendesain produk dengan kemasan digital yang elegan dan mampu menarik perhatian dari para
                            konsumen
                        </p>
                    </div>
                </div>

                <!-- Desain 3D -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <h4 class="text-center mb-3 gold-accent">Desain 3D</h4>
                        <p class="text-center text-light">
                            Desain 3D melengkapi bantuan visual untuk acara yang akan dilaksanakan. Desain 3D juga bisa
                            membuat produk yang Anda miliki lebih menarik
                        </p>
                    </div>
                </div>

                <!-- Ilustrasi 2D -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <h4 class="text-center mb-3 gold-accent">Ilustrasi 2D</h4>
                        <p class="text-center text-light">
                            Ilustrasi 2D seperti vector atau ilustrasi maskot bisa digunakan sebagai aset pribadi maupun
                            untuk komersial
                        </p>
                    </div>
                </div>

                <!-- Video Production -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <h4 class="text-center mb-3 gold-accent">Video Production</h4>
                        <p class="text-center text-light">
                            Video dapat membantu menafsirkan kalimat yang tidak bisa ditulis. Peran video sangatlah penting
                            bagi produk yang Anda miliki
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <h4 class="text-center mb-3 gold-accent">Ide Konsep</h4>
                        <p class="text-center text-light">
                            Apapun bidang perusahaan Anda, kami akan memberikan ide dan konsep brilian dan fleksibel
                        </p>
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

            <div class="row justify-content-center align-items-center text-center clients-row">
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-container">
                        <img src="{{ asset('image/telkom.webp') }}" class="client-logo" alt="Telkomsel">
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-container">
                        <img src="{{ asset('image/combiphar.png') }}" class="client-logo" alt="Combiphar">
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-container">
                        <img src="{{ asset('image/kisel.png') }}" class="client-logo" alt="Kisel Group">
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-container">
                        <img src="{{ asset('image/koni.jpeg') }}" class="client-logo" alt="KONI">
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-container">
                        <img src="{{ asset('image/YLKI.jpg') }}" class="client-logo"
                            alt="Yayasan Lembaga Konsumen Indonesia">
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-container">
                        <img src="{{ asset('image/tda.png') }}" class="client-logo" alt="TDA Enterpreneur">
                    </div>
                </div>
            </div>

            <div class="row justify-content-center align-items-center text-center clients-row">
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-container">
                        <img src="{{ asset('image/sttbt.png') }}" class="client-logo" alt="Sttbt">
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-container">
                        <img src="{{ asset('image/CIMB_Niaga.svg') }}" class="client-logo" alt="Cimb Niaga">
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-container">
                        <img src="{{ asset('image/Epson.png') }}" class="client-logo" alt="Epson">
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-container">
                        <img src="{{ asset('image/fiberstar.jpg') }}" class="client-logo" alt="Fiberstar">
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-container placeholder">
                        <div class="client-logo-placeholder">
                            <span class="placeholder-text">NextGen</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-4">
                    <div class="client-logo-container placeholder">
                        <div class="client-logo-placeholder">
                            <span class="placeholder-text">FutureTech</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Styling untuk Visi Misi Section - DIKECILKAN */
        .visi-misi-section {
            background: rgba(26, 26, 26, 0.7);
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        .visi-misi-card {
            padding: 1rem;
            background: rgba(40, 40, 40, 0.5);
            border-radius: 8px;
            border-left: 3px solid var(--gold-primary);
        }

        .visi-misi-icon {
            font-size: 1.2rem;
            margin-top: 0.1rem;
        }

        .visi-misi-card h5 {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .small-text {
            font-size: 0.9rem;
        }

        .misi-list {
            padding-left: 0.3rem;
        }

        .small-icon {
            font-size: 0.8rem;
        }

        /* Styling untuk Pelayanan Kami */
        .service-card {
            transition: all 0.3s ease;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
        }

        .service-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .service-card h4 {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .service-card p {
            font-size: 0.95rem;
            line-height: 1.5;
        }

        /* HANYA STYLING UNTUK BAGIAN CLIENTS */
        .clients-row {
            margin-bottom: 2rem;
        }

        .client-logo-container {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(212, 175, 55, 0.4);
            border-radius: 12px;
            padding: 1.5rem;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .client-logo-container:hover {
            transform: translateY(-5px);
            border-color: rgba(212, 175, 55, 0.8);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.2);
            background: rgba(255, 255, 255, 0.25);
        }

        .client-logo {
            max-width: 100%;
            max-height: 60px;
            width: auto;
            height: auto;
            object-fit: contain;
            filter: grayscale(30%);
            opacity: 0.9;
            transition: all 0.3s ease;
        }

        .client-logo-container:hover .client-logo {
            filter: grayscale(0%);
            opacity: 1;
            transform: scale(1.1);
        }

        /* Placeholder styling */
        .client-logo-container.placeholder {
            background: rgba(40, 45, 60, 0.8);
            border: 2px dashed rgba(212, 175, 55, 0.6);
        }

        .client-logo-container.placeholder:hover {
            border: 2px dashed rgba(212, 175, 55, 0.9);
            background: rgba(40, 45, 60, 0.9);
        }

        .client-logo-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
        }

        .placeholder-text {
            color: #d4af37;
            font-weight: 700;
            font-size: 1.2rem;
            text-align: center;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .visi-misi-section {
                padding: 1.2rem;
            }

            .visi-misi-card {
                padding: 0.8rem;
            }

            .visi-misi-icon {
                font-size: 1.1rem;
            }

            .visi-misi-card h5 {
                font-size: 1rem;
            }

            .small-text {
                font-size: 0.85rem;
            }

            .service-icon {
                font-size: 2rem;
            }

            .service-card h4 {
                font-size: 1.1rem;
            }

            .client-logo-container {
                height: 100px;
                padding: 1rem;
                background: rgba(255, 255, 255, 0.2);
            }

            .client-logo {
                max-height: 50px;
                filter: grayscale(20%);
            }

            .placeholder-text {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 576px) {
            .visi-misi-section {
                padding: 1rem;
            }

            .service-icon {
                font-size: 1.8rem;
            }

            .service-card h4 {
                font-size: 1rem;
            }

            .service-card p {
                font-size: 0.9rem;
            }

            .client-logo-container {
                height: 80px;
                padding: 0.75rem;
            }

            .client-logo {
                max-height: 40px;
            }

            .placeholder-text {
                font-size: 1rem;
            }
        }
    </style>
@endsection
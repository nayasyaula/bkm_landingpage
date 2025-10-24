@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="section-2" style="padding: 150px 0 100px;">
        <div class="container">
            <div class="text-center">
                <h1 class="hero-title fade-in-up">MENGAPA MEMILIH KAMI?</h1>
                <p class="hero-subtitle fade-in-up delay-1">Lebih dari Sekadar Event Organizer - Kami adalah Partner untuk Kesuksesan Acara Anda</p>
                
                <div class="row justify-content-center mt-5">
                    <div class="col-lg-10">
                        <div class="service-card p-5 position-relative overflow-hidden">
                            <div class="floating" style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: var(--gradient-gold); opacity: 0.1; border-radius: 50%;"></div>
                            
                            <h2 class="section-title text-center mb-4" style="color: white;">Solusi Lengkap dalam Satu Tempat</h2>
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="service-list">
                                        <li><strong class="gold-accent">10+ Tahun Pengalaman</strong> di industri event organizer</li>
                                        <li><strong class="gold-accent">300+ Projek Sukses</strong> dengan berbagai klien ternama</li>
                                        <li><strong class="gold-accent">Tim Profesional</strong> yang berpengalaman dan bersertifikat</li>
                                        <li><strong class="gold-accent">Teknologi Terkini</strong> untuk acara hybrid dan virtual</li>
                                        <li><strong class="gold-accent">Jaringan Luas</strong> dengan vendor terpercaya</li>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="service-icon" style="font-size: 5rem;">
                                        <i class="fas fa-crown"></i>
                                    </div>
                                    <p class="mt-3 gold-accent fw-bold">Premium Service</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section class="section">
        <div class="container">
            <div class="text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <p class="lead" style="font-size: 1.4rem; line-height: 1.8; color: #e0e0e0;">
                            Lebih dari <strong class="gold-accent">satu dekade</strong> kami telah memproduksi <strong class="gold-accent">ratusan proyek sukses</strong> 
                            dalam acara internal, acara pemasaran, dan dukungan acara di seluruh Indonesia.
                            Setiap acara adalah cerita baru, setiap klien adalah partner jangka panjang.
                        </p>
                        
                        <div class="row mt-5">
                            <div class="col-md-3 col-6 mb-4">
                                <div class="text-center">
                                    <div class="highlight-percentage mb-3">
                                        <h3 class="mb-0">10+</h3>
                                    </div>
                                    <h5 class="gold-accent">Tahun Pengalaman</h5>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-4">
                                <div class="text-center">
                                    <div class="highlight-percentage mb-3">
                                        <h3 class="mb-0">300+</h3>
                                    </div>
                                    <h5 class="gold-accent">Projek Sukses</h5>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-4">
                                <div class="text-center">
                                    <div class="highlight-percentage mb-3">
                                        <h3 class="mb-0">50+</h3>
                                    </div>
                                    <h5 class="gold-accent">Klien Corporate</h5>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-4">
                                <div class="text-center">
                                    <div class="highlight-percentage mb-3">
                                        <h3 class="mb-0">98%</h3>
                                    </div>
                                    <h5 class="gold-accent">Tingkat Kepuasan</h5>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <a href="#" class="btn btn-primary-custom me-3">
                                <i class="fas fa-calendar-alt me-2"></i>JELAJAHI ACARA UTAMA
                            </a>
                            <a href="#" class="btn btn-outline-custom">
                                <i class="fas fa-play-circle me-2"></i>LIHAT DEMO VIDEO
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Expertise Section -->
    <section class="section-light">
        <div class="container">
            <div class="text-center">
                <h1 class="section-title">KEAHLIAN & SPESIALISASI KAMI</h1>
                <p class="lead mb-5" style="font-size: 1.3rem; color: #e0e0e0;">
                    Kami memahami kebutuhan unik Anda dan menyediakan <strong class="gold-accent">solusi kreatif yang berkualitas tinggi</strong>
                </p>
                
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="service-card p-4 text-center h-100 card-gold">
                            <div class="service-icon mb-3">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <h4 class="gold-accent">Kreativitas Tanpa Batas</h4>
                            <p class="text-light">Ide-ide inovatif yang membuat acara Anda berbeda dan memorable</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="service-card p-4 text-center h-100 card-gold">
                            <div class="service-icon mb-3">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <h4 class="gold-accent">Eksekusi Presisi</h4>
                            <p class="text-light">Perencanaan detail dan eksekusi sempurna untuk hasil terbaik</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="service-card p-4 text-center h-100 card-gold">
                            <div class="service-icon mb-3">
                                <i class="fas fa-users"></i>
                            </div>
                            <h4 class="gold-accent">Tim Profesional</h4>
                            <p class="text-light">Staff berpengalaman dengan sertifikasi industri event</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="service-card p-4 text-center h-100 card-gold">
                            <div class="service-icon mb-3">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h4 class="gold-accent">Kualitas Terjamin</h4>
                            <p class="text-light">Standar kualitas tinggi dengan garansi kepuasan klien</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="section">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="section-title">NILAI-NILAI KAMI</h1>
                <p class="lead" style="color: #e0e0e0;">Prinsip yang membedakan kami dalam setiap proyek</p>
            </div>
            
            <div class="row mb-5">
                <!-- PASSIONATE -->
                <div class="col-lg-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <div class="d-flex align-items-center mb-3">
                            <div class="service-icon me-3">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h1 class="value-title mb-0 gold-accent">BERGAIRAH</h1>
                        </div>
                        <p style="font-size: 1.1rem; line-height: 1.8; color: #e0e0e0;">
                            Ini bukan hanya bisnis bagi kami, ini adalah <strong class="gold-accent">gairah dan panggilan jiwa</strong>. 
                            Antusiasme kami dalam menciptakan pengalaman acara yang luar biasa 
                            adalah yang membedakan kami dari yang lain.
                        </p>
                        
                        <h2 class="value-subtitle gold-accent">PENGALAMAN CERDAS</h2>
                        <p style="font-size: 1.1rem; line-height: 1.8; color: #e0e0e0;">
                            Sebagai sebuah bisnis yang telah bertahan lebih dari satu dekade, 
                            kami berkomitmen untuk memberikan <strong class="gold-accent">layanan profesional yang bernilai tinggi</strong> 
                            dengan efisiensi biaya yang optimal untuk klien kami.
                        </p>
                    </div>
                </div>

                <!-- ENTHUSIASTIC -->
                <div class="col-lg-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <div class="d-flex align-items-center mb-3">
                            <div class="service-icon me-3">
                                <i class="fas fa-fire"></i>
                            </div>
                            <h1 class="value-title mb-0 gold-accent">ANTUSIAS</h1>
                        </div>
                        <p style="font-size: 1.1rem; line-height: 1.8; color: #e0e0e0;">
                            Di Bintang Kreasi Multivision, setiap acara memberi kami <strong class="gold-accent">adrenalin dan energi positif</strong> 
                            untuk menjadikannya 'GRAND' dan tak terlupakan. Semangat ini 
                            menular kepada seluruh tim dan peserta acara.
                        </p>
                        
                        <h2 class="value-subtitle gold-accent">LAYANAN EXCELLENT</h2>
                        <p style="font-size: 1.1rem; line-height: 1.8; color: #e0e0e0;">
                            Layanan pelanggan adalah <strong class="gold-accent">jantung bisnis kami</strong>. Kami selalu berusaha untuk 
                            menjaga jalur komunikasi yang jelas, transparan, dan responsif 
                            dengan setiap klien dari awal hingga pasca-acara.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- CREATIVE -->
                <div class="col-lg-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <div class="d-flex align-items-center mb-3">
                            <div class="service-icon me-3">
                                <i class="fas fa-palette"></i>
                            </div>
                            <h1 class="value-title mb-0 gold-accent">KREATIF & INOVATIF</h1>
                        </div>
                        <p style="font-size: 1.1rem; line-height: 1.8; color: #e0e0e0;">
                            Kami terus berinovasi dengan <strong class="gold-accent">konsep-konsep segar dan teknologi terkini</strong>. 
                            Dari virtual reality experience hingga interactive digital activation, 
                            kami menghadirkan wow factor dalam setiap acara.
                        </p>
                        
                        <div class="mt-4">
                            <h4 class="fw-bold gold-accent">Teknologi yang Kami Gunakan:</h4>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <span class="badge gold-bg gold-border p-2 gold-accent">Virtual Reality</span>
                                <span class="badge gold-bg gold-border p-2 gold-accent">Live Streaming</span>
                                <span class="badge gold-bg gold-border p-2 gold-accent">Interactive Apps</span>
                                <span class="badge gold-bg gold-border p-2 gold-accent">Augmented Reality</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DIVERSE NETWORKING -->
                <div class="col-lg-6 mb-4">
                    <div class="service-card p-4 h-100 card-gold">
                        <div class="d-flex align-items-center mb-3">
                            <div class="service-icon me-3">
                                <i class="fas fa-network-wired"></i>
                            </div>
                            <h1 class="value-title mb-0 gold-accent">JARINGAN YANG BERAGAM</h1>
                        </div>
                        <p style="font-size: 1.1rem; line-height: 1.8; color: #e0e0e0;">
                            Bintang Kreasi Multivision menjaga <strong class="gold-accent">jaringan strategis yang kuat</strong> dengan 
                            berbagai organisasi terkemuka, termasuk Kementerian Pariwisata Indonesia, 
                            Asosiasi Industri Acara, serta vendor dan talenta terbaik di industri.
                        </p>
                        
                        <div class="mt-4">
                            <h4 class="fw-bold gold-accent">Partner Strategis:</h4>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <span class="badge gold-bg gold-border p-2 gold-accent">Kemenparekraf</span>
                                <span class="badge gold-bg gold-border p-2 gold-accent">IEIA</span>
                                <span class="badge gold-bg gold-border p-2 gold-accent">APEI</span>
                                <span class="badge gold-bg gold-border p-2 gold-accent">Hotel Bintang 5</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="section-light">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="section-title">PROSES KERJA KAMI</h1>
                <p class="lead" style="color: #e0e0e0;">Metode terstruktur untuk memastikan kesuksesan acara Anda</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="highlight-percentage mb-3 mx-auto" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                            <h3 class="mb-0">1</h3>
                        </div>
                        <h4 class="gold-accent">Konsultasi</h4>
                        <p class="text-light">Memahami kebutuhan dan tujuan acara Anda secara mendalam</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="highlight-percentage mb-3 mx-auto" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                            <h3 class="mb-0">2</h3>
                        </div>
                        <h4 class="gold-accent">Perencanaan</h4>
                        <p class="text-light">Menyusun strategi dan konsep yang sesuai dengan visi Anda</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="highlight-percentage mb-3 mx-auto" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                            <h3 class="mb-0">3</h3>
                        </div>
                        <h4 class="gold-accent">Eksekusi</h4>
                        <p class="text-light">Implementasi dengan presisi dan perhatian terhadap detail</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="highlight-percentage mb-3 mx-auto" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                            <h3 class="mb-0">4</h3>
                        </div>
                        <h4 class="gold-accent">Evaluasi</h4>
                        <p class="text-light">Review hasil dan umpan balik untuk perbaikan berkelanjutan</p>
                    </div>
                </div>
            </div>

            <!-- Timeline Process -->
            <div class="mt-5 pt-5">
                <div class="position-relative">
                    <!-- Timeline Line -->
                    <div class="position-absolute top-50 start-0 end-0" style="height: 3px; background: var(--gradient-gold); transform: translateY(-50%); z-index: 1;"></div>
                    
                    <div class="row position-relative" style="z-index: 2;">
                        <div class="col-lg-3 col-md-6 text-center">
                            <div class="bg-dark p-3 rounded gold-border mx-auto" style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                                <h4 class="gold-accent mb-0">Discover</h4>
                            </div>
                            <p class="mt-3 gold-accent fw-bold">Phase 1</p>
                        </div>
                        <div class="col-lg-3 col-md-6 text-center">
                            <div class="bg-dark p-3 rounded gold-border mx-auto" style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                                <h4 class="gold-accent mb-0">Design</h4>
                            </div>
                            <p class="mt-3 gold-accent fw-bold">Phase 2</p>
                        </div>
                        <div class="col-lg-3 col-md-6 text-center">
                            <div class="bg-dark p-3 rounded gold-border mx-auto" style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                                <h4 class="gold-accent mb-0">Deliver</h4>
                            </div>
                            <p class="mt-3 gold-accent fw-bold">Phase 3</p>
                        </div>
                        <div class="col-lg-3 col-md-6 text-center">
                            <div class="bg-dark p-3 rounded gold-border mx-auto" style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                                <h4 class="gold-accent mb-0">Delight</h4>
                            </div>
                            <p class="mt-3 gold-accent fw-bold">Phase 4</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
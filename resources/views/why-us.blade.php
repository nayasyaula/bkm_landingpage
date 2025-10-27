@extends('layouts.app')

@section('content')
    <!-- Hero Section dengan background gambar lokal -->
    <section class="hero-section"
        style="background: var(--gradient-hero), url('{{ asset('image/epson/epson17.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed;">
        <div class="container">
            <h1 class="hero-title fade-in-up">MENGAPA MEMILIH KAMI</h1>
            <p class="hero-subtitle fade-in-up delay-1">
                Bintang Kreasi Multivision dapat memberikan solusi pada kebutuhan Event perusahaan serta desain produk Anda,
                dengan tim yang kompeten dan memiliki waktu bekerja secara full time kami akan memberikan pelayanan yang
                terbaik serta efisien.
                <br><br>
                Hadir di dunia bisnis dari tahun 2022 membuat kami sadar bahwa teknologi merupakan peranan yang sangatlah
                penting untuk membangun bisnis.
            </p>
        </div>
    </section>

    <!-- Reasons Section -->
    <section class="section">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-10 text-center">
                    <h2 class="section-title">Keunggulan Bintang Kreasi Multivision</h2>
                    <p class="lead" style="color: #e0e0e0;">
                        Dengan pengalaman lebih dari satu dekade di industri MICE, kami telah membuktikan komitmen
                        untuk memberikan yang terbaik dalam setiap acara yang kami tangani.
                    </p>
                </div>
            </div>

            <div class="row">
                <!-- Reason 1 -->
                <div class="col-lg-4 col-md-6 mb-5">
                    <div class="reason-card text-center p-4 h-100 card-gold">
                        <div class="reason-icon mb-4">
                            <i class="fas fa-award"></i>
                        </div>
                        <h4 class="gold-accent mb-3">Pengalaman Panjang</h4>
                        <p class="text-light">
                            Dengan pengalaman panjang di dunia event organizer, kami telah memiliki pemahaman mendalam dan kemampuan untuk menghadapi berbagai tantangan dalam setiap penyelenggaraan acara.
                        </p>
                    </div>
                </div>

                <!-- Reason 2 -->
                <div class="col-lg-4 col-md-6 mb-5">
                    <div class="reason-card text-center p-4 h-100 card-gold">
                        <div class="reason-icon mb-4">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4 class="gold-accent mb-3">Kreativitas Tanpa Batas</h4>
                        <p class="text-light">
                            Tim kreatif kami selalu menghadirkan ide-ide segar dan inovatif untuk membuat acara Anda
                            berbeda, berkesan, dan sesuai dengan identitas brand atau tujuan acara.
                        </p>
                    </div>
                </div>

                <!-- Reason 3 -->
                <div class="col-lg-4 col-md-6 mb-5">
                    <div class="reason-card text-center p-4 h-100 card-gold">
                        <div class="reason-icon mb-4">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h4 class="gold-accent mb-3">Solusi Lengkap Satu Pintu</h4>
                        <p class="text-light">
                            Dari perencanaan, produksi, hingga eksekusi - kami menyediakan semua yang Anda butuhkan
                            untuk acara yang sukses tanpa harus berurusan dengan banyak vendor.
                        </p>
                    </div>
                </div>

                <!-- Reason 4 -->
                <div class="col-lg-4 col-md-6 mb-5">
                    <div class="reason-card text-center p-4 h-100 card-gold">
                        <div class="reason-icon mb-4">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h4 class="gold-accent mb-3">Tim Profesional Berdedikasi</h4>
                        <p class="text-light">
                            Didukung oleh tim yang berpengalaman, terampil, dan berkomitmen untuk memberikan
                            yang terbaik dalam setiap detail acara yang kami tangani.
                        </p>
                    </div>
                </div>

                <!-- Reason 5 -->
                <div class="col-lg-4 col-md-6 mb-5">
                    <div class="reason-card text-center p-4 h-100 card-gold">
                        <div class="reason-icon mb-4">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4 class="gold-accent mb-3">Fleksibel dan Responsif</h4>
                        <p class="text-light">
                            Kami memahami bahwa setiap klien memiliki kebutuhan unik. Itulah mengapa kami
                            selalu fleksibel dan responsif terhadap masukan serta perubahan yang diperlukan.
                        </p>
                    </div>
                </div>

                <!-- Reason 6 -->
                <div class="col-lg-4 col-md-6 mb-5">
                    <div class="reason-card text-center p-4 h-100 card-gold">
                        <div class="reason-icon mb-4">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4 class="gold-accent mb-3">Terbukti dan Terpercaya</h4>
                        <p class="text-light">
                            Dengan portofolio lebih dari 300 proyek sukses dan klien dari berbagai industri,
                            kami telah membuktikan kualitas dan keandalan layanan kami.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nilai-Nilai Perusahaan Section (Opsi 1) -->
    <section class="section-light">
        <div class="container">
            <h2 class="section-title text-center">Nilai-Nilai Perusahaan</h2>
            <p class="text-center lead mb-5" style="color: #e0e0e0;">
                Prinsip yang menjadi fondasi dalam setiap layanan kami
            </p>

            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="value-card text-center p-4 h-100 card-gold">
                        <div class="value-icon mb-4">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4 class="gold-accent mb-3">Integritas</h4>
                        <p class="text-light">
                            Kami menjunjung tinggi kejujuran dan transparansi dalam setiap kerjasama.
                            Komitmen kami adalah memberikan yang terbaik sesuai dengan kesepakatan.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="value-card text-center p-4 h-100 card-gold">
                        <div class="value-icon mb-4">
                            <i class="fas fa-star"></i>
                        </div>
                        <h4 class="gold-accent mb-3">Kualitas Premium</h4>
                        <p class="text-light">
                            Tidak ada kompromi untuk kualitas. Setiap detail acara diperhatikan
                            dengan seksama untuk memastikan pengalaman terbaik bagi klien.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="value-card text-center p-4 h-100 card-gold">
                        <div class="value-icon mb-4">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4 class="gold-accent mb-3">Inovasi Berkelanjutan</h4>
                        <p class="text-light">
                            Kami terus berinovasi mengikuti perkembangan tren event terbaru
                            untuk memberikan konsep yang fresh dan relevan dengan zaman.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Komitmen Kami Section (Opsi 2) -->
    <section class="section">
        <div class="container">
            <h2 class="section-title text-center">Komitmen Kami</h2>
            <p class="text-center lead mb-5" style="color: #e0e0e0;">
                Janji yang kami tepati dalam setiap proyek
            </p>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="commitment-card p-4 h-100 card-gold">
                        <div class="d-flex align-items-start">
                            <div class="commitment-icon me-4">
                                <i class="fas fa-check-circle gold-accent"></i>
                            </div>
                            <div>
                                <h4 class="gold-accent mb-3">Kepuasan Klien Utama</h4>
                                <p class="text-light mb-0">
                                    Prioritas kami adalah memastikan klien merasa puas dan acara berjalan
                                    sesuai bahkan melebihi ekspektasi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="commitment-card p-4 h-100 card-gold">
                        <div class="d-flex align-items-start">
                            <div class="commitment-icon me-4">
                                <i class="fas fa-check-circle gold-accent"></i>
                            </div>
                            <div>
                                <h4 class="gold-accent mb-3">Perhatian pada Detail</h4>
                                <p class="text-light mb-0">
                                    Tidak ada detail yang terlalu kecil. Semua elemen acara diperhatikan
                                    dengan ketelitian tinggi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="commitment-card p-4 h-100 card-gold">
                        <div class="d-flex align-items-start">
                            <div class="commitment-icon me-4">
                                <i class="fas fa-check-circle gold-accent"></i>
                            </div>
                            <div>
                                <h4 class="gold-accent mb-3">Komunikasi Terbuka</h4>
                                <p class="text-light mb-0">
                                    Kami menjaga komunikasi yang transparan dan responsif selama
                                    proses persiapan hingga pelaksanaan acara.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="commitment-card p-4 h-100 card-gold">
                        <div class="d-flex align-items-start">
                            <div class="commitment-icon me-4">
                                <i class="fas fa-check-circle gold-accent"></i>
                            </div>
                            <div>
                                <h4 class="gold-accent mb-3">Solusi Kreatif</h4>
                                <p class="text-light mb-0">
                                    Menawarkan solusi inovatif untuk setiap tantangan dan memberikan
                                    nilai tambah dalam setiap acara.
                                </p>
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
            <h2 class="section-title text-center">Proses Kerja Kami</h2>
            <p class="text-center lead mb-5" style="color: #e0e0e0;">
                Langkah-langkah sistematis untuk memastikan kesuksesan acara Anda
            </p>

            <div class="process-steps">
                <div class="process-step">
                    <div class="step-number gold-accent">1</div>
                    <div class="step-content">
                        <h4 class="gold-accent mb-3">Konsultasi & Perencanaan</h4>
                        <p class="text-light">
                            Kami mendengarkan kebutuhan, tujuan, dan visi Anda untuk acara yang akan diselenggarakan.
                        </p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number gold-accent">2</div>
                    <div class="step-content">
                        <h4 class="gold-accent mb-3">Konsep & Proposal</h4>
                        <p class="text-light">
                            Menyusun konsep kreatif dan proposal detail termasuk anggaran dan timeline.
                        </p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number gold-accent">3</div>
                    <div class="step-content">
                        <h4 class="gold-accent mb-3">Persiapan & Koordinasi</h4>
                        <p class="text-light">
                            Melakukan semua persiapan teknis, koordinasi vendor, dan briefing tim.
                        </p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number gold-accent">4</div>
                    <div class="step-content">
                        <h4 class="gold-accent mb-3">Eksekusi Acara</h4>
                        <p class="text-light">
                            Menjalankan acara dengan pengawasan ketat untuk memastikan semua berjalan sesuai rencana.
                        </p>
                    </div>
                </div>

                <div class="process-step">
                    <div class="step-number gold-accent">5</div>
                    <div class="step-content">
                        <h4 class="gold-accent mb-3">Evaluasi & Tindak Lanjut</h4>
                        <p class="text-light">
                            Melakukan evaluasi pasca acara dan tindak lanjut untuk perbaikan di masa depan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Hero Subtitle Styling untuk teks yang lebih panjang */
        .hero-subtitle {
            font-size: 1.2rem;
            font-weight: 400;
            line-height: 1.7;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-section {
            background: var(--gradient-hero), url('{{ asset('image/epson/epson17.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        /* Reason Cards Styling */
        .reason-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 12px;
        }

        .reason-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(212, 175, 55, 0.2);
        }

        .reason-icon {
            font-size: 3rem;
            color: #d4af37;
        }

        /* Value Cards Styling */
        .value-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 12px;
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.15);
        }

        .value-icon {
            font-size: 2.5rem;
            color: #d4af37;
        }

        /* Commitment Cards Styling */
        .commitment-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 12px;
        }

        .commitment-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.1);
        }

        .commitment-icon {
            font-size: 1.8rem;
            margin-top: 0.2rem;
        }

        /* Process Steps Styling */
        .process-steps {
            max-width: 800px;
            margin: 0 auto;
        }

        .process-step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 3rem;
            position: relative;
        }

        .process-step:not(:last-child):after {
            content: '';
            position: absolute;
            left: 25px;
            top: 60px;
            bottom: -3rem;
            width: 2px;
            background: linear-gradient(to bottom, #d4af37, transparent);
        }

        .step-number {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            background: rgba(212, 175, 55, 0.1);
            border: 2px solid #d4af37;
            margin-right: 2rem;
            flex-shrink: 0;
        }

        .step-content {
            flex: 1;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .hero-subtitle {
                font-size: 1.1rem;
                padding: 0 1rem;
            }

            .process-step {
                flex-direction: column;
                text-align: center;
                margin-bottom: 2rem;
            }

            .process-step:not(:last-child):after {
                display: none;
            }

            .step-number {
                margin-right: 0;
                margin-bottom: 1rem;
            }

            .reason-icon {
                font-size: 2.5rem;
            }

            .value-icon {
                font-size: 2rem;
            }

            .commitment-icon {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .hero-subtitle {
                font-size: 1rem;
                line-height: 1.6;
            }
        }
    </style>
@endsection
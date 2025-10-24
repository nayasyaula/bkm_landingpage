@extends('layouts.app')

@section('content')
    <!-- Blog Posts Section -->
    <section class="section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">BLOG & ARTIKEL</h2>
                <p class="lead" style="color: #e0e0e0;">Inspirasi dan wawasan terbaru dari tim Bintang Kreasi Multivision
                </p>
            </div>

            <!-- Categories Filter -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="service-card p-4 card-gold">
                        <div class="text-center">
                            <h4 class="gold-accent mb-4">KATEGORI POST</h4>
                            <div class="d-flex flex-wrap justify-content-center gap-3">
                                <button class="btn btn-primary-custom btn-sm active">All Posts</button>
                                <button class="btn btn-outline-custom btn-sm">Event Organizer</button>
                                <button class="btn btn-outline-custom btn-sm">Work Life Balance</button>
                                <button class="btn btn-outline-custom btn-sm">Work Culture</button>
                                <button class="btn btn-outline-custom btn-sm">Business</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Blog Posts Grid -->
            <div class="row g-4">
                <!-- Post 1: Festival Jakarta -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card h-100 card-gold">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1518638150340-f706e86654de?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80"
                                class="card-img-top" alt="Festival Jakarta" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 bg-dark text-white px-2 py-1 m-2 rounded gold-border">
                                <small class="gold-accent">Event Organizer</small>
                            </div>
                        </div>
                        <div class="card-body">
                            <span class="badge gold-bg gold-border gold-accent mb-2">CULTURE</span>
                            <h5 class="card-title gold-accent">Festival Jakarta: Pesona Budaya, Musik, dan Kreativitas Tanpa
                                Batas</h5>
                            <p class="card-text text-light mb-3">
                                Ketika kita mendengar kata Jakarta, banyak hal yang terlintas dalam pikiran. Kota
                                metropolitan yang tak pernah tidur, pusat bisnis dan...
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-light">
                                    <small><i class="fas fa-eye me-1 gold-accent"></i> 0 views</small>
                                    <small class="ms-3"><i class="fas fa-comment me-1 gold-accent"></i> 0 comments</small>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-custom">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Post 2: Bundaran HI -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card h-100 card-gold">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1558002037-f4d0cd175bc4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80"
                                class="card-img-top" alt="Bundaran HI" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 bg-dark text-white px-2 py-1 m-2 rounded gold-border">
                                <small class="gold-accent">Work Culture</small>
                            </div>
                        </div>
                        <div class="card-body">
                            <span class="badge gold-bg gold-border gold-accent mb-2">JAKARTA</span>
                            <h5 class="card-title gold-accent">Bundaran HI dari Atas: Ikon Jakarta yang Tak Pernah Tidur
                            </h5>
                            <p class="card-text text-light mb-3">
                                Kalau kita bicara tentang Jakarta, sulit rasanya melewati Bundaran Hotel Indonesia atau yang
                                lebih dikenal dengan Bundaran HI. Ikon...
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-light">
                                    <small><i class="fas fa-eye me-1 gold-accent"></i> 0 views</small>
                                    <small class="ms-3"><i class="fas fa-comment me-1 gold-accent"></i> 0 comments</small>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-custom">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Post 3: Video Hook Lucu -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card h-100 card-gold">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80"
                                class="card-img-top" alt="Video Hook" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 bg-dark text-white px-2 py-1 m-2 rounded gold-border">
                                <small class="gold-accent">Business</small>
                            </div>
                        </div>
                        <div class="card-body">
                            <span class="badge gold-bg gold-border gold-accent mb-2">CONTENT</span>
                            <h5 class="card-title gold-accent">Video Hook Lucu: Rahasia Bikin Audiens Betah di Konten Anda
                            </h5>
                            <p class="card-text text-light mb-3">
                                Pernahkah Anda scroll media sosial, lalu berhenti karena tertarik dengan video yang memiliki
                                hook yang lucu dan menarik? Itulah...
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-light">
                                    <small><i class="fas fa-eye me-1 gold-accent"></i> 4 views</small>
                                    <small class="ms-3"><i class="fas fa-comment me-1 gold-accent"></i> 0 comments</small>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-custom">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured Post -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="service-card p-0 overflow-hidden card-gold">
                        <div class="row g-0">
                            <div class="col-md-6 position-relative">
                                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80"
                                    class="img-fluid h-100" alt="Featured Post"
                                    style="object-fit: cover; min-height: 300px;">
                                <div
                                    class="position-absolute top-0 start-0 bg-dark text-white px-3 py-2 m-3 rounded gold-border">
                                    <small class="gold-accent">FEATURED</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 p-lg-5 h-100 d-flex flex-column justify-content-center">
                                    <span class="badge gold-bg gold-border gold-accent mb-2">WORK LIFE BALANCE</span>
                                    <h3 class="mb-3 gold-accent">Seni Menyeimbangkan Karir dan Hidup Pribadi di Industri
                                        Event</h3>
                                    <p class="mb-4 text-light">
                                        Dunia event organizer dikenal dengan jam kerja yang tidak menentu dan tekanan
                                        deadline yang tinggi. Namun, di Bintang Kreasi Multivision, kami telah mengembangkan
                                        sistem yang memungkinkan tim kami menikmati work life balance yang optimal sambil
                                        tetap memberikan hasil terbaik untuk klien.
                                    </p>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <small class="gold-accent">📖 Waktu Baca</small>
                                            <p class="mb-0 text-light"><strong>5 min read</strong></p>
                                        </div>
                                        <div class="col-6">
                                            <small class="gold-accent">📅 Dipublikasi</small>
                                            <p class="mb-0 text-light"><strong>15 Des 2024</strong></p>
                                        </div>
                                    </div>
                                    <div class="mt-auto">
                                        <a href="#" class="btn btn-primary-custom me-2">Baca Artikel</a>
                                        <a href="#" class="btn btn-outline-custom">
                                            <i class="fas fa-share-alt me-1"></i>Bagikan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .blog-category-btn {
            transition: all 0.3s ease;
        }

        .blog-category-btn:hover {
            transform: translateY(-2px);
        }

        .card-img-top {
            border-bottom: 3px solid var(--gold-primary);
            transition: transform 0.3s ease;
        }

        .service-card:hover .card-img-top {
            transform: scale(1.05);
        }

        .input-group .form-control:focus {
            background-color: var(--black-secondary);
            border-color: var(--gold-primary);
            color: white;
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }
    </style>

    <script>
        // Category filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const categoryButtons = document.querySelectorAll('.btn-outline-custom, .btn-primary-custom');

            categoryButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    categoryButtons.forEach(btn => {
                        btn.classList.remove('active');
                        btn.classList.remove('btn-primary-custom');
                        btn.classList.add('btn-outline-custom');
                    });

                    // Add active class to clicked button
                    this.classList.add('active');
                    this.classList.remove('btn-outline-custom');
                    this.classList.add('btn-primary-custom');

                    // Here you would typically filter the blog posts
                    // For now, we'll just show a simple alert
                    const category = this.textContent.trim();
                    console.log(`Filtering by category: ${category}`);
                });
            });
        });
    </script>
@endsection

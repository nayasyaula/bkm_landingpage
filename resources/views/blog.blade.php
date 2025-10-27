@extends('layouts.app')

@section('content')
    <!-- Blog Posts Section -->
    <section class="section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title center">BLOG & ARTIKEL</h2>
                <p class="lead" style="color: #e0e0e0;">Inspirasi dan wawasan terbaru dari tim Bintang Kreasi Multivision</p>
            </div>

            <!-- Blog Posts Grid -->
            <div class="row g-4">
                @foreach($posts as $post)
                <div class="col-lg-4 col-md-6">
                    <div class="service-card h-100">
                        <div class="position-relative">
                            <img src="{{ $post['image'] }}"
                                class="card-img-top" alt="{{ $post['title'] }}" style="height: 220px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 bg-dark text-white px-2 py-1 m-2 rounded gold-border">
                                <small class="gold-accent">{{ $post['category'] }}</small>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title gold-accent">{{ $post['title'] }}</h5>
                            <p class="card-text text-light mb-3">
                                {{ $post['excerpt'] }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('blog.detail', ['slug' => $post['slug']]) }}" class="btn btn-sm btn-outline-custom">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        /* PERBAIKAN CARD BLOG */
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
            padding: 0; /* Reset padding untuk struktur yang konsisten */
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

        .card-img-top {
            border-bottom: 3px solid var(--gold-primary);
            transition: transform 0.3s ease;
            height: 220px;
            object-fit: cover;
            width: 100%;
        }

        .service-card:hover .card-img-top {
            transform: scale(1.05);
        }

        .card-body {
            padding: 1.5rem; /* Menambah padding untuk ruang yang lebih lega */
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: var(--gold-primary);
            line-height: 1.4;
            min-height: 3.5rem; /* Konsisten tinggi judul */
        }

        .card-text {
            color: #e0e0e0;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            min-height: 4.8rem; /* Konsisten tinggi excerpt */
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }

        .position-absolute.top-0.end-0 {
            margin: 0.75rem; /* Jarak dari tepi card */
        }

        .bg-dark.text-white.px-2.py-1.m-2.rounded {
            background-color: rgba(10, 10, 10, 0.85) !important;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        .btn-outline-custom {
            border: 2px solid var(--gold-primary);
            color: var(--gold-primary);
            background: transparent;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
            font-size: 0.9rem;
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

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 1.25rem;
            }
            
            .card-title {
                font-size: 1.1rem;
                min-height: auto;
            }
            
            .card-text {
                min-height: auto;
            }
        }
    </style>
@endsection
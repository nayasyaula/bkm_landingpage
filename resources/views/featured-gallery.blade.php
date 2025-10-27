@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="section-dark" style="padding: 120px 0 80px;">
        <div class="container">
            <div class="text-center">
                <h1 class="hero-title fade-in-up">GALERI FOTO</h1>
                <p class="hero-subtitle fade-in-up delay-1">{{ $galleryData['event_title'] }}</p>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Gallery Header -->
                    <div class="text-center mb-5">
                        <div class="mb-4">
                            <h2 class="event-title">{{ $galleryData['title'] }}</h2>
                            <div class="event-meta mt-4">
                                <div class="row justify-content-center">
                                    <div class="col-md-4 mb-3">
                                        <i class="fas fa-calendar gold-accent me-2"></i>
                                        <span class="text-light">{{ $galleryData['date'] }}</span>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <i class="fas fa-map-marker-alt gold-accent me-2"></i>
                                        <span class="text-light">{{ $galleryData['location'] }}</span>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <i class="fas fa-users gold-accent me-2"></i>
                                        <span class="text-light">{{ $galleryData['organizers'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gallery Grid -->
                    <div class="gallery-grid">
                        <div class="row g-4" id="gallery-items">
                            @foreach($galleryData['images'] as $index => $image)
                            <div class="col-lg-4 col-md-6 gallery-item">
                                <div class="gallery-card">
                                    <div class="gallery-image-container">
                                        <img src="{{ $image['url'] }}" 
                                             class="gallery-image" 
                                             data-bs-toggle="modal" 
                                             data-bs-target="#imageModal"
                                             data-bs-index="{{ $index }}">
                                        <div class="gallery-overlay">
                                            <div class="gallery-actions">
                                                <button class="btn btn-view" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#imageModal"
                                                        data-bs-index="{{ $index }}">
                                                    <i class="fas fa-expand"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="text-center mt-5 pt-4">
                        <a href="{{ route('featured.event.detail', ['event' => $eventSlug]) }}" class="btn btn-outline-secondary me-3">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Detail Acara
                        </a>
                        <a href="{{ route('featured.events') }}" class="btn btn-outline-custom">
                            <i class="fas fa-list me-2"></i>Lihat Semua Acara
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-dark" id="imageModalLabel">Galeri Foto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" class="img-fluid" alt="">
                    <p id="modalCaption" class="mt-3 text-dark"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .section-dark {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        }
        
        .section {
            background: #0f1419;
            padding: 80px 0;
        }
        
        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            color: #e0e0e0;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }
        
        .event-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
        }
        
        .event-meta {
            color: #e0e0e0;
        }
        
        /* Gallery Cards */
        .gallery-card {
            background: rgba(26, 31, 46, 0.7);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .gallery-card:hover {
            transform: translateY(-5px);
            border-color: rgba(212, 175, 55, 0.4);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.15);
        }
        
        .gallery-image-container {
            position: relative;
            overflow: hidden;
            height: 250px;
        }
        
        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .gallery-card:hover .gallery-overlay {
            opacity: 1;
        }
        
        .gallery-card:hover .gallery-image {
            transform: scale(1.05);
        }
        
        .gallery-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-view {
            background: linear-gradient(135deg, #d4af37 0%, #f7ef8a 100%);
            border: none;
            color: #1a1a2e;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .btn-view:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
        }
        
        .gallery-caption {
            padding: 1rem;
        }
        
        .gallery-caption p {
            font-weight: 500;
            margin-bottom: 0.25rem;
        }
        
        .gold-accent {
            color: #d4af37;
            font-weight: 600;
        }
        
        .text-light {
            color: #e0e0e0 !important;
        }
        
        .btn-outline-secondary {
            background: transparent;
            color: #6c757d;
            border: 2px solid #6c757d;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .btn-outline-secondary:hover {
            background: rgba(108, 117, 125, 0.1);
            color: #6c757d;
            transform: translateY(-2px);
        }
        
        .btn-outline-custom {
            background: transparent;
            color: #d4af37;
            border: 2px solid #d4af37;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .btn-outline-custom:hover {
            background: rgba(212, 175, 55, 0.1);
            color: #d4af37;
            transform: translateY(-2px);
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
            .section-dark {
                padding: 100px 0 60px !important;
            }
            
            .hero-title {
                font-size: 2.2rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .event-title {
                font-size: 1.8rem;
            }
            
            .gallery-image-container {
                height: 200px;
            }
            
            .btn-outline-secondary,
            .btn-outline-custom {
                width: 100%;
                justify-content: center;
                margin-bottom: 1rem;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Modal functionality
            const imageModal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            const modalCaption = document.getElementById('modalCaption');
            
            imageModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const index = button.getAttribute('data-bs-index');
                const images = @json($galleryData['images']);
                
                if (images[index]) {
                    modalImage.src = images[index].url;
                    modalCaption.textContent = images[index].alt;
                }
            });
        });
    </script>
@endsection
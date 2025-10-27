@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="section-dark" style="padding: 120px 0 80px;">
        <div class="container">
            <div class="text-center">
                <h1 class="hero-title fade-in-up">DETAIL ACARA</h1>
                <p class="hero-subtitle fade-in-up delay-1">{{ $eventData['title'] }}</p>
            </div>
        </div>
    </section>

    <!-- Event Detail Section -->
    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Event Header -->
                    <div class="text-center mb-5">
                        <div class="mb-4">
                            <span class="badge bg-gold mb-3">{{ $eventData['type'] }}</span>
                            <h2 class="event-title">{{ $eventData['title'] }}</h2>
                            <div class="event-meta mt-4">
                                <div class="row justify-content-center">
                                    <div class="col-md-4 mb-3">
                                        <i class="fas fa-calendar gold-accent me-2"></i>
                                        <span class="text-light">{{ $eventData['date'] }}</span>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <i class="fas fa-map-marker-alt gold-accent me-2"></i>
                                        <span class="text-light">{{ $eventData['location'] }}</span>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <i class="fas fa-users gold-accent me-2"></i>
                                        <span class="text-light">{{ $eventData['organizers'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event Image -->
                    <div class="mb-5">
                        <img src="{{ $eventData['image'] }}" class="img-fluid rounded-3 w-100"
                            alt="{{ $eventData['title'] }}" style="height: 400px; object-fit: cover;">
                    </div>

                    <!-- Dynamic Content -->
                    <div class="event-content">

                        <!-- About Section -->
                        @if(isset($eventData['sections']['about']))
                            <div class="content-section mb-5">
                                <h3 class="section-heading mb-4">{{ $eventData['sections']['about']['title'] }}</h3>
                                <div class="content-card">
                                    @foreach($eventData['sections']['about']['content'] as $paragraph)
                                        <p class="text-light @if($loop->first) lead @endif">{{ $paragraph }}</p>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Objectives Section -->
                        @if(isset($eventData['sections']['objectives']))
                            <div class="content-section mb-5">
                                <h3 class="section-heading mb-4">{{ $eventData['sections']['objectives']['title'] }}</h3>
                                <div class="content-card">
                                    @foreach($eventData['sections']['objectives']['content'] as $paragraph)
                                        <p class="text-light">{{ $paragraph }}</p>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Key Points Section -->
                        @if(isset($eventData['sections']['key_points']))
                            <div class="content-section mb-5">
                                <h3 class="section-heading mb-4">{{ $eventData['sections']['key_points']['title'] }}</h3>
                                <div class="row g-4">
                                    @foreach($eventData['sections']['key_points']['points'] as $point)
                                        <div class="col-md-6">
                                            <div class="feature-card">
                                                <div class="feature-icon">
                                                    <i class="fas fa-{{ $point['icon'] }}"></i>
                                                </div>
                                                <h5>{{ $point['title'] }}</h5>
                                                <p class="text-light">{{ $point['description'] }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Key Quotes Section -->
                        @if(isset($eventData['sections']['key_quotes']))
                            <div class="content-section mb-5">
                                <h3 class="section-heading mb-4">{{ $eventData['sections']['key_quotes']['title'] }}</h3>
                                <div class="row g-4">
                                    @foreach($eventData['sections']['key_quotes']['quotes'] as $quote)
                                        <div class="col-md-6">
                                            <div class="speaker-card">
                                                <div class="speaker-header">
                                                    <h5 class="gold-accent">{{ $quote['name'] }}</h5>
                                                    <small class="text-light">{{ $quote['position'] }}</small>
                                                </div>
                                                <div class="speaker-quote">
                                                    <i class="fas fa-quote-left gold-accent"></i>
                                                    <p class="text-light">{{ $quote['quote'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Appreciation Section -->
                        @if(isset($eventData['sections']['appreciation']))
                            <div class="content-section mb-5">
                                <h3 class="section-heading mb-4">{{ $eventData['sections']['appreciation']['title'] }}</h3>
                                <div class="content-card">
                                    @foreach($eventData['sections']['appreciation']['content'] as $paragraph)
                                        <p class="text-light">{{ $paragraph }}</p>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Speakers Section -->
                        @if(isset($eventData['sections']['speakers']))
                            <div class="content-section mb-5">
                                <h3 class="section-heading mb-4">{{ $eventData['sections']['speakers']['title'] }}</h3>
                                <div class="row g-4">
                                    @foreach($eventData['sections']['speakers']['speakers'] as $speaker)
                                        <div class="col-md-6">
                                            <div class="speaker-card">
                                                <div class="speaker-header">
                                                    <h5 class="gold-accent">{{ $speaker['name'] }}</h5>
                                                    <small class="text-light">{{ $speaker['position'] }}</small>
                                                </div>
                                                <div class="speaker-quote">
                                                    <i class="fas fa-quote-left gold-accent"></i>
                                                    <p class="text-light">{{ $speaker['quote'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Keynote Speakers Section -->
                        @if(isset($eventData['sections']['keynote_speakers']))
                            <div class="content-section mb-5">
                                <h3 class="section-heading mb-4">{{ $eventData['sections']['keynote_speakers']['title'] }}</h3>
                                <div class="row g-4">
                                    @foreach($eventData['sections']['keynote_speakers']['speakers'] as $speaker)
                                        <div class="col-md-6">
                                            <div class="speaker-card">
                                                <div class="speaker-header">
                                                    <h5 class="gold-accent">{{ $speaker['name'] }}</h5>
                                                    <div>
                                                        <small class="text-light">{{ $speaker['position'] }}</small>
                                                        @if(isset($speaker['role']))
                                                            <br><small class="badge bg-primary">{{ $speaker['role'] }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="speaker-quote">
                                                    <i class="fas fa-quote-left gold-accent"></i>
                                                    <p class="text-light">{{ $speaker['quote'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Achievement Section -->
                        @if(isset($eventData['sections']['achievement']))
                            <div class="content-section mb-5">
                                <h3 class="section-heading mb-4">{{ $eventData['sections']['achievement']['title'] }}</h3>
                                <div class="achievement-card">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h5 class="gold-accent">Komitmen TKDN Kota Bogor</h5>
                                            <p class="text-light mb-0">
                                                {{ $eventData['sections']['achievement']['description'] }}</p>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <div class="achievement-stats">
                                                @foreach($eventData['sections']['achievement']['stats'] as $stat)
                                                    <div class="stat-item">
                                                        <div class="stat-number">{{ $stat['value'] }}</div>
                                                        <div class="stat-label">{{ $stat['label'] }}</div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Other Speakers Section -->
                        @if(isset($eventData['sections']['other_speakers']))
                            <div class="content-section mb-5">
                                <h3 class="section-heading mb-4">{{ $eventData['sections']['other_speakers']['title'] }}</h3>
                                <div class="content-card">
                                    <p class="text-light">{{ $eventData['sections']['other_speakers']['description'] }}</p>
                                    <div class="row mt-4">
                                        <div class="col-md-6">
                                            <ul class="speaker-list text-light">
                                                @foreach(array_slice($eventData['sections']['other_speakers']['speakers'], 0, ceil(count($eventData['sections']['other_speakers']['speakers']) / 2)) as $speaker)
                                                    <li><strong>{{ $speaker }}</strong></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <ul class="speaker-list text-light">
                                                @foreach(array_slice($eventData['sections']['other_speakers']['speakers'], ceil(count($eventData['sections']['other_speakers']['speakers']) / 2)) as $speaker)
                                                    <li><strong>{{ $speaker }}</strong></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Participants Section -->
                        @if(isset($eventData['sections']['participants']))
                            <div class="content-section mb-5">
                                <h3 class="section-heading mb-4">{{ $eventData['sections']['participants']['title'] }}</h3>
                                <div class="content-card">
                                    <p class="text-light">{{ $eventData['sections']['participants']['description'] }}</p>
                                    <ul class="text-light mt-3">
                                        @foreach($eventData['sections']['participants']['groups'] as $group)
                                            <li>{{ $group }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <!-- Event Highlight Section -->
                        @if(isset($eventData['sections']['event_highlight']))
                            <div class="content-section mb-5">
                                <h3 class="section-heading mb-4">{{ $eventData['sections']['event_highlight']['title'] }}</h3>
                                <div class="content-card">
                                    @foreach($eventData['sections']['event_highlight']['content'] as $paragraph)
                                        <p class="text-light">{{ $paragraph }}</p>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                    </div>

                    <!-- Action Buttons -->
                    <div class="text-center mt-5 pt-4">
                        <a href="{{ route('featured.event.gallery', ['event' => $eventSlug]) }}"
                            class="btn btn-outline-custom">
                            <i class="fas fa-images me-2"></i>Galeri Foto
                        </a>
                        <a href="{{ route('featured.events') }}" class="btn btn-outline-secondary ms-3">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Acara
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

        .section-heading {
            font-size: 1.8rem;
            font-weight: 600;
            color: #fff;
            border-left: 4px solid #d4af37;
            padding-left: 15px;
            margin-bottom: 1.5rem;
        }

        .content-card {
            background: rgba(26, 31, 46, 0.7);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 12px;
            padding: 2rem;
        }

        .feature-card {
            background: rgba(26, 31, 46, 0.7);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 12px;
            padding: 1.5rem;
            height: 100%;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: rgba(212, 175, 55, 0.4);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.1);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #d4af37 0%, #f7ef8a 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .feature-icon i {
            font-size: 1.5rem;
            color: #1a1a2e;
        }

        .feature-card h5 {
            color: #fff;
            margin-bottom: 0.8rem;
            font-weight: 600;
        }

        .speaker-card {
            background: rgba(26, 31, 46, 0.7);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 12px;
            padding: 1.5rem;
            height: 100%;
        }

        .speaker-header {
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }

        .speaker-quote {
            position: relative;
        }

        .speaker-quote i.fa-quote-left {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .achievement-card {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.1) 0%, rgba(26, 31, 46, 0.8) 100%);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 12px;
            padding: 2rem;
        }

        .achievement-stats {
            display: flex;
            justify-content: space-around;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #d4af37;
            line-height: 1;
        }

        .stat-label {
            color: #e0e0e0;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .badge.bg-gold {
            background: linear-gradient(135deg, #d4af37 0%, #f7ef8a 100%);
            color: #1a1a2e;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            border-radius: 20px;
        }

        .badge.bg-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
            border-radius: 15px;
            margin-top: 0.25rem;
        }

        .gold-accent {
            color: #d4af37;
            font-weight: 600;
        }

        .text-light {
            color: #e0e0e0 !important;
            line-height: 1.7;
        }

        .speaker-list {
            list-style: none;
            padding-left: 0;
        }

        .speaker-list li {
            margin-bottom: 0.5rem;
            padding-left: 1rem;
            position: relative;
        }

        .speaker-list li:before {
            content: "•";
            color: #d4af37;
            position: absolute;
            left: 0;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #d4af37 0%, #f7ef8a 100%);
            color: #1a1a2e;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.4);
            color: #1a1a2e;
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

            .section-heading {
                font-size: 1.5rem;
            }

            .achievement-stats {
                flex-direction: column;
                gap: 1.5rem;
                margin-top: 1.5rem;
            }

            .btn-primary-custom,
            .btn-outline-custom,
            .btn-outline-secondary {
                width: 100%;
                justify-content: center;
                margin-bottom: 1rem;
            }
        }
    </style>
@endsection
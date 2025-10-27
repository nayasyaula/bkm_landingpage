@extends('layouts.app')

@section('content')
    <!-- Blog Detail Section -->
    <section class="section blog-content">
        <div class="container">
            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <article class="service-card p-4 card-gold">
                        <!-- Post Header -->
                        <header class="mb-4">
                            <h1 class="display-5 gold-accent mb-3">{{ $post['title'] }}</h1>

                            <div class="d-flex flex-wrap align-items-center text-light mb-4">
                                <div class="d-flex align-items-center me-4 mb-2">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($post['author']) }}&background=d4af37&color=0a0a0a&size=40"
                                        class="rounded-circle me-2" alt="{{ $post['author'] }}">
                                    <div>
                                        <strong class="d-block gold-accent">{{ $post['author'] }}</strong>
                                        <small>Writer</small>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap gap-3">
                                    <small><i class="fas fa-calendar me-1 gold-accent"></i>
                                        {{ $post['published_at'] }}</small>
                                </div>
                        </header>

                        <!-- Featured Image -->
                        <div class="mb-4">
                            <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="img-fluid rounded w-100"
                                style="max-height: 500px; object-fit: cover;">
                        </div>

                        <!-- Post Content -->
                        <div class="post-content text-light">
                            @foreach($post['content'] as $content)
                                @if($content['type'] === 'paragraph')
                                    @if(isset($content['p']))
                                        <div class="software-item mb-4">
                                            <h5 class="gold-accent mb-2"><strong>{{ $content['content'] }}</strong></h5>
                                            <p class="text-light mb-0">{{ $content['p'] }}</p>
                                        </div>
                                    @else
                                        <p>{{ $content['content'] }}</p>
                                    @endif
                                @elseif($content['type'] === 'heading')
                                    @if(isset($content['p']))
                                        {{-- Heading dengan deskripsi (untuk manfaat software) --}}
                                        <div class="software-item mb-4">
                                            @if(isset($content['level']))
                                                <h{{ $content['level'] }} class="gold-accent mb-2">{{ $content['content'] }}</h{{ $content['level'] }}>
                                            @else
                                                <h4 class="gold-accent mb-2">{{ $content['content'] }}</h4>
                                            @endif
                                            <p class="text-light mb-0">{{ $content['p'] }}</p>
                                        </div>
                                    @else
                                        {{-- Heading biasa --}}
                                        @if(isset($content['level']))
                                            <h{{ $content['level'] }} class="gold-accent mt-5 mb-3">{{ $content['content'] }}</h{{ $content['level'] }}>
                                        @else
                                            <h4 class="gold-accent mt-5 mb-3">{{ $content['content'] }}</h4>
                                        @endif                                   
                                @endif
                                @elseif($content['type'] === 'paragraph')
                                    @if(isset($content['p']))
                                        {{-- Paragraph dengan deskripsi (untuk daftar software 1-15) --}}
                                        <div class="software-item mb-4">
                                            <h5 class="gold-accent mb-2"><strong>{{ $content['content'] }}</strong></h5>
                                            <p class="text-light mb-0">{{ $content['p'] }}</p>
                                        </div>
                                    @else
                                        {{-- Paragraph biasa --}}
                                        <p>{{ $content['content'] }}</p>
                                    @endif
                                @elseif($content['type'] === 'list' && isset($content['items']))
                                <ul class="mb-4 custom-list">
                                    @foreach($content['items'] as $item)
                                        <li class="mb-2">{{ $item }}</li>
                                    @endforeach
                                </ul>
                                @endif
                            @endforeach
                        </div>
                    </article>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Recent Posts -->
                    <div class="service-card p-4 card-gold mb-4">
                        <h4 class="gold-accent mb-4">Recent Posts</h4>

                        @foreach($recentPosts as $recentPost)
                            <div class="recent-post mb-3 pb-3 border-bottom border-secondary">
                                <a href="{{ route('blog.detail', ['slug' => $recentPost['slug']]) }}"
                                    class="text-decoration-none">
                                    <h6 class="gold-accent mb-1">{{ $recentPost['title'] }}</h6>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <!-- Categories DIHAPUS -->

                </div>
            </div>
        </div>
    </section>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <style>
        .blog-content {
            min-height: 80vh;
        }

        .post-content h3,
        .post-content h4 {
            border-left: 4px solid var(--gold-primary);
            padding-left: 15px;
            margin-top: 2rem;
        }

        .post-content p {
            margin-bottom: 1.5rem;
            line-height: 1.8;
        }

        .recent-post:hover h6 {
            color: var(--gold-secondary) !important;
        }

        .form-control:focus {
            background-color: var(--black-secondary);
            border-color: var(--gold-primary);
            color: white;
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }

        .alert-dark {
            background-color: rgba(26, 26, 26, 0.8);
            border: 1px solid var(--gold-primary);
        }
    </style>
@endsection
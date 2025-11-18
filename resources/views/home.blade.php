@extends('layouts.app')

@section('title', 'BagiBagiResep - Website Resep Interaktif')

@php
use Illuminate\Support\Str;
@endphp

@section('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Temukan Rasa Baru</h1>
        <p>Masak Jadi Mudah dengan Ribuan Resep Pilihan</p>
        
        <div class="search-box">
            <i class="fas fa-search search-icon"></i>
            <input type="text" placeholder="Cari resep favorit Anda..." id="heroSearch">
            <button onclick="searchFromHero()">Cari Resep</button>
        </div>

        <div class="hero-stats">
            <div class="stat-item">
                <div class="number">500+</div>
                <div class="label">Resep</div>
            </div>
            <div class="stat-item">
                <div class="number">50+</div>
                <div class="label">Kategori</div>
            </div>
            <div class="stat-item">
                <div class="number">1000+</div>
                <div class="label">Pengguna</div>
            </div>
        </div>
    </div>
</section>

<!-- Trending Section -->
@if($trendingRecipes->isNotEmpty())
<section class="py-5" id="trending">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Resep Trending</h2>
            <p class="section-subtitle">Resep paling populer minggu ini yang wajib Anda coba</p>
        </div>

        <div class="row g-4" id="trendingRecipes">
            @foreach($trendingRecipes as $recipe)
                @if($recipe && $recipe->title && $recipe->slug)
                <div class="col-md-6 col-lg-3">
                    <div class="recipe-card" onclick="window.location.href='{{ route('recipe.detail', $recipe->slug) }}'">
                        <div class="recipe-card-img">
                            <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&q=80'">
                            <span class="trending-badge">🔥 Trending</span>
                        </div>
                        <div class="recipe-card-body">
                            <h3 class="recipe-title">{{ $recipe->title }}</h3>
                            <p class="recipe-description">{{ Str::limit($recipe->description ?? 'Resep populer minggu ini yang wajib dicoba', 50) }}</p>
                            
                            <div class="recipe-meta">
                                <div class="recipe-meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span>{{ $recipe->prep_time ?? '30 menit' }}</span>
                                </div>
                                <div class="recipe-meta-item">
                                    <i class="fas fa-hat-chef"></i>
                                    <span>{{ ucfirst($recipe->difficulty ?? 'mudah') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif

@auth
    @if($favoriteRecipes->isNotEmpty())
    <!-- Favorite Section -->
    <section class="favorite-section">
        <div class="container">
            <div class="section-header">
                <h2>Resep Favorit</h2>
                <a href="{{ route('favorite') }}" class="see-more-link">
                    Selengkapnya <i class="fas fa-chevron-right"></i>
                </a>
            </div>

            <div class="favorite-grid" id="homeFavoriteGrid">
                <div class="row g-4">
                    @foreach($favoriteRecipes as $recipe)
                    <div class="col-md-6 col-lg-4">
                        <div class="recipe-card" onclick="window.location.href='{{ route('recipe.detail', $recipe->slug ?? \Illuminate\Support\Str::slug($recipe->title)) }}'">
                            <div class="recipe-card-img">
                                <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&q=80'">
                            </div>
                            <div class="recipe-card-body">
                                <h3 class="recipe-title">{{ $recipe->title }}</h3>
                                <p class="recipe-description">{{ Str::limit($recipe->description ?? 'Resep favorit pilihan terbaik', 50) }}</p>
                                
                                <div class="recipe-meta">
                                    <div class="recipe-meta-item">
                                        <i class="fas fa-clock"></i>
                                        <span>{{ $recipe->prep_time }}</span>
                                    </div>
                                    <div class="recipe-meta-item">
                                        <i class="fas fa-hat-chef"></i>
                                        <span>{{ ucfirst($recipe->difficulty) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif
@endauth

<!-- Fun Fact Section -->
<section class="fun-fact-section" id="funfact">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <div class="fun-fact-img">
                    <img src="https://images.unsplash.com/photo-1625937286074-9ca519d5d9df?w=800&q=80" alt="Rendang">
                </div>
            </div>
            <div class="col-md-6">
                <div class="fact-badge">
                    <i class="fas fa-sparkles"></i>
                    Fakta Menarik
                </div>
                <h3 class="section-title mb-4">Rendang Padang</h3>
                <p class="text-muted fs-5 mb-4">
                    Tahukah Anda bahwa rendang dinobatkan sebagai makanan terenak di dunia 
                    oleh CNN pada tahun 2011? Proses memasaknya yang memakan waktu berjam-jam 
                    membuat bumbu meresap sempurna dan menghasilkan cita rasa yang luar biasa.
                </p>
                <div>
                    <h5 class="fw-semibold mb-3">Bahan Utama:</h5>
                    <div class="ingredient-tags">
                        <span class="ingredient-tag">Ayam</span>
                        <span class="ingredient-tag">Bawang Putih</span>
                        <span class="ingredient-tag">Cabai</span>
                        <span class="ingredient-tag">Santan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Promotional Section -->
<section class="promo-section" id="promo">
    <div class="container">
        <div class="promo-box">
            <div class="promo-content">
                <div class="row g-0">
                    <div class="col-md-6 p-5 ">
                        <h2 class="section-title mb-4">Jangan Bingung, Mulai Masak!</h2>
                        <p class="text-muted fs-5 mb-4">
                            Resep Siap, Kamu Tinggal Masak. Temukan ribuan resep dengan 
                            panduan lengkah, dari makanan sehari-hari hingga hidangan spesial. 
                            Semua mudah diikuti, bahkan untuk pemula!
                        </p>
                        <div class="d-flex flex-wrap gap-3 mb-4">
                            <a href="{{ route('category') }}" class="btn-primary-custom">
                                <i class="fas fa-book"></i>
                                Jelajahi Kategori
                            </a>
                            <a href="{{ route('home') }}" class="btn-primary-custom" style="background: transparent; border: 2px solid var(--primary); color: var(--primary);">
                                Kembali ke Home
                            </a>
                        </div>
                        <div class="promo-stats">
                            <div class="promo-stat-item">
                                <div class="number">100%</div>
                                <div class="label">Gratis</div>
                            </div>
                            <div class="promo-stat-item">
                                <div class="number">24/7</div>
                                <div class="label">Akses</div>
                            </div>
                            <div class="promo-stat-item">
                                <div class="number">∞</div>
                                <div class="label">Resep</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=800&q=80" 
                             alt="Delicious Food" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script src="{{ asset('js/home.js') }}"></script>
@endsection

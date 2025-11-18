@extends('layouts.app')

@section('title', 'Resep Favorit - BagiBagiResep')

@php
use Illuminate\Support\Str;
@endphp

@section('styles')
<link rel="stylesheet" href="{{ asset('css/favorite.css') }}">
@endsection

@section('content')
<div class="main-content" style="padding: 2rem;">
    <div class="container" style="max-width: 1400px;">
        <!-- Page Header -->
        <div class="favorite-page-header">
            <h1>Resep Favorit</h1>
            <p>Koleksi resep pilihan terbaik untuk Anda</p>
        </div>

        <!-- Search Bar -->
        <div class="favorite-search" style="position: relative;">
            <i class="fas fa-search search-icon"></i>
            <form method="GET" action="{{ route('favorite') }}" id="searchForm">
                <input type="text" placeholder="Cari resep favoritmu..." 
                       id="favoriteSearch" name="search" 
                       value="{{ request('search') }}"
                       onkeyup="document.getElementById('searchForm').submit();">
            </form>
        </div>

        <!-- Favorite Recipes Grid -->
        <div class="favorite-grid" id="favoriteGrid">
            <div class="row g-4">
                @forelse($recipes as $recipe)
                <div class="col-md-6 col-lg-3">
                    <div class="recipe-card" onclick="window.location.href='{{ route('recipe.detail', $recipe->slug) }}'">
                        <div class="recipe-card-img">
                            <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&q=80'">
                        </div>
                        <div class="recipe-card-body">
                            <h3 class="recipe-title">{{ $recipe->title }}</h3>
                            <p class="recipe-description">{{ Str::limit($recipe->description ?? 'Resep favorit yang mudah dibuat', 50) }}</p>
                            <div class="ingredient-tags">
                                @foreach($recipe->ingredients->take(3) as $ingredient)
                                    <span class="ingredient-tag">{{ $ingredient->name }}</span>
                                @endforeach
                            </div>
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
                @empty
                <div class="col-12 text-center" style="padding: 4rem 2rem;">
                    <i class="far fa-heart" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                    <h3 style="color: var(--text-dark); margin-bottom: 0.5rem;">Belum ada resep favorit</h3>
                    <p style="color: var(--text-muted);">Tambahkan resep ke favorit untuk melihatnya di sini</p>
                </div>
                @endforelse
            </div>
        </div>
        
        @if($recipes->hasPages())
        <div class="mt-4">
            {{ $recipes->links() }}
        </div>
        @endif
    </div>
</div>


@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('css/favorite.css') }}">
<style>
    /* Scroll to Top Button */
    .scroll-top {
        position: fixed;
        bottom: 24px;
        right: 20px;
        width: 48px;
        height: 48px;
        background: #f8f3e6;
        color: var(--text-dark);
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 50%;
        font-size: 1.1rem;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        transition: all 0.3s ease;
        opacity: 0;
    }

    .scroll-top:hover,
    .scroll-top:focus {
        background: #f0e8d6;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        outline: none;
    }

    .scroll-top.show {
        display: flex;
        opacity: 1;
    }

    .scroll-top:active {
        transform: translateY(-1px);
    }

    /* Show only on mobile */
    @media (min-width: 768px) {
        .scroll-top {
            display: none !important;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    // Scroll to Top Button
    (function() {
        const scrollTopBtn = document.getElementById('scrollTopBtn');
        if (!scrollTopBtn) return;
        
        // Show/hide button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollTopBtn.classList.add('show');
            } else {
                scrollTopBtn.classList.remove('show');
            }
        });

        // Scroll to top when button is clicked
        scrollTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Keyboard accessibility
        scrollTopBtn.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        });
    })();
</script>
@endsection


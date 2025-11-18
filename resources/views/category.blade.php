@extends('layouts.app')

@section('title', 'Kategori Resep - BagiBagiResep')

@php
use Illuminate\Support\Str;
@endphp

@section('styles')
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
@endsection

@section('content')
<div class="kategori-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <h2>Kategori Page</h2>

        <!-- Asal Makanan Filter -->
        <div class="filter-section">
            <label class="filter-label">Asal Makanan</label>
            <div class="filter-buttons">
                <a href="{{ route('category', ['origin' => 'lokal'] + request()->except('origin')) }}" 
                   class="filter-btn {{ $origin === 'lokal' ? 'active' : '' }}" id="btnLokal">
                    Lokal
                </a>
                <a href="{{ route('category', ['origin' => 'luar'] + request()->except('origin')) }}" 
                   class="filter-btn {{ $origin === 'luar' ? 'active' : '' }}" id="btnLuar">
                    Luar Negeri
                </a>
            </div>
        </div>

        <!-- Metode Memasak Filter -->
        <div class="filter-section">
            <label class="filter-label">Metode Memasak</label>
            <div class="method-buttons">
                <a href="{{ route('category', ['origin' => $origin, 'method' => 'semua'] + request()->except(['method', 'origin'])) }}" 
                   class="method-btn {{ request('method', 'semua') === 'semua' ? 'active' : '' }}" id="method-semua">
                    Semua
                </a>
                <a href="{{ route('category', ['origin' => $origin, 'method' => 'goreng'] + request()->except(['method', 'origin'])) }}" 
                   class="method-btn {{ request('method') === 'goreng' ? 'active' : '' }}" id="method-goreng">
                    Goreng
                </a>
                <a href="{{ route('category', ['origin' => $origin, 'method' => 'rebus'] + request()->except(['method', 'origin'])) }}" 
                   class="method-btn {{ request('method') === 'rebus' ? 'active' : '' }}" id="method-rebus">
                    Rebus
                </a>
                <a href="{{ route('category', ['origin' => $origin, 'method' => 'panggang'] + request()->except(['method', 'origin'])) }}" 
                   class="method-btn {{ request('method') === 'panggang' ? 'active' : '' }}" id="method-panggang">
                    Panggang
                </a>
                <a href="{{ route('category', ['origin' => $origin, 'method' => 'bakar'] + request()->except(['method', 'origin'])) }}" 
                   class="method-btn {{ request('method') === 'bakar' ? 'active' : '' }}" id="method-bakar">
                    Bakar
                </a>
            </div>
        </div>

        <!-- Tingkat Kesulitan Filter -->
        <div class="filter-section">
            <label class="filter-label">Tingkat Kesulitan</label>
            <select class="difficulty-select" id="difficultySelect" 
                    onchange="window.location.href='{{ route('category', ['origin' => $origin] + request()->except(['difficulty', 'origin'])) }}&difficulty=' + this.value">
                <option value="semua" {{ request('difficulty', 'semua') === 'semua' ? 'selected' : '' }}>Semua Tingkat</option>
                <option value="mudah" {{ request('difficulty') === 'mudah' ? 'selected' : '' }}>Mudah</option>
                <option value="sedang" {{ request('difficulty') === 'sedang' ? 'selected' : '' }}>Sedang</option>
                <option value="sulit" {{ request('difficulty') === 'sulit' ? 'selected' : '' }}>Sulit</option>
            </select>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Search Bar -->
        <div class="search-container">
            <div class="search-box-large">
                <i class="fas fa-search search-icon"></i>
                <form method="GET" action="{{ route('category') }}" id="searchForm">
                    <input type="hidden" name="origin" value="{{ $origin }}">
                    <input type="text" placeholder="Cari berdasarkan nama atau bahan..." 
                           id="kategoriSearch" name="search" 
                           value="{{ request('search') }}"
                           onkeyup="document.getElementById('searchForm').submit();">
                </form>
            </div>
        </div>

        <!-- Content Header -->
        <div class="content-header">
            <h1 id="pageTitle">Semua Resep {{ $origin === 'lokal' ? 'Lokal' : 'Luar Negeri' }}</h1>
            <p class="recipe-count" id="recipeCount">Menampilkan {{ $recipes->total() }} resep</p>
        </div>

        <!-- Recipe Grid -->
        <div class="recipe-grid" id="recipeGrid">
            <div class="row g-4">
                @forelse($recipes as $recipe)
                <div class="col-md-6 col-lg-3">
                    <div class="recipe-card" onclick="window.location.href='{{ route('recipe.detail', $recipe->slug) }}'">
                        <div class="recipe-card-img">
                            <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&q=80'">
                        </div>
                        <div class="recipe-card-body">
                            <h3 class="recipe-title">{{ $recipe->title }}</h3>
                            <p class="recipe-description">{{ Str::limit($recipe->description ?? 'Resep lezat yang mudah dibuat', 50) }}</p>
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
                    <i class="fas fa-search" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                    <h3 style="color: var(--text-dark); margin-bottom: 0.5rem;">Tidak ada resep ditemukan</h3>
                    <p style="color: var(--text-muted);">Coba ubah filter atau kata kunci pencarian Anda</p>
                </div>
                @endforelse
            </div>
        </div>
        
        @if($recipes->hasPages())
        <div class="mt-4">
            {{ $recipes->links() }}
        </div>
        @endif
    </main>
</div>


@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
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


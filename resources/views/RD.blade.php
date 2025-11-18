@extends('layouts.app')

@section('title', 'Detail Resep - BagiBagiResep')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/RD.css') }}">
@endsection

@section('content')
<div class="main-content" style="max-width: 1400px; margin: 0 auto; padding: 2rem;">
    <!-- Back Button -->
    <a href="{{ route('category') }}" class="btn-back mb-4">
        <i class="fas fa-arrow-left"></i> Kembali ke Kategori
    </a>

    <!-- Recipe Title & Meta -->
    <div class="recipe-detail-header mb-5">
        <h1 class="recipe-detail-title mb-3">{{ $recipe->title }}</h1>
        <div class="recipe-meta-icons">
            <div class="meta-icon-item">
                <i class="fas fa-clock"></i>
                <span>{{ $recipe->prep_time }}</span>
            </div>
            <div class="meta-icon-item">
                <i class="fas fa-hat-chef"></i>
                <span>{{ ucfirst($recipe->difficulty) }}</span>
            </div>
            <div class="meta-icon-item">
                <i class="fas fa-fire"></i>
                <span>{{ ucfirst($recipe->method) }}</span>
            </div>
        </div>
    </div>

    <!-- Main Grid: Image + Ingredients -->
    <div class="detail-grid mb-5">
        <!-- Left: Image -->
        <div class="detail-image-container">
            <form action="{{ route('favorite.toggle', $recipe) }}" method="POST" class="d-inline" id="favoriteForm">
                @csrf
                <button type="submit" class="favorite-btn-detail" id="favoriteBtnDetail" title="Tambahkan ke Favorit">
                    <i class="{{ $isFavorited ? 'fas' : 'far' }} fa-heart"></i>
                </button>
            </form>
            <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" class="detail-image" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&q=80'">
        </div>

        <!-- Right: Ingredients & Details -->
        <div class="detail-info">
            <h2 class="section-title-detail mb-4">Bahan-Bahan</h2>
            <div class="ingredients-list mb-5">
                @foreach($recipe->ingredients as $ingredient)
                    <span class="ingredient-badge" onclick="window.location.href='{{ route('category', ['search' => $ingredient->name]) }}'">
                        {{ $ingredient->name }}@if($ingredient->pivot->quantity) ({{ $ingredient->pivot->quantity }})@endif
                    </span>
                @endforeach
            </div>

            <!-- Recipe Details Box -->
            <div class="detail-box">
                <h3 class="detail-box-title mb-3">Detail Resep</h3>
                <div class="detail-item">
                    <span class="detail-label">Tingkat Kesulitan:</span>
                    <span class="detail-value">{{ ucfirst($recipe->difficulty) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Metode Memasak:</span>
                    <span class="detail-value">{{ ucfirst($recipe->method) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Waktu Pembuatan:</span>
                    <span class="detail-value">{{ $recipe->prep_time }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Similar Recipes Section -->
    <div class="similar-recipes-section mb-5">
        <h2 class="section-title-detail mb-4">Coba Resep Serupa</h2>
        <div class="similar-recipes-grid">
            @forelse($similarRecipes as $similar)
            <div class="recipe-card" onclick="window.location.href='{{ route('recipe.detail', $similar->slug) }}'">
                <div class="recipe-card-img">
                    <img src="{{ $similar->image_url }}" alt="{{ $similar->title }}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&q=80'">
                </div>
                <div class="recipe-card-body">
                    <h3 class="recipe-title">{{ $similar->title }}</h3>
                    <div class="ingredient-tags">
                        @foreach($similar->ingredients->take(4) as $ingredient)
                            <span class="ingredient-tag">{{ $ingredient->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @empty
            <p>Tidak ada resep serupa.</p>
            @endforelse
        </div>
    </div>

    <!-- Steps & Video Grid -->
    <div class="steps-video-grid">
        <!-- Left: Cooking Steps -->
        <div>
            <h2 class="section-title-detail mb-4">Cara Pembuatan</h2>
            <div class="steps-list">
                @foreach($recipe->steps as $step)
                <div class="step-item">
                    <div class="step-number">{{ $step->step_number }}</div>
                    <div class="step-text">{{ $step->instruction }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Right: Video Tutorial -->
        <div>
            <h2 class="section-title-detail mb-4">Video Tutorial</h2>
            <div class="video-container">
                @if($recipe->video_embed_url)
                    <iframe src="{{ $recipe->video_embed_url }}" 
                            title="Video Tutorial {{ $recipe->title }}"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                @elseif($recipe->video_watch_url)
                    <div class="video-placeholder">
                        <i class="fas fa-video"></i>
                        <p>Video dapat ditonton langsung di YouTube</p>
                        <p style="font-size: 0.9rem; margin-top: 0.5rem;">Klik tombol di bawah untuk membuka video.</p>
                    </div>
                @else
                    <div class="video-placeholder">
                        <i class="fas fa-hat-chef"></i>
                        <p>Video belum tersedia</p>
                        <p style="font-size: 0.9rem; margin-top: 0.5rem;">Ikuti langkah-langkah di samping untuk membuat resep ini</p>
                    </div>
                @endif
            </div>
            @if($recipe->video_watch_url)
                <div class="video-link-wrapper">
                    <a href="{{ $recipe->video_watch_url }}" target="_blank" rel="noopener" class="btn-watch-video">
                        <i class="fab fa-youtube"></i> Tonton Video di YouTube
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Handle favorite toggle with AJAX
    document.getElementById('favoriteForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const button = form.querySelector('button');
        const icon = button.querySelector('i');
        
        fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || form.querySelector('input[name="_token"]').value
            },
            body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.is_favorited) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                } else {
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Fallback to form submission
            form.submit();
        });
    });
</script>
@endsection

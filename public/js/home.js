/* ============================================
   HOME PAGE JAVASCRIPT
   Script khusus untuk halaman Home
   ============================================ */

// Initialize home page
document.addEventListener('DOMContentLoaded', function() {
    renderTrendingRecipes();
    renderHomeFavorites();
    
    // Hero search functionality
    const heroSearchInput = document.getElementById('heroSearch');
    if (heroSearchInput) {
        heroSearchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchFromHero();
            }
        });
    }
    
    // Swipe functionality for trending recipes on mobile
    initTrendingSwipe();
});

// Render trending recipes (show 4 recipes with trending badge)
function renderTrendingRecipes() {
    const trendingRecipes = recipes.slice(0, 4); // Show first 4 recipes as trending
    const container = document.getElementById('trendingRecipes');
    
    if (!container) return;
    
    container.innerHTML = trendingRecipes.map(recipe => {
        const detailUrl = `/resep/${recipe.id}`;
        return `
        <div class="col-md-6 col-lg-3">
            <div class="recipe-card" onclick="window.location.href='${detailUrl}'">
                <div class="recipe-card-img">
                    <img src="${recipe.image}" alt="${recipe.title}">
                    <span class="trending-badge">🔥 Trending</span>
                </div>
                <div class="recipe-card-body">
                    <h3 class="recipe-title">${recipe.title}</h3>
                    <p class="recipe-description">Resep populer minggu ini yang wajib dicoba</p>
                    <div class="ingredient-tags">
                        ${recipe.ingredients.slice(0, 3).map(ing => 
                            `<span class="ingredient-tag">${ing}</span>`
                        ).join('')}
                    </div>
                    <div class="recipe-meta">
                        <div class="recipe-meta-item">
                            <i class="fas fa-clock"></i>
                            <span>${recipe.prepTime}</span>
                        </div>
                        <div class="recipe-meta-item">
                            <i class="fas fa-hat-chef"></i>
                            <span>${recipe.difficulty}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    }).join('');
}

// Render home favorites (show 3 recipes)
function renderHomeFavorites() {
    const grid = document.getElementById('homeFavoriteGrid');
    const row = grid ? grid.querySelector('.row') : null;
    
    if (!row) return;
    
    const favoriteIds = getFavoriteRecipes();
    let favoriteRecipes = recipes.filter(recipe => favoriteIds.includes(recipe.id));
    
    // If no favorites, show first 3 recipes as featured
    if (favoriteRecipes.length === 0) {
        favoriteRecipes = recipes.slice(0, 3);
    } else {
        // Show first 3 favorite recipes
        favoriteRecipes = favoriteRecipes.slice(0, 3);
    }
    
    row.innerHTML = favoriteRecipes.map(recipe => {
        const detailUrl = `/resep/${recipe.id}`;
        return `
        <div class="col-md-6 col-lg-4">
            <div class="recipe-card" onclick="window.location.href='${detailUrl}'">
                <div class="recipe-card-img">
                    <img src="${recipe.image}" alt="${recipe.title}">
                </div>
                <div class="recipe-card-body">
                    <h3 class="recipe-title">${recipe.title}</h3>
                    <p class="recipe-description">Resep favorit pilihan terbaik</p>
                    <div class="ingredient-tags">
                        ${recipe.ingredients.slice(0, 3).map(ing => 
                            `<span class="ingredient-tag">${ing}</span>`
                        ).join('')}
                    </div>
                    <div class="recipe-meta">
                        <div class="recipe-meta-item">
                            <i class="fas fa-clock"></i>
                            <span>${recipe.prepTime}</span>
                        </div>
                        <div class="recipe-meta-item">
                            <i class="fas fa-hat-chef"></i>
                            <span>${recipe.difficulty}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    }).join('');
}

// Search from hero section
function searchFromHero() {
    const searchQuery = document.getElementById('heroSearch').value;
    if (searchQuery.trim()) {
        window.location.href = "/kategori?search=" + encodeURIComponent(searchQuery);
    }
}

// Initialize swipe functionality for trending recipes on mobile
function initTrendingSwipe() {
    const trendingContainer = document.getElementById('trendingRecipes');
    if (!trendingContainer) return;
    
    let touchStartX = 0;
    let touchEndX = 0;
    
    trendingContainer.addEventListener('touchstart', function(e) {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });
    
    trendingContainer.addEventListener('touchend', function(e) {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    }, { passive: true });
    
    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;
        
        if (Math.abs(diff) > swipeThreshold) {
            // Swipe detected - could add carousel functionality here
            // For now, just prevent default behavior
        }
    }
}


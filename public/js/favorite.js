/* ============================================
   FAVORITE PAGE JAVASCRIPT
   Script khusus untuk halaman Favorite
   ============================================ */

// Initialize favorite page
document.addEventListener('DOMContentLoaded', function() {
    renderFavorites();
});

// Render favorites page
function renderFavorites() {
    const grid = document.getElementById('favoriteGrid');
    const row = grid ? grid.querySelector('.row') : null;
    
    if (!row) return;
    
    const favoriteIds = getFavoriteRecipes();
    const favoriteRecipes = recipes.filter(recipe => favoriteIds.includes(recipe.id));
    
    if (favoriteRecipes.length === 0) {
        row.innerHTML = `
            <div class="col-12" style="text-align: center; padding: 4rem 2rem;">
                <i class="far fa-heart" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                <h3 style="color: var(--text-dark); margin-bottom: 0.5rem;">Belum ada resep favorit</h3>
                <p style="color: var(--text-muted);">Tambahkan resep ke favorit untuk melihatnya di sini</p>
            </div>
        `;
    } else {
        row.innerHTML = favoriteRecipes.map(recipe => {
            const detailUrl = `/resep/${recipe.id}`;
            return `
            <div class="col-md-6 col-lg-3">
                <div class="recipe-card" onclick="window.location.href='${detailUrl}'">
                    <div class="recipe-card-img">
                        <img src="${recipe.image}" alt="${recipe.title}">
                    </div>
                    <div class="recipe-card-body">
                        <h3 class="recipe-title">${recipe.title}</h3>
                        <p class="recipe-description">Resep favorit yang mudah dibuat</p>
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
}

// Search favorites
function searchFavorites() {
    const searchQuery = document.getElementById('favoriteSearch').value.toLowerCase();
    const favoriteIds = getFavoriteRecipes();
    const favoriteRecipes = recipes.filter(recipe => favoriteIds.includes(recipe.id));
    
    const filteredRecipes = favoriteRecipes.filter(recipe => 
        recipe.title.toLowerCase().includes(searchQuery) ||
        recipe.ingredients.some(ing => ing.toLowerCase().includes(searchQuery))
    );

    const grid = document.getElementById('favoriteGrid');
    const row = grid ? grid.querySelector('.row') : null;
    
    if (!row) return;
    
    if (filteredRecipes.length === 0) {
        row.innerHTML = `
            <div class="col-12" style="text-align: center; padding: 4rem 2rem;">
                <i class="fas fa-search" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                <h3 style="color: var(--text-dark); margin-bottom: 0.5rem;">Tidak ada resep ditemukan</h3>
                <p style="color: var(--text-muted);">Coba kata kunci pencarian lain</p>
            </div>
        `;
    } else {
        row.innerHTML = filteredRecipes.map(recipe => {
            const detailUrl = `/resep/${recipe.id}`;
            return `
            <div class="col-md-6 col-lg-3">
                <div class="recipe-card" onclick="window.location.href='${detailUrl}'">
                    <div class="recipe-card-img">
                        <img src="${recipe.image}" alt="${recipe.title}">
                    </div>
                    <div class="recipe-card-body">
                        <h3 class="recipe-title">${recipe.title}</h3>
                        <p class="recipe-description">Resep favorit yang mudah dibuat</p>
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
}


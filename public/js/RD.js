/* ============================================
   RECIPE DETAIL PAGE JAVASCRIPT
   Script khusus untuk halaman Detail Resep (RD)
   ============================================ */

// Initialize recipe detail page
document.addEventListener('DOMContentLoaded', function() {
    // Get recipe ID from URL slug
    const pathParts = window.location.pathname.split('/');
    const slug = pathParts[pathParts.length - 1];
    const recipeId = parseInt(slug);
    
    if (recipeId && !isNaN(recipeId)) {
        showRecipeDetail(recipeId);
    }
});

// Show Recipe Detail
function showRecipeDetail(recipeId) {
    const recipe = recipes.find(r => r.id === recipeId);
    if (!recipe) return;

    // Populate recipe details
    document.getElementById('detailTitle').textContent = recipe.title;
    document.getElementById('detailTime').textContent = recipe.prepTime;
    document.getElementById('detailDifficulty').textContent = recipe.difficulty;
    document.getElementById('detailMethod').textContent = recipe.method.charAt(0).toUpperCase() + recipe.method.slice(1);
    document.getElementById('detailImage').src = recipe.image;
    
    document.getElementById('detailDiff2').textContent = recipe.difficulty;
    document.getElementById('detailMethod2').textContent = recipe.method.charAt(0).toUpperCase() + recipe.method.slice(1);
    document.getElementById('detailTime2').textContent = recipe.prepTime;

    // Populate ingredients (without measurements for display)
    const ingredientsList = document.getElementById('ingredientsList');
    ingredientsList.innerHTML = recipe.detailedIngredients.map(ing => {
        // Extract just the ingredient name (without measurements)
        const simpleName = ing.split(' ')[0] + (ing.split(' ')[1] || '');
        return `<span class="ingredient-badge" onclick="searchIngredient('${simpleName}')">${simpleName}</span>`;
    }).join('');

    // Populate detailed steps (with measurements)
    const stepsList = document.getElementById('stepsList');
    stepsList.innerHTML = recipe.steps.map((step, index) => `
        <div class="step-item">
            <div class="step-number">${index + 1}</div>
            <div class="step-text">${step}</div>
        </div>
    `).join('');

    // Populate video
    const videoContainer = document.getElementById('videoContainer');
    if (recipe.videoUrl) {
        videoContainer.innerHTML = `
            <iframe 
                src="${recipe.videoUrl}" 
                title="Video Tutorial ${recipe.title}"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
            </iframe>
        `;
    } else {
        videoContainer.innerHTML = `
            <div class="video-placeholder">
                <i class="fas fa-hat-chef"></i>
                <p>Video belum tersedia</p>
                <p style="font-size: 0.9rem; margin-top: 0.5rem;">Ikuti langkah-langkah di samping untuk membuat resep ini</p>
            </div>
        `;
    }

    // Populate similar recipes
    const similarRecipes = recipes.filter(r => 
        r.id !== recipeId && 
        (r.method === recipe.method || r.difficulty === recipe.difficulty)
    ).slice(0, 2);

    const similarGrid = document.getElementById('similarRecipesGrid');
    similarGrid.innerHTML = similarRecipes.map(similar => {
        const detailUrl = `/resep/${similar.id}`;
        return `
        <div class="recipe-card" onclick="window.location.href='${detailUrl}'">
            <div class="recipe-card-img">
                <img src="${similar.image}" alt="${similar.title}">
            </div>
            <div class="recipe-card-body">
                <h3 class="recipe-title">${similar.title}</h3>
                <div class="ingredient-tags">
                    ${similar.ingredients.slice(0, 4).map(ing => 
                        `<span class="ingredient-tag">${ing}</span>`
                    ).join('')}
                </div>
            </div>
        </div>
    `;
    }).join('');

    // Update favorite button state
    updateFavoriteButtonState(recipeId);

    // Scroll to top
    window.scrollTo(0, 0);
}

// Search by ingredient from detail page
function searchIngredient(ingredient) {
    window.location.href = "/kategori?search=" + encodeURIComponent(ingredient);
}


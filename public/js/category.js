/* ============================================
   CATEGORY PAGE JAVASCRIPT
   Script khusus untuk halaman Kategori
   ============================================ */

// Current filters
let currentFilters = {
    origin: 'lokal',
    method: 'semua',
    difficulty: 'semua',
    search: ''
};

// Initialize category page
document.addEventListener('DOMContentLoaded', function() {
    renderRecipes();
    
    // Get search query from URL
    const urlParams = new URLSearchParams(window.location.search);
    const searchQuery = urlParams.get('search');
    if (searchQuery) {
        document.getElementById('kategoriSearch').value = searchQuery;
        currentFilters.search = searchQuery.toLowerCase();
        renderRecipes();
    }
});

// Filter functions
function filterOrigin(origin) {
    currentFilters.origin = origin;
    
    // Update button states
    document.getElementById('btnLokal').classList.toggle('active', origin === 'lokal');
    document.getElementById('btnLuar').classList.toggle('active', origin === 'luar');
    
    // Update page title
    document.getElementById('pageTitle').textContent = 
        `Semua Resep ${origin === 'lokal' ? 'Lokal' : 'Internasional'}`;
    
    renderRecipes();
}

function filterMethod(method) {
    currentFilters.method = method;
    
    // Update button states
    document.querySelectorAll('.method-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.getElementById(`method-${method}`).classList.add('active');
    
    renderRecipes();
}

function filterDifficulty() {
    currentFilters.difficulty = document.getElementById('difficultySelect').value;
    renderRecipes();
}

function searchRecipes() {
    currentFilters.search = document.getElementById('kategoriSearch').value.toLowerCase();
    renderRecipes();
}

// Render recipes
function renderRecipes() {
    const filteredRecipes = recipes.filter(recipe => {
        const matchOrigin = recipe.origin === currentFilters.origin;
        const matchMethod = currentFilters.method === 'semua' || recipe.method === currentFilters.method;
        const matchDifficulty = currentFilters.difficulty === 'semua' || recipe.difficulty === currentFilters.difficulty;
        const matchSearch = currentFilters.search === '' || 
            recipe.title.toLowerCase().includes(currentFilters.search) ||
            recipe.ingredients.some(ing => ing.toLowerCase().includes(currentFilters.search));
        
        return matchOrigin && matchMethod && matchDifficulty && matchSearch;
    });

    const grid = document.getElementById('recipeGrid');
    const row = grid ? grid.querySelector('.row') : null;
    
    if (!row) return;

    if (filteredRecipes.length === 0) {
        row.innerHTML = `
            <div class="col-12" style="text-align: center; padding: 4rem 2rem;">
                <i class="fas fa-search" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                <h3 style="color: var(--text-dark); margin-bottom: 0.5rem;">Tidak ada resep ditemukan</h3>
                <p style="color: var(--text-muted);">Coba ubah filter atau kata kunci pencarian Anda</p>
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
                        <p class="recipe-description">Resep lezat yang mudah dibuat</p>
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

    document.getElementById('recipeCount').textContent = 
        `Menampilkan ${filteredRecipes.length} resep`;
}


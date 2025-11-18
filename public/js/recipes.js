/* ============================================
   RECIPES DATA & GLOBAL FUNCTIONS
   Data resep dan fungsi global yang digunakan di berbagai halaman
   ============================================ */

// Sample recipe data
const recipes = [
    {
        id: 1,
        title: "Nasi Goreng Spesial",
        image: "https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=600&q=80",
        ingredients: ["Nasi", "Telur", "Bawang", "Kecap"],
        origin: "lokal",
        method: "goreng",
        difficulty: "mudah",
        prepTime: "30 menit",
        detailedIngredients: [
            "Nasi putih 500g",
            "Telur 2 butir",
            "Bawang merah 5 siung",
            "Bawang putih 3 siung",
            "Kecap manis 3 sdm",
            "Ayam fillet 150g",
            "Sayuran (wortel, buncis) 100g",
            "Garam secukupnya",
            "Merica bubuk 1/2 sdt"
        ],
        steps: [
            "Panaskan minyak goreng dalam wajan dengan api sedang",
            "Tumis bawang merah 5 siung dan bawang putih 3 siung hingga harum dan kecoklatan",
            "Masukkan ayam fillet 150g yang sudah dipotong dadu, aduk hingga berubah warna",
            "Tambahkan sayuran (wortel dan buncis) 100g, tumis hingga setengah matang",
            "Sisihkan tumisan ke pinggir wajan, masukkan 2 butir telur, orak-arik hingga matang",
            "Masukkan nasi putih 500g, aduk rata dengan bumbu dan telur",
            "Tambahkan kecap manis 3 sdm, garam secukupnya, dan merica bubuk 1/2 sdt",
            "Aduk terus dengan api besar selama 3-5 menit hingga nasi tercampur rata dan sedikit kering",
            "Koreksi rasa, angkat dan sajikan selagi hangat"
        ],
        videoUrl: "https://www.youtube.com/embed/IaXsWQAI2j4"
    },
    {
        id: 2,
        title: "Rendang Daging",
        image: "https://images.unsplash.com/photo-1555126634-323283e090fa?w=600&q=80",
        ingredients: ["Daging Sapi", "Santan", "Cabai", "Lengkuas", "..."],
        origin: "lokal",
        method: "rebus",
        difficulty: "sulit",
        prepTime: "3-4 jam",
        detailedIngredients: [
            "Daging sapi 500g",
            "Santan kental 500ml",
            "Cabai merah 10 buah",
            "Bawang merah 8 siung",
            "Bawang putih 5 siung",
            "Lengkuas 2 cm",
            "Serai 2 batang",
            "Daun jeruk 3 lembar",
            "Garam secukupnya"
        ],
        steps: [
            "Haluskan bumbu: cabai merah 10 buah, bawang merah 8 siung, bawang putih 5 siung, dan lengkuas 2 cm",
            "Tumis bumbu halus dengan sedikit minyak hingga harum dan matang, sekitar 10 menit",
            "Masukkan daging sapi 500g yang sudah dipotong kotak, aduk hingga berubah warna dan tercampur bumbu",
            "Tuang santan kental 500ml, tambahkan serai 2 batang yang sudah dimemarkan dan daun jeruk 3 lembar",
            "Tambahkan garam secukupnya, aduk rata",
            "Masak dengan api kecil hingga santan menyusut dan daging empuk, sekitar 3-4 jam",
            "Aduk sesekali setiap 20-30 menit agar tidak gosong di bagian bawah",
            "Teruskan memasak hingga bumbu mengering dan berminyak, rendang berubah warna menjadi coklat tua",
            "Rendang siap disajikan dengan nasi hangat atau lemang"
        ],
        videoUrl: "https://www.youtube.com/embed/jKnGd7gUMLw"
    },
    {
        id: 3,
        title: "Gado-Gado",
        image: "https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=600&q=80",
        ingredients: ["Sayuran", "Tahu", "Tempe", "Telur", "..."],
        origin: "lokal",
        method: "rebus",
        difficulty: "mudah",
        prepTime: "45 menit",
        detailedIngredients: [
            "Kangkung 1 ikat",
            "Kol 150g",
            "Tauge 100g",
            "Tahu 3 potong",
            "Tempe 100g",
            "Telur 2 butir",
            "Bumbu kacang 200g",
            "Kerupuk secukupnya"
        ],
        steps: [
            "Rebus kangkung 1 ikat yang sudah dicuci dalam air mendidih selama 2 menit, tiriskan",
            "Rebus kol 150g yang sudah dipotong selama 3 menit, tiriskan",
            "Rebus tauge 100g selama 1 menit, segera angkat dan tiriskan",
            "Goreng tahu 3 potong dan tempe 100g hingga kecoklatan, tiriskan",
            "Rebus telur 2 butir hingga matang (10 menit), kupas dan belah menjadi 2 atau 4 bagian",
            "Untuk bumbu kacang: haluskan kacang tanah 200g yang sudah digoreng, tambahkan air 150ml, gula merah 2 sdm, garam 1 sdt, dan cabai rawit 3 buah (sesuai selera)",
            "Masak bumbu kacang dengan api kecil sambil diaduk hingga mengental dan berminyak",
            "Susun semua sayuran, tahu, tempe, dan telur di piring",
            "Siram dengan bumbu kacang, taburi kerupuk, sajikan"
        ],
        videoUrl: "https://www.youtube.com/embed/ql2uEtkB3xU"
    },
    {
        id: 4,
        title: "Sate Ayam",
        image: "https://images.unsplash.com/photo-1529042410759-befb1204b468?w=600&q=80",
        ingredients: ["Ayam", "Bumbu Kacang", "Kecap"],
        origin: "lokal",
        method: "bakar",
        difficulty: "sedang",
        prepTime: "1 jam",
        detailedIngredients: [
            "Daging ayam 500g",
            "Kecap manis 3 sdm",
            "Bawang putih 4 siung",
            "Garam 1 sdt",
            "Merica 1/2 sdt",
            "Bumbu kacang 150g",
            "Tusuk sate secukupnya"
        ],
        steps: [
            "Potong daging ayam 500g menjadi potongan dadu sedang (2x2 cm)",
            "Haluskan bawang putih 4 siung, campur dengan kecap manis 3 sdm, garam 1 sdt, dan merica 1/2 sdt",
            "Marinasi potongan ayam dengan bumbu, diamkan minimal 30 menit dalam kulkas",
            "Tusuk potongan ayam ke tusuk sate, 5-6 potong per tusuk",
            "Panaskan pemanggang atau grill dengan api sedang",
            "Panggang sate sambil sesekali diolesi sisa bumbu marinasi, bolak-balik hingga matang (15-20 menit)",
            "Untuk bumbu kacang: haluskan kacang tanah 150g goreng, tambahkan kecap manis 2 sdm, air 100ml, gula 1 sdm, cabai rawit 2 buah",
            "Masak bumbu kacang sambil diaduk hingga mengental",
            "Sajikan sate dengan bumbu kacang, irisan bawang merah, dan lontong"
        ],
        videoUrl: "https://www.youtube.com/embed/j5MMxwfLZ7o"
    },
    {
        id: 5,
        title: "Ayam Geprek",
        image: "https://images.unsplash.com/photo-1610057099443-fde8c4d50f91?w=600&q=80",
        ingredients: ["Ayam", "Cabai", "Bawang"],
        origin: "lokal",
        method: "goreng",
        difficulty: "mudah",
        prepTime: "40 menit",
        detailedIngredients: [
            "Ayam fillet 300g",
            "Tepung terigu 100g",
            "Cabai rawit 15 buah",
            "Bawang putih 5 siung",
            "Tomat 1 buah",
            "Garam 1 sdt",
            "Kaldu bubuk 1/2 sdt"
        ],
        steps: [
            "Marinasi ayam fillet 300g dengan garam 1/2 sdt dan kaldu bubuk 1/2 sdt, diamkan 15 menit",
            "Lumuri ayam dengan tepung terigu 100g hingga rata",
            "Panaskan minyak goreng dengan api sedang",
            "Goreng ayam hingga kecoklatan dan matang sempurna (8-10 menit), tiriskan",
            "Ulek kasar cabai rawit 15 buah, bawang putih 5 siung, tomat 1 buah, dan garam 1/2 sdt",
            "Letakkan ayam goreng di atas cobek atau piring",
            "Geprek ayam menggunakan ulekan hingga sedikit pipih",
            "Tuang sambal ulek di atas ayam yang sudah digeprek",
            "Sajikan dengan nasi hangat dan lalapan"
        ],
        videoUrl: "https://www.youtube.com/embed/zIYwRSN6N5s"
    },
    {
        id: 6,
        title: "Soto Ayam",
        image: "https://images.unsplash.com/photo-1547928576-877a4cb03a5e?w=600&q=80",
        ingredients: ["Ayam", "Kunyit", "Serai", "..."],
        origin: "lokal",
        method: "rebus",
        difficulty: "sedang",
        prepTime: "1.5 jam",
        detailedIngredients: [
            "Ayam 500g",
            "Air 1.5 liter",
            "Kunyit 2 cm",
            "Serai 2 batang",
            "Daun salam 2 lembar",
            "Bawang merah 6 siung",
            "Bawang putih 4 siung",
            "Garam 1 sdt",
            "Merica 1/2 sdt"
        ],
        steps: [
            "Rebus ayam 500g dalam air 1.5 liter hingga mendidih, buang buih yang muncul",
            "Haluskan bawang merah 6 siung, bawang putih 4 siung, kunyit 2 cm",
            "Tumis bumbu halus hingga harum (5 menit)",
            "Masukkan bumbu tumis ke dalam rebusan ayam",
            "Tambahkan serai 2 batang yang dimemarkan, daun salam 2 lembar, garam 1 sdt, dan merica 1/2 sdt",
            "Masak dengan api kecil selama 45 menit hingga ayam empuk",
            "Angkat ayam, suwir-suwir dagingnya",
            "Sajikan soto dengan taburan bawang goreng, seledri, dan perasan jeruk nipis",
            "Tambahkan pelengkap: lontong, telur rebus, dan kerupuk"
        ],
        videoUrl: "https://www.youtube.com/embed/r4EO0VyL_OQ"
    }
];

// Get favorite recipes from localStorage
function getFavoriteRecipes() {
    const favorites = localStorage.getItem('favoriteRecipes');
    return favorites ? JSON.parse(favorites) : [];
}

// Save favorite recipes to localStorage
function saveFavoriteRecipes(favorites) {
    localStorage.setItem('favoriteRecipes', JSON.stringify(favorites));
}

// Check if recipe is favorite
function isFavorite(recipeId) {
    const favorites = getFavoriteRecipes();
    return favorites.includes(recipeId);
}

// Toggle favorite recipe
function toggleFavoriteDetail() {
    const recipeId = getCurrentRecipeId();
    if (!recipeId) return;

    let favorites = getFavoriteRecipes();
    const index = favorites.indexOf(recipeId);

    if (index > -1) {
        // Remove from favorites
        favorites.splice(index, 1);
    } else {
        // Add to favorites
        favorites.push(recipeId);
    }

    saveFavoriteRecipes(favorites);
    updateFavoriteButtonState(recipeId);
    
    // Refresh favorite page if it's currently active
    const favoritePage = document.getElementById('favoritePage');
    if (favoritePage && favoritePage.classList.contains('active')) {
        if (typeof renderFavorites === 'function') {
            renderFavorites();
        }
    }
    
    // Refresh home favorite section if home page is active
    const homePage = document.getElementById('homePage');
    if (homePage && homePage.classList.contains('active')) {
        if (typeof renderHomeFavorites === 'function') {
            renderHomeFavorites();
        }
    }
}

// Get current recipe ID from detail page
function getCurrentRecipeId() {
    const detailTitle = document.getElementById('detailTitle');
    if (!detailTitle) return null;
    
    const titleText = detailTitle.textContent;
    const recipe = recipes.find(r => r.title === titleText);
    return recipe ? recipe.id : null;
}

// Update favorite button state
function updateFavoriteButtonState(recipeId) {
    const favoriteBtn = document.getElementById('favoriteBtnDetail');
    if (!favoriteBtn) return;

    const isFav = isFavorite(recipeId);
    const icon = favoriteBtn.querySelector('i');

    if (isFav) {
        favoriteBtn.classList.add('active');
        icon.className = 'fas fa-heart';
        favoriteBtn.title = 'Hapus dari Favorit';
    } else {
        favoriteBtn.classList.remove('active');
        icon.className = 'far fa-heart';
        favoriteBtn.title = 'Tambahkan ke Favorit';
    }
}


<?php

namespace Database\Seeders;

use App\Models\Recipe;
use App\Models\Ingredient;
use App\Models\RecipeStep;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recipes = [
            [
                'title' => 'Nasi Goreng Spesial',
                'description' => 'Resep nasi goreng spesial yang lezat dan mudah dibuat',
                'image' => null,
                'origin' => 'lokal',
                'method' => 'goreng',
                'difficulty' => 'mudah',
                'prep_time' => '30 menit',
                'video_url' => 'https://www.youtube.com/embed/IaXsWQAI2j4',
                'is_trending' => true,
                'ingredients' => [
                    ['name' => 'Nasi', 'quantity' => '500g'],
                    ['name' => 'Telur', 'quantity' => '2 butir'],
                    ['name' => 'Bawang Merah', 'quantity' => '5 siung'],
                    ['name' => 'Bawang Putih', 'quantity' => '3 siung'],
                    ['name' => 'Kecap Manis', 'quantity' => '3 sdm'],
                    ['name' => 'Ayam', 'quantity' => '150g'],
                ],
                'steps' => [
                    'Panaskan minyak goreng dalam wajan dengan api sedang',
                    'Tumis bawang merah dan bawang putih hingga harum',
                    'Masukkan ayam fillet yang sudah dipotong dadu, aduk hingga berubah warna',
                    'Sisihkan tumisan ke pinggir wajan, masukkan telur, orak-arik hingga matang',
                    'Masukkan nasi putih, aduk rata dengan bumbu dan telur',
                    'Tambahkan kecap manis, garam, dan merica bubuk',
                    'Aduk terus dengan api besar selama 3-5 menit hingga nasi tercampur rata',
                    'Koreksi rasa, angkat dan sajikan selagi hangat',
                ],
            ],
            [
                'title' => 'Rendang Daging',
                'description' => 'Rendang daging sapi yang empuk dan bumbunya meresap sempurna',
                'image' => null,
                'origin' => 'lokal',
                'method' => 'rebus',
                'difficulty' => 'sulit',
                'prep_time' => '3-4 jam',
                'video_url' => 'https://www.youtube.com/embed/jKnGd7gUMLw',
                'is_trending' => true,
                'ingredients' => [
                    ['name' => 'Daging Sapi', 'quantity' => '500g'],
                    ['name' => 'Santan', 'quantity' => '500ml'],
                    ['name' => 'Cabai Merah', 'quantity' => '10 buah'],
                    ['name' => 'Bawang Merah', 'quantity' => '8 siung'],
                    ['name' => 'Bawang Putih', 'quantity' => '5 siung'],
                    ['name' => 'Lengkuas', 'quantity' => '2 cm'],
                    ['name' => 'Serai', 'quantity' => '2 batang'],
                    ['name' => 'Daun Jeruk', 'quantity' => '3 lembar'],
                ],
                'steps' => [
                    'Haluskan bumbu: cabai merah, bawang merah, bawang putih, dan lengkuas',
                    'Tumis bumbu halus dengan sedikit minyak hingga harum dan matang, sekitar 10 menit',
                    'Masukkan daging sapi yang sudah dipotong kotak, aduk hingga berubah warna',
                    'Tuang santan kental, tambahkan serai yang sudah dimemarkan dan daun jeruk',
                    'Tambahkan garam secukupnya, aduk rata',
                    'Masak dengan api kecil hingga santan menyusut dan daging empuk, sekitar 3-4 jam',
                    'Aduk sesekali setiap 20-30 menit agar tidak gosong',
                    'Teruskan memasak hingga bumbu mengering dan berminyak',
                    'Rendang siap disajikan dengan nasi hangat',
                ],
            ],
            [
                'title' => 'Gado-Gado',
                'description' => 'Gado-gado dengan bumbu kacang yang nikmat',
                'image' => null,
                'origin' => 'lokal',
                'method' => 'rebus',
                'difficulty' => 'mudah',
                'prep_time' => '45 menit',
                'video_url' => 'https://www.youtube.com/embed/ql2uEtkB3xU',
                'is_trending' => true,
                'ingredients' => [
                    ['name' => 'Kangkung', 'quantity' => '1 ikat'],
                    ['name' => 'Kol', 'quantity' => '150g'],
                    ['name' => 'Tauge', 'quantity' => '100g'],
                    ['name' => 'Tahu', 'quantity' => '3 potong'],
                    ['name' => 'Tempe', 'quantity' => '100g'],
                    ['name' => 'Telur', 'quantity' => '2 butir'],
                    ['name' => 'Bumbu Kacang', 'quantity' => '200g'],
                ],
                'steps' => [
                    'Rebus kangkung yang sudah dicuci dalam air mendidih selama 2 menit, tiriskan',
                    'Rebus kol yang sudah dipotong selama 3 menit, tiriskan',
                    'Rebus tauge selama 1 menit, segera angkat dan tiriskan',
                    'Goreng tahu dan tempe hingga kecoklatan, tiriskan',
                    'Rebus telur hingga matang, kupas dan belah',
                    'Untuk bumbu kacang: haluskan kacang tanah yang sudah digoreng',
                    'Masak bumbu kacang dengan api kecil sambil diaduk hingga mengental',
                    'Susun semua sayuran, tahu, tempe, dan telur di piring',
                    'Siram dengan bumbu kacang, taburi kerupuk, sajikan',
                ],
            ],
            [
                'title' => 'Sate Ayam',
                'description' => 'Sate ayam dengan bumbu kacang yang lezat',
                'image' => null,
                'origin' => 'lokal',
                'method' => 'bakar',
                'difficulty' => 'sedang',
                'prep_time' => '1 jam',
                'video_url' => 'https://www.youtube.com/embed/j5MMxwfLZ7o',
                'is_trending' => true,
                'ingredients' => [
                    ['name' => 'Ayam', 'quantity' => '500g'],
                    ['name' => 'Kecap Manis', 'quantity' => '3 sdm'],
                    ['name' => 'Bawang Putih', 'quantity' => '4 siung'],
                    ['name' => 'Garam', 'quantity' => '1 sdt'],
                    ['name' => 'Merica', 'quantity' => '1/2 sdt'],
                    ['name' => 'Bumbu Kacang', 'quantity' => '150g'],
                ],
                'steps' => [
                    'Potong daging ayam menjadi potongan dadu sedang',
                    'Haluskan bawang putih, campur dengan kecap manis, garam, dan merica',
                    'Marinasi potongan ayam dengan bumbu, diamkan minimal 30 menit',
                    'Tusuk potongan ayam ke tusuk sate, 5-6 potong per tusuk',
                    'Panaskan pemanggang atau grill dengan api sedang',
                    'Panggang sate sambil sesekali diolesi sisa bumbu marinasi',
                    'Untuk bumbu kacang: haluskan kacang tanah goreng',
                    'Masak bumbu kacang sambil diaduk hingga mengental',
                    'Sajikan sate dengan bumbu kacang dan lontong',
                ],
            ],
            [
                'title' => 'Ayam Geprek',
                'description' => 'Ayam geprek dengan sambal yang pedas dan nikmat',
                'image' => null,
                'origin' => 'lokal',
                'method' => 'goreng',
                'difficulty' => 'mudah',
                'prep_time' => '40 menit',
                'video_url' => 'https://www.youtube.com/embed/zIYwRSN6N5s',
                'is_trending' => false,
                'ingredients' => [
                    ['name' => 'Ayam', 'quantity' => '300g'],
                    ['name' => 'Tepung Terigu', 'quantity' => '100g'],
                    ['name' => 'Cabai Rawit', 'quantity' => '15 buah'],
                    ['name' => 'Bawang Putih', 'quantity' => '5 siung'],
                    ['name' => 'Tomat', 'quantity' => '1 buah'],
                    ['name' => 'Garam', 'quantity' => '1 sdt'],
                ],
                'steps' => [
                    'Marinasi ayam fillet dengan garam dan kaldu bubuk, diamkan 15 menit',
                    'Lumuri ayam dengan tepung terigu hingga rata',
                    'Panaskan minyak goreng dengan api sedang',
                    'Goreng ayam hingga kecoklatan dan matang sempurna, tiriskan',
                    'Ulek kasar cabai rawit, bawang putih, tomat, dan garam',
                    'Letakkan ayam goreng di atas cobek atau piring',
                    'Geprek ayam menggunakan ulekan hingga sedikit pipih',
                    'Tuang sambal ulek di atas ayam yang sudah digeprek',
                    'Sajikan dengan nasi hangat dan lalapan',
                ],
            ],
        ];

        foreach ($recipes as $recipeData) {
            $recipe = Recipe::create([
                'title' => $recipeData['title'],
                'slug' => Str::slug($recipeData['title']),
                'description' => $recipeData['description'],
                'image' => $recipeData['image'],
                'origin' => $recipeData['origin'],
                'method' => $recipeData['method'],
                'difficulty' => $recipeData['difficulty'],
                'prep_time' => $recipeData['prep_time'],
                'video_url' => $recipeData['video_url'],
                'is_trending' => $recipeData['is_trending'] ?? false,
                'user_id' => 1, // Admin user
            ]);

            // Attach ingredients
            foreach ($recipeData['ingredients'] as $ingredientData) {
                $ingredient = Ingredient::where('name', $ingredientData['name'])->first();
                if ($ingredient) {
                    $recipe->ingredients()->attach($ingredient->id, [
                        'quantity' => $ingredientData['quantity'],
                    ]);
                }
            }

            // Create steps
            foreach ($recipeData['steps'] as $index => $step) {
                RecipeStep::create([
                    'recipe_id' => $recipe->id,
                    'step_number' => $index + 1,
                    'instruction' => $step,
                ]);
            }
        }
    }
}
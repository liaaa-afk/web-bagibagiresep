<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ingredients = [
            'Nasi',
            'Telur',
            'Bawang Merah',
            'Bawang Putih',
            'Kecap Manis',
            'Ayam',
            'Daging Sapi',
            'Santan',
            'Cabai Merah',
            'Cabai Rawit',
            'Lengkuas',
            'Serai',
            'Daun Jeruk',
            'Garam',
            'Merica',
            'Kunyit',
            'Daun Salam',
            'Tahu',
            'Tempe',
            'Sayuran',
            'Kangkung',
            'Kol',
            'Tauge',
            'Kerupuk',
            'Bumbu Kacang',
            'Tusuk Sate',
            'Tepung Terigu',
            'Tomat',
            'Kaldu Bubuk',
            'Air',
        ];

        foreach ($ingredients as $ingredient) {
            Ingredient::create([
                'name' => $ingredient,
            ]);
        }
    }
}

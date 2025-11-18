<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;

class TrendingController extends Controller
{
    /**
     * Toggle trending status for a recipe
     */
    public function toggle($recipeId)
    {
        // Find recipe by ID (not slug) for admin route
        $recipe = Recipe::findOrFail($recipeId);
        
        // Check if trying to set as trending
        if (!$recipe->is_trending) {
            // Count current trending recipes
            $trendingCount = Recipe::where('is_trending', true)->count();
            
            // If already 4 trending recipes, prevent adding more
            if ($trendingCount >= 4) {
                return back()->with('error', 'Maksimal hanya 4 resep yang bisa ditandai sebagai trending. Hapus centang pada resep lain terlebih dahulu.');
            }
            
            // Set as trending - use update to ensure boolean is saved correctly
            $recipe->update(['is_trending' => true]);
            
            return back()->with('success', 'Resep "' . $recipe->title . '" berhasil ditambahkan ke Trending.');
        } else {
            // Remove from trending - use update to ensure boolean is saved correctly
            $recipe->update(['is_trending' => false]);
            
            return back()->with('success', 'Resep "' . $recipe->title . '" berhasil dihapus dari Trending.');
        }
    }
}

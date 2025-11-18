<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the home page
     */
    public function home()
    {
        // Get recipes marked as trending (max 4) - only existing recipes
        $trendingRecipes = Recipe::where('is_trending', true)
            ->whereNotNull('title')
            ->whereNotNull('slug')
            ->latest()
            ->take(4)
            ->get();

        // Get favorite recipes for logged-in user only - NO ingredients relation
        $favoriteRecipes = collect();
        if (auth()->check()) {
            $favoriteRecipes = auth()->user()
                ->favorites()
                ->whereNotNull('title')
                ->whereNotNull('slug')
                ->orderBy('favorites.created_at', 'desc')
                ->take(3)
                ->get();
        }

        return view('home', compact('trendingRecipes', 'favoriteRecipes'));
    }

    /**
     * Display the category page
     */
    public function category(Request $request)
    {
        $query = Recipe::with(['ingredients']);

        // Filter by origin
        $origin = $request->get('origin', 'lokal');
        $query->where('origin', $origin);

        // Filter by method
        if ($request->has('method') && $request->method !== 'semua') {
            $query->where('method', $request->method);
        }

        // Filter by difficulty
        if ($request->has('difficulty') && $request->difficulty !== 'semua') {
            $query->where('difficulty', $request->difficulty);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('ingredients', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $recipes = $query->latest()->paginate(12)->withQueryString();

        return view('category', compact('recipes', 'origin'));
    }

    /**
     * Display the favorite page
     */
    public function favorite(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('home')
                ->with('error', 'Anda harus login terlebih dahulu.');
        }

        $query = $user->favorites()->with(['ingredients', 'steps']);

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('ingredients', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $recipes = $query->orderBy('favorites.created_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        return view('favorite', compact('recipes'));
    }

    /**
     * Display the recipe detail page
     */
    public function rd(Recipe $recipe)
    {
        $recipe->load(['ingredients', 'steps', 'user']);

        // Get similar recipes
        $similarRecipes = Recipe::where('id', '!=', $recipe->id)
            ->where(function($q) use ($recipe) {
                $q->where('method', $recipe->method)
                  ->orWhere('difficulty', $recipe->difficulty);
            })
            ->with(['ingredients'])
            ->take(2)
            ->get();

        // Check if favorited by current user
        $isFavorited = false;
        if (auth()->check()) {
            $isFavorited = $recipe->isFavoritedBy(auth()->id());
        }

        return view('RD', compact('recipe', 'similarRecipes', 'isFavorited'));
    }

    /**
     * Display the admin dashboard
     */
    public function admin()
    {
        $totalRecipes = Recipe::count();
        $totalIngredients = \App\Models\Ingredient::count();
        $totalUsers = \App\Models\User::count();
        $totalFavorites = \App\Models\Favorite::count();

        $recentRecipes = Recipe::with(['ingredients'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRecipes',
            'totalIngredients',
            'totalUsers',
            'totalFavorites',
            'recentRecipes'
        ));
    }
}

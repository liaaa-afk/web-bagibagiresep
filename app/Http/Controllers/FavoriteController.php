<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Toggle favorite recipe
     */
    public function toggle(Request $request, Recipe $recipe)
    {
        $user = auth()->user();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login terlebih dahulu.',
                ], 401);
            }
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
        }

        $isFavorited = $user->favorites()->where('recipe_id', $recipe->id)->exists();

        if ($isFavorited) {
            $user->favorites()->detach($recipe->id);
            $message = 'Resep dihapus dari favorit.';
        } else {
            $user->favorites()->attach($recipe->id);
            $message = 'Resep ditambahkan ke favorit.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_favorited' => !$isFavorited,
            ]);
        }

        return back()->with('success', $message);
    }
}

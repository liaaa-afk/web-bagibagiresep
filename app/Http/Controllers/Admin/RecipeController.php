<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRecipeRequest;
use App\Http\Requests\UpdateRecipeRequest;
use App\Models\Recipe;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recipes = Recipe::with(['ingredients', 'steps'])
            ->latest()
            ->paginate(10);

        return view('admin.recipes.index', compact('recipes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ingredients = Ingredient::orderBy('name')->get();
        return view('admin.recipes.create', compact('ingredients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRecipeRequest $request)
    {
        try {
            DB::beginTransaction();

            // Handle image upload
            $imagePath = null;
            if ($request->hasFile('image')) {
                try {
                    $image = $request->file('image');
                    $title = Str::slug($request->title);
                    $extension = $image->getClientOriginalExtension();
                    $fileName = time() . '_' . $title . '.' . $extension;
                    
                    // Sanitize filename
                    $fileName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
                    
                    // Store using Storage facade with public disk
                    $imagePath = Storage::disk('public')->putFileAs(
                        'recipes',
                        $image,
                        $fileName
                    );
                    
                    // Verify file was stored
                    if (!Storage::disk('public')->exists($imagePath)) {
                        throw new \Exception('Gagal menyimpan gambar ke storage.');
                    }
                    
                    // Log successful upload with full details
                    Log::info('Image uploaded successfully', [
                        'path' => $imagePath,
                        'full_path' => storage_path('app/public/' . $imagePath),
                        'url' => asset('storage/' . $imagePath)
                    ]);
                } catch (\Exception $e) {
                    Log::error('Image upload failed', [
                        'error' => $e->getMessage(),
                        'file' => $request->file('image')->getClientOriginalName()
                    ]);
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Gagal mengupload gambar: ' . $e->getMessage());
                }
            }

            // Create recipe
            $recipe = Recipe::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'description' => $request->description,
                'image' => $imagePath, // Store relative path: recipes/xxx.jpg
                'origin' => $request->origin,
                'method' => $request->method,
                'difficulty' => $request->difficulty,
                'prep_time' => $request->prep_time,
                'video_url' => $request->video_url,
                'user_id' => auth()->id(),
            ]);
            
            // Log recipe creation with image info
            Log::info('Recipe created', [
                'recipe_id' => $recipe->id,
                'title' => $recipe->title,
                'image_path' => $recipe->image,
                'image_url' => $recipe->image_url
            ]);

            // Attach ingredients
            if ($request->has('ingredients')) {
                foreach ($request->ingredients as $ingredient) {
                    $recipe->ingredients()->attach($ingredient['id'], [
                        'quantity' => $ingredient['quantity'] ?? null,
                    ]);
                }
            }

            // Create steps
            if ($request->has('steps')) {
                foreach ($request->steps as $index => $step) {
                    $recipe->steps()->create([
                        'step_number' => $index + 1,
                        'instruction' => $step,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.recipes.index')
                ->with('success', 'Resep berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Recipe creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Recipe $recipe)
    {
        $recipe->load(['ingredients', 'steps', 'user']);
        return view('admin.recipes.show', compact('recipe'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe)
    {
        $recipe->load(['ingredients', 'steps']);
        $ingredients = Ingredient::orderBy('name')->get();
        return view('admin.recipes.edit', compact('recipe', 'ingredients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRecipeRequest $request, Recipe $recipe)
    {
        try {
            DB::beginTransaction();

            $oldImagePath = $recipe->image;

            // Handle image upload
            if ($request->hasFile('image')) {
                try {
                    $image = $request->file('image');
                    $title = Str::slug($request->title);
                    $extension = $image->getClientOriginalExtension();
                    $fileName = time() . '_' . $title . '.' . $extension;
                    
                    // Sanitize filename
                    $fileName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
                    
                    // Store new image
                    $imagePath = Storage::disk('public')->putFileAs(
                        'recipes',
                        $image,
                        $fileName
                    );
                    
                    // Verify file was stored
                    if (!Storage::disk('public')->exists($imagePath)) {
                        throw new \Exception('Gagal menyimpan gambar baru.');
                    }
                    
                    // Delete old image safely
                    if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                        Storage::disk('public')->delete($oldImagePath);
                        Log::info('Old image deleted', ['path' => $oldImagePath]);
                    }
                    
                    Log::info('Image updated successfully', ['path' => $imagePath]);
                } catch (\Exception $e) {
                    Log::error('Image update failed', [
                        'error' => $e->getMessage(),
                        'file' => $request->file('image')->getClientOriginalName()
                    ]);
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Gagal mengupload gambar: ' . $e->getMessage());
                }
            } else {
                // No new image uploaded, keep existing
                $imagePath = $oldImagePath;
            }

            // Update recipe
            $recipe->update([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'description' => $request->description,
                'image' => $imagePath,
                'origin' => $request->origin,
                'method' => $request->method,
                'difficulty' => $request->difficulty,
                'prep_time' => $request->prep_time,
                'video_url' => $request->video_url,
            ]);

            // Sync ingredients
            $ingredientsData = [];
            if ($request->has('ingredients')) {
                foreach ($request->ingredients as $ingredient) {
                    $ingredientsData[$ingredient['id']] = [
                        'quantity' => $ingredient['quantity'] ?? null,
                    ];
                }
            }
            $recipe->ingredients()->sync($ingredientsData);

            // Delete old steps and create new ones
            $recipe->steps()->delete();
            if ($request->has('steps')) {
                foreach ($request->steps as $index => $step) {
                    $recipe->steps()->create([
                        'step_number' => $index + 1,
                        'instruction' => $step,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.recipes.index')
                ->with('success', 'Resep berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Recipe update failed', [
                'error' => $e->getMessage(),
                'recipe_id' => $recipe->id,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recipe $recipe)
    {
        try {
            DB::beginTransaction();

            // Delete image safely
            if ($recipe->image && Storage::disk('public')->exists($recipe->image)) {
                Storage::disk('public')->delete($recipe->image);
                Log::info('Recipe image deleted', ['path' => $recipe->image]);
            }

            // Delete recipe (soft delete)
            $recipe->delete();

            DB::commit();

            return redirect()->route('admin.recipes.index')
                ->with('success', 'Resep berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Recipe deletion failed', [
                'error' => $e->getMessage(),
                'recipe_id' => $recipe->id
            ]);
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}

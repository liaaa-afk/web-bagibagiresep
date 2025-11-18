<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Recipe extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'origin',
        'method',
        'difficulty',
        'prep_time',
        'video_url',
        'user_id',
        'is_trending',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'is_trending' => 'boolean',
    ];

    protected $appends = ['image_url', 'video_embed_url', 'video_watch_url'];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($recipe) {
            $recipe->generateSlug();
        });

        static::retrieved(function ($recipe) {
            if (empty($recipe->slug) && !empty($recipe->title)) {
                $recipe->generateSlug();
                $recipe->saveQuietly();
            }
        });
    }

    /**
     * Force route-model binding to use slug
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Generate slug from title when needed
     */
    protected function generateSlug(): void
    {
        if (empty($this->title)) {
            return;
        }

        if ($this->isDirty('title') || empty($this->slug)) {
            $this->slug = Str::slug($this->title);
        }
    }

    /**
     * Get the user that owns the recipe
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the ingredients for the recipe
     */
    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'recipe_ingredients')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * Get the steps for the recipe
     */
    public function steps()
    {
        return $this->hasMany(RecipeStep::class)->orderBy('step_number');
    }

    /**
     * Get users who favorited this recipe
     */
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    /**
     * Direct access to favorites pivot records
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Check if recipe is favorited by user
     */
    public function isFavoritedBy($userId)
    {
        return $this->favoritedBy()->where('user_id', $userId)->exists();
    }

    /**
     * Extract clean YouTube video ID from various URL formats
     */
    protected function extractYoutubeId(?string $url): ?string
    {
        if (!$url || !Str::contains($url, ['youtube.com', 'youtu.be'])) {
            return null;
        }

        $parsedUrl = parse_url($url);
        $path = $parsedUrl['path'] ?? '';
        $host = $parsedUrl['host'] ?? '';
        $query = $parsedUrl['query'] ?? '';

        if (Str::contains($host, 'youtu.be')) {
            return ltrim($path, '/');
        }

        $pathChecks = ['embed', 'shorts', 'live', 'v'];
        foreach ($pathChecks as $segment) {
            if (Str::contains($path, '/' . $segment . '/')) {
                return trim(Str::after($path, '/' . $segment . '/'), '/');
            }
        }

        parse_str($query, $queryParams);
        if (isset($queryParams['v'])) {
            return $queryParams['v'];
        }

        $segments = array_values(array_filter(explode('/', trim($path, '/'))));
        $lastSegment = end($segments);
        if ($lastSegment && preg_match('/^[A-Za-z0-9_-]{11}$/', $lastSegment)) {
            return $lastSegment;
        }

        return null;
    }

    /**
     * Get image URL
     * Returns the URL to the uploaded image or placeholder if not found
     */
    public function getImageUrlAttribute()
    {
        // Get raw image path from database (access attributes directly to avoid recursion)
        $imagePath = $this->attributes['image'] ?? null;
        
        // If no image path stored in database, return placeholder
        if (empty($imagePath) || trim($imagePath) === '') {
            return 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&q=80';
        }

        // Clean the path - remove any leading slashes or prefixes
        $imagePath = trim($imagePath);
        $imagePath = ltrim($imagePath, '/');
        
        // Remove 'public/' prefix if exists (shouldn't happen, but just in case)
        if (strpos($imagePath, 'public/') === 0) {
            $imagePath = substr($imagePath, 7);
        }
        
        // Remove 'storage/' prefix if exists
        if (strpos($imagePath, 'storage/') === 0) {
            $imagePath = substr($imagePath, 8);
        }
        
        // Ensure path starts with 'recipes/' if it doesn't already
        if (strpos($imagePath, 'recipes/') !== 0 && !empty($imagePath)) {
            $imagePath = 'recipes/' . $imagePath;
        }

        // Build URL using asset() helper
        // This will create: http://domain.com/storage/recipes/xxx.jpg
        $url = asset('storage/' . $imagePath);
        
        return $url;
    }

    /**
     * Get standardized YouTube embed URL for iframe usage
     */
    public function getVideoEmbedUrlAttribute(): ?string
    {
        $rawUrl = $this->attributes['video_url'] ?? null;

        if (!$rawUrl) {
            return null;
        }

        $videoId = $this->extractYoutubeId($rawUrl);

        if ($videoId) {
            return 'https://www.youtube.com/embed/' . $videoId;
        }

        if (Str::contains($rawUrl, 'youtube.com/embed/')) {
            return $rawUrl;
        }

        return null;
    }

    /**
     * Get clean watch URL for opening video on YouTube
     */
    public function getVideoWatchUrlAttribute(): ?string
    {
        $rawUrl = $this->attributes['video_url'] ?? null;

        if (!$rawUrl) {
            return null;
        }

        $videoId = $this->extractYoutubeId($rawUrl);

        if ($videoId) {
            return 'https://www.youtube.com/watch?v=' . $videoId;
        }

        return $rawUrl;
    }
}

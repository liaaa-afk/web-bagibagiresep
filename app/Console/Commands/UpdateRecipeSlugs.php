<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Recipe;
use Illuminate\Support\Str;

class UpdateRecipeSlugs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'recipes:update-slugs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update all recipes that do not have slugs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating recipe slugs...');

        $recipes = Recipe::whereNull('slug')
            ->orWhere('slug', '')
            ->get();

        if ($recipes->isEmpty()) {
            $this->info('All recipes already have slugs.');
            return 0;
        }

        $bar = $this->output->createProgressBar($recipes->count());
        $bar->start();

        $updated = 0;
        foreach ($recipes as $recipe) {
            if (empty($recipe->slug) && !empty($recipe->title)) {
                $slug = Str::slug($recipe->title);
                
                // Ensure slug is unique
                $originalSlug = $slug;
                $counter = 1;
                while (Recipe::where('slug', $slug)->where('id', '!=', $recipe->id)->exists()) {
                    $slug = $originalSlug . '-' . $counter;
                    $counter++;
                }

                $recipe->slug = $slug;
                $recipe->saveQuietly();
                $updated++;
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Updated {$updated} recipe(s) with slugs.");

        return 0;
    }
}

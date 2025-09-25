<?php

namespace App\Console\Commands;

use App\Models\Category;
use Illuminate\Console\Command;

class RecalculateCategorySortOrder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'categories:recalculate-sort-order 
                            {--type= : Recalculate only for specific type (product|service)}
                            {--parent= : Recalculate only for subcategories of specific parent ID}
                            {--dry-run : Show what would be changed without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate sort order for categories based on type and parent relationships';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->option('type');
        $parentId = $this->option('parent');
        $dryRun = $this->option('dry-run');

        $this->info('Starting category sort order recalculation...');

        if ($dryRun) {
            $this->warn('DRY RUN MODE - No changes will be made');
        }

        // Recalculate main categories (no parent)
        $this->recalculateMainCategories($type, $dryRun);

        // Recalculate subcategories
        $this->recalculateSubcategories($type, $parentId, $dryRun);

        $this->info('Category sort order recalculation completed!');
    }

    /**
     * Recalculate sort order for main categories (no parent)
     */
    private function recalculateMainCategories(?string $type, bool $dryRun): void
    {
        $query = Category::whereNull('parent_id');
        
        if ($type) {
            $query->where('type', $type);
        }

        $categories = $query->orderBy('type')->orderBy('name')->get();
        
        if ($categories->isEmpty()) {
            $this->line('No main categories found to recalculate.');
            return;
        }

        $this->info("Recalculating {$categories->count()} main categories...");

        $currentSortOrder = 1;
        $currentType = null;

        foreach ($categories as $category) {
            // Reset sort order when type changes
            if ($currentType !== $category->type) {
                $currentSortOrder = 1;
                $currentType = $category->type;
                $this->line("  Processing {$category->type} categories...");
            }

            if (!$dryRun) {
                $category->update(['sort_order' => $currentSortOrder]);
            }

            $this->line("    {$category->name} -> sort_order: {$currentSortOrder}");
            $currentSortOrder++;
        }
    }

    /**
     * Recalculate sort order for subcategories
     */
    private function recalculateSubcategories(?string $type, ?int $parentId, bool $dryRun): void
    {
        $query = Category::whereNotNull('parent_id');
        
        if ($type) {
            $query->where('type', $type);
        }

        if ($parentId) {
            $query->where('parent_id', $parentId);
        }

        $categories = $query->with('parent')
            ->orderBy('parent_id')
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        if ($categories->isEmpty()) {
            $this->line('No subcategories found to recalculate.');
            return;
        }

        $this->info("Recalculating {$categories->count()} subcategories...");

        $currentSortOrder = 1;
        $currentParentId = null;
        $currentType = null;

        foreach ($categories as $category) {
            // Reset sort order when parent or type changes
            if ($currentParentId !== $category->parent_id || $currentType !== $category->type) {
                $currentSortOrder = 1;
                $currentParentId = $category->parent_id;
                $currentType = $category->type;
                $this->line("  Processing subcategories of {$category->parent->name} ({$category->type})...");
            }

            if (!$dryRun) {
                $category->update(['sort_order' => $currentSortOrder]);
            }

            $this->line("    {$category->name} -> sort_order: {$currentSortOrder}");
            $currentSortOrder++;
        }
    }
}

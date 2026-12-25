<?php

namespace App\Console\Commands;

use App\Models\Article;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PruneOrphanedArticleImages extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'articles:prune-images {--hours=24 : Minimum age in hours before pruning unreferenced images}';

    /**
     * The console command description.
     */
    protected $description = 'Remove orphaned inline article content images not referenced by any article';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $disk = Storage::disk('public');
        if (!$disk->exists('articles/content')) {
            $this->info('No article content images directory found.');
            return self::SUCCESS;
        }

        $cutoff = now()->subHours((int) $this->option('hours'))->timestamp;
        $files = $disk->allFiles('articles/content');
        $deleted = 0;

        foreach ($files as $path) {
            if ($disk->lastModified($path) > $cutoff) {
                continue;
            }

            $isReferenced = Article::where('content', 'like', "%{$path}%")->exists();
            if (!$isReferenced) {
                $disk->delete($path);
                $deleted++;
            }
        }

        $this->info("Pruned {$deleted} orphaned article image(s).");
        return self::SUCCESS;
    }
}

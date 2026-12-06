<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Services\ImageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateImageThumbnails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:thumbnails {--force : Regenerate thumbnails that already exist}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate missing thumbnails for uploaded post images';

    /**
     * Execute the console command.
     */
    public function handle(ImageService $images): int
    {
        $generated = 0;
        $missing = 0;

        Post::query()
            ->whereNotNull('imagen')
            ->orderBy('id')
            ->chunkById(100, function ($posts) use ($images, &$generated, &$missing) {
                foreach ($posts as $post) {
                    if (! File::exists(public_path('uploads/'.$post->imagen))) {
                        $missing++;

                        continue;
                    }

                    if ($images->generatePostThumbnail($post->imagen, (bool) $this->option('force'))) {
                        $generated++;
                    }
                }
            });

        $this->info("{$generated} miniatura(s) generada(s).");

        if ($missing > 0) {
            $this->warn("{$missing} imagen(es) de origen no encontrada(s).");
        }

        return self::SUCCESS;
    }
}

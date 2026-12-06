<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CleanOrphanUploads extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'uploads:clean {--dry-run : Show the files that would be deleted without deleting them}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete uploaded images that are no longer referenced by a post or a user';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $postImages = Post::query()->whereNotNull('imagen')->pluck('imagen')->all();

        $deleted = $this->cleanDirectory(
            public_path('uploads'),
            $postImages,
        );

        $deleted += $this->cleanDirectory(
            public_path('uploads/thumbs'),
            $postImages,
        );

        $deleted += $this->cleanDirectory(
            public_path('perfiles'),
            User::query()->whereNotNull('imagen')->pluck('imagen')->all(),
        );

        $this->info($this->option('dry-run')
            ? "{$deleted} archivo(s) se eliminarían."
            : "{$deleted} archivo(s) eliminado(s).");

        return self::SUCCESS;
    }

    /**
     * @param  array<int, string>  $referencedFiles
     */
    private function cleanDirectory(string $directory, array $referencedFiles): int
    {
        if (! File::isDirectory($directory)) {
            return 0;
        }

        $referencedFiles = array_flip($referencedFiles);
        $deleted = 0;

        foreach (File::files($directory) as $file) {
            $filename = $file->getFilename();

            if (str_starts_with($filename, '.') || isset($referencedFiles[$filename])) {
                continue;
            }

            if (! $this->option('dry-run')) {
                File::delete($file->getPathname());
            }

            $deleted++;
        }

        return $deleted;
    }
}

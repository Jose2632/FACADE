<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;

class ImageService
{
    public const POST_DIRECTORY = 'uploads';

    public const POST_THUMBNAIL_DIRECTORY = 'uploads/thumbs';

    public const AVATAR_DIRECTORY = 'perfiles';

    public function storePostImage(UploadedFile $file, string $filename): void
    {
        $fullPath = public_path(self::POST_DIRECTORY.'/'.$filename);
        $thumbnailPath = public_path(self::POST_THUMBNAIL_DIRECTORY.'/'.$filename);

        File::ensureDirectoryExists(dirname($fullPath));
        File::ensureDirectoryExists(dirname($thumbnailPath));

        Image::decode($file)->cover(1000, 1000)->save($fullPath);
        Image::decodePath($fullPath)->cover(600, 600)->save($thumbnailPath);
    }

    public function storeAvatar(UploadedFile $file, string $filename): void
    {
        $path = public_path(self::AVATAR_DIRECTORY.'/'.$filename);

        File::ensureDirectoryExists(dirname($path));

        Image::decode($file)->cover(400, 400)->save($path);
    }

    public function generatePostThumbnail(string $filename, bool $force = false): bool
    {
        $sourcePath = public_path(self::POST_DIRECTORY.'/'.$filename);
        $thumbnailPath = public_path(self::POST_THUMBNAIL_DIRECTORY.'/'.$filename);

        if (! File::exists($sourcePath)) {
            return false;
        }

        if (File::exists($thumbnailPath) && ! $force) {
            return false;
        }

        File::ensureDirectoryExists(dirname($thumbnailPath));

        Image::decodePath($sourcePath)->cover(600, 600)->save($thumbnailPath);

        return true;
    }

    public function deletePostImage(string $filename): void
    {
        $this->delete([
            public_path(self::POST_DIRECTORY.'/'.$filename),
            public_path(self::POST_THUMBNAIL_DIRECTORY.'/'.$filename),
        ]);
    }

    public function deleteAvatar(string $filename): void
    {
        $this->delete([
            public_path(self::AVATAR_DIRECTORY.'/'.$filename),
        ]);
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function delete(array $paths): void
    {
        foreach ($paths as $path) {
            if (File::exists($path)) {
                File::delete($path);
            }
        }
    }
}

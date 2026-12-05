<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class CleanOrphanUploadsTest extends TestCase
{
    use RefreshDatabase;

    private ?string $temporaryPublicPath = null;

    protected function tearDown(): void
    {
        if ($this->temporaryPublicPath !== null) {
            File::deleteDirectory($this->temporaryPublicPath);
        }

        parent::tearDown();
    }

    public function test_it_removes_only_files_that_are_not_referenced(): void
    {
        $path = $this->useTemporaryPublicPath();

        $user = User::factory()->create(['imagen' => 'avatar.jpg']);
        Post::factory()->for($user)->create(['imagen' => 'post.jpg']);

        File::put($path.'/uploads/post.jpg', 'image');
        File::put($path.'/uploads/orphan.jpg', 'image');
        File::put($path.'/perfiles/avatar.jpg', 'image');
        File::put($path.'/perfiles/orphan.jpg', 'image');

        $this->artisan('uploads:clean')->assertSuccessful();

        $this->assertFileExists($path.'/uploads/post.jpg');
        $this->assertFileDoesNotExist($path.'/uploads/orphan.jpg');
        $this->assertFileExists($path.'/perfiles/avatar.jpg');
        $this->assertFileDoesNotExist($path.'/perfiles/orphan.jpg');
    }

    public function test_the_dry_run_option_keeps_every_file(): void
    {
        $path = $this->useTemporaryPublicPath();

        File::put($path.'/uploads/orphan.jpg', 'image');

        $this->artisan('uploads:clean', ['--dry-run' => true])->assertSuccessful();

        $this->assertFileExists($path.'/uploads/orphan.jpg');
    }

    private function useTemporaryPublicPath(): string
    {
        $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.'facade-clean-'.Str::uuid();

        if (! mkdir($path.'/uploads', 0700, true)) {
            throw new \RuntimeException('Could not create the temporary public directory.');
        }

        mkdir($path.'/perfiles', 0700, true);

        $this->temporaryPublicPath = $path;
        $this->app->usePublicPath($path);

        return $path;
    }
}

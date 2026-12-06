<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class ImageOptimizationTest extends TestCase
{
    use RefreshDatabase;

    private ?string $temporaryPublicPath = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        if ($this->temporaryPublicPath !== null) {
            File::deleteDirectory($this->temporaryPublicPath);
        }

        parent::tearDown();
    }

    public function test_uploading_a_post_image_creates_a_thumbnail(): void
    {
        $path = $this->useTemporaryPublicPath();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('imagenes.store'), [
            'file' => UploadedFile::fake()->image('photo.jpg', 1200, 1200),
        ])->assertOk();

        $filename = $response->json('imagen');

        $this->assertFileExists($path.'/uploads/'.$filename);
        $this->assertFileExists($path.'/uploads/thumbs/'.$filename);

        [$width, $height] = getimagesize($path.'/uploads/thumbs/'.$filename);

        $this->assertSame(600, $width);
        $this->assertSame(600, $height);
    }

    public function test_uploading_an_avatar_stores_a_resized_image(): void
    {
        $path = $this->useTemporaryPublicPath();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('perfil.store'), [
            'username' => $user->username,
            'imagen' => UploadedFile::fake()->image('avatar.jpg', 1200, 1200),
        ])->assertRedirect();

        $filename = $user->fresh()->imagen;

        $this->assertNotNull($filename);
        $this->assertFileExists($path.'/perfiles/'.$filename);

        [$width, $height] = getimagesize($path.'/perfiles/'.$filename);

        $this->assertSame(400, $width);
        $this->assertSame(400, $height);
    }

    public function test_replacing_a_post_image_removes_the_previous_thumbnail(): void
    {
        $path = $this->useTemporaryPublicPath();
        $user = User::factory()->create();
        $oldImage = Str::uuid().'.jpg';
        $newImage = Str::uuid().'.jpg';
        $post = Post::factory()->for($user)->create(['imagen' => $oldImage]);

        File::ensureDirectoryExists($path.'/uploads/thumbs');
        File::put($path.'/uploads/'.$oldImage, 'old image');
        File::put($path.'/uploads/thumbs/'.$oldImage, 'old thumbnail');

        $this->actingAs($user)->put(route('posts.update', $post), [
            'titulo' => $post->titulo,
            'descripcion' => $post->descripcion,
            'imagen' => $newImage,
        ])->assertRedirect();

        $this->assertFileDoesNotExist($path.'/uploads/'.$oldImage);
        $this->assertFileDoesNotExist($path.'/uploads/thumbs/'.$oldImage);
        $this->assertSame($newImage, $post->fresh()->imagen);
    }

    public function test_deleting_a_post_removes_its_thumbnail(): void
    {
        $path = $this->useTemporaryPublicPath();
        $user = User::factory()->create();
        $imagen = Str::uuid().'.jpg';
        $post = Post::factory()->for($user)->create(['imagen' => $imagen]);

        File::ensureDirectoryExists($path.'/uploads/thumbs');
        File::put($path.'/uploads/'.$imagen, 'image');
        File::put($path.'/uploads/thumbs/'.$imagen, 'thumbnail');

        $this->actingAs($user)->delete(route('post.destroy', $post))->assertRedirect();

        $this->assertFileDoesNotExist($path.'/uploads/'.$imagen);
        $this->assertFileDoesNotExist($path.'/uploads/thumbs/'.$imagen);
    }

    public function test_uploads_clean_removes_orphan_thumbnails(): void
    {
        $path = $this->useTemporaryPublicPath();
        $post = Post::factory()->create(['imagen' => Str::uuid().'.jpg']);
        $orphan = Str::uuid().'.jpg';

        File::ensureDirectoryExists($path.'/uploads/thumbs');
        File::put($path.'/uploads/'.$post->imagen, 'image');
        File::put($path.'/uploads/thumbs/'.$post->imagen, 'thumbnail');
        File::put($path.'/uploads/'.$orphan, 'orphan image');
        File::put($path.'/uploads/thumbs/'.$orphan, 'orphan thumbnail');

        $this->artisan('uploads:clean')->assertSuccessful();

        $this->assertFileExists($path.'/uploads/'.$post->imagen);
        $this->assertFileExists($path.'/uploads/thumbs/'.$post->imagen);
        $this->assertFileDoesNotExist($path.'/uploads/'.$orphan);
        $this->assertFileDoesNotExist($path.'/uploads/thumbs/'.$orphan);
    }

    public function test_the_thumbnail_command_backfills_missing_thumbnails(): void
    {
        $path = $this->useTemporaryPublicPath();
        $imagen = Str::uuid().'.jpg';

        Post::factory()->create(['imagen' => $imagen]);

        File::ensureDirectoryExists($path.'/uploads');
        imagejpeg(imagecreatetruecolor(900, 900), $path.'/uploads/'.$imagen);

        $this->artisan('images:thumbnails')->assertSuccessful();

        $thumbnail = $path.'/uploads/thumbs/'.$imagen;

        $this->assertFileExists($thumbnail);

        [$width, $height] = getimagesize($thumbnail);

        $this->assertSame(600, $width);
        $this->assertSame(600, $height);
    }

    public function test_the_post_grid_falls_back_to_the_full_image_when_the_thumbnail_is_missing(): void
    {
        $post = Post::factory()->create();

        $this->get(route('post.index', $post->user->username))
            ->assertOk()
            ->assertSee(asset('uploads/'.$post->imagen));
    }

    public function test_the_profile_page_uses_loaded_counts(): void
    {
        $user = User::factory()->create();

        foreach (User::factory()->count(2)->create() as $follower) {
            $follower->following()->attach($user);
        }

        $user->following()->attach(User::factory()->create());
        Post::factory()->count(3)->for($user)->create();

        $response = $this->get(route('post.index', $user->username))->assertOk();
        $viewUser = $response->viewData('user');

        $this->assertSame(2, (int) $viewUser->followers_count);
        $this->assertSame(1, (int) $viewUser->following_count);
        $this->assertSame(3, (int) $viewUser->posts_count);
    }

    public function test_missing_pages_render_the_custom_error_view(): void
    {
        $this->get('/una-pagina-que-no-existe')
            ->assertNotFound()
            ->assertSee('Página no encontrada');
    }

    public function test_forbidden_actions_render_the_custom_error_view(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        $this->actingAs($other)->put(route('posts.update', $post), [
            'titulo' => 'Hijacked title',
            'descripcion' => 'Hijacked description',
        ])->assertForbidden()->assertSee('Acceso denegado');
    }

    private function useTemporaryPublicPath(): string
    {
        $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.'facade-images-'.Str::uuid();

        if (! mkdir($path.'/uploads/thumbs', 0700, true)) {
            throw new \RuntimeException('Could not create the temporary public directory.');
        }

        $this->temporaryPublicPath = $path;
        $this->app->usePublicPath($path);

        return $path;
    }
}

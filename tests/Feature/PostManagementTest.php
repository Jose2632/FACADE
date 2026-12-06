<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class PostManagementTest extends TestCase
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

    public function test_the_owner_can_edit_a_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create(['titulo' => 'Original title']);

        $this->actingAs($user)
            ->get(route('posts.edit', $post))
            ->assertOk()
            ->assertSee('Original title');
    }

    public function test_another_user_cannot_edit_a_post(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        $this->actingAs($other)->get(route('posts.edit', $post))->assertForbidden();
    }

    public function test_guests_cannot_edit_a_post(): void
    {
        $post = Post::factory()->create();

        $this->get(route('posts.edit', $post))->assertRedirect(route('login'));
    }

    public function test_the_owner_can_update_a_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create([
            'titulo' => 'Old title',
            'descripcion' => 'Old description',
            'imagen' => Str::uuid().'.jpg',
        ]);
        $imagen = $post->imagen;

        $this->actingAs($user)->put(route('posts.update', $post), [
            'titulo' => 'New title',
            'descripcion' => 'New description',
        ])->assertRedirect(route('posts.show', [$user->username, $post]));

        $post->refresh();

        $this->assertSame('New title', $post->titulo);
        $this->assertSame('New description', $post->descripcion);
        $this->assertSame($imagen, $post->imagen);
    }

    public function test_another_user_cannot_update_a_post(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::factory()->for($owner)->create(['titulo' => 'Old title']);

        $this->actingAs($other)->put(route('posts.update', $post), [
            'titulo' => 'Hijacked title',
            'descripcion' => 'Hijacked description',
        ])->assertForbidden();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'titulo' => 'Old title',
        ]);
    }

    public function test_update_rejects_an_invalid_image_name(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();

        $this->actingAs($user)->put(route('posts.update', $post), [
            'titulo' => 'Title',
            'descripcion' => 'Description',
            'imagen' => '../../etc/passwd',
        ])->assertSessionHasErrors('imagen');
    }

    public function test_updating_with_a_new_image_removes_the_previous_file(): void
    {
        $path = $this->useTemporaryPublicPath();

        $user = User::factory()->create();
        $oldImage = Str::uuid().'.jpg';
        $newImage = Str::uuid().'.jpg';
        $post = Post::factory()->for($user)->create(['imagen' => $oldImage]);

        File::put($path.'/uploads/'.$oldImage, 'image');

        $this->actingAs($user)->put(route('posts.update', $post), [
            'titulo' => $post->titulo,
            'descripcion' => $post->descripcion,
            'imagen' => $newImage,
        ])->assertRedirect(route('posts.show', [$user->username, $post]));

        $this->assertFileDoesNotExist($path.'/uploads/'.$oldImage);
        $this->assertSame($newImage, $post->fresh()->imagen);
    }

    private function useTemporaryPublicPath(): string
    {
        $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.'facade-posts-'.Str::uuid();

        if (! mkdir($path.'/uploads', 0700, true)) {
            throw new \RuntimeException('Could not create the temporary public directory.');
        }

        $this->temporaryPublicPath = $path;
        $this->app->usePublicPath($path);

        return $path;
    }
}

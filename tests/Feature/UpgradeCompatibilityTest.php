<?php

namespace Tests\Feature;

use App\Livewire\Comments;
use App\Livewire\LikePost;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class UpgradeCompatibilityTest extends TestCase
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

    public function test_registration_and_login(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'username' => 'test-user',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/test-user');

        $user = User::where('email', 'test@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->post('/logout');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ])->assertRedirect('/test-user');

        $this->assertAuthenticatedAs($user);
    }

    public function test_publications_and_following(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->get('/posts/create')->assertOk();
        $this->post('/posts', [
            'titulo' => 'Test post',
            'descripcion' => 'Test description',
            'imagen' => Str::uuid().'.jpg',
        ])->assertRedirect(route('post.index', $user->username));

        $post = $user->posts()->firstOrFail();
        $this->get(route('posts.show', [$user->username, $post]))->assertOk()->assertSee('Test post');
        $this->post(route('users.follow', $other->username))->assertRedirect();
        $this->assertTrue($user->fresh()->following->contains($other));
        $this->delete(route('users.unfollow', $other->username))->assertRedirect();
        $this->assertFalse($user->fresh()->following->contains($other));
    }

    public function test_removing_a_like_preserves_other_users_likes(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::factory()->create();
        $post->likes()->create(['user_id' => $user->id]);
        $post->likes()->create(['user_id' => $other->id]);

        $component = Livewire::actingAs($user)->test(LikePost::class, ['post' => $post])
            ->call('like')
            ->assertSet('isLiked', false)
            ->assertSet('likes', 1);

        $this->assertDatabaseMissing('likes', ['post_id' => $post->id, 'user_id' => $user->id]);
        $this->assertDatabaseHas('likes', ['post_id' => $post->id, 'user_id' => $other->id]);

        $component->call('like')
            ->assertSet('isLiked', true)
            ->assertSet('likes', 2);

        $this->assertDatabaseHas('likes', ['post_id' => $post->id, 'user_id' => $user->id]);
    }

    public function test_comments_validate_and_save(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        Livewire::actingAs($user)->test(Comments::class, ['post' => $post])
            ->call('store')
            ->assertHasErrors(['comentario' => 'required'])
            ->set('comentario', 'A comment')
            ->call('store')
            ->assertHasNoErrors()
            ->assertSee('A comment');

        $this->assertDatabaseHas('comentarios', [
            'post_id' => $post->id,
            'user_id' => $user->id,
            'comentario' => 'A comment',
        ]);
    }

    public function test_post_and_profile_images_are_saved_as_square_images(): void
    {
        $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.'facade-test-'.Str::uuid();
        if (! mkdir($path, 0700)) {
            throw new \RuntimeException('Could not create the temporary public directory.');
        }
        $this->temporaryPublicPath = $path;
        File::makeDirectory($this->temporaryPublicPath.DIRECTORY_SEPARATOR.'uploads');
        File::makeDirectory($this->temporaryPublicPath.DIRECTORY_SEPARATOR.'perfiles');
        $this->app->usePublicPath($this->temporaryPublicPath);

        $user = User::factory()->create(['username' => 'profile-user']);
        $this->actingAs($user);

        $response = $this->post(route('imagenes.store'), [
            'file' => UploadedFile::fake()->image('post.jpg', 400, 200),
        ])->assertOk();

        $postImage = $this->temporaryPublicPath.DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.$response->json('imagen');
        $this->assertFileExists($postImage);
        $this->assertSame([1000, 1000], array_slice(getimagesize($postImage), 0, 2));

        $this->post(route('perfil.store'), [
            'username' => $user->username,
            'imagen' => UploadedFile::fake()->image('profile.png', 200, 400),
        ])->assertRedirect(route('post.index', $user->username));

        $profileImage = $this->temporaryPublicPath.DIRECTORY_SEPARATOR.'perfiles'.DIRECTORY_SEPARATOR.$user->fresh()->imagen;
        $this->assertFileExists($profileImage);
        $this->assertSame([1000, 1000], array_slice(getimagesize($profileImage), 0, 2));
    }
}

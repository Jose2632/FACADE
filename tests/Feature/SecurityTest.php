<?php

namespace Tests\Feature;

use App\Livewire\Comments;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_cannot_upload_images(): void
    {
        $this->post(route('imagenes.store'), [
            'file' => UploadedFile::fake()->image('photo.jpg'),
        ])->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_uploads_reject_files_that_are_not_images(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('imagenes.store'), [
            'file' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('file');
    }

    public function test_uploads_reject_images_larger_than_five_megabytes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('imagenes.store'), [
            'file' => UploadedFile::fake()->image('big.jpg')->size(6000),
        ])->assertSessionHasErrors('file');
    }

    public function test_profile_rejects_an_avatar_that_is_not_an_image(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('perfil.store'), [
            'username' => $user->username,
            'imagen' => UploadedFile::fake()->create('avatar.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('imagen');
    }

    public function test_profile_rejects_an_avatar_larger_than_five_megabytes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('perfil.store'), [
            'username' => $user->username,
            'imagen' => UploadedFile::fake()->image('big-avatar.jpg')->size(6000),
        ])->assertSessionHasErrors('imagen');
    }

    public function test_posts_reject_an_image_name_that_was_not_uploaded_by_the_app(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('post.store'), [
            'titulo' => 'Title',
            'descripcion' => 'Description',
            'imagen' => '../../etc/passwd',
        ])->assertSessionHasErrors('imagen');
    }

    public function test_users_cannot_follow_themselves(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('users.follow', $user->username))
            ->assertRedirect()
            ->assertSessionHas('mensaje', 'No puedes seguirte a ti mismo');

        $this->assertDatabaseMissing('followers', [
            'user_id' => $user->id,
            'follower_id' => $user->id,
        ]);
    }

    public function test_following_the_same_user_twice_creates_one_relationship(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->post(route('users.follow', $other->username));
        $this->actingAs($user)->post(route('users.follow', $other->username));

        $this->assertDatabaseCount('followers', 1);
        $this->assertDatabaseHas('followers', [
            'user_id' => $other->id,
            'follower_id' => $user->id,
        ]);
    }

    public function test_liking_the_same_post_twice_creates_one_like(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        $this->actingAs($user)->post(route('posts.likes.store', $post));
        $this->actingAs($user)->post(route('posts.likes.store', $post));

        $this->assertDatabaseCount('likes', 1);
        $this->assertDatabaseHas('likes', [
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
    }

    public function test_guests_cannot_like_a_post(): void
    {
        $post = Post::factory()->create();

        $this->post(route('posts.likes.store', $post))->assertRedirect(route('login'));

        $this->assertDatabaseCount('likes', 0);
    }

    public function test_a_post_cannot_be_viewed_under_another_users_profile(): void
    {
        $author = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::factory()->for($author)->create();

        $this->get(route('posts.show', [$other->username, $post]))->assertNotFound();
    }

    public function test_only_the_post_owner_can_delete_it(): void
    {
        $author = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::factory()->for($author)->create();

        $this->actingAs($other)->delete(route('post.destroy', $post))->assertForbidden();

        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }

    public function test_comments_cannot_exceed_255_characters(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        Livewire::actingAs($user)->test(Comments::class, ['post' => $post])
            ->set('comentario', str_repeat('a', 256))
            ->call('store')
            ->assertHasErrors(['comentario' => 'max']);

        $this->assertDatabaseCount('comentarios', 0);
    }

    public function test_registration_normalizes_the_email_address(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'username' => 'Test User',
            'email' => 'Test@Example.COM',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/test-user');

        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    public function test_login_is_throttled_after_too_many_failed_attempts(): void
    {
        $user = User::factory()->create(['email' => 'login@example.com']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertTooManyRequests();
    }
}

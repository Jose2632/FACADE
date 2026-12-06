<?php

namespace Tests\Feature;

use App\Livewire\SavePost;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SavedPostsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_a_user_can_save_a_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        Livewire::actingAs($user)->test(SavePost::class, ['post' => $post])
            ->assertSet('isSaved', false)
            ->call('toggle')
            ->assertSet('isSaved', true);

        $this->assertDatabaseHas('saved_posts', [
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
    }

    public function test_toggling_twice_removes_the_saved_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        Livewire::actingAs($user)->test(SavePost::class, ['post' => $post])
            ->call('toggle')
            ->call('toggle')
            ->assertSet('isSaved', false);

        $this->assertDatabaseCount('saved_posts', 0);
    }

    public function test_the_saved_posts_page_only_lists_the_users_posts(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $savedPost = Post::factory()->create(['titulo' => 'Saved post']);
        $otherSavedPost = Post::factory()->create(['titulo' => 'Other saved post']);

        $user->savedPosts()->attach($savedPost);
        $other->savedPosts()->attach($otherSavedPost);

        $this->actingAs($user)
            ->get(route('saved.index'))
            ->assertOk()
            ->assertSee('Saved post')
            ->assertDontSee('Other saved post');
    }

    public function test_guests_cannot_view_saved_posts(): void
    {
        $this->get(route('saved.index'))->assertRedirect(route('login'));
    }
}

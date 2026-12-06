<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExploreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_can_explore_posts_from_all_users(): void
    {
        $firstAuthor = User::factory()->create();
        $secondAuthor = User::factory()->create();

        Post::factory()->for($firstAuthor)->create(['titulo' => 'Post de A']);
        Post::factory()->for($secondAuthor)->create(['titulo' => 'Post de B']);

        $this->get(route('explore'))
            ->assertOk()
            ->assertSee('Post de A')
            ->assertSee('Post de B');
    }
}

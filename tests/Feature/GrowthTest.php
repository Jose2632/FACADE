<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrowthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_the_post_page_exposes_open_graph_metadata(): void
    {
        $post = Post::factory()->create([
            'titulo' => 'Atardecer en la playa',
            'descripcion' => 'Una fotografía increíble del atardecer.',
        ]);

        $this->get(route('posts.show', [$post->user->username, $post]))
            ->assertOk()
            ->assertSee('property="og:type" content="article"', false)
            ->assertSee('property="og:title" content="Atardecer en la playa"', false)
            ->assertSee('property="og:image" content="'.asset('uploads/'.$post->imagen).'"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false);
    }

    public function test_the_post_page_shows_a_share_button(): void
    {
        $post = Post::factory()->create();

        $this->get(route('posts.show', [$post->user->username, $post]))
            ->assertOk()
            ->assertSee('Compartir');
    }

    public function test_users_can_be_searched_by_username(): void
    {
        $match = User::factory()->create(['username' => 'fotografo_ana']);
        $other = User::factory()->create(['username' => 'bob_constructor']);

        $this->get(route('users.search', ['q' => 'fotografo']))
            ->assertOk()
            ->assertSee('fotografo_ana')
            ->assertDontSee('bob_constructor');
    }

    public function test_users_can_be_searched_by_name(): void
    {
        $match = User::factory()->create(['name' => 'Ana Fotografía']);
        $other = User::factory()->create(['name' => 'Bob Carpintero']);

        $this->get(route('users.search', ['q' => 'Fotografía']))
            ->assertOk()
            ->assertSee($match->username)
            ->assertDontSee($other->username);
    }

    public function test_an_empty_search_shows_a_prompt(): void
    {
        $this->get(route('users.search'))
            ->assertOk()
            ->assertSee('Busca usuarios');
    }

    public function test_trending_orders_posts_by_likes(): void
    {
        $popular = Post::factory()->create();
        $lessPopular = Post::factory()->create();
        $likers = User::factory()->count(3)->create();

        foreach ($likers as $liker) {
            $popular->likes()->create(['user_id' => $liker->id]);
        }

        $lessPopular->likes()->create(['user_id' => $likers->first()->id]);

        $response = $this->get(route('trending'))->assertOk();

        $this->assertSame($popular->id, $response->viewData('posts')->first()->id);
    }

    public function test_post_views_are_counted_once_per_session(): void
    {
        $post = Post::factory()->create();
        $url = route('posts.show', [$post->user->username, $post]);

        $this->get($url)->assertOk()->assertSee('1 visita');

        $this->assertSame(1, $post->fresh()->visitas);

        $this->get($url)->assertOk();

        $this->assertSame(1, $post->fresh()->visitas);
    }

    public function test_the_post_owner_does_not_count_as_a_visit(): void
    {
        $owner = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        $this->actingAs($owner)
            ->get(route('posts.show', [$owner->username, $post]))
            ->assertOk()
            ->assertSee('0 visitas');

        $this->assertSame(0, $post->fresh()->visitas);
    }
}

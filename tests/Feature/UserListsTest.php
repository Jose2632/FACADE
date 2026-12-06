<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserListsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_the_followers_page_lists_the_users_followers(): void
    {
        $profile = User::factory()->create();
        $follower = User::factory()->create();

        $follower->following()->attach($profile);

        $this->get(route('users.followers', $profile))
            ->assertOk()
            ->assertSee($follower->username);
    }

    public function test_the_following_page_lists_the_users_following(): void
    {
        $profile = User::factory()->create();
        $followed = User::factory()->create();

        $profile->following()->attach($followed);

        $this->get(route('users.following', $profile))
            ->assertOk()
            ->assertSee($followed->username);
    }

    public function test_an_unknown_username_returns_not_found(): void
    {
        $this->get(route('users.followers', 'unknown-user'))->assertNotFound();
    }
}

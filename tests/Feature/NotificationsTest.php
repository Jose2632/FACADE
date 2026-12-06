<?php

namespace Tests\Feature;

use App\Livewire\Comments;
use App\Models\Post;
use App\Models\User;
use App\Notifications\NewFollower;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_following_a_user_creates_a_notification(): void
    {
        $follower = User::factory()->create();
        $followed = User::factory()->create();

        $this->actingAs($follower)->post(route('users.follow', $followed->username))->assertRedirect();

        $this->assertCount(1, $followed->notifications);
        $this->assertSame('follow', $followed->notifications->first()->data['type']);
    }

    public function test_following_twice_creates_only_one_notification(): void
    {
        $follower = User::factory()->create();
        $followed = User::factory()->create();

        $this->actingAs($follower)->post(route('users.follow', $followed->username));
        $this->actingAs($follower)->post(route('users.follow', $followed->username));

        $this->assertCount(1, $followed->notifications);
    }

    public function test_liking_a_post_notifies_the_owner(): void
    {
        $owner = User::factory()->create();
        $liker = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        $this->actingAs($liker)->post(route('posts.likes.store', $post));

        $this->assertCount(1, $owner->notifications);
        $this->assertSame('like', $owner->notifications->first()->data['type']);
    }

    public function test_liking_your_own_post_does_not_create_a_notification(): void
    {
        $owner = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        $this->actingAs($owner)->post(route('posts.likes.store', $post));

        $this->assertCount(0, $owner->notifications);
    }

    public function test_commenting_notifies_the_post_owner(): void
    {
        $owner = User::factory()->create();
        $commenter = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        Livewire::actingAs($commenter)->test(Comments::class, ['post' => $post])
            ->set('comentario', 'Buen post')
            ->call('store');

        $this->assertCount(1, $owner->notifications);
        $this->assertSame('comment', $owner->notifications->first()->data['type']);
    }

    public function test_commenting_your_own_post_does_not_create_a_notification(): void
    {
        $owner = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        Livewire::actingAs($owner)->test(Comments::class, ['post' => $post])
            ->set('comentario', 'Mi propio post')
            ->call('store');

        $this->assertCount(0, $owner->notifications);
    }

    public function test_the_notifications_page_lists_notifications(): void
    {
        $user = User::factory()->create();
        $follower = User::factory()->create(['username' => 'nuevo-seguidor']);

        $user->notify(new NewFollower($follower));

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('nuevo-seguidor empezó a seguirte');
    }

    public function test_opening_a_notification_marks_it_as_read(): void
    {
        $user = User::factory()->create();
        $follower = User::factory()->create(['username' => 'nuevo-seguidor']);

        $user->notify(new NewFollower($follower));
        $notification = $user->notifications()->firstOrFail();

        $this->actingAs($user)
            ->get(route('notifications.read', $notification->id))
            ->assertRedirect(route('post.index', $follower->username));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_a_user_cannot_open_another_users_notification(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $follower = User::factory()->create();

        $owner->notify(new NewFollower($follower));
        $notification = $owner->notifications()->firstOrFail();

        $this->actingAs($other)
            ->get(route('notifications.read', $notification->id))
            ->assertNotFound();
    }

    public function test_all_notifications_can_be_marked_as_read(): void
    {
        $user = User::factory()->create();
        $follower = User::factory()->create();

        $user->notify(new NewFollower($follower));
        $user->notify(new NewFollower($follower));

        $this->actingAs($user)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $user->unreadNotifications()->count());
    }
}

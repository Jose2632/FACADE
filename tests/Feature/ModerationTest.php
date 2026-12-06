<?php

namespace Tests\Feature;

use App\Models\Comentario;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use App\Notifications\NewReport;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Notifications\Dispatcher;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use RuntimeException;
use Tests\TestCase;

class ModerationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_from_the_admin_panel(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_regular_users_cannot_access_the_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admins_can_access_the_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Reportes pendientes');
    }

    public function test_the_post_page_shows_a_report_action_to_other_verified_users(): void
    {
        $author = User::factory()->create();
        $viewer = User::factory()->create();
        $post = Post::factory()->for($author)->create();

        $this->actingAs($viewer)
            ->get(route('posts.show', [$author->username, $post]))
            ->assertOk()
            ->assertSee('Reportar contenido')
            ->assertSee('name="reason"', false)
            ->assertSee('name="reportable_type"', false);
    }

    public function test_the_post_owner_does_not_see_the_report_action(): void
    {
        $author = User::factory()->create();
        $post = Post::factory()->for($author)->create();

        $this->actingAs($author)
            ->get(route('posts.show', [$author->username, $post]))
            ->assertOk()
            ->assertDontSee('Reportar contenido');
    }

    public function test_the_profile_page_shows_a_report_action_to_other_verified_users(): void
    {
        $author = User::factory()->create();
        $viewer = User::factory()->create();

        $this->actingAs($viewer)
            ->get(route('post.index', $author))
            ->assertOk()
            ->assertSee('Reportar contenido');
    }

    public function test_admins_can_open_the_report_users_and_verification_panels(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->create();
        $post = Post::factory()->for($author)->create();
        $report = $this->reportFor($post, User::factory()->create());
        $unverified = User::factory()->unverified()->create();

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Pendiente');

        $this->actingAs($admin)
            ->get(route('admin.reports.show', $report))
            ->assertOk()
            ->assertSee('Contenido reportado');

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($unverified->email);

        $this->actingAs($admin)
            ->get(route('admin.verifications.index'))
            ->assertOk()
            ->assertSee('Verificación manual')
            ->assertSee($unverified->email);
    }

    public function test_verified_users_can_report_a_post_and_admins_are_notified(): void
    {
        Notification::fake();

        $reporter = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->create();

        $this->actingAs($reporter)
            ->post(route('reports.store'), [
                'reportable_type' => 'post',
                'reportable_id' => $post->id,
                'reason' => Report::REASON_SPAM,
                'details' => 'Publicidad repetida',
            ])
            ->assertRedirect()
            ->assertSessionHas('mensaje');

        $this->assertDatabaseHas('reports', [
            'reporter_id' => $reporter->id,
            'reportable_type' => $post->getMorphClass(),
            'reportable_id' => $post->id,
            'reason' => Report::REASON_SPAM,
            'status' => Report::STATUS_PENDING,
        ]);

        Notification::assertSentTo($admin, NewReport::class);
    }

    public function test_a_user_cannot_report_the_same_content_twice(): void
    {
        $reporter = User::factory()->create();
        $post = Post::factory()->create();

        $this->reportFor($post, $reporter);

        $this->actingAs($reporter)
            ->post(route('reports.store'), [
                'reportable_type' => 'post',
                'reportable_id' => $post->id,
                'reason' => Report::REASON_SPAM,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame(1, Report::query()->count());
    }

    public function test_a_user_cannot_report_their_own_content(): void
    {
        $owner = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        $this->actingAs($owner)
            ->post(route('reports.store'), [
                'reportable_type' => 'post',
                'reportable_id' => $post->id,
                'reason' => Report::REASON_SPAM,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame(0, Report::query()->count());
    }

    public function test_unverified_users_cannot_report_content(): void
    {
        $user = User::factory()->unverified()->create();
        $post = Post::factory()->create();

        $this->actingAs($user)
            ->post(route('reports.store'), [
                'reportable_type' => 'post',
                'reportable_id' => $post->id,
                'reason' => Report::REASON_SPAM,
            ])
            ->assertRedirect(route('verification.notice'));

        $this->assertSame(0, Report::query()->count());
    }

    public function test_a_report_requires_a_valid_reason(): void
    {
        $reporter = User::factory()->create();
        $post = Post::factory()->create();

        $this->actingAs($reporter)
            ->post(route('reports.store'), [
                'reportable_type' => 'post',
                'reportable_id' => $post->id,
                'reason' => 'not-a-reason',
            ])
            ->assertSessionHasErrors('reason');

        $this->assertSame(0, Report::query()->count());
    }

    public function test_admins_can_dismiss_a_report(): void
    {
        $admin = User::factory()->admin()->create();
        $report = $this->reportFor(Post::factory()->create(), User::factory()->create());

        $this->actingAs($admin)
            ->post(route('admin.reports.dismiss', $report))
            ->assertRedirect(route('admin.reports.show', $report));

        $report->refresh();

        $this->assertSame(Report::STATUS_DISMISSED, $report->status);
        $this->assertSame($admin->id, $report->reviewed_by_id);
        $this->assertNotNull($report->reviewed_at);
    }

    public function test_admins_can_delete_reported_posts_and_resolve_their_reports(): void
    {
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->create();
        $report = $this->reportFor($post, User::factory()->create());

        $this->actingAs($admin)
            ->post(route('admin.reports.destroy-content', $report))
            ->assertRedirect(route('admin.reports.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    public function test_admins_can_delete_reported_comments(): void
    {
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->create();
        $comentario = Comentario::create([
            'user_id' => User::factory()->create()->id,
            'post_id' => $post->id,
            'comentario' => 'Comentario ofensivo',
        ]);
        $report = $this->reportFor($comentario, User::factory()->create());

        $this->actingAs($admin)
            ->post(route('admin.reports.destroy-content', $report))
            ->assertRedirect(route('admin.reports.index'));

        $this->assertDatabaseMissing('comentarios', ['id' => $comentario->id]);
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    public function test_admins_can_suspend_the_author_from_a_report(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->create();
        $post = Post::factory()->for($author)->create();
        $report = $this->reportFor($post, User::factory()->create());

        $this->actingAs($admin)
            ->post(route('admin.reports.suspend-author', $report), [
                'reason' => 'Acoso reiterado',
            ])
            ->assertRedirect(route('admin.reports.show', $report));

        $this->assertNotNull($author->fresh()->suspended_at);
        $this->assertSame(Report::STATUS_ACTIONED, $report->fresh()->status);
    }

    public function test_an_admin_cannot_suspend_themselves(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.suspend', $admin), [
                'reason' => 'Prueba',
            ])
            ->assertForbidden();

        $this->assertNull($admin->fresh()->suspended_at);
    }

    public function test_admins_can_unsuspend_users(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->suspended('Spam')->create();

        $this->actingAs($admin)
            ->post(route('admin.users.unsuspend', $user))
            ->assertSessionHas('mensaje');

        $this->assertNull($user->fresh()->suspended_at);
        $this->assertNull($user->fresh()->suspension_reason);
    }

    public function test_suspended_users_cannot_log_in(): void
    {
        $user = User::factory()->suspended('Spam')->create([
            'password' => Hash::make('password'),
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_suspended_users_with_an_active_session_are_logged_out(): void
    {
        $user = User::factory()->suspended('Spam')->create();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_suspended_users_are_hidden_from_public_lists(): void
    {
        $suspended = User::factory()->suspended('Spam')->create(['username' => 'ghostuser']);
        $post = Post::factory()->for($suspended)->create();

        $this->get(route('users.search', ['q' => 'ghostuser']))
            ->assertOk()
            ->assertSee('0 resultados');

        $this->get(route('explore'))
            ->assertOk()
            ->assertDontSee($post->titulo);

        $this->get(route('trending'))
            ->assertOk()
            ->assertDontSee($post->titulo);
    }

    public function test_admins_can_manually_verify_a_user(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->unverified()->create();

        $this->actingAs($admin)
            ->post(route('admin.verifications.verify', $user))
            ->assertSessionHas('mensaje');

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_admins_can_resend_verification_emails(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create();
        $user = User::factory()->unverified()->create();

        $this->actingAs($admin)
            ->post(route('admin.verifications.resend', $user))
            ->assertSessionHas('mensaje');

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_a_failed_verification_email_shows_an_error(): void
    {
        $this->mock(Dispatcher::class, function ($mock): void {
            $mock->shouldReceive('send')->once()->andThrow(new RuntimeException('Mail server unavailable'));
        });

        $admin = User::factory()->admin()->create();
        $user = User::factory()->unverified()->create();

        $this->actingAs($admin)
            ->post(route('admin.verifications.resend', $user))
            ->assertSessionHas('error');

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_the_make_admin_command_promotes_an_existing_user(): void
    {
        $user = User::factory()->create(['email' => 'boss@example.com']);

        $this->artisan('users:make-admin', ['email' => 'boss@example.com'])
            ->assertSuccessful();

        $this->assertTrue($user->fresh()->isAdmin());
    }

    public function test_the_make_admin_command_fails_for_an_unknown_email(): void
    {
        $this->artisan('users:make-admin', ['email' => 'nobody@example.com'])
            ->assertFailed();
    }

    private function reportFor(Model $reportable, User $reporter, string $reason = Report::REASON_SPAM): Report
    {
        return Report::factory()->create([
            'reporter_id' => $reporter->getKey(),
            'reportable_type' => $reportable->getMorphClass(),
            'reportable_id' => $reportable->getKey(),
            'reason' => $reason,
            'status' => Report::STATUS_PENDING,
        ]);
    }
}

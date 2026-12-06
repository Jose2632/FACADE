<?php

namespace Tests\Feature;

use App\Livewire\Comments;
use App\Models\Comentario;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CommentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_the_comment_author_can_delete_their_comment(): void
    {
        $author = User::factory()->create();
        $post = Post::factory()->create();
        $comentario = Comentario::create([
            'user_id' => $author->id,
            'post_id' => $post->id,
            'comentario' => 'Comentario del autor',
        ]);

        Livewire::actingAs($author)->test(Comments::class, ['post' => $post])
            ->call('delete', $comentario->id)
            ->assertOk();

        $this->assertDatabaseMissing('comentarios', ['id' => $comentario->id]);
    }

    public function test_the_post_owner_can_delete_a_comment(): void
    {
        $owner = User::factory()->create();
        $author = User::factory()->create();
        $post = Post::factory()->for($owner)->create();
        $comentario = Comentario::create([
            'user_id' => $author->id,
            'post_id' => $post->id,
            'comentario' => 'Comentario ajeno',
        ]);

        Livewire::actingAs($owner)->test(Comments::class, ['post' => $post])
            ->call('delete', $comentario->id)
            ->assertOk();

        $this->assertDatabaseMissing('comentarios', ['id' => $comentario->id]);
    }

    public function test_another_user_cannot_delete_a_comment(): void
    {
        $owner = User::factory()->create();
        $author = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::factory()->for($owner)->create();
        $comentario = Comentario::create([
            'user_id' => $author->id,
            'post_id' => $post->id,
            'comentario' => 'Comentario ajeno',
        ]);

        Livewire::actingAs($other)->test(Comments::class, ['post' => $post])
            ->call('delete', $comentario->id)
            ->assertForbidden();

        $this->assertDatabaseHas('comentarios', ['id' => $comentario->id]);
    }

    public function test_comments_are_paginated(): void
    {
        $author = User::factory()->create();
        $post = Post::factory()->create();

        for ($index = 1; $index <= 12; $index++) {
            Comentario::create([
                'user_id' => $author->id,
                'post_id' => $post->id,
                'comentario' => sprintf('Comentario #%02d', $index),
            ]);
        }

        Livewire::actingAs($author)->test(Comments::class, ['post' => $post])
            ->assertSee('Comentario #12')
            ->assertSee('Comentario #03')
            ->assertDontSee('Comentario #02')
            ->assertDontSee('Comentario #01');
    }
}

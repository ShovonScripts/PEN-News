<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesRecords;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use CreatesRecords, RefreshDatabase;

    public function test_authenticated_user_can_submit_a_comment_it_starts_pending(): void
    {
        $user = User::factory()->create();
        $article = $this->article();

        $response = $this->actingAs($user)->post('/comments', [
            'article_id' => $article->id,
            'body' => 'দারুণ খবর!',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'user_id' => $user->id,
            'body' => 'দারুণ খবর!',
            'status' => 'pending',
        ]);
    }

    public function test_guest_cannot_submit_a_comment(): void
    {
        $article = $this->article();

        $this->post('/comments', ['article_id' => $article->id, 'body' => 'hi'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_only_approved_comments_are_shown_on_the_article_page(): void
    {
        $article = $this->article();
        $user = User::factory()->create();

        Comment::create([
            'article_id' => $article->id, 'user_id' => $user->id,
            'body' => 'স্বীকৃত মন্তব্য', 'status' => 'approved',
        ]);
        Comment::create([
            'article_id' => $article->id, 'user_id' => $user->id,
            'body' => 'মুলতুবি মন্তব্য', 'status' => 'pending',
        ]);

        $response = $this->get('/news/'.$article->slug);

        $response->assertOk();
        $response->assertSee('স্বীকৃত মন্তব্য');
        $response->assertDontSee('মুলতুবি মন্তব্য');
    }
}

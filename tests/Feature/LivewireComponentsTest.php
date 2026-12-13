<?php

namespace Tests\Feature;

use App\Livewire\Admin\CommentTable;
use App\Livewire\ArchiveBrowser;
use App\Livewire\ArticleComments;
use App\Livewire\ArticleEngagement;
use App\Livewire\ArticleSearch;
use App\Livewire\NewsletterSubscribe;
use App\Models\ArchiveDocument;
use App\Models\Comment;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\CreatesRecords;
use Tests\TestCase;

class LivewireComponentsTest extends TestCase
{
    use CreatesRecords, RefreshDatabase;

    public function test_article_search_filters_by_keyword_and_clears_filters(): void
    {
        $matching = $this->article(['title_bn' => 'প্রাথমিক বিদ্যালয়ে নতুন সার্কুলার']);
        $other = $this->article(['title_bn' => 'ক্রীড়া সংবাদ']);

        Livewire::test(ArticleSearch::class)
            ->set('q', 'সার্কুলার')
            ->assertSee($matching->title_bn)
            ->assertDontSee($other->title_bn)
            ->call('clearFilter', 'q')
            ->assertSet('q', '');
    }

    public function test_archive_browser_filters_published_documents(): void
    {
        $user = User::factory()->create();

        ArchiveDocument::create([
            'title_bn' => '২০২৬ নিয়োগ বিজ্ঞপ্তি',
            'slug' => '2026-recruitment-notice',
            'year' => 2026,
            'subcategory' => 'নিয়োগ',
            'file_path' => 'archive/2026.pdf',
            'uploaded_by' => $user->id,
            'is_published' => true,
        ]);
        ArchiveDocument::create([
            'title_bn' => 'অপ্রকাশিত নথি',
            'slug' => 'unpublished-doc-2025',
            'year' => 2025,
            'subcategory' => 'ছুটি',
            'file_path' => 'archive/2025.pdf',
            'uploaded_by' => $user->id,
            'is_published' => false,
        ]);

        Livewire::test(ArchiveBrowser::class)
            ->assertSee('২০২৬ নিয়োগ বিজ্ঞপ্তি')
            ->assertDontSee('অপ্রকাশিত নথি')
            ->set('year', '2025')
            ->assertDontSee('২০২৬ নিয়োগ বিজ্ঞপ্তি');
    }

    public function test_article_engagement_toggles_like_and_save_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $article = $this->article();

        Livewire::test(ArticleEngagement::class, ['article' => $article])
            ->call('toggleLike')
            ->assertSet('liked', false)
            ->assertSet('likesCount', 0);

        Livewire::actingAs($user)
            ->test(ArticleEngagement::class, ['article' => $article])
            ->call('toggleLike')
            ->assertSet('liked', true)
            ->assertSet('likesCount', 1)
            ->call('toggleSave')
            ->assertSet('saved', true);

        $this->assertDatabaseHas('article_likes', [
            'user_id' => $user->id,
            'article_id' => $article->id,
        ]);
        $this->assertDatabaseHas('saved_articles', [
            'user_id' => $user->id,
            'article_id' => $article->id,
        ]);
    }

    public function test_article_comments_submits_pending_comment_and_blocks_cross_article_parent(): void
    {
        $user = User::factory()->create();
        $articleA = $this->article();
        $articleB = $this->article();

        $foreignComment = Comment::create([
            'article_id' => $articleB->id,
            'user_id' => $user->id,
            'body' => 'অন্য আর্টিকেলের মন্তব্য',
            'status' => 'approved',
        ]);

        Livewire::actingAs($user)
            ->test(ArticleComments::class, ['article' => $articleA])
            ->set('body', 'চমৎকার প্রতিবেদন!')
            ->call('submitComment')
            ->assertHasNoErrors()
            ->assertSet('body', '');

        $this->assertDatabaseHas('comments', [
            'article_id' => $articleA->id,
            'user_id' => $user->id,
            'body' => 'চমৎকার প্রতিবেদন!',
            'status' => 'pending',
        ]);

        Livewire::actingAs($user)
            ->test(ArticleComments::class, ['article' => $articleA])
            ->set('parentId', $foreignComment->id)
            ->set('body', 'ক্রস আর্টিকেল উত্তর')
            ->call('submitComment')
            ->assertHasErrors('body');
    }

    public function test_newsletter_subscribe_creates_and_reactivates_subscribers(): void
    {
        Livewire::test(NewsletterSubscribe::class)
            ->set('email', 'teacher@example.com')
            ->call('subscribe')
            ->assertHasNoErrors()
            ->assertSet('isSuccess', true)
            ->assertSet('email', '');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'teacher@example.com',
            'is_active' => true,
        ]);

        $subscriber = NewsletterSubscriber::where('email', 'teacher@example.com')->firstOrFail();
        $subscriber->update(['is_active' => false, 'unsubscribed_at' => now()]);

        Livewire::test(NewsletterSubscribe::class)
            ->set('email', 'teacher@example.com')
            ->call('subscribe')
            ->assertSet('isSuccess', true);

        $this->assertTrue($subscriber->fresh()->is_active);
        $this->assertNull($subscriber->fresh()->unsubscribed_at);
    }

    public function test_admin_comment_table_moderates_comments_and_blocks_non_admins(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $regularUser = User::factory()->create(['is_admin' => false]);
        $article = $this->article();

        $comment = Comment::create([
            'article_id' => $article->id,
            'user_id' => $regularUser->id,
            'body' => 'মডারেশন পরীক্ষা',
            'status' => 'pending',
        ]);

        Livewire::actingAs($regularUser)
            ->test(CommentTable::class)
            ->call('approve', $comment->id)
            ->assertForbidden();

        Livewire::actingAs($admin)
            ->test(CommentTable::class)
            ->call('approve', $comment->id)
            ->assertDispatched('pen:toast');

        $this->assertSame('approved', $comment->fresh()->status);

        Livewire::actingAs($admin)
            ->test(CommentTable::class)
            ->call('reject', $comment->id);

        $this->assertSame('hidden', $comment->fresh()->status);

        Livewire::actingAs($admin)
            ->test(CommentTable::class)
            ->call('deleteComment', $comment->id);

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }
}

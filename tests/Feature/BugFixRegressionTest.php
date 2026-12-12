<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\SavedArticle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesRecords;
use Tests\TestCase;

class BugFixRegressionTest extends TestCase
{
    use CreatesRecords, RefreshDatabase;

    public function test_admin_can_reject_a_comment_as_hidden(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();
        $article = $this->article();
        $comment = Comment::create([
            'article_id' => $article->id,
            'user_id' => $user->id,
            'body' => 'পর্যালোচনা মন্তব্য',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.comments.reject', $comment))
            ->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'status' => 'hidden',
        ]);
    }

    public function test_admin_archive_store_handles_missing_file_and_nullable_fields(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.archive.store'), [
                'title_bn' => 'নথি পরীক্ষা',
            ])
            ->assertSessionHasErrors('file_path');

        $this->actingAs($admin)
            ->post(route('admin.archive.store'), [
                'title_bn' => 'নথি পরীক্ষা',
                'file_path' => 'documents/test.pdf',
            ])
            ->assertRedirect(route('admin.archive.index'));

        $this->assertDatabaseHas('archive_documents', [
            'title_bn' => 'নথি পরীক্ষা',
            'file_path' => 'documents/test.pdf',
        ]);
    }

    public function test_editor_cannot_edit_or_delete_published_article_and_xss_is_stripped(): void
    {
        $editor = $this->editor();
        $category = $this->category();

        $this->actingAs($editor)
            ->post(route('staff.articles.store'), [
                'title_bn' => 'নিরাপদ আর্টিকেল',
                'category_id' => $category->id,
                'body_bn' => '<p>বৈধ লেখা</p><script>alert(1)</script><img src="x" onerror="alert(2)">',
                'action' => 'save',
            ])
            ->assertRedirect(route('staff.articles.index'));

        $draft = Article::where('author_id', $editor->id)->firstOrFail();
        $this->assertStringNotContainsString('<script>', $draft->body_bn);
        $this->assertStringNotContainsString('onerror', $draft->body_bn);
        $this->assertStringContainsString('<p>বৈধ লেখা</p>', $draft->body_bn);

        $published = $this->article([
            'author_id' => $editor->id,
            'status' => 'published',
        ]);

        $this->actingAs($editor)
            ->get(route('staff.articles.edit', $published))
            ->assertForbidden();

        $this->actingAs($editor)
            ->put(route('staff.articles.update', $published), [
                'title_bn' => 'পরিবর্তিত',
                'category_id' => $category->id,
                'body_bn' => '<p>হ্যাক</p>',
                'action' => 'submit',
            ])
            ->assertForbidden();

        $this->actingAs($editor)
            ->delete(route('staff.articles.destroy', $published))
            ->assertForbidden();
    }

    public function test_user_cannot_comment_on_draft_or_cross_article_parent(): void
    {
        $user = User::factory()->create();
        $draft = $this->article(['status' => 'draft']);
        $publishedA = $this->article();
        $publishedB = $this->article();
        $parentOnB = Comment::create([
            'article_id' => $publishedB->id,
            'user_id' => $user->id,
            'body' => 'B comment',
            'status' => 'approved',
        ]);

        $this->actingAs($user)
            ->post(route('comments.store'), [
                'article_id' => $draft->id,
                'body' => 'Draft comment',
            ])
            ->assertSessionHasErrors('article_id');

        $this->actingAs($user)
            ->post(route('comments.store'), [
                'article_id' => $publishedA->id,
                'parent_id' => $parentOnB->id,
                'body' => 'Cross reply',
            ])
            ->assertSessionHasErrors('parent_id');
    }

    public function test_admin_can_unset_article_boolean_flags_on_update(): void
    {
        $admin = $this->admin();
        $article = $this->article([
            'is_breaking' => true,
            'is_featured' => true,
            'is_editor_pick' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.articles.update', $article), [
                'title_bn' => $article->title_bn,
                'category_id' => $article->category_id,
                'body_bn' => $article->body_bn,
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.articles.index'));

        $article->refresh();
        $this->assertFalse($article->is_breaking);
        $this->assertFalse($article->is_featured);
        $this->assertFalse($article->is_editor_pick);
    }

    public function test_dashboard_and_profile_handle_soft_deleted_articles_safely(): void
    {
        $user = User::factory()->create();
        $article = $this->article();

        SavedArticle::create(['user_id' => $user->id, 'article_id' => $article->id]);
        Comment::create([
            'article_id' => $article->id,
            'user_id' => $user->id,
            'body' => 'আমার মন্তব্য',
            'status' => 'approved',
        ]);

        $article->delete();

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $this->actingAs($user)->get(route('profile.show'))->assertOk();
    }
}

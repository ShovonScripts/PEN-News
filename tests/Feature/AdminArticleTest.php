<?php

namespace Tests\Feature;

use App\Models\ArticleTag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesRecords;
use Tests\TestCase;

class AdminArticleTest extends TestCase
{
    use CreatesRecords, RefreshDatabase;

    public function test_admin_can_create_an_article(): void
    {
        $admin = $this->admin();
        $category = $this->category();

        $response = $this->actingAs($admin)->post('/admin/articles', [
            'title_bn' => 'নতুন সংবাদ',
            'category_id' => $category->id,
            'body_bn' => '<p>বডি</p>',
            'status' => 'draft',
        ]);

        $response->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseHas('articles', ['title_bn' => 'নতুন সংবাদ', 'status' => 'draft']);
    }

    public function test_tags_can_be_cleared_when_updating_an_article(): void
    {
        $admin = $this->admin();
        $article = $this->article();
        ArticleTag::create(['article_id' => $article->id, 'tag' => 'পুরনো']);

        $this->actingAs($admin)->put('/admin/articles/'.$article->id, [
            'title_bn' => $article->title_bn,
            'category_id' => $article->category_id,
            'body_bn' => $article->body_bn,
            'status' => 'published',
            'tags' => '',
        ])->assertRedirect(route('admin.articles.index'));

        $this->assertSame(0, ArticleTag::where('article_id', $article->id)->count());
    }

    public function test_editor_cannot_reach_the_admin_panel_but_can_reach_staff_area(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($editor)->get('/staff/articles')->assertOk();
    }

    public function test_guest_is_redirected_from_admin_panel(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
    }
}

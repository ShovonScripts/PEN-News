<?php

namespace Tests\Concerns;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

trait CreatesRecords
{
    protected function admin(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'is_admin' => true,
            'is_editor' => true,
            'is_active' => true,
        ], $attributes));
    }

    protected function editor(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'is_admin' => false,
            'is_editor' => true,
            'is_active' => true,
        ], $attributes));
    }

    protected function category(array $attributes = []): Category
    {
        return Category::create(array_merge([
            'name_bn' => 'শিক্ষা',
            'name_en' => 'Education',
            'slug' => 'education-'.Str::random(6),
            'is_active' => true,
            'order' => 1,
        ], $attributes));
    }

    protected function article(array $attributes = []): Article
    {
        $author = $attributes['author_id'] ?? User::factory()->create()->id;
        $category = $attributes['category_id'] ?? $this->category()->id;
        $title = $attributes['title_bn'] ?? 'পরীক্ষার খবর '.Str::random(5);

        return Article::create(array_merge([
            'author_id' => $author,
            'category_id' => $category,
            'title_bn' => $title,
            'slug' => Str::slug($title).'-'.Str::random(4),
            'body_bn' => '<p>বিস্তারিত খবর।</p>',
            'status' => 'published',
            'published_at' => now(),
        ], $attributes));
    }
}

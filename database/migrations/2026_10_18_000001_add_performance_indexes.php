<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->index(['status', 'published_at'], 'articles_status_published_idx');
            $table->index(['category_id', 'status'], 'articles_category_status_idx');
            $table->index(['is_slider', 'slider_order'], 'articles_slider_idx');
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->index(['article_id', 'status'], 'comments_article_status_idx');
            $table->index('parent_id', 'comments_parent_idx');
        });

        Schema::table('page_views', function (Blueprint $table) {
            $table->index(['viewable_type', 'viewable_id'], 'page_views_viewable_idx');
            $table->index('created_at', 'page_views_created_idx');
        });

        Schema::table('article_tag', function (Blueprint $table) {
            $table->index('tag', 'article_tag_tag_idx');
        });

        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->index('email', 'newsletter_email_idx');
            $table->index('is_active', 'newsletter_active_idx');
        });

        Schema::table('advertisements', function (Blueprint $table) {
            $table->index(['position', 'is_active'], 'ads_position_active_idx');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex('articles_status_published_idx');
            $table->dropIndex('articles_category_status_idx');
            $table->dropIndex('articles_slider_idx');
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->dropIndex('comments_article_status_idx');
            $table->dropIndex('comments_parent_idx');
        });

        Schema::table('page_views', function (Blueprint $table) {
            $table->dropIndex('page_views_viewable_idx');
            $table->dropIndex('page_views_created_idx');
        });

        Schema::table('article_tag', function (Blueprint $table) {
            $table->dropIndex('article_tag_tag_idx');
        });

        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->dropIndex('newsletter_email_idx');
            $table->dropIndex('newsletter_active_idx');
        });

        Schema::table('advertisements', function (Blueprint $table) {
            $table->dropIndex('ads_position_active_idx');
        });
    }
};

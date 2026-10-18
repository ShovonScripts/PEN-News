<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Media;
use App\Models\NewsletterSubscriber;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        View::composer('admin.partials.sidebar', function ($view) {
            $view->with(Cache::remember('admin.sidebar.counts', 60, fn () => [
                'pendingCount' => Article::where('status', 'submitted')->count(),
                'scheduledCount' => Article::where('status', 'scheduled')->count(),
                'adminCount' => User::where('is_admin', true)->count(),
                'unreadContactCount' => Contact::unread()->count(),
                'subscriberCount' => NewsletterSubscriber::active()->count(),
                'mediaCount' => Media::count(),
            ]));
        });

        View::composer(['partials.header', 'partials.footer'], function ($view) {
            $view->with('navCategories', $this->navigationCategories());
        });

        View::composer('partials.header', function ($view) {
            $view->with('siteNameBn', Setting::get('site_name_bn', 'প্রাথমিক শিক্ষা নিউজ'));
            $view->with('siteLogo', Setting::get('site_logo', ''));
        });

        View::composer('partials.footer', function ($view) {
            $view->with('footerCategories', $this->navigationCategories());
            $view->with('socialFacebook', Setting::get('social_facebook', ''));
            $view->with('socialTwitter', Setting::get('social_twitter', ''));
            $view->with('socialYoutube', Setting::get('social_youtube', ''));
            $view->with('socialInstagram', Setting::get('social_instagram', ''));
            $view->with('socialLinkedin', Setting::get('social_linkedin', ''));
            $view->with('socialWhatsapp', Setting::get('social_whatsapp', ''));
        });
    }

    /**
     * @return Collection<int, Category>
     */
    private function navigationCategories(): Collection
    {
        return Cache::remember(
            'nav.categories',
            300,
            fn () => Category::where('is_active', true)->orderBy('order')->get()
        );
    }
}

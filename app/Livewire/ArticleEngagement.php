<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\SavedArticle;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ArticleEngagement extends Component
{
    public Article $article;

    public bool $liked = false;

    public bool $saved = false;

    public int $likesCount = 0;

    public function mount(Article $article): void
    {
        $this->article = $article;
        $this->refreshState();
    }

    public function toggleLike(): void
    {
        $user = Auth::user();
        if (! $user) {
            $this->dispatch('pen:toast', message: 'পছন্দ করতে লগইন করুন');

            return;
        }

        if ($this->article->status !== 'published') {
            return;
        }

        if ($user->likedArticles()->where('article_id', $this->article->id)->exists()) {
            $user->likedArticles()->detach($this->article->id);
            $this->liked = false;
            $this->dispatch('pen:toast', message: 'পছন্দ থেকে সরানো হয়েছে');
        } else {
            $user->likedArticles()->syncWithoutDetaching([$this->article->id]);
            $this->liked = true;
            $this->dispatch('pen:toast', message: 'আর্টিকেলটি পছন্দ করেছেন');
        }

        $this->likesCount = $this->article->likedByUsers()->count();
    }

    public function toggleSave(): void
    {
        $user = Auth::user();
        if (! $user) {
            $this->dispatch('pen:toast', message: 'সংরক্ষণ করতে লগইন করুন');

            return;
        }

        if ($this->article->status !== 'published') {
            return;
        }

        $existing = SavedArticle::where('user_id', $user->id)
            ->where('article_id', $this->article->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $this->saved = false;
            $this->dispatch('pen:toast', message: 'সংরক্ষণ থেকে সরানো হয়েছে');
        } else {
            SavedArticle::firstOrCreate([
                'user_id' => $user->id,
                'article_id' => $this->article->id,
            ]);
            $this->saved = true;
            $this->dispatch('pen:toast', message: 'সংরক্ষণ করা হয়েছে');
        }
    }

    private function refreshState(): void
    {
        $this->likesCount = $this->article->likedByUsers()->count();
        $user = Auth::user();
        if ($user) {
            $this->liked = $user->likedArticles()->where('article_id', $this->article->id)->exists();
            $this->saved = SavedArticle::where('user_id', $user->id)
                ->where('article_id', $this->article->id)
                ->exists();
        }
    }

    public function render(): View
    {
        return view('livewire.article-engagement');
    }
}

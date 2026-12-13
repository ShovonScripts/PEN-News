<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ArticleComments extends Component
{
    public Article $article;

    public string $body = '';

    public ?int $parentId = null;

    public ?string $replyToName = null;

    public string $notice = '';

    public function mount(Article $article): void
    {
        $this->article = $article;
    }

    public function replyTo(int $commentId, string $authorName): void
    {
        $this->parentId = $commentId;
        $this->replyToName = $authorName;
        $this->notice = '';
    }

    public function cancelReply(): void
    {
        $this->parentId = null;
        $this->replyToName = null;
    }

    public function submitComment(): void
    {
        $user = Auth::user();
        if (! $user) {
            $this->dispatch('pen:toast', message: 'মন্তব্য করতে লগইন করুন');

            return;
        }

        if ($this->article->status !== 'published') {
            return;
        }

        $this->validate([
            'body' => 'required|string|min:2|max:2000',
        ], [
            'body.required' => 'অনুগ্রহ করে আপনার মন্তব্য লিখুন।',
            'body.min' => 'মন্তব্য অন্তত ২ অক্ষরের হতে হবে।',
            'body.max' => 'মন্তব্য সর্বোচ্চ ২০০০ অক্ষরের হতে পারে।',
        ]);

        if ($this->parentId !== null) {
            $parent = Comment::where('id', $this->parentId)
                ->where('article_id', $this->article->id)
                ->whereNull('parent_id')
                ->first();

            if (! $parent) {
                $this->addError('body', 'অবৈধ মূল মন্তব্য নির্বাচিত হয়েছে।');

                return;
            }
        }

        Comment::create([
            'article_id' => $this->article->id,
            'user_id' => $user->id,
            'parent_id' => $this->parentId,
            'body' => trim($this->body),
            'status' => 'pending',
        ]);

        $this->body = '';
        $this->parentId = null;
        $this->replyToName = null;
        $this->notice = 'আপনার মন্তব্য অনুমোদনের জন্য পাঠানো হয়েছে। অনুমোদনের পর তা প্রকাশিত হবে।';
        $this->dispatch('pen:toast', message: 'মন্তব্য পাঠানো হয়েছে!');
    }

    public function render(): View
    {
        $comments = $this->article->comments()
            ->whereNull('parent_id')
            ->where('status', 'approved')
            ->with(['user', 'replies' => fn ($q) => $q->where('status', 'approved')->with('user')])
            ->latest()
            ->get();

        return view('livewire.article-comments', compact('comments'));
    }
}

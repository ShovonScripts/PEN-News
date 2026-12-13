<?php

namespace App\Livewire\Admin;

use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CommentTable extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $status = '';

    #[Url(except: '')]
    public string $search = '';

    public function updating(string $property): void
    {
        if (in_array($property, ['status', 'search'], true)) {
            $this->resetPage();
        }
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
        $this->resetPage();
    }

    public function approve(int $commentId): void
    {
        if (! auth()->user()?->is_admin) {
            abort(403);
        }

        $comment = Comment::findOrFail($commentId);
        $comment->update(['status' => 'approved']);
        $this->dispatch('pen:toast', message: 'মন্তব্য অনুমোদিত হয়েছে।');
    }

    public function reject(int $commentId): void
    {
        if (! auth()->user()?->is_admin) {
            abort(403);
        }

        $comment = Comment::findOrFail($commentId);
        $comment->update(['status' => 'hidden']);
        $this->dispatch('pen:toast', message: 'মন্তব্য প্রত্যাখ্যান করা হয়েছে।');
    }

    public function deleteComment(int $commentId): void
    {
        if (! auth()->user()?->is_admin) {
            abort(403);
        }

        $comment = Comment::findOrFail($commentId);
        $comment->delete();
        $this->dispatch('pen:toast', message: 'মন্তব্য ডিলিট করা হয়েছে।');
    }

    public function render(): View
    {
        $counts = [
            'all' => Comment::count(),
            'pending' => Comment::where('status', 'pending')->count(),
            'approved' => Comment::where('status', 'approved')->count(),
            'hidden' => Comment::where('status', 'hidden')->count(),
        ];

        $query = Comment::with(['user', 'article'])->latest();

        if ($this->status !== '' && in_array($this->status, ['pending', 'approved', 'hidden'], true)) {
            $query->where('status', $this->status);
        }

        if ($this->search !== '') {
            $term = $this->search;
            $query->where(function ($q) use ($term) {
                $q->where('body', 'like', "%{$term}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%"))
                    ->orWhereHas('article', fn ($a) => $a->where('title_bn', 'like', "%{$term}%"));
            });
        }

        $comments = $query->paginate(20);

        return view('livewire.admin.comment-table', compact('comments', 'counts'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\ArticleTag;
use App\Models\Category;
use App\Services\ArticleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StaffArticleController extends Controller
{
    public function __construct(private ArticleService $articleService) {}

    public function index(): View
    {
        $articles = Article::where('author_id', Auth::id())
            ->with(['category', 'staff', 'staffs'])
            ->latest()
            ->paginate(20);

        return view('staff.articles.index', compact('articles'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('order')->get();

        return view('staff.articles.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title_bn' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'body_bn' => 'required|string',
            'excerpt_bn' => 'nullable|string',
            'featured_image' => 'nullable|string|max:500',
            'video_url' => 'nullable|string|max:500',
            'tags' => 'nullable|string',
            'action' => 'required|in:save,submit',
        ]);

        $validated['body_bn'] = $this->articleService->sanitizeHtml($validated['body_bn']);
        $validated['slug'] = $this->articleService->generateUniqueSlug($validated['title_bn']);
        $validated['author_id'] = Auth::id();
        $validated['status'] = $validated['action'] === 'submit'
            ? ArticleStatus::SUBMITTED->value
            : ArticleStatus::DRAFT->value;
        $validated['reading_time_minutes'] = $this->articleService->calculateReadingTime($validated['body_bn']);

        $article = Article::create($validated);

        if (! empty($validated['tags'])) {
            foreach (array_filter(array_map('trim', explode(',', $validated['tags']))) as $tag) {
                ArticleTag::create([
                    'article_id' => $article->id,
                    'tag' => $tag,
                ]);
            }
        }

        return redirect()->route('staff.articles.index')
            ->with('success', $validated['action'] === 'submit'
                ? 'পর্যালোচনার জন্য জমা দেওয়া হয়েছে!'
                : 'খসড়া সংরক্ষিত হয়েছে!');
    }

    public function edit(Article $article): View
    {
        $this->authorizeEditableArticle($article);
        $categories = Category::where('is_active', true)->orderBy('order')->get();

        return view('staff.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $this->authorizeEditableArticle($article);

        $validated = $request->validate([
            'title_bn' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'body_bn' => 'required|string',
            'excerpt_bn' => 'nullable|string',
            'featured_image' => 'nullable|string|max:500',
            'video_url' => 'nullable|string|max:500',
            'tags' => 'nullable|string',
            'action' => 'required|in:save,submit',
        ]);

        $sanitizedBody = $this->articleService->sanitizeHtml($validated['body_bn']);
        $status = $validated['action'] === 'submit'
            ? ArticleStatus::SUBMITTED->value
            : ArticleStatus::DRAFT->value;

        $article->update([
            'title_bn' => $validated['title_bn'],
            'category_id' => $validated['category_id'],
            'body_bn' => $sanitizedBody,
            'excerpt_bn' => $validated['excerpt_bn'] ?? null,
            'featured_image' => $validated['featured_image'] ?? null,
            'video_url' => $validated['video_url'] ?? null,
            'status' => $status,
            'reading_time_minutes' => $this->articleService->calculateReadingTime($sanitizedBody),
        ]);

        if ($request->has('tags')) {
            $article->tags()->delete();
            foreach (array_filter(array_map('trim', explode(',', $validated['tags'] ?? ''))) as $tag) {
                ArticleTag::create([
                    'article_id' => $article->id,
                    'tag' => $tag,
                ]);
            }
        }

        $msg = $validated['action'] === 'submit'
            ? 'আর্টিকেল পর্যালোচনার জন্য জমা দেওয়া হয়েছে!'
            : 'খসড়া আপডেট করা হয়েছে!';

        return redirect()->route('staff.articles.index')->with('success', $msg);
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->authorizeEditableArticle($article);
        $article->delete();

        return redirect()->route('staff.articles.index')->with('success', 'আর্টিকেল ডিলিট করা হয়েছে!');
    }

    private function authorizeEditableArticle(Article $article): void
    {
        if ($article->author_id !== Auth::id()) {
            abort(403);
        }

        if (! Auth::user()->is_admin && in_array($article->status, [ArticleStatus::PUBLISHED->value, ArticleStatus::ARCHIVED->value], true)) {
            abort(403, 'প্রকাশিত বা আর্কাইভ করা আর্টিকেল পরিবর্তন বা ডিলিট করা যাবে না।');
        }
    }
}

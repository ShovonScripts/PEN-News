<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleTag;
use App\Models\Category;
use App\Models\District;
use App\Models\Staff;
use App\Services\ArticleService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(private ArticleService $articleService) {}

    public function index(Request $request): View
    {
        $query = Article::with(['author', 'category', 'staff', 'staffs']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $articles = $query->latest()->paginate(20)->withQueryString();

        return view('admin.articles.index', compact('articles'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('order')->get();
        $districts = District::orderBy('name_bn')->get();
        $staff = Staff::where('is_active', true)->orderBy('order')->get();

        return view('admin.articles.create', compact('categories', 'districts', 'staff'));
    }

    public function store(Request $request): RedirectResponse
    {
        $publishedAtRule = ['nullable', 'date'];
        if ($request->status === 'scheduled') {
            $publishedAtRule[] = function ($attribute, $value, $fail) {
                if ($value && Carbon::parse($value)->isPast()) {
                    $fail('নির্ধারিত পোস্টের জন্য সময় ভবিষ্যতের হতে হবে।');
                }
            };
        }

        $validated = $request->validate([
            'title_bn' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'body_bn' => 'required|string',
            'excerpt_bn' => 'nullable|string',
            'featured_image' => 'nullable|string|max:500',
            'video_url' => 'nullable|string|max:500',
            'status' => ['required', Rule::enum(ArticleStatus::class)],
            'published_at' => $publishedAtRule,
            'is_breaking' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_editor_pick' => 'nullable|boolean',
            'district_id' => 'nullable|exists:districts,id',
            'staff_ids' => 'nullable|array',
            'staff_ids.*' => 'exists:staff,id',
            'tags' => 'nullable|string',
        ]);

        $validated['slug'] = $this->articleService->generateUniqueSlug($validated['title_bn']);
        $validated['author_id'] = Auth::id();
        $validated['reading_time_minutes'] = $this->articleService->calculateReadingTime($validated['body_bn']);

        if ($validated['status'] === ArticleStatus::PUBLISHED->value && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        } elseif ($validated['status'] === ArticleStatus::SCHEDULED->value) {
            $validated['published_at'] = $validated['published_at'] ?? now()->addHour();
        }

        $article = Article::create($validated);

        if (! empty($validated['staff_ids'])) {
            $article->staffs()->sync($validated['staff_ids']);
            $article->staff_id = $validated['staff_ids'][0];
            $article->save();
        }

        if (! empty($validated['tags'])) {
            foreach (array_filter(array_map('trim', explode(',', $validated['tags']))) as $tag) {
                ArticleTag::create([
                    'article_id' => $article->id,
                    'tag' => $tag,
                ]);
            }
        }

        return redirect()->route('admin.articles.index')
            ->with('success', 'আর্টিকেল তৈরি করা হয়েছে।');
    }

    public function edit(Article $article): View
    {
        $categories = Category::where('is_active', true)->orderBy('order')->get();
        $districts = District::orderBy('name_bn')->get();
        $staff = Staff::where('is_active', true)->orderBy('order')->get();

        return view('admin.articles.edit', compact('article', 'categories', 'districts', 'staff'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $publishedAtRule = ['nullable', 'date'];
        if ($request->status === 'scheduled') {
            $publishedAtRule[] = function ($attribute, $value, $fail) {
                if ($value && Carbon::parse($value)->isPast()) {
                    $fail('নির্ধারিত পোস্টের জন্য সময় ভবিষ্যতের হতে হবে।');
                }
            };
        }

        $validated = $request->validate([
            'title_bn' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'body_bn' => 'required|string',
            'excerpt_bn' => 'nullable|string',
            'featured_image' => 'nullable|string|max:500',
            'video_url' => 'nullable|string|max:500',
            'status' => ['required', Rule::enum(ArticleStatus::class)],
            'published_at' => $publishedAtRule,
            'is_breaking' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_editor_pick' => 'nullable|boolean',
            'district_id' => 'nullable|exists:districts,id',
            'staff_ids' => 'nullable|array',
            'staff_ids.*' => 'exists:staff,id',
            'tags' => 'nullable|string',
        ]);

        if (empty($article->slug)) {
            $validated['slug'] = $this->articleService->generateUniqueSlug($validated['title_bn'] ?? $article->title_bn, $article->id);
        }

        $validated['reading_time_minutes'] = $this->articleService->calculateReadingTime($validated['body_bn']);

        if ($validated['status'] === ArticleStatus::PUBLISHED->value && ! $article->published_at) {
            $validated['published_at'] = now();
        } elseif ($validated['status'] === ArticleStatus::SCHEDULED->value && empty($validated['published_at'])) {
            $validated['published_at'] = now()->addHour();
        }

        $validated['is_breaking'] = $request->boolean('is_breaking');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_editor_pick'] = $request->boolean('is_editor_pick');

        $article->update($validated);

        $staffIds = $validated['staff_ids'] ?? [];
        $article->staffs()->sync($staffIds);
        $article->staff_id = ! empty($staffIds) ? $staffIds[0] : null;
        $article->save();

        if ($request->has('tags')) {
            $article->tags()->delete();
            foreach (array_filter(array_map('trim', explode(',', $validated['tags'] ?? ''))) as $tag) {
                ArticleTag::create([
                    'article_id' => $article->id,
                    'tag' => $tag,
                ]);
            }
        }

        return redirect()->route('admin.articles.index')
            ->with('success', 'আর্টিকেল আপডেট করা হয়েছে।');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'আর্টিকেল ডিলিট করা হয়েছে।');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:articles,id',
            'action' => 'required|in:publish,draft,archive,delete',
        ]);

        $count = count($validated['ids']);
        $query = Article::whereIn('id', $validated['ids']);

        match ($validated['action']) {
            'publish' => $query->update(['status' => ArticleStatus::PUBLISHED->value, 'published_at' => DB::raw('COALESCE(published_at, NOW())')]),
            'draft' => $query->update(['status' => ArticleStatus::DRAFT->value]),
            'archive' => $query->update(['status' => ArticleStatus::ARCHIVED->value]),
            // Same soft-delete path as destroy(): SoftDeletes makes builder delete() a soft delete.
            'delete' => $query->delete(),
            default => null,
        };

        $labels = [
            'publish' => 'প্রকাশিত',
            'draft' => 'খসড়া',
            'archive' => 'আর্কাইভ',
            'delete' => 'ডিলিট',
        ];

        // back() preserves the previous URL including its query string; RedirectResponse has no withQueryString()
        return back()->with('success', "{$count} টি আর্টিকেলে '{$labels[$validated['action']]}' অ্যাকশন সম্পন্ন হয়েছে।");
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->store('media/featured', 'public');

        return response()->json([
            'url' => asset('storage/'.$path),
        ]);
    }
}

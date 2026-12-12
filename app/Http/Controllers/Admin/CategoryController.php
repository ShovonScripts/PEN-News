<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::with(['children' => fn ($q) => $q->orderBy('order')])
            ->parents()
            ->orderBy('order')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $parents = Category::parents()->orderBy('order')->get();

        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_bn' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['slug'] = ! empty($validated['slug'])
            ? $validated['slug']
            : $this->uniqueSlug($validated['name_en']);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        Category::create($validated);
        $this->forgetCache();

        return redirect()->route('admin.categories.index')
            ->with('success', 'বিভাগ তৈরি করা হয়েছে।');
    }

    public function edit(Category $category): View
    {
        $parents = Category::parents()->where('id', '!=', $category->id)->orderBy('order')->get();

        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name_bn' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug,'.$category->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id|not_in:'.$category->id,
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['order'] = $validated['order'] ?? $category->order ?? 0;
        $category->update($validated);
        $this->forgetCache();

        return redirect()->route('admin.categories.index')
            ->with('success', 'বিভাগ আপডেট করা হয়েছে।');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->articles()->exists()) {
            return back()->withErrors(['error' => 'এই বিভাগে আর্টিকেল আছে, প্রথমে সরান।']);
        }
        if ($category->isParent()) {
            return back()->withErrors(['error' => 'এই বিভাগের উপ-বিভাগ আছে, প্রথমে সরান।']);
        }
        $category->delete();
        $this->forgetCache();

        return redirect()->route('admin.categories.index')
            ->with('success', 'বিভাগ ডিলিট করা হয়েছে।');
    }

    private function uniqueSlug(string $nameEn): string
    {
        $base = Str::slug($nameEn);
        if ($base === '') {
            $base = 'category';
        }
        $slug = $base;
        $i = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    private function forgetCache(): void
    {
        Cache::forget('nav.categories');
        Cache::forget('home_categories');
        Cache::forget('admin.sidebar.counts');
    }
}

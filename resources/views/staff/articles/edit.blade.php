@extends('layouts.staff')
@section('title', 'আর্টিকেল এডিট')
@section('content')
<div class="mb-6">
    <a href="{{ route('staff.articles.index') }}" class="inline-flex items-center gap-1 text-xs text-[#999] dark:text-[#9a9a9a] hover:text-[#0d0d0d] dark:hover:text-white transition">
        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        ফিরে যান
    </a>
</div>
<h1 class="font-serif text-2xl font-bold mb-6 dark:text-white">আর্টিকেল এডিট</h1>
<div class="bg-white dark:bg-[#1e1e1e] border border-[#e0e0e0] dark:border-[#333] p-6 md:p-8">
    <form method="POST" action="{{ route('staff.articles.update', $article) }}" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label for="staff-article-title" class="block text-sm font-medium text-[#666] dark:text-[#999] mb-1">শিরোনাম (বাংলা) *</label>
            <input type="text" id="staff-article-title" name="title_bn" value="{{ old('title_bn', $article->title_bn) }}" required
                class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#2a2a2a] dark:text-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-[#888]">
            @error('title_bn')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="staff-article-category" class="block text-sm font-medium text-[#666] dark:text-[#999] mb-1">বিভাগ *</label>
            <select id="staff-article-category" name="category_id" required
                class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#2a2a2a] dark:text-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-[#888]">
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected($article->category_id == $cat->id)>{{ $cat->name_bn }}</option>
                @endforeach
            </select>
            @error('category_id')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="staff-article-excerpt" class="block text-sm font-medium text-[#666] dark:text-[#999] mb-1">সারসংক্ষেপ</label>
            <textarea id="staff-article-excerpt" name="excerpt_bn" rows="2"
                class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#2a2a2a] dark:text-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-[#888]">{{ old('excerpt_bn', $article->excerpt_bn) }}</textarea>
            @error('excerpt_bn')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="staff-article-body" class="block text-sm font-medium text-[#666] dark:text-[#999] mb-1">বডি *</label>
            <textarea id="staff-article-body" name="body_bn" rows="15" required
                class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#2a2a2a] dark:text-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-[#888] font-mono leading-relaxed">{{ old('body_bn', $article->body_bn) }}</textarea>
            @error('body_bn')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="staff-article-featured-image" class="block text-sm font-medium text-[#666] dark:text-[#999] mb-1">ফিচারড ইমেজ URL</label>
            <input type="text" id="staff-article-featured-image" name="featured_image" value="{{ old('featured_image', $article->featured_image) }}"
                class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#2a2a2a] dark:text-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-[#888]">
            @error('featured_image')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="staff-article-video-url" class="block text-sm font-medium text-[#666] dark:text-[#999] mb-1">ইউটিউব ভিডিও লিংক</label>
            <input type="text" id="staff-article-video-url" name="video_url" value="{{ old('video_url', $article->video_url) }}" placeholder="https://youtube.com/watch?v=..."
                class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#2a2a2a] dark:text-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-[#888]">
            @error('video_url')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="staff-article-tags" class="block text-sm font-medium text-[#666] dark:text-[#999] mb-1">ট্যাগ (কমা দিয়ে)</label>
            <input type="text" id="staff-article-tags" name="tags" value="{{ old('tags', $article->tags->pluck('tag')->join(', ')) }}"
                class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#2a2a2a] dark:text-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-[#888]">
            @error('tags')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex justify-end gap-3 pt-4 border-t border-[#e0e0e0] dark:border-[#333]">
            <button type="submit" name="action" value="save"
                class="border border-[#0d0d0d] dark:border-[#888] text-[#0d0d0d] dark:text-[#e0e0e0] px-6 py-2.5 text-sm font-medium hover:bg-[#f5f5f5] dark:hover:bg-[#2a2a2a] transition">
                খসড়া হিসেবে সংরক্ষণ
            </button>
            @if($article->status !== 'submitted')
            <button type="submit" name="action" value="submit"
                class="bg-[#E02020] dark:bg-[#cc1a1a] text-white px-6 py-2.5 text-sm font-medium hover:bg-red-700 dark:hover:bg-[#991515] transition">
                পর্যালোচনার জন্য জমা দিন
            </button>
            @endif
        </div>
    </form>
</div>
@endsection

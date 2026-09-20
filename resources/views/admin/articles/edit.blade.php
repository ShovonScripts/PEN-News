@extends('layouts.admin')
@section('title', 'আর্টিকেল এডিট')
@section('content')
    @php
        $statusLabels = ['draft' => 'খসড়া', 'submitted' => 'পর্যালোচনায়', 'published' => 'প্রকাশিত', 'scheduled' => 'নির্ধারিত', 'archived' => 'আর্কাইভ'];
        $currentStatus = (string) $article->status;
    @endphp
    <div class="mb-6">
        <a href="{{ route('admin.articles.index') }}" class="text-xs text-[#999] hover:text-[#0d0d0d] transition"><span class="flex items-center gap-1"><svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> ফিরে যান</span></a>
    </div>
    <div class="flex items-center gap-3 mb-6">
        <h1 class="font-serif text-2xl font-bold">আর্টিকেল এডিট</h1>
        <span class="badge-flag badge-{{ $currentStatus }}">{{ $statusLabels[$currentStatus] ?? $currentStatus }}</span>
    </div>
    <div class="bg-white dark:bg-[#1a1a1a] border border-[#e0e0e0] dark:border-[#333] p-6 md:p-8">
        <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label for="article-title" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">শিরোনাম (বাংলা) *</label>
                <input type="text" id="article-title" name="title_bn" value="{{ old('title_bn', $article->title_bn) }}" required
                    class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
                @error('title_bn')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="article-category" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">বিভাগ *</label>
                    <select id="article-category" name="category_id" required class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $article->category_id) == $cat->id)>{{ $cat->name_bn }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="article-staff-ids" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">প্রতিবেদক (একাধিক নির্বাচন করতে ctrl+ক্লিক)</label>
                    <select id="article-staff-ids" name="staff_ids[]" multiple
                        class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white min-h-[100px]">
                        @foreach($staff as $s)
                        <option value="{{ $s->id }}" @selected(in_array($s->id, old('staff_ids', $article->staffs->pluck('id')->toArray())))>{{ $s->name_bn }} — {{ $s->designation_bn }}</option>
                        @endforeach
                    </select>
                    @error('staff_ids')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="article-district" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">জেলা</label>
                    <select id="article-district" name="district_id" class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
                        <option value="" @selected(old('district_id', $article->district_id) === null || old('district_id', $article->district_id) === '')>—</option>
                        @foreach($districts as $d)
                        <option value="{{ $d->id }}" @selected(old('district_id', $article->district_id) == $d->id)>{{ $d->name_bn }}</option>
                        @endforeach
                    </select>
                    @error('district_id')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
                </div>
                <div></div>
            </div>
            <div>
                <label for="article-excerpt" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">সারসংক্ষেপ</label>
                <textarea id="article-excerpt" name="excerpt_bn" rows="2"
                    class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">{{ old('excerpt_bn', $article->excerpt_bn) }}</textarea>
                @error('excerpt_bn')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="article-body" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">বডি *</label>
                <textarea id="article-body" name="body_bn" data-editor required
                    class="w-full border border-[#e0e0e0] dark:border-[#444] px-4 py-2.5 text-sm">{{ old('body_bn', $article->body_bn) }}</textarea>
                @error('body_bn')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="featuredImage" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">ফিচারড ইমেজ</label>
                    <div class="flex gap-2 mb-2">
                        <input type="text" name="featured_image" id="featuredImage" value="{{ old('featured_image', $article->featured_image) }}" placeholder="https://... অথবা ফাইল আপলোড করুন"
                            class="flex-1 border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
                        <label class="border border-[#e0e0e0] dark:border-[#444] px-3 py-2.5 text-sm hover:bg-[#f5f5f5] dark:hover:bg-[#333] cursor-pointer" title="লোকাল ফাইল আপলোড">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            <input type="file" accept="image/*" class="hidden" onchange="uploadFeaturedImage(this)">
                        </label>
                        <button type="button" onclick="openMediaLibraryForField('featuredImage')" title="মিডিয়া লাইব্রেরি থেকে নির্বাচন"
                            class="border border-[#e0e0e0] dark:border-[#444] px-3 py-2.5 text-sm hover:bg-[#f5f5f5] dark:hover:bg-[#333] transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </button>
                    </div>
                    <div id="featuredImagePreview" class="{{ $article->featured_image ? '' : 'hidden' }} mb-2">
                        <img id="featuredPreviewImg" src="{{ $article->featured_image_url }}" class="h-32 w-auto object-cover rounded border border-[#e0e0e0] dark:border-[#444]">
                    </div>
                    @error('featured_image')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="article-video-url" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">ইউটিউব ভিডিও লিংক</label>
                    <input type="text" id="article-video-url" name="video_url" value="{{ old('video_url', $article->video_url) }}" placeholder="https://youtube.com/watch?v=..."
                        class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
                    @error('video_url')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="article-published-at" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">নির্ধারিত প্রকাশের সময়</label>
                <input type="datetime-local" id="article-published-at" name="published_at" value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}" min="{{ ($article->published_at && $article->published_at->isPast()) ? $article->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i') }}"
                    class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
                @error('published_at')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
                <p class="text-xs text-[#999] mt-1">শুধুমাত্র নির্ধারিত প্রকাশের জন্য পূরণ করুন</p>
            </div>
            <div>
                <label for="article-tags" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">ট্যাগ (কমা দিয়ে)</label>
                <input type="text" id="article-tags" name="tags" value="{{ old('tags', $article->tags->pluck('tag')->join(', ')) }}"
                    class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
                @error('tags')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-center gap-6 pt-2">
                <label for="article-is-breaking" class="flex items-center gap-2 text-sm text-[#666] dark:text-[#aaa]">
                    <input type="checkbox" id="article-is-breaking" name="is_breaking" value="1" @checked(old('is_breaking', $article->is_breaking)) class="accent-[#E02020]"> ব্রেকিং
                </label>
                <label for="article-is-featured" class="flex items-center gap-2 text-sm text-[#666] dark:text-[#aaa]">
                    <input type="checkbox" id="article-is-featured" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured)) class="accent-[#0d0d0d]"> ফিচারড
                </label>
                <label for="article-is-editor-pick" class="flex items-center gap-2 text-sm text-[#666] dark:text-[#aaa]">
                    <input type="checkbox" id="article-is-editor-pick" name="is_editor_pick" value="1" @checked(old('is_editor_pick', $article->is_editor_pick)) class="accent-[#0d0d0d]"> এডিটরস পিক
                </label>
            </div>
            <div>
                <label for="article-status" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">প্রকাশের অবস্থা</label>
                <select id="article-status" name="status"
                    class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
                    <option value="{{ $currentStatus }}" @selected(old('status', $currentStatus) == $currentStatus)>{{ $statusLabels[$currentStatus] ?? $currentStatus }} (অপরিবর্তিত)</option>
                    @foreach(['draft', 'published', 'scheduled'] as $st)
                        @if($st !== $currentStatus)
                        <option value="{{ $st }}" @selected(old('status', $currentStatus) == $st)>{{ $statusLabels[$st] }}</option>
                        @endif
                    @endforeach
                </select>
                @error('status')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex gap-3 pt-4 border-t border-[#e0e0e0] dark:border-[#333]">
                <button type="submit"
                    class="border border-[#0d0d0d] dark:border-white text-[#0d0d0d] dark:text-white px-6 py-2.5 text-sm font-medium hover:bg-[#f5f5f5] dark:hover:bg-[#333] transition">সংরক্ষণ করুন</button>
                <button type="submit" name="status" value="draft"
                    class="border border-[#0d0d0d] dark:border-white text-[#0d0d0d] dark:text-white px-6 py-2.5 text-sm font-medium hover:bg-[#f5f5f5] dark:hover:bg-[#333] transition">খসড়া</button>
                <button type="submit" name="status" value="published"
                    class="bg-[#E02020] text-white px-6 py-2.5 text-sm font-medium hover:bg-red-700 transition">আপডেট ও প্রকাশ</button>
                <button type="submit" name="status" value="scheduled"
                    class="bg-blue-600 text-white px-6 py-2.5 text-sm font-medium hover:bg-blue-700 transition">নির্ধারিত করুন</button>
            </div>
        </form>
    </div>

    {{-- SEO Analysis Panel --}}
    <div id="seoPanel" class="mt-6 bg-white dark:bg-[#1a1a1a] border border-[#e0e0e0] dark:border-[#333] p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <svg class="h-4 w-4 text-[#999]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <h2 class="font-bold">SEO Analysis</h2>
            </div>
            <div id="seoScore" class="text-2xl font-bold font-serif">—</div>
        </div>
        <div id="seoChecks" class="space-y-2"></div>
        <p class="text-xs text-[#999] mt-3">পোস্টের শিরোনাম, বডি, এবং SEO ফিল্ডের ভিত্তিতে অটো-জেনারেটেড</p>
    </div>
@endsection

@push('editor')
<x-head.editor-config/>
@endpush

@push('scripts')
<script>
async function fetchSeoAnalysis() {
    try {
        const res = await fetch('{{ parse_url(route('admin.seo.article-analysis', $article), PHP_URL_PATH) }}');
        const data = await res.json();
        const scoreEl = document.getElementById('seoScore');
        const checksEl = document.getElementById('seoChecks');
        scoreEl.textContent = data.score + '%';
        scoreEl.className = 'text-2xl font-bold font-serif ' + (data.score >= 80 ? 'text-green-600' : data.score >= 50 ? 'text-yellow-600' : 'text-red-600');
        checksEl.innerHTML = data.checks.map(c => {
            const icon = c.status === 'pass' ? '<svg class=\"h-4 w-4 text-green-600\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M5 13l4 4L19 7\"/></svg>' : c.status === 'warning' ? '<svg class=\"h-4 w-4 text-yellow-600\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 9v2m0 4h.01\"/></svg>' : '<svg class=\"h-4 w-4 text-red-600\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\"/></svg>';
            const color = c.status === 'pass' ? 'text-green-700 bg-green-50' : c.status === 'warning' ? 'text-yellow-700 bg-yellow-50' : 'text-red-700 bg-red-50';
            return '<div class="flex items-center gap-3 p-2 rounded ' + color + '">' + icon + '<div class="flex-1"><p class="text-sm font-medium">' + c.label + '</p><p class="text-xs opacity-80">' + c.message + '</p></div></div>';
        }).join('');
    } catch(e) {
        document.getElementById('seoChecks').innerHTML = '<p class="text-sm text-red-500">SEO analysis failed to load</p>';
    }
}
document.addEventListener('DOMContentLoaded', fetchSeoAnalysis);
</script>
@endpush

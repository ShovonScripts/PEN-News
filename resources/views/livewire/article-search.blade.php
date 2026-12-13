<div>
    {{-- Search Form --}}
    <div class="bg-white dark:bg-[#1e1e1e] border border-[#e0e0e0] dark:border-[#333] mb-6">
        <form wire:submit.prevent class="block">
            <div class="flex border-b border-[#e0e0e0] dark:border-[#333] relative">
                <input type="text" wire:model.live.debounce.350ms="q" aria-label="অনুসন্ধান"
                    placeholder="কীওয়ার্ড লিখুন..."
                    class="flex-1 border-0 px-4 py-3.5 text-base focus:outline-none focus:ring-0 bg-transparent dark:text-[#e0e0e0] placeholder-[#999] dark:placeholder-[#666]">
                @if($q !== '')
                <button type="button" wire:click="clearFilter('q')" aria-label="অনুসন্ধান মুছুন"
                    class="px-3 text-[#999] hover:text-[#E02020] transition text-lg">&times;</button>
                @endif
                <div wire:loading.flex class="items-center px-3 text-xs text-[#999]">
                    <span class="spinner"></span>
                </div>
                <button type="submit"
                    class="bg-[#0d0d0d] dark:bg-[#333] text-white px-6 font-medium hover:bg-black/80 dark:hover:bg-[#444] transition flex items-center gap-2 text-sm">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    অনুসন্ধান
                </button>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-0 divide-x divide-[#e0e0e0] dark:divide-[#333]">
                <select wire:model.live="category" aria-label="বিভাগ"
                    class="border-0 px-3 py-2.5 text-sm focus:outline-none focus:ring-0 bg-transparent dark:text-[#e0e0e0] dark:[color-scheme:dark]">
                    <option value="">সব বিভাগ</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name_bn }}</option>
                    @endforeach
                </select>
                <select wire:model.live="district" aria-label="জেলা"
                    class="border-0 px-3 py-2.5 text-sm focus:outline-none focus:ring-0 bg-transparent dark:text-[#e0e0e0] dark:[color-scheme:dark]">
                    <option value="">সব জেলা</option>
                    @foreach($districts as $d)
                    <option value="{{ $d->id }}">{{ $d->name_bn }}</option>
                    @endforeach
                </select>
                <input type="date" wire:model.live="from" aria-label="থেকে তারিখ"
                    class="border-0 px-3 py-2.5 text-sm focus:outline-none focus:ring-0 bg-transparent dark:text-[#e0e0e0] dark:[color-scheme:dark]">
                <input type="date" wire:model.live="to" aria-label="পর্যন্ত তারিখ"
                    class="border-0 px-3 py-2.5 text-sm focus:outline-none focus:ring-0 bg-transparent dark:text-[#e0e0e0] dark:[color-scheme:dark]">
            </div>
        </form>
    </div>

    {{-- Removable filter chips --}}
    @if($category !== '' || $district !== '' || $from !== '' || $to !== '')
    <div class="flex flex-wrap items-center gap-2 mb-6">
        @if($category !== '')
        @php $catName = $categories->firstWhere('id', (int) $category)?->name_bn ?? $category; @endphp
        <button type="button" wire:click="clearFilter('category')" class="inline-flex items-center gap-1 text-xs bg-[#f5f5f5] dark:bg-[#2a2a2a] px-2.5 py-1 rounded hover:bg-[#e8e8e8] dark:hover:bg-[#333] transition">
            {{ $catName }} <span class="text-[#E02020] font-bold">&times;</span>
        </button>
        @endif
        @if($district !== '')
        @php $districtName = $districts->firstWhere('id', (int) $district)?->name_bn ?? $district; @endphp
        <button type="button" wire:click="clearFilter('district')" class="inline-flex items-center gap-1 text-xs bg-[#f5f5f5] dark:bg-[#2a2a2a] px-2.5 py-1 rounded hover:bg-[#e8e8e8] dark:hover:bg-[#333] transition">
            {{ $districtName }} <span class="text-[#E02020] font-bold">&times;</span>
        </button>
        @endif
        @if($from !== '')
        <button type="button" wire:click="clearFilter('from')" class="inline-flex items-center gap-1 text-xs bg-[#f5f5f5] dark:bg-[#2a2a2a] px-2.5 py-1 rounded hover:bg-[#e8e8e8] dark:hover:bg-[#333] transition">
            থেকে: {{ $from }} <span class="text-[#E02020] font-bold">&times;</span>
        </button>
        @endif
        @if($to !== '')
        <button type="button" wire:click="clearFilter('to')" class="inline-flex items-center gap-1 text-xs bg-[#f5f5f5] dark:bg-[#2a2a2a] px-2.5 py-1 rounded hover:bg-[#e8e8e8] dark:hover:bg-[#333] transition">
            পর্যন্ত: {{ $to }} <span class="text-[#E02020] font-bold">&times;</span>
        </button>
        @endif
    </div>
    @endif

    @if($hasSearch)
        @if($articles->isEmpty())
            <div class="text-center py-16 bg-white dark:bg-[#1e1e1e] border border-[#e0e0e0] dark:border-[#333]">
                <svg class="h-12 w-12 text-[#ccc] dark:text-[#444] mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <p class="text-[#999] dark:text-[#9a9a9a]">আপনার অনুসন্ধানের সাথে মিলে এমন কোনো ফলাফল পাওয়া যায়নি।</p>
                <p class="text-xs text-[#bbb] dark:text-[#555] mt-1">অনুগ্রহ করে ভিন্ন কীওয়ার্ড দিয়ে অনুসন্ধান করুন।</p>
                <button type="button" wire:click="resetFilters" class="inline-block mt-4 text-sm font-bold text-[#E02020] hover:underline">ফিল্টার মুছুন</button>
            </div>
        @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6" wire:loading.class="opacity-60 transition-opacity">
            <div class="lg:col-span-8">
                <p class="text-sm text-[#666] dark:text-[#999] mb-4">{{ $articles->total() }}টি ফলাফল পাওয়া গেছে</p>
                <div class="space-y-3">
                    @foreach($articles as $article)
                    <a wire:navigate href="{{ route('article.show', $article->slug) }}" class="group block bg-white dark:bg-[#1e1e1e] border border-[#e0e0e0] dark:border-[#333] shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                        <div class="flex gap-3 p-3">
                            @if($article->has_video || $article->featured_image)
                            <div class="w-[100px] shrink-0 aspect-[4/3] bg-[#0d0d0d] dark:bg-[#1a1a1a] overflow-hidden relative">
                                @if($article->has_video)
                                @include('partials.youtube-embed', ['videoUrl' => $article->video_url, 'mode' => 'thumb'])
                                @else
                                <img loading="lazy" src="{{ $article->featured_image_url }}" alt="" class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                                @endif
                            </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                @if($article->category)
                                <span class="text-[9px] font-bold uppercase tracking-widest text-[#E02020]">{{ $article->category->name_bn }}</span>
                                @endif
                                <h2 class="font-serif text-base font-bold leading-snug mt-0.5 group-hover:text-[#E02020] transition-colors line-clamp-2">{{ $article->title_bn }}</h2>
                                <p class="text-xs text-[#666] dark:text-[#999] mt-1 line-clamp-2">{{ Str::limit($article->excerpt_bn ?? strip_tags($article->body_bn), 120) }}</p>
                                <div class="flex items-center gap-2 text-xs text-[#999] dark:text-[#9a9a9a] mt-1.5">
                                    <span>{{ bn_age($article->published_at) }}</span>
                                    @if($article->staffs->isNotEmpty())
                                    <span>•</span>
                                    <span>{{ $article->staffs->first()->name_bn }}</span>
                                    @elseif($article->author)
                                    <span>•</span>
                                    <span>{{ $article->author->name }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
                <div class="mt-8">{{ $articles->links() }}</div>
            </div>
            <aside class="lg:col-span-4 space-y-6">
                @include('partials.ads.sidebar')
            </aside>
        </div>
        @endif
    @else
        <div class="text-center py-16 bg-white dark:bg-[#1e1e1e] border border-[#e0e0e0] dark:border-[#333]">
            <svg class="h-12 w-12 text-[#ccc] dark:text-[#444] mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <p class="text-[#999] dark:text-[#9a9a9a]">সংবাদ খুঁজতে উপরের বক্সে লিখুন অথবা বিভাগ নির্বাচন করুন।</p>
        </div>
    @endif
</div>

@extends('layouts.app')

@section('title', ($article->meta_title ?? $article->title_bn) . ' - ' . config('app.name'))
@section('meta_description', $article->meta_description ?? strip_tags(Str::limit($article->excerpt_bn ?? $article->body_bn, 160)))
@section('canonical', $article->canonical_url ?: url()->current())
@section('og_type', 'article')

@php
    $comments = $article->comments()
        ->whereNull('parent_id')
        ->where('status', 'approved')
        ->with(['user', 'replies' => fn ($q) => $q->where('status', 'approved')->with('user')])
        ->latest()
        ->get();
    $shareUrl = url()->current();
    $shareTitle = $article->title_bn;
    $ogImage = $article->og_image ? (str_starts_with($article->og_image, 'http') ? $article->og_image : Storage::disk('public')->url($article->og_image)) : ($article->featured_image_url ?? asset('favicon.ico'));
@endphp

@section('og_image', $ogImage)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="lg:grid lg:grid-cols-12 lg:gap-8">
        {{-- Sticky Share Sidebar --}}
        <aside class="hidden lg:block lg:col-span-1">
            <div class="sticky top-28 flex flex-col items-center gap-3 glass p-2 rounded-full border border-[#e0e0e0] dark:border-[#333] shadow-sm pb-4">
                <span class="text-[9px] font-bold uppercase tracking-widest text-[#999] dark:text-[#9a9a9a] [writing-mode:vertical-lr] mb-2">শেয়ার</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" class="w-9 h-9 bg-[#0d0d0d] dark:bg-[#333] text-white hover:bg-[#E02020] dark:hover:bg-[#E02020] flex items-center justify-center transition-colors rounded-full" title="ফেসবুকে শেয়ার" aria-label="ফেসবুকে শেয়ার করুন">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.77 7.46H14.5v-1.9c0-.9.6-1.1 1-1.1h3V.5h-4.33C10.24.5 9.35 3.24 9.35 5.47v1.99H7v3.52h2.35V23h5.15V11.01h3.49l.78-3.55z"/></svg>
                </a>
                <a href="https://twitter.com/intent/tweet?text={{ urlencode($shareTitle) }}&url={{ urlencode($shareUrl) }}" target="_blank" class="w-9 h-9 bg-[#0d0d0d] dark:bg-[#333] text-white hover:bg-[#E02020] dark:hover:bg-[#E02020] flex items-center justify-center transition-colors rounded-full" title="টুইটারে শেয়ার" aria-label="টুইটারে শেয়ার করুন">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.44 4.83c-.8.37-1.5.38-2.22.02.93-.56.98-.96 1.32-2.02-.88.52-1.86.9-2.9 1.1-.82-.88-2-1.43-3.3-1.43-2.5 0-4.55 2.04-4.55 4.54 0 .36.03.7.1 1.04-3.77-.2-7.12-2-9.36-4.75-.4.67-.6 1.45-.6 2.3 0 1.56.8 2.95 2 3.77-.74-.03-1.44-.23-2.05-.57v.06c0 2.2 1.56 4.03 3.64 4.44-.38.1-.77.16-1.18.16-.3 0-.58-.03-.86-.08.58 1.8 2.26 3.12 4.25 3.16C5.78 18.1 3.37 18.74 1 18.47c2 1.3 4.4 2.04 6.97 2.04 8.35 0 12.92-6.92 12.92-12.93 0-.2 0-.4-.02-.6.9-.63 1.96-1.22 2.56-2.14z"/></svg>
                </a>
                <a href="https://wa.me/?text={{ urlencode($shareUrl) }}" target="_blank" class="w-9 h-9 bg-[#0d0d0d] dark:bg-[#333] text-white hover:bg-[#E02020] dark:hover:bg-[#E02020] flex items-center justify-center transition-colors rounded-full" title="হোয়াটসঅ্যাপে শেয়ার" aria-label="হোয়াটসঅ্যাপে শেয়ার করুন">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.1 3.9C17.9 1.7 15 .5 12 .5 5.8.5.7 5.6.7 11.9c0 2 .5 3.9 1.5 5.6L.6 23.4l6-1.6c1.6.9 3.5 1.3 5.4 1.3 6.3 0 11.4-5.1 11.4-11.4-.1-2.8-1.2-5.7-3.3-7.8zM12 21.4c-1.7 0-3.3-.5-4.8-1.3l-.4-.2-3.5 1 .9-3.4-.2-.4c-.8-1.3-1.3-2.9-1.3-4.5 0-5.2 4.2-9.4 9.4-9.4 2.5 0 4.9 1 6.7 2.8 1.8 1.8 2.8 4.2 2.8 6.7-.1 5.2-4.3 9.4-9.5 9.4zm5.1-7.1c-.3-.1-1.7-.9-1.9-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.1-.2.2-.3.2-.6.1s-1.2-.5-2.3-1.4c-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6s.3-.3.4-.5c.2-.1.3-.3.4-.5.1-.2 0-.4 0-.5-.1-.1-.7-1.7-1-2.3-.3-.6-.6-.5-.8-.6-.2-.1-.4-.1-.6-.1s-.5.1-.8.4c-.3.3-1 1-1 2.4s1 2.8 1.1 2.9c.1.2 2 3.1 4.9 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.6-.1 1.7-.7 1.9-1.3.2-.7.2-1.2.2-1.3-.1-.3-.3-.4-.6-.5z"/></svg>
                </a>
                <button onclick="(function(b){navigator.clipboard.writeText(window.location.href).then(function(){showToast('লিংক কপি হয়েছে!')}).catch(function(){showToast('কপি করা যায়নি')})})(this)" class="w-9 h-9 bg-[#0d0d0d] dark:bg-[#333] text-white hover:bg-[#E02020] dark:hover:bg-[#E02020] flex items-center justify-center transition-colors rounded-full" title="লিংক কপি" aria-label="লিংক কপি করুন">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                </button>
                <button type="button" onclick="window.print()" class="w-9 h-9 bg-[#0d0d0d] dark:bg-[#333] text-white hover:bg-[#E02020] dark:hover:bg-[#E02020] flex items-center justify-center transition-colors rounded-full" title="প্রিন্ট" aria-label="প্রিন্ট করুন">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4"/></svg>
                </button>
            </div>
        </aside>

        {{-- Article Main --}}
        <article class="lg:col-span-8 xl:col-span-7">
            {{-- Breadcrumb --}}
            <nav class="text-xs text-[#999] dark:text-[#9a9a9a] mb-4 flex items-center gap-2" aria-label="Breadcrumb">
                <a href="/" class="hover:text-[#0d0d0d] dark:hover:text-white transition">হোম</a>
                <span>/</span>
                @if($article->category)
                <a href="{{ route('article.category', $article->category->slug) }}" class="hover:text-[#0d0d0d] dark:hover:text-white transition">{{ $article->category->name_bn }}</a>
                @endif
            </nav>

            {{-- Category --}}
            @if($article->category)
            <span class="text-[9px] font-bold uppercase tracking-widest text-[#E02020]">{{ $article->category->name_bn }}</span>
            @endif

            {{-- Headline --}}
            <h1 class="font-serif text-3xl lg:text-4xl font-bold leading-tight mt-2 mb-3">{{ $article->title_bn }}</h1>

            {{-- Excerpt --}}
            @if($article->excerpt_bn)
            <p class="text-lg text-[#666] dark:text-[#999] leading-relaxed mb-4">{{ $article->excerpt_bn }}</p>
            @endif

            {{-- Byline & Meta --}}
            <div class="flex flex-wrap items-center gap-3 text-sm text-[#999] dark:text-[#9a9a9a] mb-6 pb-5 border-b border-[#e0e0e0] dark:border-[#333]">
                @if($article->staffs->isNotEmpty())
                <span class="font-semibold text-[#1a1a1a] dark:text-white">
                    @foreach($article->staffs as $i => $s)@if($i>0), @endif<a href="{{ route('staff.articles', $s) }}" class="hover:text-[#E02020] transition">{{ $s->name_bn }}</a>@endforeach
                </span>
                @if($article->staffs->first()->designation_bn)
                <span class="text-xs">{{ $article->staffs->first()->designation_bn }}</span>
                @endif
                <span aria-hidden="true">•</span>
                @elseif($article->author)
                <span class="font-semibold text-[#1a1a1a] dark:text-white">{{ $article->author->name }}</span>
                <span aria-hidden="true">•</span>
                @endif
                <time datetime="{{ $article->published_at?->toIso8601String() }}">{{ bn_date_long($article->published_at) }}</time>
                @if($article->reading_time_minutes)
                <span aria-hidden="true">•</span>
                <span>{{ $article->reading_time_minutes }} মিনিট পড়া</span>
                @endif
                <button type="button" id="focusModeToggle" class="ml-auto text-xs font-bold uppercase tracking-widest text-[#E02020] hover:text-[#0d0d0d] dark:hover:text-white transition flex items-center gap-1 no-print">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    ফোকাস মোড
                </button>
            </div>

            {{-- Featured Image / Video --}}
            @if($article->has_video)
            <figure class="mb-6">
                <div class="relative w-full aspect-[16/9] bg-[#0d0d0d] dark:bg-[#1a1a1a] overflow-hidden">
                    <iframe src="{{ $article->youTubeEmbed }}"
                        title="{{ $article->title_bn }}"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen
                        class="absolute inset-0 w-full h-full"></iframe>
                </div>
                @if($article->featured_image_caption)
                <figcaption class="text-xs text-[#999] dark:text-[#9a9a9a] mt-2">{{ $article->featured_image_caption }}</figcaption>
                @endif
            </figure>
            @elseif($article->featured_image)
            <figure class="mb-6">
                <div class="aspect-[16/9] bg-[#0d0d0d] dark:bg-[#1a1a1a] overflow-hidden">
                    <img src="{{ $article->featured_image_url }}" alt="{{ $article->title_bn }}" class="w-full h-full object-cover">
                </div>
                @if($article->featured_image_caption)
                <figcaption class="text-xs text-[#999] dark:text-[#9a9a9a] mt-2">{{ $article->featured_image_caption }}
                    @if($article->photo_credit)
                    <span class="italic">ছবি: {{ $article->photo_credit }}</span>
                    @endif
                </figcaption>
                @endif
            </figure>
            @endif

            @include('partials.ads.article-top')

            {{-- Body --}}
            <div class="article-body">
                {!! $article->body_bn !!}
            </div>

            @include('partials.ads.article-bottom')

            {{-- Tags --}}
            @if($article->tags->isNotEmpty())
            <div class="flex flex-wrap gap-2 mt-8 pt-5 border-t border-[#e0e0e0] dark:border-[#333]">
                @foreach($article->tags as $tag)
                <a href="{{ route('search.index', ['q' => $tag->tag]) }}" class="text-xs bg-[#f5f5f5] dark:bg-[#2a2a2a] text-[#666] dark:text-[#aaa] hover:bg-[#E02020] hover:text-white dark:hover:bg-[#E02020] dark:hover:text-white px-3 py-1.5 leading-none transition inline-block">#{{ $tag->tag }}</a>
                @endforeach
            </div>
            @endif

            {{-- Mobile Share --}}
            <div class="flex items-center gap-2 mt-8 pt-5 border-t border-[#e0e0e0] dark:border-[#333] lg:hidden no-print">
                <span class="text-[9px] font-bold uppercase tracking-widest text-[#999] dark:text-[#9a9a9a] mr-1">শেয়ার</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" class="bg-[#0d0d0d] dark:bg-[#333] text-white px-3 py-2 text-xs font-medium hover:opacity-80 transition">ফেসবুক</a>
                <a href="https://wa.me/?text={{ $shareUrl }}" target="_blank" class="bg-[#0d0d0d] dark:bg-[#333] text-white px-3 py-2 text-xs font-medium hover:opacity-80 transition">হোয়াটসঅ্যাপ</a>
                <button onclick="(function(b){navigator.clipboard.writeText(window.location.href).then(function(){showToast('লিংক কপি হয়েছে!')}).catch(function(){showToast('কপি করা যায়নি')})})(this)" class="bg-[#0d0d0d] dark:bg-[#333] text-white px-3 py-2 text-xs font-medium hover:opacity-80 transition">লিংক কপি</button>
                <button onclick="window.print()" class="text-xs text-[#666] dark:text-[#999] hover:text-[#0d0d0d] dark:hover:text-white transition ml-auto">প্রিন্ট</button>
            </div>
        </article>

        {{-- Right Sidebar (Table of Contents) --}}
        <aside class="hidden xl:block xl:col-span-1">
            <div id="toc-container" class="sticky top-28 hidden no-print transition-opacity duration-300">
                <p class="text-[10px] font-bold uppercase tracking-widest text-[#999] dark:text-[#9a9a9a] mb-3 border-b border-[#e0e0e0] dark:border-[#333] pb-2">সূচিপত্র</p>
                <ul id="toc-list" class="space-y-2.5 text-sm text-[#666] dark:text-[#aaa]"></ul>
            </div>
        </aside>
    </div>
</div>

{{-- Comments Section --}}
<section class="max-w-7xl mx-auto px-4 mt-12 no-print" id="comments">
    <div class="lg:grid lg:grid-cols-12 lg:gap-8">
        <div class="lg:col-span-8 xl:col-span-7 lg:col-start-2">
            <div class="section-rule">
                <h2 class="section-label">মন্তব্য</h2>

                @auth
                <form method="POST" action="{{ route('comments.store') }}" class="mb-8" id="comment-form">
                    @csrf
                    <input type="hidden" name="article_id" value="{{ $article->id }}">
                    <input type="hidden" name="parent_id" value="" id="comment-parent-id">
                    <div id="reply-to-bar" class="hidden items-center justify-between gap-2 mb-2 bg-[#f5f5f5] dark:bg-[#1e1e1e] border border-[#e0e0e0] dark:border-[#333] px-3 py-2 text-xs text-[#666] dark:text-[#aaa]">
                        <span>উত্তর দিচ্ছেন: <strong class="text-[#0d0d0d] dark:text-white font-semibold" id="reply-to-name"></strong></span>
                        <button type="button" id="reply-cancel" class="text-[#E02020] hover:underline font-semibold cursor-pointer">× বাতিল</button>
                    </div>
                    <textarea name="body" rows="3" required placeholder="আপনার মন্তব্য লিখুন..."
                        class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#2a2a2a] dark:text-[#e0e0e0] px-4 py-3 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-[#888]"></textarea>
                    <button type="submit" class="mt-3 bg-[#0d0d0d] dark:bg-[#333] text-white px-6 py-2.5 text-sm font-medium hover:bg-black/80 dark:hover:bg-[#444] transition">
                        মন্তব্য করুন
                    </button>
                </form>
                @else
                <div class="bg-[#f5f5f5] dark:bg-[#1e1e1e] border border-[#e0e0e0] dark:border-[#333] p-5 text-center mb-8">
                    <p class="text-sm text-[#666] dark:text-[#999]">মন্তব্য করতে <a href="{{ route('login') }}" class="text-[#E02020] hover:underline font-medium">লগইন</a> করুন।</p>
                </div>
                @endauth

                <div class="space-y-0">
                    @forelse($comments as $comment)
                    <div class="py-5 {{ !$loop->last ? 'border-b border-[#e0e0e0] dark:border-[#333]' : '' }}">
                        <div class="flex items-center gap-3 mb-1.5">
                            <div class="w-8 h-8 bg-[#0d0d0d] dark:bg-[#333] text-white text-xs font-bold flex items-center justify-center rounded-full shrink-0">
                                {{ strtoupper(substr($comment->user?->name ?? '?', 0, 1)) }}
                            </div>
                            <div>
                                <span class="text-sm font-semibold">{{ $comment->user?->name }}</span>
                                <span class="text-xs text-[#999] dark:text-[#9a9a9a] ml-2">{{ bn_age($comment->created_at) }}</span>
                            </div>
                        </div>
                        <p class="text-sm leading-relaxed text-[#333] dark:text-[#ccc] pl-11">{{ $comment->body }}</p>
                        @auth
                        <div class="pl-11 mt-2">
                            <button type="button" class="comment-reply-btn text-xs font-medium text-[#E02020] hover:underline"
                                data-comment-id="{{ $comment->id }}"
                                data-author-name="{{ $comment->user?->name ?? 'ব্যক্তি' }}">উত্তর দিন</button>
                        </div>
                        @endauth
                        @if($comment->replies->isNotEmpty())
                        <div class="mt-4 ml-6 md:ml-10 border-l-2 border-[#e0e0e0] dark:border-[#333] pl-4 space-y-4">
                            @foreach($comment->replies as $reply)
                            <div>
                                <div class="flex items-center gap-3 mb-1.5">
                                    <div class="w-7 h-7 bg-[#0d0d0d] dark:bg-[#333] text-white text-[10px] font-bold flex items-center justify-center rounded-full shrink-0">
                                        {{ strtoupper(substr($reply->user?->name ?? '?', 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="text-sm font-semibold">{{ $reply->user?->name }}</span>
                                        <span class="text-xs text-[#999] dark:text-[#9a9a9a] ml-2">{{ bn_age($reply->created_at) }}</span>
                                    </div>
                                </div>
                                <p class="text-sm leading-relaxed text-[#333] dark:text-[#ccc] pl-10">{{ $reply->body }}</p>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="py-12 text-center flex flex-col items-center justify-center">
                        <svg class="h-16 w-16 text-[#e0e0e0] dark:text-[#333] mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <p class="text-[15px] font-semibold text-[#666] dark:text-[#aaa]">এখনো কোনো মন্তব্য নেই</p>
                        <p class="text-xs text-[#999] dark:text-[#9a9a9a] mt-1">প্রথম মন্তব্য করে আলোচনা শুরু করুন!</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Related Articles --}}
@if($related->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 mt-12 mb-8 section-rule no-print">
    <h2 class="section-label">সংশ্লিষ্ট সংবাদ</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($related as $story)
        <a href="{{ route('article.show', $story->slug) }}" class="group">
            <div class="aspect-[16/9] bg-[#0d0d0d] dark:bg-[#1a1a1a] overflow-hidden relative mb-3">
                @if($story->has_video)
                @include('partials.youtube-embed', ['videoUrl' => $story->video_url, 'mode' => 'thumb'])
                @elseif($story->featured_image)
                <img src="{{ $story->featured_image_url }}" alt="" loading="lazy" class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                @endif
            </div>
            <h3 class="font-serif text-lg font-bold leading-snug group-hover:text-[#E02020] transition-colors">
                {{ $story->title_bn }}
            </h3>
            <p class="text-xs text-[#999] dark:text-[#9a9a9a] mt-1">{{ bn_age($story->published_at) }}</p>
        </a>
        @endforeach
    </div>
</section>
@endif

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "NewsArticle",
  "headline": @json($article->title_bn),
  "description": @json($article->meta_description ?? strip_tags(Str::limit($article->excerpt_bn ?? $article->body_bn, 160))),
  "image": [
    "{{ $ogImage }}"
  ],
  "datePublished": "{{ $article->published_at?->toIso8601String() }}",
  "dateModified": "{{ $article->updated_at?->toIso8601String() }}",
  "author": [{
      "@@type": "Person",
      "name": @json($article->staffs->isNotEmpty() ? $article->staffs->first()->name_bn : ($article->author?->name ?? 'PEN News'))
  }],
  "publisher": {
      "@@type": "Organization",
      "name": @json(config('app.name')),
      "logo": {
          "@@type": "ImageObject",
          "url": "{{ asset('favicon.ico') }}"
      }
  },
  "mainEntityOfPage": {
      "@@type": "WebPage",
      "@@id": "{{ url()->current() }}"
  },
  "inLanguage": "bn",
  "articleBody": @json(strip_tags($article->body_bn))
}
</script>

@if($article->category)
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@@type": "ListItem",
      "position": 1,
      "name": "হোম",
      "item": "{{ url('/') }}"
    },
    {
      "@@type": "ListItem",
      "position": 2,
      "name": @json($article->category->name_bn),
      "item": "{{ route('article.category', $article->category->slug) }}"
    },
    {
      "@@type": "ListItem",
      "position": 3,
      "name": @json($article->title_bn)
    }
  ]
}
</script>
@endif

<div id="reading-progress"></div>
<div id="lightbox" class="lightbox-overlay">
    <img id="lightbox-img" class="lightbox-img" src="" alt="Zoomed image">
</div>

<script>
    // Reading Progress
    window.addEventListener('scroll', function() {
        var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        var scrolled = (winScroll / height) * 100;
        var progressBar = document.getElementById('reading-progress');
        if (progressBar) {
            progressBar.style.width = scrolled + '%';
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Dynamic Table of Contents
        const articleBody = document.querySelector('.article-body');
        const tocContainer = document.getElementById('toc-container');
        const tocList = document.getElementById('toc-list');
        
        if (articleBody && tocContainer && tocList) {
            const headings = articleBody.querySelectorAll('h2, h3');
            if (headings.length > 0) {
                tocContainer.classList.remove('hidden');
                headings.forEach((heading, index) => {
                    const id = 'heading-' + index;
                    heading.id = id;
                    const li = document.createElement('li');
                    li.className = heading.tagName === 'H3' ? 'ml-4 text-xs' : 'font-semibold text-[#1a1a1a] dark:text-white';
                    const a = document.createElement('a');
                    a.href = '#' + id;
                    a.className = 'hover:text-[#E02020] transition-colors';
                    a.innerText = heading.innerText;
                    li.appendChild(a);
                    tocList.appendChild(li);
                });
            }
        }

        // Focus Mode Toggle
        const focusToggle = document.getElementById('focusModeToggle');
        if (focusToggle) {
            focusToggle.addEventListener('click', function() {
                document.body.classList.toggle('focus-mode');
                if (document.body.classList.contains('focus-mode')) {
                    focusToggle.innerHTML = '<svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg> ফোকাস বন্ধ';
                } else {
                    focusToggle.innerHTML = '<svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg> ফোকাস মোড';
                }
            });
        }

        // Comment Reply (single-form: sets parent_id, scrolls to form, shows reply-to bar)
        const commentForm = document.getElementById('comment-form');
        const parentIdInput = document.getElementById('comment-parent-id');
        const replyToBar = document.getElementById('reply-to-bar');
        const replyToName = document.getElementById('reply-to-name');
        const replyCancel = document.getElementById('reply-cancel');

        function clearReplyState() {
            if (!parentIdInput) return;
            parentIdInput.value = '';
            if (replyToBar) replyToBar.classList.add('hidden');
            if (replyToBar) replyToBar.classList.remove('flex');
            if (replyToName) replyToName.textContent = '';
        }

        document.querySelectorAll('.comment-reply-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!parentIdInput) return;
                parentIdInput.value = this.dataset.commentId;
                if (replyToName) replyToName.textContent = this.dataset.authorName;
                if (replyToBar) {
                    replyToBar.classList.remove('hidden');
                    replyToBar.classList.add('flex');
                }
                if (commentForm) {
                    commentForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    const ta = commentForm.querySelector('textarea[name="body"]');
                    if (ta) setTimeout(function () { ta.focus(); }, 300);
                }
            });
        });

        if (replyCancel) replyCancel.addEventListener('click', clearReplyState);
        if (commentForm) commentForm.addEventListener('reset', clearReplyState);

        // Image Lightbox
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        if (articleBody && lightbox && lightboxImg) {
            const images = articleBody.querySelectorAll('img');
            images.forEach(img => {
                img.addEventListener('click', function() {
                    lightboxImg.src = this.src;
                    lightbox.classList.add('active');
                    document.body.classList.add('lightbox-active');
                });
            });

            lightbox.addEventListener('click', function() {
                lightbox.classList.remove('active');
                document.body.classList.remove('lightbox-active');
            });
        }
    });
</script>
@endsection

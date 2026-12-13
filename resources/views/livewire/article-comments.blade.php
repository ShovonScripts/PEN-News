<div class="section-rule">
    <h2 class="section-label">মন্তব্য ({{ $comments->count() }})</h2>

    @if($notice !== '')
    <div class="mb-5 bg-green-50 dark:bg-green-950/20 border-l-4 border-green-600 p-3.5 text-sm text-green-800 dark:text-green-400 flex items-center justify-between gap-2">
        <span>{{ $notice }}</span>
        <button type="button" wire:click="$set('notice', '')" class="text-xs font-bold hover:opacity-75">&times;</button>
    </div>
    @endif

    @auth
    <form wire:submit="submitComment" class="mb-8" id="comment-form">
        @if($parentId !== null)
        <div class="flex items-center justify-between gap-2 mb-2 bg-[#f5f5f5] dark:bg-[#1e1e1e] border border-[#e0e0e0] dark:border-[#333] px-3 py-2 text-xs text-[#666] dark:text-[#aaa]">
            <span>উত্তর দিচ্ছেন: <strong class="text-[#0d0d0d] dark:text-white font-semibold">{{ $replyToName }}</strong></span>
            <button type="button" wire:click="cancelReply" class="text-[#E02020] hover:underline font-semibold cursor-pointer">× বাতিল</button>
        </div>
        @endif

        <textarea wire:model="body" rows="3" required placeholder="আপনার মন্তব্য লিখুন..."
            class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#2a2a2a] dark:text-[#e0e0e0] px-4 py-3 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-[#888]"></textarea>
        @error('body')
        <p class="text-xs text-[#E02020] mt-1">{{ $message }}</p>
        @enderror

        <button type="submit" wire:loading.attr="disabled"
            class="mt-3 bg-[#0d0d0d] dark:bg-[#333] text-white px-6 py-2.5 text-sm font-medium hover:bg-black/80 dark:hover:bg-[#444] transition inline-flex items-center gap-2 disabled:opacity-60">
            <span wire:loading.remove wire:target="submitComment">মন্তব্য করুন</span>
            <span wire:loading wire:target="submitComment">পাঠানো হচ্ছে...</span>
        </button>
    </form>
    @else
    <div class="bg-[#f5f5f5] dark:bg-[#1e1e1e] border border-[#e0e0e0] dark:border-[#333] p-5 text-center mb-8">
        <p class="text-sm text-[#666] dark:text-[#999]">মন্তব্য করতে <a wire:navigate href="{{ route('login') }}" class="text-[#E02020] hover:underline font-medium">লগইন</a> করুন।</p>
    </div>
    @endauth

    <div class="space-y-0">
        @forelse($comments as $comment)
        <div wire:key="comment-{{ $comment->id }}" class="py-5 {{ !$loop->last ? 'border-b border-[#e0e0e0] dark:border-[#333]' : '' }}">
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
                <button type="button"
                    wire:click="replyTo({{ $comment->id }}, @js($comment->user?->name ?? 'ব্যক্তি'))"
                    onclick="document.getElementById('comment-form')?.scrollIntoView({behavior:'smooth',block:'center'})"
                    class="text-xs font-medium text-[#E02020] hover:underline cursor-pointer">উত্তর দিন</button>
            </div>
            @endauth
            @if($comment->replies->isNotEmpty())
            <div class="mt-4 ml-6 md:ml-10 border-l-2 border-[#e0e0e0] dark:border-[#333] pl-4 space-y-4">
                @foreach($comment->replies as $reply)
                <div wire:key="reply-{{ $reply->id }}">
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

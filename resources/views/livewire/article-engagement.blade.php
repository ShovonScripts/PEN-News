<div class="flex items-center gap-3 my-6 pt-5 border-t border-[#e0e0e0] dark:border-[#333] no-print">
    <button type="button" wire:click="toggleLike" wire:loading.attr="disabled"
        aria-pressed="{{ $liked ? 'true' : 'false' }}"
        class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold border transition rounded-full cursor-pointer
        {{ $liked ? 'bg-[#E02020] text-white border-[#E02020]' : 'bg-white dark:bg-[#1e1e1e] text-[#333] dark:text-[#ccc] border-[#e0e0e0] dark:border-[#333] hover:border-[#E02020] hover:text-[#E02020]' }}">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="{{ $liked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
        <span>পছন্দ</span>
        <span class="px-1.5 py-0.5 text-[11px] rounded-full {{ $liked ? 'bg-white/20 text-white' : 'bg-[#f5f5f5] dark:bg-[#2a2a2a] text-[#666] dark:text-[#aaa]' }}">{{ $likesCount }}</span>
    </button>

    <button type="button" wire:click="toggleSave" wire:loading.attr="disabled"
        aria-pressed="{{ $saved ? 'true' : 'false' }}"
        class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold border transition rounded-full cursor-pointer
        {{ $saved ? 'bg-[#0d0d0d] dark:bg-white text-white dark:text-[#121212] border-[#0d0d0d] dark:border-white' : 'bg-white dark:bg-[#1e1e1e] text-[#333] dark:text-[#ccc] border-[#e0e0e0] dark:border-[#333] hover:border-[#0d0d0d] dark:hover:border-white' }}">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="{{ $saved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
        </svg>
        <span>{{ $saved ? 'সংরক্ষিত' : 'সংরক্ষণ করুন' }}</span>
    </button>
</div>

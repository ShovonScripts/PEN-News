<div class="bg-[#0d0d0d] dark:bg-[#1a1a1a] border border-[#333] p-3">
    <svg class="h-5 w-5 text-white/40 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
    <h3 class="text-sm font-bold text-white mb-1">নিউজলেটার</h3>
    <p class="text-xs text-white/50 mb-2">সাপ্তাহিক ডাইজেস্ট পেতে সাবস্ক্রাইব করুন</p>
    <form wire:submit="subscribe" class="flex gap-1.5">
        <label for="newsletter-email" class="sr-only">নিউজলেটার ইমেইল</label>
        <input type="email" id="newsletter-email" wire:model="email" placeholder="ইমেইল ঠিকানা" required
            class="flex-1 px-2.5 py-1.5 text-sm text-[#1a1a1a] dark:text-white bg-white dark:bg-[#2a2a2a] border-0 focus:outline-none focus:ring-2 focus:ring-[#E02020]">
        <button type="submit" wire:loading.attr="disabled"
            class="bg-[#E02020] text-white px-3 py-1.5 text-sm font-medium hover:bg-red-700 transition shrink-0 disabled:opacity-60">
            <span wire:loading.remove wire:target="subscribe">সাবস্ক্রাইব</span>
            <span wire:loading wire:target="subscribe">...</span>
        </button>
    </form>
    @error('email')
    <p class="text-xs mt-1.5 text-red-400">{{ $message }}</p>
    @enderror
    @if($feedback !== '')
    <p class="text-xs mt-1.5 {{ $isSuccess ? 'text-green-400' : 'text-red-400' }}">{{ $feedback }}</p>
    @endif
</div>

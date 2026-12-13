<div>
    {{-- Filter Tabs & Search --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div class="flex gap-1 text-sm border-b border-[#e0e0e0] dark:border-[#333]">
            <button type="button" wire:click="setStatus('')" class="px-3.5 py-2 font-medium border-b-2 transition cursor-pointer {{ $status === '' ? 'border-[#E02020] text-[#E02020]' : 'border-transparent text-[#999] hover:text-[#666]' }}">
                সব ({{ $counts['all'] }})
            </button>
            <button type="button" wire:click="setStatus('pending')" class="px-3.5 py-2 font-medium border-b-2 transition cursor-pointer {{ $status === 'pending' ? 'border-[#E02020] text-[#E02020]' : 'border-transparent text-[#999] hover:text-[#666]' }}">
                অপেক্ষমান ({{ $counts['pending'] }})
            </button>
            <button type="button" wire:click="setStatus('approved')" class="px-3.5 py-2 font-medium border-b-2 transition cursor-pointer {{ $status === 'approved' ? 'border-[#E02020] text-[#E02020]' : 'border-transparent text-[#999] hover:text-[#666]' }}">
                অনুমোদিত ({{ $counts['approved'] }})
            </button>
            <button type="button" wire:click="setStatus('hidden')" class="px-3.5 py-2 font-medium border-b-2 transition cursor-pointer {{ $status === 'hidden' ? 'border-[#E02020] text-[#E02020]' : 'border-transparent text-[#999] hover:text-[#666]' }}">
                প্রত্যাখ্যাত ({{ $counts['hidden'] }})
            </button>
        </div>

        <div class="relative">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="মন্তব্য, লেখক বা আর্টিকেল খুঁজুন..."
                class="admin-input px-3 py-1.5 text-sm w-64">
        </div>
    </div>

    <div class="admin-card overflow-hidden" wire:loading.class="opacity-70 transition-opacity">
        <table class="w-full text-sm">
            <thead class="admin-table-header">
                <tr>
                    <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">মন্তব্য</th>
                    <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">আর্টিকেল</th>
                    <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">ব্যবহারকারী</th>
                    <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">স্ট্যাটাস</th>
                    <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">তারিখ</th>
                    <th class="text-right p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e0e0e0] dark:divide-[#333]">
                @forelse($comments as $comment)
                <tr wire:key="admin-comment-{{ $comment->id }}" class="admin-hover-row">
                    <td class="p-3 max-w-xs truncate" title="{{ $comment->body }}">{{ Str::limit($comment->body, 60) }}</td>
                    <td class="p-3 text-[#666] text-xs">{{ Str::limit($comment->article?->title_bn, 40) }}</td>
                    <td class="p-3 text-[#666] text-xs">{{ $comment->user?->name }}</td>
                    <td class="p-3">
                        <span class="text-xs px-2 py-0.5
                            @if($comment->status === 'approved') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                            @elseif($comment->status === 'hidden') bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400
                            @else bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 @endif">
                            {{ $comment->status === 'approved' ? 'অনুমোদিত' : ($comment->status === 'hidden' ? 'প্রত্যাখ্যাত' : 'অপেক্ষমান') }}
                        </span>
                    </td>
                    <td class="p-3 text-[#999] text-xs">{{ bn_age($comment->created_at) }}</td>
                    <td class="p-3 text-right whitespace-nowrap">
                        @if($comment->status !== 'approved')
                        <button type="button" wire:click="approve({{ $comment->id }})" wire:loading.attr="disabled"
                            class="text-green-600 hover:text-green-800 text-xs mr-2 cursor-pointer">অনুমোদন</button>
                        @endif
                        @if($comment->status !== 'hidden')
                        <button type="button" wire:click="reject({{ $comment->id }})" wire:loading.attr="disabled"
                            class="text-yellow-600 hover:text-yellow-800 text-xs mr-2 cursor-pointer">প্রত্যাখ্যান</button>
                        @endif
                        <button type="button" wire:click="deleteComment({{ $comment->id }})" wire:confirm="নিশ্চিতভাবে এই মন্তব্যটি ডিলিট করতে চান?" wire:loading.attr="disabled"
                            class="text-red-500 hover:text-red-700 text-xs cursor-pointer">ডিলিট</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-6 text-center text-[#999]">কোনো মন্তব্য নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $comments->links() }}</div>
</div>

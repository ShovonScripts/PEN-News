@extends('layouts.admin')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-2">
        <svg class="h-6 w-6 text-[#999]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        <h1 class="text-2xl font-bold">নিউজলেটার সাবস্ক্রাইবার</h1>
    </div>
    <div class="flex items-center gap-3 text-sm">
        <span class="text-green-600 dark:text-green-400">সক্রিয়: {{ $totalActive }}</span>
        <span class="text-[#999]">|</span>
        <span class="text-red-500 dark:text-red-400">নিষ্ক্রিয়: {{ $totalInactive }}</span>
    </div>
</div>

<form method="GET" class="flex gap-2 mb-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="ইমেইল বা ফোন খুঁজুন..." class="admin-input flex-1">
    <select name="status" class="admin-select w-40">
        <option value="">সব স্ট্যাটাস</option>
        <option value="active" @if(request('status')==='active') selected @endif>সক্রিয়</option>
        <option value="inactive" @if(request('status')==='inactive') selected @endif>নিষ্ক্রিয়</option>
    </select>
    <button type="submit" class="btn-primary">খুঁজুন</button>
</form>

{{-- Bulk Actions --}}
<div class="mb-3 hidden" id="bulkBar">
    <form method="POST" action="{{ route('admin.newsletter.bulk') }}" id="bulkForm" class="flex items-center gap-2 admin-card px-4 py-2.5 text-sm flex-wrap">
        @csrf
        <span class="text-[#666]"><span id="bulkCount">0</span> টি নির্বাচিত</span>
        <span class="text-[#ccc]">|</span>
        <select name="action" class="admin-select px-2 py-1 text-xs">
            <option value="deactivate">নিষ্ক্রিয় করুন</option>
            <option value="delete">মুছে ফেলুন</option>
        </select>
        <div id="bulkIds"></div>
        <button type="submit" class="btn-primary text-xs">প্রয়োগ করুন</button>
    </form>
</div>

<div class="admin-card overflow-hidden">
    <table class="w-full text-sm">
        <thead class="admin-table-header">
            <tr>
                <th class="w-10 p-3">
                    <input type="checkbox" id="selectAll" class="accent-[#E02020]">
                </th>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">ইমেইল</th>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">ফোন</th>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">চ্যানেল</th>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">স্ট্যাটাস</th>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">সাবস্ক্রাইব</th>
                <th class="text-right p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">অ্যাকশন</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#e0e0e0] dark:divide-[#333]">
            @forelse($subscribers as $subscriber)
            <tr class="admin-hover-row">
                <td class="p-3">
                    <input type="checkbox" name="ids[]" value="{{ $subscriber->id }}" class="row-select accent-[#E02020]">
                </td>
                <td class="p-3">{{ $subscriber->email ?: '-' }}</td>
                <td class="p-3 text-[#666] text-xs">{{ $subscriber->phone ?: '-' }}</td>
                <td class="p-3">
                    <span class="text-xs px-2 py-0.5 bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">{{ $subscriber->channel === 'email' ? 'ইমেইল' : 'হোয়াটসঅ্যাপ' }}</span>
                </td>
                <td class="p-3">
                    @if($subscriber->is_active && !$subscriber->unsubscribed_at)
                        <span class="text-xs px-2 py-0.5 bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">সক্রিয়</span>
                    @else
                        <span class="text-xs px-2 py-0.5 bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">নিষ্ক্রিয়</span>
                    @endif
                </td>
                <td class="p-3 text-[#999] text-xs">{{ bn_age($subscriber->created_at) }}</td>
                <td class="p-3 text-right whitespace-nowrap">
                    <form method="POST" action="{{ route('admin.newsletter.toggle-active', $subscriber) }}" class="inline">@csrf
                        <button type="submit" class="text-xs {{ $subscriber->is_active ? 'text-yellow-600 hover:text-yellow-800' : 'text-green-600 hover:text-green-800' }} mr-2">{{ $subscriber->is_active ? 'নিষ্ক্রিয় করুন' : 'সক্রিয় করুন' }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.newsletter.destroy', $subscriber) }}" class="inline" onsubmit="return confirm('নিশ্চিত?')">@csrf @method('DELETE')<button type="submit" class="text-red-500 hover:text-red-700 text-xs">ডিলিট</button></form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="p-6 text-center text-[#999]">কোনো সাবস্ক্রাইবার নেই।</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $subscribers->withQueryString()->links() }}</div>
@endsection

@push('scripts')
<script>
(function () {
    const selectAll = document.getElementById('selectAll');
    const rows = document.querySelectorAll('.row-select');
    const bar = document.getElementById('bulkBar');
    const count = document.getElementById('bulkCount');
    const form = document.getElementById('bulkForm');
    const idsContainer = document.getElementById('bulkIds');

    function updateBulkBar() {
        const checked = document.querySelectorAll('.row-select:checked');
        count.textContent = checked.length;
        bar.classList.toggle('hidden', checked.length === 0);
        if (selectAll) selectAll.checked = checked.length === rows.length && rows.length > 0;
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            rows.forEach(cb => cb.checked = this.checked);
            updateBulkBar();
        });
    }
    rows.forEach(cb => cb.addEventListener('change', updateBulkBar));

    if (form) {
        form.addEventListener('submit', function (e) {
            const checked = document.querySelectorAll('.row-select:checked');
            if (checked.length === 0) {
                e.preventDefault();
                return;
            }
            if (form.querySelector('[name="action"]').value === 'delete' && !confirm(checked.length + ' টি সাবস্ক্রাইবার ডিলিট করবেন?')) {
                e.preventDefault();
                return;
            }
            idsContainer.innerHTML = '';
            checked.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = cb.value;
                idsContainer.appendChild(input);
            });
        });
    }
})();
</script>
@endpush

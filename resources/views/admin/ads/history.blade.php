@extends('layouts.admin')
@section('title', 'বিজ্ঞাপন হিস্টোরি')
@section('content')
<div class="mb-6">
    <a href="{{ route('admin.ads.index') }}" class="text-xs text-[#999] hover:text-[#0d0d0d] transition flex items-center gap-1">
        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        বিজ্ঞাপনে ফিরে যান
    </a>
</div>
<div class="flex items-center gap-2 mb-6">
    <svg class="h-5 w-5 text-[#999]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <h1 class="text-2xl font-bold">বিজ্ঞাপন হিস্টোরি</h1>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('admin.ads.history') }}" class="flex flex-wrap items-end gap-3 mb-5">
    <div>
        <label for="hist-ad" class="block text-xs font-medium text-[#666] mb-1">বিজ্ঞাপন</label>
        <select name="ad" id="hist-ad" class="admin-select">
            <option value="all" @selected(request('ad') === 'all')>সব</option>
            @foreach($ads as $id => $title)
                <option value="{{ $id }}" @selected(request('ad') == $id)>{{ Str::limit($title, 40) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="hist-action" class="block text-xs font-medium text-[#666] mb-1">অ্যাকশন</label>
        <select name="action" id="hist-action" class="admin-select">
            @foreach(['all' => 'সব', 'created' => 'তৈরি', 'updated' => 'আপডেট', 'toggled' => 'স্ট্যাটাস পরিবর্তন', 'deleted' => 'ডিলিট'] as $val => $label)
                <option value="{{ $val }}" @selected(request('action', 'all') === $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn-primary">ফিল্টার</button>
</form>

<div class="admin-card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="admin-table-header">
            <tr>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">সময়</th>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">বিজ্ঞাপন</th>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">অ্যাকশন</th>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">পরিবর্তন</th>
                <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">কারী</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#e0e0e0] dark:divide-[#333]">
            @forelse($entries as $entry)
            <tr class="admin-hover-row align-top">
                <td class="p-3 text-xs text-[#999] whitespace-nowrap">{{ bn_date_time($entry->created_at) }}<br><span class="text-[10px]">{{ bn_age($entry->created_at) }}</span></td>
                <td class="p-3 font-medium">
                    @if($entry->advertisement)
                        <a href="{{ route('admin.ads.edit', $entry->advertisement) }}" class="hover:text-[#E02020] transition">{{ Str::limit($entry->ad_title ?? $entry->advertisement->title, 35) }}</a>
                    @else
                        <span class="text-[#999]">{{ Str::limit($entry->ad_title, 35) }} <span class="text-[10px]">(ডিলিট হয়েছে)</span></span>
                    @endif
                </td>
                <td class="p-3">
                    @php
                        $actionBadge = match ($entry->action) {
                            'created' => 'badge-published',
                            'updated' => 'badge-scheduled',
                            'toggled' => 'badge-draft',
                            default => 'badge-draft text-red-600',
                        };
                        $actionLabel = match ($entry->action) {
                            'created' => 'তৈরি',
                            'updated' => 'আপডেট',
                            'toggled' => 'স্ট্যাটাস',
                            'deleted' => 'ডিলিট',
                            default => $entry->action,
                        };
                    @endphp
                    <span class="{{ $actionBadge }}">{{ $actionLabel }}</span>
                </td>
                <td class="p-3 text-xs text-[#666] dark:text-[#aaa]">
                    @if(empty($entry->changes))
                        <span class="text-[#999]">—</span>
                    @else
                        <ul class="space-y-1">
                            @foreach($entry->changes as $change)
                            <li>
                                <strong>{{ $change['field'] }}:</strong>
                                <span class="text-[#999] line-through decoration-red-400">{{ $change['old'] !== '' ? $change['old'] : 'খালি' }}</span>
                                <span class="mx-1">→</span>
                                <span class="text-green-700 dark:text-green-400">{{ $change['new'] !== '' ? $change['new'] : 'খালি' }}</span>
                            </li>
                            @endforeach
                        </ul>
                    @endif
                </td>
                <td class="p-3 text-xs">{{ $entry->user?->name ?? 'সিস্টেম' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="p-8 text-center text-sm text-[#999]">কোনো হিস্টোরি নেই</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $entries->withQueryString()->links() }}</div>
@endsection

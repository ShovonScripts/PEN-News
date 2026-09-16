@extends('layouts.admin')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-2">
            <svg class="h-6 w-6 text-[#E02020]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            <h1 class="text-2xl font-bold">আর্টিকেল</h1>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="bg-[#E02020] text-white px-5 py-2 text-sm font-medium hover:bg-red-700 transition flex items-center gap-1.5">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            নতুন আর্টিকেল
        </a>
    </div>

    <div class="flex gap-1 mb-4 text-sm flex-wrap">
        <a href="{{ route('admin.articles.index') }}" class="px-3 py-1.5 border border-[#e0e0e0] dark:border-[#444] @if(!request('status')) bg-[#0d0d0d] text-white dark:bg-white dark:text-black @else text-[#666] hover:bg-[#f5f5f5] dark:hover:bg-[#2a2a2a] @endif transition">সব</a>
        <a href="{{ route('admin.articles.index', ['status' => 'published']) }}" class="px-3 py-1.5 border border-[#e0e0e0] dark:border-[#444] @if(request('status') === 'published') bg-[#0d0d0d] text-white dark:bg-white dark:text-black @else text-[#666] hover:bg-[#f5f5f5] dark:hover:bg-[#2a2a2a] @endif transition">প্রকাশিত</a>
        <a href="{{ route('admin.articles.index', ['status' => 'submitted']) }}" class="px-3 py-1.5 border border-yellow-400 dark:border-yellow-600 @if(request('status') === 'submitted') bg-yellow-400 text-black @else text-[#666] hover:bg-[#f5f5f5] dark:hover:bg-[#2a2a2a] @endif transition font-medium">পর্যালোচনায়</a>
        <a href="{{ route('admin.articles.index', ['status' => 'draft']) }}" class="px-3 py-1.5 border border-[#e0e0e0] dark:border-[#444] @if(request('status') === 'draft') bg-[#0d0d0d] text-white dark:bg-white dark:text-black @else text-[#666] hover:bg-[#f5f5f5] dark:hover:bg-[#2a2a2a] @endif transition">খসড়া</a>
        <a href="{{ route('admin.articles.index', ['status' => 'scheduled']) }}" class="px-3 py-1.5 border border-[#e0e0e0] dark:border-[#444] @if(request('status') === 'scheduled') bg-[#0d0d0d] text-white dark:bg-white dark:text-black @else text-[#666] hover:bg-[#f5f5f5] dark:hover:bg-[#2a2a2a] @endif transition">নির্ধারিত</a>
        <a href="{{ route('admin.articles.index', ['status' => 'archived']) }}" class="px-3 py-1.5 border border-[#e0e0e0] dark:border-[#444] @if(request('status') === 'archived') bg-[#0d0d0d] text-white dark:bg-white dark:text-black @else text-[#666] hover:bg-[#f5f5f5] dark:hover:bg-[#2a2a2a] @endif transition">আর্কাইভ</a>
    </div>

    {{-- Bulk Actions --}}
    <div class="mb-3 hidden" id="bulkBar">
        <form method="POST" action="{{ route('admin.articles.bulk') }}" id="bulkForm" class="flex items-center gap-2 admin-card px-4 py-2.5 text-sm flex-wrap">
            @csrf
            <span class="text-[#666]"><span id="bulkCount">0</span> টি নির্বাচিত</span>
            <span class="text-[#ccc]">|</span>
            <select name="action" class="admin-select px-2 py-1 text-xs">
                <option value="publish">প্রকাশিত</option>
                <option value="draft">খসড়া</option>
                <option value="archive">আর্কাইভ</option>
                <option value="delete">মুছে ফেলুন</option>
            </select>
            <div id="bulkIds"></div>
            <button type="submit" class="btn-primary text-xs">প্রয়োগ করুন</button>
        </form>
    </div>

    <div class="admin-card overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="admin-table-header">
                <tr>
                    <th class="w-10 p-3">
                        <input type="checkbox" id="selectAll" class="accent-[#E02020]">
                    </th>
                    <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">শিরোনাম</th>
                    <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">বিভাগ</th>
                    <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">লেখক</th>
                    <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">স্ট্যাটাস</th>
                    <th class="text-left p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">তারিখ</th>
                    <th class="text-right p-3 font-semibold text-[#666] text-xs uppercase tracking-wider">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e0e0e0] dark:divide-[#333]">
                @forelse($articles as $article)
                <tr class="admin-hover-row">
                    <td class="p-3">
                        <input type="checkbox" name="ids[]" value="{{ $article->id }}" class="row-select accent-[#E02020]">
                    </td>
                    <td class="p-3 font-medium">{{ Str::limit($article->title_bn, 50) }}</td>
                    <td class="p-3 text-[#666] text-xs">{{ $article->category?->name_bn }}</td>
                    <td class="p-3 text-[#666] text-xs">{{ $article->staffs->map(fn($s) => $s->name_bn)->join(', ') ?: $article->author?->name }}</td>
                    <td class="p-3">
                        <span class="badge-{{ $article->status }}">
                            {{ $article->status === 'published' ? 'প্রকাশিত' : ($article->status === 'submitted' ? 'পর্যালোচনায়' : ($article->status === 'scheduled' ? 'নির্ধারিত' : 'খসড়া')) }}
                        </span>
                    </td>
                    <td class="p-3 text-[#666] text-xs">{{ $article->published_at ? bn_date_time($article->published_at) : bn_date_short($article->created_at) }}</td>
                    <td class="p-3 text-right">
                        <a href="{{ route('admin.articles.edit', $article) }}" class="text-[#666] hover:text-[#0d0d0d] text-xs mr-3">এডিট</a>
                        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="inline" onsubmit="return confirm('নিশ্চিত?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs">ডিলিট</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="p-6 text-center text-sm text-[#999]">No articles found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $articles->withQueryString()->links() }}</div>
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
            if (form.querySelector('[name="action"]').value === 'delete' && !confirm(checked.length + ' টি আর্টিকেল ডিলিট করবেন?')) {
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

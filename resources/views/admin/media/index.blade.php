@extends('layouts.admin')
@section('title', 'মিডিয়া লাইব্রেরি')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-2">
        <svg class="h-6 w-6 text-[#999]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <h1 class="font-serif text-2xl font-bold">মিডিয়া লাইব্রেরি</h1>
    </div>
</div>

{{-- Upload area --}}
<div class="admin-card p-6 mb-6">
    <form id="mediaUploadForm" method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="flex flex-col md:flex-row gap-4 items-start md:items-end">
            <div class="flex-1 w-full">
                <label for="mediaFiles" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">ফাইল আপলোড (একাধিক নির্বাচন করতে পারবেন)</label>
                <input type="file" id="mediaFiles" name="files[]" multiple accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.mp4,.webm"
                    class="block w-full text-sm text-[#666] dark:text-[#aaa] border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] p-2.5 file:mr-3 file:py-2 file:px-4 file:rounded-none file:border-0 file:text-sm file:font-medium file:bg-[#0d0d0d] file:text-white hover:file:bg-[#E02020] transition cursor-pointer">
            </div>
            <div class="w-full md:w-48">
                <label for="mediaFolder" class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">ফোল্ডার</label>
                <input type="text" id="mediaFolder" name="folder" value="{{ old('folder', request('folder')) }}" placeholder="যেমন: news"
                    class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
            </div>
            <button type="submit" id="mediaUploadBtn" class="btn-primary flex items-center gap-1.5 shrink-0">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                আপলোড
            </button>
        </div>
        @error('files')<p class="text-xs text-red-600 dark:text-red-400 mt-2">{{ $message }}</p>@enderror
    </form>
</div>

{{-- Filters --}}
<div class="flex flex-col sm:flex-row gap-3 mb-6">
    <form method="GET" class="flex gap-2 flex-wrap">
        <a href="{{ route('admin.media.index') }}"
            class="px-3 py-1.5 text-xs border {{ !request('folder') ? 'border-[#0d0d0d] dark:border-white bg-[#0d0d0d] text-white' : 'border-[#e0e0e0] dark:border-[#444] text-[#666] dark:text-[#aaa] hover:bg-[#f5f5f5] dark:hover:bg-[#333]' }} transition">
            সব
        </a>
        @foreach($folders as $f)
        <button type="submit" name="folder" value="{{ $f }}"
            class="px-3 py-1.5 text-xs border {{ request('folder') === $f ? 'border-[#0d0d0d] dark:border-white bg-[#0d0d0d] text-white' : 'border-[#e0e0e0] dark:border-[#444] text-[#666] dark:text-[#aaa] hover:bg-[#f5f5f5] dark:hover:bg-[#333]' }} transition">
            {{ $f }}
        </button>
        @endforeach
    </form>
    <form method="GET" class="flex gap-2 sm:ml-auto">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="খুঁজুন..."
            class="border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-3 py-1.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
        @if(request('folder'))<input type="hidden" name="folder" value="{{ request('folder') }}">@endif
        <button type="submit" class="btn-outline text-xs px-4 py-1.5">খুঁজুন</button>
    </form>
</div>

{{-- Grid --}}
@if(session('success'))
<div class="alert-success mb-4">{{ session('success') }}</div>
@endif

@if($media->count())
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
    @foreach($media as $item)
        <div class="admin-card p-3 flex flex-col group">
            <div class="aspect-square bg-[#f5f5f5] dark:bg-[#222] border border-[#e0e0e0] dark:border-[#333] overflow-hidden mb-2 relative">
                @if($item->is_image)
                <img loading="lazy" src="{{ $item->url }}" alt="{{ $item->alt_text ?: $item->name }}" class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="h-10 w-10 text-[#bbb] dark:text-[#555]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                @endif
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition flex items-center justify-center gap-1 opacity-0 group-hover:opacity-100">
                    <button type="button" data-edit="{{ $item->id }}"
                        data-name="{{ $item->name }}"
                        data-alt="{{ $item->alt_text ?: '' }}"
                        data-credit="{{ $item->credit ?: '' }}"
                        data-folder="{{ $item->folder ?: '' }}"
                        title="এডিট"
                        class="bg-white text-[#0d0d0d] p-1.5 hover:bg-gray-100 transition">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </button>
                    <form method="POST" action="{{ route('admin.media.destroy', $item) }}" class="inline" onsubmit="return confirm('নিশ্চিত? ফাইল মুছে ফেলা হবে।')">
                        @csrf @method('DELETE')
                        <button type="submit" title="ডিলিট" class="bg-white text-red-600 p-1.5 hover:bg-red-50 transition">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            <p class="text-xs font-medium truncate" title="{{ $item->name }}">{{ $item->name }}</p>
            <p class="text-[10px] text-[#999] mt-0.5">{{ $item->human_size }}</p>
            <button type="button" data-copy="{{ $item->url }}" class="text-[10px] text-[#E02020] hover:underline mt-1 self-start">URL কপি</button>
        </div>
    @endforeach
</div>
@else
    <div class="admin-card p-12 text-center">
        <svg class="h-12 w-12 text-[#ccc] dark:text-[#444] mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <p class="text-sm text-[#999]">কোনো মিডিয়া ফাইল নেই। উপরে আপলোড করুন।</p>
    </div>
@endif

<div class="mt-6">{{ $media->links() }}</div>

{{-- Edit modal --}}
<div id="mediaEditModal" class="hidden fixed inset-0 z-[100] bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-[#1a1a1a] border border-[#e0e0e0] dark:border-[#333] w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-serif text-lg font-bold">ফাইল এডিট</h2>
            <button type="button" data-close-modal class="text-[#999] hover:text-[#0d0d0d] dark:hover:text-white">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="mediaEditForm" method="POST" action="" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">নাম</label>
                <input type="text" name="name" id="editName" required class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">Alt টেক্সট (SEO)</label>
                <input type="text" name="alt_text" id="editAltText" class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">ক্রেডিট</label>
                <input type="text" name="credit" id="editCredit" class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#666] dark:text-[#aaa] mb-1">ফোল্ডার</label>
                <input type="text" name="folder" id="editFolder" class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#222] dark:text-[#eee] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-white">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary flex-1 justify-center">সংরক্ষণ</button>
                <button type="button" data-close-modal class="btn-outline flex-1 justify-center">বাতিল</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Edit modal
document.querySelectorAll('[data-edit]').forEach(btn => {
    btn.addEventListener('click', () => {
        const form = document.getElementById('mediaEditForm');
        form.action = '{{ route('admin.media.update', 'PLACEHOLDER') }}'.replace('PLACEHOLDER', btn.dataset.edit);
        document.getElementById('editName').value = btn.dataset.name || '';
        document.getElementById('editAltText').value = btn.dataset.alt || '';
        document.getElementById('editCredit').value = btn.dataset.credit || '';
        document.getElementById('editFolder').value = btn.dataset.folder || '';
        document.getElementById('mediaEditModal').classList.remove('hidden');
    });
});
document.querySelectorAll('[data-close-modal]').forEach(btn => {
    btn.addEventListener('click', () => document.getElementById('mediaEditModal').classList.add('hidden'));
});

// Copy URL
document.querySelectorAll('[data-copy]').forEach(btn => {
    btn.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(btn.dataset.copy);
            const original = btn.textContent;
            btn.textContent = 'কপি হয়েছে';
            setTimeout(() => btn.textContent = original, 1500);
        } catch(e) { alert(btn.dataset.copy); }
    });
});

// Upload button loading state
const uploadForm = document.getElementById('mediaUploadForm');
const uploadBtn = document.getElementById('mediaUploadBtn');
if (uploadForm) {
    uploadForm.addEventListener('submit', () => {
        uploadBtn.disabled = true;
        uploadBtn.innerHTML = 'আপলোড হচ্ছে...';
    });
}
</script>
@endpush
@endsection

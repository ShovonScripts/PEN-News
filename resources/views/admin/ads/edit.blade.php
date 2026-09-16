@extends('layouts.admin')
@section('content')
<div class="mb-6">
    <a href="{{ route('admin.ads.index') }}" class="text-xs text-[#999] hover:text-[#0d0d0d] transition flex items-center gap-1">
        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        ফিরে যান
    </a>
</div>
<div class="flex items-center gap-2 mb-6">
    <svg class="h-5 w-5 text-[#999]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
    <h1 class="text-2xl font-bold">বিজ্ঞাপন এডিট</h1>
</div>
<div class="admin-card p-6 max-w-lg">
    <form method="POST" action="{{ route('admin.ads.update', $ad) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label for="ad-title" class="block text-xs font-medium text-[#666] mb-1">শিরোনাম *</label>
            <input type="text" id="ad-title" name="title" value="{{ old('title', $ad->title) }}" required class="admin-input w-full">
            @error('title')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="adPositionEdit" class="block text-xs font-medium text-[#666] mb-1">পজিশন *</label>
            <select name="position" id="adPositionEdit" required class="admin-select w-full">
                <option value="header" data-size="728x90" @selected(old('position', $ad->position) === 'header')>হেডার</option>
                <option value="sidebar" data-size="300x250 / 160x600" @selected(old('position', $ad->position) === 'sidebar')>সাইডবার</option>
                <option value="article_top" data-size="728x90 / 468x60" @selected(old('position', $ad->position) === 'article_top')>আর্টিকেলের উপরে</option>
                <option value="article_bottom" data-size="728x90 / 468x60" @selected(old('position', $ad->position) === 'article_bottom')>আর্টিকেলের নিচে</option>
                <option value="footer" data-size="728x90 / 970x90" @selected(old('position', $ad->position) === 'footer')>ফুটার</option>
                <option value="popup" data-size="400x300 / 300x250" @selected(old('position', $ad->position) === 'popup')>পপআপ</option>
            </select>
            <p id="sizeHintEdit" class="text-[11px] text-[#999] dark:text-[#666] mt-1.5 flex items-center gap-1">
                <svg class="h-3 w-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span id="sizeHintTextEdit">প্রস্তাবিত সাইজ: <strong>728x90</strong> (লিডারবোর্ড)</span>
            </p>
            @error('position')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="adTypeEdit" class="block text-xs font-medium text-[#666] mb-1">টাইপ *</label>
            <select name="type" id="adTypeEdit" class="admin-select w-full">
                <option value="banner" @selected(old('type', $ad->type) === 'banner')>ব্যানার (ছবি)</option>
                <option value="code" @selected(old('type', $ad->type) === 'code')>কোড (HTML/JavaScript)</option>
            </select>
            @error('type')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div id="bannerFieldsEdit" @if($ad->type === 'code') style="display:none" @endif>
            @if($ad->display_image_url)
                <div class="mb-2">
                    <span class="block text-xs font-medium text-[#666] mb-1">বর্তমান ছবি</span>
                    <img src="{{ $ad->display_image_url }}" alt="{{ $ad->title }}" class="max-h-24 w-auto border border-[#e0e0e0] dark:border-[#333]">
                </div>
            @endif
            <div>
                <label for="ad-image-url" class="block text-xs font-medium text-[#666] mb-1">ছবির URL</label>
                <input type="url" id="ad-image-url" name="image_url" value="{{ old('image_url', $ad->image_url) }}" class="admin-input w-full">
                @error('image_url')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-center gap-2 my-1">
                <span class="flex-1 border-t border-[#e0e0e0] dark:border-[#333]"></span>
                <span class="text-[10px] text-[#999] uppercase tracking-wider">অথবা নতুন ইমেজ আপলোড</span>
                <span class="flex-1 border-t border-[#e0e0e0] dark:border-[#333]"></span>
            </div>
            <div>
                <label for="ad-image-file" class="block text-xs font-medium text-[#666] mb-1">লোকাল ইমেজ আপলোড</label>
                <input type="file" id="ad-image-file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif" class="admin-input w-full file:mr-2 file:py-1 file:px-3 file:border-0 file:bg-[#0d0d0d] file:text-white file:text-xs file:cursor-pointer">
                <img id="adImagePreview" alt="প্রিভিউ" class="hidden mt-2 max-h-32 w-auto border border-[#e0e0e0] dark:border-[#333]">
                @error('image_file')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="ad-link-url" class="block text-xs font-medium text-[#666] mt-2 mb-1">লিংক URL</label>
                <input type="url" id="ad-link-url" name="link_url" value="{{ old('link_url', $ad->link_url) }}" class="admin-input w-full">
                @error('link_url')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div id="codeFieldEdit" @if($ad->type === 'banner') style="display:none" @endif>
            <label for="ad-code" class="block text-xs font-medium text-[#666] mb-1">HTML/JS কোড</label>
            <textarea id="ad-code" name="code" rows="4" class="admin-input w-full font-mono">{{ old('code', $ad->code) }}</textarea>
            @error('code')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div><label for="ad-width" class="block text-xs font-medium text-[#666] mb-1">প্রস্থ (px)</label><input type="number" id="ad-width" name="width" value="{{ old('width', $ad->width) }}" class="admin-input w-full">@error('width')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror</div>
            <div><label for="ad-height" class="block text-xs font-medium text-[#666] mb-1">উচ্চতা (px)</label><input type="number" id="ad-height" name="height" value="{{ old('height', $ad->height) }}" class="admin-input w-full">@error('height')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror</div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div><label for="ad-starts-at" class="block text-xs font-medium text-[#666] mb-1">শুরুর তারিখ</label><input type="date" id="ad-starts-at" name="starts_at" value="{{ old('starts_at', $ad->starts_at?->format('Y-m-d')) }}" class="admin-input w-full">@error('starts_at')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror</div>
            <div><label for="ad-ends-at" class="block text-xs font-medium text-[#666] mb-1">শেষের তারিখ</label><input type="date" id="ad-ends-at" name="ends_at" value="{{ old('ends_at', $ad->ends_at?->format('Y-m-d')) }}" class="admin-input w-full">@error('ends_at')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror</div>
        </div>
        <div><label for="ad-order" class="block text-xs font-medium text-[#666] mb-1">অর্ডার</label><input type="number" id="ad-order" name="order" value="{{ old('order', $ad->order) }}" class="admin-input w-full">@error('order')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror</div>
        <div>
            <label for="ad-is-active" class="flex items-center gap-2 text-sm">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="ad-is-active" name="is_active" value="1" @checked(old('is_active', $ad->is_active)) class="h-4 w-4 accent-[#0d0d0d]">
                <span>সক্রিয়</span>
            </label>
        </div>
        <div class="pt-2"><button type="submit" class="btn-primary">আপডেট</button></div>
    </form>
</div>
@push('scripts')
<script>
const sizeInfoEdit = {
    header: { label: 'লিডারবোর্ড', desc: 'ওয়াইড ব্যানার — হেডারের নিচে পুরো প্রস্থে দেখায়' },
    sidebar: { label: 'মিডিয়াম রেক্ট্যাঙ্গেল / স্কাইস্ক্র্যাপার', desc: 'সাইডবার কলামের ভিতরে ফিট করতে হবে' },
    article_top: { label: 'লিডারবোর্ড / ব্যানার', desc: 'আর্টিকেলের ফিচার্ড ইমেজ ও বডির মাঝে' },
    article_bottom: { label: 'লিডারবোর্ড / ব্যানার', desc: 'আর্টিকেল বডির পরে, ট্যাগসের আগে' },
    footer: { label: 'লিডারবোর্ড / সুপার লিডারবোর্ড', desc: 'ফুটারের উপরে পুরো প্রস্থে' },
    popup: { label: 'রেসপন্সিভ মডাল', desc: 'পপআপ উইন্ডোর ভিতরে — মোবাইলেও ফিট হবে এমন সাইজ' },
};
document.getElementById('adPositionEdit')?.addEventListener('change', function() {
    var opt = this.options[this.selectedIndex];
    var size = opt.getAttribute('data-size');
    var info = sizeInfoEdit[this.value] || { label: '', desc: '' };
    document.getElementById('sizeHintTextEdit').innerHTML = 'প্রস্তাবিত সাইজ: <strong>' + size + '</strong> (' + info.label + ')<br><span class="text-[10px] text-[#bbb] dark:text-[#555]">' + info.desc + '</span>';
});
document.getElementById('adTypeEdit')?.addEventListener('change', function() {
    document.getElementById('bannerFieldsEdit').style.display = this.value === 'banner' ? 'block' : 'none';
    document.getElementById('codeFieldEdit').style.display = this.value === 'code' ? 'block' : 'none';
});
document.getElementById('adPositionEdit')?.dispatchEvent(new Event('change'));

// Local upload: live preview + disable URL entry while a file is chosen
var fileInput = document.getElementById('ad-image-file');
var urlInput = document.getElementById('ad-image-url');
var preview = document.getElementById('adImagePreview');
fileInput?.addEventListener('change', function() {
    var file = this.files[0];
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        urlInput.value = '';
        urlInput.disabled = true;
    } else {
        preview.classList.add('hidden');
        urlInput.disabled = false;
    }
});
urlInput?.addEventListener('input', function() {
    if (this.value) {
        fileInput.value = '';
        fileInput.dispatchEvent(new Event('change'));
    }
});
</script>
@endpush
@endsection

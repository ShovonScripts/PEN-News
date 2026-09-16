@extends('layouts.admin')
@section('content')
<div class="mb-6"><a href="{{ route('admin.categories.index') }}" class="text-xs text-[#999] hover:text-[#0d0d0d] transition"><span class="flex items-center gap-1"><svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> ফিরে যান</span></a></div>
<h1 class="font-serif text-2xl font-bold mb-6">বিভাগ এডিট</h1>
<div class="bg-white dark:bg-[#1e1e1e] border border-[#e0e0e0] p-6 max-w-lg">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label for="category-name-bn" class="block text-sm font-medium text-[#666] mb-1">নাম (বাংলা) *</label>
            <input type="text" id="category-name-bn" name="name_bn" value="{{ old('name_bn', $category->name_bn) }}" required class="w-full border border-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d]">
            @error('name_bn')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category-name-en" class="block text-sm font-medium text-[#666] mb-1">Name (English) *</label>
            <input type="text" id="category-name-en" name="name_en" value="{{ old('name_en', $category->name_en) }}" required class="w-full border border-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d]">
            @error('name_en')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category-parent" class="block text-sm font-medium text-[#666] mb-1">প্যারেন্ট বিভাগ</label>
            <select id="category-parent" name="parent_id" class="w-full border border-[#e0e0e0] px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-[#0d0d0d]">
                <option value="">— মূল বিভাগ —</option>
                @foreach($parents as $parent)
                <option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id) == $parent->id)>{{ $parent->name_bn }} ({{ $parent->name_en }})</option>
                @endforeach
            </select>
            @error('parent_id')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category-slug" class="block text-sm font-medium text-[#666] mb-1">স্লাগ</label>
            <input type="text" id="category-slug" name="slug" value="{{ old('slug', $category->slug) }}" class="w-full border border-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d]">
            @error('slug')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category-description" class="block text-sm font-medium text-[#666] mb-1">বিবরণ</label>
            <textarea id="category-description" name="description" rows="2" class="w-full border border-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d]">{{ old('description', $category->description) }}</textarea>
            @error('description')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category-order" class="block text-sm font-medium text-[#666] mb-1">অর্ডার</label>
            <input type="number" id="category-order" name="order" value="{{ old('order', $category->order) }}" class="w-full border border-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d]">
            @error('order')<p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category-is-active" class="flex items-center gap-2 text-sm"><input type="checkbox" id="category-is-active" name="is_active" value="1" @checked($category->is_active) class="accent-[#0d0d0d]"> সক্রিয়</label>
        </div>
        <div class="pt-2"><button type="submit" class="bg-[#E02020] text-white px-6 py-2.5 text-sm font-medium hover:bg-red-700 transition">আপডেট</button></div>
    </form>
</div>
@endsection

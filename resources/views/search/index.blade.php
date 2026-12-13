@extends('layouts.app')

@section('title', 'অনুসন্ধান' . (request('q') ? ': ' . request('q') : '') . ' - ' . config('app.name'))
@section('meta_description', 'PEN News তে অনুসন্ধান করুন - প্রাথমিক শিক্ষা সংক্রান্ত সংবাদ, সার্কুলার ও নোটিশ খুঁজুন।')
@section('robots', 'noindex, follow')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    {{-- Header --}}
    <div class="mb-6 pb-4 border-b border-[#e0e0e0] dark:border-[#333]">
        <h1 class="text-2xl md:text-3xl font-bold text-[#0d0d0d] dark:text-white">
            <span class="inline-block w-1 h-5 bg-[#E02020] align-middle mr-2"></span>
            অনুসন্ধান
        </h1>
    </div>

    <livewire:article-search />
</div>
@endsection

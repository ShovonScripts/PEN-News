<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>পৃষ্ঠা পাওয়া যায়নি — {{ config('app.name') }}</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/x-icon" href="{{ \App\Models\Setting::get('site_favicon') ? Storage::url(\App\Models\Setting::get('site_favicon')) : asset('favicon.ico') }}">
    @vite(['resources/css/app.css'])
    <script>if(localStorage.getItem('darkMode')==='true'||(!localStorage.getItem('darkMode')&&window.matchMedia('(prefers-color-scheme:dark)').matches))document.documentElement.classList.add('dark');</script>
</head>
<body class="bg-[#f5f5f5] dark:bg-[#121212] text-[#1a1a1a] dark:text-[#e0e0e0] font-sans antialiased min-h-screen flex flex-col">
    @include('partials.header')
    <main id="main" tabindex="-1" class="flex-1 w-full flex items-center justify-center">
        <div class="max-w-lg mx-auto px-4 py-20 text-center">
            <div class="mb-8">
                <span class="block text-[120px] md:text-[160px] font-bold leading-none text-[#E02020] dark:text-[#ff6b6b] font-serif opacity-90 select-none">404</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold text-[#0d0d0d] dark:text-white mb-4">পৃষ্ঠা পাওয়া যায়নি</h1>
            <p class="text-[#666] dark:text-[#999] text-base md:text-lg leading-relaxed mb-8">
                আপনি যে পৃষ্ঠাটি খুঁজছেন সেটি সরানো হয়েছে, নাম পরিবর্তন করা হয়েছে, অথবা কখনো বিদ্যমান ছিল না।
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="/" class="inline-flex items-center gap-2 bg-[#0d0d0d] dark:bg-[#333] text-white text-sm font-medium px-6 py-3 hover:bg-black dark:hover:bg-[#444] transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1"/></svg>
                    হোমপেজে ফিরুন
                </a>
                <a href="javascript:history.back()" class="inline-flex items-center gap-2 border border-[#e0e0e0] dark:border-[#444] text-[#666] dark:text-[#aaa] text-sm font-medium px-6 py-3 hover:bg-[#f5f5f5] dark:hover:bg-[#2a2a2a] transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    আগের পৃষ্ঠায় ফিরুন
                </a>
            </div>
            <div class="mt-12 pt-8 border-t border-[#e0e0e0] dark:border-[#333]">
                <p class="text-sm text-[#999] dark:text-[#666]">অথবা অনুসন্ধান করুন</p>
                <form action="{{ route('search.index') }}" method="GET" class="mt-4 flex items-center max-w-sm mx-auto">
                    <input type="text" name="q" placeholder="সংবাদ খুঁজুন..." aria-label="অনুসন্ধান"
                        class="flex-1 h-11 bg-white dark:bg-[#1e1e1e] border border-[#e0e0e0] dark:border-[#333] focus:border-[#E02020] focus:outline-none px-4 text-sm transition rounded-l">
                    <button type="submit" class="h-11 bg-[#E02020] text-white px-5 hover:bg-red-700 transition rounded-r">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </main>
    @include('partials.footer')
</body>
</html>

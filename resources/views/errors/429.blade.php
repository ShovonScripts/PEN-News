<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>অনুরোধ অনেক বেশি — {{ config('app.name') }}</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/x-icon" href="{{ \App\Models\Setting::get('site_favicon') ? Storage::url(\App\Models\Setting::get('site_favicon')) : asset('favicon.ico') }}">
    @vite(['resources/css/app.css'])
    <script>if(localStorage.getItem('darkMode')==='true'||(!localStorage.getItem('darkMode')&&window.matchMedia('(prefers-color-scheme:dark)').matches))document.documentElement.classList.add('dark');</script>
    <meta http-equiv="refresh" content="30">
</head>
<body class="bg-[#f5f5f5] dark:bg-[#121212] text-[#1a1a1a] dark:text-[#e0e0e0] font-sans antialiased min-h-screen flex flex-col">
    @include('partials.header')
    <main id="main" tabindex="-1" class="flex-1 w-full flex items-center justify-center">
        <div class="max-w-lg mx-auto px-4 py-20 text-center">
            <div class="mb-8">
                <span class="block text-[120px] md:text-[160px] font-bold leading-none text-[#E02020] dark:text-[#ff6b6b] font-serif opacity-90 select-none">429</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold text-[#0d0d0d] dark:text-white mb-4">অনুরোধ অনেক বেশি</h1>
            <p class="text-[#666] dark:text-[#999] text-base md:text-lg leading-relaxed mb-8">
                আপনি অনেক বেশি দ্রুত অনুরোধ পাঠাচ্ছেন। অনুগ্রহ করে কিছুক্ষণ অপেক্ষা করুন এবং আবার চেষ্টা করুন।
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="/" class="inline-flex items-center gap-2 bg-[#0d0d0d] dark:bg-[#333] text-white text-sm font-medium px-6 py-3 hover:bg-black dark:hover:bg-[#444] transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1"/></svg>
                    হোমপেজে ফিরুন
                </a>
                <button onclick="location.reload()" class="inline-flex items-center gap-2 border border-[#e0e0e0] dark:border-[#444] text-[#666] dark:text-[#aaa] text-sm font-medium px-6 py-3 hover:bg-[#f5f5f5] dark:hover:bg-[#2a2a2a] transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    আবার চেষ্টা করুন
                </button>
            </div>
            <p class="mt-6 text-xs text-[#999] dark:text-[#666]">স্বয়ংক্রিয়ভাবে ৩০ সেকেন্ড পর পৃষ্ঠাটি রিফ্রেশ হবে।</p>
        </div>
    </main>
    @include('partials.footer')
</body>
</html>

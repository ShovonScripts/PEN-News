<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>সেশন মেয়াদ শেষ — {{ config('app.name') }}</title>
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
                <span class="block text-[120px] md:text-[160px] font-bold leading-none text-[#E02020] dark:text-[#ff6b6b] font-serif opacity-90 select-none">419</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold text-[#0d0d0d] dark:text-white mb-4">সেশন মেয়াদ শেষ</h1>
            <p class="text-[#666] dark:text-[#999] text-base md:text-lg leading-relaxed mb-8">
                আপনার সেশন মেয়াদ শেষ হয়ে গেছে। নিরাপত্তার জন্য আপনাকে আবার লগইন করতে হবে।
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="/" class="inline-flex items-center gap-2 bg-[#0d0d0d] dark:bg-[#333] text-white text-sm font-medium px-6 py-3 hover:bg-black dark:hover:bg-[#444] transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1"/></svg>
                    হোমপেজে ফিরুন
                </a>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 border border-[#e0e0e0] dark:border-[#444] text-[#666] dark:text-[#aaa] text-sm font-medium px-6 py-3 hover:bg-[#f5f5f5] dark:hover:bg-[#2a2a2a] transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    লগইন করুন
                </a>
            </div>
        </div>
    </main>
    @include('partials.footer')
</body>
</html>

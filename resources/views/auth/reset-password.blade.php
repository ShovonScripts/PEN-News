@extends('layouts.guest')

@section('title', 'নতুন পাসওয়ার্ড - ' . config('app.name'))

@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <a href="/" class="font-serif font-bold text-4xl text-[#0d0d0d] dark:text-white">PEN</a>
            <p class="text-[#666] dark:text-[#999] text-sm mt-1">প্রাথমিক শিক্ষা নিউজ</p>
        </div>

        <div class="bg-white dark:bg-[#1e1e1e] rounded-sm shadow-sm border border-[#e0e0e0] dark:border-[#333] p-8">
            <h1 class="text-2xl font-bold mb-6 dark:text-white">নতুন পাসওয়ার্ড</h1>

            @if ($errors->any())
                <div class="alert-error mb-6" role="alert">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div>
                    <label for="email" class="block text-sm font-medium text-[#666] dark:text-[#999] mb-1">ইমেইল</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required readonly
                        class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#2a2a2a] dark:text-[#e0e0e0] px-4 py-2.5 text-sm bg-[#f5f5f5] dark:bg-[#222]">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-[#666] dark:text-[#999] mb-1">নতুন পাসওয়ার্ড</label>
                    <input type="password" id="password" name="password" required minlength="6"
                        class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#2a2a2a] dark:text-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-[#888] transition">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-[#666] dark:text-[#999] mb-1">পাসওয়ার্ড নিশ্চিত করুন</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6"
                        class="w-full border border-[#e0e0e0] dark:border-[#444] dark:bg-[#2a2a2a] dark:text-[#e0e0e0] px-4 py-2.5 text-sm focus:outline-none focus:border-[#0d0d0d] dark:focus:border-[#888] transition">
                </div>
                <button type="submit"
                    class="w-full bg-[#0d0d0d] dark:bg-[#333] text-white py-3 font-medium hover:bg-black/80 dark:hover:bg-[#444] transition text-sm">
                    পাসওয়ার্ড রিসেট করুন
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

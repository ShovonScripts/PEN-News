@extends('layouts.app')

@section('title', 'আনসাবস্ক্রাইব - ' . config('app.name'))

@section('content')
<div class="max-w-xl mx-auto px-4 py-16 text-center">
    <svg class="h-12 w-12 mx-auto text-[#999] dark:text-[#9a9a9a] mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
    <h1 class="text-2xl font-bold dark:text-white mb-2">আনসাবস্ক্রাইব সম্পন্ন</h1>
    <p class="text-sm text-[#666] dark:text-[#aaa] mb-6">আপনি এখন থেকে নিউজলেটার পাবেন না। ভুলবশত আনসাবস্ক্রাইব করে থাকলে নিচের বোতামে আবার সাবস্ক্রাইব করতে পারেন।</p>
    <form id="resubscribeForm" class="inline-flex items-center gap-2">
        <input type="hidden" name="email" value="{{ $subscriber->email }}">
        <button type="submit" class="bg-[#E02020] text-white px-5 py-2 text-sm font-medium hover:bg-red-700 transition rounded">আবার সাবস্ক্রাইব করুন</button>
    </form>
    <p id="resubMsg" class="text-sm mt-3 hidden"></p>
    <a href="{{ route('home') }}" class="block mt-8 text-sm text-[#E02020] hover:underline">হোমে ফিরে যান →</a>
</div>
<script>
document.getElementById('resubscribeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var msg = document.getElementById('resubMsg');
    fetch('{{ route("newsletter.subscribe") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
        body: JSON.stringify({email: '{{ $subscriber->email }}'})
    })
    .then(function(r) { return r.json(); })
    .then(function(d) {
        msg.textContent = d.message || 'সম্পন্ন হয়েছে';
        msg.className = 'text-sm mt-3 text-green-600 dark:text-green-400';
    })
    .catch(function() {
        msg.textContent = 'একটি সমস্যা হয়েছে। আবার চেষ্টা করুন।';
        msg.className = 'text-sm mt-3 text-red-500';
    });
});
</script>
@endsection

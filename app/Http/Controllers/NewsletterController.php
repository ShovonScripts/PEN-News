<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): JsonResponse
    {
        $validated = $request->validate(
            ['email' => 'required|email:rfc,strict|max:255'],
            [
                'email.required' => 'ইমেইল ঠিকানা লিখুন।',
                'email.email' => 'সঠিক ইমেইল ঠিকানা দিন।',
                'email.max' => 'ইমেইল ঠিকানা খুব দীর্ঘ।',
            ]
        );

        $existing = NewsletterSubscriber::where('email', $validated['email'])->first();

        if ($existing) {
            if ($existing->is_active && ! $existing->unsubscribed_at) {
                return response()->json(['message' => 'আপনি ইতিমধ্যে সাবস্ক্রাইব করেছেন।']);
            }
            $existing->update(['is_active' => true, 'unsubscribed_at' => null]);

            return response()->json(['message' => 'আপনার সাবস্ক্রিপশন পুনরুদ্ধার করা হয়েছে।']);
        }

        NewsletterSubscriber::create([
            'email' => $validated['email'],
            'channel' => 'email',
            'is_active' => true,
        ]);

        return response()->json(['message' => 'সাবস্ক্রিপশন সফল! ধন্যবাদ।']);
    }

    public function unsubscribe(NewsletterSubscriber $subscriber): View
    {
        // Signed one-click unsubscribe; idempotent so re-opening the link is safe.
        $subscriber->update(['is_active' => false, 'unsubscribed_at' => now()]);

        return view('newsletter.unsubscribed', ['subscriber' => $subscriber]);
    }
}

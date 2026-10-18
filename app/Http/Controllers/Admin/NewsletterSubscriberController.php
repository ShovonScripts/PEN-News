<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsletterSubscriberController extends Controller
{
    public function index(Request $request): View
    {
        $query = NewsletterSubscriber::query();

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'inactive') {
                $query->where(function ($q) {
                    $q->where('is_active', false)->orWhereNotNull('unsubscribed_at');
                });
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $subscribers = $query->latest()->paginate(20)->withQueryString();
        $totalActive = NewsletterSubscriber::active()->count();
        $totalInactive = NewsletterSubscriber::where(function ($q) {
            $q->where('is_active', false)->orWhereNotNull('unsubscribed_at');
        })->count();

        return view('admin.newsletter.index', compact('subscribers', 'totalActive', 'totalInactive'));
    }

    public function toggleActive(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->update([
            'is_active' => ! $subscriber->is_active,
            'unsubscribed_at' => ! $subscriber->is_active ? null : now(),
        ]);

        return back()->with('success', $subscriber->is_active ? 'সাবস্ক্রাইবার সক্রিয় করা হয়েছে।' : 'সাবস্ক্রাইবার নিষ্ক্রিয় করা হয়েছে।');
    }

    public function destroy(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return back()->with('success', 'সাবস্ক্রাইবার ডিলিট করা হয়েছে।');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:newsletter_subscribers,id',
            'action' => 'required|in:deactivate,delete',
        ]);

        $count = count($validated['ids']);
        $query = NewsletterSubscriber::whereIn('id', $validated['ids']);

        match ($validated['action']) {
            // Mirrors toggleActive(): deactivating stamps unsubscribed_at.
            'deactivate' => $query->update(['is_active' => false, 'unsubscribed_at' => now()]),
            // No SoftDeletes on this model — same hard delete as destroy().
            'delete' => $query->delete(),
            default => null,
        };

        $message = $validated['action'] === 'deactivate'
            ? "{$count} টি সাবস্ক্রিপশন নিষ্ক্রিয় করা হয়েছে।"
            : "{$count} টি সাবস্ক্রাইবার ডিলিট করা হয়েছে।";

        // back() preserves the previous URL including its query string; RedirectResponse has no withQueryString()
        return back()->with('success', $message);
    }
}

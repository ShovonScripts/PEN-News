<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdHistory;
use App\Models\Advertisement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdController extends Controller
{
    /**
     * @var array<string, string> Fields tracked in the change log
     */
    private const TRACKED = [
        'title' => 'শিরোনাম', 'position' => 'পজিশন', 'type' => 'টাইপ', 'code' => 'কোড',
        'image_url' => 'ছবি', 'link_url' => 'লিংক', 'width' => 'প্রস্থ', 'height' => 'উচ্চতা',
        'is_active' => 'স্ট্যাটাস', 'starts_at' => 'শুরু', 'ends_at' => 'শেষ', 'order' => 'অর্ডার',
    ];

    public function index(Request $request): View
    {
        $query = Advertisement::query();
        if ($request->filled('position') && $request->position !== 'all') {
            $query->where('position', $request->position);
        }
        $ads = $query->orderBy('position')->orderBy('order')->paginate(20);
        $positions = ['header', 'sidebar', 'article_top', 'article_bottom', 'footer', 'popup'];

        return view('admin.ads.index', compact('ads', 'positions'));
    }

    public function create(): View
    {
        return view('admin.ads.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'position' => 'required|in:header,sidebar,article_top,article_bottom,footer,popup',
            'type' => 'required|in:banner,code',
            'code' => 'nullable|required_if:type,code|string',
            'image_url' => 'nullable|url|max:500',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'link_url' => 'nullable|url|max:500',
            'width' => 'nullable|integer|min:0',
            'height' => 'nullable|integer|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // Banner type needs either an image URL or an uploaded file
        if ($validated['type'] === 'banner' && empty($validated['image_url']) && ! $request->hasFile('image_file')) {
            return back()->withInput()->withErrors(['image_url' => 'ব্যানারের জন্য ছবির URL অথবা লোকাল ইমেজ আপলোড দিন।']);
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['order'] = $validated['order'] ?? 0;
        unset($validated['image_file']);
        if ($request->hasFile('image_file')) {
            $validated['image_url'] = $request->file('image_file')->store('ads', 'public');
        }

        $ad = Advertisement::create($validated);
        $this->logHistory($ad, 'created');

        return redirect()->route('admin.ads.index')->with('success', 'বিজ্ঞাপন তৈরি করা হয়েছে!');
    }

    public function edit(Advertisement $ad): View
    {
        return view('admin.ads.edit', compact('ad'));
    }

    public function update(Request $request, Advertisement $ad): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'position' => 'required|in:header,sidebar,article_top,article_bottom,footer,popup',
            'type' => 'required|in:banner,code',
            'code' => 'nullable|required_if:type,code|string',
            // On edit an existing image may stay as-is: no new file or URL required
            'image_url' => 'nullable|url|max:500',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'link_url' => 'nullable|url|max:500',
            'width' => 'nullable|integer|min:0',
            'height' => 'nullable|integer|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['order'] = $validated['order'] ?? $ad->order ?? 0;
        unset($validated['image_file']);
        if ($request->hasFile('image_file')) {
            $this->deleteStoredImage($ad->image_url);
            $validated['image_url'] = $request->file('image_file')->store('ads', 'public');
        } elseif (($validated['type'] ?? null) === 'banner' && empty($validated['image_url'])) {
            // Keep the existing image when neither a URL nor a new file was submitted
            unset($validated['image_url']);
        }

        $changes = $this->diffTracked($ad, $validated);
        $ad->update($validated);
        $this->logHistory($ad, 'updated', $changes);

        return redirect()->route('admin.ads.index')->with('success', 'বিজ্ঞাপন আপডেট হয়েছে!');
    }

    public function toggleActive(Advertisement $ad): RedirectResponse
    {
        $ad->update(['is_active' => ! $ad->is_active]);
        $this->logHistory($ad, 'toggled', [
            ['field' => 'is_active', 'old' => ! $ad->is_active, 'new' => $ad->is_active],
        ]);

        return redirect()->route('admin.ads.index', request()->query())->with('success', 'বিজ্ঞাপন স্ট্যাটাস আপডেট হয়েছে!');
    }

    public function destroy(Advertisement $ad): RedirectResponse
    {
        $this->logHistory($ad, 'deleted');
        $this->deleteStoredImage($ad->image_url);
        $ad->delete();

        return redirect()->route('admin.ads.index')->with('success', 'বিজ্ঞাপন ডিলিট করা হয়েছে!');
    }

    public function history(Request $request): View
    {
        $query = AdHistory::with(['user', 'advertisement']);

        if ($request->filled('ad') && $request->ad !== 'all') {
            $query->where('advertisement_id', $request->ad);
        }
        if ($request->filled('action') && $request->action !== 'all') {
            $query->where('action', $request->action);
        }

        $entries = $query->latest()->paginate(30);
        $ads = Advertisement::orderBy('title')->pluck('title', 'id');

        return view('admin.ads.history', compact('entries', 'ads'));
    }

    public function click(Advertisement $ad, Request $request): RedirectResponse
    {
        $ad->increment('clicks');

        // Only ever redirect to the ad's own configured link; never trust the
        // `url` query parameter (open-redirect vector).
        $link = $ad->link_url;
        if (! $link || ! filter_var($link, FILTER_VALIDATE_URL) || ! preg_match('#^https?://#i', $link)) {
            return redirect('/');
        }

        return redirect()->away($link);
    }

    public function impression(Advertisement $ad): Response
    {
        $ad->increment('impressions');

        return response('ok', 200);
    }

    private function diffTracked(Advertisement $ad, array $validated): array
    {
        $changes = [];
        foreach (self::TRACKED as $field => $label) {
            if (! array_key_exists($field, $validated)) {
                continue;
            }
            $old = $ad->getAttribute($field);
            $new = $validated[$field];
            // Normalize dates/booleans so "2026-09-16 00:00:00" vs "2026-09-16" isn't a change
            $norm = fn ($v) => $v instanceof \DateTimeInterface ? $v->format('Y-m-d') : (is_bool($v) ? (int) $v : (is_scalar($v) || $v === null ? (string) $v : json_encode($v)));
            if ($norm($old) !== $norm($new)) {
                $changes[] = ['field' => $label, 'old' => $this->displayValue($field, $old), 'new' => $this->displayValue($field, $new)];
            }
        }

        return $changes;
    }

    private function displayValue(string $field, mixed $v): string
    {
        if ($field === 'is_active') {
            return $v ? 'সক্রিয়' : 'নিষ্ক্রিয়';
        }
        if (in_array($field, ['starts_at', 'ends_at'], true) && $v) {
            return bn_date_short($v);
        }
        if ($field === 'code') {
            return mb_strlen((string) $v) > 40 ? mb_substr(strip_tags((string) $v), 0, 40).'…' : 'কোড পরিবর্তন';
        }

        return (string) ($v ?? '—');
    }

    private function logHistory(Advertisement $ad, string $action, array $changes = []): void
    {
        if ($action === 'updated' && empty($changes)) {
            return;
        }
        AdHistory::create([
            'advertisement_id' => $ad->id,
            'ad_title' => $ad->title,
            'user_id' => auth()->id(),
            'action' => $action,
            'changes' => $changes,
        ]);
    }

    private function deleteStoredImage(?string $url): void
    {
        if ($url && str_starts_with($url, 'ads/')) {
            Storage::disk('public')->delete($url);
        }
    }
}

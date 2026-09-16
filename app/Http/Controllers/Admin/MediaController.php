<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Media::query()->latest();

        if ($folder = $request->get('folder')) {
            $query->where('folder', $folder);
        }
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('file_name', 'like', "%{$search}%")
                    ->orWhere('alt_text', 'like', "%{$search}%");
            });
        }

        $media = $query->paginate(24)->withQueryString();
        $folders = Media::select('folder')
            ->whereNotNull('folder')
            ->where('folder', '!=', '')
            ->distinct()
            ->orderBy('folder')
            ->pluck('folder');

        return view('admin.media.index', compact('media', 'folders'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'files' => 'required|array',
            'files.*' => 'required|file|mimes:jpeg,png,jpg,gif,webp,svg,pdf,doc,docx,xls,xlsx,mp4,webm|max:20480',
            'folder' => 'nullable|string|max:100',
        ]);

        $folder = trim($validated['folder'] ?? '', " /");
        $created = [];

        foreach ($validated['files'] as $file) {
            $stored = $file->store('media/library', 'public');
            $original = $file->getClientOriginalName();

            $created[] = Media::create([
                'name' => pathinfo($original, PATHINFO_FILENAME),
                'file_name' => $original,
                'path' => $stored,
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'folder' => $folder ?: null,
                'uploaded_by' => $request->user()->id,
            ]);
        }

        $count = count($created);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "{$count} টি ফাইল আপলোড হয়েছে।",
                'files' => array_map(fn (Media $m) => [
                    'id' => $m->id,
                    'name' => $m->name,
                    'url' => $m->url,
                    'thumbnail' => $m->thumbnail,
                    'is_image' => $m->is_image,
                ], $created),
            ]);
        }

        return redirect()->route('admin.media.index', $folder ? ['folder' => $folder] : [])
            ->with('success', "{$count} টি ফাইল আপলোড হয়েছে।");
    }

    public function update(Request $request, Media $medium): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'credit' => 'nullable|string|max:255',
            'folder' => 'nullable|string|max:100',
        ]);

        $validated['folder'] = trim($validated['folder'] ?? '', " /") ?: null;

        $medium->update($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'ফাইল আপডেট হয়েছে।']);
        }

        return redirect()->route('admin.media.index')
            ->with('success', 'ফাইল আপডেট হয়েছে।');
    }

    public function destroy(Request $request, Media $medium): RedirectResponse|JsonResponse
    {
        $medium->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'ফাইল ডিলিট হয়েছে।']);
        }

        return redirect()->route('admin.media.index')
            ->with('success', 'ফাইল ডিলিট হয়েছে।');
    }

    /**
     * JSON listing for the AJAX media picker (editor + featured image fields).
     */
    public function json(Request $request): JsonResponse
    {
        $query = Media::query()->images()->latest();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('file_name', 'like', "%{$search}%");
            });
        }

        $media = $query->paginate(24)->withQueryString();

        return response()->json([
            'data' => $media->map(fn (Media $m) => [
                'id' => $m->id,
                'name' => $m->name,
                'url' => $m->url,
                'alt_text' => $m->alt_text,
                'size' => $m->human_size,
            ]),
            'current_page' => $media->currentPage(),
            'last_page' => $media->lastPage(),
            'total' => $media->total(),
        ]);
    }

    public function uploadFromEditor(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:20480',
        ]);

        $file = $request->file('file');
        $stored = $file->store('media/library', 'public');

        $media = Media::create([
            'name' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'file_name' => $file->getClientOriginalName(),
            'path' => $stored,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'folder' => 'editor',
            'uploaded_by' => $request->user()->id,
        ]);

        return response()->json([
            'url' => $media->url,
            'path' => $media->path,
            'id' => $media->id,
        ]);
    }
}

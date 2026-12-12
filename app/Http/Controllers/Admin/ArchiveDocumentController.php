<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArchiveDocument;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArchiveDocumentController extends Controller
{
    public function index(): View
    {
        $documents = ArchiveDocument::latest()->paginate(20);

        return view('admin.archive.index', compact('documents'));
    }

    public function create(): View
    {
        $years = range(date('Y'), 2000);

        return view('admin.archive.create', compact('years'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title_bn' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_bn' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:20480',
            'file_path' => 'nullable|string|max:500',
            'file_type' => 'nullable|string|max:50',
            'file_size' => 'nullable|integer',
            'year' => 'nullable|integer|min:2000|max:'.date('Y'),
            'subcategory' => 'nullable|string|max:255',
        ]);

        $validated = $this->resolveFile($request, $validated);

        $validated['year'] = $validated['year'] ?? (int) date('Y');
        $validated['subcategory'] = $validated['subcategory'] ?? '';

        $baseSlug = Str::slug($validated['title_bn']) ?: 'doc-'.Str::random(8);
        $slug = $baseSlug;
        $counter = 1;
        while (ArchiveDocument::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }
        $validated['slug'] = $slug;
        $validated['uploaded_by'] = auth()->id();

        ArchiveDocument::create($validated);

        return redirect()->route('admin.archive.index')
            ->with('success', 'নথি যোগ করা হয়েছে।');
    }

    public function edit(ArchiveDocument $archiveDocument): View
    {
        $years = range(date('Y'), 2000);

        return view('admin.archive.edit', compact('archiveDocument', 'years'));
    }

    public function update(Request $request, ArchiveDocument $archiveDocument): RedirectResponse
    {
        $validated = $request->validate([
            'title_bn' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_bn' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:20480',
            'file_path' => 'nullable|string|max:500',
            'file_type' => 'nullable|string|max:50',
            'file_size' => 'nullable|integer',
            'year' => 'nullable|integer|min:2000|max:'.date('Y'),
            'subcategory' => 'nullable|string|max:255',
        ]);

        $validated = $this->resolveFile($request, $validated, $archiveDocument);
        $validated['year'] = $validated['year'] ?? $archiveDocument->year ?? (int) date('Y');
        $validated['subcategory'] = $validated['subcategory'] ?? $archiveDocument->subcategory ?? '';

        $archiveDocument->update($validated);

        return redirect()->route('admin.archive.index')
            ->with('success', 'নথি আপডেট করা হয়েছে।');
    }

    /**
     * Resolve the stored file: prefer a freshly uploaded file, otherwise keep
     * the existing file_path. Ensures file_path is always set and normalized.
     */
    private function resolveFile(Request $request, array $validated, ?ArchiveDocument $document = null): array
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $validated['file_path'] = $file->store('documents', 'public');
            $validated['file_type'] = $validated['file_type'] ?: $file->getClientOriginalExtension();
            $validated['file_size'] = $validated['file_size'] ?: $file->getSize();
        } elseif (empty($validated['file_path'])) {
            $validated['file_path'] = $document->file_path ?? null;
        }

        if (empty($validated['file_path'])) {
            throw new HttpResponseException(
                back()->withErrors(['file_path' => 'ফাইল আপলোড করুন অথবা ফাইল পাথ দিন।'])->withInput()
            );
        }

        return $validated;
    }

    public function destroy(ArchiveDocument $archiveDocument): RedirectResponse
    {
        if ($archiveDocument->file_path && ! preg_match('#^(https?://|/)#i', $archiveDocument->file_path)) {
            Storage::disk('public')->delete($archiveDocument->file_path);
        }

        $archiveDocument->delete();

        return redirect()->route('admin.archive.index')
            ->with('success', 'নথি ডিলিট করা হয়েছে।');
    }
}

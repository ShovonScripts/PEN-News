<?php

namespace App\Livewire;

use App\Models\ArchiveDocument;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ArchiveBrowser extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $q = '';

    #[Url(except: '')]
    public string $year = '';

    #[Url(except: '')]
    public string $subcategory = '';

    public function updating(string $property): void
    {
        if (in_array($property, ['q', 'year', 'subcategory'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilter(string $name): void
    {
        if (in_array($name, ['q', 'year', 'subcategory'], true)) {
            $this->{$name} = '';
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->year = '';
        $this->subcategory = '';
        $this->resetPage();
    }

    public function render(): View
    {
        $years = ArchiveDocument::where('is_published', true)
            ->select('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        $subcategories = [
            'নিয়োগ', 'বেতন ও ভাতা', 'ছুটি', 'বদলি', 'পরীক্ষা', 'পাঠ্যক্রম',
        ];

        $query = ArchiveDocument::where('is_published', true);

        if ($this->year !== '') {
            $query->where('year', $this->year);
        }

        if ($this->subcategory !== '') {
            $query->where('subcategory', $this->subcategory);
        }

        if ($this->q !== '') {
            $search = $this->q;
            $query->where(function ($q) use ($search) {
                $q->where('title_bn', 'like', "%{$search}%")
                    ->orWhere('title_en', 'like', "%{$search}%");
            });
        }

        $documents = $query->latest()->paginate(20);

        return view('livewire.archive-browser', compact('documents', 'years', 'subcategories'));
    }
}

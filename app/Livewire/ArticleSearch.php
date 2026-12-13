<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\Category;
use App\Models\District;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ArticleSearch extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $q = '';

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $district = '';

    #[Url(except: '')]
    public string $from = '';

    #[Url(except: '')]
    public string $to = '';

    public function updating(string $property): void
    {
        if (in_array($property, ['q', 'category', 'district', 'from', 'to'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilter(string $name): void
    {
        if (in_array($name, ['q', 'category', 'district', 'from', 'to'], true)) {
            $this->{$name} = '';
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->category = '';
        $this->district = '';
        $this->from = '';
        $this->to = '';
        $this->resetPage();
    }

    public function render(): View
    {
        $categories = Category::where('is_active', true)->orderBy('order')->get();
        $districts = District::orderBy('name_bn')->get();

        $hasSearch = $this->q !== ''
            || $this->category !== ''
            || $this->district !== ''
            || $this->from !== ''
            || $this->to !== '';

        $articles = null;
        if ($hasSearch) {
            $query = Article::where('status', 'published');

            if ($this->q !== '') {
                $search = $this->q;
                $query->where(function ($q) use ($search) {
                    $q->where('title_bn', 'like', "%{$search}%")
                        ->orWhere('title_en', 'like', "%{$search}%")
                        ->orWhere('body_bn', 'like', "%{$search}%")
                        ->orWhere('excerpt_bn', 'like', "%{$search}%")
                        ->orWhereHas('tags', function ($t) use ($search) {
                            $t->where('tag', 'like', "%{$search}%");
                        });
                });
            }

            if ($this->category !== '') {
                $query->where('category_id', $this->category);
            }

            if ($this->district !== '') {
                $query->where('district_id', $this->district);
            }

            if ($this->from !== '') {
                $query->whereDate('published_at', '>=', $this->from);
            }

            if ($this->to !== '') {
                $query->whereDate('published_at', '<=', $this->to);
            }

            $articles = $query->with(['category', 'author', 'staffs'])
                ->latest('published_at')
                ->paginate(12);
        }

        return view('livewire.article-search', compact('categories', 'districts', 'articles', 'hasSearch'));
    }
}
